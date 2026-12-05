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
    'title' => 'Pneumatická kompresia počas hemodialýzy a vzdialenosť prejdená za šesť minút',
    'slug' => 'pneumaticka-kompresia-pocas-hemodialyzy-chodza',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'V pilotnom randomizovanom skúšaní sa po prerušovanej pneumatickej kompresii počas hemodialýzy zlepšila vzdialenosť prejdená za šesť minút. Pri sile stisku ani opakovanom vstávaní zo stoličky sa rozdiel nepreukázal.',
    'content' => <<<'HTML'
<p>V pilotnom randomizovanom skúšaní sa po prerušovanej pneumatickej kompresii počas hemodialýzy zlepšila vzdialenosť prejdená za šesť minút. Pri sile stisku ani opakovanom vstávaní zo stoličky sa rozdiel nepreukázal.</p>
<p>Z 30 náhodne pridelených účastníkov dostávalo 14 popri bežnej starostlivosti pneumatickú kompresiu pri každej dialýze počas 12 týždňov. Ostatní dostávali bežnú starostlivosť. Záverečné funkčné vyšetrenie dokončilo 26 účastníkov. [1]</p>
<figure><img src="img/pneumaticka-kompresia-pocas-hemodialyzy-chodza.jpg" width="1600" height="1000" loading="lazy" alt="Pneumatická kompresná manžeta nasadená na predkolení."></figure>
<p>Rozdiel v zmene prejdenej vzdialenosti medzi skupinami bol 49,5 m v prospech kompresie (95 % interval spoľahlivosti 5,4 až 93,6 m). Široké rozpätie pripúšťa tak malý, ako aj oveľa väčší účinok. Zlepšenie jedného funkčného testu navyše nesprevádzala porovnateľná zmena vo všetkých skúmaných oblastiach. [1]</p>
<p>Pre rehabilitáciu dialyzovaných pacientov je podstatné, či by účinok pretrval a prejavil sa aj pri bežnej chôdzi mimo strediska. Malé skúšanie s krátkym sledovaním túto otázku nezodpovedalo. [1]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Dexuan Xu, Yixiu Liu, Xiaomei Jiang, Qinjuan Xu, Mingming Jiang, Huagang Hu. Effect of Intermittent Pneumatic Compression on Physical Function in Hemodialysis Patients: A Pilot Randomized Controlled Trial. Hemodialysis international. International Symposium on Home Hemodialysis. 2026. <a href="https://pubmed.ncbi.nlm.nih.gov/43078784/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1111/hdi.70132" target="_blank" rel="noopener noreferrer">DOI 10.1111/hdi.70132</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/hdi.70132" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'pneumaticka-kompresia-pocas-hemodialyzy-chodza',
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
