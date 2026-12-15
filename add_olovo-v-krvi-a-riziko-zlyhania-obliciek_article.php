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
    'title' => 'Olovo v krvi a riziko zlyhania obličiek v dvoch amerických kohortách',
    'slug' => 'olovo-v-krvi-a-riziko-zlyhania-obliciek',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Vyššia koncentrácia olova v krvi súvisela v spoločnej analýze s vyšším rizikom zlyhania obličiek. V každej kohorte osobitne zostával výsledok neistý.',
    'content' => <<<'HTML'
<p>Ak sa pri vyšetrení dvoch dospelých líši koncentrácia olova v krvi dvojnásobne, čo tento rozdiel znamená pre ich obličky o niekoľko desaťročí? Matthew Blum a spolupracovníci využili americké populačné vyšetrenia, pri ktorých sa koncentrácia olova stanovila už na začiatku sledovania. Výsledky spojili s registrom zlyhania obličiek. Mohli tak skúmať klinicky závažnú udalosť, ku ktorej došlo až po odbere krvi. [1]</p>
<p>Práca je zaujímavá aj spôsobom, akým sa mení istota odhadu po spojení dvoch súborov. V oboch vyšla súvislosť podobne silná a rovnakým smerom. Až v spoločnej analýze ležala dolná hranica intervalu spoľahlivosti tesne nad hodnotou zodpovedajúcou neprítomnosti vzťahu. [1]</p>
<figure><img src="img/olovo-v-krvi-a-riziko-zlyhania-obliciek.webp" alt="Uzavretá skúmavka s plnou krvou určenou na laboratórne vyšetrenie." width="1600" height="1000" loading="lazy"></figure>
<h2>Dve obdobia, rozdielna expozícia a dĺžka sledovania</h2>
<p>Autori vybrali ľudí vo veku aspoň 20 rokov z amerického prieskumu zdravia a výživy National Health and Nutrition Examination Survey (NHANES). Staršia kohorta pochádzala z rokov 1988 až 1994, novšia z priebežných vyšetrovaní v rokoch 1999 až 2016. K údajom o účastníkoch spätne priradili záznamy zo systému United States Renal Data System, ktorý zhromažďuje údaje o zlyhaní obličiek. [1]</p>
<p>V staršom súbore bolo 14 288 účastníkov s priemerným vekom 45,3 roka. Priemerná odhadovaná glomerulová filtrácia bola 99,9 ml/min/1,73 m² a priemerná koncentrácia olova v krvi 35,56 µg/l. V novšom súbore s 28 725 účastníkmi dosahoval priemerný vek 47,5 roka, filtrácia 94,8 ml/min/1,73 m² a koncentrácia olova 16,59 µg/l. Pri porovnávaní s laboratórnym výsledkom treba zachovať jednotky. Autori uvádzajú mikrogramy na liter. [1]</p>
<p>V staršej kohorte zaznamenali 303 prípadov zlyhania obličiek (2,1 %) pri priemernom sledovaní 22,8 roka. V novšej išlo o 260 prípadov (0,9 %) pri priemernom sledovaní 10,1 roka. Hoci v novšom súbore bola nižšia priemerná koncentrácia olova aj menší podiel prípadov, tieto dve percentá neposkytujú odhad účinku poklesu expozície. Staršia kohorta mala na vznik a zachytenie udalosti podstatne dlhší čas. [1]</p>
<h2>Čo porovnáva pomer rizík 1,18</h2>
<p>Výskumníci v každom období samostatne použili Coxov model so zohľadnením ďalších premenných a s váhami zohľadňujúcimi spôsob výberu účastníkov prieskumu. Výsledok vyjadrili na každé zdvojnásobenie východiskovej koncentrácie olova. V staršej kohorte bol upravený pomer rizík 1,17 (95 % interval spoľahlivosti 0,95 až 1,42), v novšej 1,22 (0,94 až 1,57). Pri spojení odhadov metaanalýzou s náhodnými efektmi dosiahli hodnotu 1,18 (1,01 až 1,38). [1]</p>
<p>Zdvojnásobenie tu vyjadruje rozdiel medzi osobami pri vstupnom vyšetrení. U toho istého človeka nemuselo počas sledovania dôjsť k žiadnemu nameranému vzostupu. Rovnaký násobok navyše predstavuje pri rôznych východiskových koncentráciách rôzny absolútny rozdiel. Z výsledku nevieme určiť hranicu, od ktorej by riziko začalo náhle stúpať.</p>
<p>Pomer rizík opisuje relatívny rozdiel v okamžitom riziku udalosti medzi porovnávanými osobami, ktoré ju dovtedy nemali. Na výpočet rozdielu v počte prípadov za určitý čas by sme potrebovali poznať aj východiskové riziko pri zvolenej koncentrácii a v danom časovom horizonte. Priemerný podiel prípadov v celej kohorte takúto referenčnú hodnotu nenahrádza.</p>
<h2>Prečo môže byť spoločný výsledok presvedčivejší</h2>
<p>To, že oba samostatné intervaly obsahujú jednotku, sa niekedy interpretuje ako dvojité nepotvrdenie hypotézy. Pritom bodové odhady ležia blízko seba. Po spojení informácií sa spresnil najmä odhad veľkosti súvislosti. Smer výsledku sa nezmenil. [1]</p>
<p>Súčasne treba priznať, že pri dvoch kohortách sa ťažko hodnotí, ako veľmi sa skutočný vzťah môže medzi populáciami líšiť. Dolná hranica spoločného intervalu 1,01 je blízka jednotke. Aj malé systematické skreslenie, ktoré by sa vyskytovalo v oboch obdobiach, môže mať pri takomto výsledku značný význam. Spojenie súborov zmenší náhodnú neistotu, ale spoločné nedostatky merania pretrvávajú.</p>
<h2>Čo ukázali vzorky odobraté vo Švédsku</h2>
<p>Johan Nilsson Sommar a spolupracovníci vyhľadali v dvoch populačných kohortách 118 ľudí, u ktorých sa neskôr rozvinulo zlyhanie obličiek. Priradili k nim 378 kontrolných osôb podľa pohlavia, veku, oblasti a času odberu. V skôr odobratých vzorkách stanovili okrem olova aj kadmium a ortuť. [2]</p>
<p>Pri zvýšení koncentrácie olova v erytrocytoch o jedno medzikvartilové rozpätie bol pomer šancí na zlyhanie obličiek 1,54 (95 % interval spoľahlivosti 1,18 až 2,00). Súvislosť pretrvávala aj po zohľadnení ďalších kovov, fajčenia, indexu telesnej hmotnosti, diabetu a hypertenzie. [2]</p>
<p>V oboch krajinách sa vyššie koncentrácie spájali s nepriaznivým výsledkom. Porovnávať priamo hodnoty 1,54 a 1,18 by však bolo zavádzajúce. Švédska štúdia hodnotila olovo v erytrocytoch, použila iný rozsah zmeny expozície a vyjadrila výsledok pomerom šancí. Americký odhad zohľadňuje čas do udalosti a vzťahuje sa na násobok koncentrácie v krvi. [1, 2]</p>
<h2>Časový odstup ešte nepreukazuje príčinu</h2>
<p>Odber krvi pred evidovaným zlyhaním obličiek je výhodou oboch prác. Začiatok poškodenia obličiek však môže výrazne predchádzať zápisu v registri. Ani priaznivá priemerná filtrácia súboru nevylučuje skorú chorobu u jednotlivcov. Jediné stanovenie koncentrácie navyše len obmedzene zachytí zmeny pracovného či domáceho prostredia počas ďalších rokov. [1, 2]</p>
<p>Pre nefrológa je užitočné odlíšiť nameranú vnútornú záťaž od jej zdroja. Výsledok vyšetrenia krvi sám nepovie, kde a ako dlho bol človek olovu vystavený. Pri podozrení na súvislosť s ochorením obličiek je preto dôležitá časová os pracovnej expozície, vývoja funkcie obličiek a ďalších rizikových faktorov. Populačný pomer rizík nemožno použiť ako dôkaz príčiny zlyhania obličiek konkrétneho pacienta ani ako odhad účinku liečebného zásahu.</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><small><em>Matthew F Blum, Amy A Schultz, Ana Navas-Acien, Brad C Astor, Morgan E Grams. Association of Blood Lead and End-Stage Kidney Disease in U.S. Adults. Clin J Am Soc Nephrol. 2026 (online). <a href="https://doi.org/10.2215/CJN.0000001271" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.0000001271</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43171144/" target="_blank" rel="noopener noreferrer">PubMed 43171144</a> · <a href="https://www.ovid.com/10.2215/CJN.0000001271" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Johan Nilsson Sommar, Maria K Svensson, Bodil M Björ, Sölve I Elmståhl, Göran Hallmans, Thomas Lundh, Staffan M I Schön, Staffan Skerfving, Ingvar A Bergdahl. End-stage renal disease and low level exposure to lead, cadmium and mercury; a population-based, prospective nested case-referent study in Sweden. Environ Health. 2013;12:9. <a href="https://doi.org/10.1186/1476-069X-12-9" target="_blank" rel="noopener noreferrer">DOI 10.1186/1476-069X-12-9</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/23343055/" target="_blank" rel="noopener noreferrer">PubMed 23343055</a> · <a href="https://link.springer.com/article/10.1186/1476-069X-12-9" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_olovo-v-krvi-a-riziko-zlyhania-obliciek_article',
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
