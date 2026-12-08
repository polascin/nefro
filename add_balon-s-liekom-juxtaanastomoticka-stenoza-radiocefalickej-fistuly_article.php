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
    'title' => 'Balón s liekom pri juxtaanastomotickej stenóze radiocefalickej fistuly: dvojročné výsledky',
    'slug' => 'balon-s-liekom-juxtaanastomoticka-stenoza-radiocefalickej-fistuly',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Po angioplastike balónom s liekom pri juxtaanastomotickej stenóze radiocefalickej fistuly bola primárna priechodnosť po dvoch rokoch 30,4 % a sekundárna 46,4 %. Štúdia nemala kontrolnú skupinu.',
    'content' => <<<'HTML'
<p>Retrospektívna štúdia jedného centra hodnotila 69 pacientov po angioplastike balónom s liekom (drug-coated balloon, DCB) pri juxtaanastomotickej stenóze radiocefalickej arteriovenóznej fistuly (AVF). Primárna priechodnosť bola 72,5 % po šiestich mesiacoch, 46,4 % po roku a 30,4 % po dvoch rokoch, sekundárna 85,5 %, 59,4 % a 46,4 %. Štúdia nemala kontrolnú skupinu. [1]</p>
<figure><img src="img/balon-s-liekom-juxtaanastomoticka-stenoza-radiocefalickej-fistuly.jpg" width="1600" height="1000" loading="lazy" alt="Angioplastický balónový katéter na sterilnej rúške v intervenčnej sále."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Radiocefalická AVF na predlaktí je pre mnohých pacientov preferovaným prvým cievnym prístupom. Častou príčinou jej nedostatočného dozrievania alebo neskoršej dysfunkcie je stenóza v blízkosti anastomózy, takzvaná juxtaanastomotická stenóza. Štandardnou liečbou je perkutánna transluminálna angioplastika, ktorej dlhodobé výsledky sú však slabé pre opakovanú restenózu. [2]</p>
<p>Balóny pokryté paklitaxelom majú restenózu obmedziť. V randomizovanom skúšaní s 330 pacientmi z 29 medzinárodných centier sa po úspešnej vysokotlakovej angioplastike použil buď balón s liekom, alebo štandardný balón. Primárna priechodnosť cieľovej lézie po šiestich mesiacoch bola 82,2 % oproti 59,5 % v prospech balóna s liekom. [2]</p>
<h2>Metodika</h2>
<p>Retrospektívna observačná štúdia zahrnula pacientov, ktorí podstúpili angioplastiku balónom s liekom pre juxtaanastomotickú stenózu primárnej radiocefalickej AVF od mája 2019 do decembra 2023. Údaje o opakovaných intervenciách pochádzali zo zdravotnej dokumentácie, funkčnú priechodnosť autori overovali duplexnou ultrasonografiou. Hlavnými ukazovateľmi boli primárna a sekundárna priechodnosť po 6, 12 a 24 mesiacoch. [1]</p>
<p>Primárna priechodnosť znamená obdobie bez akejkoľvek ďalšej intervencie na prístupe. Sekundárna priechodnosť zahŕňa prístupy udržané funkčné aj pomocou opakovaných zákrokov, až do definitívnej straty prístupu.</p>
<h2>Výsledky</h2>
<p>Priemerný vek pacientov bol 61,4 roka a 65,2 % tvorili muži. [1]</p>
<div class="table-responsive" role="region" aria-label="Priechodnosť AVF po angioplastike balónom s liekom" tabindex="0">
<table>
<thead><tr><th scope="col">Čas</th><th scope="col">Primárna priechodnosť</th><th scope="col">Sekundárna priechodnosť</th></tr></thead>
<tbody>
<tr><th scope="row">6 mesiacov</th><td>72,5 % (50 zo 69)</td><td>85,5 % (59 zo 69)</td></tr>
<tr><th scope="row">12 mesiacov</th><td>46,4 % (32 zo 69)</td><td>59,4 % (41 zo 69)</td></tr>
<tr><th scope="row">24 mesiacov</th><td>30,4 % (21 zo 69)</td><td>46,4 % (32 zo 69)</td></tr>
</tbody>
</table>
</div>
<h2>Interpretácia</h2>
<p>Najdôležitejšie je, čo štúdia neumožňuje. Bez porovnávacej skupiny so štandardnou angioplastikou nevieme, či balón s liekom priniesol prínos oproti bežnej liečbe. Autori označujú strednodobú primárnu priechodnosť za prijateľnú, no po dvoch rokoch bola bez ďalšej intervencie funkčná menej ako tretina fistúl. [1]</p>
<p>Výsledky nemožno priamo porovnávať s randomizovaným skúšaním. Tam bola hlavným ukazovateľom priechodnosť cieľovej lézie po šiestich mesiacoch, tu priechodnosť celého prístupu a sledovanie dlhšie. Skúšanie navyše zahŕňalo rôzne lokalizácie stenóz, nie iba juxtaanastomotické. [1, 2]</p>
<p>Údaj o sekundárnej priechodnosti 46,4 % po dvoch rokoch ukazuje skôr to, že opakované zákroky dokážu u časti pacientov udržať prístup funkčný. Rozhodnutie medzi opakovanou angioplastikou a chirurgickou revíziou, napríklad vytvorením novej anastomózy proximálnejšie, zostáva individuálne. Štúdia porovnanie s chirurgickou liečbou neposkytuje.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Retrospektívny dizajn, jedno centrum a 69 pacientov.</li>
<li>Chýba kontrolná skupina so štandardnou angioplastikou alebo chirurgickou revíziou.</li>
<li>Údaje o intervenciách z dokumentácie, bez centrálneho hodnotenia.</li>
<li>Abstrakt neuvádza typ balóna, dávku paklitaxelu, predchádzajúce zákroky ani bezpečnostné ukazovatele.</li>
<li>Článok vychádza z abstraktu, plný text nebol dostupný.</li>
</ul>
<h2>Záver</h2>
<p>Angioplastika balónom s liekom pri juxtaanastomotickej stenóze radiocefalickej fistuly viedla v jednom centre k primárnej priechodnosti 30,4 % a sekundárnej 46,4 % po dvoch rokoch. Ide o opisné údaje bez porovnania. Pre rozhodovanie zostávajú podstatnejšie randomizované skúšania a skúsenosti vlastného centra s angioplastikou a chirurgickou revíziou.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Erturk Ozan, Kocaaslan Cemal, Bayraktar F Avni, Topcu Sen Sebil Merve, Atambay Aykan, Ture Osman, Kocak Burak, Aydın Huseyin Bilal, Sarıtemur Hatice Hande, Aydın Ebuzer. Two-year patency rates of drug-coated balloon angioplasty for radiocephalic arteriovenous fistula juxta-anastomotic stenosis: A single-center study. J Vasc Access. 2026:11297298261501712. <a href="https://pubmed.ncbi.nlm.nih.gov/43012443/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1177/11297298261501712" target="_blank" rel="noopener noreferrer">DOI 10.1177/11297298261501712</a> · <a href="https://journals.sagepub.com/doi/10.1177/11297298261501712" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Robert A Lookstein, Hiroaki Haruguchi, Kenneth Ouriel, Ido Weinberg, Lanyu Lei, Stephanie Cihlar, Andrew Holden, IN.PACT AV Access Investigators. Drug-Coated Balloons for Dysfunctional Dialysis Arteriovenous Fistulas. N Engl J Med. 2020;383(8):733-742. <a href="https://pubmed.ncbi.nlm.nih.gov/32813949/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa1914617" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa1914617</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa1914617" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'balon-s-liekom-juxtaanastomoticka-stenoza-radiocefalickej-fistuly',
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
