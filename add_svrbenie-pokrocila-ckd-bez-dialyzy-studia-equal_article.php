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
    'title' => 'Svrbenie u starších pacientov s CKD v štádiách 4 až 5 bez dialýzy: sedem rokov štúdie EQUAL',
    'slug' => 'svrbenie-pokrocila-ckd-bez-dialyzy-studia-equal',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'V štúdii EQUAL malo svrbenie priemerne 55 % pacientov vo veku nad 65 rokov s CKD 4 až 5 bez dialýzy, štvrtina s vysokou záťažou. Príznak v čase kolísal, preto treba naň pýtať opakovane.',
    'content' => <<<'HTML'
<p>Európska prospektívna štúdia EQUAL sledovala až sedem rokov 1380 pacientov vo veku 65 rokov a viac s chronickou chorobou obličiek (CKD) v štádiách 4 až 5 bez dialýzy. Svrbenie uvádzalo na začiatku 53 % z nich a štvrtina ho vnímala ako veľmi zaťažujúce. Počas sledovania malo svrbenie priemerne 55 % pacientov a jeho výskyt sa u toho istého človeka menil v čase. [1]</p>
<figure><img src="img/svrbenie-pokrocila-ckd-bez-dialyzy-studia-equal.jpg" width="1600" height="1000" loading="lazy" alt="Ruka staršieho človeka na predlaktí s jemne suchou kožou na svetlom pozadí."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Svrbenie spojené s CKD patrí k desiatim najčastejším a najviac zaťažujúcim príznakom zlyhania obličiek. Väčšina údajov pochádza od pacientov liečených dialýzou. O pacientoch v pokročilých štádiách bez dialýzy sa vie menej. [1]</p>
<p>Prierezová analýza štúdie CKDopps s 3780 pacientmi v štádiách 3 až 5 bez dialýzy zo Spojených štátov, Brazílie a Francúzska zistila stredne silné až veľmi silné svrbenie u 24 % z nich. Častejšie bolo u starších pacientov, žien a v štádiu 5. Pacienti so stredne silným svrbením mali horšiu telesnú aj duševnú kvalitu života a častejšie uvádzali depresiu (pomer prevalencií 1,83) a nepokojný spánok (1,69). [2]</p>
<h2>Metodika</h2>
<p>EQUAL (European Quality Study) je prospektívna multicentrická štúdia pacientov vo veku 65 rokov a viac, u ktorých prvýkrát klesla odhadovaná glomerulová filtrácia (eGFR) na 20 ml/min/1,73 m² alebo nižšie. Prítomnosť a záťaž svrbenia sa hodnotili každé tri až šesť mesiacov od marca 2012 do mája 2022 dotazníkom Dialysis Symptom Index s päťstupňovou škálou. Vysoká záťaž znamenala skóre 4 alebo 5. Kumulatívnu incidenciu autori odhadli funkciou kumulatívnej incidencie. [1]</p>
<h2>Výsledky</h2>
<p>Na začiatku tvorili 66 % pacientov muži, priemerný vek bol 76 rokov, priemerná eGFR 17 ml/min/1,73 m² a fosfatémia 1,3 mmol/l. Diabetes malo 41 % a kardiovaskulárne ochorenie 47 % pacientov. [1]</p>
<div class="table-responsive" role="region" aria-label="Svrbenie v štúdii EQUAL" tabindex="0">
<table>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">Hodnota</th></tr></thead>
<tbody>
<tr><th scope="row">Svrbenie na začiatku</th><td>53 %</td></tr>
<tr><th scope="row">Vysoká záťaž svrbením na začiatku</th><td>26 %</td></tr>
<tr><th scope="row">Priemerný podiel pacientov so svrbením počas 7 rokov</th><td>55 %</td></tr>
<tr><th scope="row">Priemerné skóre záťaže (95 % CI)</th><td>2,8 (od 2,8 do 2,9)</td></tr>
<tr><th scope="row">Sedemročná kumulatívna incidencia u pacientov bez svrbenia na začiatku (95 % CI)</th><td>43 % (od 39 do 47 %)</td></tr>
</tbody>
</table>
</div>
<p>Svrbenie nebolo stálym stavom. Viac ako 10 % pacientov každých šesť mesiacov prechádzalo medzi prítomnosťou a neprítomnosťou príznaku. [1]</p>
<h2>Interpretácia</h2>
<p>Štúdia ukazuje, že svrbenie nie je problémom až dialyzovaných pacientov. U starších pacientov s pokročilou CKD sa vyskytuje približne u každého druhého a takmer u polovice tých, ktorí ho na začiatku nemali, sa objaví do siedmich rokov. Odhad je vyšší ako v CKDopps, čo môže súvisieť so staršou populáciou, pokročilejším štádiom aj odlišným spôsobom otázky (prítomnosť príznaku oproti stredne silnému a silnejšiemu svrbeniu). [1, 2]</p>
<p>Premenlivosť príznaku má dva praktické dôsledky. Jednorazové opýtanie pri jednej kontrole nemusí stačiť, pretože pacient bez svrbenia dnes ho môže mať o pol roka. A pri hodnotení účinku liečby treba počítať so spontánnym kolísaním, ktoré môže vytvoriť dojem zlepšenia aj bez zásahu.</p>
<p>Pre ambulanciu predialyzačnej starostlivosti z toho vyplýva pravidelne sa na svrbenie pýtať, hodnotiť jeho intenzitu a vplyv na spánok a náladu a zaradiť ho medzi príznaky, ktoré pacient s lekárom rieši rovnako ako únavu či nechutenstvo. Liečebné dôkazy sú však pri CKD bez dialýzy obmedzené, väčšina skúšaní prebehla u dialyzovaných pacientov.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Svrbenie bolo hodnotené jedinou otázkou dotazníka, nie podrobnou škálou svrbenia.</li>
<li>Úbytok pacientov počas sledovania (úmrtia, začatie dialýzy) môže ovplyvniť priemerné podiely v neskorších obdobiach.</li>
<li>Abstrakt neuvádza faktory spojené so svrbením ani liečbu, ktorú pacienti dostávali.</li>
<li>Populácia starších Európanov; prenos na mladších pacientov je obmedzený.</li>
<li>Článok vychádza z abstraktu, plný text nebol dostupný.</li>
</ul>
<h2>Záver</h2>
<p>Svrbenie postihuje približne polovicu starších pacientov s CKD v štádiách 4 až 5 bez dialýzy, u štvrtiny s vysokou záťažou, a v čase kolíše. Patrí medzi príznaky, na ktoré sa treba pri kontrolách pýtať opakovane.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Enise Çelebi, Merel van Diepen, Nicholas C Chesnaye, Vianda S Stel, Marie Evans, Maria K Svensson, Fergus J Caskey, Maria Pippias, Claudia Torino, Antonio Vilasi, Maciej Szymczak, Christiane Drechsler, Christoph Wanner, Friedo W Dekker, Ellen K Hoogeveen, on be half of the EQUAL study investigators. Burden of pruritus in older non-dialysis CKD stage 4-5 patients: 7-year follow-up of the EQUAL study. Nephrol Dial Transplant. 2026. Online pred tlačou. <a href="https://pubmed.ncbi.nlm.nih.gov/43008308/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/ndt/gfag256" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfag256</a> · <a href="https://academic.oup.com/ndt/advance-article/doi/10.1093/ndt/gfag256/9027787" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Nidhi Sukul, Elodie Speyer, Charlotte Tu, Brian A Bieber, Yun Li, Antonio A Lopes, Koichi Asahi, Laura Mariani, Maurice Laville, Hugh C Rayner, Bénédicte Stengel, Bruce M Robinson, Ronald L Pisoni, CKDopps and CKD-REIN investigators. Pruritus and Patient Reported Outcomes in Non-Dialysis CKD. Clin J Am Soc Nephrol. 2019;14(5):673-681. <a href="https://pubmed.ncbi.nlm.nih.gov/30975656/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.2215/CJN.09600818" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.09600818</a> · <a href="https://www.ovid.com/jnls/cjasn/abstract/10.2215/cjn.09600818~pruritus-and-patient-reported-outcomes-in-non-dialysis-ckd" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'svrbenie-pokrocila-ckd-bez-dialyzy-studia-equal',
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
