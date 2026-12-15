<?php

if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

$articles = [[
    'title' => 'Riziko relapsu membránovej nefropatie pri rovnakej reziduálnej proteinúrii',
    'slug' => 'anti-pla2r-proteinuria-a-relaps-po-remisii-mentor',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'V predĺženom sledovaní štúdie MENTOR sa prognóza čiastočnej remisie líšila podľa koncentrácie protilátok proti receptoru fosfolipázy A2 po roku liečby.',
    'content' => <<<'HTML'
<p>Pri kontrole po roku liečby membránovej nefropatie sa proteinúria môže pohybovať okolo jedného gramu denne. Ak bola pôvodne v nefrotickom pásme, ide o výraznú klinickú odpoveď. Pre odhad ďalšieho priebehu však záleží aj na tom, či v sére zostávajú merateľné protilátky proti receptoru fosfolipázy A2 typu M (anti-PLA2R).</p>
<p>Sean Barbour a spolupracovníci sa vrátili k pacientom zo štúdie MENTOR, ktorí po roku liečby dosiahli úplnú alebo čiastočnú klinickú remisiu. V tejto vybranej skupine hodnotili, do akej miery pomôže spoločné posúdenie protilátok a proteinúrie odlíšiť pacientov s trvácnou odpoveďou od tých, u ktorých sa choroba opäť prejaví. [1]</p>
<figure><img src="img/anti-pla2r-proteinuria-a-relaps-po-remisii-mentor.webp" alt="Vzorka séra a vzorka moču na spoločné hodnotenie protilátok a proteinúrie." width="1600" height="1000" loading="lazy"></figure>
<h2>Iná otázka ako v pôvodnej randomizovanej štúdii</h2>
<p>V pôvodnej štúdii MENTOR porovnávali rituximab s cyklosporínom. Zo 130 randomizovaných pacientov dosiahlo po 12 mesiacoch úplnú alebo čiastočnú remisiu 39 zo 65 pri rituximabe a 34 zo 65 pri cyklosporíne. Po 24 mesiacoch spĺňalo kritériá remisie 39 pacientov pri rituximabe a 13 pri cyklosporíne. Rozdiel po dvoch rokoch dosiahol 40 percentuálnych bodov s 95 % intervalom spoľahlivosti 25 až 55. [2]</p>
<p>Rovnaký počet pacientov v remisii v rôznych časových bodoch ešte neznamená, že ide zakaždým o tých istých ľudí. Časť pacientov môže dosiahnuť odpoveď neskôr a iná časť ju môže medzitým stratiť. Ak nás zaujíma relaps, musíme začať sledovanie v okamihu, keď už vieme, kto remisiu dosiahol.</p>
<p>Práve tak postupovali autori novej analýzy. Vybrali 47 pacientov, ktorí mali pri randomizácii pozitívne anti-PLA2R a po 12 mesiacoch liečby boli v klinickej remisii. Ďalší priebeh hodnotili až do 36. mesiaca od začiatku štúdie. Výsledok sa teda nevzťahuje na pacientov s pretrvávajúcou nefrotickou proteinúriou bez remisie ani na osoby s negatívnym nálezom protilátok pri vstupe. [1]</p>
<p>Po cyklosporíne uvádzajú autori riziko relapsu 81 % a po rituximabe 34 %. Výber podľa dosiahnutej odpovede sa uskutočnil až po randomizácii. V takto zúženom súbore už nemožno predpokladať rovnakú porovnateľnosť skupín ako pri hodnotení všetkých pôvodne randomizovaných pacientov. Na porovnanie účinnosti liekov má preto prednosť pôvodná štúdia. [1, 2]</p>
<h2>Prečo môže proteinúria pretrvávať</h2>
<p>Pri membránovej nefropatii sa imunologická a klinická odpoveď nemusia časovo prekrývať. Po poklese koncentrácie protilátok môže pretrvávať zvýšená priepustnosť glomerulovej filtračnej bariéry pre bielkoviny. Pri hodnotení reziduálnej proteinúrie preto prichádza do úvahy pokračujúca aktivita choroby, oneskorená úprava poškodenia aj trvalejšie štruktúrne zmeny. Usmernenie organizácie Kidney Disease: Improving Global Outcomes (KDIGO) venuje pri posudzovaní odpovede na liečbu osobitnú pozornosť vývoju anti-PLA2R. [3]</p>
<p>V novej analýze bola referenčnou skupinou pri hodnotení protilátok koncentrácia pod 2 relatívne jednotky na mililiter (RU/ml) v 12. mesiaci. V najvyššej kategórii s koncentráciou aspoň 14 RU/ml dosiahol pomer rizík relapsu 6,27 (95 % interval spoľahlivosti 1,98 až 19,87). Aj v prostrednej kategórii uviedli autori zvýšené riziko s pomerom 5,13 (1,96 až 13,45). [1]</p>
<p>Šírka intervalov upozorňuje, že presné násobky rizika poznáme len približne. Z bodových odhadov sa nedá spoľahlivo odvodiť, o koľko sa líšia obe vyššie kategórie navzájom. Pre klinické uvažovanie je zaujímavejšie, že aj pomerne nízka pretrvávajúca koncentrácia môže mať prognostický význam.</p>
<h2>Kde sa rozdelila skupina s čiastočnou remisiou</h2>
<p>Samostatné hodnotenie proteinúrie tiež ukázalo rozdiely. V porovnaní s úplnou remisiou bol pri nižšej reziduálnej proteinúrii v pásme 0,3 až 1,5 g denne pomer rizík relapsu 2,22 (95 % interval spoľahlivosti 0,49 až 10,13). Vo vyššom pásme čiastočnej remisie do 3,5 g denne dosiahol 5,89 (1,31 až 26,42). V prvom intervale sú obsiahnuté veľmi rozdielne možnosti ďalšieho priebehu. [1]</p>
<p>Keď autori k nižšiemu pásmu proteinúrie pridali výsledok vyšetrenia protilátok, objavil sa podstatný rozdiel. Pri anti-PLA2R pod 2 RU/ml uviedli riziko relapsu 19 %, pri koncentrácii aspoň 2 RU/ml až 73 %. Pri úplnej klinickej remisii s proteinúriou pod 0,3 g denne dosahovalo riziko 24 %. Vo vyššom pásme čiastočnej remisie to bolo 86 %. [1]</p>
<p>Čísla 19 % a 24 % zvádzajú k záveru, že prvá skupina má prinajmenšom rovnako dobrú prognózu ako pacienti s úplnou remisiou. Pomer rizík v tomto porovnaní bol 0,68, ale 95 % interval spoľahlivosti siahal od 0,10 do 4,8. Dáta teda pripúšťajú aj podstatne vyššie riziko. Podobné pozorované podiely pri takom malom počte pacientov na dôkaz rovnocennosti nestačia. [1]</p>
<h2>Hranica pre prognózu a hranica pre zmenu liečby</h2>
<p>Autori navrhujú ďalej skúmať definíciu čiastočnej remisie, ktorá by popri poklese proteinúrie najviac na 1,5 g denne vyžadovala aj anti-PLA2R pod 2 RU/ml. Pri úplnej remisii ponechávajú v návrhu hranicu proteinúrie pod 0,3 g denne. Návrh vychádza z pozorovania po roku konkrétnej liečby. Jeho použiteľnosť pri skoršej kontrole, po inom režime alebo pri inom laboratórnom stanovení potrebuje samostatné overenie. [1]</p>
<p>V ambulantnej správe má preto zmysel zachovať číselný výsledok protilátok, použitú metódu a sled hodnôt spolu s proteinúriou, albuminémiou a funkciou obličiek. Samotné slovné hodnotenie pozitivity môže prekryť rozdiel medzi pretrvávajúcou nízkou koncentráciou a výsledkom pod hranicou merateľnosti. Pri zmene laboratória treba najskôr overiť porovnateľnosť výsledkov. [1, 3]</p>
<p>Predĺžené sledovanie MENTOR pomáha vysvetliť, prečo si pri podobnej proteinúrii zaslúžia pozornosť aj rozdielne imunologické nálezy. Ak by sa však podľa jedného výsledku mala zopakovať imunosupresívna liečba, potrebovali by sme vedieť, či takýto zásah predíde relapsom a za akú cenu v podobe nežiaducich účinkov. Také porovnanie táto analýza neposkytuje. [1]</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><small><em>Sean J Barbour, Fernando C Fervenza, Dilshani Induruwage, Brad Rovin, Michelle Hladunewich, Heather N Reich, Richard Lafayette, Nabeel Aslam, Gerald B Appel, Ladan Zand, Daniel C Cattran, MENTOR Trial investigators. Anti-PLA2R Antibody Combined with Proteinuria Differentiate Relapse Risk in Membranous Nephropathy over Extended Follow-Up in the MENTOR Trial. Clin J Am Soc Nephrol. 2026 (online). <a href="https://doi.org/10.2215/CJN.0000001275" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.0000001275</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43171152/" target="_blank" rel="noopener noreferrer">PubMed 43171152</a> · <a href="https://www.ovid.com/10.2215/CJN.0000001275" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Fernando C Fervenza, Gerald B Appel, Sean J Barbour, Brad H Rovin, Richard A Lafayette, Nabeel Aslam, Jonathan A Jefferson, Patrick E Gipson, Dana V Rizk, John R Sedor, James F Simon, Ellen T McCarthy, Paul Brenchley, Sanjeev Sethi, Carmen Avila-Casado, Heather Beanlands, John C Lieske, David Philibert, Tingting Li, Lesley F Thomas, Dolly F Green, Luis A Juncos, Lada Beara-Lasic, Samuel S Blumenthal, Amy N Sussman, Stephen B Erickson, Michelle Hladunewich, Pietro A Canetta, Lee A Hebert, Nelson Leung, Jay Radhakrishnan, Heather N Reich, Samir V Parikh, Debbie S Gipson, Dominic K Lee, Bruno R da Costa, Peter Jüni, Daniel C Cattran, MENTOR Investigators. Rituximab or Cyclosporine in the Treatment of Membranous Nephropathy. N Engl J Med. 2019;381(1):36-46. <a href="https://doi.org/10.1056/NEJMoa1814427" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa1814427</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31269364/" target="_blank" rel="noopener noreferrer">PubMed 31269364</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa1814427" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) Glomerular Diseases Work Group (Brad H Rovin, Sharon G Adler, Jonathan Barratt, Frank Bridoux, Kelly A Burdge, Tak Mao Chan, H Terence Cook, Fernando C Fervenza, Keisha L Gibson, Richard J Glassock, David R W Jayne, Vivekanand Jha, Adrian Liew, Zhi-Hong Liu, Juan Manuel Mejía-Vilet, Carla M Nester, Jai Radhakrishnan, Elizabeth M Rave, Heather N Reich, Pierre Ronco, Jan-Stephan F Sanders, Sanjeev Sethi, Yusuke Suzuki, Sydney C W Tang, Vladimir Tesar, Marina Vivarelli, Jack F M Wetzels, Jürgen Floege). KDIGO 2021 Clinical Practice Guideline for the Management of Glomerular Diseases. Kidney Int. 2021;100(4S):S1-S276. <a href="https://doi.org/10.1016/j.kint.2021.05.021" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2021.05.021</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34556256/" target="_blank" rel="noopener noreferrer">PubMed 34556256</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253821005627" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_anti-pla2r-proteinuria-a-relaps-po-remisii-mentor_article',
]);

$inserted    = $result['inserted'];
$updated     = $result['updated'];
$skipped     = $result['skipped'];
$queuedTotal = $result['queued'];
$errors      = $result['errors'];

$total = count($articles);

if (php_sapi_name() === 'cli') {
    echo "\n";
    echo "======================================================\n";
    echo "Migrácia článku: " . $articles[0]['title'] . "\n";
    echo "======================================================\n";
    echo "Výsledok: $inserted vložených, $updated aktualizovaných z $total článkov.\n";
    echo "Preskočení (bez zmeny):        $skipped\n";
    echo "Zaradených do fronty avíz:     $queuedTotal\n";
    if (!empty($errors)) {
        echo "\nChyby:\n";
        foreach ($errors as $err) {
            echo "  - $err\n";
        }
    }
    echo "======================================================\n\n";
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
