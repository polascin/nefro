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
    'title' => 'Antagonisty endotelínových receptorov pri IgA nefropatii: metaanalýza',
    'slug' => 'antagonisty-endotelinovych-receptorov-iga-nefropatia-metaanalyza',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Metaanalýza piatich randomizovaných skúšaní s 1058 pacientmi s IgA nefropatiou ukázala väčší pokles proteinúrie a pomalší pokles glomerulovej filtrácie, pri častejšej anémii a edémoch.',
    'content' => <<<'HTML'
<p>Metaanalýza piatich randomizovaných skúšaní s 1058 pacientmi s IgA nefropatiou ukázala, že antagonisty endotelínových receptorov znižujú proteinúriu približne o tretinu viac než štandardná liečba a spomaľujú pokles glomerulovej filtrácie, pri častejšej anémii, periférnych edémoch a závratoch. Protiproteinurický účinok bol podobný u pacientov s inhibítorom SGLT2 aj bez neho, údaje o tejto kombinácii sú však zatiaľ krátkodobé. [1]</p>
<figure><img src="img/antagonisty-endotelinovych-receptorov-iga-nefropatia-metaanalyza.jpg" width="1600" height="1000" loading="lazy" alt="Kapilárne kľučky glomerulu s bunkami a receptormi v trojrozmernom zobrazení."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Endotelín ako cieľ pri IgA nefropatii</h2>
<p>Endotelín 1 pôsobí v obličke cez receptory typu A vazokonstrikciu, proliferáciu mezangiových buniek, poškodenie podocytov, zápal a fibrózu. Jeho blokáda preto dopĺňa blokádu systému renín-angiotenzín, ktorá zostáva základom podpornej liečby. Dva preparáty sa dostali do veľkých skúšaní. Sparsentan je duálny antagonista endotelínových a angiotenzínových receptorov a v skúšaní PROTECT ho porovnávali s maximálnou dávkou irbesartanu. Po dvoch rokoch bol chronický sklon eGFR so sparsentanom miernejší o 1,1 ml/min/1,73 m² za rok (95 % CI od 0,1 do 2,1). [2] Atrasentan je selektívny antagonista receptora A a v skúšaní ALIGN pridaný k blokáde systému renín-angiotenzín znížil pomer bielkoviny a kreatinínu v moči po 36 týždňoch o 36,1 percentuálneho bodu viac než placebo. [3]</p>
<p>Odporúčanie KDIGO pre IgA nefropatiu z roku 2025 uvádza sparsentan ako možnosť pre pacientov s rizikom progresie, ako pripomínajú aj autori metaanalýzy. [1, 4]</p>
<h2>Metodika</h2>
<p>An a spolupracovníci prehľadali PubMed, Embase, Web of Science, Cochrane Library a ClinicalTrials.gov po jún 2026. Zahrnuli päť randomizovaných skúšaní so sparsentanom, atrasentanom, ambrisentanom a preparátom SC0062. Štyri boli dvojito zaslepené, jedno bolo otvorené skrížené skúšanie. Riziko skreslenia hodnotili nástrojom Cochrane RoB 2 a všetky skúšania hodnotili ako práce s nízkym rizikom skreslenia. Pri heterogenite nad 50 % použili model náhodných efektov, inak model fixných efektov. [1]</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Účinok antagonistov endotelínových receptorov pri IgA nefropatii" tabindex="0">
<table>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">Rozdiel oproti štandardnej liečbe (95 % CI)</th></tr></thead>
<tbody>
<tr><th scope="row">Pomer bielkoviny a kreatinínu v moči</th><td>-32,18 % (od -37,53 do -26,83)</td></tr>
<tr><th scope="row">Pomer albumínu a kreatinínu v moči</th><td>-27,40 % (od -38,63 do -16,17)</td></tr>
<tr><th scope="row">Vylučovanie bielkovín močom</th><td>-29,51 % (od -37,77 do -21,25)</td></tr>
<tr><th scope="row">eGFR</th><td>+1,75 ml/min/1,73 m² (od 0,97 do 2,53)</td></tr>
<tr><th scope="row">Celkový ročný sklon eGFR</th><td>+1,40 ml/min/1,73 m² za rok (od 1,34 do 1,46)</td></tr>
<tr><th scope="row">Chronický ročný sklon eGFR</th><td>+1,70 ml/min/1,73 m² za rok (od 1,62 do 1,77)</td></tr>
</tbody>
</table>
</div>
<p>Sklon eGFR uvádzali iba dve štúdie. Mimoriadne úzke intervaly spoľahlivosti pri sklone vyplývajú z modelu fixných efektov a malého počtu prác a nemožno ich čítať ako presné poznanie veľkosti účinku. [1]</p>
<h2>Bezpečnosť</h2>
<p>Celkový výskyt nežiaducich udalostí sa nezvýšil. Antagonisty endotelínových receptorov však zvyšovali výskyt anémie (OR 1,82; 95 % CI od 1,03 do 3,21) a periférnych edémov (OR 1,56; 95 % CI od 1,08 do 2,26) a častejšie boli aj závraty. Akútne poškodenie obličiek, retencia tekutín, hyperkaliémia a hypotenzia sa medzi skupinami významne nelíšili. Hemoglobín a diastolický tlak klesali (diastolický tlak v priemere o 2,52 mm Hg), pri oboch ukazovateľoch však bola heterogenita vysoká. [1]</p>
<h2>Kombinácia s inhibítormi SGLT2</h2>
<p>Pokles proteinúrie bol podobný u pacientov s inhibítorom SGLT2 aj bez neho. Pokles diastolického tlaku a hemoglobínu bol u užívateľov inhibítorov SGLT2 menší, výskyt nežiaducich udalostí súvisiacich s tekutinami, hmotnosť ani BNP sa však podľa podskupín významne nelíšili. Autori označujú tieto analýzy za exploračné. [1] Biologicky je kombinácia zaujímavá, pretože inhibítory SGLT2 majú natriuretický účinok a mohli by tlmiť retenciu tekutín vyvolanú antagonistami endotelínových receptorov. Randomizované skúšanie s dostatočnou dĺžkou sledovania, ktoré by to potvrdilo pri IgA nefropatii, zatiaľ chýba.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Len päť skúšaní, z toho dve vo viacerých publikáciách (priebežná a konečná analýza).</li>
<li>Rôzne preparáty s rôznou selektivitou a rôzne komparátory: v PROTECT aktívna liečba irbesartanom, v ALIGN placebo pridané k blokáde systému renín-angiotenzín. Súhrn ich spája do jedného odhadu.</li>
<li>Proteinúria je náhradný ukazovateľ. Údaje o zlyhaní obličiek a dialýze sú zatiaľ obmedzené.</li>
<li>Analýzy podľa inhibítorov SGLT2 sú exploračné a pri hemoglobíne aj tlaku heterogénne.</li>
</ul>
<h2>Klinický význam</h2>
<p>Metaanalýza potvrdzuje, čo naznačovali jednotlivé skúšania: blokáda endotelínu pridaná k optimalizovanej podpornej liečbe ďalej znižuje proteinúriu pri IgA nefropatii a pravdepodobne spomaľuje pokles funkcie obličiek. Pri nasadení treba sledovať hemoglobín, objemový stav, edémy a krvný tlak. Antagonisty endotelínových receptorov sú teratogénne, preto u žien vo fertilnom veku vyžadujú spoľahlivú antikoncepciu. Dostupnosť a úhrada konkrétnych preparátov na Slovensku sa líšia a treba ich overiť pri rozhodovaní o liečbe.</p>
<h2>Záver</h2>
<p>Antagonisty endotelínových receptorov pri IgA nefropatii v randomizovaných skúšaniach znížili proteinúriu o približne 30 % a spomalili pokles eGFR, pri vyššom výskyte anémie a edémov. Spojenie s inhibítormi SGLT2 je sľubné, no zatiaľ podložené len exploračnými a krátkodobými údajmi.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Xinqi An, Kaixin Lei, Jiameng Li, Jiwen Geng, Ruoxi Liao, Yupei Li, Baihai Su. Efficacy and safety of endothelin receptor antagonists in IgA nephropathy: a systematic review and meta-analysis of randomized controlled trials. Clin Kidney J. 2026;19(12):sfag407. <a href="https://pubmed.ncbi.nlm.nih.gov/43121877/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/ckj/sfag407" target="_blank" rel="noopener noreferrer">DOI 10.1093/ckj/sfag407</a> · <a href="https://academic.oup.com/ckj/article/doi/10.1093/ckj/sfag407/9116684" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Brad H Rovin, Jonathan Barratt, Hiddo J L Heerspink, Charles E Alpers, Stewart Bieler, Dong-Wan Chae, Ulysses A Diva, Jürgen Floege, Loreto Gesualdo, Jula K Inrig, Donald E Kohan, Radko Komers, Laura Ann Kooienga, Richard Lafayette, Bart Maes, Robert Małecki, Alex Mercer, Irene L Noronha, Se Won Oh, Chen Au Peh, Manuel Praga, Priscila Preciado, Jai Radhakrishnan, Michelle N Rheault, William E Rote, Sydney C W Tang, Vladimir Tesar, Howard Trachtman, Hernán Trimarchi, James A Tumlin, Muh Geot Wong, Vlado Perkovic, DUPRO steering committee and PROTECT Investigators. Efficacy and safety of sparsentan versus irbesartan in patients with IgA nephropathy (PROTECT): 2-year results from a randomised, active-controlled, phase 3 trial. Lancet. 2023;402(10417):2077-2090. <a href="https://pubmed.ncbi.nlm.nih.gov/37931634/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/S0140-6736(23)02302-4" target="_blank" rel="noopener noreferrer">DOI 10.1016/S0140-6736(23)02302-4</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0140673623023024" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Hiddo J L Heerspink, Meg Jardine, Donald E Kohan, Richard A Lafayette, Adeera Levin, Adrian Liew, Hong Zhang, Amit Lodha, Todd Gray, Yi Wang, Ronny Renfurm, Jonathan Barratt, ALIGN Study Investigators. Atrasentan in Patients with IgA Nephropathy. N Engl J Med. 2025;392(6):544-554. <a href="https://pubmed.ncbi.nlm.nih.gov/39460694/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa2409415" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2409415</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2409415" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) IgAN and IgAV Work Group, Brad H Rovin, Jonathan Barratt, H Terence Cook, Irene L Noronha, Heather N Reich, Yusuke Suzuki, Sydney C W Tang, Hernán Trimarch, Jürgen Floege. KDIGO 2025 Clinical Practice Guideline for the Management of Immunoglobulin A Nephropathy (IgAN) and Immunoglobulin A Vasculitis (IgAV). Kidney Int. 2025;108(4S):S1-S71. <a href="https://pubmed.ncbi.nlm.nih.gov/40975564/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2025.04.004" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2025.04.004</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253825002790" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'antagonisty-endotelinovych-receptorov-iga-nefropatia-metaanalyza',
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
