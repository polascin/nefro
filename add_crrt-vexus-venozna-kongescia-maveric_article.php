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
    'title'        => 'Vývoj venóznej kongescie počas kontinuálnej náhrady funkcie obličiek v štúdii MAVERIC',
    'slug'         => 'crrt-vexus-venozna-kongescia-maveric',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'V pilotnej štúdii MAVERIC sa venózna kongescia počas prvých 48 hodín kontinuálnej náhrady funkcie obličiek celkovo zmiernila. U 11 zo 47 pacientov pretrvávala alebo sa zhoršila.',
    'content'      => <<<'HTML'
<p>V pilotnej štúdii MAVERIC sa počas prvých 48 hodín kontinuálnej náhrady funkcie obličiek (CRRT, z anglického <em>continuous renal replacement therapy</em>) zmiernili ultrazvukové známky venóznej kongescie v súbore ako celku. U 11 zo 47 pacientov však kongescia podľa ultrazvukového skóre VExUS (Venous Excess Ultrasound Score) pretrvávala alebo sa zhoršila. Účinnosť úpravy ultrafiltrácie podľa skóre štúdia nehodnotila.</p>
<figure>
<img src="img/crrt-vexus-venozna-kongescia-maveric.png" alt="Dva zväzky tyrkysových vĺn na tmavom pozadí odkazujú na opakované ultrazvukové merania prúdenia krvi v žilách." width="1600" height="1000">
<figcaption>Abstraktná ilustrácia opakovaných ultrazvukových meraní.</figcaption>
</figure>
<h2>Čo autori merali</h2>
<p>VExUS spája ultrazvukové meranie priemeru dolnej dutej žily s dopplerovským hodnotením prietoku v pečeňových žilách, portálnej žile a vnútroobličkových žilách. Pôvodné skóre vzniklo dodatočnou analýzou údajov zo štúdie u pacientov po kardiochirurgickom výkone.</p>
<p>Do prospektívnej observačnej štúdie v jednom centre zaradili dospelých s akútnym poškodením obličiek, ktorí podstúpili CRRT. Skóre stanovili pred začatím liečby a po 24 a 48 hodinách. Autori vopred určili tri vzorce vývoja kongescie. Podľa nameraných hodnôt do nich zaradili pacientov a porovnali medzi skupinami rýchlosť čistej ultrafiltrácie a kumulatívnu bilanciu tekutín.</p>
<h2>Výsledky</h2>
<p>Počas prvých 48 hodín klesli stupne VExUS v súbore ako celku (p = 0,0048).</p>
<ul>
<li>Stupeň kongescie zostával nízky: 21 pacientov (45 %).</li>
<li>Kongescia ustupovala: 15 pacientov (32 %).</li>
<li>Kongescia pretrvávala alebo sa zhoršovala: 11 pacientov (23 %).</li>
</ul>
<p>Skupina s ustupujúcou kongesciou mala najvyššiu rýchlosť čistej ultrafiltrácie, 1,35 (0,85 až 1,66) ml/kg/h, a najvýraznejšie zápornú kumulatívnu bilanciu tekutín, -36,7 (-74,6 až -21,1) ml/kg. Pri celkovom porovnaní troch skupín bolo p = 0,003 pre rýchlosť čistej ultrafiltrácie a p &lt; 0,001 pre kumulatívnu bilanciu.</p>
<h2>Klinická interpretácia a hranice dôkazu</h2>
<p>Rýchlosť čistej ultrafiltrácie opisuje, koľko tekutiny odoberá prístroj za jednotku času. Kumulatívna bilancia zahŕňa aj príjem tekutín a ostatné straty. Podľa autorov by pretrvávajúca kongescia pri opakovanom meraní VExUS mohla byť podnetom na nové posúdenie postupu odstraňovania tekutín. Klinický prínos takéhoto využitia VExUS si vyžaduje overenie v intervenčnej štúdii.</p>
<p>Malý súbor z jedného centra a observačný dizajn obmedzujú prenos výsledkov. Zistená súvislosť neurčuje, či vyššia rýchlosť ultrafiltrácie spôsobila ústup kongescie, alebo či pacienti, ktorých stav umožnil vyšší odber tekutín, mali zároveň priaznivejší vývoj. Práca neposkytuje podklad na výber cieľovej rýchlosti ani dôkaz o lepšom zotavení funkcie obličiek.</p>
<h2>Zdroje</h2>
<p><small><em>Louis Calvel, Paul Bousquet, Vincent Pey, Camille Aitout, Thierry Seguin, Stein Silva, Fanny Vardon, Vincent Minville, François Labaste. Monitoring of Venous Excess Ultrasound Score (VExUS) During Continuous Renal Replacement Therapy in the ICU: the MAVERIC pilot study. Anaesthesia Critical Care and Pain Medicine. Zverejnené online 16. novembra 2026. Článok 101994. <a href="https://doi.org/10.1016/j.accpm.2026.101994" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.accpm.2026.101994</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/43039075/" target="_blank" rel="noopener noreferrer">PMID 43039075</a>, <a href="https://www.sciencedirect.com/science/article/pii/S2352556826002523" target="_blank" rel="noopener noreferrer">ScienceDirect</a>.</em></small></p>
<p><small><em>William Beaubien-Souligny, Philippe Rola, Korbin Haycock, Josée Bouchard, Yoan Lamarche, Rory Spiegel, André Y. Denault. Quantifying systemic congestion with Point-Of-Care ultrasound: development of the venous excess ultrasound grading system. The Ultrasound Journal. 2020, 12(1), článok 16. <a href="https://doi.org/10.1186/s13089-020-00163-w" target="_blank" rel="noopener noreferrer">DOI 10.1186/s13089-020-00163-w</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/32270297/" target="_blank" rel="noopener noreferrer">PMID 32270297</a>.</em></small></p>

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
    'log_prefix' => 'add_crrt-vexus-venozna-kongescia-maveric_article',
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
