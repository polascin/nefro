<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db_config.php';
require_once __DIR__ . '/request_input.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/calculators_common.php';
require_once __DIR__ . '/insurance_codes.php';

requireLogin();

$resultId   = requestScalarInt($_GET, 'result_id', 0);
$resultRow  = null;
$errorMessage = null;

if ($resultId <= 0) {
    $errorMessage = 'Neplatné ID výsledku.';
} else {
    try {
        $resultRow = calculatorFetchSavedResultById($pdo, $resultId, (int) $_SESSION['user_id']);
        if ($resultRow === null) {
            $errorMessage = 'Výsledok nebol nájdený alebo nemáte oprávnenie na jeho zobrazenie.';
        }
    } catch (\PDOException $e) {
        $errorMessage = 'Databázová chyba pri načítaní výsledku.';
        error_log('calculator_result_print error: ' . $e->getMessage());
    }
}

$inputPayload  = is_array($resultRow['input_payload']  ?? null) ? $resultRow['input_payload']  : [];
$resultPayload = is_array($resultRow['result_payload'] ?? null) ? $resultRow['result_payload'] : [];

// Zostaví čitateľný štítok kľúča vstupného poľa
function formatInputKey(string $key): string {
    $map = [
        'sex'                 => 'Pohlavie',
        'age_years'           => 'Vek (roky)',
        'egfr'                => 'eGFR (ml/min/1,73 m²)',
        'creatinine_value'    => 'Kreatinín',
        'creatinine_unit'     => 'Jednotka kreatinínu',
        'creatinine_mg_dl'    => 'Kreatinín (mg/dL)',
        'cystatin_value'      => 'Cystatín C (mg/L)',
        'mode'                => 'Variant rovnice',
        's_cr_value'          => 'S-Kreatinín',
        's_cr_unit'           => 'Jednotka S-kreatinínu',
        'u_cr_value'          => 'U-Kreatinín',
        'u_cr_unit'           => 'Jednotka U-kreatinínu',
        'weight_kg'           => 'Hmotnosť (kg)',
        'height_cm'           => 'Výška (cm)',
        'urine_creatinine'    => 'Kreatinín v moči',
        'urine_albumin'       => 'Albumín v moči',
        'uacr_value'          => 'UACR',
        'uacr_unit'           => 'Jednotka UACR',
        'dialysis_time_h'     => 'Čas dialýzy (h)',
        'urea_pre'            => 'Urea pred dialýzou',
        'urea_post'           => 'Urea po dialýze',
        'bicarbonate'         => 'Bikarbonát',
        'ph'                  => 'pH',
        'pco2'                => 'pCO₂',
        'sodium'              => 'Sodík (Na)',
        'chloride'            => 'Chlór (Cl)',
        'potassium'           => 'Draslík (K)',
        'calcium_total'       => 'Celkový vápnik',
        'albumin_gdl'         => 'Albumín (g/dL)',
        'phosphate'           => 'Fosfát',
        'stage'               => 'Štádium',
        'mutation_type'       => 'Typ mutácie',
        'age_at_diagnosis'    => 'Vek pri diagnóze',
        'kidney_length_cm'    => 'Dĺžka obličky (cm)',
        's_na'                => 'S-Sodík',
        'u_na'                => 'U-Sodík',
        's_urea'              => 'S-Urea',
        'u_urea'              => 'U-Urea',
        // Dátum vyšetrenia (spoločný pre všetky kalkulačky)
        'examination_date'    => 'Dátum vyšetrenia',
        // IgAN Prediction Tool
        'uprot_g_day'         => 'Proteinúria (g/deň)',
        'map_mmhg'            => 'MAP (mmHg)',
        'rasb'                => 'Blokáda RAAS',
        'immuno'              => 'Imunosupresívna liečba',
        // Mayo ADPKD
        'tkv_ml'              => 'Celkový objem obličiek TKV (mL)',
        // CKD-PC
        'sbp'                 => 'Systolický TK (mmHg)',
        'bmi'                 => 'BMI (kg/m²)',
        'hba1c'               => 'HbA1c (%)',
    ];
    return $map[$key] ?? ucfirst(str_replace('_', ' ', $key));
}

// Konvertuje internú hodnotu payloadu na čitateľný slovenský text.
// Pokrýva: jednotky, pohlavie, fajčenie, boolean hodnoty, typ mutácie, kódy štádií.
/**
 * @param mixed $value
 */
