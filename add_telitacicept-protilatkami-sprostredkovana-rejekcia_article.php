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
    'title' => 'Telitacicept pri protilátkami sprostredkovanej rejekcii transplantovanej obličky',
    'slug' => 'telitacicept-protilatkami-sprostredkovana-rejekcia',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Kontrolné biopsie po kombinovanej liečbe ukázali rozdielny vývoj zápalu. Malá séria z jedného pracoviska neumožňuje odhadnúť samostatný účinok telitaciceptu.',
    'content' => <<<'HTML'
<p>Ye a spolupracovníci retrospektívne hodnotili desať príjemcov obličky s biopsiou potvrdenou aktívnou alebo chronickou aktívnou protilátkami sprostredkovanou rejekciou. Telitacicept dostávali najmenej šesť mesiacov popri štandardnej antirejekčnej liečbe. Liek viaže dva faktory podporujúce B-lymfocyty. Biologické zdôvodnenie však samo osebe nehovorí, či takýto zásah predĺži prežívanie štepu. [<a href="#zdroj-1">1</a>]</p>

<figure class="article-figure"><img src="img/telitacicept-protilatkami-sprostredkovana-rejekcia.webp" width="1584" height="990" alt="Neoznačená injekčná liekovka v transplantačnej ambulancii." loading="lazy" decoding="async"></figure>

<h2>Funkcia štepu a opakovaná biopsia</h2>

<p>Počas sledovania dlhšieho ako dva roky zostala odhadovaná glomerulová filtrácia v rozmedzí ±20 % oproti východiskovej hodnote u siedmich pacientov. Pri kontrolnej biopsii do jedného roka už päť príjemcov nespĺňalo banffské kritériá protilátkami sprostredkovanej rejekcie. U štyroch pretrvával mikrovaskulárny zápal. Pokles jeho skóre z 3,5 na 2,0 nedosiahol štatistickú významnosť (p = 0,063). [<a href="#zdroj-1">1</a>]</p>

<p>Pretrvávanie zápalu pomáha vysvetliť, prečo stabilná filtrácia nestačí na hodnotenie histologickej odpovede. Súčasne klesli koncentrácie imunoglobulínov a vyskytli sa infekčné komplikácie. Výber pacientov s dostatočne dlhou liečbou a opakovanou biopsiou spolu s chýbajúcou kontrolnou skupinou obmedzuje závery o prínose aj bezpečnosti. Expertný konsenzus transplantačnej spoločnosti upozorňuje na slabú dôkazovú základňu liečby tejto formy rejekcie. [<a href="#zdroj-1">1</a>, <a href="#zdroj-2">2</a>]</p>

<h2>Zdroje</h2>

<ol>
<li id="zdroj-1"><small><em>Qianqian Ye, Bisong Zhu, Changhao Huang, Bo Yang, Lielin Wu, Peng Jin, Wei Lin, Weiyuan Wang, Meng Meng, Xiang Ding. Telitacicept for Antibody-Mediated Rejection in Kidney Transplantation: A Retrospective Real-World Study. J Nephrol. 2026, aajag284. <a href="https://pubmed.ncbi.nlm.nih.gov/43066959/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/joneph/aajag284" target="_blank" rel="noopener noreferrer">DOI 10.1093/joneph/aajag284</a> · <a href="https://academic.oup.com/joneph/advance-article/doi/10.1093/joneph/aajag284/9108783" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-2"><small><em>Carrie A Schinstock, Roslyn B Mannon, Klemens Budde, Anita S Chong, Mark Haas, Stuart Knechtle, Carmen Lefaucheur, Robert A Montgomery, Peter Nickerson, Stefan G Tullius, Curie Ahn, Medhat Askar, Marta Crespo, Steven J Chadban, Sandy Feng, Stanley C Jordan, Kwan Man, Michael Mengel, Randall E Morris, Inish O&#x27;Doherty, Binnaz H Ozdemir, Daniel Seron, Anat R Tambur, Kazunari Tanabe, Jean-Luc Taupin, Philip J O&#x27;Connell. Recommended Treatment for Antibody-mediated Rejection After Kidney Transplantation: The 2019 Expert Consensus From the Transplantion Society Working Group. Transplantation. 2020, 104, 911-922. <a href="https://pubmed.ncbi.nlm.nih.gov/31895348/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1097/TP.0000000000003095" target="_blank" rel="noopener noreferrer">DOI 10.1097/TP.0000000000003095</a> · <a href="https://journals.lww.com/10.1097/TP.0000000000003095" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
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
    'log_prefix' => 'add_telitacicept-protilatkami-sprostredkovana-rejekcia_article',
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
