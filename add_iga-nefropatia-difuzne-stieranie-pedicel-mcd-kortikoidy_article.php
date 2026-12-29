<?php

// Odborný článok: iga-nefropatia-difuzne-stieranie-pedicel-mcd-kortikoidy
// Ochrana – len admin alebo CLI
if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

// ── Dáta článku ───────────────────────────────────────────────────────────────

$articles = [];

$articles[] = [
    'title'        => 'Difúzne stieranie pediciel pri IgA nefropatii: dva nálezy, dva odlišné prístupy',
    'slug'         => 'iga-nefropatia-difuzne-stieranie-pedicel-mcd-kortikoidy',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'V čínskej kohorte 358 pacientov s difúznym stieraním pediciel dosiahlo kompletnú remisiu 72 % pacientov s obrazom choroby minimálnych zmien, no len 28 % ostatných. V druhej skupine bola účinnejšia kombinovaná imunosupresia.',
    'content'      => <<<'HTML'
<p>Nález difúzneho stierania pediciel podocytov pri IgA nefropatii (IgAN) stavia nefrológa pred praktickú otázku. Ide o IgAN s ťažkou proteinúriou, pri ktorej majú imunosupresíva neistý prínos? Alebo o podocytopatiu podobnú chorobe minimálnych zmien (MCD), ktorá dobre reaguje na kortikoidy? Čínska multicentrická retrospektívna štúdia tieto dve možnosti porovnala u 358 pacientov [1].</p>
<p>Rozdiel vo výsledkoch bol veľký. Odporúčania KDIGO 2025 pritom hovoria rovnakým smerom: nález s IgA v mezangiu, ktorý inak zodpovedá MCD, sa má liečiť podľa kapitoly o MCD [2]. Prácu sme posudzovali podľa abstraktu, odporúčanie podľa plného znenia.</p>
<figure>
<a href="img/iga-nefropatia-difuzne-stieranie-pedicel-mcd-kortikoidy.webp" rel="noopener noreferrer" target="_blank"><img src="img/iga-nefropatia-difuzne-stieranie-pedicel-mcd-kortikoidy.webp" alt="Elektrónmikroskopický pohľad na glomerulovú kapiláru s podocytom, ktorého pediculy na jednej strane splývajú do súvislej vrstvy" width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna: difúzne stieranie pediciel podocytu. Schematické znázornenie, nie snímka konkrétneho pacienta.</figcaption>
</figure>
<h2>Čo stieranie pediciel znamená</h2>
<p>Pediculy sú výbežky podocytu, ktoré sa vzájomne preplietajú a medzi sebou nechávajú štrbiny prekryté membránou. Pri poškodení podocyt výbežky zatiahne a súvislá vrstva cytoplazmy prekryje povrch kapiláry. Vo vzorke to vyzerá ako stratená štruktúra. Pri MCD je tento nález difúzny a je jediným nálezom na elektrónovej mikroskopii. Pri IgAN býva segmentálny, u časti pacientov však zaberá takmer všetky kapilárne kľučky.</p>
<p>Vzťah k proteinúrii nie je priamočiary. Morfometrická práca zistila, že šírka pedicel bola pri neliečenej MCD 1 600 nm, pri IgAN 800 nm a v kontrolných obličkách 580 nm, pričom proteinúria sa medzi skupinami významne nelíšila [3]. Iné práce naopak súvislosť pozorovali [4], [5]. Prahová hodnota, pri ktorej je stieranie „difúzne“, sa medzi štúdiami líši, čo časť rozporov vysvetľuje.</p>
<h2>Ako štúdia postupovala</h2>
<p>Z 1 528 biopsií s primárnou IgAN z rokov 2021 až 2023 vybrali autori 358 pacientov so stieraním pedicel aspoň v 80 % kapilárnych kľučiek. Podľa nálezu v svetelnom mikroskope ich rozdelili na skupinu s obrazom MCD (112 pacientov) a bez neho (246 pacientov). Dvojstupňové párovanie podľa sklonu k liečbe vyrovnalo východiskové rozdiely medzi skupinami aj medzi dvoma liečebnými postupmi: samotným kortikoidom a kortikoidom s ďalším imunosupresívom. Sledovanými ukazovateľmi boli kompletná a celková remisia proteinúrie do 12 mesiacov [1].</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Remisia proteinúrie do 12 mesiacov podľa fenotypu" tabindex="0">
<table>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">Obraz MCD</th><th scope="col">Bez obrazu MCD</th></tr></thead>
<tbody>
<tr><th scope="row">Kompletná remisia</th><td>72 %</td><td>28 %</td></tr>
<tr><th scope="row">Celková remisia</th><td>96 %</td><td>87 %</td></tr>
<tr><th scope="row">Prínos pridania ďalšieho imunosupresíva</th><td>bez zreteľného prínosu</td><td>približne dvojnásobná kumulatívna pravdepodobnosť remisie</td></tr>
</tbody>
</table>
</div>
<p>Pacienti s obrazom MCD mali viac nefrotických prejavov, ale lepšie zachovanú filtráciu. Pacienti bez neho mali výraznejšie ukladanie IgA a C3 a vyššie skóre aktivity aj chronicity podľa oxfordskej klasifikácie. Nežiaduce udalosti boli zriedkavé a medzi skupinami podobné. V podskupinovej analýze sa väčší prínos kombinovanej liečby naznačil pri subnefrotickej proteinúrii a pri tubulitíde [1].</p>
<p>Podskupinová analýza je explorujúca a nie je dôkazom interakcie. Výsledky sa opierajú o remisiu proteinúrie do jedného roka, nie o zachovanie filtrácie o päť rokov. Dve z možných skreslení retrospektívna práca neodstráni ani párovaním: výber liečby závisel od rozhodnutia lekára a podiel pacientov s obrazom MCD (31 % zo súboru s difúznym stieraním) odráža zvyklosti biopsie na čínskych pracoviskách.</p>
<h2>Prečo je rozdiel biologicky pochopiteľný</h2>
<p>Pri obraze MCD je mezangiálne ukladanie IgA skôr sprievodným nálezom a proteinúriu spôsobuje podocytopatia, ktorá na kortikoidy reaguje rýchlo. Bez obrazu MCD ide o imunokomplexové ochorenie s aktívnymi aj chronickými zmenami, pri ktorom je úplná remisia menej pravdepodobná.</p>
<p>Rovnako to vidia odporúčania KDIGO 2025. Nález s IgA v mezangiu, ktorý inak zodpovedá MCD, sa má liečiť podľa kapitoly o MCD odporúčaní pre glomerulové choroby z roku 2021. Naopak nefrotický syndróm so súčasnými znakmi mezangioproliferatívnej glomerulonefritídy sa má viesť ako IgAN s rizikom progresie. Samotná proteinúria v nefrotickom pásme bez nefrotického syndrómu zvyčajne odráža pridruženú sekundárnu fokálnu segmentálnu glomerulosklerózu alebo rozsiahlu sklerózu a fibrózu [2].</p>
<p>Hranica medzi oboma situáciami nie je ostrá a KDIGO otvorene uvádza, že nie je jasné, či ide o osobitný podocytopatický variant IgAN alebo o súbeh MCD a IgAN u jedného pacienta. Pre liečbu je však rozhodujúce práve rozdelenie podľa svetelnej mikroskopie.</p>
<h2>Čo podocyt robí a prečo jeho poškodenie vidno</h2>
<p>Podocyt je vysoko špecializovaná bunka, ktorá obopína glomerulovú kapiláru a svojimi výbežkami vytvára poslednú vrstvu filtračnej bariéry. Medzi susednými pediculami je štrbinová membrána, ktorej bielkoviny, najmä nefrín a podocín, bránia prestupu albumínu. Podocyt je zároveň bunkou s obmedzenou schopnosťou delenia, preto jeho strata znamená trvalý úbytok.</p>
<p>Stieranie pediciel je nešpecifická reakcia na poškodenie. Objavuje sa pri chorobe minimálnych zmien, pri fokálnej segmentálnej glomeruloskleróze, membranóznej nefropatii aj pri IgAN. Práve preto nestačí na stanovenie diagnózy a treba ho hodnotiť spolu so svetelnou mikroskopiou a imunofluorescenciou.</p>
<p>Pri chorobe minimálnych zmien sa predpokladá rozpustný činiteľ pôsobiaci na podocyt, ktorý po liečbe kortikoidom ustúpi, a funkcia bariéry sa obnoví. Pri IgAN vzniká poškodenie nepriamo: imunokomplexy v mezangiu spúšťajú zápal a uvoľňovanie mediátorov, ktoré podocyt poškodzujú spolu s tlakovým preťažením glomerulu. Rýchla a úplná remisia je preto menej pravdepodobná.</p>
<h2>Čo to znamená pre popis bioptického nálezu</h2>
<p>Zo štúdie vyplýva praktická požiadavka na spoluprácu s patológom. Nález by mal odpovedať na tri otázky:</p>
<ol>
<li>Aký podiel kapilárnych kľučiek má stierané pediculy?</li>
<li>Sú v svetelnom mikroskope prítomné mezangiálna hypercelularita, endokapilárna hypercelularita, segmentálna skleróza, tubulointersticiálna fibróza a polmesiace, teda skóre MEST-C?</li>
<li>Zodpovedá celkový obraz MCD, alebo ide o IgAN s nálezmi aktivity a chronicity?</li>
</ol>
<p>Ak správa uvádza iba „IgA nefropatia s difúznym stieraním pedicel“, chýba práve to, čo mení liečebné rozhodnutie. Dôležitý je aj klinický kontext: nefrotický syndróm s edémami a hypoalbuminémiou má iný význam ako proteinúria v nefrotickom pásme bez nich.</p>
<h2>Čo zo štúdie nevyplýva</h2>
<p>Nevyplýva z nej, že pacienti bez obrazu MCD majú dostávať kombinovanú imunosupresiu rutinne. Skúšanie STOP-IgAN nepreukázalo prínos imunosupresie pridanej k intenzívnej podpornej liečbe a zaznamenalo viac závažných infekcií a porúch tolerancie glukózy [6]. Skúšanie TESTING znížilo riziko zloženého výsledku (HR 0,53; 95 % IS 0,39 až 0,72), no závažné nežiaduce udalosti boli pri metylprednizolóne častejšie (10,9 % oproti 2,8 %), najmä pri plnej dávke [7]. Sekundárna analýza TESTING ukázala, že predpokladané absolútne zníženie rizika kolísalo od mínus 10 % do 40 %. Liečba sa teda oplatí len časti pacientov [8].</p>
<p>Mykofenolát mofetil znížil riziko progresie v čínskom randomizovanom skúšaní (upravený HR 0,23; 95 % IS 0,09 až 0,63), po jeho vysadení sa však pokles filtrácie zrýchlil [9]. KDIGO ho preto uvádza ako možnosť u čínskych pacientov, nie všeobecne [2].</p>
<p>Novšia práca s 1 001 pacientmi potvrdila, že ťažšie stieranie pedicel sprevádza vyššia proteinúria, nižšia filtrácia a viac chronických zmien, a bolo spojené s nižšou šancou na kompletnú remisiu (HR 0,475) [10]. Difúzne stieranie teda samo osebe nie je priaznivý znak. Priaznivá je až jeho kombinácia s inak normálnym nálezom v svetelnom mikroskope.</p>
<h2>Prenositeľnosť na slovenskú prax</h2>
<p>Súbor je čínsky a priebeh IgAN sa v Ázii líši vyšším výskytom aj inou praxou biopsie. Rozdeliť pacientov podľa svetelnej mikroskopie je však postup nezávislý od krajiny a zhoduje sa s KDIGO. Praktická podmienka je dostupnosť elektrónovej mikroskopie, ktorá nie je samozrejmá na každom pracovisku. Bez nej možno obraz podobný MCD predpokladať pri náhlom nefrotickom syndróme s minimálnymi zmenami v svetelnom mikroskope, no istotu to nedá.</p>
<h2>Záver</h2>
<p>Pri difúznom stieraní pedicel treba poznať aj zvyšok nálezu. Ak obraz zodpovedá chorobe minimálnych zmien, väčšina pacientov dosiahne kompletnú remisiu po samotnom kortikoide a pridanie ďalšieho imunosupresíva prínos nepreukázalo. Ak obraz zodpovedá IgAN s aktívnymi a chronickými zmenami, remisia je podstatne menej pravdepodobná a rozhodnutie o imunosupresii treba vážiť individuálne spolu s podpornou liečbou.</p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=iga-nefropatia-kdigo-2025-kdoqi">IgA nefropatia podľa KDIGO 2025 a KDOQI US Commentary</a></li>
<li><a href="article.php?slug=iga-nefropatia-algoritmus-kdigo-2025-kdoqi">Algoritmus liečby IgA nefropatie podľa KDIGO 2025</a></li>
</ul>
<h2>Zdroje</h2>
<ol>
<li><small><em>Xiaoli Wen, Yang Yang, Fang Zeng, Xinhua He, Daijin Ren, Gaosi Xu. Diffuse foot process effacement in IgA nephropathy: MCD-like versus non-MCD-like phenotypes and response to corticosteroid-based immunosuppression. Nephrology, dialysis, transplantation. 2026, 42(1), 145-159. <a href="https://doi.org/10.1093/ndt/gfag098" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfag098</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42080834/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Jürgen Floege, Jonathan Barratt, H Terence Cook, Irene L Noronha, Heather N Reich, Yusuke Suzuki, Sydney C W Tang, Hernán Trimarchi, Ethan M Balk, Craig E Gordon, Gaelen P Adam, Marcello A Tonelli, Amy Earley, Brad H Rovin. Executive summary of the KDIGO 2025 Clinical Practice Guideline for the Management of Immunoglobulin A Nephropathy (IgAN) and Immunoglobulin A Vasculitis (IgAV). Kidney international. 2025, 108(4), 548-554. <a href="https://doi.org/10.1016/j.kint.2025.04.003" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2025.04.003</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40975525/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>José G van den Berg, Marius A van den Bergh Weerman, Karel J M Assmann, Jan J Weening, Sandrine Florquin. Podocyte foot process effacement is not correlated with the level of proteinuria in human glomerulopathies. Kidney international. 2004, 66(5), 1901-6. <a href="https://doi.org/10.1111/j.1523-1755.2004.00964.x" target="_blank" rel="noopener noreferrer">DOI 10.1111/j.1523-1755.2004.00964.x</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/15496161/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Rohit Tewari, Ritambhra Nada, Charan Singh Rayat, Dibyajyoti Boruah, Puja Dudeja, Kusum Joshi, Vinay Sakhuja. Correlation of proteinuria with podocyte foot process effacement in IgA nephropathy: an ultrastructural study. Ultrastructural pathology. 2015, 39(2), 147-51. <a href="https://doi.org/10.3109/01913123.2014.960543" target="_blank" rel="noopener noreferrer">DOI 10.3109/01913123.2014.960543</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/25268180/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Ji-Hye Lee, Si-Hyong Jang, Nam-Jun Cho, Nam Hun Heo, Hyo-Wook Gil, Eun Young Lee, Jong-Seok Moon, Samel Park. Severity of foot process effacement is associated with proteinuria in patients with IgA nephropathy. Kidney research and clinical practice. 2020, 39(3), 295-304. <a href="https://doi.org/10.23876/j.krcp.20.017" target="_blank" rel="noopener noreferrer">DOI 10.23876/j.krcp.20.017</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32773390/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC7530366/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Thomas Rauen, Frank Eitner, Christina Fitzner, Claudia Sommerer, Martin Zeier, Britta Otte, Ulf Panzer, Harm Peters, Urs Benck, Peter R Mertens, Uwe Kuhlmann, Oliver Witzke, Oliver Gross, Volker Vielhauer, Johannes F E Mann, Ralf-Dieter Hilgers, Jürgen Floege, STOP-IgAN Investigators. Intensive Supportive Care plus Immunosuppression in IgA Nephropathy. The New England journal of medicine. 2015, 373(23), 2225-36. <a href="https://doi.org/10.1056/NEJMoa1415463" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa1415463</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/26630142/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Jicheng Lv, Muh Geot Wong, Michelle A Hladunewich, Vivekanand Jha, Lai Seong Hooi, Helen Monaghan, Minghui Zhao, Sean Barbour, Meg J Jardine, Heather N Reich, Daniel Cattran, Richard Glassock, Adeera Levin, David C Wheeler, Mark Woodward, Laurent Billot, Sandrine Stepien, Kris Rogers, Tak Mao Chan, Zhi-Hong Liu, David W Johnson, Alan Cass, John Feehally, Jürgen Floege, Giuseppe Remuzzi, Yangfeng Wu, Rajiv Agarwal, Hong Zhang, Vlado Perkovic, TESTING Study Group. Effect of Oral Methylprednisolone on Decline in Kidney Function or Kidney Failure in Patients With IgA Nephropathy: The TESTING Randomized Clinical Trial. JAMA. 2022, 327(19), 1888-1898. <a href="https://doi.org/10.1001/jama.2022.5368" target="_blank" rel="noopener noreferrer">DOI 10.1001/jama.2022.5368</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35579642/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC9115617/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Mark Canney, Sana Shan, Lee Er, Laurent Billot, Jialin Han, Muh Geot Wong, Helen Monaghan, Michelle Hladunewich, Lai Seong Hooi, Vivek Jha, Jicheng Lv, Vlado Perkovic, Hong Zhang, Daniel C Cattran, Sean J Barbour, TESTING trial steering committee. A secondary analysis of the TESTING trial predicted individual patient response to corticosteroid treatment in IgA nephropathy. Kidney international. 2026, 109(4), 738-749. <a href="https://doi.org/10.1016/j.kint.2025.12.024" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2025.12.024</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41571096/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Fan Fan Hou, Di Xie, Jun Wang, Xin Xu, Xiaobing Yang, Jun Ai, Sheng Nie, Min Liang, Guobao Wang, Nan Jia, MAIN Trial Investigators. Effectiveness of Mycophenolate Mofetil Among Patients With Progressive IgA Nephropathy: A Randomized Clinical Trial. JAMA network open. 2023, 6(2), e2254054. <a href="https://doi.org/10.1001/jamanetworkopen.2022.54054" target="_blank" rel="noopener noreferrer">DOI 10.1001/jamanetworkopen.2022.54054</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36745456/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12578496/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Yu Wang, Yang Yang, Xiaoli Wen, Lu Yi, Fang Zeng, Baoqin Zhou, Lijuan Wang, Wenjun Yan, Daijin Ren, Shizhang Xu, Yebei Li, Dehui Liu, Kaiping Luo, Hong Jiang, Gaosi Xu. Correlation of foot process effacement with clinicopathological features and short-term prognosis in IgA nephropathy. Annals of medicine. 2026, 58(1), 2674376. <a href="https://doi.org/10.1080/07853890.2026.2674376" target="_blank" rel="noopener noreferrer">DOI 10.1080/07853890.2026.2674376</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42159291/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13195703/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
</ol>
HTML,
];

// ── Vkladanie do databázy ──────────────────────────────────────────────────────

// POZOR: každý vložený článok zaradí samostatné avízo pre KAŽDÉHO odberateľa.
// Pri dávke N článkov to znamená N × počet odberateľov e-mailov naraz
// (2026-09-09: 12 článkov = 144 e-mailov). Preto je predvolená hodnota `false`.
// Na `true` prepni vedome — pri jednom článku, ktorý má ísť do newslettera.
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_iga-nefropatia-difuzne-stieranie-pedicel-mcd-kortikoidy_article',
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
