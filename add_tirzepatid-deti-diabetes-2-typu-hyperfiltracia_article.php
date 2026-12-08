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
    'title' => 'Tirzepatid a obličky u detí a dospievajúcich s diabetom 2. typu',
    'slug' => 'tirzepatid-deti-diabetes-2-typu-hyperfiltracia',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'V skúšaní SURPASS-PEDS znížil tirzepatid eGFR u mladých s diabetom 2. typu, viac ako dvojnásobne pri východiskovej hyperfiltrácii. Autori to vysvetľujú zmiernením hyperfiltrácie.',
    'content' => <<<'HTML'
<p>Analýza randomizovaného skúšania SURPASS-PEDS s 99 deťmi a dospievajúcimi s diabetom 2. typu zistila, že tirzepatid počas 30 týždňov znížil odhadovanú glomerulovú filtráciu (eGFR), výraznejšie u tých, ktorí mali na začiatku glomerulovú hyperfiltráciu (o 20,2 oproti 8,4 ml/min/1,73 m²). Autori to vysvetľujú zmiernením hyperfiltrácie, nie poškodením obličiek. Albuminúria ubudla vo všetkých skupinách vrátane placeba. [1]</p>
<figure><img src="img/tirzepatid-deti-diabetes-2-typu-hyperfiltracia.jpg" width="1600" height="1000" loading="lazy" alt="Injekčné pero a glukomer na stole vedľa školského batohu."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Diabetes 2. typu so začiatkom v detstve alebo dospievaní má agresívnejší priebeh ako u dospelých a diabetická choroba obličiek sa u týchto pacientov objavuje skoro. Kohortová štúdia TODAY sledovala 377 mladých ľudí s diabetom 2. typu aspoň desať rokov. Na začiatku mali priemerný vek 14 rokov a priemernú eGFR 120 ml/min/1,73 m². Skupina s postupne stúpajúcou eGFR mala po desiatich rokoch najvyššiu albuminúriu. Hyperfiltrácia tak môže byť skorým signálom obličkového rizika. [3]</p>
<p>Tirzepatid je duálny agonista receptorov GIP a GLP-1. V skúšaní fázy 3 SURPASS-PEDS boli účastníci vo veku 10 až menej ako 18 rokov s diabetom nedostatočne kompenzovaným metformínom alebo bazálnym inzulínom randomizovaní na tirzepatid 5 mg, 10 mg alebo placebo. Po 30 týždňoch znížil tirzepatid glykovaný hemoglobín v spojenej skupine o 2,23 percentuálneho bodu a bol v tom lepší ako placebo. [2]</p>
<h2>Metodika</h2>
<p>Táto analýza hodnotila eGFR a albuminúriu u všetkých 99 randomizovaných účastníkov. Porovnávala zmeny v spojenej skupine tirzepatidu s placebom a samostatne u účastníkov s hyperfiltráciou a s normálnou filtráciou na začiatku. [1] Rovnicu na výpočet eGFR ani hranicu hyperfiltrácie abstrakt neuvádza.</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Tirzepatid a obličkové parametre u mladých s diabetom 2. typu" tabindex="0">
<table>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">Hodnota</th></tr></thead>
<tbody>
<tr><th scope="row">Hyperfiltrácia na začiatku</th><td>18 % účastníkov</td></tr>
<tr><th scope="row">Priemerná eGFR pri hyperfiltrácii a normálnej filtrácii</th><td>142 oproti 104 ml/min/1,73 m²</td></tr>
<tr><th scope="row">Pomer albumínu a kreatinínu v moči ≥ 30 mg/g na začiatku</th><td>26 % účastníkov</td></tr>
<tr><th scope="row">Pokles eGFR s tirzepatidom do 30. týždňa, hyperfiltrácia</th><td>−20,2 ml/min/1,73 m²</td></tr>
<tr><th scope="row">Pokles eGFR s tirzepatidom do 30. týždňa, normálna filtrácia</th><td>−8,4 ml/min/1,73 m²</td></tr>
</tbody>
</table>
</div>
<p>Oba poklesy boli významné oproti placebu. Podiel účastníkov s hyperfiltráciou sa pri tirzepatide znížil a pri placebe zvýšil. Na konci 30. týždňa malo albuminúriu menej účastníkov vo všetkých liečebných skupinách. [1]</p>
<h2>Interpretácia</h2>
<p>Pokles eGFR po začatí lieku, ktorý pôsobí na metabolizmus a hmotnosť, sa dá vysvetliť zmiernením hyperfiltrácie. Tomu nasvedčuje, že pokles bol viac ako dvojnásobný práve u účastníkov s hyperfiltráciou. Podobný jav je známy z liečby inhibítormi SGLT2 u dospelých. Či ide o priaznivú zmenu, ktorá v dlhodobom horizonte chráni obličky, však 30-týždňové údaje nepreukazujú.</p>
<p>Pokles albuminúrie vo všetkých skupinách vrátane placeba neumožňuje pripísať zmenu tirzepatidu. Môže odrážať lepšiu kompenzáciu diabetu v rámci skúšania, kolísanie albuminúrie alebo regresiu k priemeru.</p>
<p>Pre pediatrickú nefrológiu z toho vyplýva praktická poznámka. Pokles eGFR po začatí tirzepatidu u dieťaťa s vysokou východiskovou filtráciou nemusí znamenať poškodenie obličiek a interpretácia by mala zohľadniť východiskovú hodnotu. Pri poklese pod normálne hodnoty alebo pri sprievodnom akútnom ochorení, napríklad pri dehydratácii z gastrointestinálnych nežiaducich účinkov, je potrebné posúdenie.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Sekundárna analýza malého skúšania, ktoré nebolo navrhnuté na obličkové ukazovatele.</li>
<li>Krátke sledovanie (30 týždňov) a malá podskupina s hyperfiltráciou.</li>
<li>Odhad glomerulovej filtrácie u dospievajúcich s obezitou je nepresný, meraná filtrácia nebola k dispozícii.</li>
<li>Analýza vznikla v rámci skúšania sponzorovaného výrobcom.</li>
<li>Článok vychádza z abstraktu, plný text nebol dostupný.</li>
</ul>
<h2>Záver</h2>
<p>Tirzepatid u mladých ľudí s diabetom 2. typu znížil eGFR najmä pri východiskovej hyperfiltrácii, čo je zlučiteľné s hemodynamickým zmiernením hyperfiltrácie. Dlhodobý vplyv na obličky zostáva neznámy.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Petter Bjornstad, Tamara S Hannon, Juan M Maldonado, Kari Ranta, Karthik Chandrasekhar Pamidipati, Hiren Patel, Brandon K Bergman. Kidney Effect of Tirzepatide in Pediatric Type 2 Diabetes. Diabetes Care. 2026. Online pred tlačou. <a href="https://pubmed.ncbi.nlm.nih.gov/43070923/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.2337/dc26-1647" target="_blank" rel="noopener noreferrer">DOI 10.2337/dc26-1647</a> · <a href="https://diabetesjournals.org/care/article/doi/10.2337/dc26-1647/172991/Kidney-Effect-of-Tirzepatide-in-Pediatric-Type-2" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Tamara S Hannon, Lily C Chao, Margarita Barrientos-Pérez, Karthik Chandrasekhar Pamidipati, Laura Fernández Landó, Clare J Lee, Hiren Patel, Brandon K Bergman. Efficacy and safety of tirzepatide in children and adolescents with type 2 diabetes (SURPASS-PEDS): a randomised, double-blind, placebo-controlled, phase 3 trial. Lancet. 2025;406(10511):1484-1496. <a href="https://pubmed.ncbi.nlm.nih.gov/40975112/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/S0140-6736(25)01774-X" target="_blank" rel="noopener noreferrer">DOI 10.1016/S0140-6736(25)01774-X</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S014067362501774X" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Laure El Ghormli, Hui Wen, Diane Uschner, Morey W Haymond, Kara S Hughan, Katherine Kutney, Lori Laffel, Sherida E Tollefsen, Elia N Escaname, Jane Lynch, Petter Bjornstad, TODAY Study Group. Trajectories of eGFR and risk of albuminuria in youth with type 2 diabetes: results from the TODAY cohort study. Pediatr Nephrol. 2023;38(12):4137-4144. <a href="https://pubmed.ncbi.nlm.nih.gov/37434027/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1007/s00467-023-06044-3" target="_blank" rel="noopener noreferrer">DOI 10.1007/s00467-023-06044-3</a> · <a href="https://link.springer.com/article/10.1007/s00467-023-06044-3" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'tirzepatid-deti-diabetes-2-typu-hyperfiltracia',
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
