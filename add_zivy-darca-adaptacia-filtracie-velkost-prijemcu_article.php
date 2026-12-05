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
    'title' => 'Ako sa filtrácia obličky od živého darcu prispôsobuje príjemcovi',
    'slug' => 'zivy-darca-adaptacia-filtracie-velkost-prijemcu',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Priame meranie filtrácie pred transplantáciou a po nej umožnilo posúdiť, ako funkcia štepu súvisí s telesnými rozmermi darcu a príjemcu i so zložením tela príjemcu.',
    'content' => <<<'HTML'
<p>Jednocentrová kohorta zahŕňala 194 transplantácií obličky od živého darcu. Autori porovnali východiskovú funkciu darovanej obličky s izotopovo meranou glomerulovou filtráciou po transplantácii. Východisková funkcia obličky významne súvisela s filtráciou po roku. Relatívna zmena bola najvýraznejšia pri transplantácii obličky od menšej darkyne väčšiemu mužovi. Pri opačnej kombinácii pohlaví bola adaptácia malá alebo filtrácia klesla. [<a href="#zdroj-1">1</a>]</p>

<figure class="article-figure"><img src="img/zivy-darca-adaptacia-filtracie-velkost-prijemcu.webp" width="1584" height="990" alt="Anatomický model obličky s cievami a močovodom." loading="lazy" decoding="async"></figure>

<h2>Beztuková telesná hmota a poškodenie štepu</h2>

<p>Absolútny vzostup filtrácie koreloval s beztukovou telesnou hmotou príjemcu (r = 0,425). Podobný vzťah k celkovému množstvu tuku autori nezistili. V sledovaných ukazovateľoch vrátane albuminúrie a štrukturálnych zmien glomerulov nezachytili po roku presvedčivý obraz poškodenia maladaptívnou hyperfiltráciou. Negatívny nález v tomto čase však nevylučuje neskoršie poškodenie. [<a href="#zdroj-1">1</a>]</p>

<p>Staršia kohorta živých darcov a príjemcov takisto ukázala vzťah k pomeru telesných rozmerov. V jej viacpremennom modeli sa však samostatný vplyv pohlavia nepotvrdil. Obe práce teda podporujú fyziologickú adaptáciu na telesné rozmery príjemcu, kým samostatný význam pohlavia ostáva menej istý. Nové výsledky samy osebe neurčujú pravidlá výberu dvojice darca a príjemca. [<a href="#zdroj-1">1</a>, <a href="#zdroj-2">2</a>]</p>

<h2>Zdroje</h2>

<ol>
<li id="zdroj-1"><small><em>Brian J Nankivell, Andrew F P Chicco, Meena Shingde, Harry Robertson, Jennifer Li, Simon M Gruenewald. The effects of size and sex mismatch on kidney functional adaption following living donor kidney transplantation. Kidney Int. 2026, S0085-2538(26)00908-7. <a href="https://pubmed.ncbi.nlm.nih.gov/43064240/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2026.09.030" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2026.09.030</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253826009087" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-2"><small><em>H Tent, A T Lely, T J Toering, M R M San Giorgi, M Rook, S P M Lems, B G Hepkema, H S Hofker, R J Ploeg, J J Homan van der Heide, G J Navis. Donor kidney adapts to body dimensions of recipient: no influence of donor gender on renal function after transplantation. Am J Transplant. 2011, 11, 2173-80. <a href="https://pubmed.ncbi.nlm.nih.gov/21831156/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1111/j.1600-6143.2011.03687.x" target="_blank" rel="noopener noreferrer">DOI 10.1111/j.1600-6143.2011.03687.x</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S1600613522281209" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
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
    'log_prefix' => 'add_zivy-darca-adaptacia-filtracie-velkost-prijemcu_article',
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
