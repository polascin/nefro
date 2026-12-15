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
    'title' => 'Infekcia Clostridioides difficile pri chronickej chorobe obličiek',
    'slug' => 'clostridioides-difficile-pri-chorobe-obliciek',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Pri hnačke po transplantácii alebo počas dialýzy treba posúdiť aj iné príčiny ťažkostí. Pri výbere antibiotika záleží okrem vyliečenia prvej epizódy aj na riziku recidívy.',
    'content' => <<<'HTML'
<p>Pacient po transplantácii obličky má po antibiotickej liečbe hnačku. Ťažkosti v miernejšej podobe však opisoval už pred nasadením antibiotika a dlhodobo užíva mykofenolát. Pri hodnotení výsledku vyšetrenia stolice preto potrebujeme vedieť, čo sa v posledných dňoch zmenilo. Kedy sa zvýšil počet stolíc, ako sa zmenila ich konzistencia a aké ďalšie ťažkosti pribudli?</p>
<p>Richard Watkins a spolupracovníci v prehľade pre American Journal of Kidney Diseases rozoberajú infekciu Clostridioides difficile u pacientov s chronickou chorobou obličiek vrátane dialyzovaných pacientov a príjemcov transplantátu. V tejto populácii sa často stretáva vyššie riziko infekcie s viacerými ďalšími príčinami hnačky. Obe okolnosti treba zohľadniť už pri rozhodovaní, koho vyšetriť. [1]</p>
<figure><img src="img/clostridioides-difficile-pri-chorobe-obliciek.webp" alt="Štylizovaná tyčinkovitá baktéria Clostridioides difficile s bičíkmi." width="1600" height="1000" loading="lazy"></figure>
<h2>Čo bolo pre pacienta zvyčajné pred začiatkom ťažkostí</h2>
<p>Častý kontakt so zdravotníckymi zariadeniami, antibiotická liečba, imunosupresia a zmeny črevnej mikrobioty prispievajú podľa autorov k vyššiemu riziku infekcie. Zároveň môžu mať pacienti dlhodobejšie tráviace ťažkosti, užívať laxatíva alebo mať iné ochorenie, ktoré ovplyvňuje vyprázdňovanie. Pri nejasnom začiatku príznakov sa oplatí rekonštruovať aj zmeny liečby počas hospitalizácie a po prepustení. [1]</p>
<p>V dialyzačnom stredisku sa môžeme dozvedieť o hnačke až pri najbližšom plánovanom výkone. Údaj o počte stolíc v deň dialýzy potom zachytáva len časť ochorenia. Pre posúdenie objemových strát je dôležitý aj priebeh medzi výkonmi, schopnosť prijímať tekutiny a potravu, zmena hmotnosti a krvného tlaku. Ak človek už pred príchodom významne strácal tekutiny, plán ultrafiltrácie z predchádzajúcich výkonov treba prehodnotiť podľa aktuálneho nálezu. Ide o praktický dôsledok strát pri hnačke, nie o osobitný dialyzačný režim overený v antibiotickej štúdii. [1, 3]</p>
<p>Po transplantácii má osobitný význam mykofenolát. Časová súvislosť ťažkostí s jeho podávaním môže pomôcť pri diferenciálnej diagnostike. Nevylučuje však súčasnú infekciu. Rovnako môže po zvládnutí infekcie pretrvávať časť pôvodných liekových ťažkostí. Pred záverom, že antibiotikum zlyhalo, je preto potrebné vrátiť sa k východiskovému stavu. [1]</p>
<h2>Ktorí pacienti vstúpili do porovnania fidaxomicínu a vankomycínu</h2>
<p>V randomizovanej štúdii Thomasa Louieho a spolupracovníkov museli mať dospelí akútne príznaky infekcie aj pozitívny test na toxín v stolici. Táto podmienka je podstatná pre prenos výsledkov. Účinnosť antibiotika u symptomatických pacientov s preukázaným toxínom nám nehovorí, aký úžitok bude mať z liečby človek bez nových príznakov, u ktorého laboratórium zachytilo len prítomnosť pôvodcu. [3]</p>
<p>Do štúdie zaradili 629 pacientov. V jednom ramene dostávali perorálne fidaxomicín v dávke 200 mg dvakrát denne, v druhom perorálne vankomycín v dávke 125 mg štyrikrát denne. Liečba trvala 10 dní. Ide o režimy porovnávané v tejto štúdii. Pri fulminantnom priebehu sa na toto porovnanie nemožno spoľahnúť pri výbere liečby. [2, 3]</p>
<p>Primárnym výsledkom bolo klinické vyliečenie. Posudzovalo sa podľa ústupu príznakov a potreby ďalšej liečby na druhý deň po ukončení antibiotickej kúry. Recidívu autori hodnotili osobitne. Vyžadovala návrat hnačky a pozitívny test na toxín v priebehu štyroch týždňov po liečbe. Pri pretrvávaní príznakov bez predchádzajúceho ústupu ide o inú klinickú situáciu. [3]</p>
<h2>Najväčší rozdiel sa ukázal po skončení liečby</h2>
<p>V modifikovanej analýze podľa pôvodného zaradenia dosiahlo klinické vyliečenie 88,2 % pacientov pri fidaxomicíne a 85,8 % pri vankomycíne. V analýze pacientov liečených podľa protokolu to bolo 92,1 % a 89,8 %. Fidaxomicín splnil vopred stanovené kritérium, podľa ktorého jeho účinnosť pri dosiahnutí klinického vyliečenia nebola neprijateľne nižšia ako účinnosť vankomycínu. [3]</p>
<p>Pri hodnotení recidív bol rozdiel zreteľnejší. V modifikovanej analýze sa infekcia vrátila u 15,4 % po fidaxomicíne a u 25,3 % po vankomycíne (p = 0,005). Pri hodnotení podľa protokolu boli zodpovedajúce podiely 13,3 % a 24,0 % (p = 0,004). Pri výpočte počtu recidív nemožno použiť ako menovateľ všetkých 629 účastníkov. Recidívu možno hodnotiť až po dosiahnutí klinického vyliečenia. [3]</p>
<p>Autori pozorovali nižší výskyt recidív pri kmeňoch, ktoré nepatrili k severoamerickému typu 1 podľa typizácie pulznou gélovou elektroforézou. Aj preto treba byť opatrný pri prenose presného rozdielu medzi liekmi do inej populácie. Uvedené percentá navyše pochádzajú z celého skúmaného súboru. Nie sú osobitným odhadom pre pacientov po transplantácii alebo na peritoneálnej dialýze. [3]</p>
<h2>Ako sa výsledok premietol do odporúčaní</h2>
<p>Americká spoločnosť pre infekčné choroby a Americká spoločnosť pre nemocničnú epidemiológiu v cielenej aktualizácii z roku 2021 pri prvej nefulminantnej epizóde u dospelých uprednostnili fidaxomicín pred štandardnou kúrou vankomycínu. Odporúčanie je podmienené, s miernou istotou dôkazov. Autori výslovne prihliadajú na dostupnosť zdrojov a perorálny vankomycín ponechávajú ako prijateľnú alternatívu. [2]</p>
<p>Pri recidíve uprednostňujú štandardný alebo predĺžený pulzný režim fidaxomicínu pred štandardnou kúrou vankomycínu. Istota dôkazov je v tomto porovnaní nízka. Pri prvej recidíve pripúšťajú aj vankomycín v štandardnom režime alebo s postupným znižovaním dávky a následným podávaním v odstupoch. Porovnanie so štandardnou kúrou neposkytuje dôkaz o prevahe nad každým možným režimom vankomycínu. [2]</p>
<p>Nefrologický prehľad uvádza, že pri fidaxomicíne ani pri perorálnom vankomycíne na liečbu tejto črevnej infekcie sa dávka bežne neupravuje podľa funkcie obličiek. Pri odovzdávaní pacienta medzi oddeleniami je dôležité ponechať v zázname aj cestu podania vankomycínu. Údaj o dávkovaní pri perorálnej liečbe črevnej infekcie sa nevzťahuje na intravenóznu liečbu systémovej infekcie. [1]</p>
<h2>Čo treba dohodnúť pred prepustením</h2>
<p>Pri opakovaných recidívach sa u vybraných pacientov zvažujú aj postupy zamerané na obnovu črevnej mikrobioty. Prehľad opisuje transplantáciu fekálnej mikrobioty a prípravky používané v Spojených štátoch. Z amerického prehľadu nemožno odvodiť ich dostupnosť na Slovensku ani automatickú vhodnosť konkrétneho postupu pre imunosuprimovaného príjemcu obličky. [1, 2]</p>
<p>Pri prechode do ambulantnej starostlivosti je bezprostredne dôležité, či má pacient prístup k predpísanému lieku počas celej kúry. Dialyzačné alebo transplantačné pracovisko potrebuje vedieť, kedy sa liečba začala, či hnačka ustúpila, aký bol stav hydratácie a kedy pacient užil poslednú dávku. Pri ďalšom telefonáte pre hnačku môže práve dátum ústupu príznakov rozhodnúť, či budeme uvažovať o recidíve, pretrvávajúcej infekcii alebo o návrate pôvodných tráviacich ťažkostí.</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><small><em>Richard R Watkins, Troy King, Tracy L Lemonovich. Management of Clostridioides difficile Infection in Patients With CKD. Am J Kidney Dis. 2026 (online):S0272-6386(26)01269-2. <a href="https://doi.org/10.1053/j.ajkd.2026.07.032" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2026.07.032</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43172536/" target="_blank" rel="noopener noreferrer">PubMed 43172536</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638626012692" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Stuart Johnson, Valéry Lavergne, Andrew M Skinner, Anne J Gonzales-Luna, Kevin W Garey, Ciaran P Kelly, Mark H Wilcox. Clinical Practice Guideline by the Infectious Diseases Society of America (IDSA) and Society for Healthcare Epidemiology of America (SHEA): 2021 Focused Update Guidelines on Management of Clostridioides difficile Infection in Adults. Clin Infect Dis. 2021;73(5):e1029-e1044. <a href="https://doi.org/10.1093/cid/ciab549" target="_blank" rel="noopener noreferrer">DOI 10.1093/cid/ciab549</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34164674/" target="_blank" rel="noopener noreferrer">PubMed 34164674</a> · <a href="https://academic.oup.com/cid/article/73/5/e1029/6298219" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Thomas J Louie, Mark A Miller, Kathleen M Mullane, Karl Weiss, Arnold Lentnek, Yoav Golan, Sherwood Gorbach, Pamela Sears, Youe-Kong Shue, OPT-80-003 Clinical Study Group. Fidaxomicin versus vancomycin for Clostridium difficile infection. N Engl J Med. 2011;364(5):422-31. <a href="https://doi.org/10.1056/NEJMoa0910812" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa0910812</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/21288078/" target="_blank" rel="noopener noreferrer">PubMed 21288078</a> · <a href="https://www.nejm.org/doi/abs/10.1056/NEJMoa0910812" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_clostridioides-difficile-pri-chorobe-obliciek_article',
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
