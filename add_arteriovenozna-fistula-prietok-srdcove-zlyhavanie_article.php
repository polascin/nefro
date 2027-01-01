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
    'title' => 'Kedy prietok arteriovenóznou fistulou zaťažuje srdce',
    'slug' => 'arteriovenozna-fistula-prietok-srdcove-zlyhavanie',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Rovnaký prietok fistulou môže mať u dvoch pacientov rozdielne následky. Navrhované skóre zohľadňuje aj stav oboch srdcových komôr a pľúc. Jeho prediktívnu hodnotu treba ešte overiť.',
    'content' => <<<'HTML'
<p>Dialyzovaný pacient sa po vytvorení arteriovenóznej fistuly pri chôdzi do schodov zadýchava. Pred dialýzou máva opuchy, pri pokuse znížiť cieľovú hmotnosť mu v poslednej hodine dialýzy klesá tlak. Fistula na ramene sa dobre punktuje a predpísaný prietok krvi mimotelovým obehom sa darí dosiahnuť bez ťažkostí. Akú informáciu v tejto situácii prinesie meranie prietoku fistulou?</p>
<p>Enrico P. Bertolino a spolupracovníci navrhujú posudzovať prietok cievnym prístupom spolu s funkciou ľavej a pravej komory, stavom pľúcneho obehu a sprievodným ochorením pľúc. Ich práca v časopise Kidney International Reports je návrhom spôsobu hodnotenia rizika. Zatiaľ nevieme, ako presne podľa neho možno predpovedať srdcové zlyhávanie ani či rozhodovanie podľa počtu bodov zlepší prognózu pacientov. [1]</p>
<figure><img src="img/arteriovenozna-fistula-prietok-srdcove-zlyhavanie.webp" width="1600" height="1000" alt="Vyšetrenie ciev hornej končatiny lineárnou ultrazvukovou sondou." loading="lazy"></figure>
<h2>Čo na dialyzačnom prístroji neodčítame</h2>
<p>Údaj o prietoku na krvnej pumpe vyjadruje, koľko krvi za minútu prechádza mimotelovým obehom. Objemový prietok cievnym prístupom, v odbornej literatúre označovaný ako Qa, zahŕňa krv, ktorá preteká arteriovenóznou spojkou. Táto krv sa vracia do srdca aj počas hodín a dní, keď pacient nie je pripojený na dialyzačný prístroj. [1, 5]</p>
<p>Vytvorením spojky sa otvorí cesta s malým odporom medzi tepnovým a žilovým riečiskom. Zväčší sa žilový návrat. Pravá komora musí zvýšený prítok krvi prečerpať cez pľúcny obeh a ľavá komora musí prijať a vypudiť zodpovedajúci objem. Do akej miery sa pritom zvýšia plniace tlaky, závisí aj od poddajnosti komôr a od ich schopnosti zväčšiť vývrhový objem. [1, 5]</p>
<p>Zmeny možno zachytiť skoro po operácii. Yoshio Iwashima a spolupracovníci vyšetrili echokardiograficky 16 pacientov pred vytvorením fistuly a na 3., 7. a 14. deň po výkone. Minútový srdcový výdaj sa zvýšil o 15 %. Menili sa aj dopplerovské ukazovatele plnenia ľavej komory. Z tejto malej fyziologickej štúdie sa nedá odvodiť, u koľkých pacientov sa neskôr rozvinie symptomatické srdcové zlyhávanie. [2]</p>
<h2>Srdcové zlyhávanie môže vzniknúť aj bez vysokého minútového výdaja</h2>
<p>Pokiaľ má srdce dostatočnú rezervu, dokáže zvýšiť minútový výdaj bez výrazného vzostupu plniacich tlakov. Pacient s hypertrofiou ľavej komory a poruchou jej relaxácie môže mať pri zachovanej ejekčnej frakcii podstatne menšiu rezervu. Pri zvýšení žilového návratu mu stúpne tlak v ľavej predsieni a následne v pľúcnom žilovom riečisku. Zaťažová dýchavica sa môže objaviť skôr, ako by minútový výdaj dosiahol hodnoty obvyklé pri hyperkinetickom obehu. [1, 5]</p>
<p>Inokedy obmedzuje zvýšenie prietoku pľúcami dysfunkcia pravej komory, pľúcna hypertenzia alebo významná trikuspidálna regurgitácia. Pri prezeraní echokardiografického nálezu preto nestačí skontrolovať ejekčnú frakciu ľavej komory. Dôležitý je aj vývoj veľkosti pravej komory, jej systolickej funkcie, odhad tlaku v pľúcnici a zmena závažnosti chlopňovej chyby oproti nálezu pred operáciou. [1]</p>
<p>Klasické srdcové zlyhávanie s vysokým minútovým výdajom predstavuje len časť prípadov, v ktorých sa na dekompenzácii môže podieľať cievny prístup. Na druhej strane samotný vysoký srdcový výdaj u pacienta bez príznakov a známok zlyhávania na stanovenie tejto diagnózy nestačí. [1, 5]</p>
<h2>Odkiaľ pochádza hranica dvoch litrov za minútu</h2>
<p>Carlo Basile a spolupracovníci sledovali 96 hemodialyzovaných pacientov. U desiatich diagnostikovali srdcové zlyhávanie s vysokým minútovým výdajom. Siedmi z nich mali fistulu na ramene. V tomto súbore mal prietok fistulou aspoň 2 l/min pri rozpoznávaní uvedeného typu zlyhávania senzitivitu 89 % a špecificitu 100 %. [3]</p>
<p>Autori porovnávali aj podiel prietoku fistulou na minútovom srdcovom výdaji (cardiac output, CO). Pri pomere Qa/CO aspoň 20 % dosiahla senzitivita 100 % a špecificita 74,7 %. Pri druhom kritériu bolo v tomto súbore viac pozitívnych nálezov aj u pacientov bez príslušnej diagnózy. Počet chorých, podľa ktorých sa posudzovala citlivosť oboch kritérií, bol malý. [3]</p>
<p>Pomer má aj ďalšiu vlastnosť. Pri nezmenenom prietoku fistulou sa zväčší, ak sa zníži srdcový výdaj. Pri náraste pomeru medzi dvoma kontrolami preto treba vyhľadať obe pôvodné hodnoty. Iný význam má postupné zväčšovanie prietoku rozširujúcou sa odvodnou žilou a iný pokles srdcového výdaja pri zhoršovaní funkcie ľavej komory.</p>
<p>Odporúčania Kidney Disease Outcomes Quality Initiative (KDOQI) pre cievne prístupy uvádzajú pri vysokom prietoku individuálne sledovanie a postup podľa klinického stavu. Stanovisko 19.2 vychádza z názoru expertov. Hodnota, pri ktorej sa oplatí cielene pátrať po následkoch vysokého prietoku, ešte neurčuje indikáciu na chirurgický výkon. [4]</p>
<h2>Čo pridáva navrhované skóre</h2>
<p>Bertolino a spolupracovníci prideľujú v každej zo štyroch oblastí od nuly do troch bodov. V prvej oblasti hodnotia systolickú a diastolickú funkciu ľavej komory. Druhá zahŕňa pravú komoru, odhad jej systolického tlaku a trikuspidálnu regurgitáciu. Tretia zohľadňuje závažnosť pľúcneho ochorenia. Až štvrtou položkou je nameraný prietok cievnym prístupom. [1]</p>
<p>Súčet od 0 do 4 bodov autori zaraďujú do pásma nízkeho rizika, od 5 do 8 do pásma stredného a od 9 do 12 do pásma vysokého rizika. K jednotlivým pásmam priraďujú rozdielny rozsah sledovania a pri najvyššom riziku navrhujú aj invazívne hemodynamické vyšetrenie. Ku konkrétnemu súčtu zatiaľ nemožno priradiť pravdepodobnosť hospitalizácie pre srdcové zlyhávanie v určitom časovom horizonte. [1]</p>
<p>Pred vytvorením fistuly môžeme posúdiť prvé tri oblasti. Budúci prietok však ešte nepoznáme. Ak by sme za chýbajúce meranie automaticky započítali nulu, prisúdili by sme pacientovi vlastnosť, ktorú možno overiť až po operácii. Pri sledovaní už vytvorenej fistuly zasa môže byť súčasná dysfunkcia pravej komory čiastočne následkom dlhodobej záťaže prietokom. Jej význam sa líši od významu rovnakej dysfunkcie zdokumentovanej pred operáciou.</p>
<p>Aj pri cievnej protéze vzniká spojenie s malým odporom. Syntetická protéza sa však časom nerozširuje rovnakým spôsobom ako žila natívnej fistuly. Autori vyslovujú hypotézu, že pri protéze môže mať na vzniku zlyhávania väčší podiel už prítomné ochorenie myokardu. Porovnávacie údaje, ktoré by na základe tejto hypotézy odôvodnili náhradu dobre fungujúcej fistuly protézou, práca neprináša. [1]</p>
<h2>Čo sa dá rozhodnúť ešte pred operáciou</h2>
<p>Pri plánovaní prístupu má zmysel odlíšiť pacienta s vhodnými cievami na predlaktí od pacienta, ktorému po opakovaných výkonoch zostáva jediná možnosť vytvoriť fistulu na ramene. Radiocefalická fistula na predlaktí máva menší prietok ako fistula s prítokom z ramennej tepny. Z tejto skupinovej skúsenosti však nemožno pre konkrétneho človeka spoľahlivo vypočítať budúcu hodnotu Qa. [1, 4]</p>
<p>Ak sa pre anatomické pomery uvažuje o proximálnej fistule u pacienta s obmedzenou srdcovou rezervou, predoperačný echokardiografický nález získa ďalší význam. Po dozretí prístupu bude s čím porovnať nález pri novej dýchavici. Záznam o tom, akú záťaž pacient zvládal pred operáciou a pri akej hmotnosti bol vtedy bez prejavov kongescie, môže byť rovnako užitočný ako ďalšia izolovaná hodnota ejekčnej frakcie.</p>
<p>Autori navrhujú pri vysokom riziku alebo už rozvinutom zlyhávaní v súvislosti s prístupom opakovať echokardiografiu a meranie prietoku v šesťmesačných intervaloch. Pri nových príznakoch, zhoršení tolerancie ultrafiltrácie alebo progresii trikuspidálnej regurgitácie navrhujú skoršiu kontrolu. Ide o návrh autorov na ďalšie overovanie. Optimálny interval pre jednotlivé skupiny pacientov z porovnania rôznych režimov sledovania nepoznáme. [1]</p>
<h2>Ako zistiť podiel fistuly na ťažkostiach pacienta</h2>
<p>U pacienta z úvodného príkladu má význam zostaviť časový priebeh ťažkostí, zmien cieľovej hmotnosti, tlaku krvi a koncentrácie hemoglobínu. Súčasne treba zhodnotiť prípadnú progresiu chlopňovej chyby, ischemickej choroby srdca alebo pľúcneho ochorenia. Preťaženie tekutinami a zvýšený prietok fistulou môžu pôsobiť súčasne. Ústup opuchov po ultrafiltrácii preto ešte nevylučuje podiel fistuly na námahovej dýchavici. [1, 5]</p>
<p>Prietok možno merať duplexnou ultrasonografiou alebo počas hemodialýzy napríklad ultrazvukovou dilučnou metódou. Pri porovnávaní nálezov v čase autori odporúčajú podľa možnosti zachovať rovnakú metódu a výsledok posudzovať pri optimálnej suchej hmotnosti. Užitočné je poznačiť si aj čas merania vo vzťahu k dialýze a aktuálny krvný tlak. Výpočet pomeru z prietoku nameraného pred ultrafiltráciou a zo srdcového výdaja po nej môže spájať dva odlišné hemodynamické stavy. [1, 5]</p>
<p>Ak klinický priebeh, echokardiografia a meranie prietoku nedávajú zhodnú odpoveď a uvažuje sa o nezvratnom výkone, ďalšie informácie môže priniesť pravostranná katetrizácia srdca s prechodným uzáverom prístupu. Porovnáva sa srdcový výdaj a plniace tlaky pri priechodnej fistule a počas jej krátkodobého uzáveru. Súčasný pokles zvýšených tlakov aj výdaja podporuje predpoklad, že sa spojka podieľa na obehovej záťaži. Pri neúplnom uzávere veľkej fistuly môže byť odpoveď menej výrazná. [1, 5]</p>
<h2>Čo stratíme uzáverom prístupu</h2>
<p>O možnosti ústupu hypertrofie po uzávere fistuly svedčí randomizované skúšanie u pacientov so stabilnou funkciou transplantovanej obličky. Nitesh N. Rao a spolupracovníci randomizovali 64 účastníkov. Štúdiu dokončilo 54 z nich. Pri kontrolnej magnetickej rezonancii srdca po šiestich mesiacoch klesla hmotnosť myokardu ľavej komory po podviazaní fistuly v priemere o 22,1 g, v kontrolnej skupine sa zvýšila o 1,2 g (p &lt; 0,001). [6]</p>
<p>Pacient so stabilnou funkciou štepu nepotrebuje fistulu na každú ďalšiu hemodialýzu. U pacienta odkázaného na hemodialýzu má jej podviazanie bezprostredné dôsledky. Pred výkonom preto treba spolu s cievnym chirurgom posúdiť možnosť znížiť prietok pri zachovaní použiteľného prístupu, dostupnosť ďalších ciev a následky prípadnej odkázanosti na centrálny žilový katéter. [1, 4, 5]</p>
<p>Aj po technicky úspešnej redukcii prietoku sa môže obehový stav meniť inak, ako sa očakávalo. Príliš malá redukcia nemusí odstrániť kongesciu. Ak sa prietok obmedzí priveľmi, pribudne riziko trombózy alebo nedostatočnej dialýzy. Pri opätovnom zväčšení prietoku s odstupom času je pre ďalšie rozhodovanie dôležitá aj hodnota nameraná krátko po zákroku. [1]</p>
<p>Osobitnú pozornosť si zaslúži pacient, ktorému po redukcii prietoku klesol srdcový výdaj, ale zvýšené plniace tlaky a dýchavica pretrvávajú. Samotný pokles výdaja dokladá, že sa zmenili nároky na obeh. Pri pretrvávaní príznakov treba znova posúdiť podiel vlastného ochorenia myokardu, chlopní, pľúcneho riečiska a objemového preťaženia skôr, ako sa pristúpi k ďalšiemu obmedzeniu prietoku.</p>
<p>Pri následnej kontrole má popri novom prietoku význam aj to, či pacient opäť zvládne chôdzu do schodov, či toleruje ultrafiltráciu a či sa dá fistula naďalej spoľahlivo používať. Práve súčasné hodnotenie obehového stavu a použiteľnosti prístupu bude potrebné aj pri overovaní navrhovaného skóre.</p>
<h2>Literatúra a ďalšie zdroje</h2>
<ol>
<li><small><em>Enrico P. Bertolino, Pavel Kibrik, Haimanot Wasse, Tushar J. Vachharajani, Lee Kirksey. Heart Failure Associated with Hemodialysis Arteriovenous Access: A Proposed Framework for Risk-Stratification of Morbidity. Kidney International Reports. 2026, článok 107261, predbežná verzia po prijatí do tlače. <a href="https://doi.org/10.1016/j.ekir.2026.107261" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2026.107261</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/?term=10.1016%2Fj.ekir.2026.107261%5Bdoi%5D" target="_blank" rel="noopener noreferrer">PubMed, vyhľadanie podľa DOI</a> · <a href="https://www.sciencedirect.com/science/article/pii/S2468024926034947" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Yoshio Iwashima, Takeshi Horio, Yoichi Takami, Takashi Inenaga, Toshio Nishikimi, Shuichi Takishita, Yuhei Kawano. Effects of the creation of arteriovenous fistula for hemodialysis on cardiac function and natriuretic peptide levels in CRF. American Journal of Kidney Diseases. 2002, 40 (5), 974 až 982. <a href="https://doi.org/10.1053/ajkd.2002.36329" target="_blank" rel="noopener noreferrer">DOI 10.1053/ajkd.2002.36329</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/12407642/" target="_blank" rel="noopener noreferrer">PubMed 12407642</a> · <a href="https://www.sciencedirect.com/science/article/pii/S0272638602001543" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Carlo Basile, Carlo Lomonte, Luigi Vernaglione, Francesco Casucci, Maurizio Antonelli, Nicola Losurdo. The relationship between the flow of arteriovenous fistula and cardiac output in haemodialysis patients. Nephrology Dialysis Transplantation. 2008, 23 (1), 282 až 287. <a href="https://doi.org/10.1093/ndt/gfm549" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfm549</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/17942475/" target="_blank" rel="noopener noreferrer">PubMed 17942475</a> · <a href="https://academic.oup.com/ndt/article-lookup/doi/10.1093/ndt/gfm549" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Charmaine E Lok, Thomas S Huber, Timmy Lee, Surendra Shenoy, Alexander S Yevzlin, Kenneth Abreo, Michael Allon, Arif Asif, Brad C Astor, Marc H Glickman, Janet Graham, Louise M Moist, Dheeraj K Rajan, Cynthia Roberts, Tushar J Vachharajani, Rudolph P Valentini, National Kidney Foundation. KDOQI Clinical Practice Guideline for Vascular Access: 2019 Update. American Journal of Kidney Diseases. 2020, 75 (4 Suppl 2), S1 až S164. <a href="https://doi.org/10.1053/j.ajkd.2019.12.001" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2019.12.001</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32778223/" target="_blank" rel="noopener noreferrer">PubMed 32778223</a> · <a href="https://www.sciencedirect.com/science/article/pii/S0272638619311370" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://www.kidney.org/sites/default/files/2026-07/2019-kdoqi-guideline-vascular-access.pdf" target="_blank" rel="noopener noreferrer">Odporúčania (PDF)</a></em></small></li>
<li><small><em>Maximilian C Volk, Bianca Honnekeri, Joanna Ghobrial, Mazen Hanna, Sanjeeb Bhattacharya, Lee Kirksey, J Emanuel Finet, Heba Wassif. High-output heart failure from arteriovenous dialysis access: A structured approach to diagnosis and management. Cleveland Clinic Journal of Medicine. 2025, 92 (6), 362 až 371. <a href="https://doi.org/10.3949/ccjm.92a.24114" target="_blank" rel="noopener noreferrer">DOI 10.3949/ccjm.92a.24114</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40456577/" target="_blank" rel="noopener noreferrer">PubMed 40456577</a> · <a href="https://www.ccjm.org//lookup/doi/10.3949/ccjm.92a.24114" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Nitesh N Rao, Michael B Stokes, Adil Rajwani, Shahid Ullah, Kerry Williams, David King, Ewan Macaulay, Christine H Russell, Santosh Olakkengil, Robert P Carroll, Randall J Faull, Karen S L Teo, Stephen P McDonald, Matthew I Worthley, P Toby Coates. Effects of Arteriovenous Fistula Ligation on Cardiac Structure and Function in Kidney Transplant Recipients. Circulation. 2019, 139 (25), 2809 až 2818. <a href="https://doi.org/10.1161/CIRCULATIONAHA.118.038505" target="_blank" rel="noopener noreferrer">DOI 10.1161/CIRCULATIONAHA.118.038505</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31045455/" target="_blank" rel="noopener noreferrer">PubMed 31045455</a> · <a href="https://www.ahajournals.org/doi/10.1161/CIRCULATIONAHA.118.038505" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$suppressNewsletter = true;
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'suppress_newsletter' => $suppressNewsletter,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_arteriovenozna-fistula-prietok-srdcove-zlyhavanie_article',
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
