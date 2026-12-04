<?php
/**
 * add_TEMPLATE_article.php
 * ════════════════════════════════════════════════════════════════════════════
 * ŠABLÓNA pre vkladanie nového článku.
 * Postup:
 *   1. Skopíruj tento súbor ako  add_<slug>_article.php
 *   2. Vyplň všetky sekcie označené  ← VYPLNIŤ
 *   3. git add + git commit  →  deploy hook automaticky nahrá súbor na server
 *   4. Spusti cez SSH:
 *      ssh -i "$HOME/.ssh/nefro_deploy" -p 26650 \
 *          uid58858@shell.r1.websupport.sk \
 *          "php /data/8/6/868f981d-e598-4e71-b7f5-246f2e180cef/polascin.net/sub/nefro/add_<slug>_article.php"
 * ════════════════════════════════════════════════════════════════════════════
 *
 * PRAVIDLÁ PRE OBSAH:
 *   • title    – čistý text, bez HTML; zobrazí sa ako <h1> na stránke článku
 *   • slug     – len [a-z0-9-], max 80 znakov; musí byť unikátny v DB
 *                Diakritika → ASCII: á→a, č→c, š→s, ž→z, ľ→l, ô→o, ú→u …
 *   • excerpt  – 1–2 vety (max ~300 znakov), čistý text; zobrazuje sa v zozname
 *   • content  – HTML; NESMIE začínať <h2> zhodným s titulom (duplikát)
 *                Nadpisy sekcií → <h2>…</h2>
 *                Zoznam        → <ul>/<ol> + <li>
 *                Tučné         → <strong>, kurzíva → <em>
 *                Externé linky → <a href="…" target="_blank" rel="noopener noreferrer">
 *                Tabuľka       → <th scope="col"> v <thead>, <th scope="row">
 *                                v <tbody>; CELÚ <table> obaľ do
 *                                <div class="table-responsive" role="region"
 *                                     aria-label="…" tabindex="0">
 *                                (bez wrapperu široká tabuľka rozbije mobil)
 *                Záver (zdroj) → <hr><p><em>Zdroj: …</em></p>
 *   • is_top   – 0 = bežný článok, 1 = odporúčaný (zobrazí sa vo featured sekcii)
 *   • author   – autor projektu (predvolene 'MUDr. Ľubomír Polaščín').
 *
 *   ⚠ PÔVODNÍ AUTORI ZDROJA (widget „Zúčastnení autori“ + filter ?autor=):
 *      Pole `author` je VŽDY len autor projektu, preto sa pôvodní autori
 *      zdrojového článku k autorom NEpridajú automaticky. Ak je článok
 *      slovenským spracovaním KONKRÉTNEHO zdrojového článku, doplň jeho
 *      pôvodných autorov do  source_authors.php  (mapa slug → [mená]) — tá je
 *      autoritatívna a zobrazí ich vo widgete aj vo filtri.
 *      • Mená zháňaj len z otvorených bibliografických API (Crossref/PubMed/
 *        eutils) alebo verejných tlačových správ — NIE obchádzaním paywallu.
 *      • Notácia „Meno Priezvisko“ (kvôli agregácii naprieč článkami).
 *      • Bez mapy funguje len obmedzený fallback: prvý autor z „Zdroj:“ v obsahu
 *        (značka musí byť presne „Zdroj:“, nie zoznam „Zdroje“).
 */

// Ochrana – len admin alebo CLI
if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

// ── Dáta článku ───────────────────────────────────────────────────────────────

$articles = [];

