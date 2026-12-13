<?php

if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

$articles = [[
    'title' => 'Metylglyoxal a starnutie filtračnej bariéry v modeli nefrocytov drozofily',
    'slug' => 'metylglyoxal-starnutie-filtracna-bariera-nefrocyty',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'V nefrocytoch drozofily sa po pôsobení metylglyoxalu objavili zmeny podobné starnutiu. Ktoré z nich súviseli s poruchou filtrácie a akú oporu má táto hypotéza u ľudí s diabetom?',
    'content' => <<<'HTML'
<p>V nefrocytoch starších drozofíl aj v nefrocytoch mušiek vystavených metylglyoxalu sa zhoršila schopnosť prijímať značenú látku. V oboch prípadoch sa zistilo viac reaktívnych foriem kyslíka a menej bielkoviny Jub, ktorá sa podieľa na udržiavaní štruktúry filtračných štrbín. Keď vedci zvýšili expresiu génu pre túto bielkovinu, podarilo sa im poruche vyvolanej metylglyoxalom predísť. [1]</p>
<p>Na práci je zaujímavé, že autori nezostali pri opise podobnosti medzi pôsobením jedného metabolitu a starnutím. Skúmali aj to, či ovplyvnením konkrétneho deja možno zmeniť funkčný výsledok. Pred posúdením významu pokusu pre nefrológiu si však treba ujasniť, čo v tomto modeli znamená filtrácia. [1, 2]</p>
<figure><img src="img/metylglyoxal-starnutie-filtracna-bariera-nefrocyty.webp" alt="Zväčšená drozofila s červenými očami a priehľadnými krídlami, modelový organizmus na výskum filtračnej bariéry." width="1600" height="1000" loading="lazy"></figure>
<h2>Čo má nefrocyt spoločné s podocytom</h2>
<p>Nefrocyty drozofily majú na povrchu vchlípeniny bunkovej membrány. V ich ústí sa nachádza jemná štruktúra premosťujúca filtračnú štrbinu. Niektoré bielkoviny tejto štruktúry majú svoje náprotivky v štrbinovej membráne medzi výbežkami podocytov cicavcov. Práve táto príbuznosť umožňuje na drozofile sledovať, ako sa zmena zastúpenia alebo usporiadania určitej bielkoviny prejaví na vlastnostiach bariéry. [1, 2]</p>
<p>Na úrovni celého orgánu sa podobnosť končí oveľa skôr. V pokuse s drozofilou sa nestanovuje klírens látky z plazmy a nesleduje sa tvorba ultrafiltrátu v ľudskom glomerule. Do výsledku vstupuje priechod značenej látky cez štruktúry na povrchu nefrocytu aj následné prijatie látky bunkou. Intenzitu fluorescencie v nefrocyte preto nemožno prepočítať na glomerulovú filtráciu ani ju vyjadriť ako stratu určitej časti funkcie obličiek. [1, 2]</p>
<p>Odlišný je aj smer, v ktorom čítame výsledok. Pri albuminúrii nás zaujíma, aké množstvo albumínu sa objaví v definitívnom moči. Pri skúške so značeným dextránom sa hodnotí, koľko značenej látky sa zachytí v bunke. Slabší signál v nefrocyte teda nemožno priamo stotožniť s menším ani väčším únikom albumínu do moču človeka. [1, 2]</p>
<h2>Ako autori porovnávali dve príčiny podobného nálezu</h2>
<p>V jednej časti práce porovnali týždenné a trojtýždňové drozofily. V nefrocytoch starších mušiek sa po vyšetrení fluorescenčne značeným dextránom zistil slabší signál. V ďalšej časti skúmali, ktoré z prejavov pozorovaných u starších jedincov sa objavia po expozícii metylglyoxalu. Popri poruche funkcie nefrocytov zaznamenali aj zmeny hmotnosti, pohybovej aktivity a dĺžky života. [1]</p>
<p>Metylglyoxal je reaktívny metabolit, ktorý vzniká aj pri metabolizme glukózy. U človeka s diabetom možno merať jeho koncentráciu a hľadať súvislosť s albuminúriou alebo s vývojom funkcie obličiek. V experimentálnom modeli sa dá ísť ďalej a meniť expozíciu, sledovať odpoveď bunky a zasiahnuť do predpokladaného mechanizmu. Ani takýto pokus však neurčí, aká časť zmien pri prirodzenom starnutí je dôsledkom pôsobenia metylglyoxalu. [1, 3]</p>
<p>Rozdiel medzi týždennou a trojtýždňovou muškou predstavuje v práci porovnanie vekových skupín jedného druhu. Hľadať k týmto časovým údajom zodpovedajúci vek človeka by nedávalo zmysel. Pre prenos výsledku je oveľa podstatnejšia otázka, do akej miery sa zachovali funkcie bielkovín, ktoré výskumníci v pokuse ovplyvnili. [1, 2]</p>
<h2>Oxidačný stres a jadrové receptory</h2>
<p>Autori našli pri oboch skúmaných stavoch zmeny v signalizácii jadrových receptorov. V práci používajú označenia LXR (liver X receptor) a RXR (retinoid X receptor) podľa zodpovedajúcich receptorov cicavcov. Pri drozofile skúmali príbuzné bielkoviny, ekdyzónový receptor a jeho partnera Ultraspiracle. Pri prenose výsledkov do klinickej literatúry je užitočné ponechať pri názvoch receptorov aj údaj o organizme, na ktorom sa pokus uskutočnil. [1]</p>
<p>V nefrocytoch starších mušiek aj po pôsobení metylglyoxalu sa zvýšila tvorba reaktívnych foriem kyslíka. Pri tlmení uvedenej signalizácie aj po antioxidačných zásahoch sa funkčný nález zlepšil. Na rozdiel od samotného súbežného výskytu dvoch odchýlok tieto pokusy podporujú účasť skúmaných dejov na poruche funkcie nefrocytu. Rozsah účinku u človeka z nich odhadnúť nemožno. [1]</p>
<p>Vysvetlenie založené iba na oxidačnom strese by však nechávalo otvorenú otázku, prečo sa zmenila práve štruktúra filtračných štrbín. K nej sa autori priblížili sledovaním bielkoviny Jub. [1]</p>
<h2>Čo ukázala zmena množstva bielkoviny Jub</h2>
<p>Bielkovina Jub je náprotivkom bielkoviny Ajuba, ktorá sa podieľa na organizácii cytoskeletu. V nefrocyte ovplyvňuje rozloženie bielkoviny zodpovedajúcej nefrínu. Pre filtračnú bariéru je podstatné aj to, kde sa jej jednotlivé zložky nachádzajú a či vytvárajú súvislé usporiadanie na povrchu bunky. Zmena množstva jednej regulačnej bielkoviny sa preto môže prejaviť inak, ako by sme usudzovali zo samotnej prítomnosti nefrínu. [1, 2]</p>
<p>Pri vyššom veku aj pri expozícii metylglyoxalu množstvo Jub kleslo. Zvýšenie expresie príslušného génu zlepšilo usporiadanie štrbinovej membrány a zabránilo funkčnému poklesu vyvolanému metylglyoxalom. V tom istom modeli sa teda podarilo ovplyvniť morfologický aj funkčný nález. To podporuje význam Jub pre zachovanie bariéry za skúmaných podmienok. [1]</p>
<p>Dosah tohto výsledku treba formulovať presne. Ochrana pred experimentálne vyvolanou poruchou ešte nedokazuje, že obnovením množstva bielkoviny možno zvrátiť už rozvinuté poškodenie ľudského glomerulu. Rovnako nemožno predpokladať, že všetky zmeny pozorované pri starnutí musia prebiehať v jedinom slede od metylglyoxalu cez jadrové receptory až po štrbinovú membránu. Pokusy dokladajú spoločné mechanizmy, nie ich výlučnosť. [1]</p>
<h2>Ktorá časť hypotézy má oporu u ľudí</h2>
<p>V dánskej časti štúdie ADDITION-Europe sa vzťah metylglyoxalu k funkcii obličiek skúmal u 1 481 ľudí s diabetom 2. typu zachyteným pri skríningu. Vedci použili vzorky séra zo začiatku sledovania a z následnej kontroly. Na začiatku bola dvojnásobná koncentrácia metylglyoxalu spojená s o 12 % vyšším pomerom albumínu ku kreatinínu v moči. Počas šiestich rokov súvisel väčší vzostup koncentrácie metylglyoxalu s nepriaznivejšou zmenou odhadovanej glomerulovej filtrácie. [3]</p>
<p>Prvý výsledok opisuje prierezový vzťah. Neurčuje, ktorá odchýlka sa objavila skôr. Druhý výsledok zohľadňuje časový vývoj, ale porovnáva zmeny oboch veličín v rovnakom období. Ani z tohto usporiadania nevyplýva, že zmena koncentrácie metabolitu predchádzala poklesu filtrácie. Navyše sa u účastníkov nehodnotilo usporiadanie bielkovín štrbinovej membrány spôsobom, ktorý by umožnil priamo overiť dej pozorovaný u drozofily. [1, 3]</p>
<p>Z klinického hľadiska tak zostávajú dve samostatné otázky. Prvou je, či by koncentrácia metylglyoxalu spresnila prognózu nad rámec údajov, ktoré už máme z vyšetrenia albuminúrie a filtrácie. Druhou je, či by jej cielené zníženie spomalilo pokles funkcie obličiek. Aj keby sa preukázala pridaná prognostická hodnota merania, účinnosť zásahu by bolo potrebné preskúmať osobitne. [3]</p>
<p>Výsledok práce s nefrocytmi je presvedčivý tam, kde možno sledovať odpoveď tej istej bunkovej štruktúry na rôzne podnety. Pre klinickú nefrológiu je zatiaľ najcennejšia overiteľná hypotéza o vzťahu metabolického stresu k usporiadaniu filtračnej bariéry. Na zavedenie merania metylglyoxalu do bežného sledovania pacientov ani na antioxidačnú liečbu zameranú na tento mechanizmus uvedené práce neposkytujú klinický dôkaz. [1, 2, 3]</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><small><em>Lie Cheng, Wan-Ju Yeh, Fan-Chi Chang, Hong-Wen Tang, Chih-Chiang Chan, Shuei-Liong Lin, Shu-Yi Huang. Methylglyoxal engages aging-associated mechanisms to cause filtration impairment in nephrocytes. NPJ Aging. 2026;12(1):150. <a href="https://doi.org/10.1038/s41514-026-00369-7" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41514-026-00369-7</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42243135/" target="_blank" rel="noopener noreferrer">PubMed 42243135</a> · <a href="https://www.nature.com/articles/s41514-026-00369-7" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Martin Helmstädter, Tobias B Huber, Tobias Hermle. Using the Drosophila Nephrocyte to Model Podocyte Function and Disease. Front Pediatr. 2017;5:262. <a href="https://doi.org/10.3389/fped.2017.00262" target="_blank" rel="noopener noreferrer">DOI 10.3389/fped.2017.00262</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/29270398/" target="_blank" rel="noopener noreferrer">PubMed 29270398</a> · <a href="https://www.frontiersin.org/journals/pediatrics/articles/10.3389/fped.2017.00262/full" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>T M Jensen, D Vistisen, T Fleming, P P Nawroth, P Rossing, M E Jørgensen, T Lauritzen, A Sandbaek, D R Witte. Methylglyoxal is associated with changes in kidney function among individuals with screen-detected Type 2 diabetes mellitus. Diabet Med. 2016;33(12):1625-1631. <a href="https://doi.org/10.1111/dme.13201" target="_blank" rel="noopener noreferrer">DOI 10.1111/dme.13201</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/27504739/" target="_blank" rel="noopener noreferrer">PubMed 27504739</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/dme.13201" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_metylglyoxal-starnutie-filtracna-bariera-nefrocyty_article',
]);

$inserted    = $result['inserted'];
$updated     = $result['updated'];
$skipped     = $result['skipped'];
$queuedTotal = $result['queued'];
$errors      = $result['errors'];

$total = count($articles);

if (php_sapi_name() === 'cli') {
    echo "\n";
    echo "======================================================\n";
    echo "Migrácia článku: " . $articles[0]['title'] . "\n";
    echo "======================================================\n";
    echo "Výsledok: $inserted vložených, $updated aktualizovaných z $total článkov.\n";
    echo "Preskočení (bez zmeny):        $skipped\n";
    echo "Zaradených do fronty avíz:     $queuedTotal\n";
    if (!empty($errors)) {
        echo "\nChyby:\n";
        foreach ($errors as $err) {
            echo "  - $err\n";
        }
    }
    echo "======================================================\n\n";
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
