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
    'title' => 'Čo sa medici naučili z individuálnej spätnej väzby pri virtuálnom pacientovi',
    'slug' => 'adaptivna-spatna-vazba-klinicke-uvazovanie',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Automatická spätná väzba prispôsobená písomnému zdôvodneniu diagnózy zlepšila výsledky medikov vo vedomostnom teste po týždni. Vyššiu presnosť diagnóz autori nepreukázali.',
    'content' => <<<'HTML'
<p>Automatická spätná väzba prispôsobená písomnému zdôvodneniu diagnózy zlepšila výsledky medikov vo vedomostnom teste po týždni. Vyššiu presnosť diagnóz autori nepreukázali.</p>
<p>Do experimentu sa zapojilo 103 medikov. Osem virtuálnych prípadov riešili samostatne alebo vo dvojiciach. Jednotlivec alebo dvojica boli náhodne pridelení k písomnému vzorovému riešeniu alebo k spätnej väzbe podľa toho, ako zdôvodnili diagnózu. Systém analyzoval ich vlastný text. [1]</p>
<figure><img src="img/adaptivna-spatna-vazba-klinicke-uvazovanie.jpg" width="1600" height="1000" loading="lazy" alt="Študent medicíny pri riešení virtuálneho prípadu na počítači."></figure>
<p>Po týždni sa pri adaptívnej spätnej väzbe lepšie zachovali poznatky o súvislostiach aj o diagnostickom postupe. Pri nových virtuálnych pacientoch sa výhoda v presnosti diagnóz nepreukázala. Spolupráca vo dvojici priniesla vyššiu presnosť len počas spoločného riešenia prípadu. [1]</p>
<p>Pri výučbe má preto význam rozlíšiť, či študent vyberie správnu odpoveď, alebo vie vysvetliť, prečo uprednostnil jednu hypotézu pred druhou. Experiment neposudzoval rozhodovanie pri skutočnom pacientovi ani dlhodobejšie udržanie poznatkov. [1]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Jan Kiesewetter, Helene Werl, Katharina Nederstigt, Sven Sarbu-Rothsching, Michael Sailer, Elisabeth Bauer, Jan M Zottmann, Frank Fischer, Martin R Fischer. Learning Clinical Reasoning With Virtual Patients Using Adaptive vs Static Feedback in Individual and Collaborative Learning Modes: Randomized Controlled Trial. JMIR medical education. 2026 · 12 · e77606. <a href="https://pubmed.ncbi.nlm.nih.gov/43116690/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.2196/77606" target="_blank" rel="noopener noreferrer">DOI 10.2196/77606</a> · <a href="https://mededu.jmir.org/2026/1/e77606" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'adaptivna-spatna-vazba-klinicke-uvazovanie',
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
