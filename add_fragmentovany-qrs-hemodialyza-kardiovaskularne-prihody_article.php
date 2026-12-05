<?php

// Ochrana pre správcu alebo spustenie z príkazového riadka
if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

// Dáta článku

$articles = [[
    'title' => 'Fragmentovaný komplex QRS a kardiovaskulárne príhody pri hemodialýze',
    'slug' => 'fragmentovany-qrs-hemodialyza-kardiovaskularne-prihody',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'V retrospektívnej kohorte sa fragmentácia komplexu QRS na vstupnom elektrokardiograme spájala s kardiovaskulárnymi príhodami. Odhad vzťahu k celkovej úmrtnosti zostal nepresný.',
    'content' => <<<'HTML'
<p>V jednom centre vyhodnotili vstupný dvanásťzvodový elektrokardiogram u 101 pacientov, ktorí začali hemodialýzu. Fragmentovaný komplex QRS malo 28 z nich. V tejto skupine bola už na začiatku častejšia ischemická choroba srdca a nižšia ejekčná frakcia ľavej komory. Staršia práca Dasa a spolupracovníkov skúmala fragmentáciu QRS ako znak jazvy myokardu u pacientov s koronárnou chorobou. Samotný elektrokardiografický nález však neurčuje rozsah fibrózy u dialyzovaného pacienta. [<a href="#zdroj-1">1</a>, <a href="#zdroj-2">2</a>]</p>

<figure class="article-figure"><img src="img/fragmentovany-qrs-hemodialyza-kardiovaskularne-prihody.webp" width="1584" height="990" alt="Elektrokardiograf s pripravenými zvodovými káblami na dialyzačnom pracovisku." loading="lazy" decoding="async"></figure>

<h2>Aký veľký bol rozdiel</h2>

<p>Kardiovaskulárnu príhodu zaznamenali u 75,0 % pacientov s fragmentovaným QRS a u 30,1 % bez tohto nálezu. Po zohľadnení vybraných klinických premenných bol pomer šancí 10,9 (95 % interval spoľahlivosti 2,33 až 50,6). Ide o pomer šancí pri častom výsledku, takže jeho číselnú hodnotu nemožno čítať ako násobok rizika. Široký interval ukazuje, že veľkosť asociácie je neistá. [<a href="#zdroj-1">1</a>]</p>

<p>Pri celkovej úmrtnosti bol pomer rizík po úprave na vek a pohlavie 1,14 (0,54 až 2,44). Jednocentrový retrospektívny súbor nedokáže určiť, či zohľadnenie fragmentácie QRS zlepší prognostický odhad nad rámec bežného kardiologického vyšetrenia ani či zmena postupu podľa tohto nálezu prospeje pacientovi. [<a href="#zdroj-1">1</a>]</p>

<h2>Zdroje</h2>

<ol>
<li id="zdroj-1"><small><em>Günkut Arslan, Mehmet Ası Oktan, Cihan Heybeli, Dayimi Kaya, Ahmet Aykut Sifil. The Association of Fragmented QRS on Electrocardiography With Cardiovascular Events and Mortality in Hemodialysis Patients. Hemodial Int. 2026. <a href="https://pubmed.ncbi.nlm.nih.gov/43062853/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1111/hdi.70131" target="_blank" rel="noopener noreferrer">DOI 10.1111/hdi.70131</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/hdi.70131" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-2"><small><em>Mithilesh K Das, Bilal Khan, Sony Jacob, Awaneesh Kumar, Jo Mahenthiran. Significance of a fragmented QRS complex versus a Q wave in patients with coronary artery disease. Circulation. 2006, 113, 2495-501. <a href="https://pubmed.ncbi.nlm.nih.gov/16717150/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1161/CIRCULATIONAHA.105.595892" target="_blank" rel="noopener noreferrer">DOI 10.1161/CIRCULATIONAHA.105.595892</a> · <a href="https://www.ahajournals.org/doi/10.1161/CIRCULATIONAHA.105.595892" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

// ── Vkladanie do databázy ──────────────────────────────────────────────────────

// POZOR: každý vložený článok zaradí samostatné avízo pre KAŽDÉHO odberateľa.
// Pri dávke N článkov to znamená N × počet odberateľov e-mailov naraz
// (2026-09-09: 12 článkov = 144 e-mailov). Preto je predvolená hodnota `false`.
// Na `true` prepni vedome — pri jednom článku, ktorý má ísť do newslettera.
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_fragmentovany-qrs-hemodialyza-kardiovaskularne-prihody_article',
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
