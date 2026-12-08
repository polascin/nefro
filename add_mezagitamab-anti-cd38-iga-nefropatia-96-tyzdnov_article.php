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
    'title' => 'Mezagitamab pri IgA nefropatii: výsledky otvorenej štúdie po 96 týždňoch',
    'slug' => 'mezagitamab-anti-cd38-iga-nefropatia-96-tyzdnov',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'V otvorenej štúdii fázy 1b so 17 pacientmi s IgA nefropatiou bol mezagitamab dobre znášaný a proteinúria bola po 96 týždňoch nižšia o 53,4 %. Štúdia nemala kontrolnú skupinu.',
    'content' => <<<'HTML'
<p>Otvorená jednoramenná štúdia fázy 1b so 17 pacientmi s IgA nefropatiou (IgAN) hodnotila mezagitamab, monoklonálnu protilátku proti CD38, podávaný podkožne 24 týždňov k stabilnej podpornej liečbe. Po 96 týždňoch, teda približne rok a pol po poslednej dávke, bola proteinúria nižšia v priemere o 53,4 % a funkcia obličiek stabilná. Bez kontrolnej skupiny ide o predbežný signál. [1]</p>
<figure><img src="img/mezagitamab-anti-cd38-iga-nefropatia-96-tyzdnov.jpg" width="1600" height="1000" loading="lazy" alt="Injekčná striekačka a liekovka s čírym roztokom na sterilnom podnose."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Odporúčanie KDIGO 2025 pre IgAN sprísnilo cieľ liečby na proteinúriu pod 0,5 g denne, ideálne pod 0,3 g denne, pri stabilnej odhadovanej glomerulovej filtrácii (eGFR). Novým konceptom je súbežne liečiť tvorbu patogénneho IgA a imunokomplexov a zároveň následky straty nefrónov. Na prvý cieľ sú zatiaľ k dispozícii len budezonid s cieleným uvoľňovaním, znížené dávky systémových kortikoidov a u čínskych pacientov mykofenolát mofetil. [2]</p>
<p>Patogenéza IgAN začína tvorbou IgA1 s nedostatočnou galaktozyláciou (Gd-IgA1) v plazmatických bunkách. CD38 je na plazmatických bunkách silno exprimovaný, preto sa protilátky proti CD38 skúšajú ako spôsob, ako tvorbu Gd-IgA1 obmedziť. V randomizovanom placebom kontrolovanom skúšaní fázy 2a IGNAZ s 54 pacientmi znížila iná protilátka proti CD38, felzartamab, pomer bielkovín a kreatinínu v moči po deviatich mesiacoch o 29,5 % pri deviatich dávkach oproti 5,7 % pri placebe a pokles pretrvával aj 18 mesiacov po ukončení liečby. [3]</p>
<h2>Metodika</h2>
<p>Multicentrická otvorená jednoramenná štúdia fázy 1b zaradila dospelých s biopticky overenou IgAN v posledných desiatich rokoch, s proteinúriou a eGFR aspoň 45 ml/min/1,73 m², ktorí užívali stabilnú dávku inhibítora renín-angiotenzínového systému. Mezagitamab sa podával podkožne v dávke 600 mg raz týždenne osem týždňov a potom každé dva týždne ďalších 16 týždňov, spolu 16 dávok. Pred prvou dávkou pacienti dostávali premedikáciu kortikoidom, antipyretikom, antihistaminikami a montelukastom. Primárnym ukazovateľom bol podiel pacientov s nežiaducimi udalosťami do 96. týždňa. Pacienti s odpoveďou proteinúrie mohli pokračovať v predĺženom sledovaní bez liečby. [1]</p>
<h2>Výsledky</h2>
<p>Zo 38 vyšetrených pacientov dostalo liečbu 17. Ich priemerný vek bol 40,8 roka, 70,6 % boli Ázijci, priemerný pomer bielkovín a kreatinínu v moči 1,5 g/g a priemerná eGFR 74 ml/min/1,73 m². Inhibítor RAS užívalo 94,1 % pacientov a inhibítor SGLT2 35,3 %. Do predĺženého sledovania nevstúpili traja pacienti, dvaja pre nedostatočný pokles proteinúrie a jeden z bezpečnostných dôvodov. [1]</p>
<div class="table-responsive" role="region" aria-label="Mezagitamab pri IgA nefropatii po 96 týždňoch" tabindex="0">
<table>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">Výsledok</th></tr></thead>
<tbody>
<tr><th scope="row">Akákoľvek nežiaduca udalosť</th><td>16 zo 17 (94,1 %)</td></tr>
<tr><th scope="row">Nežiaduca udalosť súvisiaca s liekom</th><td>11 zo 17 (64,7 %)</td></tr>
<tr><th scope="row">Nežiaduca udalosť stupňa 3 a vyššieho</th><td>3 zo 17, z toho 1 súvisiaca s liekom (pokles leukocytov)</td></tr>
<tr><th scope="row">Závažné nežiaduce udalosti, ukončenie pre nežiaducu udalosť</th><td>0</td></tr>
<tr><th scope="row">Zmena pomeru bielkovín a kreatinínu v moči v 96. týždni (n = 13)</th><td>−53,4 % (95 % CI od −72,6 do −20,7)</td></tr>
<tr><th scope="row">Zmena eGFR v 96. týždni (n = 13)</th><td>+3,2 ml/min/1,73 m² (95 % CI od −1,1 do +7,5)</td></tr>
<tr><th scope="row">Vymiznutie hematúrie u pacientov s hematúriou na začiatku</th><td>60 %</td></tr>
</tbody>
</table>
</div>
<p>Najčastejšou nežiaducou udalosťou bola infekcia horných dýchacích ciest (8 zo 17 pacientov). Závažné ani oportúnne infekcie sa nevyskytli a hladina IgG neklesla u nikoho pod 350 mg/dl. Reakcie po podaní boli väčšinou mierne a súviseli s prvou dávkou. Sérové IgA, IgG, IgM a Gd-IgA1 rýchlo klesli. Gd-IgA1 zostal znížený, ostatné imunoglobulíny sa do 96. týždňa čiastočne alebo úplne obnovili. [1]</p>
<h2>Interpretácia</h2>
<p>Výsledok zapadá do rastúceho súboru údajov o protilátkach proti CD38 pri IgAN. Podobne ako pri felzartamabe sa ukazuje rýchly a pretrvávajúci pokles proteinúrie, ktorý trvá dlho po poslednej dávke. [1, 3] Ak sa potvrdí, liečba v obmedzenom trvaní s dlhým obdobím bez liečby by bola pre pacientov praktickou výhodou.</p>
<p>Čísla však treba čítať v kontexte dizajnu. Bez kontrolnej skupiny nemožno oddeliť účinok lieku od účinku podpornej liečby, spontánneho priebehu a regresie k priemeru. Výsledok proteinúrie v 96. týždni sa týka iba 13 pacientov, ktorí pokračovali, teda vybraných pacientov s odpoveďou. Štúdiu financovala spoločnosť Takeda a piati autori sú jej zamestnancami. [1]</p>
<p>Pre prax je dnes rozhodujúce odporúčanie KDIGO 2025, ktoré protilátky proti CD38 medzi štandardnú liečbu nezaraďuje. [2] Mezagitamab je zatiaľ len v klinickom skúšaní.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Otvorený jednoramenný dizajn bez kontrolnej skupiny.</li>
<li>Veľmi malý počet pacientov a výber pacientov s odpoveďou do predĺženého sledovania.</li>
<li>Prevaha ázijských pacientov.</li>
<li>Primárnym ukazovateľom bola bezpečnosť, nie účinnosť.</li>
<li>Financovanie a spoluautorstvo výrobcu.</li>
</ul>
<h2>Záver</h2>
<p>Mezagitamab bol v malej štúdii fázy 1b pri IgAN dobre znášaný a proteinúria zostávala nižšia aj rok a pol po ukončení liečby. Ide o sľubný, no nekontrolovaný signál, ktorý musí potvrdiť randomizované skúšanie.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Jonathan Barratt, Dong Ki Kim, Inwhee Park, Jessica Ryan, Yosuke Saka, Mamiko Shimamoto, Yusuke Suzuki, Iwona Dobler, M K Farmer, Cheryl Li, Van Anh Nguyen, Parth Patwari. Clinical Trial of Open-Label Mezagitamab in IgAN: Final 96-Week Results. Kidney Int Rep. 2027;12(1):107128. <a href="https://pubmed.ncbi.nlm.nih.gov/43032296/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.ekir.2026.107128" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2026.107128</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2468024926033607" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Jürgen Floege, Jonathan Barratt, H Terence Cook, Irene L Noronha, Heather N Reich, Yusuke Suzuki, Sydney C W Tang, Hernán Trimarchi, Ethan M Balk, Craig E Gordon, Gaelen P Adam, Marcello A Tonelli, Amy Earley, Brad H Rovin. Executive summary of the KDIGO 2025 Clinical Practice Guideline for the Management of Immunoglobulin A Nephropathy (IgAN) and Immunoglobulin A Vasculitis (IgAV). Kidney Int. 2025;108(4):548-554. <a href="https://pubmed.ncbi.nlm.nih.gov/40975525/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2025.04.003" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2025.04.003</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253825002789" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Jürgen Floege, Richard Lafayette, Jonathan Barratt, Brian Schwartz, Paul T Manser, Uptal D Patel, Millie Shah, Lisa Kivman, Nicola Faulhaber, Tabea Kräft, Anjali Thakur, Stefan Härtle, Sean J Barbour. Randomized, double-blind, placebo-controlled phase 2a study assessing the efficacy and safety of felzartamab for IgA nephropathy. Kidney Int. 2025;108(4):695-706. <a href="https://pubmed.ncbi.nlm.nih.gov/40581166/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2025.05.028" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2025.05.028</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253825004880" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'mezagitamab-anti-cd38-iga-nefropatia-96-tyzdnov',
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
