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
    'title' => 'Vysadenie inhibítorov renín-angiotenzínového systému: metaanalýza randomizovaných skúšaní',
    'slug' => 'vysadenie-inhibitorov-ras-metaanalyza-randomizovanych-studii',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Metaanalýza siedmich randomizovaných skúšaní nezistila rozdiel v mortalite po vysadení inhibítorov RAS, pri kardiovaskulárnych udalostiach smeroval odhad v neprospech vysadenia. Istota dôkazov je veľmi nízka.',
    'content' => <<<'HTML'
<p>Systematický prehľad a metaanalýza, ktoré zahrnuli iba randomizované skúšania, nezistili rozdiel v celkovej mortalite po vysadení inhibítorov renín-angiotenzínového systému (RAS) v porovnaní s ich ponechaním. Pri kardiovaskulárnych udalostiach bol odhad posunutý v neprospech vysadenia, s hornou hranicou intervalu spoľahlivosti na hranici štatistickej významnosti. Istota dôkazov bola pre oba ukazovatele veľmi nízka. [1]</p>
<figure><img src="img/vysadenie-inhibitorov-ras-metaanalyza-randomizovanych-studii.jpg" width="1600" height="1000" loading="lazy" alt="Blistre s tabletami a prázdne miesto po vybratej tablete na bielom stole."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Prečo otázka vzniká</h2>
<p>Inhibítory angiotenzín konvertujúceho enzýmu (ACEi) a blokátory receptorov pre angiotenzín II (ARB) patria k základu liečby chronickej choroby obličiek (CKD) so zvýšenou albuminúriou, srdcového zlyhania aj artériovej hypertenzie. Pri progresii CKD, hyperkaliémii, hypotenzii alebo akútnom zhoršení funkcie obličiek sa však často vysadzujú. Observačné štúdie zvyčajne naznačovali, že vysadenie je spojené s horšími výsledkami a že liečbu je vhodné ponechať alebo znovu nasadiť. Takéto údaje sú však zaťažené skreslením: lieky sa vysadzujú práve chorejším pacientom. [1]</p>
<p>Odporúčanie KDIGO 2024 pre CKD odporúča ACEi alebo ARB pacientom so zvýšenou albuminúriou a v praktických bodoch uvádza, že liečbu treba ponechať aj pri miernom vzostupe kreatinínu po nasadení a dávku znížiť alebo liek vysadiť najmä pri symptomatickej hypotenzii alebo nezvládnuteľnej hyperkaliémii. [2]</p>
<h2>Metodika</h2>
<p>Autori prehľadávali databázy MEDLINE, EMBASE, CENTRAL a registre ClinicalTrials.gov a EU Clinical Trials Register. Zahrnuli výlučne randomizované kontrolované skúšania, ktoré porovnávali vysadenie inhibítora RAS s pokračovaním v liečbe. Primárnymi ukazovateľmi boli celková mortalita a kardiovaskulárne udalosti. Riziko skreslenia hodnotili nástrojom Cochrane RoB 2 a istotu dôkazov metódou GRADE. [1]</p>
<h2>Výsledky</h2>
<p>Do prehľadu vstúpilo sedem randomizovaných skúšaní s 928 účastníkmi. Celkovú mortalitu uvádzali tri z nich (745 účastníkov) a kardiovaskulárne udalosti dve (697 účastníkov). [1]</p>
<div class="table-responsive" role="region" aria-label="Výsledky metaanalýzy vysadenia inhibítorov RAS" tabindex="0">
<table>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">Počet skúšaní (účastníkov)</th><th scope="col">Relatívne riziko pri vysadení (95 % CI)</th><th scope="col">Istota dôkazov</th></tr></thead>
<tbody>
<tr><th scope="row">Celková mortalita</th><td>3 (745)</td><td>0,95 (od 0,54 do 1,65)</td><td>veľmi nízka</td></tr>
<tr><th scope="row">Kardiovaskulárne udalosti</th><td>2 (697)</td><td>1,22 (od 1,00 do 1,50)</td><td>veľmi nízka</td></tr>
</tbody>
</table>
</div>
<p>Heterogenita bola v oboch analýzach nulová (I² = 0 %). Istotu dôkazov autori znížili pre riziko skreslenia, nepresnosť a klinickú heterogenitu zaradených populácií. [1]</p>
<h2>Interpretácia</h2>
<p>Relatívne riziko (RR) celkovej mortality 0,95 s intervalom spoľahlivosti (CI) od 0,54 do 1,65 je zlučiteľné so znížením aj so zvýšením mortality o vyše polovicu. Neprítomnosť rozdielu teda neznamená, že vysadenie je bezpečné. Pri kardiovaskulárnych udalostiach smeruje bodový odhad k o 22 % vyššiemu riziku po vysadení. Hoci dolná hranica intervalu sa dotýka hodnoty 1,00, signál v neprospech vysadenia nemožno prehliadnuť.</p>
<p>Najväčšie randomizované skúšanie v tejto oblasti, STOP-ACEi, zaradilo 411 pacientov s pokročilou a progredujúcou CKD. Po troch rokoch bola eGFR v skupine s vysadením 12,6 a v skupine s pokračovaním 13,3 ml/min/1,73 m² (rozdiel −0,7; 95 % CI od −2,5 do 1,0). Zlyhanie obličiek alebo začiatok náhrady funkcie obličiek nastali u 62 % oproti 56 % pacientov (pomer rizík 1,28; 95 % CI od 0,99 do 1,65). Kardiovaskulárnych udalostí bolo 108 oproti 88 a úmrtí 20 oproti 22. [3] Abstrakt metaanalýzy neuvádza zoznam zaradených skúšaní, preto z neho nemožno určiť, akú váhu malo v jednotlivých analýzach práve STOP-ACEi.</p>
<p>Prakticky z oboch zdrojov vyplýva to isté: rutinné vysadenie inhibítora RAS pri pokročilej CKD nezlepšuje funkciu obličiek a randomizované údaje neukazujú prínos pre prežívanie. Pri kardiovaskulárnych udalostiach je skôr náznak škody. Rozhodnutie o vysadení preto zostáva individuálne a malo by vychádzať z konkrétneho problému, ako je hyperkaliémia nezvládnuteľná inými prostriedkami alebo symptomatická hypotenzia, v súlade s KDIGO 2024. [2]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Len sedem skúšaní a pre jednotlivé ukazovatele dve alebo tri; počet udalostí je malý.</li>
<li>Zaradené populácie sa klinicky líšili (pokročilá CKD, kardiovaskulárne ochorenia), čo autori uvádzajú ako dôvod zníženia istoty.</li>
<li>Veľmi nízka istota dôkazov podľa GRADE znamená, že skutočný účinok sa môže od odhadu podstatne líšiť.</li>
<li>Spracované podľa abstraktu, plný text nebol dostupný v PubMed Central. Údaje o jednotlivých skúšaniach a definíciách kardiovaskulárnych udalostí preto nie sú uvedené.</li>
</ul>
<h2>Záver</h2>
<p>Randomizované údaje o vysadení inhibítorov RAS sú zatiaľ skromné. Nepreukazujú vplyv na celkovú mortalitu a pri kardiovaskulárnych udalostiach naznačujú skôr nevýhodu vysadenia. Spolu s výsledkami STOP-ACEi nepodporujú rutinné vysadenie pri pokročilej CKD.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Taihei Suzuki, Hiroki Nishiwaki, Yoshifusa Abe, Yoshitaka Watanabe, Shunsuke Yoshida, Nobuhiro Kanazawa, Hisashi Noma, Erika Ota, Hirokazu Honda, Takeshi Hasegawa. Discontinuation of Renin-Angiotensin System Inhibitors and Clinical Outcomes: A Systematic Review and Meta-Analysis of Randomized Controlled Trial. Am J Nephrol. 2026;57(6):734-745. <a href="https://pubmed.ncbi.nlm.nih.gov/43147956/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1159/000549804" target="_blank" rel="noopener noreferrer">DOI 10.1159/000549804</a> · <a href="https://academic.oup.com/ajn/article/57/6/734/9201179" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group. KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney Int. 2024;105(4S):S117-S314. <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253823007664" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Sunil Bhandari, Samir Mehta, Arif Khwaja, John G F Cleland, Natalie Ives, Elizabeth Brettell, Marie Chadburn, Paul Cockwell, STOP ACEi Trial Investigators. Renin-Angiotensin System Inhibition in Advanced Chronic Kidney Disease. N Engl J Med. 2022;387(22):2021-2032. <a href="https://pubmed.ncbi.nlm.nih.gov/36326117/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa2210639" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2210639</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2210639" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'vysadenie-inhibitorov-ras-metaanalyza-randomizovanych-studii',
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
