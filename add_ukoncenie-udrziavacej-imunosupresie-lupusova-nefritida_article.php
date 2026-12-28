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
    'title'        => 'Ukončenie udržiavacej imunosupresie pri lupusovej nefritíde: do dvoch rokov relapsujú asi traja z desiatich pacientov',
    'slug'         => 'ukoncenie-udrziavacej-imunosupresie-lupusova-nefritida',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'V dvoch štúdiách s úplným 24-mesačným sledovaním nastal po ukončení udržiavacej imunosupresie renálny relaps u 28,8 % pacientov. Noninferiorita voči pokračovaniu liečby sa nepreukázala.',
    'content'      => <<<'HTML'
<p>V dvoch štúdiách, ktoré všetkých pacientov sledovali 24 mesiacov, sa lupusová nefritída po plánovanom ukončení udržiavacej imunosupresie vrátila u 28,8 % z nich. Nová metaanalýza zároveň pripomína, že bezpečnosť ukončenia liečby sa v porovnaní s jej pokračovaním zatiaľ nepodarilo potvrdiť. [1]</p>
<p>Pre pacienta v dlhodobej remisii z toho nevyplýva doživotná imunosupresia. Vyplýva z toho, že o vysadení treba rozhodovať individuálne, neponáhľať sa s ním a po ňom pacienta naďalej sledovať.</p>
<figure>
<a href="img/ukoncenie-udrziavacej-imunosupresie-lupusova-nefritida.webp" rel="noopener noreferrer" target="_blank"><img src="img/ukoncenie-udrziavacej-imunosupresie-lupusova-nefritida.webp" alt="Polopriesvitný glomerulus v tyrkysovom svetle s jedným žeravým miestom v kapilárnej slučke, vedľa neho rad tabliet, ktorý sa postupne stráca." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná poloschematická scéna: glomerulus so zvyškovou aktivitou a postupné ukončovanie liečby. Nejde o mikroskopickú snímku ani o konkrétny liek.</figcaption>
</figure>
<h2>Čo metaanalýza spojila</h2>
<p>Young Ho Lee a Gwan Gyu Song vyhľadali do septembra 2026 štúdie dospelých s lupusovou nefritídou potvrdenou biopsiou, ktorí v remisii ukončili udržiavaciu imunosupresiu a boli sledovaní aspoň 12 mesiacov. Zaradili desať štúdií so 610 pacientmi. Istotu dôkazov hodnotili systémom GRADE. [1]</p>
<div class="table-responsive" role="region" aria-label="Renálny relaps po ukončení udržiavacej imunosupresie podľa dĺžky sledovania" tabindex="0">
<table>
<thead><tr><th scope="col">Súbor</th><th scope="col">Renálny relaps</th><th scope="col">Istota dôkazov</th></tr></thead>
<tbody>
<tr><th scope="row">Dve štúdie s úplným 24-mesačným sledovaním</th><td>28,8 % (95 % IS 19,9 až 39,6 %)</td><td>nízka</td></tr>
<tr><th scope="row">Jedna 12-mesačná štúdia</th><td>7,7 % (1 z 13 pacientov)</td><td>neuvedená v abstrakte</td></tr>
<tr><th scope="row">Sedem kohort, priemer alebo medián sledovania 4 až 14 rokov</th><td>20,0 % (95 % IS 13,6 až 28,5 %)</td><td>veľmi nízka</td></tr>
</tbody>
</table>
</div>
<p><small>IS: interval spoľahlivosti. Zdroj: [1].</small></p>
<p>Na prvý pohľad vyzerá dlhodobý výsledok lepšie než dvojročný. Taký záver by bol chybný. Dlhodobé kohorty sú iné štúdie s inými pacientmi, rozdielnou dĺžkou sledovania a výraznou heterogenitou (I² 76,7 %). Udávajú hrubý podiel relapsov, ktorý nezohľadňuje čas sledovania jednotlivých osôb. Kumulatívne riziko relapsu u tých istých pacientov s časom klesnúť nemôže. [1]</p>
<h2>Jediné priame porovnanie: WIN-Lupus</h2>
<p>Renálny relaps v oboch ramenách uvádzala iba jedna randomizovaná štúdia: 27,3 % po ukončení liečby a 12,5 % pri pokračovaní, pomer rizík 2,18 (95 % IS 0,84 až 5,65). [1] Tieto hodnoty zodpovedajú francúzskej štúdii WIN-Lupus. [2]</p>
<p>WIN-Lupus zaradila pacientov s proliferatívnou lupusovou nefritídou po dvoch až troch rokoch udržiavacej liečby azatioprínom alebo mofetil-mykofenolátom, v remisii a s podávaným hydroxychlorochínom. Imunosupresiu v jednej skupine postupne znižovali a počas troch mesiacov ukončili. Hydroxychlorochín pokračoval v oboch skupinách. [2]</p>
<p>Proliferatívna nefritída sa vrátila u 12 zo 44 pacientov po ukončení a u 5 zo 40 pri pokračovaní liečby. Rozdiel bol 14,8 percentuálneho bodu (95 % IS mínus 1,9 až 31,5). Ťažké vzplanutie lupusu, renálne alebo extrarenálne, malo 14 zo 44 oproti 5 zo 40 pacientov (p = 0,035). [2]</p>
<p>Štúdia mala zaradiť 200 pacientov, randomizovala však 96. Výsledok preto treba čítať presne: noninferiorita ukončenia liečby sa nepreukázala a nadradenosť pokračovania pri renálnom relapse tiež nie. „Nepreukázaný rozdiel“ tu neznamená rovnakú bezpečnosť. Interval spoľahlivosti pripúšťa aj výrazne vyššie riziko po vysadení. [2]</p>
<h2>Kto má nižšie riziko?</h2>
<p>V metaanalýze súviselo s nižším rizikom pokračovanie v antimalarickej liečbe, dlhšia udržiavacia liečba alebo remisia a vyšší vek. Tieto analýzy sú prieskumné, s nízkou až veľmi nízkou istotou. Nemožno z nich zostaviť skóre, podľa ktorého by sa dala liečba bezpečne ukončiť. [1]</p>
<p>Iný prístup sa opiera o opakovanú biopsiu. V prospektívnej kohorte 75 pacientov s proliferatívnou nefritídou, liečených najmenej 42 mesiacov a s klinickou odpoveďou aspoň 12 mesiacov, ukončili liečbu iba pri nulovom indexe histologickej aktivity. Počas priemerne 50 mesiacov relapsovalo sedem pacientov. Kreatinín, proteinúria, komplement ani protilátky proti dvojvláknovej DNA nepredpovedali, kto bude mať biopsiu bez aktivity. [3] Kohorta nemala randomizovanú kontrolnú skupinu a pochádzala zo skúseného pracoviska.</p>
<h2>Odporúčania</h2>
<p>KDIGO 2024 uvádza v praktickom bode 10.2.3.2.4, že celkové trvanie úvodnej a kombinovanej udržiavacej imunosupresie pri proliferatívnej lupusovej nefritíde má byť najmenej 36 mesiacov. Hydroxychlorochín alebo rovnocenné antimalarikum odporúča všetkým pacientom so systémovým lupusom vrátane lupusovej nefritídy, ak nie je kontraindikované (1C). [4] Odporúčania EULAR z roku 2023 uvádzajú cieľovú dávku hydroxychlorochínu 5 mg/kg skutočnej telesnej hmotnosti denne s ohľadom na riziko vzplanutia a retinálnej toxicity. [5]</p>
<p>Tridsaťšesť mesiacov je spodná hranica, nie termín, po ktorom sa má liečba automaticky ukončiť.</p>
<h2>Ako výsledky použiť v ambulancii</h2>
<p>Nasledujúce body sú klinickou interpretáciou uvedených prác, nie overeným algoritmom. Pred rozhovorom o ukončení imunosupresie má zmysel zodpovedať päť otázok:</p>
<ol>
<li>Trvala liečba spolu aspoň 36 mesiacov a ako dlho je pacient v úplnej, nie iba čiastočnej odpovedi?</li>
<li>Užíva hydroxychlorochín skutočne pravidelne a môže v ňom pokračovať?</li>
<li>Je lupus pokojný aj mimo obličiek? V štúdii WIN-Lupus boli po vysadení častejšie ťažké vzplanutia, ak sa renálne a extrarenálne počítali spolu. [2]</li>
<li>Akú rezervu má pacient? Relaps pri eGFR 35 ml/min/1,73 m² má iné dôsledky ako relaps pri zachovanej filtrácii. Štúdia WIN-Lupus nezaraďovala pacientov s eGFR pod 30 ml/min/1,73 m². [2]</li>
<li>Zmenila by rozhodnutie opakovaná biopsia a súhlasí s ňou pacient?</li>
</ol>
<p>Pri voľbe postupu zavážia aj infekcie, nežiaduce účinky, plánované tehotenstvo a skúsenosť pacienta s predchádzajúcim relapsom. Ak sa liečba ukončí, vyšetrenie moču s kvantifikáciou proteinúrie, kreatinínu, komplementu a protilátok patrí do pravidelného plánu. V štúdii WIN-Lupus nastal relaps po ukončení liečby v mediáne po 9 mesiacoch, polovica relapsov teda prišla až neskôr. [2]</p>
<h2>Obmedzenia</h2>
<p>Metaanalýzu sme mali k dispozícii vo forme abstraktu, bez zoznamu zaradených štúdií a podrobných kritérií remisie. Dvojročný odhad stojí na dvoch štúdiách. Či výsledky platia aj pre pacientov liečených belimumabom alebo inhibítorom kalcineurínu, z abstraktu nevyplýva. [1]</p>
<h2>Záver</h2>
<p>Po ukončení udržiavacej imunosupresie treba do dvoch rokov počítať s renálnym relapsom približne u troch z desiatich pacientov. Ukončenie prichádza do úvahy u starostlivo vybraného človeka v dlhej remisii, s pokračujúcim hydroxychlorochínom a dohodnutým sledovaním. Tvrdiť, že je rovnako bezpečné ako pokračovanie liečby, dnešné dôkazy nedovoľujú.</p>
<hr>
<p><em>Text je určený zdravotníckym pracovníkom. Nenahrádza individuálne klinické rozhodnutie, platné odporúčania ani aktuálny súhrn charakteristických vlastností lieku.</em></p>
<h2>Literatúra</h2>
<ol>
<li><small><em>Young Ho Lee, Gwan Gyu Song. Renal relapse after immunosuppression withdrawal in lupus nephritis: a meta-analysis. Journal of Nephrology. Online 22. 12. 2026, pred zaradením do čísla časopisu. <a href="https://doi.org/10.1093/joneph/aajag319" target="_blank" rel="noopener noreferrer">DOI 10.1093/joneph/aajag319</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43226075/" target="_blank" rel="noopener noreferrer">PubMed 43226075</a> · <a href="https://academic.oup.com/joneph/advance-article/doi/10.1093/joneph/aajag319/9269720" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Noemie Jourde-Chiche, Nathalie Costedoat-Chalumeau, Karine Baumstarck, Anderson Loundou, Laurence Bouillet, Stéphane Burtey, Valérie Caudwell, Laurent Chiche, Lionel Couzi, Laurent Daniel, Christophe Deligny, Bertrand Dussol, Stanislas Faguer, Pierre Gobert, Guillaume Gondran, Antoine Huart, Aurélie Hummel, Emilie Kalbacher, Alexandre Karras, Marc Lambert, Véronique Le Guern, Ludivine Lebourg, Sandrine Loubière, Hélène Maillard-Lefebvre, François Maurier, Micheline Pha, Viviane Queyrel, Philippe Remy, Françoise Sarrot-Reynauld, David Verhelst, Eric Hachulla, Zahir Amoura, Eric Daugas, WIN-Lupus study group. Weaning of maintenance immunosuppressive therapy in lupus nephritis (WIN-Lupus): results of a multicentre randomised controlled trial. Annals of the Rheumatic Diseases. 2022, 81(10), 1420 až 1427. <a href="https://doi.org/10.1136/annrheumdis-2022-222435" target="_blank" rel="noopener noreferrer">DOI 10.1136/annrheumdis-2022-222435</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35725295/" target="_blank" rel="noopener noreferrer">PubMed 35725295</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0003496724184427" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Ana Malvar, Valeria Alberton, Bruno Lococo, Matias Ferrari, Pamela Delgado, Haikady N Nagaraja, Brad H Rovin. Kidney biopsy-based management of maintenance immunosuppression is safe and may ameliorate flare rate in lupus nephritis. Kidney International. 2020, 97(1), 156 až 162. <a href="https://doi.org/10.1016/j.kint.2019.07.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2019.07.018</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31685314/" target="_blank" rel="noopener noreferrer">PubMed 31685314</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253819308166" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) Lupus Nephritis Work Group. KDIGO 2024 Clinical Practice Guideline for the management of LUPUS NEPHRITIS. Kidney International. 2024, 105(1S), S1 až S69. <a href="https://doi.org/10.1016/j.kint.2023.09.002" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.09.002</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38182286/" target="_blank" rel="noopener noreferrer">PubMed 38182286</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253823006270" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Antonis Fanouriakis, Myrto Kostopoulou, Jeanette Andersen, Martin Aringer, Laurent Arnaud, Sang-Cheol Bae, John Boletis, Ian N Bruce, Ricard Cervera, Andrea Doria, Thomas Dörner, Richard A Furie, Dafna D Gladman, Frederic A Houssiau, Luís Sousa Inês, David Jayne, Marios Kouloumas, László Kovács, Chi Chiu Mok, Eric F Morand, Gabriella Moroni, Marta Mosca, Johanna Mucke, Chetan B Mukhtyar, György Nagy, Sandra Navarra, Ioannis Parodis, José M Pego-Reigosa, Michelle Petri, Bernardo A Pons-Estel, Matthias Schneider, Josef S Smolen, Elisabet Svenungsson, Yoshiya Tanaka, Maria G Tektonidou, Yk Onno Teng, Angela Tincani, Edward M Vital, Ronald F van Vollenhoven, Chris Wincup, George Bertsias, Dimitrios T Boumpas. EULAR recommendations for the management of systemic lupus erythematosus: 2023 update. Annals of the Rheumatic Diseases. 2024, 83(1), 15 až 29. <a href="https://doi.org/10.1136/ard-2023-224762" target="_blank" rel="noopener noreferrer">DOI 10.1136/ard-2023-224762</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37827694/" target="_blank" rel="noopener noreferrer">PubMed 37827694</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0003496724003868" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
<h3>Poznámka k dôkazom</h3>
<p>Metaanalýzu [1] a práce [3, 5] sme overili podľa abstraktov, štúdiu WIN-Lupus [2] podľa voľne dostupného plného textu a odporúčanie KDIGO [4] priamo v dokumente usmernenia. Plný text metaanalýzy nebol dostupný.</p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=vysadenie-glukokortikoidov-lupus-lupusova-nefritida">Kedy možno vysadiť glukokortikoidy pri lupuse a lupusovej nefritíde?</a></li>
<li><a href="article.php?slug=kdigo-2024-lupusova-nefritida-klinicka-prax">Ako aplikovať odporúčania KDIGO 2024 pre lupusovú nefritídu v klinickej praxi</a></li>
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
    'log_prefix' => 'add_ukoncenie-udrziavacej-imunosupresie-lupusova-nefritida_article',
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
