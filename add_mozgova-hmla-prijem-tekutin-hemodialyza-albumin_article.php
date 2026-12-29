<?php

// Odborný článok: mozgova-hmla-prijem-tekutin-hemodialyza-albumin
// Ochrana – len admin alebo CLI
if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

// ── Dáta článku ───────────────────────────────────────────────────────────────

$articles = [];

$articles[] = [
    'title'        => 'Mozgová hmla a príjem tekutín pri hemodialýze: súvislosť sa nepotvrdila',
    'slug'         => 'mozgova-hmla-prijem-tekutin-hemodialyza-albumin',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'U 148 hemodialyzovaných pacientov nesúvisela kontrola tekutín s pocitom „mozgovej hmly“. Horšie skóre sprevádzala nižšia koncentrácia albumínu. Subjektívny dotazník však nenahrádza vyšetrenie kognitívnych funkcií.',
    'content'      => <<<'HTML'
<p>„Akoby som mal v hlave vatu.“ Takto opisujú niektorí dialyzovaní pacienti ťažkosti so sústredením, spomalené myslenie a výpadky pamäti. Zdá sa logické hľadať príčinu v tekutinách: kto medzi dialýzami viac priberie, podstúpi agresívnejšiu ultrafiltráciu a jeho mozog väčšie výkyvy prekrvenia. Turecká prierezová štúdia však u 148 pacientov súvislosť medzi kontrolou tekutín a mozgovou hmlou nenašla [1].</p>
<p>Negatívny výsledok je zaujímavý, no jeho váha závisí od toho, čo sa vlastne meralo. Práve na tom sa dá vysvetliť, prečo pocit pacienta, kognitívny test a poškodenie mozgu nie sú to isté. Pracovali sme s abstraktom štúdie a s plnými alebo skrátenými údajmi súvisiacich prác.</p>
<figure>
<a href="img/mozgova-hmla-prijem-tekutin-hemodialyza-albumin.webp" rel="noopener noreferrer" target="_blank"><img src="img/mozgova-hmla-prijem-tekutin-hemodialyza-albumin.webp" alt="Silueta hlavy z profilu s hustou hmlou vo vnútri, v pozadí hemodialyzačný prístroj a pohár s vodou" width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna: pocit mozgovej hmly pri dialýze má viac možných príčin a príjem tekutín nemusí patriť medzi hlavné.</figcaption>
</figure>
<h2>Čo štúdia merala</h2>
<p>Údaje sa zbierali v dvoch súkromných dialyzačných strediskách v meste Çorum. Kontrolu tekutín hodnotila škála <em>Fluid Control in Hemodialysis Patients</em>. Má 24 položiek a zisťuje vedomosti, správanie a postoje [2]. Mozgovú hmlu merala škála s 30 položkami, ktorú jej autori vyvinuli v Turecku na všeobecné použitie, nie špeciálne pre dialyzovaných pacientov [3].</p>
<p>Oba nástroje sú teda dotazníky, ktoré vypĺňa pacient. Objektívny test kognitívnych funkcií abstrakt neuvádza.</p>
<h2>Výsledky</h2>
<ul>
<li>Priemerné skóre kontroly tekutín bolo 54,9 a mozgovej hmly 54,7 bodu, druhé z nich pod stredom škály. Korelácia medzi nimi nebola štatisticky významná.</li>
<li>Viac príznakov mozgovej hmly mali pacienti s nižším príjmom a nižším vzdelaním a starší pacienti.</li>
<li>Výraznejšiu mozgovú hmlu sprevádzala nižšia koncentrácia draslíka a albumínu v sére.</li>
<li>V modeli s viacerými premennými zostal pri mozgovej hmle významný albumín, pri kontrole tekutín denný príjem tekutín (oba p &lt; 0,001) [1].</li>
</ul>
<p>Druhý výsledok je takmer tautológia: kto viac pije, má horšie skóre škály, ktorá sa na pitie pýta. Prvý si zaslúži rozbor.</p>
<h2>Albumín ako ukazovateľ, nie liek</h2>
<p>Nízka koncentrácia albumínu pri dialýze zvyčajne odráža zápal, hyperhydratáciu, straty bielkovín alebo závažné sprievodné choroby a len čiastočne príjem potravy. Je znakom celkovej krehkosti organizmu. Vzťah k mozgovej hmle preto neznamená, že podanie albumínu alebo bielkovinového doplnku zlepší sústredenie.</p>
<p>Nález nie je ojedinelý. V čínskych štúdiách súvisel nižší albumín s miernou kognitívnou poruchou u 64 hemodialyzovaných pacientov [4] a s kognitívnou poruchou u 110 dialyzovaných pacientov nad 60 rokov [5]. Súhrnný prehľad metaanalýz z roku 2026 uvádza vyšší albumín ako ochranný činiteľ pri kognitívnej krehkosti, teda pri kombinácii telesnej krehkosti a kognitívneho deficitu [6]. Istotu dôkazov hodnotili jeho autori pri väčšine súvislostí ako nízku alebo veľmi nízku.</p>
<h2>Prečo sa súvislosť s tekutinami nemusela ukázať</h2>
<p>Možné sú štyri vysvetlenia a štúdia medzi nimi nerozhodne.</p>
<ol>
<li><strong>Vzťah neexistuje alebo je slabý.</strong> Podobne dopadla americká práca z roku 2004: u 147 pacientov sa výkon v krátkom kognitívnom teste nelíšil podľa dodržiavania obmedzenia tekutín [7].</li>
<li><strong>Merala sa nesprávna premenná.</strong> Mozog nepoškodzuje vypitá voda, ale skôr opakovaný pokles prekrvenia počas dialýzy. Ten závisí od rýchlosti ultrafiltrácie, tlaku, funkcie srdca a teploty dialyzátu.</li>
<li><strong>Vplyv sa týka iba podskupiny.</strong> V kohorte 435 pacientov zo skúšania BISTRO sa prírastok hmotnosti aspoň 2 kg spájal s ročným zhoršením testu MoCA o 3,08 bodu u pacientov so zlyhávaním ľavej komory, ale so zlepšením o 1,62 bodu u ostatných [8]. V spoločnej analýze by sa takéto protichodné trendy mohli vyrušiť.</li>
<li><strong>Dotazník zachytil niečo iné.</strong> Pocit mozgovej hmly ovplyvňuje únava, spánok, depresia, bolesť a lieky. Pacient s vážnou kognitívnou poruchou si ju naopak nemusí uvedomovať.</li>
</ol>
<h2>Subjektívna hmla a objektívna porucha</h2>
<p>Kognitívna porucha je pri dialýze častá. Metaanalýza 50 štúdií s 25 289 pacientmi s chronickou chorobou obličiek ju našla u 53 % hemodialyzovaných, 39 % pacientov na peritoneálnej dialýze a 32 % pacientov bez dialýzy. Najčastejšie bola postihnutá pozornosť a výkonové funkcie [9]. Prehľad v <em>Nature Reviews Nephrology</em> zhŕňa argumenty, že k zhoršovaniu prispieva aj samotná dialyzačná liečba, a mozgovú hmlu zaraďuje ku krátkodobým príznakom spolu s bolesťou hlavy a zmätenosťou [10].</p>
<div class="table-responsive" role="region" aria-label="Rozdiel medzi mozgovou hmlou a kognitívnou poruchou" tabindex="0">
<table>
<thead><tr><th scope="col"></th><th scope="col">Mozgová hmla</th><th scope="col">Kognitívna porucha</th></tr></thead>
<tbody>
<tr><th scope="row">Čo to je</th><td>pocit pacienta</td><td>zhoršený výkon oproti norme</td></tr>
<tr><th scope="row">Ako sa zisťuje</th><td>rozhovor, dotazník</td><td>test, napríklad MoCA, a neuropsychologické vyšetrenie</td></tr>
<tr><th scope="row">Priebeh</th><td>kolíše, často po dialýze</td><td>trvá, môže sa zhoršovať</td></tr>
<tr><th scope="row">Čo vyžaduje</th><td>hľadať ovplyvniteľné príčiny</td><td>aj posúdiť bezpečnosť liečby, sebestačnosť a schopnosť rozhodovať</td></tr>
</tbody>
</table>
</div>
<p>Tabuľka je klinické zjednodušenie. Obe situácie sa môžu prekrývať a mozgová hmla môže byť prvým príznakom skutočnej poruchy.</p>
<h2>Čo o mozgu počas dialýzy vieme</h2>
<p>Hemodialýza je pre obeh záťaž, ktorá sa opakuje trikrát týždenne. Pri rýchlej ultrafiltrácii môže v orgánoch s vysokou spotrebou kyslíka dochádzať k prechodnému zníženiu prekrvenia. Pri srdci je tento jav opísaný ako myokardiálne omráčenie. Podobný mechanizmus sa predpokladá aj v mozgu.</p>
<p>Zobrazovacie štúdie tomu zodpovedajú. V randomizovanom skúšaní vykazovali pacienti po roku dialýzy zmeny bielej hmoty na difúzne váženej magnetickej rezonancii a ich rozsah súvisel s mierou hemodynamickej nestability [11]. Prehľad v <em>Nature Reviews Nephrology</em> z týchto zistení odvodzuje, že na kognitívnom úpadku sa podieľa samotná liečba, nie iba sprievodné choroby [10].</p>
<p>Druhý mechanizmus súvisí s osmotickými presunmi. Rýchle zníženie koncentrácie močoviny v krvi vytvára osmotický gradient medzi plazmou a mozgovým tkanivom. Vo výraznej podobe ide o dysekvilibračný syndróm pri prvých dialýzach, v miernej podobe môže prispievať k bolesti hlavy a k zahmlenému mysleniu po procedúre.</p>
<p>Tretím okruhom sú cievne zmeny spoločné pre chronickú chorobu obličiek: artériová hypertenzia, kalcifikácia ciev, anémia a mikroangiopatia. Tie pôsobia dlhodobo a vysvetľujú skôr trvalú kognitívnu poruchu než kolísavý pocit hmly.</p>
<h2>Čo skontrolovať, keď sa pacient sťažuje</h2>
<ul>
<li><strong>Čas vzniku.</strong> Ťažkosti bezprostredne po dialýze smerujú pozornosť k hypotenzii, rýchlosti ultrafiltrácie a dlhému zotavovaniu. Náhly začiatok znamená delírium alebo cievnu mozgovú príhodu, kým sa nepreukáže opak.</li>
<li><strong>Lieky.</strong> Gabapentín a pregabalín pri nezníženej dávke, opioidy, benzodiazepíny, anticholinergiká, baklofén, cefepím.</li>
<li><strong>Spánok, nálada a bolesť.</strong> Spánkové apnoe, nepokojné nohy a depresia sú časté a liečiteľné.</li>
<li><strong>Laboratórne príčiny.</strong> Anémia, glykémia, nátrium, kalcium, funkcia štítnej žľazy, vitamín B12.</li>
<li><strong>Zrak a sluch.</strong> Neostré okuliare alebo nefunkčný načúvací prístroj môžu poruchu pozornosti napodobniť.</li>
<li><strong>Výživa a zápal,</strong> ak je albumín nízky.</li>
</ul>
<p>Krátky kognitívny test je vhodnejšie urobiť mimo dialýzy alebo pred ňou, nie na jej konci. Výsledok treba čítať so zreteľom na vzdelanie, ktoré skóre výrazne ovplyvňuje.</p>
<h2>Krátky test, ktorý sa zmestí do vizity</h2>
<p>Keď treba posúdiť, či ide o subjektívny pocit alebo o merateľnú poruchu, pomôže krátky štandardizovaný test. Montrealský kognitívny test trvá približne 10 minút a je citlivejší na mierne poruchy než Mini-Mental State Examination, najmä v oblasti pozornosti a výkonových funkcií, ktoré bývajú pri chorobe obličiek postihnuté najskôr [9].</p>
<p>Pri výklade treba zohľadniť vzdelanie, ktoré skóre výrazne ovplyvňuje, zrak a sluch, aktuálnu únavu a čas vzhľadom na dialýzu. Jedno zhoršené vyšetrenie nestanovuje diagnózu. Zmysel má opakovanie s odstupom a porovnanie s predchádzajúcim výsledkom, preto sa oplatí skóre zaznamenať do dokumentácie aj vtedy, keď je normálne.</p>
<p>Pri výraznom náleze nasleduje posúdenie dôsledkov: či pacient zvládne užívanie liekov, či rozumie informáciám potrebným na rozhodovanie o liečbe a či je bezpečné, aby žil sám. Práve tieto otázky robia z testu klinicky užitočný nástroj, nie samotné číslo.</p>
<h2>Má zmysel chladiť dialyzát?</h2>
<p>V randomizovanom skúšaní so 73 pacientmi dialyzát o 0,5 °C chladnejší ako telesné jadro zlepšil hemodynamickú stabilitu a po roku zabránil zmenám bielej hmoty mozgu. Párové vyšetrenie malo iba 38 osôb [11]. Pilotné skúšanie E-CHECKED však u 27 pacientov, ktorí ho dokončili, zlepšenie testu MoCA nepotvrdilo [12]. Štúdia BISTRO dokonca spájala vyššiu teplotu dialyzátu s lepším vývojom testu [8]. Chladnejší dialyzát má teda oporu pri hypotenzii. Tvrdiť pacientovi, že mu zlepší pamäť, zatiaľ nemožno.</p>
<h2>Obmedzenia</h2>
<p>Prierezový dizajn neurčuje poradie príčiny a následku. Dve strediská z jedného mesta obmedzujú prenositeľnosť. Abstrakt neuvádza depresiu, spánok, trvanie dialýzy ani hypotenziu v modeli, hoci všetky mohli výsledok ovplyvniť. Vzťah k nižšiemu draslíku sa po zohľadnení ostatných premenných nepotvrdil a mohol odrážať slabší príjem potravy.</p>
<h2>Záver</h2>
<p>Obmedzenie tekutín má pri hemodialýze dobré dôvody, táto štúdia však nepodporuje sľub, že rozptýli mozgovú hmlu. Sťažnosť na sústredenie si zaslúži vlastné vyšetrenie: kedy vzniká, aké lieky pacient užíva, ako spí a čo ukáže objektívny test. Nízky albumín je v tejto mozaike signálom, že treba hľadať zápal, podvýživu a krehkosť.</p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=porucha-cuchu-hemodialyza-kognicia-albumin">Porucha čuchu pri hemodialýze, kognícia a albumín</a></li>
<li><a href="article.php?slug=ckd-mozog-kognitivne-poruchy-cievne-poskodenie">CKD a mozog: kognitívne poruchy a cievne poškodenie</a></li>
</ul>
<h2>Zdroje</h2>
<ol>
<li><small><em>Emre Erkal, Sultan Çeçen. Fluid Control and Brain Fog in Patients Undergoing Hemodialysis: A Cross-Sectional Study. Hemodialysis international. International Symposium on Home Hemodialysis. 2026. <a href="https://doi.org/10.1111/hdi.70145" target="_blank" rel="noopener noreferrer">DOI 10.1111/hdi.70145</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43230850/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Arife Albayrak Cosar, Sezgi Cinar Pakyuz. Scale development study: The Fluid Control in Hemodialysis Patients. Japan journal of nursing science. 2016, 13(1), 174-82. <a href="https://doi.org/10.1111/jjns.12083" target="_blank" rel="noopener noreferrer">DOI 10.1111/jjns.12083</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/26009806/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Derya Atik, Ayşe İnel Manav. A Scale Development Study: Brain Fog Scale. Psychiatria Danubina. 2023, 35(1), 73-79. <a href="https://doi.org/10.24869/psyd.2023.73" target="_blank" rel="noopener noreferrer">DOI 10.24869/psyd.2023.73</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37060595/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Xiaohua Pei, Shuyuan Lai, Xianglan He, Nakimera Pearl Masembe, Haichuan Yuan, Zhenzhu Yong, Bei Zhu, Jianqing Wu, Weihong Zhao. Mild cognitive impairment in maintenance hemodialysis patients: a cross-sectional survey and cohort study. Clinical interventions in aging. 2019, 14, 27-32. <a href="https://doi.org/10.2147/CIA.S178854" target="_blank" rel="noopener noreferrer">DOI 10.2147/CIA.S178854</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30587951/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC6304252/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Jun-Jie Zhu, Yang-Jin Chen, Ling-Ling Chen, Li-Jun Zhao, Ping Zhou. Factors that contribute to the cognitive impairment in elderly dialysis patients. Therapeutic apheresis and dialysis. 2022, 26(3), 632-639. <a href="https://doi.org/10.1111/1744-9987.13740" target="_blank" rel="noopener noreferrer">DOI 10.1111/1744-9987.13740</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34550646/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Jun Liu, Jing-Fang Wan, Jia Chen, Wei-Wei Zhang, Cai-Xia Peng, Ya-Ni He, Ke-Hong Chen. Risk factors for cognitive impairment in patients undergoing hemodialysis: an umbrella review and meta-analysis. Renal failure. 2026, 48(1), 2741985. <a href="https://doi.org/10.1080/0886022X.2026.2741985" target="_blank" rel="noopener noreferrer">DOI 10.1080/0886022X.2026.2741985</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42974671/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13757910/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Jovier D Evans, Christina D Wagner, Janet L Welch. Cognitive status in hemodialysis as a function of fluid adherence. Renal failure. 2004, 26(5), 575-81. <a href="https://doi.org/10.1081/jdi-200031721" target="_blank" rel="noopener noreferrer">DOI 10.1081/jdi-200031721</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/15526918/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Kerry-Lee Rosenberg, Indranil Dasgupta, Dorothea Nitsch, John Belcher, Ken Farrington, Simon Davies. Rate of decline in residual kidney function and cognitive impairment in incident haemodialysis patients: A prospective, longitudinal analysis of the BISTRO trial cohort. PloS one. 2026, 21(6), e0349109. <a href="https://doi.org/10.1371/journal.pone.0349109" target="_blank" rel="noopener noreferrer">DOI 10.1371/journal.pone.0349109</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42258441/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13245784/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Jialing Zhang, Leiyun Wu, Peixin Wang, Yajing Pan, Xingtong Dong, Linpei Jia, Aihua Zhang. Prevalence of cognitive impairment and its predictors among chronic kidney disease patients: A systematic review and meta-analysis. PloS one. 2024, 19(6), e0304762. <a href="https://doi.org/10.1371/journal.pone.0304762" target="_blank" rel="noopener noreferrer">DOI 10.1371/journal.pone.0304762</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38829896/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11146742/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Chris W McIntyre, Arsh Jain. Dialysis and cognitive impairment. Nature reviews. Nephrology. 2025, 21(8), 553-564. <a href="https://doi.org/10.1038/s41581-025-00960-3" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41581-025-00960-3</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40275017/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Mohamed T Eldehni, Aghogho Odudu, Christopher W McIntyre. Randomized clinical trial of dialysate cooling and effects on brain white matter. Journal of the American Society of Nephrology. 2015, 26(4), 957-65. <a href="https://doi.org/10.1681/ASN.2013101086" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.2013101086</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/25234925/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC4378094/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Indranil Dasgupta, Aghogho Odudu, Jyoti Baharani, Niall Fergusson, Helen Griffiths, John Harrison, Awais Hameed, Paul Maruff, Louise Ryan, Neil Thomas, Gavin Woodhall, George Tadros. Evaluation of effect of cooled haemodialysis on cognition in patients with end-stage kidney disease (ECHECKED) feasibility randomised controlled trial results. BMC nephrology. 2024, 25(1), 466. <a href="https://doi.org/10.1186/s12882-024-03883-6" target="_blank" rel="noopener noreferrer">DOI 10.1186/s12882-024-03883-6</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39702060/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11657600/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
</ol>
HTML,
];

// ── Vkladanie do databázy ──────────────────────────────────────────────────────

// POZOR: každý vložený článok zaradí samostatné avízo pre KAŽDÉHO odberateľa.
// Pri dávke N článkov to znamená N × počet odberateľov e-mailov naraz
// (2026-09-09: 12 článkov = 144 e-mailov). Preto je predvolená hodnota `false`.
// Na `true` prepni vedome — pri jednom článku, ktorý má ísť do newslettera.
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_mozgova-hmla-prijem-tekutin-hemodialyza-albumin_article',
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
