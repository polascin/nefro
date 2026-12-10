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
    'title' => 'Peritoneálna dialýza od začiatku alebo po úvodnej hemodialýze: trendy a výsledky v USA',
    'slug' => 'peritonealna-dialyza-po-hemodialyze-usrds-vysledky',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Podiel PD v prvom roku dialýzy sa v USA zdvojnásobil na 22 %. Tretina pacientov však prechádza na PD po hemodialýze a títo pacienti majú vyššiu mortalitu aj častejší návrat na hemodialýzu.',
    'content' => <<<'HTML'
<p>Analýza registra USRDS s 263 013 pacientmi, ktorí začali peritoneálnu dialýzu (PD) do jedného roka od začiatku dialyzačnej liečby, ukázala, že podiel PD v prvom roku sa v rokoch 2010 až 2022 zdvojnásobil z 11 na 22 %. Približne tretina pacientov však na PD prechádzala až po úvodnej hemodialýze a títo pacienti mali vyššiu mortalitu aj častejší návrat na hemodialýzu. [1]</p>
<figure><img src="img/peritonealna-dialyza-po-hemodialyze-usrds-vysledky.jpg" width="1600" height="1000" loading="lazy" alt="Vaky s roztokom na peritoneálnu dialýzu na stojane v spálni pri okne."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Pacient, ktorý začína dialýzu neplánovane, väčšinou dostane centrálny venózny katéter a hemodialýzu. Prechod na PD v nasledujúcich mesiacoch je bežnou cestou, ako mu umožniť domácu liečbu. Alternatívou je urgentný začiatok PD. Systematický prehľad Cochrane zo siedmich observačných štúdií s 991 účastníkmi zistil, že urgentne začatá PD môže znížiť výskyt bakteriémie spojenej s katétrom v porovnaní s hemodialýzou cez centrálny katéter (relatívne riziko 0,13). Väčšina ostatných výsledkov mala veľmi nízku istotu dôkazov. [2]</p>
<h2>Metodika</h2>
<p>Retrospektívna kohortová štúdia zahrnula pacientov s novým zlyhaním obličiek z amerického registra United States Renal Data System z rokov 2010 až 2022, ktorí začali PD do 365 dní. Skupinu „PD-First“ tvorili pacienti s PD od prvého dňa, skupinu „PD-Switch“ pacienti, ktorí začali hemodialýzou a na PD prešli v 1. až 365. dni. Sledovanými udalosťami boli úmrtie do roka, prechod na hemodialýzu v centre, transplantácia obličky a obnova funkcie obličiek. Čas do prvej udalosti modelovala upravená Coxova regresia. [1]</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Prechod z hemodialýzy na PD oproti PD od začiatku" tabindex="0">
<table>
<thead><tr><th scope="col">Výsledok (PD-Switch oproti PD-First)</th><th scope="col">Upravený pomer rizík (95 % IS)</th></tr></thead>
<tbody>
<tr><th scope="row">Mortalita</th><td>1,45 (1,40 až 1,50)</td></tr>
<tr><th scope="row">Prechod na hemodialýzu v centre</th><td>1,55 (1,52 až 1,59)</td></tr>
<tr><th scope="row">Transplantácia obličky</th><td>0,75 (0,71 až 0,78)</td></tr>
<tr><th scope="row">Obnova funkcie obličiek</th><td>1,15 (1,08 až 1,23)</td></tr>
</tbody>
</table>
</div>
<p>Pacienti so skorším prechodom z hemodialýzy mali viac pridružených ochorení a menej často boli pred dialýzou v starostlivosti nefrológa. Rozdiely boli v rokoch 2010 až 2021 stabilné s jednou výnimkou: rozdiel v prechode na hemodialýzu sa v posledných rokoch zväčšoval, z pomeru rizík 1,38 v roku 2014 na 1,80 v roku 2021 (p pre trend &lt; 0,001). [1]</p>
<h2>Interpretácia</h2>
<p>Horšie výsledky skupiny PD-Switch neznamenajú, že prechod z hemodialýzy na PD škodí. Skupiny sa líšili už na začiatku: pacienti s neplánovaným začiatkom dialýzy sú chorejší a menej pripravení. Štúdia meria skôr dôsledok neplánovaného začiatku ako vlastnosť modality. Častejšia obnova funkcie obličiek v skupine PD-Switch zapadá do toho, že časť pacientov začínala dialýzu pri akútnom poškodení obličiek. [1]</p>
<p>Praktické dôsledky sa týkajú organizácie starostlivosti. Ak tretina pacientov na PD prichádza po neplánovanej hemodialýze, včasná nefrologická starostlivosť a edukácia o modalitách môžu presunúť časť z nich do skupiny s plánovaným začiatkom. Rastúci rozdiel v návrate na hemodialýzu naznačuje, že pacienti po prechode potrebujú intenzívnejší tréning a podporu v prvých mesiacoch PD. Pri pacientovi bez cievneho prístupu sa ponúka aj urgentný začiatok PD, hoci dôkazy oň sú observačné. [1][2]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Retrospektívne registrové údaje s rizikom zvyškového skreslenia, najmä indikáciou.</li>
<li>Americká populácia a americký systém úhrad; prenos na slovenské pomery je obmedzený.</li>
<li>Do analýzy vstúpili len pacienti, ktorí PD skutočne začali do roka; tí, čo prechod plánovali a nezrealizovali, chýbajú.</li>
<li>Článok vychádza z abstraktu, plný text nebol dostupný.</li>
</ul>
<h2>Záver</h2>
<p>Využitie PD v prvom roku dialýzy v USA rastie, ale tretina pacientov k nej prichádza po úvodnej hemodialýze a títo pacienti majú horšiu prognózu. Výsledok hovorí najmä o cene neplánovaného začiatku dialýzy a o potrebe cielenej podpory po prechode na PD. [1][2]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Lawrence Slapcoff, Kaitlyn Repeck, Brian Bieber, Purna Mukhopadhyay, Eric Young, Ronald L Pisoni, Mihran Naljayan, Dinesh Chatoth, Nupur Gupta, Thao Pascual, Lauren Stern, Jenny Shen, Jeffrey Perl. Initial versus Early Hemodialysis-to-Peritoneal Dialysis Initiation: Temporal Trends and Clinical Outcomes in the United States. Clin J Am Soc Nephrol. 2026. Online pred tlačou. <a href="https://pubmed.ncbi.nlm.nih.gov/43159134/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.2215/CJN.0000001270" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.0000001270</a> · <a href="https://www.ovid.com/jnls/cjasn/abstract/10.2215/cjn.0000001270~initial-versus-early-hemodialysis-to-peritoneal-dialysis" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Htay Htay, David W Johnson, Jonathan C Craig, Armando Teixeira-Pinto, Carmel M Hawley, Yeoungjee Cho. Urgent-start peritoneal dialysis versus haemodialysis for people with chronic kidney disease. Cochrane Database Syst Rev. 2021;1(1):CD012899. <a href="https://pubmed.ncbi.nlm.nih.gov/33501650/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1002/14651858.CD012899.pub2" target="_blank" rel="noopener noreferrer">DOI 10.1002/14651858.CD012899.pub2</a> · <a href="http://doi.wiley.com/10.1002/14651858.CD012899.pub2" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'peritonealna-dialyza-po-hemodialyze-usrds-vysledky',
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
