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
    'title'        => 'Kardiologická rehabilitácia po srdcovej príhode u dialyzovaných: nižšia mortalita vo francúzskom registri, príčinnosť zostáva otvorená',
    'slug'         => 'kardiologicka-rehabilitacia-dialyza-mortalita-rein',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Vo francúzskom registri súvisel začiatok kardiologickej rehabilitácie do 90 dní po kardiálnej hospitalizácii s nižšou mortalitou dialyzovaných (HR 0,77). Rehabilitácia sa začala len po 4,2 % hospitalizácií.',
    'content'      => <<<'HTML'
<p>Dialyzovaní pacienti, ktorí do 90 dní od prijatia pre koronárnu chorobu alebo výkon na srdcovej chlopni začali kardiologickú rehabilitáciu, mali vo francúzskom registri nižšiu celkovú mortalitu ako pacienti bez rehabilitácie. Upravený pomer hazardov bol 0,77. Ide o observačný výsledok, hoci získaný metódou, ktorá sa usiluje napodobniť randomizovanú štúdiu. [1]</p>
<p>Rovnako dôležitý je druhý údaj. Rehabilitácia sa v danom čase začala len po 4,2 % vhodných hospitalizácií. Štúdia tak ukazuje na postup, ktorý sa u dialyzovaných takmer nepoužíva, a súčasne pripomína, že malá skupina rehabilitovaných môže byť veľmi vybraná. [1]</p>
<figure>
<a href="img/kardiologicka-rehabilitacia-dialyza-mortalita-rein.webp" rel="noopener noreferrer" target="_blank"><img src="img/kardiologicka-rehabilitacia-dialyza-mortalita-rein.webp" alt="Polopriesvitné ľudské srdce a predlaktie s cievami v popredí, v pozadí bicyklový ergometer v tichej rehabilitačnej miestnosti." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná poloschematická scéna: srdce, cievy predlaktia a bicyklový ergometer. Nejde o snímku konkrétneho pacienta ani pracoviska.</figcaption>
</figure>
<h2>Ako štúdia vznikla</h2>
<p>Autori prepojili francúzsky register zlyhania obličiek REIN s národnou databázou zdravotnej starostlivosti SNDS. Zaradili dialyzovaných pacientov vo veku 18 až 80 rokov, ktorých v rokoch 2009 až 2023 hospitalizovali pre koronárnu chorobu alebo intervenciu na chlopni. Primárnym ukazovateľom bola celková mortalita do piatich rokov, sekundárnym závažné kardiovaskulárne príhody (MACE). [1]</p>
<p>Porovnať „rehabilitovaných“ s „nerehabilitovanými“ priamo by bolo zavádzajúce. Kto rehabilitáciu začne po dvoch mesiacoch, musel tie dva mesiace prežiť, a rehabilitovaná skupina by tak získala náskok, ktorý s cvičením nesúvisí. Autori preto použili emuláciu cieľovej štúdie s postupom klonovania, cenzurovania a váženia. Každú hospitalizáciu pacienta, ktorý dovtedy rehabilitáciu neabsolvoval, hodnotili ako samostatnú emulovanú štúdiu: začiatok rehabilitácie do 90 dní oproti stratégii bez jej začatia. [1]</p>
<p>Tento postup rieši načasovanie. Neodstraňuje však rozdiely medzi pacientmi, ktoré databáza nezachytáva.</p>
<h2>Výsledky</h2>
<p>Do analýzy vstúpilo 18 941 pacientov s 26 120 hodnotenými hospitalizáciami. Rehabilitáciu do 90 dní začalo 1 085 z nich, teda 5,7 % pacientov. [1]</p>
<div class="table-responsive" role="region" aria-label="Mortalita a kardiovaskulárne príhody podľa začatia kardiologickej rehabilitácie" tabindex="0">
<table>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">Neupravený HR (95 % IS)</th><th scope="col">Upravený HR (95 % IS)</th></tr></thead>
<tbody>
<tr><th scope="row">Celková mortalita</th><td>0,74 (0,68 až 0,79)</td><td>0,77 (0,71 až 0,83)</td></tr>
<tr><th scope="row">Závažné kardiovaskulárne príhody</th><td>0,74 (0,65 až 0,82)</td><td>0,76 (0,67 až 0,85)</td></tr>
</tbody>
</table>
</div>
<p><small>HR: pomer hazardov, IS: interval spoľahlivosti. Hodnoty pod 1 svedčia v prospech rehabilitácie. Zdroj: [1].</small></p>
<p>Rehabilitovaní boli mladší, častejšie muži, kratšie dialyzovaní, mali menej pridružených chorôb a častejšie podstúpili výkon na chlopni. Už tento opis naznačuje, že na rehabilitáciu sa dostávali pacienti s lepšou východiskovou prognózou. Absolútne riziká úmrtia abstrakt neuvádza, preto z neho nemožno vypočítať počet pacientov, ktorých treba rehabilitovať, aby sa predišlo jednému úmrtiu. [1]</p>
<h2>Zapadá výsledok do starších údajov?</h2>
<p>Smer súvislosti nie je nový. V americkej kohorte 6 215 pacientov, ktorí začali hemodialýzu a v rokoch 1998 až 2002 podstúpili aortokoronárny bypass, bola rehabilitácia spojená s o 35 % nižším rizikom úmrtia z akejkoľvek príčiny a o 36 % nižším rizikom kardiálneho úmrtia. Aj vtedy ju absolvovala iba desatina pacientov, menej často ľudia s nižším príjmom a vo veku od 65 rokov aj ženy a pacienti čiernej pleti. [2] Nadväzujúca analýza 4 324 pacientov odhadla za 42 mesiacov prírastok života 76 dní. [3]</p>
<p>Všetky tri práce sú observačné. Ak sa na rehabilitáciu opakovane vyberajú zdatnejší pacienti, opakovane vyjde aj podobný výsledok. Zhoda medzi nimi preto príčinný účinok nepotvrdzuje.</p>
<p>Randomizované dôkazy máme pre koronárnu chorobu vo všeobecnosti. Aktualizovaný prehľad Cochrane z roku 2026 zahrnul 107 štúdií s 26 886 účastníkmi. Pri sledovaní 6 až 12 mesiacov rehabilitácia založená na cvičení znížila výskyt infarktu myokardu (pomer rizík 0,72; 95 % IS 0,54 až 0,95) a pravdepodobne aj počet hospitalizácií (0,65; 0,51 až 0,82). Účinok na celkovú mortalitu bol menší a na hranici štatistickej významnosti (0,86; 0,74 až 1,00). [4]</p>
<p>Relatívny pokles mortality u dialyzovaných, približne o 23 %, je teda väčší než odhad z randomizovaných štúdií v bežnej populácii. Dĺžka sledovania aj populácia sa líšia a priame porovnanie nie je možné. Väčší účinok v observačných údajoch však skôr nabáda k opatrnosti než k nadšeniu.</p>
<h2>Čo výsledok nehovorí</h2>
<ul>
<li><strong>Nedokazuje, že rozdiel spôsobila rehabilitácia.</strong> Funkčnú zdatnosť, krehkosť, motiváciu či rodinnú podporu administratívne údaje zachytávajú len čiastočne, ak vôbec.</li>
<li><strong>Neurčuje účinný program.</strong> Dostupný abstrakt neopisuje náplň, intenzitu ani počet jednotiek a neuvádza, koľko pacientov program dokončilo.</li>
<li><strong>Nevzťahuje sa na každého dialyzovaného.</strong> Štúdia hodnotila obdobie po koronárnej alebo chlopňovej hospitalizácii a nezahŕňala pacientov starších ako 80 rokov.</li>
<li><strong>Nehodnotí cvičenie počas dialýzy.</strong> To je iný zásah s inými dôkazmi. Prebiehajúca štúdia TICKERS-HD má zistiť, či 12 týždňov bicyklovania počas hemodialýzy zmierni dialýzou navodené poruchy kontraktility myokardu; plánovaný počet účastníkov je 160. [5]</li>
</ul>
<h2>Význam pre slovenskú dialyzačnú prax</h2>
<p>Nasleduje klinická interpretácia, nie odporúčanie vyplývajúce zo štúdie. Samotná dialýza by nemala byť dôvodom, prečo sa o kardiologickej rehabilitácii po infarkte, revaskularizácii alebo výkone na chlopni vôbec neuvažuje. Dialyzačné stredisko vidí pacienta krátko po prepustení, preto môže chýbajúce odporúčanie zachytiť a prebrať s kardiológom.</p>
<p>Pri plánovaní treba počítať s dialyzačnými dňami, únavou po výkone, medzidialyzačným prírastkom hmotnosti, tlakom krvi, kaliémiou a ochranou cievneho prístupu. O vhodnosti a intenzite záťaže rozhoduje kardiologické vyšetrenie. Zaujímavý je aj jednoduchý audit: u koľkých pacientov strediska sa po kardiálnej hospitalizácii rehabilitácia zvažovala a čo jej bránilo.</p>
<p>Ani priaznivejší pomer hazardov nenahrádza odpoveď pacienta na otázku, či dokáže popri troch dialýzach týždenne dochádzať na ďalší program. Bez riešenia dopravy a rozvrhu zostane aj správne odporúčanie nevyužité.</p>
<h2>Záver</h2>
<p>Začatie kardiologickej rehabilitácie do 90 dní od kardiálnej hospitalizácie súviselo u dialyzovaných s nižšou mortalitou a nižším rizikom kardiovaskulárnych príhod. Dôkaz stačí na to, aby sa rehabilitácia u vhodného pacienta aktívne zvážila. Na tvrdenie, že mu predĺži život, by bola potrebná randomizovaná štúdia.</p>
<hr>
<p><em>Text je určený zdravotníckym pracovníkom. Nenahrádza individuálne klinické rozhodnutie, platné odporúčania ani aktuálny súhrn charakteristických vlastností lieku.</em></p>
<h2>Literatúra</h2>
<ol>
<li><small><em>Stéphane Roueff, Alexandre Panico, Cécile Couchoud, Bénédicte Sautenet, Marie Buzzi, Marie-Christine Iliou, Hélène Lazareth, Adrien Flahault. Cardiac Rehabilitation after Cardiovascular Hospitalization is Associated with Better Survival in Dialysis Patients in a Target Trial Emulation. Clinical Journal of the American Society of Nephrology. Online 22. 12. 2026, pred zaradením do čísla časopisu. <a href="https://doi.org/10.2215/CJN.0000001293" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.0000001293</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43237258/" target="_blank" rel="noopener noreferrer">PubMed 43237258</a> · <a href="https://www.ovid.com/10.2215/CJN.0000001293" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Nancy G Kutner, Rebecca Zhang, Yijian Huang, Charles A Herzog. Cardiac rehabilitation and survival of dialysis patients after coronary bypass. Journal of the American Society of Nephrology. 2006, 17(4), 1175 až 1180. <a href="https://doi.org/10.1681/ASN.2005101027" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.2005101027</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/16481413/" target="_blank" rel="noopener noreferrer">PubMed 16481413</a> · <a href="https://www.ovid.com/10.1681/ASN.2005101027" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Yijian Huang, Rebecca Zhang, Steven D Culler, Nancy G Kutner. Costs and effectiveness of cardiac rehabilitation for dialysis patients following coronary bypass. Kidney International. 2008, 74(8), 1079 až 1084. <a href="https://doi.org/10.1038/ki.2008.381" target="_blank" rel="noopener noreferrer">DOI 10.1038/ki.2008.381</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/18650790/" target="_blank" rel="noopener noreferrer">PubMed 18650790</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253815534777" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Grace Dibben, Frederique Bg de Vries, James Faulkner, Neil Oldridge, Karen Rees, Niels A Stens, Dick Thijssen, David R Thompson, Ann-Dorthe Zwisler, Rod S Taylor. Exercise-based cardiac rehabilitation for coronary heart disease. Cochrane Database of Systematic Reviews. 2026, 9(9), CD001800. <a href="https://doi.org/10.1002/14651858.CD001800.pub5" target="_blank" rel="noopener noreferrer">DOI 10.1002/14651858.CD001800.pub5</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42754260/" target="_blank" rel="noopener noreferrer">PubMed 42754260</a> · <a href="https://www.cochranelibrary.com/cdsr/doi/10.1002/14651858.CD001800.pub5/full" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Paul N Bennett, Jarrin D Penny, Christopher W McIntyre, Jessica Vanderlinden, Megan S Borkum, Gisell Castillo, David Collister, Bonnie Corradetti, Todd A Duhamel, Haley Farion, Emilie Ford, Eric Garcia, Ruth Getachew, Shilpanjali Jesudason, Mercedeh Kiaii, Richard Le Leu, Justin Presseau, Claudio Rigatto, Ashley K Seitz, Mitra Shirazi, Anita Soni, Krista Stewart, Brett Tarca, Karthik Tennankore, Nancy Verdin, Reid Whitlock, Ken Wilund, Stephanie Thompson, Jennifer M MacRae, Clara Bohm. Randomized Controlled Trial of Intradialytic Cycling as Kidney Exercise Rehabilitation for Cardiac Stunning in Hemodialysis (TICKERS_HD): A Clinical Research Protocol. Canadian Journal of Kidney Health and Disease. 2026, 13, 20543581251391112. <a href="https://doi.org/10.1177/20543581251391112" target="_blank" rel="noopener noreferrer">DOI 10.1177/20543581251391112</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41555861/" target="_blank" rel="noopener noreferrer">PubMed 41555861</a> · <a href="https://journals.sagepub.com/doi/10.1177/20543581251391112" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
<h3>Poznámka k dôkazom</h3>
<p>Hlavnú štúdiu [1] a práce [2, 3, 5] sme overili podľa abstraktov v databáze PubMed, prehľad Cochrane [4] podľa jeho abstraktu. Plný text hlavnej štúdie nebol dostupný.</p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=cvicenie-pocas-hemodialyzy-mortalita-hospitalizacie">Cvičenie počas hemodialýzy, mortalita a hospitalizácie</a></li>
<li><a href="article.php?slug=bicyklovanie-pocas-hemodialyzy-depresia-uzkost-spanok">Bicyklovanie počas hemodialýzy zmiernilo depresívne príznaky, úzkosť a poruchy spánku, dialyzačnú dávku nezvýšilo</a></li>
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
    'log_prefix' => 'add_kardiologicka-rehabilitacia-dialyza-mortalita-rein_article',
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