function formatInputValue(string $key, $value): string {
    $value = (string) $value;

    // ── Jednotky kreatinínu, UACR a iných laboratórnych veličín ─────────────
    $unitMap = [
        'umol_l'  => 'µmol/L',
        'mmol_l'  => 'mmol/L',
        'mg_dl'   => 'mg/dL',
        'mg_mmol' => 'mg/mmol',
        'mg_g'    => 'mg/g',
    ];
    if (isset($unitMap[$value])) {
        return $unitMap[$value];
    }

    // ── Pohlavie ──────────────────────────────────────────────
    if ($key === 'sex') {
        // Akákoľvek hodnota odlišná od 'female'/'male' sa zobrazí ako 'Iné'
        return match($value) {
            'female' => 'Žena',
            'male'   => 'Muž',
            default  => 'Iné',
        };
    }

    // ── Fajčenie ────────────────────────────────────────────
    if ($key === 'smoking') {
        return match($value) {
            'never'   => 'Nefajčí',
            'former'  => 'Ex-fajčiar',
            'current' => 'Fajčí',
            default   => $value,
        };
    }

    // ── Boolean hodnoty (0/1 a true/false z JSON) ────────────────────
    $boolKeys = ['diabetes', 'antihtn', 'hf', 'chd', 'afib', 'insulin', 'oral_dm', 'rasb', 'immuno'];
    if (in_array($key, $boolKeys, true)) {
        return match($value) {
            '1', 'true'  => 'Áno',
            '0', 'false' => 'Nie',
            default      => $value,
        };
    }

    // ── Dátum vyšetrenia (YYYY-MM-DD → DD.MM.YYYY) ──────────────
    if ($key === 'examination_date' && $value !== '') {
        $d = \DateTimeImmutable::createFromFormat('Y-m-d', $value);
        return $d ? $d->format('d.m.Y') : $value;
    }

    // ── Typ mutácie ADPKD ───────────────────────────────────────
    if ($key === 'mutation_type') {
        return match($value) {
            'pkd1_truncating'    => 'PKD1: skracujúca (truncating)',
            'pkd1_nontruncating' => 'PKD1: neskracujúca (non-truncating)',
            'pkd2'               => 'PKD2',
            'unknown'            => 'Neznáma / Netestovaná',
            default              => $value,
        };
    }

    // ── Štádiá CKD (G-kategória) ───────────────────────────────────
    if ($key === 'stage') {
        return str_starts_with($value, 'G') ? 'Štádium ' . $value : $value;
    }

    return $value;
}

// Zostaví čitateľný štítok kľúča výsledkového poľa
function formatResultKey(string $key): string {
    $map = [
        'egfr'                   => 'eGFR (ml/min/1,73 m²)',
        'g_category'             => 'Kategória G',
        'g_description'          => 'Popis kategórie',
        'a_category'             => 'Kategória A (UACR)',
        'ktv'                    => 'Kt/V',
        'crcl'                   => 'Klírens kreatinínu CrCl (ml/min)',
        'creatinine_mg_dl'       => 'Kreatinín (mg/dL)',
        'na_corrected'           => 'Korigovaný Na (mmol/L)',
        'ca_corrected'           => 'Korigovaný vápnik (mmol/L)',
        'result'                 => 'Výsledok',
        'classification'         => 'Klasifikácia',
        'risk_category'          => 'Riziková kategória',
        'interpretation'         => 'Interpretácia',
        'slope'                  => 'Sklon eGFR (ml/min/1,73 m²/rok)',
        'aki_stage'              => 'Štádium AKI',
        'risk_2yr'               => '2-ročné riziko zlyhania obličiek (KFRE)',
        'risk_5yr'               => '5-ročné riziko zlyhania obličiek (KFRE)',
        'risk_3yr'               => '3-ročné riziko progresie CKD (CKD-PC)',
        'risk5yr'                => '5-ročné riziko progresie (IgAN)',
        'model_name'             => 'Použitý model',
        'fena'                   => 'FENa (%)',
        'feurea'                 => 'FEUrea (%)',
        'fena_interpretation'    => 'Interpretácia FENa',
        'feurea_interpretation'  => 'Interpretácia FEUrea',
        'sex'                    => 'Pohlavie',
        'age_years'              => 'Vek (roky)',
        's_cr_input'             => 'S-Kreatinín (vstup)',
        's_cr_unit'              => 'Jednotka S-kreatinínu',
        'uacr_mg_g'              => 'UACR (mg/g)',
        'uacr_input'             => 'UACR (vstup)',
        'warnings'               => 'Upozornenia',
        // Mayo ADPKD
        'class'                  => 'Mayo trieda',
        'httkv'                  => 'HtTKV (mL/m)',
        'k_pct'                  => 'Ročný rast TKV (%)',
    ];
    return $map[$key] ?? ucfirst(str_replace('_', ' ', $key));
}
?>
<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tlač výsledku – <?= htmlspecialchars((string) ($resultRow['calculator_label'] ?? 'Kalkulačka')) ?> – Nefro-projekt Slovensko</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="stylesheet" href="index.css?v=<?= filemtime('index.css') ?>">
    <script src="ui-preferences.js?v=<?= filemtime('ui-preferences.js') ?>"></script>
    <script src="theme.js?v=<?= filemtime('theme.js') ?>"></script>
    <script src="ui-preferences-fallback.js?v=<?= filemtime('ui-preferences-fallback.js') ?>" defer></script>
