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
    'title' => 'Blokáda endotelínu pri ochoreniach obličiek. Kedy pokles proteinúrie sprevádza aj pomalšia strata filtrácie?',
    'slug' => 'endotelin-proteinuria-a-pokles-filtracie',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Výsledky štúdií SONAR, PROTECT a DUPLEX sa líšia podľa základnej choroby, výberu pacientov aj toho, od ktorého dňa sa hodnotil pokles glomerulovej filtrácie.',
    'content' => <<<'HTML'
<p>Pri kontrole po zmene liečby glomerulopatie často poznáme výsledok vyšetrenia moču skôr, než máme dosť meraní na posúdenie vývoja funkcie obličiek. Ak proteinúria výrazne klesla, máme dôvod hovoriť o odpovedi na liečbu. O koľko sa tým oddiali zlyhanie obličiek, však z tejto odpovede nevyčítame. Pri antagonistoch endotelínových receptorov máme na to mimoriadne názorný príklad. Pri fokálnej segmentovej glomeruloskleróze sa rozdiel v proteinúrii medzi liečebnými skupinami udržal aj v čase, keď sa už dal posúdiť sklon krivky glomerulovej filtrácie. V tomto druhom ukazovateli štúdia rozdiel nepreukázala. [1, 4]</p>
<p>Fotini Iatridi a spoluautorky v časopise Nephron rozoberajú, ako sa menil výber molekúl aj pacientov. Pre nefrológa má osobitný význam ešte jedna zmena. Kým pri diabetickej chorobe obličiek sa skúšalo pridanie selektívneho antagonistu k doterajšej liečbe, v štúdiách glomerulopatií porovnávali dve aktívne liečby. Rozdiel oproti placebu a dodatočný prínos oproti účinnému sartanu majú odlišný klinický význam. [1, 2, 3, 4]</p>
<figure><img src="img/endotelin-proteinuria-a-pokles-filtracie.webp" alt="Váhy s kvapkou vody a tabletou symbolizujú riziko retencie tekutín pri liečbe." width="1600" height="1000" loading="lazy"></figure>
<h2>Účinok na glomerulus a hospodárenie so sodíkom</h2>
<p>Endotelín 1 je silný vazokonstriktor. Prehľad pripisuje veľkú časť priaznivého pôsobenia na albuminúriu a glomerulové poškodenie blokáde endotelínového receptora typu A. Pri hodnotení účinku treba súčasne sledovať hospodárenie so sodíkom. Retencia sodíka a následné zväčšenie objemu extracelulárnej tekutiny môžu obmedziť použiteľnosť lieku práve u pacienta s priaznivou odpoveďou v moči. [1]</p>
<p>V ambulancii by preto pri tej istej kontrole mali zaznieť dve samostatné otázky. Ako sa zmenilo vylučovanie bielkovín? Ako pacient znáša objemovú záťaž? Pri vzostupe hmotnosti, nových opuchoch či dýchavici by bolo chybou považovať pokles albuminúrie za dostatočný dôkaz priaznivého celkového vývoja. Dôvod na takúto obozretnosť poskytuje už spôsob, akým výskumníci zostavili populáciu štúdie SONAR. [1, 2]</p>
<h2>SONAR vyberala pacientov aj podľa odpovede na liek</h2>
<p>Do štúdie vstupovali dospelí s diabetom 2. typu, odhadovanou glomerulovou filtráciou (eGFR) 25 až 75 ml/min/1,73 m² a pomerom albumínu ku kreatinínu v moči 300 až 5 000 mg/g. Už pred vstupom dostávali inhibítor renínovo-angiotenzínového systému v maximálnej schválenej alebo tolerovanej dávke. V úvodnom období užívali atrasentan. Pre hlavnú analýzu vybrali pacientov, u ktorých pomer albumínu ku kreatinínu klesol aspoň o 30 % a pritom sa u nich nerozvinula významná retencia tekutín. [2]</p>
<p>Randomizácia v tejto skupine odpovedá na veľmi praktickú otázku. Ak už pacient preukázal odpoveď aj prijateľnú toleranciu, čo získa pokračovaním liečby? Pri mediáne sledovania 2,2 roka nastalo pretrvávajúce zdvojnásobenie koncentrácie kreatinínu v sére alebo zlyhanie obličiek u 79 z 1 325 pacientov pri atrasentane (6,0 %) a u 105 z 1 323 pri placebe (7,9 %). Pomer rizík bol 0,65 s 95 % intervalom spoľahlivosti 0,49 až 0,88 (p = 0,0047). Do definície zdvojnásobenia kreatinínu patrilo pretrvávanie nálezu aspoň 30 dní. [2]</p>
<p>Absolútne podiely udalostí sa môžu na prvý pohľad zdať prekvapivo nízke vzhľadom na vstupnú albuminúriu. Pri prenose výsledku na vlastnú populáciu však nemožno preskočiť výber pred randomizáciou. V čase prvého predpisu ešte nevieme, do ktorej skupiny bude pacient patriť. Výsledok u pacientov s doloženou odpoveďou nemožno použiť ako odhad prínosu pre každého, kto spĺňa vstupné laboratórne kritériá.</p>
<p>Ani po takomto výbere nezmizli nežiaduce účinky. Pri atrasentane autori častejšie zaznamenali retenciu tekutín a anémiu. Pre srdcové zlyhávanie hospitalizovali 47 pacientov pri atrasentane a 34 pri placebe. Pomer rizík 1,33 mal 95 % interval spoľahlivosti od 0,85 do 2,07. Počet príhod nepostačoval na presvedčivý záver o rozdiele. Horná hranica intervalu pritom pripúšťa aj klinicky závažné zvýšenie rizika. [2]</p>
<h2>PROTECT a význam prvých týždňov liečby</h2>
<p>Pri nefropatii s depozitmi imunoglobulínu A (IgA nefropatii) porovnávala štúdia PROTECT sparsentan s irbesartanom. Sparsentan zasahuje súčasne do signalizácie endotelínu aj angiotenzínu II. Irbesartan bol porovnávacím liekom v samostatnej skupine. Pri čítaní výsledkov má tento detail bezprostredný význam pre pochopenie liečebnej schémy. Štúdia neskúšala pridanie sparsentanu k irbesartanu. [1, 3]</p>
<p>Od 6. do 110. týždňa klesala eGFR pri sparsentane priemerne o 2,7 a pri irbesartane o 3,8 ml/min/1,73 m² za rok. Rozdiel 1,1 ml/min/1,73 m² za rok mal 95 % interval spoľahlivosti 0,1 až 2,1 (p = 0,037). Pri započítaní obdobia od prvého dňa bol rozdiel 1,0 ml/min/1,73 m² za rok, s intervalom od −0,03 do 1,94 (p = 0,058). [3]</p>
<p>Bodové odhady sú si blízke. Rozdeliť ich na dôkaz účinnosti a dôkaz neúčinnosti podľa toho, na ktorú stranu hranice štatistickej významnosti pripadla hodnota p, by bolo zavádzajúce. Sklon od prvého dňa zahŕňa aj začiatočnú zmenu filtrácie. Neskorší sklon lepšie vystihuje ďalší priebeh po tomto období. Pre pacienta, ktorému liek práve nasadzujeme, má význam aj veľkosť počiatočnej zmeny. Pre odhad ďalšieho vývoja pri už ustálenej liečbe nás osobitne zaujíma neskorší úsek.</p>
<p>Kombinovaný ukazovateľ zlyhania obličiek dosiahlo 18 z 202 pacientov pri sparsentane a 26 z 202 pri irbesartane. Odhad relatívneho rizika 0,7 s 95 % intervalom spoľahlivosti 0,4 až 1,2 ilustruje, koľko neistoty zostáva pri malom počte príhod aj v štúdii s presvedčivým antiproteinurickým účinkom. [3]</p>
<h2>Čo sa pri fokálnej segmentovej glomeruloskleróze nepotvrdilo</h2>
<p>V štúdii DUPLEX randomizovali 371 pacientov. Na splnenie kritéria čiastočnej remisie v 36. týždni musel pomer bielkovín ku kreatinínu v moči klesnúť o viac ako 40 % a súčasne dosiahnuť najviac 1,5 g/g. Obe podmienky splnilo 42,0 % pacientov pri sparsentane a 26,0 % pri irbesartane (p = 0,009). Relatívna aj absolútna podmienka sú dôležité. Pri veľmi vysokej východiskovej proteinúrii môže aj veľký percentuálny pokles zanechať značnú reziduálnu stratu bielkovín. [4]</p>
<p>V záverečnej analýze v 108. týždni bol rozdiel v celkovom sklone eGFR len 0,3 ml/min/1,73 m² za rok (95 % interval spoľahlivosti −1,7 až 2,4). Pri hodnotení od 6. týždňa dosiahol 0,9 ml/min/1,73 m² za rok (−1,3 až 3,0). Ani po vynechaní úvodného obdobia sa teda rozdiel spoľahlivo nepreukázal. Oba intervaly pripúšťajú priaznivý aj nepriaznivý rozdiel. Štúdia tým nepreukázala rovnocennosť liekov. [4]</p>
<h2>Ako zaznamenať odpoveď na liečbu</h2>
<p>Pri hodnotení jedného pacienta má zmysel uviesť v správe použitý močový ukazovateľ, východiskovú hodnotu, čas od zmeny liečby a aktuálnu hodnotu. Pomer albumínu ku kreatinínu v štúdii SONAR a pomer celkových bielkovín ku kreatinínu v štúdii DUPLEX nemožno pri preberaní kritérií odpovede zamieňať. Rovnako dôležité je vyznačiť v časovom priebehu eGFR začiatok liečby a oddeliť skorú zmenu od nasledujúceho trendu. [2, 3, 4]</p>
<p>Najpresnejší záver sa potom dá vyjadriť aj bez prognostického prísľubu. Vieme, akú proteinúriu sa podarilo dosiahnuť, pri akej tolerancii a ako sa odvtedy vyvíja filtrácia. Ak je sledovanie krátke, otázka zachovania funkcie obličiek ostáva otvorená. Práve rozdiel medzi výsledkami PROTECT a DUPLEX ukazuje, prečo na ňu potrebujeme údaje osobitne pre každú glomerulopatiu.</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><small><em>Fotini Iatridi, Marieta Theodorakopoulou, Panagiota Anyfanti. Endothelin receptor antagonists for chronic kidney disease. Nephron. 2026 (online):adtag027. <a href="https://doi.org/10.1159/nef/adtag027" target="_blank" rel="noopener noreferrer">DOI 10.1159/nef/adtag027</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43179240/" target="_blank" rel="noopener noreferrer">PubMed 43179240</a> · <a href="https://academic.oup.com/nef/advance-article/doi/10.1159/nef/adtag027/9229957" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Hiddo J L Heerspink, Hans-Henrik Parving, Dennis L Andress, George Bakris, Ricardo Correa-Rotter, Fan-Fan Hou, Dalane W Kitzman, Donald Kohan, Hirofumi Makino, John J V McMurray, Joel Z Melnick, Michael G Miller, Pablo E Pergola, Vlado Perkovic, Sheldon Tobe, Tingting Yi, Melissa Wigderson, Dick de Zeeuw, SONAR Committees and Investigators. Atrasentan and renal events in patients with type 2 diabetes and chronic kidney disease (SONAR): a double-blind, randomised, placebo-controlled trial. Lancet. 2019;393(10184):1937-1947. <a href="https://doi.org/10.1016/S0140-6736(19)30772-X" target="_blank" rel="noopener noreferrer">DOI 10.1016/S0140-6736(19)30772-X</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30995972/" target="_blank" rel="noopener noreferrer">PubMed 30995972</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S014067361930772X" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Brad H Rovin, Jonathan Barratt, Hiddo J L Heerspink, Charles E Alpers, Stewart Bieler, Dong-Wan Chae, Ulysses A Diva, Jürgen Floege, Loreto Gesualdo, Jula K Inrig, Donald E Kohan, Radko Komers, Laura Ann Kooienga, Richard Lafayette, Bart Maes, Robert Małecki, Alex Mercer, Irene L Noronha, Se Won Oh, Chen Au Peh, Manuel Praga, Priscila Preciado, Jai Radhakrishnan, Michelle N Rheault, William E Rote, Sydney C W Tang, Vladimir Tesar, Howard Trachtman, Hernán Trimarchi, James A Tumlin, Muh Geot Wong, Vlado Perkovic, DUPRO steering committee and PROTECT Investigators. Efficacy and safety of sparsentan versus irbesartan in patients with IgA nephropathy (PROTECT): 2-year results from a randomised, active-controlled, phase 3 trial. Lancet. 2023;402(10417):2077-2090. <a href="https://doi.org/10.1016/S0140-6736(23)02302-4" target="_blank" rel="noopener noreferrer">DOI 10.1016/S0140-6736(23)02302-4</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37931634/" target="_blank" rel="noopener noreferrer">PubMed 37931634</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0140673623023024" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Michelle N Rheault, Charles E Alpers, Jonathan Barratt, Stewart Bieler, Pietro Canetta, Dong-Wan Chae, Gaia Coppock, Ulysses Diva, Loreto Gesualdo, Hiddo J L Heerspink, Jula K Inrig, Gianna M Kirsztajn, Donald Kohan, Radko Komers, Laura A Kooienga, Kenneth Lieberman, Alex Mercer, Irene L Noronha, Vlado Perkovic, Jai Radhakrishnan, William Rote, Brad Rovin, Vladimir Tesar, Hernán Trimarchi, James Tumlin, Muh Geot Wong, Howard Trachtman, DUPRO Steering Committee and DUPLEX Investigators. Sparsentan versus Irbesartan in Focal Segmental Glomerulosclerosis. N Engl J Med. 2023;389(26):2436-2445. <a href="https://doi.org/10.1056/NEJMoa2308550" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2308550</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37921461/" target="_blank" rel="noopener noreferrer">PubMed 37921461</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2308550" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_endotelin-proteinuria-a-pokles-filtracie_article',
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
