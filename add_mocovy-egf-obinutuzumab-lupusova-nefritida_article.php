<?php

// Ochrana prístupu
if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

$articles = [[
    'title' => 'Močový EGF pri lupusovej nefritíde počas liečby obinutuzumabom',
    'slug' => 'mocovy-egf-obinutuzumab-lupusova-nefritida',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'V štúdii REGENCY sa množstvo epidermálneho rastového faktora v moči zvýšilo aj u pacientov bez kompletnej renálnej odpovede. Čo táto zmena vypovedá o stave tubulov?',
    'content' => <<<'HTML'
<p>U časti pacientov s lupusovou nefritídou sa počas liečby obinutuzumabom zvýšilo množstvo epidermálneho rastového faktora v moči, hoci nedosiahli kompletnú renálnu odpoveď. Podobný nález opísali výskumníci aj u pacientov, u ktorých kontrolná biopsia nepotvrdila histologickú remisiu. Dodatočná analýza štúdie REGENCY tak otvára otázku, či sa stav tubulov môže zlepšovať aj vtedy, keď podľa bežných kritérií pretrváva aktivita choroby. Samotné zvýšenie biomarkera na potvrdenie regenerácie tubulov nestačí. [1]</p>
<figure><img src="img/mocovy-egf-obinutuzumab-lupusova-nefritida.webp" alt="Uzavretá nádobka so vzorkou moču na pracovnom stole v laboratóriu." width="1600" height="1000" loading="lazy"></figure>
<h2>Ktorú časť odpovede na liečbu zachytávame</h2>
<p>Pri hodnotení priebehu lupusovej nefritídy sa opierame najmä o vývoj proteinúrie a funkcie obličiek. Ak proteinúria výrazne poklesne a glomerulová filtrácia zostane zachovaná, máme dobrý dôvod hodnotiť priebeh priaznivo. O tom, koľko aktívnych zápalových zmien pretrváva v obličke a aký je rozsah chronického poškodenia, však z tejto dvojice údajov získame iba nepriamu predstavu. Pri pretrvávajúcej proteinúrii býva práve odlíšenie aktivity od následkov prekonaného zápalu rozhodujúce pre ďalšiu liečbu. [4]</p>
<p>Epidermálny rastový faktor (epidermal growth factor, EGF) sa tvorí v epiteli obličkových tubulov. Podieľa sa na diferenciácii a regenerácii buniek. Jeho množstvo v moči (urinary epidermal growth factor, uEGF) sa skúma ako ukazovateľ stavu tubulov. Pri interpretácii treba rozlišovať, či hodnotíme množstvo zachovaného funkčného tkaniva, prebiehajúce poškodenie alebo schopnosť tkaniva zotaviť sa. Jediné stanovenie v moči medzi týmito možnosťami nerozhodne. [1, 3]</p>
<p>Ju a spolupracovníci vychádzali pri hľadaní prognostických ukazovateľov chronickej choroby obličiek z analýzy génovej expresie v obličkovom tkanive. Množstvo EGF v moči súviselo s expresiou príslušného génu v obličke, s rozsahom intersticiálnej fibrózy a tubulárnej atrofie, s odhadovanou glomerulovou filtráciou aj s rýchlosťou jej poklesu. Pridanie uEGF k veku, pohlaviu, odhadovanej filtrácii a albuminúrii zlepšilo predpoveď progresie choroby. Prognostickú hodnotu overili aj v ďalších dvoch nezávislých kohortách. [3]</p>
<p>Pri lupusovej nefritíde skúmali Clarkeová a spolupracovníci inú otázku. Zaujímalo ich, ako sa mení uEGF počas randomizovanej liečby a či sa jeho vývoj zhoduje s klinickou a histologickou odpoveďou. Rozdiel je podstatný. Aj dobrý prognostický ukazovateľ môže odrážať najmä rozsah poškodenia prítomného pred liečbou. Ak sa jeho hodnota po liečbe zmení, ešte treba preukázať, čo táto zmena znamená pre ďalší priebeh choroby. [1, 3]</p>
<h2>Čo preukázala pôvodná štúdia REGENCY</h2>
<p>V randomizovanom skúšaní tretej fázy zaradili 271 dospelých s biopticky potvrdenou aktívnou lupusovou nefritídou. Obinutuzumab, monoklonovú protilátku proti antigénu CD20 na B lymfocytoch, dostávalo podľa jednej z dvoch dávkovacích schém 135 účastníkov. Ďalších 136 dostávalo placebo. V oboch skupinách bola súčasťou liečby kombinácia mykofenolátmofetilu a prednizónu. Rozdiel medzi ramenami preto vyjadruje prínos pridania obinutuzumabu k tejto liečbe. [2]</p>
<p>Aby pacient v 76. týždni splnil kritériá kompletnej renálnej odpovede, musel mať pomer bielkovín ku kreatinínu v moči nižší ako 0,5 mg/mg a odhadovanú glomerulovú filtráciu najmenej na úrovni 85 % východiskovej hodnoty. Súčasne nesmel potrebovať záchrannú liečbu, nesmelo uňho dôjsť k zlyhaniu liečby ani k predčasnému ukončeniu účasti v štúdii alebo k úmrtiu. [2]</p>
<p>Kompletnú renálnu odpoveď dosiahlo 46,4 % pacientov pri obinutuzumabe a 33,1 % pri placebe. Upravený rozdiel predstavoval 13,4 percentuálneho bodu (95 % interval spoľahlivosti 2,0 až 24,8, p = 0,02). V skupine s obinutuzumabom zaznamenali viac závažných nežiaducich udalostí, najmä infekcií vrátane udalostí súvisiacich s ochorením COVID-19. Pri hodnotení klinického prínosu má tento bezpečnostný údaj väčšiu váhu ako priaznivá zmena skúmaného laboratórneho ukazovateľa. [2]</p>
<p>Za rovnakým výsledkom „bez kompletnej odpovede“ sa pritom môžu skrývať veľmi rozdielne priebehy. Pacient s výrazným poklesom proteinúrie tesne nad stanovenú hranicu sa ocitne v rovnakej kategórii ako pacient, ktorý potreboval záchrannú liečbu. Hodnota uEGF sa môže v oboch situáciách vyvíjať rozdielne. Aj preto je dôležité vedieť, čo presne autori porovnávali, keď pacientov rozdelili podľa dosiahnutia odpovede. [1, 2]</p>
<h2>Tri súbory pacientov a dva typy analýzy</h2>
<p>Na dodatočnú analýzu mali výskumníci k dispozícii opakovane odoberané vzorky moču od 263 účastníkov. V menšej skupine 62 pacientov mohli porovnať nálezy zo vstupnej a kontrolnej biopsie. Čísla 271, 263 a 62 teda označujú postupne randomizovaný súbor, súbor na sledovanie biomarkera a podskupinu s párovými bioptickými vzorkami. Závery založené na histológii majú najužší podklad. [1, 2]</p>
<p>Vývoj uEGF hodnotili zmiešanými modelmi pre opakované merania. Takýto postup zohľadňuje, že výsledky z viacerých odberov u jedného pacienta navzájom súvisia. Autori sledovali priebeh podľa pridelenej liečby, podľa kompletnej renálnej odpovede a podľa histologickej remisie v 76. týždni. Histologickú remisiu definovali hodnotou indexu aktivity podľa amerických National Institutes of Health najviac 1. Táto definícia pripúšťa aj minimálnu reziduálnu aktivitu. [1]</p>
<p>Pri porovnaní liečebných ramien je východiskom randomizácia v pôvodnom skúšaní. Pri porovnaní pacientov, ktorí dosiahli alebo nedosiahli remisiu, rozhoduje výsledok známy až po liečbe. Do týchto skupín sa pacienti nedostali náhodným výberom. Môžu sa líšiť už vstupným rozsahom poškodenia aj priebehom choroby. Zistenia v podskupinách preto pomáhajú opísať priebeh, ale samy osebe nepreukazujú mechanizmus účinku obinutuzumabu. [1, 2]</p>
<h2>S čím súvisel močový EGF pred liečbou</h2>
<p>V podskupine s párovými biopsiami bola na začiatku štúdie pomerne tesná priama korelácia medzi uEGF a odhadovanou glomerulovou filtráciou (korelačný koeficient 0,655, p &lt; 0,0001). Vzťah k pomeru bielkovín ku kreatinínu v moči bol slabý a štatisticky nevýznamný (−0,194, p = 0,134). Pacienti s vyššou filtráciou teda spravidla mali vyšší uEGF. Podľa samotnej proteinúrie sa jeho hodnota odhadovala oveľa ťažšie. [1]</p>
<p>Vyšší index chronicity sa spájal s nižším uEGF (−0,505, p &lt; 0,0001). Pri indexe aktivity bola korelácia tiež záporná, ale slabšia (−0,291, p = 0,022). Tento obraz je zlučiteľný s predstavou, že množstvo EGF v moči do značnej miery súvisí so zachovaným tubulárnym tkanivom. Korelácie však neoddeľujú vplyv chronických zmien od súčasne zníženej filtrácie. Navyše ide o vstupné vzťahy. Nedá sa z nich usúdiť, že pri vzostupe uEGF počas liečby ustúpila fibróza. [1, 3]</p>
<h2>Ako sa hodnoty menili počas liečby</h2>
<p>V 24. týždni bol priemerný percentuálny vzostup uEGF oproti začiatku liečby 38,0 % pri obinutuzumabe a 12,1 % pri placebe. V 76. týždni dosiahol 101,7 % oproti 28,4 %. Percentá vyjadrujú zmenu oproti východiskovej hodnote v príslušnom ramene. Nevyjadrujú podiel pacientov, ktorým sa obnovila funkcia tubulov. Abstrakt pri týchto odhadoch neuvádza intervaly spoľahlivosti ani rozloženie individuálnych zmien. [1]</p>
<p>Pri obinutuzumabe pozorovali vzostup uEGF v skupinách s kompletnou renálnou odpoveďou aj bez nej a podobne pri rozdelení podľa histologickej remisie. Pri placebe autori opísali zvýšenie iba u pacientov s kompletnou renálnou odpoveďou. To ešte neznamená, že každý pacient liečený obinutuzumabom mal vyšší uEGF alebo že veľkosť vzostupu bola vo všetkých podskupinách rovnaká. [1]</p>
<p>Autori vyslovujú hypotézu, že obinutuzumab podporuje zotavenie tubulov po poškodení a že časť prínosu liečby bežné kritériá odpovede nezachytia. Biologickú vierohodnosť tejto interpretácie podporujú predchádzajúce pozorovania o vzťahu uEGF k tubulárnej atrofii. Na potvrdenie by bolo užitočné porovnať zmenu uEGF u jednotlivých pacientov priamo so zmenou tubulointersticiálneho nálezu a s ďalším vývojom filtrácie. Samotné rozdelenie podľa celkového indexu aktivity na túto otázku nestačí. [1, 3]</p>
<h2>Čo by zmenil výsledok vyšetrenia v ambulancii</h2>
<p>Pri pretrvávajúcej proteinúrii a priaznivom vývoji uEGF by bolo lákavé považovať zápal za zvládnutý. Práve pozorovanie vzostupu uEGF aj bez histologickej remisie je dôvodom na zdržanlivosť. Priaznivý vývoj tohto ukazovateľa nevylučuje pretrvávajúcu aktivitu nefritídy. Rovnako chýba overená hranica, pod ktorou by nízky uEGF sám osebe odôvodnil intenzívnejšiu imunosupresiu. [1]</p>
<p>Odporúčania Kidney Disease: Improving Global Outcomes (KDIGO) z roku 2024 pri neuspokojivej odpovedi zdôrazňujú overenie, ako pacient lieky užíva a či dostáva dostatočné dávky. Ak vznikne podozrenie na významný podiel chronického poškodenia alebo inú príčinu nepriaznivého priebehu, napríklad trombotickú mikroangiopatiu, má miesto opakovaná biopsia. Odporúčania predchádzali publikácii výsledkov REGENCY. Pri hodnotení nového biomarkera pripomínajú, ktorú klinickú neistotu potrebujeme vyriešiť. [4]</p>
<p>Najväčšiu hodnotu by malo vyšetrenie vtedy, keby medzi pacientmi s podobnou proteinúriou a filtráciou pomohlo včas rozlíšiť tých, ktorým sa funkcia obličiek dlhodobo zachová, od tých, ktorým bude ďalej klesať. Na to treba overiť pridanú prognostickú hodnotu zmeny uEGF v nezávislom súbore pacientov s lupusovou nefritídou. Kým ju nepoznáme, vzostup uEGF počas liečby obinutuzumabom zostáva zaujímavým údajom o možnej odpovedi tubulov. O ústupe aktívnej nefritídy u konkrétneho pacienta sám nerozhodne. [1, 3, 4]</p>
<h2>Literatúra</h2>
<p><small><em>1. Holly J Clarke, Ben Lanza, Peiqing Yu, William F Pendergraft, Theodore A Omachi, Harini Raghu, Juan M Mejia-Vilet, Rachel B Jones, Brad H Rovin. The Relationship of Urine Epidermal Growth Factor and Kidney Response to Treatment in Lupus Nephritis: Post Hoc Analysis of the REGENCY Trial of Obinutuzumab. Kidney international. Online 11. 12. 2026. <a href="https://doi.org/10.1016/j.kint.2026.12.001" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2026.12.001</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43172406/" target="_blank" rel="noopener noreferrer">PubMed 43172406</a> · <a href="https://www.sciencedirect.com/science/article/pii/S0085253826010549" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>2. Richard A Furie, Brad H Rovin, Jay P Garg, Mittermayer B Santiago, Gustavo Aroca-Martínez, Adolfina Elizabeth Zuta Santillán, Damaris Alvarez, Cleyber Navarro Sandoval, Alexander M Lila, James A Tumlin, Amit Saxena, Fedra Irazoque Palazuelos, Harini Raghu, Bongin Yoo, Imran Hassan, Elsa Martins, Himanshi Sehgal, Petra Kirchner, Jorge Ross Terres, Theodore A Omachi, Thomas Schindler, William F Pendergraft, Ana Malvar, REGENCY Trial Investigators. Efficacy and Safety of Obinutuzumab in Active Lupus Nephritis. The New England journal of medicine. 2025;392(15):1471-1483. <a href="https://doi.org/10.1056/NEJMoa2410965" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2410965</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39927615/" target="_blank" rel="noopener noreferrer">PubMed 39927615</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2410965" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>3. Wenjun Ju, Viji Nair, Shahaan Smith, Li Zhu, Kerby Shedden, Peter X K Song, Laura H Mariani, Felix H Eichinger, Celine C Berthier, Ann Randolph, Jennifer Yi-Chun Lai, Yan Zhou, Jennifer J Hawkins, Markus Bitzer, Matthew G Sampson, Martina Thier, Corinne Solier, Gonzalo C Duran-Pacheco, Guillemette Duchateau-Nguyen, Laurent Essioux, Brigitte Schott, Ivan Formentini, Maria C Magnone, Maria Bobadilla, Clemens D Cohen, Serena M Bagnasco, Laura Barisoni, Jicheng Lv, Hong Zhang, Hai-Yan Wang, Frank C Brosius, Crystal A Gadegbeku, Matthias Kretzler, ERCB, C-PROBE, NEPTUNE, and PKU-IgAN Consortium. Tissue transcriptome-driven identification of epidermal growth factor as a chronic kidney disease biomarker. Science translational medicine. 2015;7(316):316ra193. <a href="https://doi.org/10.1126/scitranslmed.aac7071" target="_blank" rel="noopener noreferrer">DOI 10.1126/scitranslmed.aac7071</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/26631632/" target="_blank" rel="noopener noreferrer">PubMed 26631632</a> · <a href="https://www.science.org/doi/10.1126/scitranslmed.aac7071" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>4. Kidney Disease: Improving Global Outcomes (KDIGO) Lupus Nephritis Work Group. KDIGO 2024 Clinical Practice Guideline for the management of LUPUS NEPHRITIS. Kidney international. 2024;105(1S):S1-S69. <a href="https://doi.org/10.1016/j.kint.2023.09.002" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.09.002</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38182286/" target="_blank" rel="noopener noreferrer">PubMed 38182286</a> · <a href="https://www.sciencedirect.com/science/article/pii/S0085253823006270" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'mocovy-egf-obinutuzumab-lupusova-nefritida',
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
