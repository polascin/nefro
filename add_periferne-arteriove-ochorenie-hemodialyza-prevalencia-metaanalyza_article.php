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
    'title' => 'Periférne artériové ochorenie u pacientov na hemodialýze: metaanalýza prevalencie',
    'slug' => 'periferne-arteriove-ochorenie-hemodialyza-prevalencia-metaanalyza',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Periférne artériové ochorenie má podľa členkovo-ramenného indexu približne štvrtina pacientov na hemodialýze, pri zobrazení dve pätiny. Prevalencia závisí od diagnostického kritéria.',
    'content' => <<<'HTML'
<p>Systematický prehľad a metaanalýza ukázali, že periférne artériové ochorenie (PAO) má podľa členkovo-ramenného indexu (ABI) približne štvrtina pacientov na hemodialýze. Pri zobrazovacích metódach to boli dve pätiny. Odhad prevalencie závisí najmä od použitého diagnostického kritéria. [1]</p>
<figure><img src="img/periferne-arteriove-ochorenie-hemodialyza-prevalencia-metaanalyza.jpg" width="1600" height="1000" loading="lazy" alt="Tlakomerová manžeta a dopplerovská sonda pri chodidle na vyšetrovacom lôžku."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>PAO je u pacientov na hemodialýze spojené s amputáciami, ranami, ktoré sa nehoja, a s vyššou mortalitou. Literatúra uvádza veľmi rozdielne prevalencie, lebo štúdie používajú rôzne definície: ABI, ultrazvuk, angiografiu alebo klinickú diagnózu. Metaanalýza sa pokúsila tieto údaje usporiadať a zhrnúť faktory spojené s PAO. [1]</p>
<h2>Metodika</h2>
<p>Autori prehľadali osem databáz vrátane čínskych (CNKI, Wanfang) do 8. apríla 2026. Zahrnuli prierezové a kohortové štúdie, ktoré uvádzali prevalenciu PAO alebo faktory s ním spojené u pacientov na hemodialýze. Použili modely s náhodnými efektmi a heterogenitu skúmali podskupinami, metaregresiou a analýzami citlivosti. [1]</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Prevalencia periférneho artériového ochorenia na hemodialýze podľa kritéria" tabindex="0">
<table>
<thead><tr><th scope="col">Diagnostické kritérium</th><th scope="col">Spojená prevalencia (95 % IS)</th></tr></thead>
<tbody>
<tr><th scope="row">ABI 0,9 a menej</th><td>23 % (20 až 26 %)</td></tr>
<tr><th scope="row">Ultrazvuk alebo iné zobrazenie</th><td>42 % (29 až 56 %)</td></tr>
<tr><th scope="row">Klinické kritériá</th><td>19 % (11 až 33 %)</td></tr>
</tbody>
</table>
</div>
<p>Heterogenitu vysvetľovali oblasť, kde štúdia prebiehala, a podiel mužov. S PAO boli spojené abdominálna obezita (OR 5,41), diabetes (OR 2,90), kardiovaskulárne ochorenie (OR 2,01), cerebrovaskulárne ochorenie (OR 1,91), mužské pohlavie (OR 1,70), fajčenie (OR 1,64) a hypertenzia (OR 1,34). Väčšina dôkazov pochádzala z prierezových štúdií a mala nízku alebo veľmi nízku istotu. [1]</p>
<h2>Interpretácia</h2>
<p>Rozdiel medzi prevalenciou podľa ABI a podľa zobrazenia má praktický význam. U pacientov na hemodialýze sú tepny dolných končatín často kalcifikované a mediokalcinóza môže ABI falošne zvyšovať. Normálny ABI preto ochorenie nevylučuje, a pri klinickom podozrení je namieste doplniť prstovo-ramenný index alebo ultrazvuk. Toto je klinická interpretácia, metaanalýza ju priamo netestovala. [1]</p>
<p>Zoznam rizikových faktorov sa prekrýva s bežnými kardiovaskulárnymi rizikami a autori upozorňujú, že asociácie nemožno vykladať kauzálne. Hodnotu má skôr ako pripomienka, ktorých pacientov treba aktívne vyšetrovať: diabetikov, fajčiarov a pacientov s inou aterosklerotickou chorobou. [1]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Prevažne prierezové štúdie s rôznymi definíciami PAO.</li>
<li>Vysoká heterogenita a nízka istota dôkazov.</li>
<li>Článok vychádza z abstraktu, plný text nebol dostupný.</li>
</ul>
<h2>Záver</h2>
<p>PAO má približne štvrtina až dve pätiny pacientov na hemodialýze, podľa toho, ako sa hľadá. Skríning založený len na ABI môže časť ochorenia prehliadnuť. [1]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Xiaodi Lou, Lili Wu, Jianuo Wei, Liyang Chang. Prevalence and associated factors of peripheral arterial disease in hemodialysis patients: a systematic review and meta-analysis. J Nephrol. 2026. Online pred tlačou. <a href="https://pubmed.ncbi.nlm.nih.gov/43070420/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/joneph/aajag278" target="_blank" rel="noopener noreferrer">DOI 10.1093/joneph/aajag278</a> · <a href="https://academic.oup.com/joneph/advance-article/doi/10.1093/joneph/aajag278/9115900" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'periferne-arteriove-ochorenie-hemodialyza-prevalencia-metaanalyza',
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
