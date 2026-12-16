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
    'title' => 'Polyfarmácia a depreskripcia u starších pacientov s chronickou chorobou obličiek',
    'slug' => 'polyfarmacia-depreskripcia-starsi-pacienti-ckd',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'V štúdii EQUAL malo 43 % starších pacientov s pokročilou chronickou chorobou obličiek predpísaných aspoň desať liekov. Ako rozlíšiť nevhodnú dávku, zbytočný liek a chýbajúcu liečbu po prepustení z nemocnice?',
    'content' => <<<'HTML'
<p>Predstavme si pacienta, ktorý príde na prvú nefrologickú kontrolu po hospitalizácii pre hnačky, hypotenziu a akútne poškodenie obličiek. V prepúšťacej správe chýba liek, ktorý roky užíval pre hypertenziu a albuminúriu. Doma ho však má naďalej v dávkovači. Naopak, liek proti neuropatickej bolesti, ktorý je v správe uvedený v pôvodnej dávke, užíva už len večer. Po rannej dávke sa mu pri chôdzi podlamovali kolená.</p>
<p>Ak do ambulantného nálezu prepíšeme liečbu z prepúšťacej správy, nedozvieme sa ani to, že pacient užíva antihypertenzívum, ani to, prečo si sám znížil dávku analgetika. Pritom práve od týchto dvoch údajov sa bude odvíjať ďalší postup. Pri prvom lieku potrebujeme zistiť dôvod a plánované trvanie prestávky v liečbe. Pri druhom nás zaujíma, či sa po zhoršení funkcie obličiek nezmenila znášanlivosť dovtedy vyhovujúcej dávky. [3, 5]</p>
<figure><img src="img/polyfarmacia-depreskripcia-starsi-pacienti-ckd.webp" width="1600" height="1000" alt="Starší pacient drží otvorený týždenný dávkovač liekov. Lekár ukazuje na jednu z priehradiek." loading="lazy"></figure>
<h2>Koľko liekov užívajú pacienti s pokročilou chorobou obličiek</h2>
<p>Samantha Haywardová a spolupracovníci vyhodnotili vstupné údaje 1 317 účastníkov medzinárodnej prospektívnej štúdie European Quality (EQUAL) z piatich európskych krajín. Všetci mali aspoň 65 rokov a pokročilú chronickú chorobu obličiek. Za polyfarmáciu považovali autori užívanie najmenej piatich liekov, za hyperpolyfarmáciu najmenej desiatich. Prvú hranicu dosiahlo 91 % účastníkov, druhú 43 %. Najčastejšie lekári predpisovali lieky na srdcovocievne ochorenia. [1]</p>
<p>V ambulancii, do ktorej by prichádzali pacienti podobní účastníkom EQUAL, by sme podľa kritéria piatich liekov museli podrobne preveriť liečbu takmer každému. Ak sa máme rozhodnúť, komu sa venovať prednostne, viac nám môže pomôcť údaj o nedávnom páde, novej zmätenosti, zmene funkcie obličiek alebo o prepustení z nemocnice. Ide o praktickú úvahu pri organizácii ambulancie. V štúdii EQUAL takýto spôsob výberu pacientov netestovali. [1, 5, 8]</p>
<p>Medzi krajinami sa počet predpísaných liekov líšil. Autori pripúšťajú, že rozdiely môžu súvisieť aj s tým, že lekári nemajú jednotný názor na vhodnosť niektorých liečebných postupov. Zo vstupných údajov však nevieme určiť, v ktorej krajine bola liečba primeranejšia. Pri menšom počte predpisov môže rovnako dobre chýbať liek, z ktorého by mal pacient úžitok. [1, 2]</p>
<h2>Ktorý liek v zozname chýba</h2>
<p>Krystina Parkerová a spolupracovníci randomizovali 180 pacientov s pokročilou chronickou chorobou obličiek. Priemerný vek bol 77 rokov. V oboch skupinách skontrolovali liečbu. V intervenčnej skupine dostal nefrológ aj odporúčanie, ako liečbu upraviť. Tento detail je dôležitý, keď hodnotíme, čo sa vlastne podarilo dosiahnuť. [2]</p>
<p>Kritériá STOPP (Screening Tool of Older Persons’ Prescriptions) upozorňujú na potenciálne nevhodné predpisovanie. Kritériá START (Screening Tool to Alert Doctors to the Right Treatment) upozorňujú na možnosť, že pacientovi chýba indikovaná liečba. V intervenčnej skupine zistili potenciálne nevhodné predpisovanie u 54 % pacientov a možné opomenutie liečby u 50 %. Obe situácie môžu nastať u toho istého človeka. [2]</p>
<p><strong>V skupine, v ktorej nefrológ dostal odporúčanie, sa menej často zistilo možné opomenutie indikovaného lieku.</strong> Pomer šancí bol 0,42 (95 % interval spoľahlivosti 0,19 až 0,92, p = 0,032). Pri potenciálne nevhodných predpisoch sa štatisticky významný rozdiel nepreukázal. Za šesť mesiacov sa skupiny významne nelíšili ani v zmene dodržiavania liečby či kvality života súvisiacej so zdravím. [2]</p>
<p>Pri hodnotení práce ambulancie len podľa počtu vysadených liekov by nám tak unikol práve výsledok, v ktorom sa skupiny líšili. Aj doplnenie lieku môže byť dôsledkom dôkladnej revízie. Pri každom upozornení na chýbajúcu liečbu si však najprv treba overiť, či pacient liek v minulosti netoleroval, či sa medzitým nezmenila indikácia a či sa s lekárom už predtým nedohodli na jeho vysadení. [2, 8]</p>
<h2>Keď sa dávka nezmenila, ale pacient áno</h2>
<p>U staršieho človeka, ktorý počas dlhej hospitalizácie schudol a stratil časť svalovej hmoty, môže byť pokles koncentrácie kreatinínu v sére sčasti dôsledkom jeho nižšej tvorby. Ak sa kreatinín vrátil na pôvodnú hodnotu, ešte to nemusí znamenať, že sa v rovnakom rozsahu obnovila aj glomerulová filtrácia. Dôsledok sa môže prejaviť už pri návrate k dávkam, ktoré pacient užíval pred prijatím do nemocnice. [5]</p>
<p>Podľa odporúčaní iniciatívy Kidney Disease: Improving Global Outcomes (KDIGO) z roku 2024 na úpravu dávky väčšiny liekov postačuje odhad glomerulovej filtrácie (eGFR) z kreatinínu. Pri výraznom úbytku svalovej hmoty a pri rozhodovaní, ktoré si vyžaduje väčšiu presnosť, prichádza do úvahy odhad z kreatinínu a cystatínu C, prípadne meranie glomerulovej filtrácie. Počas rýchlej zmeny funkcie obličiek treba pri úprave dávky zohľadniť aj to, že koncentrácie filtračných markerov ešte nie sú ustálené. [5]</p>
<p>Pri kontrole dávkovania záleží aj na jednotkách. Laboratórium obvykle uvádza eGFR prepočítanú na telesný povrch 1,73 m². Pri veľmi malej alebo veľkej telesnej hmotnosti môže byť pre dávkovanie vhodnejšia hodnota v ml/min bez prepočtu na štandardný telesný povrch. Vždy treba skontrolovať, z akého ukazovateľa funkcie obličiek vychádza dávkovanie konkrétneho lieku. Samotným odstránením prepočtu na telesný povrch nezískame klírens kreatinínu. [5]</p>
<h2>Gabapentín a pregabalín po zmene funkcie obličiek</h2>
<p>Flory T. Muanda a spolupracovníci sledovali v kanadskom Ontáriu 74 084 starších ľudí, ktorým prvý raz predpísali gabapentín alebo pregabalín. Medián veku bol 79 rokov. Do kohorty zaradili pacientov s eGFR pod 60 ml/min/1,73 m², ktorí neboli liečení dialýzou. Za vyššiu začiatočnú dávku považovali viac ako 300 mg gabapentínu alebo viac ako 75 mg pregabalínu denne. <strong>Tieto hranice vymedzovali porovnávané skupiny v štúdii. Nemožno ich použiť ako univerzálne bezpečné dávky.</strong> [3]</p>
<p>Autori počas 30 dní sledovali, či pacient potreboval nemocničné ošetrenie pre encefalopatiu, pád alebo zlomeninu, prípadne hospitalizáciu pre útlm dýchania. Po štatistickom vážení bol výskyt tohto kombinovaného ukazovateľa pri vyššej začiatočnej dávke 1,9 % a pri nižšej 1,5 %. Vážený rozdiel rizík bol 0,40 percentuálneho bodu (95 % interval spoľahlivosti 0,21 až 0,60). [3]</p>
<p>Rozdiel sa týka všetkých uvedených príhod spolu. Nevieme z neho vyčítať, o koľko sa zvýšilo riziko samotného pádu. Dávku navyše neurčovala randomizácia. Aj po štatistickej úprave mohli medzi skupinami zostať rozdiely, ktoré ovplyvnili výsledok. Štúdia sa týkala začatia liečby. U pacienta z úvodu, ktorý užíval liek už pred hospitalizáciou, by sme preto príčinnú súvislosť medzi dávkou a neistotou pri chôdzi ešte len preverovali. [3]</p>
<h2>Máme pri nízkej filtrácii vysadiť inhibítor renínovo-angiotenzínového systému?</h2>
<p>Inú otázku si položili autori otvoreného randomizovaného skúšania STOP-ACEi. Zaradili 411 pacientov s progresívnou chronickou chorobou obličiek a eGFR pod 30 ml/min/1,73 m². Skúmali, či vysadenie inhibítora renínovo-angiotenzínového systému povedie po troch rokoch k lepšej funkcii obličiek ako pokračovanie v liečbe. Účasť v skúšaní nebola obmedzená na starších ľudí. [4]</p>
<p>Po troch rokoch bola upravená priemerná eGFR v skupine po vysadení liečby 12,6 ml/min/1,73 m² a pri pokračovaní v liečbe 13,3 ml/min/1,73 m². Rozdiel bol mínus 0,7 ml/min/1,73 m² (95 % interval spoľahlivosti od mínus 2,5 do 1,0, p = 0,42). Predpoklad, že rutinným vysadením tejto liečby pri pokročilej chorobe obličiek dlhodobo zlepšíme glomerulovú filtráciu, sa nepotvrdil. [4]</p>
<p>KDIGO odporúča pokračovať v liečbe inhibítorom angiotenzín konvertujúceho enzýmu alebo blokátorom receptora angiotenzínu II aj pri poklese eGFR pod 30 ml/min/1,73 m². Dôvodom na zváženie nižšej dávky alebo vysadenia je napríklad symptomatická hypotenzia alebo hyperkaliémia, ktorú sa napriek liečbe nedarí zvládnuť. [5]</p>
<p>Vráťme sa k pacientovi po hnačkách. Počas hypovolémie a hypotenzie mohol mať ošetrujúci lekár dobrý dôvod liečbu prerušiť. Zápis „vysadené“ však pri prepustení nestačí. Pacient aj ambulantný lekár potrebujú vedieť, či dôvod na prerušenie liečby ešte trvá, kto skontroluje krvný tlak, kaliémiu a funkciu obličiek a kto rozhodne o obnovení liečby. Ak pacient medzitým liek doma užíva, treba najskôr zhodnotiť jeho aktuálny stav pri skutočne užívanej dávke. [5]</p>
<h2>Čo sa zmení po začatí hemodialýzy</h2>
<p>Pri prechode na dialyzačnú liečbu pribúda k zoznamu domácich liekov liečba podávaná v stredisku. Ak pacient udáva závraty, pre posúdenie súvislosti s antihypertenzívom má význam aj čas jeho užitia vo vzťahu k dialýze. Ťažkosti pri vstávaní z dialyzačného kresla a opakované závraty doma počas dní bez dialýzy si zaslúžia osobitný rozbor. Samotný zoznam ranných a večerných dávok nám takýto časový údaj neposkytne. [5, 8]</p>
<p>Amani Zidanová a spolupracovníci zaradili do pilotného randomizovaného skúšania depreskripcie 54 dospelých na pravidelnej hemodialýze. Skúšali, či sa dá v praxi uskutočniť program, v ktorom liečbu spoločne posudzovali odborníci viacerých profesií. Sledovali predovšetkým uskutočniteľnosť a bezpečnosť postupu. Najčastejšie upravovali liečbu inhibítormi protónovej pumpy a antihypertenzívami. [6]</p>
<p>Po šiestich mesiacoch bolo v intervenčnej skupine menej potenciálne nevhodných liekov. Vo vývoji počtu užívaných tabliet, záťaže spojenej s liečbou, dodržiavania liečby ani kvality života sa medzi skupinami štatisticky významný rozdiel nepreukázal. Šesť plánov depreskripcie prestali realizovať pre návrat príznakov alebo na želanie pacienta. V malej pilotnej štúdii, ktorá sa nezamerala výlučne na seniorov, nemožno spoľahlivo posúdiť riziko zriedkavých komplikácií u krehkých seniorov. [6]</p>
<h2>Podľa čoho spoznáme, že zmena pacientovi pomohla</h2>
<p>V systematickom prehľade Cochrane o revízii liečby počas hospitalizácie sa pri hodnotení opakovaných prijatí do nemocnice dali spojiť údaje zo 17 skúšaní s 9 561 účastníkmi. Relatívne riziko opätovnej hospitalizácie bolo 0,93 (95 % interval spoľahlivosti 0,89 až 0,98). Autori hodnotili istotu dôkazov ako strednú. Pri úmrtnosti bola istota dôkazov nízka a vplyv na kvalitu života zostal veľmi neistý. Skúšania zahŕňali prevažne starších ľudí užívajúcich viacero liekov. Výsledok sa vzťahuje na revíziu liečby ako celok a nemožno ho pripísať vysadeniu konkrétneho lieku u pacienta s chorobou obličiek. [7]</p>
<p>Depreskripcia znamená plánované zníženie dávky alebo vysadenie lieku po prehodnotení jeho prínosu a rizika. Oplatí sa ešte pred zmenou dohodnúť s pacientom, podľa čoho bude posudzovať jej výsledok. Pri liečbe neuropatickej bolesti môže byť preňho dôležité, aby ráno bezpečne prešiel do kúpeľne a aby ho v noci opäť nebudila bolesť. Ak sa na kontrole opýtame len na závraty, zistíme iba polovicu toho, čo sme potrebovali vedieť. [8]</p>
<p>Keď to naliehavosť stavu dovolí, postupné zmeny uľahčia posúdenie, po ktorej úprave ťažkosti ustúpili alebo sa vrátili. Pri liekoch, pri ktorých hrozia príznaky z vysadenia, treba vopred dohodnúť aj spôsob postupného znižovania dávky. Do správy patrí dôvod zmeny, ďalšie dávkovanie, termín kontroly, meno lekára alebo pracovisko, ktoré ju zabezpečí, a postup pri návrate ťažkostí. Aktuálny rozpis má dostať aj človek, ktorý pacientovi s jeho súhlasom pripravuje lieky. [5, 8]</p>
<p>U pacienta z úvodu sa revízia liečby skončí až vtedy, keď bude vedieť, čo si má večer vložiť do dávkovača, ktoré príznaky má sledovať a komu sa má ozvať, ak sa bolesť vráti. Počet položiek v ambulantnom náleze pritom môže zostať rovnaký.</p>
<h2>Zdroje</h2>
<p><small><em>1. Samantha Hayward, Barnaby Hole, Rachel Denholm, Polly Duncan, James E Morris, Simon D S Fraser, Rupert A Payne, Paul Roderick, Nicholas C Chesnaye, Christoph Wanner, Christiane Drechsler, Maurizio Postorino, Gaetana Porto, Maciej Szymczak, Marie Evans, Friedo W Dekker, Kitty J Jager, Fergus J Caskey, EQUAL Study investigators. International prescribing patterns and polypharmacy in older people with advanced chronic kidney disease: results from the European Quality study. Nephrology Dialysis Transplantation. 2021;36(3):503-511. <a href="https://doi.org/10.1093/ndt/gfaa064" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfaa064</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32543669/" target="_blank" rel="noopener noreferrer">PubMed 32543669</a> · <a href="https://academic.oup.com/ndt/article/36/3/503/5858096" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>2. Krystina Parker, Ingrid Bull-Engelstad, Jūratė Šaltytė Benth, Willy Aasebø, Nanna von der Lippe, Morten Reier-Nilsen, Ingrid Os, Knut Stavem. Effectiveness of using STOPP/START criteria to identify potentially inappropriate medication in people aged ≥ 65 years with chronic kidney disease: a randomized clinical trial. European Journal of Clinical Pharmacology. 2019;75(11):1503-1511. <a href="https://doi.org/10.1007/s00228-019-02727-9" target="_blank" rel="noopener noreferrer">DOI 10.1007/s00228-019-02727-9</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31359099/" target="_blank" rel="noopener noreferrer">PubMed 31359099</a> · <a href="https://link.springer.com/article/10.1007/s00228-019-02727-9" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>3. Flory T Muanda, Matthew A Weir, Fatemeh Ahmadi, Jessica M Sontrop, Andrea Cowan, Jamie L Fleet, Peter G Blake, Amit X Garg. Higher-Dose Gabapentinoids and the Risk of Adverse Events in Older Adults With CKD: A Population-Based Cohort Study. American Journal of Kidney Diseases. 2022;80(1):98-107.e1. <a href="https://doi.org/10.1053/j.ajkd.2021.11.007" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2021.11.007</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34979160/" target="_blank" rel="noopener noreferrer">PubMed 34979160</a> · <a href="https://www.sciencedirect.com/science/article/pii/S0272638621010489" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>4. Sunil Bhandari, Samir Mehta, Arif Khwaja, John G F Cleland, Natalie Ives, Elizabeth Brettell, Marie Chadburn, Paul Cockwell, STOP ACEi Trial Investigators. Renin-Angiotensin System Inhibition in Advanced Chronic Kidney Disease. New England Journal of Medicine. 2022;387(22):2021-2032. <a href="https://doi.org/10.1056/NEJMoa2210639" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2210639</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36326117/" target="_blank" rel="noopener noreferrer">PubMed 36326117</a> · <a href="https://www.nejm.org/doi/full/10.1056/NEJMoa2210639" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>5. Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group. KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney International. 2024;105(4S):S117-S314. <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed 38490803</a> · <a href="https://www.kidney-international.org/article/S0085-2538(23)00766-4/fulltext" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://kdigo.org/wp-content/uploads/2024/03/KDIGO-2024-CKD-Guideline.pdf" target="_blank" rel="noopener noreferrer">Odporúčania KDIGO</a></em></small></p>
<p><small><em>6. Amani Zidan, Abdullah Hamad, Rania Ibrahim, Safeya Habib, Mohamed Alesnawi, Hassan Al-Malki, Mohamad Alkadi, Fatema Babiker, Muhammad Abdul Hadi, Daoud Al-Badriyeh, Ahmed Awaisu. Multidisciplinary Team Delivered Deprescribing Intervention for Patients Receiving Maintenance Hemodialysis: A Pilot Randomized Controlled Trial. Clinical Therapeutics. 2026;48(5):399-406. <a href="https://doi.org/10.1016/j.clinthera.2026.03.003" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.clinthera.2026.03.003</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41916794/" target="_blank" rel="noopener noreferrer">PubMed 41916794</a> · <a href="https://www.sciencedirect.com/science/article/pii/S0149291826000652" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>7. Cille Bülow, Stine Søndersted Clausen, Andreas Lundh, Mikkel Christensen. Medication review in hospitalised patients to reduce morbidity and mortality. Cochrane Database of Systematic Reviews. 2023;1(1):CD008986. <a href="https://doi.org/10.1002/14651858.CD008986.pub4" target="_blank" rel="noopener noreferrer">DOI 10.1002/14651858.CD008986.pub4</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36688482/" target="_blank" rel="noopener noreferrer">PubMed 36688482</a> · <a href="https://www.cochranelibrary.com/cdsr/doi/10.1002/14651858.CD008986.pub4/full" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC9869657/" target="_blank" rel="noopener noreferrer">Plný text</a></em></small></p>
<p><small><em>8. Dinushika Mohottige, Harold J Manley, Rasheeda K Hall. Less is More: Deprescribing Medications in Older Adults with Kidney Disease: A Review. Kidney360. 2021;2(9):1510-1522. <a href="https://doi.org/10.34067/KID.0001942021" target="_blank" rel="noopener noreferrer">DOI 10.34067/KID.0001942021</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35373095/" target="_blank" rel="noopener noreferrer">PubMed 35373095</a> · <a href="https://www.ovid.com/10.34067/KID.0001942021" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8786141/" target="_blank" rel="noopener noreferrer">Plný text</a></em></small></p>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'polyfarmacia-depreskripcia-starsi-pacienti-ckd',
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
