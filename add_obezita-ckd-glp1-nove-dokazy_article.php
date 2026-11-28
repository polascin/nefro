<?php

/**
 * add_obezita-ckd-glp1-nove-dokazy_article.php
 * Článok: Obezita a chronická choroba obličiek: čo prinášajú nové dôkazy
 */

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
    'title'        => 'Obezita a chronická choroba obličiek: čo prinášajú nové dôkazy',
    'slug'         => 'obezita-ckd-glp1-nove-dokazy',
    'author'       => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top'       => 0,
    'excerpt'      => 'Obezita zvyšuje riziko vzniku aj progresie chronickej choroby obličiek. Veľké randomizované štúdie ukazujú, že agonisty GLP-1 receptorov nielen výrazne redukujú hmotnosť, ale priamo spomaľujú pokles glomerulovej filtrácie a znižujú kardiovaskulárnu mortalitu.',
    'content'      => <<<'HTML'

<p>Obezita je chronické ochorenie charakterizované nadmerným hromadením tukového tkaniva, ktoré zvyšuje chorobnosť aj úmrtnosť. Podľa súhrnnej analýzy NCD-RisC z roku 2024, zahŕňajúcej 3 663 populačné štúdie s 222 miliónmi účastníkov z 200 krajín, bola v roku 2022 obezita prevalentnejšia než podváha v 177 krajinách (89 %) u žien a v 145 krajinách (73 %) u mužov [1]. Pre nefrológa pritom nejde o okrajovú tému: obezita prispieva k vzniku chronickej choroby obličiek (chronic kidney disease, CKD), urýchľuje jej progresiu a zvyšuje kardiovaskulárne riziko.</p>

<img src="img/obezita-ckd-glp1-nove-dokazy.webp" alt="Anatomický rez obličkou so zväčšeným klbom glomerula, vedecká ilustrácia v jemných tyrkysových tónoch bez textu" width="1600" height="1000" loading="lazy" decoding="async">

<h2>Od hyperfiltrácie k glomerulopatii súvisiacej s obezitou</h2>

<p>Obezita poškodzuje obličky viacerými cestami. Nadbytok viscerálneho tuku vedie k inzulínovej rezistencii, k aktivácii systému renín-angiotenzín-aldosterón a k chronickej zápalovej záťaži. Výsledkom je glomerulová hyperfiltrácia a albuminúria, ktoré patria k prvým prejavom obličkového postihnutia. Pri dlhodobej obezite vzniká glomerulopatia súvisiaca s obezitou (obesity-related glomerulopathy, ORG), často so sekundárnou fokálnou segmentálnou glomerulosklerózou, ktorá klinicky napodobňuje primárnu formu [2,3]. Dôležité je, že redukcia hmotnosti vedie k poklesu hyperfiltrácie a albuminúrie, čo naznačuje čiastočnú reverzibilitu týchto hemodynamických zmien [2,3].</p>

<h2>Čo odporúčajú odborné usmernenia</h2>

<p>Smernica KDIGO 2024 pre hodnotenie a manažment CKD nabáda lekárov, aby ľuďom s CKD a obezitou odporúčali redukciu hmotnosti (Practice Point 3.2.2.4) [4]. Smernica KDIGO 2022 pre diabetes mellitus pri CKD odporúča metformín pri odhadovanej glomerulovej filtrácii (estimated glomerular filtration rate, eGFR) od 30 ml/min/1,73 m², inhibítor sodíkovo-glukózového kotransportéra 2 (SGLT2i) pri eGFR od 20 ml/min/1,73 m² s pokračovaním až do začatia dialýzy alebo transplantácie a ako preferované ďalšie liečivo znižujúce glykémiu agonistu receptorov glukagónu podobného peptidu 1 (GLP-1 RA), ak kombinácia metformínu a inhibítora SGLT2 nestačí na dosiahnutie cieľovej glykémie alebo ju pacient netoleruje [5].</p>

<h2>Čo ukázali veľké randomizované štúdie</h2>

<p>V posledných rokoch pribudli štúdie, ktoré skúšali inkretínové lieky priamo pri obezite. V štúdii STEP 1 (1 961 dospelých s obezitou bez diabetu, 68 týždňov) priniesol semaglutid 2,4 mg týždenne pokles hmotnosti o 14,9 % oproti 2,4 % pri placebe (rozdiel 12,4 percentuálneho bodu, 95% interval spoľahlivosti od 13,4 do 11,5); pokles o najmenej 5 % dosiahlo 86,4 % verzus 31,5 % účastníkov [6]. V štúdii SURMOUNT-1 (2 539 dospelých, 72 týždňov) dosiahol tirzepatid v dávke 15 mg pokles hmotnosti o 20,9 % oproti 3,1 % pri placebe a pokles o najmenej 20 % až 57 % účastníkov oproti 3 % [7].</p>

