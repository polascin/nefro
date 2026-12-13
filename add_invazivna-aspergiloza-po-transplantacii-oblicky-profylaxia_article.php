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
    'title' => 'Invazívna aspergilóza po transplantácii obličky a hranice plošnej profylaxie',
    'slug' => 'invazivna-aspergiloza-po-transplantacii-oblicky-profylaxia',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Invazívna aspergilóza po transplantácii obličky má závažnú prognózu. Prečo dostupné údaje nepodporujú profylaxiu u všetkých príjemcov a čo vieme o riziku po komplikovanom priebehu?',
    'content' => <<<'HTML'
<p>Pri rozhodovaní o profylaxii invazívnej aspergilózy po transplantácii obličky sa stretávame s dvoma na prvý pohľad protichodnými údajmi. Ochorenie sa vyskytuje u malej časti príjemcov. Ak sa však rozvinie, prognóza je nepriaznivá. Závisí od toho, ktorú skupinu pacientov máme pred sebou. Inak vyzerá rozhodovanie pri nekomplikovanom priebehu po transplantácii a inak po reoperácii, liečbe rejekcie a prekonanej bakteriálnej infekcii. [1, 2]</p>
<p>Americká spoločnosť pre infekčné choroby (Infectious Diseases Society of America, IDSA) v roku 2026 zverejnila druhú časť aktualizovaných usmernení o prevencii invazívnej aspergilózy u dospelých po transplantácii solídnych orgánov. Venuje sa príjemcom pečene, obličky a pankreasu. Pre príjemcov obličky autori uzatvárajú, že dostupné dôkazy nepodporujú podávanie profylaxie proti aspergilom všetkým príjemcom. Tento záver sa vzťahuje na prevenciu pred vznikom infekcie. Pri podozrení na už prebiehajúce ochorenie sa klinická otázka zásadne mení. [1]</p>
<figure><img src="img/invazivna-aspergiloza-po-transplantacii-oblicky-profylaxia.webp" alt="Štylizovaná mikroskopická ilustrácia konídiovej hlavičky plesne rodu Aspergillus." width="1600" height="1000" loading="lazy"></figure>
<h2>Prečo záleží na transplantovanom orgáne</h2>
<p>Pri čítaní spoločného usmernenia pre niekoľko orgánov je ľahké preniesť odporúčanie z jednej kapitoly do druhej. Pri transplantácii pečene panel osobitne hodnotil plošnú profylaxiu, profylaxiu u vybraných vysokorizikových pacientov a postup bez profylaxie. Proti plošnému podávaniu formuloval podmienené odporúčanie pri nízkej istote dôkazov. Cielenú profylaxiu u vysokorizikových príjemcov pečene navrhuje pri veľmi nízkej istote dôkazov. [1]</p>
<p>V kapitole o obličke sa panel opiera najmä o prehľad výskytu ochorenia a o okolnosti, ktoré môžu riziko zvyšovať. Záver o malom očakávanom prínose plošnej profylaxie neposkytuje súčasne overený návod na výber príjemcov obličky na cielenú profylaxiu. Indikačné kritériá určené pre transplantáciu pečene preto nemožno prevziať bez osobitných dôkazov. [1]</p>
<p>Dôležité je aj to, čo sa v dokumentácii označuje ako antimykotická profylaxia. Lokálna prevencia kandidózy slizníc v perioperačnom období sleduje iný cieľ ako prevencia invazívnej infekcie vyvolanej aspergilmi. Ak retrospektívna štúdia uvádza len údaj o použití antimykotika bez ďalšieho spresnenia, vzniká neistota už pri zaradení pacienta medzi osoby s profylaxiou alebo bez nej. Na nejednotné zaznamenávanie profylaxie upozorňuje aj samotný panel. [1]</p>
<h2>Dva odhady výskytu z dvoch typov údajov</h2>
<p>V prehľade 34 observačných štúdií publikovaných od roku 2000 do roku 2025 bolo spolu 35 240 príjemcov obličky. Autori zistili 328 prípadov dokázanej alebo pravdepodobnej invazívnej aspergilózy. Súhrnný odhad výskytu bol 0,8 % s 95 % intervalom spoľahlivosti od 0,6 do 1,2 %. Vychádzal zo štúdií, v ktorých sa používali medzinárodné kritériá invazívnej mykotickej infekcie alebo porovnateľné definície. [1]</p>
<p>Počet prípadov a súhrnný odhad sú dva rozdielne spôsoby opisu údajov. Pri jednoduchom spočítaní všetkých pacientov má každý príjemca rovnakú váhu. Pri súhrnnom odhade zo štúdií záleží na tom, ako sa výsledky jednotlivých súborov kombinujú. Hodnotu uvádzanú panelom preto nemožno automaticky nahradiť podielom zo súčtu čitateľov a menovateľov. Podobne jej nemožno priradiť jednotné ročné obdobie, ak sa sledovanie medzi štúdiami líšilo. [1]</p>
<p>Samostatne panel uvádza dve veľké americké registrové práce so spolu 90 608 pacientmi. Prípady v nich identifikovali podľa kódov používaných pri vykazovaní zdravotnej starostlivosti. Súhrnný odhad bol 0,4 % s 95 % intervalom spoľahlivosti od 0,2 do 0,6 %. Štúdie vychádzali z rozdielnych období a v mnohých prípadoch mali k dispozícii iba prvú hospitalizáciu. [1]</p>
<p>Nižšia hodnota z registrov neznamená, že sa medzičasom podarilo znížiť výskyt infekcie na polovicu. Zmenila sa definícia prípadu aj spôsob jeho vyhľadávania. Kód diagnózy v administratívnej databáze nemusí byť podložený rovnakou kombináciou klinických, zobrazovacích a mykologických nálezov, akú vyžadovala klinická štúdia. Infekcia diagnostikovaná až pri ďalšom prijatí mohla z pozorovania úplne vypadnúť. [1]</p>
<p>Ani klinické súbory nezachytávajú všetky prípady rovnako. Šesť štúdií uvádzalo len pľúcnu formu aspergilózy. V niektorých súboroch boli spolu dospelí a deti. Väčšina prác bola retrospektívna a pochádzala z jedného centra. V priebehu rokov sa menila dostupnosť diagnostických metód. Pri prenose výsledkov na konkrétne transplantačné pracovisko sú preto dôležité aj miestne podmienky a spôsob evidencie prípadov. [1]</p>
<h2>Čo znamená údaj o úmrtnosti</h2>
<p>Údaje o prežívaní boli k dispozícii pri 124 prípadoch invazívnej aspergilózy. V tejto podskupine dosiahla jednoročná úmrtnosť zo všetkých príčin 45 %. Pri čítaní takého údaja je potrebné zachovať menovateľ aj príčinu úmrtia presne tak, ako ich autori vymedzili. Výsledok sa týka pacientov s infekciou a dostupným údajom o prežívaní. Zahŕňa úmrtia z akejkoľvek príčiny. [1]</p>
<p>Bez ďalších údajov nevieme, v čom sa prípady s dostupným sledovaním líšili od ostatných. Nie je známe ani to, koľkým úmrtiam by sa dalo predísť zabránením samotnej infekcii. Ak pacient po komplikovanej transplantácii zároveň potrebuje dialýzu, podstúpil ďalšiu operáciu a prekonal rejekciu, jeho prognózu ovplyvňuje viacero dejov. Vynásobením súhrnného výskytu infekcie úmrtnosťou vybranej podskupiny by sme nezískali spoľahlivý odhad prínosu profylaxie. [1, 2]</p>
<h2>Ako sa mení riziko po transplantácii</h2>
<p>Systematický prehľad rizikových faktorov zahŕňal 11 štúdií prípadov a kontrol. Porovnávali 319 príjemcov obličky s invazívnou aspergilózou a 835 kontrol. Potreba hemodialýzy po transplantácii súvisela s vyššou šancou invazívnej aspergilózy. Pomer šancí bol 3,69 s 95 % intervalom spoľahlivosti od 2,13 do 6,37. Pri opakovanom chirurgickom zákroku bol pomer šancí 6,28 s intervalom od 1,67 do 23,66. Široké rozpätie druhého intervalu vystihuje neistotu o veľkosti asociácie. [2]</p>
<p>Pri prekonanej bakteriálnej infekcii bol pomer šancí 7,51 s 95 % intervalom spoľahlivosti od 4,37 do 12,91. Pri akútnej rejekcii dosiahol 3,01 s intervalom od 1,78 do 5,09. Asociácia sa zistila aj pri cytomegalovírusovej infekcii alebo chorobe. Rozhodovanie sa teda neopiera iba o charakteristiky príjemcu známe pred transplantáciou. Podstatná časť informácií pribudne až počas ďalšej liečby. [2]</p>
<p>Potreba dialýzy môže sprevádzať oneskorený nástup funkcie štepu aj závažné komplikácie. Podobne sa pri rejekcii nedá bez podrobnejších údajov oddeliť vplyv samotnej príhody od dôsledkov zintenzívnenej imunosupresie. Asociácia s hemodialýzou preto nedokazuje, že dialyzačná procedúra zapríčinila infekciu. Pre nefrológa je užitočnejšia informácia o priebehu, ktorý k potrebe dialýzy viedol. [1, 2]</p>
<p>Jednotlivé pomery šancí nemožno u toho istého pacienta násobiť. Rizikové okolnosti sa prekrývajú a v štúdiách prípadov a kontrol je počet kontrol daný aj spôsobom výberu. Z výsledkov preto neodčítame individuálne absolútne riziko ani hranicu, od ktorej by prínos profylaxie spoľahlivo prevážil nad jej nežiaducimi účinkami. [2]</p>
<h2>Dôsledky pre spoluprácu transplantačného centra a nefrológa</h2>
<p>Pri prepustení z transplantačného centra je na posúdenie rizika užitočná časová postupnosť komplikácií. Samotný údaj o aktuálnej udržiavacej imunosupresii nezachytí nedávnu liečbu rejekcie. Dnešná priaznivá funkcia štepu zase nevypovedá o tom, či príjemca po operácii potreboval dialýzu alebo reoperáciu. Podobne záleží na druhu a čase prekonanej infekcie. Tieto údaje môžu ovplyvniť, ako skoro sa pri novom pľúcnom náleze začne uvažovať aj o invazívnej aspergilóze. [1, 2]</p>
<p>Autori metaanalýzy odporúčajú u príjemcov s viacerými rizikovými okolnosťami zvýšenú pozornosť pri podozrení na infekciu. Panel IDSA označuje za otvorené najmä presnejšie vymedzenie rizika pri retransplantácii a po zosilnení imunosupresie. Klinicky potrebujeme vedieť, u koho riziko stúpa, kedy je najvyššie a ako dlho pretrváva. Až v takto určenej skupine možno spoľahlivo porovnať prínosy a nevýhody cielenej profylaxie. [1, 2]</p>
<p>Pre dnešné rozhodovanie má význam zachovať rozdiel medzi dvoma situáciami. U príjemcu bez prejavov infekcie dostupné údaje nepodporujú automatické nasadenie profylaxie proti aspergilom na základe samotnej transplantácie obličky. U pacienta po komplikovanom priebehu s novým klinickým nálezom by sa však nízky priemerný výskyt v celej populácii nemal stať dôvodom na vyradenie aspergilózy z diferenciálnej diagnostiky. [1, 2]</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><small><em>M Hong Nguyen, Jo-Anne H Young, Shahid Husain, Nitipong Permpalung, David R Andes, Miranda So, Monica I Ardura, Antonio C Arrieta, Eric J Bow, Pranatharthi H Chandrasekar, Sharon C-A Chen, Sarah P Hammond, Sophia A Koo, Thomas F Patterson, George R Thompson, Mindy G Schuster, C Orla Morrissey, Valéry Lavergne. 2026 IDSA Clinical Practice Guidelines on Prevention of Invasive Aspergillosis in Adult Solid Organ Transplant Recipients - Liver, Kidney and Pancreas Transplant Recipients. Clin Infect Dis. 2026 (online):ciag433. <a href="https://doi.org/10.1093/cid/ciag433" target="_blank" rel="noopener noreferrer">DOI 10.1093/cid/ciag433</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43062965/" target="_blank" rel="noopener noreferrer">PubMed 43062965</a> · <a href="https://academic.oup.com/cid/advance-article/doi/10.1093/cid/ciag433/9104432" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://www.idsociety.org/globalassets/idsa/practice-guidelines/asper-2026/asppx-liver-kidney-pancreas-manuscript.pdf" target="_blank" rel="noopener noreferrer">Usmernenie, s. 24 a 25</a></em></small></li>
<li><small><em>María Asunción Pérez-Jacoiste Asín, Francisco López-Medrano, Mario Fernández-Ruiz, Jose Tiago Silva, Rafael San Juan, Dimitrios P Kontoyiannis, José María Aguado. Risk factors for the development of invasive aspergillosis after kidney transplantation: Systematic review and meta-analysis. Am J Transplant. 2021;21(2):703-716. <a href="https://doi.org/10.1111/ajt.16248" target="_blank" rel="noopener noreferrer">DOI 10.1111/ajt.16248</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32780498/" target="_blank" rel="noopener noreferrer">PubMed 32780498</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S1600613522083940" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_invazivna-aspergiloza-po-transplantacii-oblicky-profylaxia_article',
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
