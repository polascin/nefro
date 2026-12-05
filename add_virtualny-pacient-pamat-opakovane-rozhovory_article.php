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
    'title' => 'Čo si virtuálny pacient pamätá medzi konzultáciami',
    'slug' => 'virtualny-pacient-pamat-opakovane-rozhovory',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Platforma LLMPatients uchováva klinický profil fiktívneho pacienta medzi simulovanými psychoterapeutickými sedeniami. V technickej skúške nadviazala na starší údaj vo väčšine prípadov, no občas sa k nemu pri tvorbe odpovede nedostala.',
    'content' => <<<'HTML'
<p>Platforma LLMPatients uchováva klinický profil fiktívneho pacienta medzi simulovanými psychoterapeutickými sedeniami. V technickej skúške nadviazala na starší údaj vo väčšine prípadov, no občas sa k nemu pri tvorbe odpovede nedostala.</p>
<p>Autori porovnali systém využívajúci výber uložených informácií s verziou, ktorá dostala celý prepis predchádzajúcich rozhovorov. V sérii jedenástich sedení preverovali okrem pamäti aj totožnosť pacienta a schopnosť zdržať sa odpovede, pre ktorú chýbal podklad. [1]</p>
<figure><img src="img/virtualny-pacient-pamat-opakovane-rozhovory.jpg" width="1600" height="1000" loading="lazy" alt="Pracovné miesto s počítačom pripravené na simulovaný klinický rozhovor."></figure>
<p>Pri obmedzenom textovom vstupe systém splnil 85 z 90 kontrol, pri úplnom prepise 89 z 90. Analýza zlyhaní ukázala, že potrebný detail bol uložený, ale nebol vybraný do vstupu. Samostatný modul upozorňujúci na možné chyby terapeuta označil za problematické aj 62 zo 150 primeraných replík v pripravenom testovacom súbore. [1]</p>
<p>Pre lektora je preto prakticky dôležité rozlíšiť chybu študenta od chyby simulácie. Práca hodnotila vlastnosti platformy a jej použiteľnosť. Zlepšenie komunikačných zručností pri práci so skutočným pacientom neoverovala. [1]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Marco Cremaschi, Erika Fanti, Elisa Pisati, David La Barbera. LLMPatients: an interpretable LLM-based virtual patient platform for multi-session psychotherapy training. Frontiers in Digital Health. 2026 · 8 · 1920920. <a href="https://pubmed.ncbi.nlm.nih.gov/?term=10.3389%2Ffdgth.2026.1920920" target="_blank" rel="noopener noreferrer">Vyhľadanie DOI v PubMede</a> · <a href="https://doi.org/10.3389/fdgth.2026.1920920" target="_blank" rel="noopener noreferrer">DOI 10.3389/fdgth.2026.1920920</a> · <a href="https://www.frontiersin.org/journals/digital-health/articles/10.3389/fdgth.2026.1920920/full" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'virtualny-pacient-pamat-opakovane-rozhovory',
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
