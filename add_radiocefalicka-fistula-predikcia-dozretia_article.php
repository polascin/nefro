<?php

declare(strict_types=1);

if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

$articles = [[
    'title' => 'Dá sa pred operáciou odhadnúť, či rádiocefalická fistula dozreje bez ďalšieho výkonu?',
    'slug' => 'radiocefalicka-fistula-predikcia-dozretia',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'V jednom centre dozrelo do roka bez ďalšieho výkonu 230 z 352 rádiocefalických fistúl. Predoperačný model využíva vek, koronárnu chorobu a priemer žily. Mimo pôvodného pracoviska ho zatiaľ neoverili.',
    'content' => <<<'HTML'
<p>Pri ultrasonografickom mapovaní ciev pred vytvorením rádiocefalickej fistuly nás zaujíma, či máme na zápästí vhodnú tepnu a žilu. Pacienta zaujíma aj to, či sa cez vytvorenú fistulu bude dať dialyzovať v čase, keď to bude potrebovať. Medzi priaznivým anatomickým nálezom a prvou spoľahlivou dialýzou je ešte niekoľko rozhodnutí, ktoré predoperačné vyšetrenie nemôže obsiahnuť.</p>
<p>Pin-Chao Feng a spolupracovníci sa pokúsili odhadnúť pravdepodobnosť dozretia bez ďalšieho výkonu z údajov dostupných pred operáciou. V retrospektívnom súbore jedného pracoviska vybrali vek, prítomnosť koronárnej choroby a priemer žily. Výsledkom je nomogram a bodové skóre. Samotní autori ho považujú za predbežný nástroj na plánovanie prístupu a výslovne odmietajú jeho použitie na vylúčenie pacienta z operácie. [1]</p>
<figure><img src="img/radiocefalicka-fistula-predikcia-dozretia.webp" width="1600" height="1000" alt="Ultrasonografické vyšetrenie ciev na predlaktí pri zápästí lineárnou sondou." loading="lazy"></figure>
<h2>Čo znamená úspech do jedného roka</h2>
<p>Do súboru zaradili 352 primárne vytvorených rádiocefalických artériovenóznych fistúl. Pri vstupe zaznamenali klinické charakteristiky pacientov a priemery ciev pri duplexnej ultrasonografii. Za úspech považovali dozretie bez dodatočného výkonu podľa klinických a ultrasonografických kritérií v priebehu jedného roka. Splnilo ich 230 fistúl, teda 65,3 %. [1]</p>
<p>Pri hodnotení ostatných fistúl by bolo chybou stotožniť nedosiahnutie tohto výsledku s definitívnou stratou prístupu. Ďalší výkon môže umožniť použitie pôvodnej fistuly. Naopak, aj prístup, ktorý napokon dozreje spontánne, môže byť pre pacienta odkázaného na katéter k dispozícii neskoro. Ročný ukazovateľ nerozlišuje, koľko dialýz musel pacient medzitým absolvovať cez katéter.</p>
<p>V abstrakte sa neuvádza podrobná definícia úspešnej punkcie, požadovaný počet dialýz ani konkrétne ultrasonografické prahy. Chýbajú tiež údaje o tom, ako sa hodnotili pacienti, ktorí ešte počas sledovania nezačali dialyzačnú liečbu. Pri porovnávaní s vlastným pracoviskom preto nestačí zistiť, koľko fistúl sa do roka používalo. Treba porovnať aj pravidlá, podľa ktorých sa jednotlivým pacientom priradil výsledok. [1]</p>
<h2>Ako vzniklo skóre</h2>
<p>Autori najprv posúdili vzťah jednotlivých premenných k dozretiu. Vybrané premenné vložili do viacpremenného modelu logistickej regresie a postupne ich spätne vyraďovali. Vo výslednom modeli zostali vyšší vek, koronárna choroba a menší priemer žily. Diabetes mellitus mal štatisticky významný vzťah k výsledku iba pri samostatnom hodnotení. [1]</p>
<p>Vyradenie diabetu pri tomto postupe nevylučuje jeho vzťah k stavu ciev. Ak časť informácie súvisiacej s diabetom nesú už zaznamenané cievne zmeny alebo prítomnosť koronárnej choroby, samotný údaj o diagnóze nemusí ďalej významne zlepšiť predpoveď. Toto možné vysvetlenie by bolo potrebné preveriť v pôvodných údajoch.</p>
<p>Model autori vyjadrili aj ako 15-bodové skóre. Vnútorné overenie urobili pomocou 1 000 opakovaných výberov s vrátením z pôvodného súboru, metódou bootstrap. Takýto postup umožňuje posúdiť, nakoľko môže byť úspešnosť predpovede pri hodnotení na vlastných údajoch nadhodnotená. Pri každom opakovaní však vychádzame z rovnakého okruhu pacientov a rovnakých postupov pracoviska. [1]</p>
<h2>Prečo výsledok 71,7 % nie je osobnou prognózou</h2>
<p>Plocha pod krivkou vyjadrujúcou vzťah citlivosti a podielu falošne pozitívnych výsledkov pri rôznych rozhodovacích prahoch dosiahla 71,7 %. Ide o schopnosť modelu správne zoradiť dvojicu pacientov s odlišným výsledkom podľa predpovedanej pravdepodobnosti. Tento údaj neznamená, že vyšetrený pacient má 71,7 % pravdepodobnosť úspechu ani že model správne rozhodol o rovnakom percente operácií. [1]</p>
<p>Inú vlastnosť vyjadruje kalibrácia. Ak pacientom s podobným skóre priradíme určitú pravdepodobnosť dozretia, zaujíma nás, či sa v príslušnej skupine pozoruje približne taký podiel úspechov. Autori nenašli dôkaz o nesprávnej kalibrácii vo vlastnom súbore. Abstrakt neposkytuje interval spoľahlivosti diskriminačnej schopnosti ani údaje o kalibrácii v inom centre. Neuvádza ani všetky podklady potrebné na spoľahlivé zostavenie kalkulačky. [1]</p>
<h2>Čo pridáva ultrasonografia</h2>
<p>Americké odporúčania Kidney Disease Outcomes Quality Initiative (KDOQI) navrhujú predoperačné ultrasonografické mapovanie najmä pri zvýšenom riziku zlyhania prístupu. Odporúčanie je podmienené a kvalita dôkazov nízka. Vzťah priemeru žily k prognóze a prínos rutinného vyšetrenia každého kandidáta sú samostatné otázky. [2]</p>
<p>V systematickom prehľade troch randomizovaných štúdií so 402 pacientmi sa fistulu podarilo začať používať u 174 z 214 pacientov po ultrasonografickom mapovaní a u 130 zo 188 pacientov po klinickom vyšetrení. Súhrnný pomer šancí bol 1,96 (p = 0,11). Výsledok pripúšťal prínos mapovania, veľkosť účinku však zostala neistá. Navyše sa hodnotilo začatie používania fistuly, kým Fengova skupina hodnotila dozretie bez ďalšieho výkonu. [3]</p>
<p>Po operácii už máme informáciu o tom, ako cievy na vytvorenie spojky zareagovali. V multicentrickej štúdii Hemodialysis Fistula Maturation u 602 pacientov odhadovali pravdepodobnosť klinického dozretia podľa prietoku, priemeru a hĺbky fistuly. Pri predpovedi dozretia bez intervencie bola po krížovom overení plocha pod krivkou na prvý deň 0,69, po dvoch týždňoch 0,74 a po šiestich týždňoch 0,79. Takéto merania sa už nedajú použiť pri pôvodnom výbere miesta operácie. Môžu však podstatne zmeniť odhad ďalšieho priebehu. [4]</p>
<h2>Čo by muselo overiť ďalšie pracovisko</h2>
<p>Prvým krokom externej validácie by bolo použiť pôvodné skóre v nezmenenej podobe. Ak si pracovisko pri prvom hodnotení upraví body podľa svojich výsledkov a až potom na tom istom súbore posúdi úspešnosť predpovede, bude už hodnotiť vlastnú úpravu modelu. Stratí možnosť zistiť, ako sa pôvodný výpočet osvedčil u jeho pacientov.</p>
<p>Pri ultrasonografickom meraní treba osobitne overiť miesto merania priemeru žily, polohu končatiny a podmienky jej naplnenia. Rozhodujúce bude aj to, na základe čoho dostal pacient ponuku operácie. Ak pracovisko pacientov s menším priemerom žily na rádiocefalickú fistulu prakticky vôbec neodosiela, bude mať málo príležitostí overiť predpoveď práve v skupine, v ktorej sa pri výbere prístupu najviac váha.</p>
<p>Napokon treba oddeliť výsledok predpovede od následkov jej použitia. Ak rizikovejších pacientov vyšetríme skôr a včasnou intervenciou umožníme pravidelnú dialýzu cez vlastnú fistulu, môžeme im pomôcť. V ukazovateli dozretia bez intervencie však každý takýto výkon znamená, že pôvodná podmienka úspechu sa už nedá splniť. Užitočnosť modelu pre pacienta by preto mala ďalšia štúdia hodnotiť aj podľa použiteľnosti prístupu a dĺžky závislosti od katétra.</p>
<h2>Rozhodnutie, pri ktorom by predpoveď mohla pomôcť</h2>
<p>Ak máme u pacienta s malým priemerom žily obavu z pomalého dozrievania, vieme ešte pred zákrokom dohodnúť, kto a kedy vyhodnotí ďalší vývoj prístupu. KDOQI uvádza posúdenie dozrievania v období štyroch až šiestich týždňov od vytvorenia fistuly a ďalšie vyšetrenie pri neuspokojivom vývoji. Ide o odborný názor nezávislý od nového skóre. [2]</p>
<p>Na vynechanie rádiocefalickej fistuly by sme potrebovali vedieť aj to, ako by sa tomu istému pacientovi darilo pri inom prístupe. Štúdia zahŕňala ľudí, ktorým rádiocefalickú fistulu skutočne vytvorili. Neporovnávala ich s podobnými pacientmi, u ktorých sa zvolila fistula na ramene alebo cievna protéza. Aj presný odhad pravdepodobnosti dozretia jednej fistuly by preto ešte neurčil, ktorá možnosť bude pre pacienta najvýhodnejšia.</p>
<h2>Literatúra a ďalšie zdroje</h2>
<ol>
<li><small><em>Pin-Chao Feng, Pin-Han Chiu, Shang-Yu Tsai, Yu-Chieh Lu, Sheng-Yueh Yu, Chi-Hsiao Yeh, Ying-Sheng Li. Preoperative predictors of radiocephalic arteriovenous fistula maturation and development of an exploratory risk score: A retrospective cohort study. The Journal of Vascular Access. 2026, publikované online. <a href="https://doi.org/10.1177/11297298261511281" target="_blank" rel="noopener noreferrer">DOI 10.1177/11297298261511281</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43242372/" target="_blank" rel="noopener noreferrer">PubMed 43242372</a> · <a href="https://journals.sagepub.com/doi/10.1177/11297298261511281" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Charmaine E Lok, Thomas S Huber, Timmy Lee, Surendra Shenoy, Alexander S Yevzlin, Kenneth Abreo, Michael Allon, Arif Asif, Brad C Astor, Marc H Glickman, Janet Graham, Louise M Moist, Dheeraj K Rajan, Cynthia Roberts, Tushar J Vachharajani, Rudolph P Valentini, National Kidney Foundation. KDOQI Clinical Practice Guideline for Vascular Access: 2019 Update. American Journal of Kidney Diseases. 2020, 75 (4 Suppl 2), S1 až S164. <a href="https://doi.org/10.1053/j.ajkd.2019.12.001" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2019.12.001</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32778223/" target="_blank" rel="noopener noreferrer">PubMed 32778223</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638619311370" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Chee Siong Wong, Nuala McNicholas, Donagh Healy, Mary Clarke-Moloney, J Calvin Coffey, Pierce A Grace, Stewart R Walsh. A systematic review of preoperative duplex ultrasonography and arteriovenous fistula formation. Journal of Vascular Surgery. 2013, 57 (4), 1129 až 1133. <a href="https://doi.org/10.1016/j.jvs.2012.11.094" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.jvs.2012.11.094</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/23535043/" target="_blank" rel="noopener noreferrer">PubMed 23535043</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0741521412026754" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Michelle L Robbin, Tom Greene, Michael Allon, Laura M Dember, Peter B Imrey, Alfred K Cheung, Jonathan Himmelfarb, Thomas S Huber, James S Kaufman, Milena K Radeva, Prabir Roy-Chaudhury, Yan-Ting Shiu, Miguel A Vazquez, Heidi R Umphrey, Lauren Alexander, Carl Abts, Gerald J Beck, John W Kusek, Harold I Feldman, Hemodialysis Fistula Maturation Study Group. Prediction of Arteriovenous Fistula Clinical Maturation from Postoperative Ultrasound Measurements: Findings from the Hemodialysis Fistula Maturation Study. Journal of the American Society of Nephrology. 2018, 29 (11), 2735 až 2744. <a href="https://doi.org/10.1681/ASN.2017111225" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.2017111225</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30309898/" target="_blank" rel="noopener noreferrer">PubMed 30309898</a> · <a href="https://www.ovid.com/00001751-201811000-00016" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$suppressNewsletter = true;
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'suppress_newsletter' => $suppressNewsletter,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_radiocefalicka-fistula-predikcia-dozretia_article',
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
        exit(1);
    }
    foreach ($result['verified_suppressed'] as $verifiedSlug) {
        echo "$verifiedSlug: 0 avíz v oboch frontoch, bez odkazu vo výbere aj v HTML týždenného prehľadu.\n";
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
