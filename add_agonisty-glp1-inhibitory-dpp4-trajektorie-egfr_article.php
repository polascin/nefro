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
    'title' => 'Agonisty receptora GLP-1 oproti inhibítorom DPP-4: vývoj funkcie obličiek pri diabete 2. typu',
    'slug' => 'agonisty-glp1-inhibitory-dpp4-trajektorie-egfr',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'V talianskej kohorte boli GLP-1RA v porovnaní s DPP-4i spojené s lepšie zachovanou eGFR a nižšou albuminúriou. U pacientov s CKD bolo riziko poklesu eGFR o 40 % polovičné.',
    'content' => <<<'HTML'
<p>Retrospektívna kohorta z 50 talianskych diabetologických centier porovnala vývoj funkcie obličiek po začatí agonistov receptora pre glukagónu podobný peptid 1 (GLP-1RA) a inhibítorov dipeptidylpeptidázy 4 (DPP-4i) u pacientov s diabetom 2. typu. GLP-1RA boli spojené s lepšie zachovanou odhadovanou glomerulovou filtráciou (eGFR) a nižšou albuminúriou, a to u pacientov s chronickou chorobou obličiek (CKD) aj bez nej. U pacientov s CKD bolo riziko poklesu eGFR aspoň o 40 % približne polovičné. [1]</p>
<figure><img src="img/agonisty-glp1-inhibitory-dpp4-trajektorie-egfr.jpg" width="1600" height="1000" loading="lazy" alt="Injekčné pero na stole vedľa glukomera."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Kontext</h2>
<p>Randomizované skúšanie FLOW s 3533 pacientmi s diabetom 2. typu a CKD ukázalo, že semaglutid znížil riziko primárneho kompozitného ukazovateľa o 24 % (pomer rizík 0,76; 95 % interval spoľahlivosti od 0,66 do 0,88). Ročný pokles eGFR bol pri semaglutide pomalší o 1,16 ml/min/1,73 m². [2] Metaanalýza 11 skúšaní s 85 373 účastníkmi potvrdila, že GLP-1RA u pacientov s diabetom 2. typu znižujú kompozitný obličkový ukazovateľ o 18 % a zlyhanie obličiek o 16 %. [3]</p>
<p>Skúšania však porovnávali GLP-1RA s placebom. V praxi však lekár často vyberá medzi dvoma triedami antidiabetík a pre túto otázku sú cenné údaje z rutinnej starostlivosti s opakovanými meraniami funkcie obličiek.</p>
<h2>Metodika</h2>
<p>Autori retrospektívne analyzovali nových používateľov GLP-1RA alebo DPP-4i v 50 talianskych diabetologických centrách. Pacientov párovali podľa skóre náchylnosti, oddelene podľa prítomnosti CKD na začiatku, a chýbajúce údaje doplnili viacnásobnou imputáciou. Primárnym ukazovateľom bola zmena eGFR v čase. Sekundárne ukazovatele zahŕňali sklon eGFR, pomer albumínu a kreatinínu v moči (UACR) a kategorické obličkové výsledky. [1]</p>
<h2>Výsledky</h2>
<p>V priemere imputovaných súborov bolo spárovaných 3335 pacientov v každej liečebnej skupine bez CKD a 1111 pacientov v každej skupine s CKD. Prevládali muži, priemerný vek bol 61 a 65 rokov a východisková eGFR 89 a 66 ml/min/1,73 m². Medián sledovania bol 2,2 a 2,0 roka s mediánom piatich a šiestich meraní eGFR na pacienta. [1]</p>
<div class="table-responsive" role="region" aria-label="GLP-1RA oproti DPP-4i a obličkové výsledky" tabindex="0">
<table>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">Bez CKD</th><th scope="col">S CKD</th></tr></thead>
<tbody>
<tr><th scope="row">Rozdiel priemernej eGFR (ml/min/1,73 m²)</th><td>+1,19 (od 0,37 do 2,01)</td><td>+2,36 (od 0,27 do 4,46)</td></tr>
<tr><th scope="row">Sklon eGFR</th><td>pokles pomalší o 0,58 ml/min/1,73 m² za rok</td><td>neuvedené v abstrakte</td></tr>
<tr><th scope="row">Nová CKD G3 a vyššia</th><td>HR 0,68 (od 0,58 do 0,81)</td><td>nehodnotené</td></tr>
<tr><th scope="row">Pokles eGFR aspoň o 40 %</th><td>neuvedené v abstrakte</td><td>HR 0,49 (od 0,36 do 0,68)</td></tr>
<tr><th scope="row">Zhoršenie aspoň o jednu kategóriu G</th><td>neuvedené v abstrakte</td><td>HR 0,79 (od 0,69 do 0,91)</td></tr>
</tbody>
</table>
</div>
<p>Hodnoty v zátvorkách sú 95 % intervaly spoľahlivosti, HR je pomer rizík. U pacientov s CKD bola pri GLP-1RA nižšia aj UACR. V oboch kohortách sa pri GLP-1RA viac zlepšil glykovaný hemoglobín aj telesná hmotnosť. [1]</p>
<h2>Interpretácia</h2>
<p>Smer výsledkov zodpovedá randomizovaným dôkazom [2, 3] a dopĺňa ich o porovnanie s aktívnym liekom, ktoré je pre prax relevantnejšie ako porovnanie s placebom. Keďže komparátorom bol aktívny liek, výsledky vyjadrujú relatívny rozdiel medzi oboma triedami, nie účinok GLP-1RA oproti žiadnej liečbe.</p>
<p>Absolútne rozdiely v eGFR sú za dva roky malé, približne od jedného do dvoch a pol ml/min/1,73 m². Klinicky významnejší je rozdiel v kategorických výsledkoch, najmä polovičné riziko poklesu eGFR aspoň o 40 % u pacientov s CKD. Pri hodnotení treba pamätať, že GLP-1RA viac znížili hmotnosť aj glykémiu. Pokles telesnej hmotnosti môže znížiť sérový kreatinín nezávisle od filtrácie a ovplyvniť tak odhad eGFR.</p>
<p>Ako pri každej observačnej štúdii, aj tu je možné skreslenie z indikácie. GLP-1RA sa v období štúdie mohli prednostne predpisovať pacientom s inou motiváciou, prístupom k starostlivosti či obezitou. Párovanie podľa skóre náchylnosti toto riziko znižuje, no neodstraňuje.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Retrospektívny observačný dizajn; reziduálne skreslenie nemožno vylúčiť.</li>
<li>Krátke sledovanie, približne dva roky, a málo tvrdých obličkových udalostí.</li>
<li>eGFR odhadovaná z kreatinínu môže byť ovplyvnená úbytkom svalovej hmoty pri chudnutí.</li>
<li>Abstrakt neuvádza, ktoré konkrétne GLP-1RA a DPP-4i pacienti užívali, ani súbežné užívanie SGLT2i.</li>
<li>Spracované podľa abstraktu, plný text nebol dostupný v PubMed Central.</li>
</ul>
<h2>Záver</h2>
<p>V talianskej praxi bolo začatie GLP-1RA v porovnaní s DPP-4i spojené s lepšie zachovanou funkciou obličiek a nižšou albuminúriou u pacientov s CKD aj bez nej. Výsledky podporujú prednostnú voľbu GLP-1RA u pacientov s diabetom 2. typu a rizikom progresie CKD, v súlade s randomizovanými údajmi.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Gian Paolo Fadini, Benedetta Maria Bonora, Enrico Longato, Giovanni Tubaro, Mario Luca Morieri, Lucia Frittitta, Marco Strazzabosco, Marco Giorgio Baroni, Frida Leonetti, Anna Solini, DARWIN‐Renal investigators. Kidney Function Trajectories After Initiation of GLP-1 Receptor Agonists Versus DPP-4 Inhibitors in People With Type 2 Diabetes With and Without Chronic Kidney Disease. A Multicentre Cohort Study. Diabetes Obes Metab. 2026. Online pred tlačou. <a href="https://pubmed.ncbi.nlm.nih.gov/43128144/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1111/dom.71639" target="_blank" rel="noopener noreferrer">DOI 10.1111/dom.71639</a> · <a href="https://dom-pubs.onlinelibrary.wiley.com/doi/10.1111/dom.71639" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Vlado Perkovic, Katherine R Tuttle, Peter Rossing, Kenneth W Mahaffey, Johannes F E Mann, George Bakris, Florian M M Baeres, Thomas Idorn, Heidrun Bosch-Traberg, Nanna Leonora Lausvig, Richard Pratley, FLOW Trial Committees and Investigators. Effects of Semaglutide on Chronic Kidney Disease in Patients with Type 2 Diabetes. N Engl J Med. 2024;391(2):109-121. <a href="https://pubmed.ncbi.nlm.nih.gov/38785209/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa2403347" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2403347</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2403347" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Sunil V Badve, Anika Bilal, Matthew M Y Lee, Naveed Sattar, Hertzel C Gerstein, Christian T Ruff, John J V McMurray, Peter Rossing, George Bakris, Kenneth W Mahaffey, Johannes F E Mann, Helen M Colhoun, Katherine R Tuttle, Richard E Pratley, Vlado Perkovic. Effects of GLP-1 receptor agonists on kidney and cardiovascular disease outcomes: a meta-analysis of randomised controlled trials. Lancet Diabetes Endocrinol. 2025;13(1):15-28. <a href="https://pubmed.ncbi.nlm.nih.gov/39608381/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/S2213-8587(24)00271-7" target="_blank" rel="noopener noreferrer">DOI 10.1016/S2213-8587(24)00271-7</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2213858724002717" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'agonisty-glp1-inhibitory-dpp4-trajektorie-egfr',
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
