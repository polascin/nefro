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
    'title' => 'Objem a osmolalita moču a recidíva urolitiázy: analýza skúšania PUSH',
    'slug' => 'objem-a-osmolalita-moca-recidiva-urolitiazy-push',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'V sekundárnej analýze skúšania PUSH s 1461 pacientmi bolo už zvýšenie objemu moču o približne 440 ml denne spojené s nižším rizikom recidívy urolitiázy, aj pod cieľom 2,5 litra.',
    'content' => <<<'HTML'
<p>Sekundárna analýza randomizovaného skúšania PUSH s 1461 pacientmi s recidivujúcou urolitiázou ukázala, že aj mierne zvýšenie objemu moču, približne o 440 ml za deň, bolo spojené s nižším rizikom ďalšieho konkrementu. Platilo to aj vtedy, keď pacient odporúčaný objem 2,5 litra za deň nedosiahol. Nižšia osmolalita moču bola spojená s menším počtom symptomatických epizód. [1]</p>
<figure><img src="img/objem-a-osmolalita-moca-recidiva-urolitiazy-push.jpg" width="1600" height="1000" loading="lazy" alt="Pohár vody a sklenená fľaša na stole pri okne."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinická otázka</h2>
<p>Zvýšený príjem tekutín je základom prevencie recidívy urolitiázy. Odporúčania obvykle stanovujú cieľ v podobe objemu moču aspoň 2,5 litra za deň. [1] Americká urologická asociácia (AUA) aktualizovala v roku 2026 odporúčanie pre medikamentóznu liečbu urolitiázy vrátane hodnotenia rizikových pacientov, metabolického vyšetrenia a diétnych opatrení. [2]</p>
<p>V praxi však mnohí pacienti cieľový objem nedosiahnu. Je preto dôležité vedieť, či má zmysel aj čiastočné zvýšenie diurézy a či existuje ukazovateľ, ktorý lepšie odráža skutočnú hydratáciu ako samotný objem moču.</p>
<h2>Metodika</h2>
<p>Skúšanie PUSH (Prevention of Urinary Stones With Hydration) prebehlo v šiestich centrách v USA od októbra 2017 do apríla 2024. Zaradilo dospelých s aspoň jednou symptomatickou epizódou urolitiázy počas posledných troch rokov a s objemom moču za 24 hodín pod 2 litre. Táto sekundárna analýza hodnotila zmenu objemu moču oproti začiatku a dosiahnutý objem aj osmolalitu moču, definované ako priemer zberov moču za 24 hodín po dvoch týždňoch a po 6, 12, 18 a 24 mesiacoch. [1]</p>
<p>Ukazovateľmi boli čas do symptomatickej epizódy a kompozit symptomatickej alebo rádiologicky zistenej recidívy po dvoch rokoch. Modely boli upravené o vek, pohlavie, index telesnej hmotnosti, rasu, anamnézu urolitiázy, randomizačné rameno a počiatočný objem moču. [1]</p>
<h2>Výsledky</h2>
<p>Priemerný vek 1461 účastníkov bol 47,3 roka a 56,2 % tvorili ženy. Priemerný objem moču na začiatku bol 1,3 litra za deň a dosiahnutý objem 1,8 litra za deň. Medián zvýšenia objemu bol 438,3 ml za deň (interkvartilové rozpätie od 0,3 do 932,0). [1]</p>
<div class="table-responsive" role="region" aria-label="Objem a osmolalita moču a recidíva urolitiázy v skúšaní PUSH" tabindex="0">
<table>
<thead><tr><th scope="col">Expozícia</th><th scope="col">Výsledok</th></tr></thead>
<tbody>
<tr><th scope="row">Zvýšenie objemu moču aspoň o 438,3 ml za deň</th><td>symptomatická alebo rádiologická recidíva: OR 0,76 (95 % CI od 0,59 do 0,98)</td></tr>
<tr><th scope="row">Trvalo vyšší objem od začiatku do konca skúšania</th><td>OR 0,67 (95 % CI od 0,51 do 0,87)</td></tr>
<tr><th scope="row">Dosiahnutá osmolalita, najnižšia oproti najvyššej kvintile</th><td>symptomatické epizódy 17,8 % oproti 25,5 % (p = 0,04)</td></tr>
<tr><th scope="row">Dosiahnutý objem, najnižšia oproti najvyššej kvintile</th><td>symptomatické epizódy 26,7 % oproti 21,3 % (p = 0,12)</td></tr>
</tbody>
</table>
</div>
<p>OR je upravený pomer šancí, CI interval spoľahlivosti. [1]</p>
<h2>Interpretácia</h2>
<p>Hlavné zistenie je povzbudivé pre pacientov, ktorí cieľ 2,5 litra nedosiahnu. Zvýšenie objemu moču o necelého pol litra za deň bolo spojené s približne o štvrtinu nižšou šancou recidívy, aj keď konečný objem zostal pod odporúčanou hranicou. [1] Pre klinika to znamená, že cieľ nemusí byť formulovaný ako všetko alebo nič a že aj realistická zmena návykov môže mať význam.</p>
<p>Zaujímavý je rozdiel medzi objemom a osmolalitou. Dosiahnutý objem moču nebol s počtom symptomatických epizód štatisticky spojený, osmolalita áno. Osmolalita odráža koncentráciu všetkých rozpustených látok a môže lepšie vypovedať o tom, ako veľmi je moč presýtený. Autori ju preto navrhujú ako doplnok k bežnému hodnoteniu zberu moču za 24 hodín. [1] Ide však o asociáciu z post hoc rozdelenia do kvintil, nie o overený cieľ liečby.</p>
<p>Výsledky platia pre pacientov s recidivujúcou urolitiázou a nízkou diurézou. Nedajú sa automaticky preniesť na pacientov s CKD, so srdcovým zlyhaním alebo s obmedzením tekutín, kde je potrebné odporúčania o príjme tekutín individualizovať.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Sekundárna analýza: rozdelenie podľa dosiahnutého objemu nie je randomizované a autori zistenia označujú za exploratívne.</li>
<li>Pacienti, ktorí zvýšili príjem tekutín, sa mohli líšiť aj inými návykmi, napríklad stravou.</li>
<li>Osmolalita na začiatku nebola podmienkou zaradenia, preto bolo údajov o osmolalite menej ako o objeme a s časom ubúdali aj zbery moču.</li>
<li>Rádiologická recidíva sa hodnotila v jedinom časovom bode po dvoch rokoch.</li>
<li>Pacienti pochádzali prevažne z akademických centier terciárnej starostlivosti.</li>
</ul>
<h2>Záver</h2>
<p>Pri recidivujúcej urolitiáze sa oplatí aj mierne zvýšenie objemu moču. Osmolalita moču môže byť užitočným doplnkom hodnotenia hydratácie. Oba závery vychádzajú zo sekundárnej analýzy a potrebujú potvrdenie, no podporujú realistické a postupné ciele pri poradenstve o príjme tekutín.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Jonathan D Harper, John C Lieske, Alana C Desai, Gregory E Tasian, Miloni Shah, Charles D Scales, Peter P Reese, Sri Sivalingam, Hussein R Al-Khalidi, Ziya Kirkali, Naim M Maalouf. Urinary Volume, Osmolality, and Risk of Recurrent Stones: A Secondary Analysis of a Randomized Clinical Trial. JAMA Netw Open. 2026;9(12):e2646985. <a href="https://pubmed.ncbi.nlm.nih.gov/43131046/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1001/jamanetworkopen.2026.46985" target="_blank" rel="noopener noreferrer">DOI 10.1001/jamanetworkopen.2026.46985</a> · <a href="https://jamanetwork.com/journals/jamanetworkopen/fullarticle/2857286" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Margaret S Pearle, Brian R Matlaga, Jodi A Antonelli, Gary N Asher, Thomas Chi, Ryan S Hsi, Sennett K Kim, Erin Kirkby, Bodo Knudsen, Kevin Koo, Naim M Maalouf, Vernon M Pais, Ann Paris, Kristina L Penniston, Kymora B Scotland, Necole Streeper, Gregory Tasian, Kyle D Wood, Justin B Ziemba. Medical Management of Kidney Stones: AUA Guideline (2026) Part I: Evaluation of Patients With Kidney Stones and Dietary Management of Patients With Calcium Stones. J Urol. 2026;216(5):613-622. <a href="https://pubmed.ncbi.nlm.nih.gov/42529981/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1097/JU.0000000000005227" target="_blank" rel="noopener noreferrer">DOI 10.1097/JU.0000000000005227</a> · <a href="https://www.auajournals.org/doi/10.1097/JU.0000000000005227" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'objem-a-osmolalita-moca-recidiva-urolitiazy-push',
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
