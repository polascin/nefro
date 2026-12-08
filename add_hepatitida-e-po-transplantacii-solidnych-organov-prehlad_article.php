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
    'title' => 'Hepatitída E po transplantácii solídnych orgánov: systematický prehľad',
    'slug' => 'hepatitida-e-po-transplantacii-solidnych-organov-prehlad',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Prehľad 272 prípadov hepatitídy E po transplantácii, z toho 124 príjemcov obličky: infekcia bola väčšinou bezpríznaková, diagnóza oneskorená o sedem mesiacov a u 63,6 % prešla do chronickej formy.',
    'content' => <<<'HTML'
<p>Systematický prehľad 42 observačných štúdií a 78 kazuistík a sérií prípadov opisuje infekciu vírusom hepatitídy E (HEV) po transplantácii solídnych orgánov. Z 272 podrobne opísaných pacientov bolo 124 príjemcov obličky. Infekcia bola väčšinou bezpríznaková, s miernym vzostupom transamináz, diagnóza sa oneskorila v mediáne o sedem mesiacov a u 63,6 % pacientov prešla do chronickej formy. [1]</p>
<figure><img src="img/hepatitida-e-po-transplantacii-solidnych-organov-prehlad.jpg" width="1600" height="1000" loading="lazy" alt="Skúmavky so vzorkami krvi v stojane pri prístroji na molekulárne vyšetrenie."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Hepatitída E sa dlho považovala za ochorenie rozvojových krajín. Dnes je známe, že HEV je endemický vo väčšine krajín s vysokým príjmom a v Európe ide prevažne o zoonózu spôsobenú genotypom 3, ktorý je v mnohých európskych krajinách najčastejšou príčinou akútnej vírusovej hepatitídy získanej na mieste. [3] U imunokompetentných ľudí prebieha infekcia zvyčajne samoliečiteľne. U imunosuprimovaných príjemcov transplantátu môže prejsť do chronickej infekcie s rizikom fibrózy pečene.</p>
<p>Odporúčanie Európskej asociácie pre štúdium pečene (EASL) z roku 2018 sa sústreďuje na genotypy 3 a 4 a pri imunosuprimovaných pacientoch zdôrazňuje priamy dôkaz vírusovej RNA, pretože sérologické vyšetrenie môže byť falošne negatívne. [3]</p>
<h2>Metodika</h2>
<p>Autori prehľadali databázy PubMed a Ovid/MEDLINE do mája 2026 s kľúčovými slovami pre akútnu a chronickú hepatitídu E a transplantáciu solídneho orgánu. Zahrnuli 42 observačných štúdií a 78 kazuistík alebo sérií prípadov a z nich vyťažili údaje o 272 jednotlivých pacientoch. [1]</p>
<h2>Výsledky</h2>
<p>Prevalencia HEV sa medzi štúdiami pohybovala od 0,2 % do 55,6 %. Chronická infekcia bola zaznamenaná u 86 zo 153 pacientov (56,2 %) v prierezových štúdiách a u 414 zo 474 (87,3 %) v kohortových štúdiách. [1]</p>
<div class="table-responsive" role="region" aria-label="Charakteristika 272 prípadov HEV po transplantácii" tabindex="0">
<table>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">Hodnota</th></tr></thead>
<tbody>
<tr><th scope="row">Transplantované orgány</th><td>obličky 124, pečeň 84, pľúca 28, srdce 25, iné 11</td></tr>
<tr><th scope="row">Muži</th><td>186 z 256 (72,7 %)</td></tr>
<tr><th scope="row">Bez príznakov</th><td>92 zo 142 (64,8 %)</td></tr>
<tr><th scope="row">Medián ALT</th><td>125 IU/l</td></tr>
<tr><th scope="row">Medián oneskorenia diagnózy</th><td>7 mesiacov (od 0,5 do 60)</td></tr>
<tr><th scope="row">Dôkaz HEV RNA</th><td>262 z 272 (96,3 %)</td></tr>
<tr><th scope="row">Genotyp 3</th><td>195 z 212 (91 %)</td></tr>
<tr><th scope="row">Chronická infekcia</th><td>173 z 272 (63,6 %)</td></tr>
<tr><th scope="row">Progresia do fibrózy pečene medzi biopsovanými</th><td>15 z 96 (15,6 %)</td></tr>
<tr><th scope="row">Antivírusová liečba, z toho ribavirín</th><td>127 (46,7 %), ribavirín 117 (92,1 %)</td></tr>
<tr><th scope="row">Nažive pri poslednom sledovaní</th><td>205 z 232 (88,4 %)</td></tr>
<tr><th scope="row">Eradikácia vírusu medzi žijúcimi</th><td>133 z 205 (64,9 %)</td></tr>
</tbody>
</table>
</div>
<h2>Porovnanie s ďalšími dôkazmi</h2>
<p>Hlavným podkladom pre liečbu ribavirínom zostáva francúzska multicentrická séria 59 príjemcov solídnych orgánov, z nich 37 príjemcov obličky, s pretrvávajúcou viremiou HEV. Po ribaviríne v mediáne dávky 600 mg denne a mediáne trvania troch mesiacov dosiahlo trvalú virologickú odpoveď 78 % pacientov. Hlavným nežiaducim účinkom bola anémia, ktorá viedla k zníženiu dávky u 29 % pacientov. [2] Aj táto séria bola retrospektívna, randomizované skúšania liečby chronickej hepatitídy E chýbajú.</p>
<h2>Klinický význam pre transplantačnú nefrológiu</h2>
<p>Prehľad pripomína, že pri pretrvávajúcom nevysvetlenom miernom vzostupe transamináz u príjemcu obličky treba myslieť na HEV a vyšetriť HEV RNA, nielen protilátky. [1, 3] Typický priebeh bez príznakov a s ALT okolo 125 IU/l ľahko vedie k pripísaniu nálezu liekovej hepatotoxicite, steatóze alebo inej infekcii, čo zodpovedá dlhému oneskoreniu diagnózy.</p>
<p>Pri ribaviríne u príjemcu obličky treba počítať s tým, že sa vylučuje obličkami a že anémia je častá. Dávku treba prispôsobiť funkcii štepu a krvný obraz sledovať. Odporúčanie EASL uvádza aj možnosť znížiť imunosupresiu tam, kde je to bezpečné, ako prvý krok pri chronickej infekcii. [3]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Väčšinu individuálnych údajov tvoria kazuistiky a série prípadov s publikačným skreslením v prospech závažnejších alebo neobvyklých prípadov.</li>
<li>Veľmi rozdielna prevalencia odráža odlišné testy, populácie a krajiny.</li>
<li>Chýbajúce údaje u časti pacientov, preto sa menovatele líšia.</li>
<li>Prehľad prehľadával iba dve databázy.</li>
<li>Článok vychádza z abstraktu, plný text nebol dostupný.</li>
</ul>
<h2>Záver</h2>
<p>Hepatitída E po transplantácii obličky prebieha často nenápadne a v takmer dvoch tretinách opísaných prípadov prechádza do chronickej formy. Pri nevysvetlenom pretrvávajúcom vzostupe transamináz je namieste vyšetriť HEV RNA, pretože negatívna sérológia infekciu nevylučuje.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Cybele Lara R Abad, Raymund R Razonable. A Systematic Review of Hepatitis E Virus Infections in Solid Organ Transplant Recipients. Clin Transplant. 2026;40(12):e70786. <a href="https://pubmed.ncbi.nlm.nih.gov/43145004/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1111/ctr.70786" target="_blank" rel="noopener noreferrer">DOI 10.1111/ctr.70786</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/ctr.70786" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Nassim Kamar, Jacques Izopet, Simona Tripon, Michael Bismuth, Sophie Hillaire, Jérôme Dumortier, Sylvie Radenne, Audrey Coilly, Valérie Garrigue, Louis D&#x27;Alteroche, Matthias Buchler, Lionel Couzi, Pascal Lebray, Sebastien Dharancy, Anne Minello, Maryvonne Hourmant, Anne-Marie Roque-Afonso, Florence Abravanel, Stanislas Pol, Lionel Rostaing, Vincent Mallet. Ribavirin for chronic hepatitis E virus infection in transplant recipients. N Engl J Med. 2014;370(12):1111-20. <a href="https://pubmed.ncbi.nlm.nih.gov/24645943/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa1215246" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa1215246</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa1215246" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>European Association for the Study of the Liver. EASL Clinical Practice Guidelines on hepatitis E virus infection. J Hepatol. 2018;68(6):1256-1271. <a href="https://pubmed.ncbi.nlm.nih.gov/29609832/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.jhep.2018.03.005" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.jhep.2018.03.005</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0168827818301557" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'hepatitida-e-po-transplantacii-solidnych-organov-prehlad',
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
