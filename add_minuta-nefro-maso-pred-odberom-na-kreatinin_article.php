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
    'title'        => 'Prečo pred odberom krvi na kreatinín vynechať mäso?',
    'slug'         => 'minuta-nefro-maso-pred-odberom-na-kreatinin',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť odporúčaný navrchu sekcie
    'excerpt'      => 'Pečené mäso môže dočasne zvýšiť hladinu kreatinínu v krvi. Ako si naplánovať večeru pred ranným odberom? Treba prísť nalačno?',
    'content'      => <<<'HTML'
<figure><img src="img/minuta-nefro-maso-pred-odberom-na-kreatinin-1.png" alt="Plátky pečeného mäsa so šalátom, paradajkami a vetvičkou rozmarínu na tanieri." width="1600" height="1000" loading="lazy" decoding="async"><figcaption>Ilustračná scéna. Pečené mäso môže dočasne zvýšiť hladinu kreatinínu v krvi.</figcaption></figure>
<p>Kreatinín je odpadová látka, ktorú obličky odstraňujú z krvi. Podľa jeho hladiny lekár odhaduje, ako dobre vám obličky filtrujú krv.</p>
<h2>Ako môže mäso ovplyvniť výsledok?</h2>
<p>Pri tepelnej úprave mäsa vzniká kreatinín. Časť z neho sa po jedle vstrebáva do krvi. Hladina kreatinínu môže na krátky čas stúpnuť. Výsledok potom môže vyvolať dojem, že vaše obličky pracujú horšie, ako je to v skutočnosti.</p>
<h2>Kedy naposledy jesť mäso?</h2>
<p>Britské odporúčania pre dospelých uvádzajú, že počas 12 hodín pred takýmto plánovaným odberom krvi by ste nemali jesť žiadne mäso.</p>
<figure><img src="img/minuta-nefro-maso-pred-odberom-na-kreatinin-2.png" alt="Hodiny ukazujú sedem hodín. Vedľa nich sú v stojane tri odberové skúmavky." width="1600" height="1000" loading="lazy" decoding="async"><figcaption>Ilustračná scéna. Pri odbere o siedmej ráno vynechajte mäso už od siedmej večer predchádzajúceho dňa.</figcaption></figure>
<h2>Treba prísť aj nalačno?</h2>
<p>Vynechať mäso ešte neznamená, že musíte vynechať aj raňajky. V ambulancii sa vopred opýtajte, či máte prísť nalačno, teda bez jedla. Ak ste pred odberom jedli mäso, povedzte sestre, kedy ste ho jedli.</p>
<h2>Fiktívny príklad</h2>
<p>Vo fiktívnom príklade má pán Ján odber v utorok o siedmej ráno. V pondelok od siedmej večer už mäso neje. O ôsmej večer si dá bezmäsité jedlo.</p>
<p>Otázky o svojich výsledkoch či liečbe preberte s ošetrujúcim tímom.</p>
<h2>Zdroje</h2>
<p><small><em>National Institute for Health and Care Excellence. <a href="https://www.nice.org.uk/guidance/ng203/chapter/Recommendations#ng203-1_1_4" target="_blank" rel="noopener noreferrer">Chronic kidney disease: assessment and management (NG203). Recommendations, 1.1.4</a>.</em></small></p>
<p><small><em>Sunil Nair, Sarah V. O’Brien, Katharine Hayden, Bhavna Pandya, Paulo J.G. Lisboa, Kevin J. Hardy, John P.H. Wilding. <a href="https://pubmed.ncbi.nlm.nih.gov/24062331/" target="_blank" rel="noopener noreferrer">Effect of a cooked meat meal on serum creatinine and estimated glomerular filtration rate in diabetes-related kidney disease. Diabetes Care. 2014, 37(2), 483 až 487. DOI 10.2337/dc13-1770</a>.</em></small></p>
<p><small><em>National Kidney Foundation. <a href="https://www.kidney.org/kidney-topics/creatinine" target="_blank" rel="noopener noreferrer">Creatinine</a>.</em></small></p>
<p><small><em>National Library of Medicine (MedlinePlus). <a href="https://medlineplus.gov/lab-tests/how-to-prepare-for-a-lab-test/" target="_blank" rel="noopener noreferrer">How to Prepare for a Lab Test</a>.</em></small></p>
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
    'log_prefix' => 'add_minuta-nefro-maso-pred-odberom-na-kreatinin_article',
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
