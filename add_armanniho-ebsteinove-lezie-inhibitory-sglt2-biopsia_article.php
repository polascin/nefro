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
    'title' => 'Armanniho a Ebsteinove lézie pri liečbe inhibítormi SGLT2',
    'slug' => 'armanniho-ebsteinove-lezie-inhibitory-sglt2-biopsia',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Japonská štúdia biopsií našla Armanniho a Ebsteinove lézie u 81 % pacientov liečených inhibítormi SGLT2, aj bez diabetu. Nález v biopsii preto už nemusí znamenať zle kontrolovaný diabetes.',
    'content' => <<<'HTML'
<p>Japonská multicentrická štúdia obličkových biopsií našla Armanniho a Ebsteinove lézie u 81 % pacientov liečených inhibítormi SGLT2, a to aj u pacientov bez diabetu. Po párovaní podľa skóre náchylnosti bola prevalencia 81,8 % oproti 4,6 % u neužívateľov. Lézie ležali prevažne v treťom segmente proximálneho tubulu, teda za úsekom, kde pôsobí transportér SGLT2. Pre bioptickú prax je to dôležité: nález už nemusí znamenať zle kontrolovaný diabetes. [1]</p>
<figure><img src="img/armanniho-ebsteinove-lezie-inhibitory-sglt2-biopsia.jpg" width="1600" height="1000" loading="lazy" alt="Histologický rez tubulmi so svetlými vakuolizovanými bunkami."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Starý histologický nález v novom kontexte</h2>
<p>Armanniho a Ebsteinove lézie sú vakuolárne zmeny tubulových epitelových buniek s nahromadeným glykogénom. Klasicky sa opisovali pri zle kontrolovanom diabete, najmä po diabetickej ketoacidóze, a ležia v zóne prechodu kôry a drene, predovšetkým vo vonkajšom pruhu vonkajšej drene. Bunky sú zväčšené, s hrubou vakuolizáciou a odtlačeným jadrom. [1]</p>
<p>Transportér SGLT2 sa nachádza na apikálnej membráne prvého a druhého segmentu proximálneho tubulu a zabezpečuje približne 97 % spätnej resorpcie glukózy v obličkách. Jeho inhibícia posúva väčšie množstvo glukózy do ďalších úsekov nefrónu. [1] Inhibítory SGLT2 sa dnes predpisujú pri chronickej chorobe obličiek s diabetom aj bez neho na základe skúšaní DAPA-CKD a EMPA-KIDNEY, v ktorých znížili riziko progresie choroby obličiek. [2, 3] Patológ preto stále častejšie hodnotí biopsiu pacienta, ktorý túto liečbu užíva.</p>
<h2>Metodika</h2>
<p>Takahashi a spolupracovníci analyzovali biopsie dospelých z rokov 2019 až 2025 z viacerých japonských pracovísk. Vylúčili príjemcov transplantátu a pacientov s tubulointersticiálnou nefritídou, pri ktorej môže byť poškodenie tubulov rozsiahle. Léziu definovali ako výrazne PAS pozitívne granuly v tubulových bunkách vonkajšieho pruhu vonkajšej drene spolu s hrubou vakuolizáciou a odtlačeným jadrom vo farbení hematoxylínom a eozínom. Užívateľov inhibítorov SGLT2 porovnali s neužívateľmi spárovanými podľa skóre náchylnosti. Tubulový segment určili imunohistochemicky markermi SGLT1 pre tretí segment proximálneho tubulu, Tammovým a Horsfallovým proteínom pre hrubé vzostupné raménko a akvaporínom 2 pre zberný kanálik. [1]</p>
<h2>Výsledky</h2>
<p>Medzi 42 užívateľmi inhibítorov SGLT2 malo diabetes 27 (64,3 %) a 15 (35,7 %) ho nemalo. Najčastejšie užívali dapagliflozín (15 pacientov) a empagliflozín (12 pacientov). Lézie sa našli u 34 z nich (81,0 %), z toho u 12 bez diabetu. [1]</p>
<div class="table-responsive" role="region" aria-label="Prevalencia Armanniho a Ebsteinových lézií" tabindex="0">
<table>
<thead><tr><th scope="col">Skupina po párovaní</th><th scope="col">Počet</th><th scope="col">Lézie</th></tr></thead>
<tbody>
<tr><th scope="row">Užívatelia inhibítorov SGLT2</th><td>33</td><td>81,8 %</td></tr>
<tr><th scope="row">Neužívatelia</th><td>65</td><td>4,6 %</td></tr>
<tr><th scope="row">Pomer šancí</th><td colspan="2">93,0 (95 % CI od 21,6 do 400,0)</td></tr>
</tbody>
</table>
</div>
<p>Široký interval spoľahlivosti zodpovedá malému súboru, smer a veľkosť rozdielu sú však jednoznačné. Výskyt lézií nesúvisel s prítomnosťou diabetu, s typom ani dĺžkou liečby, s proteinúriou ani s typom základnej choroby obličiek. Pacienti s léziami mali menší povrch tela a vyšší glykovaný hemoglobín. V jednom prípade bez diabetu sa lézie objavili už 16 dní po začatí liečby. Medzi preparátmi s nižšou a vyššou selektivitou pre SGLT2 rozdiel nebol. [1]</p>
<p>Imunohistochemicky lézie ležali prevažne v treťom segmente proximálneho tubulu. Podiel postihnutých profilov tohto segmentu mierne pozitívne koreloval s eGFR (Spearmanov koeficient 0,364; p = 0,034). Granuly zmizli po natrávení diastázou, čo potvrdzuje glykogén. Elektrónová mikroskopia ukázala husté zhluky granulárneho materiálu s priemerom približne 50 nm, ktoré nahrádzali bežné organely. [1]</p>
<h2>Interpretácia</h2>
<p>Autori vysvetľujú nález zvýšeným prívodom glukózy do tretieho segmentu proximálneho tubulu, kde ju bunky vychytávajú transportérom SGLT1 a ukladajú ako glykogén. [1] Tomu zodpovedá lokalizácia lézií aj kladná korelácia s eGFR: vyššia filtrácia znamená vyššiu filtrovanú záťaž glukózy. Ide o vysvetlenie zodpovedajúce údajom, nie o priamo meraný mechanizmus.</p>
<p>Klinický význam lézií zostáva neznámy. Štúdia nesledovala, či súvisia s poškodením tubulov, s vývojom funkcie obličiek ani či vymiznú po vysadení liečby. Veľké skúšania naopak ukazujú, že inhibítory SGLT2 funkciu obličiek dlhodobo chránia. [2, 3] Bez ďalších údajov je preto rozumnejšie považovať lézie za morfologickú stopu liečby než za znak toxicity.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Prierezový dizajn bez opakovaných biopsií a bez sledovania výsledkov.</li>
<li>Malý súbor: 42 užívateľov, 33 po párovaní.</li>
<li>Bioptovaní pacienti nie sú reprezentatívni pre všetkých užívateľov inhibítorov SGLT2.</li>
<li>Japonská populácia s menším povrchom tela, ktorý súvisel s výskytom lézií.</li>
<li>Hodnotenie závisí od fixácie: v alkoholovom Bouinovom fixatíve boli granuly zreteľnejšie než vo formalíne.</li>
</ul>
<h2>Klinický význam</h2>
<p>Pre nefrológa a patológa vyplýva z práce praktický odkaz: pri náleze Armanniho a Ebsteinových lézií v biopsii treba overiť, či pacient užíva inhibítor SGLT2, skôr než sa nález pripíše dekompenzovanému diabetu. Údaj o liečbe by mal byť súčasťou žiadanky na biopsiu. Nález sám osebe nie je dôvodom na vysadenie liečby, ktorej prínos pre obličky a srdce je dobre doložený.</p>
<h2>Záver</h2>
<p>Armanniho a Ebsteinove lézie sú u pacientov liečených inhibítormi SGLT2 častým nálezom bez ohľadu na diabetes a lokalizujú sa do tretieho segmentu proximálneho tubulu. Pravdepodobne odrážajú zvýšený prívod glukózy do tohto úseku. Ich klinický význam zatiaľ nie je známy.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Megumi Takahashi, Ryohei Kaseda, Yumi Ito, Naofumi Imai, Hideyuki Kabasawa, Michihiro Hosojima, Akihiko Saito, Suguru Yamamoto. Armanni-Ebstein Lesions Associated With Sodium-Glucose Cotransporter 2 Inhibitor Therapy. Kidney Int Rep. 2027;12(1):107152. <a href="https://pubmed.ncbi.nlm.nih.gov/43105560/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.ekir.2026.107152" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2026.107152</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S246802492603384X" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Hiddo J L Heerspink, Bergur V Stefánsson, Ricardo Correa-Rotter, Glenn M Chertow, Tom Greene, Fan-Fan Hou, Johannes F E Mann, John J V McMurray, Magnus Lindberg, Peter Rossing, C David Sjöström, Roberto D Toto, Anna-Maria Langkilde, David C Wheeler, DAPA-CKD Trial Committees and Investigators. Dapagliflozin in Patients with Chronic Kidney Disease. N Engl J Med. 2020;383(15):1436-1446. <a href="https://pubmed.ncbi.nlm.nih.gov/32970396/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa2024816" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2024816</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2024816" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>The EMPA-KIDNEY Collaborative Group, William G Herrington, Natalie Staplin, Christoph Wanner, Jennifer B Green, Sibylle J Hauske, Jonathan R Emberson, David Preiss, Parminder Judge, Kaitlin J Mayne, Sarah Y A Ng, Emily Sammons, Doreen Zhu, Michael Hill, Will Stevens, Karl Wallendszus, Susanne Brenner, Alfred K Cheung, Zhi-Hong Liu, Jing Li, Lai Seong Hooi, Wen Liu, Takashi Kadowaki, Masaomi Nangaku, Adeera Levin, David Cherney, Aldo P Maggioni, Roberto Pontremoli, Rajat Deo, Shinya Goto, Xavier Rossello, Katherine R Tuttle, Dominik Steubl, Michaela Petrini, Dan Massey, Jens Eilbracht, Martina Brueckmann, Martin J Landray, Colin Baigent, Richard Haynes. Empagliflozin in Patients with Chronic Kidney Disease. N Engl J Med. 2023;388(2):117-127. <a href="https://pubmed.ncbi.nlm.nih.gov/36331190/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa2204233" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2204233</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2204233" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'armanniho-ebsteinove-lezie-inhibitory-sglt2-biopsia',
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
