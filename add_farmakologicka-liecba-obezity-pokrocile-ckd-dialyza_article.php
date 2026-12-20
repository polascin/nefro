<?php

declare(strict_types=1);

/** Oprava existujúceho článku a jeho PDF. Nikdy nevkladá nový článok ani avízo. */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
$metadata = [
    'slug' => 'farmakologicka-liecba-obezity-pokrocile-ckd-dialyza',
    'title' => 'Farmakologická liečba obezity pri pokročilej CKD a pri dialýze: indikácie a bezpečnosť',
    'excerpt' => 'Prehľad európskych súhrnov charakteristických vlastností liekov na reguláciu hmotnosti pri pokročilej CKD a pri dialýze. Rozlišuje neodporúčané použitie, kontraindikáciu a obmedzené klinické údaje.',
];
$slug = $metadata['slug'];
$title = $metadata['title'];
$excerpt = $metadata['excerpt'];
$content = <<<'HTML'
<p><strong>Oprava z 19. decembra 2026:</strong> Pôvodný text naznačoval opatrné nasadenie liraglutidu alebo nižšie dávkovanie semaglutidu na liečbu obezity pri dialýze. Tieto odporúčania sme odstránili a spresnili informácie podľa európskych súhrnov charakteristických vlastností liekov (SPC). Spresnili sme aj kontraindikáciu fixnej kombinácie naltrexón/bupropión a obmedzenia údajov o orlistate.</p>

<figure><a href="img/farmakologicka-liecba-obezity-pokrocile-ckd-dialyza.webp" rel="noopener noreferrer" target="_blank"><img src="img/farmakologicka-liecba-obezity-pokrocile-ckd-dialyza.webp" alt="Injekčné pero pri dialyzačnom filtri a odmeraný prúd svetla prechádzajúci k oslabenej obličke" width="1600" height="1000" loading="lazy" decoding="async"></a><figcaption>Ilustračná scéna: injekčné pero a dialyzačný filter.</figcaption></figure>

<p>Pri pokročilej chronickej chorobe obličiek (CKD) a najmä pri dialýze treba odlíšiť tri otázky: či je konkrétny liek schválený na reguláciu hmotnosti, čo jeho SPC uvádza pri danej funkcii obličiek a aké klinické údaje máme pre dialyzovaných pacientov. Farmakokinetika môže pomôcť vysvetliť dávkovanie, sama však nepreukazuje bezpečnosť ani účinnosť. Skratka ESKD označuje terminálne zlyhanie obličiek.</p>

<h2>Inkretínové lieky: rozhoduje konkrétny liek a indikácia</h2>

<h3>Liraglutid (Saxenda)</h3>
<p>Pri regulácii telesnej hmotnosti sa podľa <a href="https://www.ema.europa.eu/en/documents/product-information/saxenda-epar-product-information_en.pdf#page=5">európskeho SPC Saxendy (časť 4.2)</a> liek neodporúča pri klírense kreatinínu pod 30&nbsp;ml/min vrátane ESKD. Nejde o odporúčanie začať nižšou dávkou pri dialýze ani o formálnu kontraindikáciu podľa časti 4.3.</p>

<h3>Semaglutid (injekčný Wegovy)</h3>
<p>Podľa <a href="https://www.ema.europa.eu/en/documents/product-information/wegovy-epar-product-information_en.pdf#page=6">európskeho SPC injekčného Wegovy (časť 4.2)</a> sa liek neodporúča pri eGFR pod 30&nbsp;ml/min/1,73&nbsp;m² vrátane ESKD. Ani tu nejde o odporúčanie nižšej dávky alebo o formálnu kontraindikáciu podľa časti 4.3. Údaje z liečby diabetu 2. typu a informácie o iných liekoch so semaglutidom sa nedajú preniesť na dávkovanie Wegovy pri obezite.</p>

<h3>Tirzepatid (Mounjaro)</h3>
<p><a href="https://www.ema.europa.eu/en/documents/product-information/mounjaro-epar-product-information_en.pdf#page=5">Európske SPC Mounjara (časť 4.2)</a> nevyžaduje úpravu dávky z dôvodu poruchy funkcie obličiek vrátane ESKD. Pri závažnej poruche funkcie obličiek a ESKD sú však klinické skúsenosti obmedzené a SPC odporúča opatrnosť. Absencia renálnej úpravy dávky nie je dôkazom bezpečnosti ani účinnosti liečby obezity pri dialýze.</p>

<h2>Ďalšie lieky a riziká nesprávnej interpretácie</h2>
<p><strong>Naltrexón/bupropión (Mysimba).</strong> Podľa <a href="https://www.ema.europa.eu/en/documents/product-information/mysimba-epar-product-information_en.pdf#page=3">európskeho SPC, časti 4.2 a 4.3</a>, je fixná kombinácia kontraindikovaná pri terminálnom zlyhaní obličiek. Pri stredne závažnej a závažnej poruche funkcie obličiek mimo ESKD je maximálna dávka znížená. Farmakokinetické údaje o jednotlivých zložkách ani ich samostatné režimy nenahrádzajú SPC fixnej kombinácie.</p>
<p><strong>Orlistat (Xenical).</strong> Nízka systémová absorpcia nedokladá bezpečnosť pri dialýze. Podľa <a href="https://www.ema.europa.eu/en/documents/product-information/xenical-epar-product-information_en.pdf#page=2">európskeho SPC (časť 4.2)</a> sa účinok u pacientov s poruchou funkcie obličiek neskúmal. V <a href="https://www.ema.europa.eu/en/documents/product-information/xenical-epar-product-information_en.pdf#page=3">časti 4.4</a> sa uvádza riziko hyperoxalúrie a oxalátovej nefropatie, ktoré je vyššie pri CKD alebo deplécii objemu.</p>
<p><strong>Topiramát v monoterapii.</strong> Použitie na redukciu hmotnosti je mimo schválenej indikácie. Údaje o odstránení lieku hemodialýzou pri liečbe schválených indikácií nie sú podkladom na automatické dopĺňanie dávky pri liečbe obezity.</p>

