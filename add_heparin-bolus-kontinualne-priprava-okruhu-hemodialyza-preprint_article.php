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
    'title'        => 'Bolus alebo kontinuálny heparín a príprava okruhu pri hemodialýze: čo ukazuje nový preprint',
    'slug'         => 'heparin-bolus-kontinualne-priprava-okruhu-hemodialyza-preprint',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Nerecenzovaný preprint s 240 pacientmi nezistil rozdiel v spKt/V ani zrážaní medzi bolusovým a kontinuálnym heparínom. Zrážanie stupňa 2 alebo 3 však malo 69,2 % pacientov.',
    'content'      => <<<'HTML'
<p><strong>Ide o nerecenzovaný preprint.</strong> Prospektívna nerandomizovaná štúdia z jedného iránskeho dialyzačného centra porovnávala štyri postupy bežnej praxe: bolusové alebo kontinuálne podanie nefrakcionovaného heparínu a oddelenú alebo súbežnú prípravu mimotelového okruhu. U 240 pacientov počas troch procedúr sa adekvátnosť dialýzy ani viditeľné zrážanie v okruhu medzi postupmi významne nelíšili. Rozdiel v spKt/V medzi bolusom a kontinuálnym podaním bol +0,03 (95 % interval spoľahlivosti −0,03 až +0,09).</p>
<p>Za pozornosť stojí iný údaj: klinicky významné zrážanie stupňa 2 alebo 3 malo aspoň raz počas troch procedúr 166 z 240 pacientov (69,2 %), bez ohľadu na postup. Štúdia neposkytuje dôkaz rovnocennosti režimov a podľa samotných autorov nedovoľuje odporúčať zmenu praxe. Pripomína však, že antikoagulácia pri hemodialýze je oblasť, kde sa veľa rozhoduje podľa zvyku a miestnych protokolov.</p>
<figure>
<img src="img/heparin-bolus-kontinualne-priprava-okruhu-hemodialyza-preprint.png" alt="Ilustračná scéna priesvitného dialyzátora a hadičiek mimotelového okruhu s jemnými stopami zrazenín v dutých vláknach." width="1600" height="1000">
<figcaption>
Ilustračná poloschematická scéna mimotelového okruhu hemodialýzy. Nejde o snímku konkrétneho okruhu ani výrobku.
</figcaption>
</figure>
<h2>Prečo na tejto otázke záleží</h2>
<p>Zrážanie v mimotelovom okruhu znižuje účinnú plochu dialyzátora, môže znížiť dodanú dávku dialýzy, spôsobuje straty krvi pri výmene okruhu a zvyšuje záťaž sestier. Nefrakcionovaný heparín je v mnohých strediskách štandardom, no spôsob jeho podania sa líši: úvodný bolus s kontinuálnou infúziou, ktorá sa ukončí pred koncom procedúry, alebo jeden či viac plánovaných bolusov bez infúzie. Odporúčania s vysokou mierou dôkazov pre konkrétny režim chýbajú a prehľady opakovane upozorňujú na nedostatok porovnávacích štúdií. [1, 2]</p>
<p>Príprava okruhu, teda preplachovanie dialyzátora a hadičiek roztokom pred napojením pacienta, sa tiež robí rôzne. Súbežná príprava krvnej a dialyzačnej časti môže skrátiť čas a zjednodušiť prácu. Ak by zvyšovala zrážanie alebo zhoršovala adekvátnosť, bola by to dôležitá informácia pre ošetrovateľskú prax.</p>
<h2>Ako bola štúdia navrhnutá</h2>
<p>Autori zo Shahid Beheshti University of Medical Sciences v Teheráne zaradili 240 z 268 skríningovaných dospelých na udržiavacej hemodialýze. Postup sa neprideľoval náhodne. Každá z 20 pevných dialyzačných zmien dostala jeden zo štyroch postupov kombinujúcich spôsob prípravy okruhu (oddelená alebo súbežná) a podanie heparínu (kontinuálne alebo bolusové), po päť zmien a 60 pacientov na postup. Každého pacienta sledovali počas troch po sebe idúcich procedúr, spolu 720 procedúr. Štúdia bola otvorená a používali sa nízkoprietokové polysulfónové dialyzátory. [1]</p>
<p>Spoločnými primárnymi ukazovateľmi boli spKt/V v strede týždňa a najhorší stupeň viditeľného zrážania v okruhu počas troch procedúr. Celková dávka heparínu bola v skupinách podobná, priemerne okolo 4 650 IU na procedúru, teda približne 65 IU/kg. Koagulačné testy, napríklad aktivovaný čas zrážania, aPTT alebo anti-Xa aktivita, sa nemerali. [1]</p>
<h2>Výsledky</h2>
<p>Priemerné spKt/V bolo vo všetkých skupinách nad 1,2, od 1,30 do 1,34. Hodnotu pod 1,2 však malo 76 z 240 pacientov (31,7 %). Rozdiel medzi bolusom a kontinuálnym podaním bol +0,03 (−0,03 až +0,09) a medzi súbežnou a oddelenou prípravou −0,01 (−0,07 až +0,05). [1]</p>
<p>Najhorší stupeň zrážania bol stupeň 1 u 74 pacientov (30,8 %), stupeň 2 u 140 (58,3 %) a stupeň 3 u 26 (10,8 %). Zrážanie stupňa 2 alebo 3 sa vyskytlo u 67,5 % pacientov s bolusom a 70,8 % s kontinuálnym podaním (pomer šancí 0,86; 0,49 až 1,48) a u 70,0 % pri súbežnej a 68,3 % pri oddelenej príprave (1,08; 0,63 až 1,87). Žiadna procedúra sa pre zrážanie neukončila predčasne a nevyskytlo sa závažné krvácanie. Predĺžené krvácanie z miesta vpichu nad 20 minút malo 2 zo 120 pacientov s kontinuálnou infúziou a 3 zo 120 s bolusom. [1]</p>
<h2>Ako výsledky čítať</h2>
<p>Neprítomnosť štatisticky významného rozdielu neznamená, že postupy sú rovnocenné. Štúdia nemala vopred stanovenú hranicu neinferiority v tomto zmysle a intervaly spoľahlivosti pri zrážaní sú široké: zahŕňajú zníženie aj zvýšenie šancí o desiatky percent. Pri spKt/V je interval užší, čo naznačuje, že veľký rozdiel v dodanej dávke je pri krátkodobom sledovaní nepravdepodobný. [1]</p>
<p>Pridelenie podľa zmeny je prakticky pochopiteľné, pretože postup ovplyvňuje prácu celého tímu. Znamená však, že skupiny sa mohli líšiť aj sestrami, časom dňa či skladbou pacientov. Pri 20 zmenách nie je možné tieto rozdiely spoľahlivo vyrovnať. Vizuálne hodnotenie zrážania v otvorenej štúdii je navyše subjektívne. [1]</p>
<p>Pri čítaní tabuľky východiskových charakteristík je nápadné, že suchá hmotnosť je vo všetkých štyroch skupinách uvedená ako 72,0 kg so smerodajnou odchýlkou 12,0 kg a predpísaná dĺžka procedúry ako 3,9 hodiny so smerodajnou odchýlkou 0,3. Takáto zhoda v nezávislých skupinách po 60 pacientoch je neobvyklá. Môže ísť o zaokrúhlenie alebo chybu pri spracovaní tabuľky, preprint to však nevysvetľuje. Je to ďalší dôvod čakať na recenzovanú verziu.</p>
<p>Vysoký podiel zrážania stupňa 2 a 3 aj spKt/V pod 1,2 u takmer tretiny pacientov treba vnímať v kontexte: nízkoprietokové dialyzátory, priemerná rýchlosť prietoku krvi okolo 295 ml/min a viac ako polovica pacientov s centrálnym venóznym katétrom. Odporúčania KDOQI pre adekvátnosť hemodialýzy z roku 2015 uvádzajú pri dialýze trikrát týždenne cieľové spKt/V 1,4 a minimálne 1,2 na procedúru. Na dosiahnutie cieľa majú pravdepodobne väčší vplyv čas, prietok krvi a funkcia prístupu než spôsob podania heparínu. [1, 3]</p>
<h2>Čo z toho vyplýva pre prax</h2>
<p>Preprint nemení postup v slovenských dialyzačných strediskách. Podporuje skôr to, aby stredisko poznalo vlastné údaje: ako často dochádza k zrážaniu v okruhu, aké je dodané spKt/V a ako sa líši podľa typu prístupu. Pri opakovanom zrážaní u konkrétneho pacienta má zmysel individuálne posúdiť dávku a spôsob podania heparínu, prietok krvi, funkciu prístupu a hematokrit, prípadne iné spôsoby antikoagulácie. Pri vysokom riziku krvácania platia individuálne postupy, na ktoré táto štúdia odpoveď nedáva. [2]</p>
<h2>Limity</h2>
<ul>
<li>Nerecenzovaný preprint. Výsledky sa môžu v recenzovanej verzii zmeniť.</li>
<li>Nerandomizované pridelenie podľa zmeny, otvorený dizajn, jedno centrum.</li>
<li>Sledovanie len troch procedúr na pacienta, bez dlhodobej bezpečnosti.</li>
<li>Bez koagulačných testov, zrážanie hodnotené vizuálne.</li>
<li>Nízkoprietokové dialyzátory, výsledky sa nedajú preniesť na vysokoprietokovú hemodialýzu ani hemodiafiltráciu.</li>
<li>Nápadne rovnaké hodnoty niektorých východiskových charakteristík v tabuľke 1.</li>
</ul>
<h2>Záver</h2>
<p>V nerecenzovanom preprinte sa bolusové a kontinuálne podanie heparínu ani súbežná a oddelená príprava okruhu významne nelíšili v dodanom spKt/V ani vo viditeľnom zrážaní. Klinicky významné zrážanie sa však vyskytlo u 69,2 % pacientov. Štúdia nepreukazuje rovnocennosť režimov a nemá meniť prax. Ukazuje, že antikoagulácia pri hemodialýze potrebuje kvalitné porovnávacie štúdie.</p>
<hr>
<p><em>Článok je určený zdravotníckym pracovníkom. Nenahrádza individuálne posúdenie pacienta.</em></p>
<h2>Zdroje</h2>
<ol>
<li><small><em>Amene Rastegarpour, Fateme Monjazebi, Fariba Borhani, Malihe Nasiri, Vahid Zamanzadeh. Prospective comparison of heparin delivery strategies and circuit-priming protocols for dialysis adequacy and circuit clotting in maintenance hemodialysis. Research Square (preprint, nerecenzovaný). Verzia 1 zo 15. decembra 2026. <a href="https://doi.org/10.21203/rs.3.rs-10940239/v1" target="_blank" rel="noopener noreferrer">DOI 10.21203/rs.3.rs-10940239/v1</a> · <a href="https://www.researchsquare.com/article/rs-10940239/v1" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Andrew Davenport. What are the anticoagulation options for intermittent hemodialysis?. Nature Reviews Nephrology. 2011, 7(9), 499-508. <a href="https://doi.org/10.1038/nrneph.2011.88" target="_blank" rel="noopener noreferrer">DOI 10.1038/nrneph.2011.88</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/21727925/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>National Kidney Foundation. KDOQI Clinical Practice Guideline for Hemodialysis Adequacy: 2015 Update. American Journal of Kidney Diseases. 2015, 66(5), 884-930. <a href="https://doi.org/10.1053/j.ajkd.2015.07.015" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2015.07.015</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/26498416/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
</ol>
<p><small><em>Poznámka k dôkazom: Preprint bol overený v plnom texte (PDF na Research Square, verzia 1 zo 15. decembra 2026) a v Crossrefe. Nejde o recenzovanú publikáciu. Ostatné zdroje boli overené v PubMed.</em></small></p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=citrat-heparin-uzatvaracie-roztoky-dialyzacne-katetre">Citrát alebo heparín v uzatváracích roztokoch dialyzačných katétrov: aktualizovaná metaanalýza</a></li>
<li><a href="article.php?slug=4t-skore-heparinom-indukovana-trombocytopenia">4T skóre pri podozrení na heparínom indukovanú trombocytopéniu: jednoduchý nástroj s veľkým klinickým významom</a></li>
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
    'log_prefix' => 'add_heparin-bolus-kontinualne-priprava-okruhu-hemodialyza-preprint_article',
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
