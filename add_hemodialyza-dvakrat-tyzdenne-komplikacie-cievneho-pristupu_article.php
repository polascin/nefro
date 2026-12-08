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
    'title' => 'Hemodialýza dvakrát týždenne a komplikácie cievneho prístupu',
    'slug' => 'hemodialyza-dvakrat-tyzdenne-komplikacie-cievneho-pristupu',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'V kohorte DOMESTICO s 1227 pacientmi mala hemodialýza dvakrát týždenne o 39 % nižšie riziko komplikácií arteriovenózneho prístupu. Pri katétroch sa riziko nelíšilo. Ide o observačné údaje.',
    'content' => <<<'HTML'
<p>Holandsko-belgická prospektívna kohorta DOMESTICO porovnala komplikácie cievneho prístupu u 1227 pacientov, ktorí začínali hemodialýzu dvakrát alebo trikrát týždenne. Pri dialýze dvakrát týždenne bolo riziko komplikácií arteriovenózneho prístupu o 39 % nižšie (HR 0,61; 95 % CI od 0,43 do 0,88). Pri katétroch sa riziko nelíšilo. Ide o observačné údaje, nie o randomizované porovnanie. [1]</p>
<figure><img src="img/hemodialyza-dvakrat-tyzdenne-komplikacie-cievneho-pristupu.jpg" width="1600" height="1000" loading="lazy" alt="Predlaktie s napojenými dialyzačnými ihlami a krvnými linkami."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Prečo na frekvencii dialýzy záleží aj z pohľadu cievneho prístupu</h2>
<p>Komplikácie cievneho prístupu patria k najčastejším príčinám hospitalizácie hemodialyzovaných pacientov. Podľa údajov citovaných autormi tvoria v prvom roku dialýzy približne 18 až 33 % všetkých hospitalizácií. [1] Arteriovenózna fistula zostáva prístupom s najnižším rizikom stenózy, trombózy a infekcie, napriek tomu si často vyžaduje opakované intervencie. Odporúčanie KDOQI z roku 2019 preto kladie dôraz na individuálny plán cievneho prístupu ako súčasť celkového plánu liečby zlyhania obličiek (ESKD Life-Plan). [2]</p>
<p>Inkrementálna hemodialýza, teda začiatok liečby menším počtom sedení pri zachovanej reziduálnej funkcii obličiek, sa zvyčajne obhajuje šetrením reziduálnej funkcie a menšou záťažou pacienta. Otázka, či nižšia frekvencia mení aj osud cievneho prístupu, bola doteraz skúmaná najmä v malých retrospektívnych súboroch s krátkym sledovaním.</p>
<h2>Metodika</h2>
<p>Van Lieshout a spolupracovníci využili údaje štúdie DOMESTICO, multicentrickej observačnej kohorty z 59 dialyzačných centier v Holandsku a Belgicku. Údaje sa získavali priamo zo zdravotnej dokumentácie pod dohľadom miestnych lekárov. Z 2110 pacientov zaradili 1227 dospelých, ktorí začali hemodialýzu dvakrát týždenne (246) alebo trikrát týždenne (981). Medián sledovania bol 24 mesiacov (interkvartilové rozpätie od 18 do 36). [1]</p>
<p>Komplikácie rozdelili podľa typu prístupu na komplikácie arteriovenóznej fistuly alebo graftu a komplikácie centrálneho žilového katétra. Analýzu urobili rekurentným Markovovým multistavovým modelom, ktorý umožňuje opakované udalosti a prechody medzi typmi prístupu. Model upravili o pohlavie, vek, index telesnej hmotnosti, Charlsonov index komorbidity, akútny začiatok dialýzy a interdialyzačný prírastok hmotnosti. Chýbajúce údaje doplnili viacnásobnou imputáciou. [1]</p>
<h2>Výsledky</h2>
<p>Zlyhanie arteriovenózneho prístupu vrcholilo v oboch skupinách počas prvých 12 mesiacov, v skupine s dialýzou dvakrát týždenne však potom klesalo rýchlejšie. Podobne sa správala prevalencia rádiologických intervencií, ktorá bola v skupine s dialýzou trikrát týždenne vyššia a klesala pomalšie. Najčastejšou komplikáciou arteriovenózneho prístupu bola stenóza alebo trombóza vyžadujúca perkutánnu transluminálnu angioplastiku. Komplikácie katétrov vrátane infekcií boli v oboch skupinách zriedkavé a porovnateľné. [1]</p>
<div class="table-responsive" role="region" aria-label="Riziko komplikácií cievneho prístupu podľa frekvencie hemodialýzy" tabindex="0">
<table>
<thead><tr><th scope="col">Komplikácie</th><th scope="col">Dvakrát verzus trikrát týždenne</th></tr></thead>
<tbody>
<tr><th scope="row">Arteriovenózna fistula alebo graft</th><td>HR 0,61 (95 % CI od 0,43 do 0,88)</td></tr>
<tr><th scope="row">Centrálny žilový katéter</th><td>HR 1,09 (95 % CI od 0,41 do 2,93)</td></tr>
</tbody>
</table>
</div>
<p>Pri katétroch je interval spoľahlivosti veľmi široký. Výsledok preto nevylučuje ani podstatné zvýšenie, ani podstatné zníženie rizika a nemožno ho čítať ako dôkaz rovnakej bezpečnosti.</p>
<h2>Možné vysvetlenia</h2>
<p>Autori uvádzajú tri mechanizmy, ktoré považujú za pravdepodobné, no štúdia ich priamo neskúmala. Približne 80 % trombóz arteriovenózneho prístupu vzniká na podklade stenózy z neointimálnej hyperplázie. Častejšia dialýza znamená častejšiu expozíciu endotelu turbulentnému prúdeniu a vyššiemu intraluminálnemu tlaku. Intradialyzačná hypotenzia, ktorá spomaľuje prietok a podporuje trombózu, je pri dialýze trikrát týždenne častejšia. A napokon, viac sedení znamená viac vpichov ihiel a viac mechanického poškodenia steny cievy. [1]</p>
<p>Treba zdôrazniť aj opačný pohľad. Pacienti, ktorým lekár navrhne dialýzu dvakrát týždenne, majú zvyčajne zachovanú reziduálnu diurézu a menej rizikových faktorov. Ak tieto rozdiely model nezachytil, nižšie riziko komplikácií môže čiastočne odrážať výber pacientov a nie samotnú frekvenciu dialýzy.</p>
<h2>Súvislosť s randomizovanými údajmi</h2>
<p>Prvé randomizované skúšanie inkrementálnej hemodiafiltrácie u 150 pacientov so zachovanou reziduálnou funkciou nezistilo rozdiel v poklese glomerulovej filtrácie, hospitalizáciách ani mortalite. Skupina s inkrementálnym začiatkom mala za rok 69,1 sedenia oproti 122,6 a 15 pacientov prešlo počas sledovania na trikrát týždennú liečbu. [3] Skúšanie nebolo navrhnuté na hodnotenie cievneho prístupu, takže výsledok DOMESTICO nepotvrdzuje ani nevyvracia. Ukazuje však, že inkrementálny začiatok je v randomizovanom prostredí uskutočniteľný a pacienti prechádzajú na vyššiu frekvenciu podľa potreby.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Observačný dizajn: reziduálne skreslenie nemožno vylúčiť, čo autori sami uvádzajú.</li>
<li>Model nebol upravený o reziduálnu funkciu obličiek, ktorá je hlavným dôvodom voľby dialýzy dvakrát týždenne a zároveň môže súvisieť s celkovým stavom pacienta.</li>
<li>Komplikácie sa zaznamenávali v preddefinovaných časových bodoch, takže viac udalostí v jednom intervale mohlo splynúť.</li>
<li>Vek je v plnom texte uvedený nejednotne: v texte 64,3 roka, v tabuľke 68,2 roka pre celý súbor. Na hlavný výsledok to vplyv nemá, ide však o nezrovnalosť v publikácii.</li>
<li>Výsledok sa týka začiatku dialýzy, nie dlhodobo dialyzovaných pacientov.</li>
</ul>
<h2>Klinický význam</h2>
<p>Pre prax štúdia neznamená, že by sa mala znižovať frekvencia dialýzy kvôli ochrane fistuly. Prináša však ďalší argument do rozhovoru o inkrementálnom začiatku: u vhodného pacienta so zachovanou reziduálnou funkciou môže menší počet sedení súvisieť aj s menším počtom intervencií na cievnom prístupe. Rozhodnutie o frekvencii sa naďalej riadi reziduálnou funkciou, objemovým stavom, laboratórnymi parametrami a preferenciami pacienta a vyžaduje pravidelné prehodnocovanie.</p>
<h2>Záver</h2>
<p>V prospektívnej holandsko-belgickej kohorte bola hemodialýza dvakrát týždenne spojená s nižším rizikom komplikácií arteriovenózneho prístupu, bez rozdielu pri katétroch. Ide o asociáciu z observačných údajov a jej príčinnú povahu by musel potvrdiť randomizovaný dizajn.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Thomas S van Lieshout, Sanne Roos, Alferso C Abrahams, Erik L Penne, Frans J van Ittersum, Aaltje Y Adema, Brigit C van Jaarsveld, DOMESTICO study group7. Reduced Arteriovenous Access Complications in Twice-Weekly Hemodialysis: A Multistate Analysis. Kidney Int Rep. 2027;12(1):107157. <a href="https://pubmed.ncbi.nlm.nih.gov/43107264/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.ekir.2026.107157" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2026.107157</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2468024926033899" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Charmaine E Lok, Thomas S Huber, Timmy Lee, Surendra Shenoy, Alexander S Yevzlin, Kenneth Abreo, Michael Allon, Arif Asif, Brad C Astor, Marc H Glickman, Janet Graham, Louise M Moist, Dheeraj K Rajan, Cynthia Roberts, Tushar J Vachharajani, Rudolph P Valentini, National Kidney Foundation. KDOQI Clinical Practice Guideline for Vascular Access: 2019 Update. Am J Kidney Dis. 2020;75(4 Suppl 2):S1-S164. <a href="https://pubmed.ncbi.nlm.nih.gov/32778223/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1053/j.ajkd.2019.12.001" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2019.12.001</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638619311370" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Milagros Fernández Lucas, Alfonso Muriel, Nuria Rodríguez Mendiola, Jose Luis Merino, Andrea Collado, Martha Elizabeth Díaz Domínguez, Gloria Ruíz-Roso, Rafáel Sánchez, Jose Antonio Herrero, Hanane Bouarich, Virginia López de la Manzanara, Javier Zamora. Randomized Trial of Twice-Weekly Versus Thrice-Weekly Hemodiafiltration for Initiation of Renal Replacement Therapy. Kidney Int Rep. 2025;10(12):4188-4198. <a href="https://pubmed.ncbi.nlm.nih.gov/41426040/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.ekir.2025.09.048" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2025.09.048</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2468024925006230" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'hemodialyza-dvakrat-tyzdenne-komplikacie-cievneho-pristupu',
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
