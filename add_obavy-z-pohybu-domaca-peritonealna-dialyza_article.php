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
    'title' => 'Obavy z pohybu pri domácej peritoneálnej dialýze',
    'slug' => 'obavy-z-pohybu-domaca-peritonealna-dialyza',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'V čínskej prierezovej štúdii súviseli výraznejšie obavy z pohybu najmä s príznakmi úzkosti a s krehkosťou. Dotazníkové skóre malo slabší vzťah k tomu, ako často pacienti podľa vlastných slov cvičili.',
    'content' => <<<'HTML'
<p>Na dvoch pracoviskách odpovedalo 223 pacientov liečených domácou peritoneálnou dialýzou na 17 otázok vychádzajúcich z dotazníka Tampa Scale for Kinesiophobia. Hlavným ukazovateľom bolo spojité skóre. Hranicu 37 bodov autori použili na opis súboru a v analýzach citlivosti. Dosiahlo ju 83,9 % účastníkov. Tento podiel preto nemožno interpretovať ako prevalenciu klinicky diagnostikovanej kineziofóbie. [<a href="#zdroj-1">1</a>]</p>

<figure class="article-figure"><img src="img/obavy-z-pohybu-domaca-peritonealna-dialyza.webp" width="1584" height="990" alt="Vychádzková obuv pri stoličke v domácnosti s peritoneálnou dialýzou." loading="lazy" decoding="async"></figure>

<h2>Obavy a skutočná pohybová aktivita</h2>

<p>Vyššie skóre sa vo viacpremennom modeli spájalo s príznakmi úzkosti a s krehkosťou. Súvislosti s predchádzajúcimi pádmi a s počtom komplikácií boli pri zmene analytického postupu menej stále. Vzťah medzi skóre obáv a udávanou frekvenciou cvičenia bol slabý, so Spearmanovým korelačným koeficientom −0,178. Dotazník o obavách a údaj o počte cvičení za týždeň teda zachytávajú rozdielne stránky pohybovej aktivity. [<a href="#zdroj-1">1</a>]</p>

<p>Prierezové usporiadanie neurčuje, či obavy predchádzali obmedzeniu pohybu alebo sa rozvinuli po ňom. Praktické odporúčania Medzinárodnej spoločnosti pre peritoneálnu dialýzu sa venujú prispôsobeniu pohybu okolnostiam liečby. Táto observačná práca dopĺňa dôvod pýtať sa aj na obavy pacienta, ale neskúšala účinnosť žiadnej pohybovej ani psychologickej intervencie. [<a href="#zdroj-1">1</a>, <a href="#zdroj-2">2</a>]</p>

<h2>Zdroje</h2>

<ol>
<li id="zdroj-1"><small><em>Aimin Qiao, Yan Wang, Yuanyuan Zhang, Guanglei Chen, Haihua Bu, Zhihao Zhang, Yaping Cai, Kaifu Zheng. Movement-related fear in home peritoneal dialysis: a cross-sectional study. J Nephrol. 2026, aajag283. <a href="https://pubmed.ncbi.nlm.nih.gov/43053679/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/joneph/aajag283" target="_blank" rel="noopener noreferrer">DOI 10.1093/joneph/aajag283</a> · <a href="https://academic.oup.com/joneph/advance-article/doi/10.1093/joneph/aajag283/9100944" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-2"><small><em>Paul N Bennett, Clara Bohm, Oksana Harasemiw, Leanne Brown, Iwona Gabrys, Dev Jegatheesan, David W Johnson, Kelly Lambert, Courtney J Lightfoot, Jennifer MacRae, Anthony Meade, Kristen Parker, Nicole Scholes-Robertson, Krista Stewart, Brett Tarca, Nancy Verdin, Angela Yee-Moon Wang, Madeleine Warren, Mike West, Deborah Zimmerman, Philip Kam-Tao Li, Stephanie Thompson. Physical activity and exercise in peritoneal dialysis: International Society for Peritoneal Dialysis and the Global Renal Exercise Network practice recommendations. Perit Dial Int. 2022, 42, 8-24. <a href="https://pubmed.ncbi.nlm.nih.gov/34743628/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1177/08968608211055290" target="_blank" rel="noopener noreferrer">DOI 10.1177/08968608211055290</a> · <a href="https://journals.sagepub.com/doi/10.1177/08968608211055290" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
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
    'log_prefix' => 'add_obavy-z-pohybu-domaca-peritonealna-dialyza_article',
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
