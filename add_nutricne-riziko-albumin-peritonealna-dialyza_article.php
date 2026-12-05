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
    'title' => 'Nutričné skóre a samotný albumín pri odhade mortality na peritoneálnej dialýze',
    'slug' => 'nutricne-riziko-albumin-peritonealna-dialyza',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Japonské skóre vyvinuté pre hemodialýzu rozlíšilo skupiny pacientov na peritoneálnej dialýze s odlišnou mortalitou. Pri dvojročnom odhade však samotný sérový albumín rozlišoval pacientov lepšie.',
    'content' => <<<'HTML'
<p>Japonské skóre vyvinuté pre hemodialýzu rozlíšilo skupiny pacientov na peritoneálnej dialýze s odlišnou mortalitou. Pri dvojročnom odhade však samotný sérový albumín rozlišoval pacientov lepšie.</p>
<p>Autori použili údaje 1 181 dospelých v registri peritoneálnej dialýzy. Index nutričného rizika NRI-JH zahŕňa index telesnej hmotnosti, albumín, kreatinín a celkový cholesterol. Sledovanie úmrtí sa končilo pri prvom trvalom ukončení peritoneálnej dialýzy. [1]</p>
<figure><img src="img/nutricne-riziko-albumin-peritonealna-dialyza.jpg" width="1600" height="1000" loading="lazy" alt="Skúmavka so sérom pripravená na laboratórne vyšetrenie."></figure>
<p>V skupine s vysokým skóre bol upravený pomer rizík úmrtia zo všetkých príčin oproti skupine s nízkym skóre 3,29 (95 % interval spoľahlivosti 2,08 až 5,23). Plocha pod krivkou ROC pre dvojročnú mortalitu pritom dosiahla 0,635 pri NRI-JH a 0,702 pri samotnom albumíne. [1]</p>
<p>Výrazný rozdiel v mortalite medzi krajnými kategóriami ešte nezaručuje presné zoradenie jednotlivcov podľa rizika. Táto retrospektívna analýza tiež nehodnotila, či nutričná intervencia vedená skóre zlepší prežívanie. [1]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Kazuhiro Okamura, Shunsuke Yamada, Shoji Tsuneyoshi, Tomoya Hamashoji, Kazuhiko Tsuruya, Tetsuro Ago, Toshiaki Nakano. Association of a hemodialysis-derived nutritional risk score with mortality in peritoneal dialysis: A multicenter cohort study. Clinical nutrition ESPEN. 2026 · 76 · 105262. <a href="https://pubmed.ncbi.nlm.nih.gov/43098355/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.clnesp.2026.105262" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.clnesp.2026.105262</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2405457726023594" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'nutricne-riziko-albumin-peritonealna-dialyza',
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
