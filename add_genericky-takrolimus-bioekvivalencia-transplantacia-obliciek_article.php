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
    'title'        => 'Generický takrolimus nebol u príjemcov obličky bioekvivalentný s originálom, údolná koncentrácia rozdiel neodhalila',
    'slug'         => 'genericky-takrolimus-bioekvivalencia-transplantacia-obliciek',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'V nórskej skríženej štúdii s 38 príjemcami obličky mal generický takrolimus o 19 % vyššiu Cmax a o 8 % vyššiu AUC ako Prograf pri nezmenenej C0. Generický mykofenolát bioekvivalentný bol.',
    'content'      => <<<'HTML'
<p>Registrovaný generický takrolimus nesplnil kritériá bioekvivalencie, keď ho nórski transplantační lekári a farmaceuti porovnali s pôvodným liekom Prograf priamo u stabilných príjemcov obličky. Maximálna koncentrácia bola s generikom v priemere o 19 % vyššia a plocha pod krivkou koncentrácie v čase (AUC) o 8 % vyššia, no koncentrácia pred podaním dávky, podľa ktorej sa takrolimus bežne dávkuje, sa nezmenila. Generický mykofenolát mofetil od iného výrobcu bol v tej istej štúdii bioekvivalentný s liekom CellCept [1].</p>
<p>Štúdia je malá, krátka a klinické výsledky nesledovala. Jej význam nespočíva v dôkaze poškodenia pacientov, ale v tom, že ukazuje slepé miesto rutinného monitorovania: zmenu expozície, ktorú údolná koncentrácia nezachytí. Pre transplantačné centrá a ambulancie, ktoré dostávajú lieky podľa výsledkov verejného obstarávania alebo podľa zámeny v lekárni, je to praktická otázka.</p>
<figure>
<a href="img/genericky-takrolimus-bioekvivalencia-transplantacia-obliciek.webp" rel="noopener noreferrer" target="_blank"><img src="img/genericky-takrolimus-bioekvivalencia-transplantacia-obliciek.webp" alt="Dve biele kapsuly a za nimi dve svetelné krivky koncentrácie lieku v čase s rozdielne vysokým vrcholom, v pozadí rozmazaná oblička." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna k porovnaniu farmakokinetiky generického a originálneho takrolimu. Nejde o snímku konkrétneho pacienta ani prípravku.</figcaption>
</figure>
<h2>Prečo je bioekvivalencia pri takrolime citlivá téma</h2>
<p>Takrolimus patrí k liekom s úzkym terapeutickým indexom (NTI, z angl. narrow therapeutic index). Medzi koncentráciou, ktorá nestačí na prevenciu rejekcie, a koncentráciou, pri ktorej pribúda nefrotoxicita, neurotoxicita a metabolické nežiaduce účinky, je malý odstup. Farmakokinetika sa medzi pacientmi výrazne líši, čiastočne pre polymorfizmus <em>CYP3A5</em>, preto sa dávka riadi terapeutickým monitorovaním liekov (TDM). Medzinárodný konsenzus IATDMCT (International Association of Therapeutic Drug Monitoring and Clinical Toxicology) z roku 2019 považuje za štandard koncentráciu pred podaním dávky (C0, údolnú koncentráciu) a AUC odporúča ako najlepšiu možnosť monitorovania v skorom období po transplantácii, pri minimalizácii imunosupresie, v osobitných skupinách a v konkrétnych klinických situáciách [2].</p>
<p>Registrácia generika sa opiera o porovnanie expozície, nie o klinické výsledky. Podľa usmernenia Európskej agentúry pre lieky (EMA) z roku 2010 musí 90 % interval spoľahlivosti (IS) pomeru geometrických priemerov AUC a maximálnej koncentrácie (Cmax) testovaného a referenčného lieku ležať v rozmedzí 80,00 až 125,00 %. Pri liekoch s úzkym terapeutickým indexom sa interval pre AUC zužuje na 90,00 až 111,11 % a rovnaké zúženie platí pre Cmax, ak je tento parameter dôležitý pre bezpečnosť, účinnosť alebo monitorovanie. Zaradenie lieku medzi NTI usmernenie ponecháva na posúdenie prípad od prípadu. Štúdie sa podľa neho spravidla robia u zdravých dobrovoľníkov po jednorazovej dávke [3]. Pre takrolimus EMA v produktovo špecifickom usmernení (vo verzii pre granulát na perorálnu suspenziu, účinnej od 1. 1. 2026) výslovne uvádza, že ide o liek s úzkym terapeutickým indexom, a požaduje 90,00 až 111,11 % pre AUC, kým pre Cmax ponecháva štandardných 80,00 až 125,00 % [4].</p>
<p>Úrad pre potraviny a liečivá USA (FDA) zvolil iný prístup. Pri liekoch s úzkym terapeutickým indexom navrhol štvorobdobovú, plne replikovanú skríženú štúdiu u zdravých dobrovoľníkov, v ktorej sa hranice 90,00 až 111,11 % škálujú podľa intraindividuálnej variability referenčného lieku a zároveň sa porovnáva variabilita testovaného a referenčného lieku [5]. Aktuálny návrh produktovo špecifického usmernenia FDA pre kapsuly takrolimu (revízia z mája 2026) požaduje dve takéto štúdie, nalačno a po jedle, a odôvodňuje zaradenie takrolimu medzi NTI úzkym rozpätím medzi účinnou a toxickou koncentráciou, závažnými dôsledkami odchýlky a dávkovaním podľa koncentrácie [6]. Podľa autorov nórskej štúdie FDA zaradila takrolimus medzi NTI v roku 2011 a prísnejší štandard zaviedla v roku 2012, generiká schválené predtým ho však dodatočne spĺňať nemuseli [1]. V septembri 2023 FDA zmenila hodnotenie terapeutickej ekvivalencie generických kapsúl takrolimu výrobcu Accord Healthcare z AB na BX, pretože môžu dosahovať vyššiu vrcholovú koncentráciu ako Prograf. Liek zostal registrovaný, ale už sa neodporúča automaticky zamieňať v lekárni. Ostatných výrobcov generík sa zmena netýkala [7]. Podľa nórskych autorov stála za týmto krokom štúdia financovaná FDA (NCT04725682) [1]; ide o plne replikovanú štvorobdobovú štúdiu u zdravých dobrovoľníkov so 67 účastníkmi, ukončenú v roku 2021.</p>
<p>Spoločným slabým miestom európskeho aj amerického postupu je populácia. Zdravý dobrovoľník po jednorazovej dávke nemá transplantovanú obličku, neužíva kortikoid, inhibítor protónovej pumpy ani ďalších osem liekov a nie je v rovnovážnom stave. Predpoklad, že bioekvivalencia u neho sa prenesie na príjemcu obličky, je vecou extrapolácie, nie overenia.</p>
<h2>Nórske východisko</h2>
<p>Skupina z Oslo University Hospital sa touto otázkou zaoberá dlhodobo. V roku 2015 publikovala randomizovanú skríženú štúdiu u príjemcov obličky starších ako 60 rokov (medián veku 69 rokov), v ktorej generický takrolimus Tacni nesplnil kritériá bioekvivalencie: pomer AUC<sub>0-12</sub> generika a originálu bol 1,17 (90 % IS 1,10 až 1,23) a pomer Cmax 1,49 (90 % IS 1,35 až 1,65), pričom koncentrácia pred podaním dávky sa nelíšila (p = 0,80). Hodnotiteľné profily malo 25 z 28 randomizovaných pacientov [8]. Podľa autorov nemal tento výsledok regulačné dôsledky, no nórski transplantační lekári odvtedy generické imunosupresíva rutinne nepredpisovali. Všetky transplantácie obličky sa v Nórsku robia v jednom národnom centre a imunosupresíva hradí nemocnica na základe tendra, ktorý organizuje nemocničná nákupná agentúra. Po skúsenosti z roku 2015 musí víťaz tendra pred podpisom zmluvy preukázať bioekvivalenciu podľa kritérií EMA u nórskych príjemcov obličky; ak to výrobca neurobí, štúdiu na vlastné náklady vykoná transplantačné centrum. Táto štúdia vznikla práve takto, pred plánovanou celoštátnou konverziou na generický takrolimus a mykofenolát mofetil, a financovali ju nórske zdravotnícke orgány. Autori neuvádzajú konflikt záujmov [1].</p>
<h2>Metodika štúdie</h2>
<p>Išlo o jednocentrovú skríženú štúdiu registrovanú v európskom systéme klinického skúšania CTIS (2025-521800-22-00). Zaradení boli dospelí príjemcovia obličky na stabilnej imunosupresii aspoň dva týždne, liečení liekom Prograf dvakrát denne a liekom CellCept dvakrát denne. Vylúčení boli pacienti s rejekciou liečenou metylprednizolónom v poslednom mesiaci, s akútnou infekciou, liekovými interakciami, antikoaguláciou znemožňujúcou odber kapilárnej krvi, závažnou hnačkou alebo iným stavom ovplyvňujúcim metabolizmus lieku. Štandardná imunosupresia centra zahŕňa takrolimus s cieľovou C0 4 až 7 µg/l u pacientov so štandardným rizikom, mykofenolát mofetil 750 mg dvakrát denne a prednizolón znižovaný na 5 mg denne do šiestich mesiacov [1].</p>
<p>Pacienti boli randomizovaní do jednej zo štyroch sekvencií. V každom období užívali buď generický, alebo originálny takrolimus a súčasne generický alebo originálny mykofenolát mofetil, takže oba lieky sa hodnotili v jednej štúdii. Generikami boli Tacrolimus Ascend (Ascend, Frankfurt nad Mohanom) a Mycophenolate Accord (Accord Healthcare), referenčnými liekmi Prograf (Astellas) a CellCept (Roche). Dávky sa počas štúdie nemenili a zámena bola v pomere 1 : 1. Prvé 12-hodinové farmakokinetické vyšetrenie sa robilo najskôr po piatich dňoch stabilnej dávky, druhé s opačnou kombináciou najskôr po piatich dňoch a najneskôr po dvoch týždňoch [1].</p>
<p>Vyšetrenie prebiehalo nalačno so štandardizovaným jedlom najskôr dve hodiny po rannej dávke. Venózna krv sa odoberala pred dávkou a v 12 časových bodoch do deviatich hodín. Odbery v 10., 11. a 12. hodine si zaškolení pacienti robili sami z prsta technikou volumetrického absorpčného mikroodberu, ktorú centrum predtým overilo. AUC<sub>0-12</sub> sa počítala lichobežníkovou metódou do posledného spoločného času odberu oboch vyšetrení. Bioekvivalencia sa hodnotila podľa EMA: kritérium 0,90 až 1,11 sa uplatnilo len na AUC takrolimu, na Cmax takrolimu a oba parametre kyseliny mykofenolovej (MPA) všeobecné rozmedzie 0,80 až 1,25. Výpočet veľkosti súboru vychádzal z intraindividuálnej variability takrolimu v centre (12 % pre AUC a 16 % pre Cmax) a vyžadoval 35 hodnotiteľných pacientov pre takrolimus a 37 pre mykofenolát mofetil [1].</p>
<h2>Výsledky</h2>
<p>Randomizovaných bolo 43 pacientov. Piati boli vylúčení: jeden pre užitie aktívneho uhlia pri hnačke počas liečby generickým takrolimom, jeden pre porušenie lačnenia a traja odstúpili. Analýza zahŕňala 38 pacientov s mediánom veku 57 rokov (medzikvartilové rozpätie 51 až 72 rokov), 17 z nich (45 %) bolo starších ako 60 rokov a 14 (37 %) boli ženy. Medián času od transplantácie bol 49 mesiacov, šesť pacientov (16 %) bolo menej ako tri mesiace po transplantácii. Genotyp <em>CYP3A5*3/*3</em> malo 32 pacientov (84 %), heterozygotov <em>*1/*3</em> boli štyria (11 %). Medián dennej dávky takrolimu bol 4 mg a mykofenolátu mofetilu 1 500 mg. Pacienti užívali medián ôsmich liekov (rozpätie 3 až 15). Z 1 196 vzoriek bolo 83 % venóznych [1].</p>
<div class="table-responsive" role="region" aria-label="Farmakokinetické parametre generického a originálneho takrolimu" tabindex="0"><table>
<caption>Takrolimus: Tacrolimus Ascend verzus Prograf u 38 príjemcov obličky [1]</caption>
<thead><tr><th scope="col">Parameter</th><th scope="col">Generikum (priemer ± SD)</th><th scope="col">Originál (priemer ± SD)</th><th scope="col">Pomer generikum/originál</th><th scope="col">90 % IS</th><th scope="col">p</th></tr></thead>
<tbody>
<tr><th scope="row">AUC<sub>0-12</sub> (µg·h/l)</th><td>137 ± 39</td><td>127 ± 39</td><td>1,08</td><td>1,02 až 1,16</td><td>0,042</td></tr>
<tr><th scope="row">Cmax (µg/l)</th><td>23 ± 7,6</td><td>20 ± 7</td><td>1,19</td><td>1,10 až 1,29</td><td>&lt; 0,001</td></tr>
<tr><th scope="row">Tmax (h)</th><td>1,5 ± 0,57</td><td>1,8 ± 0,67</td><td>0,82</td><td>0,72 až 0,92</td><td>0,007</td></tr>
<tr><th scope="row">C0 (µg/l)</th><td>6,9 ± 1,9</td><td>6,8 ± 1,8</td><td>1,02</td><td>0,96 až 1,09</td><td>0,838</td></tr>
<tr><th scope="row">C12 (µg/l)</th><td>6,4 ± 1,8</td><td>6,4 ± 2,1</td><td>1,02</td><td>0,93 až 1,11</td><td>0,750</td></tr>
</tbody></table></div>
<p>Pri takrolime boli oba primárne parametre mimo hraníc bioekvivalencie. Treba však presne povedať, ktorých. Horná hranica 90 % IS pre AUC (1,16) prekročila zúžené kritérium pre lieky s úzkym terapeutickým indexom (1,11), no do všeobecného rozmedzia 0,80 až 1,25 by sa zmestila. Cmax s horným okrajom IS 1,29 neprešla ani všeobecným kritériom. Generikum sa vstrebávalo rýchlejšie, čas do maximálnej koncentrácie bol kratší približne o 0,45 hodiny. Koncentrácia pred podaním dávky ani koncentrácia po 12 hodinách sa medzi liekmi nelíšili [1].</p>
<p>Pri mykofenoláte mofetile sa AUC<sub>0-12</sub> kyseliny mykofenolovej nelíšila (59 ± 18 verzus 56 ± 15 mg·h/l, pomer 1,07, 90 % IS 1,00 až 1,13, p = 0,092). Cmax bola s generikom štatisticky významne vyššia (pomer 1,12, 90 % IS 1,03 až 1,21, p = 0,027), ale interval ostal v rozmedzí 0,80 až 1,25, takže generikum splnilo kritériá bioekvivalencie. Analýza citlivosti nepotvrdila, že by liek jedného výrobcu ovplyvňoval farmakokinetiku druhého imunosupresíva [1].</p>
<p>Okrajovým, no prakticky dôležitým zistením je, že osem z 38 pacientov (21 %) hlásilo aspoň jedno rozlomenie kapsuly generického takrolimu pri vyberaní z blistra. Pacienti potom poškodené kapsuly vyhadzovali a dostali rezervu. Pri originálnom takrolime ani pri žiadnom z mykofenolátov sa to nestalo. Iné nežiaduce udalosti ako hnačku u vylúčeného pacienta plný text neopisuje [1].</p>
<h2>Čo výsledok hovorí a čo nie</h2>
<p>Údaje ukazujú, že u tejto skupiny stabilných príjemcov obličky viedla zámena originálu za Tacrolimus Ascend pri nezmenenej dávke k vyššej vrcholovej koncentrácii a mierne vyššej celkovej expozícii a že túto zmenu by C0 ani C12 neodhalili. Rozdiel 8 % v AUC je pri jednotlivom pacientovi malý a v štúdii sa neprejavil klinickou udalosťou. Autori rozdiel čiastočne vysvetľujú rýchlejším vstrebávaním generika a zámenu bez overenia AUC označujú za potenciálne bezpečnostné riziko [1].</p>
<p>Za hypotézu treba považovať úvahu, že vyššia Cmax a AUC pri dlhodobom užívaní zvýšia nefrotoxicitu, artériovú hypertenziu či neurotoxicitu a v konečnom dôsledku zhoršia prežívanie štepu. Autori ju vyslovujú s odkazom na súvislosť Cmax takrolimu s toxicitou, sami však uvádzajú, že krátka skrížená štúdia nebola navrhnutá na preukázanie dlhodobej škody [1]. Klinické výsledky, ako je rejekcia, funkcia štepu alebo nežiaduce účinky, štúdia nesledovala.</p>
<p>Rovnako dôležité je, čo z výsledku vyplýva pre mykofenolát. Bioekvivalencia Mycophenolate Accord platí pre tento výrobok a túto populáciu. Neznamená, že všetky generiká mykofenolátu sú zameniteľné, ani že sú zameniteľné navzájom.</p>
<h2>Ďalšie štúdie u transplantovaných</h2>
<p>Dôkazy o generickom takrolime u príjemcov štepu nie sú jednoznačné a rozdiely medzi štúdiami súvisia hlavne s konkrétnym výrobkom. V multicentrickej randomizovanej skríženej štúdii so 68 hodnotiteľnými príjemcami obličky bol generický takrolimus výrobcu Sandoz v rovnovážnom stave bioekvivalentný s liekom Prograf. Pomer AUC<sub>0-12</sub> bol 1,02 (90 % IS 97 až 108 %) a pomer Cmax 1,09 (90 % IS 101 až 118 %). Autori uviedli súlad s kritériami FDA aj EMA [9]. Exploračná post hoc analýza tých istých údajov podľa podskupín ukázala, že 90 % IS pre Cmax vybočil z rozmedzia 80 až 125 % u žien, afroamerických pacientov a pacientov bez diabetu, čo autori pripisujú variabilite Cmax a malým podskupinám [10].</p>
<p>Observačné práce s rovnakým generikom priniesli zmiešaný obraz. V kohorte 55 príjemcov obličky a 48 príjemcov pečene klesol po zámene pomer koncentrácie a dávky aj údolná koncentrácia, u príjemcov obličky po úprave o kovariáty v priemere o 0,87 ng/ml; rejekciu ani zhoršenie funkcie štepu autori nezaznamenali a zámenu považovali za bezpečnú pri tesnom monitorovaní C0 [11]. V kalifornskom zdravotníckom systéme sa po protokolovanej konverzii 234 stabilných príjemcov obličky, pečene a srdca priemerná údolná koncentrácia nezmenila, ale 15,4 % pacientov potrebovalo úpravu dávky a 2,6 % sa vrátilo k originálu [12].</p>
<p>Najprísnejšie navrhnutú prácu financovali Národné inštitúty zdravia USA a FDA. V prospektívnej, čiastočne zaslepenej, replikovanej skríženej štúdii s 35 príjemcami obličky a 36 príjemcami pečene sa porovnal Prograf s dvoma generikami vybranými ako najviac odlišné podľa údajov zo zdravých dobrovoľníkov (Sandoz a Dr. Reddy's). Všetky porovnania splnili kritériá FDA vrátane škálovaného prístupu pre NTI. Zúžené kritérium EMA pre AUC nesplnilo iba porovnanie originálu s generikom „Lo“, s hornou hranicou 111,30 % u príjemcov obličky a 112,12 % u príjemcov pečene. Rejekcie ani rozdiely vo funkcii obličiek sa počas osemtýždňovej štúdie nevyskytli. Štúdia sa robila v prísne kontrolovaných podmienkach a len so silou 1 mg [13]. Autori z nej vyvodili, že bioekvivalencia zo zdravých dobrovoľníkov sa na príjemcov štepu prenáša a že generiká bioekvivalentné s originálom sú bioekvivalentné aj navzájom.</p>
<p>Systematický prehľad a metaanalýza z roku 2015 zahrnuli 50 štúdií (17 randomizovaných) s generikami cyklosporínu, takrolimu a mykofenolátu mofetilu. Pri spojení randomizovaných štúdií u príjemcov obličky, ktoré uvádzali kritériá bioekvivalencie, generiká liekov Prograf (tri štúdie) ani Neoral (dve štúdie) nesplnili kritériá EMA a nesplnila ich ani jediná štúdia s liekom CellCept. Akútna rejekcia bola zriedkavá a medzi skupinami sa nelíšila, napríklad pri takrolime v observačných štúdiách bol Petov pomer šancí 0,98 (95 % IS 0,37 až 2,60). Údaje o prežívaní pacientov a štepov nestačili na analýzu, väčšina štúdií mala krátke sledovanie a zahŕňala stabilných pacientov bez rejekcie v anamnéze. Autori uzavreli, že kvalitné údaje o bioekvivalencii a klinickej účinnosti generických imunosupresív u transplantovaných chýbajú [14].</p>
<p>Z týchto prác vyplýva rozumný záver: časť generík takrolimu sa u transplantovaných správa ako originál a časť nie. Nórska štúdia [1] a jej predchodkyňa [8] patria k prácam, ktoré robili úplné 12-hodinové profily v rovnovážnom stave priamo u pacientov a odchýlku našli. Ich výsledky sa týkajú konkrétnych výrobkov, nie generík ako skupiny. Zároveň však ukazujú, že registrácia sama osebe zameniteľnosť v cieľovej populácii nezaručuje.</p>
<h2>Intraindividuálna variabilita a opakované zámeny</h2>
<p>Malý systematický posun expozície po jednej zámene, ktorý sa pri ďalšej kontrole C0 vyrovná úpravou dávky, nemusí mať klinický význam. Iná situácia nastáva, keď pacient v priebehu rokov opakovane strieda výrobky podľa toho, čo lekáreň práve má. Každá zámena potom môže pridať kolísanie expozície a práve variabilita expozície takrolimu v observačných štúdiách súvisí s prognózou štepu.</p>
<p>V kohorte 297 príjemcov obličky bola vysoká intraindividuálna variabilita (IPV) klírensu takrolimu medzi 6. a 12. mesiacom nezávislým rizikovým faktorom zloženého ukazovateľa straty štepu, chronickej nefropatie štepu a zdvojnásobenia kreatinínu (p = 0,003), hoci priemerné koncentrácie takrolimu sa medzi skupinami nelíšili. Pri kyseline mykofenolovej sa takáto súvislosť nenašla [15]. V nadväzujúcej kohorte 808 pacientov bola vysoká IPV spojená s vyšším rizikom zloženého ukazovateľa straty štepu, neskorej rejekcie, transplantačnej glomerulopatie alebo zdvojnásobenia kreatinínu, s upraveným pomerom rizík (HR) 1,42 (95 % IS 1,06 až 1,90) [16]. V kohorte 310 príjemcov s variačným koeficientom C0 nad 30 % (37,4 % pacientov) súvisela vysoká variabilita so stratou štepu cenzurovanou na úmrtie (HR 2,61, 95 % IS 1,36 až 5,02) aj so vznikom de novo donorovo špecifických protilátok (HR 2,93, 95 % IS 1,47 až 5,81) [17].</p>
<p>Ide o observačné súvislosti a hlavnou príčinou vysokej IPV býva nedodržiavanie liečby, ďalej liekové interakcie, strava a pridružené ochorenia [17, 18]. V štúdii s mimoriadne dôslednými pacientmi (dodržiavanie liečby 99,9 % podľa elektronického monitorovania) bol medián variačného koeficientu len 15,2 % a nelíšil sa podľa toho, ktorý z troch liekov takrolimu pacient užíval [19]. Metaanalýza z roku 2024 potvrdila vyššiu IPV u nositeľov funkčnej alely <em>CYP3A5</em>, pri nedodržiavaní liečby a pri súbežnom užívaní inhibítorov protónovej pumpy alebo statínov a nižšiu IPV pri liekových formách s predĺženým uvoľňovaním [20]. Priama štúdia, ktorá by ukázala, že opakované zámeny generík zvyšujú IPV a zhoršujú prežívanie štepu, nie je k dispozícii. Spojenie oboch zistení je preto zdôvodnená hypotéza, nie dokázaný kauzálny reťazec.</p>
<h2>Odporúčania odborných a regulačných autorít</h2>
<p>Poradný výbor Európskej spoločnosti pre transplantáciu orgánov (ESOT) v roku 2011 deklaroval, že nie je proti generikám, ale navrhol pravidlá pre lieky s úzkym terapeutickým indexom vrátane takrolimu a mykofenolátov. Zámenu originálu za generikum aj generík navzájom má iniciovať iba lekár so špecializáciou na transplantačnú medicínu, každú zámenu treba tesne monitorovať, opakovaným zámenám medzi generikami sa treba vyhnúť a generiká predpisovať pod konkrétnym názvom. Pacient má vedieť rozoznať jednotlivé lieky a ohlásiť nekontrolovanú zámenu. Generiká, ktoré nespĺňajú prísnejšie kritériá EMA, by sa nemali používať. Pri zmene výrobcu sa majú zameniť všetky sily naraz, aby pacient neužíval súčasne dva rôzne výrobky [21]. Britská regulačná agentúra MHRA v roku 2017 pripomenula, že všetky perorálne lieky s takrolimom sa majú predpisovať a vydávať pod obchodným názvom vrátane generík a liekových foriem s predĺženým uvoľňovaním, pretože neúmyselné zámeny boli spojené s hláseniami toxicity a rejekcie štepu. Pri zámene vyžaduje starostlivý dohľad a monitorovanie koncentrácie špecialistom [22].</p>
<p>Konsenzus IATDMCT uvádza AUC ako najlepší spôsob monitorovania okrem iného v osobitných klinických situáciách [2]. Zámena lieku, pri ktorej sa môže zmeniť vzťah medzi C0 a AUC, takou situáciou je. Nórski autori zároveň priznávajú, že stanovovať AUC pri každej zámene je pri neobmedzenom striedaní výrobkov v lekárňach nerealizovateľné [1]. Praktické riešenie preto leží skôr v obmedzení zámen než v ich dodatočnom monitorovaní.</p>
<h2>Novo transplantovaní a konverzia, liekové formy s predĺženým uvoľňovaním</h2>
<p>Nórska štúdia zahŕňala pacientov na udržiavacej liečbe, väčšinou mesiace až roky po transplantácii. Pre novo transplantovaného pacienta, ktorý začne generikom od prvého dňa, sa dávka nastaví podľa koncentrácií od začiatku a rozdiel oproti originálu nemá význam. Riziko vzniká až pri neskoršej zámene. ESOT preto upozorňuje, že pacient začínajúci generikom môže byť neskôr prevedený na iný výrobok pre nedostupnosť alebo cenu a že zámene v skorom období po transplantácii, keď je riziko rejekcie najvyššie, sa treba vyhnúť [21].</p>
<p>Oddelenou otázkou sú lieky s predĺženým uvoľňovaním. Advagraf a Envarsus nie sú generikami lieku Prograf ani navzájom zameniteľnými liekovými formami, majú iný profil vstrebávania a dávkujú sa raz denne. Prechod medzi nimi je konverzia liečby, nie generická zámena, a vyžaduje dohľad transplantačného centra a kontrolu koncentrácií. Upozornenie MHRA o predpisovaní pod obchodným názvom sa výslovne vzťahuje aj na tieto formy [22]. Farmakokinetické zvláštnosti lieku Envarsus a jeho interakciu s grapefruitovou šťavou rozoberá článok <a href="article.php?slug=grapefruit-expozicia-takrolimu-envarsus">Grapefruitová šťava zvyšuje expozíciu takrolimu aj pri liekovej forme Envarsus</a>.</p>
<h2>Slovenské podmienky</h2>
<p>V Zozname kategorizovaných liekov Ministerstva zdravotníctva SR platnom od 1. 12. 2026 sú z perorálneho takrolimu s okamžitým uvoľňovaním uvedené Prograf 1 mg a 5 mg a generikum GECROL 1 mg. Z liekov s predĺženým uvoľňovaním sú uvedené Advagraf, Tacforius a Dailiport. Z mykofenolátu mofetilu sú v zozname CellCept, Myfenax a Mykofenolát mofetil Sandoz, z mykofenolátu sodného Myfortic. Tacrolimus Ascend ani Mycophenolate Accord, teda výrobky hodnotené v nórskej štúdii, sa v tomto zozname nenachádzajú. Envarsus v zozname kategorizovaných liekov k uvedenému dátumu tiež nie je. Zoznam kategorizovaných liekov zachytáva úhradu, nie registráciu; či sú oba hodnotené výrobky v SR registrované, sa v databáze Štátneho ústavu pre kontrolu liečiv (ŠÚKL) nepodarilo overiť. Výsledky nórskej štúdie preto nemožno priamo preniesť na generiká, ktoré sa na Slovensku používajú, a nedá sa z nich usudzovať ani o ich bioekvivalencii, ani o jej absencii.</p>
<p>Z nórskej štúdie a odporúčaní ESOT a MHRA vyplýva niekoľko krokov, ktoré nezávisia od konkrétneho výrobcu. Predpisovať imunosupresíva pod obchodným názvom a pri takrolime aj mykofenoláte posúdiť, či je na mieste vylúčiť zámenu v lekárni. Pri každej zmene výrobcu, plánovanej alebo zistenej dodatočne, skontrolovať C0 a funkciu štepu a mať na pamäti, že nezmenená C0 nevylučuje zmenu Cmax a AUC. U pacientov s neočakávanou toxicitou alebo zhoršením funkcie štepu po zámene zvážiť stanovenie AUC, napríklad metódou obmedzeného počtu odberov, ak je v centre dostupná. A napokon viesť pacientov k tomu, aby poznali vzhľad svojich liekov a ohlásili, keď v lekárni dostanú iný.</p>
<h2>Obmedzenia štúdie</h2>
<p>Ide o jednocentrovú štúdiu s 38 pacientmi zo severoeurópskej populácie, v ktorej 84 % pacientov malo genotyp <em>CYP3A5*3/*3</em>. Prenositeľnosť na populácie s vyšším zastúpením rýchlych metabolizérov je neistá. Sledovanie trvalo niekoľko týždňov a nezahŕňalo klinické koncové ukazovatele. Autori sami uvádzajú jednocentrový dizajn, krátke sledovanie a to, že neposudzovali ekonomické dôsledky odmietnutia generika vo verejnom obstarávaní [1]. AUC<sub>0-12</sub> sa počítala do posledného spoločného času odberu a časť neskorých vzoriek pochádzala z kapilárneho mikroodberu, čo je overená, no od venózneho odberu odlišná technika. Plný text neuvádza, či boli pacienti alebo personál zaslepení. Rozlamovanie kapsúl generika u pätiny pacientov naznačuje problém s balením, ktorý samotná farmakokinetická analýza nezachytí. Napokon, štúdia hodnotila jedno generikum takrolimu a jedno generikum mykofenolátu a jej závery sa vzťahujú len na ne.</p>
<h2>Záver</h2>
<p>Registrovaný generický takrolimus Tacrolimus Ascend nebol u stabilných príjemcov obličky bioekvivalentný s liekom Prograf: Cmax bola o 19 % a AUC o 8 % vyššia, kým koncentrácia pred podaním dávky zostala rovnaká. Generický mykofenolát mofetil Mycophenolate Accord bioekvivalentný bol. Štúdia nedokazuje, že by zámena viedla ku klinickej škode, a jej výsledok sa týka konkrétneho výrobku. Spolu s predchádzajúcimi prácami však ukazuje, že registrácia generika na základe štúdie u zdravých dobrovoľníkov nezaručuje rovnakú expozíciu u transplantovaných a že rutinná C0 takú odchýlku neodhalí. Pre prax to znamená predpisovať imunosupresíva pod obchodným názvom, obmedziť nekontrolované zámeny a každú zmenu výrobcu sprevádzať kontrolou.</p>
<h2>Zdroje</h2>
<ol>
<li><small><em>Markus Hovd, Ludvig Husby Aftret, Andreas Ellingsen, Ida Robertsen, Nils Tore Vethe, Kristian Heldal, Karsten Midtvedt, Anders Åsberg. Bioequivalence Study of Generic Tacrolimus and Mycophenolate Mofetil in Kidney Transplant Recipients: Continued Caution Is Needed. Therapeutic Drug Monitoring. 2026. Epub 21. 12. 2026. <a href="https://doi.org/10.1097/FTD.0000000000001574" target="_blank" rel="noopener noreferrer">DOI 10.1097/FTD.0000000000001574</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43220074/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ovid.com/jnls/drug-monitoring/fulltext/10.1097/ftd.0000000000001574~bioequivalence-study-of-generic-tacrolimus-and-mycophenolate" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Mercè Brunet, Teun van Gelder, Anders Åsberg, Vincent Haufroid, Dennis A Hesselink, Loralie Langman, Florian Lemaitre, Pierre Marquet, Christoph Seger, Maria Shipkova, Alexander Vinks, Pierre Wallemacq, Eberhard Wieland, Jean Baptiste Woillard, Markus J Barten, Klemens Budde, Helena Colom, Maja-Theresa Dieterlen, Laure Elens, Kamisha L Johnson-Davis, Paweł K Kunicki, Iain MacPhee, Satohiro Masuda, Binu S Mathew, Olga Millán, Tomoyuki Mizuno, Dirk-Jan A R Moes, Caroline Monchaud, Ofelia Noceti, Tomasz Pawinski, Nicolas Picard, Ron van Schaik, Claudia Sommerer, Nils Tore Vethe, Brenda de Winter, Uwe Christians, Stein Bergan. Therapeutic Drug Monitoring of Tacrolimus-Personalized Therapy: Second Consensus Report. Therapeutic Drug Monitoring. 2019, 41(3), 261-307. <a href="https://doi.org/10.1097/FTD.0000000000000640" target="_blank" rel="noopener noreferrer">DOI 10.1097/FTD.0000000000000640</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31045868/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.lww.com/00007691-201906000-00002" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>European Medicines Agency, Committee for Medicinal Products for Human Use. Guideline on the investigation of bioequivalence. CPMP/EWP/QWP/1401/98 Rev. 1/Corr. Londýn: EMA; 20. 1. 2010. <a href="https://www.ema.europa.eu/en/documents/scientific-guideline/guideline-investigation-bioequivalence-rev1_en.pdf" target="_blank" rel="noopener noreferrer">EMA</a></em></small></li>
<li><small><em>European Medicines Agency, Committee for Medicinal Products for Human Use. Tacrolimus granules for oral suspension 0.2 and 1 mg product-specific bioequivalence guidance. EMA/188385/2025/Rev. 1. Amsterdam: EMA; 10. 6. 2025, účinnosť od 1. 1. 2026. <a href="https://www.ema.europa.eu/en/scientific-guidelines/tacrolimus-granules-product-specific-bioequivalence-guidance" target="_blank" rel="noopener noreferrer">EMA</a></em></small></li>
<li><small><em>L X Yu, W Jiang, X Zhang, R Lionberger, F Makhlouf, D J Schuirmann, L Muldowney, M-L Chen, B Davit, D Conner, J Woodcock. Novel bioequivalence approach for narrow therapeutic index drugs. Clinical Pharmacology and Therapeutics. 2015, 97(3), 286-291. <a href="https://doi.org/10.1002/cpt.28" target="_blank" rel="noopener noreferrer">DOI 10.1002/cpt.28</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/25669762/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://ascpt.onlinelibrary.wiley.com/doi/10.1002/cpt.28" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>U.S. Food and Drug Administration, Office of Generic Drugs. Draft Guidance on Tacrolimus (capsule, oral; RLD NDA 050708). Návrh, revízia máj 2026. <a href="https://www.accessdata.fda.gov/drugsatfda_docs/psg/PSG_050708.pdf" target="_blank" rel="noopener noreferrer">FDA</a></em></small></li>
<li><small><em>U.S. Food and Drug Administration. FDA changing therapeutic equivalence rating for Accord Healthcare Inc.’s generics of Prograf (tacrolimus) oral capsules. 18. 9. 2023. <a href="https://www.fda.gov/drugs/drug-safety-and-availability/fda-changing-therapeutic-equivalence-rating-accord-healthcare-incs-generics-prograf-tacrolimus-oral" target="_blank" rel="noopener noreferrer">FDA</a></em></small></li>
<li><small><em>Ida Robertsen, Anders Åsberg, Aleksander Olsen Ingerø, Nils Tore Vethe, Sara Bremer, Stein Bergan, Karsten Midtvedt. Use of generic tacrolimus in elderly renal transplant recipients: precaution is needed. Transplantation. 2015, 99(3), 528-532. <a href="https://doi.org/10.1097/TP.0000000000000384" target="_blank" rel="noopener noreferrer">DOI 10.1097/TP.0000000000000384</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/25148382/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.lww.com/00007890-201503000-00015" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>R R Alloway, B Sadaka, J Trofe-Clark, A Wiland, R D Bloom. A randomized pharmacokinetic study of generic tacrolimus versus reference tacrolimus in kidney transplant recipients. American Journal of Transplantation. 2012, 12(10), 2825-2831. <a href="https://doi.org/10.1111/j.1600-6143.2012.04174.x" target="_blank" rel="noopener noreferrer">DOI 10.1111/j.1600-6143.2012.04174.x</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/22759200/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S1600613522276618" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>R D Bloom, J Trofe-Clark, A Wiland, R R Alloway. A randomized, crossover pharmacokinetic study comparing generic tacrolimus vs. the reference formulation in subpopulations of kidney transplant patients. Clinical Transplantation. 2013, 27(6), E685-E693. <a href="https://doi.org/10.1111/ctr.12256" target="_blank" rel="noopener noreferrer">DOI 10.1111/ctr.12256</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/24118450/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/ctr.12256" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>J D Momper, T A Ridenour, K S Schonder, R Shapiro, A Humar, R Venkataramanan. The impact of conversion from prograf to generic tacrolimus in liver and kidney transplant recipients with stable graft function. American Journal of Transplantation. 2011, 11(9), 1861-1867. <a href="https://doi.org/10.1111/j.1600-6143.2011.03615.x" target="_blank" rel="noopener noreferrer">DOI 10.1111/j.1600-6143.2011.03615.x</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/21714845/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S1600613522280770" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Michele M Spence, Lynda M Nguyen, Rita L Hui, James Chan. Evaluation of clinical and safety outcomes associated with conversion from brand-name to generic tacrolimus in transplant recipients enrolled in an integrated health care system. Pharmacotherapy. 2012, 32(11), 981-987. <a href="https://doi.org/10.1002/phar.1130" target="_blank" rel="noopener noreferrer">DOI 10.1002/phar.1130</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/23074134/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://accpjournals.onlinelibrary.wiley.com/doi/10.1002/phar.1130" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Rita R Alloway, Alexander A Vinks, Tsuyoshi Fukuda, Tomoyuki Mizuno, Eileen C King, Yuanshu Zou, Wenlei Jiang, E Steve Woodle, Simon Tremblay, Jelena Klawitter, Jost Klawitter, Uwe Christians. Bioequivalence between innovator and generic tacrolimus in liver and kidney transplant recipients: A randomized, crossover clinical trial. PLoS Medicine. 2017, 14(11), e1002428. <a href="https://doi.org/10.1371/journal.pmed.1002428" target="_blank" rel="noopener noreferrer">DOI 10.1371/journal.pmed.1002428</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/29135993/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.plos.org/plosmedicine/article?id=10.1371/journal.pmed.1002428" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Amber O Molnar, Dean Fergusson, Anne K Tsampalieros, Alexandria Bennett, Nicholas Fergusson, Timothy Ramsay, Greg A Knoll. Generic immunosuppression in solid organ transplantation: systematic review and meta-analysis. BMJ. 2015, 350, h3163. <a href="https://doi.org/10.1136/bmj.h3163" target="_blank" rel="noopener noreferrer">DOI 10.1136/bmj.h3163</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/26101226/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.bmj.com/content/350/bmj.h3163" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Lennaert C P Borra, Joke I Roodnat, Judith A Kal, Ron A A Mathot, Willem Weimar, Teun van Gelder. High within-patient variability in the clearance of tacrolimus is a risk factor for poor long-term outcome after kidney transplantation. Nephrology Dialysis Transplantation. 2010, 25(8), 2757-2763. <a href="https://doi.org/10.1093/ndt/gfq096" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfq096</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/20190242/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/ndt/article-lookup/doi/10.1093/ndt/gfq096" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Nauras Shuker, Lamis Shuker, Joost van Rosmalen, Joke I Roodnat, Lennaert C P Borra, Willem Weimar, Dennis A Hesselink, Teun van Gelder. A high intrapatient variability in tacrolimus exposure is associated with poor long-term outcome of kidney transplantation. Transplant International. 2016, 29(11), 1158-1167. <a href="https://doi.org/10.1111/tri.12798" target="_blank" rel="noopener noreferrer">DOI 10.1111/tri.12798</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/27188932/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/tri.12798" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Emilio Rodrigo, David San Segundo, Gema Fernández-Fresnedo, Marcos López-Hoyos, Adalberto Benito, Juan Carlos Ruiz, Maria-Angeles de Cos, Manuel Arias. Within-Patient Variability in Tacrolimus Blood Levels Predicts Kidney Graft Loss and Donor-Specific Antibody Development. Transplantation. 2016, 100(11), 2479-2485. <a href="https://doi.org/10.1097/TP.0000000000001040" target="_blank" rel="noopener noreferrer">DOI 10.1097/TP.0000000000001040</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/26703349/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.lww.com/00007890-201611000-00038" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Dirk R J Kuypers. Intrapatient Variability of Tacrolimus Exposure in Solid Organ Transplantation: A Novel Marker for Clinical Outcome. Clinical Pharmacology and Therapeutics. 2020, 107(2), 347-358. <a href="https://doi.org/10.1002/cpt.1618" target="_blank" rel="noopener noreferrer">DOI 10.1002/cpt.1618</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31449663/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://ascpt.onlinelibrary.wiley.com/doi/10.1002/cpt.1618" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Abbie D Leino, Eileen C King, Wenlei Jiang, Alexander A Vinks, Jost Klawitter, Uwe Christians, E Steve Woodle, Rita R Alloway, Jennifer M Rohan. Assessment of tacrolimus intrapatient variability in stable adherent transplant recipients: Establishing baseline values. American Journal of Transplantation. 2019, 19(5), 1410-1420. <a href="https://doi.org/10.1111/ajt.15199" target="_blank" rel="noopener noreferrer">DOI 10.1111/ajt.15199</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30506623/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S160061352209075X" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Hongsheng Chen, Shuang Liu, Lingling Yu, Xiaofei Hou, Rongsheng Zhao. Factors and interventions affecting tacrolimus intrapatient variability: A systematic review and meta-analysis. Transplantation Reviews. 2024, 38(4), 100878. <a href="https://doi.org/10.1016/j.trre.2024.100878" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.trre.2024.100878</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39260119/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0955470X24000612" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Teun van Gelder, ESOT Advisory Committee on Generic Substitution. European Society for Organ Transplantation Advisory Committee recommendations on generic substitution of immunosuppressive drugs. Transplant International. 2011, 24(12), 1135-1141. <a href="https://doi.org/10.1111/j.1432-2277.2011.01378.x" target="_blank" rel="noopener noreferrer">DOI 10.1111/j.1432-2277.2011.01378.x</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/22032583/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.frontierspartnerships.org/journals/transplant-international/articles/10.1111/j.1432-2277.2011.01378.x/full" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Medicines and Healthcare products Regulatory Agency. Oral tacrolimus products: reminder to prescribe and dispense by brand name only. Drug Safety Update. 2017, 11(4). 24. 11. 2017. <a href="https://www.gov.uk/drug-safety-update/oral-tacrolimus-products-reminder-to-prescribe-and-dispense-by-brand-name-only" target="_blank" rel="noopener noreferrer">MHRA</a></em></small></li>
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
    'log_prefix' => 'add_genericky-takrolimus-bioekvivalencia-transplantacia-obliciek_article',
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
