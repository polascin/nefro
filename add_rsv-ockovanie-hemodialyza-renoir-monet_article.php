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
    'title' => 'Očkovanie proti RSV pri hemodialýze. Čo vieme o protilátkach a čo o ochrane pred ochorením',
    'slug' => 'rsv-ockovanie-hemodialyza-renoir-monet',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'V skúšaní MONeT dostalo vakcínu proti respiračnému syncyciálnemu vírusu všetkých 31 hemodialyzovaných účastníkov. Aké závery možno vyvodiť z údajov o bezpečnosti a imunogenite?',
    'content' => <<<'HTML'
<p>V dialyzačnom stredisku má otázka o účinnosti očkovania proti respiračnému syncyciálnemu vírusu (RSV) celkom konkrétny význam. Bude medzi očkovanými menej pacientov so zápalom dolných dýchacích ciest? Koľkí sa vyhnú hospitalizácii? Analýza, ktorú uverejnili Venkatesh Nadar a spolupracovníci, prináša údaje o protilátkach a o nežiaducich udalostiach. Na otázku o hospitalizáciách pri hemodialýze z nej odpoveď nedostaneme. Všetkých 31 hemodialyzovaných účastníkov dostalo vakcínu. [1]</p>
<figure><img src="img/rsv-ockovanie-hemodialyza-renoir-monet.webp" alt="Ruka v rukavici drží injekčnú liekovku pred dialyzačnými kreslami." width="1600" height="1000" loading="lazy"></figure>
<h2>Ktorí pacienti sa dostali do analýzy</h2>
<p>Autori vybrali z dvoch multicentrických skúšaní tretej fázy účastníkov s chorobou obličiek a v skúšaní RENOIR aj kontrolnú skupinu. Skúmali bivalentnú podjednotkovú vakcínu s proteínom F vírusu v prefúznej konformácii (RSVpreF). Dávka obsahovala 120 µg antigénu. Bivalentnosť v tomto prípade znamená, že vakcína obsahuje antigény oboch podskupín vírusu, RSV-A aj RSV-B. Proti každej z nich sa neutralizačná aktivita séra vyšetrovala osobitne. [1, 2]</p>
<p>Do skúšania RENOIR vstupovali ľudia vo veku najmenej 60 rokov. Pre nefrologickú analýzu autori vybrali 534 účastníkov s chronickou chorobou obličiek v anamnéze a 150 kontrolných osôb. Už spôsob, akým určili príslušnosť k skupine, vymedzuje použiteľnosť výsledku. Údaj o chorobe obličiek v anamnéze nehovorí, akú mal pacient v čase očkovania glomerulovú filtráciu, aká bola jeho albuminúria ani ako dlho sa liečil pre chorobu obličiek. Abstrakt neposkytuje samostatné odhady pre jednotlivé štádiá choroby. [1]</p>
<p>Zo skúšania MONeT pochádzalo ďalších 52 účastníkov. V skupine so zvýšeným rizikom závažného priebehu infekcie bolo 21 dospelých vo veku od 18 do 59 rokov s rôznymi chorobami obličiek. Sedemnásti dostali vakcínu a štyria placebo. Zvyšných 31 patrilo v protokole do skupiny s poruchou imunity. Boli to dospelí so zlyhaním obličiek liečení hemodialýzou. Práve táto malá skupina sa najviac podobá pacientom, ktorých vídame v dialyzačnom stredisku. [1]</p>
<p>Rozdelenie má význam aj pri čítaní výsledkov. Štyria účastníci, ktorí dostali placebo, pochádzajú z inej skupiny skúšania MONeT. Ak by sme ich použili ako kontrolnú skupinu pre hemodialyzovaných, rozdiel medzi skupinami by zahŕňal aj odlišné podmienky zaradenia. Randomizácia v pôvodnom skúšaní sama osebe nezabezpečuje porovnateľnosť ľubovoľných dvoch podskupín vybraných dodatočne. [1, 3]</p>
<h2>Čo vyjadruje pomer titrov</h2>
<p>Mesiac po očkovaní porovnali autori geometrické priemery titrov neutralizačných protilátok u príjemcov vakcíny a placeba. V analýze účastníkov s chorobou obličiek zo skúšaní RENOIR a MONeT bol ich pomer 11,6 pre RSV-A a 11,0 pre RSV-B. Ide o porovnanie skupín v tom istom časovom bode. Z týchto čísel sa nedá určiť, koľkonásobne stúpol titer oproti východiskovej hodnote u jednotlivého pacienta. [1]</p>
<p>Pri interpretácii sa ľahko stratia dve podrobnosti. Po prvé, z geometrického priemeru nevyčítame rozloženie odpovedí. Skupina s pomerne vyrovnanou odpoveďou môže mať rovnaký priemer ako skupina, v ktorej časť ľudí odpovedala slabo a časť veľmi výrazne. Pre nefrológa by bolo užitočné vedieť, u koho ostali titre nízke a či to súviselo s dĺžkou dialyzačnej liečby. Uvedený pomer takú informáciu neobsahuje.</p>
<p>Po druhé, oba pomery sa vzťahujú na širšiu populáciu s chorobou obličiek. Ak by sme hodnotu 11,6 uviedli ako výsledok porovnania očkovaných a neočkovaných pacientov na hemodialýze, pripísali by sme štúdii porovnanie, ktoré sa v tejto skupine vôbec neuskutočnilo. Rovnako nemožno pomer titrov prepočítať na percento odvrátených infekcií. Na taký prepočet by sme potrebovali poznať vzťah medzi konkrétnym titrom a pravdepodobnosťou ochorenia v sledovanej populácii. [1]</p>
<h2>Závažné nežiaduce udalosti a ich príčina</h2>
<p>V skúšaní RENOIR hlásilo do jedného mesiaca po očkovaní aspoň jednu nežiaducu udalosť 10,8 % účastníkov s chronickou chorobou obličiek a 12,2 % kontrolných osôb. Udalosti, ktoré skúšajúci posúdili ako súvisiace s vakcínou, zaznamenali u 2,6 % účastníkov s chorobou obličiek a u nikoho v kontrolnej skupine. Bezprostredné nežiaduce udalosti nezaznamenali. [1]</p>
<p>Pri dlhšom sledovaní sa poradie skupín zmenilo. Do šiestich mesiacov zaznamenali závažné nežiaduce udalosti u 6,0 % účastníkov s chronickou chorobou obličiek a u 1,4 % kontrolných osôb. V skupine s chorobou obličiek jeden človek zomrel. Tieto percentá porovnávajú skupiny podľa prítomnosti choroby obličiek. Nemožno ich čítať ako výskyt po vakcíne oproti výskytu po placebe. Ani príčinu úmrtia nemožno určiť z časovej súvislosti. [1]</p>
<p>U hemodialyzovaných účastníkov MONeT uvádzajú autori pri všetkých nežiaducich udalostiach 16,1 % a pri závažných udalostiach 22,6 %. Register MONeT uvádza pre podštúdiu B rozdielne obdobia sledovania. Bežné hlásenie nežiaducich udalostí zahŕňalo obdobie od prvej dávky do mesiaca po druhej dávke, približne dva mesiace. Závažné udalosti sa sledovali až šesť mesiacov po druhej dávke, teda približne sedem mesiacov od prvej. V dlhšom období tak mohli pribudnúť pacienti s udalosťou, ktorí v kratšom období žiadnu nehlásili. Abstrakt pri samotnej dialyzovanej podskupine presné časové okná neopakuje. Tieto percentá preto nemožno použiť na výpočet podielu závažných udalostí zo všetkých hlásení. [1, 5]</p>
<p>Závažnosť udalosti a jej príčinná súvislosť s vakcínou sú dve samostatné hodnotenia. Na posúdenie príčiny by pomohol opis udalostí, ich časový odstup od očkovania, posúdenie skúšajúcim a porovnanie s výskytom u podobných pacientov bez očkovania. Vyššia chorobnosť dialyzovaných je možným vysvetlením časti pozorovaní. Bez vhodnej kontrolnej skupiny jej však nemožno pripísať konkrétne prípady. [1]</p>
<h2>Akú ochranu preukázalo pôvodné skúšanie</h2>
<p>V pôvodnej priebežnej analýze RENOIR dostalo vakcínu 17 215 ľudí a placebo 17 069. Ochorenie dolných dýchacích ciest vyvolané RSV s najmenej dvoma príznakmi alebo klinickými znakmi sa vyskytlo u 11 očkovaných a 33 príjemcov placeba. Incidencia dosiahla 1,19 oproti 3,58 prípadu na 1 000 osoborokov. Odhad účinnosti vakcíny bol 66,7 % a autori uviedli 96,66 % interval spoľahlivosti od 28,8 do 85,8 %. [2]</p>
<p>Tento výsledok má priamy klinický význam pre skúmanú populáciu starších dospelých. Už samotná definícia prípadu však ukazuje, prečo ho nemožno uvádzať ako odhad ochrany pred hospitalizáciou. Pacient mohol spĺňať kritériá ochorenia dolných dýchacích ciest aj pri ambulantnej liečbe. Navyše pri prenose výsledku na hemodialýzu by sme museli predpokladať, že relatívna účinnosť ostáva zachovaná aj pri zlyhaní obličiek. Analýza Nadara a spolupracovníkov tento predpoklad priamo netestovala. [1, 2]</p>
<p>Aj v pôvodnej práci o rizikových dospelých mladších ako 60 rokov v skúšaní MONeT mala imunogenita presne vymedzenú úlohu. Výskumníci porovnávali imunitnú odpoveď mladších účastníkov s odpoveďou starších dospelých, u ktorých už bola preukázaná klinická účinnosť. Pre oba vírusové podtypy splnili vopred určené kritériá porovnateľnosti. Takýto postup poskytuje nepriamy podklad na odhad ochrany. Jeho výpovedná hodnota závisí od podobnosti porovnávaných populácií a od toho, ako dobre vybraný imunologický ukazovateľ vystihuje ochranu pred ochorením. [3]</p>
<h2>Kedy sa odobrala krv</h2>
<p>Význam času odberu ilustruje samostatná observačná práca s inou vakcínou proti RSV, Arexvy. Výskumníci sledovali 20 pacientov na hemodialýze a 15 vekovo a pohlavne porovnateľných osôb s normálnou funkciou obličiek. U kontrolných osôb stúpala koncentrácia špecifických protilátok triedy G už po dvoch týždňoch. U dialyzovaných sa významne zvýšila v ôsmom týždni a najvyššiu hodnotu zaznamenali v šestnástom týždni. [4]</p>
<p>Ak by sa sledovanie v tejto práci skončilo po mesiaci, neskorší vzostup by výskumníci nezachytili. Z toho nevyplýva, že rovnaký časový priebeh treba očakávať aj po RSVpreF. Líšila sa vakcína aj laboratórna metóda. Stanovenie množstva viažucich sa protilátok a skúška schopnosti séra neutralizovať vírus poskytujú odlišné informácie. Výsledky preto nemožno použiť ani na vzájomné poradie oboch vakcín. [1, 4]</p>
<h2>Čo možno povedať pri rozhovore o očkovaní</h2>
<p>Autori hodnotia imunitnú odpoveď a bezpečnostný profil RSVpreF pri chorobách obličiek priaznivo. Najpevnejšiu oporu má záver o tvorbe neutralizačných protilátok v širšej skupine. Pri hemodialýze je dôležitý už samotný fakt, že výskumníci zaradili aj týchto pacientov a osobitne uviedli ich bezpečnostné údaje. Malý počet očkovaných však výrazne obmedzuje možnosť zachytiť zriedkavé komplikácie. Chýba aj priame porovnanie klinického priebehu infekcie. [1]</p>
<p>Pre rozhodovanie v stredisku by najviac pomohlo sledovanie laboratórne potvrdených infekcií dolných dýchacích ciest, prijatí do nemocnice a úmrtí počas celej sezóny. Pri porovnávaní očkovaných s neočkovanými by bolo potrebné zohľadniť vek, pridružené choroby, trvanie dialyzačnej liečby aj skutočný čas, počas ktorého bol pacient po očkovaní vystavený cirkulujúcemu vírusu. Dovtedy je presnejšie hovoriť o preukázanej imunogenite pri chorobách obličiek a otvorene priznať, že veľkosť klinického prínosu pre hemodialyzovaného pacienta z tejto analýzy nepoznáme.</p>
<h2>Literatúra</h2>
<p><small><em>1. Venkatesh Nadar, Jose Cardona, Daniel P Eiras, William J Towner, Farah Rahman, Tarek Mikati, John Woodside, Zaynah Majid-Mahomed, Maria Maddalena Lino, Elliot DeHaan, Michael Patton, Kumar Ilangovan, Elena V Kalinina, David Cooper, David Radley, Kena A Swanson, Annaliesa S Anderson, Alejandra C Gurtman, Iona Munjal. Safety and Immunogenicity of the Bivalent RSV Prefusion Subunit Vaccine in Adults with Kidney Diseases. Journal of the American Society of Nephrology. Online 11. 12. 2026. <a href="https://doi.org/10.1681/ASN.0000001335" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.0000001335</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43171142/" target="_blank" rel="noopener noreferrer">PubMed 43171142</a> · <a href="https://www.ovid.com/10.1681/ASN.0000001335" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>2. Edward E Walsh, Gonzalo Pérez Marc, Agnieszka M Zareba, Ann R Falsey, Qin Jiang, Michael Patton, Fernando P Polack, Conrado Llapur, Pablo A Doreski, Kumar Ilangovan, Mika Rämet, Yasushi Fukushima, Nazreen Hussen, Louis J Bont, Jose Cardona, Elliot DeHaan, Giselle Castillo Villa, Marinela Ingilizova, Daniel Eiras, Tarek Mikati, Rupal N Shah, Katherine Schneider, David Cooper, Kenneth Koury, Maria-Maddalena Lino, Annaliesa S Anderson, Kathrin U Jansen, Kena A Swanson, Alejandra Gurtman, William C Gruber, Beate Schmoele-Thoma, RENOIR Clinical Trial Group. Efficacy and Safety of a Bivalent RSV Prefusion F Vaccine in Older Adults. The New England journal of medicine. 2023;388(16):1465-1477. <a href="https://doi.org/10.1056/NEJMoa2213836" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2213836</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37018468/" target="_blank" rel="noopener noreferrer">PubMed 37018468</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2213836" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>3. Matthew Davis, William Towner, Elliot DeHaan, Qin Jiang, Wen Li, Farah Rahman, Michael Patton, Hayley Wyper, Maria Maddalena Lino, Uzma N Sarwar, Zaynah Majid-Mahomed, Saumil Mehta, William Howitt, Kevin Cannon, Elena Kalinina, David Cooper, Kena A Swanson, Annaliesa S Anderson, Alejandra Gurtman, Iona Munjal, MONeT Study Team. Bivalent RSVpreF Vaccine in Adults 18 to &lt;60 Years Old With High-Risk Conditions. Clinical infectious diseases. 2025;80(4):911-920. <a href="https://doi.org/10.1093/cid/ciae550" target="_blank" rel="noopener noreferrer">DOI 10.1093/cid/ciae550</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39523547/" target="_blank" rel="noopener noreferrer">PubMed 39523547</a> · <a href="https://academic.oup.com/cid/article/80/4/911/7889109" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>4. Moritz Anft, Krystallenia Paniskaki, Daniel Franz, Sarah Skrzypczyk, Sviatlana Kaliszczyk, Eva Kohut, Julia Kurek, Kamil Rosiewicz, Michael Schmueck-Henneresse, Ulrik Stervbo, Timm H Westhoff, Klaus Kisters, Markus Cziborra, Nina Babel. Respiratory syncytial virus vaccination induces delayed but robust humoral and cellular immunity in patients receiving hemodialysis. Kidney international. 2026;110(3):704-713. <a href="https://doi.org/10.1016/j.kint.2026.04.038" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2026.04.038</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42302931/" target="_blank" rel="noopener noreferrer">PubMed 42302931</a> · <a href="https://www.sciencedirect.com/science/article/pii/S0085253826004734" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>5. Pfizer. MONeT. <a href="https://clinicaltrials.gov/study/NCT05842967" target="_blank" rel="noopener noreferrer">ClinicalTrials.gov, NCT05842967</a>. Register klinického skúšania, podštúdia B.</em></small></p>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'rsv-ockovanie-hemodialyza-renoir-monet',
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
