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
    'title' => 'Daratumumab pri recidíve FSGS po transplantácii obličky',
    'slug' => 'daratumumab-recidiva-fsgs-po-transplantacii-obliciek',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Systematický prehľad 74 príjemcov obličky s recidívou FSGS uvádza pri daratumumabe úplnú remisiu u 57 %. Podklady tvoria kazuistiky a malé série bez kontrolnej skupiny.',
    'content' => <<<'HTML'
<p>Systematický prehľad 16 publikovaných prác so 74 príjemcami obličky s recidívou fokálnej segmentovej glomerulosklerózy (FSGS) uvádza pri liečbe daratumumabom súhrnný podiel úplnej remisie 57 % a úplnej alebo čiastočnej remisie 77 %. Podklady tvoria takmer výlučne kazuistiky a malé série bez kontrolnej skupiny, preto ide o opis skúseností, nie o dôkaz účinnosti. [1]</p>
<figure><img src="img/daratumumab-recidiva-fsgs-po-transplantacii-obliciek.jpg" width="1600" height="1000" loading="lazy" alt="Podocyty s výbežkami na povrchu glomerulovej kapiláry v trojrozmernom zobrazení."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Recidíva FSGS v štepe</h2>
<p>Recidíva FSGS po transplantácii sa prejaví náhlou proteinúriou nefrotického rozsahu, difúznym zánikom výbežkov podocytov a rýchlym zhoršením funkcie štepu. Podľa údajov citovaných autormi postihuje 30 až 50 % prvých transplantácií a až 80 % ďalších transplantácií u pacientov, ktorí predchádzajúci štep stratili pre recidívu. [1] Liečba sa opiera o plazmaferézu a anti-CD20 protilátky (rituximab, obinutuzumab), časť pacientov však neodpovedá. Odporúčanie KDIGO pre glomerulové choroby z roku 2021 anti-CD38 liečbu neuvádza. [2]</p>
<p>Daratumumab je monoklonová protilátka proti CD38. Okrem plazmatických buniek ovplyvňuje aj ďalšie populácie adaptívnej a vrodenej imunity, čo autori uvádzajú ako biologický dôvod jej použitia pri ochorení s imunitnou dysreguláciou. [1] Záujem o imunologický podklad FSGS posilnil nález protilátok proti nefrínu: v štúdii s 539 pacientmi ich malo 44 % dospelých s chorobou minimálnych zmien a 9 % dospelých s primárnou FSGS, pričom ich hladiny súviseli s aktivitou ochorenia. [3]</p>
<h2>Metodika</h2>
<p>Angeletti a spolupracovníci zahrnuli kohortové štúdie, série prípadov aj kazuistiky s liečbou založenou na daratumumabe pri recidíve FSGS po transplantácii obličky. Výsledok predstavovala najlepšia dosiahnutá odpoveď počas sledovania bez ohľadu na neskoršie relapsy. Urobili jednoramennú metaanalýzu podielov s náhodnými efektmi a pri 60 pacientoch z 13 prác, ktoré uvádzali údaje jednotlivých pacientov, aj exploračnú analýzu na úrovni pacientov. Kvalitu prác hodnotili kontrolnými zoznamami Joanna Briggs Institute. Nežiaduce účinky spracovali len opisne. [1]</p>
<h2>Výsledky</h2>
<p>Zahrnuté práce mali od 1 do 17 pacientov. [1]</p>
<div class="table-responsive" role="region" aria-label="Odpoveď na daratumumab pri recidíve FSGS po transplantácii" tabindex="0">
<table>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">Súhrnný odhad (95 % CI)</th></tr></thead>
<tbody>
<tr><th scope="row">Úplná remisia</th><td>57 % (od 45 do 69 %)</td></tr>
<tr><th scope="row">Úplná alebo čiastočná remisia</th><td>77 % (od 66 do 86 %)</td></tr>
<tr><th scope="row">Úplná remisia pri začatí do 12 mesiacov od recidívy</th><td>66 % (od 50 do 79 %)</td></tr>
<tr><th scope="row">Úplná remisia pri začatí po 12 mesiacoch</th><td>47 % (od 28 do 66 %)</td></tr>
</tbody>
</table>
</div>
<p>Rozdiel medzi skorým a neskorým začatím nebol v metaanalýze štúdií štatisticky významný (p = 0,13). V analýze jednotlivých pacientov však kratší čas od recidívy po začatie liečby súvisel s vyššou šancou na úplnú remisiu: pomer šancí 0,65 na každé zvýšenie logaritmu počtu dní (95 % CI od 0,45 do 0,93). Odpoveď nesúvisela s predchádzajúcou liečbou rituximabom alebo obinutuzumabom, s vekom, detským vekom, retransplantáciou, intenzitou plazmaferézy ani s počtom dávok. [1]</p>
<p>Protilátky proti nefrínu pred liečbou vyšetrili iba tri práce s 25 pacientmi. Úplná remisia bola u pacientov bez protilátok 70 % a u pacientov s protilátkami 38 %, rozdiel však nebol významný (p = 0,41) a odhad pri pozitívnych pacientoch mal interval spoľahlivosti od 3 do 92 %. [1]</p>
<p>Úmrtie nebolo hlásené. Opísané nežiaduce udalosti zahŕňali infekcie, hypogamaglobulinémiu, leukopéniu, neutropéniu, trombocytopéniu a ojedinelé reakcie na infúziu. Stratu štepu uvádzala len jedna práca. Eggerov test nenaznačil zjavný efekt malých štúdií. [1]</p>
<h2>Čo výsledok neznamená</h2>
<p>Súhrnný podiel remisií z kazuistík nie je to isté ako účinnosť. Publikujú sa najmä úspešné prípady a štatistické testy publikačného skreslenia majú pri malom počte drobných prác nízku citlivosť. Pacienti navyše dostávali daratumumab spolu s plazmaferézou, anti-CD20 liečbou a udržiavacou imunosupresiou, takže samostatný prínos daratumumabu sa oddeliť nedá.</p>
<p>Opatrnosť si vyžaduje aj zistenie o načasovaní. Pacienti liečení skoro mali recidívu oveľa skôr po transplantácii (medián 30 oproti 617 dňom), menej často dostali anti-CD20 liečbu a podstupovali intenzívnejšiu plazmaferézu. [1] Skorá a neskorá recidíva sa môžu líšiť biologicky aj prognosticky, preto môže súvislosť načasovania s remisiou čiastočne odrážať typ pacienta, nie samotný čas začatia liečby.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Podklady tvoria kazuistiky a malé retrospektívne série bez kontrolnej skupiny.</li>
<li>Definície remisie, liečebné režimy, dávky a dĺžka sledovania sa medzi prácami líšili.</li>
<li>Výsledkom bola najlepšia dosiahnutá odpoveď bez ohľadu na neskorší relaps, čo trvanie efektu nadhodnocuje.</li>
<li>Bezpečnosť je opísaná len slovne, bez frekvencií.</li>
<li>Údaje o protilátkach proti nefrínu má len 25 pacientov.</li>
</ul>
<h2>Klinický význam</h2>
<p>Pri recidíve FSGS rezistentnej na plazmaferézu a anti-CD20 liečbu je daratumumab možnosťou, o ktorej sa v transplantačných centrách oprávnene uvažuje. Prehľad ukazuje, že publikované skúsenosti sú prevažne priaznivé a že skoré nasadenie môže mať význam. Ide však o liečbu mimo registrovanej indikácie u pacientov už ťažko imunosuprimovaných, s rizikom infekcií a hypogamaglobulinémie. Rozhodnutie preto patrí do špecializovaného centra a vyžaduje starostlivé sledovanie imunoglobulínov a infekčných komplikácií. Odpoveď na otázku účinnosti, optimálneho načasovania a poradia liečby môžu dať iba prospektívne multicentrické štúdie, ktoré autori navrhujú.</p>
<h2>Záver</h2>
<p>Publikované prípady recidívy FSGS po transplantácii liečené daratumumabom vykazujú vysoký podiel remisií, najmä pri skorom nasadení. Charakter podkladov však neumožňuje hovoriť o preukázanej účinnosti a zistenie o načasovaní môže byť skreslené rozdielmi medzi pacientmi.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Andrea Angeletti, Margherita Di Naro, Carolina Bigatti, Benedetta Caporotondi, Umberto Maggiore, Paolo Cravedi. Systematic Review of Daratumumab for Recurrent Post-Transplant FSGS. Kidney Int Rep. 2027;12(1):107175. <a href="https://pubmed.ncbi.nlm.nih.gov/43146207/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.ekir.2026.107175" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2026.107175</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2468024926034078" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) Glomerular Diseases Work Group. KDIGO 2021 Clinical Practice Guideline for the Management of Glomerular Diseases. Kidney Int. 2021;100(4S):S1-S276. <a href="https://pubmed.ncbi.nlm.nih.gov/34556256/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2021.05.021" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2021.05.021</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253821005627" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Felicitas E Hengel, Silke Dehde, Moritz Lassé, Gunther Zahner, Larissa Seifert, Annabel Schnarre, Oliver Kretz, Fatih Demir, Hans O Pinnschmidt, Florian Grahammer, Renke Lucas, Lea Maxima Mehner, Tom Zimmermann, Anja M Billing, Jun Oh, Adele Mitrotti, Paola Pontrelli, Hanna Debiec, Claire Dossier, Manuela Colucci, Francesco Emma, William E Smoyer, Astrid Weins, Franz Schaefer, Nada Alachkar, Anke Diemert, Julien Hogan, Elion Hoxha, Thorsten Wiech, Markus M Rinschen, Pierre Ronco, Marina Vivarelli, Loreto Gesualdo, Nicola M Tomas, Tobias B Huber, International Society of Glomerular Disease. Autoantibodies Targeting Nephrin in Podocytopathies. N Engl J Med. 2024;391(5):422-433. <a href="https://pubmed.ncbi.nlm.nih.gov/38804512/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa2314471" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2314471</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2314471" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'daratumumab-recidiva-fsgs-po-transplantacii-obliciek',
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
