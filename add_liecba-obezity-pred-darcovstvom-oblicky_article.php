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
    'title' => 'Liečba obezity pred darcovstvom obličky. Kto ju bude hradiť po odbere?',
    'slug' => 'liecba-obezity-pred-darcovstvom-oblicky',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Ochota záujemcov o darcovstvo zvážiť farmakoterapiu obezity sa výrazne menila podľa spôsobu úhrady. V rozhovore pred darcovstvom má svoje miesto aj obdobie po nefrektómii.',
    'content' => <<<'HTML'
<p>Ak záujemca o darcovstvo obličky schudne pri farmakoterapii obezity natoľko, že sa môže vrátiť na vyšetrenie do transplantačného centra, pre príjemcu sa tým môže otvoriť cesta k transplantácii. Pre darcu sa vynára ďalšia otázka. Bude mať možnosť pokračovať v liečbe aj po odbere obličky? Dôležitá je aj menej často vyslovená otázka, čo bude s jeho liečbou, ak sa transplantácia napokon neuskutoční.</p>
<p>Macey Levan a spolupracovníci sa potenciálnych živých darcov s obezitou pýtali, za akých podmienok by zvážili liečbu agonistami receptora pre peptid podobný glukagónu 1 (GLP-1). Odpovede ukazujú, ako veľmi záleží na tom, či sa pri rozhovore o ochote užívať liek uvedie aj to, kto zaň bude platiť a ako dlho. [1]</p>
<figure><img src="img/liecba-obezity-pred-darcovstvom-oblicky.webp" alt="Injekčné pero na stole v ambulancii pri príprave rozhovoru o liečbe obezity." width="1600" height="1000" loading="lazy"></figure>
<h2>Koho sa výskumníci pýtali</h2>
<p>Respondenti sa už zúčastňovali na programe Project Donor zameranom na zmenu životosprávy. V čase prieskumu teda prejavili záujem o darcovstvo aj ochotu venovať sa vlastnej hmotnosti. Ich postoje sa môžu podstatne líšiť od postojov človeka, ktorý sa v centre práve prvý raz informoval o možnosti darovať obličku. [1]</p>
<p>Z 282 respondentov tvorili ženy 70 %. Medián veku bol 42 rokov a medián indexu telesnej hmotnosti 36,1 kg/m². O tejto skupine liekov už počulo 97 % opýtaných a 34 % uviedlo skúsenosť s ich užívaním. Znalosť názvu liekovej skupiny však ešte nevypovedala o predstave, ako dlho bude liečba potrebná. Iba 31 % opýtaných označilo pokračovanie v liečbe za možnosť, ktorá najlepšie zodpovedá snahe znížiť riziko opätovného priberania. [1]</p>
<p>Pri údajoch o prerušení liečby treba sledovať, na ktorú skupinu sa jednotlivé percentá vzťahujú. Spomedzi ľudí s predchádzajúcou skúsenosťou s liekom ho 53 % prestalo užívať. Medzi dôvodmi prerušenia dominovali náklady (75 %). Posledný údaj sa teda nevzťahuje na celý súbor potenciálnych darcov. Finančná prekážka sa objavila už v ich doterajšej skúsenosti. [1]</p>
<h2>Čo sa zmenilo, keď do otázky vstúpila úhrada</h2>
<p>Ak by transplantačné centrum hradilo liek doživotne, 83 % respondentov by veľmi ochotne zvážilo jeho užívanie v súvislosti s darcovstvom. Pri plnej úhrade z vlastných prostriedkov zvolilo rovnakú odpoveď 7 %. V tomto druhom scenári 43 % opýtaných vôbec nebolo ochotných o liečbe uvažovať. Najstálejším prediktorom ochoty v jednotlivých situáciách bola predchádzajúca skúsenosť s liečbou. [1]</p>
<p>Dotazník menil aj vzťah potenciálneho darcu k príjemcovi. Autori hodnotili usporiadané stupne ochoty pomocou ordinálnej logistickej regresie. Pri čítaní výsledku treba zachovať presný význam najvyššej kategórie. Človek môže byť veľmi ochotný zvážiť možnosť a po rozhovore o prínosoch, rizikách a alternatívach ju odmietnuť. Aj po začatí liečby môže zmeniť rozhodnutie o darcovstve.</p>
<p>Z uvedených podielov preto nemožno zostaviť spoľahlivú predpoveď, koľko transplantácií pribudne po zmene úhrady. Medzi ochotou liek zvážiť a odberom obličky zostáva samotné rozhodnutie začať liečbu, jej dostupnosť, tolerancia, dosiahnutá zmena hmotnosti a celý proces posúdenia zdravotného stavu darcu aj príjemcu. Prieskum tieto výsledky nesledoval. [1]</p>
<h2>Po vysadení sa môže významná časť hmotnosti vrátiť</h2>
<p>Istú predstavu o priebehu po skončení liečby poskytuje predĺžené sledovanie účastníkov štúdie STEP 1. Išlo o dospelých s nadváhou alebo obezitou bez diabetu. Po 68 týždňoch ukončili podávanie semaglutidu alebo placeba aj organizovanú intervenciu zameranú na životosprávu. V ďalšom sledovaní vyhodnotili 327 účastníkov. [2]</p>
<p>Pri semaglutide klesla hmotnosť do 68. týždňa priemerne o 17,3 % oproti východiskovej hodnote. Počas ďalšieho roka sa z pôvodného poklesu vrátilo 11,6 percentuálneho bodu. V 120. týždni bola hmotnosť priemerne o 5,6 % nižšia ako na začiatku. Po placebe zodpovedali týmto etapám pokles o 2,0 %, návrat 1,9 percentuálneho bodu a výsledný pokles o 0,1 %. [2]</p>
<p>Predĺžené sledovanie malo prieskumný charakter. Pokračovala v ňom vybraná časť pôvodného súboru a súčasne sa skončila aj podpora životosprávy. Nedá sa preto presne oddeliť vplyv vysadenia lieku od ostatných zmien. Účastníci navyše neboli vybraní ako darcovia obličky. Údaje poskytujú dôvod prediskutovať možnosť opätovného priberania, ale neurčujú prognózu konkrétneho človeka po nefrektómii. [2]</p>
<h2>Ako oddeliť posúdenie darcu od rozhodnutia o liečbe</h2>
<p>Usmernenie organizácie Kidney Disease: Improving Global Outcomes (KDIGO) pre živých darcov odporúča pri obezite s indexom telesnej hmotnosti nad 30 kg/m² rozhodovať individuálne podľa demografických a zdravotných charakteristík kandidáta a hranice rizika, ktorú transplantačný program považuje za prijateľnú. Samotné prekročenie jednej hodnoty smerom nadol tak ešte neznamená súhlas s odberom. [3]</p>
<p>Pre rozhovor má význam oddeliť dve rozhodnutia. Prvé sa týka liečby obezity v záujme samotného záujemcu o darcovstvo. Druhé sa týka prijateľnosti dlhodobého rizika po odbere obličky. Ak ich spojíme do prísľubu, že po schudnutí sa odber určite uskutoční, môže vzniknúť očakávanie, ktoré po doplnení ďalších vyšetrení nebude možné splniť.</p>
<p>Rovnako citlivo treba odlíšiť nemožnosť platiť za liek od postoja k darcovstvu. Pri podmienke samoplatby môže rovnakú odpoveď dať človek, ktorý liek nechce užívať, aj človek, ktorý by v liečbe rád pokračoval, ale nemá z čoho ju uhradiť. Zápis o „nedostatočnej motivácii“ by v druhom prípade skreslil skutočný dôvod.</p>
<h2>Kto prevezme ďalšiu starostlivosť</h2>
<p>Pred začatím liečby je užitočné ujasniť si, kto bude sledovať jej účinok a toleranciu, kedy sa opätovne posúdi možnosť darcovstva a aký postup je dostupný pri prerušení úhrady. Rovnaký plán by mal byť zrozumiteľný aj pre prípad, že príjemca dostane obličku od iného darcu alebo záujemca svoje rozhodnutie zmení. Ide o praktické dôsledky prieskumu, nie o skúšaný model financovania.</p>
<p>Doživotná úhrada transplantačným centrom bola v dotazníku hypotetickou možnosťou. Nemožno ju prezentovať ako existujúci nárok na Slovensku. Otázku, ktorú otvorila, však možno položiť pri každom vyšetrení potenciálneho darcu. Ako bude vyzerať jeho ďalšia starostlivosť, keď už výsledok transplantačného výkonu nebude dôvodom na pokračovanie liečby?</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><small><em>Macey L Levan, Katya Kaplow, Kelly Terlizzi, Jasmine M Akhtar, Karen B Vanterpool, Josie Maier, Davis Johnstone, Daniela Shuman, Carolyn N Sidoti, Dorry L Segev, Allan B Massie, Ali B Abbasi, Babak J Orandi. Awareness, Use, and Willingness to Consider Glucagon-Like Peptide-1 Receptor Agonists for Donation Among Potential Living Donors with Obesity. Clin J Am Soc Nephrol. 2026 (online). <a href="https://doi.org/10.2215/CJN.0000001276" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.0000001276</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43171134/" target="_blank" rel="noopener noreferrer">PubMed 43171134</a> · <a href="https://www.ovid.com/10.2215/CJN.0000001276" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>John P H Wilding, Rachel L Batterham, Melanie Davies, Luc F Van Gaal, Kristian Kandler, Katerina Konakli, Ildiko Lingvay, Barbara M McGowan, Tugce Kalayci Oral, Julio Rosenstock, Thomas A Wadden, Sean Wharton, Koutaro Yokote, Robert F Kushner, STEP 1 Study Group. Weight regain and cardiometabolic effects after withdrawal of semaglutide: The STEP 1 trial extension. Diabetes Obes Metab. 2022;24(8):1553-1564. <a href="https://doi.org/10.1111/dom.14725" target="_blank" rel="noopener noreferrer">DOI 10.1111/dom.14725</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35441470/" target="_blank" rel="noopener noreferrer">PubMed 35441470</a> · <a href="https://dom-pubs.pericles-prod.literatumonline.com/doi/10.1111/dom.14725" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Krista L Lentine, Bertram L Kasiske, Andrew S Levey, Patricia L Adams, Josefina Alberú, Mohamed A Bakr, Lorenzo Gallon, Catherine A Garvey, Sandeep Guleria, Philip Kam-Tao Li, Dorry L Segev, Sandra J Taler, Kazunari Tanabe, Linda Wright, Martin G Zeier, Michael Cheung, Amit X Garg. KDIGO Clinical Practice Guideline on the Evaluation and Care of Living Kidney Donors. Transplantation. 2017;101(8S Suppl 1):S1-S109. <a href="https://doi.org/10.1097/TP.0000000000001769" target="_blank" rel="noopener noreferrer">DOI 10.1097/TP.0000000000001769</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/28742762/" target="_blank" rel="noopener noreferrer">PubMed 28742762</a> · <a href="https://journals.lww.com/00007890-201708001-00006" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_liecba-obezity-pred-darcovstvom-oblicky_article',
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
