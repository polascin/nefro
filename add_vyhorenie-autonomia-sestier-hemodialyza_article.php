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
    'title' => 'Vyhorenie, pracovná autonómia a vzťah dialyzačnej sestry s pacientom',
    'slug' => 'vyhorenie-autonomia-sestier-hemodialyza',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Dialyzačné sestry, ktoré v dotazníku uvádzali vyššiu mieru vyhorenia, zároveň menej priaznivo hodnotili svoju starostlivosť o vzťah s pacientom. Určitú úlohu v tomto vzťahu mohla mať samostatnosť pri práci.',
    'content' => <<<'HTML'
<p>Dialyzačné sestry, ktoré v dotazníku uvádzali vyššiu mieru vyhorenia, zároveň menej priaznivo hodnotili svoju starostlivosť o vzťah s pacientom. Určitú úlohu v tomto vzťahu mohla mať samostatnosť pri práci.</p>
<p>Na juhokórejskom prieskume sa zúčastnilo 201 sestier z nemocníc a dialyzačných ambulancií. V rovnakom období vyplnili validované dotazníky o vyhorení, pracovnej autonómii a vlastnom správaní voči pacientom. Výskumníci pri analýze zohľadnili vek, pracovnú pozíciu a odbornú prax. [1]</p>
<figure><img src="img/vyhorenie-autonomia-sestier-hemodialyza.jpg" width="1600" height="1000" loading="lazy" alt="Rozhovor dvoch sestier v dialyzačnom stredisku."></figure>
<p>Vyššie skóre vyhorenia súviselo s nižším hodnotením vzťahovej stránky starostlivosti (korelačný koeficient −0,34). Vyššia pracovná autonómia, naopak, súvisela s priaznivejším hodnotením. Autori zistili aj slabú nepriamu štatistickú súvislosť cez autonómiu. [1]</p>
<p>Všetky tri oblasti hodnotili samotné sestry. Chýbal nezávislý pohľad pacientov a z jednorazového merania nepoznáme poradie zmien. Účinok organizačnej zmeny, napríklad väčšieho priestoru na samostatné rozhodovanie, by bolo potrebné sledovať v čase. [1]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>SeoYeon Park, JaeLan Shim. Association of Burnout With Interpersonal Caring Behavior Among Hemodialysis Nurses: Indirect Association Through Job Autonomy. Hemodialysis international. International Symposium on Home Hemodialysis. 2026. <a href="https://pubmed.ncbi.nlm.nih.gov/43098664/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1111/hdi.70138" target="_blank" rel="noopener noreferrer">DOI 10.1111/hdi.70138</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/hdi.70138" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'vyhorenie-autonomia-sestier-hemodialyza',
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
