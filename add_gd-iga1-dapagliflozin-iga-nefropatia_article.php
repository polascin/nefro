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
    'title' => 'Galaktózovo deficientný IgA1 po začatí dapagliflozínu pri IgA nefropatii',
    'slug' => 'gd-iga1-dapagliflozin-iga-nefropatia',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'U 29 pacientov s IgA nefropatiou klesli po začatí dapagliflozínu hodnoty Gd-IgA1 v sére aj v moči. Štúdia nemala kontrolnú skupinu a autori ju označujú za generujúcu hypotézy.',
    'content' => <<<'HTML'
<p>Malá japonská analýza 29 pacientov s IgA nefropatiou sledovala po začatí liečby dapagliflozínom ukazovatele galaktózovo deficientného IgA1 (Gd-IgA1) v sére a v moči. Ich hodnoty klesli do 12. týždňa a zostali nižšie aj v 48. týždni. Väčší skorý pokles Gd-IgA1 v moči súvisel s priaznivejším vývojom eGFR, a to aj po zohľadnení zmeny proteinúrie. Štúdia nemala kontrolnú skupinu a autori ju označujú za generujúcu hypotézy. [1]</p>
<figure><img src="img/gd-iga1-dapagliflozin-iga-nefropatia.jpg" width="1600" height="1000" loading="lazy" alt="Molekuly imunoglobulínu A s glykánovými reťazcami v trojrozmernom zobrazení."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Gd-IgA1 a viacstupňový model IgA nefropatie</h2>
<p>Patogenéza IgA nefropatie sa vysvetľuje viacstupňovým modelom. Prvým krokom je tvorba IgA1 s nedostatočnou galaktozyláciou pántovej oblasti (Gd-IgA1), druhým vznik protilátok IgG alebo IgA proti Gd-IgA1, tretím tvorba imunokomplexov a štvrtým ich ukladanie v glomeruloch. [2] Gd-IgA1 v sére aj v moči sa preto skúma ako biomarker aktivity choroby a prognózy.</p>
<p>Inhibítory SGLT2 zlepšujú obličkové výsledky aj pri IgA nefropatii. V prešpecifikovanej analýze skúšania DAPA-CKD s 270 pacientmi s IgA nefropatiou znížil dapagliflozín riziko primárneho zloženého výsledku (pomer rizík 0,29; 95 % CI od 0,12 do 0,73) a pomer albumínu a kreatinínu v moči o 26 % oproti placebu. [3] Účinok sa pripisuje hemodynamickým a metabolickým mechanizmom. Či ovplyvňuje aj imunologické procesy špecifické pre IgA nefropatiu, nie je známe.</p>
<h2>Metodika</h2>
<p>Kanazawa a spolupracovníci urobili retrospektívnu sekundárnu analýzu multicentrickej prospektívnej kohorty pacientov s bioptickým potvrdením IgA nefropatie, ktorí začali dapagliflozín. Gd-IgA1 v sére a v moči merali v týždňoch 0, 12 a 48 metódou ELISA s monoklonovou protilátkou KM55, ktorá je nezávislá od lektínov. Sklon eGFR pred liečbou a po nej hodnotili lineárnymi zmiešanými modelmi s dvoma úsekmi. Vylúčili pacienta, ktorému počas sledovania pridali imunosupresiu, a troch pacientov bez kompletných vzoriek. [1]</p>
<p>Pacienti mali na začiatku medián eGFR 44,9 ml/min/1,73 m², medián pomeru bielkoviny a kreatinínu v moči 0,42 g/g a od biopsie uplynulo v mediáne 96 mesiacov. Blokátor systému renín-angiotenzín užívalo 82,8 % pacientov, imunosupresiu v minulosti dostávalo 51,7 % a na začiatku troch pacientov, ktorým sa liečba počas sledovania nemenila. [1]</p>
<h2>Výsledky</h2>
<p>Pomery Gd-IgA1 ku kreatinínu a Gd-IgA1 k IgA v moči klesli od začiatku do 12. týždňa a zostali nižšie v 48. týždni. Gd-IgA1 v sére klesol v 12. týždni a pomer Gd-IgA1 k IgA v sére bol nižší v 12. aj 48. týždni. [1]</p>
<div class="table-responsive" role="region" aria-label="Sklon eGFR pred dapagliflozínom a po ňom" tabindex="0">
<table>
<thead><tr><th scope="col">Obdobie</th><th scope="col">Sklon eGFR (ml/min/1,73 m² za rok)</th></tr></thead>
<tbody>
<tr><th scope="row">Pred začatím liečby</th><td>-3,50</td></tr>
<tr><th scope="row">Po začatí liečby</th><td>0,03</td></tr>
</tbody>
</table>
</div>
<p>Väčší skorý pokles pomeru Gd-IgA1 ku kreatinínu v moči súvisel s priaznivejším sklonom eGFR po začatí liečby (β 0,555; 95 % CI od 0,185 do 0,925; p = 0,003). Súvislosť pretrvala aj po zohľadnení skorej zmeny proteinúrie (β 0,572; 95 % CI od 0,174 do 0,971; p = 0,005), v analýze obmedzenej na eGFR od 12. týždňa a v ďalších analýzach citlivosti. [1]</p>
<h2>Ako výsledok čítať</h2>
<p>Zmena sklonu eGFR z -3,50 na 0,03 ml/min/1,73 m² za rok pôsobí presvedčivo, bez kontrolnej skupiny ju však nemožno pripísať dapagliflozínu. Pri ochoreniach s kolísavou aktivitou sa môže uplatniť regresia k priemeru a zaradenie pacientov v období progresie. Vplyv môžu mať aj súbežná optimalizácia podpornej liečby a krátky čas sledovania.</p>
<p>Podobne pokles Gd-IgA1 nemusí znamenať imunologický účinok dapagliflozínu. Gd-IgA1 v moči môže odrážať aj priepustnosť glomerulového filtra a hemodynamické zmeny, ktoré inhibítory SGLT2 vyvolávajú. Autori túto možnosť čiastočne ošetrili úpravou o zmenu proteinúrie, súvislosť však zostala. Sami zdôrazňujú, že výsledky nepreukazujú biologický účinok špecifický pre dapagliflozín. [1]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Len 29 pacientov z jedného japonského súboru.</li>
<li>Bez kontrolnej skupiny, retrospektívna sekundárna analýza.</li>
<li>Sledovanie 48 týždňov, výsledkom je sklon eGFR, nie tvrdé obličkové výsledky.</li>
<li>Dlhé trvanie choroby od biopsie (medián osem rokov) a polovica pacientov s imunosupresiou v anamnéze; výsledok nemusí platiť pre novodiagnostikované ochorenie.</li>
<li>Meranie Gd-IgA1 nie je v bežnej klinickej praxi štandardizované.</li>
</ul>
<h2>Klinický význam</h2>
<p>Praktické rozhodovanie sa nemení: inhibítory SGLT2 majú pri IgA nefropatii oporu v randomizovaných údajoch. [3] Práca otvára otázku, či by Gd-IgA1 v moči mohol slúžiť ako skorý ukazovateľ odpovede na liečbu, nezávislý od proteinúrie. Na to treba kontrolované štúdie a štandardizované meranie.</p>
<h2>Záver</h2>
<p>Po začatí dapagliflozínu u pacientov s IgA nefropatiou klesli ukazovatele Gd-IgA1 v sére aj v moči a väčší skorý pokles v moči súvisel s priaznivejším vývojom eGFR. Pre malý súbor bez kontrolnej skupiny ide o hypotézu, nie o dôkaz imunologického účinku inhibítorov SGLT2.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Tatsuro Kanazawa, Masaya Saito, Atsushi Komatsuda, Hiroshi Ohtani, Masato Sawamura, Masatoyo Ozawa, Mai Sakaguchi, Takuya Kumagai, Fumito Abe, Ayano Saito, Naoto Takahashi. Galactose-Deficient Immunoglobulin A1 Changes After Dapagliflozin in IgA Nephropathy. Kidney Int Rep. 2027;12(1):107149. <a href="https://pubmed.ncbi.nlm.nih.gov/43107050/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.ekir.2026.107149" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2026.107149</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2468024926033814" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Hitoshi Suzuki. Biomarkers for IgA nephropathy on the basis of multi-hit pathogenesis. Clin Exp Nephrol. 2019;23(1):26-31. <a href="https://pubmed.ncbi.nlm.nih.gov/29740706/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1007/s10157-018-1582-2" target="_blank" rel="noopener noreferrer">DOI 10.1007/s10157-018-1582-2</a> · <a href="https://link.springer.com/article/10.1007/s10157-018-1582-2?error=cookies_not_supported&amp;code=a008932e-bd7a-46fe-8d37-fb0871aab3f0" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>David C Wheeler, Robert D Toto, Bergur V Stefánsson, Niels Jongs, Glenn M Chertow, Tom Greene, Fan Fan Hou, John J V McMurray, Roberto Pecoits-Filho, Ricardo Correa-Rotter, Peter Rossing, C David Sjöström, Kausik Umanath, Anna Maria Langkilde, Hiddo J L Heerspink, DAPA-CKD Trial Committees and Investigators. A pre-specified analysis of the DAPA-CKD trial demonstrates the effects of dapagliflozin on major adverse kidney events in patients with IgA nephropathy. Kidney Int. 2021;100(1):215-224. <a href="https://pubmed.ncbi.nlm.nih.gov/33878338/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2021.03.033" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2021.03.033</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253821003963" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'gd-iga1-dapagliflozin-iga-nefropatia',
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
