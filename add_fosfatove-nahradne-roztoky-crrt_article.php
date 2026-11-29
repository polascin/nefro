<?php

if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

$articles = [];

$articles[] = [
    'title'        => 'Fosfát v náhradnom roztoku pri kontinuálnej náhrade funkcie obličiek',
    'slug'         => 'fosfatove-nahradne-roztoky-crrt',
    'author'       => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top'       => 0,
    'excerpt'      => 'Pri kontinuálnej náhrade funkcie obličiek znížil roztok s fosfátom výskyt hypofosfatémie počas prvých 48 hodín. V rovnakej skupine sa častejšie vyskytla hypoglykémia.',
    'content'      => <<<'HTML'
<p>V multicentrickej randomizovanej štúdii sa pri náhradnom roztoku s fosfátom vyskytla hypofosfatémia počas prvých 48 hodín liečby menej často. V tej istej skupine autori zaznamenali viac hypoglykémií. [1]</p>
<figure>
<img src="img/fosfatove-nahradne-roztoky-crrt.png" loading="lazy" alt="Dva prúdy tekutiny, z ktorých jeden nesie zlaté častice symbolizujúce fosfát v náhradnom roztoku." width="1600" height="1000">
<figcaption>Abstraktná ilustrácia náhradného roztoku s fosfátom a bez fosfátu.</figcaption>
</figure>

<h2>Čo porovnávala štúdia</h2>
<p>Lu Jin a spoluautori zaradili 90 kriticky chorých pacientov, ktorí potrebovali kontinuálnu náhradu funkcie obličiek (CRRT, z anglického <em>continuous renal replacement therapy</em>). Náhodne ich rozdelili do dvoch skupín po 45. Jedna skupina dostávala náhradný roztok s fosfátom, druhá roztok bez fosfátu. Primárnym ukazovateľom bol výskyt hypofosfatémie počas prvých 48 hodín CRRT. Vopred určené sekundárne ukazovatele zahŕňali potrebu doplnenia fosfátu, výskyt hyperfosfatémie, bezpečnosť z hľadiska glykémie a potrebu inzulínu. [1]</p>
<h2>Menej hypofosfatémie, viac hypoglykémie</h2>
<p>Hypofosfatémia sa vyskytla u 15,6 % pacientov pri roztoku s fosfátom a u 68,9 % pri roztoku bez fosfátu. Rozdiel vypočítaný z publikovaných podielov predstavuje 53,3 percentuálneho bodu. Upravený pomer šancí bol 0,05 (95 % interval spoľahlivosti od 0,01 do 0,18). Pri roztoku s fosfátom bola menšia aj potreba dopĺňať fosfát. Veľkosť rozdielu autori v abstrakte neuvádzajú. [1]</p>
<p>Hypoglykémiu zaznamenali u 8,9 % pacientov pri roztoku s fosfátom a u žiadneho pacienta pri roztoku bez fosfátu (p = 0,042). Autori upozornili aj na hyperfosfatémiu, najmä u pacientov so zvýšenou fosfatémiou už pred liečbou. Jej výskyt podľa skupín v abstrakte nevyčíslili. Pri exploratórnom hodnotení sérového kreatinínu a skóre SOFA (<em>Sequential Organ Failure Assessment</em>) autori nezistili štatisticky významné rozdiely medzi skupinami. [1]</p>
<h2>Čo z výsledku vyplýva pre prax</h2>
<p>Zistený prínos sa týka fosfatémie počas prvých 48 hodín. Odhad rizika hypoglykémie má pri takomto počte pacientov obmedzenú presnosť. Či k rozdielu prispel samotný fosfát, ďalšie zložky roztokov alebo okolnosti liečby, zostáva otvorené. Autori zdôrazňujú sledovanie fosfatémie aj glykémie. Prípadný vplyv na klinický priebeh a zotavenie obličiek si vyžaduje dlhšie sledovanie. [1]</p>
<p>Posúdenie vychádza z úplného abstraktu. Z neho sa nedá overiť presné zloženie roztokov, hranica hypofosfatémie, harmonogram odberov ani to, ktoré premenné autori zohľadnili pri výpočte upraveného pomeru šancí. Tieto údaje sú dôležité pri prenose výsledku na iné roztoky a protokoly. [1]</p>
<h2>Zdroj</h2>
<p><small><em>[1] Lu Jin, Zhifeng Zhou, Qing Xu, Fang Wang, Kun Chen, Xiaobo Huang, Mengchang Yang, Faming He, Zhiyong Peng, Zhanguo Liu, Deliang Wen, Youli Tang, Ping Feng, Ling Zhang. Phosphate-containing versus phosphate-free replacement solution in critically ill patients requiring continuous renal replacement therapy: a randomized controlled trial. Renal Failure. 2026, 48(1), článok 2741989. Publikované online 25. novembra 2026. <a href="https://doi.org/10.1080/0886022x.2026.2741989" target="_blank" rel="noopener noreferrer">DOI 10.1080/0886022x.2026.2741989</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43094053/" target="_blank" rel="noopener noreferrer">PubMed 43094053</a> · <a href="https://www.tandfonline.com/doi/full/10.1080/0886022X.2026.2741989" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://eutils.ncbi.nlm.nih.gov/entrez/eutils/efetch.fcgi?db=pubmed&amp;id=43094053&amp;retmode=xml" target="_blank" rel="noopener noreferrer">Úplný abstrakt cez rozhranie NCBI</a>.</em></small></p>
HTML,
];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_fosfatove-nahradne-roztoky-crrt_article',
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
