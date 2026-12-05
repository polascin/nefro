<?php

// Ochrana pre správcu alebo spustenie z príkazového riadka
if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

// Dáta článku

$articles = [[
    'title' => 'Meranie objemu polycystických obličiek ultrazvukom a počítačovou tomografiou',
    'slug' => 'polycysticke-oblicky-objem-sonografia-ct',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Pri spoločnom hodnotení súboru výsledky oboch metód tesne korelovali. U konkrétneho pacienta však mohol byť rozdiel medzi nameranými objemami podstatný.',
    'content' => <<<'HTML'
<p>Pri autozómovo dominantnej polycystickej chorobe obličiek (ADPKD) má objem obličiek význam pre hodnotenie prognózy. Zväčšená oblička môže presahovať zorné pole bežnej sondy. Omotehara a spolupracovníci skúmali, ako presne jej objem vystihne rozšírené dvojrozmerné zobrazenie alebo trojrozmerná sonografia v porovnaní s počítačovou tomografiou (CT). Do štúdie zaradili 67 pacientov. Obe vyšetrenia absolvovali v odstupe najviac troch mesiacov. [<a href="#zdroj-1">1</a>, <a href="#zdroj-2">2</a>]</p>

<figure class="article-figure"><img src="img/polycysticke-oblicky-objem-sonografia-ct.webp" width="1584" height="990" alt="Konvexná sonda pri sonografickom obraze obličky s početnými cystami." loading="lazy" decoding="async"></figure>

<h2>Prečo malý medián odchýlky nestačí</h2>

<p>Dvaja vyšetrujúci merali objem nezávisle. Pri trojrozmernom meraní v štyroch rovinách bol medián percentuálnej chyby u jedného 3,8 % a u druhého −1,0 %. V pásme ±15 % od hodnoty podľa CT však bolo len 65,3 % meraní prvého a 61,8 % meraní druhého vyšetrujúceho. Široké medze zhody podľa Blanda a Altmana vystihli problém, ktorý samotný korelačný koeficient nezachytí. [<a href="#zdroj-1">1</a>]</p>

<p>Obe metódy môžu podobne zoradiť obličky od menších po väčšie a pritom sa pri jednotlivom meraní rozchádzať. Pri hodnotení zmeny v čase preto treba poznať aj spôsob merania. Štúdia porovnávala ultrazvuk s CT. Presnosť pri sledovaní malých medziročných zmien ani zameniteľnosť s magnetickou rezonanciou priamo netestovala. [<a href="#zdroj-1">1</a>]</p>

<h2>Zdroje</h2>

<ol>
<li id="zdroj-1"><small><em>Satomi Omotehara, Takahito Iwai, Mutsumi Nishida, Fumihiko Hattanda, Saori Nishio, Yusuke Kudo, Naoki Yamashita, Takanori Teshima. Renal Volume Measurement in ADPKD: Agreement of SuperWide View and 3D Ultrasound Techniques with CT. J Nephrol. 2026, aajag282. <a href="https://pubmed.ncbi.nlm.nih.gov/43066966/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/joneph/aajag282" target="_blank" rel="noopener noreferrer">DOI 10.1093/joneph/aajag282</a> · <a href="https://academic.oup.com/joneph/advance-article/doi/10.1093/joneph/aajag282/9108782" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-2"><small><em>Vicente E Torres, Curie Ahn, Thijs R M Barten, Godela Brosnahan, Melissa A Cadnapaphornchai, Arlene B Chapman, Emilie Cornec-Le Gall, Joost P H Drenth, Ron T Gansevoort, Peter C Harris, Tess Harris, Shigeo Horie, Max C Liebau, Michele Liew, Andrew J Mallett, Changlin Mei, Djalila Mekahli, Dwight Odland, Albert C M Ong, Luiz F Onuchic, York P-C Pei, Ronald D Perrone, Gopala K Rangan, Brian Rayner, Roser Torra, Ethan M Balk, Craig E Gordon, Amy Earley, Reem A Mustafa, Olivier Devuyst. KDIGO 2025 clinical practice guideline for the evaluation, management, and treatment of autosomal dominant polycystic kidney disease (ADPKD): executive summary. Kidney Int. 2025, 107, 234-254. <a href="https://pubmed.ncbi.nlm.nih.gov/39848746/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2024.07.010" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2024.07.010</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253824004812" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

// ── Vkladanie do databázy ──────────────────────────────────────────────────────

// POZOR: každý vložený článok zaradí samostatné avízo pre KAŽDÉHO odberateľa.
// Pri dávke N článkov to znamená N × počet odberateľov e-mailov naraz
// (2026-09-09: 12 článkov = 144 e-mailov). Preto je predvolená hodnota `false`.
// Na `true` prepni vedome — pri jednom článku, ktorý má ísť do newslettera.
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_polycysticke-oblicky-objem-sonografia-ct_article',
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
