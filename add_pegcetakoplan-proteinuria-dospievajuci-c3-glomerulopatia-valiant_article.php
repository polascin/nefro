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
    'title' => 'Pegcetakoplan u dospievajúcich s C3 glomerulopatiou. Čo znamená pokles proteinúrie',
    'slug' => 'pegcetakoplan-proteinuria-dospievajuci-c3-glomerulopatia-valiant',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Po rozšírení úhrady pegcetakoplanu v Austrálii sa vraciame k výsledkom u dospievajúcich. Pri hodnotení skúšania VALIANT treba oddeliť pokles proteinúrie, zmenu filtrácie a histologickú aktivitu.',
    'content' => <<<'HTML'
<p>Pri posudzovaní účinku pegcetakoplanu u dospievajúceho s C3 glomerulopatiou môže byť výsledok vyšetrenia moču presvedčivejší ako výsledok merania funkcie obličiek. V podskupine dospievajúcich v štúdii VALIANT sa pri liečbe výrazne znížila proteinúria. Pri porovnaní zmeny glomerulovej filtrácie však interval spoľahlivosti zahŕňal aj nulový rozdiel. Pre rozhovor o prognóze majú tieto dva výsledky odlišný význam. [1]</p>
<p>Podnetom na návrat ku klinickým údajom je decembrové rozšírenie austrálskeho programu úhrady liekov Pharmaceutical Benefits Scheme o liečbu C3 glomerulopatie a primárnej imunokomplexovej membránoproliferatívnej glomerulonefritídy pegcetakoplanom. Oznámenie austrálskeho ministerstva zdravotníctva z 10. decembra 2026 sa týka dostupnosti liečby v Austrálii. O podmienkach úhrady na Slovensku nevypovedá. [4]</p>
<h2>Spoločný cieľ liečby pri rozdielnych diagnózach</h2>
<p>Pegcetakoplan inhibuje zložku komplementu C3 a jej aktivačný fragment C3b. Do štúdie zaradili chorých s C3 glomerulopatiou aj s primárnou imunokomplexovou membránoproliferatívnou glomerulonefritídou. Pre obe skupiny je dôležité ukladanie komplementu v glomeruloch. Zaradenie do jedného skúšania však neznamená, že výsledný odhad účinku má rovnakú presnosť pre každú histologickú diagnózu osobitne. [1, 2]</p>
<p>V dvojito zaslepenej časti štúdie fázy 3 randomizovali celkovo 124 účastníkov. Zahŕňala dospelých aj dospievajúcich, pacientov s ochorením vlastných obličiek aj s recidívou po transplantácii. V analýze dospievajúcich vo veku 12 až 17 rokov dostávalo 28 účastníkov pegcetakoplan a 27 placebo. Títo účastníci sú súčasťou pôvodnej štúdie. Ich výsledky nemožno pripočítať k celému súboru ako ďalšie nezávislé pozorovania. [1, 2]</p>
<figure><img src="img/pegcetakoplan-proteinuria-dospievajuci-c3-glomerulopatia-valiant.webp" alt="Uzavretá laboratórna nádobka so vzorkou moču na vyšetrenie proteinúrie." width="1600" height="1000" loading="lazy"></figure>
<h2>Ako rozumieť relatívnemu poklesu proteinúrie</h2>
<p>Primárnym ukazovateľom bola zmena pomeru celkových bielkovín ku kreatinínu v moči po 26 týždňoch oproti východiskovej hodnote. Pri štatistickom hodnotení autori použili logaritmickú transformáciu. Pri čítaní percentuálnych výsledkov treba rozlíšiť zmenu v rámci jedného liečebného ramena od porovnania zmien medzi ramenami. [1, 2]</p>
<p>V celom súbore klesol geometrický priemer pomeru bielkovín ku kreatinínu v ramene s pegcetakoplanom o 67,2 %, kým pri placebe stúpol o 2,9 %. Relatívne zníženie oproti placebu dosiahlo 68,1 % (95 % interval spoľahlivosti 57,3 až 76,2 %). Výsledok vychádza z pomeru relatívnych zmien. Jednoduché odčítanie percentuálnych hodnôt oboch ramien by dalo inú veličinu. [2]</p>
<p>V podskupine dospievajúcich dosiahlo relatívne zníženie oproti placebu 75 % (95 % interval spoľahlivosti 59 až 84 %). Tento údaj nevyjadruje podiel dospievajúcich, ktorým sa proteinúria upravila, ani veľkosť očakávanej odpovede každého jednotlivca. Na posúdenie, koľko pacientov dosiahlo určenú mieru zlepšenia, je potrebná samostatná analýza. [1]</p>
<p>Takou analýzou je podiel účastníkov s poklesom pomeru bielkovín ku kreatinínu aspoň o polovicu. Kritérium splnilo 71 % dospievajúcich v liečenom ramene a 4 % v ramene s placebom. Ani pri splnení tejto hranice nemusí byť reziduálna proteinúria malá. Pri rovnakej relatívnej zmene môže pacient s vysokou východiskovou proteinúriou vylučovať naďalej viac bielkovín ako iný pacient pred liečbou. [1]</p>
<h2>Čo sa v protokole označovalo za stabilizáciu filtrácie</h2>
<p>Kombinovaný ukazovateľ spájal pokles pomeru bielkovín ku kreatinínu aspoň o 50 % s poklesom odhadovanej glomerulovej filtrácie najviac o 15 %. Obe podmienky splnilo 57 % dospievajúcich užívajúcich pegcetakoplan oproti 4 % pri placebe. Protokol teda pripúšťal aj určitý pokles filtrácie. Splnenie kombinovaného ukazovateľa nemožno opísať ako zlepšenie oboch zložiek. [1]</p>
<p>Pri samostatnom hodnotení zmeny odhadovanej glomerulovej filtrácie bol upravený priemerný rozdiel medzi ramenami v prospech pegcetakoplanu 9,7 ml/min/1,73 m². Hranice 95 % intervalu spoľahlivosti boli mínus 0,026 a 19,382 ml/min/1,73 m². Dolná hranica je veľmi blízko nule. Autori uvádzajú nominálnu hodnotu p = 0,05. Presnosť odhadu je podstatne menšia, než by sa mohlo zdať zo samotného bodového rozdielu. [1]</p>
<p>V podskupine navyše nemožno usudzovať na väčší účinok u mladších pacientov iba preto, že relatívne zníženie proteinúrie bolo číselne väčšie ako v celom súbore. Na posúdenie rozdielu podľa veku by bolo treba porovnať účinky medzi vekovými skupinami a zohľadniť neistotu tohto porovnania. [1, 2]</p>
<h2>Ako do hodnotenia vstupuje biopsia</h2>
<p>V celej štúdii bolo na histologické hodnotenie k dispozícii 69 pacientov s hodnotiteľnými vzorkami. Zmena skóre aktivity histologického indexu C3 glomerulopatie sa medzi ramenami štatisticky významne nelíšila. Vopred určené hierarchické testovanie preto nepokračovalo formálnym testom ďalších ukazovateľov v poradí, medzi ktoré patrili zmena intenzity farbenia C3 a zmena odhadovanej filtrácie. [2]</p>
<p>Tento postup chráni pred tým, aby sa pri skúšaní viacerých ukazovateľov za preukázaný účinok vybral ktorýkoľvek priaznivý výsledok. Číselné odhady možno klinicky rozoberať aj po zastavení hierarchického testovania. Miera dôkazu však zostáva odlišná od výsledku vopred určeného primárneho porovnania. Nález z biopsií celého súboru zároveň nemožno bez ďalších údajov pripísať výlučne dospievajúcim. [1, 2]</p>
<h2>Bezpečnosť a dlhodobejšie sledovanie</h2>
<p>V každom ramene podskupiny dospievajúcich zaznamenali závažné nežiaduce udalosti u troch účastníkov. Za súvisiacu s liečbou považovali horúčku u jedného pacienta liečeného pegcetakoplanom. Infekciu vyvolanú opuzdrenými baktériami u dospievajúcich nezaznamenali. Počet sledovaných a trvanie kontrolovanej fázy však neumožňujú spoľahlivo vylúčiť zriedkavé komplikácie. [1]</p>
<p>V otvorenom pokračovaní dostávali pegcetakoplan aj pôvodní účastníci placebového ramena. Ročná analýza celého súboru podporuje pretrvávanie účinku na proteinúriu pri pokračujúcej liečbe. Po prechode oboch ramien na účinnú liečbu už chýba súbežné porovnanie s placebom. Pretrvávanie nižšej proteinúrie je tak lepšie doložené ako veľkosť dlhodobého účinku na stratu funkcie obličiek u dospievajúcich. [3]</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><small><em>Marina Vivarelli, Gema Ariceta, Yael Borovitz, Bradley P Dixon, Larry A Greenbaum, Christoph Licht, Antonio Mastrangelo, Nabil Melhem, Naoya Fujita, Nicole C A J van de Kar, Dean Wallace, Eli Khankin, Zhongshen Wang, Luis López-Lázaro, Johan Szamosi, Carla M Nester. Pegcetacoplan for Adolescents with C3 Glomerulopathy or Primary Immune Complex Membranoproliferative GN: Phase 3 VALIANT Subgroup Analysis. Clin J Am Soc Nephrol. 2026;21(8):1404-1413. <a href="https://doi.org/10.2215/CJN.0000001077" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.0000001077</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42133432/" target="_blank" rel="noopener noreferrer">PubMed 42133432</a> · <a href="https://www.ovid.com/10.2215/CJN.0000001077" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Fadi Fakhouri, Andrew S Bomback, Gema Ariceta, Yahsou Delmas, Bradley P Dixon, Daniel P Gale, Larry A Greenbaum, Seung Hyeok Han, Nicole Isbel, Moglie Le Quintrec, Christoph Licht, Antonio Mastrangelo, Masashi Mizuno, Maria Izabel Neves de Holanda, Matthew C Pickering, Giuseppe Remuzzi, Nicole Van De Kar, Marina Vivarelli, Patrick D Walker, Dean Wallace, Daniel Zecher, Cedric Francois, Pascal Deschatelets, Li Li, Zhongshen Wang, Lydia Abad-Franch, Nils Kinnman, Luis López-Lázaro, Johan Szamosi, Carla M Nester, VALIANT Trial Investigators Group. Trial of Pegcetacoplan in C3 Glomerulopathy and Immune-Complex MPGN. N Engl J Med. 2025;393(22):2210-2220. <a href="https://doi.org/10.1056/NEJMoa2501510" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2501510</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41337715/" target="_blank" rel="noopener noreferrer">PubMed 41337715</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2501510" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Carla M Nester, Andrew S Bomback, Gema Ariceta, Yahsou Delmas, Bradley P Dixon, Daniel P Gale, Larry A Greenbaum, Seung Hyeok Han, Nicole Isbel, Christoph Licht, Antonio Mastrangelo, Masashi Mizuno, Maria Izabel Neves de Holanda, Matthew C Pickering, Giuseppe Remuzzi, Nicole C A J Van De Kar, Marina Vivarelli, Patrick D Walker, Dean Wallace, Daniel Zecher, Moglie Le Quintrec, Yael Borovitz, Nabil Melhem, Eli Khankin, Zhongshen Wang, Elena Surova, Johan Szamosi, Fadi Fakhouri. Pegcetacoplan in C3 Glomerulopathy and Primary Immune-Complex MPGN. J Am Soc Nephrol. 2026 (online). <a href="https://doi.org/10.1681/ASN.0000001296" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.0000001296</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43024395/" target="_blank" rel="noopener noreferrer">PubMed 43024395</a> · <a href="https://www.ovid.com/10.1681/ASN.0000001296" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Mark Butler. Australians with blood cancers, a genetic condition and kidney disease to benefit from new listings on the PBS. Australian Government Department of Health, Disability and Ageing. 10. decembra 2026. <a href="https://www.health.gov.au/ministers/the-hon-mark-butler-mp/media/australians-with-blood-cancers-a-genetic-condition-and-kidney-disease-to-benefit-from-new-listings-on-the-pbs?language=en" target="_blank" rel="noopener noreferrer">Oznámenie ministerstva</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_pegcetakoplan-proteinuria-dospievajuci-c3-glomerulopatia-valiant_article',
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
