<?php

if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

$articles = [[
    'title' => 'Monotypové depozity pri PGNMID. Čo možno z biopsie usúdiť o pôvode imunoglobulínu?',
    'slug' => 'pgnmid-monotypove-depozita-navrh-klasifikacie',
    'excerpt' => 'Medzinárodná skupina navrhuje zmenu názvu PGNMID a rozlíšenie foriem podľa vzťahu k monoklonovej gamapatii. Dôvodom sú najmä nové údaje o pôvode depozít IgG3.',
    'author' => 'MUDr. Ľubomír Polaščín',
    'content' => <<<'HTML'
<p>Pri proliferatívnej glomerulonefritíde s monoklonovými imunoglobulínovými depozitmi (PGNMID) sa v glomeruloch nachádzajú neorganizované depozity imunoglobulínu jedného typu. Slovo „monoklonové“ v tradičnom názve však pripisuje imunoglobulínu pôvod v jedinom bunkovom klone. Nasr a spoluautori navrhujú používať slovo „monotypové“, ktoré opisuje vlastnosť pozorovanú pri imunofluorescencii a ponecháva otázku pôvodu otvorenú. [1]</p>

<figure><img src="img/pgnmid-monotypove-depozita-navrh-klasifikacie.jpg" alt="Ilustrácia granulárnej zelenej fluorescencie v glomerule pri imunofluorescenčnom vyšetrení." width="1584" height="990" loading="lazy"><figcaption>Ilustračný obrázok.</figcaption></figure>

<h2>Prečo je podtrieda IgG3 osobitná</h2>

<p>V štúdii, z ktorej návrh vychádza, Javaugue a spoluautori vyšetrili 56 pacientov. U 41 z nich patrili depozity do podtriedy IgG3 imunoglobulínu G. Citlivé sekvenovanie repertoáru imunoglobulínov zachytilo zodpovedajúci klon v kostnej dreni len u štyroch z týchto 41 pacientov. Nezachytenie klonu samo osebe jeho existenciu nevylučuje. [2]</p>

<p>Pri siedmich prípadoch s depozitmi IgG3 kappa bez preukázaného klonu autori vyšetrili priamo tkanivo protilátkami proti variabilným oblastiam ľahkých reťazcov. Depozity reagovali so všetkými testovanými podskupinami kappa. V tejto podskupine teda obmedzenie na ľahký reťazec kappa pri bežnej imunofluorescencii zahŕňalo molekuly rôzneho pôvodu. Záver nemožno rozšíriť na každý nález IgG3. [2]</p>

<h2>Čo má obsahovať bioptický nález</h2>

<p>Expertná skupina navrhuje uvádzať triedu imunoglobulínu a pri depozitoch IgG aj jeho podtriedu. Pri forme s izolovanými ľahkými reťazcami a u starších pacientov s depozitmi IgG1 sa monoklonová gamapatia zisťuje častejšie. Rovnaký všeobecný opis monotypových depozít tak môže sprevádzať odlišný hematologický nález. [1]</p>

<p>Navrhované členenie odlišuje PGNMID súvisiacu s monoklonovou gamapatiou renálneho významu (MGRS) od PGNMID bez tohto vzťahu. Pre nefrológa a hematológa je podstatná zhoda medzi nálezom v obličke a preukázaným klonom. Ide o expertný návrh klasifikácie. Práca neporovnávala liečebné stratégie a samotná podtrieda imunoglobulínu neposkytuje dostatočný podklad na voľbu liečby cielenej na klon. [1, 2]</p>

<h2>Zdroje</h2>

<ol>

<li><small><em>Samih H Nasr, Christophe Sirac, Vincent Javaugue, Lihong Bu, Vivette D D&#x27;Agati, Angela Dispenzieri, Virginie Royal, Efstathios Kastritis, Nelson Leung, behalf of the International Kidney and Monoclonal Gammopathy Research Group. Proliferative Glomerulonephritis with &quot;Monoclonal&quot; Immunoglobulin Deposits: Time for Revising the Name and a New Classification. Kidney Int. 2026, online 20. 11. 2026. <a href="https://doi.org/10.1016/j.kint.2026.07.042" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2026.07.042</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43064239/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.sciencedirect.com/science/article/pii/S0085253826009634" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>

<li><small><em>Vincent Javaugue, Virginie Pascal, Samih H Nasr, Sébastien Bender, Paco Derouault, Surendra Dasari, Benjamin J Madden, M Cristine Charlesworth, Lionel Karlin, Céline Lebas, Marc Ulrich, Viviane Gnemmi, Jean-Michel Goujon, Murielle Roussel, Arnaud Jaccard, Nelson Leung, Christophe Sirac, Frank Bridoux. Revisiting proliferative glomerulonephritis with monoclonal immunoglobulin deposits through immunoglobulin repertoire sequencing. Kidney Int. 2025; 108(6):1146-1157. <a href="https://doi.org/10.1016/j.kint.2025.07.039" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2025.07.039</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41005569/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.sciencedirect.com/science/article/pii/S0085253825007513" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>

</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_pgnmid-monotypove-depozita-navrh-klasifikacie_article',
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
