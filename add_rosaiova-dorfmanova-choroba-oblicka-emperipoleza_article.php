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
    'title' => 'Emperipoléza v obličkovej biopsii pri Rosaiovej-Dorfmanovej chorobe',
    'slug' => 'rosaiova-dorfmanova-choroba-oblicka-emperipoleza',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Intaktná zápalová bunka v cytoplazme histiocytu môže patológa priviesť k Rosaiovej-Dorfmanovej chorobe. Tento jav, emperipoléza, má diagnostickú hodnotu v spojení s ďalšou morfológiou, imunofenotypom a rozsahom orgánového postihnutia.',
    'content' => <<<'HTML'
<p>Intaktná zápalová bunka v cytoplazme histiocytu môže patológa priviesť k Rosaiovej-Dorfmanovej chorobe. Tento jav, emperipoléza, má diagnostickú hodnotu v spojení s ďalšou morfológiou, imunofenotypom a rozsahom orgánového postihnutia.</p>
<p>Námetom je prípad obličkového postihnutia publikovaný v Kidney International. Všeobecné diagnostické znaky podrobne opisuje multidisciplinárny konsenzus. Typické histiocyty exprimujú S100 a CD68, pričom CD1a býva negatívny. Emperipoléza môže byť v extranodálnej lézii len ložisková a vyskytuje sa aj pri iných histiocytózach. [1, 2]</p>
<figure><img src="img/rosaiova-dorfmanova-choroba-oblicka-emperipoleza.jpg" width="1600" height="1000" loading="lazy" alt="Patológ vyberá podložné sklíčko na mikroskopické vyšetrenie."></figure>
<p>Konsenzus uvádza postihnutie obličiek približne v 4 % opísaných prípadov choroby. Môže ísť o ohraničenú masu aj difúznu infiltráciu. V diferenciálnej diagnostike pripadajú do úvahy okrem iného lymfóm, karcinóm obličky, Erdheimova-Chesterova choroba a ochorenie asociované s imunoglobulínom G4. [2]</p>
<p>Pre klinika je dôležité spojiť nález v biopsii so zobrazovacím nálezom a výsledkami vyšetrenia ďalších orgánov. Odhad z publikovaných prípadov zriedkavej choroby nemožno použiť ako prevalenciu medzi pacientmi s obličkovou masou. [2]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Preethi S, Sivakumar K G, Anila Abraham Kurien. Cells Within Cells: Rosai-Dorfman Disease in the Kidney. Kidney international. 2026. <a href="https://pubmed.ncbi.nlm.nih.gov/43103532/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2026.11.025" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2026.11.025</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253826010306" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Oussama Abla, Eric Jacobsen, Jennifer Picarsic, Zdenka Krenova, Ronald Jaffe, Jean-Francois Emile, Benjamin H Durham, Jorge Braier, Frédéric Charlotte, Jean Donadieu, Fleur Cohen-Aubart, Carlos Rodriguez-Galindo, Carl Allen, James A Whitlock, Sheila Weitzman, Kenneth L McClain, Julien Haroche, Eli L Diamond. Consensus recommendations for the diagnosis and clinical management of Rosai-Dorfman-Destombes disease. Blood. 2018 · 131 · 2877-2890. <a href="https://pubmed.ncbi.nlm.nih.gov/29720485/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1182/blood-2018-03-839753" target="_blank" rel="noopener noreferrer">DOI 10.1182/blood-2018-03-839753</a> · <a href="https://ashpublications.org/blood/article/131/26/2877/39185/Consensus-recommendations-for-the-diagnosis-and" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'rosaiova-dorfmanova-choroba-oblicka-emperipoleza',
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
