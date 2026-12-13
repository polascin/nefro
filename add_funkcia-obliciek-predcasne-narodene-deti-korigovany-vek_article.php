<?php

if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

$articles = [[
    'title' => 'Funkcia obličiek u predčasne narodených detí po prvom roku života',
    'slug' => 'funkcia-obliciek-predcasne-narodene-deti-korigovany-vek',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'V tom istom súbore predčasne narodených detí vyšiel odhad glomerulovej filtrácie pod zvolenou hranicou u 38 detí podľa kreatinínu a u 69 pri započítaní cystatínu C. Čo tento rozdiel znamená?',
    'content' => <<<'HTML'
<p>Pri hodnotení funkcie obličiek predčasne narodeného dieťaťa záleží aj na tom, podľa ktorej rovnice odhadujeme glomerulovú filtráciu. V súbore 225 detí vyšetrených v korigovanom veku od 12 do 18 mesiacov malo podľa kreatinínovej rovnice odhadovanú glomerulovú filtráciu nižšiu ako 90 ml/min/1,73 m² 38 detí. Pri použití rovnice s kreatinínom a cystatínom C ich bolo 69. Podľa prvej rovnice teda kritérium splnilo 16,9 % detí, podľa druhej 30,7 %. [1]</p>
<p>Na prvý pohľad sa núka záver, že doplnením cystatínu C sa podarilo odhaliť poruchu funkcie obličiek u ďalších detí. Na takýto záver by sme však potrebovali poznať skutočnú glomerulovú filtráciu každého dieťaťa a vedieť, v ktorých prípadoch sa odhady rozchádzali. Autori v dostupnom abstrakte uvádzajú výsledky dvoch výpočtov. Porovnanie s referenčným meraním filtrácie neuvádzajú. [1]</p>
<figure><img src="img/funkcia-obliciek-predcasne-narodene-deti-korigovany-vek.webp" alt="Drobné pletené detské papučky a ultrazvuková sonda na svetlomodrej prikrývke." width="1600" height="1000" loading="lazy"></figure>
<h2>Koho vyšetrili po prepustení z nemocnice</h2>
<p>Siddhant Negi a spolupracovníci sledovali deti narodené pred ukončeným 35. týždňom tehotnosti od júla 2022 do decembra 2024. Na pracovisku sa v uvedenom období narodilo živých 27 506 detí. Z nemocnice prepustili 1 379 detí narodených pred uvedenou gestačnou hranicou. Na následnom vyšetrení v špecializovanej ambulancii pracoviska poskytujúceho terciárnu starostlivosť sa zúčastnilo 225 detí. Medián gestačného veku pri narodení bol 32 týždňov, medzikvartilové rozpätie od 30 do 33 týždňov. Pri vyšetrení bol medián korigovaného veku 14 mesiacov, medzikvartilové rozpätie od 12 do 16 mesiacov. [1]</p>
<p>Pre posúdenie prenositeľnosti výsledkov je rozhodujúci rozdiel medzi počtom prepustených a vyšetrených detí. Nevieme, koľko z prepustených detí splnilo všetky ďalšie podmienky zaradenia, aký bol ich zdravotný stav a ktoré z nich sledovali inde. Z rozdielu medzi oboma počtami preto nemožno vypočítať podiel detí, ktoré sa stratili zo sledovania. Rovnako nemožno predpokladať, že sa do ambulancie dostavili prednostne deti s najťažším priebehom. Smer prípadného výberového skreslenia zostáva otvorený. [1]</p>
<p>Korigovaný vek umožňuje zasadiť nález do vývinového obdobia dieťaťa s prihliadnutím na predčasný pôrod. V správe pre ďalšieho lekára má zmysel ponechať spolu s vekom pri vyšetrení aj gestačný vek pri narodení. Z údaja, že dieťa vyšetrili po prvých narodeninách, tieto informácie spätne nezískame. Pri porovnávaní kohort navyše záleží na tom, kde autori vymedzili hranicu nezrelosti. Výsledky súboru siahajúceho po 35. týždeň sa nedajú bez ďalšieho preniesť na najnezrelšie deti. [1, 2, 3]</p>
<h2>Čo sa mení pri započítaní cystatínu C</h2>
<p>Odhadovaná glomerulová filtrácia (eGFR, z anglického estimated glomerular filtration rate) je výsledkom výpočtu. V tejto práci sa menia vstupné premenné aj rovnica, kým deti a čas vyšetrenia zostávajú rovnaké. Rozdiel medzi podielmi teda nevyjadruje pokles filtrácie v čase. Vypovedá o tom, ako voľba metódy ovplyvnila zaradenie detí podľa vopred určenej hranice. [1]</p>
<p>Na individuálne posúdenie by bola užitočná tabuľka, ktorá by rozdelila deti podľa výsledku oboch rovníc súčasne. Zaujímalo by nás, koľko detí bolo pod hranicou pri oboch výpočtoch a koľko iba pri jednom z nich. Samotné súčty nestačia ani na tvrdenie, že všetky deti s nízkym kreatinínovým odhadom mali nízku hodnotu aj podľa kombinovanej rovnice. Bez takéhoto párového porovnania nepoznáme rozsah nezhody u jednotlivých detí. [1]</p>
<p>Ďalšou otázkou je vzdialenosť výsledku od zvolenej hranice. Malá odchýlka pri výpočte môže zmeniť zaradenie dieťaťa, ak sa obe hodnoty pohybujú tesne okolo nej. Rovnaký počet rozdielne zaradených detí môže však vzniknúť aj pri veľkom systematickom rozdiele medzi odhadmi. Na rozlíšenie týchto možností by sme potrebovali rozdelenie párových rozdielov v celom rozsahu filtrácie a údaje o presnosti rovníc v príslušnom veku. Z publikovaných percent sa nedá určiť citlivosť ani špecificita jednej či druhej rovnice. [1]</p>
<p>Pri interpretácii treba rešpektovať vekové vymedzenie odporúčaní. Medzinárodná iniciatíva Kidney Disease: Improving Global Outcomes (KDIGO) v odporúčaniach z roku 2024 pripúšťa u detí a dospievajúcich starších ako dva roky označiť kreatinínový odhad pod 90 ml/min/1,73 m² za nízky. Vyšetrovaná skupina bola podľa korigovaného veku mladšia. Hranicu použitú autormi preto uvádzame ako kritérium štúdie. Podiel detí pod touto hranicou nemožno stotožniť s prevalenciou chronickej choroby obličiek. Pri tejto diagnóze treba doložiť aj chronické trvanie odchýlky. [1, 4]</p>
<h2>Filtrácia, močový nález, krvný tlak a veľkosť obličiek</h2>
<p>Vyšetrenie zahŕňalo antropometriu, meranie krvného tlaku a ultrazvukové stanovenie objemu obličiek. V jednorazovej vzorke moču autori vyšetrili pomer koncentrácie celkových bielkovín ku koncentrácii kreatinínu aj pomer koncentrácie albumínu ku koncentrácii kreatinínu. Zvýšený systolický alebo diastolický tlak namerali 45 deťom (20 %). Malé obličky opísali u 59 detí (26,2 %). Albuminúriu zistili u 78 (34,7 %) a proteinúriu u 23 detí (10,2 %). [1]</p>
<p>Vyšší počet detí s albuminúriou ako s proteinúriou môže pôsobiť prekvapujúco. Albumín je súčasťou celkových bielkovín v moči. Pri počítaní detí s abnormálnym výsledkom však porovnávame prekročenie dvoch rôznych rozhodovacích hraníc. Dieťa môže prekročiť hranicu pre pomer albumínu ku kreatinínu a nemusí pritom prekročiť hranicu pre pomer celkových bielkovín ku kreatinínu. Presné medze použité v tejto kohorte v abstrakte chýbajú. Bez nich nemožno posúdiť, do akej miery vysvetľujú pozorovaný rozdiel. [1, 4]</p>
<p>Percentá za jednotlivé nálezy nemožno sčítať. Dieťa s malými obličkami mohlo mať zároveň albuminúriu aj vyšší tlak. Pre odhad potreby ďalšej nefrologickej starostlivosti by bolo užitočné poznať práve tento prienik a pretrvávanie nálezov pri kontrole. Jednorazovo zvýšený tlak navyše neposkytuje rovnakú informáciu ako potvrdená artériová hypertenzia. Z podobného dôvodu treba pri odoslaní dieťaťa uviesť aj samotné namerané hodnoty, spôsob merania a výsledky opakovaných vyšetrení. [1, 2]</p>
<h2>Gestačný vek a neskorší vývoj</h2>
<p>Pri narodení pred 30. týždňom zistili autori vyššiu šancu nízkej eGFR. Pomer šancí bol 4,1 s 95 % intervalom spoľahlivosti od 1,1 do 15,2. Výsledok pochádza z analýzy s jedinou vysvetľujúcou premennou. Široký interval poukazuje na nepresnosť odhadu. Z analýzy nemožno oddeliť vplyv samotného gestačného veku od ďalších okolností, ktoré sprevádzajú výraznú nezrelosť. Pomer šancí zároveň nemožno čítať ako násobok absolútneho rizika konkrétneho dieťaťa. [1]</p>
<p>Predčasný pôrod zasahuje do vývoja nefrónov. O tom, ktoré rozdiely sa dajú zachytiť neskôr, poskytuje informáciu metaanalýza 13 štúdií s 2 112 účastníkmi vo veku od 6 do 18 rokov. V porovnaní s rovesníkmi narodenými v termíne mali deti narodené najneskôr v 32. týždni v priemere o 0,05 mg/l vyššiu koncentráciu cystatínu C v sére, s 95 % intervalom spoľahlivosti od 0,02 do 0,08 mg/l. Tento rozdiel pretrval aj v analýze citlivosti. Pri eGFR vypočítanej z kreatinínu a pri systolickom tlaku po analýze citlivosti rozdiely stratili štatistickú významnosť. [3]</p>
<p>Súvislosť s nálezom u mladších detí je zaujímavá, ale ide o iný typ porovnania. V kohorte po prvom roku života sa porovnávali dve rovnice u tých istých detí. V metaanalýze sa porovnávali deti narodené v rozdielnom gestačnom veku. Z výsledku u školákov sa nedá spätne rozhodnúť, ktorá rovnica bola presnejšia u mladšieho dieťaťa. Nedá sa z neho ani predpovedať, u koho bude odchýlka zistená pri prvom vyšetrení pretrvávať. [1, 3]</p>
<h2>Čo má nadväzovať na novorodeneckú starostlivosť</h2>
<p>Konsenzus odborníkov venovaný deťom prepusteným z novorodeneckej intenzívnej starostlivosti odporúča zhodnotiť riziko už pri prepustení, informovať rodinu aj ďalších ošetrujúcich lekárov a prispôsobiť následné vyšetrenia miere rizika. Meranie krvného tlaku patrí do ambulantného sledovania. Ide o odborný konsenzus vytvorený modifikovanou delfskou metódou. Účinok konkrétneho vyšetrovacieho programu na neskorší výskyt zlyhania obličiek sa v tejto práci neskúšal. [2]</p>
<p>Pri preberaní dieťaťa do starostlivosti je pre nefrológa užitočnejšia postupnosť nálezov ako izolovaný údaj o zníženej eGFR. Ak sa pri kontrole zmení rovnica, treba to v správe uviesť. Ak sa opakuje odchýlka v moči, treba vedieť, či sa pri oboch vyšetreniach stanovoval ten istý analyt. A ak sa viacero nálezov sústredí u jedného dieťaťa, práve ich spoločný vývoj môže rozhodnúť o ďalšom postupe. Podiel detí pod jedinou číselnou hranicou túto informáciu neposkytne. [1, 2, 4]</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><small><em>Siddhant Negi, Sudarsan Krishnasamy, Nivedita Mondal, Nishad Plakkal, Sunita Vellathussery Chakkalakkoombil, Medha Rajappa, Bobbity Deepthi, Darshan Rajatadri, Sriram Krishnamurthy. Kidney outcomes at 12-18 months corrected age in preterm infants born before 35 weeks of gestation: A cohort study. Pediatr Nephrol. 2026 (online). <a href="https://doi.org/10.1007/s00467-026-07643-6" target="_blank" rel="noopener noreferrer">DOI 10.1007/s00467-026-07643-6</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43147227/" target="_blank" rel="noopener noreferrer">PubMed 43147227</a> · <a href="https://link.springer.com/article/10.1007/s00467-026-07643-6" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Michelle C Starr, Matthew W Harer, Heidi J Steflik, Stephen Gorga, Namasivayam Ambalavanan, Tara M Beck, Paulomi M Chaudhry, Jennifer L Chmielewski, Marissa J Defreitas, Dana Y Fuhrman, Mina Hanna, Catherine Joseph, David M Kwiatkowski, Catherine D Krawczeski, Brianna M Liberio, Shina Menon, Tahagod H Mohamed, Jennifer A Rumpel, Keia R Sanderson, Meredith P Schuh, Jeffrey L Segar, Cara L Slagle, Danielle E Soranno, Kim T Vuong, Jennifer R Charlton, Katja M Gist, David J Askenazi, David T Selewski, Neonatal Kidney Health Consensus Workshop (Carolyn L. Abitbol, Kaashif A. Ahmad, O.N. Ray Bignall II, Paige E. Condit, Amanda B. Deford, Alex Feeney, Matthew C. Gillen, Ronnie Guillet, Jaya S. Isaac, Caroline V. Jackson, Jennifer G. Jetton, Marciana L. Laster, Kathryn J. Lowe, Morgan E. Marcuccilli, Kyle A. Merrill, Emily A. Niemyjski, Evelyn Obregon, Erin R. Rademacher, Evan A. Rajadhyaksha, Kimberly J. Reidy, Samantha R. Schwartz, Emily K. Scott, Kara C. Short, Christine N. Stoops, Namrata Todukar). Kidney Health Monitoring in Neonatal Intensive Care Unit Graduates: A Modified Delphi Consensus Statement. JAMA Netw Open. 2024;7(9):e2435043. <a href="https://doi.org/10.1001/jamanetworkopen.2024.35043" target="_blank" rel="noopener noreferrer">DOI 10.1001/jamanetworkopen.2024.35043</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39269711/" target="_blank" rel="noopener noreferrer">PubMed 39269711</a> · <a href="https://jamanetwork.com/journals/jamanetworkopen/fullarticle/2823652" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Vaia Dokousli, Anastasia Stoimeni, Nikolaos Gkiourtzis, Despoina Samourkasidou, Vera Karatisidou, Nikolaos Charitakis, Kali Makedou, Christos Tsakalidis, George Koliakos, Despoina Tramma. Kidney health outcomes in children born very prematurely compared to full-term counterparts: a systematic review and meta-analysis. Pediatr Nephrol. 2026;41(1):61-72. <a href="https://doi.org/10.1007/s00467-025-06797-z" target="_blank" rel="noopener noreferrer">DOI 10.1007/s00467-025-06797-z</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40418282/" target="_blank" rel="noopener noreferrer">PubMed 40418282</a> · <a href="https://link.springer.com/10.1007/s00467-025-06797-z" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group (Paul E. Stevens, Sofia B. Ahmed, Juan Jesus Carrero, Bethany Foster, Anna Francis, Rasheeda K. Hall, Will G. Herrington, Guy Hill, Lesley A. Inker, Rümeyza Kazancıoğlu, Edmund Lamb, Peter Lin, Magdalena Madero, Natasha McIntyre, Kelly Morrow, Glenda Roberts, Dharshana Sabanayagam, Elke Schaeffner, Michael Shlipak, Rukshana Shroff, Navdeep Tangri, Teerawat Thanachayanont, Ifeoma Ulasi, Germaine Wong, Chih-Wei Yang, Luxia Zhang, Adeera Levin). KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney Int. 2024;105(4S):S117-S314. <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed 38490803</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253823007664" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_funkcia-obliciek-predcasne-narodene-deti-korigovany-vek_article',
]);

$inserted    = $result['inserted'];
$updated     = $result['updated'];
$skipped     = $result['skipped'];
$queuedTotal = $result['queued'];
$errors      = $result['errors'];

$total = count($articles);

if (php_sapi_name() === 'cli') {
    echo "\n";
    echo "======================================================\n";
    echo "Migrácia článku: " . $articles[0]['title'] . "\n";
    echo "======================================================\n";
    echo "Výsledok: $inserted vložených, $updated aktualizovaných z $total článkov.\n";
    echo "Preskočení (bez zmeny):        $skipped\n";
    echo "Zaradených do fronty avíz:     $queuedTotal\n";
    if (!empty($errors)) {
        echo "\nChyby:\n";
        foreach ($errors as $err) {
            echo "  - $err\n";
        }
    }
    echo "======================================================\n\n";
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
