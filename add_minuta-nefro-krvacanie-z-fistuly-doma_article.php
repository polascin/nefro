<?php
/**
 * add_TEMPLATE_popular_article.php
 * ════════════════════════════════════════════════════════════════════════════
 * ŠABLÓNA pre POPULARIZAČNÝ článok (sekcia „Pre pacientov“ → populars.php).
 * Určené pre poučených pacientov a verejnosť — jednoduchý jazyk, obrázky.
 *
 * Postup:
 *   1. Skopíruj tento súbor ako  add_<slug>_article.php
 *   2. Vyplň všetky sekcie označené  ← VYPLNIŤ
 *   3. Obrázky nahraj do priečinka  img/  (commitni ich tiež)
 *   4. git add + git commit  →  deploy hook automaticky nahrá súbory na server
 *   5. Spusti cez SSH:
 *      ssh -i "$HOME/.ssh/nefro_deploy" -p 26650 \
 *          uid58858@shell.r1.websupport.sk \
 *          "php /data/8/6/868f981d-e598-4e71-b7f5-246f2e180cef/polascin.net/sub/nefro/add_<slug>_article.php"
 * ════════════════════════════════════════════════════════════════════════════
 *
 * PRAVIDLÁ PRE POPULARIZAČNÝ OBSAH:
 *   • Jazyk    – jednoduchý, priateľský, bez odborného žargónu. Skratky (CKD, eGFR)
 *                vždy raz vysvetli ľudskou rečou. Krátke vety, „vykajte“ čitateľovi.
 *   • title    – čistý text, bez HTML; zrozumiteľný aj laikovi
 *   • slug     – len [a-z0-9-], max 80 znakov, unikátny. Diakritika → ASCII.
 *   • excerpt  – 1–2 vety, čo sa čitateľ dozvie; zobrazí sa na karte v sekcii
 *   • content  – HTML; NEZAČÍNAJ <h2> zhodným s titulom (duplikát)
 *                Obrázok → <figure><img src="img/<súbor>.png" alt="popis" loading="lazy">
 *                          <figcaption>Popis obrázka</figcaption></figure>
 *                PRVÝ <img> v obsahu sa automaticky použije ako náhľad karty.
 *                Vždy vyplň zmysluplný alt text (prístupnosť + SEO).
 *                Nadpisy sekcií → <h2>; zoznam → <ul>/<ol> + <li>
 *                Tabuľka → <th scope="col"> v <thead>, <th scope="row"> v <tbody>;
 *                          CELÚ <table> obaľ do
 *                          <div class="table-responsive" role="region"
 *                               aria-label="…" tabindex="0">
 *                          (bez wrapperu široká tabuľka rozbije mobil)
 *   • category – 'popularne' (nastavené automaticky nižšie — needituj)
 *   • is_top   – 0 = bežný, 1 = odporúčaný (zobrazí sa s odznakom navrchu sekcie)
 *   • author   – autor projektu (predvolene 'MUDr. Ľubomír Polaščín').
 *
 *   ⚠ PÔVODNÍ AUTORI ZDROJA (widget „Zúčastnení autori“ + filter ?autor=):
 *      Pole `author` je VŽDY len autor projektu, preto sa pôvodní autori
 *      zdrojového článku k autorom NEpridajú automaticky. Ak je článok
 *      slovenským spracovaním KONKRÉTNEHO zdrojového článku, doplň jeho
 *      pôvodných autorov do  source_authors.php  (mapa slug → [mená]) — tá je
 *      autoritatívna a zobrazí ich vo widgete aj vo filtri. Mená len z otvorených
 *      bibliografických API (Crossref/PubMed) či verejných správ — NIE z paywallu.
 *      Bez mapy funguje len fallback: prvý autor z presnej značky „Zdroj:“ v obsahu.
 */

// Ochrana – len admin alebo CLI
if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať popularizačný článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

// ── Dáta článku ───────────────────────────────────────────────────────────────

$articles = [];

