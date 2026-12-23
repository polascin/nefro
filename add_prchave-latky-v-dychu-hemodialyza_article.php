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
    'title'        => 'Prchavé látky v dychu pred hemodialýzou a po nej. Čo vypovedajú o účinnosti liečby?',
    'slug'         => 'prchave-latky-v-dychu-hemodialyza',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'V 61 dvojiciach vzoriek dychu sa po hemodialýze zmenilo 25 zo 111 sledovaných signálov. Dychový profil pomohol rozlíšiť odbery pred výkonom a po ňom. Či bola dávka dialýzy dostatočná, štúdia nehodnotila.',
    'content'      => <<<'HTML'
<p>Po hemodialýze zoslabol vo vydychovanom vzduchu signál acetónu aj benzénu. Pri acetóne mohli autori porovnať intenzitu signálu pred výkonom a po ňom u 60 pacientov. Pri benzéne iba u štyroch. U ďalších 19 ho totiž pred výkonom zachytili a po ňom už nie. Zo samotného nálezu v dychu sa nedá určiť, koľko benzénu sa z krvi odstránilo. [1]</p>
<p>Xi Yang a spoluautori v troch čínskych centrách porovnali vzorky dychu odobraté bezprostredne pred hemodialýzou a po nej. Zo 111 hodnotených signálov sa po korekcii na viacnásobné testovanie zmenilo 25. Desať signálov zosilnelo a pätnásť zoslablo. Podľa dychového profilu sa dalo veľmi presne rozlíšiť, či vzorku odobrali pred výkonom alebo po ňom. Autori však nehodnotili, či bola dosiahnutá dávka dialýzy dostatočná. [1]</p>
<figure><img src="img/prchave-latky-v-dychu-hemodialyza.png" alt="V prúde vydychovaného vzduchu sa prelínajú modré a medené vlákna, ktoré znázorňujú zosilnenie a zoslabnutie signálov prchavých látok po hemodialýze." width="1600" height="1000"><figcaption>Ilustračná scéna. Modré a medené vlákna v prúde vydychovaného vzduchu znázorňujú, ako niektoré signály prchavých látok po hemodialýze zosilnejú a iné zoslabnú.</figcaption></figure>
<h2>Čo by potreboval vedieť nefrológ</h2>
<p>V dialyzačnom stredisku vieme, kedy sme vzorku odobrali. Klinicky by bolo oveľa užitočnejšie, keby sme po skončení výkonu u pacienta vedeli z dychu spoľahlivo rozpoznať, že sa z krvi odstránilo menej močoviny, ako sme podľa predpisu očakávali. Pri takto položenej otázke by sme porovnávali dve skupiny vzoriek odobratých po dialýze. V jednej by bola dosiahnutá dávka primeraná, v druhej nedostatočná. Obe skupiny by pritom mohli byť podľa zloženia dychu veľmi dobre odlíšiteľné od stavu pred dialýzou. [1, 3]</p>
<p>Druhá otázka sa týka konkrétnej látky. Ak jej po výkone vo vydychovanom vzduchu ubudlo, aký podiel na tom mala dialýza? Na odpoveď by sme potrebovali vedieť, ako sa menila jej koncentrácia v krvi, koľko látky prešlo do dialyzátu a koľko jej pacient v rovnakom čase prijal alebo vydýchol. Už staršie súbežné vyšetrenia krvi a dychu ukázali, ako výrazne môže výsledok ovplyvniť kontakt krvi s mimotelovým okruhom aj vzduch v miestnosti. [2]</p>
<p>Obe otázky spolu súvisia iba čiastočne. Na odhad zmeny koncentrácie močoviny v krvi by mohla poslúžiť aj látka, ktorá vzniká v ústnej dutine. Príkladom je amoniak. Naopak, aj keby sme dokázali, že určitá prchavá látka prechádza cez dialyzačnú membránu, ešte by sme museli overiť, ako presne jej zmena v dychu vystihuje odstránenie močoviny u konkrétneho pacienta. [7, 8, 9]</p>
<h2>Jeden výkon u každého pacienta</h2>
<p>Do štúdie zaradili 62 dospelých liečených udržiavacou hemodialýzou, ktorí dokázali poskytnúť vzorku vydychovaného vzduchu. Vylučovacími kritériami boli okrem iného akútna infekcia v predchádzajúcich dvoch týždňoch, akútna kardiovaskulárna príhoda v posledných troch mesiacoch, aktívne zhubné ochorenie a hospitalizácia v predchádzajúcom mesiaci. Zdravú porovnávaciu skupinu tvorilo 32 osôb bez známej chronickej choroby obličiek. [1]</p>
<p>Pred výkonom odobrali vzorku všetkým pacientom. V prvom centre chýbala jedna vzorka po dialýze. Autori chýbajúcu hodnotu nenahrádzali odhadom. Na párové porovnanie tak mali v tomto centre 21 dvojíc vzoriek a v ďalších dvoch po 20. Každý zdravý účastník poskytol jednu vzorku. Z celkového počtu 155 vzoriek pochádzalo teda 122 od 61 pacientov s oboma odbermi. [1]</p>
<p>Označenie hemodialýza zahŕňa v tejto práci niekoľko spôsobov liečby. Zo vstupnej tabuľky vyplýva, že 27 pacientov liečili hemodialýzou, ďalších 27 hemodiafiltráciou a ôsmich hemodialýzou v kombinácii s hemoperfúziou. V treťom centre nemal hemoperfúziu nikto. Všetkých 20 pacientov tam malo ako cievny prístup artériovenóznu fistulu. V prvých dvoch centrách ju malo 38 zo 42 pacientov. [1]</p>
<p>Párové usporiadanie má pri takomto výbere výhodu. Zmenu u pacienta po výkone posudzujeme podľa jeho vlastnej východiskovej hodnoty. Pri porovnaní so zdravými osobami už túto výhodu strácame. V treťom centre bol napríklad priemerný vek pacientov 59,9 roka a zdravých účastníkov 38,1 roka. Autori skupiny podľa veku nepárovali a pri porovnaní štatisticky nezohľadnili rozdiely vo vstupných charakteristikách. Rozdiel medzi skupinami preto nemožno v celom rozsahu pripísať zlyhaniu obličiek. [1]</p>
<h2>Čo znamenala nula v laboratórnom zázname</h2>
<p>Účastníci pri pokojnom dýchaní vydychovali do vopred vyčistených jednorazových vakov. Takto získaná vzorka obsahovala vzduch z rôznych fáz výdychu. Autori neoddeľovali koncovú časť výdychu ani osobitne nezbierali vzduch vydychovaný nosom. Pri látke, ktorá vzniká aj v ústnej dutine, to môže podstatne ovplyvniť biologickú interpretáciu nálezu. [1, 8]</p>
<p>Po tepelnej desorpcii vyšetrili vzorky plynovou chromatografiou spojenou s hmotnostnou spektrometriou. Chromatografickým píkom priradili názvy látok podľa zhody s knižnicou spektier. Do analýzy vstúpili píky so skóre zhody najmenej 70 a s retenčným časom najviac 20 minút. Ak viacerým píkom v jednej vzorke priradili rovnaký názov, ich plochy sčítali. Identifikácia jednotlivých zlúčenín podľa knižnice zostáva predbežná. [1]</p>
<p>Plochu píku vydelili plochou referenčného píku deutérovaného naftalénu. Výsledkom bola normalizovaná intenzita signálu v relatívnych jednotkách. Keď žiadny pík nespĺňal kritériá pre danú látku, do súboru zapísali nulu. Tá vyjadruje, že použitým postupom sa príslušný signál nepodarilo zachytiť. Aj vo vzorke s nulovým zápisom mohla byť látka prítomná v nízkej koncentrácii. [1]</p>
<p>Rozdiel medzi dvoma takýmito hodnotami nemožno prepočítať na množstvo látky, ktorú pacient vydýchol. Aj pri presne známej koncentrácii vo vydychovanom vzduchu by sme na výpočet množstva potrebovali poznať objem vzduchu, ktorý pacient vydýchol za sledovaný čas. Ak by nás zaujímalo, koľko látky sa touto cestou z organizmu vylúčilo, museli by sme zohľadniť aj jej prívod vdychovaným vzduchom. Výpočet klírensu dialyzátora by si vyžadoval ďalšie merania v mimotelovom okruhu. [1, 2]</p>
<h2>Ako sa zo 685 signálov vybralo 111</h2>
<p>V celom súbore našli 685 rôznych signálov. Až 615 z nich zachytili najviac v pätine vzoriek. Pri takomto zastúpení núl by o výsledku mnohých porovnaní rozhodovalo len niekoľko odberov. Autori preto ešte pred testovaním rozdielov vyžadovali záchyt aspoň v 15 vzorkách celkovo a najmenej v troch vzorkách z každej porovnávanej skupiny. Pri výbere nepoužili veľkosť pozorovanej zmeny ani jej štatistickú významnosť. [1]</p>
<p>V 61 dvojiciach odpočítali od hodnoty po výkone hodnotu pred výkonom. Na porovnanie použili obojstranný Wilcoxonov párový test s Prattovým postupom pri nulových rozdieloch. Pri vyhodnotení 111 testov použili korekciu podľa Benjaminiho a Hochberga. Za štatisticky významné považovali zmeny s upravenou hodnotou q pod 0,05. Analýza mala prieskumný charakter. Hoci štúdiu zaregistrovali, podľa autorov nebol plán štatistických analýz vopred registrovaný. [1]</p>
<p>Pri čítaní výsledkov treba sledovať, na ktorú skupinu pacientov sa vzťahuje menovateľ. Najprv autori hodnotili všetkých 61 párov vrátane tých, v ktorých sa pri jednom alebo oboch odberoch zaznamenala nula. Potom osobitne porovnali, ako často po výkone signál pribudol alebo vymizol. Napokon hodnotili zmenu intenzity iba u pacientov, u ktorých látku zachytili pri oboch odberoch. Zmeny záchytu posudzovali exaktným McNemarovým testom a zmeny intenzity Wilcoxonovým párovým testom po logaritmickej transformácii hodnôt podľa vzorca ln(1 + intenzita). Korekciu na viacnásobné testovanie uplatnili pre každý súbor testov samostatne. V analýze intenzity sa počet hodnotených pacientov môže pri jednotlivých látkach líšiť. [1]</p>
<p>Autori overili aj to, ako výsledok závisí od spracovania nulových rozdielov. Keď dvojice s rovnakou hodnotou pred výkonom a po ňom z Wilcoxonovho testu vyradili, štatisticky významných zostalo 22 z pôvodných 25 zmien. Nijaká ďalšia zmena hranicu významnosti neprekročila. [1]</p>
<h2>Cyklohexanol, benzén a acetón</h2>
<p>Najvýraznejší posun smerom nahor zaznamenali pri cyklohexanole. V 43 pároch intenzita stúpla, v dvoch klesla a v 16 sa nezmenila. Hodnota poradovej biseriálnej korelácie pre párové údaje bola 0,93 (95 % interval spoľahlivosti od 0,82 do 1,00). Tento ukazovateľ vyjadruje, do akej miery sa súčty poradí kladných a záporných rozdielov líšia. Z hodnoty 0,93 sa nedá vyvodiť percentuálny vzostup koncentrácie. [1]</p>
<p>U 27 pacientov sa cyklohexanol podarilo zachytiť až po výkone, u jedného len pred ním. Zo 17 pacientov, u ktorých ho zachytili pri oboch odberoch, sa u 16 intenzita zvýšila. Na celkovom vzostupe sa teda podieľali oba javy. Pri 1-propanole prevažoval vzostup intenzity u pacientov so záchytom pri oboch odberoch. Signál zosilnel v 43 z 56 párov s oboma merateľnými hodnotami. [1]</p>
<p>Benzén zachytili u 19 pacientov iba pred výkonom a u dvoch iba po ňom. Zo štyroch dvojíc s zachyteným signálom pri oboch odberoch by sme len ťažko odhadli typický pokles intenzity. Pri acetóne sa takáto analýza dala urobiť až u 60 pacientov a u 44 z nich intenzita klesla. Podobne klesla pri limonéne v 41 z 57 a pri nonanale v 42 z 52 hodnotiteľných párov. [1]</p>
<p>Obe zložky zmeny môžu mať aj opačný smer. Pri acetoíne pribudlo po výkone 17 záchytov a šesť ich ubudlo. Spomedzi 16 pacientov s zachyteným signálom pri oboch odberoch však u 12 intenzita klesla. Po korekcii na viacnásobné testovanie ani jedna z týchto dvoch čiastkových zmien nedosiahla štatistickú významnosť. Pri ďalšom overovaní testu by preto záležalo aj na tom, ako laboratórium vyhodnotí vzorky, v ktorých signál nezachytilo. [1]</p>
<h2>Čo sa našlo vo vzduchu dialyzačnej sály</h2>
<p>V prvom centre odoberali 10. apríla 2025 od siedmej do sedemnástej hodiny každú hodinu vzorku vzduchu v dialyzačnej sále a na lôžkovom oddelení. K jedenástim vzorkám z každého priestoru pribudla jedna z miestnosti na prípravu liekov. V súbore 23 vzoriek našli zhodu s názvami 36 zo 111 hodnotených signálov v dychu. Patrilo k nim aj desať z 25 signálov, ktoré sa po dialýze štatisticky významne zmenili. [1]</p>
<p>1-propanol zachytili vo všetkých 11 vzorkách zo sály aj vo všetkých 11 vzorkách z oddelenia. Pri cyklohexanóne bol rozdiel nápadný. V dialyzačnej sále ho zachytili v deviatich z 11 vzoriek, na oddelení ani raz. Cyklohexanol, pri ktorom v dychu zaznamenali najvýraznejší vzostup, vo vzorkách vzduchu nesplnil kritériá identifikácie. [1]</p>
<p>Cyklohexanón a cyklohexanol si tu zasluhujú osobitnú pozornosť. Autori vyslovili hypotézu, že časť cyklohexanolu vo vydychovanom vzduchu mohla vzniknúť metabolickou premenou cyklohexanónu po expozícii. Aj samotný signál cyklohexanónu v dychu zosilnel v 26 zo 40 dvojíc s oboma merateľnými hodnotami. Rozdiel medzi ôsmimi novými záchytmi a jednou stratou záchytu však po korekcii nebol štatisticky významný. [1]</p>
<p>Na overenie tejto hypotézy chýba spojenie medzi odberom vzduchu v sále a odberom dychu konkrétneho pacienta. Jedenásť meraní v jednej miestnosti počas jedného dňa nevypovedá o expozícii jedenástich rôznych pacientov. Autori podľa meraní v miestnosti nekorigovali výsledky jednotlivých pacientov. Navyše aj poradie analýz vzduchu do veľkej miery záviselo od miesta odberu. Z ich práce sa nedá určiť, koľko cyklohexanónu pacient vdýchol, či sa k nemu dostal aj inou cestou a aká časť sa prípadne premenila na cyklohexanol. [1]</p>
<p>Paweł Mochalski a spoluautori identifikovali v krvi a dychu 60 prchavých organických zlúčenín. Po vylúčení kontaminantov opísali pri šiestich látkach zmenu v krvi aj v dychu počas hemodialýzy. Patrili k nim izoprén a benzén. Zároveň doložili vplyv materiálov mimotelového okruhu a nemocničného ovzdušia. Pri určovaní pôvodu látky má preto zmysel vyšetrovať súčasne viacero možných zdrojov. Zo samotného nálezu v dychu nemožno vyvodiť záver o bezpečnosti konkrétneho dialyzátora. [1, 2]</p>
<h2>Čo ukázala simulovaná hemodialýza</h2>
<p>V staršej práci Enrica Capodicasu a spoluautorov sa koncentrácia izoprénu vo vydychovanom vzduchu zvýšila u všetkých 20 pacientov. Pri etáne, propáne, butáne a pentáne podobnú zmenu nepozorovali. V ďalšej štúdii u 22 pacientov po hemodialýze koncentrácia trimetylamínu klesla a koncentrácia izoprénu stúpla. Pri izopréne sa pritom nepreukázala štatisticky významná korelácia s vyšetrovanými krvnými ukazovateľmi. [4, 6]</p>
<p>V troch čínskych centrách sa tento vzostup nepotvrdil. Signál izoprénu zosilnel u 27 pacientov, zoslabol u 30 a u štyroch sa nezmenil. Rozdiel nebol štatisticky významný (q = 0,477). Pri porovnávaní prác treba vziať do úvahy, že Yang a spoluautori merali relatívnu intenzitu signálu, kým v starších prácach autori uvádzali koncentráciu izoprénu. Či rozdiel v metodike vysvetľuje aj rozdiel vo výsledkoch, z týchto údajov nevieme určiť. [1, 4, 6]</p>
<p>Na odlíšenie účinku samotného mimotelového obehu od účinku odstraňovania rozpustených látok poslúžil jednoduchý experiment. Capodicasa a spoluautori sledovali izoprén pri krátkej dvojhodinovej dennej hemodialýze. U ôsmich pacientov uskutočnili aj simulovaný výkon. Krv pretekala dialyzátorom bez prietoku dialyzátu a bez ultrafiltrácie. Koncentrácia izoprénu v dychu stúpla pri oboch postupoch. [5]</p>
<p>Tento pokus spochybňuje vysvetlenie, podľa ktorého je vzostup izoprénu podmienený odstránením rozpustených látok dialýzou. Neurčuje však, ktorý podnet pri mimotelovom obehu zmenu vyvolal. Pre vývoj dychového testu má výsledok praktický význam. Ak sa určitý signál mení aj pri simulovanom výkone, môže sa veľmi dobre uplatniť pri rozlišovaní vzoriek pred mimotelovým obehom a po ňom a pritom poskytnúť málo informácií o dosiahnutom klírense. [4, 5, 6]</p>
<h2>Amoniak vzniká aj v ústnej dutine</h2>
<p>Pri amoniaku máme k dispozícii aj súbežné merania močoviny v krvi. Narasimhan a spoluautori sledovali počas dialýzy sedem pacientov a porovnávali koncentrácie amoniaku v dychu s koncentráciami močovinového dusíka a kreatinínu v krvi. Už v tejto malej práci našli súvislosť medzi priebehom hodnôt. Pri posudzovaní presnosti treba rozlišovať, ako tesne sa hodnoty menia spolu u jedného pacienta a ako presne by sa podľa rovnakého vzťahu dala odhadnúť hodnota u iného pacienta. [9]</p>
<p>Schönermarck a spoluautori vyšetrili 18 pacientov pred hemodialýzou, počas nej a 30 minút po jej skončení. Porovnávaciu skupinu tvorilo 11 zdravých dobrovoľníkov. Koncentrácia amoniaku v dychu počas výkonu klesala a súvisela so sérovou koncentráciou močoviny. Autori uviedli koeficient determinácie 0,74. U tých istých pacientov koncentrácia izoprénu stúpala. [7]</p>
<p>Chen a spoluautori skúmali, ako sa močovina v krvi premieta do nálezu amoniaku vo vzduchu vydychovanom ústami. Koncentrácia močoviny v slinách súvisela s jej koncentráciou v krvi. Pôsobením ureázy sa močovina v ústnej dutine štiepi a vzniká amoniak, ktorý zo slín prechádza do vydychovaného vzduchu. Výsledok tak závisí aj od aktivity ureázy a kyslosti slín. Dvaja pacienti s rovnakou koncentráciou močoviny v krvi preto nemusia mať rovnakú koncentráciu amoniaku v dychu. [8]</p>
<p>Tieto práce objasňujú, prečo má zmysel skúmať jednotlivé látky cielene. Pri fenole porovnali Eickel a spoluautori vzorky dychu a plazmy šiestich pacientov a vyšetrili aj dych šiestich zdravých osôb. U troch pacientov opísali zvýšené hodnoty pred výkonom a následný pokles v dychu aj v plazme do rozmedzia hodnôt kontrolnej skupiny. Takýto súbeh je podnetom na ďalšie merania. Z troch pozorovaní sa nedá určiť hranica, pri ktorej by bolo bezpečné výkon ukončiť. [10]</p>
<h2>Ako presne sa dá rozpoznať čas odberu</h2>
<p>Assady a spoluautori použili v pilotnej štúdii senzory na báze nanomateriálov. Vyšetrili dych 26 pacientov a 11 zdravých osôb. Počas hemodialýzy sa profil prchavých látok u pacientov priblížil profilu zdravých osôb, hoci sa s ním celkom nezhodoval. V práci Yanga a spoluautorov sa však po výkone niektoré rozdiely oproti zdravým osobám zvýraznili. Napríklad pri cyklohexanole sa pred výkonom rozdiel medzi skupinami štatisticky nepotvrdil, no po výkone bola intenzita signálu u pacientov vyššia ako u zdravých osôb. [1, 3]</p>
<p>Yang a spoluautori mohli vďaka účasti troch centier overiť, ako sa model vytvorený na jednom súbore vzoriek osvedčí na inom pracovisku. Údaje z prvých dvoch centier použili na výber premenných, modelu aj rozhodovacieho prahu. Tretie centrum si vyhradili na overenie. Obe vzorky toho istého pacienta pri krížovej validácii vždy zaradili do tej istej skupiny. Model XGBoost tak pri vývoji nemohol využiť jednu vzorku na učenie a druhú na hodnotenie presnosti v tom istom kroku. [1]</p>
<p>V treťom centre mal model pri rozlišovaní vzoriek pred výkonom a po ňom plochu pod krivkou závislosti citlivosti od podielu falošne pozitívnych výsledkov 1,000. Pri vopred zvolenom prahu 0,359 správne zaradil všetkých 20 vzoriek pred výkonom a 19 z 20 vzoriek po výkone. Jeden chybný výsledok pri maximálnej ploche pod krivkou nie je rozpor. Plocha hodnotí poradie vzoriek podľa skóre pri všetkých možných prahoch. Pri konkrétnom prahu môže aj správne zoradená vzorka ležať na nesprávnej strane hranice. [1]</p>
<p>Pri opakovanom výbere pacientov z tohto centra so zachovaním dvojíc vzoriek vyšiel pre plochu pod krivkou 95 % interval spoľahlivosti od 1,000 do 1,000. V každom takomto výbere sa opäť mohli objaviť len pacienti z pôvodnej dvadsiatky. Výpočet nezahŕňal neistotu spojenú s výberom ďalšieho pracoviska ani s opakovaným vývojom modelu. Pri rozlišovaní vzoriek pacientov pred výkonom od vzoriek zdravých osôb použili autori iný model, metódu náhodného lesa. Plocha pod krivkou dosiahla 0,735 (95 % interval spoľahlivosti od 0,510 do 0,910). [1]</p>
<h2>Do akej miery výsledok závisel od pracoviska</h2>
<p>Pri cyklohexanole bol v prvom centre medián zmeny nulový. Až v 16 z 21 dvojíc sa totiž hodnota nezmenila. Pritom v celom súbore mal práve cyklohexanol najvýraznejší vzostup. Pri 1-propanole bol medián párovej zmeny vo všetkých troch centrách kladný, ale veľkosť zmeny sa medzi nimi líšila. Zhoda v smere zmeny teda ešte nezaručuje, že na rôznych pracoviskách možno použiť rovnakú rozhodovaciu hranicu. [1]</p>
<p>Pri 32 zo 111 signálov sa rozdelenie párových zmien medzi centrami štatisticky významne líšilo. Výrazné rozdiely boli aj pri cyklohexanole a cyklohexanóne. Po vyradení siedmich úplných párov od pacientov liečených aj hemoperfúziou zostalo 54 dvojíc vzoriek. Z pôvodných 25 signálov si 21 zachovalo štatistickú významnosť. Táto analýza ukazuje, že väčšinu pozorovaných zmien nemožno vysvetliť výlučne zaradením malej skupiny s hemoperfúziou. Veľkosť účinku samotnej hemoperfúzie z nej nepoznáme. [1]</p>
<p>Časť rozdielov mohla vzniknúť až v laboratóriu. Pri vzorkách dialyzovaných pacientov z prvého centra sa nastavenie detektora líšilo od nastavenia pri ostatných vzorkách. Navyše sa vzorky analyzovali po skupinách podľa času odberu vo vzťahu k výkonu. Poradie laboratórnych meraní teda nebolo náhodné. Ak by sa počas série menila odozva prístroja, časť tejto zmeny by sa mohla javiť ako rozdiel medzi vzorkami pred dialýzou a po nej. [1]</p>
<p>Ani úspešné overenie v treťom centre túto možnosť nevylučuje. Ak sa rovnaký spôsob zoraďovania vzoriek použije na všetkých pracoviskách, môže sa s ním preniesť aj rovnaký zdroj skreslenia. Pri opakovaní štúdie by preto bolo účelné premiešať poradie laboratórnych analýz a pritom zachovať informáciu o tom, ktoré vzorky patria tomu istému pacientovi. [1]</p>
<h2>Dôsledky pre dialyzačné stredisko</h2>
<p>Britská nefrologická spoločnosť Renal Association v odporúčaniach z roku 2019 pre pacientov dialyzovaných trikrát týždenne uprednostnila pri hodnotení odstránenia malých molekúl ekvilibrovaný ukazovateľ Kt/V. V tomto pomere predstavuje K klírens močoviny, t čas dialýzy a V distribučný objem močoviny. Výpočet zohľadňuje aj vzostup koncentrácie močoviny v krvi pri vyrovnávaní koncentrácií medzi telesnými priestormi po dialýze. Osobitne sa odporúčania venujú posudzovaniu objemového stavu a prevencii nadmernej rýchlosti ultrafiltrácie. Ani spoľahlivý neinvazívny odhad odstránenia močoviny by sám osebe neodpovedal na otázku, či pacient dobre toleruje odstraňovanie tekutiny. [11]</p>
<p>Yang a spoluautori neporovnali dychový profil s relatívnym poklesom koncentrácie močoviny v krvi ani s ukazovateľom Kt/V. Autori nesledovali súvislosť dychového profilu s príznakmi ani s ďalším klinickým priebehom. Z výsledkov preto nemožno odvodiť, kedy výkon skrátiť alebo predĺžiť, ani podľa nich voliť medzi hemodialýzou a hemodiafiltráciou. [1, 4, 7]</p>
<p>U pacienta hospitalizovaného v poslednom mesiaci alebo po akútnej kardiovaskulárnej príhode v posledných troch mesiacoch by sme navyše prekročili hranice skúmaného súboru. Osobitne chýbajú údaje o krehkých pacientoch, ktorí nedokážu spoľahlivo poskytnúť vzorku. Výsledky jedného výkonu u pacientov na udržiavacej hemodialýze nemožno preniesť na kontinuálne očisťovanie krvi pri akútnom poškodení obličiek, na peritoneálnu dialýzu ani na sledovanie funkcie transplantovanej obličky. [1]</p>
<p>V registri ClinicalTrials.gov je pod číslom NCT07189741 uvedená štúdia zo Šanghaja, ktorá má v názve hodnotenie adekvátnosti hemodialýzy. Ako primárny ukazovateľ však uvádza podiel pozitívnych nálezov charakteristických prchavých organických zlúčenín v dychu pacientov a kontrolných osôb. Ani tento ukazovateľ sám osebe neurčí presnosť odhadu dialyzačnej dávky. Zo záznamu naposledy aktualizovaného v septembri 2025 sa nedá spoľahlivo určiť aktuálny stav náboru ani to, do akej miery sa skúmaný súbor prekrýva s publikovanou prácou. [1, 12]</p>
<p>Bližšie ku klinickej otázke sa dostali Wang a spoluautori. V pilotnej štúdii sa pomocou hmotnostnej spektrometrie pokúsili zo zloženia dychu odhadnúť koncentrácie močoviny a kreatinínu v krvi. Pri oboch látkach uviedli upravený koeficient determinácie nad 0,80. Ani tesná súvislosť medzi nameranými a odhadnutými koncentráciami však nehovorí, ako často by sa pri rozhodovaní o dostatočnosti dávky dialýzy odhad a meranie ocitli na opačných stranách zvolenej hranice. [11, 13]</p>
<p>Pre ďalšiu klinickú štúdiu by bolo užitočné sledovať toho istého pacienta počas viacerých výkonov. Popri vzorkách pred dialýzou a po nej by odbery počas výkonu a s odstupom po jeho skončení ukázali, či zmena pretrváva. Súbežné vyšetrenie krvi, dychu a okolitého vzduchu by pomohlo odlíšiť látku prijatú v sále od látky, ktorej koncentrácia v krvi počas výkonu klesá. Pri podozrení na pôvod v mimotelovom okruhu by bolo potrebné vyšetriť aj jeho jednotlivé súčasti. [1, 2, 5]</p>
<p>O využití v praxi by napokon rozhodlo, či dychový test medzi pacientmi odchádzajúcimi z dialyzačnej sály zachytí práve tých, u ktorých nezávislé meranie potvrdí nedostatočnú dávku. Osobitne by nás zaujímalo, koľkých z nich by označil za dostatočne dialyzovaných. Z poradia 40 vzoriek podľa skóre v treťom centre sa tento počet nedá ani odhadnúť. [1]</p>
<h2>Zdroje</h2>
<p><small><em>1. Xi Yang, Bo Zhang, Jiarong Ding, Tao Huang, Xiurong Ju, Lingyan Wu, Fangren Shi, Ping Liu, Meihua Guo, Jingfang Chen, Xiaoyang Tao. Bidirectional changes in exhaled volatile compounds during hemodialysis in a paired multicenter study. Biomark Res. 2026, 14(1), 176. <a href="https://doi.org/10.1186/s40364-026-01051-6" target="_blank" rel="noopener noreferrer">DOI 10.1186/s40364-026-01051-6</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/43133584/" target="_blank" rel="noopener noreferrer">PubMed 43133584</a>, <a href="https://link.springer.com/article/10.1186/s40364-026-01051-6" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>2. Paweł Mochalski, Julian King, Matthias Haas, Karl Unterkofler, Anton Amann, Gert Mayer. Blood and breath profiles of volatile organic compounds in patients with end-stage renal disease. BMC Nephrol. 2014, 15(1), 43. <a href="https://doi.org/10.1186/1471-2369-15-43" target="_blank" rel="noopener noreferrer">DOI 10.1186/1471-2369-15-43</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/24607025/" target="_blank" rel="noopener noreferrer">PubMed 24607025</a>, <a href="https://bmcnephrol.biomedcentral.com/articles/10.1186/1471-2369-15-43" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>3. Suheir Assady, Ophir Marom, Matan Hemli, Radu Ionescu, Raneen Jeries, Ulrike Tisch, Zaid Abassi, Hossam Haick. Impact of hemodialysis on exhaled volatile organic compounds in end-stage renal disease: a pilot study. Nanomedicine (Lond). 2014, 9(7), 1035 až 1045. <a href="https://doi.org/10.2217/nnm.13.85" target="_blank" rel="noopener noreferrer">DOI 10.2217/nnm.13.85</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/24066923/" target="_blank" rel="noopener noreferrer">PubMed 24066923</a>, <a href="https://www.tandfonline.com/doi/full/10.2217/nnm.13.85" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>4. B. Grabowska-Polanowska, P. Miarka, M. Skowron, G. Chmiel, A. Pietrzycka, I. Śliwka. Breath analysis as promising indicator of hemodialysis efficiency. Clin Exp Nephrol. 2019, 23(2), 251 až 257. <a href="https://doi.org/10.1007/s10157-018-1625-8" target="_blank" rel="noopener noreferrer">DOI 10.1007/s10157-018-1625-8</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/30121801/" target="_blank" rel="noopener noreferrer">PubMed 30121801</a>, <a href="https://link.springer.com/10.1007/s10157-018-1625-8" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>5. E. Capodicasa, F. Brunori, G. E. De Medio, M. A. Pelli, L. Vecchi, U. Buoncristiani. Effect of two-hour daily hemodialysis and sham dialysis on breath isoprene exhalation. Int J Artif Organs. 2007, 30(7), 583 až 588. <a href="https://doi.org/10.1177/039139880703000705" target="_blank" rel="noopener noreferrer">DOI 10.1177/039139880703000705</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/17674334/" target="_blank" rel="noopener noreferrer">PubMed 17674334</a>, <a href="https://journals.sagepub.com/doi/10.1177/039139880703000705" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>6. Enrico Capodicasa, Gianfranco Trovarelli, Gianna Evelina De Medio, Maria Antonietta Pelli, Giorgio Lippi, Claudio Verdura, Mario Timio. Volatile alkanes and increased concentrations of isoprene in exhaled air during hemodialysis. Nephron. 1999, 82(4), 331 až 337. <a href="https://doi.org/10.1159/000045448" target="_blank" rel="noopener noreferrer">DOI 10.1159/000045448</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/10450035/" target="_blank" rel="noopener noreferrer">PubMed 10450035</a>, <a href="https://karger.com/article/doi/10.1159/000045448" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>7. Ulf Schönermarck, Christina Dengler, Annegret Gmeinwieser, Siegfried Praun, Gustav Schelling, Michael Fischereder, Anne-Laure Boulesteix, Michael E. Dolch. Exhaled breath volatile organic and inorganic compound composition in end-stage renal disease. Clin Nephrol. 2016, 86(9), 132 až 140. <a href="https://doi.org/10.5414/cn108614" target="_blank" rel="noopener noreferrer">DOI 10.5414/cn108614</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/27443565/" target="_blank" rel="noopener noreferrer">PubMed 27443565</a>, <a href="https://www.dustri.com/article_response_page.html?artId=14604&amp;doi=10.5414/CN108614&amp;L=0" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>8. W Chen, S Laiho, O Vaittinen, L Halonen, F Ortiz, C Forsblom, P-H Groop, M Lehto, M Metsälä. Biochemical pathways of breath ammonia (NH3) generation in patients with end-stage renal disease undergoing hemodialysis. J Breath Res. 2016, 10(3), 036011. <a href="https://doi.org/10.1088/1752-7155/10/3/036011" target="_blank" rel="noopener noreferrer">DOI 10.1088/1752-7155/10/3/036011</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/27516572/" target="_blank" rel="noopener noreferrer">PubMed 27516572</a>, <a href="https://iopscience.iop.org/article/10.1088/1752-7155/10/3/036011" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>9. L. R. Narasimhan, William Goodman, C. Kumar N. Patel. Correlation of breath ammonia with blood urea nitrogen and creatinine during hemodialysis. Proc Natl Acad Sci U S A. 2001, 98(8), 4617 až 4621. <a href="https://doi.org/10.1073/pnas.071057598" target="_blank" rel="noopener noreferrer">DOI 10.1073/pnas.071057598</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/11296293/" target="_blank" rel="noopener noreferrer">PubMed 11296293</a>, <a href="https://pnas.org/doi/full/10.1073/pnas.071057598" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>10. Isabell Eickel, Anne-Christine Zygmunt, Frank Streit, Björn Tampe, Nils Kunze-Szikszay, Thorsten Perl. Phenol as a breath marker for hemodialysis of chronic kidney disease patients. J Breath Res. 2025, 19(3), 036009. <a href="https://doi.org/10.1088/1752-7163/add958" target="_blank" rel="noopener noreferrer">DOI 10.1088/1752-7163/add958</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/40373775/" target="_blank" rel="noopener noreferrer">PubMed 40373775</a>, <a href="https://iopscience.iop.org/article/10.1088/1752-7163/add958" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>11. Damien Ashby, Natalie Borman, James Burton, Richard Corbett, Andrew Davenport, Ken Farrington, Katey Flowers, James Fotheringham, R. N. Andrea Fox, Gail Franklin, Claire Gardiner, R. N. Martin Gerrish, Sharlene Greenwood, Daljit Hothi, Abdul Khares, Pelagia Koufaki, Jeremy Levy, Elizabeth Lindley, Jamie Macdonald, Bruno Mafrici, Andrew Mooney, James Tattersall, Kay Tyerman, Enric Villar, Martin Wilkie. Renal Association Clinical Practice Guideline on Haemodialysis. BMC Nephrol. 2019, 20(1), 379. <a href="https://doi.org/10.1186/s12882-019-1527-3" target="_blank" rel="noopener noreferrer">DOI 10.1186/s12882-019-1527-3</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/31623578/" target="_blank" rel="noopener noreferrer">PubMed 31623578</a>, <a href="https://bmcnephrol.biomedcentral.com/articles/10.1186/s12882-019-1527-3" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>12. Second People's Hospital, Shanghai. Dynamic Breath VOC Profiling as a Non-invasive Tool to Assess Hemodialysis Adequacy. ClinicalTrials.gov, 24. 9. 2025. <a href="https://clinicaltrials.gov/study/NCT07189741" target="_blank" rel="noopener noreferrer">NCT07189741</a>.</em></small></p>
<p><small><em>13. Maggie Haitian Wang, Ka Chun Chong, Malina Storer, John W Pickering, Zoltan H Endre, Steven YF Lau, Chloe Kwok, Maria Lai, Hau Yin Chung, Benny Chung Ying Zee. Use of a least absolute shrinkage and selection operator (LASSO) model to selected ion flow tube mass spectrometry (SIFT-MS) analysis of exhaled breath to predict the efficacy of dialysis: a pilot study. J Breath Res. 2016, 10(4), 046004. <a href="https://doi.org/10.1088/1752-7155/10/4/046004" target="_blank" rel="noopener noreferrer">DOI 10.1088/1752-7155/10/4/046004</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/27677705/" target="_blank" rel="noopener noreferrer">PubMed 27677705</a>, <a href="https://iopscience.iop.org/article/10.1088/1752-7155/10/4/046004" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>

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
    'log_prefix' => 'add_prchave-latky-v-dychu-hemodialyza_article',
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
