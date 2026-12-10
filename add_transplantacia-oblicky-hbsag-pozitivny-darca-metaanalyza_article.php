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
    'title' => 'Obličky od darcov s pozitívnym HBsAg: systematický prehľad a metaanalýza',
    'slug' => 'transplantacia-oblicky-hbsag-pozitivny-darca-metaanalyza',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Príjemcovia obličky od HBsAg-pozitívneho darcu mali v šiestich štúdiách rovnaké prežívanie štepu a pacienta. Prenos HBV nastal u 4,9 % príjemcov, zriedkavejšie pri imunite a profylaxii.',
    'content' => <<<'HTML'
<p>Systematický prehľad a metaanalýza observačných štúdií zistili, že príjemcovia obličky od darcu s pozitívnym povrchovým antigénom hepatitídy B (HBsAg) alebo s virémiou mali po jednom, troch aj piatich rokoch podobné prežívanie štepu a pacienta ako príjemcovia od HBV-negatívnych darcov. Prenos vírusu nastal približne u 5 % príjemcov, menej často pri profylaxii a u imunných príjemcov. [1]</p>
<figure><img src="img/transplantacia-oblicky-hbsag-pozitivny-darca-metaanalyza.jpg" width="1600" height="1000" loading="lazy" alt="Biely prepravný box na orgány na vozíku v nemocničnej chodbe."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Obličky od darcov s infekciou vírusom hepatitídy C sa po zavedení priamo pôsobiacich antivirotík bežne transplantujú aj neinfikovaným príjemcom. Pri hepatitíde B je situácia odlišná: liečba vírus neeradikuje, ale existuje účinná prevencia očkovaním, imunoglobulínom proti hepatitíde B a antivirotikami. Obličky HBsAg-pozitívnych darcov by mohli rozšíriť počet darcov, ich použitie u HBsAg-negatívnych príjemcov však vyžaduje dôkazy o bezpečnosti. [1]</p>
<p>V thajskej štúdii s párovaním podľa skóre propenzity dostalo 43 HBsAg-negatívnych príjemcov s titrom protilátok proti HBsAg nad 100 mIU/ml obličku od HBsAg-pozitívneho darcu. Počas mediánu 58 mesiacov sa nezistil žiadny prenos ani rozdiel v prežívaní oproti 86 kontrolám. [2] V čínskej štúdii s 83 príjemcami od HBsAg-pozitívnych žijúcich darcov sa infekcia preniesla na dvoch príjemcov (2,41 %), obaja boli pred transplantáciou bez protilátok proti HBsAg aj proti jadrovému antigénu. Úmrtí bolo v tejto skupine viac (6,02 oproti 1,04 %), funkcia štepu a pečene sa však nelíšila. [3]</p>
<h2>Metodika</h2>
<p>Autori prehľadali PubMed a Embase do novembra 2025. Do systematického prehľadu zahrnuli 11 štúdií so 754 príjemcami obličky od HBsAg-pozitívneho alebo virémického darcu z rokov 1994 až 2023, z toho 72,8 % od zosnulých darcov. Všetky štúdie boli observačné a len tri prospektívne. Metaanalýza zahrnula šesť štúdií s kontrolnou skupinou: 638 príjemcov HBV-pozitívnych obličiek a 2800 príjemcov HBV-negatívnych obličiek. Výsledky sa spájali modelom s náhodnými efektmi. [1]</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Transplantácia obličiek od HBsAg-pozitívnych darcov" tabindex="0">
<table>
<thead><tr><th scope="col">Výsledok</th><th scope="col">Relatívne riziko (95 % IS)</th></tr></thead>
<tbody>
<tr><th scope="row">Prežívanie štepu po 1 roku</th><td>1,00 (0,98 až 1,01)</td></tr>
<tr><th scope="row">Prežívanie štepu po 3 rokoch</th><td>1,01 (0,98 až 1,04)</td></tr>
<tr><th scope="row">Prežívanie štepu po 5 rokoch</th><td>1,00 (0,91 až 1,09)</td></tr>
<tr><th scope="row">Prežívanie pacienta</th><td>porovnateľné vo všetkých časových bodoch</td></tr>
<tr><th scope="row">Prenos HBV (HBsAg, virémia alebo hepatitída)</th><td>4,94 % príjemcov</td></tr>
</tbody>
</table>
</div>
<p>Priemerné sledovanie bolo 30 mesiacov (od 1 do 158). U žiadneho príjemcu sa nevyskytla fulminantná hepatitída, zlyhanie pečene, hepatocelulárny karcinóm ani cirhóza. [1]</p>
<h2>Interpretácia</h2>
<p>Výsledky podporujú používanie obličiek od HBsAg-pozitívnych darcov za presne určených podmienok. Rozhodujúca je imunita príjemcu, teda dostatočný titer protilátok proti HBsAg po očkovaní alebo prekonanej infekcii, a profylaxia. Čínska kohorta ukazuje, že riziko prenosu sa sústreďuje u neimunných príjemcov. [1][3] Pre slovenských kandidátov na zoznam čakateľov to zdôrazňuje význam očkovania proti hepatitíde B už v štádiu chronickej choroby obličiek, keď je imunitná odpoveď lepšia ako na dialýze.</p>
<p>Prax musí upraviť transplantačné centrum spolu s hepatológom a infektológom: výber príjemcu, režim a trvanie antivírusovej profylaxie a monitorovanie HBV DNA. Metaanalýza neposkytuje jednotný protokol, lebo profylaxia sa medzi štúdiami líšila. [1]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Len observačné štúdie s malými súbormi a rozdielnou profylaxiou.</li>
<li>Krátke priemerné sledovanie (30 mesiacov) pre neskoré pečeňové komplikácie.</li>
<li>Do metaanalýzy vstúpilo len šesť z jedenástich štúdií.</li>
<li>Väčšina údajov pochádza z oblastí s vysokou prevalenciou HBV.</li>
</ul>
<h2>Záver</h2>
<p>Obličky od darcov s HBsAg alebo virémiou mali v observačných štúdiách podobné výsledky ako obličky od HBV-negatívnych darcov. Pri imunnom príjemcovi a vhodnej profylaxii môžu rozšíriť počet dostupných štepov, pod podmienkou dlhodobého hepatologického sledovania. [1][2][3]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Dhruv Ahuja, Beatrice P Concepcion, Yuhong Yuan, Rachel Forbes, James L Rogers, Helen S Te, Yvonne El Kassis. Transplantation of Hepatitis B Surface Antigen Positive or Viremic Kidneys: A Systematic Review and Meta-Analysis. Clin Transplant. 2026;40(11):e70733. <a href="https://pubmed.ncbi.nlm.nih.gov/42977693/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1111/ctr.70733" target="_blank" rel="noopener noreferrer">DOI 10.1111/ctr.70733</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/ctr.70733" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>W Chancharoenthana, N Townamchai, K Pongpirul, P Kittiskulnam, A Leelahavanichkul, Y Avihingsanon, C Suankratay, S Wattanatorn, W Kittikowit, K Praditpornsilpa, K Tungsanga, S Eiam-Ong. The outcomes of kidney transplantation in hepatitis B surface antigen (HBsAg)-negative recipients receiving graft from HBsAg-positive donors: a retrospective, propensity score-matched study. Am J Transplant. 2014;14(12):2814-20. <a href="https://pubmed.ncbi.nlm.nih.gov/25395260/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1111/ajt.12921" target="_blank" rel="noopener noreferrer">DOI 10.1111/ajt.12921</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S1600613522257049" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Xian-Ding Wang, Jin-Peng Liu, Tu-Run Song, Zhong-Li Huang, Yu Fan, Yun-Ying Shi, Li-Yu Chen, Yuan-Hang Lv, Zi-Lin Xu, Xiao-Hong Li, Li Wang, Tao Lin. Kidney Transplantation From Hepatitis B Surface Antigen (HBsAg)-Positive Living Donors to HBsAg-Negative Recipients: Clinical Outcomes at a High-Volume Center in China. Clin Infect Dis. 2021;72(6):1016-1023. <a href="https://pubmed.ncbi.nlm.nih.gov/32100025/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/cid/ciaa178" target="_blank" rel="noopener noreferrer">DOI 10.1093/cid/ciaa178</a> · <a href="https://academic.oup.com/cid/article/72/6/1016/5758069" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'transplantacia-oblicky-hbsag-pozitivny-darca-metaanalyza',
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
