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
    'title' => 'Epidermový rastový faktor v moči a progresia CKD: metaanalýza',
    'slug' => 'mocovy-egf-progresia-ckd-metaanalyza',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Vyšší močový EGF bol u dospelých s CKD spojený s nižším rizikom progresie, pomer rizík 0,71 na zdvojnásobenie. K eGFR a albuminúrii však pridal len minimum prognostickej informácie.',
    'content' => <<<'HTML'
<p>Systematický prehľad a metaanalýza ukázali, že vyššia koncentrácia epidermového rastového faktora v moči (uEGF) je u dospelých s chronickou chorobou obličiek (CKD) spojená s nižším rizikom progresie. Na každé zdvojnásobenie uEGF pripadal pomer rizík 0,71. Prínos k predikcii nad rámec bežných ukazovateľov bol však malý a istota dôkazov nízka. [1]</p>
<figure><img src="img/mocovy-egf-progresia-ckd-metaanalyza.jpg" width="1600" height="1000" loading="lazy" alt="Skúmavky so vzorkami moču v stojane v klinickom laboratóriu."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>EGF sa tvorí v epiteli distálnych tubulov. Jeho koncentrácia v moči odráža zachovaný tubulárny epitel, nie glomerulovú filtráciu ani albuminúriu. Ju a spolupracovníci v roku 2015 identifikovali EGF analýzou transkriptómu bioptických vzoriek a v troch nezávislých kohortách ukázali, že nízky uEGF predpovedá progresiu CKD. [2] Odvtedy pribudli ďalšie štúdie a otázkou je, či sa nález potvrdil a či má klinický význam.</p>
<h2>Metodika</h2>
<p>Prehľad bol vopred registrovaný (PROSPERO CRD420261454449) a autori prehľadali štyri databázy do 19. júla 2026. Upravené pomery rizík prepočítali na zdvojnásobenie uEGF a spojili ich modelom s náhodnými efektmi s modifikovanou Hartung-Knappovou inferenciou. Primárna syntéza zahŕňala dospelých so známou CKD a progresiu definovanú ako zlyhanie obličiek alebo kompozit poklesu eGFR. [1]</p>
<h2>Výsledky</h2>
<p>Z 38 vhodných publikácií prispelo 13 devätnástimi harmonizovanými odhadmi. Primárna analýza zahŕňala 10 odhadov a 8564 účastníkov. Spojený pomer rizík bol 0,71 (95 % IS 0,59 až 0,86) pri heterogenite I² 62 %. Predikčný interval 0,51 až 1,00 znamená, že v novej populácii nemusí byť asociácia prítomná. Po vylúčení odhadov s vysokým rizikom skreslenia bol pomer rizík 0,77 a po vylúčení troch kohort z pôvodnej práce Ju a spol. 0,78. Odhady pre incidentnú CKD a deti boli nepresné. Zlepšenie diskriminácie v novších štúdiách dosahovalo len 0,002 až 0,014. [1]</p>
<h2>Interpretácia</h2>
<p>Asociácia je konzistentná v smere, no oslabuje sa, keď sa odstránia najvplyvnejšie skoré práce. Takýto vzorec je pri biomarkeroch častý. Prírastok diskriminácie rádovo o tisíciny znamená, že uEGF k eGFR a albuminúrii pridáva v predikcii veľmi málo. [1][2]</p>
<p>Pre prax z toho vyplýva, že uEGF zatiaľ nepatrí do bežného vyšetrenia pacienta s CKD a nemá viesť rozhodnutia o liečbe ani odoslaní. Jeho miesto môže byť v kombinovaných predikčných modeloch alebo pri výbere pacientov do klinických skúšaní, kde sa hľadá tubulárna zložka poškodenia. [1]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Observačné štúdie s rôznymi definíciami expozície a koncových ukazovateľov.</li>
<li>Pretrvávajúca heterogenita a nízka istota dôkazov.</li>
<li>Rôzne laboratórne metódy merania uEGF a normalizácie na kreatinín.</li>
<li>Článok vychádza z abstraktu, plný text nebol dostupný.</li>
</ul>
<h2>Záver</h2>
<p>Nízky uEGF je u dospelých s CKD spojený s vyšším rizikom progresie, ale k bežným ukazovateľom pridáva len minimum prognostickej informácie. Klinická užitočnosť zatiaľ nebola preukázaná. [1]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Yiwei Shang, Qikai Luo, Ran He, Shaoting Wang, Yourou Zhou, Qing He, Juan Jin, Qiang He. Urinary epidermal growth factor and kidney outcomes in CKD: a systematic review and meta-analysis. Nephrol Dial Transplant. 2026. Online pred tlačou. <a href="https://pubmed.ncbi.nlm.nih.gov/43158531/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/ndt/gfag275" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfag275</a> · <a href="https://academic.oup.com/ndt/advance-article/doi/10.1093/ndt/gfag275/9204671" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Wenjun Ju, Viji Nair, Shahaan Smith, Li Zhu, Kerby Shedden, Peter X K Song, Laura H Mariani, Felix H Eichinger, Celine C Berthier, Ann Randolph, Jennifer Yi-Chun Lai, Yan Zhou, Jennifer J Hawkins, Markus Bitzer, Matthew G Sampson, Martina Thier, Corinne Solier, Gonzalo C Duran-Pacheco, Guillemette Duchateau-Nguyen, Laurent Essioux, Brigitte Schott, Ivan Formentini, Maria C Magnone, Maria Bobadilla, Clemens D Cohen, Serena M Bagnasco, Laura Barisoni, Jicheng Lv, Hong Zhang, Hai-Yan Wang, Frank C Brosius, Crystal A Gadegbeku, Matthias Kretzler, ERCB, C-PROBE, NEPTUNE, and PKU-IgAN Consortium. Tissue transcriptome-driven identification of epidermal growth factor as a chronic kidney disease biomarker. Sci Transl Med. 2015;7(316):316ra193. <a href="https://pubmed.ncbi.nlm.nih.gov/26631632/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1126/scitranslmed.aac7071" target="_blank" rel="noopener noreferrer">DOI 10.1126/scitranslmed.aac7071</a> · <a href="https://www.science.org/doi/10.1126/scitranslmed.aac7071" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'mocovy-egf-progresia-ckd-metaanalyza',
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
