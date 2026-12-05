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
    'title' => 'Albuminúria a prognostický význam sérových bielkovín pri diabete 2. typu',
    'slug' => 'albuminuria-serove-bielkoviny-diabetes-oblickove-prihody',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'V analýze ACCORD/ACCORDION sa vzťah viacerých sérových bielkovín k obličkovým príhodám líšil podľa albuminúrie. Rozdiel medzi podskupinami však treba osobitne štatisticky overiť.',
    'content' => <<<'HTML'
<p>Do vnorenej štúdie prípadov a kontrol zaradili 383 účastníkov so závažnou obličkovou príhodou a 554 kontrol. Zložený ukazovateľ zahŕňal zlyhanie obličiek, sérový kreatinín nad 3,3 mg/dl alebo pokles odhadovanej glomerulovej filtrácie o 50 % v priebehu siedmich rokov. Vedci stanovili vo východiskovom sére 21 bielkovín a účastníkov rozdelili podľa pomeru albumínu ku kreatinínu v moči s hranicou 30 mg/g. [<a href="#zdroj-1">1</a>]</p>

<figure class="article-figure"><img src="img/albuminuria-serove-bielkoviny-diabetes-oblickove-prihody.webp" width="1584" height="990" alt="Vzorka moču a skúmavka so sérom pripravené na laboratórne vyšetrenie." loading="lazy" decoding="async"></figure>

<h2>Kedy možno hovoriť o rozdiele medzi skupinami</h2>

<p>Päť bielkovín sa spájalo s vyššou pravdepodobnosťou príhody v oboch skupinách. Vzťah bol silnejší pri albuminúrii, ale pri molekule poškodenia obličky 1 (KIM-1) test interakcie nedosiahol štatistickú významnosť. Pri ďalších jedenástich bielkovinách dosiahla asociácia významnosť iba v skupine s albuminúriou. Samotný výsledok dvoch samostatných testov ešte nedokazuje rozdiel medzi skupinami. [<a href="#zdroj-1">1</a>]</p>

<p>Práca nadväzuje na skoršie pozorovanie súvislosti cirkulujúcich zápalových bielkovín s progresiou diabetickej choroby obličiek. Autori vyslovujú hypotézu o rozdielnych biologických mechanizmoch. Albuminúriu aj bielkoviny však merali iba pri vstupe. Táto analýza neukazuje, či ich opakované meranie zlepší výber liečby alebo prognózu pacienta. [<a href="#zdroj-1">1</a>, <a href="#zdroj-2">2</a>]</p>

<h2>Zdroje</h2>

<ol>
<li id="zdroj-1"><small><em>Balamurugan Tangiisuran, Sok Cin Tye, Hetal Shah, Andrzej Galecki, James P Lash, Tom H Greene, Andrzej S Krolewski, Alessandro Doria. Effect Modification by Albuminuria on the Association Between Serum Biomarkers of Kidney Failure Risk and Major Kidney Events Among Patients With Type 2 Diabetes. Am J Kidney Dis. 2026, S0272-6386(26)01240-0. <a href="https://pubmed.ncbi.nlm.nih.gov/43064055/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1053/j.ajkd.2026.07.026" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2026.07.026</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638626012400" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-2"><small><em>Monika A Niewczas, Meda E Pavkov, Jan Skupien, Adam Smiles, Zaipul I Md Dom, Jonathan M Wilson, Jihwan Park, Viji Nair, Andrew Schlafly, Pierre-Jean Saulnier, Eiichiro Satake, Christopher A Simeone, Hetal Shah, Chengxiang Qiu, Helen C Looker, Paolo Fiorina, Carl F Ware, Jennifer K Sun, Alessandro Doria, Matthias Kretzler, Katalin Susztak, Kevin L Duffin, Robert G Nelson, Andrzej S Krolewski. A signature of circulating inflammatory proteins and development of end-stage renal disease in diabetes. Nat Med. 2019, 25, 805-813. <a href="https://pubmed.ncbi.nlm.nih.gov/31011203/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1038/s41591-019-0415-5" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41591-019-0415-5</a> · <a href="https://www.nature.com/articles/s41591-019-0415-5" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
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
    'log_prefix' => 'add_albuminuria-serove-bielkoviny-diabetes-oblickove-prihody_article',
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