<h2>Čo si overiť pred rozhodnutím o liečbe</h2>
<ul>
<li>Skontrolovať indikáciu, konkrétny prípravok a funkciu obličiek podľa ukazovateľa uvedeného v jeho SPC. Klírens kreatinínu a eGFR nie sú zameniteľné.</li>
<li>Nezamieňať výraz „neodporúča sa“ za „kontraindikované“, ani chýbajúcu renálnu úpravu dávky za doklad o prínose pri dialýze.</li>
<li>Pri úvahách o znižovaní hmotnosti hodnotiť aj výživový stav, svalovú hmotu, zmeny objemu tekutín a toleranciu liečby. Pokles hmotnosti sám osebe nehovorí, či pacient stráca tuk, svaly alebo tekutinu.</li>
</ul>
<hr>
<p><em><strong>Východiskový článok:</strong> Pooja Budhiraja, Babak J. Orandi. Obesity Management in End-Stage Kidney Disease: Pathways to Improve Kidney Transplant Access. Am J Kidney Dis. 2026;88(1):154-165. <a href="https://doi.org/10.1053/j.ajkd.2025.11.019">DOI</a>; <a href="https://pubmed.ncbi.nlm.nih.gov/41905619/">PubMed</a>. Regulačné informácie v tejto oprave vychádzajú z európskych SPC pre jednotlivé lieky, uvedených pri príslušných tvrdeniach.</em></p>
HTML;

if (in_array('--check-content', $argv ?? [], true)) {
    echo $content, PHP_EOL;
    exit;
}
require_once __DIR__ . '/db_config.php';
/** @var PDO|null $pdo */
if (!($pdo ?? null) instanceof PDO) {
    fwrite(STDERR, "Pripojenie k databáze nie je dostupné.\n");
    exit(1);
}
require_once __DIR__ . '/pdf_generator.php';

$select = $pdo->prepare('SELECT * FROM articles WHERE slug = :slug AND is_published = 1');
$select->execute(['slug' => $slug]);
$article = $select->fetch(PDO::FETCH_ASSOC);
if ($article === false || $select->fetch(PDO::FETCH_ASSOC) !== false) {
    fwrite(STDERR, "Existujúci zverejnený článok sa nedá jednoznačne nájsť.\n");
    exit(1);
}
$pdfName = $slug . '.pdf';
$pdfPath = __DIR__ . '/pdf/' . $pdfName;
$backupPath = null;
try {
    if (!articlePdfAvailable() || articlePdfIsProtected($slug)) {
        throw new RuntimeException('Automatická regenerácia tohto PDF nie je dostupná.');
    }
    $pdo->beginTransaction();
    $update = $pdo->prepare(
        'UPDATE articles SET title = :title, content = :content, excerpt = :excerpt '
        . 'WHERE id = :id AND slug = :slug AND is_published = 1'
    );
    $update->execute(['title' => $title, 'content' => $content, 'excerpt' => $excerpt,
        'id' => $article['id'], 'slug' => $slug]);
    if (is_file($pdfPath)) {
        $backupPath = dirname($pdfPath) . '/.' . $slug . '-' . bin2hex(random_bytes(6)) . '.bak';
        if (!rename($pdfPath, $backupPath)) {
            $backupPath = null;
            throw new RuntimeException('Pôvodné PDF sa nepodarilo zálohovať.');
        }
    }
    $rewrotePdf = true;
    $article = array_replace($article, ['title' => $title, 'content' => $content, 'excerpt' => $excerpt]);
    $pdf = generateArticlePdf($pdo, $article, true);
    if (!$pdf['ok'] || !empty($pdf['skipped']) || !empty($pdf['error']) || $pdf['file'] !== $pdfName
        || file_get_contents($pdfPath, false, null, 0, 5) !== '%PDF-') {
        throw new RuntimeException('Opravené PDF sa nepodarilo vytvoriť.');
    }
    $pdo->commit();
} catch (Throwable $error) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    if ($backupPath !== null && is_file($backupPath)) {
        if (!rename($backupPath, $pdfPath)) {
            fwrite(STDERR, "Pôvodné PDF sa nepodarilo obnoviť.\n");
        }
    } elseif (!empty($rewrotePdf) && is_file($pdfPath)) {
        unlink($pdfPath);
    }
    fwrite(STDERR, $error->getMessage() . PHP_EOL);
    exit(1);
}
if ($backupPath !== null) {
    unlink($backupPath);
}
printf("Aktualizovaný článok %d a PDF %s; pôvodné zverejnenie %s; 0 avíz.\n",
    $article['id'], $pdfName, $article['published_at']);