</head>
<body data-auto-print="1">
    <a href="#main-content" class="skip-link">Preskočiť na hlavný obsah</a>
    <?php
    // Header includovaný rovnako ako v kalkulačkách — aktivuje print-layout-table a user-print-header
    $headerTitle = htmlspecialchars((string) ($resultRow['calculator_label'] ?? 'Výsledok kalkulačky'));
    $headerIntro = 'Uložený výsledok klinickej kalkulačky';
    $showLogo    = false;
    include 'header.php';
    // $currentUser je teraz nastavený cez header_profile.php (includovaný z header.php)
    ?>

    <main id="main-content" class="container main-content main-content--single-col" role="main">
        <div class="content-wrapper">
            <div class="auth-container auth-container--wide">

                <?php if ($errorMessage !== null): ?>
                    <div class="alert alert-error" role="alert"><p><?= htmlspecialchars($errorMessage) ?></p></div>
                    <p><a href="calculators.php" class="btn-primary">Späť na kalkulačky</a></p>
                <?php else: ?>

                    <h2><?= htmlspecialchars((string) ($resultRow['calculator_label'] ?? 'Výsledok')) ?></h2>
                    <p class="auth-subtitle">Uložený klinický výsledok · Dátum uloženia: <strong><?= htmlspecialchars((string) ($resultRow['created_at'] ?? '')) ?></strong></p>

                    <!-- Identifikácia pacienta -->
                    <div class="admin-notice-print-user">
                        <h3>Identifikácia pacienta</h3>
                        <div class="admin-notice-print-row">
                            <strong>Pacient</strong>
                            <span><?= htmlspecialchars(calculatorBuildPatientDisplay($resultRow)) ?></span>
                        </div>
                        <?php if (!empty($resultRow['patient_birth_date'])): ?>
                        <div class="admin-notice-print-row">
                            <strong>Dátum narodenia</strong>
                            <span><?= htmlspecialchars((string) $resultRow['patient_birth_date']) ?></span>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($resultRow['patient_birth_number'])): ?>
                        <div class="admin-notice-print-row">
                            <strong>Rodné číslo</strong>
                            <span><?= htmlspecialchars((string) $resultRow['patient_birth_number']) ?></span>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($resultRow['patient_insurance_code'])): ?>
                        <div class="admin-notice-print-row">
                            <strong>Zdravotná poisťovňa</strong>
                            <span><?= htmlspecialchars(insuranceName((string) $resultRow['patient_insurance_code'], true, $pdo)) ?></span>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Vstupné hodnoty kalkulačky -->
                    <div class="admin-notice-print-user">
                        <h3>Vstupné hodnoty</h3>
                        <?php if (empty($inputPayload)): ?>
                            <p>Vstupné údaje nie sú dostupné.</p>
                        <?php else: ?>
                            <?php foreach ($inputPayload as $key => $value): ?>
                                <div class="admin-notice-print-row">
                                    <strong><?= htmlspecialchars(formatInputKey((string) $key)) ?></strong>
                                    <span><?= htmlspecialchars(formatInputValue((string) $key, is_bool($value) ? ($value ? '1' : '0') : (is_scalar($value) ? (string) $value : json_encode($value, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT))), ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></span>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <!-- Výsledky kalkulačky -->
                    <div class="admin-notice-print-user">
                        <h3>Výsledok výpočtu</h3>
                        <?php if (($resultRow['calculator_key'] ?? '') === 'igan'): ?>
                            <p class="info-box-yellow">
                                <strong>Výpočet je stiahnutý.</strong>
                                Uložené číslo vzniklo neovereným modelom a na tomto výpise sa nezobrazuje.
                                Na klinické rozhodnutia ho nepoužívajte; oficiálny nástroj je
                                <a href="https://qxcalc.app.link/igarisk" rel="noopener noreferrer">International IgAN Prediction Tool (QxMD)</a>.
                            </p>
                        <?php elseif (empty($resultPayload)): ?>
                            <p>Výsledok nie je dostupný.</p>
                        <?php else: ?>
                            <?php foreach ($resultPayload as $key => $value): ?>
                                <div class="admin-notice-print-row">
                                    <strong><?= htmlspecialchars(formatResultKey((string) $key)) ?></strong>
                                    <span><?= htmlspecialchars(is_bool($value) ? ($value ? 'Áno' : 'Nie') : (is_scalar($value) ? (string) $value : json_encode($value, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT)), ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></span>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <div class="form-actions no-print calc-result-mt24">
                        <button type="button" class="btn-primary js-print">🖨 Tlačiť</button>
                        <button type="button" class="btn-secondary js-window-close">Zatvoriť okno</button>
                        <a href="calculators.php" class="btn-secondary">Kalkulačky</a>
                    </div>

                    <?php include 'calculator_disclaimer.php'; ?>

                <?php endif; ?>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>
