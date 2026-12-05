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
    'title' => 'Zotavenie po rozšírenej hemodialýze v pozorovaní a v randomizovanom skúšaní',
    'slug' => 'expandovana-hemodialyza-zotavenie-po-dialyze',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Po prechode na dialyzátor s membránou so strednou medzou priepustnosti niektorí pacienti udávali kratšie zotavenie po výkone. V randomizovanom porovnaní sa však po roku nepreukázal rozdiel vo viacerých príznakoch ani v kvalite života.',
    'content' => <<<'HTML'
<p>Po prechode na dialyzátor s membránou so strednou medzou priepustnosti niektorí pacienti udávali kratšie zotavenie po výkone. V randomizovanom porovnaní sa však po roku nepreukázal rozdiel vo viacerých príznakoch ani v kvalite života.</p>
<p>V stredisku, ktoré prešlo z vysokopriepustnej na rozšírenú hemodialýzu, zaznamenávali pacienti čas potrebný na zotavenie. U 58 osôb s údajmi do konca roka klesol medián z východiskových 210 na 105 minút. Súčasne chýbala skupina pokračujúca v pôvodnej liečbe, takže možno opísať zmenu v čase, ale ťažko ju pripísať samotnej membráne. [1]</p>
<figure><img src="img/expandovana-hemodialyza-zotavenie-po-dialyze.jpg" width="1600" height="1000" loading="lazy" alt="Detail kapilár v dialyzátore."></figure>
<p>V samostatnom randomizovanom skúšaní porovnali dva typy dialyzátora u 60 pacientov. Po roku boli výsledky pre spánok, chuť do jedla, svrbenie a kvalitu života podobné. Väčšina účastníkov chodila na dialýzu dvakrát týždenne, čo treba zohľadniť pri prenose výsledkov do iného režimu. [2]</p>
<p>Čas zotavenia po konkrétnom výkone a celková kvalita života nemerajú to isté. Dostupné porovnania tak neumožňujú sľúbiť pacientovi ústup únavy po výmene dialyzátora ani vybrať podľa týchto údajov skupinu so spoľahlivým prínosom. [1, 2]</p>
<p>Námet pochádza z <a href="https://www.usnews.com/brandfuse/articles/davita/a-new-approach-may-help-patients-feel-better-between-dialysis-treatments" target="_blank" rel="noopener noreferrer">komerčného materiálu spoločnosti DaVita</a>. Výsledky pochádzajú z nižšie uvedených klinických prác.</p><hr><h2>Zdroje</h2>
<ol>
<li><small><em>Stephanie Bolton, Rachel Gair, Lars-Göran Nilsson, Michael Matthews, Louanne Stewart, Natasha McCullagh. Clinical Assessment of Dialysis Recovery Time and Symptom Burden: Impact of Switching Hemodialysis Therapy Mode. Patient related outcome measures. 2021 · 12 · 315-321. <a href="https://pubmed.ncbi.nlm.nih.gov/34764715/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.2147/PROM.S325016" target="_blank" rel="noopener noreferrer">DOI 10.2147/PROM.S325016</a> · <a href="https://www.dovepress.com/clinical-assessment-of-dialysis-recovery-time-and-symptom-burden-impac-peer-reviewed-fulltext-article-PROM" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Maggie Ming Yee Mok, Susan Yung, Lorraine Pui Yuen Kwan, Terence Pok Siu Yip, Sing Leung Lui, Tak Mao Chan. Expanded Hemodialysis with Theranova Compared with Conventional High-Flux Hemodialysis: Prospective Randomized 12-Month Study. Kidney360. 2025 · 6 · 1143-1157. <a href="https://pubmed.ncbi.nlm.nih.gov/40100276/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.34067/KID.0000000769" target="_blank" rel="noopener noreferrer">DOI 10.34067/KID.0000000769</a> · <a href="https://www.ovid.com/jnls/kidney360/fulltext/10.34067/kid.0000000769~expanded-hemodialysis-with-theranova-compared-with" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'expandovana-hemodialyza-zotavenie-po-dialyze',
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
