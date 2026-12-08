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
    'title' => 'Mesačná titrácia parikalcitolu pri sekundárnej hyperparatyreóze na hemodialýze',
    'slug' => 'paricalcitol-mesacna-titracia-sekundarna-hyperparatyreoza',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Čínska kohorta sledovala 30 mesiacov hemodialyzovaných pacientov s mesačnou titráciou parikalcitolu. Všetky tri biochemické ciele naraz splnilo 72,2 % z nich, štúdia však nemala kontrolnú skupinu.',
    'content' => <<<'HTML'
<p>Čínska prospektívna kohorta sledovala 30 mesiacov pacientov na udržiavacej hemodialýze so sekundárnou hyperparatyreózou, ktorým intravenózny parikalcitol upravovali podľa mesačných hodnôt parathormónu, vápnika a fosfátov. Na konci sledovania splnilo všetky tri biochemické ciele naraz 72,2 % pacientov. Štúdia nemala kontrolnú skupinu a nesledovala klinické výsledky, preto opisuje uskutočniteľnosť protokolu, nie jeho prínos pre prežívanie alebo zlomeniny. [1]</p>
<figure><img src="img/paricalcitol-mesacna-titracia-sekundarna-hyperparatyreoza.jpg" width="1600" height="1000" loading="lazy" alt="Trabekulárna kosť s dreňovými priestormi v mikroskopickom zväčšení."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Prečo sa o tom vôbec diskutuje</h2>
<p>Sekundárna hyperparatyreóza patrí k najstarším a zároveň najmenej uzavretým problémom dialyzačnej starostlivosti. Kalcitriol a jeho analógy znižujú parathormón, ale zvyšujú črevnú absorpciu vápnika aj fosfátov. Lekár preto stále balansuje medzi supresiou parathormónu a rizikom hyperkalciémie, hyperfosfatémie a cievnej kalcifikácie.</p>
<p>Parikalcitol bol vyvinutý ako selektívnejší aktivátor receptora vitamínu D. V dvojito zaslepenej randomizovanej štúdii u 263 hemodialyzovaných pacientov dosiahol aspoň 50 % pokles parathormónu rýchlejšie než kalcitriol a pacienti mali menej pretrvávajúcich epizód hyperkalciémie alebo zvýšeného súčinu vápnika a fosfátov. [4] Historická kohorta s viac ako 67 000 pacientmi zistila u liečených parikalcitolom o 16 % nižšiu upravenú mortalitu než u liečených kalcitriolom. [5] Išlo však o observačné porovnanie s rizikom reziduálneho skreslenia, nie o dôkaz príčinnej súvislosti.</p>
<p>Na úrovni tvrdých výsledkov je obraz triezvejší. Systematický prehľad a metaanalýza randomizovaných štúdií so 128 štúdiami a 11 270 účastníkmi s CKD nenašli vplyv liečby vitamínom D na celkovú mortalitu oproti placebu (relatívne riziko 1,04; 95 % CI od 0,84 do 1,24). Liečba spoľahlivo znižovala parathormón a alkalickú fosfatázu, ale zvyšovala sérový vápnik. Účinok na zlomeniny a kardiovaskulárnu smrť zostal neistý. [6] Práve preto majú dlhodobé údaje o biochemickej kontrole zmysel iba vtedy, keď ich čitateľ neprekladá automaticky do klinického prínosu.</p>
<h2>Ako bola štúdia navrhnutá</h2>
<p>Wang a spolupracovníci zaradili 386 pacientov na udržiavacej hemodialýze, ktorí dostávali intravenózny parikalcitol podľa dynamického protokolu. Dávka sa upravovala každý mesiac podľa intaktného parathormónu (iPTH), vápnika a fosfátov. Primárnym výsledkom bolo súčasné dosiahnutie troch cieľov: iPTH od 150 do 300 pg/ml, vápnik od 2,1 do 2,5 mmol/l a fosfáty od 0,87 do 1,45 mmol/l. Druhým primárnym výsledkom bola bezpečnosť. [1]</p>
<p>Abstrakt neuvádza podrobnosti o zaraďovacích kritériách, súbežnej liečbe kalcimimetikami a viazačmi fosfátov, vstupných hodnotách ani o dôvodoch vypadnutia. Plný text som nemal k dispozícii, preto tieto údaje v článku neuvádzam. Všetky čísla v nasledujúcej časti pochádzajú z abstraktu v databáze PubMed.</p>
<h2>Výsledky</h2>
<p>Sledovanie dokončilo 363 z 386 pacientov. Kombinovaný cieľ dosiahlo na konci 30. mesiaca 72,2 % pacientov a počas celého sledovania sa podiel neznížil pod 64 %. Jednotlivo bol cieľ splnený u 85,1 % pacientov pre iPTH, u 83,7 % pre vápnik a u 79,6 % pre fosfáty. Hyperkalciémia sa vyskytla v menej ako 5 % meraní. Počas sledovania nebola vykonaná žiadna paratyreoidektómia. [1]</p>
<p>Pre prax je najzaujímavejšie posledné zistenie: viac ako polovica pacientov potrebovala každý mesiac úpravu liečby týkajúcu sa parikalcitolu, aby sa kontrola udržala. Autori z toho vyvodzujú, že stabilita minerálneho metabolizmu závisí od aktívneho a priebežného riadenia, a navrhujú, aby odporúčania vyžadovali mesačné sledovanie. [1]</p>
<h2>Ako výsledky čítať</h2>
<p>Prvou hranicou je chýbajúci komparátor. Bez súbežnej skupiny so štandardným intervalom kontrol nemožno povedať, či by menej časté úpravy dosiahli podobný alebo horší výsledok. Vysoké percento dosiahnutých cieľov môže odrážať aj výber pacientov, organizáciu strediska a súbežnú liečbu, ktorú abstrakt nepopisuje.</p>
<p>Druhou hranicou je analýza pacientov, ktorí dokončili sledovanie. Dvadsaťtri pacientov, ktorí z rôznych dôvodov vypadli, mohlo mať horšiu kontrolu alebo závažnejšiu chorobu. Ak sa výsledok počíta len z tých, ktorí zostali, môže byť optimistickejší než v celej zaradenej populácii.</p>
<p>Treťou hranicou je zvolený cieľ. Rozpätie iPTH od 150 do 300 pg/ml vychádza zo staršej koncepcie a je užšie než odporúčanie KDIGO. Odporúčanie KDIGO pre CKD G5D navrhuje udržiavať iPTH približne v rozpätí dvoj- až deväťnásobku hornej hranice referenčných hodnôt použitej metódy a pri vápniku zdôrazňuje predovšetkým predchádzanie hyperkalciémii. [2] Komentár KDOQI k aktualizácii z roku 2017 upozorňuje, že pri liečbe parathormónu a pri cieľoch vápnika zostávajú odborné rozdiely. [3] Dosiahnutie úzkeho cieľa teda nie je to isté ako dosiahnutie cieľa, ktorý by bol podložený klinickými výsledkami.</p>
<p>Štvrtou hranicou je jazyk záveru. Údaj, že nebola potrebná paratyreoidektómia, je pozoruhodný, ale bez kontrolnej skupiny a bez údajov o vstupnej závažnosti hyperparatyreózy ho nemožno interpretovať ako účinok protokolu. Odporúčanie zaviesť povinné mesačné monitorovanie do odporúčaní presahuje to, čo štúdia s týmto dizajnom dokáže preukázať.</p>
<h2>Čo z toho vyplýva pre dialyzačné stredisko</h2>
<p>Štúdia ukazuje, že systematický protokol s mesačnou úpravou dávky je v bežnej prevádzke uskutočniteľný a dlhodobo udržateľný. Pre stredisko, ktoré parathormón kontroluje v dlhších intervaloch, je to podnet zamyslieť sa nad tým, ako rýchlo reaguje na trend hodnôt. KDIGO pre G5D navrhuje sledovať vápnik a fosfáty každý jeden až tri mesiace a parathormón každé tri až šesť mesiacov, pričom pri liečbe a pri výrazných zmenách sa intervaly primerane skracujú. [2] Mesačné meranie vápnika a fosfátov je v mnohých strediskách bežné; mesačné meranie parathormónu znamená vyššie náklady a viac rozhodnutí.</p>
<p>Hypotetický príklad ilustruje dôsledok: pacient s iPTH 320 pg/ml a hraničným vápnikom by podľa protokolu dostal úpravu dávky už po mesiaci, pri trojmesačnom intervale až o dva mesiace neskôr. Či tento rozdiel ovplyvní kostné alebo cievne výsledky, štúdia neurčuje.</p>
<p>Rozhodnutie o voľbe medzi parikalcitolom, kalcitriolom a kalcimimetikami zostáva individuálne. KDIGO pri CKD G5D, ktorá vyžaduje liečbu znižujúcu parathormón, navrhuje kalcimimetiká, kalcitriol, analógy vitamínu D alebo ich kombináciu bez preferencie jedného prístupu. [2] Táto kohorta poradie nemení, pretože nič neporovnávala.</p>
<h2>Záver</h2>
<p>Mesačne titrovaný parikalcitol udržal biochemické ciele minerálneho metabolizmu počas 30 mesiacov u približne dvoch tretín až troch štvrtín pacientov, ktorí ostali v sledovaní. Výsledok opisuje fungujúci protokol, nie preukázaný klinický prínos. Kto chce z neho čerpať, môže prevziať myšlienku pravidelnej a rýchlej reakcie na trend, nie automaticky úzky cieľ parathormónu ani tvrdenie o potrebe povinného mesačného monitorovania.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Huishang Wang, Shan Wu, Hang Xu, Shanshan Fan, Yuhong Wu, Sijia Yang, Juan Zhang, Xishan Xiong. Monthly Biomarker-Guided Intravenous Paricalcitol Dosing and Mineral Metabolism Outcomes in Maintenance Hemodialysis: A 30-Month Prospective Cohort Study. Hemodial Int. 2026. <a href="https://pubmed.ncbi.nlm.nih.gov/43144690/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1111/hdi.70147" target="_blank" rel="noopener noreferrer">DOI 10.1111/hdi.70147</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/hdi.70147" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD-MBD Update Work Group. KDIGO 2017 Clinical Practice Guideline Update for the Diagnosis, Evaluation, Prevention, and Treatment of Chronic Kidney Disease-Mineral and Bone Disorder (CKD-MBD). Kidney Int Suppl (2011). 2017;7(1):1-59. <a href="https://pubmed.ncbi.nlm.nih.gov/30675420/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kisu.2017.04.001" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kisu.2017.04.001</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2157171617300011" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Tamara Isakova, Thomas L Nickolas, Michelle Denburg, Sri Yarlagadda, Daniel E Weiner, Orlando M Gutiérrez, Vinod Bansal, Sylvia E Rosas, Sagar Nigwekar, Jerry Yee, Holly Kramer. KDOQI US Commentary on the 2017 KDIGO Clinical Practice Guideline Update for the Diagnosis, Evaluation, Prevention, and Treatment of Chronic Kidney Disease-Mineral and Bone Disorder (CKD-MBD). Am J Kidney Dis. 2017;70(6):737-751. <a href="https://pubmed.ncbi.nlm.nih.gov/28941764/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1053/j.ajkd.2017.07.019" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2017.07.019</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638617308983" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Stuart M Sprague, Francisco Llach, Michael Amdahl, Carol Taccetta, Daniel Batlle. Paricalcitol versus calcitriol in the treatment of secondary hyperparathyroidism. Kidney Int. 2003;63(4):1483-90. <a href="https://pubmed.ncbi.nlm.nih.gov/12631365/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1046/j.1523-1755.2003.00878.x" target="_blank" rel="noopener noreferrer">DOI 10.1046/j.1523-1755.2003.00878.x</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253815490271" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Ming Teng, Myles Wolf, Edmund Lowrie, Norma Ofsthun, J Michael Lazarus, Ravi Thadhani. Survival of patients undergoing hemodialysis with paricalcitol or calcitriol therapy. N Engl J Med. 2003;349(5):446-56. <a href="https://pubmed.ncbi.nlm.nih.gov/12890843/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa022536" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa022536</a> · <a href="https://www.nejm.org/doi/abs/10.1056/NEJMoa022536" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Wing-Chi G Yeung, Suetonia C Palmer, Giovanni F M Strippoli, Benjamin Talbot, Nasir Shah, Carmel M Hawley, Nigel D Toussaint, Sunil V Badve. Vitamin D Therapy in Adults With CKD: A Systematic Review and Meta-analysis. Am J Kidney Dis. 2023;82(5):543-558. <a href="https://pubmed.ncbi.nlm.nih.gov/37356648/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1053/j.ajkd.2023.04.003" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2023.04.003</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638623006935" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'paricalcitol-mesacna-titracia-sekundarna-hyperparatyreoza',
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
