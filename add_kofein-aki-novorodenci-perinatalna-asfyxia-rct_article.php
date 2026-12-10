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
    'title' => 'Kofeín na prevenciu AKI u novorodencov po perinatálnej asfyxii: randomizované skúšanie',
    'slug' => 'kofein-aki-novorodenci-perinatalna-asfyxia-rct',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Jednorazová dávka kofeín citrátu po pôrode neznížila u 78 donosených novorodencov po asfyxii výskyt akútneho poškodenia obličiek: 28 % oproti 36 % pri placebe, rozdiel nebol významný.',
    'content' => <<<'HTML'
<p>V dvojito zaslepenom randomizovanom skúšaní so 78 novorodencami po perinatálnej asfyxii jednorazová intravenózna dávka kofeínu do dvoch hodín po pôrode neznížila výskyt akútneho poškodenia obličiek (AKI): 28,2 % oproti 35,9 % pri placebe. Neovplyvnila ani hypoxicko-ischemickú encefalopatiu. [1]</p>
<figure><img src="img/kofein-aki-novorodenci-perinatalna-asfyxia-rct.jpg" width="1600" height="1000" loading="lazy" alt="Prázdny inkubátor pre novorodenca na jednotke neonatologickej intenzívnej starostlivosti."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Kofeín citrát sa u predčasne narodených detí podáva pri apnoe. V retrospektívnej analýze kohorty AWAKEN so 675 predčasne narodenými deťmi pod 33. týždňom gestácie malo AKI v prvých siedmich dňoch 11,2 % detí s kofeínom a 31,6 % bez neho; upravený pomer šancí bol 0,20. [2] Antagonizmus adenozínových receptorov by mohol obmedziť vazokonstrikciu aferentnej arterioly po hypoxii, a preto sa ponúkla otázka, či kofeín chráni obličky aj u donosených detí po asfyxii.</p>
<h2>Metodika</h2>
<p>Skúšanie zaradilo novorodencov od 35. týždňa gestácie s perinatálnou asfyxiou podľa kritérií NICHD. Deti dostali do dvoch hodín po pôrode jednorazovo kofeín citrát 20 mg/kg intravenózne (n = 39) alebo fyziologický roztok (n = 39). Primárnym ukazovateľom bol výskyt AKI. Sekundárne ukazovatele zahŕňali tiaž AKI, sériové hodnoty kreatinínu, diurézu, cystatín C, hypoxicko-ischemickú encefalopatiu, prietoky v prednej mozgovej a obličkovej tepne, regionálnu tkanivovú oxygenáciu a neurologické vyšetrenie pri prepustení. Skúšanie bolo prospektívne registrované (CTRI/2024/08/073008). [1]</p>
<h2>Výsledky</h2>
<p>AKI sa vyskytlo u 11 z 39 detí s kofeínom a u 14 z 39 detí s placebom (p = 0,467). Tiaž AKI, kreatinín, diuréza a cystatín C sa nelíšili. Rovnaké boli aj výskyt a tiaž encefalopatie, prietoky, tkanivová oxygenácia, nemocničné komplikácie vrátane mortality a neurologické skóre. Kofeín spôsoboval tachykardiu a hypokaliémiu. [1]</p>
<h2>Interpretácia</h2>
<p>Skúšanie neukázalo prínos, ale bolo malé a absolútny rozdiel 7,7 percentuálneho bodu sa nedá vylúčiť ani potvrdiť. Kontrast s kohortou AWAKEN má viacero vysvetlení: iná populácia, opakované podávanie kofeínu u predčasne narodených detí a skreslenie indikáciou v observačných dátach. [1][2]</p>
<p>Pre neonatologickú prax z toho vyplýva, že jednorazový kofeín po asfyxii nemá oporu ako nefroprotekcia. Otvorené zostávajú dávka, opakované podávanie a účinok u novorodencov liečených terapeutickou hypotermiou, na ktorých autori odporúčajú zamerať ďalší výskum. [1]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Malý počet detí, nedostatočná sila na menšie rozdiely.</li>
<li>Jednorazová dávka, bez údajov o opakovanom podávaní.</li>
<li>Článok vychádza z abstraktu, plný text nebol dostupný.</li>
</ul>
<h2>Záver</h2>
<p>Jednorazová dávka kofeínu po pôrode neznížila u donosených novorodencov po asfyxii výskyt ani tiaž AKI. Ochranný účinok z observačných štúdií u predčasne narodených detí sa na túto populáciu nepreniesol. [1][2]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Pavanakumar Karigoudar, Mayank Priyadarshi, Kiran Meena, Poonam Singh, Suman Chaurasia, Sriparna Basu. Caffeine for prevention of acute kidney injury in neonates with perinatal asphyxia: a randomized placebo-controlled trial. Pediatr Nephrol. 2026. Online pred tlačou. <a href="https://pubmed.ncbi.nlm.nih.gov/43024079/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1007/s00467-026-07611-0" target="_blank" rel="noopener noreferrer">DOI 10.1007/s00467-026-07611-0</a> · <a href="https://link.springer.com/article/10.1007/s00467-026-07611-0" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Matthew W Harer, David J Askenazi, Louis J Boohaker, J Bryan Carmody, Russell L Griffin, Ronnie Guillet, David T Selewski, Jonathan R Swanson, Jennifer R Charlton, Neonatal Kidney Collaborative (NKC). Association Between Early Caffeine Citrate Administration and Risk of Acute Kidney Injury in Preterm Neonates: Results From the AWAKEN Study. JAMA Pediatr. 2018;172(6):e180322. <a href="https://pubmed.ncbi.nlm.nih.gov/29610830/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1001/jamapediatrics.2018.0322" target="_blank" rel="noopener noreferrer">DOI 10.1001/jamapediatrics.2018.0322</a> · <a href="https://jamanetwork.com/article.aspx?doi=10.1001/jamapediatrics.2018.0322" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'kofein-aki-novorodenci-perinatalna-asfyxia-rct',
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
