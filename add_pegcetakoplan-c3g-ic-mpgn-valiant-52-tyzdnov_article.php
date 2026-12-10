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
    'title' => 'Pegcetakoplan pri C3 glomerulopatii a IC-MPGN: ročné výsledky skúšania VALIANT',
    'slug' => 'pegcetakoplan-c3g-ic-mpgn-valiant-52-tyzdnov',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Pegcetakoplan udržal pri C3G a primárnej IC-MPGN pokles proteinúrie o 67 % aj po 52 týždňoch a eGFR sa stabilizovala. Výsledky otvorenej fázy sú exploračné a bez kontrolnej skupiny.',
    'content' => <<<'HTML'
<p>Ročné výsledky skúšania fázy 3 VALIANT ukazujú, že pegcetakoplan, inhibítor C3 a C3b, udržal pri C3 glomerulopatii (C3G) a primárnej imunokomplexovej membránoproliferatívnej glomerulonefritíde (IC-MPGN) pokles proteinúrie o 67 % aj po 52 týždňoch. Pacienti, ktorí prešli z placeba, dosiahli podobný pokles. Údaje z otvorenej fázy sú však exploračné a bez kontrolnej skupiny. [1]</p>
<figure><img src="img/pegcetakoplan-c3g-ic-mpgn-valiant-52-tyzdnov.jpg" width="1600" height="1000" loading="lazy" alt="Injekčná striekačka s tenkou ihlou na sterilnom modrom podnose."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>C3G a IC-MPGN sú zriedkavé glomerulopatie s dysreguláciou alternatívnej cesty komplementu. Odporúčanie KDIGO 2021 pre glomerulové choroby pri nich navrhovalo podpornú liečbu a pri stredne ťažkom až ťažkom priebehu mykofenolát s glukokortikoidmi. Cielenú liečbu nemalo k dispozícii. [3] Prehľad súčasných možností vrátane iptakopanu sme uverejnili v článku o <a href="https://nefro.polascin.net/article.php?slug=c3-glomerulopatia-c3g-liecba-inhibicia-komplementu">liečbe C3 glomerulopatie a inhibícii komplementu</a>.</p>
<p>Randomizovanú časť skúšania VALIANT publikoval NEJM. Po 26 týždňoch pegcetakoplan znížil pomer bielkoviny a kreatinínu v moči o 67,2 % oproti nárastu o 2,9 % pri placebe, relatívne zníženie oproti placebu bolo 68,1 %. Kompozitný obličkový výsledok (stabilná eGFR a pokles proteinúrie aspoň o 50 %) dosiahlo 49 % pacientov oproti 3 %. Aktivita histologického indexu C3G sa medzi skupinami nelíšila. [2]</p>
<h2>Metodika</h2>
<p>Skúšanie zaradilo 124 pacientov vo veku od 12 rokov s C3G alebo primárnou IC-MPGN v natívnych obličkách aj po transplantácii. V randomizovanej fáze dostávali pegcetakoplan (n = 63) alebo placebo (n = 61) podkožne dvakrát týždenne spolu s podpornou liečbou. Nasledovala 26-týždňová otvorená fáza, v ktorej dostávali pegcetakoplan všetci. Táto publikácia opisuje vopred určené exploračné ukazovatele otvorenej fázy a niekoľko post hoc analýz. Otvorenú fázu dokončilo 59 a 55 pacientov. [1]</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Pegcetakoplan pri C3G a IC-MPGN po 52 týždňoch" tabindex="0">
<table>
<thead><tr><th scope="col">Skupina a ukazovateľ</th><th scope="col">26. týždeň</th><th scope="col">52. týždeň</th></tr></thead>
<tbody>
<tr><th scope="row">Pegcetakoplan od začiatku: zmena proteinúrie</th><td>−67,1 %</td><td>−67,2 %</td></tr>
<tr><th scope="row">Pegcetakoplan od začiatku: zmena eGFR</th><td>−1,2 ml/min/1,73 m²</td><td>−3,7 ml/min/1,73 m²</td></tr>
<tr><th scope="row">Prechod z placeba: zmena proteinúrie</th><td>+3,2 % (placebo)</td><td>−53,9 % za 26 týždňov liečby (post hoc)</td></tr>
<tr><th scope="row">Prechod z placeba: zmena eGFR</th><td>−7,9 ml/min/1,73 m²</td><td>−4,7 ml/min/1,73 m²</td></tr>
<tr><th scope="row">52 týždňov liečby, spojená analýza (n = 118, post hoc)</th><td colspan="2">proteinúria −63,0 %; eGFR +0,1 ml/min/1,73 m²</td></tr>
</tbody>
</table>
</div>
<p>Za 26 týždňov placeba stratila kontrolná skupina v priemere 7,9 ml/min/1,73 m² eGFR. Po prechode na pegcetakoplan sa eGFR medzi 26. a 52. týždňom zvýšila o 3,0 ml/min/1,73 m², interval spoľahlivosti však zahŕňal nulu (−1,0 až 7,1). Nové bezpečnostné signály sa neobjavili. Nevyskytla sa infekcia opuzdrenými baktériami vrátane meningokoka, úmrtie ani strata štepu. [1]</p>
<h2>Interpretácia</h2>
<p>Hlavná informácia je trvanlivosť účinku: proteinúria sa po roku nevracia a rovnaký účinok sa zopakoval v skupine, ktorá začala liečbu o pol roka neskôr. Zastavenie poklesu eGFR po začatí liečby je klinicky sľubné, no ide o post hoc analýzu bez súbežnej kontroly. Pokles proteinúrie je náhradný ukazovateľ. Či sa premietne do menšieho počtu zlyhaní obličiek, ukáže až dlhšie sledovanie. [1][2]</p>
<p>Pegcetakoplan inhibuje komplement na úrovni C3, preto liečba vyžaduje očkovanie proti opuzdreným baktériám a pozornosť voči infekciám. Nulový počet meningokokových infekcií za rok v skupine 118 pacientov riziko nevylučuje. [1]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Otvorená fáza bez kontrolnej skupiny; časť výsledkov je post hoc.</li>
<li>Proteinúria a eGFR za jeden rok sú náhradné ukazovatele, tvrdé obličkové výsledky chýbajú.</li>
<li>Malý počet pacientov pri zriedkavom ochorení obmedzuje hodnotenie zriedkavých nežiaducich udalostí.</li>
<li>Článok vychádza z abstraktu, plný text nebol dostupný.</li>
</ul>
<h2>Záver</h2>
<p>Pegcetakoplan udržal pri C3G a IC-MPGN výrazný pokles proteinúrie počas roka a eGFR sa v tomto období stabilizovala. Pre klinickú prax ide o prvý dlhší údaj o trvanlivosti účinku inhibície C3. Vplyv na prežívanie obličiek zostáva otvorený. [1][2][3]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Carla M Nester, Andrew S Bomback, Gema Ariceta, Yahsou Delmas, Bradley P Dixon, Daniel P Gale, Larry A Greenbaum, Seung Hyeok Han, Nicole Isbel, Christoph Licht, Antonio Mastrangelo, Masashi Mizuno, Maria Izabel Neves de Holanda, Matthew C Pickering, Giuseppe Remuzzi, Nicole C A J Van De Kar, Marina Vivarelli, Patrick D Walker, Dean Wallace, Daniel Zecher, Moglie Le Quintrec, Yael Borovitz, Nabil Melhem, Eli Khankin, Zhongshen Wang, Elena Surova, Johan Szamosi, Fadi Fakhouri. Pegcetacoplan in C3 Glomerulopathy and Primary Immune-Complex MPGN. J Am Soc Nephrol. 2026. Online pred tlačou. <a href="https://pubmed.ncbi.nlm.nih.gov/43024395/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1681/ASN.0000001296" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.0000001296</a> · <a href="https://www.ovid.com/jnls/jasn/fulltext/10.1681/asn.0000001296~pegcetacoplan-in-c3-glomerulopathy-and-primary" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Fadi Fakhouri, Andrew S Bomback, Gema Ariceta, Yahsou Delmas, Bradley P Dixon, Daniel P Gale, Larry A Greenbaum, Seung Hyeok Han, Nicole Isbel, Moglie Le Quintrec, Christoph Licht, Antonio Mastrangelo, Masashi Mizuno, Maria Izabel Neves de Holanda, Matthew C Pickering, Giuseppe Remuzzi, Nicole Van De Kar, Marina Vivarelli, Patrick D Walker, Dean Wallace, Daniel Zecher, Cedric Francois, Pascal Deschatelets, Li Li, Zhongshen Wang, Lydia Abad-Franch, Nils Kinnman, Luis López-Lázaro, Johan Szamosi, Carla M Nester, VALIANT Trial Investigators Group. Trial of Pegcetacoplan in C3 Glomerulopathy and Immune-Complex MPGN. N Engl J Med. 2025;393(22):2210-2220. <a href="https://pubmed.ncbi.nlm.nih.gov/41337715/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa2501510" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2501510</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2501510" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) Glomerular Diseases Work Group. KDIGO 2021 Clinical Practice Guideline for the Management of Glomerular Diseases. Kidney Int. 2021;100(4S):S1-S276. <a href="https://pubmed.ncbi.nlm.nih.gov/34556256/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2021.05.021" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2021.05.021</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253821005627" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'pegcetakoplan-c3g-ic-mpgn-valiant-52-tyzdnov',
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
