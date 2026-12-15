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
    'title' => 'Od zanorenia katétra po prvú peritoneálnu dialýzu',
    'slug' => 'zanoreny-kateter-a-zaciatok-peritonealnej-dialyzy',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Albuminémia a proteinúria spresnili odhad, kto po implantácii katétra začne s dialýzou skôr. Termín vyvedenia katétra z podkožia však treba určiť osobitne.',
    'content' => <<<'HTML'
<p>Keď chirurg uloží vonkajšiu časť peritoneálneho katétra do podkožia, pacient môže odísť domov bez vyústenia katétra na povrchu tela. V dokumentácii už má zavedený prístup na peritoneálnu dialýzu. K prvej výmene dialyzačného roztoku však vedie ešte niekoľko rozhodnutí. Kedy vyviesť katéter z podkožia, kedy overiť jeho funkciu, kedy začať s nácvikom výmen a kedy už pacient potrebuje dialyzačnú liečbu? [1, 3]</p>
<p>Shunta Hori a spolupracovníci skúmali čas, ktorý skutočne uplynul od implantácie zanoreného katétra po začatie peritoneálnej dialýzy. Pre pracovisko, ktoré používa techniku podľa Moncriefa a Popovicha, je to užitočná informácia. Pri jej výklade však záleží na tom, ktorú z uvedených otázok sa pokúšame zodpovedať. [1]</p>
<figure><img src="img/zanoreny-kateter-a-zaciatok-peritonealnej-dialyzy.webp" alt="Detail ohybu silikónovej hadičky peritoneálneho katétra na sterilnej rúške." width="1600" height="1000" loading="lazy"></figure>
<h2>Čas začína plynúť chirurgickým výkonom</h2>
<p>V retrospektívnej štúdii z jedného centra sledovali 210 pacientov. Peritoneálnu dialýzu začalo 205 z nich. Medián veku bol 65 rokov a medián odhadovanej glomerulovej filtrácie (eGFR) 7,6 ml/min/1,73 m². Ide teda o pacientov s veľmi pokročilou poruchou funkcie obličiek, ktorí už prešli výberom liečebnej metódy aj výberom na konkrétny spôsob implantácie. [1]</p>
<p>Predstavme si pracoviská, ktoré majú rovnaké kritériá na začatie dialýzy, ale odlišné čakacie lehoty na plánovaný operačný výkon. Ak jedno z nich pre dlhšiu čakaciu lehotu odosiela pacientov na implantáciu s väčším predstihom, môže mať dlhší interval od operácie po prvú dialýzu aj pri rovnakom priebehu choroby. Už samotná voľba začiatku sledovania je súčasťou výsledku. Z údajov jedného centra sa preto nedá priamo odvodiť, koľko týždňov má zostať katéter zanorený na inom pracovisku.</p>
<p>Aj koniec sledovaného intervalu má viacero zložiek. Lekár môže rozhodnúť, že sa blíži potreba liečby, katéter sa vyvedie a pacient ešte istý čas dialýzu nepotrebuje. Inokedy na seba tieto udalosti bezprostredne nadväzujú. Ak štúdia hodnotí prvú dialýzu, nemôžeme z nej spätne vypočítať bezpečný predstih na vyvedenie katétra. [1, 3]</p>
<h2>Čo pridali albumín a proteinúria</h2>
<p>Autori použili Coxov regresný model. Skoršie začatie dialýzy súviselo s nižšou eGFR, nižšou koncentráciou albumínu v sére a vyšším pomerom bielkovín ku kreatinínu v moči. Pri vyššej hodnote eGFR bol pomer rizík začatia dialýzy 0,86 (95 % interval spoľahlivosti 0,79 až 0,93, p &lt; 0,001), pri albumíne 0,68 (0,46 až 0,99, p = 0,046) a pri pomere bielkovín ku kreatinínu 1,07 (1,00 až 1,13, p = 0,044). [1]</p>
<p>Udalosťou tu bolo začatie liečby. Pomer rizík menší ako jedna pri vyššej filtrácii zodpovedá dlhšiemu čakaniu na dialýzu. Nedá sa preložiť na percento týždňov navyše. Na výpočet pravdepodobnosti, že konkrétny pacient bude potrebovať dialýzu do objednaného termínu, by sme okrem regresných koeficientov museli poznať aj východiskové riziko v danom čase. Pri použití laboratórnych výsledkov by sme museli dodržať jednotky a spôsob prepočtu z pôvodného modelu.</p>
<p>V analýze, ktorá umožnila aj nelineárny priebeh vzťahu, sa potvrdila súvislosť pri eGFR a pomere bielkovín ku kreatinínu. Autori hodnotili aj konkurenčné riziká pomocou modelu podľa Finea a Graya. Takýto postup je dôležitý, keď iná udalosť môže pacientovi znemožniť začať plánovanú liečbu. Zo samotného rozdielu medzi počtom operovaných a počtom pacientov, ktorí začali peritoneálnu dialýzu, nemožno určiť osud jednotlivých pacientov. [1]</p>
<h2>Kto začne skôr a kedy to bude</h2>
<p>Index zhody, označovaný aj ako C-index, dosiahol pri samotnej eGFR hodnotu 0,627. Po zohľadnení viacerých premenných stúpol na 0,717. Model teda v hodnotiteľných dvojiciach pacientov lepšie rozlišoval, kto začne dialýzu skôr. Hodnota 0,717 neznamená, že lekár vie s takouto pravdepodobnosťou správne určiť termín prvej výmeny. [1]</p>
<p>Pre objednávanie výkonov by nás popri poradí pacientov zaujímala najmä zhoda predpovedaných a pozorovaných pravdepodobností v konkrétnom časovom horizonte. Model môže pacientov zoradiť správne a predsa u väčšiny predpovedať potrebu liečby príliš skoro. Pri prenose do ďalšieho centra by som preto chcel poznať aj výsledok overenia predpovede na jeho vlastných pacientoch. Rovnako dôležité by bolo sledovať, koľkým urgentným začiatkom hemodialýzy sa takýmto plánovaním podarilo predísť.</p>
<p>Nízka albuminémia si zaslúži samostatnú pozornosť. V modeli môže pomôcť odhadnúť čas do dialýzy, no neposkytuje vysvetlenie, prečo je koncentrácia albumínu nízka. Vzťah medzi stratami bielkovín močom a albuminémiou treba hodnotiť spolu s vývojom telesnej hmotnosti, príjmom potravy, zápalovým ochorením a stavom hydratácie. Z koeficientu pre albumín nemožno usúdiť, že jeho zvýšením sa začiatok dialýzy oddiali. [1, 4]</p>
<h2>Čo ukázala randomizácia v štúdii IDEAL</h2>
<p>Vopred plánovaná analýza štúdie IDEAL zahŕňala 466 pacientov, ktorí si pri randomizácii zvolili peritoneálnu dialýzu. Po 233 ich zaradili do skupín so skorším a neskorším plánovaným začiatkom. Medián času od randomizácie po začatie dialýzy bol 2,03 a 7,83 mesiaca. Tieto intervaly sa začínajú randomizáciou, preto ich nemožno používať ako odporúčanú dĺžku zanorenia katétra. [2]</p>
<p>V skupine so skorším začiatkom zomrelo 102 pacientov, v druhej 96. Pomer rizík úmrtia bol 1,04 s 95 % intervalom spoľahlivosti 0,79 až 1,37. Skorší plánovaný začiatok nepriniesol preukázateľnú výhodu v prežívaní. Z pohľadu organizácie liečby však stojí za pozornosť iný výsledok. Peritoneálnou dialýzou skutočne začalo 80 % pacientov zo skupiny so skorším začiatkom a 70 % zo skupiny s neskorším začiatkom (p = 0,01). Z tohto rozdielu nevieme vyčleniť vplyv načasovania katétra. [2]</p>
<h2>Dva termíny v ambulantnej správe</h2>
<p>Odporúčania Medzinárodnej spoločnosti pre peritoneálnu dialýzu sa venujú vytvoreniu a udržiavaniu funkčného prístupu. Usmernenie organizácie Kidney Disease: Improving Global Outcomes (KDIGO) z roku 2024 pri rozhodovaní o začatí dialýzy spája symptómy, objektívne nálezy, kvalitu života, preferencie pacienta, filtráciu a laboratórne výsledky. Každý z týchto dokumentov tak pomáha pri inom rozhodovaní. [3, 4]</p>
<p>V správe po kontrole pacienta so zanoreným katétrom je užitočné oddeliť plán ďalšieho posúdenia prístupu od plánu klinickej kontroly. Pri poklese filtrácie, významnej proteinúrii a klesajúcej albuminémii môže byť rozumné včas preveriť dostupnosť operatéra a školiacej sestry. Súčasne treba zaznamenať, či pacient ešte zvláda objemovú záťaž, ako sa stravuje a ktoré ťažkosti pribudli od minulej kontroly. Ak sa stav zmení, plánovaný termín výkonu nesmie byť dôvodom na odklad potrebnej liečby.</p>
<p>Najväčšiu hodnotu má teda odhad času vtedy, keď pomôže zachovať možnosť začať liečbu metódou, ktorú si pacient vybral. Rozhodnutie o prvej dialýze zostáva klinickým rozhodnutím aj po technicky úspešnej implantácii.</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><small><em>Shunta Hori, Mitsuru Tomizawa, Kuniaki Inoue, Akira Tachibana, Yuki Oda, Kenta Onishi, Yosuke Morizawa, Daisuke Gotoh, Yasushi Nakai, Makito Miyake, Tatsuo Yoneda. Clinical factors associated with time to peritoneal dialysis initiation after embedded catheter placement using the Moncrief-Popovich technique. Perit Dial Int. 2026 (online):8968608261512843. <a href="https://doi.org/10.1177/08968608261512843" target="_blank" rel="noopener noreferrer">DOI 10.1177/08968608261512843</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43181049/" target="_blank" rel="noopener noreferrer">PubMed 43181049</a> · <a href="https://journals.sagepub.com/doi/10.1177/08968608261512843" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>David W Johnson, Muh Geot Wong, Bruce A Cooper, Pauline Branley, Liliana Bulfone, John F Collins, Jonathan C Craig, Margaret B Fraenkel, Anthony Harris, Joan Kesselhut, Jing Jing Li, Grant Luxton, Andrew Pilmore, David J Tiller, David C Harris, Carol A Pollock. Effect of timing of dialysis commencement on clinical outcomes of patients with planned initiation of peritoneal dialysis in the IDEAL trial. Perit Dial Int. 2012;32(6):595-604. <a href="https://doi.org/10.3747/pdi.2012.00046" target="_blank" rel="noopener noreferrer">DOI 10.3747/pdi.2012.00046</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/23212859/" target="_blank" rel="noopener noreferrer">PubMed 23212859</a> · <a href="https://journals.sagepub.com/doi/10.3747/pdi.2012.00046" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>John H Crabtree, Badri M Shrestha, Kai-Ming Chow, Ana E Figueiredo, Johan V Povlsen, Martin Wilkie, Ahmed Abdel-Aal, Brett Cullis, Bak-Leong Goh, Victoria R Briggs, Edwina A Brown, Frank J M F Dor. Creating and Maintaining Optimal Peritoneal Dialysis Access in the Adult Patient: 2019 Update. Perit Dial Int. 2019;39(5):414-436. <a href="https://doi.org/10.3747/pdi.2018.00232" target="_blank" rel="noopener noreferrer">DOI 10.3747/pdi.2018.00232</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31028108/" target="_blank" rel="noopener noreferrer">PubMed 31028108</a> · <a href="https://journals.sagepub.com/doi/10.3747/pdi.2018.00232" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group (Paul E Stevens, Sofia B Ahmed, Juan Jesus Carrero, Bethany Foster, Anna Francis, Rasheeda K Hall, Will G Herrington, Guy Hill, Lesley A Inker, Rümeyza Kazancıoğlu, Edmund Lamb, Peter Lin, Magdalena Madero, Natasha McIntyre, Kelly Morrow, Glenda Roberts, Dharshana Sabanayagam, Elke Schaeffner, Michael Shlipak, Rukshana Shroff, Navdeep Tangri, Teerawat Thanachayanont, Ifeoma Ulasi, Germaine Wong, Chih-Wei Yang, Luxia Zhang, Adeera Levin). KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney Int. 2024;105(4S):S117-S314. <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed 38490803</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253823007664" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_zanoreny-kateter-a-zaciatok-peritonealnej-dialyzy_article',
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
