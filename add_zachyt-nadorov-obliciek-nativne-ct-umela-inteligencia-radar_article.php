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
    'title' => 'Čo zachytila umelá inteligencia na natívnom CT obličiek v skríningovej štúdii z Yorkshiru',
    'slug' => 'zachyt-nadorov-obliciek-nativne-ct-umela-inteligencia-radar',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Model pri externom overení označil všetky histologicky potvrdené malignity postihujúce obličku. Pri hodnotení výsledku záleží na počte nádorov, zvolenom prahu aj na tom, čo sa považovalo za pozitívny nález.',
    'content' => <<<'HTML'
<p>Na natívnom vyšetrení počítačovou tomografiou (CT) môže rádiológ rozpoznať ložisko a pritom ešte nemusí vedieť, či ide o karcinóm. Pre hodnotenie umelej inteligencie je tento rozdiel zásadný. Ak má model vybrať snímky na ďalšie posúdenie, aj správne lokalizovaný onkocytóm môže byť užitočným nálezom. Ak má vyhľadávať výlučne zhubné nádory, ten istý výsledok sa môže zaradiť medzi falošne pozitívne.</p>
<p>McGough a spolupracovníci v časopise Nature Health hodnotili obidve úlohy osobitne. Na externé overenie použili snímky asymptomatických účastníkov štúdie Yorkshire Kidney Screening Trial. Z pohľadu nefrológa stojí za pozornosť predovšetkým zloženie skupiny s overenou diagnózou a spôsob, akým sa od nálezu na natívnom CT prechádza k rozhodnutiu o ďalšom vyšetrení. [1]</p>
<h2>Kto prišiel na vyšetrenie</h2>
<p>V Yorkshiri ponúkli účastníkom skríningu karcinómu pľúc aj natívne CT brucha. Išlo o ľudí s anamnézou fajčenia, ktorí už prišli na vyšetrenie hrudníka. Z 4 309 osôb spĺňajúcich kritériá ponuku prijalo 4 019. Takýto výber umožňuje skúmať, čo prinesie rozšírenie existujúceho programu o ďalšiu anatomickú oblasť. Účasť ľudí, ktorí už prišli na skríning, sotva predpovedá účasť pri samostatnom pozvaní na vyšetrenie obličiek. [2, 3]</p>
<p>V pôvodnej správe potrebovalo 611 účastníkov ďalšie vyšetrenie alebo klinické posúdenie. Tento údaj zahŕňa nálezy v celej vyšetrenej oblasti brucha. Medzi závažné nálezy patrili aj aneuryzmy brušnej aorty a malignity iných orgánov. Ak by sa celá záťaž ďalších vyšetrení pripísala podozreniu na karcinóm obličky, hodnotili by sme inú klinickú situáciu. [2]</p>
<figure><img src="img/zachyt-nadorov-obliciek-nativne-ct-umela-inteligencia-radar.webp" alt="Prázdna vyšetrovňa s prístrojom na počítačovú tomografiu a vyšetrovacím stolom." width="1600" height="1000" loading="lazy"></figure>
<h2>Koľko prípadov skutočne pribudlo</h2>
<p>Pri čítaní jednotlivých publikácií z Yorkshiru treba rozlíšiť dodatočný záchyt po rozšírení rozsahu CT a prítomnosť nádoru na snímkach predložených algoritmu. V analýze prínosu CT brucha identifikovali autori desať ďalších ľudí s histologicky potvrdeným karcinómom obličky. Niektoré nádory obličiek možno zachytiť už na snímkach pri vyšetrení hrudníka. Pre dodatočný záchyt je preto podstatné, čo už bolo známe z pôvodného vyšetrenia. [2, 3]</p>
<p>Pri externom overení algoritmu bolo k dispozícii 4 001 natívnych CT vyšetrení od 3 999 účastníkov, ktorí súhlasili s ďalšou analýzou. Výsledok vyhodnocovali na úrovni jednotlivých osôb. Medzi histologicky potvrdené malignity postihujúce obličku zaradili dvanásť renálnych karcinómov a jeden urotelový karcinóm horných močových ciest prerastajúci do obličkovej panvičky. Ďalší urotelový karcinóm v močovode, vzdialený od obličky, do tohto súboru nezapočítali. [1]</p>
<p>Trinásť malignít v hodnotení modelu preto nemožno označiť za trinásť nových renálnych karcinómov zachytených navyše oproti skríningu pľúc. Z rozdielu medzi počtami v publikáciách sa nedá ani odvodiť, koľko nádorov prehliadol rádiológ a našiel algoritmus. Takýto záver by vyžadoval porovnanie nálezov u tých istých ľudí s rovnakou definíciou cieľovej diagnózy. [1, 3]</p>
<h2>Čo sa model naučil z kontrastných vyšetrení</h2>
<p>Na natívnych snímkach môže byť rozdiel medzi denzitou ložiska a okolitého parenchýmu nepatrný. Autori využili pri učení modelu priestorovú zhodu anatomických štruktúr vo viacerých fázach CT vyšetrenia. Postup nazvali Radiological Domain-Adaptive Recognition (RADAR). Informáciu o tom, ktoré oblasti sa po podaní kontrastnej látky stanú zreteľnejšími, využili pri príprave modelu určeného aj na hodnotenie natívnych snímok. [1]</p>
<p>V prvom kroku systém vymedzí oblasť obličiek a ich bezprostredného okolia. V druhom v nej vyhľadáva podozrivé ložiská. Obmedzenie hodnotenej oblasti znižuje počet príležitostí zameniť inú štruktúru v bruchu za obličkové ložisko. Určuje aj hranice použitia. Negatívny výsledok takéhoto hodnotenia nemožno čítať ako negatívny opis celého CT brucha. [1]</p>
<h2>Výkon závisí od toho, čo má model zachytiť</h2>
<p>Pri rozlišovaní osôb s potvrdenou malignitou dosiahla plocha pod krivkou závislosti senzitivity od podielu falošne pozitívnych výsledkov hodnotu 0,983 (95 % interval spoľahlivosti 0,972 až 0,992). Keď autori medzi pozitívne prípady zahrnuli aj päť histologicky potvrdených onkocytómov a osem ložísk bez definitívnej histológie, zodpovedajúca hodnota klesla na 0,908 (95 % interval spoľahlivosti 0,837 až 0,966). Zmenila sa referenčná diagnóza, voči ktorej posudzovali výstup toho istého modelu. [1]</p>
<p>Pri zvolenom prahu sa podarilo zachytiť všetkých 13 potvrdených malignít pri špecificite 93,4 %. Plocha pod krivkou vyjadruje, ako dobre model zoraďuje prípady naprieč prahmi. Špecificita pri konkrétnom prahu už priamo súvisí s tým, koľko ľudí bez cieľovej diagnózy bude mať pozitívny výsledok. V skríningovej populácii počet ľudí bez nádoru mnohonásobne prevyšuje počet chorých. Aj malý podiel falošných poplachov tak môže predstavovať väčšinu práce pri následnom posudzovaní snímok. [1]</p>
<p>Pri prahu uprednostňujúcom vysokú senzitivitu model označil aj sedem z ôsmich ložísk bez histologickej verifikácie. Nemožno ich pripočítať k potvrdeným malignitám. Autori navyše opisujú endofytické ložisko s priemerom 2,3 cm, ktoré pri pôvodnom hodnotení nezaznamenali a v čase prípravy publikácie ho ešte sledovali. Prínos pre konkrétneho človeka sa nedá určiť iba z toho, že ložisko na snímke skutočne je. [1]</p>
<h2>Prečo úplný záchyt nevylučuje prehliadnutie ďalšieho nádoru</h2>
<p>Presnosť odhadu senzitivity závisí od počtu chorých s potvrdenou diagnózou. V tomto prípade ju určovala malá skupina medzi tisíckami účastníkov. Autori pri výpočte neistoty opakovane vyberali pozorovania z dostupného súboru. Ak v ňom pri danom prahu nebol ani jeden nezachytený potvrdený nádor, opakovaný výber z rovnakých prípadov nedokáže vytvoriť príklad takéhoto zlyhania. Veľmi úzky interval získaný týmto postupom nevylučuje nižšiu senzitivitu v ďalšom súbore. [1]</p>
<p>Pre rozhodovanie o ďalšom vyšetrení je dôležitý aj typ omylu. Pri onkocytóme môže byť lokalizácia úplne správna a neistota sa týka biologickej povahy ložiska. Pri prehliadnutom malom nádore sa o jeho povahe vôbec nezačne rozhodovať. Pri sledovaní kvality programu by preto bolo účelné osobitne zaznamenať počet dodatočných zobrazovacích vyšetrení, výkony pri benígnych nálezoch a malignity diagnostikované po negatívnom skríningu.</p>
<h2>Od označenia snímky k výsledku liečby</h2>
<p>Autori modelovali aj náklady a radiačnú záťaž pri viacerých spôsoboch zaradenia algoritmu do skríningu. Ide o simulácie. Ich výsledok závisí od toho, ktoré vyšetrenie sa po negatívnom výsledku vynechá a aký postup nasleduje po pozitívnom náleze. Pri prenose do iného systému zdravotnej starostlivosti sa môžu podstatne zmeniť náklady aj počet potrebných vyšetrení. [1]</p>
<p>Najpresvedčivejší výsledok práce sa týka možnosti vyhľadať na natívnych snímkach podozrivé nálezy v skutočnom skríningovom súbore. Otvorená zostáva otázka, u koľkých ľudí skoršia diagnóza umožní výkon so zachovaním väčšej časti funkčného parenchýmu a u koľkých povedie k liečbe nádoru, ktorý by ich počas života neohrozil. Na posúdenie vplyvu na úmrtnosť treba sledovať aj ľudí s negatívnym výsledkom a porovnať celé stratégie starostlivosti. [1, 2]</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><small><em>William C. McGough, Stephan Ursprung, Hania Paverd, Cathal McCague, Iztok Caglic, Jack Dixon, Ander Biguri, Sabrina H. Rossi, Tristan Barrett, James O. Jones, Lorena Escudero Sanchez, YKST Study Group, Jessica Kitt, Bethany Shinkins, Matthew E. J. Callister, Juliet A. Usher-Smith, Angela Godoy, Fiona Farquhar, Jon Cartledge, Michael Kimuli, Simon Burbidge, Sarah W. Burge, Emma Collins, Claire Eckert, Sheila Fraser, Neil Hancock, Gareth R. Iball, Catriona Marshall, Golnessa Masson, Richard D. Neal, Suzanne Rogerson, Andrew Smith, Irene Simmonds, Tom Wallace, Matthew Ward, Evis Sala, Zeyu Gao, Grant D. Stewart, Mireia Crispin-Ortuzar. Deep learning for kidney cancer screening using non-contrast computed tomography. Nature Health. 2026 (online). <a href="https://doi.org/10.1038/s44360-026-00223-w" target="_blank" rel="noopener noreferrer">DOI 10.1038/s44360-026-00223-w</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/?term=10.1038/s44360-026-00223-w" target="_blank" rel="noopener noreferrer">PubMed, vyhľadanie podľa DOI bez prideleného PMID</a> · <a href="https://www.nature.com/articles/s44360-026-00223-w" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Grant D Stewart, Angela Godoy, Fiona Farquhar, Jessica Kitt, Jon Cartledge, Michael Kimuli, Sabrina H Rossi, Bethany Shinkins, Simon Burbidge, Sarah W Burge, Iztok Caglic, Emma Collins, Philip A J Crosbie, Claire Eckert, Sheila Fraser, Neil Hancock, Gareth R Iball, Catriona Marshall, Golnessa Masson, Richard D Neal, Suzanne Rogerson, Andrew Smith, Stephen J Sharp, Irene Simmonds, Tom Wallace, Matthew Ward, Matthew E J Callister, Juliet A Usher-Smith. Abdominal Noncontrast Computed Tomography Scanning to Screen for Kidney Cancer and Other Abdominal Pathology Within Community-based Computed Tomography Screening for Lung Cancer: Results of the Yorkshire Kidney Screening Trial. Eur Urol. 2025;87(5):561-570. <a href="https://doi.org/10.1016/j.eururo.2024.08.029" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.eururo.2024.08.029</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39271419/" target="_blank" rel="noopener noreferrer">PubMed 39271419</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0302283824025673" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Sabrina H Rossi, Jessica Kitt, Angela Godoy, Fiona Farquhar, Jon Cartledge, Michael Kimuli, Hannah Bailey, Simon Burbidge, Neil Hancock, Catriona Marshall, Suzanne Rogerson, Matthew E J Callister, Juliet A Usher-Smith, Grant D Stewart, YKST Study Group. Prevalence of Kidney Cancer in Attendees for Combined Lung and Kidney Cancer Screening by Computed Tomography Scanning. Eur Urol Oncol. 2026;9(2):215-219. <a href="https://doi.org/10.1016/j.euo.2025.07.004" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.euo.2025.07.004</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40835553/" target="_blank" rel="noopener noreferrer">PubMed 40835553</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2588931125001968" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_zachyt-nadorov-obliciek-nativne-ct-umela-inteligencia-radar_article',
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
