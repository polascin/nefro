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
    'title' => 'Štúdia ROBIN: citrát alebo predilučná hemodiafiltrácia bez heparínu pri vysokom riziku krvácania',
    'slug' => 'robin-citrat-predilucna-hemodiafiltracia-krvacanie',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'V randomizovanej štúdii ROBIN so 60 pacientmi s vysokým rizikom krvácania sa citrátová antikoagulácia a predilučná hemodiafiltrácia bez systémovej antikoagulácie štatisticky nelíšili v dokončení štvorhodinovej dialýzy (96 % oproti 83 %). Predilučný postup bol lacnejší, dialyzátor sa však pri ňom viac zrážal.',
    'content' => <<<'HTML'
<p>Pacient s vysokým rizikom krvácania, ktorý potrebuje intermitentnú hemodialýzu, stavia nefrológa pred praktický problém: systémový heparín zvyšuje riziko krvácania, výkon bez antikoagulácie zase riziko zrážania mimotelového okruhu a predčasného ukončenia dialýzy. Randomizovaná štúdia ROBIN z Nîmes porovnala dve stratégie bez systémovej antikoagulácie: hemodialýzu s regionálnou citrátovou antikoaguláciou a predilučnú online hemodiafiltráciu s heparínom použitým len pri príprave okruhu. Štvorhodinový výkon sa podarilo dokončiť v 96 % a v 83 % prípadov. Rozdiel nebol štatisticky významný (p = 0,11), predilučný postup bol lacnejší a jednoduchší, no dialyzátor sa pri ňom viditeľne viac zrážal. Výsledok má zmysel čítať spolu s ďalšími štúdiami dialýzy bez heparínu, ktoré sú rovnako malé, ale spolu dávajú zreteľnejší obraz.</p>
<figure><img src="img/robin-citrat-predilucna-hemodiafiltracia-krvacanie.png" width="1920" height="1200" alt="Dialyzátor s arteriálnou a venóznou krvnou linkou."></figure>

<h2>Klinická otázka</h2>
<p>Pri vysokom riziku krvácania sa v praxi používa niekoľko postupov: dialýza bez heparínu s pravidelnými preplachmi fyziologickým roztokom, membrány s naviazaným heparínom, dialyzačný roztok obohatený o citrát, predilúcia, ktorá znižuje hemokoncentráciu v dialyzátore, a regionálna citrátová antikoagulácia, pri ktorej citrát viaže ionizovaný vápnik len v mimotelovom okruhu. Postupy sa líšia spoľahlivosťou, nárokmi na monitorovanie, prácou sestier aj cenou. Priamych randomizovaných porovnaní je málo a väčšinou ide o malé súbory z jedného centra. ROBIN do tejto skupiny patrí.</p>
<p>Predilúcia vychádza z jednoduchej úvahy: substitučný roztok pridaný pred dialyzátor riedi krv, znižuje hematokrit a koncentráciu bielkovín vo vláknach a tým aj sklon k zrážaniu. Zároveň však znižuje koncentráciu odstraňovaných látok v krvi vstupujúcej do dialyzátora, takže na rovnaký účinok treba vyšší objem substitúcie. Či tento princíp v praxi naozaj bráni zrážaniu lepšie ako obyčajná hemodialýza bez heparínu, štúdie neposudzujú jednotne, ako ukazuje ďalší text.</p>

<h2>Dizajn štúdie</h2>
<p>Išlo o randomizovanú kontrolovanú štúdiu jedného centra (registrácia NCT03562754), ktorá v rokoch 2019 a 2020 zaradila 60 pacientov s vysokým rizikom krvácania [1]. Riziko krvácania určoval nefrológ, abstrakt neuvádza objektívne kritériá. Väčšina pacientov (82 %) bola v chronickom programe intermitentnej hemodialýzy a 41 % malo arteriovenóznu fistulu.</p>
<ul>
  <li><strong>Citrátová skupina:</strong> intermitentná hemodialýza s regionálnou citrátovou antikoaguláciou na zariadení Prometheus, ktoré sa inak používa na mimotelovú podporu pečene.</li>
  <li><strong>Predilučná skupina:</strong> online hemodiafiltrácia na monitore 5008H s heparínom len v plniacom roztoku okruhu a s predilúciou, ktorej rýchlosť abstrakt uvádza ako 25 ml/min.</li>
