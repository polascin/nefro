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
    'title' => 'Skóre K-BIT: odhad rizika krvácania pred biopsiou natívnej obličky',
    'slug' => 'skore-k-bit-krvacanie-biopsia-oblicky',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Japonské skóre K-BIT zo 78 817 biopsií používa vek, diagnózu, BMI a komorbiditu. Pacienti so skóre do 2 bodov mali riziko závažného krvácania 0,37 % a mohli by ísť domov v deň výkonu.',
    'content' => <<<'HTML'
<p>Japonská celoštátna analýza 78 817 perkutánnych biopsií natívnej obličky vytvorila jednoduché skóre K-BIT (Kidney biopsy Bleeding Index for Triage), ktoré pred výkonom odhaduje riziko závažného krvácania. Celkové riziko bolo 1,46 %. Pacienti so skóre 2 a menej, ktorí tvorili 55,4 % validačnej kohorty, mali riziko 0,37 % a mohli by byť kandidátmi na prepustenie v deň výkonu. [1]</p>
<figure><img src="img/skore-k-bit-krvacanie-biopsia-oblicky.jpg" width="1600" height="1000" loading="lazy" alt="Biopsická ihla a ultrazvuková sonda na sterilnom zelenom rúšku."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Metaanalýza 118 064 biopsií natívnych obličiek odhadla, že krvácanie vyžadujúce transfúziu nastane po 1,6 % výkonov, intervenčné zastavenie krvácania po 0,3 % a úmrtie po 0,06 %. Komplikácie boli častejšie u hospitalizovaných pacientov a pri akútnom ochorení obličiek. [2] Dĺžka observácie po biopsii sa medzi centrami výrazne líši, od niekoľkých hodín pri ambulantnom výkone po niekoľkodňovú hospitalizáciu. Japonsko má tradične dlhú observáciu, čo poskytlo údaje o krvácaní v jednotlivých dňoch po výkone. O bezpečnosti biopsie u vysokorizikových pacientov pri štandardizovanom postupe sme písali v článku o <a href="https://nefro.polascin.net/article.php?slug=rocky-protokol-biopsia-nativnej-oblicky-vysoke-riziko">protokole ROCKY</a>.</p>
<h2>Metodika</h2>
<p>Retrospektívna štúdia použila japonskú celoštátnu databázu hospitalizácií z rokov 2016 až 2021. Zahrnula dospelých po perkutánnej biopsii natívnej obličky. Závažné krvácanie bolo definované ako transfúzia krvi alebo chirurgické či intervenčné zastavenie krvácania do šiestich dní po výkone. Rizikové faktory autori hodnotili logistickou a penalizovanou multinomickou regresiou a koeficienty pre deň výkonu previedli na celé body. Skóre validovali na oddelenej testovacej časti tých istých údajov. [1]</p>
<p>Skóre tvoria štyri premenné dostupné pred výkonom: vek, diagnostická skupina, index telesnej hmotnosti (BMI) a Charlsonov index komorbidity. Najvyšší počet bodov za diagnózu dostávajú akútne poškodenie obličiek, rýchlo progredujúca glomerulonefritída s vaskulitídou spojenou s ANCA, systémový lupus erythematosus a skupina s mnohopočetným myelómom, monoklonálnou gamapatiou a amyloidózou. Celkové skóre má rozsah 0 až 9 bodov. [1]</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Riziko krvácania po biopsii obličky podľa skóre K-BIT" tabindex="0">
<table>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">Hodnota</th></tr></thead>
<tbody>
<tr><th scope="row">Celkové riziko závažného krvácania</th><td>1,46 %</td></tr>
<tr><th scope="row">Akútne poškodenie obličiek oproti chronickej glomerulonefritíde</th><td>pomer šancí 10,9 (8,55 až 13,9)</td></tr>
<tr><th scope="row">Rýchlo progredujúca glomerulonefritída oproti chronickej glomerulonefritíde</th><td>pomer šancí 6,67 (5,48 až 8,12)</td></tr>
<tr><th scope="row">Skóre ≤ 2: podiel pacientov vo validačnej kohorte</th><td>55,4 %</td></tr>
<tr><th scope="row">Skóre ≤ 2: riziko krvácania</th><td>0,37 %</td></tr>
<tr><th scope="row">Simulované ušetrené dni hospitalizácie</th><td>332 na 100 pacientov</td></tr>
</tbody>
</table>
</div>
<p>Vyšší vek a nižší BMI boli nezávisle spojené s vyšším rizikom. Medián veku bol 55 rokov a 70,9 % pacientov dostalo hemostatiká, najčastejšie kombináciu kyseliny tranexámovej s karbazochrómom. [1]</p>
<h2>Interpretácia</h2>
<p>Skóre K-BIT nevyžaduje laboratórne hodnoty po výkone ani zobrazovanie, dá sa vypočítať pri plánovaní biopsie. Pomáha vybrať pacientov, u ktorých je ambulantná biopsia s krátkou observáciou rozumná, a naopak tých, u ktorých má zmysel dlhšia hospitalizácia. Vzťah medzi akútnym poškodením obličiek a krvácaním potvrdzuje aj metaanalýza. [1][2]</p>
<p>Prenos do slovenskej praxe má limity. Skóre nepoužíva krvný tlak, hemoglobín, trombocyty, koagulačné parametre ani veľkosť obličiek, ktoré sa bežne zvažujú pred výkonom. Japonská populácia má nižší BMI a rutinné podávanie hemostatík je v Európe neobvyklé. Skóre preto môže doplniť, nie nahradiť, obvyklé posúdenie rizika. [1]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Administratívna databáza bez údajov o technike biopsie, veľkosti ihly a počte vzoriek.</li>
<li>Len vnútorná validácia; externá validácia mimo Japonska chýba.</li>
<li>Výsledok „transfúzia alebo intervencia“ neopisuje menšie krvácania, ktoré tiež ovplyvňujú observáciu.</li>
</ul>
<h2>Záver</h2>
<p>K-BIT je jednoduchý nástroj na odhad rizika krvácania pred biopsiou natívnej obličky. V japonských údajoch identifikoval polovicu pacientov s veľmi nízkym rizikom. Pred použitím pri rozhodovaní o ambulantnej biopsii v Európe ho treba externe overiť. [1][2]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Rena Suzukawa, Daiei Takahashi, Takanori Hasegawa, Shunsuke Inaba, Ken Ikenouchi, Yuta Nakano, Yurina Yataka, Mizuki Watada, Motoki Hoshino, Wakana Shoda, Tamaki Kuyama, Eisei Sohara, Kiyohide Fushimi, Shinichi Uchida, Shintaro Mandai. Creation of a Pre-biopsy Clinical Risk Score for Major Bleeding After Kidney Biopsy. Kidney Int Rep. 2026;11(12):107118. <a href="https://pubmed.ncbi.nlm.nih.gov/42985525/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.ekir.2026.107118" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2026.107118</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2468024926033504" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Emilio D Poggio, Robyn L McClelland, Kristina N Blank, Spencer Hansen, Shweta Bansal, Andrew S Bomback, Pietro A Canetta, Pascale Khairallah, Krzysztof Kiryluk, Stewart H Lecker, Gearoid M McMahon, Paul M Palevsky, Samir Parikh, Sylvia E Rosas, Katherine Tuttle, Miguel A Vazquez, Anitha Vijayan, Brad H Rovin, Kidney Precision Medicine Project. Systematic Review and Meta-Analysis of Native Kidney Biopsy Complications. Clin J Am Soc Nephrol. 2020;15(11):1595-1602. <a href="https://pubmed.ncbi.nlm.nih.gov/33060160/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.2215/CJN.04710420" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.04710420</a> · <a href="https://www.ovid.com/jnls/cjasn/fulltext/10.2215/cjn.04710420~systematic-review-and-meta-analysis-of-native-kidney-biopsy" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'skore-k-bit-krvacanie-biopsia-oblicky',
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
