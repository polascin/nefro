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
    'title' => 'Zmeny telesného zloženia pri liečbe obezity semaglutidom alebo tirzepatidom u pacientov na peritoneálnej dialýze',
    'slug' => 'peritonealna-dialyza-obezita-inkretiny-zlozenie-tela',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'U desiatich pacientov na peritoneálnej dialýze liečených pre obezitu sa znížila najmä tuková hmota. Zo zachovaného indexu beztukovej hmoty končatín sa však nedá usudzovať na zachovanie svalovej sily.',
    'content' => <<<'HTML'
<p>Pri príprave obézneho pacienta na transplantáciu obličky býva pokles hmotnosti vítaný. Na peritoneálnej dialýze má údaj na váhe ešte niekoľko ďalších významov. Zmení sa pri úprave prevodnenia, po vypustení dialyzačného roztoku, pri strate tuku aj pri zhoršovaní výživy. Každá z týchto zmien môže viesť k rovnakému poklesu indexu telesnej hmotnosti a k celkom odlišnému záveru pri vizite.</p>
<p>Marta Di Giovanni a Andrew Davenport sledovali, čo sa pri liečbe obezity dialo so zložením tela pacientov na peritoneálnej dialýze. V malej retrospektívnej štúdii ubúdala najmä tuková hmota a odhad množstva beztukovej hmoty končatín v prepočte na výšku sa u liečených pacientov zachoval. Dôvodom na začatie liečby bola snaha uľahčiť prístup k transplantácii. Z publikovaného abstraktu sa nedozvieme, koľkým pacientom sa napokon podarilo dostať na čakaciu listinu. [1]</p>
<figure><img src="img/peritonealna-dialyza-obezita-inkretiny-zlozenie-tela.webp" width="1600" height="1000" alt="Váha s elektródami na odhad zloženia tela v miestnosti na domácu dialýzu." loading="lazy"></figure>
<h2>Za spoločným označením sa skrývajú dva lieky</h2>
<p>Liečbu začalo desať pacientov. Deviati dostávali semaglutid a jeden tirzepatid. Autori ich porovnávali s 24 ďalšími pacientmi s obezitou liečenými peritoneálnou dialýzou. Počas sledovania v trvaní 9 až 12 mesiacov používali na odhad zloženia tela viacfrekvenčnú bioimpedanciu. [1]</p>
<p>Semaglutid je agonista receptora pre glukagónu podobný peptid 1 (GLP-1). Tirzepatid pôsobí aj na receptor pre inzulínotropný polypeptid závislý od glukózy. Hoci názov publikácie zaraďuje liečených pod spoločné označenie agonistov receptora GLP-1, výsledky pochádzajú prevažne od pacientov užívajúcich semaglutid. Jedno pozorovanie pri tirzepatide neposkytuje podklad na porovnanie oboch liekov. [1, 4]</p>
<p>V klinickej interpretácii je dôležitý aj dôvod výberu pacientov. Človek, ktorý sa aktívne pripravuje na transplantáciu, sa môže líšiť od ostatných dialyzovaných pacientov pohybovou aktivitou, komorbiditami, dostupnosťou nutričného poradenstva aj motiváciou. V retrospektívnom súbore nevieme odlíšiť účinok farmakoterapie od celého programu prípravy na transplantáciu.</p>
<h2>Rozdiel medzi zmenou u liečených a porovnaním s kontrolami</h2>
<p>Index telesnej hmotnosti (BMI) klesol v liečenej skupine o 3,8 kg/m², teda o 11,6 % (p = 0,016). V kontrolnej skupine sa štatisticky významná zmena nepreukázala (p = 0,49). Priame porovnanie zmien medzi skupinami prinieslo hodnotu p = 0,011. Práve tento posledný test sa týka rozdielu vo vývoji BMI medzi skupinami. [1]</p>
<p>Tukovej hmoty ubudlo viac v liečenej skupine. Upravený rozdiel v zmene tukovej hmoty medzi liečenými a kontrolami bol −11,8 kg s 95 % intervalom spoľahlivosti od −20,3 do −3,4 kg. Nejde o priemerný počet kilogramov tuku, ktorý stratil každý liečený pacient. Široký interval ukazuje, s akou neistotou je spojený už samotný odhad veľkosti rozdielu. [1]</p>
<p>Index beztukovej hmoty končatín sa v liečenej skupine podľa autorov zachoval. V kontrolnej skupine klesol o 0,8 kg/m² (p = 0,001). V abstrakte chýba interval spoľahlivosti rozdielu medzi skupinami pre tento ukazovateľ. Z údajov preto nevieme spoľahlivo vylúčiť menší úbytok beztukovej hmoty u časti liečených pacientov. [1]</p>
<h2>Čo vie zachytiť bioimpedancia</h2>
<p>Pri bioimpedancii sa z elektrických vlastností tkanív odhaduje rozloženie telesnej vody a pomocou modelu aj jednotlivé zložky telesnej hmotnosti. U pacienta na peritoneálnej dialýze je pri porovnávaní dvoch meraní podstatné, či sa uskutočnili pri rovnakej náplni brušnej dutiny a v podobnom stave hydratácie. [2]</p>
<p>V samostatnej práci u 25 pacientov na peritoneálnej dialýze porovnali výsledky bioimpedančnej spektroskopie pri napustenej a prázdnej brušnej dutine. Vzťah k sledovaným echokardiografickým ukazovateľom sa ukázal pri meraní po vypustení roztoku. Práca hodnotila prevodnenie. Nedá sa z nej odvodiť veľkosť chyby pri výpočte tukovej hmoty v súbore Di Giovanni a Davenporta. Ukazuje však, prečo má mať záznam o podmienkach merania miesto vedľa výsledku. [2]</p>
<p>Ďalšou otázkou je funkcia svalov. Index beztukovej hmoty končatín nenahrádza vyšetrenie svalovej sily ani hodnotenie telesnej výkonnosti. Pri posúdení pripravenosti na transplantáciu je popri hmotnosti dôležité aj to, či pacient zvláda obvyklú záťaž, či sa mu nezhoršila chuť do jedla a ako sa zmenil príjem bielkovín. Abstrakt neposkytuje výsledky funkčných skúšok, ktoré by umožňovali hovoriť o prevencii sarkopénie. [1]</p>
<h2>Reziduálna funkcia obličiek</h2>
<p>U liečených zostal stabilný týždenný renálny Kt/V pre močovinu, teda súčin reziduálneho klírensu močoviny a času vztiahnutý na distribučný objem močoviny. V kontrolnej skupine sa zhoršil. Podobný rozdiel vo vývoji opisujú autori pri beta-2-mikroglobulíne. [1]</p>
<p>Práve pri výraznej zmene hmotnosti je užitočné vrátiť sa k jednotlivým zložkám pomeru Kt/V. Ak sa mení odhad distribučného objemu, môže sa zmeniť aj výsledný pomer pri rovnakom klírense. Na posúdenie vývoja reziduálnej funkcie by pomohli opakované údaje o objeme moču, absolútnych klírensoch a spôsobe výpočtu distribučného objemu. Zo stabilného pomeru v malej liečenej skupine nemožno vyvodiť ochranný účinok na reziduálnu funkciu obličiek.</p>
<h2>Zmeny sprievodnej liečby</h2>
<p>Priemerný počet antihypertenzív v liečenej skupine klesol o 1,2 lieku na pacienta. Pri porovnaní začiatku a konca sledovania v tejto skupine autori uvádzajú p = 0,25. Pri porovnaní zmien medzi skupinami uvádzajú p = 0,035. Tieto výsledky sa nevylučujú. Rozdiel medzi dvoma vývojovými trendmi môže byť presvedčivejší než zmena posudzovaná iba v jednej malej skupine. [1]</p>
<p>Na posúdenie príčiny by sme potrebovali vedieť, ktoré lieky sa vysadili, ako sa vyvíjal tlak krvi a či sa súčasne upravila hydratácia alebo ultrafiltrácia. Zníženie počtu liekov môže byť pri dobre kontrolovanom tlaku priaznivé. Z počtu predpisov samotného však nevyčítame, či sa dávky ostatných liekov nezvýšili alebo či dôvodom na zmenu nebola hypotenzia.</p>
<p>V odporúčaniach pracovnej skupiny DESCARTES sa pri posudzovaní kandidáta s obezitou navrhuje popri BMI zmerať aj obvod pása alebo pomer obvodu pása k obvodu bokov. Odporúčanie má stupeň 2C. Odlišné antropometrické údaje a bioimpedancia majú pri opakovanom hodnotení spoločnú podmienku. Meranie musí prebiehať porovnateľne, čo sa pri peritoneálnej dialýze týka aj náplne brušnej dutiny. [2, 3]</p>
<h2>Znášanlivosť a cieľ prípravy na transplantáciu</h2>
<p>Nikto z desiatich liečených podľa abstraktu neprerušil liečbu pre nežiaduce účinky a autori nezaznamenali zápchu. Výpoveď o znášanlivosti zostáva obmedzená veľkosťou súboru a retrospektívnym zberom údajov. Chýbajú aj podrobnosti o dávkach a o tom, ako sa menila výživa a predpis peritoneálnej dialýzy počas sledovania. [1]</p>
<p>Európske odporúčania pracovnej skupiny DESCARTES pri Európskej renálnej asociácii venované obezite u kandidátov na transplantáciu riešia širšiu otázku vzťahu telesnej stavby, operačného rizika a prínosu transplantácie. Samotný pokles BMI v pilotnej práci nemôže zodpovedať otázku, či sa znížil počet komplikácií po operácii alebo skrátilo čakanie na orgán. [3]</p>
<p>Najcennejším výsledkom tejto práce je pokus rozlíšiť, na úkor ktorej zložky tela sa pacientovi podarilo schudnúť. V prospektívnej štúdii by malo zmysel spojiť porovnateľné merania zloženia tela s vyšetrením sily, nutričného stavu a so skutočným zaradením na čakaciu listinu. Až vtedy sa bude dať posúdiť, či zmena na váhe splnila účel, pre ktorý sa liečba začala.</p>
<h2>Literatúra a ďalšie zdroje</h2>
<ol>
<li><small><em>Marta Di Giovanni, Andrew Davenport. Glucagon-like peptide-1 receptor agonists in obese peritoneal dialysis patients: A retrospective observational pilot study. Peritoneal Dialysis International. 2026, publikované online. <a href="https://doi.org/10.1177/08968608261517547" target="_blank" rel="noopener noreferrer">DOI 10.1177/08968608261517547</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43244856/" target="_blank" rel="noopener noreferrer">PubMed 43244856</a> · <a href="https://journals.sagepub.com/doi/10.1177/08968608261517547" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Savas Sipahi, Ender Hur, Saadet Demirtas, Ibrahim Kocayigit, Devrim Bozkurt, Ali Tamer, Huseyin Gunduz, Soner Duman. Body composition monitor measurement technique for the detection of volume status in peritoneal dialysis patients: the effect of abdominal fullness. International Urology and Nephrology. 2011, 43 (4), 1195 až 1199. <a href="https://doi.org/10.1007/s11255-011-9977-y" target="_blank" rel="noopener noreferrer">DOI 10.1007/s11255-011-9977-y</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/21541804/" target="_blank" rel="noopener noreferrer">PubMed 21541804</a> · <a href="https://link.springer.com/10.1007/s11255-011-9977-y" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Gabriel C Oniscu, Daniel Abramowicz, Davide Bolignano, Ilaria Gandolfini, Rachel Hellemans, Umberto Maggiore, Ionut Nistor, Stephen O'Neill, Mehmet Sukru Sever, Muguet Koobasi, Evi V Nagler. Management of obesity in kidney transplant candidates and recipients: A clinical practice guideline by the DESCARTES Working Group of ERA. Nephrology Dialysis Transplantation. 2021, 37 (Suppl 1), i1 až i15. <a href="https://doi.org/10.1093/ndt/gfab310" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfab310</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34788854/" target="_blank" rel="noopener noreferrer">PubMed 34788854</a> · <a href="https://academic.oup.com/ndt/article/37/Supplement_1/i1/6426119" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Európska agentúra pre lieky. Mounjaro, tirzepatid. Súhrn charakteristických vlastností lieku, časť 5.1. <a href="https://www.ema.europa.eu/sk/documents/product-information/mounjaro-epar-product-information_sk.pdf" target="_blank" rel="noopener noreferrer">Slovenské znenie (PDF)</a></em></small></li>
</ol>
HTML,
]];

$suppressNewsletter = true;
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'suppress_newsletter' => $suppressNewsletter,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_peritonealna-dialyza-obezita-inkretiny-zlozenie-tela_article',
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