</ul>
<p>Plánovaný výkon trval 4 hodiny. Primárnym ukazovateľom bola úspešná dialýza, definovaná ako výkon bez predčasného prerušenia. Sekundárne autori hodnotili adekvátnosť dialýzy (Kt/V), vizuálny stav membrány dialyzátora, náklady a organizačnú záťaž z pohľadu sestier.</p>

<h2>Výsledky</h2>
<p>Z citrátovej skupiny vyradili troch pacientov pre včasné zlyhanie cievneho prístupu alebo pre pretrvávajúcu perorálnu antikoaguláciu. Abstrakt neuvádza, či hlavná analýza zahŕňala všetkých randomizovaných pacientov.</p>
<div class="table-responsive" role="region" aria-label="Hlavné výsledky štúdie ROBIN" tabindex="0">
<table>
  <thead>
    <tr><th scope="col">Ukazovateľ</th><th scope="col">Citrát</th><th scope="col">Predilučná HDF</th><th scope="col">p</th></tr>
  </thead>
  <tbody>
    <tr><th scope="row">Dokončený štvorhodinový výkon</th><td>96 %</td><td>83 %</td><td>0,11</td></tr>
    <tr><th scope="row">Kt/V</th><td>1,69</td><td>1,61</td><td>0,27</td></tr>
    <tr><th scope="row">Priemerný prietok krvi</th><td>263 ml/min</td><td>294 ml/min</td><td>&lt; 0,001</td></tr>
    <tr><th scope="row">Vizuálne skóre zrážania v dialyzátore</th><td colspan="2">horšie pri predilučnej HDF</td><td>&lt; 0,01</td></tr>
  </tbody>
</table>
</div>
<p><small>Údaje z abstraktu pôvodnej práce [1].</small></p>
<p>Klinická tolerancia sa medzi skupinami nelíšila. Pri predilučnej hemodiafiltrácii abstrakt uvádza, že „2 z 5“ výkonov zlyhali po tretej hodine. Bez plného textu nie je jasné, k akému menovateľu sa údaj vzťahuje. Nemocničné náklady boli vyššie pri citráte, najmä pre väčšiu pracovnú záťaž sestier. Autori uzatvárajú, že citrátový postup je účinný a dobre tolerovaný, predilučná hemodiafiltrácia je však lacnejšia a jednoduchšia a pri výkone skrátenom na 3 hodiny podľa nich nesie len malé riziko zrážania.</p>

<h2>Ako čítať nevýznamný rozdiel</h2>
<p>Absolútny rozdiel v dokončení výkonu bol 13 percentuálnych bodov v prospech citrátu. Pri 60 pacientoch to na štatistickú významnosť nestačilo, štúdia však nebola navrhnutá na preukázanie rovnocennosti. Výsledok preto neznamená, že obe metódy sú rovnako spoľahlivé. Znamená len, že malý súbor rozdiel nepotvrdil ani nevylúčil. Smer výsledku podporuje aj horšie skóre zrážania pri predilučnom postupe, ktoré bolo štatisticky významné.</p>
<p>Podobné Kt/V napriek nižšiemu prietoku krvi pri citráte treba vykladať opatrne. Porovnávali sa dve odlišné techniky na odlišných prístrojoch a Kt/V pri hemodiafiltrácii nezachytáva celý prínos konvekcie. Nižší prietok krvi pri citráte môže súvisieť s protokolom dávkovania citrátu, abstrakt to však nerozoberá. Stojí za pozornosť, že citrátová skupina mala menej zrážania napriek nižšiemu prietoku krvi, hoci v observačnej štúdii z Montpellier bol prietok krvi pod 250 ml/min jedným z dvoch faktorov spojených so zrážaním okruhu [7]. To podporuje predstavu, že rozdiel v ROBIN vytvoril samotný citrát, nie podmienky výkonu. Ide o redakčnú interpretáciu.</p>

