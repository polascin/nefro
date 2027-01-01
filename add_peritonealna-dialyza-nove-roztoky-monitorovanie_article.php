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
    'title' => 'Nové roztoky, prenosné systémy a sledovanie peritoneálnej dialýzy na diaľku',
    'slug' => 'peritonealna-dialyza-nove-roztoky-monitorovanie',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Niektoré roztoky a sledovanie peritoneálnej dialýzy na diaľku už posúdili randomizované štúdie. Pri nositeľných systémoch treba overiť aj spoľahlivosť v domácich podmienkach.',
    'content' => <<<'HTML'
<p>Ak sa pri automatizovanej peritoneálnej dialýze opakovane zníži nočná ultrafiltrácia, lekár potrebuje vedieť, či pacient absolvoval celú predpísanú liečbu. Zaujíma ho, koľko roztoku prístroj napustil, koľko vypustil, ako dlho trvali jednotlivé výmeny a či ich neprerušovali opakované ťažkosti s vypúšťaním. Ak má tieto údaje k dispozícii už ráno, môže začať hľadať príčinu skôr, ako pacient príde na plánovanú kontrolu.</p>
<p>K rovnakému klinickému problému možno pristúpiť aj z inej strany. Pri určitej charakteristike peritoneálneho transportu sa dá zmeniť zloženie roztoku alebo dĺžka výmeny. Prenos údajov pomáha rozpoznať problém, kým zmenou predpisu sa ho pokúšame ovplyvniť. Práve tento rozdiel je užitočný pri čítaní prehľadu Tiantian Ma a spolupracovníkov o nových technológiách v peritoneálnej dialýze. [1]</p>
<figure><img src="img/peritonealna-dialyza-nove-roztoky-monitorovanie.webp" width="1600" height="1000" alt="Vak s dialyzačným roztokom a prístroj na automatizovanú peritoneálnu dialýzu pri posteli." loading="lazy"></figure>
<h2>Od roztoku po rozhodnutie pri lôžku</h2>
<p>Autori rozoberajú nové dialyzačné roztoky, možnosti ovplyvnenia poškodenia peritonea, regeneráciu dialyzátu pomocou sorbentov, prípravu roztoku priamo na mieste liečby aj sledovanie pacienta na diaľku. Osobitne sa venujú technológiám, ktoré by mohli rozpoznať komplikáciu už počas výmeny. Dostupný abstrakt neuvádza systematický spôsob výberu prác ani súhrnné odhady účinku. Ide o odborný prehľad vývoja v jednotlivých oblastiach. [1]</p>
<p>Pre posúdenie klinického prínosu má každá z nich iný rozhodujúci ukazovateľ. Pri roztoku môžeme merať objem ultrafiltrácie alebo rýchlosť úbytku reziduálnej funkcie obličiek. Pri vzdialenom monitorovaní nás zaujíma, či skoršie zistenie odchýlky zmenilo liečbu a predišlo komplikácii. Pri prenosnom systéme musí k účinnosti pribudnúť aj údaj o tom, ako dlho ho pacient dokáže bezpečne používať doma a pri bežnej činnosti.</p>
<h2>Dve otázky pri hodnotení roztokov</h2>
<p>Systematický prehľad skupiny Cochrane zahŕňal 42 štúdií s 3 262 účastníkmi. V 29 štúdiách porovnávali roztoky s neutrálnym pH a nízkym obsahom produktov degradácie glukózy s konvenčnými roztokmi. Ďalších 13 prác sa týkalo ikodextrínu. Zlúčením oboch porovnaní pod spoločný pojem novšie roztoky by sa stratil rozdiel medzi ich najlepšie doloženými účinkami. [2]</p>
<p>Pri roztokoch s neutrálnym pH a menším obsahom produktov degradácie glukózy sa lepšie zachovala reziduálna funkcia obličiek a objem moču. Odhad pre reziduálnu funkciu vychádzal z 15 štúdií s 835 účastníkmi. Štandardizovaný priemerný rozdiel bol 0,19 s 95 % intervalom spoľahlivosti od 0,05 do 0,33. Ide o vyjadrenie rozdielu v jednotkách smerodajnej odchýlky. Číslo preto nemožno priamo dosadiť do výpočtu klírensu konkrétneho pacienta. [2]</p>
<p>Pri ikodextríne sa presvedčivejší účinok týkal odstraňovania tekutín. V štyroch štúdiách so 102 účastníkmi bola priemerná ultrafiltrácia vyššia o 448,54 ml denne s 95 % intervalom spoľahlivosti od 289,28 do 607,80 ml. V dvoch štúdiách so 100 účastníkmi bol pomer rizík nezvládnutého prevodnenia 0,30 s intervalom od 0,15 do 0,59. Istotu dôkazov autori hodnotili ako strednú. Pri výskyte peritonitídy, zotrvaní na metóde a prežívaní pacientov zostal účinok neistý. [2]</p>
<p>V praxi sa teda pri klesajúcej diuréze a pri nedostatočnej ultrafiltrácii počas dlhej výmeny môžeme opierať o rôzne časti toho istého prehľadu. Meranie diurézy a meranie peritoneálnej ultrafiltrácie sa dopĺňajú aj pri hodnotení odpovede. Ak sa jedno zlepší a druhé zhorší, samotný údaj z prístroja nemusí vystihnúť zmenu celkovej bilancie tekutín.</p>
<h2>Čo zahŕňalo monitorovanie na diaľku v Mexiku</h2>
<p>Ramón Paniagua a spolupracovníci pridelili náhodne celé pracoviská k jednému z dvoch spôsobov starostlivosti. V desiatich nemocniciach sledovali 403 pacientov začínajúcich automatizovanú peritoneálnu dialýzu aj na diaľku. V jedenástich nemocniciach absolvovalo 398 pacientov konvenčnú automatizovanú liečbu. Medián sledovania bol 9,5 mesiaca. [3]</p>
<p>Lekári a sestry absolvovali školenie. Denne mali hodnotiť čas pripojenia, trvanie liečby, objemy výmen a ďalšie údaje o priebehu dialýzy. Pacienti zadávali aj hmotnosť a tlak krvi. Súčasťou postupu boli vopred dohodnuté pravidlá na nastavenie upozornení a možnosť kontaktovať pacienta. Klinické výsledky sa preto vzťahujú na starostlivosť pracovísk, ktoré sledovanie začlenili do každodennej práce. [3]</p>
<p>Pri prvom kombinovanom ukazovateli, ktorý zahŕňal úmrtie, nežiaduce udalosti a hospitalizácie bez ohľadu na príčinu, sa čas do prvej udalosti medzi skupinami významne nelíšil. Pri druhom ukazovateli, zameranom na kardiovaskulárnu mortalitu a komplikácie či hospitalizácie súvisiace s kardiovaskulárnym ochorením, prevodnením alebo nedostatočnou účinnosťou dialýzy, nastala prvá udalosť pri vzdialenom sledovaní neskôr. [3]</p>
<p>V skupine s bežnou starostlivosťou zomrelo 55 z 398 pacientov, pri sledovaní na diaľku 33 zo 403. Mortalita zo všetkých príčin bola jednou zo samostatne hodnotených zložiek. Pri interpretácii treba zachovať aj výsledok prvého kombinovaného ukazovateľa. Pracoviská sa líšili vo východiskových charakteristikách pacientov, štúdia bola otvorená a jednotkou randomizácie bola nemocnica. Počet nezávisle pridelených jednotiek bol teda podstatne menší než počet pacientov. [3]</p>
<h2>Čo môže zostať za celkovým počtom príhod</h2>
<p>V mexickej štúdii sa pri bežnej automatizovanej dialýze zaznamenalo 33 mechanických príhod a pri vzdialenom sledovaní 62. Pomer mier výskytu pri bežnej liečbe oproti vzdialenému sledovaniu bol 0,42 s 95 % intervalom spoľahlivosti od 0,18 do 0,98. Údaje počítajú príhody. Ten istý pacient ich mohol mať viac. [3]</p>
<p>Vyšší počet zachytených mechanických problémov pri podrobnejšom sledovaní môže znamenať častejšie rozpoznanie poruchy, ktorá by inak nebola zaznamenaná. Bez ďalšieho rozlíšenia však nemožno vylúčiť ani rozdiel v ich skutočnom výskyte. Zmysel má preto posudzovať oddelene počet hlásení, počet potvrdených porúch, ich následky pre priebeh výmeny a potrebu osobnej návštevy.</p>
<p>Pri hospitalizáciách spojených s prevodnením alebo nedostatočnou účinnosťou dialýzy bol smer rozdielu opačný. V skupine s bežnou liečbou ich zaznamenali 19 a pri monitorovaní na diaľku 7. Pomer mier výskytu bol 3,24 s 95 % intervalom spoľahlivosti od 1,24 do 7,53. Rozdiel je zlučiteľný s možnosťou skoršej úpravy liečby. Koľkým jednotlivým hospitalizáciám sa podarilo predísť práve vďaka predchádzajúcemu upozorneniu prístroja, z tabuľky udalostí nezistíme. [3]</p>
<h2>Čo by muselo zvládnuť meranie v reálnom čase</h2>
<p>Pri prenose údajov z prístroja sa lekár dozvie, ako prebehla výmena. Pri pokuse diagnostikovať začínajúcu komplikáciu už počas liečby musí byť preukázaná aj spoľahlivosť konkrétneho merania. Záleží na tom, s akým referenčným vyšetrením sa porovnávalo, koľko komplikácií uniklo pozornosti a koľko upozornení viedlo k vyšetreniu bez potvrdenia nálezu. Výsledok mexickej štúdie tieto vlastnosti nových snímačov neoveroval. [1, 3]</p>
<p>Odlišný problém riešia sorbenty určené na regeneráciu použitého dialyzátu a systémy na prípravu čerstvého roztoku v mieste liečby. Pri regenerácii treba posúdiť, ktoré látky sa počas celej doby používania spoľahlivo odstraňujú. Pri miestnej príprave je rozhodujúca reprodukovateľnosť zloženia a mikrobiologická bezpečnosť každej pripravenej dávky. Zo samotnej možnosti obmedziť prepravu hotových vakov sa ešte nedá vyvodiť, že pacient bude mať doma menej práce. [1]</p>
<h2>Ktorý údaj zmení predpis</h2>
<p>Odporúčania Medzinárodnej spoločnosti pre peritoneálnu dialýzu zdôrazňujú dohodu o cieľoch liečby s pacientom. Aj pri technicky podrobnom zázname potrebujeme poznať jeho ťažkosti, kvalitu spánku, vývoj diurézy a vplyv liečby na bežný deň. [4, 5]</p>
<p>Pri zavádzaní vzdialeného sledovania má preto význam určiť, kto si ráno všimne pokles ultrafiltrácie, kto zistí, či sa pacientovi zhoršilo dýchanie alebo zmenila hmotnosť, a kto následne posúdi účinok úpravy predpisu. V tejto postupnosti sa dá aj spätne zistiť, kedy skoršia informácia skutočne pomohla.</p>
<h2>Literatúra a ďalšie zdroje</h2>
<ol>
<li><small><em>Tiantian Ma, Huiping Zhao, Wen Tang, Shuang Gao, Yumeng Qiao, Jie Dong. Advances in the Technology of Peritoneal Dialysis. Kidney International. 2026, publikované online. <a href="https://doi.org/10.1016/j.kint.2026.12.017" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2026.12.017</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43254262/" target="_blank" rel="noopener noreferrer">PubMed 43254262</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253826011415" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Htay Htay, David W Johnson, Kathryn J Wiggins, Sunil V Badve, Jonathan C Craig, Giovanni Fm Strippoli, Yeoungjee Cho. Biocompatible dialysis fluids for peritoneal dialysis. Cochrane Database of Systematic Reviews. 2018, 10 (10), CD007554. <a href="https://doi.org/10.1002/14651858.CD007554.pub3" target="_blank" rel="noopener noreferrer">DOI 10.1002/14651858.CD007554.pub3</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30362116/" target="_blank" rel="noopener noreferrer">PubMed 30362116</a> · <a href="https://doi.wiley.com/10.1002/14651858.CD007554.pub3" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Ramón Paniagua, Alfonso Ramos, Marcela Ávila, María-de-Jesús Ventura, Armando Nevarez-Sida, Abdul Rashid Qureshi, Bengt Lindholm, Mexican Nephrology Collaborative Study Group. Remote monitoring of automated peritoneal dialysis reduces mortality, adverse events and hospitalizations: a cluster-randomized controlled trial. Nephrology Dialysis Transplantation. 2025, 40 (3), 588 až 597. <a href="https://doi.org/10.1093/ndt/gfae188" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfae188</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39165115/" target="_blank" rel="noopener noreferrer">PubMed 39165115</a> · <a href="https://academic.oup.com/ndt/article/40/3/588/7737781" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Edwina A Brown, Peter G Blake, Neil Boudville, Simon Davies, Javier de Arteaga, Jie Dong, Fred Finkelstein, Marjorie Foo, Helen Hurst, David W Johnson, Mark Johnson, Adrian Liew, Thyago Moraes, Jeff Perl, Rukshana Shroff, Isaac Teitelbaum, Angela Yee-Moon Wang, Bradley Warady. International Society for Peritoneal Dialysis practice recommendations: Prescribing high-quality goal-directed peritoneal dialysis. Peritoneal Dialysis International. 2020, 40 (3), 244 až 253. <a href="https://doi.org/10.1177/0896860819895364" target="_blank" rel="noopener noreferrer">DOI 10.1177/0896860819895364</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32063219/" target="_blank" rel="noopener noreferrer">PubMed 32063219</a> · <a href="https://journals.sagepub.com/doi/10.1177/0896860819895364" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Isaac Teitelbaum, Joel Glickman, Alicia Neu, Joanna Neumann, Matthew B Rivara, Jenny Shen, Eric Wallace, Suzanne Watnick, Rajnish Mehrotra. KDOQI US Commentary on the 2020 ISPD Practice Recommendations for Prescribing High-Quality Goal-Directed Peritoneal Dialysis. American Journal of Kidney Diseases. 2021, 77 (2), 157 až 171. <a href="https://doi.org/10.1053/j.ajkd.2020.09.010" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2020.09.010</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33341315/" target="_blank" rel="noopener noreferrer">PubMed 33341315</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638620310738" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$suppressNewsletter = true;
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'suppress_newsletter' => $suppressNewsletter,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_peritonealna-dialyza-nove-roztoky-monitorovanie_article',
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
