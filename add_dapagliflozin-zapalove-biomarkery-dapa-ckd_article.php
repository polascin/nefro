<?php

// Ochrana pre správcu alebo spustenie z príkazového riadka
if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

// Dáta článku

$articles = [[
    'title' => 'Zmeny zápalových biomarkerov počas liečby dapagliflozínom v štúdii DAPA-CKD',
    'slug' => 'dapagliflozin-zapalove-biomarkery-dapa-ckd',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'V štúdii DAPA-CKD sa po roku liečby zmenili koncentrácie viacerých biomarkerov. Samostatnou otázkou zostáva, či tieto zmeny vysvetľujú klinický prínos dapagliflozínu.',
    'content' => <<<'HTML'
<p>Moedt a spolupracovníci vyšetrili vzorky od 2 795 účastníkov randomizovanej štúdie DAPA-CKD pri chronickej chorobe obličiek. Porovnali koncentrácie biomarkerov pri vstupe a po roku liečby dapagliflozínom alebo placebom. V skupine s dapagliflozínom boli po roku nižšie plazmatické hodnoty molekuly poškodenia obličky 1 (KIM-1) a sérové koncentrácie kyseliny močovej. V moči boli pri prepočte na kreatinín nižšie hodnoty KIM-1 aj monocytového chemoatraktantného proteínu 1 (MCP-1). [<a href="#zdroj-1">1</a>]</p>

<figure class="article-figure"><img src="img/dapagliflozin-zapalove-biomarkery-dapa-ckd.webp" width="1584" height="990" alt="Pipetovanie vzorky do doštičky na laboratórne stanovenie biomarkerov." loading="lazy" decoding="async"></figure>

<h2>Účinok lieku a prognostická asociácia</h2>

<p>Vzostup niektorých markerov počas prvého roka sa spájal s vyšším následným rizikom zloženého ukazovateľa zahŕňajúceho pokles odhadovanej glomerulovej filtrácie najmenej o polovicu, zlyhanie obličiek alebo úmrtie z obličkovej či kardiovaskulárnej príčiny. Randomizácia podporuje porovnanie dapagliflozínu s placebom. Zmena koncentrácie markera u jednotlivého pacienta však nebola náhodne pridelená. Asociácia preto sama osebe nedokazuje, že ovplyvnenie markera sprostredkovalo klinický účinok liečby. [<a href="#zdroj-1">1</a>, <a href="#zdroj-2">2</a>]</p>

<p>Materská štúdia preukázala zníženie rizika primárneho klinického ukazovateľa. Analýza biomarkerov vznikla dodatočne, pracovala iba s dvoma časovými bodmi a pre časť účastníkov vzorky chýbali. Výsledky tak objasňujú možné biologické súvislosti, ale neposkytujú overenú hranicu na hodnotenie odpovede konkrétneho pacienta. [<a href="#zdroj-1">1</a>, <a href="#zdroj-2">2</a>]</p>

<h2>Zdroje</h2>

<ol>
<li id="zdroj-1"><small><em>Erik Moedt, Hiddo J L Heerspink, Pam Gottschal, Peter J Greasley, Marc S Sabatine, Peter Rossing, David C Wheeler, Stephan J L Bakker, Steven G Coca. Effects of Dapagliflozin on Inflammatory Biomarkers and Associations With Clinical Outcomes in CKD: Findings From the DAPA-CKD Trial. Am J Kidney Dis. 2026, S0272-6386(26)01242-4. <a href="https://pubmed.ncbi.nlm.nih.gov/43064056/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1053/j.ajkd.2026.07.028" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2026.07.028</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638626012424" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-2"><small><em>Hiddo J L Heerspink, Bergur V Stefánsson, Ricardo Correa-Rotter, Glenn M Chertow, Tom Greene, Fan-Fan Hou, Johannes F E Mann, John J V McMurray, Magnus Lindberg, Peter Rossing, C David Sjöström, Roberto D Toto, Anna-Maria Langkilde, David C Wheeler, DAPA-CKD Trial Committees and Investigators. Dapagliflozin in Patients with Chronic Kidney Disease. N Engl J Med. 2020, 383, 1436-1446. <a href="https://pubmed.ncbi.nlm.nih.gov/32970396/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa2024816" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2024816</a> · <a href="http://www.nejm.org/doi/10.1056/NEJMoa2024816" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

// ── Vkladanie do databázy ──────────────────────────────────────────────────────

// POZOR: každý vložený článok zaradí samostatné avízo pre KAŽDÉHO odberateľa.
// Pri dávke N článkov to znamená N × počet odberateľov e-mailov naraz
// (2026-09-09: 12 článkov = 144 e-mailov). Preto je predvolená hodnota `false`.
// Na `true` prepni vedome — pri jednom článku, ktorý má ísť do newslettera.
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_dapagliflozin-zapalove-biomarkery-dapa-ckd_article',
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
