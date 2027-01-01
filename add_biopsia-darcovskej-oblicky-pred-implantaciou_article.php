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
    'title' => 'Vplyv biopsie pred implantáciou na rozhodnutie prijať darcovskú obličku',
    'slug' => 'biopsia-darcovskej-oblicky-pred-implantaciou',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Z obličiek, ktoré centrum po biopsii odmietlo, transplantovali 36 % inde. Pri hodnotení významu biopsie treba sledovať aj osud orgánov, ktoré sa do porovnania prežívania štepov nedostali.',
    'content' => <<<'HTML'
<p>Ak transplantačné centrum po prečítaní bioptického nálezu odmietne ponúkanú obličku, ďalší osud orgánu sa v jeho vlastných výsledkoch transplantácií už neobjaví. Obličku môže prijať iné centrum alebo sa napokon nepoužije. V prvom prípade sa dá aspoň čiastočne zistiť, ako fungovala u iného príjemcu. V druhom už nikdy nebudeme vedieť, ako dlho by mohla slúžiť.</p>
<p>Pri hodnotení prínosu biopsie pred implantáciou preto nestačí porovnať prežívanie transplantovaných obličiek s biopsiou a bez nej. Záleží aj na tom, ktoré obličky po vyšetrení vypadli z výberu. Prospektívna štúdia jedného amerického centra umožňuje sledovať obidve fázy tohto rozhodovania. [1]</p>
<figure><img src="img/biopsia-darcovskej-oblicky-pred-implantaciou.webp" width="1600" height="1000" alt="Podložné sklíčko s úzkym rezom z bioptickej vzorky obličky pred mikroskopom." loading="lazy"></figure>
<h2>Od ponuky orgánu po transplantáciu</h2>
<p>Od júna 2019 do júna 2021 posúdili autori 882 obličiek od zosnulých darcov. Bez biopsie transplantovali 41 % obličiek. Pri ostatných 59 % vykonali biopsiu. Z obličiek vyšetrených biopsiou centrum prijalo 56,6 % a odmietlo 43,4 %. Odmietnuté obličky mali vyššie skóre chronických zmien (p &lt; 0,001). [1]</p>
<p>Odmietnutie v tomto centre neviedlo vždy k vyradeniu orgánu. Z odmietnutých obličiek sa 36 % transplantovalo na inom pracovisku a 64 % sa nevyužilo. Oba podiely sa vzťahujú výlučne na obličky odmietnuté po biopsii. Ak by sme ich vztiahli na všetky biopsie alebo na všetkých 882 ponúknutých obličiek, podstatne by sme zmenili význam výsledku. [1]</p>
<p>Ani poradie udalostí nedokazuje, že jediným dôvodom odmietnutia bol bioptický nález. Rozhodovanie sa začalo ešte pred odberom tkaniva, keď tím vyhodnotil dostupné údaje o darcovi a rozhodol sa, že potrebuje ďalšie vyšetrenie. Následne posudzoval aj to, pre koho by bola daná oblička vhodná. Samotné prijatie orgánu iným centrom preto nie je dôkazom chybného pôvodného rozhodnutia.</p>
<h2>Ktoré dve skupiny sa stretli v analýze prežívania</h2>
<p>Príjemcovia obličiek vyšetrených biopsiou čakali na transplantáciu dlhšie. Orgán sa k nim dostal neskôr v poradí ponúk a mali vyššie skóre odhadovaného prežívania po transplantácii (Estimated Post Transplant Survival, EPTS). Údaje svedčia o tom, že sa líšili aj príjemcovia, hoci dôvodom na biopsiu boli vlastnosti ponúkaného orgánu. [1]</p>
<p>Pri sledovaní trvajúcom 45 mesiacov dosiahlo prežívanie štepu pri cenzurovaní úmrtí príjemcov 94,7 % v skupine s biopsiou a 94,6 % v skupine bez biopsie. Pomer hazardov bol 1,00 s 95 % intervalom spoľahlivosti od 0,50 do 1,98 (p = 0,99). Úmrtie príjemcu s funkčným štepom sa pri takomto výpočte nezapočítava ako zlyhanie transplantovanej obličky. Údaj teda nevyjadruje pravdepodobnosť, že príjemca bude po uvedenom čase žiť s funkčnou obličkou. [1]</p>
<p>Bodové odhady sú mimoriadne blízke. Interval spoľahlivosti pritom pripúšťa približne polovičný aj takmer dvojnásobný hazard zlyhania štepu. Štúdia nebola randomizovaným porovnaním dvoch stratégií výberu orgánov s vopred určenou hranicou rovnocennosti. Vysoká hodnota p nám nehovorí, aký veľký rozdiel by sme ešte pokladali za klinicky prijateľný.</p>
<h2>Dve vysvetlenia toho istého pozorovania</h2>
<p>Ak sa z rizikovejších obličiek podarilo pomocou biopsie vybrať tie, ktoré mali dobrú vyhliadku na dlhodobú funkciu, podobné prežívanie prijatých štepov by bolo zlučiteľné s prínosom biopsie. Rovnako dobre si však možno predstaviť, že pri niektorých nepoužitých obličkách bol nález nepriaznivejší ako skutočný stav väčšiny parenchýmu. Aj po vyradení potenciálne použiteľných orgánov by prežívanie zostávajúcich štepov mohlo vyzerať veľmi dobre.</p>
<p>Na rozlíšenie týchto možností by bolo užitočné poznať aj dlhodobé výsledky obličiek prijatých inde a vývoj zdravotného stavu pacientov, ktorí po odmietnutí ponuky čakali ďalej. Abstrakt tieto porovnania neposkytuje. Nevieme z neho ani vyčísliť, koľkým ľuďom vyšetrenie umožnilo transplantáciu, ku ktorej by bez biopsie nedošlo. [1]</p>
<h2>Čo zachytí odobratá vzorka</h2>
<p>V párových vzorkách pred implantáciou a po obnovení prietoku krvi autori opísali vysokú hrubú zhodu, ale iba miernu zhodu stupňov chronických zmien podľa Banffskej klasifikácie po zohľadnení náhodnej zhody váženým koeficientom kappa. Nízke boli aj vnútrotriedne korelačné koeficienty pre počty glomerulov a artérií. Výsledok upozorňuje na rozdielne zastúpenie štruktúr vo vzorkách tej istej obličky. [1]</p>
<p>Ak sa väčšina nálezov sústreďuje v jednej kategórii, značná časť párov sa do nej môže zaradiť zhodne aj pri obmedzenej schopnosti rozlíšiť susedné stupne. Vysoká jednoduchá zhoda a oveľa menej priaznivá hodnota kappa sa preto navzájom nevylučujú. Pre rozhodovanie je obzvlášť citlivá situácia, keď môže presun o jediný stupeň zmeniť ochotu pracoviska orgán prijať.</p>
<p>Podobný problém skúmali Husain a spolupracovníci pri opakovaných odberových biopsiách. Zo súboru 1 011 transplantovaných obličiek malo 606 viacero biopsií. Pri celkovom rozdelení nálezov na optimálne a suboptimálne dosiahla hodnota kappa 0,15. Nález z prvej biopsie nesúvisel s prežívaním štepu, kým priaznivý nález z druhej s ním súvisel. Takmer vždy sa pritom prvá biopsia robila inde a druhá na vlastnom pracovisku. Úlohu poradia odberu preto nemožno jednoducho oddeliť od vplyvu pracoviska. [3]</p>
<h2>Čo by sa zmenilo pri širšej indikácii na biopsiu</h2>
<p>Pri spätnom posúdení by podľa autorov až 46 % obličiek transplantovaných bez biopsie spĺňalo americké kritériá siete pre odber a transplantáciu orgánov (Organ Procurement and Transplantation Network, OPTN) na jej vykonanie. Tento podiel sa týka obličiek, pri ktorých centrum na základe vtedajšieho klinického rozhodnutia pokračovalo priamo k transplantácii. [1]</p>
<p>Nevieme, ako by vyzerali ich bioptické nálezy. Ak by sa po zavedení širšej indikácie medzi vyšetrené orgány presunuli aj obličky s priaznivým klinickým hodnotením, zmenilo by sa zloženie oboch porovnávaných skupín. Podiel odmietnutých orgánov medzi všetkými biopsiami by potom mohol klesnúť aj bez zmeny ochoty prijať orgán s určitým histologickým nálezom.</p>
<p>Pre posúdenie výberového postupu je preto cenné zaznamenať predbežné rozhodnutie ešte pred sprístupnením histológie. Pri pôvodnom zámere obličku odmietnuť možno potom zistiť, koľkokrát priaznivejší nález otvoril cestu k jej použitiu. Pri pôvodnom zámere obličku prijať sa dá osobitne sledovať, ako často biopsia viedla k opačnému rozhodnutiu. Iba počet odmietnutí po vykonanej biopsii tieto situácie nerozlíši.</p>
<h2>Kedy môže výsledok zmeniť rozhodnutie</h2>
<p>Pracovná skupina Banff pre biopsie v čase transplantácie odporúča zvážiť biopsiu vtedy, keď by sa podľa klinického posúdenia oblička považovala za nevhodnú na použitie. Histologický nález má tím hodnotiť spolu s klinickými údajmi. Pracovná skupina podporuje aj využitie digitalizovaných preparátov na sprístupnenie hodnotenia skúseným nefropatológom. [2]</p>
<p>Pred odberom tkaniva má zmysel pomenovať konkrétnu neistotu. Aký nález by ešte umožnil prijať obličku, ktorú by sme inak odmietli? Ak dostaneme výsledok s malým počtom glomerulov alebo bez dostatočne zastúpených artérií, ktoré časti pôvodnej otázky zostali otvorené? Pri rozhovore o ďalšom postupe treba k neistote odhadu funkcie štepu pripočítať aj dôsledky ďalšieho čakania pre konkrétneho príjemcu.</p>
<p>Sledovanie orgánu až za hranicu rozhodnutia vlastného centra je na tejto štúdii zvlášť cenné. Pripomína, že výsledkom výberu darcovských obličiek je aj počet uskutočnených transplantácií a osud zostávajúcich kandidátov. Samotná krivka prežívania prijatých štepov túto časť rozhodovania nezachytí.</p>
<h2>Literatúra a ďalšie zdroje</h2>
<ol>
<li><small><em>Hay Me Me, Carrie Jadlowiec, Bassam G Abu Jawdeh, Pooja Budhiraja, Hasan Khamash, Amit Mathur, Kunam S Reddy, Duke Butterfield, Maxwell Smith, Raymond Heilman. Prospective Study of Preimplantation Biopsy Findings in Deceased Donor Kidney Transplantation (DDKT). American Journal of Transplantation. 2026, publikované online. <a href="https://doi.org/10.1016/j.ajt.2026.12.327" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ajt.2026.12.327</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43250769/" target="_blank" rel="noopener noreferrer">PubMed 43250769</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S1600613526032739" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Syed Ali Husain, Desley Neil, Adnan Sharif, Maarten Naesens, Parmjeet Randhawa, Banff Time-Zero Biopsies Working Group. Preimplantation Histopathologic Assessment of Deceased Donor Kidneys: Recommendations from the Banff Time-Zero Biopsy Working Group. Journal of the American Society of Nephrology. 2025, 36 (12), 2505 až 2513. <a href="https://doi.org/10.1681/ASN.0000000820" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.0000000820</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40658487/" target="_blank" rel="noopener noreferrer">PubMed 40658487</a> · <a href="https://www.ovid.com/10.1681/ASN.0000000820" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>S Ali Husain, Kristen L King, Ibrahim Batal, Geoffrey K Dube, Isaac E Hall, Corey Brennan, M Barry Stokes, R John Crew, Dustin Carpenter, Hector Alvarado Verduzco, Raphael Rosen, Shana Coley, Eric Campenot, Dominick Santoriello, Adler Perotte, Karthik Natarajan, Vivette D D'Agati, David J Cohen, Lloyd E Ratner, Glen Markowitz, Sumit Mohan. Reproducibility of Deceased Donor Kidney Procurement Biopsies. Clinical Journal of the American Society of Nephrology. 2020, 15 (2), 257 až 264. <a href="https://doi.org/10.2215/CJN.09170819" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.09170819</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31974289/" target="_blank" rel="noopener noreferrer">PubMed 31974289</a> · <a href="https://www.ovid.com/10.2215/CJN.09170819" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$suppressNewsletter = true;
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'suppress_newsletter' => $suppressNewsletter,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_biopsia-darcovskej-oblicky-pred-implantaciou_article',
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
