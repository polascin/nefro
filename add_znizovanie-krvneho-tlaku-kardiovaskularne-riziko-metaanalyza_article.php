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
    'title' => 'Zníženie krvného tlaku naprieč spektrom kardiovaskulárneho rizika',
    'slug' => 'znizovanie-krvneho-tlaku-kardiovaskularne-riziko-metaanalyza',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Metaanalýza 51 randomizovaných štúdií ukázala rovnaký relatívny prínos zníženia tlaku pri nízkom aj vysokom riziku. Absolútny zisk pri nízkom riziku je však malý a renálne nežiaduce udalosti častejšie.',
    'content' => <<<'HTML'
<p>Metaanalýza individuálnych údajov z 51 randomizovaných štúdií s 357 440 účastníkmi ukázala, že zníženie systolického tlaku o 5 mm Hg znižuje riziko závažnej kardiovaskulárnej udalosti približne o 10 % (HR 0,90; 95 % CI od 0,88 do 0,92) bez ohľadu na východiskové kardiovaskulárne riziko. Absolútny prínos je však pri nízkom riziku malý: na zabránenie jednej udalosti za päť rokov treba liečiť 255 ľudí v najnižšom decile rizika a 38 v najvyššom. Liečba zároveň zvyšuje výskyt hypotenzie a renálnych nežiaducich udalostí. [1]</p>
<figure><img src="img/znizovanie-krvneho-tlaku-kardiovaskularne-riziko-metaanalyza.jpg" width="1600" height="1000" loading="lazy" alt="Ručný tlakomer s manžetou a fonendoskopom na drevenom stole."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Otázka, ktorú metaanalýza rieši</h2>
<p>Prínos antihypertenzívnej liečby pri vysokom kardiovaskulárnom riziku je dobre doložený. Pri nízkom riziku sa však diskutuje, či relatívny účinok zostáva rovnaký a či prínos prevýši nežiaduce účinky. Spolupráca Blood Pressure Lowering Treatment Trialists' Collaboration už v roku 2021 ukázala, že zníženie systolického tlaku o 5 mm Hg znižuje riziko závažných kardiovaskulárnych udalostí približne o 10 % u ľudí s predchádzajúcim kardiovaskulárnym ochorením aj bez neho, a to aj pri normálnom alebo vysokom normálnom tlaku. [2] Nová práca Bidelovej a spolupracovníkov v New England Journal of Medicine sa pozerá na tú istú otázku podľa predpovedaného absolútneho rizika.</p>
<h2>Metodika</h2>
<p>Autori analyzovali individuálne údaje z randomizovaných štúdií, ktoré porovnávali antihypertenzívnu liečbu s placebom, iným liekom alebo bežnou starostlivosťou. Primárnym ukazovateľom bola prvá závažná kardiovaskulárna udalosť: smrteľná alebo nesmrteľná cievna mozgová príhoda, smrteľná alebo nesmrteľná ischemická choroba srdca, alebo srdcové zlyhanie vedúce k smrti či hospitalizácii. Účastníkov rozdelili do decilov podľa predpovedaného päťročného rizika takejto udalosti; medián bol 12,3 %, najnižší decil mal riziko pod 4 % a najvyšší nad 27 %. [1]</p>
<p>Bezpečnosť hodnotili len v štúdiách s placebom alebo bežnou starostlivosťou, a to podľa troch vopred určených zložených ukazovateľov: kardiovaskulárne alebo hemodynamické udalosti (palpitácie, bradykardia, hypotenzia), renálne nežiaduce udalosti a neurovestibulárne udalosti alebo pády. Metaanalýza je registrovaná v PROSPERO (CRD42018099283). [1]</p>
<h2>Výsledky</h2>
<p>Do analýzy vstúpilo 169 042 účastníkov v intervenčných a 188 398 v kontrolných ramenách. Počas mediánu sledovania 4,2 roka malo závažnú kardiovaskulárnu udalosť 11,4 % liečených a 13,0 % kontrol. Relatívny účinok na 5 mm Hg zníženia systolického tlaku sa medzi decilmi rizika nelíšil. [1]</p>
<div class="table-responsive" role="region" aria-label="Absolútny prínos podľa decilu kardiovaskulárneho rizika" tabindex="0"><table>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">Najnižší decil (riziko pod 4 %)</th><th scope="col">Najvyšší decil (riziko nad 27 %)</th></tr></thead>
<tbody>
<tr><td>Absolútne zníženie päťročného rizika</td><td>0,4 percentuálneho bodu</td><td>2,6 percentuálneho bodu</td></tr>
<tr><td>Počet liečených na zabránenie jednej udalosti za 5 rokov</td><td>255</td><td>38</td></tr>
</tbody></table></div>
<p>Nežiaduce udalosti boli pri liečbe častejšie. Kardiovaskulárne alebo hemodynamické udalosti sa vyskytli s incidenciou 12,0 na 1000 osoborokov oproti 6,5 v kontrolnej skupine, renálne nežiaduce udalosti 3,3 oproti 2,2 a neurovestibulárne udalosti alebo pády 19,1 oproti 16,6 na 1000 osoborokov. Relatívny nárast rizika týchto udalostí sa medzi decilmi tiež nelíšil. [1]</p>
<h2>Interpretácia</h2>
<p>Výsledok má dve strany. Relatívny prínos je stabilný naprieč celým spektrom rizika, čo podporuje model, v ktorom liečba pôsobí rovnako „na milimeter ortuťového stĺpca“ a absolútny zisk určuje východiskové riziko. Pri riziku pod 4 % je absolútny prínos za päť rokov malý a relatívny nárast nežiaducich udalostí je rovnaký ako pri vysokom riziku. Rozhodnutie o liečbe pri nízkom riziku preto závisí viac od preferencií pacienta, dĺžky očakávaného života a znášanlivosti než od samotnej hodnoty tlaku.</p>
<p>Uvedené absolútne rozdiely pochádzajú od autorov a vzťahujú sa na ich päťročný horizont a ich model rizika. Pri dlhšom horizonte, typickom pre mladšieho pacienta s hypertenziou, môže byť kumulatívny absolútny prínos väčší; abstrakt takúto projekciu neuvádza.</p>
<h2>Čo to znamená pre nefrológiu</h2>
<p>Pacienti s chronickou chorobou obličiek (CHOO) zriedka patria do najnižšieho decilu rizika, pretože znížená glomerulová filtrácia a albuminúria samy zvyšujú kardiovaskulárne riziko. Pre väčšinu nefrologických pacientov preto nová metaanalýza skôr potvrdzuje, že intenzívnejšia kontrola tlaku prináša merateľný absolútny prínos.</p>
<p>Odporúčanie KDIGO (Kidney Disease: Improving Global Outcomes) z roku 2021 navrhuje u dospelých s CHOO bez dialýzy cieľový systolický tlak pod 120 mm Hg pri štandardizovanom meraní v ambulancii, ak ho pacient znáša. [3] Opiera sa najmä o štúdiu SPRINT, v ktorej intenzívny cieľ pod 120 mm Hg v porovnaní s cieľom pod 140 mm Hg znížil výskyt primárneho kardiovaskulárneho ukazovateľa (1,77 % oproti 2,40 % ročne; HR 0,73; 95 % CI od 0,63 do 0,86) aj celkovú mortalitu (HR 0,75; 95 % CI od 0,61 do 0,92). Závažné nežiaduce udalosti, ako hypotenzia, poruchy elektrolytov, akútne poškodenie obličiek a synkopa, však boli pri intenzívnej liečbe častejšie. [4]</p>
<p>Nárast renálnych nežiaducich udalostí v novej metaanalýze (3,3 oproti 2,2 na 1000 osoborokov) je pre nefrológa dôležitý. Abstrakt neuvádza, ako boli tieto udalosti definované a či išlo prevažne o hemodynamický pokles glomerulovej filtrácie po začatí liečby, alebo o trvalé poškodenie. Bez plného textu to nemožno posúdiť. Z klinickej praxe aj zo SPRINT je známe, že časť poklesu glomerulovej filtrácie po zintenzívnení liečby je funkčná, jeho hodnotenie však vyžaduje kontrolu kreatinínu a draslíka po zmene liečby.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Článok vychádza z abstraktu a z podporných zdrojov; plný text s analýzami podskupín vrátane CHOO nebol k dispozícii.</li>
<li>Zahrnuté štúdie porovnávali liečbu s placebom, aktívnym komparátorom aj bežnou starostlivosťou; bezpečnosť sa hodnotila len v časti z nich.</li>
<li>Predpovedané riziko je modelová veličina; zaradenie do decilu závisí od použitého modelu.</li>
<li>Väčšina štúdií je staršia, s odlišnými liekmi, cieľmi a spôsobmi merania tlaku.</li>
<li>Údaje sa netýkajú pacientov na dialýze ani po transplantácii obličky.</li>
</ul>
<h2>Klinický význam</h2>
<p>Metaanalýza dáva do rúk argument pre rozhovor s pacientom. Relatívny prínos liečby je rovnaký pri nízkom aj vysokom riziku, absolútny prínos rastie s rizikom a nežiaduce účinky sú reálne. U väčšiny pacientov s CHOO, ktorí majú zvýšené kardiovaskulárne riziko, podporuje dôsledné znižovanie tlaku v súlade s odporúčaním KDIGO, so sledovaním funkcie obličiek, draslíka a príznakov hypotenzie.</p>
<h2>Záver</h2>
<p>Zníženie systolického tlaku o 5 mm Hg znižuje riziko závažných kardiovaskulárnych udalostí približne o desatinu naprieč celým spektrom rizika. Pri nízkom riziku je však absolútny zisk malý a nežiaduce udalosti, vrátane renálnych, sú častejšie. Rozhodnutie o liečbe preto má zohľadniť absolútne riziko konkrétneho pacienta, nie iba hodnotu tlaku.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Zeinab Bidel, Milad Nazarzadeh, Borislava Mihaylova, Qianqian Yang, Johan Sundström, Nathalie Conrad, Dexter Canoy, Guyu Zeng, David M Kent, William C Cushman, John Chalmers, Koon K Teo, Carl J Pepine, Barry R Davis, Mark Woodward, Kazem Rahimi, Blood Pressure Lowering Treatment Trialists’ Collaboration. Blood-Pressure-Lowering Treatment across the Cardiovascular Risk Spectrum. N Engl J Med. 2026;395(21):2121-2132. <a href="https://pubmed.ncbi.nlm.nih.gov/43084787/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa2607848" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2607848</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2607848" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Blood Pressure Lowering Treatment Trialists&#x27; Collaboration. Pharmacological blood pressure lowering for primary and secondary prevention of cardiovascular disease across different levels of blood pressure: an individual participant-level data meta-analysis. Lancet. 2021;397(10285):1625-1636. <a href="https://pubmed.ncbi.nlm.nih.gov/33933205/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/S0140-6736(21)00590-0" target="_blank" rel="noopener noreferrer">DOI 10.1016/S0140-6736(21)00590-0</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0140673621005900" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) Blood Pressure Work Group. KDIGO 2021 Clinical Practice Guideline for the Management of Blood Pressure in Chronic Kidney Disease. Kidney Int. 2021;99(3S):S1-S87. <a href="https://pubmed.ncbi.nlm.nih.gov/33637192/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2020.11.003" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2020.11.003</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253820312709" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>SPRINT Research Group, Cora E Lewis, Lawrence J Fine, Srinivasan Beddhu, Alfred K Cheung, William C Cushman, Jeffrey A Cutler, Gregory W Evans, Karen C Johnson, Dalane W Kitzman, Suzanne Oparil, Mahboob Rahman, David M Reboussin, Michael V Rocco, Kaycee M Sink, Joni K Snyder, Paul K Whelton, Jeff D Williamson, Jackson T Wright, Walter T Ambrosius. Final Report of a Trial of Intensive versus Standard Blood-Pressure Control. N Engl J Med. 2021;384(20):1921-1930. <a href="https://pubmed.ncbi.nlm.nih.gov/34010531/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa1901281" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa1901281</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa1901281" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'znizovanie-krvneho-tlaku-kardiovaskularne-riziko-metaanalyza',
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
