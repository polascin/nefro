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
    'title' => 'Transplantácia obličky v noci a cez víkend: metaanalýza 169 429 príjemcov',
    'slug' => 'transplantacia-oblicky-v-noci-cez-vikend-metaanalyza',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Metaanalýza 15 observačných kohort nezistila horšie prežívanie pacienta ani štepu, viac rejekcií ani oneskorenú funkciu štepu po transplantácii obličky v noci alebo cez víkend.',
    'content' => <<<'HTML'
<p>Systematický prehľad a metaanalýza 15 observačných kohort so 169 429 príjemcami obličky nezistili, že by transplantácia v noci alebo cez víkend bola spojená s horším prežívaním pacienta či štepu, častejšou rejekciou alebo oneskorenou funkciou štepu. Istota dôkazov bola veľmi nízka až stredná. [1]</p>
<figure><img src="img/transplantacia-oblicky-v-noci-cez-vikend-metaanalyza.jpg" width="1600" height="1000" loading="lazy" alt="Osvetlená prázdna operačná sála v noci, pohľad cez okno z tmavej chodby."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Transplantácia obličky od zosnulého darcu sa často uskutočňuje mimo pracovného času, lebo odklad predlžuje studenú ischémiu. Proti tomu stojí obava z únavy operačného tímu a z menšieho personálneho zabezpečenia v noci. Jednocentrová analýza 633 transplantácií z roku 2012 zistila v nočnej kohorte menej cievnych komplikácií, ale viac urologických komplikácií pri operácii medzi 3. a 6. hodinou ráno. Prežívanie pacienta a štepu sa počas roka nelíšilo. [2]</p>
<h2>Metodika</h2>
<p>Autori prehľadali PubMed, Scopus, Cochrane Library a Web of Science do 6. marca 2026 (PROSPERO CRD420261340473). Zahrnuli porovnávacie štúdie dospelých príjemcov rozdelených podľa dennej doby (deň oproti noci) alebo dňa v týždni (pracovný deň oproti víkendu). Primárnymi výsledkami boli mortalita do roka, zlyhanie štepu po roku a po piatich rokoch, akútna rejekcia a oneskorená funkcia štepu. Pomery rizík a rozdiely priemerov sa spájali modelmi s náhodnými efektmi. Riziko skreslenia sa hodnotilo nástrojom ROBINS-I a istota dôkazov metódou GRADE. [1]</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Transplantácia obličky cez deň oproti noci a cez týždeň oproti víkendu" tabindex="0">
<table>
<thead><tr><th scope="col">Výsledok</th><th scope="col">Deň oproti noci, RR (95 % IS)</th><th scope="col">Pracovný deň oproti víkendu, RR (95 % IS)</th></tr></thead>
<tbody>
<tr><th scope="row">Mortalita do 1 roka</th><td>1,03 (0,48 až 2,24)</td><td>neuvádza sa</td></tr>
<tr><th scope="row">Zlyhanie štepu do 1 roka</th><td>1,09 (0,77 až 1,52)</td><td>1,01 (0,94 až 1,09)</td></tr>
<tr><th scope="row">Zlyhanie štepu do 5 rokov</th><td>0,67 (0,29 až 1,55)</td><td>neuvádza sa</td></tr>
<tr><th scope="row">Akútna rejekcia</th><td>1,14 (0,91 až 1,43)</td><td>1,00 (0,97 až 1,03)</td></tr>
<tr><th scope="row">Oneskorená funkcia štepu</th><td>0,94 (0,87 až 1,03)</td><td>1,01 (0,99 až 1,03)</td></tr>
</tbody>
</table>
</div>
<p>Sekundárne výsledky sa podľa časovania nelíšili, s výnimkou menej častých komplikácií rany po dennej operácii (RR 0,68; 0,49 až 0,95). Táto asociácia bola krehká a zmizla po vylúčení jednej štúdie. Dvanásť kohort malo vážne riziko skreslenia. Istota dôkazov bola veľmi nízka pre mortalitu, nízka pre zlyhanie štepu a rejekciu a stredná pre oneskorenú funkciu štepu. [1]</p>
<h2>Interpretácia</h2>
<p>Pre transplantačné centrá výsledok podporuje prax, v ktorej sa operácia neodkladá len preto, aby sa uskutočnila cez deň, ak by sa tým predĺžila studená ischémia. Neprítomnosť rozdielu však nie je dôkazom rovnocennosti. Intervaly spoľahlivosti pre mortalitu a päťročné zlyhanie štepu sú široké a pozorovacie štúdie môžu skresľovať výber: v noci sa môžu operovať iné typy darcov a príjemcov ako cez deň. [1]</p>
<p>Zlyhanie štepu nie je jediný dôležitý výsledok. Bezpečnosť nočnej práce závisí od organizácie centra, odpočinku tímu a dostupnosti intervenčnej rádiológie. Tieto faktory metaanalýza zachytiť nemôže a jednotlivé centrá ich musia hodnotiť samy. [1][2]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Len observačné kohorty, prevažne s vážnym rizikom skreslenia.</li>
<li>Rôzne definície „noci“ a „víkendu“ medzi štúdiami.</li>
<li>Prevažne transplantácie od zosnulých darcov; výsledky sa netýkajú plánovaných transplantácií od žijúcich darcov.</li>
<li>Článok vychádza z abstraktu, plný text nebol dostupný.</li>
</ul>
<h2>Záver</h2>
<p>Dostupné observačné dôkazy nenaznačujú, že transplantácia obličky v noci alebo cez víkend zhoršuje výsledky pacienta či štepu. Samotné časovanie operácie preto nie je dôvodom na rutinný odklad, ak by predĺžil studenú ischémiu. [1]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Ayham Mohammad Hussein, Bara M Hammadeh, Ayham Asassfeh, Ghina Yaghi, Dana Suboh, Ahmed Nabhan, Anas Albattikhi, Yazan Al-Adwan, Matthew Cooper, Badi Rawashdeh. Does It Matter When a Kidney Is Transplanted? In-Hours Versus out-of-Hours Outcomes in 169 429 Recipients: A Systematic Review, Meta-Analysis, and Meta-Regression. Clin Transplant. 2026;40(12):e70775. <a href="https://pubmed.ncbi.nlm.nih.gov/43159135/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1111/ctr.70775" target="_blank" rel="noopener noreferrer">DOI 10.1111/ctr.70775</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/ctr.70775" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Tavis M Shaw, Bonnie E Lonze, Eyob L Feyssa, Dorry L Segev, Noah May, Afshin Parsikia, Stalin Campos, Kamran Khanmoradi, Radi F Zaki, Jorge A Ortiz. Operative start times and complications after kidney transplantation. Clin Transplant. 2012;26(3):E177-83. <a href="https://pubmed.ncbi.nlm.nih.gov/22563648/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1111/j.1399-0012.2012.1622.x" target="_blank" rel="noopener noreferrer">DOI 10.1111/j.1399-0012.2012.1622.x</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/j.1399-0012.2012.1622.x" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'transplantacia-oblicky-v-noci-cez-vikend-metaanalyza',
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
