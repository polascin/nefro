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
 *   • title   : čistý text, bez HTML; zobrazí sa ako <h1> na stránke článku
 *   • slug    : len [a-z0-9-], max 80 znakov; musí byť unikátny v DB
 *                Diakritika → ASCII: á→a, č→c, š→s, ž→z, ľ→l, ô→o, ú→u …
 *   • excerpt : 1 až 2 vety (max ~300 znakov), čistý text; zobrazuje sa v zozname
 *   • content : HTML; NESMIE začínať <h2> zhodným s titulom (duplikát)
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
 *   • is_top  : 0 = bežný článok, 1 = odporúčaný (zobrazí sa vo featured sekcii)
 *   • author  : autor projektu (predvolene 'MUDr. Ľubomír Polaščín').
 *
 *   ⚠ PÔVODNÍ AUTORI ZDROJA (widget „Zúčastnení autori“ + filter ?autor=):
 *      Pole `author` je VŽDY len autor projektu, preto sa pôvodní autori
 *      zdrojového článku k autorom NEpridajú automaticky. Ak je článok
 *      slovenským spracovaním KONKRÉTNEHO zdrojového článku, doplň jeho
 *      pôvodných autorov do  source_authors.php  (mapa slug → [mená]): tá je
 *      autoritatívna a zobrazí ich vo widgete aj vo filtri.
 *      • Mená zháňaj len z otvorených bibliografických API (Crossref/PubMed/
 *        eutils) alebo verejných tlačových správ: NIE obchádzaním paywallu.
 *      • Notácia „Meno Priezvisko“ (kvôli agregácii naprieč článkami).
 *      • Bez mapy funguje len obmedzený fallback: prvý autor z „Zdroj:“ v obsahu
 *        (značka musí byť presne „Zdroj:“, nie zoznam „Zdroje“).
 */

// Ochrana: len admin alebo CLI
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
    'title'        => 'Blok plexus brachialis pri zakladaní AV fistuly: ekonomika štúdie ACCess',
    'slug'         => 'blok-plexus-brachialis-avf-ekonomika-access',
    'author'       => 'MUDr. Ľubomír Polaščín',
    'published_at' => '2026-12-07 21:10:00',
    'is_top'       => 0,
    'excerpt'      => 'Blok plexus brachialis ušetril v štúdii ACCess za prvý rok 1 139 £ na pacienta, v päťročnom modeli je však nákladová efektívnosť hraničná. Primárny klinický ukazovateľ sa pritom významne nelíšil.',
    'content'      => <<<'HTML'
<p>Blok plexus brachialis pri zakladaní arteriovenóznej fistuly (AVF) má fyziologickú logiku: sympatikolýza rozšíri artériu aj vénu a zvýši prietok v novej anastomóze. Malá randomizovaná štúdia z Glasgowa v roku 2016 ukázala lepšiu priechodnosť fistuly po troch mesiacoch a jej pokračovanie aj po roku. Multicentrická britská štúdia ACCess mala tento výsledok potvrdiť na 571 pacientoch. Prvá publikácia z nej je ekonomické hodnotenie, ktoré uvádza úsporu 1 139 £ na pacienta za prvý rok, no hraničnú nákladovú efektívnosť v päťročnom modeli. Z tej istej práce zároveň vyplýva, že hlavný klinický ukazovateľ ACCess, funkčná priechodnosť fistuly bez intervencie po roku, sa medzi blokom a lokálnou anestéziou štatisticky významne nelíšil. Klinické výsledky štúdie zatiaľ ako samostatná recenzovaná publikácia nevyšli.</p>

<figure class="article-figure"><a href="img/blok-plexus-brachialis-avf-ekonomika-access.webp" target="_blank" rel="noopener noreferrer"><img src="img/blok-plexus-brachialis-avf-ekonomika-access.webp" alt="Ultrazvukom navigovaný supraklavikulárny blok plexus brachialis: sonda nad kľúčnou kosťou a ihla smerujúca k zväzku plexu vedľa podkľúčovej tepny, na predlaktí schematicky znázornené tepny a žily." width="1600" height="1000" loading="lazy" decoding="async"></a><figcaption>Ilustračná scéna: regionálna anestézia hornej končatiny pred chirurgickým založením cievneho prístupu. Nejde o snímku pacienta.</figcaption></figure>

