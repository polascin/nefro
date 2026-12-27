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
    'title'        => 'Riziko hospitalizácie pri peritoneálnej dialýze a hemodialýze',
    'slug'         => 'peritonealna-dialyza-hemodialyza-riziko-hospitalizacie',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'V peruánskej kohorte zaznamenali počas roka hospitalizáciu u 12,5 % pacientov na peritoneálnej dialýze a u 35 % pacientov na hemodialýze. Skupiny sa líšili vekom aj sebestačnosťou. Sledovanie sa začalo až po najmenej troch mesiacoch liečby tou istou metódou.',
    'content'      => <<<'HTML'
<p>V nemocnici v peruánskom meste Huancayo zaznamenali počas roka aspoň jednu hospitalizáciu u 15 zo 120 pacientov liečených peritoneálnou dialýzou (12,5 %) a u 49 zo 140 pacientov liečených hemodialýzou (35 %). Ak by sme pacientovi pred začatím liečby povedali, že voľbou peritoneálnej dialýzy zníži svoje riziko hospitalizácie z 35 % na 12,5 %, prisúdili by sme metóde aj rozdiely, ktoré mohli rozhodnúť už o jej výbere. [1]</p>
<p>Do štúdie zaradili len pacientov, ktorí sa aspoň tri mesiace nepretržite liečili tou istou metódou. V čase, keď sa začali počítať hospitalizácie, boli pacienti liečení peritoneálnou dialýzou v priemere o osem rokov mladší. Menej často mali v zdravotnej dokumentácii záznam o krehkosti alebo odkázanosti na pomoc inej osoby. Aj po štatistickej úprave zostal rozdiel výrazný. Na iných pracoviskách však pri porovnaní oboch metód zistili aj opačný vzťah. [1, 2, 3]</p>
<figure><img src="img/peritonealna-dialyza-hemodialyza-riziko-hospitalizacie.png" alt="Prázdne nemocničné lôžko v rannom svetle a dva prelínajúce sa farebné pásy symbolizujú porovnanie hospitalizácií pri dvoch dialyzačných metódach." width="1600" height="1000"><figcaption>Ilustračná scéna s prázdnym nemocničným lôžkom v rannom svetle. Dva farebné pásy v popredí znázorňujú porovnávané dialyzačné metódy.</figcaption></figure>
<h2>Odkedy počítame hospitalizácie</h2>
<p>Ak sa dialýza začne počas hospitalizácie, časť pobytu v nemocnici už má pacient za sebou, keď sa uskutoční prvý výkon. O dĺžke tohto pobytu môže rozhodovať aj stav, pre ktorý bolo potrebné začať dialyzovať bez prípravy. Pri rozhovore o tom, ako bude vyzerať život s dialýzou doma alebo v stredisku, nás zaujíma aj to, ako často sa pacient po prepustení do nemocnice vráti. Tieto dve otázky si vyžadujú odlišný začiatok sledovania. [1, 8]</p>
<p>Luis Arellan Bravo, Marshory Gabriella Nacion Garcia a Joshi Acosta Barriga spracovali elektronickú zdravotnú dokumentáciu dospelých s chronickou chorobou obličiek v piatom štádiu v zariadení Hospital Nacional Ramiro Prialé Prialé v rokoch 2022 až 2024. V retrospektívnej kohorte sledovali pacientov, ktorí sa už dialýzou liečili, aj tých, ktorí s ňou v sledovanom období začali. V prvej skupine sa sledovanie začalo 1. januára 2022, ak pacient už vtedy spĺňal podmienku troch mesiacov liečby. V druhej sa začalo deň po uplynutí tejto lehoty. [1]</p>
<p>Z 320 posúdených pacientov vyradili 22 pre liečbu kratšiu ako tri mesiace a 25 pre zmenu metódy pred začiatkom sledovania. Ďalší ôsmi mali v anamnéze transplantáciu obličky a piati nedosiahli vek 18 rokov. O šesťdesiatich vyradených zostali k dispozícii súhrnné počty podľa dôvodu vyradenia a metódy. Ich jednotlivé klinické charakteristiky už autori nemohli porovnať s charakteristikami zaradených pacientov. [1]</p>
<p>Pri voľbe prvej metódy by nás osobitne zaujímal priebeh liečby u 25 pacientov, ktorí metódu zmenili ešte pred zaradením. Ak k zmene viedla komplikácia vyžadujúca pobyt v nemocnici, pri takto vymedzenom sledovaní sa o nej nedozvieme. Príčiny jednotlivých zmien z uvedených počtov nepoznáme. Nemožno teda určiť ani to, ako by sa po započítaní skorých príhod zmenil rozdiel medzi metódami. [1]</p>
<p>Za hospitalizáciu autori považovali každý zaznamenaný pobyt dlhší ako 24 hodín. Započítali aj pobyt na urgentnom príjme alebo na pozorovaní, ak presiahol túto hranicu. Pri porovnávaní s vlastným strediskom sa oplatí najprv zistiť, či sa do jeho prehľadu hospitalizácií dostane aj pacient, ktorý strávil na pozorovaní viac ako deň a potom odišiel domov bez prijatia na lôžkové oddelenie. V peruánskej práci by sa započítal. [1]</p>
<h2>Koľkých pacientov prijali aspoň raz</h2>
<p>Počas dvanástich mesiacov od zaradenia zaznamenali aspoň jednu hospitalizáciu u 64 z 260 pacientov. Podiel hospitalizovaných bol pri peritoneálnej dialýze o 22,5 percentuálneho bodu nižší ako pri hemodialýze. Tento rozdiel sme vypočítali z publikovaných podielov bez zohľadnenia rozdielov v zložení skupín. Prepočet na počet pacientov, ktorých treba liečiť peritoneálnou dialýzou, aby sa predišlo jednej hospitalizácii, by predpokladal príčinný účinok, ktorý táto štúdia nedokázala. [1]</p>
<p>Pri porovnaní peritoneálnej dialýzy s hemodialýzou bolo neupravené relatívne riziko 0,36 (95 % interval spoľahlivosti 0,21 až 0,60). V Poissonovom regresnom modeli s robustným odhadom rozptylu dosiahlo po úprave hodnotu 0,40 (95 % interval spoľahlivosti 0,21 až 0,76, p = 0,005). Referenčnou skupinou v oboch výpočtoch boli pacienti liečení hemodialýzou. [1]</p>
<p>Upravené relatívne riziko 0,40 vyjadruje pomer rizík v oboch skupinách. Pri jeho výpočte rozhodovalo, či pacienta hospitalizovali aspoň raz. Pacient s jediným krátkym pobytom má pri tomto výpočte rovnakú váhu ako pacient, ktorý sa do nemocnice opakovane vracal a strávil tam niekoľko týždňov. Ak by sa po zmene starostlivosti podarilo obmedziť iba opakované prijatia, podľa tohto ukazovateľa by sa výsledok strediska vôbec nemusel zmeniť. [1, 2]</p>
<p>V hlavnom modeli autori zohľadnili vek, diabetes mellitus, krehkosť alebo funkčnú závislosť, vzdelanie, koncentráciu albumínu, koncentráciu hemoglobínu a ukazovateľ dávky dialýzy Kt/V. Hodnota Kt/V vyjadruje súčin klírensu močoviny (K) a času dialýzy (t) vydelený distribučným objemom močoviny (V). Pri interpretácii záleží aj na tom, kedy jednotlivé údaje získali. Vek pri zaradení a koncentrácia albumínu po niekoľkých mesiacoch dialýzy nemajú v úvahe o príčine hospitalizácie rovnaké postavenie. [1]</p>
<h2>Čo sa štatistickou úpravou nepodarilo oddeliť</h2>
<p>Pri výbere metódy v tejto nemocnici zavážili pridružené choroby, klinická stabilita, sebestačnosť, pomoc rodiny aj vzdialenosť od nemocnice. Na rozhodovaní sa podieľali pacient a jeho rodina. Priemerný vek v skupine liečenej hemodialýzou bol 61,4 roka oproti 53,1 roka pri peritoneálnej dialýze. Pacienti v hemodialyzačnej skupine mali pri zaradení za sebou dlhšie obdobie dialyzačnej liečby. [1]</p>
<p>Krehkosť alebo závislosť od pomoci inej osoby autori zaznamenali vtedy, keď ju ošetrujúci tím výslovne opísal v dokumentácii. Z chýbajúceho zápisu ťažko usúdiť, či pacient doma všetko zvládal sám. Človek, ktorému rodina každý deň pomáha s liečbou, môže mať o sebestačnosti v dokumentácii rovnako stručný záznam ako človek, ktorý nijakú pomoc nepotrebuje. Práve rozsah dostupnej pomoci môže rozhodnúť o tom, či vôbec prichádza do úvahy domáca liečba. [1, 5]</p>
<p>Koncentrácie albumínu a hemoglobínu boli pri peritoneálnej dialýze vyššie, koncentrácia C-reaktívneho proteínu bola vyššia pri hemodialýze. Laboratórne hodnoty namerané po začatí liečby môžu čiastočne odrážať aj jej dovtedajší priebeh. Ak by napríklad časť vzťahu medzi metódou a hospitalizáciou sprostredkovala zmena niektorého z týchto ukazovateľov, úpravou na jeho hodnotu by sme časť skúmaného vzťahu odstránili. Ide o možné vysvetlenie, ktoré zo samotného rozdielu koncentrácií nemožno potvrdiť. [1]</p>
<p>Pri hemodialýze pracovisko uvádzalo Kt/V za jeden výkon, pri peritoneálnej dialýze za týždeň. Tieto hodnoty nemožno priamo porovnávať. Autori preto zopakovali analýzu aj bez tohto ukazovateľa. Relatívne riziko bolo 0,44 (95 % interval spoľahlivosti 0,26 až 0,76). Smer asociácie sa po vynechaní Kt/V nezmenil. [1]</p>
<p>V ďalšej analýze autori vybrali premenné, ktoré podľa ich predpokladu mohli predchádzať voľbe metódy alebo ich samotná metóda neovplyvnila. Zohľadnili vek, pohlavie, vzdelanie, miesto pôvodu, podporu rodiny, artériovú hypertenziu, diabetes mellitus a ischemickú chorobu srdca. Aj v tomto modeli bolo relatívne riziko nižšie pri peritoneálnej dialýze (0,37, 95 % interval spoľahlivosti 0,21 až 0,64). Z údaja o podpore rodiny však ešte nevieme, koľko pomoci pacient denne potreboval a koľko jej skutočne dostal. [1]</p>
<h2>Čas do prvého prijatia a problém úplnosti záznamov</h2>
<p>V Coxovom modeli dosiahol upravený pomer hazardov prvej hospitalizácie pri peritoneálnej dialýze oproti hemodialýze 0,37 (95 % interval spoľahlivosti 0,17 až 0,82, p = 0,014). V priebehu sledovania sa tu porovnáva okamžité riziko prijatia u pacientov, ktorí dovtedy hospitalizovaní neboli a ešte sú sledovaní. Práve pri poslednej podmienke má peruánsky súbor závažné obmedzenie. [1]</p>
<p>Každému pacientovi bez zaznamenanej hospitalizácie priradili v databáze 365 dní sledovania. Po zaradení do kohorty sa v nej nedali osobitne rozlíšiť úmrtie, transplantácia obličky a zmena dialyzačnej metódy. Ak pacient zomrel pred prvou hospitalizáciou, od úmrtia už nemohol byť prijatý. Ak prešiel na inú metódu, pri ďalšom prijatí mohol byť liečený inak, než uvádza jeho pôvodné zaradenie. Každá z týchto situácií si pri analýze vyžaduje iný postup. [1, 3]</p>
<p>Zo záznamu bez hospitalizácie preto nemožno vždy vyčítať, že pacient prežil celý rok bez pobytu v nemocnici. Navyše sa do nemocničného informačného systému nemuseli dostať prijatia v iných zariadeniach. Ak by sa pacienti jednej skupiny liečili mimo sledovanej nemocnice častejšie, skreslilo by to aj jednoduché porovnanie ročných podielov. Smer ani veľkosť možného skreslenia nepoznáme. Zhoda výsledkov oboch modelov má v tejto situácii obmedzenú výpovednú hodnotu, lebo oba vychádzajú z tých istých záznamov. [1]</p>
<h2>Koľko dní strávili v nemocnici</h2>
<p>V tabuľke 7 pôvodnej práce sa mení menovateľ. Pri počte pobytov a ich súhrnnom trvaní zostáva v porovnaní iba 15 hospitalizovaných pacientov liečených peritoneálnou dialýzou a 49 hospitalizovaných pacientov liečených hemodialýzou. V prvej skupine bol medián počtu hospitalizácií jeden, v druhej dva (p = 0,063). Medián celkového času stráveného v nemocnici bol osem oproti desiatim dňom (p = 0,105). [1]</p>
<p>Z rozdielu mediánov nemožno vyvodiť, že pacient na peritoneálnej dialýze strávi za rok v nemocnici v priemere o dva dni menej. V tomto výpočte chýbajú všetci, ktorí sa do nemocnice nedostali ani raz. Aj medzi hospitalizovanými zostáva pri takom malom počte pacientov značná neistota. Ani pri jednom z oboch vedľajších ukazovateľov sa nepreukázala rovnocennosť metód. [1]</p>
<p>Príčiny prvého prijatia sa medzi skupinami líšili. Zo skupiny liečenej peritoneálnou dialýzou prijali sedem z pätnástich hospitalizovaných pre peritonitídu alebo inú infekciu súvisiacu s touto liečbou. Zo 49 hospitalizovaných pri hemodialýze prijali 14 pre infekciu dýchacích ciest, 12 pre kardiovaskulárnu príčinu a desať pre trombózu alebo infekciu cievneho prístupu. Údaje vychádzajú z hlavnej prepúšťacej diagnózy pri prvej hospitalizácii. [1]</p>
<p>Pre dialyzačné stredisko má význam aj otázka, čo sa stalo po prvom prepustení. Ak pacienta najprv prijali pre pneumóniu a o mesiac pre trombózu cievneho prístupu, v takomto prehľade príčin sa trombóza neobjaví. Z tabuľky prvých prijatí teda nezistíme, koľko nemocničnej starostlivosti si za rok vyžiadali všetky komplikácie cievneho prístupu. [1, 3]</p>
<h2>Opačný výsledok v holandskej kohorte</h2>
<p>Holandskí výskumníci sledovali v 31 nemocniciach 695 pacientov, ktorí začali dialyzačnú liečbu od 1. januára 2012 do 1. januára 2017. Aj tu boli podmienkou zaradenia najmenej tri mesiace dialyzačnej liečby. Pri opise súboru rozdelili pacientov podľa metódy, ktorou sa liečili po troch mesiacoch. Na peritoneálnej dialýze ich bolo 252 a na hemodialýze 443. Hospitalizáciu trvajúcu aspoň 24 hodín priradili vždy k metóde, ktorou sa pacient liečil v čase prijatia. Pri zmene metódy tak mohol ten istý človek prispieť časom sledovania do oboch skupín. [3]</p>
<p>Na jeden pacientorok pripadalo pri peritoneálnej dialýze 2,3 hospitalizácie a pri hemodialýze 1,4. Rozdiel v opačnom smere ako v Peru pretrval aj vtedy, keď sa autori obmedzili na prvú hospitalizáciu v prvom roku od začatia dialýzy. Upravený pomer hazardov bol 1,3 (95 % interval spoľahlivosti 1,1 až 1,6). Pri peritoneálnej dialýze bola najčastejšou príčinou prijatia peritonitída (23 % hospitalizácií), pri hemodialýze komplikácie cievneho prístupu (33 %). [3]</p>
<p>Predstavme si pacienta, ktorý po peritonitíde prejde na hemodialýzu a pri ďalšom pobyte v nemocnici potrebuje ošetriť cievny prístup. Ak sa pýtame na ďalší priebeh po pôvodnej voľbe peritoneálnej dialýzy, patrí doň aj druhý pobyt. Ak chceme vedieť, s akými komplikáciami sa stretáva tím počas hemodialyzačnej liečby, druhý pobyt priradíme k hemodialýze. Obe otázky majú klinický význam. Výsledok závisí aj od toho, ktorú z nich si položíme. [3, 4]</p>
<p>Nevieme, do akej miery prispel k rozdielnym výsledkom spôsob priradenia príhod. V Peru sa vyžadovali tri mesiace na tej istej metóde. V holandskej štúdii mohli mať pacienti za sebou aj transplantáciu obličky a autori mali údaje o zmenách metódy i o úmrtiach počas sledovania. Na určenie podielu jednotlivých príčin rozdielu by bolo treba v oboch súboroch zopakovať porovnanie podľa rovnakých pravidiel. [1, 3]</p>
<h2>Pacienti, pre ktorých prichádzajú do úvahy obe metódy</h2>
<p>K rozhodovaniu v predialyzačnej ambulancii má blízko postup Roberta Quinna a spolupracovníkov. V štyroch kanadských programoch prospektívne sledovali 314 dospelých, u ktorých bola možná ambulantná liečba ktoroukoľvek z oboch metód. V hlavnej analýze sa črtala vyššia frekvencia hospitalizácií pri hemodialýze, rozdiel však nebol štatisticky významný. Významný bol pri zohľadnení zmien metódy v čase aj pri obmedzení súboru na plánovaný ambulantný začiatok po najmenej štyroch mesiacoch predialyzačnej starostlivosti. [4]</p>
<p>Priamo s komplikáciami dialýzy alebo s chorobou obličiek súviselo iba 23 % pobytov. Pri úvahe, ktorým hospitalizáciám sa dá predísť zmenou dialyzačnej metódy, treba preto vedieť aj to, aké miesto medzi príčinami prijatia majú kardiovaskulárne choroby, infekcie a plánované operácie. Všetky tri patrili v tejto kohorte medzi časté dôvody prijatia. [4]</p>
<p>Ani pri obmedzení otázky na infekcie nemusí celkový výsledok vystihnúť riziko konkrétnej komplikácie. V retrospektívnej štúdii v Toronte prichádzali obe metódy do úvahy u 168 z 264 pacientov. Peritoneálnou dialýzou začalo ambulantnú liečbu 71 a hemodialýzou 97 pacientov. Upravený pomer incidencií hospitalizácií pre infekciu bol 1,14 (95 % interval spoľahlivosti 0,58 až 2,23). Pri hospitalizáciách pre peritonitídu bol pomer incidencií 3,20 (95 % interval spoľahlivosti 1,16 až 9,09). Široké intervaly svedčia o malej presnosti oboch odhadov. [6]</p>
<h2>Pomoc pri domácej liečbe mení klinickú otázku</h2>
<p>Ak pacient nedokáže vykonávať peritoneálnu dialýzu sám, v ambulancii potrebujeme vedieť, či mu môže pravidelne pomáhať blízky človek alebo pracovník domácej starostlivosti. V kanadskom Ontáriu porovnali 203 pacientov, ktorým takúto pomoc poskytovali, s 872 pacientmi liečenými hemodialýzou v stredisku. Pacientov rozdelili podľa prvej ambulantnej metódy. Rozdiely vo vstupných charakteristikách skupín sa pokúsili vyrovnať vážením podľa prevrátenej hodnoty pravdepodobnosti, že pacient dostane danú liečbu. Výskumníci sledovali, koľko dní ročne pacienti strávili v nemocnici. [5]</p>
<p>Pri asistovanej peritoneálnej dialýze to bolo 11,1 dňa a pri hemodialýze v stredisku 12,9 dňa (p = 0,19). Keď započítali iba pobyty súvisiace s dialýzou, poradie sa obrátilo. Pri asistovanej peritoneálnej dialýze pripadalo na rok 2,4 dňa a pri hemodialýze 1,6 dňa (p = 0,04). Časť rozdielu vysvetľovali pobyty pre peritonitídu. Pre krehkého pacienta, ktorý má doma zabezpečenú pomoc, je toto porovnanie výstižnejšie ako jednoduché rozdelenie podľa metódy bez údaja o sebestačnosti. [1, 5]</p>
<p>Aj pri hemodialýze záleží na tom, kde sa vykonáva. V kanadskej registrovej štúdii pacientov, ktorí začali domácu liečbu do 90 dní od začatia náhrady funkcie obličiek, porovnali 875 pacientov na domácej hemodialýze so 14 643 pacientmi na peritoneálnej dialýze. Pri domácej hemodialýze bol pomer incidencií hospitalizácií 0,78 (95 % interval spoľahlivosti 0,71 až 0,85) a pri počte dní v nemocnici 0,68 (95 % interval spoľahlivosti 0,59 až 0,78). Tu bola referenčnou metódou peritoneálna dialýza. Preniesť tieto odhady na hemodialýzu v stredisku by znamenalo zameniť porovnávané skupiny. [7]</p>
<h2>Čo vieme o začiatku bez prípravy</h2>
<p>V singapurskej retrospektívnej kohorte začalo dialyzačnú liečbu neplánovane 72,3 % z 502 pacientov. Medián trvania hospitalizácie pri neplánovanom začatí bol 17 dní, pri plánovanom štyri dni. Po zohľadnení ďalších premenných pretrvával vzťah medzi neplánovaným začiatkom a prijatiami zo všetkých príčin počas šiestich mesiacov. Pri samostatnom hodnotení prijatí pre ochorenie obličiek sa takýto vzťah po úprave nepotvrdil. Kratší pobyt pri peritoneálnej dialýze sa týkal úvodnej hospitalizácie. [8]</p>
<p>O užšej otázke máme aj randomizované údaje. V otvorenej štúdii v troch thajských nemocniciach potrebovalo 207 dospelých začať dialýzu bezodkladne. Dlhodobo sa mali liečiť peritoneálnou dialýzou. Po náhodnom rozdelení začalo 104 pacientov priamo peritoneálnou dialýzou a 103 dočasnou hemodialýzou s následným prechodom na peritoneálnu dialýzu. Porovnávali sa teda dve cesty k tej istej dlhodobej liečbe. [10]</p>
<p>Do šiestich týždňov zaznamenali komplikáciu súvisiacu s výkonom, katétrom alebo samotnou dialýzou u 20 zo 104 pacientov oproti 38 zo 103 (19 % oproti 37 %). Z publikovaných počtov vychádza po zaokrúhlení absolútny rozdiel 18 percentuálnych bodov. Relatívne riziko bolo 0,52 (95 % interval spoľahlivosti 0,33 až 0,83). Na rozdiele sa podieľali predovšetkým komplikácie samotnej dialýzy. Z tohto zloženého ukazovateľa nemožno odvodiť, ako často budú počas roka hospitalizovaní pacienti, ktorí zostanú na dlhodobej hemodialýze. Takáto porovnávacia skupina v štúdii nebola. [10]</p>
<h2>Čo možno povedať pacientovi pred voľbou metódy</h2>
<p>Systematický prehľad, ktorý pre Cochrane pripravila Isabelle Ethier so spolupracovníkmi, zahŕňal 84 štúdií, z nich iba dve randomizované. Autori hodnotili osobitne počet osôb, ktoré hospitalizovali aspoň raz, a celkový počet hospitalizácií. Tieto súhrnné výsledky nemožno priamo porovnať s ročným rizikom v peruánskej kohorte. V štyroch štúdiách s 3 282 účastníkmi bolo pri peritoneálnej dialýze oproti hemodialýze súhrnné relatívne riziko aspoň jednej hospitalizácie 0,90 (95 % interval spoľahlivosti 0,62 až 1,30). Pri hodnotení všetkých hospitalizácií v štyroch štúdiách so 42 582 účastníkmi dosiahol súhrnný odhad 1,02 (95 % interval spoľahlivosti 0,81 až 1,29). [2]</p>
<p>Medzi štúdiami boli veľké rozdiely. Miera heterogenity vyjadrená štatistikou I² dosiahla pri prvom porovnaní 97 % a pri druhom 91 %. Autori hodnotili istotu dôkazov pri oboch výsledkoch ako veľmi nízku. Ani odhad blízky jednej preto neoprávňuje ubezpečiť pacienta, že pri oboch metódach strávi v nemocnici rovnako veľa času. Počet dní je navyše samostatný ukazovateľ. [2, 5]</p>
<p>Pri rozhovore v slovenskej predialyzačnej ambulancii by som najprv vymedzil, medzi ktorými možnosťami sa pacient skutočne rozhoduje. Patrí sem aj to, kto mu doma pomôže, či sa dá začiatok liečby pripraviť a ktoré komplikácie už viedli k pobytu v nemocnici. Takýto postup zodpovedá dôrazu na individuálne ciele a preferencie pacienta v záveroch konferencie iniciatívy Kidney Disease: Improving Global Outcomes (KDIGO). Konferenčná správa neposkytuje číselný odhad, o koľko sa konkrétnemu pacientovi zmení riziko prijatia. [5, 8, 9]</p>
<p>Ak pacientovi záleží predovšetkým na čase strávenom doma, v prehľade vlastného strediska by som popri podiele hospitalizovaných uviedol aj súčet dní v nemocnici na pacientorok vrátane času sledovania ľudí bez prijatia. Osobitne by som zaznamenal hospitalizáciu, počas ktorej sa dialýza začala, dátum zmeny metódy, transplantácie a úmrtia. Pri opakovaných pobytoch by som sa vrátil k jednotlivým príčinám prijatia. Je to návrh na hodnotenie vlastnej starostlivosti vychádzajúci z rozdielov medzi publikovanými štúdiami. [1, 3, 5, 8]</p>
<p>Peruánska práca opisuje skúsenosť jedného pracoviska s pacientmi, ktorí už absolvovali prvé mesiace liečby tou istou metódou. Pre človeka, ktorý sa ešte len rozhoduje, má väčšiu cenu vedieť, ako sa darí porovnateľne sebestačným pacientom s podobnou možnosťou domácej pomoci v stredisku, kde sa bude liečiť. Ak také údaje nemáme, rozdiel 22,5 percentuálneho bodu mu ako očakávaný prínos peritoneálnej dialýzy sľúbiť nemôžeme. [1, 2, 4, 5]</p>
<h2>Literatúra</h2>
<p><small><em>[1] Luis Arellan Bravo, Marshory Gabriella Nacion Garcia, Joshi Acosta Barriga. Dialysis modality and occurrence of at least one hospitalization within 12 months: a retrospective cohort study in a Peruvian hospital. Medwave. 2026, 26(11), e3241. <a href="https://doi.org/10.5867/medwave.2026.11.3241" target="_blank" rel="noopener noreferrer">DOI 10.5867/medwave.2026.11.3241</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43222568/" target="_blank" rel="noopener noreferrer">PubMed 43222568</a> · <a href="https://www.medwave.cl/investigacion/estudios/3241.html?_view=en" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>[2] Isabelle Ethier, Ashik Hayat, Juan Pei, Carmel M Hawley, Ross S Francis, Germaine Wong, Jonathan C Craig, Andrea K Viecelli, Htay Htay, Samantha Ng, Saskia Leibowitz, David W Johnson, Yeoungjee Cho. Peritoneal dialysis versus haemodialysis for people commencing dialysis. Cochrane Database of Systematic Reviews. 2024, č. 6, CD013800. <a href="https://doi.org/10.1002/14651858.cd013800.pub2" target="_blank" rel="noopener noreferrer">DOI 10.1002/14651858.cd013800.pub2</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38899545/" target="_blank" rel="noopener noreferrer">PubMed 38899545</a> · <a href="https://www.cochrane.org/evidence/CD013800_peritoneal-dialysis-versus-haemodialysis-people-starting-long-term-dialysis" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11187793/" target="_blank" rel="noopener noreferrer">Plný text</a><br>Autori ďakujú skupine Cochrane Kidney and Transplant za podporu a odborné rady. David W. Johnson a Yeoungjee Cho získali podporu austrálskej National Health and Medical Research Council. Podporu pre Andreu K. Viecelli poskytli Royal Australasian College of Physicians (Jacquot Research Establishment Award) a Princess Alexandra Research Foundation. Isabelle Ethier získala podporu od Centre Hospitalier de l’Université de Montréal, Fondation du CHUM a Fonds de recherche du Québec Santé.</em></small></p>
<p><small><em>[3] Anita van Eck van der Sluijs, Anna A. Bonenkamp, Vera A. van Wallene, Tiny Hoekstra, Birgit I. Lissenberg-Witte, Friedo W. Dekker, Frans J. van Ittersum, Marianne C. Verhaar, Brigit C. van Jaarsveld, Alferso C. Abrahams, the DOMESTICO study group. Differences in hospitalisation between peritoneal dialysis and haemodialysis patients. European Journal of Clinical Investigation. 2022, 52(6), e13758. <a href="https://doi.org/10.1111/eci.13758" target="_blank" rel="noopener noreferrer">DOI 10.1111/eci.13758</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35129213/" target="_blank" rel="noopener noreferrer">PubMed 35129213</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/eci.13758" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>[4] Robert R. Quinn, Pietro Ravani, Xin Zhang, Amit X. Garg, Peter G. Blake, Peter C. Austin, James M. Zacharias, John F. Johnson, Sanjay Pandeya, Mauro Verrelli, Matthew J. Oliver. Impact of modality choice on rates of hospitalization in patients eligible for both peritoneal dialysis and hemodialysis. Peritoneal Dialysis International. 2014, 34(1), 41 až 48. <a href="https://doi.org/10.3747/pdi.2012.00257" target="_blank" rel="noopener noreferrer">DOI 10.3747/pdi.2012.00257</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/24525596/" target="_blank" rel="noopener noreferrer">PubMed 24525596</a> · <a href="https://journals.sagepub.com/doi/10.3747/pdi.2012.00257" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>[5] Matthew J. Oliver, Ahmed A. Al-Jaishi, Stephanie N. Dixon, Jeffrey Perl, Arsh K. Jain, Susan D. Lavoie, Danielle M. Nash, J. Michael Paterson, Charmaine E. Lok, Robert R. Quinn. Hospitalization Rates for Patients on Assisted Peritoneal Dialysis Compared with In-Center Hemodialysis. Clinical Journal of the American Society of Nephrology. 2016, 11(9), 1606 až 1614. <a href="https://doi.org/10.2215/cjn.10130915" target="_blank" rel="noopener noreferrer">DOI 10.2215/cjn.10130915</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/27464838/" target="_blank" rel="noopener noreferrer">PubMed 27464838</a> · <a href="https://www.ovid.com/01277230-201609000-00014" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>[6] Victoria R. Williams, Robert Quinn, Sandra Callery, Alex Kiss, Matthew J. Oliver. The impact of treatment modality on infection-related hospitalization rates in peritoneal dialysis and hemodialysis patients. Peritoneal Dialysis International. 2011, 31(4), 440 až 449. <a href="https://doi.org/10.3747/pdi.2009.00224" target="_blank" rel="noopener noreferrer">DOI 10.3747/pdi.2009.00224</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/20671104/" target="_blank" rel="noopener noreferrer">PubMed 20671104</a> · <a href="https://journals.sagepub.com/doi/10.3747/pdi.2009.00224" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>[7] George Worthen, Meghan Day, Leah Cahill, Louis-Charles Desbiens, Annie-Claire Nadeau-Fredette, Cindy Feng, Rachel Warren, Emilie Trinh, Jeffrey Perl, Christopher Chan, David Clark, Karthik Tennankore. A Comparison of Hospitalization Outcomes Between Peritoneal Dialysis and Home Hemodialysis Patients by Sex and Race. Kidney International Reports. 2025, 10(5), 1548 až 1558. <a href="https://doi.org/10.1016/j.ekir.2025.02.012" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2025.02.012</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40485714/" target="_blank" rel="noopener noreferrer">PubMed 40485714</a> · <a href="https://www.kireports.org/article/S2468-0249(25)00101-9/fulltext" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>[8] Selene T. Y. Teoh, Sri F. B. B. Saifful, Janice T. Z. Ho, S. M. Lau, Mary Z. T. Lim, E. K. Lim, Claude J. Renaud, Grace F. L. Tan, B. Liu, John. H. Y. Hsu, Y. K. Teh, S.-Y. Wong, Allen Y. L. Liu. Hospitalization outcomes following planned versus unplanned dialysis initiation: a comparative study of hemodialysis and peritoneal dialysis modalities. Renal Failure. 2026, 48(1), 2749932. <a href="https://doi.org/10.1080/0886022x.2026.2749932" target="_blank" rel="noopener noreferrer">DOI 10.1080/0886022x.2026.2749932</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42989738/" target="_blank" rel="noopener noreferrer">PubMed 42989738</a> · <a href="https://www.tandfonline.com/doi/full/10.1080/0886022X.2026.2749932" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>[9] Christopher T. Chan, Peter J. Blankestijn, Laura M. Dember, Maurizio Gallieni, David C.H. Harris, Charmaine E. Lok, Rajnish Mehrotra, Paul E. Stevens, Angela Yee-Moon Wang, Michael Cheung, David C. Wheeler, Wolfgang C. Winkelmayer, Carol A. Pollock, for Conference Participants. Dialysis initiation, modality choice, access, and prescription: conclusions from a Kidney Disease: Improving Global Outcomes (KDIGO) Controversies Conference. Kidney International. 2019, 96(1), 37 až 47. <a href="https://doi.org/10.1016/j.kint.2019.01.017" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2019.01.017</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30987837/" target="_blank" rel="noopener noreferrer">PubMed 30987837</a> · <a href="https://kdigo.org/wp-content/uploads/2017/02/KDIGO-Dialysis-Initiation-conf-report-FINAL.pdf" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>[10] Watanyu Parapiboon, Juthamash Sangsuk, Tanawin Nopsopon, Wannapat Pitsawong, Sajja Tatiyanupanwong, Talerngsak Kanjanabuch, David W. Johnson. Randomized Study of Urgent-Start Peritoneal Dialysis Versus Urgent-Start Temporary Hemodialysis in Patients Transitioning to Kidney Failure. Kidney International Reports. 2022, 7(8), 1866 až 1877. <a href="https://doi.org/10.1016/j.ekir.2022.05.032" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2022.05.032</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35967116/" target="_blank" rel="noopener noreferrer">PubMed 35967116</a> · <a href="https://www.kireports.org/article/S2468-0249(22)01434-6/fulltext" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>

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
    'log_prefix' => 'add_peritonealna-dialyza-hemodialyza-riziko-hospitalizacie_article',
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
