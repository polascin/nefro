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
    'title' => 'Imunosupresia po transplantácii obličky podľa európskeho konsenzu ESOT',
    'slug' => 'esot-imunosupresia-po-transplantacii-oblicky',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Európsky konsenzus rozlišuje zníženie intenzity imunosupresie, vysadenie jednej zložky liečby a postup pri zlyhávaní štepu. Pri každej z týchto situácií sa mení aj pomer očakávaného prínosu a rizika.',
    'content' => <<<'HTML'
<p>Keď príjemcovi transplantovanej obličky postupne klesá glomerulová filtrácia, môže sa v dokumentácii objaviť krátka požiadavka na redukciu imunosupresie. Kým nie je jasné, prečo sa funkcia štepu zhoršila, zostáva otvorené aj to, ktorú zložku liečby by bolo vhodné zmeniť. Pri podozrení na toxicitu takrolimu, pri prebiehajúcej rejekcii a pri návrate na dialýzu sa za rovnakými slovami skrývajú odlišné rozhodnutia.</p>
<p>Odborný konsenzus Európskej spoločnosti pre transplantáciu orgánov (ESOT) vyšiel v časopise Transplant International 23. decembra 2026. Venuje sa indukčnej liečbe, udržiavacej imunosupresii, možnostiam zníženia jej intenzity a riešeniu komplikácií. Autori hodnotili silu odporúčaní oddelene od istoty dôkazov. Rozdiel medzi nimi má osobitný význam v častiach, v ktorých sa rozhoduje o vysadení liečby alebo o prechode na iný režim. [1]</p>
<figure><img src="img/esot-imunosupresia-po-transplantacii-oblicky.webp" width="1600" height="1000" alt="Otvorený dávkovač liekov s kapsulou vedľa pohára vody." loading="lazy"></figure>
<h2>Indukcia závisí aj od toho, čo bude nasledovať</h2>
<p>Pri nízkom imunologickom riziku autori pripúšťajú, že pri súčasnej trojkombinácii udržiavacej liečby založenej na takrolime môžu byť výsledky bez indukcie porovnateľné s výsledkami pri indukcii antagonistom receptora pre interleukín 2. Ide o podmienené odporúčanie s nízkou istotou dôkazov. V tej istej časti uvádzajú dôvod, pre ktorý sa aj u takéhoto príjemcu môže zvoliť indukcia. Môže pomôcť znížiť expozíciu takrolimu v úvode alebo uľahčiť skoré vysadenie kortikosteroidov. [1]</p>
<p>Ak sa teda pri posudzovaní výsledkov pracoviska zaujímame o podiel príjemcov bez indukcie, potrebujeme poznať aj plán udržiavacej liečby. Zistenie o porovnateľných výsledkoch pri určitej trojkombinácii sa nedá bez ďalších dôkazov preniesť na súčasné vynechanie indukcie a skoré zníženie intenzity viacerých zložiek liečby.</p>
<p>Pri vysokom imunologickom riziku je formulácia oveľa rozhodnejšia. Na zníženie rizika akútnej rejekcie ESOT uprednostňuje antitymocytový globulín pred antagonistom receptora pre interleukín 2 alebo postupom bez indukcie. Odporúčanie je silné a istota dôkazov vysoká. Samotná snaha predísť oneskorenému nástupu funkcie štepu však podľa autorov nie je dostatočným dôvodom na uprednostnenie antitymocytového globulínu. [1]</p>
<h2>Pri hodnotení kombinácie treba pomenovať všetky jej zložky</h2>
<p>Pri udržiavacej liečbe založenej na takrolime konsenzus pripúšťa od prvého dňa po transplantácii mykofenolát aj inhibítor kinázy označovanej ako cieľ rapamycínu v bunkách cicavcov (mTOR). Porovnateľnosť sa vzťahuje na prevenciu akútnej rejekcie a straty štepu v hodnotených režimoch. Pri cyklosporíne autori formulujú osobitné podmienené odporúčanie v prospech mykofenolátu oproti everolimu. [1]</p>
<p>Rozdiel medzi náhradou jednej zložky a zmenou celej kombinácie dobre ilustruje staršia štúdia ELITE-Symphony. V nej 1 645 príjemcov náhodne pridelili k štyrom režimom. V jednom sa podával cyklosporín v štandardnej dávke spolu s mykofenolátom mofetilom a kortikosteroidmi. Ďalšie tri zahŕňali indukciu daklizumabom, mykofenolát mofetil, kortikosteroidy a nízku dávku cyklosporínu, takrolimu alebo sirolimu. [3]</p>
<p>Biopsiou potvrdenú akútnu rejekciu zaznamenali u 12,3 % pacientov pri nízkej dávke takrolimu, u 25,8 % pri štandardnej dávke cyklosporínu, u 24,0 % pri nízkej dávke cyklosporínu a u 37,2 % pri nízkej dávke sirolimu. Primárnym ukazovateľom bol odhad funkcie obličky po dvanástich mesiacoch, rejekcia patrila k sekundárnym ukazovateľom. [3]</p>
<p>V sirolimovej skupine tejto štúdie chýbal takrolimus. V súčasnej otázke ESOT sa takrolimus ponecháva a uvažuje sa, čo sa k nemu pridá. Ak z oboch prác vyberieme iba názov liekovej skupiny, zdanlivo sa rozchádzajú. Pri porovnaní celých režimov je zrejmé, že riešili rozdielne klinické otázky. [1, 3]</p>
<h2>Kedy sa uvažuje o prechode na belatacept</h2>
<p>U príjemcov so sérologickým dôkazom prekonanej infekcie vírusom Epsteina a Barrovej sa konsenzus vyslovuje proti začatiu liečby belataceptom hneď po transplantácii v konkrétnej kombinácii s indukciou baziliximabom, mykofenolátom mofetilom a kortikosteroidmi. Dôvodom je vyšší výskyt akútnej rejekcie. Táto formulácia sa týka úvodnej liečby. [1]</p>
<p>Pri preukázanej toxicite inhibítora kalcineurínu u séropozitívneho príjemcu autori naopak podmienene navrhujú zvážiť neskorší prechod na belatacept. Pri plánovanej zmene odporúčajú odstup aspoň šesť mesiacov od transplantácie. Osobitne upozorňujú, že v štúdiách BENEFIT a BENEFIT-EXT bol porovnávacím liekom cyklosporín. Veľkosť pozorovaného rozdielu vo funkcii štepu preto nemožno automaticky očakávať pri prechode z takrolimu. [1]</p>
<p>Pre prax je podstatné slovo „preukázanej“. Pokles filtrácie pri užívaní inhibítora kalcineurínu ešte sám osebe neurčuje príčinu poškodenia štepu. Ak by za zhoršením bola aktívna rejekcia, mechanické zníženie imunosupresie by smerovalo proti zamýšľanému cieľu. Konsenzus pri zlyhávaní štepu kladie na prvé miesto objasnenie príčiny dysfunkcie. [1]</p>
<h2>U koho možno liečbu zjednodušiť</h2>
<p>Za neskoré vysadenie kortikosteroidov považuje dokument v príslušnej otázke vysadenie najmenej tri mesiace po transplantácii. U príjemcov s nízkym imunologickým rizikom na takrolime navrhuje individuálne rozhodnutie. Očakávaný metabolický prínos môže sprevádzať mierne zvýšenie výskytu akútnej bunkovej rejekcie. V hodnotených prácach sa rozdiel v prežívaní štepu nepreukázal. Istota dôkazov pre odporúčanie je nízka. [1]</p>
<p>Vysadenie takrolimu je samostatná otázka. V skúšaní Clinical Trials in Organ Transplantation 09 zaradili nesenzibilizovaných príjemcov prvej obličky od žijúceho darcu. Po šiestich mesiacoch mohli byť randomizovaní iba pacienti bez novovzniknutých protilátok špecifických pre darcu, bez akútnej rejekcie a bez známok zápalu v protokolárnej biopsii. Takto vybraní príjemcovia buď pokračovali v liečbe takrolimom, alebo ho postupne vysadili. [2]</p>
<p>Štúdiu predčasne ukončili. V skupine s vysadzovaním takrolimu zaznamenali akútnu rejekciu u 4 zo 14 a novovzniknuté protilátky proti darcovi u 5 zo 14 príjemcov. Tieto počty nemožno sčítať, pretože u pacienta mohli nastať obe udalosti. Ani veľmi priaznivý imunologický a bioptický nález v čase rozhodovania teda v tomto režime neposkytol dostatočnú záruku bezpečného vysadenia takrolimu. [2]</p>
<h2>Čo vlastne znamená priaznivý protokolárny nález</h2>
<p>V skúšaní s vysadzovaním takrolimu sa pôvodne plánovalo porovnať zmenu skóre intersticiálnej fibrózy a tubulárnej atrofie od implantácie do protokolárnej biopsie po 24 mesiacoch. Predčasné ukončenie pre rejekcie a vznik protilátok zmenilo možnosti hodnotenia takto položeného cieľa. Najpresvedčivejšia klinická informácia sa objavila podstatne skôr, ako malo dôjsť k plánovanému histologickému porovnaniu. [2]</p>
<p>Biopsia bez zápalu a neprítomnosť protilátok dokumentovali stav počas účinnej liečby. Nebolo z nich možné vyčítať, do akej miery tento priaznivý stav závisel práve od lieku, ktorý sa mal vysadiť. Táto okolnosť je podstatná pri každej úvahe o redukcii imunosupresie pre dlhodobo stabilnú funkciu štepu. Stabilita môže byť výsledkom doterajšieho režimu.</p>
<p>Na druhej strane by bolo neprimerané preniesť výsledok úplného vysadenia takrolimu na každú opatrnú úpravu jeho expozície. Aj z tohto dôvodu má význam v správe odlíšiť zníženie dávky, náhradu iným liekom a úplné vysadenie bez náhrady. Každý z týchto krokov mení ochranu štepu a riziko toxicity iným spôsobom.</p>
<h2>Zlyhávajúci štep a stav po strate jeho funkcie</h2>
<p>Pri zlyhávajúcom štepe s pretrvávajúcou funkciou odporúča ESOT pokračovať v udržiavacej imunosupresii. Súčasťou plánu má byť liečba komplikácií chronickej choroby obličiek aj včasná príprava na prípadnú ďalšiu transplantáciu. U vybraných pacientov bez známok prebiehajúcej rejekcie možno zvážiť režim bez inhibítora kalcineurínu, pričom treba počítať s vyšším rizikom rejekcie. [1]</p>
<p>Po zlyhaní štepu sa rozhodovanie mení. Podstatná je pravdepodobnosť ďalšej transplantácie aj predpokladaný čas do jej uskutočnenia. U kandidáta na skorú retransplantáciu môže mať význam obmedzenie ďalšej senzibilizácie proti ľudským leukocytovým antigénom. Ak sa ďalšia transplantácia neplánuje, do popredia sa dostávajú riziká pokračujúcej imunosupresie vrátane infekcií a nádorových ochorení. Pre túto situáciu dokument navrhuje individuálny postup. [1]</p>
<p>Pri odovzdávaní pacienta do starostlivosti dialyzačného strediska by preto v správe nemal chýbať dôvod, pre ktorý jednotlivé lieky ponechávame, ani okolnosti, za ktorých rozhodnutie znovu posúdime. Inak sa môže z dočasného riešenia pri očakávanej skorej retransplantácii stať dlhodobá liečba, hoci sa pôvodný predpoklad medzitým zmenil.</p>
<h2>Literatúra a ďalšie zdroje</h2>
<ol>
<li><small><em>David Cucchiari, Louise Benning, Stefan Philip Berger, Klemens Budde, Caroline Dudreuilh, Andreas Kousios, Luuk Hilbrands, Rainer Oberbauer, Fernanda Ortiz, Julio Pascual, Elvana Rista, Olivier Thaunat, Rachel Thomas, Claire Tinel, Maarten Naesens. The European Society for Organ Transplantation (ESOT) expert consensus recommendations on immunosuppression management after kidney transplantation. Transplant International. 2026, 39, 17344. <a href="https://doi.org/10.3389/ti.2026.17344" target="_blank" rel="noopener noreferrer">DOI 10.3389/ti.2026.17344</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43255991/" target="_blank" rel="noopener noreferrer">PubMed 43255991</a> · <a href="https://www.frontierspartnerships.org/journals/transplant-international/articles/10.3389/ti.2026.17344/full" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Donald E Hricik, Richard N Formica, Peter Nickerson, David Rush, Robert L Fairchild, Emilio D Poggio, Ian W Gibson, Chris Wiebe, Kathryn Tinckam, Suphamai Bunnapradist, Milagros Samaniego-Picota, Daniel C Brennan, Bernd Schröppel, Osama Gaber, Brian Armstrong, David Ikle, Helena Diop, Nancy D Bridges, Peter S Heeger, Clinical Trials in Organ Transplantation-09 Consortium. Adverse Outcomes of Tacrolimus Withdrawal in Immune-Quiescent Kidney Transplant Recipients. Journal of the American Society of Nephrology. 2015, 26 (12), 3114 až 3122. <a href="https://doi.org/10.1681/ASN.2014121234" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.2014121234</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/25925687/" target="_blank" rel="noopener noreferrer">PubMed 25925687</a> · <a href="https://www.ovid.com/00001751-201512000-00026" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Henrik Ekberg, Helio Tedesco-Silva, Alper Demirbas, Stefan Vítko, Björn Nashan, Alp Gürkan, Raimund Margreiter, Christian Hugo, Josep M Grinyó, Ulrich Frei, Yves Vanrenterghem, Pierre Daloze, Philip F Halloran, ELITE-Symphony Study. Reduced exposure to calcineurin inhibitors in renal transplantation. The New England Journal of Medicine. 2007, 357 (25), 2562 až 2575. <a href="https://doi.org/10.1056/NEJMoa067411" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa067411</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/18094377/" target="_blank" rel="noopener noreferrer">PubMed 18094377</a> · <a href="https://www.nejm.org/doi/abs/10.1056/NEJMoa067411" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$suppressNewsletter = true;
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'suppress_newsletter' => $suppressNewsletter,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_esot-imunosupresia-po-transplantacii-oblicky_article',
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
