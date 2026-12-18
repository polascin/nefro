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
    'title'        => 'Hypotermická strojová perfúzia ako národný štandard: prínos najmä pre obličky od darcov po obehovej smrti',
    'slug'         => 'hypotermicka-strojova-perfuzia-holandsko-dcd-dbd',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Po zavedení strojovej perfúzie v Holandsku klesol výskyt oneskoreného nástupu funkcie štepu pri obličkách od darcov po obehovej smrti zo 64,0 % na 43,0 %. Pri darcoch po smrti mozgu bol prínos neistý.',
    'content'      => <<<'HTML'
<p>Holandsko v roku 2016 zaviedlo hypotermickú strojovú perfúziu ako predvolený spôsob uchovávania obličiek od zomretých darcov. Celonárodná registrová analýza prvých transplantácií u dospelých z rokov 2000 až 2024 ukazuje, že po tejto zmene klesol výskyt oneskoreného nástupu funkcie štepu pri obličkách od darcov po obehovej smrti zo 64,0 % na 43,0 %. Po úprave na ďalšie premenné zodpovedal pokles pomeru šancí 0,45 (95 % interval spoľahlivosti 0,37 až 0,54). Pri obličkách od darcov po smrti mozgu bol odhad 0,79 (0,61 až 1,02) a interval zahŕňal neprítomnosť účinku.</p>
<p>Práca, ktorú publikovali Alexander Schaapherder, Wieneke Michels, Ian Alwayn a Jan Lindeman, má jednu metodickú prednosť, ktorá ju odlišuje od bežných porovnaní „pred a po“. Ako súbežnú kontrolu použila obličky dovezené cez Eurotransplant, ktoré sa počas celého obdobia ďalej uchovávali statickým studeným skladovaním. Výsledky podporujú prínos perfúzie najmä pre obličky od darcov po obehovej smrti. Zlepšenie dlhodobého prežívania štepu však nastalo aj v kontrolnej skupine, preto ho autori perfúzii nepripisujú.</p>
<figure>
<img src="img/hypotermicka-strojova-perfuzia-holandsko-dcd-dbd.png" alt="Ilustračná scéna priesvitnej obličky v chladnom perfúznom roztoku, s tepnou napojenou na jemnú hadičku a modrastým svetlom." width="1600" height="1000">
<figcaption>
Ilustračná poloschematická scéna obličky počas hypotermickej strojovej perfúzie. Nejde o snímku konkrétneho štepu ani presné zobrazenie perfúzneho prístroja.
</figcaption>
</figure>
<h2>Prečo perfúzia a prečo práve teraz</h2>
<p>Statické studené skladovanie (SCS) je najjednoduchší spôsob uchovania obličky: po prepláchnutí konzervačným roztokom sa orgán uloží do chladu a prevezie k príjemcovi. Pri hypotermickej strojovej perfúzii (HMP) sa oblička počas prevozu a čakania napojí na prístroj, ktorý ňou pri nízkej teplote pulzne pretláča perfúzny roztok. Predpokladá sa, že udržanie prietoku cievnym riečiskom, odplavovanie metabolitov a lepšie rozloženie roztoku zmierňujú ischemicko-reperfúzne poškodenie. Toto poškodenie sa klinicky prejavuje najmä oneskoreným nástupom funkcie štepu (DGF), teda potrebou dialýzy v prvom týždni po transplantácii.</p>
<p>Obličky od darcov po obehovej smrti (DCD) prechádzajú pred odberom obdobím teplej ischémie, preto majú vyšší výskyt DGF než obličky od darcov po smrti mozgu (DBD). V holandskom registri v období 2008 až 2015 potrebovalo dialýzu v prvom týždni 64,0 % príjemcov obličky od domáceho darcu DCD a 26,1 % príjemcov obličky od domáceho darcu DBD. S rastúcim využívaním darcov DCD a darcov s rozšírenými kritériami sa preto zvyšuje aj význam metód, ktoré zmierňujú poškodenie počas uchovávania. [1]</p>
<h2>Čo ukázali randomizované štúdie</h2>
<p>Medzinárodná štúdia Cyrila Moersa a spoluautorov z roku 2009 použila elegantný párový dizajn: od 336 zomretých darcov pridelila náhodne jednu obličku na strojovú perfúziu a druhú na studené skladovanie. DGF sa vyskytla u 70 príjemcov obličky po perfúzii a u 89 príjemcov obličky po studenom skladovaní, upravený pomer šancí bol 0,57 (p = 0,01). Prežívanie štepu po roku bolo 94 % oproti 90 % (p = 0,04). Desaťročné sledovanie tej istej štúdie bolo publikované v roku 2025. [2, 3]</p>
<p>Britská štúdia Christophera Watsona a spoluautorov s 45 pármi obličiek od kontrolovaných darcov DCD naopak rozdiel nezistila (DGF 58 % pri perfúzii a 56 % pri studenom skladovaní). Medián studenej ischémie bol okolo 14 hodín. Štúdia sa skončila po dosiahnutí vopred určenej sekvenčnej hranice. Rozpor medzi štúdiami sa vysvetľuje rozdielmi v populácii darcov, v dĺžke a kontinuite perfúzie aj v počte párov. [4]</p>
<p>Aktualizovaný Cochranov prehľad Samuela Tingla a spoluautorov z roku 2024 zahrnul 22 štúdií so 4 007 účastníkmi. Neoxygenovaná HMP oproti SCS znížila výskyt DGF s relatívnym rizikom 0,78 (95 % interval spoľahlivosti 0,69 až 0,88; 16 štúdií, 3 078 účastníkov, vysoká istota dôkazov). Prínos sa týkal kontinuálnej perfúzie od darcovskej po transplantačnú nemocnicu. Pri perfúzii, ktorá sa začala až na konci obdobia ischémie, sa nepreukázal. Počet perfúzií potrebných na zabránenie jednej epizóde DGF autori odhadli na 7,69 pri DCD a 12,5 pri DBD. Kontinuálna HMP zlepšila aj prežívanie štepu po roku (pomer rizík 0,46; 0,29 až 0,75; tri štúdie, 1 056 účastníkov). [5]</p>
<p>Randomizovaná štúdia COMPARE porovnávala oxygenovanú a neoxygenovanú perfúziu u 106 transplantovaných párov obličiek od darcov DCD vo veku aspoň 50 rokov. Primárny ukazovateľ, eGFR po 12 mesiacoch, sa významne nelíšil (rozdiel 3,7 ml/min/1,73 m², 95 % interval spoľahlivosti −1,0 až 8,4). Pri oxygenovanej perfúzii bolo menej závažných komplikácií a menej zlyhaní štepu (3 zo 106 oproti 11 zo 106; pomer rizík 0,27; 0,07 až 0,95). Ide o sekundárne ukazovatele, ktoré naznačujú smer ďalšieho vývoja techniky. [6]</p>
<p>Holandská skupina už v roku 2022 opísala prvé dva roky celonárodného programu. Z 681 transplantovaných obličiek v rokoch 2016 a 2017 bolo 81 % uchovaných perfúziou. DGF sa vyskytla u 38,2 % príjemcov oproti 43,7 % v historickej kohorte z rokov 2010 až 2014 a upravený pomer šancí bol 0,69 (95 % interval spoľahlivosti 0,553 až 0,855). Porovnanie s historickou kohortou však nedokázalo oddeliť účinok perfúzie od ostatných zmien v transplantačnej starostlivosti. Práve túto slabinu sa snaží odstrániť nová analýza. [7]</p>
<h2>Ako bola nová analýza navrhnutá</h2>
<p>Autori využili povinný národný Holandský register orgánových transplantácií (NOTR). Zahrnuli všetky prvé transplantácie samotnej obličky od zomretého darcu u dospelých od 1. januára 2000 do 1. marca 2025. Vylúčili kombinované transplantácie, príjemcov mladších ako 18 rokov a darcov po nekontrolovanej obehovej smrti. Do analýzy vstúpilo 3 792 transplantácií od darcov DBD, z toho 941 dovezených, a 4 022 transplantácií od darcov DCD, z toho 278 dovezených. Obdobia rozdelili na roky 2000 až 2007, 2008 až 2015 a 2016 až 2024. V poslednom období bolo podľa koordinátorov národného programu viac ako 90 % domácich obličiek uchovaných perfúziou. [1]</p>
<p>DGF bola v registri definovaná ako akákoľvek dialýza počas prvého pooperačného týždňa vrátane dialýzy pre hyperkaliémiu, hyperfosfatémiu alebo objemové preťaženie. Včasná strata štepu znamenala zlyhanie do 90 dní pri žijúcom príjemcovi. Primárnymi ukazovateľmi boli výskyt DGF, včasná strata štepu a päťročné prežívanie štepu podmienené prežitím štepu prvých 90 dní. Porovnávali sa obdobia 2008 až 2015 a 2016 až 2024 podľa zámeru liečby, teda podľa obdobia, nie podľa toho, či konkrétna oblička perfúziu skutočne dostala. Takýto prístup chráni pred výberovým skreslením, pretože obličky s nepriaznivou cievnou anatómiou sa na perfúziu hodia menej. Zároveň je nevyhnutný aj z praktického dôvodu: údaj o spôsobe uchovania chýbal v poslednom období približne u 39 % štepov. [1]</p>
<p>Kľúčovým prvkom je porovnanie s dovezenými obličkami. Tie sa uchovávali statickým studeným skladovaním počas celého sledovaného obdobia, ale prešli rovnakými zmenami v imunosupresii, výbere príjemcov a pooperačnej starostlivosti. Ak by pokles DGF spôsobili len všeobecné časové trendy, mal by sa objaviť v oboch skupinách. Autori to testovali interakciou medzi obdobím a pôvodom obličky.</p>
<h2>Výsledky</h2>
<p>Počas 25 rokov sa zhoršoval rizikový profil darcov aj príjemcov. Vek darcov aj príjemcov rástol, pribúdali príjemcovia s diabetom 2. typu a podiel transplantácií od darcov DCD sa zvyšoval. Zhoršovala sa aj zhoda v antigénoch HLA. Naopak, skracoval sa čas studenej ischémie a pribúdalo preemptívnych transplantácií a indukčnej liečby protilátkami proti receptoru pre interleukín 2. Napriek nepriaznivejším charakteristikám sa krátkodobé aj dlhodobé výsledky zlepšovali. [1]</p>
<div class="table-responsive" role="region" aria-label="Výskyt oneskoreného nástupu funkcie štepu podľa obdobia a pôvodu obličky" tabindex="0">
<table>
<thead>
<tr><th scope="col">Výskyt DGF</th><th scope="col">2000 až 2007</th><th scope="col">2008 až 2015</th><th scope="col">2016 až 2024</th></tr>
</thead>
<tbody>
<tr><th scope="row">DCD, domáce obličky (perfúzia od 2016)</th><td>69,4 %</td><td>64,0 %</td><td>43,0 %</td></tr>
<tr><th scope="row">DCD, dovezené obličky (SCS)</th><td>36,4 %</td><td>44,6 %</td><td>38,9 %</td></tr>
<tr><th scope="row">DBD, domáce obličky (perfúzia od 2016)</th><td>25,3 %</td><td>26,1 %</td><td>20,8 %</td></tr>
<tr><th scope="row">DBD, dovezené obličky (SCS)</th><td>17,7 %</td><td>21,3 %</td><td>22,7 %</td></tr>
</tbody>
</table>
</div>
<p>Pri domácich obličkách od darcov DCD klesol výskyt DGF medzi obdobiami 2008 až 2015 a 2016 až 2024 zo 64,0 % na 43,0 %, kým pri dovezených obličkách DCD zostal približne stabilný. V multivariačnom modeli bol pomer šancí pre domáce obličky DCD 0,45 (95 % interval spoľahlivosti 0,37 až 0,54) a interakcia medzi obdobím a pôvodom obličky bola významná (p = 0,009). Pri dovezených obličkách DCD bol odhad 0,94 (0,44 až 2,02). Údaje o dovezených obličkách DCD sú však obmedzené: v období 2008 až 2015 ich bolo 69 a v období 2000 až 2007 iba 12. [1]</p>
<p>Pri domácich obličkách od darcov DBD klesol výskyt DGF z 26,1 % na 20,8 %. V jednoduchej analýze bol pomer šancí 0,75 (0,59 až 0,94), v multivariačnom modeli 0,79 (0,61 až 1,02). Po pridaní indukčnej liečby proti receptoru pre interleukín 2 do modelu bol odhad 0,78 (0,60 až 1,03), čo je hodnota uvedená v abstrakte. Interakcia s pôvodom obličky nebola významná (p = 0,18). Pri dovezených obličkách DBD sa výskyt DGF nemenil. Citlivostná analýza naznačila možný prínos pri darcoch DBD s rozšírenými kritériami, kde bol upravený pomer šancí 0,63 (0,45 až 0,88). Autori túto analýzu označili za exploračnú. [1]</p>
<p>Včasná strata štepu pri domácich obličkách DCD klesla už medzi prvým a druhým obdobím, z 9,6 % na 5,3 %, a v ére perfúzie sa ďalej podstatne nemenila (4,2 %). Úmrtnosť do 90 dní zostala stabilná. Päťročné prežívanie štepu podmienené 90-dňovým prežitím štepu sa zlepšovalo v čase pri domácich aj pri dovezených obličkách. V poslednom období dosiahlo 97,5 % pri domácich obličkách DBD a 97,7 % pri domácich obličkách DCD, pri dovezených obličkách DCD 100 %. Pre veľmi malý počet strát štepu nebolo možné urobiť multivariačnú analýzu dlhodobého prežívania. [1]</p>
<p>Z rozdielu výskytu DGF pri obličkách DCD autori odhadli, že na zabránenie jednej epizóde DGF treba perfúziou uchovať približne 4,8 obličky. Náklady na perfúziu jednej obličky v Holandsku v rokoch 2016 a 2017 uvádzajú vo výške 4 200 eur, ekonomické hodnotenie však nebolo cieľom štúdie. [1, 7]</p>
<h2>Ako výsledky čítať</h2>
<p>Hlavné zistenie pri darcoch DCD je presvedčivé z viacerých dôvodov. Pokles DGF je veľký, objavil sa iba v skupine, ktorá perfúziu dostala, a zodpovedá výsledkom randomizovaných štúdií a Cochranovho prehľadu. Odhad pomeru šancí 0,45 je dokonca výraznejší než súhrnné relatívne riziko 0,78 v Cochranovom prehľade, čo môže súvisieť s tým, že pomer šancí pri častej udalosti zveličuje relatívny účinok oproti relatívnemu riziku, aj s holandskou praxou kontinuálnej perfúzie od odberu. [1, 5]</p>
<p>Pri darcoch DBD je obraz menej jasný. Výskyt DGF klesol aj pri domácich obličkách, no interval spoľahlivosti zahŕňal neprítomnosť účinku a interakcia s pôvodom nebola významná. To neznamená, že perfúzia pri DBD nepôsobí. Randomizované dôkazy a Cochranov prehľad prínos pri DBD uvádzajú, hoci s menším absolútnym účinkom a vyšším počtom potrebných perfúzií. Holandská analýza skôr ukazuje, že pri dnešnom nižšom východiskovom riziku DGF je absolútny prínos pri DBD malý a ťažšie zachytiteľný v observačných údajoch. [1, 5]</p>
<p>Zaujímavý je aj rozdiel medzi domácimi a dovezenými obličkami DCD. Dovezené obličky DCD, ktoré pochádzali takmer výlučne z Belgicka, mali v každom období nižší výskyt DGF než domáce, a to aj bez perfúzie. Autori to pripisujú rozdielom v manažmente darcov, napríklad v dĺžke prvej teplej ischémie, ktorá bola pri dovezených obličkách kratšia. Pre prax z toho vyplýva, že kvalita procesu darcovstva môže ovplyvniť výsledok rovnako ako spôsob uchovania. [1]</p>
<p>Autori sa vyjadrujú aj k dlhodobému prínosu z randomizovanej štúdie Moersa a spoluautorov. Podľa ich interpretácie desaťročných výsledkov zodpovedal rozdiel v prežívaní štepu najmä menšiemu počtu včasných strát štepu v skupine s perfúziou. Pri podmienení prežitím prvých 90 dní boli krivky podobné. Keďže včasná strata štepu v Holandsku medzičasom klesla približne na 4 %, priestor pre tento typ prínosu sa zmenšil. Ide o interpretáciu autorov registrovej analýzy, ktorú treba čítať spolu s pôvodnou publikáciou desaťročného sledovania. [1, 3]</p>
<p>Podobný záver priniesla aj veľká binacionálna kohorta s americkými a švajčiarskymi údajmi o darcoch DCD. Strojová perfúzia v nej znížila výskyt DGF zo 44,9 % na 35,7 %, no päťročné prežívanie štepu sa po vyvážení skupín nelíšilo (84,8 % oproti 87,4 %; pomer rizík 1,08). Viac sme o nej písali v samostatnom článku. [8]</p>
<h2>Má oneskorený nástup funkcie štepu význam pre pacienta?</h2>
<p>DGF je bežne používaný ukazovateľ, ktorý zachytáva poškodenie štepu už v prvom týždni. Pre pacienta znamená dialýzu po transplantácii, dlhšiu hospitalizáciu, častejšie biopsie štepu a zložitejšie dávkovanie imunosupresie. V staršej literatúre sa spájal aj s horším dlhodobým prežívaním štepu, no ide o asociáciu ovplyvnenú kvalitou darcu. Holandské údaje naznačujú, že pri dnešnej starostlivosti sa zníženie DGF nemusí premietnuť do dlhodobého prežívania štepu. Aj tak má zníženie DGF reálnu hodnotu: menej dialýz po transplantácii, kratší pobyt v nemocnici a nižšia logistická záťaž transplantačného centra. [1]</p>
<p>Definícia DGF ako akejkoľvek dialýzy v prvom týždni je jednoduchá a široko používaná, no zahŕňa aj dialýzu vykonanú z iných dôvodov, napríklad pre hyperkaliémiu alebo objemové preťaženie. Rozhodnutie o dialýze sa môže medzi centrami a v čase meniť. Autori sa pre ňu rozhodli zámerne, pretože podľa práce publikovanej v časopise Transplantation žiadna z rafinovanejších definícií nebola jednoznačne lepšia. [1]</p>
<h2>Čo z toho vyplýva pre prax</h2>
<p>Pre transplantačné programy, ktoré využívajú obličky od darcov DCD, holandské údaje potvrdzujú, že kontinuálna hypotermická perfúzia je opodstatnená. Pri darcoch DBD, najmä štandardných, je absolútny prínos menší a otázka nákladovej efektívnosti zostáva otvorená. Autori ju výslovne prenechávajú prospektívnemu hodnoteniu. Rozumný prístup môže byť cielený: perfúzia pri DCD a pri darcoch s rozšírenými kritériami alebo pri očakávanej dlhej studenej ischémii, kým pri štandardných darcoch DBD s krátkou ischémiou je prínos menej istý. Toto je interpretácia, nie odporúčanie odbornej spoločnosti. [1, 5]</p>
<p>Pre nefrológa v spádovej ambulancii alebo dialyzačnom stredisku má práca aj praktický rozmer pri rozhovore s pacientom na čakacej listine. Oblička od darcu DCD nie je automaticky „horšia“. Častejšie potrebuje dialýzu v prvých dňoch, no päťročné prežívanie štepu po prekonaní prvých 90 dní bolo v holandskom registri porovnateľné s obličkami od darcov DBD. Pacient by mal vopred vedieť, že dialýza po transplantácii neznamená neúspech operácie. Pri prenose na slovenské podmienky treba zohľadniť miestny podiel darcov DCD, spôsob uchovávania a čas studenej ischémie, ktoré sa od holandských môžu výrazne líšiť. [1]</p>
<h2>Limity</h2>
<ul>
<li>Ide o observačnú registrovú štúdiu. Kauzálny záver nemožno urobiť, hoci súbežná kontrolná skupina dovezených obličiek významne znižuje riziko zámeny s časovými trendmi.</li>
<li>Údaj o spôsobe uchovania chýbal pri približne 39 % štepov v ére perfúzie. Analýza preto vychádza z obdobia, nie zo skutočne použitej metódy.</li>
<li>Skupina dovezených obličiek je malá, najmä pri DCD, a jej darcovia sa od domácich líšia manažmentom aj dĺžkou teplej ischémie.</li>
<li>Údaje o čase studenej ischémie a teplej ischémie mali v starších obdobiach podstatný podiel chýbajúcich hodnôt.</li>
<li>Súbežne sa menila indukčná imunosupresia, výber darcov a príjemcov. Citlivostné analýzy boli exploračné.</li>
<li>Pre malý počet udalostí nebolo možné modelovať dlhodobé prežívanie štepu. Záver o dlhodobom účinku sa opiera o porovnanie kriviek, nie o multivariačný model.</li>
</ul>
<h2>Záver</h2>
<p>Celonárodné zavedenie hypotermickej strojovej perfúzie v Holandsku súviselo s výrazným poklesom oneskoreného nástupu funkcie štepu pri obličkách od darcov po obehovej smrti, zo 64,0 % na 43,0 %, s upraveným pomerom šancí 0,45. Pri darcoch po smrti mozgu bol pokles menší a štatisticky neistý. Dlhodobé prežívanie štepu sa zlepšilo aj pri obličkách uchovávaných bez perfúzie, preto ho práca perfúzii nepripisuje. Výsledok podporuje kontinuálnu perfúziu najmä pri darcoch DCD a otvára otázku cielenejšieho a nákladovo efektívnejšieho využitia pri darcoch DBD.</p>
<hr>
<p><em>Článok je určený zdravotníckym pracovníkom. Nenahrádza individuálne posúdenie transplantačným tímom.</em></p>
<h2>Zdroje</h2>
<ol>
<li><small><em>Alexander F.M. Schaapherder, Wieneke M. Michels, Ian P.J. Alwayn, Jan H.N. Lindeman. Evaluation of the National Implementation of Hypothermic Machine Perfusion in a Renal Transplantation Program Implies a Selective Benefit for DCD Grafts. Transplantation. 2026. <a href="https://doi.org/10.1097/TP.0000000000005989" target="_blank" rel="noopener noreferrer">DOI 10.1097/TP.0000000000005989</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43204763/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ovid.com/jnls/transplantjournal/fulltext/10.1097/tp.0000000000005989~evaluation-of-the-national-implementation-of-hypothermic" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Cyril Moers, Jacqueline M. Smits, Mark-Hugo J. Maathuis, Jürgen Treckmann, Frank van Gelder, Bogdan P. Napieralski, Margitta van Kasterop-Kutz, Jaap J. Homan van der Heide, Jean-Paul Squifflet, Ernest van Heurn, Günter R. Kirste, Axel Rahmel, Henri G.D. Leuvenink, Andreas Paul, Jacques Pirenne, Rutger J. Ploeg. Machine Perfusion or Cold Storage in Deceased-Donor Kidney Transplantation. New England Journal of Medicine. 2009, 360(1), 7-19. <a href="https://doi.org/10.1056/NEJMoa0802289" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa0802289</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/19118301/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Rianne Schutter, Cyril Moers, Ina Jochmans, Anja Gallinat, Andreas Paul, Jürgen Treckmann, Jacques Pirenne, Diethard Monbaliu, Agita Strelniece, Ineke Tieken, Serge Vogelaar, Axel Rahmel, Henri G.D. Leuvenink, Rutger J. Ploeg. Cold Perfusion vs. Static Cold Storage of Deceased-Donor Kidneys: at 10 Years. New England Journal of Medicine. 2025, 393(18), 1859-1861. <a href="https://doi.org/10.1056/NEJMc2406608" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMc2406608</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41191948/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>C.J.E Watson, A.C Wells, R.J Roberts, J.A Akoh, P.J Friend, M. Akyol, F.R Calder, J.E Allen, M.N Jones, D. Collett, J.A Bradley. Cold Machine Perfusion Versus Static Cold Storage of Kidneys Donated After Cardiac Death: A UK Multicenter Randomized Controlled Trial. American Journal of Transplantation. 2010, 10(9), 1991-1999. <a href="https://doi.org/10.1111/j.1600-6143.2010.03165.x" target="_blank" rel="noopener noreferrer">DOI 10.1111/j.1600-6143.2010.03165.x</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/20883534/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Samuel J Tingle, Emily R Thompson, Rodrigo S Figueiredo, John AG Moir, Michael Goodfellow, David Talbot, Colin H Wilson. Normothermic and hypothermic machine perfusion preservation versus static cold storage for deceased donor kidney transplantation. Cochrane Database of Systematic Reviews. 2024, 7(7), CD011671. <a href="https://doi.org/10.1002/14651858.CD011671.pub3" target="_blank" rel="noopener noreferrer">DOI 10.1002/14651858.CD011671.pub3</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38979743/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11232102/" target="_blank" rel="noopener noreferrer">Plný text v PubMed Central</a></em></small></li>
<li><small><em>Ina Jochmans, Aukje Brat, Lucy Davies, H. Sijbrand Hofker, Fenna E. M. van de Leemkolk, Henri G. D. Leuvenink, Simon R. Knight, Jacques Pirenne, Rutger J. Ploeg, COMPARE Trial Collaboration and Consortium for Organ Preservation in Europe (COPE). Oxygenated versus standard cold perfusion preservation in kidney transplantation (COMPARE): a randomised, double-blind, paired, phase 3 trial. The Lancet. 2020, 396(10263), 1653-1662. <a href="https://doi.org/10.1016/S0140-6736(20)32411-9" target="_blank" rel="noopener noreferrer">DOI 10.1016/S0140-6736(20)32411-9</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33220737/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Aukje Brat, Kirsten M. de Vries, Ernst W. E. van Heurn, Volkert A. L. Huurman, Wim de Jongh, Henri G. D. Leuvenink, Arjan D. van Zuilen, Bernadette J. J. M. Haase-Kromwijk, Jeroen de Jonge, Stefan P. Berger, Sijbrand H. Hofker. Hypothermic Machine Perfusion as a National Standard Preservation Method for Deceased Donor Kidneys. Transplantation. 2022, 106(5), 1043-1050. <a href="https://doi.org/10.1097/TP.0000000000003845" target="_blank" rel="noopener noreferrer">DOI 10.1097/TP.0000000000003845</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34172648/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC9038234/" target="_blank" rel="noopener noreferrer">Plný text v PubMed Central</a></em></small></li>
<li><small><em>Alexandros K. Papageorgiou, Fabian Kalt, Fabian Rössler, Marcel Schneider, Jan Philipp Jonas, Kerstin Hübel, Harmacek Dusan, Benoît Mesnard, Mara Cvijetic, Julien Branchereau, Sarvar Abdurakhmonov, Saydimurad Ismailov, Zohidjon Matkarimov, Aklrom Akhmedov, Lukas Frick, Federico Storni, Severin Gloor, Timothy M. Pawlik, David Hoessly, Michael Koller, Déla Golshayan, Manuel Pascual, Fadi Haidar, Christian Kuhn, Nicolas J. Müller, David W. Johnson, Philipp Houben, Andreas Pascher, Jose Oberholzer, Dilmurodjon Eshmuminov. Five-year outcomes of machine perfusion versus static cold storage in controlled donation after circulatory death kidney transplantation: a binational cohort study. Transplant International. 2026, 39, 17360. <a href="https://doi.org/10.3389/ti.2026.17360" target="_blank" rel="noopener noreferrer">DOI 10.3389/ti.2026.17360</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43115352/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
</ol>
<p><small><em>Poznámka k dôkazom: Hlavná štúdia bola overená v plnom texte u vydavateľa vrátane tabuliek 3 až 5. Abstrakt uvádza pri DBD pomer šancí 0,78 (0,60 až 1,03) z modelu s indukčnou liečbou, tabuľka 4 aj 0,79 (0,61 až 1,02) z modelu bez nej; oba odhady sú v článku vysvetlené. Ostatné štúdie boli overené v abstraktoch v PubMed.</em></small></p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=strojova-perfuzia-studene-skladovanie-dcd-5-rokov">Strojová perfúzia oproti studenému skladovaniu pri darcoch po obehovej smrti: výsledky po piatich rokoch</a></li>
<li><a href="article.php?slug=kvalita-darcovskej-oblicky-strojova-perfuzia-biomarkery">Kvalita darcovskej obličky pred transplantáciou a po nej</a></li>
<li><a href="article.php?slug=darca-po-obehovej-smrti-vek-darcu-kdri">Riziko obličky od darcu po obehovej smrti závisí od veku darcu: dôsledky pre KDRI</a></li>
</ul>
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
    'log_prefix' => 'add_hypotermicka-strojova-perfuzia-holandsko-dcd-dbd_article',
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
