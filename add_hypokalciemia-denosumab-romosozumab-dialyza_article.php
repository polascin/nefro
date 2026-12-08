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
    'title' => 'Hypokalciémia po liekoch na osteoporózu u dialyzovaných pacientov',
    'slug' => 'hypokalciemia-denosumab-romosozumab-dialyza',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'U dialyzovaných pacientov sa hypokalciémia po začatí liečby vyskytla u 50,9 % pacientov s denosumabom a 46,7 % s romosozumabom oproti 14,8 % s bisfosfonátmi. Rizikom bol aj vyšší parathormón.',
    'content' => <<<'HTML'
<p>Japonská kohorta 2020 dialyzovaných pacientov, ktorí začali liečbu na ovplyvnenie kostného metabolizmu, ukázala, že hypokalciémia po začatí liečby bola výrazne častejšia po denosumabe (50,9 %) a romosozumabe (46,7 %) ako po bisfosfonátoch (14,8 %). Riziko hospitalizácie sa medzi liekmi nelíšilo, súviselo však s nižším kalciom a nedávnou hospitalizáciou pred liečbou. [1]</p>
<figure><img src="img/hypokalciemia-denosumab-romosozumab-dialyza.jpg" width="1600" height="1000" loading="lazy" alt="Röntgenový snímok kostí predlaktia na presvetľovacej doske."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Dialyzovaní pacienti majú vysoké riziko zlomenín, no liečba osteoporózy je u nich komplikovaná minerálovou a kostnou poruchou pri chronickej chorobe obličiek (CKD-MBD). Odporúčanie KDIGO 2017 pripúšťa liečbu osteoporózy v štádiách G3a až G5D, voľbu lieku však viaže na rozsah a zvratnosť biochemických odchýlok a progresiu CKD a navrhuje zvážiť biopsiu kosti. [4]</p>
<p>Denosumab sa v praxi používa aj pri pokročilej CKD, pretože sa nevylučuje obličkami. V americkej kohorte žien liečených dialýzou vo veku nad 65 rokov bola 12-týždňová kumulatívna incidencia ťažkej hypokalciémie 41,1 % po denosumabe a 2,0 % po perorálnych bisfosfonátoch (vážený pomer rizík 20,7). [2] Kanadská populačná štúdia zistila pri eGFR pod 15 ml/min/1,73 m² alebo pri dialýze miernu hypokalciémiu po denosumabe u 24,1 % a ťažkú u 14,9 % pacientov, pri bisfosfonátoch miernu u 4,7 %. [3]</p>
<h2>Metodika</h2>
<p>Autori využili japonskú nemocničnú databázu JMDC. Zaradili pacientov dialyzovaných aspoň 90 dní, ktorí novo začali bisfosfonát, denosumab, teriparatid alebo romosozumab. Hospitalizáciu z akejkoľvek príčiny do 90 dní hodnotili Coxovou regresiou. V podskupine s laboratórnymi údajmi sledovali vývoj kalcia 90 dní pred liečbou a po nej a faktory spojené s hypokalciémiou, definovanou ako kalcium korigované na albumín pod 8,0 mg/dl (2,0 mmol/l). [1]</p>
<h2>Výsledky</h2>
<p>Priemerný vek bol 73 rokov, 45 % tvorili muži a 76 % malo kardiovaskulárne ochorenie. Bisfosfonát dostalo 1057 pacientov (52,3 %), denosumab 693 (34,3 %), teriparatid 136 (6,7 %) a romosozumab 134 (6,6 %). Peritoneálnou dialýzou bolo liečených iba 14 pacientov. [1]</p>
<p>Do 90 dní bolo hospitalizovaných 425 pacientov. Kumulatívna incidencia hospitalizácie sa medzi liekmi nelíšila. Nezávisle s ňou súvisela nedávna hospitalizácia (pomer rizík 2,18; 95 % interval spoľahlivosti od 1,64 do 2,90) a nižšie korigované kalcium pred liečbou (pomer rizík 0,69 na každý 1 mg/dl vyššie kalcium). [1]</p>
<div class="table-responsive" role="region" aria-label="Hypokalciémia podľa lieku u dialyzovaných pacientov" tabindex="0">
<table>
<thead><tr><th scope="col">Liek (laboratórna podskupina)</th><th scope="col">Hypokalciémia do 90 dní</th><th scope="col">Upravený pomer šancí oproti bisfosfonátu (95 % CI)</th></tr></thead>
<tbody>
<tr><th scope="row">Bisfosfonát</th><td>35 z 237 (14,8 %)</td><td>referencia</td></tr>
<tr><th scope="row">Denosumab</th><td>57 zo 112 (50,9 %)</td><td>13,4 (od 6,90 do 26,1)</td></tr>
<tr><th scope="row">Romosozumab</th><td>7 z 15 (46,7 %)</td><td>8,09 (od 2,20 do 29,8)</td></tr>
<tr><th scope="row">Teriparatid</th><td>0 z 10</td><td>nehodnotené</td></tr>
</tbody>
</table>
</div>
<p>Po denosumabe a romosozumabe zostávalo kalcium dlhodobo nižšie, po bisfosfonátoch a teriparatide bolo stabilné. Vyššie kalcium pred liečbou chránilo pred hypokalciémiou (upravený pomer šancí 0,29), vyšší parathormón riziko zvyšoval (1,59). [1]</p>
<h2>Interpretácia</h2>
<p>Výsledky zapadajú do obrazu z americkej a kanadskej kohorty: denosumab u dialyzovaných pacientov často vyvoláva hypokalciémiu. [1, 2, 3] Nové sú údaje o romosozumabe, ktoré naznačujú podobné riziko, hoci pri 15 pacientoch s laboratórnymi údajmi je odhad veľmi nepresný.</p>
<p>Vzťah k parathormónu má fyziologickú logiku. Pri vysokom kostnom obrate a hyperparatyreóze môže náhly útlm resorpcie kosti viesť k presunu kalcia do kosti. Autori preto zdôrazňujú optimalizáciu parathormónu a kalcia pred začatím liečby a dôsledné sledovanie po ňom. [1] Treba dodať, že u dialyzovaných pacientov sa kalcium korigované na albumín zhoduje s ionizovaným kalciom zle, najmä v pásme hypokalciémie. [1]</p>
<p>Prakticky z toho vyplýva, že rozhodnutie o denosumabe alebo romosozumabe u dialyzovaného pacienta by malo zahŕňať kontrolu kalcia, parathormónu a vitamínu D pred liečbou, plán častých kontrol kalcia v prvých týždňoch a dohodu s dialyzačným strediskom o úprave kalcia v dialyzačnom roztoku, kalcitriolu a suplementácie.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Observačný dizajn so skreslením výberu liečby; bisfosfonát mohli lekári voliť u pacientov s vyšším rizikom hypokalciémie.</li>
<li>Laboratórne údaje malo len 374 pacientov (18,5 %).</li>
<li>Chýbali kostná denzita a markery kostného obratu.</li>
<li>Málo pacientov s romosozumabom a teriparatidom; výsledky pre tieto lieky sú prieskumné.</li>
<li>Takmer žiadni pacienti na peritoneálnej dialýze.</li>
</ul>
<h2>Záver</h2>
<p>U dialyzovaných pacientov bol denosumab aj romosozumab spojený s častou a pretrvávajúcou hypokalciémiou. Pred ich začatím treba upraviť parathormón a kalcium a v prvých týždňoch kalcium pravidelne kontrolovať.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Takahiro Imaizumi, Nobuhiro Nishibori, Masaki Okazaki, Koya Nagase, Yuko Asano, Yoshihisa Takada, Tomoko Handa, Daisuke Ito, Atsushi Hashizume, Shoichi Maruyama. Hypocalcaemia and hospitalization after initiation of bone-modifying agents in dialysis patients. Clin Kidney J. 2026;19(11):sfag364. <a href="https://pubmed.ncbi.nlm.nih.gov/43032270/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/ckj/sfag364" target="_blank" rel="noopener noreferrer">DOI 10.1093/ckj/sfag364</a> · <a href="https://academic.oup.com/ckj/article/doi/10.1093/ckj/sfag364/9006281" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Steven T Bird, Elizabeth R Smith, Kate Gelperin, Tae Hyun Jung, Aliza Thompson, Rekha Kambhampati, Hai Lyu, Henu Zhao, Yueqin Zhao, Yunfan Zhu, Olivia Easley, Ali Niak, Michael Wernecke, Yoganand Chillarige, Marina Zemskova, Jeffrey A Kelman, David J Graham. Severe Hypocalcemia With Denosumab Among Older Female Dialysis-Dependent Patients. JAMA. 2024;331(6):491-499. <a href="https://pubmed.ncbi.nlm.nih.gov/38241060/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1001/jama.2023.28239" target="_blank" rel="noopener noreferrer">DOI 10.1001/jama.2023.28239</a> · <a href="https://jamanetwork.com/journals/jama/fullarticle/2814249" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Andrea Cowan, Nivethika Jeyakumar, Eric McArthur, Jamie L Fleet, Tharsan Kanagalingam, Igor Karp, Tayyab Khan, Flory Tsobo Muanda, Danielle M Nash, Samuel A Silver, Jenny Thain, Matthew A Weir, Amit X Garg, Kristin K Clemens. Hypocalcemia Risk of Denosumab Across the Spectrum of Kidney Disease: A Population-Based Cohort Study. J Bone Miner Res. 2023;38(5):650-658. <a href="https://pubmed.ncbi.nlm.nih.gov/36970786/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1002/jbmr.4804" target="_blank" rel="noopener noreferrer">DOI 10.1002/jbmr.4804</a> · <a href="https://academic.oup.com/jbmr/article/38/5/650-658/7500067" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD-MBD Update Work Group. KDIGO 2017 Clinical Practice Guideline Update for the Diagnosis, Evaluation, Prevention, and Treatment of Chronic Kidney Disease-Mineral and Bone Disorder (CKD-MBD). Kidney Int Suppl (2011). 2017;7(1):1-59. <a href="https://pubmed.ncbi.nlm.nih.gov/30675420/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kisu.2017.04.001" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kisu.2017.04.001</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2157171617300011" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'hypokalciemia-denosumab-romosozumab-dialyza',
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
