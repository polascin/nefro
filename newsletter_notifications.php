<?php

declare(strict_types=1);
require_once __DIR__ . '/newsletter_consent_audit.php';

require_once __DIR__ . '/email_verification.php';
require_once __DIR__ . '/site_changelog.php';

const NEWSLETTER_UNSUBSCRIBE_DEFAULT_TTL = 2592000; // 30 dní
const NEWSLETTER_UNSUBSCRIBE_MAX_TTL     = 2592000; // 30 dní
const NEWSLETTER_RETRY_BASE_SECONDS      = 60;
const NEWSLETTER_RETRY_MAX_SECONDS       = 86400; // 24 hodín

if (!function_exists('newsletterRetryDelay')) {
    function newsletterRetryDelay(int $attempt): int
    {
        $attempt = max(1, $attempt);
        // Exponenciálny backoff: 60 * 2^(attempt-1) s vrcholom 24 h
        $delay = NEWSLETTER_RETRY_BASE_SECONDS * (int) pow(2, min($attempt - 1, 10));
        $delay = min($delay, NEWSLETTER_RETRY_MAX_SECONDS);
        // Jitter ±20 % proti thundering herd
        $jitter = (int) round($delay * 0.2 * ((mt_rand() / mt_getrandmax()) * 2 - 1));
        return max(0, $delay + $jitter);
    }
}

if (!function_exists('newsletterShouldShutdown')) {
    function newsletterShouldShutdown(): bool
    {
        if (function_exists('pcntl_signal_dispatch')) {
            pcntl_signal_dispatch();
        }
        return (bool) ($GLOBALS['__newsletterShutdown'] ?? false);
    }
}

if (!function_exists('acquireNewsletterProcessLock')) {
    function acquireNewsletterProcessLock(PDO $pdo, string $lockName, int $timeoutSeconds = 0): bool
    {
        $lockName = 'nefro:' . preg_replace('/[^a-z0-9_-]/i', '_', $lockName);
        $timeoutSeconds = max(0, min(30, $timeoutSeconds));
        $stmt = $pdo->prepare('SELECT GET_LOCK(:lock_name, :timeout_seconds)');
        $stmt->bindValue(':lock_name', mb_substr($lockName, 0, 64), PDO::PARAM_STR);
        $stmt->bindValue(':timeout_seconds', $timeoutSeconds, PDO::PARAM_INT);
        $stmt->execute();
        return (int) $stmt->fetchColumn() === 1;
    }
}

if (!function_exists('releaseNewsletterProcessLock')) {
    function releaseNewsletterProcessLock(PDO $pdo, string $lockName): void
    {
        $lockName = 'nefro:' . preg_replace('/[^a-z0-9_-]/i', '_', $lockName);
        $stmt = $pdo->prepare('SELECT RELEASE_LOCK(:lock_name)');
        $stmt->execute(['lock_name' => mb_substr($lockName, 0, 64)]);
    }
}

/* ── Stav fronty a lease ───────────────────────────────────────────────────
 * SMTP odoslanie nesmie prebiehať v otvorenej transakcii. Pád procesu po
 * odoslaní a pred commitom by pri rollbacku vrátil riadok do stavu `pending`
 * a nasledujúci beh by poslal ten istý e-mail znova — pri dávke by to
 * znamenalo duplicitné rozoslanie celej dávky.
 *
 * Preto sa používa trojstupňový postup:
 *   1. v krátkej transakcii sa riadky označia ako `sending` (lease),
 *   2. e-mail sa odošle bez transakcie,
 *   3. každý zápis stavu je samostatná autokmit transakcia.
 *
 * Stav `sending` musí byť v ENUM stĺpca `status` — pozri
 * add_newsletter_sending_status_migration.php. Kým migrácia nebehla,
 * pracujeme s pôvodným postupom (odoslanie v transakcii) a píšeme do logu,
 * aby sa posielanie noviniek nezastavilo.
 * ──────────────────────────────────────────────────────────────────────── */

/** Lease: po koľkých minútach sa ohlásený riadok považuje za zanechaný. */
const NEWSLETTER_SENDING_LEASE_SECONDS = 900;

if (!function_exists('newsletterQueueTable')) {
    /** @return list<string> */
    function newsletterQueueTable(): array
    {
        return ['article_newsletter_queue', 'nl_sub_queue'];
    }
}

if (!function_exists('newsletterQueueSupportsSending')) {
    /**
     * Podporuje tabuľka stav `sending` v ENUM stĺpca `status`?
     *
     * Kým migrácia `add_newsletter_sending_status_migration.php` nebehla,
     * stav v schéme chýba a `UPDATE … SET status='sending'` by spadol.
     */
    function newsletterQueueSupportsSending(PDO $pdo, string $table): bool
    {
        static $cache = [];
        if (isset($cache[$table])) {
            return $cache[$table];
        }

        $stmt = $pdo->prepare(
            "SELECT COLUMN_TYPE FROM INFORMATION_SCHEMA.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :table AND COLUMN_NAME = 'status'"
        );
        $stmt->execute(['table' => $table]);
        $type = $stmt->fetchColumn();

        $cache[$table] = $type !== false && stripos((string) $type, "'sending'") !== false;

        return $cache[$table];
    }
}

if (!function_exists('newsletterReclaimStaleSending')) {
    /**
     * Vráti zanedbané riadky v stave `sending` späť do fronty.
     *
     * Worker označí riadok ako `sending` ešte pred odoslaním (aby ho dva
     * workery nevyzdvihli) a stav zapíše až po odoslaní. Ak proces zomrie
     * medzi týmito bodmi, riadok zostane visieť v `sending`. Po uplynutí
     * lehoty ho vrátime do `pending` s pripočítaným pokusom: e-mail sa môže
     * poslať znova, čo je prijateľnejšie než trvalá strata e-mailu.
     */
    function newsletterReclaimStaleSending(PDO $pdo, string $table, int $leaseSeconds = NEWSLETTER_SENDING_LEASE_SECONDS): int
    {
        if (!in_array($table, newsletterQueueTable(), true)) {
            throw new \InvalidArgumentException('Neznáma newsletter fronta: ' . $table);
        }

        $stmt = $pdo->prepare(
            "UPDATE `{$table}`
             SET status = 'pending',
                 attempts = attempts + 1,
                 next_attempt_at = NOW(),
                 last_error = :reason
             WHERE status = 'sending'
               AND sent_at IS NULL
               AND updated_at < DATE_SUB(NOW(), INTERVAL :lease_minutes MINUTE)"
        );
        $stmt->bindValue(':lease_minutes', max(1, (int) ceil($leaseSeconds / 60)), \PDO::PARAM_INT);
        $stmt->bindValue(
            ':reason',
            'Predchádzajúci beh newsletter workera sa nedokončil, položka sa vracia do fronty.',
            \PDO::PARAM_STR
        );
        $stmt->execute();

        return $stmt->rowCount();
    }
}

