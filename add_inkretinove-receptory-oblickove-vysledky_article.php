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
    'title' => 'Obličkové účinky inkretínovej liečby a hranice dôkazu pre jednotlivé receptory',
    'slug' => 'inkretinove-receptory-oblickove-vysledky',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Pri lieku pôsobiacom na viac receptorov sa klinický výsledok nedá automaticky pripísať jednej zložke jeho účinku. Tento problém je zvlášť dôležitý pri interpretácii albuminúrie a poklesu filtrácie počas liečby diabetu a obezity.',
    'content' => <<<'HTML'
<p>Pri lieku pôsobiacom na viac receptorov sa klinický výsledok nedá automaticky pripísať jednej zložke jeho účinku. Tento problém je zvlášť dôležitý pri interpretácii albuminúrie a poklesu filtrácie počas liečby diabetu a obezity.</p>
<p>Prehľad oddeľuje receptor pre glukagónu podobný peptid 1 (GLP-1), receptor pre glukózodependentný inzulínotropný polypeptid a glukagónový receptor. Pri kombinovaných agonistoch doterajšie porovnania spravidla neoddelili, akou mierou k výsledku prispela aktivácia každého receptora. Pokles albuminúrie navyše meria iný jav než zníženie výskytu zlyhania obličiek. [1]</p>
<figure><img src="img/inkretinove-receptory-oblickove-vysledky.jpg" width="1600" height="1000" loading="lazy" alt="Injekčné pero na podávanie lieku na čistom pracovnom stole."></figure>
<p>V štúdii FLOW bolo randomizovaných 3 533 pacientov s diabetom 2. typu a chronickou chorobou obličiek. Semaglutid oproti placebu znížil výskyt primárnej zloženej príhody, ktorá zahŕňala zlyhanie obličiek, výrazný pokles filtrácie alebo úmrtie z obličkovej či kardiovaskulárnej príčiny. Pomer rizík bol 0,76 (95 % interval spoľahlivosti 0,66 až 0,88). [2]</p>
<p>FLOW poskytuje dôkaz o výsledku liečby semaglutidom vo vymedzenej populácii. Neporovnávala ho s viacreceptorovým agonistom. Pri výraznom úbytku hmotnosti navyše zmeny telesného zloženia komplikujú interpretáciu odhadu filtrácie z kreatinínu aj cystatínu C. [1, 2]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Pedro Iglesias, Inés Iglesias. From GLP-1 Receptor Agonism to Multi-Receptor Targeting in Kidney Disease. Nephrology, dialysis, transplantation : official publication of the European Dialysis and Transplant Association - European Renal Association. 2026. <a href="https://pubmed.ncbi.nlm.nih.gov/43096694/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/ndt/gfag270" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfag270</a> · <a href="https://academic.oup.com/ndt/advance-article/doi/10.1093/ndt/gfag270/9135756" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Vlado Perkovic, Katherine R Tuttle, Peter Rossing, Kenneth W Mahaffey, Johannes F E Mann, George Bakris, Florian M M Baeres, Thomas Idorn, Heidrun Bosch-Traberg, Nanna Leonora Lausvig, Richard Pratley, FLOW Trial Committees and Investigators. Effects of Semaglutide on Chronic Kidney Disease in Patients with Type 2 Diabetes. The New England journal of medicine. 2024 · 391 · 109-121. <a href="https://pubmed.ncbi.nlm.nih.gov/38785209/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa2403347" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2403347</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2403347" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'inkretinove-receptory-oblickove-vysledky',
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
