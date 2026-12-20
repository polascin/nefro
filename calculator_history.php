<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/request_input.php';
require_once __DIR__ . '/calculators_common.php';

$pageTitle = 'História výpočtov | Nefro-projekt Slovensko';
$seoDescription = 'Súkromná história uložených klinických výpočtov.';
$robotsMeta = 'noindex, nofollow';
$canonicalUrl = getAppBaseUrl() . '/calculator_history.php';
$errors    = [];
$messages  = [];
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_SESSION['calculator_history_flash'])) {
    $messages[] = (string) $_SESSION['calculator_history_flash'];
    unset($_SESSION['calculator_history_flash']);
}

// Kľúče = calculator_key, pod ktorým kalkulačky ukladajú výsledok (calculatorSaveResult).
const CALC_LABELS = [
    'egfr_ckd_epi_2021'        => 'eGFR (CKD-EPI 2021)',
    'egfr_ckd_epi_cr_cys_2021' => 'eGFR (CKD-EPI kr-cys 2021)',
    'egfr_ekfc'                => 'eGFR (EKFC)',
    'egfr_slope'               => 'Sklon eGFR',
    'cg_crcl'                  => 'Cockcroft-Gault',
    'crcl_24h_measured'        => 'Klírens kreatinínu (24 h zber)',
    'uacr_kdigo'               => 'UACR',
    'kdigo_ga_risk'            => 'KDIGO G/A riziko',
    'kfre_4v_tangri'           => 'KFRE (Tangri)',
    'ckdpc_grams_2022'         => 'CKD-PC (Grams 2022)',
    'ckm_stage'                => 'Štádium CKM',
    'prevent_aha_2024'         => 'PREVENT (AHA 2024)',
    'igan'                     => 'IgAN riziko (stiahnutá neoverená verzia)',
    'adpkd'                    => 'Mayo ADPKD',
    'aki_fena_feurea'          => 'AKI: FENa/FEurea',
    'ca_corrected'             => 'Korigovaný vápnik',
    'na_water_disorders'       => 'Poruchy sodíka a vody',
    'free_water_clearance'     => 'Klírens voľnej vody',
    'acidbase_ag'              => 'Acidobázická rovnováha',
    'hd_ktv'                   => 'Kt/V a URR',
    'npcr_pna'                 => 'nPCR',
    'access_recirc'            => 'Recirkulácia v cievnom prístupe',
    'crrt_dose'                => 'Dávka CRRT',
    'furst_ratio'              => 'Furstov pomer',
    'tls_cairo'                => 'TLS (Cairo-Bishop)',
    'gupta_cisplatin'          => 'Gupta CP-AKI',
    'mehran_ci_aki'            => 'Mehranovo skóre',
    'kdri_kdpi'                => 'KDRI/KDPI',
    'mgrs_class'               => 'MGRS',
    'mgus_risk'                => 'Riziko MGUS (Mayo)',
    'plasmic_score'            => 'PLASMIC skóre',
];

const CALC_URLS = [
    'egfr_ckd_epi_2021'        => 'calculator_egfr.php',
    'egfr_ckd_epi_cr_cys_2021' => 'calculator_egfr_cys.php',
    'egfr_ekfc'                => 'calculator_ekfc.php',
    'egfr_slope'               => 'calculator_egfr_slope.php',
    'cg_crcl'                  => 'calculator_cg.php',
    'crcl_24h_measured'        => 'calculator_crcl_24h.php',
    'uacr_kdigo'               => 'calculator_uacr.php',
    'kdigo_ga_risk'            => 'calculator_kdigo_risk.php',
    'kfre_4v_tangri'           => 'calculator_kfre.php',
    'ckdpc_grams_2022'         => 'calculator_ckdpc.php',
    'ckm_stage'                => 'calculator_ckm.php',
    'prevent_aha_2024'         => 'calculator_prevent.php',
    'igan'                     => 'calculator_igan.php',
    'adpkd'                    => 'calculator_adpkd.php',
    'aki_fena_feurea'          => 'calculator_aki.php',
    'ca_corrected'             => 'calculator_ca.php',
    'na_water_disorders'       => 'calculator_na.php',
    'free_water_clearance'     => 'calculator_free_water.php',
    'acidbase_ag'              => 'calculator_acidbase.php',
    'hd_ktv'                   => 'calculator_ktv.php',
    'npcr_pna'                 => 'calculator_npcr.php',
    'access_recirc'            => 'calculator_recirculation.php',
    'crrt_dose'                => 'calculator_crrt.php',
    'furst_ratio'              => 'calculator_furst.php',
    'tls_cairo'                => 'calculator_tls.php',
    'gupta_cisplatin'          => 'calculator_gupta.php',
    'mehran_ci_aki'            => 'calculator_mehran.php',
    'kdri_kdpi'                => 'calculator_kdpi.php',
    'mgrs_class'               => 'calculator_mgrs.php',
    'mgus_risk'                => 'calculator_mgus.php',
    'plasmic_score'            => 'calculator_plasmic.php',
];