<h2>Klinická otázka</h2>

<p>AVF zostáva preferovaným cievnym prístupom, jej slabinou je však vysoký podiel skorých zlyhaní a nedostatočného dozrievania. Pri lokálnej anestézii infiltruje miesto rezu chirurg sám, výkon nevyžaduje anestéziológa ani ďalšie vybavenie. Blok plexus brachialis vyžaduje anestéziológa, ultrazvuk, monitorovanie a čas, no vyvolá vazodilatáciu v celej končatine. Ak by sa tým zvýšil podiel fistúl, ktoré dozrejú a fungujú bez intervencie, ušetrili by sa revízie, centrálne venózne katétre a infekcie z nich. Práve tento predpoklad testovala ACCess.</p>

<h2>Čo predchádzalo ACCess</h2>

<p>V jednocentrovej randomizovanej štúdii v Glasgowe dostalo 126 pacientov pri zakladaní radiocefalickej alebo brachiocefalickej fistuly buď lokálnu anestéziu, alebo blok plexus brachialis. Primárna priechodnosť po troch mesiacoch bola po bloku 84 % (53 z 63) oproti 62 % (39 z 63) po lokálnej anestézii (OR 3,3; 95 % CI od 1,4 do 7,6; p = 0,005) [2]. Po roku bola primárna priechodnosť 79 % oproti 59 % (OR 2,7; p = 0,02) a funkčná priechodnosť 68 % oproti 49 % (OR 2,1; p = 0,008). Ekonomická analýza tejto štúdie odhadla úsporu 195,10 £ na pacienta za rok a pomer prírastkových nákladov a prínosov (ICER) približne 12 900 £ na rok života upravený o kvalitu (QALY) v päťročnom horizonte [3].</p>

<p>Metaanalýza z roku 2020 (7 randomizovaných štúdií s 565 pacientmi a jedna observačná štúdia so 408 pacientmi) pripísala regionálnej anestézii vyššiu primárnu priechodnosť (OR 1,88; 95 % CI od 1,24 do 2,84; I² 31 %) [5]. K podobnému záveru dospela aj metaanalýza z roku 2026, ktorá zahrnula desať randomizovaných aj observačných štúdií s 1 920 pacientmi [6]. Obe však stáli na malých štúdiách s rôznou technikou bloku, rôznym typom fistuly a rôznym sledovaním. Preto vznikla ACCess ako rozhodujúca, dostatočne veľká multicentrická štúdia [4].</p>

<h2>Dizajn štúdie ACCess</h2>

<p>ACCess je britská multicentrická randomizovaná štúdia so zaslepeným hodnotiteľom, ktorá porovnávala blok plexus brachialis s lokálnou anestéziou pri prvom založení radiocefalickej alebo brachiocefalickej fistuly. Primárnym ukazovateľom bola funkčná priechodnosť fistuly bez intervencie (unassisted functional patency) po jednom roku [4]. Randomizovaných bolo 571 pacientov, do hlavnej analýzy vstúpilo 566, po 283 v každej skupine. Priemerný vek bol 62,3 roka, ženy tvorili 28,6 % a 66,8 % pacientov ešte nebolo na dialýze [1].</p>

<h2>Klinické výsledky, ako ich uvádza ekonomická práca</h2>

<p>Ekonomické hodnotenie zhŕňa klinické výsledky v krátkom odseku a odkazuje na rukopis, ktorý je v príprave [1]. Tieto čísla teda zatiaľ neprešli samostatným recenzným konaním:</p>
<ul>
<li>funkčná priechodnosť bez intervencie po troch mesiacoch: 60,7 % po bloku oproti 60,0 % po lokálnej anestézii (p = 0,65),</li>
<li>funkčná priechodnosť bez intervencie po roku (primárny ukazovateľ): 58,9 % oproti 54,5 % (p = 0,303),</li>
<li>mortalita po roku: 8,5 % oproti 11,7 % (p = 0,20),</li>
<li>v podskupine brachiocefalických fistúl bola priechodnosť po roku vyššia po bloku (66,3 % oproti 53,4 %; p = 0,040) a test interakcie podľa typu fistuly bol významný (p = 0,023),</li>
<li>v analýze citlivosti, ktorá vylúčila bloky s potrebou doplnenia lokálnej anestézie, sa rozdiel nepotvrdil.</li>
</ul>

