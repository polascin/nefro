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
    'title' => 'Tehotenstvo na dialýze: desať praktických odporúčaní',
    'slug' => 'tehotenstvo-na-dialyze-prakticke-odporucania',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Prehľad zhŕňa starostlivosť o ženu na dialýze od plánovania po šestonedelie. Ťažiskom je intenzifikácia hemodialýzy s cieľom udržať ureu pred dialýzou pod 12,5 mmol/l.',
    'content' => <<<'HTML'
<p>Prehľad v Clinical Kidney Journal zhŕňa do desiatich praktických bodov starostlivosť o ženu na dialýze od plánovania tehotenstva po šestonedelie. Ťažisko je v intenzifikácii hemodialýzy s cieľom udržať koncentráciu urey pred dialýzou pod 12,5 mmol/l, v úprave dialyzačného roztoku a v úzkej spolupráci nefrológa s pôrodníkom. Väčšina odporúčaní stojí na kohortových údajoch a konsenze expertov, nie na randomizovaných štúdiách. [1]</p>
<figure><img src="img/tehotenstvo-na-dialyze-prakticke-odporucania.jpg" width="1600" height="1000" loading="lazy" alt="Prázdne kreslo pri okne s pleteným prehozom a vankúšom."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Východisko</h2>
<p>Prvé živonarodené dieťa matky liečenej hemodialýzou opísali v roku 1971. Odvtedy sa výsledky výrazne zlepšili, riziko však zostáva vysoké. Tehotenstvo na dialýze nesie v porovnaní so všeobecnou populáciou dvoj- až desaťnásobne vyššie riziko včasnej straty tehotenstva, preeklampsie, predčasného pôrodu, rastovej retardácie plodu a prijatia novorodenca na jednotku intenzívnej starostlivosti. [1]</p>
<p>Prehľad írskych a britských autoriek (Ní Catháinová, Bramhamová a spolupracovníčka) uvádza najnovšie údaje: v systematickom prehľade 14 štúdií z rokov 2010 až 2020 s 2754 tehotenstvami na chronickej hemodialýze bol podiel živonarodených detí 71 % a predčasných pôrodov pred 37. týždňom 83 %. Britský register opísal 72 tehotenstiev s 96 % živonarodených detí a mediánom gestačného veku pri pôrode 32 týždňov, kanadská kohorta 48 tehotenstiev s 80 % živonarodených a mediánom 36,2 týždňa. [1] Rozdiely medzi súbormi odrážajú obdobie, výber pacientok aj intenzitu dialýzy.</p>
<h2>Plánovanie a fertilita</h2>
<p>Fertilita s klesajúcou glomerulovou filtráciou klesá, spontánne počatie na dialýze je však možné. Autorky preto zdôrazňujú, aby sa antikoncepcia s ženami v reprodukčnom veku rozoberala pravidelne, nie až pri neplánovanom tehotenstve. Ak sa žena pre tehotenstvo rozhodne, poradenstvo má zahŕňať kontrolu krvného tlaku, revíziu teratogénnych liekov, plán dialýzy, výživu a vysoké dávky kyseliny listovej (5 mg denne). [1]</p>
<p>Spoľahlivý test fertility na dialýze neexistuje. Konferencia KDIGO (Kidney Disease: Improving Global Outcomes) o ženách a zdraví obličiek neodporučila opierať sa o antimülleriánsky hormón, ktorého koncentrácia je pri chronickej chorobe obličiek nižšia aj u žien rovnakého veku. Fertilitu môže zlepšiť intenzívnejšia dialýza, úprava anémie a výživy, pri peritoneálnej dialýze aj prechod na hemodialýzu. Prehľad pripomína, že skríning Downovho syndrómu založený na β-hCG a PAPP-A treba pri zlyhaní obličiek interpretovať opatrne, pretože obe hodnoty môžu byť zvýšené a PAPP-A ovplyvňuje aj heparín. [1]</p>
<h2>Intenzita dialýzy</h2>
<p>Najsilnejší argument za intenzifikáciu pochádza z porovnania torontského programu s americkým registrom. V kanadskej kohorte (22 tehotenstiev) sa narodilo živé dieťa v 86,4 % prípadov, v americkom registri (70 tehotenstiev) v 61,4 %. U žien s už rozvinutým zlyhaním obličiek bol medián trvania tehotenstva 36 a 27 týždňov. Podiel živonarodených detí stúpal s počtom hodín dialýzy: 48 % pri dialýze najviac 20 hodín týždenne a 85 % pri dialýze dlhšej ako 36 hodín týždenne. [2] Ide o porovnanie dvoch rozdielnych súborov z rôznych období, nie o randomizovanú štúdiu.</p>
<p>Systematický prehľad s metaregresiou Piccoliovej a spolupracovníkov (681 tehotenstiev publikovaných v rokoch 2000 až 2014) potvrdil, že predčasný pôrod bol v sériách prípadov mimoriadne častý (83 %). Počet hodín hemodialýzy týždenne súvisel s predčasným pôrodom a s nízkou pôrodnou hmotnosťou vzhľadom na gestačný vek, ktorá úzko súvisela aj s počtom sedení za týždeň. [3]</p>
<p>Prehľad z týchto údajov odvodzuje praktický cieľ: koncentráciu urey pred dialýzou v strede týždňa udržiavať pod 12,5 mmol/l (dusík urey pod 35 mg/dl), pretože vyššie hodnoty mali 88 % senzitivitu pre nepriaznivý výsledok pre plod. Pri zachovanej reziduálnej funkcii alebo pri začiatku dialýzy počas tehotenstva možno intenzitu titrovať podľa reziduálnej funkcie. Kt/V nie je v tehotenstve validovaným ukazovateľom. [1]</p>
<h2>Dialyzačný roztok, objem a výživa</h2>
<div class="table-responsive" role="region" aria-label="Úpravy liečby počas tehotenstva na hemodialýze" tabindex="0"><table>
<thead><tr><th scope="col">Oblasť</th><th scope="col">Postup uvedený v prehľade</th></tr></thead>
<tbody>
<tr><td>Draslík v roztoku</td><td>zvyčajne 3 mEq/l</td></tr>
<tr><td>Vápnik v roztoku</td><td>zvyčajne 1,5 mmol/l</td></tr>
<tr><td>Bikarbonát v roztoku</td><td>od 25 do 30 mmol/l, aby sa predišlo alkalémii</td></tr>
<tr><td>Fosfáty</td><td>pri intenzívnej dialýze často potrebný prídavok fosfátu; viazače fosfátov sa dajú často vysadiť</td></tr>
<tr><td>Suchá hmotnosť</td><td>od druhého trimestra nárast cieľovej hmotnosti približne o 300 až 500 g týždenne, nižšia a pomalšia ultrafiltrácia</td></tr>
<tr><td>Hemoglobín</td><td>cieľ od 100 do 110 g/l, intravenózne železo a erytropoetín, vysoký prah pre transfúziu</td></tr>
</tbody></table></div>
<p>Dôvod opatrnosti pri transfúzii je transplantačný: každá transfúzia zvyšuje riziko alosenzibilizácie a môže zúžiť budúci výber darcu. Diétne obmedzenia „obličkovej diéty“ sa pri intenzívnej dialýze uvoľňujú; ak sú viazače fosfátov potrebné, prehľad uprednostňuje vápnikové a sevelameru sa vyhýba pre teoretické účinky na osifikáciu plodu. Pri peritoneálnej dialýze možno pokračovať, rastúca maternica však obmedzuje objem náplne a postupne býva potrebná doplnková alebo úplná hemodialýza. [1]</p>
<h2>Preeklampsia, antikoagulácia a sledovanie</h2>
<p>Preeklampsia sa u žien na dialýze uvádza v 5 až 20 % tehotenstiev a jej diagnóza je ťažká, pretože hypertenzia a proteinúria sú často prítomné už predtým. Pomer bielkovín a kreatinínu v moči sa na skríning neodporúča. Užitočnejšie sú doplerovské vyšetrenie maternicových artérií, rast plodu a pomer sFLT-1 a PlGF. [1]</p>
<p>Expertný konsenzus odporúča nízku dávku kyseliny acetylsalicylovej (150 mg) od konca prvého trimestra do 36. týždňa. Toto odporúčanie je extrapolované z randomizovaných štúdií, do ktorých ženy na dialýze zaradené neboli. Heparín počas dialýzy je bezpečný; tromboprofylaxiu v dňoch bez dialýzy treba zvážiť individuálne, najmä pri nefrotickej proteinúrii alebo ďalších rizikových faktoroch. [1]</p>
<p>Autorky navrhujú týždenné nefrologické kontroly s hodnotením objemu a tlaku a ultrazvukové sledovanie plodu v terciárnom centre každé dva týždne od približne 24. týždňa a každý týždeň od 34. týždňa. Polyhydramnión môže signalizovať vysokú ureu matky, ktorá stimuluje diurézu plodu, a môže byť dôvodom na ďalšiu intenzifikáciu dialýzy. [1]</p>
<h2>Pôrod a obdobie po pôrode</h2>
<p>Medián gestačného veku pri pôrode sa v štúdiách pohybuje od 25 do 36 týždňov. Najčastejšími dôvodmi skoršieho pôrodu sú hypertenzné ochorenia v tehotenstve, spontánny predčasný pôrod, rastová retardácia plodu a predčasný odtok plodovej vody. Po pôrode sa dialýza vracia k pôvodnému režimu, suchú hmotnosť a tlak však treba prehodnocovať často. Prehľad odporúča antikoncepciu bez estrogénov a rozhovor o ďalších plánoch rodiny. [1]</p>
<h2>Obmedzenia dôkazov</h2>
<ul>
<li>Ide o naratívny prehľad, nie o systematický prehľad ani klinické odporúčanie.</li>
<li>Väčšina číselných cieľov (urea, hemoglobín, zloženie roztoku, prírastok hmotnosti) vychádza z observačných súborov a konsenzu expertov.</li>
<li>Údaje o výsledkoch pochádzajú prevažne z krajín s dobrými zdrojmi; v regiónoch bez prístupu k intenzívnej dialýze sú výsledky horšie.</li>
<li>Porovnanie intenzity dialýzy v kohortách je zaťažené rozdielmi v období, výbere a pôrodníckej starostlivosti.</li>
</ul>
<h2>Klinický význam</h2>
<p>Pre dialyzačné centrum vyplýva z prehľadu niekoľko konkrétnych krokov: pravidelne sa so ženami v reprodukčnom veku rozprávať o antikoncepcii aj o možnosti tehotenstva, pri potvrdenom tehotenstve včas zvýšiť počet hodín dialýzy, upraviť roztok a cieľovú hmotnosť a zapojiť pôrodnícke pracovisko so skúsenosťou s rizikovým tehotenstvom. Ide o súbor postupov, ktoré majú podporu v pozorovaniach, nie o validovaný protokol.</p>
<h2>Záver</h2>
<p>Tehotenstvo na dialýze zostáva rizikové, výsledky sa však v posledných dvoch desaťročiach zlepšili, najmä tam, kde sa dialýza výrazne intenzifikuje. Prehľad prehľadne zhŕňa, čo sa dnes považuje za dobrú prax, od plánovania po šestonedelie. Silu dôkazov treba čítať správne: konsenzus a kohorty, nie randomizované porovnania.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Dearbháil Ní Catháin, Kate Bramham, Mairéad Hamill. Ten tips on how to optimize care for a pregnant woman on dialysis. Clin Kidney J. 2026;19(12):sfag404. <a href="https://pubmed.ncbi.nlm.nih.gov/43142080/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/ckj/sfag404" target="_blank" rel="noopener noreferrer">DOI 10.1093/ckj/sfag404</a> · <a href="https://academic.oup.com/ckj/article/doi/10.1093/ckj/sfag404/9090155" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Michelle A Hladunewich, Susan Hou, Ayodele Odutayo, Tom Cornelis, Andreas Pierratos, Marc Goldstein, Karthik Tennankore, Johannes Keunen, Dini Hui, Christopher T Chan. Intensive hemodialysis associates with improved pregnancy outcomes: a Canadian and United States cohort comparison. J Am Soc Nephrol. 2014;25(5):1103-9. <a href="https://pubmed.ncbi.nlm.nih.gov/24525032/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1681/ASN.2013080825" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.2013080825</a> · <a href="https://www.ovid.com/jnls/jasn/abstract/10.1681/asn.2013080825~intensive-hemodialysis-associates-with-improved-pregnancy?redirectionsource=fulltextview" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Giorgina Barbara Piccoli, Fosca Minelli, Elisabetta Versino, Gianfranca Cabiddu, Rossella Attini, Federica Neve Vigotti, Alessandro Rolfo, Domenica Giuffrida, Nicoletta Colombi, Antonello Pani, Tullia Todros. Pregnancy in dialysis patients in the new millennium: a systematic review and meta-regression analysis correlating dialysis schedules and pregnancy outcomes. Nephrol Dial Transplant. 2016;31(11):1915-1934. <a href="https://pubmed.ncbi.nlm.nih.gov/26614270/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/ndt/gfv395" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfv395</a> · <a href="https://academic.oup.com/ndt/article-lookup/doi/10.1093/ndt/gfv395" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'tehotenstvo-na-dialyze-prakticke-odporucania',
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
