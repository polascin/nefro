<?php

// Ochrana – len admin alebo CLI
if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

$articles = [[
    'title' => 'Finerenón pri IgA nefropatii: čo ukazuje deväť retrospektívnych štúdií',
    'slug' => 'finerenon-iga-nefropatia-systematicky-prehlad',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Systematický prehľad 937 pacientov naznačuje krátkodobý pokles proteinúrie po pridaní finerenónu. Všetky štúdie boli retrospektívne a randomizované údaje pre IgA nefropatiu chýbajú.',
    'content' => <<<'HTML'
<p>Systematický prehľad deviatich retrospektívnych štúdií s 937 dospelými s IgA nefropatiou naznačuje, že pridanie finerenónu k blokáde systému renín-angiotenzín znižuje proteinúriu počas troch až šiestich mesiacov. Rozdiel oproti kontrolám sa pohyboval od 12,6 % do 33,6 %. Žiadna zo štúdií nemala nízke riziko skreslenia a randomizované údaje pre IgA nefropatiu zatiaľ chýbajú. [1]</p>
<figure><img src="img/finerenon-iga-nefropatia-systematicky-prehlad.jpg" width="1600" height="1000" loading="lazy" alt="Histologický rez obličkovým tkanivom vo farbení hematoxylínom a eozínom."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Prečo sa finerenón pri IgA nefropatii skúša</h2>
<p>Pretrvávajúca proteinúria je pri IgA nefropatii spojená s rizikom progresie a je hlavným cieľom liečby. Odporúčanie KDIGO z roku 2025 cieľ sprísnilo: odporúča dosiahnuť proteinúriu pod 0,5 g/deň, ideálne pod 0,3 g/deň, so stabilnou glomerulovou filtráciou. [2]</p>
<p>KDIGO 2025 zároveň zaviedlo dvojitú koncepciu liečby. Prvou zložkou sú postupy, ktoré obmedzujú tvorbu patogénneho IgA a imunokomplexov, teda budezonid s cieleným uvoľňovaním, znížená dávka systémových kortikosteroidov a u čínskych pacientov mykofenolát mofetil. Druhou zložkou je liečba dôsledkov už vzniknutej straty nefrónov: úprava životného štýlu, blokátory systému renín-angiotenzín, inhibítory SGLT2 a duálne antagonisty endotelínového a angiotenzínového receptora. [2] Finerenón, nesteroidový antagonista mineralokortikoidového receptora, medzi menovanými postupmi nie je.</p>
<p>Biologické zdôvodnenie vychádza z predpokladu, že aktivácia mineralokortikoidového receptora prispieva k zápalu a fibróze obličky aj nezávisle od krvného tlaku. Pri diabetickej chorobe obličiek je finerenón podložený veľkými randomizovanými skúšaniami. V skúšaní CONFIDENCE u pacientov s CKD a diabetom 2. typu znížila kombinácia finerenónu s empagliflozínom pomer albumínu ku kreatinínu v moči o 29 % viac než samotný finerenón a o 32 % viac než samotný empagliflozín. [3] Prenos týchto údajov na IgA nefropatiu však nie je samozrejmý.</p>
<h2>Metodika prehľadu</h2>
<p>Yang, Chen a Xiong prehľadali databázy PubMed a Embase od ich vzniku do 10. marca 2026. Zaradili štúdie s dospelými pacientmi s IgA nefropatiou, ktoré uvádzali účinnosť alebo bezpečnosť finerenónu. Údaje extrahovali a riziko skreslenia hodnotili dvaja posudzovatelia nezávisle. Abstrakt neuvádza metaanalytické spojenie výsledkov, výsledky sú prezentované ako rozpätia. [1]</p>
<h2>Výsledky</h2>
<p>Zaradených bolo deväť retrospektívnych štúdií s 937 účastníkmi. Štyri porovnávali finerenón s blokátorom systému renín-angiotenzín oproti samotnému blokátoru, dve opisovali finerenón so súbežným inhibítorom SGLT2 a tri boli jednoramenné. Žiadna štúdia nemala nízke riziko skreslenia. [1]</p>
<p>V kontrolovaných štúdiách sa proteinúria počas troch až šiestich mesiacov pri finerenóne zmenila o −15,4 % až −54,6 %, v kontrolných skupinách o −32,5 % až +18,2 %. Rozdiel medzi skupinami sa pohyboval od −12,6 % do −33,6 %. Pokles proteinúrie bol podľa autorov výraznejší pri kombinácii s inhibítorom SGLT2. Odhadovaná glomerulová filtrácia zostala v krátkodobom sledovaní stabilná a hlásený výskyt hyperkaliémie sa pohyboval od 0 % do 22,7 %. [1]</p>
<h2>Ako silné sú tieto dôkazy</h2>
<p>Dôkaz je slabý a autori to v hodnotení rizika skreslenia priznávajú. Retrospektívne štúdie trpia skreslením indikáciou: finerenón dostávali pacienti, ktorých lekár považoval za vhodných, napríklad so zachovanou funkciou obličiek a normálnym draslíkom. Kontrolné skupiny mohli mať odlišnú intenzitu ostatnej liečby. Zmena proteinúrie o +18,2 % v jednej z kontrol ukazuje, aké rôznorodé môžu byť porovnávané skupiny.</p>
<p>Proteinúria je pri IgA nefropatii akceptovaný náhradný ukazovateľ, no tri až šesť mesiacov sledovania nič nehovorí o dlhodobom vývoji glomerulovej filtrácie. Rozpätie hyperkaliémie od 0 % do 22,7 % je široké a odráža rôzne definície, populácie a súbežnú liečbu. Už horná hodnota rozpätia znamená, že pri takejto liečbe treba draslík sledovať dôsledne.</p>
<p>Výrazný pokles proteinúrie pri kombinácii so SGLT2 inhibítorom je zlučiteľný s výsledkami pri diabetickej chorobe obličiek [3], ale opiera sa len o dve štúdie a nie je výsledkom priameho porovnania.</p>
<p>Záver autorov, že finerenón prináša klinicky významné krátkodobé zníženie proteinúrie s prijateľnou bezpečnosťou, je pri tejto kvalite dôkazov formulovaný optimisticky. Presnejšie je povedať, že údaje sú zlučiteľné s takým účinkom a odôvodňujú randomizované skúšanie.</p>
<h2>Čo z toho vyplýva pre prax</h2>
<p>Pacient s IgA nefropatiou a pretrvávajúcou proteinúriou má mať najprv optimalizované postupy, ktoré KDIGO 2025 výslovne uvádza: maximálne tolerovanú blokádu systému renín-angiotenzín, inhibítor SGLT2, zváženie duálneho antagonistu endotelínového a angiotenzínového receptora a liečbu zameranú na tvorbu patogénneho IgA podľa rizika. [2] Finerenón pri IgA nefropatii predstavuje použitie mimo registrovanej indikácie bez randomizovaného dôkazu pre túto diagnózu.</p>
<p>Ak sa ho lekár v individuálnej situácii rozhodne použiť, z dostupných údajov vyplýva potreba sledovať draslík a funkciu obličiek a hodnotiť odpoveď na proteinúrii po niekoľkých mesiacoch. Toto je klinický úsudok, nie odporúčanie vyplývajúce zo štúdií.</p>
<h2>Záver</h2>
<p>Deväť retrospektívnych štúdií naznačuje, že finerenón môže pri IgA nefropatii krátkodobo znížiť proteinúriu, výraznejšie v kombinácii s inhibítorom SGLT2. Kvalita dôkazov je nízka, sledovanie krátke a výskyt hyperkaliémie premenlivý. Na zaradenie finerenónu do liečby IgA nefropatie treba randomizované skúšanie s dlhodobými obličkovými výsledkami.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Changyuan Yang, Pei Chen, Jiachuan Xiong. Finerenone in IgA nephropathy: a systematic review of real-world studies. J Nephrol. 2026;39(9):1945-1948. <a href="https://pubmed.ncbi.nlm.nih.gov/42811736/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/joneph/aajag228" target="_blank" rel="noopener noreferrer">DOI 10.1093/joneph/aajag228</a> · <a href="https://academic.oup.com/joneph/article/39/9/1945/8850432" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Jürgen Floege, Jonathan Barratt, H Terence Cook, Irene L Noronha, Heather N Reich, Yusuke Suzuki, Sydney C W Tang, Hernán Trimarchi, Ethan M Balk, Craig E Gordon, Gaelen P Adam, Marcello A Tonelli, Amy Earley, Brad H Rovin. Executive summary of the KDIGO 2025 Clinical Practice Guideline for the Management of Immunoglobulin A Nephropathy (IgAN) and Immunoglobulin A Vasculitis (IgAV). Kidney Int. 2025;108(4):548-554. <a href="https://pubmed.ncbi.nlm.nih.gov/40975525/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2025.04.003" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2025.04.003</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253825002789" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Rajiv Agarwal, Jennifer B Green, Hiddo J L Heerspink, Johannes F E Mann, Janet B McGill, Amy K Mottl, Julio Rosenstock, Peter Rossing, Muthiah Vaduganathan, Meike Brinker, Robert Edfors, Na Li, Markus F Scheerer, Charlie Scott, Masaomi Nangaku, CONFIDENCE Investigators. Finerenone with Empagliflozin in Chronic Kidney Disease and Type 2 Diabetes. N Engl J Med. 2025;393(6):533-543. <a href="https://pubmed.ncbi.nlm.nih.gov/40470996/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa2410659" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2410659</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2410659" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'finerenon-iga-nefropatia-systematicky-prehlad',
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
