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
    'title' => 'Amyloid v obličke. Čo z biopsie vyčíta patológ a čo musí vysvetliť experiment',
    'slug' => 'amyloid-v-oblicke-od-biopsie-k-modelu',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Pri amyloidóze rozhoduje o význame nálezu aj pôvod bielkoviny a miesto jej ukladania. Model tvorby fibríl nemusí zachytiť poškodenie glomerulu ani obnovu jeho funkcie.',
    'content' => <<<'HTML'
<p>Pri amyloidóze obličiek vieme v bioptickej vzorke určiť, kde sa uložil amyloid, ako rozsiahlo prestaval glomerulus a často aj to, z ktorej bielkoviny vznikol. Ťažšie sa z jednej vzorky zisťuje, kedy sa začalo poškodenie buniek. Mohla ho vyvolať už rozpustná bielkovina pred vznikom viditeľného depozitu? A ak sa podarí zastaviť ďalšiu tvorbu prekurzora, do akej miery sa obnoví funkcia poškodeného tkaniva?</p>
<p>Arjunmohan Mohan a spolupracovníci porovnali experimentálne modely amyloidózy obličiek podľa toho, ktorú časť tejto postupnosti zachytávajú. Rozlišujú vernosť štruktúry depozitu, vierohodnosť mechanizmu jeho vzniku, funkčné dôsledky a schopnosť modelu predpovedať odpoveď na liečbu. V každej z týchto oblastí môže ten istý model obstáť inak. [1]</p>
<figure><img src="img/amyloid-v-oblicke-od-biopsie-k-modelu.webp" alt="Zväčšený schematický pohľad na spleť nerozvetvených amyloidových fibríl." width="1600" height="1000" loading="lazy"></figure>
<h2>Umiestnenie depozitov mení klinický obraz</h2>
<p>Užitočným východiskom je séria 474 prípadov, ktoré v rokoch 2007 až 2011 vyšetrilo nefropatologické pracovisko Mayo Clinic. V 407 prípadoch (85,9 %) mal amyloid imunoglobulínový pôvod. V 33 prípadoch išlo o amyloid odvodený od sérového amyloidu A a v 13 o amyloid z leukocytového chemotaktického faktora 2. Ide o zastúpenie typov v súbore odoslanom do konkrétneho laboratória. Prevalenciu jednotlivých foriem v bežnej populácii z neho nepoznáme. [2]</p>
<p>Pri amyloide imunoglobulínového pôvodu zistili autori v porovnaní s ostatnými typmi vyššiu proteinúriu a nižšiu koncentráciu kreatinínu v sére. Pri amyloide z leukocytového chemotaktického faktora 2 a pri niektorých apolipoproteínových formách opísali difúzne intersticiálne depozity. Amyloid z alfa reťazca fibrinogénu výrazne postihoval glomeruly až s obliteráciou ich štruktúry. [2]</p>
<p>Ak má teda model zachytiť príčinu proteinúrie, nestačí preukázať prítomnosť amyloidu kdekoľvek v obličke. Treba vedieť, či vzniká v oblasti rozhodujúcej pre funkciu filtračnej bariéry. A ak chceme vysvetliť pokles filtrácie pri výraznom intersticiálnom postihnutí, samotný experiment na mezangiových bunkách vynechá veľkú časť potrebných súvislostí.</p>
<h2>Kedy treba poznať zloženie samotného depozitu</h2>
<p>V uvedenej sérii bolo na určenie pôvodu amyloidu v 74 zo 474 prípadov potrebné použiť laserovú mikrodisekciu s hmotnostnou spektrometriou. Pri amyloidóze z ľahkých reťazcov imunoglobulínov imunofluorescencia nezachytila diagnózu v 28 z 384 prípadov. Menovatele týchto údajov sa líšia. Prvý opisuje potrebu doplňujúcej metódy v celom súbore, druhý obmedzenie imunofluorescencie pri konkrétnej forme ochorenia. [2]</p>
<p>Sanjeev Sethi a spolupracovníci v práci o 127 prípadoch ukázali, ako sa dá z oblasti vybranej v tkanivovom reze priamo stanoviť bielkovinové zloženie depozitu. Medzi identifikovanými bielkovinami boli okrem imunoglobulínových reťazcov aj transtyretín, fibrinogén, apolipoproteíny a beta-2-mikroglobulín. Pri porovnávaní týchto publikácií treba pamätať na časový aj pracoviskový prienik. Počty prípadov z oboch prác by sa nemali bez overenia nezávislosti súborov sčítať. [2, 3]</p>
<p>Typizácia má význam aj pre experimentálny výskum. Ak má model vysvetliť správanie konkrétneho ľahkého reťazca, musí byť preukázané, že práve on tvorí depozit v obličke. Samotné zachytenie monoklonálnej bielkoviny v krvi nevypovedá priamo o chemickom zložení materiálu v glomerule. [1, 3]</p>
<h2>Čo sa dá skúmať na mezangiovej bunke</h2>
<p>Pri amyloidóze z ľahkých reťazcov imunoglobulínov (AL amyloidóze) sa najpodrobnejšie skúmali systémy s mezangiovými bunkami a ľahkými reťazcami získanými od pacientov. Výhodou je možnosť sledovať, čo sa deje pri kontakte prekurzora s bunkou, ako ho bunka spracúva a kedy sa mení tvorba mimobunkovej hmoty. Tak sa dá oddeliť skorá reakcia bunky na prekurzor od jej neskoršej reakcie na už vytvorené fibrily. [1]</p>
<p>Cena za takéto rozlíšenie je vysoká. Monokultúra nezachytáva súčasnú odpoveď endotelu, podocytov a ďalších buniek. Krátka expozícia vystihuje len časť ochorenia. Ak sa opakovane skúma malý počet ľahkých reťazcov, vlastnosť niektorého z nich môže vyzerať ako spoločný mechanizmus celej AL amyloidózy. Autori upozorňujú aj na to, že významná časť poznatkov pochádza z jediného výskumného programu. Nezávislé potvrdenie na iných vzorkách je preto osobitne dôležité. [1]</p>
<h2>Prečo sa po ústupe zápalu môže ukladanie obnoviť</h2>
<p>Pri reaktívnej amyloidóze zo sérového amyloidu A (AA amyloidóze) modely zachytávajú vzťah medzi interleukínom 6, koncentráciou prekurzora a prítomnosťou štruktúr, na ktorých môžu narastať ďalšie fibrily. Umožňujú skúmať prahovú koncentráciu prekurzora, opätovné ukladanie amyloidu aj čiastočný ústup depozitov. [1]</p>
<p>Z pohľadu nefrológa je dôležité, čo sa v takomto pokuse považuje za ústup choroby. Pokles koncentrácie prekurzora, zmenšenie plochy depozitov a obnova poškodeného glomerulu môžu prebiehať v odlišnom čase. Ak sa meria iba množstvo amyloidu, nevieme, či sa zároveň zlepšila priepustnosť filtračnej bariéry alebo či pretrváva prestavba tkaniva. Práve podrobný opis funkčného poškodenia obličiek v mnohých modeloch chýba. [1]</p>
<h2>Ako posudzovať správu o odstránení amyloidu</h2>
<p>Pri novej práci o liečbe amyloidózy je užitočné začať tým, v ktorej fáze experimentu sa zásah uskutočnil. Látka podaná pred vznikom prvých depozitov môže zabrániť tvorbe fibríl. Aby sa dalo hovoriť o odstránení už uloženého amyloidu, musí byť zdokumentovaný jeho rozsah pred intervenciou. Na tvrdenie o obnove funkcie treba navyše poznať priebeh funkčných ukazovateľov po zásahu.</p>
<p>Prehľad navrhuje prepájať biochemickú charakteristiku prekurzora s bunkovými systémami, priestorovo usporiadanými modelmi glomerulu, pozorovaním v celom organizme a nálezmi v ľudských biopsiách. Takáto postupnosť má zmysel práve preto, že každá metóda odpovedá na inú otázku. Pre pacienta s už rozvinutou amyloidózou obličiek bude mať najväčšiu výpovednú hodnotu dôkaz, že aj po vzniku depozitov možno zachovať alebo obnoviť funkciu postihnutého tkaniva. [1]</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><small><em>Arjunmohan Mohan, Humayra Afrin, Jielu Robichaud, Muhammad Ibrahim Khan, Saad J Kenderian, Taxiarchis Kourelis, Nelson Leung, Navin R Gupta. Renal Amyloidosis: A Comparative Analysis of In Vitro and In Vivo Models. J Am Soc Nephrol. 2026 (online). <a href="https://doi.org/10.1681/ASN.0000001355" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.0000001355</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43171133/" target="_blank" rel="noopener noreferrer">PubMed 43171133</a> · <a href="https://www.ovid.com/jnls/jasn/fulltext/10.1681/asn.0000001355~renal-amyloidosis-a-comparative-analysis-of-in-vitro-and-in" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Samar M Said, Sanjeev Sethi, Anthony M Valeri, Nelson Leung, Lynn D Cornell, Mary E Fidler, Loren Herrera Hernandez, Julie A Vrana, Jason D Theis, Patrick S Quint, Ahmet Dogan, Samih H Nasr. Renal amyloidosis: origin and clinicopathologic correlations of 474 recent cases. Clin J Am Soc Nephrol. 2013;8(9):1515-23. <a href="https://doi.org/10.2215/CJN.10491012" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.10491012</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/23704299/" target="_blank" rel="noopener noreferrer">PubMed 23704299</a> · <a href="https://www.ovid.com/01277230-201309000-00010" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Sanjeev Sethi, Julie A Vrana, Jason D Theis, Nelson Leung, Anjali Sethi, Samih H Nasr, Fernando C Fervenza, Lynn D Cornell, Mary E Fidler, Ahmet Dogan. Laser microdissection and mass spectrometry-based proteomics aids the diagnosis and typing of renal amyloidosis. Kidney Int. 2012;82(2):226-34. <a href="https://doi.org/10.1038/ki.2012.108" target="_blank" rel="noopener noreferrer">DOI 10.1038/ki.2012.108</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/22495291/" target="_blank" rel="noopener noreferrer">PubMed 22495291</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253815555099" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_amyloid-v-oblicke-od-biopsie-k-modelu_article',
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
