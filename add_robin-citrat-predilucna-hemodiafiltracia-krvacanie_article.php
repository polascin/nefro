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

$articles = [[
    'title' => 'Štúdia ROBIN: citrát alebo predilučná hemodiafiltrácia bez heparínu pri vysokom riziku krvácania',
    'slug' => 'robin-citrat-predilucna-hemodiafiltracia-krvacanie',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'V randomizovanej štúdii ROBIN so 60 pacientmi s vysokým rizikom krvácania sa citrátová antikoagulácia a predilučná hemodiafiltrácia bez systémovej antikoagulácie štatisticky nelíšili v dokončení štvorhodinovej dialýzy (96 % oproti 83 %). Predilučný postup bol lacnejší, dialyzátor sa však pri ňom viac zrážal.',
    'content' => <<<'HTML'
<p>Pacient s vysokým rizikom krvácania, ktorý potrebuje intermitentnú hemodialýzu, stavia nefrológa pred praktický problém: systémový heparín zvyšuje riziko krvácania, výkon bez antikoagulácie zase riziko zrážania mimotelového okruhu a predčasného ukončenia dialýzy. Randomizovaná štúdia ROBIN z Nîmes porovnala dve stratégie bez systémovej antikoagulácie: hemodialýzu s regionálnou citrátovou antikoaguláciou a predilučnú online hemodiafiltráciu s heparínom použitým len pri príprave okruhu. Štvorhodinový výkon sa podarilo dokončiť v 96 % a v 83 % prípadov. Rozdiel nebol štatisticky významný (p = 0,11), predilučný postup bol lacnejší a jednoduchší, no dialyzátor sa pri ňom viditeľne viac zrážal.</p>
<figure><img src="img/robin-citrat-predilucna-hemodiafiltracia-krvacanie.png" width="1920" height="1200" alt="Dialyzátor s arteriálnou a venóznou krvnou linkou."></figure>

<h2>Klinická otázka</h2>
<p>Pri vysokom riziku krvácania sa v praxi používa niekoľko postupov: dialýza bez heparínu s pravidelnými preplachmi fyziologickým roztokom, membrány s naviazaným heparínom, dialyzačný roztok obohatený o citrát, predilúcia, ktorá znižuje hemokoncentráciu v dialyzátore, a regionálna citrátová antikoagulácia, pri ktorej citrát viaže ionizovaný vápnik len v mimotelovom okruhu. Postupy sa líšia spoľahlivosťou, nárokmi na monitorovanie, prácou sestier aj cenou. Priamych randomizovaných porovnaní je málo a väčšinou ide o malé súbory z jedného centra. ROBIN do tejto skupiny patrí.</p>

<h2>Dizajn štúdie</h2>
<p>Išlo o randomizovanú kontrolovanú štúdiu jedného centra (registrácia NCT03562754), ktorá v rokoch 2019 a 2020 zaradila 60 pacientov s vysokým rizikom krvácania [1]. Riziko krvácania určoval nefrológ, abstrakt neuvádza objektívne kritériá. Väčšina pacientov (82 %) bola v chronickom programe intermitentnej hemodialýzy a 41 % malo arteriovenóznu fistulu.</p>
<ul>
  <li><strong>Citrátová skupina:</strong> intermitentná hemodialýza s regionálnou citrátovou antikoaguláciou na zariadení Prometheus, ktoré sa inak používa na mimotelovú podporu pečene.</li>
  <li><strong>Predilučná skupina:</strong> online hemodiafiltrácia na monitore 5008H s heparínom len v plniacom roztoku okruhu a s predilúciou, ktorej rýchlosť abstrakt uvádza ako 25 ml/min.</li>
</ul>
<p>Plánovaný výkon trval 4 hodiny. Primárnym ukazovateľom bola úspešná dialýza, definovaná ako výkon bez predčasného prerušenia. Sekundárne autori hodnotili adekvátnosť dialýzy (Kt/V), vizuálny stav membrány dialyzátora, náklady a organizačnú záťaž z pohľadu sestier.</p>

<h2>Výsledky</h2>
<p>Z citrátovej skupiny vyradili troch pacientov pre včasné zlyhanie cievneho prístupu alebo pre pretrvávajúcu perorálnu antikoaguláciu. Abstrakt neuvádza, či hlavná analýza zahŕňala všetkých randomizovaných pacientov.</p>
<div class="table-responsive" role="region" aria-label="Hlavné výsledky štúdie ROBIN" tabindex="0">
<table>
  <thead>
    <tr><th scope="col">Ukazovateľ</th><th scope="col">Citrát</th><th scope="col">Predilučná HDF</th><th scope="col">p</th></tr>
  </thead>
  <tbody>
    <tr><th scope="row">Dokončený štvorhodinový výkon</th><td>96 %</td><td>83 %</td><td>0,11</td></tr>
    <tr><th scope="row">Kt/V</th><td>1,69</td><td>1,61</td><td>0,27</td></tr>
    <tr><th scope="row">Priemerný prietok krvi</th><td>263 ml/min</td><td>294 ml/min</td><td>&lt; 0,001</td></tr>
    <tr><th scope="row">Vizuálne skóre zrážania v dialyzátore</th><td colspan="2">horšie pri predilučnej HDF</td><td>&lt; 0,01</td></tr>
  </tbody>
</table>
</div>
<p><small>Údaje z abstraktu pôvodnej práce [1].</small></p>
<p>Klinická tolerancia sa medzi skupinami nelíšila. Pri predilučnej hemodiafiltrácii abstrakt uvádza, že „2 z 5“ výkonov zlyhali po tretej hodine. Bez plného textu nie je jasné, k akému menovateľu sa údaj vzťahuje. Nemocničné náklady boli vyššie pri citráte, najmä pre väčšiu pracovnú záťaž sestier. Autori uzatvárajú, že citrátový postup je účinný a dobre tolerovaný, predilučná hemodiafiltrácia je však lacnejšia a jednoduchšia a pri výkone skrátenom na 3 hodiny podľa nich nesie len malé riziko zrážania.</p>

<h2>Ako čítať nevýznamný rozdiel</h2>
<p>Absolútny rozdiel v dokončení výkonu bol 13 percentuálnych bodov v prospech citrátu. Pri 60 pacientoch to na štatistickú významnosť nestačilo, štúdia však nebola navrhnutá na preukázanie rovnocennosti. Výsledok preto neznamená, že obe metódy sú rovnako spoľahlivé. Znamená len, že malý súbor rozdiel nepotvrdil ani nevylúčil. Smer výsledku podporuje aj horšie skóre zrážania pri predilučnom postupe, ktoré bolo štatisticky významné.</p>
<p>Podobné Kt/V napriek nižšiemu prietoku krvi pri citráte treba vykladať opatrne. Porovnávali sa dve odlišné techniky na odlišných prístrojoch a Kt/V pri hemodiafiltrácii nezachytáva celý prínos konvekcie. Nižší prietok krvi pri citráte môže súvisieť s protokolom dávkovania citrátu, abstrakt to však nerozoberá.</p>

<h2>Porovnanie s ďalšími dôkazmi</h2>
<p>Výsledky ROBIN zapadajú do staršej literatúry, podľa ktorej citrát spoľahlivo bráni zrážaniu okruhu a postupy bez citrátu a bez systémovej antikoagulácie častejšie končia predčasne.</p>
<ul>
  <li>V belgickej randomizovanej štúdii s 33 pacientmi s rizikom krvácania si zrážanie vyžiadalo predčasné ukončenie dialýzy v 39 % výkonov s heparínom potiahnutou membránou AN69ST, v 13 % pri citráte s dialyzačným roztokom obsahujúcim vápnik a v žiadnom výkone pri citráte s bezvápnikovým roztokom. Priemerné skóre zrážania bolo 2,7, 1,5 a 1,1 [2].</li>
  <li>V krížovej štúdii EvoCit s 26 pacientmi bola dialýza s heparínom naviazaným na membránu a s dialyzačným roztokom obsahujúcim 1,0 mmol/l citrátu bez systémovej antikoagulácie neinferiórna v Kt/V oproti systémovému heparínu. Predčasne sa však muselo ukončiť 4,2 % výkonov, kým so systémovým heparínom žiadny, a membrána sa viac zrážala [3].</li>
  <li>Pri stabilných pacientoch so zníženou dávkou dalteparínu pravidelné preplachy fyziologickým roztokom zrážanie nezmiernili. Všetky štyri úplne zrazené systémy sa vyskytli v dňoch s preplachmi [4]. Autori sami upozorňujú, že výsledok nemusí platiť pre pacientov bez antikoagulácie.</li>
</ul>
<p>Spoločné poučenie je, že stratégie bez systémovej antikoagulácie zvyčajne zachovajú dávku dialýzy, ale za cenu častejšieho zrážania a skrátených výkonov. Citrát toto riziko znižuje najviac, no vyžaduje protokol, monitorovanie a skúsený personál.</p>

<h2>Čo z toho vyplýva pre prax</h2>
<p>ROBIN nedáva dôvod meniť zavedený postup pracoviska, ktoré má s regionálnou citrátovou antikoaguláciou dobré skúsenosti. Pracovisku bez citrátového programu ukazuje, že predilučná online hemodiafiltrácia bez systémovej antikoagulácie je realizovateľná a lacnejšia alternatíva, s vedomím vyššieho rizika zrážania pri dlhšom výkone. Tento výklad je redakčný, nie odporúčanie štúdie.</p>
<ul>
  <li>Výber postupu závisí od dostupného prístroja, skúseností sestier s citrátom a od toho, či je predčasné ukončenie výkonu pre konkrétneho pacienta prijateľné.</li>
  <li>Citrát si vyžaduje sledovanie ionizovaného vápnika a pozornosť pri poruche funkcie pečene, pri ktorej môže citrát kumulovať.</li>
  <li>Návrh autorov skrátiť predilučný výkon na 3 hodiny štúdia priamo netestovala. Skrátenie zníži riziko zrážania, ale aj dávku dialýzy, čo pri opakovanom použití treba vyvážiť.</li>
</ul>

<h2>Limity</h2>
<ul>
  <li>Malý súbor z jedného centra a štúdia bez sily na preukázanie rovnocennosti.</li>
  <li>Riziko krvácania definoval lekár bez objektívnych kritérií, čo sťažuje prenos výsledkov.</li>
  <li>Traja pacienti boli po randomizácii vyradení len z citrátovej skupiny.</li>
  <li>Techniky sa nedajú zaslepiť a vizuálne skóre zrážania je subjektívne.</li>
  <li>Zariadenie Prometheus nie je bežný dialyzačný monitor, výsledky citrátovej skupiny preto nemusia platiť pre integrované citrátové moduly iných výrobcov.</li>
  <li>Abstrakt neuvádza krvácavé komplikácie ani to, ako výkon ovplyvnil ďalší priebeh choroby.</li>
  <li>Nákladová analýza vychádza z francúzskej nemocnice a do slovenských podmienok sa nedá preniesť priamo.</li>
</ul>

<h2>Záver</h2>
<p>V štúdii ROBIN sa citrátová antikoagulácia a predilučná hemodiafiltrácia bez systémovej antikoagulácie štatisticky nelíšili v dokončení štvorhodinového výkonu, citrát však mal o 13 percentuálnych bodov vyšší podiel dokončených výkonov a menej zrážania v dialyzátore. Predilučný postup bol lacnejší a jednoduchší. Výsledok podporuje oba postupy ako možnosti pri vysokom riziku krvácania, rovnocennosť však nedokazuje.</p>

<p><small><em>Článok je určený zdravotníckym pracovníkom. Nenahrádza individuálne klinické posúdenie ani platné odborné odporúčania.</em></small></p>

<h2>Literatúra</h2>
<ol>
  <li><em>Moranne O, Gerbal M, Chkair S, Cariou S, Prouvot J, Reboul P, Pambrun E, Chevallier T, Messikh Z. Intermittent Hemodialysis with Regional Citrate Anticoagulation versus Priming Heparin and Pre-Dilution HDF in Patients at Risk of Bleeding in Nephrology (The ROBIN Randomized Control Trial). Blood Purif. 2026;55(10):690-700. DOI: <a href="https://doi.org/10.1159/000552412" target="_blank" rel="noopener noreferrer">10.1159/000552412</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/43131398/" target="_blank" rel="noopener noreferrer">PubMed 43131398</a>.</em></li>
  <li><em>Evenepoel P, Dejagere T, Verhamme P, Claes K, Kuypers D, Bammens B, Vanrenterghem Y. Heparin-coated polyacrylonitrile membrane versus regional citrate anticoagulation: a prospective randomized study of 2 anticoagulation strategies in patients at risk of bleeding. Am J Kidney Dis. 2007;49(5):642-649. DOI: <a href="https://doi.org/10.1053/j.ajkd.2007.02.001" target="_blank" rel="noopener noreferrer">10.1053/j.ajkd.2007.02.001</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/17472846/" target="_blank" rel="noopener noreferrer">PubMed 17472846</a>.</em></li>
  <li><em>François K, De Clerck D, Tonnelier A, Cambier ML, Orlando C, Jochmans K, Cools W, Wissing KM. Dialyzer Performance During Hemodialysis Without Systemic Anticoagulation Using a Heparin-Grafted Dialyzer Combined With a Citrate-Enriched Dialysate: Results of the Randomized Crossover Noninferiority EvoCit Study. Am J Kidney Dis. 2022;79(1):79-87.e1. DOI: <a href="https://doi.org/10.1053/j.ajkd.2021.04.004" target="_blank" rel="noopener noreferrer">10.1053/j.ajkd.2021.04.004</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/33940113/" target="_blank" rel="noopener noreferrer">PubMed 33940113</a>.</em></li>
  <li><em>Sagedal S, Hartmann A, Osnes K, Bjørnsen S, Torremocha J, Fauchald P, Kofstad J, Brosstad F. Intermittent saline flushes during haemodialysis do not alleviate coagulation and clot formation in stable patients receiving reduced doses of dalteparin. Nephrol Dial Transplant. 2006;21(2):444-449. DOI: <a href="https://doi.org/10.1093/ndt/gfi203" target="_blank" rel="noopener noreferrer">10.1093/ndt/gfi203</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/16234293/" target="_blank" rel="noopener noreferrer">PubMed 16234293</a>.</em></li>
</ol>

<p><small><em>Poznámka k dôkazom: Plný text pôvodnej práce [1] nebol dostupný (stránka vydavateľa je za ochranou proti automatickému prístupu a práca nie je v PubMed Central). Všetky údaje o štúdii ROBIN preto pochádzajú z abstraktu. Záznam v PubMed neuvádza opravu ani stiahnutie (overené 8. 12. 2026). Údaje prác [2] až [4] sú prevzaté z ich abstraktov. Absolútny rozdiel 13 percentuálnych bodov je výpočet redakcie.</em></small></p>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'robin-citrat-predilucna-hemodiafiltracia-krvacanie',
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