// Staršie kľúče z odkazov ?calc=…, ktoré sa nezhodovali s uloženým calculator_key.
const CALC_KEY_ALIASES = [
    'cockcroft_gault'      => 'cg_crcl',
    'corrected_calcium'    => 'ca_corrected',
    'sodium_disorders'     => 'na_water_disorders',
    'anion_gap'            => 'acidbase_ag',
    'ktv_urr'              => 'hd_ktv',
    'uacr'                 => 'uacr_kdigo',
    'kdigo_risk'           => 'kdigo_ga_risk',
    'kfre'                 => 'kfre_4v_tangri',
    'ckd_pc_grams_2022'    => 'ckdpc_grams_2022',
    'igan_risk'            => 'igan',
    'adpkd_mayo'           => 'adpkd',
    'aki_fenafeurea'       => 'aki_fena_feurea',
];

/**
 * Kľúč pre zoskupenie výsledkov podľa identity pacienta.
 *
 * @param array<string, mixed> $row
 */
function patientGroupKey(array $row): string {
    $bn = trim((string)($row['patient_birth_number'] ?? ''));
    if ($bn !== '') {
        $identity = 'rc:' . (preg_replace('/\s+/', '', $bn) ?? $bn);
        return 'patient:' . substr(hash_hmac('sha256', $identity, getAppDataProtectionKey()), 0, 32);
    }
    $fn = mb_strtolower(trim((string)($row['patient_first_name'] ?? '')));
    $ln = mb_strtolower(trim((string)($row['patient_last_name'] ?? '')));
    $bd = trim((string)($row['patient_birth_date'] ?? ''));
    if ($fn !== '' || $ln !== '') {
        $identity = 'name:' . $ln . '|' . $fn . '|' . $bd;
        return 'patient:' . substr(hash_hmac('sha256', $identity, getAppDataProtectionKey()), 0, 32);
    }
    return '__anon__';
}

/**
 * Čitateľný nadpis pacienta z prvého záznamu skupiny.
 *
 * @param array<string, mixed> $row
 */
function patientHeading(array $row): string {
    $fn = trim((string)($row['patient_first_name'] ?? ''));
    $ln = trim((string)($row['patient_last_name'] ?? ''));
    $bd = trim((string)($row['patient_birth_date'] ?? ''));
    $bn = trim((string)($row['patient_birth_number'] ?? ''));
    $ic = trim((string)($row['patient_insurance_code'] ?? ''));
    $name = trim("$fn $ln");
    if ($name !== '') {
        $parts = [];
        if ($bd !== '') $parts[] = 'nar. ' . $bd;
        if ($bn !== '') $parts[] = 'RC: ' . $bn;
        if ($ic !== '') $parts[] = 'ZP: ' . $ic;
        return $name . ($parts ? ': ' . implode(', ', $parts) : '');
    }
    if ($bn !== '') return 'RC: ' . $bn;
    return 'Neidentifikovaný pacient';
}

