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
    'title' => 'Model na rozpoznanie nechutenstva u pacientov na hemodialýze',
    'slug' => 'anorexia-hemodialyza-predikcny-model',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Externe overený model odhaduje nechutenstvo u hemodialyzovaných pacientov s AUC 0,872. Výhoda oproti priamej otázke na chuť do jedla však nebola preukázaná.',
    'content' => <<<'HTML'
<p>Čínski autori vyvinuli a externe overili model, ktorý z bežne dostupných údajov odhaduje, či má pacient na hemodialýze v danom okamihu nechutenstvo (anorexiu) definované dotazníkom. V nezávislom súbore dosiahol model plochu pod ROC krivkou 0,872. Autori však sami upozorňujú, že nie je dokázané, že by bol užitočnejší než priama otázka na chuť do jedla, a že jeho platnosť mimo Číny nie je známa. [1]</p>
<figure><img src="img/anorexia-hemodialyza-predikcny-model.jpg" width="1600" height="1000" loading="lazy" alt="Tácka s nedotknutým jedlom na stolíku vedľa prázdneho dialyzačného kresla."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Prečo nechutenstvo sledovať</h2>
<p>Nechutenstvo je v hemodialyzačnej populácii časté a nie je len subjektívnou ťažkosťou. V kohorte s 331 ambulantnými pacientmi na udržiavacej hemodialýze uviedlo zníženú chuť do jedla 38 % pacientov. Zhoršujúca sa chuť do jedla bola spojená s nižším hemoglobínom, nižším príjmom bielkovín, horšou kvalitou života, vyššími zápalovými markermi a vyššou potrebnou dávkou erytropoetínu. Pomer rizík úmrtia pri zníženej chuti do jedla dosiahol 4,74 (95 % CI od 1,85 do 12,16). [2] Išlo o asociáciu v observačnej štúdii; nechutenstvo tu skôr vypovedá o komplexe podvýživy a zápalu, než by bolo samostatnou príčinou úmrtí.</p>
<p>Odporúčanie KDOQI pre výživu pri CKD z roku 2020, pripravené spolu s Akadémiou výživy a dietetiky, zaraďuje nutričné vyhodnotenie medzi základné oblasti starostlivosti a pokrýva aj pacientov na dialýze. [3] Pravidelné hodnotenie chuti do jedla je pritom najjednoduchší vstupný bod: stačí otázka alebo krátky dotazník.</p>
<h2>Metodika</h2>
<p>Zhang a spolupracovníci uskutočnili prierezovú štúdiu v dvoch centrách. Vývojový súbor mal 432 pacientov a súbor na externé overenie 258 pacientov. Cieľovým stavom bolo skóre 24 alebo menej na subškále nechutenstva a kachexie dotazníka FAACT (Functional Assessment of Anorexia/Cachexia Therapy). [1]</p>
<p>Na výber premenných použili regularizáciu elastic-net a vybrané premenné potom znovu odhadli v logistickej regresii bez penalizácie. Celý postup hodnotili vnorenou desaťnásobnou krížovou validáciou, čo znižuje riziko príliš optimistického odhadu výkonnosti na vývojových údajoch. Post hoc porovnanie použilo model len z rutinných klinických údajov. Abstrakt neuvádza, ktoré premenné multidoménový model obsahuje. [1]</p>
<h2>Výsledky</h2>
<p>Nechutenstvo podľa dotazníka malo 156 zo 432 pacientov vo vývojovom súbore (36 %) a 106 z 258 pacientov v overovacom súbore (41 %). [1]</p>
<div class="table-responsive" role="region" aria-label="Výkonnosť modelu na identifikáciu nechutenstva" tabindex="0">
<table>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">Hodnota</th><th scope="col">95 % CI</th></tr></thead>
<tbody>
<tr><th scope="row">AUC, vývojové predikcie mimo trénovacej časti</th><td>0,849</td><td>od 0,810 do 0,886</td></tr>
<tr><th scope="row">AUC, externé overenie</th><td>0,872</td><td>od 0,826 do 0,911</td></tr>
<tr><th scope="row">Citlivosť pri prahu 0,3298 (externe)</th><td>80,2 %</td><td>neuvedené</td></tr>
<tr><th scope="row">Špecificita pri prahu 0,3298 (externe)</th><td>77,0 %</td><td>neuvedené</td></tr>
<tr><th scope="row">AUC modelu z rutinných údajov (externe)</th><td>0,717</td><td>od 0,650 do 0,779</td></tr>
</tbody>
</table>
</div>
<p>Percentá výskytu som vypočítal z počtov uvedených v abstrakte. Ostatné čísla sú prevzaté priamo. [1]</p>
<h2>Čo výsledky znamenajú</h2>
<p>Diskriminácia modelu je dobrá a v externom súbore sa neznížila, čo nie je pri prediktívnych modeloch samozrejmé. Zároveň treba vidieť, čo model vlastne robí. Cieľový stav je definovaný odpoveďami pacienta v dotazníku. Model teda odhaduje výsledok dotazníka, ktorý by sa dal jednoducho a priamo vyplniť. Ak sa pacient môže na chuť do jedla opýtať, model nepridáva informáciu, ktorú by nebolo možné získať priamo.</p>
<p>Autori to pomenúvajú presne: klinická výhoda oproti priamemu hodnoteniu chuti do jedla nebola preukázaná. [1] Model by mohol mať význam tam, kde sa dotazník systematicky nevypĺňa a treba vybrať pacientov na podrobnejšie nutričné vyšetrenie. To je však hypotéza, ktorú by musela overiť prospektívna štúdia porovnávajúca dva postupy.</p>
<p>Model len z rutinných údajov dosiahol AUC 0,717. Rozdiel oproti multidoménovému modelu naznačuje, že veľkú časť informácie nesú premenné mimo bežnej laboratórnej a dialyzačnej dokumentácie. Bez zoznamu premenných nevieme posúdiť, či ide napríklad o symptómy, psychologické škály alebo iné dotazníkové údaje.</p>
<p>Prah 0,3298 bol odvodený z vývojových údajov. Pri citlivosti 80,2 % a špecificite 77,0 % by v populácii s výskytom okolo 40 % model zachytil väčšinu pacientov s nechutenstvom, ale približne štvrtinu pacientov bez neho by označil falošne pozitívne. V populácii s iným výskytom sa prediktívne hodnoty zmenia.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Prierezový dizajn: model rozpoznáva súčasný stav, nepredpovedá budúci vývoj ani klinické výsledky.</li>
<li>Obe centrá boli v Číne; prenos na európsku populáciu s inou stravou, demografiou a organizáciou dialýzy je neistý.</li>
<li>Kalibrácia modelu nie je v abstrakte uvedená, hoci je pre klinické použitie rovnako dôležitá ako diskriminácia.</li>
<li>Cieľový stav je dotazníkový, nie objektívne meraný príjem živín ani nutričný stav.</li>
<li>Údaje vychádzajú z abstraktu; plný text a zoznam premenných som nemal k dispozícii.</li>
</ul>
<h2>Čo si z toho vziať</h2>
<p>Pre dialyzačné stredisko je praktickejšie než nový model zaradiť krátke hodnotenie chuti do jedla do pravidelného nutričného skríningu. Pacient so zníženou chuťou do jedla si zaslúži pozornosť k príjmu bielkovín a energie, k zápalu, k adekvátnosti dialýzy, k liekom a k depresívnym príznakom. Táto štúdia potvrdzuje, že nechutenstvo je v hemodialyzačnej populácii časté; či ho model pomôže zachytiť lepšie než otázka, zatiaľ nevieme.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Xuanbo Zhang, Yifan Ma, Linlin Li, Jinji Wu. Concurrent anorexia in haemodialysis: model development and external validation. J Nephrol. 2026. <a href="https://pubmed.ncbi.nlm.nih.gov/43140215/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/joneph/aajag299" target="_blank" rel="noopener noreferrer">DOI 10.1093/joneph/aajag299</a> · <a href="https://academic.oup.com/joneph/advance-article/doi/10.1093/joneph/aajag299/9191088" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kamyar Kalantar-Zadeh, Gladys Block, Charles J McAllister, Michael H Humphreys, Joel D Kopple. Appetite and inflammation, nutrition, anemia, and clinical outcome in hemodialysis patients. Am J Clin Nutr. 2004;80(2):299-307. <a href="https://pubmed.ncbi.nlm.nih.gov/15277149/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/ajcn/80.2.299" target="_blank" rel="noopener noreferrer">DOI 10.1093/ajcn/80.2.299</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S000291652203516X" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>T Alp Ikizler, Jerrilynn D Burrowes, Laura D Byham-Gray, Katrina L Campbell, Juan-Jesus Carrero, Winnie Chan, Denis Fouque, Allon N Friedman, Sana Ghaddar, D Jordi Goldstein-Fuchs, George A Kaysen, Joel D Kopple, Daniel Teta, Angela Yee-Moon Wang, Lilian Cuppari. KDOQI Clinical Practice Guideline for Nutrition in CKD: 2020 Update. Am J Kidney Dis. 2020;76(3 Suppl 1):S1-S107. <a href="https://pubmed.ncbi.nlm.nih.gov/32829751/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1053/j.ajkd.2020.05.006" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2020.05.006</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638620307265" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'anorexia-hemodialyza-predikcny-model',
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
