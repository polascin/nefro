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
    'title' => 'Jódová kontrastná látka pri CT u pacienta s chronickou chorobou obličiek',
    'slug' => 'intravenozny-jodovy-kontrast-ct-chronicka-choroba-obliciek',
    'published_at' => '2026-12-05 21:48:55',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Vzostup kreatinínu po počítačovej tomografii (CT) s intravenóznym kontrastom má viac možných príčin. Pre rozhodnutie o vyšetrení má význam funkcia obličiek pred podaním kontrastu aj následky možného odkladu diagnostiky.',
    'content' => <<<'HTML'
<p>Vzostup kreatinínu po počítačovej tomografii (CT) s intravenóznym kontrastom má viac možných príčin. Pre rozhodnutie o vyšetrení má význam funkcia obličiek pred podaním kontrastu aj následky možného odkladu diagnostiky.</p>
<p>Kene a spolupracovníci porovnali 5 589 spárovaných dvojíc pacientov s chronickou chorobou obličiek v štádiách G3 až G5, ktorí podstúpili CT na urgentnom príjme. Po zohľadnení meraných rozdielov bolo relatívne riziko akútneho poškodenia obličiek po kontrastnom vyšetrení 1,60 (95 % interval spoľahlivosti 1,43 až 1,79). Retrospektívne párovanie nemohlo odstrániť všetky rozdiely v závažnosti ochorenia či dôvodoch na použitie kontrastu. [1]</p>
<figure><img src="img/intravenozny-jodovy-kontrast-ct-chronicka-choroba-obliciek.jpg" width="1600" height="1000" loading="lazy" alt="Vyšetrovací stôl pred krátkym prstencom počítačového tomografu."></figure>
<p>Rádiologický a nefrologický konsenzus rozlišuje poškodenie obličiek časovo spojené s podaním kontrastu od poškodenia, ktoré kontrast spôsobil. Pri akútnom poškodení obličiek alebo odhadovanej glomerulovej filtrácii pod 30 ml/min/1,73 m² u pacienta mimo udržiavacej dialýzy odporúča zvážiť objemovú toleranciu a podať intravenóznu profylaxiu izotonickým roztokom chloridu sodného, ak nie je kontraindikovaná. [2]</p>
<p>Pri podozrení na život ohrozujúci stav môže odklad diagnostiky pacienta poškodiť. Výber vyšetrenia má vychádzať z toho, či kontrast zodpovie klinickú otázku a či je v potrebnom čase dostupná rovnocenná alternatíva. Výsledok kohorty z urgentných príjmov nemožno priamo preniesť na plánované CT u stabilného pacienta. [1, 2, 3, 4]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Mamata Kene, Vignesh A Arasu, Ajit K Mahapatra, Jie Huang, Mary E Reed. Acute Kidney Injury After CT in Emergency Patients with Chronic Kidney Disease: A Propensity Score-matched Analysis. The western journal of emergency medicine. 2021 · 22 · 614-622. <a href="https://pubmed.ncbi.nlm.nih.gov/34125036/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.5811/westjem.2021.1.50246" target="_blank" rel="noopener noreferrer">DOI 10.5811/westjem.2021.1.50246</a> · <a href="https://escholarship.org/uc/item/4wg1k7kc" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Matthew S Davenport, Mark A Perazella, Jerry Yee, Jonathan R Dillman, Derek Fine, Robert J McDonald, Roger A Rodby, Carolyn L Wang, Jeffrey C Weinreb. Use of Intravenous Iodinated Contrast Media in Patients with Kidney Disease: Consensus Statements from the American College of Radiology and the National Kidney Foundation. Radiology. 2020 · 294 · 660-668. <a href="https://pubmed.ncbi.nlm.nih.gov/31961246/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1148/radiol.2019192094" target="_blank" rel="noopener noreferrer">DOI 10.1148/radiol.2019192094</a> · <a href="https://pubs.rsna.org/doi/10.1148/radiol.2019192094" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group. KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney international. 2024 · 105 · S117-S314. <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253823007664" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kevin Damman, Jozine M Ter Maaten, Kaitlin J Mayne, Davide Bolignano, Elizabeth M Brown, Bruno R da Costa, Anna Dagre, Ron T Gansevoort, Cristina Gavina, Andreas Goette, Diana A Gorog, Nina Nikolova Gotcheva, Marta Kaluzna-Oleksy, Dearbhla M Kelly, Oleksii Korzh, Jennifer S Lees, Olivia Manfrini, Pieter Martens, Julio Nunez, Eugenio Stabile, Isabella Sudano, Marieta P Theodorakopoulou, Simon Winther, William G Herrington, ESC Guidelines Advisory Group
. 2026 ESC Guidelines for the management of cardiovascular disease and chronic kidney disease, in collaboration with the European Renal Association (ERA). European heart journal. 2026. <a href="https://pubmed.ncbi.nlm.nih.gov/42661426/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/eurheartj/ehag098" target="_blank" rel="noopener noreferrer">DOI 10.1093/eurheartj/ehag098</a> · <a href="https://academic.oup.com/eurheartj/advance-article/doi/10.1093/eurheartj/ehag098/8766283" target="_blank" rel="noopener noreferrer">Vydavateľ</a>. <a href="https://doi.org/10.1093/eurheartj/ehag884" target="_blank" rel="noopener noreferrer">Oficiálna oprava z 26. októbra 2026</a> (DOI 10.1093/eurheartj/ehag884).</em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'intravenozny-jodovy-kontrast-ct-chronicka-choroba-obliciek',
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
