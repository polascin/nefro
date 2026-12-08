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
    'title' => 'Strojová perfúzia oproti studenému skladovaniu pri darcoch po obehovej smrti: výsledky po piatich rokoch',
    'slug' => 'strojova-perfuzia-studene-skladovanie-dcd-5-rokov',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Registrová analýza 44 552 príjemcov obličky od darcov po obehovej smrti: strojová perfúzia znížila oneskorený nástup funkcie štepu, no prežívanie štepu po piatich rokoch sa nelíšilo.',
    'content' => <<<'HTML'
<p>Binacionálna registrová analýza amerických a švajčiarskych údajov porovnala hypotermickú strojovú perfúziu a statické studené skladovanie obličiek od darcov po kontrolovanej obehovej smrti. Strojová perfúzia znížila výskyt oneskoreného nástupu funkcie štepu z 44,9 % na 35,7 %. Prežívanie štepu po piatich rokoch sa však medzi metódami nelíšilo a obe skupiny dosiahli výsledky porovnateľné s darcami po smrti mozgu. [1]</p>
<figure><img src="img/strojova-perfuzia-studene-skladovanie-dcd-5-rokov.jpg" width="1600" height="1000" loading="lazy" alt="Oblička ponorená v chladnom perfúznom roztoku v priehľadnej komore perfúzneho prístroja."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Kontext</h2>
<p>Pri darovaní po obehovej smrti (donation after circulatory death, DCD) prechádza oblička teplou ischémiou, ktorá zvyšuje riziko oneskoreného nástupu funkcie štepu (delayed graft function, DGF). Hypotermická strojová perfúzia (HMP) prepláchnutím orgánu chladným roztokom spomaľuje poškodenie. Európske randomizované skúšanie z roku 2009 ukázalo, že HMP znížila riziko DGF (upravený pomer šancí 0,57) a zlepšila prežívanie štepu po prvom roku (94 % oproti 90 %). [2]</p>
<p>Prehľad Cochrane z roku 2024 s 22 štúdiami a 4007 účastníkmi potvrdil s vysokou istotou, že neoxygenovaná HMP znižuje výskyt DGF (relatívne riziko 0,78; 95 % interval spoľahlivosti od 0,69 do 0,88). Na zabránenie jednej epizóde DGF bolo potrebných 7,69 perfúzie pri DCD a 12,5 pri darcoch po smrti mozgu. Prínos sa týkal kontinuálnej perfúzie od nemocnice darcu, ktorá zlepšila aj prežívanie štepu po jednom roku (pomer rizík 0,46). Pri perfúzii, ktorá nebola kontinuálna, prínos istý nebol. [3]</p>
<h2>Metodika</h2>
<p>Autori analyzovali údaje registra United Network for Organ Sharing a Swiss Transplant Cohort Study. Zahrnuli 44 552 príjemcov obličky od DCD darcov, z nich 34 739 s HMP a 9813 so statickým studeným skladovaním, a ako referenciu 180 898 príjemcov od darcov po smrti mozgu (donation after brain death, DBD). Skupiny s HMP a so studeným skladovaním vyvážili párovaním 1 : 1 podľa skóre náchylnosti (propensity score). Párovanie zahŕňalo deväť premenných: vek príjemcu, dĺžku dialýzy, vek darcu, terminálny kreatinín darcu, hypertenziu a diabetes darcu, nezhody HLA, dĺžku studenej a funkčnej teplej ischémie. Primárnym ukazovateľom bolo prežívanie štepu po piatich rokoch cenzurované na úmrtie. [1]</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Strojová perfúzia oproti studenému skladovaniu pri DCD" tabindex="0">
<table>
<thead><tr><th scope="col">Ukazovateľ (párovaná kohorta)</th><th scope="col">Strojová perfúzia</th><th scope="col">Studené skladovanie</th></tr></thead>
<tbody>
<tr><th scope="row">Prežívanie štepu po 5 rokoch, cenzurované na úmrtie</th><td>84,8 %</td><td>87,4 %</td></tr>
<tr><th scope="row">Pomer rizík straty štepu</th><td colspan="2">1,08 (p = 0,19)</td></tr>
<tr><th scope="row">Oneskorený nástup funkcie štepu</th><td>35,7 %</td><td>44,9 %</td></tr>
</tbody>
</table>
</div>
<p>Rozdiel v DGF bol štatisticky významný (p &lt; 0,001). Primárna nefunkcia štepu a akútna rejekcia boli v oboch skupinách porovnateľné. Obe skupiny DCD dosiahli dlhodobé výsledky porovnateľné s kohortou DBD. [1]</p>
<h2>Prečo krátkodobý prínos nevedie k dlhodobému</h2>
<p>Výsledok na prvý pohľad odporuje randomizovaným údajom, v ktorých kontinuálna HMP zlepšila aj prežívanie štepu. [2, 3] Autori sami uvádzajú dôležité vysvetlenie: registre nerozlišujú kontinuálnu perfúziu od nemocnice darcu od perfúzie zahájenej až po transporte v studenom skladovaní, teda na konci ischémie. [1] Ak veľká časť perfúzií v americkom registri nebola kontinuálna, dá sa očakávať menší dlhodobý prínos, ako ukázali randomizované skúšania. Ide o interpretáciu, ktorú registrové údaje nemôžu potvrdiť.</p>
<p>Ďalším faktorom je výber. O použití HMP rozhodovali centrá, nie náhoda, a párovanie podľa deviatich premenných nemohlo zachytiť skúsenosť chirurga, cievnu anatómiu ani nezaznamenané zložky indexu rizika darcovskej obličky. [1] Navyše DGF bola definovaná podľa konvencie registrov ako potreba dialýzy počas prvých siedmich dní, čo zahŕňa aj dialýzu len pre hyperkaliémiu alebo hyperhydratáciu.</p>
<h2>Praktické posolstvo autorov</h2>
<p>Autori z výsledkov vyvodzujú, že program DCD je možné rozširovať aj o starších darcov. Odporúčajú obmedziť komorbidity darcu, udržať celkový čas ischémie pod 12 až 15 hodín a tam, kde to logistika umožní, používať kontinuálnu namiesto koncovej perfúzie. [1] Posledný bod je v súlade s prehľadom Cochrane. [3]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Retrospektívna registrová analýza s možným skreslením výberom indikácie.</li>
<li>Registre nerozlišujú kontinuálnu a koncovú perfúziu ani dĺžku studeného skladovania v skupine s HMP.</li>
<li>Protokoly HMP sa medzi Švajčiarskom a USA nedali presne zjednotiť.</li>
<li>Veľká prevaha amerických údajov obmedzuje prenositeľnosť na európske systémy.</li>
</ul>
<h2>Záver</h2>
<p>Strojová perfúzia obličiek od DCD darcov v reálnej praxi znižuje výskyt oneskoreného nástupu funkcie štepu, no prežívanie štepu po piatich rokoch nezlepšila. Statické studené skladovanie dosahuje pri dobre vybraných štepoch rovnako dobré dlhodobé výsledky. Na dlhodobý prínos je pravdepodobne rozhodujúca kontinuálna perfúzia od odberu.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Alexandros K Papageorgiou, Fabian Kalt, Fabian Rössler, Marcel Schneider, Jan Philipp Jonas, Kerstin Hübel, Harmacek Dusan, Benoît Mesnard, Mara Cvijetic, Julien Branchereau, Sarvar Abdurakhmonov, Saydimurad Ismailov, Zohidjon Matkarimov, Aklrom Akhmedov, Lukas Frick, Federico Storni, Severin Gloor, Timothy M Pawlik, David Hoessly, Michael Koller, Déla Golshayan, Manuel Pascual, Fadi Haidar, Christian Kuhn, Nicolas J Müller, David W Johnson, Philipp Houben, Andreas Pascher, Jose Oberholzer, Dilmurodjon Eshmuminov. Five-year outcomes of machine perfusion versus static cold storage in controlled donation after circulatory death kidney transplantation: a binational cohort study. Transpl Int. 2026;39:17360. <a href="https://pubmed.ncbi.nlm.nih.gov/43115352/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.3389/ti.2026.17360" target="_blank" rel="noopener noreferrer">DOI 10.3389/ti.2026.17360</a> · <a href="https://www.frontierspartnerships.org/journals/transplant-international/articles/10.3389/ti.2026.17360/full" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Cyril Moers, Jacqueline M Smits, Mark-Hugo J Maathuis, Jürgen Treckmann, Frank van Gelder, Bogdan P Napieralski, Margitta van Kasterop-Kutz, Jaap J Homan van der Heide, Jean-Paul Squifflet, Ernest van Heurn, Günter R Kirste, Axel Rahmel, Henri G D Leuvenink, Andreas Paul, Jacques Pirenne, Rutger J Ploeg. Machine perfusion or cold storage in deceased-donor kidney transplantation. N Engl J Med. 2009;360(1):7-19. <a href="https://pubmed.ncbi.nlm.nih.gov/19118301/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa0802289" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa0802289</a> · <a href="https://www.nejm.org/doi/abs/10.1056/NEJMoa0802289" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Samuel J Tingle, Emily R Thompson, Rodrigo S Figueiredo, John Ag Moir, Michael Goodfellow, David Talbot, Colin H Wilson. Normothermic and hypothermic machine perfusion preservation versus static cold storage for deceased donor kidney transplantation. Cochrane Database Syst Rev. 2024;7(7):CD011671. <a href="https://pubmed.ncbi.nlm.nih.gov/38979743/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1002/14651858.CD011671.pub3" target="_blank" rel="noopener noreferrer">DOI 10.1002/14651858.CD011671.pub3</a> · <a href="http://doi.wiley.com/10.1002/14651858.CD011671.pub3" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'strojova-perfuzia-studene-skladovanie-dcd-5-rokov',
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