<div class="table-responsive" role="region" aria-label="Prehľad veľkých randomizovaných štúdií inkretínových liekov pri obezite a CKD" tabindex="0">
<table>
<thead>
<tr><th scope="col">Štúdia</th><th scope="col">Populácia</th><th scope="col">Intervencia a sledovanie</th><th scope="col">Hlavný výsledok</th></tr>
</thead>
<tbody>
<tr><th scope="row">STEP 1 [6]</th><td>1 961 dospelých s obezitou bez diabetu</td><td>semaglutid 2,4 mg/týždeň, 68 týždňov</td><td>pokles hmotnosti o 14,9 % verzus 2,4 % pri placebe</td></tr>
<tr><th scope="row">SURMOUNT-1 [7]</th><td>2 539 dospelých s obezitou bez diabetu</td><td>tirzepatid 15 mg/týždeň, 72 týždňov</td><td>pokles hmotnosti o 20,9 % verzus 3,1 % pri placebe</td></tr>
<tr><th scope="row">SELECT [8]</th><td>17 604 osôb od 45 rokov, BMI od 27, kardiovaskulárne ochorenie, bez diabetu</td><td>semaglutid 2,4 mg/týždeň, priemerné sledovanie 39,8 mesiaca</td><td>závažné kardiovaskulárne príhody 6,5 % verzus 8,0 %, pomer hazardov 0,80 (0,72–0,90)</td></tr>
<tr><th scope="row">FLOW [9]</th><td>3 533 osôb s diabetom 2. typu a CKD</td><td>semaglutid 1,0 mg/týždeň, medián sledovania 3,4 roka</td><td>primárny kompozit obličkových udalostí: pomer hazardov 0,76 (0,66–0,88)</td></tr>
</tbody>
</table>
</div>

<p>Štúdia SELECT ukázala, že u osôb s nadváhou alebo obezitou a preexistujúcim kardiovaskulárnym ochorením bez diabetu znížil semaglutid 2,4 mg týždenne výskyt úmrtia z kardiovaskulárnych príčin, nefatálneho infarktu myokardu alebo nefatálnej cievnej mozgovej príhody z 8,0 % na 6,5 % (pomer hazardov 0,80, 95% interval spoľahlivosti 0,72 až 0,90) [8]. Štúdia FLOW, ktorá zaradila 3 533 osôb s diabetom 2. typu a CKD, priniesla pre nefrológa najdôležitejší výsledok: semaglutid 1,0 mg týždenne znížil riziko kompozitu závažných obličkových udalostí (zlyhanie obličiek, pokles eGFR o najmenej 50 % alebo úmrtie z obličkových alebo kardiovaskulárnych príčin) o 24 % (331 verzus 410 prvých udalostí, pomer hazardov 0,76, 95% interval spoľahlivosti 0,66 až 0,88), spomalil ročný pokles eGFR o 1,16 ml/min/1,73 m², znížil kardiovaskulárnu mortalitu (pomer hazardov 0,71, 0,56 až 0,89), výskyt závažných kardiovaskulárnych príhod (0,82, 0,68 až 0,98) aj celkovú mortalitu (0,80, 0,67 až 0,95) [9].</p>

<p>Tieto výsledky podporuje systematický prehľad 12 randomizovaných štúdií s 17 996 účastníkmi s eGFR pod 60 ml/min/1,73 m²: agonisty GLP-1 receptorov znížili riziko kompozitného obličkového výsledku (pomer šancí 0,85, 0,77 až 0,94), pokles eGFR o viac ako 50 % (pomer šancí 0,72) aj celkovú mortalitu (pomer šancí 0,77, 0,60 až 0,98) [10]. Post hoc analýza štúdií SURMOUNT-1 a SURMOUNT-2 navyše ukázala, že tirzepatid znížil pomer albumínu ku kreatinínu v moči (UACR), a to až do 72. týždňa, bez zmeny eGFR; ide však o neplánovanú analýzu, ktorú treba čítať ako podporný, nie ako konečný dôkaz [11].</p>

<h2>Čo to znamená pre nefrologickú prax</h2>

