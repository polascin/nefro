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
    'title' => 'Hydrogénuhličitan sodný pri metabolickej acidóze na JIS: bayesovská metaanalýza',
    'slug' => 'hydrogenuhlicitan-sodny-metabolicka-acidoza-jis-metaanalyza',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Štyri randomizované skúšania s 1544 kriticky chorými nepotvrdili jasný vplyv hydrogénuhličitanu sodného na mortalitu. S pravdepodobnosťou 97 % však znížil potrebu začatia náhrady funkcie obličiek.',
    'content' => <<<'HTML'
<p>Bayesovská metaanalýza štyroch randomizovaných skúšaní s 1544 kriticky chorými dospelými s metabolickou acidózou nepotvrdila jasný vplyv intravenózneho hydrogénuhličitanu sodného na krátkodobú mortalitu (relatívne riziko 0,94; 95 % interval vierohodnosti 0,73 až 1,22). S vysokou pravdepodobnosťou však znížil potrebu začatia náhrady funkcie obličiek (relatívne riziko 0,74). [1]</p>
<figure><img src="img/hydrogenuhlicitan-sodny-metabolicka-acidoza-jis-metaanalyza.jpg" width="1600" height="1000" loading="lazy" alt="Infúzny vak s čírym roztokom zavesený pri lôžku na jednotke intenzívnej starostlivosti."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Hydrogénuhličitan sodný sa pri ťažkej metabolickej acidémii na jednotkách intenzívnej starostlivosti používa často, no nejednotne. Môže korigovať pH, ale prináša sodíkovú a objemovú záťaž, hypernatriémiu, hypokaliémiu a pokles ionizovaného vápnika. Medzinárodné odporúčanie Surviving Sepsis Campaign navrhuje nepodávať ho rutinne pri laktátovej acidémii z hypoperfúzie a ponecháva ho pre ťažkú acidémiu so súčasným akútnym poškodením obličiek. [1]</p>
<p>Skúšanie BICAR-ICU s 389 pacientmi nezistilo vplyv na primárny kompozitný výsledok. Vo vopred definovanej vrstve pacientov s akútnym poškodením obličiek štádia 2 alebo 3 podľa AKIN však bolo 28-dňové prežívanie vyššie (54 oproti 37 %). [2] Potvrdzujúce skúšanie BICARICU-2 so 627 analyzovanými pacientmi s ťažkou acidémiou a akútnym poškodením obličiek rozdiel v 90-dňovej mortalite nezistilo (62,1 oproti 61,7 %). Náhradu funkcie obličiek potrebovalo 35 % pacientov s hydrogénuhličitanom a 50 % v kontrolnej skupine. [3]</p>
<h2>Metodika</h2>
<p>Systematický prehľad prehľadal MEDLINE, Embase a CENTRAL do decembra 2025 s aktualizáciou 2. apríla 2026 (registrácia PROSPERO CRD420251246519). Zahrnul randomizované skúšania porovnávajúce intravenózny hydrogénuhličitan sodný s placebom alebo obvyklou liečbou u dospelých na jednotkách intenzívnej starostlivosti s metabolickou acidózou. Bayesovský model s náhodnými efektmi vyjadril výsledky ako relatívne riziko s intervalom vierohodnosti a ako pravdepodobnosť prínosu. Primárnym výsledkom bola krátkodobá mortalita zo všetkých príčin. [1]</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Hydrogénuhličitan sodný pri metabolickej acidóze na JIS" tabindex="0">
<table>
<thead><tr><th scope="col">Výsledok</th><th scope="col">Relatívne riziko (95 % interval vierohodnosti)</th><th scope="col">Pravdepodobnosť prínosu</th></tr></thead>
<tbody>
<tr><th scope="row">Krátkodobá mortalita</th><td>0,94 (0,73 až 1,22)</td><td>72,1 %</td></tr>
<tr><th scope="row">Začatie náhrady funkcie obličiek</th><td>0,74 (0,59 až 0,98)</td><td>97,2 %</td></tr>
</tbody>
</table>
</div>
<p>Účinky na ostatné výsledky, ako dni bez náhrady funkcie obličiek, dni bez vazopresorov a dĺžku pobytu, boli malé alebo nepresné. Konzistentný bezpečnostný signál sa nezistil. [1]</p>
<h2>Interpretácia</h2>
<p>Pre nefrológa je dôležité, čo výsledok znamená a čo nie. Menej častá náhrada funkcie obličiek je čiastočne dôsledok samotnej intervencie: ťažká acidémia je jednou z indikácií dialýzy a korekcia pH hydrogénuhličitanom túto indikáciu odstraňuje. Nižší počet dialýz preto nemusí znamenať lepšiu obnovu funkcie obličiek. Rozhodnutie o začatí dialýzy navyše v skúšaniach nebolo zaslepené. [1][3]</p>
<p>Mortalitu hydrogénuhličitan presvedčivo neznižuje. Pravdepodobnosť prínosu 72 % znamená len slabý signál a 90-dňová mortalita v najväčšom skúšaní BICARICU-2 bola v oboch skupinách prakticky rovnaká. [1][3] Pri pacientovi s ťažkou acidémiou a akútnym poškodením obličiek je preto hydrogénuhličitan rozumnou možnosťou, ako odložiť alebo odvrátiť dialýzu, za cenu kontroly natriémie, kaliémie, ionizovaného vápnika a objemového stavu.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Len štyri skúšania, z ktorých dve rozhodujúce mali otvorený dizajn.</li>
<li>Rozdielne vstupné kritériá a definície acidózy medzi skúšaniami.</li>
<li>Indikácia dialýzy nie je nezávislý výsledok, lebo ju ovplyvňuje korekcia acidémie.</li>
</ul>
<h2>Záver</h2>
<p>Pri metabolickej acidóze u kriticky chorých hydrogénuhličitan sodný jasne neznižuje mortalitu, ale s vysokou pravdepodobnosťou znižuje potrebu začatia náhrady funkcie obličiek. Úžitok treba vážiť proti sodíkovej a objemovej záťaži a ďalšie skúšania by mali určiť, ktorí pacienti z liečby profitujú. [1][2][3]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Nuanprae Kitisin, Humphrey G M Walker, Boris Jung, Samir Jaber, Paul Mouncey, Lu Ke, Nattaya Raykateeraroj, Yukiko Hikasa, Alessandro Caroli, Ary Serpa Neto. Sodium bicarbonate therapy for metabolic acidosis in critically ill patients: a Bayesian systematic review and meta-analysis of randomised controlled trials. Intensive Care Med. 2026;52(11):2352-2364. <a href="https://pubmed.ncbi.nlm.nih.gov/42970124/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1007/s00134-026-08602-3" target="_blank" rel="noopener noreferrer">DOI 10.1007/s00134-026-08602-3</a> · <a href="https://link.springer.com/article/10.1007/s00134-026-08602-3" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Samir Jaber, Catherine Paugam, Emmanuel Futier, Jean-Yves Lefrant, Sigismond Lasocki, Thomas Lescot, Julien Pottecher, Alexandre Demoule, Martine Ferrandière, Karim Asehnoune, Jean Dellamonica, Lionel Velly, Paër-Sélim Abback, Audrey de Jong, Vincent Brunot, Fouad Belafia, Antoine Roquilly, Gérald Chanques, Laurent Muller, Jean-Michel Constantin, Helena Bertet, Kada Klouche, Nicolas Molinari, Boris Jung, BICAR-ICU Study Group. Sodium bicarbonate therapy for patients with severe metabolic acidaemia in the intensive care unit (BICAR-ICU): a multicentre, open-label, randomised controlled, phase 3 trial. Lancet. 2018;392(10141):31-40. <a href="https://pubmed.ncbi.nlm.nih.gov/29910040/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/S0140-6736(18)31080-8" target="_blank" rel="noopener noreferrer">DOI 10.1016/S0140-6736(18)31080-8</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0140673618310808" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Boris Jung, Mathieu Jabaudon, Audrey De Jong, Laurent Bitker, Jules Audard, Kada Klouche, Benjamine Sarton, Christophe Guitton, Sigismond Lasocki, Benjamin Rieu, Emmanuel Canet, Caroline Jeantrelle, Antoine Roquilly, Julien Mayaux, Franck Verdonk, Julien Pottecher, Martine Ferrandiere, Beatrice Riu, Pierre Garcon, Mona Assefi, Philippe Detouche, Jean Marie Forel, Claire Roger, Jeremy Bourenne, Sophie Jacquier, David Bougon, Amelie Rolle, Philippe Corne, Nacim Benchabane, Jean Christophe Richard, Karim Asehnoune, Gerald Chanques, Jean Reignier, Foud Belafia, Maxime Fosset, Helena Huguet, Emmanuel Futier, Nicolas Molinari, Samir Jaber, BICARICU-2 Study Group. Sodium Bicarbonate for Severe Metabolic Acidemia and Acute Kidney Injury: The BICARICU-2 Randomized Clinical Trial. JAMA. 2025;334(22):2000-2010. <a href="https://pubmed.ncbi.nlm.nih.gov/41159812/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1001/jama.2025.20231" target="_blank" rel="noopener noreferrer">DOI 10.1001/jama.2025.20231</a> · <a href="https://jamanetwork.com/journals/jama/fullarticle/2840824" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'hydrogenuhlicitan-sodny-metabolicka-acidoza-jis-metaanalyza',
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
