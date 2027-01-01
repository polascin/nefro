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
    'title' => 'Albuminúria pred prepustením z nemocnice a jej potvrdenie v ambulancii',
    'slug' => 'albuminuria-pred-prepustenim-z-nemocnice',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'V troch nemocniciach zistili albuminúriu pred prepustením u 43 zo 159 rizikových pacientov. Na kontrolu prišlo 34 z nich. U polovice opakovane vyšetrených nález pretrvával.',
    'content' => <<<'HTML'
<p>Čo má byť v prepúšťacej správe, keď sa u pacienta bez známej choroby obličiek tesne pred odchodom z nemocnice zistí albuminúria? Ak nález rovno uzavrieme ako chronickú chorobu obličiek, môžeme pacienta označiť za chronicky chorého na základe prechodnej odchýlky. Ak ho bez ďalšieho pripíšeme akútnemu ochoreniu, príležitosť na včasnú diagnostiku sa môže skončiť prepustením z nemocnice.</p>
<p>Prospektívna štúdia z troch jeruzalemských nemocníc zachytila obe situácie. U polovice opakovane vyšetrených pacientov s pôvodne zvýšenou albuminúriou klesla hodnota pod zvolenú hranicu. U druhej polovice zvýšená albuminúria pretrvávala. O časti pacientov s pôvodne pozitívnym výsledkom nemáme druhý údaj. [1]</p>
<figure><img src="img/albuminuria-pred-prepustenim-z-nemocnice.webp" width="1600" height="1000" alt="Nádobka so vzorkou moču na stolíku pri nemocničnom lôžku." loading="lazy"></figure>
<h2>Koho vyšetrovali na internom oddelení</h2>
<p>Autori zaradili dospelých s rizikom chronickej choroby obličiek hospitalizovaných na oddeleniach všeobecného vnútorného lekárstva. Podmienkou bola neprítomnosť známej choroby obličiek a chýbajúce stanovenie pomeru albumínu ku kreatinínu v moči (UACR) v predchádzajúcom roku. Išlo teda o cielené vyšetrenie ľudí, u ktorých v doterajšej starostlivosti chýbal aktuálny údaj o albuminúrii. Výsledok nemožno preniesť na všetkých hospitalizovaných bez ohľadu na rizikové faktory. [1]</p>
<p>Vzorku odobrali pred prepustením. Pri UACR ≥ 30 mg/g odporučili kontrolu s odstupom najmenej 90 dní. Priemerný vek 159 účastníkov bol 66 rokov, polovicu tvorili ženy. Pozitívny nález malo 43 pacientov, teda 27 % s 95 % intervalom spoľahlivosti od 21 do 34 %. V jednotlivých nemocniciach sa tento podiel pohyboval od 24 do 29 %. [1]</p>
<h2>Tri menovatele a tri rôzne informácie</h2>
<p>Zo 43 pacientov s pozitívnym výsledkom sa na opakované vyšetrenie dostalo 34, teda 79 %. Medián odstupu bol 192 dní. Tento odstup opisuje, kedy sa kontrola skutočne uskutočnila. Protokol umožňoval vyšetriť pacienta podstatne skôr. [1]</p>
<p>Pri opakovanom vyšetrení sa albuminúria potvrdila u 17 z 34 pacientov. To je údaj pre internistu, ktorý už má v ruke prvý pozitívny nález a chce vedieť, čo možno očakávať pri kontrole. Vzťahuje sa len na pacientov, ktorí sa na ňu dostavili. Ostatných nemožno zaradiť ani medzi pacientov s úpravou nálezu, ani medzi pacientov s pretrvávajúcou albuminúriou.</p>
<p>Pri hodnotení výťažnosti celého postupu počítame so všetkými 159 vyšetrenými. Pretrvávajúcu albuminúriu tak preukázali u 11 % zaradených s 95 % intervalom spoľahlivosti od 7 do 16 %. Ide o podiel skutočne potvrdených prípadov. Nepoznáme presnú prevalenciu pretrvávajúcej albuminúrie v celom súbore, pretože časť pozitívnych nálezov sa neoverila a kontrola podľa protokolu sa sústredila na pozitívne výsledky. [1]</p>
<p>Takéto rozlíšenie má praktický význam aj pri hodnotení práce oddelenia. Podiel pozitívnych vzoriek sa môže zvýšiť tým, že sa zmení zloženie prijímaných pacientov. Počet potvrdených prípadov sa môže zvýšiť aj bez zmeny vstupného rizika, ak sa väčšia časť ľudí dostaví na kontrolu. Každý z týchto údajov vypovedá o inej časti starostlivosti.</p>
<h2>U koho bol nález častejší</h2>
<p>Pri zaradení pre samotný vek alebo iný jednotlivý rizikový faktor zistili autori pozitívny výsledok u 12 % účastníkov. Pri súčasnej prítomnosti aspoň dvoch z trojice diabetes mellitus, artériová hypertenzia a kardiovaskulárne ochorenie to bolo 38 %. Hodnota p pre trend bola 0,002. Tieto percentá sa týkajú prvého odberu. V prvej skupine sa nepodarilo potvrdiť pretrvávajúcu albuminúriu. Pri malom súbore by bolo predčasné na tomto základe vynechať vyšetrenie u každého pacienta s jediným rizikovým faktorom. [1]</p>
<p>Pri diabete bol neupravený pomer šancí pozitívneho výsledku 2,56 s 95 % intervalom spoľahlivosti od 1,26 do 5,27. Po zohľadnení ďalších premenných klesol na 2,20 a interval siahal od 1,00 do 4,93. Odhad je málo presný. Ani jeho bodovú hodnotu nemožno zameniť za násobok pravdepodobnosti pretrvávajúcej albuminúrie. Model hodnotil šancu pozitívneho skríningového nálezu. [1]</p>
<h2>Opakovanie odberu a dôkaz chronickosti</h2>
<p>Pomer koncentrácií albumínu a kreatinínu do značnej miery obmedzuje vplyv zriedenia moču. Naďalej však závisí aj od vylučovania kreatinínu. Pri nízkej svalovej hmote môže vyšší pomer čiastočne súvisieť s menším množstvom kreatinínu v menovateli. Interpretáciu albuminúrie ovplyvňujú aj hematúria, infekcia močových ciest, menštruácia a fyzická záťaž. V nemocnici k tomu pristupuje dôvod prijatia a aktuálny vývoj funkcie obličiek. [2]</p>
<p>Odporúčania iniciatívy Kidney Disease: Improving Global Outcomes (KDIGO) z roku 2024 uprednostňujú na potvrdenie zvýšeného UACR z náhodnej vzorky stredný prúd prvého ranného moču. Táto kontrola pomáha overiť reprodukovateľnosť nálezu za porovnateľných podmienok. Ak sa urobí v krátkom odstupe, sama osebe ešte nedokladá trvanie choroby. Na posúdenie chronickosti potrebujeme doklad o tom, že odchýlka trvá najmenej tri mesiace. Ten môžu poskytnúť aj staršie výsledky alebo iné presvedčivé známky chronického poškodenia obličiek. [2]</p>
<p>V americkom populačnom prieskume National Health and Nutrition Examination Survey mali spomedzi dospelých s UACR ≥ 30 mg/g v náhodnej vzorke zvýšený pomer aj v prvej rannej vzorke len 43,5 %. Oba odbery sa uskutočnili v priebehu desiatich dní. Podobnosť s podielom z Jeruzalema môže zvádzať k priamemu porovnaniu. V americkom súbore však išlo o zmenu spôsobu odberu v krátkom čase, v nemocničnej štúdii o druhé vyšetrenie po odznení akútnej fázy a s odstupom mesiacov. [3]</p>
<h2>Kedy sa oplatí zmeniť spôsob odberu</h2>
<p>Ak máme prvý pozitívny výsledok zo vzorky odobratej počas dňa a kontrolný výsledok z prvého ranného moču, medzi odbermi sa mohli zmeniť dve veci. Pacient sa zotavil z ochorenia a súčasne sme štandardizovali podmienky odberu. Z poklesu pomeru preto nemožno presne určiť, aká časť pôvodnej albuminúrie súvisela s hospitalizáciou. Na takú otázku by bolo potrebné odobrať porovnateľné vzorky ešte v nemocnici aj po návrate domov. [1, 3]</p>
<p>V americkom prieskume sa prvá vzorka získala pri vyšetrení v mobilnom vyšetrovacom centre a prvú rannú vzorku odobrali účastníci doma. U ľudí s diagnostikovaným diabetom malo zvýšenú hodnotu aj v rannej vzorke 56,3 % pôvodne pozitívnych, pri diagnostikovanej hypertenzii 51,5 %. Ide o skupiny, ktoré sa môžu prekrývať. Výsledok poukazuje na význam východiskového rizika už pri krátkodobom overovaní nálezu. [3]</p>
<p>Osobitnú pozornosť si zaslúži pacient s veľmi malou tvorbou kreatinínu, u ktorého opakovane vychádza hraničný pomer a od presnejšieho určenia strát albumínu závisí ďalší postup. KDIGO v takejto situácii pripúšťa časovaný zber moču. Jeho výhodou je priame vyjadrenie vylúčeného množstva za čas. Podmienkou je spoľahlivosť zberu, ktorú treba posúdiť skôr, ako výsledku priradíme väčšiu váhu než opakovaným ranným vzorkám. [2]</p>
<h2>Čo potrebuje vedieť ambulantný lekár</h2>
<p>V prepúšťacej správe je užitočnejšia konkrétna hodnota UACR s jednotkou, dátumom, údajom o type vzorky a súbežnom náleze v moči ako osamotené slovo „proteinúria“. Pri porovnávaní s predchádzajúcimi vyšetreniami treba rozlíšiť stanovenie albumínu od stanovenia celkovej bielkoviny. K nálezu patrí aj hodnota kreatinínu, vývoj glomerulovej filtrácie počas hospitalizácie a informácia o prípadnom akútnom poškodení obličiek. [2]</p>
<p>Ďalší postup závisí od celého nálezu. Pri novej albuminúrii s hematúriou a zhoršujúcou sa funkciou obličiek by bolo chybou odložiť objasnenie príčiny do času, keď bude možné potvrdiť chronickosť. Pri izolovanom miernom zvýšení UACR v čase zotavovania môže byť rozhodujúcim krokom presne dohodnutý kontrolný odber. V oboch prípadoch musí byť jasné, kto výsledok vyhodnotí. [2]</p>
<p>Jeruzalemská štúdia nesledovala, či sa po skríningu zmenila liečba, spomalil pokles filtrácie alebo znížil počet hospitalizácií. Ukázala niečo bezprostrednejšie. V skupine, ktorá nemala v predchádzajúcom roku vyšetrenú albuminúriu, sa pri nadväzujúcej kontrole podarilo odhaliť pretrvávajúcu odchýlku u 17 ľudí. Pri hodnotení nemocničného skríningu má preto zmysel sledovať osud pozitívneho nálezu až do ambulancie. [1]</p>
<h2>Literatúra a ďalšie zdroje</h2>
<ol>
<li><small><em>Elnatan Segal, Yael Levy, Mohamed Ghosheh, Tova Lellouche, Iddo Z Ben-Dov, Talya Wolak. Screening for Albuminuria in Hospitalized Adults at Risk for CKD: A Prospective Multicenter Observational Study. Kidney360. 2026, publikované online. <a href="https://doi.org/10.34067/KID.0000001509" target="_blank" rel="noopener noreferrer">DOI 10.34067/KID.0000001509</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43245102/" target="_blank" rel="noopener noreferrer">PubMed 43245102</a> · <a href="https://www.ovid.com/jnls/kidney360/fulltext/10.34067/kid.0000001509~screening-for-albuminuria-in-hospitalized-adults-at-risk-for" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group. KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney International. 2024, 105 (4S), S117 až S314. <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed 38490803</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253823007664" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Sharon H Saydah, Meda E Pavkov, Cindy Zhang, David A Lacher, Mark S Eberhardt, Nilka Rios Burrows, Andrew S Narva, Paul W Eggers, Desmond E Williams. Albuminuria prevalence in first morning void compared with previous random urine from adults in the National Health and Nutrition Examination Survey, 2009-2010. Clinical Chemistry. 2013, 59 (4), 675 až 683. <a href="https://doi.org/10.1373/clinchem.2012.195644" target="_blank" rel="noopener noreferrer">DOI 10.1373/clinchem.2012.195644</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/23315482/" target="_blank" rel="noopener noreferrer">PubMed 23315482</a> · <a href="https://academic.oup.com/clinchem/article/59/4/675/5621948" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$suppressNewsletter = true;
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'suppress_newsletter' => $suppressNewsletter,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_albuminuria-pred-prepustenim-z-nemocnice_article',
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
