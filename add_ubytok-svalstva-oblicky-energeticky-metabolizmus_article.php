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
    'title' => 'Úbytok svalstva pri poruche funkcie obličiek aj pri porovnateľnom príjme energie',
    'slug' => 'ubytok-svalstva-oblicky-energeticky-metabolizmus',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Po strate nefrónov mali myši pri rovnakej metabolickej záťaži menšie svalové vlákna a nižšiu výkonnosť. Čo z experimentu vyplýva pre hodnotenie výživy pri chronickej chorobe obličiek?',
    'content' => <<<'HTML'
<p>Myši vystavené rovnakej kardiometabolickej záťaži prijali v potrave porovnateľné množstvo energie. Kým zvieratá so zachovanými obličkami výrazne pribrali, po redukcii počtu nefrónov bol prírastok hmotnosti malý. Rozdiel sa prejavil aj na sile úchopu, vytrvalosti pri behu, hmotnosti lýtkového svalu a ploche priečneho prierezu svalových vlákien. Pri hodnotení príčin úbytku svalstva sa tak pozornosť presúva od množstva prijatej energie k schopnosti organizmu využiť ju v čase, keď ju potrebuje. [1]</p>
<p>V správe o tejto práci sa objavilo slovné spojenie „napriek dostatočnej výžive“. Vystihuje len časť výsledku. Porovnateľný energetický príjem dvoch skupín zvierat ešte neznamená, že obe pokryli svoje energetické potreby. O primeranosti príjmu bielkovín a energie u pacienta s chronickou chorobou obličiek sa z tohto pokusu nedá rozhodnúť. [1]</p>
<figure><img src="img/ubytok-svalstva-oblicky-energeticky-metabolizmus.webp" alt="Zväzok rovnobežných vlákien kostrového svalu s viditeľným priečnym pruhovaním." width="1600" height="1000" loading="lazy"></figure>
<h2>Prečo samotný pokles funkcie obličiek nestačil na vysvetlenie nálezu</h2>
<p>Mitsuharu Kojima a spolupracovníci porovnali kontrolné zvieratá, myši po subtotálnej nefrektómii, zvieratá vystavené kombinácii diéty s vysokým obsahom tuku a inhibície syntázy oxidu dusnatého a napokon myši, u ktorých sa tá istá záťaž pridala k redukcii obličkového parenchýmu. Takéto usporiadanie umožnilo porovnať dôsledky straty nefrónov pri rôznej metabolickej záťaži a dôsledky záťaže pri rozdielnej funkcii obličiek. [1]</p>
<p>V oboch skupinách po nefrektómii sa koncentrácie močovinového dusíka v krvi a kreatinínu v sére zvýšili v podobnom rozsahu. Napriek tomu bol svalový nález pri kombinovanej záťaži nepriaznivejší. Rozdiel sa teda nedal jednoducho vysvetliť vyššou koncentráciou kreatinínu v jednej skupine. Porovnateľné koncentrácie týchto látok, pravdaže, nevylučujú rozdiely v ďalších funkciách obličiek. Práve jednu z nich sa autori pokúsili bližšie charakterizovať. [1]</p>
<p>V doplňujúcich pokusoch rozdelili aj jednotlivé zložky záťaže. Myši po nefrektómii kŕmené stravou s vysokým obsahom tuku bez súčasnej inhibície syntázy oxidu dusnatého priberali. Pri kombinácii oboch zásahov bol prírastok hmotnosti napriek porovnateľnému príjmu energie menší. Na výsledku teda záležalo aj to, za akých podmienok sa strata nefrónov prejavila. Pri čítaní práce by sa tento rozdiel stratil, keby sme všetky skupiny po nefrektómii zhrnuli pod spoločný názov experimentálna chronická choroba obličiek. [1]</p>
<h2>Čo sa deje medzi jedlami</h2>
<p>Oblička sa podieľa na tvorbe glukózy z necukrových substrátov. Príspevok obličky ku glukoneogenéze nadobúda osobitný význam v čase, keď glukóza neprichádza z potravy. Pre sval, ktorý má pri záťaži zvýšiť výkon, je podstatná tak dostupnosť substrátu, ako aj schopnosť zmeniť spôsob, akým získava energiu. Autori skúmali obe stránky tejto adaptácie. [1]</p>
<p>Po podaní substrátov glukoneogenézy zaznamenali u zvierat s kombinovanou záťažou menší vzostup glykémie. V obličkách a pečeni sa zároveň menila expresia génov súvisiacich s tvorbou glukózy. Tieto dve pozorovania sa navzájom dopĺňajú, ale každé má iné obmedzenie. Glykémia po podaní substrátu je výslednicou tvorby glukózy aj jej odberu tkanivami. Zmeny expresie génov zase vypovedajú o regulácii metabolických dráh, pričom rýchlosť premeny substrátov priamo nevyjadrujú. [1]</p>
<p>V práci chýbalo meranie metabolických tokov pomocou izotopovo značených látok. Nemožno preto vyčísliť, akou mierou sa na slabšej glykemickej odpovedi podieľali obličky, akou pečeň a akou zmeny spotreby glukózy. Pre klinickú interpretáciu je to podstatná hranica. Z experimentu sa nedá odvodiť, že slabosť konkrétneho pacienta medzi jedlami je dôsledkom zníženej glukoneogenézy v obličkách. [1]</p>
<h2>Svalová sila, veľkosť svalu a využitie substrátov</h2>
<p>Pokles sily úchopu sprevádzala kratšia výdrž na bežiacom páse. Autori zároveň zistili menšiu hmotnosť dvojhlavého lýtkového svalu a menšiu plochu svalových vlákien na priečnom reze. Výsledok funkčného testu tak mal morfologický náprotivok. Na druhej strane výkon pri behu závisí aj od funkcie obehového a dýchacieho systému. Kardiometabolická záťaž bola súčasťou experimentu a samotná výdrž na páse by nestačila na posúdenie príčiny slabosti. [1]</p>
<p>Analýza svalového tkaniva poukázala na utlmenie dráh súvisiacich s využitím glukózy. Autori našli aj známky nedostatočnej kompenzácie využitím mastných kyselín a zmeny zodpovedajúce zvýšenému katabolizmu aminokyselín. Vyslovili hypotézu, že sval sa pri obmedzenej dostupnosti jedného zdroja energie nedokáže dostatočne prispôsobiť využitím iného. Meranie príjmu glukózy do svalu ani priamu kvantifikáciu jej využitia po stimulácii inzulínom práca neobsahuje. [1]</p>
<p>Odlišovať treba aj veľkosť jednotlivých experimentálnych súborov. Pri meraní sily úchopu a vytrvalosti bolo v skupine s kombinovanou záťažou a nefrektómiou sedem zvierat, v každej z ostatných skupín osem. Pri niektorých analýzach génovej expresie skúmali štyri až päť zvierat zo skupiny. Prednosť pri výbere dostali zvieratá s hmotnosťou blízkou mediánu skupiny. Takýto výber obmedzuje možnosť posúdiť, či rovnaké zmeny sprevádzali aj najvýraznejšie individuálne odchýlky hmotnosti. [1]</p>
<h2>Čo prinieslo porovnanie s ľudským tkanivom</h2>
<p>V ďalšej časti práce sa podobné poruchy prejavili aj pri kombinácii vyššieho veku zvierat so stratou nefrónov. Autori potom skúmali biopsie obličiek pacientov s nefrosklerózou. V súbore bolo 14 pacientov vo veku najviac 50 rokov a 16 pacientov vo veku aspoň 75 rokov. Hodnotili zastúpenie cytosolovej fosfoenolpyruvátkarboxykinázy (PCK1), enzýmu zapojeného do glukoneogenézy, v tubuloch obličiek. U starších pacientov bola plocha tubulov s pozitívnym farbením menšia. [1]</p>
<p>V biopsii sa zachytil jeden článok predpokladaného mechanizmu. Prierezové porovnanie vekových skupín neukazuje, ako sa expresia enzýmu menila u toho istého človeka. Nevieme z neho ani to, či pacienti s menšou plochou pozitívneho farbenia stratili viac svalstva. Medzi histologickým nálezom a zníženou výkonnosťou konkrétneho pacienta zostáva niekoľko krokov, ktoré sa v ľudskej časti štúdie nemerali. [1]</p>
<h2>Prečo mali myši s väčším svalom nižšiu hmotnosť</h2>
<p>V samostatnom pokuse autori porovnali stravu založenú na sacharóze so stravou obsahujúcou kukuričný škrob. Predpokladali, že postupné uvoľňovanie glukózy po jedle by mohlo zmierniť nepriaznivé dôsledky prestávok v príjme potravy. Myši kŕmené škrobom vydržali dlhšie bežať, mali väčšiu hmotnosť lýtkového svalu, väčšiu plochu svalových vlákien a vyššiu koncentráciu albumínu v sére. Na konci pokusu však vážili menej ako zvieratá v skupine so sacharózou. Mali aj menej podkožného a epididymálneho tuku. [1]</p>
<p>Keby sme hodnotili iba telesnú hmotnosť, priaznivú zmenu svalstva by sme prehliadli. Keby sme sa obmedzili na koncentráciu albumínu, nevedeli by sme, či sa zmenila sila alebo výkonnosť. Pri prenose výsledkov do klinickej praxe je užitočné zachovať práve toto rozlíšenie. Konkrétne zloženie diéty sa u pacientov s chronickou chorobou obličiek v tejto práci neskúšalo. [1]</p>
<h2>Čo vieme z intervenčných štúdií u pacientov</h2>
<p>Klinické otázky sa dajú formulovať presnejšie, ak vopred určíme, či očakávame zmenu telesného zloženia alebo zlepšenie výkonu. Metaanalýza 37 randomizovaných štúdií s 1 248 účastníkmi s chronickou chorobou obličiek pred začatím dialyzačnej liečby porovnávala pohybový tréning s bežnou starostlivosťou. V šesťminútovom teste chôdze bol priemerný rozdiel v prospech tréningu 58,83 m s 95 % intervalom spoľahlivosti od 35,26 do 82,41 m. Výsledok sa týka prejdenej vzdialenosti. O podiele obličkovej glukoneogenézy na dosiahnutom zlepšení nehovorí. [2]</p>
<p>Pri hemodialýze skúmala ďalšia skupina autorov spoločný účinok nutričnej intervencie a cvičenia. Do prehľadu zaradili osem skúšaní s 231 pacientmi, do kvantitatívnej analýzy sedem. Pri kombinovanej intervencii bol priemerný rozdiel v prejdenej vzdialenosti 45,17 m s 95 % intervalom spoľahlivosti od 12,60 do 77,75 m. Presvedčivý rozdiel v beztukovej telesnej hmote ani v kvalite života sa nezistil. Istotu dôkazov autori hodnotili pri všetkých výsledkoch ako veľmi nízku. [3]</p>
<p>Oba odhady pochádzajú z rôznych populácií a z odlišných porovnaní. Ich vzájomným odčítaním by sme nezistili, či dialýza oslabuje odpoveď na tréning. V druhom prehľade sa navyše napriek širším vstupným kritériám ocitli iba pacienti liečení hemodialýzou. O účinku kombinovanej intervencie pri peritoneálnej dialýze tak neposkytol priamy dôkaz. [2, 3]</p>
<p>Pri sledovaní pacienta, ktorý pri zdanlivo primeranom príjme potravy slabne, má preto zmysel zaznamenať oddelene príjem potravy, vývoj telesného zloženia a zmenu funkčnej zdatnosti. Na každú z týchto otázok môžeme dostať inú odpoveď. Pokus s kukuričným škrobom otvára ďalšiu výskumnú otázku, či priebeh dostupnosti energie medzi jedlami ovplyvňuje svalovú výkonnosť aj u človeka s poruchou funkcie obličiek. Predpokladaný mechanizmus aj klinický prínos takejto úpravy stravy bude treba u ľudí ešte preukázať. [1, 2, 3]</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><small><em>Mitsuharu Kojima, Yuka Sato, Akiyoshi Hirayama, Akihiro Ryuge, Takahiro Imaizumi, Kayaho Maeda, Noritoshi Kato, Yohei Kozaki, Masahiro Sugimura, Yuhei Noda, Katsuaki Shibata, Chikao Onogi, Kota Tanabe, Mikito Takefuji, Kenya Terabe, Kazuhiro Furuhashi, Tomoki Kosugi, Naotake Tsuboi, Kenji Kadomatsu, Shoichi Maruyama. Kidney dysfunction under cardiometabolic stress promotes calorie-intake-independent wasting and frailty-like muscle phenotypes. iScience. 2026;29(11):118058. <a href="https://doi.org/10.1016/j.isci.2026.118058" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.isci.2026.118058</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42997779/" target="_blank" rel="noopener noreferrer">PubMed 42997779</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2589004226034413" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Annette Traise, Gudrun Dieberg, Melissa Jane Pearson, Neil Andrew Smart. The effect of exercise training in people with pre-dialysis chronic kidney disease: a systematic review with meta-analysis. J Nephrol. 2024;37(8):2063-2098. <a href="https://doi.org/10.1007/s40620-024-02081-9" target="_blank" rel="noopener noreferrer">DOI 10.1007/s40620-024-02081-9</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39417982/" target="_blank" rel="noopener noreferrer">PubMed 39417982</a> · <a href="https://academic.oup.com/joneph/article/37/8/2063/8306364" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Chiharu Uno, Shinta Nishioka, Yohei Tsuchida, Hideyuki Kabasawa, Etsuko Doi, Tadashi Sofue, Naohiko Fujii, Masakazu Saitoh, Ichiei Narita, Kunihiro Yamagata, Junichi Hoshino, Michihiro Hosojima. Combination effect of nutrition and exercise intervention in patients with maintenance dialysis: A systematic review and meta-analysis. Clin Nutr ESPEN. 2026;74:103389. <a href="https://doi.org/10.1016/j.clnesp.2026.103389" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.clnesp.2026.103389</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42285222/" target="_blank" rel="noopener noreferrer">PubMed 42285222</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2405457726004869" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_ubytok-svalstva-oblicky-energeticky-metabolizmus_article',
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
