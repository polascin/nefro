<?php

// Odborný článok: alkohol-kanabis-usmernenie-acc-aha-2026-ckd-transplantacia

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
    'title'        => 'Alkohol a kanabis v usmernení ACC/AHA 2026: čo presne sa zmenilo a čo to znamená pre obličky',
    'slug'         => 'alkohol-kanabis-usmernenie-acc-aha-2026-ckd-transplantacia',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Nové usmernenie ACC/AHA neodporúča začať piť pre zdravie srdca a zdržanie sa častého užívania kanabisu označuje za rozumné. Po transplantácii obličky je dôležitá aj interakcia kanabidiolu s takrolimom.',
    'content'      => <<<'HTML'
<p>Americké kardiologické spoločnosti ACC a AHA vydali 10. decembra 2026 nové usmernenie o primárnej prevencii srdcovocievnych ochorení, ktoré nahrádza verziu z roku 2019 [1]. O alkohole hovorí jasne: začať piť v akomkoľvek množstve s cieľom zlepšiť zdravie srdca a ciev sa neodporúča. Prvý raz sa vyjadruje aj ku kanabisu a zdržanie sa jeho častého alebo pravidelného užívania označuje za rozumné [2].</p>
<p>Medscape zmenu zhrnul ako odporúčanie proti akejkoľvek konzumácii alkoholu a odporúčanie abstinencie od marihuany [3]. Presné znenie je užšie. Rozdiel nie je slovíčkárenie, pretože podľa neho budeme viesť rozhovor s pacientom. Pre nefrológa je navyše podstatné, čo usmernenie nerieši: chronickú chorobu obličiek (CKD), dialýzu a transplantáciu.</p>
<figure>
<a href="img/alkohol-kanabis-usmernenie-acc-aha-2026-ckd-transplantacia.webp" rel="noopener noreferrer" target="_blank"><img src="img/alkohol-kanabis-usmernenie-acc-aha-2026-ckd-transplantacia.webp" alt="Pohár červeného vína a tlejúca cigareta, dym nad nimi vytvára tvar anatomického ľudského srdca." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna k alkoholu, kanabisu a srdcovocievnemu riziku. Nejde o snímku konkrétneho pacienta ani výrobku.</figcaption>
</figure>
<h2>Čo usmernenie skutočne odporúča</h2>
<div class="table-responsive" role="region" aria-label="Odporúčania ACC/AHA 2026 o alkohole a kanabise" tabindex="0">
<table>
<thead><tr><th scope="col">Oblasť</th><th scope="col">Odporúčanie</th><th scope="col">Trieda a úroveň dôkazu</th></tr></thead>
<tbody>
<tr><th scope="row">Ťažké a nárazové pitie</th><td>Všetkých dospelých poučiť o srdcovocievnom riziku</td><td>1, B-R</td></tr>
<tr><th scope="row">Alkohol ako prevencia</th><td>Neodporúča sa začať piť v akomkoľvek množstve na zlepšenie srdcovocievneho zdravia</td><td>3 (bez prínosu), B-NR</td></tr>
<tr><th scope="row">Kanabis</th><td>U dospelých je rozumné zdržať sa častého alebo pravidelného užívania na zníženie rizika aterosklerotických ochorení</td><td>2a, B-NR</td></tr>
<tr><th scope="row">Deti a dospievajúci</th><td>Od 11 rokov sa pri každej návšteve primárnej starostlivosti pýtať na tabak a iné inhalované rekreačné látky</td><td>1, B-NR</td></tr>
</tbody>
</table>
</div>
<p><small>Zdroj: vreckový sprievodca usmernením [2]. B-R: dôkazy strednej kvality z randomizovaných štúdií; B-NR: dôkazy strednej kvality z nerandomizovaných štúdií.</small></p>
<p>Trieda 3 s označením „bez prínosu“ znamená, že alkohol nemá miesto ako preventívny prostriedok. Neznamená, že usmernenie formálne zakazuje pohár vína pri večeri. AHA v sprievodnej správe dopĺňa, že už jeden nápoj denne sa spája s malým postupným vzostupom krvného tlaku, a radí: kto nepije, nech nezačína, kto pije, nech spotrebu zníži [4].</p>
<p>Pri kanabise je sila odporúčania miernejšia a AHA otvorene priznáva medzery. Dôkazy zatiaľ neurčujú, čo je „časté“ alebo „pravidelné“ užívanie, ani či sa riziko líši podľa spôsobu a účelu užívania [4].</p>
<h3>Obličky v usmernení predsa len sú</h3>
<p>Hoci časť o alkohole a kanabise CKD nespomína, celý dokument s obličkami počíta. Riziko sa odhaduje rovnicami PREVENT, do ktorých vstupuje eGFR a voliteľne aj pomer albumínu ku kreatinínu v moči. Pri skríningu odporúča vyšetriť eGFR u zdravých dospelých každých päť rokov, pri nadmernej hmotnosti a včasných metabolických zmenách každé dva až tri roky a od 2. štádia kardiovaskulárno-obličkovo-metabolického syndrómu eGFR aj albuminúriu aspoň raz ročne [2]. Preventívny rozhovor o alkohole a kanabise sa tak môže oprieť o to isté vyšetrenie, ktoré odhalí skorú CKD.</p>
<h3>Koľko je jeden nápoj</h3>
<p>Americký štandardný nápoj obsahuje približne 14 g čistého alkoholu, v austrálskej štúdii o fibrilácii predsiení to bolo 12 g [5]. Slovenské porcie tomu nezodpovedajú. Pol litra 5 % piva obsahuje asi 20 g alkoholu, 2 dl vína s 12 % asi 19 g a 0,4 dl 40 % destilátu asi 13 g. Kto povie „jedno pivo a pohár vína denne“, prijíma takmer 40 g, teda množstvo zodpovedajúce približne trom americkým nápojom. AHA pritom za ťažké pitie považuje spravidla tri až štyri nápoje denne a viac, za nárazové päť a viac pri jednej príležitosti [4].</p>
<h2>Prečo padol mýtus o ochrannom poháriku</h2>
<p>Pozorovacie štúdie desaťročia ukazovali najnižší výskyt koronárnej choroby u ľudí, ktorí pijú málo. Analýza 371 463 účastníkov UK Biobank vysvetľuje, prečo to môže byť klam. Mierni konzumenti mali zdravší životný štýl a po zohľadnení týchto rozdielov sa zdanlivá ochrana oslabila. V genetickej analýze sa vyššia geneticky podmienená spotreba (o jednu smerodajnú odchýlku) spájala s 1,3-násobne vyšším rizikom hypertenzie a 1,4-násobne vyšším rizikom koronárnej choroby. Pri malých dávkach bol nárast rizika malý, pri vyšších strmý [6].</p>
<p>Že menej alkoholu pomáha, ukázali aj randomizované štúdie, no hlavne u ľudí, ktorí pijú veľa:</p>
<ul>
<li><strong>Krvný tlak.</strong> V metaanalýze 36 štúdií s 2 865 účastníkmi znížilo obmedzenie pitia približne o polovicu systolický tlak o 5,5 mm Hg u ľudí, ktorí pili šesť a viac nápojov denne. Pri dvoch a menej nápojoch denne sa pokles nepreukázal [7].</li>
<li><strong>Fibrilácia predsiení.</strong> Medzi 140 pacientmi, ktorí pili aspoň 10 nápojov týždenne, sa arytmia počas šiestich mesiacov vrátila u 53 % v skupine s abstinenciou a u 73 % v kontrolnej skupine (HR 0,55; 95 % IS 0,36 až 0,84) [5].</li>
</ul>
<p>Podrobnejšie sme sa histórii J-krivky, onkologickému riziku a vedeniu rozhovoru venovali <a href="article.php?slug=alkohol-zdravy-napoj-medicinske-odporucania">v staršom článku o alkohole</a>. Tu sa zameriame na obličky a na kanabis.</p>
<h2>Alkohol a obličky: údaje, ktoré zvádzajú k chybe</h2>
<p>Kto si vyhľadá metaanalýzy alkoholu a CKD, narazí na prekvapenie. Súhrn 25 kohort s 514 148 účastníkmi spojil ľahké, mierne aj ťažké pitie s nižším rizikom CKD (RR 0,90, 0,86 a 0,85) a autori to nazvali ochranným účinkom [8]. Druhá metaanalýza s 11 kohortami zistila pri dávke 36 až 60 g denne viac proteinúrie (RR 1,09; 95 % IS 1,03 až 1,15), no nižšiu eGFR ani pri tejto dávke častejšiu nenašla [9].</p>
<p>Ochranný účinok z toho odvodiť nemožno. Rovnaká schéma, pri ktorej vychádzajú lepšie aj ťažkí konzumenti, je typickým varovaním pred skreslením. Medzi abstinentmi bývajú ľudia, ktorí prestali piť pre chorobu, a eGFR z kreatinínu závisí od svalovej hmoty, ktorá pri dlhodobom pití ubúda. Ide o našu interpretáciu, no zhoduje sa s tým, čo genetické analýzy ukázali pri srdci.</p>
<h3>Kde alkohol obličkám preukázateľne prekáža</h3>
<p>Istejšie než priamy účinok na filtráciu sú nepriame cesty. Vyšší krvný tlak urýchľuje stratu funkcie obličiek a sťažuje liečbu. Po väčšej dávke alkoholu hrozí dehydratácia, vracanie a hypotenzia, ktoré sa pri blokátore systému renín-angiotenzín, diuretiku a nesteroidnom antireumatiku môžu zmeniť na akútne poškodenie obličiek. U pacienta liečeného inhibítorom SGLT2 zvyšuje nadmerné pitie spolu s hladovaním riziko ketoacidózy, ktorá môže prebiehať s takmer normálnou glykémiou. Pri nejasnej acidóze sa preto treba pýtať aj na alkohol.</p>
<h3>Dialýza</h3>
<p>Prvá veľká analýza u hemodialyzovaných, kohorta DIET-HD so 7 917 pacientmi z Európy a Argentíny, nezistila súvislosť medzi miernym pitím a úmrtnosťou. HR bol 0,96 (95 % IS 0,87 až 1,06) u príležitostných a 1,05 (0,88 až 1,26) u pravidelných konzumentov s priemerom 26 g denne [10]. Tento výsledok nedokazuje bezpečnosť, ťažké pitie bolo v súbore zriedkavé. Zároveň však neposkytuje dôvod strašiť dialyzovaného pacienta príležitostným prípitkom. Dôležitejšie je, že nápoj patrí do denného príjmu tekutín a niektoré druhy prinášajú aj draslík, fosfáty alebo cukor.</p>
<h3>Transplantácia</h3>
<p>V holandskej kohorte 600 príjemcov obličky sa mierne pitie spájalo s nižšou úmrtnosťou (HR 0,40; 95 % IS 0,2 až 0,8), so zlyhaním štepu nesúviselo [11]. Autori z toho vyvodili, že rada nepiť je po transplantácii neopodstatnená. Vzhľadom na to, čo dnes vieme o skreslení pri miernych konzumentoch, by sme taký záver neurobili. Primeraná je stredná cesta: alkohol ako prevenciu neodporúčať, na príležitostnú malú dávku pri stabilnom štepe a zdravej pečeni nereagovať zákazom bez dôvodu a pýtať sa na pravidelnosť užívania liekov.</p>
<h2>Kanabis a srdce: asociácia, ktorú treba brať vážne</h2>
<p>Metaanalýza 24 štúdií z rokov 2016 až 2023 spojila užívanie kanabisu s vyšším rizikom akútneho koronárneho syndrómu (RR 1,29; 95 % IS 1,05 až 1,59), cievnej mozgovej príhody (1,20; 1,13 až 1,26) a úmrtia zo srdcovocievnych príčin (2,10; 1,29 až 3,42). Zahŕňala však 17 prierezových štúdií, v ktorých sa časová následnosť určiť nedá [12].</p>
<p>V prierezovom prieskume 434 104 dospelých Američanov sa každodenné užívanie spájalo s infarktom myokardu (OR 1,25; 1,07 až 1,46) aj s cievnou mozgovou príhodou (OR 1,42; 1,20 až 1,68). Podobný vzťah sa našiel aj u ľudí, ktorí nikdy nefajčili tabak, takže samotné fajčenie ho nevysvetľuje [13]. Údaje o chorobách aj užívaní však pochádzali od samotných účastníkov.</p>
<p>Odborníci na liečbu závislostí a kanabinoidy, ktorých oslovil Medscape, usmernenie kritizujú. Podľa nich preceňuje dôkazy, pretože kanabis môžu častejšie užívať ľudia, ktorí sú už chorí, a chýbajú údaje o dávke a spôsobe užívania [3]. Námietka o kauzalite je oprávnená. Trieda 2a a úroveň B-NR ju však v podstate priznávajú. Usmernenie nehovorí, že kanabis infarkt preukázateľne spôsobuje, ale že vynechať časté užívanie je rozumné.</p>
<p>Absolútny význam týchto čísel závisí od východiskového rizika. Relatívny vzostup o 20 až 30 % znamená u zdravého tridsiatnika málo, u päťdesiatnika s diabetom a CKD podstatne viac, pretože jeho základné riziko je niekoľkonásobne vyššie. Ide o úvahu, samostatný odhad pre ľudí s CKD v týchto štúdiách nie je.</p>
<p>K opatrnosti v opačnom smere nabáda randomizovaná krížená štúdia, v ktorej sa po inhalovanom kanabise nezistilo viac predčasných sťahov. Rozobrali sme ju <a href="article.php?slug=kanabis-inhalacia-kardialna-ektopia-randomizovana-crossover">osobitne</a>. Krátkodobý arytmický ukazovateľ však nevypovedá o infarkte po rokoch užívania.</p>
<h2>Kanabis pri chorobe obličiek</h2>
<h3>Funkcia obličiek</h3>
<p>Údaje sú rozporné a malé. V baltimorskej kohorte 1 521 dospelých bez CKD sa pravidelné užívanie nespájalo s novou CKD (OR 0,79; 95 % IS 0,37 až 1,68), rýchlym poklesom funkcie ani s albuminúriou [14]. V kohorte ľudí po hospitalizácii klesala eGFR u užívateľov, ktorí už CKD mali, o 1,3 ml/min/1,73 m² za rok rýchlejšie. Išlo však iba o 19 osôb a riziko definovanej progresie sa významne nelíšilo [15].</p>
<p>Inou kapitolou sú syntetické kanabinoidy. Americké úrady opísali v roku 2012 sériu 16 prípadov akútneho poškodenia obličiek po ich užití [16]. Pri nejasnom akútnom poškodení obličiek u mladého človeka sa na ne treba pýtať priamo, pretože bežný toxikologický skríning na tetrahydrokanabinol ich nemusí zachytiť.</p>
<p>K akútnemu poškodeniu obličiek vedie aj kanabinoidový hyperemetický syndróm. Pri dlhoročnom dennom užívaní sa objavujú záchvaty neutíchajúceho vracania, úľavu prináša horúca sprcha. Opísaný 25-ročný muž mal pri prijatí kreatinín 3,21 mg/dl, teda asi 284 µmol/l, a autori našli ďalších päť podobných prípadov [17]. Pacient s opakovaným vracaním a prerenálnym zlyhaním preto potrebuje otázku na kanabis skôr než ďalšiu gastroskopiu.</p>
<h3>Dialýza a tlmenie príznakov</h3>
<p>Pacienti v pokročilých štádiách CKD kanabis neužívajú vždy rekreačne. Hľadajú úľavu od bolesti, svrbenia, nevoľnosti a nechutenstva, ktoré sa často liečia nedostatočne. Prehľady pre nefrológov možný prínos pripúšťajú, no upozorňujú na chýbajúce štúdie priamo u ľudí s CKD [18, 19].</p>
<p>V americkej štúdii HOPE uviedlo súčasné užívanie 102 zo 643 hemodialyzovaných s chronickou bolesťou, teda 16 %. Boli mladší a častejšie udávali depresiu a úzkosť, fajčenie aj pitie alkoholu. Odpoveď na psychologickú liečbu bolesti sa užívaním nezmenila [20]. Pre lekára z toho plynie jednoduchý záver: otázka na kanabis má byť aj otázkou na bolesť, náladu a spánok. Kto odpovie áno, často opisuje neliečený príznak.</p>
<h3>Po transplantácii: interakcia, ktorú nemožno prehliadnuť</h3>
<p>Najpraktickejšie zistenie celej témy sa netýka srdca. Kanabidiol (CBD) výrazne zvyšuje koncentráciu takrolimu. V štúdii fázy I s 12 zdravými dobrovoľníkmi stúpla po dvoch týždňoch podávania kanabidiolu 5 mg/kg dvakrát denne maximálna koncentrácia takrolimu 4,2-násobne a celková expozícia 3,1-násobne [21]. Prvý opísaný pacient, ktorý užíval 2 000 až 2 900 mg kanabidiolu denne pre epilepsiu, mal koncentráciu takrolimu prepočítanú na dávku približne trojnásobnú [22].</p>
<p>Ide o vysoké, liečebné dávky. Voľnopredajné oleje obsahujú zvyčajne menej, ich zloženie však býva neisté a pri takrolime s úzkym terapeutickým rozpätím to nestačí na upokojenie. Prípravok s CBD patrí do liekovej anamnézy rovnako ako klaritromycín alebo grapefruit.</p>
<p>Pri výsledkoch štepu záleží na tom, koho štúdie sledovali:</p>
<ul>
<li>Metaanalýza štyroch kohort s 55 897 príjemcami spojila užívanie kanabisu s vyšším rizikom zlyhania štepu po cenzúrovaní úmrtia (OR 1,72; 95 % IS 1,13 až 2,60), s úmrtnosťou nie [23].</li>
<li>V americkom registri mala závislosť alebo škodlivé užívanie zistené v prvom roku po transplantácii vzťah k zlyhaniu štepu (HR 2,29; 1,59 až 3,32) aj k úmrtiu (HR 1,79; 1,06 až 3,04). Rovnaká diagnóza pred transplantáciou s výsledkami prvého roka nesúvisela [24].</li>
<li>V Toronte sa užívanie spájalo s biopsiou potvrdenou akútnou rejekciou (HR 1,55; 1,06 až 2,27), s celkovým zlyhaním štepu nie [25].</li>
<li>V newyorskom centre sa u 526 transplantovaných rozdiel v zlyhaní štepu nenašiel (HR 0,83; 0,31 až 2,20). Autori uzatvárajú, že samotné užívanie kanabisu nemá byť prekážkou zaradenia na čakaciu listinu, upozorňujú však na malú štatistickú silu [26].</li>
</ul>
<p>Rozdiel medzi diagnostikovanou závislosťou a príležitostným užívaním je zrejme podstatnejší než samotná odpoveď áno alebo nie. Rizikom môže byť aj vynechávanie liekov či iné sprievodné okolnosti.</p>
<h2>Ako to preniesť do ambulancie</h2>
<ol>
<li><strong>Pýtať sa všetkých a bez hodnotenia.</strong> Koľko dní v týždni, koľko naraz, čo presne a akým spôsobom. Pri kanabise rozlíšiť fajčenie, vaporizáciu, jedlé produkty, oleje s CBD a syntetické látky.</li>
<li><strong>Alkohol neponúkať ako prevenciu.</strong> Pri nekontrolovanej hypertenzii alebo fibrilácii predsiení je obmedzenie pitia plnohodnotnou súčasťou liečby, najmä pri viac ako dvoch nápojoch denne.</li>
<li><strong>Nesľubovať obličkový prínos ani katastrofu.</strong> Pozorovacie údaje o alkohole a CKD neoprávňujú na jedno ani druhé.</li>
<li><strong>Pred CBD skontrolovať lieky.</strong> Pri takrolime treba počítať so zvýšením koncentrácie, kontrolovať ju pri začatí aj ukončení užívania a dávku upraviť podľa výsledku.</li>
<li><strong>Myslieť na závislosť.</strong> U človeka fyzicky závislého od alkoholu môže náhle vysadenie vyvolať kŕče alebo delírium. Abstinencia potrebuje plán, nie iba odporúčanie.</li>
<li><strong>Kandidáta transplantácie nevylúčiť automaticky.</strong> Rozhodujú vzorec užívania, spolupráca, psychosociálne zázemie a pravidlá centra.</li>
</ol>
<h3>Ako to môže znieť</h3>
<p>Pri alkohole: „Kedysi sa hovorilo, že pohár vína chráni srdce. Novšie údaje to nepotvrdili. Ak nepijete, nemáte dôvod začať. Ak pijete, pozrime sa, koľko to v skutočnosti je a či to nesúvisí s vaším tlakom.“ Pri kanabise: „Pýtam sa každého, nie iba vás. Potrebujem to vedieť pre lieky na štep, lebo niektoré prípravky z konope menia ich hladinu.“ Pacient, ktorý sa bojí odsúdenia alebo vyradenia z čakacej listiny, užívanie zatají a interakciu odhalí až tremor alebo vzostup kreatinínu.</p>
<h2>Hranice tohto prehľadu</h2>
<p>Úplný text usmernenia bol na stránkach vydavateľov pre automatizovaný prístup nedostupný. Znenie odporúčaní sme overili v oficiálnom vreckovom sprievodcovi a v tlačovej správe AHA, podrobnosti sprievodného textu nie. Údaje o kanabise pochádzajú prevažne z USA a Kanady, kde sa líši legislatíva, sila produktov aj ochota užívanie priznať. Osobitné odporúčania pre CKD v prehľade odporúčaní o alkohole a kanabise nie sú, praktické body pre dialýzu a transplantáciu sú preto odbornou interpretáciou.</p>
<h2>Záver</h2>
<p>Usmernenie ukončilo éru, v ktorej lekár mohol s pokojným svedomím povedať, že pohár vína prospieva srdcu. Ku kanabisu pristupuje opatrnejšie a svoju neistotu priznáva. V nefrologickej ambulancii k tomu patrí ešte jedna otázka, ktorú kardiologický dokument neobsahuje: neužívate popri takrolime nejaký prípravok s CBD?</p>
<h2>Súvisiace články</h2>
<ul>
<li><a href="article.php?slug=alkohol-zdravy-napoj-medicinske-odporucania">Alkohol ako „zdravý nápoj“: prečo sa medicínske odporúčania menia</a></li>
<li><a href="article.php?slug=kanabis-inhalacia-kardialna-ektopia-randomizovana-crossover">Inhalovaný kanabis a kardiálna ektopia</a></li>
<li><a href="article.php?slug=kanabis-polyfarmacia-vedenie-vozidla-starsi-pacienti">Kanabis, polyfarmácia a vedenie vozidla u starších pacientov</a></li>
</ul>
<h2>Zdroje</h2>
<ol>
<li><small><em>Amit Khera, Heather M Johnson, Leslee J Shaw, Venu Menon, Garima Sharma, Karen P Alexander, Norrina B Allen, Cheryl A M Anderson, Carissa M Baker-Smith, Sarah J Billups, Michael J Blaha, LaPrincess C Brewer, Leslie Cho, Erin P Ferranti, Afshan B Hameed, Beverly Hess, Stuart M Katz, Katherine A Kirley, Ambar Kulshreshtha, Viet T Le, Khurram Nasir, Kristina S Petersen, Rachel L Schunder, Michael D Shapiro, Jared A Spitz, Andrew H Tran, Colleen Walsh-Irwin, John T Wilkins. 2026 ACC/AHA/AAFP/AANP/ACCP/ACOG/AMA/ASPC/PCNA Guideline on the Primary Prevention of Cardiovascular Disease: A Report of the American College of Cardiology/American Heart Association Joint Committee on Clinical Practice Guidelines. Circulation. 2026. <a href="https://doi.org/10.1161/CIR.0000000000001498" target="_blank" rel="noopener noreferrer">DOI 10.1161/CIR.0000000000001498</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43165698/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>ACC/AHA Primary Prevention of Cardiovascular Disease Guideline Pocket Guide. Guideline Central, 2026, časť 4.3. Citované 29. 12. 2026. <a href="https://www.guidelinecentral.com/guideline/6951/pocket-guide/7494/" target="_blank" rel="noopener noreferrer">Guideline Central</a></em></small></li>
<li><small><em>Lois Anzelowitz Levine. About That ‘Heart-Healthy’ Glass of Wine Every Night (and That Weed Habit). Medscape, 16. 12. 2026. Sekundárny zdroj. <a href="https://www.medscape.com/viewarticle/about-heart-healthy-glass-wine-every-night-and-weed-habit-2026a1001ct7" target="_blank" rel="noopener noreferrer">Medscape</a></em></small></li>
<li><small><em>American Heart Association. Vanquish vices to prevent heart disease and stroke. Tlačová správa, 10. 12. 2026. <a href="https://newsroom.heart.org/news/vanquish-vices-to-prevent-heart-disease-and-stroke" target="_blank" rel="noopener noreferrer">AHA Newsroom</a></em></small></li>
<li><small><em>Aleksandr Voskoboinik, Jonathan M Kalman, Anurika De Silva, Thomas Nicholls, Benedict Costello, Shane Nanayakkara, Sandeep Prabhu, Dion Stub, Sonia Azzopardi, Donna Vizi, Geoffrey Wong, Chrishan Nalliah, Hariharan Sugumar, Michael Wong, Emily Kotschet, David Kaye, Andrew J Taylor, Peter M Kistler. Alcohol Abstinence in Drinkers with Atrial Fibrillation. The New England journal of medicine. 2020, 382(1), 20-28. <a href="https://doi.org/10.1056/NEJMoa1817591" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa1817591</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31893513/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Kiran J Biddinger, Connor A Emdin, Mary E Haas, Minxian Wang, George Hindy, Patrick T Ellinor, Sekar Kathiresan, Amit V Khera, Krishna G Aragam. Association of Habitual Alcohol Intake With Risk of Cardiovascular Disease. JAMA network open. 2022, 5(3), e223849. <a href="https://doi.org/10.1001/jamanetworkopen.2022.3849" target="_blank" rel="noopener noreferrer">DOI 10.1001/jamanetworkopen.2022.3849</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35333364/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8956974/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Michael Roerecke, Janusz Kaczorowski, Sheldon W Tobe, Gerrit Gmel, Omer S M Hasan, Jürgen Rehm. The effect of a reduction in alcohol consumption on blood pressure: a systematic review and meta-analysis. The Lancet. Public health. 2017, 2(2), e108-e120. <a href="https://doi.org/10.1016/S2468-2667(17)30003-8" target="_blank" rel="noopener noreferrer">DOI 10.1016/S2468-2667(17)30003-8</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/29253389/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC6118407/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>H C Yuan, Q T Yu, H Bai, H Z Xu, P Gu, L Y Chen. Alcohol intake and the risk of chronic kidney disease: results from a systematic review and dose-response meta-analysis. European journal of clinical nutrition. 2021, 75(11), 1555-1567. <a href="https://doi.org/10.1038/s41430-021-00873-x" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41430-021-00873-x</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33674776/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Ryohei Yamamoto, Qinyan Li, Naoko Otsuki, Maki Shinzawa, Makoto Yamaguchi, Minako Wakasugi, Yasuyuki Nagasawa, Yoshitaka Isaka. A Dose-Dependent Association between Alcohol Consumption and Incidence of Proteinuria and Low Glomerular Filtration Rate: A Systematic Review and Meta-Analysis of Cohort Studies. Nutrients. 2023, 15(7), 1592. <a href="https://doi.org/10.3390/nu15071592" target="_blank" rel="noopener noreferrer">DOI 10.3390/nu15071592</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37049433/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10097279/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Pierre-Henri Heitz, Amélie Bernier-Jean, Valeria Saglimbene, Giovanni F M Strippoli. Association between Alcohol Consumption and All-Cause Mortality in Patients Undergoing Hemodialysis: A Survival Analysis from the DIET-HD Cohort. Clinical journal of the American Society of Nephrology. 2026, 21(7), 1166-1176. <a href="https://doi.org/10.2215/CJN.0000001052" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.0000001052</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41931367/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13379134/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Dorien M Zelle, Pramod K Agarwal, Jessica L Pinto Ramirez, Jaap J Homan van der Heide, Eva Corpeleijn, Reinold O B Gans, Gerjan Navis, Stephan J L Bakker. Alcohol consumption, new onset of diabetes after transplantation, and all-cause mortality in renal transplant recipients. Transplantation. 2011, 92(2), 203-9. <a href="https://doi.org/10.1097/TP.0b013e318222ca10" target="_blank" rel="noopener noreferrer">DOI 10.1097/TP.0b013e318222ca10</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/21685828/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Wilhelm Storck, Meyer Elbaz, Cécile Vindis, Amélia Déguilhem, Maryse Lapeyre-Mestre, Emilie Jouanjus. Cardiovascular risk associated with the use of cannabis and cannabinoids: a systematic review and meta-analysis. Heart. 2025, 111(22), 1047-1056. <a href="https://doi.org/10.1136/heartjnl-2024-325429" target="_blank" rel="noopener noreferrer">DOI 10.1136/heartjnl-2024-325429</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40527600/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Abra M Jeffers, Stanton Glantz, Amy L Byers, Salomeh Keyhani. Association of Cannabis Use With Cardiovascular Outcomes Among US Adults. Journal of the American Heart Association. 2024, 13(5), e030178. <a href="https://doi.org/10.1161/JAHA.123.030178" target="_blank" rel="noopener noreferrer">DOI 10.1161/JAHA.123.030178</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38415581/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10944074/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Flor Alvarado, Dingfen Han, Alan B Zonderman, Michele K Evans, Deidra C Crews. Evaluating the Association of Cannabis Use and Longitudinal Kidney Outcomes. Cannabis and cannabinoid research. 2026, 11(5), 377-384. <a href="https://doi.org/10.1177/25785125251363813" target="_blank" rel="noopener noreferrer">DOI 10.1177/25785125251363813</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40735771/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13882894/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Joshua L Rein, Hui Zeng, Georgia Brown Faulkner, Kinsuk Chauhan, Edward D Siew, Mark M Wurfel, Amit X Garg, Thida C Tan, James S Kaufman, Vernon M Chinchilli, Steven G Coca. A Retrospective Cohort Study That Examined the Impact of Cannabis Consumption on Long-Term Kidney Outcomes. Cannabis and cannabinoid research. 2024, 9(2), 635-645. <a href="https://doi.org/10.1089/can.2022.0141" target="_blank" rel="noopener noreferrer">DOI 10.1089/can.2022.0141</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36791309/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10998018/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Centers for Disease Control and Prevention (CDC). Acute kidney injury associated with synthetic cannabinoid use--multiple states, 2012. MMWR. Morbidity and mortality weekly report. 2013, 62(6), 93-8. <a href="https://pubmed.ncbi.nlm.nih.gov/23407124/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC4604808/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Joseph Habboushe, Jennifer Sedor. Cannabinoid hyperemesis acute renal failure: a common sequela of cannabinoid hyperemesis syndrome. The American journal of emergency medicine. 2014, 32(6), 690.e1-2. <a href="https://doi.org/10.1016/j.ajem.2013.12.013" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ajem.2013.12.013</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/24418446/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Joshua L Rein, Christina M Wyatt. Marijuana and Cannabinoids in ESRD and Earlier Stages of CKD. American journal of kidney diseases. 2018, 71(2), 267-274. <a href="https://doi.org/10.1053/j.ajkd.2017.06.020" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2017.06.020</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/28811049/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Joshua L Rein. The nephrologist's guide to cannabis and cannabinoids. Current opinion in nephrology and hypertension. 2020, 29(2), 248-257. <a href="https://doi.org/10.1097/MNH.0000000000000590" target="_blank" rel="noopener noreferrer">DOI 10.1097/MNH.0000000000000590</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31972598/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC7012334/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Jennifer S Scherer, Wenbo Wu, James B Wetmore, Chris Holden, Jane M Liebschutz, Elenore P Bhatraju, Kerri L Cavanaugh, Will Becker, Benjamin J Morasco, Monica Radford, Martin Cheatle, Caroline Wilkie, Joanna Walsh, Jesse Y Hsu, Laura M Dember, Paul L Kimmel, Sahir Kalim, David M Charytan. Cannabis Use Among People Receiving Maintenance Hemodialysis with Chronic Pain. Kidney360. 2026, 7(11), 2536-2548. <a href="https://doi.org/10.34067/KID.0000001198" target="_blank" rel="noopener noreferrer">DOI 10.34067/KID.0000001198</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42228518/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13777179/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Gerald C So, Jessica Bo Li Lu, Sachiko Koyama, Ying-Hua Cheng, Debora L Gisch, Kelsey McClara, Paul R Dexter, Asif A Sharfuddin, Jumar Etkins, Emma M Tillman, Travis R Beamon, Zachary Cowsert, Jennifer S Stuart, Zeruesenay Desta, Michael T Eadon. A Phase I Trial of the Pharmacokinetic Interaction Between Cannabidiol and Tacrolimus. Clinical pharmacology and therapeutics. 2025, 117(3), 716-723. <a href="https://doi.org/10.1002/cpt.3504" target="_blank" rel="noopener noreferrer">DOI 10.1002/cpt.3504</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39601108/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11835423/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Abbie D Leino, Chie Emoto, Tsuyoshi Fukuda, Michael Privitera, Alexander A Vinks, Rita R Alloway. Evidence of a clinically significant drug-drug interaction between cannabidiol and tacrolimus. American journal of transplantation. 2019, 19(10), 2944-2948. <a href="https://doi.org/10.1111/ajt.15398" target="_blank" rel="noopener noreferrer">DOI 10.1111/ajt.15398</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31012522/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Pradeep K Vaitla, Charat Thongprayoon, Panupong Hansrivijit, Swetha R Kanduri, Karthik Kovvuru, Franco H Cabeza Rivera, Liam D Cato, Vishnu Garla, Kanramon Watthanasuntorn, Karn Wijarnpreecha, Api Chewcharat, Narothama Reddy Aeddula, Tarun Bathini, Felicitas L Koller, Praise Matemavi, Wisit Cheungpasitporn. Epidemiology of cannabis use and associated outcomes among kidney transplant recipients: A meta-analysis. Journal of evidence-based medicine. 2021, 14(2), 90-96. <a href="https://doi.org/10.1111/jebm.12401" target="_blank" rel="noopener noreferrer">DOI 10.1111/jebm.12401</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32558277/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Tarek Alhamad, Farrukh M Koraishy, Ngan N Lam, Sreelatha Katari, Abhijit S Naik, Mark A Schnitzler, Huiling Xiao, David A Axelrod, Vikas R Dharnidharka, Henry Randall, Rosemary Ouseph, Dorry L Segev, Daniel C Brennan, Radhika Devraj, Bertram L Kasiske, Krista L Lentine. Cannabis Dependence or Abuse in Kidney Transplantation: Implications for Posttransplant Outcomes. Transplantation. 2019, 103(11), 2373-2382. <a href="https://doi.org/10.1097/TP.0000000000002599" target="_blank" rel="noopener noreferrer">DOI 10.1097/TP.0000000000002599</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30747847/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC6679817/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Sonia Rodríguez-Ramírez, Evan Tang, Yanhong Li, Olusegun Famure, Istvan Mucsi, Sang Joseph Kim. Cannabis use is associated with reduced access to kidney transplantation and an increased risk of acute rejection post-transplant. Clinical transplantation. 2024, 38(2), e15264. <a href="https://doi.org/10.1111/ctr.15264" target="_blank" rel="noopener noreferrer">DOI 10.1111/ctr.15264</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38375934/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Danielle S Kroll, Kyle J Woodward, Syed Ali Husain. Association of Cannabis Use with Access to Kidney Transplantation and Post-Transplant Outcomes. Kidney360. 2025, 6(9), 1596-1598. <a href="https://doi.org/10.34067/KID.0000000858" target="_blank" rel="noopener noreferrer">DOI 10.34067/KID.0000000858</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40465402/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12483045/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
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
    'log_prefix' => 'add_alkohol-kanabis-usmernenie-acc-aha-2026-ckd-transplantacia_article',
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
