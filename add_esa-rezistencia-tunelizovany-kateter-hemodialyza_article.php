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
    'title' => 'Rezistencia na ESA a tunelizovaný katéter pri hemodialýze',
    'slug' => 'esa-rezistencia-tunelizovany-kateter-hemodialyza',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Turecká štúdia so 151 hemodialyzovanými pacientmi zistila vyšší index rezistencie na ESA pri tunelizovanom katétri než pri fistule. Po širšej úprave asociácia nebola štatisticky významná.',
    'content' => <<<'HTML'
<p>Turecká retrospektívna štúdia so 151 hemodialyzovanými pacientmi zistila vyšší index rezistencie na látky stimulujúce erytropoézu (ESA) u pacientov s tunelizovaným katétrom než u pacientov s arteriovenóznou fistulou. Veľkosť rozdielu bola v rôznych modeloch podobná, štatistickú významnosť si však asociácia po širšej úprave neudržala. Autor sám uzatvára, že typ cievneho prístupu treba chápať ako ukazovateľ zlej odpovede na ESA, nie ako preukázanú príčinu, ktorú by stačilo odstrániť. [1]</p>
<figure><img src="img/esa-rezistencia-tunelizovany-kateter-hemodialyza.jpg" width="1600" height="1000" loading="lazy" alt="Dvojlúmenový tunelizovaný dialyzačný katéter na sterilnej modrej rúšku."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Zlá odpoveď na ESA je v hemodialyzačnej populácii častá a spája sa s horšou prognózou. Index rezistencie na ESA (ERI) sa počíta ako týždenná dávka v jednotkách epoetínu na kilogram hmotnosti delená koncentráciou hemoglobínu. Vyšší index znamená, že na rovnaký hemoglobín treba viac lieku.</p>
<p>Rezistencia nie je u väčšiny pacientov trvalá vlastnosť. Analýza medzinárodných údajov štúdie DOPPS z rokov 2015 až 2018 s 26 656 pacientmi ukázala, že väčšina pacientov sa do štyroch mesiacov presunula do iného kvintilu ERI. Iba 22 % pacientov z najvyššieho kvintilu v ňom zostalo počas celých 12 mesiacov a medián trvania novej epizódy rezistencie bol dva mesiace. V najvyššom kvintile boli častejšie katéter, zvýšený C-reaktívny proteín, nižšia saturácia transferínu, nižší albumín a nedávna hospitalizácia. [2] Katéter sa teda v tomto profile objavuje spolu so zápalom, nedostatkom železa a akútnou chorobou.</p>
<h2>Metodika</h2>
<p>Do multicentrickej retrospektívnej štúdie vstúpilo 151 pacientov na udržiavacej hemodialýze s arteriovenóznou fistulou alebo tunelizovaným katétrom. ERI sa počítal z trojmesačnej priemernej dávky prepočítanej na ekvivalent epoetínu, zo suchej hmotnosti a z hemoglobínu. Pre regresnú analýzu bol logaritmicky transformovaný, takže výsledky sú vyjadrené ako pomer geometrických priemerov (GMR) s 95 % intervalom spoľahlivosti a robustnými štandardnými chybami typu HC3. [1]</p>
<p>Autor postavil tri modely: primárny klinicky zvolený model, rozšírený klinický model a exploračný model, ktorý navyše zahŕňal nedávnu transfúziu. Post hoc analýza citlivosti sa obmedzila na pacientov, ktorí dostávali ESA počas všetkých troch mesiacov. Abstrakt neuvádza úplný zoznam premenných v jednotlivých modeloch, preto ich nerozvádzam. [1]</p>
<h2>Výsledky</h2>
<p>Medián ERI v celom súbore bol 7,66 IU/kg/týždeň na g/dl. U pacientov s katétrom bol vyšší než u pacientov s fistulou (8,9 vs 7,2; p = 0,031). V primárnom modeli bol katéter spojený s približne o štvrtinu vyšším ERI (upravený GMR 1,24; 95 % CI od 1,05 do 1,48; p = 0,013). Po rozšírenej úprave ostal odhad podobný, interval však už zahŕňal jednotku (GMR 1,21; 95 % CI od 0,99 do 1,47; p = 0,064). Po pridaní nedávnej transfúzie bol GMR 1,19 (95 % CI od 0,98 do 1,45; p = 0,074). [1]</p>
<p>V analýze citlivosti s 87 pacientmi, ktorí dostávali ESA nepretržite, bola asociácia vo všetkých modeloch silnejšia (GMR od 1,31 do 1,34; všetky p &lt; 0,01). [1]</p>
<div class="table-responsive" role="region" aria-label="Asociácia katétra s indexom rezistencie na ESA" tabindex="0">
<table>
<thead><tr><th scope="col">Model</th><th scope="col">Upravený GMR (katéter vs fistula)</th><th scope="col">95 % CI</th><th scope="col">p</th></tr></thead>
<tbody>
<tr><th scope="row">Primárny</th><td>1,24</td><td>od 1,05 do 1,48</td><td>0,013</td></tr>
<tr><th scope="row">Rozšírený klinický</th><td>1,21</td><td>od 0,99 do 1,47</td><td>0,064</td></tr>
<tr><th scope="row">S nedávnou transfúziou</th><td>1,19</td><td>od 0,98 do 1,45</td><td>0,074</td></tr>
<tr><th scope="row">Citlivostná analýza (n = 87)</th><td>od 1,31 do 1,34</td><td>neuvedené v abstrakte</td><td>&lt; 0,01</td></tr>
</tbody>
</table>
</div>
<h2>Interpretácia</h2>
<p>Konzistentná veľkosť účinku naprieč modelmi je informatívnejšia než prekročenie alebo neprekročenie hranice 0,05. Odhad sa pohyboval okolo 20 % až 25 % vyššieho ERI a pri nepretržite liečených pacientoch okolo 30 %. Strata štatistickej významnosti v rozšírených modeloch zodpovedá skôr malému súboru s 32 pacientmi s katétrom než zmiznutiu asociácie. Zároveň však neumožňuje tvrdiť, že asociácia je nezávislá od všetkých dôležitých faktorov.</p>
<p>Biologické vysvetlenie je hodnoverné. Katéter je spojený s vyšším rizikom infekcie a s chronickou zápalovou aktiváciou, ktorá cez hepcidín obmedzuje dostupnosť železa pre erytropoézu. Rovnako však platí, že katéter majú častejšie pacienti krehkejší, s vyčerpaným cievnym riečiskom, po nedávnej hospitalizácii alebo s neplánovaným začiatkom dialýzy. Autor správne pomenúva skreslenie indikáciou: dôvod, pre ktorý pacient katéter má, môže sám o sebe zvyšovať rezistenciu na ESA. [1]</p>
<p>Retrospektívny dizajn a trojmesačné priemerovanie navyše nevylučujú opačný smer súvislosti v čase. Pacient po septickej epizóde mohol dostať nový katéter aj vyššiu dávku ESA v rovnakom období.</p>
<h2>Čo to znamená pre prax</h2>
<p>Pri pacientovi s katétrom a vysokým ERI je rozumné hľadať konkrétne a liečiteľné príčiny: skrytú infekciu katétra, zápal, absolútny alebo funkčný nedostatok železa, nedostatočnú dialyzačnú dávku pri zlom prietoku katétrom, hyperparatyreózu a krvné straty. To je štandardný postup pri hyporesponzivite bez ohľadu na prístup. Táto štúdia ho iba upresňuje tým, že katéter pomáha identifikovať pacienta, u ktorého sa takéto hľadanie oplatí.</p>
<p>Z výsledkov nevyplýva, že výmena katétra za fistulu zníži potrebu ESA. Rozhodnutie o cievnom prístupe sa má opierať o celkový plán náhrady funkcie obličiek, ktorý odporúčanie KDOQI z roku 2019 označuje ako individuálny životný plán pacienta, o stav ciev, prognózu a preferencie pacienta. [3] Prípadný vplyv na anémiu je druhotný a z observačných údajov nepreukázaný.</p>
<p>Údaje DOPPS pripomínajú ešte jednu vec: rezistencia sa často sama upraví v priebehu niekoľkých mesiacov. [2] Jednorazovo vysoký ERI teda nemusí znamenať trvalý stav, ktorý by vyžadoval zásadnú zmenu liečby.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Retrospektívny dizajn s 151 pacientmi a iba 32 pacientmi s katétrom.</li>
<li>Pravdepodobné skreslenie indikáciou a reziduálne skreslenie nemeranými faktormi.</li>
<li>Analýza citlivosti bola post hoc a obmedzená na 87 pacientov.</li>
<li>Nie sú k dispozícii klinické výsledky ani údaje o tom, či sa ERI po zmene prístupu menil.</li>
<li>Údaje vychádzajú z abstraktu; plný text a zoznam premenných modelov som nemal k dispozícii.</li>
</ul>
<h2>Záver</h2>
<p>Tunelizovaný katéter bol v malej retrospektívnej štúdii spojený s približne o pätinu až štvrtinu vyšším indexom rezistencie na ESA. Je to užitočný klinický signál na cielené hľadanie zápalu a nedostatku železa, nie dôkaz, že zmena cievneho prístupu sama zlepší odpoveď na liečbu anémie.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Mehmet Mert. Factors Associated With Erythropoiesis-Stimulating Agent Resistance in Hemodialysis Patients: The Role of Vascular Access Type. Hemodial Int. 2026. <a href="https://pubmed.ncbi.nlm.nih.gov/43144709/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1111/hdi.70144" target="_blank" rel="noopener noreferrer">DOI 10.1111/hdi.70144</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/hdi.70144" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>David A Goodkin, Junhui Zhao, Aleix Cases, Masaomi Nangaku, Angelo Karaboyas. Resistance to Erythropoiesis-Stimulating Agents among Patients on Hemodialysis Is Typically Transient. Am J Nephrol. 2022;53(5):333-342. <a href="https://pubmed.ncbi.nlm.nih.gov/35462377/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1159/000523947" target="_blank" rel="noopener noreferrer">DOI 10.1159/000523947</a> · <a href="https://karger.com/article/doi/10.1159/000523947" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Charmaine E Lok, Thomas S Huber, Timmy Lee, Surendra Shenoy, Alexander S Yevzlin, Kenneth Abreo, Michael Allon, Arif Asif, Brad C Astor, Marc H Glickman, Janet Graham, Louise M Moist, Dheeraj K Rajan, Cynthia Roberts, Tushar J Vachharajani, Rudolph P Valentini, National Kidney Foundation. KDOQI Clinical Practice Guideline for Vascular Access: 2019 Update. Am J Kidney Dis. 2020;75(4 Suppl 2):S1-S164. <a href="https://pubmed.ncbi.nlm.nih.gov/32778223/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1053/j.ajkd.2019.12.001" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2019.12.001</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638619311370" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'esa-rezistencia-tunelizovany-kateter-hemodialyza',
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
