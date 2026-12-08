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
    'title' => 'Močové indexy horčíka pri diagnostike hypomagneziémie',
    'slug' => 'frakcna-exkrecia-horcika-hypomagneziemia-diagnostika',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Francúzska štúdia s 88 dospelými ukázala, že obličkovú a mimoobličkovú stratu horčíka najlepšie rozlišuje frakčná exkrécia horčíka z rannej moči nalačno. Odpad za 24 hodín nestačil.',
    'content' => <<<'HTML'
<p>Francúzska štúdia s 88 dospelými s hypomagneziémiou porovnala deväť indexov z vylučovania horčíka močom s intravenóznym záťažovým testom ako referenčnou metódou. Najlepšie rozlišovala obličkovú a mimoobličkovú stratu frakčná exkrécia horčíka (FEMg) z rannej moči nalačno (AUC 0,829). Hodnota do 1 % svedčila pre mimoobličkovú stratu, hodnota od 3 % pre obličkovú, oboje so špecificitou 91 %. Bežne používaný odpad horčíka močom za 24 hodín bol na tento účel nedostatočný. [1]</p>
<figure><img src="img/frakcna-exkrecia-horcika-hypomagneziemia-diagnostika.jpg" width="1600" height="1000" loading="lazy" alt="Skúmavky so vzorkami moču v stojane v laboratóriu."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Prečo určiť pôvod hypomagneziémie</h2>
<p>Horčík je druhý najčastejší vnútrobunkový katión a zúčastňuje sa na viac ako 600 enzýmových reakciách vrátane energetického metabolizmu a syntézy bielkovín. [2] Hypomagneziémia postihuje podľa údajov citovaných autormi viac ako 10 % pacientov s diabetom 2. typu aj hospitalizovaných pacientov a súvisí s vyššou mortalitou. [1] Príčina môže byť mimoobličková, napríklad pri inhibítoroch protónovej pumpy alebo malabsorpcii, alebo obličková, napríklad pri liečbe tiazidmi, kalcineurínovými inhibítormi, cisplatinou či pri vrodených tubulopatiách. Od pôvodu sa odvíja ďalšie vyšetrovanie aj liečba.</p>
<p>Referenčnou metódou je intravenózny záťažový test s horčíkom, ktorý porovná vzťah vylučovania horčíka a jeho plazmatickej koncentrácie s hodnotami zdravých osôb. Test je však náročný a robí sa iba v špecializovaných centrách. Doteraz používané hraničné hodnoty, napríklad FEMg nad 4 %, sa neopierali o referenčný test a neboli overené v nezávislom súbore. [1]</p>
<h2>Metodika</h2>
<p>Ritter a spolupracovníci z parížskych pracovísk retrospektívne analyzovali dospelých s pretrvávajúcou hypomagneziémiou (plazmatický horčík do 0,63 mmol/l), ktorí v rokoch 1994 až 2023 podstúpili záťažový test. Podľa testu zaradili 32 pacientov do skupiny s mimoobličkovou a 56 do skupiny s obličkovou stratou. Z rannej moči nalačno (druhá ranná vzorka) a zo zberu moču za 24 hodín vypočítali deväť indexov. Hraničné hodnoty volili so špecificitou okolo 90 %. Overili ich v nezávislom súbore 80 dospelých s geneticky potvrdenou obličkovou stratou horčíka. [1]</p>
<p>Prakticky dôležitý detail: FEMg počítali bez korekčného faktora 0,7 pre horčík viazaný na bielkoviny, teda ako podiel súčinu horčíka v moči a kreatinínu v plazme a súčinu horčíka v plazme a kreatinínu v moči, vynásobený stom. Uvedené hraničné hodnoty platia iba pre tento spôsob výpočtu. [1]</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Diagnostická výkonnosť indexov vylučovania horčíka" tabindex="0">
<table>
<thead><tr><th scope="col">Index</th><th scope="col">AUC</th></tr></thead>
<tbody>
<tr><th scope="row">FEMg z moču nalačno</th><td>0,829 (95 % CI od 0,744 do 0,914)</td></tr>
<tr><th scope="row">Koncentrácia horčíka v moči nalačno</th><td>0,795 (95 % CI od 0,687 do 0,890)</td></tr>
<tr><th scope="row">FEMg zo zberu za 24 hodín, horčík v moči nalačno prepočítaný na glomerulový filtrát</th><td>nad 0,75</td></tr>
<tr><th scope="row">Odpad horčíka za 24 hodín</th><td>0,694 v abstrakte, 0,672 v plnom texte</td></tr>
</tbody>
</table>
</div>
<p>FEMg nalačno do 1 % predpovedala mimoobličkovú stratu so špecificitou 91 % a senzitivitou 47 %. FEMg od 3 % predpovedala obličkovú stratu so špecificitou 91 % a senzitivitou 49 %. [1] Približne polovica pacientov sa teda ocitne v sivej zóne od 1 do 3 %, v ktorej index pôvod neurčí.</p>
<p>V nezávislom súbore 80 pacientov s genetickou obličkovou stratou horčíka malo FEMg nalačno od 3 % 63 pacientov, od 1 do 3 % 15 pacientov a do 1 % dvaja pacienti. [1] Hranica 3 % teda zachytila väčšinu vrodených obličkových strát a chybné zaradenie do mimoobličkovej skupiny bolo zriedkavé.</p>
<p>Plný text uvádza pre odpad horčíka za 24 hodín AUC 0,672, abstrakt 0,694. Záver o nedostatočnej výkonnosti tohto ukazovateľa platí pri oboch hodnotách. [1]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Retrospektívna štúdia z jedného referenčného centra, pacienti odoslaní na záťažový test môžu byť zložitejšie prípady.</li>
<li>Časť pacientov užívala pred testom horčík, diuretiká alebo inhibítory protónovej pumpy, čo mohlo ovplyvniť výsledky indexov.</li>
<li>Validačný súbor tvorili iba pacienti s obličkovou stratou, takže overil senzitivitu hranice 3 %, nie špecificitu hranice 1 %.</li>
<li>eGFR bola počítaná rovnicou MDRD, keďže meranie kreatinínu nebolo pred rokom 2008 štandardizované.</li>
<li>Pri pokročilej chronickej chorobe obličiek sa FEMg zvyšuje adaptačne, preto treba hranice v tejto situácii čítať opatrne.</li>
</ul>
<h2>Klinický význam</h2>
<p>Pre ambulantnú prax štúdia prináša jednoduchý postup: pri hypomagneziémii odobrať súčasne krv a druhú rannú moč nalačno a vypočítať FEMg bez korekcie 0,7. Hodnota do 1 % smeruje k hľadaniu mimoobličkovej príčiny, najmä k revízii liekov a vyšetreniu tráviaceho traktu. Hodnota od 3 % smeruje k obličkovej strate, teda k liekom pôsobiacim na tubuly a pri mladších pacientoch aj k vrodeným tubulopatiám. Pri hodnotách medzi 1 a 3 % rozhoduje klinický kontext, prípadne referenčný test. Zber moču za 24 hodín je na rozlíšenie pôvodu menej vhodný, hoci ostáva užitočný na iné účely.</p>
<h2>Záver</h2>
<p>FEMg z moču nalačno je praktický a v porovnaní s referenčným testom overený index na rozlíšenie obličkovej a mimoobličkovej hypomagneziémie, s hranicami 1 % a 3 %. Odpad horčíka za 24 hodín na tento účel nestačí.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Aude Ritter, Arthur Michon Colin, Ludwig Haydock, Marion Vallet, Anne Blanchard, Frank Bienaimé, Bertrand Knebelmann, Gabriel Morin, Marguerite Hureaux, Rosa Vargas-Poussou, Stéphanie Baron, Maude Laney, Elise Bouderlique, Marie Courbebaisse, Pascal Houillier, Caroline Prot-Bertoye. Identifying the Origin of Hypomagnesemia: Performance of Urinary Magnesium-Based Indexes. Kidney Int Rep. 2027;12(1):107147. <a href="https://pubmed.ncbi.nlm.nih.gov/43143791/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.ekir.2026.107147" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2026.107147</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2468024926033796" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Jeroen H F de Baaij, Joost G J Hoenderop, René J M Bindels. Magnesium in man: implications for health and disease. Physiol Rev. 2015;95(1):1-46. <a href="https://pubmed.ncbi.nlm.nih.gov/25540137/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1152/physrev.00012.2014" target="_blank" rel="noopener noreferrer">DOI 10.1152/physrev.00012.2014</a> · <a href="https://www.physiology.org/doi/10.1152/physrev.00012.2014" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'frakcna-exkrecia-horcika-hypomagneziemia-diagnostika',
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
