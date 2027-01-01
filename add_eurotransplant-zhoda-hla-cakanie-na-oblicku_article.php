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
    'title' => 'Pravdepodobnosť zhody v systéme HLA pri prideľovaní obličiek',
    'slug' => 'eurotransplant-zhoda-hla-cakanie-na-oblicku',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Pri najťažšie dosiahnuteľnej zhode mali nemeckí príjemcovia pri transplantácii za sebou v priemere o 2,4 roka dlhšiu dialyzačnú liečbu než skupina s najľahšie dosiahnuteľnou zhodou.',
    'content' => <<<'HTML'
<p>Ak pri prideľovaní obličiek zvýhodníme dobrú zhodu v systéme ľudských leukocytových antigénov (HLA), získajú výhodu aj kandidáti, ktorých kombinácia antigénov sa v populácii darcov vyskytuje často. Pri zriedkavej kombinácii môže byť ďalšia vhodná ponuka v nedohľadne. Aby sa tento rozdiel zmiernil, treba predovšetkým vedieť odhadnúť, akú šancu má konkrétny človek dostať dobre zhodnú obličku.</p>
<p>V práci Hansa C. de Ferranteho a spolupracovníkov sa ukázalo, že pri podobnej hodnote ukazovateľa používaného v Eurotransplante môžu mať kandidáti na transplantáciu dosť rozdielne vyhliadky. Autori porovnali dva iné spôsoby, ako náročnosť hľadania zhody vyjadriť. Jeden z nich lepšie vystihol aj znevýhodnenie homozygotných kandidátov. [1]</p>
<figure><img src="img/eurotransplant-zhoda-hla-cakanie-na-oblicku.webp" width="1600" height="1000" alt="Silueta obličky v prekrývajúcich sa výrezoch ako symbol hľadania vhodného príjemcu." loading="lazy"></figure>
<h2>Ktorá pravdepodobnosť vstupuje do prideľovania obličiek</h2>
<p>Autori opisujú systém prideľovania obličiek v Eurotransplante (Eurotransplant Kidney Allocation System, ETKAS) pre kandidátov mladších ako 65 rokov. Body za zhodu HLA v ňom dopĺňajú body zohľadňujúce pravdepodobnosť, že sa vhodná zhoda nenájde. Tento ukazovateľ sa označuje ako mismatch probability (MMP). [1]</p>
<p>V definícii použitej v práci ide o pravdepodobnosť, že medzi nasledujúcimi 1 000 darcami nebude ani jeden, ktorý by splnil súčasne všetky podmienky. Musel by mať zhodnú krvnú skupinu v systéme AB0, nemať pre príjemcu neprijateľný antigén HLA a v lokusoch HLA-A, HLA-B a HLA-DR by bola prípustná najviac jedna nezhoda. Číslo 1 000 tu patrí k definícii výpočtu. Neznamená, že každý kandidát počas sledovania dostal na posúdenie toľko ponúk. [1]</p>
<p>Už zo znenia podmienok vidno, že výsledok vyjadruje viac než samotnú vzácnosť kombinácie HLA. Vstupuje doň aj zastúpenie krvnej skupiny a rozsah imunizácie príjemcu. Ak chceme kompenzovať práve nevýhodu pri hľadaní zhody HLA, potrebujeme rozumieť tomu, čo z výsledného čísla pripadá na každú z týchto okolností.</p>
<h2>Vhodný darca ešte nemusí znamenať ponuku pre konkrétneho pacienta</h2>
<p>Autori poukazujú na tri vlastnosti pôvodného výpočtu. Nezohľadňuje väzbovú nerovnováhu medzi génmi HLA, pri zriedkavých krvných skupinách prideľuje veľa bodov a neberie do úvahy, s koľkými ďalšími kandidátmi sa príjemca uchádza o tú istú obličku. [1]</p>
<p>Určité kombinácie antigénov sa v populácii vyskytujú spoločne častejšie, než by vyplývalo z ich jednotlivých frekvencií pri predpoklade nezávislosti. Odhad založený na tomto predpoklade môže preto skresliť počet očakávaných zhôd. Smer odchýlky závisí od konkrétnej kombinácie. Ani veľmi presná znalosť frekvencie každej zložky sama osebe nemusí postačovať.</p>
<p>K tomu pristupuje poradie na čakacej listine. Darca môže byť vhodný pre viacerých ľudí súčasne. Ak sa pri každej vhodnej ponuke umiestni pred určitým kandidátom niekto iný, frekvencia vhodných darcov ešte nevystihuje jeho skutočnú možnosť podstúpiť transplantáciu. Tento rozdiel má význam pri výbere ukazovateľa, podľa ktorého sa má nevýhoda kompenzovať.</p>
<h2>Čo autori zistili v kohorte ETKAS</h2>
<p>Analýza zahŕňala 18 501 kandidátov zaradených v rokoch 2010 až 2023. Autori porovnali MMP s frekvenciou darcov s priaznivou zhodou HLA (Favorably HLA-matched Donor Frequency, FHDF) a s ukazovateľom možnosti nájsť zhodu, ktorý označujú anglickým výrazom matchability. Obe alternatívy rozlíšili skupiny s rozdielnym prístupom k transplantácii zreteľnejšie ako pôvodný ukazovateľ. Úplný postup výpočtu oboch mier sa z abstraktu nedá reprodukovať. [1]</p>
<p>V Nemecku mali kandidáti v dolných 30 % podľa FHDF alebo podľa možnosti nájsť zhodu pri transplantácii za sebou v priemere o 2,4 roka dlhšiu dialyzačnú liečbu ako kandidáti v horných 10 %. Zároveň mali približne o dve nezhody HLA viac. Údaj sa týka nemeckej časti súboru a porovnania uvedených krajných skupín. Nevyjadruje priemerný rozdiel medzi všetkými kandidátmi Eurotransplantu. [1]</p>
<p>Trvanie dialýzy v deň transplantácie sa nemusí zhodovať s časom aktívneho čakania od zaradenia na listinu. Osobitne treba myslieť na ľudí, ktorí sa transplantácie vôbec nedožili alebo boli z listiny vyradení. Porovnanie času u transplantovaných samo osebe nevyčísľuje rozdiel v pravdepodobnosti týchto udalostí. V abstrakte chýbajú intervaly spoľahlivosti uvedeného časového rozdielu. [1]</p>
<h2>Prečo je zaujímavá homozygotnosť</h2>
<p>Pri porovnateľnej hodnote MMP alebo FHDF mali homozygotní kandidáti o 10 až 20 % nižšiu mieru transplantácií ako kandidáti heterozygotní vo všetkých hodnotených lokusoch. Pri porovnaní podľa ukazovateľa matchability sa táto nevýhoda takmer vytratila. Autori z toho usudzujú, že by mohol lepšie vystihnúť časť znevýhodnenia spojenú s homozygotnosťou. [1]</p>
<p>Štúdia pritom nemenila prideľovanie obličiek. Tá istá historická populácia sa rozdelila do skupín podľa odlišných charakteristík. Ak sa pri novom rozdelení zmenší rozdiel medzi homozygotmi a heterozygotmi, ukazovateľ pravdepodobne zachytáva dôležitú časť ich rozdielnych vyhliadok. Nevieme ešte, čo sa stane po jeho premietnutí do počtu bodov a po zmene poradia všetkých ostatných kandidátov.</p>
<h2>Ako by sa dal preveriť návrh pred zmenou pravidiel</h2>
<p>Pri hodnotení nového bodovania by nestačilo prepočítať skóre kandidátov, ktorí dostali obličku podľa pôvodných pravidiel. Potrebovali by sme poznať aj všetkých ostatných aktívnych kandidátov v čase každej ponuky. Po zmene poradia by mohol orgán získať iný človek a pri nasledujúcej ponuke by už na listine chýbal. Naopak, pôvodný príjemca by mohol zostať medzi čakateľmi. Rozdiely sa tak s ďalšími ponukami postupne prenášajú do zloženia čakacej listiny.</p>
<p>V simulácii by bolo vhodné najprv zistiť, ako verne sa podľa doterajších pravidiel darí reprodukovať pozorované prideľovanie obličiek. Rozdiel medzi tým, kto bol v poradí prvý a kto orgán napokon dostal, môže súvisieť aj s odmietnutím ponuky. Ak tento krok vynecháme, budeme porovnávať predovšetkým poradie kandidátov, hoci nás zaujíma uskutočnenie transplantácie.</p>
<p>Takéto hodnotenie by malo zachytiť aj to, či skrátenie čakania v jednej skupine nevykúpime väčším počtom nezhôd v inej. Osobitne sú zaujímaví kandidáti, ktorí už v pôvodnom systéme čakali dlhšie a súčasne dostávali obličky s väčším počtom nezhôd. Práve súbeh oboch nevýhod odlišuje zistenie z nemeckej časti kohorty od jednoduchého porovnania priemernej dĺžky čakania. [1]</p>
<h2>Zriedkavá kombinácia HLA a vysoká senzibilizácia</h2>
<p>Osobitný program Eurotransplantu Acceptable Mismatch je určený pre vysoko senzibilizovaných pacientov. Pri hľadaní darcu sa k vlastným antigénom HLA príjemcu pridávajú antigény, ktoré boli na základe imunologického vyšetrenia označené za prijateľné. Tak sa rozšíri okruh potenciálne vhodných darcov pri zachovaní požiadavky na imunologickú prijateľnosť. Aj v tomto programe však zostávajú ľudia so zriedkavým fenotypom HLA, pre ktorých sa vhodná ponuka hľadá dlho. [2, 3]</p>
<p>Predložená práca sa zaoberá iným problémom. Skúma, ako v pravidelnom prideľovaní rozpoznať kandidáta s malou vyhliadkou na priaznivú zhodu. Aj človek bez rozsiahlej senzibilizácie môže mať v konkrétnom súbore darcov neobvyklú kombináciu HLA.</p>
<p>Slovensko nepatrí medzi členské krajiny Eurotransplantu. Nemecký údaj o dĺžke dialýzy preto nemožno použiť ako odhad pre slovenského kandidáta. [4] Pri hodnotení vlastného systému má však zmysel sledovať spolu čas strávený na dialýze, pravdepodobnosť transplantácie, počet nezhôd pri prijatom orgáne aj osud ľudí, ktorí čakaciu listinu opustia bez transplantácie. Až ich spoločné hodnotenie ukáže, komu prípadná zmena pravidiel pomohla a komu čakanie predĺžila.</p>
<h2>Literatúra a ďalšie zdroje</h2>
<ol>
<li><small><em>Hans C de Ferrante, Geert W Haasnoot, Sebastiaan Heidt, Marissa van der Linden-van Oevelen, Bart M L Smeulders, Ineke Tieken, Rocio Laguna Goya. Quantifying HLA match difficulty for equitable kidney allocation. American Journal of Transplantation. 2026, publikované online. <a href="https://doi.org/10.1016/j.ajt.2026.12.328" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ajt.2026.12.328</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43254164/" target="_blank" rel="noopener noreferrer">PubMed 43254164</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S1600613526032740" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Sebastiaan Heidt, Geert W Haasnoot, Marissa J H van der Linden-van Oevelen, Frans H J Claas. Highly Sensitized Patients Are Well Served by Receiving a Compatible Organ Offer Based on Acceptable Mismatches. Frontiers In Immunology. 2021, 12, 687254. <a href="https://doi.org/10.3389/fimmu.2021.687254" target="_blank" rel="noopener noreferrer">DOI 10.3389/fimmu.2021.687254</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34248971/" target="_blank" rel="noopener noreferrer">PubMed 34248971</a> · <a href="https://www.frontiersin.org/articles/10.3389/fimmu.2021.687254/full" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Sebastiaan Heidt, Marian D Witvliet, Geert W Haasnoot, Frans H J Claas. The 25th anniversary of the Eurotransplant Acceptable Mismatch program for highly sensitized patients. Transplant Immunology. 2015, 33 (2), 51 až 57. <a href="https://doi.org/10.1016/j.trim.2015.08.006" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.trim.2015.08.006</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/26325207/" target="_blank" rel="noopener noreferrer">PubMed 26325207</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0966327415000441" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Eurotransplant International Foundation. Členské krajiny a prideľovanie orgánov. <a href="https://www.eurotransplant.org/" target="_blank" rel="noopener noreferrer">Eurotransplant</a></em></small></li>
</ol>
HTML,
]];

$suppressNewsletter = true;
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'suppress_newsletter' => $suppressNewsletter,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_eurotransplant-zhoda-hla-cakanie-na-oblicku_article',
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
