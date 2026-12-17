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
    'title' => 'Hyperkaliémia od odberu krvi po rozhodnutie o liečbe patiromerom',
    'slug' => 'hyperkaliemia-od-odberu-po-patiromer',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Pri nečakane vysokej kaliémii treba posúdiť naliehavosť nálezu aj spoľahlivosť odberu. Pri opakovaných vzostupoch záleží aj na zdroji draslíka a na tom, ktorú liečbu chceme zachovať.',
    'content' => <<<'HTML'
<p>Telefonát z laboratória o vysokej koncentrácii draslíka v sére môže viesť k dvom závažným omylom. Skutočnú hyperkaliémiu pripíšeme chybe pri odbere a odložíme liečbu. Alebo na základe jediného skresleného výsledku vysadíme liek, z ktorého má pacient dlhodobý úžitok. Riziko prvého omylu posudzujeme ihneď. Rozhodnutie o trvalej zmene liečby si spravidla vyžaduje viac informácií. [1, 2]</p>
<figure><img src="img/hyperkaliemia-od-odberu-po-patiromer.webp" alt="Skúmavka po centrifugácii s oddelenou plazmou nad vrstvou krviniek" width="1600" height="1000" loading="lazy"></figure>
<p>V rozhovore pre Medscape spojili Matthew Watto a Paul Williams tri témy, ktoré sa pri jednom pacientovi často stretnú. Ako sa odobrala krv, koľko draslíka sa skutočne vstrebalo zo stravy a či má význam dlhodobo podávať liek viažuci draslík v čreve. Poradie, v akom tieto otázky riešime, závisí od klinického stavu a vývoja kaliémie. [1, 2, 3, 4, 5]</p>
<h2>Overenie výsledku a posúdenie naliehavosti prebiehajú súčasne</h2>
<p>Pri závažnej hyperkaliémii hrozí porucha vedenia vzruchu v srdci. Kým zisťujeme, či laboratórium zaznamenalo hemolýzu a ako rýchlo možno vyšetriť novú vzorku, potrebujeme posúdiť stav pacienta, predchádzajúce hodnoty kaliémie, funkciu obličiek a elektrokardiogram (EKG). Pri podozrení na bezprostredné ohrozenie nemožno čakaním na kontrolný výsledok odkladať potrebnú urgentnú liečbu. [1, 2]</p>
<p>V akútnej situácii má každý zásah iný cieľ. Intravenózne podané soli vápnika stabilizujú membránu kardiomyocytov. Po ich podaní preto nemusí kaliémia klesnúť, aj keď sa upraví nález na EKG. Inzulín a salbutamol podporujú presun draslíka do buniek. Tým možno znížiť jeho koncentráciu v extracelulárnej tekutine aj vtedy, keď sa celkové množstvo draslíka v organizme zatiaľ nezmenilo. [1]</p>
<p>Ak draslík zostane v organizme, po odznení účinku liečby môže kaliémia opäť vystúpiť. Pri ďalšom rozhodovaní preto záleží na tom, či ho pacient dokáže vylúčiť močom, či prichádza do úvahy podpora jeho vylučovania slučkovým diuretikom a či stav vyžaduje dialýzu. Lieky viažuce draslík v tráviacom trakte umožňujú jeho odstránenie stolicou. Tieto možnosti sa líšia rýchlosťou účinku aj podmienkami, za ktorých sa dajú použiť. [1, 2]</p>
<p>Pri odovzdávaní pacienta je preto užitočné uviesť spolu s kontrolnou kaliémiou aj čas odberu vo vzťahu k liečbe a spôsob, akým sa draslík z organizmu odstránil alebo ešte len má odstrániť. Rovnaký výsledok krátko po podaní inzulínu a po ukončení dialýzy má pre ďalšie sledovanie odlišný význam. [1]</p>
<h2>Kedy draslík stúpol až pri odbere</h2>
<p>Pri pseudohyperkaliémii je koncentrácia draslíka vo vyšetrenej vzorke vyššia, ako zodpovedá jeho koncentrácii v obehu. Najznámejšou príčinou je hemolýza. Menej nápadná je situácia, keď pacient na pokyn opakovane zatína päsť, aby sa zvýraznila žila. Svaly predlaktia pri kontrakcii lokálne uvoľňujú draslík a krv odobratá z tejto končatiny potom nemusí vystihovať systémovú kaliémiu. [2, 3]</p>
<p>Seimiya a spolupracovníci skúmali tento jav najprv u dobrovoľníkov. U siedmich po ukončení zatínania päste klesla koncentrácia draslíka v sére o 8,4 % až 25,9 %. V ďalšej skupine 86 dobrovoľníkov porovnávali prvú a tretiu vzorku. Pokles aspoň o 0,2 mmol/l zaznamenali po predchádzajúcom zatínaní päste v 25,6 % prípadov, bez neho v 6,7 %. [3]</p>
<p>V ambulantnej prevádzke potom upravili postup odberu. Okrem obmedzenia zatínania päste zmenili aj poradie skúmaviek pri odbere viacerých vzoriek. Pred zavedením postupu zaznamenali osem prípadov nevysvetlenej kaliémie aspoň 6,5 mmol/l, po jeho zavedení jeden. Keďže v oboch obdobiach vyšetrili rôzny počet pacientov, výstižnejšie sú príslušné podiely 0,0081 % a 0,00058 %. [3]</p>
<p>Išlo o hodnotenie zmeny pracovného postupu. Príčiny vysokých hodnôt v prvom období posudzovali spätne. Zo zmeny výskytu preto nemožno presne odvodiť, akou mierou prispelo samotné zatínanie päste a akou zmena poradia odberu. Ani percentuálny pokles u dobrovoľníkov sa nedá použiť ako opravný koeficient pre konkrétny laboratórny výsledok. Potrebujeme nový, správne odobratý a včas spracovaný materiál. [2, 3]</p>
<p>Ak sa neočakávaný nález opakuje, stojí za to pozrieť sa aj na krvný obraz. Pri výraznej trombocytóze alebo leukocytóze treba s laboratóriom prebrať vhodný typ vzorky. Odporúčania iniciatívy Kidney Disease: Improving Global Outcomes (KDIGO) upozorňujú na možnosť falošne zvýšenej koncentrácie v sére a na význam vyšetrenia draslíka v plazme. Opakovaním odberu rovnakým spôsobom môžeme zopakovať aj tú istú chybu. [2]</p>
<h2>Koľko z kaliémie vysvetľuje jedálny lístok</h2>
<p>Pri potvrdenej hyperkaliémii je dôležité odlíšiť množstvo draslíka uvedené v potravinových tabuľkách od množstva, ktoré sa vstrebalo, a napokon od množstva, ktoré pacient dokáže vylúčiť. Koncentráciu v sére navyše ovplyvňuje presun medzi bunkami a extracelulárnou tekutinou. Ani presný záznam jedálneho lístka preto nemôže nahradiť posúdenie acidobázickej rovnováhy, glykémie, funkcie obličiek a užívaných liekov. [1, 2, 4]</p>
<p>Ramosová a spolupracovníci analyzovali trojdňové záznamy stravy 95 pacientov s chronickou chorobou obličiek bez dialyzačnej liečby a 117 hemodialyzovaných pacientov. V prvej skupine bol korelačný koeficient medzi príjmom draslíka a jeho koncentráciou v sére 0,01, v druhej mínus 0,06. V žiadnej skupine sa súvislosť s odhadovaným príjmom draslíka nepreukázala. [4]</p>
<p>U nedialyzovaných pacientov sa s hyperkaliémiou spájali diabetes a metabolická acidóza. Keďže išlo o prierezovú analýzu, nevieme, koľkí pacienti obmedzili príjem draslíka už pred zaznamenávaním stravy práve pre skorší vysoký výsledok. V takom prípade by v čase sledovania mohli ľudia s najväčším sklonom k hyperkaliémii prijímať najmenej draslíka. Je to možné vysvetlenie, ktoré táto štúdia nedokazuje. [4]</p>
<p>Zistenie slabej korelácie v skupine tiež nevylučuje výraznú reakciu jednotlivca na konkrétny zdroj draslíka. Pri rozhovore môže byť užitočnejšie zistiť, čím pacient po odporúčaní menej soliť nahradil kuchynskú soľ, ako sa ho opakovane pýtať na banány. Náhrada soli môže obsahovať chlorid draselný. Draslík sa pridáva aj do priemyselne spracovaných potravín a jeho biologická dostupnosť sa medzi jednotlivými zdrojmi líši. [2]</p>
<p>Odporúčania KDIGO preto pri sklone k hyperkaliémii upriamujú pozornosť na potraviny s vysokým obsahom dobre vstrebateľného draslíka. Pri plánovaní úpravy stravy má význam zistiť nielen to, čo pacient vyradí, ale aj čím danú potravinu nahradí. Súčasťou anamnézy je aj zápcha. Pri pokročilej chorobe obličiek nadobúda vylučovanie draslíka črevom väčší význam. [2]</p>
<h2>Keď hyperkaliémia obmedzuje liečbu</h2>
<p>Pri blokáde renínovo-angiotenzínového systému sa niekedy dostávame do situácie, keď má pacient pre albuminúriu dobrý dôvod na pokračovanie liečby, ale kaliémia sa opakovane zvyšuje. Podľa KDIGO možno hyperkaliémiu často zvládnuť opatreniami na zníženie kaliémie pri zachovaní liečby. Ak napriek týmto opatreniam pretrváva nekontrolovaná hyperkaliémia, treba zvážiť zníženie dávky alebo vysadenie lieku. [2]</p>
<p>O účinku patiromeru v tejto situácii veľa napovie usporiadanie štúdie OPAL-HK. V úvodnej fáze dostávali patiromer pacienti s chronickou chorobou obličiek liečení inhibítormi renínovo-angiotenzínovo-aldosterónového systému s kaliémiou od 5,1 do menej ako 6,5 mmol/l. Priemerný pokles v analýze 237 pacientov dosiahol 1,01 mmol/l. Po štyroch týždňoch bolo v cieľovom rozmedzí 76 % pacientov. V tejto fáze chýbala paralelná skupina s placebom. [5]</p>
<p>Do randomizovanej časti mohli prejsť pacienti s pôvodnou kaliémiou aspoň 5,5 mmol/l, u ktorých sa pri liečbe znížila na 3,8 až menej ako 5,1 mmol/l. Z nich 55 pokračovalo v užívaní patiromeru a 52 prešlo na placebo. Do konca ôsmeho týždňa tejto fázy sa kaliémia aspoň 5,5 mmol/l znovu objavila u 15 % pacientov pri pokračovaní liečby a u 60 % po prechode na placebo. [5]</p>
<p>Rozdiel 45 percentuálnych bodov sa týka recidívy u vybraných pacientov, ktorí už na liečbu odpovedali. Hlavným ukazovateľom randomizovanej fázy bol rozdiel v mediáne zmeny kaliémie počas jej prvých štyroch týždňov. Ak pri citovaní štúdie vynecháme úvodný výber aj čas hodnotenia, vznikne dojem, že zo všetkých pacientov s novozistenou hyperkaliémiou bude mať rovnaký úžitok každý, komu predpíšeme patiromer. [5]</p>
<p>Najčastejšou nežiaducou udalosťou bola mierna až stredne závažná zápcha u 11 % pacientov. Hypokaliémiu zaznamenali u 3 %. Pri kontrole má preto zmysel vrátiť sa aj k vyprázdňovaniu a posúdiť, či sa kaliémia neposunula príliš nízko. Štúdia preukázala účinok na kaliémiu a jej opätovný vzostup. Veľkosť prípadného vplyvu na úmrtnosť alebo na čas do začatia dialýzy z nej neurčíme. [5]</p>
<h2>Čo znamená návrat hyperkaliémie po vysadení liečby</h2>
<p>Ak sa počas podávania patiromeru kaliémia upraví, môžu byť v hre dve odlišné vysvetlenia. Medzitým pominula prechodná príčina, napríklad sa upravila glykémia alebo acidóza. Alebo sklon k hyperkaliémii pretrváva a jej návratu bráni pokračujúce vylučovanie draslíka stolicou pri liečbe. Samotná hodnota v referenčnom rozmedzí tieto možnosti nerozlíši. [1, 2, 5]</p>
<p>Práve tu je užitočné porovnanie s placebom po predchádzajúcej úspešnej liečbe. Keby výskumníci sledovali iba pacientov, ktorí pokračovali v užívaní patiromeru, nevedeli by sme, u koľkých by sa kaliémia udržala aj bez neho. Po prechode na placebo sa hyperkaliémia vrátila u väčšiny, ale časť pacientov počas sledovania určenú hranicu znovu nedosiahla. Z výsledku celej skupiny sa nedá spoľahlivo určiť, do ktorej časti bude patriť konkrétny pacient. [5]</p>
<p>Rovnako dôležitá je definícia návratu hyperkaliémie. V štúdii OPAL-HK sa pri hodnotení recidívy uplatnila hranica aspoň 5,5 mmol/l. V prierezovej analýze stravy autori za hyperkaliémiu považovali hodnotu nad 5,0 mmol/l. Človek s rovnakým výsledkom tak mohol spĺňať definíciu v jednej práci a v druhej nie. Pri porovnávaní podielov treba poznať aj časový údaj. Jednorazový nález pri vyšetrení a výskyt aspoň jedného zvýšeného výsledku počas niekoľkých týždňov predstavujú rozdielne ukazovatele. [4, 5]</p>
<p>Pre následnú kontrolu je preto užitočný stručný záznam o okolnostiach poslednej epizódy. Ak sa súčasne upravila acidóza, vysadila náhrada soli a začal podávať patiromer, pokles kaliémie nemožno bez ďalšieho sledovania pripísať jedinému opatreniu. [2, 5]</p>
<p>V ambulantnom náleze by preto pri rozhodnutí pokračovať v dlhodobej liečbe malo byť jasné, ktorý liek sa vďaka úprave kaliémie podarilo zachovať, ako pacient liečbu znáša a kedy sa kaliémia znovu skontroluje. Pri ďalšom vysokom výsledku sa potom dá rozlíšiť, či sa vrátil pôvodný problém, pribudol nový zdroj draslíka alebo treba opäť začať pri odbere krvi. [1, 2, 5]</p>
<h2>Literatúra</h2>
<p><small><em>1. Lindner G, Burdmann EA, Clase CM, Hemmelgarn BR, Herzog CA, Małyszko J, Nagahama M, Pecoits-Filho R, Rafique Z, Rossignol P, Singer AJ. Acute hyperkalemia in the emergency department: a summary from a Kidney Disease: Improving Global Outcomes conference. Eur J Emerg Med. 2020;27(5):329-337. <a href="https://doi.org/10.1097/MEJ.0000000000000691" target="_blank" rel="noopener noreferrer">DOI 10.1097/MEJ.0000000000000691</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32852924/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.lww.com/10.1097/MEJ.0000000000000691" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>2. Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group. KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney Int. 2024;105(4S):S117-S314. <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://kdigo.org/wp-content/uploads/2024/03/KDIGO-2024-CKD-Guideline.pdf" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>3. Seimiya M, Yoshida T, Sawabe Y, Sogawa K, Umemura H, Matsushita K, Nomura F. Reducing the incidence of pseudohyperkalemia by avoiding making a fist during phlebotomy: a quality improvement report. Am J Kidney Dis. 2010;56(4):686-92. <a href="https://doi.org/10.1053/j.ajkd.2010.06.014" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2010.06.014</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/20801569/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638610010772" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>4. Ramos CI, González-Ortiz A, Espinosa-Cuevas A, Avesani CM, Carrero JJ, Cuppari L. Does dietary potassium intake associate with hyperkalemia in patients with chronic kidney disease? Nephrol Dial Transplant. 2021;36(11):2049-2057. <a href="https://doi.org/10.1093/ndt/gfaa232" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfaa232</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33247727/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/ndt/article/36/11/2049/6008673" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>5. Weir MR, Bakris GL, Bushinsky DA, Mayo MR, Garza D, Stasiv Y, Wittes J, Christ-Schmidt H, Berman L, Pitt B, OPAL-HK Investigators. Patiromer in patients with kidney disease and hyperkalemia receiving RAAS inhibitors. N Engl J Med. 2015;372(3):211-21. <a href="https://doi.org/10.1056/NEJMoa1410853" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa1410853</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/25415805/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa1410853" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>Podnet na spracovanie témy poskytol príspevok <a href="https://www.medscape.com/viewarticle/hyperkalemia-myths-false-readings-diet-and-potassium-binders-2026a1001azk" target="_blank" rel="noopener noreferrer">Hyperkalemia Myths: False Readings, Diet, and Potassium Binders</a>. Matthew F. Watto, Paul N. Williams. Medscape. 2026.</em></small></p>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_hyperkaliemia-od-odberu-po-patiromer_article',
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
