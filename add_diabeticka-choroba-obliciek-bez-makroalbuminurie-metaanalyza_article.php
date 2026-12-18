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
    'title'        => 'Diabetická choroba obličiek bez makroalbuminúrie: čo ukazujú biopsie',
    'slug'         => 'diabeticka-choroba-obliciek-bez-makroalbuminurie-metaanalyza',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'V biopticky potvrdených súboroch pri diabete 2. typu chýbala makroalbuminúria až u polovice pacientov. Bioptické lézie boli v priemere miernejšie, súhrnné odhady však stoja len na troch kohortách.',
    'content'      => <<<'HTML'
<p>Diabetická choroba obličiek bez makroalbuminúrie nie je zriedkavá výnimka. V súboroch pacientov s diabetom 2. typu, u ktorých bola diabetická choroba obličiek potvrdená biopsiou, nemala makroalbuminúriu takmer polovica, a to aj pri zníženej glomerulovej filtrácii. Nový systematický prehľad a metaanalýza, ktorú publikovali Xiaoyan Zhu, Yan Zeng a spoluautori, ukazuje, že bioptické nálezy sú pri tomto fenotype v priemere miernejšie. Súhrnné odhady však stoja na troch kohortách a vychádzajú z pacientov, ktorých lekári vybrali na biopsiu.</p>
<p>Z klinického hľadiska je dôležitý najmä druhý rozmer práce. Ak bioptický obraz a albuminúria nejdú vždy spolu, nemožno sa pri hodnotení obličiek u diabetika spoliehať iba na albuminúriu. Autori odporúčajú sledovať aj vývoj eGFR, retinopatiu a kardiovaskulárne riziko. Tento záver je v súlade s epidemiologickými údajmi, ktoré už dlhšie ukazujú, že pokles filtrácie môže u diabetikov 2. typu prebiehať aj bez predchádzajúcej albuminúrie.</p>
<figure>
<img src="img/diabeticka-choroba-obliciek-bez-makroalbuminurie-metaanalyza.png" alt="Ilustračná scéna priesvitnej obličky s jemným glomerulom v popredí a zvýraznenými drobnými tepničkami, bez viditeľného úniku bielkoviny." width="1600" height="1000">
<figcaption>
Ilustračná poloschematická scéna obličky a glomerulu. Nejde o histologickú snímku ani o nález konkrétneho pacienta.
</figcaption>
</figure>
<h2>Klasický model a jeho trhliny</h2>
<p>Klasická predstava diabetickej nefropatie opisuje postupnosť: hyperfiltrácia, mikroalbuminúria, makroalbuminúria a až potom pokles glomerulovej filtrácie. Tento model vznikol prevažne na pacientoch s diabetom 1. typu. Pri diabete 2. typu sa ukázal ako neúplný. V britskej štúdii UKPDS 74, ktorú publikovali Ravi Retnakaran a spoluautori, sa počas mediánu 15 rokov rozvinulo poškodenie funkcie obličiek u 1 132 zo 4 006 pacientov s úplnými údajmi a 575 z nich, teda 51 %, nemalo predtým albuminúriu. Rizikové faktory albuminúrie a poklesu funkcie sa navyše líšili. [2]</p>
<p>Taliansku kohortu RIACE s 15 773 pacientmi s diabetom 2. typu analyzovali Giuseppe Penno a spoluautori. Znížená eGFR bez albuminúrie bola spojená s vyššou mortalitou (upravený pomer rizík 1,58; 95 % interval spoľahlivosti 1,43 až 1,75) podobne ako samotná albuminúria (1,45; 1,33 až 1,58). Najvyššie riziko mala kombinácia oboch (2,08; 1,88 až 2,30). Fenotyp bez albuminúrie teda nie je prognosticky nevinný, aj keď sa jeho rizikové faktory čiastočne líšia. [3]</p>
<p>V systematickom prehľade Shi a spoluautorov z roku 2022 boli pacienti s diabetickou chorobou obličiek bez albuminúrie oproti albuminurickému fenotypu v priemere o niečo starší, častejšie ženy, mali kratšie trvanie diabetu, nižší HbA1c a tlak krvi a menej často retinopatiu. Autori prehľadu opísali u tohto fenotypu výraznejšie tubulointersticiálne a cievne lézie pri miernejších typických glomerulových zmenách. Tento záver sa líši od novej metaanalýzy a jeho vysvetlenie je dôležité pre interpretáciu oboch prác. [4]</p>
<h2>Čo nová metaanalýza skúmala</h2>
<p>Autori prehľadali databázy PubMed, Embase, Web of Science a Cochrane Library do septembra 2026. Hľadali štúdie s biopticky potvrdenou diabetickou chorobou obličiek pri diabete 2. typu, ktoré uvádzali skupinu pacientov bez makroalbuminúrie. Riziko skreslenia hodnotili nástrojmi prispôsobenými typu štúdie. Do prehľadu zaradili 42 štúdií zo šiestich krajín: 18 prierezových, 22 kohortových a dve randomizované štúdie. Kvantitatívne spojili tri nezávislé kohorty modelom náhodných efektov s Hartungovou a Knappovou úpravou. Ostatné štúdie spracovali opisne. [1]</p>
<p>Porovnávanou skupinou bola diabetická choroba obličiek s makroalbuminúriou. Skupina „bez makroalbuminúrie“ teda zahŕňala pacientov s normoalbuminúriou aj s mikroalbuminúriou. Tento rozdiel oproti prácam, ktoré porovnávajú fenotyp bez akejkoľvek albuminúrie s albuminurickým, je pri porovnávaní výsledkov podstatný.</p>
<h2>Výsledky</h2>
<p>Podiel pacientov bez makroalbuminúrie bol 10,7 až 16,7 % v kohortách obmedzených na eGFR pod 60 ml/min/1,73 m² a 49,7 % v kohortách s celým rozsahom eGFR. Autori výslovne upozorňujú, že ide o súbory vybrané na biopsiu, ktoré nereprezentujú bežnú populáciu diabetikov. [1]</p>
<div class="table-responsive" role="region" aria-label="Súhrnné pomery šancí bioptických lézií pri diabetickej chorobe obličiek bez makroalbuminúrie" tabindex="0">
<table>
<thead>
<tr><th scope="col">Bioptický nález (bez makroalbuminúrie oproti makroalbuminúrii)</th><th scope="col">Pomer šancí</th><th scope="col">95 % interval spoľahlivosti</th></tr>
</thead>
<tbody>
<tr><th scope="row">Závažné glomerulové lézie</th><td>0,10</td><td>0,01 až 1,03</td></tr>
<tr><th scope="row">Intersticiálna fibróza a tubulárna atrofia ≥ 25 %</th><td>0,16</td><td>0,03 až 0,98</td></tr>
<tr><th scope="row">Arteriolárna hyalinóza</th><td>0,21</td><td>0,13 až 0,34</td></tr>
</tbody>
</table>
</div>
<p>Pri všetkých troch typoch lézií smerovali odhady k miernejšiemu nálezu bez makroalbuminúrie. Pri závažných glomerulových léziách interval spoľahlivosti zahŕňal neprítomnosť rozdielu. Pri intersticiálnej fibróze a tubulárnej atrofii bola horná hranica tesne pod 1, čo pri troch kohortách znamená krehký výsledok. Najpresnejší bol odhad pre arteriolárnu hyalinózu s nulovou heterogenitou medzi štúdiami. Autori súhrnne opisujú disociáciu medzi patológiou a albuminúriou: miernejšie glomerulové, tubulointersticiálne aj cievne lézie bez makroalbuminúrie, no s existujúcim poškodením. [1]</p>
<h2>Prečo sa výsledky líšia od starších prehľadov</h2>
<p>Rozpor s prehľadom Shi a spoluautorov, kde boli pri fenotype bez albuminúrie opisované výraznejšie tubulointersticiálne a cievne lézie, má niekoľko možných vysvetlení. Prvým je komparátor. Nová metaanalýza porovnáva pacientov bez makroalbuminúrie, vrátane mikroalbuminúrie, s makroalbuminurickými, kým starší prehľad porovnával fenotyp bez albuminúrie s albuminurickým. Druhým je, že starší prehľad hodnotil biopsie len v časti štúdií a jeho patologické závery boli opisné. Tretím je výber na biopsiu: pacient s diabetom bez albuminúrie sa biopsuje zriedka, spravidla pre atypický priebeh, a súbor bioptovaných pacientov tak môže mať inú skladbu nálezov než celá populácia. [1, 4]</p>
<p>Z oboch prác vyplýva, že diabetická choroba obličiek bez výraznej albuminúrie je heterogénna skupina. Zahŕňa pacientov s miernejším klasickým diabetickým poškodením, pacientov s prevahou cievnych a ischemických zmien a pacientov s inými súbežnými ochoreniami obličiek. Prehľad Eun Roh a Nan Hee Kim z roku 2026 uvádza, že fenotyp bez albuminúrie tvorí približne 20 až 40 % diabetickej choroby obličiek a 39 až 55 % prípadov so zníženou funkciou obličiek, a medzi mechanizmami spomína intrarenálne cievne ochorenie, tubulointersticiálne poškodenie a prekonané akútne poškodenie obličiek. [5]</p>
<p>Patologická klasifikácia diabetickej nefropatie podľa Renal Pathology Society, ktorú publikovali Thijs W. Cohen Tervaert a spoluautori v roku 2010, hodnotí glomerulové triedy oddelene od intersticiálneho a cievneho postihnutia. Práve preto sa dá v biopsiách sledovať, že glomerulová trieda a intersticiálne či cievne zmeny nemusia ísť súbežne. Nová metaanalýza sa opiera o rôzne definície „závažných glomerulových lézií“ v zahrnutých štúdiách, čo je ďalší zdroj neistoty. [1, 6]</p>
<h2>Čo z toho vyplýva pre prax</h2>
<p>Pre diabetológa, internistu aj nefrológa z práce nevyplýva nový postup, ale potvrdenie zásady, ktorá je už súčasťou odporúčaní: chorobu obličiek u diabetika treba hľadať aj podľa eGFR, nie iba podľa albuminúrie. Konsenzus American Diabetes Association a KDIGO z roku 2022 odporúča pri diabete a chronickej chorobe obličiek sledovať pomer albumínu a kreatinínu v moči aj eGFR. Klasifikácia chronickej choroby obličiek podľa KDIGO kombinuje kategóriu filtrácie a albuminúrie práve preto, že nesú samostatnú prognostickú informáciu. [7, 8]</p>
<p>Pri pacientovi s diabetom 2. typu, ktorému klesá eGFR bez výraznej albuminúrie, je užitočné zvážiť aj iné príčiny poškodenia obličiek: renovaskulárne ochorenie, nefrotoxické lieky, opakované epizódy akútneho poškodenia obličiek, obštrukciu alebo inú glomerulopatiu. Indikácia na biopsiu zostáva individuálna a nová metaanalýza ju nemení. Neprítomnosť makroalbuminúrie neznamená nízke kardiovaskulárne riziko, ako ukázala kohorta RIACE. Liečba zameraná na ochranu obličiek a srdca sa preto pri zníženej eGFR riadi platnými odporúčaniami pre chronickú chorobu obličiek pri diabete, nie prítomnosťou albuminúrie samotnej. [3, 7]</p>
<p>Otvorenou otázkou zostáva, či sa účinok nefroprotektívnych liekov líši podľa fenotypu. Veľké randomizované štúdie s inhibítormi SGLT2, finerenónom a agonistami receptora GLP-1 zaraďovali prevažne pacientov s albuminúriou. Pre pacientov bez albuminúrie sú dôkazy slabšie a pochádzajú najmä z podskupín a širších štúdií. Autori metaanalýzy preto správne volajú po prospektívnych štúdiách zameraných na tento fenotyp. [1]</p>
<h2>Limity</h2>
<ul>
<li>Kvantitatívna syntéza stojí na troch kohortách, preto sú súhrnné odhady neisté a citlivé na jednotlivé štúdie.</li>
<li>Všetci pacienti podstúpili biopsiu, čo znamená výrazný výber. Podiely a nálezy nemožno prenášať na bežnú populáciu diabetikov.</li>
<li>Skupina bez makroalbuminúrie zahŕňala aj mikroalbuminúriu, čo sťažuje porovnanie s prácami o fenotype bez albuminúrie.</li>
<li>Definície závažných lézií a hraníc albuminúrie sa medzi štúdiami líšili.</li>
<li>Článok vychádza z abstraktu. Plný text vrátane zoznamu štúdií a analýz citlivosti nebol v čase prípravy voľne dostupný.</li>
</ul>
<h2>Záver</h2>
<p>V biopticky potvrdených súboroch pacientov s diabetom 2. typu je diabetická choroba obličiek bez makroalbuminúrie častá a jej bioptický obraz je v priemere miernejší. Súhrnné odhady sú však založené na troch kohortách a na vybraných pacientoch. Pre prax práca potvrdzuje, že hodnotenie obličiek u diabetika má zahŕňať eGFR a jej vývoj spolu s albuminúriou, retinopatiou a kardiovaskulárnym rizikom.</p>
<hr>
<p><em>Článok je určený zdravotníckym pracovníkom. Nenahrádza individuálne posúdenie pacienta.</em></p>
<h2>Zdroje</h2>
<ol>
<li><small><em>Xiaoyan Zhu, Yu Ma, Liuye Quan, Wei Dai, Qinghua Zhang, Qiongdan Hu, Yan Zeng. Clinicopathological features and prognosis of non-macroalbuminuric diabetic kidney disease: a systematic review and meta-analysis. Journal of Nephrology. 2026, aajag310. <a href="https://doi.org/10.1093/joneph/aajag310" target="_blank" rel="noopener noreferrer">DOI 10.1093/joneph/aajag310</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43209170/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Ravi Retnakaran, Carole A. Cull, Kerensa I. Thorne, Amanda I. Adler, Rury R. Holman, for the UKPDS Study Group. Risk Factors for Renal Dysfunction in Type 2 Diabetes. Diabetes. 2006, 55(6), 1832-1839. <a href="https://doi.org/10.2337/db05-1620" target="_blank" rel="noopener noreferrer">DOI 10.2337/db05-1620</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/16731850/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Giuseppe Penno, Anna Solini, Emanuela Orsi, Enzo Bonora, Cecilia Fondelli, Roberto Trevisan, Monica Vedovato, Franco Cavalot, Olga Lamacchia, Marco Scardapane, Antonio Nicolucci, Giuseppe Pugliese, Renal Insufficiency And Cardiovascular Events (RIACE) Study Group. Non-albuminuric renal impairment is a strong predictor of mortality in individuals with type 2 diabetes: the Renal Insufficiency And Cardiovascular Events (RIACE) Italian multicentre study. Diabetologia. 2018, 61(11), 2277-2289. <a href="https://doi.org/10.1007/s00125-018-4691-2" target="_blank" rel="noopener noreferrer">DOI 10.1007/s00125-018-4691-2</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30032426/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Shaomin Shi, Lihua Ni, Ling Gao, Xiaoyan Wu. Comparison of Nonalbuminuric and Albuminuric Diabetic Kidney Disease Among Patients With Type 2 Diabetes: A Systematic Review and Meta-Analysis. Frontiers in Endocrinology. 2022, 13, 871272. <a href="https://doi.org/10.3389/fendo.2022.871272" target="_blank" rel="noopener noreferrer">DOI 10.3389/fendo.2022.871272</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35721745/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC9203723/" target="_blank" rel="noopener noreferrer">Plný text v PubMed Central</a></em></small></li>
<li><small><em>Eun Roh, Nan Hee Kim. Non-Albuminuric Diabetic Kidney Disease: Pathophysiology and Clinical Implications. Diabetes &amp; Metabolism Journal. 2026, 50(6), 1058-1069. <a href="https://doi.org/10.4093/dmj.2026.1009" target="_blank" rel="noopener noreferrer">DOI 10.4093/dmj.2026.1009</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43059047/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13785758/" target="_blank" rel="noopener noreferrer">Plný text v PubMed Central</a></em></small></li>
<li><small><em>Thijs W. Cohen Tervaert, Antien L. Mooyaart, Kerstin Amann, Arthur H. Cohen, H. Terence Cook, Cinthia B. Drachenberg, Franco Ferrario, Agnes B. Fogo, Mark Haas, Emile de Heer, Kensuke Joh, Laure H. Noël, Jai Radhakrishnan, Surya V. Seshan, Ingeborg M. Bajema, Jan A. Bruijn. Pathologic Classification of Diabetic Nephropathy. Journal of the American Society of Nephrology. 2010, 21(4), 556-563. <a href="https://doi.org/10.1681/ASN.2010010010" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.2010010010</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/20167701/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Ian H. de Boer, Kamlesh Khunti, Tami Sadusky, Katherine R. Tuttle, Joshua J. Neumiller, Connie M. Rhee, Sylvia E. Rosas, Peter Rossing, George Bakris. Diabetes Management in Chronic Kidney Disease: A Consensus Report by the American Diabetes Association (ADA) and Kidney Disease: Improving Global Outcomes (KDIGO). Diabetes Care. 2022, 45(12), 3075-3090. <a href="https://doi.org/10.2337/dci22-0027" target="_blank" rel="noopener noreferrer">DOI 10.2337/dci22-0027</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36189689/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC9870667/" target="_blank" rel="noopener noreferrer">Plný text v PubMed Central</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group. KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney International. 2024, 105(4S), S117-S314. <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
</ol>
<p><small><em>Poznámka k dôkazom: Hlavná práca bola overená v zázname PubMed a v Crossrefe na úrovni abstraktu. Ostatné práce boli overené v abstraktoch v PubMed. Konsenzus ADA a KDIGO a klasifikácia KDIGO sú citované vo všeobecnej rovine bez čísel jednotlivých odporúčaní.</em></small></p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=ckd-pri-diabete-skrining-vrstvena-kardiorenalna-liecba">Chronická choroba obličiek pri diabete: včasný skríning a vrstvená kardiorenálna liečba</a></li>
<li><a href="article.php?slug=diabeticka-choroba-obliciek-bez-zahad">Diabetická choroba obličiek bez záhad</a></li>
<li><a href="article.php?slug=albuminuria-uacr-workshop-nkf-impact">Albuminúria pri chronickej chorobe obličiek. Kedy uprednostniť pomer albumínu ku kreatinínu?</a></li>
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
    'log_prefix' => 'add_diabeticka-choroba-obliciek-bez-makroalbuminurie-metaanalyza_article',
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
