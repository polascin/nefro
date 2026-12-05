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
    'title' => 'Fosfátové prísady v potravinách a meranie skutočného príjmu fosforu',
    'slug' => 'fosfatove-prisady-skutocny-prijem-hyperfosfatemia',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Prítomnosť fosfátovej prísady možno zistiť zo zloženia výrobku. Koľko fosforu človek skutočne prijal a koľko sa vstrebalo, je podstatne ťažšie určiť. Tento rozdiel vysvetľuje časť neistoty vo výskume dlhodobého rizika pre obličky.',
    'content' => <<<'HTML'
<p>Prítomnosť fosfátovej prísady možno zistiť zo zloženia výrobku. Koľko fosforu človek skutočne prijal a koľko sa vstrebalo, je podstatne ťažšie určiť. Tento rozdiel vysvetľuje časť neistoty vo výskume dlhodobého rizika pre obličky.</p>
<p>Odborný prehľad rozoberá technologickú úlohu prísad, rôzne formy fosfátov a obmedzenia výživových databáz. Neúplný údaj o obsahu prísady aj nepresný záznam skonzumovanej porcie sťažujú odhad individuálnej expozície. Z pozorovanej súvislosti medzi priemyselne spracovanou stravou a chorobou obličiek preto nemožno oddeliť účinok samotných fosfátov. [1]</p>
<figure><img src="img/fosfatove-prisady-skutocny-prijem-hyperfosfatemia.jpg" width="1600" height="1000" loading="lazy" alt="Plátok priemyselne spracovaného syra v neoznačenom obale."></figure>
<p>Inú otázku skúšali Sullivanová a spolupracovníci u hemodialyzovaných pacientov s hyperfosfatémiou. Edukáciu o rozpoznávaní fosfátových prísad v potravinách porovnali s bežnou starostlivosťou. Po troch mesiacoch bol pokles sérového fosforu v intervenčnej skupine o 0,6 mg/dl väčší. [2]</p>
<p>Randomizované skúšanie teda zachytilo zmenu laboratórneho ukazovateľa po cielenej edukácii. Neurčilo bezpečnú hranicu príjmu pre zdravú populáciu ani účinok vynechania prísad na mortalitu či progresiu choroby obličiek. [1, 2]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Mona S Calvo, Jaime Uribarri. Phosphate Additives in Ultra-Processed Foods: Greater Intake, Distribution, and Bioavailability, With Hidden Risks to Kidney Health. Seminars in nephrology. 2026 · 46 · 151755. <a href="https://pubmed.ncbi.nlm.nih.gov/43098846/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.semnephrol.2026.151755" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.semnephrol.2026.151755</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0270929526000744" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Catherine Sullivan, Srilekha S Sayre, Janeen B Leon, Rhoderick Machekano, Thomas E Love, David Porter, Marquisha Marbury, Ashwini R Sehgal. Effect of food additives on hyperphosphatemia among patients with end-stage renal disease: a randomized controlled trial. JAMA. 2009 · 301 · 629-35. <a href="https://pubmed.ncbi.nlm.nih.gov/19211470/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1001/jama.2009.96" target="_blank" rel="noopener noreferrer">DOI 10.1001/jama.2009.96</a> · <a href="http://jama.jamanetwork.com/article.aspx?doi=10.1001/jama.2009.96" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'fosfatove-prisady-skutocny-prijem-hyperfosfatemia',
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
