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
    'title' => 'Inhibítory renín-angiotenzínového systému pri CKD podmienenej APOL1: analýza CRIC a SPRINT',
    'slug' => 'inhibitory-ras-apol1-ckd-cric-sprint',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'U 3418 černošských účastníkov kohorty CRIC a skúšania SPRINT bola liečba inhibítormi RAS spojená s podobne nižším rizikom obličkových výsledkov pri nule, jednej aj dvoch rizikových alelách APOL1.',
    'content' => <<<'HTML'
<p>Spojená analýza kohorty CRIC a skúšania SPRINT s 3418 černošskými účastníkmi zistila, že antihypertenzná liečba založená na inhibítoroch renín-angiotenzínového systému (RAS) bola spojená s nižším rizikom obličkových výsledkov bez ohľadu na počet rizikových alel génu <em>APOL1</em>. Prínos sa sústredil u pacientov s albuminúriou. Ide o observačnú analýzu s viacerými obmedzeniami. [1]</p>
<figure><img src="img/inhibitory-ras-apol1-ckd-cric-sprint.jpg" width="1600" height="1000" loading="lazy" alt="Model dvojitej závitnice DNA na laboratórnom stole pri skúmavkách."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Varianty génu pre apolipoproteín L1 (<em>APOL1</em>), označované G1 a G2, sú časté u ľudí afrického pôvodu. Dve rizikové alely výrazne zvyšujú riziko chronickej choroby obličiek (CKD) a jej progresie. V skúšaní AASK malo primárny obličkový výsledok 58,1 % pacientov s dvoma rizikovými alelami oproti 36,6 % pacientov s nižším genetickým rizikom (pomer rizík 1,88). V kohorte CRIC mali černošskí pacienti s dvoma rizikovými alelami rýchlejší pokles odhadovanej glomerulovej filtrácie (eGFR) s diabetom aj bez neho. [2]</p>
<p>Inhibítory RAS sú základom liečby CKD s albuminúriou. Odporúčanie KDIGO 2024 ich odporúča najmä pacientom s CKD a zvýšenou albuminúriou. [3] Historicky sa však u černošských pacientov s artériovou hypertenziou nepovažovali za liečbu prvej voľby, pretože ich antihypertenzný účinok býval v tejto populácii menší. [1] Otvorenou otázkou zostávalo, či genetické riziko <em>APOL1</em> mení prínos inhibítorov RAS pre obličky.</p>
<h2>Metodika</h2>
<p>Analýza spojila černošských účastníkov s genotypizáciou <em>APOL1</em> z kohorty CRIC (Chronic Renal Insufficiency Cohort) a zo skúšania SPRINT (Systolic Blood Pressure Intervention Trial), ktorí užívali antihypertenzívum prvej línie. Porovnávala liečbu založenú na inhibítoroch RAS s inou antihypertenznou liečbou. [1]</p>
<p>Autori použili Coxove modely s váhovaním inverznou pravdepodobnosťou liečby a marginálne štrukturálne modely, ktoré umožňujú zohľadniť zmeny liečby v čase. Skúmali, či účinok mení počet rizikových alel a východisková albuminúria. [1]</p>
<h2>Výsledky</h2>
<p>Zaradených bolo 3418 účastníkov, z toho 62 % zo SPRINT. Nula, jednu a dve rizikové alely <em>APOL1</em> malo 40 %, 44 % a 16 % z nich. [1]</p>
<div class="table-responsive" role="region" aria-label="Inhibítory RAS a obličkové výsledky podľa APOL1" tabindex="0">
<table>
<thead><tr><th scope="col">Skupina</th><th scope="col">Pomer rizík obličkového výsledku, inhibítor RAS oproti inej liečbe (95 % CI)</th></tr></thead>
<tbody>
<tr><th scope="row">0 rizikových alel</th><td>0,62 (od 0,44 do 0,87)</td></tr>
<tr><th scope="row">1 riziková alela</th><td>0,68 (od 0,49 do 0,94)</td></tr>
<tr><th scope="row">2 rizikové alely</th><td>0,59 (od 0,40 do 0,86)</td></tr>
<tr><th scope="row">2 rizikové alely s albuminúriou</th><td>0,62 (od 0,41 do 0,93)</td></tr>
<tr><th scope="row">2 rizikové alely bez albuminúrie</th><td>0,37 (od 0,13 do 1,08)</td></tr>
</tbody>
</table>
</div>
<p>V celej analýze bol prínos ťahaný účastníkmi s albuminúriou. U ľudí s dvoma rizikovými alelami bol bodový odhad podobný bez ohľadu na albuminúriu, no v skupine bez albuminúrie bol veľmi nepresný a interval spoľahlivosti zahŕňal nulový účinok. [1]</p>
<h2>Interpretácia</h2>
<p>Hlavným posolstvom je, že genotyp <em>APOL1</em> nepredstavuje dôvod na iný prístup k inhibícii RAS. Pacient s CKD a albuminúriou má z inhibítora RAS pravdepodobne prospech bez ohľadu na počet rizikových alel. To je v súlade so skúšaním AASK, v ktorom sa nezistila interakcia medzi stavom <em>APOL1</em> a liečebnými intervenciami. [2]</p>
<p>Nález u nositeľov dvoch rizikových alel bez albuminúrie je zaujímavý, no nedostatočný. Bodový odhad 0,37 je založený na malom počte udalostí a širokom intervale. Nemožno z neho vyvodiť, že inhibítory RAS treba podávať každému nositeľovi rizikového genotypu bez albuminúrie. Otázka zostáva otvorená pre cielenú štúdiu.</p>
<p>Pre slovenskú prax má téma obmedzený priamy dosah, pretože rizikové varianty <em>APOL1</em> sa vyskytujú najmä u ľudí afrického pôvodu. Je však podstatná pri hodnotení žijúcich darcov obličky a pri starostlivosti o pacientov s príslušným pôvodom. Zároveň ilustruje, že etnická príslušnosť nemá nahrádzať individuálne posúdenie albuminúrie a obličkového rizika.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Observačné porovnanie liečby; o predpise rozhodovali lekári podľa klinických premenných, ktoré model nemusel zachytiť.</li>
<li>Malý počet účastníkov v niektorých podskupinách, najmä pri dvoch rizikových alelách bez albuminúrie.</li>
<li>Spojenie kohorty pacientov s CKD a skúšania s ľuďmi s hypertenziou a vysokým kardiovaskulárnym rizikom vytvára heterogénnu populáciu.</li>
<li>Presná definícia obličkového výsledku a počty udalostí neboli overené v plnom texte; článok vychádza z abstraktu.</li>
</ul>
<h2>Záver</h2>
<p>Inhibítory RAS boli u černošských pacientov spojené s podobným obličkovým prínosom pri nule, jednej aj dvoch rizikových alelách <em>APOL1</em>, najmä pri albuminúrii. Výsledok podporuje rovnaké pravidlá liečby CKD bez ohľadu na genotyp <em>APOL1</em>, no nerozširuje indikáciu na pacientov bez albuminúrie.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Clara J Fischman, Jarcy Zee, Yizhe Xu, Yuxin Zhao, Adam Bress, Blessing Ofori-Atta, Rachel Shulman, Jaden Crump, Daniel J Rader, Jordana B Cohen, CRIC Study Investigators. Pooled cohort analysis of renin-angiotensin system inhibition and the risk of kidney outcomes in APOL1-mediated chronic kidney disease in the CRIC and SPRINT studies. Kidney Int. 2026. Online pred tlačou. <a href="https://pubmed.ncbi.nlm.nih.gov/43020183/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2026.10.023" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2026.10.023</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253826009282" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Afshin Parsa, W H Linda Kao, Dawei Xie, Brad C Astor, Man Li, Chi-yuan Hsu, Harold I Feldman, Rulan S Parekh, John W Kusek, Tom H Greene, Jeffrey C Fink, Amanda H Anderson, Michael J Choi, Jackson T Wright, James P Lash, Barry I Freedman, Akinlolu Ojo, Cheryl A Winkler, Dominic S Raj, Jeffrey B Kopp, Jiang He, Nancy G Jensvold, Kaixiang Tao, Michael S Lipkowitz, Lawrence J Appel, AASK Study Investigators, CRIC Study Investigators. APOL1 risk variants, race, and progression of chronic kidney disease. N Engl J Med. 2013;369(23):2183-96. <a href="https://pubmed.ncbi.nlm.nih.gov/24206458/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa1310345" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa1310345</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa1310345" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group. KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney Int. 2024;105(4S):S117-S314. <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253823007664" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'inhibitory-ras-apol1-ckd-cric-sprint',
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
