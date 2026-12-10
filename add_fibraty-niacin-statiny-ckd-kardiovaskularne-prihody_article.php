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
    'title' => 'Fibráty, niacín a statíny pri CKD: kardiovaskulárne udalosti u veteránov',
    'slug' => 'fibraty-niacin-statiny-ckd-kardiovaskularne-prihody',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Začatie fibrátu bolo pri novej CKD spojené s o 7 % nižším rizikom kardiovaskulárnych udalostí ako začatie statínu, najmä pre menej srdcového zlyhania. Ide o observačné údaje a statín zostáva prvou voľbou.',
    'content' => <<<'HTML'
<p>Emulácia cieľového skúšania u 46 904 amerických veteránov s novou chronickou chorobou obličiek (CKD) zistila, že začatie fibrátu bolo spojené s o 7 % nižším rizikom závažných kardiovaskulárnych udalostí (MACE) ako začatie statínu. Rozdiel vysvetľovalo najmä menej hospitalizácií pre srdcové zlyhanie. Niacín sa od statínu nelíšil. Ide o observačné údaje. [1]</p>
<figure><img src="img/fibraty-niacin-statiny-ckd-kardiovaskularne-prihody.jpg" width="1600" height="1000" loading="lazy" alt="Kapsuly a tablety rôznych farieb rozsypané na bielej podložke."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Pri CKD je typická aterogénna dyslipidémia s vysokými triacylglycerolmi a nízkym HDL cholesterolom. Odporúčanie KDIGO 2024 pre CKD stavia hypolipidemickú liečbu na statínoch, ku ktorým sa podľa potreby pridáva ezetimib. [3] Randomizované dôkazy o liečbe zameranej na triacylglyceroly sú sklamaním: v skúšaní PROMINENT u 10 497 pacientov s diabetom 2. typu znížil pemafibrát triacylglyceroly o 26 %, kardiovaskulárne udalosti však neznížil (HR 1,03). Častejšie boli obličkové nežiaduce udalosti a venózny tromboembolizmus. [2]</p>
<h2>Metodika</h2>
<p>Z národnej kohorty 3 562 882 veteránov vybrali autori pacientov s novo vzniknutou CKD bez náhrady funkcie obličiek, ktorí začali užívať fibrát, niacín alebo statín. MACE zahŕňali akútny infarkt myokardu, ischemickú cievnu mozgovú príhodu, srdcové zlyhanie a úmrtie z akejkoľvek príčiny. Analýza používala Coxove modely upravené o vstupné charakteristiky a sledovanie až 10 rokov. Najčastejším fibrátom bol gemfibrozil. [1]</p>
<h2>Výsledky</h2>
<p>Počas mediánu sledovania 3,7 roka malo MACE 16 191 pacientov. Pri porovnaní so statínom bol pomer rizík pre fibrát 0,93 (95 % IS 0,86 až 0,99) a pre niacín 1,03 (0,95 až 1,12). Pre srdcové zlyhanie bol pomer rizík pri fibráte 0,87 (0,78 až 0,96). V porovnaní so statínmi vysokej intenzity sa riziko MACE pri fibrátoch nelíšilo. [1]</p>
<p>Skupiny sa výrazne odlišovali. Používatelia fibrátov boli mladší, mali normálny LDL cholesterol, najvyššie triacylglyceroly a častejšie diabetes. Používatelia statínov mali častejšie periférne cievne ochorenie, demenciu a nádory. [1]</p>
<h2>Interpretácia</h2>
<p>Malý rozdiel vedený srdcovým zlyhaním, a nie aterosklerotickými udalosťami, zodpovedá skôr reziduálnemu skresleniu výberom pacientov než špecifickému účinku fibrátu. Pacient s normálnym LDL cholesterolom a hypertriacylglycerolémiou, ktorý dostane fibrát, je iný pacient ako ten, komu lekár predpíše statín. [1]</p>
<p>Štúdia preto nemení prax: základom kardiovaskulárnej prevencie pri CKD zostáva statín. Fibrát má zmysel najmä pri výraznej hypertriacylglycerolémii, s úpravou dávky podľa eGFR a so sledovaním kreatinínu. [1][2][3]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Observačná štúdia s pravdepodobným reziduálnym skreslením napriek emulácii cieľového skúšania.</li>
<li>Prevažne muži veteráni, obmedzená prenosnosť na iné populácie.</li>
<li>Úmrtie z akejkoľvek príčiny v kompozite MACE, malý absolútny rozdiel.</li>
</ul>
<h2>Záver</h2>
<p>Začatie fibrátu bolo pri CKD spojené s mierne nižším rizikom MACE ako začatie statínu, najmä pre menej prípadov srdcového zlyhania. Randomizované dôkazy však prínos liečby zameranej na triacylglyceroly nepotvrdzujú a statín zostáva prvou voľbou. [1][2][3]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Mohammad Abdullah Al Zubair Naim, Fridtjof Thomas, Elani Streja, Robert Lowell Davis, Kamyar Kalantar-Zadeh, Keiichi Sumida, Csaba P Kovesdy. Cardiovascular Outcomes of Triglyceride-Targeting Lipid-Lowering Therapies in Patients with CKD. Kidney Int Rep. 2026;11(12):107116. <a href="https://pubmed.ncbi.nlm.nih.gov/43022087/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.ekir.2026.107116" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2026.107116</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2468024926033486" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Aruna Das Pradhan, Robert J Glynn, Jean-Charles Fruchart, Jean G MacFadyen, Elaine S Zaharris, Brendan M Everett, Stuart E Campbell, Ryu Oshima, Pierre Amarenco, Dirk J Blom, Eliot A Brinton, Robert H Eckel, Marshall B Elam, João S Felicio, Henry N Ginsberg, Assen Goudev, Shun Ishibashi, Jacob Joseph, Tatsuhiko Kodama, Wolfgang Koenig, Lawrence A Leiter, Alberto J Lorenzatti, Boris Mankovsky, Nikolaus Marx, Børge G Nordestgaard, Dénes Páll, Kausik K Ray, Raul D Santos, Handrean Soran, Andrey Susekov, Michal Tendera, Koutaro Yokote, Nina P Paynter, Julie E Buring, Peter Libby, Paul M Ridker, PROMINENT Investigators. Triglyceride Lowering with Pemafibrate to Reduce Cardiovascular Risk. N Engl J Med. 2022;387(21):1923-1934. <a href="https://pubmed.ncbi.nlm.nih.gov/36342113/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa2210645" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2210645</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2210645" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group. KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney Int. 2024;105(4S):S117-S314. <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253823007664" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'fibraty-niacin-statiny-ckd-kardiovaskularne-prihody',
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
