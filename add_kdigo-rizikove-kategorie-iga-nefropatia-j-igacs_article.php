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
    'title' => 'Rizikové kategórie KDIGO pri IgA nefropatii: japonská kohorta J-IGACS',
    'slug' => 'kdigo-rizikove-kategorie-iga-nefropatia-j-igacs',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'V kohorte 941 pacientov s IgA nefropatiou predpovedali rizikové kategórie CHOO podľa KDIGO prognózu nezávisle od histológie. Zlepšenie kategórie do roka súviselo s lepším prežívaním obličky.',
    'content' => <<<'HTML'
<p>Japonská prospektívna kohorta J-IGACS s 941 pacientmi s biopticky potvrdenou IgA nefropatiou ukázala, že jednoduché rizikové kategórie chronickej choroby obličiek podľa KDIGO, založené na glomerulovej filtrácii a proteinúrii, nezávisle predpovedajú prognózu. Pacienti, ktorých kategória sa do roka po diagnóze zlepšila, mali približne o 82 % nižšie riziko nepriaznivého obličkového výsledku (upravený HR 0,179). [1]</p>
<figure><img src="img/kdigo-rizikove-kategorie-iga-nefropatia-j-igacs.jpg" width="1600" height="1000" loading="lazy" alt="Farebná mriežka rizika od zelenej po červenú vedľa skúmaviek s močom."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Východisko</h2>
<p>IgA nefropatia je jednou z hlavných príčin chronickej choroby obličiek (CHOO) a zlyhania obličiek na svete. Na odhad prognózy sa používa histologická klasifikácia Oxford MEST-C, ktorá hodnotí mezangiálnu hypercelularitu (M), endokapilárnu hypercelularitu (E), segmentovú sklerózu (S), intersticiálnu fibrózu s tubulovou atrofiou (T) a od roku 2016 aj polmesiačiky (C). Pracovná skupina pre klasifikáciu zároveň ukázala, že kombinácia skóre MEST so vstupnými klinickými údajmi má rovnakú predpovednú silu ako dvojročné sledovanie klinických údajov. [2]</p>
<p>Klasifikácia KDIGO (Kidney Disease: Improving Global Outcomes) pre CHOO rozdeľuje pacientov do rizikových kategórií podľa kombinácie glomerulovej filtrácie a albuminúrie, prípadne proteinúrie. Odporúčanie z roku 2024 ju používa ako všeobecný rámec na odhad prognózy a určenie intenzity sledovania. [3] Pri IgA nefropatii, kde je proteinúria hlavným modifikovateľným rizikovým faktorom, však jej užitočnosť nebola dostatočne overená. [1]</p>
<h2>Metodika</h2>
<p>Okabe a spolupracovníci využili údaje japonskej prospektívnej kohorty IgA nefropatie (Japan IgA Nephropathy Prospective Cohort Study, J-IGACS). Pacientov zaradili do rizikových kategórií KDIGO podľa vstupných údajov. Primárnym ukazovateľom bolo zložené zlyhanie obličiek alebo významný pokles funkcie obličiek. Pomery rizík odhadovali Coxovými modelmi s úpravou o klinické, histologické a liečebné faktory. V podskupinách podľa Oxfordskej klasifikácie hľadali faktory modifikujúce účinok a sledovali aj zmenu kategórie po jednom roku. [1]</p>
<h2>Výsledky</h2>
<p>Vyššia riziková kategória súvisela s horšou obličkovou prognózou aj po úprave o klinické, histologické a liečebné premenné. V podskupine s polmesiačikmi (lézia C) bol tento vzťah slabší, test interakcie však nedosiahol štatistickú významnosť (p = 0,084). [1]</p>
<p>Z pacientov, ktorí boli pri diagnóze v strednej alebo vyššej rizikovej kategórii, sa u 54,5 % kategória do roka zlepšila. Toto zlepšenie silno súviselo s lepším obličkovým prežívaním (upravený HR 0,179). [1] Abstrakt neuvádza interval spoľahlivosti, absolútne počty udalostí ani dĺžku sledovania.</p>
<h2>Interpretácia</h2>
<p>Výsledok nie je prekvapivý, má však praktickú hodnotu. Glomerulová filtrácia a proteinúria sú pri IgA nefropatii najsilnejšími klinickými prediktormi a kategórie KDIGO ich spájajú do jednoduchej mriežky, ktorú pozná každý nefrológ. Japonská kohorta ukazuje, že táto mriežka nesie prognostickú informáciu aj nad rámec histológie.</p>
<p>Zistenie o zlepšení kategórie do roka je v súlade so súčasným chápaním proteinúrie ako ukazovateľa odpovede na liečbu. Odporúčanie KDIGO z roku 2025 pre IgA nefropatiu kladie dôraz na čo najväčšie a trvalé zníženie proteinúrie. [4] Treba však rozlišovať: zlepšenie kategórie je pozorovaná asociácia. Pacienti, ktorých kategória sa zlepšila, sa môžu od ostatných líšiť aj aktivitou choroby, rozsahom chronických zmien alebo spoluprácou pri liečbe. Údaj neprikazuje konkrétnu liečbu, ukazuje však, že odpoveď v prvom roku má prognostický význam.</p>
<p>Slabší vzťah pri léziách C možno vysvetliť tým, že polmesiačiky odrážajú aktívny zápal, ktorý sa môže rýchlo zmeniť pod imunosupresiou. Vstupná funkcia obličiek a proteinúria vtedy horšie vystihujú dlhodobé riziko. Pri p = 0,084 však ide iba o náznak, nie o preukázanú modifikáciu účinku.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Článok vychádza z abstraktu; plný text s presnými kategóriami, počtami udalostí a intervalmi spoľahlivosti nebol dostupný.</li>
<li>Japonská populácia a japonská prax liečby (vrátane tonzilektómie a pulzných kortikoidov) obmedzujú prenosnosť do Európy.</li>
<li>Zmena kategórie po roku je ovplyvnená liečbou; analýza nemôže oddeliť účinok liečby od prirodzeného priebehu.</li>
<li>Klasifikácia KDIGO nezohľadňuje histológiu ani krvný tlak; nenahrádza validované nástroje, ako je predikčný nástroj pre IgA nefropatiu.</li>
</ul>
<h2>Klinický význam</h2>
<p>Riziková kategória KDIGO je pri IgA nefropatii použiteľný a lacný nástroj na prvotné zaradenie pacienta, najmä tam, kde nie je dostupné úplné histologické hodnotenie. Opakované zaradenie po roku liečby dáva jednoduchú spätnú väzbu o odpovedi: pacient, ktorý zostáva v strednej alebo vyššej kategórii, má horšiu prognózu a jeho liečbu treba prehodnotiť. Rozhodnutie o konkrétnej liečbe sa však má aj naďalej opierať o odporúčania KDIGO pre IgA nefropatiu, nie o samotnú kategóriu.</p>
<h2>Záver</h2>
<p>V japonskej kohorte J-IGACS predpovedali rizikové kategórie CHOO podľa KDIGO prognózu IgA nefropatie nezávisle od histológie a liečby. Zlepšenie kategórie v prvom roku bolo spojené s výrazne lepším obličkovým prežívaním. Výsledok podporuje opakované hodnotenie glomerulovej filtrácie a proteinúrie ako súčasť bežnej starostlivosti, nie novú liečebnú stratégiu.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Masahiro Okabe, Keita Hirano, Takaya Sasaki, Shinya Yokote, Akihiro Shimizu, Kentaro Koike, Hiroyuki Ueda, Nobuo Tsuboi, Tetsuya Kawamura, Takashi Yokoo, Yusuke Suzuki, J-IGACS working group. KDIGO chronic kidney disease risk categories in IgA nephropathy: a post hoc analysis of J-IGACS. J Nephrol. 2026;39(9):1911-1919. <a href="https://pubmed.ncbi.nlm.nih.gov/43137051/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/joneph/aajag091" target="_blank" rel="noopener noreferrer">DOI 10.1093/joneph/aajag091</a> · <a href="https://academic.oup.com/joneph/article/39/9/1911/9190657" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Hernán Trimarchi, Jonathan Barratt, Daniel C Cattran, H Terence Cook, Rosanna Coppo, Mark Haas, Zhi-Hong Liu, Ian S D Roberts, Yukio Yuzawa, Hong Zhang, John Feehally, IgAN Classification Working Group of the International IgA Nephropathy Network and the Renal Pathology Society, Conference Participants. Oxford Classification of IgA nephropathy 2016: an update from the IgA Nephropathy Classification Working Group. Kidney Int. 2017;91(5):1014-1021. <a href="https://pubmed.ncbi.nlm.nih.gov/28341274/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2017.02.003" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2017.02.003</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253817301011" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group. KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney Int. 2024;105(4S):S117-S314. <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253823007664" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) IgAN and IgAV Work Group, Brad H Rovin, Jonathan Barratt, H Terence Cook, Irene L Noronha, Heather N Reich, Yusuke Suzuki, Sydney C W Tang, Hernán Trimarch, Jürgen Floege. KDIGO 2025 Clinical Practice Guideline for the Management of Immunoglobulin A Nephropathy (IgAN) and Immunoglobulin A Vasculitis (IgAV). Kidney Int. 2025;108(4S):S1-S71. <a href="https://pubmed.ncbi.nlm.nih.gov/40975564/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2025.04.004" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2025.04.004</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253825002790" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'kdigo-rizikove-kategorie-iga-nefropatia-j-igacs',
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
