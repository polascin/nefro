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
    'title' => 'Včasný záchyt chronickej choroby obličiek od prvého nálezu po rozhodnutie o liečbe',
    'slug' => 'vcasny-zachyt-chronickej-choroby-obliciek-od-nalezu-po-liecbu',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Výťažnosť cieleného skríningu závisí od toho, koho vyšetríme, či spolu s filtráciou stanovíme albuminúriu a ako overíme trvanie nálezu. Až potom možno posúdiť prenosnosť výsledkov klinických skúšaní.',
    'content' => <<<'HTML'
<p>Pri prvom vyšetrení človeka s diabetom môže byť odhadovaná glomerulová filtrácia v zachovanom rozpätí a v moči už môže byť zvýšené množstvo albumínu. U iného pacienta zistíme po prekonanom hnačkovom ochorení zvýšený kreatinín a bez predchádzajúcich výsledkov nevieme, ako dlho zmena trvá. V prvom prípade sa pri obmedzení vyšetrenia na krv môže ochorenie prehliadnuť. V druhom sa môže prechodná porucha funkcie predčasne označiť za chronickú.</p>
<p>Oba príklady ukazujú, prečo je pri hodnotení programu včasného záchytu potrebné vedieť, čo sa stalo po prvom odbere. Údaj o počte abnormálnych výsledkov ešte nehovorí, u koľkých ľudí sa potvrdila chronická choroba obličiek a u koľkých sa na základe nálezu zmenila liečba. [1, 2]</p>
<h2>Ako veľmi záleží na výbere vyšetrenia</h2>
<p>Korsa a spolupracovníci do systematického prehľadu zaradili 24 prospektívnych štúdií z 11 krajín. Venovali sa dospelým v primárnej starostlivosti, u ktorých bol známy aspoň jeden rizikový faktor chronickej choroby obličiek. Výsledky preto opisujú cielené vyšetrenie rizikových osôb. Pri pozvaní celej dospelej populácie bez ohľadu na riziko by sa zmenilo aj zastúpenie ľudí s dovtedy nerozpoznanou chorobou. [1]</p>
<p>Odhadovanú glomerulovú filtráciu používali v 22 štúdiách, pomer albumínu ku kreatinínu v moči v 14 a vyšetrenie moču diagnostickým prúžkom v deviatich. Jednotlivé postupy sa mohli kombinovať. Rozdiely sa týkali aj rovníc na odhad filtrácie, hraníc pozitivity a samotnej definície choroby. Autori preto nevypočítali spoločný odhad výťažnosti skríningu. [1]</p>
<p>Podiel ľudí so zníženou funkciou obličiek alebo s prejavmi ich poškodenia sa pohyboval od 2,9 do 56 %. Pri potvrdenej chronickej chorobe obličiek uvádzali štúdie rozpätie 4,4 až 17,1 %. Krajné hodnoty pochádzajú z rôznych súborov. Nemožno ich navzájom odčítať a z výsledku odhadovať podiel falošných poplachov po prvom vyšetrení. Na takýto výpočet by sme potrebovali vedieť, ako dopadlo kontrolné vyšetrenie každého človeka s pozitívnym nálezom. [1]</p>
<figure><img src="img/vcasny-zachyt-chronickej-choroby-obliciek-od-nalezu-po-liecbu.webp" alt="Nádobka so vzorkou moču vedľa skúmavky s oddelenými zložkami krvi na laboratórnom stole." width="1600" height="1000" loading="lazy"></figure>
<h2>Dve vyšetrenia s odlišnou výpovednou hodnotou</h2>
<p>Iniciatíva Kidney Disease: Improving Global Outcomes (KDIGO) v odporúčaniach z roku 2024 uvádza, že u ľudí s rizikom chronickej choroby obličiek aj u ľudí s už známou chorobou treba hodnotiť vylučovanie albumínu močom aj glomerulovú filtráciu. Odhadovaná glomerulová filtrácia (eGFR, z anglického estimated glomerular filtration rate) sa u dospelých v úvode stanovuje zo sérového kreatinínu. Pri dostupnosti cystatínu C dokument odporúča zaradiť pacienta do kategórie filtrácie podľa kombinovaného odhadu z oboch markerov. [2]</p>
<p>Pomer albumínu ku kreatinínu v moči (ACR, z anglického albumin-to-creatinine ratio) vyjadruje množstvo albumínu vzhľadom na koncentráciu kreatinínu v tej istej vzorke. Tým sa zmierňuje vplyv rozdielneho zriedenia moču. Výsledok však ovplyvňuje aj množstvo vylúčeného kreatinínu. Pri malej svalovej hmote môže byť rovnaké vylučovanie albumínu spojené s vyšším pomerom. [2]</p>
<p>Pri náhodnom náleze ACR aspoň 3 mg/mmol, v odporúčaniach uvádzanom aj ako 30 mg/g, má nasledovať overenie v prvom rannom moči zo stredného prúdu. Pri hodnotení treba zohľadniť okolnosti odberu vrátane menštruácie, telesnej záťaže alebo močovej infekcie. Pozitívny semikvantitatívny výsledok je dôvodom na kvantitatívne vyšetrenie. [2]</p>
<h2>Čo môže potvrdiť chronicitu už pri prvej návšteve</h2>
<p>Podľa KDIGO má odchýlka štruktúry alebo funkcie obličiek s dôsledkami pre zdravie trvať najmenej tri mesiace. Začiatok tohto obdobia sa nemusí zhodovať s prvým vyšetrením v nefrologickej ambulancii. Ak sú v dokumentácii k dispozícii staršie výsledky filtrácie, albuminúrie alebo močového sedimentu, môžu pomôcť doložiť trvanie nálezu ešte pred odoslaním k špecialistovi. O chronicite môže svedčiť aj zmenšenie obličiek, stenčenie kôry alebo nález fibrózy a atrofie v biopsii. [2]</p>
<p>Ak staršie údaje chýbajú, význam opakovaného vyšetrenia závisí aj od času, ktorý uplynul medzi odbermi. Skorá kontrola kreatinínu pri podozrení na akútne poškodenie odpovedá na otázku, či sa funkcia práve zhoršuje alebo obnovuje. Neskoršia kontrola pomáha preukázať pretrvávanie poruchy. Čakať na splnenie časového kritéria chronicity pri rýchlom vzostupe kreatinínu by znamenalo zameniť účel oboch kontrol. [2]</p>
<h2>Kedy má nález dôsledky pre liečbu</h2>
<p>Rozdiel medzi skríningom a klinickým skúšaním dobre vidno na štúdii EMPA-KIDNEY s empagliflozínom. Pri eGFR aspoň 20 a menej ako 45 ml/min/1,73 m² nebolo podmienkou zaradenia dosiahnutie určenej minimálnej albuminúrie. Pri eGFR aspoň 45 a menej ako 90 ml/min/1,73 m² však musel ACR dosahovať aspoň 200 mg/g. Bez vyšetrenia moču teda pri vyššej filtrácii nevieme, či by pacient splnil tieto vstupné kritériá. [3]</p>
<p>Do štúdie randomizovali 6 609 pacientov. Počas sledovania s mediánom dva roky sa progresia choroby obličiek alebo úmrtie z kardiovaskulárnej príčiny vyskytli u 13,1 % pacientov užívajúcich empagliflozín a u 16,9 % pacientov užívajúcich placebo. Pomer rizík bol 0,72 (95 % interval spoľahlivosti 0,64 až 0,82). Výsledok sa vzťahuje na kombinovaný ukazovateľ v populácii so známou chorobou a rizikom progresie. Z týchto údajov nemožno odvodiť rovnaký absolútny prínos liečby pre každého človeka s prvým zvýšeným ACR. [3]</p>
<p>Štúdia zároveň neprideľovala ľudí náhodne na skríning a na bežnú starostlivosť. Účinnosť liečby vo vybranej skupine preto sama osebe nedokazuje účinnosť konkrétneho programu vyhľadávania choroby. Tá závisí aj od toho, koho sa podarí pozvať, kto príde na opakovaný odber a či sa potvrdený výsledok premietne do ďalšej starostlivosti. [1, 3]</p>
<h2>Čo má zostať v dokumentácii</h2>
<p>Pri odovzdaní pacienta medzi všeobecným lekárom, internistom a nefrológom má väčšiu hodnotu časový rad výsledkov než izolované označenie štádia choroby. K dátumu odberu patrí koncentrácia kreatinínu, použitý odhad filtrácie, ACR s jednotkou, okolnosti prípadného akútneho ochorenia a údaj, či sa nález potvrdil. Pri chýbajúcom výsledku je užitočné rozlíšiť, či sa vyšetrenie vôbec neindikovalo, alebo sa pacient na kontrolu nedostavil.</p>
<p>Pre hodnotenie vlastnej ambulancie tak možno sledovať celý priebeh od výberu rizikových osôb cez vyšetrenie krvi a moču až po potvrdenie diagnózy a rozhodnutie o liečbe. Ak sa väčšina pacientov stratí zo sledovania medzi prvým pozitívnym nálezom a jeho overením, ďalšie rozšírenie počtu úvodných odberov tento problém samo nevyrieši. Práve rozdiely v postupoch po skríningu obmedzujú aj porovnateľnosť doterajších štúdií. [1, 2]</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><small><em>Ayana Korsa, Wubshet Tesfaye, Kamal Sud, Ines Krass, Ronald L Castelino. Risk Factor-Based Screening for Early Detection of Chronic Kidney Disease in Primary Care Settings: A Systematic Review. Kidney Med. 2025;7(4):100979. <a href="https://doi.org/10.1016/j.xkme.2025.100979" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.xkme.2025.100979</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40166055/" target="_blank" rel="noopener noreferrer">PubMed 40166055</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2590059525000159" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group (Paul E. Stevens, Sofia B. Ahmed, Juan Jesus Carrero, Bethany Foster, Anna Francis, Rasheeda K. Hall, Will G. Herrington, Guy Hill, Lesley A. Inker, Rümeyza Kazancıoğlu, Edmund Lamb, Peter Lin, Magdalena Madero, Natasha McIntyre, Kelly Morrow, Glenda Roberts, Dharshana Sabanayagam, Elke Schaeffner, Michael Shlipak, Rukshana Shroff, Navdeep Tangri, Teerawat Thanachayanont, Ifeoma Ulasi, Germaine Wong, Chih-Wei Yang, Luxia Zhang, Adeera Levin). KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney Int. 2024;105(4S):S117-S314. <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed 38490803</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253823007664" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>The EMPA-KIDNEY Collaborative Group, William G Herrington, Natalie Staplin, Christoph Wanner, Jennifer B Green, Sibylle J Hauske, Jonathan R Emberson, David Preiss, Parminder Judge, Kaitlin J Mayne, Sarah Y A Ng, Emily Sammons, Doreen Zhu, Michael Hill, Will Stevens, Karl Wallendszus, Susanne Brenner, Alfred K Cheung, Zhi-Hong Liu, Jing Li, Lai Seong Hooi, Wen Liu, Takashi Kadowaki, Masaomi Nangaku, Adeera Levin, David Cherney, Aldo P Maggioni, Roberto Pontremoli, Rajat Deo, Shinya Goto, Xavier Rossello, Katherine R Tuttle, Dominik Steubl, Michaela Petrini, Dan Massey, Jens Eilbracht, Martina Brueckmann, Martin J Landray, Colin Baigent, Richard Haynes. Empagliflozin in Patients with Chronic Kidney Disease. N Engl J Med. 2023;388(2):117-127. <a href="https://doi.org/10.1056/NEJMoa2204233" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2204233</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36331190/" target="_blank" rel="noopener noreferrer">PubMed 36331190</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2204233" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_vcasny-zachyt-chronickej-choroby-obliciek-od-nalezu-po-liecbu_article',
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
