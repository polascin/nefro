<?php
/**
 * add_TEMPLATE_popular_article.php
 * ════════════════════════════════════════════════════════════════════════════
 * ŠABLÓNA pre POPULARIZAČNÝ článok (sekcia „Pre pacientov“ → populars.php).
 * Určené pre poučených pacientov a verejnosť — jednoduchý jazyk, obrázky.
 *
 * Postup:
 *   1. Skopíruj tento súbor ako  add_<slug>_article.php
 *   2. Vyplň všetky sekcie označené  ← VYPLNIŤ
 *   3. Obrázky nahraj do priečinka  img/  (commitni ich tiež)
 *   4. git add + git commit  →  deploy hook automaticky nahrá súbory na server
 *   5. Spusti cez SSH:
 *      ssh -i "$HOME/.ssh/nefro_deploy" -p 26650 \
 *          uid58858@shell.r1.websupport.sk \
 *          "php /data/8/6/868f981d-e598-4e71-b7f5-246f2e180cef/polascin.net/sub/nefro/add_<slug>_article.php"
 * ════════════════════════════════════════════════════════════════════════════
 *
 * PRAVIDLÁ PRE POPULARIZAČNÝ OBSAH:
 *   • Jazyk    – jednoduchý, priateľský, bez odborného žargónu. Skratky (CKD, eGFR)
 *                vždy raz vysvetli ľudskou rečou. Krátke vety, „vykajte“ čitateľovi.
 *   • title    – čistý text, bez HTML; zrozumiteľný aj laikovi
 *   • slug     – len [a-z0-9-], max 80 znakov, unikátny. Diakritika → ASCII.
 *   • excerpt  – 1–2 vety, čo sa čitateľ dozvie; zobrazí sa na karte v sekcii
 *   • content  – HTML; NEZAČÍNAJ <h2> zhodným s titulom (duplikát)
 *                Obrázok → <figure><img src="img/<súbor>.png" alt="popis" loading="lazy">
 *                          <figcaption>Popis obrázka</figcaption></figure>
 *                PRVÝ <img> v obsahu sa automaticky použije ako náhľad karty.
 *                Vždy vyplň zmysluplný alt text (prístupnosť + SEO).
 *                Nadpisy sekcií → <h2>; zoznam → <ul>/<ol> + <li>
 *                Tabuľka → <th scope="col"> v <thead>, <th scope="row"> v <tbody>;
 *                          CELÚ <table> obaľ do
 *                          <div class="table-responsive" role="region"
 *                               aria-label="…" tabindex="0">
 *                          (bez wrapperu široká tabuľka rozbije mobil)
 *   • category – 'popularne' (nastavené automaticky nižšie — needituj)
 *   • is_top   – 0 = bežný, 1 = odporúčaný (zobrazí sa s odznakom navrchu sekcie)
 *   • author   – autor projektu (predvolene 'MUDr. Ľubomír Polaščín').
 *
 *   ⚠ PÔVODNÍ AUTORI ZDROJA (widget „Zúčastnení autori“ + filter ?autor=):
 *      Pole `author` je VŽDY len autor projektu, preto sa pôvodní autori
 *      zdrojového článku k autorom NEpridajú automaticky. Ak je článok
 *      slovenským spracovaním KONKRÉTNEHO zdrojového článku, doplň jeho
 *      pôvodných autorov do  source_authors.php  (mapa slug → [mená]) — tá je
 *      autoritatívna a zobrazí ich vo widgete aj vo filtri. Mená len z otvorených
 *      bibliografických API (Crossref/PubMed) či verejných správ — NIE z paywallu.
 *      Bez mapy funguje len fallback: prvý autor z presnej značky „Zdroj:“ v obsahu.
 */

// Ochrana – len admin alebo CLI
if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať popularizačný článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

// ── Dáta článku ───────────────────────────────────────────────────────────────

$articles = [];

