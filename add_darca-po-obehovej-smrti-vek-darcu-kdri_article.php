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
    'title' => 'Riziko obličky od darcu po obehovej smrti závisí od veku darcu: dôsledky pre KDRI',
    'slug' => 'darca-po-obehovej-smrti-vek-darcu-kdri',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'V registri OPTN mali obličky od darcov po obehovej smrti mladších ako 55 rokov výsledky blízke darcom po smrti mozgu, pri starších darcoch riziko stúpalo. Interakcia bola len hraničná.',
    'content' => <<<'HTML'
<p>Analýza 102 634 transplantácií obličky od zosnulých darcov z amerického registra OPTN z rokov 2018 až 2024 naznačuje, že riziko spojené s darcom po obehovej smrti (DCD) nie je rovnaké vo všetkých vekových skupinách. Obličky od darcov DCD mladších ako 55 rokov mali výsledky podobné obličkám od darcov po smrti mozgu (DBD), pri darcoch nad 60 rokov riziko zlyhania štepu stúpalo. Test interakcie bol len na hranici štatistickej významnosti. [1]</p>
<figure><img src="img/darca-po-obehovej-smrti-vek-darcu-kdri.jpg" width="1600" height="1000" loading="lazy" alt="Chladiaci transportný box na orgány na nemocničnej chodbe."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Počet obličiek od darcov po obehovej smrti stále rastie. Na hodnotenie kvality obličky od zosnulého darcu sa v Spojených štátoch používa index rizika obličky od darcu (Kidney Donor Risk Index, KDRI). Pôvodný model vznikol na 69 440 transplantáciách z rokov 1995 až 2005 a obsahuje 14 faktorov darcu a transplantácie vrátane veku, hypertenzie, diabetu, kreatinínu, príčiny smrti a stavu DCD. Vyjadruje riziko zlyhania štepu v porovnaní so zdravým 40-ročným darcom. [2]</p>
<p>KDRI však pracuje so stavom DCD ako s pevným faktorom, ktorý zvyšuje riziko rovnako v každom veku darcu. [1] Britská registrová kohorta s 6490 transplantáciami z rokov 2005 až 2010 nezistila rozdiel v trojročnom prežívaní štepu medzi obličkami od darcov DCD a DBD (pomer rizík 1,14; 95 % interval spoľahlivosti od 0,95 do 1,36). Vek darcu nad 60 rokov zvyšoval riziko straty štepu pri oboch typoch darcov rovnako (pomer rizík 2,35 oproti darcom do 40 rokov), bez dodatočného rizika pri starších darcoch DCD. [3]</p>
<h2>Metodika</h2>
<p>Autori analyzovali dospelé transplantácie obličky od zosnulých darcov z databázy OPTN z rokov 2018 až 2024. Vek darcu modelovali prirodzenými kubickými splajnovými funkciami a v Coxových modeloch zlyhania štepu testovali interakciu veku a stavu DCD. Ostatné premenné, ako výška, hmotnosť, kreatinín, hypertenzia, diabetes a príčina smrti, transformovali podľa špecifikácie KDRI registra SRTR. Predpoklady modelu overovali Schoenfeldovými reziduami a výkonnosť indexom zhody. [1]</p>
<h2>Výsledky</h2>
<p>Stav DCD bol nezávisle spojený s horším prežívaním štepu (pomer rizík 1,46; 95 % interval spoľahlivosti od 1,06 do 2,02; p = 0,02). [1]</p>
<div class="table-responsive" role="region" aria-label="Riziko obličky od darcu DCD podľa veku" tabindex="0">
<table>
<thead><tr><th scope="col">Vek darcu</th><th scope="col">Približný pomer rizík zlyhania štepu DCD oproti DBD</th></tr></thead>
<tbody>
<tr><th scope="row">pod 55 rokov</th><td>1,0 až 1,3</td></tr>
<tr><th scope="row">70 rokov</th><td>približne 1,7</td></tr>
<tr><th scope="row">80 rokov</th><td>približne 2,0</td></tr>
</tbody>
</table>
</div>
<p>Test pomerom vierohodností, ktorý porovnával model s interakciou a bez nej, bol sugestívny, no nedosiahol konvenčnú hranicu významnosti (p = 0,06). [1]</p>
<h2>Interpretácia</h2>
<p>Ak sa zistenie potvrdí, znamená, že jednotná prirážka za DCD v KDRI nadhodnocuje riziko mladých obličiek DCD a podhodnocuje riziko starých. Pre prideľovanie a prijímanie orgánov by to malo praktický význam: mladá oblička DCD by mohla byť menej často odmietnutá len pre spôsob darcovstva. [1]</p>
<p>Výsledok je však v rozpore s britskými údajmi, kde starší darcovia DCD nemali dodatočné riziko oproti starším darcom DBD. [3] Rozdiel môže súvisieť s inými postupmi pri odbere a zachovaní orgánov, so studenou ischémiou, so strojovou perfúziou, s výberom darcov aj s obdobím. Hraničná významnosť interakcie a široké intervaly v krajných vekových skupinách nedovoľujú považovať vekovo závislé riziko za preukázané.</p>
<p>Pre slovenský transplantačný program, v ktorom sa darcovstvo po obehovej smrti len rozvíja, je štúdia skôr upozornením, že vek darcu a typ darcovstva treba hodnotiť spolu, nie ako dve nezávislé prirážky. O konkrétnych hraniciach pre prijatie orgánu nevypovedá.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Registrové observačné údaje so skresleným výberom: transplantujú sa len prijaté obličky, odmietnuté staršie obličky DCD v analýze chýbajú.</li>
<li>Interakcia veku a DCD nebola štatisticky významná na hladine 0,05.</li>
<li>Abstrakt neuvádza studenú ischémiu, strojovú perfúziu ani oneskorený nástup funkcie štepu.</li>
<li>Údaje zo Spojených štátov s ich postupmi prideľovania orgánov.</li>
<li>Článok vychádza z abstraktu, plný text nebol dostupný.</li>
</ul>
<h2>Záver</h2>
<p>Riziko spojené s darcovstvom po obehovej smrti pravdepodobne stúpa s vekom darcu a pri mladých darcoch je malé. Vekovo závislá úprava indexu KDRI je zaujímavou hypotézou, ktorá potrebuje overenie v ďalších registroch.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Daniel M Kaufman, James D Perkins, Ramasamy Bakthavatsalam, Nicolae Leca, Lena Sibulesky. Donation After Circulatory Death Risk Is Not Uniform Across Age: Implications for Interpreting the KDRI in the Modern Era. Clin Transplant. 2026;40(11):e70762. <a href="https://pubmed.ncbi.nlm.nih.gov/43084341/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1111/ctr.70762" target="_blank" rel="noopener noreferrer">DOI 10.1111/ctr.70762</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/ctr.70762" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Panduranga S Rao, Douglas E Schaubel, Mary K Guidinger, Kenneth A Andreoni, Robert A Wolfe, Robert M Merion, Friedrich K Port, Randall S Sung. A comprehensive risk quantification score for deceased donor kidneys: the kidney donor risk index. Transplantation. 2009;88(2):231-6. <a href="https://pubmed.ncbi.nlm.nih.gov/19623019/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1097/TP.0b013e3181ac620b" target="_blank" rel="noopener noreferrer">DOI 10.1097/TP.0b013e3181ac620b</a> · <a href="https://www.ovid.com/jnls/transplantjournal/abstract/10.1097/tp.0b013e3181ac620b~a-comprehensive-risk-quantification-score-for-deceased-donor" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Dominic M Summers, Rachel J Johnson, Alex Hudson, David Collett, Christopher J Watson, J Andrew Bradley. Effect of donor age and cold storage time on outcome in recipients of kidneys donated after circulatory death in the UK: a cohort study. Lancet. 2013;381(9868):727-34. <a href="https://pubmed.ncbi.nlm.nih.gov/23261146/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/S0140-6736(12)61685-7" target="_blank" rel="noopener noreferrer">DOI 10.1016/S0140-6736(12)61685-7</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0140673612616857" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'darca-po-obehovej-smrti-vek-darcu-kdri',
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
