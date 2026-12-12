<?php

// Ochrana – len admin alebo CLI
if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

$articles = [[
    'title' => 'Ultrazvukové kritériá dozrievania AV fistuly: UAB alebo KDOQI',
    'slug' => 'kriteria-dozrievania-avf-ultrazvuk-uab-kdoqi',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => '509 natívnych fistúl: kritériá UAB (4 mm, 500 ml/min) mali senzitivitu 0,863, upravené KDOQI (6 mm, 600 ml/min) len 0,202, pri predlaktných fistulách 0,071. Nesplnenie prísneho kritéria nie je dôvod na zásah.',
    'content' => <<<'HTML'
<p>Ultrazvuk po založení arteriovenóznej fistuly (AVF) má odpovedať na jednoduchú otázku: dozrie fistula bez ďalšieho zásahu? Retrospektívna kórejská štúdia 509 natívnych fistúl porovnala dve rozšírené sady kritérií. Kritériá Univerzity Alabamy v Birminghame (UAB) zachytili väčšinu fistúl, ktoré dozreli. Upravené kritériá NKF-KDOQI s požiadavkou 6 mm a 600 ml/min ich naopak väčšinu prehliadli, pri predlaktných fistulách takmer všetky. [1]</p>
<p>Pre prax je dôležité, že nesplnenie prísnejšieho kritéria nemá samo osebe viesť k záveru, že fistula zlyháva, a už vôbec nie automaticky k intervencii.</p>
<figure><a href="img/kriteria-dozrievania-avf-ultrazvuk-uab-kdoqi.webp" rel="noopener noreferrer" target="_blank"><img src="img/kriteria-dozrievania-avf-ultrazvuk-uab-kdoqi.webp" alt="Poloschematická ilustrácia predlaktia s radiocefalickou arteriovenóznou fistulou pri zápästí a ultrazvukovým lúčom nad rozšírenou cefalickou vénou." width="1600" height="1000" loading="lazy" decoding="async"></a><figcaption>Ilustračná poloschematická scéna: radiocefalická fistula a jej ultrazvukové meranie. Nejde o snímku pacienta.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Natívna AVF je preferovaným cievnym prístupom pre väčšinu pacientov na hemodialýze, jej slabinou je však nedostatočné dozrievanie. V americkej multicentrickej štúdii HFM (Hemodialysis Fistula Maturation) so 602 účastníkmi dozrelo do šiestich mesiacov 67 % fistúl u pacientov už na dialýze a 38 % u pacientov pred dialýzou, do roka 76 % a 58 %. Medián času do dozretia bol 115 dní a viac ako tretina pacientov potrebovala zásah na podporu dozrievania alebo riešenie komplikácií ešte pred dozretím. [2]</p>
<p>Ultrazvuk sa preto používa na včasné rozlíšenie fistúl, ktoré dozrejú samy, od tých, ktoré potrebujú pozornosť. Najznámejšie sú dve sady kritérií:</p>
<ul>
<li><strong>Kritériá UAB</strong> vychádzajú z práce Michelle Robbin a spoluautorov z roku 2002. Pri minimálnom priemere vény aspoň 4 mm a prietoku aspoň 500 ml/min bola fistula vhodná na dialýzu v 95 % prípadov (19 z 20), pri nesplnení oboch kritérií v 33 % (5 z 15). [3]</li>
<li><strong>Kritériá NKF-KDOQI</strong> z usmernenia z roku 2006, takzvané pravidlo šestiek: priemer vény aspoň 6 mm, hĺbka pod kožou najviac 6 mm a prietok aspoň 600 ml/min. Aktualizácia KDOQI z roku 2019 sa venuje cievnemu prístupu komplexne v rámci plánu celoživotnej starostlivosti (Life-Plan). [4]</li>
</ul>
<p>Obe sady vznikli v západných populáciách. Ľudia vo východnej Ázii majú v priemere menšie cievy a podobne to platí pre ženy a pre pacientov s malou telesnou stavbou v akejkoľvek populácii. [1][3]</p>
<h2>Metodika štúdie</h2>
<p>Seung Yun Chae a spoluautori z Katolíckej univerzity v Kórei analyzovali 623 natívnych fistúl založených v jednom centre v rokoch 2017 až 2020. Platné pooperačné ultrazvukové merania malo 509 z nich. Referenčným výsledkom bolo dozretie bez asistencie (unassisted maturation). Kritériá KDOQI použili v upravenej podobe bez hĺbky. Vypočítali senzitivitu, špecificitu, prediktívne hodnoty a plochu pod krivkou (AUC) a logistickou regresiou hľadali nezávislé prediktory. [1]</p>
<h2>Výsledky</h2>
<p>Bez asistencie dozrelo 366 fistúl (71,9 %). Kritériá UAB splnilo 399 fistúl (78,4 %), upravené kritériá KDOQI iba 84 (16,5 %). [1]</p>
<div class="table-responsive" role="region" aria-label="Výkonnosť kritérií UAB a upravených kritérií NKF-KDOQI" tabindex="0">
<table>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">UAB (≥ 4 mm, ≥ 500 ml/min)</th><th scope="col">Upravené NKF-KDOQI (≥ 6 mm, ≥ 600 ml/min)</th></tr></thead>
<tbody>
<tr><th scope="row">Senzitivita, všetky AVF</th><td>0,863</td><td>0,202</td></tr>
<tr><th scope="row">Špecificita, všetky AVF</th><td>0,420</td><td>0,930</td></tr>
<tr><th scope="row">AUC, všetky AVF</th><td>0,641</td><td>0,566</td></tr>
<tr><th scope="row">Senzitivita, predlaktné AVF</th><td>0,782</td><td>0,071</td></tr>
<tr><th scope="row">AUC, predlaktné AVF</th><td>neuvedené v abstrakte</td><td>0,528</td></tr>
</tbody>
</table>
</div>
<p>V multivariačnej analýze bolo splnenie iba kritérií UAB (oproti nesplneniu žiadnych) nezávislým prediktorom dozretia bez asistencie s OR 4,372 (95 % IS 2,699 až 7,082; p &lt; 0,001). [1]</p>
<h2>Čo z čísel vyplýva pri lôžku</h2>
<p>Z počtov v abstrakte sme dopočítali prediktívne hodnoty. Ide o náš výpočet, nie o údaje uvedené autormi v abstrakte, a môže sa mierne líšiť od hodnôt v plnom texte.</p>
<ul>
<li>Pri <strong>splnení kritérií UAB</strong> dozrelo bez asistencie približne 79 % fistúl. Pri ich nesplnení približne 45 %.</li>
<li>Pri <strong>splnení upravených kritérií KDOQI</strong> dozrelo približne 88 % fistúl. Pri ich nesplnení však dozrelo stále približne 69 % fistúl.</li>
</ul>
<p>Druhý bod je klinicky najdôležitejší. Ak by sa pracovisko riadilo prísnym pravidlom 6 mm a 600 ml/min, označilo by ako problematické 425 z 509 fistúl, hoci viac ako dve tretiny z nich by dozreli samy. Pri predlaktných fistulách s pôvodne menšími cievami je tento rozdiel ešte výraznejší, senzitivita 0,071 je prakticky na úrovni náhody. [1]</p>
<h2>Interpretácia</h2>
<p><strong>Čo ukazujú dáta.</strong> V tejto kórejskej kohorte mali kritériá UAB lepšiu celkovú diskrimináciu, za cenu nízkej špecificity. Prísnejšie kritériá KDOQI boli špecifické, ale málo citlivé, osobitne pri predlaktných fistulách. [1]</p>
<p><strong>Interpretácia autorov.</strong> Autori považujú kritériá UAB za vhodnejšie pre východoázijských pacientov a odporúčajú ich prospektívne overenie vo viacerých centrách. [1]</p>
<p><strong>Náš pohľad.</strong> Ani jedna sada nie je dobrým samostatným testom. AUC 0,641 znamená len miernu diskrimináciu. Ultrazvuk zachytí jeden okamih, dozrievanie je však proces, a v štúdii HFM stenóza na ultrazvuku po šiestich týždňoch súvisela so zlyhaním dozrievania (OR 1,98) nezávisle od iných faktorov. [5] Pri fistule, ktorá nespĺňa kritériá, je preto podstatnejšie hľadať odstrániteľnú príčinu, typicky juxtaanastomotickú stenózu alebo konkurenčné vedľajšie vény, než sa riadiť iba hraničnou hodnotou priemeru. Na rozhodnutie pomáha aj klinické vyšetrenie skúsenou sestrou alebo lekárom: v pôvodnej práci Robbin a spoluautorov predpovedali skúsené dialyzačné sestry dozretie správne v 80 % prípadov. [3]</p>
<p><strong>Prenositeľnosť.</strong> Slovenská populácia sa telesnou stavbou viac podobá populáciám, v ktorých kritériá vznikli. Pri ženách, ľuďoch s malou postavou a pri predlaktných fistulách však môžu prísne hraničné hodnoty zlyhávať podobne. To je hypotéza, ktorú táto štúdia priamo neoverila.</p>
<h2>Limity</h2>
<ul>
<li>Retrospektívny dizajn z jedného centra v Kórei.</li>
<li>Kritériá KDOQI v upravenej podobe bez hĺbky, takže porovnanie nezodpovedá presne pôvodnému pravidlu šestiek.</li>
<li>Abstrakt neuvádza čas pooperačného merania ani definíciu dozretia bez asistencie.</li>
<li>Vylúčenie 114 fistúl bez platných meraní môže výsledok skresliť.</li>
<li>Prediktívne hodnoty závisia od podielu dozrievajúcich fistúl, ktorý bol v tejto kohorte vysoký (71,9 %). Pri nižšej miere dozrievania by vyšli inak.</li>
</ul>
<h2>Záver</h2>
<p>Kritériá UAB (aspoň 4 mm a 500 ml/min) v kórejskej kohorte lepšie zachytili fistuly, ktoré dozreli bez zásahu, než upravené kritériá NKF-KDOQI (6 mm a 600 ml/min). Pri predlaktných fistulách bolo prísne kritérium prakticky nepoužiteľné. Nesplnenie hraničnej hodnoty má viesť k cielenému hľadaniu príčiny a ku klinickému zhodnoteniu, nie automaticky k intervencii.</p>
<hr>
<p><em>Článok je určený zdravotníckym pracovníkom. Nenahrádza individuálne posúdenie pacienta ani miestne protokoly starostlivosti o cievny prístup.</em></p>
<h2>Literatúra</h2>
<ol>
<li><small><em>Seung Yun Chae, Hanbi Lee, Yaeni Kim, Hye Eun Yoon, Byung Ha Chung, Seok Joon Shin, Cheol Whee Park, Hoon Suk Park. Comparative analysis of predictive criteria for unassisted maturation of arteriovenous fistula using post-operative ultrasound measurement. J Vasc Access. 2026. Online pred tlačou 7. 12. 2026. DOI: 10.1177/11297298261509349. <a href="https://pubmed.ncbi.nlm.nih.gov/43150209/" target="_blank" rel="noopener noreferrer">PubMed 43150209</a> · <a href="https://doi.org/10.1177/11297298261509349" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Thomas S Huber, Scott A Berceli, Salvatore T Scali, Dan Neal, Erik M Anderson, Michael Allon, Alfred K Cheung, Laura M Dember, Jonathan Himmelfarb, Prabir Roy-Chaudhury, Miguel A Vazquez, Charles E Alpers, Michelle L Robbin, Peter B Imrey, Gerald J Beck, Alik M Farber, James S Kaufman, Larry W Kraiss, Wanpen Vongpatanasin, John W Kusek, Harold I Feldman. Arteriovenous Fistula Maturation, Functional Patency, and Intervention Rates. JAMA Surg. 2021;156(12):1111-1118. DOI: 10.1001/jamasurg.2021.4527. <a href="https://pubmed.ncbi.nlm.nih.gov/34550312/" target="_blank" rel="noopener noreferrer">PubMed 34550312</a> · <a href="https://doi.org/10.1001/jamasurg.2021.4527" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Michelle L Robbin, Nathan E Chamberlain, Mark E Lockhart, Michael H Gallichio, Carlton J Young, Mark H Deierhoi, Michael Allon. Hemodialysis arteriovenous fistula maturity: US evaluation. Radiology. 2002;225(1):59-64. DOI: 10.1148/radiol.2251011367. <a href="https://pubmed.ncbi.nlm.nih.gov/12354984/" target="_blank" rel="noopener noreferrer">PubMed 12354984</a> · <a href="https://doi.org/10.1148/radiol.2251011367" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Charmaine E Lok, Thomas S Huber, Timmy Lee, Surendra Shenoy, Alexander S Yevzlin, Kenneth Abreo, Michael Allon, Arif Asif, Brad C Astor, Marc H Glickman, Janet Graham, Louise M Moist, Dheeraj K Rajan, Cynthia Roberts, Tushar J Vachharajani, Rudolph P Valentini, National Kidney Foundation. KDOQI Clinical Practice Guideline for Vascular Access: 2019 Update. Am J Kidney Dis. 2020;75(4 Suppl 2):S1-S164. DOI: 10.1053/j.ajkd.2019.12.001. <a href="https://pubmed.ncbi.nlm.nih.gov/32778223/" target="_blank" rel="noopener noreferrer">PubMed 32778223</a> · <a href="https://doi.org/10.1053/j.ajkd.2019.12.001" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Alfred K Cheung, Peter B Imrey, Charles E Alpers, Michelle L Robbin, Milena Radeva, Brett Larive, Yan-Ting Shiu, Michael Allon, Laura M Dember, Tom Greene, Jonathan Himmelfarb, Prabir Roy-Chaudhury, Christi M Terry, Miguel A Vazquez, John W Kusek, Harold I Feldman, Hemodialysis Fistula Maturation Study Group. Intimal Hyperplasia, Stenosis, and Arteriovenous Fistula Maturation Failure in the Hemodialysis Fistula Maturation Study. J Am Soc Nephrol. 2017;28(10):3005-3013. DOI: 10.1681/ASN.2016121355. <a href="https://pubmed.ncbi.nlm.nih.gov/28710091/" target="_blank" rel="noopener noreferrer">PubMed 28710091</a> · <a href="https://doi.org/10.1681/ASN.2016121355" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
<p><small><em>Poznámka k dôkazom: hlavná štúdia bola spracovaná zo štruktúrovaného abstraktu v PubMed, plný text nebol dostupný. Prediktívne hodnoty sme dopočítali z počtov, senzitivity a špecificity uvedených v abstrakte. Znenie pravidla šestiek KDOQI z roku 2006 uvádzame podľa všeobecne citovanej podoby; pôvodný dokument z roku 2006 nie je indexovaný v PubMed. Ostatné údaje sú z abstraktov v PubMed.</em></small></p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=nacasovanie-cievneho-pristupu-avf-avg-pred-hemodialyzou">Načasovanie cievneho prístupu pred hemodialýzou: AVF potrebuje väčší predstih než AVG</a></li>
<li><a href="article.php?slug=b-flow-stenoza-fistuly-pred-angioplastikou">Zobrazenie stenózy fistuly metódou B-Flow pred angioplastikou</a></li>
<li><a href="article.php?slug=blok-plexus-brachialis-avf-ekonomika-access">Blok plexus brachialis pri zakladaní AV fistuly: ekonomika štúdie ACCess</a></li>
</ul>
HTML,
]];

// Avíza sa pri publikovaní neposielajú (enqueue_newsletter = false), kým ich autor výslovne neschváli.
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'kriteria-dozrievania-avf-ultrazvuk-uab-kdoqi',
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
