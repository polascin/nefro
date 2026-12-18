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
    'title'        => 'Mikroplasty a polysulfón v krvi pri hemodialýze: pilotná štúdia',
    'slug'         => 'mikroplasty-polysulfon-krv-hemodialyza-pilotna-studia',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Pilotná štúdia s 24 pacientmi na hemodialýze opísala v krvi po dialýze polysulfón z dialyzačnej membrány. Pacienti mali viac polystyrénu než zdravé kontroly. Ide o hypotézy, nie dôvod meniť prax.',
    'content'      => <<<'HTML'
<p>Pilotná štúdia z Číny merala mikroplasty v krvi 24 pacientov liečených udržiavacou hemodialýzou pred jednou procedúrou a po nej a porovnala ich s ôsmimi zdravými dobrovoľníkmi. Autori po prvý raz opísali v krvi polysulfón, materiál dialyzačnej membrány, a to najmä vo vzorkách po dialýze v jednej zo skupín. U zdravých ľudí ho nenašli. Pacienti na dialýze mali už pred procedúrou častejšie a vo vyšších koncentráciách viaceré bežné mikroplasty, po korekcii na mnohonásobné porovnávanie však zostal významný iba rozdiel pri polystyréne.</p>
<p>Práca, ktorú publikovali Ru-Yu Tan, Hui-Xin Bi a spoluautori v časopise Nephrology Dialysis Transplantation, otvára novú tému biokompatibility: či sa z dialyzačných pomôcok môžu do krvi uvoľňovať čiastočky materiálu. Ide o hypotézu založenú na malom súbore, nie o dôkaz poškodenia zdravia. Zmeny koncentrácií počas procedúry sa líšili podľa polyméru, dialyzátora aj metódy a autori ich sami označujú za generujúce hypotézy.</p>
<figure>
<img src="img/mikroplasty-polysulfon-krv-hemodialyza-pilotna-studia.png" alt="Ilustračná scéna priečneho rezu dutými vláknami dialyzátora s červenými krvinkami a niekoľkými drobnými lesklými čiastočkami v prúde krvi." width="1600" height="1000">
<figcaption>
Ilustračná poloschematická scéna dutých vlákien dialyzátora a krvného prúdu. Veľkosť a množstvo čiastočiek nezodpovedajú meraniam ani konkrétnemu výrobku.
</figcaption>
</figure>
<h2>Prečo sa mikroplasty skúmajú aj v nefrológii</h2>
<p>Mikroplasty sú čiastočky plastov menšie ako 5 mm, nanoplasty sú ešte o niekoľko rádov menšie. Človek ich prijíma potravou, vodou a vdychovaním. Prospektívna multicentrická observačná štúdia v časopise New England Journal of Medicine, ktorú publikovali Raffaele Marfella a spoluautori, našla polyetylén v karotickom pláte u 150 z 257 sledovaných pacientov po karotickej endarterektómii. Pacienti s mikroplastmi a nanoplastmi v pláte mali počas priemerne 34 mesiacov vyššie riziko zloženého ukazovateľa infarktu myokardu, cievnej mozgovej príhody alebo smrti (pomer rizík 4,53; 95 % interval spoľahlivosti 2,00 až 10,27). Išlo o asociáciu, nie o dôkaz kauzality. [2]</p>
<p>Pacienti liečení dialýzou sú pri tejto téme osobitnou skupinou. Ich krv prichádza do kontaktu s plastovými hadičkami, dialyzačnou membránou a ďalšími súčasťami okruhu niekoľko hodín trikrát týždenne. Kara a spoluautori našli mikroplasty, prevažne vlákna polyetylénu, polyvinylchloridu a etylénvinylacetátu, vo všetkých 30 analyzovaných vzorkách hemodialyzačných a peritoneálnodialyzačných roztokov. Odhadovaná týždenná expozícia bola pri peritoneálnej dialýze vyššia. Obličky zároveň prispievajú k vylučovaniu mnohých látok, a pri ich zlyhaní sa môže meniť aj bilancia drobných čiastočiek. Či sa to týka mikroplastov, zatiaľ nevieme. [3]</p>
<h2>Ako bola štúdia navrhnutá</h2>
<p>Do pilotnej štúdie v reálnej praxi zaradili 24 pacientov na udržiavacej hemodialýze, po ôsmich v troch skupinách: hemodialýza s dialyzátorom značky Fresenius, hemodialýza s dialyzátorom značky Weigao a hemodiafiltrácia s dialyzátorom Weigao. Kontrolnú skupinu tvorilo osem zdravých dobrovoľníkov. Metódou pyrolýznej plynovej chromatografie s hmotnostnou spektrometriou merali 13 bežných mikroplastov z prostredia. Pre polysulfón vyvinuli cielenú metódu stanovenia. Krv odobrali pred dialýzou a po nej. [1]</p>
<p>Pyrolýzna metóda určuje hmotnosť jednotlivých polymérov vo vzorke, nie počet a veľkosť čiastočiek. Je citlivá, no náchylná na kontamináciu pri odbere a spracovaní. Spôsob kontroly kontaminácie, napríklad slepé vzorky, abstrakt neopisuje, hoci pri tejto metodike je rozhodujúci. [1]</p>
<h2>Výsledky</h2>
<p>Polysulfón autori zachytili najmä vo vzorkách po dialýze v skupine hemodialýzy s dialyzátorom Weigao a u zdravých kontrol ho nezistili. To podporuje predpoklad, že pochádza z pomôcky. Pri východiskových vzorkách mali pacienti na dialýze častejšie a vo vyšších koncentráciách väčšinu sledovaných mikroplastov. Po korekcii na mieru falošných objavov zostal významný iba rozdiel pri polystyréne (q = 0,002). [1]</p>
<p>Zmeny počas jednej procedúry sa líšili podľa polyméru. Pokles polystyrénu, polypropylénu a polyetylénu sa častejšie objavoval pri dialyzátoroch Fresenius a pri hemodiafiltrácii. Polyvinylchlorid sa v troch skupinách menil nekonzistentne. Klesajúci trend polyamidu 66 bol prítomný iba pri hemodiafiltrácii. Abstrakt neuvádza absolútne koncentrácie ani veľkosť zmien. [1]</p>
<h2>Ako výsledky čítať</h2>
<p>Najdôležitejšie zistenie je metodické: cielenou metódou sa dá zachytiť polysulfón v krvi a jeho výskyt po dialýze naznačuje, že sa materiál membrány môže uvoľňovať. Polysulfón je pritom súčasťou mnohých dialyzačných membrán. Výskyt hlavne v jednej skupine môže súvisieť s konkrétnym výrobkom, výrobnou šaržou, prípravou dialyzátora pred procedúrou, ale aj s náhodou pri ôsmich pacientoch. Porovnávanie výrobcov z takéhoto súboru nie je možné. [1]</p>
<p>Pokles niektorých mikroplastov po hemodiafiltrácii by teoreticky mohol súvisieť s konvekčným odstraňovaním alebo adsorpciou na membránu. Pri ôsmich pacientoch v skupine, bez štatistického porovnania so zmenou v iných skupinách a bez údajov o veľkosti čiastočiek však nemožno tvrdiť, že hemodiafiltrácia mikroplasty z krvi odstraňuje. Zmeny koncentrácie počas procedúry môže ovplyvniť aj hemokoncentrácia pri ultrafiltrácii. Či ich autori korigovali, abstrakt neuvádza. [1]</p>
<p>Vyššie východiskové koncentrácie u pacientov na dialýze sa dajú vysvetliť viacerými spôsobmi: expozíciou počas opakovaných procedúr, inou stravou a liekmi, zhoršenou bariérou čreva alebo zníženým vylučovaním obličkami. Štúdia tieto mechanizmy nerozlišuje. Nič nevieme ani o tom, či namerané koncentrácie majú klinický význam. Štúdia nesledovala zápal, kardiovaskulárne príhody ani iné klinické výsledky. [1, 4]</p>
<h2>Čo z toho vyplýva pre prax</h2>
<p>Pre dialyzačné stredisko z práce nevyplýva zmena výberu dialyzátora ani metódy. Výsledky z 24 pacientov a ôsmich kontrol nedovoľujú porovnávať výrobcov ani odporúčať hemodiafiltráciu z dôvodu mikroplastov. Rozhodovanie o dialyzátore a metóde sa naďalej riadi dôkazmi o klinických výsledkoch, biokompatibilite a dostupnosti.</p>
<p>Pre pacientov, ktorí sa na mikroplasty pýtajú, je vhodné vysvetliť, že ide o novú oblasť výskumu, v ktorej zatiaľ nevieme, či namerané množstvá škodia. Dialýza je pre nich nevyhnutná liečba a jej prínos je jednoznačný. Nemá zmysel vzbudzovať obavy, ktoré dôkazy zatiaľ nepodporujú.</p>
<p>Pre výskum a priemysel práca naznačuje potrebu štandardizovaných metód merania s kontrolou kontaminácie, väčších súborov s opakovanými meraniami a testovania uvoľňovania čiastočiek z dialyzačných pomôcok ako súčasti hodnotenia biokompatibility. Prehľad o účinkoch mikroplastov a nanoplastov na obličky publikovaný v roku 2026 v časopise Nephrology Dialysis Transplantation zhŕňa doterajšie experimentálne a klinické údaje a podobne upozorňuje na metodické obmedzenia odboru. [4]</p>
<h2>Limity</h2>
<ul>
<li>Pilotná štúdia s ôsmimi pacientmi v každej skupine a ôsmimi zdravými kontrolami.</li>
<li>Pridelenie do skupín zodpovedalo bežnej praxi, nie randomizácii. Skupiny sa mohli líšiť aj v ďalších znakoch.</li>
<li>Jediné meranie pred jednou procedúrou a po nej, bez opakovania.</li>
<li>Abstrakt neopisuje kontrolu kontaminácie ani korekciu na hemokoncentráciu.</li>
<li>Bez klinických výsledkov. Význam nameraných koncentrácií pre zdravie nie je známy.</li>
<li>Článok vychádza z abstraktu vydavateľa a záznamu v PubMed. Plný text nebol v čase prípravy voľne dostupný.</li>
</ul>
<h2>Záver</h2>
<p>Pilotná štúdia po prvý raz opísala polysulfón z dialyzačnej membrány v krvi pacientov po hemodialýze a potvrdila, že pacienti na dialýze majú v krvi viac niektorých mikroplastov, najmä polystyrénu. Zmeny počas procedúry sa líšili podľa polyméru, dialyzátora a metódy, no pri ôsmich pacientoch v skupine ide o hypotézy. Výsledok je podnetom na štandardizované merania a hodnotenie uvoľňovania čiastočiek z pomôcok, nie dôvodom meniť dialyzačnú prax.</p>
<hr>
<p><em>Článok je určený zdravotníckym pracovníkom. Nenahrádza individuálne posúdenie pacienta.</em></p>
<h2>Zdroje</h2>
<ol>
<li><small><em>Ru-Yu Tan, Xiao-Xi Zhang, Shan Zhou, Li-Li Huang, Qin-Ying She, Min-Hong Liu, Li-Juan Li, Yun-Ci Ma, Chao Zhang, Xiao-Ying Zhu, Yi-Wen Zhong, Hui-Xin Bi. Device-derived polysulfone and microplastic profile alterations during hemodialysis. Nephrology Dialysis Transplantation. 2026, gfag279. <a href="https://doi.org/10.1093/ndt/gfag279" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfag279</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43183103/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/ndt/advance-article/doi/10.1093/ndt/gfag279/9238237" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Raffaele Marfella, Francesco Prattichizzo, Celestino Sardu, Gianluca Fulgenzi, Laura Graciotti, Tatiana Spadoni, Nunzia D’Onofrio, Lucia Scisciola, Rosalba La Grotta, Chiara Frigé, Valeria Pellegrini, Maurizio Municinò, Mario Siniscalchi, Fabio Spinetti, Gennaro Vigliotti, Carmine Vecchione, Albino Carrizzo, Giulio Accarino, Antonio Squillante, Giuseppe Spaziano, Davida Mirra, Renata Esposito, Simona Altieri, Giovanni Falco, Angelo Fenti, Simona Galoppo, Silvana Canzano, Ferdinando C. Sasso, Giulia Matacchione, Fabiola Olivieri, Franca Ferraraccio, Iacopo Panarese, Pasquale Paolisso, Emanuele Barbato, Carmine Lubritto, Maria L. Balestrieri, Ciro Mauro, Augusto E. Caballero, Sanjay Rajagopalan, Antonio Ceriello, Bruno D’Agostino, Pasquale Iovino, Giuseppe Paolisso. Microplastics and Nanoplastics in Atheromas and Cardiovascular Events. New England Journal of Medicine. 2024, 390(10), 900-910. <a href="https://doi.org/10.1056/NEJMoa2309822" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2309822</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38446676/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11009876/" target="_blank" rel="noopener noreferrer">Plný text v PubMed Central</a></em></small></li>
<li><small><em>Ekrem Kara, Kamil Konur, Yasemen Şentürk Koca, Ülgen Aytan. Unveiling hidden contaminants: a systematic quantification and characterization of microplastics in hemodialysis and peritoneal dialysis fluids. BMC Nephrology. 2025, 26(1), 359. <a href="https://doi.org/10.1186/s12882-025-04281-2" target="_blank" rel="noopener noreferrer">DOI 10.1186/s12882-025-04281-2</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40624606/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12235760/" target="_blank" rel="noopener noreferrer">Plný text v PubMed Central</a></em></small></li>
<li><small><em>Lucie Augey, Jessica Berdougo-Tritz, Aicha Mbarek, Michel Jadoul, Ziad Massy, Gilbert Deray, Sophie Liabeuf. Effects of microplastics and nanoplastics on the kidneys. Nephrology Dialysis Transplantation. 2026, 41(8), 1412-1420. <a href="https://doi.org/10.1093/ndt/gfag034" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfag034</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41733440/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13423826/" target="_blank" rel="noopener noreferrer">Plný text v PubMed Central</a></em></small></li>
</ol>
<p><small><em>Poznámka k dôkazom: Hlavná štúdia bola overená v zázname PubMed a v Crossrefe na úrovni abstraktu. Ostatné práce boli overené v abstraktoch v PubMed.</em></small></p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=mikroplasty-nanoplasty-zdravotnictvo-nefrologia-dialyza">Mikro- a nanoplasty v zdravotníctve: otázky pre nefrológiu a dialyzovaných pacientov</a></li>
<li><a href="article.php?slug=mikroplasty-tpe-odstranenie-z-krvi-prva-klinicka-studia">Môžeme z tela odstrániť mikroplasty? Čo naznačuje prvá klinická štúdia o terapeutickej plazmovej výmene</a></li>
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
    'log_prefix' => 'add_mikroplasty-polysulfon-krv-hemodialyza-pilotna-studia_article',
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
