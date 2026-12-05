<?php

// Ochrana – len admin alebo CLI
if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

$articles = [[
    'title' => 'Čo prezradí rozdiel medzi predpísanou a dosiahnutou ultrafiltráciou',
    'slug' => 'ultrafiltracia-spatna-vazba-objemovy-stav',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Pri ultrafiltrácii riadenej spätnou väzbou sa skutočne odobratý objem môže líšiť od predpísaného. Talianska pilotná štúdia skúmala, či tento rozdiel pomáha rozpoznať odchýlku objemového stavu.',
    'content' => <<<'HTML'
<p>Pri ultrafiltrácii riadenej spätnou väzbou sa skutočne odobratý objem môže líšiť od predpísaného. Talianska pilotná štúdia skúmala, či tento rozdiel pomáha rozpoznať odchýlku objemového stavu.</p>
<p>Cucci a spolupracovníci porovnali údaje z dialýzy u 29 pacientov s výsledkom bioimpedančnej analýzy. Podľa bioimpedancie rozlíšili hypervolémiu, normovolémiu a hypovolémiu. Potom hodnotili, do akej miery rozpozná hypervolémiu alebo hypovolémiu rozdiel medzi predpísanou a dosiahnutou ultrafiltráciou. [1]</p>
<figure><img src="img/ultrafiltracia-spatna-vazba-objemovy-stav.jpg" width="1600" height="1000" loading="lazy" alt="Detail čerpadla a hadíc dialyzačného prístroja."></figure>
<p>Pri hypervolémii dosiahla citlivosť 83,3 % a špecificita 91,3 %. Pri hypovolémii boli odhady nižšie, 70,0 % a 73,7 %. Ide o zhodu so zvolenou referenčnou metódou. Zo samotného údaja na konci dialýzy nemožno spätne určiť, prečo prístroj predpísaný odber nedosiahol. [1]</p>
<p>V malom súbore má každé odlišné zaradenie pacienta výrazný vplyv na výsledok. Pred použitím tejto informácie na úpravu cieľovej hmotnosti chýba nezávislé overenie aj dôkaz, že takto vedené zmeny predpisu pacientom prospievajú. [1]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Veronica Cucci, Veronica Fortunato, Salvuccio Siciliano, Gabriele Carmelo Morreale, Pietro Suriano, Maria Eva Sberna, Maria Rita Stancanelli, Giuseppe Restivo, Vincenzo Calabrese. Feedback-controlled ultrafiltration as a useful tool for the diagnosis of volume status assessment in dialysis patients: a pilot study. Journal of nephrology. 2026. <a href="https://pubmed.ncbi.nlm.nih.gov/43082288/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/joneph/aajag287" target="_blank" rel="noopener noreferrer">DOI 10.1093/joneph/aajag287</a> · <a href="https://academic.oup.com/joneph/advance-article/doi/10.1093/joneph/aajag287/9122616" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'ultrafiltracia-spatna-vazba-objemovy-stav',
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
