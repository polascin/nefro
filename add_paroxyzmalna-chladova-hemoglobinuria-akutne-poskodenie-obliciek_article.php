<?php

if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

$articles = [[
    'title' => 'Paroxyzmálna chladová hemoglobinúria s potrebou hemodialýzy u dospelého',
    'slug' => 'paroxyzmalna-chladova-hemoglobinuria-akutne-poskodenie-obliciek',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Pri masívnej hemolýze sa diuréza obnovila skôr, ako klesla koncentrácia kreatinínu. Biopsia z obdobia zotavovania ukázala iba mierne poškodenie tubulov. Čo z nej možno usúdiť o mechanizme zlyhania obličiek?',
    'content' => <<<'HTML'
<p>Hemodialýzu začali ešte predtým, ako poznali príčinu hemolýzy. Keď pacientovi odobrali vzorku obličkového tkaniva, už ju nepotreboval. Časový odstup medzi najťažšou poruchou funkcie a biopsiou podstatne mení výpovednú hodnotu histologického nálezu. V kazuistike, ktorú uverejnili Tatematsu a spolupracovníci v časopise BMC Nephrology, sa príčinu hemolýzy podarilo dokázať presvedčivejšie ako mechanizmus poškodenia obličiek. [1]</p>
<h2>Tmavý moč po infekcii dýchacích ciest</h2>
<p>Po ochorení horných dýchacích ciest a následnom pobyte v chlade sa u 58-ročného muža objavili ikterus, tmavý moč a únava. Pri prijatí mal koncentráciu hemoglobínu 10,8 g/dl a sérového kreatinínu 1,85 mg/dl. Prvý údaj ešte nevystihoval závažnosť hemolýzy, druhý rozsah poruchy funkcie obličiek, ktorá sa mala rozvinúť v nasledujúcich dňoch. [1]</p>
<p>Samotné sfarbenie moču neurčuje pôvod pigmentu. Pri súčasnom iktere nadobúdajú osobitný význam výsledky vyšetrení, ktoré svedčia o rozpade erytrocytov. U tohto pacienta sa k výrazne zvýšenej aktivite laktátdehydrogenázy a hyperbilirubinémii pridala nízka koncentrácia haptoglobínu. Priamy antiglobulínový test preukázal na erytrocytoch komplement. Každé z týchto vyšetrení odpovedá na inú otázku. Biochemické nálezy podporujú diagnózu hemolýzy. Väzba komplementu na povrch erytrocytov pomáha pri určovaní jej mechanizmu. [1, 2]</p>
<figure><img src="img/paroxyzmalna-chladova-hemoglobinuria-akutne-poskodenie-obliciek.webp" alt="Medzi erytrocytmi v plazme vidno blednúci obrys rozpadajúcej sa červenej krvinky." width="1600" height="1000" loading="lazy"></figure>
<h2>Čo objasnil Donathov-Landsteinerov test</h2>
<p>Paroxyzmálna chladová hemoglobinúria patrí medzi autoimunitné hemolytické anémie. Pozitívny nález komplementu v priamom antiglobulínovom teste sám osebe na stanovenie tejto diagnózy nestačí. Rozhodujúci bol dôkaz Donathovej-Landsteinerovej protilátky na siedmy deň hospitalizácie. Súvislosť s predchádzajúcou infekciou a chladom mala v anamnéze diagnostickú hodnotu, hoci zo sledu udalostí sa nedá určiť podiel každého podnetu. [1, 2]</p>
<p>V systematickom prehľade 230 prípadov potvrdených Donathovým-Landsteinerovým testom sa v priamom antiglobulínovom teste najčastejšie preukázal komplement bez imunoglobulínu G. Približne v tretine prípadov však vyšiel výsledok inak. Ak by sa pri výbere pacientov na špecifické vyšetrenie vyžadovala táto typická kombinácia, časť prípadov by unikla pozornosti. [2]</p>
<p>Aj pri interpretácii špecificity protilátky záleží na tom, koľkých chorých vyšetrili. Triedu a špecificitu uviedli autori pôvodných prác iba u 71 pacientov. V tejto podskupine išlo v 83,1 % prípadov o protilátku triedy imunoglobulínu G proti antigénu P. V súčasných publikáciách prevažujú deti po vírusovej infekcii. Zo súboru uverejnených kazuistík sa nedá odhadnúť pravdepodobnosť, s akou bude dospelý s týmto ochorením potrebovať dialýzu. [2]</p>
<h2>Hemolýza, diuréza a glomerulová filtrácia</h2>
<p>Napriek úvodnému podaniu tekutín diuréza klesala a funkcia obličiek sa zhoršovala. Medzi štvrtým a desiatym dňom hospitalizácie pacient absolvoval päť intermitentných hemodialýz. Nález v močovom sedimente spolu so zvýšenými hodnotami močových ukazovateľov poškodenia tubulov svedčil pre akútne tubulové poškodenie. Z týchto výsledkov ešte nemožno určiť, akú časť poškodenia spôsobil hemoglobín. [1]</p>
<p>Po desiatom dni diuréza postupne stúpala. Hemodialýzu už nebolo potrebné obnoviť, sérový kreatinín však zostával výrazne zvýšený. V tejto fáze je pre nefrológa podstatné, čo vlastne meria. Denný objem moču vyjadruje množstvo vylúčenej vody. Rovnakému objemu moču môže pri rozdielnej koncentrácii kreatinínu v moči a v sére zodpovedať podstatne odlišný klírens kreatinínu. Obnovenie diurézy preto ešte nehovorí, do akej miery sa upravila glomerulová filtrácia.</p>
<p>Práve pre pretrvávajúcu vysokú koncentráciu kreatinínu pri rastúcej diuréze sa ošetrujúci lekári rozhodli pre biopsiu. Odber sa uskutočnil na osemnásty deň hospitalizácie. Štruktúra obličkového tkaniva bola z veľkej časti zachovaná. Patológ zistil iba ložiskové mierne akútne poškodenie tubulov a minimálne množstvo hemosiderínu v bunkách tubulového epitelu. [1]</p>
<h2>Kedy možno hovoriť o hemoglobínových valcoch</h2>
<p>Rozdiel medzi podozrením na poškodenie hemoglobínom a jeho histologickým dôkazom dobre ilustruje ďalšia kazuistika autoimunitnej hemolytickej anémie. Aj u tejto pacientky s oligúriou bol priamy antiglobulínový test pozitívny na zložku komplementu a negatívny na imunoglobulín G. V biopsii však okrem akútneho poškodenia tubulov našli valce, v ktorých imunohistochemicky dokázali hemoglobín. Takýto nález umožnil pomenovať konkrétnu obličkovú léziu. Prácu nemožno zaradiť medzi potvrdené prípady paroxyzmálnej chladovej hemoglobinúrie len na základe podobnosti antiglobulínového nálezu. [3]</p>
<p>Hemosiderín v cytoplazme epitelovej bunky a hemoglobín vo valci v lúmene tubulu sú dva rozdielne nálezy. Z malého množstva hemosiderínu v rekonvalescencii sa nedá spätne vypočítať množstvo hemoglobínu, ktoré sa filtrovalo v období najintenzívnejšej hemolýzy. Rovnako nemožno predpokladať, že pri skoršej biopsii by sa valce určite našli. Takú vzorku v prvom prípade nemáme. [1, 3]</p>
<p>Tatematsu a spolupracovníci predpokladajú súbeh viacerých mechanizmov. V úvode sa podľa nich mohla prechodne uplatniť hemodynamická porucha. Počas intravaskulárnej hemolýzy mohli tubuly poškodiť aj filtrovaný hemoglobín a ďalšie bielkoviny obsahujúce hém. Autori výslovne uvádzajú, že ťažkú pigmentovú nefropatiu histologicky nedokázali. Pripísať jej celý priebeh by znamenalo prisúdiť neskorej biopsii väčšiu výpovednú hodnotu, než má. [1]</p>
<h2>Čo sa upravilo pri ďalšom sledovaní</h2>
<p>Pri ambulantnej kontrole klesla koncentrácia kreatinínu na 1,03 mg/dl, do referenčného rozpätia laboratória. Na 45. deň už Donathovu-Landsteinerovu protilátku nedokázali. Autori počas sledovania nezaznamenali relaps. Návrat kreatinínu do referenčného rozpätia a zánik preukázateľnej protilátky dokumentujú vývoj dvoch odlišných prejavov ochorenia. Bez spoľahlivej východiskovej hodnoty filtrácie pred ochorením nemožno kvantifikovať prípadnú reziduálnu stratu funkcie. [1]</p>
<p>Z časovej súvislosti úpravy stavu s podpornou liečbou nemožno odvodiť účinnosť jednotlivých zásahov. Ani v systematickom prehľade sa pri porovnaní pacientov liečených kortikosteroidmi a bez nich nezistil štatisticky významný rozdiel v dĺžke hospitalizácie. Liečbu však prideľovali lekári podľa klinického stavu a dĺžka pobytu v nemocnici nevypovedá priamo o zotavení obličiek. Otázku účinku kortikosteroidov na potrebu dialýzy toto porovnanie nerieši. [2]</p>
<p>V prepúšťacej správe by teda mali odlišnú mieru istoty aj jednotlivé diagnózy. Paroxyzmálna chladová hemoglobinúria sa potvrdila sérologicky. Závažnosť akútneho poškodenia obličiek dokladá potreba dočasnej hemodialýzy. Tubulové poškodenie podporujú močové nálezy aj biopsia. Podiel pigmentov na jeho vzniku zostáva predmetom klinickej interpretácie. [1]</p>
<p>Práca v BMC Nephrology bola v čase spracovania dostupná ako recenzovaný prijatý rukopis pred konečnou redakčnou úpravou. [1]</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><small><em>Yoshitaka Tatematsu, Ryohei Odachi, Ryosuke Kubota, Joichiro Kato, Wakana Kimura, Naotake Tsuboi, Daijyo Inaguma. Severe acute kidney injury requiring temporary kidney replacement therapy associated with paroxysmal cold hemoglobinuria in an adult: a case report. BMC Nephrology. 2026 (online). <a href="https://doi.org/10.1186/s12882-026-05581-x" target="_blank" rel="noopener noreferrer">DOI 10.1186/s12882-026-05581-x</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/?term=10.1186/s12882-026-05581-x" target="_blank" rel="noopener noreferrer">PubMed, vyhľadanie podľa DOI bez prideleného PMID</a> · <a href="https://link.springer.com/article/10.1186/s12882-026-05581-x" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Jeremy W Jacobs, Cristina A Figueroa Villalba, Garrett S Booth, Jennifer S Woo, Laura D Stephens, Brian D Adkins. Clinical and epidemiological features of paroxysmal cold hemoglobinuria: a systematic review. Blood Adv. 2023;7(11):2520-2527. <a href="https://doi.org/10.1182/bloodadvances.2022009516" target="_blank" rel="noopener noreferrer">DOI 10.1182/bloodadvances.2022009516</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36716137/" target="_blank" rel="noopener noreferrer">PubMed 36716137</a> · <a href="https://ashpublications.org/bloodadvances/article/7/11/2520/494278/Clinical-and-epidemiological-features-of" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Xiaoqian Qian, Jun Zou. Acute kidney injury due to hemoglobin cast nephropathy secondary to autoimmune hemolytic anemia: a case report. Front Med (Lausanne). 2026;13:1898126. <a href="https://doi.org/10.3389/fmed.2026.1898126" target="_blank" rel="noopener noreferrer">DOI 10.3389/fmed.2026.1898126</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42908759/" target="_blank" rel="noopener noreferrer">PubMed 42908759</a> · <a href="https://www.frontiersin.org/articles/10.3389/fmed.2026.1898126/full" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_paroxyzmalna-chladova-hemoglobinuria-akutne-poskodenie-obliciek_article',
]);

$inserted    = $result['inserted'];
$updated     = $result['updated'];
$skipped     = $result['skipped'];
$queuedTotal = $result['queued'];
$errors      = $result['errors'];

$total = count($articles);

if (php_sapi_name() === 'cli') {
    echo "\n";
    echo "======================================================\n";
    echo "Migrácia článku: " . $articles[0]['title'] . "\n";
    echo "======================================================\n";
    echo "Výsledok: $inserted vložených, $updated aktualizovaných z $total článkov.\n";
    echo "Preskočení (bez zmeny):        $skipped\n";
    echo "Zaradených do fronty avíz:     $queuedTotal\n";
    if (!empty($errors)) {
        echo "\nChyby:\n";
        foreach ($errors as $err) {
            echo "  - $err\n";
        }
    }
    echo "======================================================\n\n";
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
