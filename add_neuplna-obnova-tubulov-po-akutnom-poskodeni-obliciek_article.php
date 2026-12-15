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
    'title' => 'Keď sa po akútnom poškodení obličiek tubulový epitel neobnoví úplne',
    'slug' => 'neuplna-obnova-tubulov-po-akutnom-poskodeni-obliciek',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Aj prežívajúce bunky tubulu môžu udržiavať zápal a fibrózu. Čo o ich osude vypovedajú molekulové štúdie a čo možno usúdiť z trvania vzostupu kreatinínu?',
    'content' => <<<'HTML'
<p>Pri prepustení z nemocnice sa koncentrácia kreatinínu v sére môže priblížiť hodnote spred akútneho poškodenia obličiek. Je to dôležitý údaj o vývoji funkcie celého orgánu. Ak sa však pýtame, čo sa stalo s epitelom poškodených tubulov, z poslednej hodnoty kreatinínu sa to nedozvieme. Niektoré bunky mohli prežiť a pritom sa už nevrátiť k pôvodnej funkcii.</p>
<p>Waleed Rahmani a Benjamin Humphreys sa venujú práve osudu týchto buniek. Opisujú, ako sa časť prežívajúceho epitelu môže podieľať na pretrvávaní zápalu a na ukladaní mimobunkovej hmoty v interstíciu. Takýto mechanizmus by mohol vysvetliť časť súvislosti medzi akútnym poškodením obličiek a neskorším rozvojom chronickej choroby obličiek. U jednotlivého pacienta zatiaľ z bežných funkčných vyšetrení jeho rozsah neurčíme. [1]</p>
<figure><img src="img/neuplna-obnova-tubulov-po-akutnom-poskodeni-obliciek.webp" alt="Schematický priečny rez obličkovým tubulom s úsekom splošteného epitelu." width="1600" height="1000" loading="lazy"></figure>
<h2>Prežitie bunky je len začiatok obnovy</h2>
<p>Pri úspešnej regenerácii sa zachované epitelové bunky množia, obnovia súvislosť výstelky tubulu a opäť nadobudnú vlastnosti potrebné na plnenie svojej špecializovanej funkcie. Pritom sa zachováva aj usporiadanie tkaniva v bezprostrednom okolí tubulu. Ak sa tento proces zastaví, časť buniek môže zotrvať v menej diferencovanom stave. [1]</p>
<p>Pri hodnotení jedinej vzorky je preto dôležité vedieť, v ktorej fáze poškodenia bola odobratá. Strata niektorých znakov zrelého epitelu krátko po inzulte môže byť prechodná. O neúplnej obnove oveľa viac vypovedá pretrvávanie zmeneného stavu v čase, keď sa v ostatných úsekoch už obnovuje pôvodná štruktúra. Odtiaľ vyplýva aj význam pokusov, v ktorých možno porovnať viacero časových bodov. [1, 2]</p>
<p>Prehľad venuje osobitnú pozornosť bunkám proximálneho tubulu a hrubého vzostupného ramienka Henleho slučky. V oboch úsekoch sa opisujú bunky s vlastnosťami pripomínajúcimi senescenciu. Opatrnosť pri pomenovaní je namieste. Podobnosť viacerých prejavov so senescenciou ešte nepreukazuje, že každá takto zachytená bunka nezvratne stratila schopnosť zmeniť svoj stav. [1]</p>
<h2>Ako epitel ovplyvňuje interstícium</h2>
<p>V bunke s neúplnou obnovou sa mení regulácia génovej expresie aj metabolizmus. Pre ďalší osud obličky je dôležité, že sa mení aj zloženie látok, ktoré takáto bunka uvoľňuje. Môže tým podporovať príchod zápalových buniek a nadmerné ukladanie mimobunkovej hmoty. Na jednom mieste sa tak stretávajú zmenený epitel, bunky imunitného systému a bunky väzivovej strómy. [1]</p>
<p>Komunikácia prebieha oboma smermi. Okolie spätne ovplyvňuje, či sa epitelu podarí dokončiť obnovu. Aj pri podobnom počiatočnom poškodení môže mať preto význam predchádzajúci stav interstícia a povaha vyvolávajúcej príčiny. Podobné oblasti zápalu a fibrózy sa našli vo vlastných aj v transplantovaných obličkách. Spoločný tkanivový obraz však neurčuje, ktorý podnet poškodenie pôvodne vyvolal. [1]</p>
<p>Z terapeutického hľadiska ide o dôležitý rozdiel. Zásah, ktorý tlmí pretrvávajúcu zápalovú signalizáciu, môže mať iný účinok vo fáze, keď sa epitel ešte len začína množiť. Na výber času liečby by bolo potrebné vedieť, ktoré deje v danom okamihu podporujú obnovu a ktoré ju už brzdia.</p>
<h2>Čo pridalo vyšetrenie jednotlivých bunkových jadier</h2>
<p>Yoshiharu Muto a spolupracovníci skúmali v myšom modeli priebeh akútneho poškodenia obličiek od skorých po neskoršie fázy. Získali približne 280 000 profilov génovej aktivity a epigenetických zmien na úrovni jednotlivých jadier. Doplnili ich analýzou štyroch ľudských vzoriek pri akútnom poškodení obličiek. Veľký počet vyšetrených jadier umožňuje rozlíšiť aj menej početné bunkové stavy, rozsah ľudského materiálu však zostáva malý. [2]</p>
<p>Spojenie oboch druhov údajov má osobitnú výhodu. Popri tom, ktoré gény sa v bunke práve prepisujú, možno sledovať aj zmeny v dostupnosti regulačných oblastí genetickej informácie. Výskumníci tak hľadali regulačné mechanizmy, ktoré by vysvetľovali rozdielny priebeh obnovy. Medzi zistenými zmenami vynikala aktivácia zápalových dráh. [2]</p>
<p>Príkladom zložitosti interpretácie je transkripčný faktor CREB5. Autori ho identifikovali v súvislosti s úspešnou aj neúspešnou obnovou a preukázali jeho účasť na množení buniek proximálneho tubulu po poškodení. Zistenie, že určitý faktor pôsobí aj v bunkách s nepriaznivým osudom, preto samo osebe nestačí na návrh jeho blokády. Mohli by sme zasiahnuť aj do procesu potrebného na regeneráciu. [2]</p>
<h2>Trvanie akútneho poškodenia ako klinická informácia</h2>
<p>Pri lôžku pacienta máme oveľa jednoduchší časový údaj. Vieme zrekonštruovať, ako dlho odchýlka funkcie obličiek pretrvávala. Swati Mehta a spolupracovníci zahrnuli do systematického prehľadu 18 štúdií. Osem z nich uvádzalo údaje o dlhodobej úmrtnosti podľa trvania akútneho poškodenia. [3]</p>
<p>Súhrnný odhad relatívneho rizika dlhodobej úmrtnosti pri trvaní najviac 2 dni alebo pri prechodnom poškodení dosiahol 1,42 (95 % interval spoľahlivosti 1,21 až 1,66), pri trvaní 3 až 6 dní 1,92 (1,34 až 2,75) a pri trvaní aspoň 7 dní alebo pri neobnovenej funkcii 2,28 (1,77 až 2,94). Stredná kategória vychádzala len zo štyroch štúdií. Odhady nie sú priamym porovnaním susedných časových kategórií u tých istých pacientov. [3]</p>
<p>Dlhšie trvanie poškodenia súviselo aj so vznikom chronickej choroby obličiek v 3. štádiu pri hodnotení v rámci jednotlivých stupňov závažnosti akútneho poškodenia. Priebeh teda môže doplniť informáciu, ktorú poskytuje najvyššia dosiahnutá hodnota kreatinínu. Klinické štúdie však nehodnotili podiel buniek s neúplnou obnovou. Dlhší priebeh môže odrážať aj dlhšie trvanie vyvolávajúcej choroby či opakované poškodenie. [3]</p>
<h2>Čo má zostať v prepúšťacej správe</h2>
<p>Pre nefrológa, ktorý pacienta uvidí neskôr, je užitočné poznať poslednú spoľahlivú hodnotu kreatinínu pred ochorením, dátum vzostupu, maximum, trvanie odchýlky a trend pred prepustením. Ak východisková hodnota chýba, neistotu treba zachovať aj v závere. Pokles z maxima dokumentuje zlepšenie, kým návrat k pôvodnej funkcii sa bez východiskového údaja posudzuje ťažko.</p>
<p>Molekulové práce dávajú tomuto časovému opisu biologický zmysel. Pretrvávajúca zmena správania tubulových buniek môže ovplyvniť aj ďalší vývoj interstícia. Bolo by však predčasné prekladať počet dní so zvýšenou koncentráciou kreatinínu na mieru fibrózy alebo podľa neho určovať, u koho sa obnova epitelu zastavila. To zostáva otázkou pre štúdie, ktoré dokážu u tých istých pacientov spojiť bunkové nálezy s dlhodobým priebehom funkcie obličiek. [1, 2, 3]</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><small><em>Waleed Rahmani, Benjamin D Humphreys. Failed Tubule Repair in AKI to CKD Progression. J Am Soc Nephrol. 2026 (online). <a href="https://doi.org/10.1681/ASN.0000001362" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.0000001362</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43171135/" target="_blank" rel="noopener noreferrer">PubMed 43171135</a> · <a href="https://www.ovid.com/10.1681/ASN.0000001362" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Yoshiharu Muto, Eryn E Dixon, Yasuhiro Yoshimura, Nicolas Ledru, Yuhei Kirita, Haojia Wu, Benjamin D Humphreys. Epigenetic reprogramming driving successful and failed repair in acute kidney injury. Sci Adv. 2024;10(32):eado2849. <a href="https://doi.org/10.1126/sciadv.ado2849" target="_blank" rel="noopener noreferrer">DOI 10.1126/sciadv.ado2849</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39110788/" target="_blank" rel="noopener noreferrer">PubMed 39110788</a> · <a href="https://www.science.org/doi/10.1126/sciadv.ado2849" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Swati Mehta, Kinsuk Chauhan, Achint Patel, Shanti Patel, Rachel Pinotti, Girish N Nadkarni, Chirag R Parikh, Steven G Coca. The prognostic importance of duration of AKI: a systematic review and meta-analysis. BMC Nephrol. 2018;19(1):91. <a href="https://doi.org/10.1186/s12882-018-0876-7" target="_blank" rel="noopener noreferrer">DOI 10.1186/s12882-018-0876-7</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/29673338/" target="_blank" rel="noopener noreferrer">PubMed 29673338</a> · <a href="https://bmcnephrol.biomedcentral.com/articles/10.1186/s12882-018-0876-7" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_neuplna-obnova-tubulov-po-akutnom-poskodeni-obliciek_article',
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
