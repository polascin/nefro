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
    'title' => 'Techniky punkcie arteriovenóznej fistuly: systematický prehľad randomizovaných skúšaní',
    'slug' => 'techniky-punkcie-arteriovenoznej-fistuly-systematicky-prehlad',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Prehľad 21 randomizovaných skúšaní: rebríková a plošná punkcia fistuly boli spojené s viac krvácaním, aneuryzmami a uzávermi ako technika buttonhole. Infekčná bezpečnosť zostáva sporná.',
    'content' => <<<'HTML'
<p>Systematický prehľad 21 randomizovaných skúšaní s 2169 hemodialyzovanými pacientmi porovnal tri techniky punkcie arteriovenóznej fistuly: rebríkovú, plošnú a techniku buttonhole. Technika buttonhole bola spojená s menším krvácaním, menej aneuryzmami a menej trombotickými uzávermi fistuly, bez rozdielu v riziku infekcie. Tento posledný výsledok je však v rozpore so staršími údajmi a závery obmedzuje kvalita zaradených štúdií. [1]</p>
<figure><img src="img/techniky-punkcie-arteriovenoznej-fistuly-systematicky-prehlad.jpg" width="1600" height="1000" loading="lazy" alt="Dve dialyzačné ihly s krídelkami a hadičkami na sterilnom podnose."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Tri techniky punkcie</h2>
<p>Pri rebríkovej technike (rope-ladder) sa miesta vpichu postupne posúvajú po celej dĺžke fistuly. Pri plošnej technike (area) sa opakovane punktuje obmedzený úsek cievy, čo je v praxi časté, no podporuje vznik aneuryziem a stenóz. Technika buttonhole využíva opakovaný vpich do toho istého miesta pod rovnakým uhlom, čím sa vytvorí tunel, do ktorého sa po jeho vyformovaní zavádzajú tupé ihly.</p>
<p>Hlavnou výhradou k technike buttonhole je riziko infekcie. Analýza domácej hemodialýzy s 90 pacientmi a 3765 mesiacmi sledovania fistúl zistila pri technike buttonhole vyšší výskyt všetkých infekcií fistuly (pomer incidencií 3,85; 95 % interval spoľahlivosti od 1,66 do 12,77). Pripojený systematický prehľad našiel vyšší výskyt infekcií aj v štyroch randomizovaných skúšaniach, s relatívnym rizikom 3,34 a intervalom spoľahlivosti od 0,91 do 12,20. [2] Odporúčanie KDOQI 2019 pre cievny prístup hodnotí techniky punkcie v kontexte celkového plánu cievneho prístupu a prihliada na riziko infekcie pri technike buttonhole. [3]</p>
<h2>Metodika</h2>
<p>Autori prehľadávali databázy PubMed, Web of Science, CNKI, Wanfang Data a VIP od ich vzniku do 1. januára 2026. Výber štúdií, extrakciu údajov a hodnotenie kvality robili dvaja nezávislí posudzovatelia. Metaanalýzu urobili v programovom jazyku Python. Zaradili 21 randomizovaných kontrolovaných skúšaní s 2169 pacientmi. [1]</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Porovnanie techník punkcie arteriovenóznej fistuly" tabindex="0">
<table>
<thead><tr><th scope="col">Komplikácia</th><th scope="col">Rebríková oproti buttonhole</th><th scope="col">Plošná oproti buttonhole</th></tr></thead>
<tbody>
<tr><th scope="row">Infekcia</th><td>bez významného rozdielu</td><td>bez významného rozdielu</td></tr>
<tr><th scope="row">Krvácanie</th><td>vyššie riziko (p &lt; 0,01)</td><td>vyššie riziko (p &lt; 0,01)</td></tr>
<tr><th scope="row">Aneuryzma</th><td>vyššie riziko</td><td>vyššie riziko</td></tr>
<tr><th scope="row">Trombotický uzáver fistuly</th><td>vyššie riziko</td><td>vyššie riziko</td></tr>
<tr><th scope="row">Stenóza fistuly</th><td>neuvedené ako významné</td><td>vyššie riziko</td></tr>
<tr><th scope="row">Úspešnosť prvého vpichu (na pacienta)</th><td>nižšia</td><td>neuvedené</td></tr>
</tbody>
</table>
</div>
<p>Abstrakt neuvádza veľkosť účinkov ani intervaly spoľahlivosti pre jednotlivé komplikácie, len smer a štatistickú významnosť. Pri úspešnosti prvého vpichu hodnotenej na úrovni jednotlivých punkcií bola medzi štúdiami značná heterogenita. [1]</p>
<h2>Ako výsledky čítať</h2>
<p>Výsledky pre krvácanie, aneuryzmy a stenózy sú v súlade s klinickou skúsenosťou: plošná punkcia opakovane poškodzuje ten istý úsek steny a vedie k jej rozšíreniu aj k zúženiu. Tento záver podporuje skôr odklon od plošnej punkcie než všeobecnú voľbu techniky buttonhole.</p>
<p>Zistenie, že technika buttonhole nezvyšuje riziko infekcie, je v rozpore s údajmi, na ktorých stoja doterajšie odporúčania. [2, 3] Príčinou môže byť výber štúdií. Prehľad zahŕňa aj čínske databázy a väčšina skúšaní pochádza pravdepodobne z jedného zdravotníckeho systému, s krátkym sledovaním a s malým počtom infekčných udalostí. Infekcie spojené s technikou buttonhole, vrátane bakteriémie, sú zriedkavé, no závažné, a na ich spoľahlivé zachytenie je potrebné dlhé sledovanie. Abstrakt neuvádza hodnotenie rizika skreslenia ani dĺžku sledovania.</p>
<p>Prakticky autori odporúčajú individuálnu stratégiu punkcie podľa vlastností cievy a skúseností strediska, so štandardizovaným hodnotením pred punkciou a po nej. [1]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Abstrakt neuvádza veľkosť účinkov, hodnotenie kvality ani dĺžku sledovania zaradených skúšaní.</li>
<li>Zaradené štúdie pochádzajú prevažne z čínskych databáz; prenositeľnosť na európsku prax je neistá.</li>
<li>Výsledok pre infekcie je v rozpore so staršími prehľadmi a môže odrážať krátke sledovanie.</li>
<li>Spracované podľa abstraktu, plný text nebol dostupný v PubMed Central.</li>
</ul>
<h2>Záver</h2>
<p>Plošná punkcia arteriovenóznej fistuly je spojená s najvyšším rizikom krvácania, aneuryziem, stenóz a trombotických uzáverov. Technika buttonhole vychádza v tomto prehľade z hľadiska mechanických komplikácií najlepšie. Jej infekčná bezpečnosť však zostáva sporná a záver prehľadu nestačí na to, aby zmenil opatrný postoj doterajších odporúčaní.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Suqiong Lei, Hang Li, Yuanyuan Xiao, Junyi Chen, Xiaomei Chen. Comparison of arteriovenous fistula cannulation strategies based on current evidence: A systematic review of complication risks associated with the rope ladder, area, and buttonhole techniques. J Vasc Access. 2026:11297298261503043. <a href="https://pubmed.ncbi.nlm.nih.gov/43095837/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1177/11297298261503043" target="_blank" rel="noopener noreferrer">DOI 10.1177/11297298261503043</a> · <a href="https://journals.sagepub.com/doi/10.1177/11297298261503043" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Christopher A Muir, Sradha S Kotwal, Carmel M Hawley, Kevan Polkinghorne, Martin P Gallagher, Paul Snelling, Meg J Jardine. Buttonhole cannulation and clinical outcomes in a home hemodialysis cohort and systematic review. Clin J Am Soc Nephrol. 2014;9(1):110-9. <a href="https://pubmed.ncbi.nlm.nih.gov/24370768/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.2215/CJN.03930413" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.03930413</a> · <a href="https://www.ovid.com/jnls/cjasn/abstract/10.2215/cjn.03930413~buttonhole-cannulation-and-clinical-outcomes-in-a-home" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Charmaine E Lok, Thomas S Huber, Timmy Lee, Surendra Shenoy, Alexander S Yevzlin, Kenneth Abreo, Michael Allon, Arif Asif, Brad C Astor, Marc H Glickman, Janet Graham, Louise M Moist, Dheeraj K Rajan, Cynthia Roberts, Tushar J Vachharajani, Rudolph P Valentini, National Kidney Foundation. KDOQI Clinical Practice Guideline for Vascular Access: 2019 Update. Am J Kidney Dis. 2020;75(4 Suppl 2):S1-S164. <a href="https://pubmed.ncbi.nlm.nih.gov/32778223/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1053/j.ajkd.2019.12.001" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2019.12.001</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638619311370" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'techniky-punkcie-arteriovenoznej-fistuly-systematicky-prehlad',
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
