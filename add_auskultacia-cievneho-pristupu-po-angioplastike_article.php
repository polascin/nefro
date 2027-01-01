<?php

declare(strict_types=1);

if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

$articles = [[
    'title' => 'Domáca auskultácia cievneho prístupu po angioplastike',
    'slug' => 'auskultacia-cievneho-pristupu-po-angioplastike',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Po angioplastike si pacienti doma raz týždenne nahrávali šelest nad cievnym prístupom. Z ôsmich zistených restenóz upozornili nahrávky na päť. Všetky tri nezachytené lézie boli vo fistulách.',
    'content' => <<<'HTML'
<p>Po úspešnej angioplastike môže pacient absolvovať ďalšie dialýzy v stredisku vzdialenom od pracoviska, ktoré výkon urobilo. Ak sa stenóza obnoví, intervenčný rádiológ sa o nej často dozvie až pri opätovnom odoslaní pacienta. Týždenná nahrávka šelestu by mu mohla poskytnúť priebežnú informáciu aj medzi vyšetreniami. Potrebujeme však vedieť, či pacient dokáže pravidelne zhotoviť použiteľný záznam a nakoľko sa naň dá spoľahnúť.</p>
<p>Yongsang Kim a spolupracovníci skúmali predovšetkým uskutočniteľnosť takéhoto postupu. Z ich pilotnej štúdie sa dá dobre vyčítať, ako často pacienti nahrávky zhotovili, kto ich vyhodnotil a pri ktorých prístupoch sa neskôr zistilo zúženie bez predchádzajúceho varovania v zázname. Na spoľahlivý odhad diagnostickej presnosti štúdia usporiadaná nebola. [1]</p>
<figure><img src="img/auskultacia-cievneho-pristupu-po-angioplastike.webp" width="1600" height="1000" alt="Priloženie snímača digitálneho fonendoskopu na cievny prístup na predlaktí." loading="lazy"></figure>
<h2>Od priloženia fonendoskopu po angiografiu</h2>
<p>Do prospektívnej štúdie bez kontrolnej skupiny zaradili 12 hemodialyzovaných pacientov po angioplastike artériovenózneho prístupu. Pomocou digitálneho fonendoskopu prepojeného s mobilným telefónom mali raz týždenne počas šiestich mesiacov nahrať zvuk nad prístupom. Záznam do 48 hodín kvalitatívne posúdil jeden intervenčný rádiológ. Hodnotenie nebolo zaslepené. [1]</p>
<p>Podnetom na angiografiu bol podozrivý zvuk alebo klinické známky dysfunkcie prístupu. Za restenózu sa pri angiografii považovalo opätovné zúženie o viac ako 50 %. Výsledky autori rozdelili podľa toho, či išlo o vlastnú artériovenóznu fistulu alebo o cievnu protézu. Vopred určenými ukazovateľmi uskutočniteľnosti boli dokončenie sledovania a nežiaduce udalosti súvisiace s pomôckou. Zhoda s angiografickým nálezom mala prieskumný charakter. [1]</p>
<p>Takto opisovaná služba má aj personálnu stránku. Záznam síce vznikol doma, ale jeho interpretáciu zabezpečil špecialista. Výsledok sa nedá bez ďalšieho overenia preniesť na situáciu, v ktorej by zvuk hodnotil sám pacient, automatický algoritmus alebo viacerí lekári bez dohodnutých kritérií.</p>
<h2>Ako často sa podarilo záznam zhotoviť</h2>
<p>Protokol dokončilo 10 z 12 zaradených pacientov, teda 83,3 %. U tých, ktorí sledovanie dokončili, vznikol záznam v 162 zo 181 pozorovaných týždňov, čo predstavuje 89,5 %. Autori nezaznamenali nežiaduce udalosti súvisiace s používaním pomôcky. [1]</p>
<p>Tieto dva podiely majú rozdielne menovatele. Prvý opisuje zotrvanie pacientov v štúdii. Druhý vyjadruje pravidelnosť nahrávania u tých, ktorí sledovanie dokončili. Pri plánovaní podobnej starostlivosti by bolo užitočné poznať aj dôvody nedokončenia, kvalitu záznamov a postup v týždňoch, keď nahrávka chýbala. Z abstraktu sa tieto okolnosti nedajú spoľahlivo posúdiť.</p>
<h2>Tri nezachytené zúženia</h2>
<p>Restenózu zistili počas sledovania u ôsmich z desiatich pacientov, ktorí protokol dokončili. Pri cievnych protézach nahrávka upozornila na všetky tri zistené lézie. Pri vlastných fistulách upozornila na dve z piatich. Na zvyšné tri restenózy fistúl hodnotiteľ podľa nahrávok neupozornil. [1]</p>
<p>Vypočítať podiel zachytených lézií je jednoduché. Za citlivosť testu ho však nemožno vydávať. O tom, komu a kedy sa urobí referenčné vyšetrenie, spolurozhodoval práve výsledok hodnoteného testu. Ak bol zvuk podozrivý, vznikol dôvod na skoršie zobrazenie prístupu. Pri pokojnom náleze v nahrávke sa ďalšie vyšetrenie mohlo odvíjať až od klinických ťažkostí. Nemáme teda rovnakú možnosť odhaliť stenózu u všetkých účastníkov v porovnateľnom čase.</p>
<p>Rovnako málo vieme o spoľahlivosti negatívneho výsledku. Bez zistenej restenózy zostali iba dvaja účastníci, ktorí sledovanie dokončili. Chýbajúci varovný zvuk v jednej nahrávke navyše nemožno posudzovať bez znalosti miesta priloženia snímača a času do angiografie. Z malého počtu prípadov nemožno odvodiť ani to, že metóda funguje lepšie pri protézach. [1]</p>
<h2>Čo počujeme a čo treba ešte vyšetriť</h2>
<p>Pri fyzikálnom vyšetrení posudzujeme priebeh šelestu nad prístupom, jeho výšku a prítomnosť diastolickej zložky. V oblasti stenózy sa môže objaviť vysoký systolický šelest. Pri palpácii si súčasne všímame charakter pulzácie, stlačiteľnosť prístupu a zmenu hmatného víru. Pri vyšetrení končatiny môžeme zistiť opuch, ktorý zvukový záznam nezachytí. [2]</p>
<p>Ďalšie údaje vznikajú počas dialýzy. Nové ťažkosti pri punkcii, nemožnosť dosiahnuť obvyklý prietok krvi alebo opakované predĺžené krvácanie po vytiahnutí ihiel môžu byť dôvodom na vyšetrenie aj pri nezmenenom šeleste. Práve v tejto situácii má praktický význam údaj o troch nezachytených léziách. Pokojný zvukový záznam by nemal oddialiť objasnenie poruchy funkcie fistuly. [1, 2]</p>
<p>V staršej prospektívnej práci Arifa Asifa a spolupracovníkov vyšetrili 142 po sebe nasledujúcich pacientov odoslaných pre dysfunkciu fistuly. Výsledok fyzikálneho vyšetrenia zaznamenali a uzavreli do obálky ešte pred angiografiou. Zhoda pri stenóze odtoku bola 89,4 % a pri stenóze prítoku 79,6 %. Vyšetrovali už pacientov s podozrením na dysfunkciu a použili celé fyzikálne vyšetrenie. Tieto percentá preto nemožno použiť ako mieru úspešnosti samotnej domácej auskultácie. [3]</p>
<h2>Ako by sa posudzoval opakovaný nález u toho istého človeka</h2>
<p>Pri sledovaní po angioplastike možno porovnávať novú nahrávku so záznamom z obdobia, keď prístup po výkone dobre fungoval. Vtedy nás zaujíma zmena oproti vlastnému východiskovému stavu. Pri hodnotení samostatnej nahrávky od neznámeho pacienta musí posudzovateľ rozhodnúť, či zvuk považuje za podozrivý aj bez tohto porovnania. Obe úlohy môžu byť rozdielne náročné a v ďalšej štúdii by si zaslúžili samostatné hodnotenie.</p>
<p>Pri sérii domácich záznamov môže zdanlivá zmena súvisieť aj s presunom snímača pozdĺž žily alebo so zmenou jeho prítlaku. Preto má zmysel zaznamenať miesto snímania a odlíšiť technicky nehodnotiteľnú nahrávku od hodnotiteľného záznamu bez podozrivej zmeny. Zaradením oboch medzi negatívne výsledky by sa zakryla jedna z možných príčin zlyhania metódy.</p>
<p>Pri výsledkoch uvádzaných za celé sledovanie treba zároveň rozlíšiť počet pacientov, počet nahrávok a počet samostatných epizód restenózy. Opakované upozornenia na tú istú nevyriešenú stenózu nie sú nezávislými úspechmi diagnostiky. Pre pracovníka, ktorý nahrávky kontroluje, však každé z nich znamená ďalšiu prácu. Aj preto by mal budúci výskum okrem presnosti sledovať čas potrebný na vyhodnocovanie a počet neplánovaných vyšetrení.</p>
<h2>Kedy má upozornenie viesť k výkonu</h2>
<p>Odporúčania Kidney Disease Outcomes Quality Initiative (KDOQI) rozlišujú klinické sledovanie prístupu a doplnkové prístrojové vyšetrenia. Pri podozrení na klinicky významnú léziu treba zhodnotiť celý nález a podľa potreby ho overiť zobrazovacou metódou. Preventívna angioplastika stenózy bez zodpovedajúcich klinických prejavov sa rutinne neodporúča. Samostatný zvukový záznam ešte neurčuje miesto ani rozsah potrebného výkonu. [2, 4]</p>
<p>Na posúdenie diagnostickej presnosti navrhujú autori jednotné miesta nahrávania, nezávislé zaslepené hodnotenie dvoma posudzovateľmi, kvantitatívnu analýzu zvuku a vopred určený spôsob overenia nálezu. Pre dialyzačné stredisko zostane aj potom ďalšia otázka. Skráti sa čas od prvých prejavov dysfunkcie po jej objasnenie a ubudne trombóz či neplánovaných zavedení katétra? Na tieto výsledky zatiaľ odpoveď nemáme. [1]</p>
<h2>Literatúra a ďalšie zdroje</h2>
<ol>
<li><small><em>Yongsang Kim, Su Ho Kim, Byeong Uk Jeon, Jung Suk Oh. Patient-Performed Remote Digital Auscultation for Arteriovenous Access Surveillance After Angioplasty: A Prospective Single-Arm Pilot Feasibility Study. Hemodialysis International. 2026, publikované online. <a href="https://doi.org/10.1111/hdi.70163" target="_blank" rel="noopener noreferrer">DOI 10.1111/hdi.70163</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43252477/" target="_blank" rel="noopener noreferrer">PubMed 43252477</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/hdi.70163" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Charmaine E Lok, Thomas S Huber, Timmy Lee, Surendra Shenoy, Alexander S Yevzlin, Kenneth Abreo, Michael Allon, Arif Asif, Brad C Astor, Marc H Glickman, Janet Graham, Louise M Moist, Dheeraj K Rajan, Cynthia Roberts, Tushar J Vachharajani, Rudolph P Valentini, National Kidney Foundation. KDOQI Clinical Practice Guideline for Vascular Access: 2019 Update. American Journal of Kidney Diseases. 2020, 75 (4 Suppl 2), S1 až S164. <a href="https://doi.org/10.1053/j.ajkd.2019.12.001" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2019.12.001</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32778223/" target="_blank" rel="noopener noreferrer">PubMed 32778223</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638619311370" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Arif Asif, Carlos Leon, Luis Carlos Orozco-Vargas, Gururaj Krishnamurthy, Kenneth L Choi, Carlos Mercado, Donna Merrill, Ian Thomas, Loay Salman, Shukhrat Artikov, Jacques J Bourgoignie. Accuracy of physical examination in the detection of arteriovenous fistula stenosis. Clinical Journal of the American Society of Nephrology. 2007, 2 (6), 1191 až 1194. <a href="https://doi.org/10.2215/CJN.02400607" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.02400607</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/17928468/" target="_blank" rel="noopener noreferrer">PubMed 17928468</a> · <a href="https://www.ovid.com/01277230-200711000-00018" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Charmaine E Lok, Dheeraj K Rajan. KDOQI 2019 Vascular Access Guidelines: What Is New. Seminars In Interventional Radiology. 2022, 39 (1), 3 až 8. <a href="https://doi.org/10.1055/s-0041-1740937" target="_blank" rel="noopener noreferrer">DOI 10.1055/s-0041-1740937</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35210726/" target="_blank" rel="noopener noreferrer">PubMed 35210726</a> · <a href="https://www.thieme-connect.de/DOI/DOI?10.1055/s-0041-1740937" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$suppressNewsletter = true;
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'suppress_newsletter' => $suppressNewsletter,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_auskultacia-cievneho-pristupu-po-angioplastike_article',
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
        exit(1);
    }
    foreach ($result['verified_suppressed'] as $verifiedSlug) {
        echo "$verifiedSlug: 0 avíz v oboch frontoch, bez odkazu vo výbere aj v HTML týždenného prehľadu.\n";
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
