<?php

declare(strict_types=1);

if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

$articles = [[
    'title' => 'Návrat protilátok po imlifidáze a včasná rejekcia transplantovanej obličky',
    'slug' => 'imlifidaza-navrat-protilatok-vcasna-rejekcia',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Po desenzibilizácii imlifidázou malo 11 z 22 príjemcov včasnú protilátkami sprostredkovanú rejekciu. S jej vznikom súvisel najmä rýchly a výrazný návrat protilátok proti darcovi.',
    'content' => <<<'HTML'
<p>Negatívna krížová skúška po podaní imlifidázy môže vysoko senzibilizovanému pacientovi umožniť transplantáciu obličky. Hovorí o tom, ako reaguje jeho sérum s bunkami darcu v čase vyšetrenia. O tom, aká bude koncentrácia protilátok proti darcovi po transplantácii, rozhoduje aj schopnosť imunitného systému príjemcu znovu ich vytvoriť.</p>
<p>V prvých týždňoch po transplantácii sa u 11 z 22 príjemcov zaradených do multicentrickej štúdie klinicky prejavila protilátkami sprostredkovaná rejekcia. Súvisela s rýchlym a výrazným návratom protilátok špecifických pre darcu. Autori sa preto vrátili k vzorkám krvi odobratým ešte pred transplantáciou. Zisťovali, ktoré vlastnosti cirkulujúcich B-lymfocytov súviseli s neskorším vzostupom protilátok. [1]</p>
<figure><img src="img/imlifidaza-navrat-protilatok-vcasna-rejekcia.webp" width="1600" height="1000" alt="Schematické znázornenie B-lymfocytu s povrchovými receptormi a voľných protilátok." loading="lazy"></figure>
<h2>Časovo obmedzený účinok na protilátky</h2>
<p>Imlifidáza je cysteínová proteáza, ktorá štiepi ťažké reťazce imunoglobulínu G (IgG). Zasahuje všetky podtriedy ľudského IgG. Štiepením sa narušia funkcie sprostredkované konštantnou časťou protilátky vrátane cytotoxicity závislej od komplementu. Takto možno v krátkom čase obmedziť účinok cirkulujúcich protilátok proti ľudským leukocytovým antigénom (HLA) darcu. [4]</p>
<p>Podľa európskeho súhrnu charakteristických vlastností lieku je táto forma desenzibilizácie určená vysoko imunizovaným dospelým s pozitívnou krížovou skúškou voči konkrétnemu zosnulému darcovi, u ktorých je získanie obličky v dostupnom alokačnom systéme vrátane osobitných programov málo pravdepodobné. Pred transplantáciou sa musí potvrdiť zmena krížovej skúšky na negatívnu. [4]</p>
<p>Takto vymedzená indikácia sa týka ľudí s mimoriadne obmedzenou možnosťou nájsť kompatibilného darcu. Pri hodnotení rizika preto treba brať do úvahy aj dôsledky ďalšieho čakania. Porovnanie s bežnou transplantáciou u nesenzibilizovaného príjemcu nevystihuje alternatívu, ktorú má takýto kandidát skutočne k dispozícii.</p>
<h2>Čo sa dá zistiť pred transplantáciou</h2>
<p>V mechanistickej štúdii mali všetci príjemcovia vypočítanú panelovú reaktivitu protilátok (cPRA) najmenej 98 %. Hodnota cPRA vyjadruje rozsah senzibilizácie vzhľadom na zastúpenie neprijateľných antigénov v populácii potenciálnych darcov. Pri konkrétnej ponuke obličky je podstatné, ktoré z protilátok príjemcu rozpoznávajú antigény práve tohto darcu. Označujú sa ako protilátky špecifické pre darcu (DSA). [1, 2]</p>
<p>Všetci pacienti dostali rovnakú indukčnú liečbu zahŕňajúcu králičí antitymocytový globulín, intravenózne imunoglobulíny a rituximab. Výskumníci opakovane vyšetrovali protilátky proti HLA. Súčasne sledovali cirkulujúce pamäťové B-lymfocyty schopné tvoriť IgG proti HLA a pomocou spektrálnej prietokovej cytometrie podrobne charakterizovali jednotlivé populácie B-lymfocytov. [1]</p>
<p>Hodnota priemernej intenzity fluorescencie (MFI) pri stanovení DSA pred transplantáciou v tomto súbore nevykazovala štatisticky významnú súvislosť s včasnou klinickou rejekciou. Pri rýchlom a vysokom vzostupe DSA po transplantácii autori takúto súvislosť našli. Ide o údaje dostupné v odlišnom čase. Vzostup po transplantácii môže byť dôležitý pre sledovanie príjemcu, ale pri rozhodovaní o prijatí ponuky ho ešte nepoznáme. [1]</p>
<h2>Imunologická pamäť po predchádzajúcej transplantácii</h2>
<p>S najvyššou dosiahnutou hladinou protilátok po transplantácii súviseli už pred zákrokom prítomné pamäťové B-lymfocyty špecifické pre HLA. Vzťah bol zvlášť zreteľný pri bunkách rozpoznávajúcich antigény, ktorými sa predchádzajúci štep líšil od príjemcu, najmä ak pôvodný štep zostal v tele. [1]</p>
<p>Jedným z možných vysvetlení je pretrvávanie imunologickej pamäti schopnej rýchlo odpovedať pri opätovnom kontakte s príslušnými antigénmi. Samotná súvislosť s prítomnosťou pôvodného štepu nepreukazuje, že jeho odstránenie by návratu protilátok zabránilo. Takýto zásah sa v štúdii neporovnával. Nemožno z nej odvodiť indikáciu na odstránenie nefunkčného štepu.</p>
<p>Pri podrobnejšom rozbore našli autori u pacientov s výrazným návratom DSA pred liečbou aj vyššie zastúpenie populácie zrelých naivných folikulových B-lymfocytov s povrchovým znakom CD38. Okrem prechodného štiepenia B-bunkového receptora nezistili pretrvávajúci vplyv imlifidázy na zastúpenie cirkulujúcich podskupín B-lymfocytov. Výsledok podporuje rozlíšenie účinku na prítomné molekuly IgG a schopnosti buniek podieľať sa na ďalšej protilátkovej odpovedi. [1]</p>
<h2>Ako skoro sa protilátky vracajú</h2>
<p>V otvorenej jednoramennej štúdii fázy 2 Highdes sa u 89,5 % transplantovaných účastníkov pôvodne pozitívna krížová skúška zmenila do 24 hodín na negatívnu. DSA sa najčastejšie vracali medzi 3. a 14. dňom po podaní imlifidázy. Včasnú biopsiou potvrdenú protilátkami sprostredkovanú rejekciu opísali u 38,9 % transplantovaných s nástupom medzi 2. a 19. dňom po transplantácii. [2]</p>
<p>Tieto časové údaje sa vzťahujú raz na podanie lieku a raz na samotnú transplantáciu. Ani definícia biopsiou potvrdenej rejekcie sa nemusí zhodovať s vymedzením včasnej klinickej rejekcie v novšej práci. Podiel 11 z 22 preto nemožno použiť ako dôkaz, že sa výsledky desenzibilizácie v čase zhoršili. [1, 2]</p>
<p>Do predĺženého päťročného sledovania po štyroch skúšaniach fázy 2 vstúpilo 39 príjemcov. Medzi tretím a piatym rokom autori v sledovanom súbore nezaznamenali ďalšiu protilátkami sprostredkovanú rejekciu. Údaje z tohto neskorého obdobia už prirodzene nezahŕňajú rovnakú skupinu fungujúcich štepov ako bezprostredne po transplantácii. Nedajú sa z nich určiť dlhodobé následky jednotlivých typov včasnej protilátkovej odpovede z novej štúdie. [3]</p>
<h2>Návrat protilátok a diagnóza rejekcie</h2>
<p>Pri interpretácii opakovaných vyšetrení je užitočné oddeliť prvý opätovný záchyt DSA, najvyššiu nameranú hodnotu a čas klinického prejavu poškodenia štepu. Prvý údaj závisí aj od toho, ako často sa odoberá krv. Vrchol odpovede sa dá s istotou označiť až spätne, keď máme k dispozícii ďalšie merania. Na rozhodovanie v deň odberu je dostupný iba doterajší priebeh.</p>
<p>Z toho vyplýva aj požiadavka na ďalšie overenie nového ukazovateľa. Ak má predpovedať rejekciu vopred, treba pri hodnotení použiť len informácie známe pred jej vznikom. Ak sa najvyššia hodnota DSA namerala až pri klinickom podozrení na rejekciu, môže dobre opisovať prebiehajúcu odpoveď, ale neposkytla by tímu časový predstih. Abstrakt neuvádza individuálne časové sledy odberov a diagnóz potrebné na takéto rozlíšenie. [1]</p>
<p>V európskom súhrne sa pri väčšine pacientov v klinických skúšaniach uvádza vrchol odpovede DSA medzi 7. a 21. dňom po liečbe. Skorší návrat v štúdii Highdes sa s týmto pozorovaním dá zosúladiť. Protilátky sa môžu opäť objaviť v sére ešte predtým, ako dosiahnu svoju najvyššiu hodnotu. Pri podozrení na poškodenie štepu zostáva potrebné klinické a podľa okolností aj histologické posúdenie. [2, 4]</p>
<h2>Čo má dnes miesto v starostlivosti o príjemcu</h2>
<p>Európsky súhrn upozorňuje na riziko pri veľmi vysokých východiskových hladinách DSA. Chýbajúca štatistická súvislosť s predtransplantačnou MFI v malej, už výrazne senzibilizovanej skupine toto upozornenie neruší. V starostlivosti o príjemcu zostáva podstatné dôsledné sledovanie protilátok proti HLA a kreatinínu a pripravenosť vykonať biopsiu pri podozrení na rejekciu. [1, 4]</p>
<p>Vyšetrenie pamäťových B-lymfocytov by bolo klinicky zaujímavé najmä vtedy, keby ešte pred transplantáciou spresnilo individuálne riziko nad rámec doterajších vyšetrení. Na to treba overiť reprodukovateľnosť metódy, určiť rozhodovacie hranice v nezávislom súbore a napokon zistiť, či zmena liečby podľa výsledku pomôže príjemcovi bez neprimeraného rizika komplikácií. Súbor 22 pacientov bez porovnávacej skupiny poskytuje biologické vysvetlenie, z ktorého sa zatiaľ nedá zostaviť spoľahlivý liečebný postup. [1]</p>
<h2>Literatúra a ďalšie zdroje</h2>
<ol>
<li><small><em>D Kervella, F Casanova-Ferrer, L Donadeu, N Kamar, L Couzi, M Crespo, F Diekmann, A Torija, A Martínez-Lacalle, C Carrera, E Crespo, M Meneghini, I B Torres, J Sellares, M Perelló, J I Zamora, N Congy-Jolivet, E Wojciechowski, M Juvé, C Font-Miñarro, J Rovira, C Arana, M J Perez-Saez, D Redondo-Pachon, J L Caro, E Palou, F Moreso, O Bestard. Cellular Correlates of Antibody Rebound and Rejection Following Imlifidase-Based Desensitization in Highly Sensitized patients. Kidney International. 2026, publikované online. <a href="https://doi.org/10.1016/j.kint.2026.12.013" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2026.12.013</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43254258/" target="_blank" rel="noopener noreferrer">PubMed 43254258</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253826011348" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Stanley C Jordan, Christophe Legendre, Niraj M Desai, Tomas Lorant, Mats Bengtsson, Bonnie E Lonze, Ashley A Vo, Anna Runström, Lena Laxmyr, Kristoffer Sjöholm, Åsa Schiött, Elisabeth Sonesson, Kathryn Wood, Lena Winstedt, Christian Kjellman, Robert A Montgomery. Imlifidase Desensitization in Crossmatch-positive, Highly Sensitized Kidney Transplant Recipients: Results of an International Phase 2 Trial (Highdes). Transplantation. 2021, 105 (8), 1808 až 1817. <a href="https://doi.org/10.1097/TP.0000000000003496" target="_blank" rel="noopener noreferrer">DOI 10.1097/TP.0000000000003496</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33093408/" target="_blank" rel="noopener noreferrer">PubMed 33093408</a> · <a href="https://journals.lww.com/10.1097/TP.0000000000003496" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Tomas Lorant, Bonnie E Lonze, Robert A Montgomery, Niraj M Desai, Christophe Legendre, Torbjörn Lundgren, Bengt von Zur-Mühlen, Ashley A Vo, Kristoffer Sjöholm, Anna Runström, Jan Tollemar, Stanley C Jordan. Five Years Follow-up of Imlifidase Desensitized Kidney Transplant Recipients. Transplant International. 2025, 38, 15425. <a href="https://doi.org/10.3389/ti.2025.15425" target="_blank" rel="noopener noreferrer">DOI 10.3389/ti.2025.15425</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41394519/" target="_blank" rel="noopener noreferrer">PubMed 41394519</a> · <a href="https://www.frontierspartnerships.org/articles/10.3389/ti.2025.15425/full" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Európska agentúra pre lieky. Idefirix, imlifidáza. Súhrn charakteristických vlastností lieku, časti 4.1, 4.2, 4.4 a 5.1. <a href="https://www.ema.europa.eu/sk/documents/product-information/idefirix-epar-product-information_sk.pdf" target="_blank" rel="noopener noreferrer">Slovenské znenie (PDF)</a></em></small></li>
</ol>
HTML,
]];

$suppressNewsletter = true;
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'suppress_newsletter' => $suppressNewsletter,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_imlifidaza-navrat-protilatok-vcasna-rejekcia_article',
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
        exit(1);
    }
    foreach ($result['verified_suppressed'] as $verifiedSlug) {
        echo "$verifiedSlug: 0 avíz v oboch frontoch, bez odkazu vo výbere aj v HTML týždenného prehľadu.\n";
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
