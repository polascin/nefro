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
    'title' => 'Kreatín, kreatinín a meraná glomerulová filtrácia',
    'slug' => 'kreatin-kreatinin-a-merana-filtracia',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Po začatí užívania kreatínu môže stúpnuť sérový kreatinín. Kedy je pokles vypočítanej filtrácie dôsledkom použitej rovnice a čo o funkcii obličiek hovoria priame merania?',
    'content' => <<<'HTML'
<p>V laboratórnom náleze stúpol sérový kreatinín a súčasne klesla odhadovaná glomerulová filtrácia. Na prvý pohľad sa zdá, že dva výsledky potvrdzujú zhoršenie funkcie obličiek. Ak však laboratórium vypočítalo filtráciu z tej istej koncentrácie kreatinínu, druhý údaj je matematickým dôsledkom prvého. Pri užívaní kreatínu má tento rozdiel celkom praktické dôsledky. [1, 2]</p>
<figure><img src="img/kreatin-kreatinin-a-merana-filtracia.webp" alt="Odmerka s bielym kreatínovým práškom pri pohári vody, v pozadí činka" width="1600" height="1000" loading="lazy"></figure>
<p>V komentári o účinkoch kreatínu sa Christopher Labos venuje najmä tomu, pri akej fyzickej aktivite možno očakávať zlepšenie výkonu. Z nefrologického hľadiska je zaujímavé, ako rozdielne vieme odpovedať na dve otázky. Pomerne dobre vieme odhadnúť, o koľko sa v skúmaných skupinách priemerne zvýšila koncentrácia kreatinínu. Podstatne menej údajov máme o dlhodobom vývoji glomerulovej filtrácie meranej nezávisle od kreatinínu. [2, 3, 4]</p>
<h2>Na čo sa kreatín užíva</h2>
<p>Vo svale sa časť kreatínu nachádza vo forme fosfokreatínu. Pri krátkodobej intenzívnej záťaži slúži fosfokreatín ako zdroj fosfátovej skupiny na rýchlu obnovu adenozíntrifosfátu. Keď sa hovorí o účinnosti kreatínu, treba preto vedieť, akú záťaž účastníci vykonávali a čo presne sa po tréningu meralo. [4, 6]</p>
<p>Kazeminasab a spolupracovníci v systematickom prehľade a metaanalýze zistili priaznivý účinok najmä pri hodnotení sily v drepe a pri tlaku v ľahu alebo v sede pred hrudníkom. Pri sile stisku ruky ani pri tlaku nohami na stroji sa v súhrnnej analýze zlepšenie nepreukázalo. Výsledky sa líšili aj podľa veku a zastúpenia mužov a žien v štúdiách. [4]</p>
<p>Pre nefrológa, ktorý sa zaoberá úbytkom svalovej sily pri chronickej chorobe obličiek (CKD, z anglického chronic kidney disease), je podstatné, že zlepšenie výkonu pri konkrétnom cviku nemožno automaticky preniesť na inú funkciu. Ak ako ukazovateľ zvolíme silu stisku ruky, potrebujeme údaje práve o nej. Ešte iným výsledkom by bola zmena schopnosti pacienta samostatne vstať, prejsť určitú vzdialenosť alebo zvládnuť bežné denné činnosti. [4]</p>
<h2>Prečo sa pri zmene tvorby kreatinínu mení aj odhad filtrácie</h2>
<p>Kreatín a kreatinín sa v rozhovore ľahko zamenia. Kreatín pacient užíva ako doplnok výživy. Kreatinín vzniká premenou kreatínu a fosfokreatínu a jeho koncentráciu v sére používame na odhad glomerulovej filtrácie. V ustálenom stave sa v tejto koncentrácii odráža množstvo kreatinínu, ktoré sa tvorí, aj schopnosť organizmu ho vylúčiť. [1, 2, 3]</p>
<p>Rovnica na výpočet odhadovanej glomerulovej filtrácie (eGFR, z anglického estimated glomerular filtration rate) nedostáva informáciu o tom, že človek pred niekoľkými týždňami začal užívať kreatín. Ak sa pri rovnakom veku a pohlaví zvýši koncentrácia kreatinínu, výpočet založený na kreatiníne poskytne nižší odhad. Samotná rovnica nedokáže rozlíšiť zvýšenú tvorbu kreatinínu od jeho zníženého vylučovania. [1, 2]</p>
<p>Pri silovom tréningu sa môže súčasne meniť svalová hmota aj zloženie stravy. V odporúčaniach iniciatívy Kidney Disease: Improving Global Outcomes (KDIGO) z roku 2024 sa medzi okolnosťami, ktoré ovplyvňujú sérový kreatinín nezávisle od filtrácie, uvádzajú aj strava s vysokým obsahom bielkovín a užívanie kreatínu. V anamnéze sa oplatí zachytiť každú z týchto okolností osobitne. [1]</p>
<p>Z toho vyplýva aj opačná výhrada. Keďže kreatín môže vysvetliť vzostup kreatinínu, ľahko mu pripíšeme celý rozdiel oproti predchádzajúcemu odberu. Zmena tvorby kreatinínu a skutočný pokles filtrácie však môžu nastať súčasne. O ich vzájomnom podiele nerozhodne ani presná znalosť dávky doplnku. [1, 2, 3]</p>
<h2>Čo ukázali štúdie s rôznymi spôsobmi hodnotenia obličiek</h2>
<p>Do širšej metaanalýzy, ktorú publikovali de Souza Almeida a spolupracovníci, zaradili 26 štúdií s 1 036 účastníkmi. Zahŕňala zdravých ľudí aj pacientov s CKD. Pri užívaní kreatínu bola priemerná koncentrácia kreatinínu v sére vyššia o 0,14 mg/dl s 95 % intervalom spoľahlivosti od 0,05 do 0,22 mg/dl. Medzi štúdiami boli výrazné rozdiely. Odpočítavať od každého výsledku túto priemernú hodnotu by preto bolo nesprávne. [2]</p>
<p>Keď autori hodnotili filtráciu metódami založenými na kreatiníne, vyšla v skupinách s kreatínom priemerne nižšia o 10,75 ml/min. Pri použití klírensu komplexu chrómu s kyselinou etyléndiamíntetraoctovou (Cr-EDTA) bol odhad rozdielu naopak kladný, 5,89 ml/min, s 95 % intervalom spoľahlivosti od mínus 0,30 do 12,08 ml/min. Interval zahŕňal nulu. Priaznivý účinok kreatínu na filtráciu sa tým nepreukázal. [2]</p>
<p>Výsledky podľa jednotlivých metód navyše nemusia predstavovať dve súbežné merania u tých istých ľudí. Rozdiely medzi súbormi preto nemožno použiť na výpočet chyby rovnice u jednotlivca. Autori považujú zmenu metabolizmu kreatinínu za pravdepodobné vysvetlenie nálezov. V súhrnnej analýze sa nepreukázal ani významný rozdiel v albuminúrii či proteinúrii. [2]</p>
<h2>Koľko dôkazov zostane po vylúčení odhadov z kreatinínu</h2>
<p>Raihan a Supriyanta sa v ďalšom prehľade zamerali na zdravých, fyzicky aktívnych dospelých vo veku od 18 do 45 rokov. Zaujímalo ich užívanie kreatínmonohydrátu a osobitne to, v koľkých prácach sa filtrácia hodnotila bez použitia kreatinínu. Do prehľadu zaradili 12 randomizovaných štúdií. Z 356 randomizovaných účastníkov vstúpilo do analýz 325. [3]</p>
<p>K analýze sérového kreatinínu prispelo osem štúdií. Priemerný rozdiel dosiahol 12,10 µmol/l s 95 % intervalom spoľahlivosti od 8,42 do 15,79 µmol/l. Pri čítaní oboch metaanalýz si treba všimnúť rozdielne jednotky. Autori druhého prehľadu uvádzajú po prepočte približne 0,14 mg/dl. Zhoda priemerov ešte neznamená dve nezávislé potvrdenia výsledku, keďže výbery pôvodných štúdií sa môžu prekrývať. [2, 3]</p>
<p>Pri filtrácii našli štyri porovnania založené na kreatiníne a iba jedno s meraním klírensu Cr-EDTA označeného rádioizotopom chrómu 51. Autori sa rozhodli spoločný odhad z takto rozdielnych metód klinicky neinterpretovať. Ak skúmaná látka mení koncentráciu markera, výsledok vypočítaný z tohto markera má pri posudzovaní bezpečnosti inú výpovednú hodnotu ako klírens podanej látky. [3]</p>
<p>Aj tento prehľad má závažné obmedzenia. Zo 46 vyhľadávaných správ sa autorom nepodarilo získať 32. Rozdelenie výsledkov podľa spôsobu merania filtrácie urobili dodatočne a v jedinej dostupnej štúdii s nezávislým meraním bol úbytok účastníkov 43 %. Istotu dôkazov hodnotili ako nízku až veľmi nízku. Tvrdenie o jedinej štúdii sa teda vzťahuje na práce, ktoré získali a ktoré spĺňali ich kritériá. [3]</p>
<h2>Ako vyzeralo meranie klírensu v pôvodnej práci</h2>
<p>Lugaresiová a spolupracovníci skúmali zdravých ľudí, ktorí silovo trénovali a denne prijímali aspoň 1,2 g bielkovín na kilogram telesnej hmotnosti. V dvojito zaslepenej randomizovanej štúdii porovnávali kreatín s placebom. V skupine s kreatínom podávali prvých päť dní 20 g denne a potom 5 g denne. Celé sledovanie trvalo 12 týždňov. Tieto dávky opisujú skúšobný protokol. [5]</p>
<p>Klírens rádioaktívne označeného komplexu merali na začiatku a na konci štúdie. V skupine s kreatínom sa priemerná hodnota zmenila zo 101,42 na 108,78 ml/min/1,73 m², v skupine s placebom zo 103,29 na 106,68 ml/min/1,73 m². Pri porovnaní vývoja v čase medzi skupinami bol výsledok štatisticky nevýznamný (p = 0,64). [5]</p>
<p>Samostatný pohľad na prvú dvojicu hodnôt by mohol vyvolať dojem, že sa pri kreatíne filtrácia zlepšila. Priemer však stúpol aj v kontrolnej skupine. A hoci sa rozdiel vo vývoji nepreukázal, krátke sledovanie zdravých ľudí s dobrou východiskovou filtráciou má obmedzenú výpovednú hodnotu pre pacienta s pokročilou CKD, ktorý chce doplnok užívať roky. [3, 5]</p>
<h2>Prečo nestačí uviesť, že sa filtrácia nezmenila</h2>
<p>Pri čítaní práce o bezpečnosti kreatínu sa oplatí začať v časti venovanej metódam. Pod rovnakým názvom výsledku môže byť uvedený výpočet zo sérového kreatinínu, klírens vlastného kreatinínu zo zbieraného moču alebo klírens látky podanej na účely vyšetrenia. Ak autori uvádzajú iba skratku pre glomerulovú filtráciu, bez ďalšieho opisu nevieme, do akej miery závisel výsledok od metabolizmu kreatínu. [1, 2, 3, 5]</p>
<p>Ďalšou otázkou je, aký veľký pokles by štúdia vôbec dokázala zachytiť. Pri malom súbore môžu byť priemery v oboch skupinách blízke a pritom zostáva odhad rozdielu nepresný. Výsledok testu štatistickej významnosti sám osebe neudáva hornú hranicu možného poškodenia. Ak chceme vylúčiť klinicky dôležitý pokles, musíme najprv pomenovať jeho veľkosť a potom posúdiť, či ju interval spoľahlivosti ešte pripúšťa. [2, 3, 5]</p>
<p>Napokon záleží aj na tom, kto sa dostavil na záverečné meranie. Pri veľkom úbytku účastníkov nevieme bez podrobností o dôvodoch ich odchodu posúdiť, či by výsledky chýbajúcich ľudí boli podobné. Zvlášť pri otázke bezpečnosti je rozdiel medzi tým, že účastník nemal čas prísť na vyšetrenie, a tým, že prestal prípravok užívať pre ťažkosti. Tieto príklady ilustrujú zdroj neistoty, skutočné dôvody odchodu z nich nevyvodzujeme. [3]</p>
<h2>Čo vyšetrovať pri neočakávanom vzostupe kreatinínu</h2>
<p>Najviac pomôže časová postupnosť. Kedy bol posledný odber pred začatím užívania kreatínu, ako sa odvtedy zmenili tréning, strava a lieky a či sa súčasne objavilo akútne ochorenie alebo zmena množstva moču. Pri rýchlom vzostupe kreatinínu treba posúdiť možnosť akútneho poškodenia obličiek. V takejto situácii sa nemožno uspokojiť s vysvetlením, že pacient športuje. [1]</p>
<p>Pri stabilnom stave má význam porovnanie s predchádzajúcimi výsledkami, vyšetrenie moču a kvantifikácia albuminúrie. Aj pri pomere albumínu ku kreatinínu v moči záleží na menovateli. Pri vyššom vylučovaní kreatinínu močom môže byť pomer pri rovnakom vylučovaní albumínu nižší. Tento jav treba zohľadniť najmä vtedy, ak sa výsledok nezhoduje s ostatnými nálezmi. [1]</p>
<p>Ak je odhad z kreatinínu málo spoľahlivý a od hodnoty filtrácie závisí klinické rozhodnutie, KDIGO odporúča kombinovaný odhad z kreatinínu a cystatínu C. Pri interpretácii pomáha poznať aj samostatný odhad z cystatínu C. Výrazný rozdiel medzi odhadmi je dôvodom hľadať okolnosti ovplyvňujúce každý marker. Ani cystatín C nie je úplne nezávislý od mimobličkových vplyvov. [1]</p>
<p>Keď by presnejšia hodnota zmenila liečbu a neistota pretrváva, prichádza do úvahy meranie glomerulovej filtrácie pomocou klírensu exogénneho filtračného markera. Zber moču na stanovenie klírensu vlastného kreatinínu túto požiadavku nezávislosti od kreatinínu nespĺňa. [1]</p>
<p>V závere vyšetrenia je užitočné povedať, na čom sa posúdenie funkcie obličiek zakladá. Ak sa zmenil iba kreatinín a odhad z neho, máme zatiaľ jeden signál, ktorý treba vysvetliť. Ak sa súčasne mení aj nezávislý ukazovateľ filtrácie alebo pribudla albuminúria, priemerný výsledok štúdií u zdravých športujúcich ľudí už na vysvetlenie nálezu nestačí. [1, 2, 3, 5]</p>
<h2>Literatúra</h2>
<p><small><em>1. Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group. KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney Int. 2024;105(4S):S117-S314. <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://kdigo.org/wp-content/uploads/2024/03/KDIGO-2024-CKD-Guideline.pdf" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>2. de Souza Almeida A, da Silva LOD, Takahasi BNA, Terada BD, Gonçalves FGA, Porto BC, da Silva Sardenberg RA, Passerotti CC, Maia RS, Samaan F, Thoman M, Molina WR, Shiomi da Cruz JA. Impact of creatine supplementation on kidney health: a systematic review and meta-analysis. Int Urol Nephrol. 2026;58(12):5423-5434. <a href="https://doi.org/10.1007/s11255-026-05287-x" target="_blank" rel="noopener noreferrer">DOI 10.1007/s11255-026-05287-x</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42507286/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://link.springer.com/article/10.1007/s11255-026-05287-x" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>3. Raihan FA, Supriyanta A. Creatine supplementation and kidney function in healthy, physically active adults: a systematic review and meta-analysis and the evidence gap in directly measured glomerular filtration. Int Urol Nephrol. 2026. Online. <a href="https://doi.org/10.1007/s11255-026-05495-5" target="_blank" rel="noopener noreferrer">DOI 10.1007/s11255-026-05495-5</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43050022/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://link.springer.com/article/10.1007/s11255-026-05495-5" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>4. Kazeminasab F, Kerchi AB, Sharafifard F, Zarreh M, Forbes SC, Camera DM, Lanhers C, Wong A, Nordvall M, Bagheri R, Dutheil F. The Effects of Creatine Supplementation on Upper- and Lower-Body Strength and Power: A Systematic Review and Meta-Analysis. Nutrients. 2025;17(17):2748. <a href="https://doi.org/10.3390/nu17172748" target="_blank" rel="noopener noreferrer">DOI 10.3390/nu17172748</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40944139/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.mdpi.com/2072-6643/17/17/2748" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>5. Lugaresi R, Leme M, de Salles Painelli V, Murai IH, Roschel H, Sapienza MT, Lancha Junior AH, Gualano B. Does long-term creatine supplementation impair kidney function in resistance-trained individuals consuming a high-protein diet? J Int Soc Sports Nutr. 2013;10(1):26. <a href="https://doi.org/10.1186/1550-2783-10-26" target="_blank" rel="noopener noreferrer">DOI 10.1186/1550-2783-10-26</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/23680457/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.tandfonline.com/doi/full/10.1186/1550-2783-10-26" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>6. Christopher Labos. <a href="https://www.medscape.com/viewarticle/creatine-legal-effective-and-maybe-not-you-2026a1001a9n" target="_blank" rel="noopener noreferrer">Creatine Is Legal, Effective, and Maybe Not for You</a>. Medscape. 2026.</em></small></p>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_kreatin-kreatinin-a-merana-filtracia_article',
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
