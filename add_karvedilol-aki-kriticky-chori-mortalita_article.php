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
    'title' => 'Karvedilol a mortalita pri akútnom poškodení obličiek u kriticky chorých',
    'slug' => 'karvedilol-aki-kriticky-chori-mortalita',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'U 26 230 kriticky chorých s AKI bol karvedilol spojený s takmer o polovicu nižšou 30-dňovou mortalitou. Veľkosť asociácie a dizajn štúdie však poukazujú skôr na výber stabilnejších pacientov.',
    'content' => <<<'HTML'
<p>Retrospektívna analýza databázy MIMIC-IV s 26 230 kriticky chorými s akútnym poškodením obličiek (AKI) zistila, že užívanie karvedilolu bolo spojené s takmer o polovicu nižšou 30-dňovou mortalitou. Asociácia sa potvrdila aj v databáze eICU s 36 793 pacientmi. Ide o observačné údaje s vysokým rizikom skreslenia. [1]</p>
<figure><img src="img/karvedilol-aki-kriticky-chori-mortalita.jpg" width="1600" height="1000" loading="lazy" alt="Monitor vitálnych funkcií nad prázdnym lôžkom na jednotke intenzívnej starostlivosti."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Pri AKI na jednotke intenzívnej starostlivosti nie je k dispozícii liečba, ktorá by preukázateľne zlepšila prežívanie, okrem podpornej starostlivosti a náhrady funkcie obličiek. Karvedilol, neselektívny betablokátor s alfa-blokujúcim a antioxidačným účinkom, pôsobil v predklinických modeloch nefroprotektívne. Autori skúmali, či sa takýto signál objaví v klinických dátach. [1]</p>
<h2>Metodika</h2>
<p>Do analýzy vstúpili dospelí s AKI z databázy MIMIC-IV. Primárnym ukazovateľom bola mortalita z akejkoľvek príčiny do 30 dní. Sekundárne ukazovatele zahŕňali mortalitu na jednotke intenzívnej starostlivosti a v nemocnici, potrebu náhrady funkcie obličiek, obnovu funkcie obličiek, dĺžku hospitalizácie, hyperkaliémiu, potrebu vazopresorov a mortalitu do 360 dní. Autori použili Coxove modely, párovanie a váhovanie podľa skóre náchylnosti; externé overenie prebehlo v databáze eICU. [1]</p>
<h2>Výsledky</h2>
<p>Užívanie karvedilolu bolo spojené s nižšou 30-dňovou mortalitou (upravený HR 0,53; 95 % IS 0,44 až 0,65), mortalitou na jednotke intenzívnej starostlivosti (HR 0,37) aj v nemocnici (HR 0,42). Asociácia pretrvávala do 360 dní (HR 0,71). V eICU boli pomery rizík pre mortalitu na jednotke intenzívnej starostlivosti a v nemocnici 0,52 a 0,64. Pacienti s karvedilolom mali častejšie obnovu funkcie obličiek (OR 1,29), o niečo kratší pobyt na jednotke intenzívnej starostlivosti (medián 4,1 oproti 4,2 dňa) a nemali viac hyperkaliémie. [1]</p>
<h2>Interpretácia</h2>
<p>Takto veľký účinok lieku, ktorý nie je určený na liečbu AKI, je skôr znakom skreslenia ako biologického účinku. Karvedilol dostávajú alebo v ňom pokračujú pacienti hemodynamicky stabilní, bez potreby vazopresorov a s menej závažným ochorením. Pacient v septickom šoku betablokátor nedostane. Tento typ skreslenia indikáciou a „zdravého používateľa“ štatistické úpravy nedokážu úplne odstrániť a externé overenie v podobnej databáze s rovnakým typom údajov ho neodstráni tiež. [1]</p>
<p>Pre prax je praktickým odkazom skôr to, že pokračovanie v karvedilole u stabilného pacienta s AKI nebolo spojené so škodou ani s hyperkaliémiou. Nasadzovanie karvedilolu na ochranu obličiek tieto údaje neopodstatňujú; to by vyžadovalo randomizované skúšanie. [1]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Retrospektívne údaje z dvoch amerických databáz intenzívnej starostlivosti.</li>
<li>Vysoké riziko skreslenia indikáciou a časového skreslenia pri definícii expozície.</li>
<li>Článok vychádza z abstraktu, plný text nebol dostupný.</li>
</ul>
<h2>Záver</h2>
<p>Karvedilol bol pri AKI u kriticky chorých spojený s nižšou mortalitou, no veľkosť asociácie a dizajn štúdie poukazujú na výber stabilnejších pacientov. Výsledok môže byť podnetom na skúšanie, nie dôvodom na zmenu liečby. [1]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Yao Meng, Jia-Wei Zhang, Yu-Jia Zhang, Zhi-Liang Jiang, Yue-Ming Liu, Jian-Guang Gong, Xiao-Gang Shen, Bo Lin, Bin Zhu. Associations between Carvedilol Use and Outcomes in Critically Ill Patients with Acute Kidney Injury: A Multicenter Retrospective Cohort Study. Am J Nephrol. 2026;57(6):759-771. <a href="https://pubmed.ncbi.nlm.nih.gov/43147955/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1159/000550239" target="_blank" rel="noopener noreferrer">DOI 10.1159/000550239</a> · <a href="https://academic.oup.com/ajn/article/57/6/759/9201177" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'karvedilol-aki-kriticky-chori-mortalita',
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
