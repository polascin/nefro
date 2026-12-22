<?php

// Odborný článok: klimatizacia-letne-prechladnutie-virusy-horucava-dialyza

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
    'title'        => 'Klimatizácia a „letné prechladnutie“: vírusy, vetranie a ochrana dialyzovaných pacientov pred teplom',
    'slug'         => 'klimatizacia-letne-prechladnutie-virusy-horucava-dialyza',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Klimatizácia respiračnú infekciu nespôsobí, môže však dráždiť sliznice a pri zlom vetraní uľahčiť prenos vírusov. Pre dialyzovaného pacienta je väčším rizikom horúčava: v extrémne teplých dňoch stúpa mortalita.',
    'content'      => <<<'HTML'
<p>„Ochorel som z klimatizácie,“ počúva lekár každé leto. Pôvodcom prechladnutia je však vírus, nie studený vzduch. Klimatizované prostredie môže vysušiť a podráždiť sliznice, a tak napodobniť začiatok infekcie [1]. Ak sa v ňom vzduch iba prefukuje medzi ľuďmi bez dostatočného prívodu čerstvého vzduchu, môže prenos vírusov aj uľahčiť [1, 2].</p>
<p>Pre pacienta s chronickou chorobou obličiek (CKD) má tento rozdiel praktický význam. Zo strachu pred „nachladnutím“ môže počas horúčav klimatizáciu vypnúť a vystaviť sa oveľa lepšie doloženému riziku. V súbore 7 445 hemodialyzovaných pacientov z troch amerických miest stúpla v dňoch extrémneho tepla mortalita (pomer mier [RR] 1,31; 95 % interval spoľahlivosti [IS] 1,01 až 1,70) aj počet hospitalizácií (RR 1,27; 95 % IS 1,13 až 1,43) [3].</p>
<figure>
<a href="img/klimatizacia-letne-prechladnutie-virusy-horucava-dialyza.webp" rel="noopener noreferrer" target="_blank"><img src="img/klimatizacia-letne-prechladnutie-virusy-horucava-dialyza.webp" alt="Dialyzačné kreslo v chladnej modrej miestnosti, za oknom rozpálené oranžové mesto počas horúčavy." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna k ochrane dialyzovaných pacientov pred teplom. Nejde o konkrétne pracovisko ani výrobok.</figcaption>
</figure>
<h2>Môže chlad spustiť prechladnutie?</h2>
<p>Odpoveď nie je úplne čiernobiela. Bez vírusu infekcia nevznikne. Otázkou je, či ochladenie môže premeniť už prítomnú, dosiaľ bezpríznakovú infekciu na prejavenú.</p>
<p>Britská štúdia randomizovala 180 zdravých ľudí na ochladenie nôh alebo kontrolný postup. V nasledujúcich štyroch až piatich dňoch uviedlo prechladnutie 13 z 90 ochladených a 5 z 90 kontrolných účastníkov (p = 0,047). Bezprostredne po ochladení sa príznaky nezmenili [4]. Štúdia však hodnotila príznaky, ktoré si účastníci zaznamenávali sami, a vzťah k infekcii ponechala na ďalší výskum. Výsledok je na hranici štatistickej významnosti a týka sa ochladenia nôh, nie klimatizácie.</p>
<p>Možný mechanizmus ponúka laboratórium. V bunkách dýchacích ciest myši bola protivírusová interferónová odpoveď na rinovírus pri 33 °C slabšia než pri 37 °C [5]. Chladnejšia nosová sliznica by teda mohla vírusu mierne pomôcť. Od bunkovej kultúry k tvrdeniu, že klimatizácia spôsobuje prechladnutie, však vedie dlhá cesta a klinickú štúdiu, ktorá by ju prešla, sme nenašli.</p>
<h2>Podráždenie nie je infekcia</h2>
<p>To, že sa ľudia v klimatizovaných priestoroch sťažujú častejšie, je doložené. V brazílskom dotazníkovom prieskume medzi pracovníkmi v klimatizovaných a prirodzene vetraných budovách súvisela klimatizácia s nosovými príznakmi (pomer šancí [OR] 1,59; 95 % IS 1,11 až 2,28), pretrvávajúcim kašľom (OR 3,04; 95 % IS 2,00 až 4,63) a so zhoršovaním ťažkostí v budove (OR 4,92; 95 % IS 2,93 až 8,27) [6].</p>
<p>Prierezový dotazník nerozlíši suchý vzduch, znečistený filter, plesne, alergiu, preplnenú kanceláriu a infekciu. Zistenie však potvrdzuje, že pacient si ťažkosti nevymýšľa. Mýli sa skôr v príčine.</p>
<div class="table-responsive" role="region" aria-label="Rozlíšenie podráždenia a infekcie" tabindex="0"><table>
<caption>Orientačné rozlíšenie podráždenia slizníc a vírusovej infekcie</caption>
<thead><tr><th scope="col">Znak</th><th scope="col">Skôr podráždenie</th><th scope="col">Skôr infekcia</th></tr></thead>
<tbody>
<tr><th scope="row">Časový priebeh</th><td>v priestore sa zhoršuje, vonku ustupuje</td><td>vyvíja sa niekoľko dní bez ohľadu na miesto</td></tr>
<tr><th scope="row">Celkové príznaky</th><td>chýbajú</td><td>horúčka, bolesti svalov, únava</td></tr>
<tr><th scope="row">Okolie</th><td>ťažkosti majú viacerí v tej istej miestnosti</td><td>kontakt s chorým</td></tr>
<tr><th scope="row">Oči a hrdlo</th><td>pálenie, sucho, škriabanie</td><td>bolesť hrdla, hlien, začervenanie</td></tr>
</tbody></table></div>
<p>Tabuľka je klinickou pomôckou, nie validovaným skóre. Dialyzovaný alebo transplantovaný pacient môže mať aj pri závažnej infekcii iba nevýraznú horúčku. Pri dýchavici, poklese saturácie alebo zmätenosti sa na „podráždenie z klimatizácie“ spoliehať nesmie.</p>
<h2>Kedy klimatizácia ovplyvňuje prenos vírusov</h2>
<p>Prehľad siedmich systematických prehľadov so 47 štúdiami dospel k záveru, že vetranie, prúdenie vzduchu, vlhkosť, teplota a filtrácia sa na prenose vírusov vzduchom podieľajú. Minimálne požiadavky na výmenu vzduchu sa z dostupných prác určiť nedali [2]. Tie isté zariadenia teda môžu riziko zvýšiť aj znížiť podľa toho, ako sú navrhnuté a udržiavané.</p>
<p>V praxi treba rozlišovať dva typy. Bežná nástenná jednotka zvyčajne ochladzuje vzduch, ktorý už v miestnosti je, a čerstvý neprivádza. Centrálny systém môže vonkajší vzduch privádzať a filtrovať. Pacientova otázka „Je tam klimatizácia?“ by preto mala znieť skôr: „Vetrá sa tam?“</p>
<p>Význam má aj vlhkosť. Podľa jedného z prehľadov prežíval vírus chrípky najhoršie pri relatívnej vlhkosti od 40 do 80 % [2]. Iná analýza ukázala, že prežívanie a prenos chrípky vysvetľuje absolútna vlhkosť lepšie než relatívna [7]. Nízka absolútna vlhkosť je typická pre zimu, čo pomáha vysvetliť sezónnosť chrípky. Na letné vírusy sa tieto zistenia automaticky preniesť nedajú, pretože správanie jednotlivých vírusov sa líši.</p>
<h2>Legionella: zriedkavá, ale skutočná súvislosť</h2>
<p>S chladiacou technikou súvisí jedna dôležitá infekcia a tou nie je prechladnutie. Legionely sa množia vo vode a šíria sa aerosólom, okrem iného z chladiacich veží veľkých budov. V lete 2025 vzniklo v newyorskom Harleme ohnisko so 118 potvrdenými prípadmi a siedmimi úmrtiami. Sekvenovanie genómu ukázalo vysokú príbuznosť dostupných izolátov od pacientov s izolátmi z dvoch chladiacich veží v tom istom bloku [8].</p>
<p>Domáca nástenná jednotka chladiacu vežu nemá, preto sa skúsenosť z veľkých budov na ňu nedá priamo preniesť. U oslabeného pacienta s ťažkým zápalom pľúc, najmä po pobyte v hoteli, nemocnici alebo pri hlásenom ohnisku, však treba na legionelózu myslieť a vyšetriť ju, pretože betalaktámové antibiotiká na ňu nie sú účinné.</p>
<h2>Horúčava a obličky</h2>
<p>Údaje o škodlivosti tepla sú pri CKD podstatne presvedčivejšie než údaje o škodlivosti klimatizácie.</p>
<ul>
<li><strong>Dialýza.</strong> V americkej práci bola súvislosť extrémneho tepla s mortalitou zreteľná u pacientov so srdcovým zlyhávaním (RR 1,55), chronickou obštrukčnou chorobou pľúc (RR 1,60) a diabetom (RR 1,83) [3]. Novšia celoamerická analýza potvrdila vyššie riziko hospitalizácie aj úmrtia, s výraznými regionálnymi rozdielmi. Najvyššie odhady pre jednotlivé regióny zodpovedali zvýšeniu približne o 10 % (RR 1,099 pre hospitalizáciu a 1,097 pre úmrtie) [9].</li>
<li><strong>CKD bez dialýzy.</strong> V dodatočnej analýze štúdie DAPA-CKD so 4 017 účastníkmi súviselo každých 30 dní s tepelným indexom nad 30 °C počas 120-dňového obdobia s poklesom odhadovanej glomerulovej filtrácie (eGFR) o 0,6 % (95 % IS 0,3 až 0,9 %). Pre pacienta s eGFR 45 ml/min/1,73 m² vo veľmi horúcom prostredí to autori prepočítali na dodatočnú stratu 3,7 ml/min/1,73 m² ročne oproti miernemu podnebiu (95 % IS 0,1 až 7,0) [10].</li>
</ul>
<p>Posledný údaj má široký interval spoľahlivosti a slovenské leto sa s veľmi horúcim podnebím porovnať nedá. Ide o asociácie. Smer je však biologicky zrozumiteľný: teplo vedie k strate tekutín a sodíka, k poklesu tlaku a k zníženiu prietoku krvi obličkami.</p>
<p>Popri chronickej strate funkcie je dôležité aj akútne poškodenie. Texaská analýza urgentných hospitalizácií zistila pri vyšších teplotách viac prijatí pre akútne poškodenie obličiek (o 3,34 %; 95 % IS 2,86 až 3,82 %), obličkové kamene (o 1,76 %; 95 % IS 0,94 až 2,60 %) a infekcie močových ciest (o 1,06 %; 95 % IS 0,61 až 1,51 %) [11]. Percentá vyzerajú malé, pri častých ochoreniach a dlhom lete však znamenajú citeľnú záťaž pre nemocnice.</p>
<h2>Čo robí ročné obdobie s dialyzovaným pacientom</h2>
<p>Francúzska analýza 38 769 dialýz ukázala, že krvný tlak dialyzovaných pacientov kolíše počas roka: v zime stúpa, s oteplením klesá. Najtesnejšie súvisel s medzidialyzačným prírastkom hmotnosti [12]. Suchá hmotnosť a antihypertenzíva nastavené v januári preto nemusia vyhovovať v júli.</p>
<p>V horúčave sa stretávajú dve protichodné riziká. Pacient so zachovanou diurézou, ktorý sa potí a málo pije, môže prísť na dialýzu hypovolemický a pri obvyklej ultrafiltrácii skolabovať. Anurický pacient naopak zo smädu vypije viac, než vypotí, a hrozí mu prevodnenie. Jednotná rada „veľa pite“ je preto nevhodná pre oboch. Pomáha častejšie prehodnotenie suchej hmotnosti, tlaku pred dialýzou a po nej a otázka na závraty pri vstávaní. Tento odsek je klinickou úvahou odvodenou z fyziológie a z uvedených údajov.</p>
<h2>Klimatizácia ako ochrana</h2>
<p>Metaanalýza šiestich štúdií prípadov a kontrol s 1 065 úmrtiami počas vĺn horúčav zistila, že funkčná domáca klimatizácia súvisela s výrazne nižším rizikom úmrtia (OR 0,23; 95 % IS 0,1 až 0,6). Priaznivo vyšla aj návšteva chladného prostredia (OR 0,34) a častejší sociálny kontakt (OR 0,40). Najvyššie riziko mali ľudia pripútaní na lôžko (OR 6,44) [13].</p>
<p>Na úrovni celých populácií je prínos miernejší. Analýza 311 lokalít v Kanade, Japonsku, Španielsku a Spojených štátoch pripísala rozšíreniu klimatizácie 14,3 až 20,0 % z poklesu úmrtnosti na teplo. Ostatné faktory mali podľa autorov rovnaký alebo väčší význam [14].</p>
<p>Ventilátor klimatizáciu pri veľkej horúčave nenahradí. Kritický prehľad uzavrel, že pri teplote vzduchu nad 35 °C ventilátor teplotu telesného jadra významne nezníži. Zdravotné autority by ho podľa autorov v takých podmienkach nemali odporúčať najmä ľuďom so zníženou schopnosťou potiť sa, napríklad vo veku od 65 rokov [15].</p>
<h2>Čo radiť pacientovi s CKD</h2>
<p>Konkrétne kroky sú praktickým zhrnutím uvedených údajov a bežnej klinickej opatrnosti:</p>
<ol>
<li>Počas horúčav klimatizáciu používať, ak je dostupná, a prúd vzduchu nesmerovať priamo na telo. Kto ju nemá, môže najhorúcejšie hodiny stráviť v ochladenom verejnom priestore.</li>
<li>Miestnosť pravidelne vyvetrať, najlepšie skoro ráno alebo v noci, a čistiť filtre podľa návodu výrobcu.</li>
<li>Pri dialýze nezvyšovať príjem tekutín podľa všeobecných rád pre verejnosť. Množstvo sa riadi zvyškovou diurézou, medzidialyzačným prírastkom a krvným tlakom.</li>
<li>Pri CKD bez dialýzy sa vopred dohodnúť, čo robiť s diuretikom, inhibítorom systému renín-angiotenzín, inhibítorom SGLT2 a metformínom pri hnačke, vracaní alebo výraznom poklese príjmu. Pacient ich nemá vysadzovať iba preto, že je teplo.</li>
<li>Pri respiračných príznakoch zavolať na dialyzačné stredisko pred príchodom, aby mohlo zabezpečiť oddelenie a rúško.</li>
</ol>
<p>Pri štvrtom bode treba priznať neistotu. Prehľad pravidiel pre dni choroby pri CKD zistil, že odporúčania sa opierajú najmä o konsenzus expertov. Jediná nájdená randomizovaná štúdia nepotvrdila vplyv takéhoto protokolu na funkciu obličiek, výskyt akútneho poškodenia ani hospitalizácie. Samotný leták bol menej účinný ako leták spojený s rozhovorom [16]. Individuálna dohoda, čo vysadiť, na ako dlho a kedy liečbu obnoviť, je preto dôležitejšia než zoznam zakázaných liekov.</p>
<h2>Očkovanie je účinnejšia téma než prievan</h2>
<p>Kto sa obáva respiračnej infekcie, urobí pre seba viac očkovaním než vypnutím klimatizácie. Prehľad z roku 2026 pripomína, že odpoveď na očkovanie je pri CKD a najmä po transplantácii slabšia, očkovanie však zostáva vo všeobecnosti bezpečné a jeho vynechanie je premárnenou príležitosťou. Po transplantácii sa zvyčajne odporúča odstup šesť mesiacov, očkovanie proti chrípke možno podať už po štyroch týždňoch. Živým vakcínam sa príjemcovia štepu majú spravidla vyhnúť [17]. Letná návšteva ambulancie je vhodným časom na naplánovanie jesenného očkovania.</p>
<h2>Dialyzačná sála v lete</h2>
<p>V sále sedí niekoľko hodín vedľa seba viacero zraniteľných ľudí. Ochoreniam podobným chrípke sa v americkej dialyzovanej populácii pripisuje odhadom 1 100 úmrtí ročne [18]. Vetranie preto nie je iba otázkou pohodlia. Zodpovedný pracovník by mal poznať odpoveď na tri otázky: koľko vonkajšieho vzduchu systém privádza, kto a kedy mení filtre a čo sa stane pri výpadku chladenia.</p>
<p>Prenos sa navyše neobmedzuje na sálu. Pri rozbore ohniska COVID-19 v mestskom hemodialyzačnom stredisku sa zistili dva východiskové prípady s následným prenosom v stredisku aj v spoločných vozidlách, ktoré pacientov privážali. Ďalšiemu šíreniu podľa autorov zrejme zabránilo testovanie všetkých spolu s dôslednými bariérovými opatreniami [19]. Rozprávať sa o filtroch a prehliadnuť preplnenú sanitku so zatvorenými oknami by bolo nedôsledné.</p>
<p>Chlad má na dialýze aj druhú stránku. Ak je pacientovi počas procedúry zima, je lepšie ponúknuť mu deku a presmerovať prúd vzduchu než vypnúť chladenie celej sále. Miesto cievneho prístupu však musí zostať odkryté a viditeľné, aby sa včas zistilo vypadnutie ihly. Plán na horúčavy má počítať aj s výpadkom elektriny a s dopravou pacientov v najteplejšej časti dňa.</p>
<h2>Čo vieme a čo iba predpokladáme</h2>
<p>Isté je, že prechladnutie spôsobujú vírusy a že horúčava ohrozuje chronicky chorých. Dobre podložené je aj to, že zlé vetranie prenos vzduchom uľahčuje. Neisté zostáva, nakoľko môže ochladenie prispieť k prejaveniu už prebiehajúcej infekcie. Ochranný účinok klimatizácie práve u dialyzovaných pacientov nemá podľa našej rešerše oporu v randomizovanej štúdii a odvodzujeme ho z údajov o bežnej populácii.</p>
<p>Východiskový text z Medscape je komentár bez zoznamu literatúry, preto sme jeho tvrdenia overovali v pôvodných prácach. Jedno sme spresnili: údaje o ochladení neumožňujú tvrdiť, že chlad na príznaky nemá nijaký vplyv.</p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=extremne-horucavy-riziko-ckd-dialyza">Extrémne horúčavy a riziko pri CKD a dialýze</a></li>
<li><a href="article.php?slug=ockovanie-ckd-transplantacia-oblicky-vakciny-nacasovanie">Očkovanie pri CKD a po transplantácii obličky</a></li>
</ul>
<h2>Zdroje</h2>
<ol>
<li><small><em>Juan Antequera Martín-Portugués. Air Conditioning or Viruses: What’s Causing Summer Colds? Medscape, 6. 8. 2026. Sekundárny zdroj. <a href="https://www.medscape.com/viewarticle/air-conditioning-or-viruses-whats-causing-summer-colds-2026a1000qrs" target="_blank" rel="noopener noreferrer">Medscape</a></em></small></li>
<li><small><em>Gail M Thornton, Emily Kroeker, Brian A Fleck, Lexuan Zhong, Lisa Hartling. The Impact of Heating, Ventilation, and Air-Conditioning Design Features on the Transmission of Viruses, Including SARS-CoV-2: Overview of Reviews. Interactive journal of medical research. 2022, 11(2), e37232. <a href="https://doi.org/10.2196/37232" target="_blank" rel="noopener noreferrer">DOI 10.2196/37232</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36343208/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC9823592/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://www.i-jmr.org/2022/2/e37232" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Richard V Remigio, Chengsheng Jiang, Jochen Raimann, Peter Kotanko, Len Usvyat, Frank W Maddux, Patrick Kinney, Amir Sapkota. Association of Extreme Heat Events With Hospital Admission or Mortality Among Patients With End-Stage Renal Disease. JAMA network open. 2019, 2(8), e198904. <a href="https://doi.org/10.1001/jamanetworkopen.2019.8904" target="_blank" rel="noopener noreferrer">DOI 10.1001/jamanetworkopen.2019.8904</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31397862/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC6692691/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://jamanetwork.com/journals/jamanetworkopen/fullarticle/2747697" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Claire Johnson, Ronald Eccles. Acute cooling of the feet and the onset of common cold symptoms. Family practice. 2005, 22(6), 608-13. <a href="https://doi.org/10.1093/fampra/cmi072" target="_blank" rel="noopener noreferrer">DOI 10.1093/fampra/cmi072</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/16286463/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/fampra/article/22/6/608/497956/Acute-cooling-of-the-feet-and-the-onset-of-common" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Ellen F Foxman, James A Storer, Megan E Fitzgerald, Bethany R Wasik, Lin Hou, Hongyu Zhao, Paul E Turner, Anna Marie Pyle, Akiko Iwasaki. Temperature-dependent innate defense against the common cold virus limits viral replication at warm temperature in mouse airway cells. Proceedings of the National Academy of Sciences of the United States of America. 2015, 112(3), 827-32. <a href="https://doi.org/10.1073/pnas.1411030112" target="_blank" rel="noopener noreferrer">DOI 10.1073/pnas.1411030112</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/25561542/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC4311828/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://pnas.org/doi/full/10.1073/pnas.1411030112" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>G S Graudenz, C H Oliveira, A Tribess, C Mendes, M R D O Latorre, J Kalil. Association of air-conditioning with respiratory symptoms in office workers in tropical climate. Indoor air. 2005, 15(1), 62-6. <a href="https://doi.org/10.1111/j.1600-0668.2004.00324.x" target="_blank" rel="noopener noreferrer">DOI 10.1111/j.1600-0668.2004.00324.x</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/15660569/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/j.1600-0668.2004.00324.x" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Jeffrey Shaman, Melvin Kohn. Absolute humidity modulates influenza survival, transmission, and seasonality. Proceedings of the National Academy of Sciences of the United States of America. 2009, 106(9), 3243-8. <a href="https://doi.org/10.1073/pnas.0806852106" target="_blank" rel="noopener noreferrer">DOI 10.1073/pnas.0806852106</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/19204283/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC2651255/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://pnas.org/doi/full/10.1073/pnas.0806852106" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Emily McGibbon, Elizabeth Iuppa Burke, Elizabeth Watts, Bri Beaver-Timmons, Vincent Law, Yin Ling Leung, Anupa George, Lia Qiu, Stefan Silver, Vasudha Reddy, Enoma Omoregie, Ulrike Siemetzki-Kapoor, Diane Fung, Corinne Schiff, Shama Desai Ahuja. Outbreak of Legionnaires' Disease Associated with Cooling Tower Systems in Central Harlem. NEJM evidence. 2026, 5(7), EVIDpha2600062. <a href="https://doi.org/10.1056/EVIDpha2600062" target="_blank" rel="noopener noreferrer">DOI 10.1056/EVIDpha2600062</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42334300/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://evidence.nejm.org/doi/10.1056/EVIDpha2600062" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Nicole E Sieck, Menglu Liang, Hyeonjin Song, Hao He, Jochen G Raimann, Raul Cruz, Ross J Salawitch, Amy R Sapkota, Frank W Maddux, Len A Usvyat, Peter Kotanko, Amir Sapkota. Risk of hospitalization and mortality across US climate regions following extreme heat exposure in patients with end-stage kidney disease (ESKD) receiving in-center hemodialysis: a space-time-stratified case-crossover analysis. Environmental health. 2025, 25(1), 3. <a href="https://doi.org/10.1186/s12940-025-01249-5" target="_blank" rel="noopener noreferrer">DOI 10.1186/s12940-025-01249-5</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41350691/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12797976/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://link.springer.com/10.1186/s12940-025-01249-5" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Zhiyan Zhang, Hiddo J L Heerspink, Glenn M Chertow, Ricardo Correa-Rotter, Antonio Gasparrini, Niels Jongs, Anna Maria Langkilde, John J V McMurray, Malcolm N Mistry, Peter Rossing, Robert D Toto, Priya Vart, Dorothea Nitsch, David C Wheeler, Ben Caplin. Ambient heat exposure and kidney function in patients with chronic kidney disease: a post-hoc analysis of the DAPA-CKD trial. The Lancet. Planetary health. 2024, 8(4), e225-e233. <a href="https://doi.org/10.1016/S2542-5196(24)00026-3" target="_blank" rel="noopener noreferrer">DOI 10.1016/S2542-5196(24)00026-3</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38580424/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2542519624000263" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Chunyu Guo, Erjia Ge, Manzhu Yu, Changwei Li, Xiangqian Lao, Shuang Li, Jason Glaser, Yongqun He, Marina Almeida-Silva, Sisi Meng, Wei-Chung Su, Junfeng Zhang, Shao Lin, Kai Zhang. Impact of heat on emergency hospital admissions related to kidney diseases in Texas: Uncovering racial disparities. The Science of the total environment. 2024, 909, 168377. <a href="https://doi.org/10.1016/j.scitotenv.2023.168377" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.scitotenv.2023.168377</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37956847/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0048969723070055" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Angel Argilés, Ronan Lorho, Marie-Françoise Servel, Guillaume Chong, Peter G Kerr, Georges Mourad. Seasonal modifications in blood pressure are mainly related to interdialytic body weight gain in dialysis patients. Kidney international. 2004, 65(5), 1795-801. <a href="https://doi.org/10.1111/j.1523-1755.2004.00569.x" target="_blank" rel="noopener noreferrer">DOI 10.1111/j.1523-1755.2004.00569.x</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/15086919/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253815499119" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Abderrezak Bouchama, Mohammed Dehbi, Gamal Mohamed, Franziska Matthies, Mohamed Shoukri, Bettina Menne. Prognostic factors in heat wave related deaths: a meta-analysis. Archives of internal medicine. 2007, 167(20), 2170-6. <a href="https://doi.org/10.1001/archinte.167.20.ira70009" target="_blank" rel="noopener noreferrer">DOI 10.1001/archinte.167.20.ira70009</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/17698676/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://jamanetwork.com/journals/jamainternalmedicine/fullarticle/10.1001/archinte.167.20.ira70009" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Francesco Sera, Masahiro Hashizume, Yasushi Honda, Eric Lavigne, Joel Schwartz, Antonella Zanobetti, Aurelio Tobias, Carmen Iñiguez, Ana M Vicedo-Cabrera, Marta Blangiardo, Ben Armstrong, Antonio Gasparrini. Air Conditioning and Heat-related Mortality: A Multi-country Longitudinal Study. Epidemiology. 2020, 31(6), 779-787. <a href="https://doi.org/10.1097/EDE.0000000000001241" target="_blank" rel="noopener noreferrer">DOI 10.1097/EDE.0000000000001241</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33003149/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.lww.com/10.1097/EDE.0000000000001241" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Robert D Meade, Sean R Notley, Nathalie V Kirby, Glen P Kenny. A critical review of the effectiveness of electric fans as a personal cooling intervention in hot weather and heatwaves. The Lancet. Planetary health. 2024, 8(4), e256-e269. <a href="https://doi.org/10.1016/S2542-5196(24)00030-5" target="_blank" rel="noopener noreferrer">DOI 10.1016/S2542-5196(24)00030-5</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38580427/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2542519624000305" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Henna Duong, Wubshet Tesfaye, Connie Van, Kamal Sud, Mimi Truong, Ines Krass, Ronald L Castelino. Sick day management in people with chronic kidney disease: a scoping review. Journal of nephrology. 2023, 36(5), 1293-1306. <a href="https://doi.org/10.1007/s40620-022-01497-5" target="_blank" rel="noopener noreferrer">DOI 10.1007/s40620-022-01497-5</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36327038/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10333414/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://academic.oup.com/joneph/article/36/5/1293/8304218" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Matthias Girndt. Vaccinations to Prevent Infections in Adult Individuals With CKD and After Kidney Transplantation: A Review. American journal of kidney diseases. 2026, 87(6), 841-851. <a href="https://doi.org/10.1053/j.ajkd.2025.10.021" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2025.10.021</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41759616/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638626007092" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>David T Gilbertson, Kenneth J Rothman, Glenn M Chertow, Brian D Bradbury, M Alan Brookhart, Jiannong Liu, Wolfgang C Winkelmayer, Til Stürmer, Keri L Monda, Charles A Herzog, Akhtar Ashfaq, Allan J Collins, James B Wetmore. Excess Deaths Attributable to Influenza-Like Illness in the ESRD Population. Journal of the American Society of Nephrology. 2019, 30(2), 346-353. <a href="https://doi.org/10.1681/ASN.2018060581" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.2018060581</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30679380/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC6362626/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://www.ovid.com/00001751-201902000-00015" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kevin Yau, Matthew P Muller, Molly Lin, Naureen Siddiqui, Sanja Neskovic, Gagan Shokar, Ramzi Fattouh, Larissa M Matukas, William Beaubien-Souligny, Alison Thomas, Jordan J Weinstein, Jeffrey Zaltzman, Ron Wald. COVID-19 Outbreak in an Urban Hemodialysis Unit. American journal of kidney diseases. 2020, 76(5), 690-695.e1. <a href="https://doi.org/10.1053/j.ajkd.2020.07.001" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2020.07.001</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32681983/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC7362862/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638620308118" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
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
    'log_prefix' => 'add_klimatizacia-letne-prechladnutie-virusy-horucava-dialyza_article',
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
