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
    'title' => 'Trojročné riziko zlyhania obličiek v nefrologickej ambulancii',
    'slug' => 'riziko-zlyhania-obliciek-trojrocny-model',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Model pre pacientov v štádiách G3a až G4 spája proteinúriu s ďalšími bežnými nálezmi. Najdôležitejšou skúškou bolo overenie v inej ambulantnej populácii.',
    'content' => <<<'HTML'
<p>Provenzano a spolupracovníci vychádzali z prospektívne sledovanej skupiny 3 957 pacientov s chronickou chorobou obličiek, ktorí ešte nepotrebovali dialýzu a aspoň šesť mesiacov boli v nefrologickej starostlivosti. Pri zostavovaní modelu pracovali s celkovou bielkovinou v moči za 24 hodín. V ambulancii preto nemožno do tejto premennej priamo dosadiť pomer albumínu ku kreatinínu v jednorazovej vzorke moču. [<a href="#zdroj-1">1</a>]</p>

<figure class="article-figure"><img src="img/riziko-zlyhania-obliciek-trojrocny-model.webp" width="1584" height="990" alt="Uzavretá nádoba na zber moču za 24 hodín v laboratóriu." loading="lazy" decoding="async"></figure>

<h2>Čo vyjadruje C-index</h2>

<p>Do modelu vstúpili vek, pohlavie, systolický tlak krvi, odhadovaná glomerulová filtrácia, proteinúria, hemoglobín, sérový vápnik a fosfát, kardiovaskulárne ochorenie a užívanie inhibítorov systému renín-angiotenzín-aldosterón. Pri vnútornom overení dosiahol C-index 0,85 (95 % interval spoľahlivosti 0,83 až 0,87). U 309 pacientov z Groningenu dosiahol 0,82. Ukazovateľ vyjadruje schopnosť modelu správne zoradiť pacientov podľa rizika. [<a href="#zdroj-1">1</a>]</p>

<p>Pre rozhovor o budúcej dialýze záleží aj na tom, či vypočítaná pravdepodobnosť zodpovedá skutočnému výskytu zlyhania. Tangriho práca pri vývoji rovníc pre zlyhanie obličiek posudzovala aj túto zhodu. Z publikovaných hodnôt C-indexu v rôznych kohortách sa nedá určiť, ktorý model poskytne presnejší odhad konkrétnemu pacientovi. Údaj o liečbe v prognostickom modeli navyše nevyjadruje jej kauzálny účinok. [<a href="#zdroj-1">1</a>, <a href="#zdroj-2">2</a>]</p>

<h2>Zdroje</h2>

<ol>
<li id="zdroj-1"><small><em>Michele Provenzano, Sok Cin Tye, Giulia Capitoli, Lilio Hu, Tamas Szili-Torok, Martin H De Borst, Roberta Arena, Rosita Greco, Chiara Ruotolo, Carlo Garofalo, Silvio Borrelli, Roberto Minutolo, Gianluigi Zaza, Luca De Nicola. RISK SCORE FOR ONSET OF KIDNEY FAILURE IN PATIENTS WITH CHRONIC KIDNEY DISEASE. Am J Nephrol. 2026, ablag038. <a href="https://pubmed.ncbi.nlm.nih.gov/43066591/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1159/ajn/ablag038" target="_blank" rel="noopener noreferrer">DOI 10.1159/ajn/ablag038</a> · <a href="https://academic.oup.com/ajn/advance-article/doi/10.1159/ajn/ablag038/9108609" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-2"><small><em>Navdeep Tangri, Lesley A Stevens, John Griffith, Hocine Tighiouart, Ognjenka Djurdjev, David Naimark, Adeera Levin, Andrew S Levey. A predictive model for progression of chronic kidney disease to kidney failure. JAMA. 2011, 305, 1553-9. <a href="https://pubmed.ncbi.nlm.nih.gov/21482743/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1001/jama.2011.451" target="_blank" rel="noopener noreferrer">DOI 10.1001/jama.2011.451</a> · <a href="http://jama.jamanetwork.com/article.aspx?doi=10.1001/jama.2011.451" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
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
    'log_prefix' => 'add_riziko-zlyhania-obliciek-trojrocny-model_article',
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
