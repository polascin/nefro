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
    'title'        => 'Hemoperfúzia s membránou MCO: lepšie odstraňovanie stredných molekúl a otázka kardiovaskulárnych príhod',
    'slug'         => 'hemoperfuzia-mco-membrana-kardiovaskularne-prihody',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'V retrospektívnej kohorte 344 pacientov odstránila kombinácia hemoperfúzie a membrány MCO viac stredných molekúl než vysokoprietoková hemodialýza. Pomer rizík kardiovaskulárnych príhod 0,27 je len exploračná asociácia.',
    'content'      => <<<'HTML'
<p>Kombinácia hemoperfúzie a hemodialýzy s membránou so stredným hraničným bodom (MCO) odstránila v dvojcentrovej čínskej kohorte počas jednej procedúry väčší podiel β2-mikroglobulínu, parathormónu, fosforu a zápalových markerov než vysokoprietoková hemodialýza. Pri močovine a kreatiníne sa metódy nelíšili. Po štatistickom vážení bol pomer rizík prvej zloženej kardiovaskulárnej príhody 0,27 (95 % interval spoľahlivosti 0,14 až 0,51). Autori tento výsledok sami označujú za exploračnú asociáciu, ktorá potrebuje prospektívne potvrdenie.</p>
<p>Retrospektívna práca, ktorú publikovali Ji Ma a Fawen Cao, sa pýta na dôležitú otázku: či lepšie odstraňovanie stredných molekúl a toxínov viazaných na bielkoviny môže znížiť kardiovaskulárne riziko pacientov liečených dialýzou. Dizajn štúdie však na túto otázku odpovedať nemôže. Pomer rizík takejto veľkosti z nerandomizovaného porovnania treba čítať opatrne a výsledok jednej procedúry neposkytuje podklad na zmenu dialyzačného predpisu.</p>
<figure>
<img src="img/hemoperfuzia-mco-membrana-kardiovaskularne-prihody.png" alt="Ilustračná scéna mimotelového okruhu s priesvitnou adsorpčnou kolónou a dialyzátorom zapojenými za sebou, so svetelnými časticami zachytávanými v kolóne." width="1600" height="1000">
<figcaption>
Ilustračná poloschematická scéna sériového zapojenia hemoperfúznej kolóny a dialyzátora. Nejde o zobrazenie konkrétneho výrobku ani zariadenia.
</figcaption>
</figure>
<h2>Prečo stredné molekuly a toxíny viazané na bielkoviny</h2>
<p>Vysokoprietoková hemodialýza účinne odstraňuje malé molekuly rozpustné vo vode, ako je močovina a kreatinín. Stredné molekuly, napríklad β2-mikroglobulín, voľné ľahké reťazce imunoglobulínov alebo niektoré cytokíny, prechádzajú membránou obmedzene. Toxíny viazané na albumín, ako indoxylsulfát a p-krezylsulfát, sa difúziou odstraňujú len vo voľnej frakcii. Observačné štúdie spájajú vyššie koncentrácie týchto látok s kardiovaskulárnymi príhodami a mortalitou, kauzalita však zostáva nepreukázaná.</p>
<p>Na lepšie odstraňovanie väčších molekúl sa používajú dva prístupy. Membrány MCO majú väčšie póry, ktoré prepúšťajú stredné molekuly, a pritom obmedzujú straty albumínu. Hemoperfúzia vedie krv cez kolónu so sorbentom, typicky živicou, ktorá látky zachytáva adsorpciou bez ohľadu na ich veľkosť a väzbu na bielkoviny. V Číne sa kombinácia hemoperfúzie a hemodialýzy používa pomerne široko, v Európe zostáva skôr výnimkou.</p>
<h2>Čo vieme o oboch prístupoch</h2>
<p>Randomizovaná štúdia, ktorú publikovali Daniel Weiner a spoluautori, porovnala 24-týždňovú liečbu dialyzátorom MCO a vysokoprietokovým dialyzátorom u 172 pacientov. Redukčný pomer voľných ľahkých reťazcov λ bol po 24 týždňoch 33 % oproti 17 % (p &lt; 0,001) a predialyzačná koncentrácia albumínu zostala porovnateľná (4,0 oproti 4,1 g/dl). Štúdia bola zameraná na odstraňovanie látok a bezpečnosť, nie na klinické príhody. [2]</p>
<p>Systematický prehľad a metaanalýza, ktorú publikovali Maryam Kandi a spoluautori, spojila 22 štúdií s 1 811 pacientmi, z toho šesť randomizovaných. Pri membráne MCO sa zlepšila kvalita života, svrbenie a čas zotavenia po dialýze a menej bolo hospitalizácií a infekcií, s rôznou istotou dôkazov. Pri celkovej mortalite sa rozdiel nezistil (rozdiel rizík −0,4 %; 95 % interval spoľahlivosti −2,8 až 2,1 %; stredná istota). [3]</p>
<p>Pri hemoperfúzii je najväčšou randomizovanou prácou multicentrická čínska štúdia, ktorú publikovali Delong Zhao a spoluautori, so 438 pacientmi s chronickým svrbením. Pridanie hemoperfúzie k nízkoprietokovej alebo vysokoprietokovej hemodialýze znížilo po 12 mesiacoch β2-mikroglobulín a parathormón a zmiernilo svrbenie. Ani táto štúdia nebola navrhnutá na hodnotenie kardiovaskulárnych príhod. O hemoperfúzii pri svrbení sme podrobnejšie písali v samostatnom článku. [4]</p>
<h2>Nová kohorta</h2>
<p>Do retrospektívnej kohorty v dvoch centrách z rokov 2019 až 2024 vstúpilo 344 pacientov liečených udržiavacou dialýzou. Kombinovanú liečbu hemoperfúziou a membránou MCO dostávalo 154 pacientov, vysokoprietokovú hemodialýzu 190. Redukčné pomery po jednej procedúre autori korigovali na hemokoncentráciu podľa celkovej bielkoviny pred dialýzou a po nej. To je dôležité, pretože ultrafiltrácia zahusťuje krv a bez korekcie by sa pokles koncentrácie látok podhodnotil. [1]</p>
<p>Rozdiely vo vstupných charakteristikách autori vyrovnávali stabilizovaným vážením inverznou pravdepodobnosťou liečby. Čas do prvej zloženej kardiovaskulárnej príhody modelovali Coxovým modelom špecifickým pre príčinu a modelom podľa Finea a Graya, ktorý zohľadňuje úmrtie ako konkurenčnú udalosť. Presné zloženie kardiovaskulárneho ukazovateľa, frekvenciu hemoperfúzie a typ kolóny abstrakt neuvádza. [1]</p>
<h2>Výsledky</h2>
<p>Po korekcii na hemokoncentráciu bola pri kombinovanej liečbe väčšia redukcia β2-mikroglobulínu, parathormónu, fosforu, C-reaktívneho proteínu a interleukínu 6 (pri všetkých p ≤ 0,003). Pri močovinovom dusíku a kreatiníne sa metódy nelíšili. Kardiovaskulárnych príhod bolo pri kombinovanej liečbe menej, s pomerom rizík po vážení 0,271 (95 % interval spoľahlivosti 0,143 až 0,511). Úmrtie pred kardiovaskulárnou príhodou sa medzi skupinami nelíšilo (pomer rizík 1,175; 0,570 až 2,422). [1]</p>
<p>Sledovanie sa končilo prvou kardiovaskulárnou príhodou. Údaje o vitálnom stave po nej preto chýbali a celkovú mortalitu nebolo možné vyhodnotiť. Autori v závere zdôrazňujú, že redukčné pomery z jednej procedúry sú náhradné ukazovatele odstraňovania látok a nedokazujú dlhodobý klinický prínos. [1]</p>
<h2>Ako výsledky čítať</h2>
<p>Pomer rizík 0,27 znamená zníženie rizika o viac než 70 %. Taký veľký účinok pri kardiovaskulárnych príhodách nebýva pozorovaný ani pri najúčinnejších liekoch v randomizovaných štúdiách. Pri retrospektívnom porovnaní treba preto najprv zvažovať iné vysvetlenia. Výber liečby nebol náhodný. Ak sa kombinovaná liečba ponúkala pacientom v lepšom stave, s lepšou adherenciou alebo s lepším prístupom k zdravotnej starostlivosti, vyrovnanie zaznamenaných premenných tieto rozdiely úplne neodstráni. Na metódu vyrovnania sa dajú použiť len premenné, ktoré boli zaznamenané. [1]</p>
<p>Intervencia je navyše kombinovaná. Ani pri priaznivom výsledku nemožno určiť, či prispela hemoperfúzia, membrána MCO, ich súčet alebo iné rozdiely v starostlivosti, ktoré s výberom liečby súviseli. Metaanalýza membrán MCO pritom pri mortalite rozdiel nezistila. [1, 3]</p>
<p>Redukčný pomer C-reaktívneho proteínu a interleukínu 6 počas jednej procedúry vypovedá o ich odstránení adsorpciou alebo filtráciou, nie o zmiernení chronického zápalu. Koncentrácie zápalových markerov sa po procedúre môžu vrátiť na pôvodnú úroveň. Na posúdenie protizápalového účinku by boli potrebné opakované merania predialyzačných koncentrácií v čase.</p>
<p>Chýbajúca celková mortalita je ďalší podstatný problém. Ak by kombinovaná liečba znižovala kardiovaskulárne príhody a zároveň zvyšovala iné riziká, napríklad infekčné či krvácavé, zložený ukazovateľ s ukončením sledovania pri prvej príhode by to nezachytil. Hemoperfúzia znamená aj dlhší čas mimotelového okruhu a väčšiu antikoagulačnú záťaž. Nežiaduce udalosti abstrakt neuvádza.</p>
<h2>Čo z toho vyplýva pre prax</h2>
<p>Pre slovenské dialyzačné strediská z práce nevyplýva odporúčanie zavádzať kombináciu hemoperfúzie a hemodialýzy na kardiovaskulárnu prevenciu. Dostupné randomizované údaje podporujú hemoperfúziu pri ťažkom uremickom svrbení a membrány MCO pri ukazovateľoch kvality života a odstraňovaní stredných molekúl. Priama porovnávacia štúdia s kardiovaskulárnymi príhodami a celkovou mortalitou ako primárnymi ukazovateľmi zatiaľ chýba. [2, 3, 4]</p>
<p>Ak má stredisko k dispozícii hemodiafiltráciu online, treba pri úvahách o odstraňovaní stredných molekúl zohľadniť aj ju. Konvekčné metódy majú vlastný dôkazový základ z randomizovaných štúdií s mortalitou. Porovnanie hemodiafiltrácie, membrán MCO a hemoperfúzie v jednej populácii však chýba a nepriame porovnávanie výsledkov z rôznych štúdií nie je spoľahlivé.</p>
<h2>Limity</h2>
<ul>
<li>Retrospektívna kohorta s nenáhodným výberom liečby. Vyrovnanie skupín váhovaním zohľadní iba zaznamenané premenné.</li>
<li>Kombinovaná intervencia neumožňuje oddeliť účinok hemoperfúzie a membrány MCO.</li>
<li>Redukčné pomery z jednej procedúry sú náhradné ukazovatele.</li>
<li>Sledovanie sa končilo prvou kardiovaskulárnou príhodou, celková mortalita nebola zachytená.</li>
<li>Abstrakt neuvádza zloženie kardiovaskulárneho ukazovateľa, frekvenciu hemoperfúzie, typ kolóny ani nežiaduce udalosti.</li>
<li>Článok vychádza z abstraktu. Plný text nebol v čase prípravy voľne dostupný.</li>
</ul>
<h2>Záver</h2>
<p>Kombinácia hemoperfúzie a membrány MCO odstraňovala počas jednej procedúry viac stredných molekúl a zápalových markerov než vysokoprietoková hemodialýza a v retrospektívnej kohorte súvisela s menším počtom kardiovaskulárnych príhod. Veľkosť asociácie, nenáhodný výber liečby, kombinovaná intervencia a chýbajúca celková mortalita však neumožňujú vyvodiť kauzálny záver. Ide o hypotézu pre randomizovanú štúdiu, nie o dôvod meniť dialyzačný predpis.</p>
<hr>
<p><em>Článok je určený zdravotníckym pracovníkom. Nenahrádza individuálne posúdenie pacienta.</em></p>
<h2>Zdroje</h2>
<ol>
<li><small><em>Ji Ma, Fawen Cao. Hemoperfusion plus Medium-Cutoff Membrane Dialysis versus High-Flux Hemodialysis: Single-Session Clearance and Exploratory Cardiovascular Associations in Kidney Failure. Journal of Nephrology. 2026, aajag314. Online vydanie zo 17. decembra 2026. <a href="https://doi.org/10.1093/joneph/aajag314" target="_blank" rel="noopener noreferrer">DOI 10.1093/joneph/aajag314</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43209180/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Daniel E. Weiner, Luke Falzon, Line Skoufos, Angelito Bernardo, Werner Beck, Mengqi Xiao, Ha Tran. Efficacy and Safety of Expanded Hemodialysis with the Theranova 400 Dialyzer. Clinical Journal of the American Society of Nephrology. 2020, 15(9), 1310-1319. <a href="https://doi.org/10.2215/CJN.01210120" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.01210120</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32843372/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC7480550/" target="_blank" rel="noopener noreferrer">Plný text v PubMed Central</a></em></small></li>
<li><small><em>Maryam Kandi, Romina Brignardello-Petersen, Rachel Couban, Celina Wu, Gihad Nesrallah. Clinical Outcomes With Medium Cut-Off Versus High-Flux Hemodialysis Membranes: A Systematic Review and Meta-Analysis. Canadian Journal of Kidney Health and Disease. 2022, 9, 20543581211067087. <a href="https://doi.org/10.1177/20543581211067087" target="_blank" rel="noopener noreferrer">DOI 10.1177/20543581211067087</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35083060/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8785433/" target="_blank" rel="noopener noreferrer">Plný text v PubMed Central</a></em></small></li>
<li><small><em>Delong Zhao, Yuanda Wang, Yong Wang, Aili Jiang, Ning Cao, Yani He, Junxia Wang, Zhiyong Guo, Wenhu Liu, Wei Shi, Lirong Hao, Jinyu Li, Wenge Li, Caili Wang, Jianqin Wang, Hongli Lin, Wei Shi, Lihua Wang, Hongli Jiang, Guohua Ding, Yun Li, Wenbo Hu, Hua Yue, Jian Liu, Xiaoping Yang, Yibin Yang, Guohui Liu, Hong Li, Yuefei Xiao, Niansong Wang, Gengru Jiang, Guoying Ma, Jie Wang, Ying Li, Rongshan Li, Qian Li, Shiren Sun, Jundong Jiao, Chunsheng Xi, Guangyan Cai, Xuefeng Sun, Xiangmei Chen. Randomized Control Study on Hemoperfusion Combined with Hemodialysis versus Standard Hemodialysis: Effects on Middle-Molecular-Weight Toxins and Uremic Pruritus. Blood Purification. 2022, 51(10), 812-822. <a href="https://doi.org/10.1159/000525225" target="_blank" rel="noopener noreferrer">DOI 10.1159/000525225</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35952629/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
</ol>
<p><small><em>Poznámka k dôkazom: Hlavná štúdia bola overená v zázname PubMed a v Crossrefe na úrovni abstraktu. Ostatné práce boli overené v abstraktoch v PubMed. Údaje o hemodiafiltrácii sú uvedené vo všeobecnej rovine bez citácie konkrétnych čísel.</em></small></p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=online-hemodiafiltracia-mco-dialyzatory-stredne-molekuly">Za hranicami difúzie: online hemodiafiltrácia a MCO dialyzátory v liečbe zlyhania obličiek</a></li>
<li><a href="article.php?slug=hemoperfuzia-ha130-pruritus-hemodialyza">Hemoperfúzia HA130 pri svrbení na hemodialýze</a></li>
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
    'log_prefix' => 'add_hemoperfuzia-mco-membrana-kardiovaskularne-prihody_article',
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
