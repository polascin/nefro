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
    'title'        => 'Ako zohriať roztok na peritoneálnu dialýzu?',
    'slug'         => 'minuta-nefro-ohrev-dialyzacneho-roztoku',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť odporúčaný navrchu sekcie
    'excerpt'      => 'Pred ručnou výmenou zohrejte vak v ochrannom obale. Použite ohrievač na dialyzačné vaky. Vak nezohrievajte v mikrovlnnej rúre ani vo vode.',
    'content'      => <<<'HTML'
<figure><img src="img/minuta-nefro-ohrev-dialyzacneho-roztoku-1.png" alt="Vak s dialyzačným roztokom v priehľadnom ochrannom obale leží na ohrievacej platni." width="1600" height="1000" loading="lazy" decoding="async"><figcaption>Ilustračná scéna. Vak zostáva počas ohrevu v ochrannom obale.</figcaption></figure>
<p>Pri peritoneálnej dialýze si cez hadičku napúšťate do brušnej dutiny dialyzačný roztok. Keď roztok pred ručnou výmenou zohrejete, napúšťanie môže byť príjemnejšie.</p>
<h2>Kedy odstrániť ochranný obal?</h2>
<p>Pri ohreve sa riaďte návodom k vášmu ohrievaču. Ak používate ohrievaciu platňu na dialyzačné vaky, položte na ňu vak aj s vonkajším ochranným obalom. Obal odstráňte až po zohriatí, tesne pred použitím vaku.</p>
<figure><img src="img/minuta-nefro-ohrev-dialyzacneho-roztoku-2.png" alt="Symbol zákazu na obrázku mikrovlnnej rúry." width="1600" height="1000" loading="lazy" decoding="async"><figcaption>Ilustračná scéna. Mikrovlnnú rúru na ohrev dialyzačného roztoku nepoužívajte.</figcaption></figure>
<h2>Prečo nie v mikrovlnnej rúre?</h2>
<p>V mikrovlnnej rúre sa roztok môže zohriať nerovnomerne. Časť roztoku tak môže byť príliš horúca. Vak nezohrievajte ani na radiátore, ani vo vode.</p>
<h2>Ak ohrievač nefunguje</h2>
<p>Zavolajte sestre v dialyzačnom stredisku. Povedzte jej, aký roztok používate a kedy máte najbližšiu výmenu. Dohodnite sa s ňou, ako postupovať. Článok nenahrádza vyšetrenie u lekára.</p>
<h2>Fiktívny príklad</h2>
<p>Fiktívny príklad. Pri príprave na večernú výmenu si všimnete, že platňa zostala studená. Zavoláte do strediska a spýtate sa, ako máte roztok bezpečne zohriať.</p>
<p>Otázky o svojich výsledkoch či liečbe preberte s ošetrujúcim tímom.</p>
<h2>Zdroje</h2>
<p><small><em>Jayne Woodhouse. <a href="https://www.ouh.nhs.uk/media/yemkprr3/104185pd.pdf" target="_blank" rel="noopener noreferrer">My Peritoneal Dialysis (PD) Therapy Guide</a>.</em></small></p>
<p><small><em>Nikki Harrison. <a href="https://www.hey.nhs.uk/patient-leaflet/peritoneal-dialysis-information-booklet/" target="_blank" rel="noopener noreferrer">Peritoneal Dialysis Information Booklet</a>.</em></small></p>
<p><small><em>Vantive Belgium SRL. <a href="https://www.sukl.sk/document/download?dok_id=841320&amp;dok_sec=6df279da5de0cc5e0c967490b8cb500e" target="_blank" rel="noopener noreferrer">EXTRANEAL. Súhrn charakteristických vlastností lieku</a>.</em></small></p>
<p><small><em>Fresenius Medical Care Deutschland GmbH. <a href="https://www.sukl.sk/document/download?dok_id=867108&amp;dok_sec=0ac15183f2eaa77ee7766fd69a9d347c" target="_blank" rel="noopener noreferrer">balance. Súhrn charakteristických vlastností lieku</a>.</em></small></p>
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
    'log_prefix' => 'add_minuta-nefro-ohrev-dialyzacneho-roztoku_article',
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
