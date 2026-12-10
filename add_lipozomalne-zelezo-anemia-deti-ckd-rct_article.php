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
    'title' => 'Lipozomálne alebo konvenčné železo pri anémii detí s CKD: randomizované skúšanie',
    'slug' => 'lipozomalne-zelezo-anemia-deti-ckd-rct',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'U 68 detí s CKD bez hemodialýzy nezvýšilo lipozomálne železo hemoglobín viac ako konvenčné železo. Zvýšilo však sérové železo a saturáciu transferínu a malo menej nežiaducich účinkov.',
    'content' => <<<'HTML'
<p>V randomizovanom skúšaní so 68 deťmi s chronickou chorobou obličiek (CKD) štádia 3 až 5 bez hemodialýzy nebolo lipozomálne železo účinnejšie ako konvenčné perorálne železo v zvýšení hemoglobínu za 12 týždňov (1,2 oproti 0,6 g/dl, p = 0,28). Pri lipozomálnej forme sa významne zvýšilo sérové železo a saturácia transferínu a nežiaduce účinky boli menej časté (19,4 oproti 43,7 %). [1]</p>
<figure><img src="img/lipozomalne-zelezo-anemia-deti-ckd-rct.jpg" width="1600" height="1000" loading="lazy" alt="Odmerka s tmavým sirupom a lyžička na stole v detskej ambulancii."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Anémia je pri CKD v detstve častá a nemá len hematologické dôsledky. V kohorte CKiD malo 67 % z 510 detí s nonglomerulovou CKD klesajúcu trajektóriu hemoglobínu. Hemoglobín výrazne pod vekovým priemerom bol spojený s horším rastom, a to aj pri hodnotách nad hranicami anémie podľa KDIGO. [2]</p>
<p>Perorálne železo u detí obmedzuje slabá absorpcia pri vysokom hepcidíne, tráviace ťažkosti a nedostatočná adherencia. Lipozomálne železo je pyrofosfát železa uzavretý vo fosfolipidovej membráne a má mať lepšiu biologickú dostupnosť a znášanlivosť. [1] Súčasné odporúčania pre dospelých sme zhrnuli v článku o <a href="https://nefro.polascin.net/article.php?slug=zelezo-anemia-ckd-kdigo-2026-erbp">liečbe železom pri anémii v CKD podľa KDIGO 2026</a>.</p>
<h2>Metodika</h2>
<p>Jednocentrové otvorené randomizované skúšanie so zaslepeným hodnotením výsledkov prebiehalo od februára do septembra 2024 na detskej nefrológii inštitútu PGIMER v indickom Čandígarhu (registrácia CTRI/2024/02/062336). Zaradilo deti do 14 rokov s CKD štádia 3 až 5 a anémiou, ktoré neboli liečené hemodialýzou. Lipozomálne železo sa podávalo v dávke 1 až 1,5 mg/kg/deň (najviac 30 mg/deň), konvenčný askorbát železnatý v dávke 3 až 4 mg/kg/deň elementárneho železa. Primárnym výsledkom bola zmena hemoglobínu za 12 týždňov v analýze podľa zámeru liečby. [1]</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Lipozomálne oproti konvenčnému železu u detí s CKD" tabindex="0">
<table>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">Konvenčné železo</th><th scope="col">Lipozomálne železo</th></tr></thead>
<tbody>
<tr><th scope="row">Hemoglobín na začiatku</th><td>9,3 ± 1,2 g/dl</td><td>9,1 ± 1,4 g/dl</td></tr>
<tr><th scope="row">Vzostup hemoglobínu za 12 týždňov</th><td>0,6 g/dl</td><td>1,2 g/dl (p = 0,28)</td></tr>
<tr><th scope="row">Sérové železo (začiatok → 12. týždeň)</th><td>bez významnej zmeny</td><td>55,7 → 70,7 µg/dl (p = 0,03)</td></tr>
<tr><th scope="row">Saturácia transferínu (začiatok → 12. týždeň)</th><td>bez významnej zmeny</td><td>22,6 → 30,2 % (p = 0,05)</td></tr>
<tr><th scope="row">Nežiaduce udalosti</th><td>43,7 %</td><td>19,4 %</td></tr>
</tbody>
</table>
</div>
<p>Feritín, celková väzbová kapacita železa a hepcidín sa významne nezmenili v žiadnej skupine. [1]</p>
<h2>Interpretácia</h2>
<p>Primárny výsledok bol negatívny: lipozomálne železo nezvýšilo hemoglobín viac ako konvenčné železo. Skúšanie s 68 deťmi a 12 týždňami nemalo dostatočnú silu na zachytenie menšieho rozdielu, takže dvojnásobný vzostup hemoglobínu môže byť náhodný aj skutočný. Zlepšenie sérového železa a saturácie transferínu je porovnanie v rámci skupiny, nie medzi skupinami, a nemožno ho čítať ako preukázanú prevahu. [1]</p>
<p>Zaujímavé je, že lipozomálna forma mala porovnateľný účinok na hemoglobín pri približne tretinovej dávke elementárneho železa a s menej nežiaducimi účinkami. Pri dieťati, ktoré konvenčné železo neznáša alebo ho neužíva, je preto lipozomálna forma rozumnou alternatívou. Údaje však nepostačujú na jej uprednostnenie ako prvej voľby. Otvorený dizajn mohol ovplyvniť hlásenie nežiaducich účinkov. [1]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Jedno centrum, otvorený dizajn a krátke 12-týždňové sledovanie.</li>
<li>Malý súbor bez dostatočnej sily na zachytenie menšieho rozdielu hemoglobínu.</li>
<li>Rozdielne dávky elementárneho železa v skupinách.</li>
<li>Chýbajúce údaje boli nahradené poslednou dostupnou hodnotou.</li>
</ul>
<h2>Záver</h2>
<p>Lipozomálne železo nebolo u detí s CKD bez hemodialýzy lepšie ako konvenčné perorálne železo v zvýšení hemoglobínu, bolo však lepšie znášané. Pre rozhodnutie o jeho mieste v liečbe sú potrebné väčšie a dlhšie skúšania. [1][2]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Sunil Kushwah, Lesa Dawman, Nusrat Shafiq, Prateek Bhatia, Harbir Singh Kohli, Karalanglin Tiewsoh. Efficacy and Safety of Oral Liposomal Versus Conventional Iron in Anemic Children With CKD Stages 3-5, not Treated With Hemodialysis: A Randomized Controlled Trial. Kidney Med. 2026;8(12):101488. <a href="https://pubmed.ncbi.nlm.nih.gov/43106802/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.xkme.2026.101488" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.xkme.2026.101488</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2590059526002505" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Oleh Akchurin, Andrea R Molino, Michael F Schneider, Meredith A Atkinson, Bradley A Warady, Susan L Furth. Longitudinal Relationship Between Anemia and Statural Growth Impairment in Children and Adolescents With Nonglomerular CKD: Findings From the Chronic Kidney Disease in Children (CKiD) Study. Am J Kidney Dis. 2023;81(4):457-465.e1. <a href="https://pubmed.ncbi.nlm.nih.gov/36481700/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1053/j.ajkd.2022.09.019" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2022.09.019</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638622010484" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'lipozomalne-zelezo-anemia-deti-ckd-rct',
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
