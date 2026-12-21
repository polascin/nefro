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
    'title'        => 'Mení sa riziko peritonitídy pri peritoneálnej dialýze s ročným obdobím?',
    'slug'         => 'sezonnost-peritonitidy-peritonealna-dialyza',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),
    'is_top'       => 0,
    'excerpt'      => 'Systematický prehľad ôsmich retrospektívnych štúdií našiel v zime len malý a nepresný pokles výskytu peritonitídy. Istota dôkazov je veľmi nízka a plošné sezónne opatrenia nepodporuje.',
    'content'      => <<<'HTML'
<p>Na niektorých pracoviskách sa traduje, že peritonitída pri peritoneálnej dialýze pribúda v lete, keď je teplo, ľudia sa potia a pri výmene vaku hrozí viac kontaminácie. Iní pozorujú vlny skôr v inom ročnom období. Greta Ghizzardi a spoluautori preto v systematickom prehľade a viacúrovňovej metaanalýze zhrnuli všetky dostupné údaje o tom, či sa výskyt peritonitídy mení s ročným obdobím a s teplotou vzduchu. [1]</p>
<p>Výsledok je skôr upokojujúci. Celkový výskyt peritonitídy sa medzi ročnými obdobiami líšil len málo a nepresne, s mierne nižšími hodnotami v zime. Autori hodnotia istotu dôkazov ako veľmi nízku a plošné sezónne preventívne opatrenia nepodporujú. [1]</p>
<figure><a href="img/sezonnost-peritonitidy-peritonealna-dialyza.webp" rel="noopener noreferrer" target="_blank"><img src="img/sezonnost-peritonitidy-peritonealna-dialyza.webp" alt="Polopriesvitná brušná dutina so zavedeným stočeným katétrom na peritoneálnu dialýzu, za ňou kruh svetla v chladných a teplých odtieňoch ako symbol ročných období." width="1600" height="1000" loading="lazy" decoding="async"></a><figcaption>Ilustračná, poloschematická scéna peritoneálnej dutiny s katétrom a kruhom farieb ročných období. Nejde o zobrazenie konkrétneho pacienta ani pomôcky.</figcaption></figure>
<h2>Ako prehľad vznikol</h2>
<p>Autori prehľadali databázy PubMed, CENTRAL, Scopus, CINAHL a ScienceDirect do apríla 2026. Zaradili osem retrospektívnych štúdií s 32 pozorovaniami za jednotlivé ročné obdobia. Počty epizód a čas sledovania prepočítali priamo z pôvodných publikácií a teplotu zjednotili podľa reanalýzy klimatických údajov ERA5. Absolútne miery výskytu zlúčili v modeli s náhodnými efektmi s konzervatívnou metódou odhadu neistoty (modifikovaná metóda Hartunga, Knappa, Sidika a Jonkmana) a s predikčnými intervalmi. Pomery výskytu medzi ročnými obdobiami a vzťah k teplote počítali v rámci jednotlivých štúdií. [1]</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Súhrnný výskyt peritonitídy podľa ročného obdobia" tabindex="0">
<table>
<thead><tr><th scope="col">Ročné obdobie</th><th scope="col">Epizódy na pacienta a rok</th></tr></thead>
<tbody>
<tr><th scope="row">Jar</th><td>0,44</td></tr>
<tr><th scope="row">Leto</th><td>0,44</td></tr>
<tr><th scope="row">Jeseň</th><td>0,45</td></tr>
<tr><th scope="row">Zima</th><td>0,39</td></tr>
</tbody>
</table>
</div>
<p>Súhrnné hodnoty pochádzajú zo siedmich štúdií, ktoré uvádzali čas sledovania. Heterogenita medzi nimi bola veľmi vysoká (I² najmenej 98 %) a predikčné intervaly siahali od 0,05 do 2,9 epizódy na pacienta a rok. Rozdiel medzi pracoviskami bol teda omnoho väčší než rozdiel medzi ročnými obdobiami. [1]</p>
<p>V rámci jednotlivých štúdií bol výskyt v ostatných ročných obdobiach o 10 až 14 % vyšší než v zime. Pre leto oproti zime vyšiel pomer výskytu 1,14 (95 % interval spoľahlivosti 1,02 až 1,28), globálny test rozdielu medzi všetkými štyrmi obdobiami však štatisticky významný nebol (p = 0,12). Na každých 5 °C vyššej priemernej teploty ročného obdobia stúpol výskyt o 5 % (pomer 1,05; 95 % interval spoľahlivosti 0,98 až 1,11), čo tiež nie je štatisticky významné. Teplota a ročné obdobie boli navyše takmer zameniteľné, a ich účinky sa preto nedajú oddeliť. [1]</p>
<p>Zaujímavejší signál sa týka pôvodcov. Šesť zo siedmich štúdií, ktoré uvádzali údaje podľa mikroorganizmov, opísalo sezónne kolísanie gramnegatívnej peritonitídy. Autori z toho usudzujú, že sezónnosť konkrétnych pôvodcov môže byť dôležitejšia než sezónnosť celkového výskytu. [1]</p>
<h2>Ako výsledky čítať</h2>
<p>Jediný štatisticky významný odhad, leto oproti zime, je na hranici a pochádza z mnohých súčasných porovnaní. Pri globálnom p = 0,12 a veľmi nízkej istote dôkazov ho nemožno brať ako dôkaz letného nárastu. Rovnako nie je dôkazom, že ročné obdobie nehrá žiadnu rolu. Osem retrospektívnych štúdií z rôznych podnebí a s rôznou kvalitou záznamov na túto otázku jednoducho nestačí.</p>
<p>Pre porovnanie: odporúčanie Medzinárodnej spoločnosti pre peritoneálnu dialýzu (ISPD) z roku 2022 stanovuje cieľ celkového výskytu peritonitídy najviac 0,40 epizódy na rok rizika a podiel pacientov bez peritonitídy viac ako 80 % za rok. Odporúčanie sa venuje aj ovplyvniteľným rizikovým faktorom, ako sú domáce zvieratá, hypokaliémia a liečba antagonistami H2 receptorov, a opätovnému preškoleniu pacientov. [2] Rozdiely medzi pracoviskami a tieto faktory majú podľa súčasných údajov pre výskyt peritonitídy väčší význam než kalendár.</p>
<h2>Čo z toho vyplýva pre prax</h2>
<p>Nasledujúce body sú redakčná interpretácia v súlade so závermi autorov. Nemá zmysel zavádzať plošné sezónne opatrenia, napríklad letné preškolenie všetkých pacientov len preto, že je leto. Rozumné je sledovať vlastné údaje: ak centrum eviduje peritonitídy podľa dátumu a pôvodcu, za niekoľko rokov uvidí, či má sezónny vzorec, najmä pri gramnegatívnych infekciách. Ak ho má, cielený zásah je oprávnený. Autori označujú lokálne sezónne sledovanie za rozumné. [1]</p>
<p>Pre pacienta to znamená, že pravidlá aseptickej výmeny a starostlivosti o ústie katétra platia celý rok rovnako a nemá ich v zime uvoľňovať.</p>
<h2>Limity</h2>
<ul>
<li>Všetky zaradené štúdie boli retrospektívne, s rôznymi definíciami peritonitídy a rôznou úplnosťou záznamov.</li>
<li>Heterogenita bola extrémne vysoká a predikčné intervaly veľmi široké.</li>
<li>Teplota a ročné obdobie sú takmer zameniteľné. Iné sezónne faktory, ako vlhkosť, sviatky, cestovanie či zmeny stravy, nebolo možné oddeliť.</li>
<li>Údaje o pôvodcoch sa nedali kvantitatívne zlúčiť; signál pri gramnegatívnej peritonitíde je opisný.</li>
<li>Plný text prehľadu sme nemali k dispozícii; údaje pochádzajú zo štruktúrovaného abstraktu.</li>
</ul>
<hr>
<p><em>Článok je určený zdravotníckym pracovníkom. Nenahrádza miestne protokoly prevencie a liečby peritonitídy.</em></p>
<h2>Literatúra</h2>
<p><small><em>1. Greta Ghizzardi, Arianna Magon, Linda Saccomani, Filippo Mangione, Pier Mario Perrone, Silvana Castaldi, Silvia Belloni, Gianluca Conte, Cristina Arrigoni, Rosario Caruso. Seasonality and peritoneal dialysis-associated peritonitis: a systematic review and multilevel meta-analysis. Journal of Nephrology. 2026, online 15. 12. 2026. <a href="https://doi.org/10.1093/joneph/aajag307" target="_blank" rel="noopener noreferrer">DOI 10.1093/joneph/aajag307</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/43190328/" target="_blank" rel="noopener noreferrer">PubMed 43190328</a>.</em></small></p>
<p><small><em>2. Philip Kam-Tao Li, Kai Ming Chow, Yeoungjee Cho, Stanley Fan, Ana E. Figueiredo, Tess Harris, Talerngsak Kanjanabuch, Yong-Lim Kim, Magdalena Madero, Jolanta Malyszko, Rajnish Mehrotra, Ikechi G. Okpechi, Jeff Perl, Beth Piraino, Naomi Runnegar, Isaac Teitelbaum, Jennifer Ka-Wah Wong, Xueqing Yu, David W. Johnson. ISPD peritonitis guideline recommendations: 2022 update on prevention and treatment. Peritoneal Dialysis International. 2022, 42(2), 110-153. <a href="https://doi.org/10.1177/08968608221080586" target="_blank" rel="noopener noreferrer">DOI 10.1177/08968608221080586</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/35264029/" target="_blank" rel="noopener noreferrer">PubMed 35264029</a>, <a href="https://journals.sagepub.com/doi/10.1177/08968608221080586" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<h3>Poznámka k dôkazom</h3>
<p><small><em>Všetky čísla z prehľadu [1] sú zo štruktúrovaného abstraktu v PubMed; plný text na stránke vydavateľa nebol prístupný. Ciele a rizikové faktory podľa ISPD [2] sú overené podľa abstraktu odporúčania v PubMed. Časť „Čo z toho vyplýva pre prax“ je redakčná interpretácia.</em></small></p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=kultivacne-negativna-peritonitida-pd-lyza-vodou-16s-rrna">Kultivačne negatívna peritonitída pri PD: lýza výpustku vodou a sekvenovanie 16S rRNA</a></li>
<li><a href="article.php?slug=taurolidin-relapsujuca-peritonitida-peritonealna-dialyza">Adjuvantný taurolidín pri relapsujúcej peritonitíde na peritoneálnej dialýze</a></li>
<li><a href="article.php?slug=minuta-nefro-zvierata-pri-peritonealnej-dialyze">Pes alebo mačka doma pri peritoneálnej dialýze</a></li>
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
    'log_prefix' => 'add_sezonnost-peritonitidy-peritonealna-dialyza_article',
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
