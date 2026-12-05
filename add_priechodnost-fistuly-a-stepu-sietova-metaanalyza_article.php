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
    'title' => 'Lieky na udržanie priechodnosti dialyzačnej fistuly a štepu',
    'slug' => 'priechodnost-fistuly-a-stepu-sietova-metaanalyza',
    'excerpt' => 'Sieťová metaanalýza hodnotila natívne fistuly a cievne štepy oddelene. Výsledok závisel od toho, či štúdie sledovali skorú trombózu, použiteľnosť fistuly alebo dlhodobú priechodnosť štepu.',
    'author' => 'MUDr. Ľubomír Polaščín',
    'content' => <<<'HTML'
<p>Pri novozaloženej arteriovenóznej fistule má pre pacienta význam, či ju bude možné opakovane punktovať a použiť na hemodialýzu. Krátkodobé zníženie výskytu trombózy odpovedá iba na časť tejto otázky. Shang a spoluautori preto v sieťovej metaanalýze posudzovali druh cievneho prístupu, sledovanú príhodu aj čas, v ktorom ju pôvodné štúdie zaznamenali. [1]</p>

<figure><img src="img/priechodnost-fistuly-a-stepu-sietova-metaanalyza.jpg" alt="Zakrivený úsek syntetickej cievnej protézy s viditeľným lúmenom na modrej podložke." width="1584" height="990" loading="lazy"><figcaption>Ilustračný obrázok.</figcaption></figure>

<h2>Natívna fistula</h2>

<p>Do hlavných analýz vstúpilo 23 súborov údajov z klinických skúšaní. Pätnásť sa týkalo fistúl a osem štepov. Pri fistulách vychádzal pre tiklopidín pomer šancí na zlyhanie 0,37 (95 % interval spoľahlivosti 0,18 až 0,76) a pre klopidogrel 0,49 (0,24 až 0,97). Išlo najmä o skoré zlyhanie. Istota oboch odhadov bola nízka a pri rybom oleji sa jasný prínos nepreukázal. [1]</p>

<p>Rozdiel medzi priechodnosťou a funkčným dozretím fistuly ilustruje priame randomizované porovnanie klopidogrelu s placebom. Po šiestich týždňoch zaznamenali trombózu u 12,2 % účastníkov pri klopidogrele a u 19,5 % pri placebe. Podiel fistúl, ktoré sa napokon dali použiť na dialýzu podľa kritérií štúdie, sa však významne nezvýšil. [2]</p>

<h2>Syntetický štep</h2>

<p>Pri štepoch vyšiel pre trombózu pri apixabáne pomer šancí 0,12 (95 % interval spoľahlivosti 0,03 až 0,41). Aj tento výsledok mal nízku istotu. Po obmedzení analýzy na približne 12-mesačné sledovanie sa interval rozšíril na 0,007 až 1,94 a zahŕňal aj hodnotu zodpovedajúcu neprítomnosti rozdielu. Účinok kyseliny acetylsalicylovej zostáva veľmi neistý. [1]</p>

<p>Pri rozhodovaní o liečbe preto záleží na tom, ktorej príhode chceme predísť a aké riziko krvácania pacient podstupuje. Nepriame porovnania pri rôzne dlhom sledovaní neposkytujú spoľahlivé poradie liekov pre rutinnú profylaxiu. Najmä priaznivý odhad pre apixabán pri štepe si vyžaduje potvrdenie. [1]</p>

<h2>Zdroje</h2>

<ol>

<li><small><em>Yiwei Shang, Danna Zheng, Ran He, Qikai Luo, Shaoting Wang, Yourou Zhou, Weiye Lin, Qing He, Juan Jin, Qiang He. Pharmacological strategies for hemodialysis arteriovenous fistula and graft patency: an access-stratified systematic review and network meta-analysis. Eur J Clin Pharmacol. 2026; 82(12):297. <a href="https://doi.org/10.1007/s00228-026-04228-y" target="_blank" rel="noopener noreferrer">DOI 10.1007/s00228-026-04228-y</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43043490/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://link.springer.com/article/10.1007/s00228-026-04228-y" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>

<li><small><em>Laura M Dember, Gerald J Beck, Michael Allon, James A Delmez, Bradley S Dixon, Arthur Greenberg, Jonathan Himmelfarb, Miguel A Vazquez, Jennifer J Gassman, Tom Greene, Milena K Radeva, Gregory L Braden, T Alp Ikizler, Michael V Rocco, Ingemar J Davidson, James S Kaufman, Catherine M Meyers, John W Kusek, Harold I Feldman, Dialysis Access Consortium Study Group. Effect of clopidogrel on early failure of arteriovenous fistulas for hemodialysis: a randomized controlled trial. JAMA. 2008; 299(18):2164-71. <a href="https://doi.org/10.1001/jama.299.18.2164" target="_blank" rel="noopener noreferrer">DOI 10.1001/jama.299.18.2164</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/18477783/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://jamanetwork.com/journals/jama/fullarticle/181897" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>

</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_priechodnost-fistuly-a-stepu-sietova-metaanalyza_article',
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