<p>Hlavná hypotéza štúdie sa teda nepotvrdila. Výsledok v brachiocefalickej podskupine je hypotéza na ďalšie overenie, nie dôkaz účinku: ide o jednu z viacerých podskupín bez známej korekcie na mnohopočetné porovnania, a primárny ukazovateľ bol nevýznamný. Rozdiel v mortalite je štatisticky nevýznamný a v štúdii takejto veľkosti môže byť náhodný.</p>

<h2>Ekonomické hodnotenie</h2>

<p>Analýza má dve časti a perspektívu britského zdravotníctva a sociálnych služieb, s cenami z roku 2024 a diskontovaním 3,5 % ročne [1].</p>

<p><strong>Náklady počas prvého roka v rámci štúdie.</strong> Samotná anestézia stála po bloku v priemere 96,41 £ a pri lokálnej anestézii 10,74 £, hlavne pre čas anestéziológa a sestry. Celkové náklady vrátane dialýzy boli po bloku nižšie o 1 139 £ na pacienta (95 % CI od 1 021 do 1 255 £; p &lt; 0,001). Rozhodujúci podiel na tom mali náklady na hemodialýzu (rozdiel 1 255 £) a sepsy z katétrov (rozdiel 118 £), zatiaľ čo nové cievne prístupy a revízie boli po bloku mierne drahšie. Bez nákladov na dialýzu bola stratégia s blokom drahšia o 116 £ na pacienta (95 % CI od 18 do 203 £). Rozdiel v QALY po roku bol malý a nevýznamný.</p>

<p>Interval spoľahlivosti rozdielu celkových nákladov je pozoruhodne úzky, keď celkové náklady v jednotlivých skupinách mali rozpätie od približne 12 200 do 19 900 £. Práca nevysvetľuje, ako ho vypočítala, a úzky interval nemožno bez ďalších údajov čítať ako presnosť odhadu.</p>

<p><strong>Päťročný model.</strong> Markovov model so štvrťročnými cyklami sleduje stavy fistuly (funkčná, čiastočne priechodná, zlyhaná) a úmrtie. Pravdepodobnosti prechodov vychádzajú z bodových odhadov ACCess, teda aj z nevýznamných rozdielov v priechodnosti a mortalite. Užitočnosti pre stav s AVF (0,767) a s tunelizovaným katétrom (0,677) autori prevzali z literatúry.</p>

<div class="table-responsive" role="region" aria-label="Hlavné ekonomické výsledky štúdie ACCess" tabindex="0">
<table>
<thead>
<tr><th scope="col">Analýza</th><th scope="col">Výsledok pre blok oproti lokálnej anestézii</th></tr>
</thead>
<tbody>
<tr><th scope="row">1 rok, náklady vrátane dialýzy</th><td>úspora 1 139 £ na pacienta (95 % CI od 1 021 do 1 255 £)</td></tr>
<tr><th scope="row">1 rok, náklady bez dialýzy</th><td>navýšenie 116 £ na pacienta (95 % CI od 18 do 203 £)</td></tr>
<tr><th scope="row">1 rok, QALY</th><td>rozdiel malý a nevýznamný</td></tr>
<tr><th scope="row">5 rokov, základný model</th><td>navýšenie 15 154 £ na pacienta, zisk 0,347 QALY, ICER 43 609 £/QALY</td></tr>
<tr><th scope="row">5 rokov, bez nákladov na dialýzu</th><td>ICER 1 182 £/QALY</td></tr>
<tr><th scope="row">Pravdepodobnostná analýza</th><td>pri prahu 20 000 až 30 000 £/QALY nízka pravdepodobnosť nákladovej efektívnosti, pri 50 000 £/QALY 84 %</td></tr>
</tbody>
</table>
</div>

<h2>Paradox drahšieho prežívania</h2>

<p>Najzaujímavejšie na práci nie je samotné číslo ICER, ale jeho mechanizmus. V modeli blok zlepší priechodnosť fistuly a prežívanie, pacienti teda žijú dlhšie a dlhšie sa dialyzujú. Dialýza je drahá, a tak náklady za päť rokov stúpnu o 15 154 £ na pacienta. Keď autori náklady na samotnú dialýzu z modelu vynechali, ICER klesol na 1 182 £/QALY. Pridali aj okolnosť britského úhradového systému: platba za hemodialýzu cez AVF je v Anglicku vyššia ako cez katéter, aby motivovala k fistulám. Model tak finančne „trestá“ práve úspešný cievny prístup.</p>