$articles[] = [
    'title'        => 'Čo robiť, keď dialyzačná fistula začne doma krvácať?',
    'slug'         => 'minuta-nefro-krvacanie-z-fistuly-doma',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť odporúčaný navrchu sekcie
    'excerpt'      => 'Silné krvácanie z fistuly mimo dialýzy je veľmi zriedkavé, ale treba konať hneď. Kam zatlačiť, kedy volať 155 a čo urobiť, keď krv prestane tiecť?',
    'content'      => <<<'HTML'
<figure><img src="img/minuta-nefro-krvacanie-z-fistuly-doma-1.png" alt="Dva prsty pritláčajú zloženú gázu na predlaktie položené na podložke." width="1600" height="1000" loading="lazy" decoding="async"><figcaption>Ilustračná scéna. Gázu na predlaktí pritláča dvoma prstami druhá osoba.</figcaption></figure>
<p>Dialyzačná fistula je spojenie tepny a žily, ktoré sa používa pri hemodialýze. Silné krvácanie z nej je veľmi zriedkavé, no treba pri ňom konať hneď.</p>
<h2>Zatlačte priamo na krvácajúce miesto</h2>
<p>Priložte gázu a dvoma prstami na ňu pevne tlačte. Ak gázu nemáte, vezmite inú malú čistú látku. Nepoužívajte uterák, lebo cez veľkú látku sa ťažšie tlačí na správne miesto. Slabé krvácanie po odlepení náplasti by malo po stlačení rýchlo ustať.</p>
<h2>Kedy volať 155</h2>
<p>Ak krv tečie silno alebo krvácanie po stlačení rýchlo neustane, privolajte niekoho na pomoc a hneď volajte 155. Povedzte, že krvácate z dialyzačnej fistuly. Neprestávajte tlačiť. Ak to nepomáha, ľahnite si, skontrolujte, či tlačíte na správne miesto, a poproste niekoho, aby vám držal ruku nad hlavou.</p>
<figure><img src="img/minuta-nefro-krvacanie-z-fistuly-doma-2.png" alt="Muž otočený chrbtom telefonuje v obývacej izbe." width="1600" height="1000" loading="lazy" decoding="async"><figcaption>Ilustračná scéna. Kým jeden človek tlačí na fistulu, druhý môže volať 155.</figcaption></figure>
<h2>Keď krvácanie ustane</h2>
<p>Po silnom krvácaní treba fistulu urýchlene skontrolovať v nemocnici, aj keď krv už netečie. Dialyzačnému stredisku oznámte každé krvácanie doma. Gázu a náplasť majte vždy poruke.</p>
<figure><img src="img/minuta-nefro-krvacanie-z-fistuly-doma-3.png" alt="Otvorená taštička so zloženou gázou, vedľa nej kotúč náplasti a ďalšia gáza." width="1600" height="1000" loading="lazy" decoding="async"><figcaption>Ilustračná scéna. Gáza a náplasť pripravené na jednom mieste.</figcaption></figure>
<h2>Fiktívny príklad</h2>
<p>Fiktívny príklad. Pacientka si doma odlepí náplasť a z fistuly začne silno tiecť krv. Pritlačí na miesto gázu a zavolá manžela. Ten hneď volá 155 a ona stále tlačí.</p>
<p>Otázky o svojich výsledkoch či liečbe preberte s ošetrujúcim tímom.</p>
<h2>Zdroje</h2>
<p><small><em>Tamasin Stevenson, University Hospitals Birmingham NHS Foundation Trust. <a href="https://www.uhb.nhs.uk/media/2ozdwpeg/emergency-bleeding-from-an-arteriovenous-fistula-or-arteriovenous-graft-renal-pi.pdf" target="_blank" rel="noopener noreferrer">Emergency bleeding from an Arteriovenous Fistula (AVF) or Arteriovenous Graft (AVG)</a>.</em></small></p>
<p><small><em>Royal Berkshire NHS Foundation Trust, Renal Medicine. <a href="https://www.royalberkshire.nhs.uk/media/ig0j3mqp/fistula-or-graft-problems-troubleshooting_jan26.pdf" target="_blank" rel="noopener noreferrer">Fistula or graft problems: what to do</a>.</em></small></p>
<p><small><em>Jenni Muns. <a href="https://www.kidneyfund.org/article/dialysis-fistula-and-graft-bleeds-what-are-they-and-how-can-they-be-prevented-and-treated" target="_blank" rel="noopener noreferrer">Dialysis fistula and graft bleeds: What are they and how can they be prevented and treated?</a>.</em></small></p>
<p><small><em>Department of Nephrology, The Royal Children’s Hospital Melbourne. <a href="https://www.rch.org.au/uploadedFiles/Main/Content/nephrology/AV-fistula-bleed-fact-sheet.pdf" target="_blank" rel="noopener noreferrer">Bleeding Arterio-Venous Fistula or Graft</a>.</em></small></p>
<p><small><em>Ministerstvo vnútra Slovenskej republiky, Ministerstvo zdravotníctva Slovenskej republiky. <a href="https://www.slovensko.sk/sk/zivotne-situacie/zivotna-situacia/_sluzby-poskytovane-prostrednic/" target="_blank" rel="noopener noreferrer">Služby poskytované prostredníctvom národných čísel tiesňového volania, vrátane čísel 112 a 116</a>.</em></small></p>
HTML,
];

// ── Vkladanie do databázy ──────────────────────────────────────────────────────

// Pri pokyne „bez avíz a newslettera“ nastav na true pre celú túto dávku.
// Samotné vypnutie avíz ponechá článok v týždennom prehľade.
$suppressNewsletter = false;
$result = upsertArticles($pdo, $articles, 'popularne', [
    'enqueue_newsletter' => false,
    'suppress_newsletter' => $suppressNewsletter,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_minuta-nefro-krvacanie-z-fistuly-doma_article',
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
    echo "Migrácia popularizačného článku: " . $articles[0]['title'] . "\n";
    echo "──────────────────────────────────────────────────────\n";
    echo "Výsledok: $inserted vložených, $updated aktualizovaných z $total článkov.\n";
    echo "Preskočení (bez zmeny):        $skipped\n";
    echo "Zaradených do fronty avíz:     $queuedTotal\n";
    if (!empty($errors)) {
        echo "\nChyby:\n";
        foreach ($errors as $err) {
            echo "  - $err\n";
        }
        exit(1);
    }
    foreach ($result['verified_suppressed'] as $verifiedSlug) {
        echo "$verifiedSlug: 0 avíz v oboch frontoch, bez odkazu vo výbere aj v HTML týždenného prehľadu.\n";
    }
    echo "──────────────────────────────────────────────────────\n\n";
} else {
    ?>
    <!DOCTYPE html>
    <html lang="sk">
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Migrácia popularizačného článku</title>
      <link rel="stylesheet" href="index.css?v=20260509-1&cb=<?= filemtime('index.css') ?>">
    </head>
    <body>
      <main class="container pt-60 pb-60">
        <div class="auth-container">
          <h2>Migrácia popularizačného článku</h2>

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
            <a href="populars.php" class="btn-primary">← Späť na sekciu Pre pacientov</a>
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