/**
 * Vráti zobrazovací dátum záznamu.
 * Prednosť: examination_date z input_payload; fallback: created_at.
 * $withTime = true pridá čas len pri fallback na created_at (examination_date je iba dátum).
 * @param array<string, mixed> $row
 */
function calcDisplayDate(array $row, bool $withTime = false): string {
    $examDate = trim((string)($row['input_payload']['examination_date'] ?? ''));
    if ($examDate !== '') {
        return formatUserDate($examDate, 'd.m.Y') ?: $examDate;
    }
    return formatUserDateTime((string)($row['created_at'] ?? ''), $withTime ? 'd.m.Y H:i' : 'd.m.Y') ?: '—';
}

// POST akcie
$historyAction = calculatorPostString('action');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $historyAction !== '') {
    if (!validateCsrfToken(calculatorPostString('csrf_token'))) {
        $errors[] = 'Neplatný CSRF token.';
    } elseif ($historyAction === 'delete' && isLoggedIn()) {
        $rid = calculatorPostInt('result_id');
        if ($rid > 0 && calculatorDeleteSavedResult($pdo, $rid, (int)$_SESSION['user_id'])) {
            $_SESSION['calculator_history_flash'] = 'Záznam bol vymazaný.';
            $redirectQuery = http_build_query(array_filter([
                'calc' => requestScalarString($_GET, 'calc', ''),
                'patient' => requestScalarString($_GET, 'patient', ''),
            ], static fn (string $value): bool => $value !== ''));
            header('Location: calculator_history.php' . ($redirectQuery !== '' ? '?' . $redirectQuery : ''), true, 303);
            exit;
        } else {
            $errors[] = 'Záznam sa nepodarilo vymazať.';
        }
    }
}

$allResults  = [];
$grouped     = [];   // [ patientKey => [ 'heading'=>string, 'rows'=>[], 'egfrTrend'=>[] ] ]
$filterKey   = requestScalarString($_GET, 'calc', '');
$filterKey   = CALC_KEY_ALIASES[$filterKey] ?? $filterKey;
$filterPat   = requestScalarString($_GET, 'patient', '');
try {
    $compareIds = calculatorComparisonIds($_GET);
} catch (LengthException $e) {
    $compareIds = [];
    $errors[] = $e->getMessage();
}
$compareRows = [];

if (isLoggedIn()) {
    $allResults = calculatorFetchAllResults($pdo, (int)$_SESSION['user_id']);

    // Porovnanie
    if (!empty($compareIds)) {
        foreach ($compareIds as $cid) {
            $row = calculatorFetchSavedResultById($pdo, $cid, (int)$_SESSION['user_id']);
            if ($row) $compareRows[] = $row;
        }
    }

    // Zoskupenie podľa pacienta
    foreach ($allResults as $r) {
        if ($filterKey !== '' && $r['calculator_key'] !== $filterKey) continue;
        $pkey = patientGroupKey($r);
        if ($filterPat !== '' && $pkey !== $filterPat) continue;
        if (!isset($grouped[$pkey])) {
            $grouped[$pkey] = ['heading' => patientHeading($r), 'rows' => [], 'egfrTrend' => []];
        }
        $grouped[$pkey]['rows'][] = $r;
        // eGFR trend pre tohto pacienta
        if ($r['calculator_key'] === 'egfr_ckd_epi_2021') {
            $egfr = (float)($r['result_payload']['egfr'] ?? 0);
            if ($egfr > 0) {
                $examDate = trim((string)($r['input_payload']['examination_date'] ?? ''));
                $dateStr  = $examDate !== '' ? $examDate : substr((string)($r['created_at'] ?? ''), 0, 10);
                $grouped[$pkey]['egfrTrend'][] = [
                    'date'     => $dateStr,
                    'egfr'     => $egfr,
                    'category' => (string)($r['result_payload']['g_category'] ?? ''),
                ];
            }
        }
    }

    // Zoradiť každú skupinu od najnovšieho, anonymní na koniec
    uksort($grouped, function ($a, $b) use (&$grouped) {
        if ($a === '__anon__') return 1;
        if ($b === '__anon__') return -1;
        return strcmp(
            $grouped[$a]['heading'],
            $grouped[$b]['heading']
        );
    });
    foreach ($grouped as &$g) {
        // eGFR trend chronologicky podľa dátumu vyšetrenia
        usort($g['egfrTrend'], fn($a, $b) => strcmp($a['date'], $b['date']));
    }
    unset($g);
}

