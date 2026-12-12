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
    'title' => 'Skórovací balón pred balónom s liekom pri stenóze dialyzačného prístupu',
    'slug' => 'skorovaci-balon-balon-s-liekom-stenoza-dialyzacneho-pristupu',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Retrospektívna kohorta 153 pacientov: predilatácia skórovacím balónom pred balónom s liekom znížila riziko restenózy (upravený HR 0,41), najmä pri opakovaných stenózach. Ide o hypotézu, nie o dôkaz.',
    'content' => <<<'HTML'
<p>Balóny s liekom (paklitaxelom) zlepšujú priechodnosť po angioplastike stenóz dialyzačného prístupu. Otvorenou otázkou zostáva, ako cievu pred podaním lieku pripraviť. Retrospektívna čínska kohorta 153 pacientov porovnala predilatáciu skórovacím balónom a vysokotlakovým balónom, v oboch prípadoch s následným balónom s liekom. Po skórovacom balóne bolo riziko restenózy po úprave nižšie o 59 %, najvýraznejšie pri opakovaných stenózach. [1]</p>
<p>Ide však o nerandomizované porovnanie s nerovnakým zastúpením typov balónov s liekom. Výsledok je zaujímavá hypotéza pre recidivujúce stenózy, nie dôkaz, ktorý by mal zmeniť postup.</p>
<figure><a href="img/skorovaci-balon-balon-s-liekom-stenoza-dialyzacneho-pristupu.webp" rel="noopener noreferrer" target="_blank"><img src="img/skorovaci-balon-balon-s-liekom-stenoza-dialyzacneho-pristupu.webp" alt="Poloschematická ilustrácia prierezu zúženej žily dialyzačného prístupu s rozvinutým angioplastickým balónom, na ktorého povrchu sú tenké kovové skórovacie drôty." width="1600" height="1000" loading="lazy" decoding="async"></a><figcaption>Ilustračná poloschematická scéna: skórovací balón v stenóze cievneho prístupu. Nejde o konkrétny výrobok ani o snímku pacienta.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Stenóza je najčastejšou príčinou dysfunkcie AV fistuly aj AV štepu. Štandardná perkutánna transluminálna angioplastika (PTA) je technicky úspešná takmer vždy, ale restenóza prichádza často. Neointimálna hyperplázia v stenóze cievneho prístupu je tuhá a fibrotická a pri bežnej angioplastike sa často len pruží späť.</p>
<p>V randomizovanom skúšaní IN.PACT AV Access dostalo 330 pacientov s dysfunkčnou natívnou fistulou po úspešnej vysokotlakovej PTA buď balón s paklitaxelom, alebo štandardný balón. Primárna priechodnosť cieľovej lézie počas šiestich mesiacov bola po balóne s liekom 82,2 % (125 zo 152) oproti 59,5 % (88 zo 148), rozdiel 22,8 percentuálneho bodu (95 % IS 12,8 až 32,8). [2] V post hoc analýze do 36 mesiacov bolo po balóne s liekom potrebných 1,39 zásahu na fistulu a rok oproti 1,66 po štandardnej PTA. [3]</p>
<p>Lieku sa do steny cievy dostane viac, ak je stena pred jeho podaním narušená kontrolovaným spôsobom. Na to slúžia rezacie balóny s mikročepeľami a skórovacie balóny, ktorých povrch nesie tenké kovové prvky. Pri rezacom balóne je randomizovaný dôkaz o lepšej priechodnosti oproti bežnej angioplastike pri stenózach fistúl k dispozícii. V metaanalýze troch randomizovaných štúdií s 1 034 účastníkmi bola šesťmesačná priechodnosť cieľovej lézie 67,2 % oproti 55,6 %. [4] V novšom randomizovanom skúšaní pri opakovaných stenózach fistúl mal rezací balón HR straty priechodnosti 0,50 (95 % IS 0,33 až 0,77). [5] Pre skórovací balón v kombinácii s balónom s liekom podobné randomizované údaje chýbajú.</p>
<h2>Metodika štúdie</h2>
<p>Aiqiang Zhou a spoluautori retrospektívne analyzovali 153 pacientov, ktorí v období od septembra 2021 do januára 2026 podstúpili angioplastiku stenózy dialyzačného prístupu balónom s liekom. Predilatácia prebehla vysokotlakovým balónom u 66 pacientov a skórovacím balónom u 87. Primárnym ukazovateľom bola primárna priechodnosť cieľovej lézie. Autori použili multivariačnú Coxovu regresiu s úpravou na rozdiely vo vstupných charakteristikách, Kaplanove-Meierove krivky a podskupinové analýzy podľa toho, či išlo o prvú alebo opakovanú stenózu. [1]</p>
<h2>Výsledky</h2>
<p>Vstupné charakteristiky boli vyvážené s výnimkou typu použitého balóna s liekom (p = 0,029). [1]</p>
<div class="table-responsive" role="region" aria-label="Skórovací oproti vysokotlakovému balónu pred balónom s liekom" tabindex="0">
<table>
<thead><tr><th scope="col">Výsledok</th><th scope="col">Hodnota (95 % IS)</th></tr></thead>
<tbody>
<tr><th scope="row">Restenóza, skórovací oproti vysokotlakovému balónu, upravený HR</th><td>0,41 (0,21 až 0,83); p = 0,013</td></tr>
<tr><th scope="row">Medián primárnej priechodnosti</th><td>379,6 oproti 273,6 dňa; log-rank p = 0,0044</td></tr>
<tr><th scope="row">AV štep oproti AV fistule, HR restenózy</th><td>4,06 (1,66 až 9,91); p = 0,002</td></tr>
<tr><th scope="row">Opakovaná stenóza po aspoň dvoch PTA, HR</th><td>0,28 (0,09 až 0,82)</td></tr>
<tr><th scope="row">Prvá stenóza</th><td>prínos štatisticky nevýznamný (presný odhad v abstrakte neuvedený)</td></tr>
<tr><th scope="row">Technická úspešnosť</th><td>100 % v oboch skupinách</td></tr>
<tr><th scope="row">Komplikácie</th><td>päť menších extravazácií kontrastu v skupine so skórovacím balónom, všetky zvládnuté konzervatívne</td></tr>
</tbody>
</table>
</div>
<h2>Interpretácia</h2>
<p><strong>Čo ukazujú dáta.</strong> Pacienti, u ktorých lekári zvolili skórovací balón, mali v tejto kohorte dlhšiu priechodnosť po balóne s liekom, aj po úprave na merané rozdiely. Rozdiel sa sústreďoval na opakované stenózy. [1]</p>
<p><strong>Prečo opatrne.</strong> Výber balóna nebol náhodný a abstrakt neuvádza, podľa čoho lekári rozhodovali. Skupiny sa líšili typom balóna s liekom, a rôzne balóny s paklitaxelom sa líšia nosičom aj dávkou, teda môžu mať rozdielny účinok. Analýza spája AV fistuly a AV štepy, ktoré majú výrazne odlišné riziko restenózy (HR 4,06). Podskupinové výsledky vychádzajú z malých počtov a široký interval pri opakovaných stenózach (0,09 až 0,82) zodpovedá veľkej neistote. Formálny test interakcie medzi prvou a opakovanou stenózou abstrakt neuvádza.</p>
<p><strong>Biologická zrozumiteľnosť.</strong> Opakovane dilatovaná lézia býva tuhšia a fibrotickejšia. Kontrolované narušenie jej povrchu pred podaním paklitaxelu môže zlepšiť prestup lieku. Je to hypotéza, ktorú štúdia nepriamo podporuje, ale neoveruje.</p>
<p><strong>Bezpečnosť.</strong> Päť extravazácií kontrastu po skórovacom balóne bez závažných následkov je pri tomto type nástroja očakávateľné. Malý súbor neumožňuje odhadnúť riziko zriedkavejších, ale závažnejších komplikácií, napríklad ruptúry cievy.</p>
<h2>Klinický význam</h2>
<p>Pri recidivujúcej stenóze fistuly, ktorá sa opakovane vracia po bežnej angioplastike, má zmysel zvážiť prípravu lézie skórovacím alebo rezacím balónom pred podaním balóna s liekom, ak má pracovisko s týmto postupom skúsenosti. Pre rezací balón existuje randomizovaný dôkaz pri recidivujúcich stenózach fistúl, pre kombináciu skórovacieho balóna s balónom s liekom zatiaľ iba táto retrospektívna kohorta. [1][5] Pri prvej stenóze nová štúdia prínos nepreukázala.</p>
<p>Rozhodnutie zostáva na intervenčnom tíme. Podstatné je, aby ho sprevádzalo dôsledné sledovanie priechodnosti a funkcie prístupu.</p>
<h2>Limity</h2>
<ul>
<li>Retrospektívny nerandomizovaný dizajn so skreslením výberu.</li>
<li>Nerovnomerné zastúpenie typov balónov s liekom medzi skupinami.</li>
<li>Spoločná analýza AV fistúl a AV štepov.</li>
<li>Malý súbor a podskupinové analýzy s malým počtom udalostí.</li>
<li>Abstrakt neuvádza dĺžku sledovania, definíciu restenózy ani typy použitých skórovacích balónov.</li>
</ul>
<h2>Záver</h2>
<p>Príprava lézie skórovacím balónom pred balónom s liekom bola v retrospektívnej kohorte spojená s dlhšou priechodnosťou, hlavne pri opakovaných stenózach po aspoň dvoch angioplastikách. Pre nerandomizovaný dizajn a rozdiely v použitých balónoch s liekom ide o hypotézu, ktorú treba overiť v randomizovanom skúšaní.</p>
<hr>
<p><em>Článok je určený zdravotníckym pracovníkom. Nenahrádza individuálne rozhodnutie intervenčného tímu.</em></p>
<h2>Literatúra</h2>
<ol>
<li><small><em>Aiqiang Zhou, Liangzhu Hu, Yong Lu, Mei Dong, Yedong He, Chao Wang, Yafei Zi, Tao Huang, Luxiang Wen, Yangdong Liu. Scoring balloon combined with drug-coated balloon versus high-pressure balloon plus drug-coated balloon for hemodialysis access stenosis: A retrospective cohort study. J Vasc Access. 2026. Online pred tlačou 7. 12. 2026. DOI: 10.1177/11297298261507174. <a href="https://pubmed.ncbi.nlm.nih.gov/43150193/" target="_blank" rel="noopener noreferrer">PubMed 43150193</a> · <a href="https://doi.org/10.1177/11297298261507174" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Robert A Lookstein, Hiroaki Haruguchi, Kenneth Ouriel, Ido Weinberg, Lanyu Lei, Stephanie Cihlar, Andrew Holden, IN.PACT AV Access Investigators. Drug-Coated Balloons for Dysfunctional Dialysis Arteriovenous Fistulas. N Engl J Med. 2020;383(8):733-742. DOI: 10.1056/NEJMoa1914617. <a href="https://pubmed.ncbi.nlm.nih.gov/32813949/" target="_blank" rel="noopener noreferrer">PubMed 32813949</a> · <a href="https://doi.org/10.1056/NEJMoa1914617" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Anjana Gopal, Hiroaki Haruguchi, Andrew Holden, Robert Lookstein, Jeremiah Menk, Patrick Wang, Charmaine E Lok. Evaluating Intervention Rates for Dysfunctional Arteriovenous Fistulas: Post-hoc Analysis of the IN.PACT AV Access Trial. Am J Kidney Dis. 2025;86(6):772-780.e1. DOI: 10.1053/j.ajkd.2025.05.013. <a href="https://pubmed.ncbi.nlm.nih.gov/40816624/" target="_blank" rel="noopener noreferrer">PubMed 40816624</a> · <a href="https://doi.org/10.1053/j.ajkd.2025.05.013" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Shiv Kumar Agarwal, Girish N Nadkarni, Rabi Yacoub, Achint A Patel, James S Jenkins, Tyrone J Collins, Narender Annapureddy, Damodar Kumbala, Shirisha Bodana, Alexandre M Benjo. Comparison of Cutting Balloon Angioplasty and Percutaneous Balloon Angioplasty of Arteriovenous Fistula Stenosis: A Meta-Analysis and Systematic Review of Randomized Clinical Trials. J Interv Cardiol. 2015;28(3):288-295. DOI: 10.1111/joic.12202. <a href="https://pubmed.ncbi.nlm.nih.gov/25989717/" target="_blank" rel="noopener noreferrer">PubMed 25989717</a> · <a href="https://doi.org/10.1111/joic.12202" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Masaaki Murakami, Daisuke Furushima, Shingo Hamamoto, Hiroshi Yamada, Takao Okawa, Satoshi Tanaka, Kojiro Nagai. Comparison of peripheral cutting balloon angioplasty with conventional balloon angioplasty for recurrent hemodialysis vascular access stenosis: A prospective randomized controlled trial. J Vasc Access. 2025;26(1):131-138. DOI: 10.1177/11297298231209489. <a href="https://pubmed.ncbi.nlm.nih.gov/37997018/" target="_blank" rel="noopener noreferrer">PubMed 37997018</a> · <a href="https://doi.org/10.1177/11297298231209489" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
<p><small><em>Poznámka k dôkazom: hlavná štúdia bola spracovaná zo štruktúrovaného abstraktu v PubMed, plný text nebol dostupný. Údaje IN.PACT AV Access, jeho post hoc analýzy a štúdií s rezacím balónom sú z abstraktov v PubMed. Úvahy o mechanizme sú interpretáciou autora článku.</em></small></p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=balon-s-liekom-juxtaanastomoticka-stenoza-radiocefalickej-fistuly">Balón s liekom pri juxtaanastomotickej stenóze radiocefalickej fistuly: dvojročné výsledky</a></li>
<li><a href="article.php?slug=b-flow-stenoza-fistuly-pred-angioplastikou">Zobrazenie stenózy fistuly metódou B-Flow pred angioplastikou</a></li>
<li><a href="article.php?slug=kriteria-dozrievania-avf-ultrazvuk-uab-kdoqi">Ultrazvukové kritériá dozrievania AV fistuly: UAB alebo KDOQI</a></li>
</ul>
HTML,
]];

// Avíza sa pri publikovaní neposielajú (enqueue_newsletter = false), kým ich autor výslovne neschváli.
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'skorovaci-balon-balon-s-liekom-stenoza-dialyzacneho-pristupu',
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
