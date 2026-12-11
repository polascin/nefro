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
    'title' => 'Belatacept s everolimom alebo s mykofenolátom: riziko CMV po transplantácii obličky',
    'slug' => 'belatacept-everolimus-mykofenolat-cmv-transplantacia-obliciek',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Kohorta 295 príjemcov obličky na belatacepte ukázala vyšší výskyt CMV DNAémie pri kombinácii s mykofenolátom, no nižší pri kombinácii s everolimom. Ide o observačné údaje z jedného centra.',
    'content' => <<<'HTML'
<p>Retrospektívna kohorta zo San Francisca porovnala príjemcov obličky liečených belataceptom s párovanými príjemcami na takrolime a mykofenoláte. Kumulatívny výskyt cytomegalovírusovej (CMV) DNAémie za päť rokov bol vyšší pri kombinácii belataceptu s mykofenolát-mofetilom (27,1 % oproti 8,4 %), no nižší pri kombinácii s everolimom (5,7 % oproti 12,1 %). Riziko CMV teda zrejme závisí od toho, s čím sa belatacept kombinuje. Ide o observačné údaje z jedného centra. [1]</p>
<figure><img src="img/belatacept-everolimus-mykofenolat-cmv-transplantacia-obliciek.jpg" width="1600" height="1000" loading="lazy" alt="Vírusové častice s obalom a povrchovými glykoproteínmi v trojrozmernom zobrazení."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Prečo na tom záleží</h2>
<p>Belatacept, selektívny blokátor kostimulácie T-lymfocytov, sa po transplantácii obličky používa ako alternatíva kalcineurínových inhibítorov. Jeho hlavný argument pochádza zo štúdie BENEFIT: po siedmich rokoch mali oba režimy s belataceptom v porovnaní s cyklosporínom o 43 % nižšie riziko úmrtia alebo straty štepu (HR 0,57; 95 % CI od 0,35 do 0,95 a od 0,35 do 0,94) a priemerná odhadovaná glomerulová filtrácia sa pri belatacepte zvyšovala, kým pri cyklosporíne klesala. [2]</p>
<p>Na druhej strane sa belatacept spája s vyšším výskytom akútnej rejekcie a CMV infekcie. Väčšina údajov však pochádza z režimov, v ktorých sa kombinuje s mykofenolát-mofetilom (MMF). Nie je preto jasné, či riziko patrí belataceptu samotnému, alebo celej kombinácii. Stacey a spolupracovníci túto otázku skúmali na pracovisku, kde sa belatacept často kombinuje s everolimom. [1]</p>
<h2>Metodika</h2>
<p>Retrospektívna kohorta zahŕňala príjemcov obličky transplantovaných v rokoch 2012 až 2022. Pacientov na belatacepte párovali podľa skóre náchylnosti v pomere 1 : 1 s pacientmi na udržiavacej imunosupresii takrolimom a MMF. Primárnym ukazovateľom bola CMV DNAémia, sekundárnymi akútna rejekcia a prežívanie pacientov. Výsledky porovnávali kumulatívnou incidenciou s konkurujúcimi rizikami a Fineovou-Grayovou regresiou, s landmarkovým párovaním. [1]</p>
<h2>Výsledky</h2>
<p>Z 295 pacientov liečených belataceptom dostávalo 183 (62,0 %) kombináciu s everolimom a 112 (38,0 %) kombináciu s MMF. Každá skupina mala vlastnú párovanú kontrolnú skupinu na takrolime a MMF. [1]</p>
<div class="table-responsive" role="region" aria-label="Päťročná kumulatívna incidencia CMV DNAémie a akútnej rejekcie" tabindex="0"><table>
<thead><tr><th scope="col">Porovnanie</th><th scope="col">CMV DNAémia za 5 rokov</th><th scope="col">Akútna rejekcia</th></tr></thead>
<tbody>
<tr><td>Belatacept + MMF oproti párovaným kontrolám</td><td>27,1 % oproti 8,4 % (p &lt; 0,001)</td><td>31,9 % oproti 10,7 % (p &lt; 0,001)</td></tr>
<tr><td>Belatacept + everolimus oproti párovaným kontrolám</td><td>5,7 % oproti 12,1 % (p = 0,04)</td><td>4,4 % oproti 11,1 % (p = 0,06)</td></tr>
</tbody></table></div>
<p>Kombinácia s MMF bola teda spojená s vyšším výskytom CMV aj rejekcie. Kombinácia s everolimom mala nižší výskyt CMV než kontroly a rozdiel v rejekcii nedosiahol štatistickú významnosť. [1]</p>
<h2>Ako výsledok vysvetliť</h2>
<p>Nižší výskyt CMV pri inhibítoroch mTOR (mammalian target of rapamycin) nie je nový poznatok. V randomizovanej štúdii TRANSFORM s 2037 príjemcami obličky mal režim s everolimom a zníženou expozíciou kalcineurínového inhibítora v porovnaní s kyselinou mykofenolovou a štandardnou expozíciou menej CMV infekcií (3,6 % oproti 13,3 %) aj BK vírusových infekcií (4,3 % oproti 8,0 %), pri neinferiorite v zloženom ukazovateli účinnosti. Liek pre nežiaduce účinky však vysadilo 23,0 % pacientov na everolime a 11,9 % pacientov na kyseline mykofenolovej. [3]</p>
<p>Nová práca tento efekt prenáša do kombinácie s belataceptom. Výsledky naznačujú, že časť rizika CMV, ktoré sa belataceptu pripisovalo, môže pochádzať z mykofenolátu. Z observačných údajov to však nemožno dokázať.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Retrospektívna jednocentrová kohorta; článok vychádza z abstraktu, plný text nebol dostupný.</li>
<li>Voľba medzi everolimom a MMF nebola náhodná. Pacienti na everolime sa mohli líšiť imunologickým rizikom, sérologickým stavom CMV, indukciou či profylaxiou; párovanie s kontrolami nerieši rozdiely medzi oboma skupinami na belatacepte navzájom.</li>
<li>Obe belataceptové skupiny sa neporovnávali priamo, ale každá so svojou kontrolou na takrolime a MMF; výskyt CMV v kontrolách bol rozdielny (8,4 % a 12,1 %).</li>
<li>Abstrakt neuvádza sérologickú konšteláciu darcu a príjemcu ani stratégiu prevencie CMV, ktoré sú hlavnými determinantmi rizika.</li>
<li>Pre everolimus abstrakt neuvádza údaje o vysadení pre nežiaduce účinky, o proteinúrii ani o hojení rán.</li>
</ul>
<h2>Klinický význam</h2>
<p>Pri zvažovaní belataceptu je rozumné posudzovať riziko CMV pre celý režim, nie iba pre belatacept. Kombinácia s everolimom je potenciálne zaujímavá pre príjemcov s vysokým rizikom CMV, ktorí by z belataceptu profitovali, údaje sú však zatiaľ observačné a pochádzajú z jedného centra so skúsenosťou s touto kombináciou. Základom prevencie zostáva stratégia podľa sérologického rizika, teda profylaxia alebo preemptívna liečba, ako ju opisuje štvrtý medzinárodný konsenzus o CMV v transplantácii solídnych orgánov. [4]</p>
<h2>Záver</h2>
<p>V tejto kohorte bol vyšší výskyt CMV a rejekcie spojený s kombináciou belataceptu a mykofenolát-mofetilu, nie s kombináciou belataceptu a everolimu. Spolu s údajmi zo štúdie TRANSFORM to podporuje hypotézu, že voľba sprievodného imunosupresíva mení profil rizika belataceptu. Na zmenu praxe treba prospektívne porovnanie.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Holland Stacey, Grier Stretch, Peyton Crest, Puneet Sood, Larissa Lauer, Piper Stacey, Flavio Vincenti, John P Roberts. Cytomegalovirus Incidence with Belatacept/Everolimus vs Belatacept/Mycophenolate Mofetil in Kidney Transplantation: A Propensity-Matched Cohort Study. Am J Transplant. 2026. Online pred tlačou. <a href="https://pubmed.ncbi.nlm.nih.gov/43148651/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.ajt.2026.11.023" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ajt.2026.11.023</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S1600613526029394" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Flavio Vincenti, Lionel Rostaing, Joseph Grinyo, Kim Rice, Steven Steinberg, Luis Gaite, Marie-Christine Moal, Guillermo A Mondragon-Ramirez, Jatin Kothari, Martin S Polinsky, Herwig-Ulf Meier-Kriesche, Stephane Munier, Christian P Larsen. Belatacept and Long-Term Outcomes in Kidney Transplantation. N Engl J Med. 2016;374(4):333-43. <a href="https://pubmed.ncbi.nlm.nih.gov/26816011/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1056/NEJMoa1506027" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa1506027</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa1506027" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Julio Pascual, Stefan P Berger, Oliver Witzke, Helio Tedesco, Shamkant Mulgaonkar, Yasir Qazi, Steven Chadban, Federico Oppenheimer, Claudia Sommerer, Rainer Oberbauer, Yoshihiko Watarai, Christophe Legendre, Franco Citterio, Mitchell Henry, Titte R Srinivas, Wen-Lin Luo, AnaMaria Marti, Peter Bernhardt, Flavio Vincenti, TRANSFORM Investigators. Everolimus with Reduced Calcineurin Inhibitor Exposure in Renal Transplantation. J Am Soc Nephrol. 2018;29(7):1979-1991. <a href="https://pubmed.ncbi.nlm.nih.gov/29752413/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1681/ASN.2018010009" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.2018010009</a> · <a href="https://www.ovid.com/jnls/jasn/abstract/10.1681/asn.2018010009~everolimus-with-reduced-calcineurin-inhibitor-exposure-in?redirectionsource=fulltextview" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Camille N Kotton, Deepali Kumar, Oriol Manuel, Sunwen Chou, Randall T Hayden, Lara Danziger-Isakov, Anders Asberg, Helio Tedesco-Silva, Atul Humar, Transplantation Society International CMV Consensus Group. The Fourth International Consensus Guidelines on the Management of Cytomegalovirus in Solid Organ Transplantation. Transplantation. 2025;109(7):1066-1110. <a href="https://pubmed.ncbi.nlm.nih.gov/40200403/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1097/TP.0000000000005374" target="_blank" rel="noopener noreferrer">DOI 10.1097/TP.0000000000005374</a> · <a href="https://journals.lww.com/10.1097/TP.0000000000005374" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'belatacept-everolimus-mykofenolat-cmv-transplantacia-obliciek',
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
