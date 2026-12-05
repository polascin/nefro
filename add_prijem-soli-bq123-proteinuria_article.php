<?php

if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

$articles = [[
    'title' => 'Príjem soli a odpoveď proteinúrie na blokádu endotelínového receptora A',
    'slug' => 'prijem-soli-bq123-proteinuria',
    'excerpt' => 'Pri nižšom príjme soli počas infúzie BQ123 klesla proteinúria aj glomerulová filtrácia. Systolický tlak klesol pri oboch režimoch príjmu soli.',
    'author' => 'MUDr. Ľubomír Polaščín',
    'content' => <<<'HTML'
<p>V skríženej štúdii u dospelých s nediabetickou proteinurickou chronickou chorobou obličiek znížila infúzia BQ123 systolický tlak aj pri obvyklom príjme soli. Štatisticky významný pokles proteinúrie oproti placebu však autori pozorovali len počas obdobia s nižším príjmom soli. Rozdiel je podstatný pri interpretácii akútnej odpovede obličky na selektívnu blokádu endotelínového receptora A. [1]</p>

<figure><img src="img/prijem-soli-bq123-proteinuria.jpg" alt="Kryštály kuchynskej soli na tmavomodrej laboratórnej miske." width="1584" height="990" loading="lazy"><figcaption>Ilustračný obrázok.</figcaption></figure>

<h2>Tá istá osoba pri dvoch režimoch príjmu soli</h2>

<p>Všetkých 12 účastníkov užívalo maximálnu tolerovanú liečbu blokujúcu systém renín-angiotenzín-aldosterón. Každý absolvoval v náhodnom poradí dve 14-dňové obdobia. Pri obvyklej strave príjem zodpovedal 13,3 g soli denne, po obmedzení 6,3 g denne. Ide o gramy kuchynskej soli. Počas každého obdobia účastníci pri oddelených návštevách dostali v dvojito zaslepenom porovnaní intravenózne BQ123 aj placebo. [1]</p>

<p>Po BQ123 klesol systolický tlak približne o 12 až 14 mmHg a pri oboch režimoch sa zvýšil prietok krvi obličkami. Počas nižšieho príjmu soli bol najväčší pokles glomerulovej filtrácie oproti placebu približne 5 ml/min/1,73 m². Znížila sa aj filtračná frakcia a rýchlosť vylučovania bielkovín močom klesla približne o 300 µg/min. Údaj opisuje zmenu počas merania a nemožno ho prepočítať na dosiahnutú dlhodobú dennú proteinúriu. [1]</p>

<h2>Hranice hemodynamického výsledku</h2>

<p>Skoršia randomizovaná skrížená štúdia ukázala, že pri nediabetickej nefropatii môže nižší príjem sodíka zosilniť pokles proteinúrie aj počas liečby inhibítorom angiotenzín konvertujúceho enzýmu. Išlo o inú liečbu a dlhšie obdobia pozorovania. Výsledok podporuje význam príjmu sodíka pri interpretácii antiproteinurickej odpovede. [2]</p>

<p>Autori štúdie BQ123 interpretujú zmeny ako priaznivú krátkodobú hemodynamickú odpoveď. Samotná štatistická významnosť pri jednom režime a jej absencia pri druhom ešte nepreukazujú rozdiel medzi režimami. Súbor bol malý a po jednorazovej infúzii sa nesledovalo zlyhanie obličiek ani dlhodobý priebeh filtrácie. Prenos výsledku na chronickú perorálnu liečbu antagonistami endotelínových receptorov preto zostáva otvorený. [1]</p>

<h2>Zdroje</h2>

<ol>

<li><small><em>Dan Pugh, Gavin B Chapman, Victoria James, Alexandra Armstrong, Fiona A Chapman, Vanessa Melville, Lorraine Bruce, Jane Goddard, David J Webb, Matthew A Bailey, Neeraj Dhaun. Dietary sodium restriction enhances the renoprotective efficacy of endothelin-A receptor antagonism in proteinuric chronic kidney disease. Kidney Int. 2026, online 19. 11. 2026. <a href="https://doi.org/10.1016/j.kint.2026.10.033" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2026.10.033</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43057618/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.sciencedirect.com/science/article/pii/S0085253826009592" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>

<li><small><em>Maartje C J Slagman, Femke Waanders, Marc H Hemmelder, Arend-Jan Woittiez, Wilbert M T Janssen, Hiddo J Lambers Heerspink, Gerjan Navis, Gozewijn D Laverman, HOlland NEphrology STudy Group. Moderate dietary sodium restriction added to angiotensin converting enzyme inhibition compared with dual blockade in lowering proteinuria and blood pressure: randomised controlled trial. BMJ. 2011; 343:d4366. <a href="https://doi.org/10.1136/bmj.d4366" target="_blank" rel="noopener noreferrer">DOI 10.1136/bmj.d4366</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/21791491/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.bmj.com/content/343/bmj.d4366" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>

</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_prijem-soli-bq123-proteinuria_article',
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