<h2>Porovnanie s ďalšími dôkazmi</h2>
<p>Dôkazy o dialýze bez systémovej antikoagulácie pochádzajú z malých štúdií s rozdielnou populáciou, definíciou úspechu aj kontrolnou skupinou. Prehľad hlavných prác:</p>
<div class="table-responsive" role="region" aria-label="Štúdie dialýzy bez systémovej antikoagulácie" tabindex="0">
<table>
  <thead>
    <tr><th scope="col">Štúdia</th><th scope="col">Dizajn a súbor</th><th scope="col">Porovnávané postupy</th><th scope="col">Hlavný výsledok</th></tr>
  </thead>
  <tbody>
    <tr><th scope="row">ROBIN [1]</th><td>randomizovaná, 60 pacientov</td><td>regionálny citrát a predilučná HDF</td><td>dokončený výkon 96 % a 83 %</td></tr>
    <tr><th scope="row">Evenepoel [2]</th><td>randomizovaná, 33 pacientov</td><td>membrána AN69ST s heparínom a regionálny citrát s dvoma roztokmi</td><td>predčasné ukončenie 39 %, 13 % a 0 %</td></tr>
    <tr><th scope="row">HepZero [5]</th><td>randomizovaná, multicentrická, 251 pacientov</td><td>membrána s naviazaným heparínom a štandard pracoviska (preplachy alebo predilúcia)</td><td>úspešný prvý výkon 68,5 % a 50,4 %</td></tr>
    <tr><th scope="row">Krummel [6]</th><td>randomizovaná, 155 pacientov, 200 výkonov</td><td>hemodialýza a predilučná HDF na rovnakej membráne</td><td>prerušenie pre zrážanie 12 % a 23 %</td></tr>
    <tr><th scope="row">Brunot [7]</th><td>observačná, 179 pacientov, 77 a 77 párovaných výkonov</td><td>predilučná HDF a hemodialýza s membránou AN69ST</td><td>bez rozdielu v dĺžke výkonu a zrážaní</td></tr>
    <tr><th scope="row">SAFE [8]</th><td>krížová, 20 pacientov, 240 výkonov</td><td>triacetátová membrána s citrátovým roztokom a s predilučnou HDF</td><td>úspech 90,8 % a 83,3 %</td></tr>
    <tr><th scope="row">Gois [9]</th><td>randomizovaná, 40 pacientov, 5 skupín</td><td>preplachy, membrána s heparínom, ich kombinácia a kombinácie s predilučnou HDF</td><td>úspech 100 % pri membráne s preplachmi, 91 % pri predilučnej HDF s membránou, 64 % pri preplachoch</td></tr>
    <tr><th scope="row">EvoCit [3]</th><td>krížová, 26 pacientov</td><td>membrána s heparínom a citrátový roztok oproti systémovému heparínu</td><td>predčasne ukončených 4,2 % a 0 %</td></tr>
  </tbody>
</table>
</div>
<p><small>Údaje z abstraktov citovaných prác. Pri štúdiách s viacerými skupinami je poradie hodnôt rovnaké ako poradie postupov.</small></p>

