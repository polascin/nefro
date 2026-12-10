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
    'title' => 'Avakopan s minimálnymi kortikoidmi pri ANCA vaskulitíde: výsledky dvoch centier',
    'slug' => 'avakopan-minimalne-kortikoidy-anca-vaskulitida',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Režim s avakopanom a dvojtýždňovým prednizolónom znížil u 126 pacientov s ANCA vaskulitídou ročnú dávku kortikoidov o 90 % bez horšej remisie. Registrácia avakopanu v EÚ medzitým zanikla.',
    'content' => <<<'HTML'
<p>Retrospektívna štúdia zo dvoch britských centier porovnala u 126 pacientov s ANCA-asociovanou vaskulitídou (AAV) režim s avakopanom a len dvojtýždňovým prednizolónom so štandardným vysokodávkovaným prednizolónom. Kumulatívna dávka prednizolónu za rok klesla približne o 90 % (390 oproti 3535 mg) bez významného rozdielu v remisii a funkcii obličiek. V EÚ však registrácia avakopanu medzitým zanikla. [1]</p>
<figure><img src="img/avakopan-minimalne-kortikoidy-anca-vaskulitida.jpg" width="1600" height="1000" loading="lazy" alt="Blister s tabletami a plán dávkovania na stole v ambulancii."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Avakopan, perorálny inhibítor receptora pre C5a, bol registrovaný na základe skúšania ADVOCATE a odporúčanie KDIGO 2024 pre AAV ho uvádza ako možnosť na zníženie expozície glukokortikoidom. [3] V júni 2026 časopis New England Journal of Medicine publikáciu skúšania ADVOCATE stiahol. [2]</p>
<p>V júni 2026 výbor CHMP Európskej agentúry pre lieky (EMA) dospel k záveru, že skúšanie ADVOCATE prebiehalo v rozpore so správnou klinickou praxou a údaje predložené pri registrácii boli nesprávne a zavádzajúce. Európska komisia 4. augusta 2026 povolenie lieku Tavneos v EÚ zrušila (<a href="https://www.ema.europa.eu/en/medicines/human/EPAR/tavneos" target="_blank" rel="noopener noreferrer">EMA, Tavneos</a>). Podrobnosti uvádza <a href="article.php?slug=ema-zrusenie-povolenia-tavneos-avacopan-anca-vaskulitida">samostatný článok o rozhodnutí EMA</a>.</p>
<h2>Metodika</h2>
<p>Štúdia zahŕňala pacientov s novo diagnostikovanou alebo relabujúcou AAV, 70 v skupine s avakopanom a 56 v skupine so štandardnými glukokortikoidmi. Režim s avakopanom zahŕňal prednizolón 30 mg denne počas jedného týždňa a 20 mg denne počas druhého týždňa, bez protokolom predpísaného úvodného metylprednizolónu. Kontrolná skupina dostávala perorálny prednizolón od 1 mg/kg, najviac 60 mg denne, s postupným znižovaním. Indukčnou liečbou bol v oboch skupinách rituximab alebo cyklofosfamid. [1]</p>
<h2>Výsledky</h2>
<p>Medián eGFR pri prijatí bol 23 a 25 ml/min/1,73 m². Pretrvávajúca remisia po 12 mesiacoch bola 93 % oproti 91 % a relaps 6 % oproti 11 %. Medián vzostupu eGFR bol 20 oproti 18 ml/min/1,73 m², bez rozdielu ani u pacientov s eGFR pod 15. Závažné infekcie sa vyskytli u 6 % oproti 9 %. Záťaž ochorením hodnotená pacientmi (AAV-PRO) bola pri avakopane nižšia (medián 97 oproti 197). Trajektórie močových biomarkerov sa nelíšili. [1]</p>
<h2>Interpretácia</h2>
<p>Hodnota štúdie dnes spočíva menej v avakopane a viac v tom, že ukazuje, ako ďaleko možno ísť s obmedzením glukokortikoidov pri rituximabe alebo cyklofosfamide, aj pri ťažkom postihnutí obličiek. Bez kontrolnej skupiny s rovnako nízkou dávkou prednizolónu bez avakopanu však nemožno oddeliť príspevok avakopanu od príspevku samotnej indukčnej liečby. [1][3]</p>
<p>Pre slovenskú prax po zrušení registrácie v EÚ to znamená, že režim z tejto štúdie nie je bežne dostupný. Overenou cestou k nižšej expozícii glukokortikoidom zostáva režim so zníženou dávkou podľa odporúčania KDIGO 2024. [3]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Retrospektívny nerandomizovaný dizajn, dve centrá, 126 pacientov.</li>
<li>Kontrolná skupina so štandardnou, nie zníženou dávkou glukokortikoidov.</li>
<li>Účinnosť avakopanu sa opiera o skúšanie ADVOCATE, ktorého publikáciu časopis stiahol a ktorého údaje EMA označila za nespoľahlivé.</li>
<li>Článok vychádza z abstraktu, plný text nebol dostupný.</li>
</ul>
<h2>Záver</h2>
<p>Režim s avakopanom a dvojtýždňovým prednizolónom znížil v tejto kohorte expozíciu glukokortikoidom o 90 % bez zjavného zhoršenia výsledkov. Po zrušení registrácie avakopanu v EÚ je štúdia skôr argumentom pre ďalšie skúšania minimalizácie glukokortikoidov než návodom na liečbu. [1][2][3]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Azm Ul Hussain, Catherine King, Jed Ashman, Joseph Sturman, Helen De Takats, Nadya Wall, Charlotte Talbot, Adam Cunningham, Paul Moss, Kashif Eqbal, Lisha McClelland, Anjali Crawshaw, Benjamin Rhodes, Julie Wessels, Lorraine Harper, Dimitrios Chanouzas. C5a receptor inhibition and minimal steroids for induction of remission in ANCA-associated vasculitis. Nephrol Dial Transplant. 2026. Online pred tlačou. <a href="https://pubmed.ncbi.nlm.nih.gov/43021516/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/ndt/gfag262" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfag262</a> · <a href="https://academic.oup.com/ndt/advance-article/doi/10.1093/ndt/gfag262/9040782" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Eric J Rubin. Retraction: Jayne DRW et al. Avacopan for the Treatment of ANCA-Associated Vasculitis, N Engl J Med 2021;384:599-609. N Engl J Med. 2026. Online pred tlačou. <a href="https://pubmed.ncbi.nlm.nih.gov/42377355/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMe2608684" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMe2608684</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMe2608684" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) ANCA Vasculitis Work Group. KDIGO 2024 Clinical Practice Guideline for the Management of Antineutrophil Cytoplasmic Antibody (ANCA)-Associated Vasculitis. Kidney Int. 2024;105(3S):S71-S116. <a href="https://pubmed.ncbi.nlm.nih.gov/38388102/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2023.10.008" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.008</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253823007445" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'avakopan-minimalne-kortikoidy-anca-vaskulitida',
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
