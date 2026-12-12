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
    'title' => 'Lokoregionálna alebo lokálna anestézia pri zakladaní AV fistuly',
    'slug' => 'lokoregionalna-lokalna-anestezia-zakladanie-avf',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Rímska observačná štúdia 101 pacientov: blokáda brachiálneho plexu znížila pooperačnú bolesť a rozšírila artériu, prietok ani komplikácie fistuly do šiestich mesiacov sa však nelíšili (28,3 % oproti 36,4 %).',
    'content' => <<<'HTML'
<p>Blokáda brachiálneho plexu pri zakladaní arteriovenóznej fistuly (AVF) rozšíri cievy hornej končatiny a lepšie tlmí bolesť než lokálna infiltrácia. Či to vedie aj k lepšiemu dozrievaniu a fungovaniu fistuly, zostáva sporné. Nová observačná štúdia z Ríma so 101 pacientmi potvrdila analgetický a vazodilatačný účinok blokády, rozdiel v prietoku fistuly ani v komplikáciách počas šiestich mesiacov však nepreukázala. [1]</p>
<p>Výsledok zapadá do širšieho obrazu: malé štúdie a metaanalýzy naznačovali prínos regionálnej anestézie pre priechodnosť, veľké multicentrické skúšanie ACCess ho v primárnom ukazovateli nepotvrdilo. [2][7]</p>
<figure><a href="img/lokoregionalna-lokalna-anestezia-zakladanie-avf.webp" rel="noopener noreferrer" target="_blank"><img src="img/lokoregionalna-lokalna-anestezia-zakladanie-avf.webp" alt="Poloschematická ilustrácia ramena a pleca s jemne zvýrazneným brachiálnym plexom pri podpazuší a mierne rozšírenými tepnami a žilami končatiny." width="1600" height="1000" loading="lazy" decoding="async"></a><figcaption>Ilustračná poloschematická scéna: brachiálny plexus a cievy hornej končatiny pred chirurgickým založením cievneho prístupu. Nejde o snímku pacienta.</figcaption></figure>
<h2>Prečo na anestézii môže záležať</h2>
<p>Pri lokálnej anestézii chirurg infiltruje miesto rezu sám a výkon nevyžaduje anestéziológa. Blokáda brachiálneho plexu (axilárna, supraklavikulárna alebo infraklavikulárna, dnes spravidla pod ultrazvukovou kontrolou) vyvolá okrem anestézie aj sympatikolýzu celej končatiny. Artéria aj véna sa rozšíria a prietok v novej anastomóze stúpne. Na tom stojí hypotéza, že fistula založená v regionálnej anestézii by mala lepšie dozrievať.</p>
<p>V jednocentrovom randomizovanom skúšaní z Glasgowa so 126 pacientmi bola primárna priechodnosť po troch mesiacoch po blokáde 84 % oproti 62 % po lokálnej anestézii (OR 3,3; 95 % IS 1,4 až 7,6). [3] Po roku bola primárna priechodnosť 79 % oproti 59 % a funkčná priechodnosť 68 % oproti 49 %. [4] Metaanalýzy z rokov 2017, 2020 a 2026 sa prikláňali k prínosu regionálnej anestézie pre primárnu priechodnosť, zahŕňali však malé a heterogénne štúdie. [5][6][8]</p>
<p>Rozhodujúcou mala byť britská multicentrická randomizovaná štúdia ACCess so zaslepeným hodnotiteľom, ktorá porovnala blokádu plexu s lokálnou anestéziou pri prvej radiocefalickej alebo brachiocefalickej fistule. Primárnym ukazovateľom bola funkčná priechodnosť bez asistencie po jednom roku. [2] Randomizovaných bolo 571 pacientov, 566 vstúpilo do hlavnej analýzy. Podľa súhrnu klinických výsledkov v ekonomickom hodnotení ACCess bola funkčná priechodnosť bez asistencie po troch mesiacoch 60,7 % po blokáde oproti 60,0 % po lokálnej anestézii (p = 0,65) a po roku 58,9 % oproti 54,5 % (p = 0,303). [7] Samostatná recenzovaná publikácia klinických výsledkov ACCess zatiaľ nie je k dispozícii.</p>
<h2>Metodika rímskej štúdie</h2>
<p>Sara Dominijanni a spoluautori z nemocnice Sant'Eugenio v Ríme uskutočnili jednocentrovú porovnávaciu observačnú štúdiu s prospektívno-retrospektívnym dizajnom. Zaradili 101 dospelých pacientov, ktorým od decembra 2024 do apríla 2025 zakladali natívnu AVF. U 46 pacientov použili ultrazvukom navádzanú lokoregionálnu anestéziu (axilárnu alebo supraklavikulárnu blokádu brachiálneho plexu), u 55 lokálnu anestéziu. Porovnávali perioperačné priemery ciev, pooperačnú bolesť, prietok fistulou počas sledovania, komplikácie a reintervencie. [1]</p>
<p>Skupiny sa líšili v tom, či pacient už bol na dialýze (p = 0,002), a vo výskyte artériovej hypertenzie (p = 0,037). Ostatné vstupné charakteristiky boli porovnateľné. [1]</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Lokoregionálna oproti lokálnej anestézii pri zakladaní AVF" tabindex="0">
<table>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">Lokoregionálna anestézia (n = 46)</th><th scope="col">Lokálna anestézia (n = 55)</th><th scope="col">p</th></tr></thead>
<tbody>
<tr><th scope="row">Pooperačná bolesť, skóre (priemer ± SD)</th><td>1,04 ± 1,17</td><td>2,60 ± 1,24</td><td>&lt; 0,001</td></tr>
<tr><th scope="row">Pooperačný priemer artérie, mm</th><td>3,05 ± 0,68</td><td>2,67 ± 0,47</td><td>0,002</td></tr>
<tr><th scope="row">Zmena priemeru artérie po sympatikolýze</th><td colspan="2">väčšia po lokoregionálnej anestézii</td><td>&lt; 0,001</td></tr>
<tr><th scope="row">Prietok fistulou po 1, 3 a 6 mesiacoch</th><td colspan="2">číselne vyšší po lokoregionálnej anestézii</td><td>nevýznamné</td></tr>
<tr><th scope="row">Komplikácie AVF do 6 mesiacov</th><td>28,3 %</td><td>36,4 %</td><td>0,387</td></tr>
</tbody>
</table>
</div>
<p>Všetky komplikácie fistuly v oboch skupinách si vyžiadali reintervenciu. Rozdiel v reintervenciách sa preto nelíšil od rozdielu v komplikáciách. [1]</p>
<h2>Interpretácia</h2>
<p><strong>Čo ukazujú dáta.</strong> Lokoregionálna anestézia priniesla menej bolesti a väčšie rozšírenie artérie. Tieto fyziologické rozdiely sa v malom súbore počas šiestich mesiacov neprejavili štatisticky významným rozdielom v prietoku, komplikáciách ani reintervenciách. [1]</p>
<p><strong>Interpretácia autorov.</strong> Autori považujú lokoregionálnu anestéziu za lepšiu z hľadiska analgézie a perioperačnej vazodilatácie a odporúčajú väčšie prospektívne štúdie s dlhším sledovaním. [1]</p>
<p><strong>Náš pohľad.</strong> Rozdiel 28,3 % oproti 36,4 % v komplikáciách nemožno čítať ako rovnocennosť. Pri 101 pacientoch štúdia nemala silu zachytiť klinicky významný rozdiel podobného rozsahu. Zároveň nerandomizovaný výber anestézie a rozdielny podiel pacientov už na dialýze môžu výsledok posunúť ktorýmkoľvek smerom. Súčasný stav dôkazov dobre vystihuje kontrast medzi glasgowským skúšaním, ktoré našlo výrazný prínos, a súhrnom ACCess, kde sa rozdiel v primárnom ukazovateli nepotvrdil. [3][7]</p>
<p><strong>Hypotéza.</strong> Prínos blokády sa môže líšiť podľa typu fistuly, priemeru ciev pred výkonom a skúsenosti tímu. Súhrn ACCess uvádza vyššiu priechodnosť po blokáde v podskupine brachiocefalických fistúl. Ide však o podskupinovú analýzu pri nevýznamnom primárnom ukazovateli, ktorú treba chápať ako hypotézu. [7]</p>
<h2>Klinický význam</h2>
<p>Blokáda brachiálneho plexu je pri zakladaní AVF rozumná a bezpečná možnosť tam, kde je dostupný anestéziológ so skúsenosťou s ultrazvukom navádzanými blokádami. Prináša lepšiu analgéziu a v glasgowskom skúšaní nemala závažné nežiaduce účinky súvisiace s výkonom. [3] Nemožno ju však zatiaľ považovať za postup, ktorý preukázateľne zvyšuje podiel funkčných fistúl. Pri organizácii operačného programu je preto legitímne rozhodovať aj podľa dostupnosti anestéziológa, preferencie pacienta a anatomických pomerov.</p>
<h2>Limity</h2>
<ul>
<li>Nerandomizovaný jednocentrový dizajn s prospektívno-retrospektívnym zberom údajov.</li>
<li>Malý súbor a krátke sledovanie (šesť mesiacov).</li>
<li>Rozdiely vo vstupných charakteristikách (dialyzačný stav, hypertenzia).</li>
<li>Abstrakt neuvádza rozdelenie typov fistúl ani definíciu dozretia.</li>
<li>Výsledky ACCess sú zatiaľ dostupné iba ako súhrn v ekonomickom hodnotení, nie v samostatnej recenzovanej klinickej publikácii.</li>
</ul>
<h2>Záver</h2>
<p>Lokoregionálna anestézia pri zakladaní AVF lepšie tlmí bolesť a rozširuje artériu. V rímskej observačnej štúdii ani v súhrne veľkej randomizovanej štúdie ACCess sa to však nepremietlo do preukázateľne lepšieho fungovania fistuly. Blokáda plexu je rozumnou voľbou tam, kde je dostupná, nie však nevyhnutnou podmienkou úspešného cievneho prístupu.</p>
<hr>
<p><em>Článok je určený zdravotníckym pracovníkom. Nenahrádza individuálne posúdenie pacienta ani rozhodnutie chirurgického a anestéziologického tímu.</em></p>
<h2>Literatúra</h2>
<ol>
<li><small><em>Sara Dominijanni, Paola Lombardo, Paola Tatangelo, Miriana Moscatelli, Barbara Borzacca, Stefano Bartoli, Gianluca Smedile, Roberto Gabrielli, Roberto Cancellieri, Dario Patti, Massimo Galletti, Fabrizio Cristiano, Anna Mudoni, Paolo Menè, Anteo Di Napoli. Comparative evaluation of local versus locoregional anesthesia techniques in arteriovenous fistulas creation. J Vasc Access. 2026. Online pred tlačou 7. 12. 2026. DOI: 10.1177/11297298261512013. <a href="https://pubmed.ncbi.nlm.nih.gov/43150438/" target="_blank" rel="noopener noreferrer">PubMed 43150438</a> · <a href="https://doi.org/10.1177/11297298261512013" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Alan J R Macfarlane, Rachel J Kearns, Marc James Clancy, David Kingsmore, Karen Stevenson, Andrew Jackson, Patrick Mark, Margaret Aitken, Ramani Moonesinghe, Cecilia Vindrola-Padros, Lucian Gaianu, Gavin Pettigrew, Reza Motallebzadeh, Nikolaos Karydis, Alex Vesey, Rita Singh, Thalakunte Muniraju, Stuart Suttie, Alex McConnachie, Kirsty Wetherall, Kariem El-Boghdadly, Rosemary Hogg, Iain Thomson, Vishal Nangalia, Emma Aitken, ACCess collaborative group. Anaesthesia Choice for Creation of Arteriovenous Fistula (ACCess) study protocol: a randomised controlled trial comparing primary unassisted patency at 1 year of primary arteriovenous fistulae created under regional compared to local anaesthesia. BMJ Open. 2021;11(12):e052188. DOI: 10.1136/bmjopen-2021-052188. <a href="https://pubmed.ncbi.nlm.nih.gov/34937718/" target="_blank" rel="noopener noreferrer">PubMed 34937718</a> · <a href="https://doi.org/10.1136/bmjopen-2021-052188" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Emma Aitken, Andrew Jackson, Rachel Kearns, Mark Steven, John Kinsella, Marc Clancy, Alan Macfarlane. Effect of regional versus local anaesthesia on outcome after arteriovenous fistula creation: a randomised controlled trial. Lancet. 2016;388(10049):1067-1074. DOI: 10.1016/S0140-6736(16)30948-5. <a href="https://pubmed.ncbi.nlm.nih.gov/27492881/" target="_blank" rel="noopener noreferrer">PubMed 27492881</a> · <a href="https://doi.org/10.1016/S0140-6736(16)30948-5" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Emma Aitken, Rachel Kearns, Lucian Gaianu, Andrew Jackson, Mark Steven, John Kinsella, Marc Clancy, Alan Macfarlane. Long-Term Functional Patency and Cost-Effectiveness of Arteriovenous Fistula Creation under Regional Anesthesia: a Randomized Controlled Trial. J Am Soc Nephrol. 2020;31(8):1871-1882. DOI: 10.1681/ASN.2019111209. <a href="https://pubmed.ncbi.nlm.nih.gov/32709710/" target="_blank" rel="noopener noreferrer">PubMed 32709710</a> · <a href="https://doi.org/10.1681/ASN.2019111209" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Ammar Ismail, Abdelrahman Ibrahim Abushouk, Amira H Bekhet, Osama Abunar, Omar Hassan, Ahmed A Khamis, Mohamed Al-Sayed, Ahmed Elgebaly. Regional versus local anesthesia for arteriovenous fistula creation in end-stage renal disease: a systematic review and meta-analysis. J Vasc Access. 2017;18(3):177-184. DOI: 10.5301/jva.5000683. <a href="https://pubmed.ncbi.nlm.nih.gov/28478618/" target="_blank" rel="noopener noreferrer">PubMed 28478618</a> · <a href="https://doi.org/10.5301/jva.5000683" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Chen Gao, Chunyan Weng, Chenghai He, Jingli Xu, Liqiang Yu. Comparison of regional and local anesthesia for arteriovenous fistula creation in end-stage renal disease: a systematic review and meta-analysis. BMC Anesthesiol. 2020;20(1):219. DOI: 10.1186/s12871-020-01136-1. <a href="https://pubmed.ncbi.nlm.nih.gov/32867692/" target="_blank" rel="noopener noreferrer">PubMed 32867692</a> · <a href="https://doi.org/10.1186/s12871-020-01136-1" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Alexandru Lucian Gaianu, Philip Bennett, Roberta Brambilla, Emma Aitken, ACCess study collaborators. A health economic evaluation of the Anaesthesia Choice for Creation of ArteriovEnouS Fistula (ACCess) study: Assessing the cost-effectiveness of arteriovenous fistulae creation under regional anaesthesia compared to local anaesthesia. Health Econ Rev. 2026;16(1). DOI: 10.1186/s13561-026-00829-6. <a href="https://pubmed.ncbi.nlm.nih.gov/43108282/" target="_blank" rel="noopener noreferrer">PubMed 43108282</a> · <a href="https://doi.org/10.1186/s13561-026-00829-6" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13818088/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Hammad Saif, Salar Khan, Muhammad Shahzaib, Syed Muhammad Rayyan, Muhammad Uzair, Mueed Iqbal, Bakhtiyar Ameer, Hira Shehzad, Sarmad Nazir, Abdur Rehman Noor. Regional vs. Local Anesthesia for Arteriovenous Fistula Creation in Adults With End-Stage Kidney Disease: A Grade Assessed Systematic Review and Meta-Analysis. Semin Dial. 2026;39(4):144-156. DOI: 10.1111/sdi.70038. <a href="https://pubmed.ncbi.nlm.nih.gov/42421516/" target="_blank" rel="noopener noreferrer">PubMed 42421516</a> · <a href="https://doi.org/10.1111/sdi.70038" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
<p><small><em>Poznámka k dôkazom: hlavná štúdia bola spracovaná zo štruktúrovaného abstraktu v PubMed, plný text nebol dostupný. Metadáta PubMed a Crossref zapisujú mená autorov tejto práce s prehodeným krstným menom a priezviskom. Poradie a správny zápis mien sme overili na stránke vydavateľa (SAGE Journals), vrátane pracoviska Sant'Eugenio v Ríme. Klinické výsledky ACCess pochádzajú z plného textu ekonomického hodnotenia v PubMed Central. Údaje glasgowských štúdií a metaanalýz sú z abstraktov v PubMed.</em></small></p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=blok-plexus-brachialis-avf-ekonomika-access">Blok plexus brachialis pri zakladaní AV fistuly: ekonomika štúdie ACCess</a></li>
<li><a href="article.php?slug=kriteria-dozrievania-avf-ultrazvuk-uab-kdoqi">Ultrazvukové kritériá dozrievania AV fistuly: UAB alebo KDOQI</a></li>
</ul>
HTML,
]];

// Avíza sa pri publikovaní neposielajú (enqueue_newsletter = false), kým ich autor výslovne neschváli.
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'lokoregionalna-lokalna-anestezia-zakladanie-avf',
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
