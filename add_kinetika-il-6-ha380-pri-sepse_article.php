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
    'title'        => 'Kedy vymeniť kolónu HA380 pri hemoadsorpcii u pacienta so sepsou?',
    'slug'         => 'kinetika-il-6-ha380-pri-sepse',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'U 30 pacientov s akútnym poškodením obličiek pri sepse dosiahla účinnosť odstraňovania interleukínu 6 v kolóne HA380 po dvoch hodinách 90 %. Štúdia nepreukázala, kedy by výmena kolóny zlepšila výsledok liečby.',
    'content'      => <<<'HTML'
<p>Po dvoch hodinách hemoadsorpcie dosiahla účinnosť odstraňovania interleukínu 6 (IL-6) v kolóne HA380 podľa autorov štúdie z Harbinu 90 %. Z tohto údaja sa nedá určiť, o koľko klesla koncentrácia IL-6 v krvi pacienta. Z meraní pred kolónou a za ňou nemožno určiť, kedy jej výmena pacientovi prospeje. [1]</p>
<p>Autori sledovali pacientov s akútnym poškodením obličiek pri sepse, ktorí už potrebovali kontinuálnu náhradu funkcie obličiek (CRRT, z anglického <em>continuous renal replacement therapy</em>). Predstavme si, že pri večernom odovzdávaní služby sa má tím rozhodnúť, či pri pokračujúcej hemodiafiltrácii ponechať v okruhu kolónu zapojenú ráno, alebo na noc zapojiť novú. Obnovenie schopnosti viazať cytokín a skrátenie času, počas ktorého pacient potrebuje podporu obehu, sú dva rozdielne ciele. [1, 2, 5, 6]</p>
<figure><img src="img/kinetika-il-6-ha380-pri-sepse.png" alt="Zlatisté častice sa v prúde tekutiny zachytávajú na pórovitom povrchu guľôčky sorbentu pri hemoadsorpcii." width="1600" height="1000"><figcaption>Ilustračná scéna znázorňuje adsorpciu. Časť častíc sa viaže na povrch sorbentu, ostatné prúdia ďalej.</figcaption></figure>
<h2>Čo merali v Harbine</h2>
<p>Xinyue Ma a spolupracovníci prospektívne sledovali 30 pacientov na jednotke intenzívnej starostlivosti fakultnej nemocnice v čínskom Harbine. Od júla 2023 do júla 2024 zaraďovali pacientov s akútnym poškodením obličiek pri sepse, ktorí potrebovali kontinuálnu náhradu funkcie obličiek. Súčasťou mimotelového okruhu bola adsorpčná kolóna HA380. [1]</p>
<p>Na začiatku výkonu a potom každé dve hodiny počas 24 hodín odoberali krv pred kolónou a za ňou. Koncentráciu IL-6 stanovovali imunoenzýmovou metódou. Zmeny účinnosti adsorpcie v čase hodnotili pomocou lineárnych zmiešaných modelov. Takéto usporiadanie umožňuje sledovať, ako sa počas výkonu mení rozdiel medzi krvou, ktorá do kolóny priteká, a krvou, ktorá z nej odteká. Každý ďalší pár vzoriek pochádza od už sledovaného pacienta. Opakované merania u toho istého pacienta preto nemožno považovať za nezávislé pozorovania. [1]</p>
<p>Najvyššiu hodnotu zaznamenali po dvoch hodinách. Keďže vzorky odoberali v dvojhodinových odstupoch, presný čas maxima medzi odbermi nepoznáme. Po 14 hodinách autori uvádzajú pokles o 13,32 % oproti východiskovej hodnote (p = 0,004). Odpočítať 13,32 percentuálneho bodu od dvojhodinového maxima by znamenalo zmeniť východisko aj spôsob vyjadrenia rozdielu. [1]</p>
<p>V závere abstraktu autori opisujú aj vzostup účinnosti medzi štvrtou a dvanástou hodinou a následný pokles. Priebeh teda nemožno zhrnúť ako rovnomerné vyčerpávanie kolóny od druhej hodiny. Bez jednotlivých hodnôt, údajov o ich variabilite a počtu dostupných párov vzoriek v každom čase sa nedá určiť, či väčšina kolón strácala účinnosť približne v tom istom čase. Autori dávajú pokles účinnosti približne po 12 hodinách do súvislosti s nasýtením sorbentu. Predpokladajú, že výmena kolóny by mohla udržať účinnosť odstraňovania cytokínov. Klinický prínos takejto výmeny neskúmali. [1]</p>
<p>Po výkone klesla koncentrácia prokalcitonínu aj počet leukocytov. Koncentrácia C-reaktívneho proteínu sa štatisticky významne nezmenila. Tieto porovnania pred liečbou a po nej zahŕňajú celý priebeh liečby sepsy vrátane súbežnej CRRT. V abstrakte autori neuvádzajú porovnanie so skupinou liečenou bez adsorpčnej kolóny. Podiel samotnej hemoadsorpcie na pozorovaných zmenách preto nepoznáme. [1]</p>
<h2>Percento extrakcie, klírens a množstvo odstránenej látky</h2>
<p>V práci z Harbinu sa pri výsledku vyjadrenom v percentách používa anglický termín <em>clearance</em>. Pri čítaní prác o mimotelovom očisťovaní krvi sa oplatí najprv pozrieť na jednotku. Klírens má rozmer objemu za čas. Percentom možno vyjadriť napríklad to, aký podiel látky sa z pritekajúcej krvi odstránil pri jednom prechode kolónou. Presný výpočtový vzorec harbinskej skupiny sa z dostupného abstraktu nedá overiť. Preto údaj 90 % ponechávame ako autormi uvádzanú účinnosť odstraňovania IL-6. [1, 2, 3]</p>
<p>Pri výpočte extrakčného pomeru sa od koncentrácie pred kolónou odpočíta koncentrácia za ňou a rozdiel sa vydelí koncentráciou pred kolónou. Obe vzorky musia vystihovať ten istý úsek výkonu. Ak sa druhá vzorka odoberie až za dialyzátorom, do výsledku už môže zasiahnuť aj zmena koncentrácie pri prechode dialyzátorom. Gubensek a spolupracovníci takto nahradili časť chýbajúcich vzoriek za adsorbérom a upozornili, že tak mohli extrakčný pomer mierne podhodnotiť. [3]</p>
<p>V štúdii <em>Cyto-SOLVE</em> autori násobili extrakčný pomer prietokom krvi. Takto získali odhad klírensu v mililitroch za minútu. Pri rovnakom extrakčnom pomere bude vypočítaný klírens vyšší v okruhu s vyšším prietokom. Ak sa však pri zmene prietoku zmení aj extrakcia, samotné porovnanie percent môže viesť k nesprávnemu záveru o výkonnosti kolóny. [2, 3]</p>
<p>Pri hodnotení bilancie IL-6 nás zaujíma aj množstvo látky zachytené za minútu. Pri rovnakom objemovom prietoku na vstupe a výstupe je to súčin prietoku príslušnej tekutiny a rozdielu koncentrácií. Ak vstupná koncentrácia klesne na polovicu a prietok aj extrakčný pomer zostanú rovnaké, za minútu sa odstráni polovica pôvodného množstva. Ide o dôsledok výpočtu. Na vysvetlenie takéhoto poklesu netreba predpokladať nasýtenie sorbentu. [2, 3]</p>
<p>Z jediného páru vzoriek sa nedá spätne vypočítať, koľko IL-6 kolóna zachytila za celú službu. Na to treba poznať priebeh koncentrácií a prietoku v čase vrátane prestávok. Čas od zapojenia kolóny sa pri prerušovanom výkone líši od času, počas ktorého cez ňu skutočne prúdila krv. [2, 3]</p>
<h2>Kedy možno hovoriť o nasýtení sorbentu</h2>
<p>Pokles extrakcie pri porovnateľných podmienkach je zlučiteľný s tým, že sa postupne obsadzujú dostupné väzbové miesta sorbentu. Zostáva však rozdiel medzi pozorovaním, že kolóna zachytáva menší podiel IL-6, a dôkazom, že vyčerpala svoju kapacitu. Na posúdenie tejto hypotézy by pomohlo porovnanie starej a novej kolóny pri podobnej vstupnej koncentrácii a rovnakom prietoku. [1, 2, 3]</p>
<p>Užitočné porovnanie ponúkajú dve práce s adsorbérom CytoSorb. V prospektívnej štúdii <em>Cyto-SOLVE</em> sledovali Graf a spolupracovníci 15 pacientov so sepsou alebo iným hyperinflamačným stavom, ktorí dostávali kontinuálnu náhradu funkcie obličiek. Pri väčšine sledovaných mediátorov dosahoval klírens spočiatku 70 až 100 ml/min. Po šiestich hodinách klesol na 10 až 30 ml/min. Tieto rozpätia charakterizujú súbor mediátorov. Nemožno ich priradiť výlučne IL-6 ani kolóne HA380. [2]</p>
<p>Adsorbér zachytával prozápalové aj protizápalové mediátory. Autori medzi nimi nezistili podstatný rozdiel v rýchlosti odstraňovania. Ak by sa po výmene kolóny zvýšil klírens IL-6, súčasne by sa mohla obnoviť aj väzba iných látok. Podľa jediného cytokínu sa teda nedá posúdiť, akým smerom sa zmení výsledná zápalová odpoveď organizmu. [2, 10]</p>
<p>Gubensek a spolupracovníci v sekundárnej analýze hodnotili 21 mimotelových okruhov u 15 kriticky chorých pacientov. Po 30 minútach bol medián extrakčného pomeru IL-6 v adsorbéri CytoSorb 26 % s medzikvartilovým rozpätím 18 až 37 %. Po šiestich hodinách dosahoval 10 % s medzikvartilovým rozpätím 6 až 21 %. [3]</p>
<p>V tabuľke tejto práce sú popri koncentráciách dva riadky, ktoré pri čítaní grafu ľahko prehliadneme. Prvý udáva počet okruhov v prevádzke, druhý počet okruhov, z ktorých boli dostupné údaje. Po polhodine bolo v prevádzke všetkých 21 okruhov, výsledky však boli k dispozícii len zo 16 okruhov. Po šiestich hodinách mali autori údaje z 19 okruhov, po dvanástich z 13, po osemnástich z piatich a po celom dni už len z dvoch. [3]</p>
<p>Medián extrakcie po dvanástich hodinách bol 16 %. Ak tento údaj porovnáme s hodnotou po šiestich hodinách, mohlo by sa zdať, že sa schopnosť sorbentu viazať IL-6 čiastočne obnovila. Autori však v každom z týchto časov hodnotili iný súbor okruhov. Na posúdenie zmeny v konkrétnej kolóne by sme potrebovali sledovať párové hodnoty práve z tých okruhov, ktoré boli v prevádzke v oboch časoch. Rozdiel dvoch skupinových mediánov takúto informáciu neposkytuje. [3]</p>
<p>Pri prietoku krvi aspoň 200 ml/min klesala extrakcia v tejto práci rýchlejšie. Vyššie prietoky sa však používali pri intermitentnej hemodialýze. Spolu s prietokom sa teda menila aj liečebná metóda. Pri prenose výsledkov do praxe by bolo chybou prisúdiť celý rozdiel prietoku a podľa neho určiť čas výmeny pri kontinuálnej hemodiafiltrácii. Ešte menej podkladov máme na takýto prepočet medzi dvoma odlišnými adsorbérmi. [1, 3]</p>
<h2>Ako sa mení koncentrácia v krvi pacienta</h2>
<p>Krv za kolónou možno porovnať s krvou pred kolónou v tej istej minúte. Na posúdenie systémového účinku treba porovnať vývoj koncentrácie v krvi pacientov liečených s adsorbérom a bez neho. Počas celej liečby sa totiž IL-6 môže ďalej tvoriť a uvoľňovať do obehu. Rozdiel medzi vstupom a výstupom kolóny zachytáva len jednu zložku tejto bilancie. [2, 5]</p>
<p>Schädler a spolupracovníci tento rozdiel ukázali v otvorenej multicentrickej randomizovanej štúdii. Zaraďovali pacientov na umelej pľúcnej ventilácii, ktorí mali ťažkú sepsu alebo septický šok a súčasne akútne poškodenie pľúc alebo syndróm akútnej respiračnej tiesne. V intervenčnej skupine používali CytoSorb šesť hodín denne najviac sedem dní. Kontrolná skupina dostávala štandardnú liečbu bez hemoperfúzie. Zo 100 randomizovaných pacientov zahrnuli do analýzy 97, z toho 47 v intervenčnej a 50 v kontrolnej skupine. [5]</p>
<p>Pri jednom prechode adsorbérom sa v priemere odstránilo 5 až 18 % IL-6 podľa času odberu. Na porovnanie systémových koncentrácií mali autori údaje od 75 pacientov. Po prepočte na individuálnu východiskovú hodnotu sa priebeh koncentrácií medzi skupinami štatisticky významne nelíšil (p = 0,15). Rozdiel v počte hodnotených pacientov treba zohľadniť najmä vtedy, ak sa z výsledku pokúšame usudzovať na celý randomizovaný súbor. [5]</p>
<p>Pozornosť si zaslúži aj mortalita. Do 60. dňa zomrelo 44,7 % pacientov v intervenčnej skupine a 26,0 % v kontrolnej skupine (p = 0,039). Už pri zaradení potrebovalo náhradu funkcie obličiek 15 pacientov v intervenčnej skupine a osem v kontrolnej skupine. Po zohľadnení východiskových rozdielov v modeli celkového prežívania bol pomer okamžitých rizík úmrtia 1,67 s 95 % intervalom spoľahlivosti od 0,77 do 3,61. Primárnym ukazovateľom bola zmena koncentrácie IL-6. Štúdia nemala dostatočnú štatistickú silu na spoľahlivé posúdenie rozdielu v mortalite. Na jej usporiadaní a zbere údajov sa podieľal výrobca adsorbéra. Široký interval ponecháva otvorenú aj možnosť klinicky významnej ujmy. [5]</p>
<h2>Čo vieme priamo o HA380 pri septickom šoku</h2>
<p>An a spolupracovníci spätne porovnali 56 dospelých so septickým šokom na chirurgickej jednotke intenzívnej starostlivosti. Dvadsiatim pacientom pridali ku kontinuálnej venovenóznej hemodiafiltrácii hemoperfúziu cez HA380. Ostatných 36 pacientov liečili samotnou hemodiafiltráciou. Kolónu zaradili pred hemofilter raz denne na 3,5 až 5 hodín. Po jej odpojení hemodiafiltrácia pokračovala. [4]</p>
<p>Keď autori po 24 hodinách zistili v kombinovanej skupine pokles koncentrácie IL-6 a prokalcitonínu, pacienti už mali za sebou aj niekoľko hodín liečby bez kolóny. Odber po 24 hodinách v tejto práci teda vypovedá o priebehu po kombinovanej liečbe. V harbinskej práci sa v rovnakom čase odoberali vzorky na oboch stranách kolóny. Zdanlivo rovnaký časový údaj sa vzťahuje na dve rôzne merania. [1, 4]</p>
<p>Do 28 dní zomrelo 6 z 20 pacientov po kombinovanej liečbe a 18 z 36 po samotnej hemodiafiltrácii, teda 30 % oproti 50 % (p = 0,15). Z publikovaných počtov vychádza absolútny rozdiel 20 percentuálnych bodov v prospech kombinovanej liečby a neupravené relatívne riziko 0,60. Pri takomto malom počte udalostí je odhad nepresný. Navyše o zaradení hemoperfúzie nerozhodovala randomizácia. [4]</p>
<p>Ani podobné vstupné skóre orgánovej dysfunkcie nezaručuje, že obe skupiny mali pri rozhodovaní o liečbe rovnakú prognózu. Lekár mohol prihliadať na okolnosti, ktoré sa do retrospektívneho porovnania nedostali. Z rozdielu v mortalite preto nemožno vypočítať, u koľkých pacientov treba k hemodiafiltrácii pridať hemoperfúziu, aby sa predišlo jednému úmrtiu. Štúdia navyše neporovnávala kratšie a dlhšie použitie tej istej kolóny. [4]</p>
<h2>Randomizované porovnanie s inou kolónou</h2>
<p>V thajskej štúdii <em>CLEANSE</em> skúšali u pacientov so septickým šokom a vysokou potrebou vazopresorov dve trojhodinové hemoperfúzie cez HA-330 pridané k štandardnej liečbe. V dvoch centrách zaradili 128 pacientov z plánovaných 206. Pre pomalý nábor a obmedzené financovanie štúdiu predčasne ukončili. Primárnym ukazovateľom bola 28-dňová mortalita. [6]</p>
<p>V skupine s hemoperfúziou zomrelo 28 zo 63 pacientov, v kontrolnej skupine 38 zo 65. Rozdiel vypočítaný z týchto podielov predstavuje približne 14 percentuálnych bodov v prospech hemoperfúzie. Relatívne riziko bolo 0,76 s 95 % intervalom spoľahlivosti od 0,54 do 1,07 (p = 0,16). Výsledok pripúšťa značný prínos aj mierne zvýšenie rizika úmrtia. [6]</p>
<p>V dodatočnej analýze autori zohľadnili aj logaritmus východiskovej koncentrácie IL-6 a vstupné skóre vazoaktívnej a inotropnej podpory. Pomer okamžitých rizík úmrtia do 28 dní bol 0,62 s 95 % intervalom spoľahlivosti od 0,39 do 0,97. Výsledok tohto modelu môže byť podnetom na vopred naplánovanú analýzu v ďalšej štúdii. Sám osebe nepotvrdzuje, že pri určitej vstupnej koncentrácii IL-6 bude hemoadsorpcia účinná. [6]</p>
<p>Počas hemoadsorpcie zaznamenali hypotenziu u 29 zo 63 pacientov. Väčšinu epizód zvládli krátkym prerušením výkonu. U dvoch pacientov museli pre obehovú nestabilitu predčasne ukončiť spolu tri výkony. Tento údaj opisuje priebeh liečby u pacientov v šoku. Neudáva, o koľko samotná kolóna zvýšila riziko hypotenzie. V kontrolnej skupine sa rovnaký výkon nevykonával. [6]</p>
<h2>Prečo sa závery metaanalýz líšia</h2>
<p>Heymann a spolupracovníci zaradili do systematického prehľadu 17 randomizovaných štúdií s 855 účastníkmi. Okrem kriticky chorých na jednotkách intenzívnej starostlivosti zahrnuli aj pacientov po náročných kardiochirurgických výkonoch s mimotelovým obehom. Pre primárny ukazovateľ, koncentráciu IL-6 po jednom dni, poskytlo údaje 12 štúdií so 441 účastníkmi. Priemerný rozdiel medzi skupinou s adsorbérom CytoSorb a kontrolnou skupinou bol -5,98 pg/ml s 95 % intervalom spoľahlivosti od -30,44 do 18,48 pg/ml. [7]</p>
<p>Údaje o mortalite pri poslednom dostupnom sledovaní pochádzali z 15 skúšaní so 796 účastníkmi. Mortalita bola v skupine s adsorbérom vyššia. Relatívne riziko dosiahlo 1,22 s 95 % intervalom spoľahlivosti od 1,02 do 1,45. Istotu dôkazov autori hodnotili ako nízku pri koncentrácii IL-6 po jednom dni a veľmi nízku pri mortalite. Pri 14 skúšaniach mali výhrady týkajúce sa konfliktov záujmov. Odlišné indikácie a rôzna dĺžka sledovania obmedzujú použiteľnosť spoločného odhadu pre konkrétneho pacienta so septickým šokom. [7]</p>
<p>Saldaña-Gastulo a spolupracovníci sa sústredili na sepsu. V šiestich prácach so 413 pacientmi oddelili randomizované porovnanie od nerandomizovaných štúdií. Pri hodnotení mortality po 28 až 30 dňoch bolo v randomizovanom porovnaní relatívne riziko 0,98 s 95 % intervalom spoľahlivosti od 0,12 do 8,25. Bodový odhad blízky jednej môže v tomto prípade zvádzať k záveru o rovnocennosti liečby. Rozpätie intervalu ukazuje, ako málo sa dalo o veľkosti účinku povedať. [8]</p>
<p>V nerandomizovaných štúdiách toho istého prehľadu bolo relatívne riziko 0,74 s 95 % intervalom spoľahlivosti od 0,49 do 1,13. Užší interval vyjadruje väčšiu presnosť odhadu. Nevypovedá však o tom, do akej miery sa podarilo odstrániť rozdiely medzi pacientmi, ktorým lekári hemoadsorpciu pridali, a tými, ktorým ju nepridali. [8]</p>
<p>Priaznivejší výsledok uviedli Steindl a spolupracovníci u pacientov so septickým šokom. Z deviatich prác bola len jedna randomizovaná. Medzi 744 pacientmi bolo aj 30 detí. Pre nemocničnú mortalitu boli k dispozícii štyri štúdie so 462 pacientmi. V modeli so spoločným účinkom bol pomer šancí na úmrtie počas hospitalizácie pri použití adsorbéra CytoSorb 0,64 s 95 % intervalom spoľahlivosti od 0,42 do 0,97. Pomer šancí nemožno priamo porovnávať s relatívnym rizikom z predchádzajúceho prehľadu. Líši sa aj koniec sledovania. Prepustenie z nemocnice môže u jedného pacienta predchádzať hodnoteniu na 28. deň a u iného nasledovať až po ňom. Pri najdlhšom dostupnom sledovaní už rozdiel nebol štatisticky presvedčivý. Štatistickú prácu jedného zo spoluautorov financovala spoločnosť CytoSorbents Europe. [9]</p>
<p>Pri hodnotení týchto prehľadov záleží aj na výbere pacientov. Pre systémovú koncentráciu IL-6 po jednom dni máme randomizované porovnania, ale zahŕňajú aj pacientov bez sepsy. Keď výber zúžime na septický šok, získame klinicky podobnejší súbor za cenu väčšieho podielu observačných údajov. Ani jeden z týchto prehľadov priamo nehodnotil výmenu HA380 po dvanástich hodinách. [7, 8, 9]</p>
<h2>Dve rozhodnutia pri tom istom okruhu</h2>
<p>Medzinárodné odporúčania <em>Surviving Sepsis Campaign</em> z roku 2026 sa u dospelých so sepsou alebo septickým šokom podmienečne vyslovujú proti používaniu metód očisťovania krvi vrátane hemoperfúzie na liečbu sepsy. Istota dôkazov je veľmi nízka. V samostatnom odporúčaní pre pacientov s akútnym poškodením obličiek, u ktorých je náhrada funkcie obličiek indikovaná, pripúšťajú kontinuálnu aj intermitentnú liečbu. [11]</p>
<p>Pracovná skupina <em>Acute Disease Quality Initiative</em> vo svojom konsenze odlišuje technickú uskutočniteľnosť hemoadsorpcie a preukázanú väzbu vybraných molekúl od neistého klinického prínosu. Hemoadsorpciu naďalej hodnotí ako experimentálnu intervenciu. Aj preto má pri hodnotení výkonu význam uviesť, pre akú indikáciu sa začal a podľa čoho bude ošetrujúci tím posudzovať jeho úspešnosť. [10]</p>
<p>O pokračovaní hemodiafiltrácie rozhoduje pretrvávajúca potreba náhrady funkcie obličiek. Pridanie adsorbéra alebo jeho výmena si vyžadujú samostatné zdôvodnenie. Ak sa hemoperfúzia skončí, potreba náhrady funkcie obličiek môže trvať ďalej. Takto boli obe časti výkonu oddelené aj v práci An a spolupracovníkov. [4, 10, 11]</p>
<p>Ak už pacient hemoadsorpciu dostáva, pri hodnotení výsledku má význam vedieť, z ktorého miesta v okruhu sa odobrala krv, aký bol vtedy prietok, či výkon prebiehal bez prerušenia a kedy sa kolóna zapojila alebo odpojila. Pri údaji o poklese IL-6 má byť jasné, či sa porovnávajú dve miesta odberu v rovnakom čase alebo dve systémové koncentrácie v rôznom čase. Ide o spôsob interpretácie záznamu o výkone. Z dostupných prác nevyplýva potreba zaviesť rutinné dvojhodinové odbery. [1, 2, 3, 5]</p>
<p>Pre pacienta má väčší význam, či sa podarí zvládnuť šok, ako dlho bude potrebovať podporu orgánov a či prežije. V štúdii <em>CLEANSE</em> sa medzi skupinami nepreukázal rozdiel v počte dní bez vazopresorov ani bez náhrady funkcie obličiek. Z harbinskej krivky odstraňovania IL-6 nemožno odvodiť pravdepodobnosť obnovy funkcie obličiek. Z týchto výsledkov nemožno určiť ani osobitný interval výmeny u príjemcov obličkového štepu, krehkých pacientov alebo pacientov v chronickom hemodialyzačnom programe. [1, 6]</p>
<h2>Čo by musela overiť štúdia výmeny kolóny</h2>
<p>Podľa protokolu v registri ClinicalTrials.gov plánujú výskumníci pacientov so septickým šokom náhodne rozdeliť do dvoch skupín. V jednej použijú HA380 spolu s CRRT, v druhej samotnú CRRT. Primárnym ukazovateľom je koncentrácia laktátu v artériovej krvi po 24 hodinách. V druhej štúdii plánujú pacientov rozdeliť podľa závažnosti šoku a po 30 dňoch vyhodnotiť výsledky podľa vopred určenej hierarchie. Pri kontrole registra sa v oboch prípadoch nábor ešte nezačal. [12, 13]</p>
<p>Prvá otázka pre ďalší výskum teda znie, či má pacient z pridania kolóny ku kontinuálnej liečbe úžitok. Na posúdenie samotnej výmeny by bolo potrebné medzi pacientmi s rovnakou úvodnou liečbou priamo porovnať dva vopred určené režimy. Popri párových odberoch by bolo treba sledovať aj trvanie obehovej podpory, prerušenia liečby, nežiaduce udalosti a prežívanie. Takéto porovnanie by oddelilo prínos ďalšej kolóny od účinku prvej.</p>
<p>Ak sa teda pri večernom odovzdávaní služby rozhoduje o novej kolóne HA380, samotný údaj o dvanástich hodinách od zapojenia na jej výmenu nestačí. Harbinská štúdia dáva dôvod skúmať, ako sa mení schopnosť sorbentu viazať IL-6. Neurčila čas, po ktorom výmena zlepší výsledok liečby pacienta. [1, 10, 11]</p>
<h2>Zdroje</h2>
<p><small><em>1. Xinyue Ma, Haichao Zhang, Guangting Cong, Yunlong Wang, Huiwen Sun, Jingjing Liang, Yuhang Wang, Wei Yang. Time-Dependent Kinetics and Saturation Dynamics of Interleukin-6 Clearance during Combined HA380 Hemoadsorption and Continuous Renal Replacement Therapy in Sepsis-Associated Acute Kidney Injury. Blood Purification. 2026, 55(12), 815 až 823. <a href="https://doi.org/10.1159/bpu/abpag002" target="_blank" rel="noopener noreferrer">DOI 10.1159/bpu/abpag002</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/43179586/" target="_blank" rel="noopener noreferrer">PMID 43179586</a>, <a href="https://academic.oup.com/bpu/article/55/12/815/9230069" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>2. Helen Graf, Caroline Gräfe, Mathias Bruegel, Felix L. Happich, Vassilissa Wustrow, Aljoscha Wegener, Wolfgang Wilfert, Michael Zoller, Uwe Liebchen, Michael Paal, Christina Scharf. Extracorporeal Elimination of Pro- and Anti-inflammatory Modulators by the Cytokine Adsorber CytoSorb® in Patients with Hyperinflammation: A Prospective Study. Infectious Diseases and Therapy. 2024, 13(9), 2089 až 2101. <a href="https://doi.org/10.1007/s40121-024-01028-8" target="_blank" rel="noopener noreferrer">DOI 10.1007/s40121-024-01028-8</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/39154299/" target="_blank" rel="noopener noreferrer">PMID 39154299</a>, <a href="https://link.springer.com/10.1007/s40121-024-01028-8" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>3. Jakob Gubensek, Barbara Vajdic Trampuz, Matej Zrimsek, Vanja Persic. Interleukin-6 extraction ratios during prolonged CytoSorb hemoadsorption depend on procedural blood flow. Frontiers in Medicine. 2025, 12, 1670620. <a href="https://doi.org/10.3389/fmed.2025.1670620" target="_blank" rel="noopener noreferrer">DOI 10.3389/fmed.2025.1670620</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/41140657/" target="_blank" rel="noopener noreferrer">PMID 41140657</a>, <a href="https://www.frontiersin.org/articles/10.3389/fmed.2025.1670620/full" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>4. Yuling An, Yi Guo, Wenjuan Zhou, Qinqin He, Ziyu Li, Xin Sui, Xiaomeng Yi, Huimin Yi. HA380 Hemoperfusion Combined with Continuous Veno-Venous Hemodiafiltration for the Treatment of Septic Shock. Bioengineering. 2025, 12(4), 400. <a href="https://doi.org/10.3390/bioengineering12040400" target="_blank" rel="noopener noreferrer">DOI 10.3390/bioengineering12040400</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/40281760/" target="_blank" rel="noopener noreferrer">PMID 40281760</a>, <a href="https://www.mdpi.com/2306-5354/12/4/400" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>5. Dirk Schädler, Christine Pausch, Daniel Heise, Andreas Meier-Hellmann, Jörg Brederlau, Norbert Weiler, Gernot Marx, Christian Putensen, Claudia Spies, Achim Jörres, Michael Quintel, Christoph Engel, John A. Kellum, Martin K. Kuhlmann. The effect of a novel extracorporeal cytokine hemoadsorption device on IL-6 elimination in septic patients: A randomized controlled trial. PLOS ONE. 2017, 12(10), e0187015. <a href="https://doi.org/10.1371/journal.pone.0187015" target="_blank" rel="noopener noreferrer">DOI 10.1371/journal.pone.0187015</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/29084247/" target="_blank" rel="noopener noreferrer">PMID 29084247</a>, <a href="https://dx.plos.org/10.1371/journal.pone.0187015" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>6. Nattapat Wongtirawit, Watsamon Inyu, Ukrit Prajantasen, Piyarat Phairatwet, Ranistha Ratanarat. HA-330 hemoadsorption in septic shock requiring high-dose norepinephrine: a multicenter randomized controlled trial (CLEANSE). Critical Care. 2026, 30(1), 426. <a href="https://doi.org/10.1186/s13054-026-06121-7" target="_blank" rel="noopener noreferrer">DOI 10.1186/s13054-026-06121-7</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/42277846/" target="_blank" rel="noopener noreferrer">PMID 42277846</a>, <a href="https://link.springer.com/10.1186/s13054-026-06121-7" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>7. Marc Heymann, Raoul Schorer, Alessandro Putzu. The Effect of CytoSorb on Inflammatory Markers in Critically Ill Patients: A Systematic Review and Meta-Analysis of Randomized Controlled Trials. Critical Care Medicine. 2023, 51(12), 1659 až 1673. <a href="https://doi.org/10.1097/ccm.0000000000006007" target="_blank" rel="noopener noreferrer">DOI 10.1097/ccm.0000000000006007</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/37607074/" target="_blank" rel="noopener noreferrer">PMID 37607074</a>, <a href="https://journals.lww.com/10.1097/CCM.0000000000006007" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>8. Jiovany Jhan Carlos Saldaña-Gastulo, María del Rosario Llamas-Barbarán, Lelis G. Coronel-Chucos, Yamilée Hurtado-Roca. Cytokine hemoadsorption with CytoSorb® in patients with sepsis: a systematic review and meta-analysis. Critical Care Science. 2023, 35(2), 217 až 225. <a href="https://doi.org/10.5935/2965-2774.20230289-en" target="_blank" rel="noopener noreferrer">DOI 10.5935/2965-2774.20230289-en</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/37712812/" target="_blank" rel="noopener noreferrer">PMID 37712812</a>, <a href="https://criticalcarescience.org/article/cytokine-hemoadsorption-with-cytosorb-in-patients-with-sepsis-a-systematic-review-and-meta-analysis/" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>9. David Steindl, Tim Schroeder, Alexander Krannich, Jens Nee. Hemoadsorption in the Management of Septic Shock: A Systematic Review and Meta-Analysis. Journal of Clinical Medicine. 2025, 14(7), 2285. <a href="https://doi.org/10.3390/jcm14072285" target="_blank" rel="noopener noreferrer">DOI 10.3390/jcm14072285</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/40217734/" target="_blank" rel="noopener noreferrer">PMID 40217734</a>, <a href="https://www.mdpi.com/2077-0383/14/7/2285" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>10. Rinaldo Bellomo, Ghada Ankawi, Sean M Bagshaw, Ian Baldwin, Rajit Basu, Gabriella Bottari, Vincenzo Cantaluppi, William Clark, Silvia De Rosa, Lui G Forni, Dana Fuhrman, Stuart Goldstein, Hernando Gomez, Faeq Husain-Syed, Michael Joannidis, Kianoush Kashani, Anna Lorenzin, Ravindra Mehta, Patrick T Murray, Ragi Murugan, Marlies Ostermann, Neesh Pannu, Vedran Premuzic, John Prowle, Thiago Reis, Thomas Rimmelé, Claudio Ronco, Mitch Rosner, Antoine Schneider, Emily See, Danielle Soranno, Gianluca Villa, Adam Whaley-Connell, Alexander Zarbock. Hemoadsorption: consensus report of the 30th Acute Disease Quality Initiative workgroup. Nephrology Dialysis Transplantation. 2024, 39(12), 1945 až 1964. <a href="https://doi.org/10.1093/ndt/gfae089" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfae089</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/38621759/" target="_blank" rel="noopener noreferrer">PMID 38621759</a>, <a href="https://academic.oup.com/ndt/article/39/12/1945/7646075" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>11. Society of Critical Care Medicine. <a href="https://www.sccm.org/clinical-resources/guidelines/guidelines/surviving-sepsis-campaign-international-guidelines-for-management-of-sepsis-and-septic-shock-2026" target="_blank" rel="noopener noreferrer">Surviving Sepsis Campaign: International Guidelines for Management of Sepsis and Septic Shock 2026</a>. Odporúčania pre dospelých, časti Blood purification a Renal replacement therapy.</em></small></p>
<p><small><em>12. ClinicalTrials.gov. HA380 Hemoadsorption Combined With Continuous Renal Replacement Therapy Versus Continuous Renal Replacement Therapy Alone in Septic Shock. <a href="https://clinicaltrials.gov/study/NCT07950111" target="_blank" rel="noopener noreferrer">NCT07950111</a>. Stav k 20. 12. 2026.</em></small></p>
<p><small><em>13. ClinicalTrials.gov. Biological Effects of Hemoadsorption in Septic Shock. <a href="https://clinicaltrials.gov/study/NCT07715110" target="_blank" rel="noopener noreferrer">NCT07715110</a>. Stav k 20. 12. 2026.</em></small></p>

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
    'log_prefix' => 'add_kinetika-il-6-ha380-pri-sepse_article',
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
