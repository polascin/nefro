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
    'title' => 'Modifikovaný kreatinínový index a mortalita pri peritoneálnej dialýze',
    'slug' => 'modifikovany-kreatininovy-index-mortalita-peritonealna-dialyza',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Multicentrická kohorta 820 pacientov na PD: najnižšia tretina modifikovaného kreatinínového indexu mala HR celkovej mortality 2,23 (1,19 až 4,17). Index je marker rizika, nie meranie svalovej hmoty.',
    'content' => <<<'HTML'
<p>Modifikovaný kreatinínový index (MCrI) odhaduje svalovú hmotu z údajov, ktoré dialyzačné centrum aj tak rutinne zbiera. Japonská multicentrická kohorta 820 pacientov na peritoneálnej dialýze (PD) ukázala, že pacienti v najnižšej tretine indexu mali viac ako dvojnásobné riziko úmrtia oproti pacientom v najvyššej tretine. [1]</p>
<p>Index teda zachytáva prognosticky dôležitú informáciu. Neznamená to však, že nahrádza zhodnotenie zloženia tela alebo svalovej funkcie, a jeho opakované meranie zmeny svalovej hmoty spoľahlivo nesleduje. [2]</p>
<figure><a href="img/modifikovany-kreatininovy-index-mortalita-peritonealna-dialyza.webp" rel="noopener noreferrer" target="_blank"><img src="img/modifikovany-kreatininovy-index-mortalita-peritonealna-dialyza.webp" alt="Poloschematická ilustrácia priesvitného brucha so zvýraznenou peritoneálnou dutinou, svalmi brušnej steny a stehien a peritoneálnym katétrom." width="1600" height="1000" loading="lazy" decoding="async"></a><figcaption>Ilustračná poloschematická scéna: peritoneálna dialýza a kostrové svalstvo. Nejde o snímku pacienta.</figcaption></figure>
<h2>Prečo kreatinín a svaly</h2>
<p>Kreatinín vzniká neenzymatickou premenou kreatínu, ktorý je uložený takmer výlučne v kostrovom svalstve. Pri stabilnej svalovej hmote je denná tvorba kreatinínu pomerne stála. U dialyzovaného pacienta, ktorý má malú alebo žiadnu reziduálnu funkciu obličiek, odráža sérový kreatinín najmä rovnováhu medzi tvorbou vo svaloch a odstraňovaním dialýzou. Nízky kreatinín pred dialýzou preto pri hemodialýze dlhodobo súvisí s horším prežívaním. Nejde o „dobrú funkciu“, ale o malú svalovú hmotu.</p>
<p>Bernard Canaud a spoluautori na tom postavili jednoduchý vzorec, ktorý z veku, pohlavia, sérového kreatinínu a dávky dialýzy (Kt/V) odhaduje kreatinínový index. V medzinárodnej databáze MONDO s 23 495 hemodialyzovanými pacientmi zo 16 európskych krajín súvisel vyšší zjednodušený kreatinínový index s nižšou mortalitou (HR 0,81, 95 % IS 0,79 až 0,82). Index pritom klesal zrýchlene približne päť až sedem mesiacov pred úmrtím. [3]</p>
<h2>Prenos na peritoneálnu dialýzu</h2>
<p>Pri PD je situácia zložitejšia. Pacienti majú častejšie zachovanú reziduálnu funkciu obličiek, dialýza beží nepretržite a kreatinín sa odstraňuje močom aj dialyzátom. Skupina z Hongkongu preto upravila vzorec tak, aby namiesto Kt/V z jednej hemodialýzy použil celkové týždenné Kt/V močoviny, teda súčet peritoneálneho a renálneho klírensu. [4]</p>
<p>V úvodnej kohorte 138 pacientov, ktorí prešli z PD na hemodialýzu, sa index počítaný počas PD dobre zhodoval s indexom po prechode na hemodialýzu (priemerná odchýlka 0,758 mg/kg/deň). Koreloval so svalovou hmotou určenou kreatinínovou kinetikou (r = 0,684) aj bioimpedančnou spektroskopiou (r = 0,641), nie však s hyperhydratáciou ani s tukovou hmotou. Výsledky sa potvrdili vo validačnej kohorte 605 pacientov, ktorí začínali PD. [4]</p>
<h2>Nová japonská štúdia</h2>
<p>Kazuhiro Okamura a spoluautori analyzovali pacientov z multicentrického registra PD z 20 pracovísk zaradených v rokoch 2011 až 2020 a sledovaných do roku 2021. MCrI počítali vzorcom upraveným pre PD s celkovým týždenným Kt/V močoviny a rozdelili ho na tretiny (tercily) zvlášť pre mužov a ženy. Referenciou bol najvyšší tercil. [1]</p>
<p>Súbor tvorilo 820 pacientov so sledovaním 1 873,9 pacientorokov. Zomrelo 144 z nich, 55 na infekciu. [1]</p>
<div class="table-responsive" role="region" aria-label="MCrI a mortalita pri peritoneálnej dialýze" tabindex="0">
<table>
<thead><tr><th scope="col">Porovnanie</th><th scope="col">Ukazovateľ</th><th scope="col">HR (95 % IS)</th></tr></thead>
<tbody>
<tr><th scope="row">Najnižší oproti najvyššiemu tercilu, plne upravený model</th><td>celková mortalita</td><td>2,23 (1,19 až 4,17)</td></tr>
<tr><th scope="row">Pokles MCrI o 1 smerodajnú odchýlku</th><td>celková mortalita</td><td>1,44 (1,07 až 1,94)</td></tr>
<tr><th scope="row">Najnižší oproti najvyššiemu tercilu, vopred určený úsporný model</th><td>mortalita na infekcie</td><td>3,39 (1,03 až 11,14)</td></tr>
</tbody>
</table>
</div>
<p>Autori uzatvárajú, že nižší MCrI bol nezávisle spojený s vyššou celkovou mortalitou aj mortalitou na infekcie a že index môže slúžiť ako praktický doplnkový ukazovateľ svalového a nutričného rizika, ktorý má viesť k ďalšiemu vyšetreniu výživy, svalovej funkcie a zloženia tela. [1]</p>
<h2>Interpretácia</h2>
<p><strong>Čo ukazujú dáta.</strong> V multicentrickej japonskej kohorte súvisel nízky MCrI s vyššou mortalitou nezávisle od premenných zahrnutých v modeli. Vzťah platil pri kategoriálnom aj spojitom spracovaní indexu. [1]</p>
<p><strong>Kde je výsledok slabší.</strong> Pre mortalitu na infekcie je interval spoľahlivosti veľmi široký (1,03 až 11,14) a výsledok sa týka iba úsporného modelu s menším počtom kovariátov. Pri 55 úmrtiach na infekciu ani nie je možné zahrnúť do modelu veľa premenných bez rizika nadmerného prispôsobenia. Tento výsledok považujeme za podporný, nie za samostatný dôkaz. [1]</p>
<p><strong>Čo index nedokáže.</strong> Druhá štúdia z Hongkongu sledovala 351 nových pacientov na PD a MCrI počítala každých šesť mesiacov počas dvoch rokov. Percentuálna zmena indexu sa so zmenou svalovej hmoty určenou bioimpedanciou zhodovala zle: odchýlka +4,9 % s hranicami zhody −26,6 až +36,4 %. Zmena indexu nesúvisela s prežívaním, hospitalizáciami ani peritonitídami. [2] Index je teda použiteľný ako jednorazový prognostický ukazovateľ, nie ako nástroj na sledovanie vývoja svalovej hmoty u konkrétneho pacienta.</p>
<p><strong>Hypotéza.</strong> Vzťah nízkeho indexu k infekčnej mortalite je biologicky zrozumiteľný: sarkopénia a proteínovo-energetická malnutrícia súvisia s oslabenou imunitou a horšou odolnosťou voči infekciám. Štúdia však mechanizmus neskúmala a nevieme, či by nutričná alebo pohybová intervencia zameraná na pacientov s nízkym indexom zlepšila prežívanie.</p>
<h2>Úskalia výpočtu pri PD</h2>
<p>Index pri PD závisí od celkového týždenného Kt/V, a teda aj od reziduálnej funkcie obličiek, ktorá sa v čase mení. Sérový kreatinín ovplyvňuje aj príjem mäsa, suplementácia kreatínu a hydratácia. Pri výraznej hyperhydratácii alebo pri akútnom ochorení môže index skresľovať. Kt/V navyše vychádza z odhadu objemu distribúcie močoviny, ktorý pri obéznych alebo veľmi kachektických pacientoch nemusí sedieť. Tieto obmedzenia neznehodnocujú index, ale vysvetľujú, prečo je to marker rizika, nie meranie svalov.</p>
<h2>Klinický význam</h2>
<p>MCrI sa dá vypočítať bez ďalších nákladov z údajov, ktoré sa pri PD rutinne zbierajú pri hodnotení adekvátnosti. Pacient v najnižšej tretine indexu je kandidát na podrobnejšie hodnotenie: nutričnú anamnézu, hodnotenie príjmu bielkovín a energie, bioimpedanciu alebo iné meranie zloženia tela, silu stisku ruky a funkčné testy. Takéto použitie zodpovedá aj záveru samotných autorov. [1]</p>
<p>Na sledovanie efektu nutričnej alebo pohybovej intervencie sa index nehodí. Tam je potrebné priame meranie zloženia tela a svalovej funkcie. [2]</p>
<h2>Limity</h2>
<ul>
<li>Observačný dizajn: asociácia, nie príčinný vzťah. Reziduálne skreslenie (komorbidity, zápal, reziduálna funkcia) nemožno vylúčiť.</li>
<li>Japonská populácia s inou telesnou stavbou a stravou, prenositeľnosť na európskych pacientov je neistá.</li>
<li>Abstrakt neuvádza konkrétne hraničné hodnoty tercilov ani úplné znenie vzorca.</li>
<li>Široký interval spoľahlivosti pri mortalite na infekcie, výsledok iba v úspornom modeli.</li>
<li>Vzorec pre PD bol validovaný proti svalovej hmote v hongkonskej populácii. Validácia v ďalších populáciách a proti svalovej funkcii chýba.</li>
</ul>
<h2>Záver</h2>
<p>Nízky modifikovaný kreatinínový index bol u pacientov na PD spojený s viac ako dvojnásobnou mortalitou. Index je lacný a dostupný z rutinných údajov a môže upozorniť na pacientov, ktorí potrebujú podrobnejšie nutričné a funkčné vyšetrenie. Nenahrádza však meranie zloženia tela a na sledovanie zmien svalovej hmoty v čase sa nehodí.</p>
<hr>
<p><em>Článok je určený zdravotníckym pracovníkom. Nenahrádza individuálne posúdenie pacienta.</em></p>
<h2>Literatúra</h2>
<ol>
<li><small><em>Kazuhiro Okamura, Shunsuke Yamada, Shoji Tsuneyoshi, Tomoya Hamashoji, Kazuhiko Tsuruya, Tetsuro Ago, Toshiaki Nakano. Modified Creatinine Index and Mortality in Patients Undergoing Peritoneal Dialysis: A Multicenter Cohort Study. J Ren Nutr. 2026. Online pred tlačou 5. 12. 2026. DOI: 10.1053/j.jrn.2026.11.005. <a href="https://pubmed.ncbi.nlm.nih.gov/43143127/" target="_blank" rel="noopener noreferrer">PubMed 43143127</a> · <a href="https://doi.org/10.1053/j.jrn.2026.11.005" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Miłosz Miedziaszczyk, Jack Kit-Chung Ng, Winston Wing-Shing Fung, Gordon Chun-Kau Chan, Kai-Ming Chow, Cheuk-Chun Szeto. Modified creatinine index as a noninvasive tool for the monitoring of muscle mass in peritoneal dialysis. Perit Dial Int. 2026;46(5):578-587. DOI: 10.1177/08968608261456380. <a href="https://pubmed.ncbi.nlm.nih.gov/42217156/" target="_blank" rel="noopener noreferrer">PubMed 42217156</a> · <a href="https://doi.org/10.1177/08968608261456380" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Bernard Canaud, Xiaoling Ye, Len Usvyat, Jeroen Kooman, Frank van der Sande, Jochen Raimann, Yuedong Wang, Peter Kotanko. Clinical and predictive value of simplified creatinine index used as muscle mass surrogate in end-stage kidney disease haemodialysis patients: results from the international MONitoring Dialysis Outcome initiative. Nephrol Dial Transplant. 2020;35(12):2161-2171. DOI: 10.1093/ndt/gfaa098. <a href="https://pubmed.ncbi.nlm.nih.gov/32830264/" target="_blank" rel="noopener noreferrer">PubMed 32830264</a> · <a href="https://doi.org/10.1093/ndt/gfaa098" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Jack Kit-Chung Ng, Winston Wing-Shing Fung, Gordon Chun-Kau Chan, Phyllis Mei-Shan Cheng, Wing-Fai Pang, Kai-Ming Chow, Cheuk-Chun Szeto. Modified creatinine index as a marker of skeletal muscle mass in peritoneal dialysis patients. Clin Kidney J. 2024;17(10):sfae297. DOI: 10.1093/ckj/sfae297. <a href="https://pubmed.ncbi.nlm.nih.gov/39430794/" target="_blank" rel="noopener noreferrer">PubMed 39430794</a> · <a href="https://doi.org/10.1093/ckj/sfae297" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
<p><small><em>Poznámka k dôkazom: hlavná štúdia bola spracovaná zo štruktúrovaného abstraktu v PubMed, plný text nebol dostupný. Japonský pôvod registra uvádzame podľa afiliácií autorov (Kjúšú a Nara). Údaje ďalších prác sú z ich abstraktov v PubMed. Fyziologický úvod o tvorbe kreatinínu a úskaliach výpočtu predstavuje všeobecné odborné poznatky a klinickú interpretáciu autora článku.</em></small></p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=sarkopenia-peritonealna-dialyza-modifikovany-kreatininovy-index">Sarkopénia pri peritoneálnej dialýze: prečo modifikovaný kreatinínový index nestačí</a></li>
<li><a href="article.php?slug=nutricne-riziko-albumin-peritonealna-dialyza">Nutričné skóre a samotný albumín pri odhade mortality na peritoneálnej dialýze</a></li>
<li><a href="article.php?slug=peritonealna-dialyza-po-hemodialyze-usrds-vysledky">Peritoneálna dialýza od začiatku alebo po úvodnej hemodialýze: trendy a výsledky v USA</a></li>
</ul>
HTML,
]];

// Avíza sa pri publikovaní neposielajú (enqueue_newsletter = false), kým ich autor výslovne neschváli.
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'modifikovany-kreatininovy-index-mortalita-peritonealna-dialyza',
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
