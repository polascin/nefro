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
    'title'        => 'AP301, nový viazač fosfátov na báze železa pri dialýze. Podobný účinok ako sevelamér, viac predčasných ukončení účasti',
    'slug'         => 'ap301-viazac-fosfatov-sevelamer-dialyza',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Viazač AP301 znížil za 12 týždňov fosfatémiu dialyzovaných pacientov podobne ako sevelamér. Do 52. týždňa účasť v štúdii predčasne ukončilo 19,7 % pacientov s AP301 a 6,7 % so sevelamérom.',
    'content'      => <<<'HTML'
<p>V čínskej randomizovanej štúdii fázy 3 znížil AP301 za 12 týždňov fosfatémiu v podobnej miere ako sevelamériumkarbonát. Priemerný pokles bol 0,72 oproti 0,70 mmol/l, rozdiel -0,02 mmol/l (95 % interval spoľahlivosti -0,10 až 0,06). Do konca 52-týždňového sledovania však štúdiu predčasne opustilo 70 z 355 pacientov s AP301 a 8 zo 119 pacientov so sevelamérom, teda 19,7 % oproti 6,7 %. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Štúdia presvedčivo ukazuje, že AP301 viaže fosfáty v klinicky použiteľnej miere. Nehovorí, či pacientom predĺži život, zníži počet kardiovaskulárnych príhod alebo zlomenín, a nedokladá ani to, že by sa liečba zjednodušila. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<figure><img src="img/ap301-viazac-fosfatov-sevelamer-dialyza.png" alt="Hrdzavohnedé rozvetvené vlákna, na ktoré sa z prúdu na tmavom pozadí zachytávajú drobné tyrkysové guľôčky, ako pripomienka väzby fosfátov na viazač s obsahom železa." width="1600" height="1000"><figcaption>Ilustračná scéna. Hrdzavohnedé vlákna predstavujú viazač s obsahom železa, tyrkysové guľôčky fosfáty, ktoré sa naň zachytávajú. Nejde o snímku skutočného lieku ani o doklad účinku.</figcaption></figure>
<h2>O čom sa pri viazačoch rozhoduje</h2>
<p>Odporúčania KDIGO (<em>Kidney Disease: Improving Global Outcomes</em>) z roku 2017 navrhujú pri chronickej chorobe obličiek (CKD, z angl. <em>chronic kidney disease</em>) v štádiách G3a až G5D znižovať zvýšenú fosfatémiu smerom k normálnemu rozmedziu. Ide o slabé odporúčanie s nízkou istotou dôkazov (2C). Navrhujú tiež obmedziť dávku viazačov s obsahom vápnika (2B). <sup>[<a href="#zdroj-2">2</a>]</sup> Účastníci konferencie KDIGO z roku 2023 usúdili, že odporúčania zostávajú s dostupnými dôkazmi prevažne v súlade. <sup>[<a href="#zdroj-3">3</a>]</sup></p>
<p>Východiskom sú najmä observačné údaje. V metaanalýze kohortových štúdií sa každé zvýšenie fosfatémie o 1 mg/dl (0,32 mmol/l) spájalo so zvýšením rizika úmrtia o 18 %. <sup>[<a href="#zdroj-4">4</a>]</sup> Či sa prognóza zlepší, keď fosfatémiu znížime liekmi, z takejto asociácie nevyplýva.</p>
<p>Randomizované štúdie zatiaľ jasnú odpoveď nedali:</p>
<ul>
<li>Štúdia HiLo porovnávala pri hemodialýze vyšší a nižší cieľ fosfatémie. Zaradila 793 z plánovaných 4 400 pacientov a predčasne sa skončila pre nedostatočný nábor a malý rozdiel fosfatémie medzi skupinami. Vplyv cieľových hodnôt na klinické výsledky sa z nej nedá posúdiť. <sup>[<a href="#zdroj-5">5</a>]</sup></li>
<li>V japonskej štúdii EPISODE postupovali koronárne kalcifikácie pri prísnejšom cieli pomalšie než pri štandardnom. Ide o náhradný ukazovateľ, hodnotený u 115 pacientov. Medzi oxid-hydroxidom železitým so sacharózou a uhličitanom lantanitým sa rozdiel nezistil. <sup>[<a href="#zdroj-6">6</a>]</sup></li>
<li>V štúdii LANDMARK s 2 309 randomizovanými pacientmi sa výskyt kardiovaskulárnych príhod pri uhličitane lantanitom a uhličitane vápenatom významne nelíšil (pomer hazardov 1,11; 95 % interval spoľahlivosti 0,88 až 1,41). <sup>[<a href="#zdroj-7">7</a>]</sup></li>
</ul>
<p>Prehľad Cochrane z roku 2025 zahŕňa 134 štúdií a 20 913 dospelých. Oproti placebu alebo bežnej starostlivosti nenašiel klinicky významný prínos viazačov pre kardiovaskulárnu mortalitu ani kalciové skóre koronárnych artérií. U dialyzovaných pacientov môže sevelamér v porovnaní s viazačmi s obsahom vápnika znižovať celkovú mortalitu (pomer rizík 0,54; 95 % interval spoľahlivosti 0,32 až 0,93), istota tohto dôkazu je však nízka. <sup>[<a href="#zdroj-8">8</a>]</sup></p>
<p>Pri výbere viazača preto popri účinku na fosfatémiu rozhoduje znášanlivosť, počet tabliet, príjem vápnika alebo železa, interakcie a dostupnosť. Z tohto hľadiska treba posudzovať aj údaje o AP301.</p>
<h2>Čo je AP301 a čo sme o ňom vedeli</h2>
<p>AP301, pôvodne označovaný VS-505, je polymér oxid-hydroxidu železitého s akáciovou vlákninou. Podáva sa v kapsulách, ktoré sa prehĺtajú s jedlom. V čreve viaže fosfáty z potravy a tie sa potom vylúčia stolicou. Podľa autorov má vysokú väzbovú kapacitu v širokom rozmedzí pH. <sup>[<a href="#zdroj-1">1</a>, <a href="#zdroj-9">9</a>]</sup></p>
<p>V predchádzajúcej štúdii fázy 2 dostalo AP301 celkovo 130 hemodialyzovaných pacientov. Pri pevnej dávke 4,50 a 6,75 g denne klesla fosfatémia za šesť týždňov o 1,6 a 1,8 mg/dl (približne o 0,52 a 0,58 mmol/l), pri sevelaméri v dávke 4,80 g denne o 1,4 mg/dl (0,45 mmol/l). Do dvoch týždňov po vysadení sa vrátila na východiskové hodnoty. Najčastejšie sa zaznamenala zmena farby stolice (56 %) a hnačka (15 %). <sup>[<a href="#zdroj-9">9</a>]</sup></p>
<p>Príbuzný prípravok s oxid-hydroxidom železitým a sacharózou (Velphoro) je v Európskej únii registrovaný na reguláciu fosfatémie pri hemodialýze aj peritoneálnej dialýze. <sup>[<a href="#zdroj-10">10</a>]</sup> AP301 sa s ním v štúdii fázy 3 neporovnával. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<h2>Ako štúdia prebiehala</h2>
<p>Otvorená štúdia RESPOND-1 sa uskutočnila od júna 2023 do mája 2025 v 50 čínskych centrách. Pacienti boli dialyzovaní aspoň tri mesiace, mali dostatočnú dialyzačnú dávku a po vysadení viazačov na dva až tri týždne fosfatémiu od 1,94 do 3,23 mmol/l. Zo 692 vyšetrených bolo 474 randomizovaných v pomere 3 : 1. Hemodialýzu alebo hemodiafiltráciu malo 428 pacientov, peritoneálnu dialýzu 46. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>AP301 sa podával v dennej dávke od 2,1 do 9,1 g, sevelamériumkarbonát od 2,4 do 9,6 g, v oboch prípadoch trikrát denne s jedlom. Dávka sa upravovala tak, aby fosfatémia zostala medzi 1,13 a 1,78 mmol/l. Iné viazače ani tenapanor neboli povolené. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Štúdia mala dva primárne ukazovatele. Testovali sa v tomto poradí <sup>[<a href="#zdroj-1">1</a>]</sup>:</p>
<ol>
<li><strong>Kontrolované vysadenie od 24. do 27. týždňa.</strong> Hemodialyzovaní pacienti, ktorí mali v 20. týždni pri AP301 fosfatémiu pod 1,78 mmol/l a od 20. do 24. týždňa užili aspoň 80 % predpísanej dávky, boli znova randomizovaní. Časť pokračovala v udržiavacej dávke, časť dostala minimálnu dávku 0,375 g denne, ktorá mala plniť úlohu podobnú placebu.</li>
<li><strong>Porovnanie so sevelamérom v 12. týždni.</strong> Cieľom bolo ukázať, že AP301 nie je horší o viac než 0,19 mmol/l (noninferiorita).</li>
</ol>
<p>Hranica noninferiority 0,19 mmol/l bola prísnejšia než v dvoch iných čínskych štúdiách viazačov na báze železa, ktoré pripúšťali rozdiel 0,34 a 0,32 mmol/l. <sup>[<a href="#zdroj-11">11</a>, <a href="#zdroj-12">12</a>]</sup> Štúdiu financoval výrobca Shanghai Alebund Pharmaceuticals, podieľal sa na jej návrhu aj príprave rukopisu a piati z 57 autorov sú jeho zamestnancami. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<h2>Účinok na fosfatémiu</h2>
<p>Horná hranica intervalu spoľahlivosti pre rozdiel v 12. týždni (0,06 mmol/l) zostala výrazne pod hranicou 0,19 mmol/l. Noninferiorita sa potvrdila aj po vylúčení pacientov so závažnými odchýlkami od protokolu. Vo vopred určených podskupinách podľa veku, pohlavia, dialyzačnej metódy či počtu predchádzajúcich viazačov bol účinok podľa autorov konzistentný, no pri peritoneálnej dialýze sa opiera len o 34 pacientov s AP301 a 12 so sevelamérom. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Sevelamér účinkoval rýchlejšie. Medián času do prvého poklesu pod 1,78 mmol/l bol 4 týždne oproti 6 týždňom pri AP301. Autori to vysvetľujú jeho vyššou začiatočnou dávkou. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Druhý dôkaz účinku priniesla fáza s vysadením, do ktorej vstúpilo 187 pacientov. Pri udržiavacej dávke zostala fosfatémia stabilná (1,53 a 1,52 mmol/l), pri minimálnej dávke stúpla za tri týždne z 1,53 na 2,08 mmol/l. Upravený rozdiel bol -0,58 mmol/l (95 % interval spoľahlivosti -0,69 až -0,47). <sup>[<a href="#zdroj-1">1</a>]</sup> Táto časť podporuje záver, že pokles spôsobil liek, a nie iba diéta alebo účasť v štúdii. Veľkosť účinku však platí pre vybraných pacientov, ktorí na AP301 predtým dobre reagovali a vydržali ho užívať 24 týždňov.</p>
<h2>Prečo opatrne s výsledkami po roku</h2>
<p>Podľa výrobcu dosiahlo po 52 týždňoch cieľovú fosfatémiu 66,7 % pacientov s AP301 a 58,6 % pacientov so sevelamérom. <sup>[<a href="#zdroj-13">13</a>]</sup> Približne rovnaké hodnoty zobrazuje aj graf v publikácii. <sup>[<a href="#zdroj-1">1</a>]</sup> Vyzerá to ako dlhodobá prevaha nového lieku, výklad však nie je taký jednoznačný.</p>
<p>Uvedené podiely presne zodpovedajú 190 z 285 a 65 zo 111 pacientov, čo sú počty tých, ktorí štúdiu dokončili. Ak by sa všetci, ktorí ju opustili, považovali za pacientov bez dosiahnutého cieľa, vyšlo by to 190 z 355 (53,5 %) pri AP301 a 65 zo 119 (54,6 %) pri sevelaméri. Je to náš orientačný prepočet, nie analýza autorov. Ukazuje, že zdanlivý rozdiel môže vzniknúť tým, že z jednej skupiny odišlo viac pacientov než z druhej. Autori sekundárne ukazovatele formálne netestovali a v závere prevahu po roku netvrdia. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Podobne treba čítať údaj o vyššej „účinnosti na gram“. Ide o dodatočnú exploračnú analýzu bez korekcie na viacnásobné testovanie. <sup>[<a href="#zdroj-1">1</a>]</sup> Pacient navyše neužíva gramy, ale kapsuly. Z rozpätia dávok (3 až 13 kapsúl AP301 a 3 až 12 tabliet sevelaméru denne) vyplýva, že jedna kapsula AP301 obsahuje 0,7 g a jedna tableta sevelaméru 0,8 g. Priemerná denná dávka v 12. týždni (6,15 g AP301 a 6,04 g sevelaméru) potom zodpovedá približne 9 kapsulám oproti 7 až 8 tabletám, v 52. týždni (6,52 a 7,56 g) asi 9 kusom v oboch skupinách. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>V tom sa AP301 líši od oxid-hydroxidu železitého so sacharózou. V registračnej štúdii stačili v priemere tri tablety denne oproti ôsmim tabletám sevelaméru <sup>[<a href="#zdroj-14">14</a>]</sup> a v čínskej štúdii 3,7 oproti 9,1. <sup>[<a href="#zdroj-11">11</a>]</sup> Tieto tablety sa však musia rozžuvať alebo rozdrviť <sup>[<a href="#zdroj-10">10</a>]</sup>, kým AP301 sa prehĺta. Počet tabliet nie je zanedbateľný: v medzinárodnej štúdii DOPPS (<em>Dialysis Outcomes and Practice Patterns Study</em>) priznalo vynechanie viazača aspoň raz za posledný mesiac 45 % hemodialyzovaných pacientov a s počtom predpísaných tabliet sa vynechávanie skôr zvyšovalo. <sup>[<a href="#zdroj-15">15</a>]</sup></p>
<h2>Znášanlivosť a predčasné ukončenie</h2>
<p>Za 52 týždňov sa v skupine s AP301 (355 pacientov) a v skupine so sevelamérom (119 pacientov) zaznamenalo <sup>[<a href="#zdroj-1">1</a>]</sup>:</p>
<ul>
<li><strong>Predčasné ukončenie účasti:</strong> 70 (19,7 %) oproti 8 (6,7 %).</li>
<li><strong>Ukončenie pre nežiaducu udalosť podľa skúšajúceho:</strong> 17 (4,8 %) oproti 2 (1,7 %).</li>
<li><strong>Ukončenie pre opakovane nameranú fosfatémiu nad 2,75 mmol/l:</strong> 12 (3,4 %) oproti 1 (0,8 %).</li>
<li><strong>Hnačka súvisiaca s liekom:</strong> 61 (17 %) oproti 3 (3 %).</li>
<li><strong>Zmena farby stolice súvisiaca s liekom:</strong> 120 (34 %) oproti 0.</li>
<li><strong>Zvýšenie feritínu hlásené ako nežiaduca udalosť súvisiaca s liekom:</strong> 13 (4 %) oproti 0.</li>
<li><strong>Závažné nežiaduce udalosti:</strong> 30 % oproti 31 %.</li>
<li><strong>Závažné nežiaduce udalosti súvisiace s liekom podľa skúšajúcich:</strong> 10 (3 %) oproti 0.</li>
<li><strong>Úmrtie:</strong> 3 (0,8 %) oproti 1 (0,8 %).</li>
</ul>
<p>Rozdiel v predčasnom ukončení je 13,0 percentuálneho bodu. Podľa nášho prepočtu je jeho 95 % interval spoľahlivosti približne 5,9 až 18,5 bodu. Časť pacientov, ktorí sa pre ťažkosti rozhodli odísť sami, autori zaradili medzi „iné dôvody“ (37 pacientov, 10,4 %, oproti 5, teda 4,2 %). Samotný údaj o ukončení pre nežiaduce udalosti preto problém so znášanlivosťou podhodnocuje. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Hnačka bola prevažne mierna a najčastejšie sa objavila v prvých týždňoch. Liečbu pre ňu podľa autorov ukončili iba dvaja pacienti s AP301. <sup>[<a href="#zdroj-1">1</a>]</sup> Pri otvorenej liečbe treba rátať s tým, že pacient aj lekár môžu hodnotiť ťažkosti pri novom lieku inak než pri dobre známom. Sevelamér navyše pred vstupom užívalo 43 % účastníkov a pacienti s jeho známou neznášanlivosťou boli vylúčení. <sup>[<a href="#zdroj-1">1</a>]</sup> Kontrolná skupina tak bola zostavená z ľudí, u ktorých sa dobrá znášanlivosť sevelaméru dala skôr očakávať.</p>
<p>Viac predčasných ukončení však nie je zvláštnosťou AP301. V registračnej štúdii oxid-hydroxidu železitého so sacharózou odstúpilo pre nežiaduce udalosti 15,7 % pacientov oproti 6,6 % pri sevelaméri. <sup>[<a href="#zdroj-14">14</a>]</sup> Hnačka súvisiaca s citrátom železitým sa v čínskej štúdii vyskytla u 12,9 % pacientov, pri sevelaméri u 2,5 %. <sup>[<a href="#zdroj-16">16</a>]</sup></p>
<p>Tvrdenie, že je liek bezpečný, by sme po tejto štúdii zúžili. Závažné udalosti boli celkovo podobne časté a väčšinou išlo o komplikácie cievneho prístupu. U 10 pacientov ich však skúšajúci pripísali AP301, sevelaméru ani v jednom prípade. <sup>[<a href="#zdroj-1">1</a>]</sup> Úmrtia boli spolu iba štyri a rok sledovania 355 pacientov nestačí na zachytenie zriedkavých alebo neskorých rizík. Žiadne z úmrtí skúšajúci s liečbou nespojili. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<h2>Vplyv na zásoby železa</h2>
<p>AP301 mal uvoľňovať čo najmenej železa. U potkanov sa po jednorazovej dávke značené železo v krvi ani moči nenašlo. U pacientov sa však medián feritínu za prvých 24 týždňov zvýšil o 103 % a do 52. týždňa o ďalších 28 %. Autori pripúšťajú, že malé množstvo železa sa môže vstrebať. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Podľa grafu v prílohe stúpol medián feritínu pri AP301 približne zo 130 na 330 µg/l, kým pri sevelaméri sa zmenil len málo, približne zo 120 na 145 µg/l. Medián saturácie transferínu dosiahol pri AP301 po roku približne 38 % a horný kvartil 48 %. Intravenózne alebo perorálne železo pritom dostávala polovica pacientov s AP301 a dve tretiny pacientov so sevelamérom. <sup>[<a href="#zdroj-1">1</a>]</sup> Vyšší feritín teda nemožno pripísať častejšiemu podávaniu železa v skupine s AP301. Štúdia však nebola navrhnutá na hodnotenie bilancie železa a výsledky mohla skresliť aj súbežná liečba anémie, ktorú protokol jednotne neurčoval. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Viazače s obsahom železa sa medzi sebou líšia:</p>
<ul>
<li><strong>Citrát železitý</strong> dodáva železo v klinicky významnej miere. V 52-týždňovej štúdii bol priemerný feritín 899 oproti 628 µg/l pri aktívnej kontrole a pacienti dostávali menej intravenózneho železa. <sup>[<a href="#zdroj-17">17</a>]</sup></li>
<li><strong>Oxid-hydroxid železitý so sacharózou</strong> zvýšil saturáciu transferínu za 24 týždňov o 4,6 percentuálneho bodu oproti 0,6 bodu pri sevelaméri. Rozdiel vo feritíne medzi skupinami nebol štatisticky významný. Ide o dodatočnú analýzu 549 pacientov, ktorí dokončili 52 týždňov liečby. <sup>[<a href="#zdroj-18">18</a>]</sup></li>
<li><strong>AP301</strong> podľa dostupných údajov nie je z hľadiska železa úplne neutrálny. Ako zdroj železa na liečbu anémie sa neskúmal. <sup>[<a href="#zdroj-1">1</a>]</sup></li>
</ul>
<p>KDIGO v odporúčaniach k anémii z roku 2026 považuje v praktickom bode pri liečbe železom za rozumné pozastaviť jeho pravidelné podávanie pri feritíne nad 700 µg/l alebo saturácii transferínu 40 % a viac. <sup>[<a href="#zdroj-19">19</a>]</sup> Keďže horný kvartil saturácie bol pri AP301 po roku 48 %, túto hranicu prekračovala najmenej štvrtina hodnotených pacientov. Ak by sa liek dostal do praxe, dávku intravenózneho železa by bolo treba určovať aj s ohľadom na viazač. Pri registrovanom citráte železitom sa má liečba pri feritíne nad 700 µg/l alebo saturácii transferínu nad 40 % dočasne prerušiť. <sup>[<a href="#zdroj-27">27</a>]</sup></p>
<h2>Súvislosť s mortalitou zostáva otvorená</h2>
<p>Autori RESPOND-1 v úvode pripomínajú japonskú observačnú štúdiu, podľa ktorej mali pacienti s viazačmi na báze železa najnižší výskyt úmrtí a kardiovaskulárnych príhod. <sup>[<a href="#zdroj-1">1</a>]</sup> V pôvodnej práci je záver opatrnejší. Priame porovnanie s ostatnými viazačmi dalo pomer hazardov 0,81 s 95 % intervalom spoľahlivosti 0,58 až 1,13, teda bez štatisticky významného rozdielu. <sup>[<a href="#zdroj-20">20</a>]</sup> Výrazne nižšie riziko vyšlo iba oproti pacientom bez akéhokoľvek viazača. Pacient však môže byť bez viazača práve preto, že málo je a má nízku fosfatémiu. Zvyškové skreslenie tu preto považujeme za pravdepodobné.</p>
<p>Metaanalýza 19 randomizovaných štúdií so 4 719 dialyzovanými pacientmi potvrdila, že viazače na báze železa nie sú pri znižovaní fosfatémie horšie než aktívna liečba. Otázku kardiovaskulárnych príhod a mortality nechala na ďalší výskum. <sup>[<a href="#zdroj-21">21</a>]</sup> RESPOND-1 na ňu neodpovedá ani veľkosťou, ani trvaním.</p>
<h2>Ako dôveryhodný je výsledok</h2>
<p>Pre fosfatémiu je dôveryhodnosť pomerne vysoká. Meria sa laboratórne, skupiny boli na začiatku vyrovnané, hranica noninferiority bola prísna a účinok samostatne potvrdila aj fáza s vysadením. Nezaslepenie mohlo ovplyvniť stravovanie a pravidelnosť užívania, samotné meranie však sotva.</p>
<p>Slabšie miesta sú inde <sup>[<a href="#zdroj-1">1</a>]</sup>:</p>
<ul>
<li>Chýbajúce hodnoty sa dopĺňali viacnásobnou imputáciou. Článok neuvádza, ako by sa výsledok zmenil, keby pacienti, ktorí odišli, mali horšiu fosfatémiu než tí, ktorí zostali. Do 12. týždňa bol úbytok zrejme malý: laboratórnu kontrolu parathormónu v tom čase malo 331 z 355 a 114 zo 119 pacientov. Pri hodnotení po roku je to podstatná otázka.</li>
<li>Príjem fosfátov v strave sa nemeral. Priemerná adherencia vychádzala v oboch skupinách veľmi vysoká (98 % a 100 %), no v bežnej praxi s takou počítať nemožno.</li>
<li>Záznam v ClinicalTrials.gov vznikol v júni 2025, až po skončení sledovania. Podľa autorov bola štúdia pred náborom zaregistrovaná v čínskom registri. Ten sme samostatne neoverili.</li>
<li>Kvalita života ani spokojnosť s liečbou sa medzi výsledkami neuvádzajú, hoci pri voľbe medzi dvoma rovnako účinnými viazačmi by mali veľký význam.</li>
</ul>
<h2>Prenosnosť na slovenských dialyzovaných pacientov</h2>
<p>Výsledky sa dajú preniesť len čiastočne. Účastníci mali priemerne 51 rokov, index telesnej hmotnosti 22,6 až 23 kg/m² a diabetes bol príčinou zlyhania obličiek u 64 zo 474 (14 %). <sup>[<a href="#zdroj-1">1</a>]</sup> V registri Európskej renálnej asociácie (ERA) bol koncom roka 2023 medián veku slovenských dialyzovaných pacientov 67 rokov a diabetes bol základnou chorobou u 876 z 3 183 (28 %). Slovenské údaje v registri zahŕňajú iba dialyzovaných pacientov a pokrývajú 4,47 milióna obyvateľov, teda nie celé Slovensko. <sup>[<a href="#zdroj-22">22</a>]</sup></p>
<p>Štúdia vylúčila aj ľudí hospitalizovaných pre závažnú kardiovaskulárnu alebo cievnu mozgovú príhodu v posledných šiestich mesiacoch, pacientov s aktívnym ochorením tráviaceho traktu, s aktívnou infekciou a s nádorovým ochorením v posledných piatich rokoch. <sup>[<a href="#zdroj-1">1</a>]</sup> Na krehkého staršieho pacienta s diabetickou gastroparézou, polyfarmáciou a sklonom k hnačke sa preto údaje o znášanlivosti prenášajú ťažko. Kto už viazač užíval, musel mať navyše pri vyšetrení fosfatémiu pod 2,58 mmol/l, takže pacienti s veľmi vysokou fosfatémiou napriek liečbe sa do štúdie nedostali. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Pri osobitných skupinách treba počítať s týmito medzerami:</p>
<ul>
<li><strong>Peritoneálna dialýza:</strong> údaje pochádzajú od 34 pacientov s AP301. Do fázy s vysadením títo pacienti nevstúpili a ľudia s nedávnou peritonitídou boli vylúčení. <sup>[<a href="#zdroj-1">1</a>]</sup></li>
<li><strong>CKD bez dialýzy a deti:</strong> štúdia ich nezahŕňala. <sup>[<a href="#zdroj-1">1</a>]</sup></li>
<li><strong>Transplantácia:</strong> pacienti s plánovanou transplantáciou boli vylúčení. <sup>[<a href="#zdroj-1">1</a>]</sup> Súhrn charakteristických vlastností sevelamériumkarbonátu upozorňuje na znížené hladiny cyklosporínu, mykofenolátu a takrolimu opísané po transplantácii. <sup>[<a href="#zdroj-23">23</a>]</sup> Pre AP301 publikácia interakčné údaje neuvádza.</li>
</ul>
<h2>Čo z toho vyplýva pre slovenské pracovisko</h2>
<p>Štúdia dnes nie je dôvodom meniť liečbu. V údajoch Európskej liekovej agentúry (EMA) k 2. januáru 2027 AP301 medzi centrálne registrovanými liekmi nie je. <sup>[<a href="#zdroj-24">24</a>]</sup> Výrobca oznámil, že čínsky regulačný úrad prijal v auguste 2026 žiadosť o registráciu na posúdenie a schválenie očakáva v roku 2027. <sup>[<a href="#zdroj-25">25</a>]</sup></p>
<p>Zoznam kategorizovaných liekov platný od 1. januára 2027 určuje indikačné obmedzenia pre sevelamér, uhličitan lantanitý aj kombináciu octanu vápenatého s uhličitanom horečnatým. Sevelamér a uhličitan lantanitý sú hradené vtedy, ak je pri viazačoch s obsahom vápnika splnená aspoň jedna z podmienok:</p>
<ul>
<li>fosfatémia pretrváva nad 1,8 mmol/l,</li>
<li>kalciémia stúpne nad 2,38 mmol/l,</li>
<li>klinicky alebo rádiologicky sa potvrdia kalcifikáty v mäkkých tkanivách,</li>
<li>intaktný parathormón je pod 150 pg/ml v dvoch po sebe nasledujúcich vyšetreniach s odstupom najmenej jeden mesiac.</li>
</ul>
<p>Účinnosť sa má vyhodnocovať každý mesiac. Ak fosfatémia stúpne nad počiatočnú hodnotu, ďalšia liečba sa už neuhrádza. Viazač na báze železa v tomto zozname nie je. <sup>[<a href="#zdroj-26">26</a>]</sup> Chýba v ňom Velphoro aj citrát železitý Xoanacyl, ktorý má v Európskej únii od júna 2025 registráciu na súbežnú liečbu zvýšenej fosfatémie a nedostatku železa pri CKD. <sup>[<a href="#zdroj-24">24</a>, <a href="#zdroj-27">27</a>]</sup> Registrácia v Európskej únii teda ešte neznamená bežnú úhradu na Slovensku.</p>
<p>Zo štúdie si napriek tomu možno odniesť niekoľko praktických bodov pre prácu s viazačmi:</p>
<ul>
<li><strong>Po začatí viazača s obsahom železa sa na hnačku pýtajme aktívne v prvých týždňoch.</strong> Pri AP301 aj pri oxid-hydroxide železitom so sacharózou sa objavovala najmä na začiatku a zvyčajne ustúpila. <sup>[<a href="#zdroj-1">1</a>, <a href="#zdroj-10">10</a>]</sup></li>
<li><strong>Tmavá stolica môže zakryť krvácanie do tráviaceho traktu.</strong> Súhrn charakteristických vlastností lieku Velphoro na to výslovne upozorňuje a dopĺňa, že liek neovplyvňuje guajakové ani imunologické testy na skryté krvácanie. Kontraindikovaný je pri hemochromatóze a iných poruchách s hromadením železa. <sup>[<a href="#zdroj-10">10</a>]</sup></li>
<li><strong>Skontrolujme časovanie ostatných liekov.</strong> Levotyroxín, doxycyklín, alendronát a inhibítory prolylhydroxylázy vadadustat a roxadustat sa majú podať aspoň hodinu pred liekom Velphoro alebo dve hodiny po ňom. <sup>[<a href="#zdroj-10">10</a>]</sup> Sevelamér sa nemá užívať súčasne s ciprofloxacínom. <sup>[<a href="#zdroj-23">23</a>]</sup></li>
<li><strong>Pri nedostatočnom účinku najprv zistime, koľko tabliet pacient skutočne užíva a či ich berie s jedlom.</strong> Až potom má zmysel zvyšovať dávku, meniť viazač alebo upravovať dialyzačný predpis.</li>
</ul>
<h2>Čo prinesú prebiehajúce štúdie</h2>
<p>Štúdia RESPOND-2 v USA a Číne porovnáva AP301 s veľmi nízkou dávkou toho istého lieku, primárny ukazovateľ hodnotí po ôsmich týždňoch a plánovala 264 pacientov. Na rozdiel od RESPOND-1 je zaslepená. <sup>[<a href="#zdroj-28">28</a>]</sup> Lepšie by preto mohla ukázať, koľko ťažkostí skutočne spôsobuje liek, hoci tmavá stolica môže zaslepenie oslabiť. Podľa výrobcu sa nábor skončil v máji 2026 a štúdia sa má dokončiť v druhom štvrťroku 2027. <sup>[<a href="#zdroj-25">25</a>]</sup></p>
<p>Dôležitejšia pre celú oblasť je medzinárodná štúdia PHOSPHATE s plánovanými 3 600 pacientmi na hemodialýze alebo peritoneálnej dialýze. Porovnáva prísny cieľ do 1,50 mmol/l s voľnejším prístupom, pri ktorom sa viazače vysadia a vrátia sa až pri fosfatémii nad 2,50 mmol/l. Hodnotí úmrtia z kardiovaskulárnych príčin a závažné kardiovaskulárne príhody, ktoré sa neskončili smrťou. Zber údajov pre primárny ukazovateľ sa má podľa registra skončiť 31. decembra 2027, hlavné výsledky teda možno čakať až potom. <sup>[<a href="#zdroj-29">29</a>, <a href="#zdroj-30">30</a>]</sup> Ak prísna kontrola prínos neukáže, bude treba prehodnotiť, koľko tabliet od pacientov vôbec žiadať.</p>
<h2>Záver</h2>
<p>AP301 znížil fosfatémiu dialyzovaných pacientov v podobnej miere ako sevelamér. Sprevádzala ho však častejšia hnačka a takmer trojnásobný podiel predčasných ukončení. Počet kapsúl nebol zjavne nižší než počet tabliet sevelaméru. Prednosťou môže byť, že sa prehĺta a nepatrí medzi viazače s obsahom vápnika. Nejasný zostáva dlhodobý vplyv na zásoby železa a chýba akýkoľvek dôkaz o klinických výsledkoch. Ak sa liek raz dostane aj k nám, bude to ďalšia možnosť pre pacienta, ktorému dostupné viazače nevyhovujú. Dôvod na výmenu dobre znášanej a účinnej liečby štúdia nedáva.</p>
<h2>Zdroje</h2>
<p><small>Práce 3 až 9, 11, 12, 14 až 18, 20 a 21 sme posudzovali podľa abstraktu, nie podľa celého textu.</small></p>
<ol>
<li id="zdroj-1"><small><em>Liangying Gan, Guangyu Bi, Jinsheng Xu, Hong Ye, Huijuan Mao, Houyong Dai, Pei Wang, Qing Gao, Yuqing Chen, Yi Li, Jiyi Huang, Yan Xu, Hongli Lin, Aimin Zhong, Jiaxiang Ding, Jing Chen, Yanqing Chi, Huixiao Zheng, Bin Liu, Xiaoliang Zhang, Ming Shi, Yuehong Li, Li Wang, Lihua Wang, Ping Luo, Gang Long, Hua Li, Hao Zhang, Ming Liang, Leyi Gu, Tongqiang Liu, Fang Yuan, Kanghui Li, Li Zhou, Wei Lu, Shuxing Liu, Qinkai Chen, Qiuling Fan, Hong Cheng, Songyan Wang, Dongliang Zhang, Bing Liao, Kunling Ma, Zhiming Ye, Weimin Yu, Ai Peng, Niansong Wang, Ling Wu, Jianqin Wang, Song Wang, Glenn M. Chertow, Jiajun Hong, Ying He, Yingxue Cathy Liu, Gavin Xia, Jin Tian, Li Zuo. Randomized Controlled Trial of a Novel Iron-Based Phosphate Binder in Patients on Dialysis With Hyperphosphatemia. Kidney International Reports. 2027, 12(2), 107173. <a href="https://doi.org/10.1016/j.ekir.2026.107173" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2026.107173</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43219772/" target="_blank" rel="noopener noreferrer">PubMed 43219772</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2468024926034054" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-2"><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD-MBD Update Work Group. KDIGO 2017 Clinical Practice Guideline Update for the Diagnosis, Evaluation, Prevention, and Treatment of Chronic Kidney Disease-Mineral and Bone Disorder (CKD-MBD). Kidney International Supplements. 2017, 7(1), 1 až 59. <a href="https://doi.org/10.1016/j.kisu.2017.04.001" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kisu.2017.04.001</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30675420/" target="_blank" rel="noopener noreferrer">PubMed 30675420</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2157171617300011" target="_blank" rel="noopener noreferrer">Vydavateľ</a> Oprava: <a href="https://doi.org/10.1016/j.kisu.2017.10.001" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kisu.2017.10.001</a>.</em></small></li>
<li id="zdroj-3"><small><em>Markus Ketteler, Pieter Evenepoel, Rachel M Holden, Tamara Isakova, Hanne Skou Jørgensen, Hirotaka Komaba, Thomas L Nickolas, Smeeta Sinha, Marc G Vervloet, Michael Cheung, Jennifer M King, Morgan E Grams, Michel Jadoul, Rosa M A Moysés, Conference Participants. Chronic kidney disease-mineral and bone disorder: conclusions from a Kidney Disease: Improving Global Outcomes (KDIGO) Controversies Conference. Kidney International. 2025, 107(3), 405 až 423. <a href="https://doi.org/10.1016/j.kint.2024.11.013" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2024.11.013</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39864017/" target="_blank" rel="noopener noreferrer">PubMed 39864017</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S008525382400810X" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-4"><small><em>Suetonia C Palmer, Andrew Hayen, Petra Macaskill, Fabio Pellegrini, Jonathan C Craig, Grahame J Elder, Giovanni F M Strippoli. Serum Levels of Phosphorus, Parathyroid Hormone, and Calcium and Risks of Death and Cardiovascular Disease in Individuals With Chronic Kidney Disease: A Systematic Review and Meta-analysis. JAMA. 2011, 305(11), 1119 až 1127. <a href="https://doi.org/10.1001/jama.2011.308" target="_blank" rel="noopener noreferrer">DOI 10.1001/jama.2011.308</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/21406649/" target="_blank" rel="noopener noreferrer">PubMed 21406649</a> · <a href="https://jama.jamanetwork.com/article.aspx?doi=10.1001/jama.2011.308" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-5"><small><em>Daniel Edmonston, Tamara Isakova, Laura M. Dember, Sophia Waymyers, Davy Andersen, Kevin E. Chan, Hrishikesh Chakraborty, Myles Wolf. Higher versus Lower Phosphate Targets for Patients Undergoing In-Center Hemodialysis: A Randomized Controlled Trial. Journal of the American Society of Nephrology. 2025, 36(12), 2445 až 2455. <a href="https://doi.org/10.1681/ASN.0000000765" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.0000000765</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40638247/" target="_blank" rel="noopener noreferrer">PubMed 40638247</a> · <a href="https://www.ovid.com/10.1681/ASN.0000000765" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-6"><small><em>Yoshitaka Isaka, Takayuki Hamano, Hideki Fujii, Yoshihiro Tsujimoto, Fumihiko Koiwa, Yusuke Sakaguchi, Ryoichi Tanaka, Noriyuki Tomiyama, Fuminari Tatsugami, Satoshi Teramukai. Optimal Phosphate Control Related to Coronary Artery Calcification in Dialysis Patients. Journal of the American Society of Nephrology. 2021, 32(3), 723 až 735. <a href="https://doi.org/10.1681/ASN.2020050598" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.2020050598</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33547218/" target="_blank" rel="noopener noreferrer">PubMed 33547218</a> · <a href="https://www.ovid.com/10.1681/ASN.2020050598" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-7"><small><em>Hiroaki Ogata, Masafumi Fukagawa, Hideki Hirakata, Tatsuo Kagimura, Masanori Fukushima, Tadao Akizawa, LANDMARK Investigators and Committees. Effect of Treating Hyperphosphatemia With Lanthanum Carbonate vs Calcium Carbonate on Cardiovascular Events in Patients With Chronic Kidney Disease Undergoing Hemodialysis: The LANDMARK Randomized Clinical Trial. JAMA. 2021, 325(19), 1946 až 1954. <a href="https://doi.org/10.1001/jama.2021.4807" target="_blank" rel="noopener noreferrer">DOI 10.1001/jama.2021.4807</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34003226/" target="_blank" rel="noopener noreferrer">PubMed 34003226</a> · <a href="https://jamanetwork.com/journals/jama/fullarticle/2779993" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-8"><small><em>Patrizia Natale, Suetonia C Green, Marinella Ruospo, Jonathan C Craig, Mariacristina Vecchio, Grahame J Elder, Giovanni FM Strippoli. Phosphate binders for preventing and treating chronic kidney disease-mineral and bone disorder (CKD-MBD). Cochrane Database of Systematic Reviews. 2025, 2025(6), CD006023. <a href="https://doi.org/10.1002/14651858.CD006023.pub4" target="_blank" rel="noopener noreferrer">DOI 10.1002/14651858.CD006023.pub4</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40576086/" target="_blank" rel="noopener noreferrer">PubMed 40576086</a> · <a href="https://doi.wiley.com/10.1002/14651858.CD006023.pub4" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12203645/" target="_blank" rel="noopener noreferrer">Plný text v PMC</a>. Podpora uvedená v prehľade: interné zdroje nijaké; externé zdroje SDN, Multidisciplinary Clinical Research Career Development Program, CTSA KL2, grant RR024990, USA (prehľad z roku 2011) a National Institute for Health Research (NIHR) Systematic Reviews Programme, Cochrane Incentive Award Scheme, projekt 17/62/20, Spojené kráľovstvo (aktualizácia z roku 2018). Vyjadrené názory patria autorom a nemusia zodpovedať názorom NHS, NIHR ani Department of Health and Social Care.</em></small></li>
<li id="zdroj-9"><small><em>Bing Zhuang, Liangying Gan, Bin Liu, Weijie Yuan, Ming Shi, Ai Peng, Lihua Wang, Xiaolan Chen, Tongqiang Liu, Shiying Zhang, Song Wang, Qing Gao, Baoxing Wang, Huixiao Zheng, Changhua Liu, Yuan Luo, Hong Ye, Hongli Lin, Yiwen Li, Qiang He, Feng Zheng, Ping Luo, Gang Long, Wei Lu, Kanghui Li, Junwei Yang, Yingxue Cathy Liu, Zhizheng Zhang, Xiaoling Li, Weifeng Zhang, Li Zuo. Tolerability, safety and efficacy of a novel phosphate binder VS-505 (AP301): a Phase 2 dose-escalation and dose-ranging study in patients undergoing maintenance hemodialysis. Nephrology Dialysis Transplantation. 2024, 39(10), 1649 až 1661. <a href="https://doi.org/10.1093/ndt/gfae053" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfae053</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38453435/" target="_blank" rel="noopener noreferrer">PubMed 38453435</a> · <a href="https://academic.oup.com/ndt/article/39/10/1649/7624212" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-10"><small><em>Európska lieková agentúra. Velphoro (oxid-hydroxid železitý so sacharózou). Súhrn charakteristických vlastností lieku. <a href="https://www.ema.europa.eu/sk/documents/product-information/velphoro-epar-product-information_sk.pdf" target="_blank" rel="noopener noreferrer">Informácie o lieku, EMA</a></em></small></li>
<li id="zdroj-11"><small><em>Jun Liu, Li Zuo, Sebastian Walpen, Laurence Bernard, Matthieu Marty, Milica Enoiu. Efficacy and Safety of Sucroferric Oxyhydroxide Compared with Sevelamer Carbonate in Chinese Dialysis Patients with Hyperphosphataemia: A Randomised, Open-Label, Multicentre, 12-Week Phase III Study. Nephron. 2024, 148(1), 22 až 33. <a href="https://doi.org/10.1159/000531869" target="_blank" rel="noopener noreferrer">DOI 10.1159/000531869</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37473746/" target="_blank" rel="noopener noreferrer">PubMed 37473746</a> · <a href="https://karger.com/article/doi/10.1159/000531869" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-12"><small><em>Jie Ma, Bicheng Liu, Jialiang Pang, Pei Wang, Ying Li, Caili Wang, Donghui Zheng, Xiaoping Wang, Xiumei Hu, Jianrong Zhao, Xinzhou Zhang, Changchun Cao, Zunsong Wang, Li Xing, Suhua Li, Hong Cheng, Jian Huang, Yi Yang, Xiaolan Chen, Kun Ye, Tiekun Yan, Lianhua Chen, Guojuan Zhang, Feng Zheng, Siyuan Teng, Qing Zhu, Hong Liu, Xuemei Li. Efficacy and safety of ferric citrate tablets in Chinese patients with hyperphosphatemia undergoing maintenance hemodialysis: a multicenter, randomized, open-label, active-controlled, phase III trial. Renal Failure. 2026, 48(1), 2534019. <a href="https://doi.org/10.1080/0886022X.2025.2534019" target="_blank" rel="noopener noreferrer">DOI 10.1080/0886022X.2025.2534019</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42675918/" target="_blank" rel="noopener noreferrer">PubMed 42675918</a> · <a href="https://www.tandfonline.com/doi/full/10.1080/0886022X.2025.2534019" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-13"><small><em>Alebund Pharmaceuticals. Alebund's AP301 NDA Accepted for Review by China's NMPA. Tlačová správa výrobcu. 2026. <a href="https://en.prnasia.com/releases/apac/alebund-s-ap301-nda-accepted-for-review-by-china-s-nmpa-543327.shtml" target="_blank" rel="noopener noreferrer">PR Newswire Asia</a></em></small></li>
<li id="zdroj-14"><small><em>Jürgen Floege, Adrian C Covic, Markus Ketteler, Anjay Rastogi, Edward M F Chong, Sylvain Gaillard, Laura J Lisk, Stuart M Sprague, PA21 Study Group. A phase III study of the efficacy and safety of a novel iron-based phosphate binder in dialysis patients. Kidney International. 2014, 86(3), 638 až 647. <a href="https://doi.org/10.1038/ki.2014.58" target="_blank" rel="noopener noreferrer">DOI 10.1038/ki.2014.58</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/24646861/" target="_blank" rel="noopener noreferrer">PubMed 24646861</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253815303197" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-15"><small><em>Rachel B. Fissell, Angelo Karaboyas, Brian A. Bieber, Ananda Sen, Yun Li, Antonio A. Lopes, Takashi Akiba, Jürgen Bommer, Jean Ethier, Michel Jadoul, Ronald L. Pisoni, Bruce M. Robinson, Francesca Tentori. Phosphate binder pill burden, patient-reported non-adherence, and mineral bone disorder markers: Findings from the DOPPS. Hemodialysis International. 2016, 20(1), 38 až 49. <a href="https://doi.org/10.1111/hdi.12315" target="_blank" rel="noopener noreferrer">DOI 10.1111/hdi.12315</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/25975222/" target="_blank" rel="noopener noreferrer">PubMed 25975222</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/hdi.12315" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-16"><small><em>Yong Wang, Xiangmei Chen, Hanyu Zhu, Zhiyong Guo, Yibin Yang, Ping Luo, Yani He, Yan Xu, Daxi Ji, Xinlu Gao, Xiuli Sun, Changying Xing, Yu Wang, Xiaohui Wang, Shuping Zhao, Yan Guan, Hongli Lin, Aimin Zhong, Hua Shui, Fengmin Shao, Lu Lv, Yuehong Yan, Xiaokun Sun, Lei Zhang. Efficacy and Safety of Ferric Citrate on Hyperphosphatemia among Chinese Patients with Chronic Kidney Disease Undergoing Hemodialysis: A Phase III Multicenter Randomized Open-Label Active-Drug-Controlled Study. American Journal of Nephrology. 2023, 54(11-12), 479 až 488. <a href="https://doi.org/10.1159/000534484" target="_blank" rel="noopener noreferrer">DOI 10.1159/000534484</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37812931/" target="_blank" rel="noopener noreferrer">PubMed 37812931</a> · <a href="https://karger.com/article/doi/10.1159/000534484" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-17"><small><em>Julia B Lewis, Mohammed Sika, Mark J Koury, Peale Chuang, Gerald Schulman, Mark T Smith, Frederick C Whittier, Douglas R Linfert, Claude M Galphin, Balaji P Athreya, A Kaldun Nossuli, Ingrid J Chang, Samuel S Blumenthal, John Manley, Steven Zeig, Kotagal S Kant, Juan Jose Olivero, Tom Greene, Jamie P Dwyer, Collaborative Study Group. Ferric Citrate Controls Phosphorus and Delivers Iron in Patients on Dialysis. Journal of the American Society of Nephrology. 2015, 26(2), 493 až 503. <a href="https://doi.org/10.1681/ASN.2014020212" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.2014020212</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/25060056/" target="_blank" rel="noopener noreferrer">PubMed 25060056</a> · <a href="https://www.ovid.com/00001751-201502000-00028" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-18"><small><em>Adrian C. Covic, Jürgen Floege, Markus Ketteler, Stuart M. Sprague, Laura Lisk, Viatcheslav Rakov, Anjay Rastogi. Iron-related parameters in dialysis patients treated with sucroferric oxyhydroxide. Nephrology Dialysis Transplantation. 2017, 32(8), 1330 až 1338. <a href="https://doi.org/10.1093/ndt/gfw242" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfw242</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/27342579/" target="_blank" rel="noopener noreferrer">PubMed 27342579</a> · <a href="https://academic.oup.com/ndt/article/32/8/1330/3059437" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-19"><small><em>Marcello Tonelli, Jeffery S. Berns, Biykem Bozkurt, Rebecca S. Cheung, Yarieli Cuevas, Emmanuel E. Effa, Michele F. Eisenga, Steven Fishbane, Yelena Z. Ginzburg, Volker H. Haase, S. Susan Hedayati, Siah Kim, José A. Moura-Neto, Evi V. Nagler, Patrick Rossignol, Manisha Sahay, Tetsuhiro Tanaka, Angela Yee-Moon Wang, David C. Wheeler, Jodie L. Babitt, Kidney Disease: Improving Global Outcomes (KDIGO) Anemia Work Group. KDIGO 2026 Clinical Practice Guideline for the Management of Anemia in Chronic Kidney Disease (CKD). Kidney International. 2026, 109(1S), S1 až S99. <a href="https://doi.org/10.1016/j.kint.2025.06.006" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2025.06.006</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41485812/" target="_blank" rel="noopener noreferrer">PubMed 41485812</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253825004958" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-20"><small><em>Akihito Tanaka, Sho Sasaki, Hisashi Noma, Jui Wang, Yoshihiro Onishi, Daijo Inaguma. Effects of iron-based phosphate binders on mortality and cardiovascular events in patients receiving maintenance dialysis. Scientific Reports. 2023, 13(1), 16051. <a href="https://doi.org/10.1038/s41598-023-43177-9" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41598-023-43177-9</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37749304/" target="_blank" rel="noopener noreferrer">PubMed 37749304</a> · <a href="https://www.nature.com/articles/s41598-023-43177-9" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-21"><small><em>Yan Zhu, Jinlan Rao, Xueling Liao, Jihong Ou, Wei Li, Chao Xue. Using iron-based phosphate binders in phosphate reduction and anemia improvement in patients receiving dialysis: a meta-analysis of randomized controlled trials. International Urology and Nephrology. 2021, 53(9), 1899 až 1909. <a href="https://doi.org/10.1007/s11255-021-02820-y" target="_blank" rel="noopener noreferrer">DOI 10.1007/s11255-021-02820-y</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33675476/" target="_blank" rel="noopener noreferrer">PubMed 33675476</a> · <a href="https://link.springer.com/10.1007/s11255-021-02820-y" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-22"><small><em>Marin W F Hoekstra, Rianne Boenink, Marjolein Bonthuis, Brittany A Boerstra, Megan E Astley, Iris R Montez de Sousa, Nikola Gjorgjievski, Halima Resic, Nicos Mitsides, Kristine Hommel, Rebecca Guidotti, Inmaculada Marín Sánchez, María F Slon-Roblero, Marta Artamendi, Pazit Beckerman, Lukas Buchwinkler, Ryszard Gellert, Viktorija Kuzema, Adrián Okša, Jordi Comas, Line M T J Heylen, Mathilde Lassalle, Sara Hernandez Ramirez, Shalini Santhakumaran, Nurhan Seyahi, Anders Åsberg, Laurent E Weekers, José M Muñoz-Terol, Sara Trujillo-Alemán, Fatime Memeti Smaili, Mai Ots-Rosenberg, Olafur S Indridason, Kirill S Komissarov, Marc A G J ten Dam, Maria Stendahl, Ana A Galvão, Alberto Ortiz, Vianda S Stel, Anneke Kramer. The ERA Registry Annual Report 2023: epidemiology of kidney replacement therapy in Europe, with a focus on age comparisons. Clinical Kidney Journal. 2026, 19(5), sfag036. <a href="https://doi.org/10.1093/ckj/sfag036" target="_blank" rel="noopener noreferrer">DOI 10.1093/ckj/sfag036</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42100711/" target="_blank" rel="noopener noreferrer">PubMed 42100711</a> · <a href="https://academic.oup.com/ckj/article/doi/10.1093/ckj/sfag036/8472860" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-23"><small><em>Európska lieková agentúra. Renvela (sevelamériumkarbonát). Súhrn charakteristických vlastností lieku. <a href="https://www.ema.europa.eu/sk/documents/product-information/renvela-epar-product-information_sk.pdf" target="_blank" rel="noopener noreferrer">Informácie o lieku, EMA</a></em></small></li>
<li id="zdroj-24"><small><em>Európska lieková agentúra. Údaje o liekoch posudzovaných centrálnym postupom, stav k 2. januáru 2027. <a href="https://www.ema.europa.eu/en/documents/report/medicines-output-medicines_json-report_en.json" target="_blank" rel="noopener noreferrer">Strojovo čitateľný súbor EMA</a></em></small></li>
<li id="zdroj-25"><small><em>Alebund Pharmaceuticals. Alebund Pharmaceuticals Announces 2026 Interim Results. Správa výrobcu. 2026. <a href="https://macaubusiness.com/alebund-pharmaceuticals-announces-2026-interim-results/" target="_blank" rel="noopener noreferrer">Macau Business</a></em></small></li>
<li id="zdroj-26"><small><em>Ministerstvo zdravotníctva Slovenskej republiky. Zoznam kategorizovaných liekov 1. 1. 2027 až 31. 1. 2027, časť A a zoznam indikačných obmedzení. <a href="https://www.health.gov.sk/odbornik/kategorizacia-a-cenotvorba/kategorizacia-liekov/zoznam-kategorizovanych-liekov/lieky202701/" target="_blank" rel="noopener noreferrer">Zoznam MZ SR</a></em></small></li>
<li id="zdroj-27"><small><em>Európska lieková agentúra. Xoanacyl (koordinačný komplex citrátu železitého). Súhrn charakteristických vlastností lieku. <a href="https://www.ema.europa.eu/sk/documents/product-information/xoanacyl-epar-product-information_sk.pdf" target="_blank" rel="noopener noreferrer">Informácie o lieku, EMA</a></em></small></li>
<li id="zdroj-28"><small><em>A Study of a Novel Iron-based Phosphate Binder AP301 in Patients With Hyperphosphatemia in the U.S. and China (RESPOND-2). ClinicalTrials.gov. <a href="https://clinicaltrials.gov/study/NCT06933472" target="_blank" rel="noopener noreferrer">Záznam štúdie NCT06933472</a></em></small></li>
<li id="zdroj-29"><small><em>Pragmatic Randomised Trial of High Or Standard PHosphAte Targets in End-stage Kidney Disease (PHOSPHATE). ClinicalTrials.gov. <a href="https://clinicaltrials.gov/study/NCT03573089" target="_blank" rel="noopener noreferrer">Záznam štúdie NCT03573089</a></em></small></li>
<li id="zdroj-30"><small><em>Arti Sharma Parpia, Ruchi Kumra, Caleb Mansell, Ziv Harel, Jeffrey Perl, Orit Kliuk Ben-Bassat, Ron Wald. Phosphate: latest news and ongoing trials. Clinical Kidney Journal. 2026, 19(5), sfag108. <a href="https://doi.org/10.1093/ckj/sfag108" target="_blank" rel="noopener noreferrer">DOI 10.1093/ckj/sfag108</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42311904/" target="_blank" rel="noopener noreferrer">PubMed 42311904</a> · <a href="https://academic.oup.com/ckj/article/doi/10.1093/ckj/sfag108/8607827" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
];

// ── Vkladanie do databázy ──────────────────────────────────────────────────────

// Pri pokyne „bez avíz a newslettera“ nastav na true pre celú túto dávku.
// Samotné vypnutie avíz ponechá článok v týždennom prehľade.
$suppressNewsletter = true;
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'suppress_newsletter' => $suppressNewsletter,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_ap301-viazac-fosfatov-sevelamer-dialyza_article',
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
