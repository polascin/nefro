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
    'title' => 'Darovanie obličky po verejnej výzve. Ako hovoriť o riziku so živým darcom',
    'slug' => 'darovanie-oblicky-zijuci-darca-absolutne-riziko-a-slobodny-suhlas',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Človek, ktorý sa prihlási po verejnej výzve, potrebuje poznať aj svoje vlastné riziko bez darovania. Porovnanie so všeobecnou populáciou môže o dôsledkoch nefrektómie vytvoriť mylný dojem.',
    'content' => <<<'HTML'
<p>Človek, ktorý sa po verejnej výzve prihlási ako možný darca obličky, často pozná o chorobe príjemcu viac ako o vlastnej prognóze po darovaní. Verejne už možno povedal, že je ochotný pomôcť. Až v ambulancii sa dozvie, čo bude vyšetrenie zahŕňať, o čom sa bude rozhodovať a aké neistoty zostanú aj pri priaznivom výsledku všetkých vyšetrení.</p>
<p>Pre transplantačný tím sa v tejto chvíli začína samostatný rozhovor s potenciálnym darcom. Doterajší prejav ochoty ešte nepredstavuje informovaný súhlas s odberom. Podľa odporúčaní iniciatívy Kidney Disease: Improving Global Outcomes (KDIGO) má tento rozhovor prebehnúť bez príjemcu, príbuzných a iných osôb, ktoré by mohli rozhodnutie ovplyvniť. Rovnakú ochranu potrebuje človek, ktorý príjemcu pred uverejnením výzvy vôbec nepoznal. [1]</p>
<h2>Ktorá porovnávacia skupina dáva zmysel</h2>
<p>Po nefrektómii sa dá sledovať, koľko darcov bude v ďalších rokoch potrebovať dialýzu alebo transplantáciu. Oveľa ťažšie je určiť, koľkí z tých istých ľudí by dospeli k zlyhaniu obličiek, keby obličku nedarovali. Obe možnosti u jedného človeka pozorovať nemôžeme. O kvalite odhadu preto do veľkej miery rozhoduje výber ľudí, ktorí majú zastupovať druhú možnosť.</p>
<p>V bežnej populácii sú aj ľudia, ktorých by pre ochorenie obličiek alebo závažné pridružené ochorenia z darcovstva vylúčili už pri prvom vyšetrení. Darcovia prešli výberom. Ak majú pri dlhodobom sledovaní priaznivejšiu prognózu než celá populácia, môže ísť o dôsledok ich východiskového zdravotného stavu. Porovnanie so zdravými osobami, ktoré by podľa dostupných údajov mohli prichádzať do úvahy ako darcovia, sa viac približuje otázke konkrétneho záujemcu. [1, 2]</p>
<figure><img src="img/darovanie-oblicky-zijuci-darca-absolutne-riziko-a-slobodny-suhlas.webp" alt="Dve kreslá v pokojnej ambulancii pripravené na dôverný rozhovor s potenciálnym darcom obličky." width="1600" height="1000" loading="lazy"></figure>
<h2>Rovnaký čas a rovnaký menovateľ</h2>
<p>V americkej práci Muzaaleho a spolupracovníkov dosiahlo odhadované pätnásťročné riziko zlyhania obličiek u darcov 30,8 prípadu na 10 000 osôb (95 % interval spoľahlivosti 24,3 až 38,5). U porovnateľne zdravých ľudí, ktorí obličku nedarovali, to bolo 3,9 prípadu na 10 000 osôb (95 % interval spoľahlivosti 0,8 až 8,9). Rozdiel bol štatisticky významný. Autori hodnotili jeho absolútnu veľkosť ako malú. [2]</p>
<p>Údaje vyjadrujú kumulatívne riziko v určitom časovom horizonte. Pri rozhovore má zmysel uviesť obe hodnoty spolu, s rovnakým menovateľom a rovnakým obdobím. Samotné vyjadrenie násobku rizika zvýrazní rozdiel medzi skupinami a zakryje nízku frekvenciu udalosti. Ak uvedieme iba nízke riziko po darovaní, záujemca sa zasa nedozvie, voči akej východiskovej hodnote ho posudzujeme.</p>
<p>Ani jeden údaj neznamená, že všetkých darcov sledovali pätnásť rokov. Medián sledovania bol u nich 7,6 roka, zatiaľ čo v porovnávacej skupine dosiahol 15 rokov. Do odhadu pre neskoršie obdobie preto prispieva iba časť pôvodného súboru darcov. Pozorované počty udalostí nemožno jednoducho vydeliť počtom zaradených a výsledok vydávať za pätnásťročnú pravdepodobnosť. [2]</p>
<p>Ďalšie obmedzenie sa týka výberu porovnávacej skupiny. Zhoda v zaznamenaných zdravotných charakteristikách nezaručuje rovnakú rodinnú záťaž, životné podmienky ani budúci vývoj krvného tlaku. Štúdia ukazuje rozdiel medzi skupinami. Presný podiel, ktorý u jednotlivca pripadá na odstránenie obličky, zostáva neistý. [1, 2]</p>
<h2>Čo vypočíta model rizika pred darovaním</h2>
<p>Gramsová a spolupracovníci použili údaje zo siedmich kohort s celkovým počtom 4 933 314 účastníkov. Odhadovali riziko zlyhania obličiek za predpokladu, že posudzovaný človek obličku nedaruje. Výsledok závisel okrem iného od odhadovanej glomerulovej filtrácie, albuminúrie, hypertenzie, fajčenia, diabetu a obezity. Model kalibrovali podľa výskytu zlyhania obličiek a úmrtnosti v Spojených štátoch amerických. [3]</p>
<p>Pri rovnakej filtrácii môže byť teda prognóza dvoch záujemcov odlišná. Rozdiel medzi nimi sa ešte zväčší, ak sa zmení časový horizont. U mladého človeka môže odhad na najbližšie roky pôsobiť priaznivo a pritom ostáva dlhé obdobie, v ktorom sa môže rozvinúť diabetes, hypertenzia alebo iné ochorenie obličiek. Celoživotný odhad pritom vyžaduje predpoklady o budúcnosti ďaleko za hranicou skutočného sledovania. [1, 3]</p>
<p>Autori porovnali predpovede bez darovania s pozorovanými výsledkami u 52 998 amerických darcov. Pozorované pätnásťročné riziká boli 3,5- až 5,3-násobkom hodnôt predpokladaných bez darovania. Takýto skupinový výsledok nemožno použiť ako univerzálny koeficient, ktorým sa vynásobí individuálny výstup kalkulačky. Navyše pri prenose amerického odhadu na slovenskú populáciu nepoznáme mieru zhody medzi predpokladaným a skutočným výskytom udalostí. [3]</p>
<h2>Čo znamená slobodne zmeniť rozhodnutie</h2>
<p>Pri verejnej výzve môže nátlak vzniknúť aj bez priamej žiadosti príjemcu. Človek už o svojom úmysle povedal blízkym, možno sa mu príjemca verejne poďakoval. V rozhovore preto treba vytvoriť priestor aj na pochybnosti, ktoré pred ďalšími ľuďmi nevysloví. Ide o praktický dôsledok požiadavky na dobrovoľnosť, nie o predpoklad, že každý verejne oslovený záujemca koná pod nátlakom.</p>
<p>Odporúčania KDIGO výslovne počítajú s možnosťou odstúpiť v ktorejkoľvek fáze posudzovania. Tím má pritom chrániť dôvernosť rozhodnutia. Ak sa záujemca obáva, ako svoje rozhodnutie oznámi príjemcovi, transplantačný program mu má s komunikáciou pomôcť. Zmysel tejto možnosti sa naplní iba vtedy, ak sa o nej človek dozvie ešte pred situáciou, v ktorej ju bude potrebovať. [1]</p>
<p>Posúdenie zdravotnej prijateľnosti a rozhodnutie samotného darcu majú odlišnú funkciu. Ani celkom priaznivý medicínsky záver nezaväzuje človeka obličku darovať. Na druhej strane samotná ochota podstúpiť zvýšené riziko nenahrádza odborné posúdenie jeho prijateľnosti. Odporúčania kladú dôraz na celý zdravotný profil a priznávajú, že pri viacerých rozhodnutiach sa opierajú o odborný konsenzus, pretože dostatočne presné dlhodobé údaje chýbajú. [1]</p>
<h2>Sledovanie sa plánuje pred odberom</h2>
<p>Podľa KDIGO má následná starostlivosť aspoň raz ročne zahŕňať meranie krvného tlaku a indexu telesnej hmotnosti, stanovenie kreatinínu s odhadom glomerulovej filtrácie a vyšetrenie albuminúrie. Patrí sem aj posúdenie životného štýlu a psychosociálnej pohody. Pre darcu je podstatné, kto bude výsledky hodnotiť, s akým východiskovým nálezom ich bude porovnávať a kam sa môže obrátiť pri zmene zdravotného stavu. [1]</p>
<p>Verejná výzva môže sprostredkovať prvý kontakt s transplantačným pracoviskom. O tom, či záujemca môže a chce darovať obličku, sa rozhoduje v dôvernom rozhovore. V ňom by mal dostať rovnako zrozumiteľnú odpoveď na otázku, čo o jeho riziku vieme, ako aj na otázku, čo preňho tím urobí, ak si darovanie rozmyslí. [1]</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><small><em>Krista L Lentine, Bertram L Kasiske, Andrew S Levey, Patricia L Adams, Josefina Alberú, Mohamed A Bakr, Lorenzo Gallon, Catherine A Garvey, Sandeep Guleria, Philip Kam-Tao Li, Dorry L Segev, Sandra J Taler, Kazunari Tanabe, Linda Wright, Martin G Zeier, Michael Cheung, Amit X Garg. KDIGO Clinical Practice Guideline on the Evaluation and Care of Living Kidney Donors. Transplantation. 2017;101(8S Suppl 1):S1-S109. <a href="https://doi.org/10.1097/TP.0000000000001769" target="_blank" rel="noopener noreferrer">DOI 10.1097/TP.0000000000001769</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/28742762/" target="_blank" rel="noopener noreferrer">PubMed 28742762</a> · <a href="https://journals.lww.com/00007890-201708001-00006" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Abimereki D Muzaale, Allan B Massie, Mei-Cheng Wang, Robert A Montgomery, Maureen A McBride, Jennifer L Wainright, Dorry L Segev. Risk of end-stage renal disease following live kidney donation. JAMA. 2014;311(6):579-86. <a href="https://doi.org/10.1001/jama.2013.285141" target="_blank" rel="noopener noreferrer">DOI 10.1001/jama.2013.285141</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/24519297/" target="_blank" rel="noopener noreferrer">PubMed 24519297</a> · <a href="http://jama.jamanetwork.com/article.aspx?doi=10.1001/jama.2013.285141" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Morgan E Grams, Yingying Sang, Andrew S Levey, Kunihiro Matsushita, Shoshana Ballew, Alex R Chang, Eric K H Chow, Bertram L Kasiske, Csaba P Kovesdy, Girish N Nadkarni, Varda Shalev, Dorry L Segev, Josef Coresh, Krista L Lentine, Amit X Garg, Chronic Kidney Disease Prognosis Consortium. Kidney-Failure Risk Projection for the Living Kidney-Donor Candidate. N Engl J Med. 2016;374(5):411-21. <a href="https://doi.org/10.1056/NEJMoa1510491" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa1510491</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/26544982/" target="_blank" rel="noopener noreferrer">PubMed 26544982</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa1510491" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_darovanie-oblicky-zijuci-darca-absolutne-riziko-a-slobodny-suhlas_article',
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
