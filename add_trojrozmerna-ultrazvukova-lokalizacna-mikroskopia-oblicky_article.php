<?php

if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

$articles = [[
    'title' => 'Trojrozmerná ultrazvuková lokalizačná mikroskopia zobrazila cievy v celom objeme obličky',
    'slug' => 'trojrozmerna-ultrazvukova-lokalizacna-mikroskopia-oblicky',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'U zdravých dobrovoľníkov sa podarilo sledovať pohyb mikrobublín v rozvetvenom cievnom riečisku obličky. Anatomická zhoda s dopplerovským obrazom ešte neurčuje presnosť merania prietoku v drobných cievach.',
    'content' => <<<'HTML'
<p>Pri dopplerovskom vyšetrení obličky možno získať dobre hodnotiteľnú krivku prietokovej rýchlosti v medzilalokovej tepne. Z jedného takéhoto záznamu však nevidno, ako sa prietok rozdeľuje v ďalších vetvách a či sú dve susedné oblasti kôry prekrvené rovnako. Ak chceme porovnať jednotlivé časti obličky, záleží aj na tom, ktorou rovinou ju práve zobrazujeme.</p>
<p>Hannah Plath a spolupracovníci v Paríži vyskúšali postup, ktorým sa dá rekonštruovať priestorové usporiadanie ciev v celom objeme ľudskej obličky a súčasne odhadnúť rýchlosť prúdenia v jednotlivých vetvách. Do štúdie uskutočniteľnosti zaradili troch zdravých dospelých. Pre klinickú interpretáciu je podstatné, čo sa pri tomto vyšetrení priamo pozoruje a ktoré veličiny sa z pozorovania až následne vypočítajú. [1]</p>
<h2>Čo sa pri vyšetrení lokalizuje</h2>
<p>Ultrazvuková lokalizačná mikroskopia (ULM, z anglického ultrasound localisation microscopy) využíva jednotlivé mikrobubliny kontrastnej látky ako pohybujúce sa body v krvnom riečisku. Pri zobrazení jednej bubliny možno odhadnúť polohu stredu jej ultrazvukového signálu. Ak sa ju podarí rozpoznať aj v ďalších záznamoch, zo zmeny polohy v čase sa dá odhadnúť smer a rýchlosť jej pohybu. [1, 2]</p>
<p>Z mnohých takýchto dráh postupne vzniká mapa miest, ktorými mikrobubliny prešli. Na rozdiel od histologického rezu v nej nepozorujeme priamo cievnu stenu. Úsek cievy sa v rekonštrukcii objaví vtedy, keď sa v ňom počas záznamu podarí zachytiť dostatok použiteľných signálov. Slabé zastúpenie dráh v určitej oblasti preto môže mať hemodynamickú aj technickú príčinu. [1, 2]</p>
<figure><img src="img/trojrozmerna-ultrazvukova-lokalizacna-mikroskopia-oblicky.webp" alt="Schematická priestorová mapa tepnového riečiska obličky s vetvami smerujúcimi od hílu ku kôre." width="1600" height="1000" loading="lazy"></figure>
<h2>Čo ukázali skoršie vyšetrenia transplantovaných obličiek</h2>
<p>Bodard a spolupracovníci upravovali postup pri vyšetreniach 35 transplantovaných obličiek. Samotnú uskutočniteľnosť lokalizačnej mikroskopie potom hodnotili na siedmich štepoch pomocou klinického ultrazvukového prístroja. Predĺžili záznam v rovnakej rovine pri kontrastnom ultrazvukovom vyšetrení. Na výsledných mapách rozpoznali medzilalokové, oblúkovité a radiálne cievy kôry a časť cievneho usporiadania drene. Priame cievy drene boli menej zreteľné ako cievy kôry. [2]</p>
<p>V porovnaní s použitými dopplerovskými režimami autori zobrazili dva- až štyrikrát tenšie cievy. Upozornili pritom na pohybové artefakty aj na problémy pri príliš silnom signáli. Výsledok sa vzťahoval na konkrétny prístroj, spôsob akvizície a vyšetrenie štepu v jednej rovine. Pri vlastnej obličke sa poloha cievy voči tejto rovine môže meniť aj počas dýchania. [2]</p>
<p>Práve tu má priestorový záznam výhodu. Keď sledovaná vetva opustí rovinu rezu, v dvojrozmernom obraze sa jej priebeh preruší. V priestorovom zázname môže zostať v sledovanom objeme a dá sa posúdiť jej vzťah k miestu vetvenia. Pohyb celej obličky však treba zohľadniť aj pri takomto zobrazení. [1]</p>
<h2>Zobrazenie vlastnej obličky v celom objeme</h2>
<p>Parížska skupina použila osobitne skonštruovanú ultrazvukovú sondu a intravenózne podanú kontrastnú látku s mikrobublinami hexafluoridu síry. Priestorové záznamy získavala rýchlosťou 238 až 246 objemov za sekundu. Pri spracovaní oddeľovala signál mikrobublín od okolitých štruktúr, sledovala ich dráhy a korigovala pohyb. Z rekonštrukcie odvodila mapy hustoty ciev, rýchlosť prúdenia, polomer ciev a objemový prietok. [1]</p>
<p>U všetkých troch účastníkov zobrazili cievne riečisko od veľkých tepien po arterioly. Približné objemy zobrazených obličiek boli 112, 184 a 126 cm³. Tieto hodnoty dokumentujú rozsah priestorovej rekonštrukcie. Pri takomto počte účastníkov z nich nemožno odvodiť referenčné rozpätie veľkosti obličiek ani normálnu regionálnu hustotu ciev. [1]</p>
<p>Autori uvádzajú dynamické rozlíšenie 153 µm. V analýze pracovali s polomermi ciev od 50 µm do 2 mm. Rozlíšenie zobrazovacieho postupu a odhad polomeru cievy sú odlišné veličiny. Z najmenšieho uvedeného polomeru nemožno usúdiť, že prístroj samostatne rozlíši každé dve cievy vzdialené od seba o takúto hodnotu. Rovnako nemožno rozsah zobrazenia celej obličky zamieňať s úplným zobrazením všetkých glomerulových kapilár. [1]</p>
<h2>Rýchlosť a objemový prietok</h2>
<p>S ďalším vetvením sa rýchlosť prúdenia krvi znižovala. Vzťah medzi odhadovaným polomerom a prietokom bol v súlade s Murrayho zákonom, ktorý opisuje vzťahy medzi kalibrom ciev a rozdelením prietoku v rozvetvenej sieti. Autori uvádzajú koeficient determinácie od 0,92 do 0,98. V bežnom dopplerovskom obraze overili anatomickú zhodu. [1]</p>
<p>Pri interpretácii týchto údajov treba rozlíšiť vnútornú súvislosť meraní a ich nezávislé overenie. Objemový prietok závisí od priemernej rýchlosti a plochy prierezu. Pri kruhovom priereze plocha rastie so štvorcom polomeru. Aj malá chyba pri určení okraja drobnej cievy sa preto môže citeľne prejaviť vo vypočítanom prietoku. Dobrá zhoda s očakávaným vzťahom medzi vetvami sama osebe neurčuje absolútnu chybu merania v konkrétnej arteriole.</p>
<h2>Ktorá otázka zostáva pre nefrológa</h2>
<p>Autori uvažujú o sledovaní regionálnych zmien kôry a drene pri ochoreniach, ktoré včas postihujú malé odporové cievy. Z klinického hľadiska by bolo užitočné vedieť, či opakované meranie u stabilného pacienta ukáže rovnaký výsledok a aká veľká zmena už presahuje bežnú variabilitu vyšetrenia. Pri sledovaní hypertenznej nefrosklerózy by bolo navyše potrebné odlíšiť prechodnú zmenu prekrvenia od trvalej prestavby cievnej siete. [1]</p>
<p>Či takýto údaj spresní prognózu nad rámec glomerulovej filtrácie a albuminúrie, ktoré sa používajú pri hodnotení chronickej choroby obličiek podľa iniciatívy Kidney Disease: Improving Global Outcomes (KDIGO), štúdia neskúmala. Účastníci nemali ochorenie obličiek a autori neporovnávali klinické rozhodnutia pred vyšetrením a po ňom. [1, 3]</p>
<p>Najvýznamnejším výsledkom je možnosť sledovať priestorové usporiadanie ciev a pohyb krvi v rámci toho istého orgánu. Pred použitím tejto informácie pri rozhodovaní o konkrétnom pacientovi treba overiť opakovateľnosť, presnosť a výpovednú hodnotu nálezu v podstatne väčších súboroch vrátane ľudí s chorobami obličiek. [1]</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><small><em>Hannah Plath, Nabil Haidour, Alexandre Dizeux, Lucas Bolliet, Alexandre Houdouin, Arianna Magna, Emmanuel Messas, Mathieu Pernot, Mickael Tanter, Guillaume Goudot, Clement Papadacci. Whole-organ mapping of renal microcirculatory haemodynamics in vivo using three-dimensional ultrasound localisation microscopy: a first-in-human feasibility study. The Lancet Medical Imaging &amp; Theranostics. 2026 (online):100039. <a href="https://doi.org/10.1016/j.lanmit.2026.100039" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.lanmit.2026.100039</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/?term=10.1016/j.lanmit.2026.100039" target="_blank" rel="noopener noreferrer">PubMed, vyhľadanie podľa DOI bez prideleného PMID</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S3117452326000390" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Sylvain Bodard, Louise Denis, Vincent Hingot, Arthur Chavignon, Olivier Hélénon, Dany Anglicheau, Olivier Couture, Jean-Michel Correas. Ultrasound localization microscopy of the human kidney allograft on a clinical ultrasound scanner. Kidney Int. 2023;103(5):930-935. <a href="https://doi.org/10.1016/j.kint.2023.01.027" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.01.027</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36841476/" target="_blank" rel="noopener noreferrer">PubMed 36841476</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253823001254" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group (Paul E. Stevens, Sofia B. Ahmed, Juan Jesus Carrero, Bethany Foster, Anna Francis, Rasheeda K. Hall, Will G. Herrington, Guy Hill, Lesley A. Inker, Rümeyza Kazancıoğlu, Edmund Lamb, Peter Lin, Magdalena Madero, Natasha McIntyre, Kelly Morrow, Glenda Roberts, Dharshana Sabanayagam, Elke Schaeffner, Michael Shlipak, Rukshana Shroff, Navdeep Tangri, Teerawat Thanachayanont, Ifeoma Ulasi, Germaine Wong, Chih-Wei Yang, Luxia Zhang, Adeera Levin). KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney Int. 2024;105(4S):S117-S314. <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed 38490803</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253823007664" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_trojrozmerna-ultrazvukova-lokalizacna-mikroskopia-oblicky_article',
]);

$inserted    = $result['inserted'];
$updated     = $result['updated'];
$skipped     = $result['skipped'];
$queuedTotal = $result['queued'];
$errors      = $result['errors'];

$total = count($articles);

if (php_sapi_name() === 'cli') {
    echo "\n";
    echo "======================================================\n";
    echo "Migrácia článku: " . $articles[0]['title'] . "\n";
    echo "======================================================\n";
    echo "Výsledok: $inserted vložených, $updated aktualizovaných z $total článkov.\n";
    echo "Preskočení (bez zmeny):        $skipped\n";
    echo "Zaradených do fronty avíz:     $queuedTotal\n";
    if (!empty($errors)) {
        echo "\nChyby:\n";
        foreach ($errors as $err) {
            echo "  - $err\n";
        }
    }
    echo "======================================================\n\n";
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
