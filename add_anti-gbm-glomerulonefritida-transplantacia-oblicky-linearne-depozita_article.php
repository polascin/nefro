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
    'title' => 'Transplantácia obličky po anti-GBM glomerulonefritíde. Kedy lineárne depozity znamenajú recidívu',
    'slug' => 'anti-gbm-glomerulonefritida-transplantacia-oblicky-linearne-depozita',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Pri vyšetrovaní dysfunkcie štepu po Goodpastureovej chorobe treba odlíšiť lineárnu väzbu imunoglobulínu od návratu aktívnej glomerulonefritídy. V transplantačnej kohorte sa tieto nálezy neprekrývali vždy.',
    'content' => <<<'HTML'
<p>Lineárna väzba imunoglobulínu G pozdĺž glomerulovej bazálnej membrány má v biopsii vlastnej obličky pri rýchlo progredujúcej glomerulonefritíde osobitný diagnostický význam. Ak sa rovnaký obraz objaví v transplantovanej obličke človeka, ktorý prekonal Goodpastureovu chorobu, prvou obavou je recidíva. V biopsii štepu však môže byť súčasne prítomná aj iná príčina poklesu funkcie.</p>
<p>V multicentrickej štúdii Cocheovej a spolupracovníkov sa lineárna väzba imunoglobulínu G vyskytla aj pri celulárnej rejekcii bez histologických známok proliferatívnej glomerulonefritídy. Práve tieto nálezy sú pre interpretáciu biopsie prinajmenšom také poučné ako jediná klinicky potvrdená recidíva v súbore. [1]</p>
<h2>Ktorá diagnóza sa má v štepe vrátiť</h2>
<p>Označenie anti-GBM sa v nefrológii používa pre protilátky proti glomerulovej bazálnej membráne, po anglicky glomerular basement membrane. Pri posudzovaní kandidáta na transplantáciu treba poznať obličkový prejav pôvodného ochorenia. Samotný historický údaj o Goodpastureovej chorobe v prepúšťacej správe neposkytne podrobnosti o bioptickom náleze, sérológii ani o priebehu po liečbe. [1, 2]</p>
<p>V dokumentácii má preto zmysel vyhľadať pôvodný histologický opis vrátane imunofluorescencie, výsledky vyšetrenia cirkulujúcich protilátok a dátumy ich odberov. Pri prechode z akútnej hospitalizácie do pravidelnej dialyzačnej liečby sa pozornosť prirodzene sústreďuje na to, či sa ešte obnoví funkcia vlastných obličiek. Pri príprave na transplantáciu nadobúda samostatný význam vývoj protilátok, aj keď je už strata funkcie nezvratná.</p>
<h2>Od ktorého okamihu sa počíta čas do transplantácie</h2>
<p>V odporúčaniach iniciatívy Kidney Disease: Improving Global Outcomes (KDIGO) z roku 2021 sa praktický bod 11.2.7 týka priamo pacientov so zlyhaním obličiek pri anti-GBM chorobe. Transplantáciu odporúča odložiť, kým protilátky proti glomerulovej bazálnej membráne zostávajú nedetekovateľné aspoň šesť mesiacov. [2]</p>
<p>Pre posúdenie splnenia tejto podmienky sa môžu podstatne líšiť tri dátumy. Prvým je začiatok dialyzačnej liečby, druhým ukončenie liečby akútneho ochorenia a tretím prvý doložený negatívny výsledok po predchádzajúcej pozitivite. Trvanie dialyzačnej liečby neposkytuje informáciu o tom, ako dlho už v sére nemožno preukázať protilátky. Jednorazový negatívny výsledok bez starších údajov zas neumožňuje spätne určiť začiatok obdobia negativity.</p>
<p>Časový údaj v odporúčaní sa vzťahuje na vykonanie transplantácie. Nemožno z neho odvodiť potrebu odložiť na rovnaký čas všetky ostatné prípravné vyšetrenia. Ak prichádza do úvahy živý darca, pre plánovanie termínu má veľký význam práve priebežná dostupnosť datovaných sérologických výsledkov príjemcu. Ide o praktickú interpretáciu odporúčania. Samotná kohortová štúdia rôzne čakacie intervaly experimentálne neporovnávala. [1, 2]</p>
<figure><img src="img/anti-gbm-glomerulonefritida-transplantacia-oblicky-linearne-depozita.webp" alt="Schematický detail steny glomerulovej kapiláry so súvislou zelenou líniou pozdĺž bazálnej membrány." width="1600" height="1000" loading="lazy"></figure>
<h2>Ako autori definovali recidívu</h2>
<p>Do retrospektívnej štúdie zaradili 53 pacientov po transplantácii obličky v rokoch 1977 až 2015. Vylúčili systémové vaskulitídy, lupus erythematosus a kryoglobulinémiu. Pri prenose výsledkov na pacienta s prekrývaním viacerých imunologických ochorení preto treba najprv zvážiť, do akej miery zodpovedá študovanej populácii. [1]</p>
<p>Za recidívu považovali návrat klinických prejavov glomerulonefritídy spolu s histologickými známkami proliferatívnej glomerulonefritídy a lineárnou väzbou imunoglobulínu G (IgG) v biopsii. Prítomnosť cirkulujúcich anti-GBM protilátok v čase recidívy nebola povinnou súčasťou definície. Sérologický údaj tu teda plní inú úlohu ako pri časovaní transplantácie. [1]</p>
<p>Rozdiel je podstatný pri spätnom hodnotení prípadov aj pri porovnávaní publikačných údajov. Keby sa za recidívu považovala každá lineárna pozitivita IgG v štepe, do počtu prípadov by vstúpili aj nálezy bez proliferatívnej glomerulonefritídy. Ak by sa naopak bezpodmienečne vyžadovala pozitivita séra, išlo by o prísnejšiu definíciu než tú, ktorú zvolili autori.</p>
<h2>Jediná klinická recidíva a štyri odlišné nálezy</h2>
<p>Po prvej transplantácii zaznamenali autori klinickú recidívu u jedného pacienta, teda u 1,9 % súboru. Došlo k nej päť rokov po transplantácii po vysadení imunosupresív a viedla k strate štepu. Časová súvislosť podporuje úvahu o význame udržiavacej imunosupresie. Jediný prípad však neumožňuje odhadnúť riziko pri znižovaní dávok ani porovnať jednotlivé liečebné režimy. [1]</p>
<p>U štyroch pacientov zistili lineárnu pozitivitu IgG pri celulárnej rejekcii bez histologických známok proliferatívnej glomerulonefritídy. V týchto prípadoch imunofluorescencia zachytila väzbu imunoglobulínu, ale chýbala glomerulová lézia vyžadovaná definíciou recidívy. Zo súbehu s rejekciou nemožno rozhodnúť, či rejekcia priamo vyvolala ukladanie IgG. [1]</p>
<p>Pri konzultácii bioptického nálezu preto záleží aj na presnom znení otázky pre nefropatológa. Okrem distribúcie imunofluorescencie potrebujeme opis glomerulov vo svetelnom mikroskope a zhodnotenie prípadnej rejekcie. K výsledku patrí časový priebeh dysfunkcie štepu, močový nález, aktuálna sérológia a údaj o zmenách imunosupresie. Samotný riadok o lineárnej pozitivite IgG nevysvetľuje, prečo v danom čase stúpol kreatinín.</p>
<h2>Čo možno povedať o prognóze</h2>
<p>Odhadované prežívanie prvého štepu pri cenzorovaní úmrtí dosiahlo po piatich rokoch 88 %, po desiatich 83 % a po pätnástich 79 %. Zodpovedajúce prežívanie pacientov bolo 100 %, 94 % a 89 %. Pri prvom ukazovateli prestáva pacient, ktorý zomrel s fungujúcim štepom, prispievať do ďalšieho sledovania v čase úmrtia. Číslo preto nevyjadruje podiel pôvodných príjemcov, ktorí v uvedenom čase žijú s funkčným štepom. [1]</p>
<p>Súbor zahŕňa dlhé obdobie vývoja transplantačnej medicíny a iba jednu klinickú recidívu. Presnosť odhadu jej frekvencie je obmedzená, hoci výsledky prežívania možno sledovať dlhodobo. V rozhovore s kandidátom na transplantáciu možno oprávnene povedať, že návrat klinicky aktívnej anti-GBM glomerulonefritídy bol v tomto súbore zriedkavý. Ak však po transplantácii vznikne podozrenie na recidívu, o význame lineárnych depozitov rozhoduje celý klinický a histologický obraz. [1]</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><small><em>Sophie Coche, Ben Sprangers, Steven Van Laecke, Laurent Weekers, Vicky De Meyer, Rachel Hellemans, Diego Castanares, Heleen Ameye, Eric Goffin, Nathalie Demoulin, Valentine Gillion, Michel Mourad, Tom Darius, Antoine Buemi, Arnaud Devresse, Nada Kanaan. Recurrence and Outcome of Anti-Glomerular Basement Membrane Glomerulonephritis After Kidney Transplantation. Kidney Int Rep. 2021;6(7):1888-1894. <a href="https://doi.org/10.1016/j.ekir.2021.04.011" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2021.04.011</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34307983/" target="_blank" rel="noopener noreferrer">PubMed 34307983</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2468024921010937" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) Glomerular Diseases Work Group (Brad H. Rovin, Sharon G. Adler, Jonathan Barratt, Frank Bridoux, Kelly A. Burdge, Tak Mao Chan, H. Terence Cook, Fernando C. Fervenza, Keisha L. Gibson, Richard J. Glassock, David R.W. Jayne, Vivekanand Jha, Adrian Liew, Zhi-Hong Liu, Juan Manuel Mejía-Vilet, Carla M. Nester, Jai Radhakrishnan, Elizabeth M. Rave, Heather N. Reich, Pierre Ronco, Jan-Stephan F. Sanders, Sanjeev Sethi, Yusuke Suzuki, Sydney C.W. Tang, Vladimir Tesar, Marina Vivarelli, Jack F.M. Wetzels, Jürgen Floege). KDIGO 2021 Clinical Practice Guideline for the Management of Glomerular Diseases. Kidney Int. 2021;100(4S):S1-S276. <a href="https://doi.org/10.1016/j.kint.2021.05.021" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2021.05.021</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34556256/" target="_blank" rel="noopener noreferrer">PubMed 34556256</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253821005627" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_anti-gbm-glomerulonefritida-transplantacia-oblicky-linearne-depozita_article',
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
