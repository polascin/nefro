<?php
/**
 * add_TEMPLATE_article.php
 * ════════════════════════════════════════════════════════════════════════════
 * ŠABLÓNA pre vkladanie nového článku.
 * Postup:
 *   1. Skopíruj tento súbor ako  add_<slug>_article.php
 *   2. Vyplň všetky sekcie označené  ← VYPLNIŤ
 *   3. git add + git commit  →  deploy hook automaticky nahrá súbor na server
 *   4. Spusti cez SSH:
 *      ssh -i "$HOME/.ssh/nefro_deploy" -p 26650 \
 *          uid58858@shell.r1.websupport.sk \
 *          "php /data/8/6/868f981d-e598-4e71-b7f5-246f2e180cef/polascin.net/sub/nefro/add_<slug>_article.php"
 * ════════════════════════════════════════════════════════════════════════════
 *
 * PRAVIDLÁ PRE OBSAH:
 *   • title    – čistý text, bez HTML; zobrazí sa ako <h1> na stránke článku
 *   • slug     – len [a-z0-9-], max 80 znakov; musí byť unikátny v DB
 *                Diakritika → ASCII: á→a, č→c, š→s, ž→z, ľ→l, ô→o, ú→u …
 *   • excerpt  – 1–2 vety (max ~300 znakov), čistý text; zobrazuje sa v zozname
 *   • content  – HTML; NESMIE začínať <h2> zhodným s titulom (duplikát)
 *                Nadpisy sekcií → <h2>…</h2>
 *                Zoznam        → <ul>/<ol> + <li>
 *                Tučné         → <strong>, kurzíva → <em>
 *                Externé linky → <a href="…" target="_blank" rel="noopener noreferrer">
 *                Tabuľka       → <th scope="col"> v <thead>, <th scope="row">
 *                                v <tbody>; CELÚ <table> obaľ do
 *                                <div class="table-responsive" role="region"
 *                                     aria-label="…" tabindex="0">
 *                                (bez wrapperu široká tabuľka rozbije mobil)
 *                Záver (zdroj) → <hr><p><em>Zdroj: …</em></p>
 *   • is_top   – 0 = bežný článok, 1 = odporúčaný (zobrazí sa vo featured sekcii)
 *   • author   – autor projektu (predvolene 'MUDr. Ľubomír Polaščín').
 *
 *   ⚠ PÔVODNÍ AUTORI ZDROJA (widget „Zúčastnení autori“ + filter ?autor=):
 *      Pole `author` je VŽDY len autor projektu, preto sa pôvodní autori
 *      zdrojového článku k autorom NEpridajú automaticky. Ak je článok
 *      slovenským spracovaním KONKRÉTNEHO zdrojového článku, doplň jeho
 *      pôvodných autorov do  source_authors.php  (mapa slug → [mená]) — tá je
 *      autoritatívna a zobrazí ich vo widgete aj vo filtri.
 *      • Mená zháňaj len z otvorených bibliografických API (Crossref/PubMed/
 *        eutils) alebo verejných tlačových správ — NIE obchádzaním paywallu.
 *      • Notácia „Meno Priezvisko“ (kvôli agregácii naprieč článkami).
 *      • Bez mapy funguje len obmedzený fallback: prvý autor z „Zdroj:“ v obsahu
 *        (značka musí byť presne „Zdroj:“, nie zoznam „Zdroje“).
 */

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

