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
    'title' => 'Zobrazenie stenózy fistuly metódou B-Flow pred angioplastikou',
    'slug' => 'b-flow-stenoza-fistuly-pred-angioplastikou',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'U pacientov odoslaných na angioplastiku zobrazila metóda B-Flow všetky stenózy arteriovenóznej fistuly, ktoré ukázal kontrastný ultrazvuk. Výsledok sa týka predvýkonového vyšetrenia už vybranej skupiny.',
    'content' => <<<'HTML'
<p>U pacientov odoslaných na angioplastiku zobrazila metóda B-Flow všetky stenózy arteriovenóznej fistuly, ktoré ukázal kontrastný ultrazvuk. Výsledok sa týka predvýkonového vyšetrenia už vybranej skupiny.</p>
<p>Ji a spolupracovníci spätne vyhodnotili vyšetrenia 50 pacientov so stenózou fistuly. Pred balónikovou angioplastikou vyšetrili prístup v bežnom dvojrozmernom obraze, farebným dopplerovským zobrazením, metódou B-Flow a kontrastným ultrazvukom. Posledná metóda slúžila ako referencia. [1]</p>
<figure><img src="img/b-flow-stenoza-fistuly-pred-angioplastikou.jpg" width="1600" height="1000" loading="lazy" alt="Lineárna ultrazvuková sonda priložená na predlaktie pri vyšetrení cievneho prístupu."></figure>
<p>B-Flow a kontrastné vyšetrenie zachytili zhodne 94 lézií. Pri meraní priemeru lúmenu v stenóze a rozsahu postihnutia sa B-Flow referenčným hodnotám priblížil viac než ostatné nekontrastné metódy. Merania sa teda líšili aj v údajoch dôležitých pri plánovaní výkonu. [1]</p>
<p>Keďže všetci pacienti už mali stenózu indikovanú na intervenciu, v súbore chýbali bežné fistuly bez významnej lézie. Zo zhody pri detekcii v tomto súbore nemožno odvodiť špecificitu skríningu ani to, či použitie B-Flow predĺži funkčnosť fistuly. [1]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Yayun Ji, Chao Wang, Binyu Zhang, Siyuan Mi, Li Xu, Tianqi Wang, Lujie Meng, Cui Pu, Jianqiang Fang. Diagnostic performance of B-Flow ultrasound for preoperative assessment of hemodialysis arteriovenous fistula stenosis. Journal of ultrasound. 2026. <a href="https://pubmed.ncbi.nlm.nih.gov/43084197/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1007/s40477-026-01257-2" target="_blank" rel="noopener noreferrer">DOI 10.1007/s40477-026-01257-2</a> · <a href="https://link.springer.com/article/10.1007/s40477-026-01257-2" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'b-flow-stenoza-fistuly-pred-angioplastikou',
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
