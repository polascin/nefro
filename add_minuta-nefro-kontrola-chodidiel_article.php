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
    'title'        => 'Cukrovka a dialýza. Ako si doma skontrolovať chodidlá?',
    'slug'         => 'minuta-nefro-kontrola-chodidiel',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť odporúčaný navrchu sekcie
    'excerpt'      => 'Ak máte cukrovku a zároveň sa liečite dialýzou, pľuzgier na nohe nemusíte cítiť. Pri každodennej kontrole chodidiel vám pomôže aj obyčajné zrkadlo.',
    'content'      => <<<'HTML'
<figure><img src="img/minuta-nefro-kontrola-chodidiel-1.png" alt="Okrúhle ručné zrkadlo vedľa tyrkysových ponožiek na svetlej podložke." width="1600" height="1000" loading="lazy" decoding="async"><figcaption>Ilustračná scéna. Zrkadlo pomôže pri prezeraní chodidiel.</figcaption></figure>
<p>Cukrovka môže poškodiť nervy v nohách. Pľuzgier preto nemusíte cítiť. Ak sa zároveň liečite dialýzou, ktorá nahrádza časť funkcií obličiek, patríte medzi ľudí s vysokým rizikom problémov s nohami.</p>
<h2>Večer po vyzutí</h2>
<p>Každý deň si prezrite obe chodidlá. Nevynechajte päty ani kožu medzi prstami. Všímajte si začervenanie, opuch, ranky a pľuzgiere. Ak na chodidlá dobre nevidíte, použite zrkadlo alebo poproste o pomoc niekoho blízkeho.</p>
<h2>Kým sa obujete</h2>
<p>Prejdite rukou po vnútornej strane oboch topánok. Skontrolujte, či je podšívka hladká a či v topánke nezostal kamienok.</p>
<figure><img src="img/minuta-nefro-kontrola-chodidiel-2.png" alt="Pár tehlovočervených topánok so šnúrkami a malý kamienok na podložke." width="1600" height="1000" loading="lazy" decoding="async"><figcaption>Ilustračná scéna. Pred obutím skontrolujte aj vnútro topánok.</figcaption></figure>
<h2>Kedy sa ozvať lekárovi</h2>
<p>Ak objavíte pľuzgier alebo ranu, ozvite sa lekárovi hneď, aj keď vás nič nebolí. Nečakajte na najbližšiu plánovanú kontrolu. Domáca kontrola chodidiel nenahrádza vyšetrenie u lekára.</p>
<h2>Fiktívny príklad</h2>
<p>Predstavte si fiktívnu situáciu. Cez deň vás pri chôdzi nič nebolelo. Až večer si v zrkadle všimnete na päte pľuzgier. Hneď zavoláte lekárovi a dohodnete si vyšetrenie.</p>
<p>Otázky o svojich výsledkoch či liečbe preberte s ošetrujúcim tímom.</p>
<h2>Zdroje</h2>
<p><small><em>National Institute for Health and Care Excellence. <a href="https://www.nice.org.uk/guidance/ng19/chapter/Recommendations" target="_blank" rel="noopener noreferrer">Diabetic foot problems: prevention and management</a>.</em></small></p>
<p><small><em>Diabetes foot team, The Shrewsbury and Telford Hospital NHS Trust. <a href="https://www.sath.nhs.uk/wp-content/uploads/2025/06/Diabetes-foot-information-for-patients-on-dialysis.pdf" target="_blank" rel="noopener noreferrer">Diabetes foot information for patients on dialysis</a>.</em></small></p>
<p><small><em>Centers for Disease Control and Prevention, National Center for Chronic Disease Prevention and Health Promotion. <a href="https://www.cdc.gov/diabetes/diabetes-complications/diabetes-and-your-feet.html" target="_blank" rel="noopener noreferrer">Your Feet and Diabetes</a>.</em></small></p>
<p><small><em>National Institute of Diabetes and Digestive and Kidney Diseases. <a href="https://www.niddk.nih.gov/health-information/diabetes/overview/preventing-problems/foot-problems" target="_blank" rel="noopener noreferrer">Diabetes &amp; Foot Problems</a>.</em></small></p>
<p><small><em>National Institute of Diabetes and Digestive and Kidney Diseases. <a href="https://www.niddk.nih.gov/health-information/kidney-disease/kidney-failure/choosing-treatment" target="_blank" rel="noopener noreferrer">Choosing a Treatment for Kidney Failure</a>.</em></small></p>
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
    'log_prefix' => 'add_minuta-nefro-kontrola-chodidiel_article',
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