if (!function_exists('newsletterClaimQueueRows')) {
    /**
     * Vyberie a označí riadky fronty ako `sending` (lease).
     *
     * Výber aj označenie prebiehajú v jednej krátkej transakcii s `FOR UPDATE`,
     * aby dva workery nevyzdvihli tie isté riadky. Transakcia sa končí pred
     * samotným odoslaním e-mailov.
     *
     * Ak schéma zatiaľ neobsahuje stav `sending` (migrácia nebehla), riadky
     * sa iba vyberú a transakcia zostane otvorená do konca cyklu — správanie
     * je potom rovnaké ako pôvodne, teda odoslanie v transakcii.
     *
     * @return list<int> ID vybraných riadkov.
     */
    function newsletterClaimQueueRows(PDO $pdo, string $table, int $limit, int $maxAttempts): array
    {
        if (!in_array($table, newsletterQueueTable(), true)) {
            throw new \InvalidArgumentException('Neznáma newsletter fronta: ' . $table);
        }

        $supportsSending = newsletterQueueSupportsSending($pdo, $table);

        $pdo->beginTransaction();
        try {
            $selectStmt = $pdo->prepare(
                "SELECT id FROM `{$table}`
                 WHERE status IN ('pending', 'failed')
                   AND attempts < :max_attempts
                   AND next_attempt_at <= NOW()
                   AND sent_at IS NULL
                 ORDER BY next_attempt_at ASC, id ASC
                 LIMIT :limit_rows
                 FOR UPDATE"
            );
            $selectStmt->bindValue(':max_attempts', $maxAttempts, \PDO::PARAM_INT);
            $selectStmt->bindValue(':limit_rows', $limit, \PDO::PARAM_INT);
            $selectStmt->execute();

            $ids = array_values(array_map('intval', $selectStmt->fetchAll(\PDO::FETCH_COLUMN)));
            if ($ids === []) {
                $pdo->commit();
                return [];
            }

            if ($supportsSending) {
                $claimStmt = $pdo->prepare(
                    "UPDATE `{$table}` SET status = 'sending' WHERE id IN ("
                    . implode(',', $ids)
                    . ')'
                );
                $claimStmt->execute();
                $pdo->commit();
            }

            // Bez stavu `sending` nechávame transakciu otvorenú: ňou zostávajú
            // vybrané riadky zamknuté (FOR UPDATE) do konca cyklu.

            return $ids;
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }
}

if (!function_exists('getNewsletterUnsubscribeSecret')) {
    function getNewsletterUnsubscribeSecret(): string
    {
        static $secret = null;
        if ($secret !== null) {
            return $secret;
        }

        $rawSecret = '';
        try {
            $env = loadAppConfig();
            $rawSecret = trim((string) ($env['NEWSLETTER_UNSUBSCRIBE_SECRET'] ?? ''));
        } catch (\RuntimeException $e) {
            error_log('Newsletter secret config loading failed: ' . $e->getMessage());
        }

        if ($rawSecret === '') {
            if (isAppLocalDev()) {
                $rawSecret = _getDevNewsletterUnsubscribeSecret();
            } else {
                throw new \RuntimeException(
                    'NEWSLETTER_UNSUBSCRIBE_SECRET is not configured in env.ini. ' .
                    'This is mandatory for production environments.'
                );
            }
        }

        $secret = hash('sha256', $rawSecret);
        return $secret;
    }
}

if (!function_exists('_getDevNewsletterUnsubscribeSecret')) {
    function _getDevNewsletterUnsubscribeSecret(): string
    {
        $path = sys_get_temp_dir() . '/nefro-newsletter-unsub-' . md5(__DIR__) . '.secret';
        if (is_file($path)) {
            $stored = @file_get_contents($path);
            if ($stored !== false && trim($stored) !== '') {
                return trim($stored);
            }
        }
        $raw = bin2hex(random_bytes(32));
        @file_put_contents($path, $raw, LOCK_EX);
        error_log('SECURITY WARNING: NEWSLETTER_UNSUBSCRIBE_SECRET is not set in env.ini. Generated temporary dev key: ' . $path);
        return $raw;
    }
}

if (!function_exists('buildNewsletterUnsubscribeSignature')) {
    function buildNewsletterUnsubscribeSignature(int $userId, string $email, int $expiresAt): string
    {
        $normalizedEmail = strtolower(trim($email));
        $payload = $userId . '|' . $normalizedEmail . '|' . $expiresAt;
        return hash_hmac('sha256', $payload, getNewsletterUnsubscribeSecret());
    }
}

if (!function_exists('buildNewsletterUnsubscribeUrl')) {
    function buildNewsletterUnsubscribeUrl(int $userId, string $email, int $ttlSeconds = NEWSLETTER_UNSUBSCRIBE_DEFAULT_TTL): string
    {
        $ttlSeconds = max(3600, min(NEWSLETTER_UNSUBSCRIBE_MAX_TTL, $ttlSeconds));
        $expiresAt = time() + $ttlSeconds;
        $signature = buildNewsletterUnsubscribeSignature($userId, $email, $expiresAt);

        return getAppBaseUrl() . '/newsletter_unsubscribe.php?uid=' . urlencode((string) $userId)
            . '&exp=' . urlencode((string) $expiresAt)
            . '&sig=' . urlencode($signature);
    }
}

if (!function_exists('verifyNewsletterUnsubscribeSignature')) {
    function verifyNewsletterUnsubscribeSignature(int $userId, string $email, int $expiresAt, string $signature): bool
    {
        if ($userId <= 0 || $expiresAt <= 0 || trim($signature) === '') {
            return false;
        }

        if ($expiresAt < time()) {
            return false;
        }

        if ($expiresAt > (time() + NEWSLETTER_UNSUBSCRIBE_MAX_TTL)) {
            return false;
        }

        $expected = buildNewsletterUnsubscribeSignature($userId, $email, $expiresAt);
        return hash_equals($expected, trim($signature));
    }
}

if (!function_exists('enqueueArticleNewsletterEmails')) {
    function enqueueArticleNewsletterEmails(PDO $pdo, int $articleId): int
    {
        if ($articleId <= 0) {
            return 0;
        }

        $articleStmt = $pdo->prepare("SELECT id, category FROM articles WHERE id = :id AND is_published = 1 LIMIT 1");
        $articleStmt->execute(['id' => $articleId]);
        $article = $articleStmt->fetch();
        if (!$article || in_array((string) ($article['category'] ?? ''), ['cheatsheet', 'tool'], true)) {
            return 0;
        }

        $insertSql = "INSERT IGNORE INTO article_newsletter_queue (article_id, user_id, email, status, next_attempt_at)
            SELECT :article_id, u.id, u.email, 'pending', NOW()
            FROM users u
            WHERE u.newsletter_consent = 1
              AND u.is_active = 1
              AND u.email_verified_at IS NOT NULL
              AND u.email IS NOT NULL
              AND u.email <> ''";

        $stmt = $pdo->prepare($insertSql);
        $stmt->execute(['article_id' => $articleId]);
        $userCount = (int) $stmt->rowCount();

        // Anonymní odberatelia (newsletter_subscribers)
        $subInsertSql = "INSERT IGNORE INTO nl_sub_queue (article_id, subscriber_id, email, status, next_attempt_at)
            SELECT :article_id, s.id, s.email, 'pending', NOW()
            FROM newsletter_subscribers s
            WHERE s.verified_at IS NOT NULL
              AND s.unsubscribed_at IS NULL
              AND s.email IS NOT NULL
              AND s.email <> ''";
        $subStmt = $pdo->prepare($subInsertSql);
        $subStmt->execute(['article_id' => $articleId]);

        return $userCount + (int) $subStmt->rowCount();
    }
}

if (!function_exists('cancelPendingArticleNewsletter')) {
    function cancelPendingArticleNewsletter(PDO $pdo, int $articleId): int
    {
        if ($articleId <= 0) {
            return 0;
        }

        $stmt = $pdo->prepare("UPDATE article_newsletter_queue
            SET status = 'cancelled',
                next_attempt_at = NOW(),
                last_error = 'Článok bol odpublikovaný pred odoslaním noviniek.'
            WHERE article_id = :article_id
              AND status IN ('pending', 'failed', 'sending')
              AND sent_at IS NULL");
        $stmt->execute(['article_id' => $articleId]);
        $count = (int) $stmt->rowCount();

        $subStmt = $pdo->prepare("UPDATE nl_sub_queue
            SET status = 'cancelled',
                next_attempt_at = NOW(),
                last_error = 'Článok bol odpublikovaný pred odoslaním noviniek.'
            WHERE article_id = :article_id
              AND status IN ('pending', 'failed', 'sending')
              AND sent_at IS NULL");
        $subStmt->execute(['article_id' => $articleId]);

        return $count + (int) $subStmt->rowCount();
    }
}

if (!function_exists('requeueFailedArticleNewsletter')) {
    function requeueFailedArticleNewsletter(PDO $pdo, int $articleId): int
    {
        if ($articleId <= 0) {
            return 0;
        }

        $stmt = $pdo->prepare("UPDATE article_newsletter_queue q
            INNER JOIN users u ON u.id = q.user_id
            SET q.status = 'pending',
                q.attempts = 0,
                q.next_attempt_at = NOW(),
                q.sent_at = NULL,
                q.last_error = 'Ručne znovu zaradené administrátorom.'
            WHERE q.article_id = :article_id
              AND q.status IN ('failed', 'cancelled')
              AND u.newsletter_consent = 1
              AND u.is_active = 1
              AND u.email_verified_at IS NOT NULL");
        $stmt->execute(['article_id' => $articleId]);
        $count = (int) $stmt->rowCount();

        $subStmt = $pdo->prepare("UPDATE nl_sub_queue q
            INNER JOIN newsletter_subscribers s ON s.id = q.subscriber_id
            SET q.status = 'pending',
                q.attempts = 0,
                q.next_attempt_at = NOW(),
                q.sent_at = NULL,
                q.last_error = 'Ručne znovu zaradené administrátorom.'
            WHERE q.article_id = :article_id
              AND q.status IN ('failed', 'cancelled')
              AND s.verified_at IS NOT NULL
              AND s.unsubscribed_at IS NULL");
        $subStmt->execute(['article_id' => $articleId]);

        return $count + (int) $subStmt->rowCount();
    }
}

if (!function_exists('enqueueArticleNewsletterEmailsNow')) {
    /**
     * @return array{updated: int, inserted: int, total: int}
     */
    function enqueueArticleNewsletterEmailsNow(PDO $pdo, int $articleId): array
    {
        if ($articleId <= 0) {
            return ['updated' => 0, 'inserted' => 0, 'total' => 0];
        }

        $articleStmt = $pdo->prepare("SELECT id, is_published FROM articles WHERE id = :id LIMIT 1");
        $articleStmt->execute(['id' => $articleId]);
        $article = $articleStmt->fetch();
        if (!$article || (int) ($article['is_published'] ?? 0) !== 1) {
            return ['updated' => 0, 'inserted' => 0, 'total' => 0];
        }

        $updateStmt = $pdo->prepare("UPDATE article_newsletter_queue q
            INNER JOIN users u ON u.id = q.user_id
            SET q.status = 'pending',
                q.attempts = 0,
                q.next_attempt_at = NOW(),
                q.sent_at = NULL,
                q.last_error = 'Ručné odoslanie avíza administrátorom.'
            WHERE q.article_id = :article_id
              AND u.newsletter_consent = 1
              AND u.is_active = 1
              AND u.email_verified_at IS NOT NULL");
        $updateStmt->execute(['article_id' => $articleId]);
        $updated = (int) $updateStmt->rowCount();

        $insertStmt = $pdo->prepare("INSERT IGNORE INTO article_newsletter_queue (article_id, user_id, email, status, next_attempt_at, attempts, sent_at, last_error)
            SELECT :article_id, u.id, u.email, 'pending', NOW(), 0, NULL, 'Ručné odoslanie avíza administrátorom.'
            FROM users u
            WHERE u.newsletter_consent = 1
              AND u.is_active = 1
              AND u.email_verified_at IS NOT NULL
              AND u.email IS NOT NULL
              AND u.email <> ''");
        $insertStmt->execute(['article_id' => $articleId]);
        $inserted = (int) $insertStmt->rowCount();

        $subUpdateStmt = $pdo->prepare("UPDATE nl_sub_queue q
            INNER JOIN newsletter_subscribers s ON s.id = q.subscriber_id
            SET q.status = 'pending',
                q.attempts = 0,
                q.next_attempt_at = NOW(),
                q.sent_at = NULL,
                q.last_error = 'Ručné odoslanie avíza administrátorom.'
            WHERE q.article_id = :article_id
              AND s.verified_at IS NOT NULL
              AND s.unsubscribed_at IS NULL");
        $subUpdateStmt->execute(['article_id' => $articleId]);
        $subUpdated = (int) $subUpdateStmt->rowCount();

        $subInsertStmt = $pdo->prepare("INSERT IGNORE INTO nl_sub_queue (article_id, subscriber_id, email, status, next_attempt_at, attempts, sent_at, last_error)
            SELECT :article_id, s.id, s.email, 'pending', NOW(), 0, NULL, 'Ručné odoslanie avíza administrátorom.'
            FROM newsletter_subscribers s
            WHERE s.verified_at IS NOT NULL
              AND s.unsubscribed_at IS NULL
              AND s.email IS NOT NULL
              AND s.email <> ''");
        $subInsertStmt->execute(['article_id' => $articleId]);
        $subInserted = (int) $subInsertStmt->rowCount();

        return [
            'updated' => $updated + $subUpdated,
            'inserted' => $inserted + $subInserted,
            'total' => $updated + $inserted + $subUpdated + $subInserted,
        ];
    }
}

if (!function_exists('getNewsletterQueueSummary')) {
    /**
     * @return array<string, mixed>
     */
    function getNewsletterQueueSummary(PDO $pdo): array
    {
        $summary = [
            'pending' => 0,
            'failed' => 0,
            'sent' => 0,
            'cancelled' => 0,
            'due_now' => 0,
            'total' => 0,
        ];

        $stmt = $pdo->query("SELECT status, COUNT(*) AS total
            FROM article_newsletter_queue
            GROUP BY status");
        foreach ($stmt->fetchAll() as $row) {
            $status = (string) ($row['status'] ?? '');
            $total = (int) ($row['total'] ?? 0);
            if (array_key_exists($status, $summary)) {
                $summary[$status] = $total;
            }
            $summary['total'] += $total;
        }

        $dueStmt = $pdo->query("SELECT COUNT(*) FROM article_newsletter_queue
            WHERE status IN ('pending', 'failed')
              AND next_attempt_at <= NOW()
              AND sent_at IS NULL");
        $summary['due_now'] = (int) $dueStmt->fetchColumn();

        return $summary;
    }
}

if (!function_exists('getArticleNewsletterQueueStats')) {
    /**
     * @return array<int, array<string, int>>  ID článku => počty podľa stavu
     */
    function getArticleNewsletterQueueStats(PDO $pdo): array
    {
        $stats = [];

        $stmt = $pdo->query("SELECT article_id, status, COUNT(*) AS total
            FROM article_newsletter_queue
            GROUP BY article_id, status");
        foreach ($stmt->fetchAll() as $row) {
            $articleId = (int) ($row['article_id'] ?? 0);
            if ($articleId <= 0) {
                continue;
            }
            if (!isset($stats[$articleId])) {
                $stats[$articleId] = [
                    'pending' => 0,
                    'failed' => 0,
                    'sent' => 0,
                    'cancelled' => 0,
                ];
            }
            $status = (string) ($row['status'] ?? '');
            if (isset($stats[$articleId][$status])) {
                $stats[$articleId][$status] = (int) ($row['total'] ?? 0);
            }
        }

        return $stats;
    }
}

if (!function_exists('getNewsletterQueueRecent')) {
    /**
     * @return list<array<string, mixed>>
     */
    function getNewsletterQueueRecent(PDO $pdo, int $limit = 40, string $statusFilter = '', int $articleIdFilter = 0, string $presetFilter = ''): array
    {
        $limit = max(1, min(200, $limit));
        $allowedStatuses = ['pending', 'failed', 'sent', 'cancelled'];
        $statusFilter = strtolower(trim($statusFilter));
        if (!in_array($statusFilter, $allowedStatuses, true)) {
            $statusFilter = '';
        }

        $presetFilter = strtolower(trim($presetFilter));
        if (!in_array($presetFilter, ['', 'unsent', 'due_now'], true)) {
            $presetFilter = '';
        }

        $where = [];
        $params = [];

        if ($presetFilter === 'unsent') {
            $where[] = "q.status IN ('pending', 'failed')";
        } elseif ($presetFilter === 'due_now') {
            $where[] = "q.status IN ('pending', 'failed')";
            $where[] = 'q.next_attempt_at <= NOW()';
            $where[] = 'q.sent_at IS NULL';
        }

        if ($statusFilter !== '') {
            $where[] = 'q.status = :status_filter';
            $params['status_filter'] = $statusFilter;
        }

        if ($articleIdFilter > 0) {
            $where[] = 'q.article_id = :article_id_filter';
            $params['article_id_filter'] = $articleIdFilter;
        }

        $sql = "SELECT q.id, q.article_id, q.user_id, q.email, q.status, q.attempts, q.next_attempt_at, q.sent_at, q.last_error, q.updated_at,
                a.title AS article_title,
                u.username
            FROM article_newsletter_queue q
            LEFT JOIN articles a ON a.id = q.article_id
            LEFT JOIN users u ON u.id = q.user_id";

        if (!empty($where)) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= " ORDER BY q.updated_at DESC, q.id DESC
            LIMIT :limit_rows";

        $stmt = $pdo->prepare($sql);
        foreach ($params as $key => $value) {
            if ($key === 'article_id_filter') {
                $stmt->bindValue(':' . $key, (int) $value, PDO::PARAM_INT);
            } else {
                $stmt->bindValue(':' . $key, (string) $value, PDO::PARAM_STR);
            }
        }
        $stmt->bindValue(':limit_rows', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}

if (!function_exists('buildSubscriberUnsubscribeUrl')) {
    function buildSubscriberUnsubscribeUrl(int $subscriberId, string $unsubToken): string
    {
        return getAppBaseUrl() . '/newsletter_unsubscribe.php?sub=' . urlencode((string) $subscriberId)
            . '&token=' . urlencode($unsubToken);
    }
}

if (!function_exists('buildSubscriberUnsubscribeHmacUrl')) {
    function buildSubscriberUnsubscribeHmacUrl(int $subscriberId, string $email, int $ttlSeconds = NEWSLETTER_UNSUBSCRIBE_DEFAULT_TTL): string
    {
        $ttlSeconds      = max(86400, min(NEWSLETTER_UNSUBSCRIBE_MAX_TTL, $ttlSeconds));
        $expiresAt       = time() + $ttlSeconds;
        $normalizedEmail = strtolower(trim($email));
        $payload         = $subscriberId . '|' . $normalizedEmail . '|' . $expiresAt;
        $signature       = hash_hmac('sha256', $payload, getNewsletterUnsubscribeSecret());

        return getAppBaseUrl() . '/newsletter_unsubscribe.php?sub=' . urlencode((string) $subscriberId)
            . '&exp=' . urlencode((string) $expiresAt)
            . '&sig=' . urlencode($signature);
    }
}

if (!function_exists('verifySubscriberUnsubscribeHmac')) {
    function verifySubscriberUnsubscribeHmac(int $subscriberId, string $email, int $expiresAt, string $signature): bool
    {
        if ($subscriberId <= 0 || $expiresAt <= 0 || trim($signature) === '') {
            return false;
        }
        if ($expiresAt < time()) {
            return false;
        }
        if ($expiresAt > (time() + NEWSLETTER_UNSUBSCRIBE_MAX_TTL)) {
            return false;
        }
        $normalizedEmail = strtolower(trim($email));
        $payload         = $subscriberId . '|' . $normalizedEmail . '|' . $expiresAt;
        $expected        = hash_hmac('sha256', $payload, getNewsletterUnsubscribeSecret());
        return hash_equals($expected, trim($signature));
    }
}

if (!function_exists('sendSubscriberVerifyEmail')) {
    function sendSubscriberVerifyEmail(string $email, string $verifyToken): bool
    {
        $verifyUrl     = getAppBaseUrl() . '/newsletter_verify_sub.php?token=' . urlencode($verifyToken);
        $subject       = 'Potvrďte odber noviniek - Nefro-projekt Slovensko';
        $verifyUrlHtml = htmlspecialchars($verifyUrl, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        $body = '<p style="margin:0 0 16px;">Dobrý deň,</p>'
            . '<p style="margin:0 0 16px;">Požiadali ste o odber noviniek z webu Nefro-projekt Slovensko.</p>'
            . '<p style="margin:0 0 16px;">Potvrdením udeľujete tento súhlas: '
            . htmlspecialchars(newsletterConsentText(), ENT_QUOTES | ENT_HTML5, 'UTF-8')
            . ' Verzia súhlasu: ' . htmlspecialchars(NEWSLETTER_CONSENT_VERSION, ENT_QUOTES | ENT_HTML5, 'UTF-8') . '.</p>'
            . '<p style="margin:0 0 16px;">Kliknite na tlačidlo nižšie a potvrďte svoju e-mailovú adresu:</p>'
            . '<p style="margin:0 0 24px;"><a href="' . $verifyUrlHtml . '" style="display:inline-block;padding:12px 20px;background:#0055a5;color:#ffffff;border-radius:8px;text-decoration:none;font-weight:600;">Potvrdiť odber</a></p>'
            . '<p style="margin:0 0 16px;color:#475569;font-size:13px;">Ak ste o odber nepožiadali, tento e-mail ignorujte. Odkaz vyprší po 7 dňoch.</p>'
            . '<p style="margin:0 0 16px;color:#475569;font-size:13px;">Priamy odkaz: <a href="' . $verifyUrlHtml . '" style="color:#1d4ed8;">' . $verifyUrlHtml . '</a></p>';

        $message = renderEmailHtmlLayout($body, 'Potvrdiť odber', $verifyUrl);
        $cfg     = getEmailEnvConfig();
        $sent    = sendViaSmtp($email, $subject, $message, $cfg, 'text/html; charset=UTF-8');

        if (!$sent) {
            $fallbackFrom     = $cfg['from_email'] !== '' ? $cfg['from_email'] : 'no-reply@nefro.polascin.net';
            $fallbackFromName = mb_encode_mimeheader($cfg['from_name'] ?: 'Nefro-projekt', 'UTF-8', 'B', "\r\n ");
            $headers = [
                'MIME-Version: 1.0',
                'Content-Type: text/html; charset=UTF-8',
                'Content-Transfer-Encoding: quoted-printable',
                'From: ' . $fallbackFromName . ' <' . $fallbackFrom . '>',
            ];
            // QP kódovanie: dlhý jednoriadkový HTML inak MTA zalomí (>998 oktetov) → medzery v texte
            $sent = @mail($email, mb_encode_mimeheader($subject, 'UTF-8', 'B', "\r\n "), quoted_printable_encode($message), implode("\r\n", $headers));
        }

        return $sent;
    }
}

if (!function_exists('processNlSubQueue')) {
    /**
     * @return array<string, mixed>
     */
    function processNlSubQueue(PDO $pdo, int $limit = 50, int $maxAttempts = 5): array
    {
        $limit       = max(1, min(500, $limit));
        $maxAttempts = max(1, min(20, $maxAttempts));

        $stats = ['selected' => 0, 'sent' => 0, 'failed' => 0, 'cancelled' => 0, 'skipped' => 0];

        $socket = null;
        $socketAuth = false;

        try {
            // Vráti zanedbané položky po prerušení workeru do fronty.
            if (newsletterQueueSupportsSending($pdo, 'nl_sub_queue')) {
                newsletterReclaimStaleSending($pdo, 'nl_sub_queue');
            } else {
                error_log('Newsletter fronta nl_sub_queue nemá stav `sending` — spustite add_newsletter_sending_status_migration.php.');
            }

            // Výber a uzamknutie riadkov. Ak schéma obsahuje stav `sending`,
            // transakcia sa uzatvorí tu a e-maily sa posielajú bez transakcie.
            $ids = newsletterClaimQueueRows($pdo, 'nl_sub_queue', $limit, $maxAttempts);
            $stats['selected'] = count($ids);

            $itemStmt = $pdo->prepare("SELECT q.id, q.article_id, q.subscriber_id, q.email, q.attempts,
                a.title, a.slug, a.excerpt, a.is_published,
                s.verified_at, s.unsubscribed_at
            FROM nl_sub_queue q
            LEFT JOIN articles a ON a.id = q.article_id
            LEFT JOIN newsletter_subscribers s ON s.id = q.subscriber_id
            WHERE q.id = :id LIMIT 1");

        $cancelStmt = $pdo->prepare("UPDATE nl_sub_queue SET status='cancelled', next_attempt_at=NOW(), last_error=:reason WHERE id=:id AND sent_at IS NULL");
        // Čas ďalšieho pokusu počíta databáza. Do tej istej DATETIME kolóny sa
        // inak ukladal raz čas z PHP a raz čas z databázy, pričom sa kolóna
        // porovnáva s NOW() — pri odlišnom časovom pásme servera to posúvalo
        // opakovanie pokusu o hodiny.
        $failStmt   = $pdo->prepare("UPDATE nl_sub_queue SET status='failed', attempts=:attempts, next_attempt_at=DATE_ADD(NOW(), INTERVAL :retry_delay SECOND), last_error=:last_error WHERE id=:id AND sent_at IS NULL");
        $successStmt = $pdo->prepare("UPDATE nl_sub_queue SET status='sent', attempts=attempts+1, sent_at=NOW(), last_error=NULL WHERE id=:id AND sent_at IS NULL");

        foreach ($ids as $queueIdRaw) {
            if (newsletterShouldShutdown()) {
                break;
            }
            $queueId = (int) $queueIdRaw;
            if ($queueId <= 0) { $stats['skipped']++; continue; }

            $itemStmt->execute(['id' => $queueId]);
            $item = $itemStmt->fetch();
            if (!$item) { $stats['skipped']++; continue; }

            $cancelReason = null;
            if (empty($item['title']) || (int) ($item['is_published'] ?? 0) !== 1) {
                $cancelReason = 'Článok nie je publikovaný alebo už neexistuje.';
            } elseif ($item['verified_at'] === null) {
                $cancelReason = 'E-mail odberateľa nie je overený.';
            } elseif ($item['unsubscribed_at'] !== null) {
                $cancelReason = 'Odberateľ sa odhlásil z noviniek.';
            }

            if ($cancelReason !== null) {
                $cancelStmt->execute(['id' => $queueId, 'reason' => $cancelReason]);
                $stats['cancelled']++;
                continue;
            }

            $recipientEmail = trim((string) ($item['email'] ?? ''));
            if ($recipientEmail === '' || !filter_var($recipientEmail, FILTER_VALIDATE_EMAIL)) {
                $failAttempt    = (int) ($item['attempts'] ?? 0) + 1;
                $retryDelay     = newsletterRetryDelay($failAttempt);
                $failStmt->execute(['id' => $queueId, 'attempts' => $failAttempt, 'retry_delay' => $retryDelay, 'last_error' => 'Neplatný e-mail.']);
                $stats['failed']++;
                continue;
            }

            $unsubscribeUrl     = buildSubscriberUnsubscribeHmacUrl((int) $item['subscriber_id'], $recipientEmail);
            $articleUrl         = getAppBaseUrl() . '/article.php?slug=' . urlencode((string) ($item['slug'] ?? ''));
            $subject            = 'Nový článok: ' . (string) $item['title'] . ' - Nefro-projekt Slovensko';
            $titleHtml          = htmlspecialchars((string) $item['title'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $articleUrlEsc      = htmlspecialchars($articleUrl, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $unsubscribeUrlEsc  = htmlspecialchars($unsubscribeUrl, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $excerpt            = mb_substr(trim(strip_tags((string) ($item['excerpt'] ?? ''))), 0, 320);
            $excerptHtml        = $excerpt !== ''
                ? '<p><strong>Perex:</strong><br>' . nl2br(htmlspecialchars($excerpt, ENT_QUOTES | ENT_HTML5, 'UTF-8')) . '</p>'
                : '';

            $messageBody = '<p style="margin:0 0 16px;">Dobrý deň,</p>'
                . '<p style="margin:0 0 16px;">Bol publikovaný nový článok na Nefro-projekt Slovensko.</p>'
                . '<h2 style="margin:0 0 16px;font-size:20px;color:#0f172a;">' . $titleHtml . '</h2>'
                . '<p style="margin:0 0 16px;"><a href="' . $articleUrlEsc . '" style="color:#1d4ed8;text-decoration:none;font-weight:600;">Prečítajte si článok</a></p>'
                . $excerptHtml
                . '<p style="margin:24px 0 16px;color:#475569;line-height:22px;">Tento e-mail ste dostali, pretože ste prihlásení na odber noviniek.<br>'
                . 'Ak už nechcete dostávať novinky, otvorte odkaz a potvrďte odhlásenie:<br>'
                . '<a href="' . $unsubscribeUrlEsc . '" style="color:#1d4ed8;text-decoration:underline;">Odhlásiť sa</a></p>';

            $message = renderEmailHtmlLayout($messageBody, 'Zobraziť článok', $articleUrl, medimpaxEmailFooterHtml());
            $cfg     = getEmailEnvConfig();
            $extraHeaders = ['List-Unsubscribe' => '<' . $unsubscribeUrl . '>'];
            $sent    = sendViaSmtp($recipientEmail, $subject, $message, $cfg, 'text/html; charset=UTF-8', null, $extraHeaders, $socket, $socketAuth);

            if (!$sent) {
                $fallbackFrom     = $cfg['from_email'] !== '' ? $cfg['from_email'] : 'no-reply@nefro.polascin.net';
                $fallbackFromName = mb_encode_mimeheader($cfg['from_name'] ?: 'Nefro-projekt', 'UTF-8', 'B', "\r\n ");
                $headers = [
                    'MIME-Version: 1.0',
                    'Content-Type: text/html; charset=UTF-8',
                    'Content-Transfer-Encoding: quoted-printable',
                    'From: ' . $fallbackFromName . ' <' . $fallbackFrom . '>',
                    'List-Unsubscribe: <' . $unsubscribeUrl . '>',
                ];
                $sent    = @mail($recipientEmail, mb_encode_mimeheader($subject, 'UTF-8', 'B', "\r\n "), quoted_printable_encode($message), implode("\r\n", $headers));
            }

            if ($sent) {
                $successStmt->execute(['id' => $queueId]);
                $stats['sent']++;
            } else {
                $failAttempt   = (int) ($item['attempts'] ?? 0) + 1;
                $retryDelay    = newsletterRetryDelay($failAttempt);
                $failStmt->execute(['id' => $queueId, 'attempts' => $failAttempt, 'retry_delay' => $retryDelay, 'last_error' => smtpGetLastError()]);
                $stats['failed']++;
            }
        }

        if ($pdo->inTransaction()) {
            $pdo->commit();
        }
        return $stats;
    } catch (\Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('processNlSubQueue error: ' . $e->getMessage());
        return $stats;
    } finally {
        if ($socket && is_resource($socket) && get_resource_type($socket) === 'stream') {
            smtpSendCommand($socket, 'QUIT', [221], 'quit');
            smtpCloseSocket($socket);
        }
    }
}
}

if (!function_exists('processArticleNewsletterQueue')) {
    /**
     * @return array<string, mixed>
     */
    function processArticleNewsletterQueue(PDO $pdo, int $limit = 50, int $maxAttempts = 5): array
    {
        $limit = max(1, min(500, $limit));
        $maxAttempts = max(1, min(20, $maxAttempts));

        $stats = [
            'selected' => 0,
            'sent' => 0,
            'failed' => 0,
            'cancelled' => 0,
            'skipped' => 0,
        ];

        $socket = null;
        $socketAuth = false;

        try {
            // Vráti zanedbané položky po prerušení workeru do fronty.
            if (newsletterQueueSupportsSending($pdo, 'article_newsletter_queue')) {
                newsletterReclaimStaleSending($pdo, 'article_newsletter_queue');
            } else {
                error_log('Newsletter fronta article_newsletter_queue nemá stav `sending` — spustite add_newsletter_sending_status_migration.php.');
            }

            // Výber a uzamknutie riadkov. Ak schéma obsahuje stav `sending`,
            // transakcia sa uzatvorí tu a e-maily sa posielajú bez transakcie.
            $ids = newsletterClaimQueueRows($pdo, 'article_newsletter_queue', $limit, $maxAttempts);
            $stats['selected'] = count($ids);

            // Príprava dopytov mimo cyklu pre maximalizáciu výkonu
            $itemStmt = $pdo->prepare("SELECT
                q.id, q.article_id, q.user_id, q.email, q.attempts,
                a.title, a.slug, a.excerpt, a.is_published,
                u.username, u.title_before, u.first_name, u.middle_name,
                u.last_name, u.title_after, u.email AS user_email,
                u.newsletter_consent, u.is_active, u.email_verified_at
            FROM article_newsletter_queue q
            LEFT JOIN articles a ON a.id = q.article_id
            LEFT JOIN users u ON u.id = q.user_id
            WHERE q.id = :id
            LIMIT 1");

        $cancelStmt = $pdo->prepare("UPDATE article_newsletter_queue
            SET status = 'cancelled',
                next_attempt_at = NOW(),
                last_error = :reason
            WHERE id = :id AND sent_at IS NULL");

        // Čas ďalšieho pokusu počíta databáza. Do tej istej DATETIME kolóny sa
        // inak ukladal raz čas z PHP a raz čas z databázy, pričom sa kolóna
        // porovnáva s NOW() — pri odlišnom časovom pásme servera to posúvalo
        // opakovanie pokusu o hodiny.
        $failStmt = $pdo->prepare("UPDATE article_newsletter_queue
            SET status = 'failed',
                attempts = :attempts,
                next_attempt_at = DATE_ADD(NOW(), INTERVAL :retry_delay SECOND),
                last_error = :last_error
            WHERE id = :id AND sent_at IS NULL");

        $successStmt = $pdo->prepare("UPDATE article_newsletter_queue
            SET status = 'sent',
                attempts = attempts + 1,
                sent_at = NOW(),
                last_error = NULL
            WHERE id = :id AND sent_at IS NULL");

        foreach ($ids as $queueIdRaw) {
            if (newsletterShouldShutdown()) {
                break;
            }
            $queueId = (int) $queueIdRaw;
            if ($queueId <= 0) {
                $stats['skipped']++;
                continue;
            }

            $itemStmt->execute(['id' => $queueId]);
            $item = $itemStmt->fetch();

            if (!$item) {
                $stats['skipped']++;
                continue;
            }

            $cancelReason = null;
            if (empty($item['title']) || (int) ($item['is_published'] ?? 0) !== 1) {
                $cancelReason = 'Článok nie je publikovaný alebo už neexistuje.';
            } elseif ((int) ($item['newsletter_consent'] ?? 0) !== 1) {
                $cancelReason = 'Používateľ odvolal súhlas s novinkami.';
            } elseif ((int) ($item['is_active'] ?? 0) !== 1) {
                $cancelReason = 'Používateľský účet je neaktívny.';
            } elseif (empty($item['email_verified_at'])) {
                $cancelReason = 'E-mail používateľa nie je overený.';
            }

            if ($cancelReason !== null) {
                $cancelStmt->execute([
                    'id' => $queueId,
                    'reason' => $cancelReason,
                ]);
                $stats['cancelled']++;
                continue;
            }

            $recipientEmail = trim((string) ($item['user_email'] ?? $item['email'] ?? ''));
            if ($recipientEmail === '' || !filter_var($recipientEmail, FILTER_VALIDATE_EMAIL)) {
                $failAttempt = (int) ($item['attempts'] ?? 0) + 1;
                $retryDelay = newsletterRetryDelay($failAttempt);

                $failStmt->execute([
                    'id' => $queueId,
                    'attempts' => $failAttempt,
                    'retry_delay' => $retryDelay,
                    'last_error' => 'Neplatný alebo chýbajúci e-mail príjemcu.',
                ]);
                $stats['failed']++;
                continue;
            }

            $subject = 'Nový článok: ' . (string) $item['title'] . ' - Nefro-projekt Slovensko';
            $articleUrl = getAppBaseUrl() . '/article.php?slug=' . urlencode((string) ($item['slug'] ?? ''));
            $unsubscribeUrl = buildNewsletterUnsubscribeUrl((int) ($item['user_id'] ?? 0), $recipientEmail);
            $excerpt = trim((string) strip_tags((string) ($item['excerpt'] ?? '')));
            if ($excerpt !== '') {
                $excerpt = mb_substr($excerpt, 0, 320);
            }

            $titleBefore = trim((string) ($item['title_before'] ?? ''));
            $firstName = trim((string) ($item['first_name'] ?? ''));
            $middleName = trim((string) ($item['middle_name'] ?? ''));
            $lastName = trim((string) ($item['last_name'] ?? ''));
            $titleAfter = trim((string) ($item['title_after'] ?? ''));
            if ($firstName !== '' && $lastName !== '') {
                $nameParts = array_filter([
                    $titleBefore,
                    $firstName,
                    $middleName,
                ], static fn ($part) => $part !== '');
                $nameParts[] = $lastName;

                $displayName = trim(implode(' ', $nameParts));
                if ($titleAfter !== '') {
                    $displayName .= ', ' . $titleAfter;
                }
            } else {
                $displayName = trim((string) ($item['username'] ?? ''));
                if ($displayName === '') {
                    $displayName = $recipientEmail;
                }
            }

            $titleHtml = htmlspecialchars((string) $item['title'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $articleUrlEscaped = htmlspecialchars($articleUrl, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $unsubscribeUrlEscaped = htmlspecialchars($unsubscribeUrl, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $excerptHtml = $excerpt !== ''
                ? '<p><strong>Perex:</strong><br>' . nl2br(htmlspecialchars($excerpt, ENT_QUOTES | ENT_HTML5, 'UTF-8')) . '</p>'
                : '';

            $messageBody = '<p style="margin:0 0 16px;">Dobrý deň, ' . htmlspecialchars($displayName, ENT_QUOTES | ENT_HTML5, 'UTF-8') . ',</p>'
                . '<p style="margin:0 0 16px;">Bol publikovaný nový článok na Nefro-projekt Slovensko.</p>'
                . '<h2 style="margin:0 0 16px;font-size:20px;color:#0f172a;">' . $titleHtml . '</h2>'
                . '<p style="margin:0 0 16px;"><a href="' . $articleUrlEscaped . '" style="color:#1d4ed8;text-decoration:none;font-weight:600;">Prečítajte si článok</a></p>'
                . $excerptHtml
                . '<p style="margin:24px 0 16px;color:#475569;line-height:22px;">Tento e-mail ste dostali, pretože máte povolené zasielanie noviniek.<br>'
                . 'Nastavenie môžete zmeniť vo svojom profile.</p>'
                . '<p style="margin:0 0 16px;color:#475569;line-height:22px;">Ak už nechcete dostávať novinky, otvorte odkaz a potvrďte odhlásenie:<br>'
                . '<a href="' . $unsubscribeUrlEscaped . '" style="color:#1d4ed8;text-decoration:underline;">Odhlásiť sa</a></p>';
            $message = renderEmailHtmlLayout($messageBody, 'Zobraziť článok', $articleUrl, medimpaxEmailFooterHtml());

            $cfg = getEmailEnvConfig();
            $extraHeaders = ['List-Unsubscribe' => '<' . $unsubscribeUrl . '>'];
            $sent = sendViaSmtp($recipientEmail, $subject, $message, $cfg, 'text/html; charset=UTF-8', null, $extraHeaders, $socket, $socketAuth);
            if (!$sent) {
                $fallbackFrom = $cfg['from_email'] !== ''
                    ? $cfg['from_email']
                    : 'no-reply@nefro.polascin.net';
                $fallbackFromName = mb_encode_mimeheader($cfg['from_name'] ?: 'Nefro-projekt', 'UTF-8', 'B', "\r\n ");
                $fallbackSubject = mb_encode_mimeheader($subject, 'UTF-8', 'B', "\r\n ");
                $headers = [
                    'MIME-Version: 1.0',
                    'Content-Type: text/html; charset=UTF-8',
                    'Content-Transfer-Encoding: quoted-printable',
                    'From: ' . $fallbackFromName . ' <' . $fallbackFrom . '>',
                    'List-Unsubscribe: <' . $unsubscribeUrl . '>',
                ];
                $sent = @mail($recipientEmail, $fallbackSubject, quoted_printable_encode($message), implode("\r\n", $headers));
            }

            if ($sent) {
                $successStmt->execute(['id' => $queueId]);
                $stats['sent']++;
            } else {
                $failAttempt = (int) ($item['attempts'] ?? 0) + 1;
                $retryDelay = newsletterRetryDelay($failAttempt);

                $failStmt->execute([
                    'id' => $queueId,
                    'attempts' => $failAttempt,
                    'retry_delay' => $retryDelay,
                    'last_error' => smtpGetLastError(),
                ]);
                $stats['failed']++;
            }
        }

        if ($pdo->inTransaction()) {
            $pdo->commit();
        }
        return $stats;
    } catch (\Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('processArticleNewsletterQueue error: ' . $e->getMessage());
        return $stats;
    } finally {
        if ($socket && is_resource($socket) && get_resource_type($socket) === 'stream') {
            smtpSendCommand($socket, 'QUIT', [221], 'quit');
            smtpCloseSocket($socket);
        }
    }
}
}

// ─────────────────────────────────────────────────────────────────────────────
// Týždenný prehľad (digest) — jeden e-mail so súhrnom článkov za uplynulé obdobie.
// Doplnok k okamžitým avízam pri publikovaní; posiela sa hromadne (cron/CLI).
// ─────────────────────────────────────────────────────────────────────────────

if (!function_exists('ensureWeeklyDigestTable')) {
    function ensureWeeklyDigestTable(PDO $pdo): void
    {
        $pdo->exec("CREATE TABLE IF NOT EXISTS newsletter_digest_runs (
            id BIGINT AUTO_INCREMENT PRIMARY KEY,
            window_start DATETIME NOT NULL,
            window_end DATETIME NOT NULL,
            articles_count INT NOT NULL DEFAULT 0,
            users_sent INT NOT NULL DEFAULT 0,
            subscribers_sent INT NOT NULL DEFAULT 0,
            failed INT NOT NULL DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_ndr_window_end (window_end)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }
}

if (!function_exists('getWeeklyDigestArticles')) {
    /**
     * @return list<array<string, mixed>>
     */
    function getWeeklyDigestArticles(PDO $pdo, string $since, string $until): array
    {
        // Tieto články boli schválené na publikovanie bez newslettera.
        $stmt = $pdo->prepare("SELECT id, title, slug, excerpt, published_at
            FROM articles
            WHERE is_published = 1
              AND SUBSTR(slug, 1, 13) <> 'minuta-nefro-'
              AND slug NOT IN ('standardizovana-umrtnost-porovnanie-dialyzacnych-stredisk', 'posudenie-sebestacnosti-volba-peritonealnej-dialyzy', 'intravenozny-jodovy-kontrast-ct-chronicka-choroba-obliciek', 'b-flow-stenoza-fistuly-pred-angioplastikou', 'nutricne-riziko-albumin-peritonealna-dialyza', 'pokles-egfr-prognoza-iga-nefropatie', 'adaptivna-spatna-vazba-klinicke-uvazovanie', 'ultrafiltracia-spatna-vazba-objemovy-stav', 'ubytok-kostnej-hmoty-prvy-rok-po-transplantacii', 'fenotyp-rejekcie-banff-prognoza-stepu', 'oblicky-pri-familiarnej-hypercholesterolemii', 'inkretinove-receptory-oblickove-vysledky', 'vyhorenie-autonomia-sestier-hemodialyza', 'fosfatove-prisady-skutocny-prijem-hyperfosfatemia', 'pneumaticka-kompresia-pocas-hemodialyzy-chodza', 'parkinsonova-choroba-pokles-funkcie-obliciek', 'porodna-hmotnost-pocet-nefronov-neskorsie-riziko', 'virtualny-pacient-pamat-opakovane-rozhovory', 'otazky-umelej-inteligencie-odborne-skusky', 'kardiorenalne-riziko-predtransplantacne-vysetrenie-esc-era', 'nizka-energeticka-dostupnost-sport-kostny-obrat', 'expandovana-hemodialyza-zotavenie-po-dialyze', 'cievna-mozgova-prihoda-obdobie-zacatia-dialyzy', 'miesto-zavedenia-katetra-akutna-peritonealna-dialyza', 'rosaiova-dorfmanova-choroba-oblicka-emperipoleza', 'magneticka-rezonancia-medularna-spongiozna-oblicka', 'protilatky-proti-nefrinu-strbinova-membrana', 'narativna-starostlivost-empatia-hemodialyza-umela-inteligencia', 'hemodiafiltracia-pooperacna-mortalita-elektivna-operacia', 'riziko-zlyhania-obliciek-trojrocny-model', 'senzor-glukozy-peritonealna-dialyza-ikodextrin', 'umela-inteligencia-predikcia-progresie-choroby-obliciek', 'telitacicept-protilatkami-sprostredkovana-rejekcia', 'polycysticke-oblicky-objem-sonografia-ct', 'tonzilitida-a-riziko-iga-nefropatie', 'sarkoidoza-granulomatozna-nefritida-dialyza', 'revaskularizacia-ohrozena-koncatina-dialyza', 'fragmentovany-qrs-hemodialyza-kardiovaskularne-prihody', 'anca-vaskulitidy-statisticka-krehkost-studii', 'albuminuria-serove-bielkoviny-diabetes-oblickove-prihody', 'dapagliflozin-zapalove-biomarkery-dapa-ckd', 'zivy-darca-adaptacia-filtracie-velkost-prijemcu', 'obavy-z-pohybu-domaca-peritonealna-dialyza', 'albuminuria-uacr-workshop-nkf-impact', 'prijem-soli-bq123-proteinuria', 'priechodnost-fistuly-a-stepu-sietova-metaanalyza', 'zavazny-relaps-anca-vaskulitidy-a-zlyhanie-obliciek', 'pgnmid-monotypove-depozita-navrh-klasifikacie', 'olej-v-stredomorskej-strave-a-uzivanie-nalacno', 'rezistentna-hypertenzia-retencia-sodika-pathway-2', 'vzostup-kreatininu-imunitne-kontrolne-body', 'mykofenolat-zavazna-iga-nefropatia-spanielska-kohorta', 'meranie-visceralneho-tuku-opakovane-vysetrenia', 'afaticke-zachvaty-hyponatriemia-encefalitida-lgi1', 'neumyselny-ubytok-hmotnosti-onkologicka-diagnoza', 'robin-citrat-predilucna-hemodiafiltracia-krvacanie', 'grapefruit-expozicia-takrolimu-envarsus', 'finerenon-spironolakton-novovzniknute-srdcove-zlyhavanie', 'finerenon-spironolakton-oblickove-prihody', 'postdilucna-hdf-dosiahnuty-konvekcny-objem', 'vzdialene-monitorovanie-detska-peritonealna-dialyza', 'protidostickova-liecba-tromboza-fistuly', 'drenaz-lozka-transplantovanej-oblicky-reoperacie', 'biotin-hemodialyza-parathormon-vitamin-d', 'fosfatove-nahradne-roztoky-crrt', 'hypomagneziemia-regionalna-citratova-antikoagulacia', 'pleuroperitonealny-unik-peritonealna-dialyza', 'dialyzacne-studie-v-klinickych-odporucaniach', 'crrt-vexus-venozna-kongescia-maveric', 'postdilucna-hdf-nizsi-prietok-dialyzatu-japonsko')
              AND published_at > :since
              AND published_at <= :until
            ORDER BY published_at DESC, id DESC");
        $stmt->execute(['since' => $since, 'until' => $until]);
        return $stmt->fetchAll();
    }
}

if (!function_exists('buildWeeklyDigestArticlesHtml')) {
    /**
     * @param list<array<string, mixed>> $articles
     */
    function buildWeeklyDigestArticlesHtml(array $articles): string
    {
        $baseUrl = getAppBaseUrl();
        $items   = '';
        foreach ($articles as $a) {
            $title = htmlspecialchars((string) ($a['title'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $url   = htmlspecialchars($baseUrl . '/article.php?slug=' . urlencode((string) ($a['slug'] ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $excerptRaw = trim(strip_tags((string) ($a['excerpt'] ?? '')));
            $excerptHtml = $excerptRaw !== ''
                ? '<p style="margin:6px 0 0;color:#475569;font-size:14px;line-height:20px;">'
                    . htmlspecialchars(mb_substr($excerptRaw, 0, 280), ENT_QUOTES | ENT_HTML5, 'UTF-8') . '</p>'
                : '';
            $items .= '<div style="padding:16px 0;border-bottom:1px solid #e5e7eb;">'
                . '<a href="' . $url . '" style="color:#0f172a;font-size:17px;font-weight:700;text-decoration:none;line-height:24px;">' . $title . '</a>'
                . $excerptHtml
                . '<p style="margin:8px 0 0;"><a href="' . $url . '" style="color:#1d4ed8;text-decoration:none;font-weight:600;font-size:14px;">Prečítať článok →</a></p>'
                . '</div>';
        }
        return $items;
    }
}

if (!function_exists('buildWeeklyDigestUpdatesHtml')) {
    /**
     * Zostaví sekciu „Novinky na portáli“ — nové kalkulačky, nástroje a ďalšie
     * zmeny mimo článkov, zoskupené podľa kategórie zo site_changelog.php.
     *
     * @param list<array{date: string, category: string, title: string, description: string, url: string}> $updates
     * @param bool $withHeading false, keď sekciu uvádza už samotný intro odstavec
     */
    function buildWeeklyDigestUpdatesHtml(array $updates, bool $withHeading = true): string
    {
        if ($updates === []) {
            return '';
        }

        $baseUrl = getAppBaseUrl();
        $labels  = siteChangelogCategoryLabels();

        $grouped = [];
        foreach ($updates as $u) {
            $category = (string) $u['category'];
            $grouped[isset($labels[$category]) ? $category : 'portal'][] = $u;
        }

        $html = $withHeading
            ? '<h2 style="margin:32px 0 4px;font-size:18px;line-height:24px;color:#0f172a;">Novinky na portáli</h2>'
                . '<p style="margin:0 0 8px;color:#475569;font-size:14px;line-height:20px;">Okrem článkov pribudlo aj toto:</p>'
            : '';

        foreach ($labels as $key => $label) {
            if (empty($grouped[$key])) {
                continue;
            }
            $html .= '<p style="margin:16px 0 0;font-size:13px;font-weight:700;letter-spacing:.04em;text-transform:uppercase;color:#64748b;">'
                . htmlspecialchars($label, ENT_QUOTES | ENT_HTML5, 'UTF-8') . '</p>';

            foreach ($grouped[$key] as $u) {
                $title = htmlspecialchars((string) $u['title'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $desc  = trim(strip_tags((string) $u['description']));
                $path  = ltrim((string) $u['url'], '/');

                $titleHtml = $path !== ''
                    ? '<a href="' . htmlspecialchars($baseUrl . '/' . $path, ENT_QUOTES | ENT_HTML5, 'UTF-8')
                        . '" style="color:#0f172a;font-size:16px;font-weight:700;text-decoration:none;line-height:22px;">' . $title . '</a>'
                    : '<span style="color:#0f172a;font-size:16px;font-weight:700;line-height:22px;">' . $title . '</span>';

                $descHtml = $desc !== ''
                    ? '<p style="margin:6px 0 0;color:#475569;font-size:14px;line-height:20px;">'
                        . htmlspecialchars(mb_substr($desc, 0, 320), ENT_QUOTES | ENT_HTML5, 'UTF-8') . '</p>'
                    : '';

                $linkHtml = $path !== ''
                    ? '<p style="margin:8px 0 0;"><a href="' . htmlspecialchars($baseUrl . '/' . $path, ENT_QUOTES | ENT_HTML5, 'UTF-8')
                        . '" style="color:#1d4ed8;text-decoration:none;font-weight:600;font-size:14px;">Otvoriť →</a></p>'
                    : '';

                $html .= '<div style="padding:12px 0;border-bottom:1px solid #e5e7eb;">'
                    . $titleHtml . $descHtml . $linkHtml . '</div>';
            }
        }

        return $html;
    }
}

if (!function_exists('sendWeeklyNewsletterDigest')) {
    /**
     * Pošle týždenný prehľad novým overeným príjemcom (registrovaní používatelia
     * so súhlasom + anonymní odberatelia). Okrem nových článkov obsahuje aj
     * sekciu „Novinky na portáli“ zo site_changelog.php — nové kalkulačky,
     * interaktívne nástroje a ďalšie zmeny mimo článkov.
     *
     * @param array<string, mixed> $opts  days (int, predvolené 7), dry_run (bool), ignore_last_run (bool)
     * @return array<string, mixed>  Súhrn behu.
     */
    function sendWeeklyNewsletterDigest(PDO $pdo, array $opts = []): array
    {
        ensureWeeklyDigestTable($pdo);

        $fallbackDays = max(1, min(60, (int) ($opts['days'] ?? 7)));
        $dryRun       = !empty($opts['dry_run']);
        $ignoreLast   = !empty($opts['ignore_last_run']);
        $seed         = !empty($opts['seed']);

        $until = (new DateTime('now'))->format('Y-m-d H:i:s');

        // Okno: od konca posledného behu (aby sa články neopakovali), inak now - fallbackDays.
        $since = null;
        if (!$ignoreLast) {
            $lastEnd = $pdo->query("SELECT window_end FROM newsletter_digest_runs ORDER BY id DESC LIMIT 1")->fetchColumn();
            if ($lastEnd) {
                $since = (string) $lastEnd;
            }
        }
        if ($since === null) {
            $since = (new DateTime('now'))->modify('-' . $fallbackDays . ' days')->format('Y-m-d H:i:s');
        }

        $articles = getWeeklyDigestArticles($pdo, $since, $until);
        $updates  = siteChangelogEntriesBetween($since, $until);

        $result = [
            'window_start'     => $since,
            'window_end'       => $until,
            'articles'         => count($articles),
            'updates'          => count($updates),
            'users_sent'       => 0,
            'subscribers_sent' => 0,
            'failed'           => 0,
            'skipped_empty'    => false,
            'seeded'           => false,
            'dry_run'          => $dryRun,
        ];

        // SEED: iba nastaví základňu okna (zaznamená beh bez odoslania), aby ďalší
        // (týždenný) beh posielal len články pridané po tomto bode. Použité na
        // „presunutie“ prvého prehľadu na ďalší cyklus bez zopakovania už avizovaných článkov.
        if ($seed) {
            if (!$dryRun) {
                $logStmt = $pdo->prepare("INSERT INTO newsletter_digest_runs
                    (window_start, window_end, articles_count, users_sent, subscribers_sent, failed)
                    VALUES (:ws, :we, :ac, 0, 0, 0)");
                $logStmt->execute(['ws' => $since, 'we' => $until, 'ac' => count($articles)]);
            }
            $result['seeded'] = true;
            return $result;
        }

        if (empty($articles) && empty($updates)) {
            // Prázdny prehľad neposielame; beh ani nezaznamenávame, aby sa okno neposunulo.
            $result['skipped_empty'] = true;
            return $result;
        }

        $count        = count($articles);
        $updateCount  = count($updates);
        $articlesHtml = $count > 0 ? buildWeeklyDigestArticlesHtml($articles) : '';
        $updatesHtml  = buildWeeklyDigestUpdatesHtml($updates, $count > 0);

        if ($count === 0) {
            $intro = 'Za uplynulé obdobie nepribudli nové články, zato sa na portáli zmenilo toto:';
        } else {
            $intro = $count === 1
                ? 'Za uplynulé obdobie pribudol nový článok:'
                : 'Za uplynulé obdobie pribudli nové články (' . $count . '):';
        }

        $subjectParts = [];
        if ($count > 0) {
            $subjectParts[] = $count === 1 ? '1 nový článok' : $count . ' nových článkov';
        }
        if ($updateCount > 0) {
            $subjectParts[] = $updateCount === 1 ? '1 novinka na portáli' : $updateCount . ' noviniek na portáli';
        }
        $subject = 'Týždenný prehľad: ' . implode(' a ', $subjectParts) . ' – Nefro-projekt Slovensko';
        $cfg          = getEmailEnvConfig();
        $socket       = null;
        $socketAuth   = false;

        $sendOne = static function (string $email, string $unsubscribeUrl, string $greetingName) use ($articlesHtml, $updatesHtml, $intro, $subject, $cfg, $dryRun, &$socket, &$socketAuth): bool {
            if ($dryRun) {
                return true;
            }
            $greeting = $greetingName !== ''
                ? 'Dobrý deň, ' . htmlspecialchars($greetingName, ENT_QUOTES | ENT_HTML5, 'UTF-8') . ','
                : 'Dobrý deň,';
            $unsubEsc = htmlspecialchars($unsubscribeUrl, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $body = '<p style="margin:0 0 16px;">' . $greeting . '</p>'
                . '<p style="margin:0 0 8px;">' . $intro . '</p>'
                . $articlesHtml
                . $updatesHtml
                . '<p style="margin:24px 0 16px;color:#475569;line-height:22px;">Tento prehľad ste dostali, pretože odoberáte novinky z webu Nefro-projekt Slovensko.<br>'
                . 'Ak už nechcete dostávať novinky, otvorte odkaz a potvrďte odhlásenie:<br>'
                . '<a href="' . $unsubEsc . '" style="color:#1d4ed8;text-decoration:underline;">Odhlásiť sa</a></p>';
            $message = renderEmailHtmlLayout($body, 'Zobraziť všetky články', getAppBaseUrl(), medimpaxEmailFooterHtml());

            // Throttle: max 120 e-mailov za minútu, aby sa neprekročili SMTP limity
            static $digestMinuteStart = 0.0;
            static $digestSentInMinute = 0;
            $now = microtime(true);
            if (($now - $digestMinuteStart) >= 60.0) {
                $digestMinuteStart = $now;
                $digestSentInMinute = 0;
            }
            if ($digestSentInMinute >= 120) {
                $sleep = (int) ceil(60.0 - ($now - $digestMinuteStart));
                if ($sleep > 0) {
                    sleep($sleep);
                }
                $digestMinuteStart = microtime(true);
                $digestSentInMinute = 0;
            }
            $digestSentInMinute++;

            $extraHeaders = ['List-Unsubscribe' => '<' . $unsubscribeUrl . '>'];
            $sent = sendViaSmtp($email, $subject, $message, $cfg, 'text/html; charset=UTF-8', null, $extraHeaders, $socket, $socketAuth);
            if (!$sent) {
                $fallbackFrom     = $cfg['from_email'] !== '' ? $cfg['from_email'] : 'no-reply@nefro.polascin.net';
                $fallbackFromName = mb_encode_mimeheader($cfg['from_name'] ?: 'Nefro-projekt', 'UTF-8', 'B', "\r\n ");
                $headers = [
                    'MIME-Version: 1.0',
                    'Content-Type: text/html; charset=UTF-8',
                    'Content-Transfer-Encoding: quoted-printable',
                    'From: ' . $fallbackFromName . ' <' . $fallbackFrom . '>',
                    'List-Unsubscribe: <' . $unsubscribeUrl . '>',
                ];
                $sent = @mail($email, mb_encode_mimeheader($subject, 'UTF-8', 'B', "\r\n "), quoted_printable_encode($message), implode("\r\n", $headers));
            }
            return $sent;
        };

        // Deduplikácia podľa e-mailu (používateľ aj odberateľ s rovnakým e-mailom dostane len jeden prehľad).
        $sentEmails = [];

        // 1) Registrovaní používatelia so súhlasom
        $userStmt = $pdo->query("SELECT id, email, title_before, first_name, middle_name, last_name, title_after, username
            FROM users
            WHERE newsletter_consent = 1 AND is_active = 1 AND email_verified_at IS NOT NULL
              AND email IS NOT NULL AND email <> ''");
        while ($u = $userStmt->fetch()) {
            if (newsletterShouldShutdown()) {
                break;
            }
            $email = trim((string) ($u['email'] ?? ''));
            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $result['failed']++;
                continue;
            }
            $emailKey = strtolower($email);
            if (isset($sentEmails[$emailKey])) {
                continue;
            }

            $first = trim((string) ($u['first_name'] ?? ''));
            $last  = trim((string) ($u['last_name'] ?? ''));
            if ($first !== '' && $last !== '') {
                $parts = array_filter([
                    trim((string) ($u['title_before'] ?? '')),
                    $first,
                    trim((string) ($u['middle_name'] ?? '')),
                ], static fn ($p) => $p !== '');
                $parts[] = $last;
                $name = trim(implode(' ', $parts));
                $titleAfter = trim((string) ($u['title_after'] ?? ''));
                if ($titleAfter !== '') {
                    $name .= ', ' . $titleAfter;
                }
            } else {
                $name = trim((string) ($u['username'] ?? ''));
            }

            $unsub = buildNewsletterUnsubscribeUrl((int) $u['id'], $email);
            if ($sendOne($email, $unsub, $name)) {
                $result['users_sent']++;
                $sentEmails[$emailKey] = true;
            } else {
                $result['failed']++;
            }
        }

        // 2) Anonymní odberatelia
        $subStmt = $pdo->query("SELECT id, email FROM newsletter_subscribers
            WHERE verified_at IS NOT NULL AND unsubscribed_at IS NULL
              AND email IS NOT NULL AND email <> ''");
        while ($s = $subStmt->fetch()) {
            if (newsletterShouldShutdown()) {
                break;
            }
            $email = trim((string) ($s['email'] ?? ''));
            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $result['failed']++;
                continue;
            }
            $emailKey = strtolower($email);
            if (isset($sentEmails[$emailKey])) {
                continue;
            }
            $unsub = buildSubscriberUnsubscribeHmacUrl((int) $s['id'], $email);
            if ($sendOne($email, $unsub, '')) {
                $result['subscribers_sent']++;
                $sentEmails[$emailKey] = true;
            } else {
                $result['failed']++;
            }
        }

        // Uzavri zdieľané SMTP spojenie
        if ($socket && is_resource($socket) && get_resource_type($socket) === 'stream') {
            smtpSendCommand($socket, 'QUIT', [221], 'quit');
            smtpCloseSocket($socket);
        }

        // Zaznamenaj beh (pri dry-run neukladáme, aby sa okno neposunulo).
        if (!$dryRun) {
            $logStmt = $pdo->prepare("INSERT INTO newsletter_digest_runs
                (window_start, window_end, articles_count, users_sent, subscribers_sent, failed)
                VALUES (:ws, :we, :ac, :us, :ss, :f)");
            $logStmt->execute([
                'ws' => $since,
                'we' => $until,
                'ac' => $count,
                'us' => $result['users_sent'],
                'ss' => $result['subscribers_sent'],
                'f'  => $result['failed'],
            ]);
        }

        return $result;
    }
}
