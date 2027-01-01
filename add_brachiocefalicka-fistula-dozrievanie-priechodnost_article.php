<?php

declare(strict_types=1);

if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

$articles = [[
    'title' => 'Dozrievanie a priechodnosť brachiocefalickej fistuly',
    'slug' => 'brachiocefalicka-fistula-dozrievanie-priechodnost',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Pri brachiocefalickej fistule dosiahol súhrnný odhad zlyhania dozrievania 18 %. Ročná primárna priechodnosť bola 63 %. Každý z týchto údajov odpovedá na inú otázku.',
    'content' => <<<'HTML'
<p>Ak pacient po roku naďalej používa na hemodialýzu svoju brachiocefalickú fistulu, považuje ju spravidla za funkčnú. Ak medzitým podstúpil angioplastiku stenózy odvodnej žily, v hodnotení primárnej priechodnosti sa sledované obdobie skončilo už dňom výkonu. Opačná situácia nastáva pri fistule s dobre hmatným vírom, ktorú pre jej hĺbku alebo krátky úsek vhodný na punkciu zatiaľ nemožno spoľahlivo používať.</p>
<p>Tieto rozdiely treba mať na pamäti pri čítaní metaanalýzy 89 štúdií so 16 427 brachiocefalickými artériovenóznymi fistulami. Súhrnný odhad zlyhania dozrievania bol 18 % s 95 % intervalom spoľahlivosti od 15 do 22 %. Odhad primárnej priechodnosti dosahoval po 30 dňoch 95 %, po roku 63 % a po troch rokoch 45 %. Pri všetkých hodnotených výsledkoch bola medzi štúdiami výrazná heterogenita. [1]</p>
<figure><img src="img/brachiocefalicka-fistula-dozrievanie-priechodnost.webp" width="1600" height="1000" alt="Povrchová žila na ramene nad lakťovou jamkou po vytvorení cievneho prístupu." loading="lazy"></figure>
<h2>Kde sa začína a kde sa končí sledovanie</h2>
<p>Pri brachiocefalickej fistule sa vytvára spojenie medzi ramennou tepnou (arteria brachialis) a povrchovou žilou na palcovej strane končatiny (vena cephalica) v oblasti lakťovej jamky alebo na ramene. V úvahe o tomto prístupe býva dôležité, či je možné vytvoriť distálnejšiu fistulu na predlaktí, ako sa skončili predchádzajúce výkony a kedy bude pacient potrebovať použiteľný prístup. Samotné poradie výkonov v anatomickom smere od zápästia k ramenu nevystihuje celú situáciu. [1, 2]</p>
<p>Odporúčania americkej iniciatívy Kidney Disease Outcomes Quality Initiative (KDOQI) definujú primárnu priechodnosť od vytvorenia prístupu po prvú trombózu alebo prvý zásah, ktorý má umožniť, udržať alebo obnoviť jeho priechodnosť. Po úspešnej úprave stenózy môže zostať fistula použiteľná ešte dlho. Ak nás zaujíma celé obdobie jej využívania, potrebujeme údaje aj o ďalších intervenciách, prerušení používania a definitívnej strate prístupu. [2]</p>
<p>Pri hodnotení dozrievania záleží na tom, či štúdia vyžadovala úspešnú opakovanú punkciu, dosiahnutie potrebného prietoku pri dialýze alebo určitý ultrasonografický nález. Rovnako záleží na tom, či medzi úspešne dozreté fistuly započítala aj tie, ktorým k použiteľnosti pomohol ďalší výkon. Fistula po asistovanom dozretí môže byť pre pacienta veľmi dobrým výsledkom, hoci do skupiny spontánne dozretých už nikdy patriť nebude. [2, 3]</p>
<h2>Ako čítať súhrnné percentá</h2>
<p>Maria Carvalho-Ferreira a spolupracovníci vyhľadávali publikácie v databázach PubMed, Web of Science a Scopus. Na spoločný odhad použili model s náhodnými efektmi. Rozdiely medzi štúdiami skúmali jednopremennou metaregresiou. Údaj o počte fistúl sa vzťahuje na celý systematický prehľad. V abstrakte chýbajú samostatné menovatele pre jednotlivé časové body a výsledky. [1]</p>
<p>Z toho vyplývajú dve obmedzenia. Po prvé, vynásobením celkového počtu fistúl súhrnným percentom nedostaneme spoľahlivý počet fistúl, ktoré nedozreli. Jednotlivé štúdie majú pri spoločnom odhade rôznu váhu. Po druhé, percentá priechodnosti nemožno poskladať do jednej krivky pre nemennú skupinu pacientov. Počet pracovísk, ktoré publikovali dlhodobé sledovanie, sa mohol líšiť od počtu pracovísk s údajmi z prvého mesiaca.</p>
<p>Interval spoľahlivosti pri zlyhaní dozrievania vyjadruje neistotu súhrnného odhadu. Oveľa širšie môže byť rozpätie výsledkov, ktoré by sme očakávali v ďalšom stredisku. Rozdiely môže vytvárať výber ciev, zastúpenie ľudí s predchádzajúcim neúspešným prístupom, spôsob kontroly po operácii aj miestna dostupnosť výkonu na podporu dozretia. Z abstraktu nemožno určiť, aký podiel heterogenity pripadá na jednotlivé okolnosti. [1]</p>
<h2>Priemer tepny a spôsob našitia anastomózy</h2>
<p>V metaregresii sa väčší predoperačný priemer ramennej tepny spájal s menšou pravdepodobnosťou zlyhania dozrievania. Podobnú súvislosť autori pozorovali pri anastomóze konca žily na bok tepny. Priemer tepny hodnotili ako spojitú premennú. Výsledok neurčuje minimálny priemer, pod ktorým by vytvorenie fistuly nemalo význam. [1]</p>
<p>Metaregresia porovnáva vlastnosti súborov. Pracovisko, ktoré častejšie používa určitú techniku, môže mať súčasne iný spôsob výberu pacientov a iné skúsenosti s následnou starostlivosťou. Jednopremenná analýza nedokáže tieto vplyvy spoľahlivo oddeliť. Predpoklad, že samotná zmena techniky zlepší výsledok u konkrétneho pacienta, zostáva hypotézou.</p>
<h2>Čo sa dá zistiť po vytvorení fistuly</h2>
<p>V prospektívnej multicentrickej štúdii Hemodialysis Fistula Maturation hodnotili u 602 účastníkov prietok, priemer a hĺbku fistuly na prvý deň, po dvoch týždňoch a po šiestich týždňoch. Spoločne poskytli stredne presnú predpoveď klinického dozretia. Výsledky sa medzi pracoviskami líšili aj po zohľadnení týchto meraní. Súbor zahŕňal rôzne lokalizácie fistúl. Jeho význam pre brachiocefalickú fistulu spočíva najmä v ukážke, čo možno zistiť po operácii nad rámec pôvodného priemeru ciev. [4]</p>
<p>V ďalšej analýze tej istej štúdie vybrali 491 pacientov bez trombózy a bez intervencie pred ultrasonografickou kontrolou v šiestom týždni. O punkciu sa pokúsili u 443 a napokon sa podarila u 430. Z týchto 430 dosiahlo klinické dozretie bez pomoci 263 a po ďalšom výkone 118. Takto podrobne opísaný výber vysvetľuje, prečo sa úspešnosť medzi fistulami po úspešnej punkcii nedá porovnávať s úspešnosťou všetkých chirurgicky vytvorených fistúl. [3]</p>
<h2>Čas do prvej punkcie ako ukazovateľ práce strediska</h2>
<p>V uvedenej analýze štúdie Hemodialysis Fistula Maturation hodnotili autori osobitne pacientov, ktorí už pred operáciou podstupovali udržiavaciu hemodialýzu. Pri každom ďalšom mesiaci medzi operáciou a prvou punkciou bol pomer šancí dozretia bez dodatočného výkonu 0,81 s 95 % intervalom spoľahlivosti od 0,76 do 0,88. Záležalo aj na intervale od prvého pokusu po úspešnú punkciu. Pri každom ďalšom týždni bol pomer šancí 0,87 s intervalom od 0,83 do 0,94. [3]</p>
<p>Takýto vzťah môže mať viac príčin. Nevhodné miesto na punkciu, hĺbka žily alebo neuspokojivý vývoj prietoku môžu viesť súčasne k odkladu punkcie aj k potrebe ďalšieho výkonu. Opačným problémom je organizačný odklad v čase, keď sa už prístup používať dá. Zo spoločného odhadu nemožno odvodiť, že skorší vpich urýchli dozrievanie každej fistuly.</p>
<p>Pri rozbore vlastných výsledkov by preto pomohlo rozlíšiť dátum, keď tím vyhodnotil fistulu ako pripravenú na punkciu, dátum prvého pokusu a začiatok pravidelného používania. Ak k odkladu došlo ešte pred posúdením prístupu, riešenie sa bude líšiť od situácie, keď sa napriek priaznivému nálezu punkcie opakovane nedaria. Z hľadiska pacienta môžu obe situácie predĺžiť používanie katétra.</p>
<h2>Nezabudnúť na prekrvenie ruky</h2>
<p>Súhrnný výskyt syndrómu odklonu krvi s ischémiou ruky dosiahol v metaanalýze 4 %. Pri zhodnotení konkrétneho prístupu preto popri víre a šeleste patrí pozornosť aj prekrveniu ruky, bolesti a zmene citlivosti či funkcie prstov. Dobrá priechodnosť fistuly nevylučuje poruchu distálneho prekrvenia. [1, 2]</p>
<p>KDOQI na základe názoru odborníkov uvádza kontrolu pooperačných komplikácií do dvoch týždňov a posúdenie dozrievania v období štyroch až šiestich týždňov. Ak priebeh nezodpovedá očakávaniu, nasleduje ďalšie vyšetrenie. Pri prejavoch ischémie sa naliehavosť riadi klinickým stavom. [2]</p>
<p>Pri rozhovore pred operáciou možno pacientovi vysvetliť oddelene pravdepodobnosť, že sa cez fistulu vôbec začne dialyzovať, a možnosť, že na udržanie jej funkcie bude potrebovať ďalší výkon. Ak má stredisko vlastné výsledky, najviac pomôže uviesť aj čas do prvej spoľahlivej dialýzy a čas do odstránenia katétra. Tieto údaje zo samotnej ročnej primárnej priechodnosti nevyčítame.</p>
<h2>Literatúra a ďalšie zdroje</h2>
<ol>
<li><small><em>Maria Carvalho-Ferreira, João Rocha-Neves, Lara Dias, Adelino Leite-Moreira, José Oliveira-Pinto. Patency and maturation rates after brachial-cephalic arteriovenous fistulas: Systematic review with meta-analysis. The Journal of Vascular Access. 2026, publikované online. <a href="https://doi.org/10.1177/11297298261511987" target="_blank" rel="noopener noreferrer">DOI 10.1177/11297298261511987</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43242379/" target="_blank" rel="noopener noreferrer">PubMed 43242379</a> · <a href="https://journals.sagepub.com/doi/10.1177/11297298261511987" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Charmaine E Lok, Thomas S Huber, Timmy Lee, Surendra Shenoy, Alexander S Yevzlin, Kenneth Abreo, Michael Allon, Arif Asif, Brad C Astor, Marc H Glickman, Janet Graham, Louise M Moist, Dheeraj K Rajan, Cynthia Roberts, Tushar J Vachharajani, Rudolph P Valentini, National Kidney Foundation. KDOQI Clinical Practice Guideline for Vascular Access: 2019 Update. American Journal of Kidney Diseases. 2020, 75 (4 Suppl 2), S1 až S164. <a href="https://doi.org/10.1053/j.ajkd.2019.12.001" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2019.12.001</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32778223/" target="_blank" rel="noopener noreferrer">PubMed 32778223</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638619311370" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Michael Allon, Peter B Imrey, Alfred K Cheung, Milena Radeva, Charles E Alpers, Gerald J Beck, Laura M Dember, Alik Farber, Tom Greene, Jonathan Himmelfarb, Thomas S Huber, James S Kaufman, John W Kusek, Prabir Roy-Chaudhury, Michelle L Robbin, Miguel A Vazquez, Harold I Feldman, Hemodialysis Fistula Maturation (HFM) Study Group. Relationships Between Clinical Processes and Arteriovenous Fistula Cannulation and Maturation: A Multicenter Prospective Cohort Study. American Journal of Kidney Diseases. 2018, 71 (5), 677 až 689. <a href="https://doi.org/10.1053/j.ajkd.2017.10.027" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2017.10.027</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/29398178/" target="_blank" rel="noopener noreferrer">PubMed 29398178</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638617311307" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Michelle L Robbin, Tom Greene, Michael Allon, Laura M Dember, Peter B Imrey, Alfred K Cheung, Jonathan Himmelfarb, Thomas S Huber, James S Kaufman, Milena K Radeva, Prabir Roy-Chaudhury, Yan-Ting Shiu, Miguel A Vazquez, Heidi R Umphrey, Lauren Alexander, Carl Abts, Gerald J Beck, John W Kusek, Harold I Feldman, Hemodialysis Fistula Maturation Study Group. Prediction of Arteriovenous Fistula Clinical Maturation from Postoperative Ultrasound Measurements: Findings from the Hemodialysis Fistula Maturation Study. Journal of the American Society of Nephrology. 2018, 29 (11), 2735 až 2744. <a href="https://doi.org/10.1681/ASN.2017111225" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.2017111225</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30309898/" target="_blank" rel="noopener noreferrer">PubMed 30309898</a> · <a href="https://www.ovid.com/00001751-201811000-00016" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$suppressNewsletter = true;
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'suppress_newsletter' => $suppressNewsletter,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_brachiocefalicka-fistula-dozrievanie-priechodnost_article',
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
        exit(1);
    }
    foreach ($result['verified_suppressed'] as $verifiedSlug) {
        echo "$verifiedSlug: 0 avíz v oboch frontoch, bez odkazu vo výbere aj v HTML týždenného prehľadu.\n";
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
