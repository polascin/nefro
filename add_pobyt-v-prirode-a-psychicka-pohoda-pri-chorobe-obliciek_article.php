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
    'title' => 'Pobyt v prírode a psychická pohoda pri chronickej chorobe obličiek',
    'slug' => 'pobyt-v-prirode-a-psychicka-pohoda-pri-chorobe-obliciek',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Ľudia, ktorí sa častejšie dostali do prírody, uvádzali menej príznakov depresie a úzkosti. Ich odpovede vysvetľujú aj to, komu zdravotný stav bráni vyjsť z domu.',
    'content' => <<<'HTML'
<p>Na otázku, či sa pacient dostane na prechádzku, môžeme dostať krátku odpoveď, že už nechodí. Pre posúdenie jeho zdravotného stavu má často väčšiu cenu pokračovanie rozhovoru. Prestal chodiť pre únavu? Nemá s kým ísť? Prestalo ho tešiť aj to, na čo sa predtým tešil? V každom prípade sa zmenila frekvencia prechádzok. Význam tejto zmeny pre pacienta je zakaždým iný.</p>
<p>Eleanor Taylor a spolupracovníci skúmali vzťah medzi kontaktom s prírodou a psychickou pohodou ľudí s chronickou chorobou obličiek. Popri výsledkoch štandardizovaných dotazníkov uverejnili aj tematickú analýzu voľných odpovedí. Práve tie pomáhajú pochopiť, prečo môže byť pobyt v prírode súčasne príjemnou činnosťou aj ukazovateľom toho, čo zdravotný stav a životné okolnosti človeku ešte dovoľujú. [1]</p>
<figure><img src="img/pobyt-v-prirode-a-psychicka-pohoda-pri-chorobe-obliciek.webp" alt="Lavička v tieni stromov pri spevnenom chodníku v parku." width="1600" height="1000" loading="lazy"></figure>
<h2>Čo sa v prieskume vlastne meralo</h2>
<p>Na internetový dotazník odpovedalo 319 ľudí. Z nich 188 nepodstupovalo dialýzu, 70 žilo s transplantovanou obličkou a 61 sa liečilo dialýzou. Už zloženie súboru upozorňuje na rozdielne možnosti organizovať si deň. Súhrnný výsledok celej skupiny nemožno bez samostatnej analýzy pripísať napríklad pacientom dochádzajúcim do hemodialyzačného strediska. [1]</p>
<p>Výskumníci zisťovali príznaky depresie, úzkosti a stresu pomocou krátkej škály Depression Anxiety Stress Scales (DASS-21). Ďalšou mierou bola psychická zložka kvality života súvisiacej so zdravím podľa dotazníka 12-Item Short Form Health Survey (SF-12). Pohybovú aktivitu hodnotili samostatným dotazníkom. Na kontakt s prírodou sa pýtali vlastnými otázkami, pri ktorých mali účastníci priestor aj na slovné vyjadrenie. [1]</p>
<p>Rozlíšenie týchto oblastí má klinický význam. Skóre príznakov depresie neudáva počet ľudí, ktorí spĺňajú diagnostické kritériá depresívnej poruchy. Psychická zložka kvality života môže zase zachytiť obmedzenia, ktoré pacient pociťuje v každodennom fungovaní aj bez výraznej depresívnej symptomatológie. Výsledky oboch meraní preto nemožno sčítať ani jedno použiť ako potvrdenie diagnózy stanovenej druhým.</p>
<h2>Ako čítať percentá vysvetlenej variability</h2>
<p>Častejší kontakt s prírodou súvisel s nižším skóre depresie (p &lt; 0,001), úzkosti (p = 0,002) aj stresu (p = 0,029) a s priaznivejším hodnotením psychickej zložky kvality života (p &lt; 0,001). Autori hodnotia celkovú súvislosť ako miernu. Hodnota p sama osebe nehovorí, aký rozdiel v každodennom živote by človek pocítil. [1]</p>
<p>Po zohľadnení pohybovej aktivity podľa autorov kontakt s prírodou vysvetľoval 13,5 % variability celkového skóre DASS-21 a 22 % variability psychickej zložky kvality života. Ide o rozdiely medzi ľuďmi v skúmanom súbore. Z týchto údajov nemožno predpovedať, že ak konkrétny človek začne chodiť do parku, jeho skóre sa o uvedené percento zlepší. Na taký záver by sme potrebovali sledovať zmenu v čase a poznať aj vývoj u porovnateľných ľudí bez tejto zmeny režimu. [1]</p>
<p>Zohľadnenie pohybu je zaujímavé aj z iného dôvodu. Niekto chodí von, aby sa prešiel, iný sa prejde preto, lebo chce byť vonku. V prvom prípade môže pohybová aktivita vysvetľovať časť vzťahu medzi pobytom v prírode a psychickou pohodou. V druhom môže byť práve pohyb jedným zo spôsobov, ktorými pobyt vonku človeku prospieva. Štatistická úprava na rovnakú premennú má v týchto situáciách rozdielny význam. Prierezový prieskum časovú následnosť nerozlíši.</p>
<h2>Čo doplnili voľné odpovede</h2>
<p>V slovných vyjadreniach sa opakovali zdravotné obmedzenia, rodinné a ďalšie povinnosti, možnosti spoločného trávenia času, dostupnosť prírody aj počasie v jednotlivých ročných obdobiach. Účastníci opisovali tiež psychický úžitok, ktorý pobytu v prírode pripisovali. Tematická analýza zachytáva skúsenosť respondentov. Neudáva, aký podiel všetkých dialyzovaných pacientov má konkrétnu prekážku. [1]</p>
<p>Pri interpretácii si treba pripustiť aj opačný smer súvislosti. Človek s depresiou môže strácať záujem o činnosti, ktoré predtým vyhľadával. Pacient s lepšou pohyblivosťou sa ľahšie dostane von a zároveň môže priaznivejšie hodnotiť vlastnú sebestačnosť. Ak má niekto sprievod, môže mu prospievať už samotný rozhovor. Všetky tieto okolnosti môžu prispieť k pozorovanému rozdielu.</p>
<p>Účasť v internetovom prieskume navyše vyžaduje prístup k technike, čas a ochotu vyplniť dotazníky. Skúsenosť človeka odkázaného na pomoc pri bežných denných činnostiach môže zostať zachytená nedostatočne. Keď účastník hodnotí v tom istom čase svoje ťažkosti aj kontakt s prírodou, aktuálne rozpoloženie môže ovplyvniť obe odpovede.</p>
<h2>Čo vieme z intervenčných štúdií</h2>
<p>Peter Coventry a spolupracovníci zahrnuli do systematického prehľadu 50 štúdií, z toho 16 randomizovaných. Skúmali organizované aktivity v prírode vrátane záhradkárčenia, pohybu vonku a terapeutických programov. Zistili priaznivé výsledky pri viacerých ukazovateľoch psychického zdravia. Dôkazov o vplyve na telesné zdravie bolo menej. Súbory zahŕňali dospelých s rozličným zdravotným stavom. [2]</p>
<p>Organizovaný program prináša pravidelnosť, spoločnosť ďalších osôb a niekedy aj odborné vedenie. Ak sa účastníkom darí lepšie, osobitný príspevok prírodného prostredia sa dá posúdiť najmä vtedy, keď porovnávacia skupina dostane podobný program v inom prostredí. Pre nefrológiu zostáva otvorené aj to, kto dokáže program dlhodobo navštevovať popri liečbe. Výsledok u ľudí, ktorí sa ho zúčastnili až do konca, môže vyznieť priaznivejšie ako výsledok u všetkých, ktorým ho ponúkli.</p>
<h2>Otázka pre ambulanciu</h2>
<p>Pri rozhovore o únave alebo strate záujmov pomôže zistiť, čo sa oproti predchádzajúcim mesiacom zmenilo. Ak pacient rád chodieval von a teraz sa obáva, že cestou späť už nebude vládať, má zmysel venovať sa príčine poklesu výkonnosti. Ak ho prestali tešiť aj ostatné činnosti, treba sa podrobnejšie pýtať na náladu a ďalšie príznaky depresie. A ak chýba sprievod alebo dostupná cesta, ďalšia rada o prospešnosti pohybu sotva vyrieši jeho ťažkosti.</p>
<p>Prínos prieskumu pre nefrologickú prax vidím najmä v tomto rozlíšení. Jednoduchá otázka o obľúbenej činnosti môže odhaliť funkčné obmedzenie, psychickú záťaž alebo sociálnu prekážku, ktorá by pri hodnotení samotných laboratórnych výsledkov zostala nepovšimnutá.</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><small><em>Eleanor M Taylor, Noelle Robertson, Ella C Ford, Gurneet K Sohansoha, Roseanne E Billany, Alice C Smith, Courtney J Lightfoot. Association of psychological wellbeing and exposure to natural environment in people living with chronic kidney disease: a mixed-methods exploration. J Nephrol. 2026 (online):aajag025. <a href="https://doi.org/10.1093/joneph/aajag025" target="_blank" rel="noopener noreferrer">DOI 10.1093/joneph/aajag025</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43170193/" target="_blank" rel="noopener noreferrer">PubMed 43170193</a> · <a href="https://academic.oup.com/joneph/advance-article/doi/10.1093/joneph/aajag025/9218347" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Peter A Coventry, JenniferV E Brown, Jodi Pervin, Sally Brabyn, Rachel Pateman, Josefien Breedvelt, Simon Gilbody, Rachel Stancliffe, Rosemary McEachan, PiranC L White. Nature-based outdoor activities for mental and physical health: Systematic review and meta-analysis. SSM Popul Health. 2021;16:100934. <a href="https://doi.org/10.1016/j.ssmph.2021.100934" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ssmph.2021.100934</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34646931/" target="_blank" rel="noopener noreferrer">PubMed 34646931</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2352827321002093" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_pobyt-v-prirode-a-psychicka-pohoda-pri-chorobe-obliciek_article',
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