<h3>Citrát</h3>
<p>Regionálna citrátová antikoagulácia vychádza naprieč štúdiami ako najspoľahlivejší postup. V belgickej randomizovanej štúdii s 33 pacientmi si zrážanie vyžiadalo predčasné ukončenie dialýzy v 39 % výkonov s heparínom potiahnutou membránou AN69ST, v 13 % pri citráte s dialyzačným roztokom obsahujúcim vápnik a v žiadnom výkone pri citráte s bezvápnikovým roztokom [2]. Výsledok ROBIN s 96 % dokončených výkonov do tohto obrazu zapadá.</p>
<p>Iná je situácia pri dialyzačnom roztoku obohatenom o citrát, ktorý nie je regionálnou antikoaguláciou, len znižuje aktiváciu zrážania na membráne. V kombinácii s heparínom naviazaným na membránu bola dialýza bez systémovej antikoagulácie v Kt/V neinferiórna oproti systémovému heparínu, predčasne sa však muselo ukončiť 4,2 % výkonov a membrána sa viac zrážala [3]. V štúdii SAFE s triacetátovou membránou dosiahol citrátový roztok o niečo vyššiu úspešnosť ako predilučná hemodiafiltrácia a čas do zrazenia bol pri ňom hranične lepší [8]. V českej práci z Plzne, kde sa citrátový roztok použil pri predilučnej hemodiafiltrácii bez heparínu u 10 pacientov, sa všetky výkony dokončili, skóre zrážania však bolo vyššie (3,4 oproti 1,8) a Kt/V nižšie (1,48 oproti 1,58) ako pri hemodiafiltrácii s heparínom. Autori postup považujú za vhodný na jednotlivý výkon, nie na pravidelné použitie [10].</p>

<h3>Predilučná hemodiafiltrácia</h3>
<p>Úspešnosť predilučnej hemodiafiltrácie bez antikoagulácie sa v štúdiách pohybuje pomerne konzistentne okolo štyroch pätín výkonov: 83 % v ROBIN, 83,3 % v SAFE a pri 23 % prerušených výkonov v štúdii Krummela a spolupracovníkov [1, 6, 8]. Otázne je, či predilúcia oproti obyčajnej hemodialýze bez heparínu vôbec pomáha. V randomizovanej štúdii zo Štrasburgu u pacientov na jednotke intenzívnej starostlivosti nefrologického oddelenia s chronickou chorobou obličiek v štádiu 5 alebo s akútnym poškodením obličiek viedla predilučná hemodiafiltrácia k častejšiemu prerušeniu výkonu pre zrážanie ako hemodialýza na rovnakej membráne (23 % oproti 12 %; p = 0,04) a k horšiemu prežívaniu okruhu, bez zlepšenia dĺžky výkonu či účinnosti [6]. Observačná práca z Montpellier pri porovnaní s hemodialýzou s membránou AN69ST rozdiel nenašla [7]. ROBIN skupinu s obyčajnou hemodialýzou nemal, preto na túto otázku neodpovedá.</p>

<h3>Membrány s naviazaným heparínom a kombinácie</h3>
<p>Najväčšou randomizovanou štúdiou v tejto oblasti je multicentrická štúdia HepZero s 251 pacientmi [5]. Prvý výkon bez heparínu bol úspešný v 68,5 % s membránou s naviazaným heparínom a v 50,4 % pri štandardnom postupe pracoviska, teda pri pravidelných preplachoch alebo predilúcii. Absolútny rozdiel 18,2 percentuálneho bodu potvrdil neinferioritu, superioritu na vopred stanovenej hranici však nedosiahol. Dôležité je, že definícia úspechu bola prísnejšia ako v ROBIN, zahŕňala aj potrebu ďalších preplachov alebo výmeny dialyzátora. Polovičná neúspešnosť štandardného postupu ukazuje, ako málo spoľahlivé môžu byť samotné preplachy.</p>
<p>Austrálska randomizovaná štúdia s 40 pacientmi naznačila, že kombinácia postupov môže fungovať lepšie ako každý postup samostatne [9]. Najvyššiu úspešnosť mala membrána s heparínom kombinovaná s preplachmi (100 %) a predilučná hemodiafiltrácia s touto membránou (91 %), kým samotné preplachy mali 64 % a samotná membrána s heparínom až 38 % predčasne ukončených výkonov. Pri piatich skupinách so 40 pacientmi ide o pilotné údaje.</p>
<p>Pri stabilných pacientoch so zníženou dávkou dalteparínu pravidelné preplachy fyziologickým roztokom zrážanie nezmiernili a všetky štyri úplne zrazené systémy sa vyskytli v dňoch s preplachmi [4]. Autori sami upozorňujú, že výsledok nemusí platiť pre pacientov bez antikoagulácie.</p>

