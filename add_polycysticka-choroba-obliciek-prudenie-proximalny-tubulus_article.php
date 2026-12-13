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
    'title' => 'Ako reaguje epitel proximálneho tubulu na prúdenie tekutiny pri polycystickej chorobe obličiek',
    'slug' => 'polycysticka-choroba-obliciek-prudenie-proximalny-tubulus',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'V modeli proximálneho tubulu na čipe sa pri prúdení tekutiny líšila odpoveď primárnych cílií, vnútrobunková signalizácia aj transport chloridov. Výsledok pochádza z porovnania dvoch bunkových línií.',
    'content' => <<<'HTML'
<p>Pri autozómovo dominantnej polycystickej chorobe obličiek (ADPKD, autosomal dominant polycystic kidney disease) možno skúmať rast už vytvorenej cysty alebo sa vrátiť o krok späť a sledovať správanie tubulového epitelu ešte predtým, ako vznikne uzavretá dutina. V druhom prípade treba vedieť, čo sa s bunkami deje, keď po ich povrchu prúdi tekutina. V statickej kultúre sa táto otázka skúma ťažko. [1]</p>
<p>Cheng Ma a spolupracovníci porovnali epitelové bunky odvodené od pacienta s ADPKD s bunkami kontrolnej línie. Pri prúdení tekutiny sa v kontrolnej línii zvýšil podiel buniek s primárnou cíliou a prechodne sa zvýšila vnútrobunková koncentrácia vápnika. V línii od pacienta boli obe odpovede oslabené. V tom istom modeli autori pozorovali aj väčšiu proliferáciu buniek a zvýšený transport chloridov. Tieto zistenia sa týkajú dvoch konkrétnych bunkových línií. [1]</p>
<figure><img src="img/polycysticka-choroba-obliciek-prudenie-proximalny-tubulus.webp" alt="Priehľadný mikrofluidný čip s kanálikom, v ktorom tekutina obmýva vrstvu epitelových buniek." width="1600" height="1000" loading="lazy"></figure>
<h2>Organoid a čip zachytávajú rozdielne vlastnosti epitelu</h2>
<p>V organoide sa bunky priestorovo usporiadajú do štruktúr, na ktorých možno pozorovať zväčšovanie dutín. Pri spontánne nízkom výskyte cýst sa však ťažko odlišuje, či skúmaný zásah zmenil náchylnosť epitelu na tvorbu cysty alebo iba urýchlil zväčšovanie už vzniknutej dutiny. Ďalšou ťažkosťou je presné určenie, ktorá plocha bunky bola vystavená prúdeniu tekutiny a ako dlho. [1]</p>
<p>Autori preto využili aj druhý systém. Z indukovaných pluripotentných kmeňových buniek získali obličkové organoidy a z nich populáciu buniek s vlastnosťami epitelu proximálneho tubulu. Na čipe mohli oddelene sledovať, ako sa epitel správa pri prúdení na apikálnej strane a pri prívode tekutiny z bazálnej strany. Na apikálny povrch pritom pôsobí šmykové napätie. V obličke ide o stranu privrátenú k lúmenu tubulu. [1]</p>
<p>V názve správy o pokuse sa hovorí o napodobnení toku moču. Na čipe však nevznikal glomerulový filtrát a neprebiehali na ňom všetky deje, ktoré určujú zloženie definitívneho moču. Výskumníci mohli meniť podmienky obmývania bunkovej vrstvy a pozorovať jej odpoveď. Práve obmedzenie modelu na časť tubulu im umožnilo presnejšie skúmať konkrétny podnet. [1]</p>
<h2>Primárna cília a vápniková odpoveď</h2>
<p>Primárna cília vystupuje z apikálneho povrchu bunky do priestoru, ktorým prúdi tekutina. Pri hodnotení fotografií epitelu treba rozlišovať, koľko buniek má viditeľnú cíliu, aký je jej tvar a ako bunka odpovedá na zmenu prúdenia. Ani morfologicky zachovaná cília nemusí byť zárukou rovnakej funkčnej odpovede. Autori preto spojili hodnotenie cílií s meraním prechodných zmien vnútrobunkového vápnika. [1]</p>
<p>V kontrolnom epiteli sa po vystavení prúdeniu objavila zreteľná vápniková odpoveď. V epiteli odvodenom od pacienta bola slabšia. Tento výsledok vypovedá o dynamike odpovede na určitý podnet. Nedá sa z neho odvodiť, že v bunke je za všetkých okolností málo vápnika. Už vôbec nesúvisí s hodnotením kalciémie u pacienta s ADPKD. [1]</p>
<p>Súbežný nález odlišnej morfológie cílií a zmenenej vápnikovej signalizácie je v súlade s predstavou narušeného vnímania mechanického podnetu. Porovnanie však samo osebe neurčuje poradie dejov. Zmena cílií môže odpoveď ovplyvňovať, prípadne sú obe odchýlky prejavom širšej zmeny vlastností epitelu. Na rozlíšenie týchto možností by bolo potrebné preukázať, že úprava jednej konkrétnej poruchy obnoví druhú funkciu pri inak rovnakých podmienkach. [1]</p>
<h2>Prečo sledovali aj transport chloridov</h2>
<p>Zväčšovanie cysty má prinajmenšom dve navzájom súvisiace zložky. Pribúdajú bunky vystielajúce dutinu a v jej lúmene sa hromadí tekutina. Samotné meranie plochy cysty nerozlíši príspevok oboch procesov. Preto mala v práci osobitné miesto signalizácia sprostredkovaná cyklickým adenozínmonofosfátom (cAMP), proliferácia a transport chloridov cez epitel. [1]</p>
<p>Pri prúdení sa obsah cAMP zvýšil v oboch líniách. V línii od pacienta bol rozdiel oproti statickým podmienkam štatisticky významný. Pri čítaní výsledku záleží na tom, ktoré porovnanie máme na mysli. Rozdiel medzi statickou kultúrou a kultúrou s prúdením v jednej línii ešte nevyjadruje veľkosť rozdielu medzi oboma líniami pri rovnakom prúdení. Na potvrdenie rozdielnej odpovede na podnet treba porovnať veľkosť zmeny medzi líniami. [1]</p>
<p>V organoidoch sledovali aj účinok zásahu do chloridového transportu. Po stimulácii forskolínom sa zväčšila plocha cýst. Pri následnej inhibícii chloridového kanála CFTR (cystic fibrosis transmembrane conductance regulator) sa zväčšovanie plochy cýst a veľkosti buniek zmiernilo. Pokus podporuje účasť chloridového transportu na tomto prejave v danom modeli. Jeho výsledok závisí aj od toho, že cystické zmeny výskumníci vyvolali farmakologickou stimuláciou. [1]</p>
<p>Na čipe sa dal transport skúmať oddelene od veľkosti dutiny. V organoide sa zasa dala pozorovať zmena samotnej dutiny. Súlad výsledkov posilňuje biologickú vierohodnosť navrhnutého vysvetlenia. Neumožňuje však zmerať, aký podiel na raste cysty v obličke pacienta má zvýšená sekrécia tekutiny oproti proliferácii epitelu. [1]</p>
<h2>Koľko nezávislých pozorovaní štúdia priniesla</h2>
<p>Pri analýze expresie génov aj pri meraní cAMP autori uvádzajú po tri nezávislé zariadenia v skupine. Pri meraní cAMP spriemerovali dve technické merania z jedného zariadenia. Získali tak jednu hodnotu za daný čip. Tento postup bráni tomu, aby sa opakované meranie tej istej vzorky započítalo ako samostatný biologický pokus. [1]</p>
<p>Na inej úrovni však zostáva podstatné obmedzenie. Všetky čipy s ADPKD reprezentovali jedinú líniu odvodenú od jedného pacienta s heterozygotným variantom. Kontrolná línia mala odlišné genetické pozadie. Ak na viacerých čipoch opakovane zistíme ten istý rozdiel, potvrdzujeme reprodukovateľnosť pozorovania pri týchto dvoch líniách. Nevieme, či by sme našli rovnaký rozdiel medzi bunkami iných pacientov a iných kontrol. [1]</p>
<p>Ešte presnejšiu otázku by umožnila kontrolná línia s rovnakým genetickým pozadím, v ktorej by sa líšil iba skúmaný variant. Bez takéhoto porovnania sa účinok variantu nedá spoľahlivo oddeliť od ostatných rozdielov medzi líniami. Tento problém nevyrieši ani súlad výsledkov analýzy génovej expresie, merania bielkovín a funkčných skúšok. Všetky vychádzajú z rovnakého biologického materiálu. [1]</p>
<h2>Kde sa končí podobnosť s obličkou pacienta</h2>
<p>Epitel na čipe bol usporiadaný v ploche. Chýbal uzavretý lúmen, zakrivenie tubulu aj vlastná cievna zložka. Nemožno preto predpokladať, že tlak a pohyb tekutiny sa v ňom menia rovnako ako v rozširujúcom sa tubule alebo v cyste oddelenej od zvyšku nefrónu. Aj význam apikálneho prúdenia sa môže líšiť podľa toho, či je dutina ešte spojená s tubulom. [1]</p>
<p>Výber proximálneho tubulu má ďalší dôsledok. Pozorované správanie epitelu nemožno automaticky pripísať všetkým úsekom nefrónu. Ak by sa na čipe skúšala látka ovplyvňujúca prenos signálu alebo sekréciu chloridov, bolo by potrebné určiť, v ktorom type buniek sa účinok prejavil, za akých podmienok a či sa zopakoval v ďalších líniách. Až potom by bolo možné skúmať vzťah k priebehu choroby u ľudí. [1]</p>
<p>V ambulancii má nefrológ pred sebou inú úlohu. Potrebuje odhadnúť budúci pokles funkcie obličiek a čas do ich zlyhania. Medzinárodná iniciatíva Kidney Disease: Improving Global Outcomes (KDIGO) v odporúčaniach pre ADPKD z roku 2025 na tento účel odporúča zobrazovaciu klasifikáciu podľa Mayo Clinic. V práci s čipom sa nesledovalo, či intenzita vápnikovej odpovede alebo veľkosť chloridového transportu súvisí so zobrazovacou triedou či s rýchlosťou poklesu glomerulovej filtrácie. [1, 2]</p>
<p>Význam modelu je zatiaľ v tom, že umožňuje sledovať epitel počas zmeny podmienok na jeho povrchu. Pri statickom hodnotení už vytvorenej cysty by oslabená bezprostredná odpoveď na prúdenie mohla zostať nepovšimnutá. Pre výskum je to dobre vymedzený a merateľný jav. Jeho prognostickú hodnotu pre jednotlivého pacienta zatiaľ nepoznáme. [1]</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><small><em>Cheng Ma, Ramin Banan Sadeghian, Kazuya Fujimoto, Toshikazu Araoka, Ryuji Yokokawa. Patient iPSC-derived proximal tubule-on-a-chip model captures flow-responsive epithelial phenotypes associated with ADPKD. Commun Biol. 2026;9(1):1631. <a href="https://doi.org/10.1038/s42003-026-11333-2" target="_blank" rel="noopener noreferrer">DOI 10.1038/s42003-026-11333-2</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43167288/" target="_blank" rel="noopener noreferrer">PubMed 43167288</a> · <a href="https://www.nature.com/articles/s42003-026-11333-2" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) ADPKD Work Group (Olivier Devuyst, Curie Ahn, Thijs R.M. Barten, Godela Brosnahan, Melissa A. Cadnapaphornchai, Arlene B. Chapman, Emilie Cornec-Le Gall, Joost P.H. Drenth, Ron T. Gansevoort, Peter C. Harris, Tess Harris, Shigeo Horie, Max C. Liebau, Michele Liew, Andrew J. Mallett, Changlin Mei, Djalila Mekahli, Dwight Odland, Albert C.M. Ong, Luiz F. Onuchic, York P-C Pei, Ronald D. Perrone, Gopala K. Rangan, Brian Rayner, Roser Torra, Reem Mustafa, Vicente E. Torres). KDIGO 2025 Clinical Practice Guideline for the Evaluation, Management, and Treatment of Autosomal Dominant Polycystic Kidney Disease (ADPKD). Kidney Int. 2025;107(2S):S1-S239. <a href="https://doi.org/10.1016/j.kint.2024.07.009" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2024.07.009</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39848759/" target="_blank" rel="noopener noreferrer">PubMed 39848759</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253824004794" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_polycysticka-choroba-obliciek-prudenie-proximalny-tubulus_article',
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
