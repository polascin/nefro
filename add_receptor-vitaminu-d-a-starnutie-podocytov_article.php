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
    'title' => 'Receptor vitamínu D a starnutie podocytov',
    'slug' => 'receptor-vitaminu-d-a-starnutie-podocytov',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Po vyradení génu pre receptor vitamínu D v podocytoch myší ubúdali tieto bunky rýchlejšie. Výsledok pomáha rozlíšiť význam receptora od účinku podávania vitamínu D.',
    'content' => <<<'HTML'
<p>Ak v podocytoch starej myši zistíme nižšiu expresiu receptora vitamínu D, ponúkajú sa dve vysvetlenia. Bunka mohla prísť o časť ochrany, ktorú jej sprostredkúva receptor. Rovnako však mohla znížiť jeho tvorbu až v priebehu starnutia. Porovnanie mladých a starých zvierat samo osebe tieto možnosti nerozlíši. Jie Gu a spolupracovníci preto sledovali aj to, čo sa s glomerulom stane, keď gén pre receptor vyradia cielene v podocytoch. [1]</p>
<p>V nefrologickej ambulancii sa s vitamínom D stretávame v celkom inej situácii. Poznáme koncentráciu jeho metabolitu v sére, prípadne vieme, aký prípravok pacient užíva. O množstve funkčného receptora v jednotlivých podocytoch tým získavame len veľmi obmedzenú informáciu. Práve rozdiel medzi dostupnosťou ligandu a schopnosťou bunky odpovedať naň rozhoduje o tom, ako ďaleko môžeme závery experimentu preniesť do kliniky.</p>
<figure><img src="img/receptor-vitaminu-d-a-starnutie-podocytov.webp" alt="Štylizovaný podocyt s výbežkami na povrchu glomerulovej kapiláry." width="1600" height="1000" loading="lazy"></figure>
<h2>Tri kroky k príčinnej súvislosti</h2>
<p>Receptor vitamínu D (VDR, z anglického vitamin D receptor) sa v podocytoch nachádza vo vysokej miere v jadre. Autori najskôr využili verejne dostupné údaje o génovej expresii v podocytoch mladých a starých myší. V starších bunkách našli nižšiu expresiu VDR. Čím výraznejšie sa exprimovali gény spojené s fibrózou, tým nižšia bola expresia receptora. Takýto súbeh môže vzniknúť aj vtedy, keď oba javy vyvolá tretí proces. [1]</p>
<p>Ďalší krok umožnil skúmať jednotlivé bunkové populácie. Vedci sekvenovali ribonukleovú kyselinu jednotlivých buniek obličiek myší s vyradeným génom pre receptor a kontrolných zvierat. Z celého súboru buniek potom podrobnejšie analyzovali podocyty. Pri analýze celej obličky by sa zmena zastúpenia jednotlivých buniek mohla ľahko zameniť za zmenu génovej aktivity v konkrétnej bunke. [1]</p>
<p>V podocytoch bez receptora našli výraznejšie zastúpenie skupín génov súvisiacich s bunkovou senescenciou, zmenami sekrécie pri senescencii, poruchou funkcie mitochondrií a apoptózou. Výsledok opisuje aktivitu súborov génov. Sám osebe ešte neudáva počet zaniknutých podocytov ani mieru poruchy filtrácie. Práve preto je dôležitá posledná časť práce. [1]</p>
<p>Pri cielenom vyradení génu v podocytoch hodnotili autori zvieratá v rôznom veku. Zistili rýchlejší úbytok podocytov a výraznejšie poruchy ich ultraštruktúry. S vekom sa zvýraznila glomeruloskleróza a zhoršovala sa funkcia obličiek. Súlad molekulových, morfologických a funkčných nálezov posilňuje záver, že strata receptora sa v tomto modeli na poškodení glomerulu príčinne podieľa. [1]</p>
<h2>Čo znamená senescencia pri hodnotení podocytu</h2>
<p>Zmeny vedúce k strate bunky a zmeny správania bunky, ktorá v glomerule zostáva, treba od seba oddeliť. Pri apoptóze bunka zaniká. Pri senescencii môže pretrvávať a meniť prostredie svojho okolia tým, čo vylučuje. Aj pri zhodnom počte zachovaných podocytov môže byť teda biologický stav glomerulu odlišný. Práca zachytáva znaky oboch dejov. [1]</p>
<p>Z nálezu spoločnej aktivácie viacerých génových programov sa nedá bezpečne zostaviť ich časové poradie. Porucha mitochondrií môže predchádzať ďalším prejavom poškodenia, ale môže sa aj prehlbovať v už poškodenej bunke. Na rozlíšenie týchto možností by bolo potrebné samostatne zasiahnuť do predpokladaného medzičlánku a sledovať, či sa pritom zmení ďalší osud podocytu.</p>
<h2>Súvislosť s autofágiou pri diabetickom poškodení</h2>
<p>Lang Shi a spolupracovníci skúmali, ako signalizácia prostredníctvom VDR súvisí s autofágiou, ktorou bunka odbúrava a recykluje vlastné súčasti. V experimentálnej diabetickej nefropatii našli pokles expresie receptora aj autofágie. Kalcitriol zmiernil poškodenie obličiek diabetických potkanov a poškodenie kultivovaných podocytov vystavených vysokej koncentrácii glukózy. [2]</p>
<p>Osobitne sledovali bielkovinu ATG16L1, ktorá sa podieľa na autofágii. Keď v kultivovaných bunkách potlačili expresiu receptora alebo tejto bielkoviny, ochranný účinok kalcitriolu sa stratil. Takýto pokus pomáha určiť, od ktorých súčastí bunkovej odpovede účinok závisí. Nedokazuje však, že rovnakým mechanizmom vzniká celý obraz starnutia glomerulu. Vysoká koncentrácia glukózy a postupujúci vek predstavujú rozdielne podmienky poškodenia. [1, 2]</p>
<h2>Prečo klinická štúdia VITAL odpovedá na inú otázku</h2>
<p>V randomizovanej štúdii VITAL skúmali u pacientov s diabetom 2. typu účinok parikalcitolu na albuminúriu. Zaradili 281 účastníkov. Vopred určené hlavné porovnanie spájalo obe dávkové skupiny parikalcitolu a porovnávalo ich s placebom podľa zmeny pomeru albumínu ku kreatinínu v moči. [3]</p>
<p>V spojených skupinách pri parikalcitole klesol pomer o 16 %, pri placebe o 3 %. Autormi vypočítaný rozdiel medzi skupinami bol −15 % s 95 % intervalom spoľahlivosti −28 až 1 % (p = 0,071). Výsledok hlavného porovnania pripúšťa pokles albuminúrie, ale aj prakticky nulový rozdiel. Ide o relatívne zmeny pomeru koncentrácií. Jednoduché odčítanie percentuálnych zmien v ramenách by nezodpovedalo publikovanému odhadu účinku. [3]</p>
<p>Ani jednoznačný účinok na albuminúriu by sám osebe nepreukázal, že sa podarilo spomaliť biologické starnutie podocytov. Naopak, neistota hlavného klinického výsledku nevyvracia ochrannú úlohu receptora v myšom modeli. V prvom prípade sa skúša, či sa dá funkcia zachovanej signalizačnej dráhy liekom ovplyvniť. V druhom sa zisťuje, aké následky má jej strata.</p>
<h2>Otvorená zostáva možnosť obnovy</h2>
<p>Pre ďalší výskum je rozhodujúce, či sa dá nepriaznivý priebeh zmeniť aj po vzniku prvých prejavov senescencie. Ochrana podocytu počas vývoja a dospievania zvieraťa sa môže líšiť od účinku obnovenia signalizácie v glomerule, ktorý už časť podocytov stratil. Presvedčivý pokus by musel odlíšiť zachovanie zostávajúcich buniek od skutočnej obnovy ich štruktúry a funkcie.</p>
<p>Zatiaľ máme dôvod považovať podocytový receptor za dôležitú súčasť obrany glomerulu v experimentálnom modeli. Z práce sa nedá odvodiť cieľová koncentrácia vitamínu D v sére ani indikácia na podávanie kalcitriolu či parikalcitolu s cieľom spomaliť starnutie ľudskej obličky. [1, 2, 3]</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><small><em>Jie Gu, Hao Wu, Xujiao Chen, Huaizhou You, Mengjing Wang, Li Ni, Jianping Mao, Jing Chen. Podocyte VDR deficiency accelerates podocyte senescence and glomerular aging. Nephrol Dial Transplant. 2026 (online):gfag278. <a href="https://doi.org/10.1093/ndt/gfag278" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfag278</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43170655/" target="_blank" rel="noopener noreferrer">PubMed 43170655</a> · <a href="https://academic.oup.com/ndt/advance-article/doi/10.1093/ndt/gfag278/9221667" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Lang Shi, Chao Xiao, Yafei Zhang, Yao Xia, Hongchu Zha, Jiefu Zhu, Zhixia Song. Vitamin D/vitamin D receptor/Atg16L1 axis maintains podocyte autophagy and survival in diabetic kidney disease. Ren Fail. 2022;44(1):694-705. <a href="https://doi.org/10.1080/0886022X.2022.2063744" target="_blank" rel="noopener noreferrer">DOI 10.1080/0886022X.2022.2063744</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35469547/" target="_blank" rel="noopener noreferrer">PubMed 35469547</a> · <a href="https://www.tandfonline.com/doi/full/10.1080/0886022X.2022.2063744" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Dick de Zeeuw, Rajiv Agarwal, Michael Amdahl, Paul Audhya, Daniel Coyne, Tushar Garimella, Hans-Henrik Parving, Yili Pritchett, Giuseppe Remuzzi, Eberhard Ritz, Dennis Andress. Selective vitamin D receptor activation with paricalcitol for reduction of albuminuria in patients with type 2 diabetes (VITAL study): a randomised controlled trial. Lancet. 2010;376(9752):1543-51. <a href="https://doi.org/10.1016/S0140-6736(10)61032-X" target="_blank" rel="noopener noreferrer">DOI 10.1016/S0140-6736(10)61032-X</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/21055801/" target="_blank" rel="noopener noreferrer">PubMed 21055801</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S014067361061032X" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_receptor-vitaminu-d-a-starnutie-podocytov_article',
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
