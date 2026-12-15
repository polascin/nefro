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
    'title' => 'Prečo je fosfatémia po dlhej hemodialýze vyššia, ako predpovedá model?',
    'slug' => 'fosfatemia-po-dlhej-hemodialyze',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Pri hemodialýze dlhšej ako päť hodín bez pridávania fosfátu do dialyzačného roztoku dvojkompartmentový model podhodnocoval konečnú fosfatémiu. Zmena odhadu klírensu odstránila len časť chyby.',
    'content' => <<<'HTML'
<p>Pri predĺžení hemodialýzy má krv viac času odovzdávať fosfát do dialyzačného roztoku. Zároveň má viac času aj fosfát z tkanív prechádzať do krvi. Koncentrácia, ktorú nameriame pri odpojení pacienta, je výsledkom oboch dejov. Z jedinej skúmavky krvi sa nedozvieme, koľko fosfátu sa za celý výkon odstránilo.</p>
<p>John Daugirdas sa k tomuto problému vrátil pri analýze údajov zo štúdie nočnej hemodialýzy siete Frequent Hemodialysis Network (FHN). Skúmal, prečo model, ktorý pri bežnom trvaní výkonu predpovedá konečnú fosfatémiu pomerne dobre, pri dlhej dialýze opakovane predpovedá nižšiu hodnotu, ako sa napokon nameria. Porovnal dve možné vysvetlenia. V neskoršej fáze výkonu môže byť klírens fosfátu nižší, ako predpokladáme, alebo môže byť pre krv dostupný ďalší zdroj fosfátu. [1]</p>
<figure><img src="img/fosfatemia-po-dlhej-hemodialyze.webp" alt="Zväzok dutých vlákien v priehľadnom puzdre hemodialyzátora." width="1600" height="1000" loading="lazy"></figure>
<h2>Čo v modeli predstavuje kompartment</h2>
<p>Pri zjednodušenom opise kinetiky si fosfát rozdelíme podľa toho, ako rýchlo je dostupný na odstránenie. Z priestoru, ktorého koncentráciu sledujeme v krvi, prechádza cez membránu dialyzátora do roztoku. Z ďalšieho priestoru sa priebežne dopĺňa. Rýchlosť dopĺňania závisí od predpokladov modelu o rozdiele koncentrácií a o prestupe medzi priestormi. [1, 2]</p>
<p>Kompartment je výpočtové zjednodušenie. Nemusí presne zodpovedať jednému anatomickému priestoru. Aj keby sa pridaním tretieho kompartmentu podarilo predpoveď zlepšiť, z výsledku samotného by nebolo možné určiť, či sa fosfát uvoľnil z kostí alebo z vnútrobunkových zásob. Na určenie pôvodu by bolo potrebné ďalšie nezávislé meranie.</p>
<p>Rozdiel medzi koncentráciou a množstvom je zvlášť dôležitý v neskorej fáze výkonu. Ak sa prísun fosfátu z tkanív približuje množstvu, ktoré za rovnaký čas odchádza cez dialyzátor, koncentrácia v krvi sa bude meniť málo. Aj pri takmer vodorovnej krivke fosfatémie môže pokračovať odstraňovanie fosfátu. Podobná konečná hodnota pri krátkom a dlhom výkone preto neznamená rovnakú bilanciu.</p>
<h2>Ako sa líšili sledované výkony</h2>
<p>Daugirdas využil údaje z výkonov hodnotených v štvrťročných intervaloch v kontrolnej skupine s dialýzou trikrát týždenne a v skupine s častou dlhou nočnou dialýzou. V nočnej skupine rozlíšil trvanie výkonu a pri dlhých výkonoch aj to, či sa do dialyzačného roztoku pridával fosfát. Porovnával namerané hodnoty po dialýze s predpoveďami rôznych modelov. [1]</p>
<p>V kontrolnej skupine bola priemerná fosfatémia po výkone 2,36 ± 0,83 mg/dl. Pri nočných výkonoch kratších ako 300 minút dosiahla 2,49 ± 0,84 mg/dl. Pri výkonoch dlhších ako 300 minút bez pridania fosfátu namerali 2,65 ± 1,04 mg/dl a pri rovnako vymedzenej dĺžke s pridaním fosfátu 3,25 ± 0,96 mg/dl. Hodnoty sú v pôvodných jednotkách štúdie. [1]</p>
<p>Zoradenie priemerov by mohlo viesť k nesprávnemu záveru, že s predlžovaním výkonu sa fosfát odstraňuje horšie. Ide však o rozličné výkony s odlišným režimom a zložením roztoku. Štúdia sa pýta, ako dobre sa dá pre každý z nich predpovedať výsledok. Na priamy odhad účinku predĺženia dialýzy by sme potrebovali porovnateľné východiskové podmienky a údaj o odstránenom množstve.</p>
<h2>Skúška predpokladu o klírense dialyzátora</h2>
<p>Pri kontrolných výkonoch a nočných výkonoch kratších ako 300 minút dvojkompartmentový model systematicky neposúval predpoveď jedným smerom. Pri dlhších výkonoch bez pridania fosfátu bola predpoveď v priemere o 0,40 mg/dl nižšia ako nameraná hodnota (p &lt; 0,001). Záporné znamienko odchýlky teda znamená, že v krvi zostala vyššia koncentrácia, než vychádzala z výpočtu. [1]</p>
<p>Ak by dialyzátor v neskorej fáze odstraňoval fosfát menej účinne, model s konštantným klírensom by mal práve takúto chybu. Autor preto v analýze citlivosti po štyroch hodinách výpočtovo znížil klírens fosfátu o 20 %. Priemerná odchýlka sa zmenšila na −0,22 mg/dl (p = 0,032). [1]</p>
<p>Pre prax je podstatné slovo „výpočtovo“. Pokles klírensu bol vstupným predpokladom skúšobného výpočtu. Z výsledku nemožno usúdiť, že po štyroch hodinách klesá klírens každého používaného dialyzátora práve o pätinu. Zmena predpokladu vysvetlila časť rozdielu, no systematické podhodnotenie pretrvalo.</p>
<h2>Pomohol tretí kompartment?</h2>
<p>Pri pridaní veľkého vzdialenejšieho kompartmentu zostala odchýlka −0,36 mg/dl (p = 0,001). V tejto podobe prinieslo rozšírenie modelu len malú zmenu. Pri výkonoch nad 300 minút s fosfátom v dialyzačnom roztoku sa priemerná odchýlka všetkých skúmaných modelov blížila k nule. [1]</p>
<p>Pridanie fosfátu do roztoku mení rozdiel koncentrácií na oboch stranách membrány. Presnosť predpovede za týchto podmienok preto nemožno automaticky preniesť na výkon s roztokom bez fosfátu. Navyše nulová priemerná odchýlka môže vzniknúť aj vtedy, keď sa väčšie kladné a záporné chyby jednotlivých predpovedí navzájom vyrovnajú. Pri rozhodovaní o konkrétnom pacientovi by sme potrebovali poznať aj rozptyl týchto chýb.</p>
<h2>Čo sa dá zistiť z dvoch krátkych dialýz</h2>
<p>John Leypoldt a spolupracovníci použili u 21 chronicky hemodialyzovaných pacientov dve krátke dialýzy oddelené hodinovou prestávkou. Počas oboch výkonov aj v prestávke opakovane odoberali krv. Skúmali, či sa dá prestup z tkanív opísať pomocou stálej referenčnej koncentrácie, ktorá zodpovedá fosfatémii pred prvým výkonom. [2]</p>
<p>Pred druhým výkonom bola nameraná koncentrácia 3,3 ± 0,9 mg/dl oproti pôvodným 5,4 ± 1,9 mg/dl. Referenčná koncentrácia vypočítaná z priebehu druhého výkonu však dosiahla 4,9 ± 2,0 mg/dl. Od pôvodnej hodnoty sa štatisticky významne nelíšila (p = 0,12). Výsledok podporuje možnosť, že pri krátkom výkone sa dá prísun fosfátu z tkanív opísať aj pomerne jednoduchým modelom. [2]</p>
<p>Dva krátke výkony s prestávkou poskytujú inú informáciu ako neprerušovaná nočná dialýza. Počas prestávky môžeme pozorovať návrat fosfátu do krvi bez súčasného odstraňovania dialyzátorom. Pri nočnej dialýze oba procesy prebiehajú súbežne celé hodiny. Rozdielne výsledky preto nemusia byť v rozpore.</p>
<h2>Čo skontrolovať pri rozdiele medzi výpočtom a odberom</h2>
<p>Pri nečakane vysokej hodnote oproti predpovedi má zmysel najskôr overiť skutočnú dĺžku výkonu, prípadné prestávky, obsah fosfátu v roztoku a čas odberu vo vzťahu k ukončeniu dialýzy. Hodnota po prestávke už môže zahŕňať návrat fosfátu z tkanív. Ak sa tieto údaje nezhodujú s podmienkami výpočtu, rozdiel nemožno pripísať fyziológii pacienta. [1, 2]</p>
<p>Postupné uvoľňovanie fosfátu z buniek alebo kostí je podľa Daugirdasa možným vysvetlením pozorovaného priebehu. Analýza neurčila presný zdroj ani jeho podiel na celkovej bilancii. Pre rozhodovanie o pridaní fosfátu do dialyzačného roztoku je podstatné najmä to, že práve pri dlhej dialýze bez fosfátu môže výpočet navodiť dojem nižšej konečnej koncentrácie, než akú by sme pacientovi skutočne namerali. [1]</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><small><em>John T Daugirdas. Clearance-adjusted two-pool vs. three-pool phosphate kinetic models and prediction of postdialysis serum phosphate during ultralong hemodialysis sessions. Kidney Int. 2026 (online):S0085-2538(26)01057-4. <a href="https://doi.org/10.1016/j.kint.2026.11.047" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2026.11.047</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43172405/" target="_blank" rel="noopener noreferrer">PubMed 43172405</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253826010574" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>John K Leypoldt, Baris U Agar, Alfred K Cheung, Angelito A Bernardo. A Pseudo-One Compartment Model of Phosphorus Kinetics During Hemodialysis: Further Supporting Evidence. Artif Organs. 2017;41(11):1043-1048. <a href="https://doi.org/10.1111/aor.12897" target="_blank" rel="noopener noreferrer">DOI 10.1111/aor.12897</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/29148130/" target="_blank" rel="noopener noreferrer">PubMed 29148130</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/aor.12897" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_fosfatemia-po-dlhej-hemodialyze_article',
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
