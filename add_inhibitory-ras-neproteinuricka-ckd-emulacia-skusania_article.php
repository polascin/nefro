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
    'title' => 'Inhibítory renín-angiotenzínového systému pri CKD bez albuminúrie: emulácia cieľového skúšania',
    'slug' => 'inhibitory-ras-neproteinuricka-ckd-emulacia-skusania',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'U 10 101 pacientov s CKD bez albuminúrie bolo začatie inhibítorov RAS spojené s nižšou trojročnou mortalitou o 3,4 percentuálneho bodu. Obličkový prínos sa nepotvrdil a ide o observačné údaje.',
    'content' => <<<'HTML'
<p>Emulácia cieľového skúšania z čínskeho registra China Renal Data System zahrnula 10 101 dospelých s chronickou chorobou obličiek (CKD) bez albuminúrie. Začatie liečby inhibítormi renín-angiotenzínového systému (RASi) bolo spojené s nižšou trojročnou mortalitou zo všetkých príčin o 3,39 percentuálneho bodu a s nižšou kardiovaskulárnou mortalitou o 1,46 bodu. Obličkové výsledky sa štatisticky významne nelíšili. Ide o observačné údaje, nie o randomizované skúšanie. [1]</p>
<figure><img src="img/inhibitory-ras-neproteinuricka-ckd-emulacia-skusania.jpg" width="1600" height="1000" loading="lazy" alt="Blister s bielymi tabletami a manžeta tlakomera na stole v ambulancii."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Odporúčanie KDIGO 2024 pre CKD opiera indikáciu RASi o albuminúriu a artériovú hypertenziu. Pri CKD s pomerom albumínu a kreatinínu v moči pod 30 mg/g a bez hypertenzie nemá RASi samostatnú indikáciu z obličkových dôvodov, lebo pre túto skupinu chýbajú randomizované dôkazy. [2] Pacientov s neproteinurickou CKD pritom pribúda, najmä medzi staršími ľuďmi s vaskulárnou a hypertenznou nefropatiou.</p>
<p>Skúšanie STOP-ACEi ukázalo opačnú stranu otázky: u 411 pacientov s pokročilou a progredujúcou CKD vysadenie RASi nespomalilo pokles eGFR (rozdiel −0,7 ml/min/1,73 m² po troch rokoch, 95 % interval spoľahlivosti −2,5 až 1,0). Počty kardiovaskulárnych udalostí a úmrtí boli v oboch skupinách podobné. [3] Na portáli sme túto tému rozobrali aj v článku o <a href="https://nefro.polascin.net/article.php?slug=vysadenie-inhibitorov-ras-metaanalyza-randomizovanych-studii">metaanalýze randomizovaných štúdií vysadenia RASi</a>.</p>
<h2>Metodika</h2>
<p>Autori použili sekvenčné emulované cieľové skúšania. Každý pacient mohol vstúpiť do viacerých „osobo-skúšaní“ v rôznych časových bodoch, spolu ich bolo 17 382. Zaradení boli dospelí s CKD a pomerom albumínu a kreatinínu pod 30 mg/g, ktorí dovtedy RASi neužívali. Porovnávalo sa začatie RASi so stratégiou bez ich začatia. Primárnym odhadom bol rozdiel trojročného rizika úmrtia v analýze podľa zámeru liečby. Kardiovaskulárna mortalita bola sekundárnym výsledkom, kompozitný obličkový výsledok (pokles eGFR o viac ako 25 % so zhoršením štádia alebo začatie náhrady funkcie obličiek) bol exploračný. [1]</p>
<p>Medián veku bol 75 rokov a medián eGFR 47 ml/min/1,73 m². Skupina so začatím RASi mala vyšší systolický tlak (134 oproti 125 mmHg), častejšiu hypertenziu, viac hospitalizácií vrátane pobytu na jednotke intenzívnej starostlivosti a častejšie užívala antihypertenzíva a antitrombotiká. Liečbu začalo 2596 osobo-skúšaní, 14 786 tvorilo kontrolnú skupinu. [1]</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Začatie RASi pri neproteinurickej CKD: trojročné výsledky" tabindex="0">
<table>
<thead><tr><th scope="col">Výsledok po 3 rokoch</th><th scope="col">Začatie RASi</th><th scope="col">Kontrola</th><th scope="col">Rozdiel rizika (95 % IS)</th></tr></thead>
<tbody>
<tr><th scope="row">Mortalita zo všetkých príčin</th><td>14,88 %</td><td>18,26 %</td><td>−3,39 (−4,71 až −2,07) p. b.</td></tr>
<tr><th scope="row">Kardiovaskulárna mortalita</th><td>7,70 %</td><td>9,17 %</td><td>−1,46 (−2,57 až −0,52) p. b.</td></tr>
<tr><th scope="row">Kompozitný obličkový výsledok</th><td colspan="2">neuvádza sa v abstrakte</td><td>−0,88 (−2,42 až 1,40) p. b.</td></tr>
</tbody>
</table>
</div>
<p>Počas sledovania prerušilo liečbu 27 % pacientov, ktorí RASi začali, a 18 % pacientov z kontrolnej skupiny ich neskôr začalo užívať. Per-protokolová analýza ukázala väčší rozdiel v mortalite (−8,69 percentuálneho bodu), ktorý však treba čítať opatrne, lebo je citlivejší na zvyškové skreslenie. Analýzy podskupín a citlivosti mali rovnaký smer ako hlavná analýza. [1]</p>
<h2>Interpretácia</h2>
<p>Smer výsledku podporuje úvahu, že RASi môžu mať zmysel aj pri CKD bez albuminúrie, najmä u starších pacientov s kardiovaskulárnym rizikom. Absolútny rozdiel 3,4 bodu v trojročnej mortalite je však na intervenciu bez priameho obličkového účinku neobvykle veľký. Pri observačných údajoch to môže znamenať skreslenie výberom: lekár častejšie predpisuje RASi pacientovi, ktorého prognózu považuje za priaznivejšiu (healthy user effect), a menej často krehkému pacientovi s hypotenziou alebo nestabilným kreatinínom. Emulácia cieľového skúšania tento problém zmierňuje, neodstraňuje ho. [1]</p>
<p>Výsledok preto nemení indikácie RASi podľa KDIGO, ktoré pri CKD bez albuminúrie zostávajú primárne kardiovaskulárne a antihypertenzné. [2] Rozhodnutie o RASi u neproteinurického pacienta naďalej vychádza z krvného tlaku, srdcového zlyhania a tolerancie, teda z draslíka a vývoja kreatinínu.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Observačný dizajn a zvyškové skreslenie neznámymi premennými, napríklad krehkosťou alebo očakávanou prognózou.</li>
<li>Čínska populácia s vysokým mediánom veku; prenos na európskych pacientov nie je istý.</li>
<li>Kompozitný obličkový výsledok bol exploračný a bez štatisticky významného rozdielu.</li>
<li>Nezanedbateľný prechod medzi skupinami počas sledovania.</li>
</ul>
<h2>Záver</h2>
<p>Pri CKD bez albuminúrie bolo začatie RASi v observačnej analýze spojené s nižšou mortalitou, nie však s jednoznačným obličkovým prínosom. Hypotézu by potvrdilo až randomizované skúšanie. Dovtedy platí individuálne rozhodnutie podľa krvného tlaku a kardiovaskulárnych indikácií. [1][2][3]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Fan Luo, Luhua Jin, Shiyu Zhou, Ruixuan Chen, Mingzhen Pang, Yuxin Lin, Yanqin Li, Licong Su, Xin Xu, Sheng Nie, Fan Fan Hou. Renin-angiotensin system inhibitors initiation and mortality in non-proteinuric chronic kidney disease: a target trial emulation. Clin Kidney J. 2026;19(11):sfag285. <a href="https://pubmed.ncbi.nlm.nih.gov/42978858/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/ckj/sfag285" target="_blank" rel="noopener noreferrer">DOI 10.1093/ckj/sfag285</a> · <a href="https://academic.oup.com/ckj/article/doi/10.1093/ckj/sfag285/9003832" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group. KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney Int. 2024;105(4S):S117-S314. <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253823007664" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Sunil Bhandari, Samir Mehta, Arif Khwaja, John G F Cleland, Natalie Ives, Elizabeth Brettell, Marie Chadburn, Paul Cockwell, STOP ACEi Trial Investigators. Renin-Angiotensin System Inhibition in Advanced Chronic Kidney Disease. N Engl J Med. 2022;387(22):2021-2032. <a href="https://pubmed.ncbi.nlm.nih.gov/36326117/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa2210639" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2210639</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2210639" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'inhibitory-ras-neproteinuricka-ckd-emulacia-skusania',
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
