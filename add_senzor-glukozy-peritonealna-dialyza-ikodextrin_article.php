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
    'title' => 'Kontinuálne monitorovanie glukózy pri peritoneálnej dialýze a hranice presnosti senzora',
    'slug' => 'senzor-glukozy-peritonealna-dialyza-ikodextrin',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Pri vstrebávaní glukózy z dialyzátu môžu jednotlivé merania glykémie prehliadnuť dlhšie obdobie hyperglykémie. Pri ikodextríne záleží aj na tom, čím údaj zo senzora overíme.',
    'content' => <<<'HTML'
<p>Kontinuálne monitorovanie glukózy (CGM) zachytáva zmeny koncentrácie glukózy v intersticiálnej tekutine počas dňa. Mathew v naratívnom prehľade vysvetľuje, kedy táto informácia pri peritoneálnej dialýze dopĺňa glykovaný hemoglobín a kapilárne merania. Upozorňuje aj na dôsledok systematickej chyby senzora. Ak prístroj ukazuje hodnoty príliš vysoko alebo príliš nízko, zmení sa aj vypočítaný podiel času v cieľovom rozmedzí. [<a href="#zdroj-1">1</a>]</p>

<figure class="article-figure"><img src="img/senzor-glukozy-peritonealna-dialyza-ikodextrin.webp" width="1584" height="990" alt="Senzor na kontinuálne monitorovanie glukózy na ramene." loading="lazy" decoding="async"></figure>

<h2>Výsledok platí pre konkrétny senzor</h2>

<p>Ng a spolupracovníci porovnali údaje zo senzora Guardian Sensor 3 s laboratórnym meraním venóznej glukózy u 30 ľudí s diabetom 2. typu na kontinuálnej ambulantnej peritoneálnej dialýze. V 941 pároch meraní bol priemerný absolútny relatívny rozdiel 10,4 %. Táto súhrnná miera neudáva smer odchýlky ani presnosť jedného merania pri podozrení na hypoglykémiu. [<a href="#zdroj-2">2</a>]</p>

<p>Pri ikodextríne má najlepšie doložené bezpečnostné riziko konkrétny pôvod. Maltóza môže skresliť výsledok glukomera s metódou, ktorá nie je špecifická pre glukózu. Taký výsledok je problematický aj pri overovaní alebo kalibrácii senzora. Prehľad upozorňuje na nedostatok osobitných validačných údajov u anurických pacientov s každodenným používaním ikodextrínu. Z malej štúdie jedného prístroja preto nemožno odvodiť všeobecný postup úpravy inzulínu. [<a href="#zdroj-1">1</a>, <a href="#zdroj-2">2</a>]</p>

<h2>Zdroje</h2>

<ol>
<li id="zdroj-1"><small><em>Gerry George Mathew. Continuous glucose monitoring in peritoneal dialysis: What the evidence supports and where it stops. Perit Dial Int. 2026, 8968608261508817. <a href="https://pubmed.ncbi.nlm.nih.gov/43066604/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1177/08968608261508817" target="_blank" rel="noopener noreferrer">DOI 10.1177/08968608261508817</a> · <a href="https://journals.sagepub.com/doi/10.1177/08968608261508817" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-2"><small><em>Jack K C Ng, James Ling, Andrea O Y Luk, Eric S H Lau, Ronald C W Ma, Philip K T Li, Cheuk Chun Szeto, Juliana C N Chan, Elaine Chow. Evaluation of a Fourth-Generation Subcutaneous Real-Time Continuous Glucose Monitor (CGM) in Individuals With Diabetes on Peritoneal Dialysis. Diabetes Care. 2023, 46, 1191-1195. <a href="https://pubmed.ncbi.nlm.nih.gov/37043824/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.2337/dc22-2348" target="_blank" rel="noopener noreferrer">DOI 10.2337/dc22-2348</a> · <a href="https://diabetesjournals.org/care/article/46/6/1191/148678/Evaluation-of-a-Fourth-Generation-Subcutaneous" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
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
    'log_prefix' => 'add_senzor-glukozy-peritonealna-dialyza-ikodextrin_article',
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
