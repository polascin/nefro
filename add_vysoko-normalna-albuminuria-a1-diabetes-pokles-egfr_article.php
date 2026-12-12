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
    'title' => 'Vysoko normálna albuminúria pri diabete 2. typu a rýchlejší pokles eGFR',
    'slug' => 'vysoko-normalna-albuminuria-a1-diabetes-pokles-egfr',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Írska kohorta 1 688 dospelých s diabetom 2. typu a uACR v pásme A1: v najvyššej tretine A1 klesala eGFR rýchlejšie, približne o 0,7 ml/min/1,73 m² za rok viac než v najnižšej.',
    'content' => <<<'HTML'
<p>Kategória albuminúrie A1 podľa KDIGO, teda pomer albumínu ku kreatinínu v moči (uACR) pod 3 mg/mmol, sa v praxi často číta ako „normálny nález“. Retrospektívna kohorta z írskeho Galway ukazuje, že u dospelých s diabetom 2. typu a zachovanou eGFR to nie je homogénna skupina. Ľudia v najvyššej tretine rozpätia A1 strácali filtráciu rýchlejšie než ľudia v najnižšej tretine, hoci na začiatku mali podobnú eGFR. [1]</p>
<p>Absolútny rozdiel je malý a ide o observačný výsledok s náhradným ukazovateľom. Pre nefrológa a diabetológa je však dôležitý ako ďalší údaj k tomu, že riziko spojené s albuminúriou je spojité a nemá ostrú hranicu pri 3 mg/mmol.</p>
<figure><a href="img/vysoko-normalna-albuminuria-a1-diabetes-pokles-egfr.webp" rel="noopener noreferrer" target="_blank"><img src="img/vysoko-normalna-albuminuria-a1-diabetes-pokles-egfr.webp" alt="Poloschematická ilustrácia glomerulu s kapilárnou kľučkou, cez ktorú prechádza len niekoľko drobných svetlých častíc do Bowmanovho priestoru." width="1600" height="1000" loading="lazy" decoding="async"></a><figcaption>Ilustračná poloschematická scéna: glomerulus a nízka miera prestupu albumínu. Nejde o mikroskopickú snímku ani o nález konkrétneho pacienta.</figcaption></figure>
<h2>Klinická otázka</h2>
<p>KDIGO rozdeľuje albuminúriu do troch kategórií: A1 (uACR pod 3 mg/mmol, teda pod 30 mg/g), A2 (3 až 30 mg/mmol) a A3 (nad 30 mg/mmol). Spolu s kategóriou eGFR tvoria tepelnú mapu rizika, podľa ktorej sa riadi frekvencia sledovania a intenzita liečby. Pacient s diabetom, eGFR nad 60 ml/min/1,73 m² a uACR v pásme A1 pri absencii iných znakov poškodenia obličiek nespĺňa kritériá CKD a v tepelnej mape patrí do najnižšieho rizika. [2]</p>
<p>Hranice kategórií sú však dohodnuté, nie biologické. Už metaanalýza konzorcia CKD Prognosis Consortium so 105 872 účastníkmi zo všeobecnej populácie ukázala, že vzťah uACR k mortalite je na logaritmickej škále lineárny bez prahu. V porovnaní s uACR 0,6 mg/mmol bol upravený pomer rizík celkovej mortality 1,20 (95 % IS 1,15 až 1,26) už pri uACR 1,1 mg/mmol, teda hlboko v pásme A1. [3] Nová kohorta skúma, či podobný gradient platí aj pre pokles filtrácie u ľudí s diabetom 2. typu.</p>
<h2>Metodika</h2>
<p>Rawya Ali a spoluautori použili rutinne zbierané údaje z existujúcej diabetologickej kohorty v Galway. Zaradili dospelých s diabetom 2. typu, vstupnou eGFR aspoň 60 ml/min/1,73 m² a uACR najviac 3 mg/mmol. Vývoj eGFR v čase modelovali lineárnymi zmiešanými modelmi s náhodným interceptom aj náhodným sklonom pre každého účastníka. uACR v primárnej analýze rozdelili na tretiny (tercily) a v analýze citlivosti ju modelovali ako spojitú premennú. [1]</p>
<p>Do štúdie vstúpilo 1 688 dospelých, úplné údaje o kovariátoch na plne upravený model malo 1 551 z nich. Priemerné sledovanie trvalo 40,66 ± 27,52 mesiaca. Vstupná eGFR sa medzi tercilmi podstatne nelíšila. [1]</p>
<h2>Výsledky</h2>
<p>Priemerný sklon eGFR bol v najnižšom, strednom a najvyššom tercile uACR −0,060 (95 % IS −0,085 až −0,036), −0,102 (−0,127 až −0,078) a −0,117 (−0,141 až −0,093) ml/min/1,73 m² za mesiac. V plne upravenom modeli bol pokles v strednom tercile strmší o ďalších 0,042 ml/min/1,73 m² za mesiac (95 % IS 0,007 až 0,077; p = 0,018) a v najvyššom tercile o ďalších 0,057 ml/min/1,73 m² za mesiac (95 % IS 0,023 až 0,091; p = 0,001) v porovnaní s najnižším tercilom. [1]</p>
<div class="table-responsive" role="region" aria-label="Sklon eGFR podľa tercilov uACR v kategórii A1" tabindex="0">
<table>
<thead><tr><th scope="col">Tercil uACR v rámci A1</th><th scope="col">Sklon eGFR, ml/min/1,73 m² za mesiac (95 % IS)</th><th scope="col">Prepočet na rok (vlastný výpočet)</th></tr></thead>
<tbody>
<tr><th scope="row">Najnižší</th><td>−0,060 (−0,085 až −0,036)</td><td>približne −0,7</td></tr>
<tr><th scope="row">Stredný</th><td>−0,102 (−0,127 až −0,078)</td><td>približne −1,2</td></tr>
<tr><th scope="row">Najvyšší</th><td>−0,117 (−0,141 až −0,093)</td><td>približne −1,4</td></tr>
</tbody>
</table>
</div>
<p>Ročné hodnoty sú náš prepočet mesačných sklonov (násobok dvanástimi). Upravený rozdiel medzi najvyšším a najnižším tercilom, 0,057 ml/min/1,73 m² za mesiac, zodpovedá približne 0,7 ml/min/1,73 m² za rok. Abstrakt neuvádza hranice tercilov v mg/mmol, takže nevieme presne povedať, od akej hodnoty uACR sa „vysoko normálne“ pásmo začína.</p>
<h2>Interpretácia</h2>
<p><strong>Čo ukazujú dáta.</strong> V tejto kohorte súvisela vyššia uACR v rámci A1 s rýchlejším poklesom eGFR, a to so stupňovitým vzťahom cez všetky tri tercily. Vzťah pretrval po úprave na zahrnuté premenné. [1]</p>
<p><strong>Interpretácia autorov.</strong> Autori považujú výsledok za doklad klinicky významnej prognostickej heterogenity v kategórii A1 a navrhujú, že vysoko normálna uACR môže identifikovať vyššie obličkové riziko skôr, než sa objaví zjavná albuminúria alebo pokles eGFR. [1]</p>
<p><strong>Náš pohľad.</strong> Rozdiel približne 0,7 ml/min/1,73 m² za rok je rovnakého rádu ako účinky, ktoré sa v randomizovaných skúšaniach považujú za klinicky zmysluplné. Pri človeku s eGFR okolo 90 ml/min/1,73 m² však znamená počas desiatich rokov rozdiel asi 7 ml/min/1,73 m², ak by pretrval lineárne. To je náš modelový prepočet, nie výsledok štúdie. Prínos merania sa preto ukáže skôr pri dlhodobom sledovaní mladších pacientov než pri rozhodovaní o okamžitej liečbe. Absolútny vplyv rovnakého rozdielu v sklone závisí od východiskového rizika. [4]</p>
<p><strong>Hypotéza.</strong> Vysoko normálna uACR môže odrážať skoré poškodenie endotelu a glomerulovú hyperfiltráciu. Štúdia mechanizmus neskúmala a nevieme ani, či by liečba zameraná na zníženie albuminúrie v tomto pásme zmenila prognózu.</p>
<h2>Ako to zapadá do odporúčaní</h2>
<p>Výsledok nemení kategórie KDIGO ani indikácie liečby. Usmernenie KDIGO 2024 vychádza z kombinácie eGFR a albuminúrie a pri diabete odporúča pravidelný skríning oboch ukazovateľov. [2] Konsenzus ADA a KDIGO zakladá liečbu diabetu s CKD na metformíne, inhibítore SGLT2, inhibítoroch systému renín-angiotenzín pri albuminúrii a na agonistoch receptora GLP-1 podľa indikácie. [5] Inhibítory SGLT2 a agonisty receptora GLP-1 majú pri diabete 2. typu kardiovaskulárne a metabolické indikácie aj bez CKD, takže pacient s vysoko normálnou uACR ich často dostane z iného dôvodu. Indikáciu inhibítora systému renín-angiotenzín iba pre vysoko normálnu uACR bez hypertenzie súčasné odporúčania neodôvodňujú.</p>
<p>Praktický zmysel výsledku vidíme v tom, aby sa uACR pri diabete nehodnotila iba binárne. Údaj 2,5 mg/mmol nie je to isté ako 0,4 mg/mmol, aj keď oba spadajú do A1. Pri hodnote blízko hornej hranice je rozumné myslieť na biologickú variabilitu, potvrdiť ju opakovaným meraním a dbať na kontrolu tlaku, glykémie a ďalších rizikových faktorov.</p>
<h2>Limity</h2>
<ul>
<li>Retrospektívny observačný dizajn z jednej kohorty: ide o asociáciu, nie o príčinný vzťah.</li>
<li>Sklon eGFR je náhradný ukazovateľ. Štúdia nehodnotila tvrdé obličkové výsledky (zlyhanie obličiek, trvalý pokles eGFR o 40 % alebo viac).</li>
<li>Absolútny rozdiel v sklone je malý a priemerné sledovanie je kratšie než štyri roky.</li>
<li>Kategória uACR vychádzala zrejme z jednej alebo málo vzoriek. Abstrakt neuvádza, koľko meraní uACR na vstupe použili. Biologická variabilita uACR je značná.</li>
<li>Abstrakt neuvádza, ktoré kovariáty plne upravený model zahŕňal, ani liečbu inhibítormi SGLT2, agonistami receptora GLP-1 či inhibítormi systému renín-angiotenzín.</li>
<li>Jedna írska populácia, prenositeľnosť na iné prostredie je neistá.</li>
</ul>
<h2>Záver</h2>
<p>U dospelých s diabetom 2. typu, zachovanou eGFR a uACR v pásme A1 klesala eGFR rýchlejšie tým, čím vyššia bola uACR, rozdiel medzi krajnými tretinami bol približne 0,7 ml/min/1,73 m² za rok. Výsledok podporuje chápanie albuminúrie ako spojitého rizikového ukazovateľa. Sám osebe však nie je dôvodom meniť liečbu, iba čítať hodnoty v pásme A1 pozornejšie.</p>
<hr>
<p><em>Článok je určený zdravotníckym pracovníkom. Nenahrádza individuálne posúdenie pacienta.</em></p>
<h2>Literatúra</h2>
<ol>
<li><small><em>Rawya Ali, Nastaran Sharifian, Caoimhe Casey, Damian Griffin, Andrew J Simpkin, Matthew D Griffin, Tomás P Griffin. High-Normal Albuminuria Predicts Decline in eGFR in Type 2 Diabetes with Preserved Kidney Function. Kidney360. 2026. Online pred tlačou 9. 12. 2026. DOI: 10.34067/KID.0000001472. <a href="https://pubmed.ncbi.nlm.nih.gov/43159132/" target="_blank" rel="noopener noreferrer">PubMed 43159132</a> · <a href="https://doi.org/10.34067/KID.0000001472" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group. KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney Int. 2024;105(4S):S117-S314. DOI: 10.1016/j.kint.2023.10.018. <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed 38490803</a> · <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Chronic Kidney Disease Prognosis Consortium, Kunihiro Matsushita, Marije van der Velde, Brad C Astor, Mark Woodward, Andrew S Levey, Paul E de Jong, Josef Coresh, Ron T Gansevoort. Association of estimated glomerular filtration rate and albuminuria with all-cause and cardiovascular mortality in general population cohorts: a collaborative meta-analysis. Lancet. 2010;375(9731):2073-2081. DOI: 10.1016/S0140-6736(10)60674-5. <a href="https://pubmed.ncbi.nlm.nih.gov/20483451/" target="_blank" rel="noopener noreferrer">PubMed 20483451</a> · <a href="https://doi.org/10.1016/S0140-6736(10)60674-5" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Morgan E Grams, Yingying Sang, Shoshana H Ballew, Kunihiro Matsushita, Brad C Astor, Juan Jesus Carrero, Alex R Chang, Lesley A Inker, Timothy Kenealy, Csaba P Kovesdy, Brian J Lee, Adeera Levin, David Naimark, Michelle J Pena, Jesse D Schold, Varda Shalev, Jack F M Wetzels, Mark Woodward, Ron T Gansevoort, Andrew S Levey, Josef Coresh. Evaluating Glomerular Filtration Rate Slope as a Surrogate End Point for ESKD in Clinical Trials: An Individual Participant Meta-Analysis of Observational Data. J Am Soc Nephrol. 2019;30(9):1746-1755. DOI: 10.1681/ASN.2019010008. <a href="https://pubmed.ncbi.nlm.nih.gov/31292199/" target="_blank" rel="noopener noreferrer">PubMed 31292199</a> · <a href="https://doi.org/10.1681/ASN.2019010008" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Ian H de Boer, Kamlesh Khunti, Tami Sadusky, Katherine R Tuttle, Joshua J Neumiller, Connie M Rhee, Sylvia E Rosas, Peter Rossing, George Bakris. Diabetes Management in Chronic Kidney Disease: A Consensus Report by the American Diabetes Association (ADA) and Kidney Disease: Improving Global Outcomes (KDIGO). Diabetes Care. 2022;45(12):3075-3090. DOI: 10.2337/dci22-0027. <a href="https://pubmed.ncbi.nlm.nih.gov/36189689/" target="_blank" rel="noopener noreferrer">PubMed 36189689</a> · <a href="https://doi.org/10.2337/dci22-0027" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
<p><small><em>Poznámka k dôkazom: hlavná štúdia bola spracovaná zo štruktúrovaného abstraktu v PubMed, plný text nebol dostupný. Abstrakt uvádza hranicu A1 v úvode ako uACR pod 3 mg/mmol a v kritériách zaradenia ako najviac 3 mg/mmol; uvádzame ju podľa kritérií zaradenia. Ročné prepočty a desaťročný modelový príklad sú vlastné výpočty autora článku.</em></small></p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=albuminuria-uacr-workshop-nkf-impact">Albuminúria pri chronickej chorobe obličiek. Kedy uprednostniť pomer albumínu ku kreatinínu?</a></li>
<li><a href="article.php?slug=semaglutid-rocny-sklon-egfr-metaanalyza">Semaglutid a ročný sklon eGFR: metaanalýza randomizovaných skúšaní</a></li>
</ul>
HTML,
]];

// Avíza sa pri publikovaní neposielajú (enqueue_newsletter = false), kým ich autor výslovne neschváli.
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'vysoko-normalna-albuminuria-a1-diabetes-pokles-egfr',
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
