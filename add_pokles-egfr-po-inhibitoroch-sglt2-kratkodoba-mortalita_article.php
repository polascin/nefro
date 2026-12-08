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
    'title' => 'Výrazný pokles eGFR po začatí inhibítorov SGLT2 a krátkodobá mortalita hospitalizovaných pacientov',
    'slug' => 'pokles-egfr-po-inhibitoroch-sglt2-kratkodoba-mortalita',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Pokles eGFR o 20 % a viac po začatí SGLT2i malo 22,5 % hospitalizovaných pacientov s CKD a bol spojený s vyššou mortalitou do 45 dní, nie neskôr. Ide o observačný výsledok s malým počtom úmrtí.',
    'content' => <<<'HTML'
<p>V čínskej multicentrickej kohorte 1258 hospitalizovaných pacientov s chronickou chorobou obličiek (CKD), ktorí začali užívať inhibítor sodíkovo-glukózového kotransportéra 2 (SGLT2i), klesla odhadovaná glomerulová filtrácia (eGFR) o 20 % a viac v priebehu 14 až 30 dní u 22,5 % z nich. Takýto pokles bol spojený s vyššou mortalitou počas nasledujúcich 45 dní, nie však neskôr. Ide o observačný výsledok založený na 28 úmrtiach. [1]</p>
<figure><img src="img/pokles-egfr-po-inhibitoroch-sglt2-kratkodoba-mortalita.jpg" width="1600" height="1000" loading="lazy" alt="Nemocničné lôžko s monitorom a skúmavkami na odber krvi na stolíku."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Inhibítory SGLT2 sú podľa odporúčania KDIGO 2024 základnou liečbou CKD pri diabete 2. typu aj pri ďalších indikáciách, ak je eGFR aspoň 20 ml/min/1,73 m². [4] Po ich začatí sa typicky objaví počiatočný reverzibilný pokles eGFR, ktorý sa vysvetľuje hemodynamickým účinkom na glomerul.</p>
<p>V skúšaní CREDENCE klesla eGFR o viac ako 10 % po troch týždňoch u 45 % pacientov s kanagliflozínom a u 21 % s placebom. Pokles o viac ako 30 % bol zriedkavý (4 % oproti 2 %). Dlhodobý vývoj eGFR a bezpečnosť boli u liečených pacientov podobné bez ohľadu na veľkosť počiatočného poklesu. [2] Metaanalýza individuálnych údajov 23 340 účastníkov štyroch skúšaní s empagliflozínom zistila, že obličkový prínos bol podobný v podskupinách podľa predpokladanej veľkosti počiatočného poklesu. [3] Tieto údaje však pochádzajú zo starostlivo vybraných populácií klinických skúšaní, nie z hospitalizovaných pacientov.</p>
<h2>Metodika</h2>
<p>Autori využili čínsky register China Renal Data System s elektronickými záznamami z 33 univerzitných nemocníc a s napojením na register príčin úmrtí. Zaradili dospelých hospitalizovaných pacientov s CKD a eGFR aspoň 20 ml/min/1,73 m², ktorí počas hospitalizácie prvý raz dostali SGLT2i. Vylúčili pacientov s podozrením na akútne poškodenie obličiek pri začatí liečby, s dialýzou alebo transplantáciou a bez opakovaného kreatinínu 14 až 30 dní po začatí. [1]</p>
<p>Expozíciou bol pokles eGFR o 20 % a viac v tomto období, pri viacerých meraniach sa použila najnižšia hodnota. Sledovanie začínalo 30. deň (landmark). Ukazovateľmi boli celková mortalita do 45 dní a mortalita od 46. dňa do jedného roka. Analýza používala Coxov model váhovaný inverznou pravdepodobnosťou expozície. [1]</p>
<h2>Výsledky</h2>
<p>Priemerný vek bol 64,4 roka, 69,3 % tvorili muži, 73,8 % malo diabetes a 32,3 % srdcové zlyhávanie. Medián eGFR pred liečbou bol 66,8 ml/min/1,73 m². U pacientov s veľkým poklesom klesla eGFR z mediánu 60,4 na 39,7 ml/min/1,73 m². Veľký pokles bol častejší u starších pacientov, pri srdcovom zlyhávaní, pri užívaní diuretík a v štádiách CKD 2 až 4. [1]</p>
<div class="table-responsive" role="region" aria-label="Pokles eGFR po SGLT2i a mortalita" tabindex="0">
<table>
<thead><tr><th scope="col">Obdobie</th><th scope="col">Úmrtia: pokles ≥ 20 % / &lt; 20 %</th><th scope="col">Upravený pomer rizík (95 % CI)</th></tr></thead>
<tbody>
<tr><th scope="row">Do 45 dní</th><td>20 / 8</td><td>8,08 (od 3,41 do 19,13)</td></tr>
<tr><th scope="row">Od 46. dňa do 1 roka</th><td>neuvedené v abstrakte</td><td>0,91 (od 0,48 do 1,74)</td></tr>
</tbody>
</table>
</div>
<p>Incidencia úmrtí do 45 dní bola 5,2 oproti 0,6 na 100 pacientomesiacov. [1]</p>
<h2>Interpretácia</h2>
<p>Najpravdepodobnejšie vysvetlenie je, že veľký pokles eGFR po začatí liečby počas hospitalizácie signalizuje celkový stav pacienta, napríklad objemovú depléciu, hemodynamickú nestabilitu alebo prebiehajúcu akútnu chorobu. Tomu zodpovedá aj to, že riziko sa sústredilo do krátkeho obdobia a neskôr zaniklo. Štúdia nedokazuje, že úmrtia spôsobil liek alebo samotný pokles filtrácie. Autori túto možnosť reziduálneho skreslenia výslovne uvádzajú. [1]</p>
<p>Pomer rizík 8,08 vyzerá dramaticky, no stojí na 28 úmrtiach. Model s viacerými premennými mal pri krátkodobej mortalite len štyri udalosti na premennú. To je pod hranicou, ktorá sa pre stabilný odhad bežne požaduje, a široký interval spoľahlivosti to potvrdzuje. [1]</p>
<p>Prakticky výsledok neznamená, že SGLT2i treba vysadiť pri každom poklese eGFR. Dôkazy zo skúšaní ukazujú, že počiatočný pokles je častý a prínos liečby zostáva zachovaný. [2, 3] Podporuje skôr dôslednosť pri začatí liečby u hospitalizovaného pacienta: posúdiť objemový stav a súbežné diuretiká, skontrolovať kreatinín v priebehu dvoch až štyroch týždňov a pri poklese o 20 % a viac hľadať jeho príčinu.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Retrospektívny observačný dizajn; závažnosť akútnej choroby nebola úplne zachytená.</li>
<li>Málo udalostí v krátkodobej analýze a nepresný odhad.</li>
<li>Len hospitalizovaní pacienti z čínskych univerzitných nemocníc.</li>
<li>Chýba porovnanie s pacientmi bez SGLT2i, preto nie je známe, či je vzťah špecifický pre túto liečbu.</li>
<li>Pokračovanie alebo vysadenie liečby po poklese štúdia nehodnotila.</li>
</ul>
<h2>Záver</h2>
<p>Pokles eGFR o 20 % a viac po začatí SGLT2i počas hospitalizácie bol častý a spojený s vyššou krátkodobou mortalitou. Treba ho chápať ako varovný signál, ktorý vyžaduje klinické posúdenie, nie ako dôkaz škodlivosti liečby.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Qi Gao, Zhou Ma, Weirong Ren, Yaping Yu, Lunlun Wu, Zhiqin Zhang, Zhongcai Wu, Shiyu Zhou, Licong Su, Yanqin Li, Fan Luo, Yuxin Lin, Junwu Dong, Honglan Wei. Substantial declines in eGFR after initiation of SGLT2-inhibitors associate with increased short-term mortality in hospitalized patients with CKD. Clin Kidney J. 2026;19(11):sfag386. <a href="https://pubmed.ncbi.nlm.nih.gov/43034494/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/ckj/sfag386" target="_blank" rel="noopener noreferrer">DOI 10.1093/ckj/sfag386</a> · <a href="https://academic.oup.com/ckj/article/doi/10.1093/ckj/sfag386/9004466" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Megumi Oshima, Meg J Jardine, Rajiv Agarwal, George Bakris, Christopher P Cannon, David M Charytan, Dick de Zeeuw, Robert Edwards, Tom Greene, Adeera Levin, Soo Kun Lim, Kenneth W Mahaffey, Bruce Neal, Carol Pollock, Norman Rosenthal, David C Wheeler, Hong Zhang, Bernard Zinman, Vlado Perkovic, Hiddo J L Heerspink. Insights from CREDENCE trial indicate an acute drop in estimated glomerular filtration rate during treatment with canagliflozin with implications for clinical practice. Kidney Int. 2021;99(4):999-1009. <a href="https://pubmed.ncbi.nlm.nih.gov/33316282/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2020.10.042" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2020.10.042</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253820314137" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>William G Herrington, Zhaojing J Che, Rebecca Sardell, Alistair J Roddick, Parminder K Judge, Christoph Wanner, Sibylle J Hauske, Stefan Anker, Javed Butler, Gerasimos Filippatos, Milton Packer, Faiez Zannad, Dominik Steubl, Martina Brueckmann, Jennifer B Green, Jonathan R Emberson, Martin J Landray, Colin Baigent, Richard Haynes, Natalie Staplin. Effects of empagliflozin on conventional and exploratory acute and chronic kidney outcomes: an individual participant-level meta-analysis. Lancet Diabetes Endocrinol. 2025;13(12):1003-1014. <a href="https://pubmed.ncbi.nlm.nih.gov/41082889/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/S2213-8587(25)00222-0" target="_blank" rel="noopener noreferrer">DOI 10.1016/S2213-8587(25)00222-0</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2213858725002220" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group. KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney Int. 2024;105(4S):S117-S314. <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253823007664" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'pokles-egfr-po-inhibitoroch-sglt2-kratkodoba-mortalita',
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
