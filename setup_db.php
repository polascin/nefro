<?php

declare(strict_types=1);
// Ochrana pred priamym prístupom z webu
if (basename($_SERVER['PHP_SELF']) === basename(__FILE__) && php_sapi_name() !== 'cli') {
    http_response_code(403);
    exit("Prístup odmietnutý.");
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/totp.php';
// Detekcia schémy (stĺpce, indexy, tabuľky) je zdieľaná s migračnými
// skriptami `add_*_migration.php` — pozri schema_helpers.php.
require_once __DIR__ . '/schema_helpers.php';

$cliOut = static function (string $s): void {
    if (php_sapi_name() === 'cli') {
        echo $s;
    }
};

if (!function_exists('schemaMigrationTableExists')) {
    /**
     * Tabuľka evidencie spustených migrácií.
     *
     * Bez nej sa nedá zistiť, či je databáza na aktuálnej verzii schémy —
     * `CREATE TABLE IF NOT EXISTS` totiž nič nehovorí o tabuľkách, ktoré
     * vznikli v samostatných migračných skriptoch.
     */
    function schemaMigrationTableExists(PDO $pdo): void
    {
        $pdo->exec("CREATE TABLE IF NOT EXISTS schema_migrations (
            filename VARCHAR(190) NOT NULL PRIMARY KEY,
            applied_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            duration_ms INT UNSIGNED NULL,
            output TEXT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }
}

if (!function_exists('schemaMigrationApplied')) {
    /** Bol tento migračný skript už evidovaný? */
    function schemaMigrationApplied(PDO $pdo, string $filename): bool
    {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM schema_migrations WHERE filename = :filename");
        $stmt->execute(['filename' => $filename]);

        return (int) $stmt->fetchColumn() > 0;
    }
}

if (!function_exists('schemaMigrationRecord')) {
    /** Zapíše migračný skript do evidencie. */
    function schemaMigrationRecord(PDO $pdo, string $filename, int $durationMs, string $output): void
    {
        $stmt = $pdo->prepare(
            "INSERT INTO schema_migrations (filename, duration_ms, output)
             VALUES (:filename, :duration_ms, :output)
             ON DUPLICATE KEY UPDATE
                applied_at = CURRENT_TIMESTAMP,
                duration_ms = VALUES(duration_ms),
                output = VALUES(output)"
        );
        $stmt->execute([
            'filename' => $filename,
            'duration_ms' => $durationMs,
            'output' => mb_substr($output, 0, 4000),
        ]);
    }
}

/**
 * Poradie migrácií podľa závislostí.
 *
 * Abecedné poradie nestačí: niektoré migrácie sú na sebe závislé.
 *   • `add_providers_migration.php` vytvára `partner_providers`,
 *     ku ktorej sa viažu cudzí kľúči;
 *   • `add_providers_fields_migration.php` pridáva do `partner_providers`
 *     stĺpec `outreach_status` a `contacted_at`;
 *   • `add_providers_priority_migration.php` pridáva stĺpec `priority`
 *     až za `outreach_status`;
 *   • `add_provider_contacts_migration.php` a `add_provider_notice_migration.php`
 *     vytvárajú tabuľky s cudzím kľúčom na `partner_providers`;
 *   • `add_legal_notice_migration.php` sa viaže na `newsletter_subscribers`,
 *     ktorú vytvára `add_newsletter_tables_migration.php`.
 *
 * Kto pridá nový migračný skript, musí ho doplniť aj sem. Skript, ktorý v
 * zozname chýba, sa aj tak spustí (aby sa nezastavila schéma), ale pri
 * behu sa na to výrazne upozorní.
 */
const SCHEMA_MIGRATION_ORDER = [
    'add_article_pdf_migration.php',
    'add_category_migration.php',
    'add_clinical_trials_migration.php',
    'add_compliance_controls_migration.php',
    'add_drugs_migration.php',
    // partner_providers musí existovať, skôr než sa naň budú viazať cudzie kľúče
    'add_providers_migration.php',
    'add_providers_fields_migration.php',
    'add_providers_priority_migration.php',
    'add_provider_contacts_migration.php',
    'add_provider_notice_migration.php',
    // newsletter_subscribers musí existovať, skôr než naň odkazujú právne oznámenia
    'add_newsletter_tables_migration.php',
    'add_legal_notice_migration.php',
    'add_newsletter_sending_status_migration.php',
    'add_legal_sending_status_migration.php',
];

if (!function_exists('runPendingSchemaMigrations')) {
    /**
     * Spustí všetky migračné skripty `add_*_migration.php`, ktoré ešte neboli
     * evidované v `schema_migrations`.
     *
     * Každý skript beží ako samostatný proces: keby jeden zlyhal, ostatné sa
     * predsa zbehnú a chyba sa zobrazí s názvom skriptu. Všetky migračné
     * skripty sú idempotentné, takže ich možno spustiť aj opakovane.
     *
     * @param callable(string): void $out
     * @return array<string, string> Súhrn podľa súboru.
     */
    function runPendingSchemaMigrations(PDO $pdo, string $root, callable $out): array
    {
        $files = glob($root . '/add_*_migration.php') ?: [];

        // Zoradenie podľa závislostí; súbory mimo zoznamu sa doplnia na koniec
        // v abecednom poradí.
        $ordered = [];
        foreach (SCHEMA_MIGRATION_ORDER as $filename) {
            foreach ($files as $file) {
                if (basename($file) === $filename) {
                    $ordered[] = $file;
                    unset($files[array_search($file, $files, true)]);
                    break;
                }
            }
        }
        $leftovers = array_values($files);
        sort($leftovers);
        foreach ($leftovers as $file) {
            $ordered[] = $file;
        }

        $summary = [];
        foreach ($ordered as $file) {
            $filename = basename($file);

            if (!in_array($filename, SCHEMA_MIGRATION_ORDER, true)) {
                $out("  ! {$filename}: nie je uvedený v SCHEMA_MIGRATION_ORDER — poradie závislostí nemusí byť správne.\n");
            }

            if (schemaMigrationApplied($pdo, $filename)) {
                $summary[$filename] = 'už evidovaná';
                continue;
            }

            $started = microtime(true);
            $descriptors = [1 => ['pipe', 'w'], 2 => ['pipe', 'w']];
            $command = [PHP_BINARY, $file];
            $process = @proc_open($command, $descriptors, $pipes, $root);

            if (!is_resource($process)) {
                $summary[$filename] = 'nepodarilo sa spustiť';
                $out("  • {$filename}: Nepodarilo sa spustiť proces.\n");
                continue;
            }

            $output = (string) stream_get_contents($pipes[1]);
            $errorOutput = (string) stream_get_contents($pipes[2]);
            fclose($pipes[1]);
            fclose($pipes[2]);
            $exitCode = proc_close($process);
            $durationMs = (int) round((microtime(true) - $started) * 1000);
            $combined = trim($output . ($errorOutput !== '' ? "\n" . $errorOutput : ''));

            if ($exitCode === 0) {
                schemaMigrationRecord($pdo, $filename, $durationMs, $combined);
                $summary[$filename] = 'aplikovaná';
                $out("  • {$filename}: aplikovaná ({$durationMs} ms)\n");
            } else {
                $summary[$filename] = 'zlyhala';
                $out("  • {$filename}: ZLYHALA (exit {$exitCode}) — " . ($combined !== '' ? $combined : 'bez výstupu') . "\n");
            }
        }

        return $summary;
    }
}

try {
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(255) UNIQUE NOT NULL,
        gender VARCHAR(50),
        pronouns VARCHAR(50),
        user_type VARCHAR(50),
        avatar_path VARCHAR(255),
        email VARCHAR(255) UNIQUE NOT NULL,
        email_verified_at DATETIME NULL,
        email_verification_token_hash VARCHAR(255) NULL,
        email_verification_expires_at DATETIME NULL,
        email_verification_sent_at DATETIME NULL,
        mobile_verified_at DATETIME NULL,
        mobile_verification_code_hash VARCHAR(255) NULL,
        mobile_verification_expires_at DATETIME NULL,
        mobile_verification_sent_at DATETIME NULL,
        password_hash VARCHAR(255) NOT NULL,
        title_before VARCHAR(50),
        first_name VARCHAR(255),
        middle_name VARCHAR(255),
        last_name VARCHAR(255),
        title_after VARCHAR(50),
        name_note TEXT,
        organization VARCHAR(255),
        job_function VARCHAR(255),
        work_mobile_phone VARCHAR(50),
        org_website VARCHAR(255),
        work_email VARCHAR(255),
        mobile_phone VARCHAR(50),
        other_phone VARCHAR(50),
        social_linkedin VARCHAR(255),
        social_x VARCHAR(255),
        social_facebook VARCHAR(255),
        social_instagram VARCHAR(255),
        social_other TEXT,
        other_contact TEXT,
        website VARCHAR(255),
        birth_date DATE,
        street VARCHAR(255),
        house_number VARCHAR(50),
        orientation_number VARCHAR(50),
        zip_code VARCHAR(20),
        city VARCHAR(255),
        district VARCHAR(255),
        region VARCHAR(255),
        country VARCHAR(255),
        address_note TEXT,
        totp_secret VARCHAR(32) NULL,
        totp_enabled TINYINT(1) NOT NULL DEFAULT 0,
        totp_backup_codes TEXT NULL,
        is_admin TINYINT(1) DEFAULT 0,
        is_active TINYINT(1) DEFAULT 1,
        newsletter_consent TINYINT(1) DEFAULT 0,
        timezone VARCHAR(64) NOT NULL DEFAULT 'Europe/Bratislava' COMMENT 'Preferované časové pásmo používateľa',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

    $pdo->exec($sql);

    // ── Index na odber noviniek ────────────────────────────────────────────
    // Pri každom enqueue newsletteru sa filtruje
    // `newsletter_consent = 1 AND is_active = 1 AND email_verified_at IS NOT NULL`.
    // Bez zloženého indexu ide o full scan tabuľky users.
    if (!indexExists($pdo, 'users', 'idx_users_newsletter')) {
        $pdo->exec("ALTER TABLE users
            ADD INDEX idx_users_newsletter (newsletter_consent, is_active, email_verified_at)");
        $cliOut("Migrácia: index idx_users_newsletter pridaný.\n");
    }

    if (!columnExists($pdo, 'users', 'is_admin')) {
        $pdo->exec("ALTER TABLE users ADD COLUMN is_admin TINYINT(1) DEFAULT 0");
    }

    if (!columnExists($pdo, 'users', 'is_active')) {
        $pdo->exec("ALTER TABLE users ADD COLUMN is_active TINYINT(1) DEFAULT 1");
    }

    if (!columnExists($pdo, 'users', 'district')) {
        $pdo->exec("ALTER TABLE users ADD COLUMN district VARCHAR(255) NULL AFTER city");
    }

    if (!columnExists($pdo, 'users', 'mobile_phone')) {
        $pdo->exec("ALTER TABLE users ADD COLUMN mobile_phone VARCHAR(50) NULL AFTER work_email");
    }

    // ── Migrácia: voliteľný typ používateľa (lekár, sestra, pacient, …) ───────
    if (!columnExists($pdo, 'users', 'user_type')) {
        $pdo->exec("ALTER TABLE users ADD COLUMN user_type VARCHAR(50) NULL AFTER pronouns");
        $cliOut("Migrácia: user_type pridané.\n");
    }

    $emailVerifiedAtAdded = false;
    if (!columnExists($pdo, 'users', 'email_verified_at')) {
        $pdo->exec("ALTER TABLE users ADD COLUMN email_verified_at DATETIME NULL AFTER email");
        $emailVerifiedAtAdded = true;
    }

    if (!columnExists($pdo, 'users', 'email_verification_token_hash')) {
        $pdo->exec("ALTER TABLE users ADD COLUMN email_verification_token_hash VARCHAR(255) NULL AFTER email_verified_at");
    }

    if (!columnExists($pdo, 'users', 'email_verification_expires_at')) {
        $pdo->exec("ALTER TABLE users ADD COLUMN email_verification_expires_at DATETIME NULL AFTER email_verification_token_hash");
    }

    if (!columnExists($pdo, 'users', 'email_verification_sent_at')) {
        $pdo->exec("ALTER TABLE users ADD COLUMN email_verification_sent_at DATETIME NULL AFTER email_verification_expires_at");
    }

    if (!columnExists($pdo, 'users', 'mobile_verified_at')) {
        $pdo->exec("ALTER TABLE users ADD COLUMN mobile_verified_at DATETIME NULL AFTER email_verification_sent_at");
    }

    if (!columnExists($pdo, 'users', 'mobile_verification_code_hash')) {
        $pdo->exec("ALTER TABLE users ADD COLUMN mobile_verification_code_hash VARCHAR(255) NULL AFTER mobile_verified_at");
    }

    // Migrácia: CHAR(64) → VARCHAR(255) pre existujúce inštalácie (bcrypt → Argon2-safe)
    $mobileHashTypeStmt = $pdo->prepare(
        "SELECT DATA_TYPE FROM INFORMATION_SCHEMA.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'mobile_verification_code_hash'"
    );
    $mobileHashTypeStmt->execute();
    $mobileHashType = strtolower((string) ($mobileHashTypeStmt->fetchColumn() ?: ''));
    if ($mobileHashType === 'char') {
        $pdo->exec("ALTER TABLE users MODIFY COLUMN mobile_verification_code_hash VARCHAR(255) NULL");
        $cliOut("Migrácia: mobile_verification_code_hash CHAR(64) → VARCHAR(255).\n");
    }

    if (!columnExists($pdo, 'users', 'mobile_verification_expires_at')) {
        $pdo->exec("ALTER TABLE users ADD COLUMN mobile_verification_expires_at DATETIME NULL AFTER mobile_verification_code_hash");
    }

    if (!columnExists($pdo, 'users', 'mobile_verification_sent_at')) {
        $pdo->exec("ALTER TABLE users ADD COLUMN mobile_verification_sent_at DATETIME NULL AFTER mobile_verification_expires_at");
    }

    // ── Migrácia: nastavenie automatickej témy ───────────────────────────────
    if (!columnExists($pdo, 'users', 'theme_auto')) {
        $pdo->exec("ALTER TABLE users ADD COLUMN theme_auto TINYINT(1) NOT NULL DEFAULT 1 COMMENT 'Automaticky sledovať systémovú tému (1=áno, 0=manuálne)' AFTER newsletter_consent");
        $cliOut("Migrácia: theme_auto pridané.\n");
    }

    // ── Migrácia: preferované časové pásmo používateľa ───────────────────────
    if (!columnExists($pdo, 'users', 'timezone')) {
        $pdo->exec("ALTER TABLE users ADD COLUMN timezone VARCHAR(64) NOT NULL DEFAULT 'Europe/Bratislava' COMMENT 'Preferované časové pásmo používateľa' AFTER theme_auto");
        $cliOut("Migrácia: timezone pridané.\n");
    }

    // ── Migrácia: rate-limit stĺpce pre SMS overovanie ───────────────────────
    if (!columnExists($pdo, 'users', 'mobile_verify_fail_count')) {
        $pdo->exec("ALTER TABLE users
            ADD COLUMN mobile_verify_fail_count TINYINT UNSIGNED NOT NULL DEFAULT 0
                COMMENT 'Počet zlyhaných pokusov o overenie SMS kódu'
                AFTER mobile_verification_sent_at,
            ADD COLUMN mobile_verify_locked_until DATETIME NULL
                COMMENT 'SMS verify zablokovaný do tohto času'
                AFTER mobile_verify_fail_count");
        $cliOut("Migrácia: mobile_verify_fail_count + mobile_verify_locked_until pridané.\n");
    }

    // ── Migrácia: TOTP 2FA stĺpce ────────────────────────────────────────────
    if (!columnExists($pdo, 'users', 'totp_secret')) {
        $pdo->exec("ALTER TABLE users
            ADD COLUMN totp_secret VARCHAR(32) NULL AFTER is_active,
            ADD COLUMN totp_enabled TINYINT(1) NOT NULL DEFAULT 0 AFTER totp_secret,
            ADD COLUMN totp_backup_codes TEXT NULL AFTER totp_enabled");
        $cliOut("Migrácia: totp_secret, totp_enabled, totp_backup_codes pridané.\n");
    }

    // ── Migrácia: TOTP replay ochrana (last_counter) ─────────────────────────
    if (!columnExists($pdo, 'users', 'totp_last_counter')) {
        $pdo->exec("ALTER TABLE users ADD COLUMN totp_last_counter INT NULL DEFAULT NULL AFTER totp_backup_codes");
        $cliOut("Migrácia: totp_last_counter pridané.\n");
    }

    // ── Migrácia: plaintext TOTP tajomstvá na šifrovaný envelope ────────────
    $legacyTotpStmt = $pdo->prepare(
        "SELECT id, totp_secret, totp_backup_codes
         FROM users
         WHERE totp_enabled = 1
           AND totp_secret IS NOT NULL
           AND totp_secret <> ''
           AND totp_secret <> :marker"
    );
    $legacyTotpStmt->execute(['marker' => TOTP_ENCRYPTED_MARKER]);
    $legacyTotpRows = $legacyTotpStmt->fetchAll();
    $migrateTotpStmt = $pdo->prepare(
        "UPDATE users SET totp_secret = :marker, totp_backup_codes = :storage WHERE id = :id"
    );
    $migratedTotpCount = 0;
    foreach ($legacyTotpRows as $legacyTotpRow) {
        try {
            $legacyCodes = json_decode((string) ($legacyTotpRow['totp_backup_codes'] ?? ''), true);
            $storage = encodeTotpStorage(
                (string) $legacyTotpRow['totp_secret'],
                is_array($legacyCodes) && array_is_list($legacyCodes) ? $legacyCodes : []
            );
            $migrateTotpStmt->execute([
                'marker' => $storage['secret_field'],
                'storage' => $storage['backup_json'],
                'id' => (int) $legacyTotpRow['id'],
            ]);
            $migratedTotpCount += $migrateTotpStmt->rowCount();
        } catch (\RuntimeException $e) {
            error_log('TOTP migration skipped user_id=' . (int) $legacyTotpRow['id'] . ': ' . $e->getMessage());
            $cliOut("Upozornenie: TOTP tajomstvo user_id=" . (int) $legacyTotpRow['id'] . " sa nepodarilo migrovať.\n");
        }
    }
    if ($migratedTotpCount > 0) {
        $cliOut("Migrácia: {$migratedTotpCount} TOTP tajomstiev zašifrovaných.\n");
    }

    // Pri prvom zavedení stĺpca považujeme existujúce účty za overené,
    // aby sa neblokovali produkčné prístupy.
    if ($emailVerifiedAtAdded) {
        $pdo->exec("UPDATE users SET email_verified_at = NOW() WHERE email_verified_at IS NULL");
    }

    $profileArchiveSql = "CREATE TABLE IF NOT EXISTS users_profile_archive (
        id BIGINT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        changed_fields JSON NOT NULL,
        previous_data JSON NOT NULL,
        changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_users_profile_archive_user_id (user_id),
        CONSTRAINT fk_users_profile_archive_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

    $avatarArchiveSql = "CREATE TABLE IF NOT EXISTS users_avatar_archive (
        id BIGINT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        action ENUM('updated', 'deleted') NOT NULL,
        original_path VARCHAR(255) NOT NULL,
        archived_path VARCHAR(255),
        replacement_path VARCHAR(255),
        changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_users_avatar_archive_user_id (user_id),
        CONSTRAINT fk_users_avatar_archive_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

    $pdo->exec($profileArchiveSql);
    $pdo->exec($avatarArchiveSql);

    $loginAttemptsSql = "CREATE TABLE IF NOT EXISTS login_attempts (
        ip VARCHAR(45) NOT NULL,
        attempt_count INT NOT NULL DEFAULT 1,
        first_attempt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        last_attempt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        blocked_until TIMESTAMP NULL DEFAULT NULL,
        PRIMARY KEY (ip),
        INDEX idx_login_attempts_blocked (blocked_until)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    $pdo->exec($loginAttemptsSql);

    $totpAttemptsSql = "CREATE TABLE IF NOT EXISTS totp_attempts (
        ip VARCHAR(45) NOT NULL,
        attempt_count INT NOT NULL DEFAULT 1,
        first_attempt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        last_attempt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        blocked_until TIMESTAMP NULL DEFAULT NULL,
        PRIMARY KEY (ip),
        INDEX idx_totp_attempts_blocked (blocked_until)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    $pdo->exec($totpAttemptsSql);
    $cliOut("Tabuľka 'totp_attempts' bola úspešne vytvorená alebo už existuje.\n");

    $passwordResetsSql = "CREATE TABLE IF NOT EXISTS password_resets (
        id BIGINT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        token_hash CHAR(64) NOT NULL,
        expires_at DATETIME NOT NULL,
        requested_ip VARCHAR(45) NULL,
        used_at DATETIME NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uq_password_resets_token_hash (token_hash),
        INDEX idx_password_resets_user_id (user_id),
        INDEX idx_password_resets_expires_at (expires_at),
        CONSTRAINT fk_password_resets_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    $pdo->exec($passwordResetsSql);

    $accessLogsSql = "CREATE TABLE IF NOT EXISTS access_logs (
        id BIGINT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NULL,
        username VARCHAR(255) NULL,
        event_type VARCHAR(50) NOT NULL DEFAULT 'page_view',
        method VARCHAR(10) NOT NULL DEFAULT 'GET',
        request_uri VARCHAR(2048) NOT NULL,
        query_string VARCHAR(2048) NULL,
        http_status SMALLINT NOT NULL DEFAULT 200,
        client_ip VARCHAR(45) NULL,
        user_agent VARCHAR(500) NULL,
        referer VARCHAR(2048) NULL,
        host VARCHAR(255) NULL,
        accept_language VARCHAR(255) NULL,
        response_time_ms INT NULL,
        is_bot TINYINT(1) NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_access_logs_created_at (created_at),
        INDEX idx_access_logs_user_id (user_id),
        INDEX idx_access_logs_http_status (http_status),
        INDEX idx_access_logs_client_ip (client_ip),
        CONSTRAINT fk_access_logs_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    $pdo->exec($accessLogsSql);

    // Staršie access logy mohli obsahovať tokeny alebo osobné údaje v query stringu.
    // Konzervatívne z nich odstránime všetky historické query parametre.
    $historicalAccessScrubbed = $pdo->exec(
        "UPDATE access_logs
         SET request_uri = SUBSTRING_INDEX(request_uri, '?', 1),
             query_string = CASE WHEN query_string IS NULL THEN NULL ELSE '' END,
             referer = CASE
                 WHEN referer IS NULL THEN NULL
                 ELSE SUBSTRING_INDEX(referer, '?', 1)
             END
         WHERE request_uri LIKE '%?%'
            OR COALESCE(query_string, '') <> ''
            OR COALESCE(referer, '') LIKE '%?%'"
    );
    if ((int) $historicalAccessScrubbed > 0) {
        $cliOut("Migrácia: {$historicalAccessScrubbed} historických access logov redigovaných.\n");
    }

    $adminExportsAuditSql = "CREATE TABLE IF NOT EXISTS admin_users_notice_audit (
        id BIGINT AUTO_INCREMENT PRIMARY KEY,
        admin_user_id INT NOT NULL,
        export_format VARCHAR(20) NOT NULL,
        include_sensitive TINYINT(1) NOT NULL DEFAULT 0,
        generated_rows INT NOT NULL DEFAULT 0,
        client_ip VARCHAR(45) NULL,
        user_agent VARCHAR(500) NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_admin_users_notice_audit_created_at (created_at),
        INDEX idx_admin_users_notice_audit_admin_user_id (admin_user_id),
        CONSTRAINT fk_admin_users_notice_audit_user FOREIGN KEY (admin_user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    $pdo->exec($adminExportsAuditSql);

    $adminAuditLogSql = "CREATE TABLE IF NOT EXISTS admin_audit_log (
        id BIGINT AUTO_INCREMENT PRIMARY KEY,
        admin_user_id INT NOT NULL,
        action VARCHAR(120) NOT NULL,
        target_type VARCHAR(60) NULL,
        target_id INT NULL,
        details TEXT NULL,
        client_ip VARCHAR(45) NULL,
        user_agent VARCHAR(500) NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_admin_audit_log_created_at (created_at),
        INDEX idx_admin_audit_log_admin_user_id (admin_user_id),
        INDEX idx_admin_audit_log_action (action),
        CONSTRAINT fk_admin_audit_log_user FOREIGN KEY (admin_user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    $pdo->exec($adminAuditLogSql);
    $cliOut("Tabuľka 'admin_audit_log' bola úspešne vytvorená alebo už existuje.\n");

    // ── Rate limiting pre formuláre (registrácia, reset hesla, atď.) ────────
    // UNIQUE KEY na (ip, action) je nevyhnutný pre správne fungovanie
    // ON DUPLICATE KEY UPDATE v register.php, resend_verification.php a verify_email.php.
    $formRateLimitSql = "CREATE TABLE IF NOT EXISTS form_rate_limit (
        id BIGINT AUTO_INCREMENT PRIMARY KEY,
        ip VARCHAR(45) NOT NULL,
        action VARCHAR(50) NOT NULL COMMENT 'Identifikátor akcie (napr. register, forgot_password)',
        attempt_count INT NOT NULL DEFAULT 1,
        first_attempt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        last_attempt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        blocked_until TIMESTAMP NULL DEFAULT NULL,
        UNIQUE KEY uq_form_rate_limit_ip_action (ip, action),
        INDEX idx_form_rate_limit_blocked (blocked_until)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    $pdo->exec($formRateLimitSql);
    $cliOut("Tabuľka 'form_rate_limit' bola úspešne vytvorená alebo už existuje.\n");

    // ── Migrácia: pridanie UNIQUE constraint pre existujúce inštalácie ────────
    $uqCheckStmt = $pdo->prepare(
        "SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS
         WHERE TABLE_SCHEMA = DATABASE()
           AND TABLE_NAME   = 'form_rate_limit'
           AND INDEX_NAME   = 'uq_form_rate_limit_ip_action'"
    );
    $uqCheckStmt->execute();
    if ((int) $uqCheckStmt->fetchColumn() === 0) {
        // Odstrán duplikáty (ponechaj riadok s najvyšším attempt_count per ip+action)
        $pdo->exec("
            DELETE t1 FROM form_rate_limit t1
            INNER JOIN form_rate_limit t2
                ON t1.ip = t2.ip AND t1.action = t2.action
            WHERE t1.attempt_count < t2.attempt_count
               OR (t1.attempt_count = t2.attempt_count AND t1.id < t2.id)
        ");
        // Staré INDEX nahraď UNIQUE KEY
        try {
            $pdo->exec("ALTER TABLE form_rate_limit DROP INDEX idx_form_rate_limit_ip_action");
        } catch (\PDOException) { /* index nemusí existovať */ }
        $pdo->exec(
            "ALTER TABLE form_rate_limit
             ADD UNIQUE KEY uq_form_rate_limit_ip_action (ip, action)"
        );
        $cliOut("Migrácia: UNIQUE constraint pridaný do form_rate_limit.\n");
    }

    // ── Audit log pre zrušenie/vymazanie účtov ───────────────────────────────
    // Zámerne BEZ FK na users(id) — záznam musí pretrvať po vymazaní používateľa.
    // E-mail je uložený ako SHA-256 hash (GDPR — možnosť overenia bez uchovávania plaintextu).
    // Audit neuchováva používateľské meno; ostatné identifikátory sa mažú najneskôr po 90 dňoch.
    $accountDeletionLogSql = "CREATE TABLE IF NOT EXISTS account_deletion_log (
        id BIGINT AUTO_INCREMENT PRIMARY KEY,
        deleted_user_id INT NOT NULL COMMENT 'ID vymazaného používateľa (bez FK)',
        username VARCHAR(255) NOT NULL COMMENT 'Neutrálny marker; používateľské meno sa po vymazaní neuchováva',
        email_hash CHAR(64) NOT NULL COMMENT 'SHA-256 hex hash e-mailu',
        email_domain VARCHAR(255) NOT NULL COMMENT 'Doména e-mailu pre štatistiky',
        is_admin TINYINT(1) NOT NULL DEFAULT 0,
        account_age_days INT NOT NULL DEFAULT 0 COMMENT 'Vek účtu od registrácie v dňoch',
        initiated_by ENUM('user_self', 'admin') NOT NULL DEFAULT 'user_self',
        admin_actor_id INT NULL COMMENT 'ID admina pri admin-iniciovanom mazaní',
        client_ip VARCHAR(45) NOT NULL COMMENT 'IP žiadateľa (retenčná politika: 90 dní)',
        user_agent VARCHAR(500) NULL,
        stat_calculator_results INT NOT NULL DEFAULT 0 COMMENT 'Počet vymazaných výsledkov kalkulačiek',
        stat_profile_changes INT NOT NULL DEFAULT 0 COMMENT 'Počet záznamov v profile archive',
        had_avatar TINYINT(1) NOT NULL DEFAULT 0,
        had_newsletter_consent TINYINT(1) NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_adl_deleted_user_id (deleted_user_id),
        INDEX idx_adl_created_at (created_at),
        INDEX idx_adl_client_ip (client_ip),
        INDEX idx_adl_email_hash (email_hash)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    $pdo->exec($accountDeletionLogSql);
    $cliOut("Tabuľka 'account_deletion_log' bola úspešne vytvorená alebo už existuje.\n");

    // ── Tokeny pre e-mailové potvrdenie zrušenia účtu ────────────────────────
    $accountDeletionTokensSql = "CREATE TABLE IF NOT EXISTS account_deletion_tokens (
        id BIGINT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        token_hash CHAR(64) NOT NULL COMMENT 'SHA-256 hash tokenu',
        expires_at DATETIME NOT NULL,
        requested_ip VARCHAR(45) NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uq_adt_user_id (user_id),
        CONSTRAINT fk_adt_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    $pdo->exec($accountDeletionTokensSql);
    $cliOut("Tabuľka 'account_deletion_tokens' bola úspešne vytvorená alebo už existuje.\n");

    $cliOut("Tabuľky 'users', 'users_profile_archive', 'users_avatar_archive', 'password_resets' a 'admin_users_notice_audit' boli úspešne vytvorené alebo už existujú.");
    $cliOut("\n");

    $articlesSql = "CREATE TABLE IF NOT EXISTS articles (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(500) NOT NULL,
        slug VARCHAR(500) NOT NULL,
        author VARCHAR(255) NOT NULL DEFAULT 'MUDr. Ľubomír Polaščín',
        content LONGTEXT NOT NULL,
        excerpt TEXT NOT NULL,
        pdf_file VARCHAR(255) NULL DEFAULT NULL,
        category VARCHAR(32) NOT NULL DEFAULT 'odborne' COMMENT 'odborne = odborný článok, popularne = popularizačný (pre pacientov/verejnosť)',
        published_at DATETIME NOT NULL,
        is_top TINYINT(1) NOT NULL DEFAULT 0,
        is_published TINYINT(1) NOT NULL DEFAULT 1,
        suppress_newsletter TINYINT(1) NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY uq_articles_slug (slug),
        INDEX idx_articles_published_at (published_at),
        INDEX idx_articles_is_top (is_top),
        INDEX idx_articles_is_published (is_published),
        INDEX idx_articles_category (category),
        FULLTEXT INDEX ft_articles_search (title, excerpt, content)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

    // Pre existujúce tabuľky vytvorené pred pridaním FULLTEXT indexu do schémy:
    try {
        $pdo->exec("ALTER TABLE articles ADD FULLTEXT INDEX IF NOT EXISTS ft_articles_search (title, excerpt, content)");
    } catch (\PDOException $e) {
        $cliOut('FULLTEXT index: ' . $e->getMessage() . "\n");
    }

    $pdo->exec($articlesSql);
    $cliOut("Tabuľka 'articles' bola úspešne vytvorená alebo už existuje.\n");

    $articleNewsletterQueueSql = "CREATE TABLE IF NOT EXISTS article_newsletter_queue (
        id BIGINT AUTO_INCREMENT PRIMARY KEY,
        article_id INT NOT NULL,
        user_id INT NOT NULL,
        email VARCHAR(255) NOT NULL,
        status ENUM('pending', 'sent', 'failed', 'cancelled') NOT NULL DEFAULT 'pending',
        attempts INT NOT NULL DEFAULT 0,
        next_attempt_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        sent_at DATETIME NULL,
        last_error TEXT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY uq_article_newsletter_queue_article_user (article_id, user_id),
        INDEX idx_article_newsletter_queue_status_next (status, next_attempt_at),
        INDEX idx_article_newsletter_queue_user_id (user_id),
        CONSTRAINT fk_article_newsletter_queue_article FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
        CONSTRAINT fk_article_newsletter_queue_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    $pdo->exec($articleNewsletterQueueSql);
    $cliOut("Tabuľka 'article_newsletter_queue' bola úspešne vytvorená alebo už existuje.\n");

    $newsletterSubscribersSql = "CREATE TABLE IF NOT EXISTS newsletter_subscribers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(255) NOT NULL,
        verify_token VARCHAR(64) NULL,
        verified_at DATETIME NULL,
        unsubscribed_at DATETIME NULL,
        unsub_token VARCHAR(64) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY uq_ns_email (email),
        INDEX idx_ns_verified (verified_at),
        INDEX idx_ns_unsub (unsub_token),
        INDEX idx_ns_verify_token (verify_token)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    $pdo->exec($newsletterSubscribersSql);
    $cliOut("Tabuľka 'newsletter_subscribers' bola úspešne vytvorená alebo už existuje.\n");

    $newsletterConsentAuditSql = "CREATE TABLE IF NOT EXISTS newsletter_consent_audit (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        subject_type ENUM('user','subscriber') NOT NULL,
        subject_id BIGINT UNSIGNED NOT NULL,
        email_digest CHAR(64) NOT NULL,
        event ENUM('granted','withdrawn') NOT NULL,
        consent_version VARCHAR(20) NOT NULL,
        consent_text TEXT NOT NULL,
        source VARCHAR(80) NOT NULL,
        occurred_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        retain_until DATETIME NULL,
        INDEX idx_nca_subject (subject_type, subject_id),
        INDEX idx_nca_email_event (email_digest, event),
        INDEX idx_nca_retention (retain_until)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    $pdo->exec($newsletterConsentAuditSql);
    $cliOut("Tabuľka 'newsletter_consent_audit' bola úspešne vytvorená alebo už existuje.\n");

    // Idempotentná migrácia: pridaj index ak chýba (pre existujúce databázy)
    $idxCheck = $pdo->query("SHOW INDEX FROM newsletter_subscribers WHERE Key_name = 'idx_ns_verify_token'");
    if (!$idxCheck->fetch()) {
        $pdo->exec("ALTER TABLE newsletter_subscribers ADD INDEX idx_ns_verify_token (verify_token)");
        $cliOut("Index idx_ns_verify_token pridaný do newsletter_subscribers.\n");
    }

    $nlSubQueueSql = "CREATE TABLE IF NOT EXISTS nl_sub_queue (
        id BIGINT AUTO_INCREMENT PRIMARY KEY,
        article_id INT NOT NULL,
        subscriber_id INT NOT NULL,
        email VARCHAR(255) NOT NULL,
        status ENUM('pending','sent','failed','cancelled') NOT NULL DEFAULT 'pending',
        attempts INT NOT NULL DEFAULT 0,
        next_attempt_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        sent_at DATETIME NULL,
        last_error TEXT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY uq_nl_sub_queue (article_id, subscriber_id),
        INDEX idx_nl_sub_queue_status (status, next_attempt_at),
        CONSTRAINT fk_nl_sub_queue_article FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
        CONSTRAINT fk_nl_sub_queue_sub FOREIGN KEY (subscriber_id) REFERENCES newsletter_subscribers(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    $pdo->exec($nlSubQueueSql);
    $cliOut("Tabuľka 'nl_sub_queue' bola úspešne vytvorená alebo už existuje.\n");

    // Upozornenia na zmenu právnych dokumentov (Privacy/Cookie/Terms).
    // Pozri add_legal_notice_migration.php a legal_notifications.php.
    $legalNoticeRunsSql = "CREATE TABLE IF NOT EXISTS legal_notice_runs (
        id BIGINT AUTO_INCREMENT PRIMARY KEY,
        legal_version VARCHAR(20) NOT NULL,
        effective_date DATE NULL,
        change_summary TEXT NULL,
        users_queued INT NOT NULL DEFAULT 0,
        subscribers_queued INT NOT NULL DEFAULT 0,
        dispatched_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uq_legal_notice_runs_version (legal_version),
        INDEX idx_legal_notice_runs_dispatched (dispatched_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    $pdo->exec($legalNoticeRunsSql);
    $cliOut("Tabuľka 'legal_notice_runs' bola úspešne vytvorená alebo už existuje.\n");

    $legalNoticeQueueSql = "CREATE TABLE IF NOT EXISTS legal_notice_queue (
        id BIGINT AUTO_INCREMENT PRIMARY KEY,
        legal_version VARCHAR(20) NOT NULL,
        user_id INT NOT NULL,
        email VARCHAR(255) NOT NULL,
        status ENUM('pending','sending','sent','failed','cancelled') NOT NULL DEFAULT 'pending',
        attempts INT NOT NULL DEFAULT 0,
        next_attempt_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        sent_at DATETIME NULL,
        last_error TEXT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY uq_legal_notice_queue_version_user (legal_version, user_id),
        INDEX idx_legal_notice_queue_status_next (status, next_attempt_at),
        INDEX idx_legal_notice_queue_user_id (user_id),
        CONSTRAINT fk_legal_notice_queue_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    $pdo->exec($legalNoticeQueueSql);
    $cliOut("Tabuľka 'legal_notice_queue' bola úspešne vytvorená alebo už existuje.\n");

    $legalNoticeSubQueueSql = "CREATE TABLE IF NOT EXISTS legal_notice_sub_queue (
        id BIGINT AUTO_INCREMENT PRIMARY KEY,
        legal_version VARCHAR(20) NOT NULL,
        subscriber_id INT NOT NULL,
        email VARCHAR(255) NOT NULL,
        status ENUM('pending','sending','sent','failed','cancelled') NOT NULL DEFAULT 'pending',
        attempts INT NOT NULL DEFAULT 0,
        next_attempt_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        sent_at DATETIME NULL,
        last_error TEXT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY uq_legal_notice_sub_queue_version_sub (legal_version, subscriber_id),
        INDEX idx_legal_notice_sub_queue_status_next (status, next_attempt_at),
        INDEX idx_legal_notice_sub_queue_sub_id (subscriber_id),
        CONSTRAINT fk_legal_notice_sub_queue_sub FOREIGN KEY (subscriber_id) REFERENCES newsletter_subscribers(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    $pdo->exec($legalNoticeSubQueueSql);
    $cliOut("Tabuľka 'legal_notice_sub_queue' bola úspešne vytvorená alebo už existuje.\n");

    $calculatorResultsSql = "CREATE TABLE IF NOT EXISTS calculator_results (
        id BIGINT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        calculator_key VARCHAR(100) NOT NULL,
        calculator_label VARCHAR(255) NOT NULL,
        patient_first_name VARCHAR(100) NULL,
        patient_last_name VARCHAR(100) NULL,
        patient_birth_date DATE NULL,
        patient_birth_number VARCHAR(20) NULL,
        patient_insurance_code VARCHAR(10) NULL,
        input_payload JSON NOT NULL,
        result_payload JSON NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_calculator_results_user (user_id),
        INDEX idx_calculator_results_calculator (calculator_key),
        INDEX idx_calculator_results_created (created_at),
        CONSTRAINT fk_calculator_results_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    $pdo->exec($calculatorResultsSql);
    $cliOut("Tabuľka 'calculator_results' bola úspešne vytvorená alebo už existuje.\n");

    // ── Diskusia — vlákna príspevkov prihlásených používateľov ──────────
    $discussionPostsSql = "CREATE TABLE IF NOT EXISTS discussion_posts (
        id INT AUTO_INCREMENT PRIMARY KEY,
        parent_id INT NULL DEFAULT NULL COMMENT 'NULL = vrchný príspevok, inak odpoveď',
        user_id INT NOT NULL,
        content TEXT NOT NULL,
        is_deleted TINYINT(1) NOT NULL DEFAULT 0,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_disc_parent (parent_id),
        INDEX idx_disc_user (user_id),
        INDEX idx_disc_created (created_at),
        CONSTRAINT fk_disc_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        CONSTRAINT fk_disc_parent FOREIGN KEY (parent_id) REFERENCES discussion_posts(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    $pdo->exec($discussionPostsSql);
    $cliOut("Tabuľka 'discussion_posts' bola úspešne vytvorená alebo už existuje.\n");

    $contentNoticesSql = "CREATE TABLE IF NOT EXISTS content_notices (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        reporter_name VARCHAR(255) NULL,
        reporter_email VARCHAR(254) NULL,
        contact_exemption TINYINT(1) NOT NULL DEFAULT 0,
        content_url VARCHAR(2048) NOT NULL,
        legal_basis VARCHAR(1000) NOT NULL,
        explanation TEXT NOT NULL,
        good_faith TINYINT(1) NOT NULL DEFAULT 0,
        status ENUM('received','reviewing','actioned','rejected') NOT NULL DEFAULT 'received',
        decision VARCHAR(100) NULL,
        decision_reason TEXT NULL,
        affected_email VARCHAR(254) NULL,
        decided_at DATETIME NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_content_notices_status_created (status, created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    $pdo->exec($contentNoticesSql);
    $cliOut("Tabuľka 'content_notices' bola úspešne vytvorená alebo už existuje.\n");

    // ── Číselník zdravotných poisťovní SR ────────────────────────────────
    $insuranceSql = "CREATE TABLE IF NOT EXISTS insurance_companies (
        id SMALLINT AUTO_INCREMENT PRIMARY KEY,
        code VARCHAR(10) NOT NULL UNIQUE COMMENT 'Číselný kód poisťovne (napr. 24)',
        nazov VARCHAR(255) NOT NULL COMMENT 'Úradný názov poisťovne',
        skratka VARCHAR(50) NOT NULL COMMENT 'Obchodná skratka (napr. VšZP)',
        aktivna TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1 = aktívna, 0 = historická',
        poznamka TEXT NULL COMMENT 'Voliteľná poznámka (napr. dôvod zániku)',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_insurance_code (code),
        INDEX idx_insurance_aktivna (aktivna)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    $pdo->exec($insuranceSql);
    $cliOut("Tabuľka 'insurance_companies' bola úspešne vytvorená alebo už existuje.\n");

    // Seed: vloží aktuálne aktívne poisťovne (ignoruje duplicity)
    $insuranceSeedSql = "INSERT IGNORE INTO insurance_companies (code, nazov, skratka, aktivna) VALUES
        ('24', 'Všeobecná zdravotná poisťovňa, a. s.', 'VšZP',   1),
        ('25', 'DÔVERA zdravotná poisťovňa, a. s.',   'DÔVERA',  1),
        ('27', 'UNION zdravotná poisťovňa, a. s.',     'UNION',   1)";
    $pdo->exec($insuranceSeedSql);
    $cliOut("Seed dáta poisťovní boli vložené (duplicity ignorované).\n");

    // Migrácia: rozšíriť patient_insurance_code na VARCHAR(10) ak je kratší
    $insColStmt = $pdo->prepare("SELECT CHARACTER_MAXIMUM_LENGTH
        FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME   = 'calculator_results'
          AND COLUMN_NAME  = 'patient_insurance_code'");
    $insColStmt->execute();
    $insColLen = (int) $insColStmt->fetchColumn();
    if ($insColLen > 0 && $insColLen < 10) {
        $pdo->exec("ALTER TABLE calculator_results MODIFY COLUMN patient_insurance_code VARCHAR(10) NULL");
        $cliOut("Migrácia: patient_insurance_code rozšírená na VARCHAR(10).\n");
    }

    if (!columnExists($pdo, 'articles', 'suppress_newsletter')) {
        $pdo->exec("ALTER TABLE articles ADD COLUMN suppress_newsletter TINYINT(1) NOT NULL DEFAULT 0");
    }

    // ── Migrácia: sort_order stĺpec ──────────────────────────────────
    if (!columnExists($pdo, 'articles', 'sort_order')) {
        $pdo->exec("ALTER TABLE articles ADD COLUMN sort_order INT NOT NULL DEFAULT 0");
        $pdo->exec("SET @row_num := 0");
        $pdo->exec("UPDATE articles SET sort_order = (@row_num := @row_num + 1) ORDER BY published_at DESC, id DESC");
        $cliOut("Stĺpec 'sort_order' bol pridaný a inicializovaný.\n");
    }

    if (!columnExists($pdo, 'articles', 'pdf_file')) {
        $pdo->exec("ALTER TABLE articles ADD COLUMN pdf_file VARCHAR(255) NULL DEFAULT NULL AFTER excerpt");
        $cliOut("Migrácia: articles.pdf_file pridané.\n");
    }

    // ── Migrácia: category stĺpec (odborné / popularizačné články) ────
    if (!columnExists($pdo, 'articles', 'category')) {
        $pdo->exec("ALTER TABLE articles ADD COLUMN category VARCHAR(32) NOT NULL DEFAULT 'odborne' COMMENT 'odborne = odborný článok, popularne = popularizačný (pre pacientov/verejnosť)' AFTER excerpt");
        $cliOut("Stĺpec 'category' bol pridaný do articles.\n");
    }
    $catIdx = $pdo->query("SHOW INDEX FROM articles WHERE Key_name = 'idx_articles_category'");
    if (!$catIdx->fetch()) {
        $pdo->exec("ALTER TABLE articles ADD INDEX idx_articles_category (category)");
        $cliOut("Index 'idx_articles_category' pridaný do articles.\n");
    }

    // ── Číselník akademických a iných titulov ───────────────────────
    $titleCodebookSql = "CREATE TABLE IF NOT EXISTS title_codebook (
        id SMALLINT AUTO_INCREMENT PRIMARY KEY,
        type ENUM('before', 'after') NOT NULL COMMENT 'before = pred menom, after = za menom',
        title VARCHAR(50) NOT NULL COMMENT 'Titul (napr. MUDr., PhD.)',
        sort_order SMALLINT NOT NULL DEFAULT 100 COMMENT 'Poradie zobrazenia (nižšie = skôr)',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uq_title_codebook_type_title (type, title),
        INDEX idx_title_codebook_type (type),
        INDEX idx_title_codebook_sort (sort_order)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    $pdo->exec($titleCodebookSql);
    $cliOut("Tabuľka 'title_codebook' bola úspešne vytvorená alebo už existuje.\n");

    // Seed: tituly pred menom — akademické a odborné tituly SR/ČR
    $titleBeforeSeedSql = "INSERT IGNORE INTO title_codebook (type, title, sort_order) VALUES
        ('before', 'prof.',       10),
        ('before', 'doc.',        20),
        ('before', 'MUDr.',       30),
        ('before', 'MDDr.',       35),
        ('before', 'MVDr.',       40),
        ('before', 'RNDr.',       50),
        ('before', 'PhDr.',       55),
        ('before', 'JUDr.',       60),
        ('before', 'PaedDr.',     65),
        ('before', 'PhMr.',       70),
        ('before', 'Mgr.',        75),
        ('before', 'Mgr. art.',   76),
        ('before', 'Ing.',        80),
        ('before', 'Ing. arch.',  81),
        ('before', 'Bc.',         85),
        ('before', 'BcA.',        86),
        ('before', 'ThDr.',       90),
        ('before', 'ThLic.',      91),
        ('before', 'ThMgr.',      92),
        ('before', 'Dr.',         95),
        ('before', 'Dr. h. c.',   96),
        ('before', 'Dipl. Ing.', 100)";
    $pdo->exec($titleBeforeSeedSql);
    $cliOut("Seed dáta titulov pred menom boli vložené (duplicity ignorované).\n");

    // Seed: tituly za menom — vedecké hodnosti a medzinárodné certifikácie
    $titleAfterSeedSql = "INSERT IGNORE INTO title_codebook (type, title, sort_order) VALUES
        ('after', 'PhD.',    10),
        ('after', 'Ph.D.',   11),
        ('after', 'CSc.',    20),
        ('after', 'DrSc.',   25),
        ('after', 'DSc.',    26),
        ('after', 'DBA',     30),
        ('after', 'MBA',     35),
        ('after', 'MSc.',    40),
        ('after', 'LL.M.',   45),
        ('after', 'MPH',     50),
        ('after', 'MHA',     51),
        ('after', 'MPA',     52),
        ('after', 'MPHA',    53),
        ('after', 'MPM',     54),
        ('after', 'FRCPS',   60),
        ('after', 'FACP',    61),
        ('after', 'FRCP',    62),
        ('after', 'dis.',    80),
        ('after', 'DiS.',    81)";
    $pdo->exec($titleAfterSeedSql);
    $cliOut("Seed dáta titulov za menom boli vložené (duplicity ignorované).\n");

    // ── Číselník štátov ─────────────────────────────────────────────
    $pdo->exec("CREATE TABLE IF NOT EXISTS codebook_countries (
        id SMALLINT AUTO_INCREMENT PRIMARY KEY,
        code CHAR(2) NOT NULL COMMENT 'ISO 3166-1 alpha-2',
        name_sk VARCHAR(100) NOT NULL COMMENT 'Názov štátu v slovenčine',
        sort_order SMALLINT NOT NULL DEFAULT 100,
        UNIQUE KEY uq_codebook_countries_code (code),
        INDEX idx_codebook_countries_sort (sort_order)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    $cliOut("Tabuľka 'codebook_countries' bola úspešne vytvorená alebo už existuje.\n");

    $pdo->exec("INSERT IGNORE INTO codebook_countries (code, name_sk, sort_order) VALUES
        ('SK','Slovenská republika',1),('CZ','Česká republika',2),('AT','Rakúsko',3),
        ('HU','Maďarsko',4),('PL','Poľsko',5),('DE','Nemecko',6),('UA','Ukrajina',7),
        ('AF','Afganistan',100),('AL','Albánsko',101),('DZ','Alžírsko',102),
        ('AD','Andorra',103),('AO','Angola',104),('AG','Antigua a Barbuda',105),
        ('AR','Argentína',106),('AM','Arménsko',107),('AU','Austrália',108),
        ('AZ','Azerbajdžan',109),('BS','Bahamy',110),('BH','Bahrajn',111),
        ('BD','Bangladéš',112),('BB','Barbados',113),('BE','Belgicko',114),
        ('BZ','Belize',115),('BJ','Benin',116),('BT','Bhután',117),
        ('BY','Bielorusko',118),('BO','Bolívia',119),('BA','Bosna a Hercegovina',120),
        ('BW','Botswana',121),('BR','Brazília',122),('BN','Brunej',123),
        ('BG','Bulharsko',124),('BF','Burkina Faso',125),('BI','Burundi',126),
        ('CL','Čile',127),('CN','Čína',128),('ME','Čierna Hora',129),
        ('TD','Čad',130),('DK','Dánsko',131),('DM','Dominika',132),
        ('DO','Dominikánska republika',133),('DJ','Džibutsko',134),
        ('EG','Egypt',135),('EC','Ekvádor',136),('ER','Eritrea',137),
        ('EE','Estónsko',138),('ET','Etiópia',139),('FJ','Fidži',140),
        ('PH','Filipíny',141),('FI','Fínsko',142),('FR','Francúzsko',143),
        ('GA','Gabon',144),('GM','Gambia',145),('GH','Ghana',146),
        ('GD','Grenada',147),('GE','Gruzínsko',148),('GT','Guatemala',149),
        ('GN','Guinea',150),('GW','Guinea-Bissau',151),('GY','Guyana',152),
        ('HT','Haiti',153),('NL','Holandsko',154),('HN','Honduras',155),
        ('HR','Chorvátsko',156),('ID','Indonézia',157),('IQ','Irak',158),
        ('IR','Irán',159),('IE','Írsko',160),('IS','Island',161),
        ('IL','Izrael',162),('JM','Jamajka',163),('JP','Japonsko',164),
        ('YE','Jemen',165),('JO','Jordánsko',166),('ZA','Južná Afrika',167),
        ('SS','Južný Sudán',168),('KH','Kambodža',169),('CM','Kamerun',170),
        ('CA','Kanada',171),('QA','Katar',172),('KZ','Kazachstan',173),
        ('KE','Keňa',174),('CY','Cyprus',175),('KI','Kiribati',176),
        ('CO','Kolumbia',177),('KM','Komory',178),('CG','Kongo',179),
        ('CD','Konžská demokratická republika',180),('KP','Kórea (KĽDR)',181),
        ('KR','Kórea (republika)',182),('XK','Kosovo',183),('CR','Kostarika',184),
        ('CU','Kuba',185),('KW','Kuvajt',186),('KG','Kirgizsko',187),
        ('LA','Laos',188),('LS','Lesotho',189),('LB','Libanon',190),
        ('LR','Libéria',191),('LY','Líbya',192),('LI','Lichtenštajnsko',193),
        ('LT','Litva',194),('LV','Lotyšsko',195),('LU','Luxembursko',196),
        ('MG','Madagaskar',197),('MK','Macedónsko',198),('MW','Malawi',199),
        ('MV','Maldivy',200),('MY','Malajzia',201),('ML','Mali',202),
        ('MT','Malta',203),('MA','Maroko',204),('MH','Marshallove ostrovy',205),
        ('MR','Mauritánia',206),('MU','Mauritius',207),('MX','Mexiko',208),
        ('FM','Mikronézia',209),('MD','Moldavsko',210),('MC','Monako',211),
        ('MN','Mongolsko',212),('MZ','Mozambik',213),('MM','Mjanmarsko',214),
        ('NA','Namíbia',215),('NR','Nauru',216),('NP','Nepál',217),
        ('NE','Niger',218),('NG','Nigéria',219),('NI','Nikaragua',220),
        ('NO','Nórsko',221),('NZ','Nový Zéland',222),('OM','Omán',223),
        ('PK','Pakistan',224),('PW','Palau',225),('PA','Panama',226),
        ('PG','Papua Nová Guinea',227),('PY','Paraguaj',228),('PE','Peru',229),
        ('PT','Portugalsko',230),('RO','Rumunsko',231),('RU','Rusko',232),
        ('RW','Rwanda',233),('SB','Šalamúnove ostrovy',234),('SM','San Maríno',235),
        ('SA','Saudská Arábia',236),('SN','Senegal',237),('SC','Seychely',238),
        ('SL','Sierra Leone',239),('SG','Singapur',240),('SI','Slovinsko',241),
        ('SO','Somálsko',242),('RS','Srbsko',243),('LK','Srí Lanka',244),
        ('SD','Sudán',245),('SR','Surinam',246),('SZ','Svazijsko',247),
        ('SY','Sýria',248),('ST','Svätý Tomáš a Princov ostrov',249),
        ('VC','Svätý Vincent a Grenadíny',250),('KN','Svätý Krištof a Nevis',251),
        ('LC','Svätá Lucia',252),('ES','Španielsko',253),('SE','Švédsko',254),
        ('CH','Švajčiarsko',255),('TJ','Tadžikistan',256),('TZ','Tanzánia',257),
        ('TH','Thajsko',258),('TL','Východný Timor',259),('TG','Togo',260),
        ('TO','Tonga',261),('TT','Trinidad a Tobago',262),('TN','Tunisko',263),
        ('TR','Turecko',264),('TM','Turkménsko',265),('TV','Tuvalu',266),
        ('UG','Uganda',267),('UY','Uruguaj',268),('UZ','Uzbekistan',269),
        ('VU','Vanuatu',270),('VA','Vatikán',271),('VE','Venezuela',272),
        ('VN','Vietnam',273),('GB','Veľká Británia',274),('US','Spojené štáty americké',275),
        ('AE','Spojené arabské emiráty',276),('CF','Stredoafrická republika',277),
        ('WS','Samoa',278),('ZM','Zambia',279),('ZW','Zimbabwe',280)");
    $cliOut("Seed dáta štátov boli vložené (duplicity ignorované).\n");

    // ── Číselník krajov SR ───────────────────────────────────────────
    $pdo->exec("CREATE TABLE IF NOT EXISTS codebook_regions (
        id TINYINT AUTO_INCREMENT PRIMARY KEY,
        code CHAR(2) NOT NULL COMMENT 'Kód kraja (napr. BA)',
        name VARCHAR(80) NOT NULL COMMENT 'Názov kraja',
        country_code CHAR(2) NOT NULL DEFAULT 'SK',
        sort_order TINYINT NOT NULL DEFAULT 10,
        UNIQUE KEY uq_codebook_regions_code (code),
        INDEX idx_codebook_regions_country (country_code),
        CONSTRAINT fk_codebook_regions_country FOREIGN KEY (country_code) REFERENCES codebook_countries(code) ON DELETE RESTRICT ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    $cliOut("Tabuľka 'codebook_regions' bola úspešne vytvorená alebo už existuje.\n");

    // Idempotentné pridanie FK na existujúcich DB
    try {
        $fkCheck = $pdo->prepare(
            "SELECT 1 FROM information_schema.TABLE_CONSTRAINTS
             WHERE TABLE_SCHEMA = DATABASE()
               AND TABLE_NAME = 'codebook_regions'
               AND CONSTRAINT_NAME = 'fk_codebook_regions_country'"
        );
        $fkCheck->execute();
        if (!$fkCheck->fetch()) {
            $pdo->exec("ALTER TABLE codebook_regions ADD CONSTRAINT fk_codebook_regions_country FOREIGN KEY (country_code) REFERENCES codebook_countries(code) ON DELETE RESTRICT ON UPDATE CASCADE");
            $cliOut("FK codebook_regions(country_code) -> codebook_countries(code) pridané.\n");
        }
    } catch (\PDOException $e) {
        error_log('setup_db codebook_regions FK migration error: ' . $e->getMessage());
    }

    $pdo->exec("INSERT IGNORE INTO codebook_regions (code, name, country_code, sort_order) VALUES
        ('BL','Bratislavský kraj','SK',1),
        ('TA','Trnavský kraj','SK',2),
        ('TC','Trenčiansky kraj','SK',3),
        ('NI','Nitriansky kraj','SK',4),
        ('ZI','Žilinský kraj','SK',5),
        ('BC','Banskobystrický kraj','SK',6),
        ('PV','Prešovský kraj','SK',7),
        ('KI','Košický kraj','SK',8)");
    $cliOut("Seed dáta krajov SR boli vložené (duplicity ignorované).\n");

    // ── Číselník okresov SR ──────────────────────────────────────────
    $pdo->exec("CREATE TABLE IF NOT EXISTS codebook_districts (
        id SMALLINT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(80) NOT NULL COMMENT 'Názov okresu',
        region_code CHAR(2) NOT NULL COMMENT 'Kód kraja',
        sort_order SMALLINT NOT NULL DEFAULT 100,
        UNIQUE KEY uq_codebook_districts_name (name),
        INDEX idx_codebook_districts_region (region_code)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    $cliOut("Tabuľka 'codebook_districts' bola úspešne vytvorená alebo už existuje.\n");

    $pdo->exec("INSERT IGNORE INTO codebook_districts (name, region_code, sort_order) VALUES
        ('Bratislava I','BL',1),('Bratislava II','BL',2),('Bratislava III','BL',3),
        ('Bratislava IV','BL',4),('Bratislava V','BL',5),('Malacky','BL',6),
        ('Pezinok','BL',7),('Senec','BL',8),
        ('Dunajská Streda','TA',10),('Galanta','TA',11),('Hlohovec','TA',12),
        ('Piešťany','TA',13),('Senica','TA',14),('Skalica','TA',15),('Trnava','TA',16),
        ('Bánovce nad Bebravou','TC',20),('Ilava','TC',21),('Myjava','TC',22),
        ('Nové Mesto nad Váhom','TC',23),('Partizánske','TC',24),
        ('Považská Bystrica','TC',25),('Púchov','TC',26),('Trenčín','TC',27),
        ('Komárno','NI',30),('Levice','NI',31),('Nitra','NI',32),
        ('Nové Zámky','NI',33),('Šaľa','NI',34),('Topoľčany','NI',35),
        ('Zlaté Moravce','NI',36),
        ('Bytča','ZI',40),('Čadca','ZI',41),('Dolný Kubín','ZI',42),
        ('Kysucké Nové Mesto','ZI',43),('Liptovský Mikuláš','ZI',44),
        ('Martin','ZI',45),('Námestovo','ZI',46),('Ružomberok','ZI',47),
        ('Turčianske Teplice','ZI',48),('Tvrdošín','ZI',49),('Žilina','ZI',50),
        ('Banská Bystrica','BC',60),('Banská Štiavnica','BC',61),('Brezno','BC',62),
        ('Detva','BC',63),('Krupina','BC',64),('Lučenec','BC',65),('Poltár','BC',66),
        ('Revúca','BC',67),('Rimavská Sobota','BC',68),('Veľký Krtíš','BC',69),
        ('Zvolen','BC',70),('Žarnovica','BC',71),('Žiar nad Hronom','BC',72),
        ('Bardejov','PV',80),('Humenné','PV',81),('Kežmarok','PV',82),
        ('Levoča','PV',83),('Medzilaborce','PV',84),('Poprad','PV',85),
        ('Prešov','PV',86),('Sabinov','PV',87),('Snina','PV',88),
        ('Spišská Stará Ves','PV',89),('Stará Ľubovňa','PV',90),
        ('Stropkov','PV',91),('Vranov nad Topľou','PV',92),
        ('Gelnica','KI',100),('Košice I','KI',101),('Košice II','KI',102),
        ('Košice III','KI',103),('Košice IV','KI',104),('Košice-okolie','KI',105),
        ('Michalovce','KI',106),('Rožňava','KI',107),('Sobrance','KI',108),
        ('Spišská Nová Ves','KI',109),('Trebišov','KI',110)");
    $cliOut("Seed dáta okresov SR boli vložené (duplicity ignorované).\n");

    // ── Číselník obcí SR s PSČ ───────────────────────────────────────
    $pdo->exec("CREATE TABLE IF NOT EXISTS codebook_municipalities (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL COMMENT 'Názov obce',
        district_name VARCHAR(80) NOT NULL COMMENT 'Okres',
        region_code CHAR(2) NOT NULL COMMENT 'Kód kraja',
        zip_code CHAR(5) NOT NULL COMMENT 'PSČ (5 číslic)',
        sort_order INT NOT NULL DEFAULT 100,
        UNIQUE KEY uq_codebook_mun_name_district (name, district_name),
        INDEX idx_codebook_mun_district (district_name),
        INDEX idx_codebook_mun_region (region_code),
        INDEX idx_codebook_mun_zip (zip_code)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    $cliOut("Tabuľka 'codebook_municipalities' bola úspešne vytvorená alebo už existuje.\n");
    $cliOut("Poznámka: Pre import všetkých obcí SR spustite seed_municipalities_sk.php\n");

    // ── Objednávky platených publikácií (e-knihy) ────────────────────
    // Publikácia sama je definovaná v kóde (publications_common.php), v DB
    // ostáva len objednávka. `publication_title` je úmyselná denormalizácia —
    // objednávka musí ostať čitateľná aj keď sa názov v katalógu neskôr zmení
    // alebo publikácia z katalógu odíde.
    //
    // Objednávka nie je viazaná na účet: kupujúci nemusí byť registrovaný,
    // identifikuje ho variabilný symbol + prístupový token z e-mailu.
    // Token sa v DB neukladá v žiadnej podobe — odvodzuje sa HMAC-om
    // z `token_salt` a ID objednávky (publicationOrderToken()), takže
    // prepísaním soli sa už odoslaný odkaz zneplatní.
    $publicationOrdersSql = "CREATE TABLE IF NOT EXISTS publication_orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        variable_symbol VARCHAR(12) NULL COMMENT 'Variabilný symbol platby (rok + ID); dopĺňa sa po INSERT z prideleného ID',
        publication_slug VARCHAR(100) NOT NULL,
        publication_title VARCHAR(255) NOT NULL COMMENT 'Názov v čase objednávky — objednávka musí ostať čitateľná aj po zmene katalógu',
        formats VARCHAR(100) NOT NULL COMMENT 'CSV kódov formátov, napr. pdf,epub',
        amount_eur DECIMAL(8,2) NOT NULL,
        currency CHAR(3) NOT NULL DEFAULT 'EUR',
        buyer_email VARCHAR(255) NOT NULL,
        buyer_name VARCHAR(255) NOT NULL DEFAULT '',
        buyer_company VARCHAR(255) NOT NULL DEFAULT '',
        buyer_company_id VARCHAR(20) NOT NULL DEFAULT '',
        buyer_tax_id VARCHAR(20) NOT NULL DEFAULT '',
        buyer_address VARCHAR(500) NOT NULL DEFAULT '',
        buyer_note VARCHAR(1000) NOT NULL DEFAULT '',
        token_salt CHAR(32) NOT NULL COMMENT 'Soľ pre HMAC prístupového tokenu; prepísaním sa odkaz z e-mailu zneplatní',
        status ENUM('awaiting_payment', 'paid', 'cancelled') NOT NULL DEFAULT 'awaiting_payment',
        payment_due_at DATETIME NULL,
        paid_at DATETIME NULL,
        cancelled_at DATETIME NULL,
        payment_note VARCHAR(500) NULL,
        access_expires_at DATETIME NULL,
        download_count INT NOT NULL DEFAULT 0,
        last_download_at DATETIME NULL,
        last_download_format VARCHAR(10) NULL,
        created_ip VARCHAR(45) NULL,
        created_user_agent VARCHAR(255) NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY uq_publication_orders_vs (variable_symbol),
        INDEX idx_publication_orders_status (status),
        INDEX idx_publication_orders_email (buyer_email),
        INDEX idx_publication_orders_slug (publication_slug),
        INDEX idx_publication_orders_created (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    $pdo->exec($publicationOrdersSql);
    $cliOut("Tabuľka 'publication_orders' bola úspešne vytvorená alebo už existuje.\n");

    // ── Evidencia súhlasov k digitálnemu obsahu (migrácia 2026-10-03) ───
    // Objednávkový formulár oba súhlasy vynucuje serverovo, ale neukladal ich.
    // Bez záznamu predávajúci nedokáže preukázať, že kupujúci výslovne požiadal
    // o dodanie pred uplynutím lehoty na odstúpenie a bol poučený o strate
    // tohto práva — teda presne to, o čo sa opiera § 19 ods. 1 písm. l)
    // zákona č. 108/2024 Z. z. Ukladáme čas a znenie podmienok, nie samotný
    // text súhlasu (ten je verzovaný v obchodne-podmienky.php).
    //
    // DDL v MariaDB nie je transakčné, preto je migrácia idempotentná cez
    // columnExists() namiesto obalenia transakciou.
    // Rollback:
    //   ALTER TABLE publication_orders
    //     DROP COLUMN consent_terms_at,
    //     DROP COLUMN consent_delivery_at,
    //     DROP COLUMN consent_terms_version;
    $publicationConsentColumns = [
        'consent_terms_at' => "ALTER TABLE publication_orders
            ADD COLUMN consent_terms_at DATETIME NULL
            COMMENT 'Kedy kupujúci potvrdil obchodné podmienky a zásady ochrany údajov'
            AFTER buyer_note",
        'consent_delivery_at' => "ALTER TABLE publication_orders
            ADD COLUMN consent_delivery_at DATETIME NULL
            COMMENT 'Kedy kupujúci výslovne požiadal o dodanie pred uplynutím lehoty na odstúpenie a vzal na vedomie stratu práva odstúpiť'
            AFTER consent_terms_at",
        'consent_terms_version' => "ALTER TABLE publication_orders
            ADD COLUMN consent_terms_version VARCHAR(20) NULL
            COMMENT 'Verzia obchodných podmienok platná v čase objednávky'
            AFTER consent_delivery_at",
    ];

    foreach ($publicationConsentColumns as $publicationConsentColumn => $publicationConsentSql) {
        if (columnExists($pdo, 'publication_orders', $publicationConsentColumn)) {
            $cliOut("Stĺpec 'publication_orders." . $publicationConsentColumn . "' už existuje.\n");
            continue;
        }
        $pdo->exec($publicationConsentSql);
        $cliOut("Stĺpec 'publication_orders." . $publicationConsentColumn . "' bol pridaný.\n");
    }

} catch (\PDOException $e) {
    $cliOut("Chyba pri vytváraní tabuľky: " . $e->getMessage());
    if (php_sapi_name() === 'cli') {
        exit(1);
    }
}

// ── Migrácie ───────────────────────────────────────────────────────────────
//
// Základná schéma je v tomto skripte, ale niektoré tabuľky vznikajú len
// v samostatných migračných skriptoch `add_*_migration.php` (napr. drugs,
// clinical_trials, partner_providers). `setup_db.php` ich teraz spúšťa
// sám, takže jeden príkaz zabezpečí celú schému a `schema_migrations`
// zaznamená, čo už prebehlo.
//
// DDL v MariaDB nie je transakčné, preto sú všetky migračné skripty
// idempotentné a možno ich opakovane spustiť.
try {
    schemaMigrationTableExists($pdo);
    $cliOut("\n── Migrácie ─────────────────────────────────────────\n");
    $migrationSummary = runPendingSchemaMigrations($pdo, __DIR__, $cliOut);

    $failedMigrations = array_filter(
        $migrationSummary,
        static fn (string $state): bool => $state === 'zlyhala' || $state === 'nepodarilo sa spustiť'
    );
    if ($failedMigrations !== []) {
        $cliOut("\nNiektoré migrácie zlyhali: " . implode(', ', array_keys($failedMigrations)) . "\n");
        if (php_sapi_name() === 'cli') {
            exit(1);
        }
    }
} catch (\PDOException $e) {
    $cliOut("Chyba pri spúšťaní migrácií: " . $e->getMessage() . "\n");
    if (php_sapi_name() === 'cli') {
        exit(1);
    }
}
