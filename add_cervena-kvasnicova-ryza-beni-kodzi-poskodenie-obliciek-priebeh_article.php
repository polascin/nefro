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
    'title' => 'Poškodenie obličiek po doplnkoch s červenou kvasnicovou ryžou: priebeh 190 pacientov',
    'slug' => 'cervena-kvasnicova-ryza-beni-kodzi-poskodenie-obliciek-priebeh',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Fanconiho syndróm po doplnkoch s červenou kvasnicovou ryžou sa zväčša upravil do 120 dní. Glomerulová filtrácia však u dvoch tretín pacientov zostala pod 60 ml/min/1,73 m².',
    'content' => <<<'HTML'
<p>Japonská celoštátna kohorta 190 pacientov s poškodením obličiek po konkrétnych doplnkoch výživy s červenou kvasnicovou ryžou (beni-kódži) ukázala, že porucha proximálneho tubulu typu Fanconiho syndrómu sa upravila zväčša do 120 dní. Glomerulová filtrácia sa však po rýchlom zlepšení ustálila pod 60 ml/min/1,73 m² a do 540 dní sa nad túto hranicu dostala len tretina pacientov. [1]</p>
<figure><img src="img/cervena-kvasnicova-ryza-beni-kodzi-poskodenie-obliciek-priebeh.jpg" width="1600" height="1000" loading="lazy" alt="Miska s červenou kvasnicovou ryžou a kapsuly doplnku výživy na drevenom stole."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Na prelome rokov 2023 a 2024 sa v Japonsku objavili prípady poškodenia obličiek po tabletách s červenou kvasnicovou ryžou od jedného výrobcu, užívaných na zníženie cholesterolu. Prvý celoštátny prieskum japonských nefrológov zahrnul 192 pacientov. Až 94,1 % malo eGFR pod 60 ml/min/1,73 m² a laboratórne nálezy zodpovedali Fanconiho syndrómu: hypokaliémia, hypofosfatémia, hypourikémia, glykozúria a metabolická acidóza. Kreatínkináza nebola zvýšená, rabdomyolýza teda príčinou nebola. [2]</p>
<p>Nefrotoxický citrinín, známa kontaminácia červenej kvasnicovej ryže, sa v postihnutých šaržiach nenašiel. Ako pravdepodobná príčina sa ukázala kyselina puberulová. Experimentálna práca zistila, že toxické šarže aj čistá kyselina puberulová poškodzujú mitochondrie buniek proximálneho tubulu a vedú k ich smrti a fibróze. [3]</p>
<h2>Metodika</h2>
<p>Nadväzujúca kohortová štúdia hodnotila pacientov hlásených lekármi cez sieť Japonskej nefrologickej spoločnosti. Po vyčistení údajov zostalo 190 pacientov. Vývoj eGFR a tubulárnych parametrov opísali zmiešané modely so splajnami, pravdepodobnosť dosiahnutia cieľových hodnôt odhadla Kaplanova a Meierova metóda. [1]</p>
<p>Postihnuté boli prevažne ženy (68 %), väčšinou vo veku 50 až 69 rokov. Pridružené ochorenia boli zriedkavé: hypertenzia 18 %, predchádzajúce ochorenie obličiek 9 % a diabetes 5 %. Medián eGFR pri prvom vyšetrení bol 29,2 ml/min/1,73 m² a 52 % pacientov malo hodnotu pod 30. Medián pomeru bielkoviny a kreatinínu v moči bol 1,6 g/g. [1]</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Priebeh poškodenia obličiek po doplnkoch s červenou kvasnicovou ryžou" tabindex="0">
<table>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">Hodnota</th></tr></thead>
<tbody>
<tr><th scope="row">Medián eGFR pri prvom vyšetrení (IQR)</th><td>29,2 (17,3 až 40,7) ml/min/1,73 m²</td></tr>
<tr><th scope="row">Zlepšenie eGFR</th><td>rýchle do 60 dní, potom plató pod 60 ml/min/1,73 m²</td></tr>
<tr><th scope="row">eGFR ≥ 60 ml/min/1,73 m² do 540. dňa (pri vstupnej eGFR &lt; 60)</th><td>33 % (25 až 44 %)</td></tr>
<tr><th scope="row">Úprava tubulárnych porúch do 120. dňa</th><td>≥ 80 % pacientov</td></tr>
<tr><th scope="row">Akútna dialýza</th><td>6 pacientov, z toho 1 trvalo</td></tr>
</tbody>
</table>
</div>
<p>Hypokaliémia, metabolická acidóza, hypourikémia, hypofosfatémia, glykozúria aj proteinúria sa upravili rýchlo. Analýzy citlivosti pre rozdielnu dĺžku sledovania dali podobné trajektórie. [1]</p>
<h2>Interpretácia</h2>
<p>Hlavným klinickým odkazom je rozpor medzi tubulárnou a glomerulovou obnovou. Normalizácia kália, fosfátu a acidobázickej rovnováhy nesignalizuje, že sa obličky zotavili. U dvoch tretín pacientov pretrváva znížená eGFR, ktorá zodpovedá chronickej chorobe obličiek a vyžaduje dlhodobé sledovanie. Autori pripomínajú skúsenosť s nefropatiou z kyseliny aristolochovej, pri ktorej sa neskoré následky vrátane nádorov objavili až po rokoch. [1]</p>
<p>Pre prax mimo Japonska je dôležitý aj všeobecný odkaz. Doplnky výživy podliehajú menej prísnej regulácii ako lieky a ich zloženie sa môže medzi šaržami meniť. Pri nevysvetlenom akútnom poškodení obličiek s glykozúriou pri normálnej glykémii, hypofosfatémiou a hypourikémiou treba cielene zisťovať užívanie doplnkov. [1][2]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Kohorta hlásená lekármi; ľahšie prípady mohli uniknúť.</li>
<li>Rozdielna dĺžka a hustota sledovania medzi pacientmi.</li>
<li>Sledovanie do 540 dní nestačí na posúdenie dlhodobej prognózy.</li>
</ul>
<h2>Záver</h2>
<p>Poškodenie obličiek po konkrétnych doplnkoch s červenou kvasnicovou ryžou sa prejavilo Fanconiho syndrómom, ktorý sa zväčša upravil do štyroch mesiacov. Glomerulová filtrácia však u väčšiny pacientov zostala znížená, preto potrebujú dlhodobé nefrologické sledovanie. [1][2][3]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Yohei Doi, Maki Shinzawa, Isao Matsui, Masaomi Nangaku, Yoshitaka Isaka, Collaborators. Clinical Course of Kidney Injury Associated With Specific Red Yeast Rice-Containing Supplements. Kidney Int Rep. 2026;11(12):107107. <a href="https://pubmed.ncbi.nlm.nih.gov/42985088/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.ekir.2026.107107" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2026.107107</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2468024926033395" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Maki Shinzawa, Isao Matsui, Yohei Doi, Ayumi Matsumoto, Atsushi Takahashi, Masaomi Nangaku, Yoshitaka Isaka, Collaborators. A nationwide questionnaire study evaluated kidney injury associated with Beni-koji tablets in Japan. Kidney Int. 2025;107(3):530-540. <a href="https://pubmed.ncbi.nlm.nih.gov/39708997/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2024.11.027" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2024.11.027</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253824009098" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Yuta Sekiguchi, Makiko Mori, Haruka Maruyama, Yuki Nakao, Hiroaki Kikuchi, Shintaro Mandai, Fumiaki Ando, Koichiro Susa, Takayasu Mori, Yuma Waseda, Soichiro Yoshida, Yasuhisa Fujii, Wakana Shoda, Daiei Takahashi, Rei Okazaki, Kenji Ikeda, Tetsuya Yamada, Eisei Sohara, Shinichi Uchida, Yutaro Mori. The Pathophysiological Mechanism of Beni-koji Choleste-Help or Puberulic Acid-Induced Kidney Injury. Kidney Int Rep. 2026;11(4):103793. <a href="https://pubmed.ncbi.nlm.nih.gov/41732753/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.ekir.2026.103793" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2026.103793</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2468024926000240" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'cervena-kvasnicova-ryza-beni-kodzi-poskodenie-obliciek-priebeh',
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
