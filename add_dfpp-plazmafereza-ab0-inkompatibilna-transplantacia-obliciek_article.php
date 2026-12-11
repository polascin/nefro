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
    'title' => 'Dvojitá filtračná plazmaferéza pred AB0-inkompatibilnou transplantáciou obličky',
    'slug' => 'dfpp-plazmafereza-ab0-inkompatibilna-transplantacia-obliciek',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Kohorta s AB0-inkompatibilnou transplantáciou od žijúceho darcu spojila dvojitú filtračnú plazmaferézu s menším počtom včasných rejekcií. Kontrolné rameno však malo iba 24 pacientov.',
    'content' => <<<'HTML'
<p>Čínska jednocentrová kohorta porovnala dve metódy odstraňovania izoaglutinínov pred AB0-inkompatibilnou transplantáciou obličky od žijúceho darcu. Po párovaní podľa skóre náchylnosti mali pacienti pripravovaní dvojitou filtračnou plazmaferézou menej akútnych rejekcií počas šiestich mesiacov (6,3 % oproti 33,3 %) a žiadne úmrtie oproti 12,5 % pri výmennej plazmaferéze. Dvojitá filtrácia však viac znižovala albumín, globulíny a fibrinogén. Ide o retrospektívne údaje s malým kontrolným ramenom. [1]</p>
<figure><img src="img/dfpp-plazmafereza-ab0-inkompatibilna-transplantacia-obliciek.jpg" width="1600" height="1000" loading="lazy" alt="Prístroj na plazmaferézu s dvoma filtrami a hadicovým systémom."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Východisko</h2>
<p>Transplantácia obličky od žijúceho darcu s inkompatibilnou krvnou skupinou AB0 (ABOi) rozširuje možnosti pacientov, ktorí nemajú kompatibilného darcu. Jej úspech závisí od zníženia titra protilátok proti krvným skupinám (izoaglutinínov IgM a IgG) pred transplantáciou. Používajú sa najmä výmenná plazmaferéza (plasma exchange, PE), imunoadsorpcia a dvojitá filtračná plazmaferéza (double-filtration plasmapheresis, DFPP), pri ktorej druhý filter odstraňuje prevažne veľké molekuly a menšie vracia pacientovi. [1]</p>
<p>Výsledky ABOi transplantácie sú dobré, no o niečo horšie ako pri kompatibilnej transplantácii. V metaanalýze 26 štúdií s centrovo párovanými kontrolami bolo jednoročné prežívanie štepu 96 % oproti 98 %. Pri ABOi transplantácii bola častejšia protilátkami sprostredkovaná rejekcia (relatívne riziko 3,86), závažné nevírusové infekcie (1,44) a krvácanie (1,92) a 49 % úmrtí malo infekčnú príčinu oproti 13 % u kompatibilných príjemcov. [2] Rozsiahlejšia metaanalýza v Lancete s 65 063 pacientmi, z toho 7098 po ABOi transplantácii, zistila vyššiu mortalitu po ABOi transplantácii po jednom roku (pomer šancí 2,17; 95 % CI od 1,63 do 2,90) aj po troch rokoch (1,89; 95 % CI od 1,46 do 2,45). [3]</p>
<h2>Metodika</h2>
<p>Zhou a spolupracovníci analyzovali 230 po sebe idúcich ABOi transplantácií od žijúcich darcov z rokov 2014 až 2024. Pacientov rozdelili podľa metódy predtransplantačnej prípravy na skupiny DFPP a PE a párovali ich podľa skóre náchylnosti v pomere 1 : 4. Hodnotili akútnu rejekciu, infekcie, stratu štepu, úmrtie a zmeny titrov izoaglutinínov IgG a IgM. [1]</p>
<h2>Výsledky</h2>
<p>Po párovaní zostalo v analýze 24 pacientov v skupine PE a 63 v skupine DFPP. [1]</p>
<div class="table-responsive" role="region" aria-label="Výsledky po šiestich mesiacoch podľa metódy prípravy" tabindex="0"><table>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">DFPP (n = 63)</th><th scope="col">PE (n = 24)</th><th scope="col">p</th></tr></thead>
<tbody>
<tr><td>Akútna rejekcia do 6 mesiacov</td><td>6,3 %</td><td>33,3 %</td><td>0,003</td></tr>
<tr><td>Úmrtie do 6 mesiacov</td><td>0 %</td><td>12,5 %</td><td>0,019</td></tr>
<tr><td>Dĺžka hospitalizácie, medián (dni)</td><td>22 (od 18 do 29)</td><td>42 (od 36 do 48)</td><td>&lt; 0,001</td></tr>
<tr><td>Pokles albumínu (g/l)</td><td>10,6 ± 6,7</td><td>4,8 ± 5,5</td><td>&lt; 0,001</td></tr>
<tr><td>Pokles globulínov (g/l)</td><td>10,4 ± 6,5</td><td>5,5 ± 5,7</td><td>0,002</td></tr>
<tr><td>Pokles fibrinogénu, medián (g/l)</td><td>1,5</td><td>1,1</td><td>0,024</td></tr>
</tbody></table></div>
<p>Kreatinín ani strata štepu sa po šiestich mesiacoch nelíšili. V multivariačnej analýze bol opätovný vzostup titra protilátok spojený so 6,43-násobne vyššou šancou akútnej rejekcie (pomer šancí 6,43; 95 % CI od 1,21 do 34,1) a príprava pomocou DFPP s nižšou šancou rejekcie (pomer šancí 0,142; 95 % CI od 0,04 do 0,57). Autori to opisujú ako o 85,8 % nižšie riziko, ide však o pomer šancí, nie o relatívne riziko. [1]</p>
<p>Celkový pokles titrov izoaglutinínov sa medzi metódami nelíšil. Jedno sedenie PE znížilo titer IgM približne trojnásobne a IgG dvojnásobne, jedno sedenie DFPP titer IgM približne dvojnásobne a IgG o niečo menej. [1]</p>
<h2>Ako výsledky čítať</h2>
<p>Hlavný paradox je zrejmý: DFPP mala rovnaký alebo menší účinok na titre, a predsa sa s ňou spájal výrazne nižší výskyt rejekcie a úmrtí. To viac naznačuje rozdiely medzi skupinami než účinok samotnej metódy. Skupiny sa pravdepodobne líšili obdobím transplantácie, protokolom indukcie, cieľovými titrami a skúsenosťou centra. Retrospektívne párovanie zachytí len premenné, ktoré autori zaznamenali a zaradili do modelu.</p>
<p>Úmrtnosť 12,5 % do šiestich mesiacov v skupine PE zodpovedá trom pacientom z 24. Pri takom malom počte stačí niekoľko udalostí na štatisticky významný rozdiel a interval spoľahlivosti pre pomer šancí rejekcie je široký. Výraznejší pokles fibrinogénu, albumínu a globulínov pri DFPP je naopak biologicky očakávateľný: druhý filter zachytáva veľké molekuly vrátane fibrinogénu a imunoglobulínov a neobsahuje náhradu plazmy. Pri PE sa plazma nahrádza roztokom albumínu alebo čerstvou mrazenou plazmou, čo straty bielkovín čiastočne kompenzuje.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Jednocentrová retrospektívna kohorta; skupina PE mala po párovaní iba 24 pacientov.</li>
<li>Článok vychádza z abstraktu; protokoly indukcie, cieľové titre, náhradné roztoky pri PE a rozloženie v čase neboli dostupné.</li>
<li>Sledovanie primárnych výsledkov trvalo šesť mesiacov; dlhodobé prežívanie štepu abstrakt neuvádza, hoci ho cieľ štúdie spomína.</li>
<li>Výsledky sa vzťahujú na čínsky program ABOi transplantácií a nemusia byť prenosné na centrá s imunoadsorpciou alebo s inými protokolmi.</li>
</ul>
<h2>Klinický význam</h2>
<p>Štúdia nepreukázala, že DFPP je bezpečnejšia alebo účinnejšia metóda prípravy na ABOi transplantáciu. Ukazuje, že DFPP v jednom centre dosiahla porovnateľné zníženie izoaglutinínov a že jej použitie nebolo spojené s horšími včasnými výsledkami. Praktickým odkazom je potreba sledovať fibrinogén, albumín a globulíny počas série sedení DFPP, najmä pred transplantačným výkonom a pri riziku krvácania. Opätovný vzostup titra protilátok po transplantácii zostáva signálom zvýšeného rizika rejekcie bez ohľadu na metódu.</p>
<h2>Záver</h2>
<p>Dvojitá filtračná plazmaferéza bola v tejto kohorte spojená s menším počtom včasných rejekcií a úmrtí než výmenná plazmaferéza pri porovnateľnom účinku na titre izoaglutinínov. Pre malé kontrolné rameno a retrospektívny dizajn ide o hypotézu, nie o dôkaz. Vyššie straty fibrinogénu a bielkovín pri DFPP si vyžadujú laboratórne sledovanie.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Xiaochun Zhou, Youmin Yang, Yingying Yang, Yunying Shi, Xi Tang, Xu Li, Fang Wang, Ping Fu, Xianding Wang, Ling Zhang. Double-Filtration Plasmapheresis for ABO-Incompatible Living-Donor Kidney Transplantation. Blood Purif. 2026;55(10):667-678. <a href="https://pubmed.ncbi.nlm.nih.gov/43131399/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1159/000552433" target="_blank" rel="noopener noreferrer">DOI 10.1159/000552433</a> · <a href="https://academic.oup.com/bpu/article/55/10/667/9186011" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Annelies E de Weerd, Michiel G H Betjes. ABO-Incompatible Kidney Transplant Outcomes: A Meta-Analysis. Clin J Am Soc Nephrol. 2018;13(8):1234-1243. <a href="https://pubmed.ncbi.nlm.nih.gov/30012630/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.2215/CJN.00540118" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.00540118</a> · <a href="https://www.ovid.com/jnls/cjasn/abstract/10.2215/cjn.00540118~abo-incompatible-kidney-transplant-outcomes-a-meta-analysis?redirectionsource=fulltextview" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Florian G Scurt, Lara Ewert, Peter R Mertens, Hermann Haller, Bernhard M W Schmidt, Christos Chatzikyrkou. Clinical outcomes after ABO-incompatible renal transplantation: a systematic review and meta-analysis. Lancet. 2019;393(10185):2059-2072. <a href="https://pubmed.ncbi.nlm.nih.gov/31006573/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/S0140-6736(18)32091-9" target="_blank" rel="noopener noreferrer">DOI 10.1016/S0140-6736(18)32091-9</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0140673618320919" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'dfpp-plazmafereza-ab0-inkompatibilna-transplantacia-obliciek',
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
