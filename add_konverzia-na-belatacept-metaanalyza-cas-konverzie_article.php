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
    'title' => 'Konverzia na belatacept po transplantácii obličky: metaanalýza funkcie štepu a času konverzie',
    'slug' => 'konverzia-na-belatacept-metaanalyza-cas-konverzie',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Konverzia z kalcineurínových inhibítorov na belatacept bola spojená s vyššou eGFR o 5,5 ml/min/1,73 m² a nižším rizikom zlyhania štepu. Optimálny čas konverzie zostáva neurčený.',
    'content' => <<<'HTML'
<p>Systematický prehľad a metaanalýza ôsmich štúdií zistili, že konverzia z kalcineurínových inhibítorov na belatacept po transplantácii obličky bola spojená s vyššou eGFR (o 5,50 ml/min/1,73 m²) a s nižším kumulatívnym rizikom zlyhania štepu (relatívne riziko 0,47). Údaje o optimálnom čase konverzie sú riedke a nepreukazujú, že neskoršia konverzia je lepšia. [1]</p>
<figure><img src="img/konverzia-na-belatacept-metaanalyza-cas-konverzie.jpg" width="1600" height="1000" loading="lazy" alt="Infúzny stojan s vakom pri prázdnom kresle v dennom stacionári."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Belatacept blokuje kostimulačný signál CD80 a CD86 a nemá nefrotoxicitu kalcineurínových inhibítorov. V skúšaní BENEFIT s liečbou belataceptom od transplantácie znížili oba režimy belataceptu po siedmich rokoch riziko úmrtia alebo straty štepu o 43 % v porovnaní s cyklosporínom a eGFR sa v ich skupinách zvyšovala. [2] V randomizovanom skúšaní konverzie u 446 stabilných príjemcov mali po 24 mesiacoch pacienti po prechode na belatacept vyššiu eGFR (55,5 oproti 48,5 ml/min/1,73 m²) a menej nových donor-špecifických protilátok (1 oproti 7 %), ale viac biopticky overených akútnych rejekcií (8 oproti 4 %). [3]</p>
<p>Pri konverzii treba zvažovať aj infekčné riziko. O cytomegalovírusovej infekcii pri kombináciách belataceptu sme písali v článku o <a href="https://nefro.polascin.net/article.php?slug=belatacept-everolimus-mykofenolat-cmv-transplantacia-obliciek">belatacepte s everolimom alebo mykofenolátom</a>.</p>
<h2>Metodika</h2>
<p>Autori prehľadali PubMed, Embase, Web of Science a register Cochrane do 1. mája 2026. Zahrnuli randomizované skúšania a porovnávacie kohorty dospelých príjemcov, ktorí prešli z udržiavacej liečby kalcineurínovým inhibítorom na belatacept. Štúdie s belataceptom od transplantácie vylúčili. Výsledkami boli eGFR a zlyhanie štepu. Riziko skreslenia hodnotili nástrojmi RoB 2 a ROBINS-I. Hlavné analýzy použili model s pevnými efektmi, doplnený analýzou citlivosti s náhodnými efektmi. [1]</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Konverzia na belatacept po transplantácii obličky" tabindex="0">
<table>
<thead><tr><th scope="col">Porovnanie a výsledok</th><th scope="col">Účinok (95 % IS)</th><th scope="col">Heterogenita</th></tr></thead>
<tbody>
<tr><th scope="row">Konverzia oproti pokračovaniu kalcineurínového inhibítora: eGFR</th><td>+5,50 (3,59 až 7,40) ml/min/1,73 m²</td><td>I² = 39,8 %</td></tr>
<tr><th scope="row">Konverzia oproti pokračovaniu: zlyhanie štepu</th><td>RR 0,47 (0,35 až 0,63)</td><td>I² = 0 %</td></tr>
<tr><th scope="row">Skorá oproti neskorej konverzii: eGFR (2 observačné štúdie)</th><td>−4,57 (−7,66 až −1,48) ml/min/1,73 m²</td><td>I² = 0 %</td></tr>
<tr><th scope="row">Skorá oproti neskorej konverzii: zlyhanie štepu (1 štúdia)</th><td>RR 3,32 (1,88 až 5,88)</td><td>neaplikovateľné</td></tr>
</tbody>
</table>
</div>
<p>Do analýzy vstúpilo desať publikácií z ôsmich štúdií. [1]</p>
<h2>Interpretácia</h2>
<p>Prínos konverzie pre eGFR je v súlade s randomizovanými údajmi. [1][3] Nižšie riziko zlyhania štepu treba čítať opatrnejšie, lebo väčšinu udalostí prinášajú observačné kohorty, v ktorých lekár konvertuje pacientov s lepšou prognózou a pacient s rejekciou sa často na belatacept nedostane.</p>
<p>Porovnanie času konverzie je najslabšou časťou práce a autori to otvorene uvádzajú. Skorá konverzia sa často robí pre toxicitu kalcineurínového inhibítora, oneskorenú funkciu štepu alebo trombotickú mikroangiopatiu, teda u pacientov s horšou východiskovou situáciou. Výsledok preto neznamená, že odklad konverzie zlepšuje výsledky. [1] Pri rozhodovaní o konverzii zostávajú dôležité imunologické riziko, sérostatus EBV pre riziko potransplantačnej lymfoproliferatívnej choroby a ochota pacienta k pravidelným infúziám.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Malý počet štúdií, väčšina observačných.</li>
<li>Porovnanie času konverzie stojí na dvoch, resp. jednej observačnej štúdii.</li>
<li>Rozdielne dôvody konverzie a režimy súbežnej imunosupresie.</li>
<li>Článok vychádza z abstraktu, plný text nebol dostupný.</li>
</ul>
<h2>Záver</h2>
<p>Konverzia z kalcineurínových inhibítorov na belatacept je spojená s lepšou funkciou štepu a pravdepodobne aj s nižším rizikom jeho zlyhania. Optimálny čas konverzie zatiaľ určiť nemožno a vyžaduje prospektívne porovnanie. [1][2][3]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Yu Wang, Shanbiao Hu, Chen Gao, Lei Liu, Hedong Zhang, Xiaoqiong Yuan, Chenxi Zhong, Shanguang Tang, Xiaotian Tang. Belatacept conversion after kidney transplantation: a systematic review and meta-analysis of kidney function, graft failure, and conversion timing. Ren Fail. 2026;48(1):2762580. <a href="https://pubmed.ncbi.nlm.nih.gov/43156110/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1080/0886022X.2026.2762580" target="_blank" rel="noopener noreferrer">DOI 10.1080/0886022X.2026.2762580</a> · <a href="https://www.tandfonline.com/doi/full/10.1080/0886022X.2026.2762580" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Flavio Vincenti, Lionel Rostaing, Joseph Grinyo, Kim Rice, Steven Steinberg, Luis Gaite, Marie-Christine Moal, Guillermo A Mondragon-Ramirez, Jatin Kothari, Martin S Polinsky, Herwig-Ulf Meier-Kriesche, Stephane Munier, Christian P Larsen. Belatacept and Long-Term Outcomes in Kidney Transplantation. N Engl J Med. 2016;374(4):333-43. <a href="https://pubmed.ncbi.nlm.nih.gov/26816011/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa1506027" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa1506027</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa1506027" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Klemens Budde, Rohini Prashar, Hermann Haller, Maria C Rial, Nassim Kamar, Avinash Agarwal, Johan W de Fijter, Lionel Rostaing, Stefan P Berger, Arjang Djamali, Nicolae Leca, Lisa Allamassey, Sheng Gao, Martin Polinsky, Flavio Vincenti. Conversion from Calcineurin Inhibitor- to Belatacept-Based Maintenance Immunosuppression in Renal Transplant Recipients: A Randomized Phase 3b Trial. J Am Soc Nephrol. 2021;32(12):3252-3264. <a href="https://pubmed.ncbi.nlm.nih.gov/34706967/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1681/ASN.2021050628" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.2021050628</a> · <a href="https://www.ovid.com/jnls/jasn/fulltext/10.1681/asn.2021050628~conversion-from-calcineurin-inhibitor-to-belatacept-based" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'konverzia-na-belatacept-metaanalyza-cas-konverzie',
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
