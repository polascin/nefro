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
    'title' => 'Závažný relaps vaskulitídy asociovanej s ANCA a následné zlyhanie obličiek',
    'slug' => 'zavazny-relaps-anca-vaskulitidy-a-zlyhanie-obliciek',
    'excerpt' => 'Vo francúzskej kohorte pacientov s postihnutím obličiek sa závažný relaps spájal s vyšším následným rizikom zlyhania obličiek. Existujúce skóre slabo rozlišovali, u koho relaps nastane.',
    'author' => 'MUDr. Ľubomír Polaščín',
    'content' => <<<'HTML'
<p>V kohorte dospelých s obličkovým postihnutím pri vaskulitíde asociovanej s protilátkami proti cytoplazme neutrofilov (ANCA) prekonalo 107 zo 460 pacientov aspoň jeden závažný relaps. Obličky patrili k najčastejšie postihnutým orgánom, no pri relapse sa ochorenie mohlo prejaviť aj v orgáne, ktorý pri diagnóze postihnutý nebol. [1]</p>

<figure><img src="img/zavazny-relaps-anca-vaskulitidy-a-zlyhanie-obliciek.jpg" alt="Ilustračná kresba glomerulu s bunkovým polmesiačikom v Bowmanovom priestore." width="1584" height="990" loading="lazy"><figcaption>Ilustračný obrázok.</figcaption></figure>

<h2>Prvý relaps a ďalší priebeh</h2>

<p>Autori spätne vyhodnotili pacientov zo siedmich francúzskych centier, u ktorých sa ochorenie diagnostikovalo v rokoch 2000 až 2025. Pri mediáne sledovania 62 mesiacov zaznamenali 135 závažných relapsov. Z nich 83 (61 %) postihlo obličky. Desaťročná kumulatívna incidencia prvého závažného relapsu bola 31 % po zohľadnení úmrtia ako konkurenčnej udalosti. Tento odhad sa líši od jednoduchého podielu pacientov s relapsom počas rôzne dlhého sledovania. [1]</p>

<p>Pri hodnotení zlyhania obličiek autori zohľadnili okamih, keď pacient relaps prekonal. Upravený pomer hazardov po závažnom relapse bol 4,03 (95 % interval spoľahlivosti 2,03 až 8,00). Odhad sa vzťahuje na závažný relaps celkovo, teda aj na príhody mimo obličiek. Pri úmrtí sa štatisticky významná súvislosť nepreukázala. [1]</p>

<h2>Čo možno predvídať pri kontrole pacienta</h2>

<p>S relapsom súviseli okrem iného fenotyp granulomatózy s polyangiitídou, vyššia odhadovaná glomerulová filtrácia pri diagnóze a pozitivita ANCA počas sledovania. Existujúce skóre však dosiahli index konkordancie najviac 0,56. Aj najúspešnejší viacpremenný model využívajúci údaje z priebežných kontrol dosiahol len 0,71. Skupinové rozdiely teda poskytujú obmedzenú oporu pri odhade rizika konkrétneho pacienta. [1]</p>

<p>Usmernenie Kidney Disease: Improving Global Outcomes (KDIGO) uvádza pretrvávanie, vzostup alebo opätovnú pozitivitu ANCA medzi znakmi, ktoré možno pri hodnotení rizika zohľadniť. Výsledok patrí do súvisu s klinickým nálezom vrátane zmien v moči a vo funkcii obličiek. [2]</p>

<p>Počas sledovaného obdobia sa menili liečebné postupy a pri časti pacientov chýbali opakované laboratórne údaje. Pozorovanú súvislosť medzi udržiavacou liečbou azatioprínom a relapsom preto nemožno použiť ako priame porovnanie účinnosti liekov. [1]</p>

<h2>Zdroje</h2>

<ol>

<li><small><em>Victor Milon, Clément Samoreau, Alice Desouche, Nicolas Fage, Charlotte Boud&#x27;hors, Assia Djema, Nicolas Henry, Samuel Wacrenier, Jean-Philippe Coindre, Giorgina Barbara Piccoli, Elsa Vabret, Cécile Martin, Philippe Gatault, Emeline Vinatier, Jérémie Riou, Marie-Christine Copin, Jean-François Augusto, Benoît Brilland, Maine-Anjou Registry Research Group. Relapse of ANCA-Associated Vasculitis With Kidney Involvement: A Cohort Study. Am J Kidney Dis. 2026, online 17. 11. 2026. <a href="https://doi.org/10.1053/j.ajkd.2026.07.022" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2026.07.022</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43044903/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.sciencedirect.com/science/article/pii/S0272638626012357" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>

<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) ANCA Vasculitis Work Group. KDIGO 2024 Clinical Practice Guideline for the Management of Antineutrophil Cytoplasmic Antibody (ANCA)-Associated Vasculitis. Kidney Int. 2024; 105(3S):S71-S116. <a href="https://doi.org/10.1016/j.kint.2023.10.008" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.008</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38388102/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://kdigo.org/wp-content/uploads/2024/05/KDIGO-2024-ANCA-Vasculitis-Guideline.pdf" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>

</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_zavazny-relaps-anca-vaskulitidy-a-zlyhanie-obliciek_article',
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
