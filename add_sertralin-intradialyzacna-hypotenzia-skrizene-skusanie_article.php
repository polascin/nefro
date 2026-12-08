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
    'title' => 'Sertralín na prevenciu intradialyzačnej hypotenzie: skrížené skúšanie SLATAN',
    'slug' => 'sertralin-intradialyzacna-hypotenzia-skrizene-skusanie',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'V randomizovanom skríženom skúšaní s 37 hemodialyzovanými pacientmi znížil sertralín počet epizód intradialyzačnej hypotenzie z 4,2 na 2,5 na pacienta. Ide o malé štvortýždňové obdobia liečby.',
    'content' => <<<'HTML'
<p>Randomizované dvojito zaslepené skrížené skúšanie SLATAN s 37 hemodialyzovanými pacientmi zistilo, že sertralín počas štyroch týždňov znížil počet epizód intradialyzačnej hypotenzie (IDH) z 4,2 na 2,5 na pacienta. Účinok bol zreteľný u pacientov s diabetom, u pacientov bez diabetu sa nepotvrdil. Ide o malé krátkodobé skúšanie a jeho výsledok je v rozpore so staršou štúdiou, v ktorej profitovali naopak pacienti bez diabetu. [1, 2]</p>
<figure><img src="img/sertralin-intradialyzacna-hypotenzia-skrizene-skusanie.jpg" width="1600" height="1000" loading="lazy" alt="Prázdne dialyzačné kreslo pri hemodialyzačnom prístroji v tlmenom svetle."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Intradialyzačná hypotenzia patrí k najčastejším komplikáciám hemodialýzy. Okrem nepríjemných príznakov obmedzuje ultrafiltráciu, skracuje efektívny čas dialýzy a v observačných štúdiách je spojená s vyššou mortalitou. Na jej vzniku sa podieľa rýchly pokles intravaskulárneho objemu, porucha autonómnej regulácie cievneho tonusu a srdcová dysfunkcia. [1]</p>
<p>Sertralín, selektívny inhibítor spätného vychytávania serotonínu, sa pri IDH skúša pre predpokladaný vplyv na autonómnu reguláciu. Systematický prehľad a metaanalýza publikovaná v roku 2026 opisuje jeho pôsobenie ako možné tlmenie Bezoldovho-Jarischovho reflexu. Zahrnula deväť štúdií so 140 pacientmi a odhadla zníženie počtu hypotenzných epizód o 35 % (relatívne riziko 0,65; 95 % interval spoľahlivosti od 0,48 do 0,88) pri strednej heterogenite. [3] Väčšina zahrnutých štúdií bola malá a časť z nich nebola kontrolovaná, preto metaanalýza neposkytuje pevný dôkaz.</p>
<h2>Metodika</h2>
<p>SLATAN je prospektívne randomizované, dvojito zaslepené, placebom kontrolované skrížené skúšanie. Zaradení boli pacienti na pravidelnej hemodialýze, u ktorých sa IDH vyskytovala aspoň v 25 % dialyzačných sedení. Každý pacient užíval štyri týždne sertralín a štyri týždne placebo, obdobia oddeľovalo štvortýždňové vymývacie obdobie; celé skúšanie trvalo 12 týždňov. Sertralín sa podával prvý týždeň v dávke 50 mg denne, potom 100 mg denne. [1]</p>
<p>Primárnym ukazovateľom bol výskyt IDH. Sekundárne ukazovatele zahŕňali výskyt IDH podľa prítomnosti diabetu, symptomatickú IDH, potrebu terapeutických zásahov, vývoj krvného tlaku počas dialýzy a nežiaduce udalosti. Analýza prebiehala podľa pôvodného zaradenia (intention to treat) a hodnotila aj vplyv obdobia a poradia liečby, ktoré sú pri skríženom dizajne podstatné. [1]</p>
<h2>Výsledky</h2>
<p>Zaradených bolo 37 pacientov s priemerným vekom 64 rokov, 49 % tvorili muži a medián trvania dialýzy bol 24 mesiacov. [1]</p>
<div class="table-responsive" role="region" aria-label="Sertralín a intradialyzačná hypotenzia" tabindex="0">
<table>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">Sertralín</th><th scope="col">Placebo</th><th scope="col">p</th></tr></thead>
<tbody>
<tr><th scope="row">Epizódy IDH na pacienta, všetci</th><td>2,5</td><td>4,2</td><td>&lt; 0,001</td></tr>
<tr><th scope="row">Epizódy IDH na pacienta, pacienti s diabetom</th><td>2,5</td><td>4,3</td><td>&lt; 0,001</td></tr>
<tr><th scope="row">Pacienti bez diabetu</th><td colspan="2">bez rozdielu</td><td>neuvedené</td></tr>
<tr><th scope="row">Symptomatická IDH</th><td>0,5 %</td><td>1,4 %</td><td>0,036</td></tr>
<tr><th scope="row">Terapeutické zásahy</th><td>5,2</td><td>8,4</td><td>0,001</td></tr>
</tbody>
</table>
</div>
<p>Vplyv obdobia (p = 0,607) ani poradia liečby (p = 0,577) nebol významný, čo hovorí proti zásadnému prenesenému účinku. Systolický a stredný artériový tlak po prvej a tretej hodine dialýzy boli pri sertralíne vyššie. Výskyt nežiaducich udalostí bol v oboch obdobiach porovnateľný. [1]</p>
<h2>Porovnanie s ďalšími dôkazmi</h2>
<p>Staršie iránske skrížené skúšanie s rovnakou schémou dávkovania zaraďovalo pacientov s IDH aspoň v polovici sedení a všetky fázy dokončilo len 12 z nich. Sertralín v ňom zvýšil najnižší intradialyzačný systolický tlak o 4,9 mm Hg a znížil riziko hypotenznej epizódy o 43 %. Zlepšenie krvného tlaku však bolo významné iba u pacientov bez diabetu. [2]</p>
<p>Dve malé skrížené štúdie tak priniesli opačný výsledok pre podskupiny podľa diabetu. Pri takom malom počte pacientov je najpravdepodobnejším vysvetlením náhoda. Podskupinové analýzy v oboch štúdiách nemajú silu dokázať skutočný rozdiel v účinku. Spoločné je, že obe naznačujú menej hypotenzných epizód, čo zodpovedá aj odhadu metaanalýzy. [2, 3]</p>
<h2>Klinický význam</h2>
<p>Výsledok podporuje sertralín ako možnosť, o ktorej sa oplatí uvažovať u pacienta s opakovanou IDH, pri ktorej zlyhali úpravy dialyzačného predpisu, napríklad prehodnotenie suchej hmotnosti, obmedzenie interdialyzačných prírastkov, chladnejší dialyzačný roztok alebo predĺženie dialýzy. Nemôže však nahradiť tieto základné kroky ani ich poradie.</p>
<p>Skúšanie neodpovedá na otázky, ktoré sú pri dlhodobom podávaní rozhodujúce: či sa účinok udrží po mesiacoch, či ovplyvní hospitalizácie alebo mortalitu a aká je bezpečnosť u pacientov s viacerými liekmi. Selektívne inhibítory spätného vychytávania serotonínu majú známe nežiaduce účinky a liekové interakcie, ktoré treba pri indikácii posúdiť podľa súhrnu charakteristických vlastností lieku. Ide o použitie mimo registrovanej indikácie.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Malý počet pacientov (37) a krátke liečebné obdobia (štyri týždne).</li>
<li>Primárnym ukazovateľom bol počet hypotenzných epizód, nie klinické výsledky.</li>
<li>Rozdiel podľa diabetu je podskupinový nález, ktorý je v rozpore so staršou štúdiou.</li>
<li>Článok vychádza z abstraktu; definícia IDH, spôsob zaslepenia a podrobné nežiaduce udalosti neboli overené v plnom texte.</li>
</ul>
<h2>Záver</h2>
<p>Sertralín v malom skríženom skúšaní znížil počet epizód intradialyzačnej hypotenzie aj potrebu zásahov počas dialýzy. Dôkazy zostávajú predbežné. Rozumné je chápať ho ako doplnkovú možnosť pri pretrvávajúcej IDH, nie ako štandardnú liečbu, a vyčkať na väčšie a dlhšie skúšania.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Prit Kusirisin, Chidchanok Ruengorn, Surapon Nochaiwong, Kajohnsak Noppakun. Sertraline Administration to Prevent Intradialytic Hypotension: A Randomized, Double-Blind, Placebo-Controlled Crossover Study (SLATAN Study). Am J Nephrol. 2026. Online pred tlačou. <a href="https://pubmed.ncbi.nlm.nih.gov/43007857/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1159/ajn/ablag035" target="_blank" rel="noopener noreferrer">DOI 10.1159/ajn/ablag035</a> · <a href="https://academic.oup.com/ajn/advance-article/doi/10.1159/ajn/ablag035/9027251" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Effat Razeghi, Simin Dashti-Khavidaki, Samira Nassiri, Rozita Abolghassemi, Hossein Khalili, Seyed Saeed Hashemi Nazari, Mohammad Ali Mansournia, Mohammad Taraz. A randomized crossover clinical trial of sertraline for intradialytic hypotension. Iran J Kidney Dis. 2015;9(4):323-30. <a href="https://pubmed.ncbi.nlm.nih.gov/26174461/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Khaled Abdulwahab Amer, Ibrahim Tawhari, Mushary Saeed Alqahtani, Mohammed A Alshehri. The Effects of Sertraline on Dialysis-Induced Hypotension: A Systematic Review and Meta-Analysis. Healthcare (Basel). 2026;14(5):646. <a href="https://pubmed.ncbi.nlm.nih.gov/41827600/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.3390/healthcare14050646" target="_blank" rel="noopener noreferrer">DOI 10.3390/healthcare14050646</a> · <a href="https://www.mdpi.com/2227-9032/14/5/646" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'sertralin-intradialyzacna-hypotenzia-skrizene-skusanie',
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
