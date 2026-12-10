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
    'title' => 'Transplantácia obličiek en bloc od malých detských darcov dospelým príjemcom',
    'slug' => 'transplantacia-en-bloc-detski-darcovia-dospeli-prijemcovia',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'V Holandsku malo 27 príjemcov obličiek en bloc od malých detských darcov po desiatich rokoch podobné prežívanie štepu ako príjemcovia štandardnej obličky, 76 % oproti 77 %. Prvý rok bol horší.',
    'content' => <<<'HTML'
<p>Holandská multicentrická štúdia ukázala, že 27 dospelých príjemcov, ktorí dostali obe obličky od malého detského darcu naraz (transplantácia en bloc), malo po desiatich rokoch podobné prežívanie štepu ako 106 spárovaných príjemcov štandardnej obličky od zosnulého darcu: 76 % oproti 77 %. [1]</p>
<figure><img src="img/transplantacia-en-bloc-detski-darcovia-dospeli-prijemcovia.jpg" width="1600" height="1000" loading="lazy" alt="Chirurgické nástroje usporiadané na sterilnom stolíku v operačnej sále."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Obličky od veľmi malých detských darcov sa často nevyužívajú, lebo transplantácia jednej malej obličky dospelému je technicky aj funkčne riziková. Pri technike en bloc sa transplantujú obe obličky spolu so segmentom aorty a dolnej dutej žily. Funkčná masa je tak väčšia a anastomózy sa robia na väčších cievach. Hlavným rizikom zostáva trombóza štepu. [1]</p>
<h2>Metodika</h2>
<p>Retrospektívna kohorta zahŕňala dospelých príjemcov transplantácie en bloc zo štyroch holandských transplantačných centier. Porovnávacou skupinou bolo 106 spárovaných príjemcov štandardnej obličky od zosnulého darcu. Primárnym ukazovateľom bolo prežívanie štepu so zohľadnením úmrtí; sekundárnymi prežívanie pacienta, kreatinín a pooperačné komplikácie. Podskupiny sa hodnotili podľa skúsenosti centra a hmotnosti darcu (do 10 kg a nad 10 kg). Medián sledovania bol 3,2 roka. [1]</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Prežívanie štepu po transplantácii en bloc a štandardnej transplantácii" tabindex="0">
<table>
<thead><tr><th scope="col">Čas</th><th scope="col">En bloc (n = 27)</th><th scope="col">Štandardná (n = 106)</th></tr></thead>
<tbody>
<tr><th scope="row">1 rok</th><td>0,81 (0,67 až 0,98)</td><td>0,91 (0,86 až 0,97)</td></tr>
<tr><th scope="row">5 rokov</th><td>0,76 (0,60 až 0,95)</td><td>0,86 (0,79 až 0,94)</td></tr>
<tr><th scope="row">10 rokov</th><td>0,76 (0,60 až 0,95)</td><td>0,77 (0,66 až 0,90)</td></tr>
</tbody>
</table>
</div>
<p>Rozdiely neboli štatisticky významné. Medián veku darcov bol 1 rok oproti 56 rokom. Trombóza štepu sa vyskytla u 2 príjemcov en bloc (7 %) a u 6 príjemcov štandardnej obličky (6 %). Pri darcoch nad 10 kg bolo ročné prežívanie štepu 0,88, pri darcoch do 10 kg 0,72 (p = 0,34). Prežívanie pacientov aj pooperačné komplikácie boli porovnateľné. [1]</p>
<h2>Interpretácia</h2>
<p>Krivky naznačujú typický priebeh: vyššie riziko včasnej straty štepu, po ktorom štep od malého darcu rastie a jeho dlhodobé prežívanie dobieha štandardnú obličku. Pri 27 pacientoch však „bez významného rozdielu“ neznamená rovnocennosť; rozdiel 10 percentuálnych bodov po prvom roku je klinicky podstatný a štúdia ho nemala silu potvrdiť ani vylúčiť. [1]</p>
<p>Pre transplantačné programy je výsledok argumentom, aby obličky od malých detských darcov neodmietali automaticky, ak má centrum skúsenosti s technikou en bloc. Nižšia hmotnosť darcu a menšia skúsenosť centra sú faktory, ktoré si zaslúžia opatrnosť. [1]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Malý počet transplantácií en bloc, nedostatočná štatistická sila.</li>
<li>Retrospektívny dizajn s možným skreslením výberom príjemcov.</li>
<li>Skúsenosť centra meraná len počtom výkonov.</li>
</ul>
<h2>Záver</h2>
<p>Transplantácia obličiek en bloc od malých detských darcov dospelým mala v Holandsku dlhodobé prežívanie štepu podobné štandardnej transplantácii, pri trochu horšom prvom roku. Môže rozšíriť počet darcov v skúsených centrách. [1]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Haichen Yan, Judith Kal-van Gestel, Yitian Fang, Jacqueline van de Wetering, Luuk B Hilbrands, Michiel C Warlé, Jan-Stephan F Sanders, Cyril Moers, Martinus H L Christiaans, Jan Willem H C Daemen, Hendrikus J A N Kimenai, Ron W F de Bruin, Robert C Minnee. Outcomes of En Bloc Kidney Transplantation From Small Pediatric Donors to Adult Recipients: A Nationwide Multicenter Retrospective Study. Kidney Med. 2026;8(12):101566. <a href="https://pubmed.ncbi.nlm.nih.gov/43106767/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.xkme.2026.101566" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.xkme.2026.101566</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2590059526003286" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'transplantacia-en-bloc-detski-darcovia-dospeli-prijemcovia',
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
