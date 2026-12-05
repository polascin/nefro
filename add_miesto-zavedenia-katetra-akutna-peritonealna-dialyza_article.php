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
    'title' => 'Miesto zavedenia katétra a únik dialyzátu pri akútnej peritoneálnej dialýze',
    'slug' => 'miesto-zavedenia-katetra-akutna-peritonealna-dialyza',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Pri hodnotení rizika úniku dialyzátu treba rozlišovať stredové a paramediálne zavedenie katétra, ale aj samotnú techniku implantácie. Výsledky chirurgického zavedenia pri plánovanej dialýze nemožno bez ďalšieho preniesť na perkutánny výkon pri akútnom stave.',
    'content' => <<<'HTML'
<p>Pri hodnotení rizika úniku dialyzátu treba rozlišovať stredové a paramediálne zavedenie katétra, ale aj samotnú techniku implantácie. Výsledky chirurgického zavedenia pri plánovanej dialýze nemožno bez ďalšieho preniesť na perkutánny výkon pri akútnom stave.</p>
<p>Yaxley a Mantha reagovali na opis zavedenia katétra pre akútnu peritoneálnu dialýzu. Upozorňujú, že skoršie chirurgické série a neskoršie porovnania neposkytujú jednotný obraz o úniku pri jednotlivých miestach vstupu. Časopis uverejnil aj odpoveď pôvodných autorov. [1, 2, 3]</p>
<figure><img src="img/miesto-zavedenia-katetra-akutna-peritonealna-dialyza.jpg" width="1600" height="1000" loading="lazy" alt="Mäkký peritoneálny dialyzačný katéter na pripravenom pracovnom poli."></figure>
<p>V staršom randomizovanom porovnaní 37 pacientov pred plánovanou kontinuálnou ambulantnou peritoneálnou dialýzou sledovali mechanické zlyhanie katétra. Najčastejším dôvodom zlyhania bola nezvratná migrácia hrotu. Odhad ročného prežívania katétra bez mechanického zlyhania sa medzi skupinami významne nelíšil. [4]</p>
<p>Tento ukazovateľ zahŕňal viac príčin zlyhania. Malá štúdia preto neurčuje, aký je samostatný účinok miesta perkutánneho vstupu na skorý únik pri akútnej dialýze. Pri čítaní operačných sérií má význam oddeliť spôsob zavedenia, indikáciu a konkrétnu komplikáciu. [1, 4]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Julian Yaxley, Murty Mantha. Placement of a Catheter for Acute Peritoneal Dialysis. The New England journal of medicine. 2026 · 395 · e34. <a href="https://pubmed.ncbi.nlm.nih.gov/43084805/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMc2612340" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMc2612340</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMc2612340" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Sean Armstrong, Manish Sood, Paul Komenda. Placement of a Catheter for Acute Peritoneal Dialysis. Reply. The New England journal of medicine. 2026 · 395 · e34. <a href="https://pubmed.ncbi.nlm.nih.gov/43084806/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMc2612340" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMc2612340</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMc2612340" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Sean Armstrong, Sara Dunsmore, Claudio Rigatto, Manish Sood, Paul Komenda. Placement of a Catheter for Acute Peritoneal Dialysis. The New England journal of medicine. 2026 · 395 · e9. <a href="https://pubmed.ncbi.nlm.nih.gov/42617116/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMvcm1900723" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMvcm1900723</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMvcm1900723" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>E Ejlersen, K Steven, H Løkkegaard. Paramedian versus midline incision for the insertion of permanent peritoneal dialysis catheters. A randomized clinical trial. Scandinavian journal of urology and nephrology. 1990 · 24 · 151-4. <a href="https://pubmed.ncbi.nlm.nih.gov/2192446/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.3109/00365599009180383" target="_blank" rel="noopener noreferrer">DOI 10.3109/00365599009180383</a> · <a href="https://www.tandfonline.com/doi/full/10.3109/00365599009180383" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'miesto-zavedenia-katetra-akutna-peritonealna-dialyza',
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
