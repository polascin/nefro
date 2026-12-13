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
    'title' => 'Denzita brušného tuku na CT pri zlyhaní obličiek. Čo ukázal kongresový abstrakt',
    'slug' => 'denzita-brusneho-tuku-na-ct-zlyhanie-obliciek-rsna',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Pri hodnotení snímok brucha sa denzita tuku spájala so zlyhaním obličiek inak ako s diabetom. Časový vzťah medzi vyšetrením a záznamom diagnózy obmedzuje prognostickú interpretáciu.',
    'content' => <<<'HTML'
<p>Pri čítaní výsledku počítačovej tomografie (CT) brucha sa pri zmienke o tuku zvyčajne zaujímame o jeho množstvo a rozloženie. Zo snímok možno získať aj údaj o tom, ako tukové tkanivo zoslabuje röntgenové žiarenie. Táto vlastnosť sa vyjadruje denzitou v Hounsfieldových jednotkách. Pri rovnakom objeme tukového tkaniva sa namerané hodnoty môžu líšiť. [1, 2]</p>
<p>Ates Fettahoglu a spolupracovníci na výročnom kongrese Rádiologickej spoločnosti Severnej Ameriky (Radiological Society of North America, RSNA) v roku 2026 predstavili analýzu vzťahu medzi denzitou brušného tuku a diagnózami patriacimi do spektra kardiovaskulárno-renálno-metabolického syndrómu. Ide o kongresový abstrakt. Pri zlyhaní obličiek sa vyššia denzita spájala s vyššou šancou na prítomnosť tejto diagnózy pri oboch sledovaných druhoch tukového tkaniva. Pri diabete sa smer súvislosti medzi podkožným a viscerálnym tukom líšil. [1]</p>
<h2>Čo sa meralo na už získaných snímkach</h2>
<p>Súbor tvorilo 23 020 dospelých po kontrastnom CT brucha. Priemerný vek bol 55 rokov a ženy tvorili 57 % súboru. Autori hodnotili snímky v portálnej venóznej fáze v rozsahu od posledného hrudníkového po posledný driekový stavec. Pomocou modelu hlbokého učenia získali osobitne hodnoty pre podkožný a viscerálny tuk. Denzitu oboch druhov tkaniva pred štatistickou analýzou štandardizovali. [1]</p>
<p>Takýto spôsob vyjadrenia má dôsledky pre čítanie výsledkov. Jednotka štandardizovaného skóre zodpovedá jednej smerodajnej odchýlke príslušnej premennej. Nevyjadruje zmenu o jednu Hounsfieldovu jednotku. Z publikovaného pomeru šancí sa preto nedá priamo odvodiť, pri akej absolútnej denzite v náleze konkrétneho pacienta by sa malo uvažovať o ďalšom vyšetrení.</p>
<figure><img src="img/denzita-brusneho-tuku-na-ct-zlyhanie-obliciek-rsna.webp" alt="Detail lalôčika tukového tkaniva s veľkými svetlými tukovými bunkami a jemnými kapilárami." width="1600" height="1000" loading="lazy"></figure>
<p>Automatizácia tu slúžila na získanie údajov zo snímok. Súvislosti s jednotlivými diagnózami potom autori hodnotili logistickou regresiou so zohľadnením veku a pohlavia a s korekciou na viacnásobné testovanie. Výkonnosť programu pri identifikácii tukového tkaniva a schopnosť predpovedať budúce zlyhanie obličiek sú dve samostatné otázky. V abstrakte sa hodnotí najmä vzťah získaných meraní k zaznamenaným diagnózam. [1]</p>
<h2>Smer súvislosti závisel od diagnózy</h2>
<p>Pri zlyhaní obličiek v konečnom štádiu dosiahol pomer šancí pre štandardizovanú denzitu viscerálneho tuku 1,93 (95 % interval spoľahlivosti 1,71 až 2,18). Pri podkožnom tuku to bolo 2,07 (95 % interval spoľahlivosti 1,88 až 2,28). Obe hodnoty sa vzťahujú na prítomnosť diagnózy v sledovanom období. Z podobnosti bodových odhadov sa nedá rozhodnúť, či má jedna lokalizácia tuku väčšiu diagnostickú hodnotu. Na to treba priamo porovnať predikčné modely. [1]</p>
<p>Pri diabete 2. typu sa vyššia denzita viscerálneho tuku spájala s nižšou šancou na záznam diagnózy, s pomerom šancí 0,90 (95 % interval spoľahlivosti 0,86 až 0,94). Pri podkožnom tuku bol pomer šancí 1,13 (95 % interval spoľahlivosti 1,08 až 1,18). Jednoduché pravidlo, podľa ktorého má vyššia denzita pri každej lokalizácii a v každom štádiu rovnaký význam, by teda nevystihovalo ani výsledky tejto jedinej analýzy. [1]</p>
<h2>Kedy bola diagnóza známa</h2>
<p>Autori vyhľadávali kódy diagnóz v období od jedného mesiaca pred CT do troch mesiacov po ňom. Dátum zadania kódu do zdravotnej dokumentácie pritom nemusí byť dátumom vzniku ochorenia. Pacient so zlyhaním obličiek mohol byť dlhodobo dialyzovaný ešte pred vyšetrením brucha, hoci sa príslušný kód objavil aj počas neskoršej hospitalizácie. Je to príklad možného priebehu, o ktorom samotná analýza kódov nerozhodne. [1]</p>
<p>Časové usporiadanie preto pripúšťa aj opačný smer súvislosti. Pokročilá choroba mohla predchádzať zmene telesného zloženia zachytenej na snímke. Úloha hydratácie, zápalu či zmenenej výživy u pacientov so zlyhaním obličiek je v tejto súvislosti hypotézou. Z merania denzity sa nedá samostatne určiť obsah vody v tkanive ani histologicky potvrdiť zápal. V abstrakte chýba aj osobitná analýza podľa vzťahu času CT k dialyzačnému výkonu. [1]</p>
<p>Rovnako dôležitý je výber pacientov. Do súboru vstúpili ľudia, ktorým už z klinických dôvodov urobili kontrastné CT brucha. Prenositeľnosť na bežnú ambulantnú populáciu alebo na vyšetrenia bez kontrastnej látky z týchto údajov nepoznáme. Výhodou dodatočného hodnotenia existujúcich snímok je možnosť položiť novú otázku bez ďalšieho ožiarenia. Z výsledku nevyplýva indikácia na samostatné CT na tento účel.</p>
<h2>Čo prináša porovnanie s Framinghamskou štúdiou</h2>
<p>Leeová a spolupracovníci analyzovali opakované CT vyšetrenia brucha u 1 106 účastníkov tretej generácie Framinghamskej štúdie. Priemerné sledovanie trvalo 6,1 roka. S nepriaznivým vývojom kardiovaskulárnych rizikových faktorov sa spájal rast objemu tuku aj pokles jeho denzity. Viaceré súvislosti pretrvávali po zohľadnení zmien indexu telesnej hmotnosti, obvodu pása alebo príslušného objemu tukového tkaniva. [2]</p>
<p>Vo Framinghamskej štúdii sa hodnotila zmena v čase u tých istých ľudí a vývoj rizikových faktorov. Kongresová práca porovnávala hodnoty medzi ľuďmi s rôznymi diagnózami v okolí jedného vyšetrenia. Pokles denzity pri náraste metabolického rizika preto nemožno priamo porovnávať s vyššou denzitou u pacientov, ktorí už dospeli k zlyhaniu obličiek. [1, 2]</p>
<h2>Čo by bolo potrebné pre klinické použitie</h2>
<p>Na prognostické overenie by bolo potrebné vybrať pacientov bez sledovaného výsledku pri východiskovom CT a následne zaznamenať nové prípady zlyhania obličiek. Potom by sa dalo posúdiť, či údaj zo snímky spresňuje predpoveď aj po zohľadnení glomerulovej filtrácie a albuminúrie. Obe merania patria k základom hodnotenia chronickej choroby obličiek podľa iniciatívy Kidney Disease: Improving Global Outcomes (KDIGO). [3]</p>
<p>Pre nefrológa je zatiaľ najzaujímavejším zistením rozdielny smer súvislostí podľa lokalizácie tuku a prítomnej choroby. Kongresový abstrakt poskytuje podklad na ďalšie sledovanie. Neurčuje prah denzity pre diagnózu ani postup, ktorým by zmena tohto ukazovateľa zlepšila prognózu pacienta. [1]</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><small><em>Ates Fettahoglu, Juan Manuel Zambrano Chaves, Andrew Johnston, Tie Liang, Robbie Holland, Fatima Rodriguez, Alexander Sandhu, Robert D. Boutin, Akshay Chaudhari. Opportunistic CT Biomarkers for Abdominal Fat Stratify Disease Risk Across the Cardiovascular-Kidney-Metabolic Continuum. Kongresový abstrakt. Radiological Society of North America, 2026. <a href="https://www.rsna.org/-/media/files/press/2026/2692/fettahoglu-abstract.pdf?rev=152b528e24df4e00a4f56ac73ebb32aa&amp;hash=35F74106EE06D0E87F5074A736B63403" target="_blank" rel="noopener noreferrer">Pôvodný abstrakt</a> · <a href="https://www.rsna.org/media/press/2026/2692" target="_blank" rel="noopener noreferrer">Organizátor a zoznam autorov</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/?term=%22Opportunistic+CT+Biomarkers+for+Abdominal+Fat%22%5BTitle%5D" target="_blank" rel="noopener noreferrer">PubMed, vyhľadanie podľa názvu</a>. V abstrakte nie je uvedený DOI. Samostatný záznam v PubMed sa nenašiel.</em></small></li>
<li><small><em>Jane J Lee, Alison Pedley, Udo Hoffmann, Joseph M Massaro, Caroline S Fox. Association of Changes in Abdominal Fat Quantity and Quality With Incident Cardiovascular Disease Risk Factors. J Am Coll Cardiol. 2016;68(14):1509-21. <a href="https://doi.org/10.1016/j.jacc.2016.06.067" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.jacc.2016.06.067</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/27687192/" target="_blank" rel="noopener noreferrer">PubMed 27687192</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0735109716347805" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group (Paul E. Stevens, Sofia B. Ahmed, Juan Jesus Carrero, Bethany Foster, Anna Francis, Rasheeda K. Hall, Will G. Herrington, Guy Hill, Lesley A. Inker, Rümeyza Kazancıoğlu, Edmund Lamb, Peter Lin, Magdalena Madero, Natasha McIntyre, Kelly Morrow, Glenda Roberts, Dharshana Sabanayagam, Elke Schaeffner, Michael Shlipak, Rukshana Shroff, Navdeep Tangri, Teerawat Thanachayanont, Ifeoma Ulasi, Germaine Wong, Chih-Wei Yang, Luxia Zhang, Adeera Levin). KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney Int. 2024;105(4S):S117-S314. <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed 38490803</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253823007664" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_denzita-brusneho-tuku-na-ct-zlyhanie-obliciek-rsna_article',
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
