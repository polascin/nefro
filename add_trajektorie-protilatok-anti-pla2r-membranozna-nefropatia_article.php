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
    'title' => 'Trajektórie protilátok anti-PLA2R a prognóza membránovej nefropatie',
    'slug' => 'trajektorie-protilatok-anti-pla2r-membranozna-nefropatia',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Kohorta 1528 pacientov s membránovou nefropatiou rozlíšila štyri priebehy protilátok anti-PLA2R. Stúpajúce a stabilne vysoké titre boli spojené s trojnásobne až štvornásobne vyšším rizikom zhoršenia funkcie obličiek.',
    'content' => <<<'HTML'
<p>Retrospektívna kohorta 1528 pacientov s membránovou nefropatiou asociovanou s receptorom fosfolipázy A2 (PLA2R) rozlíšila štyri typické priebehy protilátok anti-PLA2R v čase. Pacienti so stabilne vysokými alebo stúpajúcimi titrami mali približne štvornásobne vyššie riziko zhoršenia funkcie obličiek ako pacienti so stabilne nízkymi titrami. Opakované meranie protilátok tak nesie prognostickú informáciu, ktorú jednorazová hodnota nezachytí. [1]</p>
<figure><img src="img/trajektorie-protilatok-anti-pla2r-membranozna-nefropatia.jpg" width="1600" height="1000" loading="lazy" alt="Sada skúmaviek so vzorkami séra v stojane pri laboratórnom analyzátore."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Východisko</h2>
<p>Objav receptora fosfolipázy A2 typu M ako hlavného autoantigénu zmenil diagnostiku membránovej nefropatie (MN). V pôvodnej práci malo protilátky proti PLA2R 26 z 37 pacientov (70 %) s idiopatickou MN, nie však pacienti so sekundárnou formou. Protilátky patrili prevažne do podtriedy IgG4, ktorá dominuje aj v imunitných depozitoch. [2]</p>
<p>Titer anti-PLA2R dnes slúži na diagnostiku, odhad rizika aj na sledovanie odpovede na liečbu. Odporúčanie KDIGO 2021 pre glomerulové choroby s protilátkami počíta pri hodnotení rizika a pri rozhodovaní o imunosupresii. [3] V skúšaní MENTOR klesali protilátky po rituximabe rýchlejšie a výraznejšie ako po cyklosporíne u pacientov, ktorí dosiahli remisiu. [4] Väčšina doterajších prác však pracovala s jednotlivými hodnotami, nie s celkovým priebehom titrov.</p>
<h2>Metodika</h2>
<p>Autori retrospektívne analyzovali 1528 pacientov s MN asociovanou s PLA2R z rokov 2011 až 2022. Každý pacient mal aspoň tri sériové merania protilátok anti-PLA2R. Na identifikáciu typických priebehov použili skupinové modelovanie trajektórií (group-based trajectory modeling). Vzťah trajektórií k výsledkom hodnotili viacrozmernými Coxovými modelmi proporcionálnych rizík, logistickou regresiou a Kaplanovou a Meierovou analýzou. [1]</p>
<h2>Výsledky</h2>
<p>Model rozlíšil štyri trajektórie: stúpajúcu (5,3 %), stabilne nízku (74,8 %), klesajúcu (14,9 %) a stabilne vysokú (5,0 %). V skupine so stabilne nízkymi titrami došlo k zhoršeniu funkcie obličiek u 15,3 %, k nedosiahnutiu klinickej remisie u 18,8 % a k relapsu u 31,6 % pacientov. Táto skupina slúžila ako referenčná. [1]</p>
<div class="table-responsive" role="region" aria-label="Riziko výsledkov podľa trajektórie protilátok anti-PLA2R" tabindex="0">
<table>
<thead><tr><th scope="col">Trajektória</th><th scope="col">Zhoršenie funkcie obličiek, aHR (95 % CI)</th><th scope="col">Klinická remisia, aHR</th><th scope="col">Relaps, aOR</th></tr></thead>
<tbody>
<tr><th scope="row">Stúpajúca</th><td>3,69 (od 2,57 do 5,30)</td><td>0,38</td><td>3,13</td></tr>
<tr><th scope="row">Klesajúca</th><td>1,66 (od 1,24 do 2,21)</td><td>0,61</td><td>2,35</td></tr>
<tr><th scope="row">Stabilne vysoká</th><td>4,18 (od 2,91 do 6,00)</td><td>0,28</td><td>3,17</td></tr>
</tbody>
</table>
</div>
<p>aHR je upravený pomer rizík, aOR upravený pomer šancí a CI interval spoľahlivosti; referenciou je stabilne nízka trajektória. Asociácie boli konzistentné v podskupinách podľa pohlavia a veku. [1]</p>
<h2>Klinický význam</h2>
<p>Výsledok potvrdzuje intuíciu z praxe a dáva jej mieru. Pacient, ktorého titer neklesá alebo stúpa, má výrazne vyššie riziko zlyhania liečby a straty funkcie obličiek. Takýto priebeh je signálom na skoršie prehodnotenie liečby, kontrolu adherencie alebo dávkovania a zváženie zmeny imunosupresie. Štúdia však netestovala, či zmena liečby podľa trajektórie zlepší výsledky. Ide o prognostický, nie terapeutický dôkaz.</p>
<p>Zaujímavá je klesajúca trajektória. Pacienti v nej mali stále vyššie riziko ako pacienti so stabilne nízkymi titrami, hoci protilátky klesali. Pravdepodobne odráža vyššiu počiatočnú aktivitu choroby a už vzniknuté poškodenie. Pokles protilátok je teda žiaduci, no sám osebe neznamená, že pacient sa dostal do kategórie nízkeho rizika.</p>
<p>Trajektórie sú definované retrospektívne, z celého obdobia sledovania. V reálnom čase lekár vidí len doterajšie merania, a teda nevie s istotou, do ktorej skupiny pacient napokon patrí. Praktické využitie bude vyžadovať jednoduchšie pravidlá, napríklad hodnotenie zmeny titra za určitý čas od začiatku liečby.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Retrospektívny dizajn a podmienka aspoň troch meraní: pacienti s menším počtom meraní, napríklad s rýchlou remisiou alebo včasným zlyhaním, nemuseli byť zahrnutí.</li>
<li>Abstrakt neuvádza krajinu ani centrá, použitú metódu stanovenia protilátok, definíciu zhoršenia funkcie obličiek ani druh liečby v jednotlivých skupinách.</li>
<li>Rozdielna liečba medzi trajektóriami je možným mätúcim faktorom.</li>
<li>Spracované podľa abstraktu, plný text nebol dostupný v PubMed Central.</li>
</ul>
<h2>Záver</h2>
<p>Priebeh protilátok anti-PLA2R v čase rozlišuje pacientov s membránovou nefropatiou podľa rizika lepšie ako jednorazové meranie. Stúpajúce alebo stabilne vysoké titre sú spojené s približne trojnásobne až štvornásobne vyšším rizikom zhoršenia funkcie obličiek a s častejšími relapsmi.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Siwen Gong, Dacheng Chen, Feng Xu, Zhe Li, Aijuan Li, Zhihong Liu, Mengyao Zeng. Anti-Phospholipase A2 Receptor Antibody Trajectories for Predicting Prognosis in Patients with Phospholipase A2 Receptor-Associated Membranous Nephropathy. Am J Nephrol. 2026;57(6):700-710. <a href="https://pubmed.ncbi.nlm.nih.gov/43147949/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1159/000550352" target="_blank" rel="noopener noreferrer">DOI 10.1159/000550352</a> · <a href="https://academic.oup.com/ajn/article/57/6/700/9201169" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Laurence H Beck, Ramon G B Bonegio, Gérard Lambeau, David M Beck, David W Powell, Timothy D Cummins, Jon B Klein, David J Salant. M-type phospholipase A2 receptor as target antigen in idiopathic membranous nephropathy. N Engl J Med. 2009;361(1):11-21. <a href="https://pubmed.ncbi.nlm.nih.gov/19571279/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa0810457" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa0810457</a> · <a href="https://www.nejm.org/doi/abs/10.1056/NEJMoa0810457" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Brad H Rovin, Sharon G Adler, Jonathan Barratt, Frank Bridoux, Kelly A Burdge, Tak Mao Chan, H Terence Cook, Fernando C Fervenza, Keisha L Gibson, Richard J Glassock, David R W Jayne, Vivekanand Jha, Adrian Liew, Zhi-Hong Liu, Juan M Mejía-Vilet, Carla M Nester, Jai Radhakrishnan, Elizabeth M Rave, Heather N Reich, Pierre Ronco, Jan-Stephan F Sanders, Sanjeev Sethi, Yusuke Suzuki, Sydney C W Tang, Vladimír Tesar, Marina Vivarelli, Jack F M Wetzels, Lyubov Lytvyn, Jonathan C Craig, David J Tunnicliffe, Martin Howell, Marcello A Tonelli, Michael Cheung, Amy Earley, Jürgen Floege. Executive summary of the KDIGO 2021 Guideline for the Management of Glomerular Diseases. Kidney Int. 2021;100(4):753-779. <a href="https://pubmed.ncbi.nlm.nih.gov/34556300/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2021.05.015" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2021.05.015</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253821005536" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Fernando C Fervenza, Gerald B Appel, Sean J Barbour, Brad H Rovin, Richard A Lafayette, Nabeel Aslam, Jonathan A Jefferson, Patrick E Gipson, Dana V Rizk, John R Sedor, James F Simon, Ellen T McCarthy, Paul Brenchley, Sanjeev Sethi, Carmen Avila-Casado, Heather Beanlands, John C Lieske, David Philibert, Tingting Li, Lesley F Thomas, Dolly F Green, Luis A Juncos, Lada Beara-Lasic, Samuel S Blumenthal, Amy N Sussman, Stephen B Erickson, Michelle Hladunewich, Pietro A Canetta, Lee A Hebert, Nelson Leung, Jay Radhakrishnan, Heather N Reich, Samir V Parikh, Debbie S Gipson, Dominic K Lee, Bruno R da Costa, Peter Jüni, Daniel C Cattran, MENTOR Investigators. Rituximab or Cyclosporine in the Treatment of Membranous Nephropathy. N Engl J Med. 2019;381(1):36-46. <a href="https://pubmed.ncbi.nlm.nih.gov/31269364/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa1814427" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa1814427</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa1814427" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'trajektorie-protilatok-anti-pla2r-membranozna-nefropatia',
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
