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

$articles = [];

$articles[] = [
    'title'        => 'Hemofiltre PMMA a AN69ST pri septickom akútnom poškodení obličiek',
    'slug'         => 'pmma-an69st-septicke-poskodenie-obliciek',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'V kohorte 194 pacientov so septickým akútnym poškodením obličiek bol odhad rozdielu v mortalite na jednotke intenzívnej starostlivosti medzi filtrami PMMA a AN69ST nepresný. Súčasne s membránou sa zmenili kritériá začatia liečby aj predpísaná dávka.',
    'content'      => <<<'HTML'
<p>Hemofiltre z polymetylmetakrylátu (PMMA) a s povrchovo upravenou polyakrylonitrilovou membránou AN69 (AN69ST) majú pri kontinuálnej náhrade funkcie obličiek odlišný adsorpčný klírens niektorých zápalových mediátorov. Fukuda a spoluautori porovnali obe membrány u 194 pacientov so septickým akútnym poškodením obličiek. Po zohľadnení meraných rozdielov medzi skupinami bol odhad rozdielu v mortalite na jednotke intenzívnej starostlivosti nepresný. Zároveň s membránou sa zmenili kritériá začatia liečby aj predpísaná dávka. Priame klinické porovnania zatiaľ dávajú príliš neisté výsledky na to, aby sa podľa typu membrány alebo východiskovej funkcie obličiek dala predvídať výhoda v prežívaní. [1, 2, 3]</p>
<figure>
<img src="img/pmma-an69st-septicke-poskodenie-obliciek.png" alt="Dve štylizované membránové štruktúry s odlišnou textúrou pripomínajú rozdielne adsorpčné vlastnosti hemofiltrov." width="1600" height="1000">
<figcaption>
Ilustračná scéna s dvoma štylizovanými membránami a časticami pri ich povrchu.
</figcaption>
</figure>
<h2>Voľba filtra pri indikovanej liečbe</h2>
<p>Otázka výberu filtra sa týka dospelých so sepsou a akútnym poškodením obličiek (AKI), ktorí už potrebujú kontinuálnu náhradu funkcie obličiek (CKRT, z angl. <em>continuous kidney replacement therapy</em>). Lekár potrebuje predpísať liečbu, ktorá zvládne poruchu vnútorného prostredia a umožní riadiť bilanciu tekutín. Ak má pracovisko dva kompatibilné hemofiltre, môže zvažovať, či odlišná adsorpcia zápalových mediátorov pridáva klinický prínos k samotnej náhrade funkcie obličiek. Práve na túto druhú otázku sa pokúšajú odpovedať priame porovnania membrán. [1, 2, 3, 12, 14]</p>
<p>Pri hemofiltrácii prechádzajú rozpustené látky cez membránu spolu s vodou. Pri hemodiafiltrácii sa uplatňuje aj difúzia. Pri adsorpcii sa časť látok viaže na membránový materiál. Rozdiel medzi koncentráciou mediátora na vstupe a výstupe filtra treba pri hodnotení adsorpcie posúdiť spolu s množstvom, ktoré prešlo do filtrátu, a s prietokmi v okruhu. Nakamura a spoluautori takto odhadovali adsorpčný klírens z odberov krvi a filtrátu. Systémová koncentrácia u pacienta má širší význam. Ovplyvňuje ju aj tvorba mediátora, jeho distribúcia a prirodzená eliminácia. Z merania na filtri preto nemožno priamo usudzovať na prognózu pacienta. [2, 4, 5, 6, 7, 14]</p>
<p>Rozdiel medzi materiálmi sa ukázal aj na konkrétnych molekulách. V pilotnom randomizovanom skúšaní bol adsorpčný klírens interleukínu 6 (IL-6) vyšší pri PMMA v prvom časovom okne. V druhom sa štatisticky významný rozdiel nepreukázal. Pri AN69ST bol vyšší napríklad pre interleukín 8 a jadrový proteín HMGB1 (z angl. <em>high mobility group box 1</em>), ktorý sa pri poškodení tkanív môže podieľať na zápalovej signalizácii. Väzbu HMGB1 na AN69ST pozorovali aj v experimentálnom okruhu. Staršia jednoramenná kohorta pri liečbe septického šoku zaznamenala pokles IL-6 a skoré hemodynamické zmeny počas hemodiafiltrácie s PMMA. Pacienti pritom súčasne dostávali ďalšiu intenzívnu liečbu. Tieto zistenia umožňujú zostaviť mechanistickú hypotézu. Na výber filtra podľa koncentrácie konkrétneho mediátora by bolo treba preukázať, že taký výber zlepšuje výsledok dôležitý pre pacienta. [2, 4, 5]</p>
<h2>Jedno pracovisko, dve obdobia</h2>
<p>Fukuda a spoluautori preskúmali záznamy univerzitnej nemocnice v japonskom Kurume od apríla 2010 do decembra 2024. Zo 264 pacientov liečených kontinuálnou metódou na jednotke intenzívnej starostlivosti (JIS) splnilo kritériá pre analýzu 194. Vyžadoval sa pobyt na JIS aspoň 48 hodín, septické AKI a použitie jednej z dvoch membrán. Vylúčení boli pacienti liečení udržiavacou dialýzou, pacienti bez dostupných údajov o východiskovej funkcii obličiek a pacienti prijatí primárne pre pneumóniu pri ochorení COVID-19 (z angl. <em>coronavirus disease 2019</em>). Medián veku bol 73 rokov. Sledovanie sa končilo úmrtím na JIS alebo odchodom z nej. [1]</p>
<p>Pracovisko používalo PMMA do konca roka 2018 a od januára 2019 prešlo na AN69ST. Každý zo 131 pacientov s PMMA patril do staršieho obdobia a každý zo 63 pacientov s AN69ST do novšieho. Výber filtra určovalo vybavenie pracoviska. Tým sa obmedzila možnosť, že lekár vyberal membránu podľa prognózy jednotlivca, typ filtra sa však úplne prekryl s obdobím liečby. Pred zmenou pracovisko začínalo kontinuálnu liečbu pri AKI u pacientov, ktorí po primeranom doplnení tekutín potrebovali vazopresory na udržanie stredného artériového tlaku aspoň 65 mm Hg. V roku 2019 pridalo ku kritériám koncentráciu laktátu v krvi aspoň 4 mmol/l. Priemerná predpísaná dávka bola 28,72 ± 7,00 ml/kg/h pri PMMA a 17,49 ± 4,63 ml/kg/h pri AN69ST (priemer ± smerodajná odchýlka). Antikoagulačný režim bol v oboch obdobiach rovnaký. Regionálnu citrátovú antikoaguláciu pracovisko v tejto kohorte nepoužilo. [1]</p>
<p>Skupina s AN69ST mala pred štatistickou úpravou vyšší laktát a vyššie skóre fyziologickej a chronickej závažnosti ochorenia (APACHE II, z angl. <em>Acute Physiology and Chronic Health Evaluation II</em>). Autori použili inverzné váženie podľa pravdepodobnosti použitia konkrétnej membrány. Súvislosť medzi membránou a mortalitou odhadli váženou logistickou regresiou. Pravdepodobnosť odhadovali z veku, pohlavia, skóre APACHE II, východiskovej odhadovanej glomerulovej filtrácie (eGFR), laktátu, C-reaktívneho proteínu a prítomnosti diabetu. Všetkých sedem premenných malo po vážení absolútny štandardizovaný rozdiel pod 0,1. Pri leukocytoch a trombocytoch rozdiely pretrvali. Vyváženie meraných parametrov zlepšilo porovnateľnosť skupín v týchto parametroch. Na oddelenie účinku membrány od času by bolo treba, aby sa oba filtre používali aj v rovnakom období. [1]</p>
<p>Do analýzy vstúpili iba pacienti, ktorí na JIS zostali aspoň 48 hodín a mali dohľadateľný údaj o funkcii obličiek pred prijatím. Ak sa napríklad medzi obdobiami menila dostupnosť predchádzajúcich laboratórnych výsledkov alebo podiel pacientov s veľmi skorým úmrtím, mohlo sa meniť aj zloženie hodnoteného súboru. Podmienka aspoň 48-hodinového pobytu zužuje záver najmä vo vzťahu k pacientom s veľmi rýchlym priebehom šoku. Štúdia zároveň v každom období sledovala len pacientov, u ktorých miestny tím už začal kontinuálnu liečbu. Z výsledku sa teda nedá spätne odvodzovať, komu mala byť táto liečba indikovaná. [1, 12]</p>
<h2>Mortalita a neistota odhadu</h2>
<p>Pred vážením zomrelo na JIS 38 zo 131 pacientov pri PMMA (29,0 %) a 25 zo 63 pri AN69ST (39,7 %). Hrubý rozdiel predstavoval 10,7 percentuálneho bodu. Po vážení autori uviedli 30,7 % pri PMMA a 37,4 % pri AN69ST. Vážené percentá sú odhady pre štatisticky prepočítané skupiny. Pôvodné počty 131 a 63 preto patria k hrubým podielom. Vážený pomer šancí úmrtia pre AN69ST voči PMMA bol 1,33 (95 % interval spoľahlivosti 0,65 až 2,72, p = 0,434). Dodatočná úprava o leukocyty a trombocyty viedla k podobnému odhadu 1,32 (95 % interval spoľahlivosti 0,64 až 2,75). [1]</p>
<p>Interval pripúšťa nižšie aj podstatne vyššie šance úmrtia pri AN69ST. Pomer šancí porovnáva šance úmrtia medzi skupinami. Pri takto častej udalosti sa jeho hodnota môže od pomeru rizík citeľne líšiť. Dizajn navyše umožňuje, aby časť rozdielu vznikla pri odlišnom výbere pacientov, inej dávke alebo ďalších zmenách starostlivosti. Autori hodnotili iba mortalitu na JIS. Dvaja pacienti s rovnakým časom úmrtia od začatia liečby mohli byť v tomto ukazovateli zaradení odlišne podľa toho, či ešte ležali na JIS. Pri porovnaní s 28-dňovou mortalitou v ďalších prácach treba zohľadniť tento rozdiel v sledovaní. [1, 2, 3]</p>
<p>V práci chýbajú údaje o podanej dávke, životnosti filtra, zrážaní okruhu a neplánovaných výmenách. Nebolo možné porovnať ani nemocničnú mortalitu, mortalitu v pevnom časovom horizonte alebo zotavenie funkcie obličiek po prepustení z JIS. Práve výdrž okruhu môže byť pre pracovisko dôležitá aj v prípade, ak by bola mortalita podobná. Časté prerušenia sa premietajú do podanej dávky a pri porovnávaní historických súborov môžu skresliť hodnotenie podľa predpisu. Z tejto kohorty sa preto dá hodnotiť asociácia s mortalitou na JIS, kým bezpečnostný a prevádzkový profil oboch filtrov zostáva predmetom samostatného porovnania. [1, 2, 14]</p>
<h2>Hranica glomerulovej filtrácie zatiaľ voľbu filtra neurčuje</h2>
<p>Za východiskovú eGFR autori považovali najvyššiu dostupnú hodnotu za rok pred prijatím do nemocnice. Zodpovedajúcu koncentráciu kreatinínu použili ako referenčnú hodnotu pri určovaní AKI. Taký postup môže obmedziť vplyv už prebiehajúceho akútneho zhoršenia, no môže tiež vybrať hodnotu vyššiu, než bola pre pacienta obvyklá. V kategórii pod 60 ml/min/1,73 m² bolo pred vážením 42 pacientov s PMMA a 25 s AN69ST. Pretrvávanie zníženej filtrácie najmenej tri mesiace autori nevedeli potvrdiť u všetkých. Výsledok pre túto kategóriu preto nemožno označiť za výsledok pre pacientov s preukázanou chronickou chorobou obličiek (CKD, z angl. <em>chronic kidney disease</em>). [1]</p>
<p>Autori najprv modelovali eGFR ako spojitú premennú. Interakčný pomer šancí na 1 ml/min/1,73 m² eGFR bol 1,021 (95 % interval spoľahlivosti 0,997 až 1,047). Po rozdelení súboru podľa hranice 60 ml/min/1,73 m² bol pomer šancí pre interakciu 0,239 (95 % interval spoľahlivosti 0,059 až 0,975, p = 0,048). Toto číslo vyjadruje pomer dvoch odhadov asociácie medzi membránou a mortalitou, po jednom v každej kategórii. Samo o sebe nehovorí, o koľko klesla mortalita v nižšej kategórii. Pri opakovanom prevzorkovaní pacientov a novom odhade váh sa interval kategorizovanej interakcie rozšíril na 0,049 až 1,121 a zahŕňal hodnotu 1. Výsledok bol citlivý aj na spôsob váženia. Po obmedzení najvyšších váh na 99. percentile sa interval rozšíril tesne za 1, po obmedzení na 95. percentile zostal tesne pod 1. Analýzy boli exploračné bez korekcie viacnásobného testovania. [1]</p>
<p>Rozdielny profil mediátorov pri dlhodobo zníženej funkcii obličiek by mohol meniť odpoveď na adsorpčnú membránu. Ide o hypotézu, ktorú výsledok pri rozdelení podľa eGFR pomáha formulovať. Kohorta však koncentrácie IL-6 ani HMGB1 nemerala a štatistická opora pre interakciu závisela od zvoleného modelu a spôsobu odhadu intervalu spoľahlivosti. Pilotné randomizované skúšanie preukázalo rozdiely v adsorpčnom klírense, no neposkytlo potvrdenie, že by podľa tejto hranice eGFR bolo možné vybrať filter s lepším klinickým výsledkom. [1, 2, 5]</p>
<h2>Kde sa priame porovnania rozchádzajú</h2>
<p>V otvorenom pilotnom skúšaní v jednom centre vo Fukuoke Nakamura a spoluautori randomizovali 53 dospelých, z ktorých 52 vyhodnotili. Jeden pacient pridelený k PMMA zomrel pred prvým odberom a v analýzach chýbal. Kritériá umožňovali zaradiť aj pacientov predtým liečených udržiavacou dialýzou a pacientov so sepsou pri ochorení COVID-19. Pri oboch membránach sa použila kontinuálna hemodiafiltrácia. Primárnym ukazovateľom bol adsorpčný klírens cytokínov z odberov po 2 až 6 hodinách a po 12 až 24 hodinách. Skupina s AN69ST mala vyššie vstupné skóre orgánovej dysfunkcie (SOFA, z angl. <em>Sequential Organ Failure Assessment</em>). [2]</p>
<p>V 28-dňovom sledovaní zomrelo 13 z 26 analyzovaných pacientov s AN69ST a 8 z 26 s PMMA (50,0 % oproti 30,8 %, hrubý rozdiel 19,2 percentuálneho bodu). Z týchto počtov vychádza hrubý pomer šancí 2,25. Po úprave o vek a skóre SOFA autori uviedli bodový odhad 2,34 so širokým intervalom spoľahlivosti, ktorý zahŕňal hodnotu 1. Text výsledkov a tabuľka uvádzajú rozdielny hrubý odhad a odlišnú hornú hranicu intervalu po úprave. Mortalita bola sekundárnym ukazovateľom. Výsledok môžu ovplyvniť jednotlivé udalosti vrátane úmrtia pred odberom. Autori nepozorovali závažnú nežiaducu udalosť v žiadnom ramene. Vzorka poskytuje údaje o uskutočniteľnosti a adsorpcii, pri zriedkavých bezpečnostných udalostiach má však malú výpovednú hodnotu. [2]</p>
<p>V staršej retrospektívnej štúdii Kobashiho a spoluautorov sa poradie obrátilo. Zo 142 pacientov malo sepsu 78. V tejto podskupine bolo 44 pacientov s AN69ST a 34 s PMMA. Uvádzané 28-dňové prežívanie bolo 77,3 % pri AN69ST a 50,0 % pri PMMA. Tento rozdiel pochádza z nerandomizovaného porovnania. Odhady sa môžu líšiť aj pre odlišné indikačné kritériá, čas začatia liečby a zloženie skupín. Fukudova kohorta k tomu pridáva odlišný ukazovateľ, úmrtie pred odchodom z JIS. Pri takých rozdieloch by jednoduché zhrnutie hrubých podielov zamieňalo výsledky rôznych klinických otázok. [1, 2, 3]</p>
<h2>Čo pridávajú ďalšie adsorpčné postupy a štúdie dávky</h2>
<p>oXiris je ďalšia modifikovaná membrána s adsorpčnými vlastnosťami. Jej výsledky pomáhajú posúdiť, ako sa líši mechanistický účinok od klinickej účinnosti. V malom zaslepenom skríženom skúšaní Bromanovej skupiny pri septickom šoku klesol endotoxín v prvom období u siedmich z deviatich pacientov s oXiris a u jedného zo šiestich so štandardným filtrom. Prvý údaj zahŕňa aj dvoch pacientov zo zácvikovej fázy skúšania. V druhom období sa významný pokles endotoxínu ani cytokínov nepozoroval pri žiadnom filtri. V štúdii ENDoX v dvoch švajčiarskych centrách rozdelili 30 pacientov s ťažkým refraktérnym septickým šokom a vysokou aktivitou endotoxínu do troch ramien. Pri porovnaní oXiris, hemoperfúzie s adsorbentom a štandardnej starostlivosti sa rozdiel v zmene aktivity endotoxínu po 72 hodinách nepreukázal. Výsledky sa vzťahujú na rozdielne populácie a časové okná. [6, 7]</p>
<p>Metaanalýza Wangovej skupiny zahrnula 14 prác so 695 pacientmi celkovo. Súhrnný pomer šancí 28-dňového úmrtia pri oXiris oproti iným filtrom bol 0,53 (95 % interval spoľahlivosti 0,36 až 0,77). Väčšinu zahrnutých prác tvorili observačné štúdie. Pri samostatnom hodnotení randomizovaných prác sa rozdiel v 28-dňovej mortalite nepreukázal a istota dôkazov bola nízka až veľmi nízka. V novšej párovanej kohorte pacientov so septickým šokom a AKI zomrelo do 28 dní od prijatia na JIS 19 z 28 pacientov s oXiris a 37 z 53 so štandardným AN69ST. Upravený pomer rizík bol 0,95 (95 % interval spoľahlivosti 0,71 až 1,28). Bodový odhad absolútneho rozdielu zodpovedal poklesu o 2,0 percentuálneho bodu (95 % interval spoľahlivosti od poklesu o 23,2 po nárast o 19,3). Ani toto porovnanie nerozhoduje o PMMA. Ukazuje, aký rozdiel môže pri malej vzorke zostať otvorený, hoci bodový odhad leží blízko nulového účinku. [8, 9]</p>
<p>Rozdiel predpísanej dávky vo Fukudovej práci si zaslúži samostatnú pozornosť. V štúdii RENAL dosiahla 90-dňová mortalita 44,7 % pri oboch skúšaných intenzitách, 40 a 25 ml/kg/h. Zomrelo 322 zo 721 a 332 zo 743 pacientov s dostupným výsledkom. Pomer šancí bol 1,00 (95 % interval spoľahlivosti 0,81 až 1,23). Pri vyššej intenzite bola častejšia hypofosfatémia. V predčasne ukončenom skúšaní IVOIRE s pacientmi so septickým šokom a AKI sa pri 70 a 35 ml/kg/h po 28 dňoch pozorovala mortalita 37,9 % v skupine so 66 pacientmi a 40,8 % v skupine so 71 pacientmi (p = 0,94). Tieto skúšania znižujú vierohodnosť predstavy, že samotné zvýšenie intenzity nad bežný rozsah zlepší prežívanie. Vo Fukudovej kohorte však bola priemerná predpísaná dávka pri AN69ST nižšia než dávky v oboch týchto porovnaniach a podaná dávka nebola známa. Vplyv zmeny predpisu preto zostáva otvorený. [1, 10, 11]</p>
<h2>Dôsledky pre prax</h2>
<p>Odporúčania Surviving Sepsis Campaign z roku 2026 podmienene navrhujú nepoužívať postupy mimotelového očisťovania krvi vrátane hemoperfúzie, vysokodávkovej hemofiltrácie alebo výmeny plazmy ako doplnkovú liečbu sepsy či septického šoku. Istota dôkazov je veľmi nízka. Pri septickom AKI s indikáciou na náhradu funkcie obličiek pripúšťajú kontinuálnu aj intermitentnú metódu. Bez jednoznačnej indikácie podmienene navrhujú liečbu nezačínať. Výber hemofiltra pri už indikovanej kontinuálnej liečbe zostáva osobitným rozhodnutím. [12]</p>
<p>Pre pracovisko je priamo použiteľná kontrola, či liečba dosahuje stanovené ciele v bilancii tekutín, acidobázickej rovnováhe a elektrolytoch. Kidney Disease: Improving Global Outcomes (KDIGO) v platnom finálnom dokumente z roku 2012 odporúča pri AKI podaný objem efluentu 20 až 25 ml/kg/h a pravidelné hodnotenie skutočne podanej dávky. Pri hodnotení chodu liečby má preto význam vedieť, ako dlho okruh stál, prečo sa prerušil a aký bol výsledný priebeh ultrafiltrácie. Odborné usmernenie Ministerstva zdravotníctva Slovenskej republiky z roku 2024 rozlišuje kontinuálnu venovenóznu hemofiltráciu, hemodialýzu a hemodiafiltráciu od hemoperfúzie. Pri posudzovaní filtra má preto zmysel sledovať, či s ním pracovisko dokáže spoľahlivo podať predpísanú liečbu. Rozdiely v adsorpčnom klírense zatiaľ nedokladajú prednosť niektorej z membrán. [1, 2, 12, 14, 16]</p>
<p>Pri podozrení na nedostatočnú účinnosť liečby má zmysel najskôr rozlíšiť, či problém vznikol v cievnom prístupe, v priechodnosti okruhu alebo v samotnom predpise. Pri hodnotení koncentrácie látky v krvi treba zohľadniť aj prípadné prestoje a skutočne podanú dávku. Podobne by sa v porovnaní dvoch membrán mali oddelene zaznamenávať neplánované zmeny filtra, čas mimo liečby a dôvod jej ukončenia. Tieto údaje by umožnili posúdiť, či zdanlivá výhoda jednej membrány patrí jej materiálu alebo dlhšiemu času účinnej liečby. Fukudova kohorta tieto okolnosti nerozlišuje a pilotné skúšanie hodnotilo najmä skoré merania adsorpcie. [1, 2, 14]</p>
<p>Aj pri neprerušenom chode okruhu slúži objem efluentu ako približný ukazovateľ dávky. Pri predilúcii, teda pri podaní substitučného roztoku pred filtrom, sa krv pred prechodom filtrom zriedi. Rovnaký objem efluentu potom môže zodpovedať menšiemu klírensu rozpustenej látky. Podobne môže účinnosť počas výkonu klesať so zmenou priepustnosti membrány. Pri hodnotení dávky je preto potrebné zaznamenať spôsob podávania substitučného roztoku a posúdiť, či laboratórny priebeh a bilancia tekutín zodpovedajú cieľu. Pri porovnaní membrán by údaje o podanej dávke a prestojoch pomohli odlíšiť účinok vlastností filtra od účinku rozdielnej liečby. Práve tieto podrobnosti v kohorte z Kurume chýbali. [1, 14]</p>
<p>Výsledok Fukudovej práce nemožno priamo preniesť na pacientov liečených udržiavacou dialýzou, ktorých autori zo štúdie vylúčili. Pre príjemcu transplantovanej obličky ani pre pacientov s pokročilou potvrdenou CKD práca neposkytuje samostatný porovnávací dôkaz. U staršieho človeka môže vysoký vek súboru zvyšovať podobnosť s časťou pacientov na JIS. Vek však necharakterizuje krehkosť a výsledky podľa nej autori neuviedli. Po septickom AKI ostáva pre ďalšiu ambulantnú starostlivosť podstatné zdokumentovať zotavenie a pri kontrole zhodnotiť novovzniknutú alebo zhoršenú CKD. KDIGO odporúča takéto posúdenie tri mesiace po AKI. [1, 2, 14]</p>
<h2>Aké porovnanie ešte chýba</h2>
<p>Protokol skúšania OASES (<em>Oxiris for Abdominal SEptic Shock</em>) počíta so 192 pacientmi s abdominálnym septickým šokom a porovnáva oXiris so súpravou ST150. Primárny ukazovateľ sleduje zmenu potreby vazopresorovej podpory, prežitie a zotavenie funkcie obličiek patria k sekundárnym ukazovateľom. Japonský register UMIN pri kontrole uvádzal otvorený nábor do porovnania AN69ST s polysulfónovou membránou. Plánuje sa 150 účastníkov, hlavným ukazovateľom je adsorpčný klírens cytokínov a sekundárnym 28-dňové prežívanie. Obe práce môžu spresniť čiastkové otázky adsorpčnej liečby pri sepse. Ich komparátory sa od Fukudovej práce líšia a v registroch k nim zatiaľ chýbajú výsledky. [13, 15]</p>
<p>Otázku výberu medzi PMMA a AN69ST by najlepšie zodpovedalo súbežné randomizované porovnanie s rovnakými podmienkami začatia, dávky a antikoagulácie. Východisková funkcia obličiek by mala byť definovaná vopred z dostupnej anamnézy a meraní. Analýza interakcie by potrebovala primeranú veľkosť vzorky. Pre klinické rozhodnutie sú podstatné najmä prežívanie v pevnom horizonte, potreba náhrady funkcie obličiek po akútnej fáze a spoľahlivosť okruhu. Kým sú priame výsledky nepresné a pri observačných údajoch môže rozdiel vysvetliť samotný spôsob liečby, východisková eGFR neposkytuje spoľahlivú oporu na prednostnú voľbu jednej z dvoch membrán. [1, 2, 3, 12, 14]</p>
<h2>Zdroje</h2>
<ol>
<li><p><small><em>Masafumi Fukuda, Nobuhisa Hirayu, Yoshihiro Miyazaki, Masakazu Nabeta, Masahiro Kawamura, Osamu Yamaga, Kei Fukami, Osamu Takasu. Comparison of polymethyl methacrylate and AN69 surface-treated hemofilters in patients with septic acute kidney injury requiring continuous kidney replacement therapy: impact of baseline kidney function on mortality. Front Nephrol. 2026, 6, 1998926.</em> <a href="https://doi.org/10.3389/fneph.2026.1998926" target="_blank" rel="noopener noreferrer">DOI 10.3389/fneph.2026.1998926</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43162743/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.frontiersin.org/journals/nephrology/articles/10.3389/fneph.2026.1998926/full" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</small></p></li>
<li><p><small><em>Yoshihiko Nakamura, Hiroki Hatomoto, Shintaro Yamasaki, Kazuya Yamauchi, Fumiaki Kiyomi, Kota Hoshino, Yasumasa Kawano, Takafumi Nakano, Takehiro Hasegawa, Hiroyasu Ishikura. Comparison of the cytokine adsorption ability in continuous renal replacement therapy using polyethyleneimine-coated polyacrylonitrile (AN69ST) or polymethylmethacrylate (PMMA) hemofilters: a pilot single-center open-label randomized control trial. Eur J Med Res. 2023, 28(1), 208.</em> <a href="https://doi.org/10.1186/s40001-023-01184-6" target="_blank" rel="noopener noreferrer">DOI 10.1186/s40001-023-01184-6</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37391846/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://link.springer.com/article/10.1186/s40001-023-01184-6" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://center6.umin.ac.jp/cgi-open-bin/icdr_e/ctr_view.cgi?recptno=R000033627" target="_blank" rel="noopener noreferrer">Register UMIN000029450</a>.</small></p></li>
<li><p><small><em>Shuichi Kobashi, Takaaki Maruhashi, Tomoya Nakamura, Erika Hatabayashi, Akihide Kon. The 28-day survival rates of two cytokine-adsorbing hemofilters for continuous renal replacement therapy: a single-center retrospective comparative study. Acute Med Surg. 2019, 6(1), 60-67.</em> <a href="https://doi.org/10.1002/ams2.382" target="_blank" rel="noopener noreferrer">DOI 10.1002/ams2.382</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30651999/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1002/ams2.382" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC6328921/" target="_blank" rel="noopener noreferrer">Plný text v PMC</a>.</small></p></li>
<li><p><small><em>Taka-Aki Nakada, Shigeto Oda, Ken-Ichi Matsuda, Tomohito Sadahiro, Masataka Nakamura, Ryuzo Abe, Hiroyuki Hirasawa. Continuous hemodiafiltration with PMMA Hemofilter in the treatment of patients with septic shock. Mol Med. 2008, 14(5-6), 257-263.</em> <a href="https://doi.org/10.2119/2007-00108.Nakada" target="_blank" rel="noopener noreferrer">DOI 10.2119/2007-00108.Nakada</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/18327291/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://link.springer.com/article/10.2119/2007-00108.Nakada" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</small></p></li>
<li><p><small><em>Tomoyuki Nakamura, Kazuhiro Moriyama, Yasuyo Shimomura, Yu Kato, Naohide Kuriyama, Yoshitaka Hara, Shingo Yamada, Osamu Nishida. Adsorption kinetics of high mobility group box 1 protein in a polyacrylonitrile hemofiltration membrane. Ther Apher Dial. 2021, 25(1), 66-72.</em> <a href="https://doi.org/10.1111/1744-9987.13489" target="_blank" rel="noopener noreferrer">DOI 10.1111/1744-9987.13489</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32216030/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/1744-9987.13489" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</small></p></li>
<li><p><small><em>Marcus E. Broman, Fredrik Hansson, Jean-Louis Vincent, Mikael Bodelsson. Endotoxin and cytokine reducing properties of the oXiris membrane in patients with septic shock: A randomized crossover double-blind study. PLoS One. 2019, 14(8), e0220444.</em> <a href="https://doi.org/10.1371/journal.pone.0220444" target="_blank" rel="noopener noreferrer">DOI 10.1371/journal.pone.0220444</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31369593/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.plos.org/plosone/article?id=10.1371/journal.pone.0220444" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</small></p></li>
<li><p><small><em>Pedro David Wendel-Garcia, Barbara Eberle, Eva-Maria Kleinert, Matthias Peter Hilty, Stephan Blumenthal, Katharina Spanaus, Patricia Fodor, Marco Maggiorini. Effects of enhanced adsorption haemofiltration versus haemoadsorption in severe, refractory septic shock with high levels of endotoxemia: the ENDoX bicentric, randomized, controlled trial. Ann Intensive Care. 2023, 13(1), 127.</em> <a href="https://doi.org/10.1186/s13613-023-01224-8" target="_blank" rel="noopener noreferrer">DOI 10.1186/s13613-023-01224-8</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38095800/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2110582025005862" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10721780/" target="_blank" rel="noopener noreferrer">Plný text v PMC</a>.</small></p></li>
<li><p><small><em>Guizhong Wang, Yuxuan He, Qingling Guo, Ying Zhao, Jie He, Yue Chen, Weijia Chen, Yi Zhou, Zichong Peng, Ke Deng, Jianbin Guan, Wenting Xie, Ping Chang, Zhanguo Liu. Continuous renal replacement therapy with the adsorptive oXiris filter may be associated with the lower 28-day mortality in sepsis: a systematic review and meta-analysis. Crit Care. 2023, 27(1), 275.</em> <a href="https://doi.org/10.1186/s13054-023-04555-x" target="_blank" rel="noopener noreferrer">DOI 10.1186/s13054-023-04555-x</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37424026/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://link.springer.com/article/10.1186/s13054-023-04555-x" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</small></p></li>
<li><p><small><em>David Yepes Gómez, Sara Moreno-Bedoya, Sofía Lohle-Rueda, Juan Rodrigo Moreno-Restrepo, María Palacio-Muñoz, Nicolás Gómez-Correa, Andrea Sierra Ramirez, María Camila Salazar Agudelo, Esteban Villegas-Arbeláez. Use of oXiris® vs standard AN69ST filters in sepsis-associated acute kidney injury requiring continuous renal replacement therapy: a retrospective matched cohort study. Front Nephrol. 2026, 6, 1810007.</em> <a href="https://doi.org/10.3389/fneph.2026.1810007" target="_blank" rel="noopener noreferrer">DOI 10.3389/fneph.2026.1810007</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42205984/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.frontiersin.org/journals/nephrology/articles/10.3389/fneph.2026.1810007/full" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</small></p></li>
<li><p><small><em>RENAL Replacement Therapy Study Investigators, Rinaldo Bellomo, Alan Cass, Louise Cole, Simon Finfer, Martin Gallagher, Serigne Lo, Colin McArthur, Shay McGuinness, John Myburgh, Robyn Norton, Carlos Scheinkestel, Steve Su. Intensity of continuous renal-replacement therapy in critically ill patients. N Engl J Med. 2009, 361(17), 1627-1638.</em> <a href="https://doi.org/10.1056/NEJMoa0902413" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa0902413</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/19846848/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nejm.org/doi/full/10.1056/NEJMoa0902413" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</small></p></li>
<li><p><small><em>Olivier Joannes-Boyau, Patrick M. Honoré, Paul Perez, Sean M. Bagshaw, Hubert Grand, Jean-Luc Canivet, Antoine Dewitte, Claire Flamens, Wilfried Pujol, Anne-Sophie Grandoulier, Catherine Fleureau, Rita Jacobs, Christophe Broux, Hervé Floch, Olivier Branchard, Stephane Franck, Hadrien Rozé, Vincent Collin, Willem Boer, Joachim Calderon, Bernard Gauche, Herbert D. Spapen, Gérard Janvier, Alexandre Ouattara. High-volume versus standard-volume haemofiltration for septic shock patients with acute kidney injury (IVOIRE study): a multicentre randomized controlled trial. Intensive Care Med. 2013, 39(9), 1535-1546.</em> <a href="https://doi.org/10.1007/s00134-013-2967-z" target="_blank" rel="noopener noreferrer">DOI 10.1007/s00134-013-2967-z</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/23740278/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://link.springer.com/article/10.1007/s00134-013-2967-z" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</small></p></li>
<li><p><small><em>Hallie C Prescott, Massimo Antonelli, Waleed Alhazzani, Morten Hylander Møller, Fayez Alshamsi, Luciano C P Azevedo, Emilie Belley-Cote, Jan De Waele, Lennie Derde, Joanna C Dionne, Laura Evans, Hayley B Gershengorn, Carol L Hodgson, Kimia Honarmand, Jozef Kesecioglu, Lauralyn McIntyre, Mervyn Mer, Mark E Nunnally, Simon J W Oczkowski, Bram Rochwerg, Olurotimi Olaolu Akinola, Kwame A Akuamoah-Boateng, Laura Alberto, Derek C Angus, Yaseen M Arabi, Elie Azoulay, Maurizio Cecconi, Pauline F Convocar, Gennaro De Pascale, Kent Doi, Bin Du, Moritoki Egi, Marie-Carmelle Elie-Turenne, Ricard Ferrer, Alison Fox-Robichaud, Craig French, Yonathan Freund, Michelle Ng Gong, Caleb P Hale, Naomi E Hammond, Madiha Hashmi, Leo Heunks, Theodore J Iwashyna, Shevin T Jacob, Michael Klompas, Arthur Kwizera, Murdoch Leeies, Joanna D Lejnieks, Mitchell M Levy, Flavia R Machado, Marcelo O Maia, Henry Masur, Ryan C Maves, Steven McGloughlin, Joanne McPeake, Nicholas M Mohr, Sheila Nainan Myatra, Marlies Ostermann, Sandra L Peake, Mathias W Pletz, Jason A Roberts, Regis G Rosa, Robert G Sawyer, Christa A Schorr, Steven Q Simpson, Li Weng, W Joost Wiersinga, Andrew Rhodes, Craig M Coopersmith. Surviving Sepsis Campaign: International Guidelines for Management of Sepsis and Septic Shock 2026. Crit Care Med. 2026, 54(4), 725-812.</em> <a href="https://doi.org/10.1097/CCM.0000000000007075" target="_blank" rel="noopener noreferrer">DOI 10.1097/CCM.0000000000007075</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41869847/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.lww.com/10.1097/CCM.0000000000007075" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://sccm.org/clinical-resources/guidelines/guidelines/surviving-sepsis-campaign-international-guidelines-for-management-of-sepsis-and-septic-shock-2026" target="_blank" rel="noopener noreferrer">Znenie odporúčaní na stránke SCCM</a>.</small></p></li>
<li><p><small><em>Jianxiao Chen, Zhongwei Zhang, Jing Gao, Yongchao Liu, Biao Zhu, Yuan Gao, Yugang Zhuang, Mingli Zhu. A multicentre, randomised controlled clinical trial evaluating the effect of the adsorptive filter oXiris on haemodynamics in abdominal septic shock patients requiring continuous renal replacement therapy (Oxiris for Abdominal SEptic Shock study). BMJ Open. 2025, 15(7), e094792.</em> <a href="https://doi.org/10.1136/bmjopen-2024-094792" target="_blank" rel="noopener noreferrer">DOI 10.1136/bmjopen-2024-094792</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40633959/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://bmjopen.bmj.com/content/15/7/e094792" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12243595/" target="_blank" rel="noopener noreferrer">Plný text v PMC</a> · <a href="https://clinicaltrials.gov/study/NCT06504316" target="_blank" rel="noopener noreferrer">Register NCT06504316</a>.</small></p></li>
<li><p><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) Acute Kidney Injury Work Group. KDIGO Clinical Practice Guideline for Acute Kidney Injury. Kidney Int Suppl. 2012, 2(1), 1-138.</em> <a href="https://kdigo.org/wp-content/uploads/2016/10/KDIGO-2012-AKI-Guideline-English.pdf" target="_blank" rel="noopener noreferrer">Úplné odporúčania KDIGO</a>.</small></p></li>
<li><p><small><em>Fukuoka University. Comparative Study of Cytokine Adsorption Clearance and Mortality Rates with Hemofilters Used in Continuous Renal Replacement Therapy in the ICU. UMIN000057263. Záznam z 12. marca 2025, aktualizovaný 20. októbra 2026.</em> <a href="https://center6.umin.ac.jp/cgi-open-bin/icdr_e/ctr_view.cgi?recptno=R000063951" target="_blank" rel="noopener noreferrer">Register UMIN</a>.</small></p></li>
<li><p><small><em>Ministerstvo zdravotníctva Slovenskej republiky. Odborné usmernenie na vykonávanie liečby nahradzujúcej funkciu obličiek a mimotelovej eliminačnej liečby. S20649-2024-OZS. Vestník MZ SR. 2024, 72, čiastka 39 až 43, s. 222.</em> <a href="https://cloud.health.gov.sk/s/mbAyeWzdrKR4oY6/download#page=2" target="_blank" rel="noopener noreferrer">Vestník MZ SR</a>.</small></p></li>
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
    'log_prefix' => 'add_pmma-an69st-septicke-poskodenie-obliciek_article',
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
