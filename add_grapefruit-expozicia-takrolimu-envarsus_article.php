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
    'title' => 'Grapefruitová šťava zvyšuje expozíciu takrolimu aj pri liekovej forme Envarsus',
    'slug' => 'grapefruit-expozicia-takrolimu-envarsus',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'V randomizovanej skríženej štúdii absolvovalo 11 dospelých príjemcov obličky dve farmakokinetické vyšetrenia pri stabilnej dávke takrolimu.',
    'content' => <<<'HTML'
<p>V randomizovanej skríženej štúdii absolvovalo 11 dospelých príjemcov obličky dve farmakokinetické vyšetrenia pri stabilnej dávke takrolimu. Pri jednom zapili tabletu vodou, pri druhom štandardizovanou grapefruitovou šťavou. Poradie určil náhodný výber. Každý účastník tak slúžil ako vlastná kontrola.</p>
<figure><img src="img/grapefruit-expozicia-takrolimu-envarsus.png" width="1920" height="1200" alt="Rez grapefruitom s ružovou dužinou."></figure>
<p>Pri grapefruitovej šťave bola plocha pod krivkou koncentrácie takrolimu počas 24 hodín vyššia o 28 %. Maximálna koncentrácia stúpla výraznejšie. Pomer geometrických priemerov dosiahol 1,73 (90 % interval spoľahlivosti 1,46 až 2,00). Tento údaj opisuje vrchol koncentrácie po podaní dávky. Nemožno ho preniesť na koncentráciu pred nasledujúcou dávkou ani použiť na výpočet individuálnej úpravy dávkovania.</p>
<p>Predĺžené uvoľňovanie teda interakcii nezabránilo. Štúdia merala expozíciu lieku po jednorazovom podaní šťavy. Bezpečné množstvo grapefruitu ani pravdepodobnosť nefrotoxicity z nej nemožno odvodiť.</p><p>V súhrnoch charakteristických vlastností liekov Envarsus aj Advagraf sa pri liečbe odporúča vyhýbať grapefruitu a jeho šťave. Uvedené farmakokinetické údaje sa vzťahujú na Envarsus.</p><p><a href="https://www.ema.europa.eu/en/documents/product-information/envarsus-epar-product-information_en.pdf">EMA, Envarsus</a> · <a href="https://www.ema.europa.eu/sk/documents/product-information/advagraf-epar-product-information_sk.pdf">EMA, Advagraf</a></p><hr><p><small><em>Adekunle Alabi, Janice S Kerr, Mita Shah, Adnan Khan, Joseph D Ma, Raymond T Suhandynata, Jeremiah D Momper, Shirley M Tsunoda. Assessment of the Intestinal CYP3A Contribution to Drug Interactions with Extended-Release Tacrolimus (LCPT) Using Grapefruit Juice. Clin Pharmacol Drug Dev. 2026. <a href="https://pubmed.ncbi.nlm.nih.gov/41549771/">PubMed</a> · <a href="https://doi.org/10.1002/cpdd.70016">Vydavateľ, DOI 10.1002/cpdd.70016</a></em></small></p>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'grapefruit-expozicia-takrolimu-envarsus',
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
