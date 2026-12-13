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
    'title' => 'Pitie vody pred prvým obličkovým kameňom a po ňom. Aký je rozdiel v dôkazoch?',
    'slug' => 'voda-a-prevencia-prveho-kamena-a-recidivy-nefrolitiazy',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Pri prevencii nefrolitiázy treba rozlišovať množstvo vypitej vody, dosiahnutú diurézu a riziko ďalšej koliky. Staršie randomizované skúšanie aj novšie merania ukazujú, prečo záleží na voľbe porovnávacej skupiny.',
    'content' => <<<'HTML'
<p>Po prvej obličkovej kolike sa pacient zvyčajne pýta, ako predísť ďalšej. Rovnakú radu o pití vody môže dostať aj jeho zdravý príbuzný, ktorý kameň nikdy nemal. Fyziologická úvaha o zriedení moču je v oboch situáciách podobná. Klinické dôkazy, z ktorých vychádza odhad prínosu, sa však podstatne líšia. [1, 2]</p>
<p>Pri interpretácii štúdií sa oplatí začať tým, čo sa v nich porovnávalo. V staršom randomizovanom skúšaní po prvej epizóde kalciovej nefrolitiázy mala jedna skupina zvýšiť príjem vody a druhá zostala bez osobitnej liečby. V novších prácach sa sleduje aj to, aký objem moču pacienti skutočne dosiahli a ako sa menil v priebehu času. Účinok pridelenej intervencie a prognóza ľudí, ktorým sa podarilo zvýšiť diurézu, sú rozdielne otázky. [1, 3]</p>
<h2>Čo ukázalo päťročné sledovanie po prvom kameni</h2>
<p>Borghi a spolupracovníci porovnali východiskové močové nálezy pacientov po prvej epizóde idiopatickej kalciovej nefrolitiázy s nálezmi u 101 kontrolných osôb. Pacienti s kameňmi mali na začiatku menší denný objem moču. Tento rozdiel sa pozoroval u mužov aj u žien. Ide o vstupné porovnanie ľudí s odlišnou anamnézou. Samo osebe ešte nedokazuje, že zmenou príjmu vody možno zabrániť prvej príhode. [1]</p>
<p>Vlastná preventívna časť skúšania sa týkala pacientov, ktorí už kameň mali. V jednej skupine spočívala intervencia vo vysokom príjme vody bez súčasnej zmeny stravy. Druhá skupina nedostala osobitnú liečbu. Počas piatich rokov sa recidíva zaznamenala u 12 z 99 pacientov v prvej a u 27 zo 100 v druhej skupine (p = 0,008). Sledovanie zahŕňalo pravidelné klinické, laboratórne a zobrazovacie vyšetrenia. [1]</p>
<p>Najčastejšie nedorozumenie pri čítaní tejto práce vzniká zámenou dvoch kontrolných skupín. Zdravé osoby slúžili na porovnanie východiskových nálezov. Pri odhade účinku vody na recidívu boli porovnávacou skupinou ľudia po kameni, u ktorých sa osobitná intervencia neuplatnila. Rozdiel vo výskyte ďalších kameňov sa preto vzťahuje na sekundárnu prevenciu. [1]</p>
<figure><img src="img/voda-a-prevencia-prveho-kamena-a-recidivy-nefrolitiazy.webp" alt="Nádoba so stupnicou a oranžovým uzáverom na celodenný zber moču pri metabolickom vyšetrení urolitiázy." width="1600" height="1000" loading="lazy"></figure>
<h2>Ako sa zmenilo presýtenie moču</h2>
<p>Pri rovnakom dennom vylučovaní rozpustenej látky jej priemerná koncentrácia klesne, ak sa zvýši objem moču. Pri kryštalizácii však záleží na vzájomnom pôsobení viacerých látok. Denný objem sám nevystihuje, koľko vápnika a oxalátu sa vylúčilo ani za akých podmienok sa v moči nachádzajú.</p>
<p>V štúdii Borghiho a spolupracovníkov bolo vstupné relatívne presýtenie moču šťaveľanom vápenatým, brushitom a kyselinou močovou u pacientov vyššie ako u kontrolných osôb. Počas sledovania sa výrazne znížilo v skupine so zvýšeným príjmom vody. V oboch liečebných skupinách mali pacienti s recidívou na začiatku vyššie vylučovanie vápnika ako pacienti bez recidívy. Aj pri cielenej zmene príjmu vody teda zostáva dôležitý východiskový metabolický nález. [1]</p>
<p>Praktický význam tohto pozorovania vidno pri porovnaní dvoch zberov moču od toho istého pacienta. Koncentrácia vápnika v druhom zbere môže byť nižšia len preto, že sa zväčšil objem moču. O tom, či kleslo aj celkové vylučovanie vápnika, rozhoduje súčin koncentrácie a objemu za rovnaký čas. Ak tieto ukazovatele zamieňame, môžeme úspešné zriedenie moču mylne pokladať aj za ústup hyperkalciúrie.</p>
<h2>Čo pridalo systematické hodnotenie dôkazov</h2>
<p>V prehľade Cochrane z roku 2020 nenašli autori randomizované skúšanie zvýšeného príjmu vody zamerané na prevenciu prvého kameňa u ľudí bez urolitiázy v anamnéze. Pre sekundárnu prevenciu mohli vyhodnotiť jediné randomizované skúšanie. Analýza recidív zahŕňala 199 účastníkov. Relatívne riziko bolo 0,45 s 95 % intervalom spoľahlivosti 0,24 až 0,84. Pre metodické obmedzenia a nepresnosť odhadu hodnotili autori istotu dôkazov ako nízku. [2]</p>
<p>Prehľad a pôvodná práca teda neposkytujú dve nezávislé potvrdenia rovnakej veľkosti účinku. Prehľad opätovne vyhodnocuje dostupný pokus a ukazuje, aké úzke bolo v tom čase zázemie randomizovaných údajov. Záver o chýbajúcom skúšaní primárnej prevencie platí pre vyhľadávanie v uvedenom prehľade. Neznamená, že fyziologický účinok zriedenia moču sa začína až po prvej kolike. [1, 2]</p>
<h2>Denný priemer a priebeh počas sledovania</h2>
<p>V sekundárnej analýze štúdie Prevention of Urinary Stones With Hydration (PUSH) zahrnuli Harper a spolupracovníci 1 461 dospelých s predchádzajúcou symptomatickou epizódou a nízkym vstupným objemom moču. Údaje z oboch randomizovaných ramien spojili a sledovali vzťah dosiahnutých močových ukazovateľov k ďalším príhodám. [3]</p>
<p>Pri zvýšení denného objemu moču aspoň o medián zmeny v súbore, teda o 438,3 ml, bol upravený pomer šancí na symptomatickú alebo zobrazovacím vyšetrením zachytenú recidívu 0,76 (95 % interval spoľahlivosti 0,59 až 0,98). Hranica vznikla rozdelením účastníkov podľa výsledkov v konkrétnom súbore. Nemá význam biologického prahu, pod ktorým by zmena diurézy nemohla mať účinok. [3]</p>
<p>Keď autori hodnotili iba symptomatické príhody, zistili rozdiel naprieč pätinami súboru podľa dosiahnutej osmolality moču. Pri rovnakom rozdelení podľa dosiahnutého objemu moču rozdiel nedosiahol štatistickú významnosť. Osmolalita odzrkadľuje množstvo osmoticky aktívnych častíc vzhľadom na množstvo vody. Pri rovnakom objeme moču sa preto môže líšiť podľa množstva vylúčených látok. Neurčuje však priamo presýtenie konkrétnou soľou. [3]</p>
<h2>Čo sa dá použiť pri hodnotení recidívy</h2>
<p>Účastníkov nikto náhodne nepridelil k hodnotám diurézy, ktoré napokon dosiahli. Spolu s príjmom vody mohli zmeniť stravu aj ďalšie návyky. Štatistické zohľadnenie pôvodného ramena skúšania nezabezpečí, že ľudia s väčším a menším vzostupom diurézy sa líšili výlučne množstvom vypitej vody. Preto sa zo sekundárnej analýzy nedá odvodiť individuálny účinok presne stanoveného objemu nápoja. [3]</p>
<p>Odporúčania Americkej urologickej asociácie z roku 2026 zaraďujú úpravu stravy do širšieho hodnotenia rizika recidívy, metabolického vyšetrenia a sledovania účinku liečby. Pri opakovanej kalciovej nefrolitiáze tak má význam čítať vedľa seba údaje o objeme moču, vylučovaní jednotlivých látok a skutočnom vývoji konkrementov. Každý z nich zachytáva inú časť priebehu. [4]</p>
<p>Najpriamejší dôkaz o prínose zvýšeného príjmu vody v uvedených prácach pochádza od ľudí po prvej epizóde idiopatickej kalciovej nefrolitiázy. Pri rozhovore s človekom, ktorý kameň nikdy nemal, nemožno bez ďalších údajov použiť rovnakú pravdepodobnosť príhody ani rovnaký odhad jej poklesu. [1, 2]</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><small><em>L Borghi, T Meschi, F Amato, A Briganti, A Novarini, A Giannini. Urinary volume, water and recurrences in idiopathic calcium nephrolithiasis: a 5-year randomized prospective study. J Urol. 1996;155(3):839-43. <a href="https://doi.org/10.1016/S0022-5347(01)66321-3" target="_blank" rel="noopener noreferrer">DOI 10.1016/S0022-5347(01)66321-3</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/8583588/" target="_blank" rel="noopener noreferrer">PubMed 8583588</a> · <a href="https://www.jurology.com/doi/10.1016/S0022-5347%2801%2966321-3" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Yige Bao, Xiang Tu, Qiang Wei. Water for preventing urinary stones. Cochrane Database Syst Rev. 2020;2(2):CD004292. <a href="https://doi.org/10.1002/14651858.CD004292.pub4" target="_blank" rel="noopener noreferrer">DOI 10.1002/14651858.CD004292.pub4</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32045491/" target="_blank" rel="noopener noreferrer">PubMed 32045491</a> · <a href="http://doi.wiley.com/10.1002/14651858.CD004292.pub4" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Jonathan D Harper, John C Lieske, Alana C Desai, Gregory E Tasian, Miloni Shah, Charles D Scales Jr, Peter P Reese, Sri Sivalingam, Hussein R Al-Khalidi, Ziya Kirkali, Naim M Maalouf. Urinary Volume, Osmolality, and Risk of Recurrent Stones: A Secondary Analysis of a Randomized Clinical Trial. JAMA Netw Open. 2026;9(12):e2646985. <a href="https://doi.org/10.1001/jamanetworkopen.2026.46985" target="_blank" rel="noopener noreferrer">DOI 10.1001/jamanetworkopen.2026.46985</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43131046/" target="_blank" rel="noopener noreferrer">PubMed 43131046</a> · <a href="https://jamanetwork.com/journals/jamanetworkopen/fullarticle/2857286" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Margaret S Pearle, Brian R Matlaga, Jodi A Antonelli, Gary N Asher, Thomas Chi, Ryan S Hsi, Sennett K Kim, Erin Kirkby, Bodo Knudsen, Kevin Koo, Naim M Maalouf, Vernon M Pais Jr, Ann Paris, Kristina L Penniston, Kymora B Scotland, Necole Streeper, Gregory Tasian, Kyle D Wood, Justin B Ziemba. Medical Management of Kidney Stones: AUA Guideline (2026) Part I: Evaluation of Patients With Kidney Stones and Dietary Management of Patients With Calcium Stones. J Urol. 2026;216(5):613-622. <a href="https://doi.org/10.1097/JU.0000000000005227" target="_blank" rel="noopener noreferrer">DOI 10.1097/JU.0000000000005227</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42529981/" target="_blank" rel="noopener noreferrer">PubMed 42529981</a> · <a href="https://www.auajournals.org/doi/10.1097/JU.0000000000005227" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_voda-a-prevencia-prveho-kamena-a-recidivy-nefrolitiazy_article',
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
