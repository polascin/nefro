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
    'title' => 'Magnetická rezonancia pri medulárnej spongióznej obličke',
    'slug' => 'magneticka-rezonancia-medularna-spongiozna-oblicka',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Magnetická rezonancia môže zobraziť cystické zmeny obličkovej drene pri medulárnej spongióznej obličke. Ich neprítomnosť ochorenie nevylučuje. V malej cielene vyšetrenej kohorte sa zmeny ukázali len u časti pacientov.',
    'content' => <<<'HTML'
<p>Magnetická rezonancia môže zobraziť cystické zmeny obličkovej drene pri medulárnej spongióznej obličke. Ich neprítomnosť ochorenie nevylučuje. V malej cielene vyšetrenej kohorte sa zmeny ukázali len u časti pacientov.</p>
<p>Kazuistické oznámenie v Kidney International upozorňuje na obraz tejto choroby pri magnetickej rezonancii. Číselné údaje pochádzajú zo samostatnej práce Tournebizeho a spolupracovníkov, ktorí vyšetrili 20 pacientov so známou diagnózou a 13 kontrol. Použili morfologické aj funkčné zobrazenie a nezávisle merali glomerulovú filtráciu klírensom iohexolu. [1, 2]</p>
<figure><img src="img/magneticka-rezonancia-medularna-spongiozna-oblicka.jpg" width="1600" height="1000" loading="lazy" alt="Prístroj na vyšetrenie magnetickou rezonanciou."></figure>
<p>Cysty v dreni alebo na kortikomedulárnom rozhraní videli u 12 pacientov a u žiadnej z kontrol. Pomery niektorých funkčných parametrov medzi kôrou a dreňou sa medzi skupinami líšili, iné merania vrátane difúzneho parametra rozdiel neukázali. [2]</p>
<p>Výber pacientov so známou chorobou znemožňuje odvodiť zo štúdie výťažnosť vyšetrenia pri bežnej nefrolitiáze. Nález cýst sa má hodnotiť spolu s ostatnými zobrazovacími a metabolickými nálezmi. Práca neurčila optimálny skríningový postup. [2]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Decaestecker Antoine, Parent Louis, Delattre Louise, Pagniez Marie-Sophie. MRI findings of medullary sponge kidney. Kidney international. 2026. <a href="https://pubmed.ncbi.nlm.nih.gov/43078313/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2026.11.021" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2026.11.021</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253826010136" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Corentin Tournebize, Aurélie De Mul, Nadia Abid, Aurélie Portefaix, Sophie Pacaud, Maxime Schleef, Laurence Derain-Dubourg, Olivier Rouviere, Sandrine Lemoine. Medullary sponge kidney: in-depth phenotyping for a better understanding of functional and structural abnormalities. Journal of nephrology. 2025 · 38 · 2363-2373. <a href="https://pubmed.ncbi.nlm.nih.gov/40973923/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1007/s40620-025-02413-3" target="_blank" rel="noopener noreferrer">DOI 10.1007/s40620-025-02413-3</a> · <a href="https://academic.oup.com/joneph/article/38/8/2363/8457484" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'magneticka-rezonancia-medularna-spongiozna-oblicka',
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
