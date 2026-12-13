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
    'title' => 'Prečo tvorba moču ešte nedokazuje funkčnosť bioinžinierskej obličky',
    'slug' => 'bioinzinierska-oblicka-organoid-filtracia-a-tubulova-funkcia',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'V experimentálnom štepe možno obnoviť prietok krvi aj odtok moču a pritom dosiahnuť len malú časť potrebného klírensu. Výskum organoidov ukazuje, prečo nestačí ani samotná prítomnosť ciev.',
    'content' => <<<'HTML'
<p>Keď z močovodu experimentálneho štepu začne odtekať tekutina, na prvý pohľad sa zdá, že oblička pracuje. Z pohľadu nefrológa sa práve vtedy začína najzaujímavejšia časť hodnotenia. Aké množstvo kreatinínu sa vylúčilo, koľko albumínu cez filter uniklo a akú časť prefiltrovanej glukózy dokázali tubuly spätne vstrebať?</p>
<p>Na každú z týchto otázok môžeme dostať inú odpoveď. V jednej z prvých prác o experimentálnej transplantácii bioinžinierskej obličky sa dokonca ukázalo, že pri strate bunkových súčastí filtra môže stúpnuť prietok tekutiny aj vypočítaný klírens kreatinínu. Pri hodnotení funkcie treba preto sledovať aj to, čo zostáva v cievnom riečisku a čo sa s filtrátom deje počas jeho prechodu tubulmi. [1]</p>
<h2>Čo sa podarilo zachovať z pôvodnej obličky</h2>
<p>Song a spolupracovníci skúmali, do akej miery možno v obličke po odstránení buniek zachovať priestorové usporiadanie medzibunkovej hmoty. V obličkách potkana, prasaťa aj človeka sa dali rozpoznať cievne štruktúry, kôra, dreň a odvodné močové cesty. Na ďalšie funkčné experimenty a transplantáciu použili potkaní model. Zmienka o ľudskej obličke v tejto práci sa týka zachovania štruktúry po odstránení buniek. Funkčný štep človeku autori netransplantovali. [1]</p>
<p>Výhodou zachovanej priestorovej kostry je nadväznosť jednotlivých častí orgánu. Krv sa musí dostať ku glomerulovým kapiláram, filtrát do tubulov a výsledný moč do zberných kanálikov a odvodných ciest. Pre funkciu každého úseku pritom záleží aj na rozhraní medzi krvou a tkanivom. Cievny kanál bez funkčného endotelu má iné vlastnosti ako živá cieva. Podobne zachovaný obrys tubulu bez súvislej vrstvy polarizovaných epitelových buniek nezabezpečí smerovaný transport rozpustených látok. [1]</p>
<figure><img src="img/bioinzinierska-oblicka-organoid-filtracia-a-tubulova-funkcia.webp" alt="Zväčšená schematická ilustrácia obličkového organoidu s tubulovými štruktúrami v kultivačnej miske." width="1600" height="1000" loading="lazy"></figure>
<h2>Paradox vysokého klírensu v obličke bez buniek</h2>
<p>Klírens kreatinínu sa vypočíta zo súčinu koncentrácie kreatinínu v moči a prietoku moču, ktorý sa vydelí koncentráciou kreatinínu v plazme, pri izolovanom orgáne v perfúznej tekutine. Ak je štruktúra voľne priepustná, môže ňou prejsť veľké množstvo tekutiny spolu s rozpusteným kreatinínom. Z vysokého výsledku sa ešte nedá vyčítať, či bariéra zadržala bielkoviny.</p>
<p>V obličkách po odstránení buniek autori skutočne pozorovali zvýšenú tvorbu zriedenej tekutiny a vyšší vypočítaný klírens kreatinínu ako v kontrolných orgánoch. Súčasne sa zhoršila schopnosť zadržať albumín. Po opätovnom osídlení štruktúr bunkami klesla priepustnosť a čiastočne sa obnovila selektivita. Laboratórny nález, ktorý by sme pri sledovaní pacienta mohli pokladať za nepriaznivý, mal v tomto experimente celkom iný význam. [1]</p>
<p>V izolovanom orgáne po obnove bunkových zložiek dosiahlo zadržiavanie albumínu 46,9 %. Čiastočne sa obnovila aj spätná resorpcia glukózy. Prvý údaj vypovedá o vlastnostiach bariéry pre makromolekuly, druhý o schopnosti tubulového epitelu spracovať filtrát. Oba sa vzťahujú na konkrétne podmienky experimentu mimo organizmu. Pri prenose do živého príjemcu pribúda závislosť od jeho obehu a od reakcie tkaniva na krv. [1]</p>
<h2>Ako dopadlo meranie po transplantácii</h2>
<p>Po implantácii do pôvodnej anatomickej polohy v organizme potkana sa obnovilo prekrvenie a moč odtekal močovodom. Klírens kreatinínu dosiahol pri experimentálnom štepe 0,01 ml/min a pri vlastnej obličke 0,36 ml/min. Obidva údaje pochádzajú z merania v živom organizme. Nemožno ich priamo porovnávať s percentuálnymi údajmi z pokusov na izolovaných orgánoch za odlišných podmienok. [1]</p>
<p>Odtok moču tak potvrdil spojenie medzi miestom vzniku tekutiny a močovodom. Veľký rozdiel v klírense však ukázal, že schopnosť štepu odstraňovať kreatinín zostala obmedzená. Navyše išlo o krátkodobé experimentálne pozorovanie. Z prekrvenia bezprostredne po obnovení obehu nemožno predvídať, či sa zachová priechodnosť drobných ciev, životaschopnosť epitelu a funkcia orgánu pri dlhodobej záťaži. [1]</p>
<h2>Čo sa dozvedáme z ľudských obličkových organoidov</h2>
<p>Pri organoidoch sa postupuje z opačného konca. Z buniek vznikajú malé priestorovo usporiadané útvary s niektorými znakmi vyvíjajúceho sa nefrónu. Kearneyová a spolupracovníci sa v práci s organoidmi z ľudských indukovaných pluripotentných kmeňových buniek sústredili na vzťah medzi rozvojom cievnej siete a zachovaním vnútorného usporiadania tkaniva. [2]</p>
<p>Podmienky, pri ktorých sa cievna sieť rozvíjala priaznivo, nemuseli vyhovovať ostatným častiam organoidu. Pri vyššom prietoku autori pozorovali narušenie celkového usporiadania. Pri nižšom zostávali zachované aj útvary podobné glomerulom. Pozorovali tiež známky možného kontaktu podocytov s endotelovými bunkami. Z morfologickej blízkosti týchto buniek sa však ešte nedá určiť, či medzi nimi vznikla bariéra so selektivitou zrelého glomerulu. [2]</p>
<p>Samostatnú výpovednú hodnotu mala reakcia na takrolimus. Autori zistili cytotoxicitu závislú od dávky a poškodenie nefrónových aj cievnych štruktúr. Model tak môže pomôcť pri skúmaní nefrotoxicity aj v štádiu, keď nedokáže nahradiť funkciu obličky. Z reakcie buniek v organoide nemožno odvodiť bezpečnú koncentráciu lieku v krvi príjemcu transplantátu. [2]</p>
<h2>Rozdiel medzi modelom ochorenia a náhradou orgánu</h2>
<p>Pri výskume liekovej toxicity môže byť presvedčivým výsledkom opakovateľné poškodenie konkrétneho typu buniek. Pri náhrade orgánu treba preukázať, že filtrácia, tubulový transport, krvný obeh a odtok moču fungujú spoločne a dlhodobo. V oboch prípadoch má teda výskum iné kritérium úspechu.</p>
<p>Ani pri klinickom hodnotení obličiek sa neobmedzujeme na jediný ukazovateľ. Odporúčania iniciatívy Kidney Disease: Improving Global Outcomes (KDIGO) venujú samostatnú pozornosť glomerulovej filtrácii aj albuminúrii. Analógia s experimentom má svoje hranice, pretože klinické prahy pre človeka sa na organoid či potkaní štep nevzťahujú. Spoločný je význam rozlíšenia množstva prefiltrovanej tekutiny od schopnosti zadržať albumín. [1, 3]</p>
<p>Pri najbližšej správe o obličke vytvorenej v laboratóriu sa preto oplatí vyhľadať vedľa fotografie tkaniva aj výsledky funkčných meraní, ich trvanie a porovnávací orgán. V práci Songa a spolupracovníkov práve meranie klírensu po transplantácii ukázalo, aká veľká vzdialenosť zostávala medzi obnovením odtoku moču a náhradou vylučovacej funkcie obličky. [1]</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><small><em>Jeremy J Song, Jacques P Guyette, Sarah E Gilpin, Gabriel Gonzalez, Joseph P Vacanti, Harald C Ott. Regeneration and experimental orthotopic transplantation of a bioengineered kidney. Nat Med. 2013;19(5):646-51. <a href="https://doi.org/10.1038/nm.3154" target="_blank" rel="noopener noreferrer">DOI 10.1038/nm.3154</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/23584091/" target="_blank" rel="noopener noreferrer">PubMed 23584091</a> · <a href="https://www.nature.com/articles/nm.3154" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Helen Kearney, Andrea Mazzoleni, Ivan Martin, Lorenzo Moroni, Manuele Giuseppe Muraro, Carlos Mota. Vascularization of Human iPSC-Derived Kidney Organoids Using Perfusion Culture, Pre-Vascularized Collagen Scaffolds, and Decellularized Extracellular Matrix. Adv Healthc Mater. 2026;15(33):e71526. <a href="https://doi.org/10.1002/adhm.71526" target="_blank" rel="noopener noreferrer">DOI 10.1002/adhm.71526</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42576547/" target="_blank" rel="noopener noreferrer">PubMed 42576547</a> · <a href="https://advanced.onlinelibrary.wiley.com/doi/10.1002/adhm.71526" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group (Paul E. Stevens, Sofia B. Ahmed, Juan Jesus Carrero, Bethany Foster, Anna Francis, Rasheeda K. Hall, Will G. Herrington, Guy Hill, Lesley A. Inker, Rümeyza Kazancıoğlu, Edmund Lamb, Peter Lin, Magdalena Madero, Natasha McIntyre, Kelly Morrow, Glenda Roberts, Dharshana Sabanayagam, Elke Schaeffner, Michael Shlipak, Rukshana Shroff, Navdeep Tangri, Teerawat Thanachayanont, Ifeoma Ulasi, Germaine Wong, Chih-Wei Yang, Luxia Zhang, Adeera Levin). KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney Int. 2024;105(4S):S117-S314. <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed 38490803</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253823007664" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_bioinzinierska-oblicka-organoid-filtracia-a-tubulova-funkcia_article',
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
