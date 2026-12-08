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
    'title' => 'Citrátová antikoagulácia s nízkou dávkou pri kontinuálnej náhrade funkcie obličiek',
    'slug' => 'citratova-antikoagulacia-nizka-davka-ckrt',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Stratégia citrátovej antikoagulácie s nízkou dávkou predĺžila životnosť filtra pri CKRT oproti liečbe bez antikoagulácie len o päť hodín, pri nízkom výskyte hypokalciémie a hromadenia citrátu.',
    'content' => <<<'HTML'
<p>Retrospektívna štúdia z Iowskej univerzitnej nemocnice hodnotila 724 filtrov u 386 kriticky chorých pacientov na kontinuálnej náhrade funkcie obličiek (CKRT). Stratégia regionálnej citrátovej antikoagulácie (RCA) s nízkou dávkou citrátu predĺžila životnosť filtra oproti liečbe bez antikoagulácie len o päť hodín, pri nízkom výskyte metabolických komplikácií. Životnosť filtra lepšie predpovedala vypočítaná koncentrácia citrátu pred filtrom než ionizované kalcium za filtrom. [1]</p>
<figure><img src="img/citratova-antikoagulacia-nizka-davka-ckrt.jpg" width="1600" height="1000" loading="lazy" alt="Mimotelový okruh s filtrom a vakmi s roztokmi pri lôžku na jednotke intenzívnej starostlivosti."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Regionálna citrátová antikoagulácia je odporúčaným prvým spôsobom antikoagulácie pri CKRT. Citrát viaže ionizované kalcium v mimotelovom okruhu a dávka sa obvykle titruje na cieľové ionizované kalcium za filtrom približne 1,0 až 1,4 mg/dl (0,25 až 0,35 mmol/l). [1]</p>
<p>Nemecké randomizované skúšanie RICH s 596 pacientmi porovnalo RCA s týmto cieľom so systémovým heparínom. Medián životnosti filtra bol 47 oproti 26 hodinám (rozdiel 15 hodín; 95 % interval spoľahlivosti od 11 do 20 hodín), 90-dňová mortalita sa významne nelíšila. [2] Vyššia dávka citrátu však zvyšuje riziko hypokalciémie, metabolickej alkalózy a hromadenia citrátu, najmä pri zlyhaní pečene. Preto niektoré centrá používajú šetrnejšie protokoly. [1]</p>
<h2>Metodika</h2>
<p>Retrospektívna kohortová štúdia jedného centra zahrnula dospelých pacientov na CKRT a pre každého pacienta prvé tri okruhy. Porovnávala RCA, systémový heparín a liečbu bez antikoagulácie. Primárnym ukazovateľom bola životnosť filtra, sekundárnymi filtre s trvaním pod 24 hodín, filtre, ktoré dosiahli maximálnu životnosť nad 70 hodín, hypokalciémia (systémové ionizované kalcium pod 3,5 mg/dl, teda 0,875 mmol/l) a hromadenie citrátu (pomer celkového a ionizovaného kalcia nad 2,5). Koncentráciu citrátu pred filtrom autori vypočítali z prietoku roztoku ACD-A a prietoku krvi. [1]</p>
<p>Obdobie štúdie uvádza abstrakt ako roky 2022 až 2024, metodika v plnom texte ako január 2023 až december 2024.</p>
<h2>Výsledky</h2>
<p>Pacienti boli ťažko chorí: medián skóre SOFA bol 12 a nemocničná mortalita 62 %. Citrát sa použil v 471 okruhoch (65 %), heparín v 92 (13 %) a 161 okruhov (22 %) bolo bez antikoagulácie. Medián prietoku krvi bol 150 ml/min a dávka CKRT 27 ml/kg/h. Medián ionizovaného kalcia za filtrom pri RCA bol 1,8 mg/dl, teda nad bežným cieľom. [1]</p>
<div class="table-responsive" role="region" aria-label="Životnosť filtra podľa antikoagulácie" tabindex="0">
<table>
<thead><tr><th scope="col">Antikoagulácia</th><th scope="col">Medián životnosti filtra (IQR)</th><th scope="col">Filtre nad 24 hodín</th></tr></thead>
<tbody>
<tr><th scope="row">Citrát s nízkou dávkou</th><td>32 h (od 14 do 58)</td><td>61 %</td></tr>
<tr><th scope="row">Heparín</th><td>38 h (od 23 do 63)</td><td>neuvedené</td></tr>
<tr><th scope="row">Bez antikoagulácie</th><td>27 h (od 13 do 47)</td><td>53 %</td></tr>
</tbody>
</table>
</div>
<p>Po úprave bola životnosť filtra s citrátom o 5,0 hodiny dlhšia ako bez antikoagulácie (95 % interval spoľahlivosti od 0,4 do 9,6). Hypokalciémiu malo 10,7 % citrátových okruhov oproti 7,7 % ostatných (p = 0,2) a pomer celkového a ionizovaného kalcia nad 2,5 sa vyskytol v 4,1 % oproti 2,2 % (p = 0,2). [1]</p>
<p>V rámci citrátových okruhov mali filtre v strednej a najvyššej tretine vypočítanej koncentrácie citrátu životnosť dlhšiu o 7,6 a 10,1 hodiny ako v najnižšej tretine. Najvyššia tretina ionizovaného kalcia za filtrom mala životnosť o 7,8 hodiny kratšiu, stredná sa od najnižšej nelíšila. Zaradenie okruhov do tretín podľa oboch ukazovateľov sa zhodovalo len v polovici prípadov. [1]</p>
<h2>Interpretácia</h2>
<p>Šetrný protokol bol metabolicky bezpečný, no za cenu menšieho prínosu pre životnosť filtra. Rozdiel piatich hodín oproti liečbe bez antikoagulácie je ďaleko od rozdielu 15 hodín oproti heparínu v skúšaní RICH, ktoré používalo bežný cieľ ionizovaného kalcia za filtrom. [1, 2] Nepriame porovnanie rôznych štúdií je však len orientačné.</p>
<p>Zaujímavý je nález, že dávku citrátu lepšie vystihuje vypočítaná koncentrácia citrátu pred filtrom než meranie ionizovaného kalcia za filtrom. Ak sa potvrdí, mohol by zjednodušiť titráciu a znížiť počet odberov z okruhu. Ide však o hypotézu z jedného centra, ktorá vyžaduje overenie.</p>
<p>Pre jednotky intenzívnej starostlivosti zo štúdie nevyplýva odporúčanie znižovať dávku citrátu. Ukazuje skôr, že znížením dávky sa výhoda citrátu zmenšuje, a pripomína, že na životnosť filtra vplýva aj cievny prístup, prietok krvi a filtračná frakcia.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Retrospektívny dizajn jedného centra bez randomizácie; voľbu antikoagulácie ovplyvňovalo riziko krvácania.</li>
<li>Nedostatočné údaje o príčine ukončenia okruhu, vrátane problémov s cievnym prístupom.</li>
<li>Koncentrácia citrátu pred filtrom bola vypočítaná, nie meraná.</li>
<li>Analýza iba prvých troch okruhov pacienta.</li>
<li>Nesúlad v uvedenom období štúdie medzi abstraktom a metodikou.</li>
</ul>
<h2>Záver</h2>
<p>Citrátová antikoagulácia s nízkou dávkou bola pri CKRT metabolicky bezpečná, no predlžovala životnosť filtra len mierne. Výsledok podporuje štandardné dávkovanie citrátu s dôsledným sledovaním a otvára otázku, či by titrácia podľa vypočítanej koncentrácie citrátu nebola spoľahlivejšia.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Naga Sumanth R Gopireddy, Imran Khawaja, Sahil Grover, Gwyndolyn M Radford, Mony Fraer, Jonathan M Nizar, Lisa M Antes, Benjamin R Griffin. Outcomes of a Low-Dose Regional Citrate Anticoagulation Strategy in Continuous Kidney Replacement Therapy. Kidney Med. 2026;8(12):101536. <a href="https://pubmed.ncbi.nlm.nih.gov/43022805/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.xkme.2026.101536" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.xkme.2026.101536</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2590059526002980" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Alexander Zarbock, Mira Küllmar, Detlef Kindgen-Milles, Carola Wempe, Joachim Gerss, Timo Brandenburger, Thomas Dimski, Bartosz Tyczynski, Michael Jahn, Nils Mülling, Martin Mehrländer, Peter Rosenberger, Gernot Marx, Tim Philipp Simon, Ulrich Jaschinski, Philipp Deetjen, Christian Putensen, Jens-Christian Schewe, Stefan Kluge, Dominik Jarczak, Torsten Slowinski, Marc Bodenstein, Patrick Meybohm, Stefan Wirtz, Onnen Moerer, Andreas Kortgen, Philipp Simon, Sean M Bagshaw, John A Kellum, Melanie Meersch, RICH Investigators and the Sepnet Trial Group. Effect of Regional Citrate Anticoagulation vs Systemic Heparin Anticoagulation During Continuous Kidney Replacement Therapy on Dialysis Filter Life Span and Mortality Among Critically Ill Patients With Acute Kidney Injury: A Randomized Clinical Trial. JAMA. 2020;324(16):1629-1639. <a href="https://pubmed.ncbi.nlm.nih.gov/33095849/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1001/jama.2020.18618" target="_blank" rel="noopener noreferrer">DOI 10.1001/jama.2020.18618</a> · <a href="https://jamanetwork.com/journals/jama/fullarticle/2771925" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'citratova-antikoagulacia-nizka-davka-ckrt',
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
