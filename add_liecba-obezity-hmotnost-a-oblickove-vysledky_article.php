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
    'title' => 'Liečba obezity a obličky. Čo vieme z úbytku hmotnosti a čo až zo štúdií pri chorobe obličiek',
    'slug' => 'liecba-obezity-hmotnost-a-oblickove-vysledky',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Vyššia dávka semaglutidu viedla v štúdii STEP UP k väčšiemu úbytku hmotnosti. Údaje o albuminúrii a riziku zlyhania obličiek pochádzajú z iných štúdií s inými dávkami.',
    'content' => <<<'HTML'
<p>Pri hodnotení liečby obezity nás v nefrologickej ambulancii zaujíma, o koľko pacient schudol, ako sa zmenila albuminúria a či sa spomalil pokles glomerulovej filtrácie. Každý z nich má svoj klinický význam. Ak však chceme vedieť, či vyššia dávka semaglutidu oddiali potrebu dialýzy viac ako nižšia dávka, ani veľmi presný údaj o rozdiele v úbytku hmotnosti nám na to nestačí. [1, 2, 3]</p>
<figure><img src="img/liecba-obezity-hmotnost-a-oblickove-vysledky.webp" alt="Injekčné pero položené na zvinutom krajčírskom metri" width="1600" height="1000" loading="lazy"></figure>
<p>Koncoročný prehľad o liečbe obezity, ktorý pripravila Beverly G. Tchang, upozornil okrem iného na vyššiu dávku injekčného semaglutidu a na perorálny orforglipron. Oba lieky pôsobia na receptor pre glukagónu podobný peptid 1 (GLP-1). Pre nefrológa je užitočné čítať výsledky štúdií obezity spolu s prácami, do ktorých autori vyberali účastníkov podľa funkcie obličiek a albuminúrie. Rozdiel sa začína už pri výbere pacientov. [1, 2, 3, 4]</p>
<h2>Aký úžitok priniesla vyššia dávka v štúdii STEP UP</h2>
<p>V dvojito zaslepenej randomizovanej štúdii STEP UP sa porovnávali dve dávky toho istého lieku aj placebo. Zaradili 1 407 dospelých s indexom telesnej hmotnosti najmenej 30 kg/m² bez diabetu. Popri úprave životosprávy dostávali raz týždenne podkožne semaglutid v dávke 7,2 mg alebo 2,4 mg, prípadne placebo. Liečba trvala 72 týždňov. [1]</p>
<p>Pri vyššej dávke sa telesná hmotnosť znížila priemerne o 18,7 %, pri nižšej o 15,6 % a pri placebe o 3,9 %. Ak je predmetom rozhodovania zvýšenie dávky, najvýstižnejšie je priame porovnanie oboch aktívnych skupín. Pri vyššej dávke bol úbytok väčší o 3,1 percentuálneho bodu s 95 % intervalom spoľahlivosti od 1,6 do 4,7 percentuálneho bodu. [1]</p>
<p>V rozhovore o pokračovaní liečby sa tieto čísla ľahko zamieňajú. Celý pokles hmotnosti o 18,7 % by sme nesprávne pripísali zvýšeniu dávky, keby sme vynechali výsledok skupiny liečenej dávkou 2,4 mg. Aj priemerný rozdiel medzi skupinami má svoje hranice. Zo štúdie nevieme predpovedať, koľko ešte schudne konkrétny pacient, ktorého hmotnosť sa po dlhšom podávaní nižšej dávky už nemení. [1]</p>
<p>Rozdelenie účastníkov medzi skupinami bolo nerovnomerné. Na dávku 7,2 mg randomizovali 1 005 ľudí, na nižšiu dávku a na placebo po 201. Pri hodnotení bezpečnosti zaradili do analýzy ľudí, ktorí dostali aspoň jednu dávku. Preto pri vyššej dávke nájdeme v tabuľkách nežiaducich udalostí menovateľ 1 004. [1]</p>
<h2>Tolerancia liečby a pôvod dvoch údajov o dysestézii</h2>
<p>Gastrointestinálne nežiaduce udalosti hlásilo v štúdii STEP UP 70,8 % účastníkov pri vyššej dávke, 61,2 % pri nižšej a 42,8 % pri placebe. Údaj o výskyte akejkoľvek príhody z tejto skupiny nevypovedá o tom, ako dlho trvala, ako obmedzila príjem potravy a tekutín ani či si vyžiadala prerušenie liečby. Práve na tieto okolnosti sa pri zhoršení funkcie obličiek počas liečby potrebujeme pýtať. [1, 5]</p>
<p>Osobitnú pozornosť si zaslúži dysestézia, nepríjemný abnormálny pocit na koži. V štúdii STEP UP ju zaznamenali u 230 z 1 004 účastníkov pri dávke 7,2 mg (22,9 %), u 12 z 201 pri dávke 2,4 mg (6,0 %) a u jedného z 201 pri placebe (0,5 %). [1]</p>
<p>V americkej informácii o lieku sa v rovnakom poradí uvádza 22 %, 6 % a 0,3 %. Dokument zahŕňa štúdie u osôb s diabetom 2. typu aj bez neho. Odtiaľ pochádzajú aj hodnoty v prehľade Medscape. Rozdiel medzi 0,5 % a 0,3 % pri placebe sa teda nedá vyriešiť zaokrúhlením. Každý údaj patrí k inému súboru účastníkov. [1, 5]</p>
<h2>Albuminúria pri chronickej chorobe obličiek bez diabetu</h2>
<p>V práci, ktorej prvou autorkou je Ellen M. Apperloo, mali účastníci okrem nadváhy alebo obezity aj chronickú chorobu obličiek (CKD, z anglického chronic kidney disease). Diabetes nemali. Pri zaradení musela odhadovaná glomerulová filtrácia dosahovať aspoň 25 ml/min/1,73 m² a pomer albumínu ku kreatinínu v moči aspoň 30 mg/g, ale menej ako 3 500 mg/g. Dolná hranica indexu telesnej hmotnosti bola 27 kg/m². [2]</p>
<p>Zo 101 randomizovaných účastníkov dostávalo 51 semaglutid v dávke 2,4 mg týždenne a 50 placebo. Medián východiskového pomeru albumínu ku kreatinínu v moči bol 251 mg/g. Medzi najčastejšie príčiny CKD patrili chronická glomerulonefritída a choroba obličiek pri hypertenzii. Tento výber sa klinicky podstatne líši od výberu založeného predovšetkým na stupni obezity. [2]</p>
<p>Po 24 týždňoch sa pomer albumínu ku kreatinínu v moči pri liečbe semaglutidom v porovnaní s placebom znížil o 52,1 %. Hranice 95 % intervalu spoľahlivosti zodpovedali zníženiu o 33,4 % až 65,5 %. Ide o rozdiel v relatívnej zmene albuminúrie medzi skupinami. Neznamená to, že u polovice pacientov albuminúria vymizla alebo že riziko zlyhania obličiek kleslo na polovicu. [2]</p>
<p>Pre prax má táto štúdia význam tým, že priaznivú zmenu albuminúrie preukázala aj bez diabetu. O podiele samotného schudnutia na výsledku sa z porovnania semaglutidu s placebom nedá jednoznačne rozhodnúť. Na jeho oddelenie od ostatných účinkov liečby by bolo potrebné inak navrhnuté porovnanie. Rovnako zostáva otvorené, či by dávka 7,2 mg priniesla väčšie zníženie albuminúrie. [1, 2]</p>
<h2>Čo pridala štúdia FLOW</h2>
<p>V štúdii FLOW mali všetci účastníci diabetes 2. typu a CKD. Pri odhadovanej glomerulovej filtrácii od 50 do 75 ml/min/1,73 m² sa vyžadoval pomer albumínu ku kreatinínu v moči nad 300 mg/g. Pri filtrácii od 25 do menej ako 50 ml/min/1,73 m² bola dolná hranica nad 100 mg/g. V oboch skupinách musela byť hodnota nižšia ako 5 000 mg/g. Pacienti s nízkou albuminúriou preto v tomto porovnaní chýbajú. [3]</p>
<p>Účastníci dostávali semaglutid v dávke 1 mg týždenne alebo placebo. Primárny kombinovaný ukazovateľ zahŕňal zlyhanie obličiek, pokles odhadovanej glomerulovej filtrácie aspoň o 50 % oproti východiskovej hodnote a úmrtie z obličkovej alebo kardiovaskulárnej príčiny. Už zo zloženia ukazovateľa vidieť, prečo nie je presné opisovať celý výsledok ako pokles potreby dialýzy. [3]</p>
<p>Zo 3 533 randomizovaných pacientov zaznamenali počas sledovania s mediánom 3,4 roka prvú príhodu u 331 v skupine so semaglutidom a u 410 v skupine s placebom. Pomer rizík bol 0,76 s 95 % intervalom spoľahlivosti od 0,66 do 0,88. Na základe vopred plánovanej priebežnej analýzy odporučili štúdiu predčasne ukončiť. [3]</p>
<p>Aj po obmedzení analýzy na obličkové zložky kombinovaného ukazovateľa bol výsledok priaznivý. Pomer rizík dosiahol 0,79 s 95 % intervalom spoľahlivosti od 0,66 do 0,94. Priemerný ročný pokles odhadovanej glomerulovej filtrácie bol pri semaglutide pomalší o 1,16 ml/min/1,73 m². Tento údaj opisuje rozdiel v rýchlosti poklesu počas sledovania. Nemožno ho jednoducho prepočítať na počet rokov, o ktoré sa konkrétnemu pacientovi oddiali dialýza. [3]</p>
<h2>Čo mení perorálny orforglipron</h2>
<p>Orforglipron je nepeptidový agonista receptora pre GLP-1 s malou molekulou. Do štúdie ATTAIN-1 zaradili 3 127 ľudí s obezitou bez diabetu. Pri dennej dávke 6 mg klesla hmotnosť za 72 týždňov priemerne o 7,5 %, pri 12 mg o 8,4 % a pri 36 mg o 11,2 %. Pri placebe klesla o 2,1 %. Ide o skúšané dávky v štúdii. [4]</p>
<p>Pre nežiaduce udalosti ukončilo liečbu v skupinách s orforglipronom 5,3 % až 10,3 % účastníkov a v skupine s placebom 2,7 %. Prevažovali gastrointestinálne ťažkosti. Výsledok je dôležitý pri úvahe o perorálnej liečbe, pretože samotná zmena spôsobu podávania ešte nezaručuje lepšiu znášanlivosť. Priame porovnanie s injekčným semaglutidom v tejto štúdii chýba. [4]</p>
<p>Rovnaká dĺžka sledovania v štúdiách ATTAIN-1 a STEP UP zvádza k zoradeniu liekov podľa priemerného percenta úbytku hmotnosti. Už v skupinách s placebom však účastníci schudli rozdielne. Randomizácia umožňuje porovnávať skupiny v rámci príslušnej štúdie. Rozdiel medzi aktívnymi skupinami z dvoch samostatných štúdií zahŕňa aj možné rozdiely vo výbere účastníkov a v priebehu liečby. [1, 4]</p>
<h2>Keď výsledky smerujú rôznymi smermi</h2>
<p>Pri sledovaní jednotlivca môže hmotnosť ďalej klesať a pomer albumínu ku kreatinínu v moči zostať približne rovnaký. Ani vtedy nie je presné označiť liečbu ako celok za neúčinnú. Dosiahol sa jeden z cieľov. Na posúdenie druhého potrebujeme poznať východiskovú albuminúriu a jej ďalší vývoj. Najmä pri nízkej východiskovej hodnote by bolo zavádzajúce očakávať rovnakú percentuálnu zmenu, akú dosiahol vybraný súbor ľudí s albuminurickou chorobou obličiek. [1, 2]</p>
<p>Možná je aj opačná situácia. Hmotnosť sa po úvodnom poklese ustáli a albuminúria klesá. Takéto pozorovanie môže byť klinicky priaznivé, ale u jednotlivca nám chýba porovnanie s priebehom bez liečby. Pri hodnotení príčiny zmeny treba vziať do úvahy aj to, čo sa v rovnakom čase zmenilo v ostatnej liečbe. Výhodou randomizovaných štúdií je práve existencia súbežne sledovanej porovnávacej skupiny. [2, 3]</p>
<p>Najväčšiu opatrnosť si vyžaduje snaha spojiť výsledky troch štúdií do jedinej postupnosti. Zoradením dávok od 1 mg cez 2,4 mg po 7,2 mg nezískame krivku závislosti ochrany obličiek od dávky. Pri každom kroku sa spolu s dávkou mení aj zloženie skupiny, dĺžka sledovania a hlavný ukazovateľ. Na zodpovedanie tejto otázky by sa museli rôzne dávky porovnať pri rovnakých vstupných kritériách a s rovnakým spôsobom hodnotenia obličkových príhod. [1, 2, 3]</p>
<h2>Ako formulovať cieľ liečby v nefrologickom náleze</h2>
<p>Pri obezite bez diabetu môžeme pacientovi vysvetliť, aký dodatočný úbytok hmotnosti priniesla vyššia dávka semaglutidu v priamom porovnaní. Ak má súčasne albuminurickú CKD, máme aj údaje o zmene albuminúrie pri dávke 2,4 mg. Pri diabete 2. typu a CKD zodpovedajúcej kritériám FLOW sa už môžeme oprieť o výsledky sledovania klinických príhod pri dávke 1 mg týždenne. [1, 2, 3]</p>
<p>V náleze preto stojí za to uviesť, čo chceme pri nasledujúcej kontrole posúdiť. Pokračujúci úbytok hmotnosti pri zhoršenej tolerancii stravy má iný význam ako rovnaký pokles pri dobrom príjme potravy a stabilnej funkcii obličiek. A ak dôvodom na zvažovanie vyššej dávky zostáva albuminúria, treba otvorene povedať, že priame porovnanie oboch dávok z hľadiska dlhodobej ochrany obličiek v uvedených prácach nemáme. [1, 2, 3, 5]</p>
<h2>Literatúra</h2>
<p><small><em>1. Wharton S, Freitas P, Hjelmesæth J, Kabisch M, Kandler K, Lingvay I, Quiroga M, Rosenstock J, Garvey WT, STEP UP trial group. Once-weekly semaglutide 7·2 mg in adults with obesity (STEP UP): a randomised, controlled, phase 3b trial. Lancet Diabetes Endocrinol. 2025;13(11):949-963. <a href="https://doi.org/10.1016/S2213-8587(25)00226-8" target="_blank" rel="noopener noreferrer">DOI 10.1016/S2213-8587(25)00226-8</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40961952/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2213858725002268" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>2. Apperloo EM, Gorriz JL, Soler MJ, Cigarrán Guldris S, Cruzado JM, Puchades MJ, López-Martínez M, Waanders F, Laverman GD, van der Aart-van der Beek A, Hoogenberg K, van Beek AP, Verhave J, Ahmed SB, Schmieder RE, Wanner C, Cherney DZI, Jongs N, Heerspink HJL. Semaglutide in patients with overweight or obesity and chronic kidney disease without diabetes: a randomized double-blind placebo-controlled clinical trial. Nat Med. 2025;31(1):278-285. <a href="https://doi.org/10.1038/s41591-024-03327-6" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41591-024-03327-6</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39455729/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nature.com/articles/s41591-024-03327-6" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>3. Perkovic V, Tuttle KR, Rossing P, Mahaffey KW, Mann JFE, Bakris G, Baeres FMM, Idorn T, Bosch-Traberg H, Lausvig NL, Pratley R, FLOW Trial Committees and Investigators. Effects of Semaglutide on Chronic Kidney Disease in Patients with Type 2 Diabetes. N Engl J Med. 2024;391(2):109-121. <a href="https://doi.org/10.1056/NEJMoa2403347" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2403347</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38785209/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2403347" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>4. Wharton S, Aronne LJ, Stefanski A, Alfaris NF, Ciudin A, Yokote K, Halpern B, Shukla AP, Zhou C, Macpherson L, Allen SE, Ahmad NN, Klise SR, ATTAIN-1 Trial Investigators. Orforglipron, an Oral Small-Molecule GLP-1 Receptor Agonist for Obesity Treatment. N Engl J Med. 2025;393(18):1796-1806. <a href="https://doi.org/10.1056/NEJMoa2511774" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2511774</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40960239/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2511774" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>5. Novo Nordisk. <a href="https://www.novo-pi.com/wegovy.pdf" target="_blank" rel="noopener noreferrer">Wegovy. Prescribing Information</a>. USA, časť 6.1.</em></small></p>
<p><small><em>Podnet na spracovanie témy poskytol príspevok <a href="https://www.medscape.com/viewarticle/top-3-end-year-takeaways-obesity-medicine-2026a1001bsp" target="_blank" rel="noopener noreferrer">Top 3 End of Year Takeaways in Obesity Medicine</a>. Beverly G. Tchang. Medscape. 2026.</em></small></p>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_liecba-obezity-hmotnost-a-oblickove-vysledky_article',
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