<p>U každého pacienta s obezitou patria k základnému vyšetreniu BMI, eGFR a UACR, a to aj pri normálnom kreatiníne, pretože hyperfiltrácia a albuminúria sa môžu objaviť skôr než pokles eGFR. Redukcia hmotnosti je sama osebe cieľom: okrem metabolických efektov znižuje hyperfiltráciu a albuminúriu [2,3]. Agonisty GLP-1 receptorov možno v širokom rozsahu eGFR používať bez úpravy dávky; prakticky dôležité sú gastrointestinálne nežiaduce účinky (nauzea, hnačka), ktoré pri nedostatočnom príjme tekutín môžu viesť k dehydratácii a akútnemu poškodeniu obličiek, ďalej kontraindikácia pri osobnej alebo rodinnej anamnéze medulárneho karcinómu štítnej žľazy alebo syndrómu MEN2, zvýšené riziko ochorenia žlčníka a pri krehkých senioroch riziko sarkopénie a malnutrície. Po vysadení liečby sa hmotnosť spravidla vracia, preto treba počítať s dlhodobým užívaním. Pri ťažkej obezite, najmä v kombinácii s diabetom 2. typu a albuminúriou, je na mieste úvaha o bariatrickej chirurgii v komplexnom centre, pretože redukcia hmotnosti po nej dokázateľne znižuje albuminúriu [2,3]. Obezita pritom ovplyvňuje aj rozhodovanie o zaradení na čakaciu listinu na transplantáciu obličky.</p>

<h2>Limity dôkazov</h2>

<p>Veľké štúdie s inkretínovými liekmi financovali ich výrobcovia a ich populácie boli vyberané podľa presných inklúznych kritérií, takže výsledky nemožno automaticky prenášať na všetkých pacientov. Štúdia FLOW bola predčasne ukončená na základe predbežnej analýzy. Systematický prehľad zahŕňal prevažne osoby s diabetom a analýza v štúdiách SURMOUNT bola post hoc. Dôkaz, že samotná redukcia hmotnosti spomaľuje progresiu CKD, pochádza zatiaľ prevažne z observačných štúdií a neplánovaných analýz; FLOW dokazuje renálny prínos liečby semaglutidom, nie izolovanej redukcie hmotnosti.</p>

<h2>Záver</h2>

<p>Obezita je liečiteľný rizikový faktor chronickej choroby obličiek. Súčasné odporúčania a veľké randomizované štúdie podporujú kombináciu úpravy životného štýlu, farmakoterapie agonistami GLP-1 receptorov alebo duálnym agonistom GIP/GLP-1 a vo vybraných prípadoch bariatrickej chirurgie. Pre nefrológa to znamená aktívne vyhľadávať obezitu aj skorú albuminúriu u rizikových pacientov a liečiť obezitu ako integrálnu súčasť starostlivosti o obličky, nie až pri poklese eGFR.</p>

<hr>

<p><small><em><strong>Zdroje:</strong></em></small></p>

<p><small><em>1. NCD Risk Factor Collaboration (NCD-RisC). Worldwide trends in underweight and obesity from 1990 to 2022: a pooled analysis of 3663 population-representative studies with 222 million children, adolescents, and adults. <em>The Lancet</em>. 2024;403(10431):1027–1050. doi: 10.1016/S0140-6736(23)02750-2. <a href="https://pubmed.ncbi.nlm.nih.gov/38432237/" target="_blank" rel="noopener noreferrer">PubMed</a>, <a href="https://doi.org/10.1016/S0140-6736(23)02750-2" target="_blank" rel="noopener noreferrer">DOI</a>.</em></small></p>

<p><small><em>2. Martínez-Montoro JI, Morales E, Cornejo-Pareja I, Tinahones FJ, Fernández-García JC. Obesity-related glomerulopathy: Current approaches and future perspectives. <em>Obesity Reviews</em>. 2022;23(7):e13450. doi: 10.1111/obr.13450. <a href="https://pubmed.ncbi.nlm.nih.gov/35362662/" target="_blank" rel="noopener noreferrer">PubMed</a>, <a href="https://doi.org/10.1111/obr.13450" target="_blank" rel="noopener noreferrer">DOI</a>.</em></small></p>

<p><small><em>3. Herman-Edelstein M, Weinstein T, Chagnac A. Obesity-Related Glomerulopathy: Clinical Management. <em>Seminars in Nephrology</em>. 2021;41(4):358–370. doi: 10.1016/j.semnephrol.2021.06.007. <a href="https://pubmed.ncbi.nlm.nih.gov/34715965/" target="_blank" rel="noopener noreferrer">PubMed</a>, <a href="https://doi.org/10.1016/j.semnephrol.2021.06.007" target="_blank" rel="noopener noreferrer">DOI</a>.</em></small></p>

<p><small><em>4. Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group. KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. <em>Kidney International</em>. 2024;105(4S):S117–S314. doi: 10.1016/j.kint.2023.10.018. <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed</a>, <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI</a>.</em></small></p>

<p><small><em>5. Kidney Disease: Improving Global Outcomes (KDIGO) Diabetes Work Group. KDIGO 2022 Clinical Practice Guideline for Diabetes Management in Chronic Kidney Disease. <em>Kidney International</em>. 2022;102(5S):S1–S127. doi: 10.1016/j.kint.2022.06.008. <a href="https://pubmed.ncbi.nlm.nih.gov/36272764/" target="_blank" rel="noopener noreferrer">PubMed</a>, <a href="https://doi.org/10.1016/j.kint.2022.06.008" target="_blank" rel="noopener noreferrer">DOI</a>.</em></small></p>

