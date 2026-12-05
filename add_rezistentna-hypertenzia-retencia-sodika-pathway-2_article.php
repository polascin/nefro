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
    'title' => 'Rezistentná hypertenzia a retencia sodíka v štúdii PATHWAY-2',
    'slug' => 'rezistentna-hypertenzia-retencia-sodika-pathway-2',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Pri pretrvávajúcej hypertenzii napriek kombinácii liekov záleží na tom, či vysoké hodnoty pretrvávajú aj mimo ambulancie a či pacient liečbu skutočne dostáva v predpísanom rozsahu.',
    'content' => <<<'HTML'
<p>Pri pretrvávajúcej hypertenzii napriek kombinácii liekov záleží na tom, či vysoké hodnoty pretrvávajú aj mimo ambulancie a či pacient liečbu skutočne dostáva v predpísanom rozsahu. Práve meranie tlaku doma bolo súčasťou výberu pacientov aj hodnotenia odpovede v randomizovanej skríženej štúdii PATHWAY-2.</p>
<figure><img src="img/rezistentna-hypertenzia-retencia-sodika-pathway-2.png" width="1920" height="1200" alt="Manžeta tlakomeru pripojená k analógovému manometru."></figure>
<p>Do jej mechanistických podštúdií sa zapojilo 269 pacientov. Nižšia východisková aktivita renínového systému a vyšší pomer aldosterónu k renínu súviseli s výraznejším poklesom systolického tlaku pri spironolaktóne. Pri tejto liečbe poklesol aj ukazovateľ množstva tekutiny v hrudníku. Výsledky podporujú predstavu, že k rezistentnej hypertenzii v tejto populácii často prispieva retencia sodíka.</p>
<p>Vzťah medzi koncentráciou renínu a odpoveďou na liečbu nevysvetľoval všetky rozdiely medzi pacientmi. Samotná odpoveď na spironolaktón preto nestačí na stanovenie diagnózy primárneho aldosteronizmu. Námet priniesla sponzorovaná diskusia ReachMD. Podkladom uvedených výsledkov sú pôvodné publikácie skúšajúcich.</p>
<hr><p><small><em>Bryan Williams, Thomas M MacDonald, Steve V Morant, David J Webb, Peter Sever, Gordon T McInnes, Ian Ford, J Kennedy Cruickshank, Mark J Caulfield, Sandosh Padmanabhan, Isla S Mackenzie, Jackie Salsbury, Morris J Brown, British Hypertension Society programme of Prevention And Treatment of Hypertension With Algorithm based Therapy (PATHWAY) Study Group. Endocrine and haemodynamic changes in resistant hypertension, and blood pressure responses to spironolactone or amiloride: the PATHWAY-2 mechanisms substudies. Lancet Diabetes Endocrinol. 2018; 6 464-475. <a href="https://pubmed.ncbi.nlm.nih.gov/29655877/">PubMed</a> · <a href="https://doi.org/10.1016/S2213-8587(18)30071-8">Vydavateľ, DOI 10.1016/S2213-8587(18)30071-8</a></em></small></p><p><small><em>Bryan Williams, Thomas M MacDonald, Steve Morant, David J Webb, Peter Sever, Gordon McInnes, Ian Ford, J Kennedy Cruickshank, Mark J Caulfield, Jackie Salsbury, Isla Mackenzie, Sandosh Padmanabhan, Morris J Brown, British Hypertension Society&#x27;s PATHWAY Studies Group. Spironolactone versus placebo, bisoprolol, and doxazosin to determine the optimal treatment for drug-resistant hypertension (PATHWAY-2): a randomised, double-blind, crossover trial. Lancet. 2015; 386 2059-2068. <a href="https://pubmed.ncbi.nlm.nih.gov/26414968/">PubMed</a> · <a href="https://doi.org/10.1016/S0140-6736(15)00257-3">Vydavateľ, DOI 10.1016/S0140-6736(15)00257-3</a></em></small></p>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'rezistentna-hypertenzia-retencia-sodika-pathway-2',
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
