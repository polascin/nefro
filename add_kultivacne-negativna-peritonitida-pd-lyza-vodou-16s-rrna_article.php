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
    'title' => 'Kultivačne negatívna peritonitída pri PD: lýza výpustku vodou a sekvenovanie 16S rRNA',
    'slug' => 'kultivacne-negativna-peritonitida-pd-lyza-vodou-16s-rrna',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Lýza dialyzačného výpustku vodou a väčší objem vzorky znížili podiel kultivačne negatívnej peritonitídy z 33 na 20 %. Sekvenovanie 16S rRNA záchyt vyvolávateľa významne nezlepšilo.',
    'content' => <<<'HTML'
<p>Projekt zlepšovania kvality v londýnskom centre peritoneálnej dialýzy (PD) znížil podiel kultivačne negatívnych peritonitíd z 33 na 20 % (p &lt; 0,01). Pomohlo zavedenie lýzy buniek dialyzačného výpustku vodou a väčší objem kultivovanej vzorky. Sekvenovanie génu 16S rRNA vo vzorkách, ktoré zostali kultivačne negatívne, záchyt patogénov významne nezlepšilo. [1]</p>
<figure><img src="img/kultivacne-negativna-peritonitida-pd-lyza-vodou-16s-rrna.jpg" width="1600" height="1000" loading="lazy" alt="Kultivačné fľaštičky a vak s výpustkom na stole mikrobiologického laboratória."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Peritonitída spojená s PD je hlavnou infekčnou komplikáciou metódy a častou príčinou prechodu na hemodialýzu. Odporúčania ISPD 2022 stanovili cieľ celkovej incidencie peritonitídy najviac 0,40 epizódy na rok rizika a revidovali odporúčania na empirickú antibiotickú liečbu aj na liečbu podľa vyvolávateľa. [2] Pri kultivačne negatívnej peritonitíde lekár nepozná vyvolávateľa, nemôže liečbu zúžiť a nemá podklad na analýzu príčiny. Empirické pokrytie grampozitívnych aj gramnegatívnych baktérií sa preto podáva 14 dní a gramnegatívne pokrytie sa vysadzuje podľa klinickej odpovede. [1]</p>
<h2>Metodika</h2>
<p>Centrum v rokoch 2018 až 2021 zaznamenalo 336 epizód peritonitídy. V súlade s odporúčaniami ISPD zaviedlo v roku 2018 zmenu laboratórneho postupu: krok lýzy buniek výpustku vodou a väčší objem vzorky na kultiváciu. Vzorky, ktoré zostali kultivačne negatívne, sa vyšetrovali aj Sangerovým sekvenovaním génu 16S rRNA. Štúdia porovnáva obdobie pred zmenou a po nej. [1]</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Kultivačne negatívna peritonitída pred zavedením lýzy vodou a po ňom" tabindex="0">
<table>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">Pred zmenou</th><th scope="col">Po zmene</th></tr></thead>
<tbody>
<tr><th scope="row">Počet epizód peritonitídy</th><td>135</td><td>201</td></tr>
<tr><th scope="row">Kultivačne negatívne epizódy</th><td>45 (33 %)</td><td>41 (20 %)</td></tr>
<tr><th scope="row">Vzorky negatívne aj po 16S rRNA</th><td>5 zo 6</td><td>17 z 23</td></tr>
</tbody>
</table>
</div>
<p>Pokles kultivačne negatívnych epizód bol štatisticky významný (p &lt; 0,01). Rozdiel v prínose 16S rRNA medzi obdobiami významný nebol (p = 0,61). [1]</p>
<h2>Interpretácia</h2>
<p>Hlavný odkaz je metodický a lacný: správny odber a spracovanie výpustku zvyšujú záchyt vyvolávateľa viac ako drahá molekulová diagnostika vzoriek, ktoré už zostali negatívne. Lýza vodou uvoľní baktérie z leukocytov a väčší objem zvýši pravdepodobnosť zachytenia malého počtu organizmov. Tieto kroky sú v súlade s princípmi spracovania vzoriek v odporúčaniach ISPD. [1][2]</p>
<p>Pre slovenské PD centrá to znamená skontrolovať s mikrobiologickým laboratóriom celý reťazec: objem odobratého výpustku, čas do spracovania, centrifugáciu alebo lýzu a naočkovanie do hemokultivačných fliaš. Podiel kultivačne negatívnych epizód je vhodný ukazovateľ kvality programu. Neúspech sekvenovania 16S rRNA neznamená, že molekulové metódy nemajú význam; Sangerova metóda na zmesných alebo veľmi riedkych vzorkách má obmedzenú citlivosť. [1]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Jedno centrum, porovnanie pred a po bez súbežnej kontroly.</li>
<li>Súčasne sa zmenilo viac krokov naraz (lýza aj objem vzorky), ich podiel nemožno oddeliť.</li>
<li>Malý počet vzoriek vyšetrených 16S rRNA.</li>
<li>Článok vychádza z abstraktu, plný text nebol dostupný.</li>
</ul>
<h2>Záver</h2>
<p>Lýza dialyzačného výpustku vodou a väčší objem vzorky znížili podiel kultivačne negatívnej peritonitídy pri PD z tretiny na pätinu. Zlepšenie predanalytiky prinieslo viac ako sekvenovanie 16S rRNA a umožňuje cielenejšiu antibiotickú liečbu. [1][2]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Luxme Nadarajah, Ian Butler, Holly Ciesielczuk, Jonathon Lambourne, Stanley Fan. Culture-negative peritoneal dialysis-associated peritonitis rates are decreased with water lysis but not 16S rRNA gene sequencing. Perit Dial Int. 2026:8968608261493217. <a href="https://pubmed.ncbi.nlm.nih.gov/42979901/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1177/08968608261493217" target="_blank" rel="noopener noreferrer">DOI 10.1177/08968608261493217</a> · <a href="https://journals.sagepub.com/doi/10.1177/08968608261493217" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Philip Kam-Tao Li, Kai Ming Chow, Yeoungjee Cho, Stanley Fan, Ana E Figueiredo, Tess Harris, Talerngsak Kanjanabuch, Yong-Lim Kim, Magdalena Madero, Jolanta Malyszko, Rajnish Mehrotra, Ikechi G Okpechi, Jeff Perl, Beth Piraino, Naomi Runnegar, Isaac Teitelbaum, Jennifer Ka-Wah Wong, Xueqing Yu, David W Johnson. ISPD peritonitis guideline recommendations: 2022 update on prevention and treatment. Perit Dial Int. 2022;42(2):110-153. <a href="https://pubmed.ncbi.nlm.nih.gov/35264029/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1177/08968608221080586" target="_blank" rel="noopener noreferrer">DOI 10.1177/08968608221080586</a> · <a href="https://journals.sagepub.com/doi/10.1177/08968608221080586" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'kultivacne-negativna-peritonitida-pd-lyza-vodou-16s-rrna',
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
