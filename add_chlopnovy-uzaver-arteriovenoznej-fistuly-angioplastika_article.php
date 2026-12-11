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
    'title' => 'Uzáver arteriovenóznej fistuly spôsobený žilovou chlopňou: výsledky angioplastiky',
    'slug' => 'chlopnovy-uzaver-arteriovenoznej-fistuly-angioplastika',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'U 94 pacientov s trombózou radiocefalickej fistuly a chlopňovým uzáverom bola primárna priechodnosť po ultrazvukom vedenej angioplastike 74,5 % po roku a 51,3 % po troch rokoch.',
    'content' => <<<'HTML'
<p>Retrospektívna kohorta z čínskeho Chongqingu opisuje 94 pacientov s trombózou radiocefalickej arteriovenóznej fistuly, u ktorých sa po trombolýze ukázalo, že príčinou uzáveru bola žilová chlopňa. Po perkutánnej transluminálnej angioplastike vedenej ultrazvukom bola primárna priechodnosť cieľovej lézie po roku 74,5 % a po troch rokoch 51,3 %. Priemer a prietok brachiálnej artérie po zákroku súviseli s trvácnosťou výsledku. Ide o jednocentrový súbor bez kontrolnej skupiny. [1]</p>
<figure><img src="img/chlopnovy-uzaver-arteriovenoznej-fistuly-angioplastika.jpg" width="1600" height="1000" loading="lazy" alt="Ultrazvuková sonda v ruke v rukavici priložená na predlaktie."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Chlopňa ako prehliadaná príčina zlyhania fistuly</h2>
<p>Najčastejšou príčinou dysfunkcie arteriovenóznej fistuly (AVF) je stenóza alebo uzáver odvodnej žily, typicky pri neointimálnej hyperplázii. Menej pozornosti dostávajú lézie, pri ktorých zúženie vytvára zhrubnutá, stuhnutá žilová chlopňa. Pri stenóze sa dajú zachytiť duplexným ultrazvukom, ich vzhľad sa však s hyperpláziou intimy čiastočne prekrýva. Pri úplnom uzávere je situácia ešte ťažšia: lúmen vyplní trombus a chlopňu pred trombolýzou nemožno odlíšiť. [1]</p>
<p>Odporúčanie KDOQI (Kidney Disease Outcomes Quality Initiative) z roku 2019 sa liečbe stenózy a trombózy AVF venuje podrobne, chlopňové lézie však ako osobitnú jednotku nerozlišuje. [2] Práca Gaovej a spolupracovníkov je preto skôr opisom novej podskupiny než testom liečebnej stratégie.</p>
<h2>Metodika</h2>
<p>Autori zo Prvej pridruženej nemocnice Chongqingskej lekárskej univerzity prehľadali 1106 pacientov s trombózou AVF liečených v rokoch 2017 až 2023. Zaradili dospelých s radiocefalickou fistulou, u ktorých sa po úspešnej trombolýze potvrdil uzáver súvisiaci so žilovou chlopňou (venous valve-related occlusion, VVRO) a nasledovala prvá angioplastika tejto lézie. Vylúčili pacientov so súčasnou stenózou inej povahy, stratených zo sledovania a s neúplnými údajmi. Do analýzy vstúpilo 94 pacientov. [1]</p>
<p>Trombolýzu robili urokinázou infúziou cez ihlu zavedenú retrográdne do trombózovaného úseku, spolu s podkožne podaným nízkomolekulovým heparínom. VVRO diagnostikovali ultrazvukom až po rozpustení trombu: v predtým uzavretom úseku musela byť ložisková stenóza so zhrubnutou alebo stuhnutou štruktúrou chlopňového vzhľadu a súčasne žiadne známky difúznej alebo excentrickej hyperplázie intimy, zvyškového trombu či inej príčiny zúženia. Snímky posudzoval skúsený odborník na ultrazvuk cievneho prístupu. Angioplastiku robili nekompliantným vysokotlakovým balónom pod ultrazvukovou kontrolou. [1]</p>
<p>Lézie rozdelili podľa vzdialenosti od anastomózy: typ I do 3 cm, typ II ďalej ako 3 cm. Primárnym ukazovateľom bola primárna priechodnosť cieľovej lézie, teda čas do prvej opakovanej intervencie pre restenózu alebo reoklúziu ošetreného úseku. Sekundárna priechodnosť trvala do chirurgickej trombektómie, revízie alebo opustenia fistuly. Úmrtie, transplantácia a preklad do iného centra viedli k cenzúre. [1]</p>
<h2>Výsledky</h2>
<p>Priemerný vek bol 56 rokov, 60,6 % tvorili muži a medián trvania dialýzy bol 35,3 mesiaca. Najčastejšou príčinou zlyhania obličiek bola glomerulonefritída (55,3 %), diabetes ako príčinu malo 17,0 % pacientov. Typ I mala polovica súboru (50 pacientov, 53,2 %), typ II 44 pacientov (46,8 %). [1]</p>
<p>Po angioplastike sa medián prietoku v brachiálnej artérii zvýšil zo 162 na 1060 ml/min. Priemer ošetrenej chlopňovej lézie po dilatácii bol 4,0 ± 0,8 mm. Počas sledovania malo udalosť primárnej priechodnosti 47 pacientov (50,0 %) a udalosť sekundárnej priechodnosti 24 pacientov (25,5 %). [1]</p>
<div class="table-responsive" role="region" aria-label="Priechodnosť po angioplastike chlopňového uzáveru" tabindex="0"><table>
<thead><tr><th scope="col">Čas od zákroku</th><th scope="col">Primárna priechodnosť cieľovej lézie</th><th scope="col">Sekundárna priechodnosť</th></tr></thead>
<tbody>
<tr><td>6 mesiacov</td><td>88,3 % (95 % CI od 82,0 do 95,0)</td><td>92,6 % (95 % CI od 87,4 do 98,0)</td></tr>
<tr><td>1 rok</td><td>74,5 % (95 % CI od 66,2 do 83,8)</td><td>85,1 % (95 % CI od 78,2 do 92,6)</td></tr>
<tr><td>3 roky</td><td>51,3 % (95 % CI od 41,1 do 64,2)</td><td>76,4 % (95 % CI od 67,6 do 86,3)</td></tr>
</tbody></table></div>
<p>Typ II v porovnaní s typom I nemal štatisticky významne odlišnú primárnu priechodnosť (HR 0,71; 95 % CI od 0,39 do 1,28) ani sekundárnu priechodnosť (HR 0,83; 95 % CI od 0,37 do 1,87). Autori upozorňujú na číselný rozdiel v primárnej priechodnosti po štyroch rokoch (19,8 % pri type I a 52,5 % pri type II), počet sledovaných pacientov v tomto období však bol malý. [1]</p>
<p>V multivariačnom Coxovom modeli súviseli s horšou primárnou priechodnosťou tri faktory: priemer brachiálnej artérie po zákroku najviac 6,6 mm (HR 2,02; 95 % CI od 1,05 do 3,90), prietok v brachiálnej artérii najviac 1063 ml/min (HR 1,90; 95 % CI od 1,00 do 3,64) a index telesnej hmotnosti najviac 20,7 kg/m² (HR 1,99; 95 % CI od 1,08 do 3,66). [1]</p>
<h2>Ako výsledky čítať</h2>
<p>Hraničné hodnoty prediktorov neboli stanovené vopred. Autori ich odvodili z vlastných údajov metódou maximálne vybraných poradových štatistík, ktorá hľadá bod s najsilnejším vzťahom k výsledku. Takto získané hranice v tom istom súbore zvyčajne nadhodnocujú silu asociácie, a pri dolnej hranici intervalu spoľahlivosti tesne nad 1 to platí dvojnásobne. Hodnoty 6,6 mm a 1063 ml/min treba brať ako hypotézu na overenie, nie ako cieľ zákroku.</p>
<p>Samotná myšlienka je fyziologicky pochopiteľná. Vyšší prietok v privodnej artérii po angioplastike odráža lepšie otvorený odtok a nižší odpor celého okruhu. To je v súlade so staršími pozorovaniami, podľa ktorých priemer a prietok brachiálnej artérie predpovedajú dlhodobú funkčnosť fistuly. [1]</p>
<p>Porovnanie s inými technikami je zatiaľ len nepriame. Ten istý časopis publikoval retrospektívnu prácu Hua a spolupracovníkov o chlopňovej stenóze, nie uzávere. Po párovaní podľa skóre náchylnosti (32 párov) bola 12-mesačná primárna priechodnosť po ultrazvukom vedenej ostrej rekanalizácii 62,5 % a po samotnej angioplastike 25,0 % (HR 0,36; 95 % CI od 0,18 do 0,70). [3] Rozdielne populácie, definície a obdobia nedovoľujú tieto čísla položiť vedľa seba. Ukazujú však, že pri chlopňových léziách sa skúšajú aj iné postupy než opakovaná balóniková dilatácia a že priama porovnávacia štúdia chýba.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Jednocentrová retrospektívna kohorta s 94 pacientmi, bez kontrolnej skupiny liečenej inou metódou.</li>
<li>Diagnóza VVRO závisí od ultrazvukového posúdenia po trombolýze; autori pripúšťajú možnú chybnú klasifikáciu a výberové skreslenie.</li>
<li>Zo sledovania vypadli 4 pacienti a 8 pacientov vylúčili pre neúplné údaje.</li>
<li>Po troch rokoch zostalo v riziku málo pacientov, odhady neskorej priechodnosti sú preto neisté.</li>
<li>Zaradení boli len pacienti s radiocefalickou fistulou a úspešnou trombolýzou; výsledky sa nedajú preniesť na brachiocefalické fistuly ani na grafty.</li>
<li>Hraničné hodnoty prediktorov boli odvodené z údajov a nie sú validované v inom súbore.</li>
</ul>
<h2>Klinický význam</h2>
<p>Pre pracoviská, ktoré riešia trombózu fistuly endovaskulárne, práca prináša praktický podnet: po trombolýze má zmysel cielene hľadať chlopňový pôvod uzáveru, pretože ide o anatomicky odlišnú léziu. Údaje podporujú, že ultrazvukom vedená angioplastika je pri nej uskutočniteľná a u väčšiny pacientov zachová funkčnú fistulu aspoň počas jedného roka.</p>
<p>Meranie prietoku a priemeru brachiálnej artérie po zákroku je lacné a dá sa urobiť pri tom istom vyšetrení. Môže pomôcť zaradiť pacienta do častejšieho klinického sledovania. Neodôvodňuje však preventívne opakované dilatácie ani zmenu techniky iba na základe hodnoty pod hranicou z tejto štúdie.</p>
<h2>Záver</h2>
<p>Uzáver arteriovenóznej fistuly spôsobený žilovou chlopňou možno rozpoznať až po trombolýze. V tejto jednocentrovej kohorte bola ultrazvukom vedená angioplastika uskutočniteľná, s primárnou priechodnosťou okolo 75 % po roku a približne polovičnou po troch rokoch. Nižší prietok a menší priemer brachiálnej artérie po zákroku signalizovali väčšie riziko restenózy. Či iná technika dosahuje trvácnejší výsledok, zatiaľ nikto priamo neporovnal.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Xuejing Gao, Ling Chen, Qiquan Lai, Xi Zhang, Ziming Wan. Venous valve-related occlusion in thrombosed arteriovenous fistulas: outcomes of ultrasound-guided percutaneous transluminal angioplasty. BMC Nephrol. 2026;27(1):720. <a href="https://pubmed.ncbi.nlm.nih.gov/43104321/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1186/s12882-026-05322-0" target="_blank" rel="noopener noreferrer">DOI 10.1186/s12882-026-05322-0</a> · <a href="https://link.springer.com/article/10.1186/s12882-026-05322-0?error=cookies_not_supported&amp;code=afdda7b3-7a8e-477b-a55c-bcf72e45c42a" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Charmaine E Lok, Thomas S Huber, Timmy Lee, Surendra Shenoy, Alexander S Yevzlin, Kenneth Abreo, Michael Allon, Arif Asif, Brad C Astor, Marc H Glickman, Janet Graham, Louise M Moist, Dheeraj K Rajan, Cynthia Roberts, Tushar J Vachharajani, Rudolph P Valentini, National Kidney Foundation. KDOQI Clinical Practice Guideline for Vascular Access: 2019 Update. Am J Kidney Dis. 2020;75(4 Suppl 2):S1-S164. <a href="https://pubmed.ncbi.nlm.nih.gov/32778223/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1053/j.ajkd.2019.12.001" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2019.12.001</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638619311370" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Yi Hu, Heli Duan, Zonghui Zhang, Sandra Pérez, Stefano Romero, Yang Luo. Ultrasound-guided sharp recanalization for valve-related stenosis in the arteriovenous fistula: a single-center retrospective cohort study. BMC Nephrol. 2026;27(1):125. <a href="https://pubmed.ncbi.nlm.nih.gov/41699517/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1186/s12882-026-04841-0" target="_blank" rel="noopener noreferrer">DOI 10.1186/s12882-026-04841-0</a> · <a href="https://link.springer.com/article/10.1186/s12882-026-04841-0?error=cookies_not_supported&amp;code=fb552659-22fb-480a-be01-5cb63049ecc1" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'chlopnovy-uzaver-arteriovenoznej-fistuly-angioplastika',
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
