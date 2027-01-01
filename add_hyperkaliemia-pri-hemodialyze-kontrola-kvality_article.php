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
    'title' => 'Opakovaná hyperkaliémia pri hemodialýze a hodnotenie kvality starostlivosti',
    'slug' => 'hyperkaliemia-pri-hemodialyze-kontrola-kvality',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Úspešná úprava kaliémie pred hemodialýzou a prevencia kardiovaskulárnych príhod sú dva rozdielne ciele. Pri hodnotení výsledkov strediska záleží aj na tom, kedy sa odobrala krv.',
    'content' => <<<'HTML'
<p>Dva odbery krvi pred hemodialýzou u toho istého pacienta môžu viesť k odlišnému záveru o účinnosti liečby hyperkaliémie. Jeden urobíme po dlhom medzidialyzačnom intervale, druhý pred nasledujúcou dialýzou v tom istom týždni. Ak v zázname chýba údaj o predchádzajúcej dialýze, pri pohľade na výsledky zoradené podľa dátumu sa podstatná okolnosť ľahko stratí.</p>
<p>Čínske usmernenie o kvalite starostlivosti pri hyperkaliémii u hemodialyzovaných pacientov z decembra 2026 spája diagnostiku, prevenciu a liečbu s dlhodobým sledovaním a hodnotením kvality. Dostupný anglický abstrakt opisuje tieto oblasti, konkrétne ukazovatele, rozhodovacie hranice ani predpis zloženia dialyzačného roztoku však neuvádza. Na klinickú otázku, čo má zmysel sledovať v dialyzačnom stredisku, možno odpovedať aj porovnaním troch prác s rôznymi cieľmi. [1]</p>
<figure><img src="img/hyperkaliemia-pri-hemodialyze-kontrola-kvality.webp" width="1600" height="1000" alt="Skúmavka s oddelenou plazmou na vyšetrenie kaliémie v dialyzačnom stredisku." loading="lazy"></figure>
<h2>Kedy sa hyperkaliémia opakuje</h2>
<p>V stredisku môžeme spočítať odbery s vysokou kaliémiou alebo pacientov, u ktorých sa vysoká hodnota vyskytla aspoň raz. Ak má pacient opakovane zvýšenú kaliémiu a preto ho častejšie kontrolujeme, v prvom výpočte nadobudne väčšiu váhu. Druhý výpočet zas nerozlíši osamotenú odchýlku od pravidelného opakovania po každom dlhom intervale.</p>
<p>Pri rozbore opakovaných nálezov sa preto oplatí zaradiť výsledky k jednotlivým dialýzam. Aká dlhá bola prestávka? Absolvoval pacient predchádzajúcu dialýzu v celom rozsahu? Išlo o plánovaný odber alebo o kontrolu po predchádzajúcom vysokom výsledku? Zmenil sa medzi odbermi predpis dialýzy alebo liečba? Pri každom z týchto údajov sa dá spätne overiť, či boli odbery pred liečebným zásahom a po ňom porovnateľné.</p>
<p>Vhodným príkladom presnej definície odpovede je štúdia DIALIZE. Jej autori vopred určili, v ktorý deň dialyzačného cyklu budú odoberať krv, koľkokrát sa má výsledok zopakovať a ako naložia so situáciou, keď bolo potrebné kaliémiu urgentne znížiť. [2]</p>
<h2>Opakovane dosiahnutá kaliémia v štúdii DIALIZE</h2>
<p>V dvojito zaslepenej randomizovanej štúdii fázy 3b sledovali 196 dospelých s hyperkaliémiou pred hemodialýzou, ktorí sa dialyzovali trikrát týždenne. V nedialyzačné dni dostávali liek viažuci draslík v tráviacom trakte (hydrát sodno-zirkoničitej soli kyseliny kremičitej) alebo placebo. Po úvodnom období úpravy dávky nasledovali štyri týždne hodnotenia pri stabilnej dávke. [2, 5]</p>
<p>Podmienkou odpovede bola kaliémia od 4,0 do 5,0 mmol/l pred dialýzou najmenej pri troch zo štyroch kontrol po dlhom medzidialyzačnom intervale. Pacient zároveň nesmel potrebovať urgentný zásah na zníženie kaliémie. Kritériá splnilo 41,2 % z 97 pacientov v skupine s účinnou látkou a 1,0 % z 99 pacientov pri placebe (p &lt; 0,001). [2]</p>
<p>Výsledok je presvedčivý pre takto vymedzenú laboratórnu odpoveď. Samotné rozmedzie použité na vyhodnotenie účinnosti lieku však nemožno prebrať ako záväzný ukazovateľ kvality pre všetkých hemodialyzovaných pacientov. Zmena čo i len jednej podmienky, napríklad zaradenie všetkých odberov bez ohľadu na dĺžku intervalu, by zmenila význam čitateľa aj menovateľa.</p>
<h2>Čo ukázalo sledovanie klinických príhod</h2>
<p>Štúdia DIALIZE-Outcomes posunula otázku od kaliémie ku klinickým následkom. Zaradili do nej 2 690 pacientov liečených hemodialýzou trikrát týždenne s kaliémiou pred dialýzou najmenej 5,5 mmol/l. Primárny ukazovateľ zahŕňal náhlu srdcovú smrť, cievnu mozgovú príhodu a hospitalizáciu, zákrok alebo ošetrenie na urgentnom príjme pre arytmiu. [3]</p>
<p>Takúto príhodu zaznamenali u 119 pacientov v každej skupine, čo zodpovedalo 8,8 % pri účinnej liečbe a 8,9 % pri placebe. Pomer hazardov bol 0,98 s 95 % intervalom spoľahlivosti od 0,76 do 1,26. Po dvanástich mesiacoch pritom udržanie normokaliémie dosiahlo podľa autorov 74,0 % oproti 47,0 % hodnotených pacientov. Hypokaliémiu hlásili u 3,0 % oproti 1,4 %. [3]</p>
<p>Skúšanie sa skončilo predčasne. Výskyt príhod dosiahol len približne tretinu predpokladanej hodnoty a veľa účastníkov prerušilo užívanie skúšaného lieku. Interval spoľahlivosti preto pripúšťa aj podstatné zníženie, aj zvýšenie hazardu. Výsledok nepotvrdil očakávaný účinok na kardiovaskulárne príhody. Rovnako z neho nemožno vyvodiť, že dlhodobá kontrola kaliémie nemá klinický význam. [3]</p>
<h2>Má sa zmeniť koncentrácia draslíka v dialyzačnom roztoku?</h2>
<p>Znížením koncentrácie draslíka v dialyzačnom roztoku sa pri rovnakej kaliémii na začiatku výkonu zväčší koncentračný rozdiel medzi krvou a roztokom. Tento rozdiel ovplyvňuje presun draslíka počas dialýzy. Hodnota pred nasledujúcou dialýzou však zachytáva aj to, čo sa dialo po skončení výkonu. Odpoveď na jednu z týchto otázok nenahrádza odpoveď na druhú. [4]</p>
<p>V medzinárodnej prospektívnej štúdii Dialysis Outcomes and Practice Patterns Study porovnali predpis dialyzačného roztoku s koncentráciou draslíka 3 a 2 mEq/l. Analýza zahŕňala 55 183 pacientov z 20 krajín. Pri vyššej oproti nižšej koncentrácii bol upravený pomer hazardov úmrtia 0,96 s 95 % intervalom spoľahlivosti od 0,91 do 1,01. Pri kombinácii hospitalizácie pre arytmiu a náhlej smrti bol 0,98 s intervalom od 0,88 do 1,08. [4]</p>
<p>K dispozícii bol predpis pri vstupe do štúdie. Chýbalo overenie skutočne použitej koncentrácie aj hodnota kaliémie po dialýze. Lekár navyše mohol zvoliť nižšiu koncentráciu práve u ľudí s opakovanou hyperkaliémiou. Z podobných výsledkov v observačnom súbore preto nemožno odvodiť zameniteľnosť oboch roztokov u každého pacienta. [4]</p>
<h2>Predpis roztoku, priebeh výkonu a nasledujúci odber</h2>
<p>V štúdii Dialysis Outcomes and Practice Patterns Study sa s každým zvýšením predpísanej koncentrácie draslíka v dialyzačnom roztoku o 1 mEq/l spájala predialyzačná kaliémia vyššia v priemere o 0,09 mEq/l s 95 % intervalom spoľahlivosti od 0,05 do 0,14 mEq/l. Tento malý rozdiel medzi skupinami nevypovedá o tom, ako rýchlo klesala kaliémia konkrétnemu pacientovi počas úvodnej časti dialýzy. [4]</p>
<p>Ak sa pri hodnotení pracoviska obmedzíme na výsledky pred dialýzou, uniknú nám prípadné nízke hodnoty po jej skončení. Ak si vyberieme iba odbery u pacientov s ťažkosťami počas výkonu, zase nebudeme vedieť, ako často sa odchýlka vyskytovala bez príznakov. Pri každej miestnej analýze preto treba oddeliť rutinne získané údaje od vyšetrení, ktoré si vyžiadal klinický stav.</p>
<p>Aj v štúdii DIALIZE sa sledovalo, koľko pacientov potrebovalo záchrannú liečbu na zníženie kaliémie. Pri účinnej liečbe to bolo 2,1 % a pri placebe 5,1 %. Závažné nežiaduce udalosti hlásili u 7 % a 8 % účastníkov v rovnakom poradí. Pri malom súbore a krátkom období pozorovania tieto údaje nestačia na posúdenie zriedkavých komplikácií. Ukazujú však, aké údaje sa oplatí zaznamenávať spolu s výsledkom odberu. [2]</p>
<h2>Ako by sa dal zhodnotiť vlastný postup</h2>
<p>Pri miestnom hodnotení možno oddeliť plánované odbery po dlhom intervale od dodatočných kontrol a urgentných vyšetrení. Pri opakovaných vysokých hodnotách má význam zistiť, či sa zdokumentoval predchádzajúci priebeh dialýzy, aký zásah nasledoval a kedy sa overil jeho účinok. Osobitnú pozornosť si zaslúžia pacienti, u ktorých sa po zmene predpisu alebo liečby objavila hypokaliémia. Ide o návrh miestneho rozboru, konkrétne pravidlá čínskeho dokumentu z abstraktu nepoznáme. [1]</p>
<p>Klinické príhody treba viesť oddelene. Pokles podielu vysokých výsledkov po zavedení určitého postupu môže znamenať lepšiu kontrolu kaliémie. Tvrdenie, že sme tým predišli hospitalizáciám pre arytmiu, by si vyžadovalo sledovať aj tieto hospitalizácie, čas v riziku a zmeny v zložení liečenej populácie. Práve rozdiel medzi výsledkami dvoch randomizovaných skúšaní ukazuje, prečo záleží na tom, čo si zvolíme za mieru úspechu. [2, 3]</p>
<h2>Literatúra a ďalšie zdroje</h2>
<ol>
<li><small><em>Chinese Nephrologist Association, Nephrology Committee of Chinese Association of Integrative Medicine, Working Group on Quality Management and Control Guideline for Hyperkalemia in Patients Undergoing Hemodialysis. [Guideline for the quality management and control of hyperkalemia in patients undergoing hemodialysis (2026 edition)]. Zhonghua Yi Xue Za Zhi. 2026, 106 (48), 5419 až 5443. <a href="https://doi.org/10.3760/cma.j.cn112137-20261020-02419" target="_blank" rel="noopener noreferrer">DOI 10.3760/cma.j.cn112137-20261020-02419</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43255060/" target="_blank" rel="noopener noreferrer">PubMed 43255060</a> · <a href="https://www.yiigle.com/LinkIn.do?linkin_type=DOI&amp;DOI=10.3760/cma.j.cn112137-20261020-02419" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Steven Fishbane, Martin Ford, Masafumi Fukagawa, Kieran McCafferty, Anjay Rastogi, Bruce Spinowitz, Konstantin Staroselskiy, Konstantin Vishnevskiy, Vera Lisovskaja, Ayman Al-Shurbaji, Nicolas Guzman, Sunil Bhandari. A Phase 3b, Randomized, Double-Blind, Placebo-Controlled Study of Sodium Zirconium Cyclosilicate for Reducing the Incidence of Predialysis Hyperkalemia. Journal of the American Society of Nephrology. 2019, 30 (9), 1723 až 1733. <a href="https://doi.org/10.1681/ASN.2019050450" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.2019050450</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31201218/" target="_blank" rel="noopener noreferrer">PubMed 31201218</a> · <a href="https://www.ovid.com/10.1681/ASN.2019050450" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Steven Fishbane, Laura M Dember, Michel Jadoul, Csaba P Kovesdy, Nicolas Guzman, George Kordzakhia, Vera Lisovskaja, Priya Sekar, Peter Wessman, Ayman Al-Shurbaji, Charles A Herzog. The randomized DIALIZE-Outcomes trial evaluated sodium zirconium cyclosilicate in hemodialysis. Kidney International. 2025, 108 (4), 686 až 694. <a href="https://doi.org/10.1016/j.kint.2025.06.016" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2025.06.016</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40618849/" target="_blank" rel="noopener noreferrer">PubMed 40618849</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253825005095" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Angelo Karaboyas, Jarcy Zee, Steven M Brunelli, Len A Usvyat, Daniel E Weiner, Franklin W Maddux, Allen R Nissenson, Michel Jadoul, Francesco Locatelli, Wolfgang C Winkelmayer, Friedrich K Port, Bruce M Robinson, Francesca Tentori. Dialysate Potassium, Serum Potassium, Mortality, and Arrhythmia Events in Hemodialysis: Results From the Dialysis Outcomes and Practice Patterns Study (DOPPS). American Journal of Kidney Diseases. 2017, 69 (2), 266 až 277. <a href="https://doi.org/10.1053/j.ajkd.2016.09.015" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2016.09.015</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/27866964/" target="_blank" rel="noopener noreferrer">PubMed 27866964</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638616305601" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Európska agentúra pre lieky. Lokelma. Súhrn charakteristických vlastností lieku, časti 2 a 5.1. <a href="https://www.ema.europa.eu/sk/documents/product-information/lokelma-epar-product-information_sk.pdf" target="_blank" rel="noopener noreferrer">Slovenské znenie (PDF)</a></em></small></li>
</ol>
HTML,
]];

$suppressNewsletter = true;
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'suppress_newsletter' => $suppressNewsletter,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_hyperkaliemia-pri-hemodialyze-kontrola-kvality_article',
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
