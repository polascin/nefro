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
    'title' => 'Finerenón pri idiopatickej membránovej nefropatii: observačná štúdia z praxe',
    'slug' => 'finerenon-idiopaticka-membranozna-nefropatia',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'U 79 pacientov s idiopatickou membránovou nefropatiou klesla po pridaní finerenónu k blokáde RAS proteinúria o 58,5 % bez závažnej hyperkaliémie. Štúdia nemala kontrolnú skupinu.',
    'content' => <<<'HTML'
<p>Multicentrická observačná štúdia z reálnej praxe sledovala 79 pacientov s idiopatickou membránovou nefropatiou, ktorým k inhibítoru angiotenzín konvertujúceho enzýmu (ACEi) alebo blokátoru receptorov pre angiotenzín II (ARB) pridali finerenón. Po šiestich mesiacoch klesla proteinúria v priemere o 58,5 % a sérový draslík neprekročil 5,5 mmol/l u žiadneho pacienta. Štúdia nemala kontrolnú skupinu a polovica pacientov dostávala zároveň imunosupresiu, takže pokles proteinúrie nemožno pripísať samotnému finerenónu. [1]</p>
<figure><img src="img/finerenon-idiopaticka-membranozna-nefropatia.jpg" width="1600" height="1000" loading="lazy" alt="Odmerný valec so spenenou močou v laboratóriu."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Prečo finerenón pri membránovej nefropatii</h2>
<p>Liečba idiopatickej membránovej nefropatie (IMN) stojí na dvoch pilieroch: na podpornej liečbe, ktorej jadrom je blokáda renín-angiotenzínového systému (RAS), a na imunosupresii podľa rizika progresie. Odporúčanie KDIGO 2021 pre glomerulové choroby rozlišuje pacientov s nízkym rizikom, u ktorých stačí podporná liečba, od pacientov so stredným a vysokým rizikom, ktorí potrebujú imunosupresiu. [2] Pri pretrvávajúcej proteinúrii hľadajú klinici ďalšie podporné prostriedky.</p>
<p>Finerenón, nesteroidný selektívny antagonista mineralokortikoidových receptorov, znížil v súhrnnej analýze FIDELITY u 13 026 pacientov s diabetom 2. typu a chronickou chorobou obličiek (CKD) výskyt kompozitného obličkového ukazovateľa z 7,1 % na 5,5 % (pomer rizík 0,77; 95 % interval spoľahlivosti od 0,67 do 0,88). Trvalé ukončenie liečby pre hyperkaliémiu bolo pri finerenóne častejšie (1,7 % oproti 0,6 %). [3] Pri glomerulových chorobách bez diabetu však randomizované údaje o tvrdých ukazovateľoch chýbajú.</p>
<h2>Metodika</h2>
<p>Ide o multicentrickú observačnú štúdiu s prospektívnou aj retrospektívnou zložkou. Zaradení boli pacienti s IMN a proteinúriou aspoň 1 g za 24 hodín, ktorí dostávali finerenón. Primárnym ukazovateľom bola percentuálna zmena proteinúrie po šiestich mesiacoch. Sekundárne ukazovatele zahŕňali pokles proteinúrie podľa vrstiev, zmenu odhadovanej glomerulovej filtrácie (eGFR), sérového albumínu a celkového cholesterolu. Bezpečnosť sa sústredila na sérový draslík. Údaje sa analyzovali najmä lineárnymi zmiešanými modelmi. [1]</p>
<h2>Výsledky</h2>
<p>Zo 112 pacientov liečených finerenónom analyzovali 79. Všetci dostávali maximálne tolerované dávky ACEi alebo ARB a 53,2 % (42 zo 79) súčasne imunosupresívnu liečbu. Medián proteinúrie na začiatku bol 3212,5 mg za 24 hodín (interkvartilové rozpätie od 1977,0 do 7113,6). [1]</p>
<div class="table-responsive" role="region" aria-label="Zmeny po šiestich mesiacoch liečby finerenónom pri membránovej nefropatii" tabindex="0">
<table>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">Zmena po 6 mesiacoch</th></tr></thead>
<tbody>
<tr><th scope="row">Proteinúria, geometrický priemer</th><td>−58,5 % (95 % CI od −67,7 do −46,6)</td></tr>
<tr><th scope="row">Proteinúria pri súčasnej imunosupresii</th><td>−67,1 %</td></tr>
<tr><th scope="row">Proteinúria len pri podpornej liečbe</th><td>−45,3 %</td></tr>
<tr><th scope="row">eGFR</th><td>−1,3 ml/min/1,73 m² (p = 0,226)</td></tr>
<tr><th scope="row">Sérový albumín</th><td>+4,6 g/l</td></tr>
<tr><th scope="row">Celkový cholesterol</th><td>−0,8 mmol/l</td></tr>
<tr><th scope="row">Draslík nad 5,0 mmol/l</th><td>5,1 % (4 zo 79), nikto nad 5,5 mmol/l</td></tr>
</tbody>
</table>
</div>
<p>Rozdiel medzi pacientmi s imunosupresiou a bez nej bol štatisticky významný (p = 0,023). Odhadovaná glomerulová filtrácia najprv klesla a potom sa stabilizovala, čo zodpovedá hemodynamickému účinku antagonistov mineralokortikoidových receptorov. [1]</p>
<h2>Interpretácia</h2>
<p>Najdôležitejšou výhradou je absencia kontrolnej skupiny. Pri IMN sa proteinúria môže znižovať spontánne a u pacientov s imunosupresiou je pokles očakávaný aj bez finerenónu. Väčší pokles v skupine s imunosupresiou je skôr dokladom účinku imunosupresie než finerenónu. Najinformatívnejšia je preto podskupina s podpornou liečbou, kde proteinúria klesla o 45,3 %. Aj tu však nemožno oddeliť účinok finerenónu od prirodzeného priebehu choroby a od zmien ostatnej liečby.</p>
<p>Bezpečnostný profil je povzbudivý, pretože pacienti mali zároveň plnú blokádu RAS. Štúdia však trvala šesť mesiacov a zahŕňala vybraných pacientov s eGFR, pri ktorej lekár finerenón nasadil. Výsledky draslíka nemožno zovšeobecniť na pacientov s pokročilou CKD alebo s ďalšími liekmi zvyšujúcimi kaliémiu.</p>
<p>Klinicky z výsledku vyplýva hypotéza, nie odporúčanie: finerenón môže byť pri IMN užitočným doplnkom podpornej liečby. Na potvrdenie je potrebné randomizované skúšanie s placebom a s hodnotením remisie aj dlhodobej funkcie obličiek. Pri IMN ide o použitie mimo indikácií uvedených v súhrne charakteristických vlastností lieku, ktoré je potrebné overiť v aktuálnom znení.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Bez kontrolnej skupiny; pokles proteinúrie môže čiastočne odrážať spontánnu remisiu a účinok imunosupresie.</li>
<li>Z 112 liečených pacientov analyzovali 79; abstrakt neuvádza dôvody vyradenia, čo môže viesť k výberovému skresleniu.</li>
<li>Kombinácia prospektívnych a retrospektívnych údajov a krátke sledovanie šesť mesiacov.</li>
<li>Abstrakt neuvádza stav protilátok anti-PLA2R ani dávku finerenónu.</li>
<li>Spracované podľa abstraktu, plný text nebol dostupný v PubMed Central.</li>
</ul>
<h2>Záver</h2>
<p>Pridanie finerenónu k blokáde RAS bolo pri idiopatickej membránovej nefropatii spojené s poklesom proteinúrie a bez závažnej hyperkaliémie. Bez kontrolnej skupiny ide o predbežný signál, ktorý potrebuje randomizované overenie.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Jia-Yi Li, Yu-Lin Zhu, Jian-Peng Zhang, Jia-Mei Lu, Xiao-Yong Yu, Jing E, Yang Wei, Dan-Na Ma, Akhmedova Nilufar Sharipovna, Jason Choo, Chieh Suai Tan, Min Qi, Yan Li, Xiao-Tao Ma, Zhe Kang, Zhao Chen, Xiang-Hui Chen, Rong-Guo Fu. Efficacy and Safety of Finerenone in Patients with Idiopathic Membranous Nephropathy: A Multicentre, Prospective-Retrospective Real-World Study. Am J Nephrol. 2026;57(6):772-782. <a href="https://pubmed.ncbi.nlm.nih.gov/43147948/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1159/000550311" target="_blank" rel="noopener noreferrer">DOI 10.1159/000550311</a> · <a href="https://academic.oup.com/ajn/article/57/6/772/9201168" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Brad H Rovin, Sharon G Adler, Jonathan Barratt, Frank Bridoux, Kelly A Burdge, Tak Mao Chan, H Terence Cook, Fernando C Fervenza, Keisha L Gibson, Richard J Glassock, David R W Jayne, Vivekanand Jha, Adrian Liew, Zhi-Hong Liu, Juan M Mejía-Vilet, Carla M Nester, Jai Radhakrishnan, Elizabeth M Rave, Heather N Reich, Pierre Ronco, Jan-Stephan F Sanders, Sanjeev Sethi, Yusuke Suzuki, Sydney C W Tang, Vladimír Tesar, Marina Vivarelli, Jack F M Wetzels, Lyubov Lytvyn, Jonathan C Craig, David J Tunnicliffe, Martin Howell, Marcello A Tonelli, Michael Cheung, Amy Earley, Jürgen Floege. Executive summary of the KDIGO 2021 Guideline for the Management of Glomerular Diseases. Kidney Int. 2021;100(4):753-779. <a href="https://pubmed.ncbi.nlm.nih.gov/34556300/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2021.05.015" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2021.05.015</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253821005536" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Rajiv Agarwal, Gerasimos Filippatos, Bertram Pitt, Stefan D Anker, Peter Rossing, Amer Joseph, Peter Kolkhof, Christina Nowack, Martin Gebel, Luis M Ruilope, George L Bakris, FIDELIO-DKD and FIGARO-DKD investigators. Cardiovascular and kidney outcomes with finerenone in patients with type 2 diabetes and chronic kidney disease: the FIDELITY pooled analysis. Eur Heart J. 2022;43(6):474-484. <a href="https://pubmed.ncbi.nlm.nih.gov/35023547/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1093/eurheartj/ehab777" target="_blank" rel="noopener noreferrer">DOI 10.1093/eurheartj/ehab777</a> · <a href="https://academic.oup.com/eurheartj/article/43/6/474/6433104" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'finerenon-idiopaticka-membranozna-nefropatia',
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
