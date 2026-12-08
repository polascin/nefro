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
    'title' => 'Príčiny úmrtia po transplantácii obličky: francúzska multicentrická kohorta',
    'slug' => 'priciny-umrtia-po-transplantacii-obliciek-francuzska-kohorta',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'U 6935 príjemcov obličky tvorili infekcie, nádory a kardiovaskulárne choroby takmer dve tretiny úmrtí. Rizikové bolo najmä obdobie krátko po zlyhaní štepu s prevahou infekcií.',
    'content' => <<<'HTML'
<p>Francúzska multicentrická kohorta 6935 príjemcov obličky opísala, na čo pacienti po transplantácii zomierajú a kedy. Infekcie, nádory a kardiovaskulárne choroby spolu tvorili takmer dve tretiny úmrtí a ich kumulatívna incidencia po desiatich rokoch bola podobná, od 4,5 do 5,5 %. Líšilo sa najmä načasovanie. Zvlášť rizikové bolo obdobie krátko po zlyhaní štepu, keď prevládali úmrtia na infekcie. [1]</p>
<figure><img src="img/priciny-umrtia-po-transplantacii-obliciek-francuzska-kohorta.jpg" width="1600" height="1000" loading="lazy" alt="Prázdna nemocničná izba s lôžkom a infúznym stojanom v rannom svetle."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Východisko</h2>
<p>Transplantácia obličky predlžuje život v porovnaní s dialýzou. V americkej registrovej analýze bola dlhodobá mortalita príjemcov o 48 až 82 % nižšia ako mortalita pacientov na čakacej listine. Riziko úmrtia počas prvých dvoch týždňov po transplantácii však bolo 2,8-krát vyššie a pravdepodobnosť prežitia sa vyrovnala v rôznych podskupinách v priebehu 5 až 673 dní po transplantácii. [2] Odporúčanie KDIGO pre hodnotenie kandidátov na transplantáciu obličky preto podrobne rieši kardiovaskulárne riziko, infekcie a nádory už pred zaradením na čakaciu listinu. [3]</p>
<p>Údaje o tom, ako sa príčiny smrti menia v čase po transplantácii, sú však neúplné. Mnohé štúdie sledujú len úmrtie s funkčným štepom a úmrtia krátko po zlyhaní štepu analyzujú oddelene alebo ich vynechávajú. [1]</p>
<h2>Metodika</h2>
<p>Autori zahrnuli dospelých príjemcov obličky transplantovaných v 14 univerzitných nemocniciach vo Francúzsku v rokoch 2008 až 2014, so sledovaním do konca roka 2021. Hlavným ukazovateľom bolo úmrtie súvisiace s transplantáciou, definované ako úmrtie s funkčným štepom alebo do šiestich mesiacov po zlyhaní štepu. Príčiny smrti rozdelili na infekčné, nádorové, kardiovaskulárne, iné a neznáme. Kumulatívnu incidenciu jednotlivých príčin odhadovali s ohľadom na konkurujúce riziká a rizikové faktory hodnotili modelmi rizík špecifických pre príčinu. [1]</p>
<h2>Výsledky</h2>
<p>Zo 6935 príjemcov zomrelo počas sledovania 1324. Kumulatívna incidencia po desiatich rokoch bola 5,5 % pre úmrtia na infekcie, 5,0 % pre nádory a 4,5 % pre kardiovaskulárne choroby. [1]</p>
<div class="table-responsive" role="region" aria-label="Časové rozloženie príčin smrti po transplantácii obličky" tabindex="0">
<table>
<thead><tr><th scope="col">Obdobie</th><th scope="col">Prevládajúca príčina smrti</th></tr></thead>
<tbody>
<tr><th scope="row">Najskoršie obdobie po transplantácii</th><td>kardiovaskulárne choroby</td></tr>
<tr><th scope="row">Včasné sledovanie</th><td>infekcie</td></tr>
<tr><th scope="row">Neskoršie obdobie</th><td>narastajúci podiel nádorov</td></tr>
<tr><th scope="row">Prvé mesiace po zlyhaní štepu</th><td>vysoká mortalita s prevahou infekcií</td></tr>
</tbody>
</table>
</div>
<p>Rizikové faktory sa líšili podľa príčiny. S úmrtím na infekcie súviseli okrem iného darca s rozšírenými kritériami, chýbajúce očkovanie proti hepatitíde B, arytmia, indukcia cyklosporínom, transfúzie erytrocytov a nádor v anamnéze. [1]</p>
<h2>Klinický význam</h2>
<p>Najpraktickejším zistením je obdobie po zlyhaní štepu. Pacient sa v ňom vracia na dialýzu, často s čerstvou hospitalizáciou, novým cievnym prístupom a s imunosupresiou, ktorá sa postupne znižuje. Autori upozorňujú, že ide o obdobie so zvýšenou mortalitou, ktoré je v transplantačnej literatúre nedostatočne opísané. [1] Pre dialyzačné stredisko, ktoré takéhoto pacienta preberá, to znamená zvýšenú pozornosť infekciám a plán znižovania imunosupresie.</p>
<p>Rovnaký význam troch hlavných príčin smrti v dlhodobom horizonte zdôrazňuje, že starostlivosť o príjemcu nemôže byť zameraná len na štep. Prevencia infekcií vrátane očkovania, kardiovaskulárna prevencia a onkologický skríning sú rovnocennými súčasťami dlhodobého sledovania, v súlade s prístupom KDIGO k hodnoteniu kandidátov. [3]</p>
<p>Zistené rizikové faktory sú asociácie zistené pri transplantácii. Napríklad chýbajúce očkovanie proti hepatitíde B môže byť aj ukazovateľom celkovej kvality prípravy alebo zdravotného stavu, nie len samostatnou príčinou. Autori výsledky výslovne označujú za generujúce hypotézy. [1]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Klasifikácia príčin smrti vychádzala z klinického posúdenia a mohla byť nepresná, najmä pri náhlych úmrtiach mimo nemocnice a počas pandémie COVID-19.</li>
<li>Značná časť úmrtí zostala s neznámou príčinou, hoci menej ako v amerických registroch.</li>
<li>Analýza zahŕňala len východiskové rizikové faktory, nie faktory meniace sa v čase, ako rejekcie, zmeny imunosupresie či potransplantačný diabetes.</li>
<li>Kohorta transplantovaná v rokoch 2008 až 2014 nemusí odrážať súčasnú imunosupresiu a profylaxiu.</li>
</ul>
<h2>Záver</h2>
<p>Po transplantácii obličky dominujú tri príčiny smrti s podobnou dlhodobou incidenciou, no s rozdielnym načasovaním. Kardiovaskulárne úmrtia prevládajú bezprostredne po transplantácii, infekcie vo včasnom období a nádory neskôr. Prvé mesiace po zlyhaní štepu predstavujú obdobie s vysokou mortalitou, ktoré si zaslúži samostatnú pozornosť.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Thomas Beaudrey, François Séverac, Sébastien Loewert, Christophe Masset, Fanny Buron, Philippe Gatault, Marie-Pascale Morin, Coralie Poulain, Antoine Thierry, Dominique Bertrand, Valérie Chatelet, Yannick Le Meur, Anne-Elisabeth Heng, Jean-Philippe Rerolle, Martin Planchais, Clément Gosset, Emmanuel Morelon, Antoine Sicard, Bruno Moulin, Magali Giral, Sophie Caillard. Incidence of cause-specific mortality after kidney transplantation: a multicenter French cohort study. Transpl Int. 2026;39:17103. <a href="https://pubmed.ncbi.nlm.nih.gov/43104957/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.3389/ti.2026.17103" target="_blank" rel="noopener noreferrer">DOI 10.3389/ti.2026.17103</a> · <a href="https://www.frontierspartnerships.org/journals/transplant-international/articles/10.3389/ti.2026.17103/full" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>R A Wolfe, V B Ashby, E L Milford, A O Ojo, R E Ettenger, L Y Agodoa, P J Held, F K Port. Comparison of mortality in all patients on dialysis, patients on dialysis awaiting transplantation, and recipients of a first cadaveric transplant. N Engl J Med. 1999;341(23):1725-30. <a href="https://pubmed.ncbi.nlm.nih.gov/10580071/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJM199912023412303" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJM199912023412303</a> · <a href="https://www.nejm.org/doi/abs/10.1056/NEJM199912023412303" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Steven J Chadban, Curie Ahn, David A Axelrod, Bethany J Foster, Bertram L Kasiske, Vijah Kher, Deepali Kumar, Rainer Oberbauer, Julio Pascual, Helen L Pilmore, James R Rodrigue, Dorry L Segev, Neil S Sheerin, Kathryn J Tinckam, Germaine Wong, Gregory A Knoll. KDIGO Clinical Practice Guideline on the Evaluation and Management of Candidates for Kidney Transplantation. Transplantation. 2020;104(4S1 Suppl 1):S11-S103. <a href="https://pubmed.ncbi.nlm.nih.gov/32301874/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1097/TP.0000000000003136" target="_blank" rel="noopener noreferrer">DOI 10.1097/TP.0000000000003136</a> · <a href="https://journals.lww.com/10.1097/TP.0000000000003136" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'priciny-umrtia-po-transplantacii-obliciek-francuzska-kohorta',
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
