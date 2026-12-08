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
    'title' => 'Výmena plazmy pri ANCA vaskulitíde po skúšaní PEXIVAS: vývoj v amerických nemocniciach',
    'slug' => 'vymena-plazmy-anca-vaskulitida-po-pexivas',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Podiel hospitalizácií pre ANCA vaskulitídu s výmenou plazmy klesol v Spojených štátoch po skúšaní PEXIVAS zo 4 % na 2 %, pri potrebe dialýzy z 35 % na 14 %. Údaje neposudzujú vhodnosť liečby.',
    'content' => <<<'HTML'
<p>Analýza amerického celoštátneho výberu hospitalizácií z rokov 2016 až 2023 ukázala, že pri vaskulitíde spojenej s protilátkami proti cytoplazme neutrofilov (ANCA) sa terapeutická výmena plazmy po publikovaní skúšania PEXIVAS a nových odporúčaní používala približne o polovicu menej často, zo 4 % na 2 % hospitalizácií. Pokles bol výrazný aj v najťažších situáciách. Údaje opisujú prax, nie jej vhodnosť. [1]</p>
<figure><img src="img/vymena-plazmy-anca-vaskulitida-po-pexivas.jpg" width="1600" height="1000" loading="lazy" alt="Prístroj na terapeutickú výmenu plazmy s vakmi plazmy v nemocničnej miestnosti."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Výmena plazmy sa pri ANCA vaskulitíde dlho používala u pacientov s ťažkým postihnutím obličiek alebo s pľúcnym krvácaním. Skúšanie PEXIVAS s faktoriálnym dizajnom randomizovalo 704 pacientov s ťažkou ANCA vaskulitídou (odhadovaná glomerulová filtrácia pod 50 ml/min/1,73 m² alebo difúzne pľúcne krvácanie). Úmrtie alebo zlyhanie obličiek nastalo u 28,4 % pacientov s výmenou plazmy a u 31,0 % bez nej (pomer rizík 0,86; 95 % interval spoľahlivosti od 0,65 do 1,13). Režim so zníženou dávkou glukokortikoidov bol neinferiórny a mal menej závažných infekcií. [2]</p>
<p>Odporúčanie KDIGO 2024 pre ANCA vaskulitídu výmenu plazmy rutinne nepoužíva. Uvádza ju ako možnosť na zváženie pri sérovom kreatiníne nad 300 µmol/l (3,4 mg/dl), pri potrebe dialýzy alebo rýchlo stúpajúcom kreatiníne a pri difúznom alveolárnom krvácaní s hypoxémiou. Pri súčasnej prítomnosti protilátok proti bazálnej membráne glomerulov odporúča výmenu plazmy pridať. [3]</p>
<h2>Metodika</h2>
<p>Ide o opakovanú prierezovú analýzu hospitalizácií dospelých v databáze National Inpatient Sample. Kohortu ANCA vaskulitídy autori vymedzili kódmi MKCH-10-CM a odhadli vážený podiel hospitalizácií s výmenou plazmy po rokoch a obdobiach. Ako časové porovnanie slúžila lupusová nefritída, pri ktorej sa výmena plazmy používa zriedka a na jej indikáciu PEXIVAS nemalo vplyv. Citlivostné analýzy sa zamerali na hlavnú diagnózu ANCA vaskulitídy, akútne poškodenie obličiek (AKI), AKI s potrebou dialýzy a kódované pľúcne krvácanie. [1]</p>
<h2>Výsledky</h2>
<p>Kohorta zahŕňala 20 866 hospitalizácií pre ANCA vaskulitídu a 623 výkonov výmeny plazmy. [1]</p>
<div class="table-responsive" role="region" aria-label="Výmena plazmy pri ANCA vaskulitíde v čase" tabindex="0">
<table>
<thead><tr><th scope="col">Skupina hospitalizácií</th><th scope="col">2016 až 2019</th><th scope="col">neskoršie obdobie</th></tr></thead>
<tbody>
<tr><th scope="row">Všetky s ANCA vaskulitídou (vážený podiel)</th><td>4 %</td><td>2 % (2022 až 2023)</td></tr>
<tr><th scope="row">ANCA vaskulitída ako hlavná diagnóza</th><td>14 %</td><td>7 %</td></tr>
<tr><th scope="row">AKI s potrebou dialýzy</th><td>35 %</td><td>14 %</td></tr>
<tr><th scope="row">Kódované pľúcne krvácanie</th><td>32 %</td><td>23 %</td></tr>
</tbody>
</table>
</div>
<p>Upravený pomer šancí pre neskoršie obdobie oproti východiskovému bol 0,49 (95 % interval spoľahlivosti od 0,39 do 0,62). Štandardizovaná pravdepodobnosť výmeny plazmy klesla pri ANCA vaskulitíde z 3,81 % na 1,91 % a pri lupusovej nefritíde z 1,04 % na 0,68 %. Absolútny rozdiel zmien bol −1,54 percentuálneho bodu (od −2,15 do −0,94), interakcia na škále pomeru šancí však významná nebola (0,75; p = 0,14). [1]</p>
<h2>Interpretácia</h2>
<p>Klinická prax sa podľa týchto údajov zmenila v súlade s dôkazmi. Skúšanie PEXIVAS nepreukázalo prínos výmeny plazmy pre úmrtie alebo zlyhanie obličiek a odporúčania zúžili jej použitie na vybrané situácie. [2, 3]</p>
<p>Pozornosť si zaslúži pokles pri AKI s potrebou dialýzy z 35 % na 14 %. Práve túto skupinu KDIGO 2024 uvádza ako situáciu, v ktorej možno výmenu plazmy zvážiť. [3] Databáza nedovoľuje posúdiť, či išlo o primerané rozhodnutia u konkrétnych pacientov, pretože neobsahuje kreatinín, biopsiu ani priebeh ochorenia. Autori výslovne upozorňujú, že údaje nemôžu potvrdiť príčinnú súvislosť ani vhodnosť liečby. [1]</p>
<p>Výsledok s lupusovou nefritídou je dôležitý metodicky. Absolútny pokles pri ANCA vaskulitíde bol väčší, no na relatívnej škále sa rozdiel oproti porovnávacej chorobe nepotvrdil. Časť poklesu teda mohla súvisieť aj so všeobecnými zmenami v nemocničnej praxi, nielen s dôkazmi o ANCA vaskulitíde.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Administratívne údaje založené na kódoch, bez laboratórnych a histologických údajov.</li>
<li>Jednotkou analýzy je hospitalizácia, nie pacient; jeden pacient sa môže objaviť viackrát.</li>
<li>Kódovanie pľúcneho krvácania a výmeny plazmy môže byť nepresné.</li>
<li>Obdobie zahŕňa pandémiu covidu-19, ktorá mohla ovplyvniť nemocničnú starostlivosť.</li>
<li>Článok vychádza z abstraktu, plný text nebol dostupný.</li>
</ul>
<h2>Záver</h2>
<p>Používanie výmeny plazmy pri hospitalizáciách pre ANCA vaskulitídu sa v Spojených štátoch po skúšaní PEXIVAS približne znížilo na polovicu, výrazne aj pri potrebe dialýzy. Pri rozhodovaní o konkrétnom pacientovi zostávajú smerodajné kritériá KDIGO 2024: výrazne zvýšený kreatinín, potreba dialýzy alebo rýchly vzostup kreatinínu a alveolárne krvácanie s hypoxémiou.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Lucy Zheng, Jacob Zheng, Mrittika Deb, Samuel Tan, Wenchy Tan, Maximillian Lee. Therapeutic Plasma Exchange Use among ANCA-Associated Vasculitis Hospitalizations after PEXIVAS and Guidelines, 2016-2023. Kidney360. 2026. Online pred tlačou. <a href="https://pubmed.ncbi.nlm.nih.gov/43071488/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.34067/KID.0000001458" target="_blank" rel="noopener noreferrer">DOI 10.34067/KID.0000001458</a> · <a href="https://www.ovid.com/jnls/kidney360/fulltext/10.34067/kid.0000001458~therapeutic-plasma-exchange-use-among-anca-associated" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Michael Walsh, Peter A Merkel, Chen-Au Peh, Wladimir M Szpirt, Xavier Puéchal, Shouichi Fujimoto, Carmel M Hawley, Nader Khalidi, Oliver Floßmann, Ron Wald, Louis P Girard, Adeera Levin, Gina Gregorini, Lorraine Harper, William F Clark, Christian Pagnoux, Ulrich Specks, Lucy Smyth, Vladimir Tesar, Toshiko Ito-Ihara, Janak Rashme de Zoysa, Wojciech Szczeklik, Luis Felipe Flores-Suárez, Simon Carette, Loïc Guillevin, Charles D Pusey, Alina L Casian, Biljana Brezina, Andrea Mazzetti, Carol A McAlear, Elizabeth Broadhurst, Donna Reidlinger, Samir Mehta, Natalie Ives, David R W Jayne, PEXIVAS Investigators. Plasma Exchange and Glucocorticoids in Severe ANCA-Associated Vasculitis. N Engl J Med. 2020;382(7):622-631. <a href="https://pubmed.ncbi.nlm.nih.gov/32053298/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa1803537" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa1803537</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa1803537" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) ANCA Vasculitis Work Group. KDIGO 2024 Clinical Practice Guideline for the Management of Antineutrophil Cytoplasmic Antibody (ANCA)-Associated Vasculitis. Kidney Int. 2024;105(3S):S71-S116. <a href="https://pubmed.ncbi.nlm.nih.gov/38388102/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2023.10.008" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.008</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253823007445" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'vymena-plazmy-anca-vaskulitida-po-pexivas',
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
