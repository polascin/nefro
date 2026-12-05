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
    'title' => 'Ako praktické posúdenie sebestačnosti ovplyvnilo voľbu peritoneálnej dialýzy',
    'slug' => 'posudenie-sebestacnosti-volba-peritonealnej-dialyzy',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Keď mali pacienti možnosť vyskúšať si úkony domácej liečby spolu s blízkym človekom, peritoneálnu dialýzu si zvolili častejšie. Štúdia sledovala rozhodnutie o metóde, nie jej dlhodobé zvládnutie.',
    'content' => <<<'HTML'
<p>Keď mali pacienti možnosť vyskúšať si úkony domácej liečby spolu s blízkym človekom, peritoneálnu dialýzu si zvolili častejšie. Štúdia sledovala rozhodnutie o metóde, nie jej dlhodobé zvládnutie.</p>
<p>Lu a spolupracovníci zaradili 263 pacientov pred začatím dialýzy, u ktorých nezistili jednoznačnú kontraindikáciu peritoneálnej dialýzy. Obe náhodne vytvorené skupiny dostali informácie o možnostiach liečby a zúčastnili sa na spoločnom rozhodovaní. V intervenčnej skupine nefrológ a dialyzačná sestra navyše posúdili praktické schopnosti pacienta za účasti člena rodiny. [1]</p>
<figure><img src="img/posudenie-sebestacnosti-volba-peritonealnej-dialyzy.jpg" width="1600" height="1000" loading="lazy" alt="Nácvik manipulácie so súpravou na peritoneálnu dialýzu pod dohľadom."></figure>
<p>Pri vyhodnotení podľa pôvodného pridelenia si peritoneálnu dialýzu vybralo 54,6 % oproti 38,3 % pacientov. Absolútny rozdiel dosiahol 16,3 percentuálneho bodu (95 % interval spoľahlivosti 4,4 až 28,2). Samotný výsledok praktického posúdenia sa medzi pacientmi, ktorí napokon zvolili odlišné metódy, významne nelíšil. [1]</p>
<p>Pri mediáne sledovania 45 dní zostáva otvorené, koľkí pacienti zvolenú liečbu začali a ako dlho v nej pokračovali. Pre predialyzačnú poradňu má rozhovor konkrétny význam aj vtedy, keď odhalí úkon, s ktorým pacient potrebuje pomoc. Asistovanej peritoneálnej dialýze sa venuje samostatné stanovisko medzinárodnej odbornej spoločnosti ISPD. [1, 2]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Jifang Lu, Yin Zhou, Shiqing Pang, Ruohan Lai, Xinyu Su, Wei Fang, Leyi Gu, Zhaohui Ni, Jiaying Huang, Jiangzi Yuan, Liang Ying, Na Jiang. Preemptive assessment of self-care ability increases choice for peritoneal dialysis in patients with kidney failure. Nephrology, dialysis, transplantation : official publication of the European Dialysis and Transplant Association - European Renal Association. 2026 · 41 · 2205-2215. <a href="https://pubmed.ncbi.nlm.nih.gov/42096518/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/ndt/gfag105" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfag105</a> · <a href="https://academic.oup.com/ndt/article/41/12/2205/8671976" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Matthew J Oliver, Graham Abra, Clémence Béchade, Edwina A Brown, Ana Sanchez-Escuredo, David W Johnson, Anabela Malho Guedes, Janet Graham, Natalia Fernandes, Vivekanand Jha, Nadia Kabbali, Talerngsak Knananjubach, Philip Kam-Tao Li, Ulrika Hahn Lundström, Page Salenger, Thierry Lobbedez. Assisted peritoneal dialysis: Position paper for the ISPD. Peritoneal dialysis international : journal of the International Society for Peritoneal Dialysis. 2024 · 44 · 160-170. <a href="https://pubmed.ncbi.nlm.nih.gov/38712887/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1177/08968608241246447" target="_blank" rel="noopener noreferrer">DOI 10.1177/08968608241246447</a> · <a href="https://journals.sagepub.com/doi/10.1177/08968608241246447" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'posudenie-sebestacnosti-volba-peritonealnej-dialyzy',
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
