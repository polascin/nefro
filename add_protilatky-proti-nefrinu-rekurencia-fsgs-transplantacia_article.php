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
    'title' => 'Protilátky proti nefrínu a rekurencia FSGS po transplantácii obličky',
    'slug' => 'protilatky-proti-nefrinu-rekurencia-fsgs-transplantacia',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Protilátky proti nefrínu pred transplantáciou malo 8 % pacientov s primárnou FSGS. Rekurenciu v štepe malo 73 % z nich oproti 38 % séronegatívnych, negatívny test teda riziko nevylučuje.',
    'content' => <<<'HTML'
<p>Multicentrická štúdia konzorcia TANGO zistila protilátky proti nefrínu pred transplantáciou u 11 zo 136 pacientov (8 %) s primárnou fokálnou segmentovou glomerulosklerózou (FSGS). Títo pacienti mali rekurenciu ochorenia v štepe v 73 % prípadov, pacienti bez protilátok v 38 %. Rekurencia nastávala rýchlo, s mediánom jeden mesiac po transplantácii. Negatívny výsledok však rekurenciu nevylučuje. [1]</p>
<figure><img src="img/protilatky-proti-nefrinu-rekurencia-fsgs-transplantacia.jpg" width="1600" height="1000" loading="lazy" alt="Mikrotitračná doštička s farebnými jamkami testu ELISA v laboratóriu."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Rekurencia primárnej FSGS v štepe patrí k najzávažnejším problémom transplantácie obličky pri glomerulových ochoreniach. Dlhodobo sa predpokladá cirkulujúci faktor, ktorý poškodzuje podocyty, no spoľahlivý biomarker, ktorý by riziko rekurencie predpovedal, chýbal.</p>
<p>V roku 2024 opísala multicentrická štúdia v New England Journal of Medicine protilátky proti nefrínu, kľúčovému proteínu štrbinovej membrány podocytu. U dospelých ich našla u 46 zo 105 pacientov (44 %) s ochorením minimálnych zmien a u 7 zo 74 (9 %) s primárnou FSGS; u detí s idiopatickým nefrotickým syndrómom u 94 zo 182 (52 %). Hladiny korelovali s aktivitou choroby a imunizácia myší nefrínom vyvolala nefrotický syndróm s obrazom podobným ochoreniu minimálnych zmien. [2] Tieto zistenia viedli k pojmu autoimunitná podocytopatia.</p>
<h2>Metodika</h2>
<p>Ide o retrospektívnu multicentrickú kohortovú štúdiu konzorcia TANGO (Post-Transplant Glomerular Diseases) z 23 medzinárodných centier. Autori prehľadali 49 536 príjemcov obličky a zaradili 136 pacientov s biopticky overenou primárnou FSGS, od ktorých bola k dispozícii vzorka séra odobratá pred transplantáciou. [1]</p>
<p>Protilátky IgG proti nefrínu merali metódou ELISA a v menšej vnorenej kohorte výsledky overili imunoprecipitáciou. Hlavným ukazovateľom bola rekurencia FSGS po transplantácii, ďalej sledovali zlyhanie štepu. [1]</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Protilátky proti nefrínu a rekurencia FSGS" tabindex="0">
<table>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">Protilátky prítomné (n = 11)</th><th scope="col">Protilátky neprítomné (n = 125)</th></tr></thead>
<tbody>
<tr><th scope="row">Medián veku pri diagnóze</th><td>7 rokov</td><td>26 rokov</td></tr>
<tr><th scope="row">Rekurencia FSGS po transplantácii</th><td>73 %</td><td>38 %</td></tr>
<tr><th scope="row">Pomer rizík rekurencie (95 % CI)</th><td colspan="2">2,62 (od 1,23 do 5,55); p = 0,012</td></tr>
<tr><th scope="row">Zlyhanie štepu</th><td colspan="2">bez významného rozdielu</td></tr>
</tbody>
</table>
</div>
<p>Rozdiel vo veku pri diagnóze bol štatisticky významný (p = 0,003). Pacienti s protilátkami teda tvorili skupinu so skorým začiatkom ochorenia, prevažne v detstve. Medián času do rekurencie bol jeden mesiac. [1]</p>
<h2>Interpretácia</h2>
<p>Štúdia prináša dve informácie. Prvou je, že protilátky proti nefrínu sú pri primárnej FSGS pred transplantáciou zriedkavé, čo zodpovedá deväťpercentnému výskytu v pôvodnej štúdii. [1, 2] Druhou je, že ich prítomnosť približne dvojnásobne zvyšuje riziko rekurencie a vymedzuje podskupinu, u ktorej ochorenie začalo skoro a v štepe sa vracia rýchlo.</p>
<p>Pre prax je rovnako dôležitá druhá strana výsledku. Rekurenciu malo aj 38 % pacientov bez protilátok. Väčšina rekurencií sa teda vyskytla u séronegatívnych pacientov, pretože tých bolo podstatne viac. Negatívny test preto nemožno chápať ako záruku nízkeho rizika a nemal by meniť doterajšiu opatrnosť pri pacientoch s primárnou FSGS a predchádzajúcou rekurenciou.</p>
<p>Chýbajúci rozdiel v zlyhaní štepu treba čítať opatrne. Pri 11 pacientoch s protilátkami má štúdia na tento ukazovateľ veľmi malú silu a výsledok mohla ovplyvniť aj intenzívna liečba rekurencie. Z abstraktu nie je zrejmé, akú liečbu pacienti dostávali.</p>
<h2>Čo by výsledok mohol zmeniť</h2>
<p>Ak sa zistenie potvrdí v prospektívnych kohortách so štandardizovaným testom, vyšetrenie protilátok pred transplantáciou by mohlo pomôcť pri informovaní pacienta, plánovaní sledovania proteinúrie v prvých týždňoch a pri úvahách o preventívnej liečbe. Dnes však nie je známe, či by preventívny zásah u séropozitívnych pacientov rekurenciu znížil. Takú liečbu štúdia neskúmala.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Retrospektívny dizajn a zaradenie iba pacientov s archivovanou vzorkou séra, čo môže viesť k výberovému skresleniu.</li>
<li>Malý počet séropozitívnych pacientov a široký interval spoľahlivosti.</li>
<li>Definícia primárnej FSGS a rekurencie sa medzi centrami mohla líšiť.</li>
<li>Komerčne dostupné a štandardizované vyšetrenie zatiaľ nie je bežnou súčasťou praxe.</li>
<li>Článok vychádza z abstraktu; liečba rekurencie a podrobnosti o validácii testu neboli overené v plnom texte.</li>
</ul>
<h2>Záver</h2>
<p>Protilátky proti nefrínu pred transplantáciou identifikujú malú skupinu pacientov s primárnou FSGS a skorým začiatkom ochorenia, ktorí majú vysoké riziko včasnej rekurencie v štepe. Ako samostatný nástroj na vylúčenie rizika rekurencie nepostačujú.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Marie-Camille Lafargue, Frank Hullekes, Juliette Leon, Rucháma Verhoeff, Rodrigo Gassen, Suvra Mitra, Antonio M Fontanella, Adela D Mattiazzi, George W Burke, Alessia Fornoni, Gianluca Caridi, Andrea Angeletti, Irfan Moinuddin, Gaurav Gupta, Roman Reindl-Schwaighofer, Edmund Huang, Mathilde Bugnazet, Thomas Jouve, Paolo Malvezzi, Juliana Mansur, Gianna Mastroianni-Kirsztajn, Anna Buxeda, María José Pérez-Sáez, Saif A Alenizi, Fabiana Agena, Italo Jose Araujo Silveira de Sa, Elias David-Neto, William H Kitchens, Enver Akalin, Luigi Biancone, Giorgia Comai, Claudia Bini, Gaetano La Manna, Alexandre Loupy, Lorenzo Gallon, Nathalie Bodri, Elisabeth Samland, Harald Seeger, Xingxing S Cheng, Aditya S Pawar, Sambhavi Krishnamoorthy, Santhi Voora, Felicitas E Hengel, Nicola M Tomas, Tobias B Huber, Audrey Uffing, Stefan P Berger, Christian Leguern, Dany Anglicheau, Paolo Cravedi, Leonardo V Riella. Antinephrin antibodies in focal segmental glomerulosclerosis recurrence after transplantation: A multicenter study from the Post-Transplant Glomerular Diseases consortium. Am J Transplant. 2026. Online pred tlačou. <a href="https://pubmed.ncbi.nlm.nih.gov/43035176/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.ajt.2026.11.007" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ajt.2026.11.007</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S1600613526028947" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Felicitas E Hengel, Silke Dehde, Moritz Lassé, Gunther Zahner, Larissa Seifert, Annabel Schnarre, Oliver Kretz, Fatih Demir, Hans O Pinnschmidt, Florian Grahammer, Renke Lucas, Lea Maxima Mehner, Tom Zimmermann, Anja M Billing, Jun Oh, Adele Mitrotti, Paola Pontrelli, Hanna Debiec, Claire Dossier, Manuela Colucci, Francesco Emma, William E Smoyer, Astrid Weins, Franz Schaefer, Nada Alachkar, Anke Diemert, Julien Hogan, Elion Hoxha, Thorsten Wiech, Markus M Rinschen, Pierre Ronco, Marina Vivarelli, Loreto Gesualdo, Nicola M Tomas, Tobias B Huber, International Society of Glomerular Disease. Autoantibodies Targeting Nephrin in Podocytopathies. N Engl J Med. 2024;391(5):422-433. <a href="https://pubmed.ncbi.nlm.nih.gov/38804512/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa2314471" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2314471</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2314471" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'protilatky-proti-nefrinu-rekurencia-fsgs-transplantacia',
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
