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
    'title' => 'Čo pridá odhad citlivosti na inzulín k predpovedi progresie kardiovaskulárno-renálno-metabolického syndrómu',
    'slug' => 'citlivost-na-inzulin-a-kardiovaskularno-renalno-metabolicky-syndrom',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'V čínskej kohorte súvisela vyššia odhadovaná citlivosť na inzulín s menšou pravdepodobnosťou progresie syndrómu. Prínos pre predpoveď u jednotlivca bol skromnejší, než by sa zdalo podľa samotného pomeru šancí.',
    'content' => <<<'HTML'
<p>Ak poznáme vek, krvný tlak, fajčenie a prítomnosť diabetu či hypertenzie, koľko ďalších informácií získame z nepriamo stanovenej citlivosti na inzulín? V práci Li a spolupracovníkov sa najvyššia a najnižšia tretina súboru podľa tohto ukazovateľa výrazne líšili v šanci na progresiu kardiovaskulárno-renálno-metabolického syndrómu. Keď však autori pridali ten istý údaj ku klinickým premenným, schopnosť modelu rozlíšiť budúcu progresiu sa zlepšila len mierne. Obe pozorovania sa dajú dobre vysvetliť zložením ukazovateľa aj definíciou progresie. [1]</p>
<h2>Čo sa v čínskej kohorte považovalo za progresiu</h2>
<p>Autori vybrali z longitudinálnej štúdie China Health and Retirement Longitudinal Study 3 707 účastníkov. V rokoch 2011 a 2012 spĺňali kritériá štádia 0 až 2. Pri vyšetrení v roku 2015 patrilo 976 z nich do štádia 3 alebo 4. Z tohto počtu zaradili 653 do tretieho a 323 do štvrtého štádia. Spoločný výsledok teda určovala predovšetkým početnejšia skupina v treťom štádiu. [1]</p>
<p>Do tretieho štádia mohol účastník postúpiť na základe vysokého desaťročného kardiovaskulárneho rizika podľa Framinghamského skóre. Ďalším kritériom bola odhadovaná glomerulová filtrácia pod 30 ml/min/1,73 m². Štvrté štádium autori identifikovali podľa výpovede účastníka o tom, či mu lekár diagnostikoval ochorenie srdca alebo cievnu mozgovú príhodu. Záznam o príhode tak nemal rovnaký spôsob overenia ako laboratórny výsledok. [1]</p>
<p>Pre nefrológa z toho vyplýva dôležité obmedzenie. K progresii podľa protokolu mohlo dôjsť aj pri nezmenenej funkcii obličiek. Naopak, zhoršenie albuminúrie alebo pokles filtrácie nemuseli stačiť na zmenu štádia podľa použitej definície. Počet prípadov progresie sa preto nedá použiť ako počet nových prípadov chronickej choroby obličiek ani ako počet hospitalizácií pre kardiovaskulárnu príhodu. Na hodnotenie prognózy samotnej choroby obličiek sa v odporúčaniach iniciatívy Kidney Disease: Improving Global Outcomes (KDIGO) uplatňujú spoločne kategórie glomerulovej filtrácie a albuminúrie. [1, 2]</p>
<figure><img src="img/citlivost-na-inzulin-a-kardiovaskularno-renalno-metabolicky-syndrom.webp" alt="Kvapka krvi na konci sklenenej kapiláry pred stojanom s laboratórnymi skúmavkami." width="1600" height="1000" loading="lazy"></figure>
<h2>Ukazovateľ, v ktorom má vyššia hodnota opačný význam</h2>
<p>Autori porovnali deväť nepriamych ukazovateľov inzulínovej rezistencie. Pri siedmich sa najvyššia tretina hodnôt spájala s vyššou šancou na progresiu. Pri aterogénnom indexe plazmy sa vzťah naprieč tretinami súboru nemenil jedným smerom. Odlišný priebeh mal aj ukazovateľ označený v práci ako estimated glucose disposal rate (eGDR), teda odhadovaná rýchlosť využitia glukózy. Čím je hodnota eGDR vyššia, tým lepšiu citlivosť na inzulín vyjadruje. [1]</p>
<p>Do výpočtu eGDR vstupujú obvod pása, údaj o hypertenzii a koncentrácia glykovaného hemoglobínu. Výpočet tak spája mieru abdominálnej obezity, dlhodobejšiu expozíciu zvýšenej glykémii a informáciu o tlaku krvi. U dvoch ľudí môže podobná výsledná hodnota vzniknúť odlišnou kombináciou týchto znakov. Vypočítaný index nemožno zamieňať s priamym meraním využitia glukózy v kontrolovaných metabolických podmienkach. [1]</p>
<p>V upravenej analýze dosiahol pomer šancí na progresiu pri porovnaní najvyššej s najnižšou tretinou eGDR hodnotu 0,614 (95 % interval spoľahlivosti 0,502 až 0,751). Pomer šancí porovnáva v jednotlivých skupinách pomer pravdepodobnosti progresie k pravdepodobnosti, že k nej nedôjde. Na vyjadrenie absolútneho rozdielu pravdepodobností treba poznať aj východiskové riziko. Z výsledku nemožno odvodiť účinok liečby, ktorá by u konkrétneho človeka zmenila jednu zo zložiek indexu. [1]</p>
<h2>Prečo môže byť prírastok informácie malý</h2>
<p>Predstavme si dve konzultácie nad tým istým výsledkom. Pri prvej poznáme iba vek a pohlavie. Hodnota eGDR nepriamo doplní údaje o hypertenzii, obvode pása aj glykovanom hemoglobíne. Pri druhej sú už známe diagnóza diabetu, hypertenzia aj nameraný systolický tlak. Časť informácie, ktorú index prináša, sme teda využili skôr, ako sme ho vypočítali.</p>
<p>V samostatne vyčlenenej časti pôvodného súboru sa po pridaní eGDR k veku a pohlaviu zvýšil index zhody z 0,614 na 0,635. Pri širšom klinickom modeli sa zvýšil z 0,680 na 0,692. V tejto analýze ide o schopnosť prisúdiť vyššiu mieru rizika človeku, u ktorého nastala progresia, ako človeku bez progresie. Hodnota 0,692 neudáva pravdepodobnosť progresie u pacienta s konkrétnym výsledkom. [1]</p>
<p>Inou otázkou je kalibrácia. Ak model priradí skupine ľudí rovnaké riziko, malo by sa približovať podielu tých, u ktorých sa sledovaný výsledok skutočne vyskytne. Dva modely môžu zoradiť účastníkov rovnako a pritom im pripísať rozdielne absolútne riziko. Z malého posunu indexu zhody preto ešte nevieme, či by zmena výpočtu ovplyvnila rozhodovanie na hranici, pri ktorej by lekár zmenil ďalší postup.</p>
<h2>Keď sa riziko predpovedá pomocou iného rizikového skóre</h2>
<p>Časť vstupných údajov súvisí aj s kritériami, podľa ktorých sa neskôr určuje pokročilé štádium. Človek s vyšším tlakom má už na začiatku iný rizikový profil. Ak má vyšší tlak aj pri ďalšom vyšetrení, ovplyvní to jeho vypočítané kardiovaskulárne riziko a nepriamo rozhodne aj o zaradení do tretieho štádia. Model sa tak môže sčasti naučiť predvídať, kto v budúcnosti prekročí hranicu iného skóre. Autori toto prekrývanie rozoberajú a skúšali ho obmedziť viacerými doplnkovými analýzami. [1]</p>
<p>Pre klinickú interpretáciu je zvlášť užitočná analýza obmedzená na štvrté štádium. Po pridaní eGDR k pôvodnému klinickému modelu sa index zhody zvýšil z 0,694 na 0,710. Smer vzťahu sa zachoval aj po vypustení tretieho štádia zo sledovaného výsledku. Zostáva však neistota spojená so zisťovaním diagnóz podľa údajov poskytnutých účastníkmi. [1]</p>
<h2>Čo pridalo strojové učenie</h2>
<p>V prieskumnej časti porovnali autori päť algoritmov. Najvyššiu číselnú hodnotu plochy pod krivkou závislosti senzitivity od podielu falošne pozitívnych výsledkov dosiahol algoritmus Extreme Gradient Boosting (XGBoost), a to 0,729. Využíval vek, pohlavie, fajčenie, systolický tlak, diabetes, hypertenziu a eGDR. Pri obmedzení vstupov na vek, pohlavie a eGDR dosiahol hodnotu 0,673. Výsledok rozsiahlejšieho modelu preto nemožno pripísať jedinému metabolickému ukazovateľu. [1]</p>
<p>Na vývoj a overenie použili oddelené časti tej istej čínskej kohorty. Zostali v nich spoločné spôsoby merania, zisťovania diagnóz aj výberu účastníkov. Pri použití v nefrologickej ambulancii by sa zmenil už samotný podiel osôb s nízkou filtráciou. Pacient, ktorý pre pokročilú chorobu obličiek spĺňa kritériá tretieho štádia pri prvej návšteve, sa do skúmanej východiskovej skupiny ani nemohol dostať. [1]</p>
<p>Výsledky najlepšie vystihujú vzťah medzi metabolickým profilom a neskorším zaradením do pokročilého štádia u ľudí v skorších štádiách syndrómu. Pred prípadným využitím v ambulancii by bolo potrebné v nezávislom súbore ukázať, pri ktorých rozhodnutiach vedie pridaný údaj k lepšiemu výsledku starostlivosti. Štúdia vyšla v časopise Scientific Reports v recenzovanej verzii pred konečnou redakčnou úpravou. [1]</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><small><em>Xueyan Li, Fuxu Wang, Yu Guo, Peng Li, Rongyao Hou, Shiyin Ma, Deguo Meng, Zhi Mao, Ruogu Lu, Xudong Pan, Xiaoyan Zhu. Insulin resistance indices and progression of cardiovascular-kidney-metabolic syndrome in middle-aged and elderly Chinese adults: a prospective cohort study with machine learning. Scientific Reports. 2026 (online). <a href="https://doi.org/10.1038/s41598-026-84242-3" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41598-026-84242-3</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/?term=10.1038/s41598-026-84242-3" target="_blank" rel="noopener noreferrer">PubMed, vyhľadanie podľa DOI bez prideleného PMID</a> · <a href="https://www.nature.com/articles/s41598-026-84242-3" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group (Paul E. Stevens, Sofia B. Ahmed, Juan Jesus Carrero, Bethany Foster, Anna Francis, Rasheeda K. Hall, Will G. Herrington, Guy Hill, Lesley A. Inker, Rümeyza Kazancıoğlu, Edmund Lamb, Peter Lin, Magdalena Madero, Natasha McIntyre, Kelly Morrow, Glenda Roberts, Dharshana Sabanayagam, Elke Schaeffner, Michael Shlipak, Rukshana Shroff, Navdeep Tangri, Teerawat Thanachayanont, Ifeoma Ulasi, Germaine Wong, Chih-Wei Yang, Luxia Zhang, Adeera Levin). KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney Int. 2024;105(4S):S117-S314. <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed 38490803</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253823007664" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_citlivost-na-inzulin-a-kardiovaskularno-renalno-metabolicky-syndrom_article',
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
