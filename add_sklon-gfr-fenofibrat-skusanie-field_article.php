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
    'title' => 'Sklon glomerulovej filtrácie pri fenofibráte: sekundárna analýza skúšania FIELD',
    'slug' => 'sklon-gfr-fenofibrat-skusanie-field',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Fenofibrát v skúšaní FIELD zhoršil celkový sklon eGFR aj zložený obličkový ukazovateľ, po vymytí lieku sa však ukázal prínos. Ukazovatele založené na kreatiníne môžu pri takých liekoch zavádzať.',
    'content' => <<<'HTML'
<p>Sekundárna analýza randomizovaného skúšania FIELD s 9795 pacientmi s diabetom 2. typu testovala sklon glomerulovej filtrácie ako náhradný ukazovateľ na lieku, ktorý znižuje odhadovanú glomerulovú filtráciu (eGFR) bez skutočného zníženia filtrácie. Fenofibrát zlepšil chronický sklon eGFR, zhoršil celkový sklon aj klasický zložený obličkový ukazovateľ a po vymytí lieku sa prejavil prínos. Výsledok ukazuje hranice ukazovateľov založených na kreatiníne. [1]</p>
<figure><img src="img/sklon-gfr-fenofibrat-skusanie-field.jpg" width="1600" height="1000" loading="lazy" alt="Graf s klesajúcou krivkou na papieri vedľa kalkulačky a pera."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Pokles glomerulovej filtrácie meraný sklonom eGFR sa v posledných rokoch presadzuje ako náhradný ukazovateľ v skúšaniach chronickej choroby obličiek (CKD). Metaanalýza individuálnych údajov zo 66 štúdií so 186 312 účastníkmi zistila veľmi tesný vzťah medzi účinkom liečby na celkový sklon počítaný od randomizácie do troch rokov a účinkom na klinický ukazovateľ (koeficient determinácie 0,97). Vzťah s chronickým sklonom od tretieho mesiaca bol slabší (0,55). Autori odporučili celkový sklon ako primárny ukazovateľ. [3]</p>
<p>Viaceré lieky v týchto validáciách, napríklad inhibítory RAS alebo SGLT2, spôsobujú počiatočný pokles eGFR cez hemodynamiku glomerulu. Fenofibrát je iný prípad. Zvyšuje sérový kreatinín bez zmeny klírensu inulínu, teda bez skutočného poklesu filtrácie. [1] Je preto prirodzeným testom, ako sa ukazovatele založené na kreatiníne správajú pri nefiltračnom ovplyvnení kreatinínu.</p>
<h2>Pôvodné skúšanie FIELD</h2>
<p>Skúšanie FIELD randomizovalo 9795 pacientov vo veku 50 až 75 rokov s diabetom 2. typu, ktorí na začiatku neužívali statín, na mikronizovaný fenofibrát 200 mg denne alebo placebo. Počas piatich rokov nezistilo významné zníženie primárneho ukazovateľa koronárnych príhod (5,2 % oproti 5,9 %; pomer rizík 0,89; 95 % interval spoľahlivosti od 0,75 do 1,05). [2]</p>
<h2>Metodika sekundárnej analýzy</h2>
<p>Celkový sklon eGFR autori vypočítali lineárnym zmiešaným modelom s dvoma sklonmi za celé obdobie intervencie, v citlivostnej analýze za tri roky. Chronický sklon počítali od štvrtého mesiaca. Zložený obličkový ukazovateľ zahŕňal zdvojnásobenie sérového kreatinínu alebo pokles eGFR o 40 %, eGFR pod 15 ml/min/1,73 m², úmrtie z obličkovej príčiny alebo náhradu funkcie obličiek. U 660 účastníkov podštúdie bola k dispozícii eGFR po osemtýždňovom vymytí lieku na konci skúšania, čo umožnilo prieskumnú analýzu celkového sklonu až po hodnotu bez vplyvu lieku. [1]</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Fenofibrát a ukazovatele funkcie obličiek v skúšaní FIELD" tabindex="0">
<table>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">Rozdiel fenofibrát oproti placebu (95 % CI)</th></tr></thead>
<tbody>
<tr><th scope="row">Akútny pokles eGFR</th><td>−9,05 ml/min/1,73 m²</td></tr>
<tr><th scope="row">Chronický sklon</th><td>+0,61 ml/min/1,73 m² za rok (od 0,50 do 0,71)</td></tr>
<tr><th scope="row">Celkový sklon</th><td>−1,54 ml/min/1,73 m² za rok (od −1,65 do −1,44)</td></tr>
<tr><th scope="row">Zložený obličkový ukazovateľ, pomer rizík</th><td>1,48 (od 1,16 do 1,89)</td></tr>
<tr><th scope="row">Celkový sklon po vymytí lieku (podštúdia)</th><td>prínos fenofibrátu</td></tr>
</tbody>
</table>
</div>
<p>Celkový sklon a zložený ukazovateľ dávali súhlasný výsledok, oba v neprospech fenofibrátu. Analýza po vymytí lieku však ukázala prínos pre celkový sklon, teda opak výsledku počas liečby. [1]</p>
<h2>Interpretácia</h2>
<p>Pri pohľade na hodnoty počas liečby by fenofibrát pôsobil ako liek, ktorý obličkám škodí: zvyšuje riziko zloženého ukazovateľa o polovicu. Lenže zložený ukazovateľ obsahuje zložky odvodené z kreatinínu, ktoré fenofibrát zvyšuje bez zníženia filtrácie. Časť „udalostí“ tak môže byť laboratórnym artefaktom. Po vymytí lieku, keď nefiltračný vplyv na kreatinín zmizol, sa ukázal opačný smer. [1]</p>
<p>Autori z toho vyvodzujú, že celkový sklon sa správa rovnako ako konvenčné ukazovatele, a teda ich môže nahradiť. Táto zhoda však znamená aj to, že obidva ukazovatele zdieľajú tú istú slabinu. Ak liek ovplyvňuje kreatinín inak než cez filtráciu, ani celkový sklon, ani zložený ukazovateľ nemusia odrážať skutočnú funkciu obličiek. [1, 3]</p>
<p>Pre klinika je dôležitý praktický dôsledok. Vzostup kreatinínu po fenofibráte nie je automaticky dôkazom poškodenia obličiek a jeho interpretácia vyžaduje znalosť mechanizmu. Ak je dôvod pochybovať, pomôže kontrola po vysadení lieku alebo marker nezávislý od kreatinínu, napríklad cystatín C. Rovnaké úvahy platia pri ďalších liekoch, ktoré ovplyvňujú tubulárnu sekréciu alebo tvorbu kreatinínu.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Post hoc sekundárna analýza skúšania, ktoré nebolo navrhnuté na obličkové ukazovatele.</li>
<li>Hodnoty po vymytí lieku mala iba podskupina 660 účastníkov.</li>
<li>Glomerulová filtrácia nebola v skúšaní meraná referenčnou metódou.</li>
<li>Článok vychádza z abstraktu; podrobnosti modelov a citlivostných analýz neboli overené v plnom texte.</li>
</ul>
<h2>Záver</h2>
<p>Analýza skúšania FIELD ukazuje, že sklon eGFR aj klasické zložené ukazovatele môžu pri lieku s nefiltračným vplyvom na kreatinín ukazovať škodu, ktorá po vymytí lieku mizne. Pri hodnotení liekov tohto typu treba ukazovatele založené na kreatiníne dopĺňať meraním po vysadení alebo inými markermi filtrácie.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Alexandra Gallagher, Rachel L O&#x27;Connell, George Mangos, Brendan Smyth, Timothy M E Davis, Alicia J Jenkins, Russell S Scott, David Sullivan, Marja-Riitta Taskinen, Anthony C Keech, Meg J Jardine, FIELD Investigators. Secondary analysis of the FIELD randomized trial evaluated the performance of GFR slope in a non-glomerular model of estimated GFR decline. Kidney Int. 2026. Online pred tlačou. <a href="https://pubmed.ncbi.nlm.nih.gov/43057619/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2026.10.034" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2026.10.034</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253826009622" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>A Keech, R J Simes, P Barter, J Best, R Scott, M R Taskinen, P Forder, A Pillai, T Davis, P Glasziou, P Drury, Y A Kesäniemi, D Sullivan, D Hunt, P Colman, M d&#x27;Emden, M Whiting, C Ehnholm, M Laakso, FIELD study investigators. Effects of long-term fenofibrate therapy on cardiovascular events in 9795 people with type 2 diabetes mellitus (the FIELD study): randomised controlled trial. Lancet. 2005;366(9500):1849-61. <a href="https://pubmed.ncbi.nlm.nih.gov/16310551/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/S0140-6736(05)67667-2" target="_blank" rel="noopener noreferrer">DOI 10.1016/S0140-6736(05)67667-2</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0140673605676672" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Lesley A Inker, Willem Collier, Tom Greene, Shiyuan Miao, Juhi Chaudhari, Gerald B Appel, Sunil V Badve, Fernando Caravaca-Fontán, Lucia Del Vecchio, Jürgen Floege, Marian Goicoechea, Benjamin Haaland, William G Herrington, Enyu Imai, Tazeen H Jafar, Julia B Lewis, Philip K T Li, Bart D Maes, Brendon L Neuen, Ronald D Perrone, Giuseppe Remuzzi, Francesco P Schena, Christoph Wanner, Jack F M Wetzels, Mark Woodward, Hiddo J L Heerspink, CKD-EPI Clinical Trials Consortium. A meta-analysis of GFR slope as a surrogate endpoint for kidney failure. Nat Med. 2023;29(7):1867-1876. <a href="https://pubmed.ncbi.nlm.nih.gov/37330614/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1038/s41591-023-02418-0" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41591-023-02418-0</a> · <a href="https://www.nature.com/articles/s41591-023-02418-0" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'sklon-gfr-fenofibrat-skusanie-field',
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