// Štatistika kalkulačiek (pre filter bočný panel)
$statsByCalc = [];
foreach ($allResults as $r) {
    $k = $r['calculator_key'];
    if (!isset($statsByCalc[$k])) {
        $statsByCalc[$k] = ['count' => 0, 'label' => $r['calculator_label'] ?? CALC_LABELS[$k] ?? $k];
    }
    $statsByCalc[$k]['count']++;
}
arsort($statsByCalc);

$totalCount = array_sum(array_column($statsByCalc, 'count'));
?>
<!DOCTYPE html>
<html lang="sk">
<head>
  <?php include 'head_meta.php'; ?>
</head>
<body>
<a href="#main-content" class="skip-link">Preskočiť na hlavný obsah</a>
<?php $headerTitle = 'História výpočtov'; $showLogo = false; include 'header.php'; ?>

<main id="main-content" class="container calc-history-main" role="main">
  <?php foreach ($errors   as $e): ?><div class="alert alert-error" role="alert"><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
  <?php foreach ($messages as $m): ?><div class="alert alert-success" role="status"><?= htmlspecialchars($m) ?></div><?php endforeach; ?>

  <?php if (!isLoggedIn()): ?>
    <div class="primary-article">
      <h2>História výpočtov</h2>
      <p>Pre zobrazenie histórie výpočtov je potrebné <a href="login.php">prihlásenie</a>.</p>
    </div>
  <?php else: ?>

    <!-- Hlavička + filtre -->
    <div class="calc-history-header">
      <div>
        <h2>História výpočtov</h2>
        <p class="calc-history-subtitle">
          <?= count($grouped) ?> pacient<?= count($grouped) === 1 ? '' : (count($grouped) < 5 ? 'i' : 'ov') ?>,
          <?= $totalCount ?> záznamov
          <?php if ($filterKey): ?> &middot; <em><?= htmlspecialchars(CALC_LABELS[$filterKey] ?? $filterKey) ?></em><?php endif; ?>
          <?php if ($filterPat): ?> &middot; <em><?= htmlspecialchars($grouped[$filterPat]['heading'] ?? '') ?></em><?php endif; ?>
        </p>
      </div>
      <div class="calc-history-actions">
        <a href="calculator_history.php" class="btn-secondary<?= ($filterKey === '' && $filterPat === '') ? ' btn-secondary--active' : '' ?>">Všetci</a>
        <?php foreach ($statsByCalc as $k => $s): ?>
          <a href="?calc=<?= urlencode($k) ?>"
             class="btn-secondary<?= $filterKey === $k ? ' btn-secondary--active' : '' ?>"
             title="<?= htmlspecialchars($s['label']) ?>">
            <?= htmlspecialchars($s['label']) ?>
            <span class="calc-history-badge"><?= $s['count'] ?></span>
          </a>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Porovnanie -->
    <?php if (!empty($compareRows)): ?>
    <section class="primary-article calc-compare-section">
      <h3>Porovnanie vybraných výsledkov</h3>
      <div class="calc-compare-grid">
        <?php foreach ($compareRows as $cr):
          $rp = $cr['result_payload']; $inp = $cr['input_payload']; $calcType = $cr['calculator_key'] ?? '';
        ?>
        <div class="calc-compare-card">
          <div class="calc-compare-card__header">
            <span class="calc-compare-card__label"><?= htmlspecialchars($cr['calculator_label'] ?? '') ?></span>
            <span class="calc-compare-card__date"><?= htmlspecialchars(calcDisplayDate($cr)) ?></span>
          </div>
          <div class="calc-compare-card__patient"><?= htmlspecialchars(calculatorBuildPatientDisplay($cr)) ?></div>
          <div class="calc-compare-card__result">
            <?php if ($calcType === 'egfr_ckd_epi_2021'):
              $cat = $rp['g_category'] ?? '';
              echo '<div class="calc-result-badge ' . egfrRiskClass($cat) . '">';
              echo htmlspecialchars(number_format((float)($rp['egfr']??0),1,',',' ')) . ' ml/min';
              echo '<span>' . htmlspecialchars($cat) . '</span></div>';
            elseif ($calcType === 'kfre_4v_tangri'):
              $r5 = (float)($rp['risk_5yr']??0);
              echo '<div class="calc-result-badge ' . kfreRiskClass($r5) . '">5r: '
                 . htmlspecialchars(number_format($r5,1,',',' ')) . '%</div>';
            elseif ($calcType === 'prevent_aha_2024'):
              $a10 = (float)($rp['ascvd_10yr']??0);
              $aCls = $a10 < 3 ? 'risk-low' : ($a10 < 5 ? 'risk-moderate' : ($a10 < 10 ? 'risk-high' : 'risk-very-high'));
              echo '<div class="calc-result-badge ' . $aCls . '">ASCVD 10r: '
                 . htmlspecialchars(number_format($a10,1,',',' ')) . '%</div>';
            elseif ($calcType === 'igan'):
              echo htmlspecialchars('neoverený model, nepoužívať');
            else:
              foreach ($rp as $ck => $cv) {
                  if (is_numeric($cv)) {
                      echo '<span>' . htmlspecialchars((string) $ck) . ': ' . htmlspecialchars(number_format((float)$cv,2,',',' ')) . '</span>';
                      break;
                  }
              }
            endif; ?>
          </div>
          <?php foreach ($inp as $ik => $iv): ?>
            <div class="calc-compare-card__row">
              <span class="calc-compare-card__key"><?= htmlspecialchars((string) $ik) ?></span>
              <span class="calc-compare-card__val"><?= htmlspecialchars(is_array($iv) ? (string) json_encode($iv, JSON_UNESCAPED_UNICODE) : (string) $iv) ?></span>
            </div>
          <?php endforeach; ?>
        </div>
        <?php endforeach; ?>
      </div>
      <a href="calculator_history.php<?= $filterKey ? '?calc='.urlencode($filterKey) : '' ?>" class="btn-secondary">Zavrieť porovnanie</a>
    </section>
    <?php endif; ?>

    <?php if (empty($grouped)): ?>
      <div class="primary-article">
        <p>Žiadne uložené výsledky<?= $filterKey ? ' pre túto kalkulačku' : '' ?>.</p>
        <a href="calculators.php" class="btn-primary">Otvoriť kalkulačky</a>
      </div>
    <?php else: ?>

    <form method="GET" action="calculator_history.php" id="compare-form">
      <?php if ($filterKey): ?><input type="hidden" name="calc" value="<?= htmlspecialchars($filterKey) ?>"><?php endif; ?>
      <?php if ($filterPat): ?><input type="hidden" name="patient" value="<?= htmlspecialchars($filterPat) ?>"><?php endif; ?>

      <div class="calc-history-toolbar-global">
        <button type="submit" id="compare-btn" class="btn-secondary">Porovnať vybrané</button>
      </div>

      <?php $patIdx = 0; foreach ($grouped as $pkey => $pg):
        $patIdx++;
        $patRows = $pg['rows'];
        $egfrTrend = $pg['egfrTrend'];
        $patHeading = $pg['heading'];
        $isAnon = $pkey === '__anon__';
        $canvasId = 'egfr-trend-' . $patIdx;
      ?>
      <details class="calc-patient-section" open data-patient-idx="<?= $patIdx ?>">
        <summary class="calc-patient-summary">
          <span class="calc-patient-name"><?= htmlspecialchars($patHeading) ?></span>
          <span class="calc-patient-meta">
            <?= count($patRows) ?> záznam<?= count($patRows) === 1 ? '' : (count($patRows) < 5 ? 'y' : 'ov') ?>
            · posledný: <?= htmlspecialchars(calcDisplayDate($patRows[0])) ?>
          </span>
          <span class="calc-patient-summary-actions">
            <?php if ($filterPat === '' && !$isAnon): ?>
              <a href="?patient=<?= urlencode($pkey) ?><?= $filterKey ? '&calc='.urlencode($filterKey) : '' ?>"
                 class="calc-patient-filter-link">Len tento</a>
            <?php endif; ?>
            <button type="button" class="calc-patient-print-btn btn-secondary"
                    data-patient-idx="<?= $patIdx ?>"
                    title="Vytlačiť históriu tohto pacienta">🖨 Tlačiť</button>
          </span>
        </summary>

        <!-- eGFR trend pre pacienta -->
        <?php if (count($egfrTrend) >= 2): ?>
        <div class="calc-trend-section calc-trend-section--patient">
          <h4>Trend eGFR</h4>
          <div class="calc-trend-wrap">
            <canvas id="<?= htmlspecialchars($canvasId) ?>" class="calc-trend-canvas"></canvas>
          </div>
          <script nonce="<?= htmlspecialchars(getScriptNonce()) ?>">
          (function() {
            var data = <?= json_encode($egfrTrend, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
            var canvas = document.getElementById('<?= htmlspecialchars($canvasId) ?>');
            if (!canvas || !canvas.getContext || data.length < 2) return;
            var ctx = canvas.getContext('2d');
            var W = canvas.offsetWidth || 600; var H = 140;
            canvas.width = W; canvas.height = H;
            var PAD = {top:16,right:16,bottom:32,left:44};
            var vals = data.map(function(d){return d.egfr;});
            var maxV = Math.max.apply(null,vals.concat([120]));
            var minV = Math.max(0, Math.min.apply(null,vals)-10);
            function xP(i){return PAD.left+(i/Math.max(data.length-1,1))*(W-PAD.left-PAD.right);}
            function yP(v){return PAD.top+(1-(v-minV)/(maxV-minV))*(H-PAD.top-PAD.bottom);}
            var bands=[{from:90,to:maxV,color:'rgba(34,197,94,0.08)'},{from:60,to:90,color:'rgba(134,239,172,0.12)'},{from:45,to:60,color:'rgba(234,179,8,0.10)'},{from:30,to:45,color:'rgba(249,115,22,0.10)'},{from:15,to:30,color:'rgba(239,68,68,0.10)'},{from:minV,to:15,color:'rgba(127,29,29,0.12)'}];
            bands.forEach(function(b){var y1=yP(Math.min(b.to,maxV)),y2=yP(Math.max(b.from,minV));ctx.fillStyle=b.color;ctx.fillRect(PAD.left,y1,W-PAD.left-PAD.right,y2-y1);});
            ctx.fillStyle='#94a3b8';ctx.font='10px system-ui,sans-serif';ctx.textAlign='right';
            [15,30,45,60,90].forEach(function(v){if(v>=minV&&v<=maxV){var y=yP(v);ctx.fillText(v,PAD.left-4,y+3);ctx.strokeStyle='rgba(148,163,184,0.2)';ctx.beginPath();ctx.moveTo(PAD.left,y);ctx.lineTo(W-PAD.right,y);ctx.stroke();}});
            ctx.textAlign='center';var step=data.length>10?Math.ceil(data.length/8):1;
            data.forEach(function(d,i){if(i%step!==0&&i!==data.length-1)return;ctx.fillStyle='#94a3b8';ctx.fillText(d.date.slice(5),xP(i),H-6);});
            ctx.strokeStyle='#3b82f6';ctx.lineWidth=2;ctx.lineJoin='round';ctx.beginPath();
            data.forEach(function(d,i){var x=xP(i),y=yP(d.egfr);if(i===0)ctx.moveTo(x,y);else ctx.lineTo(x,y);});ctx.stroke();
            var catC={G1:'#22c55e',G2:'#86efac',G3a:'#eab308',G3b:'#f97316',G4:'#ef4444',G5:'#7f1d1d'};
            data.forEach(function(d,i){var x=xP(i),y=yP(d.egfr);ctx.fillStyle=catC[d.category]||'#3b82f6';ctx.beginPath();ctx.arc(x,y,4,0,Math.PI*2);ctx.fill();});
          })();
          </script>
        </div>
        <?php endif; ?>

        <!-- Tabuľka výsledkov pacienta -->
        <div class="admin-table-wrap">
        <table class="admin-table">
          <thead>
            <tr>
              <th scope="col"></th>
              <th scope="col">Dátum</th>
              <th scope="col">Kalkulačka</th>
              <th scope="col">Výsledok</th>
              <th scope="col">Akcie</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($patRows as $row):
            $rp     = $row['result_payload'];
            $calcType    = $row['calculator_key'];
            $url    = CALC_URLS[$calcType] ?? null;
            $riskCls = '';
            $resultText = '';
            if ($calcType === 'egfr_ckd_epi_2021') {
                $egfr = (float)($rp['egfr'] ?? 0); $cat = (string)($rp['g_category'] ?? '');
                $resultText = number_format($egfr,1,',',' ') . ' ml/min (' . $cat . ')';
                $riskCls = egfrRiskClass($cat);
            } elseif ($calcType === 'kfre_4v_tangri') {
                $r5 = (float)($rp['risk_5yr'] ?? 0);
                $resultText = '5r: ' . number_format($r5,1,',',' ') . '%';
                $riskCls = kfreRiskClass($r5);
            } elseif ($calcType === 'ckdpc_grams_2022') {
                $r3 = (float)($rp['risk_3yr'] ?? 0);
                $resultText = '3r: ' . number_format($r3,1,',',' ') . '%';
                $riskCls = $r3 < 5 ? 'risk-low' : ($r3 < 15 ? 'risk-moderate' : 'risk-high');
            } elseif ($calcType === 'prevent_aha_2024') {
                $a10 = (float)($rp['ascvd_10yr'] ?? 0);
                $resultText = 'ASCVD 10r: ' . number_format($a10,1,',',' ') . '%';
                $riskCls = $a10 < 3 ? 'risk-low' : ($a10 < 5 ? 'risk-moderate' : ($a10 < 10 ? 'risk-high' : 'risk-very-high'));
            } elseif ($calcType === 'igan') {
                // Výpočet IgAN bol stiahnutý (neoverené koeficienty); staré číslo sa nezobrazuje.
                $resultText = 'neoverený model, nepoužívať';
            } elseif ($calcType === 'cg_crcl') {
                $resultText = number_format((float)($rp['crcl'] ?? 0),1,',',' ') . ' ml/min';
            } elseif ($calcType === 'uacr_kdigo') {
                $resultText = number_format((float)($rp['mg_g'] ?? $rp['uacr_mg_g'] ?? 0),1,',',' ') . ' mg/g';
            } elseif ($calcType === 'kdigo_ga_risk') {
                $resultText = trim((string)($rp['g_category'] ?? '') . (string)($rp['a_category'] ?? '') . ': ' . (string)($rp['risk'] ?? '—'));
            } else {
                foreach ($rp as $ck => $cv) {
                    if (is_numeric($cv)) { $resultText = (string) $ck . ': ' . number_format((float)$cv,2,',',' '); break; }
                }
            }
          ?>
          <tr>
            <td><input type="checkbox" name="compare[]" value="<?= (int)$row['id'] ?>" class="compare-check" aria-label="Vybrať na porovnanie"></td>
            <td>
              <?= htmlspecialchars(calcDisplayDate($row)) ?>
              <?php if (isset($row['input_payload']['examination_date']) && $row['input_payload']['examination_date'] !== ''): ?>
                <small class="d-block saved-meta">ulo.: <?= htmlspecialchars(formatUserDateTime((string) ($row['created_at'] ?? ''), 'd.m.Y H:i')) ?></small>
              <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($row['calculator_label'] ?? CALC_LABELS[$calcType] ?? $calcType) ?></td>
            <td><?php if ($riskCls): ?>
                <span class="calc-result-badge <?= htmlspecialchars($riskCls) ?>"><?= htmlspecialchars($resultText) ?></span>
              <?php else: ?>
                <?= htmlspecialchars($resultText) ?>
              <?php endif; ?></td>
            <td class="admin-actions-cell">
              <?php if ($url): ?>
                <a href="<?= htmlspecialchars($url) ?>?load_id=<?= (int)$row['id'] ?>" class="btn-admin-action btn-primary-filled">Načítať</a>
                <a href="calculator_result_print.php?result_id=<?= (int)$row['id'] ?>" target="_blank" rel="noopener" class="btn-admin-action">Tlačiť</a>
              <?php endif; ?>
              <form method="POST" class="d-inline" data-confirm="Vymazať záznam?">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generateCsrfToken()) ?>">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="result_id" value="<?= (int)$row['id'] ?>">
                <button type="submit" class="btn-admin-action btn-admin-action--warn">Vymazať</button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
        </div>
      </details>
      <?php endforeach; ?>

      <script nonce="<?= htmlspecialchars(getScriptNonce()) ?>">
      (function() {
        var checks = document.querySelectorAll('.compare-check');
        var btn    = document.getElementById('compare-btn');
        var form   = document.getElementById('compare-form');
        if (!checks.length || !btn || !form) return;
        btn.hidden = true;
        checks.forEach(function(cb) {
          cb.addEventListener('change', function() {
            var sel = document.querySelectorAll('.compare-check:checked');
            btn.hidden = sel.length < 2;
            btn.textContent = 'Porovnať vybrané (' + sel.length + ')';
          });
        });
        form.addEventListener('submit', function(e) {
          var sel = Array.from(document.querySelectorAll('.compare-check:checked')).map(function(c){return c.value;});
          if (!sel.length) return;
          e.preventDefault();
          var url = 'calculator_history.php?compare=' + sel.join(',');
          <?php if ($filterKey): ?>url += '&calc=<?= urlencode($filterKey) ?>';<?php endif; ?>
          <?php if ($filterPat): ?>url += '&patient=<?= urlencode($filterPat) ?>';<?php endif; ?>
          window.location.href = url;
        });
      })();

      document.querySelectorAll('.calc-patient-summary-actions').forEach(function(actions) {
        actions.addEventListener('click', function(event) {
          event.stopPropagation();
        });
      });

      // Tlač histórie jedného pacienta
      function printPatient(patIdx) {
        var all = document.querySelectorAll('.calc-patient-section');
        // Zabezpeč, že cieľová sekcia je otvorená
        all.forEach(function(s) {
          var idx = parseInt(s.getAttribute('data-patient-idx'), 10);
          if (idx === patIdx) {
            s.setAttribute('open', '');
            s.classList.add('print-patient-active');
          } else {
            s.classList.add('print-patient-hidden');
          }
        });
        // Skry filtre a toolbar pre tlač
        var header = document.querySelector('.calc-history-header');
        var toolbar = document.querySelector('.calc-history-toolbar-global');
        if (header)  header.classList.add('no-print');
        if (toolbar) toolbar.classList.add('no-print');

        window.print();

        // Obnov stav po tlači
        all.forEach(function(s) {
          s.classList.remove('print-patient-active', 'print-patient-hidden');
        });
        if (header)  header.classList.remove('no-print');
        if (toolbar) toolbar.classList.remove('no-print');
      }

      document.querySelectorAll('.calc-patient-print-btn').forEach(function(button) {
        button.addEventListener('click', function() {
          printPatient(parseInt(button.dataset.patientIdx || '0', 10));
        });
      });
      </script>

    </form>
    <?php endif; ?>
  <?php endif; ?>
</main>

<?php include 'footer.php'; ?>
</body>
</html>
