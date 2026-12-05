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
    'title' => 'Parkinsonova choroba a ďalší pokles funkcie obličiek',
    'slug' => 'parkinsonova-choroba-pokles-funkcie-obliciek',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'V rozsiahlej databázovej kohorte sa zložená obličková príhoda vyskytovala častejšie u ľudí s Parkinsonovou chorobou. Rozdiel pretrval aj po zohľadnení meraných charakteristík pacientov.',
    'content' => <<<'HTML'
<p>V rozsiahlej databázovej kohorte sa zložená obličková príhoda vyskytovala častejšie u ľudí s Parkinsonovou chorobou. Rozdiel pretrval aj po zohľadnení meraných charakteristík pacientov.</p>
<p>Autori spojili údaje zo zdravotného poistenia s výsledkami preventívnych vyšetrení. Z viac než 1,65 milióna osôb malo pri zaradení 11 497 diagnózu Parkinsonovej choroby podľa diagnostických kódov. Sledovaná príhoda zahŕňala novozistené konečné štádium choroby obličiek, začatie náhrady funkcie obličiek alebo pokles odhadovanej glomerulovej filtrácie aspoň o 30 %. [1]</p>
<figure><img src="img/parkinsonova-choroba-pokles-funkcie-obliciek.jpg" width="1600" height="1000" loading="lazy" alt="Ruka staršieho človeka na opierke kresla pri ambulantnom vyšetrení."></figure>
<p>Upravený pomer rizík pre celý ukazovateľ dosiahol 1,91 (95 % interval spoľahlivosti 1,72 až 2,12). Hodnota sa vzťahuje na súbor všetkých troch zložiek. Nedá sa z nej vyčítať pravdepodobnosť začatia dialýzy u konkrétneho pacienta. [1]</p>
<p>Štúdia neoddelila priamy biologický účinok Parkinsonovej choroby od vplyvu sprievodných ochorení a ďalších rozdielov medzi skupinami. Jej výsledok dáva dôvod všímať si vývoj funkcie obličiek aj pri neurologickom ochorení, neurčuje však optimálny interval kontrol. [1]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Ryunosuke Mitsuno, Hidehiro Kaneko, Yuta Suzuki, Toshiyuki Ko, Akira Okada, Takashin Nakayama, Tatsuhiko Azegami, Norifumi Takeda, Hiroyuki Morita, Katsuhito Fujiu, Takashi Yokoo, Hideo Yasunaga, Norihiko Takeda, Kaori Hayashi. Parkinson disease imposes risk of kidney function decline. Nephrology, dialysis, transplantation : official publication of the European Dialysis and Transplant Association - European Renal Association. 2026 · 41 · 2190-2197. <a href="https://pubmed.ncbi.nlm.nih.gov/41983553/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/ndt/gfag086" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfag086</a> · <a href="https://academic.oup.com/ndt/article/41/12/2190/8654254" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'parkinsonova-choroba-pokles-funkcie-obliciek',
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
