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
    'title' => 'Hemodiafiltrácia a mortalita po plánovanej operácii',
    'slug' => 'hemodiafiltracia-pooperacna-mortalita-elektivna-operacia',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'V austrálsko-novozélandskej kohorte bola hrubá pooperačná mortalita pri hemodiafiltrácii nižšia než pri hemodialýze. Po zohľadnení rozdielov medzi pacientmi sa nižšia šanca úmrtia presvedčivo nepotvrdila.',
    'content' => <<<'HTML'
<p>V austrálsko-novozélandskej kohorte bola hrubá pooperačná mortalita pri hemodiafiltrácii nižšia než pri hemodialýze. Po zohľadnení rozdielov medzi pacientmi sa nižšia šanca úmrtia presvedčivo nepotvrdila.</p>
<p>Novembrová korešpondencia v Hemodialysis International nadväzuje na otázku pooperačných výsledkov pri zlyhaní obličiek. Údaje poskytuje pôvodná populačná kohorta pacientov na chronickej dialýze po vybraných plánovaných výkonoch brušnej chirurgie. Zahŕňala 1 750 operácií u 1 669 pacientov. [1, 2]</p>
<figure><img src="img/hemodiafiltracia-pooperacna-mortalita-elektivna-operacia.jpg" width="1600" height="1000" loading="lazy" alt="Pooperačné lôžko vedľa dialyzačného prístroja."></figure>
<p>Do 30 dní zomrelo 1,9 % pri hemodiafiltrácii a 3,3 % pri hemodialýze. Pacienti liečení hemodiafiltráciou mali kratšiu predchádzajúcu dialyzačnú liečbu. V upravenom modeli bol pomer šancí úmrtia 0,84 (95 % interval spoľahlivosti 0,37 až 1,93). [2]</p>
<p>Rozpätie odhadu pripúšťa klinicky významný účinok v oboch smeroch. Ani nižší pozorovaný výskyt infekčných komplikácií pri hemodiafiltrácii nerieši otázku, či by zmena dialyzačnej metódy pred plánovanou operáciou zlepšila prognózu. Takáto zmena nebola predmetom randomizovaného porovnania. [2]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Dharmenaan Palamuthusingam. Hemodiafiltration and Postoperative Outcomes in Kidney Failure: Authors&#x27; Reply. Hemodialysis international. International Symposium on Home Hemodialysis. 2026. <a href="https://pubmed.ncbi.nlm.nih.gov/43085752/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1111/hdi.70134" target="_blank" rel="noopener noreferrer">DOI 10.1111/hdi.70134</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/hdi.70134" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Dharmenaan Palamuthusingam, Carmel M Hawley, Elaine M Pascoe, David Wayne Johnson, Martin Wolley, Stephen McDonald, Neil Boudville, Matthew D Jose, Girish Talaulikar, Nicholas B Cross, Magid Fahim. Effect of Hemodiafiltration and Hemodialysis on Postoperative Mortality in Patients With Kidney Failure. Hemodialysis international. International Symposium on Home Hemodialysis. 2026 · 30 · 573-581. <a href="https://pubmed.ncbi.nlm.nih.gov/41923362/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1111/hdi.70072" target="_blank" rel="noopener noreferrer">DOI 10.1111/hdi.70072</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/hdi.70072" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'hemodiafiltracia-pooperacna-mortalita-elektivna-operacia',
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
