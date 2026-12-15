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
    'title' => 'Výber pohybovej liečby pri chronickej chorobe obličiek podľa toho, čo pacient zvládne sám',
    'slug' => 'sebestacnost-a-vyber-cvicenia-pri-chorobe-obliciek',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'V nefrologickej ambulancii v Sydney najtesnejšie súvisela s obmedzenou sebestačnosťou kombinácia krehkosti a pokročilej choroby obličiek. Ako tento poznatok využiť pri výbere cvičenia?',
    'content' => <<<'HTML'
<p>Pacient dokáže prejsť po rovnej chodbe až na koniec oddelenia. Zo stoličky v čakárni sa však bez opory oboch rúk nepostaví. Ak sa pri hodnotení pohybovej aktivity uspokojíme s údajom, koľko minút denne chodí, môžeme prehliadnuť činnosť, od ktorej závisí jeho samostatnosť pri každom presune z kresla, postele či toalety.</p>
<p>Do odporúčania na rehabilitáciu sa preto oplatí uviesť aj konkrétne obmedzenie. Práca z nefrologickej ambulancie v Sydney skúma, ktoré kombinácie klinických a funkčných nálezov sa najtesnejšie spájajú s odkázanosťou na pomoc. Autori z nich odvodzujú možnosti výberu pohybovej liečby. O účinnosti takéhoto výberu zatiaľ nemáme výsledky prospektívneho porovnania. [1]</p>
<figure><img src="img/sebestacnost-a-vyber-cvicenia-pri-chorobe-obliciek.webp" alt="Vychádzková obuv pri bicyklovom ergometri v rehabilitačnej miestnosti." width="1600" height="1000" loading="lazy"></figure>
<h2>Čo majú spoločné vek, bolesť a výkon pri jednoduchom teste</h2>
<p>V terciárnej nefrologickej ambulancii vyšetrili 432 dospelých. Medián veku dosiahol 75 rokov, medzikvartilové rozpätie bolo 65 až 82 rokov. Ženy tvorili 41 % súboru. Bez náhrady funkcie obličiek žilo 344 účastníkov. Pri prenose výsledkov do dialyzačného strediska je tento pomer podstatný. Dominantnú časť skúmanej populácie tvorili pacienti, ktorí ešte takúto liečbu nepodstupovali. [1]</p>
<p>Do analýzy vstupovali vek, pohlavie, ukazovatele funkcie obličiek, sprievodné ochorenia, bolesť, obmedzenie pohyblivosti aj výsledok krátkeho súboru skúšok telesnej výkonnosti (Short Physical Performance Battery). Samostatnosť pri denných činnostiach hodnotili pacienti v dotazníku kvality života pri chorobe obličiek. Výskumníci tak mohli porovnať nález pri vyšetrení s tým, ako človek hodnotil vlastné fungovanie doma. [1]</p>
<p>Rozdiel medzi týmito dvoma pohľadmi nemusí byť chybou merania. Pri vyšetrení v ambulancii môže mať pacient dostatok priestoru, pevnú stoličku a istotu, že mu v prípade potreby niekto pomôže. Doma môže rovnaký pohyb vyžadovať väčšiu stabilitu alebo silu. A naopak, úpravou prostredia si človek môže udržať samostatnosť napriek slabému výkonu pri skúške.</p>
<h2>Šesť profilov sa môže u jedného pacienta prekrývať</h2>
<p>Autori použili analýzu hlavných komponentov. Táto metóda vyhľadáva kombinácie premenných, ktorých hodnoty sa v súbore spoločne menia. Výsledkom bolo šesť profilov. Zahŕňali krehkosť pri pokročilej chorobe obličiek, cievne postihnutie, poruchu funkcie srdca, psychické ťažkosti, choroby pohybového aparátu a metabolický profil choroby obličiek. [1]</p>
<p>Každému účastníkovi možno priradiť skóre viacerých komponentov. Človek s bolesťami kolien a srdcovým zlyhávaním sa teda nemusí zaradiť výlučne do jednej kategórie. Ak by sa z výsledkov vytvoril formulár s povinným výberom jedinej možnosti, časť informácie, pre ktorú autori metódu použili, by sa stratila.</p>
<p>Do upravených regresných modelov vstúpilo 360 účastníkov. Pri piatich profiloch zistili súvislosť s menšou samostatnosťou. Najväčší záporný regresný koeficient mala krehkosť s pokročilou chorobou obličiek (−4,42). Nasledovali srdcová dysfunkcia (−1,16), ochorenia pohybového aparátu (−0,94), psychické ťažkosti (−0,49) a cievne postihnutie (−0,48). Vstupné skóre komponentov autori štandardizovali. Koeficienty vyjadrujú vzťah k dotazníkovému skóre, preto z nich nemožno vyčítať počet činností, ktoré človek prestane zvládať. [1]</p>
<p>Krehkosť zahŕňa prejavy blízke samotnej strate sebestačnosti. Pokiaľ do profilu vstupujú aj ukazovatele obmedzenej pohyblivosti, jeho tesný vzťah k ťažkostiam pri denných činnostiach je pochopiteľný. Oveľa náročnejšie bude preukázať, že výpočet profilu umožní vybrať vhodnejšiu intervenciu ako dôkladné funkčné vyšetrenie.</p>
<h2>Od opisu ťažkostí k cieľu rehabilitácie</h2>
<p>Pri krehkosti autori uvažujú o posilňovaní a tréningu rovnováhy. V klinickej praxi by som sa pred výberom cvičenia vrátil k činnosti, pri ktorej pacient potrebuje pomoc. Ak nedokáže vstať, treba rozlíšiť nedostatočnú silu dolných končatín, bolesť pri zaťažení a neistotu po postavení. Pri prerušovaní chôdze je zase dôležité vedieť, či človeka zastaví dýchavica, bolesť lýtok alebo obava z pádu. [1, 3]</p>
<p>Odporúčania organizácie Kidney Disease: Improving Global Outcomes (KDIGO) viažu pohybovú aktivitu na kardiovaskulárnu a telesnú toleranciu. V správe pre fyzioterapeuta preto môže mať opis priebehu ťažkostí pri námahe väčšiu hodnotu ako samotný zoznam diagnóz. Informácia, že pacient predtým zvládal schody a v poslednom čase musí pre dýchavicu zastaviť už na rovine, je súčasne dôvodom prehodnotiť jeho klinický stav. [3]</p>
<h2>Čo už dokázala randomizovaná štúdia pri hemodialýze</h2>
<p>Kirsten Anding-Rost a spolupracovníci porovnali kombináciu vytrvalostného a silového tréningu počas hemodialýzy s bežnou starostlivosťou. Randomizácia prebiehala po skupinách. Z 1 211 randomizovaných pacientov zahrnuli do hlavnej analýzy 917, z toho 446 v intervenčnej a 471 v kontrolnej skupine. Hlavným ukazovateľom bola zmena počtu postavení sa zo stoličky počas 60 sekúnd po roku sledovania. [2]</p>
<p>Pri cvičení stúpol priemerný počet opakovaní zo 16,2 na 19,2, pri bežnej starostlivosti klesol zo 16,2 na 14,7. Autori odhadli rozdiel medzi skupinami na 3,85 opakovania (95 % interval spoľahlivosti 2,22 až 5,48, p &lt; 0,0001). Pri šesťminútovej skúške chôdze dosiahol rozdiel 37,5 m (95 % interval spoľahlivosti 14,7 až 60,4 m). Výskyt nežiaducich udalostí počas dialýzy bol podobný. Vplyv na úmrtnosť sa nepreukázal. [2]</p>
<p>Pre klinickú interpretáciu je podstatný aj pokles výkonnosti v kontrolnej skupine. Udržanie schopnosti samostatne sa postaviť môže mať pre človeka veľký význam aj vtedy, keď sa v absolútnom počte opakovaní zlepší len málo. Výsledky však ukazujú účinok konkrétneho programu pri hemodialýze. V štúdii sa nerozhodovalo o zaradení podľa sydneyských profilov.</p>
<h2>Podľa čoho posúdiť prínos výberu</h2>
<p>Pri ďalšej kontrole má zmysel zopakovať rovnakú funkčnú skúšku a súčasne sa vrátiť k pôvodnej ťažkosti. Zlepšenie počtu opakovaní a schopnosť vstať doma bez pomoci blízkej osoby sú dva rozdielne výsledky. Ak sa zlepšil iba prvý, treba hľadať, čo stále bráni samostatnosti.</p>
<p>Práve tak by sa dal overiť aj navrhovaný postup výberu rehabilitácie. Okrem výsledkov testov by bolo potrebné sledovať, koľko ľudí sa k odporúčanému programu dostalo, koľkí v ňom pokračovali a či po jeho absolvovaní potrebovali pri bežných činnostiach menej pomoci. Až takéto porovnanie ukáže, čo pridáva výpočet profilu k rozhovoru s pacientom a vyšetreniu jeho výkonnosti.</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><small><em>Thái Bình Trần, Jeanette M Thom, Shaundeep Sen, Kelly Lambert, Ria Arnold. A framework to triage exercise referral decisions in chronic kidney disease. J Nephrol. 2026 (online):aajag308. <a href="https://doi.org/10.1093/joneph/aajag308" target="_blank" rel="noopener noreferrer">DOI 10.1093/joneph/aajag308</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43170202/" target="_blank" rel="noopener noreferrer">PubMed 43170202</a> · <a href="https://academic.oup.com/joneph/advance-article/doi/10.1093/joneph/aajag308/9219107" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kirsten Anding-Rost, Gero von Gersdorff, Pia von Korn, Gabriele Ihorst, Anika Josef, Margit Kaufmann, Maria Huber, Thomas Bär, Sven Zeißler, Stefan Höfling, Cornelia Breuer, Nadine Gärtner, Mark J Haykowsky, Stefan Degenhardt, Christoph Wanner, Martin Halle. Exercise during Hemodialysis in Patients with Chronic Kidney Failure. NEJM Evid. 2023;2(9):EVIDoa2300057. <a href="https://doi.org/10.1056/EVIDoa2300057" target="_blank" rel="noopener noreferrer">DOI 10.1056/EVIDoa2300057</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38320198/" target="_blank" rel="noopener noreferrer">PubMed 38320198</a> · <a href="https://evidence.nejm.org/doi/10.1056/EVIDoa2300057" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group (Paul E Stevens, Sofia B Ahmed, Juan Jesus Carrero, Bethany Foster, Anna Francis, Rasheeda K Hall, Will G Herrington, Guy Hill, Lesley A Inker, Rümeyza Kazancıoğlu, Edmund Lamb, Peter Lin, Magdalena Madero, Natasha McIntyre, Kelly Morrow, Glenda Roberts, Dharshana Sabanayagam, Elke Schaeffner, Michael Shlipak, Rukshana Shroff, Navdeep Tangri, Teerawat Thanachayanont, Ifeoma Ulasi, Germaine Wong, Chih-Wei Yang, Luxia Zhang, Adeera Levin). KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney Int. 2024;105(4S):S117-S314. <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed 38490803</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253823007664" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_sebestacnost-a-vyber-cvicenia-pri-chorobe-obliciek_article',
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
