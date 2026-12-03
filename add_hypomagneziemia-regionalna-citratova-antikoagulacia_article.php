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
    'title'        => 'Hypomagneziémia pri regionálnej citrátovej antikoagulácii',
    'slug'         => 'hypomagneziemia-regionalna-citratova-antikoagulacia',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Hypomagneziémiu malo 82 % kriticky chorých pacientov pri náhrade funkcie obličiek s citrátovou antikoaguláciou. Po úprave o vstupné rozdiely sa jej výskyt medzi modalitami štatisticky významne nelíšil.',
    'content'      => <<<'HTML'
<p>V prospektívnej štúdii malo hypomagneziémiu 82 % kriticky chorých pacientov liečených náhradou funkcie obličiek s regionálnou citrátovou antikoaguláciou. Všetci dostávali dialyzačné alebo substitučné roztoky s obsahom horčíka. Rozdiely vo výskyte hypomagneziémie medzi tromi modalitami po zohľadnení vstupných charakteristík pacientov stratili štatistickú významnosť. [1]</p>
<figure>
<img src="img/hypomagneziemia-regionalna-citratova-antikoagulacia.png" alt="Modré a tyrkysové prúdy so zlatistými časticami znázorňujú pohyb rozpustených látok pri mimotelovom očisťovaní krvi." width="1600" height="1000">
<figcaption>Abstraktná ilustrácia pohybu rozpustených látok pri mimotelovom očisťovaní krvi.</figcaption>
</figure>

<h2>Koho a čo autori porovnávali</h2>
<p>Di Mario a spoluautori prospektívne sledovali kriticky chorých pacientov v jednom centre. Porovnali kontinuálnu venovenóznu hemofiltráciu (21 pacientov), kontinuálnu venovenóznu hemodiafiltráciu (21 pacientov) a predĺženú intermitentnú nízkoúčinnú dialýzu s filtráciou (36 pacientov). Vo všetkých skupinách použili regionálnu citrátovú antikoaguláciu. Autori hodnotili koncentráciu horčíka v sére a výskyt hypomagneziémie, ktorú definovali ako koncentráciu pod 1,7 mg/dl. [1]</p>
<h2>Čo sa zmenilo po zohľadnení vstupných rozdielov</h2>
<p>V neupravenom porovnaní boli sérové koncentrácie horčíka pri kontinuálnych modalitách nižšie. Po zohľadnení vstupných charakteristík sa rozdiely v koncentráciách výrazne oslabili. Štatisticky významný rozdiel pretrval iba v jednom časovom bode pri kontinuálnej venovenóznej hemofiltrácii. V upravenej analýze výskytu hypomagneziémie autori štatisticky významný rozdiel medzi modalitami nezistili. Abstrakt neuvádza intervaly spoľahlivosti upravených odhadov. Pri malých skupinách preto ostáva neisté, aké veľké rozdiely medzi modalitami možno vylúčiť. [1]</p>
<p>V prieskumnej analýze mala súvislosť medzi koncentráciou horčíka a mortalitou tvar písmena U. Objavila sa pri určitej špecifikácii modelu, v neupravenej analýze ju autori nepozorovali a pri veľmi nízkych a veľmi vysokých koncentráciách mali málo údajov. Ide o hypotézu pre ďalšie štúdie. Z tejto analýzy nemožno odvodiť cieľové rozmedzie sérovej koncentrácie ani účinok dopĺňania horčíka na mortalitu. [1]</p>
<h2>Čo z toho vyplýva pre monitorovanie</h2>
<p>Spoločná odborná komisia talianskych spoločností pre anestéziológiu, intenzívnu medicínu a nefrológiu opisuje, že citrát viaže aj ionizovaný horčík a časť horčíka odchádza v efluente z mimotelového okruhu. Bilancia závisí okrem iného od dávky kontinuálnej liečby, citrátového protokolu a koncentrácie horčíka v dialyzačnom alebo substitučnom roztoku. Zistenie Di Mario a spoluautorov podporuje kontrolu sérového horčíka pri všetkých troch skúmaných modalitách aj pri použití roztokov s obsahom horčíka. Štúdia neposkytuje dostatočný podklad na výber modality podľa rizika hypomagneziémie. [1, 2]</p>
<p>Výsledok pochádza z jedného pracoviska a jeho prenos na iné protokoly je neistý. Úplný verejný abstrakt umožňuje overiť definíciu hypomagneziémie, jej podiel v súbore a smer výsledkov porovnania. Plný text sa nepodarilo sprístupniť. Podrobnosti o výbere modality, zložení roztokov, režime dopĺňania horčíka a presnosti upravených odhadov preto zostávajú neoverené. [1]</p>
<h2>Zdroje</h2>
<ol>
<li><small><em>Francesca Di Mario, Giuseppe Regolisti, Maria Chiara Pacchiarini, Paolo Greco, Caterina Maccari, Tommaso Di Motta, Brenda Menegazzo, Enrico Fiaccadori, Umberto Maggiore. Hypomagnesemia during Kidney Replacement Therapy with Regional Citrate Anticoagulation: a prospective study on the differences between Continuous and Prolonged Intermittent modalities. Journal of Critical Care. 2027, zv. 97, článok 155811. Online 19. novembra 2026. <a href="https://doi.org/10.1016/j.jcrc.2026.155811" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.jcrc.2026.155811</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43057193/" target="_blank" rel="noopener noreferrer">PubMed 43057193</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0883944126003898" target="_blank" rel="noopener noreferrer">Elsevier</a> · <a href="https://eutils.ncbi.nlm.nih.gov/entrez/eutils/efetch.fcgi?db=pubmed&amp;id=43057193&amp;retmode=xml" target="_blank" rel="noopener noreferrer">Úplný abstrakt v rozhraní NCBI</a>.</em></small></li>
<li><small><em>Valentina Pistolesi, Santo Morabito, Vincenzo Pota, Fabrizio Valente, Francesca Di Mario, Enrico Fiaccadori, Giacomo Grasselli, Nicola Brienza, Vincenzo Cantaluppi, Silvia De Rosa, Vito Fanelli, Marco Fiorentino, Marita Marengo, Stefano Romagnoli, the SIAARTI-SIN joint commission. Regional citrate anticoagulation (RCA) in critically ill patients undergoing renal replacement therapy (RRT): expert opinion from the SIAARTI-SIN joint commission. Journal of Anesthesia, Analgesia and Critical Care. 2023, zv. 3, č. 1, článok 7. <a href="https://doi.org/10.1186/s44158-023-00091-w" target="_blank" rel="noopener noreferrer">DOI 10.1186/s44158-023-00091-w</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37386664/" target="_blank" rel="noopener noreferrer">PubMed 37386664</a> · <a href="https://link.springer.com/article/10.1186/s44158-023-00091-w" target="_blank" rel="noopener noreferrer">Springer Nature</a>.</em></small></li>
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
    'log_prefix' => 'add_hypomagneziemia-regionalna-citratova-antikoagulacia_article',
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
