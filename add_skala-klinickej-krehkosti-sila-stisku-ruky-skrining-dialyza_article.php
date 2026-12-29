<?php

// Odborný článok: skala-klinickej-krehkosti-sila-stisku-ruky-skrining-dialyza
// Ochrana – len admin alebo CLI
if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

// ── Dáta článku ───────────────────────────────────────────────────────────────

$articles = [];

$articles[] = [
    'title'        => 'Škála klinickej krehkosti a sila stisku ruky: rýchly skríning krehkosti pri zlyhaní obličiek',
    'slug'         => 'skala-klinickej-krehkosti-sila-stisku-ruky-skrining-dialyza',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Samotná škála klinickej krehkosti zachytila v holandskej štúdii 122 pacientov len 58 % krehkých. Po doplnení o silu stisku ruky stúpla citlivosť na 94 % a plocha pod krivkou na 0,88.',
    'content'      => <<<'HTML'
<p>Krehkosť pri zlyhaní obličiek nie je kozmetická diagnóza. Predpovedá hospitalizácie, pády, stratu sebestačnosti aj úmrtie a mala by vstupovať do rozhodovania o transplantácii, type dialýzy aj o rozsahu liečby. Prekážkou je čas. Frailty Index vyžaduje podrobné údaje o desiatkach ukazovateľov a do bežnej vizity sa nezmestí.</p>
<p>Holandská skupina z Apeldoornu preto overila jednoduchšiu cestu: škálu klinickej krehkosti (CFS) s klasifikačným stromom, samotnú a doplnenú o meranie sily stisku ruky [1]. Výsledok hovorí v prospech kombinácie. Štúdiu sme hodnotili podľa abstraktu.</p>
<figure>
<a href="img/skala-klinickej-krehkosti-sila-stisku-ruky-skrining-dialyza.webp" rel="noopener noreferrer" target="_blank"><img src="img/skala-klinickej-krehkosti-sila-stisku-ruky-skrining-dialyza.webp" alt="Ruka staršieho pacienta stláčajúca dynamometer počas dialýzy, v pozadí cievny prístup na predlaktí" width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna: meranie sily stisku ruky počas dialýzy. Nejde o konkrétneho pacienta ani prístroj.</figcaption>
</figure>
<h2>Čo sa porovnávalo</h2>
<p>Do prierezovej štúdie zaradili od júna 2024 do februára 2025 celkovo 122 pacientov so zlyhaním obličiek. Priemerný vek bol 68,3 roka a 36,9 % tvorili ženy. Krehkosť hodnotili zároveň Frailty Indexom, ktorý slúžil ako referenčná metóda, a škálou CFS s klasifikačným stromom. Nefrológovia absolvovali zaškolenie v jeho používaní [1].</p>
<p>Škála CFS zaraďuje pacienta na stupnici od 1 (veľmi zdatný) po 9 (terminálne chorý) na základe celkového funkčného stavu. Klasifikačný strom ju štandardizuje postupnosťou otázok o sebestačnosti a bol overený ako pomôcka pri rutinnom hodnotení [2].</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Výkonnosť škály CFS samotnej a s meraním sily stisku ruky" tabindex="0">
<table>
<thead><tr><th scope="col">Metóda</th><th scope="col">Senzitivita</th><th scope="col">Špecificita</th><th scope="col">Plocha pod krivkou</th></tr></thead>
<tbody>
<tr><th scope="row">CFS aspoň 5</th><td>58,3 %</td><td>98,6 %</td><td>0,79</td></tr>
<tr><th scope="row">CFS a sila stisku ruky</th><td>93,8 %</td><td>82,4 %</td><td>0,88</td></tr>
</tbody>
</table>
</div>
<p>Výskyt krehkosti bol 39,3 % podľa Frailty Indexu a 23,8 % podľa samotnej škály CFS. Rozdiel medzi oboma hodnotami zodpovedá nízkej citlivosti: samotná škála CFS prehliadla približne 40 % pacientov, ktorých Frailty Index označil za krehkých. Výsledok CFS aspoň 5 bol naopak takmer vždy správny [1].</p>
<p>Prínos doplnenia nie je prekvapujúci. Škála CFS hodnotí najmä sebestačnosť a pohyblivosť. Pacient, ktorý býva sám, nakupuje a chodí po schodoch, môže mať zároveň výrazný úbytok svalovej sily. Dynamometer tento rozmer zachytí priamo.</p>
<h2>Ako čísla čítať</h2>
<p>Platia tri výhrady. Po prvé, ide o porovnanie s Frailty Indexom, nie s klinickým výsledkom. Lepšia zhoda s referenčnou metódou automaticky neznamená lepšiu predpoveď úmrtia alebo straty sebestačnosti.</p>
<p>Po druhé, nástroje na hodnotenie krehkosti nie sú zameniteľné. V britskej kohorte FITNESS s 485 hemodialyzovanými pacientmi bol výskyt krehkosti 41,9 % podľa fenotypu, 63,3 % podľa Frailty Indexu, 50,2 % podľa Edmontonskej škály a 53,8 % podľa škály CFS. Vnútrotriedny korelačný koeficient zhody bol 0,628 a zhoda medzi dvojicami nástrojov iba slabá [3]. Iná referenčná metóda by preto dala iné výsledky.</p>
<p>Po tretie, prahové hodnoty sily stisku ruky abstrakt neuvádza. Bez nich sa postup nedá presne zopakovať; treba ich dohľadať v plnom texte.</p>
<h2>Má sila stisku ruky vlastnú výpovednú hodnotu?</h2>
<p>Má. Metaanalýza deviatich prospektívnych kohort u dialyzovaných pacientov zistila pri nízkej sile stisku ruky vyššie riziko úmrtia (RR 1,88; 95 % IS 1,51 až 2,33) a pokles rizika o 5 % na každý kilogram navyše (RR 0,95; 95 % IS 0,93 až 0,97) [4]. Meranie je lacné, rýchle a zvládnuteľné pri lôžku.</p>
<p>Praktické poznámky k meraniu: vykonáva sa na končatine bez cievneho prístupu, zvyčajne pred dialýzou alebo v jej úvode, ako najlepší z troch pokusov. Výsledok ovplyvňuje poloha ruky, bolesť a motivácia pacienta. Pri artróze alebo neuropatii môže hodnota podceniť celkový stav.</p>
<h2>Iné nástroje a ich výsledky</h2>
<p>Alternatívy existujú a výsledky sa líšia podľa súboru a referenčnej metódy:</p>
<ul>
<li>V čínskej štúdii 385 hemodialyzovaných pacientov mal najlepšiu výkonnosť fenotyp krehkosti (plocha pod krivkou 0,90), škála CFS bola druhá (0,85) [5].</li>
<li>V britskej štúdii 76 pacientov mali najvyššiu diagnostickú presnosť rýchlosť chôdze (0,89) a test „timed up and go“ (0,90), pričom rýchlosť chôdze fungovala lepšie u pacientov do 65 rokov a test „timed up and go“ u starších [6].</li>
</ul>
<p>Z toho vyplýva, že univerzálne najlepší nástroj neexistuje. Dôležitejšie ako výber je to, aby sa krehkosť hodnotila pravidelne a rovnakým spôsobom, aby boli hodnoty porovnateľné v čase.</p>
<h2>Prečo je krehkosť pri zlyhaní obličiek iná</h2>
<p>Krehkosť sa v geriatrii chápe ako znížená rezerva organizmu, pri ktorej aj malý podnet vyvolá neúmerné zhoršenie stavu. Pri zlyhaní obličiek sa k bežným mechanizmom starnutia pridávajú ďalšie: chronický zápal, acidóza, rezistencia na inzulín, nedostatok vitamínu D, anémia, hromadenie uremických toxínov a straty aminokyselín do dialyzátu. Výsledkom je úbytok svalovej hmoty a sily, ktorý nezodpovedá kalendárnemu veku.</p>
<p>Preto sa krehkosť pri dialýze vyskytuje aj u pacientov, ktorých by geriater podľa veku medzi krehkých nezaradil. V britskej kohorte FITNESS bol medián veku 63 rokov a napriek tomu spĺňalo kritériá krehkosti 42 až 63 % pacientov podľa použitého nástroja [3]. Vek sám osebe teda nestačí ani ako skríning, ani ako vysvetlenie.</p>
<p>Druhá osobitosť spočíva v kolísaní stavu. Pacient býva v deň dialýzy a po nej slabší než v deň voľna. Meranie vykonané na konci procedúry môže krehkosť nadhodnotiť. Pre porovnateľnosť v čase sa preto oplatí dohodnúť pevný postup: rovnaký deň v týždni, rovnaký čas voči dialýze a rovnaký prístroj.</p>
<h2>Ako škála CFS vznikla a kde má hranice</h2>
<p>Škála klinickej krehkosti vychádza z kanadskej štúdie starnutia a opisuje deväť stupňov od veľmi zdatného človeka po terminálne chorého. Hodnotí celkový funkčný stav, nie jednotlivý príznak. Jej prednosťou je rýchlosť a to, že vychádza z informácií, ktoré lekár o pacientovi spravidla má.</p>
<p>Nevýhodou je závislosť od úsudku hodnotiaceho. Práve na to reaguje klasifikačný strom: namiesto celkového dojmu vedie hodnotiaceho postupnosťou otázok o sebestačnosti pri bežných a náročnejších činnostiach [2]. Preklady a overovanie v ďalších jazykoch pokračujú [7].</p>
<p>Zostáva však systematické obmedzenie. Škála CFS je citlivejšia na obmedzenie sebestačnosti než na úbytok svalovej sily. Mladší pacient, ktorý pracuje a je sebestačný, dostane nízky stupeň aj vtedy, keď má sarkopéniu. Presne tento rozdiel vysvetľuje, prečo pridanie dynamometra zvýšilo citlivosť zo 58 % na 94 % [1].</p>
<h2>Čo s výsledkom urobiť</h2>
<p>Skríning má zmysel iba vtedy, ak z neho niečo vyplynie. Pri zachytenej krehkosti je primerané:</p>
<ol>
<li>posúdiť výživu vrátane príjmu bielkovín a vývoja hmotnosti,</li>
<li>prehodnotiť lieky, najmä tie, ktoré zvyšujú riziko pádov a hypotenzie,</li>
<li>posúdiť riziko pádov, bývanie a dostupnosť pomoci,</li>
<li>zvážiť rehabilitáciu vrátane cvičenia počas dialýzy,</li>
<li>zohľadniť krehkosť pri rozhodovaní o zaradení na čakaciu listinu a pri rozhovore o rozsahu liečby,</li>
<li>pri veľmi vysokej krehkosti otvoriť otázku cieľov starostlivosti a prípadnej konzervatívnej liečby.</li>
</ol>
<p>Krehkosť nie je nemenná. Metaanalýza spájala krehkosť u dialyzovaných pacientov s vyššou mortalitou aj častejšími hospitalizáciami [8], čo je dôvod na zásah, nie na rezignáciu.</p>
<h2>Čo znamená krehkosť pri rozhodovaní o liečbe</h2>
<p>Pri rozhovore o začatí dialýzy u krehkého staršieho pacienta ide o porovnanie dvoch ciest, nie o voľbu medzi liečbou a jej odmietnutím. Konzervatívna starostlivosť zameraná na príznaky je plnohodnotnou možnosťou, ak pacient po rozhovore uprednostní kvalitu života pred jej možným predĺžením. Krehkosť je argumentom na to, aby takýto rozhovor vôbec prebehol, nie na to, aby sa dialýza automaticky neponúkla.</p>
<p>Pri transplantácii platí opak jednoduchej úvahy. Krehkosť zvyšuje perioperačné riziko aj riziko komplikácií, no u vhodných pacientov sa môže po úspešnej transplantácii zlepšiť. Rozhodnutie preto patrí transplantačnému centru a nie je možné ho odvodiť z jedného skóre.</p>
<p>Tretia oblasť je plánovanie cievneho prístupu a typu liečby. Pri výraznej krehkosti a obmedzenej životnej prognóze môže byť vhodnejšia liečba, ktorá menej zaťažuje, napríklad peritoneálna dialýza s pomocou ošetrovateľskej služby alebo dialýza s nižšou frekvenciou, ak ju stav umožňuje.</p>
<h2>Obmedzenia</h2>
<p>Jedno centrum, 122 pacientov, prierezový dizajn bez sledovania výsledkov. Hodnotenie vykonávali zaškolení nefrológovia, takže prenosnosť na neškolený personál nie je overená. Veľká časť súboru bola staršia, a tak nemožno posúdiť výkonnosť u mladších pacientov, u ktorých škála CFS zachytáva rozdiely horšie.</p>
<h2>Záver</h2>
<p>Škála klinickej krehkosti je rýchla a pri hodnote aspoň 5 spoľahlivo označuje krehkého pacienta. Sama osebe však veľkú časť krehkých prehliadne. Doplnenie o meranie sily stisku ruky trvá minútu a citlivosť výrazne zvyšuje. Dvojica má pritom význam až vtedy, keď na zachytenú krehkosť nadväzuje konkrétny postup.</p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=klinicka-krehkost-cfs-mortalita-dialyza-validacia">Krehkosť hodnotená sestrou predpovedá mortalitu na dialýze</a></li>
<li><a href="article.php?slug=krehkost-negeriatricki-dialyzovani-pacienti-frail-skala">Krehkosť u negeriatrických dialyzovaných pacientov</a></li>
<li><a href="article.php?slug=paliativna-starostlivost-nefrologia-krehki-starsi-eskd">Paliatívna starostlivosť v nefrológii</a></li>
</ul>
<h2>Zdroje</h2>
<ol>
<li><small><em>Julia C Klerk-Oude Heuvel, Kyra Lamberink, Yolande M Vermeeren, Arthur D Moes, Jeanette Mulderij, Paul A Rootjes, Tizza P Zomer. The Clinical Frailty Scale combined with grip strength in assessment of frailty in end-stage kidney disease patients. Hemodialysis international. International Symposium on Home Hemodialysis. 2026. <a href="https://doi.org/10.1111/hdi.70139" target="_blank" rel="noopener noreferrer">DOI 10.1111/hdi.70139</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43230974/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Olga Theou, Mario Ulises Pérez-Zepeda, Alexandra M van der Valk, Samuel D Searle, Susan E Howlett, Kenneth Rockwood. A classification tree to assist with routine scoring of the Clinical Frailty Scale. Age and ageing. 2021, 50(4), 1406-1411. <a href="https://doi.org/10.1093/ageing/afab006" target="_blank" rel="noopener noreferrer">DOI 10.1093/ageing/afab006</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33605412/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC7929455/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Benjamin M Anderson, Muhammad Qasim, Gonzalo Correa, Felicity Evison, Suzy Gallier, Charles J Ferro, Thomas A Jackson, Adnan Sharif. Correlations, agreement and utility of frailty instruments in prevalent haemodialysis patients: baseline cohort data from the FITNESS study. Clinical kidney journal. 2022, 15(1), 145-152. <a href="https://doi.org/10.1093/ckj/sfab137" target="_blank" rel="noopener noreferrer">DOI 10.1093/ckj/sfab137</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35035945/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8757414/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Seo-Hyeon Hwang, Dong Hoon Lee, Jihee Min, Justin Y Jeon. Handgrip Strength as a Predictor of All-Cause Mortality in Patients With Chronic Kidney Disease Undergoing Dialysis: A Meta-Analysis of Prospective Cohort Studies. Journal of renal nutrition. 2019, 29(6), 471-479. <a href="https://doi.org/10.1053/j.jrn.2019.01.002" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.jrn.2019.01.002</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30827839/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Xuemei Guo, Bingjie Yang, Jingwen Zhang, Jingyan Zhang, Xueming Jing, Min Tan. Comparison of diagnostic characteristics of four frailty screening tools in maintenance hemodialysis patients. International urology and nephrology. 2026, 58(4), 1511-1520. <a href="https://doi.org/10.1007/s11255-025-04820-8" target="_blank" rel="noopener noreferrer">DOI 10.1007/s11255-025-04820-8</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41099767/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12999852/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Tobia Zanotto, Thomas H Mercer, Marietta L van der Linden, Pelagia Koufaki. Screening tools to expedite assessment of frailty in people receiving haemodialysis: a diagnostic accuracy study. BMC geriatrics. 2021, 21(1), 411. <a href="https://doi.org/10.1186/s12877-021-02356-x" target="_blank" rel="noopener noreferrer">DOI 10.1186/s12877-021-02356-x</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34215211/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8252257/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Taina de Souza Lopes, Lucas Santos da Silveira, Mayron Faria de Oliveira, Amanda Althoff, Darlan Laurício Matte, Jocemar Ilha, Marlus Karsten. Brazilian Portuguese version of the Clinical Frailty Scale Classification Tree and the Health Questionnaires: Validity and reliability study. Geriatric nursing. 2026, 73, 104271. <a href="https://doi.org/10.1016/j.gerinurse.2026.104271" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.gerinurse.2026.104271</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42641331/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Min Cheng, Mei He, Liping Ning, Haoyue Gan, Hangcheng Liu, Qin Liu, Feifei Shi, Ying Luo, Zhi Zeng. Association between frailty and adverse outcomes in patients undergoing maintenance hemodialysis: a systematic review and meta-analysis. Renal failure. 2024, 46(2), 2367716. <a href="https://doi.org/10.1080/0886022X.2024.2367716" target="_blank" rel="noopener noreferrer">DOI 10.1080/0886022X.2024.2367716</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39099468/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11740690/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
</ol>
HTML,
];

// ── Vkladanie do databázy ──────────────────────────────────────────────────────

// POZOR: každý vložený článok zaradí samostatné avízo pre KAŽDÉHO odberateľa.
// Pri dávke N článkov to znamená N × počet odberateľov e-mailov naraz
// (2026-09-09: 12 článkov = 144 e-mailov). Preto je predvolená hodnota `false`.
// Na `true` prepni vedome — pri jednom článku, ktorý má ísť do newslettera.
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_skala-klinickej-krehkosti-sila-stisku-ruky-skrining-dialyza_article',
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
