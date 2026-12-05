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
    'title' => 'Ako obstáli skúškové otázky vytvorené umelou inteligenciou pri hodnotení chirurgmi',
    'slug' => 'otazky-umelej-inteligencie-odborne-skusky',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Otázky vytvorené podľa pevných pravidiel z odborných podkladov dostali pri zaslepenom hodnotení podobné priemerné skóre ako pôvodné skúškové otázky. Pri posúdení správnosti odpovedí a klinickej relevantnosti však nová sada vykazovala slabšie miesta.',
    'content' => <<<'HTML'
<p>Otázky vytvorené podľa pevných pravidiel z odborných podkladov dostali pri zaslepenom hodnotení podobné priemerné skóre ako pôvodné skúškové otázky. Pri posúdení správnosti odpovedí a klinickej relevantnosti však nová sada vykazovala slabšie miesta.</p>
<p>Khan a spolupracovníci vyvinuli postup podľa otázok zo špecializačnej prípravy v plastickej chirurgii. Po pilotnom kole pravidlá upravili a počas overovania ich už nemenili. Zo zdôvodnení odpovedí vytvorili 50 nových otázok. Sedem chirurgov v príprave alebo po špecializácii ich hodnotilo spolu s pôvodnými otázkami bez informácie o pôvode. [1]</p>
<figure><img src="img/otazky-umelej-inteligencie-odborne-skusky.jpg" width="1600" height="1000" loading="lazy" alt="Ceruzka na čistom hárku pripravenom na písomnú skúšku."></figure>
<p>Priemerné súhrnné skóre bolo 4,54 oproti 4,55. Doplnková analýza, ktorá zohľadnila rozdiely medzi otázkami a hodnotiteľmi, prisúdila vytvoreným otázkam mierne slabšie hodnotenie klinickej relevantnosti a správnosti odpovedí. [1]</p>
<p>Odborné hodnotenie návrhu otázky a jej správanie pri skutočnej skúške sú dve odlišné skúšky kvality. Štúdia nepreukázala rovnakú obťažnosť ani schopnosť rozlíšiť úroveň vedomostí skúšaných. Pre nefrologickú výučbu je prenosný postup odbornej kontroly, jeho výsledok v inom odbore by bolo treba samostatne overiť. [1]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Mustafa Khan, Janak Parikh, Nelimar Cruz Centeno, Jose Elias Barrera, Rehana S Lovely, Scott Maddux, Augustine Deering, Erik Marques, Joao Bombardelli. Development and Evaluation of an AI Framework for Plastic Surgery In-Service Examination Practice Questions. Annals of plastic surgery. 2026. <a href="https://pubmed.ncbi.nlm.nih.gov/43112310/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1097/SAP.0000000000004950" target="_blank" rel="noopener noreferrer">DOI 10.1097/SAP.0000000000004950</a> · <a href="https://www.ovid.com/jnls/annalsplasticsurgery/abstract/10.1097/sap.0000000000004950~development-and-evaluation-of-an-ai-framework-for-plastic?redirectionsource=fulltextview" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'otazky-umelej-inteligencie-odborne-skusky',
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
