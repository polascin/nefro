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
    'title' => 'Úbytok kostnej hmoty v prvom roku po transplantácii obličky',
    'slug' => 'ubytok-kostnej-hmoty-prvy-rok-po-transplantacii',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'V prvom roku po transplantácii sa úbytok kostnej minerálnej denzity najčastejšie zachytil na vretennej kosti. Skoré zmeny parathormónu a kostnej alkalickej fosfatázy súviseli len s niektorými neskoršími nálezmi.',
    'content' => <<<'HTML'
<p>V prvom roku po transplantácii sa úbytok kostnej minerálnej denzity najčastejšie zachytil na vretennej kosti. Skoré zmeny parathormónu a kostnej alkalickej fosfatázy súviseli len s niektorými neskoršími nálezmi.</p>
<p>V prospektívnej štúdii 75 príjemcov sledovali autori plošnú denzitu dvojenergiovou röntgenovou absorpciometriou a mikroarchitektúru periférnou kvantitatívnou počítačovou tomografiou s vysokým rozlíšením. Skorú zmenu biomarkerov vypočítali z hodnôt pri transplantácii a o tri mesiace. [1]</p>
<figure><img src="img/ubytok-kostnej-hmoty-prvy-rok-po-transplantacii.jpg" width="1600" height="1000" loading="lazy" alt="Anatomický model kostí predlaktia pri denzitometrickom vyšetrovacom stole."></figure>
<p>Pokles nad hranicu najmenšej významnej zmeny pre danú lokalitu zaznamenali u 30 % príjemcov v driekovej chrbtici, u 33 % v celej oblasti bedra a u 48 % na vretennej kosti. Menej výrazný pokles alebo vzostup parathormónu súvisel okrem iného s vyššou pravdepodobnosťou úbytku plošnej denzity bedra. [1]</p>
<p>Rozdiel medzi lokalitami má význam pri čítaní kontrolného denzitometrického nálezu. Štúdia však skúmala zobrazovacie ukazovatele v malej kohorte. Z výsledku nemožno stanoviť prah parathormónu pre liečbu ani vyčísliť riziko zlomeniny jednotlivého pacienta. [1]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Antoine Bouquegneau, Olivier Malaise, Laurence Seidel, Clio Ribbens, Catherine Bonvoisin, Laurent Weekers, François Jouret, Pierre Delanaye, Etienne Cavalier. Non-Invasive Monitoring of Bone Changes After Kidney Transplantation: Longitudinal Associations Between Microarchitecture, Density, and Early Biomarker Shifts. Clinical journal of the American Society of Nephrology : CJASN. 2026. <a href="https://pubmed.ncbi.nlm.nih.gov/43084366/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.2215/CJN.0000001263" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.0000001263</a> · <a href="https://www.ovid.com/jnls/cjasn/abstract/10.2215/cjn.0000001263~non-invasive-monitoring-of-bone-changes-after-kidney?redirectionsource=fulltextview" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'ubytok-kostnej-hmoty-prvy-rok-po-transplantacii',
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
