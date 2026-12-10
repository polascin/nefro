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
    'title' => 'Blokáda BAFF a APRIL pri IgA nefropatii: sieťová metaanalýza',
    'slug' => 'blokada-baff-april-iga-nefropatia-sietova-metaanalyza',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Selektívna inhibícia APRIL aj duálna blokáda BAFF a APRIL znížili v ôsmich randomizovaných skúšaniach proteinúriu pri IgA nefropatii o 46 až 51 %. Rozdiel medzi mechanizmami sa nepotvrdil.',
    'content' => <<<'HTML'
<p>Sieťová metaanalýza ôsmich randomizovaných skúšaní pri IgA nefropatii zistila, že selektívna inhibícia faktora APRIL aj duálna blokáda BAFF a APRIL znižujú proteinúriu o 46 až 51 % oproti placebu. Medzi mechanizmami sa nezistil štatisticky významný rozdiel. Ide o nepriame porovnanie krátkodobých výsledkov. [1]</p>
<figure><img src="img/blokada-baff-april-iga-nefropatia-sietova-metaanalyza.jpg" width="1600" height="1000" loading="lazy" alt="Podložné sklíčko s farbeným histologickým rezom na tmavom laboratórnom stole."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Faktor aktivujúci B-bunky (BAFF) a ligand indukujúci proliferáciu (APRIL) podporujú tvorbu galaktózou deficitného IgA1 (Gd-IgA1), kľúčového patogénneho imunoglobulínu pri IgA nefropatii. Odporúčanie KDIGO 2025 zaviedlo cieľ proteinúrie pod 0,5 g/deň, ideálne pod 0,3 g/deň, a rozdelilo liečbu na znižovanie tvorby patogénneho IgA a na ochranu pred dôsledkami straty nefrónov. [4]</p>
<p>V skúšaní fázy 3 ORIGIN 3 znížil atacicept, duálny inhibítor BAFF a APRIL, po 36 týždňoch pomer bielkoviny a kreatinínu v moči o 45,7 % oproti 6,8 % pri placebe. [2] Sibeprenlimab, protilátka proti APRIL, v predbežnej analýze skúšania VISIONARY znížil proteinúriu po deviatich mesiacoch o 51,2 % viac ako placebo. [3] Prehľad výsledkov fázy 3 sme uverejnili v článku o <a href="https://nefro.polascin.net/article.php?slug=inhibicia-april-baff-iga-nefropatia-faza-3">inhibícii dráhy APRIL a BAFF pri IgA nefropatii</a>.</p>
<h2>Metodika</h2>
<p>Sieťová metaanalýza zahrnula osem randomizovaných skúšaní selektívnych inhibítorov APRIL, selektívnych inhibítorov BAFF a duálnych inhibítorov BAFF a APRIL oproti placebu. Účinnosť sa hodnotila u 1381 a bezpečnosť u 2237 účastníkov. Primárnym výsledkom bolo relatívne zníženie pomeru bielkoviny a kreatinínu v moči. [1]</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Blokáda BAFF a APRIL pri IgA nefropatii" tabindex="0">
<table>
<thead><tr><th scope="col">Mechanizmus</th><th scope="col">Relatívne zníženie proteinúrie oproti placebu (95 % IS)</th></tr></thead>
<tbody>
<tr><th scope="row">Duálna blokáda BAFF a APRIL</th><td>−46,41 % (−53,27 až −39,55)</td></tr>
<tr><th scope="row">Selektívna inhibícia APRIL</th><td>−50,90 % (−57,61 až −44,19)</td></tr>
<tr><th scope="row">Test rozdielu medzi podskupinami</th><td>p = 0,52</td></tr>
</tbody>
</table>
</div>
<p>Účinok bol konzistentný bez ohľadu na geografický pôvod kohorty a súbežnú liečbu inhibítormi SGLT2. Liečba výrazne znížila Gd-IgA1. Závažné infekcie boli rovnako časté ako pri placebe, úmrtie súvisiace s liečbou sa nevyskytlo a hlavnou nevýhodou boli mierne reakcie v mieste podania. [1]</p>
<h2>Interpretácia</h2>
<p>Autori predpokladali, že duálna blokáda bude účinnejšia ako selektívna. Výsledok túto hypotézu nepotvrdil, no ani ju spoľahlivo nevyvrátil. Nepriame porovnanie cez placebo je citlivé na rozdiely medzi skúšaniami vo vstupnej proteinúrii, eGFR, etnickom zložení a dĺžke liečby. Na výber medzi atacicepom, sibeprenlimabom a ďalšími látkami sú potrebné priame porovnania. [1]</p>
<p>Pokles proteinúrie je pri IgA nefropatii uznaným náhradným ukazovateľom, no rozhodujúce budú dlhodobé údaje o eGFR. Bezpečnostné údaje pochádzajú z krátkych období. Dlhodobá inhibícia B-buniek môže znížiť hladiny imunoglobulínov a odpoveď na očkovanie, čo je pri pacientoch s CKD dôležité. [1][4]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Nepriame porovnania; žiadne priame skúšanie mechanizmov.</li>
<li>Krátke sledovanie, chýbajú údaje o eGFR a zlyhaní obličiek.</li>
<li>Časť zahrnutých skúšaní fázy 2 s malými súbormi.</li>
<li>Článok vychádza z abstraktu, plný text nebol dostupný.</li>
</ul>
<h2>Záver</h2>
<p>Inhibícia dráhy BAFF a APRIL znižuje proteinúriu pri IgA nefropatii približne o polovicu a krátkodobo je dobre tolerovaná. Selektívna inhibícia APRIL a duálna blokáda sa v nepriamom porovnaní nelíšia. O mieste týchto látok v liečbe rozhodnú dlhodobé obličkové výsledky. [1][2][3][4]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Rohit Vondivillu Srinivasan, Adhish Vondivillu Srinivasan, Michelle Singh, Arjun Anilkumar, Vladimír Tesař. Efficacy and Safety of Targeted BAFF/APRIL Blockade in IgA Nephropathy: A Network Meta-Analysis of Randomized Controlled Trials. J Nephrol. 2026. Online pred tlačou. <a href="https://pubmed.ncbi.nlm.nih.gov/43153406/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/joneph/aajag302" target="_blank" rel="noopener noreferrer">DOI 10.1093/joneph/aajag302</a> · <a href="https://academic.oup.com/joneph/advance-article/doi/10.1093/joneph/aajag302/9202195" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Richard Lafayette, Sean J Barbour, Robert M Brenner, Kirk N Campbell, Tom Doan, Necmi Eren, Jürgen Floege, Vivekanand Jha, Beom Seok Kim, Adrian Liew, Bart Maes, Atanu Pal, Roberto Pecoits-Filho, Richard K S Phoon, Dana V Rizk, Hitoshi Suzuki, Vladimir Tesař, Hernán Trimarchi, Xuelian Wei, Hong Zhang, Jonathan Barratt, ORIGIN Phase 3 Trial Investigators. A Phase 3 Trial of Atacicept in Patients with IgA Nephropathy. N Engl J Med. 2026;394(7):647-657. <a href="https://pubmed.ncbi.nlm.nih.gov/41196369/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa2510198" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2510198</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2510198" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Vlado Perkovic, Hernán Trimarchi, Vladimir Tesar, Richard Lafayette, Muh Geot Wong, Jonathan Barratt, Yusuke Suzuki, Adrian Liew, Hong Zhang, Kevin Carroll, Vivekanand Jha, Alejandra Quevedo, Seung Hyeok Han, Manuel Praga, Bobby Chacko, Manisha Sahay, Chee Kay Cheung, Laura Kooienga, Michael Walsh, Jing Xia, Cecile Fajardo, Lokesh Shah, Jeffrey Hafkin, Dana V Rizk, VISIONARY Trial Investigators Group. Sibeprenlimab in IgA Nephropathy - Interim Analysis of a Phase 3 Trial. N Engl J Med. 2026;394(7):635-646. <a href="https://pubmed.ncbi.nlm.nih.gov/41211929/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa2512133" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2512133</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2512133" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Jürgen Floege, Jonathan Barratt, H Terence Cook, Irene L Noronha, Heather N Reich, Yusuke Suzuki, Sydney C W Tang, Hernán Trimarchi, Ethan M Balk, Craig E Gordon, Gaelen P Adam, Marcello A Tonelli, Amy Earley, Brad H Rovin. Executive summary of the KDIGO 2025 Clinical Practice Guideline for the Management of Immunoglobulin A Nephropathy (IgAN) and Immunoglobulin A Vasculitis (IgAV). Kidney Int. 2025;108(4):548-554. <a href="https://pubmed.ncbi.nlm.nih.gov/40975525/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2025.04.003" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2025.04.003</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253825002789" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'blokada-baff-april-iga-nefropatia-sietova-metaanalyza',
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
