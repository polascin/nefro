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
    'title' => 'Presnosť senzorov FreeStyle Libre 3 a Dexcom G7 počas hemodialýzy',
    'slug' => 'presnost-senzorov-glukozy-pocas-hemodialyzy',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Senzory FreeStyle Libre 3 a Dexcom G7 sa pri hemodialýze líšili aj smerom odchýlky od laboratórnej glykémie. Väčšina dvojíc meraní pritom patrila do klinicky prijateľných pásiem.',
    'content' => <<<'HTML'
<p>Na displeji vidíme koncentráciu glukózy a šípku smerujúcu nadol. Pre lekára pri dialyzačnom kresle sú to dve informácie. Prvá má pomôcť posúdiť, aká je glykémia práve teraz. Druhá upozorňuje, kam sa pravdepodobne vyvíja. Užitočnosť priebežného záznamu preto môže byť veľká aj vtedy, keď sa na jednotlivú hodnotu zo senzora nedá pri rozhodovaní o liečbe úplne spoľahnúť.</p>
<p>V priamom porovnaní systémov FreeStyle Libre 3 a Dexcom G7 u pacientov s diabetom 2. typu na udržiavacej hemodialýze sa priemerné absolútne relatívne odchýlky od domácich meraní glukomerom podobali. Počas hemodialýzy pri porovnaní s laboratórnym stanovením boli väčšie. Priemerná odchýlka mala navyše pri každom senzore opačné znamienko. [1]</p>
<figure><img src="img/presnost-senzorov-glukozy-pocas-hemodialyzy.webp" width="1600" height="1000" alt="Senzor na kontinuálne meranie glukózy na ramene pacienta v dialyzačnom stredisku." loading="lazy"></figure>
<h2>K čomu sa vzťahuje údaj o presnosti</h2>
<p>Pri kontinuálnom monitorovaní glukózy senzor meria glukózu v intersticiálnej tekutine. Pri domácom meraní sa používa kapilárna krv. V dialyzačnom stredisku možno odobrať krv aj na laboratórne stanovenie. Pri hodnotení zhody preto treba vedieť, ktoré dve merania vytvorili porovnávanú dvojicu, ako boli časovo zosúladené a v akom rozsahu sa hodnoty pohybovali. [1, 2]</p>
<p>Elena Gamarra a spolupracovníci prospektívne sledovali 18 pacientov, každého počas jedného mesiaca. Doma porovnávali oba senzory s kapilárnou glykémiou meranou glukomerom. Počas hemodialýzy použili laboratórne stanovenie glukózy v arterializovanej venóznej krvi. V domácom prostredí získali 1 328 dvojíc meraní pre Libre 3 a 1 069 pre G7. Počas dialýzy mali k dispozícii 1 138 dvojíc pre Libre 3 a 818 pre G7. [1]</p>
<p>Rozsah údajov o jednotlivých meraniach je teda podstatne väčší ako počet pacientov. Ďalšie meranie u toho istého človeka spresňuje opis priebehu jeho glykémie, ale nepridáva ďalšieho nezávislého pacienta. Z rôzneho počtu dvojíc navyše vidno, že pre oba senzory nebol k dispozícii úplne rovnaký súbor pozorovaní. [1]</p>
<h2>Čo sa stratí po odstránení znamienka</h2>
<p>Priemerná absolútna relatívna odchýlka (mean absolute relative difference, MARD) vyjadruje priemernú veľkosť rozdielu medzi údajom zo senzora a referenčnou hodnotou v pomere k referenčnej hodnote. Pred spriemerovaním sa berie absolútna hodnota každého rozdielu. Podhodnotenie a nadhodnotenie sa teda navzájom nevyrušia. Z výsledku už však nevieme určiť, ktorým smerom sa senzor odchyľoval.</p>
<p>Pri porovnaní s glukomerom dosiahla MARD pri senzore FreeStyle Libre 3 hodnotu 14,0 % a pri senzore Dexcom G7 hodnotu 14,4 %. Pri porovnaní s laboratórnou glykémiou počas dialýzy dosiahla pri senzore Libre 3 hodnotu 15,8 % a pri senzore G7 hodnotu 20,3 %. Podiel dvojíc s odchýlkou najviac 20 % na ktorúkoľvek stranu klesol pri Libre 3 zo 77,1 % na 67,4 % a pri G7 zo 78,6 % na 60,1 %. [1]</p>
<p>Zmenili sa súčasne prostredie aj referenčná metóda. Ak by sme celý rozdiel medzi domácim a dialyzačným meraním pripísali hemodialýze, predpokladali by sme, že glukomer a laboratórne stanovenie sa správajú rovnako a že aj priebeh glykémie bol v oboch situáciách porovnateľný. Na oddelenie týchto vplyvov by bolo potrebné porovnanie s rovnakou referenčnou metódou počas dialýzy aj mimo nej.</p>
<h2>Opačný smer priemernej chyby</h2>
<p>Pri analýze podľa Blanda a Altmana boli hodnoty Libre 3 oproti glukomeru v priemere o 19 mg/dl nižšie a oproti laboratóriu o 17 mg/dl nižšie. G7 ukazoval v priemere o 18 mg/dl viac ako glukomer a o 22 mg/dl viac ako laboratórium. Hodnoty sú v pôvodných jednotkách štúdie. [1]</p>
<p>Keby sme pri každom meraní jedného senzora pripočítali priemerný rozdiel a pri druhom ho odpočítali, predpokladali by sme konštantnú chybu v celom rozsahu glykémie a u každého pacienta. Takúto individuálnu korekciu práca neoverovala. Pre posúdenie možnej hypoglykémie by boli zvlášť dôležité hranice zhody a rozloženie chýb práve pri nízkych hodnotách. Súhrnný priemer ich nenahradí.</p>
<h2>Ako sa dá vysvetliť priaznivý výsledok v klinickej mriežke</h2>
<p>Ďalší spôsob hodnotenia zohľadňuje, aké následky by mohlo mať rozhodnutie podľa merania zo senzora. V mriežke klinického rizika Diabetes Technology Society patrilo pri porovnaní s laboratóriom do pásiem A a B 99,5 % dvojíc pre Libre 3 a 99,2 % pre G7. Pri porovnaní s domácim glukomerom to bolo 99,3 % a 99,4 %. [1]</p>
<p>V jednom pásme klinického rizika sa môžu ocitnúť aj merania s viditeľným číselným rozdielom. Pokiaľ by obidve viedli k podobnému postupu, rozdiel má malý bezprostredný klinický dosah. V blízkosti rozhodovacej hranice stačí oveľa menšia odchýlka na to, aby lekár zvažoval iný zásah. Vysoký podiel v prijateľných pásmach opisuje riziko rozhodnutia pri hodnotených dvojiciach. Nepopisuje spoľahlivosť rozpoznania každej hypoglykémie.</p>
<h2>Prečo sa výsledky jednotlivých súborov líšia</h2>
<p>V inom súbore desiatich dospelých na hemodialýze bola pri 720 dvojiciach laboratórnych a senzorových meraní G7 priemerná absolútna relatívna odchýlka 10,4 %. Medián bol 8,5 %. Rozdiel oproti výsledku v priamom porovnaní senzorov je veľký. Pri malých súboroch môže záležať na zastúpení jednotlivých rozsahov glykémie, časovaní odberov aj na tom, koľko meraní pripadá na konkrétneho pacienta. Príčinu rozdielu z publikovaných abstraktov neurčíme. [1, 2]</p>
<p>Pri staršej generácii Dexcom G6 sledovali Narasaki a spolupracovníci 31 hospitalizovaných hemodialyzovaných pacientov. Aj tu sa pri priemernej absolútnej relatívnej odchýlke okolo 20 % takmer všetky porovnania zaradili do klinicky prijateľných pásiem. Podobnosť ilustruje rozdiel medzi analytickou a klinickou presnosťou. Priame poradie generácií senzorov sa takto určiť nedá. [3]</p>
<h2>Čo by ukázalo porovnanie s rovnakou referenčnou metódou</h2>
<p>V práci o senzore G6 sa počas hospitalizácie odoberala krv pred jedlami, na noc a počas hemodialýzy každých 30 minút. Medián absolútnej relatívnej odchýlky bol mimo dialýzy 18,2 % a počas dialýzy 22,0 %. Tu treba rozlišovať medián od priemeru, ktorý sa uvádza v hlavnej porovnávacej štúdii. Jednotlivé veľmi veľké chyby môžu posunúť priemer aj vtedy, keď sa typická odchýlka väčšiny meraní zmení málo. [3]</p>
<p>V tom istom súbore bol Pearsonov korelačný koeficient medzi priemernými koncentráciami glukózy zo senzora a z krvi 0,84. Dobrá korelácia môže pretrvávať aj pri systematickom posune nameraných hodnôt. Ak senzor sleduje vzostup aj pokles glykémie, ale pritom zostáva pri väčšine odberov nad referenčnou hodnotou, korelácia bude vyzerať priaznivejšie než priame posúdenie zhody. [3]</p>
<p>Pri hodnotení ďalšieho senzora by bolo pre dialyzačné pracovisko zvlášť informatívne rozdeliť párové merania podľa toho, či bola glykémia stabilná, rýchlo stúpala alebo klesala. Pri rovnakom časovom odstupe môže mať odchýlka počas rýchlej zmeny celkom inú veľkosť ako v stabilnom období. Takáto analýza by pomohla oddeliť vplyv časového posunu od pretrvávajúcej systematickej odchýlky.</p>
<h2>Má na odchýlku vplyv ultrafiltrácia?</h2>
<p>V porovnávacej štúdii autori skúmali objem aj rýchlosť ultrafiltrácie, zmenu hmotnosti, hematokritu a koncentrácie hemoglobínu. V zmiešaných lineárnych modeloch nezistili pri žiadnom zo senzorov štatisticky významnú nezávislú súvislosť týchto údajov s MARD. Pri 18 pacientoch by bol záver o vylúčení vplyvu presunov tekutín príliš silný. [1]</p>
<p>Na dialýze má preto zmysel zachovať si informáciu zo senzora o trende aj o predchádzajúcich výkyvoch. Ak sa údaj rozchádza s klinickým stavom alebo od neho závisí bezprostredná zmena liečby, potrebujeme aj meranie glukózy v krvi. Autori odporúčajú overovanie z krvi počas hemodialýzy a pri rozhodovaní o liečbe. Takýto postup využíva prednosť kontinuálneho záznamu a pritom rešpektuje neistotu jednotlivého merania. [1]</p>
<h2>Literatúra a ďalšie zdroje</h2>
<ol>
<li><small><em>Elena Gamarra, Davide Salera, Mariangela Ventresca, Martina Bassi, Alessandro Torgani, Marie-Eve Brodeur, Silvia Manuela Teixeira Martins, Eleonora Mecatti, Silvia Forapianti, Davide Giunzioni, Pierpaolo Trimboli, Antonio Bellasi. Accuracy of Continuous Glucose Monitoring in Diabetic Patients Receiving Hemodialysis: A Comparative Study of FreeStyle Libre 3 and Dexcom G7. Diabetes Technology &amp; Therapeutics. 2026, publikované online. <a href="https://doi.org/10.1177/15209156261517464" target="_blank" rel="noopener noreferrer">DOI 10.1177/15209156261517464</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43251558/" target="_blank" rel="noopener noreferrer">PubMed 43251558</a> · <a href="https://journals.sagepub.com/doi/10.1177/15209156261517464" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Parizad Avari, Reshaba Pushparatnam, Lala Leelarathna, Tricia Tan, Andrew H Frankel, Nick Oliver, Monika Reddy. Accuracy of the Dexcom G7 Continuous Glucose Monitoring Sensors in People with Diabetes Undergoing Hemodialysis (ALPHA-2 Study). Diabetes Technology &amp; Therapeutics. 2025, 27 (5), 402 až 406. <a href="https://doi.org/10.1089/dia.2024.0575" target="_blank" rel="noopener noreferrer">DOI 10.1089/dia.2024.0575</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39788885/" target="_blank" rel="noopener noreferrer">PubMed 39788885</a> · <a href="https://journals.sagepub.com/doi/10.1089/dia.2024.0575" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Yoko Narasaki, Kamyar Kalantar-Zadeh, Andrea C Daza, Amy S You, Alejandra Novoa, Renal Amel Peralta, Man Kit Michael Siu, Danh V Nguyen, Connie M Rhee. Accuracy of Continuous Glucose Monitoring in Hemodialysis Patients With Diabetes. Diabetes Care. 2024, 47 (11), 1922 až 1929. <a href="https://doi.org/10.2337/dc24-0635" target="_blank" rel="noopener noreferrer">DOI 10.2337/dc24-0635</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39213372/" target="_blank" rel="noopener noreferrer">PubMed 39213372</a> · <a href="https://diabetesjournals.org/care/article/47/11/1922/157170/Accuracy-of-Continuous-Glucose-Monitoring-in" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$suppressNewsletter = true;
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'suppress_newsletter' => $suppressNewsletter,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_presnost-senzorov-glukozy-pocas-hemodialyzy_article',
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
