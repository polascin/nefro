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
    'title' => 'Ako sa mení prognóza štepu s ďalším bioptickým nálezom',
    'slug' => 'fenotyp-rejekcie-banff-prognoza-stepu',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Pri prognóze obličkového štepu záleží aj na tom, kedy sa ktorý typ rejekcie objavil. V thajskej kohorte patrili chronická aktívna rejekcia sprostredkovaná T bunkami a zmiešaná rejekcia k nálezom s najvyššou incidenciou zlyhania štepu.',
    'content' => <<<'HTML'
<p>Pri prognóze obličkového štepu záleží aj na tom, kedy sa ktorý typ rejekcie objavil. V thajskej kohorte patrili chronická aktívna rejekcia sprostredkovaná T bunkami a zmiešaná rejekcia k nálezom s najvyššou incidenciou zlyhania štepu.</p>
<p>Autori analyzovali 2 166 protokolových a klinicky indikovaných biopsií u 747 dospelých príjemcov. Kategóriu podľa klasifikácie Banff 2022 aktualizovali pri každej biopsii. Úmrtie s funkčným štepom posudzovali ako konkurenčnú udalosť. [1]</p>
<figure><img src="img/fenotyp-rejekcie-banff-prognoza-stepu.jpg" width="1600" height="1000" loading="lazy" alt="Séria podložných sklíčok pri mikroskope na patologickom pracovisku."></figure>
<p>Pri chronickej aktívnej rejekcii sprostredkovanej T bunkami zaznamenali 9,8 zlyhania štepu na 100 osoborokov a pri zmiešanej rejekcii 6,1. Model s priebežnou mierou aktivity a chronického poškodenia lepšie vystihoval údaje tejto kohorty než samotné kategórie. Aj neskoršia správa zo stretnutia Banff rozoberá spektrum fenotypov rejekcie. [1, 2]</p>
<p>Incidencia na osoboroky nie je individuálnou pravdepodobnosťou zlyhania do roka. Pri prenose výsledkov do iného centra navyše rozhoduje, kto a kedy podstupuje protokolovú biopsiu a ako sa lieči subklinická rejekcia. Lepšia zhoda modelu s pôvodnými údajmi ešte nedokladá jeho presnosť v inej populácii. [1]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Chayanan Santithanmakorn, Thunyatorn Wuttiputhanun, Aschariya Wipattanakitcharoen, Jerasit Surintrspanont, Kroonpong Iampenkhae, Pajaree Chariyavilaskul, Natavudh Townamchai, Asada Leelahavanichkul, Kearkiat Praditpornsilpa, Somchai Eiam-Ong, Yingyos Avihingsanon, Suwasin Udomkarnjananun. Dynamic risk of kidney allograft rejection and the prognostic value of Banff phenotypes: a time-varying cohort study in an Asian population. BMJ open. 2026 · 16 · e120327. <a href="https://pubmed.ncbi.nlm.nih.gov/43085996/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1136/bmjopen-2026-120327" target="_blank" rel="noopener noreferrer">DOI 10.1136/bmjopen-2026-120327</a> · <a href="https://bmjopen.bmj.com/lookup/doi/10.1136/bmjopen-2026-120327" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Maarten Naesens, Candice Roufosse, Lynn D Cornell, Mark Haas, Roslyn B Mannon, Marjan Afrouzian, Enver Akalin, Nada Alachkar, Mariam P Alexander, Serena M Bagnasco, Ibrahim Batal, Georg A Böhmig, Peter Boor, Verena Broecker, Anthony Chang, Marian Clahsen-Van Groningen, Shana M Coley, Robert B Colvin, Darshana Dadhania, Cinthia B Drachenberg, Michelle Elias, Alton B Farris, Agnes B Fogo, Kevin Fowler, Ian W Gibson, Valentin Goutaudier, Edmund Huang, Syed A Husain, Annette M Jackson, Jesper Kers, Željko Kikić, Nicolas Kozakowski, Vanderlene Kung, Helen Liapis, Kevin Louis, Thangamani Muthukumar, Brian Nankivell, Desley A H Neil, Marion Rabant, Parmjeet Randhawa, Leonardo V Riella, Ivy Rosales, Virginie Royal, Ruth Sapir-Pichhadze, Thomas Schachtner, Carrie Schinstock, Surya V Seshan, Adnan Sharif, Kim Solez, Olivier Thaunat, Dominique Van Midden, Pedro Ventura-Aguiar, Michelle Willicombe, Carmen Lefaucheur, Alexandre Loupy, Michael Mengel. The Banff 2024 Kidney Meeting Report: Rejection as a spectrum of phenotypes and focus on differential diagnostic reasoning. American journal of transplantation : official journal of the American Society of Transplantation and the American Society of Transplant Surgeons. 2026 · 26 · 922-936. <a href="https://pubmed.ncbi.nlm.nih.gov/41888020/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.ajt.2026.01.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ajt.2026.01.018</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S1600613526000407" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'fenotyp-rejekcie-banff-prognoza-stepu',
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
