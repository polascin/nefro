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
    'title' => 'Perlivé minerálne vody pri kalciumoxalátovej nefrolitiáze',
    'slug' => 'perlive-mineralne-vody-a-kalciumoxalatova-nefrolitiaza',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Voda sýtená oxidom uhličitým, hydrogénuhličitanová minerálna voda a sladený sýtený nápoj predstavujú tri rozdielne expozície. Ktorú z nich skúmali štúdie o močových kameňoch?',
    'content' => <<<'HTML'
<p>Pri rozbore pitného režimu pacienta s recidivujúcou kalciumoxalátovou nefrolitiázou sa údaj „pijem minerálku“ často ukáže ako málo presný. Ani po doplnení, že ide o perlivú vodu, ešte nepoznáme príjem sodíka, vápnika, horčíka a hydrogénuhličitanov. Nevieme ani to, koľko vody pacient cez deň vypije a aký objem moču za rovnaký čas vylúči. Každý z týchto údajov odpovedá na inú otázku. [1, 2, 4]</p>
<p>Ak sa pýtame priamo na účinok sýtenia, potrebovali by sme porovnať rovnakú vodu v rovnakom objeme s oxidom uhličitým a bez neho. Pri klinickej otázke o recidíve kameňov by sme navyše museli účastníkov sledovať dostatočne dlho, aby sme zachytili nové konkrementy alebo symptomatické príhody. Práce, ktoré sa pri tejto téme najčastejšie ponúkajú na porovnanie, skúmali iné expozície a iné výsledky. [1, 2, 3]</p>
<figure><img src="img/perlive-mineralne-vody-a-kalciumoxalatova-nefrolitiaza.webp" alt="Bublinky oxidu uhličitého stúpajú k hladine čírej perlivej vody v pohári." width="1600" height="1000" loading="lazy"></figure>
<h2>Čo sa dá vyčítať z etikety</h2>
<p>V európskej práci porovnali údaje o zložení 126 značiek perlivých vôd v desiatich krajinách. Autori získavali informácie z etikiet na fľašiach v predajniach a z údajov v internetových obchodoch. Zaznamenávali koncentrácie hydrogénuhličitanov, vápnika, horčíka, draslíka, sodíka a síranov. Ich analýza opisuje ponuku vôd, ktoré mohol spotrebiteľ v danom období kúpiť. Vzorky moču ani výskyt kameňov v tejto práci nevyšetrovali. [1]</p>
<p>Medzi krajinami sa mediány koncentrácie sodíka pohybovali od 3,1 do 63,0 mg/l a mediány koncentrácie síranov od 6,0 do 263,0 mg/l. Ide o rozpätie mediánov. Jednotlivé vody sa môžu líšiť podstatne viac. Vo švajčiarskej časti súboru napríklad zaznamenali koncentráciu vápnika až 581,6 mg/l. Táto hodnota opisuje konkrétny horný údaj v ponuke, nie obvyklé zloženie perlivej vody. [1]</p>
<p>Pri hodnotení jedálneho lístka potrebujeme prejsť od koncentrácie k množstvu. Príjem určitého minerálu z vody získame vynásobením jeho koncentrácie objemom vypitej vody. Ak pacient strieda niekoľko druhov, každý z nich prispieva k celkovému príjmu inou mierou. Ani presný výpočet však ešte nehovorí, aké množstvo príslušnej látky sa vylúči močom. Ten istý údaj na etikete preto nemôže nahradiť metabolické vyšetrenie pacienta s opakovanou litiázou. [1, 4]</p>
<h2>Čo zmenila voda bohatá na hydrogénuhličitany</h2>
<p>Bližšie ku klinickej otázke sa dostalo otvorené randomizované skúšanie u pacientov s kalciumoxalátovými kameňmi. Zaradili 58 pacientov, v konečnej analýze ich bolo 51. V intervenčnej skupine mali pri jedle vypiť spolu 1,25 l minerálnej vody bohatej na hydrogénuhličitany denne a ďalšie tekutiny doplniť obyčajnou vodou. Kontrolná skupina dostala pokyn piť iba obyčajnú vodu. Celkový príjem vody mal v oboch skupinách dosahovať najviac 3 l denne. Sú to podmienky pokusu, nie univerzálny predpis príjmu tekutín. [2]</p>
<p>Pacienti zbierali moč 24 hodín pred začiatkom intervencie a potom po jednom, štyroch, ôsmich a dvanástich týždňoch. Opakované zbery umožnili posúdiť, či zmena zachytená pri prvej kontrole pretrváva. Pri interpretácii výsledkov treba rozlíšiť porovnanie s vlastným východiskovým nálezom od porovnania medzi randomizovanými skupinami. [2]</p>
<p>V priebehu sledovania bol v skupine s minerálnou vodou objem moču v priemere o 644,0 ml za 24 hodín vyšší ako v kontrolnej skupine. Hranice 95 % intervalu spoľahlivosti boli 206,7 a 1 081,3 ml za 24 hodín. Rozdiel v dennom vylučovaní horčíka bol 1,894 mmol s 95 % intervalom spoľahlivosti od 1,006 do 2,782 mmol. Priemerný rozdiel v pH moču dosiahol 0,477 s 95 % intervalom spoľahlivosti od 0,149 do 0,804. [2]</p>
<p>V skupine s minerálnou vodou sa oproti východiskovej hodnote zvýšilo aj vylučovanie citrátu a zmena pretrvávala do poslednej kontroly. V kontrolnej skupine sa štatisticky významná zmena oproti začiatku nezistila. Takto podaný výsledok nemožno zameniť za priamy odhad rozdielu v zmene citratúrie medzi skupinami. Pre vylučovanie oxalátu ani pre Tiseliusov index autori rozdiel medzi skupinami nezistili. [2]</p>
<h2>Prečo záleží na rozdiele v diuréze</h2>
<p>Ak chceme vysvetliť účinok minerálneho zloženia vody, mimoriadne dôležitý je práve rozdiel v objeme moču. Obe skupiny dostali podobný pokyn o celkovom množstve tekutín, ale výsledná diuréza rovnaká nebola. Močové prostredie sa tak menilo súčasne s prívodom minerálov aj s množstvom vody, v ktorom boli vylúčené látky rozpustené. Klinický výsledok celého režimu a účinok jednotlivého iónu sú dve odlišné výskumné otázky. [2]</p>
<p>Pri hodnotení rizika kryštalizácie nestačí vybrať iba ukazovatele, ktoré sa zmenili priaznivým smerom. Vyššie vylučovanie horčíka a vzostup citratúrie sú biologicky zaujímavé, ale v tej istej štúdii sa rozdiel v súhrnnom ukazovateli rizika kryštalizácie kalciumoxalátu nepotvrdil. Ani tento výsledok nie je dôkazom rovnocennosti oboch vôd. Na taký záver by bolo treba poznať prípustnú hranicu rozdielu a presnosť, s akou ju štúdia dokázala posúdiť. [2]</p>
<p>K ďalšiemu posunu významu by došlo, ak by sme biochemické výsledky po dvanástich týždňoch preložili do počtu odvrátených kolík. Pacient môže mať už pri zaradení konkrement, ktorý sa neskôr pohne. Novovytvorený kameň môže naopak dlho zostať bez príznakov. Preto má pri dlhodobej prevencii význam sledovať symptomatické aj zobrazovacími metódami zachytené príhody a vopred určiť, čo sa bude považovať za recidívu. [2, 5]</p>
<h2>Sladené nápoje sú iná expozícia</h2>
<p>Pri čítaní anglickej literatúry môže nedorozumenie vzniknúť už pri slove soda. V prospektívnej analýze troch kohort autori rozlišovali kolové a ostatné sladené nápoje, nápoje s umelými sladidlami a ďalšie druhy nápojov. Údaje o konzumácii a o výskyte kameňov získavali pomocou dotazníkov. U 194 095 účastníkov zaznamenali 4 462 nových prípadov nefrolitiázy. Medián sledovania presiahol osem rokov. [3]</p>
<p>V najvyššej kategórii spotreby kolových nápojov sladených cukrom bolo riziko vzniku kameňov o 23 % vyššie ako v najnižšej kategórii. Pri ostatných sýtených nápojoch sladených cukrom bol rozdiel 33 %. Ide o relatívne rozdiely medzi kategóriami spotreby. Zistenie sa často cituje pri otázke o perlivej vode, hoci porovnávané nápoje sa od nej líšili aj obsahom cukru a ďalších látok. [3]</p>
<p>Ani prospektívne sledovanie s veľkým počtom účastníkov neodstráni tento rozdiel v expozícii. Kto pravidelne pije sladený nápoj, môže sa od ostatných líšiť aj zložením stravy či výberom ďalších tekutín. Vplyv má tiež to, ktorý nápoj v jedálnom lístku nahradí iný. Výsledok porovnania sladených nápojov preto neposkytuje odhad účinku samotného rozpusteného oxidu uhličitého. [3]</p>
<h2>Čo sa dá využiť pri metabolickom vyšetrení</h2>
<p>Odporúčania Americkej urologickej asociácie z roku 2026 spájajú posúdenie rizika recidívy s metabolickým vyšetrením, diétnymi opatreniami a kontrolou ich účinku. V tejto súvislosti má pri rozhovore o konkrétnej vode väčšiu výpovednú hodnotu údaj o jej zložení a obvyklom vypitom množstve než obchodné označenie. Ak je k dispozícii výsledok rozboru kameňa, vieme navyše posúdiť, či sa vôbec pohybujeme v rovnakej skupine pacientov ako v skúšaní s hydrogénuhličitanovou vodou. [2, 4]</p>
<p>O význame skutočne dosiahnutej diurézy vypovedá aj sekundárna analýza štúdie Prevention of Urinary Stones With Hydration (PUSH). U 1 461 dospelých sa priemerný denný objem moču zvýšil z východiskových 1,3 l na 1,8 l počas sledovania. Väčší vzostup diurézy súvisel s nižšou šancou recidívy hodnotenej spoločne podľa príznakov alebo zobrazovacieho nálezu. Účastníci však neboli náhodne pridelení k určitému dosiahnutému objemu moču ani ku konkrétnemu druhu minerálnej vody. [5]</p>
<p>Ak pacient po zmene pitného režimu prinesie kontrolný zber moču, pri jeho hodnotení má preto zmysel vrátiť sa aj k tomu, čo sa v skutočnosti zmenilo. Inak treba čítať nález po nahradení sladenej limonády nesladenou vodou, inak po výmene jednej minerálnej vody za druhú pri porovnateľnej diuréze. Pri samotnej zmene stupňa sýtenia tej istej vody nám citované práce neumožňujú vyčísliť zmenu rizika recidívy. [1, 2, 3, 5]</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><small><em>Simone J M Stoots, Rob Geraghty, Guido M Kamphuis, Enakshee Jamnadass, Michaël M E L Henderickx, Eugenio Ventimiglia, Olivier Traxer, Etienne X Keller, Vincent De Coninck, Michele Talso, Panagiotis Kallidonis, Esteban Emiliani, Ewa Bres-Niewada, Sadaf S Karim, Angela Piccirilli, Athanasios Vagionis, Bhaskar K Somani. Variations in the mineral content of bottled 'carbonated or sparkling' water across Europe: a comparison of 126 brands across 10 countries. Cent European J Urol. 2021;74(1):71-75. <a href="https://doi.org/10.5173/ceju.2021.0331.R1" target="_blank" rel="noopener noreferrer">DOI 10.5173/ceju.2021.0331.R1</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33976919/" target="_blank" rel="noopener noreferrer">PubMed 33976919</a> · <a href="https://ceju.online/journal/2021/urolithiasis-kidney-stone-disease-mineral-content-2114.php" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Yadong Lu, Palaniappan Sundaram, HuiHua Li, Tsung Wen Chong. The effects of drinking bicarbonate-rich mineral water in calcium oxalate stone formers: an open label prospective randomized controlled study in an Asian cohort. Int Urol Nephrol. 2022;54(9):2133-2140. <a href="https://doi.org/10.1007/s11255-022-03256-8" target="_blank" rel="noopener noreferrer">DOI 10.1007/s11255-022-03256-8</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35781772/" target="_blank" rel="noopener noreferrer">PubMed 35781772</a> · <a href="https://link.springer.com/10.1007/s11255-022-03256-8" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Pietro Manuel Ferraro, Eric N Taylor, Giovanni Gambaro, Gary C Curhan. Soda and other beverages and the risk of kidney stones. Clin J Am Soc Nephrol. 2013;8(8):1389-95. <a href="https://doi.org/10.2215/CJN.11661112" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.11661112</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/23676355/" target="_blank" rel="noopener noreferrer">PubMed 23676355</a> · <a href="https://www.ovid.com/01277230-201308000-00017" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Margaret S Pearle, Brian R Matlaga, Jodi A Antonelli, Gary N Asher, Thomas Chi, Ryan S Hsi, Sennett K Kim, Erin Kirkby, Bodo Knudsen, Kevin Koo, Naim M Maalouf, Vernon M Pais Jr, Ann Paris, Kristina L Penniston, Kymora B Scotland, Necole Streeper, Gregory Tasian, Kyle D Wood, Justin B Ziemba. Medical Management of Kidney Stones: AUA Guideline (2026) Part I: Evaluation of Patients With Kidney Stones and Dietary Management of Patients With Calcium Stones. J Urol. 2026;216(5):613-622. <a href="https://doi.org/10.1097/JU.0000000000005227" target="_blank" rel="noopener noreferrer">DOI 10.1097/JU.0000000000005227</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42529981/" target="_blank" rel="noopener noreferrer">PubMed 42529981</a> · <a href="https://www.auajournals.org/doi/10.1097/JU.0000000000005227" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Jonathan D Harper, John C Lieske, Alana C Desai, Gregory E Tasian, Miloni Shah, Charles D Scales Jr, Peter P Reese, Sri Sivalingam, Hussein R Al-Khalidi, Ziya Kirkali, Naim M Maalouf. Urinary Volume, Osmolality, and Risk of Recurrent Stones: A Secondary Analysis of a Randomized Clinical Trial. JAMA Netw Open. 2026;9(12):e2646985. <a href="https://doi.org/10.1001/jamanetworkopen.2026.46985" target="_blank" rel="noopener noreferrer">DOI 10.1001/jamanetworkopen.2026.46985</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43131046/" target="_blank" rel="noopener noreferrer">PubMed 43131046</a> · <a href="https://jamanetwork.com/journals/jamanetworkopen/fullarticle/2857286" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_perlive-mineralne-vody-a-kalciumoxalatova-nefrolitiaza_article',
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
