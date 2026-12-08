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
    'title' => 'Aplázia červenej rady po erytropoetíne: pegmolesatid a takrolimus',
    'slug' => 'aplazia-cervenej-rady-pegmolesatid-peritonealna-dialyza',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Kazuistika opisuje pacientku na peritoneálnej dialýze s refraktérnou apláziou červenej rady, u ktorej po pegmolesatide a takrolime stúpol hemoglobín za tri mesiace z 5,1 na 9,0 g/dl.',
    'content' => <<<'HTML'
<p>Čínski autori opísali 56-ročnú pacientku na peritoneálnej dialýze, u ktorej po šiestich mesiacoch liečby rekombinantným ľudským erytropoetínom vznikla čistá aplázia červenej rady (PRCA) s hemoglobínom 5,1 g/dl a závislosťou od transfúzií. Anémia neodpovedala na inhibítory prolylhydroxylázy faktora indukovaného hypoxiou ani na cyklosporín s prednizónom. Po prechode na pegmolesatid v dávke 4 mg každé štyri týždne a na imunosupresiu takrolimom stúpol hemoglobín za tri mesiace na 9,0 g/dl. [1] Ide o jedno kazuistické pozorovanie, z ktorého nemožno odvodiť účinnosť postupu.</p>
<figure><img src="img/aplazia-cervenej-rady-pegmolesatid-peritonealna-dialyza.jpg" width="1600" height="1000" loading="lazy" alt="Náter kostnej drene s prevahou bielych krviniek a megakaryocytmi v mikroskopickom zobrazení."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Aplázia červenej rady pri liečbe erytropoetínom</h2>
<p>Čistá aplázia červenej rady sprostredkovaná protilátkami je zriedkavá, no závažná komplikácia liečby látkami stimulujúcimi erytropoézu (ESA). Neutralizujúce protilátky namierené proti rekombinantnému erytropoetínu skrížene reagujú aj s endogénnym erytropoetínom, takže erytropoéza sa takmer zastaví. Casadevall a spolupracovníci v roku 2002 opísali 13 pacientov s CKD, u ktorých vznikla PRCA s neutralizujúcimi protilátkami proti erytropoetínu počas liečby rekombinantným erytropoetínom. [2]</p>
<p>Typickým obrazom je náhly a ťažký pokles hemoglobínu napriek liečbe, retikulocytopénia a v kostnej dreni takmer chýbajúce prekurzory červenej rady pri zachovanej bielej a doštičkovej rade. Diagnózu potvrdzuje dôkaz neutralizujúcich protilátok. Liečba spočíva v okamžitom vysadení ESA, imunosupresii a v podpore transfúziami. Hlavným problémom je, ako zabezpečiť erytropoézu, kým protilátky pretrvávajú, keďže akákoľvek molekula odvodená od erytropoetínu je pre ne cieľom.</p>
<h2>Prečo agonista bez podobnosti s erytropoetínom</h2>
<p>Riešenie ponúkajú peptidové agonisty erytropoetínového receptora, ktoré receptor aktivujú, ale štruktúrou sa erytropoetínu nepodobajú. Protilátky proti erytropoetínu ich preto nerozpoznajú. Prvým takým liekom bol peginesatid. Macdougall a spolupracovníci ho podávali 14 pacientom s PRCA sprostredkovanou protilátkami: priemerný hemoglobín stúpol z 9,0 na 11,4 g/dl a 13 zo 14 pacientov prestalo potrebovať transfúzie. U jedného pacienta vznikli protilátky proti samotnému peginesatidu. [3]</p>
<p>Peginesatid bol neskôr stiahnutý z trhu. Vo februári 2013 ho výrobca stiahol po hláseniach závažných, niekedy smrteľných reakcií z precitlivenosti. [4] Táto skúsenosť je dôležitá pri hodnotení každého ďalšieho peptidového agonistu.</p>
<p>Pegmolesatid je pegylovaný peptid napodobňujúci účinok erytropoetínu, rovnako bez štrukturálnej homológie s endogénnym erytropoetínom. [1] V randomizovanom skúšaní 3. fázy u 372 pacientov s anémiou pri CKD na dialýze, randomizovaných v pomere 2 : 1, bol pegmolesatid noninferiórny voči epoetínu alfa: rozdiel v zmene hemoglobínu bol 0,29 g/dl (95 % CI od 0,11 do 0,47). Skúšanie financoval výrobca. [5] Podľa autorov kazuistiky je pegmolesatid schválený na liečbu anémie pri CKD v Číne. [1]</p>
<h2>Priebeh kazuistiky</h2>
<p>Pacientka s hypertenznou nefropatiou na udržiavacej peritoneálnej dialýze mala po šiestich mesiacoch liečby rekombinantným erytropoetínom hemoglobín 5,1 g/dl a bola závislá od transfúzií. Retikulocyty tvorili 0,2 % a biopsia kostnej drene ukázala izolovanú hypopláziu červenej rady s 0,5 % erytroidných prekurzorov. Autori to považovali za potvrdenie PRCA. [1] Abstrakt neuvádza, či bola vyšetrená prítomnosť neutralizujúcich protilátok proti erytropoetínu.</p>
<p>Inhibítory prolylhydroxylázy faktora indukovaného hypoxiou (HIF-PHI), ktoré zvyšujú tvorbu endogénneho erytropoetínu, nepomohli. To je pri PRCA sprostredkovanej protilátkami očakávateľné, keďže protilátky neutralizujú aj vlastný erytropoetín. Nepomohla ani úvodná imunosupresia cyklosporínom A a prednizónom. Po prechode na pegmolesatid 4 mg každé štyri týždne a na imunosupresiu založenú na takrolime stúpol hemoglobín do troch mesiacov z 5,1 na 9,0 g/dl a retikulocyty na 2,8 %. Ťažkosti pacientky výrazne ustúpili. [1]</p>
<h2>Ako výsledok čítať</h2>
<p>Kazuistika ukazuje biologicky zrozumiteľný postup, no nedovoľuje oddeliť účinok jednotlivých zložiek liečby. Takrolimus mohol sám znížiť tvorbu protilátok a obnovenie erytropoézy mohlo nastať aj bez pegmolesatidu. Aj opačný prípad je možný. Bez dôkazu protilátok proti erytropoetínu nie je istý ani imunitný mechanizmus aplázie. Pozorovanie trvalo tri mesiace a abstrakt neuvádza nežiaduce účinky ani ďalší priebeh.</p>
<p>Hemoglobín 9,0 g/dl je výrazné zlepšenie oproti 5,1 g/dl, stále však ide o anémiu. Rozhodujúce bude, či odpoveď pretrvá, či pacientka zostane bez transfúzií a či nevzniknú protilátky proti pegmolesatidu, ako sa to pri peginesatide stalo u jedného zo 14 pacientov. [3]</p>
<h2>Význam pre prax</h2>
<p>Pre slovenskú prax je pozorovanie skôr informáciou o vývoji než návodom, keďže autori uvádzajú schválenie pegmolesatidu v Číne. Pripomína však základné princípy pri podozrení na PRCA počas liečby ESA. Patrí k nim včasné rozpoznanie pri náhlom poklese hemoglobínu s retikulocytopéniou, vyšetrenie kostnej drene a protilátok proti erytropoetínu, okamžité vysadenie všetkých ESA a imunosupresia. Pri pretrvávajúcich protilátkach je potrebné uvažovať o liečbe, ktorá protilátkami nie je ovplyvnená.</p>
<h2>Záver</h2>
<p>U pacientky na peritoneálnej dialýze s refraktérnou apláziou červenej rady po erytropoetíne viedla kombinácia pegmolesatidu a takrolimu za tri mesiace k vzostupu hemoglobínu z 5,1 na 9,0 g/dl. Ide o jeden prípad bez kontroly, s krátkym sledovaním a bez údajov o protilátkach v abstrakte. Pozorovanie je v súlade so skúsenosťou s peptidovými agonistami erytropoetínového receptora pri PRCA, ale nepreukazuje účinnosť ani bezpečnosť postupu.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Jia Wen, Sijia Li, Suijing Wu, Shuangxin Liu, Xingchen Zhao. Successful management of refractory pure red cell aplasia with pegmolesatide and tacrolimus in a patient on peritoneal dialysis. J Nephrol. 2026;39(9):1937-1941. <a href="https://pubmed.ncbi.nlm.nih.gov/43137044/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/joneph/aajag198" target="_blank" rel="noopener noreferrer">DOI 10.1093/joneph/aajag198</a> · <a href="https://academic.oup.com/joneph/article/39/9/1937/9190633" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Nicole Casadevall, Joelle Nataf, Beatrice Viron, Amir Kolta, Jean-Jacques Kiladjian, Philippe Martin-Dupont, Patrick Michaud, Thomas Papo, Valerie Ugo, Irene Teyssandier, Bruno Varet, Patrick Mayeux. Pure red-cell aplasia and antierythropoietin antibodies in patients treated with recombinant erythropoietin. N Engl J Med. 2002;346(7):469-75. <a href="https://pubmed.ncbi.nlm.nih.gov/11844847/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa011931" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa011931</a> · <a href="https://www.nejm.org/doi/abs/10.1056/NEJMoa011931" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Iain C Macdougall, Jerome Rossert, Nicole Casadevall, Richard B Stead, Anne-Marie Duliege, Marc Froissart, Kai-Uwe Eckardt. A peptide-based erythropoietin-receptor agonist for pure red-cell aplasia. N Engl J Med. 2009;361(19):1848-55. <a href="https://pubmed.ncbi.nlm.nih.gov/19890127/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa074037" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa074037</a> · <a href="https://www.nejm.org/doi/abs/10.1056/NEJMoa074037" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Ping Zhang, Yan Jiang, Chunping Xu, Linghui Zhou, Hongguang Zheng, Deqiong Xie, Minghao Guo, Xiangyang Huang, Guoyuan Lu, Hongli Jiang, Hongyu Qiu, Bicheng Liu, Shaomei Li, Qinkai Chen, Yu&#x27;ou Xia, Bengui Sun, Xiao Yang, Shiying Zhang, Shutong Du, Mindan Sun, Menghua Chen, Aimin Zhong, Xiaoling Wang, Zhanzheng Zhao, Hua Zhou, Guisen Li, Yueqin Ren, Qun Luo, Aicheng Yang, Ping Luo, Shuifu Tang, Chengyun Xu, Qin Wang, Xiaoxia Wang, Tiekun Yan, Wei He, Shuguang Qin, Weili Zhang, Lu Lv, Cheng Wang, Hong Liu, Jing Li, Qiong Wu, Chao Pan, Chuan Li, Liangliang He, Jianghua Chen. Pegmolesatide for the treatment of anemia in patients undergoing dialysis: a randomized clinical trial. EClinicalMedicine. 2023;65:102273. <a href="https://pubmed.ncbi.nlm.nih.gov/37954906/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.eclinm.2023.102273" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.eclinm.2023.102273</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2589537023004509" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Eric D Weinhandl, David T Gilbertson, Allan J Collins, Robert N Foley. Relative safety of peginesatide and epoetin alfa. Pharmacoepidemiol Drug Saf. 2014;23(10):1003-11. <a href="https://pubmed.ncbi.nlm.nih.gov/24905967/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1002/pds.3655" target="_blank" rel="noopener noreferrer">DOI 10.1002/pds.3655</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1002/pds.3655" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'aplazia-cervenej-rady-pegmolesatid-peritonealna-dialyza',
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