<p><small><em>6. Wilding JPH, Batterham RL, Calanna S, Davies M, Van Gaal LF, Lingvay I, McGowan BM, Rosenstock J, Tran MTD, Wadden TA, Wharton S, Yokote K, Zeuthen N, Kushner RF; STEP 1 Study Group. Once-Weekly Semaglutide in Adults with Overweight or Obesity. <em>New England Journal of Medicine</em>. 2021;384(11):989–1002. doi: 10.1056/NEJMoa2032183. <a href="https://pubmed.ncbi.nlm.nih.gov/33567185/" target="_blank" rel="noopener noreferrer">PubMed</a>, <a href="https://doi.org/10.1056/NEJMoa2032183" target="_blank" rel="noopener noreferrer">DOI</a>.</em></small></p>

<p><small><em>7. Jastreboff AM, Aronne LJ, Ahmad NN, Wharton S, Connery L, Alves B, Kiyosue A, Zhang S, Liu B, Bunck MC, Stefanski A; SURMOUNT-1 Investigators. Tirzepatide Once Weekly for the Treatment of Obesity. <em>New England Journal of Medicine</em>. 2022;387(3):205–216. doi: 10.1056/NEJMoa2206038. <a href="https://pubmed.ncbi.nlm.nih.gov/35658024/" target="_blank" rel="noopener noreferrer">PubMed</a>, <a href="https://doi.org/10.1056/NEJMoa2206038" target="_blank" rel="noopener noreferrer">DOI</a>.</em></small></p>

<p><small><em>8. Lincoff AM, Brown-Frandsen K, Colhoun HM, Deanfield J, Emerson SS, Esbjerg S, Hardt-Lindberg S, Hovingh GK, Kahn SE, Kushner RF, Lingvay I, Oral TK, Michelsen MM, Plutzky J, Tornøe CW, Ryan DH; SELECT Trial Investigators. Semaglutide and Cardiovascular Outcomes in Obesity without Diabetes. <em>New England Journal of Medicine</em>. 2023;389(24):2221–2232. doi: 10.1056/NEJMoa2307563. <a href="https://pubmed.ncbi.nlm.nih.gov/37952131/" target="_blank" rel="noopener noreferrer">PubMed</a>, <a href="https://doi.org/10.1056/NEJMoa2307563" target="_blank" rel="noopener noreferrer">DOI</a>.</em></small></p>

<p><small><em>9. Perkovic V, Tuttle KR, Rossing P, Mahaffey KW, Mann JFE, Bakris G, Baeres F, Idorn T, Bosch-Traberg H, Lausvig NL, Pratley R; FLOW Trial Committees and Investigators. Effects of Semaglutide on Chronic Kidney Disease in Patients with Type 2 Diabetes. <em>New England Journal of Medicine</em>. 2024;391(2):109–121. doi: 10.1056/NEJMoa2403347. <a href="https://pubmed.ncbi.nlm.nih.gov/38785209/" target="_blank" rel="noopener noreferrer">PubMed</a>, <a href="https://doi.org/10.1056/NEJMoa2403347" target="_blank" rel="noopener noreferrer">DOI</a>.</em></small></p>

<p><small><em>10. Chen JY, Hsu TW, Liu JH, Pan HC, Lai CF, Yang SY, Wu VC. Kidney and Cardiovascular Outcomes Among Patients With CKD Receiving GLP-1 Receptor Agonists: A Systematic Review and Meta-analysis. <em>American Journal of Kidney Diseases</em>. 2025;85(5):555–569.e1. doi: 10.1053/j.ajkd.2024.11.013. <a href="https://pubmed.ncbi.nlm.nih.gov/39863261/" target="_blank" rel="noopener noreferrer">PubMed</a>, <a href="https://doi.org/10.1053/j.ajkd.2024.11.013" target="_blank" rel="noopener noreferrer">DOI</a>.</em></small></p>

<p><small><em>11. Heerspink JLG, Friedman DJ, Bjornstad P, van Raalte DH, Cherney DZI. Kidney Parameters with Tirzepatide in Obesity with or without Type 2 Diabetes (post hoc analýza štúdií SURMOUNT-1 a SURMOUNT-2). <em>Journal of the American Society of Nephrology</em>. 2025;36(11):2190–2200. doi: 10.1681/ASN.0000000764. <a href="https://pubmed.ncbi.nlm.nih.gov/40512543/" target="_blank" rel="noopener noreferrer">PubMed</a>, <a href="https://doi.org/10.1681/ASN.0000000764" target="_blank" rel="noopener noreferrer">DOI</a>.</em></small></p>

HTML,
];

// ── Vkladanie do databázy ──────────────────────────────────────────────────────

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_obezita-ckd-glp1-nove-dokazy_article',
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
