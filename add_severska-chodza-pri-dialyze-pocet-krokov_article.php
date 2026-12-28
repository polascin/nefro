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
    'title'        => 'Severská chôdza pri dialýze. Koľko pacientov prekročilo 80 % plánovaného počtu krokov?',
    'slug'         => 'severska-chodza-pri-dialyze-pocet-krokov',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Po roku prekročilo 80 % plánovaného počtu krokov len 22 % účastníkov programu severskej chôdze. V porovnaní s bežnou starostlivosťou sa zvýšenie počtu krokov nepreukázalo.',
    'content'      => <<<'HTML'
<p>V kanadskej randomizovanej štúdii prekročilo po roku 80 % plánovaného počtu krokov len 22 % účastníkov programu severskej chôdze. V porovnaní s bežnou starostlivosťou sa nepreukázalo, že by účastníci programu prešli denne viac krokov. <sup>[1]</sup></p>
<p>Ak pacient pri kontrolnom vyšetrení prejde za šesť minút o niekoľko desiatok metrov viac ako pred polrokom, vieme, že sa jeho výkon v teste zlepšil. Koľko prejde pešo cestou na dialýzu, doma alebo pri nákupe, z výsledku testu nezistíme. Naopak, z počtu krokov sa nedozvieme, či tú istú cestu zvládne s menšou námahou. Práve tento rozdiel pomáha vysvetliť, prečo môžu byť výsledky dvoch štúdií chôdze u dialyzovaných pacientov na prvý pohľad protichodné. <sup>[1, 5, 10]</sup></p>
<figure>
<img src="img/severska-chodza-pri-dialyze-pocet-krokov.png" alt="Žlté topánky a palice na severskú chôdzu pri otvorených dverách s výhľadom na chodník v parku." width="1600" height="1000">
<figcaption>
Ilustračná scéna. Pri otvorených dverách stoja topánky a o stenu sú opreté palice na severskú chôdzu. Za prahom sa začína chodník v parku.
</figcaption>
</figure>
<p>V dialyzačnom stredisku sa rozhodujeme aj o tom, akú podporu bude pacient potrebovať, keď odíde domov. Stačí spolu s ním vybrať pohybovú aktivitu, naučiť ho používať palice, dohodnúť počet krokov a pravidelne plán upravovať? Kanadská skupina Rity Suri skúšala takýto postup v štyroch centrách. Pred prípravou veľkej štúdie účinnosti chcela vedieť, či dokáže v plánovanom čase získať dostatok účastníkov a či sa im podarí dohodnutý rozsah chôdze dlhodobo udržať. <sup>[1, 2]</sup></p>
<h2>Čo od pohybu očakávali pacienti</h2>
<p>Výber domáceho programu mal dobrý dôvod. V prieskume medzi 423 pacientmi liečenými hemodialýzou alebo peritoneálnou dialýzou v Ottawe a Montreale by 73 % opýtaných uprednostnilo cvičenie doma. Kombináciu aeróbneho a silového tréningu si želalo 41 %. Starším záležalo najmä na tom, aby mali viac energie a sily a ostali sebestační. Mladší popri energii uvádzali aj dlhší život a možnosť zaradenia do transplantačného programu. <sup>[3]</sup></p>
<p>Bez ťažkostí dokázala cvičiť iba štvrtina opýtaných. Ostatným v tom často bránili únava, dýchavica a slabosť. Únava má pri plánovaní liečby osobitné postavenie. Pacient by rád začal cvičiť, aby sa cítil menej unavený, no práve pre únavu sa k pravidelnému cvičeniu nemusí dostať. <sup>[1, 3]</sup></p>
<p>Aj odpoveď na otázku, kde by chcel pacient cvičiť, má obmedzenú výpovednú hodnotu. Aj keď pacient rád chodí v okolí bydliska, v zime tam nemusí mať vhodnú trasu. Pri bežných pochôdzkach mu môžu palice prekážať. Niektoré z týchto okolností vyšli najavo až pri hodnotení programu. <sup>[1, 3]</sup></p>
<h2>Od súhlasu k randomizácii</h2>
<p>Do štúdie v Ottawe, Montreale, Londýne v kanadskej provincii Ontário a Toronte mohli vstúpiť dospelí, ktorí sa liečili hemodialýzou alebo peritoneálnou dialýzou dlhšie ako šesť mesiacov. Museli vedieť chodiť, používať obe ruky a rozumieť po anglicky alebo po francúzsky. Pacientov s absolútnou kontraindikáciou cvičenia, plánovanou transplantáciou obličky od živého darcu alebo s vyhliadkou na obnovenie funkcie obličiek nezaradili. <sup>[1]</sup></p>
<p>Podľa podrobného opisu metodiky platilo, že ak priemer za šesť najaktívnejších dní z dvoch týždňov presiahol 8 000 krokov denne, pacient sa na štúdii nezúčastnil. Autori tak vybrali ľudí, u ktorých videli priestor na zvýšenie aktivity. Zároveň mohli vylúčiť práve časť tých, ktorí by mali o pravidelnú chôdzu najväčší záujem. Výsledky sa nevzťahujú na ľudí, ktorí palice nedokážu používať. <sup>[1, 2]</sup></p>
<p>Od júna 2019 do decembra 2023 výskumníci zaznamenali 131 súhlasov. Jeden človek po odvolaní súhlasu prejavil záujem znova. Pri vstupnom posúdení nesplnilo kritériá 29 záujemcov a v 11 prípadoch záujemcovia súhlas odvolali. Do samotného porovnania sa tak dostalo 91 účastníkov. Pri randomizácii zohľadnili centrum a východiskovú aktivitu. Pridelenie do skupín bolo vopred utajené. Do skupiny so severskou chôdzou zaradili 45 ľudí, do kontrolnej 46. <sup>[1]</sup></p>
<p>Priemerný vek bol 61,9 roka, ženy tvorili 48 % súboru. Hemodialýzou sa liečilo 71 účastníkov, peritoneálnou dialýzou 20. V každej skupine žilo samostatne 39 ľudí. Pri úvahe o tom, či rovnaký program ponúknuť krehkému pacientovi odkázanému na každodennú pomoc, zaváži aj tento údaj. Samostatnosť pritom sama osebe nevylučuje krehkosť. <sup>[1]</sup></p>
<p>V publikovanom protokole výskumníci plánovali získať 90 až 150 účastníkov za 27 mesiacov. Prvých 90 súhlasov získali po zohľadnení prestávok počas pandémie za 28 mesiacov. Pri čítaní výsledku treba rozlíšiť dátum súhlasu od dátumu randomizácie. Za rovnaký čas nemuselo podmienky na zaradenie splniť 90 ľudí. <sup>[1, 2]</sup></p>
<p>V <a href="https://clinicaltrials.gov/study/NCT03787589" target="_blank" rel="noopener noreferrer">registri ClinicalTrials.gov</a> je pri hodnotení náboru uvedených 30 mesiacov. Pri dodržiavaní programu sa píše o meraní krokov počas roka, číselné hranice úspechu v tomto poli chýbajú. Na posúdenie, či autori splnili vlastné kritériá, máme preto presnejší podklad v publikovanom protokole. Zhoduje sa s metodikou uvedenou v publikácii s výsledkami štúdie. <sup>[1, 2]</sup></p>
<h2>Ako vznikol individuálny plán</h2>
<p>Všetci účastníci dostali krokomer. Kontrolnú skupinu výskumníci povzbudili, aby ostala fyzicky aktívna, bez osobitného poradenstva o cvičení. V druhej skupine vyškolení koordinátori naučili účastníkov používať palice na severskú chôdzu. Každý dostal písomný plán a zoznam krytých priestorov, kde by mohol chodiť za nepriaznivého počasia. Každé tri mesiace koordinátor prebral plán s účastníkom a lekár ho vystavil znova. <sup>[1]</sup></p>
<p>Východiskom bol priemer zo šiestich dní s najvyšším počtom krokov počas dvoch týždňov. Podľa neho účastníkov rozdelili do troch skupín. Pri menej ako 3 000 krokoch denne mali do konca tretieho mesiaca pridať 1 200 krokov, pri 3 000 až 5 000 krokoch ďalších 1 600 a pri viac ako 5 000 krokoch ďalších 2 000. Tento cieľ mali dosiahnuť aspoň tri dni v týždni. <sup>[1]</sup></p>
<p>Kto ho dosiahol, mal v nasledujúcich troch mesiacoch podľa pôvodnej skupiny pridať ešte 600, 800 alebo 1 000 krokov denne, opäť aspoň tri dni v týždni. Druhý polrok slúžil na udržanie dosiahnutej aktivity. Tieto prírastky patrili ku konkrétnemu výskumnému postupu. Z výsledkov nemožno určiť, aký prírastok by mal nefrológ odporučiť jednotlivému pacientovi. <sup>[1, 9]</sup></p>
<p>Výber šiestich najaktívnejších dní má dôsledky aj pre klinické čítanie výsledkov. Ak pacient pridá krátku prechádzku v dňoch, keď predtým takmer nevychádzal z domu, týždenný súčet krokov sa zvýši. Ak sa ani jeden z týchto dní nedostane medzi šesť najaktívnejších, ukazovateľ použitý v štúdii ostane rovnaký. Ide o vlastnosť výpočtu. Či sa takáto zmena u účastníkov skutočne udiala, z publikovaných priemerov nevieme. <sup>[1]</sup></p>
<h2>Koľkí prekročili 80 % cieľa a ako sa zmenil počet krokov</h2>
<p>Podľa protokolu malo viac ako 75 % randomizovaných účastníkov po vylúčení zomretých a transplantovaných dosiahnuť viac ako 80 % svojho cieľového počtu krokov v šiestom aj dvanástom mesiaci. V skupine so severskou chôdzou túto hranicu po troch mesiacoch prekročilo 24 %, po šiestich 31 % a po dvanástich 22 %. Autori pri týchto percentách neuvádzajú presné počty hodnotených a úspešných účastníkov v jednotlivých termínoch. Program teda nesplnil vopred stanovené kritérium dlhodobého dodržiavania plánu. <sup>[1, 2]</sup></p>
<p>Z týchto údajov sa nedá zistiť, koľko ľudí uspelo pri oboch návštevách. Nevieme ani to, ako ďaleko ostali ostatní od cieľa. Pacientovi, ktorý zostal tesne pod hranicou 80 %, aj pacientovi, ktorý prestal chodiť, prislúcha pri takomto hodnotení rovnaký výsledok. Hranicu 80 % zvolili autori na posúdenie uskutočniteľnosti. Klinický prínos konkrétneho počtu krokov ňou neurčili. <sup>[1, 2]</sup></p>
<p>Na porovnanie s bežnou starostlivosťou je podstatný samotný počet krokov. Skupina so severskou chôdzou začínala s nižším priemerom. Výskumníci pri porovnaní skupín použili analýzu kovariancie, v ktorej zohľadnili východiskový počet krokov. Po šiestich mesiacoch mali údaje od 35 ľudí z každej skupiny. Upravený rozdiel medzi skupinou so severskou chôdzou a kontrolnou skupinou bol mínus 351 krokov denne s 95 % intervalom spoľahlivosti od mínus 1 473 do 771 (p = 0,53). <sup>[1]</sup></p>
<p>Po roku bol upravený rozdiel mínus 511 krokov denne s 95 % intervalom spoľahlivosti od mínus 1 689 do 668 (p = 0,40). Interval pripúšťa aj zvýšenie aktivity pri severskej chôdzi, aj pomerne výrazný rozdiel v opačnom smere. Výsledok preto nedokazuje rovnocennosť oboch postupov. Podiely účastníkov, ktorí splnili plán, sa medzi skupinami porovnať nedali, keďže kontrolná skupina plán nedostala. <sup>[1]</sup></p>
<h2>Kto chýba pri ročnom meraní</h2>
<p>Na polročnej kontrole sa zúčastnilo 80 ľudí, na ročnej 73. Desiatim pri prvej a siedmim pri druhej kontrole chýbal záznam krokov. Počas sledovania ôsmi podstúpili transplantáciu obličky, siedmi zomreli a traja odstúpili ešte pred polročnou návštevou. Účasť na kontrole a dostupnosť merania teda treba počítať osobitne. <sup>[1]</sup></p>
<p>Po roku mali výskumníci priame meranie u 66 z 91 randomizovaných účastníkov, z toho u 34 v skupine so severskou chôdzou a u 32 v kontrolnej skupine. V tabuľke 3 ich je 36 a 37. Rozdiel vysvetľuje vopred naplánovaný postup. Ak mal účastník záznam po šiestich mesiacoch a chýbal mu po roku, do ročnej analýzy prevzali polročnú hodnotu. Takto doplnili sedem hodnôt. Priemery v tabuľke sa preto líšia od priemerov vypočítaných iba z ročných meraní. <sup>[1]</sup></p>
<p>Prenesením posledného merania sa do porovnania dostalo viac ľudí za cenu predpokladu, že ich aktivita ostala rovnaká. Práve pri prerušení programu pre zdravotné ťažkosti môže byť tento predpoklad sporný. Po transplantácii sa navyše mení samotná klinická situácia. Z údajov v článku sa nedá určiť, ktorú skupinu tento postup zvýhodnil. <sup>[1]</sup></p>
<p>Únavu autori posudzovali pomocou škály vitality v 36-položkovom dotazníku zdravotného stavu, merali silu stisku ruky a sledovali aj čas potrebný na päť postavení zo stoličky a kvalitu spánku. Hodnotitelia vedeli, do ktorej skupiny účastník patrí. Výsledky týchto doplňujúcich vyšetrení autori opísali bez štatistického porovnania skupín. Po roku mali napríklad skóre vitality od 34 ľudí v intervenčnej a od 27 v kontrolnej skupine. <sup>[1]</sup></p>
<p>Pri skúške vstávania záleží aj na tom, kto ju dokončil. Po roku sa päťkrát postavilo 21 z 35 hodnotených v skupine so severskou chôdzou a 19 z 29 v kontrolnej skupine. Čas potrebný na vykonanie celej úlohy možno uviesť iba u tých, ktorí ju zvládli. Ak by sme sledovali výlučne ich priemerný čas, stratili by sme informáciu o pacientoch, ktorí sa päťkrát postaviť nedokázali alebo skúšku odmietli. <sup>[1]</sup></p>
<h2>Prečo ostali palice doma</h2>
<p>Zo 38 účastníkov intervenčnej skupiny, ktorí dokončili ročné sledovanie, uviedli iba traja pri každom mesačnom zisťovaní, že palice použili. Piati ich podľa svojich odpovedí nepoužili ani raz. Odpoveď „áno“ za príslušný mesiac ešte nehovorí, ako často s nimi človek chodil. Krokomer zase zaznamenával aj chôdzu bez palíc. Samostatný účinok používania palíc preto z tejto štúdie nevyčítame. <sup>[1]</sup></p>
<p>Niektorým prekážalo počasie, iným zhoršená rovnováha. Ďalší sa s palicami na verejnosti necítili dobre. Jeden z praktických dôvodov možno pri plánovaní ľahko prehliadnuť. Ak má človek obe ruky zamestnané palicami, ťažko si pritom odnesie nákup. Medzi prekážkami cvičenia vôbec účastníci najčastejšie uvádzali únavu, bolesti svalov a nedostatok motivácie. <sup>[1]</sup></p>
<p>Počas pandémie sa zatvorili aj niektoré priestory, kde sa malo dať chodiť v zime. Centrá začínali s náborom postupne a v rovnakom čase sa do skupinových aktivít hlásilo málo ľudí. Výskumníci od pôvodne plánovanej podpory cez sociálne siete upustili a sprístupnili videá na domáce cvičenie. Niektorí účastníci v Ottawe by boli uvítali častejší kontakt s koordinátorom. Výstupný dotazník však vypĺňali iba v tomto centre. Prínos pravidelnejších stretnutí ostáva hypotézou. <sup>[1, 2]</sup></p>
<p>Počas roka zaznamenali u 43 % účastníkov pád, ktorý skúšajúci lekár vyhodnotil ako nesúvisiaci s intervenciou. Hospitalizovaných bolo 60 % účastníkov. Podľa autorov boli výsledky v oboch skupinách podobné. Pády zisťovali z denníkov a hospitalizácie overovali v zdravotnej dokumentácii aj rozhovorom. Pri takomto počte účastníkov by bolo predčasné uzavrieť, že palice pádom predchádzajú alebo že ich používanie je bezpečné pre každého. <sup>[1, 10]</sup></p>
<h2>Pri peritoneálnej dialýze merali prejdenú vzdialenosť</h2>
<p>V samostatnej randomizovanej štúdii severskej chôdze zaradili 24 pacientov liečených peritoneálnou dialýzou so sarkopéniou, s bolesťami pohybového aparátu alebo s oboma ťažkosťami. Priemerný vek bol 74 rokov. Trinásti mali chodiť s palicami 20 až 30 minút denne aspoň trikrát týždenne počas 12 týždňov. Jedenástim poskytovali bežnú starostlivosť. <sup>[5]</sup></p>
<p>Vzdialenosť prejdená za šesť minút sa v skupine so severskou chôdzou predĺžila priemerne o 33,1 m a v kontrolnej skupine o 4,9 m. Pri porovnaní zmien autori uvádzajú hraničný výsledok (p = 0,05). Interval spoľahlivosti rozdielu v abstrakte chýba. Pri takom malom súbore ostáva veľkosť možného prínosu neistá. <sup>[5]</sup></p>
<p>Podľa autorov dosiahla miera dodržiavania pokynov 96 %. Porovnať ju priamo s kanadskými 22 % by bolo zavádzajúce. V jednej štúdii išlo o časovo vymedzené prechádzky v priebehu 12 týždňov, v druhej o dosiahnutie určitého podielu z individuálne naplánovaného počtu krokov po roku. Z abstraktu menšej štúdie navyše nemožno zrekonštruovať presný výpočet uvádzaných 96 %. Rozdiel sa nedá pripísať dialyzačnej metóde. <sup>[1, 5]</sup></p>
<p>Podobný problém sa objavuje aj pri súhrnnom hodnotení literatúry. V mapujúcom prehľade 55 randomizovaných štúdií s 3 269 účastníkmi vychádzala priemerná miera dodržiavania programu na 76 %. Údaj však uviedlo iba 27 % prác a definície sa líšili. Z prehľadu sa nepodarilo spoľahlivo určiť, či dodržiavanie programu súvisí s typom cvičenia, jeho frekvenciou, miestom alebo dohľadom. Pre konkrétne stredisko je preto užitočnejšie vedieť, čo sa v danej práci považovalo za splnenie plánu, ako prevziať priemer z prác, ktoré tento údaj uviedli. <sup>[4]</sup></p>
<h2>Čo sa dá dosiahnuť tréningom počas hemodialýzy</h2>
<p>Cvičenie počas hemodialýzy umožňuje zaradiť tréning do času, ktorý pacient aj tak strávi v stredisku. Ani vtedy však samotná prítomnosť pacienta na dialýze nezaručí, že odcvičí plánovanú záťaž. V štúdii aeróbneho tréningu počas hemodialýzy dosiahla podľa autorov miera dodržiavania predpísaného cvičenia 18 %. Zo 379 randomizovaných účastníkov absolvovalo polročné hodnotenie 243, z nich 127 v skupine s cvičením a 116 pri bežnej starostlivosti. <sup>[6]</sup></p>
<p>Hlavným ukazovateľom bola zmena súhrnného skóre telesnej zložky kvality života. Rozdiel zmien medzi skupinami dosiahol 2,4 bodu v prospech cvičenia s 95 % intervalom spoľahlivosti od mínus 0,1 do 4,8 bodu (p = 0,055). Časť pacientov odstúpila a zdravotný stav ďalších neumožnil dokončiť všetky vyšetrenia. Odhad preto treba vzťahovať na program v podobe, v akej ho dokázali uskutočniť. <sup>[6]</sup></p>
<p>Iný výsledok priniesla veľká štúdia so skupinovou randomizáciou, v ktorej sa počas hemodialýzy kombinoval vytrvalostný a silový tréning. Z 1 211 randomizovaných účastníkov zahrnuli do hlavnej analýzy 917, z toho 446 v skupine s tréningom a 471 v skupine s bežnou starostlivosťou. Po roku bol rozdiel v zmene počtu postavení zo stoličky za 60 sekúnd v prospech tréningu 3,85 opakovania s 95 % intervalom spoľahlivosti od 2,22 do 5,48. Pri šesťminútovej chôdzi predstavoval rozdiel 37,5 m s 95 % intervalom spoľahlivosti od 14,7 do 60,4 m. Rozdiel v úmrtnosti sa nepreukázal. <sup>[7]</sup></p>
<p>Počet postavení za minútu, čas potrebný na päť postavení a subjektívne hodnotenie telesnej zložky kvality života zachytávajú rôzne stránky funkčného stavu. Líšila sa aj skladba tréningu a trvanie programov. Z týchto štúdií preto nemožno zostaviť poradie účinnosti domácej chôdze, aeróbneho cvičenia a kombinovaného tréningu počas dialýzy. Na taký záver by sme potrebovali ich priame porovnanie s rovnakým spôsobom hodnotenia. <sup>[1, 6, 7]</sup></p>
<p>Prehľad Cochrane zahŕňal 89 štúdií so 4 291 randomizovanými účastníkmi. Len sedem štúdií zahŕňalo aj pacientov liečených peritoneálnou dialýzou. V 19 štúdiách s 827 účastníkmi sa po dvoch až šiestich mesiacoch cvičenia predĺžila vzdialenosť prejdená za šesť minút oproti kontrole priemerne o 49,91 m s 95 % intervalom spoľahlivosti od 37,22 do 62,59 m. Istotu dôkazov autori hodnotili ako strednú. O vplyve na úmrtnosť a kardiovaskulárne príhody aj o bezpečnosti cvičenia pretrvávala neistota. <sup>[10]</sup></p>
<p>Podstatne menej vieme o únave, ktorá pacientovi často najviac prekáža. V systematickom prehľade o vplyve aeróbneho cvičenia na príznaky pri hemodialýze hodnotila únavu iba jedna z pätnástich štúdií. Aj podľa prehľadu Cochrane môže cvičenie únavu zmierniť, istota dôkazov je však nízka. Pacientovi, ktorý chce opäť zvládnuť popoludňajšiu prechádzku, preto nemožno na základe lepšieho výkonu v teste sľúbiť, že sa po návrate z dialýzy bude cítiť menej vyčerpaný. <sup>[8, 10]</sup></p>
<h2>Ako sa dohodnúť na cieli v dialyzačnom stredisku</h2>
<p>Britské odporúčanie pre pohybovú aktivitu pri chronickej chorobe obličiek, publikované v časopise v roku 2022, podporuje cvičenie u pacientov na hemodialýze, ak nemajú kontraindikácie. Ako týždenný cieľ uvádza 150 minút aktivity strednej intenzity alebo 75 minút vysokej intenzity, prípadne ich kombináciu. Započítať možno aktivitu počas dialýzy aj medzi dialýzami. Autori navrhujú, aby program viedli odborníci s príslušnou kvalifikáciou v oblasti pohybovej liečby alebo rehabilitácie chronicky chorých. Britská nefrologická spoločnosť zaradila dokument <a href="https://guidelines.ukkidney.org/guideline-category/under-review/" target="_blank" rel="noopener noreferrer">medzi odporúčania v revízii</a>. <sup>[9]</sup></p>
<p>V ambulancii sa môžeme s pacientom dohodnúť, čo by chcel po čase zvládnuť ľahšie. Ak chce pešo dôjsť na zastávku, pri kontrole má zmysel spýtať sa, či tam dôjde, koľkokrát musí zastať a ako sa po ceste cíti. Ak chce chodiť častejšie, môže pomôcť záznam dní, keď sa dostal von. Ak je cieľom zlepšiť výkon, možno za porovnateľných podmienok zopakovať funkčný test. Ide o klinickú interpretáciu rozdielov medzi sledovanými ukazovateľmi. Účinnosť takto vedeného rozhovoru kanadská štúdia neskúšala. <sup>[1, 5, 7, 9]</sup></p>
<p>Pri ďalšej návšteve je užitočné oddeliť ťažkosti s chôdzou od ťažkostí s používaním palíc. Pacient, ktorý palice nechal doma, mohol ďalej pravidelne chodiť. U iného sa medzitým zhoršila rovnováha alebo sa objavil vred na nohe. Obe situácie sa v jednoduchom zázname môžu prejaviť tým istým nesplneným cieľom. V druhom prípade má pred zvyšovaním záťaže prednosť nové klinické posúdenie. Rovnako po hospitalizácii treba najprv zistiť, čo pacient teraz zvládne a či je pôvodný plán ešte primeraný. <sup>[1, 9]</sup></p>
<p>U človeka s výrazne obmedzenou pohyblivosťou neposkytuje táto štúdia podklad na voľbu úvodnej záťaže. Pre pacientov po transplantácii ani pre ľudí s pokročilou chronickou chorobou obličiek pred začatím dialýzy z nej nemožno odvodiť cieľový počet krokov. Aj pri peritoneálnej dialýze máme zatiaľ z priameho porovnania severskej chôdze s bežnou starostlivosťou iba obmedzené údaje. <sup>[1, 2, 5]</sup></p>
<p>Otvorenou otázkou ostáva, ako pomôcť pacientovi, ktorý pre únavu nedokáže s chôdzou začať. V registrovanej štúdii <a href="https://clinicaltrials.gov/study/NCT07014111" target="_blank" rel="noopener noreferrer"><em>Fight Fatigue</em></a> výskumníci skúmajú, či je pre dospelých na strediskovej hemodialýze prijateľný a uskutočniteľný program spájajúci chôdzu s progresívnou svalovou relaxáciou. Samotná registrácia o účinku na únavu nič nehovorí.</p>
<p>Pri kontrole sa oplatí vrátiť aj k dôvodu, pre ktorý pacient s chôdzou začal. Ak dnes dôjde na zastávku bez prestávky, má preňho táto zmena vlastnú hodnotu. Z priemeru za šesť najaktívnejších dní ju nemusíme vôbec postrehnúť. <sup>[1, 3]</sup></p>
<h2>Literatúra</h2>
<ol>
<li><p><small><em>Rita Suri, Louise Moist, Charmaine E Lok, Elham Sabri, Lauren Elliott, Catherine M Clase, Deborah Zimmerman. A Randomized Exercise Feasibility Trial for Patients With Kidney Failure Treated With Maintenance Dialysis. Canadian Journal of Kidney Health and Disease. 2026, 13, 20543581261517550. <a href="https://doi.org/10.1177/20543581261517550" target="_blank" rel="noopener noreferrer">DOI 10.1177/20543581261517550</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/43214093/" target="_blank" rel="noopener noreferrer">PMID 43214093</a>, <a href="https://journals.sagepub.com/doi/10.1177/20543581261517550" target="_blank" rel="noopener noreferrer">vydavateľ</a>, <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13882195/" target="_blank" rel="noopener noreferrer">plný text</a>.</em></small></p></li>
<li><p><small><em>Rita S. Suri, Louise Moist, Charmaine Lok, Catherine M. Clase, Jennifer Harris, Robert D. Reid, Tim Ramsay, Deborah Zimmerman. A Simple Exercise Program for Patients With End-Stage Kidney Disease to Improve Strength and Quality of Life: Clinical Research Protocol. Canadian Journal of Kidney Health and Disease. 2023, 10, 20543581231205160. <a href="https://doi.org/10.1177/20543581231205160" target="_blank" rel="noopener noreferrer">DOI 10.1177/20543581231205160</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/37901358/" target="_blank" rel="noopener noreferrer">PMID 37901358</a>, <a href="https://journals.sagepub.com/doi/10.1177/20543581231205160" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p></li>
<li><p><small><em>Danielle Moorman, Rita Suri, Swapnil Hiremath, Januvi Jegatheswaran, Teerath Kumar, Ann Bugeja, Deborah Zimmerman. Benefits and Barriers to and Desired Outcomes with Exercise in Patients with ESKD. Clinical Journal of the American Society of Nephrology. 2019, 14(2), 268-276. <a href="https://doi.org/10.2215/cjn.09700818" target="_blank" rel="noopener noreferrer">DOI 10.2215/cjn.09700818</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/30696660/" target="_blank" rel="noopener noreferrer">PMID 30696660</a>, <a href="https://www.ovid.com/01277230-201902000-00016" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p></li>
<li><p><small><em>Malvika Agarwal, Jamie Alexiuk, Clara Bohm, Lindsey Sikora, Deborah Zimmerman. Factors Influencing Recruitment, Retention, and Adherence Rates in Exercise Interventions in ESKD: A Scoping Review. Kidney Medicine. 2025, 7(1), 100933. <a href="https://doi.org/10.1016/j.xkme.2024.100933" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.xkme.2024.100933</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/39810814/" target="_blank" rel="noopener noreferrer">PMID 39810814</a>, <a href="https://linkinghub.elsevier.com/retrieve/pii/S2590059524001444" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p></li>
<li><p><small><em>Rena Sumura Sonoda, Kiyotaka Uchiyama, Yuka Inaba, Chiaki Kasahara, Tomoki Sato, Ayaka Kaihara, Shohei Yamada, Shingo Urate, Mai Yanagi, Satoshi Kinugasa, Kiyokazu Tanaka, Junichi Kunoki, Yoshitaka Ishibashi. Efficacy of Nordic Walking in Improving Walking Ability in Patients on Peritoneal Dialysis: A Randomized Controlled Trial. Therapeutic Apheresis and Dialysis. 2026, 30(4), 502-510. <a href="https://doi.org/10.1002/1744-9987.70141" target="_blank" rel="noopener noreferrer">DOI 10.1002/1744-9987.70141</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/41936406/" target="_blank" rel="noopener noreferrer">PMID 41936406</a>, <a href="https://onlinelibrary.wiley.com/doi/10.1002/1744-9987.70141" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p></li>
<li><p><small><em>Sharlene A. Greenwood, Pelagia Koufaki, Jamie H. Macdonald, Sunil Bhandari, James O. Burton, Indranil Dasgupta, Kenneth Farrington, Ian Ford, Philip A. Kalra, Sharon Kean, Mick Kumwenda, Iain C. Macdougall, Claudia-Martina Messow, Sandip Mitra, Chante Reid, Alice C. Smith, Maarten W. Taal, Peter C. Thomson, David C. Wheeler, Claire White, Magdi Yaqoob, Thomas H. Mercer. Randomized Trial-PrEscription of intraDialytic exercise to improve quAlity of Life in Patients Receiving Hemodialysis. Kidney International Reports. 2021, 6(8), 2159-2170. <a href="https://doi.org/10.1016/j.ekir.2021.05.034" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2021.05.034</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/34386665/" target="_blank" rel="noopener noreferrer">PMID 34386665</a>, <a href="https://linkinghub.elsevier.com/retrieve/pii/S2468024921012171" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p></li>
<li><p><small><em>Kirsten Anding-Rost, Gero von Gersdorff, Pia von Korn, Gabriele Ihorst, Anika Josef, Margit Kaufmann, Maria Huber, Thomas Bär, Sven Zeißler, Stefan Höfling, Cornelia Breuer, Nadine Gärtner, Mark J. Haykowsky, Stefan Degenhardt, Christoph Wanner, Martin Halle. Exercise during Hemodialysis in Patients with Chronic Kidney Failure. NEJM Evidence. 2023, 2(9), EVIDoa2300057. <a href="https://doi.org/10.1056/evidoa2300057" target="_blank" rel="noopener noreferrer">DOI 10.1056/evidoa2300057</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/38320198/" target="_blank" rel="noopener noreferrer">PMID 38320198</a>, <a href="https://evidence.nejm.org/doi/10.1056/EVIDoa2300057" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p></li>
<li><p><small><em>Nicholas Hargrove, Nada El Tobgy, Olivia Zhou, Mark Pinder, Brittany Plant, Nicole Askin, Laura Bieber, David Collister, Reid Whitlock, Navdeep Tangri, Clara Bohm. Effect of Aerobic Exercise on Dialysis-Related Symptoms in Individuals Undergoing Maintenance Hemodialysis: A Systematic Review and Meta-Analysis of Clinical Trials. Clinical Journal of the American Society of Nephrology. 2021, 16(4), 560-574. <a href="https://doi.org/10.2215/cjn.15080920" target="_blank" rel="noopener noreferrer">DOI 10.2215/cjn.15080920</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/33766925/" target="_blank" rel="noopener noreferrer">PMID 33766925</a>, <a href="https://www.ovid.com/10.2215/CJN.15080920" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p></li>
<li><p><small><em>Luke A. Baker, Daniel S. March, Thomas J. Wilkinson, Roseanne E. Billany, Nicolette C. Bishop, Ellen M. Castle, Joseph Chilcot, Mark D. Davies, Matthew P. M. Graham-Brown, Sharlene A. Greenwood, Naushad A. Junglee, Archontissa M. Kanavaki, Courtney J. Lightfoot, Jamie H. Macdonald, Gabriella M. K. Rossetti, Alice C. Smith, James O. Burton. Clinical practice guideline exercise and lifestyle in chronic kidney disease. BMC Nephrology. 2022, 23(1), 75. <a href="https://doi.org/10.1186/s12882-021-02618-1" target="_blank" rel="noopener noreferrer">DOI 10.1186/s12882-021-02618-1</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/35193515/" target="_blank" rel="noopener noreferrer">PMID 35193515</a>, <a href="https://bmcnephrol.biomedcentral.com/articles/10.1186/s12882-021-02618-1" target="_blank" rel="noopener noreferrer">vydavateľ</a>, <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8862368/" target="_blank" rel="noopener noreferrer">plný text</a>.</em></small></p></li>
<li><p><small><em>Amelie Bernier-Jean, Nadim A Beruni, Nicola P Bondonno, Gabrielle Williams, Armando Teixeira-Pinto, Jonathan C Craig, Germaine Wong. Exercise training for adults undergoing maintenance dialysis. Cochrane Database of Systematic Reviews. 2022, 1, CD014653. <a href="https://doi.org/10.1002/14651858.cd014653" target="_blank" rel="noopener noreferrer">DOI 10.1002/14651858.cd014653</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/35018639/" target="_blank" rel="noopener noreferrer">PMID 35018639</a>, <a href="https://doi.wiley.com/10.1002/14651858.CD014653" target="_blank" rel="noopener noreferrer">vydavateľ</a>. Ako externú podporu autori uvádzajú štipendium austrálskej NHMRC z programu Postgraduate Scholarship Scheme (GNT1151246). <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8752366/#CD014653-sec-0125" target="_blank" rel="noopener noreferrer">Údaje o podpore</a>.</em></small></p></li>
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
    'log_prefix' => 'add_severska-chodza-pri-dialyze-pocet-krokov_article',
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
