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
    'title' => 'Predoperačné užívanie inhibítorov SGLT2 a pooperačné kardiorenálne výsledky',
    'slug' => 'predoperacne-inhibitory-sglt2-kardiorenalne-vysledky',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Retrospektívna kohorta z databázy TriNetX: predoperačné užívanie SGLT2i bolo u pacientov s diabetom 2. typu spojené s nižším rizikom pooperačného akútneho poškodenia obličiek.',
    'content' => <<<'HTML'
<p>Retrospektívna kohortová štúdia z databázy TriNetX porovnala pacientov s diabetom 2. typu, ktorí pred operáciou užívali inhibítor sodíkovo-glukózového kotransportéra 2 (SGLT2i), s pacientmi na iných antidiabetikách. U pacientov bez srdcového zlyhania bolo užívanie SGLT2i spojené s približne o polovicu nižším rizikom pooperačného akútneho poškodenia obličiek. Pri srdcovom zlyhaní bolo nižšie aj riziko závažných kardiovaskulárnych udalostí. Ide o observačné údaje, ktoré neodpovedajú na otázku, kedy SGLT2i pred operáciou vysadiť. [1]</p>
<figure><img src="img/predoperacne-inhibitory-sglt2-kardiorenalne-vysledky.jpg" width="1600" height="1000" loading="lazy" alt="Prázdna operačná sála s operačným stolom a lampami."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Kontext</h2>
<p>SGLT2i zlepšujú kardiorenálne výsledky u pacientov s diabetom 2. typu, so srdcovým zlyhaním aj s chronickou chorobou obličiek. V skúšaní DAPA-CKD znížil dapagliflozín výskyt primárneho kompozitného ukazovateľa z 14,5 % na 9,2 % (pomer rizík 0,61; 95 % interval spoľahlivosti od 0,51 do 0,72) a znížil aj celkovú mortalitu. [2]</p>
<p>V perioperačnom období sa však SGLT2i spájajú najmä s rizikom euglykemickej ketoacidózy. Systematický prehľad 99 kazuistík perioperačnej ketoacidózy pri SGLT2i zistil, že vo všetkých prípadoch so známou dĺžkou prerušenia boli lieky vysadené menej ako tri dni pred operáciou. Pri prerušení dlhšom ako dva dni sa žiadny prípad nenašiel. Odporúčaná doba vysadenia sa v roku 2020 predĺžila z 24 hodín na tri až štyri dni. [3] Otázka, či SGLT2i počas operácie aj chránia, zostávala otvorená.</p>
<h2>Metodika</h2>
<p>Autori použili databázu TriNetX a identifikovali pacientov s diabetom 2. typu podstupujúcich operáciu od apríla 2013 do januára 2020, osobitne bez srdcového zlyhania a so srdcovým zlyhaním. Pacientov užívajúcich SGLT2i porovnali s pacientmi na iných antidiabetikách po párovaní podľa skóre náchylnosti (vek, pohlavie, typ operácie, komorbidity a socioekonomický status). Primárnym ukazovateľom boli závažné kardiovaskulárne udalosti (MACE) do 30 dní, sekundárnymi cievna mozgová príhoda, akútne poškodenie obličiek (AKI) a prijatie na jednotku intenzívnej starostlivosti. Doplnková analýza vylúčila pacientov užívajúcich agonisty receptora GLP-1. [1]</p>
<h2>Výsledky</h2>
<p>Do východiskového súboru vstúpilo 2 148 498 pacientov bez srdcového zlyhania a 224 944 so srdcovým zlyhaním. Po párovaní zostalo v skupine bez srdcového zlyhania 11 416 pacientov s priemerným vekom 57 rokov, 43 % tvorili ženy. [1]</p>
<div class="table-responsive" role="region" aria-label="Predoperačné SGLT2i a pooperačné výsledky" tabindex="0">
<table>
<thead><tr><th scope="col">Skupina a ukazovateľ</th><th scope="col">Odhad (95 % CI)</th></tr></thead>
<tbody>
<tr><th scope="row">Bez srdcového zlyhania: MACE</th><td>OR 0,69 (od 0,47 do 1,03)</td></tr>
<tr><th scope="row">Bez srdcového zlyhania: AKI</th><td>RR 0,48 (od 0,37 do 0,62)</td></tr>
<tr><th scope="row">Bez srdcového zlyhania: cievna mozgová príhoda</th><td>RR 0,62 (od 0,45 do 0,85)</td></tr>
<tr><th scope="row">Bez srdcového zlyhania: prijatie na JIS</th><td>RR 0,54 (od 0,40 do 0,73)</td></tr>
<tr><th scope="row">So srdcovým zlyhaním: MACE</th><td>RR 0,41 (od 0,20 do 0,82)</td></tr>
<tr><th scope="row">So srdcovým zlyhaním: AKI</th><td>RR 0,63 (od 0,47 do 0,85)</td></tr>
</tbody>
</table>
</div>
<p>OR je pomer šancí, RR relatívne riziko, CI interval spoľahlivosti a JIS jednotka intenzívnej starostlivosti. Rozdiel v MACE u pacientov bez srdcového zlyhania nebol po úprave na mnohonásobné porovnania významný (upravené p = 0,16). Po vylúčení pacientov užívajúcich agonisty receptora GLP-1 bolo užívanie SGLT2i u pacientov bez srdcového zlyhania naďalej spojené s nižším rizikom AKI (RR 0,41; 95 % CI od 0,31 do 0,55) a prijatia na JIS (RR 0,61; 95 % CI od 0,46 do 0,82); podobne aj pri srdcovom zlyhaní. [1]</p>
<h2>Interpretácia</h2>
<p>Výsledok je biologicky zrozumiteľný: SGLT2i znižujú intraglomerulový tlak a v randomizovaných skúšaniach chránia obličky. [2] Veľkosť pozorovanej asociácie, zníženie rizika AKI o polovicu, je však pri observačnom porovnaní podozrivo veľká. Pacienti, ktorým lekár v rokoch 2013 až 2020 predpísal novší a drahší liek, sa mohli od ostatných líšiť prístupom k starostlivosti, kontrolou diabetu aj celkovým zdravotným stavom. Párovanie podľa zaznamenaných premenných tieto rozdiely nemusí odstrániť.</p>
<p>Abstrakt navyše neuvádza, ako bolo definované predoperačné užívanie, kedy pacienti liek naposledy užili ani či ho vysadili podľa odporúčaní. Štúdia preto nepodporuje ponechanie SGLT2i až do dňa operácie. Odporúčanie vysadiť SGLT2i niekoľko dní pred plánovaným výkonom je založené na riziku ketoacidózy [3] a táto práca ho nespochybňuje. Vhodnejšie je čítať ju tak, že pacient dlhodobo liečený SGLT2i pravdepodobne nemá pre túto liečbu vyššie pooperačné kardiorenálne riziko.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Retrospektívne údaje z elektronických záznamov s rizikom chybnej klasifikácie expozície aj výsledkov.</li>
<li>Reziduálne skreslenie z indikácie a efekt zdravého používateľa nemožno vylúčiť.</li>
<li>Chýba informácia o načasovaní vysadenia SGLT2i a o výskyte ketoacidózy.</li>
<li>Abstrakt kombinuje pomer šancí a relatívne riziko a neuvádza počet párovaných pacientov so srdcovým zlyhaním.</li>
<li>Spracované podľa abstraktu, plný text nebol dostupný v PubMed Central.</li>
</ul>
<h2>Záver</h2>
<p>Predoperačné užívanie SGLT2i bolo u pacientov s diabetom 2. typu spojené s nižším rizikom pooperačného akútneho poškodenia obličiek, pri srdcovom zlyhaní aj s nižším rizikom kardiovaskulárnych udalostí. Ide o asociáciu z observačných údajov. Na perioperačnom manažmente SGLT2i vrátane včasného vysadenia pred plánovanou operáciou nič nemení.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Una E Choi, Andres Zorrilla-Vaca, Ryan C Nicholson, Eduardo Mendez, BobbieJean Sweitzer, Adriana D Oprea, David L Hepner. Association of preoperative sodium-glucose cotransporter 2 inhibitor use with postoperative cardiorenal outcomes: retrospective cohort study. Br J Anaesth. 2026. Online pred tlačou. <a href="https://pubmed.ncbi.nlm.nih.gov/43126779/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.bja.2026.10.017" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.bja.2026.10.017</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S000709122600824X" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Hiddo J L Heerspink, Bergur V Stefánsson, Ricardo Correa-Rotter, Glenn M Chertow, Tom Greene, Fan-Fan Hou, Johannes F E Mann, John J V McMurray, Magnus Lindberg, Peter Rossing, C David Sjöström, Roberto D Toto, Anna-Maria Langkilde, David C Wheeler, DAPA-CKD Trial Committees and Investigators. Dapagliflozin in Patients with Chronic Kidney Disease. N Engl J Med. 2020;383(15):1436-1446. <a href="https://pubmed.ncbi.nlm.nih.gov/32970396/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa2024816" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2024816</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2024816" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Hiroyuki Seki, Satoshi Ideno, Toshiya Shiga, Hidenobu Watanabe, Motoaki Ono, Akira Motoyasu, Hikari Noguchi, Kazuya Kondo, Takahiro Yoshikawa, Hiroshi Hoshijima, Shunsuke Hyuga, Miho Shishii, Ai Nagai, Midoriko Higashi, Takashi Ouchi, Kazuki Yasuda, Norifumi Kuratani. Sodium-glucose cotransporter 2 inhibitor-associated perioperative ketoacidosis: a systematic review of case reports. J Anesth. 2023;37(3):465-473. <a href="https://pubmed.ncbi.nlm.nih.gov/36849747/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1007/s00540-023-03174-8" target="_blank" rel="noopener noreferrer">DOI 10.1007/s00540-023-03174-8</a> · <a href="https://link.springer.com/article/10.1007/s00540-023-03174-8" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'predoperacne-inhibitory-sglt2-kardiorenalne-vysledky',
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
