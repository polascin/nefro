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
    'title' => 'Oxalátové kamene rastúce na duktálnych zátkach z fosforečnanu vápenatého',
    'slug' => 'duktalne-zatky-fosforecnan-vapenaty-oxalatove-kamene',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Morfologická štúdia jedenástich kameňov ukázala, že kalcium-oxalátový kameň môže narastať aj na minerálnej zátke z fosforečnanu vápenatého v ústí zberného kanálika, nielen na Randallovom plaku.',
    'content' => <<<'HTML'
<p>Kalcium-oxalátový kameň nemusí vznikať len na Randallovom plaku. Môže narastať aj na konci minerálnej zátky, ktorá vyčnieva z ústia zberného kanálika v renálnej papile. Morfologická štúdia jedenástich takýchto kameňov od štyroch pacientov ukázala, že jadro zátok tvorí amorfný fosforečnan vápenatý usporiadaný do nesústredných vrstiev a že väčšina zátok bola širšia než normálny priesvit kanálika. [1]</p>
<figure><img src="img/duktalne-zatky-fosforecnan-vapenaty-oxalatove-kamene.jpg" width="1600" height="1000" loading="lazy" alt="Drobné biele kryštalické usadeniny v úzkych kanálikoch tkaniva v makrozábere."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Tri cesty vzniku kalcium-oxalátového kameňa</h2>
<p>Najčastejšími kameňmi v nefrolitiáze sú kamene z oxalátu vápenatého v podobe monohydrátu, dihydrátu alebo ich zmesi. Na otázku, kde v obličke kameň začína, priniesli zásadnú odpoveď endoskopické biopsie papíl skupiny z Indianapolisu. Evan a spolupracovníci opísali v roku 2003, že Randallov plak, teda subepitelové depozity fosforečnanu vápenatého, sa u idiopatických tvorcov kalcium-oxalátových kameňov začína v bazálnych membránach tenkých ramien Henleho kľučky a odtiaľ sa šíri intersticiom až pod urotel. Pacienti po bariatrických bypassových operáciách mali naopak intratubulárne kryštály hydroxyapatitu v zberných kanálikoch a osoby bez urolitiázy plak nevytvárali. [2]</p>
<p>V neskoršom prehľade tá istá skupina rozlíšila štyri odlišné mechanizmy tvorby kameňov u človeka: rast kalcium-oxalátového kameňa na Randallovom plaku, ktorý dominuje pri hyperkalciúrii; rast z konca zátky v Belliniho kanáliku, pozorovaný pri väčšine fenotypov; tvorbu mikrolitov v rozšírených vnútorných medulárnych zberných kanálikoch pri cystinúrii; a tvorbu kameňov vo voľnom roztoku. Pri druhom mechanizme autori otvorene kládli otázku, či takéto prerastanie vôbec vedie ku klinicky významnému kameňu. [3]</p>
<p>Na rozdiel od plaku, ktorý vzniká v intersticiu, je zátka intratubulárna: minerál sa ukladá priamo v priesvite kanálika, ktorým preteká moč. Ide teda o odlišné miesto aj odlišné podmienky vzniku, a preto aj o potenciálne odlišné príčiny.</p>
<h2>Čo a ako sa skúmalo</h2>
<p>Canela a spolupracovníci analyzovali 11 kameňov narastených na kanálikových zátkach od štyroch pacientov. Použili stereoskopickú mikroskopiu, mikropočítačovú tomografiu (mikro-CT), riadkovaciu elektrónovú mikroskopiu (SEM) a energiovo disperznú spektroskopiu (EDS), ktorá určuje prvkové zloženie v konkrétnom mieste vzorky. [1]</p>
<h2>Výsledky</h2>
<p>Povrchové zobrazenie ukázalo kalcium-oxalátové prerastanie na zátkach z fosforečnanu vápenatého, ktoré často obsahovali viac kryštalických fáz. Osem z 11 zátok prekračovalo normálny priemer priesvitu kanálika. Na prerezaných zátkach autori našli amorfné, nesústredné jadro z fosforečnanu vápenatého, ktoré podľa ich interpretácie zodpovedá radiálne narastajúcim minerálnym vrstvám. [1]</p>
<p>Z toho autori odvodzujú model, v ktorom zátka vzniká v priesvite terminálneho zberného kanálika, rastie asymetricky, rozširuje kanálik nad jeho normálny priemer a jej distálny koniec slúži ako jadro pre kalcium-oxalátový kameň. Zdôrazňujú, že model treba overiť. [1]</p>
<h2>Ako silné sú tieto dôkazy</h2>
<p>Ide o deskriptívnu štúdiu s malým počtom vzoriek od štyroch pacientov. Morfológia hotového kameňa zachytáva jediný okamih a smer rastu z nej treba odvodzovať. Amorfné jadro a vrstvenie sú zlučiteľné s postupným ukladaním minerálu, no samy osebe nedokazujú, kde presne a kedy sa proces začal. Abstrakt neuvádza klinický fenotyp pacientov, zloženie moču ani metabolické vyšetrenie, takže nevieme, ku ktorému metabolickému fenotypu patria. To je podstatné, pretože intratubulárne kryštály v zberných kanálikoch opísala skupina z Indianapolisu napríklad u pacientov po bariatrickom bypasse, teda pri inom mechanizme než u idiopatických tvorcov kameňov s Randallovým plakom. [1], [2]</p>
<p>Výsledok má napriek tomu konkrétnu hodnotu. Potvrdzuje, že zátka je samostatné miesto vzniku kalcium-oxalátového kameňa, a zároveň ukazuje, že materiálom zátky je fosforečnan vápenatý, nie oxalát. Kameň, ktorý v analýze vyjde ako oxalát vápenatý, teda môže mať fosfátové jadro s odlišnou patogenézou.</p>
<h2>Klinický význam</h2>
<p>Pre nefrológa vyplývajú z práce dve praktické poznámky, obe ako interpretácia, nie ako odporúčanie overené klinickou štúdiou.</p>
<p>Prvou je význam infračervenej spektroskopie alebo inej analýzy, ktorá zohľadňuje aj jadro kameňa. Ak laboratórium hlási iba prevažujúcu zložku, fosfátové jadro môže zaniknúť a s ním aj podnet hľadať stav, ktorý podporuje precipitáciu fosforečnanu vápenatého, napríklad vyššie pH moču, hypocitratúriu alebo poruchu acidifikácie.</p>
<p>Druhou je endoskopický nález. Urológ, ktorý počas ureteroskopie vidí zátky v ústiach Belliniho kanálikov, opisuje fenotyp s intratubulárnym ukladaním minerálu a potenciálnym poškodením papily. Takýto opis je pre metabolické vyšetrenie a prevenciu informatívnejší než samotná veľkosť a počet kameňov.</p>
<p>Prevencia sa týmto zistením nemení. Výsledky štúdie nehodnotili žiadnu intervenciu, preto z nich nemožno odvodiť, ktorá diéta alebo liečba by tvorbu zátok spomalila.</p>
<h2>Otvorené otázky</h2>
<p>Autori navrhujú ďalšie práce s pokročilým zobrazením a molekulovými a omickými metódami. Kľúčové otázky sú, čo spúšťa prvé ukladanie amorfného fosforečnanu vápenatého v priesvite kanálika, prečo sa zátka nevyplaví prúdom moču a či existujú rozdiely medzi pacientmi, ktorí tvoria kameň prevažne na plaku, a tými, ktorí ho tvoria na zátke. [1]</p>
<h2>Záver</h2>
<p>Zátky v terminálnych zberných kanálikoch majú jadro z amorfného fosforečnanu vápenatého, často presahujú normálny priemer kanálika a ich koniec môže niesť kalcium-oxalátový kameň. Ide o morfologický podklad pre model, nie o preukázaný mechanizmus. Prakticky pripomína, že zloženie jadra kameňa a endoskopický obraz papily nesú informáciu, ktorá sa pri bežnom hlásení prevažujúcej zložky stráca.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Victor Hugo Canela, Antonia Costa-Bauzá, Felix Grases, Sharon B Bledsoe, James E Lingeman, James C Williams. Scanning Electron Microscopy and Energy Dispersive Spectroscopy Reveal Amorphous Calcium Phosphate Cores in Ductal Plugs Bearing Calcium Oxalate Stone Overgrowths. J Nephrol. 2026. <a href="https://pubmed.ncbi.nlm.nih.gov/43140203/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/joneph/aajag295" target="_blank" rel="noopener noreferrer">DOI 10.1093/joneph/aajag295</a> · <a href="https://academic.oup.com/joneph/advance-article/doi/10.1093/joneph/aajag295/9191086" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Andrew P Evan, James E Lingeman, Fredric L Coe, Joan H Parks, Sharon B Bledsoe, Youzhi Shao, Andre J Sommer, Ryan F Paterson, Ramsay L Kuo, Marc Grynpas. Randall&#x27;s plaque of patients with nephrolithiasis begins in basement membranes of thin loops of Henle. J Clin Invest. 2003;111(5):607-16. <a href="https://pubmed.ncbi.nlm.nih.gov/12618515/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1172/JCI17038" target="_blank" rel="noopener noreferrer">DOI 10.1172/JCI17038</a> · <a href="https://www.jci.org/articles/view/17038" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Andrew P Evan, Elaine M Worcester, Fredric L Coe, James Williams, James E Lingeman. Mechanisms of human kidney stone formation. Urolithiasis. 2015;43(Suppl 1):19-32. <a href="https://pubmed.ncbi.nlm.nih.gov/25108546/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1007/s00240-014-0701-0" target="_blank" rel="noopener noreferrer">DOI 10.1007/s00240-014-0701-0</a> · <a href="https://link.springer.com/article/10.1007/s00240-014-0701-0?error=cookies_not_supported&amp;code=59970c33-6ab3-47f4-9b0e-9a3a9c8b6d2a" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'duktalne-zatky-fosforecnan-vapenaty-oxalatove-kamene',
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
