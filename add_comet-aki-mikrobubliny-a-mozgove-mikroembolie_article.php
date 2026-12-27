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
    'title'        => 'Mikrobubliny v dialyzačnom okruhu a mikroembólie v mozgu pri zmene spôsobu dialýzy',
    'slug'         => 'comet-aki-mikrobubliny-a-mozgove-mikroembolie',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'V štúdii COMET-AKI po prechode na intermitentnú dialýzu ubudlo mikrobublín v návratovej vetve. Zmena počtu mikroembolických signálov v mozgových tepnách sa medzi skupinami štatisticky významne nelíšila. Neurologický prínos zmeny liečby zostáva neistý.',
    'content'      => <<<'HTML'
<p>Po prechode z kontinuálnej na intermitentnú náhradu funkcie obličiek počet mikrobublín v návratovej vetve mimotelového okruhu klesol. Pri pokračovaní v kontinuálnej liečbe stúpol. Keď však výskumníci v štúdii <em>COMET-AKI</em> porovnali, ako sa v oboch skupinách zmenil počet mikroembolických signálov v mozgovom riečisku, štatisticky významný rozdiel nezistili. Odhad bol natoľko nepresný, že pripúšťa aj značný rozdiel medzi metódami v oboch smeroch. [1]</p>
<p>Keď nefrológ s intenzivistom zvažujú prechod na intermitentnú hemodialýzu, samotný počet mikrobublín v návratovej vetve im nepovie, o koľko sa zmení počet mikroembolov v mozgových tepnách. Otvorené zostáva aj to, či by takáto zmena liečby prospela pacientovi po neurologickej stránke. [1, 2, 7, 8]</p>
<figure><img src="img/comet-aki-mikrobubliny-a-mozgove-mikroembolie.png" alt="Priehľadné mikrobubliny v modrom a červenom prúde kvapaliny ilustrujú ich sledovanie v návratovej vetve dialyzačného okruhu." width="1600" height="1000"><figcaption>Ilustračná scéna znázorňuje mikrobubliny rôznej veľkosti v prúde kvapaliny. V štúdii COMET-AKI ich zaznamenávali v návratovej vetve mimotelového okruhu.</figcaption></figure>
<h2>Kedy sa rozhodovalo o zmene liečby</h2>
<p>Pri akútnom poškodení obličiek môže byť potrebné rozhodnúť o spôsobe dialýzy počas jednej hospitalizácie viackrát. Prvý raz treba rozhodnúť, ako začať liečbu. Neskôr sa môže obehový stav pacienta zlepšiť natoľko, že tím začne uvažovať o intermitentnej hemodialýze, hoci funkcia obličiek sa ešte neobnovila v dostatočnej miere. Práve na toto druhé rozhodnutie sa zamerali Gabor Erdoes a spolupracovníci. [1, 12, 14]</p>
<p>Do prospektívnej randomizovanej štúdie v jednom centre zaradili kriticky chorých pacientov s akútnym poškodením obličiek, ktorí už potrebovali kontinuálnu náhradu funkcie obličiek. Podľa protokolu mal ošetrujúci intenzivista najprv posúdiť, či klinický stav pacienta dovoľuje prechod na intermitentnú liečbu. Až potom prichádzala do úvahy randomizácia. Pacient, u ktorého lekár pre obehovú nestabilitu takýto prechod nepovažoval za možný, teda nepatril do plánovanej populácie. [1, 12]</p>
<p>Pri prvom meraní dostávali všetci kontinuálnu liečbu. Jedna skupina v nej pokračovala aj počas druhého merania. V druhej skupine výskumníci meranie zopakovali počas prvého intermitentného výkonu po prestávke bez náhrady funkcie obličiek. V protokole počítali s dvanásťhodinovou prestávkou, aby pri ďalšom meraní čo najmenej zavážili prípadné mikroemboly z predchádzajúceho výkonu. Abstrakt výsledkovej práce potvrdzuje prestávku, jej skutočné trvanie u jednotlivých pacientov neuvádza. [1, 12]</p>
<p>Porovnávali sa teda dva liečebné postupy. K jednému patrilo aj prerušenie liečby a začatie nového výkonu. Účinok samotnej zmeny prietoku krvi sa z takéhoto porovnania nedá oddeliť od účinku prestávky, použitého okruhu ani ostatných rozdielov v predpise liečby. To je podstatné najmä pri hľadaní mechanizmu, ktorý by vysvetlil rozdiel v počte mikrobublín. [1, 12]</p>
<h2>Čo sa meralo v návratovej vetve a čo v mozgovej tepne</h2>
<p>V návratovej vetve možno ultrazvukovým detektorom zaznamenať mikrobubliny ešte pred návratom krvi do žilového riečiska pacienta. Protokol <em>COMET-AKI</em> predpokladal súbežné sledovanie oboch stredných mozgových tepien transkraniálnou dopplerovskou ultrasonografiou. Pri tomto vyšetrení sa v dopplerovskom spektre vyhľadávajú krátke signály vysokej intenzity, ktoré môžu zodpovedať prechodu mikroembolov. [2, 12]</p>
<p>Kým sa bublina z návratovej vetvy dostane do mozgovej tepny, musí sa zo žilového riečiska dostať na tepnovú stranu obehu. Jedným z možných vysvetlení nálezu na tepnovej strane je prechod pľúcnym riečiskom. Pri pravoľavom skrate môže krv časť pľúcneho riečiska obísť. Samotný záznam signálu v mozgovej tepne neprezrádza, ktorou cestou sa tam embolus dostal. [2, 7, 8, 12]</p>
<p>Ďalšou neistotou je zloženie embolu. V protokole sa počítalo s automatickým rozlíšením plynných a pevných častíc. Už v predchádzajúcej práci však autori upozorňovali na ťažkosti pri tejto klasifikácii. Ak primárny ukazovateľ zahŕňa celkový počet mozgových mikroembolov, nemôžeme každý z nich stotožniť so vzduchovou bublinou, ktorú do obehu priniesla krv z dialyzačného okruhu. [1, 2, 12]</p>
<p>Ani pri dokonalej klasifikácii by počet signálov nevyjadroval objem plynu. Dve rovnako početné skupiny bublín môžu mať odlišné rozdelenie podľa veľkosti. Pri porovnávaní publikovaných počtov preto treba poznať aj rozsah priemerov, ktoré prístroj dokázal zachytiť. V jednej klinickej štúdii detektor zachytával bubliny s priemerom od 2,5 do 50 µm, v druhej od 20 do 500 µm. Iba časť meraného rozsahu sa prekrývala. [4, 6]</p>
<h2>Ako dlho pacienta sledujeme</h2>
<p>Polhodinové meranie umožňuje porovnať rovnako dlhé úseky dvoch výkonov. Pri kontinuálnej liečbe však vyšetrenie zachytáva iba krátky úsek oveľa dlhšej expozície. Aj pri intermitentnej hemodialýze môže záležať na tom, či začneme merať pri napojení pacienta alebo až počas ustáleného priebehu výkonu. Vynásobiť počet signálov za pol hodiny počtom takýchto úsekov za deň by bolo oprávnené iba pri dostatočne rovnomernom výskyte signálov. Takýto predpoklad výsledkový abstrakt nedokladá. [1, 3, 4, 12]</p>
<p>Pre klinickú interpretáciu by preto popri porovnaní rovnako dlhých úsekov malo význam aj meranie počas celého výkonu a údaj o skutočnom čase liečby za deň. Až vtedy by sa dalo rozlíšiť, či pacient absolvoval krátky výkon s častejším výskytom signálov alebo bol menšiemu počtu signálov za minútu vystavený oveľa dlhšie. [1, 12]</p>
<h2>Rozdiel medzi zmenami v oboch skupinách</h2>
<p>Autori analyzovali údaje 38 pacientov. V kontinuálnej liečbe pokračovalo 24 a na intermitentnú prešlo 14. Pri čítaní výsledku treba rozlíšiť počet signálov pri jednom vyšetrení, zmenu oproti prvému vyšetreniu a rozdiel týchto zmien medzi skupinami. Autori v abstrakte výsledkovej práce uvádzajú posledný z týchto údajov. [1]</p>
<p>Pri hodnotení celkového počtu mozgových mikroembolov bol medián rozdielu zmien medzi skupinami -216 udalostí za 30 minút. Hranice 95 % intervalu spoľahlivosti boli -919 a 246 udalostí (p = 0,79). Záporný bodový odhad teda nemožno čítať ako preukázaný pokles o 216 mikroembolov u pacienta po zmene liečby. Interval zahŕňa nulu a na oboch stranách od nej aj hodnoty, pri ktorých by sa počty signálov medzi skupinami značne líšili. [1]</p>
<p>Pri mikrobublinách v návratovej vetve bol rozdiel medzi skupinami -36 975 udalostí (95 % interval spoľahlivosti od -63 621 do -15 899, p &lt; 0,001). Tento sekundárny výsledok vyjadruje rozdiel medzi poklesom počtu mikrobublín po prechode na intermitentnú liečbu a vzostupom pri pokračovaní v kontinuálnej liečbe. Z abstraktu nemožno určiť, aká časť rozdielu pripadá na zmenu v tej či onej skupine. [1]</p>
<p>Podielom oboch odhadov by sme nezistili, aké percento bublín prešlo pľúcami. V čitateli aj v menovateli by boli rozdiely zmien medzi skupinami a navyše by išlo o dva odlišné druhy signálov. Na posúdenie vzťahu medzi meraniami by bolo užitočné vedieť, či práve u pacientov s najväčším poklesom počtu bublín v okruhu klesol aj počet signálov v mozgových tepnách. Protokol predpokladal analýzu vzťahu medzi počtom mikrobublín a počtom mozgových mikroembolov. V abstrakte výsledkovej práce tento údaj chýba. [1, 12]</p>
<p>Rovnako opatrne treba čítať údaj o úmrtiach do 30 dní a o trvaní pobytu na jednotke intenzívnej starostlivosti. Autori pri oboch sekundárnych ukazovateľoch uvádzajú, že nezistili štatisticky významný rozdiel. Bez počtov úmrtí v jednotlivých ramenách a bez intervalov spoľahlivosti nemožno posúdiť, aký veľký rozdiel v riziku ešte pripúšťajú ich údaje. Z takejto analýzy nemožno vyvodiť rovnocennú bezpečnosť oboch postupov. [1]</p>
<h2>Protokol, register a výsledková práca</h2>
<p>Pôvodný výpočet veľkosti súboru vychádzal z potreby analyzovať 58 pacientov, po 29 v každej skupine. S rezervou na straty plánovali autori zaradiť 66 osôb. Rovnaký počet zaradených uvádza register ClinicalTrials.gov. Ani v jednom ramene však počet analyzovaných pacientov nedosiahol plánovaných 29. Osobitne málo ich zostalo v skupine s intermitentnou liečbou. [1, 12, 13]</p>
<p>Rozdiel medzi počtom zaradených a analyzovaných osôb ešte nehovorí, koľko pacientov vypadlo po randomizácii. Na to treba poznať počty v jednotlivých krokoch od zaradenia cez pridelenie liečby po získanie hodnotiteľného páru meraní. Ak by napríklad pravdepodobnosť získania druhého záznamu súvisela s obehovým stavom pacienta a líšila sa podľa pridelenej liečby, mohlo by to skresliť porovnanie. Z dostupných údajov nemožno zistiť, či k tomu došlo. [1, 12, 13]</p>
<p>V registri sa ako dôvod predčasného ukončenia uvádza <em>futility</em>, teda malá pravdepodobnosť, že by sa pokračovaním v štúdii dosiahol jej cieľ. Autori výsledkovej práce v abstrakte uvádzajú technické dôvody. Oficiálny názov v registri hovorí o multicentrickej štúdii, kým výsledková práca opisuje skúsenosť jedného centra. Z týchto záznamov sa nedá spoľahlivo rekonštruovať priebeh náboru ani rozhodovanie o ukončení štúdie. [1, 13]</p>
<p>Rozdiel je aj v definícii primárneho výsledku. Podľa protokolu mali autori porovnať priemerné celkové počty mozgových mikroembolov po randomizácii pomocou analýzy kovariancie. Zmenu oproti východisku zaradili medzi sekundárne ukazovatele. Abstrakt výsledkovej práce označuje za primárne porovnanie zmien a uvádza medián. Priemer a medián sa môžu podstatne líšiť, najmä ak má niekoľko pacientov mimoriadne vysoký počet signálov. [1, 12]</p>
<p>Aj v registri je primárnym ukazovateľom mikroembolická záťaž mozgu meraná transkraniálnou dopplerovskou ultrasonografiou. Opis v registri však nie je natoľko podrobný, aby vyriešil rozdiel medzi publikovaným plánom a výsledkovým abstraktom. Bez úplnej metodiky a prípadných dodatkov k plánu nemožno určiť, kedy a prečo sa spôsob vyhodnotenia zmenil. Výsledok má preto predovšetkým prieskumnú hodnotu. [1, 12, 13]</p>
<h2>Prečo sa predchádzajúce nálezy rozchádzajú</h2>
<p>V observačnej pilotnej štúdii vyšetrili Erdoes a spolupracovníci 20 kriticky chorých počas kontinuálnej venovenóznej hemodialýzy aj počas prestávky v liečbe. V oboch stredných mozgových tepnách zaznamenávali počas 30 minút signály, ktoré následne klasifikovali podľa predpokladaného zloženia embolu. Medián počtu signálov hodnotených ako prejav prechodu plynných mikroembolov sa zvýšil z hodnoty 67,5 mimo výkonu na 344,5 počas liečby (p &lt; 0,001). [2]</p>
<p>V štúdii <em>COMET-AKI</em> dostávali pri druhom meraní obe skupiny aktívnu liečbu. Aj keby obe metódy zvyšovali počet signálov oproti obdobiu bez dialýzy približne rovnako, pri ich vzájomnom porovnaní by sme rozdiel nemuseli zachytiť. Navyše pilotná práca osobitne hodnotila plynné mikroemboly. V dostupnej literatúre sa nepodarilo nájsť nezávislú štúdiu, ktorá by pri rovnakom prechode medzi metódami hodnotila ten istý mozgový ukazovateľ. [1, 2]</p>
<p>Iný pohľad ponúkajú práce u pacientov v chronickom dialyzačnom programe. Forsberg a spolupracovníci vyšetrili 54 pacientov pred hemodialýzou a počas nej. V spoločnej krčnici sa medián počtu mikroembolických signálov za päť minút zvýšil z jedného na dva (p = 0,008). Nález podporuje možnosť, že sa počas dialýzy mení aj počet signálov na tepnovej strane obehu. O poškodení mozgového tkaniva tento údaj sám osebe nevypovedá. [7]</p>
<p>George a spolupracovníci sledovali 51 pacientov liečených hemodialýzou a 29 pacientov liečených peritoneálnou dialýzou. U 12 z prvej a u piatich z druhej skupiny zistili priechodné oválne okienko. Počas hemodialýzy pribudli mikroembolické signály v odvodnej žile artériovenóznej fistuly. V strednej mozgovej tepne nezachytili mikroembolické signály ani u pacientov s priechodným oválnym okienkom. [8]</p>
<p>Spoločná krčnica a stredná mozgová tepna predstavujú dve odlišné miesta merania. Z nálezu v spoločnej krčnici nevieme určiť, koľko častíc pokračovalo do sledovanej vnútrolebkovej tepny. Ak v nej počas vyšetrenia žiadnu nezachytíme, zostáva otvorené, čo sa dialo v ostatných vetvách a mimo času merania. Rozdiel medzi oboma prácami preto nemožno vysvetliť iba prítomnosťou alebo neprítomnosťou srdcového skratu. [7, 8]</p>
<h2>Čo možno ovplyvniť v mimotelovom okruhu</h2>
<p>V jednej zo starších prác vyšetrili Rollé a spolupracovníci podkľúčovú žilu za artériovenóznou fistulou u 25 pacientov. Mikroembolické signály zachytili na začiatku aj na konci hemodialýzy. Keď v laboratórnom modeli postupovali pozdĺž krvnej linky, pred krvnou pumpou signály nezaznamenali. Za pumpou ich už zachytili a prítomné boli aj za lapačom vzduchu. V tomto usporiadaní teda mohli miesto vzniku signálov ohraničiť presnejšie než pri vyšetrení samotnej žily. [3]</p>
<p>Per Jonsson a Bernd Georg Stegmayr merali mikrobubliny pri 20 výkonoch u 17 pacientov. Vyšetrovali úsek za cievnym prístupom, pred dialyzátorom, za ním a za venóznou komôrkou. Mikrobubliny zachytili na všetkých štyroch miestach. Počas žiadneho zo sledovaných výkonov sa nespustil vzduchový alarm. Neprítomnosť alarmu teda pri použitých prístrojoch nevylučovala prítomnosť bublín v rozsahu citlivosti výskumného detektora. [4]</p>
<p>Porovnať účinnosť dvoch venóznych komôrok iba podľa počtu bublín na výstupe môže byť zavádzajúce. Do jednej z nich už na vstupe môže prichádzať podstatne viac bublín. Výhodou párového merania pred komôrkou a za ňou je možnosť vyjadriť zmenu vo vzťahu k vstupnému počtu. Aj potom záleží na prietoku. V recirkulačnom modeli s roztokom napodobňujúcim viskozitu krvi sa výsledky pri prietokoch 200 a 300 ml/min líšili aj pri tej istej komôrke. [5, 6]</p>
<p>V randomizovanej skríženej štúdii absolvovalo 20 pacientov spolu 80 výkonov. Pri hemodialýze autori vyhodnotili zmenu počtu mikrobublín medzi vstupom do komôrky a výstupom z nej podľa veľkostných skupín bublín. Medián poklesu bol pri komôrke Fresenius 5008 39 % a pri komôrke Emboless 76 % (p &lt; 0,001). Ide o účinnosť odstránenia mikrobublín v meranom rozsahu. Z výsledku nemožno odvodiť podobne veľký pokles rizika cievnej mozgovej príhody. Všetci traja autori uviedli, že sú akcionármi spoločnosti Embody AB, ktorá vznikla v súvislosti s hodnotením patentovanej komôrky. [6]</p>
<p>Pri úvahách o zmene spotrebného materiálu by som preto oddelil dve otázky. Na porovnanie technických vlastností komôrok má význam merať vstupný a výstupný počet pri porovnateľnom prietoku a v rovnakom rozsahu veľkostí. Ak má byť dôvodom zmeny prevencia neurologických komplikácií, potrebujeme aj údaje o týchto komplikáciách. Ani veľký rozdiel v účinnosti zachytávania bublín nám nepovie, koľkým pacientom by zmena prospela. [1, 5, 6, 8]</p>
<p>V registri ClinicalTrials.gov je aj plán skríženej štúdie, v ktorej sa má pri príprave okruhu na kontinuálnu liečbu porovnať bežné odvzdušnenie s odstránením mikrobublín pod ultrazvukovou kontrolou. Hlavnými ukazovateľmi sú životnosť filtra a uskutočniteľnosť postupu. Posledná aktualizácia z júna 2025 ešte uvádzala, že nábor sa nezačal. Z tohto záznamu sa nedá zistiť, či sa štúdia uskutočnila. [15]</p>
<h2>Voľba metódy pri akútnom poškodení obličiek</h2>
<p>V odporúčaniach iniciatívy <em>Kidney Disease: Improving Global Outcomes</em> (KDIGO) z roku 2012 sa kontinuálna a intermitentná náhrada funkcie obličiek navzájom dopĺňajú. Pri obehovej nestabilite sa pracovná skupina prikláňa ku kontinuálnej liečbe. Rovnako ju uprednostňuje pri akútnom poškodení mozgu alebo pri inej príčine zvýšeného vnútrolebkového tlaku či generalizovaného edému mozgu. Obe odporúčania majú stupeň 2B. Aktualizácia usmernenia po verejnom pripomienkovaní je podľa KDIGO ešte v príprave. [14]</p>
<p>Pri poškodení mozgu môže pokles artériového tlaku počas dialýzy ohroziť perfúziu mozgu. Rýchle odstránenie rozpustených látok môže zasa viesť k osmotickým presunom vody do buniek a zhoršiť edém mozgu. Práve možnosť pomalšie odstraňovať tekutinu a rozpustené látky je súčasťou zdôvodnenia voľby kontinuálnej liečby. Počet mikrobublín v návratovej vetve neposkytuje informáciu o tolerancii ultrafiltrácie ani o zmenách vnútrolebkového tlaku. [1, 14]</p>
<p>Ani porovnanie výskytu hypotenzie medzi metódami nie je jednoduché. Autori systematického prehľadu hodnotili 12 randomizovaných štúdií s 1 419 pacientmi. Výskyt hypotenzných epizód sa pohyboval od 5 do 60 %. Definície obehovej nestability a spôsoby merania sa líšili natoľko, že autori výsledky nemohli spojiť do metaanalýzy. Toto rozpätie nemožno použiť ako odhad rizika pri prechode konkrétneho pacienta na intermitentnú liečbu. [10]</p>
<p>Sieťová metaanalýza z roku 2021 zahŕňala pri porovnaní viacerých metód spolu 30 randomizovaných štúdií s 3 774 účastníkmi. Pri kontinuálnej liečbe v porovnaní s intermitentnou hemodialýzou bolo relatívne riziko úmrtia 1,04 (95 % interval spoľahlivosti od 0,93 do 1,18). Istota dôkazov bola nízka. Ak štúdia uvádzala viac časových údajov, autori uprednostnili nemocničnú mortalitu alebo údaj najbližší k 30. dňu. [9]</p>
<h2>Čo k rozhodovaniu pridala štúdia ICRAKI</h2>
<p>V novšej otvorenej multicentrickej štúdii <em>ICRAKI</em> sa rozhodovalo o prvej metóde náhrady funkcie obličiek. Autori skúmali, či intermitentná hemodialýza nie je oproti kontinuálnej liečbe horšia o viac ako vopred určenú hranicu. Autori randomizovali 554 pacientov. Intermitentnú hemodialýzu pridelili 272 pacientom a kontinuálnu liečbu 282 pacientom. Do hlavnej analýzy zahrnuli 535 pacientov. Primárny kombinovaný ukazovateľ zahŕňal úmrtie, závislosť od náhrady funkcie obličiek alebo vzostup koncentrácie kreatinínu v sére o viac ako 25 % oproti východiskovej hodnote do 90 dní. [11]</p>
<p>Tento výsledok zaznamenali u 203 z 260 pacientov (78,1 %) pri začatí intermitentnou hemodialýzou a u 197 z 275 (71,6 %) pri začatí kontinuálnou liečbou. Upravený absolútny rozdiel dosiahol 6,28 percentuálneho bodu (95 % interval spoľahlivosti od -1,22 do 13,79). Noninferioritu intermitentnej hemodialýzy sa nepodarilo preukázať. [11]</p>
<p>Do 90 dní zomrelo v intermitentnej skupine 164 pacientov (63,1 %) a v kontinuálnej 147 (53,5 %). Pomer hazardov úmrtia pri intermitentnej oproti kontinuálnej liečbe bol 1,30 (95 % interval spoľahlivosti od 1,04 do 1,63). Štúdiu predčasne ukončili, pretože priebežné analýzy opakovane poukazovali na vyššiu mortalitu pri intermitentnej hemodialýze. Mortalita bola jednou zo zložiek primárneho ukazovateľa. Jej samostatný výsledok treba odlíšiť od výsledku skúšky noninferiority. [11]</p>
<p>Staršia metaanalýza túto štúdiu ešte nemohla zahrnúť. Líši sa aj časový horizont a pri porovnávaní čísel si treba všimnúť opačné poradie metód. V metaanalýze sa riziko vzťahuje na kontinuálnu liečbu oproti intermitentnej, v štúdii <em>ICRAKI</em> sa hazard úmrtia vzťahuje na intermitentnú liečbu oproti kontinuálnej. Navyše pomer hazardov a pomer rizík vyjadrujú odlišné veličiny. [9, 11]</p>
<p>Pre pacienta, ktorý už niekoľko dní dostáva kontinuálnu liečbu a jeho stav dovoľuje prechod na intermitentnú hemodialýzu, nemáme z <em>ICRAKI</em> priamy odhad rizika tejto zmeny. Rovnako by bolo chybou vysvetľovať rozdiel v mortalite medzi úvodnými metódami počtom mikrobublín nameraným v inej štúdii počas neskoršej fázy liečby. [1, 11, 12]</p>
<h2>Čo by malo zavážiť pri lôžku pacienta</h2>
<p>Pri spoločnej vizite by som rozhodnutie o ďalšom výkone začal bilanciou tekutín a posúdením, aký objem treba odstrániť a za aký čas to pacient pri súčasnom obehovom stave pravdepodobne zvládne. Pri akútnom poškodení mozgu by som osobitne zvažoval riziko poklesu perfúzneho tlaku a rýchlych osmotických zmien. Ide o klinickú interpretáciu odporúčaní KDIGO. Podľa samotného počtu mikrobublín v návratovej vetve by som spôsob dialýzy nemenil. [1, 10, 14]</p>
<p>U pacienta po cievnej mozgovej príhode by bola extrapolácia zvlášť neistá. Medzi vylučovacie kritériá podľa protokolu patrili známe cerebrovaskulárne ochorenie, chronická fibrilácia predsiení aj chýbajúce obojstranné akustické okno cez spánkovú kosť. Protokol vylučoval aj pacientov na chronickej hemodialýze a pri chronickej chorobe obličiek uvádzal hranicu kreatinínu v sére nad 3 mg/dl. Register uvádza chronickú chorobu obličiek všeobecnejšie. Ani z jedného záznamu nemožno odvodiť samostatný odhad pre krehkých pacientov, príjemcov transplantovanej obličky či pacientov s pokročilou chronickou chorobou obličiek. [1, 12, 13]</p>
<p>Z pôvodného protokolu zostáva pre klinickú prax najzaujímavejšie prepojenie dopplerovských meraní s magnetickou rezonanciou mozgu a s vyšetrením kognitívnych funkcií. Autori plánovali sledovanie aj po šiestich a dvanástich mesiacoch. V dostupnom abstrakte výsledkovej práce tieto údaje nie sú. Nevieme teda, či pacienti s väčším počtom signálov mali aj viac nových ischemických lézií a či sa u nich neskôr zhoršili kognitívne funkcie. [1, 12]</p>
<p>Ak sa pri porovnateľných podmienkach zachytí v jednej venóznej komôrke väčší podiel mikrobublín ako v druhej, vieme posúdiť jej technickú účinnosť. Na rozhodnutie, či pre ochranu mozgu zmeniť pacientovi spôsob dialýzy, potrebujeme vedieť, čo sa po takejto zmene stane s jeho neurologickým stavom. Túto otázku štúdia <em>COMET-AKI</em> zatiaľ necháva otvorenú. [1, 6, 12]</p>
<h2>Literatúra</h2>
<p><small><em>1. Gabor Erdoes, Swen Mühlematter, Markus Huber, Beatrice Kobel, Monika P Stucki, Joerg C Schefold, Dominik E Uehlinger. Cerebral microembolic load during continuous versus intermittent renal replacement therapy in critically ill patients with acute kidney injury (COMET-AKI). Journal of Nephrology. 2026, 39(9), 1861 až 1869. <a href="https://doi.org/10.1093/joneph/aajag187" target="_blank" rel="noopener noreferrer">DOI 10.1093/joneph/aajag187</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42837307/" target="_blank" rel="noopener noreferrer">PubMed 42837307</a> · <a href="https://academic.oup.com/joneph/article/39/9/1861/8869139" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>2. Gabor Erdoes, Clemens Kietaibl, Stefan Boehme, Roman Ullrich, Klaus Markstaller, Balthasar Eberle, Klaus U. Klein. Cerebral Gaseous Microemboli are Detectable During Continuous Venovenous Hemodialysis in Critically Ill Patients: An Observational Pilot Study. Journal of Neurosurgical Anesthesiology. 2017, 29(3), 236 až 242. <a href="https://doi.org/10.1097/ana.0000000000000296" target="_blank" rel="noopener noreferrer">DOI 10.1097/ana.0000000000000296</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/26998647/" target="_blank" rel="noopener noreferrer">PubMed 26998647</a> · <a href="https://journals.lww.com/00008506-201707000-00005" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>3. Florence Rollé, Josette Pengloan, Mohamed Abazza, Jean Michel Halimi, Michel Laskar, Léandre Pourcelot, François Tranquart. Identification of microemboli during haemodialysis using Doppler ultrasound. Nephrology Dialysis Transplantation. 2000, 15(9), 1420 až 1424. <a href="https://doi.org/10.1093/ndt/15.9.1420" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/15.9.1420</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/10978401/" target="_blank" rel="noopener noreferrer">PubMed 10978401</a> · <a href="https://academic.oup.com/ndt/article/15/9/1420/1874239" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>4. Per Jonsson, Bernd Georg Stegmayr. Contamination of microbubbles of air may occur at all investigated measurement points during hemodialysis. The International Journal of Artificial Organs. 2025, 48(5), 310 až 317. <a href="https://doi.org/10.1177/03913988251334953" target="_blank" rel="noopener noreferrer">DOI 10.1177/03913988251334953</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40320670/" target="_blank" rel="noopener noreferrer">PubMed 40320670</a> · <a href="https://journals.sagepub.com/doi/10.1177/03913988251334953" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>5. Per Jonsson, Christofer Stegmayr, Bernd Stegmayr, Ulf Forsberg. Venous chambers in clinical use for hemodialysis have limited capacity to eliminate microbubbles from entering the return bloodline: An in vitro study. Artificial Organs. 2023, 47(6), 961 až 970. <a href="https://doi.org/10.1111/aor.14495" target="_blank" rel="noopener noreferrer">DOI 10.1111/aor.14495</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36594759/" target="_blank" rel="noopener noreferrer">PubMed 36594759</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/aor.14495" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>6. Ulf Forsberg, Per Jonsson, Bernd Stegmayr. The Emboless® venous chamber efficiently reduces air bubbles: a randomized study of chronic hemodialysis patients. Clinical Kidney Journal. 2024, 17(11), sfae323. <a href="https://doi.org/10.1093/ckj/sfae323" target="_blank" rel="noopener noreferrer">DOI 10.1093/ckj/sfae323</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39574541/" target="_blank" rel="noopener noreferrer">PubMed 39574541</a> · <a href="https://academic.oup.com/ckj/article/doi/10.1093/ckj/sfae323/7840433" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>7. Ulf Forsberg, Per Jonsson, Christofer Stegmayr, Bernd Stegmayr. Microemboli, developed during haemodialysis, pass the lung barrier and may cause ischaemic lesions in organs such as the brain. Nephrology Dialysis Transplantation. 2010, 25(8), 2691 až 2695. <a href="https://doi.org/10.1093/ndt/gfq116" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfq116</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/20305135/" target="_blank" rel="noopener noreferrer">PubMed 20305135</a> · <a href="https://academic.oup.com/ndt/article-lookup/doi/10.1093/ndt/gfq116" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>8. Sudhakar George, Stephen Holt, David Hildick-Smith. Patent foramen ovale, dialysis and microembolization. Nephrology. 2012, 17(6), 569 až 574. <a href="https://doi.org/10.1111/j.1440-1797.2012.01608.x" target="_blank" rel="noopener noreferrer">DOI 10.1111/j.1440-1797.2012.01608.x</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/22487266/" target="_blank" rel="noopener noreferrer">PubMed 22487266</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/j.1440-1797.2012.01608.x" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>9. Zhikang Ye, Ying Wang, Long Ge, Gordon H. Guyatt, David Collister, Waleed Alhazzani, Sean M. Bagshaw, Emilie P. Belley-Cote, Fang Fang, Liangying Hou, Philipp Kolb, Francois Lamontagne, Simon Oczkowski, Lonnie Pyne, Christian Rabbat, Matt Scaum, Borna Tadayon Najafabadi, Wimonchat Tangamornsuksan, Ron Wald, Qi Wang, Michael Walsh, Liang Yao, Linan Zeng, Abdullah Mohammed Algarni, Rachel J. Couban, Paul Elias Alexander, Bram Rochwerg. Comparing Renal Replacement Therapy Modalities in Critically Ill Patients With Acute Kidney Injury: A Systematic Review and Network Meta-Analysis. Critical Care Explorations. 2021, 3(5), e0399. <a href="https://doi.org/10.1097/cce.0000000000000399" target="_blank" rel="noopener noreferrer">DOI 10.1097/cce.0000000000000399</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34079944/" target="_blank" rel="noopener noreferrer">PubMed 34079944</a> · <a href="https://journals.lww.com/10.1097/CCE.0000000000000399" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>10. Diana Silva Russo, Claudia Severgnini Eugenio, Illan George Balestrin, Clarissa Garcia Rodrigues, Regis Goular Rosa, Cassiano Teixeira, Yvelynne P. Kelly, Silvia Regina Rios Vieira. Comparison of hemodynamic instability among continuous, intermittent and hybrid renal replacement therapy in acute kidney injury: A systematic review of randomized clinical trials. Journal of Critical Care. 2022, 69, 153998. <a href="https://doi.org/10.1016/j.jcrc.2022.153998" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.jcrc.2022.153998</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35124346/" target="_blank" rel="noopener noreferrer">PubMed 35124346</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0883944122000168" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>11. Stéphane Gaudry, Marouane Boubaya, Guillaume Louis, Khalil Chaïbi, Etienne de Montmollin, Julien Bohé, Maxime Desgrouas, Clément Devautour, Adrien Joseph, Bruno Mégarbane, Christophe Camus, Pierre Bailly, Alexis Lambour, Romain Arrestier, Samir Jaber, Adrien Robine, Nicolas Chudeau, Guillaume Chevrel, Béatrice La Combe, Jonathan Nicolas, Laurent Argaud, Côme Bureau, Antoine Kimmoun, Noémie Zucman, Jean-Damien Ricard, Guillaume Thiery, Stanislas Faguer, Mathieu Jozwiak, Nathan Ferrand, Benjamin Chousterman, Mehdi Marzouk, Julien Cadiet, Alain Combes, Arnaud Mari, Damien Contou, Roland Amathieu, Daniel Da Silva, Charlotte Salmon Gandonnière, Pierre-André Rodie-Talbere, Isabelle Durand-Zaleski, Patrick Rossignol, Jean-Pierre Quenot, Lucie Biard, Coralie Bloch, Didier Dreyfuss, ICRAKI Trial Group. Intermittent or Continuous Renal-Replacement Therapy in Acute Kidney Injury. New England Journal of Medicine. 2026, 395(17), 1677 až 1690. <a href="https://doi.org/10.1056/nejmoa2608397" target="_blank" rel="noopener noreferrer">DOI 10.1056/nejmoa2608397</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42873070/" target="_blank" rel="noopener noreferrer">PubMed 42873070</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2608397" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>12. Gabor Erdoes, Dominik E. Uehlinger, Beatrice Kobel, Monika P. Stucki, Roland Wiest, Frank Stueber, Niklaus Fankhauser, Stephan M. Jakob, Joerg C. Schefold. Cerebral microembolism in the critically ill with acute kidney injury (COMET-AKI trial): study protocol for a randomized controlled clinical trial. Trials. 2018, 19(1), 189. <a href="https://doi.org/10.1186/s13063-018-2561-3" target="_blank" rel="noopener noreferrer">DOI 10.1186/s13063-018-2561-3</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/29562937/" target="_blank" rel="noopener noreferrer">PubMed 29562937</a> · <a href="https://trialsjournal.biomedcentral.com/articles/10.1186/s13063-018-2561-3" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC5861658/" target="_blank" rel="noopener noreferrer">Plný text</a></em></small></p>
<p><small><em>13. Insel Gruppe AG, University Hospital Bern. Cerebral Microembolism in the Critically Ill With Acute Kidney Injury (COMET-AKI). ClinicalTrials.gov. Aktualizované 14. novembra 2022. <a href="https://clinicaltrials.gov/study/NCT02621749" target="_blank" rel="noopener noreferrer">NCT02621749</a></em></small></p>
<p><small><em>14. Kidney Disease: Improving Global Outcomes (KDIGO) Acute Kidney Injury Work Group. KDIGO Clinical Practice Guideline for Acute Kidney Injury. Kidney International Supplements. 2012, 2, 1 až 138. <a href="https://kdigo.org/wp-content/uploads/2019/01/KDIGO-2012-AKI-Guideline-English.pdf" target="_blank" rel="noopener noreferrer">Plný text</a> · <a href="https://kdigo.org/guidelines/acute-kidney-injury/" target="_blank" rel="noopener noreferrer">Stav aktualizácie</a></em></small></p>
<p><small><em>15. First Affiliated Hospital of Wannan Medical College. Ultrasound-Guided Microbubble Removal and Filter Lifespan During CRRT: A Pilot Crossover Study. ClinicalTrials.gov. Záznam z 5. júna 2025. <a href="https://clinicaltrials.gov/study/NCT07005531" target="_blank" rel="noopener noreferrer">NCT07005531</a></em></small></p>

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
    'log_prefix' => 'add_comet-aki-mikrobubliny-a-mozgove-mikroembolie_article',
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
