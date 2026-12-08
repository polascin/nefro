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
    'title' => 'Prestať fajčiť a riziko akútneho poškodenia obličiek: celoštátna kórejská kohorta',
    'slug' => 'prestat-fajcit-akutne-poskodenie-obliciek-korejska-kohorta',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'V kohorte 1,15 milióna Kórejčanov mali nefajčiari o 36 % nižšie riziko hospitalizácie pre akútne poškodenie obličiek ako fajčiari a u bývalých fajčiarov riziko klesalo s dĺžkou abstinencie.',
    'content' => <<<'HTML'
<p>Kórejská celoštátna kohorta 1 151 722 dospelých bez ochorenia obličiek ukázala, že fajčiari mali najvyššie riziko hospitalizácie pre akútne poškodenie obličiek (AKI) a ľudia, ktorí nikdy nefajčili, najnižšie. Medzi bývalými fajčiarmi riziko klesalo s dĺžkou abstinencie. Ide o observačné údaje, no smer výsledku podporuje aj americká kohorta ARIC. [1, 2]</p>
<figure><img src="img/prestat-fajcit-akutne-poskodenie-obliciek-korejska-kohorta.jpg" width="1600" height="1000" loading="lazy" alt="Zlomená cigareta na tmavom povrchu."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Fajčenie je známy ovplyvniteľný rizikový faktor chronickej choroby obličiek. O jeho vzťahu k akútnemu poškodeniu obličiek v bežnej populácii sa vie menej. V americkej kohorte ARIC so 14 571 účastníkmi sledovanými v mediáne 26,3 roka mali súčasní fajčiari viac ako dvojnásobné riziko hospitalizácie s AKI oproti nefajčiarom (pomer rizík 2,22; 95 % interval spoľahlivosti od 2,02 do 2,45) a bývalí fajčiari mierne zvýšené (1,12). Riziko začalo po prestaní fajčiť klesať asi po desiatich rokoch a na úroveň nefajčiarov sa dostalo až po 30 rokoch. [2]</p>
<h2>Metodika</h2>
<p>Retrospektívna populačná kohorta využila databázu kórejskej Národnej zdravotnej poisťovne. Zaradila dospelých bez známok ochorenia obličiek, ktorí absolvovali preventívnu prehliadku v rokoch 2009 až 2013 a aspoň tri predchádzajúce dvojročné prehliadky od roku 2002 so zisťovaním fajčenia. Opakované prehliadky umožnili určiť, ako dlho trvala abstinencia. [1]</p>
<p>Expozíciou bol stav fajčenia a dĺžka trvalej abstinencie. Ukazovateľom bola prvá hospitalizácia pre AKI podľa kódov MKCH-10 N17.0 až N17.9 z nemocničných záznamov o úhradách. Autori použili modely rizika špecifického pre príčinu s úpravou o viacero premenných. [1]</p>
<h2>Výsledky</h2>
<p>Kohortu tvorilo 885 299 ľudí, ktorí nikdy nefajčili, 55 391 bývalých fajčiarov a 211 032 súčasných fajčiarov. Počas priemerného sledovania 10,73 roka bolo pre AKI hospitalizovaných 11 972 osôb. [1]</p>
<ul>
<li>Ľudia, ktorí nikdy nefajčili, mali o 36 % nižšie upravené riziko AKI ako súčasní fajčiari (pomer rizík 0,64; 95 % interval spoľahlivosti od 0,60 do 0,68). [1]</li>
<li>Medzi bývalými fajčiarmi bola hrubá incidencia AKI najvyššia pri abstinencii kratšej ako dva roky a s dlhšou abstinenciou postupne klesala. [1]</li>
<li>Upravené pomery rizík sa s dĺžkou abstinencie postupne znižovali (p pre trend &lt; 0,001). Presné hodnoty pre jednotlivé kategórie abstinencie abstrakt neuvádza. [1]</li>
</ul>
<h2>Interpretácia</h2>
<p>Dve veľké kohorty z rôznych populácií sa zhodujú v troch bodoch: fajčenie je spojené s vyšším rizikom AKI, riziko po prestaní fajčiť klesá a pokles trvá roky. [1, 2] Krátka abstinencia v kórejských údajoch dokonca súvisela s najvyššou hrubou incidenciou. Vysvetlením môže byť efekt chorého fajčiara: časť ľudí prestáva fajčiť práve pre novú chorobu, ktorá sama zvyšuje riziko AKI.</p>
<p>Biologicky je vzťah pravdepodobný. Fajčenie poškodzuje endotel, podporuje aterosklerózu a oxidačný stres, čo môže znižovať odolnosť obličiek pri akútnej záťaži, napríklad pri infekcii, dehydratácii alebo operácii. Kauzalitu však observačné štúdie dokázať nemôžu.</p>
<p>Pre nefrologickú prax je výsledok ďalším argumentom pre podporu odvykania od fajčenia aj u ľudí s normálnou funkciou obličiek. Prínos treba prezentovať realisticky: zníženie rizika prichádza postupne a trvá roky, nie týždne.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Observačný dizajn s možným reziduálnym skreslením.</li>
<li>Fajčenie uvádzali účastníci sami a počas sledovania sa neaktualizovalo.</li>
<li>AKI bolo určené podľa diagnostických kódov z úhrad, ktoré zachytia len časť prípadov, najmä ťažšie a hospitalizované.</li>
<li>Populácia jedného etnika.</li>
<li>Článok vychádza z abstraktu, plný text nebol dostupný.</li>
</ul>
<h2>Záver</h2>
<p>Fajčenie bolo v kórejskej celoštátnej kohorte spojené s vyšším rizikom hospitalizácie pre akútne poškodenie obličiek a dlhšia abstinencia s postupne nižším rizikom. Výsledok podporuje odvykanie od fajčenia aj ako ochranu obličiek, s vedomím, že prínos sa prejavuje dlhodobo.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Soo-Young Yoon, Min-Ho Kim, Young Shin Lee, Dong Young Lee, Eunhee Ha, Dosang Cho, Yu Ho Lee, Jin Sug Kim, Hyeon Seok Hwang, Kyunghwan Jeong, Jae-Hong Ryoo. Smoking Cessation Duration and Risk of Incident Hospitalized Acute Kidney Injury: A Nationwide Cohort Study in Korea. Am J Kidney Dis. 2026. Online pred tlačou. <a href="https://pubmed.ncbi.nlm.nih.gov/43051363/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1053/j.ajkd.2026.07.024" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2026.07.024</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638626012382" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Mengkun Chen, Ning Ding, Morgan E Grams, Kunihiro Matsushita, Junichi Ishigami. Cigarette Smoking and Risk of Hospitalization With Acute Kidney Injury: The Atherosclerosis Risk in Communities (ARIC) Study. Am J Kidney Dis. 2024;83(6):794-802.e1. <a href="https://pubmed.ncbi.nlm.nih.gov/38070588/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1053/j.ajkd.2023.10.008" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2023.10.008</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638623009423" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'prestat-fajcit-akutne-poskodenie-obliciek-korejska-kohorta',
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
