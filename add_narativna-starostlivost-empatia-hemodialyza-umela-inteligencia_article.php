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
    'title' => 'Rozprávanie pacienta, empatia a umelá inteligencia na hemodialýze',
    'slug' => 'narativna-starostlivost-empatia-hemodialyza-umela-inteligencia',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'List v Hemodialysis International otvára otázku využitia umelej inteligencie pri práci s rozprávaním dialyzovaného pacienta. Samostatnou otázkou je, aký úžitok má samotná naratívna ošetrovateľská starostlivosť a či technológia pridáva niečo navyše.',
    'content' => <<<'HTML'
<p>List v Hemodialysis International otvára otázku využitia umelej inteligencie pri práci s rozprávaním dialyzovaného pacienta. Samostatnou otázkou je, aký úžitok má samotná naratívna ošetrovateľská starostlivosť a či technológia pridáva niečo navyše.</p>
<p>V randomizovanom skúšaní pri vysokopriepustnej hemodialýze dostávala jedna skupina naratívnu starostlivosť a druhá bežnú starostlivosť. V každej bolo 39 pacientov. Výskumníci sledovali okrem iného spokojnosť s ošetrovaním a kvalitu života. [2]</p>
<figure><img src="img/narativna-starostlivost-empatia-hemodialyza-umela-inteligencia.jpg" width="1600" height="1000" loading="lazy" alt="Sestra sedí pri pacientovi počas hemodialýzy."></figure>
<p>Intervenčná skupina uvádzala vyššiu spokojnosť a lepšie skóre kvality života. Pri výsledkoch liečby a hodnotení funkcie obličiek autori významný rozdiel nezistili. V skúšaní sa netestovala umelá inteligencia, preto z neho nemožno vyvodiť účinok jej použitia pri rozhovore. [2]</p>
<p>Pri hodnotení nástroja by malo význam oddelene posúdiť, či presne zachytí pacientovu skúsenosť a či samotný pacient vníma komunikáciu ako lepšiu. Otázku otvorenú odborným listom by zodpovedalo až priame porovnanie s rovnakou starostlivosťou bez tohto nástroja. [1, 2]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Yen-Lin Chiu, Chia-Ter Chao. Re-Imagining Dialysis Empathy Through AI (Artificial Intelligence)-Empowered Narrative Practice. Hemodialysis international. International Symposium on Home Hemodialysis. 2026. <a href="https://pubmed.ncbi.nlm.nih.gov/43094276/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1111/hdi.70137" target="_blank" rel="noopener noreferrer">DOI 10.1111/hdi.70137</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/hdi.70137" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Yaping Weng, Leibin Hu, Shanshan Zhuang, Yafeng Shi, Chaofan Xu, Chunbo Liu. Effects of High-flux Hemodialysis With Narrative Care on Clinical Efficacy and Prognostic Quality of Life of Patients With Chronic Renal Failure. Alternative therapies in health and medicine. 2023 · 29 · 164-169. <a href="https://pubmed.ncbi.nlm.nih.gov/36933248/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'narativna-starostlivost-empatia-hemodialyza-umela-inteligencia',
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
