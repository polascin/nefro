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
    'title'        => 'Molekulárna diagnostika v biopsii transplantovanej obličky: s histológiou sa nezhodla v štvrtine prípadov',
    'slug'         => 'molekularna-diagnostika-biopsia-transplantovanej-oblicky-mmdx',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'V súbore 2 292 biopsií sa histologické a molekulárne hodnotenie rejekcie nezhodlo v 24 %. Neliečená rejekcia zachytená iba molekulárne súvisela s vyšším rizikom straty štepu (HR 1,79).',
    'content'      => <<<'HTML'
<p>Takmer v každej štvrtej biopsii transplantovanej obličky sa histologické a molekulárne hodnotenie rejekcie nezhodli. V medzinárodnom súbore 2 292 biopsií mali neliečení pacienti s rejekciou zachytenou iba molekulárnou analýzou vyššie riziko straty štepu ako pacienti bez rejekcie. Po liečbe sa zvýšené riziko nepreukázalo. Liečbu však nikto náhodne neprideľoval, a tak štúdia nedokazuje, že molekulárny nález má byť sám osebe dôvodom na antirejekčnú liečbu. [1]</p>
<figure>
<a href="img/molekularna-diagnostika-biopsia-transplantovanej-oblicky-mmdx.webp" rel="noopener noreferrer" target="_blank"><img src="img/molekularna-diagnostika-biopsia-transplantovanej-oblicky-mmdx.webp" alt="Rez transplantovanou obličkou nad podložným sklíčkom s valčekom tkaniva z biopsie, z ktorého stúpajú svetelné body znázorňujúce génovú expresiu." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná poloschematická scéna: oblička, bioptický valček a symbolické znázornenie génovej expresie. Nejde o skutočný bioptický nález.</figcaption>
</figure>
<h2>Prečo histológia nestačí vždy</h2>
<p>Banffská klasifikácia je základom diagnostiky rejekcie. Opiera sa o hodnotenie lézií, v ktorom sa môžu patológovia líšiť, a o prahové hodnoty, pod ktorými zostávajú nejednoznačné nálezy. Systém MMDx (Molecular Microscope Diagnostic System) meria v tkanive biopsie expresiu génov a vyjadruje pravdepodobnosť protilátkami sprostredkovanej a T-lymfocytmi sprostredkovanej rejekcie aj mieru poškodenia tkaniva. [1, 2]</p>
<p>Rozdiely medzi oboma metódami sú známe dlhšie. V staršej analýze sa histológia s MMDx nezhodla v 37 % biopsií. [2] Otvorené zostávalo, čo nezhoda znamená pre prognózu a či by mala meniť liečbu.</p>
<h2>Čo skúmalo konzorcium MAP-KT</h2>
<p>Konzorcium spojilo párové histologické a molekulárne nálezy zo šiestich centier v Spojených štátoch a Európe. Medzi autormi sú aj pracovníci pražského Inštitútu klinickej a experimentálnej medicíny a Lekárskej univerzity vo Viedni. Odvodzovacia kohorta mala 1 045 biopsií z jedného pracoviska s prevahou pacientov čiernej pleti, validačná kohorta 1 247 biopsií z viacerých krajín s prevahou pacientov bielej pleti. [1]</p>
<p>Biopsie autori rozdelili do štyroch skupín podľa toho, či rejekciu ukázala histológia (H) a či ju ukázala molekulárna analýza (M). Sledovali stratu štepu do piatich rokov s cenzurovaním úmrtia. Vplyv liečby odhadli vážením podľa pravdepodobnosti jej podania. [1]</p>
<h2>Štyri skupiny, rozdielna prognóza</h2>
<p>Nezhodných bolo 550 biopsií, teda 24 %. V 290 prípadoch našla rejekciu iba molekulárna analýza, v 260 iba histológia. [1]</p>
<div class="table-responsive" role="region" aria-label="Strata štepu podľa histologického a molekulárneho nálezu" tabindex="0">
<table>
<thead><tr><th scope="col">Nález</th><th scope="col">Strata štepu do 5 rokov</th><th scope="col">HR bez liečby (95 % IS)</th><th scope="col">HR po liečbe (95 % IS)</th></tr></thead>
<tbody>
<tr><th scope="row">H−M− (bez rejekcie)</th><td>10 %</td><td colspan="2">referenčná skupina</td></tr>
<tr><th scope="row">H−M+ (iba molekulárna)</th><td>13 %</td><td>1,79 (1,08 až 2,95)</td><td>1,04 (0,60 až 1,79)</td></tr>
<tr><th scope="row">H+M− (iba histologická)</th><td>12 %</td><td>0,96 (0,52 až 1,75)</td><td>0,88 (0,51 až 1,51)</td></tr>
<tr><th scope="row">H+M+ (zhodná rejekcia)</th><td>20 %</td><td>1,99 (1,16 až 3,42)</td><td>1,60 (1,19 až 2,16)</td></tr>
</tbody>
</table>
</div>
<p><small>HR: pomer hazardov oproti skupine H−M−, IS: interval spoľahlivosti. Zdroj: [1].</small></p>
<p>Súvislosť medzi liečbou a stratou štepu sa medzi skupinami líšila (p pre interakciu 0,004). Prognostický model dosiahol v externej validácii index zhody 0,79. K predpovedi najviac prispievali spojité skóre molekulárneho poškodenia, nie samotné označenie „rejekcia“. [1]</p>
<p>Tento posledný detail je klinicky podstatný. Budúcnosť štepu závisí od rozsahu poškodenia tkaniva a to nemusí byť vyvolané aktívnou rejekciou ani zvratné antirejekčnou liečbou.</p>
<h2>Ako tabuľku čítať</h2>
<p>Všetky pomery hazardov sa vzťahujú na skupinu bez rejekcie. Nejde o priame porovnanie liečených a neliečených pacientov s rovnakým nálezom. Z hodnôt 1,79 a 1,04 preto nemožno vypočítať „účinnosť liečby“.</p>
<p>O liečbe rozhodovali lekári podľa stavu pacienta, funkcie štepu, protilátok a histologického nálezu. Neliečený pacient s pozitívnym molekulárnym nálezom sa mohol od liečeného líšiť práve v tom, čo ovplyvnilo jeho prognózu. Váženie zmierňuje rozdiely len v zaznamenaných premenných.</p>
<p>Pri rejekcii iba v histológii sa zvýšené riziko nepreukázalo, či už pacienti liečbu dostali, alebo nie. Intervaly spoľahlivosti sú však široké a siahajú od polovičného po viac než 1,5-násobný hazard. Vynechať liečbu histologicky potvrdenej rejekcie len preto, že ju MMDx nepotvrdil, štúdia neoprávňuje.</p>
<h2>Čo hovorí Banff</h2>
<p>Správa zo stretnutia Banff 2022 označila transkripčnú diagnostiku z biopsie za sľubnú súčasť klasifikácie, obmedzenú na protilátkami sprostredkovanú rejekciu. Zároveň uviedla, že treba dohodnúť konkrétne klasifikátory, prahové hodnoty a klinické situácie, v ktorých sa má použiť. [3] Stretnutie v roku 2024 klasifikáciu obličky nezmenilo a molekulárne nástroje opísalo ako možnosť budúceho vývoja k pravdepodobnostnému hodnoteniu. [4]</p>
<p>MMDx nie je jediným riešením. Iná medzinárodná skupina vyvinula na 950 biopsiách model založený na konsenzuálnom génovom paneli Banff, ktorý pracuje s bežne spracovaným tkanivom v parafíne. [5] Výsledky jedného systému nemožno automaticky preniesť na druhý.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Ide o observačnú analýzu bez randomizácie liečby. Autori sami navrhujú použiť opísané skupiny pri príprave štúdie liečby riadenej molekulárnym nálezom.</li>
<li>Údaje čerpáme z abstraktu prijatého článku. Neobsahuje podiel indikačných a protokolárnych biopsií, druh antirejekčnej liečby ani počty liečených v jednotlivých skupinách.</li>
<li>Medzi autormi je tvorca systému MMDx Philip Halloran. V inej práci z roku 2025 uviedol podiel v spoločnosti Transcriptome Sciences, ktorá sa zaoberá molekulárnou diagnostikou. [6] Vyhlásenie o konfliktoch záujmov v hodnotenej štúdii sme nemali k dispozícii.</li>
</ul>
<h2>Význam pre prax</h2>
<p>Najväčší prínos možno očakávať tam, kde histologický nález nezodpovedá klinickému obrazu: štep stráca funkciu, sú prítomné protilátky proti HLA darcu alebo mikrovaskulárny zápal, ale kritériá rejekcie splnené nie sú. Molekulárny výsledok vtedy pridáva ďalší dôkaz do spoločnej úvahy nefrológa a patológa. Toto je klinická interpretácia; dostupnosť vyšetrenia treba overiť v príslušnom transplantačnom centre.</p>
<p>Pre nefrológa, ktorý pacienta sleduje mimo transplantačného centra, platí praktickejšie posolstvo. Nález „bez rejekcie“ pri pokračujúcom poklese filtrácie alebo novej albuminúrii neuzatvára diagnostiku a je dôvodom na ďalšiu konzultáciu s centrom.</p>
<h2>Záver</h2>
<p>Molekulárna analýza zmenila zaradenie približne každej štvrtej biopsie a spresnila odhad rizika straty štepu. Či liečba podľa molekulárneho nálezu štepy skutočne zachráni, musí overiť randomizovaná štúdia.</p>
<hr>
<p><em>Text je určený zdravotníckym pracovníkom. Nenahrádza individuálne klinické rozhodnutie, platné odporúčania ani aktuálny súhrn charakteristických vlastností lieku.</em></p>
<h2>Literatúra</h2>
<ol>
<li><small><em>Gaurav Gupta, Stephen R Seelam, Niveditha S Girimaji, Dhiren Kumar, Dipankar Bandyopadhyay, Aryan Neupane, Irfan Moinuddin, Amber Paulus, Pawan Sinhmar, Miklos Z Molnar, Divya Raghavan, Sanjiv Anand, Georg Bohmig, Carsten Herz, Vasil Peev, Philip Halloran, Petra Hrubá, Ondrej Viklicky, Ambreen Azhar. Clinical Utility of Tissue Gene Expression Diagnosis in Kidney Transplants. Journal of the American Society of Nephrology. Online 21. 12. 2026, pred zaradením do čísla časopisu. <a href="https://doi.org/10.1681/ASN.0000001373" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.0000001373</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43222448/" target="_blank" rel="noopener noreferrer">PubMed 43222448</a> · <a href="https://www.ovid.com/10.1681/ASN.0000001373" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Katelynn Madill-Thomsen, Agnieszka Perkowska-Ptasińska, Georg A Böhmig, Farsad Eskandary, Gunilla Einecke, Gaurav Gupta, Philip F Halloran, MMDx-Kidney Study Group. Discrepancy analysis comparing molecular and histology diagnoses in kidney transplant biopsies. American Journal of Transplantation. 2020, 20(5), 1341 až 1350. <a href="https://doi.org/10.1111/ajt.15752" target="_blank" rel="noopener noreferrer">DOI 10.1111/ajt.15752</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31846554/" target="_blank" rel="noopener noreferrer">PubMed 31846554</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S1600613522223193" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Maarten Naesens, Candice Roufosse, Mark Haas, Carmen Lefaucheur, Roslyn B Mannon, Benjamin A Adam, Olivier Aubert, Georg A Böhmig, Jasper Callemeyn, Marian Clahsen-van Groningen, Lynn D Cornell, Anthony J Demetris, Cinthia B Drachenberg, Gunilla Einecke, Agnes B Fogo, Ian W Gibson, Philip Halloran, Luis G Hidalgo, Catherine Horsfield, Edmund Huang, Željko Kikić, Nicolas Kozakowski, Brian Nankivell, Marion Rabant, Parmjeet Randhawa, Leonardo V Riella, Ruth Sapir-Pichhadze, Carrie Schinstock, Kim Solez, Anat R Tambur, Olivier Thaunat, Chris Wiebe, Dina Zielinski, Robert Colvin, Alexandre Loupy, Michael Mengel. The Banff 2022 Kidney Meeting Report: Reappraisal of microvascular inflammation and the role of biopsy-based transcript diagnostics. American Journal of Transplantation. 2024, 24(3), 338 až 349. <a href="https://doi.org/10.1016/j.ajt.2023.10.016" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ajt.2023.10.016</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38032300/" target="_blank" rel="noopener noreferrer">PubMed 38032300</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S1600613523008183" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Maarten Naesens, Candice Roufosse, Lynn D Cornell, Mark Haas, Roslyn B Mannon, Marjan Afrouzian, Enver Akalin, Nada Alachkar, Mariam P Alexander, Serena M Bagnasco, Ibrahim Batal, Georg A Böhmig, Peter Boor, Verena Broecker, Anthony Chang, Marian Clahsen-Van Groningen, Shana M Coley, Robert B Colvin, Darshana Dadhania, Cinthia B Drachenberg, Michelle Elias, Alton B Farris, Agnes B Fogo, Kevin Fowler, Ian W Gibson, Valentin Goutaudier, Edmund Huang, Syed A Husain, Annette M Jackson, Jesper Kers, Željko Kikić, Nicolas Kozakowski, Vanderlene Kung, Helen Liapis, Kevin Louis, Thangamani Muthukumar, Brian Nankivell, Desley A H Neil, Marion Rabant, Parmjeet Randhawa, Leonardo V Riella, Ivy Rosales, Virginie Royal, Ruth Sapir-Pichhadze, Thomas Schachtner, Carrie Schinstock, Surya V Seshan, Adnan Sharif, Kim Solez, Olivier Thaunat, Dominique Van Midden, Pedro Ventura-Aguiar, Michelle Willicombe, Carmen Lefaucheur, Alexandre Loupy, Michael Mengel. The Banff 2024 Kidney Meeting Report: Rejection as a spectrum of phenotypes and focus on differential diagnostic reasoning. American Journal of Transplantation. 2026, 26(5), 922 až 936. <a href="https://doi.org/10.1016/j.ajt.2026.01.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ajt.2026.01.018</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41888020/" target="_blank" rel="noopener noreferrer">PubMed 41888020</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S1600613526000407" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Dina Zielinski, Valentin Goutaudier, Marta Sablik, Gillian Divard, Olivier Aubert, Alexis Piedrafita, Fariza Mezine, Jessy Dagobert, Anais Certain, Blaise Robin, Juliette Gueguen, Marion Rabant, Jean-Paul Duong van Huyen, Aurélie Sannier, Christine Randoux-Lebrun, Mehdi Maanaoui, Arnaud Lionet, Jean-Baptiste Gibier, Viviane Gnemmi, Moglie Le Quintrec, Bertrand Chauveau, Agathe Vermorel, Lionel Couzi, Oriol Bestard, Michelle Elias, Kevin Louis, Ivy A Rosales, R Neal Smith, Vanderlene L Kung, Dany Anglicheau, Christophe Legendre, Arnaud Del Bello, Edmund Huang, Benjamin Adam, Nassim Kamar, Robert B Colvin, Michael Mengel, Carmen Lefaucheur, Alexandre Loupy. Molecular diagnosis of kidney allograft rejection based on the Banff Human Organ Transplant gene panel: A multicenter international study. American Journal of Transplantation. 2025, 25(8), 1631 až 1642. <a href="https://doi.org/10.1016/j.ajt.2025.04.025" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ajt.2025.04.025</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40345499/" target="_blank" rel="noopener noreferrer">PubMed 40345499</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S1600613525002308" target="_blank" rel="noopener noreferrer">Vydavateľ</a> Oprava: American Journal of Transplantation. 2026, 26(7), 1765 až 1766.</em></small></li>
<li><small><em>Katelynn S Madill-Thomsen, Luis G Hidalgo, Zachary P Demko, Philippe M Gauthier, Adam Prewett, Dave Lowe, Jessica J Chang, Martina Mackova, Klemens Budde, Jonathan S Bromberg, Philip F Halloran, Trifecta-Kidney Study Group. Defining Relationships Among Tests for Kidney Transplant Antibody-Mediated Rejection. Kidney International Reports. 2025, 10(9), 3225 až 3238. <a href="https://doi.org/10.1016/j.ekir.2025.06.017" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2025.06.017</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40980666/" target="_blank" rel="noopener noreferrer">PubMed 40980666</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2468024925003870" target="_blank" rel="noopener noreferrer">Vydavateľ</a> Oprava: Kidney International Reports. 2026, 11(5), 106407.</em></small></li>
</ol>
<h3>Poznámka k dôkazom</h3>
<p>Hlavnú štúdiu [1] a práce [2 až 5] sme overili podľa abstraktov v databáze PubMed, údaj o podiele v spoločnosti [6] podľa voľne dostupného plného textu. Plný text hlavnej štúdie nebol dostupný. Hodnoty v tabuľke sú prevzaté z jej abstraktu.</p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=rejekcia-oblickoveho-stepu-bez-dsa-kotry">Rejekcia obličkového štepu bez detegovateľných DSA v registri KOTRY</a></li>
<li><a href="article.php?slug=fenotyp-rejekcie-banff-prognoza-stepu">Ako sa mení prognóza štepu s ďalším bioptickým nálezom</a></li>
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
    'log_prefix' => 'add_molekularna-diagnostika-biopsia-transplantovanej-oblicky-mmdx_article',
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
