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
    'title' => 'Náhrada funkcie obličiek pri sepse a dlhodobé prežívanie',
    'slug' => 'nahrada-funkcie-obliciek-sepsa-jis-dlhodobe-prezivanie',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Z 80 170 pacientov so sepsou na JIS malo 7 % náhradu funkcie obličiek. Nadmerná mortalita sa sústredila do prvých troch mesiacov, prepustení pacienti mali dlhodobé prežívanie podobné.',
    'content' => <<<'HTML'
<p>Austrálsko-novozélandská registrová štúdia s 80 170 pacientmi prijatými na jednotku intenzívnej starostlivosti so sepsou ukázala, že náhrada funkcie obličiek bola spojená s takmer dvojnásobnou mortalitou po jednom roku (49,7 % oproti 24,7 %). Nadmerné riziko sa však sústredilo do prvých troch mesiacov. Pacienti, ktorí prežili hospitalizáciu, mali dlhodobú mortalitu do piatich rokov podobnú bez ohľadu na to, či náhradu funkcie obličiek dostali. [1]</p>
<figure><img src="img/nahrada-funkcie-obliciek-sepsa-jis-dlhodobe-prezivanie.jpg" width="1600" height="1000" loading="lazy" alt="Prístroj na kontinuálnu náhradu funkcie obličiek pri lôžku na jednotke intenzívnej starostlivosti."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Kontext</h2>
<p>Akútne poškodenie obličiek je pri sepse časté a jeho najťažšie formy vyžadujú náhradu funkcie obličiek (renal replacement therapy, RRT). Randomizované skúšania sa doteraz zameriavali najmä na načasovanie začatia. V skúšaní AKIKI so 620 pacientmi sa mortalita po 60 dňoch medzi včasnou a oddialenou stratégiou nelíšila (48,5 % oproti 49,7 %) a 49 % pacientov v skupine s oddialenou stratégiou RRT vôbec nepotrebovalo. [2] Skúšanie STARRT-AKI s 2927 analyzovanými pacientmi nezistilo rozdiel v mortalite po 90 dňoch (43,9 % oproti 43,7 %). Zrýchlená stratégia však bola spojená s častejšou závislosťou od RRT u prežívajúcich (10,4 % oproti 6,0 %) a s viac nežiaducimi udalosťami. [3]</p>
<p>Menej je známe, čo čaká pacientov po prepustení. Pre rozhovor s rodinou aj pre plánovanie následnej starostlivosti je pritom podstatné vedieť, či samotná RRT znamená trvalo horšiu prognózu.</p>
<h2>Metodika</h2>
<p>Autori analyzovali dospelých prijatých so sepsou na jednotky intenzívnej starostlivosti v Austrálii a na Novom Zélande od januára 2018 do júna 2023. Údaje registra ANZICS prepojili s národnými registrami úmrtí. Pacientov s CKD v štádiu 5 vylúčili. Primárnym ukazovateľom bola mortalita po jednom roku, sekundárnymi mortalita do piatich rokov. Mortalitu analyzovali aj s časovo premenlivými pomermi rizík a samostatne v podskupine pacientov prepustených z nemocnice. [1]</p>
<h2>Výsledky</h2>
<p>Z 80 170 pacientov dostalo RRT 5588 (7,0 %). [1]</p>
<div class="table-responsive" role="region" aria-label="Mortalita po sepse podľa náhrady funkcie obličiek" tabindex="0">
<table>
<thead><tr><th scope="col">Populácia a ukazovateľ</th><th scope="col">S RRT</th><th scope="col">Bez RRT</th></tr></thead>
<tbody>
<tr><th scope="row">Všetci pacienti: mortalita po 1 roku</th><td>49,7 %</td><td>24,7 %</td></tr>
<tr><th scope="row">Všetci pacienti: mortalita do 5 rokov</th><td>62,9 %</td><td>43,9 %</td></tr>
<tr><th scope="row">Prepustení z nemocnice: mortalita po 1 roku</th><td>15,8 %</td><td>14,6 %</td></tr>
<tr><th scope="row">Prepustení z nemocnice: mortalita do 5 rokov</th><td>38,0 %</td><td>36,3 %</td></tr>
</tbody>
</table>
</div>
<p>V celej kohorte bola RRT po úprave o vek, pohlavie, komorbidity, krehkosť, závažnosť ochorenia a ďalšie faktory spojená s kratším časom do úmrtia (pomer rizík 1,19; 95 % interval spoľahlivosti od 1,14 do 1,24). Časovo premenlivá analýza ukázala, že nadmerné riziko bolo sústredené do prvých troch mesiacov od prijatia. Z 69 069 pacientov prepustených z nemocnice sa mortalita po jednom roku (p = 0,055) ani do piatich rokov (p = 0,054) medzi skupinami štatisticky nelíšila a RRT nebola spojená s vyšším upraveným rizikom úmrtia. [1]</p>
<h2>Klinický význam</h2>
<p>Zistenie mení spôsob, akým možno hovoriť o prognóze. Potreba RRT pri sepse je znakom závažného ochorenia a nesie vysoké včasné riziko. Pacient, ktorý toto obdobie prežije a je prepustený, však podľa týchto údajov nemá v ďalších rokoch výrazne horšiu prognózu prežitia ako iní pacienti po sepse. Pre informovanie rodín je to dôležitá a nádejná informácia, ktorú však treba podávať s výhradami nižšie.</p>
<p>Prežitie nie je jediný ukazovateľ. Register nezachytil, koľko pacientov zostalo závislých od dialýzy, koľkí sa vrátili k východiskovej funkcii obličiek a koľkým vznikla alebo sa zhoršila CKD. [1] Práve tieto údaje rozhodujú o kvalite života a o nároku na nefrologické sledovanie. Pacient po RRT pre akútne poškodenie obličiek by mal mať po prepustení skontrolovanú funkciu obličiek a podľa výsledku zabezpečené nefrologické sledovanie, hoci túto otázku štúdia priamo neskúmala.</p>
<h2>Obmedzenia</h2>
<ul>
<li>RRT bola zaznamenaná len ako áno alebo nie, bez údajov o indikácii, načasovaní, modalite, dávke a trvaní.</li>
<li>Chýbali údaje o východiskovej funkcii obličiek (okrem vylúčenia CKD v štádiu 5) a o pretrvávajúcej dialýze po prepustení.</li>
<li>Fyziologické údaje sa týkali len prvých 24 hodín pobytu, neskorá sepsa preto nebola zachytená.</li>
<li>Observačný dizajn neumožňuje kauzálne závery; pacienti s RRT boli chorejší.</li>
</ul>
<h2>Záver</h2>
<p>RRT pri sepse je spojená s vysokou včasnou mortalitou, ktorá sa sústreďuje do prvých troch mesiacov. Pacienti, ktorí prežijú hospitalizáciu, majú dlhodobé prežívanie do piatich rokov podobné ako pacienti bez RRT. Chýbajú však údaje o obnove funkcie obličiek, ktoré sú pre následnú nefrologickú starostlivosť rozhodujúce.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Brigid Hole, Paul J Secombe, Michael J Bailey, Mark P Plummer, Andrew A Udy, David V Pilcher. Renal replacement therapy and long-term survival after admission to intensive care with sepsis: A binational registry study. Crit Care Resusc. 2027;29(1):100233. <a href="https://pubmed.ncbi.nlm.nih.gov/43115867/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.ccrj.2026.100233" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ccrj.2026.100233</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S1441277226000724" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Stéphane Gaudry, David Hajage, Fréderique Schortgen, Laurent Martin-Lefevre, Bertrand Pons, Eric Boulet, Alexandre Boyer, Guillaume Chevrel, Nicolas Lerolle, Dorothée Carpentier, Nicolas de Prost, Alexandre Lautrette, Anne Bretagnol, Julien Mayaux, Saad Nseir, Bruno Megarbane, Marina Thirion, Jean-Marie Forel, Julien Maizel, Hodane Yonis, Philippe Markowicz, Guillaume Thiery, Florence Tubach, Jean-Damien Ricard, Didier Dreyfuss, AKIKI Study Group. Initiation Strategies for Renal-Replacement Therapy in the Intensive Care Unit. N Engl J Med. 2016;375(2):122-33. <a href="https://pubmed.ncbi.nlm.nih.gov/27181456/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa1603017" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa1603017</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa1603017" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>STARRT-AKI Investigators, Canadian Critical Care Trials Group, Australian and New Zealand Intensive Care Society Clinical Trials Group, United Kingdom Critical Care Research Group, Canadian Nephrology Trials Network, Irish Critical Care Trials Group, Sean M Bagshaw, Ron Wald, Neill K J Adhikari, Rinaldo Bellomo, Bruno R da Costa, Didier Dreyfuss, Bin Du, Martin P Gallagher, Stéphane Gaudry, Eric A Hoste, François Lamontagne, Michael Joannidis, Giovanni Landoni, Kathleen D Liu, Daniel F McAuley, Shay P McGuinness, Javier A Neyra, Alistair D Nichol, Marlies Ostermann, Paul M Palevsky, Ville Pettilä, Jean-Pierre Quenot, Haibo Qiu, Bram Rochwerg, Antoine G Schneider, Orla M Smith, Fernando Thomé, Kevin E Thorpe, Suvi Vaara, Matthew Weir, Amanda Y Wang, Paul Young, Alexander Zarbock. Timing of Initiation of Renal-Replacement Therapy in Acute Kidney Injury. N Engl J Med. 2020;383(3):240-251. <a href="https://pubmed.ncbi.nlm.nih.gov/32668114/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa2000741" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2000741</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2000741" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'nahrada-funkcie-obliciek-sepsa-jis-dlhodobe-prezivanie',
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
