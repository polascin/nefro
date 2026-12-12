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
    'title' => 'Citrát alebo heparín v uzatváracích roztokoch dialyzačných katétrov: aktualizovaná metaanalýza',
    'slug' => 'citrat-heparin-uzatvaracie-roztoky-dialyzacne-katetre',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Citrátové roztoky ako skupina znížili katétrové infekcie krvného riečiska (RR 0,35), účinok však nesú najmä kombinácie s antibiotikom. Samotný citrát mal RR 0,64 (0,20 až 2,02).',
    'content' => <<<'HTML'
<p>Aktualizovaná metaanalýza randomizovaných porovnaní citrátových a heparínových uzatváracích roztokov (lock) v dialyzačných katétroch potvrdzuje, že citrátové roztoky ako skupina znižujú riziko katétrovej infekcie krvného riečiska. Rozhodujúci detail je však inde: prínos sa viaže najmä na kombinácie citrátu s antibiotikom. Samotný citrát v nej preukázateľný účinok nemal. [1]</p>
<p>Pre prax to znamená, že prechod z heparínu na čistý 4 % citrát nemožno odôvodniť očakávaním menej infekcií. Môže mať iné dôvody, napríklad riziko krvácania, tie však táto metaanalýza nepreukázala.</p>
<figure><a href="img/citrat-heparin-uzatvaracie-roztoky-dialyzacne-katetre.webp" rel="noopener noreferrer" target="_blank"><img src="img/citrat-heparin-uzatvaracie-roztoky-dialyzacne-katetre.webp" alt="Poloschematická ilustrácia hrotu dvojlúmenového tunelizovaného dialyzačného katétra v centrálnej žile, oba lúmeny vyplnené čírym uzatváracím roztokom." width="1600" height="1000" loading="lazy" decoding="async"></a><figcaption>Ilustračná poloschematická scéna: hrot dialyzačného katétra s uzatváracím roztokom v lúmenoch. Nejde o konkrétny výrobok ani o snímku pacienta.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Centrálny venózny katéter zostáva pri hemodialýze nevyhnutný tam, kde AV fistula alebo štep chýba, ešte nedozreli alebo ich nemožno založiť. Katéter sa používa aj pri akútnej náhrade funkcie obličiek u kriticky chorých. Jeho hlavnými komplikáciami sú katétrová infekcia krvného riečiska (catheter-related bloodstream infection, CRBSI), infekcia výstupu katétra, dysfunkcia a trombóza. [1]</p>
<p>Heparín je tradičný uzatvárací roztok. Časť roztoku však z lúmenu uniká do obehu a môže ovplyvniť systémovú koaguláciu, heparín navyše nemá antimikrobiálny účinok. Trinátriumcitrát pôsobí antikoagulačne lokálne väzbou ionizovaného vápnika a in vitro má aj antimikrobiálnu a antibiofilmovú aktivitu. Citrátové roztoky sa líšia koncentráciou (od 4 % po 30 % a viac) aj prísadami. Vysoké koncentrácie vzbudzujú obavy pri náhodnej infúzii do obehu. [1]</p>
<h2>Metodika</h2>
<p>Khaled Hemdan a spoluautori prehľadali PubMed, Scopus, Web of Science a register CENTRAL do júla 2026. Zaradili randomizované porovnania citrátových a heparínových uzatváracích roztokov u dospelých s katétrom na chronickú hemodialýzu alebo akútnu náhradu funkcie obličiek. Citrátovým roztokom mohol byť samotný citrát alebo citrát s antibiotikom (napríklad gentamicínom) či iným antimikrobiálnym prídavkom (taurolidín, metylénová modrá s parabénmi). Použili model s náhodnými efektmi s odhadom REML a intervalmi Hartung-Knapp-Sidik-Jonkman, riziko skreslenia hodnotili nástrojom RoB 2 a istotu dôkazov metódou GRADE. [1]</p>
<p>Do kvalitatívnej syntézy vstúpilo 19 porovnaní s 2 955 účastníkmi. Štúdie pochádzali z rôznych krajín a z obdobia rokov 1998 až 2025. Jedna štúdia s historickou kontrolnou skupinou nebola zaradená do primárnej randomizovanej analýzy. Zo 17 štúdií hodnotených nástrojom RoB 2 bolo šesť s nízkym rizikom skreslenia vo všetkých hodnotených výsledkoch, sedem malo určité pochybnosti a štyri vysoké riziko aspoň v jednom výsledku. [1]</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Citrátové oproti heparínovým uzatváracím roztokom: hlavné výsledky" tabindex="0">
<table>
<thead><tr><th scope="col">Výsledok</th><th scope="col">Štúdie</th><th scope="col">Relatívny účinok (95 % IS)</th><th scope="col">Absolútny rozdiel na 1 000</th><th scope="col">Istota (GRADE)</th></tr></thead>
<tbody>
<tr><th scope="row">CRBSI, všetky citrátové roztoky</th><td>12</td><td>RR 0,35 (0,23 až 0,54)</td><td>o 83 menej (98 až 58 menej)</td><td>stredná</td></tr>
<tr><th scope="row">CRBSI, samotný citrát</th><td>6</td><td>RR 0,64 (0,20 až 2,02)</td><td>o 34 menej (76 menej až 97 viac)</td><td>veľmi nízka</td></tr>
<tr><th scope="row">CRBSI, citrát s antibiotikom</th><td>4</td><td>OR 0,24 (0,13 až 0,46)</td><td>o 153 menej (181 až 103 menej)</td><td>nízka</td></tr>
<tr><th scope="row">Dysfunkcia alebo trombóza katétra</th><td>16</td><td>RR 0,85 (0,68 až 1,07)</td><td>o 27 menej (58 menej až 13 viac)</td><td>nízka</td></tr>
<tr><th scope="row">Infekcia výstupu katétra</th><td>8</td><td>RR 0,69 (0,43 až 1,13)</td><td>o 37 menej (68 menej až 15 viac)</td><td>nízka</td></tr>
<tr><th scope="row">Celková mortalita</th><td>9</td><td>RR 0,92 (0,76 až 1,12)</td><td>o 11 menej (34 menej až 17 viac)</td><td>nízka</td></tr>
</tbody>
</table>
</div>
<p>Pri všetkých citrátových roztokoch sa CRBSI vyskytla u 37 z 919 oproti 117 z 918 pacientov s heparínom. V podskupine samotného citrátu išlo o 18 zo 439 oproti 41 zo 431, pri heterogenite I² 44 %. Kombinácia citrátu s antibiotikom znížila šance na CRBSI výrazne (13 z 242 oproti 52 z 242). Dve štúdie s neantibiotickým antimikrobiálnym prídavkom dali veľmi nepresný odhad (RR 0,28, 95 % IS 0,01 až 9,00). Formálny test interakcie podľa zloženia roztoku nebol štatisticky významný (p = 0,50). [1]</p>
<p>Pri dysfunkcii katétra nebol rozdiel ani v podskupinách. Samotný citrát mal RR 0,79 (0,59 až 1,07), citrát s gentamicínom 0,95 (0,64 až 1,40). Krvácanie autori pre nejednotné definície a chýbajúcu overiteľnú spoločnú analýzu nezlučovali a hodnotili ho len opisne. [1]</p>
<h2>Ako výsledky čítať</h2>
<p><strong>Čo ukazujú dáta.</strong> Celkový pokles CRBSI o 65 % je presný, no ide o priemer roztokov s rozdielnym mechanizmom. Autori preto znížili istotu tohto výsledku pre nepriamosť: účinok nemožno pripísať samotnému citrátu. [1]</p>
<p><strong>Samotný citrát.</strong> Interval spoľahlivosti 0,20 až 2,02 zahŕňa výrazný prínos, žiadny účinok aj možnú škodu. Neznamená to, že citrát „nefunguje“. Znamená to, že dostupné štúdie na odpoveď nestačia. [1] Rovnaký záver vyslovila už metaanalýza z roku 2014, podľa ktorej mali prínos roztoky s antimikrobiálnym prídavkom, nie samotný citrát. [2]</p>
<p><strong>Citrát s antibiotikom.</strong> Silný účinok kombinácií s gentamicínom vychádza zo štyroch menších štúdií s určitým rizikom skreslenia. Antibiotikum v uzatváracom roztoku má samostatný účinok a nesie riziko selekcie rezistencie. Autori preto zdôrazňujú, že použitie takýchto roztokov má vychádzať z klinickej indikácie a zásad racionálnej antibiotickej liečby, nie z celkového odhadu pre citrátové roztoky. [1]</p>
<p><strong>Krvácanie.</strong> Staršie metaanalýzy uvádzali pri citráte menej krvácavých epizód (RR 0,48 v roku 2014 a RR 0,51 pri samotnom citráte v roku 2019). [2][3] Nová práca tento výsledok nepotvrdila ani nevyvrátila, pretože údaje považovala za nezlučiteľné. [1] Prípadný prínos citrátu u pacientov s vysokým rizikom krvácania je teda klinicky prijateľný argument, ale nie pevne preukázaný.</p>
<h2>Klinický význam</h2>
<p>Pri rozhodovaní o uzatváracom roztoku je dobré oddeliť tri otázky. Prvou je prevencia infekcie: najväčší preukázaný účinok majú kombinácie s antimikrobiálnou prísadou a ich použitie je rozhodnutím s dôsledkami pre antibiotickú politiku pracoviska. Druhou je priechodnosť katétra: medzi citrátom a heparínom sa v nej rozdiel nepreukázal. Treťou je systémová antikoagulácia a krvácanie: tu môže mať nízko koncentrovaný citrát logickú výhodu, ktorú však súčasné dôkazy pevne nepotvrdzujú.</p>
<p>Uzatvárací roztok je iba jednou časťou prevencie katétrových infekcií. Asepsa pri manipulácii, starostlivosť o výstup katétra, včasné založenie AV fistuly a čo najkratšie trvanie katétra majú v prevencii rovnako dôležité miesto.</p>
<h2>Limity</h2>
<ul>
<li>Rozdielne zloženie a koncentrácia citrátových roztokov aj heparínu medzi štúdiami.</li>
<li>Zaradené boli katétre na chronickú hemodialýzu aj na akútnu náhradu funkcie obličiek u kriticky chorých.</li>
<li>Mnohé štúdie sú malé a staršie, časť analyzovala katétre alebo dialyzačné sedenia namiesto pacientov.</li>
<li>Krvácanie a bezpečnosť nebolo možné kvantitatívne zlúčiť.</li>
<li>Vyhľadávacia stratégia vyžadovala v zázname výrazy pre výsledok a dizajn štúdie a nezahŕňala registre skúšaní, čo autori uvádzajú ako možné zníženie citlivosti rešerše.</li>
</ul>
<h2>Záver</h2>
<p>Citrátové uzatváracie roztoky ako celok znižujú riziko katétrovej infekcie krvného riečiska oproti heparínu, tento účinok však nesú najmä kombinácie s antibiotikom. Samotný citrát nemá v randomizovaných štúdiách preukázaný protiinfekčný prínos a v dysfunkcii katétra sa od heparínu nelíši. Prechod z heparínu na samotný citrát preto nemožno odôvodniť očakávaním menšieho počtu infekcií.</p>
<hr>
<p><em>Článok je určený zdravotníckym pracovníkom. Nenahrádza miestne protokoly ani individuálne posúdenie pacienta.</em></p>
<h2>Literatúra</h2>
<ol>
<li><small><em>Khaled Hemdan, Abdelrahman Gabr, Sara Hamdan, Abdelrahman Ghanem, Renée Sophia Vallejo, Omar Gomaa, Ahmed Oun. An updated systematic review and meta-analysis of citrate versus heparin lock solutions in hemodialysis catheters. BMC Nephrol. 2026;27. Online 7. 12. 2026. DOI: 10.1186/s12882-026-05478-9. <a href="https://pubmed.ncbi.nlm.nih.gov/43161772/" target="_blank" rel="noopener noreferrer">PubMed 43161772</a> · <a href="https://doi.org/10.1186/s12882-026-05478-9" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13849728/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Yuliang Zhao, Zheng Li, Ling Zhang, Jiqiao Yang, Yingying Yang, Yi Tang, Ping Fu. Citrate versus heparin lock for hemodialysis catheters: a systematic review and meta-analysis of randomized controlled trials. Am J Kidney Dis. 2014;63(3):479-490. DOI: 10.1053/j.ajkd.2013.08.016. <a href="https://pubmed.ncbi.nlm.nih.gov/24125729/" target="_blank" rel="noopener noreferrer">PubMed 24125729</a> · <a href="https://doi.org/10.1053/j.ajkd.2013.08.016" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Hongxia Mai, Yuliang Zhao, Stephen Salerno, Yi Li, Yanhuan Feng, Liang Ma, Ping Fu. Citrate versus heparin lock for prevention of hemodialysis catheter-related complications: updated systematic review and meta-analysis of randomized controlled trials. Int Urol Nephrol. 2019;51(6):1019-1033. DOI: 10.1007/s11255-019-02150-0. <a href="https://pubmed.ncbi.nlm.nih.gov/31012037/" target="_blank" rel="noopener noreferrer">PubMed 31012037</a> · <a href="https://doi.org/10.1007/s11255-019-02150-0" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
<p><small><em>Poznámka k dôkazom: hlavná metaanalýza bola spracovaná z plného textu v PubMed Central (otvorený prístup), vrátane tabuľky GRADE a podskupinových analýz. Staršie metaanalýzy sú citované podľa abstraktov v PubMed. Abstrakt hlavnej práce uvádza čas rešerše „do júla 2026“ a 19 porovnaní; tabuľka GRADE uvádza 12 štúdií pre CRBSI, z ktorých 11 bolo odhadnuteľných v spoločnom modeli.</em></small></p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=edta-lock-roztoky-priechodnost-cvk">EDTA lock roztoky: môžu zlepšiť priechodnosť centrálnych venóznych katétrov?</a></li>
<li><a href="article.php?slug=nacasovanie-cievneho-pristupu-avf-avg-pred-hemodialyzou">Načasovanie cievneho prístupu pred hemodialýzou: AVF potrebuje väčší predstih než AVG</a></li>
</ul>
HTML,
]];

// Avíza sa pri publikovaní neposielajú (enqueue_newsletter = false), kým ich autor výslovne neschváli.
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'citrat-heparin-uzatvaracie-roztoky-dialyzacne-katetre',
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
