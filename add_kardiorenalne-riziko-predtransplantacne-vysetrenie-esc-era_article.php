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
    'title' => 'Vyšetrenie kardiovaskulárneho rizika pri chorobe obličiek podľa synopsy ESC a ERA',
    'slug' => 'kardiorenalne-riziko-predtransplantacne-vysetrenie-esc-era',
    'published_at' => '2026-12-05 21:49:07',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Nefrologická synopsa európskych kardiovaskulárnych odporúčaní upozorňuje na dve situácie, v ktorých môže obava z poškodenia obličiek zmeniť diagnostický postup. Ide o posúdenie kandidáta na transplantáciu a načasovanie potrebného výkonu s kontrastnou látkou.',
    'content' => <<<'HTML'
<p>Nefrologická synopsa európskych kardiovaskulárnych odporúčaní upozorňuje na dve situácie, v ktorých môže obava z poškodenia obličiek zmeniť diagnostický postup. Ide o posúdenie kandidáta na transplantáciu a načasovanie potrebného výkonu s kontrastnou látkou.</p>
<p>Odporúčania Európskej kardiologickej spoločnosti (ESC) vznikli v spolupráci s Európskou nefrologickou asociáciou (ERA). Obsahujú 165 formálne hodnotených odporúčaní. Synopsa vyberá tie otázky, pri ktorých prítomnosť chronickej choroby obličiek ovplyvňuje použitie bežných kardiologických postupov. [1, 2]</p>
<figure><img src="img/kardiorenalne-riziko-predtransplantacne-vysetrenie-esc-era.jpg" width="1600" height="1000" loading="lazy" alt="Stetoskop a nádoba na vzorku moču v ambulancii."></figure>
<p>Pri hodnotení rizika prinášajú odhad glomerulovej filtrácie a albuminúria odlišné informácie. Oba parametre majú miesto aj v klasifikácii medzinárodnej iniciatívy Kidney Disease: Improving Global Outcomes (KDIGO). Pri rozhodovaní o kontrastnom vyšetrení treba k riziku poškodenia obličiek pripočítať dôsledky oneskorenej diagnostiky. [1, 2, 3]</p>
<p>Predtransplantačné posúdenie má odpovedať na konkrétnu kardiovaskulárnu otázku a zohľadniť, ako výsledok vyšetrenia ovplyvní ďalší postup. Samotný počet odporúčaní nič nevypovedá o sile dôkazu pre konkrétny výkon. Synopsa výslovne upozorňuje na oblasti, v ktorých chýbajú presvedčivejšie údaje. [1]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Kaitlin J Mayne, Jozine M Ter Maaten, Marieta Theodorakopoulou, Davide Bolignano, Ron Gansevoort, Dearbhla Kelly, Jennifer S Lees, Simon Winther, Elizabeth Brown, Marie Evans, Bruno R da Costa, Kevin Damman, William G Herrington. Learning points for nephrologists from the 2026 European Society of Cardiology (ESC) Guidelines for the management of cardiovascular disease and chronic kidney disease, developed in collaboration with the ERA. Nephrology, dialysis, transplantation : official publication of the European Dialysis and Transplant Association - European Renal Association. 2026. <a href="https://pubmed.ncbi.nlm.nih.gov/43081679/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/ndt/gfag214" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfag214</a> · <a href="https://academic.oup.com/ndt/advance-article/doi/10.1093/ndt/gfag214/9119912" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kevin Damman, Jozine M Ter Maaten, Kaitlin J Mayne, Davide Bolignano, Elizabeth M Brown, Bruno R da Costa, Anna Dagre, Ron T Gansevoort, Cristina Gavina, Andreas Goette, Diana A Gorog, Nina Nikolova Gotcheva, Marta Kaluzna-Oleksy, Dearbhla M Kelly, Oleksii Korzh, Jennifer S Lees, Olivia Manfrini, Pieter Martens, Julio Nunez, Eugenio Stabile, Isabella Sudano, Marieta P Theodorakopoulou, Simon Winther, William G Herrington, ESC Guidelines Advisory Group
. 2026 ESC Guidelines for the management of cardiovascular disease and chronic kidney disease, in collaboration with the European Renal Association (ERA). European heart journal. 2026. <a href="https://pubmed.ncbi.nlm.nih.gov/42661426/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/eurheartj/ehag098" target="_blank" rel="noopener noreferrer">DOI 10.1093/eurheartj/ehag098</a> · <a href="https://academic.oup.com/eurheartj/advance-article/doi/10.1093/eurheartj/ehag098/8766283" target="_blank" rel="noopener noreferrer">Vydavateľ</a>. <a href="https://doi.org/10.1093/eurheartj/ehag884" target="_blank" rel="noopener noreferrer">Oficiálna oprava z 26. októbra 2026</a> (DOI 10.1093/eurheartj/ehag884).</em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group. KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney international. 2024 · 105 · S117-S314. <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253823007664" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'kardiorenalne-riziko-predtransplantacne-vysetrenie-esc-era',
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
