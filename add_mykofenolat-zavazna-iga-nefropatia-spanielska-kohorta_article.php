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
    'title' => 'Mykofenolát mofetil pri závažnej IgA nefropatii v španielskej kohorte',
    'slug' => 'mykofenolat-zavazna-iga-nefropatia-spanielska-kohorta',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Pri nefropatii s depozitmi imunoglobulínu A (IgA nefropatii) môže pokles proteinúrie signalizovať priaznivú odpoveď.',
    'content' => <<<'HTML'
<p>Pri nefropatii s depozitmi imunoglobulínu A (IgA nefropatii) môže pokles proteinúrie signalizovať priaznivú odpoveď. Podstatné však je, s akou skupinou výsledok porovnávame a či rozdiel pretrváva aj pri hodnotení funkcie obličiek. Španielske pracovisko retrospektívne analyzovalo 64 dospelých s biopticky potvrdenou diagnózou.</p>
<figure><img src="img/mykofenolat-zavazna-iga-nefropatia-spanielska-kohorta.png" width="1920" height="1200" alt="Schematický glomerulus na podložnom sklíčku."></figure>
<p>Podpornú liečbu dostávalo 31 pacientov, kortikosteroidy bez mykofenolátu 14 a mykofenolát mofetil ako doplnkovú liečbu 19. Pacienti liečení imunosupresívami mali už pri zaradení závažnejší priebeh. Po 24 mesiacoch autori v oboch imunosupresívnych skupinách zaznamenali výraznejší pokles pomeru bielkovín ku kreatinínu v moči než pri samotnej podpornej liečbe. V skupine s mykofenolátom ustupovala aj hematúria.</p>
<p>Výber liečby podľa závažnosti a súbežná imunosupresia sťažujú odhad samostatného účinku mykofenolátu. V randomizovanej štúdii u pacientov s progresívnou IgA nefropatiou bol pri pridaní mykofenolátu kombinovaný klinický ukazovateľ menej častý. Prenositeľnosť výsledkov medzi populáciami závisí od kritérií zaradenia, východiskového rizika aj sprievodnej liečby.</p>
<hr><p><small><em>Efrain Tatis, Sara Nuñez-Delgado, Federico Yandian, Juan León Román, Marina López, Sheila Bermejo, Irene Agraz, Natalia Ramos, María Alejandra Gabaldón, Laia Sans, Tiffany Alvarez, Ehimy Suárez Barajas, Oriol Bestard, María José Soler. Mycophenolate Add-on Therapy Is Effective in Severe IgA Nephropathy. Kidney360. 2026;  . <a href="https://pubmed.ncbi.nlm.nih.gov/43050275/">PubMed</a> · <a href="https://doi.org/10.34067/KID.0000001443">Vydavateľ, DOI 10.34067/KID.0000001443</a></em></small></p><p><small><em>Fan Fan Hou, Di Xie, Jun Wang, Xin Xu, Xiaobing Yang, Jun Ai, Sheng Nie, Min Liang, Guobao Wang, Nan Jia, MAIN Trial Investigators. Effectiveness of Mycophenolate Mofetil Among Patients With Progressive IgA Nephropathy: A Randomized Clinical Trial. JAMA Netw Open. 2023; 6 e2254054. <a href="https://pubmed.ncbi.nlm.nih.gov/36745456/">PubMed</a> · <a href="https://doi.org/10.1001/jamanetworkopen.2022.54054">Vydavateľ, DOI 10.1001/jamanetworkopen.2022.54054</a></em></small></p>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'mykofenolat-zavazna-iga-nefropatia-spanielska-kohorta',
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
