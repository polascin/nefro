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
    'title'        => 'Ktoré príznaky ustúpia po začatí hemodialýzy?',
    'slug'         => 'priznaky-po-zacati-hemodialyzy-reset-dialysis',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'V štúdii EQUAL sa starším pacientom po začatí dialýzy zmiernili opuchy a dýchavica. Svrbenie ich obťažovalo naďalej. Čo o vývoji príznakov prezrádzajú vstupné údaje štúdie RESET DIALYSIS a čo ukážu až opakované merania?',
    'content'      => <<<'HTML'
<p>V európskej štúdii EQUAL sa starším pacientom po začatí dialýzy zmiernili opuchy dolných končatín aj dýchavica. Svrbenie ich však naďalej obťažovalo v podobnej miere. Pre človeka, ktorého svrbenie každú noc budí, povie tento výsledok viac ako priemerná zmena súhrnného skóre všetkých príznakov. [2]</p>
<p>Kanadská štúdia <em>RESET DIALYSIS</em> má podrobnejšie zachytiť, čo sa s jednotlivými príznakmi deje pred začatím hemodialýzy v stredisku a v prvých mesiacoch liečby. David Collister a spoluautori uverejnili protokol a vstupné údaje 178 účastníkov. Už pri prvom vyšetrení sa ukázalo, že takmer polovica hodnotených osôb mala na stupnici závažnosti syndrómu nepokojných nôh nulové skóre. Práve zmenu tohto skóre si pritom autori zvolili za primárny ukazovateľ. [1]</p>
<figure><img src="img/priznaky-po-zacati-hemodialyzy-reset-dialysis.png" alt="Medené, svetlé a tyrkysové duté vlákna sa rozchádzajú do troch smerov a symbolizujú rozdielny vývoj príznakov po začatí hemodialýzy." width="1600" height="1000"><figcaption>Ilustračná scéna s tromi zväzkami dutých vlákien symbolizuje rozdielny vývoj jednotlivých príznakov po začatí hemodialýzy.</figcaption></figure>
<h2>Príznak ako dôvod na dialýzu aj ako meradlo jej prínosu</h2>
<p>Pri rozhodovaní o začatí dialýzy posudzujeme, do akej miery možno ťažkosti pripísať zlyhaniu obličiek. Po jej začatí sa k rovnakým ťažkostiam vraciame s inou otázkou. Ustúpili natoľko, aby pacient pocítil rozdiel v každodennom živote? Aj pri správnej indikácii dialýzy môže časť príznakov pretrvávať. [2, 4, 11]</p>
<p>Dobre to vidno pri únave. V celosvetovom systematickom prehľade Benjamina Fletchera a spoluautorov bola súhrnná prevalencia únavy u dospelých s chronickou chorobou obličiek bez náhrady funkcie obličiek 70 % (95 % interval spoľahlivosti 60 až 79 %). Odhad vychádzal zo 14 štúdií so 4 139 účastníkmi. U ľudí liečených dialýzou dosiahla prevalencia tiež 70 % (95 % interval spoľahlivosti 64 až 76 %), tentoraz v 21 štúdiách s 2 943 účastníkmi. [8]</p>
<p>Zhodné percentá zvádzajú k záveru, že dialýza únavu neovplyvní. Do prvého odhadu však vstúpili ľudia v rôznych štádiách chronickej choroby obličiek. Druhý odhad pochádza z inej skupiny. Nevieme, koľkým z pôvodne unavených pacientov sa uľavilo a u koľkých sa únava objavila až po začatí liečby. Navyše aj človek, ktorý už cez deň nemusí odpočívať, môže na otázku, či pociťuje únavu, stále odpovedať kladne. [8]</p>
<p>Rozdiel medzi výskytom príznaku, jeho intenzitou a tým, ako človeka obmedzuje, má význam aj pri výbere dotazníka. V celom prehľade, ktorý zahŕňal 449 štúdií so 199 147 účastníkmi vrátane príjemcov transplantovanej obličky, použili výskumníci 67 rôznych nástrojov na hodnotenie príznakov a kvality života. Pri porovnávaní výsledkov treba najprv vedieť, na čo presne sa pacienta pýtali. [8]</p>
<h2>Koho sledovali v Kanade</h2>
<p>Do prospektívnej kohorty <em>RESET DIALYSIS</em> zaraďovali od júla 2022 do októbra 2024 dospelých z 15 kanadských multidisciplinárnych nefrologických ambulancií. Všetci plánovali hemodialýzu v stredisku. Podmienkou bola odhadovaná glomerulová filtrácia pod 10 ml/min/1,73 m² alebo dvojročné riziko zlyhania obličiek vyššie ako 75 % podľa rovnice <em>Kidney Failure Risk Equation</em>. Pri filtrácii 6 ml/min/1,73 m² alebo nižšej už pacienta nezaradili. [1]</p>
<p>Tieto hranice určovali, kedy sa pacient mohol zapojiť do sledovania. Keby sme ich použili ako kritériá na začatie hemodialýzy, zamenili by sme výber účastníkov výskumu za klinickú indikáciu. Pre výskumníkov bolo dôležité zastihnúť pacienta ešte v ambulancii a získať od neho údaje skôr, ako začne dochádzať na dialýzu. [1, 11]</p>
<p>Priemerná odhadovaná glomerulová filtrácia bola 8,9 ml/min/1,73 m². Medián dvojročného rizika zlyhania obličiek dosiahol 79 %. Riziko sa však dalo vyčísliť u 147 zo 178 účastníkov. Napriek pokročilému ochoreniu autori hodnotili celkovú záťaž spôsobenú príznakmi pri zaradení ako nízku. [1]</p>
<p>Účastníci museli vedieť samostatne vyplniť dotazníky v angličtine alebo vo francúzštine. Výskumníci vylúčili ľudí s poruchou kognitívnych funkcií aj tých, pri ktorých by ošetrujúceho nefrológa prekvapilo, keby o šesť mesiacov ešte žili. Do štúdie nezaradili ani pacientov s plánovanou transplantáciou alebo zmenou dialyzačnej metódy v najbližšom polroku. [1]</p>
<p>Pri rozhovore s rodinou krehkého pacienta, ktorý potrebuje pomoc už pri odpovediach na otázky o vlastných ťažkostiach, má tento výber zásadný význam. Ani budúca analýza starších účastníkov sama osebe nevyrieši, čo možno očakávať u človeka s kognitívnou poruchou alebo krátkym očakávaným prežívaním. Vek a schopnosť samostatne opísať svoje ťažkosti sú dve odlišné vlastnosti. Krehkosť, kognitívne funkcie ani telesná výkonnosť navyše nepatria medzi hlavné sledované výsledky protokolu. [1]</p>
<h2>Čo znamená nula na stupnici nepokojných nôh</h2>
<p>Syndróm nepokojných nôh uviedlo pri vstupe 39 zo 178 účastníkov (21,9 %). Na hodnotenie závažnosti ťažkostí slúžila škála medzinárodnej študijnej skupiny pre syndróm nepokojných nôh (<em>International Restless Legs Syndrome Study Group Severity Rating Scale</em>, IRLS). Má rozsah od 0 do 40 bodov. Zo 175 osôb s dostupným hodnotením malo 87 (49,7 %) skóre nula. Medián bol 1 bod a dolný kvartil 0 bodov a horný kvartil 12 bodov. [1]</p>
<p>Podiel ľudí, ktorí uviedli syndróm v anamnéze, preto nemožno dopočítať z počtu nenulových skóre. V tabuľke 3 pôvodnej práce sú to dve samostatné položky s rôznymi menovateľmi. Z výsledku vyššieho ako nula nemožno v tejto kohorte spätne prisúdiť účastníkovi diagnózu. Publikované súhrnné údaje ani neukazujú, ako sa obe skupiny u jednotlivých osôb prekrývali. [1]</p>
<p>Autori považujú za klinicky významný pokles o tri body. Človek so vstupným skóre 1 bod sa môže zbaviť všetkých ťažkostí zachytených škálou, a predsa sa jeho skóre zníži iba o jeden bod. U človeka s nulou sa zlepšenie zachytiť nedá vôbec. Hodnota horného kvartilu 12 bodov však ukazuje, že časť pacientov mala podstatne väčšie ťažkosti. Priemer za celú skupinu môže zakryť výraznú úľavu u menšej časti z nej. [1]</p>
<p>Záleží aj na tom, ktorú návštevu zvolíme na porovnanie. Medzi zaradením do štúdie a prvou hemodialýzou sa ťažkosti môžu rozvinúť alebo zosilnieť. Nulové skóre pri vstupe preto ešte neznamená nulové skóre v deň začatia liečby. Ak sa stav po troch mesiacoch dialýzy vráti na úroveň z prvej návštevy, porovnanie týchto dvoch návštev môže prehliadnuť celé obdobie zhoršenia aj následnú úľavu. Ide o hypotetický priebeh. Publikácia obsahuje iba vstupné údaje. [1, 2]</p>
<p>Pri výpočte veľkosti súboru autori odhadli, že na zachytenie trojbodového poklesu potrebujú 42 účastníkov. Vychádzali pritom z predpokladu, že smerodajná odchýlka bude 6 bodov a korelácia opakovaných meraní 0,88. Zvolili obojstrannú hladinu významnosti 5 % a štatistickú silu 80 %. Podľa ich odhadu malo dialýzu začať 75 % zaradených. U 30 % z nich očakávali prítomnosť alebo vznik syndrómu nepokojných nôh. Plánovali preto zaradiť približne 187 ľudí. Konečný počet zaradených bol nižší. O presnosti výsledku rozhodne aj to, koľkí budú mať ťažkosti pri začatí dialýzy a koľkí poskytnú údaje aj po jej začatí. [1]</p>
<h2>Kedy a ako sa pacientov pýtali</h2>
<p>Protokol počíta s vyšetrením pri zaradení, po troch mesiacoch, pri začatí hemodialýzy a potom o dva týždne a o tri mesiace. Sledovanie trvalo najviac dva roky. Skončilo sa aj pri transplantácii alebo pri prechode na peritoneálnu dialýzu či domácu hemodialýzu. Popri odpovediach pacientov výskumníci zaznamenávali laboratórne výsledky, liečbu a ďalšie zásahy, ktoré mohli ovplyvniť jednotlivé príznaky. [1]</p>
<p>Výskumníci zaznamenali aj dôvod začatia dialýzy. Medzi možnosťami boli okrem uremických príznakov aj hypervolémia, hyperkaliémia, acidóza a podvýživa. Pri ďalších návštevách zisťovali okrem iného frekvenciu a trvanie hemodialýz, objem a rýchlosť ultrafiltrácie aj telesnú hmotnosť pred výkonom a po ňom. Termíny návštev mohli prispôsobiť akútnemu ochoreniu či neplánovanému začatiu dialýzy. [1]</p>
<p>Ak bolo dôvodom na začatie hemodialýzy práve prudké zhoršenie sledovaného príznaku, meranie pri jej začatí môže zachytiť nezvyčajne vysokú hodnotu. Pri ďalšom meraní by ťažkosti mohli byť miernejšie aj v dôsledku prirodzeného kolísania. Naopak, pri začatí liečby pre hyperkaliémiu nemusí mať pacient v tom čase výrazné subjektívne ťažkosti. Pri interpretácii priemernej zmeny preto záleží aj na zastúpení jednotlivých dôvodov začatia dialýzy. Ide o možné zdroje skreslenia pri tomto usporiadaní štúdie. [1]</p>
<p>Pre každý ukazovateľ autori plánujú samostatný zmiešaný lineárny model. Hemodialýza doň vstupuje ako časovo premenná expozícia. Každé meranie tak možno priradiť k obdobiu, keď pacient hemodialýzou liečený bol alebo nebol. Pri odhade rozdielov majú zohľadniť aj zvyškovú funkciu obličiek a súbežnú liečbu konkrétneho príznaku. Upravené priemerné rozdiely a ich intervaly spoľahlivosti chcú porovnať s hranicou klinicky významnej zmeny príslušnej škály. [1]</p>
<p>Pri viacerých príznakoch rastie počet príležitostí na náhodný štatisticky významný výsledok. Protokol preto určuje poradie testovania. Po IRLS nasledujú svrbenie, tráviace ťažkosti, únava, úzkosť, depresia a kvalita života. Pri čítaní budúcej publikácie bude dôležité overiť, ktoré ukazovatele autori podľa tohto plánu ešte mohli formálne testovať a ktoré ďalšie výsledky majú už len prieskumnú hodnotu. [1]</p>
<p>Ďalšou otázkou je, kto dotazník nevyplní. Ak pacient vynechá návštevu práve vtedy, keď sa cíti najhoršie, analýza úplných záznamov môže podhodnotiť záťaž. Autori plánujú aj analýzy citlivosti s viacnásobným doplnením chýbajúcich údajov. Ani taký postup však nezaručí, že sa podarí vystihnúť stav človeka, o ktorom v rozhodujúcom čase chýba správa práve pre závažnosť ťažkostí. V štúdii EQUAL chýbal dotazník pri 32 % návštev. Aj jej autori upozornili na možné podhodnotenie záťaže. [1, 2]</p>
<h2>Rok pred začatím dialýzy a rok po ňom</h2>
<p>V štúdii <em>European Quality</em> (EQUAL) sledovali ľudí vo veku aspoň 65 rokov. Do analýzy príznakov zaradili 456 pacientov, ktorí vyplnili aspoň jeden dotazník v roku pred začatím dialýzy alebo v roku po ňom. Pri začatí liečby mali priemerne 76 rokov. V súbore boli pacienti liečení hemodialýzou aj peritoneálnou dialýzou. Výsledky preto nemožno pripísať výlučne hemodialýze. Každé tri až šesť mesiacov hodnotili pomocou dotazníka <em>Dialysis Symptom Index</em> 30 príznakov. Počet príznakov mohol dosiahnuť 30, celkové skóre záťaže 150 bodov. [2]</p>
<p>V roku pred začatím dialýzy sa odhadovaný počet príznakov zvýšil v priemere o 3,6 (95 % interval spoľahlivosti 2,5 až 4,6) a skóre záťaže o 13,3 bodu (9,5 až 17,0). V nasledujúcom roku sa počet príznakov zmenil o -0,9 (95 % interval spoľahlivosti od -3,4 do +1,5) a skóre záťaže o -5,9 bodu (od -14,9 do -3,0). Ide o odhady zo zmiešaného modelu. Nie každý účastník vyplnil dotazník na začiatku aj na konci sledovania. [2]</p>
<p>Počet príznakov teda mohol zostať približne rovnaký, hoci pacientov v súhrne obťažovali menej. Pri začatí dialýzy vyplnilo dotazník 278 ľudí. Únavu uvádzalo 81 % z nich. Neskôr sa mierne zmiernila. Ťažkosti v sexuálnom živote, najmä pokles záujmu o sex a ťažkosti s dosiahnutím vzrušenia, sa naopak ďalej zhoršovali. Ak sa pri kontrole opýtame iba na únavu, jednu z oblastí s najväčšou záťažou môžeme úplne obísť. [2]</p>
<p>V ďalšej analýze tej istej kohorty hodnotilo 457 účastníkov kvalitu života. V roku pred začatím dialýzy kleslo skóre psychickej zložky v priemere o 13 bodov a telesnej o 11 bodov. V ďalšom roku sa psychická zložka zmenila o +2 body (95 % interval spoľahlivosti od -7 do +11) a telesná o -2 body (od -11 do +7). Obe rozpätia pripúšťajú zlepšenie aj zhoršenie. [5]</p>
<p>Pre pacienta, ktorý v posledných mesiacoch postupne strácal schopnosť venovať sa bežným činnostiam, môže mať cenu už to, že sa stav ďalej nezhoršuje. Z pozorovania však nevieme určiť, ako by sa bol vyvíjal bez dialýzy. Obe publikácie zo štúdie EQUAL opisujú príbuzné stránky života do veľkej miery tých istých ľudí. Pri hodnotení sily dôkazu ich treba počítať ako jednu kohortu. [2, 5]</p>
<h2>Prečo sa dýchavica a svrbenie môžu vyvíjať odlišne</h2>
<p>Pri opuchoch dolných končatín a dýchavici považujú autori štúdie EQUAL za možné vysvetlenie pozorovaného zlepšenia účinnejšiu kontrolu nadbytku tekutín. Pri svrbení podobnú úľavu nezistili. Ani v kanadskej kohorte nepociťovali pri vstupe svrbenie všetci. Nulovú priemernú intenzitu svrbenia uviedlo 74 zo 176 hodnotených účastníkov. [1, 2]</p>
<p>Pri úvahách o odstraňovaní uremických látok záleží aj na ich väzbe na plazmatické bielkoviny. Cez dialyzačnú membránu môže difundovať voľná frakcia látky. Pri vylučovaní látok viazaných na bielkoviny sa v obličkách uplatňuje aj tubulárna sekrécia. Zvyšková funkcia obličiek tak môže ovplyvňovať koncentráciu týchto látok aj po začatí dialýzy. Samotné pretrvávanie svrbenia neidentifikuje látku, ktorá ho vyvoláva. [2]</p>
<p>Kanadskí výskumníci predpokladajú, že syndróm nepokojných nôh, svrbenie a tráviace ťažkosti budú na hemodialýzu reagovať lepšie ako úzkosť, depresia a únava. Práve pri svrbení je rozdiel medzi touto hypotézou a skúsenosťou z EQUAL najzreteľnejší. Výskumníci plánujú skúmať aj súvislosti príznakov s koncentráciami metabolitov a bielkovín v plazme. Prípadná súvislosť bude podnetom na skúmanie mechanizmu. Dôkaz, že odstránenie určitej látky zmierni príznak, by si vyžadoval ďalšie overenie. [1, 2]</p>
<h2>Čo sa dostane do zdravotnej dokumentácie</h2>
<p>James Wetmore a spoluautori použili metódu prerušeného časového radu. Skúmali elektronické záznamy 728 ľudí s chronickou chorobou obličiek v štádiu G4 alebo G5. V týždňových intervaloch počas pol roka pred začatím dialýzy a pol roka po ňom zisťovali, či sa v klinických zápisoch objavila zmienka o konkrétnom príznaku. Pri prechode na dialýzu vypočítali pre záznam únavy alebo slabosti pomer šancí 0,62 (95 % interval spoľahlivosti 0,51 až 0,75). [3]</p>
<p>Odhad vyjadruje náhlu zmenu šance, že sa údaj objaví v dokumentácii, oproti vývoju očakávanému z predchádzajúcich týždňov. Nedá sa z neho vyčítať, akej časti pacientov únava ustúpila. Pri prechode z ambulancie do dialyzačného strediska sa môže zmeniť aj to, kto sa na príznak pýta a kam odpoveď zapíše. [3]</p>
<p>Iný pohľad ponúkajú dve severoamerické kohorty, v ktorých odpovedali priamo pacienti. V štúdii CHOICE vyplnilo dotazník 926 ľudí a v štúdii LUCID 428 ľudí. Medián času od začatia dialýzy po vyplnenie dotazníka bol v prvej kohorte 45 dní a v druhej 77 dní. Únavu uvádzalo 89 % a 77 %, svrbenie 72 % a 63 % opýtaných. V oboch skupinách malo viac ako 80 % účastníkov aspoň tri príznaky. V prvej kohorte sa ich prevalencia pri opakovanom hodnotení po roku podstatne nezmenila. [4]</p>
<p>Tieto výsledky sa dajú zosúladiť aj bez predpokladu, že niektorá zo štúdií merala nesprávne. Ťažkosti sa mohli zmierniť už v prvých týždňoch, teda skôr, ako pacienti vyplnili prvý dotazník. Zvyšné ťažkosti potom mohli pretrvávať celý rok. Na odlíšenie takéhoto priebehu od trvale vysokej záťaže potrebujeme meranie pred začatím dialýzy aj krátko po ňom. Práve preto je v kanadskom protokole cenná návšteva po dvoch týždňoch. [1, 3, 4]</p>
<h2>Pomohlo by začať skôr?</h2>
<p>Randomizovaná štúdia <em>Initiation of Dialysis Early or Late</em> (IDEAL) porovnala u 828 dospelých v Austrálii a na Novom Zélande dve stratégie. Pri skoršom začatí plánovali dialýzu pri odhadovanej glomerulovej filtrácii 10 až 14 ml/min/1,73 m², pri neskoršom v rozmedzí 5 až 7 ml/min/1,73 m². Na odhad použili rovnicu podľa Cockcrofta a Gaulta. Medián času od randomizácie po začatie liečby bol 1,8 mesiaca oproti 7,4 mesiaca. [6, 7]</p>
<p>V skupine s plánovaným neskorším začatím začalo 75,9 % účastníkov dialýzu pre príznaky ešte pri filtrácii nad 7 ml/min/1,73 m². Tento údaj je pre prax rovnako dôležitý ako výsledok porovnania úmrtnosti. Lekári mohli reagovať na klinické zhoršenie. Štúdia neposkytuje oporu pre odklad liečby u symptomatického človeka až do dosiahnutia dolnej hranice filtrácie. [6, 11]</p>
<p>Počas sledovania s mediánom 3,59 roka zomrelo pri skoršom začatí 152 zo 404 účastníkov (37,6 %) a pri neskoršom 155 zo 424 (36,6 %). Z uvedených zaokrúhlených podielov vychádza rozdiel 1,0 percentuálneho bodu v neprospech skoršej stratégie. Pomer okamžitých rizík úmrtia bol 1,04 (95 % interval spoľahlivosti 0,83 až 1,30). Vo výskyte kardiovaskulárnych príhod, infekcií ani komplikácií dialýzy sa štatisticky významný rozdiel nepreukázal. [6]</p>
<p>V podštúdii so 642 účastníkmi a mediánom sledovania 4,15 roka predstavoval po zohľadnení východiskovej kvality života rozdiel v prežívaní prepočítanom na roky v plnom zdraví 0,02 roka (95 % interval spoľahlivosti od -0,09 do +0,14). Časť dotazníkov chýbala. Ani táto analýza nepreukázala prínos plánovaného skoršieho začatia pre kvalitu života. Otázku úľavy od konkrétnej ťažkosti u pacienta, ktorého trápi práve dnes, však takýto priemer nevyrieši. [7]</p>
<p>V metaanalýze 15 kohort s 1 285 747 pacientmi sa skoršie začatie dialýzy spájalo s vyššou úmrtnosťou. Pomer šancí dosiahol 1,33 (95 % interval spoľahlivosti 1,18 až 1,49). Pacienti, ktorí začali liečbu skôr, boli v priemere starší a častejšie mali diabetes. S úmrtnosťou súvisela aj závažnosť pridružených ochorení. Chorý človek môže potrebovať dialýzu skôr práve z dôvodu, ktorý súčasne zhoršuje jeho prognózu. Veľkosť kohorty takéto skreslenie neodstráni. Z tejto asociácie nemožno vyvodiť, že skoršie začatie spôsobilo nadbytočné úmrtia. [6, 10]</p>
<h2>Ako sa k príznaku vrátiť pri ďalšej kontrole</h2>
<p>Odporúčania iniciatívy <em>Kidney Disease: Improving Global Outcomes</em> (KDIGO) z roku 2024 uvádzajú v praktickom bode 5.4.1 spoločné posúdenie príznakov, objektívnych nálezov, kvality života, preferencií pacienta, glomerulovej filtrácie a laboratórnych odchýlok. Príprave cievneho prístupu alebo plánovaniu transplantácie pred začatím dialýzy sa venuje samostatný bod 5.4.3. [11]</p>
<p>Medzi dôvody na začatie dialýzy patria podľa tabuľky 41 aj perikarditída či neurologické prejavy pripísateľné urémii, nezvládnuteľné svrbenie, poruchy elektrolytov alebo acidobázickej rovnováhy odolné proti liečbe, neschopnosť zvládnuť prevodnenie alebo upraviť krvný tlak a postupné zhoršovanie výživového stavu napriek diétnym opatreniam. Pri takejto indikácii nemožno čakať na ďalší plánovaný dotazník. Ani pri svrbení však samotná prítomnosť príznaku nevypovedá o jeho príčine, závažnosti a odpovedi na doterajšiu liečbu. [2, 11]</p>
<p>Pre nefrologickú ambulanciu a nadväzujúce dialyzačné stredisko z toho vyplýva jednoduchý praktický návrh. Do správy pri odovzdaní pacienta možno spolu s dôvodom začatia dialýzy zapísať, ktorá ťažkosť ho najviac obmedzuje a podľa čoho sám spozná zlepšenie. Pri svrbení môže byť takým údajom počet nocí, keď sa preň zobudil. Pri únave to môže byť potreba odpočinku počas činnosti, ktorú predtým zvládal bez prestávky. Ide o príklady pre rozhovor s pacientom, nie o validovanú stupnicu.</p>
<p>Pri ďalšej kontrole má zmysel zachovať rovnakú otázku aj obdobie, na ktoré sa pýtame. Do hodnotenia patrí aj to, čo sa medzičasom zmenilo v liečbe. Ak sa pacientovi po začatí hemodialýzy lepšie dýcha, ale stále ho každú noc budí svrbenie, obe odpovede si zaslúžia samostatný zápis. Všeobecná formulácia o zlepšení stavu by druhú ťažkosť zakryla.</p>
<p>Pretrvávajúce ťažkosti majú aj prognostický význam. V americkej observačnej štúdii s 1 818 účastníkmi po začatí hemodialýzy súviseli väčšia únava a výraznejšie obmedzenie bežných činností pre bolesť s vyšším rizikom prvej hospitalizácie. Z tejto súvislosti však nemožno usúdiť, že zníženie skóre únavy samo osebe zabráni hospitalizácii. [9]</p>
<p>Výsledky kanadskej kohorty sa budú týkať predovšetkým ľudí, ktorí mali vopred naplánovanú hemodialýzu v stredisku. Otázka úľavy po začatí peritoneálnej dialýzy, domácej hemodialýzy či hemodiafiltrácie a po transplantácii zostáva mimo jej záberu. Aj pri strediskovej hemodialýze bude pre rozhovor s pacientom najcennejší údaj o tom, ako sa vyvíjal jeho hlavný príznak u ľudí s podobne výraznými ťažkosťami tesne pred prvou dialýzou. Publikovaný protokol štúdie <em>RESET DIALYSIS</em> tento údaj neobsahuje. [1]</p>
<h2>Zdroje</h2>
<p><small><em>1. David Collister, Rocio Ayala Romero, Micheli Bevilacqua, Philip Britz-McKibbin, Remi Goupil, Gregory L. Hundemer, Gwen Herrington, Shun Fu Lee, Adeera Levin, Annie-Claire Nadeau-Fredette, Guillaume Pare, Eugene P. Rhee, Rob R. Quinn, Samuel A. Silver, Rita S. Suri, Navdeep Tangri, Christie Sathianathan, Karthik Tennankore, Ann Young, Michael Walsh. REsponSiveness of urEmic sympToms to DIALYSIS (RESET DIALYSIS): A Multicenter Prospective Cohort Study Protocol With Baseline Characteristics. Canadian Journal of Kidney Health and Disease. 2026, 13, 20543581261509562. <a href="https://doi.org/10.1177/20543581261509562" target="_blank" rel="noopener noreferrer">DOI 10.1177/20543581261509562</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/43168890/" target="_blank" rel="noopener noreferrer">PubMed 43168890</a>, <a href="https://journals.sagepub.com/doi/10.1177/20543581261509562" target="_blank" rel="noopener noreferrer">vydavateľ</a>, <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13852512/" target="_blank" rel="noopener noreferrer">plný text</a>.</em></small></p>
<p><small><em>2. Esther N.M. de Rooij, Yvette Meuleman, Johan W. de Fijter, Kitty J. Jager, Nicholas C. Chesnaye, Marie Evans, Fergus J. Caskey, Claudia Torino, Gaetana Porto, Maciej Szymczak, Christiane Drechsler, Christoph Wanner, Friedo W. Dekker, Ellen K. Hoogeveen, EQUAL study investigators. Symptom Burden before and after Dialysis Initiation in Older Patients. Clinical Journal of the American Society of Nephrology. 2022, 17(12), 1719 až 1729. <a href="https://doi.org/10.2215/cjn.09190822" target="_blank" rel="noopener noreferrer">DOI 10.2215/cjn.09190822</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/36357126/" target="_blank" rel="noopener noreferrer">PubMed 36357126</a>, <a href="https://www.ovid.com/10.2215/CJN.09190822" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>3. James B. Wetmore, Kirsten L. Johansen, David T. Gilbertson, Nicholas S. Roetker. Symptom Trajectories in the Electronic Health Record during the Transition to Maintenance Dialysis. Clinical Journal of the American Society of Nephrology. 2024, 19(1), 101 až 107. <a href="https://doi.org/10.2215/cjn.0000000000000371" target="_blank" rel="noopener noreferrer">DOI 10.2215/cjn.0000000000000371</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/37962893/" target="_blank" rel="noopener noreferrer">PubMed 37962893</a>, <a href="https://www.ovid.com/10.2215/CJN.0000000000000371" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>4. Eugene P. Rhee, Eliseo Guallar, Seungyoung Hwang, Noori Kim, Marcello Tonelli, Sharon M. Moe, Jonathan Himmelfarb, Ravi I. Thadhani, Neil R. Powe, Tariq Shafi. Prevalence and Persistence of Uremic Symptoms in Incident Dialysis Patients. Kidney360. 2020, 1(2), 86 až 92. <a href="https://doi.org/10.34067/kid.0000072019" target="_blank" rel="noopener noreferrer">DOI 10.34067/kid.0000072019</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/32529191/" target="_blank" rel="noopener noreferrer">PubMed 32529191</a>, <a href="https://www.ovid.com/10.34067/KID.0000072019" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>5. Esther N.M. de Rooij, Yvette Meuleman, Johan W. de Fijter, Saskia Le Cessie, Kitty J. Jager, Nicholas C. Chesnaye, Marie Evans, Agneta A. Pagels, Fergus J. Caskey, Claudia Torino, Gaetana Porto, Maciej Szymczak, Christiane Drechsler, Christoph Wanner, Friedo W. Dekker, Ellen K. Hoogeveen, EQUAL study investigators. Quality of Life before and after the Start of Dialysis in Older Patients. Clinical Journal of the American Society of Nephrology. 2022, 17(8), 1159 až 1167. <a href="https://doi.org/10.2215/cjn.16371221" target="_blank" rel="noopener noreferrer">DOI 10.2215/cjn.16371221</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/35902127/" target="_blank" rel="noopener noreferrer">PubMed 35902127</a>, <a href="https://www.ovid.com/10.2215/CJN.16371221" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>6. Bruce A. Cooper, Pauline Branley, Liliana Bulfone, John F. Collins, Jonathan C. Craig, Margaret B. Fraenkel, Anthony Harris, David W. Johnson, Joan Kesselhut, Jing Jing Li, Grant Luxton, Andrew Pilmore, David J. Tiller, David C. Harris, Carol A. Pollock, IDEAL Study. A Randomized, Controlled Trial of Early versus Late Initiation of Dialysis. New England Journal of Medicine. 2010, 363(7), 609 až 619. <a href="https://doi.org/10.1056/nejmoa1000552" target="_blank" rel="noopener noreferrer">DOI 10.1056/nejmoa1000552</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/20581422/" target="_blank" rel="noopener noreferrer">PubMed 20581422</a>, <a href="https://www.nejm.org/doi/abs/10.1056/NEJMoa1000552" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>7. Anthony Harris, Bruce A. Cooper, Jing Jing Li, Liliana Bulfone, Pauline Branley, John F. Collins, Jonathan C. Craig, Margaret B. Fraenkel, David W. Johnson, Joan Kesselhut, Grant Luxton, Andrew Pilmore, Martin Rosevear, David J. Tiller, Carol A. Pollock, David C. Harris. Cost-Effectiveness of Initiating Dialysis Early: A Randomized Controlled Trial. American Journal of Kidney Diseases. 2011, 57(5), 707 až 715. <a href="https://doi.org/10.1053/j.ajkd.2010.12.018" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2010.12.018</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/21349618/" target="_blank" rel="noopener noreferrer">PubMed 21349618</a>, <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638611000497" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>8. Benjamin R. Fletcher, Sarah Damery, Olalekan Lee Aiyegbusi, Nicola Anderson, Melanie Calvert, Paul Cockwell, James Ferguson, Mike Horton, Muirne C. S. Paap, Chris Sidey-Gibbons, Anita Slade, Neil Turner, Derek Kyte. Symptom burden and health-related quality of life in chronic kidney disease: A global systematic review and meta-analysis. PLOS Medicine. 2022, 19(4), e1003954. <a href="https://doi.org/10.1371/journal.pmed.1003954" target="_blank" rel="noopener noreferrer">DOI 10.1371/journal.pmed.1003954</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/35385471/" target="_blank" rel="noopener noreferrer">PubMed 35385471</a>, <a href="https://dx.plos.org/10.1371/journal.pmed.1003954" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>9. Devika Nair, Xuan Cai, Ron D. Hays, Olalekan L. Aiyegbusi, Rebecca S. Frazier, Tamara Isakova, John D. Peipert. Symptom Burden After Dialysis Initiation and Its Association With Hospitalization. Kidney Medicine. 2026, 8(9), 101450. <a href="https://doi.org/10.1016/j.xkme.2026.101450" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.xkme.2026.101450</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/42668553/" target="_blank" rel="noopener noreferrer">PubMed 42668553</a>, <a href="https://linkinghub.elsevier.com/retrieve/pii/S2590059526002128" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>10. Yu Pan, Xu Dong Xu, Li Li Guo, Ling Ling Cai, Hui Min Jin. Association of Early versus Late Initiation of Dialysis with Mortality: Systematic Review and Meta-Analysis. Nephron Clinical Practice. 2012, 120(3), c121 až c131. <a href="https://doi.org/10.1159/000337572" target="_blank" rel="noopener noreferrer">DOI 10.1159/000337572</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/22584438/" target="_blank" rel="noopener noreferrer">PubMed 22584438</a>, <a href="https://karger.com/article/doi/10.1159/000337572" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>11. Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group. KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney International. 2024, 105(4S), S117 až S314. <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed 38490803</a>, <a href="https://kdigo.org/wp-content/uploads/2026/04/KDIGO-2024-CKD-Guideline.pdf" target="_blank" rel="noopener noreferrer">KDIGO, úplné znenie</a>.</em></small></p>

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
    'log_prefix' => 'add_priznaky-po-zacati-hemodialyzy-reset-dialysis_article',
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
