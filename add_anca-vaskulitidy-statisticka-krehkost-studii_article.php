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
    'title' => 'Štatistická krehkosť výsledkov randomizovaných štúdií pri vaskulitídach asociovaných s ANCA',
    'slug' => 'anca-vaskulitidy-statisticka-krehkost-studii',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Systematický prehľad rozlíšil metodickú kvalitu štúdie, dosiahnutú veľkosť súboru a citlivosť štatistického záveru na zmenu malého počtu príhod.',
    'content' => <<<'HTML'
<p>Autori hodnotili randomizované štúdie liečby vaskulitíd asociovaných s protilátkami proti cytoplazme neutrofilov (ANCA). Do výberu mohli vstúpiť klinické skúšania, v ktorých títo pacienti tvorili viac ako polovicu účastníkov. Podľa modifikovaného Jadadovho skóre dosiahlo 34 štúdií vysokú, 18 strednú a štyri nízku metodickú kvalitu. Z 35 štúdií, ktoré uviedli výpočet potrebnej veľkosti súboru alebo štatistickej sily, 20 nezaradilo dostatočný počet pacientov. [<a href="#zdroj-1">1</a>]</p>

<figure class="article-figure"><img src="img/anca-vaskulitidy-statisticka-krehkost-studii.webp" width="1584" height="990" alt="Dve skupiny výskumných kariet s jednou kartou oddelenou od ostatných." loading="lazy" decoding="async"></figure>

<h2>Čo znamená zmena výsledku u piatich účastníkov</h2>

<p>Index krehkosti vyjadruje, u koľkých účastníkov by stačila zmena binárneho výsledku na to, aby sa zmenil záver o štatistickej významnosti. V prehľade mal medián hodnotu päť. Reverzný index sleduje opačný prechod, od štatisticky nevýznamného výsledku k významnému. Oba ukazovatele sa týkajú stability štatistického záveru pri konkrétnom usporiadaní príhod. Samy nehovoria nič o tom, aká veľká zmena zdravotného stavu je pre pacienta dôležitá. [<a href="#zdroj-1">1</a>, <a href="#zdroj-2">2</a>]</p>

<p>Pri interpretácii konkrétneho skúšania preto treba čítať odhad účinku spolu s intervalom spoľahlivosti a počtom účastníkov s neznámym výsledkom. Autori prehľadu nemali pri všetkých štúdiách k dispozícii všetky charakteristiky. Súhrnný medián nepostačuje na spochybnenie účinnosti konkrétnej liečby vaskulitídy. [<a href="#zdroj-1">1</a>]</p>

<h2>Zdroje</h2>

<ol>
<li id="zdroj-1"><small><em>Vanja Ivković, Annette Bruchfeld, Lauren Floyd, Sarah Soyeon Oh, Peong Gang Park, Kate I Stevens, Jae Il Shin, Andreas Kronbichler. Quality, Power, and Fragility of Randomized Controlled Trials in ANCA-Associated Vasculitis: A Systematic Review. Am J Kidney Dis. 2026, S0272-6386(26)01239-4. <a href="https://pubmed.ncbi.nlm.nih.gov/43064054/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1053/j.ajkd.2026.07.025" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2026.07.025</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638626012394" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-2"><small><em>Michael Walsh, Sadeesh K Srinathan, Daniel F McAuley, Marko Mrkobrada, Oren Levine, Christine Ribic, Amber O Molnar, Neil D Dattani, Andrew Burke, Gordon Guyatt, Lehana Thabane, Stephen D Walter, Janice Pogue, P J Devereaux. The statistical significance of randomized controlled trial results is frequently fragile: a case for a Fragility Index. J Clin Epidemiol. 2014, 67, 622-8. <a href="https://pubmed.ncbi.nlm.nih.gov/24508144/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.jclinepi.2013.10.019" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.jclinepi.2013.10.019</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0895435613004666" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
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
    'log_prefix' => 'add_anca-vaskulitidy-statisticka-krehkost-studii_article',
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
