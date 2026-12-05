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
    'title' => 'Ako výpočet očakávanej úmrtnosti mení porovnanie dialyzačných stredísk',
    'slug' => 'standardizovana-umrtnost-porovnanie-dialyzacnych-stredisk',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Ak dve dialyzačné strediská porovnávame podľa úmrtnosti, záleží aj na tom, koľko úmrtí u ich pacientov očakávame. V americkej štúdii sa hodnotenie stredísk zmenilo už po úprave výpočtu, hoci autori v oboch modeloch vychádzali z tých istých úmrtí.',
    'content' => <<<'HTML'
<p>Ak dve dialyzačné strediská porovnávame podľa úmrtnosti, záleží aj na tom, koľko úmrtí u ich pacientov očakávame. V americkej štúdii sa hodnotenie stredísk zmenilo už po úprave výpočtu, hoci autori v oboch modeloch vychádzali z tých istých úmrtí.</p>
<p>Koukounas a spolupracovníci porovnali údaje zo 6 895 dialyzačných stredísk v USA za roky 2017 až 2020. Štandardizovaný pomer úmrtnosti (SMR) vyjadruje pomer pozorovaného počtu úmrtí k počtu očakávanému podľa modelu. Výskumníci prepočítali ukazovateľ po vypustení údajov o rase a etnickej príslušnosti. Osobitne sledovali strediská podľa sociálnych podmienok pacientov pri začatí dialýzy. [1]</p>
<figure><img src="img/standardizovana-umrtnost-porovnanie-dialyzacnych-stredisk.jpg" width="1600" height="1000" loading="lazy" alt="Prázdne dialyzačné pracovisko s dvoma schematickými krivkami v popredí."></figure>
<p>V pôvodnom modeli mali strediská s najnižším sociálnym rizikom priemerný SMR 0,93 a strediská s najvyšším rizikom 1,03. Po vypustení oboch premenných bol rozdiel medzi týmito skupinami blízky nule. Najvýraznejšie sa hodnotenie zlepšilo v strediskách s najvyšším podielom černošských pacientov nehispánskeho pôvodu podľa kategórií amerického registra. [1]</p>
<p>Analýza prepočítala historické údaje. Zmena hodnotenia preto nedokladá zmenu prežívania pacientov ani zlepšenie poskytnutej starostlivosti. Pri porovnávaní pracovísk treba poznať premenné vstupujúce do výpočtu očakávaných úmrtí. Výber týchto premenných je aj témou sprievodného redakčného komentára. [1, 2]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Kalli G Koukounas, Louis Boyang, Christopher H Schmid, Rachel E Patzer, Adam S Wilk, Kelsey M Drewry, Rajnish Mehrotra, Maricruz Rivera-Hernandez, David J Meyers, Daeho Kim, Ankur D Shah, Amal N Trivedi. Removing Race From Standardized Mortality Ratio Risk Adjustment in Dialysis Care Quality Measurement. JAMA internal medicine. 2026. <a href="https://pubmed.ncbi.nlm.nih.gov/43037992/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1001/jamainternmed.2026.5632" target="_blank" rel="noopener noreferrer">DOI 10.1001/jamainternmed.2026.5632</a> · <a href="https://jamanetwork.com/journals/jamainternalmedicine/fullarticle/2856316" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Laura A Hatfield. Value Judgments in Comparing Dialysis Facility Performance. JAMA internal medicine. 2026. <a href="https://pubmed.ncbi.nlm.nih.gov/43037972/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1001/jamainternmed.2026.5633" target="_blank" rel="noopener noreferrer">DOI 10.1001/jamainternmed.2026.5633</a> · <a href="https://jamanetwork.com/journals/jamainternalmedicine/fullarticle/2856321" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'standardizovana-umrtnost-porovnanie-dialyzacnych-stredisk',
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
