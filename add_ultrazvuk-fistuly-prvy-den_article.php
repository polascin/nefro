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
    'title'        => 'Čo predpovie ultrazvuk fistuly prvý deň po operácii',
    'slug'         => 'ultrazvuk-fistuly-prvy-den',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'V kohorte HFM zvýšil ultrazvuk fistuly z prvého pooperačného dňa AUC predikčných modelov o 0,06 až 0,11. Najväčší prírastok sa týkal sonografického dozretia. Klinický prínos plošného vyšetrenia v tomto termíne zostáva nepreukázaný.',
    'content'      => <<<'HTML'
<p>V analýze dozrievania autológnej arteriovenóznej fistuly (AVF) spresnili ultrazvukové merania z prvého pooperačného dňa predikciu založenú na predoperačných údajoch. V analýze Michaela Allona a spoluautorov bol prírastok najväčší pri predikcii sonograficky definovaného dozretia v šiestom týždni. Pri predikcii skutočného používania fistuly na hemodialýzu bol menší. Prínos plošného vyšetrenia pre pacientov zostáva otvorený. Posúdiť ho možno porovnaním postupov, pri ktorých výsledok vyšetrenia ovplyvní ďalšiu starostlivosť. [1, 6, 7]</p>
<figure>
<img src="img/ultrazvuk-fistuly-prvy-den.png" alt="Tyrkysová línia toku pretínaná vejárikom vĺn ako abstraktný motív ultrazvukového vyšetrenia fistuly." width="1600" height="1000">
<figcaption>
Na ilustrácii sa vejár ultrazvukových vĺn pretína s tyrkysovou líniou znázorňujúcou prietok vo fistule.
</figcaption>
</figure>
<h2>Kedy prognóza mení starostlivosť</h2>
<p>Pri novej fistule najskôr hodnotíme priechodnosť a známky pooperačných komplikácií. Pri kontrolách posudzujeme vývoj fistuly a dostupnosť žily na punkciu. Podľa klinického nálezu dopĺňame ultrazvuk. Úspešné dozretie sa v praxi ukáže pri dialýze, keď sa prístup dá opakovane a spoľahlivo použiť na podanie predpísanej liečby. [2, 4, 10, 11]</p>
<p>Po vytvorení spojky sa zvýši prietok v odtokovej žile. Rozšírenie lúmenu je súčasťou cievnej prestavby, ktorá umožní použiť žilu ako dialyzačný prístup. Súvislosť medzi meraniami poskytuje nepriamy pohľad na mechanizmus cievnej prestavby. V analýze údajov zo štúdie dozrievania hemodialyzačných fistúl (<em>Hemodialysis Fistula Maturation</em>, HFM) sa vyššie vypočítané šmykové napätie pri stene cievy spájalo s neskorším zväčšením lúmenu a s klinickým dozretím bez predchádzajúceho zákroku. Tento nález je zlučiteľný s adaptačnou odpoveďou na nový režim prúdenia. Z pozorovanej asociácie nemožno určiť, či zásah do prietoku u jednotlivého pacienta vyvolá želanú prestavbu. [3, 5]</p>
<p>Prietok, priemer a hĺbka odpovedajú na rôzne otázky. Aj žila s priaznivým prietokom môže ležať hlboko a mať krátky úsek vhodný na punkciu. Pri hraničnom priemere má význam, ako sa mení v čase a čo ukazuje klinické vyšetrenie. Prietok vo fistule odhadnutý duplexným ultrazvukom vyjadruje prúdenie krvi v prístupe. Prietok nastavený na krvnej pumpe dialyzačného prístroja sa vzťahuje na mimotelový okruh. O pravidelnom používaní fistuly vypovedá aj to, či sa ju podarí spoľahlivo napojiť a podať predpísanú liečbu. [2, 4, 10, 11]</p>
<h2>Čo porovnával Allonov tím</h2>
<p>Autori znova analyzovali údaje prospektívnej kohorty HFM zo siedmich amerických centier. Pri pôvodnom nábore sa plánovalo jednoetapové vytvorenie autológnej fistuly na hornej končatine. Do kohorty vstupovali pacienti liečení dialýzou aj ľudia, u ktorých sa jej začatie očakávalo v priebehu troch mesiacov od operácie. Predoperačný model mal k dispozícii údaje pred vytvorením fistuly. Rozšírený model zahŕňal aj merania z prvého pooperačného dňa. Išlo o porovnanie predikčných modelov v observačnej kohorte. [1, 2]</p>
<p>Fyziologické dozretie autori určili z ultrazvuku v šiestom týždni. Vyžadovali priemer žily viac ako 6 mm, prietok viac ako 600 ml/min a hĺbku menej ako 6 mm. Klinické dozretie podľa abstraktu znamenalo súvislé používanie fistuly dlhšie ako štyri týždne v priebehu deviatich mesiacov po založení. Pri klinickom dozretí bez intervencie nesmel použitiu predchádzať zákrok na podporu dozretia. Celkové klinické dozretie zahŕňalo aj fistuly, ktoré začali slúžiť po takomto zákroku. Pôvodný protokol HFM navyše opisuje požiadavky na používanie dvoma ihlami a časové okno viazané aj na začatie dialýzy. Podrobnejšie kritériá pôvodného protokolu sa z abstraktu novej analýzy nedajú potvrdiť. [1, 2]</p>
<p>Z 602 zaradených účastníkov vstúpilo do analýzy 587 s údajmi o fyziologickom dozretí. Autori použili viacnásobnú imputáciu chýbajúcich údajov a logistickú regresiu so skupinovou penalizáciou na výber prediktorov. Penalizácia obmedzuje zložitosť modelu. Jej prítomnosť sama osebe nedokladá, že výsledný model bude fungovať v inom stredisku. Rozdiel medzi pôvodným a analyzovaným počtom účastníkov treba čítať spolu s podmienkou dostupného výsledku. Abstrakt neporovnáva vlastnosti účastníkov s dostupným výsledkom a bez neho. [1, 8, 9]</p>
<h2>Výsledok v troch mierkach</h2>
<p>Diskrimináciu autori vyjadrili plochou pod krivkou senzitivity a miery falošne pozitívnych výsledkov, skrátene AUC z anglického <em>area under the curve</em>. V tomto použití vyjadruje pravdepodobnosť, že model priradí vyššie skóre pacientovi so sledovaným výsledkom než pacientovi bez neho. Kalibrácia odpovedá na inú otázku. Ukazuje, či odhadované pravdepodobnosti zodpovedajú pozorovaným podielom pri podobných predikciách. Pre použitie prahu, pri ktorom by sa zmenil postup, potrebujeme aj údaj o dôsledkoch chybných predikcií. Pozvanie na skoršiu kontrolu má inú záťaž ako odoslanie na invazívne vyšetrenie. Aj pri rovnakej diskriminácii sa preto vhodný rozhodovací prah môže meniť podľa toho, aký krok by po prekročení prahu nasledoval. [1, 8, 9]</p>
<p>Pri modeloch založených na predoperačných údajoch uvádzame AUC s 95 % intervalom spoľahlivosti v zátvorke.</p>
<ul>
<li>Pre fyziologické dozretie v šiestom týždni bola AUC 0,74 (0,70 až 0,78).</li>
<li>Pre klinické dozretie bez intervencie do deviatich mesiacov bola AUC 0,69 (0,65 až 0,74).</li>
<li>Pre celkové klinické dozretie do deviatich mesiacov bola AUC 0,70 (0,65 až 0,75). [1]</li>
</ul>
<p>Po doplnení meraní z prvého dňa sa AUC zvýšila o 0,06 až 0,11 podľa hodnoteného výsledku (p &lt; 0,001). Najväčší prírastok patril fyziologickému dozretiu. Pri oboch klinických výsledkoch bol menší. Uvedené intervaly spoľahlivosti patria odhadom z predoperačných modelov. Verejný abstrakt nedáva k dispozícii odhad prírastku s intervalom spoľahlivosti pre každý výsledok samostatne. Prírastok AUC preto nemožno použiť ako absolútny rozdiel v miere zlyhania fistuly ani ako odhad počtu odvrátených katétrov. [1]</p>
<p>Medzi centrami sa podiel fyziologicky dozretých fistúl pohyboval od 23 do 48 %, klinicky dozretých bez intervencie od 28 do 68 % a celkovo klinicky dozretých od 62 do 88 %. Ide o rozpätia medzi strediskami. Bez menovateľov a údajov o skladbe pacientov z nich nemožno zostaviť spoľahlivý rebríček pracovísk. Rozdiely môžu súvisieť aj s tým, koho centrum operuje, kedy pristúpi k punkcii alebo k záchovnému výkonu a ako zaznamená úspešné používanie. Autori preukázali variabilitu výsledkov, jej príčiny zostávajú v tejto analýze otvorené. [1, 2, 4]</p>
<p>Fistuly na predlaktí mali oproti fistulám na ramene nižšiu šancu splniť fyziologický výsledok. Pomer šancí v modeli bol 0,15 s 95 % intervalom spoľahlivosti od 0,08 do 0,26. Pri klinickom dozrievaní sa asociácia oslabila. Výsledok sa vzťahuje na vopred zvolenú trojicu ultrazvukových prahov. Ako argument na uprednostnenie ramennej fistuly by opomínal anatómiu, očakávanú dĺžku liečby, preferencie pacienta a zachovanie možností pre ďalší prístup. [1, 10, 11]</p>
<p>Fyziologické dozretie sa posudzuje podľa neskoršieho stavu tej istej cievy, čiastočne pomocou veličín meraných už prvý deň. Silnejšia predikcia tohto výsledku je preto zrozumiteľná. Klinické dozretie okrem stavu cievy zahŕňa začiatok a priebeh dialýzy, opakovanú punkciu a rozhodnutia pracoviska o prípadných intervenciách. Jedným z ďalších krokov by bolo samostatne overiť, či skoré meranie zlepší predikciu pri konkrétnom rozhodnutí, napríklad pri výbere pacientov na skoršiu kontrolu pre pomalý vývoj. Z dostupného porovnania nemožno zistiť, aká časť takto vybraných pacientov má ovplyvniteľnú príčinu ani koľkí by dozreli bez zásahu. [1, 4, 6, 9]</p>
<h2>Načasovanie merania a hranice prahov</h2>
<p>Skorší rozbor HFM ukázal, že prietok a priemer v druhom týždni lepšie predikovali zodpovedajúce merania v šiestom týždni ako hodnoty z prvého dňa. V ďalšej analýze tej istej kohorty predikovali klinické dozretie prietok, priemer a hĺbka. Krížovo validovaná AUC pre klinické dozretie bez intervencie bola postupne 0,69, 0,74 a 0,79 pri meraní v prvý deň, v druhom a šiestom týždni. Pri celkovom klinickom dozretí boli príslušné hodnoty 0,69, 0,71 a 0,76. Neskorší obraz zachytáva ďalší priebeh prestavby. Presnejšia predikcia tesne pred rozhodnutím však môže prísť neskoro, ak je cieľom zachytiť príčinu veľmi skorej trombózy. Práce z HFM vychádzajú z tej istej kohorty a ukazujú rôzne stránky jedného súboru údajov. [2, 3, 4, 6]</p>
<p>Jednotný prah je praktický pri definovaní výsledku výskumu. Pri lôžku treba rátať s tým, že zmena klasifikačného prahu mení pomer medzi prehliadnutými prípadmi a zbytočnými poplachmi. V retrospektívnom kórejskom súbore Chaeho a spoluautorov klinicky dozrelo bez intervencie 366 z 509 hodnotiteľných fistúl. Prísnejšia dvojica prahov pre priemer a prietok, použitá bez hĺbky, mala vyššiu špecificitu a nižšiu senzitivitu ako miernejšie kritériá. Pri fistulách na predlaktí zachytila iba malú časť tých, ktoré klinicky dozreli. Výsledok sa vzťahuje na upravený dvojparametrový test v jednom centre. Pri prenose do praxe upozorňuje na omyl, ktorý vznikne, ak sa sonografická definícia začne používať ako univerzálna podmienka punkcie. [11, 13]</p>
<p>Otázke anatomických hraníc sa na portáli venuje samostatný <a href="https://nefro.polascin.net/article.php?slug=kriteria-dozrievania-avf-ultrazvuk-uab-kdoqi" target="_blank" rel="noopener noreferrer">rozbor kritérií dozrievania fistuly</a>. Tu je klinická otázka časová. Skoré meranie má pomôcť odhadnúť ďalší vývoj. Rozhodnutie o punkcii prichádza až pri hodnotení aktuálnej žily a potrieb pacienta. Tieto dve rozhodnutia môžu vyžadovať rozdielne údaje aj rozdielny prah istoty. [1, 11, 13]</p>
<p>Heindel a spoluautori skúmali výhradne rádiocefalické fistuly. V údajoch 704 pacientov z dvoch klinických skúšaní predikovali úspešné používanie dvoma ihlami počas najmenej 90 dní v priebehu prvého roka bez predchádzajúceho zákroku. Vo výslednom modeli zostali prietok, priemer odtokovej žily a neprítomnosť stenózy so zúžením lúmenu o viac ako 50 %. Tieto údaje pochádzali z ultrazvuku vo štvrtom až šiestom týždni. Štúdia pracovala s inou lokalitou, iným časom vyšetrenia a prísnejším výsledkom používania. Podporuje význam anatomických a prietokových údajov pri odhade dozrievania. Jej výsledok sa nedá priradiť k modelu Allonovho tímu ani použiť ako externé overenie jeho predikcií. [1, 9]</p>
<h2>Od predikcie k zmene sledovania</h2>
<p>Britská prospektívna kohorta <em>Surveillance of Arteriovenous Fistulae Using Ultrasound</em> (SONAR) zahŕňala 333 nových fistúl zo 17 pracovísk. Výsledky výskumných ultrazvukov boli pred liečebnými tímami skryté, no zistenú trombózu im výskumníci hlásili. Podľa sonografických kritérií dozrelo do desiateho týždňa 65,8 % fistúl. Modely z meraní v štvrtom týždni mali pozitívnu prediktívnu hodnotu pre nedozretie 60,6 % na zápästí a 66,7 % v lakťovej oblasti. 95 % intervaly spoľahlivosti boli široké, od 43,9 do 77,3 % a od 48,9 do 84,4 %. Pri praktickom použití by časť fistúl označených za rizikové aj tak dozrela. Termín kontroly zároveň ohraničil počet prípadov, v ktorých sa podľa výsledku dalo konať. Zo 57 fistúl, ktoré trombotizovali do desiateho týždňa, už 40 zlyhalo do vyšetrenia v štvrtom týždni. [6]</p>
<p>Han a spoluautori v jednom juhokórejskom centre randomizovali po 75 pacientov na rutinný alebo selektívny duplex. Klinické kontroly naplánovali na druhý, štvrtý a ôsmy týždeň. V selektívnej skupine pridali duplex pri podozrivom fyzikálnom náleze. Po ôsmich týždňoch nedozrelo 8 z 59 hodnotených fistúl pri rutinnom a 15 z 59 pri selektívnom vyšetrení, teda 13,6 % oproti 25,4 %. Rozdiel podľa zaokrúhlených mier bol 11,8 percentuálneho bodu v prospech rutinného vyšetrenia. Pomer šancí na zlyhanie dozretia bol 0,46, 95 % interval spoľahlivosti 0,18 až 1,19, p = 0,10. Interval je zlučiteľný s klinicky významným prínosom aj s nulovým účinkom či miernym zhoršením. V konečnej analýze chýbalo 32 zo 150 randomizovaných, čo ďalej oslabuje istotu. U pacientov, ktorí dovtedy nezačali dialýzu, posúdili dozretie sonograficky. Na podporu dozretia podstúpilo zákrok v oboch skupinách po 8 z 59 pacientov. Pomer šancí na zákrok bol 1,00 s 95 % intervalom spoľahlivosti od 0,35 do 2,87. Účinok na počet zákrokov tak zostáva neistý. Výsledok sa viaže na protokol, v ktorom sa pacienti z oboch skupín vracali na rovnako načasované klinické kontroly. [7]</p>
<p>Kramer a Cunningham opísali v jednom stredisku skúsenosť po zavedení viaczložkového postupu. Kritériá dozretia podľa protokolu splnilo 44 z 58 hodnotiteľných fistúl pred zmenou a 48 z 52 po zmene. Súčasne zaviedli štandardizáciu anastomózy, zaznamenávanie prietoku pri založení fistuly, plánované kontroly a pravidlá na záchovné zákroky. Za dozretie považovali pripravenosť na punkciu podľa kritérií pracoviska. Klinicky významné odcudzenie prietoku s ischémiou ruky v skupine po zmene nepozorovali (0 z 52), čo je opis bezpečnosti v malom súbore, bez spoľahlivého odhadu zriedkavých komplikácií. Kramer uviedol konzultačné vzťahy s výrobcami vrátane spoločnosti Sonavex. Výsledok je podnetom na kontrolované porovnanie celého postupu. Zásluhu jednotlivých zložiek vrátane načasovania ultrazvuku z takého porovnania dvoch období nemožno určiť. [14]</p>
<p>Rozdiely medzi štúdiami vyplývajú aj z toho, akú otázku si autori položili. Predikčná analýza odhaduje, koľko informácie pridá meranie. Zaslepená kohorta ukáže, čo by mohlo zostať prehliadnuté pri bežnom sledovaní. Randomizované porovnanie skúša celý reťazec od vyšetrenia po rozhodnutie a výsledok. Pri malej štúdii je dôležitý interval odhadu a počet nehodnotených pacientov. Výrazný rozdiel pred zavedením a po zavedení programu zase môže zahŕňať účinok ďalších súbežných zmien. Ani priaznivá predikcia, ani priaznivý výsledok viaczložkového programu zatiaľ neurčujú čistý prínos plošného duplexu už prvý deň. [1, 6, 7, 14]</p>
<h2>Odporúčania a použitie v stredisku</h2>
<p>Iniciatíva <em>Kidney Disease Outcomes Quality Initiative</em> (KDOQI) považuje podľa odborného konsenzu za primerané skontrolovať pooperačné komplikácie do dvoch týždňov a zhodnotiť dozrievanie AVF v štvrtom až šiestom týždni. Pri neuspokojivom vývoji odporúča ďalšie vyšetrenie. UK Kidney Association odporúča novú fistulu pravidelne hodnotiť pohľadom, pohmatom a posluchom, podľa potreby s ultrazvukom. Prvé posúdenie pripravenosti na punkciu u dospelého kladie medzi druhý a šiesty týždeň a pri pretrvávajúcej nezrelosti po šiestom týždni odporúča došetrenie. [10, 11]</p>
<p>Pri používanej fistule KDOQI hodnotí dôkazy o prínose rutinného prístrojového sledovania popri klinickom vyšetrení ako nedostatočné a neodporúča preventívnu angioplastiku stenózy bez klinických ukazovateľov. Toto stanovisko sa týka sledovania prístupu a liečby stenózy. Pooperačné vyšetrenie pre podozrenie na komplikáciu má vlastný dôvod. Ak po založení fistuly chýba očakávaný palpačný vír alebo vznikne podozrenie na ischémiu ruky, aktuálny klinický nález si vyžaduje zhodnotenie bez ohľadu na plánovanú kontrolu dozrievania. Samotné predikčné skóre dôvod na intervenciu neurčuje. [1, 10, 11]</p>
<p>Predstavme si pacienta, u ktorého po operácii namerali nižší prietok, než očakávali, a klinický nález sa ďalej vyvíja priaznivo. Jedno meranie v tejto situácii ešte neurčuje, že fistula zlyhá. Pri zhoršení palpačného alebo posluchového nálezu sa mení dôvod vyšetrenia. Duplex už slúži na objasnenie vzniknutej poruchy, napríklad na lokalizovanie možnej prekážky prítoku alebo odtoku. Klinická obava tak môže odôvodniť skoré vyšetrenie aj tam, kde plošné vyšetrenie všetkých pacientov nemá preukázaný prínos. [6, 7, 10, 11]</p>
<p>Dialyzačné stredisko sa môže s cievnym chirurgom dohodnúť na termíne kontroly, zodpovednosti za ňu a postupe pri neuspokojivom vývoji novej fistuly. Ide o praktické uplatnenie princípov citovaných odporúčaní. Pri objednaní duplexu má zmysel uviesť, či tím potrebuje vysvetliť slabý klinický nález, posúdiť dostupnosť žily na punkciu alebo vylúčiť príčinu nedostatočného prietoku. Sonografický opis môže potom oddeliť prietok, priemer a hĺbku od otázky, či je prítomná anatomická prekážka. Užitočné je aj zaznamenať, či vyšetrenie viedlo k zmene termínu prvej punkcie, k opakovanej kontrole alebo ku konzultácii. Tak sa dá spätne posúdiť, ktoré vyšetrenia ovplyvnili starostlivosť. [10, 11]</p>
<h2>Komu možno výsledok preniesť</h2>
<p>Najbližšie k súboru HFM je dospelý s chirurgicky vytvorenou autológnou fistulou na hornej končatine, ktorý už hemodialýzu podstupuje alebo ju pravdepodobne začne v blízkom čase. Pre pacienta dialyzovaného cez katéter má vývoj fistuly bezprostredné dôsledky. Predikčný model však neposkytuje čas bezpečného odstránenia katétra. Relevantné je skutočné opakované používanie fistuly a zvládnutie predpísanej dialýzy. Výsledok tejto kohorty sa priamo nevzťahuje na protézový prístup ani na fistulu vytvorenú endovaskulárne. [1, 2, 10, 11]</p>
<p>Pri pokročilej chronickej chorobe obličiek najprv rozhodujeme o čase vytvorenia prístupu. Závisí od očakávaného začiatku hemodialýzy, plánovanej modality a prípravy na transplantáciu. Pacient môže mať priechodnú, sonograficky priaznivú fistulu a zatiaľ ju nepotrebuje použiť. Analýzu používania ďalej ovplyvňuje možnosť preemptívnej transplantácie. Výsledky HFM neposkytujú odpoveď na to, či po transplantácii existujúcu fistulu zachovať alebo uzavrieť. [1, 2, 10, 11]</p>
<p>Pôvodná kohorta pri nábore vyžadovala odhad prežitia najmenej deväť mesiacov. Pri ešte nezačatej dialýze platilo vekové obmedzenie pod 80 rokov. Aj samotná schopnosť absolvovať výskumné návštevy mohla zvýhodniť mobilnejších pacientov. U krehkého človeka sa preto pomer prínosu vyšetrenia k záťaži posudzuje individuálne. Prakticky zaváži dostupnosť pracoviska, liečebný plán a možnosť vykonať zákrok, ak vyšetrenie odhalí odstrániteľnú príčinu nedostatočného dozrievania. Analýza HFM samostatný výsledok pre krehkých pacientov neuvádza. [1, 2, 10, 11]</p>
<h2>Čo ešte treba overiť</h2>
<p>Systematický prehľad Menga a Ho zahŕňal 14 prác o predikčných modeloch dozrievania alebo priechodnosti fistuly. V 12 hodnotili riziko skreslenia ako vysoké alebo nejasné. Pri jednom skóre po prenose do iných súborov klesol ukazovateľ diskriminácie, takzvaná C-štatistika, na 0,519 až 0,53. Pre nový model preto záleží na nezávislom porovnaní, na kalibrácii v cieľovej populácii a na vopred určenom postupe pri rizikovom výsledku. Rozpätie podielov dozretých fistúl medzi centrami v HFM ukazuje, prečo na tom v tomto prípade záleží. [1, 8, 9]</p>
<p>Ďalšia syntéza, systematický prehľad a metaanalýza Minghua Hana a spoluautorov, našla 28 modelov v 25 prácach o zlyhaní autológnej fistuly pri dlhodobej hemodialýze. Súhrnná AUC piatich validačných modelov bola 0,80 (95 % interval spoľahlivosti 0,79 až 0,81). Autori zároveň označili všetky zahrnuté práce za vysoko rizikové z hľadiska skreslenia. Presný súhrnný odhad preto poskytuje obraz o diskriminácii vybraných modelov v publikovaných súboroch. Odhad nehovorí, akú pravdepodobnosť má pacient v konkrétnom centre, a nehodnotí užitočnosť merania prvý deň. [12]</p>
<p>Verejne dostupný abstrakt práce Allona a spoluautorov stačí na overenie troch definícií, diskriminácie predoperačných modelov a rozpätia prírastku po doplnení ultrazvuku. V abstrakte chýbajú výsledky kalibrácie, menovatele jednotlivých výsledkov a podrobnosti o spracovaní chýbajúcich údajov. Z abstraktu nemožno posúdiť, či model poskytuje použiteľné individuálne pravdepodobnosti v inom centre, ani odvodiť pravidlo, ktoré by určovalo konkrétny zákrok. Pri rozhodovaní o zavedení režimu je navyše potrebné sledovať skoršie opakované používanie bez katétra, neúspešné punkcie, komplikácie a počty vyšetrení a záchovných zákrokov. Samotný vzostup AUC tieto výsledky nenahrádza. [1, 6, 7, 8, 9]</p>
<p>Registrovaná randomizovaná štúdia NCT06190717 porovnáva štandardnú starostlivosť so sledovaním pomocou automatizovaného ultrazvukového systému s implantátom približne každé dva týždne. Hodnotí čas do klinického dozretia aj bezpečnosť. Pri kontrole registra ešte prebiehal nábor a výsledky neboli zverejnené. Budúce skúšanie bežného duplexu v prvý deň by malo určiť, ktorým pacientom skoršie zistenie umožní účinný zásah a koľko vyšetrení alebo výkonov tento postup vyvolá. [6, 7, 15]</p>
<h2>Zdroje</h2>
<ol>
<li><small><em>Michael Allon, Nora Fino, Guo Wei, Hannah Northrup, Yan-Ting Shiu. Prediction Models for Hemodialysis Arteriovenous Fistula Maturation: Comparing Preoperative Factors Alone or with One-Day Postoperative Measurements. Kidney360. 2026, online 17. decembra 2026. <a href="https://doi.org/10.34067/kid.0000001503" target="_blank" rel="noopener noreferrer">DOI 10.34067/KID.0000001503</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43203845/" target="_blank" rel="noopener noreferrer">PMID 43203845</a> · <a href="https://www.ovid.com/jnls/kidney360/fulltext/10.34067/kid.0000001503~prediction-models-for-hemodialysis-arteriovenous-fistula" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</em></small></li>
<li><small><em>Laura M. Dember, Peter B. Imrey, Gerald J. Beck, Alfred K. Cheung, Jonathan Himmelfarb, Thomas S. Huber, John W. Kusek, Prabir Roy-Chaudhury, Miguel A. Vazquez, Charles E. Alpers, Michelle L. Robbin, Joseph A. Vita, Tom Greene, Jennifer J. Gassman, Harold I. Feldman, Hemodialysis Fistula Maturation Study Group. Objectives and Design of the Hemodialysis Fistula Maturation Study. Am J Kidney Dis. 2014, 63 (1), 104 až 112. <a href="https://doi.org/10.1053/j.ajkd.2013.06.024" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2013.06.024</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/23992885/" target="_blank" rel="noopener noreferrer">PMID 23992885</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638613010780" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC4134933/" target="_blank" rel="noopener noreferrer">Plný text</a>.</em></small></li>
<li><small><em>Michelle L. Robbin, Tom Greene, Alfred K. Cheung, Michael Allon, Scott A. Berceli, James S. Kaufman, Matthew Allen, Peter B. Imrey, Milena K. Radeva, Yan-Ting Shiu, Heidi R. Umphrey, Carlton J. Young, Hemodialysis Fistula Maturation Study Group. Arteriovenous Fistula Development in the First 6 Weeks after Creation. Radiology. 2016, 279 (2), 620 až 629. <a href="https://doi.org/10.1148/radiol.2015150385" target="_blank" rel="noopener noreferrer">DOI 10.1148/radiol.2015150385</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/26694050/" target="_blank" rel="noopener noreferrer">PMID 26694050</a> · <a href="https://pubs.rsna.org/doi/10.1148/radiol.2015150385" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC4851120/" target="_blank" rel="noopener noreferrer">Plný text</a>.</em></small></li>
<li><small><em>Michelle L. Robbin, Tom Greene, Michael Allon, Laura M. Dember, Peter B. Imrey, Alfred K. Cheung, Jonathan Himmelfarb, Thomas S. Huber, James S. Kaufman, Milena K. Radeva, Prabir Roy-Chaudhury, Yan-Ting Shiu, Miguel A. Vazquez, Heidi R. Umphrey, Lauren Alexander, Carl Abts, Gerald J. Beck, John W. Kusek, Harold I. Feldman, the Hemodialysis Fistula Maturation Study Group. Prediction of Arteriovenous Fistula Clinical Maturation from Postoperative Ultrasound Measurements: Findings from the Hemodialysis Fistula Maturation Study. J Am Soc Nephrol. 2018, 29 (11), 2735 až 2744. <a href="https://doi.org/10.1681/ASN.2017111225" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.2017111225</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30309898/" target="_blank" rel="noopener noreferrer">PMID 30309898</a> · <a href="https://www.ovid.com/jnls/jasn/abstract/10.1681/asn.2017111225~prediction-of-arteriovenous-fistula-clinical-maturation-from" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC6218859/" target="_blank" rel="noopener noreferrer">Plný text</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC7062228/" target="_blank" rel="noopener noreferrer">Oprava</a>.</em></small></li>
<li><small><em>Yong He, Guo Wei, Tom Greene, Peter B. Imrey, Hannah Northrup, Milena K. Radeva, Gerald J. Beck, Jennifer J. Gassman, Larry W. Kraiss, Michelle Robbin, Prabir Roy-Chaudhury, Alfred K. Cheung, Scott A. Berceli, Yan-Ting Shiu, the Hemodialysis Fistula Maturation (HFM) Study Group. Hemodynamics are associated with subsequent lumen remodeling and clinical maturation of hemodialysis arteriovenous fistula. Sci Rep. 2025, 15 (1), 6131. <a href="https://doi.org/10.1038/s41598-025-89896-z" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41598-025-89896-z</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39972115/" target="_blank" rel="noopener noreferrer">PMID 39972115</a> · <a href="https://www.nature.com/articles/s41598-025-89896-z" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</em></small></li>
<li><small><em>James Richards, Dominic Summers, Anna Sidders, Elisa Allen, Helen Thomas, Mohammed Ayaz Hossain, Subhankar Paul, Matthew Slater, Matthew Bartlett, Regin Lagaac, Emma Laing, Valerie Hopkins, Chloe Fitzpatrick-Creamer, Cara Hudson, Joseph Parsons, Sam Turner, Andrew Tambyraja, Subash Somalanka, James Hunter, Sam Dutta, Neil Hoye, Sarah Lawman, Tracey Salter, Mohammed Aslam, Atul Bagul, Rajesh Sivaprakasam, George Smith, Zia Moinuddin, Simon Knight, Nicholas Barnett, Reza Motallebzadeh, Gavin J. Pettigrew, on behalf of the SONAR trial group. Early Ultrasound Surveillance of Newly-Created Hemodialysis Arteriovenous Fistula. Kidney Int Rep. 2024, 9 (4), 1005 až 1019. <a href="https://doi.org/10.1016/j.ekir.2024.01.011" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2024.01.011</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38765580/" target="_blank" rel="noopener noreferrer">PMID 38765580</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2468024924000111" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://discovery.ucl.ac.uk/id/eprint/10186699/1/1-s2.0-S2468024924000111-main.pdf" target="_blank" rel="noopener noreferrer">Otvorený plný text</a>.</em></small></li>
<li><small><em>Ahram Han, Seung-Kee Min, Mi-Sook Kim, Kwon Wook Joo, Jungsun Kim, Jongwon Ha, Joongyub Lee, Sang-Il Min. A Prospective, Randomized Trial of Routine Duplex Ultrasound Surveillance on Arteriovenous Fistula Maturation. Clin J Am Soc Nephrol. 2016, 11 (10), 1817 až 1824. <a href="https://doi.org/10.2215/CJN.00620116" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.00620116</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/27559057/" target="_blank" rel="noopener noreferrer">PMID 27559057</a> · <a href="https://www.ovid.com/jnls/cjasn/abstract/10.2215/cjn.00620116~a-prospective-randomized-trial-of-routine-duplex-ultrasound" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC5053780/" target="_blank" rel="noopener noreferrer">Plný text</a>.</em></small></li>
<li><small><em>Lingyan Meng, Pei Ho. A systematic review of prediction models on arteriovenous fistula: Risk scores and machine learning approaches. J Vasc Access. 2025, 26 (3), 735 až 746. <a href="https://doi.org/10.1177/11297298241237830" target="_blank" rel="noopener noreferrer">DOI 10.1177/11297298241237830</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38658814/" target="_blank" rel="noopener noreferrer">PMID 38658814</a> · <a href="https://journals.sagepub.com/doi/10.1177/11297298241237830" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</em></small></li>
<li><small><em>Patrick Heindel, Tanujit Dey, Jessica D. Feliz, Dirk M. Hentschel, Deepak L. Bhatt, Mohammed Al-Omran, Michael Belkin, C. Keith Ozaki, Mohamad A. Hussain. Predicting radiocephalic arteriovenous fistula success with machine learning. NPJ Digit Med. 2022, 5 (1), 160. <a href="https://doi.org/10.1038/s41746-022-00710-w" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41746-022-00710-w</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36280681/" target="_blank" rel="noopener noreferrer">PMID 36280681</a> · <a href="https://www.nature.com/articles/s41746-022-00710-w" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</em></small></li>
<li><small><em>Charmaine E. Lok, Thomas S. Huber, Timmy Lee, Surendra Shenoy, Alexander S. Yevzlin, Kenneth Abreo, Michael Allon, Arif Asif, Brad C. Astor, Marc H. Glickman, Janet Graham, Louise M. Moist, Dheeraj K. Rajan, Cynthia Roberts, Tushar J. Vachharajani, Rudolph P. Valentini, National Kidney Foundation. KDOQI Clinical Practice Guideline for Vascular Access: 2019 Update. Am J Kidney Dis. 2020, 75 (4 Suppl 2), S1 až S164. <a href="https://doi.org/10.1053/j.ajkd.2019.12.001" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2019.12.001</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32778223/" target="_blank" rel="noopener noreferrer">PMID 32778223</a> · <a href="https://www.ajkd.org/article/S0272-6386(19)31137-0/fulltext" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://www.kidney.org/sites/default/files/2026-07/2019-kdoqi-guideline-vascular-access.pdf" target="_blank" rel="noopener noreferrer">Oficiálne úplné znenie s opravou</a>.</em></small></li>
<li><small><em>Emma Aitken, Hameed Anijeet, Damien Ashby, Wayne Barrow, Francis Calder, Brett Dowds, Catherine Fielding, James Gilbert, Rob Jones, Narayan Karunanithy, Zaib Khawaja, Emma Roberts, Mike Robson, Rukshana Shroff, Hannah Stacey, Peter Thomson, Dan Waters. UK Kidney Association Clinical Practice Guideline on vascular access for haemodialysis. BMC Nephrol. 2025, 26 (1), 461. <a href="https://doi.org/10.1186/s12882-025-04374-y" target="_blank" rel="noopener noreferrer">DOI 10.1186/s12882-025-04374-y</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40813633/" target="_blank" rel="noopener noreferrer">PMID 40813633</a> · <a href="https://link.springer.com/article/10.1186/s12882-025-04374-y" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</em></small></li>
<li><small><em>Minghua Han, Qian Zhao, Jian Zhao, Xiaoxiao Xue, Hongxia Wu. Risk prediction models for autogenous arteriovenous fistula failure in maintenance hemodialysis patients: A systematic review and meta-analysis. World J Surg. 2024, 48 (10), 2526 až 2542. <a href="https://doi.org/10.1002/wjs.12335" target="_blank" rel="noopener noreferrer">DOI 10.1002/wjs.12335</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39304914/" target="_blank" rel="noopener noreferrer">PMID 39304914</a> · <a href="https://onlinelibrary.wiley.com/doi/full/10.1002/wjs.12335" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</em></small></li>
<li><small><em>Seung Yun Chae, Hanbi Lee, Yaeni Kim, Hye Eun Yoon, Byung Ha Chung, Seok Joon Shin, Cheol Whee Park, Hoon Suk Park. Comparative analysis of predictive criteria for unassisted maturation of arteriovenous fistula using post-operative ultrasound measurement. J Vasc Access. 2026, 11297298261509349, predbežná online publikácia. <a href="https://doi.org/10.1177/11297298261509349" target="_blank" rel="noopener noreferrer">DOI 10.1177/11297298261509349</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43150209/" target="_blank" rel="noopener noreferrer">PMID 43150209</a> · <a href="https://journals.sagepub.com/doi/10.1177/11297298261509349" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</em></small></li>
<li><small><em>Ari D. Kramer, Tyler Cunningham. A single-center before-and-after study of physiology-first algorithmic surveillance versus standard observation for arteriovenous fistula maturation. J Vasc Surg Cases Innov Tech. 2026, 12 (6), 102487. <a href="https://doi.org/10.1016/j.jvscit.2026.102487" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.jvscit.2026.102487</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42894797/" target="_blank" rel="noopener noreferrer">PMID 42894797</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2468428726003710" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13677012/" target="_blank" rel="noopener noreferrer">Plný text</a>.</em></small></li>
<li><small><em>Sonavex, Inc. Maturation of Arteriovenous Fistula With Automated Sonography Assessments Trial (MAFASA). ClinicalTrials.gov, NCT06190717. <a href="https://clinicaltrials.gov/study/NCT06190717" target="_blank" rel="noopener noreferrer">Registrácia skúšania</a>.</em></small></li>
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
    'log_prefix' => 'add_ultrazvuk-fistuly-prvy-den_article',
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
