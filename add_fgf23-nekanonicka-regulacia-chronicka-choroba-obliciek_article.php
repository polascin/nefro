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
    'title' => 'FGF23 mimo fosfátu: nekanonická regulácia pri chronickej chorobe obličiek',
    'slug' => 'fgf23-nekanonicka-regulacia-chronicka-choroba-obliciek',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Prehľad opisuje, ako zápal, nedostatok železa, acidóza a systém renín-angiotenzín-aldosterón ovplyvňujú FGF23 nezávisle od fosfátu a ako môže FGF23 pôsobiť bez Klotho.',
    'content' => <<<'HTML'
<p>Fibroblastový rastový faktor 23 (FGF23) sa zvyčajne vysvetľuje jednoducho: kosť ho vylučuje ako odpoveď na fosfát a kalcitriol, v obličke pôsobí cez receptor FGF a koreceptor Klotho a zvyšuje vylučovanie fosfátu. Prehľad v Journal of Nephrology tvrdí, že tento model nevysvetľuje viacero klinických pozorovaní. Navrhuje preto rozlišovať nekanonickú reguláciu tvorby FGF23, nezávislú od fosfátu a kalcitriolu, a nekanonickú signalizáciu, ktorá obchádza os receptora FGF a Klotho. [1] Ide o koncepčný rámec, nie o novú klinickú štúdiu.</p>
<figure><img src="img/fgf23-nekanonicka-regulacia-chronicka-choroba-obliciek.jpg" width="1600" height="1000" loading="lazy" alt="Osteocyty uložené v kostnej matrici s jemnou sieťou výbežkov."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Kanonický model a jeho medzery</h2>
<p>Pri chronickej chorobe obličiek (CKD) je FGF23 zvýšený a jeho koncentrácia nesie prognostickú informáciu. V súbore pacientov na začiatku hemodialýzy dosahovali koncentrácie C-terminálneho FGF23 medián 2260 RU/ml u tých, ktorí počas prvého roka zomreli, a 1406 RU/ml u preživších. V upravených analýzach riziko úmrtia s koncentráciou FGF23 monotónne rástlo. [2] V kohorte CRIC s 3879 pacientmi s CKD v 2. až 4. štádiu bol vyšší FGF23 spojený s vyššou mortalitou, s pomerom rizík 1,5 na každú smerodajnú odchýlku logaritmu FGF23 a 3,0 (95 % CI od 1,8 do 5,1) v najvyššom kvartile oproti najnižšiemu. [3]</p>
<p>Tieto asociácie sú silnejšie, než by sa dalo očakávať, keby bol FGF23 len pasívnym ukazovateľom retencie fosfátu. Prehľad uvádza tri skupiny pozorovaní, ktoré klasický model nevysvetľuje: navrhovaný vznik hypertrofie ľavej komory bez účasti Klotho, zmeny FGF23 pri poruchách sodíkovej homeostázy bez poruchy fosfátu a ovplyvnenie FGF23 acidobázickou rovnováhou, hormónmi, zápalom a nedostatkom železa. Opisuje aj tvorbu FGF23 mimo kosti v niektorých tkanivách pri patologických stavoch. [1]</p>
<h2>Nekanonická regulácia tvorby</h2>
<p>Hlavným zdrojom FGF23 sú osteocyty. Podľa autorov integrujú viac systémových signálov, než sa doteraz predpokladalo: koncentrácie extracelulárnych iónov, acidobázický stav, systém renín-angiotenzín-aldosterón, glukokortikoidy, zápalové cytokíny a dostupnosť železa. Prehľad opisuje aj obojsmernú väzbu medzi tubulovým transportom elektrolytov a tvorbou FGF23: porucha transportných dráh v obličke mení koncentráciu cirkulujúceho FGF23. [1]</p>
<p>Najlepšie preskúmaná je väzba na železo a zápal. David a spolupracovníci v experimentálnych modeloch ukázali, že zápal aj nedostatok železa zvyšujú transkripciu FGF23 prostredníctvom faktora indukovaného hypoxiou 1α (HIF1α). Pri zachovanej funkcii obličiek sa zvýšená tvorba kompenzuje štiepením molekuly, takže koncentrácia intaktného FGF23 zostáva takmer normálna a stúpajú hlavne C-terminálne fragmenty. U myší s CKD táto kompenzácia zlyháva a stúpa aj intaktný FGF23. [4]</p>
<p>Z toho vyplýva praktická poznámka k laboratóriu. Metódy merajúce C-terminálny FGF23 zachytia intaktný hormón aj fragmenty, metódy na intaktný FGF23 len biologicky aktívnu molekulu. Zápal a nedostatok železa môžu tieto dve hodnoty rozpojiť, a výsledky rôznych štúdií preto nie sú vždy priamo porovnateľné.</p>
<h2>Nekanonická signalizácia</h2>
<p>Druhou časťou rámca sú účinky FGF23 nezávislé od Klotho. Faul a spolupracovníci ukázali, že FGF23 vyvoláva hypertrofiu kardiomyocytov v kultúre aj u potkanov prostredníctvom receptora FGF a dráhy kalcineurín a NFAT, bez potreby Klotho. Vo veľkej kohorte pacientov s CKD bol vyšší FGF23 nezávisle spojený s hypertrofiou ľavej komory. Injekcia FGF23 vyvolala hypertrofiu ľavej komory u myší a blokátor receptora FGF ju v zvieracom modeli CKD zmiernil bez zmeny krvného tlaku. [5]</p>
<p>Autori prehľadu označujú hypertrofiu nezávislú od Klotho za navrhovaný mechanizmus. [1] Experimentálne údaje sú presvedčivé, no prenos na človeka nie je dokázaný intervenciou. Neexistuje skúšanie, ktoré by ukázalo, že zníženie FGF23 u ľudí zmenší hmotu ľavej komory alebo zníži kardiovaskulárnu mortalitu.</p>
<h2>Význam pre CKD</h2>
<p>Ústrednou tézou prehľadu je, že pri CKD sa nekanonické podnety sčítavajú. Metabolická acidóza, aktivácia systému renín-angiotenzín-aldosterón, zápal a nedostatok železa sú pri CKD bežné a každý z nich môže podľa autorov zvyšovať FGF23 nad rámec toho, čo vysvetľuje samotná retencia fosfátu. [1]</p>
<p>Táto téza ponúka možné vysvetlenie, prečo je FGF23 pri CKD zvýšený tak výrazne. Zatiaľ však ide o syntézu experimentálnych a observačných údajov. Prehľad neuvádza, aký podiel zvýšenia FGF23 pri CKD jednotlivé nekanonické podnety skutočne vysvetľujú.</p>
<h2>Terapeutické úvahy</h2>
<p>Autori navrhujú, že ovplyvnenie systému renín-angiotenzín-aldosterón, metabolickej acidózy, nedostatku železa a zápalu by mohlo znížiť FGF23 nezávisle od fosfátu. [1] Je dôležité rozlíšiť, čo z toho je dôkaz a čo hypotéza.</p>
<p>Korekcia metabolickej acidózy, nedostatku železa a liečba blokátormi systému renín-angiotenzín majú pri CKD vlastné indikácie podľa platných odporúčaní. Ak by súčasne znižovali FGF23, bol by to vedľajší prínos, ktorý však zatiaľ nemá podporu v tvrdých klinických výsledkoch. Odporúčanie KDIGO pre minerálnu a kostnú poruchu pri CKD z roku 2017 FGF23 ako cieľ liečby nezaraďuje. [6] Z prehľadu preto nevyplýva odporúčanie merať FGF23 rutinne ani liečiť s cieľom znížiť jeho hodnotu.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Naratívny prehľad bez systematickej metodiky výberu literatúry.</li>
<li>Pojem nekanonická regulácia je návrh autorov, nie zavedená klasifikácia.</li>
<li>Veľká časť mechanistických údajov pochádza z bunkových a zvieracích modelov.</li>
<li>Údaje o prehľade vychádzajú z abstraktu; plný text som nemal k dispozícii.</li>
</ul>
<h2>Záver</h2>
<p>FGF23 pri CKD nie je len odpoveďou na fosfát. Zápal, nedostatok železa, acidóza a systém renín-angiotenzín-aldosterón môžu jeho tvorbu zvyšovať a časť jeho účinkov na srdce môže prebiehať bez Klotho. Prehľad tieto poznatky usporadúva do užitočného rámca, ktorý pomáha interpretovať FGF23 v štúdiách. Klinické rozhodnutia zatiaľ nemení: liečba acidózy, nedostatku železa a aktivácie systému renín-angiotenzín sa naďalej riadi vlastnými indikáciami.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Hooria Khan, Heran Cui, Ganesh Pathare. FGF23 non-canonical regulation and signaling in health and chronic kidney disease. J Nephrol. 2026. <a href="https://pubmed.ncbi.nlm.nih.gov/43133819/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/joneph/aajag285" target="_blank" rel="noopener noreferrer">DOI 10.1093/joneph/aajag285</a> · <a href="https://academic.oup.com/joneph/advance-article/doi/10.1093/joneph/aajag285/9186263" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Orlando M Gutiérrez, Michael Mannstadt, Tamara Isakova, Jose Alejandro Rauh-Hain, Hector Tamez, Anand Shah, Kelsey Smith, Hang Lee, Ravi Thadhani, Harald Jüppner, Myles Wolf. Fibroblast growth factor 23 and mortality among patients undergoing hemodialysis. N Engl J Med. 2008;359(6):584-92. <a href="https://pubmed.ncbi.nlm.nih.gov/18687639/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa0706130" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa0706130</a> · <a href="https://www.nejm.org/doi/abs/10.1056/NEJMoa0706130" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Tamara Isakova, Huiliang Xie, Wei Yang, Dawei Xie, Amanda Hyre Anderson, Julia Scialla, Patricia Wahl, Orlando M Gutiérrez, Susan Steigerwalt, Jiang He, Stanley Schwartz, Joan Lo, Akinlolu Ojo, James Sondheimer, Chi-yuan Hsu, James Lash, Mary Leonard, John W Kusek, Harold I Feldman, Myles Wolf, Chronic Renal Insufficiency Cohort (CRIC) Study Group. Fibroblast growth factor 23 and risks of mortality and end-stage renal disease in patients with chronic kidney disease. JAMA. 2011;305(23):2432-9. <a href="https://pubmed.ncbi.nlm.nih.gov/21673295/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1001/jama.2011.826" target="_blank" rel="noopener noreferrer">DOI 10.1001/jama.2011.826</a> · <a href="http://jama.jamanetwork.com/article.aspx?doi=10.1001/jama.2011.826" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Valentin David, Aline Martin, Tamara Isakova, Christina Spaulding, Lixin Qi, Veronica Ramirez, Kimberly B Zumbrennen-Bullough, Chia Chi Sun, Herbert Y Lin, Jodie L Babitt, Myles Wolf. Inflammation and functional iron deficiency regulate fibroblast growth factor 23 production. Kidney Int. 2016;89(1):135-46. <a href="https://pubmed.ncbi.nlm.nih.gov/26535997/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1038/ki.2015.290" target="_blank" rel="noopener noreferrer">DOI 10.1038/ki.2015.290</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253815000289" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Christian Faul, Ansel P Amaral, Behzad Oskouei, Ming-Chang Hu, Alexis Sloan, Tamara Isakova, Orlando M Gutiérrez, Robier Aguillon-Prada, Joy Lincoln, Joshua M Hare, Peter Mundel, Azorides Morales, Julia Scialla, Michael Fischer, Elsayed Z Soliman, Jing Chen, Alan S Go, Sylvia E Rosas, Lisa Nessel, Raymond R Townsend, Harold I Feldman, Martin St John Sutton, Akinlolu Ojo, Crystal Gadegbeku, Giovana Seno Di Marco, Stefan Reuter, Dominik Kentrup, Klaus Tiemann, Marcus Brand, Joseph A Hill, Orson W Moe, Makoto Kuro-O, John W Kusek, Martin G Keane, Myles Wolf. FGF23 induces left ventricular hypertrophy. J Clin Invest. 2011;121(11):4393-408. <a href="https://pubmed.ncbi.nlm.nih.gov/21985788/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1172/JCI46122" target="_blank" rel="noopener noreferrer">DOI 10.1172/JCI46122</a> · <a href="https://www.jci.org/articles/view/46122" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD-MBD Update Work Group. KDIGO 2017 Clinical Practice Guideline Update for the Diagnosis, Evaluation, Prevention, and Treatment of Chronic Kidney Disease-Mineral and Bone Disorder (CKD-MBD). Kidney Int Suppl (2011). 2017;7(1):1-59. <a href="https://pubmed.ncbi.nlm.nih.gov/30675420/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kisu.2017.04.001" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kisu.2017.04.001</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2157171617300011" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'fgf23-nekanonicka-regulacia-chronicka-choroba-obliciek',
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
