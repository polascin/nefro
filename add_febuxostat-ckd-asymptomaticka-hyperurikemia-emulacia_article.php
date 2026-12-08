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
    'title' => 'Febuxostat pri CKD a asymptomatickej hyperurikémii: emulácia cieľového skúšania',
    'slug' => 'febuxostat-ckd-asymptomaticka-hyperurikemia-emulacia',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Emulácia cieľového skúšania s 3232 pacientmi s CKD G3 až G4 a asymptomatickou hyperurikémiou nezistila, že by febuxostat zlepšil obličkovú prognózu, mortalitu ani kardiovaskulárne výsledky.',
    'content' => <<<'HTML'
<p>Emulácia cieľového skúšania s 3232 pacientmi s chronickou chorobou obličiek v štádiu G3 až G4 a asymptomatickou hyperurikémiou nezistila, že by začatie liečby febuxostatom zlepšilo obličkovú prognózu. Pomer rizík pre kompozitný obličkový ukazovateľ bol 1,07 a podobne neutrálne vyzneli mortalita aj závažné kardiovaskulárne udalosti. Výsledok je v súlade s randomizovanými skúšaniami. [1]</p>
<figure><img src="img/febuxostat-ckd-asymptomaticka-hyperurikemia-emulacia.jpg" width="1600" height="1000" loading="lazy" alt="Kryštály kyseliny močovej v polarizovanom svetle mikroskopu."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Otázka, ktorá sa stále vracia</h2>
<p>Hyperurikémia je pri chronickej chorobe obličiek (CKD) častá a v observačných štúdiách súvisí s rýchlejšou progresiou. Z toho vznikla hypotéza, že zníženie kyseliny močovej spomalí pokles funkcie obličiek. Randomizované skúšania ju nepotvrdili. V skúšaní FEATHER s 443 pacientmi s CKD G3 a asymptomatickou hyperurikémiou sa sklon odhadovanej glomerulovej filtrácie (eGFR) pri febuxostate a placebe nelíšil (rozdiel 0,70 ml/min/1,73 m² za rok; 95 % interval spoľahlivosti od −0,21 do 1,62). Febuxostat však znížil výskyt dnavej artritídy z 5,86 % na 0,91 %. [2]</p>
<p>Skúšanie CKD-FIX s 363 analyzovanými pacientmi s vysokým rizikom progresie nezistilo rozdiel v poklese eGFR medzi alopurinolom a placebom (rozdiel −0,10 ml/min/1,73 m² za rok). [3] Podobne v skúšaní PERL u 530 pacientov s diabetom 1. typu alopurinol neovplyvnil glomerulovú filtráciu meranú iohexolom. [4]</p>
<h2>Metodika</h2>
<p>Autori použili údaje Zhejiang Provincial People's Hospital v Číne a emulovali cieľové skúšanie u pacientov s novo diagnostikovanou CKD G3 až G4 a asymptomatickou hyperurikémiou z rokov 2018 až 2024. Porovnávali stratégiu začatia febuxostatu do jedného roka od prvého zistenia kyseliny močovej nad 420 μmol/l so stratégiou bez liečby. Použili prístup klonovania, cenzurovania a váženia (clone-censor-weight), ktorý má obmedziť skreslenie z nesprávne zadefinovaného začiatku sledovania. Pacientov sledovali až päť rokov. [1]</p>
<p>Primárnym ukazovateľom bol kompozit poklesu eGFR aspoň o 40 %, zlyhania obličiek (eGFR pod 15 ml/min/1,73 m²) alebo začatia náhrady funkcie obličiek. Sekundárnymi ukazovateľmi boli celková mortalita a závažné kardiovaskulárne udalosti (MACE). [1]</p>
<h2>Výsledky</h2>
<p>Priemerný vek pacientov bol 71,8 roka, 64 % tvorili muži, priemerná eGFR bola 42,8 ml/min/1,73 m² a priemerná kyselina močová 499,4 μmol/l. Febuxostat začalo užívať 631 pacientov (20 %). [1]</p>
<div class="table-responsive" role="region" aria-label="Febuxostat oproti bez liečby pri CKD a asymptomatickej hyperurikémii" tabindex="0">
<table>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">Pomer rizík (95 % CI)</th></tr></thead>
<tbody>
<tr><th scope="row">Kompozitný obličkový ukazovateľ</th><td>1,07 (od 0,91 do 1,20)</td></tr>
<tr><th scope="row">Celková mortalita</th><td>1,00 (od 0,66 do 1,35)</td></tr>
<tr><th scope="row">MACE</th><td>1,03 (od 0,95 do 1,11)</td></tr>
</tbody>
</table>
</div>
<p>CI je interval spoľahlivosti. Žiadna z asociácií nebola štatisticky významná. [1]</p>
<h2>Interpretácia</h2>
<p>Emulácia cieľového skúšania je dnes jedným z najlepších spôsobov, ako z rutinných údajov odpovedať na kauzálnu otázku. Nenahrádza však randomizáciu, pretože o liečbe stále rozhodovali lekári podľa vlastnosti pacientov, ktoré záznamy nemusia zachytiť. Hodnota tejto práce je preto najmä v tom, že v staršej, polymorbidnej populácii z reálnej praxe vychádza rovnaký nulový výsledok ako v randomizovaných skúšaniach. [1, 2, 3]</p>
<p>Spolu s FEATHER, CKD-FIX a PERL tak ďalšia práca nepodporuje liečbu asymptomatickej hyperurikémie s cieľom chrániť obličky. [2, 3, 4] Inou otázkou je dna: FEATHER ukázal, že febuxostat znižuje výskyt dnavých záchvatov. [2] Indikácia hypourikemickej liečby pri CKD by sa preto mala opierať o dnu alebo o iné vyhradené dôvody, nie o samotnú hodnotu kyseliny močovej.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Údaje z jedinej nemocnice v Číne; prenositeľnosť na iné populácie je obmedzená.</li>
<li>Reziduálne skreslenie z indikácie nemožno vylúčiť ani pri emulácii cieľového skúšania.</li>
<li>Abstrakt neuvádza dávku febuxostatu, dosiahnutú hladinu kyseliny močovej ani adherenciu.</li>
<li>Široký interval pre mortalitu odráža malý počet udalostí.</li>
<li>Spracované podľa abstraktu, plný text nebol dostupný v PubMed Central.</li>
</ul>
<h2>Záver</h2>
<p>Začatie febuxostatu u pacientov s CKD G3 až G4 a asymptomatickou hyperurikémiou nebolo spojené s lepšou obličkovou prognózou, mortalitou ani kardiovaskulárnymi výsledkami. Zistenie podporuje doterajšie randomizované dôkazy, podľa ktorých samotná hyperurikémia bez dny nie je dôvodom na liečbu s cieľom chrániť obličky.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Qi Liu, Tao Liu, Zihan Fang, Ran He, Bo Lin, Danna Zheng. The Effect of Febuxostat on Kidney Outcomes in Patients with Chronic Kidney Disease and Asymptomatic Hyperuricemia: A Target Trial Emulation. Am J Nephrol. 2026;57(6):678-688. <a href="https://pubmed.ncbi.nlm.nih.gov/43147953/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1159/000550047" target="_blank" rel="noopener noreferrer">DOI 10.1159/000550047</a> · <a href="https://academic.oup.com/ajn/article/57/6/678/9201173" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kenjiro Kimura, Tatsuo Hosoya, Shunya Uchida, Masaaki Inaba, Hirofumi Makino, Shoichi Maruyama, Sadayoshi Ito, Tetsuya Yamamoto, Yasuhiko Tomino, Iwao Ohno, Yugo Shibagaki, Satoshi Iimuro, Naohiko Imai, Masanari Kuwabara, Hiroshi Hayakawa, Hiroshi Ohtsu, Yasuo Ohashi, FEATHER Study Investigators. Febuxostat Therapy for Patients With Stage 3 CKD and Asymptomatic Hyperuricemia: A Randomized Trial. Am J Kidney Dis. 2018;72(6):798-810. <a href="https://pubmed.ncbi.nlm.nih.gov/30177485/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1053/j.ajkd.2018.06.028" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2018.06.028</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638618308345" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Sunil V Badve, Elaine M Pascoe, Anushree Tiku, Neil Boudville, Fiona G Brown, Alan Cass, Philip Clarke, Nicola Dalbeth, Richard O Day, Janak R de Zoysa, Bettina Douglas, Randall Faull, David C Harris, Carmel M Hawley, Graham R D Jones, John Kanellis, Suetonia C Palmer, Vlado Perkovic, Gopala K Rangan, Donna Reidlinger, Laura Robison, Robert J Walker, Giles Walters, David W Johnson, CKD-FIX Study Investigators. Effects of Allopurinol on the Progression of Chronic Kidney Disease. N Engl J Med. 2020;382(26):2504-2513. <a href="https://pubmed.ncbi.nlm.nih.gov/32579811/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa1915833" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa1915833</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa1915833" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Alessandro Doria, Andrzej T Galecki, Cathie Spino, Rodica Pop-Busui, David Z Cherney, Ildiko Lingvay, Afshin Parsa, Peter Rossing, Ronald J Sigal, Maryam Afkarian, Ronnie Aronson, M Luiza Caramori, Jill P Crandall, Ian H de Boer, Thomas G Elliott, Allison B Goldfine, J Sonya Haw, Irl B Hirsch, Amy B Karger, David M Maahs, Janet B McGill, Mark E Molitch, Bruce A Perkins, Sarit Polsky, Marlon Pragnell, William N Robiner, Sylvia E Rosas, Peter Senior, Katherine R Tuttle, Guillermo E Umpierrez, Amisha Wallia, Ruth S Weinstock, Chunyi Wu, Michael Mauer, PERL Study Group. Serum Urate Lowering with Allopurinol and Kidney Function in Type 1 Diabetes. N Engl J Med. 2020;382(26):2493-2503. <a href="https://pubmed.ncbi.nlm.nih.gov/32579810/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa1916624" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa1916624</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa1916624" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'febuxostat-ckd-asymptomaticka-hyperurikemia-emulacia',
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
