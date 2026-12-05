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
    'title' => 'Čo pridáva rýchlosť poklesu filtrácie k aktuálnej hodnote pri IgA nefropatii',
    'slug' => 'pokles-egfr-prognoza-iga-nefropatie',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Pri nefropatii s depozitmi imunoglobulínu A (IgA nefropatii) niesol dlhodobý priebeh odhadovanej glomerulovej filtrácie (eGFR) prognostickú informáciu aj po zohľadnení jej aktuálnej hodnoty.',
    'content' => <<<'HTML'
<p>Pri nefropatii s depozitmi imunoglobulínu A (IgA nefropatii) niesol dlhodobý priebeh odhadovanej glomerulovej filtrácie (eGFR) prognostickú informáciu aj po zohľadnení jej aktuálnej hodnoty.</p>
<p>V japonskej kohorte 937 pacientov s biopticky potvrdenou IgA nefropatiou autori spojili model opakovaných meraní eGFR s analýzou času do obličkovej príhody. Za príhodu považovali pokles eGFR aspoň o 40 % alebo začatie liečby nahrádzajúcej funkciu obličiek. Pri mediáne sledovania šesť rokov ju zaznamenali u 78 pacientov. [1]</p>
<figure><img src="img/pokles-egfr-prognoza-iga-nefropatie.jpg" width="1600" height="1000" loading="lazy" alt="Mikroskop a podložné sklíčko na pracovisku obličkovej patológie."></figure>
<p>Pri rýchlejšom ročnom poklese eGFR o jednu smerodajnú odchýlku, v tomto modeli o 0,31 ml/min/1,73 m² za rok, bol pomer rizík 1,82. Súvislosť pretrvala aj po zohľadnení aktuálnej eGFR a klinických a histologických charakteristík. Uvedená odchýlka nie je klinickou hranicou progresie. [1]</p>
<p>Pre ambulanciu výsledok vysvetľuje, prečo môžu mať dvaja pacienti s rovnakou dnešnou eGFR rozdielnu prognózu. Otázka pre liekové skúšanie je iná. Na preukázanie, že liečbou dosiahnutá zmena rýchlosti poklesu spoľahlivo predpovedá jej účinok na zlyhanie obličiek, samotná observačná kohorta nestačí. [1]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Takaya Sasaki, Nobuo Tsuboi, Kentaro Koike, Hiroyuki Ueda, Masahiro Okabe, Shinya Yokote, Akihiro Shimizu, Keita Hirano, Tetsuya Kawamura, Takashi Yokoo, Yusuke Suzuki, J-IGACS Working Group. Estimated glomerular filtration rate slope and kidney outcomes in IgA nephropathy. Nephrology, dialysis, transplantation : official publication of the European Dialysis and Transplant Association - European Renal Association. 2026 · 41 · 2198-2204. <a href="https://pubmed.ncbi.nlm.nih.gov/41990459/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/ndt/gfag089" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfag089</a> · <a href="https://academic.oup.com/ndt/article/41/12/2198/8656791" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'pokles-egfr-prognoza-iga-nefropatie',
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
