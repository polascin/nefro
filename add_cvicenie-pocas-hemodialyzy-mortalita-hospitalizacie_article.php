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
    'title' => 'Cvičenie počas hemodialýzy, mortalita a hospitalizácie',
    'slug' => 'cvicenie-pocas-hemodialyzy-mortalita-hospitalizacie',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'V kohorte 741 hemodialyzovaných pacientov bolo aeróbne cvičenie počas dialýzy aspoň 87 minút týždenne spojené s nižšou mortalitou a menej dňami v nemocnici. Ide o observačné údaje.',
    'content' => <<<'HTML'
<p>Prospektívna kohorta 741 pacientov z 20 portugalských hemodialyzačných stredísk ukázala, že pacienti, ktorí počas dialýzy cvičili aspoň 87 minút týždenne, mali po úprave o mätúce faktory o 65 % nižšie riziko úmrtia ako pacienti, ktorí cvičiť odmietli. Menší objem cvičenia s nižšou mortalitou spojený nebol. Ide o observačné údaje so zjavným rizikom výberového skreslenia. [1]</p>
<figure><img src="img/cvicenie-pocas-hemodialyzy-mortalita-hospitalizacie.jpg" width="1600" height="1000" loading="lazy" alt="Šliapací ergometer na podlahe pred prázdnym dialyzačným kreslom."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Klinický kontext</h2>
<p>Pacienti liečení hemodialýzou sú fyzicky málo aktívni a majú vysoké riziko hospitalizácie aj úmrtia. Medzinárodná štúdia DOPPS ukázala, že pravidelne cvičiaci pacienti mali po rozsiahlej úprave o mätúce faktory nižšie riziko úmrtia (pomer rizík 0,73; 95 % interval spoľahlivosti od 0,69 do 0,78). Pacienti zo stredísk, ktoré ponúkali program cvičenia, cvičili pravidelne častejšie (upravený pomer šancí 1,38). [2]</p>
<p>Najväčšie randomizované skúšanie DiaTT s 1211 randomizovanými pacientmi preukázalo, že kombinovaný vytrvalostný a silový tréning počas hemodialýzy zlepšuje telesnú výkonnosť. Po 12 mesiacoch sa v teste vstávania zo stoličky za 60 sekúnd skupiny líšili o 3,85 opakovania (95 % interval spoľahlivosti od 2,22 do 5,48). [3] Vplyv cvičenia počas dialýzy na tvrdé klinické ukazovatele však zostáva menej istý.</p>
<h2>Metodika</h2>
<p>Ide o multicentrickú prospektívnu kohortovú štúdiu. Počas prvého roka autori zaznamenávali účasť pacientov v rutinnom programe cvičenia počas dialýzy a pacientov potom sledovali ešte až tri roky. Aeróbny tréning prebiehal na bicyklovom ergometri, s rozcvičením, hlavnou časťou do 60 minút pri subjektívnej námahe 12 až 15 na Borgovej stupnici a s ukľudnením. [1]</p>
<p>Expozíciou bol objem aeróbneho cvičenia v minútach za týždeň. Pacientov rozdelili do troch skupín: bez cvičenia (394 pacientov, ktorí boli vhodní, no účasť odmietli), nízky objem pod 87 minút týždenne (174) a vysoký objem aspoň 87 minút týždenne (173). Hranicu 87 minút predstavoval medián. Ukazovateľmi boli celková mortalita, riziko hospitalizácie, počet hospitalizácií a dní v nemocnici za rok. [1]</p>
<h2>Výsledky</h2>
<p>Počas mediánu sledovania 2,8 roka zomrelo 129 pacientov (17,4 %) a 318 (42,9 %) bolo hospitalizovaných. [1]</p>
<div class="table-responsive" role="region" aria-label="Cvičenie počas hemodialýzy a mortalita" tabindex="0">
<table>
<thead><tr><th scope="col">Porovnanie</th><th scope="col">Upravený pomer rizík úmrtia (95 % CI)</th></tr></thead>
<tbody>
<tr><th scope="row">Nízky objem cvičenia oproti žiadnemu</th><td>bez rozdielu (p = 0,603)</td></tr>
<tr><th scope="row">Vysoký objem cvičenia oproti žiadnemu</th><td>0,35 (od 0,18 do 0,69)</td></tr>
<tr><th scope="row">Každých ďalších 50 minút týždenne medzi cvičiacimi</th><td>0,46 (od 0,26 do 0,83)</td></tr>
</tbody>
</table>
</div>
<p>Upravené riziko hospitalizácie sa významne neznížilo. Skupina s vysokým objemom cvičenia však mala menej hospitalizácií za rok (p = 0,021) aj menej dní v nemocnici za rok (p = 0,028). [1]</p>
<h2>Interpretácia</h2>
<p>Zistenie podporuje myšlienku, že pri cvičení počas dialýzy záleží na dávke. Kto cvičil málo, nemal nižšiu mortalitu ako ten, kto necvičil vôbec. Z toho vyplýva praktická úloha: nestačí program ponúknuť, treba dosiahnuť dostatočnú účasť a vytrvalosť pacientov.</p>
<p>Veľkosť účinku, zníženie rizika úmrtia o 65 %, je však pre observačnú štúdiu nezvyčajne veľká a treba ju čítať opatrne. Pacienti, ktorí cvičenie odmietli, boli starší (priemerne 64,9 roka oproti 62,4 roka v skupine s vysokým objemom) a mali dlhšie trvanie dialýzy (86,9 oproti 67,4 mesiaca). [1] Pacient, ktorý je schopný a ochotný cvičiť 90 minút týždenne, je pravdepodobne celkovo v lepšom stave. Úprava o známe premenné toto skreslenie nemusí odstrániť. Napokon, 132 pacientov (17,8 %) sa stratilo zo sledovania. [1]</p>
<p>Randomizované údaje zo skúšania DiaTT jasne podporujú prínos cvičenia pre telesnú výkonnosť. [3] Predkladaná kohorta dopĺňa observačný signál pre prežívanie, ktorý je v súlade s výsledkami DOPPS [2], no kauzálny vplyv na mortalitu nedokazuje.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Observačný dizajn s možným reziduálnym skreslením a výberom zdravších pacientov do cvičenia.</li>
<li>Chýbajú údaje o fyzickej aktivite mimo dialýzy.</li>
<li>Silový tréning pacienti prijímali menej, preto nemohol byť hodnotený ako expozícia.</li>
<li>Štúdia prebiehala v sieti stredísk jedného poskytovateľa v Portugalsku; prenositeľnosť na iné systémy je obmedzená.</li>
</ul>
<h2>Záver</h2>
<p>Vyšší objem aeróbneho cvičenia počas hemodialýzy bol spojený s nižšou mortalitou a menšou záťažou hospitalizáciami. Mnohí pacienti však potrebnú dávku nedosiahnu. Pre dialyzačné strediská z toho vyplýva skôr úloha podporovať pravidelnú účasť než len formálne ponúkať program.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Pedro M Martins, Diogo V Leal, Aníbal A Ferreira, Kenneth R Wilund, João L Viana. Association of Intradialytic Exercise With Mortality and Hospitalization: A Cohort Study. Kidney Med. 2026;8(12):101570. <a href="https://pubmed.ncbi.nlm.nih.gov/43115753/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.xkme.2026.101570" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.xkme.2026.101570</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2590059526003328" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Francesca Tentori, Stacey J Elder, Jyothi Thumma, Ronald L Pisoni, Juergen Bommer, Rachel B Fissell, Shunichi Fukuhara, Michel Jadoul, Marcia L Keen, Rajiv Saran, Sylvia P B Ramirez, Bruce M Robinson. Physical exercise among participants in the Dialysis Outcomes and Practice Patterns Study (DOPPS): correlates and associated outcomes. Nephrol Dial Transplant. 2010;25(9):3050-62. <a href="https://pubmed.ncbi.nlm.nih.gov/20392706/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/ndt/gfq138" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfq138</a> · <a href="https://academic.oup.com/ndt/article-lookup/doi/10.1093/ndt/gfq138" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kirsten Anding-Rost, Gero von Gersdorff, Pia von Korn, Gabriele Ihorst, Anika Josef, Margit Kaufmann, Maria Huber, Thomas Bär, Sven Zeißler, Stefan Höfling, Cornelia Breuer, Nadine Gärtner, Mark J Haykowsky, Stefan Degenhardt, Christoph Wanner, Martin Halle. Exercise during Hemodialysis in Patients with Chronic Kidney Failure. NEJM Evid. 2023;2(9):EVIDoa2300057. <a href="https://pubmed.ncbi.nlm.nih.gov/38320198/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/EVIDoa2300057" target="_blank" rel="noopener noreferrer">DOI 10.1056/EVIDoa2300057</a> · <a href="https://evidence.nejm.org/doi/10.1056/EVIDoa2300057" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'cvicenie-pocas-hemodialyzy-mortalita-hospitalizacie',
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
