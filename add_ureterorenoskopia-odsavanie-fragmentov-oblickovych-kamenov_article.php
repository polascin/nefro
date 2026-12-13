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
    'title' => 'Odsávanie úlomkov obličkových kameňov pri flexibilnej ureterorenoskopii',
    'slug' => 'ureterorenoskopia-odsavanie-fragmentov-oblickovych-kamenov',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Po rozdrvení kameňa možno odstrániť takmer celý jeho objem a na kontrolnom CT stále vidieť úlomky. Randomizované štúdie ukazujú, prečo záleží na technike odsávania aj definícii úspechu.',
    'content' => <<<'HTML'
<p>V správe z urologického pracoviska sa môže uvádzať, že sa podarilo odstrániť takmer celý objem konkrementu. Na kontrolnom vyšetrení má pritom pacient v dolnom kalichu stále zreteľný úlomok. Obe informácie môžu byť presné. Prvá vyjadruje, koľko z pôvodného kameňa sa odstránilo. Druhá rozhoduje o tom, či pacienta zaradíme medzi ľudí bez akéhokoľvek reziduálneho nálezu.</p>
<p>Tento rozdiel vidno v randomizovanej štúdii ASPIRE. Pri flexibilnej ureterorenoskopii s následným cieleným odsávaním odstránili väčší podiel pôvodného objemu kameňov ako pri štandardnom výkone. Pri prísnej požiadavke, aby na kontrolnej snímke nezostal ani jeden úlomok, sa však výsledky skupín takmer zhodovali. [1]</p>
<h2>Čo sa pri jednotlivých výkonoch odsáva a kadiaľ</h2>
<p>Po rozdrvení kameňa zostávajú v dutom systéme obličky častice rôznej veľkosti. V štúdii ASPIRE použili na výplach a odsávanie samostatný ovládateľný katéter. V iných štúdiách slúži na odvádzanie tekutiny a úlomkov flexibilný prístupový plášť zavedený cez močovod. Ďalšiu skupinu tvoria prístroje s priamym odsávaním cez endoskop. Rozdiely sa týkajú aj toho, do akej miery možno koniec odsávacieho systému nasmerovať k úlomkom v jednotlivých kalichoch. [1, 2, 4]</p>
<p>Pre posúdenie účinku je dôležité vedieť, čo sa medzi porovnávanými skupinami skutočne zmenilo. Pri výmene bežného prístupového plášťa za plášť s odsávaním môže zostať väčšina výkonu podobná. Pri porovnaní s perkutánnym výkonom sa súčasne mení prístup ku kameňu aj spôsob jeho odstránenia. Rozdiel v krvácaní či dĺžke hospitalizácie potom nemožno pripísať samotnému odsávaniu. [2, 3]</p>
<figure><img src="img/ureterorenoskopia-odsavanie-fragmentov-oblickovych-kamenov.webp" alt="Drobné nepravidelné úlomky močového kameňa v plytkej sklenenej miske." width="1600" height="1000" loading="lazy"></figure>
<h2>V štúdii ASPIRE rozhodovala neprítomnosť úlomkov</h2>
<p>Autori randomizovali 123 osôb. Do analýzy účinnosti sa dostalo 101 účastníkov, z nich 46 v skupine s odsávaním a 55 v skupine so štandardnou ureterorenoskopiou. Vstupný priemerný objem kameňov bol napriek náhodnému rozdeleniu väčší v kontrolnej skupine, 713,3 mm³ oproti 485,0 mm³. Pri interpretácii reziduálneho objemu je preto potrebné poznať aj nález pred operáciou. [1]</p>
<p>Na tridsiaty deň hodnotili výsledok natívnou počítačovou tomografiou (CT). Pri požiadavke úplnej neprítomnosti úlomkov splnilo kritérium úspechu 48 % hodnotených pacientov po odsávaní a 49 % po štandardnom výkone. Štúdia splnila vopred určené kritérium, podľa ktorého účinnosť nového postupu nezaostávala za porovnávacím výkonom o viac, než pripúšťal protokol. Takýto výsledok nedokazuje vyššiu pravdepodobnosť úplného odstránenia kameňov. [1]</p>
<p>Priemerný podiel odstráneného objemu dosiahol pri odsávaní 96,9 % a pri štandardnej ureterorenoskopii 92,9 % (p = 0,036). Tento sekundárny výsledok vyjadruje zmenu objemu u jednotlivých pacientov. Veľmi malý úlomok ovplyvní percentuálnu redukciu objemu len málo. Pri hodnotení úplného odstránenia má rovnakú váhu ako podstatne väčší reziduálny kameň. [1]</p>
<p>Samotný najväčší priemer kameňa pritom nevyjadruje, koľko materiálu bude po jeho rozdrvení potrebné odstrániť. Plochý a približne guľovitý konkrement môžu mať rovnaký najväčší rozmer. Ak je kameňov viac, k celkovému objemu prispieva každý z nich. Pri posudzovaní výsledku má preto zmysel zachovať informáciu o počte, lokalizácii aj objeme kameňov namiesto jediného rozmeru najväčšieho z nich.</p>
<h2>Čo sa zmenilo po výmene prístupového plášťa</h2>
<p>V prospektívnej randomizovanej štúdii skupiny RIRSearch zo siedmich centier použili u 79 pacientov bežný prístupový plášť a u 82 flexibilný smerovateľný plášť s odsávaním. Po mesiaci splnilo kritérium neprítomnosti konkrementov podľa protokolu 79,3 % pacientov s odsávaním oproti 63,3 % v kontrolnom ramene (p = 0,041). Pri bežnom plášti však operácia trvala kratšie. [2]</p>
<p>Pri použití plášťa s odsávaním autori častejšie zaznamenali peroperačné krvácanie. V pooperačnom poklese koncentrácie hemoglobínu nezistili štatisticky významný rozdiel. Ide o dva spôsoby hodnotenia odlišných prejavov tej istej komplikácie. Záznam o krvácaní pri výkone ešte neurčuje jeho celkový rozsah. Ani pri porovnaní všetkých pooperačných komplikácií sa nepreukázal štatisticky významný rozdiel. Pri tomto počte operovaných zostáva presnosť odhadu zriedkavých príhod obmedzená. [2]</p>
<h2>Kamene v dolnom kalichu a perkutánny prístup</h2>
<p>V medzinárodnej štúdii FLAME porovnali flexibilnú ureterorenoskopiu so smerovateľným odsávacím plášťom a miniaturizovanú perkutánnu nefrolitotómiu. Zaradili 640 pacientov v 20 centrách. Výber obmedzili na konkrementy dolného pólu obličky s veľkosťou 1 až 2 cm. Práve táto anatomická a veľkostná charakteristika určuje, na ktoré prípady sa výsledok dá preniesť. [3]</p>
<p>Bezprostredne po výkone spĺňalo kritérium úspechu po zaokrúhlení 83 % pacientov v oboch ramenách. Odhad rozdielu bol mínus 0,63 percentuálneho bodu s 95 % intervalom spoľahlivosti od mínus 6,4 do 5,2 percentuálneho bodu. Dolná hranica intervalu zostala nad vopred stanovenou medzou mínus 8,5 percentuálneho bodu. Po mesiaci dosiahli obe skupiny po zaokrúhlení 89 %. [3]</p>
<p>Pri ureterorenoskopii zaznamenali menej komplikácií, 4,4 % oproti 13 % pri perkutánnom výkone. Pacienti udávali aj menšiu pooperačnú bolesť a v nemocnici strávili kratší čas. Výsledok sa týka voľby medzi dvoma celými operačnými postupmi. Štúdia neposkytuje formálne porovnanie nákladovej efektívnosti. [3]</p>
<h2>Čo si všímať pri ďalšom sledovaní</h2>
<p>V sieťovej metaanalýze 17 štúdií s 3 657 pacientmi mali smerovateľné odsávacie plášte priaznivé výsledky aj pri hodnotení pooperačnej horúčky. Priame odsávanie cez endoskop však v celej analýze zastupovalo iba 56 pacientov. Odhady pre jednotlivé prístroje boli podstatne menej presné. Spoločný názov techniky by preto nemal zakryť rozdiel v množstve klinických údajov. [4]</p>
<p>Pri následnom nefrologickom vyšetrení má osobitnú hodnotu prvý spoľahlivý zobrazovací nález po výkone. Ak na ňom zostal opísaný úlomok a v tom istom kalichu neskôr vidíme väčší konkrement, jedným z možných vysvetlení je rast rezídua. Bez východiskového nálezu sa takýto vývoj ťažko odlišuje od vzniku nového kameňa.</p>
<p>Krátkodobé výsledky operácie tak vytvárajú východisko pre sledovanie recidívy. Či väčšia redukcia objemu povedie aj k menšiemu počtu kolík, infekcií alebo ďalších výkonov v nasledujúcich rokoch, sa z mesačného CT nálezu určiť nedá. Na túto otázku treba poznať ďalší osud pacienta aj konkrétneho rezídua. [1, 2, 3]</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><small><em>Brian R Matlaga, Thomas J Mueller, Brett Johnson, Jay Page, J Stuart Wolf Jr, Glenn M Preminger, Loren Jones, Ilya Sobol, Karen Stern, David Cuellar, Kaitlan Cobb, Robert Barsky, Robert Medairos, Charles Marguet, Naren Nimmagadda, Mark White, Michael Levin, Thomas Chi. A Prospective, Randomized, Noninferiority Study to Evaluate the Safety and Effectiveness of Steerable Ureteroscopic Renal Evacuation Compared with Standard Ureteroscopy: 30-Day Results of the ASPIRE Study. J Endourol. 2025;39(1):10-18. <a href="https://doi.org/10.1089/end.2024.0602" target="_blank" rel="noopener noreferrer">DOI 10.1089/end.2024.0602</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39699687/" target="_blank" rel="noopener noreferrer">PubMed 39699687</a> · <a href="https://journals.sagepub.com/doi/10.1089/end.2024.0602" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Mehmet Fatih Şahin, Çağrı Doğan, Kerem Teke, Muhammed Fatih Şimşekoğlu, Mustafa Bilal Tuna, Oktay Özman, Hakan Çakır, Cem Başataç, Önder Çınar, Murat Akgül, Duygu Sıddıkoğlu, Cenk Murat Yazıcı, Eyüp Burak Sancak, Barbaros Başeskioğlu, Haluk Akpınar, Bülent Önal. Comparison of Flexible and Navigable Suction Versus Conventional Ureteral Sheath in Retrograde Intrarenal Surgery: A Randomized Controlled Prospective RIRSearch Group Study. J Endourol. 2026;40(11):1183-1189. <a href="https://doi.org/10.1177/08927790261480580" target="_blank" rel="noopener noreferrer">DOI 10.1177/08927790261480580</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42635373/" target="_blank" rel="noopener noreferrer">PubMed 42635373</a> · <a href="https://journals.sagepub.com/doi/10.1177/08927790261480580" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Wei Zhu, Steffi Kar Kei Yuen, Gang Wu, Jinghua Zhong, Guangming Yin, Jianwei Cao, Mehmet Ilker Gökce, Ji Li, Shaohua Zeng, Xianzhong Duan, Nariman Gadzhiev, Kefeng Wang, Guangyuan Zhang, Mingyong Li, Peide Bai, Jaisukh Kalathia, Chi Ho Leung, Jeremy Yuen Chun Teoh, Ming Xi, Zhenhua Zhao, Li Fang, Xin Mai, Aram Aloyan, Xianghu Meng, Shusheng Liu, Peng Yuan, Xiaorui Zhu, Jianhui Xin, Qing Wang, Lin Zhang, Yuanjiong Qi, Jingzeng Du, Jinxiang Ma, Wen Zhong, Zhijian Zhao, Yongda Liu, Wei Jiang, Jianwen Zeng, Kemal Sarica, Simon K S Choong, Jean de la Rosette, Chi Fai Ng, Bhaskar Somani, Shiyong Qi, Vineet Gauhar, Kehua Jiang, Guohua Zeng. Flexible Ureteroscopy with a Flexible and Navigable Suction Ureteral Access Sheath Versus Mini-percutaneous Nephrolithotomy for 1-2cm Lower Pole Renal Stones: The FLAME Multicenter Randomized Noninferiority Trial. Eur Urol. 2026 (online):S0302-2838(26)02503-0. <a href="https://doi.org/10.1016/j.eururo.2026.10.020" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.eururo.2026.10.020</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43167165/" target="_blank" rel="noopener noreferrer">PubMed 43167165</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0302283826025030" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>David E Hinojosa-Gonzalez, Andres Gutierrez-Gamez, Mauricio Torres-Martinez, Alejandro Calvillo-Ramirez, Gal Saffati-Grunhaus, Aidan Boyne, Amelia G Oppenheimer, Payton Coady, Beatriz S Hernandez, Richard Edward Link, Jeremy R Slawin, Wesley A Mayer. Suction-assisted ureteroscopy compared with traditional ureteroscopy for renal stones ≤ 2 cm: a systematic review, Bayesian network meta-analysis and meta-regression. World J Urol. 2026;44(1):651. <a href="https://doi.org/10.1007/s00345-026-06759-6" target="_blank" rel="noopener noreferrer">DOI 10.1007/s00345-026-06759-6</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42714596/" target="_blank" rel="noopener noreferrer">PubMed 42714596</a> · <a href="https://link.springer.com/10.1007/s00345-026-06759-6" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_ureterorenoskopia-odsavanie-fragmentov-oblickovych-kamenov_article',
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
