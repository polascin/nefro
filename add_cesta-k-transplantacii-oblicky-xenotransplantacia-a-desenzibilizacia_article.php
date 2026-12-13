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
    'title' => 'Keď chýba oblička a keď chýba kompatibilný darca. Nové možnosti transplantácie',
    'slug' => 'cesta-k-transplantacii-oblicky-xenotransplantacia-a-desenzibilizacia',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Po dočasne funkčnom prasacom štepe nasledovala transplantácia ľudskej obličky. U iných kandidátov cestu k transplantácii otvorila cielená liečba buniek zodpovedných za tvorbu protilátok.',
    'content' => <<<'HTML'
<p>Na čakacej listine môžu dvaja pacienti stráviť porovnateľne dlhý čas z celkom odlišných príčin. Pre jedného zatiaľ nie je k dispozícii oblička. Druhý má protilátky proti antigénom takmer všetkých potenciálnych darcov. Ďalšia ponuka orgánu preto uňho s veľkou pravdepodobnosťou opäť narazí na imunologickú prekážku.</p>
<p>Kathryn Wood a Anantharaman Vathsala v prehľade roka 2026 v časopise Nature Reviews Nephrology vybrali práce, ktoré sa zaoberajú oboma situáciami. Pri xenotransplantácii sa skúma, či môže oblička iného živočíšneho druhu dočasne nahradiť funkciu ľudských obličiek a ponechať otvorenú možnosť neskoršej alotransplantácie. Pri desenzibilizácii sa skúma, či sa dá zmenšiť okruh imunologicky neprijateľných darcov zásahom do bunkových zdrojov protilátok. Doterajšie klinické údaje pochádzajú z jednotlivých prípadov a zo skorej fázy klinického skúšania. [1, 2, 3, 4]</p>
<h2>Čo sa stalo po strate xenotransplantátu</h2>
<p>Riella a spolupracovníci opísali príjemcu so zlyhaním obličiek, u ktorého sa predpokladalo dlhé čakanie na orgán od mŕtveho darcu. Vhodného živého darcu nemal. Po transplantácii geneticky upravenej prasacej obličky nepotreboval dialýzu 271 dní. Pre otázku, či takýto štep môže preklenúť čas do alotransplantácie, je rovnako dôležitý ďalší priebeh. Po zlyhaní xenotransplantátu ho odstránili a o 82 dní príjemcovi transplantovali ľudskú obličku. Začala fungovať bezprostredne po transplantácii. [2]</p>
<p>Pri hodnotení tohto výsledku treba rozlíšiť trvanie funkcie prasacej obličky, obdobie medzi operáciami a funkciu následného ľudského štepu. Údaj o dňoch bez dialýzy sa týka obdobia po xenotransplantácii. Nemožno ho rozšíriť na celý čas až do implantácie ľudskej obličky. Význam prípadu spočíva v tom, že u toho istého príjemcu poznáme aj výsledok nasledujúcej transplantácie. [2]</p>
<h2>Dve histologicky odlišné epizódy poškodenia</h2>
<p>Biopsia na štrnásty deň ukázala rejekciu sprostredkovanú T-lymfocytmi, ktorá po liečbe ustúpila. Funkcia štepu zostávala stabilná približne šesť mesiacov. Pri bakteriálnej infekcii, ktorá podľa autorov nemala zoonotický pôvod, bolo potrebné znížiť imunosupresiu. Následne sa rozvinul zápal v mikrocirkulácii s poškodením endotelu a postupným prechodom do trombotickej mikroangiopatie. [2]</p>
<p>Pri neskorom poškodení prevažovali v infiltráte makrofágy a prirodzené zabíjačské bunky. Zastúpenie T-lymfocytov bolo malé. Krížová skúška s bunkami darcu pritom zostávala negatívna. Autori zvažujú účasť ďalších mechanizmov mimo obvyklej protilátkami sprostredkovanej rejekcie. Negatívna krížová skúška neurčuje mechanizmus poškodenia endotelu a samotné zastúpenie buniek v tkanive ešte nerozhoduje o tom, ktoré z nich proces iniciovali. [2]</p>
<p>Pre neskoršiu alotransplantáciu bolo podstatné, že sa nezmenili protilátky proti ľudským leukocytovým antigénom (HLA, z anglického human leukocyte antigens). Po transplantácii ľudskej obličky autori počas 231 dní sledovania nezistili známky senzibilizácie. Nezachytili ani prenos prasacieho patogénu. Pri jednom príjemcovi sa z týchto pozorovaní nedá odhadnúť frekvencia zriedkavých infekcií ani riziko senzibilizácie pre ďalších kandidátov. [2]</p>
<figure><img src="img/cesta-k-transplantacii-oblicky-xenotransplantacia-a-desenzibilizacia.webp" alt="Štylizovaná imunitná bunka obklopená protilátkami v tvare písmena Y." width="1600" height="1000" loading="lazy"></figure>
<h2>Ako sa mení šanca nájsť prijateľného darcu</h2>
<p>Pri vysokej senzibilizácii záleží na tom, proti ktorým HLA má príjemca protilátky a ako často sa tieto antigény vyskytujú v populácii darcov. Vypočítaná panelová reaktivita protilátok (cPRA, z anglického calculated panel-reactive antibody) vyjadruje odhadovaný podiel darcov, ktorí by boli pre kandidáta imunologicky neprijateľní. Pri hodnote blízkej hornej hranici môže zostať výber veľmi obmedzený aj po výraznom poklese koncentrácie niektorých protilátok. [3]</p>
<p>Pre konkrétnu ponuku sú rozhodujúce antigény daného darcu a prítomnosť protilátok namierených práve proti nim. Pokles cPRA vyjadruje zmenu v dostupnosti potenciálnych darcov. Výsledok vyšetrenia protilátok špecifických pre darcu sa vzťahuje na konkrétnu dvojicu. Zámena týchto dvoch informácií sťažuje interpretáciu výsledkov desenzibilizácie. [3, 4]</p>
<h2>Bunková liečba vysoko senzibilizovaných kandidátov</h2>
<p>Bhoj a spolupracovníci publikovali výsledky úvodnej bezpečnostnej časti multicentrického klinického skúšania fázy 1. Použili T-lymfocyty s chimérickým antigénovým receptorom (CAR, z anglického chimeric antigen receptor) zamerané na dva rôzne ciele. Jedným bol povrchový antigén CD19 na bunkách B-lymfocytového radu, druhým antigén dozrievania B-lymfocytov (BCMA, z anglického B-cell maturation antigen), exprimovaný aj na plazmatických bunkách. Po kombinovanej liečbe transplantovali obličku dvom vysoko senzibilizovaným kandidátom. [1, 3]</p>
<p>Biologickým dôvodom kombinácie je rozdiel medzi skoršími vývojovými štádiami B-lymfocytov a dlho žijúcimi plazmatickými bunkami, ktoré môžu tvoriť protilátky aj pri neprítomnosti CD19 na svojom povrchu. Ak sa sleduje iba úbytok cirkulujúcich B-lymfocytov, výsledok nemusí vystihovať pretrvávanie buniek produkujúcich protilátky. Pre transplantačný tím má preto osobitnú váhu údaj, že po zásahu bolo možné skutočne pristúpiť k transplantácii. [1, 3]</p>
<h2>Iný spôsob zapojenia T-lymfocytov</h2>
<p>Leon a spolupracovníci opísali pacientku po predchádzajúcom neúspechu desenzibilizácie. Obinutuzumabom cielili na bunky s povrchovým antigénom CD20. Elranatamabom sprostredkovali kontakt T-lymfocytov s bunkami nesúcimi BCMA. Pri tomto postupe sa využíva väzbová schopnosť bispecifickej protilátky. V predošlom skúšaní rozpoznávali cieľové bunky podané T-lymfocyty vybavené chimérickým receptorom. [3, 4]</p>
<p>U pacientky klesla cPRA v priebehu šiestich mesiacov z 99,96 % na 0 %. V čase transplantácie boli ešte prítomné nízke hladiny protilátok špecifických pre darcu. Po výkone sa ich koncentrácia opäť nezvýšila a pri desaťmesačnej kontrole autori uvádzali dobrú funkciu štepu bez rejekcie. Pri hodnotení bezpečnosti treba zohľadniť aj substitúciu imunoglobulínov, prechodný syndróm uvoľnenia cytokínov a epizódu hnačky pri sapovírusovej infekcii. [4]</p>
<h2>Čo by malo rozhodovať pri ďalšom hodnotení</h2>
<p>Pri xenotransplantácii potrebujeme poznať pravdepodobnosť, že sa príjemca dožije alotransplantácie, čas bez dialýzy a dôsledky imunosupresie počas oboch období. Pri desenzibilizácii treba okrem poklesu protilátok sledovať čas do prijateľnej ponuky, návrat protilátok, výskyt infekcií a dlhodobú funkciu transplantovanej obličky. Pre porovnanie s doterajšou starostlivosťou bude dôležité zahrnúť aj všetkých liečených kandidátov, ktorí sa k transplantácii napokon nedostanú.</p>
<p>Publikované skúsenosti dokumentujú, že po strate prasacieho štepu môže nasledovať funkčná ľudská oblička a že po cielenej liečbe vysokej senzibilizácie možno u vybraných kandidátov uskutočniť transplantáciu. Aká je pravdepodobnosť takéhoto priebehu u ďalšieho človeka na čakacej listine, zo zatiaľ publikovaných malých súborov nevieme určiť. [2, 3, 4]</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><small><em>Kathryn Wood, Anantharaman Vathsala. Expanding access to kidney transplantation: novel strategies offer new hope. Nat Rev Nephrol. 2026 (online). <a href="https://doi.org/10.1038/s41581-026-01160-3" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41581-026-01160-3</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43149672/" target="_blank" rel="noopener noreferrer">PubMed 43149672</a> · <a href="https://www.nature.com/articles/s41581-026-01160-3" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Leonardo V Riella, Thiago J Borges, Ivy A Rosales, Claire T Avillach, Ragnar Palsson, Frank Hullekes, Ruchama Verhoeff, Anna Pomahac, Jia-Yun Chen, Sandro Santagata, Alessia Giarraputo, R Neal Smith, Helen N Le, Jay A Barth, Susan C Low, Kristen Getchell, Michael Curtis, Steve Perrin, Martin Kolev, Sivan Bercovici, Martin S Lindner, Guilherme T Ribas, Varsha K Tanguturi, Aneesh C Bapat, Vikram Pattanayak, Alban Longchamp, Joseph El-Khoury, Michael Duggan, Shimul Shah, Richard Pierson, Joren C Madsen, Jay A Fishman, Nahel Elias, Robert B Colvin, Tatsuo Kawai. Porcine kidney xenotransplantation as a bridge to allotransplantation: a first-in-human study. Lancet. 2026;408(10559):1029-1040. <a href="https://doi.org/10.1016/S0140-6736(26)01295-X" target="_blank" rel="noopener noreferrer">DOI 10.1016/S0140-6736(26)01295-X</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42692038/" target="_blank" rel="noopener noreferrer">PubMed 42692038</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S014067362601295X" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Vijay G Bhoj, Mary Kaminski, Huiwu Zhao, Kyle Jackson, Wei Wang, Chengyang Liu, Robert A Montgomery, Nicole Ali, Massimo Mangiola, Thomas R Spitzer, Kassem Safa, Vikram Pattanayak, Raeda Taj, Joy Chiu, Thanh-Mai Bui, Elizabeth M Sonnenberg, James F Markmann, Michael C Milone, Carl H June, Don L Siegel, Joseph A Fraietta, Vanessa Gonzalez, Michela Locci, Matthew Palmer, Dimitri Monos, Wei-Ting Hwang, Tina Sledge, Nancy D Bridges, Julia S Goldstein, Jonah Odim, Stuart C Sweet, Behdad D Besharatian, Sabiha M Hussain, Nicholas K Brown, Malek Kamoun, Alfred L Garfall, Ali Naji. Kidney Transplantation in Two Highly Sensitized Candidates after CAR T-Cell Therapy. N Engl J Med. 2026;394(21):2117-2125. <a href="https://doi.org/10.1056/NEJMoa2513428" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2513428</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42235014/" target="_blank" rel="noopener noreferrer">PubMed 42235014</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2513428" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Juliette Leon, Olivier Aubert, Magali Devriese, Florence Alameda, Soëli Charbonnier, Jacques Fourgeaud, Tifanie Blein, Thu Ngan Nguyen, Antoine Troger, Stéphanie Chhun, Marie Roelens, Cédric Usureau, Camille Gons, Camille Roger, Carole Burger, Marie-Bénédicte Le Stang, Camille Cotteret, Marc-Olivier Timsit, Simon Fillatreau, Marion Rabant, Jean-Luc Taupin, Alexis Talbot, Felipe Suarez, Dany Anglicheau, Julien Zuber. B-cell maturation antigen-Targeted T-cell Engager Therapy Combined with B-cell Depletion for Treatment of Refractory HLA Sensitization. Kidney Int. 2026;109(6):1148-1154. <a href="https://doi.org/10.1016/j.kint.2026.01.020" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2026.01.020</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41692345/" target="_blank" rel="noopener noreferrer">PubMed 41692345</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S008525382600092X" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_cesta-k-transplantacii-oblicky-xenotransplantacia-a-desenzibilizacia_article',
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
