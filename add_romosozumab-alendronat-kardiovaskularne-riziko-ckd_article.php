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
    'title' => 'Romosozumab alebo alendronát pri CKD: kardiovaskulárne riziko v observačných údajoch',
    'slug' => 'romosozumab-alendronat-kardiovaskularne-riziko-ckd',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'TriNetX, 1 755 a 1 755 pacientov s CKD prevažne v štádiu G3: MACE-3 počas ročnej liečby HR 0,949 (0,765 až 1,177). Reziduálne skreslenie a široké intervaly bránia záveru o bezpečnosti.',
    'content' => <<<'HTML'
<p>Romosozumab je silný osteoanabolický liek, jeho použitie však od začiatku sprevádza kardiovaskulárna otázka. U pacientov s chronickou chorobou obličiek (CKD), ktorí majú vyššie kardiovaskulárne riziko aj vyššie riziko zlomenín, je táto otázka ešte naliehavejšia. Nová observačná štúdia z americkej databázy TriNetX porovnala 1 755 a 1 755 dospelých s CKD liečených romosozumabom alebo alendronátom. Počas ročnej liečby nezistila štatisticky preukázateľný rozdiel v závažných kardiovaskulárnych príhodách. [1]</p>
<p>Výsledok však nie je dôkazom bezpečnosti. Interval spoľahlivosti pripúšťa klinicky významný rozdiel oboma smermi, súbor tvorili prevažne pacienti v štádiu G3 a negatívny kontrolný ukazovateľ naznačil reziduálne skreslenie. [1]</p>
<figure><a href="img/romosozumab-alendronat-kardiovaskularne-riziko-ckd.webp" rel="noopener noreferrer" target="_blank"><img src="img/romosozumab-alendronat-kardiovaskularne-riziko-ckd.webp" alt="Poloschematická ilustrácia priesvitného stavca a panvovej kosti s jemnou trámčinou vedľa obrysu srdca a obličiek na tmavom pozadí." width="1600" height="1000" loading="lazy" decoding="async"></a><figcaption>Ilustračná poloschematická scéna: kosť, srdce a obličky ako tri orgány, ktorých riziká sa pri liečbe osteoporózy pri CKD prelínajú. Nejde o snímku pacienta.</figcaption></figure>
<h2>Prečo je otázka dôležitá</h2>
<p>Romosozumab je monoklonová protilátka proti sklerostínu. Zvyšuje novotvorbu kosti a zároveň tlmí jej resorpciu. V randomizovanom skúšaní ARCH dostalo 4 093 žien po menopauze s osteoporózou a prekonanou zlomeninou počas 12 mesiacov romosozumab 210 mg mesačne alebo alendronát 70 mg týždenne, potom obe skupiny alendronát. Romosozumab znížil riziko nových vertebrálnych zlomenín za 24 mesiacov o 48 % (6,2 % oproti 11,9 %) a riziko klinických zlomenín o 27 %. V prvom roku sa však pri romosozumabe vyskytlo viac adjudikovaných závažných kardiovaskulárnych nežiaducich udalostí: 2,5 % (50 z 2 040) oproti 1,9 % (38 z 2 014). [2]</p>
<p>Tento signál sa premietol do regulácie. Európska lieková agentúra uvádza, že Evenity je indikovaný na liečbu ťažkej osteoporózy u žien po menopauze s vysokým rizikom zlomenín a nesmie sa podať pacientom, ktorí prekonali infarkt myokardu alebo cievnu mozgovú príhodu. [3]</p>
<p>Ľudia s CKD sú v tomto bode zraniteľní dvojako. Majú vyššie riziko zlomenín aj kardiovaskulárnych príhod a časť liekov na osteoporózu sa pri zníženej filtrácii používa obmedzene. Alendronát sa pri klírense kreatinínu pod 35 ml/min neodporúča a ďalšie bisfosfonáty majú podobné obmedzenia, takže pri pokročilejšej CKD sa voľba zužuje.</p>
<h2>Metodika štúdie</h2>
<p>Chi-Ruei Li a spoluautori použili sieť TriNetX US Collaborative Network, ktorá združuje elektronické zdravotné záznamy amerických zdravotníckych organizácií. Zaradili dospelých vo veku 40 až 90 rokov s CKD, ktorí začali liečbu romosozumabom alebo alendronátom od 1. 4. 2019, teda od schválenia romosozumabu v USA, do 1. 7. 2025. [1]</p>
<p>Vylúčili pacientov s akútnou kardiovaskulárnou príhodou počas 365 dní pred začiatkom liečby a pacientov, ktorí predtým užívali druhý zo sledovaných liekov. Iné lieky na osteoporózu vyvážili párovaním. Po párovaní podľa skóre náchylnosti (propensity score) v pomere 1 : 1 zostalo v každej skupine 1 755 pacientov. Výsledky sledovali 1 095 dní a zvlášť v intervaloch 1 až 365 a 366 až 1 095 dní. Primárnym ukazovateľom bol trojzložkový ukazovateľ závažných kardiovaskulárnych príhod (MACE-3), sekundárnymi jeho zložky a akútne srdcové zlyhanie. Autori zaradili aj negatívny kontrolný ukazovateľ na odhad reziduálneho skreslenia. [1]</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Výsledky romosozumabu oproti alendronátu pri CKD" tabindex="0">
<table>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">Obdobie</th><th scope="col">HR romosozumab oproti alendronátu (95 % IS)</th></tr></thead>
<tbody>
<tr><th scope="row">MACE-3</th><td>12 mesiacov liečby</td><td>0,949 (0,765 až 1,177)</td></tr>
<tr><th scope="row">Celková mortalita</th><td>12 mesiacov liečby</td><td>1,183 (0,849 až 1,650)</td></tr>
<tr><th scope="row">Srdcové zlyhanie</th><td>12 mesiacov liečby</td><td>0,629 (0,431 až 0,918)</td></tr>
<tr><th scope="row">MACE-3</th><td>1 095 dní</td><td>0,934 (interval v abstrakte neuvedený)</td></tr>
<tr><th scope="row">Negatívny kontrolný ukazovateľ</th><td>1 095 dní</td><td>0,797 (interval v abstrakte neuvedený)</td></tr>
</tbody>
</table>
</div>
<p>Autori uzatvárajú, že v kohorte prevažne v štádiu G3 sa nepreukázal štatisticky zistiteľný rozdiel v kardiovaskulárnom riziku a že intervaly spoľahlivosti zostávajú zlučiteľné s klinicky významnými rozdielmi oboma smermi. [1]</p>
<h2>Ako výsledky čítať</h2>
<p><strong>Neprítomnosť rozdielu nie je rovnocennosť.</strong> HR 0,949 s intervalom 0,765 až 1,177 je zlučiteľný s poklesom rizika o štvrtinu aj so vzostupom o pätinu. Štúdia nebola navrhnutá ako test rovnocennosti a takú otázku zodpovedať nemôže.</p>
<p><strong>Negatívny kontrolný ukazovateľ.</strong> Negatívny kontrolný ukazovateľ je výsledok, ktorý by liečba nemala ovplyvniť. Ak sa aj pri ňom ukáže „účinok“, skupiny sa líšia niečím, čo párovanie nezachytilo. HR 0,797 pri negatívnom kontrolnom ukazovateli je dokonca ďalej od 1 než HR pre MACE-3 za rovnaké obdobie (0,934). Pacienti liečení romosozumabom teda mali pravdepodobne celkovo nižšie riziko udalostí z dôvodov, ktoré databáza nezachytila. Abstrakt neuvádza, aký negatívny kontrolný ukazovateľ autori použili.</p>
<p><strong>Výber pacientov.</strong> Lekári sa romosozumabu u pacientov s vysokým kardiovaskulárnym rizikom vyhýbajú, v Európe je pri prekonanom infarkte alebo cievnej mozgovej príhode kontraindikovaný. [3] Aj samotné kritériá štúdie vylúčili čerstvé kardiovaskulárne príhody. Takýto výber pacientov do liečby posúva výsledky observačnej štúdie v prospech romosozumabu. Nižší výskyt srdcového zlyhania (HR 0,629) preto nepovažujeme za dôkaz ochranného účinku. Ide skôr o ďalší prejav toho istého skreslenia.</p>
<p><strong>Mortalita.</strong> Numericky vyššia celková mortalita pri romosozumabe (HR 1,183) je štatisticky nevýznamná, ale v kontexte signálu z ARCH ju nemožno prehliadnuť. Bez randomizovaných údajov u pacientov s CKD zostáva otvorená.</p>
<h2>Čo vieme z randomizovaných skúšaní</h2>
<p>Post hoc analýza skúšaní FRAME a ARCH sa zamerala na kategórie eGFR. Mierne alebo stredne znížená eGFR bola na začiatku u 81 % účastníčok FRAME a 85 % účastníčok ARCH, čiastočne ako prejav veku. Prírastok kostnej denzity bol pri romosozumabe vyšší vo všetkých kategóriách. V ARCH romosozumab oproti alendronátu znížil relatívne riziko nových vertebrálnych zlomenín pri eGFR 30 až 59 ml/min o 51 % (95 % IS 5 až 75), pri eGFR 60 až 89 o 19 % (−28 až 49) a pri eGFR aspoň 90 o 57 % (1 až 81). Výskyt nežiaducich udalostí, asymptomatických poklesov kalcia a vývoj funkcie obličiek boli medzi kategóriami podobné. [4]</p>
<p>Tieto údaje sa týkajú mierne až stredne zníženej funkcie a vybraných účastníčok randomizovaných skúšaní. Pacientky so štádiom G4 a G5 ani dialyzovaní pacienti v nich prakticky neboli.</p>
<h2>Pokročilá CKD a dialýza</h2>
<p>Pri dialyzovaných pacientoch máme iba malé observačné súbory. V prospektívnej jednocentrovej štúdii 13 pacientov na hemodialýze stúpla po roku romosozumabu kostná denzita v driekovej chrbtici o 9,0 % (medián). Skóre kalcifikácie koronárnych artérií a hrudnej aorty sa počas roka mierne zvýšilo. [5] Systematický prehľad o vplyve denosumabu a romosozumabu na cievne kalcifikácie u dialyzovaných našiel k romosozumabu jedinú štúdiu, ktorá uvádzala významný vzostup kalciového skóre, a vo všetkých zaradených štúdiách sa vyskytla hypokalciémia po podaní lieku. [6] Ide o veľmi slabé dôkazy, ktoré nemožno použiť ani na upokojenie, ani na zákaz.</p>
<p>Pri pokročilej CKD je navyše diagnostika zložitejšia. Usmernenie KDIGO 2017 pre poruchy minerálového a kostného metabolizmu pri CKD (CKD-MBD) pripúšťa pri štádiu G3 s normálnym parathormónom liečbu osteoporózy podobne ako v bežnej populácii. Pri pokročilejšej CKD a biochemických odchýlkach CKD-MBD odporúča zohľadniť ich povahu a závažnosť a zvážiť biopsiu kosti, pretože nízka denzita môže zodpovedať aj adynamickej kostnej chorobe alebo osteitis fibrosa. [7]</p>
<h2>Klinický význam</h2>
<p>U ženy po menopauze s ťažkou osteoporózou, vysokým rizikom zlomenín a CKD v štádiu G3, ktorá neprekonala infarkt ani cievnu mozgovú príhodu, nová štúdia nepridáva dôvod romosozumab odmietnuť. Nemení však ani nutnosť individuálne zhodnotiť kardiovaskulárne riziko pred liečbou. Pri vysokom kardiovaskulárnom riziku zostáva rozhodovanie opatrné a pri prekonanom infarkte alebo cievnej mozgovej príhode je v EÚ liek kontraindikovaný. [3]</p>
<p>Na štádiá G4 a G5 a na dialyzovaných pacientov sa výsledok nedá preniesť. Pri romosozumabe aj denosumabe treba u nich počítať s hypokalciémiou a sledovať kalcium. [6]</p>
<h2>Limity</h2>
<ul>
<li>Observačný dizajn z elektronických záznamov s reziduálnym skreslením, ktoré naznačil negatívny kontrolný ukazovateľ.</li>
<li>Prevažne štádium G3. Pokročilá CKD a dialýza boli zastúpené nedostatočne.</li>
<li>Kritériá vylúčenia (čerstvá kardiovaskulárna príhoda) a klinická prax vyberajú do liečby romosozumabom ľudí s nižším kardiovaskulárnym rizikom.</li>
<li>Abstrakt neuvádza absolútne riziká, definíciu CKD v databáze ani typ negatívneho kontrolného ukazovateľa.</li>
<li>Alendronát nie je neutrálny komparátor a jeho kardiovaskulárny profil sa v tejto štúdii nehodnotil.</li>
</ul>
<h2>Záver</h2>
<p>Observačné údaje z TriNetX neukazujú pri romosozumabe u pacientov s CKD prevažne v štádiu G3 nadmerné kardiovaskulárne riziko v porovnaní s alendronátom. Široké intervaly spoľahlivosti a reziduálne skreslenie však neumožňujú hovoriť o preukázanej bezpečnosti. Výsledok sa netýka pokročilej CKD ani dialyzovaných pacientov a nemení kontraindikáciu pri prekonanom infarkte alebo cievnej mozgovej príhode.</p>
<hr>
<p><em>Článok je určený zdravotníckym pracovníkom. Pri predpisovaní vychádzajte z aktuálneho súhrnu charakteristických vlastností lieku (EMA, ŠÚKL).</em></p>
<h2>Literatúra</h2>
<ol>
<li><small><em>Chi-Ruei Li, Hsu-Tung Lee, Tse-Yu Chen, Kuan-Kai Tung, Ya-Lien Deng, Cheng-Ying Lee, Tsung-Hsien Lee. Cardiovascular outcomes associated with romosozumab versus alendronate in chronic kidney disease. Osteoporos Int. 2026. Online pred tlačou 9. 12. 2026. DOI: 10.1007/s00198-026-08346-2. <a href="https://pubmed.ncbi.nlm.nih.gov/43158729/" target="_blank" rel="noopener noreferrer">PubMed 43158729</a> · <a href="https://doi.org/10.1007/s00198-026-08346-2" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kenneth G Saag, Jeffrey Petersen, Maria Luisa Brandi, Andrew C Karaplis, Mattias Lorentzon, Thierry Thomas, Judy Maddox, Michelle Fan, Paul D Meisner, Andreas Grauer. Romosozumab or Alendronate for Fracture Prevention in Women with Osteoporosis. N Engl J Med. 2017;377(15):1417-1427. DOI: 10.1056/NEJMoa1708322. <a href="https://pubmed.ncbi.nlm.nih.gov/28892457/" target="_blank" rel="noopener noreferrer">PubMed 28892457</a> · <a href="https://doi.org/10.1056/NEJMoa1708322" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>European Medicines Agency. Evenity (romosozumab): EPAR, prehľad lieku. <a href="https://www.ema.europa.eu/en/medicines/human/EPAR/evenity" target="_blank" rel="noopener noreferrer">ema.europa.eu</a></em></small></li>
<li><small><em>Paul D Miller, Jonathan D Adachi, Ben-Hur Albergaria, Angela M Cheung, Arkadi A Chines, Evelien Gielen, Bente L Langdahl, Akimitsu Miyauchi, Mary Oates, Ian R Reid, Norma Ruiz Santiago, Mark Vanderkelen, Zhenxun Wang, Zhigang Yu. Efficacy and Safety of Romosozumab Among Postmenopausal Women With Osteoporosis and Mild-to-Moderate Chronic Kidney Disease. J Bone Miner Res. 2022;37(8):1437-1445. DOI: 10.1002/jbmr.4563. <a href="https://pubmed.ncbi.nlm.nih.gov/35466448/" target="_blank" rel="noopener noreferrer">PubMed 35466448</a> · <a href="https://doi.org/10.1002/jbmr.4563" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Tomohiro Saito, Masahide Mizobuchi, Tadashi Kato, Taihei Suzuki, Yasuro Fujiwara, Naoaki Kanamori, Mikio Makuuchi, Hirokazu Honda. One-Year Romosozumab Treatment Followed by One-Year Denosumab Treatment for Osteoporosis in Patients on Hemodialysis: An Observational Study. Calcif Tissue Int. 2023;112(1):34-44. DOI: 10.1007/s00223-022-01031-6. <a href="https://pubmed.ncbi.nlm.nih.gov/36287217/" target="_blank" rel="noopener noreferrer">PubMed 36287217</a> · <a href="https://doi.org/10.1007/s00223-022-01031-6" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Dueanchonnee Sribenjalak, Hyeonmok Kim, Peter R Ebeling, Alexander J Rodríguez. Effects of denosumab or romosozumab on vascular calcification in dialysis patients: a systematic review and meta-analysis. Kidney Blood Press Res. 2026. DOI: 10.1159/kbr/adjag010. <a href="https://pubmed.ncbi.nlm.nih.gov/42789463/" target="_blank" rel="noopener noreferrer">PubMed 42789463</a> · <a href="https://doi.org/10.1159/kbr/adjag010" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Markus Ketteler, Geoffrey A Block, Pieter Evenepoel, Masafumi Fukagawa, Charles A Herzog, Linda McCann, Sharon M Moe, Rukshana Shroff, Marcello A Tonelli, Nigel D Toussaint, Marc G Vervloet, Mary B Leonard. Executive summary of the 2017 KDIGO Chronic Kidney Disease-Mineral and Bone Disorder (CKD-MBD) Guideline Update: what's changed and why it matters. Kidney Int. 2017;92(1):26-36. DOI: 10.1016/j.kint.2017.04.006. <a href="https://pubmed.ncbi.nlm.nih.gov/28646995/" target="_blank" rel="noopener noreferrer">PubMed 28646995</a> · <a href="https://doi.org/10.1016/j.kint.2017.04.006" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
<p><small><em>Poznámka k dôkazom: hlavná štúdia bola spracovaná zo štruktúrovaného abstraktu v PubMed, plný text nebol dostupný. Údaje ARCH, post hoc analýzy FRAME a ARCH a štúdií pri dialýze sú z abstraktov v PubMed. Znenie indikácie a kontraindikácie Evenity bolo overené na stránke EMA. Výklad negatívneho kontrolného ukazovateľa a srdcového zlyhania je interpretáciou autora článku. Editoriál Pazianasa a Drüekeho v Am J Kidney Dis (2026) k inhibícii sklerostínu pri CKD-MBD nemá abstrakt a jeho obsah sme neoverovali, preto ho necitujeme.</em></small></p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=hypokalciemia-denosumab-romosozumab-dialyza">Hypokalciémia po liekoch na osteoporózu u dialyzovaných pacientov</a></li>
<li><a href="article.php?slug=osteoporoza-po-transplantacii-oblicky">Osteoporóza po transplantácii obličky</a></li>
</ul>
HTML,
]];

// Avíza sa pri publikovaní neposielajú (enqueue_newsletter = false), kým ich autor výslovne neschváli.
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'romosozumab-alendronat-kardiovaskularne-riziko-ckd',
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
