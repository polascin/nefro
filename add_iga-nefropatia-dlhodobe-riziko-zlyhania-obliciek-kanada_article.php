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
    'title' => 'Dlhodobé riziko zlyhania obličiek pri IgA nefropatii: populačná kohorta z Kanady',
    'slug' => 'iga-nefropatia-dlhodobe-riziko-zlyhania-obliciek-kanada',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Riziko zlyhania obličiek po 20 rokoch bolo pri IgA nefropatii 50 až 60 %, pri proteinúrii pod 0,5 g/deň a zachovanej eGFR však pod 10 %. Predikčný nástroj rozlíšil štvrtinu pacientov s nízkym rizikom.',
    'content' => <<<'HTML'
<p>Populačná kohorta 1382 dospelých s IgA nefropatiou (IgAN) z Britskej Kolumbie ukázala, že riziko zlyhania obličiek po 20 rokoch dosahuje vo všetkých vekových skupinách 50 až 60 %. U pacientov s proteinúriou pod 0,5 g/deň a zachovanou eGFR však bolo pod 10 %. Medzinárodný predikčný nástroj pre IgAN dobre rozlíšil pacientov s nízkym a vysokým rizikom. [1]</p>
<figure><img src="img/iga-nefropatia-dlhodobe-riziko-zlyhania-obliciek-kanada.jpg" width="1600" height="1000" loading="lazy" alt="Kalendár a kartotéka zdravotných záznamov na stole v nefrologickej ambulancii."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Analýza britského registra RaDaR naznačila takmer stopercentné celoživotné riziko zlyhania obličiek pri IgAN, a to aj pri proteinúrii pod 0,5 g/deň. Iné kohorty to nepotvrdili. [1] Medzinárodný predikčný nástroj pre IgAN odhaduje riziko poklesu eGFR o 50 % alebo zlyhania obličiek z klinických a histologických údajov v čase biopsie. [2] Odporúčanie KDIGO 2025 kladie dôraz na zníženie proteinúrie a na liečbu pacientov s pretrvávajúcou proteinúriou. [3]</p>
<h2>Metodika</h2>
<p>Retrospektívna populačná kohorta zahŕňala všetkých dospelých s IgAN zistenou pri biopsii obličky v Britskej Kolumbii od 1. januára 2000 do 31. decembra 2020. Populácia bola multietnická: 36 % belochov, 30 % východoaziatov, 15 % Filipíncov a 11 % južných Ázijcov. Autori vypočítali incidenciu, prevalenciu, štandardizovaný pomer mortality a dlhodobé riziko zlyhania obličiek podľa kategórií predikčného nástroja. [1]</p>
<h2>Výsledky</h2>
<p>Incidencia bola 2,03 a prevalencia 31,03 na 100 000 obyvateľov. Mortalita bola ešte pred zlyhaním obličiek vyššia ako v bežnej populácii (štandardizovaný pomer 1,79). Riziko zlyhania obličiek po 20 rokoch bolo pod 10 % pri proteinúrii pod 0,5 g/deň s eGFR najmenej 60 ml/min/1,73 m² a pri proteinúrii 0,5 až 1 g/deň s eGFR najmenej 90 ml/min/1,73 m². Podľa predikčného nástroja stúpalo 20-ročné riziko z 22 na 93 % a ročný pokles eGFR z 1,6 na 8,1 ml/min/1,73 m². Až 22 % pacientov malo predpovedané riziko pod 6 % a ich skutočné 20-ročné riziko bolo 5 %. [1]</p>
<h2>Interpretácia</h2>
<p>Kohorta spresňuje obraz IgAN ako choroby s vysokým, ale nie univerzálnym rizikom. Pre pacienta s nízkou proteinúriou a dobrou funkciou obličiek je to dôležitá a upokojujúca informácia, ktorá zároveň neznamená ukončenie sledovania. Riziko sa môže meniť a nástroj hodnotí len situáciu v čase biopsie. [1][2]</p>
<p>Pri informovaní pacienta a rozhodovaní o liečbe tak dáva zmysel kombinovať aktuálnu proteinúriu a eGFR s výsledkom predikčného nástroja. Väčšina pacientov s proteinúriou nad 0,5 g/deň má dlhodobé riziko vysoké a ich liečbu nemožno odkladať. [1][3]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Retrospektívny dizajn, údaje z jednej kanadskej provincie.</li>
<li>Kategórie rizika podľa údajov v čase biopsie, bez zohľadnenia liečby počas sledovania.</li>
<li>Väčšina obdobia pred dostupnosťou novších liekov na IgAN.</li>
</ul>
<h2>Záver</h2>
<p>Dlhodobé riziko zlyhania obličiek pri IgAN je vysoké, no u pacientov s nízkou proteinúriou a zachovanou funkciou obličiek je malé. Medzinárodný predikčný nástroj spoľahlivo identifikuje približne štvrtinu pacientov s nízkym rizikom. [1][2]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Sinead Stoneman, Jialin Han, Jonathan Barratt, Richard Lafayette, Mohammad Atiquzzaman, Fei Tan Liu, Maziar Riazy, Sean J Barbour. Evaluating the Long-Term Risk of Kidney Failure in IgAN Using a Real-World Population-Level Cohort From Canada. Kidney Int Rep. 2026;11(12):107132. <a href="https://pubmed.ncbi.nlm.nih.gov/43022100/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.ekir.2026.107132" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2026.107132</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2468024926033644" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Sean J Barbour, Rosanna Coppo, Hong Zhang, Zhi-Hong Liu, Yusuke Suzuki, Keiichi Matsuzaki, Ritsuko Katafuchi, Lee Er, Gabriela Espino-Hernandez, S Joseph Kim, Heather N Reich, John Feehally, Daniel C Cattran, International IgA Nephropathy Network. Evaluating a New International Risk-Prediction Tool in IgA Nephropathy. JAMA Intern Med. 2019;179(7):942-952. <a href="https://pubmed.ncbi.nlm.nih.gov/30980653/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1001/jamainternmed.2019.0600" target="_blank" rel="noopener noreferrer">DOI 10.1001/jamainternmed.2019.0600</a> · <a href="https://jamanetwork.com/journals/jamainternalmedicine/fullarticle/2730331" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) IgAN and IgAV Work Group, Brad H Rovin, Jonathan Barratt, H Terence Cook, Irene L Noronha, Heather N Reich, Yusuke Suzuki, Sydney C W Tang, Hernán Trimarch, Jürgen Floege. KDIGO 2025 Clinical Practice Guideline for the Management of Immunoglobulin A Nephropathy (IgAN) and Immunoglobulin A Vasculitis (IgAV). Kidney Int. 2025;108(4S):S1-S71. <a href="https://pubmed.ncbi.nlm.nih.gov/40975564/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2025.04.004" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2025.04.004</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253825002790" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'iga-nefropatia-dlhodobe-riziko-zlyhania-obliciek-kanada',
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
