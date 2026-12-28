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
    'title'        => 'Tréning všímavosti počas hemodialýzy a kvalita života',
    'slug'         => 'meditacia-vsimavosti-pocas-hemodialyzy-kvalita-zivota',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Po piatich týždňoch tréningu všímavosti počas hemodialýzy bolo priemerné skóre fyzickej zložky kvality života o 7,35 bodu vyššie ako v skupine na čakacej listine. Trvanie rozdielu zostáva nejasné.',
    'content'      => <<<'HTML'
<p>Po piatich týždňoch vedeného tréningu všímavosti počas hemodialýzy hodnotili pacienti svoju kvalitu života vo viacerých oblastiach priaznivejšie ako pacienti, ktorí na program čakali. V súhrnnom skóre fyzickej zložky kvality života bol rozdiel medzi skupinami 7,35 bodu v prospech tréningu. Porovnanie s čakacou listinou však neumožňuje oddeliť účinok samotných cvičení od vplyvu pozornosti, ktorú účastníkom venoval personál. [1]</p>
<p>Ak pacient prejaví záujem o vedené cvičenia počas hemodialýzy, možno s ním túto možnosť prebrať. Nevieme však, či by mu cvičenia prospeli viac ako rovnako dlhý rozhovor spojený so zdravotnou výchovou, či by sa im chcel venovať aj po skončení programu a čo by si zo skúsenosti na dialýze preniesol domov. Každá z týchto otázok si vyžaduje iné porovnanie. [1, 5, 6, 7]</p>
<figure>
<img src="img/meditacia-vsimavosti-pocas-hemodialyzy-kvalita-zivota.png" alt="Dve kvapky nad sústrednými vlnami na tmavej hladine symbolizujú sústredenie pri tréningu všímavosti počas hemodialýzy." width="1600" height="1000">
<figcaption>
Ilustračná scéna. Na tmavej hladine sa pod dvoma kvapkami šíria sústredné vlny.
</figcaption>
</figure>
<h2>Čo sa dá počas dialýzy ovplyvniť</h2>
<p>Záťaž, ktorú pacient pripisuje chorobe obličiek, sa môže zmeniť aj vtedy, keď sa nezmení jeho dialyzačný režim. Čas strávený liečbou a miera, v akej liečba zasahuje do života konkrétneho človeka, sú dve odlišné veličiny. Už pri rozhovore o tom, čo pacientovi najviac prekáža, má preto zmysel odlíšiť samotnú ťažkosť od jej dôsledkov. Východiskom je to, čomu pacient pripisuje význam a čo by chcel opäť zvládať. Takto možno v praxi uplatniť aj závery konferencie iniciatívy Kidney Disease: Improving Global Outcomes (KDIGO) o príznakoch sprevádzajúcich udržiavaciu dialýzu. [2, 10]</p>
<p>Pri tréningu všímavosti sa človek učí sústrediť pozornosť na to, čo práve prežíva, a všímať si vlastné vnemy a myšlienky bez toho, aby ich hneď hodnotil. Konkrétnu predstavu o priebehu dáva staršia štúdia z Kuvajtu. Účastníci si najprv všímali priebeh nádychu a výdychu, potom obracali pozornosť na jednotlivé časti tela. Tento opis patrí ku kuvajtskému programu. Podrobný obsah všetkých cvičení v novšej práci sa z jej abstraktu nedá rekonštruovať. [1, 2]</p>
<p>Jedným z možných vysvetlení priaznivého výsledku je zmena v tom, ako pacient posudzuje situáciu, v ktorej sa nachádza. V psychológii sa používa pojem kognitívne prehodnotenie. Človek prisúdi tej istej udalosti iný význam a tým sa môže zmeniť aj jeho emocionálna reakcia. Odlišným postupom je potlačenie vonkajšieho prejavu už vzniknutej emócie. Dotazník regulácie emócií, ktorý použili výskumníci, tieto dve stratégie rozlišuje. [1, 2]</p>
<p>Z klinického hľadiska nás zaujíma, či sa zmena prežívania prejaví aj v bežnom živote pacienta. Ak sa na konci programu súčasne zlepšia skóre kognitívneho prehodnotenia a kvality života, ešte nepoznáme poradie týchto zmien. Nevieme ani to, či sa obe zlepšili u tých istých ľudí. Na posúdenie tejto hypotézy by sme potrebovali vedieť, či skoršia zmena stratégie u jednotlivca predpovedala jeho neskoršie hodnotenie kvality života. Publikované skupinové priemery túto otázku neriešia. [1]</p>
<h2>Prečo záleží na tom, ako pacientov rozdelili</h2>
<p>Hossam Alhawatmeh a spolupracovníci zaradili do analýzy 104 dospelých liečených udržiavacou hemodialýzou. V každom ramene vyhodnotili 52 pacientov. Pacientov rozdelili podľa dňa a dialyzačnej zmeny do šiestich skupín. Do ramien štúdie náhodne prideľovali celé skupiny. Jedna časť pacientov absolvovala počas dialýzy polhodinový vedený tréning trikrát týždenne počas piatich týždňov. Druhá časť zostala na čakacej listine. [1]</p>
<p>Rozdelenie podľa dialyzačných zmien má praktickú výhodu. Pacienti, ktorí sa pravidelne stretávajú v tom istom čase, dostanú rovnakú ponuku. Keby sa v jednej miestnosti súčasne uskutočňoval vedený program a časť prítomných by patrila do kontrolnej skupiny, mohli by sa aj títo pacienti oboznámiť s obsahom cvičení. Z dostupného opisu nevieme, do akej miery sa účastníci jednotlivých zmien stretávali mimo dialýzy. [1]</p>
<p>Jednotkou randomizácie bola teda skupina pacientov. Pacienti jednej zmeny môžu mať okrem času výkonu spoločné aj ďalšie okolnosti, napríklad personál, ktorý sa o nich stará. Ak sa ich odpovede navzájom podobajú viac ako odpovede pacientov z rozličných zmien, každé ďalšie pozorovanie v tej istej zmene prispieva k presnosti odhadu menej, ako keby boli pozorovania nezávislé. Ani rovnaký počet vyhodnotených pacientov v oboch ramenách preto nezaručuje porovnateľnosť zmien. [1]</p>
<p>Autori použili lineárne zmiešané modely. Pri takomto usporiadaní treba odlíšiť dve príčiny podobnosti údajov. Ten istý pacient vypĺňal dotazníky opakovane a viacerí pacienti patrili do spoločnej zmeny. Samotný názov štatistickej metódy neprezrádza, ako autori modelovali obe úrovne závislosti a či pri odhade neistoty zohľadnili malý počet skupín. Z abstraktu nemožno usúdiť, že niektorú z nich zanedbali. Nedá sa z neho ani overiť, do akej miery by výsledok ovplyvnila jedna zmena s mimoriadne priaznivým priebehom. [1]</p>
<h2>Čo znamenajú rozdiely v bodoch</h2>
<p>Výskumníci pred programom a po jeho skončení hodnotili všímavosť v bežnom živote, reguláciu emócií a kvalitu života súvisiacu s chorobou obličiek. Po skončení programu dosiahli pacienti v skupine s tréningom v piatich oblastiach vyššie priemerné skóre ako pacienti na čakacej listine. Autori v abstrakte uvádzajú tieto rozdiely medzi skupinami. [1]</p>
<ul>
<li>Všímavosť v bežnom živote o 0,64 bodu (p = 0,004)</li>
<li>Kognitívne prehodnotenie o 0,53 bodu (p &lt; 0,001)</li>
<li>Súhrnné skóre fyzickej zložky kvality života o 7,35 bodu (p &lt; 0,001)</li>
<li>Dôsledky choroby obličiek pre každodenný život o 25,82 bodu (p = 0,001)</li>
<li>Záťaž spojená s chorobou obličiek o 21,66 bodu (p = 0,001)</li>
</ul>
<p>Rozdiel 7,35 bodu vo fyzickej zložke vyjadruje, ako sa po piatich týždňoch líšili priemerné skóre oboch skupín. Nemožno ho čítať ako zlepšenie o 7,35 bodu oproti vlastnému východiskovému stavu každého účastníka tréningu. Rovnaký rozdiel medzi ramenami by mohol vzniknúť pri zlepšení intervenčnej skupiny, pri zhoršení kontrolnej skupiny alebo pri kombinácii oboch dejov. Na ich rozlíšenie sú potrebné hodnoty v oboch ramenách v oboch časových bodoch. [1]</p>
<p>Podobne treba čítať aj údaj o dôsledkoch choroby. Rozdiel 25,82 bodu nevyjadruje percentuálne zníženie záťaže. Navyše každá škála zachytáva inú skúsenosť. Z číselnej veľkosti rozdielov nemožno zostaviť poradie toho, čo sa pacientom zlepšilo najviac. Ani priaznivejšie hodnotenie fyzickej zložky kvality života samo osebe nedokladá zmenu objektívne meranej fyzickej výkonnosti. Pacientovo hodnotenie má vlastný klinický význam aj bez takéhoto prepočtu. [1, 2, 10]</p>
<p>Pri rozhodovaní o ponuke programu by pomohol údaj o podiele pacientov, ktorí sami vnímali zmenu ako dostatočne veľkú na to, aby v cvičeniach chceli pokračovať. Priemer môže vyzerať rovnako pri miernom zlepšení väčšiny účastníkov aj pri výraznom prínose pre malú časť z nich. Z publikovaných priemerov sa podiel pacientov s klinicky významnou odpoveďou ani relatívna pravdepodobnosť takejto odpovede nedajú vypočítať. [1]</p>
<p>V dostupnom abstrakte chýbajú intervaly spoľahlivosti rozdielov. Nie je z neho zrejmé, ktorý z viacerých ukazovateľov autori vopred určili ako rozhodujúci a ako zohľadnili počet porovnaní. Potláčanie prejavov emócií sa uvádza v cieli práce, no medzi zverejnenými číselnými výsledkami jeho odhad chýba. Mlčanie o výsledku nemožno pokladať za dôkaz, že sa nezmenil. Tieto obmedzenia sa týkajú dostupného opisu práce. [1]</p>
<h2>Čo ukázalo porovnanie s pokojným odpočinkom</h2>
<p>V staršej štúdii Hossama Alhawatmeha a spolupracovníkov v Kuvajte výskumníci náhodne rozdelili 74 pacientov jedného dialyzačného strediska do dvoch skupín. V každej skupine bolo 37 pacientov. V oboch skupinách trvali jednotlivé stretnutia pol hodiny a konali sa trikrát týždenne počas piatich týždňov. Kontrolná skupina mala počas hemodialýzy pokojne sedieť so zavretými očami. Takéto porovnanie pomáha posúdiť, či sa k účinku času vyhradeného na pokojný odpočinok môže pridať aj účinok vedeného cvičenia. [2]</p>
<p>V priebehu sledovania sa hodnotenie kvality života v skupine s tréningom zlepšovalo a v kontrolnej skupine zhoršovalo. Už pred prvým cvičením však mali pacienti v skupine s tréningom nižšie skóre kvality života aj všímavosti. Pri interpretácii treba preto poznať celý priebeh meraní. Pacienti s menej priaznivými východiskovými hodnotami mohli mať väčší priestor na zlepšenie a časť rozdielu mohol ovplyvniť návrat krajných hodnôt smerom k priemeru. Jeho podiel sa z porovnania skupín nedá určiť. [2]</p>
<p>Nezávislá turecká štúdia skúmala príbuzný program, ktorý spájal všímavosť s rozvíjaním súcitu. Zúčastnilo sa na ňom 34 pacientov, ďalších 33 dostávalo bežnú dialyzačnú starostlivosť. Polhodinové stretnutia sa konali dvakrát týždenne počas ôsmich týždňov. Po skončení programu hodnotili účastníci priaznivejšie kvalitu života a uvádzali menší stres. V presvedčení o vlastnej schopnosti zvládať úlohy sa skupiny štatisticky významne nelíšili. Pri hodnotení programu preto záleží aj na tom, ktorú oblasť chce pacient ovplyvniť. [3]</p>
<p>Systematický prehľad, ktorý vychádzal z vyhľadávania v piatich databázach do júla 2020, zahrnul šesť randomizovaných štúdií z rokov 2014 až 2019. Jednotlivé práce sa venovali okrem kvality života aj spánku, úzkosti a depresívnym príznakom. Prehľad zachytáva začiatky výskumu u pacientov na hemodialýze. Novšie práce s odlišnými kontrolnými skupinami treba hodnotiť samostatne. Pre konkrétny päťtýždňový režim z neho nemožno prevziať spoločný odhad účinku. [4]</p>
<h2>Keď dostanú porovnateľnú pozornosť obe skupiny</h2>
<p>Pre stredisko, ktoré už pacientom počas dialýzy ponúka štruktúrovanú zdravotnú výchovu, má osobitnú hodnotu priame porovnanie dvoch programov. V kanadskej štúdii zaradili výskumníci 55 pacientov s depresívnymi alebo úzkostnými príznakmi. Počas ôsmich týždňov porovnávali krátky tréning všímavosti s programom na podporu zdravia. Obom skupinám venovali rovnaký čas. Účastníci používali slúchadlá, mali priestor na otázky a dostávali úlohy aj na doma. Takýto postup do istej miery vyrovnáva vplyv pravidelného kontaktu s človekom, ktorý program vedie. [7, 8]</p>
<p>Hlavným sledovaným ukazovateľom bola zmena závažnosti depresívnych príznakov. Pri hodnotení tohto ukazovateľa sa výskumníci sústredili na účastníkov, ktorí pri vstupe dosiahli v deväťpoložkovom dotazníku zdravotného stavu pacienta (<em>Patient Health Questionnaire-9</em>) aspoň 10 bodov. U deviatich pacientov v skupine s tréningom všímavosti kleslo skóre v priemere o 7,0 bodu a u desiatich v kontrolnej skupine o 6,1 bodu. Pre rozdiel zmien siahal 95 % interval spoľahlivosti od mínus 4,7 do 2,9 bodu (p = 0,62). [7]</p>
<p>V oboch skupinách teda pacienti po ôsmich týždňoch uvádzali menej príznakov. Interval spoľahlivosti pripúšťa výhodu každého z programov a zahŕňa aj nulový rozdiel. Z takejto štúdie by bolo predčasné vyvodiť rovnocennosť oboch postupov. Bez tretej skupiny s bežnou starostlivosťou sa navyše nedá určiť, aká časť zmeny by nastala aj bez účasti na niektorom z programov. [7, 9]</p>
<p>Pri úzkosti autori opísali priaznivejší výsledok tréningu všímavosti vo vybranej podskupine s vyšším vstupným skóre. V tabuľke sa však celkový počet účastníkov tejto podskupiny nezhoduje so súčtom počtov v oboch ramenách. Presnú veľkosť účinku v tejto podskupine preto nemožno spoľahlivo interpretovať. V širšej analýze všetkých 47 účastníkov, ktorí dokončili osemtýždňové hodnotenie, sa medzi ramenami nepreukázal štatisticky významný rozdiel v zmene úzkostných ani depresívnych príznakov. [7]</p>
<p>Zaujímavé je aj to, čo sa stalo pri hodnotení spánku. So vstupným vyšetrením spánku súhlasilo iba 22 účastníkov a traja z nich sledovanie nedokončili. Pacienti, ktorí vyšetrenie spánku odmietli, udávali únavu. Ak sú práve najunavenejší pacienti menej ochotní absolvovať dodatočné merania, výsledok sa ťažko prenáša na všetkých, ktorým porucha spánku komplikuje život. [8]</p>
<p>V spoločnej analýze oboch skupín sa skóre nespavosti zlepšilo. Rozdiel medzi programami sa nepreukázal a ukazovateľ kontinuity spánku odvodený z aktigrafického záznamu pohybovej aktivity sa nezlepšil. Pre človeka s nespavosťou môže byť podstatné už to, že svoj spánok hodnotí priaznivejšie. Pri vysvetľovaní výsledku však treba zachovať rozdiel medzi jeho skúsenosťou a tým, čo zachytil prístroj. [8]</p>
<p>Po šiestich mesiacoch výskumníci vyhodnotili 40 účastníkov, 19 zo skupiny s tréningom všímavosti a 21 z kontrolného programu. Vývoj úzkostných príznakov sa medzi skupinami líšil v prospech všímavosti. Pri depresívnych príznakoch sa takýto rozdiel nepreukázal. Štúdia nepreukázala ani rozdiel vo frekvencii hospitalizácií. Počet sledovaných pacientov bol malý a po šiestich mesiacoch už chýbali údaje časti pôvodného súboru. [9]</p>
<p>Všetky tri publikácie opisujú tú istú randomizovanú štúdiu. Rozširujú pohľad na priebeh príznakov, no neposkytujú tri nezávislé potvrdenia účinku. Predovšetkým z nich nevieme, či by rozdiel vo fyzickej zložke kvality života z päťtýždňovej štúdie pretrval aj po pol roku. Kanadskí výskumníci vyberali pacientov podľa psychických príznakov, použili iný program aj komparátor a pri dlhšom sledovaní sa pýtali na iné výsledky. [1, 7, 8, 9]</p>
<h2>Kto môže mať s cvičením ťažkosti</h2>
<p>V staršej pilotnej štúdii pridelili výskumníci 21 pacientov na individuálne vedenú meditáciu a 20 do skupiny s bežnou starostlivosťou. Jedno cvičenie trvalo iba 10 až 15 minút a opakovalo sa trikrát týždenne počas ôsmich týždňov. Štúdiu dokončilo 71 % pacientov z intervenčnej skupiny. Rozdiel v zmene depresívnych ani úzkostných príznakov sa medzi skupinami nepreukázal. Pre organizáciu práce na dialýze je cenný najmä opis prekážok, s ktorými sa výskumníci stretli. [5]</p>
<p>Aj krátke cvičenie prerušovali zvukové signály prístrojov a potrebné úkony personálu. Niekedy chýbal priestor, inokedy sa zmenil rozpis dialýz. U toho istého pacienta sa od jedného výkonu k druhému menil zdravotný stav aj miera únavy. Ak pacient niektoré stretnutia vynechá, má zmysel zistiť, čo mu v účasti zabránilo. Z počtu absolvovaných cvičení sa nedá rozlíšiť, či pacient stratil záujem, necítil sa dobre alebo sa v daný deň cvičenie nedalo uskutočniť. [5]</p>
<p>Brazílsky program <em>Hemomindful</em> poskytuje presnejšiu predstavu aj o tolerancii. Zo 32 randomizovaných pacientov pridelili polovicu do programu s ôsmimi individuálnymi stretnutiami počas hemodialýzy. Stretnutia sa konali raz týždenne a trvali najviac hodinu. Aspoň štyri stretnutia absolvovalo 15 zo 16 účastníkov, celý protokol dokončilo 12. Podľa toho, ktorú hranicu účasti zvolíme, dostaneme dosť odlišnú odpoveď na otázku, koľko pacientov dokázalo v programe pokračovať. [6]</p>
<p>Počas cvičenia traja účastníci uviedli, že bolesť vnímali intenzívnejšie. Stalo sa to pri vedomom pohybe alebo pri sústredení pozornosti na vlastnú bolesť. Traja udávali úzkosť. Keďže sa tieto skupiny mohli prekrývať, ich počty nemožno jednoducho sčítať. Nikto nehlásil závažnú ani neočakávanú nežiaducu udalosť. Pri takom malom počte účastníkov ostáva frekvencia zriedkavých komplikácií neznáma. [6]</p>
<p>Práve skúsenosť s bolesťou má význam pre spôsob, akým sa pacienta po cvičení pýtame na jeho priebeh. Otázka, či sa mu program páčil, nemusí zachytiť krátke zhoršenie ťažkostí. Užitočné môže byť opýtať sa osobitne, ako sa cítil pri sústredení na telo, či mu bolo niečo nepríjemné a či by chcel rovnaké cvičenie zopakovať. Pacient môže hodnotiť stretnutie ako celok priaznivo a pritom si želať niektorú jeho časť vynechať. [6]</p>
<h2>Rozhodnutie v dialyzačnom stredisku</h2>
<p>Účastníci konferencie KDIGO odporúčajú, aby sa nefrologický tím ujal hodnotenia príznakov a spolu s pacientom určil, ktorým ťažkostiam sa treba venovať prednostne. Pri voľbe ďalšieho postupu majú význam aj miestne možnosti a spolupráca s ďalšími odborníkmi. Z tohto konsenzu nevyplýva povinnosť zaviesť konkrétny meditačný program. Nasledujúci postup je klinickou interpretáciou dostupných prác pre dialyzačné stredisko, ktoré o takejto možnosti uvažuje. [5, 6, 10]</p>
<p>Na začiatku môžeme spolu s pacientom pomenovať jednu konkrétnu ťažkosť a dohodnúť sa, podľa čoho spoznáme zmenu. Ak mu prekáža napätie počas výkonu, zaujíma nás jeho priebeh priamo na dialýze. Ak chce po návrate domov zvládnuť určitú činnosť, treba sa pri ďalšom rozhovore vrátiť aj k tomu, ako sa mu darilo doma. Priaznivé hodnotenie polhodiny strávenej pri cvičení v druhom prípade poskytuje len časť odpovede. [1, 6, 10]</p>
<p>Po dohode o cieli možno pacientovi ponúknuť, aby si vedené cvičenie vyskúšal s možnosťou kedykoľvek ho prerušiť. Ak sa počas neho objaví bolesť alebo úzkosť, pred ďalším pokusom treba objasniť okolnosti vzniku ťažkostí a posúdiť zdravotný stav. Novú ťažkosť počas dialýzy nemožno automaticky pripísať meditácii. Rovnako nemožno predpokladať, že pokračovanie v cvičení ju odstráni. Hodnotenie príčiny a príslušná liečba majú prednosť. [5, 6, 10]</p>
<p>Pri spoločnom hodnotení po dohodnutom období možno rozlíšiť tri údaje. Sledujeme, koľko stretnutí sa podarilo uskutočniť, ako ich pacient znášal a či sa zmiernili ťažkosti, pre ktoré sa rozhodol program vyskúšať. Ani pravidelná účasť a dobrá znášanlivosť ešte nehovoria, či sa pacientovi uľavilo. Naopak, aj pacient, ktorý nezvládol celý plánovaný rozsah, môže vedieť presne pomenovať, ktorá časť mu pomohla. [5, 6, 10]</p>
<p>Pri krehkom pacientovi s výraznou únavou môže byť záťažou aj samotné opakované vypĺňanie dotazníkov. Skúsenosť z hodnotenia spánku upozorňuje, že potom môžu v súbore chýbať práve odpovede ľudí, ktorým je najťažšie. V abstrakte hlavnej práce sa pre krehkých pacientov neuvádza samostatný odhad účinku. Výsledky počas udržiavacej hemodialýzy nemožno bez ďalšieho preniesť ani na pacientov s pokročilou chronickou chorobou obličiek pred začatím dialýzy, na peritoneálnu dialýzu alebo na obdobie po transplantácii obličky. [1, 8]</p>
<p>Ďalší spôsob vedenia cvičení skúma pilotná štúdia <em>MINDFUL-HD</em>. Počas hemodialýzy využíva virtuálnu realitu s prírodnými motívmi a spája všímavosť so súcitom so sebou samým. Podľa registra sa výskumníci venujú predovšetkým tomu, ako sa darí získavať účastníkov a akú časť plánovaných stretnutí absolvujú. Aj priaznivý výsledok v týchto ukazovateľoch by ponechal otvorenú otázku, či virtuálna realita prináša pacientovi niečo navyše oproti jednoduchému zvukovému záznamu. [11]</p>
<p>Pre pacienta, ktorý si chce počas hemodialýzy vyskúšať vedený tréning všímavosti, je podstatná možnosť krátkodobého zlepšenia kvality života. Ak má stredisko rozhodnúť, či týmto postupom nahradí už zavedený program, potrebuje presvedčivejší dôkaz o jeho výhode pri porovnateľnom čase a pozornosti personálu. Dovtedy je rozumné ponechať výber na dohode s pacientom a o pokračovaní rozhodovať podľa toho, čo sa preňho v každodennom živote skutočne zmenilo. [1, 3, 7, 10]</p>
<h2>Literatúra</h2>
<ol>
<li><small><em>Hossam Alhawatmeh, Anas Shorfat, Issa Hweidi, Nezam Nusair, Sawsan Abuhammad, Ibrahim Alasqah. Effects of a Mindfulness-Based Intervention During Hemodialysis on Trait Mindfulness, Cognitive Reappraisal, Expressive Suppression, and Quality of Life: A Cluster Randomized Controlled Trial. Journal of Holistic Nursing. Online 7. 8. 2026, článok 08980101261475125. Štúdiu podporil Deanship of Research, Jordan University of Science and Technology (grant 2425254). <a href="https://doi.org/10.1177/08980101261475125" target="_blank" rel="noopener noreferrer">DOI 10.1177/08980101261475125</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42565771/" target="_blank" rel="noopener noreferrer">PubMed 42565771</a> · <a href="https://journals.sagepub.com/doi/10.1177/08980101261475125" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Hossam Alhawatmeh, Sami Alshammari, Jehad A. Rababah. Effects of mindfulness meditation on trait mindfulness, perceived stress, emotion regulation, and quality of life in hemodialysis patients: A randomized controlled trial. International Journal of Nursing Sciences. 2022, 9(2), 139 až 146. <a href="https://doi.org/10.1016/j.ijnss.2022.03.004" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ijnss.2022.03.004</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35509694/" target="_blank" rel="noopener noreferrer">PubMed 35509694</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2352013222000138" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Mine Cengiz, Dilek Kılıç, Mahmut Çoban. The effects of Mindfulness-Based Compassionate Living practice on stress, self-efficacy, and quality of life of haemodialysis patients: a randomized controlled trial. Health Education Research. 2025, 40(5), cyaf040. <a href="https://doi.org/10.1093/her/cyaf040" target="_blank" rel="noopener noreferrer">DOI 10.1093/her/cyaf040</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40986296/" target="_blank" rel="noopener noreferrer">PubMed 40986296</a> · <a href="https://academic.oup.com/her/article/doi/10.1093/her/cyaf040/8262370" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Bruno Nunes Razzera, Angélica Nickel Adamoli, Maitê Freitas Ranheiri, Margareth da Silva Oliveira, Ana Maria Pandolfo Feoli. Impacts of mindfulness-based interventions in people undergoing hemodialysis: a systematic review. Brazilian Journal of Nephrology. 2022, 44(1), 84 až 96. <a href="https://doi.org/10.1590/2175-8239-jbn-2021-0116" target="_blank" rel="noopener noreferrer">DOI 10.1590/2175-8239-jbn-2021-0116</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34643641/" target="_blank" rel="noopener noreferrer">PubMed 34643641</a> · <a href="https://www.scielo.br/scielo.php?script=sci_arttext&amp;pid=S0101-28002022000100084&amp;tlng=en" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Zoë Thomas, Marta Novak, Susanna Gabriela Torres Platas, Maryse Gautier, Angela Potes Holgin, Rebecca Fox, Marilyn Segal, Karl J. Looper, Mark Lipman, Steven Selchen, Istvan Mucsi, Nathan Herrmann, Soham Rej. Brief Mindfulness Meditation for Depression and Anxiety Symptoms in Patients Undergoing Hemodialysis: A Pilot Feasibility Study. Clinical Journal of the American Society of Nephrology. 2017, 12(12), 2008 až 2015. <a href="https://doi.org/10.2215/cjn.03900417" target="_blank" rel="noopener noreferrer">DOI 10.2215/cjn.03900417</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/29025788/" target="_blank" rel="noopener noreferrer">PubMed 29025788</a> · <a href="https://www.ovid.com/01277230-201712000-00014" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Angélica Nickel Adamoli, Bruno Nunes Razzera, Raphaele Nonnenmacher Colferai, Maitê Freitas Ranheiri, Wagner de Lara Machado, Ana Maria Pandolfo Feoli, Ana Regina Noto, Margareth da Silva Oliveira. Feasibility of the Hemomindful Program: a mindfulness-based program performed during hemodialysis. Brazilian Journal of Nephrology. 2025, 47(1), e20240068. <a href="https://doi.org/10.1590/2175-8239-jbn-2024-0068en" target="_blank" rel="noopener noreferrer">DOI 10.1590/2175-8239-jbn-2024-0068en</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39679823/" target="_blank" rel="noopener noreferrer">PubMed 39679823</a> · <a href="https://www.scielo.br/scielo.php?script=sci_arttext&amp;pid=S0101-28002025000100301&amp;tlng=en" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Marouane Nassim, Haley Park, Elena Dikaios, Angela Potes, Sasha Elbaz, Clare Mc Veigh, Mark Lipman, Marta Novak, Emilie Trinh, Ahsan Alam, Rita S. Suri, Zoe Thomas, Susana Torres-Platas, Akshya Vasudev, Neeti Sasi, Maryse Gautier, Istvan Mucsi, Helen Noble, Soham Rej. Brief Mindfulness Intervention vs. Health Enhancement Program for Patients Undergoing Dialysis: A Randomized Controlled Trial. Healthcare. 2021, 9(6), 659. <a href="https://doi.org/10.3390/healthcare9060659" target="_blank" rel="noopener noreferrer">DOI 10.3390/healthcare9060659</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34205915/" target="_blank" rel="noopener noreferrer">PubMed 34205915</a> · <a href="https://www.mdpi.com/2227-9032/9/6/659" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Paola Lavin, Rim Nazar, Marouane Nassim, Helen Noble, Elizaveta Solomonova, Elena Dikaios, Marta Novak, Istvan Mucsi, Emilie Trinh, Angela Potes, Ahsan Alam, Rita S. Suri, Zoe Thomas, Clare Mc Veigh, Mark Lipman, Susana Torres-Platas, Outi Linnaranta, Soham Rej. Do Brief Mindfulness Interventions (BMI) and Health Enhancement Programs (HEP) Improve Sleep in Patients in Hemodialysis with Depression and Anxiety? Healthcare. 2021, 9(11), 1410. <a href="https://doi.org/10.3390/healthcare9111410" target="_blank" rel="noopener noreferrer">DOI 10.3390/healthcare9111410</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34828457/" target="_blank" rel="noopener noreferrer">PubMed 34828457</a> · <a href="https://www.mdpi.com/2227-9032/9/11/1410" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Christina Rigas, Haley Park, Marouane Nassim, Chien-Lin Su, Kyle Greenway, Mark Lipman, Clare McVeigh, Marta Novak, Emilie Trinh, Ahsan Alam, Rita S. Suri, Istvan Mucsi, Susana G. Torres-Platas, Helen Noble, Harmehr Sekhon, Soham Rej, Michael Lifshitz. Long-term Effects of a Brief Mindfulness Intervention Versus a Health Enhancement Program for Treating Depression and Anxiety in Patients Undergoing Hemodialysis: A Randomized Controlled Trial. Canadian Journal of Kidney Health and Disease. 2022, 9, 20543581221074562. <a href="https://doi.org/10.1177/20543581221074562" target="_blank" rel="noopener noreferrer">DOI 10.1177/20543581221074562</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35273807/" target="_blank" rel="noopener noreferrer">PubMed 35273807</a> · <a href="https://journals.sagepub.com/doi/10.1177/20543581221074562" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Rajnish Mehrotra, Sara N. Davison, Ken Farrington, Jennifer E. Flythe, Marjorie Foo, Magdalena Madero, Rachael L. Morton, Yusuke Tsukamoto, Mark L. Unruh, Michael Cheung, Michel Jadoul, Wolfgang C. Winkelmayer, Edwina A. Brown, Conference Participants. Managing the symptom burden associated with maintenance dialysis: conclusions from a Kidney Disease: Improving Global Outcomes (KDIGO) Controversies Conference. Kidney International. 2023, 104(3), 441 až 454. <a href="https://doi.org/10.1016/j.kint.2023.05.019" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.05.019</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37290600/" target="_blank" rel="noopener noreferrer">PubMed 37290600</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S008525382300399X" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>McGill University Health Centre/Research Institute of the McGill University Health Centre. Using Virtual Reality Based Mindfulness and Self-Compassion to Improve Mental Health in Hemodialysis. <a href="https://clinicaltrials.gov/study/NCT07954297" target="_blank" rel="noopener noreferrer">ClinicalTrials.gov, NCT07954297</a>.</em></small></li>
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
    'log_prefix' => 'add_meditacia-vsimavosti-pocas-hemodialyzy-kvalita-zivota_article',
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
