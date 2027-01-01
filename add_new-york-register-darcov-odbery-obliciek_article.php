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
    'title' => 'Odhlásenia z registra darcov a odbery obličiek v štáte New York',
    'slug' => 'new-york-register-darcov-odbery-obliciek',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'V štáte New York sa najväčší nárast odhlásení z registra darcov časovo zhodoval s poklesom počtu odberov obličiek. Z nerecenzovanej práce nepoznáme dôvody rozhodnutí jednotlivcov.',
    'content' => <<<'HTML'
<p>V polovici roka 2025 klesol v štáte New York počet odberov obličiek od zosnulých darcov. V tom istom období autori štúdie zaznamenali najvýraznejší nárast počtu odhlásení z registra darcov orgánov. Zvýšený počet odhlásení pozorovali aj v ďalších mesiacoch, v ktorých sa v médiách objavili kritické správy o odbere a prideľovaní orgánov. [1]</p>
<p>Zachary I. Joseph, Miko E. Yu a Sumit Mohan uverejnili výsledky 30. decembra 2026 na portáli medRxiv ako nerecenzovaný preprint. Ich hypotéza spája vývoj počtu odberov so zmenou dôvery verejnosti v transplantačný systém. Zo zverejneného abstraktu možno overiť časový súbeh udalostí. Priame meranie dôvery u ľudí, ktorí sa z registra odhlásili, v ňom opísané nie je. [1]</p>
<figure><img src="img/new-york-register-darcov-odbery-obliciek.webp" width="1600" height="1000" alt="Papierové srdce v otvorených dlaniach ako symbol dobrovoľného darcovstva." loading="lazy"></figure>
<h2>Čo sa v New Yorku menilo už predtým</h2>
<p>Miera odhlasovania z registra stúpala podľa autorov už od roku 2022. V niektorých mesiacoch rokov 2024 a 2025 sa zvýšil výraznejšie. Počet odberov obličiek pritom od roku 2022 spočiatku takisto rástol. Pokles v polovici roka 2025 sa časovo prekrýval s najväčším vzostupom počtu odhlásení. [1]</p>
<p>Už samotný skorší súbežný rast oboch ukazovateľov je dôvodom na opatrnosť. Odhlásenie je udalosť v registri žijúcich ľudí. Odber obličiek sa týka oveľa užšej skupiny zosnulých, u ktorých vôbec prichádzalo darcovstvo do úvahy. Ak dnes zmení svoje rozhodnutie človek, ktorý bude žiť ešte mnoho rokov, jeho odhlásenie sa v registri prejaví hneď. Do počtu odberov v tom istom mesiaci sa priamo nepremietne.</p>
<p>Oba časové rady však môžu reagovať na spoločný podnet. Kritické správy by mohli zmeniť postoj časti registrovaných ľudí a súčasne vplývať na rozhovory s rodinami možných darcov. Ide o prípustné vysvetlenie, ktoré by sa muselo preveriť osobitnými údajmi. V dostupnom abstrakte chýba prepojenie konkrétnych odhlásení s konkrétnymi prípadmi, v ktorých sa odber neuskutočnil. [1]</p>
<h2>Ktorý menovateľ by pomohol pri interpretácii</h2>
<p>Pri rastúcom registri môže absolútny počet odhlásení stúpať aj pri nezmenenom podiele registrovaných ľudí, ktorí svoje rozhodnutie zmenia. Na posúdenie vývoja by sme preto potrebovali poznať počet aktívnych registrácií v každom období, počet nových zápisov, počet odhlásení a spôsob, akým sa v evidencii spracúvajú administratívne zmeny. Čistá zmena počtu registrovaných ľudí odpovedá na inú otázku ako počet tých, ktorí svoje rozhodnutie odvolali.</p>
<p>Podobne treba pri darcovstve rozlíšiť počet potenciálnych darcov, počet skutočných darcov, počet odobratých obličiek a počet transplantovaných obličiek. Ak sa oblička odoberie, ale nijaké pracovisko ju neprijme, premietne sa to do vzťahu medzi počtom odberov a transplantácií. Počet odhlásení z registra nám o tejto fáze výberu orgánov nepovie nič.</p>
<p>Na posúdenie veľkosti zmeny by pomohli mesačné počty, odhad očakávaného vývoja podľa predchádzajúcich rokov a intervaly neistoty. Abstrakt ich neuvádza. Nemožno preto vyčísliť počet odberov, ktoré sa údajne neuskutočnili pre nepriaznivé spravodajstvo. [1]</p>
<h2>Ako by sa dal odlíšiť vplyv spravodajstva od samotnej udalosti</h2>
<p>Správa o pochybení v transplantačnom procese môže byť reakciou na udalosť, ktorá má aj vlastné organizačné dôsledky. Pracovisko môže zmeniť postup, prehodnotiť konkrétne prípady alebo dočasne obmedziť časť činnosti. Ak vtedy pribudnú kritické články a súčasne ubudnú odbery, samotná časová postupnosť nepovie, ktorou cestou zmena vznikla.</p>
<p>Pri ďalšom hodnotení by bolo užitočné vopred určiť, čo sa považuje za kritickú správu, odlíšiť dátum udalosti od jej medializácie a preveriť, či zmena nezačala už pred prvými správami. Porovnanie s iným regiónom by malo význam iba vtedy, ak by sme poznali aj predchádzajúci vývoj v oboch oblastiach a dosah rovnakých správ na ich obyvateľov. Toto sú možnosti ďalšej analýzy. Z abstraktu nemožno zistiť, ktoré z nich autori použili.</p>
<h2>Ako sa zisťujú dôvody ľudí, ktorí sa nezaregistrovali</h2>
<p>V americkom dotazníkovom výskume s 11 083 účastníkmi hodnotili autori vzťah zdravotného stavu, sociálnych podmienok a skúseností so zdravotnou starostlivosťou k registrácii darcov. V skupine mladých ľudí v dobrom zdravotnom stave bola registrácia najmenej častá. Medzi uvádzanými dôvodmi sa objavovali nízka priorita tejto otázky aj nedôvera voči procesu darcovstva. Výskumníci vytvorili vrstvy podľa charakteristík účastníkov, výber do prieskumu však nebol náhodný. [2]</p>
<p>Aj tu je podstatný rozdiel v skúmanej situácii. Človek, ktorý sa ešte nikdy nezaregistroval, mohol rozhodnutie jednoducho odkladať. Pri odhlásení z registra už predtým súhlas prejavil a neskôr ho zmenil. Preniesť dôvody prvej skupiny na druhú by znamenalo zameniť dve rôzne rozhodnutia.</p>
<p>Pri zmene pravidiel darcovstva vo Walese skúmali výskumníci obsah mediálnych správ a ich vzťah ku komunikácii verejných inštitúcií. Postupne sa menil tón aj spôsob, akým médiá opisovali predpokladaný súhlas. Autori pritom otvorene ponechali otázku, či sa táto zmena prejaví aj v skutočnom darcovstve. Odlišné pravidlá registrácie navyše obmedzujú priame porovnávanie Walesu so štátom New York. [3]</p>
<h2>Čo sa skrýva za spoločnou kategóriou nedôvery</h2>
<p>V americkom prieskume bolo v skupine mladých ľudí v dobrom zdravotnom stave registrovaných 35,3 %. Medzi hlavné dôvody chýbajúcej registrácie zaradili autori v tejto skupine buď nízku prioritu otázky, alebo nedôveru voči procesu darcovstva. Zo spoločného podielu nemožno určiť, koľko ľudí uviedlo práve nedôveru. Rovnaká opatrnosť je potrebná pri hodnotení veku. U mladých ľudí s horším zdravotným stavom bola registrácia častejšia. [2]</p>
<p>Rozlíšenie dôvodov má bezprostredný význam pre spôsob komunikácie. Ak niekto rozhodnutie odložil, môže mu chýbať príležitosť oboznámiť sa s postupom. Ak má výhradu ku konkrétnemu kroku pri rozhodovaní o odbere, samotné pripomenutie možnosti registrácie sa jeho otázky vôbec nedotkne. Podobne ani kritickú správu o prideľovaní orgánov nemožno bez poznania reakcie čitateľov pokladať za meranie ich dôvery.</p>
<p>Pri ďalšom sledovaní by bolo užitočné umožniť ľuďom, ktorí sa z registra odhlásili, dobrovoľne uviesť dôvod vlastnými slovami. Aj takýto súbor by mal obmedzenia. Ľudia ochotní svoje rozhodnutie vysvetliť sa môžu líšiť od tých, ktorí na otázku neodpovedia. Aspoň by sa však nemuselo usudzovať na individuálnu motiváciu len z dátumu zmeny v registri.</p>
<h2>Čo z práce vyplýva pre rozhovor o darcovstve</h2>
<p>Ak rodina pri rozhovore spomenie konkrétnu medializovanú udalosť, má zmysel najprv zistiť, ktorej časti postupu sa jej obava týka. Môže ísť o určenie smrti, rešpektovanie vôle darcu alebo o spôsob výberu príjemcu. Každá z týchto otázok si vyžaduje iné vysvetlenie a presné rozlíšenie medzi tým, čo je už známe a čo sa ešte vyšetruje.</p>
<p>Newyorská práca upozorňuje na obdobie, ktoré si zaslúži podrobnejší rozbor. Nie je podkladom na pripísanie zodpovednosti médiám ani na odhad vplyvu konkrétnej správy na počet transplantácií. Najviac by našu interpretáciu posunuli údaje od ľudí, ktorí svoje rozhodnutie zmenili, a od tímov, ktoré v tom istom čase posudzovali možných darcov. [1]</p>
<h2>Literatúra a ďalšie zdroje</h2>
<ol>
<li><small><em>Zachary I Joseph, Miko E Yu, Sumit Mohan. Association between disenrollments from New York Organ Donor Registry, negative press coverage, and deceased donor kidney procurements. medRxiv (nerecenzovaný preprint). 2026. <a href="https://doi.org/10.64898/2026.12.30.26371770" target="_blank" rel="noopener noreferrer">DOI 10.64898/2026.12.30.26371770</a> · <a href="https://www.medrxiv.org/content/10.64898/2026.12.30.26371770v1" target="_blank" rel="noopener noreferrer">medRxiv</a></em></small></li>
<li><small><em>Ari P Kirshenbaum, Brendan Parent, Landry Goodgame Huffman, Virginia Kelsey, Michael J Sofis. Latent Profiles of Deceased Organ Donation Registrants and Nonregistrants in the United States. Journal of Transplantation. 2025, 2025, 4446435. <a href="https://doi.org/10.1155/joot/4446435" target="_blank" rel="noopener noreferrer">DOI 10.1155/joot/4446435</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40718843/" target="_blank" rel="noopener noreferrer">PubMed 40718843</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1155/joot/4446435" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>David J Dallimore, Leah McLaughlin, Carol Williams, Jane Noyes. Media content analysis of the introduction of a "soft opt-out" system of organ donation in Wales 2015-17. Health Expectations. 2019, 22 (3), 485 až 495. <a href="https://doi.org/10.1111/hex.12872" target="_blank" rel="noopener noreferrer">DOI 10.1111/hex.12872</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30729625/" target="_blank" rel="noopener noreferrer">PubMed 30729625</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/hex.12872" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$suppressNewsletter = true;
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'suppress_newsletter' => $suppressNewsletter,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_new-york-register-darcov-odbery-obliciek_article',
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
