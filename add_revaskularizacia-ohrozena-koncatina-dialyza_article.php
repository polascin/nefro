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
    'title' => 'Výber revaskularizácie pri chronickej ischémii ohrozujúcej končatinu u dialyzovaných pacientov',
    'slug' => 'revaskularizacia-ohrozena-koncatina-dialyza',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Porovnania žilového bypassu s endovaskulárnou liečbou poskytujú rozdielny obraz podľa toho, či sledujeme ďalší výkon, amputáciu alebo úmrtie.',
    'content' => <<<'HTML'
<p>Prehľad dôkazov špecifických pre dialyzovaných pacientov zahŕňal 16 správ z 13 skupín navzájom súvisiacich štúdií. Autori ich posúdili bez metaanalýzy. Rozlišovali medzi pôvodne zvoleným postupom, skutočne vykonaným zákrokom a technicky úspešným výkonom. Ak porovnanie zahŕňa iba úspešne vykonané zákroky, vynecháva časť rizika, ktorému pacient čelí v okamihu rozhodovania. [<a href="#zdroj-1">1</a>]</p>

<figure class="article-figure"><img src="img/revaskularizacia-ohrozena-koncatina-dialyza.webp" width="1584" height="990" alt="Anatomický model tepien dolnej končatiny." loading="lazy" decoding="async"></figure>

<h2>Opakovaný výkon a úmrtie majú odlišnú váhu</h2>

<p>V dialyzovanej podskupine štúdie BEST-CLI sa pri porovnaní podľa skutočne vykonaného zákroku bypass z jedného úseku veľkej safény spájal s nižším rizikom opakovanej intervencie než endovaskulárny výkon. Pomer rizík bol 0,48 (95 % interval spoľahlivosti 0,25 až 0,94). Pre úmrtie dosiahol 1,69 (1,06 až 2,70). Odhad pre amputáciu alebo úmrtie bol nepresný. Zo správy navyše nebolo zrejmé, ako sa pri hodnotení opakovaných intervencií zohľadnilo úmrtie. [<a href="#zdroj-1">1</a>]</p>

<p>Pôvodná štúdia BEST-CLI náhodne prideľovala revaskularizačnú stratégiu. Porovnanie dialyzovaných pacientov podľa uskutočneného výkonu túto vlastnosť nezachováva. U jednotlivého pacienta preto naďalej záleží na rozsahu ohrozenia končatiny, vhodnosti žilového štepu, očakávanom prežívaní a záťaži opakovaných výkonov. Prehľad neurčil jednu výhodnejšiu úvodnú stratégiu. [<a href="#zdroj-1">1</a>, <a href="#zdroj-2">2</a>]</p>

<h2>Zdroje</h2>

<ol>
<li id="zdroj-1"><small><em>Zongtai Li, Lefan Hu, Yongquan Gu. Revascularisation Strategies in Dialysis-Dependent Chronic Limb-Threatening Ischaemia. J Nephrol. 2026, aajag279. <a href="https://pubmed.ncbi.nlm.nih.gov/43065305/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/joneph/aajag279" target="_blank" rel="noopener noreferrer">DOI 10.1093/joneph/aajag279</a> · <a href="https://academic.oup.com/joneph/advance-article/doi/10.1093/joneph/aajag279/9108552" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-2"><small><em>Alik Farber, Matthew T Menard, Michael S Conte, John A Kaufman, Richard J Powell, Niteesh K Choudhry, Taye H Hamza, Susan F Assmann, Mark A Creager, Mark J Cziraky, Michael D Dake, Michael R Jaff, Diane Reid, Flora S Siami, George Sopko, Christopher J White, Max van Over, Michael B Strong, Maria F Villarreal, Michelle McKean, Ezana Azene, Amir Azarbal, Andrew Barleben, David K Chew, Leonardo C Clavijo, Yvan Douville, Laura Findeiss, Nitin Garg, Warren Gasper, Kristina A Giles, Philip P Goodney, Beau M Hawkins, Christine R Herman, Jeffrey A Kalish, Matthew C Koopmann, Igor A Laskowski, Carlos Mena-Hurtado, Raghu Motaganahalli, Vincent L Rowe, Andres Schanzer, Peter A Schneider, Jeffrey J Siracuse, Maarit Venermo, Kenneth Rosenfield, BEST-CLI Investigators. Surgery or Endovascular Therapy for Chronic Limb-Threatening Ischemia. N Engl J Med. 2022, 387, 2305-2316. <a href="https://pubmed.ncbi.nlm.nih.gov/36342173/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa2207899" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2207899</a> · <a href="http://www.nejm.org/doi/10.1056/NEJMoa2207899" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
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
    'log_prefix' => 'add_revaskularizacia-ohrozena-koncatina-dialyza_article',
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