<h2>Spoločné poučenie</h2>
<p>Stratégie bez systémovej antikoagulácie zvyčajne zachovajú dávku dialýzy, ale za cenu častejšieho zrážania a skrátených výkonov. Regionálny citrát toto riziko znižuje najviac, no vyžaduje protokol, monitorovanie a skúsený personál. Predilučná hemodiafiltrácia dosahuje opakovane približne štyri pätiny dokončených výkonov, jej prevaha nad obyčajnou hemodialýzou bez heparínu však nie je doložená. Samotné preplachy sú najmenej spoľahlivé. Žiadna z týchto štúdií nebola dosť veľká na hodnotenie krvácania, ktoré je hlavným dôvodom celého úsilia.</p>

<h2>Čo z toho vyplýva pre prax</h2>
<p>ROBIN nedáva dôvod meniť zavedený postup pracoviska, ktoré má s regionálnou citrátovou antikoaguláciou dobré skúsenosti. Pracovisku bez citrátového programu ukazuje, že predilučná online hemodiafiltrácia bez systémovej antikoagulácie je realizovateľná a lacnejšia alternatíva, s vedomím vyššieho rizika zrážania pri dlhšom výkone. Nasledujúce body sú redakčnou interpretáciou, nie odporúčaním štúdií ani odbornej spoločnosti.</p>
<ul>
  <li>Ak je predčasné ukončenie výkonu pre pacienta neprijateľné, napríklad pri ťažkej hyperkaliémii alebo hyperhydratácii, najviac dôkazov podporuje regionálny citrát.</li>
  <li>Ak citrátový program nie je k dispozícii, prichádza do úvahy membrána s naviazaným heparínom, predilučná hemodiafiltrácia alebo ich kombinácia. Obyčajná hemodialýza bez heparínu nebola v štrasburskej randomizovanej štúdii horšia ako predilučná hemodiafiltrácia, skôr naopak [6], a observačná práca z Montpellier medzi nimi rozdiel nenašla [7].</li>
  <li>Pri každom postupe bez antikoagulácie je vhodné udržať dostatočný prietok krvi. Podporuje to observačná práca z Montpellier, v ktorej bol prietok pod 250 ml/min spojený so zrážaním okruhu [7].</li>
  <li>Citrát si vyžaduje sledovanie ionizovaného vápnika a pozornosť pri poruche funkcie pečene, pri ktorej môže citrát kumulovať.</li>
  <li>Návrh autorov ROBIN skrátiť predilučný výkon na 3 hodiny štúdia priamo netestovala. Skrátenie zníži riziko zrážania, ale aj dávku dialýzy, čo pri opakovanom použití treba vyvážiť.</li>
  <li>Výber postupu závisí aj od dostupného prístroja, skúseností sestier s citrátom a od toho, či ide o jednorazovú situáciu, alebo o dlhodobý program.</li>
</ul>

<h2>Limity</h2>
<ul>
  <li>Malý súbor z jedného centra a štúdia bez sily na preukázanie rovnocennosti.</li>
  <li>Riziko krvácania definoval lekár bez objektívnych kritérií, čo sťažuje prenos výsledkov.</li>
  <li>Traja pacienti boli po randomizácii vyradení len z citrátovej skupiny.</li>
  <li>Techniky sa nedajú zaslepiť a vizuálne skóre zrážania je subjektívne.</li>
  <li>Zariadenie Prometheus nie je bežný dialyzačný monitor, výsledky citrátovej skupiny preto nemusia platiť pre integrované citrátové moduly iných výrobcov.</li>
  <li>Abstrakt neuvádza krvácavé komplikácie ani to, ako výkon ovplyvnil ďalší priebeh choroby.</li>
  <li>Chýba skupina s obyčajnou hemodialýzou bez heparínu, s ktorou by sa predilúcia dala porovnať.</li>
  <li>Nákladová analýza vychádza z francúzskej nemocnice a do slovenských podmienok sa nedá preniesť priamo.</li>
</ul>

