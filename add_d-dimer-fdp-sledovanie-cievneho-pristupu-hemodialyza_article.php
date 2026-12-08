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
    'title' => 'D-dimér a FDP pri sledovaní cievneho prístupu na hemodialýze',
    'slug' => 'd-dimer-fdp-sledovanie-cievneho-pristupu-hemodialyza',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Prehľad hodnotí D-dimér a produkty degradácie fibrínu pri sledovaní cievneho prístupu. Dôkazy sú malé a nejednotné, oba ukazovatele patria iba ako doplnok k ultrazvuku a meraniu prietoku.',
    'content' => <<<'HTML'
<p>Naratívny prehľad v časopise Blood Purification hodnotí, či D-dimér a produkty degradácie fibrinogénu a fibrínu môžu pomôcť pri sledovaní cievneho prístupu na hemodialýze. Záver je zdržanlivý: dôkazy sú malé a nejednotné, opakované merania pred dialýzou môžu mať väčšiu výpovednú hodnotu ako jednorazová hodnota a oba ukazovatele patria iba ako doplnok k ultrazvuku, meraniu prietoku a klinickému vyšetreniu. [1]</p>
<figure><img src="img/d-dimer-fdp-sledovanie-cievneho-pristupu-hemodialyza.jpg" width="1600" height="1000" loading="lazy" alt="Fibrínová sieť so zachytenými červenými krvinkami v trojrozmernom zobrazení."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Prečo sa o biomarkeroch vôbec uvažuje</h2>
<p>Dysfunkcia cievneho prístupu je jednou z hlavných príčin chorobnosti a opakovaných zákrokov na hemodialýze a trombóza je jej bezprostrednou udalosťou. D-dimér a produkty degradácie fibrinogénu a fibrínu (fibrin(ogen) degradation products, FDP) sú lacné, široko dostupné laboratórne ukazovatele obratu fibrínu. Ak by spoľahlivo signalizovali hroziacu trombózu, mohli by doplniť sledovanie prístupu. V praxi sa však na tento účel nepoužívajú a pri hemodialýze sa ťažko interpretujú. [1]</p>
<h2>Čo prehľad zhŕňa</h2>
<p>Li a spolupracovníci najprv opisujú biologické pozadie. Hemodialyzovaný pacient má podľa nich protrombotický a hypofibrinolytický profil, na ktorom sa podieľa endotelová dysfunkcia pri urémii, chronický zápal a kontakt krvi s mimotelovým okruhom. Hodnoty D-diméru a FDP preto odrážajú aj procesy, ktoré so samotným prístupom nesúvisia. [1]</p>
<p>Klinické štúdie, ktoré spájajú D-dimér a FDP s výsledkami arteriovenóznych fistúl, graftov a katétrov, sú podľa autorov väčšinou malé a nejednotné v laboratórnych metódach, v čase odberu aj v definíciách výsledkov. Opakované merania pred dialýzou môžu poskytnúť zmysluplnejší obraz o vývoji u konkrétneho pacienta než jednorazová hodnota. Priame longitudinálne dôkazy špecificky pre cievny prístup však zostávajú obmedzené. [1]</p>
<h2>Hlavné prekážky interpretácie</h2>
<ul>
<li>Rozdielne metódy stanovenia a jednotky D-diméru, ktoré bránia prenosu hraničných hodnôt medzi laboratóriami.</li>
<li>Vplyv zápalu, interkurentných ochorení a ďalších systémových stavov, ktoré so stavom prístupu nesúvisia.</li>
<li>Nejednotný čas odberu vzhľadom na dialyzačné sedenie a antikoaguláciu.</li>
<li>Chýbajúce prospektívne štúdie, ktoré by biomarkery porovnali so zobrazovacím vyšetrením ako referenčným štandardom.</li>
</ul>
<p>Autori z toho vyvodzujú, že D-dimér a FDP patria do kontextu, nie do rozhodovacieho algoritmu. Majú sa čítať spolu s meraním prietoku prístupom, duplexným ultrazvukom a klinickým vyšetrením, nie ako samostatný nástroj sledovania. [1]</p>
<h2>Súvislosť s odporúčaniami</h2>
<p>Postoj prehľadu je v súlade so širším vývojom v sledovaní cievneho prístupu. Odporúčanie KDOQI (Kidney Disease Outcomes Quality Initiative) z roku 2019 kladie dôraz na pravidelné klinické vyšetrenie prístupu a pri podozrení na dysfunkciu na cielené zobrazovacie vyšetrenie. Rutinné prístrojové sledovanie s preventívnou angioplastikou samotnej stenózy, bez klinických známok dysfunkcie, odporúčanie nepodporuje. [2] Ak sa ani prietokové merania nepovažujú za dostatočný dôvod na preventívny zákrok, laboratórny ukazovateľ s nízkou špecifickosťou nemôže túto úlohu prevziať.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Ide o naratívny prehľad bez systematického vyhľadávania a hodnotenia kvality štúdií.</li>
<li>Článok vychádza z abstraktu; konkrétne štúdie, hraničné hodnoty a veľkosti účinku z plného textu neboli dostupné.</li>
<li>Prehľad neprináša nové údaje, iba syntézu existujúcich malých štúdií.</li>
</ul>
<h2>Klinický význam</h2>
<p>Pre dialyzačné centrum je odkaz jednoduchý: zvýšený D-dimér pred dialýzou nie je dôvodom na fistulografiu ani angioplastiku a normálna hodnota nevylučuje stenózu. Ak sa pracovisko rozhodne D-dimér sledovať, zmysel má najmä trend u toho istého pacienta, merania vždy v rovnakom čase vzhľadom na sedenie, tou istou metódou a s vedomím, že zápal a akútne ochorenie hodnotu skreslia. Rozhodnutie o intervencii má aj naďalej vychádzať z klinického nálezu, prietoku a ultrazvuku.</p>
<h2>Záver</h2>
<p>D-dimér a FDP odrážajú obrat fibrínu v celom organizme, nie iba v cievnom prístupe. Prehľad ich preto zaraďuje do úlohy doplnkovej informácie a vyzýva na prospektívne štúdie so štandardizovaným odberom a zobrazovacím vyšetrením ako referenciou. Do toho času nemajú miesto v rozhodovaní o zákroku na prístupe.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Min Li, Xiaoli Fan, Xinru Du, Aihui Li, Zhanyun Zhao, Jing Du. Interpreting D-Dimer and Fibrin(ogen) Degradation Products in Hemodialysis Vascular Access Surveillance. Blood Purif. 2026;55(10):701-709. <a href="https://pubmed.ncbi.nlm.nih.gov/43131397/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1159/000552076" target="_blank" rel="noopener noreferrer">DOI 10.1159/000552076</a> · <a href="https://academic.oup.com/bpu/article/55/10/701/9186009" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Charmaine E Lok, Thomas S Huber, Timmy Lee, Surendra Shenoy, Alexander S Yevzlin, Kenneth Abreo, Michael Allon, Arif Asif, Brad C Astor, Marc H Glickman, Janet Graham, Louise M Moist, Dheeraj K Rajan, Cynthia Roberts, Tushar J Vachharajani, Rudolph P Valentini, National Kidney Foundation. KDOQI Clinical Practice Guideline for Vascular Access: 2019 Update. Am J Kidney Dis. 2020;75(4 Suppl 2):S1-S164. <a href="https://pubmed.ncbi.nlm.nih.gov/32778223/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1053/j.ajkd.2019.12.001" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2019.12.001</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638619311370" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'd-dimer-fdp-sledovanie-cievneho-pristupu-hemodialyza',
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