$articles = [[
    'title' => 'Protidoštičková liečba a trombóza arteriovenóznej fistuly: metaanalýza randomizovaných štúdií',
    'slug' => 'protidostickova-liecba-tromboza-fistuly',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Metaanalýza 11 randomizovaných štúdií s 2 110 účastníkmi uvádza, že protidoštičková liečba znižuje trombózu arteriovenóznej fistuly približne na polovicu. Z randomizovaných štúdií však nevyplýva, že by sa fistula častejšie stala použiteľnou na dialýzu, a vplyv na krvácanie zostáva neistý.',
    'content' => <<<'HTML'
<p>Nová metaanalýza randomizovaných štúdií v časopise Journal of Vascular Access uvádza, že protidoštičková liečba znižuje riziko trombózy arteriovenóznej fistuly približne na polovicu (relatívne riziko 0,52; 95 % interval spoľahlivosti 0,37 až 0,73; 11 štúdií, 2 110 účastníkov) [1]. Výsledok zodpovedá starším súhrnom. Ani táto práca však neodpovedá na dve otázky, ktoré sú pre rozhodovanie podstatné: či sa fistula s protidoštičkovou liečbou častejšie stane použiteľnou na dialýzu a o koľko sa zvýši krvácanie. Článok preto novú metaanalýzu zasadzuje do celého doterajšieho dôkazového základu.</p>
<figure><img src="img/protidostickova-liecba-tromboza-fistuly.png" width="1920" height="1200" alt="Schematické znázornenie krvných doštičiek."></figure>

<h2>Prečo na tejto otázke záleží</h2>
<p>Arteriovenózna fistula je preferovaný cievny prístup, jej využitie však obmedzuje včasné zlyhanie, či už trombózou, alebo nedostatočným dozretím. Autori metaanalýzy upozorňujú, že súčasné odporúčania dávajú k farmakologickej prevencii trombózy len obmedzené odporúčania pre nedostatok dôkazov [1]. Pri pacientoch s pokročilou chronickou chorobou obličiek a pri pacientoch liečených dialýzou je zároveň zvýšené riziko krvácania, takže prínos protidoštičkovej liečby nemožno posudzovať len podľa výskytu trombózy.</p>
<p>Pre výklad výsledkov je dôležité rozlíšiť dva spôsoby zlyhania. Včasná trombóza je náhla udalosť, pri ktorej sa uplatňuje aj aktivácia krvných doštičiek. Nedozretie fistuly sa vyvíja pomalšie a súvisí najmä so zúžením v oblasti anastomózy a s nedostatočným rozšírením žily, teda s procesmi, na ktoré protidoštičkové lieky pravdepodobne priamo nepôsobia. Toto rozlíšenie je redakčnou interpretáciou, nie výsledkom citovaných štúdií. Pomáha však pochopiť, prečo menej trombóz nemusí znamenať viac fistúl použiteľných na dialýzu.</p>

<h2>Ako bola metaanalýza urobená</h2>
<p>Autori prehľadali databázy PubMed, Scopus a Cochrane do decembra 2025 podľa metodiky PRISMA. Protidoštičkovú liečbu hodnotili v 11 randomizovaných štúdiách s 2 110 účastníkmi. Antikoaguláciu, prevažne intraoperačne podaný heparín, hodnotili v štyroch štúdiách s 520 účastníkmi [1].</p>

<h2>Výsledky</h2>
<ul>
  <li><strong>Protidoštičková liečba:</strong> relatívne riziko trombózy 0,52 (95 % CI 0,37 až 0,73). Podľa autorov bol účinok konzistentný v rôznych obdobiach sledovania.</li>
  <li><strong>Antikoagulácia:</strong> relatívne riziko trombózy 0,37 (95 % CI 0,22 až 0,63), išlo však o krátkodobý účinok podporený len obmedzenými dôkazmi.</li>
</ul>
<p>Autori z toho vyvodzujú, že protidoštičková liečba prináša stálejší dlhodobý prínos, kým antikoaguláciu treba vykladať opatrne, a navrhujú prevenciu prispôsobiť obdobiu po založení fistuly. Abstrakt neuvádza absolútne riziká, heterogenitu, výsledky pre jednotlivé lieky, riziko skreslenia, krvácanie ani dozretie fistuly.</p>

<h2>Kľúčové randomizované štúdie</h2>
<p>Najväčšia samostatná randomizovaná štúdia, Dialysis Access Consortium, zaradila 877 pacientov, ktorí dostávali klopidogrel (úvodná dávka 300 mg, potom 75 mg denne) alebo placebo počas 6 týždňov od založenia fistuly [2]. Trombóza fistuly po 6 týždňoch sa vyskytla u 12,2 % pacientov s klopidogrelom a u 19,5 % s placebom (relatívne riziko 0,63; 95 % CI 0,46 až 0,97). Podiel fistúl, ktoré sa nestali použiteľnými na dialýzu, sa však nelíšil: 61,8 % oproti 59,5 % (relatívne riziko 1,05; 95 % CI 0,94 až 1,17). Absolútny rozdiel v trombóze bol 7,3 percentuálneho bodu, čo zodpovedá približne 14 pacientom liečeným 6 týždňov na zabránenie jednej včasnej trombóze. Tento prepočet je redakčný.</p>
<p>Klopidogrel hodnotili aj dve menšie randomizované štúdie. Systematický prehľad, ktorý ich spracoval spolu so štúdiou Dialysis Access Consortium, uvádza, že všetky tri naznačili menej primárnych zlyhaní fistuly bez rozdielu vo výskyte krvácania [8]. Štúdie sa však výrazne líšili: jedna zaradila len pacientov s diabetom a klopidogrel kombinovala s ďalším liekom, dve začínali liečbu 7 až 10 dní pred operáciou, štúdia Dialysis Access Consortium deň po nej, a líšila sa aj dĺžka liečby a čas hodnotenia.</p>
<p>V štúdii FAVOURED dostávala podskupina 406 pacientov aspirín 100 mg denne alebo placebo od dňa pred operáciou počas 12 týždňov [3]. Zlyhanie fistuly do 12 mesiacov, definované ako trombóza, opustenie fistuly alebo neúspešná kanylácia, sa vyskytlo u 45 % pacientov s aspirínom a u 43 % s placebom (relatívne riziko 1,05; 95 % CI 0,84 až 1,31). Aspirín teda neovplyvnil výsledok, ktorý je pre pacienta najdôležitejší, teda použiteľnú fistulu.</p>
<p>Pri syntetických štepoch je situácia iná. V štúdii s 649 pacientmi s novým štepom zvýšila kombinácia dipyridamolu s predĺženým uvoľňovaním (200 mg) a aspirínu (25 mg) dvakrát denne podiel štepov priechodných bez trombózy a bez intervencie po 1 roku z 23 % na 28 % (pomer rizík 0,82; 95 % CI 0,68 až 0,98) [9]. Kumulatívne zlyhanie štepu, úmrtnosť ani závažné nežiaduce udalosti vrátane krvácania sa nelíšili. Výsledok sa na natívne fistuly nedá preniesť, ilustruje však, že aj pri štepe je prínos protidoštičkovej liečby skromný.</p>

<h2>Čo ukazujú súhrny dôkazov</h2>
<p>Novú metaanalýzu treba čítať spolu so staršími prehľadmi. Tie čerpajú z veľkej časti z tých istých štúdií, preto ich zhoda nie je nezávislým potvrdením, ukazuje však, ako výsledok závisí od spôsobu spracovania.</p>
<div class="table-responsive" role="region" aria-label="Systematické prehľady protidoštičkovej liečby pri cievnom prístupe" tabindex="0">
<table>
  <thead>
    <tr><th scope="col">Prehľad</th><th scope="col">Štúdie a účastníci</th><th scope="col">Trombóza alebo priechodnosť</th><th scope="col">Dozretie a použiteľnosť</th><th scope="col">Krvácanie</th></tr>
  </thead>
  <tbody>
    <tr><th scope="row">Palmer 2013 [4]</th><td>21 štúdií, 4 826 účastníkov</td><td>zlyhanie fistuly RR 0,49 (0,30 až 0,81), 6 štúdií</td><td>neistý účinok</td><td>neistý účinok na veľké krvácanie</td></tr>
    <tr><th scope="row">Tanner a da Silva 2016 [5]</th><td>15 štúdií, 2 230 účastníkov</td><td>prínos len pri tiklopidíne</td><td>neuvádza</td><td>warfarín zvýšil počet komplikácií</td></tr>
    <tr><th scope="row">Cochrane 2021 [6]</th><td>13 štúdií, 2 080 účastníkov</td><td>tiklopidín OR 0,45 (0,25 až 0,82); klopidogrel OR 0,40 (0,13 až 1,19); aspirín OR 0,40 (0,07 až 2,25)</td><td>neuvádza</td><td>štúdia s warfarínom ukončená pre veľké krvácania</td></tr>
    <tr><th scope="row">Pouliopoulou 2026 [7]</th><td>12 štúdií, 2 491 účastníkov</td><td>primárna priechodnosť OR 2,28 (1,42 až 3,65)</td><td>dozretie OR 1,58 (0,81 až 3,09); opustenie RR 0,93 (0,58 až 1,50)</td><td>RR 1,18 (0,77 až 1,81)</td></tr>
    <tr><th scope="row">Andhika 2026 [1]</th><td>11 štúdií, 2 110 účastníkov</td><td>trombóza RR 0,52 (0,37 až 0,73)</td><td>neuvádza</td><td>neuvádza</td></tr>
  </tbody>
</table>
</div>
<p><small>Údaje z abstraktov citovaných prác. Pri priechodnosti a dozretí znamená pomer šancí nad 1 priaznivý účinok, pri trombóze, zlyhaní a krvácaní hodnota pod 1. Cochranovský prehľad zahŕňa fistuly aj štepy.</small></p>
<p>Najpodrobnejší obraz dáva najnovšia metaanalýza Pouliopoulovej a spolupracovníkov, ktorá v abstrakte uvádza číselné odhady aj pre dozretie, opustenie fistuly a krvácanie [7]. Protidoštičková liečba v nej zlepšila primárnu priechodnosť, dozretie ani opustenie fistuly sa však štatisticky významne nezmenili. Pri rozdelení podľa liekov nemal aspirín 100 mg denne žiadny účinok (OR 1,08; 95 % CI 0,76 až 1,54), klopidogrel 75 mg denne mal hraničný (OR 2,16; 95 % CI 0,95 až 4,91) a výrazný účinok mal len tiklopidín (OR 3,48; 95 % CI 1,46 až 8,26). Autori z toho usudzujú, že prínos nesú najmä antagonisty receptora pre adenozíndifosfát. Krvácanie sa medzi skupinami štatisticky významne nelíšilo, interval spoľahlivosti však pripúšťa aj zvýšenie približne o štyri pätiny.</p>
<p>Prehľad prehľadov z roku 2026, ktorý zhrnul 22 systematických prehľadov so 136 randomizovanými štúdiami, zaradil protidoštičkovú liečbu medzi intervencie, ktoré predlžujú primárnu priechodnosť fistuly, s odhadom účinku 0,54, ale len s úrovňou dôkazov označenou ako sugestívna [11].</p>

<h2>Ako výsledky spolu súvisia</h2>
<p>Pokles trombózy je naprieč prácami pomerne konzistentný a nová metaanalýza ho potvrdzuje na väčšom počte štúdií. Trombóza je však len jednou z ciest k zlyhaniu fistuly. V štúdii s klopidogrelom sa menej trombóz nepremietlo do vyššieho podielu fistúl použiteľných na dialýzu, v štúdii FAVOURED aspirín nezlepšil zložený ukazovateľ zlyhania a ani najnovšia metaanalýza s údajmi o dozretí nepreukázala štatisticky významný rozdiel [2, 3, 7].</p>
<p>Rozdiely medzi prehľadmi majú tri hlavné zdroje. Prvým je spájanie liekov: keď sa tiklopidín, klopidogrel a aspirín spoja do jednej skupiny, účinok býva významný, pri samostatnom hodnotení sa často stráca a najsilnejší signál pochádza z tiklopidínu, staršej tienopyridínovej látky [5, 6, 7]. Druhým sú odlišné definície výsledkov, od trombózy po 4 týždňoch po zložené zlyhanie po roku. Tretím je kvalita štúdií: väčšina je malá, staršia a podľa prehľadov má nejasné alebo vysoké riziko skreslenia [4, 6].</p>
<p>Odhad pre antikoaguláciu vychádza zo štyroch štúdií, týka sa najmä heparínu podaného počas operácie a nevzťahuje sa na dlhodobú perorálnu antikoaguláciu. Jediná dostupná štúdia s warfarínom vyznela nepriaznivo a bola predčasne ukončená pre veľké krvácania [5, 6].</p>

<h2>Krvácanie</h2>
<p>Údaje o krvácaní zo štúdií cievneho prístupu sú obmedzené. Štúdie s klopidogrelom ani metaanalýza Pouliopoulovej a spolupracovníkov nepreukázali štatisticky významný rozdiel [7, 8], v štúdii s dipyridamolom a aspirínom pri štepoch sa závažné nežiaduce udalosti vrátane krvácania nelíšili [9]. Krátke trvanie liečby a malé súbory však na vylúčenie klinicky významného zvýšenia nestačia. Širší kontext dáva metaanalýza protidoštičkovej liečby pri chronickej chorobe obličiek: u pacientov so stabilným ochorením alebo bez kardiovaskulárneho ochorenia antiagreganciá predchádzali infarktu myokardu, ich vplyv na mortalitu bol neistý a zvyšovali menšie krvácania. Pri akútnom koronárnom syndróme zvyšovala pridaná protidoštičková liečba závažné krvácanie. Kvalita dôkazov bola prevažne nízka [10].</p>

<h2>Čo z toho vyplýva pre prax</h2>
<p>Nasledujúce body sú redakčnou interpretáciou, nie odporúčaním odbornej spoločnosti.</p>
<ul>
  <li>Pacient, ktorý už užíva protidoštičkový liek z kardiovaskulárnej indikácie, nemá dôvod ho po založení fistuly vysadiť, dostupné dôkazy naznačujú skôr menej trombóz. O prípadnom prerušení pre riziko operačného krvácania rozhoduje chirurg.</li>
  <li>Pri pacientovi bez inej indikácie možno krátkodobú protidoštičkovú liečbu po založení fistuly zvážiť individuálne. Najlepšie doložený je šesťtýždňový klopidogrel, ktorý znížil včasnú trombózu, no nezvýšil podiel použiteľných fistúl. Dávkovanie zo štúdie je protokolom štúdie, nie všeobecným odporúčaním.</li>
  <li>Aspirín samotný na zlepšenie výsledku fistuly randomizované štúdie nepodporujú [3, 7].</li>
  <li>Dlhodobá perorálna antikoagulácia nemá v prevencii zlyhania fistuly oporu a jediná štúdia s warfarínom vyznela nepriaznivo [5, 6].</li>
  <li>Pri vysokom riziku krvácania, napríklad pri súčasnej antikoagulácii alebo nedávnom krvácaní, chýbajú spoľahlivé údaje o tom, o koľko sa krvácanie zvýši. Prínos v podobe menšieho počtu trombóz je preto potrebné vážiť s pacientom.</li>
  <li>Protidoštičková liečba nenahrádza chirurgickú techniku, predoperačné vyšetrenie ciev ani sledovanie dozrievania fistuly.</li>
</ul>

<h2>Otvorené otázky</h2>
<p>Chýba dostatočne veľká randomizovaná štúdia, ktorá by mala ako primárny ukazovateľ použiteľnosť fistuly na dialýzu a zároveň systematicky sledovala krvácanie. Nevieme, či má zmysel liečbu začať pred operáciou, ani aká dĺžka je optimálna. Novšie antagonisty receptora pre adenozíndifosfát v tejto indikácii hodnotené neboli a z dostupných prehľadov nie je jasné, či by bolo lepšie zameriať liečbu na pacientov s vyšším rizikom trombózy.</p>

<h2>Limity</h2>
<ul>
  <li>K dispozícii bol len abstrakt metaanalýzy [1], nie jej plný text s výsledkami pre jednotlivé lieky.</li>
  <li>Zahrnuté štúdie sa líšia liekom (od tiklopidínu po klopidogrel a aspirín), začiatkom a dĺžkou liečby aj definíciou trombózy.</li>
  <li>Abstrakt neuvádza krvácanie, dozretie ani použiteľnosť fistuly, teda výsledky dôležité pre pacientov.</li>
  <li>Prehľady sa prekrývajú v zaradených štúdiách, ich zhoda preto nie je nezávislým potvrdením.</li>
  <li>Časť zahrnutých štúdií je stará a podľa skorších prehľadov má nejasné alebo vysoké riziko skreslenia [4, 6].</li>
  <li>Údaje o antikoagulácii sú obmedzené a týkajú sa najmä intraoperačného heparínu.</li>
</ul>

<h2>Záver</h2>
<p>Protidoštičková liečba po založení arteriovenóznej fistuly opakovane znižuje výskyt trombózy, v novej metaanalýze približne na polovicu. Signál je najsilnejší pri antagonistoch receptora pre adenozíndifosfát, pri aspiríne samotnom chýba. Z randomizovaných štúdií však nevyplýva, že by zvyšovala podiel fistúl použiteľných na dialýzu, a jej vplyv na krvácanie zostáva neistý. Rozhodnutie preto zostáva individuálne.</p>

<p><small><em>Článok je určený zdravotníckym pracovníkom. Nenahrádza individuálne klinické posúdenie ani platné odborné odporúčania.</em></small></p>

<h2>Literatúra</h2>
<ol>
  <li><em>Andhika R, Wijaya I, Syakira RA. Effects of antiplatelet and anticoagulant on arteriovenous fistula (AVF) thrombosis prevention: A meta-analysis of randomized controlled trials. J Vasc Access. 2026 Nov 30:11297298261469960. Online pred tlačou. DOI: <a href="https://doi.org/10.1177/11297298261469960" target="_blank" rel="noopener noreferrer">10.1177/11297298261469960</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/43109184/" target="_blank" rel="noopener noreferrer">PubMed 43109184</a>.</em></li>
  <li><em>Dember LM, Beck GJ, Allon M, Delmez JA, Dixon BS, Greenberg A, Himmelfarb J, Vazquez MA, Gassman JJ, Greene T, Radeva MK, Braden GL, Ikizler TA, Rocco MV, Davidson IJ, Kaufman JS, Meyers CM, Kusek JW, Feldman HI; Dialysis Access Consortium Study Group. Effect of clopidogrel on early failure of arteriovenous fistulas for hemodialysis: a randomized controlled trial. JAMA. 2008;299(18):2164-2171. DOI: <a href="https://doi.org/10.1001/jama.299.18.2164" target="_blank" rel="noopener noreferrer">10.1001/jama.299.18.2164</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/18477783/" target="_blank" rel="noopener noreferrer">PubMed 18477783</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC4943222/" target="_blank" rel="noopener noreferrer">PMC4943222</a>.</em></li>
  <li><em>Irish AB, Viecelli AK, Hawley CM, Hooi LS, Pascoe EM, Paul-Brent PA, Badve SV, Mori TA, Cass A, Kerr PG, Voss D, Ong LM, Polkinghorne KR; Omega-3 Fatty Acids (Fish Oils) and Aspirin in Vascular Access Outcomes in Renal Disease (FAVOURED) Study Collaborative Group. Effect of Fish Oil Supplementation and Aspirin Use on Arteriovenous Fistula Failure in Patients Requiring Hemodialysis: A Randomized Clinical Trial. JAMA Intern Med. 2017;177(2):184-193. DOI: <a href="https://doi.org/10.1001/jamainternmed.2016.8029" target="_blank" rel="noopener noreferrer">10.1001/jamainternmed.2016.8029</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/28055065/" target="_blank" rel="noopener noreferrer">PubMed 28055065</a>.</em></li>
  <li><em>Palmer SC, Di Micco L, Razavian M, Craig JC, Ravani P, Perkovic V, Tognoni G, Graziano G, Jardine M, Pellegrini F, Nicolucci A, Webster A, Strippoli GF. Antiplatelet therapy to prevent hemodialysis vascular access failure: systematic review and meta-analysis. Am J Kidney Dis. 2013;61(1):112-122. DOI: <a href="https://doi.org/10.1053/j.ajkd.2012.08.031" target="_blank" rel="noopener noreferrer">10.1053/j.ajkd.2012.08.031</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/23022428/" target="_blank" rel="noopener noreferrer">PubMed 23022428</a>.</em></li>
  <li><em>Tanner NC, da Silva AF. Medical Adjuvant Treatment to Improve the Patency of Arteriovenous Fistulae and Grafts: A Systematic Review and Meta-analysis. Eur J Vasc Endovasc Surg. 2016;52(2):243-252. DOI: <a href="https://doi.org/10.1016/j.ejvs.2016.04.016" target="_blank" rel="noopener noreferrer">10.1016/j.ejvs.2016.04.016</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/27289558/" target="_blank" rel="noopener noreferrer">PubMed 27289558</a>.</em></li>
  <li><em>Mohamed I, Kamarizan MFA, Da Silva A. Medical adjuvant treatment to increase patency of arteriovenous fistulae and grafts. Cochrane Database Syst Rev. 2021;7(7):CD002786. DOI: <a href="https://doi.org/10.1002/14651858.CD002786.pub4" target="_blank" rel="noopener noreferrer">10.1002/14651858.CD002786.pub4</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/34298589/" target="_blank" rel="noopener noreferrer">PubMed 34298589</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8406473/" target="_blank" rel="noopener noreferrer">PMC8406473</a>.</em></li>
  <li><em>Pouliopoulou I, Roumeliotis S, Leivaditis K, Bontinis V, Bontinis A, Chatzimpalasi T, Liakopoulos V. Antiplatelets and native arteriovenous fistula dysfunction. Vasa. 2026;55(3):179-189. DOI: <a href="https://doi.org/10.1024/0301-1526/a001225" target="_blank" rel="noopener noreferrer">10.1024/0301-1526/a001225</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/40838310/" target="_blank" rel="noopener noreferrer">PubMed 40838310</a>.</em></li>
  <li><em>Wahyudi W, Antono D, Nugroho P, Rinaldi I, Wijaya IP, Shatri H, Yunir E, Rusdi L. Efficacy and Safety of Clopidogrel in the Prevention of Primary Failure of Arteriovenous Fistula in Patients with End-Stage Renal Disease: A Systematic Review. Acta Med Indones. 2023;55(1):19-25. <a href="https://pubmed.ncbi.nlm.nih.gov/36999257/" target="_blank" rel="noopener noreferrer">PubMed 36999257</a>.</em></li>
  <li><em>Dixon BS, Beck GJ, Vazquez MA, Greenberg A, Delmez JA, Allon M, Dember LM, Himmelfarb J, Gassman JJ, Greene T, Radeva MK, Davidson IJ, Ikizler TA, Braden GL, Fenves AZ, Kaufman JS, Cotton JR Jr, Martin KJ, McNeil JW, Rahman A, Lawson JH, Whiting JF, Hu B, Meyers CM, Kusek JW, Feldman HI; DAC Study Group. Effect of dipyridamole plus aspirin on hemodialysis graft patency. N Engl J Med. 2009;360(21):2191-2201. DOI: <a href="https://doi.org/10.1056/NEJMoa0805840" target="_blank" rel="noopener noreferrer">10.1056/NEJMoa0805840</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/19458364/" target="_blank" rel="noopener noreferrer">PubMed 19458364</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC3929400/" target="_blank" rel="noopener noreferrer">PMC3929400</a>.</em></li>
  <li><em>Palmer SC, Di Micco L, Razavian M, Craig JC, Perkovic V, Pellegrini F, Copetti M, Graziano G, Tognoni G, Jardine M, Webster A, Nicolucci A, Zoungas S, Strippoli GF. Effects of antiplatelet therapy on mortality and cardiovascular and bleeding outcomes in persons with chronic kidney disease: a systematic review and meta-analysis. Ann Intern Med. 2012;156(6):445-459. DOI: <a href="https://doi.org/10.7326/0003-4819-156-6-201203200-00007" target="_blank" rel="noopener noreferrer">10.7326/0003-4819-156-6-201203200-00007</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/22431677/" target="_blank" rel="noopener noreferrer">PubMed 22431677</a>.</em></li>
  <li><em>Ravindhran B, Parovic M, Staniland T, Lim AJ, Howitt A, Nazir S, Lathan R, Carradice D, Chetter IC, Smith GE. Approaches to improve 12-month circuit primary patency and target lesion primary patency in arteriovenous fistulae: An umbrella review of systematic reviews and meta-analyses. J Vasc Access. 2026;27(1):63-71. DOI: <a href="https://doi.org/10.1177/11297298251332043" target="_blank" rel="noopener noreferrer">10.1177/11297298251332043</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/40247470/" target="_blank" rel="noopener noreferrer">PubMed 40247470</a>.</em></li>
</ol>

<p><small><em>Poznámka k dôkazom: Plný text metaanalýzy [1] nebol dostupný (stránka vydavateľa je za ochranou proti automatickému prístupu a práca nie je v PubMed Central). Údaje o nej pochádzajú z abstraktu. Záznam v PubMed neuvádza opravu ani stiahnutie (overené 8. 12. 2026). Údaje prác [2] až [11] sú prevzaté z ich abstraktov. Plné texty odporúčaní KDOQI a ESVS pre cievny prístup neboli dostupné, preto ich znenie článok necituje. Absolútny rozdiel a počet pacientov potrebných na liečbu sú výpočty redakcie z rizík v práci [2].</em></small></p>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'protidostickova-liecba-tromboza-fistuly',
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