<p>Ide o známy metodický problém intervencií, ktoré predlžujú život na drahej podpornej liečbe bez toho, aby ju nahradili. Pre klinika je dôležité, že hraničná nákladová efektívnosť v tomto prípade neznamená klinický neúspech, ale vlastnosť modelu a úhrad. Rovnako však platí, že celý päťročný prínos stojí na rozdieloch, ktoré v samotnej štúdii nedosiahli štatistickú významnosť.</p>

<h2>Prenositeľnosť na slovenské pomery</h2>

<p>Ekonomické výsledky sa na Slovensko priamo preniesť nedajú. Iné sú ceny práce anestéziológov a sestier, iné je usporiadanie operačných programov aj spôsob úhrady dialýzy. Britský model navyše stojí na anglickom tarife, ktorý za hemodialýzu cez AVF platí viac ako cez katéter, a na britskom prahu ochoty platiť za QALY. Prenosná je najmä štruktúra úvahy: skutočný prínos regionálnej anestézie sa ukáže v menšom počte revízií, katétrov a infekcií, nie v cene samotného výkonu.</p>

<p>Klinicky zostáva situácia otvorená. Malá štúdia z Glasgowa a metaanalýzy výhodu bloku naznačujú, veľká multicentrická ACCess ju v primárnom ukazovateli nepotvrdila. Ak bude plná publikácia ACCess zhodná s tu uvedeným súhrnom, rozumné bude považovať blok plexus brachialis za rozumnú možnosť tam, kde je k dispozícii anestéziológ s ultrazvukom (v glasgowskej štúdii bez závažných komplikácií súvisiacich s výkonom [2]), nie však za postup, ktorý preukázateľne zvyšuje podiel funkčných fistúl.</p>

<h2>Obmedzenia</h2>
<ul>
<li>Klinické výsledky ACCess sú zatiaľ dostupné len v súhrne v rámci ekonomickej práce, bez úplných tabuliek, analýzy podskupín a údajov o bezpečnosti.</li>
<li>Päťročný model používa bodové odhady nevýznamných rozdielov v priechodnosti a mortalite; ich neistotu čiastočne zachytáva pravdepodobnostná analýza, no smer prínosu model predpokladá.</li>
<li>Užitočnosti pre stavy s AVF a katétrom pochádzajú z literatúry, nie zo štúdie; v štúdii sa QALY po roku nelíšili.</li>
<li>Výpočet intervalu spoľahlivosti rozdielu nákladov za prvý rok nie je v práci opísaný.</li>
<li>Výsledky odrážajú britské ceny a úhrady a perspektívu platiteľa, nie spoločenskú perspektívu.</li>
</ul>

<h2>Záver</h2>

<p>Ekonomické hodnotenie ACCess ukazuje, že blok plexus brachialis pri zakladaní AVF bol v prvom roku v britských podmienkach lacnejší o 1 139 £ na pacienta, najmä vďaka nižším nákladom na dialýzu cez katéter a menšiemu počtu infekcií. V päťročnom modeli je jeho nákladová efektívnosť hraničná (43 609 £/QALY), a to paradoxne preto, že model predpokladá dlhšie prežívanie na drahej dialýze. Podstatnejšie je, že primárny klinický ukazovateľ ACCess, funkčná priechodnosť bez intervencie po roku, nebol štatisticky významne lepší. Kým nevyjde plná klinická publikácia, je predčasné považovať regionálnu anestéziu za overený spôsob zlepšenia výsledkov fistuly.</p>

<p><em>Poznámka k dôkazom: ekonomické hodnotenie bolo spracované z plného textu (otvorený prístup). Klinické výsledky ACCess pochádzajú z jeho súhrnu, nie zo samostatnej recenzovanej publikácie. Údaje glasgowskej štúdie a metaanalýz sú z abstraktov.</em></p>

