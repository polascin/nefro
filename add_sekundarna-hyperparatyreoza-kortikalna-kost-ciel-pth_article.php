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
    'title'        => 'Sekundárna hyperparatyreóza a kortikálna kosť: aké nízke má byť PTH pri pokročilej CKD?',
    'slug'         => 'sekundarna-hyperparatyreoza-kortikalna-kost-ciel-pth',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),
    'is_top'       => 0,
    'excerpt'      => 'Prehľad v Kidney International presúva pozornosť ku kortikálnej poréznosti a pýta sa, či cieľ KDIGO 2 až 9-násobok hornej hranice PTH nie je príliš voľný. Randomizované dôkazy chýbajú.',
    'content'      => <<<'HTML'
<p>Pri sekundárnej hyperparatyreóze sa zvykneme pýtať, aký kostný obrat má pacient a či ho liečbou nepotlačíme príliš. Hirotaka Komaba v prehľade publikovanom v decembri 2026 v Kidney International navrhuje inú otázku. Pre zlomeniny dlhých kostí môže byť dôležitejšia kortikálna kosť, ktorú dlhodobý nadbytok parathormónu (PTH) stenčuje a robí pórovitou. [1]</p>
<p>Z toho vyplýva provokatívny záver: ak kortiku chráni dôslednejšia kontrola PTH, súčasné cieľové rozmedzie môže byť príliš voľné. Ide o hypotézu jedného autora, opretú o literatúru. Randomizované skúšanie, ktoré by porovnalo rôzne cieľové hodnoty PTH so zlomeninami ako ukazovateľom, zatiaľ neexistuje.</p>
<figure><a href="img/sekundarna-hyperparatyreoza-kortikalna-kost-ciel-pth.webp" rel="noopener noreferrer" target="_blank"><img src="img/sekundarna-hyperparatyreoza-kortikalna-kost-ciel-pth.webp" alt="Polopriesvitný priečny rez diafýzou dlhej kosti s pórovitou kortikálnou vrstvou a trabekulárnou sieťou, v pozadí štyri prištítne telieska." width="1600" height="1000" loading="lazy" decoding="async"></a><figcaption>Ilustračná, poloschematická scéna kortikálnej a trabekulárnej kosti a prištítnych teliesok. Nejde o snímku konkrétneho pacienta ani histologický nález.</figcaption></figure>
<h2>Z čoho vychádzame</h2>
<p>Odporúčanie KDIGO pre minerálovú a kostnú poruchu pri chronickej chorobe obličiek (CKD-MBD) z roku 2017 navrhuje u dialyzovaných pacientov udržiavať intaktný PTH približne v rozmedzí 2 až 9-násobku hornej hranice referenčného rozpätia použitej metódy. [1, 2] Široké rozmedzie odráža neistotu: nevieme presne, pri akej hodnote PTH je kosť najlepšie chránená, a hodnota PTH sama osebe slabo predpovedá histologický typ kostnej choroby.</p>
<p>Kalcimimetiká umožnili kontrolovať PTH účinnejšie, než to dovoľovali samotné aktívne metabolity vitamínu D. [1] Klinický prínos intenzívnejšej kontroly však doteraz nepotvrdilo veľké skúšanie s tvrdými ukazovateľmi. Najväčším zostáva EVOLVE: 3 883 hemodialyzovaných pacientov so stredne ťažkou až ťažkou sekundárnou hyperparatyreózou (medián intaktného PTH 693 pg/ml) randomizovali na cinakalcet alebo placebo pri inak bežnej liečbe a sledovali až 64 mesiacov. Primárny kombinovaný ukazovateľ (úmrtie, infarkt myokardu, hospitalizácia pre nestabilnú angínu, srdcové zlyhávanie alebo periférna cievna príhoda) nastal u 48,2 % pacientov s cinakalcetom a u 49,2 % s placebom. Pomer rizík bol 0,93 (95 % interval spoľahlivosti 0,85 až 1,02; p = 0,11). Hypokalciémia a gastrointestinálne nežiaduce účinky boli pri cinakalcete častejšie. [3] Zlomeniny primárnym ukazovateľom neboli.</p>
<h2>Čo tvrdí prehľad</h2>
<p>Podľa abstraktu prehľadu stoja v jeho centre štyri myšlienky. [1]</p>
<ul>
<li>Typickým kostným prejavom sekundárnej hyperparatyreózy je choroba s vysokým obratom, tradične definovaná histomorfometrickými zmenami trabekulárnej kosti.</li>
<li>Klinicky významnejším dôsledkom trvalého nadbytku PTH môže byť poškodenie kortiky, teda jej stenčenie a zvýšená poréznosť, ktoré môžu podstatne prispievať k zlomeninám dlhých kostí.</li>
<li>Pribúdajú údaje, ktoré spochybňujú tradičnú predstavu, že nízke PTH alebo nízky kostný obrat zhoršujú klinicky významnú pevnosť kosti alebo podporujú cievnu kalcifikáciu pre zníženú schopnosť kosti vyrovnávať záťaž vápnikom.</li>
<li>Otvorenou otázkou zostáva, či sa poškodeniu kortiky dá liečbou predísť alebo ho zvrátiť a či by skoršia a intenzívnejšia kontrola PTH zlepšila klinické výsledky.</li>
</ul>
<h2>Prečo na tom záleží v ambulancii</h2>
<p>Nasledujúce úvahy sú redakčná interpretácia. V praxi sa pri hodnotách PTH v hornej časti rozmedzia KDIGO často čaká, najmä keď sú vápnik a fosfor prijateľné a pacient nemá príznaky. Ak sa ukáže, že kortikálna kosť trpí už pri dlhodobo zvýšenom PTH v rámci tohto rozmedzia, argument pre skorší zásah zosilnie. Rovnako dôležitá je druhá časť úvahy. Ak sa nepotvrdí, že nízky obrat je pre kosť taký nebezpečný, ako sme predpokladali, strach z „presuprimovania“ PTH by nemal brániť liečbe.</p>
<p>Nič z toho zatiaľ neoprávňuje meniť cieľové hodnoty mimo odporúčaní. Prehľad pracuje s mechanistickými a observačnými údajmi a s náhradnými ukazovateľmi, ako je štruktúra kortiky. Skúšanie EVOLVE ukázalo, že účinná kontrola PTH sa nemusí premietnuť do štatisticky významného zníženia kardiovaskulárnych udalostí, a s cieľovými hodnotami pre kosť sa neporovnávalo. [3]</p>
<p>Prakticky z prehľadu vyplýva skôr dôraz na trend. Opakovane stúpajúce PTH, aj keď ešte neprekročí deväťnásobok hornej hranice, je dôvod liečbu prehodnotiť, nie len zapísať hodnotu do dokumentácie. Tento prístup je v súlade s odporúčaním KDIGO, ktoré pri rozhodovaní zdôrazňuje vývoj hodnôt v čase. [2]</p>
<h2>Limity</h2>
<ul>
<li>Ide o narratívny prehľad jedného autora, nie o systematický prehľad ani o nové dáta.</li>
<li>Plný text prehľadu sme nemali k dispozícii. Článok reprodukuje iba tézy z abstraktu a neuvádza konkrétne štúdie, o ktoré sa autor opiera.</li>
<li>Väzba medzi kortikálnou poréznosťou a zlomeninami u dialyzovaných pacientov je observačná. Či intervencia zameraná na PTH zníži zlomeniny, zatiaľ nikto neoveril v randomizovanom skúšaní.</li>
<li>Hodnoty PTH sa medzi laboratórnymi metódami líšia, preto KDIGO vyjadruje ciele ako násobok hornej hranice konkrétnej metódy.</li>
</ul>
<hr>
<p><em>Článok je určený zdravotníckym pracovníkom a nenahrádza individuálne rozhodnutie o liečbe minerálovej a kostnej poruchy.</em></p>
<h2>Literatúra</h2>
<p><small><em>1. Hirotaka Komaba. Secondary hyperparathyroidism in advanced CKD: skeletal consequences and treatment targets. Kidney International. 2026, online pred tlačou. <a href="https://doi.org/10.1016/j.kint.2026.09.035" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2026.09.035</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/43205836/" target="_blank" rel="noopener noreferrer">PubMed 43205836</a>, <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253826010628" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>2. Kidney Disease: Improving Global Outcomes (KDIGO) CKD-MBD Update Work Group. KDIGO 2017 Clinical Practice Guideline Update for the Diagnosis, Evaluation, Prevention, and Treatment of Chronic Kidney Disease-Mineral and Bone Disorder (CKD-MBD). Kidney International Supplements. 2017, 7(1), 1-59. <a href="https://doi.org/10.1016/j.kisu.2017.04.001" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kisu.2017.04.001</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/30675420/" target="_blank" rel="noopener noreferrer">PubMed 30675420</a>, <a href="https://linkinghub.elsevier.com/retrieve/pii/S2157171617300011" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>3. Glenn M. Chertow, Geoffrey A. Block, Ricardo Correa-Rotter, Tilman B. Drüeke, Jürgen Floege, William G. Goodman, Charles A. Herzog, Yumi Kubo, Gerard M. London, Kenneth W. Mahaffey, T. Christian H. Mix, Sharon M. Moe, Marie-Louise Trotman, David C. Wheeler, Patrick S. Parfrey; EVOLVE Trial Investigators. Effect of cinacalcet on cardiovascular disease in patients undergoing dialysis. The New England Journal of Medicine. 2012, 367(26), 2482-2494. <a href="https://doi.org/10.1056/NEJMoa1205624" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa1205624</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/23121374/" target="_blank" rel="noopener noreferrer">PubMed 23121374</a>, <a href="https://www.nejm.org/doi/full/10.1056/NEJMoa1205624" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<h3>Poznámka k dôkazom</h3>
<p><small><em>Prehľad [1] sme mali k dispozícii len v podobe abstraktu v PubMed; plný text na stránke vydavateľa nebol prístupný. Výsledky skúšania EVOLVE [3] sú overené podľa štruktúrovaného abstraktu v PubMed. Cieľové rozmedzie PTH podľa KDIGO [2] uvádza aj abstrakt prehľadu [1]; časti „Prečo na tom záleží v ambulancii“ sú redakčná interpretácia.</em></small></p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=paricalcitol-mesacna-titracia-sekundarna-hyperparatyreoza">Mesačná titrácia parikalcitolu pri sekundárnej hyperparatyreóze na hemodialýze</a></li>
<li><a href="article.php?slug=perzistujuca-hyperparatyreoza-po-transplantacii-oblicky">Perzistujúca hyperparatyreóza po transplantácii obličky ako rizikový marker mortality a zlyhania štepu</a></li>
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
    'log_prefix' => 'add_sekundarna-hyperparatyreoza-kortikalna-kost-ciel-pth_article',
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
