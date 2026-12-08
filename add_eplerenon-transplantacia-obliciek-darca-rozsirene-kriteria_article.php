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
    'title' => 'Eplerenón pri transplantácii obličky od darcu s rozšírenými kritériami',
    'slug' => 'eplerenon-transplantacia-obliciek-darca-rozsirene-kriteria',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Randomizované skúšanie so 132 príjemcami obličky od darcu s rozšírenými kritériami nezistilo, že by štvordňový eplerenón zlepšil meranú filtráciu po troch mesiacoch. Výsledok je nepresvedčivý.',
    'content' => <<<'HTML'
<p>Francúzske multicentrické randomizované skúšanie overilo, či krátke perioperačné podanie eplerenónu zlepší funkciu obličky transplantovanej od zosnulého darcu s rozšírenými kritériami. Meraná glomerulová filtrácia po troch mesiacoch sa medzi eplerenónom a placebom štatisticky nelíšila. Interval spoľahlivosti bol však široký a autori výsledok sami označujú za nepresvedčivý, nie za dôkaz neúčinnosti. [1]</p>
<figure><img src="img/eplerenon-transplantacia-obliciek-darca-rozsirene-kriteria.jpg" width="1600" height="1000" loading="lazy" alt="Ľudská oblička v chladiacom transportnom boxe s ľadom na operačnej sále."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinická otázka</h2>
<p>Obličky od darcov s rozšírenými kritériami (expanded criteria donors, ECD) pochádzajú od starších darcov alebo od darcov s ďalšími rizikovými faktormi. Po transplantácii majú horšiu funkciu a častejšie oneskorený nástup funkcie štepu. Napriek tomu sa používajú, pretože transplantácia aj tak prináša pacientom na čakacej listine podstatný prínos. V klasickej americkej registrovej analýze bola dlhodobá mortalita príjemcov obličky o 48 až 82 % nižšia ako mortalita pacientov, ktorí zostali na dialýze na čakacej listine. [2]</p>
<p>Ischemicko-reperfúzne poškodenie je hlavným mechanizmom včasnej dysfunkcie štepu. V experimentálnych modeloch blokáda mineralokortikoidových receptorov toto poškodenie obmedzuje, klinické údaje pri transplantácii obličky však boli doteraz obmedzené. [1] Z existujúcich postupov má najlepšie dôkazy hypotermická strojová perfúzia: v randomizovanom skúšaní znížila riziko oneskoreného nástupu funkcie štepu (upravený pomer šancí 0,57) a zlepšila prežívanie štepu po prvom roku (94 % oproti 90 %). [3]</p>
<h2>Dizajn skúšania</h2>
<p>Skúšanie prebehlo v siedmich transplantačných centrách vo Francúzsku. Od 19. októbra 2016 do 3. augusta 2021 zaradilo dospelých pacientov liečených hemodialýzou, ktorí dostávali jednu alebo dve obličky od zosnulého darcu s rozšírenými kritériami. Pacientov randomizovali v pomere 1 : 1. Skupina s eplerenónom dostávala 25 mg každých 12 hodín počas štyroch dní, prvú dávku do dvoch hodín pred transplantáciou. Kontrolná skupina dostávala placebo v rovnakej schéme. [1]</p>
<p>Primárnym ukazovateľom bola glomerulová filtrácia meraná klírensom iohexolu tri mesiace po randomizácii. Vopred určené sekundárne ukazovatele zahŕňali oneskorený nástup funkcie štepu, hyperkaliémiu nad 6 mmol/l, odhadovanú glomerulovú filtráciu (eGFR), prežívanie štepu a prežívanie pacientov počas troch rokov. Analýza sa riadila modifikovaným princípom liečebného zámeru. [1]</p>
<h2>Výsledky</h2>
<p>Do analýzy vstúpilo 132 pacientov, 69 v skupine s eplerenónom a 63 v skupine s placebom. Priemerný vek bol 65,3 roka a 77 % tvorili muži. [1]</p>
<div class="table-responsive" role="region" aria-label="Hlavné výsledky skúšania eplerenónu po transplantácii obličky" tabindex="0">
<table>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">Eplerenón</th><th scope="col">Placebo</th><th scope="col">Rozdiel</th></tr></thead>
<tbody>
<tr><th scope="row">Meraná GFR po 3 mesiacoch, medián (ml/min/1,73 m²)</th><td>43,6</td><td>40,0</td><td>1,9 (95 % CI od −4,0 do 7,6)</td></tr>
<tr><th scope="row">Oneskorený nástup funkcie štepu</th><td>30 %</td><td>30 %</td><td>bez rozdielu</td></tr>
<tr><th scope="row">Hyperkaliémia nad 6 mmol/l</th><td>6 % (4)</td><td>5 % (3)</td><td>nehodnotené ako významné</td></tr>
<tr><th scope="row">eGFR po 3 rokoch, priemer (ml/min/1,73 m²)</th><td>49,3</td><td>46,0</td><td>3,4 (95 % CI od −4,4 do 11,1)</td></tr>
<tr><th scope="row">Prežívanie štepu po 3 rokoch</th><td>78 %</td><td>77 %</td><td>bez rozdielu</td></tr>
<tr><th scope="row">Prežívanie pacientov po 3 rokoch</th><td>81 %</td><td>80 %</td><td>bez rozdielu</td></tr>
</tbody>
</table>
</div>
<p>Rozdiel v primárnom ukazovateli je medián rozdielu podľa Hodgesa a Lehmanna s 95 % intervalom spoľahlivosti (CI), hodnota p bola 0,52. Interkvartilové rozpätie meranej filtrácie bolo v skupine s eplerenónom od 36,0 do 49,7 a v skupine s placebom od 28,4 do 52,2 ml/min/1,73 m². [1]</p>
<h2>Ako výsledok čítať</h2>
<p>Skúšanie nepreukázalo prínos eplerenónu, ale ani ho nevylúčilo. Horná hranica intervalu spoľahlivosti pre primárny ukazovateľ, 7,6 ml/min/1,73 m², zodpovedá rozdielu, ktorý by mal pri štepe s obmedzenou funkčnou rezervou klinický význam. Pri 132 pacientoch a veľkom rozptyle meranej filtrácie je to očakávateľné. Autori preto výsledok uzatvárajú ako nepresvedčivý. [1]</p>
<p>Z bezpečnostného hľadiska je dôležité, že štvordňová schéma nezvýšila výskyt závažnej hyperkaliémie. Platí to však len pre krátke podanie v tejto populácii a pri prahu 6 mmol/l. Údaje sa nedajú preniesť na dlhodobú liečbu antagonistom mineralokortikoidových receptorov po transplantácii, kde je riziko hyperkaliémie potrebné posudzovať samostatne.</p>
<p>Oneskorený nástup funkcie štepu sa vyskytol u tretiny pacientov v oboch skupinách. Ide o ukazovateľ, ktorý strojová perfúzia preukázateľne ovplyvňuje [3], takže perioperačná farmakologická ochrana štepu by mala byť v ďalších skúšaniach posudzovaná v kontexte spôsobu konzervácie orgánu. Abstrakt neuvádza, akú časť štepov v tomto skúšaní konzervovali strojovou perfúziou.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Malý počet pacientov a široký interval spoľahlivosti: výsledok neumožňuje rozlíšiť malý prínos od žiadneho účinku.</li>
<li>Zaraďovanie trvalo takmer päť rokov a analýzy prebehli až v rokoch 2023 až 2026. Abstrakt neuvádza dôvod predĺženia ani pôvodný plánovaný počet pacientov.</li>
<li>Skúšala sa jediná dávka a krátka schéma. Iné dávkovanie alebo dlhšie podanie výsledok nerieši.</li>
<li>Spracované podľa abstraktu, plný text nebol dostupný v PubMed Central. Údaje o spôsobe konzervácie štepov, chladnej ischémii a imunosupresii preto nie sú v článku uvedené.</li>
</ul>
<h2>Záver</h2>
<p>Krátke perioperačné podanie eplerenónu pri transplantácii obličky od darcu s rozšírenými kritériami nezlepšilo meranú glomerulovú filtráciu po troch mesiacoch a nezvýšilo výskyt závažnej hyperkaliémie. Výsledok je potrebné čítať ako nepresvedčivý: menší, klinicky významný prínos skúšanie nevylúčilo. Pre bežnú prax z neho nevyplýva odporúčanie eplerenón perioperačne podávať.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Sophie Girerd, Frédéric Jaisser, Kévin Duarte, Didier Ducloux, Sophie Caillard, Bruno Moulin, Claire Tinel, Yannick Le Meur, Philippe Rieu, Christophe Mariat, Patrick Rossignol, Luc Frimat, Nicolas Girerd. Eplerenone After Kidney Transplant From Expanded Criteria Donors: A Randomized Clinical Trial. JAMA Netw Open. 2026;9(12):e2647251. <a href="https://pubmed.ncbi.nlm.nih.gov/43147561/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1001/jamanetworkopen.2026.47251" target="_blank" rel="noopener noreferrer">DOI 10.1001/jamanetworkopen.2026.47251</a> · <a href="https://jamanetwork.com/journals/jamanetworkopen/fullarticle/2857488" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>R A Wolfe, V B Ashby, E L Milford, A O Ojo, R E Ettenger, L Y Agodoa, P J Held, F K Port. Comparison of mortality in all patients on dialysis, patients on dialysis awaiting transplantation, and recipients of a first cadaveric transplant. N Engl J Med. 1999;341(23):1725-30. <a href="https://pubmed.ncbi.nlm.nih.gov/10580071/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJM199912023412303" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJM199912023412303</a> · <a href="https://www.nejm.org/doi/abs/10.1056/NEJM199912023412303" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Cyril Moers, Jacqueline M Smits, Mark-Hugo J Maathuis, Jürgen Treckmann, Frank van Gelder, Bogdan P Napieralski, Margitta van Kasterop-Kutz, Jaap J Homan van der Heide, Jean-Paul Squifflet, Ernest van Heurn, Günter R Kirste, Axel Rahmel, Henri G D Leuvenink, Andreas Paul, Jacques Pirenne, Rutger J Ploeg. Machine perfusion or cold storage in deceased-donor kidney transplantation. N Engl J Med. 2009;360(1):7-19. <a href="https://pubmed.ncbi.nlm.nih.gov/19118301/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa0802289" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa0802289</a> · <a href="https://www.nejm.org/doi/abs/10.1056/NEJMoa0802289" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'eplerenon-transplantacia-obliciek-darca-rozsirene-kriteria',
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
