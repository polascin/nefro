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

$articles = [[
    'title' => 'Protidoštičková liečba a trombóza arteriovenóznej fistuly: metaanalýza randomizovaných štúdií',
    'slug' => 'protidostickova-liecba-tromboza-fistuly',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Metaanalýza 11 randomizovaných štúdií s 2 110 účastníkmi uvádza, že protidoštičková liečba znižuje trombózu arteriovenóznej fistuly približne na polovicu. Z randomizovaných štúdií však nevyplýva, že by sa fistula častejšie stala použiteľnou na dialýzu, a vplyv na krvácanie zostáva neistý.',
    'content' => <<<'HTML'
<p>Nová metaanalýza randomizovaných štúdií v časopise Journal of Vascular Access uvádza, že protidoštičková liečba znižuje riziko trombózy arteriovenóznej fistuly približne na polovicu (relatívne riziko 0,52; 95 % interval spoľahlivosti 0,37 až 0,73; 11 štúdií, 2 110 účastníkov) [1]. Výsledok zodpovedá starším súhrnom. Ani táto práca však neodpovedá na dve otázky, ktoré sú pre rozhodovanie podstatné: či sa fistula s protidoštičkovou liečbou častejšie stane použiteľnou na dialýzu a o koľko sa zvýši krvácanie.</p>
<figure><img src="img/protidostickova-liecba-tromboza-fistuly.png" width="1920" height="1200" alt="Schematické znázornenie krvných doštičiek."></figure>

<h2>Prečo na tejto otázke záleží</h2>
<p>Arteriovenózna fistula je preferovaný cievny prístup, jej využitie však obmedzuje včasné zlyhanie, či už trombózou, alebo nedostatočným dozretím. Autori metaanalýzy upozorňujú, že súčasné odporúčania dávajú k farmakologickej prevencii trombózy len obmedzené odporúčania pre nedostatok dôkazov [1]. Pri pacientoch s pokročilou chronickou chorobou obličiek a pri dialyzovaných pacientoch je zároveň zvýšené riziko krvácania, takže prínos protidoštičkovej liečby nemožno posudzovať len podľa výskytu trombózy.</p>

<h2>Ako bola metaanalýza urobená</h2>
<p>Autori prehľadali databázy PubMed, Scopus a Cochrane do decembra 2025 podľa metodiky PRISMA. Protidoštičkovú liečbu hodnotili v 11 randomizovaných štúdiách s 2 110 účastníkmi. Antikoaguláciu, prevažne intraoperačne podaný heparín, hodnotili v štyroch štúdiách s 520 účastníkmi [1].</p>

<h2>Výsledky</h2>
<ul>
  <li><strong>Protidoštičková liečba:</strong> relatívne riziko trombózy 0,52 (95 % CI 0,37 až 0,73). Podľa autorov bol účinok konzistentný v rôznych obdobiach sledovania.</li>
  <li><strong>Antikoagulácia:</strong> relatívne riziko trombózy 0,37 (95 % CI 0,22 až 0,63), išlo však o krátkodobý účinok podporený len obmedzenými dôkazmi.</li>
</ul>
<p>Autori z toho vyvodzujú, že protidoštičková liečba prináša stálejší dlhodobý prínos, kým antikoaguláciu treba vykladať opatrne, a navrhujú prevenciu prispôsobiť obdobiu po založení fistuly. Abstrakt neuvádza absolútne riziká, heterogenitu, výsledky pre jednotlivé lieky, riziko skreslenia, krvácanie ani dozretie fistuly.</p>

<h2>Čo hovoria kľúčové skoršie štúdie</h2>
<p>Najväčšia samostatná randomizovaná štúdia, Dialysis Access Consortium, zaradila 877 pacientov, ktorí dostávali klopidogrel (úvodná dávka 300 mg, potom 75 mg denne) alebo placebo počas 6 týždňov od založenia fistuly [2]. Trombóza fistuly po 6 týždňoch sa vyskytla u 12,2 % pacientov s klopidogrelom a u 19,5 % s placebom (relatívne riziko 0,63; 95 % CI 0,46 až 0,97). Podiel fistúl, ktoré sa nestali použiteľnými na dialýzu, sa však nelíšil: 61,8 % oproti 59,5 % (relatívne riziko 1,05; 95 % CI 0,94 až 1,17). Absolútny rozdiel v trombóze bol 7,3 percentuálneho bodu, čo zodpovedá približne 14 pacientom liečeným 6 týždňov na zabránenie jednej včasnej trombóze. Tento prepočet je redakčný.</p>
<p>V štúdii FAVOURED dostávala podskupina 406 pacientov aspirín 100 mg denne alebo placebo od dňa pred operáciou počas 12 týždňov [3]. Zlyhanie fistuly do 12 mesiacov, definované ako trombóza, opustenie fistuly alebo neúspešná kanylácia, sa vyskytlo u 45 % pacientov s aspirínom a u 43 % s placebom (relatívne riziko 1,05; 95 % CI 0,84 až 1,31).</p>
<p>Starší systematický prehľad 21 štúdií so 4 826 účastníkmi zistil, že protidoštičková liečba znížila zlyhanie fistuly na polovicu (6 štúdií, 1 222 účastníkov; relatívne riziko 0,49; 95 % CI 0,30 až 0,81) [4]. Účinok na priechodnosť graftov, na dozretie prístupu a na veľké krvácanie bol neistý a väčšina štúdií mala nejasné alebo vysoké riziko skreslenia. Cochranovský prehľad 15 štúdií s 2 230 účastníkmi pri nízkej kvalite dôkazov preukázal prínos len pre tiklopidín, ktorý už nie je na trhu. Pre aspirín ani klopidogrel samostatne štatisticky významný účinok nenašiel a warfarín v jedinej štúdii priechodnosť zhoršil a zvýšil počet komplikácií [5].</p>

<h2>Ako výsledky spolu súvisia</h2>
<p>Pokles trombózy je naprieč prácami pomerne konzistentný a nová metaanalýza ho potvrdzuje na väčšom počte štúdií. Trombóza je však len jednou z ciest k zlyhaniu fistuly. V štúdii s klopidogrelom sa menej trombóz nepremietlo do vyššieho podielu fistúl použiteľných na dialýzu a v štúdii FAVOURED aspirín nezlepšil zložený ukazovateľ zlyhania. Rozdiel medzi prehľadmi, z ktorých jeden prínos nachádza a druhý nie, môže súvisieť s tým, či sa lieky spájajú do jednej skupiny alebo hodnotia samostatne, aj s odlišnými definíciami výsledkov a dĺžkou sledovania.</p>
<p>Odhad pre antikoaguláciu vychádza zo štyroch štúdií, týka sa najmä heparínu podaného počas operácie a nevzťahuje sa na dlhodobú perorálnu antikoaguláciu. Jediná dostupná štúdia s warfarínom vyznela nepriaznivo [5].</p>

<h2>Čo z toho vyplýva pre prax</h2>
<p>Nasledujúce body sú redakčnou interpretáciou, nie odporúčaním odbornej spoločnosti.</p>
<ul>
  <li>Pacient, ktorý už užíva protidoštičkový liek z kardiovaskulárnej indikácie, nemá dôvod ho po založení fistuly vysadiť, dostupné dôkazy naznačujú skôr menej trombóz. O prípadnom prerušení pre riziko operačného krvácania rozhoduje chirurg.</li>
  <li>Pri pacientovi bez inej indikácie možno krátkodobú protidoštičkovú liečbu po založení fistuly zvážiť individuálne. Najlepšie doložený je šesťtýždňový klopidogrel, ktorý znížil včasnú trombózu, no nezvýšil podiel použiteľných fistúl.</li>
  <li>Pri vysokom riziku krvácania chýbajú spoľahlivé údaje o tom, o koľko sa krvácanie zvýši. Prínos v podobe menšieho počtu trombóz je preto potrebné vážiť s pacientom.</li>
  <li>Protidoštičková liečba nenahrádza chirurgickú techniku, predoperačné vyšetrenie ciev ani sledovanie dozrievania fistuly.</li>
</ul>

<h2>Limity</h2>
<ul>
  <li>K dispozícii bol len abstrakt metaanalýzy, nie jej plný text s výsledkami pre jednotlivé lieky.</li>
  <li>Zahrnuté štúdie sa líšia liekom (od tiklopidínu po klopidogrel a aspirín), začiatkom a dĺžkou liečby aj definíciou trombózy.</li>
  <li>Abstrakt neuvádza krvácanie, dozretie ani použiteľnosť fistuly, teda výsledky dôležité pre pacientov.</li>
  <li>Časť zahrnutých štúdií je stará a podľa skorších prehľadov má nejasné alebo vysoké riziko skreslenia [4, 5].</li>
  <li>Údaje o antikoagulácii sú obmedzené a týkajú sa najmä intraoperačného heparínu.</li>
</ul>

<h2>Záver</h2>
<p>Protidoštičková liečba po založení arteriovenóznej fistuly opakovane znižuje výskyt trombózy, v novej metaanalýze približne na polovicu. Z randomizovaných štúdií však nevyplýva, že by zvyšovala podiel fistúl použiteľných na dialýzu, a jej vplyv na krvácanie zostáva neistý. Rozhodnutie preto zostáva individuálne.</p>

<p><small><em>Článok je určený zdravotníckym pracovníkom. Nenahrádza individuálne klinické posúdenie ani platné odborné odporúčania.</em></small></p>

<h2>Literatúra</h2>
<ol>
  <li><em>Andhika R, Wijaya I, Syakira RA. Effects of antiplatelet and anticoagulant on arteriovenous fistula (AVF) thrombosis prevention: A meta-analysis of randomized controlled trials. J Vasc Access. 2026 Nov 30:11297298261469960. Online pred tlačou. DOI: <a href="https://doi.org/10.1177/11297298261469960" target="_blank" rel="noopener noreferrer">10.1177/11297298261469960</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/43109184/" target="_blank" rel="noopener noreferrer">PubMed 43109184</a>.</em></li>
  <li><em>Dember LM, Beck GJ, Allon M, Delmez JA, Dixon BS, Greenberg A, Himmelfarb J, Vazquez MA, Gassman JJ, Greene T, Radeva MK, Braden GL, Ikizler TA, Rocco MV, Davidson IJ, Kaufman JS, Meyers CM, Kusek JW, Feldman HI; Dialysis Access Consortium Study Group. Effect of clopidogrel on early failure of arteriovenous fistulas for hemodialysis: a randomized controlled trial. JAMA. 2008;299(18):2164-2171. DOI: <a href="https://doi.org/10.1001/jama.299.18.2164" target="_blank" rel="noopener noreferrer">10.1001/jama.299.18.2164</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/18477783/" target="_blank" rel="noopener noreferrer">PubMed 18477783</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC4943222/" target="_blank" rel="noopener noreferrer">PMC4943222</a>.</em></li>
  <li><em>Irish AB, Viecelli AK, Hawley CM, Hooi LS, Pascoe EM, Paul-Brent PA, Badve SV, Mori TA, Cass A, Kerr PG, Voss D, Ong LM, Polkinghorne KR; Omega-3 Fatty Acids (Fish Oils) and Aspirin in Vascular Access Outcomes in Renal Disease (FAVOURED) Study Collaborative Group. Effect of Fish Oil Supplementation and Aspirin Use on Arteriovenous Fistula Failure in Patients Requiring Hemodialysis: A Randomized Clinical Trial. JAMA Intern Med. 2017;177(2):184-193. DOI: <a href="https://doi.org/10.1001/jamainternmed.2016.8029" target="_blank" rel="noopener noreferrer">10.1001/jamainternmed.2016.8029</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/28055065/" target="_blank" rel="noopener noreferrer">PubMed 28055065</a>.</em></li>
  <li><em>Palmer SC, Di Micco L, Razavian M, Craig JC, Ravani P, Perkovic V, Tognoni G, Graziano G, Jardine M, Pellegrini F, Nicolucci A, Webster A, Strippoli GF. Antiplatelet therapy to prevent hemodialysis vascular access failure: systematic review and meta-analysis. Am J Kidney Dis. 2013;61(1):112-122. DOI: <a href="https://doi.org/10.1053/j.ajkd.2012.08.031" target="_blank" rel="noopener noreferrer">10.1053/j.ajkd.2012.08.031</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/23022428/" target="_blank" rel="noopener noreferrer">PubMed 23022428</a>.</em></li>
  <li><em>Tanner NC, da Silva AF. Medical Adjuvant Treatment to Improve the Patency of Arteriovenous Fistulae and Grafts: A Systematic Review and Meta-analysis. Eur J Vasc Endovasc Surg. 2016;52(2):243-252. DOI: <a href="https://doi.org/10.1016/j.ejvs.2016.04.016" target="_blank" rel="noopener noreferrer">10.1016/j.ejvs.2016.04.016</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/27289558/" target="_blank" rel="noopener noreferrer">PubMed 27289558</a>.</em></li>
</ol>

<p><small><em>Poznámka k dôkazom: Plný text metaanalýzy [1] nebol dostupný (stránka vydavateľa je za ochranou proti automatickému prístupu a práca nie je v PubMed Central). Údaje o nej pochádzajú z abstraktu. Záznam v PubMed neuvádza opravu ani stiahnutie (overené 8. 12. 2026). Údaje prác [2] až [5] sú prevzaté z ich abstraktov. Absolútny rozdiel a počet pacientov potrebných na liečbu sú výpočty redakcie z rizík v práci [2].</em></small></p>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'protidostickova-liecba-tromboza-fistuly',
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