<h2>Záver</h2>
<p>V štúdii ROBIN sa citrátová antikoagulácia a predilučná hemodiafiltrácia bez systémovej antikoagulácie štatisticky nelíšili v dokončení štvorhodinového výkonu, citrát však mal o 13 percentuálnych bodov vyšší podiel dokončených výkonov a menej zrážania v dialyzátore. Predilučný postup bol lacnejší a jednoduchší. V kontexte ďalších štúdií zostáva regionálny citrát najspoľahlivejšou možnosťou a predilučná hemodiafiltrácia použiteľnou alternatívou, ktorej výhoda oproti obyčajnej hemodialýze bez heparínu nie je preukázaná.</p>

<p><small><em>Článok je určený zdravotníckym pracovníkom. Nenahrádza individuálne klinické posúdenie ani platné odborné odporúčania.</em></small></p>

<h2>Literatúra</h2>
<ol>
  <li><em>Moranne O, Gerbal M, Chkair S, Cariou S, Prouvot J, Reboul P, Pambrun E, Chevallier T, Messikh Z. Intermittent Hemodialysis with Regional Citrate Anticoagulation versus Priming Heparin and Pre-Dilution HDF in Patients at Risk of Bleeding in Nephrology (The ROBIN Randomized Control Trial). Blood Purif. 2026;55(10):690-700. DOI: <a href="https://doi.org/10.1159/000552412" target="_blank" rel="noopener noreferrer">10.1159/000552412</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/43131398/" target="_blank" rel="noopener noreferrer">PubMed 43131398</a>.</em></li>
  <li><em>Evenepoel P, Dejagere T, Verhamme P, Claes K, Kuypers D, Bammens B, Vanrenterghem Y. Heparin-coated polyacrylonitrile membrane versus regional citrate anticoagulation: a prospective randomized study of 2 anticoagulation strategies in patients at risk of bleeding. Am J Kidney Dis. 2007;49(5):642-649. DOI: <a href="https://doi.org/10.1053/j.ajkd.2007.02.001" target="_blank" rel="noopener noreferrer">10.1053/j.ajkd.2007.02.001</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/17472846/" target="_blank" rel="noopener noreferrer">PubMed 17472846</a>.</em></li>
  <li><em>François K, De Clerck D, Tonnelier A, Cambier ML, Orlando C, Jochmans K, Cools W, Wissing KM. Dialyzer Performance During Hemodialysis Without Systemic Anticoagulation Using a Heparin-Grafted Dialyzer Combined With a Citrate-Enriched Dialysate: Results of the Randomized Crossover Noninferiority EvoCit Study. Am J Kidney Dis. 2022;79(1):79-87.e1. DOI: <a href="https://doi.org/10.1053/j.ajkd.2021.04.004" target="_blank" rel="noopener noreferrer">10.1053/j.ajkd.2021.04.004</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/33940113/" target="_blank" rel="noopener noreferrer">PubMed 33940113</a>.</em></li>
  <li><em>Sagedal S, Hartmann A, Osnes K, Bjørnsen S, Torremocha J, Fauchald P, Kofstad J, Brosstad F. Intermittent saline flushes during haemodialysis do not alleviate coagulation and clot formation in stable patients receiving reduced doses of dalteparin. Nephrol Dial Transplant. 2006;21(2):444-449. DOI: <a href="https://doi.org/10.1093/ndt/gfi203" target="_blank" rel="noopener noreferrer">10.1093/ndt/gfi203</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/16234293/" target="_blank" rel="noopener noreferrer">PubMed 16234293</a>.</em></li>
  <li><em>Laville M, Dorval M, Fort Ros J, Fay R, Cridlig J, Nortier JL, Juillard L, Dębska-Ślizień A, Fernández Lorente L, Thibaudin D, Franssen C, Schulz M, Moureau F, Loughraieb N, Rossignol P. Results of the HepZero study comparing heparin-grafted membrane and standard care show that heparin-grafted dialyzer is safe and easy to use for heparin-free dialysis. Kidney Int. 2014;86(6):1260-1267. DOI: <a href="https://doi.org/10.1038/ki.2014.225" target="_blank" rel="noopener noreferrer">10.1038/ki.2014.225</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/25007166/" target="_blank" rel="noopener noreferrer">PubMed 25007166</a>.</em></li>
  <li><em>Krummel T, Cellot E, Thiery A, De Geyer G, Keller N, Hannedouche T. Hemodialysis without anticoagulation: Less clotting in conventional hemodialysis than in predilution hemodiafiltration. Hemodial Int. 2019;23(4):426-432. DOI: <a href="https://doi.org/10.1111/hdi.12774" target="_blank" rel="noopener noreferrer">10.1111/hdi.12774</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/31380605/" target="_blank" rel="noopener noreferrer">PubMed 31380605</a>.</em></li>
  <li><em>Brunot V, Serre JE, Mourad G, Klouche K, Pernin V. Heparin-free renal replacement therapy for chronic hemodialyzed patients at high risk for bleeding: a comparison of on-line predilution hemodiafiltration with conventional hemodialysis. Hemodial Int. 2018;22(4):463-473. DOI: <a href="https://doi.org/10.1111/hdi.12668" target="_blank" rel="noopener noreferrer">10.1111/hdi.12668</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/29745004/" target="_blank" rel="noopener noreferrer">PubMed 29745004</a>.</em></li>
  <li><em>Vandenbosch I, Dejongh S, Claes K, Bammens B, De Vusser K, Van Craenenbroeck A, Kuypers D, Evenepoel P, Meijers B. Strategies for asymmetrical triacetate dialyser heparin-free effective haemodialysis: the SAFE study. Clin Kidney J. 2021;14(8):1901-1907. DOI: <a href="https://doi.org/10.1093/ckj/sfaa228" target="_blank" rel="noopener noreferrer">10.1093/ckj/sfaa228</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/34345413/" target="_blank" rel="noopener noreferrer">PubMed 34345413</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8323132/" target="_blank" rel="noopener noreferrer">PMC8323132</a>.</em></li>
  <li><em>Gois PHF, McIntyre D, Ratanjee S, Pelecanos A, Scuderi C, Janoschka CL, Summers K, Wu H, Elford B, Ranganathan D, Healy HG. Hemodialysis without Systemic Anticoagulation: A Randomized Controlled Trial to Evaluate Five Strategies in Patients at a High Risk of Bleeding. Med Sci (Basel). 2024;12(3):38. DOI: <a href="https://doi.org/10.3390/medsci12030038" target="_blank" rel="noopener noreferrer">10.3390/medsci12030038</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/39189201/" target="_blank" rel="noopener noreferrer">PubMed 39189201</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11348230/" target="_blank" rel="noopener noreferrer">PMC11348230</a>.</em></li>
  <li><em>Richtrova P, Mares J, Kielberger L, Trefil L, Eiselt J, Reischig T. Citrate-Buffered Dialysis Solution (Citrasate) Allows Avoidance of Anticoagulation During Intermittent Hemodiafiltration-At the Cost of Decreased Performance and Systemic Biocompatibility. Artif Organs. 2017;41(8):759-766. DOI: <a href="https://doi.org/10.1111/aor.12851" target="_blank" rel="noopener noreferrer">10.1111/aor.12851</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/27859427/" target="_blank" rel="noopener noreferrer">PubMed 27859427</a>.</em></li>
</ol>

<p><small><em>Poznámka k dôkazom: Plný text pôvodnej práce [1] nebol dostupný (stránka vydavateľa je za ochranou proti automatickému prístupu a práca nie je v PubMed Central). Všetky údaje o štúdii ROBIN preto pochádzajú z abstraktu. Záznam v PubMed neuvádza opravu ani stiahnutie (overené 8. 12. 2026). Údaje prác [2] až [10] sú prevzaté z ich abstraktov. Absolútny rozdiel 13 percentuálnych bodov je výpočet redakcie.</em></small></p>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'robin-citrat-predilucna-hemodiafiltracia-krvacanie',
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
