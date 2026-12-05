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
    'title'        => 'Ako sa štúdie o dlhodobej dialýze dostávajú do klinických odporúčaní',
    'slug'         => 'dialyzacne-studie-v-klinickych-odporucaniach',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Vo vybraných nefrologických odporúčaniach sa využilo 24 z 270 randomizovaných skúšaní u dospelých na dlhodobej dialýze. Systematický prehľad skúmal, ktoré vlastnosti skúšaní súviseli s ich využitím.',
    'content'      => <<<'HTML'
<p>Z 270 randomizovaných kontrolovaných štúdií u dospelých na dlhodobej dialýze sa pri tvorbe vybraných nefrologických odporúčaní využilo 24 (8,9 %). Systematický prehľad Katherine L Hullovej a spoluautorov sledoval využitie dôkazov pri tvorbe odporúčaní. Prínos ostatných štúdií pre klinickú prax nehodnotil.</p>
<figure>
<img src="img/dialyzacne-studie-v-klinickych-odporucaniach.png" alt="Vrstvy listov papiera sa zbiehajú k jednému zväzku a znázorňujú výber štúdií do klinických odporúčaní." width="1600" height="1000">
<figcaption>Listy zbiehajúce sa do zväzku znázorňujú výber výskumných prác, o ktoré sa opierajú klinické odporúčania.</figcaption>
</figure>
<h2>Ktoré štúdie a odporúčania autori porovnali</h2>
<p>Autori zaradili randomizované kontrolované štúdie publikované od 1. januára 2015 do 31. decembra 2018. Účastníkmi boli dospelí liečení najmenej tri mesiace hemodialýzou alebo peritoneálnou dialýzou. Štúdie skúmali napríklad zmeny dialyzačnej liečby, lieky, chirurgické výkony či úpravy životosprávy. Medzi prípustné komparátory patrili obvyklá starostlivosť, placebo aj iná aktívna liečba.</p>
<p>Prehľad zahŕňal odporúčania vydané alebo aktualizované od januára 2019 do 1. júla 2024. Autori hodnotili dokumenty britského National Institute for Health and Care Excellence, UK Kidney Association, iniciatív Kidney Disease: Improving Global Outcomes a Kidney Disease Outcomes Quality Initiative, Ázijsko-pacifickej nefrologickej spoločnosti a Medzinárodnej spoločnosti pre peritoneálnu dialýzu.</p>
<h2>Ktoré výsledky sa využili</h2>
<p>K 270 skúšaniam patrilo 307 publikovaných správ. Pri tvorbe odporúčaní sa využilo 26 z nich (8,5 %). Správy pochádzali z 24 skúšaní. Jedno skúšanie mohlo mať viac publikovaných výstupov, preto sa podiel využitých správ počíta osobitne.</p>
<p>Dve z 24 využitých skúšaní zahŕňali výlučne pacientov na peritoneálnej dialýze. V troch ďalších boli zastúpené obe dialyzačné metódy. Tieto počty opisujú zloženie skupiny využitých skúšaní. V žiadnom zo zaradených skúšaní autori nenašli vyhlásenie o zapojení pacientov do prípravy alebo vedenia skúšania. Skutočná miera ich zapojenia zostáva nejasná.</p>
<h2>Čo ukázali regresné modely</h2>
<p>V prieskumnom modeli na úrovni skúšaní sa s využitím v odporúčaniach spájalo zameranie na účinnosť v bežnej klinickej praxi a sídlo hlavného zadávateľa v Severnej Amerike. Intervaly spoľahlivosti boli široké. Úplné údaje pre tento model malo 166 z 270 skúšaní. V samostatnom modeli na úrovni publikovaných správ bol pomer šancí využitia správy na každý ďalší rok sledovania 1,6 (95 % interval spoľahlivosti 1,1 až 2,2).</p>
<p>O zaradení po prečítaní plného textu a o extrakcii údajov rozhodoval jeden hodnotiteľ. Autori vyslovili hypotézu, že využitie dôkazov môže ovplyvňovať aj kvalita plánovania skúšaní a spôsob opisu ich metód. Modely ukázali súvislosti. Dôvody rozhodnutí jednotlivých odborných skupín zostávajú otvorené.</p>
<h2>Zdroj</h2>
<p><small><em>Katherine L Hull, Sherna Adenwalla, Victoria Cluley, Laura Gray, Matthew P M Graham-Brown, Daniel S March, Rahma Said, James O Burton. The translation of interventional study findings for adults requiring maintenance dialysis into clinical practice guidelines: a systematic review. Journal of Nephrology. 2026, 39(9), s. 1785 až 1799. <a href="https://doi.org/10.1093/joneph/aajag093" target="_blank" rel="noopener noreferrer">DOI 10.1093/joneph/aajag093</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/43137049/" target="_blank" rel="noopener noreferrer">PMID 43137049</a>, <a href="https://academic.oup.com/joneph/article/39/9/1785/9190652" target="_blank" rel="noopener noreferrer">Oxford Academic</a>.</em></small></p>
<h2>Zistenia odbornej kontroly</h2>
<ul>
<li>Pôvodné zistenie: Pri nezávislej kontrole návrhu sa nepodarilo overiť 95 % interval spoľahlivosti 1,1 až 2,2 pre pomer šancí využitia správy na ďalší rok sledovania ani počet 166 skúšaní s úplnými údajmi pre regresný model. Abstrakt potvrdzuje bodový odhad 1,6, tieto údaje však neuvádza. Plný text na Oxford Academic vrátil HTTP 403. Pri opakovanej kontrole sa počet 166 skúšaní potvrdil vo verejne indexovanej tabuľke 4 a interval 1,1 až 2,2 v tabuľke 5 vydavateľa.</li>
<li>V diskusii pôvodnej práce sa uvádza obdobie od roku 2015 do roku 2019. Článok používa presné obdobie uvedené v abstrakte a v kritériách zaradenia, od 1. januára 2015 do 31. decembra 2018.</li>
<li>V návrhu sa uvádzali dve skúšania zamerané na peritoneálnu dialýzu. Tabuľka 1 spresňuje, že išlo o dve skúšania výlučne s peritoneálnou dialýzou a ďalšie tri využité skúšania zahŕňali obe dialyzačné metódy.</li>
<li>Priama požiadavka na HTML a PDF vydavateľa skončila na ochrane proti automatizovanému prístupu (HTTP 403). Europe PMC uvádza, že plný text vyžaduje predplatné. Metodické podrobnosti a regresné údaje použité v článku boli dostupné vo verejne indexovaných častiach stránky vydavateľa. Doplnkové súbory vrátane zoznamu hodnotených odporúčaní v tabuľke S4 a podrobnej prieskumnej analýzy v tabuľke S8 sa samostatne neoverili.</li>
<li>Verejná stránka PubMed vrátila ochranu proti automatizovanému prístupu (HTTP 203). Bibliografické údaje a úplný abstrakt sa overili v zázname PubMed cez EFetch.</li>
</ul>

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
    'log_prefix' => 'add_dialyzacne-studie-v-klinickych-odporucaniach_article',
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
