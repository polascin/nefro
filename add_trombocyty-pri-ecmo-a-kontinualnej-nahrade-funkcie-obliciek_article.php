<?php

// Seeder odborného článku o trombocytopénii pri súbehu ECMO a CRRT.
if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

$articles = [[
    'title' => 'Ťažká trombocytopénia pri súbežnej kontinuálnej náhrade funkcie obličiek a extrakorporálnej membránovej oxygenácii',
    'slug' => 'trombocyty-pri-ecmo-a-kontinualnej-nahrade-funkcie-obliciek',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'V spárovanej kohorte pacientov na ECMO bola ťažká trombocytopénia pri súbežnej CRRT častejšia o 40 percentuálnych bodov. Závažných krvácaní bolo málo na presný odhad rozdielu.',
    'content' => <<<'HTML'
<p>V retrospektívnej štúdii z juhokórejského centra autori počas prvých piatich dní extrakorporálnej membránovej oxygenácie (ECMO) zaznamenali ťažkú trombocytopéniu u 61 z 80 pacientov so súbežnou kontinuálnou náhradou funkcie obličiek (CRRT) a u 29 z 80 pacientov bez CRRT. Ide o porovnanie spárovaných skupín. Pri jednotlivých typoch závažného krvácania bol počet príhod príliš malý na presný odhad rozdielu. [1]</p>
<figure>
<img src="img/trombocyty-pri-ecmo-a-kontinualnej-nahrade-funkcie-obliciek.webp" loading="lazy" decoding="async" alt="Štylizované krvné doštičky v abstraktnom prúde." width="1600" height="1000">
<figcaption>
Štylizované znázornenie trombocytov v mimotelovom obehu.
</figcaption>
</figure>
<h2>Koho autori porovnávali</h2>
<p>Woo a spoluautori vychádzali zo záznamov 578 dospelých liečených pomocou ECMO od apríla 2010 do marca 2025. Vylúčili okrem iného pacientov s podporou kratšou ako päť dní, pacientov po operácii alebo úraze, pacientov so septickým šokom alebo heparínom indukovanou trombocytopéniou a pacientov, ktorí začali CRRT viac ako 24 hodín po začatí ECMO. Podmienky zaradenia splnilo 237 pacientov. Autori porovnali pacientov, ktorí začali CRRT do 24 hodín, s pacientmi, ktorí ju počas ECMO nepotrebovali. Po spárovaní podľa odhadovanej pravdepodobnosti liečby bolo v každej skupine 80 pacientov. Primárnymi ukazovateľmi boli denné počty trombocytov a výskyt ťažkej trombocytopénie, definovanej ako hodnota pod 50 × 10⁹/l kedykoľvek počas prvých piatich dní. [1]</p>
<h2>Pokles počtu trombocytov a krvácanie</h2>
<p>Podiel pacientov s ťažkou trombocytopéniou bol v skupine s CRRT vyšší o 40 percentuálnych bodov (76,3 % oproti 36,3 %, p &lt; 0,001). V tejto skupine klesal počet trombocytov počas prvých piatich dní rýchlejšie (p = 0,002). [1]</p>
<p>Krvácanie počas podpory pomocou ECMO bolo sekundárnym ukazovateľom. Autori ho uviedli u ôsmich pacientov s CRRT a u jedného pacienta bez nej (p = 0,034). Rozdiel pripadal najmä na krvácanie v mieste kanylácie ECMO, ktoré si vyžadovalo ďalší zákrok, pretože ho nebolo možné zastaviť jednoduchou manuálnou kompresiou. Pri gastrointestinálnom krvácaní, hemotoraxe a krvácaní do mozgu štúdia nezistila štatisticky významné rozdiely. Pri takom malom počte príhod je odhad veľkosti aj smeru rozdielu neistý. [1]</p>
<h2>Ako výsledok čítať na jednotke intenzívnej starostlivosti</h2>
<p>Potreba CRRT mohla odrážať závažnejší klinický stav a spárovanie nemuselo tento rozdiel úplne vyrovnať. Chronická choroba obličiek ani predchádzajúca dialyzačná liečba neboli súčasťou modelu párovania. Asociácia pretrvala aj v analýze obmedzenej na pacientov bez chronickej choroby obličiek, pri ktorej autori použili váženie podľa inverznej pravdepodobnosti liečby. Autori nedokázali systematicky zohľadniť skutočne dosiahnutú intenzitu antikoagulácie. Vylúčenie pacientov s podporou kratšou ako päť dní ďalej obmedzuje prenos výsledku na všetkých pacientov pri začatí ECMO. [1]</p>
<p>Tong a spoluautori pozorovali v ďalšej retrospektívnej kohorte súvislosť medzi CRRT a trombocytopéniou pri ECMO. Za trombocytopéniu považovali hodnotu pod 150 × 10⁹/l, teda použili širšiu definíciu. Jedným z možných vysvetlení je spotreba alebo poškodenie trombocytov pri kontakte s ďalším mimotelovým okruhom. Podiel samotného okruhu sa z týchto pozorovaní nedá oddeliť od vplyvu základného ochorenia a súbežnej liečby. [1, 2]</p>
<p>Pri súbehu oboch metód má pre klinické rozhodovanie význam priebeh poklesu trombocytov, jeho možné príčiny a prítomnosť krvácania. Z tejto štúdie nemožno odhadnúť, ako by zmena indikácie na CRRT, antikoagulácie alebo transfúznej stratégie ovplyvnila klinické výsledky. [1]</p>
<h2>Zdroje</h2>
<ol type="1">
<li><small><em>Jung Uk Woo, YoHan Bae, Sungsil Yoon, Woo Sung Jang, Yun Seok Kim, Jae Bum Kim, Hee Jeong Lee, Jonghoon Yoo, Kyungsub Song. The Impact of Continuous Renal Replacement Therapy on the Development of Thrombocytopenia During Extracorporeal Membrane Oxygenation. Yonsei Medical Journal. 2026, 67(12), 904 až 912. Online 30. septembra 2026. <a target="_blank" rel="noopener noreferrer" href="https://doi.org/10.3349/ymj.2025.0554">DOI 10.3349/ymj.2025.0554</a>, <a target="_blank" rel="noopener noreferrer" href="https://pubmed.ncbi.nlm.nih.gov/43109531/">PubMed 43109531</a>, <a target="_blank" rel="noopener noreferrer" href="https://www.eymj.org/DOIx.php?id=10.3349/ymj.2025.0554">vydavateľ a plný text</a>.</em></small></li>
<li><small><em>Hongjie Tong, Jiali Yao, Feiyan Pan, Kaixuan Wang, Jin Jinjin, Qianqian Wang, Kun Chen. Risk factors of thrombocytopenia in adults receiving extracorporeal membrane oxygenation support: A single center retrospective cohort study. Science Progress. 2025, 108(4), 00368504251385949. <a target="_blank" rel="noopener noreferrer" href="https://doi.org/10.1177/00368504251385949">DOI 10.1177/00368504251385949</a>, <a target="_blank" rel="noopener noreferrer" href="https://pubmed.ncbi.nlm.nih.gov/41060897/">PubMed 41060897</a>, <a target="_blank" rel="noopener noreferrer" href="https://journals.sagepub.com/doi/10.1177/00368504251385949">vydavateľ</a>, <a target="_blank" rel="noopener noreferrer" href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12511687/">plný text v PubMed Central</a>.</em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_trombocyty-pri-ecmo-a-kontinualnej-nahrade-funkcie-obliciek_article',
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
