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
    'title' => 'Dávka kontinuálnej náhrady funkcie obličiek a mortalita: analýza MIMIC-IV',
    'slug' => 'davka-ckrt-mortalita-mimic-iv',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'U 2265 kriticky chorých bola dávka CKRT do 25 ml/kg/h spojená s nižšou 90-dňovou mortalitou ako vyššia dávka. Randomizované skúšania RENAL a ATN prínos vyššej dávky tiež nepotvrdili.',
    'content' => <<<'HTML'
<p>Retrospektívna analýza databázy MIMIC-IV s 2265 kriticky chorými zistila nižšiu 90-dňovú mortalitu pri nízkej (pod 20 ml/kg/h) a strednej (20 až 25 ml/kg/h) dávke kontinuálnej náhrady funkcie obličiek (CKRT) ako pri dávke nad 25 ml/kg/h. Najnižšia mortalita bola pri dávke 15 až 19,9 ml/kg/h. Ide o observačné údaje, ktoré randomizované skúšania nenahrádzajú. [1]</p>
<figure><img src="img/davka-ckrt-mortalita-mimic-iv.jpg" width="1600" height="1000" loading="lazy" alt="Prístroj na kontinuálnu náhradu funkcie obličiek pri lôžku na jednotke intenzívnej starostlivosti."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Odporúčanie KDIGO pre akútne poškodenie obličiek odporúča dodanú dávku CKRT 20 až 25 ml/kg/h. [1] Vychádza z dvoch veľkých randomizovaných skúšaní. V skúšaní RENAL s 1508 pacientmi mala dávka 40 a 25 ml/kg/h rovnakú 90-dňovú mortalitu (44,7 % v oboch skupinách) a vyššia dávka spôsobovala častejšiu hypofosfatémiu. [2] Skúšanie ATN s 1124 pacientmi neukázalo prínos intenzívnej liečby (35 ml/kg/h pri CKRT) oproti menej intenzívnej (20 ml/kg/h); 60-dňová mortalita bola 53,6 % a 51,5 %. [3] Dávky pod 20 ml/kg/h sa v randomizovaných skúšaniach nehodnotili.</p>
<h2>Metodika</h2>
<p>Autori rozdelili pacientov podľa dodanej dávky na nízku (pod 20 ml/kg/h), strednú (20 až 25 ml/kg/h) a vysokú (nad 25 ml/kg/h). Koncovým ukazovateľom bola mortalita do 90 dní od začatia CKRT. Použili Coxovu regresiu s váhovaním podľa multinomického skóre náchylnosti a vzťah dávky a účinku modelovali kubickými splajnmi. [1]</p>
<h2>Výsledky</h2>
<p>Nízku dávku dostalo 275 pacientov (12,1 %), strednú 478 (21,1 %) a vysokú 1512 (66,8 %). V porovnaní s vysokou dávkou bol pomer rizík úmrtia 0,62 (95 % IS 0,51 až 0,76) pri nízkej a 0,79 (0,68 až 0,91) pri strednej dávke. Vzťah bol pri dávkach do 35 ml/kg/h nelineárny a najnižšia mortalita sa objavila v pásme 15 až 19,9 ml/kg/h. [1]</p>
<h2>Interpretácia</h2>
<p>Asociácia môže mať jednoduchšie vysvetlenie ako škodlivosť vyššej dávky. Dodaná dávka v ml/kg/h závisí od hmotnosti, prerušení liečby a predpisu. Kriticky chorí s ťažkou acidózou, hyperkaliémiou alebo multiorgánovým zlyhaním dostávajú často vyššie dávky práve preto, že sú chorší. Skóre náchylnosti z dát intenzívnej starostlivosti nezachytí všetky tieto rozhodnutia. [1]</p>
<p>Zo štúdie neplynie, že by sa mala predpisovať dávka pod 20 ml/kg/h. Podporuje však poznatok zo skúšaní RENAL a ATN, že zvyšovanie dávky nad odporúčané pásmo neprináša prínos a zvyšuje straty fosfátu, liekov a nutrientov. Pásmo tesne pod 20 ml/kg/h by si zaslúžilo randomizované overenie. [1][2][3]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Jednocentrová databáza z USA, retrospektívny dizajn s rizikom skreslenia indikáciou.</li>
<li>Dávka priradená podľa dodanej, nie predpísanej hodnoty; možná nepresnosť hmotnosti.</li>
<li>Článok vychádza z abstraktu, plný text nebol dostupný.</li>
</ul>
<h2>Záver</h2>
<p>V MIMIC-IV bola dávka CKRT do 25 ml/kg/h spojená s nižšou mortalitou ako vyššia dávka. Výsledok podporuje dodržiavanie pásma 20 až 25 ml/kg/h a vyhýbanie sa zbytočne vysokým dávkam; nižšie dávky treba najprv overiť v skúšaní. [1][2][3]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Binh Van Tran, Phi Yen Huynh, Bao Bui Hoang, Chih-Chin Kao, Tu Tuan Tran, Sejoong Kim. Association between Continuous Kidney Replacement Therapy Intensity and Mortality in Critically Ill Patients: A Retrospective Cohort Study from the MIMIC-IV Database. Blood Purif. 2026;55(11):733-745. <a href="https://pubmed.ncbi.nlm.nih.gov/43160267/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1159/000552963" target="_blank" rel="noopener noreferrer">DOI 10.1159/000552963</a> · <a href="https://academic.oup.com/bpu/article/55/11/733/9205011" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>RENAL Replacement Therapy Study Investigators, Rinaldo Bellomo, Alan Cass, Louise Cole, Simon Finfer, Martin Gallagher, Serigne Lo, Colin McArthur, Shay McGuinness, John Myburgh, Robyn Norton, Carlos Scheinkestel, Steve Su. Intensity of continuous renal-replacement therapy in critically ill patients. N Engl J Med. 2009;361(17):1627-38. <a href="https://pubmed.ncbi.nlm.nih.gov/19846848/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa0902413" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa0902413</a> · <a href="https://www.nejm.org/doi/abs/10.1056/NEJMoa0902413" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>VA/NIH Acute Renal Failure Trial Network, Paul M Palevsky, Jane Hongyuan Zhang, Theresa Z O&#x27;Connor, Glenn M Chertow, Susan T Crowley, Devasmita Choudhury, Kevin Finkel, John A Kellum, Emil Paganini, Roland M H Schein, Mark W Smith, Kathleen M Swanson, B Taylor Thompson, Anitha Vijayan, Suzanne Watnick, Robert A Star, Peter Peduzzi. Intensity of renal support in critically ill patients with acute kidney injury. N Engl J Med. 2008;359(1):7-20. <a href="https://pubmed.ncbi.nlm.nih.gov/18492867/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa0802639" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa0802639</a> · <a href="https://www.nejm.org/doi/abs/10.1056/NEJMoa0802639" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'davka-ckrt-mortalita-mimic-iv',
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
