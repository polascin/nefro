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
    'title' => 'Nízka energetická dostupnosť u športovcov a kostný obrat',
    'slug' => 'nizka-energeticka-dostupnost-sport-kostny-obrat',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Pri posudzovaní energetickej dostupnosti záleží na tom, koľko energie zostane na telesné funkcie po odpočítaní výdaja pri tréningu. Samotná telesná hmotnosť na zodpovedanie tejto otázky nestačí.',
    'content' => <<<'HTML'
<p>Pri posudzovaní energetickej dostupnosti záleží na tom, koľko energie zostane na telesné funkcie po odpočítaní výdaja pri tréningu. Samotná telesná hmotnosť na zodpovedanie tejto otázky nestačí.</p>
<p>Konsenzus Medzinárodného olympijského výboru opisuje relatívny energetický deficit v športe ako klinický problém s rôznymi prejavmi. Pri hodnotení má význam priebeh tréningovej záťaže, stravovania, menštruačného cyklu a kostných poranení. Diagnózu nemožno potvrdiť jednou koncentráciou laboratórneho ukazovateľa. [1]</p>
<figure><img src="img/nizka-energeticka-dostupnost-sport-kostny-obrat.jpg" width="1600" height="1000" loading="lazy" alt="Bežecká obuv vedľa jedla pripraveného po tréningu."></figure>
<p>V kontrolovanom experimente u fyzicky aktívnych žien a mužov sa po piatich dňoch nízkej energetickej dostupnosti u žien zmenili ukazovatele tvorby a resorpcie kosti. Priame porovnanie medzi pohlaviami však nepotvrdilo odlišnosť odpovede. V novšom skríženom skúšaní s 19 účastníkmi klesol ukazovateľ kostnej tvorby aj vtedy, keď sa pri obmedzení energie zachoval príjem bielkovín. [2, 3]</p>
<p>Obe práce zachytili skorú biologickú odpoveď. Z krátkodobej zmeny kostného obratu nemožno predpovedať zlomeninu jednotlivca ani účinok konkrétnej diéty na dlhodobú denzitu kosti. Štúdie neposudzovali kostnú chorobu pri chronickej chorobe obličiek. [2, 3]</p>
<p>Východiskový námet priniesol <a href="https://www.medscape.com/viewarticle/fit-athletes-hidden-risks-what-clinicians-should-know-2026a1001a1d" target="_blank" rel="noopener noreferrer">Medscape</a>.</p><hr><h2>Zdroje</h2>
<ol>
<li><small><em>Margo Mountjoy, Kathryn E Ackerman, David M Bailey, Louise M Burke, Naama Constantini, Anthony C Hackney, Ida Aliisa Heikura, Anna Melin, Anne Marte Pensgaard, Trent Stellingwerff, Jorunn Kaiander Sundgot-Borgen, Monica Klungland Torstveit, Astrid Uhrenholdt Jacobsen, Evert Verhagen, Richard Budgett, Lars Engebretsen, Uğur Erdener. 2023 International Olympic Committee&#x27;s (IOC) consensus statement on Relative Energy Deficiency in Sport (REDs). British journal of sports medicine. 2023 · 57 · 1073-1097. <a href="https://pubmed.ncbi.nlm.nih.gov/37752011/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1136/bjsports-2023-106994" target="_blank" rel="noopener noreferrer">DOI 10.1136/bjsports-2023-106994</a> · <a href="https://bjsm.bmj.com/lookup/doi/10.1136/bjsports-2023-106994" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Maria Papageorgiou, Kirsty J Elliott-Sale, Alan Parsons, Johnathan C Y Tang, Julie P Greeves, William D Fraser, Craig Sale. Effects of reduced energy availability on bone metabolism in women and men. Bone. 2017 · 105 · 191-199. <a href="https://pubmed.ncbi.nlm.nih.gov/28847532/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.bone.2017.08.019" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.bone.2017.08.019</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S8756328217303137" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Eimear Dolan, Rafaela Silverio Pinto, Bruna Aguera Reina, Gabriel Perri Esteves, Viviane Christine Araujo Miranda, Hamilton Roschel, Bruno Gualano, Craig Sale, Paul Swinton. Bone biomarker and inflammatory cytokine responses to short-term low energy availability with and without preserved protein intake: a randomized, controlled, multi-period, cross-over trial. European journal of applied physiology. 2026. <a href="https://pubmed.ncbi.nlm.nih.gov/42859187/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1007/s00421-026-06461-w" target="_blank" rel="noopener noreferrer">DOI 10.1007/s00421-026-06461-w</a> · <a href="https://link.springer.com/article/10.1007/s00421-026-06461-w" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'nizka-energeticka-dostupnost-sport-kostny-obrat',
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
