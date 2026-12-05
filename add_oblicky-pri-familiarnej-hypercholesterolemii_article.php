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
    'title' => 'Postihnutie obličiek pri familiárnej hypercholesterolémii',
    'slug' => 'oblicky-pri-familiarnej-hypercholesterolemii',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Pri familiárnej hypercholesterolémii môže mať pokles filtrácie viac vysvetlení. Zúženie obličkovej tepny je jedným z nich. Dôvod na cielené vyšetrenie dáva najmä priebeh hypertenzie, zmena funkcie alebo rozdielna veľkosť obličiek.',
    'content' => <<<'HTML'
<p>Pri familiárnej hypercholesterolémii môže mať pokles filtrácie viac vysvetlení. Zúženie obličkovej tepny je jedným z nich. Dôvod na cielené vyšetrenie dáva najmä priebeh hypertenzie, zmena funkcie alebo rozdielna veľkosť obličiek.</p>
<p>Spatola a spolupracovníci v prehľade rozlišujú postihnutie veľkých obličkových tepien od poškodenia menších ciev a následkov dlhodobej hypertenzie. Navrhujú spoločne hodnotiť odhadovanú glomerulovú filtráciu, albuminúriu a krvný tlak. Pri nevysvetlenom zhoršení funkcie, rezistentnej hypertenzii alebo opakovanom pľúcnom edéme môže byť vhodné zobraziť obličkové tepny. [1]</p>
<figure><img src="img/oblicky-pri-familiarnej-hypercholesterolemii.jpg" width="1600" height="1000" loading="lazy" alt="Výučbový model tepny s aterosklerotickým plátom."></figure>
<p>V americkej databázovej práci malo ochorenie obličiek zaznamenané 17,35 % pacientov s algoritmicky určenou familiárnou hypercholesterolémiou oproti 15,08 % ostatných pacientov s hyperlipidémiou. Išlo o základnú charakteristiku súboru. Diagnostické kódy neodlišovali spoľahlivo jednotlivé príčiny nefropatie a algoritmická klasifikácia nemala u každého pacienta genetické potvrdenie. [2]</p>
<p>Rozdiel medzi skupinami preto nevyjadruje účinok konkrétneho variantu na obličku. Pre jednotlivého pacienta je dôležitejšie rozlíšiť stabilnú chronickú chorobu od klinického obrazu, pri ktorom by cielené cievne vyšetrenie mohlo zmeniť ďalší postup. [1, 2]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Leonardo Spatola, Alexander C Razavi, Rosario Maccarrone, Giuseppe Cuttone, Nicola Sinatra, Roger S Blumenthal, Antonio Granata. Kidney Involvement in Familial Hypercholesterolemia: From Renovascular Disease to Chronic Kidney Disease. Journal of nephrology. 2026. <a href="https://pubmed.ncbi.nlm.nih.gov/43094261/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/joneph/aajag291" target="_blank" rel="noopener noreferrer">DOI 10.1093/joneph/aajag291</a> · <a href="https://academic.oup.com/joneph/advance-article/doi/10.1093/joneph/aajag291/9132409" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Prashant Patel, Yirui Hu, Amy Kolinovsky, Zhi Geng, Jeffrey Ruhl, Sarath Krishnamurthy, Caroline deRichemond, Ayesha Khan, H Lester Kirchner, Raghu Metpally, Laney K Jones, Amy C Sturm, David Carey, Susan Snyder, Marc S Williams, Vishal C Mehra. Hidden Burden of Electronic Health Record-Identified Familial Hypercholesterolemia: Clinical Outcomes and Cost of Medical Care. Journal of the American Heart Association. 2019 · 8 · e011822. <a href="https://pubmed.ncbi.nlm.nih.gov/31256702/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1161/JAHA.118.011822" target="_blank" rel="noopener noreferrer">DOI 10.1161/JAHA.118.011822</a> · <a href="https://www.ahajournals.org/doi/10.1161/JAHA.118.011822" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'oblicky-pri-familiarnej-hypercholesterolemii',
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
