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
    'title' => 'Protilátky proti nefrínu a štrbínová membrána podocytov',
    'slug' => 'protilatky-proti-nefrinu-strbinova-membrana',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Protilátky proti nefrínu spájajú klinické pozorovanie pri nefrotickom syndróme s poškodením štrbínovej membrány medzi výbežkami podocytov. Klinický a experimentálny dôkaz pritom odpovedajú na odlišné otázky.',
    'content' => <<<'HTML'
<p>Protilátky proti nefrínu spájajú klinické pozorovanie pri nefrotickom syndróme s poškodením štrbínovej membrány medzi výbežkami podocytov. Klinický a experimentálny dôkaz pritom odpovedajú na odlišné otázky.</p>
<p>V multicentrickej štúdii zachytili cirkulujúce protilátky u 46 zo 105 dospelých s chorobou minimálnych zmien. Ich hladiny súviseli s aktivitou ochorenia. U časti pacientov s rovnakou morfologickou diagnózou zostal test negatívny. [2]</p>
<figure><img src="img/protilatky-proti-nefrinu-strbinova-membrana.jpg" width="1600" height="1000" loading="lazy" alt="Elektrónový mikroskop v laboratóriu štruktúrnej biológie."></figure>
<p>Nadväzujúca experimentálna práca použila kryoelektrónovú tomografiu na posúdenie priestorového usporiadania štrbínovej membrány. V myšom modeli sprevádzali vznik protilátok výrazná proteinúria, hypoalbuminémia a splývanie pedicel. Autori opisujú porušenie pravidelnej geometrie membrány. [1]</p>
<p>Experiment podporuje biologickú vierohodnosť mechanizmu. Podiel pozitívnych výsledkov v klinickej kohorte však závisí aj od výberu pacientov a aktivity choroby. Z týchto dvoch prác nemožno odvodiť, že výsledok sérológie sám stačí na výber konkrétnej imunosupresie. [1, 2]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Alexandra N Birtasu, Felicitas E Hengel, Nicola M Tomas, Konstantin Wieland, Silke Dehde, Justus Alves, Margot P Scheffer, Florian Grahammer, Tobias B Huber, Achilleas S Frangakis. Anti-nephrin antibodies disrupt slit diaphragm geometry, as revealed by cryo-electron tomography. Nephrology, dialysis, transplantation : official publication of the European Dialysis and Transplant Association - European Renal Association. 2026 · 41 · 2257-2259. <a href="https://pubmed.ncbi.nlm.nih.gov/42813832/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/ndt/gfag217" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfag217</a> · <a href="https://academic.oup.com/ndt/article/41/12/2257/8853766" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Felicitas E Hengel, Silke Dehde, Moritz Lassé, Gunther Zahner, Larissa Seifert, Annabel Schnarre, Oliver Kretz, Fatih Demir, Hans O Pinnschmidt, Florian Grahammer, Renke Lucas, Lea Maxima Mehner, Tom Zimmermann, Anja M Billing, Jun Oh, Adele Mitrotti, Paola Pontrelli, Hanna Debiec, Claire Dossier, Manuela Colucci, Francesco Emma, William E Smoyer, Astrid Weins, Franz Schaefer, Nada Alachkar, Anke Diemert, Julien Hogan, Elion Hoxha, Thorsten Wiech, Markus M Rinschen, Pierre Ronco, Marina Vivarelli, Loreto Gesualdo, Nicola M Tomas, Tobias B Huber, International Society of Glomerular Disease. Autoantibodies Targeting Nephrin in Podocytopathies. The New England journal of medicine. 2024 · 391 · 422-433. <a href="https://pubmed.ncbi.nlm.nih.gov/38804512/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa2314471" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2314471</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2314471" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'protilatky-proti-nefrinu-strbinova-membrana',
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
