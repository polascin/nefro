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
    'title' => 'Ako sa overujú modely umelej inteligencie na predpovedanie progresie chronickej choroby obličiek',
    'slug' => 'umela-inteligencia-predikcia-progresie-choroby-obliciek',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Mnohé modely dokážu rozlíšiť pacientov s rozdielnou prognózou vo vlastnom súbore. Menej vieme o tom, ako odhadujú absolútne riziko v inej ambulancii.',
    'content' => <<<'HTML'
<p>Arrigoni a spolupracovníci zaradili do štruktúrovaného naratívneho prehľadu 35 prác publikovaných v rokoch 2020 až 2025. Väčšinou išlo o retrospektívne kohorty. Modely čerpali predovšetkým z elektronickej zdravotnej dokumentácie, laboratórnych výsledkov a pridružených ochorení. Líšili sa definíciou progresie aj časom, na ktorý sa predikcia vzťahovala. Priame poradie algoritmov podľa publikovaných výsledkov by preto bolo zavádzajúce. [<a href="#zdroj-1">1</a>]</p>

<figure class="article-figure"><img src="img/umela-inteligencia-predikcia-progresie-choroby-obliciek.webp" width="1584" height="990" alt="Schematické krivky vývoja filtrácie na monitore v ambulancii." loading="lazy" decoding="async"></figure>

<h2>Rozlíšenie rizika a rozhodnutie o starostlivosti</h2>

<p>Externé overenie uviedla približne štvrtina prác. Ešte iná otázka je kalibrácia. Ak model pripíše skupine pacientov určitú pravdepodobnosť zlyhania obličiek, mala by zodpovedať tomu, ako často u nich zlyhanie skutočne nastane. Samotné dobré poradie pacientov túto zhodu nezaručuje. Autori upozorňujú aj na zriedkavé hodnotenie prínosu pre klinické rozhodnutia. [<a href="#zdroj-1">1</a>]</p>

<p>Praktickým porovnávacím základom je rovnica založená na veku, pohlaví, odhadovanej glomerulovej filtrácii a albuminúrii. Pri rovnakom výslednom ukazovateli a rovnakom časovom horizonte možno skúmať, či zložitejší model zlepší rozhodnutie o príprave na náhradu funkcie obličiek. Prehľad takýto prínos v prospektívnej starostlivosti nepreukázal. [<a href="#zdroj-1">1</a>, <a href="#zdroj-2">2</a>]</p>

<h2>Zdroje</h2>

<ol>
<li id="zdroj-1"><small><em>Alberto Arrigoni, Matteo Suardi, Andrea Remuzzi, Anna Caroli. From Technical Performance to Clinical Impact: Challenges and Opportunities for AI Modelling of CKD Progression. Nephron. 2026, adtag022. <a href="https://pubmed.ncbi.nlm.nih.gov/43066646/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1159/nef/adtag022" target="_blank" rel="noopener noreferrer">DOI 10.1159/nef/adtag022</a> · <a href="https://academic.oup.com/nef/advance-article/doi/10.1159/nef/adtag022/9108732" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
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
    'log_prefix' => 'add_umela-inteligencia-predikcia-progresie-choroby-obliciek_article',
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
