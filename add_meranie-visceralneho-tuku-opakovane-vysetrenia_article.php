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
    'title' => 'Meranie viscerálneho tuku pri opakovaných vyšetreniach',
    'slug' => 'meranie-visceralneho-tuku-opakovane-vysetrenia',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Dve metódy môžu pacientov pri jednorazovom vyšetrení zoradiť podobne a pritom rozdielne odhadnúť zmenu počas liečby.',
    'content' => <<<'HTML'
<p>Dve metódy môžu pacientov pri jednorazovom vyšetrení zoradiť podobne a pritom rozdielne odhadnúť zmenu počas liečby. Tento rozdiel ukazuje porovnanie dvojenergiovej röntgenovej absorpciometrie (DXA) s počítačovou tomografiou (CT) pri meraní plochy viscerálneho tukového tkaniva.</p>
<figure><img src="img/meranie-visceralneho-tuku-opakovane-vysetrenia.png" width="1920" height="1200" alt="Schematický priečny rez trupom s vrstvou tukového tkaniva."></figure>
<p>Súbor zahŕňal 66 žien pred menopauzou. Na začiatku štúdie bol odhad plochy viscerálneho tuku pri DXA v priemere o 31 cm² vyšší než pri CT. Východiskové hodnoty oboch metód navzájom silno korelovali. Zmeny namerané počas 20 týždňov však medzi metódami nekorelovali. Korekčná rovnica zmenšila východiskový rozdiel, hodnotenie zmien v čase nezlepšila.</p>
<p>Výsledok sa týka konkrétneho telesného kompartmentu a konkrétnej populácie. Nepopisuje spoľahlivosť všetkých meraní tukovej alebo svalovej hmoty a neposkytuje validačné údaje pre dialyzovaných pacientov. Pri interpretácii opakovaného vyšetrenia treba uviesť metódu, meranú veličinu aj podmienky merania.</p>
<hr><p><small><em>A A Olenick, E L Melanson, P Shanbhag, M H Mahi, W M Kohrt. Comparison of DXA- and CT-based measurements of abdominal visceral adipose tissue in premenopausal women. J Clin Densitom. 2026; 29 101753. <a href="https://pubmed.ncbi.nlm.nih.gov/42913271/">PubMed</a> · <a href="https://doi.org/10.1016/j.jocd.2026.101753">Vydavateľ, DOI 10.1016/j.jocd.2026.101753</a></em></small></p><p><small><em>Clifton J Holmes, Susan B Racette. The Utility of Body Composition Assessment in Nutrition and Clinical Practice: An Overview of Current Methodology. Nutrients. 2021; 13 . <a href="https://pubmed.ncbi.nlm.nih.gov/34444653/">PubMed</a> · <a href="https://doi.org/10.3390/nu13082493">Vydavateľ, DOI 10.3390/nu13082493</a></em></small></p><p><small><em>T Alp Ikizler, Jerrilynn D Burrowes, Laura D Byham-Gray, Katrina L Campbell, Juan-Jesus Carrero, Winnie Chan, Denis Fouque, Allon N Friedman, Sana Ghaddar, D Jordi Goldstein-Fuchs, George A Kaysen, Joel D Kopple, Daniel Teta, Angela Yee-Moon Wang, Lilian Cuppari. KDOQI Clinical Practice Guideline for Nutrition in CKD: 2020 Update. Am J Kidney Dis. 2020; 76 S1-S107. <a href="https://pubmed.ncbi.nlm.nih.gov/32829751/">PubMed</a> · <a href="https://doi.org/10.1053/j.ajkd.2020.05.006">Vydavateľ, DOI 10.1053/j.ajkd.2020.05.006</a></em></small></p>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'meranie-visceralneho-tuku-opakovane-vysetrenia',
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
