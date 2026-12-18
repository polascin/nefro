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
    'title'        => 'Skríning chronickej choroby obličiek u rizikových dospelých: americké organizácie žiadajú USPSTF o nové hodnotenie',
    'slug'         => 'skrining-ckd-rizikove-skupiny-list-uspstf',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Tridsaťdva amerických organizácií žiada USPSTF o rýchle nové hodnotenie skríningu chronickej choroby obličiek u rizikových dospelých. Odporúčanie z roku 2012 je neaktuálne.',
    'content'      => <<<'HTML'
<p>Tridsaťdva amerických organizácií vrátane National Kidney Foundation, American Society of Nephrology a American Diabetes Association požiadalo 14. decembra 2026 americkú pracovnú skupinu pre preventívne služby (U.S. Preventive Services Task Force, USPSTF), aby urýchlene dokončila nové hodnotenie dôkazov o skríningu chronickej choroby obličiek u dospelých so zvýšeným rizikom. Organizácie navrhujú testovať ľudí s diabetom, artériovou hypertenziou, kardiovaskulárnym ochorením alebo s chorobou obličiek v rodine, a to pomerom albumínu a kreatinínu v moči a odhadom glomerulovej filtrácie.</p>
<p>List neprináša nové výsledky štúdie ani nový interval testovania. Je to verejná výzva odbornej a pacientskej komunity k inštitúcii, ktorej odporúčanie z roku 2012 je dnes označené ako neaktuálne. Pre slovenského lekára je zaujímavý najmä ako ukazovateľ posunu: skríning cielený na rizikové skupiny sa v posledných rokoch stal predmetom širokej zhody, kým pred desiatimi rokmi bol dôkazový základ hodnotený ako nedostatočný.</p>
<figure>
<img src="img/skrining-ckd-rizikove-skupiny-list-uspstf.png" alt="Ilustračná scéna laboratórnej skúmavky s močom a skúmavky s krvou vedľa priesvitnej obličky v tlmenom svetle." width="1600" height="1000">
<figcaption>
Ilustračná scéna dvoch základných vyšetrení pri hľadaní chronickej choroby obličiek: moču a krvi. Nejde o snímku konkrétneho pacienta ani laboratória.
</figcaption>
</figure>
<h2>Čo list žiada</h2>
<p>List adresovaný predsedovi USPSTF ďakuje pracovnej skupine za vypočutie odborníkov 20. novembra 2026 a žiada, aby uprednostnila a urýchlene dokončila aktualizované hodnotenie dôkazov. Signatári uvádzajú, že existujú silné dôkazy pre rutinné testovanie ľudí so zvýšeným rizikom ochorení obličiek ešte pred objavením príznakov. Pracovnú skupinu vyzývajú, aby dôkazy hodnotila osobitne pre jednotlivé rizikové skupiny a dala lekárom prvého kontaktu jasný návod, koho a kedy testovať. [1]</p>
<p>Ako zdôvodnenie list uvádza, že v USA žije s chronickou chorobou obličiek odhadom 37 miliónov dospelých a takmer 90 % z nich o svojej chorobe nevie. Ide o údaje, ktoré cituje list. Pomer albumínu a kreatinínu v moči a eGFR sú podľa signatárov jednoduché a dostupné vyšetrenia, ktoré sa u rizikových ľudí používajú nedostatočne. Argumentom pre naliehavosť sú nové lieky, ktoré spomaľujú progresiu choroby. Medzi signatármi sú odborné spoločnosti, pacientske organizácie, ale aj poskytovateľ dialyzačnej starostlivosti. [1]</p>
<h2>Čo platí dnes</h2>
<p>Odporúčanie USPSTF z roku 2012 dospelo k záveru, že dôkazy nestačia na posúdenie pomeru prínosov a rizík rutinného skríningu chronickej choroby obličiek u asymptomatických dospelých (tzv. I statement). Vzťahovalo sa na ľudí bez diagnostikovanej choroby obličiek a výslovne nezahŕňalo vyšetrovanie a sledovanie pacientov s diabetom alebo hypertenziou v rámci starostlivosti o ich chronické ochorenie. [2]</p>
<p>Na webovej stránke USPSTF je toto odporúčanie k 18. decembru 2026 označené ako neaktívne a neaktuálne. Stránka uvádza, že pracovná skupina hodnotí dôkazy a aktualizuje odporúčanie, a lekárom radí, aby sa dovtedy opierali o iné aktuálne zdroje. Termín zverejnenia nového odporúčania stránka neuvádza. [3]</p>
<h2>Čo sa zmenilo od roku 2012</h2>
<p>Hlavnou zmenou je liečba. V roku 2012 bola k dispozícii najmä blokáda systému renín-angiotenzín, kontrola tlaku a glykémie. Odvtedy pribudli inhibítory SGLT2 s preukázaným účinkom na progresiu chronickej choroby obličiek, nesteroidný antagonista mineralokortikoidových receptorov finerenón pri diabetickej chorobe obličiek a agonisti receptora GLP-1. Skríning má zmysel vtedy, keď včasné zistenie choroby vedie k liečbe, ktorá mení jej priebeh. Táto podmienka je dnes oveľa lepšie splnená.</p>
<p>Konferencia KDIGO o kontroverziách v roku 2019 dospela ku konsenzu, že skríning chronickej choroby obličiek spojený so stratifikáciou rizika a liečbou by sa mal u ľudí s vysokým rizikom zaviesť okamžite, ideálne v primárnej alebo komunitnej starostlivosti a s prispôsobením miestnym podmienkam. Záver publikovali Michael Shlipak a spoluautori v roku 2021. Konferencia zdôraznila aj rozmer spravodlivosti: chronická choroba obličiek postihuje viac ľudí s nižším socioekonomickým postavením, ktorí majú horší prístup k liečbe. [4]</p>
<p>Modelové ekonomické analýzy z USA, ktoré publikovali Marika Cusick a spoluautori, naznačujú, že skríning albuminúrie spojený s liečbou inhibítormi SGLT2 by mohol byť nákladovo efektívny. V analýze z roku 2023 malo jednorazové vyšetrenie vo veku 55 rokov inkrementálny pomer nákladov a účinnosti 86 300 USD na získaný rok života upravený na kvalitu. Výsledok bol citlivý na účinnosť inhibítorov SGLT2: pri o 30 % nižšej účinnosti bol skríning drahší. Analýza z roku 2024 vyšla ako najvýhodnejší začiatok populačného skríningu vek 55 rokov. Ide o modely založené na predpokladoch, najmä na výsledkoch štúdie DAPA-CKD, nie o priame dôkazy zo skríningovej štúdie. [5, 6]</p>
<h2>Na čom bude záležať pri hodnotení USPSTF</h2>
<p>USPSTF hodnotí skríning prísnejšie než odborné spoločnosti. Pýta sa, či skríning ľudí bez príznakov vedie k lepším výsledkom dôležitým pre pacienta, nie len k zisteniu väčšieho počtu prípadov. Priama randomizovaná štúdia skríningu chronickej choroby obličiek s klinickými výsledkami chýba. Hodnotenie sa preto bude pravdepodobne opierať o reťaz nepriamych dôkazov: presnosť testov, prevalenciu nezistenej choroby, účinnosť liečby u ľudí zistených skríningom a možné škody, napríklad nadmernú diagnostiku u starších ľudí s miernym poklesom eGFR. Aký bude výsledok, zatiaľ nevieme.</p>
<p>Formulácia listu, ktorá rozlišuje rizikové skupiny, je preto premyslená. Pri diabete a hypertenzii je vyšetrovanie albuminúrie a eGFR súčasťou bežnej starostlivosti podľa odporúčaní KDIGO, KDOQI aj diabetologických spoločností. [7]</p>
<h2>Čo z toho vyplýva pre Slovensko</h2>
<p>Odporúčanie americkej pracovnej skupiny nie je pre slovenskú prax záväzné. Pre slovenského lekára platia odporúčania KDIGO a odborných spoločností, ktoré cielené vyšetrovanie rizikových skupín odporúčajú. Usmernenie KDIGO z roku 2024 pre hodnotenie a liečbu chronickej choroby obličiek opiera diagnózu a stratifikáciu rizika o kombináciu eGFR a albuminúrie. Prakticky to znamená, že u pacienta s diabetom, hypertenziou alebo kardiovaskulárnym ochorením by súčasťou pravidelného sledovania mal byť nielen kreatinín, ale aj pomer albumínu a kreatinínu v moči. [7]</p>
<p>Americký list je užitočný aj ako argument pre slovenských lekárov prvého kontaktu, diabetológov a kardiológov: nedostatočné vyšetrovanie albuminúrie nie je len slovenský problém. Pre nefrológa je to zároveň pripomienka, že najväčší priestor na zlepšenie neleží v nefrologickej ambulancii, ale v zachytení choroby skôr, než sa pacient k nefrológovi dostane. O preventívnych odberoch u mladých dospelých sme písali v samostatnom článku.</p>
<h2>Limity</h2>
<ul>
<li>List je stanovisko organizácií, nie hodnotenie dôkazov. Niektorí signatári môžu mať na rozšírení skríningu aj ekonomický záujem.</li>
<li>Údaje o počte chorých a o nevedomosti o chorobe sú v liste uvedené bez odkazu na zdroj a v článku sú prevzaté ako tvrdenie listu.</li>
<li>Výsledok a termín nového hodnotenia USPSTF nie sú známe.</li>
<li>Ekonomické analýzy sú modelové a vychádzajú z amerických cien a populácie.</li>
</ul>
<h2>Záver</h2>
<p>Tridsaťdva amerických organizácií žiada USPSTF o rýchle dokončenie nového hodnotenia skríningu chronickej choroby obličiek u rizikových dospelých. Odporúčanie z roku 2012 je neaktuálne a jeho aktualizácia prebieha. Pre slovenskú prax z toho vyplýva najmä pripomienka, že u pacientov s diabetom, hypertenziou a kardiovaskulárnym ochorením má byť vyšetrenie albuminúrie spolu s eGFR rutinnou súčasťou starostlivosti.</p>
<hr>
<p><em>Článok je určený zdravotníckym pracovníkom. Nenahrádza individuálne posúdenie pacienta.</em></p>
<h2>Zdroje</h2>
<ol>
<li><small><em>National Kidney Foundation a 31 ďalších organizácií. RE: Prioritizing USPSTF Review of Evidence for Risk-Based Chronic Kidney Disease Screening. List predsedovi U.S. Preventive Services Task Force zo 14. decembra 2026. <a href="https://www.kidney.org/sites/default/files/2026-12/uspstf-community-letter_final.pdf" target="_blank" rel="noopener noreferrer">PDF na stránke National Kidney Foundation</a></em></small></li>
<li><small><em>Virginia A. Moyer, U.S. Preventive Services Task Force. Screening for Chronic Kidney Disease: U.S. Preventive Services Task Force Recommendation Statement. Annals of Internal Medicine. 2012, 157(8), 567-570. <a href="https://doi.org/10.7326/0003-4819-157-8-201210160-00533" target="_blank" rel="noopener noreferrer">DOI 10.7326/0003-4819-157-8-201210160-00533</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/22928170/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>U.S. Preventive Services Task Force. Inactive: Chronic Kidney Disease: Screening. Stránka odporúčania s oznamom o prebiehajúcej aktualizácii, overené 18. decembra 2026. <a href="https://www.uspreventiveservicestaskforce.org/uspstf/recommendation/chronic-kidney-disease-ckd-screening" target="_blank" rel="noopener noreferrer">USPSTF</a></em></small></li>
<li><small><em>Michael G. Shlipak, Sri Lekha Tummalapalli, L. Ebony Boulware, Morgan E. Grams, Joachim H. Ix, Vivekanand Jha, Andre-Pascal Kengne, Magdalena Madero, Borislava Mihaylova, Navdeep Tangri, Michael Cheung, Michel Jadoul, Wolfgang C. Winkelmayer, Sophia Zoungas, Conference Participants. The case for early identification and intervention of chronic kidney disease: conclusions from a Kidney Disease: Improving Global Outcomes (KDIGO) Controversies Conference. Kidney International. 2021, 99(1), 34-47. <a href="https://doi.org/10.1016/j.kint.2020.10.012" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2020.10.012</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33127436/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Marika M. Cusick, Rebecca L. Tisdale, Glenn M. Chertow, Douglas K. Owens, Jeremy D. Goldhaber-Fiebert. Population-Wide Screening for Chronic Kidney Disease. Annals of Internal Medicine. 2023, 176(6), 788-797. <a href="https://doi.org/10.7326/M22-3228" target="_blank" rel="noopener noreferrer">DOI 10.7326/M22-3228</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37216661/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11091494/" target="_blank" rel="noopener noreferrer">Plný text v PubMed Central</a></em></small></li>
<li><small><em>Marika M. Cusick, Rebecca L. Tisdale, Glenn M. Chertow, Douglas K. Owens, Jeremy D. Goldhaber-Fiebert, Joshua A. Salomon. When to Start Population-Wide Screening for Chronic Kidney Disease. JAMA Health Forum. 2024, 5(11), e243892. <a href="https://doi.org/10.1001/jamahealthforum.2024.3892" target="_blank" rel="noopener noreferrer">DOI 10.1001/jamahealthforum.2024.3892</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39514193/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11549659/" target="_blank" rel="noopener noreferrer">Plný text v PubMed Central</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group. KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney International. 2024, 105(4S), S117-S314. <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
</ol>
<p><small><em>Poznámka k dôkazom: List bol overený v pôvodnom PDF na stránke National Kidney Foundation a stav odporúčania na stránke USPSTF 18. decembra 2026. Ostatné zdroje boli overené v PubMed a Crossrefe.</em></small></p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=skrining-ckd-mlady-dospely-preventivne-odbery">Preventívne odbery u mladého dospelého: kedy má skríning chorôb obličiek zmysel</a></li>
<li><a href="article.php?slug=ckd-pri-diabete-skrining-vrstvena-kardiorenalna-liecba">Chronická choroba obličiek pri diabete: včasný skríning a vrstvená kardiorenálna liečba</a></li>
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
    'log_prefix' => 'add_skrining-ckd-rizikove-skupiny-list-uspstf_article',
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
