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
    'title' => 'Kreatinín, cystatín C a riziko zlyhania obličiek podľa rovnice KFRE',
    'slug' => 'kfre-kreatinin-cystatin-c-riziko-zlyhania-obliciek',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'V štokholmskej kohorte sa predpovedané riziko zlyhania obličiek najlepšie zhodovalo so skutočným pri použití kreatinínu. Päťročné riziko rovnica nadhodnocovala pri všetkých skúmaných spôsoboch odhadu filtrácie.',
    'content' => <<<'HTML'
<p>Ak sa odhad glomerulovej filtrácie z kreatinínu a z cystatínu C u toho istého pacienta podstatne líši, máme dobrý dôvod spresniť hodnotenie funkcie obličiek. Menej samozrejmé je, ktorý údaj máme vložiť do rovnice na výpočet rizika ich zlyhania. V ambulancii sa obe rozhodnutia často urobia pri pohľade na ten istý laboratórny nález.</p>
<p>V štokholmskej kohorte sa predpoveď dvojročného ani päťročného rizika použitím cystatínu C podstatne nezlepšila. Najlepšiu zhodu medzi predpovedaným a pozorovaným rizikom dosiahli autori pri odhade filtrácie z kreatinínu. Výpovedná hodnota tejto práce závisí od toho, či pri jej čítaní oddelíme presnosť odhadu glomerulovej filtrácie od presnosti prognózy. [1]</p>
<figure><img src="img/kfre-kreatinin-cystatin-c-riziko-zlyhania-obliciek.webp" width="1600" height="1000" alt="Dve skúmavky so sérom na stanovenie kreatinínu a cystatínu C." loading="lazy"></figure>
<h2>Čo sa do rovnice dosadzuje a čo z nej dostaneme</h2>
<p>Štvorpremenná rovnica na odhad rizika zlyhania obličiek (Kidney Failure Risk Equation, KFRE) vychádza z veku, pohlavia, odhadovanej glomerulovej filtrácie (eGFR) a pomeru albumínu ku kreatinínu v moči. Pri jej vývoji sa eGFR počítala z kreatinínu. V pôvodnej kanadskej práci sledovali pacientov odoslaných k nefrológovi. Zlyhanie obličiek definovali potrebou dialýzy alebo preemptívnou transplantáciou. [1, 2]</p>
<p>Význam poslednej vety sa ukáže najmä v staršej populácii. Začatie dialýzy ovplyvňuje okrem funkcie obličiek aj vývoj klinického stavu, možnosť transplantácie a voľba liečby. Pacient môže zomrieť skôr, ako by potreboval dialýzu. Iný sa po rozhovore s lekárom rozhodne pre komplexnú konzervatívnu starostlivosť. Pokročilá strata funkcie obličiek a začatie liečby nahrádzajúcej ich funkciu sa preto v populačnej štúdii nemusia prekrývať.</p>
<p>Model sa pri vývoji prispôsobil konkrétnemu vzťahu medzi jednotlivými premennými a sledovanou udalosťou. Keď zmeníme spôsob stanovenia jednej z nich, koeficienty modelu zostanú rovnaké. Aj presnejšia laboratórna informácia môže za týchto okolností viesť k menej presnému odhadu absolútneho rizika. Práve preto sa výmena vstupného údaja musí overiť na pozorovaných výsledkoch. [1, 2]</p>
<h2>Päť spôsobov odhadu filtrácie u rovnakých ľudí</h2>
<p>Do analýzy zaradili 27 125 dospelých, ktorým v Štokholme v rokoch 2011 až 2021 súčasne stanovili kreatinín a cystatín C. Podmienkou bola eGFR z kreatinínu od 10 do 60 ml/min/1,73 m². Ženy tvorili 45 % súboru. Medián veku bol 75 rokov, medzikvartilové rozpätie od 67 do 82 rokov. Medián eGFR vypočítanej z kreatinínu podľa rovnice z roku 2009 bol 45 ml/min/1,73 m². [1]</p>
<p>Autori použili päť rovníc skupiny Chronic Kidney Disease Epidemiology Collaboration (CKD-EPI). Dve kreatinínové verzie pochádzali z rokov 2009 a 2021, samostatná cystatínová z roku 2012 a kombinované z rokov 2012 a 2021. Každému pacientovi tak pri všetkých výpočtoch priradili ten istý údaj o albuminúrii. Menil sa spôsob, akým sa vyjadrila funkcia obličiek. [1]</p>
<p>Do dvoch rokov začalo liečbu nahrádzajúcu funkciu obličiek 620 osôb, do piatich rokov 1 265 osôb. Autori uvádzajú po zaokrúhlení 2 % a 5 %. Druhý údaj zahŕňa aj udalosti z prvého obdobia. Pri hodnotení predpovede zohľadnili úmrtie ako konkurujúcu udalosť. [1]</p>
<h2>Prečo môže mať výborná predpoveď poradia zlú kalibráciu</h2>
<p>Diskriminácia vyjadruje, ako dobre model rozlíši pacientov, u ktorých sledovaná udalosť nastane, od ostatných. Časovo závislá plocha pod krivkou vzťahu citlivosti a podielu falošne pozitívnych výsledkov (AUC, area under the curve) bola pri dvojročnej predpovedi približne 0,96 a pri päťročnej od 0,93 do 0,95. Rozdiely medzi filtračnými markermi boli malé. Z hodnoty 0,96 nemožno vyčítať, že pri 96 % pacientov sme správne určili ich osobné riziko. [1]</p>
<p>Pacient, ktorý sa rozhoduje o príprave na náhradu funkcie obličiek, však potrebuje vedieť aj to, aké je riziko veľké. Kalibráciu posudzujeme podľa toho, ako často nastane udalosť medzi ľuďmi s podobnou predpovedanou pravdepodobnosťou. Ak model väčšine pacientov riziko nadhodnotí, ich vzájomné poradie môže napriek tomu zostať takmer nezmenené.</p>
<p>V štokholmskej štúdii bola kalibrácia najlepšia pri kreatinínových rovniciach. Nasledovali kombinované rovnice a najhoršie výsledky mal odhad zo samotného cystatínu C. Pri päťročnom horizonte sa ukázalo výrazné nadhodnotenie rizika pri všetkých spôsoboch výpočtu. V dostupnom abstrakte chýbajú podrobné kalibračné krivky pre jednotlivé pásma rizika, a tak z neho nemožno odvodiť korekciu pre konkrétneho pacienta. [1]</p>
<h2>Význam rozhodovacieho prahu</h2>
<p>V odporúčaniach iniciatívy Kidney Disease: Improving Global Outcomes (KDIGO) z roku 2024 sa pri chronickej chorobe obličiek v kategóriách G3 až G5 uvádza niekoľko odlišných možností použitia prognózy. Päťročné riziko od 3 do 5 % môže pomôcť pri rozhodovaní o odoslaní k nefrológovi. Dvojročné riziko nad 10 % môže pomôcť načasovať multidisciplinárnu starostlivosť. Pri dvojročnom riziku nad 40 % prichádza do úvahy podrobnejšia príprava na výber metódy náhrady funkcie obličiek vrátane plánovania cievneho prístupu alebo odoslania na transplantačné vyšetrenie. Vždy sa zvažujú aj ostatné klinické kritériá. [4]</p>
<p>V analýze rozhodovacích kriviek boli pri odporúčaných prahoch rozdiely v čistom prínose medzi skúmanými markermi menšie ako 0,01. Tento ukazovateľ zohľadňuje aj cenu nesprávneho zaradenia nad prah vzhľadom na prínos správneho rozhodnutia. Nemožno ho prečítať ako rozdiel v počte ľudí, ktorí potrebovali dialýzu. Analýza sa zaoberala dôsledkami rozhodovania podľa modelu. Pacientom sa podľa rôznych výsledkov KFRE pokusne neprideľovala odlišná starostlivosť. [1]</p>
<h2>Kedy má cystatín C naďalej význam</h2>
<p>Pri nízkej svalovej hmote môže kreatinínový odhad nadhodnotiť glomerulovú filtráciu. Pri určovaní kategórie filtrácie odporúča KDIGO pri dostupnosti cystatínu C použiť kombinovaný odhad. Aj pri priamom porovnaní s meranou glomerulovou filtráciou boli kombinované rovnice presnejšie. V týchto prácach sa však chyba posudzovala voči meranej filtrácii, kým v štokholmskej práci voči výskytu zlyhania obličiek s náhradou ich funkcie. Obe zistenia sa teda dajú zosúladiť. [1, 3, 4]</p>
<p>Ak sa u krehkého pacienta po doplnení cystatínu C zmení kategória filtrácie, zmenu treba zohľadniť v klinickom posúdení. Pri výpočte KFRE má zmysel uviesť, z akej rovnice pochádza vstupná eGFR. Ak medzi kontrolami prejdeme na iný výpočet bez toho, aby sme ho zaznamenali, môžeme zmenu vypočítaného rizika omylom pripísať progresii choroby.</p>
<h2>Keď sa výsledok pohybuje okolo rozhodovacej hranice</h2>
<p>Predstavme si pacienta, ktorému podľa kreatinínovej rovnice vychádza dvojročné riziko tesne pod hranicou používanou pri plánovaní multidisciplinárnej starostlivosti. Po dosadení kombinovaného odhadu sa dostane nad ňu. Rozdiel vznikol pri spracovaní vzoriek z toho istého dňa. Nepribudla teda informácia o rýchlosti progresie v čase. Pribudla informácia o neistote odhadu filtrácie.</p>
<p>V takejto situácii pomôžu staršie výsledky získané rovnakou metódou a posúdenie, nakoľko dnešný výsledok ovplyvňuje svalová hmota alebo aktuálne ochorenie. Pri rozhodovaní, ktoré závisí od presnej hodnoty filtrácie, môže mať zmysel aj jej meranie exogénnym filtračným markerom. Pri plánovaní budúcej starostlivosti však aj po takomto meraní zostane otázka, ako rýchlo bude choroba postupovať a aká liečba zodpovedá potrebám pacienta. [4]</p>
<p>Rozsah overovania oboch typov rovníc pomáha túto odlišnosť konkretizovať. V práci o odhade glomerulovej filtrácie sa v súbore 4 050 účastníkov z 12 štúdií porovnával vypočítaný výsledok s meranou filtráciou. V pôvodnej práci o predpovedi zlyhania obličiek bolo vo vývojovom súbore 3 449 a vo validačnom súbore 4 942 pacientov. Na posúdenie úspešnosti druhej rovnice bolo potrebné zistiť, ktorí z nich neskôr začali dialýzu alebo podstúpili preemptívnu transplantáciu. [2, 3]</p>
<h2>Hranice prenosu do slovenskej ambulancie</h2>
<p>Vyšetrenie oboch markerov v tom istom čase je prednosťou pri ich porovnaní a súčasne obmedzením pri výbere súboru. Nemusí ísť o rovnakých pacientov, akým sa v bežnej starostlivosti vyšetrí iba kreatinín. Navyše už o vstupe do štúdie rozhodovala kreatinínová rovnica. Pri výbere podľa kombinovaného odhadu by sa najmä pri hraničných hodnotách mohli do hodnotenej skupiny dostať iní ľudia. [1]</p>
<p>Pri rozhovore o budúcej liečbe preto treba vedľa čísla z kalkulačky postaviť doterajší vývoj funkcie obličiek, opakované výsledky albuminúrie a zdravotný stav pacienta. Zo štokholmských údajov vyplýva dôvod na opatrnosť pri interpretácii päťročnej predpovede. Veľkosť prípadného nadhodnotenia na Slovensku by ukázala až kalibrácia na miestnych údajoch.</p>
<h2>Literatúra a ďalšie zdroje</h2>
<ol>
<li><small><em>Malou Magnani, Merel van Diepen, Carolien C H M Maas, Antoine Créon, Aurora Caldinelli, Heather Walker, William A Russel, Friedo W Dekker, Juan-Jesus Carrero, Edouard L Fu. Predictive Performance and Clinical Utility of the Kidney Failure Risk Equation Using Creatinine- versus Cystatin C-Based eGFR. Journal of the American Society of Nephrology. 2026, publikované online. <a href="https://doi.org/10.1681/ASN.0000001385" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.0000001385</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43245288/" target="_blank" rel="noopener noreferrer">PubMed 43245288</a> · <a href="https://www.ovid.com/jnls/jasn/abstract/10.1681/asn.0000001385~predictive-performance-and-clinical-utility-of-the-kidney?redirectionsource=fulltextview" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Navdeep Tangri, Lesley A Stevens, John Griffith, Hocine Tighiouart, Ognjenka Djurdjev, David Naimark, Adeera Levin, Andrew S Levey. A predictive model for progression of chronic kidney disease to kidney failure. JAMA. 2011, 305 (15), 1553 až 1559. <a href="https://doi.org/10.1001/jama.2011.451" target="_blank" rel="noopener noreferrer">DOI 10.1001/jama.2011.451</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/21482743/" target="_blank" rel="noopener noreferrer">PubMed 21482743</a> · <a href="https://jama.jamanetwork.com/article.aspx?doi=10.1001/jama.2011.451" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Lesley A Inker, Nwamaka D Eneanya, Josef Coresh, Hocine Tighiouart, Dan Wang, Yingying Sang, Deidra C Crews, Alessandro Doria, Michelle M Estrella, Marc Froissart, Morgan E Grams, Tom Greene, Anders Grubb, Vilmundur Gudnason, Orlando M Gutiérrez, Roberto Kalil, Amy B Karger, Michael Mauer, Gerjan Navis, Robert G Nelson, Emilio D Poggio, Roger Rodby, Peter Rossing, Andrew D Rule, Elizabeth Selvin, Jesse C Seegmiller, Michael G Shlipak, Vicente E Torres, Wei Yang, Shoshana H Ballew, Sara J Couture, Neil R Powe, Andrew S Levey, Chronic Kidney Disease Epidemiology Collaboration. New Creatinine- and Cystatin C-Based Equations to Estimate GFR without Race. The New England Journal of Medicine. 2021, 385 (19), 1737 až 1749. <a href="https://doi.org/10.1056/NEJMoa2102953" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2102953</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34554658/" target="_blank" rel="noopener noreferrer">PubMed 34554658</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2102953" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group. KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney International. 2024, 105 (4S), S117 až S314. <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed 38490803</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253823007664" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$suppressNewsletter = true;
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'suppress_newsletter' => $suppressNewsletter,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_kfre-kreatinin-cystatin-c-riziko-zlyhania-obliciek_article',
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
