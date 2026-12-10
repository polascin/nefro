<?php

// Ochrana – len admin alebo CLI
if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

$articles = [[
    'title' => 'Pohybová rehabilitácia pri CKD štádia G3 až G4: randomizované skúšanie',
    'slug' => 'pohybova-rehabilitacia-ckd-g3-g4-rct',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Dvanásťtýždňový multidisciplinárny program pohybovej rehabilitácie zlepšil u 109 pacientov s CKD G3 až G4 silu stisku ruky o 7,3 kg, albumín a kvalitu života. Skúšanie je malé a krátke.',
    'content' => <<<'HTML'
<p>V jednocentrovom randomizovanom skúšaní v Číne zlepšil 12-týždňový multidisciplinárny program pohybovej rehabilitácie u 109 pacientov s chronickou chorobou obličiek (CKD) štádia G3 až G4 silu stisku ruky o 7,3 kg oproti kontrolnej skupine. Zlepšili sa aj sérový albumín, sebaúčinnosť a kvalita života súvisiaca so zdravím. Skúšanie je malé a krátke. [1]</p>
<figure><img src="img/pohybova-rehabilitacia-ckd-g3-g4-rct.jpg" width="1600" height="1000" loading="lazy" alt="Ručný dynamometer a činky na podložke v rehabilitačnej miestnosti."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Pacienti s CKD sa hýbu málo a fyzická zdatnosť s klesajúcou funkciou obličiek ďalej klesá. Odporúčanie KDIGO 2024 pre CKD odporúča pacientom pohybovú aktivitu strednej intenzity v kumulatívnom trvaní aspoň 150 minút týždenne, prispôsobenú ich kardiovaskulárnej zdatnosti a krehkosti. [2] Ako takúto radu preniesť do ambulantnej praxe, je otvorená otázka.</p>
<h2>Metodika</h2>
<p>Skúšanie prebiehalo od mája 2022 do marca 2023 na nefrologickom pracovisku fakultnej nemocnice. Pacientov priradili do intervenčnej (n = 54) alebo kontrolnej skupiny (n = 55) podľa poradia ambulantných návštev. Obe skupiny dostávali štandardnú nefrologickú starostlivosť. Intervenčná skupina absolvovala navyše 12-týždňový program s individuálnym zhodnotením, skupinovou edukáciou, osobným poradenstvom a kontrolami. Primárne ukazovatele, merané na začiatku, po 6 a po 12 týždňoch, zahŕňali silu stisku ruky, funkciu obličiek, stav výživy, sebaúčinnosť a kvalitu života. [1]</p>
<h2>Výsledky</h2>
<p>Sila stisku ruky sa v intervenčnej skupine zvýšila za 12 týždňov o 7,28 kg viac ako v kontrolnej skupine (95 % IS 4,12 až 10,45). Index telesnej hmotnosti klesol o 2,56 kg/m² viac. Priaznivé zmeny sérového albumínu, sebaúčinnosti a kvality života boli prítomné po 6 aj po 12 týždňoch, priaznivý rozdiel v eGFR len po 12 týždňoch. Hemoglobín sa medzi skupinami nelíšil. [1]</p>
<h2>Interpretácia</h2>
<p>Zlepšenie svalovej sily je pre pacienta s CKD prakticky dôležité, lebo slabý stisk ruky súvisí s krehkosťou a horšou prognózou. Rozdiel v eGFR po 12 týždňoch treba čítať opatrne. Pri zmene svalovej hmoty a hmotnosti sa mení aj tvorba kreatinínu a odhad podľa kreatinínu nemusí odrážať skutočnú filtráciu. Pokles indexu telesnej hmotnosti o 2,6 kg/m² za tri mesiace je navyše veľký a bez údajov o zložení tela ho nemožno jednoznačne interpretovať. [1]</p>
<p>Výsledok podporuje to, čo odporúča KDIGO: pohyb ako súčasť bežnej starostlivosti o pacienta s CKD, ideálne s individuálnym plánom a kontrolou. [1][2]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Jedno centrum, 109 pacientov, sledovanie 12 týždňov.</li>
<li>Priradenie podľa poradia návštev, nie skutočne náhodné; bez zaslepenia.</li>
<li>Viacero primárnych ukazovateľov bez tvrdých klinických výsledkov.</li>
<li>Článok vychádza z abstraktu, plný text nebol dostupný.</li>
</ul>
<h2>Záver</h2>
<p>Krátky multidisciplinárny program pohybovej rehabilitácie zlepšil u pacientov s CKD G3 až G4 svalovú silu, výživu a kvalitu života. Vplyv na funkciu obličiek a tvrdé výsledky treba overiť vo väčších skúšaniach. [1]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Shiying Cai, Xiali Yang, Haicheng Ye, Zhiping Yang, Linghui Zhou, Peijin Bai, Juan Xu. Multidisciplinary exercise rehabilitation program for patients with stage 3-4 chronic kidney disease in China: a randomized controlled trial. Nephron. 2026. Online pred tlačou. <a href="https://pubmed.ncbi.nlm.nih.gov/43094215/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1159/nef/adtag017" target="_blank" rel="noopener noreferrer">DOI 10.1159/nef/adtag017</a> · <a href="https://academic.oup.com/nef/advance-article/doi/10.1159/nef/adtag017/9132384" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group. KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney Int. 2024;105(4S):S117-S314. <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253823007664" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'pohybova-rehabilitacia-ckd-g3-g4-rct',
]);

