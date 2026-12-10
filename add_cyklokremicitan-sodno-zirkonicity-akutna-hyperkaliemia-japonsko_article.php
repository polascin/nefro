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
    'title' => 'Cyklokremičitan sodno-zirkoničitý a akútna hyperkaliémia v Japonsku: prerušený časový rad',
    'slug' => 'cyklokremicitan-sodno-zirkonicity-akutna-hyperkaliemia-japonsko',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Po schválení SZC v Japonsku postupne klesal podiel hospitalizovaných s hyperkaliémiou, ktorí potrebovali dialýzu, bez nárastu mortality. Ide o asociáciu na úrovni populácie.',
    'content' => <<<'HTML'
<p>Japonská analýza prerušeného časového radu s 38 540 hospitalizáciami pre hyperkaliémiu zistila, že po schválení cyklokremičitanu sodno-zirkoničitého (SZC) v apríli 2020 začal klesať podiel pacientov, ktorí potrebovali náhradu funkcie obličiek (zmena sklonu −0,7 % za mesiac). Po skončení pandémie covidu-19 klesali aj prijatia na jednotku intenzívnej starostlivosti. Mortalita ani začatie chronickej hemodialýzy sa nezvýšili. [1]</p>
<figure><img src="img/cyklokremicitan-sodno-zirkonicity-akutna-hyperkaliemia-japonsko.jpg" width="1600" height="1000" loading="lazy" alt="Vrecúško s práškom a pohár vody na nemocničnom stolíku pri lôžku."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>SZC je nevstrebateľný viazač draslíka, ktorý vymieňa draselné ióny za sodík a vodík v celom tráviacom trakte. V skúšaní HARMONIZE znížil kalémiu z 5,6 na 4,5 mmol/l do 48 hodín s mediánom času do normalizácie 2,2 hodiny. Edémy boli častejšie pri dávke 15 g. [2] V pilotnom skúšaní ENERGIZE na urgentnom príjme pridanie SZC k inzulínu a glukóze neznížilo kalémiu po štyroch hodinách významne viac ako placebo, rozdiel bol významný len po dvoch hodinách (−0,35 mmol/l). [3] Pri akútnej hyperkaliémii preto SZC nenahrádza okamžitú liečbu ani dialýzu, môže však ovplyvniť ďalší priebeh hospitalizácie. O sodíkovej záťaži viazačov draslíka sme písali v samostatnom <a href="https://nefro.polascin.net/article.php?slug=hyperkaliemia-raasi-mra-viazace-draslika-sodik">článku</a>.</p>
<h2>Metodika</h2>
<p>Retrospektívna kohortová štúdia použila japonskú celoštátnu databázu elektronických záznamov a nárokov (RWD database). Zahrnula dospelých hospitalizovaných s kalémiou aspoň 5,5 mmol/l od apríla 2015 do decembra 2024. Analýza prerušeného časového radu hodnotila zmeny po schválení SZC v apríli 2020, pričom obdobie po schválení rozdelila tak, aby oddelila vplyv pandémie covidu-19. Primárnym výsledkom bol mesačný podiel pacientov liečených náhradou funkcie obličiek. Sekundárnymi výsledkami boli nemocničná mortalita, prijatie na jednotku intenzívnej starostlivosti a začatie chronickej hemodialýzy. [1]</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Akútna hyperkaliémia v Japonsku pred schválením SZC a po ňom" tabindex="0">
<table>
<thead><tr><th scope="col">Výsledok</th><th scope="col">Zmena po schválení SZC</th></tr></thead>
<tbody>
<tr><th scope="row">Náhrada funkcie obličiek: okamžitá zmena</th><td>nevýznamná</td></tr>
<tr><th scope="row">Náhrada funkcie obličiek: zmena sklonu</th><td>−0,7 % za mesiac (−1,2 až −0,1)</td></tr>
<tr><th scope="row">Prijatie na JIS po pandémii: zmena sklonu</th><td>−4,2 % za mesiac (−6,6 až −1,7)</td></tr>
<tr><th scope="row">Nemocničná mortalita</th><td>bez významnej zmeny trendu</td></tr>
<tr><th scope="row">Začatie chronickej hemodialýzy</th><td>bez významnej zmeny trendu</td></tr>
</tbody>
</table>
</div>
<p>Pokles využitia náhrady funkcie obličiek bol najvýraznejší po skončení pandémie. [1]</p>
<h2>Interpretácia</h2>
<p>Analýza prerušeného časového radu je silnejšia ako jednoduché porovnanie pred a po, lebo zohľadňuje predchádzajúci trend. Stále však nevie oddeliť vplyv SZC od iných zmien v rovnakom období. Patria k nim zmeny v liečbe inhibítormi renín-angiotenzínového systému, rozšírenie inhibítorov SGLT2, odlišné prahy pre akútnu dialýzu a reorganizácia nemocníc po pandémii. Abstrakt neuvádza, koľko pacientov SZC skutočne dostalo, takže súvislosť medzi liekom a výsledkom zostáva nepriama. [1]</p>
<p>Klinicky výsledok zapadá do predstavy, že rýchlo pôsobiaci viazač draslíka môže u časti pacientov so stredne ťažkou hyperkaliémiou a zachovanou diurézou preklenúť čas do účinku ostatnej liečby. Dôležité je, že pokles dialýz nesprevádzal nárast mortality. Pri život ohrozujúcej hyperkaliémii, anúrii alebo zlyhávajúcej liečbe zostáva akútna dialýza nezastupiteľná. [1][2][3]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Ekologický dizajn bez údajov o individuálnom použití SZC.</li>
<li>Súbežné zmeny praxe a vplyv pandémie covidu-19.</li>
<li>Japonský systém zdravotnej starostlivosti s odlišnými prahmi hospitalizácie.</li>
<li>Článok vychádza z abstraktu, plný text nebol dostupný.</li>
</ul>
<h2>Záver</h2>
<p>Po schválení SZC v Japonsku postupne klesalo využitie náhrady funkcie obličiek pri akútnej hyperkaliémii bez nárastu mortality. Ide o asociáciu na úrovni populácie, ktorá podporuje, ale nedokazuje prínos SZC v liečbe akútnej hyperkaliémie. [1][2][3]</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Hiroki Shimada, Kayoko Mizuno, Koji Kawakami. Effect of Sodium Zirconium Cyclosilicate Approval on the Management of Acute Hyperkalemia in Japan: Interrupted Time Series Analysis. Am J Nephrol. 2026;57(6):711-722. <a href="https://pubmed.ncbi.nlm.nih.gov/43147952/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1159/000550435" target="_blank" rel="noopener noreferrer">DOI 10.1159/000550435</a> · <a href="https://academic.oup.com/ajn/article/57/6/711/9201172" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Mikhail Kosiborod, Henrik S Rasmussen, Philip Lavin, Wajeh Y Qunibi, Bruce Spinowitz, David Packham, Simon D Roger, Alex Yang, Edgar Lerma, Bhupinder Singh. Effect of sodium zirconium cyclosilicate on potassium lowering for 28 days among outpatients with hyperkalemia: the HARMONIZE randomized clinical trial. JAMA. 2014;312(21):2223-33. <a href="https://pubmed.ncbi.nlm.nih.gov/25402495/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1001/jama.2014.15688" target="_blank" rel="noopener noreferrer">DOI 10.1001/jama.2014.15688</a> · <a href="https://jamanetwork.com/article.aspx?doi=10.1001/jama.2014.15688" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>W Frank Peacock, Zubaid Rafique, Konstantin Vishnevskiy, Edward Michelson, Elena Vishneva, Tatiana Zvereva, Rajaa Nahra, Dao Li, Joseph Miller. Emergency Potassium Normalization Treatment Including Sodium Zirconium Cyclosilicate: A Phase II, Randomized, Double-blind, Placebo-controlled Study (ENERGIZE). Acad Emerg Med. 2020;27(6):475-486. <a href="https://pubmed.ncbi.nlm.nih.gov/32149451/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1111/acem.13954" target="_blank" rel="noopener noreferrer">DOI 10.1111/acem.13954</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/acem.13954" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'cyklokremicitan-sodno-zirkonicity-akutna-hyperkaliemia-japonsko',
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
