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
    'title' => 'Pôrodná hmotnosť, počet nefrónov a hranice individuálnej prognózy',
    'slug' => 'porodna-hmotnost-pocet-nefronov-neskorsie-riziko',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Podmienky počas vývoja obličky môžu ovplyvniť počet nefrónov, s ktorými človek vstúpi do dospelosti. Medzi touto biologickou súvislosťou a individuálnou predpoveďou hypertenzie či zlyhania obličiek však zostáva podstatný rozdiel.',
    'content' => <<<'HTML'
<p>Podmienky počas vývoja obličky môžu ovplyvniť počet nefrónov, s ktorými človek vstúpi do dospelosti. Medzi touto biologickou súvislosťou a individuálnou predpoveďou hypertenzie či zlyhania obličiek však zostáva podstatný rozdiel.</p>
<p>Odborný komentár upozorňuje na prenatálne a skoré postnatálne vplyvy. Autori uvažujú o tom, či by močové ukazovatele počtu nefrónov alebo starnutia buniek mohli v budúcnosti spresniť prognózu. Ide o výskumnú otázku, pre ktorú treba preukázať presnosť merania aj prínos nad rámec bežného vyšetrenia. [1]</p>
<figure><img src="img/porodna-hmotnost-pocet-nefronov-neskorsie-riziko.jpg" width="1600" height="1000" loading="lazy" alt="Prázdny novorodenecký inkubátor na neonatologickom pracovisku."></figure>
<p>V samostatnej pitevnej štúdii mali osoby s pôrodnou hmotnosťou pod 2,5 kg nižší medián počtu glomerulov na obličku než osoby s pôrodnou hmotnosťou 3 až 4 kg. V podskupine dospelých do 55 rokov sa však nízka pôrodná hmotnosť ani nižší počet nefrónov nespájali s hypertenziou či úmrtím na kardiovaskulárnu príčinu. [2]</p>
<p>Pitevný súbor podmieňuje zaradenie úmrtím, čo obmedzuje závery o celoživotnom vývoji rizika. Pôrodná anamnéza môže doplniť nefrologický obraz pacienta. Nemožno z nej spätne vypočítať jeho aktuálny počet fungujúcich nefrónov. [1, 2]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Lieke A Hoogenboom, Jeremy Hughes, Victoria A Ilori, Sally Woodward, Simon J Davies, Louise Oni, Liz Lightstone, Adrian S Woolf. A life course approach to preventing chronic kidney disease by limiting long-term consequences of early adverse events. Nephrology, dialysis, transplantation : official publication of the European Dialysis and Transplant Association - European Renal Association. 2026 · 41 · 2150-2159. <a href="https://pubmed.ncbi.nlm.nih.gov/42294928/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/ndt/gfag133" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfag133</a> · <a href="https://academic.oup.com/ndt/article/41/12/2150/8708131" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Michael D Hughson, Rebecca N Douglas-Denton, Wendy E Hoy, Cheryl A Winkler, Jeffrey B Kopp, John F Bertram. Associations of Nephron Number, Birth Weight, and Causes of Death in a Community at High Risk of Hypertension and Cardiovascular Disease. Kidney medicine. 2026 · 8 · 101432. <a href="https://pubmed.ncbi.nlm.nih.gov/42499453/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.xkme.2026.101432" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.xkme.2026.101432</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2590059526001949" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'porodna-hmotnost-pocet-nefronov-neskorsie-riziko',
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
