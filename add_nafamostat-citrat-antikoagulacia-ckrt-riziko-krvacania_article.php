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
    'title' => 'Nafamostát alebo citrát pri CRRT u pacientov s rizikom krvácania',
    'slug' => 'nafamostat-citrat-antikoagulacia-ckrt-riziko-krvacania',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Retrospektívne porovnanie nafamostátu a regionálneho citrátu u 81 pacientov na kontinuálnej náhrade funkcie obličiek nenašlo rozdiel v krvácaní. Citrát mal častejšiu metabolickú alkalózu.',
    'content' => <<<'HTML'
<p>Retrospektívna štúdia z dvoch čínskych centier porovnala nafamostát mezylát s regionálnou citrátovou antikoaguláciou u 81 pacientov s vysokým rizikom krvácania, ktorí potrebovali kontinuálnu náhradu funkcie obličiek. Počas 48 hodín sa nezistil štatisticky významný rozdiel v krvácaní, transfúziách ani v zrážaní mimotelového okruhu. Citrátová skupina mala o 26,9 percentuálneho bodu častejšiu metabolickú alkalózu. Pri malom počte príhod však výsledok neznamená, že sú oba postupy rovnocenné. [1]</p>
<figure><img src="img/nafamostat-citrat-antikoagulacia-ckrt-riziko-krvacania.jpg" width="1600" height="1000" loading="lazy" alt="Mimotelový okruh kontinuálnej náhrady funkcie obličiek s filtrom a infúznymi pumpami."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinická dilema</h2>
<p>Pacient s vysokým rizikom krvácania, ktorý potrebuje kontinuálnu náhradu funkcie obličiek (CKRT, v slovenskej praxi sa častejšie používa skratka CRRT), stavia lekára pred voľbu medzi tromi možnosťami: liečbou bez antikoagulácie s rizikom častého zrážania okruhu, regionálnou citrátovou antikoaguláciou alebo regionálne pôsobiacou alternatívou. Systémový heparín je pri vysokom riziku krvácania problematický.</p>
<p>Pre regionálnu citrátovú antikoaguláciu svedčí randomizované skúšanie RICH u 596 kriticky chorých pacientov s akútnym poškodením obličiek. Citrát v porovnaní so systémovým heparínom predĺžil medián životnosti filtra zo 26 na 47 hodín (rozdiel 15 hodín; 95 % CI od 11 do 20) a znížil výskyt krvácavých komplikácií z 16,9 % na 5,1 %. Súčasne bol v citrátovej skupine častejší výskyt nových infekcií (68,0 % vs 55,4 %). Skúšanie bolo predčasne ukončené a na posúdenie mortality nemalo dostatočnú silu. [2] RICH však porovnával citrát so systémovým heparínom, nie s nafamostátom, a pacienti s vysokým rizikom krvácania v ňom neboli hlavnou cieľovou populáciou.</p>
<p>Nafamostát mezylát je syntetický inhibítor serínových proteáz s krátkym polčasom, ktorý sa podáva do okruhu pred filter a pôsobí prevažne regionálne. Metaanalýza ôsmich štúdií s 1189 pacientmi na CKRT ho porovnávala s liečbou bez antikoagulácie: nafamostát bol spojený s dlhšou životnosťou filtra a nižšou mortalitou (pomer šancí 0,58; 95 % CI od 0,44 do 0,76) bez rozdielu v krvácavých komplikáciách. Autori metaanalýzy upozorňujú, že odhady pochádzajú prevažne z nerandomizovaných štúdií. [3] Rozdiel v mortalite pri porovnaní antikoagulácie s liečbou bez nej treba preto čítať s veľkou opatrnosťou.</p>
<h2>Metodika</h2>
<p>Yan a spolupracovníci analyzovali v dvoch centrách údaje z rokov 2017 až 2023. Zaradili dospelých pacientov so zlyhaním obličiek a vysokým rizikom krvácania, ktorí na CKRT dostávali nafamostát mezylát alebo regionálnu citrátovú antikoaguláciu. Rozdiely medzi skupinami vyrovnávali váhovaním inverznou pravdepodobnosťou liečby (IPTW). Sledovanými výsledkami boli krvácanie a transfúzie počas 48 hodín, zrážanie okruhu a komplikácie spojené s antikoaguláciou. [1]</p>
<h2>Výsledky</h2>
<p>Z 81 pacientov dostávalo 40 nafamostát a 41 regionálny citrát. Po váhovaní boli premenné zahrnuté do modelu skóre náchylnosti primerane vyrovnané. Klinické príhody boli zriedkavé. [1]</p>
<div class="table-responsive" role="region" aria-label="Vážené rozdiely rizika medzi nafamostátom a citrátom" tabindex="0">
<table>
<thead><tr><th scope="col">Výsledok počas 48 hodín</th><th scope="col">Vážený rozdiel rizika (nafamostát mínus citrát)</th><th scope="col">95 % CI</th></tr></thead>
<tbody>
<tr><th scope="row">Krvácanie</th><td>1,6 percentuálneho bodu</td><td>od −4,5 do 7,7</td></tr>
<tr><th scope="row">Transfúzia celkovo</th><td>2,8 percentuálneho bodu</td><td>od −16,5 do 22,1</td></tr>
<tr><th scope="row">Zrážanie okruhu</th><td>−3,5 percentuálneho bodu</td><td>od −10,9 do 3,9</td></tr>
<tr><th scope="row">Metabolická alkalóza</th><td>−26,9 percentuálneho bodu</td><td>od −43,3 do −10,6</td></tr>
</tbody>
</table>
</div>
<p>Záporný rozdiel pri metabolickej alkalóze znamená, že bola častejšia pri citráte. Smer rozdielov som pri ostatných výsledkoch odvodil z rovnakej konvencie, ktorú abstrakt používa pri alkalóze. Hladina hemoglobínu ani koagulačné parametre po CKRT sa medzi skupinami významne nelíšili. Hyperkaliémia po CKRT sa vyskytla iba v skupine s nafamostátom; väčšinou však šlo o pretrvávajúcu vstupnú hyperkaliémiu, nie o novovzniknutú. [1]</p>
<h2>Ako výsledok čítať</h2>
<p>Najdôležitejšie je, čo štúdia nepreukázala. Intervaly spoľahlivosti pri transfúzii siahajú od približne 17 percentuálnych bodov v prospech nafamostátu po 22 bodov v prospech citrátu. Taký výsledok je zlučiteľný s klinicky významným rozdielom v oboch smeroch. Absencia štatisticky významného rozdielu tu vyplýva skôr z malého súboru a zriedkavých príhod než z dôkazu rovnocennosti. Autori to v závere formulujú opatrne a hovoria iba o nezistených rozdieloch. [1]</p>
<p>Metabolická alkalóza pri citráte je očakávaná. Citrát sa v pečeni metabolizuje na hydrogénuhličitan a pri dlhšej liečbe alebo pri vysokej dávke citrátu vzhľadom na dialyzačnú dávku môže viesť k alkalóze. Je to komplikácia, ktorú možno predvídať a riadiť úpravou citrátového protokolu a zloženia roztokov. Rozdiel v alkalóze teda vypovedá skôr o nastavení protokolu v sledovaných centrách než o nevyhnutnej vlastnosti citrátu.</p>
<p>Hyperkaliémia v skupine s nafamostátom si zaslúži pozornosť. Autori uvádzajú, že väčšina prípadov predstavovala pretrvávajúcu vstupnú hyperkaliémiu. [1] Bez plného textu nemožno posúdiť, či sa skupiny vo vstupnom draslíku líšili.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Retrospektívny dizajn a 81 pacientov; IPTW vyrovnáva iba merané premenné.</li>
<li>Výber antikoagulácie mohol súvisieť so stavom pečene, dostupnosťou a zvyklosťami centra, teda s faktormi, ktoré ovplyvňujú aj výsledky.</li>
<li>Sledovanie len 48 hodín; životnosť okruhu, mortalita a dlhodobé výsledky neboli primárnymi výsledkami.</li>
<li>Údaje vychádzajú z abstraktu; plný text som nemal k dispozícii.</li>
</ul>
<h2>Záver</h2>
<p>Malá retrospektívna štúdia nenašla medzi nafamostátom a regionálnym citrátom štatisticky významný rozdiel v krvácaní, transfúziách ani zrážaní okruhu počas 48 hodín. Široké intervaly spoľahlivosti nedovoľujú považovať tieto postupy za rovnocenné. Pre regionálnu citrátovú antikoaguláciu existuje lepší randomizovaný dôkaz, hoci nie z porovnania s nafamostátom. Nafamostát zostáva alternatívou tam, kde je dostupný a kde je citrát nevhodný, napríklad pri závažnej poruche metabolizmu citrátu, čo však táto štúdia neskúmala.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Han Yan, Jing Xu, Mengna Ruan, Cheng Xue, Chunlai Lu, Zhiguo Mao. Short-Term Clinical Outcomes of Nafamostat Mesilate Versus Regional Citrate Anticoagulation in CKRT Patients With Renal Failure and High Bleeding Risk. Hemodial Int. 2026. <a href="https://pubmed.ncbi.nlm.nih.gov/43140375/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1111/hdi.70142" target="_blank" rel="noopener noreferrer">DOI 10.1111/hdi.70142</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/hdi.70142" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Alexander Zarbock, Mira Küllmar, Detlef Kindgen-Milles, Carola Wempe, Joachim Gerss, Timo Brandenburger, Thomas Dimski, Bartosz Tyczynski, Michael Jahn, Nils Mülling, Martin Mehrländer, Peter Rosenberger, Gernot Marx, Tim Philipp Simon, Ulrich Jaschinski, Philipp Deetjen, Christian Putensen, Jens-Christian Schewe, Stefan Kluge, Dominik Jarczak, Torsten Slowinski, Marc Bodenstein, Patrick Meybohm, Stefan Wirtz, Onnen Moerer, Andreas Kortgen, Philipp Simon, Sean M Bagshaw, John A Kellum, Melanie Meersch, RICH Investigators and the Sepnet Trial Group. Effect of Regional Citrate Anticoagulation vs Systemic Heparin Anticoagulation During Continuous Kidney Replacement Therapy on Dialysis Filter Life Span and Mortality Among Critically Ill Patients With Acute Kidney Injury: A Randomized Clinical Trial. JAMA. 2020;324(16):1629-1639. <a href="https://pubmed.ncbi.nlm.nih.gov/33095849/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1001/jama.2020.18618" target="_blank" rel="noopener noreferrer">DOI 10.1001/jama.2020.18618</a> · <a href="https://jamanetwork.com/journals/jama/fullarticle/2771925" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Yanting Tu, Yuanmin Hu, Qun Lv, Qinyan Zhu, Yanfei Yu, Bingjie Yao. Efficacy and Safety of Nafamostat Mesilate Injection in Patients Receiving Continuous Renal Replacement Therapy: A Meta-Analysis. J Vis Exp. 2026. <a href="https://pubmed.ncbi.nlm.nih.gov/42965335/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.3791/72188" target="_blank" rel="noopener noreferrer">DOI 10.3791/72188</a> · <a href="https://www.jove.com/t/72188/efficacy-safety-nafamostat-mesilate-injection-patients-receiving" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'nafamostat-citrat-antikoagulacia-ckrt-riziko-krvacania',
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
