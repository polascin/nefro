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
    'title' => 'Menej častá hemodialýza na začiatku liečby: údaje registra Austrálie a Nového Zélandu',
    'slug' => 'menej-casta-hemodialyza-anzdata-mortalita',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Menej ako tri sedenia týždenne na začiatku hemodialýzy dostáva v Austrálii a na Novom Zélande už 11 % pacientov. V registri to bolo spojené s mierne vyššou celkovou aj kardiovaskulárnou mortalitou.',
    'content' => <<<'HTML'
<p>Analýza registra ANZDATA s 53 369 pacientmi, ktorí v Austrálii a na Novom Zélande začali hemodialýzu v rokoch 2004 až 2023, ukázala nárast menej častej hemodialýzy (menej ako tri sedenia týždenne) z 3 na 11 % nových pacientov. Takýto začiatok bol spojený s mierne vyššou mortalitou zo všetkých príčin (pomer rizík 1,10) a kardiovaskulárnou mortalitou (1,20). Ide o observačnú asociáciu. [1]</p>
<figure><img src="img/menej-casta-hemodialyza-anzdata-mortalita.jpg" width="1600" height="1000" loading="lazy" alt="Prázdne dialyzačné kreslo pri hemodialyzačnom prístroji a nástenné hodiny bez číslic."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Inkrementálna hemodialýza začína menším počtom sedení a dávku zvyšuje s poklesom reziduálnej funkcie obličiek. Metaanalýza 26 štúdií so 101 476 účastníkmi nezistila rozdiel v mortalite oproti štandardnému začiatku (pomer rizík 0,99; 95 % interval spoľahlivosti 0,80 až 1,24). Dve malé randomizované skúšania naznačili menej hospitalizácií. [2] V randomizovanom skúšaní s hemodiafiltráciou dvakrát oproti trikrát týždenne sa skupiny nelíšili v poklese reziduálnej funkcie, hospitalizáciách ani mortalite a inkrementálna skupina mala ročne 69 namiesto 123 sedení. [3] Dôkazy sme zhrnuli aj v článku o <a href="https://nefro.polascin.net/article.php?slug=inkrementalna-hemodialyza-rezidualna-funkcia-obliciek">inkrementálnej hemodialýze a reziduálnej funkcii obličiek</a>.</p>
<h2>Metodika</h2>
<p>Retrospektívna registrová štúdia rozdelila dospelých podľa frekvencie na začiatku: menej ako tri sedenia týždenne alebo plná dávka troch sedení. Primárnym výsledkom bola mortalita zo všetkých príčin v Coxovom modeli upravenom aj o „krehkosť centra“. Sekundárne analýzy sa týkali prevalencie, mortality podľa príčin a charakteristík pacientov a centier spojených s menej častou hemodialýzou. [1]</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Menej častá hemodialýza v Austrálii a na Novom Zélande" tabindex="0">
<table>
<thead><tr><th scope="col">Výsledok (menej častá oproti plnej dávke)</th><th scope="col">Pomer rizík (95 % IS)</th></tr></thead>
<tbody>
<tr><th scope="row">Mortalita zo všetkých príčin</th><td>1,10 (1,04 až 1,17)</td></tr>
<tr><th scope="row">Kardiovaskulárna mortalita</th><td>1,20 (1,05 až 1,38)</td></tr>
<tr><th scope="row">Úmrtie na nádor</th><td>1,07 (0,88 až 1,30)</td></tr>
<tr><th scope="row">Úmrtie po ukončení dialýzy</th><td>1,10 (0,98 až 1,23)</td></tr>
<tr><th scope="row">Úmrtie na infekciu</th><td>1,02 (0,87 až 1,21)</td></tr>
</tbody>
</table>
</div>
<p>Menej častou hemodialýzou začalo 3063 pacientov (6 %). Podiel stúpol z 3 % v rokoch 2004 až 2008 na 11 % v rokoch 2019 až 2023. [1]</p>
<h2>Interpretácia</h2>
<p>Výsledok sa líši od metaanalýzy, ktorá rozdiel v mortalite nezistila. [2] Rozpor môže mať niekoľko vysvetlení. Register nerozlišuje plánovanú inkrementálnu hemodialýzu s meraním reziduálnej funkcie od menej častej liečby z iných dôvodov, napríklad pri konzervatívnejšom prístupe u starších a krehkých pacientov alebo pri obmedzenej kapacite centra. Abstrakt neuvádza, či a ako sa reziduálna funkcia obličiek merala a ako rýchlo sa dávka zvyšovala. [1]</p>
<p>Signál vyššej kardiovaskulárnej mortality je biologicky pochopiteľný, lebo dlhší interval medzi sedeniami znamená väčší interdialyzačný prírastok hmotnosti a výkyvy draslíka. Pre prax z toho vyplýva skôr dôraz na podmienky bezpečného inkrementálneho začiatku ako jeho odmietnutie: pravidelné meranie reziduálneho klírensu, kontrola objemového stavu a včasné zvýšenie frekvencie. Odpoveď na otázku príčinnosti dajú randomizované skúšania, ktoré autori sami navrhujú. [1][3]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Observačné údaje so skreslením indikáciou; menej častá hemodialýza sa môže voliť u odlišných pacientov.</li>
<li>Chýbajú údaje o reziduálnej funkcii obličiek a dĺžke inkrementálneho obdobia.</li>
<li>Pomer rizík 1,10 je malý a citlivý na nezmerané premenné.</li>
<li>Článok vychádza z abstraktu, plný text nebol dostupný.</li>
</ul>
<h2>Záver</h2>
<p>Menej častá hemodialýza na začiatku liečby je v Austrálii a na Novom Zélande čoraz bežnejšia a v registri bola spojená s mierne vyššou celkovou a kardiovaskulárnou mortalitou. Údaje nepostačujú na záver o príčinnosti. Inkrementálny začiatok si naďalej vyžaduje starostlivý výber pacientov a monitorovanie reziduálnej funkcie. [1][2][3]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Katharine Hegerty, Ryan Gately, Allison Jaure, Martin Wolley, Carmel M Hawley, David W Johnson, Andrea K Viecelli. Less Frequent Hemodialysis Prevalence and Outcomes in Australia and New Zealand. Kidney360. 2026. Online pred tlačou. <a href="https://pubmed.ncbi.nlm.nih.gov/43083837/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.34067/KID.0000001448" target="_blank" rel="noopener noreferrer">DOI 10.34067/KID.0000001448</a> · <a href="https://www.ovid.com/jnls/kidney360/fulltext/10.34067/kid.0000001448~less-frequent-hemodialysis-prevalence-and-outcomes-in" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Emma Caton, Shivani Sharma, Enric Vilar, Kenneth Farrington. Impact of incremental initiation of haemodialysis on mortality: a systematic review and meta-analysis. Nephrol Dial Transplant. 2023;38(2):435-446. <a href="https://pubmed.ncbi.nlm.nih.gov/36130107/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/ndt/gfac274" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfac274</a> · <a href="https://academic.oup.com/ndt/article/38/2/435/6706855" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Milagros Fernández Lucas, Alfonso Muriel, Nuria Rodríguez Mendiola, Jose Luis Merino, Andrea Collado, Martha Elizabeth Díaz Domínguez, Gloria Ruíz-Roso, Rafáel Sánchez, Jose Antonio Herrero, Hanane Bouarich, Virginia López de la Manzanara, Javier Zamora. Randomized Trial of Twice-Weekly Versus Thrice-Weekly Hemodiafiltration for Initiation of Renal Replacement Therapy. Kidney Int Rep. 2025;10(12):4188-4198. <a href="https://pubmed.ncbi.nlm.nih.gov/41426040/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.ekir.2025.09.048" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2025.09.048</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2468024925006230" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'menej-casta-hemodialyza-anzdata-mortalita',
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
