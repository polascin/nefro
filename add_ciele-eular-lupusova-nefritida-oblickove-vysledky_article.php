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
    'title' => 'Včasné ciele EULAR a obličkové výsledky pri lupusovej nefritíde',
    'slug' => 'ciele-eular-lupusova-nefritida-oblickove-vysledky',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Pacienti s proliferatívnou lupusovou nefritídou, ktorí dosiahli včasné ciele EULAR po 3 a 6 mesiacoch, mali po dvoch rokoch o polovicu menej často pokles eGFR o 30 %. Rozhodoval najmä pokles proteinúrie.',
    'content' => <<<'HTML'
<p>Japonská multicentrická kohorta s biopticky potvrdenou proliferatívnou lupusovou nefritídou ukázala, že pacienti, ktorí dosiahli včasné ciele odpovede podľa EULAR (Európska aliancia asociácií pre reumatológiu), mali po 24 mesiacoch približne o polovicu menej často pokles eGFR najmenej o 30 %. Najviac prognostickej informácie niesol pokles proteinúrie. [1]</p>
<figure><img src="img/ciele-eular-lupusova-nefritida-oblickove-vysledky.jpg" width="1600" height="1000" loading="lazy" alt="Mikroskop a podložné sklíčka na stole patologického laboratória."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Odporúčania EULAR pre systémový lupus erythematosus z roku 2023 stanovujú pri lupusovej nefritíde včasné medzníky: pokles proteinúrie najmenej o 25 % do 3 mesiacov a najmenej o 50 % do 6 mesiacov, so zachovanou funkciou obličiek. [2] Odporúčanie KDIGO 2024 hodnotí úplnú a čiastočnú odpoveď na liečbu predovšetkým po 6 až 12 mesiacoch. [3] Či skoré medzníky skutočne predpovedajú osud obličky, nebolo dosiaľ dostatočne overené.</p>
<h2>Metodika</h2>
<p>Retrospektívna kohorta zahŕňala dospelých s triedou III alebo IV lupusovej nefritídy, s triedou V alebo bez nej, z viacerých japonských pracovísk. Cieľ po 3 mesiacoch bol definovaný ako pokles pomeru bielkovín a kreatinínu v moči najmenej o 25 % pri zachovanej funkcii obličiek, cieľ po 6 mesiacoch ako pokles najmenej o 50 %. Primárnym výsledkom bol pokles eGFR najmenej o 30 % po 24 mesiacoch, počítaný od vyššej z hodnôt na začiatku alebo po 3 mesiacoch. Použili sa viacnásobná logistická regresia a lineárne zmiešané modely. [1]</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Pokles eGFR o 30 percent podľa dosiahnutia cieľov EULAR" tabindex="0">
<table>
<thead><tr><th scope="col">Cieľ EULAR</th><th scope="col">Dosiahli</th><th scope="col">Nedosiahli</th><th scope="col">Upravený OR (95 % IS)</th></tr></thead>
<tbody>
<tr><th scope="row">po 3 mesiacoch</th><td>24/213 (11,3 %)</td><td>18/80 (22,5 %)</td><td>0,40 (0,20 až 0,82)</td></tr>
<tr><th scope="row">po 6 mesiacoch</th><td>31/246 (12,6 %)</td><td>11/42 (26,2 %)</td><td>0,40 (0,17 až 0,91)</td></tr>
</tbody>
</table>
</div>
<p>Trajektórie eGFR boli u pacientov, ktorí ciele dosiahli, vyššie, ale rozdiel sa objavil ešte pred zaradením podľa 6-mesačného cieľa. V landmarkovej analýze po 3 mesiacoch zložený cieľ nepridal informáciu k samotnej funkcii obličiek v tom čase, kým kritérium poklesu proteinúrie zostalo spojené s ďalším poklesom eGFR (OR 0,34; 0,14 až 0,86). Pri zohľadnení zhlukovania podľa pracovísk prestal byť 6-mesačný cieľ štatisticky významný. [1]</p>
<h2>Interpretácia</h2>
<p>Výsledky podporujú prax kontrolovať proteinúriu už po troch mesiacoch liečby a nečakať s hodnotením odpovede do pol roka. Pacient, ktorému proteinúria do troch mesiacov neklesne aspoň o štvrtinu, by mal byť dôvodom na prehodnotenie adherencie, dávok a liečebného režimu. [1][2]</p>
<p>Nedosiahnutie cieľa však samo nedokazuje, že zmena liečby zlepší prognózu. Ide o asociáciu v observačnej kohorte a časť rozdielu odráža východiskovú závažnosť ochorenia. [1][3]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Retrospektívny dizajn, japonská populácia, rovnica eGFR pre japonskú populáciu.</li>
<li>Menšie skupiny pacientov, ktorí ciele nedosiahli, a široké intervaly spoľahlivosti.</li>
<li>Sledovanie 24 mesiacov, bez tvrdých výsledkov ako zlyhanie obličiek.</li>
</ul>
<h2>Záver</h2>
<p>Dosiahnutie včasných cieľov EULAR bolo pri proliferatívnej lupusovej nefritíde spojené s lepším vývojom funkcie obličiek. Pokles proteinúrie do troch mesiacov je užitočným skorým signálom odpovede na liečbu. [1]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Ryosuke Umeda, Shun Minatoguchi, Hidekazu Ikeuchi, Keiju Hiromura, Naotake Tsuboi, Yukio Yuzawa, Yutaka Kawahito, Takahiro Seno, Kazuro Kamada, Michihito Kono, Akiho Iwashita, Akira Onishi, Kentaro Minowa, Naoto Tamura, Shinya Kaname, Takahisa Kawakami, Yoshiya Tanaka, Satoshi Kubo, Hayato Shimizu, Shuji Sumitomo, Kazuoto Hiramoto, Yuko Kaneko, Tomohiro Koga, Takuya Tomokawa, Hiroko Sato, Tomonori Ishii, Nobuyuki Yajima, Hirofumi Amano, Takayuki Kon, Shoichi Maruyama, Sawako Kato, Hiromi Shimada, Hiroaki Dobashi, Masahiro Ayano, Hiroaki Niiro, Shinsuke Yasuda, Tadashi Hosoya, Isao Matsumoto, Yuya Kondo, Yasunori Iwata, Shiori Nakagawa, Takahisa Gono, Masataka Kuwana, Tatsuya Atsumi, Koichiro Ohmura, Hiroki Hayashi. Early EULAR Target Achievement and Kidney Outcomes in Lupus Nephritis. Kidney Int Rep. 2026;11(12):107079. <a href="https://pubmed.ncbi.nlm.nih.gov/42991662/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.ekir.2026.107079" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2026.107079</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2468024926033115" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Antonis Fanouriakis, Myrto Kostopoulou, Jeanette Andersen, Martin Aringer, Laurent Arnaud, Sang-Cheol Bae, John Boletis, Ian N Bruce, Ricard Cervera, Andrea Doria, Thomas Dörner, Richard A Furie, Dafna D Gladman, Frederic A Houssiau, Luís Sousa Inês, David Jayne, Marios Kouloumas, László Kovács, Chi Chiu Mok, Eric F Morand, Gabriella Moroni, Marta Mosca, Johanna Mucke, Chetan B Mukhtyar, György Nagy, Sandra Navarra, Ioannis Parodis, José M Pego-Reigosa, Michelle Petri, Bernardo A Pons-Estel, Matthias Schneider, Josef S Smolen, Elisabet Svenungsson, Yoshiya Tanaka, Maria G Tektonidou, Yk Onno Teng, Angela Tincani, Edward M Vital, Ronald F van Vollenhoven, Chris Wincup, George Bertsias, Dimitrios T Boumpas. EULAR recommendations for the management of systemic lupus erythematosus: 2023 update. Ann Rheum Dis. 2024;83(1):15-29. <a href="https://pubmed.ncbi.nlm.nih.gov/37827694/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1136/ard-2023-224762" target="_blank" rel="noopener noreferrer">DOI 10.1136/ard-2023-224762</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0003496724003868" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) Lupus Nephritis Work Group. KDIGO 2024 Clinical Practice Guideline for the management of LUPUS NEPHRITIS. Kidney Int. 2024;105(1S):S1-S69. <a href="https://pubmed.ncbi.nlm.nih.gov/38182286/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2023.09.002" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.09.002</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253823006270" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'ciele-eular-lupusova-nefritida-oblickove-vysledky',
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
