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
    'title' => 'Sympatikus a kognitívne funkcie pri chronickej chorobe obličiek',
    'slug' => 'sympatikus-a-kognicia-pri-ckd',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Pri hemodialýze sa podarilo priamo zaznamenať zvýšenú aktivitu sympatika. Oveľa menej vieme o tom, či jej ovplyvnením môžeme spomaliť zhoršovanie kognitívnych funkcií.',
    'content' => <<<'HTML'
<p>Pacient vie vymenovať všetky lieky. Keď má vysvetliť, ako si ich rozdelí na dialyzačný a nedialyzačný deň, začne sa mýliť. V takejto situácii nám opätovné prečítanie zoznamu liekov môže povedať o jeho ťažkostiach menej ako jednoduchá prosba, aby nám ukázal, ako si pripraví lieky na zajtra. Zapamätať si názvy a naplánovať postup sú dve odlišné úlohy. [1, 2]</p>
<figure><img src="img/sympatikus-a-kognicia-pri-ckd.webp" alt="Anatomické modely mozgu a obličky vedľa seba" width="1600" height="1000" loading="lazy"></figure>
<p>Pri chronickej chorobe obličiek (CKD, z anglického chronic kidney disease) sa na poruche kognitívnych funkcií môžu podieľať viaceré mechanizmy súčasne. Jeden z nich si zaslúži pozornosť aj pre zdanlivý paradox. Oblička, ktorá už nedokáže zabezpečiť dostatočnú filtráciu, môže naďalej vysielať nervové signály. Dôkazy o tom, že tieto signály ovplyvňujú aktivitu sympatika, sú presvedčivejšie než dôkazy o ich vplyve na poznávacie schopnosti. [1, 3]</p>
<h2>Čo zachytila elektróda v periférnom nerve</h2>
<p>Converse a spolupracovníci skúmali predovšetkým mechanizmus hypertenzie pri zlyhaní obličiek. Do ihlicového nervu (nervus peroneus) zaviedli mikroelektródy a zaznamenávali výboje v postgangliových vláknach sympatika, ktoré inervujú cievy kostrového svalstva. Takto mohli sledovať nervovú aktivitu priamo, bez toho, aby ju odvodzovali z krvného tlaku alebo z koncentrácie noradrenalínu v plazme. [3]</p>
<p>Do štúdie zaradili 18 dlhodobo hemodialyzovaných pacientov s ponechanými vlastnými obličkami, 5 hemodialyzovaných pacientov po obojstrannej nefrektómii a 11 zdravých osôb. V prvej skupine zaznamenali priemerne 58 sálv výbojov za minútu, u zdravých osôb 23. Aktivita sympatika v sledovanom nervovom riečisku bola teda u pacientov s ponechanými obličkami 2,5-násobná. Po obojstrannej nefrektómii dosahoval priemer 21 sálv za minútu. [3]</p>
<p>Práve malá skupina po nefrektómii robí túto prácu zaujímavou. Aj títo pacienti potrebovali hemodialýzu. Keby na vysvetlenie zvýšenej aktivity sympatika stačila samotná závislosť od dialýzy, podobný nález by sme očakávali v oboch dialyzovaných skupinách. Autori vyslovili predpoklad, že na aktivácii sympatika sa podieľajú aferentné nervové signály zo zlyhávajúcich obličiek. Aferentnými vláknami sa informácia prenáša z orgánu do centrálneho nervového systému. [3]</p>
<p>O mechanizme teda usudzujeme z rozdielu medzi skupinami. Elektróda zachytila výslednú aktivitu vo vláknach smerujúcich k cievam svalu. Ako často prichádzali podnety z obličky do mozgu, výskumníci týmto spôsobom zmerať nemohli. Ani koncentrácia noradrenalínu v plazme v tejto práci nekorelovala s frekvenciou nervových výbojov. Zámena týchto ukazovateľov by preto zmenila význam výsledku. [3]</p>
<h2>Od regulácie cievneho tonusu ku kognícii</h2>
<p>Medzi dialyzovanými skupinami bol aj rozdiel vo výskyte hypertenzie. S ponechanými obličkami ju malo 14 z 18 pacientov, po nefrektómii jeden z piatich. Navyše išlo o porovnanie rôznych ľudí. Nevieme, ako by sa u toho istého človeka menila nervová aktivita, keby sa v čase merania líšil iba prívod signálov z obličiek. Údaje z tejto práce nemožno použiť ako argument na odstránenie obličiek pre kognitívne ťažkosti. Kognitívne funkcie tu výskumníci vôbec nehodnotili. [3]</p>
<p>Možné spojenie s poškodením mozgu vedie cez cievy. Dlhodobá zmena regulácie cievneho tonusu a krvného tlaku by mohla prispievať k poškodeniu drobných mozgových ciev. Na overenie tejto hypotézy by bolo potrebné sledovať, či zvýšená nervová aktivita predchádza cievnym zmenám a či po nich nasleduje merateľné zhoršenie konkrétnych kognitívnych funkcií. Každý z týchto dejov môže mať aj inú príčinu. [1, 3]</p>
<p>Capasso a spolupracovníci v prehľade mechanizmov kognitívneho úpadku pri CKD opisujú okrem mikrovaskulárneho poškodenia aj hromadenie uremických toxínov, chronický zápal a poruchy výživy. Pri výskume uremických toxínov je dôležitá najmä otázka, do akej miery menia vlastnosti hematoencefalickej bariéry. Z koncentrácie látky v krvi ešte nevieme určiť, v akej miere je jej pôsobeniu vystavené mozgové tkanivo. [1]</p>
<p>Veľká časť poznatkov pochádza z prierezových štúdií. Ak má pacient pri jednom vyšetrení nízku glomerulovú filtráciu a slabší výkon v kognitívnom teste, nepoznáme poradie, v akom sa oba nálezy vyvinuli. Dokonca aj vzťah medzi kogníciou a starostlivosťou o obličky môže byť obojsmerný. Ťažkosti s plánovaním komplikujú užívanie liekov, prípravu na vyšetrenia aj rozhodovanie o ďalšej liečbe. [1, 2]</p>
<h2>Častejšia hemodialýza a výkonné funkcie</h2>
<p>U dialyzovaného pacienta sa prirodzene ponúka úvaha, či by kognitívne ťažkosti zmiernila častejšia dialýza. V dvoch randomizovaných štúdiách siete Frequent Hemodialysis Network porovnávali šesť hemodialýz týždenne s tromi. V jednej štúdii išlo o liečbu v stredisku, v druhej skúmali častú domácu nočnú hemodialýzu. Kognitívne funkcie hodnotili pri zaradení a po štyroch a dvanástich mesiacoch. [4]</p>
<p>Za hlavný ukazovateľ zvolili výkon v časti B testu Trail Making Test, ktorý hodnotí exekutívne funkcie. Tie uplatňujeme napríklad pri prechode z jedného pravidla na druhé. Celkovú úroveň kognitívnych funkcií hodnotili osobitne. V oboch štúdiách zostal prínos častejšej hemodialýzy pre tieto dva ukazovatele nepreukázaný. [4]</p>
<p>V štúdii dennej hemodialýzy vyšiel pomer šancí na zlepšenie v hlavnom teste 0,99 s 95 % intervalom spoľahlivosti od 0,59 do 1,66. V štúdii nočnej dialýzy bol odhad 1,19 a interval od 0,48 do 2,96. Najmä druhý interval pripúšťa pomerne veľký rozdiel oboma smermi. Pri malom počte účastníkov a nezaslepenej intervencii by tvrdenie o rovnocennosti režimov bolo prisilné. [4]</p>
<p>V menšej skupine sa pri častejšej dennej dialýze črtalo zlepšenie pamäti a slovnej plynulosti. Išlo o prieskumnú analýzu. Výsledok môže pomôcť pri výbere testov do ďalšej štúdie. Na rozhodnutie o zmene dialyzačného režimu výlučne s cieľom zlepšiť pamäť je takýto podklad slabý. Štúdie zároveň neodpovedajú na otázku, či by pomohlo cielené ovplyvnenie sympatika. [4]</p>
<h2>Aký význam má pohyb</h2>
<p>Systematický prehľad 19 randomizovaných štúdií s 1 160 účastníkmi v rôznych štádiách CKD našiel malý priaznivý účinok pohybovej aktivity na kognitívne funkcie. Veľkosť účinku dosiahla 0,22 s 95 % intervalom spoľahlivosti od 0,00 do 0,44. Dolná hranica po zaokrúhlení siaha k nule. Autori hodnotili kvalitu dôkazov ako nízku. [5]</p>
<p>Výraznejší priaznivý výsledok pozorovali v podskupine štúdií aeróbneho cvičenia. Rozdiely medzi štúdiami však sťažujú voľbu konkrétnej záťaže. Navyše z priemernej zmeny skóre nevieme vyčítať, koľko ľudí dokázalo po cvičení samostatne zvládnuť činnosť, pri ktorej dovtedy potrebovali pomoc. Pre pacienta a jeho rodinu môže byť práve tento rozdiel rozhodujúci. [5]</p>
<p>Pri úvahách o mechanizme treba zachovať ešte jednu výhradu. Ak sa po pohybovej intervencii zlepší výsledok testu, na určenie sprostredkujúcej úlohy sympatika by sme potrebovali vedieť, čo sa dialo s jeho aktivitou a ako táto zmena časovo súvisela so zmenou kognície. Súhrnný výsledok testov takú informáciu neposkytuje. [3, 5]</p>
<h2>Ako rozlíšiť zmenu výkonu od zmeny v každodennom živote</h2>
<p>Pri hodnotení vývoja je vhodné vopred určiť, čo budeme porovnávať. Výkon v teste zameranom na rýchlosť a pružnosť myslenia, celkové skóre krátkeho vyšetrenia a schopnosť samostatne si pripraviť lieky sa môžu vyvíjať rozdielne. Aj v štúdiách častejšej hemodialýzy sa náznak priaznivého výsledku objavil iba v niektorých oblastiach. Ak sa pri kontrole spýtame iba na pamäť, ťažkosti s plánovaním sa vôbec nemusia dostať do rozhovoru. [2, 4]</p>
<p>Predstavme si dve možné vysvetlenia vynechávania liekov. Pacient si na liek nespomenie ani vtedy, keď ho má pripravený. Alebo naň myslí, no po zmene dávkovania nevie rozhodnúť, podľa ktorého z dvoch rozpisov má postupovať. Záznam o počte vynechaných dávok vyzerá v oboch prípadoch rovnako. Pripomienka v telefóne môže pomôcť v prvom prípade, v druhom môže iba častejšie pripomínať nevyriešený rozpor v pokynoch. Je to príklad klinického uvažovania, ktoré dopĺňa výsledok testu. [2]</p>
<p>Takéto rozlíšenie má význam aj pri posudzovaní účinku intervencie. Ak sa po zjednodušení rozpisu zníži počet chýb, dosiahli sme pre pacienta dôležitý výsledok aj bez zmeny skóre. Bolo by však nepresné pripísať ho ústupu samotnej kognitívnej poruchy. Zmenili sa nároky úlohy. Pri výskume vzťahu medzi obličkami a mozgom platí podobná požiadavka na presnosť. Zlepšenie jedného prejavu treba odlíšiť od dôkazu, že sa zmenil mechanizmus, ktorý ho pôvodne vyvolal. [1, 2, 4]</p>
<h2>Čo sa dá zistiť pri rozhovore v ambulancii</h2>
<p>Pri podozrení na kognitívnu poruchu má význam pomenovať činnosť, ktorá začala pacientovi robiť ťažkosti. Iný problém riešime, ak si nepamätá obsah posledného rozhovoru, iný, ak ho vie presne zopakovať, ale doma nedokáže postupovať podľa zmeneného rozpisu. V druhom prípade môže zlyhávať aj samotný rozpis. Staré a nové pokyny sa v ňom môžu prekrývať. [2, 4]</p>
<p>Praktickým dôsledkom je možnosť overiť si porozumenie na konkrétnej úlohe ešte počas návštevy. Pri zmene liečby možno spolu s pacientom prejsť najbližší deň, vyznačiť, ktorý pôvodný pokyn prestáva platiť, a dohodnúť sa, kto mu v prípade potreby pomôže. Ide o spôsob, ako odhaliť prekážku v liečbe. Výsledok takejto skúšky sám osebe neoprávňuje stanoviť diagnózu demencie. [2]</p>
<p>Pépinová a spolupracovníci poukazujú na ťažkosti, ktoré vznikajú pri oddelenej starostlivosti o ochorenie obličiek a o kognitívnu poruchu. Pacient, ktorý nevie spoľahlivo opísať vývoj ťažkostí, sa môže dostať k potrebnému vyšetreniu neskôr. Podľa povahy problému má preto zmysel spolupráca nefrológa s geriatrom, neurológom a ďalšími odborníkmi. Do akej miery jednotlivé modely spoločnej starostlivosti zlepšujú dlhodobé výsledky, zostáva otvorené. [2]</p>
<p>Pri plánovaní náhrady funkcie obličiek sa táto úvaha premieta do celkom konkrétneho rozhodnutia. Pacient môže dobre rozumieť rozdielom medzi liečebnými možnosťami a vedieť vyjadriť, čomu dáva prednosť, hoci pri organizácii domácej liečby potrebuje pomoc. Schopnosť vysloviť vlastnú voľbu a schopnosť samostatne vykonať všetky kroky zvolenej liečby preto treba posudzovať osobitne. [2]</p>
<p>Kým pri úlohe sympatika čakáme na dôkaz, že jeho cielené ovplyvnenie zmení priebeh kognitívnej poruchy, pri najbližšej kontrole sa už môžeme vrátiť ku konkrétnej ťažkosti. Ak sa pacient mýlil v užívaní liekov počas dialyzačného dňa, výsledok úpravy rozpisu overíme práve na tom, ako teraz takýto deň zvláda. [2, 3]</p>
<h2>Literatúra</h2>
<p><small><em>1. Capasso G, Franssen CFM, Perna AF, Massy ZA, Menzies RI, Zoccali C, Tessitore A, Nedergaard M, Okusa MD, Ortiz A, Wagner CA, Unwin RJ. Drivers and mechanisms of cognitive decline in chronic kidney disease. Nat Rev Nephrol. 2025;21(8):536-552. <a href="https://doi.org/10.1038/s41581-025-00963-0" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41581-025-00963-0</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40281076/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nature.com/articles/s41581-025-00963-0" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>2. Pépin M, Giannakou K, Levassort H, Farinha A, Bobot M, Lo Re V, Golenia A, Małyszko J, Mattace-Raso F, Klimkowcz-Mrowiec A, Garneata L, Vazelov E, Stepan E, Capolongo G, Massy Z, Wiecek A, CONNECT Action (Cognitive Decline in Nephro-Neurology European Cooperative Target) collaborators. Care pathways for patients with cognitive impairment and chronic kidney disease. Nephrol Dial Transplant. 2025;40(Suppl 2):ii28-ii36. <a href="https://doi.org/10.1093/ndt/gfae264" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfae264</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40080086/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/ndt/article/40/Supplement_2/ii28/8074948" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>3. Converse RL Jr, Jacobsen TN, Toto RD, Jost CM, Cosentino F, Fouad-Tarazi F, Victor RG. Sympathetic overactivity in patients with chronic renal failure. N Engl J Med. 1992;327(27):1912-8. <a href="https://doi.org/10.1056/NEJM199212313272704" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJM199212313272704</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/1454086/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nejm.org/doi/abs/10.1056/NEJM199212313272704" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>4. Kurella Tamura M, Unruh ML, Nissenson AR, Larive B, Eggers PW, Gassman J, Mehta RL, Kliger AS, Stokes JB, Frequent Hemodialysis Network (FHN) Trial Group. Effect of more frequent hemodialysis on cognitive function in the frequent hemodialysis network trials. Am J Kidney Dis. 2013;61(2):228-37. <a href="https://doi.org/10.1053/j.ajkd.2012.09.009" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2012.09.009</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/23149295/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638612012528" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>5. Bradshaw E, Alejmi A, Rossetti G, D&#x27;Avossa G, Macdonald JH. Exercise and Cognitive Function in Chronic Kidney Disease: A Systematic Review and Meta-Analysis of Efficacy and Harms. Clin J Am Soc Nephrol. 2024;19(11):1461-1472. <a href="https://doi.org/10.2215/CJN.0000000000000533" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.0000000000000533</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39083357/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ovid.com/jnls/cjasn/abstract/10.2215/cjn.0000000000000533~exercise-and-cognitive-function-in-chronic-kidney-disease-a" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>Podnet na spracovanie témy poskytol príspevok <a href="https://www.medscape.org/viewarticle/medscape-now-sympathetic-overactivity-and-cognitive-decline-2026a10019ku?page=1" target="_blank" rel="noopener noreferrer">Medscape NOW! Sympathetic Overactivity and Cognitive Decline With Chronic Kidney Disease</a>. Naseem Bazargan. Medscape. 2026.</em></small></p>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_sympatikus-a-kognicia-pri-ckd_article',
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
