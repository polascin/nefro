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
    'title' => 'Albuminúria pri chronickej chorobe obličiek. Kedy uprednostniť pomer albumínu ku kreatinínu?',
    'slug' => 'albuminuria-uacr-workshop-nkf-impact',
    'excerpt' => 'Pri hodnotení chronickej choroby obličiek experti National Kidney Foundation uprednostňujú meranie albumínu v moči. Voľba vyšetrenia však závisí aj od toho, akú bielkovinu potrebujeme zachytiť.',
    'author' => 'MUDr. Ľubomír Polaščín',
    'content' => <<<'HTML'
<p>Pri hodnotení glomerulového poškodenia u dospelého je podľa účastníkov workshopu americkej National Kidney Foundation (NKF) spravidla vhodnejšie stanoviť albumín v moči. Pomer albumínu ku kreatinínu v moči (UACR) a pomer celkovej bielkoviny ku kreatinínu v moči (UPCR) odpovedajú na odlišné otázky. UACR vyjadruje množstvo albumínu vzhľadom na kreatinín. Do UPCR vstupujú aj ostatné močové bielkoviny. [1, 2]</p>

<figure><img src="img/albuminuria-uacr-workshop-nkf-impact.jpg" alt="Uzavretá nádoba so vzorkou moču v biochemickom laboratóriu." width="1584" height="990" loading="lazy"><figcaption>Ilustračný obrázok.</figcaption></figure>

<h2>Prečo experti uprednostňujú albumín</h2>

<p>Účastníci workshopu IMPACT vychádzali z prospektívnych štúdií a metaanalýz. Albuminúria v nich mala o niečo tesnejší vzťah ku klinickým výsledkom než množstvo celkovej bielkoviny v moči. Rozdiel sa prejavil najmä u osôb s vysokým rizikom. Ide o prognostickú súvislosť. Workshop neporovnával, či samotná voľba vyšetrenia mení výsledok liečby. [1]</p>

<p>Ďalšie dva dôvody sa týkajú laboratória. Pre albumín sú lepšie opísané podmienky odberu a spracovania vzorky. Od roku 2027 autori očakávajú začiatok medzinárodnej štandardizácie jeho stanovenia. Má zlepšiť porovnateľnosť nálezov medzi laboratóriami aj pri dlhodobom sledovaní pacienta. Samotné oznámenie termínu ešte nezaručuje zhodu používaných metód. [1]</p>

<h2>Voľba vzorky a interpretácia nesúladu</h2>

<p>Odporúčanie iniciatívy Kidney Disease: Improving Global Outcomes (KDIGO) uprednostňuje u dospelých prvý ranný moč zo stredného prúdu. Vyjadrenie výsledku ako pomeru ku kreatinínu čiastočne koriguje rozdiely v koncentrácii moču. Ak UACR v náhodnej vzorke dosiahne aspoň 3 mg/mmol (30 mg/g), KDIGO odporúča potvrdiť nález v prvej rannej vzorke. [2]</p>

<p>Pri podozrení na straty iných bielkovín môže samotný UACR podhodnotiť rozsah proteinúrie. Vyšší UPCR pri nízkom UACR je preto dôvodom uvažovať o nealbumínovej zložke a vybrať ďalšie vyšetrenie podľa klinického obrazu. Ani vzájomný nepomer týchto dvoch výsledkov sám neurčí druh vylučovanej bielkoviny. [1, 2]</p>

<h2>Zdroje</h2>

<ol>

<li><small><em>Hiddo J L Heerspink, Lesley Inker, Niels Jongs, Sean J Barbour, Jonathan Barratt, J M Beernink, Morgan Grams, Bengt Fellstrom, Kei Fukami, William G Herrington, W Greg Miller, Peter Rossing, Joseph Vassalotti, Kerry Willis, Ron Gansevoort. Making IMPACT (Improving Methodology for Proteinuria and Albuminuria measurement in Clinics and Trials): A Report of the 2025 Proteinuria-Albuminuria Workshop Sponsored by the National Kidney Foundation. Am J Kidney Dis. 2026, online 14. 11. 2026. <a href="https://doi.org/10.1053/j.ajkd.2026.10.004" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2026.10.004</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43033861/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.sciencedirect.com/science/article/pii/S0272638626012369" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>

<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group. KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney Int. 2024; 105(4S):S117-S314. <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://kdigo.org/wp-content/uploads/2024/03/KDIGO-2024-CKD-Guideline.pdf" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>

</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_albuminuria-uacr-workshop-nkf-impact_article',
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
