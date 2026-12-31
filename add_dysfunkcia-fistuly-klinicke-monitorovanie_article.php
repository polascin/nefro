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
    'title'        => 'Dysfunkcia artériovenóznej fistuly pri hemodialýze. Význam prietoku krvi a nálezov v krvnom obraze',
    'slug'         => 'dysfunkcia-fistuly-klinicke-monitorovanie',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'V súbore 363 pacientov súvisela väčšia šírka distribúcie objemu trombocytov s dysfunkciou fistuly. Štúdia nepreukázala, či tento nález umožňuje rozpoznať poruchu vopred.',
    'content'      => <<<'HTML'
<p>Ak sa pri hemodialýze nedarí dosiahnuť predpísaný prietok krvi, treba zistiť, čo sa zmenilo. Shuang-Shuang Fu, Yao-Hua Luo a Xi Fang našli u pacientov s dysfunkciou artériovenóznej fistuly väčšiu šírku distribúcie objemu trombocytov než u pacientov s funkčnou fistulou. Krv však odoberali v období, keď hodnotili aj funkciu fistuly. Nevieme teda, či by rovnaký nález upozornil na poruchu v predstihu. <sup>[<a href="#zdroj-1">1</a>, <a href="#zdroj-12">12</a>]</sup></p>
<p>Pre dialyzačné stredisko má tento časový súvis praktický význam. Ak chceme rozpoznať poruchu pri dnešnej dialýze, môžeme pacienta vyšetriť a porovnať priebeh výkonu s predchádzajúcimi dialýzami. Ak chceme predísť trombóze o niekoľko mesiacov, potrebujeme vedieť aj to, ako spoľahlivo ju vieme predvídať a či zásah na základe včasného nálezu zlepší ďalší osud fistuly. Každá z týchto otázok si vyžaduje iný typ štúdie. <sup>[<a href="#zdroj-1">1</a>, <a href="#zdroj-3">3</a>, <a href="#zdroj-5">5</a>, <a href="#zdroj-8">8</a>, <a href="#zdroj-9">9</a>]</sup></p>
<figure><img src="img/dysfunkcia-fistuly-klinicke-monitorovanie.png" alt="Tyrkysový a zlatistý prúd sa na tmavomodrom pozadí križujú a pripomínajú rozdiel medzi prietokom krvi fistulou a prietokom v mimotelovom obehu." width="1600" height="1000"><figcaption>Na ilustračnej scéne sa prelínajú dva farebné prúdy. Znázorňujú prietok krvi fistulou a prietok krvi v mimotelovom obehu. Oba meriame v rovnakých jednotkách.</figcaption></figure>
<h2>Dva prietoky v rovnakých jednotkách</h2>
<p>Prietok krvi v mimotelovom obehu udáva, aký objem krvi prechádza za jednotku času dialyzačným okruhom. Prietok fistulou vyjadruje, koľko krvi preteká samotným cievnym prístupom. Obidva údaje zapisujeme v mililitroch za minútu. Ich zámena by zásadne zmenila výklad čínskej štúdie. Autori prevzali zo záznamu dialýzy údaj, ktorý zobrazoval dialyzačný prístroj pri chode krvnej pumpy. V štúdiách zameraných na sledovanie prietoku fistulou používali výskumníci napríklad dopplerovskú ultrasonografiu alebo ultrazvukovú dilučnú metódu. <sup>[<a href="#zdroj-1">1</a>, <a href="#zdroj-7">7</a>, <a href="#zdroj-11">11</a>]</sup></p>
<p>V štúdii z nemocnice Hunan Provincial People’s Hospital rozhodoval posledný zaznamenaný prietok pred spoločným dátumom začiatku zberu údajov. Za prejav dysfunkcie už dozretej fistuly autori považovali neschopnosť dosiahnuť pri dialýze prietok krvi aspoň 200 ml/min. Definícia zahŕňala aj zánik funkcie fistuly, ak preň nebolo možné zabezpečiť dostatočnú dialýzu alebo dialýzu vôbec vykonať. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Z tejto definície nemožno odvodiť, že pri prietoku krvi v mimotelovom obehu nad uvedenou hranicou je fistula v poriadku. Predstavme si pacienta, u ktorého sa dlhodobo darilo dosahovať predpísaný prietok. Teraz sa ho pri opakovaných dialýzach nedarí dosiahnuť, hoci údaj na monitore ešte prevyšuje hranicu použitú v štúdii. Podľa samotnej číselnej hranice by sme zmenu nezachytili. Podľa klinických kritérií už treba pátrať po príčine zmeny. <sup>[<a href="#zdroj-1">1</a>, <a href="#zdroj-12">12</a>]</sup></p>
<p>Platí to aj opačne. Z jediného nízkeho údaja na monitore nevieme určiť, či má pacient stenózu, kde sa nachádza a aká je závažná. Pri čítaní výsledkov je preto presnejšie hovoriť o súvislosti s dysfunkciou podľa definície autorov. Pojmy angiograficky potvrdená stenóza, trombóza a definitívna strata cievneho prístupu označujú odlišné nálezy a udalosti. <sup>[<a href="#zdroj-1">1</a>, <a href="#zdroj-9">9</a>, <a href="#zdroj-10">10</a>, <a href="#zdroj-12">12</a>]</sup></p>
<h2>Výber pacientov a riziko skreslenia</h2>
<p>V retrospektívnej štúdii prípadov a kontrol autori hodnotili dospelých pacientov, ktorým od januára 2023 do apríla 2025 na ich pracovisku založili fistulu z vlastných ciev a ktorí ju používali pri udržiavacej hemodialýze dva až tri razy týždenne. Spomedzi 905 hospitalizovaných dialyzovaných pacientov malo fistulu 756. Po uplatnení vylučovacích kritérií zostalo 363 pacientov. Dysfunkciu malo 188 z nich, do porovnávacej skupiny zaradili 175 pacientov. Pacientov v oboch skupinách nepárovali. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Najviac pacientov vyradili pre neúplné údaje. Bolo ich 295. Ďalších 48 malo nedávnu trombózu fistuly, 27 sa už pred hodnotením podrobilo chirurgickému výkonu na posudzovanej fistule a 23 malo infekciu v mieste punkcie. Pri rozhodovaní o ďalšom používaní fistuly po trombóze, operácii alebo pri infekcii nám preto toto porovnanie poskytuje málo informácií. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Nevieme, ako by sa výsledok zmenil, keby mali autori k dispozícii úplné záznamy aj o vyradených pacientoch. Ak sa úplnosť dokumentácie líšila podľa závažnosti poruchy alebo podľa okolností hospitalizácie, výber mohol ovplyvniť aj vzťah medzi laboratórnymi hodnotami a funkciou fistuly. Smer prípadného skreslenia z publikovaných údajov neurčíme. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Podiel 188 z 363 teda opisuje zloženie analyzovaného súboru. Pacientovi, ktorému sme práve založili fistulu, z neho nevieme povedať, s akou pravdepodobnosťou bude mať do roka ťažkosti pri dialýze. Obdobie, počas ktorého na pracovisku zakladali fistuly, nemožno zamieňať s dĺžkou sledovania každého pacienta od operácie po prvú poruchu. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<h2>Vek, pohlavie a laboratórne nálezy</h2>
<p>Do logistického regresného modelu autori vopred zaradili vek, pohlavie, trvanie dialyzačnej liečby a základnú chorobu obličiek. Pri výbere ďalších premenných vychádzali aj z ich vzťahu k dysfunkcii v samostatných analýzach. Výsledkom sú upravené pomery šancí. V zátvorkách uvádzame 95 % intervaly spoľahlivosti. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Na každý ďalší rok veku pripadal pomer šancí na dysfunkciu 1,046 (1,023 až 1,070). U žien v porovnaní s mužmi dosiahol 1,923 (1,153 až 3,206). Šanca je pomer pravdepodobnosti udalosti k pravdepodobnosti, že udalosť nenastane. Keď je dysfunkcia taká častá ako v tomto súbore, takmer dvojnásobná šanca ešte neznamená takmer dvojnásobnú pravdepodobnosť poruchy. Navyše tu ide o porovnanie stavu v čase hodnotenia. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Pri zvýšení šírky distribúcie objemu trombocytov o jeden percentuálny bod bol pomer šancí 1,107 (1,031 až 1,188). Tento parameter krvného obrazu vyjadruje, ako sa trombocyty navzájom líšia veľkosťou. Ani pri štatisticky významnom vzťahu k dysfunkcii z neho nemožno usúdiť, že sa vo fistule tvorí trombus. Nedávna trombóza fistuly bola dokonca dôvodom na vyradenie zo štúdie. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Pri aktivovanom parciálnom tromboplastínovom čase si treba všimnúť smer porovnania. Pomer šancí 0,917 (0,856 až 0,981) sa vzťahuje na predĺženie času o jednu sekundu. Vyššia šanca na dysfunkciu teda súvisela s kratším časom. Autori neporovnávali dve stratégie antikoagulačnej liečby. Z tohto výsledku nevyplýva cieľová hodnota koagulačného testu ani dôvod meniť antikoaguláciu počas dialýzy. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Osobitnú pozornosť si zaslúži močovinový dusík v krvi. Na zvýšenie jeho koncentrácie o 1 mmol/l pripadal pomer šancí 1,042 (1,013 až 1,072). Ak sa pri poruche prístupu dlhšie nedarí zabezpečiť predpísanú dialýzu, vyššia koncentrácia môže byť aj následkom nedostatočného odstraňovania močoviny. Ide o možné vysvetlenie. Odbery nemali jednotné načasovanie vo vzťahu k dialýze a nepoznáme postupnosť zmien u jednotlivých pacientov. <sup>[<a href="#zdroj-1">1</a>, <a href="#zdroj-12">12</a>]</sup></p>
<p>Vyššia koncentrácia C-reaktívneho proteínu súvisela s nižšou šancou na dysfunkciu. Na zvýšenie koncentrácie o 1 mg/l pripadal pomer šancí 0,991 (0,981 až 1,000). Horná hranica po zaokrúhlení dosahuje jednotku a autori uvádzajú p = 0,045. Z výsledku nemožno usudzovať, že zápal chráni fistulu pred dysfunkciou. Pri interpretácii treba pamätať aj na vyradenie pacientov s aktívnou infekciou v mieste punkcie. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<h2>Ako dobre model rozlišoval obe skupiny</h2>
<p>Rozlišovaciu schopnosť modelu autori hodnotili pomocou plochy pod krivkou závislosti citlivosti od podielu falošne pozitívnych výsledkov. Model má v náhodne vybranej dvojici pacientov s rozdielnym stavom fistuly priradiť vyššie skóre tomu, kto má dysfunkciu. V práci Fu a spoluautorov dosiahla táto plocha 0,761 s 95 % intervalom spoľahlivosti od 0,708 do 0,811. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Hodnota 0,761 neudáva podiel pacientov, ktorým model správne predpovedal ďalší priebeh. Poradie dvoch pacientov môže model určiť správne aj vtedy, keď u oboch odhadne pravdepodobnosť poruchy privysoko. Pre rozhodnutie, koho odoslať na vyšetrenie, by sme okrem schopnosti rozlíšiť skupiny potrebovali poznať aj zhodu predpokladanej a skutočnej pravdepodobnosti v stredisku, kde chceme model používať. <sup>[<a href="#zdroj-1">1</a>, <a href="#zdroj-3">3</a>, <a href="#zdroj-4">4</a>]</sup></p>
<p>Autori uvádzajú v konečnom modeli 13 parametrov. Model odvodili a jeho rozlišovaciu schopnosť posúdili na tých istých údajoch. Opakovaným výberom vzoriek z pôvodného súboru získali interval spoľahlivosti. Tento postup však nepoužili na korekciu možného nadhodnotenia rozlišovacej schopnosti modelu. Model neoverili ani na nezávislom súbore. Výsledok preto môže byť priaznivejší, než aký by sme dosiahli u ďalších pacientov. Ani úspešné overenie v inom stredisku by však samo osebe nevyriešilo otázku časového predstihu laboratórnych zmien. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Rozdiel dobre ilustruje staršia práca z tej istej nemocnice. Fan Zhang a spoluautori získali vstupné údaje u 233 pacientov pri založení fistuly a potom sledovali jej funkciu. Medián sledovania bol 14 mesiacov. V analýze času do poruchy funkcie sa uplatnili pohlavie, telesná hmotnosť a koncentrácia fosforu. Klinická otázka bola iná už v okamihu prvého odberu. Zhodu pri jednej premennej nemožno pokladať za overenie novšieho modelu. <sup>[<a href="#zdroj-2">2</a>]</sup></p>
<p>V systematickom prehľade z roku 2025 našli Shiyan Yao a spoluautori v 11 štúdiách 11 modelov. Medzi opakované nedostatky patrili malé súbory, spôsob spracovania chýbajúcich údajov a chýbajúce externé overenie. Ping Liu a spoluautori v ďalšom prehľade hodnotili 21 modelov z 20 prác. Pri väčšine štúdií zistili pomerne vysoké riziko skreslenia. Počty z oboch prehľadov nemožno sčítať, keďže sa výber pôvodných prác môže prekrývať. <sup>[<a href="#zdroj-3">3</a>, <a href="#zdroj-4">4</a>]</sup></p>
<h2>Čo vyšetríme pri zmene prietoku</h2>
<p>Odporúčania americkej iniciatívy pre kvalitu starostlivosti pri chorobách obličiek (<em>Kidney Disease Outcomes Quality Initiative</em>, KDOQI) rozlišujú klinické monitorovanie a doplnkové prístrojové sledovanie cievneho prístupu. Pri klinickom monitorovaní máme k dispozícii fyzikálny nález aj údaje z bežného priebehu dialýzy. Na viaceré podstatné zmeny môže upozorniť už porovnanie s predchádzajúcim nálezom u toho istého pacienta. <sup>[<a href="#zdroj-5">5</a>, <a href="#zdroj-12">12</a>]</sup></p>
<p>Na končatine s fistulou si všímame opuch. Pohmatom posudzujeme pulzáciu, stlačiteľnosť cievy a charakter víru. Ak je vír slabý, prerušovaný alebo hmatný iba v systole, nález môže upozorniť na stenózu. Pri počúvaní môže byť nad stenózou nápadný vysokofrekvenčný systolický šelest. Ak sa po zdvihnutí končatiny žilová časť fistuly nevyprázdni, treba myslieť na prekážku v odtoku. <sup>[<a href="#zdroj-12">12</a>]</sup></p>
<p>Arif Asif a spoluautori porovnali fyzikálne vyšetrenie s angiografiou u 142 po sebe nasledujúcich pacientov odoslaných pre dysfunkciu fistuly. Lekár, ktorý hodnotil angiografické snímky, nepoznal fyzikálny nález. Pri stenóze odtoku dosiahla citlivosť fyzikálneho vyšetrenia 92 % a špecificita 86 %. Pri stenóze prítoku boli príslušné hodnoty 85 % a 71 %. Išlo o pacientov s podozrením na poruchu. Úspešnosť vyšetrenia pri plošnom skríningu bezpríznakových pacientov z týchto údajov neurčíme. <sup>[<a href="#zdroj-10">10</a>]</sup></p>
<p>Pri dialýze si zaslúžia pozornosť novovzniknuté ťažkosti s punkciou dovtedy dobre prístupnej fistuly, nasatie zrazenín a neschopnosť dosiahnuť cieľový prietok krvi. Pri krvácaní z miest vpichu je podstatné, či sa čas do zastavenia krvácania oproti zvyčajnému času u daného pacienta predĺžil pri troch dialýzach za sebou. Požiadavka troch po sebe nasledujúcich výkonov sa v pomôcke KDOQI vzťahuje na tento konkrétny príznak. Nemožno ju preniesť na každú poruchu funkcie fistuly. <sup>[<a href="#zdroj-12">12</a>]</sup></p>
<p>Ďalším podnetom na vyšetrenie je nevysvetlený pokles dodanej dávky dialýzy vyjadrenej ukazovateľom Kt/V o viac ako 0,2 pri nezmenenom predpise a bez predĺženia dialýzy. V tomto pomere označuje K klírens močoviny, t čas dialýzy a V distribučný objem močoviny. Na rozdiel od izolovanej koncentrácie močovinového dusíka tu porovnávame dosiahnutú dávku pri rovnakom predpise. <sup>[<a href="#zdroj-1">1</a>, <a href="#zdroj-12">12</a>]</sup></p>
<p>Keď klinický nález nevysvetľuje iná príčina, nasleduje zobrazenie prístupu. Pri stenóze sa posudzuje, či zúženie lúmenu dosahuje aspoň 50 % v porovnaní so susedným nezúženým úsekom a či zodpovedá klinickej poruche. KDOQI neodporúča preventívnu angioplastiku stenózy bez sprievodných klinických prejavov. Pri voľbe výkonu treba zohľadniť aj to, ktorá časť fistuly zostane dostupná na punkciu a aké možnosti vytvorenia ďalšieho prístupu pacientovi ostanú. <sup>[<a href="#zdroj-5">5</a>, <a href="#zdroj-12">12</a>]</sup></p>
<h2>Pravidelné meranie prietoku počas dozrievania fistuly a po ňom</h2>
<p>Zistenie, že niektorí pacienti mávajú dysfunkciu častejšie, môže viesť k úvahe o častejších ultrazvukových kontrolách. Medzi skorším záchytom stenózy a zachovaním funkčného prístupu je však ešte niekoľko rozhodnutí. Záleží na tom, kedy fistulu vyšetrujeme, čo urobíme pri abnormálnom náleze a podľa čoho hodnotíme úspech celého postupu. <sup>[<a href="#zdroj-6">6</a>, <a href="#zdroj-7">7</a>, <a href="#zdroj-9">9</a>, <a href="#zdroj-11">11</a>]</sup></p>
<p>Pri novozaloženej fistule nás najskôr zaujíma, či dozreje. V randomizovanej štúdii z jedného centra absolvovali pacienti v jednej skupine fyzikálne aj duplexné ultrazvukové vyšetrenie v druhom, štvrtom a ôsmom týždni po operácii. V druhej skupine doplnili ultrazvuk len pri abnormálnom fyzikálnom náleze. Zo 150 zaradených pacientov zahrnuli do konečnej analýzy 118. <sup>[<a href="#zdroj-6">6</a>]</sup></p>
<p>Po ôsmich týždňoch fistula nedozrela u 8 z 59 pacientov pri pravidelných ultrazvukových kontrolách (13,6 %) a u 15 z 59 pri selektívnom vyšetrení (25,4 %). Rozdiel vypočítaný z publikovaných podielov predstavuje 11,8 percentuálneho bodu v prospech pravidelných kontrol. Pomer šancí bol 0,46 s 95 % intervalom spoľahlivosti od 0,18 do 1,19. Interval zahŕňa možnosť výrazného prínosu aj možnosť, že pravidelné kontroly výhodu neprinášajú. Z výsledku nemožno vyvodiť rovnocennosť oboch postupov. <sup>[<a href="#zdroj-6">6</a>]</sup></p>
<p>Pri dozretej fistule už ide o zachovanie použiteľného prístupu. Inés Aragoncillo a spoluautori doplnili k bežnému sledovaniu raz za tri mesiace meranie prietoku dopplerovskou ultrasonografiou a ultrazvukovou dilučnou metódou. V správe po prvom roku uvádzajú po 98 pacientoch v každej skupine. Pri doplnkovom meraní zaznamenali 0,022 trombózy na pacientorok oproti 0,099 pri bežnom sledovaní. V skupine s meraním však viac pacientov podstúpilo angioplastiku alebo chirurgický výkon. <sup>[<a href="#zdroj-7">7</a>]</sup></p>
<p>V správe po troch rokoch uviedla tá istá výskumná skupina iné počty fistúl. Obe správy nemožno automaticky pokladať za dve nezávislé potvrdenia účinku. Autori uvádzajú 103 fistúl v skupine s doplnkovým meraním a 104 v kontrolnej skupine. Na pacientorok pripadalo 0,025 oproti 0,086 trombózy (p = 0,007). Rozdiel zodpovedá približne šiestim trombózam menej na 100 pacientorokov. Ide o prepočet počtu udalostí za čas sledovania. Nevypovedá priamo o počte pacientov, ktorí sa vďaka sledovaniu vyhli prvej trombóze. <sup>[<a href="#zdroj-7">7</a>, <a href="#zdroj-11">11</a>]</sup></p>
<p>Pri hodnotení priechodnosti bez trombózy dosiahol pomer hazardov 0,30 (95 % interval spoľahlivosti 0,11 až 0,82). Priaznivejší výsledok sa ukázal aj pri sekundárnej priechodnosti, teda pri zachovaní prístupu aj po výkonoch na obnovenie jeho funkcie. Pomer hazardov bol 0,49 (0,26 až 0,93). Pri primárnej priechodnosti bez ďalšieho výkonu sa rozdiel nepreukázal. Pomer hazardov dosiahol 0,98 (0,57 až 1,61). <sup>[<a href="#zdroj-11">11</a>]</sup></p>
<p>Tieto výsledky si neprotirečia. Ak sa na fistule vykoná angioplastika ešte pred trombózou, končí sa obdobie primárnej priechodnosti bez výkonu. Pacient pritom môže tú istú fistulu ďalej používať. Pri rozhovore s pacientom má preto význam rozlíšiť, či hovoríme o vyhliadke na dialýzu bez ďalšieho zákroku alebo o možnosti zachovať si vlastnú fistulu aj za cenu opakovaných zákrokov. <sup>[<a href="#zdroj-7">7</a>, <a href="#zdroj-11">11</a>]</sup></p>
<h2>Počet trombóz a počet pacientov s trombózou</h2>
<p>V multicentrickej štúdii <em>Hemodialysis Access Surveillance Evaluation</em> (HASE) náhodne prideľovali do dvoch skupín celé dialyzačné zmeny. Do štúdie zaradili 436 pacientov s natívnou fistulou alebo s cievnou protézou. V jednej skupine pridali k štandardnej starostlivosti mesačné meranie prietoku prístupom ultrazvukovou dilučnou metódou. Priemerné sledovanie trvalo 15,2 mesiaca. Štúdiu financovala spoločnosť Transonic Systems. <sup>[<a href="#zdroj-8">8</a>]</sup></p>
<p>Podľa tabuľky 2 v publikácii o štúdii HASE zaznamenali u 229 pacientov s pravidelným meraním 28 trombóz, u 207 pacientov v kontrolnej skupine 47. Na pacienta tak počas sledovania pripadalo 0,122 oproti 0,227 trombózy. Autori uvádzajú pri pravidelnom meraní o 0,104 trombózy menej na pacienta (95 % interval spoľahlivosti 0,026 až 0,184). Tieto hodnoty sú za obdobie sledovania. V prácach skupiny Inés Aragoncillo sa počet príhod vzťahoval na pacientorok. <sup>[<a href="#zdroj-7">7</a>, <a href="#zdroj-8">8</a>, <a href="#zdroj-11">11</a>]</sup></p>
<p>Aspoň jednu trombózu malo 27 z 229 pacientov pri mesačnom meraní a 37 z 207 pri štandardnej starostlivosti (p = 0,073). V slovnom opise výsledkov autori uviedli tieto počty pacientov ako počty trombóz. V tabuľke 2 oba ukazovatele rozlišujú a celkové počty príhod zodpovedajú uvedeným priemerom na pacienta. Rozdiel sa nepreukázal ani v čase do prvej trombektómie, ani v počte katétrov zavedených pre trombózu. Keď u jedného pacienta vznikne trombóza opakovane, do celkového počtu sa započíta každá príhoda. Do počtu pacientov s trombózou vstupuje ten istý človek iba raz. Autori navyše nezaradili plánovaný počet pacientov. Štúdia tak mala obmedzenú štatistickú silu najmä pri hodnotení sekundárnych ukazovateľov vrátane prvej trombózy. <sup>[<a href="#zdroj-8">8</a>]</sup></p>
<h2>Koľko výkonov si vyžiada prevencia</h2>
<p>Systematický prehľad Cochrane zahŕňal 14 štúdií s 1 390 účastníkmi sledovanými 6 až 38 mesiacov. Časť štúdií hodnotila vyhľadávanie dosiaľ neznámej stenózy s následnou liečbou. V ďalších prácach už o stenóze funkčného prístupu vedeli a rozhodovalo sa, či zasiahnuť ešte pred klinickými prejavmi. Prehľad vyšiel pred publikovaním výsledkov HASE aj trojročných výsledkov skupiny Inés Aragoncillo. <sup>[<a href="#zdroj-8">8</a>, <a href="#zdroj-9">9</a>, <a href="#zdroj-11">11</a>]</sup></p>
<p>Pri preventívnej korekcii stenózy bolo riziko trombózy nižšie. V 18 porovnaniach s 1 212 účastníkmi dosiahol pomer rizík 0,79 (95 % interval spoľahlivosti 0,65 až 0,97). Pri strate prístupu bol výsledok menej presvedčivý. V 11 porovnaniach s 972 účastníkmi bol pomer rizík 0,81 (0,65 až 1,02). <sup>[<a href="#zdroj-9">9</a>]</sup></p>
<p>Pri samostatnom hodnotení fistúl bol odhad rizika straty prístupu priaznivejší. V štyroch štúdiách s 310 účastníkmi bol pomer rizík 0,50 (0,29 až 0,86). Tri zo štyroch štúdií však pochádzali z jediného centra. Výsledok tak môže vo veľkej miere závisieť od spôsobu, akým na konkrétnom pracovisku vyhľadávali a ošetrovali stenózy. <sup>[<a href="#zdroj-9">9</a>]</sup></p>
<p>Pri preventívnej korekcii stenózy pribudli diagnostické výkony. V siedmich porovnaniach s 539 účastníkmi bol pomer počtov výkonov na jednotku času sledovania 1,78 (95 % interval spoľahlivosti 1,18 až 2,67). Odhady pre infekcie a úmrtnosť boli nepresné. Pri hodnotení bezpečnosti by preto bolo predčasné pokladať častejšie výkony za neškodné alebo im na základe tohto prehľadu pripísať zvýšenú úmrtnosť. <sup>[<a href="#zdroj-9">9</a>]</sup></p>
<h2>Čo má zmysel zaznamenať v dialyzačnom stredisku</h2>
<p>Pri poklese prietoku pomôže ďalšiemu lekárovi najmä opis zmeny oproti predchádzajúcim dialýzam. V zázname by malo byť zrejmé, aký prietok sme predpísali, aký sa podarilo dosiahnuť, či sa objavili ťažkosti pri punkcii a aký bol nález na fistule. Ak máme aj výsledok merania prietoku samotnou fistulou, má byť jasné, ktorou metódou sme ho získali. Ide o praktickú interpretáciu klinických kritérií KDOQI. <sup>[<a href="#zdroj-5">5</a>, <a href="#zdroj-12">12</a>]</sup></p>
<p>U krehkého pacienta, ktorému fistula zatiaľ spoľahlivo slúži, má pri rozhodovaní o ďalšom výkone osobitnú váhu aj záťaž spojená s vyšetreniami a zákrokmi. Z uvedených výsledkov nemáme samostatný odhad prínosu podľa stupňa krehkosti. Rovnako z nich nemožno odvodiť postup pri dosiaľ nepoužitej fistule pred začiatkom dialýzy ani pri funkčnej fistule po úspešnej transplantácii obličky. V čínskej práci bola predchádzajúca transplantácia solídneho orgánu vylučovacím kritériom. <sup>[<a href="#zdroj-1">1</a>, <a href="#zdroj-6">6</a>, <a href="#zdroj-8">8</a>, <a href="#zdroj-9">9</a>]</sup></p>
<p>Ďalšou možnosťou, ktorú výskumníci skúmajú, je pravidelný záznam šelestu nad prístupom. Podľa protokolu prospektívnej observačnej štúdie z jedného centra majú výskumníci porovnať zvukové záznamy s dopplerovskými nálezmi pri fistulách aj cievnych protézach. Aj keby zmena zvuku spoľahlivo odrážala prestavbu cievy, prínos následného zásahu pre pacienta by bolo treba overiť osobitne. <sup>[<a href="#zdroj-13">13</a>]</sup></p>
<p>Ak by sme chceli šírku distribúcie objemu trombocytov zaradiť do rozhodovania o ultrazvukovom vyšetrení, potrebovali by sme ju merať ešte pri dobre fungujúcej fistule, v porovnateľnom čase vo vzťahu k dialýze. Potom by sme museli overiť, či pridáva užitočnú informáciu k fyzikálnemu nálezu a priebehu predchádzajúcich dialýz. Rozhodujúce by bolo, u koľkých pacientov by sme takto predišli strate prístupu a koľkých ďalších by sme odoslali na výkon bez očakávaného prínosu. Na takúto zmenu praxe zatiaľ práca Fu a spoluautorov neposkytuje podklad. <sup>[<a href="#zdroj-1">1</a>, <a href="#zdroj-3">3</a>, <a href="#zdroj-4">4</a>, <a href="#zdroj-9">9</a>]</sup></p>
<h2>Literatúra</h2>
<p id="zdroj-1"><small><em>1. Shuang-Shuang Fu, Yao-Hua Luo, Xi Fang. Risk factors for arteriovenous fistula dysfunction in hemodialysis patients: a retrospective case-control study. Frontiers in Physiology. 2026, 17, 2018338. <a href="https://doi.org/10.3389/fphys.2026.2018338" target="_blank" rel="noopener noreferrer">DOI 10.3389/fphys.2026.2018338</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43246883/" target="_blank" rel="noopener noreferrer">PubMed 43246883</a> · <a href="https://www.frontiersin.org/articles/10.3389/fphys.2026.2018338/full" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p id="zdroj-2"><small><em>2. Fan Zhang, Jiali Li, Jie Yu, Yang Jiang, Hailang Xiao, Yiya Yang, Yumei Liang, Kanghan Liu, Xun Luo. Risk factors for arteriovenous fistula dysfunction in hemodialysis patients: a retrospective study. Scientific Reports. 2023, 13, 21325. <a href="https://doi.org/10.1038/s41598-023-48691-4" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41598-023-48691-4</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38044365/" target="_blank" rel="noopener noreferrer">PubMed 38044365</a> · <a href="https://www.nature.com/articles/s41598-023-48691-4" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p id="zdroj-3"><small><em>3. Shiyan Yao, Guannan Ma, Yongze Dong, Mengjiao Zhao, Luchen Chen, Wenhao Qi, Huajuan Shen. Systematic review of risk prediction models for arteriovenous fistula dysfunction in maintenance hemodialysis patients. PLOS One. 2025, 20, e0324004. <a href="https://doi.org/10.1371/journal.pone.0324004" target="_blank" rel="noopener noreferrer">DOI 10.1371/journal.pone.0324004</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40388479/" target="_blank" rel="noopener noreferrer">PubMed 40388479</a> · <a href="https://dx.plos.org/10.1371/journal.pone.0324004" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p id="zdroj-4"><small><em>4. Ping Liu, Dan Zhu, Huimin Mao. Systematic review of risk prediction models for autogenous arteriovenous fistula dysfunction in maintenance hemodialysis patients. Clinical Nephrology. 2026, 106, 208 až 222. <a href="https://doi.org/10.5414/cn111980" target="_blank" rel="noopener noreferrer">DOI 10.5414/cn111980</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42415707/" target="_blank" rel="noopener noreferrer">PubMed 42415707</a> · <a href="https://www.dustri.com/article_response_page.html?artId=193068&amp;doi=10.5414/CN111980&amp;L=0" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p id="zdroj-5"><small><em>5. Charmaine E. Lok, Dheeraj K. Rajan. KDOQI 2019 Vascular Access Guidelines: What Is New. Seminars in Interventional Radiology. 2022, 39, 3 až 8. <a href="https://doi.org/10.1055/s-0041-1740937" target="_blank" rel="noopener noreferrer">DOI 10.1055/s-0041-1740937</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35210726/" target="_blank" rel="noopener noreferrer">PubMed 35210726</a> · <a href="https://www.thieme-connect.de/DOI/DOI?10.1055/s-0041-1740937" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p id="zdroj-6"><small><em>6. Ahram Han, Seung-Kee Min, Mi-Sook Kim, Kwon Wook Joo, Jungsun Kim, Jongwon Ha, Joongyub Lee, Sang-il Min. A Prospective, Randomized Trial of Routine Duplex Ultrasound Surveillance on Arteriovenous Fistula Maturation. Clinical Journal of the American Society of Nephrology. 2016, 11, 1817 až 1824. <a href="https://doi.org/10.2215/cjn.00620116" target="_blank" rel="noopener noreferrer">DOI 10.2215/cjn.00620116</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/27559057/" target="_blank" rel="noopener noreferrer">PubMed 27559057</a> · <a href="https://www.ovid.com/01277230-201610000-00015" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p id="zdroj-7"><small><em>7. Inés Aragoncillo, Yésika Amézquita, Silvia Caldés, Soraya Abad, Almudena Vega, Antonio Cirugeda, Cristina Moratilla, José Ibeas, Ramón Roca-Tey, Cristina Fernández, Borja Quiroga, Ana Blanco, Maite Villaverde, Caridad Ruiz, Belén Martín, Asunción M. Ruiz, Jara Ampuero, Juan M. López-Gómez, Fernando de Alvaro. The Impact of Access Blood Flow Surveillance on Reduction of Thrombosis in Native Arteriovenous Fistula: A Randomized Clinical Trial. The Journal of Vascular Access. 2016, 17, 13 až 19. <a href="https://doi.org/10.5301/jva.5000461" target="_blank" rel="noopener noreferrer">DOI 10.5301/jva.5000461</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/26391583/" target="_blank" rel="noopener noreferrer">PubMed 26391583</a> · <a href="https://journals.sagepub.com/doi/10.5301/jva.5000461" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p id="zdroj-8"><small><em>8. Loay Salman, Abid Rizvi, Gabriel Contreras, Christina Manning, Paul J. Feustel, Ivy Machado, Patricia L. Briones, Aamir Jamal, Nicolle Bateman, Laisel Martinez, Marwan Tabbara, Roberto I. Vazquez-Padron, Arif Asif. A Multicenter Randomized Clinical Trial of Hemodialysis Access Blood Flow Surveillance Compared to Standard of Care: The Hemodialysis Access Surveillance Evaluation (HASE) Study. Kidney International Reports. 2020, 5, 1937 až 1944. <a href="https://doi.org/10.1016/j.ekir.2020.07.034" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2020.07.034</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33163714/" target="_blank" rel="noopener noreferrer">PubMed 33163714</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2468024920314339" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p id="zdroj-9"><small><em>9. Pietro Ravani, Robert R Quinn, Matthew J Oliver, Divya J Karsanji, Matthew T James, Jennifer M MacRae, Suetonia C Palmer, Giovanni FM Strippoli. Pre-emptive correction for haemodialysis arteriovenous access stenosis. Cochrane Database of Systematic Reviews. 2016, č. 1, CD010709. <a href="https://doi.org/10.1002/14651858.cd010709.pub2" target="_blank" rel="noopener noreferrer">DOI 10.1002/14651858.cd010709.pub2</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/26741512/" target="_blank" rel="noopener noreferrer">PubMed 26741512</a> · <a href="https://www.cochrane.org/evidence/CD010709_pre-emptive-correction-stenosis-arteriovenous-access-haemodialysis" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p id="zdroj-10"><small><em>10. Arif Asif, Carlos Leon, Luis Carlos Orozco-Vargas, Gururaj Krishnamurthy, Kenneth L. Choi, Carlos Mercado, Donna Merrill, Ian Thomas, Loay Salman, Shukhrat Artikov, Jacques J. Bourgoignie. Accuracy of Physical Examination in the Detection of Arteriovenous Fistula Stenosis. Clinical Journal of the American Society of Nephrology. 2007, 2, 1191 až 1194. <a href="https://doi.org/10.2215/cjn.02400607" target="_blank" rel="noopener noreferrer">DOI 10.2215/cjn.02400607</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/17928468/" target="_blank" rel="noopener noreferrer">PubMed 17928468</a> · <a href="https://www.ovid.com/01277230-200711000-00018" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p id="zdroj-11"><small><em>11. Inés Aragoncillo, Soraya Abad, Silvia Caldés, Yésika Amézquita, Almudena Vega, Antonio Cirugeda, Cristina Moratilla, José Ibeas, Ramón Roca-Tey, Cristina Fernández, Nicolás Macías, Borja Quiroga, Ana Blanco, Maite Villaverde, Caridad Ruiz, Belén Martín, Asunción M. Ruiz, Jara Ampuero, Fernando de Alvaro, Juan M. López-Gómez. Adding access blood flow surveillance reduces thrombosis and improves arteriovenous fistula patency: a randomized controlled trial. The Journal of Vascular Access. 2017, 18, 352 až 358. <a href="https://doi.org/10.5301/jva.5000700" target="_blank" rel="noopener noreferrer">DOI 10.5301/jva.5000700</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/28430315/" target="_blank" rel="noopener noreferrer">PubMed 28430315</a> · <a href="https://journals.sagepub.com/doi/10.5301/jva.5000700" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p id="zdroj-12"><small><em>12. National Kidney Foundation. Detection and Management of Clinically Significant AV Access Lesion (Stenosis/Thrombosis). KDOQI Vascular Access Implementation Tool 15, s. 2 až 4. <a href="https://www.kidney.org/sites/default/files/vait-15_detection_management_clinically_significant_av_access_lesion-stenosis_thrombosis.pdf" target="_blank" rel="noopener noreferrer">Klinická pomôcka</a></em></small></p>
<p id="zdroj-13"><small><em>13. Mario Negri Institute for Pharmacological Research. Acoustic Analysis of VA Sounds. ClinicalTrials.gov. <a href="https://clinicaltrials.gov/study/NCT05612022" target="_blank" rel="noopener noreferrer">Záznam štúdie NCT05612022</a>.</em></small></p>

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
    'log_prefix' => 'add_dysfunkcia-fistuly-klinicke-monitorovanie_article',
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
