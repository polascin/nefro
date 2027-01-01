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
    'title' => 'Finerenón a spironolaktón pri srdcovom zlyhávaní so zachovanou ejekčnou frakciou, diabete a chorobe obličiek',
    'slug' => 'finerenon-spironolakton-zachovana-ejekcna-frakcia-diabetes',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Pri liečbe spironolaktónom sa v párovanej kohorte častejšie zaznamenala hyperkaliémia a akútne poškodenie obličiek. Veľký rozdiel v mortalite upozorňuje na možnosť skreslenia.',
    'content' => <<<'HTML'
<p>Pri rozhodovaní medzi spironolaktónom a finerenónom u pacienta s diabetom 2. typu, chronickou chorobou obličiek a srdcovým zlyhávaním so zachovanou ejekčnou frakciou máme k dispozícii viacero veľkých randomizovaných štúdií. Každý z týchto liekov sa v nich porovnával s placebom. Priame porovnanie oboch liekov v takejto kombinácii ochorení prináša analýza zdravotných záznamov zo siete TriNetX. [1, 2, 3]</p>
<p>V prospech finerenónu vyšla v tejto analýze nižší odhad hazardu hyperkaliémie a akútneho poškodenia obličiek. Najväčší relatívny rozdiel sa však objavil pri úmrtiach zo všetkých príčin. Práve tento výsledok považujú autori za málo vierohodný ako odhad účinku lieku. Pri hodnotení ostatných výsledkov ho nemožno obísť. [1]</p>
<figure><img src="img/finerenon-spironolakton-zachovana-ejekcna-frakcia-diabetes.webp" width="1600" height="1000" alt="Dve tablety v samostatných blistroch ako znázornenie porovnávaných liečebných možností." loading="lazy"></figure>
<h2>Koho vlastne porovnávame</h2>
<p>Spironolaktón je steroidný a finerenón nesteroidný antagonista mineralokortikoidového receptora. Už dôvod, pre ktorý sa lekár rozhodne pridať jeden z nich, môže súvisieť s prognózou. U pacienta s opakovanými prejavmi kongescie a potrebou úpravy diuretickej liečby môže byť motivácia iná ako u stabilného pacienta s pretrvávajúcou albuminúriou v diabetologickej alebo nefrologickej ambulancii. Ide o možné vysvetlenie výberu liečby. Z dostupného abstraktu sa nedá určiť, ako často takto lekári skutočne rozhodovali. [1]</p>
<p>Do retrospektívnej analýzy vstupovali dospelí s zaznamenaným diastolickým srdcovým zlyhávaním, chronickou chorobou obličiek v kategóriách G1 až G3b a diabetom 2. typu. Spironolaktón alebo finerenón začali užívať od 1. júla 2021. Kritériá zaradenia aj vylúčenia sa posudzovali najneskôr ku dňu začatia liečby. Takto sa dali porovnať pacienti od rovnakého bodu v priebehu farmakoterapie. [1]</p>
<p>Dôležitý je spôsob identifikácie srdcového zlyhávania. Názov práce hovorí o zachovanej ejekčnej frakcii, metodika v abstrakte o diastolickom srdcovom zlyhávaní. Chýba rozdelenie podľa skutočne nameranej ejekčnej frakcie ľavej komory. Záznam diagnózy preto nemožno bez ďalších údajov stotožniť s echokardiografickými kritériami konkrétnej randomizovanej štúdie. [1]</p>
<h2>Veľký nepomer pred párovaním</h2>
<p>Spironolaktón začalo užívať 17 366 pacientov a finerenón 793. Na základe demografických údajov, pridružených ochorení, laboratórnych výsledkov, využívania zdravotnej starostlivosti a sprievodnej liečby autori odhadli pravdepodobnosť výberu lieku. Ku každému vhodnému pacientovi hľadali čo najpodobnejšieho pacienta v druhej skupine. Po párovaní zostalo v každej skupine 787 ľudí. Túto kohortu použili pri všetkých sledovaných ukazovateľoch. [1]</p>
<p>Z pôvodnej skupiny liečenej spironolaktónom sa tak do porovnania dostala iba malá časť. Výsledok sa najlepšie vzťahuje na pacientov, u ktorých sa zaznamenané charakteristiky pri oboch možnostiach liečby prekrývali. O väčšine pôvodných príjemcov spironolaktónu porovnanie po párovaní poskytuje len obmedzenú informáciu. O pacientoch v kategóriách G4 a G5 neposkytuje priamy údaj vôbec.</p>
<h2>Ktoré obdobie zahŕňa ročný výsledok</h2>
<p>Autori hodnotili udalosti od 30. do 180. dňa a od 30. do 365. dňa po začatí liečby. Pri liekoch, ktoré môžu ovplyvniť kaliémiu a kreatinín už krátko po nasadení, je začiatok sledovaného obdobia podstatný. Uvedené pomery hazardov nevystihujú bezpečnosť počas celého prvého mesiaca. Vo všetkých nasledujúcich porovnaniach je referenčným liekom finerenón. [1]</p>
<p>Pri spironolaktóne bol v dlhšom období pomer hazardov hyperkaliémie 1,50 s 95 % intervalom spoľahlivosti od 1,10 do 2,06 (p = 0,011). Pri akútnom poškodení obličiek bol 1,39 s intervalom od 1,11 do 1,73 (p = 0,004). Pri zhoršení srdcového zlyhávania dosiahol 1,26 s intervalom od 0,96 do 1,66 (p = 0,09). Posledný odhad pripúšťa aj neprítomnosť rozdielu, aj klinicky významný rozdiel. [1]</p>
<p>V kratšom období bola súvislosť so zhoršením srdcového zlyhávania výraznejšia. Pomer hazardov bol 1,64 (p = 0,003). Intervaly sledovania sa prekrývajú. Z porovnania dvoch hodnôt p nemožno vyvodiť, že sa po 180. dni účinok liečby zmenil. Na taký záver by bolo potrebné osobitne posúdiť časový priebeh rozdielu. [1]</p>
<p>Abstrakt neuvádza absolútne počty príhod v párovaných skupinách. Bez nich nevieme odhadnúť, koľkým epizódam hyperkaliémie by pri určitej východiskovej pravdepodobnosti zodpovedal pozorovaný rozdiel. Pri udalosti zachytenej laboratórne záleží aj na tom, komu a ako často sa počas sledovania odobrala krv. [1]</p>
<h2>Ako by sa zmenil výsledok pri častejších odberoch</h2>
<p>Pri hodnotení hyperkaliémie zo zdravotných záznamov sa stretávajú dva procesy. Najprv musí u pacienta stúpnuť kaliémia. Potom musí odber zachytiť práve toto obdobie a nález sa musí dostať do údajov, s ktorými výskumníci pracujú. Krátka odchýlka zaznamenaná pri plánovanej kontrole môže zostať pri dlhšom odstupe odberov celkom nepovšimnutá.</p>
<p>Pri akútnom poškodení obličiek sa pridáva otázka východiskovej hodnoty kreatinínu. Ak sa frekvencia meraní líši, môže sa líšiť aj možnosť zachytiť prechodný vzostup. Z abstraktu nemožno spoľahlivo zistiť, ako sa pri každom výsledku dopĺňali laboratórne údaje a kódy diagnóz ani nakoľko sa zhodovala intenzita kontrol po začatí liečby. Skreslenie preto nemožno vyčísliť ani mu vopred priradiť smer. [1]</p>
<p>Pri plánovaní priameho porovnania by bolo užitočné vopred odlíšiť laboratórne zachytenú odchýlku, potrebu upraviť dávku, trvalé vysadenie lieku a príhodu vyžadujúcu hospitalizáciu. Pre pacienta, ktorému sa pri kontrolnom odbere mierne zvýši kaliémia, má liečba iné dôsledky ako pre pacienta, ktorý pre hyperkaliémiu opakovane potrebuje neodkladnú starostlivosť. Jediný súhrnný údaj o výskyte hyperkaliémie tento rozdiel zakrýva.</p>
<h2>Prečo treba brať vážne aj nepravdepodobný výsledok</h2>
<p>Pomer hazardov úmrtia zo všetkých príčin dosiahol 2,30 s 95 % intervalom spoľahlivosti od 1,36 do 3,90 (p = 0,001). Autori pripisujú veľkosť rozdielu predovšetkým pretrvávajúcemu skresleniu po párovaní. Závažnosť kongescie, funkčná zdatnosť alebo rýchlosť predchádzajúceho zhoršovania zdravotného stavu sa nemusia dať spoľahlivo rekonštruovať zo štruktúrovaných záznamov. Tie isté okolnosti mohli vplývať aj na výskyt akútneho poškodenia obličiek. [1]</p>
<p>V protokole analýzy sa ako negatívny kontrolný ukazovateľ uvádza infekcia močových ciest. Výsledok preň abstrakt neuvádza. Samotné naplánovanie takejto kontroly preto nemôžeme považovať za dôkaz, že sa skupiny podarilo vyrovnať vo všetkých prognosticky dôležitých vlastnostiach. [1]</p>
<h2>Čo vieme z randomizovaných štúdií</h2>
<p>V štúdii FINEARTS-HF mali pacienti ejekčnú frakciu ľavej komory najmenej 40 %. Pri mediáne sledovania 32 mesiacov zaznamenali pri finerenóne 1 083 udalostí u 624 z 3 003 pacientov a pri placebe 1 283 udalostí u 719 z 2 998 pacientov. Počítali sa aj opakované zhoršenia srdcového zlyhávania a kardiovaskulárne úmrtia. Pomer mier výskytu bol 0,84 s 95 % intervalom spoľahlivosti od 0,74 do 0,95. Pri samotnej kardiovaskulárnej mortalite bol pomer hazardov 0,93 s intervalom od 0,78 do 1,11. Kombinovaný výsledok teda nemožno pripísať preukázanému poklesu mortality. [2]</p>
<p>Do štúdie TOPCAT zaradili pacientov s ejekčnou frakciou najmenej 45 %. Pri priemernom sledovaní 3,3 roka zaznamenali kardiovaskulárne úmrtie, úspešne resuscitovanú zástavu obehu alebo hospitalizáciu pre srdcové zlyhávanie u 18,6 % pacientov pri spironolaktóne a u 20,4 % pri placebe. Pomer hazardov bol 0,89 s 95 % intervalom spoľahlivosti od 0,77 do 1,04. Hyperkaliémiu zaznamenali u 18,7 % oproti 9,1 %. [3]</p>
<p>Rozdiel v definícii ukazovateľov, počítaní opakovaných príhod aj výbere pacientov bráni tomu, aby sme jednoduchým porovnaním oboch odhadov zoradili lieky podľa účinnosti. Aj finerenón zvyšoval oproti placebu riziko hyperkaliémie. V štúdii FIDELIO-DKD u pacientov s diabetom a chronickou chorobou obličiek viedla hyperkaliémia k ukončeniu liečby u 2,3 % pri finerenóne a u 0,9 % pri placebe. Ide o vysadenie lieku pre hyperkaliémiu, užší ukazovateľ ako samotný výskyt hyperkaliémie v štúdii TOPCAT. [2, 4]</p>
<p>Pre nefrológa je výsledok z TriNetX podnetom venovať pri výbere liečby pozornosť predchádzajúcej hyperkaliémii, funkcii obličiek a okolnostiam, za ktorých sa liek pridáva. Z tejto analýzy nemožno odôvodniť plošnú zámenu dobre tolerovanej liečby ani sľubovať pacientovi nižšiu mortalitu. Na porovnanie oboch liekov potrebujeme rovnaký dôvod na ich podanie, rovnaké sledovanie od prvého dňa a náhodné pridelenie liečby.</p>
<h2>Literatúra a ďalšie zdroje</h2>
<ol>
<li><small><em>Ibrahim Kamel, Mohamed Doma, Ahmed Mahmoud, Adham Ramadan, Angus Cuthbert, Sadaf Esteghamati, Ann Pittier, Harold Dietzius. Finerenone Versus Spironolactone in Heart Failure With Preserved Ejection Fraction, Chronic Kidney Disease, and Type 2 Diabetes: A Real-World Comparison. The American Journal of Cardiology. 2026, publikované online. <a href="https://doi.org/10.1016/j.amjcard.2026.12.034" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.amjcard.2026.12.034</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43243169/" target="_blank" rel="noopener noreferrer">PubMed 43243169</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0002914926007915" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Scott D Solomon, John J V McMurray, Muthiah Vaduganathan, Brian Claggett, Pardeep S Jhund, Akshay S Desai, Alasdair D Henderson, Carolyn S P Lam, Bertram Pitt, Michele Senni, Sanjiv J Shah, Adriaan A Voors, Faiez Zannad, Imran Zainal Abidin, Marco Antonio Alcocer-Gamba, John J Atherton, Johann Bauersachs, Ma Chang-Sheng, Chern-En Chiang, Ovidiu Chioncel, Vijay Chopra, Josep Comin-Colet, Gerasimos Filippatos, Cândida Fonseca, Grzegorz Gajos, Sorel Goland, Eva Goncalvesova, Seokmin Kang, Tzvetana Katova, Mikhail N Kosiborod, Gustavs Latkovskis, Alex Pui-Wai Lee, Gerard C M Linssen, Guillermo Llamas-Esperón, Vyacheslav Mareev, Felipe A Martinez, Vojtěch Melenovský, Béla Merkely, Savina Nodari, Mark C Petrie, Clara Inés Saldarriaga, Jose Francisco Kerr Saraiva, Naoki Sato, Morten Schou, Kavita Sharma, Richard Troughton, Jacob A Udell, Heikki Ukkonen, Orly Vardeny, Subodh Verma, Dirk von Lewinski, Leonid Voronkov, Mehmet Birhan Yilmaz, Shelley Zieroth, James Lay-Flurrie, Ilse van Gameren, Flaviana Amarante, Peter Kolkhof, Prabhakar Viswanathan, FINEARTS-HF Committees and Investigators. Finerenone in Heart Failure with Mildly Reduced or Preserved Ejection Fraction. The New England Journal of Medicine. 2024, 391 (16), 1475 až 1485. <a href="https://doi.org/10.1056/NEJMoa2407107" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2407107</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39225278/" target="_blank" rel="noopener noreferrer">PubMed 39225278</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2407107" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Bertram Pitt, Marc A Pfeffer, Susan F Assmann, Robin Boineau, Inder S Anand, Brian Claggett, Nadine Clausell, Akshay S Desai, Rafael Diaz, Jerome L Fleg, Ivan Gordeev, Brian Harty, John F Heitner, Christopher T Kenwood, Eldrin F Lewis, Eileen O'Meara, Jeffrey L Probstfield, Tamaz Shaburishvili, Sanjiv J Shah, Scott D Solomon, Nancy K Sweitzer, Song Yang, Sonja M McKinlay, TOPCAT Investigators. Spironolactone for heart failure with preserved ejection fraction. The New England Journal of Medicine. 2014, 370 (15), 1383 až 1392. <a href="https://doi.org/10.1056/NEJMoa1313731" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa1313731</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/24716680/" target="_blank" rel="noopener noreferrer">PubMed 24716680</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa1313731" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>George L Bakris, Rajiv Agarwal, Stefan D Anker, Bertram Pitt, Luis M Ruilope, Peter Rossing, Peter Kolkhof, Christina Nowack, Patrick Schloemer, Amer Joseph, Gerasimos Filippatos, FIDELIO-DKD Investigators. Effect of Finerenone on Chronic Kidney Disease Outcomes in Type 2 Diabetes. The New England Journal of Medicine. 2020, 383 (23), 2219 až 2229. <a href="https://doi.org/10.1056/NEJMoa2025845" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2025845</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33264825/" target="_blank" rel="noopener noreferrer">PubMed 33264825</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2025845" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$suppressNewsletter = true;
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'suppress_newsletter' => $suppressNewsletter,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_finerenon-spironolakton-zachovana-ejekcna-frakcia-diabetes_article',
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
