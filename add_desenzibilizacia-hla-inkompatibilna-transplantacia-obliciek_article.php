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
    'title' => 'Desenzibilizácia pri HLA-inkompatibilnej transplantácii obličky od živého darcu',
    'slug' => 'desenzibilizacia-hla-inkompatibilna-transplantacia-obliciek',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Turecká kohorta po desenzibilizácii nezaznamenala do 36 mesiacov stratu štepu ani úmrtie. Príjemcovia však mali častejšiu protilátkami sprostredkovanú rejekciu, viac infekcií a nižšiu eGFR.',
    'content' => <<<'HTML'
<p>Turecká kohorta z jedného centra opisuje výsledky transplantácie obličky od živého darcu po desenzibilizácii HLA-inkompatibilných príjemcov. Počas sledovania do 36 mesiacov nedošlo k strate štepu ani k úmrtiu. Desenzibilizovaní príjemcovia však mali v protokolových biopsiách často protilátkami sprostredkovanú rejekciu, výrazne viac infekčných komplikácií a o necelých 10 ml/min/1,73 m² nižšiu odhadovanú glomerulovú filtráciu než HLA-kompatibilní príjemcovia. [1]</p>
<figure><img src="img/desenzibilizacia-hla-inkompatibilna-transplantacia-obliciek.jpg" width="1600" height="1000" loading="lazy" alt="Protilátky viazané na povrchové molekuly bunkovej membrány v trojrozmernom zobrazení."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Prečo sa desenzibilizácia robí</h2>
<p>Pacient s vysokou senzibilizáciou proti antigénom HLA (ľudský leukocytový antigén) čaká na kompatibilnú obličku podstatne dlhšie. Vo Veľkej Británii bolo senzibilizovaných viac ako 40 % čakateľov a medián čakania takýchto pacientov dosahoval približne 74 mesiacov, teda dvojnásobok oproti nesenzibilizovaným. [4] Ak má pacient ochotného živého darcu, proti ktorému má donor-špecifické protilátky, ponúkajú sa tri cesty: párová výmena darcov, ďalšie čakanie na kompatibilný orgán alebo desenzibilizácia s transplantáciou od pôvodného darcu.</p>
<p>Prínos desenzibilizácie pre prežívanie nie je rovnaký vo všetkých systémoch. V jednom americkom centre s 211 desenzibilizovanými príjemcami bolo osemročné prežívanie 80,6 % oproti 30,5 % v skupine, ktorá zostala na dialýze, a 49,1 % v skupine, ktorá dialyzovala alebo dostala kompatibilnú obličku. [2] Multicentrická americká štúdia s 1025 príjemcami z 22 centier tento prínos potvrdila: osemročné prežívanie bolo 76,5 % oproti 62,9 % a 43,9 % v kontrolných skupinách. [3] Britská kohorta s 213 HLA-inkompatibilnými transplantáciami a 852 párovanými kontrolami však rozdiel v prežívaní nenašla; autori uzavreli, že voľba takejto transplantácie neškodí, ale ani neprináša výhodu. [4] Pravdepodobným vysvetlením, ktoré naznačujú aj britskí autori, sú rozdiely v tom, akú šancu na kompatibilný orgán majú senzibilizovaní čakatelia v jednotlivých systémoch. Prínos teda závisí od toho, s akou alternatívou sa desenzibilizácia porovnáva.</p>
<h2>Metodika štúdie</h2>
<p>Copur a spolupracovníci identifikovali všetkých kandidátov, ktorí v rokoch 2018 až 2025 začali desenzibilizáciu v jednom centre, spolu 36 pacientov. Protokol zahŕňal plazmaferézu, nízku dávku intravenóznych imunoglobulínov (IVIG) a liečbu anti-CD20. Desenzibilizovaní príjemcovia mali protokolové biopsie v 1., 3., 6. a 12. mesiaci. [1]</p>
<p>Kontrolnú skupinu tvorili HLA-kompatibilní príjemcovia párovaní podľa veku a pohlavia v pomere 1 : 2 metódou najbližšieho suseda. Infekčné výsledky sa analyzovali ako incidencia na osoborok Poissonovou regresiou s analýzou citlivosti po párovaní podľa skóre náchylnosti. Funkcia štepu sa modelovala lineárnymi zmiešanými modelmi v rámci pozorovaného obdobia 36 mesiacov. [1]</p>
<h2>Výsledky</h2>
<p>Dvaja z 36 kandidátov (6 %) nesplnili kritériá protokolu a transplantovaní neboli. Analyzovaných bolo 34 desenzibilizovaných a 70 HLA-kompatibilných príjemcov. V žiadnej skupine nedošlo k strate štepu ani k úmrtiu. [1]</p>
<p>Protilátkami sprostredkovaná rejekcia bola diagnostikovaná u 16 z 24 biopsovaných desenzibilizovaných príjemcov (67 %), prevažne v protokolových biopsiách, teda subklinicky. Abstrakt neuvádza, prečo bolo biopsovaných len 24 z 34 príjemcov, hoci protokol biopsie predpokladal. [1]</p>
<div class="table-responsive" role="region" aria-label="Infekčné komplikácie a funkcia štepu po desenzibilizácii" tabindex="0">
<table>
<thead><tr><th scope="col">Výsledok</th><th scope="col">Desenzibilizovaní vs HLA-kompatibilní</th><th scope="col">95 % CI</th></tr></thead>
<tbody>
<tr><th scope="row">Hospitalizácia pre infekciu</th><td>upravený pomer incidencií 6,7</td><td>od 2,8 do 16,3</td></tr>
<tr><th scope="row">Cytomegalovírusová virémia</th><td>pomer incidencií 24</td><td>od 4,0 do 145,4</td></tr>
<tr><th scope="row">BK virémia</th><td>pomer incidencií 5,7</td><td>od 2,0 do 16,0</td></tr>
<tr><th scope="row">eGFR v 36. mesiaci</th><td>56,5 vs 66,4 ml/min/1,73 m²; rozdiel −9,9</td><td>od −19,7 do −0,02</td></tr>
<tr><th scope="row">Sérový kreatinín v 36. mesiaci</th><td>1,33 vs 1,11 mg/dl; pomer 1,21</td><td>od 1,04 do 1,40</td></tr>
</tbody>
</table>
</div>
<p>Široké intervaly spoľahlivosti, najmä pri cytomegalovírusovej virémii, zodpovedajú malému počtu príhod. Smer je však jednoznačný: infekčná záťaž bola u desenzibilizovaných príjemcov niekoľkonásobne vyššia. Horná hranica intervalu pri rozdiele eGFR (−0,02) leží tesne pri nule, takže veľkosť rozdielu vo funkcii je odhadnutá s veľkou neistotou. [1]</p>
<h2>Interpretácia</h2>
<p>Štúdia nehovorí o prínose desenzibilizácie v porovnaní s čakaním na dialýze. Porovnáva desenzibilizovaných príjemcov s HLA-kompatibilnými príjemcami, teda s pacientmi, ktorí boli v oveľa výhodnejšej imunologickej situácii. Kontrolná skupina tak odpovedá na otázku, akú cenu platí desenzibilizovaný príjemca v porovnaní s ideálnym scenárom, nie na otázku, či sa mu desenzibilizácia oplatí.</p>
<p>Na túto druhú otázku odpovedajú staršie štúdie s kontrolami na čakacej listine a ich výsledky sú, ako bolo uvedené, závislé od systému. [2], [3], [4] Pre pacienta s malou šancou na kompatibilný orgán môže byť vyššie riziko infekcie a rejekcie prijateľnou cenou za skoršiu transplantáciu. Pre pacienta s reálnou šancou na kompatibilnú výmenu môže byť bilancia iná.</p>
<p>Vysoký podiel subklinickej protilátkami sprostredkovanej rejekcie v protokolových biopsiách má dva dôsledky. Potvrdzuje, že bez protokolových biopsií by veľká časť rejekcií zostala nerozpoznaná. Zároveň vysvetľuje, prečo bola funkcia štepu po troch rokoch nižšia, aj keď štepy počas tohto obdobia neboli stratené. Trojročné sledovanie je na posúdenie dlhodobého prežívania štepu krátke; chronická protilátkami sprostredkovaná rejekcia sa obvykle prejaví neskôr.</p>
<p>Zvýšená incidencia cytomegalovírusovej a BK virémie je očakávaným dôsledkom intenzívnejšej imunosupresie a deplécie B-lymfocytov. Prakticky to znamená potrebu dôslednej profylaxie a pravidelného skríningu virémie, ktoré by mali byť súčasťou plánu ešte pred začiatkom desenzibilizácie.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Jedno centrum a 34 desenzibilizovaných príjemcov.</li>
<li>Párovanie iba podľa veku a pohlavia; ďalšie rozdiely medzi skupinami mohli ostať nevyrovnané. Autori použili analýzu citlivosti s párovaním podľa skóre náchylnosti.</li>
<li>Abstrakt uvádza protokolové biopsie iba pri desenzibilizovaných príjemcoch, výskyt rejekcie preto nemožno medzi skupinami porovnať.</li>
<li>Sledovanie funkcie štepu bolo obmedzené na 36 mesiacov.</li>
<li>Analýza zahŕňa vybraných príjemcov, ktorí desenzibilizáciu úspešne absolvovali.</li>
<li>Údaje vychádzajú z abstraktu; plný text som nemal k dispozícii.</li>
</ul>
<h2>Záver</h2>
<p>Desenzibilizácia s plazmaferézou, nízkou dávkou IVIG a anti-CD20 umožnila v jednom centre transplantáciu od živého darcu bez straty štepu a bez úmrtia v krátkodobom sledovaní. Cenou bola častá subklinická protilátkami sprostredkovaná rejekcia, niekoľkonásobne vyššia infekčná záťaž a nižšia funkcia štepu. Pre rozhovor s pacientom sú tieto čísla užitočné ako realistický obraz toho, čo desenzibilizácia obnáša, nie ako argument za ňu alebo proti nej.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Sidar Copur, Mahmut Altindal, Hayri K Goren, Umit Aslanhan, Cihan Karatas, Basak Akyollu, Mumin Uzunalan, Dilek Ertoy Baydar, Caner Süsal, Burak Kocak, Adrian Covic, Mehmet Kanbay. Desensitization in HLA-Incompatible Kidney Transplants: A Retrospective Cohort Study. J Nephrol. 2026. <a href="https://pubmed.ncbi.nlm.nih.gov/43140212/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/joneph/aajag296" target="_blank" rel="noopener noreferrer">DOI 10.1093/joneph/aajag296</a> · <a href="https://academic.oup.com/joneph/advance-article/doi/10.1093/joneph/aajag296/9191087" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Robert A Montgomery, Bonnie E Lonze, Karen E King, Edward S Kraus, Lauren M Kucirka, Jayme E Locke, Daniel S Warren, Christopher E Simpkins, Nabil N Dagher, Andrew L Singer, Andrea A Zachary, Dorry L Segev. Desensitization in HLA-incompatible kidney recipients and survival. N Engl J Med. 2011;365(4):318-26. <a href="https://pubmed.ncbi.nlm.nih.gov/21793744/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa1012376" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa1012376</a> · <a href="https://www.nejm.org/doi/abs/10.1056/NEJMoa1012376" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Babak J Orandi, Xun Luo, Allan B Massie, Jacqueline M Garonzik-Wang, Bonne E Lonze, Rizwan Ahmed, Kyle J Van Arendonk, Mark D Stegall, Stanley C Jordan, Jose Oberholzer, Ty B Dunn, Lloyd E Ratner, Sandip Kapur, Ronald P Pelletier, John P Roberts, Marc L Melcher, Pooja Singh, Debra L Sudan, Marc P Posner, Jose M El-Amm, Ron Shapiro, Matthew Cooper, George S Lipkowitz, Michael A Rees, Christopher L Marsh, Bashir R Sankari, David A Gerber, Paul W Nelson, Jason Wellen, Adel Bozorgzadeh, A Osama Gaber, Robert A Montgomery, Dorry L Segev. Survival Benefit with Kidney Transplants from HLA-Incompatible Live Donors. N Engl J Med. 2016;374(10):940-50. <a href="https://pubmed.ncbi.nlm.nih.gov/26962729/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa1508380" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa1508380</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa1508380" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Miriam Manook, Leonardo Koeser, Zubir Ahmed, Matthew Robb, Rachel Johnson, Olivia Shaw, Nicos Kessaris, Anthony Dorling, Nizam Mamode. Post-listing survival for highly sensitised patients on the UK kidney transplant waiting list: a matched cohort analysis. Lancet. 2017;389(10070):727-734. <a href="https://pubmed.ncbi.nlm.nih.gov/28065559/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/S0140-6736(16)31595-1" target="_blank" rel="noopener noreferrer">DOI 10.1016/S0140-6736(16)31595-1</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0140673616315951" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'desenzibilizacia-hla-inkompatibilna-transplantacia-obliciek',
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
