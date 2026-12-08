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
    'title' => 'Fenotypy svalov na CT a mortalita pacientov na hemodialýze',
    'slug' => 'ct-fenotypy-svalov-myosteatoza-hemodialyza',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'V japonskej kohorte 390 hemodialyzovaných pacientov súvisela nízka denzita svalov na CT s vyššou mortalitou aj pri dostatočnom množstve svalov. Celkový test fenotypov nebol významný.',
    'content' => <<<'HTML'
<p>Japonská kohorta 390 hemodialyzovaných pacientov hodnotila na natívnom CT brucha množstvo svalov a ich denzitu, ktorá odráža stukovatenie svalov (myosteatózu). Celkový test štyroch kombinovaných fenotypov nebol štatisticky významný (p = 0,071). Nízka denzita svalov však v exploračných analýzach súvisela s vyššou mortalitou, a to aj u pacientov s dostatočným množstvom svalov. Autori výsledky označujú za generujúce hypotézy. [1]</p>
<figure><img src="img/ct-fenotypy-svalov-myosteatoza-hemodialyza.jpg" width="1600" height="1000" loading="lazy" alt="Priečny CT rez bruchom so zvýraznenými chrbtovými a brušnými svalmi."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Množstvo a kvalita svalov</h2>
<p>Úbytok svalovej hmoty a zhoršenie jej kvality sú u hemodialyzovaných pacientov časté. Revidovaný európsky konsenzus EWGSOP2 chápe sarkopéniu ako zlyhanie svalu, pri ktorom je primárnym kritériom znížená svalová sila a množstvo či kvalita svalov diagnózu potvrdzujú. [2] Kvalitu svalu možno zobraziť aj pomocou CT: tukom infiltrovaný sval má nižšiu denzitu v Hounsfieldových jednotkách.</p>
<p>CT brucha podstupuje mnoho dialyzovaných pacientov z iných dôvodov. Jeden rez vo výške tretieho driekového stavca umožňuje zmerať plochu svalov, prepočítať ju na výšku (index kostrového svalstva) a odčítať ich priemernú denzitu bez ďalšej záťaže pacienta. Pri chronickej chorobe obličiek pred dialýzou bola vyššia infiltrácia svalov tukom a nižšia denzita spojená s vyššou mortalitou. [3]</p>
<h2>Metodika</h2>
<p>Abe a spolupracovníci zahrnuli 390 dospelých dialyzovaných v jednej japonskej ambulancii v auguste 2018, ktorí mali k dispozícii natívne CT brucha. Na reze vo výške tretieho driekového stavca zmerali index kostrového svalstva a denzitu svalov. Podľa mediánov súboru (index 39,3 cm²/m², denzita 34,0 HU) vytvorili štyri fenotypy: veľa svalov s vysokou denzitou, málo svalov s vysokou denzitou, veľa svalov s nízkou denzitou a málo svalov s nízkou denzitou. Mortalitu analyzovali Coxovými modelmi upravenými o vek, pohlavie, index telesnej hmotnosti, dĺžku dialýzy, diabetes, C-reaktívny proteín, korigovaný vápnik, fosfát a intaktný parathormón. Zlomeniny hodnotili Fineovým a Grayovým modelom kompetujúcich rizík. [1]</p>
<h2>Výsledky</h2>
<p>Počas mediánu sledovania 1800 dní zomrelo 151 pacientov a 69 pacientov utrpelo zlomeninu. Celkový upravený test rozdielu medzi štyrmi fenotypmi nebol štatisticky významný (p = 0,071). [1]</p>
<div class="table-responsive" role="region" aria-label="Fenotypy svalov z CT a mortalita pri hemodialýze" tabindex="0">
<table>
<thead><tr><th scope="col">Fenotyp oproti fenotypu veľa svalov s vysokou denzitou</th><th scope="col">Mortalita, HR (95 % CI)</th></tr></thead>
<tbody>
<tr><th scope="row">Veľa svalov, nízka denzita</th><td>1,86 (od 1,14 do 3,06)</td></tr>
<tr><th scope="row">Málo svalov, nízka denzita</th><td>1,72 (od 1,04 do 2,85)</td></tr>
<tr><th scope="row">Málo svalov, vysoká denzita</th><td>bez významného rozdielu</td></tr>
<tr><th scope="row">Denzita nižšia o jednu smerodajnú odchýlku (spojitá analýza)</th><td>1,40 (od 1,14 do 1,74)</td></tr>
</tbody>
</table>
</div>
<p>Párové porovnania sú exploračné: celkový test nebol významný a porovnania neboli korigované na mnohonásobné testovanie. So zlomeninami žiadna štatisticky významná súvislosť nebola, odhady však boli nepresné. [1]</p>
<h2>Interpretácia</h2>
<p>Zaujímavé je, že samotné menšie množstvo svalov pri zachovanej denzite s vyššou mortalitou nesúviselo, kým nízka denzita áno, a to aj pri dostatočnej svalovej hmote. Naznačuje to, že kvalita svalu môže niesť prognostickú informáciu, ktorú samotné meranie hmoty nezachytí. Rovnaký smer ukázali aj údaje pri chronickej chorobe obličiek pred dialýzou. [3]</p>
<p>Opatrnosť je však namieste. Pacienti s nízkou denzitou a malým množstvom svalov boli najstarší (medián 68 rokov oproti 57 rokom v referenčnej skupine). Hoci modely vek zohľadnili, nízka denzita môže súvisieť aj s nemeranými faktormi, ako je fyzická aktivita, krehkosť, podvýživa či zápal. Svalová sila a fyzická výkonnosť, ktoré EWGSOP2 považuje za kľúčové, v štúdii neboli. [1, 2]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Jedno pracovisko, retrospektívny dizajn a japonská populácia.</li>
<li>Hranice fenotypov sú mediány tohto súboru, nie overené klinické hranice.</li>
<li>Denzita v Hounsfieldových jednotkách nebola kalibrovaná ani harmonizovaná medzi prístrojmi.</li>
<li>Súbor tvorili len pacienti, ktorí mali CT k dispozícii, čo môže znamenať výber.</li>
<li>Jedno meranie na začiatku, bez sledovania zmien.</li>
<li>Bez merania sily a fyzickej výkonnosti.</li>
</ul>
<h2>Klinický význam</h2>
<p>Štúdia neprináša nový skríningový nástroj. Pripomína však, že CT urobené z iných dôvodov obsahuje informáciu o svaloch, ktorú možno pri hodnotení dialyzovaného pacienta využiť. Nízka denzita svalov môže byť signálom na cielené hodnotenie výživy, svalovej sily a fyzickej výkonnosti. Či by intervencia zameraná na kvalitu svalu zlepšila prežívanie, štúdia neskúmala.</p>
<h2>Záver</h2>
<p>V japonskej kohorte hemodialyzovaných pacientov štyri fenotypy svalov z CT celkovo mortalitu významne nerozlíšili. Exploračné analýzy však naznačujú, že nízka denzita svalov, teda myosteatóza, môže niesť prognostickú informáciu nezávislú od svalovej hmoty. Výsledok treba overiť v ďalších súboroch.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Kazuki Abe, Tomohiro Saito, Masahide Mizobuchi, Tadashi Kato, Kiryu Yoshida, Hirohito Sugawara, Tomonobu Kajio, Taro Inaba, Tomoki Shimomura, Jo Sugiyama, Satoshi Tsubata, Natsuko Hattori, Saki Kawamori, Hanami Horiguchi, Mitsuru Kawanishi, Taichi Nishimura, Toshiaki Takezaki, Noriyuki Kato, Hidetoshi Ito, Hiroaki Ogata, Fumihiko Koiwa, Hirokazu Honda. Computed tomography-derived muscle quantity and attenuation phenotypes and all-cause mortality in patients receiving maintenance haemodialysis: a retrospective cohort study. BMC Nephrol. 2026;27(1):734. <a href="https://pubmed.ncbi.nlm.nih.gov/43133329/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1186/s12882-026-05365-3" target="_blank" rel="noopener noreferrer">DOI 10.1186/s12882-026-05365-3</a> · <a href="https://link.springer.com/article/10.1186/s12882-026-05365-3?error=cookies_not_supported&amp;code=15bd69bb-e77e-471b-9528-423fb40b88fa" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Alfonso J Cruz-Jentoft, Gülistan Bahat, Jürgen Bauer, Yves Boirie, Olivier Bruyère, Tommy Cederholm, Cyrus Cooper, Francesco Landi, Yves Rolland, Avan Aihie Sayer, Stéphane M Schneider, Cornel C Sieber, Eva Topinkova, Maurits Vandewoude, Marjolein Visser, Mauro Zamboni, Writing Group for the European Working Group on Sarcopenia in Older People 2 (EWGSOP2), and the Extended Group for EWGSOP2. Sarcopenia: revised European consensus on definition and diagnosis. Age Ageing. 2019;48(1):16-31. <a href="https://pubmed.ncbi.nlm.nih.gov/30312372/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/ageing/afy169" target="_blank" rel="noopener noreferrer">DOI 10.1093/ageing/afy169</a> · <a href="https://academic.oup.com/ageing/article/48/1/16/5126243" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Alice Sabatino, Antonio C Cordeiro, Carla M Prado, Bengt Lindholm, Peter Stenvinkel, Carla Maria Avesani. Myosteatosis is associated with adiposity, metabolic derangements and mortality in patients with chronic kidney disease. Eur J Clin Nutr. 2025;79(5):475-483. <a href="https://pubmed.ncbi.nlm.nih.gov/39748057/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1038/s41430-024-01551-4" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41430-024-01551-4</a> · <a href="https://www.nature.com/articles/s41430-024-01551-4?error=cookies_not_supported&amp;code=e49d0e10-9dc5-480b-9e16-a4029ef5a281" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'ct-fenotypy-svalov-myosteatoza-hemodialyza',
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
