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
    'title' => 'Prietok krvi a okysličenie obličiek pri liečbe ertugliflozínom',
    'slug' => 'ertugliflozin-perfuzia-okyslicenie-obliciek-rockies',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Po štyroch týždňoch liečby ertugliflozínom v štúdii ROCKIES klesla glomerulová filtrácia aj prekrvenie kôry obličky. Magnetická rezonancia nezachytila významnú zmenu okysličenia.',
    'content' => <<<'HTML'
<p>Pri prvej kontrole po nasadení gliflozínu býva glomerulová filtrácia o niečo nižšia ako pred začatím liečby. Zo zmeny koncentrácie kreatinínu v sére sa nedozvieme, ako sa pritom zmenil prietok krvi obličkou. A ani po zmeraní prietoku ešte nevieme, koľko kyslíka zostáva k dispozícii bunkám tubulov.</p>
<p>Benthe Ariëns a spolupracovníci vyšetrili tých istých pacientov po štyroch týždňoch užívania ertugliflozínu aj po rovnako dlhom užívaní placeba. Pri liečbe ertugliflozínom namerali nižšiu glomerulovú filtráciu a menší prietok krvi obličkovou tepnou. V kôre ani v dreni obličky nezistili štatisticky významnú zmenu ukazovateľa, ktorým pri magnetickej rezonancii nepriamo posudzovali okysličenie tkaniva. Práve tento posledný výsledok si zaslúži bližší rozbor. [1]</p>
<figure><img src="img/ertugliflozin-perfuzia-okyslicenie-obliciek-rockies.webp" width="1600" height="1000" alt="Prístroj na magnetickú rezonanciu s cievkou na vyšetrenie brucha pripravenou na stole." loading="lazy"></figure>
<h2>Spotreba kyslíka súvisí s tým, koľko sodíka sa musí vstrebať späť</h2>
<p>Pri nezmenenej koncentrácii sodíka v plazme sa poklesom glomerulovej filtrácie zmenší množstvo sodíka, ktoré sa za minútu prefiltruje do tubulov. Na jeho spätné vstrebávanie spotrebúvajú tubulové bunky energiu. Oblička, ktorá filtruje menej, môže preto za určitých okolností vystačiť aj s menšou dodávkou kyslíka. [1]</p>
<p>Ertugliflozín inhibuje sodíkovo-glukózový kotransportér 2 (SGLT2) v proximálnom tubule. Časť sodíka, ktorý by sa tu inak vstrebal, sa dostáva do ďalších úsekov nefrónu. Zmena transportnej práce v proximálnom tubule preto sama osebe nevypovedá o spotrebe kyslíka v celej obličke. Záleží aj na tom, v ktorej časti nefrónu sa sodík napokon vstrebe. V tejto súvislosti má zmysel hodnotiť kôru a dreň osobitne. [1]</p>
<h2>Koho vyšetrili v štúdii ROCKIES</h2>
<p>Do amsterdamskej dvojito zaslepenej skríženej štúdie zaradili 20 osôb s diabetes mellitus 2. typu bez klinicky zjavnej diabetickej choroby obličiek. Priemerný vek bol 67,7 roka, 17 účastníkov boli muži. Najmenej 12 týždňov pred zaradením užívali v stabilnej dávke metformín, derivát sulfonylurey alebo oba lieky. [1]</p>
<p>Každý účastník užíval v náhodne určenom poradí ertugliflozín v dávke 15 mg denne a placebo. Medzi liečebnými obdobiami bol šesťtýždňový odstup. V registri skúšania nájdeme aj ďalších 20 osôb bez diabetu. Táto skupina skúšanú liečbu nedostávala a autori jej výsledky do publikovaného porovnania nezahrnuli. [1, 2]</p>
<p>Výhodou takéhoto usporiadania je možnosť porovnať nálezy u toho istého človeka. Pri porovnávaní rôznych ľudí by sa na rozdiele v prekrvení obličiek mohol podieľať napríklad rozdiel vo veľkosti obličky. Ani pri skríženom usporiadaní však nemožno pokladať každú vyšetrenú obličku za samostatného pacienta. Obe obličky sú počas merania vystavené rovnakému systémovému tlaku aj účinku toho istého lieku.</p>
<p>Pri čítaní tabuľky výsledkov je dôležité aj poradie vyšetrení v čase. Prvý stĺpec uvádza hodnoty pri placebe a ďalší pri ertugliflozíne. U časti účastníkov však obdobie s ertugliflozínom predchádzalo obdobiu s placebom. Ak teda hovoríme o poklese filtrácie, máme na mysli rozdiel medzi dvoma liečebnými obdobiami u tých istých pacientov. Z týchto dvoch meraní nemožno určiť, v ktorý deň po nasadení lieku dosiahla filtrácia najnižšiu hodnotu. Rovnako nepoznáme priebeh zmien v prvých hodinách po užití tablety. [1]</p>
<h2>Čo znamená hodnota R2*</h2>
<p>Primárnym cieľom štúdie bolo posúdiť dostupnosť kyslíka metódou magnetickej rezonancie citlivou na okysličenie krvi (blood oxygen level dependent, BOLD). Deoxyhemoglobín ovplyvňuje miestne magnetické pole. Čím väčší je jeho podiel za inak rovnakých podmienok, tým rýchlejšie klesá signál a tým vyššia je efektívna priečna relaxačná rýchlosť R2*. Získame tak informáciu o krvi v príslušnej oblasti obličky. Parciálny tlak kyslíka v tubulovej bunke touto metódou priamo nemeriame. [1, 3]</p>
<p>V kôre bola priemerná hodnota R2* pri placebe 19,5 s⁻¹ a pri ertugliflozíne 19,2 s⁻¹ (p = 0,12). V dreni boli príslušné hodnoty 27,2 a 27,6 s⁻¹ (p = 0,09). Malé rozdiely v opačnom smere nestačia na záver, že sa okysličenie v kôre zlepšilo a v dreni zhoršilo. Skúšanie nepreukázalo ani rovnocennosť oboch stavov. [1]</p>
<p>Pri interpretácii sa uplatňuje aj hematokrit a podiel objemu krvi na objeme vyšetrovaného tkaniva. Ak sa v sledovanej oblasti zmenší množstvo krvi, zmení sa aj množstvo hemoglobínu, ktoré sa podieľa na vzniku signálu. Na tento problém upozorňuje konsenzus o metodike vyšetrenia obličiek technikou BOLD. V štúdii ROCKIES máme navyše k dispozícii meranie mikrocirkulácie inou metódou. [1, 3]</p>
<h2>Akú zmenu mohlo vyšetrenie zachytiť</h2>
<p>Pri výpočte potrebného počtu účastníkov vychádzali autori z predpokladu, že liečba zmení R2* približne o 10 %, v absolútnom vyjadrení asi o 3 s⁻¹. Pri predpokladanej smerodajnej odchýlke 3 s⁻¹ a štatistickej sile 95 % im vyšlo 16 účastníkov. Pre prípad, že časť z nich vyšetrovanie nedokončí, zaradili dvadsiatich. Priemerné rozdiely, ktoré napokon namerali v kôre a dreni, boli podstatne menšie. [1]</p>
<p>Pokiaľ chceme posúdiť, čo znamená negatívny výsledok, potrebovali by sme poznať aj najmenšiu zmenu R2*, ktorá má pri danom ochorení prognostický význam. Predpoklad použitý pri výpočte veľkosti súboru túto hranicu neurčuje. Chýbajú aj všeobecne použiteľné referenčné hodnoty pre jednotlivé prístroje a pracoviská. Pri interpretácii výsledku konkrétneho pacienta by preto nestačilo vyhľadať priemer v tabuľke tejto štúdie. [1, 3]</p>
<h2>Filtrácia, prietok krvi a perfúzia tkaniva</h2>
<p>Klírens iohexolu pri časovanom zbere moču zodpovedal glomerulovej filtrácii 91 ml/min pri placebe a 86 ml/min pri ertugliflozíne (p = 0,02). Ide o absolútnu filtráciu oboch obličiek bez prepočtu na štandardný povrch tela. Pri dynamickej magnetickej rezonancii po podaní kontrastnej látky odhadli filtráciu jednej obličky na 45 a 40 ml/min (p &lt; 0,001). Zhoduje sa smer zmeny. Číselne rovnaký rozdiel v ml/min má pri odlišnom rozsahu merania iný význam. [1]</p>
<p>Pri odhade filtrácie jednej obličky je dôležitý aj spôsob overenia metódy. Autori zistili koreláciu medzi filtráciou stanovenou klírensovou metódou a zobrazovacím vyšetrením. Dobrá korelácia ešte nezaručuje, že u jednotlivého pacienta dostaneme oboma postupmi zameniteľné hodnoty alebo že rovnako presne zachytíme malú zmenu počas liečby. [1]</p>
<p>Prietok krvi obličkovou tepnou meraný metódou fázového kontrastu bol pri placebe 406 ml/min a pri ertugliflozíne 361 ml/min (p = 0,002). Pri magnetickom označení pritekajúcej arteriálnej krvi (arterial spin labelling, ASL) zasa autori hodnotili perfúziu kôry. Na 100 ml tkaniva kôry pripadalo pri placebe 410 ml krvi za minútu a pri ertugliflozíne 374 ml (p = 0,02). Pre pohybové artefakty sa pri tejto analýze nedali použiť snímky dvoch účastníkov. [1]</p>
<p>Pri ultrazvukovom vyšetrení s kontrastnou látkou klesol ukazovateľ objemu krvi v mikrocirkulácii kôry z 24,5 na 17,7 relatívnej jednotky (p &lt; 0,001). Takýto údaj nemožno dosadiť do výpočtu dodávky kyslíka ako objemový prietok. Je však dôvodom na opatrnosť pri výklade nevýznamnej zmeny R2*. V priebehu liečby sa zmenila jedna z veličín, od ktorých tento signál závisí. [1, 3]</p>
<h2>Čo možno usúdiť o odpore prívodnej arterioly</h2>
<p>Z klírensu kyseliny paraaminohippurovej autori odhadli efektívny prietok plazmy obličkami. Rozdiel medzi liečebnými obdobiami nebol štatisticky významný (p = 0,87). Vyšetrovali teda prietok plazmy klírensovou metódou, kým pri fázovom kontraste merali pohyb krvi vo vybranej tepne. Výsledky týchto meraní nemožno ľubovoľne zamieňať. [1]</p>
<p>Ani vypočítaný tlak v glomerulových kapilárach sa významne nezmenil (p = 0,51). Systolický krvný tlak bol pritom pri placebe v priemere 144 mmHg a pri ertugliflozíne 137 mmHg (p &lt; 0,001). Pri súčasnej zmene systémového tlaku a prietoku nemožno z poklesu filtrácie spätne usúdiť, že ho v celom rozsahu spôsobila zúženie prívodnej arterioly. Odpor oboch arteriol autori odhadovali výpočtom. [1]</p>
<p>Autori ponúkajú dve možné vysvetlenia. Dodávka aj spotreba kyslíka mohli klesnúť súbežne. Zmenu okysličenia mohla čiastočne zakryť aj zmena objemu krvi v tkanive. Priame meranie spotreby kyslíka, ktorým by sa dali tieto vysvetlenia od seba odlíšiť, nemáme. [1]</p>
<h2>Prečo je na záver o ústupe fibrózy priskoro</h2>
<p>Pri difúzne váženom zobrazení sa počas liečby zvýšil difúzny koeficient v kôre aj v dreni. Ide o veličinu, ktorá opisuje pohyb molekúl vody v tkanive. Autori v diskusii pripomínajú pozorovanie z iných prác, v ktorých sa nižšie hodnoty spájali s väčším rozsahom fibrózy alebo s vyššou hustotou buniek. Zmenu pri ertugliflozíne preto pokladajú za možný prejav priaznivej zmeny mikroštruktúry obličky. [1]</p>
<p>Prierezový vzťah medzi histologickým nálezom a difúznym koeficientom však ešte neznamená, že po krátkej liečbe možno z pohybu tohto ukazovateľa spätne určiť zmenu rozsahu fibrózy. U tých istých pacientov sa za štyri týždne zmenili aj filtrácia a prekrvenie. Na oddelenie funkčnej zmeny od ústupu už vytvorených väzivových zmien chýba v tejto práci priame histologické porovnanie.</p>
<p>Podobne opatrne treba čítať aj dodatočné analýzy podľa glykemickej kompenzácie. Ak sa v jednej malej podskupine ukazovateľ zmení významne a v druhej nie, ešte to nedokazuje rozdielny účinok liečby medzi podskupinami. Autori upozorňujú, že na takéto porovnanie skúšanie nemalo dostatočnú štatistickú silu. [1]</p>
<h2>Prvé týždne a ďalší priebeh choroby</h2>
<p>O dlhodobom vývoji funkcie obličiek vypovedá iný typ štúdie. Do skúšania VERTIS CV zaradili 8 246 pacientov s diabetom 2. typu a aterosklerotickým kardiovaskulárnym ochorením. Vopred určená prieskumná analýza hodnotila pretrvávajúci pokles odhadovanej glomerulovej filtrácie aspoň o 40 %, chronickú dialýzu alebo transplantáciu obličky a úmrtie z renálnej príčiny. Pre tento zložený ukazovateľ bol pri spoločnom hodnotení oboch dávok ertugliflozínu oproti placebu pomer hazardov 0,66 s 95 % intervalom spoľahlivosti od 0,50 do 0,88. [4]</p>
<p>Pri pôvodnom sekundárnom ukazovateli, ktorý namiesto poklesu filtrácie zahŕňal zdvojnásobenie koncentrácie kreatinínu v sére, bol pomer hazardov 0,81 s 95 % intervalom spoľahlivosti od 0,63 do 1,04. Rozdiel pri tomto ukazovateli štatistickú významnosť nedosiahol. [4]</p>
<p>Prieskumný výsledok z VERTIS CV nedokladá, že ochranu obličiek sprostredkúva zmena okysličenia. Zároveň nemožno z krátkeho fyziologického pokusu u prevažne mužov s pomerne zachovanou filtráciou predpovedať odpoveď pacienta s pokročilou chronickou chorobou obličiek. [1, 4]</p>
<p>Podľa odporúčaní iniciatívy Kidney Disease: Improving Global Outcomes (KDIGO) z roku 2024 počiatočný reverzibilný pokles odhadovanej glomerulovej filtrácie po nasadení inhibítora SGLT2 spravidla nevyžaduje prerušenie liečby. V ambulancii preto záleží aj na ďalšom meraní. Z jedinej hodnoty kreatinínu nevieme posúdiť reverzibilitu zmeny a už vôbec z nej nemožno diagnostikovať hypoxiu obličky. [5]</p>
<h2>Literatúra a ďalšie zdroje</h2>
<ol>
<li><small><em>Benthe Ariëns, Anne C. Hesp, Lars I.P. Snel, Anneloes de Boer, Weena J. Chen, Abraham H. Hulst, Jeroen Hermanides, Merle M. Krebber, Daan J. Touw, Anand Srivastava, Aart J. Nederveen, Pierre J. Saulnier, Katie L. Tommerdahl, Petter Bjornstad, Gozewijn D. Laverman, Oliver J. Gurney-Champion, Daniël H. van Raalte. Randomized Controlled Trial of Ertugliflozin: Kidney Imaging in Diabetes. Kidney International Reports. 2026, článok 107256, predbežná verzia po prijatí do tlače. <a href="https://doi.org/10.1016/j.ekir.2026.107256" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2026.107256</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/?term=10.1016%2Fj.ekir.2026.107256%5Bdoi%5D" target="_blank" rel="noopener noreferrer">PubMed, vyhľadanie podľa DOI</a> · <a href="https://www.sciencedirect.com/science/article/pii/S2468024926034893" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://ars.els-cdn.com/content/image/1-s2.0-S2468024926034893-mmc1.pdf" target="_blank" rel="noopener noreferrer">Príloha (PDF)</a></em></small></li>
<li><small><em>Amsterdam UMC. Renal Oxygenation, Oxygen Consumption and Hemodynamic Kinetics in Type 2 Diabetes: an Ertugliflozin Study (ROCKIES). <a href="https://clinicaltrials.gov/study/NCT04027530" target="_blank" rel="noopener noreferrer">ClinicalTrials.gov NCT04027530</a></em></small></li>
<li><small><em>Octavia Bane, Iosif A Mendichovszky, Bastien Milani, Ilona A Dekkers, Jean-Francois Deux, Per Eckerbom, Nicolas Grenier, Michael E Hall, Tsutomu Inoue, Christoffer Laustsen, Lilach O Lerman, Chunlei Liu, Glen Morrell, Michael Pedersen, Menno Pruijm, Elizabeth A Sadowski, Erdmann Seeliger, Kanishka Sharma, Harriet Thoeny, Peter Vermathen, Zhen J Wang, Zbigniew Serafin, Jeff L Zhang, Susan T Francis, Steven Sourbron, Andreas Pohlmann, Sean B Fain, Pottumarthi V Prasad. Consensus-based technical recommendations for clinical translation of renal BOLD MRI. Magnetic Resonance Materials in Physics, Biology and Medicine. 2020, 33 (1), 199 až 215. <a href="https://doi.org/10.1007/s10334-019-00802-x" target="_blank" rel="noopener noreferrer">DOI 10.1007/s10334-019-00802-x</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31768797/" target="_blank" rel="noopener noreferrer">PubMed 31768797</a> · <a href="https://link.springer.com/10.1007/s10334-019-00802-x" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>David Z I Cherney, Bernard Charbonnel, Francesco Cosentino, Samuel Dagogo-Jack, Darren K McGuire, Richard Pratley, Weichung J Shih, Robert Frederich, Mario Maldonado, Annpey Pong, Christopher P Cannon, VERTIS CV Investigators. Effects of ertugliflozin on kidney composite outcomes, renal function and albuminuria in patients with type 2 diabetes mellitus: an analysis from the randomised VERTIS CV trial. Diabetologia. 2021, 64 (6), 1256 až 1267. <a href="https://doi.org/10.1007/s00125-021-05407-5" target="_blank" rel="noopener noreferrer">DOI 10.1007/s00125-021-05407-5</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33665685/" target="_blank" rel="noopener noreferrer">PubMed 33665685</a> · <a href="https://link.springer.com/10.1007/s00125-021-05407-5" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group. KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney International. 2024, 105 (4S), S117 až S314. <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed 38490803</a> · <a href="https://www.sciencedirect.com/science/article/pii/S0085253823007664" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://kdigo.org/wp-content/uploads/2024/03/KDIGO-2024-CKD-Guideline.pdf" target="_blank" rel="noopener noreferrer">Odporúčania (PDF)</a></em></small></li>
</ol>
HTML,
]];

$suppressNewsletter = true;
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'suppress_newsletter' => $suppressNewsletter,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_ertugliflozin-perfuzia-okyslicenie-obliciek-rockies_article',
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
