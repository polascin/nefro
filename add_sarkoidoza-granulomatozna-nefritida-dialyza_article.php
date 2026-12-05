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
    'title' => 'Granulomatózna intersticiálna nefritída pri pravdepodobnej sarkoidóze',
    'slug' => 'sarkoidoza-granulomatozna-nefritida-dialyza',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'U pacienta liečeného v minulosti pre kultivačne negatívnu pľúcnu tuberkulózu viedlo akútne poškodenie obličiek k dialýze. Biopsia obličky otvorila otázku pôvodnej diagnózy.',
    'content' => <<<'HTML'
<p>Pri renálnej biopsii sa našla granulomatózna intersticiálna nefritída bez kazeifikácie. Farbenie renálneho tkaniva na acidorezistentné baktérie bolo negatívne. Už pri skoršom pľúcnom ochorení boli opakovane negatívne mikroskopické, kultivačné aj molekulové vyšetrenia spúta. Autori kazuistiky si pri spätnom posúdení všimli, že vývoj kreatinínu a pľúcneho nálezu časovo súvisel najmä s podávaním glukokortikoidov. [<a href="#zdroj-1">1</a>]</p>

<figure class="article-figure"><img src="img/sarkoidoza-granulomatozna-nefritida-dialyza.webp" width="1584" height="990" alt="Mikroskopický objektív nad podložným sklíčkom s bioptickou vzorkou." loading="lazy" decoding="async"></figure>

<h2>Ako do seba zapadli mimoobličkové nálezy</h2>

<p>Pre sarkoidózu svedčala kombinácia hyperkalciémie so suprimovaným parathormónom, zvýšenej sérovej aktivity enzýmu konvertujúceho angiotenzín, hilovej a mediastinálnej lymfadenopatie a iritídy. Po nasadení glukokortikoidov sa funkcia obličiek natoľko upravila, že pacient mohol ukončiť dialýzu. Pri kontrole po deviatich mesiacoch zostávala stabilná. [<a href="#zdroj-1">1</a>]</p>

<p>Autori označili sarkoidózu za pravdepodobnú. Samotná neprítomnosť kazeifikácie ani odpoveď na glukokortikoidy diagnózu nedokazujú. Odporúčanie Americkej hrudníkovej spoločnosti pri diagnostike spája kompatibilný klinický obraz, histologický nález a posúdenie alternatívnych príčin granulómov. V tomto prípade mala biopsia význam práve v spojení s predchádzajúcimi mikrobiologickými výsledkami a nálezmi z ďalších orgánov. Z jednej kazuistiky sa nedá odhadnúť pravdepodobnosť obnovy funkcie obličiek. [<a href="#zdroj-1">1</a>, <a href="#zdroj-2">2</a>]</p>

<h2>Zdroje</h2>

<ol>
<li id="zdroj-1"><small><em>Ning Ding, Jie Zhang, Yumei Qiu, Yi Fang, Weichun He. Sarcoidosis Initially Misdiagnosed as Culture-Negative Pulmonary Tuberculosis Presenting as Dialysis-Requiring Acute Kidney Injury: A Case Report. J Nephrol. 2026, aajag280. <a href="https://pubmed.ncbi.nlm.nih.gov/43065300/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/joneph/aajag280" target="_blank" rel="noopener noreferrer">DOI 10.1093/joneph/aajag280</a> · <a href="https://academic.oup.com/joneph/advance-article/doi/10.1093/joneph/aajag280/9108553" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-2"><small><em>Elliott D Crouser, Lisa A Maier, Kevin C Wilson, Catherine A Bonham, Adam S Morgenthau, Karen C Patterson, Eric Abston, Richard C Bernstein, Ron Blankstein, Edward S Chen, Daniel A Culver, Wonder Drake, Marjolein Drent, Alicia K Gerke, Michael Ghobrial, Praveen Govender, Nabeel Hamzeh, W Ennis James, Marc A Judson, Liz Kellermeyer, Shandra Knight, Laura L Koth, Venerino Poletti, Subha V Raman, Melissa H Tukey, Gloria E Westney, Robert P Baughman. Diagnosis and Detection of Sarcoidosis. An Official American Thoracic Society Clinical Practice Guideline. Am J Respir Crit Care Med. 2020, 201, e26-e51. <a href="https://pubmed.ncbi.nlm.nih.gov/32293205/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1164/rccm.202002-0251ST" target="_blank" rel="noopener noreferrer">DOI 10.1164/rccm.202002-0251ST</a> · <a href="https://academic.oup.com/ajrccm/article/201/8/e26/8496541" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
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
    'log_prefix' => 'add_sarkoidoza-granulomatozna-nefritida-dialyza_article',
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
