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
    'title' => 'Tubulová sekrécia: funkcia obličiek, ktorú glomerulová filtrácia nezachytí',
    'slug' => 'tubulova-sekrecia-funkcia-obliciek-mimo-gfr',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Prehľad pripomína, že sekrécia v proximálnom tubule je samostatná funkcia obličiek. Jej nižší klírens predpovedá progresiu a mortalitu nezávisle od eGFR, štandardizované markery však chýbajú.',
    'content' => <<<'HTML'
<p>Glomerulovú filtráciu meriame alebo odhadujeme rutinne, tubulovú sekréciu prakticky nikdy. Prehľad v Kidney International pripomína, že sekrécia je samostatná funkcia obličiek, ktorá odstraňuje látky viazané na bielkoviny, uremické toxíny a mnohé lieky, a že pri akútnom poškodení obličiek, chronickej chorobe obličiek a polycystickej chorobe obličiek môže klesať skôr, než sa zmení glomerulová filtrácia. [1] Na klinické použitie však zatiaľ chýbajú štandardizované markery aj dôkaz, že ich meranie zlepší rozhodovanie.</p>
<figure><img src="img/tubulova-sekrecia-funkcia-obliciek-mimo-gfr.jpg" width="1600" height="1000" loading="lazy" alt="Proximálny tubulus s epitelovými bunkami a peritubulárnymi kapilárami v priereze."><figcaption>Ilustračná scéna.</figcaption></figure>
<h2>Funkcia, ktorú laboratórium nevykazuje</h2>
<p>Látky pevne viazané na albumín, napríklad indoxylsulfát alebo p-krezylsulfát, sa glomerulovou membránou filtrujú len v malom rozsahu. Ich vylučovanie zabezpečuje proximálny tubulus. Krv, ktorá prejde glomerulom, pokračuje peritubulárnymi kapilárami, kde bazolaterálne transportéry proximálneho tubulu látku zachytia a apikálne transportéry ju vylúčia do moču. Ide o vektorový transport cez epitel, ktorý je pri mnohých látkach účinnejší než filtrácia. [1], [2]</p>
<p>Hlavnú úlohu na bazolaterálnej strane majú multišpecifické transportéry rodiny SLC22, teda transportéry organických aniónov a organických katiónov. [1] Tým istým mechanizmom obličky vylučujú stovky bežne predpisovaných liekov. [2]</p>
<p>Autori prehľadu označujú sekréciu za pôvodný vylučovací mechanizmus obličiek: objavila sa už u bezglomerulových bezstavovcov a zachovala sa počas evolúcie stavovcov. [1] Tento evolučný argument má skôr ilustračný význam; pre kliniku je podstatné, že ide o odlišnú funkciu s odlišnou biológiou.</p>
<h2>Prečo môže sekrécia vypovedať viac než filtrácia</h2>
<p>Najzaujímavejšou myšlienkou prehľadu je asymetria kompenzácie. Pri strate nefrónov alebo pri vrodene nižšom počte nefrónov môžu zostávajúce nefróny zvýšiť filtráciu, takže celková glomerulová filtrácia ostane dlho v norme. Podľa novších prác, na ktoré sa autori odvolávajú, takúto plasticitu sekrécia nemá. Meranie sekrečnej funkcie by preto mohlo priamejšie odrážať počet funkčných nefrónov a renálnu rezervu. [1] Ide o hypotézu podporenú najmä experimentálnymi a menšími klinickými údajmi, nie o overený klinický nástroj.</p>
<p>Autori uvádzajú aj ďalšie možné využitia: prognostickú informáciu v skorých štádiách choroby, presnejšie dávkovanie liekov a jemnejšie rozlíšenie fenotypov obličkových chorôb. [1]</p>
<h2>Čo ukázali klinické kohorty</h2>
<p>Najlepšie klinické údaje pochádzajú z prospektívnych kohort. V štúdii s 298 pacientmi s chorobou obličiek bol nízky klírens hippurátu alebo p-krezylsulfátu spojená s vyšším rizikom úmrtia nezávisle od odhadovanej glomerulovej filtrácie (pomer rizík 2,3; 95 % CI od 1,1 do 4,7, resp. 2,5; 95 % CI od 1,0 do 6,1). Sekrécia s filtráciou korelovala len mierne a autori zdôraznili, že asociácie treba potvrdiť. [3]</p>
<p>Väčšia analýza z kohorty CRIC s 3416 účastníkmi s CKD a mediánom eGFR 43 ml/min/1,73 m² merala plazmatické koncentrácie a koncentrácie v 24-hodinovom moči viacerých endogénnych sekrečných látok. Po úprave o eGFR, albuminúriu a ďalšie faktory bol nižší obličkový klírens šiestich látok vrátane kynurénovej kyseliny a indoxylsulfátu spojený s rýchlejšou progresiou CKD. Najsilnejšiu asociáciu mala kynurénová kyselina, látka silne viazaná na bielkoviny. Nižší klírens niektorých ďalších látok bol spojený s celkovou mortalitou. [4]</p>
<p>Tieto výsledky dokazujú, že sekrečný klírens nesie prognostickú informáciu nad rámec eGFR a albuminúrie. Nedokazujú, že jej meranie zmení liečbu ani výsledky pacientov.</p>
<h2>Prečo sa sekrécia v praxi nemeria</h2>
<p>Hlavné prekážky sú praktické. Nie je dohoda o tom, ktoré endogénne látky sú najvhodnejšími markermi, chýbajú štandardizované laboratórne metódy a meranie vyžaduje hmotnostnú spektrometriu a zber moču. [2] Prehľad spomína aj exogénne sondy, napríklad furosemid a rezazurín. [1] Žiadny z týchto prístupov dnes nemá postavenie porovnateľné s kreatinínom alebo cystatínom C.</p>
<h2>Klinické dôsledky už dnes</h2>
<p>Aj bez merania sekrécie z tejto koncepcie vyplývajú tri praktické poznámky. Ide o interpretáciu, nie o odporúčania podložené intervenčnými štúdiami.</p>
<p>Prvou je dávkovanie liekov. Väčšina úprav dávok sa dnes riadi odhadom filtrácie, hoci mnohé lieky sa vylučujú prevažne sekréciou. [2] Pri liekoch s úzkym terapeutickým rozpätím a tubulárnou sekréciou môže byť eGFR nepresným vodidlom, najmä ak ide o chorobu postihujúcu tubulointersticium.</p>
<p>Druhou sú liekové interakcie. Lieky, ktoré inhibujú transportéry organických katiónov alebo aniónov, môžu zvýšiť sérový kreatinín bez skutočného poklesu filtrácie, keďže kreatinín sa čiastočne secernuje. Zároveň môžu zvýšiť koncentráciu iných liekov vylučovaných rovnakou cestou.</p>
<p>Treťou je interpretácia uremickej toxicity. Pri dialýze sa látky viazané na bielkoviny odstraňujú zle a reziduálna funkcia obličiek, ktorá zahŕňa aj sekréciu, prispieva k ich klírensu. Koncepcia sekrécie tak dáva ďalší argument pre ochranu reziduálnej funkcie.</p>
<h2>Záver</h2>
<p>Tubulová sekrécia je samostatná a klinicky prehliadaná funkcia obličiek. Kohortové štúdie ukazujú, že jej nižší klírens predpovedá progresiu a mortalitu nezávisle od eGFR. Na to, aby sa stala súčasťou bežného vyšetrenia, chýbajú štandardizované markery a dôkaz klinického prínosu. Dovtedy je najužitočnejšie mať ju na pamäti pri dávkovaní liekov, pri interpretácii zmien kreatinínu a pri tubulointersticiálnych ochoreniach.</p>
<hr><h2>Zdroje</h2>
<ol>
<li><small><em>Isaac Z Karel, Milon Mondal, Amandeep Bajwa, Alex Sparreboom, Tammy L Sirich, Navjot S Pabla. Beyond GFR: Tubular Secretion in Kidney Health and Disease. Kidney Int. 2026. <a href="https://pubmed.ncbi.nlm.nih.gov/43143276/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1016/j.kint.2026.07.043" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2026.07.043</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253826010410" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Ke Wang, Bryan Kestenbaum. Proximal Tubular Secretory Clearance: A Neglected Partner of Kidney Function. Clin J Am Soc Nephrol. 2018;13(8):1291-1296. <a href="https://pubmed.ncbi.nlm.nih.gov/29490976/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.2215/CJN.12001017" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.12001017</a> · <a href="https://www.ovid.com/jnls/cjasn/abstract/10.2215/cjn.12001017~proximal-tubular-secretory-clearance-a-neglected-partner-of?redirectionsource=fulltextview" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Astrid M Suchy-Dicey, Thomas Laha, Andrew Hoofnagle, Rick Newitt, Tammy L Sirich, Timothy W Meyer, Ken E Thummel, N David Yanez, Jonathan Himmelfarb, Noel S Weiss, Bryan R Kestenbaum. Tubular Secretion in CKD. J Am Soc Nephrol. 2016;27(7):2148-55. <a href="https://pubmed.ncbi.nlm.nih.gov/26614381/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1681/ASN.2014121193" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.2014121193</a> · <a href="https://www.ovid.com/jnls/jasn/abstract/10.1681/asn.2014121193~tubular-secretion-in-ckd?redirectionsource=fulltextview" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Yan Chen, Leila R Zelnick, Ke Wang, Andrew N Hoofnagle, Jessica O Becker, Chi-Yuan Hsu, Harold I Feldman, Rupal C Mehta, James P Lash, Sushrut S Waikar, Tariq Shafi, Stephen L Seliger, Michael G Shlipak, Mahboob Rahman, Bryan R Kestenbaum, CRIC Study Investigators. Kidney Clearance of Secretory Solutes Is Associated with Progression of CKD: The CRIC Study. J Am Soc Nephrol. 2020;31(4):817-827. <a href="https://pubmed.ncbi.nlm.nih.gov/32205410/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.org/10.1681/ASN.2019080811" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.2019080811</a> · <a href="https://www.ovid.com/jnls/jasn/abstract/10.1681/asn.2019080811~kidney-clearance-of-secretory-solutes-is-associated-with?redirectionsource=fulltextview" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'tubulova-sekrecia-funkcia-obliciek-mimo-gfr',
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
