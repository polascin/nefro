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
    'title'        => 'Inhibítory SGLT2 a fimóza u mužov s diabetom 2. typu: malé absolútne riziko, na ktoré sa treba opýtať',
    'slug'         => 'inhibitory-sglt2-fimoza-muzi-diabetes-2-typu',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'V nórskej kohorte mali muži s diabetom 2. typu po začatí inhibítora SGLT2 vyšší výskyt fimózy ako po začatí agonistu GLP-1 (HR 1,9). Rozdiel bol 49 prípadov na 10 000 osoborokov.',
    'content'      => <<<'HTML'
<p>Muži s diabetom 2. typu, ktorí začali užívať inhibítor sodíkovo-glukózového kotransportéra 2 (SGLT2), mali v nórskych registroch takmer dvojnásobný výskyt fimózy v porovnaní s mužmi, ktorí začali agonistu receptora GLP-1. Rozdiel predstavoval 49 prípadov na 10 000 osoborokov. [1]</p>
<p>Fimóza, teda zúženie predkožky, ktoré bráni jej stiahnutiu, nie je dôvodom vzdať sa liečby s preukázaným prínosom pre obličky a srdce. Je však dôvodom opýtať sa na ťažkosti, o ktorých pacient často sám nezačne.</p>
<figure>
<a href="img/inhibitory-sglt2-fimoza-muzi-diabetes-2-typu.webp" rel="noopener noreferrer" target="_blank"><img src="img/inhibitory-sglt2-fimoza-muzi-diabetes-2-typu.webp" alt="Pozdĺžny rez proximálnym tubulom s kryštálikmi glukózy v lúmene, v popredí tableta bez označenia, v pozadí oblička." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná poloschematická scéna: glukóza v lúmene proximálneho tubulu a tableta bez označenia. Nejde o konkrétny liek.</figcaption>
</figure>
<h2>Čo ukázali nórske údaje</h2>
<p>Autori použili prepojené zdravotné registre a emuláciu cieľovej štúdie s aktívnym komparátorom. Zaradili 29 027 mužov, ktorí v rokoch 2016 až 2022 začali inhibítor SGLT2, a 15 937 mužov, ktorí začali agonistu receptora GLP-1. Fimózu zisťovali z nemocničných diagnóz a kódov výkonov. [1]</p>
<div class="table-responsive" role="region" aria-label="Výskyt fimózy pri inhibítoroch SGLT2 a agonistoch receptora GLP-1" tabindex="0">
<table>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">Inhibítor SGLT2</th><th scope="col">Agonista GLP-1</th></tr></thead>
<tbody>
<tr><th scope="row">Počet mužov</th><td>29 027</td><td>15 937</td></tr>
<tr><th scope="row">Prípady fimózy</th><td>1 224</td><td>375</td></tr>
<tr><th scope="row">Vážený výskyt na 10 000 osoborokov</th><td>105</td><td>56</td></tr>
<tr><th scope="row">Rozdiel výskytu na 10 000 osoborokov</th><td colspan="2">49 (95 % IS 40 až 58)</td></tr>
<tr><th scope="row">Vážený pomer hazardov</th><td colspan="2">1,9 (95 % IS 1,6 až 2,2)</td></tr>
</tbody>
</table>
</div>
<p><small>IS: interval spoľahlivosti. Zdroj: [1].</small></p>
<p>Rozdiel 49 prípadov na 10 000 osoborokov možno prepočítať na jeden prípad navyše na približne 200 mužov liečených jeden rok. Tento výpočet je náš a platí iba vtedy, ak by celý rozdiel spôsobil liek. Pri zopakovaní analýzy v dánskej kohorte bol pomer hazardov 1,5 (95 % IS 1,3 až 1,7). [1]</p>
<h2>Nie je to ojedinelý nález</h2>
<p>Dánska kohortová štúdia z roku 2025 zistila riziko fimózy do jedného roka 0,9 % pri inhibítoroch SGLT2 a 0,5 % pri agonistoch receptora GLP-1. Do ôsmich rokov to bolo 4,8 % oproti 3,6 %. Pomer rizík s časom klesol z 1,88 na 1,36. [2] Ďalšia analýza dánskych registrov našla vyššie riziko aj v porovnaní s inhibítormi DPP-4 (pomer hazardov 2,19; 95 % IS 1,84 až 2,59). [3]</p>
<p>Časť týchto prác používa údaje tej istej krajiny a prekrývajúce sa obdobia. Dánske výsledky preto netreba počítať ako niekoľko nezávislých potvrdení. Nórska kohorta je cenná práve tým, že pochádza z iných registrov.</p>
<p>Voľba konkrétneho prípravku problém zrejme nerieši. Pri empagliflozíne bolo ročné riziko fimózy 1,0 % a pri dapagliflozíne 0,8 % (pomer rizík 1,23; 95 % IS 1,04 až 1,52). Po piatich rokoch bol rozdiel malý a nepreukázal sa: 3,7 % oproti 3,5 % (1,06; 0,94 až 1,18). [4]</p>
<h2>Možný mechanizmus</h2>
<p>Inhibícia SGLT2 zvyšuje obsah glukózy v moči. Vlhké prostredie pod predkožkou s prítomnosťou glukózy podporuje kvasinkovú infekciu a opakovaný zápal môže viesť k jazveniu. Takéto vysvetlenie je biologicky vierohodné, registrové štúdie ho však priamo neoverili.</p>
<p>Mechanizmus otvára otázku, ktorá je pre nefrológa zaujímavá. S klesajúcou filtráciou sa glukozurický účinok týchto liekov zoslabuje. Či je preto pri pokročilej CKD nižšie aj riziko fimózy, z uvedených abstraktov nevieme. Rovnako chýba odpoveď pre pacientov bez diabetu, ktorým inhibítor SGLT2 predpisujeme pre CKD alebo srdcové zlyhávanie. Štúdie zahŕňali mužov s diabetom 2. typu.</p>
<h2>Čo je v súhrne charakteristických vlastností</h2>
<p>Európske informácie o liekoch Jardiance aj Forxiga uvádzajú, že fimóza alebo získaná fimóza sa hlásila súbežne s genitálnymi infekciami a v niektorých prípadoch bola potrebná cirkumcízia. Balanitída a iné genitálne infekcie patria medzi známe nežiaduce účinky: pri empagliflozíne 10 mg sa vyskytli u 4,0 % oproti 1,0 % pri placebe, v súbore 13 štúdií s dapagliflozínom u 5,5 % oproti 0,6 %. [5, 6]</p>
<p>Obidva dokumenty osobitne upozorňujú na nekrotizujúcu fasciitídu perinea, známu ako Fournierova gangréna. Je zriedkavá, ale ohrozuje život. Bolesť, citlivosť, začervenanie alebo opuch v oblasti genitálií či perinea spolu s horúčkou alebo celkovou nevoľnosťou si vyžadujú okamžité vyšetrenie. Pri podozrení na ňu sa má liek vysadiť a bezodkladne začať liečba. S fimózou ju netreba zamieňať. [5, 6]</p>
<h2>Obmedzenia dôkazov</h2>
<ul>
<li>Liečba nebola pridelená náhodne. Pacienti na inhibítoroch SGLT2 a na agonistoch receptora GLP-1 sa môžu líšiť hmotnosťou, glykemickou kontrolou aj frekvenciou kontrol a váženie zohľadní iba zaznamenané rozdiely.</li>
<li>Fimóza sa zisťovala z nemocničných údajov. Ľahšie prípady riešené v ambulancii mohli chýbať. Autori preto v citlivostnej analýze pridali údaje primárnej starostlivosti a výsledok sa podstatne nezmenil.</li>
<li>Komparátorom bol agonista receptora GLP-1. Výsledok neporovnáva inhibítor SGLT2 s neliečením.</li>
<li>Abstrakt neuvádza, či boli muži obrezaní, aká bola ich východisková funkcia obličiek ani koľkí liečbu pre ťažkosti ukončili. Plný text sme nemali k dispozícii.</li>
</ul>
<h2>Čo z toho pre nefrologickú ambulanciu</h2>
<p>Nasledujúci postup je klinickou interpretáciou, nie súčasťou citovaných štúdií.</p>
<ul>
<li><strong>Pred začatím liečby</strong> sa mužov opýtať na zúženie predkožky, opakované balanitídy a možnosť bežnej hygieny. Existujúca výrazná fimóza je dôvodom zvážiť urologické vyšetrenie.</li>
<li><strong>Pri predpise</strong> stručne vysvetliť dôvod liečby, potrebu dennej hygieny a príznaky, s ktorými sa treba ozvať: svrbenie, začervenanie, výtok, bolestivé praskliny alebo sťažené sťahovanie predkožky.</li>
<li><strong>Pri kontrole</strong> položiť konkrétnu otázku. Všeobecné „znášate lieky dobre?“ tieto ťažkosti často neodhalí.</li>
<li><strong>Pri infekcii</strong> ju liečiť a zhodnotiť, či treba liek dočasne prerušiť. Pri opakovaní alebo vznikajúcej fimóze zapojiť urológa a znova zvážiť prínos a riziko.</li>
</ul>
<p>Pacient, ktorý pre hanblivosť prestane liek užívať bez vysvetlenia, stráca jeho ochranný účinok a lekár sa o dôvode nemusí dozvedieť. Krátky vecný rozhovor na začiatku liečby môže tejto situácii predísť.</p>
<h2>Záver</h2>
<p>Začatie liečby inhibítorom SGLT2 súviselo u mužov s diabetom 2. typu s vyšším výskytom fimózy než začatie agonistu receptora GLP-1. Absolútny rozdiel bol malý a príčinná súvislosť je biologicky vierohodná, observačné údaje ju však nedokazujú. Indikáciu liečby to nemení, mení to obsah rozhovoru pri jej predpise a pri kontrolách.</p>
<hr>
<p><em>Text je určený zdravotníckym pracovníkom. Nenahrádza individuálne klinické rozhodnutie, platné odporúčania ani aktuálny súhrn charakteristických vlastností lieku.</em></p>
<h2>Literatúra</h2>
<ol>
<li><small><em>Christine Ljungberg, Peter Bjødstrup Jensen, Øystein Karlstad, Hanne Løvdal Gulseth, Kari Furu, Reimar Wernich Thomsen, Anton Pottegård. SGLT2 inhibitor use and risk of phimosis in men with type 2 diabetes: A Norwegian cohort study. Journal of Internal Medicine. Online 23. 12. 2026, pred zaradením do čísla časopisu. <a href="https://doi.org/10.1111/joim.70186" target="_blank" rel="noopener noreferrer">DOI 10.1111/joim.70186</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43229753/" target="_blank" rel="noopener noreferrer">PubMed 43229753</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/joim.70186" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Christine Ljungberg, Mette Nørgaard, Christina Vandenbroucke-Grauls, Jakob Kristian Jakobsen, Morten Haaning Charles, Anton Pottegård, Michael Dalager-Pedersen, Henrik Toft Sørensen, Reimar Wernich Thomsen. Risk of Phimosis Associated With SGLT2i Versus GLP-1RA: A Danish Cohort Study. Diabetes Care. 2025, 48(10), 1774 až 1782. <a href="https://doi.org/10.2337/dc25-0693" target="_blank" rel="noopener noreferrer">DOI 10.2337/dc25-0693</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40737110/" target="_blank" rel="noopener noreferrer">PubMed 40737110</a> · <a href="https://diabetesjournals.org/care/article/48/10/1774/163054/Risk-of-Phimosis-Associated-With-SGLT2i-Versus-GLP" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Lars Christian Lund, Emma Simonsen, Anton Pottegård. Comprehensive drug safety assessment of sodium-glucose co-transporter 2 inhibitors, glucagon-like peptide 1 receptor agonists, and dipeptidyl peptidase 4 inhibitors: A Danish population-based active comparator new user cohort study. Diabetes Research and Clinical Practice. 2026, 237, 113341. <a href="https://doi.org/10.1016/j.diabres.2026.113341" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.diabres.2026.113341</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42202888/" target="_blank" rel="noopener noreferrer">PubMed 42202888</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0168822726002615" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Christine Ljungberg, Kasper Bonnesen, Morten Schmidt, Christina Vandenbroucke-Grauls, Michael Dalager-Pedersen, Henrik Toft Sørensen, Mette Nørgaard, Reimar Wernich Thomsen. Empagliflozin Versus Dapagliflozin and Urogenital Adverse Events in Type 2 Diabetes: A Target Trial Emulation. Diabetes, Obesity and Metabolism. 2026, 28(8), 7367 až 7379. <a href="https://doi.org/10.1111/dom.70937" target="_blank" rel="noopener noreferrer">DOI 10.1111/dom.70937</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42236297/" target="_blank" rel="noopener noreferrer">PubMed 42236297</a> · <a href="https://dom-pubs.onlinelibrary.wiley.com/doi/10.1111/dom.70937" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Boehringer Ingelheim International GmbH. Jardiance (empagliflozín): súhrn charakteristických vlastností lieku, časti 4.4 a 4.8. Európska agentúra pre lieky. <a href="https://www.ema.europa.eu/en/documents/product-information/jardiance-epar-product-information_en.pdf" target="_blank" rel="noopener noreferrer">Informácie o lieku, EMA</a>. Pred použitím overte aktuálne znenie na stránke EMA alebo ŠÚKL.</em></small></li>
<li><small><em>AstraZeneca AB. Forxiga (dapagliflozín): súhrn charakteristických vlastností lieku, časti 4.4 a 4.8. Európska agentúra pre lieky. <a href="https://www.ema.europa.eu/en/documents/product-information/forxiga-epar-product-information_en.pdf" target="_blank" rel="noopener noreferrer">Informácie o lieku, EMA</a>. Pred použitím overte aktuálne znenie na stránke EMA alebo ŠÚKL.</em></small></li>
</ol>
<h3>Poznámka k dôkazom</h3>
<p>Kohortové štúdie [1 až 4] sme overili podľa abstraktov v databáze PubMed, prácu [4] aj podľa plného textu, a informácie o liekoch [5, 6] v dokumentoch EMA. Plný text hlavnej štúdie nebol dostupný. Prepočet na 200 mužov je vlastný výpočet.</p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=inhibitory-sglt2-bezpecnost-diabetes-ckd-treescan">Bezpečnosť inhibítorov SGLT2 pri diabete 2. typu a CKD: plošné skenovanie nenašlo nové signály</a></li>
<li><a href="article.php?slug=sglt2-inhibitory-rozdiely-schvalene-indikacie-srdce-oblicky">Šesť inhibítorov SGLT2 nie je šesť zameniteľných liekov: rozdiely v schválených indikáciách pre srdce a obličky</a></li>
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
    'log_prefix' => 'add_inhibitory-sglt2-fimoza-muzi-diabetes-2-typu_article',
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
