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
    'title' => 'Intravitreálne inhibítory VEGF a kardiorenálne nežiaduce udalosti',
    'slug' => 'intravitrealne-anti-vegf-obliciek-kardiovaskularne-udalosti',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Anglická kohorta nezistila celkovú súvislosť intravitreálnych inhibítorov VEGF s poklesom eGFR. U pacientov bez diabetu bola liečba spojená s vyšším rizikom novej hypertenzie.',
    'content' => <<<'HTML'
<p>Anglická kohortová štúdia z primárnej starostlivosti porovnala pacientov začínajúcich intravitreálnu liečbu inhibítormi vaskulárneho endotelového rastového faktora (VEGF) s aktívnymi komparátormi. Celkovo nezistila súvislosť s poklesom odhadovanej glomerulovej filtrácie aspoň o 40 %. U pacientov bez diabetu však bola liečba spojená s vyšším rizikom novej hypertenzie a objavili sa signály poškodenia obličiek u pacientov so zvýšenou albuminúriou. [1]</p>
<figure><img src="img/intravitrealne-anti-vegf-obliciek-kardiovaskularne-udalosti.jpg" width="1600" height="1000" loading="lazy" alt="Detailný pohľad na ľudské oko s viditeľnou dúhovkou a zreničkou."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Prečo sa nefrológ zaujíma o injekcie do oka</h2>
<p>Inhibítory VEGF sa podávajú do sklovca pri vekom podmienenej degenerácii makuly, diabetickom makulárnom edéme a ďalších ochoreniach sietnice. Pri systémovom podaní v onkológii je známe, že blokáda VEGF zhoršuje hypertenziu, zvyšuje proteinúriu a môže vyvolať trombotickú mikroangiopatiu. [2] Pri intravitreálnom podaní sú dávky nižšie, systémová absorpcia a pokles cirkulujúceho VEGF však boli opakovane preukázané. Hanna a spolupracovníci opísali tri prípady trombotickej mikroangiopatie, ktoré sa vyvinuli 6 až 11 mesiacov po začatí intravitreálnej liečby. [2]</p>
<p>Veľká americká kohorta 1 731 782 veteránov s diabetom 2. typu zistila, že pacienti s intravitreálnymi injekciami mali päťročnú kumulatívnu incidenciu akejkoľvek systémovej nežiaducej udalosti 37,0 % oproti 18,4 % bez injekcií (upravený pomer šancí 1,8). [3] Takéto porovnanie s pacientmi bez liečby je však silno ovplyvnené závažnosťou diabetu.</p>
<h2>Metodika</h2>
<p>Autori použili elektronické záznamy anglických praktických lekárov z databázy CPRD Aurum prepojené s nemocničnými údajmi v období od marca 2013 do marca 2020. Ide o kohortu nových používateľov s aktívnym komparátorom: pacientov s diabetom začínajúcich intravitreálnu liečbu inhibítormi VEGF porovnali s pacientmi liečenými laserovou fotokoaguláciou a pacientov bez diabetu s pacientmi po operácii katarakty. Primárnym ukazovateľom bol pokles odhadovanej glomerulovej filtrácie (eGFR) aspoň o 40 %. Asociácie odhadovali Coxovou regresiou s vážením podľa skóre náchylnosti. [1]</p>
<h2>Výsledky</h2>
<p>Kohorta s diabetom zahŕňala 8033 dospelých (4650 s inhibítormi VEGF a 3383 s laserom), kohorta bez diabetu 185 355 dospelých (4491 s inhibítormi VEGF a 180 864 po operácii katarakty). Priemerné sledovanie bolo približne tri roky. [1]</p>
<div class="table-responsive" role="region" aria-label="Intravitreálne inhibítory VEGF a kardiorenálne výsledky" tabindex="0">
<table>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">Pomer rizík (95 % CI)</th></tr></thead>
<tbody>
<tr><th scope="row">Pokles eGFR aspoň o 40 %, s diabetom</th><td>1,09 (od 0,94 do 1,26)</td></tr>
<tr><th scope="row">Pokles eGFR aspoň o 40 %, bez diabetu</th><td>1,08 (od 0,95 do 1,23)</td></tr>
<tr><th scope="row">Nová hypertenzia, bez diabetu</th><td>1,32 (od 1,14 do 1,51)</td></tr>
</tbody>
</table>
</div>
<p>CI je interval spoľahlivosti. Riziko novej hypertenzie bolo najvyššie počas prvých šiestich mesiacov. U pacientov s diabetom bolo v prvom roku po začatí liečby vyššie riziko progresie albuminúrie. Pacienti so zvýšenou albuminúriou na začiatku mali, s diabetom aj bez neho, vyššie riziko poklesu eGFR. Pre infarkt myokardu, cievnu mozgovú príhodu, srdcové zlyhanie a kardiovaskulárne úmrtie sa konzistentná súvislosť nezistila. [1]</p>
<h2>Interpretácia</h2>
<p>Hlavný výsledok je upokojujúci: pri bežnom používaní intravitreálnych inhibítorov VEGF sa výrazný pokles funkcie obličiek v celej populácii nezistil. Signály v podskupinách sú však biologicky zrozumiteľné. Hypertenzia a albuminúria sú typické účinky blokády VEGF a ich skorý nástup po začatí liečby zodpovedá farmakologickému účinku. Pacienti so zvýšenou albuminúriou môžu mať menšiu rezervu glomerulového endotelu.</p>
<p>Autori sami upozorňujú, že počet ukazovateľov a dodatočných analýz podľa vrstiev a časových období zvyšuje pravdepodobnosť náhodných nálezov. [1] Signály v podskupinách preto nie sú dôkazom, ale dôvodom na prospektívne overenie.</p>
<p>Klinicky z toho vyplýva rozumné pravidlo, ktoré navrhujú aj autori: u rizikových pacientov, najmä so zvýšenou albuminúriou, zvážiť pri začatí intravitreálnej liečby kontrolu krvného tlaku, albuminúrie a funkcie obličiek. [1] Pri neobjasnenom zhoršení proteinúrie alebo funkcie obličiek u pacienta s intravitreálnou liečbou je vhodné na túto súvislosť myslieť, ako ukazujú aj opísané prípady trombotickej mikroangiopatie. [2]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Observačný dizajn s možným reziduálnym skreslením, najmä závažnosťou diabetu a indikáciou liečby.</li>
<li>Chýbali údaje o konkrétnom lieku (napríklad ranibizumab, aflibercept, bevacizumab) a o dávke.</li>
<li>Veľký počet ukazovateľov a analýz podskupín zvyšuje riziko náhodných nálezov.</li>
<li>Spracované podľa abstraktu, plný text nebol dostupný v PubMed Central.</li>
</ul>
<h2>Záver</h2>
<p>Intravitreálne inhibítory VEGF neboli v rutinnej praxi celkovo spojené so závažným poklesom funkcie obličiek. U pacientov bez diabetu súviseli s vyšším rizikom novej hypertenzie a u pacientov so zvýšenou albuminúriou sa objavili signály poškodenia obličiek. U rizikových pacientov je rozumné sledovať tlak, albuminúriu a funkciu obličiek.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Ruth E Costello, Jennifer S Lees, John C Buchan, Ninian N Lang, James E Neffendorf, Fred Martineau, Bang Zheng, Ian J Douglas, Patrick B Mark, Laurie A Tomlinson. Intravitreal VEGF-inhibitor use and cardiorenal adverse events: An active-comparator, new-user cohort study. PLoS Med. 2026;23(12):e1005137. <a href="https://pubmed.ncbi.nlm.nih.gov/43131318/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1371/journal.pmed.1005137" target="_blank" rel="noopener noreferrer">DOI 10.1371/journal.pmed.1005137</a> · <a href="https://journals.plos.org/plosmedicine/article?id=10.1371/journal.pmed.1005137" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Ramy M Hanna, Ngoc-Tram Tran, Sapna S Patel, Jean Hou, Kenar D Jhaveri, Rushang Parikh, Umut Selamet, Lena Ghobry, Olivia Wassef, Marina Barsoum, Vanesa Bijol, Kamyar Kalantar-Zadeh, Alex Pai, Alpesh Amin, Baruch Kupperman, Ira B Kurtz. Thrombotic Microangiopathy and Acute Kidney Injury Induced After Intravitreal Injection of Vascular Endothelial Growth Factor Inhibitors VEGF Blockade-Related TMA After Intravitreal Use. Front Med (Lausanne). 2020;7:579603. <a href="https://pubmed.ncbi.nlm.nih.gov/33117836/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.3389/fmed.2020.579603" target="_blank" rel="noopener noreferrer">DOI 10.3389/fmed.2020.579603</a> · <a href="https://www.frontiersin.org/journals/medicine/articles/10.3389/fmed.2020.579603/full" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Sidra Zafar, Annette Walder, Salim Virani, Kristin Biggerstaff, Silvia Orengo-Nania, Jonathan Chang, Roomasa Channa. Systemic Adverse Events Among Patients With Diabetes Treated With Intravitreal Anti-Vascular Endothelial Growth Factor Injections. JAMA Ophthalmol. 2023;141(7):658-666. <a href="https://pubmed.ncbi.nlm.nih.gov/37261816/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1001/jamaophthalmol.2023.2098" target="_blank" rel="noopener noreferrer">DOI 10.1001/jamaophthalmol.2023.2098</a> · <a href="https://jamanetwork.com/journals/jamaophthalmology/fullarticle/2805503" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'intravitrealne-anti-vegf-obliciek-kardiovaskularne-udalosti',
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
