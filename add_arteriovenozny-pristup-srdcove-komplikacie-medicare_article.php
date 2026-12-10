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
    'title' => 'Srdcové komplikácie po vytvorení arteriovenózneho prístupu: 210 002 prístupov v Medicare',
    'slug' => 'arteriovenozny-pristup-srdcove-komplikacie-medicare',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Do roka po vytvorení fistuly alebo štepu bolo 40 % pacientov hospitalizovaných pre srdcové zlyhanie, pľúcnu hypertenziu alebo fibriláciu predsiení, po štepe častejšie ako po fistule.',
    'content' => <<<'HTML'
<p>Analýza 210 002 arteriovenóznych prístupov u pacientov programu Medicare s chronickým zlyhaním obličiek zistila, že do roka od vytvorenia arteriovenóznej fistuly (AVF) alebo štepu (AVG) bolo 40 % pacientov hospitalizovaných pre srdcové zlyhanie, pľúcnu hypertenziu alebo fibriláciu či flutter predsiení. Tieto hospitalizácie tvorili 61 % všetkých hospitalizácií. Štúdia neporovnávala pacientov s katétrom, preto neurčuje, aký podiel pripadá na samotný prístup. [1]</p>
<figure><img src="img/arteriovenozny-pristup-srdcove-komplikacie-medicare.jpg" width="1600" height="1000" loading="lazy" alt="Stetoskop na obväze položenom na nemocničnom vankúši."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Arteriovenózny prístup obchádza periférny cievny odpor a zvyšuje srdcový výdaj, objem krvi a end-diastolický objem ľavej komory. Pri prietoku prístupom nad 1,5 l/min alebo pri pomere prietoku prístupom a srdcového výdaja nad 0,30 stúpa riziko srdcového zlyhania s vysokým výdajom. Riešením môže byť operačné zúženie prístupu (banding) alebo jeho zrušenie. [3] Odporúčanie KDOQI 2019 pre cievny prístup zaviedlo koncept plánu ESKD Life-Plan, v ktorom sa voľba prístupu prispôsobuje celkovej situácii pacienta, nie jedinému pravidlu „najprv fistula“. [2]</p>
<h2>Metodika</h2>
<p>Retrospektívna kohortová štúdia použila úplné nároky Medicare fee-for-service na identifikáciu dospelých s chronickým zlyhaním obličiek, ktorým bola v rokoch 2017 až 2024 vytvorená AVF alebo AVG. Primárnym výsledkom bola hospitalizácia pre kompozitnú srdcovú udalosť (srdcové zlyhanie, pľúcna hypertenzia, fibrilácia alebo flutter predsiení) do jedného roka. Sekundárne výsledky zahŕňali kompozit do piatich rokov, jednotlivé zložky, hospitalizácie zo všetkých príčin a výkony na zníženie prietoku. Kumulatívnu incidenciu odhadli Fineove a Grayove modely konkurujúcich rizík. [1]</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Srdcové hospitalizácie do roka po vytvorení cievneho prístupu" tabindex="0">
<table>
<thead><tr><th scope="col">Hospitalizácia do 1 roka</th><th scope="col">AVF</th><th scope="col">AVG</th></tr></thead>
<tbody>
<tr><th scope="row">Kompozitná srdcová udalosť</th><td>39 %</td><td>44 %</td></tr>
<tr><th scope="row">Srdcové zlyhanie</th><td>33 %</td><td>37 %</td></tr>
<tr><th scope="row">Fibrilácia alebo flutter predsiení</th><td>19 %</td><td>21 %</td></tr>
<tr><th scope="row">Pľúcna hypertenzia</th><td>8 %</td><td>9 %</td></tr>
</tbody>
</table>
</div>
<p>Všetky rozdiely medzi AVF a AVG boli štatisticky významné (p &lt; 0,001). Fistúl bolo 147 709 (70 %), štepov 62 293 (30 %). Priemerný vek bol 66,3 roka a 43 % tvorili ženy. Pacienti so štepom mali na začiatku viac pridružených a kardiovaskulárnych ochorení. Vek nad 50 rokov, štep, predchádzajúca pľúcna hypertenzia a predsieňová arytmia boli nezávisle spojené s vyšším rizikom primárneho výsledku. [1]</p>
<h2>Interpretácia</h2>
<p>Vysoký podiel srdcových hospitalizácií neznamená, že ich spôsobil cievny prístup. Populácia hemodialyzovaných pacientov má vysoké kardiovaskulárne riziko z mnohých príčin, vrátane objemového preťaženia, anémie a kalcifikácií. Bez kontrolnej skupiny s katétrom alebo s plánovaným prístupom, ktorý sa nepoužíva, štúdia nevie oddeliť hemodynamický vplyv prístupu od prirodzeného priebehu choroby. [1]</p>
<p>Prakticky výsledok pripomína, že vytvorenie prístupu je aj kardiologická udalosť. Pri pacientovi so srdcovým zlyhaním, pľúcnou hypertenziou alebo fibriláciou predsiení sa ponúka voľba prístupu na predlaktí s nižším prietokom, sledovanie prietoku prístupom a srdcovej funkcie a včasné zúženie prístupu pri neprimerane vysokom prietoku. [1][3] Výber prístupu má zostať individuálny podľa princípov KDOQI. [2]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Administratívne údaje bez meraní prietoku prístupom a srdcového výdaja.</li>
<li>Chýba porovnanie s pacientmi bez arteriovenózneho prístupu.</li>
<li>Diagnózy z nárokov môžu nadhodnocovať alebo podhodnocovať pľúcnu hypertenziu a srdcové zlyhanie.</li>
<li>Článok vychádza z abstraktu, plný text nebol dostupný.</li>
</ul>
<h2>Záver</h2>
<p>Rok po vytvorení arteriovenózneho prístupu je obdobím s vysokým výskytom hospitalizácií pre srdcové zlyhanie a predsieňové arytmie, častejšie po štepe ako po fistule. Pri plánovaní prístupu u kardiálne rizikových pacientov treba zvažovať jeho hemodynamické dôsledky a sledovať prietok. [1][2][3]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Helena Smith, Chien-Yu Huang, Brett Salomon, Eric A Secemsky, Mohamad A Hussain. Cardiac Complications following Creation of Arteriovenous Access in Medicare Beneficiaries with ESKD. Kidney360. 2026. Online pred tlačou. <a href="https://pubmed.ncbi.nlm.nih.gov/43002475/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.34067/KID.0000001419" target="_blank" rel="noopener noreferrer">DOI 10.34067/KID.0000001419</a> · <a href="https://www.ovid.com/jnls/kidney360/fulltext/10.34067/kid.0000001419~cardiac-complications-following-creation-of-arteriovenous" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Charmaine E Lok, Thomas S Huber, Timmy Lee, Surendra Shenoy, Alexander S Yevzlin, Kenneth Abreo, Michael Allon, Arif Asif, Brad C Astor, Marc H Glickman, Janet Graham, Louise M Moist, Dheeraj K Rajan, Cynthia Roberts, Tushar J Vachharajani, Rudolph P Valentini, National Kidney Foundation. KDOQI Clinical Practice Guideline for Vascular Access: 2019 Update. Am J Kidney Dis. 2020;75(4 Suppl 2):S1-S164. <a href="https://pubmed.ncbi.nlm.nih.gov/32778223/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1053/j.ajkd.2019.12.001" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2019.12.001</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638619311370" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Bhavnish Bucktowarsing, Yael Vin, Edgar V Lerma. The Clinical Relevance and Management of High-Flow Arteriovenous Access. Adv Chronic Kidney Dis. 2020;27(3):214-218. <a href="https://pubmed.ncbi.nlm.nih.gov/32891305/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1053/j.ackd.2020.03.001" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ackd.2020.03.001</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S1548559520300434" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'arteriovenozny-pristup-srdcove-komplikacie-medicare',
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
