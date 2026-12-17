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
    'title'        => 'Bakteriálna pneumónia pri udržiavacej hemodialýze',
    'slug'         => 'bakterialna-pneumonia-pri-hemodialyze',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'V japonskej hemodialyzačnej kohorte dosiahla päťročná kumulatívna incidencia bakteriálnej pneumónie liečenej v nemocnici 29,8 %. Prekonaná pneumónia súvisela s ďalšou epizódou. Súvislosť so sérovým železom závisela od analýzy.',
    'content'      => <<<'HTML'
<p>V japonskom dialyzačnom stredisku dosiahla päťročná kumulatívna incidencia bakteriálnej pneumónie liečenej v nemocnici 29,8 %. Prekonaná pneumónia súvisela s ďalšou epizódou aj v doplnkových analýzach. Nižšia východisková koncentrácia železa v sére súvisela s výskytom pneumónie v hlavnom modeli, v doplnkových analýzach však bol tento výsledok menej presvedčivý. Pre dialyzačný tím má praktický význam správa o predchádzajúcej pneumónii a okolnostiach jej vzniku. O liečbe železom sa naďalej rozhoduje podľa výsledkov vyšetrenia anémie a aktuálneho klinického stavu. [1, 7, 8, 10]</p>
<figure>
<img src="img/bakterialna-pneumonia-pri-hemodialyze.png" alt="Štylizované pľúca s rozptýlenými svetelnými bodmi ako motív bakteriálnej pneumónie." width="1600" height="1000">
<figcaption>
Ilustračná kresba pľúc. Drobné svetelné body v dolných častiach pľúc odkazujú na zápal.
</figcaption>
</figure>
<h2>Koho sledovali a čo počítali</h2>
<p>Kenta Nakayama a spoluautori spätne sledovali všetkých 150 pacientov, ktorí v decembri 2017 dostávali udržiavaciu hemodialýzu v regionálnej nemocnici v japonskej prefektúre Fukuoka. Zaradenie neobmedzili ďalšími vylučovacími kritériami. Pacienti chodili na hemodialýzu trikrát týždenne a nemocnica zabezpečovala ambulantnú aj ústavnú starostlivosť. Sledovanie sa skončilo najneskôr 30. novembra 2024. Deväť pacientov prešlo do iných zariadení. Ich sledovanie sa skončilo dňom poslednej návštevy. Medzi prednosti štúdie patrí spoločná dokumentácia z dialyzačného strediska a nemocnice, vďaka ktorej mohli autori zachytiť aj pneumónie vzniknuté počas hospitalizácie pre inú príčinu. [1]</p>
<p>Sledovanou udalosťou bola prvá bakteriálna pneumónia, ktorá viedla k hospitalizácii alebo vznikla počas nej. Diagnózu stanovil ošetrujúci lekár na základe klinického obrazu, nového infiltrátu pri zobrazovacom vyšetrení hrudníka a priebehu zodpovedajúceho bakteriálnej infekcii vyžadujúcej antibiotickú liečbu. Autori zahrnuli aj suspektnú aspiračnú pneumóniu a prípady bez identifikovaného pôvodcu. Vírusové pneumónie sa do výsledku nezapočítavali. Záznam o prvej epizóde vychádzal u 39 pacientov z počítačovej tomografie a u siedmich iba z röntgenovej snímky hrudníka. Pravdepodobného pôvodcu identifikovali kultiváciou spúta u 21 zo 46 pacientov. Výsledok teda opisuje klinicky diagnostikovanú bakteriálnu pneumóniu a zahŕňa prípady s rôznou istotou etiologickej diagnózy. [1]</p>
<p>Japonská kategória pneumónie spojenej s ošetrovateľskou a zdravotnou starostlivosťou zahŕňala aj pneumóniu vzniknutú mimo nemocnice u ľudí dochádzajúcich na hemodialýzu. Za nemocničnú pneumóniu považovali epizódu, ktorá vznikla najmenej 48 hodín po prijatí pre inú príčinu. Aspirácia bola ďalším znakom a mohla sa vyskytnúť v oboch skupinách. Zlúčený ukazovateľ vypovedá o záťaži, ktorú pneumónia spôsobila v jednom zariadení. Zastúpenie pôvodcov a rezistencie z takto vymedzenej skupiny má pre výber empirickej liečby v inom stredisku obmedzenú hodnotu. Mikrobiologické údaje navyše pochádzali len od časti pacientov a súbor neobsahoval výsledky hemokultúr. [1]</p>
<h2>Koľko pneumónií sa vyskytlo</h2>
<p>Počas sledovania s mediánom 62,7 mesiaca prekonalo bakteriálnu pneumóniu liečenú v nemocnici 46 zo 150 pacientov. Hrubý podiel 30,7 % vyjadruje, koľko ľudí s udalosťou bolo v súbore zaznamenaných za dostupný čas. Na výpočet kumulatívnej incidencie použili Aalenov-Johansenov odhad. Intervaly spoľahlivosti získali opakovaným výberom zo súboru metódou bootstrap. Úmrtie pred pneumóniou je konkurenčná udalosť, pretože po ňom už prvá pneumónia vzniknúť nemôže. V tomto súbore takto zomrelo 41 pacientov. Pri bežnom odhade času do udalosti, ktorý by tieto úmrtia považoval za obyčajné ukončenie sledovania, by sa kumulatívne riziko pneumónie mohlo nadhodnotiť. [1]</p>
<p>Kumulatívna incidencia dosiahla po roku 7,3 % (95 % interval spoľahlivosti 3,3 až 11,3 %), po troch rokoch 18,1 % (12,1 až 24,7 %), po piatich 29,8 % (22,2 až 37,3 %) a po siedmich 31,3 % (23,9 až 39,1 %). Kumulatívna incidencia úmrtia pred pneumóniou dosiahla po siedmich rokoch 28,2 %. Päťročný odhad teda vystihuje skúsenosť tejto kohorty pri jej vlastnej úmrtnosti a pravidlách hospitalizácie. Pre iné stredisko by bolo potrebné poznať aj miestnu skladbu pacientov, miesto liečby a spôsob, akým sa pneumónia zachytáva. [1]</p>
<p>Opakovanú pneumóniu malo 19 zo 46 pacientov s pneumóniou. U 15 zo 46 zaznamenali definitívnu alebo suspektnú aspiračnú pneumóniu. Ošetrujúci lekári pripísali pneumónii 12 úmrtí, z toho šesť počas hospitalizácie pre prvú a šesť pri opakovanej epizóde. Celková mortalita do 30 dní od začiatku prvej epizódy bola 14 zo 46. Prvý ukazovateľ zahŕňa úmrtia pripísané pneumónii aj pri neskorších epizódach, druhý zahŕňa všetky príčiny úmrtia v pevnom časovom okne. Výsledky preto odpovedajú na odlišné otázky. Porovnanie východiskových znakov u 12 zosnulých s ostatnými pacientmi s pneumóniou bolo exploračné. Izolovaný rozdiel v celkovej bielkovine pri početných porovnaniach má málo opory pre prognózu konkrétneho pacienta. [1]</p>
<h2>Predchádzajúca pneumónia a východiskové železo</h2>
<p>Z 20 pacientov s anamnézou bakteriálnej pneumónie malo ďalšiu epizódu počas sledovania 16. Medzi 130 pacientmi bez takejto anamnézy vznikla pneumónia u 30. Tieto počty sú odvodené z tabuľky východiskových charakteristík a nezohľadňujú rozdielny čas sledovania. V hlavnom modeli podľa Finea a Graya, ktorý zohľadňoval úmrtie ako konkurenčnú udalosť, bol pri pneumónii v anamnéze pomer subdistribučných hazardov 4,86 (95 % interval spoľahlivosti 2,28 až 10,36). Model obsahoval vek, pohlavie, anamnézu pneumónie, albumín a železo. Zahŕňal 149 pacientov a všetkých 46 prvých príhod. Po doplnení potreby intenzívnej ošetrovateľskej starostlivosti bol odhad 4,95 (2,34 až 10,45) v úplných údajoch od 136 pacientov so 42 príhodami. Pri obmedzení výsledku na komunitne vzniknuté epizódy v japonskej kategórii pneumónie spojenej so zdravotnou a ošetrovateľskou starostlivosťou dosiahol odhad 3,96 (1,66 až 9,45). [1]</p>
<p>Pomer subdistribučných hazardov charakterizuje vzťah anamnézy ku kumulatívnemu výskytu pri zohľadnení smrti. Na výpočet päťročnej pravdepodobnosti pre jednotlivca by boli potrebné ďalšie údaje vrátane odhadu východiskového rizika. Široké intervaly ukazujú, že veľkosť súvislosti je odhadnutá nepresne. Smer výsledku podporuje nezávislá japonská kohorta pacientov vo veku aspoň 75 rokov, ktorí už boli hospitalizovaní pre pneumóniu. Pri trojročnom sledovaní malo recidívu 90 z 256 pacientov. Predchádzajúca pneumónia súvisela s ďalšou hospitalizáciou s pomerom šancí 2,71 (95 % interval spoľahlivosti 1,23 až 6,13). Išlo o geriatrický súbor vybraný podľa predchádzajúcej hospitalizácie a o iný štatistický ukazovateľ. Geriatrická štúdia podporuje význam anamnézy. Veľkosť odhadu z hemodialyzačnej kohorty si vyžaduje overenie v ďalšom dialyzačnom súbore. [1, 6]</p>
<p>Priemerná východisková koncentrácia železa v sére bola 49,2 µg/dl u pacientov, ktorí neskôr dostali pneumóniu, a 66,4 µg/dl u ostatných. V hlavnom modeli na každých 10 µg/dl vyššej koncentrácie pripadal pomer subdistribučných hazardov 0,84 (0,73 až 0,97). Po pridaní ukazovateľa potreby ošetrovateľskej starostlivosti v menšom súbore dosiahol 0,88 (0,76 až 1,02). Po vylúčení pacientov s východiskovou koncentráciou C-reaktívneho proteínu aspoň 1,0 mg/dl bol 0,86 (0,74 až 1,01). Pri použití saturácie transferínu namiesto sérového železa bol odhad 0,77 (0,55 až 1,07) na zvýšenie o desať percentuálnych bodov. Intervaly v týchto troch doplnkových analýzach zahŕňali hodnotu 1. Pri započítaní iba komunitne vzniknutých epizód však súvislosť pretrvala. Pomer subdistribučných hazardov pri koncentrácii vyššej o 10 µg/dl bol 0,83 (0,69 až 0,98). Keďže sa po pridaní ukazovateľa ošetrovateľskej starostlivosti zmenilo aj zloženie súboru, z oslabenia odhadu nemožno určiť, akú časť pôvodného vzťahu vysvetľovala práve závislosť od pomoci. [1]</p>
<p>Nižší albumín súvisel s pneumóniou v analýze s jedinou vysvetľujúcou premennou. V hlavnom modeli bol odhad na zvýšenie albumínu o 1 g/dl 0,88 (0,57 až 1,37). Albumín bol stanovený modifikovanou metódou s brómkrezolovým purpurom. Pri porovnávaní absolútnych koncentrácií medzi pracoviskami treba zohľadniť aj laboratórnu metódu. Jedna vstupná hodnota albumínu ani železa neukazuje, ako sa výživa a zápal menili medzi odberom a infekciou. Autori zaznamenali, či pacienti pri zaradení dostávali železo. Údaje o type, dávke a spôsobe podania nemali. U 19 pacientov chýbal aj údaj o tom, či dostávali železo alebo liečbu stimulujúcu erytropoézu, a chýbali výsledky vyšetrenia feritínu a celkovej väzbovej kapacity pre železo. Výsledky preto vymedzujú hypotézu pre ďalšiu štúdiu, bez podkladu na stanovenie laboratórneho prahu pre prevenciu pneumónie. [1, 10]</p>
<h2>Ako výsledok zapadá do ďalších kohort</h2>
<p>V staršej americkej kohorte 10 635 pacientov liečených hemodialýzou vyšla kumulatívna pravdepodobnosť hospitalizácie pre pneumóniu na 9 % po roku a 36 % po piatich rokoch. Ďalšia analýza registrových a poistných údajov zahŕňala 289 210 ľudí začínajúcich dialýzu. Na 100 pacientorokov pripadalo pri hemodialýze 29,0 epizódy pneumónie a pri peritoneálnej dialýze 18,2. Ide o incidenciu na čas sledovania, kým japonská práca odhadovala pravdepodobnosť aspoň jednej udalosti do určeného času. Zároveň nemožno z registračného porovnania modalít vyvodiť, že zmena modality u konkrétneho pacienta zníži pravdepodobnosť pneumónie. Práce sa zhodujú v tom, že pneumónia predstavuje významnú záťaž. Presný odhad závisí od toho, koho a akým spôsobom stredisko sleduje. [1, 2, 3]</p>
<p>Čínska retrospektívna štúdia pracovala s inou otázkou. Autori zostavili model na údajoch 290 pacientov, ktorí začali udržiavaciu hemodialýzu a dostávali ju pravidelne aspoň tri mesiace. Model overili u 115 pacientov z druhej nemocnice. Použili iné diagnostické kritériá pneumónie a vylúčili napríklad pacientov s chronickou obštrukčnou chorobou pľúc alebo so závažnými bronchiektáziami. Uviedli aj diskrimináciu modelu na validačnom pracovisku. Nakayama a spoluautori zahrnuli všetkých pacientov liečených v stredisku v určenom mesiaci. Ich cieľom bolo skúmať súvislosti, preto neposudzovali diskrimináciu ani kalibráciu prognostického modelu. Pred využitím anamnézy v prognostickom modeli by bolo potrebné ukázať, že pridaná informácia skutočne pomáha rozlíšiť pacientov a že predpovedané riziká sú blízke pozorovaným aj mimo pôvodného pracoviska. [1, 4]</p>
<p>V samostatnom japonskom súbore bolo pre pneumóniu hospitalizovaných 79 z 330 pacientov liečených hemodialýzou. Nižší index veľkého driekového svalu, odvodený z počítačovej tomografie, súvisel s hospitalizáciou. Spolu s údajmi o obmedzenej pohyblivosti v americkom registri to podporuje hypotézu, že funkčný stav prináša informáciu nad rámec veku. Zobrazovací ukazovateľ svalovej hmoty, klinická krehkosť a potreba pomoci pri denných činnostiach však zachytávajú rôzne vlastnosti. Nakayamova skupina mala administratívny ukazovateľ potreby ošetrovateľskej pomoci podľa japonskej škály, bez objektívnych meraní svalovej hmoty alebo prehĺtania. Z týchto údajov sa nedá určiť, ktorá zložka funkčného stavu vysvetľuje opakované pneumónie. [1, 3, 5]</p>
<h3>Výber pacientov a hranice prenosu</h3>
<p>Zaradenie všetkých pacientov prítomných v stredisku má výhodu pri opise jeho bežnej starostlivosti. Súbor však vznikol až po začatí dialýzy. Pacient, ktorý zomrel alebo zmenil pracovisko skôr, sa doň dostať nemohol. Americký register sledoval pacientov od začiatku liečby, kým japonská kohorta zahŕňala aj pacientov po rokoch dialýzy. Aj spôsob prijímania do nemocnice mení meraný výsledok. Stredisko s nižším prahom na prijatie môže evidovať viac hospitalizácií pri podobnom výskyte infekcií. V japonskom súbore k tomu pristupujú prípady vzniknuté už za hospitalizácie. Pri porovnávaní vlastných údajov má preto zmysel zaznamenať miesto vzniku pneumónie aj dôvod prijatia a dĺžku sledovania počítať od zhodne stanovenej udalosti. [1, 2, 3]</p>
<p>Retrospektívne posúdenie zdravotnej dokumentácie mohlo ovplyvniť aj samotnú súvislosť s anamnézou. Pri opakovaných dýchacích ťažkostiach môže byť u človeka s predchádzajúcou pneumóniou dôvod na zobrazovacie vyšetrenie alebo prijatie do nemocnice silnejší. Ide o možné skreslenie záchytu, ktoré štúdia nemerala. Anamnéza môže zároveň zastupovať trvalú dispozíciu, napríklad chronickú pľúcnu chorobu alebo opakovanú aspiráciu. Odhad preto ponecháva otvorené, či sa dá riziko zmeniť zásahom do niektorej z týchto okolností. Súbor neumožňuje pripísať rozdiel konkrétnemu dialyzátoru, dávke dialýzy ani hemodiafiltrácii. [1, 2, 3, 5, 6]</p>
<h2>Čo z údajov o železe vyplýva pre dialyzačné stredisko</h2>
<p>Koncentrácia železa v sére sa môže znížiť pri zápale aj bez vyčerpania zásob. Hepcidín obmedzuje uvoľňovanie železa a jeho dostupnosť pre erytropoézu. Východiskový odber preto môže odzrkadľovať železom obmedzenú erytropoézu, systémový nedostatok železa alebo prechodný stav v čase odberu. Z jedného výsledku pri vstupe do štúdie sa nedá určiť poradie udalostí medzi zápalom, zhoršením celkového stavu a poklesom železa. Pri hodnotení anémie má väčšiu výpovednú hodnotu spoločné posúdenie hemoglobínu, feritínu, saturácie transferínu, ich vývoja a okolností odberu. Zistenie z kohorty neposkytuje samostatnú indikáciu na podanie železa pacientovi po pneumónii. [1, 10, 11]</p>
<p>V randomizovanej štúdii PIVOTAL, <em>Proactive IV Iron Therapy in Haemodialysis Patients</em>, dostávalo 2 141 pacientov jeden z dvoch režimov intravenózneho železa. Autori porovnali proaktívny režim s vyššími dávkami a reaktívny režim s nižšími dávkami. Pri mediáne sledovania 2,1 roka bolo v predšpecifikovanej sekundárnej analýze pre infekciu hospitalizovaných 323 z 1 093 (29,6 %) oproti 307 z 1 048 (29,3 %). Pomer hazardov bol 0,99 (95 % interval spoľahlivosti 0,82 až 1,16). Rozdiel medzi režimami sa nepreukázal. Pacienti s aktívnou infekciou pri nábore boli vylúčení a protokol vyžadoval vynechať železo pri novej infekcii, ak skúšajúci považoval podanie za nevhodné. Výsledok sa týka porovnania dvoch režimov počas liečby anémie. Pre podanie železa počas prebiehajúcej systémovej infekcie je jeho použiteľnosť obmedzená samotným protokolom. [7, 8]</p>
<p>Primárny ukazovateľ spájal úmrtie s vybranými závažnými kardiovaskulárnymi príhodami. Hospitalizácia pre infekciu bola bezpečnostný ukazovateľ, ktorý protokol plánoval analyzovať osobitne. Táto analýza zahŕňala infekcie z ktoréhokoľvek zdroja a výsledok sa vzťahuje na skúšané dávkovacie režimy v spoločnej kohorte. PIVOTAL skúšal účinok prideleného režimu. Nakayama a spoluautori porovnávali budúci výskyt pneumónie podľa koncentrácie nameranej pri zaradení do kohorty. Keby sme z výsledku kohorty usudzovali na účinok podania železa, považovali by sme marker stavu pacienta za skúšanú intervenciu. [1, 7, 8]</p>
<p>V širšej metaanalýze Akshaya Shaha a spoluautorov sa pri intravenóznom železe oproti perorálnemu železu alebo bez jeho podávania pozoroval vyšší výskyt infekcií. Opravená analýza uvádza pomer rizík 1,16 (95 % interval spoľahlivosti 1,03 až 1,29), čo zodpovedalo 16 osobám s infekciou navyše na 1 000 liečených (95 % interval spoľahlivosti 3 až 29). Pri obmedzení na štúdie bez vysokého rizika skreslenia interval zahŕňal aj neprítomnosť rozdielu. Zahrnuté štúdie sledovali rôzne populácie a používali rôzne definície infekcie. Pri porovnaní s PIVOTAL treba zohľadniť rozdielne komparátory. Pri priamom porovnaní dvoch intravenóznych režimov sa totiž skúma rozdiel vyvolaný stratégiou dávkovania, zatiaľ čo pri porovnaní s perorálnym železom alebo bez železa sa skúma aj rozdiel podľa cesty podania či samotnej expozície. Ani jeden z týchto výsledkov nemeria účinok korekcie nízkeho sérového železa na recidívu bakteriálnej pneumónie. [7, 8, 9]</p>
<p>Usmernenie organizácie <em>Kidney Disease: Improving Global Outcomes</em> (KDIGO) z roku 2026 v praktickom bode 2.8 navrhuje pri systémovej infekcii zvážiť dočasné pozastavenie liečby železom. Keď sa stav upraví, o ďalšom postupe pomáha rozhodnúť vývoj anémie a ukazovateľov železa. Americký komentár iniciatívy <em>Kidney Disease Outcomes Quality Initiative</em> (KDOQI) podporuje proaktívnu stratégiu intravenózneho železa pri hemodialýze v kontexte liečby anémie. Dôvodom pre jej využitie zostáva liečba anémie podľa ukazovateľov železa a klinického stavu. [7, 8, 10, 11]</p>
<h2>Po návrate z nemocnice</h2>
<p>Pre slovenské dialyzačné stredisko je praktickým podnetom získať po hospitalizácii informáciu o type pneumónie, opakovaných epizódach a podozrení na aspiráciu. Ak prepúšťacia správa uvádza poruchu prehĺtania, zhoršenú sebestačnosť alebo potrebu pomoci pri jedle, tím môže cielene posúdiť funkčný stav alebo zabezpečiť vyšetrenie prehĺtania. Vhodné je preveriť zdokumentovaný stav očkovania a existujúci plán starostlivosti. Ide o klinickú interpretáciu pozorovaného rizika. Kohorta účinok takéhoto postupu netestovala a stav očkovania nebol systematicky zaznamenaný. Pneumokoková vakcinácia a posúdenie rizika aspirácie riešia rôzne klinické otázky. V zázname po prepustení majú preto samostatný význam informácie o očkovaní aj o okolnostiach, pri ktorých sa aspirácia predpokladala. Pri opakovaných epizódach by pomohlo zachytiť, či vznikli po podobnom podnete a či sa zmenila potreba pomoci pri jedení. [1, 5, 6, 12]</p>
<p>Nemecká prospektívna multicentrická štúdia DOPPIO porovnávala výskyt pneumónie u pacientov liečených hemodialýzou podľa času od pneumokokového očkovania. Protokol uviedol 792 zaradených pacientov. ClinicalTrials.gov evidoval štúdiu ako ukončenú. K 17. decembru 2026 register neobsahoval výsledky. Primárnym ukazovateľom je výskyt pneumónie. Koncentrácie protilátok patria medzi doplnkové ukazovatele. Tento rozdiel má význam aj po transplantácii. V malej sérologickej práci s 30 pacientmi liečenými dialýzou a 31 príjemcami transplantovanej obličky sa odpoveď líšila podľa skupiny a sérotypu. Meranie protilátok preto nemôže samo doložiť, koľkým hospitalizáciám sa predíde ani určiť termín preočkovania konkrétneho pacienta. [12, 14]</p>
<p>Pacienti s pokročilou chronickou chorobou obličiek pred začatím dialýzy vyžadujú samostatnú interpretáciu. V inej japonskej štúdii boli všetci už hospitalizovaní pre pneumóniu a mali chronickú chorobu obličiek v štádiu 5. Autori skúmali vzťah medzi predtým začatou hemodialýzou a úmrtím počas hospitalizácie. Zo štúdie s výberom podmieneným hospitalizáciou sa nedá určiť, ako začatie dialýzy ovplyvní pravdepodobnosť vzniku pneumónie. Päťročný odhad z Nakayamovho strediska sa takisto nevzťahuje na peritoneálnu dialýzu ani na príjemcov obličkového štepu. Pri krehkých pacientoch v hemodialyzačnom programe zostáva prínos cielenej prevencie po prvej pneumónii otázkou pre prospektívne skúšanie. [1, 3, 6, 13, 14]</p>
<p>Pri hodnotení starostlivosti je užitočné sledovať recidívy oddelene od prvých epizód. Pokles prvých hospitalizácií môže odrážať zmenu v prijímaní pacientov, kým počet recidív závisí aj od toho, koľkí pacienti prvú epizódu prežili a zostali v sledovaní. Ak má stredisko údaje aj z nemocníc, kam bežne odosiela pacientov, môže pre vlastné porovnanie použiť rovnakú definíciu udalosti a zaznamenať úmrtie pred pneumóniou. Takýto opis vlastnej populácie pomôže rozhodnúť, či treba podrobnejšie preskúmať napríklad opakované aspirácie. Samotné porovnanie ročných počtov pred zmenou starostlivosti a po nej nedokazuje účinnosť tej zmeny. Pri výskume preventívnych opatrení má zmysel okrem prvej pneumónie vopred určiť aj recidívy, hospitalizácie a úmrtia. [1, 2, 6, 12]</p>
<p>Pri ďalšom výskume by pomohlo zachytiť prvé aj opakované epizódy, oddeliť komunitný a nemocničný vznik, doložiť mieru istoty aspirácie a zbierať opakované údaje o zápale, výžive a liečbe železom. Potom bude možné zistiť, či jediný vstupný odber pridáva prognostickú informáciu k prekonanej pneumónii, krehkosti a komorbiditám. Pre dnešné klinické rozhodnutie má najväčšiu cenu prečítať si správu z predchádzajúcej hospitalizácie a zistiť, ktoré okolnosti infekcie pretrvávajú po návrate na dialýzu. Pri ďalšom podávaní železa po systémovej infekcii sa treba opierať o vyšetrenie anémie a o stav pacienta po odznení infekcie. [1, 5, 6, 8, 10]</p>
<h2>Zdroje</h2>
<ol>
<li><small><em>Kenta Nakayama, Futoshi Kawaura, Takuya Kishi, Tomohiro Imamura, Kohei Yamanouchi, Ayako Matsuo, Naoko Aragane, Akira Kitajima, Kazuma Fujimoto, Ayako Takamori, Koichiro Takahashi. Hospital-treated bacterial pneumonia in patients undergoing maintenance hemodialysis: A 7-year retrospective cohort study at a regional core hospital in Japan. Drug Discoveries &amp; Therapeutics. 2026. Online vydanie zo 16. decembra, článok 2026.01075, str. P1 až P12. <a href="https://doi.org/10.5582/ddt.2026.01075" target="_blank" rel="noopener noreferrer">DOI 10.5582/ddt.2026.01075</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43199136/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.jstage.jst.go.jp/article/ddt/advpub/0/advpub_2026.01075/_article" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Y. Slinin, R.N. Foley, A.J. Collins. Clinical epidemiology of pneumonia in hemodialysis patients: the USRDS waves 1, 3, and 4 study. Kidney International. 2006, 70(6), 1135 až 1141. <a href="https://doi.org/10.1038/sj.ki.5001714" target="_blank" rel="noopener noreferrer">DOI 10.1038/sj.ki.5001714</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/16871243/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253815520723" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Haifeng Guo, Jiannong Liu, Allan J. Collins, Robert N. Foley. Pneumonia in incident dialysis patients: the United States Renal Data System. Nephrology Dialysis Transplantation. 2008, 23(2), 680 až 686. <a href="https://doi.org/10.1093/ndt/gfm474" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfm474</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/18029368/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/ndt/article-lookup/doi/10.1093/ndt/gfm474" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Xiao Hua Yang, Ju Zhang, Xi Sheng Xie, Wen Wu Tang. Development and external validation of a multivariate model for predicting pneumonia in patients receiving maintenance hemodialysis: a retrospective study. PeerJ. 2025, 13, e20070. <a href="https://doi.org/10.7717/peerj.20070" target="_blank" rel="noopener noreferrer">DOI 10.7717/peerj.20070</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41084626/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://peerj.com/articles/20070" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12515429/" target="_blank" rel="noopener noreferrer">Plný text v PubMed Central</a></em></small></li>
<li><small><em>Kosei Yamaguchi, Mineaki Kitamura, Takahiro Takazono, Shuntaro Sato, Kazuko Yamamoto, Satoko Notomi, Kenji Sawase, Takashi Harada, Satoshi Funakoshi, Hiroshi Mukae, Tomoya Nishino. Association between the psoas muscle index and hospitalization for pneumonia in patients undergoing hemodialysis. BMC Nephrology. 2021, 22(1), 394. <a href="https://doi.org/10.1186/s12882-021-02612-7" target="_blank" rel="noopener noreferrer">DOI 10.1186/s12882-021-02612-7</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34837968/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://link.springer.com/article/10.1186/s12882-021-02612-7" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8627609/" target="_blank" rel="noopener noreferrer">Plný text v PubMed Central</a></em></small></li>
<li><small><em>Kazufumi Takada, Kazumasa Ogawa, Atsushi Miyamoto, Hiroshi Nakahama, Shuhei Moriguchi, Kyoko Murase, Shigeo Hanada, Hisashi Takaya, Meiyo Tamaoka, Daiya Takai. Risk factors and interventions for developing recurrent pneumonia in older adults. ERJ Open Research. 2023, 9(3), 00516-2022. <a href="https://doi.org/10.1183/23120541.00516-2022" target="_blank" rel="noopener noreferrer">DOI 10.1183/23120541.00516-2022</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37143835/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://publications.ersnet.org/lookup/doi/10.1183/23120541.00516-2022" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10152262/" target="_blank" rel="noopener noreferrer">Plný text v PubMed Central</a></em></small></li>
<li><small><em>Iain C. Macdougall, Claire White, Stefan D. Anker, Sunil Bhandari, Kenneth Farrington, Philip A. Kalra, John J.V. McMurray, Heather Murray, Charles R.V. Tomson, David C. Wheeler, Christopher G. Winearls, Ian Ford, PIVOTAL Investigators and Committees. Intravenous Iron in Patients Undergoing Maintenance Hemodialysis. The New England Journal of Medicine. 2019, 380(5), 447 až 458. <a href="https://doi.org/10.1056/NEJMoa1810742" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa1810742</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30365356/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa1810742" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Iain C. Macdougall, Sunil Bhandari, Claire White, Stefan D. Anker, Kenneth Farrington, Philip A. Kalra, Patrick B. Mark, John J. V. McMurray, Chante Reid, Michele Robertson, Charles R.V. Tomson, David C. Wheeler, Christopher G. Winearls, Ian Ford, on behalf of the PIVOTAL Investigators and Committees. Intravenous Iron Dosing and Infection Risk in Patients on Hemodialysis: A Prespecified Secondary Analysis of the PIVOTAL Trial. Journal of the American Society of Nephrology. 2020, 31(5), 1118 až 1127. <a href="https://doi.org/10.1681/ASN.2019090972" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.2019090972</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32253271/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ovid.com/jnls/jasn/abstract/10.1681/asn.2019090972~intravenous-iron-dosing-and-infection-risk-in-patients-on" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC7217408/" target="_blank" rel="noopener noreferrer">Plný text v PubMed Central</a></em></small></li>
<li><small><em>Akshay A. Shah, Killian Donovan, Claire Seeley, Edward A. Dickson, Antony J. R. Palmer, Carolyn Doree, Susan Brunskill, Jack Reid, Austin G. Acheson, Anita Sugavanam, Edward Litton, Simon J. Stanworth. Risk of Infection Associated With Administration of Intravenous Iron: A Systematic Review and Meta-analysis. JAMA Network Open. 2021, 4(11), e2133935. <a href="https://doi.org/10.1001/jamanetworkopen.2021.33935" target="_blank" rel="noopener noreferrer">DOI 10.1001/jamanetworkopen.2021.33935</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34767026/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://jamanetwork.com/journals/jamanetworkopen/fullarticle/2786031" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8590171/" target="_blank" rel="noopener noreferrer">Plný text v PubMed Central</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) Anemia Work Group. KDIGO 2026 Clinical Practice Guideline for the Management of Anemia in Chronic Kidney Disease (CKD). Kidney International. 2026, 109(1S), S1 až S99. <a href="https://doi.org/10.1016/j.kint.2025.06.006" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2025.06.006</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41485812/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253825004958" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://kdigo.org/wp-content/uploads/2026/04/KDIGO-2026-Anemia-in-CKD-Guideline.pdf" target="_blank" rel="noopener noreferrer">Oficiálny plný text</a></em></small></li>
<li><small><em>Diana I. Jalal, Nisha Bansal, Monique E. Cho, Steven Fishbane, Orlando M. Gutierrez, Csaba P. Kovesdy, Abhijit Kshirsagar, Bruce Spinowitz, Jay Wish. KDOQI US Commentary on the KDIGO 2026 Clinical Practice Guideline for the Management of Anemia in CKD. American Journal of Kidney Diseases. 2026, 88(1), 1 až 17. <a href="https://doi.org/10.1053/j.ajkd.2026.03.036" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2026.03.036</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42095795/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638626008413" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://kdigo.org/wp-content/uploads/2026/06/KDOQI-US-Commentary-on-KDIGO-2026-Anemia-Guideline.pdf" target="_blank" rel="noopener noreferrer">Plný text</a></em></small></li>
<li><small><em>Sibylle Mellinghoff, Gero von Gersdorff, Caroline Bruns, Kerstin Albus, Vassiliki Dimitriou, Angela Steinbach, Mathias Schaller, Jörg Janne Vehreschild, Oliver A. Cornely, Blasius Janusch Liss. Duration of Protection From Pneumonia After Pneumococcal Vaccination in Hemodialysis Patients (DOPPIO): Protocol for a Prospective Multicenter Study. JMIR Research Protocols. 2023, 12, e45712. <a href="https://doi.org/10.2196/45712" target="_blank" rel="noopener noreferrer">DOI 10.2196/45712</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37436797/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.researchprotocols.org/2023/1/e45712" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10372763/" target="_blank" rel="noopener noreferrer">Plný text v PubMed Central</a> · <a href="https://clinicaltrials.gov/study/NCT03350425" target="_blank" rel="noopener noreferrer">Register ClinicalTrials.gov</a></em></small></li>
<li><small><em>Daisuke Takada, Susumu Kunisawa, Kiyohide Fushimi, Yuichi Imanaka. Previously-initiated hemodialysis as prognostic factor for in-hospital mortality in pneumonia patients with stage 5 chronic kidney disease: Retrospective database study of Japanese hospitals. PLOS ONE. 2019, 14(2), e0213105. <a href="https://doi.org/10.1371/journal.pone.0213105" target="_blank" rel="noopener noreferrer">DOI 10.1371/journal.pone.0213105</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30818331/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.plos.org/plosone/article?id=10.1371/journal.pone.0213105" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC6394945/" target="_blank" rel="noopener noreferrer">Plný text v PubMed Central</a></em></small></li>
<li><small><em>Sophie Novelli, Aimé Nun, Antoine Cases, Mathilde Bahuaud, Lucie Chevrier, Séverine Beaudreuil. Immunogenicity of sequential conjugate and non-conjugate pneumococcal vaccination in dialysis patients and kidney transplant recipients: a 12-month serological follow-up. Frontiers in Immunology. 2026, 17, 1906893. <a href="https://doi.org/10.3389/fimmu.2026.1906893" target="_blank" rel="noopener noreferrer">DOI 10.3389/fimmu.2026.1906893</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42923341/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.frontiersin.org/journals/immunology/articles/10.3389/fimmu.2026.1906893/full" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13687303/" target="_blank" rel="noopener noreferrer">Plný text v PubMed Central</a></em></small></li>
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
    'log_prefix' => 'add_bakterialna-pneumonia-pri-hemodialyze_article',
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
