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
    'title' => 'Indukcia basiliximabom alebo antitymocytovým globulínom pri skorom vysadení kortikoidov',
    'slug' => 'indukcia-basiliximab-atg-skore-vysadenie-kortikoidov',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Pri skorom vysadení kortikoidov po transplantácii obličky bola indukcia basiliximabom spojená s o 20 % vyšším rizikom straty štepu ako antitymocytový globulín. Ide o observačné porovnanie.',
    'content' => <<<'HTML'
<p>Analýza 4770 príjemcov prvej obličky v USA liečených takrolimom a mykofenolátom bez kortikoidov ukázala, že indukcia antagonistom receptora pre interleukín 2 (IL-2Ra, basiliximab) bola v porovnaní s králičím antitymocytovým globulínom spojená s o 20 % vyšším rizikom straty štepu z akejkoľvek príčiny aj úmrtia s funkčným štepom. Ide o observačné porovnanie. [1]</p>
<figure><img src="img/indukcia-basiliximab-atg-skore-vysadenie-kortikoidov.jpg" width="1600" height="1000" loading="lazy" alt="Infúzna pumpa a vak s roztokom pri lôžku na transplantačnom oddelení."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Skoré vysadenie kortikoidov sa zvažuje u príjemcov s nízkym imunologickým rizikom, aby sa obmedzili ich metabolické a kardiovaskulárne nežiaduce účinky. Nemecké skúšanie Harmony s 615 pacientmi s nízkym rizikom porovnávalo basiliximab so štandardnými kortikoidmi, basiliximab s ich vysadením na 8. deň a antitymocytový globulín s ich vysadením na 8. deň. Výskyt biopticky potvrdenej akútnej rejekcie bol podobný (11,2 %, 10,6 % a 9,9 %). [2] U príjemcov s vysokým rizikom znížil antitymocytový globulín v staršom skúšaní akútnu rejekciu oproti basiliximabu (15,6 oproti 25,5 %), bez rozdielu v strate štepu a prežívaní. [3]</p>
<h2>Metodika</h2>
<p>Autori vybrali príjemcov prvej transplantácie samotnej obličky v USA v rokoch 2010 až 2022, ktorí dostávali takrolimus a mykofenolát bez kortikoidov. Pacientov s indukciou IL-2Ra spárovali v pomere 1 : 1 s pacientmi s indukciou antitymocytovým globulínom podľa skóre náchylnosti. Hodnotili stratu štepu z akejkoľvek príčiny, úmrtie s funkčným štepom a stratu štepu s úmrtím ako konkurenčným rizikom. [1]</p>
<h2>Výsledky</h2>
<p>Len 13 % pacientov so skorým vysadením kortikoidov dostalo indukciu IL-2Ra. Boli starší a častejšie mali diabetes. Po spárovaní mala skupina s IL-2Ra vyššie riziko straty štepu z akejkoľvek príčiny (HR 1,20; 95 % IS 1,12 až 1,29), úmrtia s funkčným štepom (HR 1,20; 1,10 až 1,31) a straty štepu pri zohľadnení úmrtia ako konkurenčného rizika (SHR 1,20; 1,04 až 1,38). [1]</p>
<h2>Interpretácia</h2>
<p>Basiliximab sa v USA pri bezkortikoidovom režime používa výberovo u starších a chorších pacientov, pravdepodobne pre obavu z infekcií po indukcii, ktorá odstraňuje T lymfocyty. Párovanie tento výber zmierňuje, ale neodstraňuje. Vyššia mortalita s funkčným štepom môže preto odrážať aj krehkosť pacientov, nie len menej účinnú indukciu. [1]</p>
<p>V spojení s výsledkami randomizovaných skúšaní z toho vyplýva opatrný záver: ak sa kortikoidy vysadzujú skoro, basiliximab nemusí poskytnúť dostatočné krytie. U starších príjemcov treba proti tomu vážiť vyššie riziko infekcií po antitymocytovom globulíne. Odpoveď môže dať len prospektívne skúšanie zamerané práve na túto skupinu. [1][2][3]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Registrové údaje bez informácie o dávkach, hladinách takrolimu a rejekciách potvrdených biopsiou.</li>
<li>Reziduálne skreslenie indikáciou napriek párovaniu.</li>
<li>Článok vychádza z abstraktu, plný text nebol dostupný.</li>
</ul>
<h2>Záver</h2>
<p>Pri skorom vysadení kortikoidov bola indukcia basiliximabom spojená s vyšším rizikom zlyhania transplantácie ako indukcia antitymocytovým globulínom. Výsledok je observačný a podporuje potrebu randomizovaného skúšania u starších príjemcov. [1]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>E Hendren, J Lan, M Kadatz, V Sridhar, G Avgay, D O&#x27;Donoghue, V Farkas, J Borg, W Rojas, J S Gill. Induction immunosuppression in kidney transplant recipients treated with early corticosteroid cessation: A propensity score case-matched analysis. Am J Transplant. 2026. Online pred tlačou. <a href="https://pubmed.ncbi.nlm.nih.gov/43003189/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.ajt.2026.10.029" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ajt.2026.10.029</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S1600613526028856" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Oliver Thomusch, Michael Wiesener, Mirian Opgenoorth, Andreas Pascher, Rainer Peter Woitas, Oliver Witzke, Bernd Jaenigen, Markus Rentsch, Heiner Wolters, Thomas Rath, Tülay Cingöz, Urs Benck, Bernhard Banas, Christian Hugo. Rabbit-ATG or basiliximab induction for rapid steroid withdrawal after renal transplantation (Harmony): an open-label, multicentre, randomised controlled trial. Lancet. 2016;388(10063):3006-3016. <a href="https://pubmed.ncbi.nlm.nih.gov/27871759/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/S0140-6736(16)32187-0" target="_blank" rel="noopener noreferrer">DOI 10.1016/S0140-6736(16)32187-0</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0140673616321870" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Daniel C Brennan, John A Daller, Kathleen D Lake, Diane Cibrik, Domingo Del Castillo, Thymoglobulin Induction Study Group. Rabbit antithymocyte globulin versus basiliximab in renal transplantation. N Engl J Med. 2006;355(19):1967-77. <a href="https://pubmed.ncbi.nlm.nih.gov/17093248/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa060068" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa060068</a> · <a href="https://www.nejm.org/doi/abs/10.1056/NEJMoa060068" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'indukcia-basiliximab-atg-skore-vysadenie-kortikoidov',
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
