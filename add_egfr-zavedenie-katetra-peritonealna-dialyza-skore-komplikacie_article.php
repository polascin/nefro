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
    'title'        => 'eGFR pri zavedení katétra na peritoneálnu dialýzu a skoré komplikácie: údaje severoamerického registra',
    'slug'         => 'egfr-zavedenie-katetra-peritonealna-dialyza-skore-komplikacie',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'V registri 1 537 pacientov súviselo začatie peritoneálnej dialýzy do 30 dní od zavedenia katétra s vyšším rizikom skorých komplikácií. Vzťah k eGFR pri zavedení bol menej jednoznačný.',
    'content'      => <<<'HTML'
<p>Retrospektívna analýza severoamerického registra katétrov na peritoneálnu dialýzu (PD) zahŕňala 1&nbsp;537 pacientov. Pri porovnaní dvoch skupín podľa odhadovanej glomerulovej filtrácie (eGFR) pri zavedení katétra sa riziko komplikácií súvisiacich s PD počas prvých 90 dní významne nelíšilo: 22 % pri eGFR ≤ 9 ml/min/1,73 m² a 18 % pri eGFR &gt; 9 ml/min/1,73 m² (p = 0,4). V skupine s eGFR ≤ 9 však každý 1 ml/min nižšej eGFR súvisel s o 10 % vyšším rizikom komplikácií (upravený pomer rizík, HR, 1,10; 95 % interval spoľahlivosti, IS, 1,01 až 1,19). Začatie PD do 30 dní od zavedenia katétra súviselo s približne trojnásobným rizikom (upravený pomer rizík 3,15; 95 % IS 1,48 až 6,67). [1]</p>
<p>Ide o observačné údaje, ktoré ukazujú asociáciu, nie príčinný vzťah. Hodnota eGFR nebola štandardizovaná ani zmeraná pri začatí dialýzy. Práca neposudzovala predialyzačnú starostlivosť ani zanorené katétre a riziko prechodu na hemodialýzu sa medzi skupinami nelíšilo. Záver autorov, že zavádzanie katétra a začatie PD pri vyššej eGFR môže znížiť počet skorých komplikácií, je preto hypotéza, ktorú treba overiť. Sama osebe nie je dôvodom meniť indikácie začatia dialýzy. [1]</p>
<p>Pre slovenskú prax je štúdia zaujímavá z iného dôvodu. Ukazuje, že dve rozhodnutia, ktoré sa v ambulancii často zlievajú do jedného, totiž kedy zaviesť katéter a kedy začať dialýzu, majú odlišný dôkazový základ a možno aj odlišné dôsledky.</p>
<figure>
<a href="img/egfr-zavedenie-katetra-peritonealna-dialyza-skore-komplikacie.webp" rel="noopener noreferrer" target="_blank"><img src="img/egfr-zavedenie-katetra-peritonealna-dialyza-skore-komplikacie.webp" alt="Ilustračná scéna: priesvitné brucho so stočeným hrotom katétra na peritoneálnu dialýzu v malej panve." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná poloschematická scéna uloženia katétra na peritoneálnu dialýzu. Nejde o snímku konkrétneho pacienta ani výrobku.</figcaption>
</figure>
<h2>Načasovanie katétra nie je to isté ako načasovanie dialýzy</h2>
<p>Súčasné odporúčania pre začatie chronickej dialýzy vychádzajú predovšetkým z randomizovanej štúdie IDEAL (Initiating Dialysis Early and Late). Do nej zaradili 828 dospelých s progresívnou chronickou chorobou obličiek a odhadovanou GFR 10 až 15 ml/min/1,73 m² podľa Cockcrofta a Gaulta. Pacientov náhodne pridelili k plánovanému začatiu dialýzy pri GFR 10 až 14 ml/min (skoré začatie) alebo pri GFR 5 až 7 ml/min (neskoré začatie). Počas mediánu sledovania 3,59 roka zomrelo 152 zo 404 pacientov so skorým začatím (37,6 %) a 155 zo 424 pacientov s neskorým začatím (36,6 %), pomer rizík 1,04 (95 % IS 0,83 až 1,30). Výskyt nežiaducich udalostí vrátane komplikácií dialýzy sa nelíšila. Dôležitý údaj z tejto štúdie: 75,9 % pacientov v skupine s neskorým začatím začalo dialýzu pri GFR nad cieľovou hodnotou 7 ml/min pre rozvoj symptómov. [2]</p>
<p>Kanadská nefrologická spoločnosť (Canadian Society of Nephrology) na tomto základe v roku 2014 odporučila u dospelých s eGFR pod 15 ml/min/1,73 m² uprednostniť stratégiu zámerného odkladu (intent-to-defer) pred stratégiou zámerného skorého začatia. Pacient je pri nej starostlivo sledovaný nefrológom a dialýza sa začína pri vzniku klinických indikácií alebo pri poklese eGFR na 6 ml/min/1,73 m² alebo nižšie, podľa toho, čo nastane skôr (silné odporúčanie, stredná kvalita dôkazov). [3] Odporúčanie KDIGO (Kidney Disease: Improving Global Outcomes) pre chronickú chorobu obličiek z roku 2024 vychádza z rovnakých údajov. Dialýzu odporúča začínať na základe súhrnného posúdenia symptómov, klinických znakov, kvality života, preferencií pacienta, úrovne GFR a laboratórnych odchýlok. Uvádza, že indikácie sa často, no nie vždy objavia pri GFR 5 až 10 ml/min/1,73 m². [4]</p>
<p>Odporúčanie KDIGO 2024 zároveň obsahuje praktický bod, ktorý sa pri diskusii o odklade dialýzy ľahko prehliadne. Plánovanie preemptívnej transplantácie alebo prístupu na dialýzu odporúča zvážiť už pri GFR pod 15 až 20 ml/min/1,73 m² alebo pri riziku náhrady funkcie obličiek nad 40 % v priebehu dvoch rokov. [4] Štúdia IDEAL testovala načasovanie dialýzy, nie načasovanie prístupu. Pri hemodialýze je táto odlišnosť všeobecne prijatá, pretože arteriovenózna fistula potrebuje čas na vyzretie. Ak sa katéter na PD zavádza až vtedy, keď je začatie dialýzy blízko, môže pri stratégii odkladu prísť na rad v čase, keď pacient už má málo rezervy a obdobie hojenia sa skracuje.</p>
<p>Autori analyzovanej práce formulovali práve túto obavu. Predpokladali, že odporúčania čakať na symptómy urémie alebo preťaženia objemom môžu nepriamo zvyšovať počet komplikácií po zavedení katétra na PD. [1] Ide o hypotézu, ktorú štúdia testovala len nepriamo, pretože merala eGFR pri zavedení katétra, nie pri začatí dialýzy.</p>
<h2>Ako bola štúdia navrhnutá</h2>
<p>Dhoot a spolupracovníci analyzovali retrospektívnu kohortu pacientov zaznamenaných v severoamerickom registri katétrov na PD (North American PD Catheter Registry). Register v roku 2015 založila severoamerická sekcia Medzinárodnej spoločnosti pre peritoneálnu dialýzu (International Society for Peritoneal Dialysis, ISPD) s cieľom zlepšiť postupy a výsledky po zavedení katétra. [5] Expozíciou bola hodnota eGFR pri zavedení katétra rozdelená na ≤ 9 a &gt; 9 ml/min/1,73 m². V rámci skupiny s eGFR ≤ 9 autori modelovali eGFR aj ako spojitú premennú. [1]</p>
<p>Primárnym ukazovateľom boli komplikácie súvisiace s PD do 90 dní od zavedenia katétra. Sekundárnym ukazovateľom bol prechod z PD na hemodialýzu. Autori použili modely proporcionálnych rizík špecifické pre príčinu (cause-specific), ktoré zohľadňujú konkurenčné udalosti. [1] Abstrakt neuvádza obdobie zaraďovania, počet centier, techniky zavedenia katétra, rovnicu na výpočet eGFR ani úplný zoznam premenných, ktoré vstúpili do úpravy modelov. Uvádza však, že išlo o multicentrickú štúdiu. [1]</p>
<p>Na interpretáciu je užitočné poznať, ako register definuje komplikácie. Staršia práca z toho istého registra, ktorá sledovala 500 pacientov po laparoskopickom zavedení katétra v 14 centrách v Kanade a USA, definovala komplikácie súvisiace so zavedením ako obmedzenie prietoku, únik dialyzátu v mieste vyústenia alebo bolesť brucha kedykoľvek počas sledovania. Zahŕňala aj infekcie a krvácanie do 30 dní od zavedenia a bezprostredné pooperačné komplikácie. [5] Či analyzovaná štúdia použila presne rovnakú definíciu, z abstraktu nevyplýva. Typy komplikácií, ktoré uvádza, sú však zhodné. [1]</p>
<h2>Výsledky</h2>
<p>Z 1&nbsp;537 pacientov malo pri zavedení katétra eGFR ≤ 9 ml/min/1,73 m² 67 % a eGFR &gt; 9 ml/min/1,73 m² 33 %. Pacienti s nižšou eGFR boli mladší, častejšie išlo o ženy a mali menej pridružených ochorení. [1]</p>
<div class="table-responsive" role="region" aria-label="Hlavné výsledky štúdie Dhoot a kol." tabindex="0">
<table>
<thead>
<tr><th scope="col">Ukazovateľ</th><th scope="col">Výsledok</th></tr>
</thead>
<tbody>
<tr><td>Riziko komplikácií do 90 dní, eGFR ≤ 9 oproti &gt; 9 ml/min/1,73 m²</td><td>22 % oproti 18 %; p = 0,4</td></tr>
<tr><td>Nižšia eGFR o 1 ml/min v skupine s eGFR ≤ 9</td><td>upravený HR 1,10; 95 % IS 1,01 až 1,19</td></tr>
<tr><td>Začatie PD do 30 dní od zavedenia katétra</td><td>upravený HR 3,15; 95 % IS 1,48 až 6,67</td></tr>
<tr><td>Najčastejšie komplikácie</td><td>obmedzenie prietoku 7 %, únik dialyzátu 3 %, bolesť 3 %</td></tr>
<tr><td>Prechod na hemodialýzu, eGFR ≤ 9 oproti &gt; 9</td><td>upravený HR 0,93; 95 % IS 0,60 až 1,45</td></tr>
</tbody>
</table>
</div>
<p>Pri porovnaní dvoch kategórií eGFR sa riziko komplikácií štatisticky významne nelíšilo. Absolútny rozdiel bol 4 percentuálne body v neprospech skupiny s nižšou eGFR. [1] Asociácia sa objavila až pri modelovaní eGFR ako spojitej premennej v skupine s eGFR ≤ 9: každý 1 ml/min nižšej eGFR súvisel s 10 % vyšším rizikom komplikácií. Dolná hranica intervalu spoľahlivosti (1,01) je blízko jednej, takže odhad je neistý a na hranici štatistickej významnosti. [1]</p>
<p>Najsilnejšiu asociáciu v abstrakte malo začatie PD do 30 dní od zavedenia katétra (upravený HR 3,15). Interval spoľahlivosti je široký, od 1,48 do 6,67, čo zodpovedá relatívne malému počtu udalostí. Z abstraktu nie je zrejmé, či tento odhad pochádza z celej kohorty alebo len zo skupiny s eGFR ≤ 9. [1]</p>
<p>Najčastejšími komplikáciami boli obmedzenie prietoku (7 %), únik dialyzátu (3 %) a bolesť (3 %). Prechod na hemodialýzu sa medzi skupinami podľa eGFR nelíšil (upravený HR 0,93; 95 % IS 0,60 až 1,45). [1] Abstrakt neuvádza mortalitu, peritonitídu ako samostatný ukazovateľ, hospitalizácie ani počet chirurgických revízií katétra.</p>
<h2>Ako výsledky čítať</h2>
<h3>Čo ukazujú dáta</h3>
<p>V observačnej kohorte sa pri nižšej eGFR v čase zavedenia katétra vyskytovalo o niečo viac skorých komplikácií, no len v rámci skupiny s eGFR ≤ 9 a pri spojitom modelovaní. Kratší interval medzi zavedením katétra a začatím PD súvisel s výrazne vyšším rizikom. Konečný výsledok, teda prechod na hemodialýzu, sa nelíšil. [1]</p>
<h3>Interpretácia autorov</h3>
<p>Autori usudzujú, že zavádzanie katétra a začatie PD pri vyššej eGFR by mohlo znížiť klinické komplikácie v skorom období liečby. [1] Táto formulácia spája dve odlišné intervencie. Skoršie zavedenie katétra a skoršie začatie dialýzy majú odlišné dôsledky a odlišný dôkazový základ. Skoršie začatie dialýzy v štúdii IDEAL neprinieslo prínos v prežívaní ani v klinických výsledkoch. [2]</p>
<h3>Hypotézy, ktoré štúdia netestovala</h3>
<p>Mechanizmus, ktorý by vysvetľoval vzťah medzi nižšou eGFR a komplikáciami, štúdia neskúmala. Najjednoduchšie vysvetlenie je časové. Pacient, ktorému zaviedli katéter pri nižšej eGFR, má menej času do potreby dialýzy, a teda kratšie obdobie hojenia. To by bolo v súlade s asociáciou medzi začatím do 30 dní a komplikáciami. Rovnako prijateľné sú biologické vysvetlenia, napríklad horšie hojenie rany a horší nutričný stav pri pokročilej urémii, ani tie však práca nemerala. Ide o hypotézy, nie o zistenia.</p>
<p>Zaujímavé je smerovanie zmiešaných faktorov. Pacienti s eGFR ≤ 9 boli mladší a mali menej pridružených ochorení. [1] Ak by tieto charakteristiky samy osebe znižovali riziko komplikácií, neupravené porovnanie by asociáciu skôr oslabilo, nie zosilnilo. To je však úvaha, ktorú bez plného textu a údajov o úprave modelov nemožno overiť. Opačným smerom môže pôsobiť nemeraný faktor, napríklad neskoré odoslanie k nefrológovi, neplánované začatie dialýzy alebo menej skúsené pracovisko. Neplánovaný príchod pacienta môže súčasne znamenať nízku eGFR aj nutnosť začať PD skoro.</p>
<h3>Čo je neisté</h3>
<p>Prah 9 ml/min/1,73 m² je rozhodnutím autorov. Abstrakt ho nezdôvodňuje a nedokladá, že ide o klinicky významnú hranicu. Vzťah 10 % na 1 ml/min platí v rámci skupiny s eGFR ≤ 9 a nemožno ho jednoducho prenášať na vyššie hodnoty. Keďže eGFR nebola zmeraná pri začatí dialýzy, štúdia nedokáže odlíšiť vplyv stavu pacienta v čase zavedenia od vplyvu dĺžky obdobia hojenia. [1]</p>
<h2>Obdobie hojenia a urgentné začatie PD: čo vieme z iných prác</h2>
<p>Obdobím hojenia (v anglickej literatúre break-in period) sa rozumie interval medzi zavedením katétra a začatím PD. [6]</p>
<p>Jediná randomizovaná štúdia o tejto otázke, austrálska štúdia Timely PD, rozdelila 122 pacientov do troch skupín so začatím PD jeden, dva alebo štyri týždne po zavedení katétra. Únik dialyzátu v prvých štyroch týždňoch po začatí PD sa vyskytol u 28,2 % pacientov so začatím po jednom týždni, u 9,5 % po dvoch týždňoch a u 2,4 % po štyroch týždňoch. Rozdiel medzi prvou a treťou skupinou bol významný (p = 0,001). U diabetikov však bolo zlyhanie techniky najčastejšie v skupine so začatím po štyroch týždňoch (28,6 % oproti 0 % po jednom týždni a 7,1 % po dvoch týždňoch; p = 0,036). [7] Odporúčania ISPD k tomu poznamenávajú, že v jednej skupine tejto štúdie sa katéter štyri týždne po zavedení nepreplachoval a zlyhanie techniky pre poruchu prietoku dosiahlo 17 % v analýze podľa pôvodného pridelenia a 20 % v analýze podľa protokolu. [6] K štúdii bolo publikované korigendum. Jeho obsah sme neoverili. [7]</p>
<p>Retrospektívna kohorta 657 pacientov zo Šanghaja porovnávala tri dĺžky obdobia hojenia. Pacienti so začatím do 7 dní mali v porovnaní s pacientmi so začatím po viac ako 14 dňoch nižšiu eGFR (5,34 ± 1,86 oproti 6,55 ± 1,71 ml/min/1,73 m²) a nižšiu albuminémiu (33,29 oproti 36,64 g/l). Mechanické komplikácie v prvých šiestich mesiacoch mali častejšie (8,4 % oproti 1,7 %; p = 0,004). Krátke obdobie hojenia však nesúviselo so zlyhaním techniky ani s poruchou katétra vyžadujúcou chirurgický zákrok. [8] Tento súbor ilustruje, prečo je nízka eGFR a krátke obdobie hojenia ťažké od seba oddeliť: často ide o toho istého pacienta v tej istej situácii.</p>
<p>Za urgentné začatie PD sa v systematických prehľadoch Cochrane považuje začatie do dvoch týždňov od zavedenia katétra. Prvý z nich porovnal urgentné a konvenčné začatie PD v 16 štúdiách s 2&nbsp;953 účastníkmi. S nízkou istotou dôkazov urgentné začatie môže zvyšovať riziko úniku dialyzátu (1 randomizovaná štúdia, 122 účastníkov: relatívne riziko 3,90; 95 % IS 1,56 až 9,78), čo autori prehľadu prepočítali na 210 únikov navyše na 1&nbsp;000 pacientov. Vplyv na upchatie a dislokáciu katétra, poruchy prietoku, infekcie, prežívanie techniky a prežívanie pacientov bol pri veľmi nízkej istote dôkazov neistý. [9]</p>
<p>Iná otázka je, či je pri potrebe urgentnej dialýzy lepšie urgentné začatie PD, alebo hemodialýza cez centrálny venózny katéter. Druhý systematický prehľad Cochrane zahŕňal sedem observačných štúdií s 991 účastníkmi. Urgentné začatie PD môže znižovať výskyt bakteriémie súvisiacej s katétrom (2 štúdie, 301 účastníkov: relatívne riziko 0,13; 95 % IS 0,04 až 0,41; nízka istota dôkazov), čo zodpovedá 131 epizódam bakteriémie menej na 1&nbsp;000 pacientov. Ostatné ukazovatele vrátane prežívania pacientov boli pri veľmi nízkej istote dôkazov neisté. [10]</p>
<p>Údaje registra zo staršej práce dopĺňajú obraz o tom, aké časté sú komplikácie aj pri plánovanom laparoskopickom zavedení. Kumulatívne riziko komplikácií súvisiacich so zavedením, ktoré viedli k nežiaducej udalosti, bolo šesť mesiacov po zavedení 24 %. Riziko obmedzenia prietoku bolo 10,2 %, úniku dialyzátu 5,7 % a bolesti 5,3 %. Pre komplikáciu súvisiacu so zavedením sa PD nezačala alebo bola ukončená u 6,4 % pacientov. Polovica komplikácií vznikla ešte pred začatím PD. [5] Tento posledný údaj je dôležitý: časť problémov s katétrom nesúvisí s tým, kedy sa začne dialýza, ale s tým, čo sa deje počas čakania na ňu.</p>
<h2>Čo hovoria odporúčania</h2>
<p>Odporúčania ISPD pre prístup na PD u dospelých z roku 2019 odporúčajú pred plánovaným začatím PD obdobie hojenia aspoň dva týždne (stupeň 1B). Ak je potrebné urgentné začatie s obdobím hojenia kratším ako dva týždne, odporúčajú upravený preskripčný režim s malými objemami výmen v polohe na chrbte (1C). V časti o únikoch dialyzátu odporúčajú, ak je to možné, odložiť začatie dialýzy o dva týždne po zavedení katétra (1B). Pri akútnom a urgentnom začatí odporúčajú intermitentný režim s malými objemami v ľahu a so suchou peritoneálnou dutinou počas ambulantných období. [6]</p>
<p>Tie isté odporúčania opisujú zanorenie katétra podľa Moncriefa a Popovicha, teda zavedenie dlho pred očakávanou potrebou dialýzy s uložením vonkajšej časti do podkožia. Po vyvedení katétra môže pacient začať priamo plnými objemami bez obdobia hojenia, ktoré je inak potrebné pri novo zavedenom katétri. Nevýhodou sú dva zákroky a riziko zbytočného zavedenia, ak sa stav pacienta zhorší alebo ak podstúpi preemptívnu transplantáciu. Odporúčania tiež upozorňujú, že 10 až 15 % zanorených katétrov je pri prvom vyvedení upchatých fibrínovými zrazeninami alebo adhéziami. [6] Analyzovaná štúdia zanorené katétre neposudzovala. [1]</p>
<p>Odporúčania ISPD pre peritonitídu z roku 2022 pri zavedení katétra odporúčajú systémovú antibiotickú profylaxiu podanú bezprostredne pred zákrokom (1A). Peritonitídu súvisiacu so zavedením katétra definujú ako epizódu do 30 dní od zavedenia a jej výskyt by mal byť nižší ako 5 % zavedení. Zavádzajú aj pojem peritonitída pred začatím PD, ktorá sa vyskytuje po zavedení katétra a pred začatím liečby. [11] Pre pracoviská, ktoré by sa rozhodli zavádzať katétre skôr, je to praktický ukazovateľ: dlhšie čakanie na začatie PD znamená dlhší čas, počas ktorého treba sledovať aj komplikácie pred začatím liečby.</p>
<p>Z odporúčaní KDIGO 2024 je pre túto tému podstatné spojenie dvoch praktických bodov: začatie dialýzy podľa súhrnného klinického posúdenia a plánovanie prístupu pri GFR pod 15 až 20 ml/min/1,73 m² alebo pri riziku náhrady funkcie obličiek nad 40 % v priebehu dvoch rokov. [4] Analyzovaná štúdia s týmto prístupom nie je v rozpore. Skôr podporuje myšlienku, že plánovanie prístupu na PD by sa nemalo odkladať spolu s dialýzou.</p>
<h2>Reziduálna funkcia obličiek a otázka skoršieho zavedenia</h2>
<p>Pri PD má reziduálna funkcia obličiek osobitné postavenie. Reanalýza štúdie CANUSA u 601 pacientov ukázala, že každých 5 l/týždeň/1,73 m² GFR navyše súviselo s 12 % nižším relatívnym rizikom úmrtia (relatívne riziko 0,88; 95 % IS 0,83 až 0,94), kým peritoneálny klírens kreatinínu s prežívaním nesúvisel (relatívne riziko 1,00; 95 % IS 0,90 až 1,10). Každých 250 ml diurézy navyše súviselo s 36 % nižším relatívnym rizikom úmrtia (relatívne riziko 0,64; 95 % IS 0,51 až 0,80). Po zaradení diurézy do modelu sa asociácia s GFR stratila. [12] Ide o observačné údaje a ich vzťah k načasovaniu katétra je nepriamy.</p>
<p>Pre túto tému z nich vyplýva skôr otázka než odpoveď. Pacient so zavedeným a zahojeným katétrom môže začať PD pri klinickej indikácii bez kompromisov v objemoch výmen a bez dočasného hemodialyzačného katétra. Či takýto plánovaný začiatok lepšie zachová reziduálnu funkciu obličiek, analyzovaná štúdia nehodnotila. [1] Skoršie zavedenie katétra preto treba chápať ako spôsob, ako získať čas na hojenie, nie ako argument pre skoršie začatie dialýzy.</p>
<h2>Osobitné skupiny</h2>
<p>Abstrakt neuvádza výsledky podľa veku, krehkosti, diabetu ani spôsobu zavedenia katétra. [1] Z ďalších prác možno vyvodiť len opatrné závery.</p>
<ul>
<li><strong>Diabetici.</strong> V štúdii Timely PD mali diabetici najviac zlyhaní techniky pri začatí po štyroch týždňoch, nie po jednom. [7] Dlhšie čakanie teda nemusí byť automaticky bezpečnejšie, najmä ak sa katéter počas neho nepreplachuje. [6]</li>
<li><strong>Starší a krehkí pacienti.</strong> Pri nízkej svalovej hmote môže byť eGFR vypočítaná z kreatinínu zavádzajúca a rozhodnutie o začatí dialýzy má vychádzať zo súhrnného posúdenia vrátane kvality života a preferencií pacienta. [4] Analyzovaná štúdia pre túto skupinu osobitné údaje neposkytuje.</li>
<li><strong>Kandidáti preemptívnej transplantácie.</strong> Pri skoršom zavedení, najmä pri zanorení katétra, treba počítať s rizikom, že katéter sa nikdy nepoužije. [6]</li>
<li><strong>Pacienti s potrebou urgentnej dialýzy.</strong> Urgentné začatie PD s malými objemami v ľahu je podľa odporúčaní ISPD prijateľnou možnosťou. [6] V porovnaní s hemodialýzou cez centrálny venózny katéter môže znižovať výskyt bakteriémie, istota dôkazov je však nízka. [10] Vyššie riziko mechanických komplikácií pri skorom začatí, ktoré naznačuje analyzovaná štúdia, je potrebné s pacientom otvorene prebrať. [1]</li>
</ul>
<h2>Praktické dôsledky pre slovenské strediská</h2>
<p>Peritoneálna dialýza tvorila na Slovensku k 31. decembru 2025 približne 3 % dialyzovaných pacientov (103 z 3&nbsp;433), podľa údajov Národného centra zdravotníckych informácií (NCZI), ktoré sme rozoberali v <a href="article.php?slug=dialyzacna-liecba-slovensko-nczi-2025">samostatnom článku</a>. Pri takom malom podiele má každá skorá komplikácia, ktorá vedie k prechodu na hemodialýzu, pre program PD neúmerne veľkú váhu. Nasledujúce body sú organizačné úvahy autora článku odvodené zo štúdie a z odporúčaní, nie závery samotnej štúdie.</p>
<ul>
<li>Rozhodnutie o PD a odoslanie na zavedenie katétra oddeliť od rozhodnutia o začatí dialýzy. Plánovanie prístupu pri GFR pod 15 až 20 ml/min/1,73 m² alebo pri vysokom riziku progresie zodpovedá odporúčaniu KDIGO 2024. [4]</li>
<li>Pri plánovanom začatí počítať s obdobím hojenia aspoň dva týždne. [6] Pri sledovaní pacientov s eGFR blízko 10 ml/min/1,73 m² brať do úvahy, že čakacia doba na zákrok môže tento interval skrátiť.</li>
<li>Ak je obdobie hojenia kratšie, použiť režim s malými objemami v ľahu a so suchým bruchom počas dňa a s pacientom prebrať vyššie riziko úniku a porúch prietoku. [6, 9]</li>
<li>Pri dlhšom čakaní na začatie PD zabezpečiť plán preplachovania katétra a sledovanie peritonitídy pred začatím liečby. [6, 11]</li>
<li>Zanorenie katétra je možnosťou pre pacientov so stabilne progredujúcou chorobou, ktorí si PD zvolili. Treba však počítať s dvomi zákrokmi a s rizikom, že katéter sa nepoužije alebo bude pri vyvedení nefunkčný. [6]</li>
<li>Viesť si vlastnú evidenciu: eGFR a dátum pri zavedení, dátum začatia PD, typ a termín komplikácií, peritonitídu do 30 dní od zavedenia. Ukazovateľ peritonitídy súvisiacej so zavedením pod 5 % ponúkajú odporúčania ISPD ako referenčnú hodnotu. [11]</li>
</ul>
<h2>Limity</h2>
<ul>
<li>Spracovanie vychádza z abstraktu. Plný text vrátane tabuliek, definícií komplikácií a premenných použitých na úpravu modelov nebol dostupný.</li>
<li>Retrospektívny observačný dizajn: zistenia sú asociácie a môžu byť ovplyvnené nemeranými faktormi, napríklad neplánovaným začatím dialýzy, neskorým odoslaním alebo skúsenosťou pracoviska. [1]</li>
<li>Hodnota eGFR nebola štandardizovaná a nebola zmeraná pri začatí dialýzy. Štúdia neposudzovala predialyzačnú starostlivosť ani zanorené katétre. [1]</li>
<li>Porovnanie dvoch kategórií eGFR neukázalo významný rozdiel. Asociácia sa objavila až v analýze spojitej eGFR v rámci jednej podskupiny, s dolnou hranicou intervalu spoľahlivosti blízko jednej. [1]</li>
<li>Asociácia začatia PD do 30 dní s komplikáciami má široký interval spoľahlivosti. Z abstraktu nie je jasné, na ktorej časti kohorty bola odhadnutá. [1]</li>
<li>Prah 9 ml/min/1,73 m² nie je v abstrakte zdôvodnený. Abstrakt neuvádza výsledky podľa spôsobu zavedenia katétra, veku ani diabetu.</li>
<li>Kohorta pochádza zo severoamerických centier zapojených do registra. Prenos na slovenské pomery s inou organizáciou zavádzania katétrov a s malým programom PD je neistý.</li>
<li>Prechod na hemodialýzu sa nelíšil, takže klinický význam rozdielu v skorých komplikáciách pre dlhodobé výsledky zostáva otvorený. [1]</li>
</ul>
<h2>Záver</h2>
<p>Analýza severoamerického registra naznačuje, že pri veľmi nízkej eGFR v čase zavedenia katétra na PD a pri začatí PD do 30 dní od zavedenia pribúda skorých komplikácií, najčastejšie obmedzenia prietoku a úniku dialyzátu. Porovnanie dvoch kategórií eGFR však významný rozdiel neukázalo a prechod na hemodialýzu sa nelíšil. Štúdia nespochybňuje odklad začatia dialýzy podľa klinických indikácií, ktorý vychádza zo štúdie IDEAL. [1, 2] Upozorňuje skôr na to, že odklad dialýzy by nemal znamenať aj odklad zavedenia katétra. Pre prax z nej vyplýva najmä potreba plánovať prístup na PD včas, ponechať katétru čas na zahojenie a pri skorom začatí prispôsobiť režim výmen.</p>
<hr>
<p><em>Článok je určený zdravotníckym pracovníkom. Nenahrádza individuálne posúdenie pacienta.</em></p>
<h2>Zdroje</h2>
<ol>
<li><small><em>Arti Dhoot, Robert R. Quinn, Alix Clarke, Sean Armstrong, Rachel Burdick, Arsh K. Jain, Sarbjit Vanita Jassal, Peter T. Kennealey, Scott Liebman, Brendan B. McCormick, Bogdan Momciu, Robert P. Pauly, Jeffrey Perl, Troy J. Plumb, James Pirkle, Rebecca Seshasai, Ankur Shah, Shuchita Sharma, Jenny I. Shen, Karthik Tennankore, Karen C.Y. To, Matthew J. Oliver. Association of Estimated GFR at the Time of Peritoneal Dialysis Catheter Insertion With Dialysis-Related Complications. Am J Kidney Dis. 2027, 89(1), 97-107. <a href="https://doi.org/10.1053/j.ajkd.2026.06.031" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2026.06.031</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42933785/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ajkd.org/article/S0272-6386(26)01185-6/fulltext" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Bruce A. Cooper, Pauline Branley, Liliana Bulfone, John F. Collins, Jonathan C. Craig, Margaret B. Fraenkel, Anthony Harris, David W. Johnson, Joan Kesselhut, Jing Jing Li, Grant Luxton, Andrew Pilmore, David J. Tiller, David C. Harris, Carol A. Pollock; IDEAL Study. A randomized, controlled trial of early versus late initiation of dialysis. N Engl J Med. 2010, 363(7), 609-619. <a href="https://doi.org/10.1056/NEJMoa1000552" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa1000552</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/20581422/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nejm.org/doi/full/10.1056/NEJMoa1000552" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Gihad E. Nesrallah, Reem A. Mustafa, William F. Clark, Adam Bass, Lianne Barnieh, Brenda R. Hemmelgarn, Scott Klarenbach, Robert R. Quinn, Swapnil Hiremath, Pietro Ravani, Manish M. Sood, Louise M. Moist; Canadian Society of Nephrology. Canadian Society of Nephrology 2014 clinical practice guideline for timing the initiation of chronic dialysis. CMAJ. 2014, 186(2), 112-117. <a href="https://doi.org/10.1503/cmaj.130363" target="_blank" rel="noopener noreferrer">DOI 10.1503/cmaj.130363</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/24492525/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.cmaj.ca/content/186/2/112" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group. KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney Int. 2024, 105(4S), S117-S314. <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.kidney-international.org/article/S0085-2538(23)00766-4/fulltext" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Matthew J. Oliver, Jeff Perl, Rory McQuillan, Peter G. Blake, Arsh K. Jain, Brendan McCormick, Robert Yang, James L. Pirkle, Rachel B. Fissell, Thomas A. Golper, Jenny I. Shen, Susie L. Hu, Bethany Pellegrino, Scott E. Liebman, Vinay N. Krishna, Pietro Ravani, Alix Clarke, Robert R. Quinn. Quantifying the risk of insertion-related peritoneal dialysis catheter complications following laparoscopic placement: Results from the North American PD Catheter Registry. Perit Dial Int. 2020, 40(2), 185-192. <a href="https://doi.org/10.1177/0896860819893813" target="_blank" rel="noopener noreferrer">DOI 10.1177/0896860819893813</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32063191/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.sagepub.com/doi/10.1177/0896860819893813" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>John H. Crabtree, Badri M. Shrestha, Kai-Ming Chow, Ana E. Figueiredo, Johan V. Povlsen, Martin Wilkie, Ahmed Abdel-Aal, Brett Cullis, Bak-Leong Goh, Victoria R. Briggs, Edwina A. Brown, Frank J.M.F. Dor. Creating and Maintaining Optimal Peritoneal Dialysis Access in the Adult Patient: 2019 Update. Perit Dial Int. 2019, 39(5), 414-436. <a href="https://doi.org/10.3747/pdi.2018.00232" target="_blank" rel="noopener noreferrer">DOI 10.3747/pdi.2018.00232</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31028108/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.sagepub.com/doi/10.3747/pdi.2018.00232" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Dwarakanathan Ranganathan, George T. John, Edward Yeoh, Nicola Williams, Barry O'Loughlin, Thin Han, Lakshmanan Jeyaseelan, Kavitha Ramanathan, Helen Healy. A Randomized Controlled Trial to Determine the Appropriate Time to Initiate Peritoneal Dialysis after Insertion of Catheter (Timely PD Study). Perit Dial Int. 2017, 37(4), 420-428. Korigendum: Perit Dial Int. 2021, 41(1), 132. <a href="https://doi.org/10.3747/pdi.2016.00066" target="_blank" rel="noopener noreferrer">DOI 10.3747/pdi.2016.00066</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/28408711/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.sagepub.com/doi/10.3747/pdi.2016.00066" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Yaorong Liu, Lin Zhang, Aiwu Lin, Zhaohui Ni, Jiaqi Qian, Wei Fang. Impact of break-in period on the short-term outcomes of patients started on peritoneal dialysis. Perit Dial Int. 2014, 34(1), 49-56. <a href="https://doi.org/10.3747/pdi.2012.00293" target="_blank" rel="noopener noreferrer">DOI 10.3747/pdi.2012.00293</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/24525597/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.sagepub.com/doi/10.3747/pdi.2012.00293" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Htay Htay, David W. Johnson, Jonathan C. Craig, Armando Teixeira-Pinto, Carmel M. Hawley, Yeoungjee Cho. Urgent-start peritoneal dialysis versus conventional-start peritoneal dialysis for people with chronic kidney disease. Cochrane Database Syst Rev. 2020, 12(12), CD012913. <a href="https://doi.org/10.1002/14651858.CD012913.pub2" target="_blank" rel="noopener noreferrer">DOI 10.1002/14651858.CD012913.pub2</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33320346/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.cochranelibrary.com/cdsr/doi/10.1002/14651858.CD012913.pub2/full" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Htay Htay, David W. Johnson, Jonathan C. Craig, Armando Teixeira-Pinto, Carmel M. Hawley, Yeoungjee Cho. Urgent-start peritoneal dialysis versus haemodialysis for people with chronic kidney disease. Cochrane Database Syst Rev. 2021, 1(1), CD012899. <a href="https://doi.org/10.1002/14651858.CD012899.pub2" target="_blank" rel="noopener noreferrer">DOI 10.1002/14651858.CD012899.pub2</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33501650/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.cochranelibrary.com/cdsr/doi/10.1002/14651858.CD012899.pub2/full" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Philip Kam-Tao Li, Kai Ming Chow, Yeoungjee Cho, Stanley Fan, Ana E. Figueiredo, Tess Harris, Talerngsak Kanjanabuch, Yong-Lim Kim, Magdalena Madero, Jolanta Malyszko, Rajnish Mehrotra, Ikechi G. Okpechi, Jeff Perl, Beth Piraino, Naomi Runnegar, Isaac Teitelbaum, Jennifer Ka-Wah Wong, Xueqing Yu, David W. Johnson. ISPD peritonitis guideline recommendations: 2022 update on prevention and treatment. Perit Dial Int. 2022, 42(2), 110-153. <a href="https://doi.org/10.1177/08968608221080586" target="_blank" rel="noopener noreferrer">DOI 10.1177/08968608221080586</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35264029/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.sagepub.com/doi/10.1177/08968608221080586" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Joanne M. Bargman, Kevin E. Thorpe, David N. Churchill. Relative contribution of residual renal function and peritoneal clearance to adequacy of dialysis: a reanalysis of the CANUSA study. J Am Soc Nephrol. 2001, 12(10), 2158-2162. <a href="https://doi.org/10.1681/ASN.V12102158" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.V12102158</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/11562415/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ovid.com/00001751-200110000-00018" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
<p><small><em>Poznámka k dôkazom: Primárna štúdia [1] bola overená v zázname PubMed (abstrakt, bez záznamu o retrakcii alebo erráte) a v Crossrefe (všetci autori, zväzok, strany). Plný text nebol dostupný, preto sa všetky údaje o štúdii obmedzujú na abstrakt. Údaje zo štúdií [2, 5, 7 až 10, 12] pochádzajú z abstraktov v PubMed. Odporúčania [4, 6, 11] boli overené v plnom texte, odporúčanie [3] vo výňatkoch textu publikovaného vydavateľom. K práci [7] existuje korigendum a k odporúčaniam [11] dve korigendá; ich obsah sme neoverili. Prepočty na 1&nbsp;000 pacientov v prácach [9, 10] uvádzajú autori prehľadov, nie sú to vlastné výpočty.</em></small></p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=zanoreny-kateter-a-zaciatok-peritonealnej-dialyzy">Od zanorenia katétra po prvú peritoneálnu dialýzu</a></li>
<li><a href="article.php?slug=miesto-zavedenia-katetra-akutna-peritonealna-dialyza">Miesto zavedenia katétra a únik dialyzátu pri akútnej peritoneálnej dialýze</a></li>
<li><a href="article.php?slug=peritonealna-dialyza-po-hemodialyze-usrds-vysledky">Peritoneálna dialýza od začiatku alebo po úvodnej hemodialýze: trendy a výsledky v USA</a></li>
<li><a href="article.php?slug=klucove-intervencie-peritonealna-dialyza-prevencia-infekcii">Kľúčové intervencie v peritoneálnej dialýze: prevencia infekcií ako spoločná zodpovednosť tímu</a></li>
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
    'log_prefix' => 'add_egfr-zavedenie-katetra-peritonealna-dialyza-skore-komplikacie_article',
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
