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
    'title' => 'Opakovaná a chronická tonzilitída vo vzťahu k výskytu IgA nefropatie',
    'slug' => 'tonzilitida-a-riziko-iga-nefropatie',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Kórejská populačná štúdia zachytila vyšší výskyt diagnózy IgA nefropatie po tonzilitíde. Interpretáciu určujú spôsob stanovenia diagnóz a výber pacientov na tonzilektómiu.',
    'content' => <<<'HTML'
<p>Kim a spolupracovníci vytvorili z údajov zdravotného poistenia skupiny s podobnými východiskovými charakteristikami. Pri opakovanej tonzilitíde porovnali 361 587 osôb v každej skupine, pri chronickej tonzilitíde 241 583. Výsledkom bola nová diagnóza nefropatie s depozitmi imunoglobulínu A (IgA nefropatie) podľa diagnostického kódu. Databáza neobsahovala individuálne močové nálezy ani výsledky biopsií. [<a href="#zdroj-1">1</a>]</p>

<figure class="article-figure"><img src="img/tonzilitida-a-riziko-iga-nefropatie.webp" width="1584" height="990" alt="Anatomický model ústnej časti hltana s podnebnými mandľami." loading="lazy" decoding="async"></figure>

<h2>Čo ukázalo dlhodobé sledovanie</h2>

<p>Pri opakovanej tonzilitíde bol počas sledovania s mediánom 13,2 roka pomer rizík 1,47 (95 % interval spoľahlivosti 1,38 až 1,57) oproti osobám bez tonzilitídy. Pri chronickej tonzilitíde dosiahol 1,45 (1,33 až 1,58). V rámci skupiny s chronickou tonzilitídou sa tonzilektómia spájala s nižším výskytom diagnózy, s pomerom rizík 0,58 (0,37 až 0,93). [<a href="#zdroj-1">1</a>]</p>

<p>Dôvod operácie a intenzita následného vyšetrovania sa mohli medzi skupinami líšiť aj po štatistickom párovaní. Z výsledku preto nemožno odvodiť indikáciu na preventívnu tonzilektómiu. Štúdia tiež skúmala vznik evidovanej diagnózy. Jej výsledok sa nedá preniesť na otázku liečby už biopticky potvrdenej IgA nefropatie, ktorej sa venuje odporúčanie KDIGO. [<a href="#zdroj-1">1</a>, <a href="#zdroj-2">2</a>]</p>

<h2>Zdroje</h2>

<ol>
<li id="zdroj-1"><small><em>Jong Seung Kim, Ji Won Yang, Min Gu Kang, Jae Seok Jeong, Seong Jun Yang, Dong Il Choi, Hyun Lee, Yeon Seok You. Association of Chronic and Recurrent Tonsillitis With Risk of IgA Nephropathy: A Korean Population-Based Cohort Study. Am J Kidney Dis. 2026, S0272-6386(26)01243-6. <a href="https://pubmed.ncbi.nlm.nih.gov/43068807/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1053/j.ajkd.2026.07.029" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2026.07.029</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638626012436" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-2"><small><em>Jürgen Floege, Jonathan Barratt, H Terence Cook, Irene L Noronha, Heather N Reich, Yusuke Suzuki, Sydney C W Tang, Hernán Trimarchi, Ethan M Balk, Craig E Gordon, Gaelen P Adam, Marcello A Tonelli, Amy Earley, Brad H Rovin. Executive summary of the KDIGO 2025 Clinical Practice Guideline for the Management of Immunoglobulin A Nephropathy (IgAN) and Immunoglobulin A Vasculitis (IgAV). Kidney Int. 2025, 108, 548-554. <a href="https://pubmed.ncbi.nlm.nih.gov/40975525/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2025.04.003" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2025.04.003</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253825002789" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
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
    'log_prefix' => 'add_tonzilitida-a-riziko-iga-nefropatie_article',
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
