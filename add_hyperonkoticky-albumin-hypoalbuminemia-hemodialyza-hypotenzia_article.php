<?php

// Odborný článok: hyperonkoticky-albumin-hypoalbuminemia-hemodialyza-hypotenzia
// Ochrana – len admin alebo CLI
if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

// ── Dáta článku ───────────────────────────────────────────────────────────────

$articles = [];

$articles[] = [
    'title'        => 'Hyperonkotický albumín pred hemodialýzou: úzka indikácia, slabé dôkazy',
    'slug'         => 'hyperonkoticky-albumin-hypoalbuminemia-hemodialyza-hypotenzia',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Pri hospitalizovaných pacientoch s výraznou hypoalbuminémiou znížil 25 % albumín pred dialýzou výskyt symptomatickej hypotenzie. Celkový objem ultrafiltrácie sa nezvýšil. Medzinárodné odporúčanie albumín na tento účel neodporúča.',
    'content'      => <<<'HTML'
<p>Hospitalizovaný pacient s albuminémiou 25 g/l je preťažený tekutinami, no každá dialýza sa končí hypotenziou a predčasným ukončením ultrafiltrácie. Myšlienka podať pred procedúrou koncentrovaný albumín a „pritiahnuť“ tekutinu z intersticia do ciev je lákavá. Japonskí autori túto prax zhrnuli v cielenom prehľade a navrhli rámec rozumného používania [1].</p>
<p>Odpoveď je nejednoznačná. Jedno randomizované skúšanie prínos ukázalo, iné nie, a medzinárodné odporúčanie albumín na tento účel neodporúča. Rozdiel je v tom, u koho a kedy sa podáva. Prehľad sme čítali ako abstrakt, odporúčanie a kľúčové skúšania v plnom znení.</p>
<figure>
<a href="img/hyperonkoticky-albumin-hypoalbuminemia-hemodialyza-hypotenzia.webp" rel="noopener noreferrer" target="_blank"><img src="img/hyperonkoticky-albumin-hypoalbuminemia-hemodialyza-hypotenzia.webp" alt="Infúzna fľaša s čírym roztokom zavesená pri hemodialyzačnom prístroji, v pozadí krivka klesajúceho krvného tlaku" width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna: podanie albumínu pred dialýzou pri hypoalbuminémii. Nejde o snímku konkrétneho prípravku.</figcaption>
</figure>
<h2>Čo prehľad hovorí</h2>
<p>Autori výslovne uvádzajú, že ide o cielený naratívny prehľad bez systematického vyhľadávania, bez formálneho hodnotenia rizika skreslenia a bez metaanalýzy. Záver znie: krátkodobé použitie možno výnimočne zvážiť u starostlivo vybraných hospitalizovaných pacientov s výraznou hypoalbuminémiou, potenciálne zvratným akútnym ochorením a neznášanlivosťou potrebnej ultrafiltrácie napriek optimalizovaným štandardným opatreniam. Samotná chronická hypoalbuminémia indikáciou nie je. Prínos pre prežívanie, cievny prístup a kvalitu života zostáva nepreukázaný [1].</p>
<h2>Dve skúšania, dva výsledky</h2>
<p><strong>Knoll a spolupracovníci, 2004.</strong> Dvojito zaslepené skrížené skúšanie u 72 chronicky dialyzovaných pacientov porovnalo 5 % albumín a fyziologický roztok na liečbu už vzniknutej hypotenzie. Podiel dosiahnutej cieľovej ultrafiltrácie bol 0,84 oproti 0,80 (p = 0,14). Nelíšil sa ani tlak po dialýze, objem podanej tekutiny, čas do úpravy tlaku, ošetrovateľský čas ani počet zlyhaní liečby. Priemerná albuminémia bola približne 38 g/l [2].</p>
<p><strong>Macedo a spolupracovníci, 2021.</strong> Skrížené skúšanie u 65 hospitalizovaných pacientov s albuminémiou pod 30 g/l, prevažne s akútnym poškodením obličiek. Na začiatku každej dialýzy dostali 100 ml 25 % albumínu alebo 100 ml fyziologického roztoku, striedavo, najviac šesťkrát. Podiel procedúr s hypotenziou podľa definície KDOQI bol 7,3 % s albumínom oproti 15,4 % s fyziologickým roztokom (p = 0,002). Najnižší systolický tlak bol 90 oproti 83 mmHg (p = 0,035). Ultrafiltrácia sa prerušovala menej často [3].</p>
<p>Dôležitý detail sa v sekundárnych zdrojoch stráca. Celkový odstránený objem sa medzi procedúrami významne nelíšil (medián 2 500 ml v oboch). Významne vyššia bola rýchlosť odstraňovania tekutiny na kilogram a hodinu, teda 8,27 oproti 8,25 ml/kg/h (p = 0,011). Taký rozdiel je klinicky zanedbateľný; významnosť zrejme vyplynula z rozptylu a z modelu opakovaných meraní [3]. Tvrdenie, že albumín zlepšil odstraňovanie tekutín, je preto treba formulovať opatrne.</p>
<div class="table-responsive" role="region" aria-label="Porovnanie dvoch randomizovaných skúšaní" tabindex="0">
<table>
<thead><tr><th scope="col"></th><th scope="col">Knoll 2004</th><th scope="col">Macedo 2021</th></tr></thead>
<tbody>
<tr><th scope="row">Pacienti</th><td>72 chronicky dialyzovaných, ambulantných</td><td>65 hospitalizovaných, 72 % s akútnym poškodením obličiek</td></tr>
<tr><th scope="row">Albuminémia</th><td>približne 38 g/l</td><td>pod 30 g/l, v priemere 26,9 g/l</td></tr>
<tr><th scope="row">Prípravok</th><td>5 % albumín</td><td>25 % albumín, 100 ml</td></tr>
<tr><th scope="row">Načasovanie</th><td>liečba vzniknutej hypotenzie</td><td>prevencia na začiatku dialýzy</td></tr>
<tr><th scope="row">Zaslepenie</th><td>dvojité</td><td>sestry neboli zaslepené</td></tr>
<tr><th scope="row">Výsledok</th><td>žiadny prínos</td><td>menej hypotenzií, objem ultrafiltrácie bez zmeny</td></tr>
</tbody>
</table>
</div>
<p>Tri rozdiely vysvetľujú zdanlivý rozpor: koncentrácia albumínu určuje onkotický efekt, východisková albuminémia určuje, či je čo dopĺňať, a prevencia nie je to isté ako liečba. Cochranov prehľad z roku 2010 našiel pre liečbu hypotenzie jediné použiteľné skúšanie, práve Knollovo, a uzavrel, že prvou voľbou má byť fyziologický roztok [4].</p>
<h2>Čo hovorí odporúčanie</h2>
<p>Medzinárodná spolupráca pre odporúčania v transfúznej medicíne (ICTMG) v roku 2024 formulovala: u pacientov liečených náhradou funkcie obličiek sa intravenózny albumín nenavrhuje na prevenciu ani liečbu intradialyzačnej hypotenzie ani na zlepšenie ultrafiltrácie. Ide o podmienené odporúčanie s veľmi nízkou istotou dôkazov [5].</p>
<p>Panel poznal aj Macedovo skúšanie a výslovne ho uvádza. Pri rozhodovaní zvážil cenu: ročné náklady na 25 g albumínu pri trikrát týždennej dialýze odhadol na približne 20 000 amerických dolárov na pacienta. Odporúčanie teda nehovorí, že albumín nikdy nepôsobí, ale že pri dostupných lacnejších možnostiach a slabých dôkazoch nemá byť bežnou súčasťou liečby.</p>
<p>Formulácia „nenavrhuje sa“ pri veľmi nízkej istote dôkazov ponecháva priestor pre jednotlivého pacienta. Podmienené odporúčanie neznamená zákaz, znamená, že väčšina pacientov v danej situácii albumín nepotrebuje.</p>
<h2>Čo vyskúšať predtým</h2>
<p>Prehľad aj odporúčanie zhodne žiadajú, aby sa albumín zvažoval až po vyčerpaní štandardných opatrení. V praxi to znamená:</p>
<ul>
<li>prehodnotiť cieľovú hmotnosť a rýchlosť ultrafiltrácie, prípadne rozdeliť odstraňovanie tekutiny do viacerých kratších procedúr,</li>
<li>vysadiť alebo presunúť antihypertenzíva užívané pred dialýzou,</li>
<li>neposkytovať jedlo počas procedúry u pacienta so sklonom k hypotenzii,</li>
<li>znížiť teplotu dialyzátu. Metaanalýza 31 štúdií uvádza pri chladnejšom dialyzáte nižšie riziko hypotenzie (RR 0,67; 95 % IS 0,48 až 0,93) a vyšší stredný artériový tlak, no aj častejší pocit chladu (RR 1,55) [6],</li>
<li>skontrolovať sodík v dialyzáte a posúdiť funkciu srdca vrátane perikardiálneho výpotku,</li>
<li>pri akútnom ochorení posúdiť sepsu, krvácanie a nedostatočnosť nadobličiek,</li>
<li>zvážiť kontinuálnu alebo predĺženú metódu, ak ju stav pacienta vyžaduje.</li>
</ul>
<p>Albumín nie je v tomto zozname a nemal by byť prvým krokom. Odporúčanie ICTMG spomína ako alternatívu aj midodrín [5].</p>
<h2>Ak sa albumín predsa podá</h2>
<p>Pri rozhodnutí u konkrétneho pacienta je vhodné dohodnúť vopred štyri veci: dávku a koncentráciu, cieľ (napríklad dosiahnuť odstránenie plánovaného objemu bez prerušenia), počet procedúr, po ktorých sa účinok vyhodnotí, a kritérium ukončenia. Prehľad výslovne odporúča okamžité ukončenie, ak sa prínos neprejaví [1].</p>
<p>Treba rátať aj s rizikami. Hyperonkotický roztok môže u pacienta so srdcovým zlyhávaním prechodne zvýšiť vnútrocievny objem. Prínos závisí od rýchlosti doplnenia plazmy z intersticia, ktorá je u každého pacienta iná. Pri kapilárnom úniku počas sepsy môže albumín prestúpiť do intersticia.</p>
<h2>Prečo onkotický tlak nestačí</h2>
<p>Pri ultrafiltrácii sa odoberá tekutina z plazmy. Jej objem sa dopĺňa presunom tekutiny z intersticia, ktorý sa označuje ako refilling. Rozhoduje rovnováha síl na kapilárnej stene: hydrostatický tlak tekutinu vytláča, onkotický tlak bielkovín ju zadržiava. Keď ultrafiltrácia prevýši rýchlosť refillingu, klesne plniaci objem srdca, potom tepový objem a napokon krvný tlak.</p>
<p>Odtiaľ pochádza predstava, že zvýšenie onkotického tlaku albumínom refilling zrýchli. Autori Macedovho skúšania ju uvádzajú ako pravdepodobný mechanizmus svojich výsledkov [3]. Praktický účinok však obmedzujú tri okolnosti. Podaný albumín postupne prestupuje do intersticia, zvlášť pri zápale a zvýšenej permeabilite kapilár. Refilling závisí aj od stavu intersticia, ktorý pri dlhodobom preťažení tekutinami zadržiava vodu inak než pri akútnom. A napokon časť intradialyzačnej hypotenzie nevzniká z nedostatočného plnenia, ale z poruchy cievneho tonusu, zo srdcovej príčiny alebo z jedla počas procedúry.</p>
<p>Prehľad o úlohe hypoalbuminémie v objemovej liečbe uzatvára, že účinok albumínu je väčší práve pri nízkej vstupnej koncentrácii [7]. To zodpovedá tomu, prečo skúšanie u pacientov s albuminémiou okolo 38 g/l prínos nenašlo, kým skúšanie u pacientov pod 30 g/l áno.</p>
<h2>Prečo sa výskyt hypotenzie tak líši</h2>
<p>Intradialyzačná hypotenzia nemá jednotnú definíciu. Macedovo skúšanie použilo sedem rôznych a výskyt sa podľa nich pohyboval od 4,9 % do 44,6 % procedúr. Albumín vyšiel priaznivo pri definíciách založených na poklese tlaku a pri definícii KDOQI, ktorá vyžaduje príznaky, nie však pri definíciách založených len na absolútnej hodnote tlaku [3].</p>
<p>Pre prax z toho vyplýva niečo dôležitejšie než hodnotenie albumínu. V tom istom súbore nebolo 43 % procedúr s poklesom systolického tlaku pod 90 mmHg sprevádzaných žiadnym zásahom. Rozpoznávanie a zaznamenávanie hypotenzie je teda samo osebe slabým miestom. Dohodnutá definícia a jednotný postup pri jej vzniku zlepšia starostlivosť bez akéhokoľvek lieku.</p>
<h2>Obmedzenia dôkazov</h2>
<p>Obe skúšania boli malé a skrížené, s rizikom prenosu účinku medzi obdobiami. Macedovo skúšanie nebolo zaslepené voči sestrám, ktoré zároveň rozhodovali o zásahoch pri hypotenzii. Definícií intradialyzačnej hypotenzie je mnoho a výsledok na nich závisí: v tej istej štúdii kolísal výskyt od 4,9 % do 44,6 % procedúr podľa použitej definície [3]. Žiadne skúšanie nehodnotilo prežívanie ani zachovanie cievneho prístupu.</p>
<h2>Záver</h2>
<p>Hyperonkotický albumín pred dialýzou nie je riešením intradialyzačnej hypotenzie. U hospitalizovaného pacienta s albuminémiou pod 30 g/l, potenciálne zvratným akútnym ochorením a neúspešnými štandardnými opatreniami ide o obhájiteľný individuálny pokus s vopred určeným cieľom a termínom prehodnotenia. Pri chronickej hypoalbuminémii bez týchto podmienok dôkazy jeho podanie nepodporujú.</p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=intradialyzacna-hypotenzia-prevencia-osetrovatelsky-protokol">Prevencia intradialyzačnej hypotenzie: ošetrovateľský protokol</a></li>
<li><a href="article.php?slug=zelatinove-koloidy-gelofusine-intradialyzacna-hypotenzia">Želatínové koloidy pri intradialyzačnej hypotenzii</a></li>
<li><a href="article.php?slug=midodrin-intradialyzacna-hypotenzia-ucinok-dokazy-bezpecnost">Midodrín pri intradialyzačnej hypotenzii</a></li>
</ul>
<h2>Zdroje</h2>
<ol>
<li><small><em>Yoshitaka Furuto, Daiki Yoshino, Akio Namikawa, Dai Sato, Yuko Shibuya. Hyperoncotic Albumin Infusion in Hypoalbuminemic Hemodialysis Patients: Evidence Review and Clinical Implications. Hemodialysis international. International Symposium on Home Hemodialysis. 2026. <a href="https://doi.org/10.1111/hdi.70156" target="_blank" rel="noopener noreferrer">DOI 10.1111/hdi.70156</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43231035/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Greg A Knoll, Jenny A Grabowski, Geoffrey F Dervin, Keith O'Rourke. A randomized, controlled trial of albumin versus saline for the treatment of intradialytic hypotension. Journal of the American Society of Nephrology. 2004, 15(2), 487-92. <a href="https://doi.org/10.1097/01.asn.0000108971.98071.f2" target="_blank" rel="noopener noreferrer">DOI 10.1097/01.asn.0000108971.98071.f2</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/14747397/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Etienne Macedo, Bethany Karl, Euyhyun Lee, Ravindra L Mehta. A randomized trial of albumin infusion to prevent intradialytic hypotension in hospitalized hypoalbuminemic patients. Critical care. 2021, 25(1), 18. <a href="https://doi.org/10.1186/s13054-020-03441-0" target="_blank" rel="noopener noreferrer">DOI 10.1186/s13054-020-03441-0</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33407747/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC7789619/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Patricia M Fortin, Ken Bassett, Vijaya M Musini. Human albumin for intradialytic hypotension in haemodialysis patients. The Cochrane database of systematic reviews. 2010, 2010(11), CD006758. <a href="https://doi.org/10.1002/14651858.CD006758.pub2" target="_blank" rel="noopener noreferrer">DOI 10.1002/14651858.CD006758.pub2</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/21069691/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13199905/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Jeannie Callum, Nikolaos J Skubas, Aarti Bathla, Homa Keshavarz, Edward G Clark, Bram Rochwerg, Dean Fergusson, Sesmu Arbous, Seth R Bauer, Louise China, Mark Fung, Rachel Jug, Michael Neill, Cary Paine, Katerina Pavenski, Prakesh S Shah, Susan Robinson, Hua Shan, Zbigniew M Szczepiorkowski, Thierry Thevenot, Bovey Wu, Simon Stanworth, Nadine Shehata, International Collaboration for Transfusion Medicine Guidelines Intravenous Albumin Guideline Group. Use of Intravenous Albumin: A Guideline From the International Collaboration for Transfusion Medicine Guidelines. Chest. 2024, 166(2), 321-338. <a href="https://doi.org/10.1016/j.chest.2024.02.049" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.chest.2024.02.049</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38447639/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11317816/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Chander Subhash, Subhash Chander, Rabia Latif, Ahmad Bin Aamir, Fnu Sorath, Abhi Chand Lohana, Mohammed Yaqub Nadeem, Om Parkash. Clinical Outcomes of Patients undergoing Hemodialysis with Cool versus Standard Dialysate: A Systematic Review and Meta-Analysis. American journal of nephrology. 2025, 56(5), 555-570. <a href="https://doi.org/10.1159/000544924" target="_blank" rel="noopener noreferrer">DOI 10.1159/000544924</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40031875/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Christian J Wiedermann. Moderator Effect of Hypoalbuminemia in Volume Resuscitation and Plasma Expansion with Intravenous Albumin Solution. International journal of molecular sciences. 2022, 23(22), 14175. <a href="https://doi.org/10.3390/ijms232214175" target="_blank" rel="noopener noreferrer">DOI 10.3390/ijms232214175</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36430652/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC9695189/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
</ol>
HTML,
];

// ── Vkladanie do databázy ──────────────────────────────────────────────────────

// POZOR: každý vložený článok zaradí samostatné avízo pre KAŽDÉHO odberateľa.
// Pri dávke N článkov to znamená N × počet odberateľov e-mailov naraz
// (2026-09-09: 12 článkov = 144 e-mailov). Preto je predvolená hodnota `false`.
// Na `true` prepni vedome — pri jednom článku, ktorý má ísť do newslettera.
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_hyperonkoticky-albumin-hypoalbuminemia-hemodialyza-hypotenzia_article',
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
