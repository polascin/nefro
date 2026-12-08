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
    'title' => 'Pomer apoB/apoA1 a mortalita na peritoneálnej dialýze',
    'slug' => 'pomer-apob-apoa1-mortalita-peritonealna-dialyza',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'V kohorte 2532 pacientov na peritoneálnej dialýze bol vyšší pomer apoB/apoA1 spojený s vyššou celkovou aj kardiovaskulárnou mortalitou. Vzťah mal tvar písmena U.',
    'content' => <<<'HTML'
<p>Retrospektívna multicentrická čínska kohorta s 2532 pacientmi, ktorí začínali peritoneálnu dialýzu, naznačila súvislosť pomeru apolipoproteínu B k apolipoproteínu A1 s celkovou a kardiovaskulárnou mortalitou v tvare písmena U. Konzistentnejší bol signál pri vyšších hodnotách: pomer na úrovni 75. percentilu bol oproti mediánu spojený s o 32 % vyšším rizikom úmrtia. Pri nízkych hodnotách jasný rozdiel nebol. [1]</p>
<figure><img src="img/pomer-apob-apoa1-mortalita-peritonealna-dialyza.jpg" width="1600" height="1000" loading="lazy" alt="Lipoproteínové častice rôznej veľkosti v krvnom riečisku v trojrozmernom zobrazení."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Prečo apolipoproteíny a prečo pri dialýze</h2>
<p>Apolipoproteín B nesie každá aterogénna lipoproteínová častica, teda LDL, VLDL, IDL aj lipoproteín(a). Jeho koncentrácia preto odráža počet aterogénnych častíc lepšie než samotný LDL cholesterol. Apolipoproteín A1 je hlavnou bielkovinou HDL. Pomer oboch vyjadruje rovnováhu medzi aterogénnymi a ochrannými časticami.</p>
<p>V populačnej štúdii AMORIS so 175 553 osobami boli apoB a pomer apoB/apoA1 silne a pozitívne spojené s rizikom fatálneho infarktu myokardu u mužov aj u žien. ApoB predpovedal riziko lepšie než LDL cholesterol a apoA1 mal ochranný vzťah. [2]</p>
<p>Pri dialýze je vzťah lipidov a prognózy komplikovanejší. Randomizované skúšania so statínmi u hemodialyzovaných pacientov nepreukázali zníženie kombinovaného kardiovaskulárneho výsledku: v štúdii 4D s atorvastatínom u pacientov s diabetom 2. typu bolo relatívne riziko 0,92 (95 % CI od 0,77 do 1,10) [3] a v štúdii AURORA s rosuvastatínom pomer rizík 0,96 (95 % CI od 0,84 do 1,11). [4] Skúšanie SHARP s kombináciou simvastatínu a ezetimibu u 9270 pacientov s CKD, z toho 3023 na dialýze, znížilo výskyt závažných aterosklerotických príhod o 17 %. [5] Odporúčanie KDIGO pre manažment lipidov pri CKD na základe týchto údajov neodporúča začínať liečbu statínom u väčšiny prevalentných hemodialyzovaných pacientov a nepodporuje liečbu podľa cieľových hodnôt LDL cholesterolu. [6]</p>
<p>Pacienti na peritoneálnej dialýze sa v týchto skúšaniach takmer nevyskytovali alebo neboli analyzovaní samostatne. Peritoneálna dialýza má pritom vlastný metabolický profil: glukóza absorbovaná z dialyzačného roztoku a strata bielkovín do dialyzátu menia lipidové spektrum inak než hemodialýza. Údaje o apolipoproteínoch v tejto populácii sú preto vítané.</p>
<h2>Metodika</h2>
<p>Zeng a spolupracovníci analyzovali 2532 dospelých, ktorí začali peritoneálnu dialýzu v čínskych centrách od januára 2005 do mája 2023. Vstupný pomer apoB/apoA1 modelovali ako spojitú premennú pomocou obmedzených kubických splajnov s mediánom 0,690 ako referenciou. Celkovú mortalitu analyzovali Coxovým modelom, kardiovaskulárnu mortalitu Fineovým-Grayovým modelom kompetujúcich rizík. Robustnosť overovali porovnaním tercilov a analýzami citlivosti. [1]</p>
<h2>Výsledky</h2>
<p>Počas mediánu sledovania 42 mesiacov zomrelo 635 pacientov (25,1 %), z toho 342 (53,9 %) z kardiovaskulárnych príčin. Upravené splajnové analýzy naznačili vzťah tvaru písmena U medzi pomerom apoB/apoA1 a celkovou aj kardiovaskulárnou mortalitou (p pre nelinearitu &lt; 0,001 v oboch prípadoch). [1]</p>
<div class="table-responsive" role="region" aria-label="Pomer apoB/apoA1 a mortalita pri peritoneálnej dialýze" tabindex="0">
<table>
<thead><tr><th scope="col">Porovnanie s mediánom 0,690</th><th scope="col">Celková mortalita</th><th scope="col">Kardiovaskulárna mortalita</th></tr></thead>
<tbody>
<tr><th scope="row">75. percentil (0,883)</th><td>HR 1,32 (95 % CI od 1,16 do 1,51)</td><td>sHR 1,38 (95 % CI od 1,15 do 1,64)</td></tr>
<tr><th scope="row">25. percentil (0,534)</th><td colspan="2">bez jasného rozdielu</td></tr>
</tbody>
</table>
</div>
<p>HR je pomer rizík z Coxovho modelu, sHR pomer subdistribučných rizík z modelu kompetujúcich rizík. Abstrakt pre 25. percentil číselné odhady neuvádza. [1]</p>
<h2>Ako čítať tvar písmena U</h2>
<p>Pravá vetva krivky je biologicky zrozumiteľná a zodpovedá populačným údajom: viac aterogénnych častíc v pomere k HDL znamená vyššie kardiovaskulárne riziko. [2] Autori ju považujú za konzistentnejšiu časť výsledku. [1]</p>
<p>Ľavá vetva, teda vyššie riziko pri veľmi nízkom pomere, je menej istá a pravdepodobne neodráža priaznivý lipidový profil, ktorý by škodil. U dialyzovaných pacientov nízke lipidy často sprevádzajú podvýživu, zápal a chronickú chorobu. Tento jav sa opisuje ako reverzná epidemiológia a jeho príčinou je skreslenie stavom pacienta, nie škodlivosť nízkych lipidov. Pri 25. percentile však rozdiel nebol jasný, takže ľavá vetva sa týka iba okrajovej časti rozloženia. Splajnové krivky sú na okrajoch, kde je málo pacientov, štatisticky nestabilné.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Retrospektívne observačné údaje; asociácia nie je dôkazom príčinnej súvislosti.</li>
<li>Jedno vstupné meranie na začiatku dialýzy; zmeny počas liečby a vplyv statínov abstrakt neuvádza.</li>
<li>Čínska populácia s inou stravou, genetikou a rozložením lipidov než európska.</li>
<li>Obdobie od roku 2005 do roku 2023 zahŕňa zmeny v dialyzačnej a kardiologickej praxi.</li>
<li>Abstrakt neuvádza, o ktoré premenné boli modely upravené, ani diskriminačnú hodnotu pomeru oproti LDL cholesterolu alebo non-HDL cholesterolu.</li>
<li>Údaje vychádzajú z abstraktu; plný text som nemal k dispozícii.</li>
</ul>
<h2>Klinický význam</h2>
<p>Pomer apoB/apoA1 môže byť pri peritoneálnej dialýze užitočným prognostickým ukazovateľom kardiovaskulárneho rizika. Štúdia však nepreukazuje, že by jeho meranie alebo ovplyvnenie zlepšilo výsledky. Neexistujú randomizované údaje, že zníženie apoB u pacientov na peritoneálnej dialýze zníži mortalitu.</p>
<p>Pre prax z toho vyplýva skôr potvrdenie, že lipidový profil pri peritoneálnej dialýze nesie prognostickú informáciu, ako dôvod meniť liečbu. Rozhodnutie o hypolipidemickej liečbe sa naďalej riadi celkovým kardiovaskulárnym rizikom, predchádzajúcimi príhodami a odporúčaním KDIGO. [6] Keďže sa údaje z hemodialyzačných skúšaní nedajú bez výhrad preniesť na peritoneálnu dialýzu, toto rozhodnutie zostáva v tejto populácii individuálne.</p>
<h2>Záver</h2>
<p>Vo veľkej čínskej kohorte bol vyšší pomer apoB/apoA1 na začiatku peritoneálnej dialýzy spojený s vyššou celkovou aj kardiovaskulárnou mortalitou. Vzťah mal tvar písmena U, ale ľavá vetva bola menej presvedčivá a pravdepodobne odráža podvýživu a zápal. Výsledok rozširuje prognostické poznatky, liečebné rozhodnutia však nemení.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Chuchu Zeng, Fuhua Chen, Na Tian, Qingdong Xu, Yueqiang Wen, Ning Su, Xiaoran Feng, Juan Wu, Xingming Tang, Hui Guo, Yanzhe Wang, Xianfeng Wu, Xiaoxia Wang. Association of the Apolipoprotein B to Apolipoprotein A1 Ratio with Mortality in Peritoneal Dialysis Patients: A Retrospective Multicenter Study. J Nephrol. 2026. <a href="https://pubmed.ncbi.nlm.nih.gov/43133804/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/joneph/aajag286" target="_blank" rel="noopener noreferrer">DOI 10.1093/joneph/aajag286</a> · <a href="https://academic.oup.com/joneph/advance-article/doi/10.1093/joneph/aajag286/9186266" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>G Walldius, I Jungner, I Holme, A H Aastveit, W Kolar, E Steiner. High apolipoprotein B, low apolipoprotein A-I, and improvement in the prediction of fatal myocardial infarction (AMORIS study): a prospective study. Lancet. 2001;358(9298):2026-33. <a href="https://pubmed.ncbi.nlm.nih.gov/11755609/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/S0140-6736(01)07098-2" target="_blank" rel="noopener noreferrer">DOI 10.1016/S0140-6736(01)07098-2</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0140673601070982" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Christoph Wanner, Vera Krane, Winfried März, Manfred Olschewski, Johannes F E Mann, Günther Ruf, Eberhard Ritz, German Diabetes and Dialysis Study Investigators. Atorvastatin in patients with type 2 diabetes mellitus undergoing hemodialysis. N Engl J Med. 2005;353(3):238-48. <a href="https://pubmed.ncbi.nlm.nih.gov/16034009/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa043545" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa043545</a> · <a href="https://www.nejm.org/doi/abs/10.1056/NEJMoa043545" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Bengt C Fellström, Alan G Jardine, Roland E Schmieder, Hallvard Holdaas, Kym Bannister, Jaap Beutler, Dong-Wan Chae, Alejandro Chevaile, Stuart M Cobbe, Carola Grönhagen-Riska, José J De Lima, Robert Lins, Gert Mayer, Alan W McMahon, Hans-Henrik Parving, Giuseppe Remuzzi, Ola Samuelsson, Sandor Sonkodi, D Sci, Gultekin Süleymanlar, Dimitrios Tsakiris, Vladimir Tesar, Vasil Todorov, Andrzej Wiecek, Rudolf P Wüthrich, Mattis Gottlow, Eva Johnsson, Faiez Zannad, AURORA Study Group. Rosuvastatin and cardiovascular events in patients undergoing hemodialysis. N Engl J Med. 2009;360(14):1395-407. <a href="https://pubmed.ncbi.nlm.nih.gov/19332456/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa0810177" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa0810177</a> · <a href="https://www.nejm.org/doi/abs/10.1056/NEJMoa0810177" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Colin Baigent, Martin J Landray, Christina Reith, Jonathan Emberson, David C Wheeler, Charles Tomson, Christoph Wanner, Vera Krane, Alan Cass, Jonathan Craig, Bruce Neal, Lixin Jiang, Lai Seong Hooi, Adeera Levin, Lawrence Agodoa, Mike Gaziano, Bertram Kasiske, Robert Walker, Ziad A Massy, Bo Feldt-Rasmussen, Udom Krairittichai, Vuddidhej Ophascharoensuk, Bengt Fellström, Hallvard Holdaas, Vladimir Tesar, Andrzej Wiecek, Diederick Grobbee, Dick de Zeeuw, Carola Grönhagen-Riska, Tanaji Dasgupta, David Lewis, William Herrington, Marion Mafham, William Majoni, Karl Wallendszus, Richard Grimm, Terje Pedersen, Jonathan Tobert, Jane Armitage, Alex Baxter, Christopher Bray, Yiping Chen, Zhengming Chen, Michael Hill, Carol Knott, Sarah Parish, David Simpson, Peter Sleight, Alan Young, Rory Collins, SHARP Investigators. The effects of lowering LDL cholesterol with simvastatin plus ezetimibe in patients with chronic kidney disease (Study of Heart and Renal Protection): a randomised placebo-controlled trial. Lancet. 2011;377(9784):2181-92. <a href="https://pubmed.ncbi.nlm.nih.gov/21663949/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/S0140-6736(11)60739-3" target="_blank" rel="noopener noreferrer">DOI 10.1016/S0140-6736(11)60739-3</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0140673611607393" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Christoph Wanner, Marcello Tonelli, Kidney Disease: Improving Global Outcomes Lipid Guideline Development Work Group Members. KDIGO Clinical Practice Guideline for Lipid Management in CKD: summary of recommendation statements and clinical approach to the patient. Kidney Int. 2014;85(6):1303-9. <a href="https://pubmed.ncbi.nlm.nih.gov/24552851/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1038/ki.2014.31" target="_blank" rel="noopener noreferrer">DOI 10.1038/ki.2014.31</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253815563850" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'pomer-apob-apoa1-mortalita-peritonealna-dialyza',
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
