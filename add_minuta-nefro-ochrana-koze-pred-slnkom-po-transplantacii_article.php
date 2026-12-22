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
    'title'        => 'Ako si po transplantácii obličky chrániť kožu pred slnkom',
    'slug'         => 'minuta-nefro-ochrana-koze-pred-slnkom-po-transplantacii',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť odporúčaný navrchu sekcie
    'excerpt'      => 'Pri natieraní tváre myslite aj na uši, šiju a chrbty rúk. Ako sa chrániť pri práci v záhrade a ktoré zmeny na koži ukázať lekárovi?',
    'content'      => <<<'HTML'
<figure><img src="img/minuta-nefro-ochrana-koze-pred-slnkom-po-transplantacii-1.png" alt="Na stole vedľa slameného klobúka so širokým okrajom stojí tuba opaľovacieho krému." width="1600" height="1000" loading="lazy" decoding="async"><figcaption>Ilustračná scéna. Klobúk a opaľovací krém pripravené pred odchodom do záhrady.</figcaption></figure>
<p>Po transplantácii obličky máte vyššie riziko rakoviny kože. Na ochranu pred slnkom preto myslite aj pri bežných činnostiach, napríklad keď idete pracovať do záhrady.</p>
<h2>Čo si vziať do záhrady?</h2>
<p>Oblečte si košeľu s dlhými rukávmi. Klobúk by vám mal zatieniť tvár, uši aj šiju. Ak môžete, pracujte v tieni.</p>
<figure><img src="img/minuta-nefro-ochrana-koze-pred-slnkom-po-transplantacii-2.png" alt="Postava v klobúku a košeli s dlhými rukávmi sedí na lavičke pod stromom." width="1600" height="1000" loading="lazy" decoding="async"><figcaption>Ilustračná scéna. Oddych v tieni stromu pri kvetináčoch.</figcaption></figure>
<h2>Ako používať opaľovací krém?</h2>
<p>Vyberte si krém s ochranným faktorom 50, ktorý chráni pred lúčmi UVA aj UVB. Pred odchodom von si ním natrite všetky odhalené miesta. Nezabudnite na uši, šiju a chrbty rúk. Ak vám rednú vlasy, natrite si aj odhalenú pokožku hlavy. Kým ste vonku, natierajte sa znova každé dve hodiny.</p>
<h2>Kedy sa ozvať lekárovi?</h2>
<p>Pravidelne si prezerajte kožu aj pery. Ak si všimnete novú hrčku, ranku, ktorá sa nehojí, alebo zmenu znamienka, čo najskôr sa ozvite svojmu lekárovi.</p>
<h2>Fiktívny príklad</h2>
<p>Vo fiktívnom príklade si pacientka pred prácou v záhrade všimne, že šiltovka jej tieni na oči, ale uši má na slnku. Vezme si preto klobúk so širokým okrajom.</p>
<p>Otázky o svojich výsledkoch či liečbe preberte s ošetrujúcim tímom.</p>
<h2>Zdroje</h2>
<p><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) Transplant Work Group. <a href="https://kdigo.org/wp-content/uploads/2017/02/KDIGO-2009-Transplant-Recipient-Guideline-English.pdf" target="_blank" rel="noopener noreferrer">KDIGO clinical practice guideline for the care of kidney transplant recipients. American Journal of Transplantation 2009, 9 (Suppl 3), S1 až S155. Chapter 18. DOI 10.1111/j.1600-6143.2009.02834.x, PMID 19845597</a>.</em></small></p>
<p><small><em>NHS Blood and Transplant. <a href="https://www.nhsbt.nhs.uk/organ-transplantation/kidney/living-with-a-kidney-transplant/staying-healthy-after-a-kidney-transplant/" target="_blank" rel="noopener noreferrer">Staying healthy after a kidney transplant</a>.</em></small></p>
<p><small><em>British Association of Dermatologists, British Society for Skin Care in Immunosuppressed Individuals. <a href="https://www.bad.org.uk/pils/skin-cancer-advice-for-organ-transplant-recipients" target="_blank" rel="noopener noreferrer">Skin cancer advice for organ transplant recipients</a>.</em></small></p>
HTML,
];

// ── Vkladanie do databázy ──────────────────────────────────────────────────────

// POZOR: každý vložený článok zaradí samostatné avízo pre KAŽDÉHO odberateľa.
// Pri dávke N článkov to znamená N × počet odberateľov e-mailov naraz
// (2026-09-09: 12 článkov = 144 e-mailov). Preto je predvolená hodnota `false`.
// Na `true` prepni vedome — pri jednom článku, ktorý má ísť do newslettera.
$result = upsertArticles($pdo, $articles, 'popularne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_minuta-nefro-ochrana-koze-pred-slnkom-po-transplantacii_article',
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
