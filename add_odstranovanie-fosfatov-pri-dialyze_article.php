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
    'title'        => 'Odstraňovanie fosfátov pri dialýze. Význam času, konvekcie a zvyškovej funkcie obličiek',
    'slug'         => 'odstranovanie-fosfatov-pri-dialyze',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Fosfáty môžu prechádzať do dialyzátu aj po ustálení fosfatémie. Pri úprave predpisu hemodialýzy treba zvážiť trvanie a frekvenciu výkonov, pri peritoneálnej dialýze aj čas, počas ktorého zostáva roztok v brušnej dutine.',
    'content'      => <<<'HTML'
<p>Ak sa fosfatémia v druhej polovici hemodialýzy už takmer nemení, v odtekajúcom dialyzáte možno naďalej namerať fosfáty. Fosfáty teda môžeme ďalej odstraňovať aj bez zreteľného poklesu ich koncentrácie v sére. Z dvojice odberov krvi pred dialýzou a po nej sa nedá zistiť, koľko fosfátov prešlo za celý výkon do dialyzátu. <sup><a href="#zdroj-1">1</a>, <a href="#zdroj-3">3</a>, <a href="#zdroj-4">4</a></sup></p>
<p>Andrew Davenport v prehľade publikovanom 27. decembra 2026 porovnáva možnosti odstraňovania fosfátov pri hemodialýze, hemodiafiltrácii a peritoneálnej dialýze. Pri pretrvávajúcej hyperfosfatémii upriamuje pozornosť na čas, ktorý má pacient na dialýzu k dispozícii, na rozloženie výkonov v týždni a na to, koľko fosforu ešte vylúči močom. Zvýšením prietoku krvi a dialyzátu možno podľa autora získať pomerne málo v porovnaní s predĺžením výkonov alebo so zvýšením ich frekvencie. Z tohto porovnania sa nedá určiť, o koľko predĺžiť dialýzu konkrétnemu pacientovi. <sup><a href="#zdroj-1">1</a></sup></p>
<figure><img src="img/odstranovanie-fosfatov-pri-dialyze.png" alt="Zlatisté častice prechádzajú cez zvlnenú polopriepustnú membránu do tyrkysovej tekutiny ako ilustrácia odstraňovania fosfátov pri dialýze." width="1600" height="1000"><figcaption>Ilustračná scéna znázorňuje prechod fosfátov cez polopriepustnú membránu do dialyzátu.</figcaption></figure>
<h2>Čo sa dá vyčítať z fosfatémie</h2>
<p>Pri pravidelnej hemodialýze (HD) môžeme účinok liečby sledovať podľa koncentrácie fosfátov v sére pred výkonom. Ak chceme posúdiť účinnosť zmeny dialyzačného predpisu, potrebujeme vedieť aj to, po akej dlhej prestávke sme krv odobrali. <sup><a href="#zdroj-2">2</a>, <a href="#zdroj-8">8</a></sup></p>
<p>V štúdiách siete <em>Frequent Hemodialysis Network</em> (FHN) sledovali výskumníci aj čas od predchádzajúceho výkonu po odber krvi. Pri častej nočnej dialýze pripadla značná časť odberov na nedeľu večer po voľnej sobotnej noci. Takýto odber zachytáva dlhšiu prestávku ako odber pred druhou z dvoch po sebe nasledujúcich nocí s dialýzou. <sup><a href="#zdroj-8">8</a></sup></p>
<p>Ďalšiu informáciu poskytuje priebeh fosfatémie po skončení dialýzy. Elizabeth Stremke a spolupracovníci sledovali 13 pacientov, ktorí dostávali stravu s kontrolovaným obsahom fosforu a neužívali viazače fosfátov. Podľa individuálnych údajov v tabuľke 2 pôvodnej práce dosiahla fosfatémia po 48 hodinách u jedného pacienta len 65 % hodnoty pred dialýzou, kým u iného ju prekročila a dosiahla 113 %. <sup><a href="#zdroj-2">2</a></sup></p>
<p>Malý súbor a presne určená strava obmedzujú možnosť predpovedať podľa týchto údajov priebeh fosfatémie u pacienta doma. Štúdia však ukazuje, aké rozdielne môžu byť hodnoty namerané v rovnakom čase po dialýze aj pri kontrolovanom príjme fosforu a bez viazačov. Z nízkej fosfatémie bezprostredne po výkone sa nedá spoľahlivo usúdiť, aká bude pred nasledujúcou dialýzou. <sup><a href="#zdroj-1">1</a>, <a href="#zdroj-2">2</a></sup></p>
<p>Fosfáty sa počas dialýzy správajú inak ako močovina. Ich značná časť sa nachádza v bunkách a časť tvorí komplexy s katiónmi a bielkovinami. Keď koncentrácia v plazme spočiatku klesá, ďalší priebeh závisí aj od rýchlosti, akou sa fosfáty presúvajú do priestoru dostupného dialýze. Ak sa prísun do plazmy približne vyrovná odstraňovaniu cez membránu, koncentrácia sa môže ustáliť. Zo samotného priebehu fosfatémie nemožno určiť, z ktorého tkaniva sa fosfáty uvoľnili. <sup><a href="#zdroj-1">1</a>, <a href="#zdroj-3">3</a>, <a href="#zdroj-4">4</a>, <a href="#zdroj-7">7</a></sup></p>
<p>Pokračujúce odstraňovanie fosfátov pri ustálenej fosfatémii doložili Tina Zupančič a spolupracovníci. U ôsmich pacientov počas prvého výkonu v týždni zbierali všetok použitý dialyzát. Liečba trvala sedem až osem hodín. V hodinových intervaloch merali koncentráciu fosfátov v sére aj v dialyzáte. Po úvodných dvoch hodinách sa sérová koncentrácia menila už len málo, fosfáty však odchádzali dialyzátom po celý čas. O tom, akú dĺžku výkonu pacient dlhodobo znesie a aký bude mať z predĺženia klinický úžitok, táto štúdia nerozhoduje. <sup><a href="#zdroj-3">3</a></sup></p>
<h2>Koľko fosfátov prejde do dialyzátu</h2>
<p>Ak je vstupný dialyzát bez fosfátov a zachytíme celý odtok, množstvo odstránených fosfátov vypočítame z koncentrácie v premiešanej tekutine a z jej objemu. Pri hemodiafiltrácii (HDF) treba pri výpočte objemu odtoku zohľadniť aj substitučný objem. Rovnaká koncentrácia v dvoch vzorkách odtekajúceho dialyzátu môže pri rozdielnom objeme znamenať celkom iné množstvo odstránenej látky. <sup><a href="#zdroj-4">4</a></sup></p>
<p>Podobne treba rozlišovať, v akých jednotkách autori výsledok uvádzajú. Milimóly fosfátov za výkon vyjadrujú látkové množstvo. Gramy fosforu za týždeň vyjadrujú hmotnosť samotného prvku. Ak práca uvádza hmotnosť fosfátov, pred porovnaním treba zistiť, či ju autori vyjadrili ako hmotnosť fosforu alebo celého fosfátového iónu. Osobitne pri porovnávaní mimotelovej a peritoneálnej dialýzy má zmysel prepočítať straty aj na rovnaké obdobie. <sup><a href="#zdroj-3">3</a>, <a href="#zdroj-4">4</a>, <a href="#zdroj-13">13</a></sup></p>
<p>David Jaques a spolupracovníci v jednom britskom centre prospektívne sledovali 128 pacientov. Devätnásť z nich liečili HD a 109 online HDF s podávaním substitučného roztoku za dialyzátorom. Pri oboch metódach používali vysokopriepustné dialyzátory. Počas 161 výkonov uprostred týždňa zachytávali použitý dialyzát. Priemerne sa pri jednom výkone odstránilo 25,6 mmol fosfátov so smerodajnou odchýlkou 14,3 mmol. <sup><a href="#zdroj-4">4</a></sup></p>
<p>Viac fosfátov sa odstránilo pri vyššej východiskovej fosfatémii, dlhšom výkone a väčšom odhadovanom distribučnom objeme močoviny. Súvislosť medzi trvaním výkonu a odstráneným množstvom bola výraznejšia u pacientov s vyššou fosfatémiou pred dialýzou. Pri porovnávaní dvoch pacientov by sme tak za účinnejšiu mohli omylom označiť dialýzu toho, ktorý mal na začiatku viac fosfátov v plazme. <sup><a href="#zdroj-4">4</a></sup></p>
<p>Po zohľadnení ďalších premenných sa samostatná súvislosť medzi použitím HDF a množstvom odstránených fosfátov nepreukázala. Ani pri samostatnom hodnotení 134 výkonov HDF sa nepreukázala takáto súvislosť so substitučným objemom. Štandardizovaný regresný koeficient pre substitučný objem bol 0,12 s 95 % intervalom spoľahlivosti od mínus 0,09 do 0,33. Z koeficientu nemožno vyčítať počet milimólov, ktoré by sa odstránili navyše po zvýšení substitučného objemu o liter. <sup><a href="#zdroj-4">4</a></sup></p>
<p>Metódu aj trvanie liečby volili lekári podľa stavu pacienta. Porovnávacia skupina na HD bola malá a u väčšiny pacientov vyšetrili jediný výkon. Vplyv rozdielov medzi pacientmi sa tak ťažko oddeľuje od vplyvu predpisu. Distribučný objem močoviny autori odhadli podľa telesnej hmotnosti a pohlavia. Výsledok pripúšťa určitý prínos konvekcie a nepreukazuje rovnocennosť oboch metód. <sup><a href="#zdroj-4">4</a></sup></p>
<h2>Prečo môže byť pri hemodiafiltrácii fosfatémia nižšia</h2>
<p>V štúdii <em>Convective Transport Study</em> (CONTRAST) porovnávali prechod na online HDF s pokračovaním v HD s nízkopriepustnou membránou. Od britského súboru sa teda líšil aj samotný porovnávací výkon. Do šesťmesačnej analýzy fosfatémie zahrnuli údaje 493 z 589 pacientov z 26 centier. Išlo o sekundárny výsledok randomizovanej štúdie. Autori merali koncentráciu pred dialýzou, takže klírens fosfátov z týchto údajov vypočítať nemohli. <sup><a href="#zdroj-4">4</a>, <a href="#zdroj-5">5</a></sup></p>
<p>Po šiestich mesiacoch klesla fosfatémia pri HDF v priemere o 0,24 mg/dl viac ako pri HD. Pri výpočte v poradí HDF mínus HD siahal 95 % interval spoľahlivosti od mínus 0,52 do 0,03 mg/dl (p = 0,08). Po zohľadnení užívania viazačov fosfátov bol odhad rozdielu mínus 0,36 mg/dl (95 % interval spoľahlivosti od mínus 0,65 do mínus 0,06 mg/dl, p = 0,02). <sup><a href="#zdroj-5">5</a></sup></p>
<p>Oba odhady majú pre prax význam. Ak sa pri zmene dialyzačnej metódy zmení aj dávka viazačov, výsledná fosfatémia zachytáva účinok oboch zmien. Pacient môže dosiahnuť podobnú fosfatémiu s menším množstvom liekov. Štatistická úprava na ich užívanie pomáha vysvetliť rozdiel medzi skupinami, sama však neukáže, koľko fosfátov odstránil dialyzátor. <sup><a href="#zdroj-5">5</a>, <a href="#zdroj-7">7</a>, <a href="#zdroj-8">8</a></sup></p>
<p>Wannasit Wathanavasin a spolupracovníci zahrnuli do metaanalýzy 24 randomizovaných štúdií so 6 072 pacientmi. Na porovnanie fosfatémie pred dialýzou poskytlo údaje 18 štúdií so 4 804 pacientmi. Pri HDF bola koncentrácia v priemere o 0,28 mg/dl nižšia ako pri HD. Pre tento rozdiel bol 95 % interval spoľahlivosti od 0,12 do 0,44 mg/dl. Výsledky jednotlivých štúdií sa značne líšili (I² = 92 %). V skrížených štúdiách bol rozdiel výraznejší ako v štúdiách s paralelnými skupinami. <sup><a href="#zdroj-6">6</a></sup></p>
<p>Tento priemer má obmedzenú výpovednú hodnotu pre pacienta, ktorému už dnes predpisujeme dlhú HD s vysokopriepustnou membránou. Nevieme z neho odhadnúť, ako sa zmení jeho fosfatémia, ak ponecháme čas výkonu, stravu aj liečbu viazačmi bez zmeny a zvýšime len konvekčný objem. Rozdiely v porovnávacej liečbe a v tom, čo autori merali, vysvetľujú časť zdanlivého rozporu medzi metaanalýzou a meraním v dialyzáte. <sup><a href="#zdroj-4">4</a>, <a href="#zdroj-5">5</a>, <a href="#zdroj-6">6</a></sup></p>
<p>John Daugirdas sa pokúsil oddeliť jednotlivé vplyvy pomocou kinetického modelu. Pri vysokoobjemovej HDF model predpovedal približne o 15 až 20 % vyšší dialyzačný klírens fosfátov ako pri HD. Pri prepočte na fosfatémiu pred výkonom už výsledok závisel aj od predpokladov o vstrebávaní fosforu, dávke viazačov a zvyškovej funkcii obličiek. Percentuálny rozdiel v klírense preto nemožno použiť ako očakávaný percentuálny pokles fosfatémie. <sup><a href="#zdroj-7">7</a></sup></p>
<h2>Čas výkonu a počet dialýz v týždni</h2>
<p>Zmenu rozvrhu dialýz skúmali dve samostatné randomizované štúdie FHN. V dennej štúdii zaradili 120 pacientov do skupiny s tromi výkonmi týždenne a 125 do skupiny so šiestimi výkonmi. Pri častejšej dialýze predpísali na jeden výkon 1,5 až 2,75 hodiny. V dvanástom mesiaci sledovania bola priemerná fosfatémia v tejto skupine oproti konvenčnému režimu nižšia o 0,46 mg/dl (95 % interval spoľahlivosti 0,13 až 0,78 mg/dl). <sup><a href="#zdroj-8">8</a></sup></p>
<p>V nočnej štúdii porovnávali 45 pacientov s predpisom šiestich nočných výkonov po šesť až osem hodín so 42 pacientmi na konvenčnej dialýze trikrát týždenne. Rozdiel v prospech častej nočnej dialýzy dosiahol v dvanástom mesiaci 1,24 mg/dl (95 % interval spoľahlivosti 0,68 až 1,79 mg/dl). V tejto štúdii sa súčasne zmenili frekvencia výkonov aj celkový čas liečby za týždeň. <sup><a href="#zdroj-8">8</a>, <a href="#zdroj-12">12</a></sup></p>
<p>Rozdiel medzi týmito odhadmi nemožno pripísať hodinám navyše. Krátku dennú a dlhú nočnú dialýzu výskumníci priamo neporovnávali. Každá štúdia mala vlastnú kontrolnú skupinu. Z údajov preto nevieme vypočítať ani účinok predĺženia bežnej dialýzy o pol hodiny pri zachovaní troch výkonov týždenne. <sup><a href="#zdroj-8">8</a>, <a href="#zdroj-12">12</a></sup></p>
<p>V dvanástom mesiaci nepotrebovalo viazače fosfátov 73 % pacientov v skupine so šiestimi nočnými výkonmi týždenne a 8 % v kontrolnej skupine s tromi výkonmi. V tom istom mesiaci pridávali fosfáty do dialyzátu na prevenciu hypofosfatémie u 42 % pacientov na častej nočnej dialýze. V kontrolnej skupine ich nepridávali nikomu. Uvedený podiel vyjadruje použitie preventívneho opatrenia. Neudáva výskyt symptomatickej hypofosfatémie. <sup><a href="#zdroj-8">8</a></sup></p>
<p>Pri prechode na takýto režim je preto vhodné s pacientom vopred dohodnúť, kedy skontrolujeme fosfatémiu a kto podľa výsledku prehodnotí užívanie viazačov. Ak bola doteraz hlavným problémom vysoká fosfatémia, po výraznom predĺžení týždenného času dialýzy možno ľahko prehliadnuť opačný vývoj. Zo štúdie nemožno prebrať univerzálny návod na úpravu zloženia dialyzátu. <sup><a href="#zdroj-8">8</a>, <a href="#zdroj-11">11</a></sup></p>
<p>V nočnej štúdii sa nepreukázal štatisticky významný prínos ani pri jednom z dvoch hlavných kombinovaných ukazovateľov. V jednom sa hodnotilo úmrtie spolu so zmenou hmotnosti ľavej komory, v druhom spolu so zmenou skóre fyzického zdravia. Autori pozorovali aj tendenciu k častejším komplikáciám cievneho prístupu. Pri takom malom súbore zostáva rozsah možného prínosu aj rizika neistý. Lepšia kontrola fosfatémie bola sekundárnym výsledkom. <sup><a href="#zdroj-12">12</a></sup></p>
<h2>Koľko fosforu pacient ešte vylúči močom</h2>
<p>Pri nezmenenom dialyzačnom predpise sa môže postupne meniť podiel obličiek na celkovom vylučovaní fosfátov. Na posúdenie bilancie je užitočné rozlíšiť tri údaje, ktoré sa pri rozhovore o zachovanej diuréze ľahko zamieňajú. Objem moču udáva, koľko tekutiny pacient vylúčil. Na výpočet množstva vylúčených fosfátov potrebujeme aj ich koncentráciu v moči. Pri výpočte klírensu navyše zohľadňujeme koncentráciu v plazme a čas zberu. <sup><a href="#zdroj-9">9</a>, <a href="#zdroj-13">13</a></sup></p>
<p>Jörgen Hegbrant a spolupracovníci vyšetrili 38 pacientov s dennou diurézou nad 100 ml. Počas šiestich mesiacov získali k 102 výkonom aj zbery moču za predchádzajúcich 24 hodín. Priemerný reziduálny klírens močoviny bol 1,60 ml/min a fosfátov 1,98 ml/min. Korelačný koeficient medzi objemom moču a reziduálnym klírensom fosfátov dosiahol 0,605. Ide o opakované merania u vybraných pacientov so zachovanou diurézou. <sup><a href="#zdroj-9">9</a></sup></p>
<p>Ak sa fosfatémia postupne zvyšuje a pacient pritom uvádza, že ešte močí, má význam porovnať súčasnú diurézu s objemom moču pri poslednom zbere. Ak by výsledok ovplyvnil rozhodnutie o predĺžení liečby, možno pri ďalšom časovanom zbere stanoviť aj fosfáty. Odhad podľa samotného objemu moču môže viesť k tomu, že zmenu vylučovania fosfátov obličkami pripíšeme strave alebo nedostatočnej dialýze. <sup><a href="#zdroj-1">1</a>, <a href="#zdroj-9">9</a>, <a href="#zdroj-13">13</a></sup></p>
<h2>Pri peritoneálnej dialýze rozhoduje aj denná náplň</h2>
<p>Pri peritoneálnej dialýze (PD) je podstatné, ako dlho zostáva roztok v brušnej dutine a akou rýchlosťou doň prechádzajú fosfáty. V súbore 380 dospelých porovnali Cecile Courivaud a Andrew Davenport pomer koncentrácie látky v dialyzáte k jej koncentrácii v plazme po štyroch hodinách. Podľa kreatinínu zaradili do dvoch kategórií s rýchlejším transportom 276 pacientov, podľa fosfátov iba 193. Výsledok testu s kreatinínom teda nemusí vystihnúť transport fosfátov u konkrétneho pacienta. <sup><a href="#zdroj-10">10</a></sup></p>
<p>V inej kohorte 154 pacientov pritom peritoneálny klírens kreatinínu veľmi úzko koreloval s peritoneálnym klírensom fosfátov. Vážený Spearmanov korelačný koeficient bol 0,93. Obe pozorovania sa dajú dobre zosúladiť. V jednom prípade sa pýtame, či sa dva klírensy vo vyšetrovanom súbore menia podobným smerom. V druhom potrebujeme vedieť, či po štvorhodinovom teste zaradíme pacienta podľa oboch látok do rovnakej kategórie. Ani tesná korelácia nezaručuje zhodné zaradenie. <sup><a href="#zdroj-10">10</a>, <a href="#zdroj-13">13</a></sup></p>
<p>V tejto druhej kohorte autori odlíšili kontinuálnu ambulantnú peritoneálnu dialýzu s manuálnymi výmenami od dvoch režimov s prístrojom. Pri kontinuálnej cyklickej liečbe ponechávali cez deň v brušnej dutine dialyzačný roztok. Pri režime, ktorý v práci označili ako automatizovanú peritoneálnu dialýzu, roztok po nočnej liečbe vypustili a pacient zostal cez deň bez náplne. Toto rozlíšenie je pri čítaní výsledkov podstatné. <sup><a href="#zdroj-13">13</a></sup></p>
<p>Pri manuálnych výmenách sa dialyzátom odstránilo priemerne 1,89 g fosforu týždenne. Pri cyklickej liečbe s dennou náplňou to bolo 1,91 g a pri nočnej liečbe bez dennej náplne 1,34 g. Rozdiel medzi oboma prístrojovými režimami bol teda pri porovnaní peritoneálnych strát značný. Po započítaní moču boli však priemerné týždenné straty v týchto dvoch skupinách takmer rovnaké, 2,02 a 2,01 g. Pacienti bez dennej náplne vylúčili viac fosforu močom. <sup><a href="#zdroj-13">13</a></sup></p>
<p>Pre pacienta, ktorý postupne stráca diurézu, je práve tento rozdiel klinicky zaujímavý. Rovnaké nastavenie prístroja môže časom zabezpečovať podobné peritoneálne straty, kým celkové straty klesajú. Z porovnania rôznych skupín však nevyplýva, že pridaním dennej náplne u jednotlivca získame presne rozdiel medzi uvedenými priemermi. <sup><a href="#zdroj-9">9</a>, <a href="#zdroj-13">13</a></sup></p>
<p>V brazílskej multicentrickej kohorte sledovali 737 pacientov, ktorí zmenili spôsob PD. Počas troch mesiacov po prechode z manuálnych výmen na automatizovanú liečbu priemerná fosfatémia stúpla. Pri prechode opačným smerom klesla. Výhodou bolo porovnanie hodnôt u tých istých ľudí pred zmenou a po nej. Dôvod zmeny režimu však mohol súvisieť aj s vývojom zdravotného stavu. O zmene režimu nerozhodovala randomizácia. <sup><a href="#zdroj-14">14</a></sup></p>
<p>Pred zmenou režimu je preto užitočné prejsť s pacientom celý denný rozpis. Treba zistiť, kedy sa posledná nočná náplň vypúšťa, ako dlho je pacient cez deň bez náplne a aký podiel na celkových stratách fosforu majú ešte obličky. Podľa týchto údajov možno s pacientom konkrétne prebrať, čo by pre neho znamenala denná náplň alebo ďalšia výmena. <sup><a href="#zdroj-10">10</a>, <a href="#zdroj-13">13</a>, <a href="#zdroj-14">14</a></sup></p>
<h2>Odporúčania a otvorené otázky</h2>
<p>Pracovná skupina <em>Kidney Disease: Improving Global Outcomes</em> (KDIGO) odporúča pri chronickej chorobe obličiek v štádiách G3a až G5D posudzovať opakované hodnoty fosfatémie, kalciémie a parathormónu spoločne. Pri rozhodovaní o liečbe má zavážiť postupne sa zvyšujúca fosfatémia nad hornou hranicou normy alebo pretrvávajúca hyperfosfatémia. Pri úprave stravy treba zohľadniť aj zdroj fosforu vrátane prídavných látok. Pri dialyzačnej liečbe a pretrvávajúcej hyperfosfatémii pracovná skupina navrhuje zvýšiť odstraňovanie fosfátov dialýzou. Ide o slabé odporúčanie založené na dôkazoch nízkej kvality (4.1.9, stupeň 2C). Konkrétnu metódu ani substitučný objem neurčuje. <sup><a href="#zdroj-11">11</a></sup></p>
<p>Voľbu cieľovej fosfatémie skúmala pragmatická randomizovaná štúdia <em>HiLo</em>. Do skupiny s vyššou cieľovou hodnotou zaradili 352 pacientov a do skupiny s nižšou hodnotou 441. V priebehu štúdie prešli od náhodného prideľovania celých skupín k individuálnej randomizácii pre obavu zo skreslenia pri nábore. Štúdiu ukončili predčasne. Zaradili málo pacientov a dosiahnuté fosfatémie sa medzi skupinami dostatočne nelíšili. <sup><a href="#zdroj-15">15</a></sup></p>
<p>Počas sledovania s mediánom 1,4 roka hodnotili pri porovnávaní pacientov prednostne úmrtie a až potom hospitalizácie. Pomer výhier (<em>win ratio</em>) pre vyšší oproti nižšiemu cieľu bol 0,97 s 95 % intervalom spoľahlivosti od 0,55 do 1,71. Takýto výsledok pripúšťa klinicky významný rozdiel v oboch smeroch. Bezpečnosť voľnejšieho cieľa z neho nemožno vyvodiť. <sup><a href="#zdroj-15">15</a></sup></p>
<p>Podľa registra ClinicalTrials.gov k 29. decembru 2026 bola štúdia <em>PHOSPHATE</em> vo fáze náboru. Výskumníci porovnávajú cieľovú fosfatémiu najviac 1,50 mmol/l s rozmedzím od 2,0 do 2,5 mmol/l. V priebehu piatich rokov sledujú čas do úmrtia z kardiovaskulárnej príčiny alebo do závažnej nefatálnej kardiovaskulárnej príhody. Uvedené hodnoty slúžia na porovnanie dvoch stratégií v štúdii. <sup><a href="#zdroj-16">16</a></sup></p>
<p>V dialyzačnom stredisku možno pri pretrvávajúcej hyperfosfatémii začať porovnaním skutočného trvania výkonov s predpisom a overením termínov odberov. Ďalším krokom je rozhovor s pacientom o zmenách stravy, užívaní viazačov a vývoji diurézy. Ak sa výkony pravidelne končia skôr, má zmysel najprv zistiť prečo. Od odpovede závisí, či bude vôbec možné využiť čas, ktorý sa chystáme pridať. <sup><a href="#zdroj-1">1</a>, <a href="#zdroj-4">4</a>, <a href="#zdroj-8">8</a>, <a href="#zdroj-9">9</a>, <a href="#zdroj-11">11</a></sup></p>
<p>Predstavme si krehkého pacienta, pre ktorého je ďalšia cesta do strediska podstatne väčšou záťažou ako predĺženie výkonu v deň, keď už na dialýze je. Iný pacient dlhší výkon neznesie. Pri voľbe režimu preto zaváži aj to, ktorú zmenu dokáže pacient dlhodobo prijať a podľa čoho spolu s ním posúdime jej výsledok. Aj nezmenená fosfatémia pri menšej potrebe viazačov môže byť pre neho dobrým výsledkom. <sup><a href="#zdroj-1">1</a>, <a href="#zdroj-5">5</a>, <a href="#zdroj-8">8</a>, <a href="#zdroj-12">12</a></sup></p>
<h2>Literatúra</h2>
<ol>
<li id="zdroj-1"><small><em>Andrew Davenport. Phosphate Removal by Different Modes of Dialysis: Hemodialysis, Hemodiafiltration and Peritoneal Dialysis. Hemodialysis International. Publikované online 27. 12. 2026, hdi.70168. <a href="https://doi.org/10.1111/hdi.70168" target="_blank" rel="noopener noreferrer">DOI 10.1111/hdi.70168</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43243776/" target="_blank" rel="noopener noreferrer">PubMed 43243776</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/hdi.70168" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-2"><small><em>Elizabeth R. Stremke, Laurie Trevino, Simit Doshi, Ranjani N. Moorthi, Kathleen M. Hill Gallant, Sharon M. Moe. Postdialysis serum phosphate equilibrium in hemodialysis patients on a controlled diet and no binders. Hemodialysis International. 2022, 26(2), 255 až 263. <a href="https://doi.org/10.1111/hdi.12999" target="_blank" rel="noopener noreferrer">DOI 10.1111/hdi.12999</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34964250/" target="_blank" rel="noopener noreferrer">PubMed 34964250</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/hdi.12999" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-3"><small><em>Tina Zupančič, Rafael Ponikvar, Jakob Gubenšek, Jadranka Buturović-Ponikvar. Phosphate Removal During Long Nocturnal Hemodialysis/Hemodiafiltration: A Study With Total Dialysate Collection. Therapeutic Apheresis and Dialysis. 2016, 20(3), 267 až 271. <a href="https://doi.org/10.1111/1744-9987.12435" target="_blank" rel="noopener noreferrer">DOI 10.1111/1744-9987.12435</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/27312913/" target="_blank" rel="noopener noreferrer">PubMed 27312913</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/1744-9987.12435" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-4"><small><em>David A. Jaques, Roohi Chhabra, Haalah Shaaker, Priyanka Khatri, Andrew Davenport. Determinants of Intradialytic Phosphate Removal in Hemodiafiltration From Real-World Clinical Practice. Artificial Organs. 2026, 50(5), 755 až 763. <a href="https://doi.org/10.1111/aor.70104" target="_blank" rel="noopener noreferrer">DOI 10.1111/aor.70104</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41623229/" target="_blank" rel="noopener noreferrer">PubMed 41623229</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/aor.70104" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-5"><small><em>E. Lars Penne, Neelke C. van der Weerd, Marinus A. van den Dorpel, Muriel P.C. Grooteman, Renée Lévesque, Menso J. Nubé, Michiel L. Bots, Peter J. Blankestijn, Piet M. ter Wee, CONTRAST Investigators. Short-term Effects of Online Hemodiafiltration on Phosphate Control: A Result From the Randomized Controlled Convective Transport Study (CONTRAST). American Journal of Kidney Diseases. 2010, 55(1), 77 až 87. <a href="https://doi.org/10.1053/j.ajkd.2009.09.023" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2009.09.023</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/19962805/" target="_blank" rel="noopener noreferrer">PubMed 19962805</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638609013092" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-6"><small><em>Wannasit Wathanavasin, Solos Jaturapisanukul, Preeyaporn Janwetchasil, Charat Thongprayoon, Wisit Cheungpasitporn, Tibor Fülöp. Effects of Hemodiafiltration Versus Hemodialysis on Uremic Toxins, Inflammatory Markers, Anemia, and Nutritional Parameters: A Systematic Review and Meta-Analysis. Toxins. 2026, 18(2), 86. <a href="https://doi.org/10.3390/toxins18020086" target="_blank" rel="noopener noreferrer">DOI 10.3390/toxins18020086</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41745752/" target="_blank" rel="noopener noreferrer">PubMed 41745752</a> · <a href="https://www.mdpi.com/2072-6651/18/2/86" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-7"><small><em>John T. Daugirdas. Quantifying the Contribution of Nondialytic Factors Affecting Predialysis Serum Phosphate Level When Comparing Hemodiafiltration with Hemodialysis. Toxins. 2026, 18(4), 179. <a href="https://doi.org/10.3390/toxins18040179" target="_blank" rel="noopener noreferrer">DOI 10.3390/toxins18040179</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42043043/" target="_blank" rel="noopener noreferrer">PubMed 42043043</a> · <a href="https://www.mdpi.com/2072-6651/18/4/179" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-8"><small><em>John T. Daugirdas, Glenn M. Chertow, Brett Larive, Andreas Pierratos, Tom Greene, Juan Carlos Ayus, Cynthia A. Kendrick, Sam H. James, Brent W. Miller, Gerald Schulman, Isidro B. Salusky, Alan S. Kliger, Frequent Hemodialysis Network (FHN) Trial Group. Effects of Frequent Hemodialysis on Measures of CKD Mineral and Bone Disorder. Journal of the American Society of Nephrology. 2012, 23(4), 727 až 738. <a href="https://doi.org/10.1681/asn.2011070688" target="_blank" rel="noopener noreferrer">DOI 10.1681/asn.2011070688</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/22362907/" target="_blank" rel="noopener noreferrer">PubMed 22362907</a> · <a href="https://www.ovid.com/00001751-201204000-00021" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-9"><small><em>Jörgen Hegbrant, Amparo Bernat, Domingo Del Castillo, Jose Luis Pizarro, Sonia Caparros, Mariano Gaspar, Carlos Jarava, Giovanni F.M. Strippoli, John T. Daugirdas. Residual Renal Phosphate Clearance in Patients Receiving Hemodialysis or Hemodiafiltration. Journal of Renal Nutrition. 2023, 33(2), 326 až 331. <a href="https://doi.org/10.1053/j.jrn.2022.06.006" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.jrn.2022.06.006</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35792258/" target="_blank" rel="noopener noreferrer">PubMed 35792258</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S1051227622001200" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-10"><small><em>Cecile Courivaud, Andrew Davenport. Phosphate Removal by Peritoneal Dialysis: The Effect of Transporter Status and Peritoneal Dialysis Prescription. Peritoneal Dialysis International: Journal of the International Society for Peritoneal Dialysis. 2016, 36(1), 85 až 93. <a href="https://doi.org/10.3747/pdi.2014.00173" target="_blank" rel="noopener noreferrer">DOI 10.3747/pdi.2014.00173</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/26224788/" target="_blank" rel="noopener noreferrer">PubMed 26224788</a> · <a href="https://journals.sagepub.com/doi/10.3747/pdi.2014.00173" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-11"><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD-MBD Update Work Group. KDIGO 2017 Clinical Practice Guideline Update for the Diagnosis, Evaluation, Prevention, and Treatment of Chronic Kidney Disease-Mineral and Bone Disorder (CKD-MBD). Kidney International Supplements. 2017, 7(1), 1 až 59. <a href="https://doi.org/10.1016/j.kisu.2017.04.001" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kisu.2017.04.001</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30675420/" target="_blank" rel="noopener noreferrer">PubMed 30675420</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2157171617300011" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-12"><small><em>Michael V. Rocco, Robert S. Lockridge Jr., Gerald J. Beck, Paul W. Eggers, Jennifer J. Gassman, Tom Greene, Brett Larive, Christopher T. Chan, Glenn M. Chertow, Michael Copland, Christopher D. Hoy, Robert M. Lindsay, Nathan W. Levin, Daniel B. Ornt, Andreas Pierratos, Mary F. Pipkin, Sanjay Rajagopalan, John B. Stokes, Mark L. Unruh, Robert A. Star, Alan S. Kliger, Frequent Hemodialysis Network (FHN) Trial Group. The effects of frequent nocturnal home hemodialysis: the Frequent Hemodialysis Network Nocturnal Trial. Kidney International. 2011, 80(10), 1080 až 1091. <a href="https://doi.org/10.1038/ki.2011.213" target="_blank" rel="noopener noreferrer">DOI 10.1038/ki.2011.213</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/21775973/" target="_blank" rel="noopener noreferrer">PubMed 21775973</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253815549478" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-13"><small><em>Malgorzata Debowska, Rafael Gomez, Joyce Pinto, Jacek Waniewski, Bengt Lindholm. Phosphate clearance in peritoneal dialysis. Scientific Reports. 2020, 10(1), 17504. <a href="https://doi.org/10.1038/s41598-020-74412-2" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41598-020-74412-2</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33060672/" target="_blank" rel="noopener noreferrer">PubMed 33060672</a> · <a href="https://www.nature.com/articles/s41598-020-74412-2" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC7566511/" target="_blank" rel="noopener noreferrer">Plný text</a></em></small></li>
<li id="zdroj-14"><small><em>Daniela Peruzzo, Murilo Guedes, John W. Larkin, Guilherme Yokoyama, Taynara Lopes dos Santos, Roberto Pecoits-Filho, Silvia Carreira Ribeiro, Alfonso Ramos, Pasqual Barretti, Thyago Proença de Moraes, on behalf of the BRAZPD Investigators. Peritoneal dialysis modality transition and impact on phosphate and potassium serum levels. PLOS ONE. 2021, 16(10), e0257140. <a href="https://doi.org/10.1371/journal.pone.0257140" target="_blank" rel="noopener noreferrer">DOI 10.1371/journal.pone.0257140</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34653195/" target="_blank" rel="noopener noreferrer">PubMed 34653195</a> · <a href="https://dx.plos.org/10.1371/journal.pone.0257140" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-15"><small><em>Daniel Edmonston, Tamara Isakova, Laura M. Dember, Sophia Waymyers, Davy Andersen, Kevin E. Chan, Hrishikesh Chakraborty, Myles Wolf. Higher versus Lower Phosphate Targets for Patients Undergoing In-Center Hemodialysis: A Randomized Controlled Trial. Journal of the American Society of Nephrology. 2025, 36(12), 2445 až 2455. <a href="https://doi.org/10.1681/asn.0000000765" target="_blank" rel="noopener noreferrer">DOI 10.1681/asn.0000000765</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40638247/" target="_blank" rel="noopener noreferrer">PubMed 40638247</a> · <a href="https://www.ovid.com/10.1681/ASN.0000000765" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-16"><small><em><a href="https://clinicaltrials.gov/study/NCT03573089" target="_blank" rel="noopener noreferrer">The University of Queensland. ClinicalTrials.gov. Pragmatic Randomised Trial of High Or Standard PHosphAte Targets in End-stage Kidney Disease (PHOSPHATE). NCT03573089</a>. Stav overený 29. 12. 2026.</em></small></li>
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
    'log_prefix' => 'add_odstranovanie-fosfatov-pri-dialyze_article',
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
