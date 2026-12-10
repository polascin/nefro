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
    'title' => 'Živí darcovia obličky vo veku 65 rokov a viac: prežívanie štepu podľa veku príjemcu',
    'slug' => 'zivi-darcovia-nad-65-rokov-prezivanie-stepu-vek-prijemcu',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'V registri SRTR so 106 966 príjemcami zlyhával štep od žijúceho darcu vo veku 65 rokov a viac u príjemcov od 35 rokov podobne často ako štep od mladého darcu. Vyššie riziko mali len mladí príjemcovia.',
    'content' => <<<'HTML'
<p>Analýza amerického registra SRTR (Scientific Registry of Transplant Recipients) so 106 966 príjemcami obličky od žijúceho darcu zistila, že štep od darcu vo veku 65 rokov a viac zlyháva pri príjemcoch od 35 rokov podobne často ako štep od darcu mladšieho ako 35 rokov. Vyššie riziko sa ukázalo len u príjemcov mladších ako 35 rokov. [1]</p>
<figure><img src="img/zivi-darcovia-nad-65-rokov-prezivanie-stepu-vek-prijemcu.jpg" width="1600" height="1000" loading="lazy" alt="Dve prázdne nemocničné lôžka vedľa seba v pokojnej izbe so svetlom z okna."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Pri staršom žijúcom darcovi sa obvykle zvažujú dve otázky: bezpečnosť samotného darcu a životnosť darovanej obličky. Odporúčanie KDIGO (Kidney Disease: Improving Global Outcomes) pre žijúcich darcov z roku 2017 nestanovuje hornú vekovú hranicu a rozhodnutie viaže na individuálne posúdenie rizík darcu. [3] Údaje o tom, ako dlho starší štep vydrží v konkrétnom príjemcovi, boli doteraz neúplné, lebo predchádzajúce analýzy nezohľadňovali úmrtie príjemcu ako konkurenčnú udalosť ani vek príjemcu.</p>
<h2>Metodika</h2>
<p>Autori zahrnuli príjemcov obličky od žijúceho darcu transplantovaných v USA v rokoch 2000 až 2020, z toho 2376 s darcom vo veku 65 rokov a viac. Koncovým ukazovateľom bolo zlyhanie štepu, definované návratom na dialýzu alebo opakovanou transplantáciou. Úmrtie s funkčným štepom sa modelovalo ako konkurenčné riziko a autori sledovali, či vplyv veku darcu závisí od veku príjemcu. Referenčnou skupinou boli príjemcovia mladší ako 35 rokov s darcom mladším ako 35 rokov. [1]</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Riziko zlyhania štepu od darcu vo veku 65 rokov a viac podľa veku príjemcu" tabindex="0">
<table>
<thead><tr><th scope="col">Vek príjemcu</th><th scope="col">SHR zlyhania štepu (95 % IS)</th></tr></thead>
<tbody>
<tr><th scope="row">menej ako 35 rokov</th><td>1,77 (1,15 až 2,27)</td></tr>
<tr><th scope="row">35 až 49 rokov</th><td>1,14 (0,60 až 2,18)</td></tr>
<tr><th scope="row">50 až 64 rokov</th><td>0,72 (0,38 až 1,39)</td></tr>
<tr><th scope="row">65 rokov a viac</th><td>0,65 (0,33 až 1,29)</td></tr>
</tbody>
</table>
</div>
<p>SHR je pomer subdistribučných hazardov v modeli s konkurenčným rizikom úmrtia; porovnanie je voči mladému príjemcovi s mladým darcom. V troch starších skupinách príjemcov sa rozdiel nepotvrdil. [1] Časopis k článku neskôr publikoval opravu; čísla v abstrakte opravy sa zhodujú s pôvodnými. [2]</p>
<h2>Interpretácia</h2>
<p>Výsledok podporuje úvahu, že starší, inak vhodný žijúci darca je pre príjemcu stredného a vyššieho veku rozumnou možnosťou, najmä ak je alternatívou dlhé čakanie na obličku od zosnulého darcu. Pre mladého príjemcu, ktorý potrebuje štep na desaťročia, zostáva vek darcu dôležitým faktorom. [1]</p>
<p>Neprítomnosť významného rozdielu v starších skupinách však neznamená preukázanú rovnocennosť. Intervaly spoľahlivosti sú široké a starší darcovia prešli prísnym výberom, takže výsledok sa týka zdravých, starostlivo vyšetrených ľudí, nie všetkých 65-ročných. Bezpečnosť samotného darcu analýza nehodnotila; tú treba posúdiť samostatne. [1][3]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Retrospektívna analýza registra s rizikom reziduálneho skreslenia výberom darcov aj príjemcov.</li>
<li>Malý počet štepov od darcov vo veku 65 rokov a viac v jednotlivých vekových skupinách príjemcov.</li>
<li>Výsledky darcov po nefrektómii analýza nehodnotila.</li>
<li>Článok vychádza z abstraktu, plný text nebol dostupný.</li>
</ul>
<h2>Záver</h2>
<p>U príjemcov od 35 rokov nebolo prežívanie štepu od žijúceho darcu vo veku 65 rokov a viac horšie ako pri mladom darcovi. Vek darcu by preto sám osebe nemal vylúčiť inak vhodného staršieho darcu pre príjemcu stredného alebo vyššieho veku. [1]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Eoghan White, Matthew Kadatz, James Lan, Elizabeth Hendren, Gal Avgay, Vikas S Sridhar, Wanda Rojas, Darragh O&#x27;Donoghue, Janice Borg, Jagbir Gill, Deirdre Sawinski, John S Gill. The allograft survival of kidneys from living donors aged ≥65 years is similar to that of younger living donors in recipients aged ≥35 years. Am J Transplant. 2026;26(8):1923-1932. <a href="https://pubmed.ncbi.nlm.nih.gov/42061616/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.ajt.2026.04.020" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ajt.2026.04.020</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S1600613526002285" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Eoghan White, Matthew Kadatz, James Lan, Elizabeth Hendren, Gal Avgay, Vikas S Sridhar, Wanda Rojas, Darragh O&#x27;Donoghue, Janice Borg, Jagbir Gill, Deirdre Sawinski, John S Gill. The allograft survival of kidneys from living donors ≥65 years is similar to that of younger living donors in recipients ≥35 years. Am J Transplant. 2026. Online pred tlačou. <a href="https://pubmed.ncbi.nlm.nih.gov/43161120/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.ajt.2026.10.013" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ajt.2026.10.013</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S1600613526028480" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Krista L Lentine, Bertram L Kasiske, Andrew S Levey, Patricia L Adams, Josefina Alberú, Mohamed A Bakr, Lorenzo Gallon, Catherine A Garvey, Sandeep Guleria, Philip Kam-Tao Li, Dorry L Segev, Sandra J Taler, Kazunari Tanabe, Linda Wright, Martin G Zeier, Michael Cheung, Amit X Garg. KDIGO Clinical Practice Guideline on the Evaluation and Care of Living Kidney Donors. Transplantation. 2017;101(8S Suppl 1):S1-S109. <a href="https://pubmed.ncbi.nlm.nih.gov/28742762/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1097/TP.0000000000001769" target="_blank" rel="noopener noreferrer">DOI 10.1097/TP.0000000000001769</a> · <a href="https://journals.lww.com/00007890-201708001-00006" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'zivi-darcovia-nad-65-rokov-prezivanie-stepu-vek-prijemcu',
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
