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
    'title' => 'Obinutuzumab pri membránovej nefropatii: metaanalýza s individuálnymi údajmi pacientov',
    'slug' => 'obinutuzumab-membranozna-nefropatia-metaanalyza',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Metaanalýza 21 prevažne retrospektívnych štúdií opisuje po obinutuzumabe remisiu u väčšiny pacientov s membránovou nefropatiou, aj po zlyhaní rituximabu. Porovnanie s rituximabom je nerandomizované.',
    'content' => <<<'HTML'
<p>Metaanalýza 21 štúdií s 598 pacientmi s membránovou nefropatiou, ktorá zahŕňala aj individuálne údaje pacientov, opisuje po obinutuzumabe kompletnú alebo parciálnu remisiu u 85,9 % pacientov v analýze individuálnych údajov. V nerandomizovanom porovnaní s rituximabom bol obinutuzumab spojený s vyšším podielom remisií. Takmer všetky zaradené štúdie boli retrospektívne, preto ide o sľubný, no zatiaľ nepotvrdený signál. [1]</p>
<figure><img src="img/obinutuzumab-membranozna-nefropatia-metaanalyza.jpg" width="1600" height="1000" loading="lazy" alt="Podložné sklíčka s farbenými rezmi obličkového tkaniva na laboratórnom stole."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Membránová nefropatia (MN) je jednou z hlavných príčin nefrotického syndrómu u dospelých. Väčšina prípadov súvisí s protilátkami proti receptoru fosfolipázy A2 (PLA2R). Rituximab, chimérická monoklonová protilátka proti CD20, sa stal štandardom liečby pacientov so stredným a vysokým rizikom progresie. V skúšaní MENTOR dosiahlo kompletnú alebo parciálnu remisiu po 24 mesiacoch 60 % pacientov liečených rituximabom oproti 20 % po cyklosporíne. [2] Odporúčanie KDIGO 2021 pre glomerulové choroby zaraďuje rituximab medzi možnosti prvej línie pri MN s rizikom progresie. [3]</p>
<p>Približne 20 až 30 % pacientov však na rituximab neodpovedá. [1] Obinutuzumab je humanizovaná, glykozylačne upravená protilátka proti CD20 typu II. Pri MN sa zatiaľ používa najmä u pacientov s rezistenciou alebo relapsom po rituximabe.</p>
<h2>Metodika</h2>
<p>Autori prehľadávali databázy PubMed, Embase a Cochrane Library do februára 2026. Vykonali tri typy analýz: metaanalýzu individuálnych údajov pacientov, porovnávaciu metaanalýzu štúdií s dvoma ramenami (obinutuzumab oproti rituximabu) a metaanalýzu podielov zo štúdií s jedným ramenom. [1]</p>
<p>Zo zaradených 21 štúdií poskytlo individuálne údaje 10 štúdií so 149 pacientmi. Päť štúdií porovnávalo obinutuzumab s rituximabom (231 pacientov) a všetkých 21 štúdií prispelo do analýzy jedného ramena so 463 pacientmi liečenými obinutuzumabom. Z plného textu vyplýva, že iba jedna zaradená štúdia bola prospektívna kohorta. [1]</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Výsledky metaanalýzy obinutuzumabu pri membránovej nefropatii" tabindex="0">
<table>
<thead><tr><th scope="col">Analýza</th><th scope="col">Výsledok</th></tr></thead>
<tbody>
<tr><th scope="row">Individuálne údaje (149 pacientov): kompletná alebo parciálna remisia</th><td>85,9 %</td></tr>
<tr><th scope="row">Individuálne údaje: imunologická remisia</th><td>90,7 %</td></tr>
<tr><th scope="row">Obinutuzumab oproti rituximabu: kompletná alebo parciálna remisia</th><td>RR 1,48 (95 % CI od 1,12 do 1,95)</td></tr>
<tr><th scope="row">Obinutuzumab oproti rituximabu: imunologická odpoveď</th><td>RR 1,74 (95 % CI od 1,15 do 2,65)</td></tr>
<tr><th scope="row">Analýza jedného ramena: kompletná alebo parciálna remisia</th><td>82,5 %</td></tr>
<tr><th scope="row">Nežiaduce udalosti</th><td>32,9 % pacientov</td></tr>
</tbody>
</table>
</div>
<p>RR znamená relatívne riziko (tu pomer podielov remisie), CI interval spoľahlivosti. Heterogenita v analýze individuálnych údajov bola zanedbateľná a podiel remisií bol podobný v podskupinách podľa predchádzajúcej liečby a expozície rituximabu. Nežiaduce udalosti autori hodnotia ako zvládnuteľné. [1]</p>
<h2>Čo výsledky hovoria a čo nie</h2>
<p>Vysoký podiel remisií aj u pacientov predtým liečených rituximabom podporuje použitie obinutuzumabu pri refraktérnej alebo relabujúcej MN, kde chýbajú dobré alternatívy. Porovnanie s rituximabom však pochádza z nerandomizovaných štúdií. Pacienti, ktorým lekár zvolil obinutuzumab, sa mohli líšiť titrom protilátok, proteinúriou aj dĺžkou ochorenia, a individuálne údaje z porovnávacích štúdií neboli k dispozícii. [1] Relatívne riziko 1,48 preto nie je odhadom účinku obinutuzumabu, ktorý by sa dal očakávať v randomizovanom porovnaní.</p>
<p>Autori sami uvádzajú, že metóda trim-and-fill doplnila osem chýbajúcich štúdií. Asymetria môže znamenať publikačné skreslenie, ale aj vplyv rozdielnej dĺžky sledovania: štúdie so sledovaním aspoň 12 mesiacov mali vyšší podiel odpovedí (87,2 % oproti 76,5 %). [1] Pri MN, kde remisia nastupuje postupne a časť pacientov dosiahne aj spontánnu remisiu, je čas hodnotenia rozhodujúci.</p>
<p>Pri MN ide o použitie, ktoré sa opiera o observačné údaje. Pred nasadením je potrebné overiť aktuálne registrované indikácie v súhrne charakteristických vlastností lieku.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Prevažne retrospektívne štúdie s malými súbormi a rizikom výberového a informačného skreslenia.</li>
<li>Individuálne údaje boli dostupné len z polovice štúdií, z porovnávacích štúdií žiadne.</li>
<li>Výrazná klinická heterogenita: predchádzajúca liečba, stav PLA2R, závažnosť, dávkovanie a dĺžka sledovania sa medzi štúdiami líšili.</li>
<li>Chýbajú dlhodobé údaje o bezpečnosti a o relapsoch.</li>
</ul>
<h2>Záver</h2>
<p>Obinutuzumab dosahuje pri membránovej nefropatii vysoký podiel remisií, a to aj po zlyhaní rituximabu. Dôkazy pochádzajú z malých, prevažne retrospektívnych štúdií a porovnanie s rituximabom je nerandomizované. Pre pacientov s refraktérnou chorobou ide o rozumnú možnosť, pre všeobecnú náhradu rituximabu v prvej línii sú potrebné randomizované skúšania.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Binxin Wu, Yuze Wang, Li Guo, Yaqing Zhang, Yemei Dai, Bingjuan Yan, Shulei Yao, Lihua Wang, Xiaole Su. Obinutuzumab in Membranous Nephropathy: A Meta-analysis Including Individual Patient Data. Kidney Med. 2026;8(12):101572. <a href="https://pubmed.ncbi.nlm.nih.gov/43106794/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.xkme.2026.101572" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.xkme.2026.101572</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2590059526003341" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Fernando C Fervenza, Gerald B Appel, Sean J Barbour, Brad H Rovin, Richard A Lafayette, Nabeel Aslam, Jonathan A Jefferson, Patrick E Gipson, Dana V Rizk, John R Sedor, James F Simon, Ellen T McCarthy, Paul Brenchley, Sanjeev Sethi, Carmen Avila-Casado, Heather Beanlands, John C Lieske, David Philibert, Tingting Li, Lesley F Thomas, Dolly F Green, Luis A Juncos, Lada Beara-Lasic, Samuel S Blumenthal, Amy N Sussman, Stephen B Erickson, Michelle Hladunewich, Pietro A Canetta, Lee A Hebert, Nelson Leung, Jay Radhakrishnan, Heather N Reich, Samir V Parikh, Debbie S Gipson, Dominic K Lee, Bruno R da Costa, Peter Jüni, Daniel C Cattran, MENTOR Investigators. Rituximab or Cyclosporine in the Treatment of Membranous Nephropathy. N Engl J Med. 2019;381(1):36-46. <a href="https://pubmed.ncbi.nlm.nih.gov/31269364/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa1814427" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa1814427</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa1814427" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Brad H Rovin, Sharon G Adler, Jonathan Barratt, Frank Bridoux, Kelly A Burdge, Tak Mao Chan, H Terence Cook, Fernando C Fervenza, Keisha L Gibson, Richard J Glassock, David R W Jayne, Vivekanand Jha, Adrian Liew, Zhi-Hong Liu, Juan M Mejía-Vilet, Carla M Nester, Jai Radhakrishnan, Elizabeth M Rave, Heather N Reich, Pierre Ronco, Jan-Stephan F Sanders, Sanjeev Sethi, Yusuke Suzuki, Sydney C W Tang, Vladimír Tesar, Marina Vivarelli, Jack F M Wetzels, Lyubov Lytvyn, Jonathan C Craig, David J Tunnicliffe, Martin Howell, Marcello A Tonelli, Michael Cheung, Amy Earley, Jürgen Floege. Executive summary of the KDIGO 2021 Guideline for the Management of Glomerular Diseases. Kidney Int. 2021;100(4):753-779. <a href="https://pubmed.ncbi.nlm.nih.gov/34556300/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2021.05.015" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2021.05.015</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253821005536" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'obinutuzumab-membranozna-nefropatia-metaanalyza',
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
