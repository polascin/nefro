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
    'title' => 'Úbytok hmotnosti pri CKD so štandardnou a multidisciplinárnou starostlivosťou: FROM-J 10',
    'slug' => 'ubytok-hmotnosti-ckd-from-j-multidisciplinarna-starostlivost',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'V japonskom skúšaní FROM-J 10 bol výrazný úbytok hmotnosti počas štandardnej starostlivosti spojený s horšími výsledkami. Pri multidisciplinárnej starostlivosti táto asociácia nebola.',
    'content' => <<<'HTML'
<p>Sekundárna analýza klastrovo randomizovaného skúšania FROM-J 10 s 1610 japonskými pacientmi s chronickou chorobou obličiek (CKD) ukázala, že rovnaký úbytok hmotnosti môže znamenať niečo iné podľa toho, ako vznikol. Výrazný úbytok počas štandardnej starostlivosti bol spojený s horšími výsledkami. Pri multidisciplinárnej starostlivosti táto asociácia nebola. [1]</p>
<figure><img src="img/ubytok-hmotnosti-ckd-from-j-multidisciplinarna-starostlivost.jpg" width="1600" height="1000" loading="lazy" alt="Osobná váha na drevenej podlahe pri stene v kúpeľni."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Pacientom s CKD a obezitou sa odporúča redukcia hmotnosti úpravou životného štýlu. Nechcený úbytok hmotnosti však môže byť znakom malnutrície, sarkopénie alebo pridruženej choroby. Pôvodné skúšanie FROM-J zahŕňalo 2379 pacientov ošetrovaných 489 všeobecnými lekármi v 49 klastroch. Skupina B dostávala navyše edukáciu zameranú na zmenu životného štýlu a jej lekári podporu pri spolupráci s nefrológmi. Skupina B mala menej prerušených kontrol, viac odoslaní k nefrológovi a pri CKD štádia G3 pomalší pokles eGFR (1,9 oproti 2,4 ml/min/1,73 m² za rok). [2]</p>
<h2>Metodika</h2>
<p>Autori rozdelili 1610 účastníkov (priemerný vek 62,6 roka, 71,8 % mužov, priemerná eGFR 59,1 ml/min/1,73 m²) do kvintilov podľa zmeny hmotnosti za prvých šesť mesiacov. Hľadali faktory spojené so skorým úbytkom hmotnosti a jeho vzťah ku kompozitu kardiovaskulárnych udalostí, začatia náhrady funkcie obličiek alebo poklesu eGFR najmenej o 50 %. Analýzu robili zvlášť v skupine A (štandardná starostlivosť) a v skupine B (multidisciplinárna starostlivosť). [1]</p>
<h2>Výsledky</h2>
<p>So skorým úbytkom hmotnosti nezávisle súviseli nízka koncentrácia celkovej bielkoviny v sére a zaradenie do skupiny B. Pacienti v kvintile s najväčším úbytkom (priemerne o 5,0 %) mali v skupine A významne vyššie riziko kompozitného výsledku, v skupine B nie. Pre samotné obličkové výsledky sa významné asociácie nezistili. [1]</p>
<h2>Interpretácia</h2>
<p>Pri štandardnej starostlivosti je väčší úbytok hmotnosti skôr nechcený a môže signalizovať zhoršenie výživy či celkového stavu. Nízka sérová bielkovina ako jeho prediktor zapadá do tohto výkladu. Úbytok dosiahnutý cielenou intervenciou riziko nezvýšil, no nepriniesol ani merateľný prínos. [1]</p>
<p>Pre prax z toho vyplýva jednoduchá vec: pri kontrole pacienta s CKD treba úbytok hmotnosti vždy interpretovať. Ak nie je výsledkom zámernej zmeny stravy a pohybu, patrí k nemu zhodnotenie príjmu bielkovín a energie, svalovej sily a možných príčin, nie pochvala. [1][2]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Post hoc analýza, kvintily hmotnosti neboli randomizované.</li>
<li>Úmyselnosť úbytku hmotnosti sa nezisťovala priamo, odvodzuje sa od skupiny starostlivosti.</li>
<li>Japonská populácia s prevahou mužov a CKD skorších štádií.</li>
<li>Článok vychádza z abstraktu, plný text nebol dostupný.</li>
</ul>
<h2>Záver</h2>
<p>Nechcený úbytok hmotnosti počas štandardnej starostlivosti bol pri CKD spojený s horšími kardiovaskulárnymi a obličkovými výsledkami. Úbytok počas multidisciplinárnej starostlivosti s horšími výsledkami spojený nebol, ani ich nezlepšil. [1]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Mineaki Kitamura, Tomoya Nishino, Kenta Torigoe, Chie Saito, Akihiko Kato, Jun Wada, Shoichi Maruyama, Takashi Wada, Ichiei Narita, Kunihiro Yamagata. Weight loss with or without behavioral intervention and clinical outcomes in chronic kidney disease: insights from the FROM-J 10 study. J Nephrol. 2026;39(9):1903-1910. <a href="https://pubmed.ncbi.nlm.nih.gov/43137048/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/joneph/aajag024" target="_blank" rel="noopener noreferrer">DOI 10.1093/joneph/aajag024</a> · <a href="https://academic.oup.com/joneph/article/39/9/1903/9190650" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kunihiro Yamagata, Hirofumi Makino, Kunitoshi Iseki, Sadayoshi Ito, Kenjiro Kimura, Eiji Kusano, Takanori Shibata, Kimio Tomita, Ichiei Narita, Tomoya Nishino, Yoshihide Fujigaki, Tetsuya Mitarai, Tsuyoshi Watanabe, Takashi Wada, Teiji Nakamura, Seiichi Matsuo, Study Group for Frontier of Renal Outcome Modifications in Japan (FROM-J). Effect of Behavior Modification on Outcome in Early- to Moderate-Stage Chronic Kidney Disease: A Cluster-Randomized Trial. PLoS One. 2016;11(3):e0151422. <a href="https://pubmed.ncbi.nlm.nih.gov/26999730/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1371/journal.pone.0151422" target="_blank" rel="noopener noreferrer">DOI 10.1371/journal.pone.0151422</a> · <a href="https://dx.plos.org/10.1371/journal.pone.0151422" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'ubytok-hmotnosti-ckd-from-j-multidisciplinarna-starostlivost',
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
