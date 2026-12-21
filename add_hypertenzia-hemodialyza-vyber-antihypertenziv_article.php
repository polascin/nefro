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
    'title'        => 'Hypertenzia pri chronickej hemodialýze: čo znižuje tlak a čo chráni srdce',
    'slug'         => 'hypertenzia-hemodialyza-vyber-antihypertenziv',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),
    'is_top'       => 0,
    'excerpt'      => 'Prehľad v Journal of Nephrology a odporúčanie UK Kidney Association radia na prvé miesto betablokátory s nízkou dialyzovateľnosťou. Dôkazy o kardiovaskulárnom prínose liekov sú slabé.',
    'content'      => <<<'HTML'
<p>Artériovú hypertenziu má väčšina pacientov liečených hemodialýzou a často zostáva nekontrolovaná. Dôkazy pre jej liečbu sú pritom tenké: žiadne dostatočne veľké randomizované skúšanie nestanovilo cieľový krvný tlak pre dialyzovaných a pri väčšine liekov máme dôkaz o znížení tlaku, nie o znížení kardiovaskulárnych udalostí. [1]</p>
<p>Paolo Lido, Luca Di Lullo a spoluautori zhrnuli v decembri 2026 v Journal of Nephrology súčasné poznatky do praktického postupu, ktorý sa riadi tlakom medzi dialýzami, pridruženými chorobami a farmakokinetikou jednotlivých liekov. Článok nadväzuje na odporúčanie UK Kidney Association z roku 2025, ktoré je zatiaľ najpodrobnejším dokumentom k tejto téme. [1, 2]</p>
<figure><a href="img/hypertenzia-hemodialyza-vyber-antihypertenziv.webp" rel="noopener noreferrer" target="_blank"><img src="img/hypertenzia-hemodialyza-vyber-antihypertenziv.webp" alt="Polopriesvitné srdce so zhrubnutou ľavou komorou a aortou, v popredí predlaktie s arteriovenóznou fistulou a vlna tlaku šíriaca sa tepnami." width="1600" height="1000" loading="lazy" decoding="async"></a><figcaption>Ilustračná, poloschematická scéna srdca so zhrubnutou ľavou komorou a dialyzačného cievneho prístupu. Nejde o zobrazenie konkrétneho pacienta.</figcaption></figure>
<h2>Meranie: tlak v dialyzačnej sále nestačí</h2>
<p>Hodnoty namerané tesne pred dialýzou alebo po nej sú nespoľahlivé. Konsenzus pracovných skupín ERA-EDTA a Európskej spoločnosti pre hypertenziu (ESH) z roku 2017 uvádza, že tlak pred dialýzou a po nej má s kardiovaskulárnymi udalosťami a prežívaním vzťah v tvare J alebo U, čo pravdepodobne odráža najmä nepresnosť týchto meraní. Zvýšený tlak pri domácom alebo ambulantnom monitorovaní je naopak jasne spojený s kratším prežívaním. [3]</p>
<p>Odporúčanie UKKA preto označuje 24-hodinové ambulantné monitorovanie tlaku medzi dialýzami za zlatý štandard diagnózy hypertenzie (1C). Na sledovanie a riadenie liečby navrhuje domáce meranie alebo štandardizované meranie mimo dialyzačnej sály (2C). Bežné merania v sále majú slúžiť hlavne na bezpečné vedenie dialýzy (2C). [2]</p>
<p>Ak sú k dispozícii iba neštandardizované merania v sále, UKKA navrhuje systolický tlak pred dialýzou 140 až 165 mm Hg a diastolický 60 až 100 mm Hg, po dialýze systolický 120 až 140 mm Hg a diastolický najmenej 70 mm Hg, s dôrazom na dolnú časť rozmedzia, ak to pacient znáša bez intradialyzačnej hypotenzie. U pacientov na peritoneálnej dialýze navrhuje ambulantný tlak pod 140/90 mm Hg (2C). [2]</p>
<h2>Objem a soľ ako základ</h2>
<p>Nadbytok sodíka a vody je hlavným mechanizmom hypertenzie u dialyzovaných. [3] UKKA odporúča obmedziť soľ najviac na 5 g denne (1B), vyhýbať sa výraznej hyperhydratácii aj dehydratácii a pravidelne a systematicky hodnotiť objem tekutín pri nastavovaní suchej hmotnosti. Žiadnu z dostupných metód, napríklad bioimpedanciu alebo ultrazvuk pľúc, nepovažuje za jednoznačne lepšiu než ostatné. [2]</p>
<h2>Výber liekov</h2>
<p>Podľa prehľadu Lida a spoluautorov majú betablokátory v metaanalýzach zameraných na dialyzovaných najväčší účinok na krvný tlak. Dihydropyridínové blokátory vápnikových kanálov sa dialýzou neodstraňujú a zabezpečujú vyrovnaný tlak medzi dialýzami. Inhibítory renín-angiotenzínového systému v tejto populácii kardiovaskulárne udalosti neznížili. [1]</p>
<div class="table-responsive" role="region" aria-label="Odporúčania UK Kidney Association k antihypertenzívam pri dialýze" tabindex="0">
<table>
<thead><tr><th scope="col">Odporúčanie UKKA 2025</th><th scope="col">Stupeň</th></tr></thead>
<tbody>
<tr><th scope="row">Liečba znižujúca tlak na zníženie celkovej a kardiovaskulárnej mortality u dospelých na dialýze</th><td>1B</td></tr>
<tr><th scope="row">Hemodialýza: betablokátory ako prvá voľba, blokátory vápnikových kanálov ako druhá, podľa účinnosti na tlak</th><td>2B</td></tr>
<tr><th scope="row">Hemodialýza: inhibítory ACE ako tretia voľba pre vyššie riziko hypotenzie a prerušenia liečby</th><td>2B</td></tr>
<tr><th scope="row">Peritoneálna dialýza: inhibítory ACE alebo sartany ako prvá voľba pre možné spomalenie straty reziduálnej funkcie obličiek</th><td>2B</td></tr>
<tr><th scope="row">Pri ťažko kontrolovateľnom tlaku možno zvážiť antagonisty mineralokortikoidových receptorov so sledovaním draslíka</th><td>2B</td></tr>
<tr><th scope="row">Uprednostniť betablokátory s nízkou dialyzovateľnosťou</th><td>2C</td></tr>
<tr><th scope="row">Nevynechávať antihypertenzíva pred dialýzou; pri intradialyzačnej hypotenzii radšej podávať večer</th><td>2D</td></tr>
</tbody>
</table>
</div>
<p>Dialyzovateľnosť sa líši aj v rámci jednej skupiny liekov a má ovplyvniť dávkovanie, zdôrazňuje prehľad. [1] Pri pacientoch, ktorí lieky neužívajú spoľahlivo, pripúšťa UKKA lieky s dlhým polčasom podávané na konci dialýzy (2D). [2]</p>
<h2>Spironolaktón: tlak áno, srdce nie</h2>
<p>Najnovšie dôkazy priniesli dve skúšania publikované v roku 2025 v časopise Lancet. Kanadou vedené skúšanie ACHIEVE zaradilo 2 538 pacientov na udržiavacej dialýze, ktorí znášali spironolaktón 25 mg denne v úvodnej otvorenej fáze. Pri mediáne sledovania 1,8 roka nastal primárny ukazovateľ (kardiovaskulárne úmrtie alebo hospitalizácia pre srdcové zlyhávanie) u 258 pacientov so spironolaktónom a u 276 s placebom, pomer rizík 0,92 (95 % interval spoľahlivosti 0,78 až 1,09; p = 0,35). Skúšanie ukončili predčasne pre márnosť. [4]</p>
<p>Francúzske skúšanie ALCHEMIST s 644 hemodialyzovanými pacientmi s vysokým kardiovaskulárnym rizikom tiež nepreukázalo prínos: primárny ukazovateľ nastal u 24 % pacientov v oboch skupinách (pomer rizík 1,00; 95 % interval spoľahlivosti 0,73 až 1,36). Aktualizovaná metaanalýza v tej istej publikácii nenašla zníženie celkovej ani kardiovaskulárnej mortality. [5]</p>
<p>Tieto výsledky neodporujú priamo odporúčaniu UKKA, ktoré pripúšťa antagonisty mineralokortikoidových receptorov pri ťažko kontrolovateľnom tlaku. Ide o dve rôzne otázky: či liek zníži tlak a či zníži kardiovaskulárne udalosti. Na druhú otázku je pri spironolaktóne v súčasnosti odpoveď záporná, čo zodpovedá aj záveru prehľadu. [1, 2, 4, 5]</p>
<h2>Ako výsledky použiť</h2>
<p>Nasledujúce body sú redakčná interpretácia. Pri hemodialyzovanom pacientovi s vysokým tlakom má zmysel začať správnym meraním mimo dialyzačnej sály a prehodnotením suchej hmotnosti a príjmu soli. Ak je potrebný liek, betablokátor s nízkou dialyzovateľnosťou a potom blokátor vápnikových kanálov, napríklad amlodipín, sú v súlade s odporúčaním UKKA aj s prehľadom. Pri peritoneálnej dialýze dáva zmysel začať inhibítorom ACE alebo sartanom pre možnú ochranu reziduálnej funkcie. Spironolaktón je možnosť pri rezistentnej hypertenzii, nie nástroj na zníženie kardiovaskulárneho rizika.</p>
<h2>Limity</h2>
<ul>
<li>Prehľad Lida a spoluautorov je narratívny, so štruktúrovaným vyhľadávaním v PubMed, nie systematický prehľad s metaanalýzou. Jeho postup podľa pridružených chorôb je návrh autorov.</li>
<li>Plný text prehľadu sme nemali k dispozícii. Tvrdenia z neho preberáme iba z abstraktu, ďalšie údaje pochádzajú z primárnych zdrojov.</li>
<li>Väčšina odporúčaní UKKA má stupeň 2, teda slabú silu, s nízkou až strednou kvalitou dôkazov.</li>
<li>Cieľové hodnoty tlaku pre dialyzovaných zatiaľ nepodporuje žiadne dostatočne veľké randomizované skúšanie.</li>
</ul>
<hr>
<p><em>Článok je určený zdravotníckym pracovníkom a nenahrádza individuálne rozhodnutie o liečbe.</em></p>
<h2>Literatúra</h2>
<p><small><em>1. Paolo Lido, Aldo Franculli, Andrea Dello Strologo, Pasquale Saporito, Vincenzo Barbera, Paola Peverini, Luca Di Lullo. Antihypertensive Therapy and Cardiovascular Protection in Chronic Haemodialysis. Journal of Nephrology. 2026, online 17. 12. 2026. <a href="https://doi.org/10.1093/joneph/aajag311" target="_blank" rel="noopener noreferrer">DOI 10.1093/joneph/aajag311</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/43209199/" target="_blank" rel="noopener noreferrer">PubMed 43209199</a>.</em></small></p>
<p><small><em>2. Tim Doulton, Mariyam Adam, Katie Durman, Stanley L. S. Fan, Anna Forbes, Ed Jenkinson, Charlotte Mallindine, Kieran McCafferty, Manish D. Sinha, Douglas J. Stewart, Pauline Swift, Indranil Dasgupta. Management of blood pressure in adults, children and young people on dialysis: UK kidney association clinical practice guideline. BMC Nephrology. 2025, 26(1), 532. <a href="https://doi.org/10.1186/s12882-025-04451-2" target="_blank" rel="noopener noreferrer">DOI 10.1186/s12882-025-04451-2</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/41013409/" target="_blank" rel="noopener noreferrer">PubMed 41013409</a>, <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12465931/" target="_blank" rel="noopener noreferrer">PMC, plné znenie</a>, <a href="https://bmcnephrol.biomedcentral.com/articles/10.1186/s12882-025-04451-2" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>3. Pantelis A. Sarafidis, Alexandre Persu, Rajiv Agarwal, Michel Burnier, Peter de Leeuw, Charles J. Ferro, Jean-Michel Halimi, Gunnar H. Heine, Michel Jadoul, Faical Jarraya, Mehmet Kanbay, Francesca Mallamaci, Patrick B. Mark, Alberto Ortiz, Gianfranco Parati, Roberto Pontremoli, Patrick Rossignol, Luis Ruilope, Patricia Van der Niepen, Raymond Vanholder, Marianne C. Verhaar, Andrzej Wiecek, Gregoire Wuerzner, Gérard M. London, Carmine Zoccali. Hypertension in dialysis patients: a consensus document by the European Renal and Cardiovascular Medicine (EURECA-m) working group of the European Renal Association-European Dialysis and Transplant Association (ERA-EDTA) and the Hypertension and the Kidney working group of the European Society of Hypertension (ESH). Nephrology Dialysis Transplantation. 2017, 32(4), 620-640. <a href="https://doi.org/10.1093/ndt/gfw433" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfw433</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/28340239/" target="_blank" rel="noopener noreferrer">PubMed 28340239</a>, <a href="https://academic.oup.com/ndt/article/32/4/620/3069157" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>4. Michael Walsh, David Collister, Martin Gallagher, Patrick B. Mark, Janak R. de Zoysa, Jessica Tyrwhitt, Karthik Tennankore, Gilmar Reis, Denis Xavier, Wen J. Liu, Li Zuo, Amanda Y. Wang, Camilo Félix, Laura Sola, Mustafa Arici, Russell Villanueva, Vivekanand Jha, Dalton Précoma, Christian G. Rabbat, Sheik Sulthan Alavudeen, Atiya R. Faruqui, Mavel López-Flecher, Lonnie Pyne, Ron Wald, Fei Yuan, Kumar Balasubramanian, Shun Fu Lee, Alena Kuptsova, Courtney Christou, P. J. Devereaux; ACHIEVE Investigators. Spironolactone versus placebo in patients undergoing maintenance dialysis (ACHIEVE): an international, parallel-group, randomised controlled trial. The Lancet. 2025, 406(10504), 695-704. <a href="https://doi.org/10.1016/S0140-6736(25)01198-5" target="_blank" rel="noopener noreferrer">DOI 10.1016/S0140-6736(25)01198-5</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/40818850/" target="_blank" rel="noopener noreferrer">PubMed 40818850</a>, <a href="https://linkinghub.elsevier.com/retrieve/pii/S0140673625011985" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<p><small><em>5. Patrick Rossignol, Faiez Zannad, Ziad Massy, Michel Azizi, Fatima Chorfa, Julien Coadic, João Pedro Ferreira, Francisca Saraiva, Dominique Mottier, Francis Guillemin, Willy Ngueyon Sime, Sanae Bouali, Bénédicte Rossignol, Joëlle Nortier, Isabelle Simon, Christophe Robino, Manuela Davin, Pierre M. Bataille, François Chantrel, Nelly Castin, Vincent Esnault, Isabelle Kazes, Thierry Hannedouche, Nassim Kamar, Jean-Michel Achard, Caroline Fenerol, Carine Achard-Hottelart, Yves Dimitrov, Nicolas Girerd, Delphine Maucort-Boulch, Luc Frimat; ALCHEMIST study group. Spironolactone in patients on chronic haemodialysis at high risk of adverse cardiovascular outcomes (ALCHEMIST): a multicentre, double-blind, randomised, placebo-controlled trial and updated meta-analysis. The Lancet. 2025, 406(10504), 705-718. <a href="https://doi.org/10.1016/S0140-6736(25)01194-8" target="_blank" rel="noopener noreferrer">DOI 10.1016/S0140-6736(25)01194-8</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/40818851/" target="_blank" rel="noopener noreferrer">PubMed 40818851</a>, <a href="https://linkinghub.elsevier.com/retrieve/pii/S0140673625011948" target="_blank" rel="noopener noreferrer">vydavateľ</a>.</em></small></p>
<h3>Poznámka k dôkazom</h3>
<p><small><em>Tvrdenia z prehľadu [1] sú z abstraktu v PubMed; plný text nebol prístupný. Odporúčanie UKKA [2] sme čítali v plnom znení v PubMed Central a odporúčania aj stupne v tabuľke sú z jeho súhrnu. Konsenzus ERA-EDTA a ESH [3] a výsledky skúšaní ACHIEVE [4] a ALCHEMIST [5] sú overené podľa abstraktov v PubMed. Časť „Ako výsledky použiť“ je redakčná interpretácia.</em></small></p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=spironolakton-finerenon-ckd-sietova-metaanalyza">Spironolaktón a finerenón pri chronickej chorobe obličiek</a></li>
<li><a href="article.php?slug=sertralin-intradialyzacna-hypotenzia-skrizene-skusanie">Sertralín na prevenciu intradialyzačnej hypotenzie: skrížené skúšanie SLATAN</a></li>
<li><a href="article.php?slug=ish-2026-hypertenzia-chronicka-choroba-obliciek">Odporúčania ISH 2026 pre hypertenziu pri chronickej chorobe obličiek</a></li>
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
    'log_prefix' => 'add_hypertenzia-hemodialyza-vyber-antihypertenziv_article',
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
