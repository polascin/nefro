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
    'title' => 'Choroba anti-GBM v tureckom registri TSN-GOLD',
    'slug' => 'choroba-anti-gbm-turecky-register-tsn-gold',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Register 47 pacientov s chorobou anti-GBM zaznamenal alveolárne krvácanie u 42,6 %, zlyhanie obličiek u 25,5 % a úmrtie u 19,1 %. Najlepším prediktorom zlyhania obličiek bol vstupný kreatinín.',
    'content' => <<<'HTML'
<p>Turecký multicentrický register TSN-GOLD opisuje 47 pacientov s chorobou s protilátkami proti glomerulovej bazálnej membráne (anti-GBM) liečených v 22 centrách v rokoch 2005 až 2023. Takmer polovica mala alveolárne krvácanie, štvrtina dospela k zlyhaniu obličiek a 19,1 % zomrelo, najmä na pľúcne krvácanie. Najlepším jednotlivým prediktorom zlyhania obličiek bol vstupný kreatinín. [1]</p>
<figure><img src="img/choroba-anti-gbm-turecky-register-tsn-gold.jpg" width="1600" height="1000" loading="lazy" alt="Glomerulus s polmesiačikom v Bowmanovom priestore v histologickom reze."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Choroba, pri ktorej rozhodujú dni</h2>
<p>Choroba anti-GBM je zriedkavá vaskulitída malých ciev postihujúca glomerulové a pľúcne kapiláry. Spôsobujú ju autoprotilátky proti reťazcu α3 kolagénu typu IV, typicky s rýchlo progresívnou glomerulonefritídou a približne v polovici prípadov s pľúcnym krvácaním. Diagnóza stojí na lineárnych depozitoch IgG pozdĺž glomerulovej bazálnej membrány v biopsii, na cirkulujúcich protilátkach alebo na oboch. [2]</p>
<p>Neliečená choroba bývala rýchlo smrteľná. Plazmaferéza spolu s cyklofosfamidom a glukokortikoidmi prognózu zlepšila, najmä u pacientov, ktorí pri diagnóze ešte nepotrebovali dialýzu. [2] Klasická londýnska séria 71 pacientov ukázala, ako silno výsledok závisí od funkcie obličiek pri začiatku liečby: pri kreatiníne pod 500 µmol/l bolo renálne prežívanie po roku 95 %, pri závislosti od dialýzy iba 8 %. Všetci pacienti, ktorí potrebovali okamžitú dialýzu a mali v biopsii 100 % polmesiačikov, zostali na dialýze. [3]</p>
<h2>Metodika registra</h2>
<p>Uk a spolupracovníci retrospektívne analyzovali pacientov z registra glomerulových chorôb Tureckej nefrologickej spoločnosti (TSN-GOLD). Podmienkou zaradenia bolo lineárne ukladanie IgG v biopsii obličky alebo prítomnosť cirkulujúcich protilátok anti-GBM. Primárnym ukazovateľom bolo zlyhanie obličiek. Renálne prežívanie hodnotili Kaplanovou-Meierovou metódou, prediktory logistickou regresiou a analýzou ROC (receiver operating characteristic). [1]</p>
<h2>Výsledky</h2>
<p>Priemerný vek bol 40 ± 18 rokov a 66,0 % tvorili muži. Najčastejšou formou prezentácie bol nefritický syndróm (72,3 %), alveolárne krvácanie malo 42,6 % pacientov. Priemerný vstupný kreatinín bol 4,71 ± 3,1 mg/dl (približne 416 µmol/l) a medián proteinúrie 1,9 g za 24 hodín. [1]</p>
<p>Cirkulujúce protilátky anti-GBM sa zistili u 68,0 % pacientov a 12,8 % malo súčasne protilátky proti cytoplazme neutrofilov (ANCA). V 39 biopsiách bol medián podielu glomerulov s polmesiačikmi 72 % (interkvartilové rozpätie od 55 do 90). Imunosupresiu dostalo 93,6 % a plazmaferézu 70,2 % pacientov. [1]</p>
<p>Počas sledovania 47,1 ± 36 mesiacov dospelo k zlyhaniu obličiek 25,5 % pacientov a 19,1 % zomrelo. Renálne prežívanie bolo horšie pri alveolárnom krvácaní a u séronegatívnych pacientov, rozdiel však nebol štatisticky významný (p = 0,066 a p = 0,132). Vstupný kreatinín predpovedal zlyhanie obličiek s plochou pod krivkou 0,77 (95 % CI od 0,60 do 0,94). [1]</p>
<h2>Ako výsledky zaradiť</h2>
<p>Register potvrdzuje známy obraz: o osude obličky rozhoduje najmä to, v akom štádiu sa liečba začne. Podiel pacientov so zlyhaním obličiek (25,5 %) je nižší, než by sa dalo čakať pri mediáne 72 % polmesiačikov. Môže to súvisieť so zložením súboru, s neúplnými údajmi o dialyzačnej závislosti pri diagnóze alebo s definíciou ukazovateľa; abstrakt túto otázku nerieši.</p>
<p>Dvojitá pozitivita ANCA a anti-GBM (12,8 %) má praktický význam. V európskej kohorte so 37 dvojito pozitívnymi pacientmi mala táto skupina znaky oboch chorôb: vyšší vek a dlhšie trvanie príznakov ako pri vaskulitíde ANCA, no ťažké postihnutie obličiek a časté pľúcne krvácanie ako pri chorobe anti-GBM. Dvojito pozitívni pacienti sa častejšie zotavili z dialyzačnej závislosti, ale zhruba polovica preživších mala počas sledovania relaps. Pri izolovanej chorobe anti-GBM relaps nezaznamenali. [4]</p>
<h2>Čo odporúčajú usmernenia</h2>
<p>Odporúčanie KDIGO (Kidney Disease: Improving Global Outcomes) z roku 2021 pre glomerulové choroby odporúča začať liečbu cyklofosfamidom, glukokortikoidmi a plazmaferézou bez odkladu, pri vysokom klinickom podozrení aj pred potvrdením diagnózy. Výnimkou sú pacienti závislí od dialýzy so 100 % polmesiačikov alebo s rozsiahlou globálnou sklerózou v biopsii a bez pľúcneho krvácania, u ktorých je šanca na obnovu funkcie obličiek veľmi malá. [5] Prehľad McAdooa a Puseyho z roku 2025 dopĺňa, že pri klasickej chorobe anti-GBM sa udržiavacia imunosupresia bežne nepoužíva, kým dvojito pozitívni pacienti ju pre vyššie riziko relapsu potrebujú. Otvorenými otázkami zostávajú perorálny alebo intravenózny cyklofosfamid, úloha rituximabu a miesto imlifidázy. [2]</p>
<h2>Obmedzenia</h2>
<ul>
<li>Retrospektívny register so 47 pacientmi za takmer 19 rokov; štatistická sila na hodnotenie prediktorov je malá.</li>
<li>Článok vychádza z abstraktu; podrobnosti o dialyzačnej závislosti pri diagnóze, o liečebných režimoch a o čase do liečby neboli dostupné.</li>
<li>Zaradenie pacientov bez cirkulujúcich protilátok (32 %) rozširuje súbor o atypické formy, ktoré sa môžu správať inak.</li>
<li>Pacienti, ktorí zomreli pred biopsiou alebo neboli hlásení do registra, chýbajú.</li>
</ul>
<h2>Klinický význam</h2>
<p>Pre prax z registra vyplýva to isté, čo z predchádzajúcich sérií: pri rýchlo progresívnej glomerulonefritíde treba vyšetriť protilátky anti-GBM aj ANCA bez čakania na biopsiu a liečbu začať čo najskôr, pretože vstupný kreatinín je najsilnejším prediktorom výsledku. Pľúcne krvácanie zostáva hlavnou príčinou úmrtí, a preto aj dôvodom na liečbu plazmaferézou bez ohľadu na stav obličiek.</p>
<h2>Záver</h2>
<p>Turecký register dokumentuje vysokú renálnu aj celkovú mortalitu choroby anti-GBM a potvrdzuje význam funkcie obličiek pri diagnóze. Prináša najmä regionálne údaje o prezentácii a liečbe, nie nové liečebné poznatky. Rozhodujúcou premennou, ktorú môže klinik ovplyvniť, zostáva čas do začiatku liečby.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Ece Uk, Ahmet Burak Dirim, Egemen Cebeci, Serap Demir, Meltem Gursu, Nurhan Seyahi, Ozkan Gungor, Aysegul Oruc, Tuba Elif Ozler, Melike Betul Ogutmen, Bulent Kaya, Kultigin Turkmen, Gizem Kumru, Onur Tunca, Murat Duranay, Irem Ozarlı, Taner Basturk, Feyza Bora, Arzu Ozdemir, Dilek Torun, Mahmud Islam, Erhan Tatar, Necmi Eren, Ahmet Alper Kıykım, Sami Uzun, Savas Ozturk. Clinicopathological features and predictors of renal outcome in anti-glomerular basement membrane disease: data from the TSN-GOLD registry. J Nephrol. 2026. Online pred tlačou. <a href="https://pubmed.ncbi.nlm.nih.gov/43146455/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/joneph/aajag185" target="_blank" rel="noopener noreferrer">DOI 10.1093/joneph/aajag185</a> · <a href="https://academic.oup.com/joneph/advance-article/doi/10.1093/joneph/aajag185/9196996" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Stephen P McAdoo, Charles D Pusey. Anti-glomerular basement membrane disease-treatment standard. Nephrol Dial Transplant. 2025;41(1):42-54. <a href="https://pubmed.ncbi.nlm.nih.gov/40973182/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/ndt/gfaf190" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfaf190</a> · <a href="https://academic.oup.com/ndt/article/41/1/42/8257581" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>J B Levy, A N Turner, A J Rees, C D Pusey. Long-term outcome of anti-glomerular basement membrane antibody disease treated with plasma exchange and immunosuppression. Ann Intern Med. 2001;134(11):1033-42. <a href="https://pubmed.ncbi.nlm.nih.gov/11388816/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.7326/0003-4819-134-11-200106050-00009" target="_blank" rel="noopener noreferrer">DOI 10.7326/0003-4819-134-11-200106050-00009</a> · <a href="https://www.acpjournals.org/doi/10.7326/0003-4819-134-11-200106050-00009" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Stephen P McAdoo, Anisha Tanna, Zdenka Hrušková, Lisa Holm, Maria Weiner, Nishkantha Arulkumaran, Amy Kang, Veronika Satrapová, Jeremy Levy, Sophie Ohlsson, Vladimir Tesar, Mårten Segelmark, Charles D Pusey. Patients double-seropositive for ANCA and anti-GBM antibodies have varied renal survival, frequency of relapse, and outcomes compared to single-seropositive patients. Kidney Int. 2017;92(3):693-702. <a href="https://pubmed.ncbi.nlm.nih.gov/28506760/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2017.03.014" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2017.03.014</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253817302077" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) Glomerular Diseases Work Group. KDIGO 2021 Clinical Practice Guideline for the Management of Glomerular Diseases. Kidney Int. 2021;100(4S):S1-S276. <a href="https://pubmed.ncbi.nlm.nih.gov/34556256/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2021.05.021" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2021.05.021</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253821005627" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'choroba-anti-gbm-turecky-register-tsn-gold',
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
