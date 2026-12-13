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
    'title' => 'Keď model rozpozná chronickú chorobu obličiek, ešte nemusí vedieť predpovedať jej vznik',
    'slug' => 'umela-inteligencia-chronicka-choroba-obliciek-diagnoza-alebo-prognoza',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Takmer dokonalá úspešnosť pri triedení existujúcich záznamov môže mať pre prognózu malú hodnotu. Dva systematické prehľady ukazujú, ako rozlíšiť diagnostickú úlohu od skutočnej predpovede.',
    'content' => <<<'HTML'
<p>Lekár dostane výsledok kreatinínu, vek a pohlavie pacienta. Model z týchto údajov veľmi presne určí, či pacient patrí do skupiny so zníženou odhadovanou glomerulovou filtráciou. Ak bola skupina v databáze vytvorená výpočtom z tých istých údajov pri tej istej návšteve, vysoká úspešnosť sa dá očakávať. Stále však nevieme, ako rýchlo bude pacient strácať funkciu obličiek a či vôbec dospeje k ich zlyhaniu.</p>
<p>Tento modelový príklad vystihuje problém, ktorý sa v literatúre o umelej inteligencii v nefrológii skrýva už v slove predikcia. V informatike sa tak označuje aj priradenie neznámej kategórie k existujúcemu záznamu. V ambulancii pod predpoveďou priebehu choroby rozumieme odpoveď na otázku, čo sa s človekom stane po dnešnom vyšetrení. Na overenie týchto dvoch úloh potrebujeme odlišné údaje. [1, 2]</p>
<h2>Odkiaľ pochádzajú údaje o takmer dokonalej presnosti</h2>
<p>Assaduzzaman a spolupracovníci po odstránení duplicitných záznamov posúdili názvy a abstrakty 249 prác. V plnom znení hodnotili 72 prác a do prehľadu zaradili 62 štúdií. Autori upozorňujú na rozdiel medzi výsledkami na verejne dostupných, vopred upravených súboroch a výsledkami pri použití údajov získaných v nemocniciach. [1]</p>
<p>Na verejných súboroch sa v niektorých prácach uvádzal podiel správnych klasifikácií 99 až 100 %. Pri nemocničných údajoch opisujú autori rozpätie približne 72 až 95 %. Jednotlivé štúdie sa však líšili výberom pacientov, cieľovou diagnózou, metódou overenia aj ukazovateľmi výkonnosti. Autori preto výsledky opísali slovne a nepočítali spoločný odhad účinku. [1]</p>
<p>Rozpätia nepredstavujú výsledok pokusu, v ktorom by sa ten istý hotový model postupne overil na dvoch súboroch s rovnakou definíciou choroby. Odčítaním krajných hodnôt sa preto nedá zistiť, o koľko klesne úspešnosť konkrétneho programu po zavedení na nefrologickom pracovisku. Výsledok môže zmeniť už to, či sa posudzujú zdraví dobrovoľníci a pacienti s pokročilou chorobou, alebo ľudia s hodnotami v blízkosti diagnostickej hranice.</p>
<figure><img src="img/umela-inteligencia-chronicka-choroba-obliciek-diagnoza-alebo-prognoza.webp" alt="Dve skupiny zdravotných záznamov ilustrujú rozdiel medzi jednotne pripravenou databázou a rôznorodými klinickými údajmi." width="1600" height="1000" loading="lazy"></figure>
<h2>Prečo samotný podiel správnych odpovedí nestačí</h2>
<p>Ak je hľadaný stav zriedkavý, model môže správne zaradiť väčšinu vyšetrených už tým, že takmer každému priradí negatívny výsledok. Na posúdenie prínosu potrebujeme vedieť, koľkých skutočne chorých zachytil, koľkých prehliadol a koľko pozitívnych výsledkov sa pri ďalšom vyšetrení nepotvrdilo. Rovnaký podiel správnych odpovedí môže skrývať veľmi odlišné rozdelenie týchto chýb.</p>
<p>Navyše treba poznať spôsob, akým sa stanovila referenčná diagnóza. Ak sa za chronickú chorobu obličiek považuje jediná nízka hodnota odhadovanej filtrácie bez predchádzajúcich výsledkov či iného dôkazu chronicity, model môže verne reprodukovať takéto označenie aj pri akútnom poškodení obličiek. Podľa odporúčaní iniciatívy Kidney Disease: Improving Global Outcomes (KDIGO) nemožno z jediného abnormálneho výsledku automaticky usúdiť na chronický priebeh. [3]</p>
<p>Takýto problém sa dodatočným zdokonaľovaním algoritmu nevyrieši. Kvalitnejšie priradenie nesprávne definovanej diagnózy môže dokonca zvýšiť zdanlivú úspešnosť, ak sa ten istý spôsob označovania použil pri vývoji aj pri skúšaní modelu.</p>
<h2>Časová následnosť ako podmienka prognózy</h2>
<p>Suleiman a spolupracovníci položili pri systematickom hodnotení literatúry prísnejšiu otázku. Za skutočnú predpoveď budúceho výsledku považovali úlohu s určiteľným východiskovým okamihom, vstupmi dostupnými najneskôr v tomto okamihu, následným obličkovým výsledkom a zmysluplným časovým odstupom. V ich súbore 169 pôvodných štúdií sa 122 venovalo rozpoznaniu alebo klasifikácii aktuálneho stavu. Jednoznačnú predpoveď budúceho vývoja obsahovalo 46 prác. Ide o samostatný prehľad s vlastným výberom literatúry. Počty prác z oboch prehľadov nemožno sčítať. [2]</p>
<p>Pri hodnotení rizika zlyhania obličiek je preto potrebné určiť, ku ktorému dňu sa má predpoveď vzťahovať. Rýchlosť poklesu filtrácie pred týmto dňom môže byť klinicky užitočným vstupom. Ak sa však na výpočet sklonu použijú aj neskoršie hodnoty kreatinínu, model získa pri skúšaní informáciu, ktorú v skutočnej ambulancii ešte nemáme. Rozhodujúce je časové zaradenie každého výsledku, hoci názov premennej zostáva rovnaký. [2]</p>
<p>Podobný problém vzniká pri opakovaných návštevách. Náhodné rozdelenie záznamov môže viesť k tomu, že rovnaký pacient je zastúpený v údajoch na vývoj aj na overenie. Pri zavedení na inom pracovisku pritom chceme vedieť, ako si program poradí s pacientmi, ktorých údaje pri vývoji vôbec nemal k dispozícii.</p>
<h2>Overenie mimo pôvodného pracoviska</h2>
<p>V druhom prehľade našli autori geografické alebo inštitucionálne externé overenie v 17 štúdiách. Použitie nezávislej externej kohorty alebo databázy uviedli iba pri štyroch. Kalibráciu hodnotilo 12 prác. Pri posudzovaní metodickej kvality nezískala žiadna štúdia celkové hodnotenie nízkeho rizika skreslenia. [2]</p>
<p>Práve kalibrácia rozhoduje o použiteľnosti číselného odhadu pri rozhovore s pacientom. Aj model, ktorý spoľahlivo zoradí ľudí od najnižšieho po najvyššie riziko, môže na inom pracovisku sústavne nadhodnocovať ich absolútne riziko. Poradie ostane správne, ale viac pacientov sa dostane nad hranicu, od ktorej sa začína príprava na náhradu funkcie obličiek. Rovnaká chyba opačným smerom môže prípravu oddialiť.</p>
<h2>S čím má zmysel nový model porovnávať</h2>
<p>V štádiách G3 až G5 chronickej choroby obličiek odporúča KDIGO na odhad absolútneho rizika zlyhania obličiek externe overenú prognostickú rovnicu. Ak má nový model podporovať rovnaké rozhodovanie, vhodným porovnaním je výkon takejto rovnice u tých istých pacientov pri rovnakom časovom horizonte a rovnakej definícii zlyhania. Výsledok triedenia laboratórnych záznamov z inej populácie na toto porovnanie nestačí. [3]</p>
<p>Z klinického hľadiska sú najzaujímavejšie prípady, pri ktorých sa nový model a zavedená rovnica rozchádzajú natoľko, že by lekár zvolil iný postup. Práve u týchto ľudí treba sledovať, či skoršie odoslanie k nefrológovi alebo príprava na transplantáciu priniesli úžitok a koľko ďalších vyšetrení vyvolali falošné poplachy. Doterajšie prehľady dokumentujú oveľa viac skúseností s triedením už existujúcich záznamov než s overovaním takýchto dôsledkov v klinickej praxi. [1, 2]</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><small><em>Md. Assaduzzaman, Nushamd-A-Shawmeem, Sourav Saha, Masud Rana Nayeem, Tapasy Rabeya, Md. Mizanur Rahman, Md Ali Hossain, Ahmed Moustafa, Suman Ahmmed, Ohidujjaman. A systematic review of machine learning and deep learning models for AI-assisted chronic kidney disease prediction. Discover Artificial Intelligence. 2026;6(1):2090. <a href="https://doi.org/10.1007/s44163-026-02847-z" target="_blank" rel="noopener noreferrer">DOI 10.1007/s44163-026-02847-z</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/?term=10.1007/s44163-026-02847-z" target="_blank" rel="noopener noreferrer">PubMed, vyhľadanie podľa DOI bez prideleného PMID</a> · <a href="https://link.springer.com/article/10.1007/s44163-026-02847-z" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Aminu Bashir Suleiman, Ahmad Tijjani Garba, Aisha Mustapha Ahmad, Kaloma Usman Majikumna, Harisu Abdullahi Shehu, Huseyin Kusetogullari. From chronic kidney disease classification to genuine early prediction: a systematic review of artificial intelligence, methodological quality, and translational evidence. Front Artif Intell. 2026;9:1976937. <a href="https://doi.org/10.3389/frai.2026.1976937" target="_blank" rel="noopener noreferrer">DOI 10.3389/frai.2026.1976937</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42973855/" target="_blank" rel="noopener noreferrer">PubMed 42973855</a> · <a href="https://www.frontiersin.org/articles/10.3389/frai.2026.1976937/full" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group (Paul E. Stevens, Sofia B. Ahmed, Juan Jesus Carrero, Bethany Foster, Anna Francis, Rasheeda K. Hall, Will G. Herrington, Guy Hill, Lesley A. Inker, Rümeyza Kazancıoğlu, Edmund Lamb, Peter Lin, Magdalena Madero, Natasha McIntyre, Kelly Morrow, Glenda Roberts, Dharshana Sabanayagam, Elke Schaeffner, Michael Shlipak, Rukshana Shroff, Navdeep Tangri, Teerawat Thanachayanont, Ifeoma Ulasi, Germaine Wong, Chih-Wei Yang, Luxia Zhang, Adeera Levin). KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney Int. 2024;105(4S):S117-S314. <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed 38490803</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253823007664" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_umela-inteligencia-chronicka-choroba-obliciek-diagnoza-alebo-prognoza_article',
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
