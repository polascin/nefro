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
    'title'        => 'Antikoagulácia pri venóznom tromboembolizme v pokročilej chronickej chorobe obličiek: odporúčanie UK Kidney Association',
    'slug'         => 'antikoagulacia-vte-pokrocila-ckd-ukka',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),
    'is_top'       => 0,
    'excerpt'      => 'Britské odporúčanie pre CKD G4, G5 a dialýzu rieši výber antikoagulancia, dávky LMWH, sekundárnu prevenciu a tromboprofylaxiu. Väčšina odporúčaní stojí na slabých dôkazoch a konsenze expertov.',
    'content'      => <<<'HTML'
<p>Pacienti s pokročilou chronickou chorobou obličiek majú vyššie riziko venózneho tromboembolizmu (VTE) a zároveň vyššie riziko krvácania. Kľúčové skúšania nízkomolekulových heparínov (LMWH) aj priamych perorálnych antikoagulancií (DOAC) ich pritom vylučovali, ak bol klírens kreatinínu nižší ako 30 ml/min. Rozhodovanie o antikoagulácii sa tak v tejto skupine opiera najmä o observačné údaje a skúsenosť.</p>
<p>UK Kidney Association (UKKA) zverejnila v septembri 2026 v časopise BMC Nephrology klinické odporúčanie pre liečbu a prevenciu VTE u dospelých s chronickou chorobou obličiek v štádiu G4, G5 bez dialýzy a na dialýze. Dokument je cenný najmä tým, že dáva konkrétne dávky. Takmer všetky odporúčania však majú slabú silu (stupeň 2) a nízku alebo veľmi nízku kvalitu dôkazov, často stupeň D, teda konsenzus expertov. [1]</p>
<figure><a href="img/antikoagulacia-vte-pokrocila-ckd-ukka.webp" rel="noopener noreferrer" target="_blank"><img src="img/antikoagulacia-vte-pokrocila-ckd-ukka.webp" alt="Polopriesvitná hlboká žila dolnej končatiny s malým trombom v rovnováhe a zmenšené obličky v pozadí, symbol rovnováhy medzi rizikom trombózy a krvácania." width="1600" height="1000" loading="lazy" decoding="async"></a><figcaption>Ilustračná, poloschematická scéna rovnováhy medzi rizikom trombózy a krvácania pri pokročilej chorobe obličiek. Nejde o zobrazenie konkrétneho pacienta.</figcaption></figure>
<h2>Ako odporúčanie vzniklo</h2>
<p>Autori vychádzali zo systematického prehľadu registrovaného v databáze PROSPERO (CRD42020219449), ktorého vyhľadávanie aktualizovali k 1. marcu 2024. Kde dôkazy chýbali, použili modifikovanú Delfskú metódu s expertmi z nefrológie, hematológie a kardiológie. Sila odporúčania má dva stupne: 1 znamená „odporúčame“, 2 „navrhujeme“. Kvalita dôkazov sa hodnotí od A (vysoká) po D (kazuistiky alebo názor expertov). [1]</p>
<p>Odporúčanie sa nevzťahuje na akútne poškodenie obličiek, pacientov po trombolýze pľúcnej embólie, tehotenstvo a dojčenie, nefrotický syndróm, preklenovaciu antikoaguláciu pri výkonoch, kontinuálnu venovenóznu hemofiltráciu ani heparínom indukovanú trombocytopéniu. [1]</p>
<h2>Funkcia obličiek pre dávkovanie: Cockcroftov a Gaultov vzorec</h2>
<p>Jedno z dvoch odporúčaní so silou 1A (druhé sa týka sledovania warfarínu pomocou INR) rieši spôsob odhadu funkcie obličiek. Na dávkovanie DOAC, LMWH a fondaparínu majú autori používať klírens kreatinínu podľa Cockcrofta a Gaulta, nie eGFR. Zdôvodňujú to tým, že dávky v registračných skúšaniach vychádzali z tohto vzorca a že pri použití eGFR pribúdajú chyby v dávkovaní, najmä u starších ľudí. Pri obezite považujú za najpresnejšie použiť upravenú telesnú hmotnosť (s koeficientom 0,4), hranicu, od ktorej ju použiť, však nestanovili. Pre warfarín považujú za postačujúce eGFR. [1]</p>
<h2>Liečba akútneho VTE podľa štádia</h2>
<div class="table-responsive" role="region" aria-label="Možnosti liečby akútneho VTE podľa štádia chronickej choroby obličiek" tabindex="0">
<table>
<thead><tr><th scope="col">Skupina</th><th scope="col">Navrhované možnosti</th><th scope="col">Stupeň</th></tr></thead>
<tbody>
<tr><th scope="row">CKD G4 (eGFR 15 až 29 ml/min/1,73 m²)</th><td>apixabán 10 mg 2-krát denne 1 týždeň, potom 5 mg 2-krát denne; alebo edoxabán 30 mg 1-krát denne po najmenej 5 dňoch LMWH; alebo LMWH; alebo LMWH či nefrakcionovaný heparín (UFH) s antagonistom vitamínu K (VKA), kým INR nie je dvakrát po sebe aspoň 2,0</td><td>2B, 2B, 2C, 2B</td></tr>
<tr><th scope="row">CKD G5 bez dialýzy (eGFR pod 15)</th><td>LMWH; alebo UFH; alebo LMWH či UFH s VKA</td><td>2D, 2D, 2B</td></tr>
<tr><th scope="row">Hemodialýza a peritoneálna dialýza</th><td>LMWH; alebo UFH; alebo LMWH či UFH s VKA</td><td>2D, 2D, 2B</td></tr>
<tr><th scope="row">Po transplantácii obličky, eGFR 15 až 29</th><td>apixabán v rovnakom režime ako pri G4; alebo LMWH; alebo LMWH či UFH s VKA</td><td>2C, 2C, 2B</td></tr>
</tbody>
</table>
</div>
<p>Pri liečebných dávkach LMWH v štádiách G4, G5 a na dialýze autori navrhujú zvážiť úvodné zníženie dávky: dalteparín o tretinu (na 133 j./kg denne), tinzaparín o tretinu (na 125 j./kg denne) a enoxaparín na 1 mg/kg denne. Rivaroxabán do liečby akútneho VTE pri klírense 15 až 29 ml/min zámerne nezaradili, hoci je v tejto skupine registrovaný. Expertov znepokojovali vysoké úvodné dávky. Dabigatran pri pokročilej chorobe obličiek neodporúčajú pre vysoký podiel vylučovania obličkami. [1]</p>
<p>Pri G5 a na dialýze DOAC medzi možnosťami liečby akútneho VTE nie sú. V Delfskom konsenze sa nepodarilo dohodnúť na úvodnej nasycovacej dávke ani ďalšom dávkovaní apixabánu, hoci v USA je apixabán v tejto indikácii u hemodialyzovaných schválený. Retrospektívne údaje pritom naznačujú priaznivý bezpečnostný profil. V americkej kohorte s 2 302 dialyzovanými pacientmi na apixabáne a 9 263 na warfaríne bol apixabán spojený s nižším rizikom veľkého krvácania (HR 0,81; 95 % interval spoľahlivosti 0,70 až 0,94), intrakraniálneho krvácania (HR 0,69; 0,48 až 0,98) a gastrointestinálneho krvácania (HR 0,82; 0,69 až 0,96). Recidíva VTE a celková mortalita sa nelíšili. Ide však o asociáciu z observačnej štúdie, nie o dôkaz kauzálneho účinku. [2]</p>
<p>Pacientom na hemodialýze s liečebnou antikoaguláciou autori navrhujú začať dialýzu bez antikoagulácie mimotelového okruhu (2D). Pri profylaktických dávkach sa má okruh antikoagulovať podľa bežného protokolu (2D). [1]</p>
<h2>Sekundárna prevencia po akútnej fáze</h2>
<p>O predĺženej antikoagulácii sa má rozhodnúť individuálne a spolu s pacientom, lebo v tejto populácii je vysoký výskyt recidív aj krvácaní (2D). Ak sa pokračuje:</p>
<ul>
<li>u pacienta na čakacej listine na transplantáciu obličky od zomrelého darcu navrhujú VKA, lebo jeho účinok sa dá pred urgentnou operáciou rýchlo zvrátiť (2D),</li>
<li>pri dobre nastavenom warfaríne s časom v terapeutickom rozmedzí (TTR) nad 65 % je rozumné v ňom pokračovať s cieľovým INR 2,5 (2B),</li>
<li>pri TTR pod 65 % zvážiť prechod na nízku dávku DOAC: pri G4 apixabán 2,5 mg 2-krát denne, rivaroxabán 10 mg 1-krát denne alebo edoxabán 30 mg 1-krát denne; pri G5 a na dialýze apixabán 2,5 mg 2-krát denne,</li>
<li>pacient v štádiu G4, ktorý už DOAC užíva, má prejsť na nižšiu dávku sekundárnej prevencie (2C).</li>
</ul>
<p>Autori otvorene píšu, že tieto odporúčania stoja na konsenze expertov bez podporných dôkazov. [1]</p>
<h2>Tromboprofylaxia u akútne chorých hospitalizovaných pacientov</h2>
<p>Pri G4 navrhujú dalteparín 2 500 j. s. c. 1-krát denne, tinzaparín 2 500 až 3 500 j. 1-krát denne, enoxaparín 20 mg 1-krát denne, UFH 5 000 j. 2 až 3-krát denne alebo fondaparín 1,5 mg denne, ak je klírens kreatinínu nad 20 ml/min. Pri G5 a na dialýze platia rovnaké možnosti okrem fondaparínu (všetko 2D). Monitorovanie anti-Xa pri profylaktických dávkach neodporúčajú. [1]</p>
<h2>Monitorovanie</h2>
<p>Pri liečebných dávkach LMWH možno zvážiť meranie anti-Xa aktivity pred ďalšou dávkou (2C). Prvé meranie navrhujú do piatej dávky a po každej zmene dávky, pri stabilnom stave raz týždenne, s cieľom pod 0,3 IU/ml (2D). Opierajú sa o údaje, podľa ktorých sa kumulácia lepšie prejaví v minimálnej než vo vrcholovej hladine. Hladiny DOAC netreba bežne merať, pokiaľ nie je iný dôvod, napríklad lieková interakcia (2C). Pri warfaríne odporúčajú sledovať INR a kvalitu antikoagulácie hodnotiť podľa TTR (1A a 1B). [1]</p>
<h2>Čo si z dokumentu vziať a čo nie</h2>
<p>Pre slovenskú prax je najužitočnejšie, že dokument sústreďuje rozptýlené údaje na jedno miesto a jasne pomenúva, kde dôkazy chýbajú. Konkrétne dávky treba pred použitím porovnať s platným súhrnom charakteristických vlastností lieku registrovaného na Slovensku. Odporúčanie vychádza z britského prostredia a jeho dávky LMWH pri pokročilej chorobe obličiek sú výsledkom konsenzu, nie farmakokinetických skúšaní s klinickými ukazovateľmi.</p>
<p>Pri čítaní si treba všimnúť aj drobné nezrovnalosti v samotnom texte. Odporúčanie o prechode na nízku dávku DOAC má v súhrnnej tabuľke ako celok stupeň 2D, v rozpracovanom texte má časť pre G4 stupeň 2C. Tromboprofylaxia je v tabuľke formulovaná ako „navrhujeme“, v texte ako „odporúčame“, hoci stupeň 2C zodpovedá slabšiemu odporúčaniu. Na praktický obsah to vplyv nemá, ukazuje to však, ako tenká je dôkazová základňa. [1]</p>
<h2>Limity</h2>
<ul>
<li>Väčšina odporúčaní má stupeň 2C alebo 2D. Randomizované skúšania DOAC a LMWH pri klírense kreatinínu pod 30 ml/min chýbajú; skúšanie VERDICT s redukovanými dávkami DOAC bolo pre nedostatočný nábor ukončené.</li>
<li>Údaje o apixabáne na dialýze pochádzajú hlavne z retrospektívnych amerických kohort s rizikom reziduálneho skreslenia.</li>
<li>Dokument nerieši akútne poškodenie obličiek, nefrotický syndróm, kontinuálne eliminačné metódy ani heparínom indukovanú trombocytopéniu.</li>
<li>Dostupnosť jednotlivých LMWH a ich registrované dávkovanie sa medzi krajinami líšia.</li>
</ul>
<hr>
<p><em>Článok je určený zdravotníckym pracovníkom. Dávkovanie antikoagulancií vždy overte v platnom SPC a prispôsobte konkrétnemu pacientovi.</em></p>
<h2>Literatúra</h2>
<p><small><em>1. Kathrine Parker, Albert Power, Kate Bramham, Satarupa Choudhuri, Lauren Hall, Ed Jenkinson, Nicola Lewis, Gregory Y. H. Lip, Lara Roberts, Huw Roswell, Hannah Stacey, Katherine Stirling, Jecko Thachil, Jung Yin Tsang, Donna Lewis. Anticoagulation for venous thromboembolism in adults with advanced kidney disease: UK Kidney Association clinical practice guideline. BMC Nephrology. 2026, 27(1). <a href="https://doi.org/10.1186/s12882-026-05394-y" target="_blank" rel="noopener noreferrer">DOI 10.1186/s12882-026-05394-y</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/43199910/" target="_blank" rel="noopener noreferrer">PubMed 43199910</a>, <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13878855/" target="_blank" rel="noopener noreferrer">PMC, plné znenie</a>, <a href="https://bmcnephrol.biomedcentral.com/articles/10.1186/s12882-026-05394-y" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>2. Michael I. Ellenbogen, Shirin Ardeshirrouhanifard, Jodi B. Segal, Michael B. Streiff, Steven B. Deitelzweig, Daniel J. Brotman. Safety and effectiveness of apixaban versus warfarin for acute venous thromboembolism in patients with end-stage kidney disease: A national cohort study. Journal of Hospital Medicine. 2022, 17(10), 809-818. <a href="https://doi.org/10.1002/jhm.12926" target="_blank" rel="noopener noreferrer">DOI 10.1002/jhm.12926</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/35929542/" target="_blank" rel="noopener noreferrer">PubMed 35929542</a>, <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC9804323/" target="_blank" rel="noopener noreferrer">PMC, plné znenie</a>, <a href="https://onlinelibrary.wiley.com/doi/10.1002/jhm.12926" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<h3>Poznámka k dôkazom</h3>
<p><small><em>Odporúčanie UKKA [1] sme čítali v plnom znení v PubMed Central vrátane súhrnnej tabuľky a zdôvodnení; všetky dávky a stupne v článku sú z neho. Kohortu s apixabánom [2] sme overili podľa abstraktu v PubMed. Dávky sme neporovnávali s SPC prípravkov registrovaných na Slovensku. Časť „Čo si z dokumentu vziať a čo nie“ je redakčná interpretácia.</em></small></p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=fibrilacia-predsieni-ckd-liecba">Fibrilácia predsiení pri CKD: kontrola rytmu a hranice antikoagulácie</a></li>
<li><a href="article.php?slug=nafamostat-citrat-antikoagulacia-ckrt-riziko-krvacania">Nafamostát alebo citrát pri CRRT u pacientov s rizikom krvácania</a></li>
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
    'log_prefix' => 'add_antikoagulacia-vte-pokrocila-ckd-ukka_article',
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
