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
    'title' => 'Zlyhanie obličiek päť rokov po intravezikálnej liečbe BCG',
    'slug' => 'oblickove-zlyhanie-po-intravezikalnej-liecbe-bcg',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Po začatí antituberkulotickej liečby stúpla diuréza približne na tri litre denne. Hemodialýza bola naďalej potrebná. Ako sa na zlyhaní obličiek podieľali obštrukcia a diseminovaná infekcia?',
    'content' => <<<'HTML'
<p>U pacienta s obojstrannou hydronefrózou sa po založení pravostrannej nefrostómie diuréza nezvýšila. O niekoľko dní po začatí antituberkulotickej liečby už vymočil približne tri litre za deň, väčšinu prirodzenou cestou. Domov odišiel s nefrostómiou a v pravidelnom hemodialyzačnom programe. Práve rozdiel medzi objemom moču a funkciou obličiek je na tejto kazuistike z nefrologického hľadiska najzaujímavejší. [1]</p>
<p>V anamnéze bola intravezikálna imunoterapia karcinómu močového mechúra oslabeným kmeňom Mycobacterium bovis BCG (Bacillus Calmette-Guérin). Od instilácií uplynulo päť rokov. Medzitým sa u pacienta rozvinula chronická choroba obličiek neobjasnenej príčiny. Kým sa podarilo spojiť urologickú anamnézu so systémovým ochorením, potreboval už náhradu funkcie obličiek. [1]</p>
<figure><img src="img/oblickove-zlyhanie-po-intravezikalnej-liecbe-bcg.webp" alt="Uzavretá liekovka s lyofilizátom vrhá na podložku dlhý tieň." width="1600" height="1000" loading="lazy"></figure>
<h2>Čo predchádzalo začatiu dialýzy</h2>
<p>Približne tri roky po intravezikálnej liečbe sa u pacienta zistila porucha funkcie obličiek. Koncentrácia kreatinínu v sére sa dlhšie pohybovala okolo 3 mg/dl. O ďalšie dva roky sa stav prudko zhoršil a kreatinín stúpol na 11,93 mg/dl. Na prvom pracovisku pacienta niekoľkokrát hemodialyzovali. Pretrvávala však laktátová acidóza, stupňovala sa dýchavica a zhoršovali sa pečeňové funkcie. V čase prekladu mal pacient 70 rokov. [1]</p>
<p>Pri hodnotení nálezu na ďalšom pracovisku treba mať na pamäti čas odberu. Koncentrácia kreatinínu a hodnoty elektrolytov po opakovaných hemodialýzach už nevystihovali závažnosť stavu pred ich začatím. Ak by sme mali k dispozícii iba prijímací nález, chýbala by nám podstatná časť informácie o rýchlosti zhoršovania funkcie obličiek. Z predchádzajúcich výsledkov navyše vyplýva, že akútna príhoda zastihla pacienta s už výrazne zníženou funkciou obličiek. [1]</p>
<p>Príčinu predchádzajúceho dlhodobého poklesu filtrácie spätne spoľahlivo neurčíme. Pacient mal aj diabetes mellitus 2. typu a v anamnéze ďalšie onkologické ochorenie. Samotná prítomnosť diabetu neoprávňuje prisúdiť mu chronickú chorobu obličiek. Rovnako by bolo nepresné datovať začiatok mykobaktériovej infekcie podľa prvého zvýšeného kreatinínu. Kazuistika zachytáva čas rozpoznania jednotlivých porúch, ich vznik sa mohol časovo prekrývať. [1]</p>
<h2>Obštrukcia vysvetľovala len časť klinického obrazu</h2>
<p>Počítačová tomografia zobrazila obojstranné zúženie močovodov pri vyústení do močového mechúra a obojstrannú hydronefrózu. U pacienta po liečbe urotelového karcinómu treba pri takomto náleze pomýšľať predovšetkým na recidívu nádoru. Na snímkach sa nezobrazila jednoznačná nádorová masa ani lymfadenopatia. Autori upozorňujú na význam pretrvávajúcej sterilnej pyúrie, najmä ak sa pri pátraní po príčine stenózy nepodarí preukázať recidívu. [1]</p>
<p>Po zavedení perkutánnej nefrostómie do pravej obličkovej panvičky sa diuréza bezprostredne nezlepšila. Takúto odpoveď treba posudzovať opatrne. Drenáž bola jednostranná, anatomická prekážka obojstranná a funkcia obličiek bola znížená už pred prijatím. Z objemu moču odvedeného jednou nefrostómiou sa za týchto okolností nedá určiť, akou mierou sa na zlyhaní obličiek podieľala obštrukcia a akou poškodenie parenchýmu. [1]</p>
<p>Ani presvedčivý nález na močových cestách nevysvetľoval celý priebeh. Pacient mal výraznú leukocytózu, zvýšenú koncentráciu rozpustného receptora pre interleukín 2 a hyperbilirubinémiu s prevahou konjugovaného bilirubínu. Zobrazovacie vyšetrenia nepreukázali obštrukciu žlčových ciest. Opakované hemokultúry boli negatívne. Do popredia sa dostalo podozrenie na intravaskulárny veľkobunkový lymfóm z B-lymfocytov. [1]</p>
<h2>Čo potvrdili biopsie a čo zostalo bez histologického dôkazu</h2>
<p>Rozhodujúcu informáciu priniesli biopsie kostnej drene a pečene. V kostnej dreni sa našli granulómy s epiteloidnými histiocytmi a mnohojadrovými obrovskými bunkami. Obrovské bunky boli aj v pečeni. Výsledok usmernil ďalšie vyšetrovanie k mykobaktériovej infekcii. Jej súvislosť s dávnejšou liečbou nádoru podporila až mikrobiologická identifikácia kmeňa M. bovis BCG. Samotný granulóm takúto špecificitu nemá. [1]</p>
<p>Pri posudzovaní obličkového nálezu je úroveň dôkazu odlišná. Pri pozitrónovej emisnej tomografii kombinovanej s počítačovou tomografiou sa fluórdeoxyglukóza hromadila difúzne a symetricky v kôre oboch obličiek. Autori zdôrazňujú rozloženie aktivity. Pri obštrukcii by hodnotenie mohla skresliť retencia rádiofarmaka v moči v dutom systéme. V tomto prípade opisujú kortikálnu akumuláciu, intenzitou porovnateľnú s akumuláciou v ďalších postihnutých orgánoch. [1]</p>
<p>V moči boli zvýšené koncentrácie alfa-1-mikroglobulínu a beta-2-mikroglobulínu. Spolu so zobrazovacím nálezom svedčili pre tubulointersticiálne poškodenie. Biopsiu obličky pacient nepodstúpil. Nie je teda možné hovoriť o histologicky potvrdenej granulomatóznej intersticiálnej nefritíde ani určiť rozsah aktívneho zápalu a chronických zmien. Priamo preukázaná diseminovaná infekcia a pravdepodobné postihnutie obličkového parenchýmu majú v diagnostickom závere odlišné miesto. [1]</p>
<h2>Prečo sa po vzostupe diurézy nepodarilo ukončiť dialýzu</h2>
<p>Pred antituberkulotickou liečbou bola denná diuréza menšia ako 500 ml. Po jej začatí stúpla približne na 3 l denne. Pacient spontánne vymočil až 2,5 l a nefrostómiou odtekalo približne 500 ml. Podiel moču, ktorý sa dostal do mechúra, viedol ošetrujúci tím k úvahe, že s ústupom zápalu sa zlepšila aj priechodnosť močovodov. Pri pokuse o uzavretie nefrostómie však moč výrazne presakoval popri katétri. Drenáž preto ponechali. [1]</p>
<p>Z časovej následnosti možno usudzovať na čiastočne reverzibilnú zápalovú zložku obštrukcie. Nevieme, ako sa zmenila funkcia každej obličky osobitne, ani koľko moču odtekalo z pravej obličky do mechúra popri zavedenej nefrostómii. Spontánna mikcia nedokazuje voľnú priechodnosť oboch močovodov. Priebeh po dočasnom uzavretí drenáže ukazuje, prečo by bolo predčasné pokladať obštrukciu za vyriešenú. [1]</p>
<p>Druhým omylom by bolo usudzovať z dennej diurézy na dostatočné vylučovanie dusíkatých látok. Na výpočet klírensu potrebujeme okrem objemu moču aj koncentráciu príslušnej látky v moči a v plazme a presný čas zberu. Pri súčasnej mikcii a drenáži nefrostómiou by v zbere museli byť zastúpené obe cesty. Z publikovaných objemov nemožno spätne vypočítať reziduálnu funkciu obličiek. Klinický výsledok je jednoznačný. Ani po ústupe systémových prejavov sa u pacienta funkcia obličiek neupravila natoľko, aby mohol zostať bez dialýzy. [1]</p>
<h2>Aký význam má päťročný odstup</h2>
<p>Systematický prehľad 271 publikovaných kazuistík zahŕňal 307 pacientov. Čas od poslednej instilácie po prejavy infekcie sa líšil podľa postihnutého orgánu. Pri granulomatóznej hepatitíde aj pri pľúcnom postihnutí bol medián jeden týždeň. Pri cievnych komplikáciách dosiahol 52 týždňov, pri postihnutí kostí a kĺbov 68 týždňov. Päťročný odstup pri diseminovanom ochorení s postihnutím pečene je teda nezvyčajný aj v súbore publikovaných komplikácií. Z prehľadu kazuistík nemožno vypočítať pravdepodobnosť ochorenia u všetkých liečených. [2]</p>
<p>Odlišnú otázku si položili autori metaanalýzy, ktorí k údajom z literatúry pripojili skúsenosť vlastného pracoviska. Súhrnný odhad výskytu infekcie po intravezikálnej imunoterapii bol 2 % s 95 % intervalom spoľahlivosti od 1 do 2 %. Diseminované ochorenie zaznamenali v súhrne u 61 % prípadov infekcie, s 95 % intervalom spoľahlivosti od 45 do 77 %. Pri druhom odhade sú menovateľom pacienti s rozpoznanou infekciou. Nemožno ho preniesť na celú populáciu pacientov liečených instiláciami. Ani jeden odhad nevyjadruje riziko trvalej závislosti od hemodialýzy. [3]</p>
<p>Do diferenciálnej diagnostiky patrí aj poškodenie obličiek sprostredkované imunitnou reakciou. V staršej kazuistike sa pokles funkcie obličiek po prerušení instilácií zastavil a po ich obnovení pokračoval. Autori uvažovali o opakovanom imunologicky podmienenom poškodení. Zhodná expozícia teda môže viesť k odlišným pracovným diagnózam. U pacienta s mikrobiologicky preukázanou disemináciou nemožno prevziať výklad ani liečbu z prípadu predpokladanej hypersenzitívnej reakcie. [1, 4]</p>
<h2>Čo má zostať v nefrologickej anamnéze</h2>
<p>Údaj o prekonanom karcinóme močového mechúra má pri neobjasnenej obštrukcii malú výpovednú hodnotu, ak chýba spôsob liečby. Pre ďalšie rozhodovanie je užitočné poznať aj druh intravezikálneho prípravku, dátum poslednej instilácie, vývoj kreatinínu a čas, keď sa prvý raz zobrazila dilatácia dutého systému. Pri súčasnom systémovom zápale môže práve táto časová os spojiť nálezy, ktoré by sa inak vyšetrovali oddelene. [1, 2]</p>
<p>V opísanom prípade sa podarilo zvládnuť život ohrozujúce ochorenie a pacienta prepustiť domov. Pretrvávala potreba drenáže aj pravidelnej hemodialýzy. Či by skoršie rozpoznanie infekcie zmenilo výslednú funkciu obličiek, z tejto kazuistiky nevieme. Vieme však pomenovať tri výsledky liečby, ktoré sa u toho istého pacienta vyvíjali rozdielne. Ustúpili systémové prejavy, obnovila sa výrazná diuréza a glomerulová filtrácia zostala nedostatočná. [1]</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><small><em>Kanako Nagaoka, Hiroshi Kuji. Irreversible kidney failure due to delayed miliary tuberculosis after intravesical BCG therapy for bladder cancer. CEN Case Rep. 2026;16(1):3. <a href="https://doi.org/10.1007/s13730-026-01204-4" target="_blank" rel="noopener noreferrer">DOI 10.1007/s13730-026-01204-4</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43142519/" target="_blank" rel="noopener noreferrer">PubMed 43142519</a> · <a href="https://link.springer.com/article/10.1007/s13730-026-01204-4" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Paolo Cabas, Michele Rizzo, Mauro Giuffrè, Roberta Maria Antonello, Carlo Trombetta, Roberto Luzzati, Giovanni Liguori, Stefano Di Bella. BCG infection (BCGitis) following intravesical instillation for bladder cancer and time interval between treatment and presentation: A systematic review. Urol Oncol. 2021;39(2):85-92. <a href="https://doi.org/10.1016/j.urolonc.2020.11.037" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.urolonc.2020.11.037</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33308969/" target="_blank" rel="noopener noreferrer">PubMed 33308969</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S1078143920306244" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Alberto Artiles Medina, José D Subiela, Ana Tagalos Muñoz, Marta Tato Díez, César Mínguez Ojeda, David López Curtis, Álvaro Sánchez González, Jennifer Brasero Burgos, Alejandra Serna-Céspedes, Victoria Gómez Dos Santos, Miguel Á Jiménez Cidre, Francisco J Burgos Revilla. Clinical outcomes of BCG infections in patients undergoing intravesical immunotherapy for non-muscle-invasive bladder cancer: a systematic review and meta-analysis. Minerva Urol Nephrol. 2025;77(1):13-24. <a href="https://doi.org/10.23736/S2724-6051.24.05910-X" target="_blank" rel="noopener noreferrer">DOI 10.23736/S2724-6051.24.05910-X</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40183179/" target="_blank" rel="noopener noreferrer">PubMed 40183179</a> · <a href="https://www.minervamedica.it/index2.php?show=R19Y2025N01A0013" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Azharuddin Mohammed, Zubair Arastu. Emerging concepts and spectrum of renal injury following Intravesical BCG for non-muscle invasive bladder cancer. BMC Urol. 2017;17(1):114. <a href="https://doi.org/10.1186/s12894-017-0304-5" target="_blank" rel="noopener noreferrer">DOI 10.1186/s12894-017-0304-5</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/29212486/" target="_blank" rel="noopener noreferrer">PubMed 29212486</a> · <a href="https://bmcurol.biomedcentral.com/articles/10.1186/s12894-017-0304-5" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_oblickove-zlyhanie-po-intravezikalnej-liecbe-bcg_article',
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
