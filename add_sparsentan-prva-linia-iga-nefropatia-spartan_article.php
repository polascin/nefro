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
    'title' => 'Sparsentan ako prvá liečba IgA nefropatie: priebežné výsledky štúdie SPARTAN',
    'slug' => 'sparsentan-prva-linia-iga-nefropatia-spartan',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'U 12 pacientov s novo diagnostikovanou IgA nefropatiou znížil sparsentan ako prvá liečba proteinúriu za 24 týždňov o 69 % a 58 % dosiahlo úplnú remisiu. Ide o malú pilotnú štúdiu bez kontrolnej skupiny.',
    'content' => <<<'HTML'
<p>V otvorenej štúdii SPARTAN dostalo 12 dospelých s novo diagnostikovanou IgA nefropatiou (IgAN) sparsentan ako prvú liečbu, bez predchádzajúcej blokády systému renín-angiotenzín. Pomer bielkovín a kreatinínu v moči klesol za 24 týždňov o 68,8 % a 58 % pacientov dosiahlo úplnú remisiu proteinúrie. Ide o malú pilotnú štúdiu bez kontrolnej skupiny. [1]</p>
<figure><img src="img/sparsentan-prva-linia-iga-nefropatia-spartan.jpg" width="1600" height="1000" loading="lazy" alt="Biele tablety v otvorenej dávkovacej škatuľke na stole vedľa pohára vody."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Sparsentan je duálny antagonista receptorov pre endotelín a angiotenzín II. V skúšaní PROTECT ho dostávali pacienti s proteinúriou najmenej 1 g/deň napriek maximalizovanej blokáde systému renín-angiotenzín. V porovnaní s irbesartanom spomalil pokles eGFR (odhadovanej glomerulovej filtrácie) o 1,1 ml/min/1,73 m² za rok v chronickej fáze sledovania. [2] Odporúčanie KDIGO 2025 pre IgAN kladie dôraz na rýchle a výrazné zníženie proteinúrie. [3] Otvorenou otázkou zostáva, či sa má sparsentan nasadiť hneď na začiatku namiesto inhibítora systému renín-angiotenzín.</p>
<h2>Metodika</h2>
<p>SPARTAN (NCT04663204) zaraďuje dospelých s biopticky potvrdenou IgAN, odpadom bielkovín v moči najmenej 0,5 g/deň, eGFR najmenej 30 ml/min/1,73 m² a bez inhibítora systému renín-angiotenzín v predchádzajúcich 12 mesiacoch. Liečba je plánovaná na 110 týždňov. Publikácia prináša vopred plánovanú priebežnú analýzu po 24 týždňoch: proteinúriu, eGFR, tlak krvi, hmotnosť, celkovú telesnú vodu, kardiovaskulárne vyšetrenia vrátane magnetickej rezonancie srdca, močové biomarkery a bezpečnosť. [1]</p>
<h2>Výsledky</h2>
<p>Priemerný vek bol 35,8 roka, medián odpadu bielkovín 1,7 g/deň a priemerná eGFR 70,2 ml/min/1,73 m². Pomer bielkovín a kreatinínu v moči klesol o 61,9 % už po 4 týždňoch a po 24 týždňoch bol nižší o 68,8 %. Tlak krvi po úvodnom poklese zostal stabilný, rovnako eGFR, hmotnosť a ukazovatele kardiovaskulárneho rizika. Celková telesná voda klesla. Močové markery zápalu, náboru imunitných buniek a fibrózy rýchlo a trvalo poklesli. [1]</p>
<p>Nežiaducu udalosť malo všetkých 12 pacientov, najčastejšie závrat (6 pacientov). Jeden pacient liečbu ukončil pre hypotenziu. Vyskytli sa dva prípady hyperkaliémie, z ktorých jeden autori hodnotili ako možno súvisiaci so sparsentanom. Edémy ani abnormálne pečeňové testy sa nezaznamenali. [1]</p>
<h2>Interpretácia</h2>
<p>Pokles proteinúrie je veľký a rýchly, no bez kontrolnej skupiny nemožno povedať, o koľko je väčší, než by dosiahol inhibítor systému renín-angiotenzín u pacientov, ktorí ho predtým neužívali. Biomarkery naznačujú účinky nad rámec hemodynamiky, sú však mechanistické, nie klinické výsledky. Závrat u polovice pacientov ukazuje, že začatie liečby pri normálnom tlaku vyžaduje titráciu a sledovanie. [1][2]</p>
<p>Pre klinickú prax SPARTAN nemení odporúčaný postup. Je to signál pre randomizované porovnanie sparsentanu ako liečby prvej línie s inhibítorom systému renín-angiotenzín, s dostatočným počtom pacientov a s obličkovými výsledkami. [1][3]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Dvanásť pacientov, otvorený dizajn, jedno rameno.</li>
<li>Priebežná analýza po 24 týždňoch, dlhodobý vývoj eGFR zatiaľ nie je známy.</li>
<li>Štúdiu financovala spoločnosť Travere Therapeutics, ktorá sparsentan vyrába.</li>
</ul>
<h2>Záver</h2>
<p>Sparsentan ako prvá liečba IgAN znížil proteinúriu približne o 70 % za 24 týždňov pri prijateľnej znášanlivosti. Pilotný charakter štúdie však neumožňuje porovnať tento prístup so štandardnou liečbou. [1]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Chee Kay Cheung, William A Barratt, Sulalita Chaki, Silpa Chinnakotla, Neeraj Dhaun, Matthew P M Graham-Brown, Siân Griffin, Bruce Hendry, Alexandra Howson, Amal A A Jama, Wenjun Ju, Ishika Khan, Radko Komers, Matthias Kretzler, Alex Mercer, Stephanie Moody, Viji Nair, Nadia Nawaz, Kelly Parke, Ian S D Roberts, Matthew Sayer, Smeeta Sinha, Justyna Szklarzewicz, Lisa Willcocks, Jonathan Barratt. Sparsentan as First-Line Treatment in IgAN From SPARTAN. Kidney Int Rep. 2026;11(12):107105. <a href="https://pubmed.ncbi.nlm.nih.gov/42999669/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.ekir.2026.107105" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2026.107105</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2468024926033371" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Brad H Rovin, Jonathan Barratt, Hiddo J L Heerspink, Charles E Alpers, Stewart Bieler, Dong-Wan Chae, Ulysses A Diva, Jürgen Floege, Loreto Gesualdo, Jula K Inrig, Donald E Kohan, Radko Komers, Laura Ann Kooienga, Richard Lafayette, Bart Maes, Robert Małecki, Alex Mercer, Irene L Noronha, Se Won Oh, Chen Au Peh, Manuel Praga, Priscila Preciado, Jai Radhakrishnan, Michelle N Rheault, William E Rote, Sydney C W Tang, Vladimir Tesar, Howard Trachtman, Hernán Trimarchi, James A Tumlin, Muh Geot Wong, Vlado Perkovic, DUPRO steering committee and PROTECT Investigators. Efficacy and safety of sparsentan versus irbesartan in patients with IgA nephropathy (PROTECT): 2-year results from a randomised, active-controlled, phase 3 trial. Lancet. 2023;402(10417):2077-2090. <a href="https://pubmed.ncbi.nlm.nih.gov/37931634/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/S0140-6736(23)02302-4" target="_blank" rel="noopener noreferrer">DOI 10.1016/S0140-6736(23)02302-4</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0140673623023024" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) IgAN and IgAV Work Group, Brad H Rovin, Jonathan Barratt, H Terence Cook, Irene L Noronha, Heather N Reich, Yusuke Suzuki, Sydney C W Tang, Hernán Trimarch, Jürgen Floege. KDIGO 2025 Clinical Practice Guideline for the Management of Immunoglobulin A Nephropathy (IgAN) and Immunoglobulin A Vasculitis (IgAV). Kidney Int. 2025;108(4S):S1-S71. <a href="https://pubmed.ncbi.nlm.nih.gov/40975564/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2025.04.004" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2025.04.004</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253825002790" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'sparsentan-prva-linia-iga-nefropatia-spartan',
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