$inserted    = $result['inserted'];
$updated     = $result['updated'];
$skipped     = $result['skipped'];
$queuedTotal = $result['queued'];
$errors      = $result['errors'];

$total = count($articles);

if (php_sapi_name() === 'cli') {
    echo "\n";
    echo "──────────────────────────────────────────────────────\n";
    echo "Migrácia článku: " . $articles[0]['title'] . "\n";
    echo "──────────────────────────────────────────────────────\n";
    echo "Výsledok: $inserted vložených, $updated aktualizovaných z $total článkov.\n";
    echo "Preskočení (bez zmeny):        $skipped\n";
    echo "Zaradených do fronty avíz:     $queuedTotal\n";
    if (!empty($errors)) {
        echo "\nChyby:\n";
        foreach ($errors as $err) {
            echo "  - $err\n";
        }
    }
    echo "──────────────────────────────────────────────────────\n\n";
} else {
    ?>
    <!DOCTYPE html>
    <html lang="sk">
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Migrácia článku</title>
      <link rel="stylesheet" href="index.css?v=20260509-1&cb=<?= filemtime('index.css') ?>">
    </head>
    <body>
      <main class="container pt-60 pb-60">
        <div class="auth-container">
          <h2>Migrácia článku</h2>

          <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
              <ul><?php foreach ($errors as $err): ?><li><?= htmlspecialchars($err) ?></li><?php endforeach; ?></ul>
            </div>
          <?php endif; ?>

          <div class="alert <?= ($inserted + $updated) > 0 ? 'alert-success' : 'alert-info' ?>">
            <p><strong>Výsledok:</strong> <?= $inserted ?> vložených, <?= $updated ?> aktualizovaných z <?= $total ?> článkov. <?= $skipped ?> bez zmeny.</p>
            <?php if ($queuedTotal > 0): ?>
              <p>Do fronty avíz zaradených: <strong><?= $queuedTotal ?></strong> e-mailov.</p>
            <?php endif; ?>
          </div>

          <ul>
            <?php foreach ($articles as $a): ?>
              <li><strong><?= htmlspecialchars($a['title']) ?></strong> (slug: <code><?= htmlspecialchars($a['slug']) ?></code>)</li>
            <?php endforeach; ?>
          </ul>

          <p class="mt-30">
            <a href="index.php" class="btn-primary">← Späť na hlavnú stránku</a>
            &nbsp;
            <a href="admin_articles.php" class="btn-secondary-small">Správa článkov</a>
          </p>
        </div>
      </main>
      <?php include 'footer.php'; ?>
    </body>
    </html>
    <?php
}
?>
