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
    'title'        => 'Nižší prietok dialyzátu pri postdilučnej hemodiafiltrácii',
    'slug'         => 'postdilucna-hdf-nizsi-prietok-dialyzatu-japonsko',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Japonská retrospektívna štúdia hodnotila odstraňovanie látok pri celkovom prietoku dialyzátu 300 ml/min. Výsledky sa týkajú postdilučnej hemodiafiltrácie s nízkym konvekčným objemom.',
    'content'      => <<<'HTML'
<p>V retrospektívnej štúdii z jedného japonského pracoviska autori pri celkovom prietoku dialyzátu 300 ml/min nezaznamenali štatisticky významné zhoršenie odstraňovania sledovaných látok. Hodnotili online postdilučnú hemodiafiltráciu s konvekčným objemom 8 až 12 l na výkon. Výsledok sa vzťahuje na skúmané nastavenie. [1]</p>

<figure>
<img src="img/postdilucna-hdf-nizsi-prietok-dialyzatu-japonsko.png" alt="Tyrkysový prúd sa zužuje na tmavom pozadí a symbolizuje zníženie prietoku dialyzátu." width="1600" height="1000">
<figcaption>Ilustračná scéna. Zužujúci sa tyrkysový prúd znázorňuje zníženie prietoku dialyzátu.</figcaption>
</figure>

<h2>Merania pri prietoku 300 ml/min</h2>

<p>Sakurai a spoluautori porovnali odstraňovanie látok pri celkovom prietoku dialyzátu 300 ml/min s predchádzajúcimi nastaveniami. Pri skúmanom postdilučnom režime bol prietok krvi 220 až 300 ml/min. Použité hemodiafiltre mali koeficient preosievania albumínu 0,01. [1]</p>

<p>Autori opisujú porovnateľné redukčné pomery malých molekúl. V súhrne výsledkov uvádzajú jednopriestorové Kt/V pre močovinu aspoň 1,7 a redukčný pomer alfa-1-mikroglobulínu 35 %. Abstrakt pri porovnaní s prietokom 300 ml/min neuvádza počet pacientov ani intervaly spoľahlivosti. Pri prietoku 500 ml/min označuje abstrakt režim v metodike ako predilučný, kým vo výsledkoch o redukcii malých molekúl ho zahŕňa medzi postdilučné nastavenia. Z abstraktu sa nedá určiť, či ide o dva rôzne porovnávacie režimy. [1]</p>

<p>Pri prietoku 400 ml/min autori zaznamenali väčší únik albumínu než pri 500 alebo 350 ml/min (n = 18, p &lt; 0,01). Abstrakt neuvádza absolútne straty albumínu, takže klinický význam rozdielu sa z neho nedá posúdiť. [1]</p>

<h2>Šesťmesačné sledovanie pri prietoku 350 ml/min</h2>

<p>V druhej časti štúdie autori hodnotili predialyzačné laboratórne hodnoty u 32 pacientov. Po predilučnej hemodiafiltrácii s celkovým prietokom dialyzátu 500 ml/min nasledovala postdilučná hemodiafiltrácia s prietokom 400 ml/min a potom 350 ml/min. Pri prvom prechode sa spolu s prietokom zmenilo aj miesto podávania substitučného roztoku, takže účinok samotnej zmeny prietoku sa nedá oddeliť. [1]</p>

<p>Počas šiestich mesiacov pri prietoku 350 ml/min autori zaznamenali predialyzačné hodnoty močovinového dusíka, kreatinínu, draslíka, fosforu a albumínu bez štatisticky významnej zmeny. Pri 300 ml/min abstrakt opisuje merania počas výkonu. [1]</p>

<h2>Čo z výsledkov vyplýva pre dialyzačnú prax</h2>

<p>Autori predpokladajú, že pri tomto nastavení by sa dalo spotrebovať menej dialyzátu a vody na jeho prípravu. Z abstraktu sa rozsah úspory nedá vyčísliť. Štúdia podľa dostupných údajov neumožňuje posúdiť, ako sa pri nižšom prietoku menia klinické výsledky pacientov. [1]</p>

<p>Pracovná skupina EuDial Európskej nefrologickej asociácie (ERA) v konsenze o hemodiafiltrácii uvádza pri hodnotení mortality cieľový konvekčný objem nad 23 l na výkon. Zároveň upozorňuje na obmedzenú prenositeľnosť výsledkov na celú dialyzovanú populáciu. Japonské merania pri konvekčnom objeme 8 až 12 l na výkon neposkytujú odpoveď na otázku, či sa odstraňovanie látok pri nižšom prietoku dialyzátu zachová aj pri vysokoobjemovej hemodiafiltrácii. [1, 2]</p>

<h2>Zdroje</h2>

<p><small><em>[1] Kenji Sakurai, Yoshitaka Kurihara, Fumi Yamauchi, Hiromi Hosoya, Takeshi Saito, Toru Hyodo, Daisuke Ishii. Advantage of the Japanese Post-dilution Online Hemodiafiltration for Green Dialysis: A Single-Center Retrospective Study. Nephron. 2026, adtag016. Prijatý rukopis publikovaný online 17. novembra 2026. <a href="https://doi.org/10.1159/nef/adtag016" target="_blank" rel="noopener noreferrer">DOI 10.1159/nef/adtag016</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43043677/" target="_blank" rel="noopener noreferrer">PubMed 43043677</a> · <a href="https://academic.oup.com/nef/advance-article/doi/10.1159/nef/adtag016/9080809" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>

<p><small><em>[2] Yuri Battaglia, Rukshana Shroff, Björn Meijers, Ionut Nistor, Gaetano Alfano, Casper Franssen, Valerie Luyckx, Vassilios Liakopoulos, Alessandro Mantovani, Federica Baciga, Federica Caccia, Claudia Momentè, Andrew Davenport, Peter J. Blankestijn, Adrian Covic, Christian Combe, Carlo Basile. Haemodiafiltration versus high-flux haemodialysis: a Consensus Statement from the EuDial Working Group of the ERA. Nephrology Dialysis Transplantation. 2025, 40(8), s. 1590 až 1614. <a href="https://doi.org/10.1093/ndt/gfaf024" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfaf024</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39914451/" target="_blank" rel="noopener noreferrer">PubMed 39914451</a> · <a href="https://academic.oup.com/ndt/article/40/8/1590/8003757" target="_blank" rel="noopener noreferrer">vydavateľ</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12378613/" target="_blank" rel="noopener noreferrer">plný text</a>.</em></small></p>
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
    'log_prefix' => 'add_postdilucna-hdf-nizsi-prietok-dialyzatu-japonsko_article',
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
