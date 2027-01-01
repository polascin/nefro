<?php

declare(strict_types=1);

if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

$articles = [[
    'title' => 'Súbežné začatie liečby finerenónom a empagliflozínom pri diabetickej chorobe obličiek',
    'slug' => 'trojkombinacia-diabeticka-choroba-obliciek-albuminuria',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Súbežné pridanie finerenónu a empagliflozínu k inhibítoru renínovo-angiotenzínového systému znížilo albuminúriu výraznejšie ako pridanie ktoréhokoľvek z nich samostatne.',
    'content' => <<<'HTML'
<p>Pri kontrole pacienta s diabetom 2. typu a chronickou chorobou obličiek sa často rozhodujeme, ktorý liek k doterajšej liečbe pridať. Oveľa menej údajov máme o tom, koľko času má uplynúť, kým pridáme ďalší. Ak má pacient napriek dobre tolerovanej liečbe výraznú albuminúriu, odklad môže znamenať mesiace bez lieku s preukázaným účinkom. Ak však pridáme oba lieky naraz a zmení sa funkcia obličiek, ťažšie posúdime podiel jednotlivých liekov, zmeny objemu tekutín a pridruženého ochorenia.</p>
<p>Čínske odporúčania pre liečbu diabetickej choroby obličiek z konca roka 2026 sa pokúšajú toto rozhodovanie spresniť. Vymedzujú situáciu, v ktorej možno zvážiť súbežné začatie liečby, aj podmienky, za ktorých je rozumnejšie postupovať po krokoch. V časopise Chinese Medical Journal vyšiel skrátený konsenzuálny dokument so všetkými 33 odporúčaniami a praktickými bodmi. Jeho najzaujímavejšia časť sa týka rozdielu medzi dôkazom o poklese albuminúrie a predpokladaným dlhodobým prínosom skoršieho nasadenia celej kombinácie. [1]</p>
<figure><img src="img/trojkombinacia-diabeticka-choroba-obliciek-albuminuria.webp" width="1600" height="1000" alt="Tri rôzne tablety na sklenenej miske ako symbol kombinovanej liečby." loading="lazy"></figure>
<h2>Čo tvorí trojkombináciu</h2>
<p>Základom je inhibítor enzýmu konvertujúceho angiotenzín alebo blokátor receptorov pre angiotenzín II. Ide o dve alternatívy inhibície renínovo-angiotenzínového systému. Ďalšími zložkami sú inhibítor sodíkovo-glukózového kotransportéra 2 (SGLT2), čiže gliflozín, a finerenón, nesteroidný antagonista mineralokortikoidového receptora. Súbežné začatie liečby v skúmanom usporiadaní znamená pridanie posledných dvoch liekov k už zavedenej blokáde renínovo-angiotenzínového systému. Pacient, ktorému práve predpisujeme prvý liek z tejto trojice, je v inej situácii. [1, 2]</p>
<p>Pri hodnotení odpovede potrebujeme vedieť, na akej liečbe sa albuminúria stanovila. Ak poznáme len starší nález spred úpravy dávky sartanu, z tohto výsledku ešte nevieme, aká albuminúria pretrváva pri súčasnej liečbe. Význam má aj spôsob odberu. Náhodne zistený zvýšený pomer albumínu ku kreatinínu v moči (UACR) treba potvrdiť v vzorke prvého ranného moču. Pri porovnávaní výsledkov treba skontrolovať aj jednotky. Prahy v čínskom dokumente aj v štúdii CONFIDENCE sú vyjadrené v miligramoch albumínu na gram kreatinínu. [1, 2, 4]</p>
<h2>Podmienené odporúčanie a praktický bod</h2>
<p>Autori pripúšťajú súbežné pridanie finerenónu a gliflozínu pri UACR ≥ 100 mg/g a odhadovanej glomerulovej filtrácii (eGFR) od 30 do 90 ml/min/1,73 m² napriek optimalizovanej blokáde renínovo-angiotenzínového systému. Predpokladom je prijateľná kaliémia a funkcia obličiek, možnosť včasnej kontroly a klinický dôvod usilovať sa o rýchlejší pokles albuminúrie. Odporúčanie má stupeň 2B. Je podmienené a opiera sa o dôkazy so strednou mierou istoty. [1]</p>
<p>V tom istom texte sa uvádza možnosť zaviesť všetky zložky liečby približne do troch mesiacov. Tento časový údaj sa týka stabilných pacientov s vysokým rizikom, ktorým možno zabezpečiť kontroly. Má povahu nehodnoteného praktického bodu. V klinickom skúšaní sa neporovnávalo dokončenie liečby do tejto lehoty s jej neskorším dokončením. Z prekročenia troch mesiacov preto nemožno spätne vyvodiť, že sa pacientovi poskytla menej účinná liečba. Dôležitý je dôvod odkladu. [1, 2]</p>
<h2>Čo sa v štúdii CONFIDENCE skutočne porovnávalo</h2>
<p>Do randomizovanej štúdie zaradili dospelých s diabetom 2. typu, eGFR od 30 do 90 ml/min/1,73 m² a UACR od 100 do 5 000 mg/g. Všetci už dostávali inhibítor renínovo-angiotenzínového systému. K nemu pridali finerenón s placebom zodpovedajúcim empagliflozínu, empagliflozín s placebom zodpovedajúcim finerenónu alebo oba účinné lieky. Primárnym ukazovateľom bola relatívna zmena UACR do 180. dňa. [2]</p>
<p>Pri spoločnom podávaní bol pokles UACR oproti samotnému finerenónu väčší o 29 %. Pomer odhadnutých zmien bol 0,71 s 95 % intervalom spoľahlivosti od 0,61 do 0,82. Oproti samotnému empagliflozínu bol pokles väčší o 32 %, pomer bol 0,68 s 95 % intervalom spoľahlivosti od 0,59 do 0,79. V oboch porovnaniach bola hodnota p &lt; 0,001. Percentá vyjadrujú rozdiel medzi liečebnými skupinami na relatívnej škále. Neudávajú celkový pokles albuminúrie od začiatku liečby ani percentuálny pokles rizika zlyhania obličiek. [2]</p>
<p>Na interpretáciu poradia liečby je rozhodujúce, čo sa dialo v porovnávacích skupinách. Pacienti v nich dostávali počas sledovania po jednom zo skúmaných liekov. Chýbala skupina, v ktorej by sa po krátkom odstupe systematicky pridal druhý liek. Nevieme teda, či by na konci sledovania pretrvával rovnaký rozdiel aj medzi súbežným a postupným začatím liečby, keby napokon všetci dostávali oba lieky. [2]</p>
<h2>Odkiaľ poznáme účinok na priebeh choroby obličiek</h2>
<p>V štúdii FIDELIO-DKD sa finerenón porovnával s placebom pri zavedenej blokáde renínovo-angiotenzínového systému. Primárny ukazovateľ zahŕňal zlyhanie obličiek, pretrvávajúci pokles eGFR najmenej o 40 % alebo úmrtie z renálnej príčiny. Pri mediáne sledovania 2,6 roka nastala niektorá z týchto udalostí u 504 z 2 833 pacientov liečených finerenónom a u 600 z 2 841 pacientov v skupine s placebom. Podiely predstavovali 17,8 % a 21,1 %. Pomer hazardov bol 0,82 s 95 % intervalom spoľahlivosti od 0,73 do 0,93. [3]</p>
<p>Takýto výsledok poskytuje dôvod na zváženie finerenónu u vhodného pacienta aj vtedy, keď nepotrebujeme dosiahnuť rýchly pokles albuminúrie. Nedá sa z neho však vyčísliť, o koľko ďalej by sa posunul začiatok dialýzy, ak by sme liečbu finerenónom začali v rovnaký deň ako liečbu empagliflozínom. Ide o inú otázku s iným porovnaním. [2, 3]</p>
<p>Odporúčania Kidney Disease: Improving Global Outcomes (KDIGO) z roku 2024 už počítajú s možnosťou pridať nesteroidného antagonistu mineralokortikoidového receptora k inhibítoru renínovo-angiotenzínového systému a gliflozínu. Pri výbere pacienta zdôrazňujú pretrvávajúcu albuminúriu, funkciu obličiek a normálnu kaliémiu. Prah na zaradenie do štúdie kombinovanej liečby preto nemožno používať ako univerzálnu dolnú hranicu liečby jednotlivými liekmi. [4]</p>
<h2>Čo rozhodne pri hraničnej kaliémii</h2>
<p>Čínsky dokument uvádza pri začatí liečby finerenónom hornú hranicu kaliémie 5,0 mmol/l a kontrolu kaliémie a eGFR po 2 až 4 týždňoch. Pre slovenského lekára má pri predpisovaní význam presnejšie rozlíšenie v európskom súhrne charakteristických vlastností lieku. Pri chronickej chorobe obličiek s albuminúriou spojenej s diabetom 2. typu možno liečbu začať pri kaliémii ≤ 4,8 mmol/l. Pri hodnote nad 4,8 do 5,0 mmol/l sa začatie liečby môže zvážiť podľa okolností a s dodatočným sledovaním kaliémie počas prvých štyroch týždňov. Pri hodnote nad 5,0 mmol/l sa liečba začať nemá. [1, 5]</p>
<p>Po začatí liečby, jej obnovení alebo zvýšení dávky sa podľa súhrnu majú kaliémia a eGFR znovu stanoviť po štyroch týždňoch. Pri kaliémii nad 5,5 mmol/l sa v tejto indikácii podávanie preruší. Rozhodovanie pri chronickej chorobe obličiek treba odlíšiť od samostatnej schémy pre srdcové zlyhávanie v tom istom dokumente. [5]</p>
<p>V štúdii CONFIDENCE boli symptomatická hypotenzia, akútne poškodenie obličiek a hyperkaliémia vedúca k vysadeniu liečby zriedkavé. Vo FIDELIO-DKD pre hyperkaliémiu ukončilo skúšanú liečbu 2,3 % pacientov pri finerenóne a 0,9 % pri placebe. Rozdielna dĺžka sledovania a výber účastníkov bránia priamemu porovnaniu bezpečnosti oboch postupov. [2, 3]</p>
<h2>U koho môže poradie liekov zavážiť</h2>
<p>Pri pretrvávajúcej albuminúrii napriek optimalizovanej blokáde renínovo-angiotenzínového systému čínski autori pripúšťajú uprednostnenie finerenónu, ak práve albuminúria predstavuje hlavnú zložku zostávajúceho rizika. Táto časť má stupeň 2C. Medzi ďalšie okolnosti, ktoré môžu hovoriť v prospech skoršieho použitia finerenónu, zaraďujú napríklad opakovanú genitálnu mykózu obmedzujúcu liečbu gliflozínom. Pri srdcovom zlyhávaní so zníženou ejekčnou frakciou uprednostňujú gliflozín. [1]</p>
<p>Takéto usporiadanie vychádza z rozdielnych indikácií, obmedzení a znášanlivosti liekov. Bolo by nepresné vyložiť si ho tak, že sa podľa samotnej výšky albuminúrie dá spoľahlivo predpovedať väčší individuálny účinok finerenónu v porovnaní s gliflozínom. Na to by sme potrebovali vopred naplánované porovnanie odpovede na oba lieky v jednotlivých skupinách pacientov. Výhradu k predpovedaniu rozdielnej liečebnej odpovede uvádzajú aj autori dokumentu. [1]</p>
<p>V ambulancii môže byť nakoniec rozhodujúcou okolnosťou dostupnosť kontroly. Ak nemožno včas zistiť kaliémiu a kreatinín alebo sa pacient po interkurentnom ochorení ešte len vracia k pôvodnej liečbe, podmienky sa odlišujú od situácie opisovanej v odporúčaní o súbežnom začatí. Záznam o dôvode odkladu a konkrétny termín ďalšieho posúdenia pomôžu odlíšiť plánované postupné zavádzanie liekov od nechceného vynechania ďalšej liečby.</p>
<h2>Pri ďalšej kontrole</h2>
<p>Ak sa znížila eGFR, zaujíma nás časový vzťah k nasadeniu liekov, ďalší vývoj kreatinínu, tlak krvi, zmena hmotnosti, súbežná diuretická liečba aj prípadné akútne ochorenie. Pri postupnom zhoršovaní funkcie obličiek by bolo chybou prisúdiť celý vývoj očakávanej úvodnej hemodynamickej zmene. U krehkého pacienta môže postupné pridávanie liekov pomôcť odlíšiť, po ktorej zmene sa objavili ťažkosti. Čínski autori tento postup u starších a krehkých pacientov výslovne uprednostňujú. [1]</p>
<p>Pokles albuminúrie je vhodný na posúdenie odpovede. Ani samotní autori však nepovažujú navrhnuté hranice poklesu za overené ciele, podľa ktorých by sa mala automaticky stupňovať liečba. Ak sa UACR nezníži podľa očakávania, najprv potrebujeme porovnateľnú opakovanú vzorku, údaj o skutočnom užívaní liekov a nové zhodnotenie príčiny albuminúrie. [1, 4]</p>
<p>Súbežné začatie liečby môže skrátiť odklad u pacienta, u ktorého máme pre každý liek samostatný dôvod a vieme včas overiť znášanlivosť. Pri dialyzačnej liečbe čínsky dokument rutinné podávanie gliflozínov ani finerenónu neodporúča. Otázku, ktorá stratégia zavádzania liečby najlepšie chráni obličky v dlhodobom horizonte, bude treba zodpovedať priamym porovnaním oboch postupov. [1, 2]</p>
<h2>Literatúra a ďalšie zdroje</h2>
<ol>
<li><small><em>Chinese Association of Pathophysiology, Society of Nephrology. Guideline of phenotype-driven individualized renal triple therapy for diabetic kidney disease (2026 Edition). Chinese Medical Journal. 2026, publikované online. <a href="https://doi.org/10.1097/CM9.0000000000004479" target="_blank" rel="noopener noreferrer">DOI 10.1097/CM9.0000000000004479</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43259260/" target="_blank" rel="noopener noreferrer">PubMed 43259260</a> · <a href="https://www.ovid.com/jnls/cmj/fulltext/10.1097/cm9.0000000000004479~guideline-of-phenotype-driven-individualized-renal-triple" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Rajiv Agarwal, Jennifer B Green, Hiddo J L Heerspink, Johannes F E Mann, Janet B McGill, Amy K Mottl, Julio Rosenstock, Peter Rossing, Muthiah Vaduganathan, Meike Brinker, Robert Edfors, Na Li, Markus F Scheerer, Charlie Scott, Masaomi Nangaku, CONFIDENCE Investigators. Finerenone with Empagliflozin in Chronic Kidney Disease and Type 2 Diabetes. The New England Journal of Medicine. 2025, 393 (6), 533 až 543. <a href="https://doi.org/10.1056/NEJMoa2410659" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2410659</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40470996/" target="_blank" rel="noopener noreferrer">PubMed 40470996</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2410659" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>George L Bakris, Rajiv Agarwal, Stefan D Anker, Bertram Pitt, Luis M Ruilope, Peter Rossing, Peter Kolkhof, Christina Nowack, Patrick Schloemer, Amer Joseph, Gerasimos Filippatos, FIDELIO-DKD Investigators. Effect of Finerenone on Chronic Kidney Disease Outcomes in Type 2 Diabetes. The New England Journal of Medicine. 2020, 383 (23), 2219 až 2229. <a href="https://doi.org/10.1056/NEJMoa2025845" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2025845</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33264825/" target="_blank" rel="noopener noreferrer">PubMed 33264825</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2025845" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group. KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney International. 2024, 105 (4S), S117 až S314. <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed 38490803</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253823007664" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Európska agentúra pre lieky. Kerendia, finerenón. Súhrn charakteristických vlastností lieku, časť 4.2. <a href="https://www.ema.europa.eu/sk/documents/product-information/kerendia-epar-product-information_sk.pdf" target="_blank" rel="noopener noreferrer">Slovenské znenie (PDF)</a></em></small></li>
</ol>
HTML,
]];

$suppressNewsletter = true;
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'suppress_newsletter' => $suppressNewsletter,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_trojkombinacia-diabeticka-choroba-obliciek-albuminuria_article',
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
        exit(1);
    }
    foreach ($result['verified_suppressed'] as $verifiedSlug) {
        echo "$verifiedSlug: 0 avíz v oboch frontoch, bez odkazu vo výbere aj v HTML týždenného prehľadu.\n";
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