$articles[] = [
    'title'        => 'Pleuroperitoneálny únik a návrat k peritoneálnej dialýze',
    'slug'         => 'pleuroperitonealny-unik-peritonealna-dialyza',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'V severoamerickom registri prešlo po pleuroperitoneálnom úniku 68 % pacientov natrvalo na hemodialýzu bez pokusu o zákrok. Register zachytil aj návraty k peritoneálnej dialýze po zákroku.',
    'content'      => <<<'HTML'
<p>V severoamerickom registri sa pleuroperitoneálny únik zistil u 47 z 2 300 dospelých, ktorí začali peritoneálnu dialýzu. Väčšina pacientov s únikom prešla natrvalo na hemodialýzu bez pokusu o zákrok. Z údajov registra sa nedá určiť, koľkým pacientom by zákrok umožnil pokračovať v peritoneálnej dialýze. <sup><a href="#zdroj-1">[1]</a></sup></p>
<figure>
<img src="img/pleuroperitonealny-unik-peritonealna-dialyza.png" alt="Tenký prúd tyrkysovej tekutiny prechádza otvorom v zakrivenej priehľadnej vrstve a symbolizuje únik dialyzátu." width="1600" height="1000">
<figcaption>Ilustračná scéna. Prúd tekutiny prechádzajúci otvorom v priesvitnej vrstve znázorňuje únik dialyzátu do pleurálnej dutiny.</figcaption>
</figure>
<h2>Výskyt a diagnostika</h2>
<p>Li a spoluautori analyzovali údaje z prospektívneho registra katétrov pre peritoneálnu dialýzu v Kanade a Spojených štátoch amerických. Do kohorty zaradili dospelých, ktorí začali peritoneálnu dialýzu od novembra 2015 do decembra 2022. Porovnali charakteristiky pacientov s únikom a bez úniku a opísali diagnostické a liečebné postupy použité v praxi. <sup><a href="#zdroj-1">[1]</a></sup></p>
<p>Pleuroperitoneálny únik zaznamenali približne u 2 % pacientov pri mediáne sledovania 12,9 mesiaca. Medián času od začiatku peritoneálnej dialýzy do prejavu úniku bol 6,9 mesiaca. U 89 % pacientov s únikom bol pleurálny výpotok pravostranný. Približne štvrtinu prípadov diagnostikovali na základe samotnej anamnézy. Pre peritoneografiu počítačovou tomografiou autori uviedli citlivosť približne 61 %. Abstrakt pri tomto odhade neuvádza počet vyšetrených, referenčný štandard ani interval spoľahlivosti. <sup><a href="#zdroj-1">[1]</a></sup></p>
<h2>Návrat k peritoneálnej dialýze</h2>
<p>Po stanovení diagnózy prešlo 68 % pacientov natrvalo na hemodialýzu bez pokusu o intervenčnú liečbu. Podľa autorov sa všetci pacienti, ktorí podstúpili pleurodézu alebo videoasistovaný torakoskopický zákrok, vrátili k peritoneálnej dialýze. Abstrakt neuvádza počty pacientov podľa výkonu ani to, ako dlho potom pokračovali v peritoneálnej dialýze. <sup><a href="#zdroj-1">[1]</a></sup></p>
<h2>Dôsledky pre prax</h2>
<p>Podľa odporúčania Medzinárodnej spoločnosti pre peritoneálnu dialýzu býva dýchavica častým prvým prejavom úniku dialyzátu do pleurálnej dutiny. Na únik môže upozorniť aj pleuritická bolesť alebo pokles ultrafiltrácie. Pri podozrení pomáha vyšetrenie pleurálnej tekutiny získanej torakocentézou. Odporúčanie opisuje nízku koncentráciu bielkovín a vysokú koncentráciu glukózy. Medzi možnosti potvrdenia patria aj kontrastná peritoneografia počítačovou tomografiou a peritoneálna scintigrafia. <sup><a href="#zdroj-2">[2]</a></sup></p>
<p>Ak chce pacient pokračovať v peritoneálnej dialýze, pri rozhovore o ďalšom postupe možno zvážiť aj zákrok a jeho dostupnosť na danom pracovisku. Zákrok mohli podstúpiť prednostne pacienti s vyššou šancou na úspech. Abstrakt neumožňuje overiť kritériá výberu, rozdiely medzi pracoviskami ani výsledky systematického porovnania s konzervatívnym postupom. Z registra preto nemožno odvodiť poradie výkonov ani očakávaný prínos zákroku pre konkrétneho pacienta. <sup><a href="#zdroj-1">[1]</a></sup></p>
<h2>Zdroje</h2>
<ol>
<li id="zdroj-1"><small><em>Vincent Li, Matthew J Oliver, Massimo Nardone, Jiayi Bian, Alix Clarke, Robert R Quinn. The diagnosis, management, and outcomes of pleuroperitoneal leaks: Data from the North American PD Catheter Registry. Peritoneal Dialysis International. Publikované online 1. decembra 2026, číslo článku 08968608261512460. <a href="https://doi.org/10.1177/08968608261512460" target="_blank" rel="noopener noreferrer">DOI 10.1177/08968608261512460</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43116521/" target="_blank" rel="noopener noreferrer">PMID 43116521</a> · <a href="https://journals.sagepub.com/doi/10.1177/08968608261512460" target="_blank" rel="noopener noreferrer">Sage</a>.</em></small></li>
<li id="zdroj-2"><small><em>John H. Crabtree, Badri M. Shrestha, Kai-Ming Chow, Ana E. Figueiredo, Johan V. Povlsen, Martin Wilkie, Ahmed Abdel-Aal, Brett Cullis, Bak-Leong Goh, Victoria R. Briggs, Edwina A. Brown, Frank J.M.F. Dor. Creating and Maintaining Optimal Peritoneal Dialysis Access in the Adult Patient: 2019 Update. Peritoneal Dialysis International. 2019, 39(5), 414 až 436. <a href="https://doi.org/10.3747/pdi.2018.00232" target="_blank" rel="noopener noreferrer">DOI 10.3747/pdi.2018.00232</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31028108/" target="_blank" rel="noopener noreferrer">PMID 31028108</a> · <a href="https://journals.sagepub.com/doi/full/10.3747/pdi.2018.00232" target="_blank" rel="noopener noreferrer">Sage</a>.</em></small></li>
</ol>

HTML,
];

// ── Vkladanie do databázy ──────────────────────────────────────────────────────

// POZOR: každý vložený článok zaradí samostatné avízo pre KAŽDÉHO odberateľa.
// Pri dávke N článkov to znamená N × počet odberateľov e-mailov naraz
// (2026-09-09: 12 článkov = 144 e-mailov). Preto je predvolená hodnota `false`.
// Na `true` prepni vedome — pri jednom článku, ktorý má ísť do newslettera.
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_pleuroperitonealny-unik-peritonealna-dialyza_article',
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
