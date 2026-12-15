<?php

// Ochrana prístupu
if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

$articles = [[
    'title' => 'Punkcia fistuly do toho istého miesta a riziko bakteriémie',
    'slug' => 'punkcia-fistuly-buttonhole-bakteriemia',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Pri technike buttonhole sa bakteriémia vyskytovala častejšie, trombóza a aneuryzma zriedkavejšie. Pri výbere techniky záleží aj na tom, ako sa v porovnávacej skupine striedali miesta vpichu.',
    'content' => <<<'HTML'
<p>Pri každej hemodialýze sa treba rozhodnúť, kam zaviesť ihly. Na dlhej, dobre hmatnej žile sa miesta vpichu dajú pravidelne striedať. Ak je použiteľný len krátky úsek, opakovaný vstup tým istým kanálikom môže byť pre pacienta aj pre sestru lákavý. Pri rozhodovaní však zaváži aj komplikácia, ktorá sa pri samotnej punkcii nemusí nijako prejaviť. V novej metaanalýze sa pri technike buttonhole vyskytovala bakteriémia častejšie ako pri rebríčkovej technike. [1, 2]</p>
<figure><img src="img/punkcia-fistuly-buttonhole-bakteriemia.webp" alt="Predlaktie s arteriovenóznou fistulou a zahojenými miestami vpichu na opierke dialyzačného kresla." width="1600" height="1000" loading="lazy"></figure>
<h2>Tri spôsoby punkcie, tri rôzne porovnania</h2>
<p>Pri rebríčkovej technike (rope ladder) sa miesta vpichu plánovite posúvajú po použiteľnej dĺžke žily arteriovenóznej fistuly. Pri plošnej punkcii (area puncture) sa síce miesto vpichu mení, ale ihly sa zavádzajú opakovane v malej oblasti. Pri technike buttonhole sa do cievy vstupuje cez to isté miesto na koži, pod rovnakým uhlom a už vytvoreným kanálikom. V slovenskom texte preto pri technike buttonhole hovoríme o punkcii tým istým kanálikom. Samotné označenie „vpich do toho istého miesta“ nevystihuje celý rozdiel. [2]</p>
<p>V praxi záleží na tom, či možno využiť dĺžku fistuly pre obe ihly. Ak sa miesto jednej punkcie pravidelne posúva, kým druhá ihla sa zavádza do malej oblasti, súhrnný údaj v dokumentácii môže byť zavádzajúci. Pre posúdenie lokálnej komplikácie je užitočnejšie vedieť, ako sa v priebehu týždňov napichoval práve postihnutý úsek. Názov techniky v zázname o dialýze nemusí túto informáciu obsahovať.</p>
<p>Rozdiel medzi plošnou a rebríčkovou punkciou je dôležitý aj pri čítaní literatúry. Porovnanie s oboma technikami zlúčenými do jednej skupiny dáva inú odpoveď ako priame porovnanie s dôslednou rebríčkovou punkciou. Ak nás zaujíma vznik aneuryzmy, zvlášť záleží na tom, na akej ploche sa v porovnávacej skupine sústreďovali opakované vpichy. [1, 2, 4, 5]</p>
<h2>Bakteriémia, trombóza a aneuryzma</h2>
<p>Aktualizovaný systematický prehľad v časopise Journal of Vascular Nursing zahŕňa 14 štúdií s 18 643 dospelými na hemodialýze. Rebríčkovú techniku používalo 77,3 % pacientov. Výskumníci prehľadali šesť bibliografických databáz a hodnotili infekčné aj cievne komplikácie, krvácanie, bolesť a kvalitu života. Celkový počet zaradených osôb nemožno automaticky použiť ako menovateľ pri jednotlivých komplikáciách. Abstrakt neuvádza, koľko pacientov prispelo ku každému odhadu. [1]</p>
<p>Pri punkcii tým istým kanálikom bol pomer rizík bakteriémie 3,74 oproti rebríčkovej technike. Interval spoľahlivosti na hladine 95 % siahal od 1,64 do 8,51 (p = 0,002). Aj dolná hranica je klinicky závažná. Šírka intervalu však upozorňuje, že presnú veľkosť zvýšenia rizika poznáme podstatne horšie ako jeho smer. [1]</p>
<p>Pri trombóze bol pomer rizík 0,49 (95 % interval spoľahlivosti 0,36 až 0,68) a pri vzniku aneuryzmy 0,26 (0,16 až 0,43). V oboch prípadoch bola hodnota p menšia ako 0,001. Výsledky teda vyznievajú priaznivejšie pre punkciu tým istým kanálikom. Z týchto dvoch ukazovateľov však nemožno odvodiť, či zostane dlhšie fistula použiteľná alebo koľkým intervenciám sa pacient vyhne. [1]</p>
<p>Všetky tri odhady sú relatívne. Pri úvahe o zmene techniky v konkrétnom stredisku by sme potrebovali vedieť, ako často sa pri súčasnom spôsobe punkcie vyskytuje bakteriémia, koľko trombóz vedie k strate prístupu a ktoré aneuryzmy si vyžiadajú výkon. Bez absolútnych počtov za porovnateľný čas sa nedá povedať, koľkým trombózam by zodpovedala jedna bakteriémia navyše. Ani pri dostupnosti takých počtov by jednotlivé udalosti nemali pre pacienta rovnaké následky.</p>
<h2>Čo ukáže sledovanie konkrétneho pôvodcu infekcie</h2>
<p>V piatich dánskych strediskách sledovali Glerupová a spolupracovníci počas piatich rokov 286 pacientov s natívnou fistulou. U 144 používali techniku buttonhole. Výskumníci sa osobitne sústredili na bakteriémiu vyvolanú <i>Staphylococcus aureus</i>, ktorú pripísali cievnemu prístupu. V porovnávacej skupine spojili pacientov s rebríčkovou a plošnou punkciou. [4]</p>
<p>Po zohľadnení ďalších premenných bol pomer okamžitých rizík prvej takejto bakteriémie 8,4 (95 % interval spoľahlivosti 2,9 až 24,2). Pomer incidencií bakteriémie bol 6,8 (2,9 až 16,1). Prvý odhad sa vzťahuje na čas do prvej príhody. Druhý porovnáva výskyt príhod vo vzťahu k času sledovania. Pacient, ktorý prekoná viac epizód, môže ovplyvniť tieto dve analýzy rozdielne. [4]</p>
<p>Dánska práca pomáha spresniť, aký druh infekcie nás pri opakovanej punkcii znepokojuje. Veľkosť odhadu nemožno mechanicky porovnávať s číslom 3,74 z metaanalýzy. Odlišuje sa pôvodca, požiadavka na súvislosť s cievnym prístupom, zloženie porovnávacej skupiny aj spôsob vyjadrenia rizika. Navyše o technike punkcie v dánskych strediskách nerozhodovala randomizácia. [1, 4]</p>
<p>Opakovaný vstup cez ten istý kožný otvor a kanálik predstavuje možné vysvetlenie infekčného rizika. Pri každej punkcii záleží aj na odstránení chrasty a dezinfekcii kože. Zo súhrnného odhadu sa však nedá oddeliť vplyv samotného kanálika od spôsobu jeho ošetrovania. Ani dôsledné dodržiavanie miestneho postupu samo osebe nedokazuje, že sa tým rozdiel medzi technikami odstráni. [2, 4]</p>
<h2>Bolesť pri zavádzaní ihiel</h2>
<p>Pacienta so skúsenosťou s bolestivými vpichmi môže väčšmi zaujímať nasledujúca dialýza ako dlhodobé riziko aneuryzmy. V kanadskom randomizovanom skúšaní MacRaeovej a spolupracovníkov bola práve bolesť primárnym sledovaným ukazovateľom. Výskumníci zaradili 140 pacientov. Po ôsmich týždňoch bol medián bolesti na desaťcentimetrovej vizuálnej analógovej škále 1,2 cm pri štandardnej punkcii a 1,5 cm pri technike buttonhole (p = 0,57). [3]</p>
<p>Pri štandardnej punkcii pozorovali viac hematómov, 436 oproti 295 na 1 000 hemodialýz. Pri miestnych známkach infekcie bolo poradie opačné, 22,4 oproti 50 na 1 000 hemodialýz. Menovateľom je tu počet výkonov. Ak pacient opakovane prichádza na dialýzu s lokálnym nálezom, počet pozorovaní a počet postihnutých osôb sa môžu podstatne líšiť. [3]</p>
<p>V prvých ôsmich týždňoch zaznamenali pri technike buttonhole jednu stafylokokovú bakteriémiu, pri štandardnej punkcii žiadnu. Pri ďalšom sledovaní do dvanástich mesiacov pribudli pri punkcii tým istým kanálikom ďalšie dve bakteriémie vyvolané <i>S. aureus</i>. Čas potrebný na posúdenie bolesti sa teda nemusí prekrývať s časom potrebným na spoľahlivé posúdenie infekčných komplikácií. [3]</p>
<p>Aj v aktuálnej metaanalýze bol pri bolesti štandardizovaný priemerný rozdiel blízky nule, 0,04 (95 % interval spoľahlivosti od −0,19 do 0,27). Pri krvácaní dosiahol pomer rizík 0,74 (0,46 až 1,20). V hodnotení kvality života sa priaznivejší výsledok obmedzil na oblasť dôsledkov choroby obličiek. Pacientovi preto nemožno vopred sľúbiť menšiu bolesť, kratšie krvácanie po vytiahnutí ihiel ani celkové zlepšenie kvality života. [1]</p>
<h2>Prečo sa závery prehľadov o infekcii líšia</h2>
<p>Lei a spolupracovníci zaradili do samostatného prehľadu 21 randomizovaných skúšaní s 2 169 pacientmi. Pri krátkodobých komplikáciách nezistili štatisticky významný rozdiel vo výskyte infekcií. V prospech techniky buttonhole vyznelo hodnotenie krvácania a pri dlhšom sledovaní aj hodnotenie aneuryziem a trombotických uzáverov. [5]</p>
<p>Výraz „infekcia“ môže zahŕňať miestny nález aj infekciu krvného riečiska. Pre klinickú interpretáciu je preto podstatné, či sa bakteriémia vyhodnocovala osobitne, ako dlho ju výskumníci sledovali a čo považovali za novú epizódu. Z abstraktov nemožno zrekonštruovať zhodný súbor štúdií s rovnakou definíciou infekcie. Rozdielne závery dvoch prehľadov tak neumožňujú vyhlásiť riziko bakteriémie za vyriešené. Pri zvažovaní techniky má osobitnú váhu výsledok, ktorý bakteriémiu priamo pomenúva. [1, 3, 4, 5]</p>
<h2>Ako rozhodovať pri krátkom úseku fistuly</h2>
<p>Odporúčania Kidney Disease Outcomes Quality Initiative (KDOQI) v bode 11.2 uprednostňujú rebríčkovú punkciu fistuly. Ide o podmienené odporúčanie. V bode 11.3 pracovná skupina na základe odborného stanoviska vyhradzuje punkciu tým istým kanálikom pre osobitné okolnosti vzhľadom na riziko infekcie a jej následky. Rozdiel v sile a podklade oboch výrokov je pri individuálnom rozhodovaní dôležitý. [2]</p>
<p>Ak sa pri opakovaných dialýzach využíva len malá časť žily, prvým krokom je objasniť dôvod. Iná situácia nastáva, keď je zvyšok žily skutočne ťažko prístupný, a iná, keď sa dlhodobo používajú dve osvedčené miesta napriek dostatočnej dĺžke fistuly. V druhom prípade má zmysel najprv prehodnotiť rozloženie vpichov. Pri bolestivej punkcii treba s pacientom prebrať aj to, či ho trápi samotný vpich alebo opakované neúspešné pokusy. Priemerné skóre bolesti tieto situácie nerozlíši. [2, 3]</p>
<p>Pokiaľ sa tím spolu s pacientom rozhodne pre punkciu tým istým kanálikom, mal by vedieť pomenovať konkrétny dôvod, očakávaný prínos aj okolnosti, za ktorých rozhodnutie prehodnotí. Pri spätnom hodnotení má význam evidovať zvlášť miestne infekcie, bakteriémie súvisiace s prístupom, trombózy a stratu funkcie fistuly. Až pri takomto rozlíšení sa dá posúdiť, či technika pomohla vyriešiť pôvodný problém a aké komplikácie ju sprevádzali. [1, 2, 4]</p>
<h2>Literatúra</h2>
<p><small><em>1. Edison Vitório de Souza Júnior, Diego Alcântara Alves, Claudiomiro da Silva Alonso, Randson Souza Rosa, Namie Okino Sawada. Buttonhole versus rope-ladder cannulation techniques for arteriovenous fistula access in adult patients undergoing hemodialysis: An updated systematic review and meta-analysis of infectious, vascular, pain, and quality-of-life outcomes. Journal of vascular nursing. 2026;44(4):498-508. <a href="https://doi.org/10.1016/j.jvn.2026.09.004" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.jvn.2026.09.004</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43149221/" target="_blank" rel="noopener noreferrer">PubMed 43149221</a> · <a href="https://www.sciencedirect.com/science/article/pii/S1062030326000944" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>2. Charmaine E Lok, Thomas S Huber, Timmy Lee, Surendra Shenoy, Alexander S Yevzlin, Kenneth Abreo, Michael Allon, Arif Asif, Brad C Astor, Marc H Glickman, Janet Graham, Louise M Moist, Dheeraj K Rajan, Cynthia Roberts, Tushar J Vachharajani, Rudolph P Valentini, National Kidney Foundation. KDOQI Clinical Practice Guideline for Vascular Access: 2019 Update. American journal of kidney diseases. 2020;75(4 Suppl 2):S1-S164. <a href="https://doi.org/10.1053/j.ajkd.2019.12.001" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2019.12.001</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32778223/" target="_blank" rel="noopener noreferrer">PubMed 32778223</a> · <a href="https://www.sciencedirect.com/science/article/pii/S0272638619311370" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>3. Jennifer M MacRae, Sofia B Ahmed, Rajneet Atkar, Brenda R Hemmelgarn. A randomized trial comparing buttonhole with rope ladder needling in conventional hemodialysis patients. Clinical journal of the American Society of Nephrology. 2012;7(10):1632-1638. <a href="https://doi.org/10.2215/CJN.02730312" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.02730312</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/22822010/" target="_blank" rel="noopener noreferrer">PubMed 22822010</a> · <a href="https://www.ovid.com/01277230-201210000-00014" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>4. Rie Glerup, My Svensson, Jens D Jensen, Jeppe H Christensen. Staphylococcus aureus Bacteremia Risk in Hemodialysis Patients Using the Buttonhole Cannulation Technique: A Prospective Multicenter Study. Kidney medicine. 2019;1(5):263-270. <a href="https://doi.org/10.1016/j.xkme.2019.07.007" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.xkme.2019.07.007</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32734206/" target="_blank" rel="noopener noreferrer">PubMed 32734206</a> · <a href="https://www.sciencedirect.com/science/article/pii/S259005951930086X" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>5. Suqiong Lei, Hang Li, Yuanyuan Xiao, Junyi Chen, Xiaomei Chen. Comparison of arteriovenous fistula cannulation strategies based on current evidence: A systematic review of complication risks associated with the rope ladder, area, and buttonhole techniques. The journal of vascular access. Online 26. 11. 2026. <a href="https://doi.org/10.1177/11297298261503043" target="_blank" rel="noopener noreferrer">DOI 10.1177/11297298261503043</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43095837/" target="_blank" rel="noopener noreferrer">PubMed 43095837</a> · <a href="https://journals.sagepub.com/doi/10.1177/11297298261503043" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'punkcia-fistuly-buttonhole-bakteriemia',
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
