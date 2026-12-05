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
    'title' => 'Cievna mozgová príhoda v období začatia hemodialýzy',
    'slug' => 'cievna-mozgova-prihoda-obdobie-zacatia-dialyzy',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Riziko cievnej mozgovej príhody sa u starších pacientov mení už pred začatím hemodialýzy. Pre posúdenie príčin je podstatné, či sa pacient na liečbu pripravoval ambulantne alebo ju začal počas hospitalizácie.',
    'content' => <<<'HTML'
<p>Riziko cievnej mozgovej príhody sa u starších pacientov mení už pred začatím hemodialýzy. Pre posúdenie príčin je podstatné, či sa pacient na liečbu pripravoval ambulantne alebo ju začal počas hospitalizácie.</p>
<p>Námetom je prehľad o cievnej mozgovej príhode pri zlyhaní obličiek. Časovú súvislosť konkretizuje americká kohorta príjemcov poistenia Medicare vo veku najmenej 67 rokov. Výskumníci sledovali výskyt príhod pred prvou dialýzou aj po nej. [1, 2]</p>
<figure><img src="img/cievna-mozgova-prihoda-obdobie-zacatia-dialyzy.jpg" width="1600" height="1000" loading="lazy" alt="Anatomický model mozgu na neurologickom pracovisku."></figure>
<p>U pacientov, ktorí začali hemodialýzu ambulantne, výskyt stúpal už približne tri mesiace pred jej začatím. Počas prvých 30 dní po začatí dosiahol 0,7 % pacientov. Pri začatí počas hospitalizácie dosiahol mesačný výskyt 1,5 %. V samostatnej španielskej kohorte súviseli s príhodami tiež diabetes, hypertenzia, skoršia cievna mozgová príhoda a fibrilácia predsiení. [2, 3]</p>
<p>Časové zoskupenie príhod nepreukazuje, že ich spôsobila prvá dialýza. Dôvod hospitalizácie, nestabilný stav a cievne ochorenie môžu súčasne ovplyvniť začatie liečby aj neurologický výsledok. Tieto kohorty neporovnávali stratégie antitrombotickej liečby. [2, 3]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Adnan Safi, Jacob Sabu, Hareem Jawaid, Ameretan Kumari, Mohammad Abushawer, Sandra Kunnel, Susan W Law, Subodh Saggi, Moro Salifu, Mary Mallappallil. Stroke in End-Stage Kidney Disease: Causes, Challenges, and Management. Cureus. 2026. <a href="https://pubmed.ncbi.nlm.nih.gov/?term=10.7759%2Fcureus.120316" target="_blank" rel="noopener noreferrer">Vyhľadanie DOI v PubMede</a> · <a href="https://doi.org/10.7759/cureus.120316" target="_blank" rel="noopener noreferrer">DOI 10.7759/cureus.120316</a> · <a href="https://www.cureus.com/articles/541764-stroke-in-end-stage-kidney-disease-causes-challenges-and-management" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Anne M Murray, Stephen Seliger, Kamakshi Lakshminarayan, Charles A Herzog, Craig A Solid. Incidence of stroke before and after dialysis initiation in older patients. Journal of the American Society of Nephrology : JASN. 2013 · 24 · 1166-73. <a href="https://pubmed.ncbi.nlm.nih.gov/23620399/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1681/ASN.2012080841" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.2012080841</a> · <a href="https://www.ovid.com/jnls/jasn/abstract/10.1681/asn.2012080841~incidence-of-stroke-before-and-after-dialysis-initiation-in?redirectionsource=fulltextview" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Lara Belmar, Angel L M de Francisco, Laura Bueno, Celestino Piñera, Elena Monfá, María Kislikova, Miguel Seras, Emilio Rodrigo, Manuel Arias. Strokes in patients on haemodialysis: incidence, onset time and associated factors. Nefrologia : publicacion oficial de la Sociedad Espanola Nefrologia. 2014 · 34 · 347-52. <a href="https://pubmed.ncbi.nlm.nih.gov/24849056/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.3265/Nefrologia.pre2014.Jan.12298" target="_blank" rel="noopener noreferrer">DOI 10.3265/Nefrologia.pre2014.Jan.12298</a> · <a href="https://www.revistanefrologia.com/es-numeros-anteriores-2014" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'cievna-mozgova-prihoda-obdobie-zacatia-dialyzy',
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
