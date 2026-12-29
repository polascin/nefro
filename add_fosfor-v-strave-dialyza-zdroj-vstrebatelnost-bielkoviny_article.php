<?php

// Odborný článok: fosfor-v-strave-dialyza-zdroj-vstrebatelnost-bielkoviny
// Ochrana – len admin alebo CLI
if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

// ── Dáta článku ───────────────────────────────────────────────────────────────

$articles = [];

$articles[] = [
    'title'        => 'Fosfor v strave pri dialýze: zdroj, vstrebateľnosť a bielkoviny',
    'slug'         => 'fosfor-v-strave-dialyza-zdroj-vstrebatelnost-bielkoviny',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Obmedzenie fosforu nesmie dialyzovaného pacienta pripraviť o bielkoviny. Viac než tabuľkový obsah rozhoduje, odkiaľ fosfor pochádza: prísady sa vstrebávajú ľahko, fosfor viazaný vo fytátoch horšie. Prehľad dôkazov aj ich rozporov.',
    'content'      => <<<'HTML'
<p>Dialyzovaný pacient počuje dve rady, ktoré si zdanlivo odporujú. Má jesť dostatok bielkovín a zároveň obmedziť fosfor. Keďže bielkovinové potraviny fosfor prirodzene obsahujú, prísne obmedzenie jedného ohrozuje druhé. Adamasco Cupisti v novom prehľade navrhuje prestať hodnotiť iba celkový obsah fosforu a pýtať sa, v akej chemickej forme je, koľko sa z neho vstrebe, koľko bielkovín s ním pacient prijme a ako bola potravina spracovaná [1].</p>
<p>Z prehľadu sme mali k dispozícii abstrakt. Tvrdenia preto overujeme na pôvodných štúdiách a upozorňujeme na miesta, kde sa ich výsledky rozchádzajú.</p>
<figure>
<a href="img/fosfor-v-strave-dialyza-zdroj-vstrebatelnost-bielkoviny.webp" rel="noopener noreferrer" target="_blank"><img src="img/fosfor-v-strave-dialyza-zdroj-vstrebatelnost-bielkoviny.webp" alt="Strukoviny, orechy, celozrnný chlieb, vajce a ryba na jednej strane stola, spracované mäso a kolový nápoj v tieni na druhej strane" width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna: rovnaké množstvo fosforu z rôznych potravín neznamená rovnakú záťaž pre dialyzovaného pacienta.</figcaption>
</figure>
<h2>Tri zdroje fosforu, tri rôzne záťaže</h2>
<p>Fosfor v strave pochádza zo živočíšnych potravín, z rastlinných potravín a z fosfátových prísad. V živočíšnych potravinách je viazaný najmä v organických zlúčeninách, ktoré tráviace enzýmy štiepia pomerne dobre. V strukovinách, orechoch a celozrnných obilninách je jeho veľká časť uložená vo fytátoch a človek ich štiepi len obmedzene. Anorganické fosfáty pridávané do potravín pri spracovaní štiepenie nepotrebujú a vstrebávajú sa najľahšie.</p>
<p>Klinický význam tohto rozdielu ukázala malá skrížená štúdia deviatich pacientov s chronickou chorobou obličiek (CKD) a priemernou odhadovanou glomerulovou filtráciou 32 ml/min. Týždeň vegetariánskej stravy viedol pri porovnateľnom zložení živín k nižšej fosfatémii a nižšej koncentrácii fibroblastového rastového faktora 23 ako týždeň stravy s mäsom [2]. Pacienti neboli dialyzovaní, sledovanie bolo krátke a súbor veľmi malý. Štúdia teda dokazuje biologický princíp, nie dlhodobý prínos rastlinnej stravy pri dialýze.</p>
<h2>Prísady: miesto, kde má edukácia najlepšiu oporu</h2>
<p>Najsilnejší klinický argument pochádza z randomizovaného skúšania v 14 hemodialyzačných strediskách v Ohiu. Pacienti s fosfatémiou nad 5,5 mg/dl (1,78 mmol/l) dostali buď edukáciu, ako sa pri nákupe a v rýchlom občerstvení vyhnúť fosfátovým prísadám, alebo bežnú starostlivosť. Po troch mesiacoch bol pokles fosfatémie v intervenčnej skupine väčší o 0,6 mg/dl (asi 0,19 mmol/l; 95 % IS 0,1 až 1,0 mg/dl) [3].</p>
<p>Pozoruhodné je, že sa pritom významne nezlepšilo skóre vedomostí o potravinách. Zlepšilo sa čítanie zloženia na obale. Pomohla teda konkrétna zručnosť, nie ďalšia prednáška o fosfore. Skúšanie hodnotilo fosfatémiu, nie prežívanie ani kardiovaskulárne príhody, a pochádza z roku 2007, keď sa ponuka potravín líšila od dnešnej.</p>
<p>Etiketa má svoje hranice. Prítomnosť prísady možno zistiť zo zloženia, výrobca však spravidla neuvádza množstvo fosforu ani to, aká časť pochádza z prísad [1]. Na slovenských obaloch sú fosfáty zvyčajne uvedené názvom alebo číslom E, najmä E 338 až E 341, E 343 a E 450 až E 452. Podrobnejšie sa tejto otázke venuje samostatný článok o <a href="article.php?slug=fosfatove-prisady-skutocny-prijem-hyperfosfatemia">meraní skutočného príjmu fosforu z prísad</a>.</p>
<h2>Musia strukoviny a orechy zo stola?</h2>
<p>Tradičná nízkofosforová strava vylučuje strukoviny, orechy a celozrnné výrobky, lebo majú v tabuľkách vysoký obsah fosforu. Írske multicentrické pilotné skúšanie túto zásadu spochybnilo. Randomizovalo 74 hemodialyzovaných pacientov s hyperfosfatémiou na štandardnú alebo upravenú stravu. Upravená povoľovala časť strukovín a orechov, viac celozrnných výrobkov a dôraznejšie obmedzovala prísady [4].</p>
<p>Po mesiaci sa zmena fosfatémie ani kaliémie medzi skupinami významne nelíšila. Pacienti s upravenou stravou prijali viac fosforu viazaného vo fytátoch a viac vlákniny a častejšie hlásili zvýšenie počtu stolíc. Neznamená to, že sú obe stravy preukázateľne rovnocenné. Išlo o pilotné skúšanie trvajúce mesiac a na dôkaz rovnocennosti by bol potrebný väčší súbor. Je to však dostatočný dôvod nezakazovať tieto potraviny automaticky a posúdiť ich podľa kaliémie, chuti do jedla a celkovej stravy.</p>
<h2>Fosfor a bielkoviny sa nedajú oddeliť</h2>
<p>Pomer fosforu k bielkovinám vyjadruje, koľko miligramov fosforu pacient prijme s jedným gramom bielkovín. Praktická výhoda je zrejmá: dve potraviny s rovnakým obsahom fosforu môžu dodať veľmi rozdielne množstvo bielkovín. Vaječný bielok má pomer priaznivý, tavený syr s fosfátovými soľami nepriaznivý.</p>
<p>Údaje o prežívaní však nie sú jednoznačné a treba ich uviesť obe:</p>
<div class="table-responsive" role="region" aria-label="Protichodné kohorty o príjme fosforu a mortalite" tabindex="0">
<table>
<thead><tr><th scope="col">Kohorta</th><th scope="col">Zistenie</th></tr></thead>
<tbody>
<tr><th scope="row">224 hemodialyzovaných pacientov, sledovanie do 5 rokov</th><td>Najvyšší tercil príjmu fosforu mal vyššiu mortalitu ako najnižší (HR 2,37). Pri pomere fosforu k bielkovinám aspoň 16 mg/g bolo HR 1,99 oproti pásmu 12 až menej ako 14 mg/g. [5]</td></tr>
<tr><th scope="row">415 hemodialyzovaných pacientov</th><td>Vyššiu mortalitu mal naopak najnižší tercil príjmu fosforu (HR 3,33; 95 % IS 1,75 až 6,33) a najnižší tercil pomeru fosforu k bielkovinám (HR 1,67; 95 % IS 1,02 až 2,74). [6]</td></tr>
</tbody>
</table>
</div>
<p>Ako môžu dve podobné kohorty ukázať opak? Obe odhadovali príjem z dotazníka o frekvencii konzumácie potravín, ktorý prísady zachytáva slabo. Nízky príjem fosforu môže byť dôsledkom nechutenstva, zápalu a podvýživy, ktoré samy zvyšujú riziko smrti. Štatistická úprava taký vplyv úplne neodstráni. Žiadna z kohort preto nedokazuje, že zmena príjmu fosforu predĺži alebo skráti život. Spolu však varujú pred predstavou, že čím menej fosforu, tým lepšie.</p>
<p>Odporúčania KDOQI pre výživu z roku 2020 sa venujú bielkovinám, energii aj elektrolytom v jednom rámci [7]. Tak by mala vyzerať aj konzultácia. Obmedzenie fosforu, ktoré vedie k chudnutiu a poklesu svalovej hmoty, je neúspech, aj keď laboratórny výsledok vyzerá lepšie.</p>
<h2>Fosfor, ktorý nie je v jedle</h2>
<p>Cupisti medzi zdroje zaraďuje aj lieky, výživové doplnky a nealkoholické nápoje [1]. Pri liekoch existujú merania. V kanadskom stredisku obsahovalo fosfátovú soľ 11 % posudzovaných liekových foriem a aspoň jeden taký liek užívalo 30 % zo 101 hemodialyzovaných pacientov. Medián záťaže bol 111 mg denne [8]. Americká práca našla významné množstvo fosfátu v niektorých prípravkoch s amlodipínom, lizinoprilom, paroxetínom a bisoprololom [9].</p>
<p>Zoznam z inej krajiny sa nedá prevziať. Pomocné látky sa líšia podľa výrobcu a menia sa. Rozhoduje aktuálny súhrn charakteristických vlastností konkrétneho lieku, časť 6.1, ktorá však množstvo fosfátu spravidla neuvádza. Pri pacientovi s nevysvetlenou hyperfosfatémiou a dlhým zoznamom liekov stojí táto kontrola za niekoľko minút. Liek s preukázaným prínosom pre ňu nevysadzujeme, ak existuje vhodná alternatíva bez fosfátovej pomocnej látky, možno ho zameniť.</p>
<h2>Koľko fosforu sa skutočne vstrebe</h2>
<p>Odporúčania pracujú s príjmom, telo však reaguje na vstrebané množstvo. Podiel vstrebaného fosforu kolíše približne od 40 do 80 % a závisí od chemickej formy, od prítomnosti vitamínu D, od užívania viazačov a od toho, či sa viazač podal s jedlom, ktoré fosfor skutočne obsahovalo.</p>
<p>Z toho vyplýva niekoľko praktických dôsledkov. Viazač podaný pred jedlom bez bielkovín nemá čo viazať. Liečba aktívnym vitamínom D zvyšuje vstrebávanie fosforu aj vápnika, preto sa pri jej zavedení môže fosfatémia zvýšiť bez akejkoľvek zmeny stravy. A pri pochybnosti, či pacient dodržiava liečbu, je výpovednejšia otázka, kedy presne viazač užíva, než otázka, či ho užíva.</p>
<p>Pri pokročilej chorobe obličiek bez dialýzy navyše udržiava normálnu fosfatémiu zvýšené vylučovanie fosfátu močom, ktoré riadia fibroblastový rastový faktor 23 a parathormón. Normálna fosfatémia preto nemusí znamenať vyrovnanú bilanciu, len to, že ju organizmus zatiaľ udrží za cenu hormonálnej odpovede [2].</p>
<h2>Varenie a úprava jedla</h2>
<p>Obsah fosforu sa dá znížiť aj spôsobom prípravy. Varenie vo väčšom množstve vody znižuje obsah fosforu aj draslíka, lebo časť prechádza do vývaru, ktorý sa zleje. Platí to pre zemiaky, strukoviny aj mäso. Zároveň však klesá obsah niektorých vitamínov, preto nemá zmysel takto upravovať všetko.</p>
<p>Namáčanie strukovín pred varením a zlievanie vody tiež obsah znižuje. Naopak, priemyselné spracovanie obsah spravidla zvyšuje: mäsové výrobky s prísadami, tavené syry, instantné polievky, pekárske zmesi a nápoje typu koly. Fosforová pyramída zoraďuje potraviny práve podľa tejto logiky a varenie vo vode uvádza ako odporúčaný postup [10].</p>
<h2>Ako viesť rozhovor</h2>
<p>Skupina, ku ktorej patrí aj Cupisti, vytvorila už v roku 2015 fosforovú pyramídu. Potraviny zoraďuje do šiestich poschodí podľa obsahu fosforu, pomeru k bielkovinám a vstrebateľnosti a odporúča uprednostniť rastlinné zdroje, varenie vo vode a potraviny bez prísad [10]. Je to edukačná pomôcka založená na literatúre, nie intervencia overená na klinických výsledkoch.</p>
<p>Na prvú konzultáciu stačí niekoľko otázok:</p>
<ol>
<li>Čo pacient zjedol včera a predvčerom? Konkrétne jedlá povedia viac ako otázka, či dodržiava diétu.</li>
<li>Koľko z toho tvorili údeniny, tavené syry, polotovary, instantné výrobky a kolové nápoje?</li>
<li>Je dostatok bielkovín? Nechudne, neklesá sila stisku ruky, má chuť do jedla?</li>
<li>Užíva viazače s jedlom, ktoré fosfor skutočne obsahuje?</li>
<li>Ktoré lieky a doplnky užíva a aké majú pomocné látky?</li>
<li>Absolvuje celý predpísaný čas dialýzy?</li>
</ol>
<p>Jedna zmena, ktorú pacient zvládne, má väčšiu cenu ako dvojstranový zoznam zákazov. Zvyčajne je ňou náhrada spracovaných výrobkov čerstvými, pri ktorej príjem bielkovín neklesne.</p>
<h2>Čo zostáva neisté</h2>
<p>Chýba veľké randomizované skúšanie, ktoré by overilo vplyv kvality fosforu v strave na mortalitu, kardiovaskulárne príhody alebo zlomeniny dialyzovaných pacientov. Podiel vstrebaného fosforu kolíše podľa jedla, spracovania, liečby vitamínom D aj užívania viazačov. Databázy zloženia potravín sa zlepšujú, prísady však zachytávajú neúplne. Rastlinná strava môže zvýšiť príjem draslíka, preto pri jej rozširovaní treba sledovať kaliémiu.</p>
<h2>Záver</h2>
<p>Pri dialýze nemá zmysel bojovať s fosforom ako s jediným číslom. Najväčší význam má obmedziť fosfátové prísady, zachovať príjem bielkovín a nevyradiť paušálne strukoviny, orechy a celozrnné výrobky. Strava pritom rieši len jednu stranu bilancie. Druhou je <a href="article.php?slug=odstranovanie-fosfatov-pri-dialyze">odstraňovanie fosfátov dialýzou</a>.</p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=fosfatove-prisady-skutocny-prijem-hyperfosfatemia">Fosfátové prísady v potravinách a meranie skutočného príjmu fosforu</a></li>
<li><a href="article.php?slug=draslik-fosfor-pridavne-latky-ckd">Draslík, fosfor a prídavné látky pri CKD</a></li>
</ul>
<h2>Zdroje</h2>
<ol>
<li><small><em>Adamasco Cupisti. Approaches to Phosphorus Nutritional Management in Dialysis. Hemodialysis international. International Symposium on Home Hemodialysis. 2026. <a href="https://doi.org/10.1111/hdi.70153" target="_blank" rel="noopener noreferrer">DOI 10.1111/hdi.70153</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43231031/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Sharon M Moe, Miriam P Zidehsarai, Mary A Chambers, Lisa A Jackman, J Scott Radcliffe, Laurie L Trevino, Susan E Donahue, John R Asplin. Vegetarian compared with meat dietary protein source and phosphorus homeostasis in chronic kidney disease. Clinical journal of the American Society of Nephrology. 2011, 6(2), 257-64. <a href="https://doi.org/10.2215/CJN.05040610" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.05040610</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/21183586/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC3052214/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Catherine Sullivan, Srilekha S Sayre, Janeen B Leon, Rhoderick Machekano, Thomas E Love, David Porter, Marquisha Marbury, Ashwini R Sehgal. Effect of food additives on hyperphosphatemia among patients with end-stage renal disease: a randomized controlled trial. JAMA. 2009, 301(6), 629-35. <a href="https://doi.org/10.1001/jama.2009.96" target="_blank" rel="noopener noreferrer">DOI 10.1001/jama.2009.96</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/19211470/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Fiona N Byrne, Barbara A Gillman, Mairead Kiely, Brendan Palmer, Frances Shiely, Patricia M Kearney, Joyce Earlie, Maria B Bowles, Fiona M Keohane, Pauline P Connolly, Sarah Wade, Theresa A Rennick, Bernice L Moore, Oonagh N Smith, Celene M Sands, Orla Slevin, Denise C McCarthy, Karina M Brennan, Halóg Mellett, Darren Dahly, Eoin Bergin, Liam F Casserly, Peter J Conlon, Kieran Hannan, John Holian, David W Lappin, Yvonne M O'Meara, George J Mellotte, Donal Reddan, Alan Watson, Joseph Eustace. Pilot Randomized Controlled Trial of a Standard Versus a Modified Low-Phosphorus Diet in Hemodialysis Patients. Kidney international reports. 2020, 5(11), 1945-1955. <a href="https://doi.org/10.1016/j.ekir.2020.08.008" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2020.08.008</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33163715/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC7609990/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Nazanin Noori, Kamyar Kalantar-Zadeh, Csaba P Kovesdy, Rachelle Bross, Debbie Benner, Joel D Kopple. Association of dietary phosphorus intake and phosphorus to protein ratio with mortality in hemodialysis patients. Clinical journal of the American Society of Nephrology. 2010, 5(4), 683-92. <a href="https://doi.org/10.2215/CJN.08601209" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.08601209</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/20185606/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC2849686/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Amanda R Brown-Tortorici, Yoko Narasaki, Amy S You, Keith C Norris, Elani Streja, Rene Amel Peralta, Yalitzi Guerrero, Andrea Daza, Ria Arora, Robin Lo, Tracy Nakata, Danh V Nguyen, Kamyar Kalantar-Zadeh, Connie M Rhee. The Interplay between Dietary Phosphorous, Protein Intake, and Mortality in a Prospective Hemodialysis Cohort. Nutrients. 2022, 14(15), 3070. <a href="https://doi.org/10.3390/nu14153070" target="_blank" rel="noopener noreferrer">DOI 10.3390/nu14153070</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35893923/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC9330827/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>T Alp Ikizler, Jerrilynn D Burrowes, Laura D Byham-Gray, Katrina L Campbell, Juan-Jesus Carrero, Winnie Chan, Denis Fouque, Allon N Friedman, Sana Ghaddar, D Jordi Goldstein-Fuchs, George A Kaysen, Joel D Kopple, Daniel Teta, Angela Yee-Moon Wang, Lilian Cuppari. KDOQI Clinical Practice Guideline for Nutrition in CKD: 2020 Update. American journal of kidney diseases. 2020, 76(3 Suppl 1), S1-S107. <a href="https://doi.org/10.1053/j.ajkd.2020.05.006" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2020.05.006</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32829751/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Seana M L Nelson, Samantha R S Sarabia, Erin Christilaw, Emilie C Ward, Stephanie K Lynch, Michael A Adams, Rachel M Holden. Phosphate-Containing Prescription Medications Contribute to the Daily Phosphate Intake in a Third of Hemodialysis Patients. Journal of renal nutrition. 2017, 27(2), 91-96. <a href="https://doi.org/10.1053/j.jrn.2016.09.007" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.jrn.2016.09.007</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/27814946/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Richard A Sherman, Supriya Ravella, Toros Kapoian. The Phosphate Content of Prescription Medication: A New Consideration. Therapeutic innovation &amp; regulatory science. 2015, 49(6), 886-889. <a href="https://doi.org/10.1177/2168479015592194" target="_blank" rel="noopener noreferrer">DOI 10.1177/2168479015592194</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30222371/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Claudia D'Alessandro, Giorgina B Piccoli, Adamasco Cupisti. The "phosphorus pyramid": a visual tool for dietary phosphate management in dialysis and CKD patients. BMC nephrology. 2015, 16, 9. <a href="https://doi.org/10.1186/1471-2369-16-9" target="_blank" rel="noopener noreferrer">DOI 10.1186/1471-2369-16-9</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/25603926/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC4361095/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
</ol>
HTML,
];

// ── Vkladanie do databázy ──────────────────────────────────────────────────────

// POZOR: každý vložený článok zaradí samostatné avízo pre KAŽDÉHO odberateľa.
// Pri dávke N článkov to znamená N × počet odberateľov e-mailov naraz
// (2026-09-09: 12 článkov = 144 e-mailov). Preto je predvolená hodnota `false`.
// Na `true` prepni vedome — pri jednom článku, ktorý má ísť do newslettera.
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_fosfor-v-strave-dialyza-zdroj-vstrebatelnost-bielkoviny_article',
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