$articles[] = [
    'title'        => 'Čo ukáže test PET pri peritoneálnej dialýze?',
    'slug'         => 'minuta-nefro-test-pet-pri-peritonealnej-dialyze',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť odporúčaný navrchu sekcie
    'excerpt'      => 'Test PET pri peritoneálnej dialýze hodnotí prestup odpadových látok aj to, koľko vody sa počas vyšetrenia odstráni.',
    'content'      => <<<'HTML'
<figure><img src="img/minuta-nefro-test-pet-pri-peritonealnej-dialyze-1.png" alt="Kreslo pri okne a vak s dialyzačným roztokom zavesený na stojane." width="1600" height="1000" loading="lazy" decoding="async"><figcaption>Ilustračná scéna. Vak s dialyzačným roztokom pri kresle.</figcaption></figure>
<p>Pri peritoneálnej dialýze sa odpadové látky a prebytočná voda presúvajú z krvi do roztoku v brušnej dutine. Prestup umožňuje pobrušnica, tenká blana, ktorá vystiela brušnú dutinu.</p>
<h2>Čo sa meria</h2>
<p>Peritoneálny ekvilibračný test (PET) ukáže, ako rýchlo odpadové látky prechádzajú z krvi do dialyzačného roztoku. Ukáže aj to, koľko vody sa počas testu odstráni.</p>
<h2>Ako prebieha test</h2>
<p>Pri štandardnom teste zostane roztok v brušnej dutine štyri hodiny. Zdravotníci odoberú vzorky roztoku a krvi. V laboratóriu porovnajú hladinu kreatinínu, jednej z odpadových látok, v roztoku a v krvi.</p>
<figure><img src="img/minuta-nefro-test-pet-pri-peritonealnej-dialyze-2.png" alt="Na podnose sú hodiny a tri uzavreté skúmavky so svetlou tekutinou." width="1600" height="1000" loading="lazy" decoding="async"><figcaption>Ilustračná scéna. Hodiny pripomínajú presné načasovanie odberu vzoriek.</figcaption></figure>
<h2>Ako sa využije výsledok</h2>
<p>Výsledok pomáha dialyzačnému tímu zvoliť, ako dlho má roztok pri liečbe zostať v brušnej dutine. Ak vás čaká test, opýtajte sa tímu, ako sa pripraviť. Dĺžku pôsobenia roztoku meňte iba po dohode s tímom.</p>
<h2>Fiktívny príklad</h2>
<p>Vo fiktívnom príklade PET ukáže, že odpadové látky prechádzajú cez pobrušnicu rýchlo. Dialyzačný tím podľa výsledku a ďalších vyšetrení zváži, či by skoršia výmena roztoku s glukózou pomohla odstrániť viac vody.</p>
<p>Otázky o svojich výsledkoch či liečbe preberte s ošetrujúcim tímom.</p>
<h2>Zdroje</h2>
<p><small><em>Johann Morelle, Joanna Stachowska-Pietka, Carl Öberg, Liliana Gadola, Vincenzo La Milia, Zanzhe Yu, Mark Lambie, Rajnish Mehrotra, Javier de Arteaga, Simon Davies. <a href="https://journals.sagepub.com/doi/full/10.1177/0896860820982218" target="_blank" rel="noopener noreferrer">ISPD recommendations for the evaluation of peritoneal membrane dysfunction in adults: Classification, measurement, interpretation and rationale for intervention</a>.</em></small></p>
<p><small><em>Graham Woodrow, Stanley L. Fan, Christopher Reid, Jeannette Denning, Andrew Neil Pyrah. <a href="https://link.springer.com/article/10.1186/s12882-017-0687-2" target="_blank" rel="noopener noreferrer">Renal Association Clinical Practice Guideline on peritoneal dialysis in adults and children</a>.</em></small></p>
<p><small><em>National Institute of Diabetes and Digestive and Kidney Diseases. <a href="https://www.niddk.nih.gov/health-information/kidney-disease/kidney-failure/peritoneal-dialysis" target="_blank" rel="noopener noreferrer">Peritoneal Dialysis</a>.</em></small></p>
<p><small><em>Eastern Pathology Alliance. <a href="https://www.easternpathologyalliance.nhs.uk/tests/peritoneal-equilibration-test-pet-test-dft/" target="_blank" rel="noopener noreferrer">Peritoneal equilibration test (PET test) (DFT)</a>.</em></small></p>
HTML,
];

// ── Vkladanie do databázy ──────────────────────────────────────────────────────

// POZOR: každý vložený článok zaradí samostatné avízo pre KAŽDÉHO odberateľa.
// Pri dávke N článkov to znamená N × počet odberateľov e-mailov naraz
// (2026-09-09: 12 článkov = 144 e-mailov). Preto je predvolená hodnota `false`.
// Na `true` prepni vedome — pri jednom článku, ktorý má ísť do newslettera.
$result = upsertArticles($pdo, $articles, 'popularne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_minuta-nefro-test-pet-pri-peritonealnej-dialyze_article',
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
    echo "Migrácia popularizačného článku: " . $articles[0]['title'] . "\n";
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
      <title>Migrácia popularizačného článku</title>
      <link rel="stylesheet" href="index.css?v=20260509-1&cb=<?= filemtime('index.css') ?>">
    </head>
    <body>
      <main class="container pt-60 pb-60">
        <div class="auth-container">
          <h2>Migrácia popularizačného článku</h2>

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
            <a href="populars.php" class="btn-primary">← Späť na sekciu Pre pacientov</a>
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