<h2 id="zdroje">Zdroje</h2>
<ol class="article-references">
<li><em>Gaianu AL, Bennett P, Brambilla R, Aitken E; ACCess study collaborators. A health economic evaluation of the Anaesthesia Choice for Creation of ArteriovEnouS Fistula (ACCess) study: Assessing the cost-effectiveness of arteriovenous fistulae creation under regional anaesthesia compared to local anaesthesia. Health Econ Rev. 2026;16(1):145. DOI: <a href="https://doi.org/10.1186/s13561-026-00829-6" target="_blank" rel="noopener noreferrer">10.1186/s13561-026-00829-6</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/43108282/" target="_blank" rel="noopener noreferrer">PubMed 43108282</a>. <a href="https://link.springer.com/article/10.1186/s13561-026-00829-6" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</em></li>
<li><em>Aitken E, Jackson A, Kearns R, Steven M, Kinsella J, Clancy M, Macfarlane A. Effect of regional versus local anaesthesia on outcome after arteriovenous fistula creation: a randomised controlled trial. Lancet. 2016;388(10049):1067-1074. DOI: <a href="https://doi.org/10.1016/S0140-6736(16)30948-5" target="_blank" rel="noopener noreferrer">10.1016/S0140-6736(16)30948-5</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/27492881/" target="_blank" rel="noopener noreferrer">PubMed 27492881</a>.</em></li>
<li><em>Aitken E, Kearns R, Gaianu L, Jackson A, Steven M, Kinsella J, Clancy M, Macfarlane A. Long-term functional patency and cost-effectiveness of arteriovenous fistula creation under regional anesthesia: a randomized controlled trial. J Am Soc Nephrol. 2020;31(8):1871-1882. DOI: <a href="https://doi.org/10.1681/ASN.2019111209" target="_blank" rel="noopener noreferrer">10.1681/ASN.2019111209</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/32709710/" target="_blank" rel="noopener noreferrer">PubMed 32709710</a>.</em></li>
<li><em>Macfarlane AJR, Kearns RJ, Clancy MJ, Kingsmore D, Stevenson K, Jackson A, Mark P, Aitken M, Moonesinghe R, Vindrola-Padros C, Gaianu L, Pettigrew G, Motallebzadeh R, Karydis N, Vesey A, Singh R, Muniraju T, Suttie S, McConnachie A, Wetherall K, El-Boghdadly K, Hogg R, Thomson I, Nangalia V, Aitken E. Anaesthesia Choice for Creation of Arteriovenous Fistula (ACCess) study protocol: a randomised controlled trial comparing primary unassisted patency at 1 year of primary arteriovenous fistulae created under regional compared to local anaesthesia. BMJ Open. 2021;11(12):e052188. DOI: <a href="https://doi.org/10.1136/bmjopen-2021-052188" target="_blank" rel="noopener noreferrer">10.1136/bmjopen-2021-052188</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/34937718/" target="_blank" rel="noopener noreferrer">PubMed 34937718</a>.</em></li>
<li><em>Gao C, Weng C, He C, Xu J, Yu L. Comparison of regional and local anesthesia for arteriovenous fistula creation in end-stage renal disease: a systematic review and meta-analysis. BMC Anesthesiol. 2020;20(1):219. DOI: <a href="https://doi.org/10.1186/s12871-020-01136-1" target="_blank" rel="noopener noreferrer">10.1186/s12871-020-01136-1</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/32867692/" target="_blank" rel="noopener noreferrer">PubMed 32867692</a>.</em></li>
<li><em>Saif H, Khan S, Shahzaib M, Rayyan SM, Uzair M, Iqbal M, Ameer B, Shehzad H, Nazir S, Noor AR. Regional vs. local anesthesia for arteriovenous fistula creation in adults with end-stage kidney disease: a GRADE assessed systematic review and meta-analysis. Semin Dial. 2026;39(4):144-156. DOI: <a href="https://doi.org/10.1111/sdi.70038" target="_blank" rel="noopener noreferrer">10.1111/sdi.70038</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/42421516/" target="_blank" rel="noopener noreferrer">PubMed 42421516</a>.</em></li>
</ol>
HTML,
];

// ── Vkladanie do databázy ──────────────────────────────────────────────────────

// POZOR: každý vložený článok zaradí samostatné avízo pre KAŽDÉHO odberateľa.
// Pri dávke N článkov to znamená N × počet odberateľov e-mailov naraz
// (2026-09-09: 12 článkov = 144 e-mailov). Preto je predvolená hodnota `false`.
// Na `true` prepni vedome: pri jednom článku, ktorý má ísť do newslettera.
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'blok-plexus-brachialis-avf-ekonomika-access',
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
