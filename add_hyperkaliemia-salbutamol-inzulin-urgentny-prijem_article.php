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
    'title'        => 'Akútna hyperkaliémia na urgentnom príjme: salbutamol, inzulín s glukózou, alebo oboje?',
    'slug'         => 'hyperkaliemia-salbutamol-inzulin-urgentny-prijem',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),
    'is_top'       => 0,
    'excerpt'      => 'Francúzske randomizované skúšanie s 398 pacientmi porovnalo salbutamol, inzulín s glukózou a ich kombináciu. Kombinácia znížila draslík za hodinu najviac, rozdiel bol však mierny a klinické výsledky štúdia nehodnotila.',
    'content'      => <<<'HTML'
<p>Pri akútnej hyperkaliémii na urgentnom príjme podávame lieky, ktoré presunú draslík z extracelulárnej tekutiny do buniek. Najčastejšie ide o inzulín s glukózou a o inhalačného beta-2 agonistu. Ktorý z nich zníži draslík viac a či sa oplatí podať oba naraz, bolo na urgentnom príjme podľa autorov novej štúdie doteraz neisté.</p>
<p>Emmanuel Montassier a spoluautori zverejnili v decembri 2026 v časopise JAMA Internal Medicine výsledky multicentrického otvoreného skúšania z 13 francúzskych urgentných príjmov. Kombinácia oboch liekov znížila koncentráciu draslíka za 60 minút viac ako každý z nich samostatne. Rozdiel bol štatisticky významný, no v absolútnych číslach malý, a autori sami uvádzajú, že nevedia, či ovplyvňuje klinické výsledky. [1]</p>
<figure><a href="img/hyperkaliemia-salbutamol-inzulin-urgentny-prijem.webp" rel="noopener noreferrer" target="_blank"><img src="img/hyperkaliemia-salbutamol-inzulin-urgentny-prijem.webp" alt="Polopriesvitné srdce a bunková membrána s iónovými kanálmi, do ktorých smerujú dva zbiehajúce sa prúdy svetla, symbol presunu draslíka z krvi do buniek." width="1600" height="1000" loading="lazy" decoding="async"></a><figcaption>Ilustračná, poloschematická scéna: dva prúdy svetla symbolizujú dva spôsoby, ktorými liečba presúva draslík z krvi do buniek. Nejde o zobrazenie konkrétneho pacienta ani prípravku.</figcaption></figure>
<h2>Prečo na tomto porovnaní záleží</h2>
<p>Inzulín s glukózou aj beta-2 agonisty draslík z tela neodstraňujú. Iba ho na čas presunú do buniek, a tým získavajú čas na odstránenie príčiny a na elimináciu draslíka, napríklad dialýzou, diuretikami alebo viazačmi draslíka v čreve. Konferencia KDIGO o draslíkovej homeostáze sa liečbe hyperkaliémie na urgentnom príjme a v nemocnici venovala samostatne a medzi priority výskumu zaradila práve lepšie dôkazy pre akútnu liečbu. [2]</p>
<p>V praxi sa obe liečby kombinujú často, ale dávkovanie aj poradie sa medzi pracoviskami líšia. Nefrológ pritom býva volaný ku konzíliu práve vtedy, keď je hyperkaliémia ťažšia, pacient má pokročilú chronickú chorobu obličiek alebo je liečený dialýzou a rozhoduje sa o urgentnej dialýze.</p>
<h2>Ako skúšanie prebiehalo</h2>
<p>Do štúdie zaraďovali dospelých od 18 rokov s koncentráciou draslíka aspoň 5,5 mmol/l. Pôvodná vstupná hranica 6,0 mmol/l sa počas skúšania znížila na 5,5 mmol/l dodatkom k protokolu. Nábor trval od 20. decembra 2019 do 31. decembra 2025 a každý účastník bol sledovaný 24 hodín. [1]</p>
<p>Pacientov náhodne rozdelili v pomere 1 : 1 : 1 do troch skupín:</p>
<ul>
<li>salbutamol 10 mg nebulizovaný počas 30 minút,</li>
<li>inzulín 10 jednotiek intravenózne s 500 ml 10 % glukózy počas 30 minút,</li>
<li>kombinácia oboch v rovnakých dávkach.</li>
</ul>
<p>Primárnym ukazovateľom bola priemerná zmena koncentrácie draslíka od vstupnej hodnoty po 60 minútach. Zmeny po 180 minútach a po 24 hodinách, dosiahnutie normokaliémie, potreba opakovanej liečby alebo dialýzy a nežiaduce udalosti boli sekundárne ukazovatele. Autori ich analyzovali bez úpravy na mnohonásobné porovnávanie, preto ich treba chápať ako exploračné. [1]</p>
<h2>Výsledky</h2>
<p>Randomizovaných bolo 410 pacientov, analyzovaných 398. Ženy tvorili 32,9 %, medián veku bol 76 rokov (medzikvartilové rozpätie 66 až 83) a medián vstupnej koncentrácie draslíka 6,2 mmol/l (5,9 až 6,7). [1]</p>
<div class="table-responsive" role="region" aria-label="Pokles draslíka za 60 minút podľa liečby" tabindex="0">
<table>
<thead><tr><th scope="col">Skupina</th><th scope="col">Počet analyzovaných</th><th scope="col">Priemerný pokles K<sup>+</sup> za 60 minút (SD)</th></tr></thead>
<tbody>
<tr><th scope="row">Salbutamol 10 mg nebulizovane</th><td>133</td><td>0,8 mmol/l (0,67)</td></tr>
<tr><th scope="row">Inzulín 10 j. s 500 ml 10 % glukózy</th><td>133</td><td>1,1 mmol/l (0,60)</td></tr>
<tr><th scope="row">Kombinácia</th><td>132</td><td>1,3 mmol/l (0,71)</td></tr>
</tbody>
</table>
</div>
<p>Kombinácia znížila draslík viac než samotný salbutamol, upravený rozdiel bol 0,44 mmol/l (95 % interval spoľahlivosti 0,28 až 0,59; p &lt; 0,001). Oproti samotnému inzulínu s glukózou bol upravený rozdiel 0,22 mmol/l (95 % interval spoľahlivosti 0,06 až 0,39; p = 0,008). Výskyt nežiaducich udalostí sa medzi skupinami podstatne nelíšil, jedinou výnimkou bola menej častá hyperglykémia pri samotnom salbutamole. [1]</p>
<h2>Ako výsledok čítať</h2>
<p>Skúšanie odpovedá na úzku otázku: ktorý postup zníži koncentráciu draslíka najviac za prvú hodinu. Na túto otázku dáva jasnú odpoveď v prospech kombinácie. Rozdiel 0,22 mmol/l oproti inzulínu s glukózou je však malý v porovnaní s tým, o koľko sa draslík pri liečbe vôbec znižoval, a štúdia nemala silu ani dizajn na posúdenie arytmií, úmrtí či potreby dialýzy. Neprítomnosť rozdielu v nežiaducich udalostiach preto neznamená, že sú obe stratégie rovnako bezpečné. [1]</p>
<p>Pri interpretácii pomáha aj zloženie súboru. Medián veku 76 rokov zodpovedá skutočnej populácii urgentných príjmov a štúdia nebola obmedzená na pacientov bez chronickej choroby obličiek. Z abstraktu však nevieme, aký podiel tvorili pacienti s pokročilou chronickou chorobou obličiek či liečení dialýzou, ani ako často po úvodnej liečbe nasledovala dialýza. Tieto údaje treba overiť v plnom texte, ktorý je v PubMed Central zatiaľ pod embargom.</p>
<p>Za zmienku stojí aj dávka salbutamolu. Desať miligramov nebulizovane je viac, než je bežná bronchodilatačná dávka, a slabší účinok samotného salbutamolu nemožno pripísať poddávkovaniu. Naopak, menej častá hyperglykémia pri salbutamole je zrozumiteľný dôsledok toho, že sa nepodávala glukóza.</p>
<h2>Čo z toho vyplýva pre prax</h2>
<p>Nasledujúce body sú redakčná interpretácia, nie závery autorov štúdie. Ak je cieľom čo najrýchlejšie znížiť koncentráciu draslíka, napríklad kým sa pripravuje urgentná dialýza, skúšanie podporuje kombináciu inzulínu s glukózou a nebulizovaného salbutamolu. Pri ľahšej hyperkaliémii alebo u pacienta s rizikom hyperglykémie zostáva rozhodnutie individuálne, lebo prídavný pokles je malý.</p>
<p>Na veci, ktoré štúdia neriešila, sa výsledok nevzťahuje: na stabilizáciu membrány kardiomyocytov pri zmenách na elektrokardiograme, na odstránenie draslíka z tela ani na prevenciu recidívy. Presun draslíka do buniek je dočasný a po jeho odznení sa koncentrácia môže opäť zvýšiť. Pri chronickej hyperkaliémii majú dôkazy iný charakter. Napríklad aktualizovaná metaanalýza 19 randomizovaných skúšaní so 4 268 pacientmi ukázala, že viazače draslíka (patiromer a cyklokremičitan sodno-zirkoničitý) oproti placebu znížili sérový draslík priemerne o 0,40 mmol/l (95 % interval spoľahlivosti 0,19 až 0,62) a približne zdvojnásobili pravdepodobnosť udržania normokaliémie. [3]</p>
<h2>Limity</h2>
<ul>
<li>Otvorený dizajn. Primárny ukazovateľ je laboratórny, preto je riziko skreslenia menšie, ale pri ďalšej liečbe a pri hlásení nežiaducich udalostí sa uplatniť mohlo.</li>
<li>Vstupná hranica draslíka sa počas skúšania znížila zo 6,0 na 5,5 mmol/l, čím sa súbor rozšíril o ľahšie prípady.</li>
<li>Primárny ukazovateľ je náhradný a krátkodobý (60 minút). Klinické výsledky štúdia nesledovala ako primárny cieľ a sekundárne ukazovatele sú exploračné.</li>
<li>Výsledky sa týkajú konkrétnych dávok a podania počas 30 minút, nie iných režimov inzulínu, glukózy alebo beta-2 agonistov.</li>
<li>Plný text a dodatkové materiály sme nemali k dispozícii, údaje o podskupinách podľa funkcie obličiek preto článok neuvádza.</li>
</ul>
<hr>
<p><em>Článok je určený zdravotníckym pracovníkom. Nenahrádza miestne protokoly liečby hyperkaliémie ani individuálne klinické rozhodnutie.</em></p>
<h2>Literatúra</h2>
<p><small><em>1. Emmanuel Montassier, Pierre-Clément Thiebaud, Delphine Douillet, Quentin Delannoy, Morgane Pere, Leslie Meresse-Prost, Tahar Chouihed, Damien Viglino, Meïssa Kare, Nicolas Marjanovic, Nicolas Peschanski, Said Laribi, Xavier Eyer, Julie Contenti, Dorian Teissandier, Patrick Rossignol, Matthieu Legrand. Acute Treatment of Hyperkalemia in the Emergency Department: A Randomized Clinical Trial. JAMA Internal Medicine. 2026, online 14. 12. 2026. <a href="https://doi.org/10.1001/jamainternmed.2026.6614" target="_blank" rel="noopener noreferrer">DOI 10.1001/jamainternmed.2026.6614</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/43185201/" target="_blank" rel="noopener noreferrer">PubMed 43185201</a>, <a href="https://jamanetwork.com/journals/jamainternalmedicine/fullarticle/2857987" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>2. Catherine M. Clase, Juan-Jesus Carrero, David H. Ellison, Morgan E. Grams, Brenda R. Hemmelgarn, Meg J. Jardine, Csaba P. Kovesdy, Gregory A. Kline, Gregor Lindner, Gregorio T. Obrador, Biff F. Palmer, Michael Cheung, David C. Wheeler, Wolfgang C. Winkelmayer, Roberto Pecoits-Filho; Conference Participants. Potassium homeostasis and management of dyskalemia in kidney diseases: conclusions from a Kidney Disease: Improving Global Outcomes (KDIGO) Controversies Conference. Kidney International. 2020, 97(1), 42-61. <a href="https://doi.org/10.1016/j.kint.2019.09.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2019.09.018</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/31706619/" target="_blank" rel="noopener noreferrer">PubMed 31706619</a>, <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253819310129" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>3. Luiza Filagrana, Juan Peres de Oliveira, Gabriela Alves Miranda Damaceno, Maria Eduarda Molinari, Ramon Hüntermann, Maitê Pires Werlang, Juliana Giorgi, Caroline de Oliveira Fischer Bacca. Safety and efficacy of potassium binders for hyperkalemia: an updated systematic review and meta-analysis of randomized controlled trials. Jornal Brasileiro de Nefrologia. 2027, 49(1), e20260012. <a href="https://doi.org/10.1590/2175-8239-JBN-2026-0012en" target="_blank" rel="noopener noreferrer">DOI 10.1590/2175-8239-JBN-2026-0012en</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/43191304/" target="_blank" rel="noopener noreferrer">PubMed 43191304</a>.</em></small></p>
<h3>Poznámka k dôkazom</h3>
<p><small><em>Údaje o skúšaní [1] pochádzajú zo štruktúrovaného abstraktu a z kľúčových bodov v zázname PubMed a PubMed Central; plný text je v PubMed Central pod embargom do decembra 2027. Konferenciu KDIGO [2] a metaanalýzu viazačov draslíka [3] sme overili podľa abstraktov v PubMed. Odstavec o praktických dôsledkoch je redakčná interpretácia.</em></small></p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=hyperkaliemia-od-odberu-po-patiromer">Hyperkaliémia od odberu krvi po rozhodnutie o liečbe patiromerom</a></li>
<li><a href="article.php?slug=cyklokremicitan-sodno-zirkonicity-akutna-hyperkaliemia-japonsko">Cyklokremičitan sodno-zirkoničitý a akútna hyperkaliémia v Japonsku: prerušený časový rad</a></li>
<li><a href="article.php?slug=hyperkaliemia-raasi-mra-viazace-draslika-sodik">Sodíková záťaž viazačov draslíka: nezamýšľaný dôsledok snahy udržať RAASi a MRA</a></li>
</ul>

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
    'log_prefix' => 'add_hyperkaliemia-salbutamol-inzulin-urgentny-prijem_article',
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
