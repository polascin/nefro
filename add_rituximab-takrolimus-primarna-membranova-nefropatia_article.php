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
    'title' => 'Rituximab s takrolimom pri primárnej membránovej nefropatii',
    'slug' => 'rituximab-takrolimus-primarna-membranova-nefropatia',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'V retrospektívnej štúdii bola po šiestich mesiacoch remisia častejšia pri kombinovanej liečbe. Výber pacientov a čas hodnotenia podstatne ovplyvňujú výklad výsledku.',
    'content' => <<<'HTML'
<p>Ak pacientovi s membránovou nefropatiou po začatí imunosupresívnej liečby ustúpia opuchy, stúpne koncentrácia albumínu v sére a klesne proteinúria, pre pacienta je to podstatná zmena. Pri ďalšom rozhodovaní však potrebujeme vedieť aj to, či ustúpila imunologická aktivita choroby a či sa proteinúria po vysadení takrolimu opäť nezvýši.</p>
<p>Mingwei Jiang a spolupracovníci porovnali priebeh primárnej membránovej nefropatie pri troch spôsoboch liečby. Pacienti dostávali takrolimus, rituximab alebo oba lieky súčasne. Po šiestich mesiacoch dosiahlo úplnú alebo čiastočnú klinickú remisiu 77 % hodnotených pacientov pri kombinovanej liečbe, 53 % pri takrolime a 58 % pri rituximabe. Vysvetlenie tohto rozdielu sa začína už pri rozhodnutí, komu lekári predpísali ktorý liek. [1]</p>
<figure><img src="img/rituximab-takrolimus-primarna-membranova-nefropatia.webp" width="1600" height="1000" alt="Injekčná liekovka a kapsula znázorňujú kombináciu intravenóznej a perorálnej liečby." loading="lazy"></figure>
<h2>Rozdiely pred prvou dávkou</h2>
<p>Do retrospektívnej štúdie v jednom centre zaradili 482 pacientov s biopticky potvrdenou primárnou membránovou nefropatiou, ktorých hospitalizovali od januára 2022 do júna 2025. Takrolimus dostalo 198 pacientov, rituximab 119 a obidva lieky 165 pacientov. O výbere liečby rozhodoval ošetrujúci tím. [1]</p>
<p>Medián proteinúrie pri začatí liečby bol v skupine s takrolimom 2 736 mg za 24 hodín, v skupine s rituximabom 2 901 mg a pri kombinácii 5 018 mg. Medián koncentrácie albumínu v sére bol v rovnakom poradí 29,0 g/l, 28,6 g/l a 24,4 g/l. Podľa kritérií použitých v štúdii malo vysoké riziko progresie choroby 32 %, 37 % a 60 % pacientov. Už z mediánov vidieť, že do prvých dvoch skupín zaradili aj značný počet pacientov s proteinúriou pod hranicou nefrotického pásma. [1]</p>
<p>Označenie skupín podľa lieku môže zvádzať k predstave, že každý pacient v prvých dvoch skupinách užíval jediný imunosupresívny liek. Glukokortikoidy však súčasne dostávalo 48 % pacientov liečených takrolimom, 29 % pacientov liečených rituximabom a 12 % pacientov liečených kombináciou. Rozdiely v sprievodnej liečbe treba mať na pamäti aj pri čítaní údajov o infekciách a poruchách glukózovej tolerancie. [1]</p>
<p>Podľa metodiky začínali takrolimom v dennej dávke 0,05 až 0,1 mg/kg rozdelenej do dvoch dávok v odstupe 12 hodín. Cieľová koncentrácia v plnej krvi pred nasledujúcou dávkou bola 5 až 10 ng/ml. Rituximab podávali intravenózne v dávke 1 g v deň začatia liečby a na 14. deň. O ďalšom podaní rozhodovali po šiestich mesiacoch a pri nasledujúcich kontrolách podľa klinického a imunologického nálezu. Ide o liečebné režimy sledovaného pracoviska. [1]</p>
<h2>Čo autori pokladali za remisiu</h2>
<p>Úplná remisia vyžadovala proteinúriu najviac 0,3 g za 24 hodín pri stabilnej funkcii obličiek. Pri čiastočnej remisii musela proteinúria klesnúť aspoň o polovicu oproti východiskovej hodnote a dosiahnuť pásmo od 0,3 do 3,5 g za 24 hodín. Aj tu bola podmienkou stabilná funkcia obličiek. Koncentrácia kreatinínu v sére sa mala zvýšiť o menej ako 20 % oproti východiskovej hodnote alebo zostať v referenčnom rozpätí. [1]</p>
<p>Pri použití tejto definície záleží na východiskovej proteinúrii dvakrát. Určuje pravdepodobnosť, s akou sa pacient dostane pod absolútnu hranicu, aj veľkosť poklesu potrebného na splnenie relatívneho kritéria. Pacient s pôvodne vysokou proteinúriou môže mať pri čiastočnej remisii väčšie straty bielkovín močom ako iný pacient, ktorý kritériá remisie nesplnil.</p>
<p>Pred šesťmesačnou kontrolou zomreli šiesti pacienti. Zo zostávajúcich dosiahlo klinickú remisiu 104 zo 195 pri takrolime, 68 zo 117 pri rituximabe a 126 zo 164 pri kombinácii (p &lt; 0,001 pri porovnaní troch skupín). Úplnú remisiu dosiahlo v rovnakom poradí 32 (16 %), 17 (15 %) a 44 pacientov (27 %, p = 0,01). Vo všetkých skupinách tak k výsledku podstatne prispeli čiastočné remisie. [1]</p>
<h2>Ako čítať štvornásobný pomer šancí</h2>
<p>Po zohľadnení východiskových rozdielov v logistickom regresnom modeli bol pomer šancí na klinickú remisiu pri kombinácii oproti takrolimu 4,08 s 95 % intervalom spoľahlivosti od 2,03 do 8,20. Pri porovnaní s rituximabom bol 2,71 s 95 % intervalom spoľahlivosti od 1,35 do 5,45. [1]</p>
<p>Šanca je podiel pravdepodobnosti, že remisia nastane, a pravdepodobnosti, že nenastane. Pri takom častom výsledku, akým bola v tejto práci remisia, sa pomer šancí značne líši od pomeru pravdepodobností. Výrok, že pridaním rituximabu k takrolimu sa pravdepodobnosť remisie zoštvornásobila, by bol chybný.</p>
<p>V doplnkovej tabuľke S4 preto stojí za pozornosť odhad absolútneho rozdielu po štatistickej úprave. Oproti takrolimu vychádzal v prospech kombinácie rozdiel 25,6 percentuálneho bodu (95 % interval spoľahlivosti od 15,0 do 36,3), oproti rituximabu 18,2 percentuálneho bodu (od 6,6 do 29,9). Sú to dva samostatné modelové odhady. Nemožno ich priamo stotožniť s rozdielom medzi zaokrúhlenými percentami z tabuľky výsledkov. [1]</p>
<p>Ani rozsiahla štatistická úprava nedokáže spätne zabezpečiť náhodné rozdelenie liečby. Rozhodovanie lekára mohlo ovplyvniť aj tempo zmien proteinúrie pred hospitalizáciou alebo dôvod, pre ktorý sa u konkrétneho pacienta niektorému lieku vyhol. V doplnkovej analýze sa autori zaoberali aj možným vplyvom vyradenia 126 pacientov s neúplnými východiskovými údajmi alebo záznamami z kontrol. Chýbajúci priebeh choroby sa dá v takomto výpočte len modelovať. [1]</p>
<h2>Proteinúria a protilátky nemusia ustupovať súčasne</h2>
<p>U pacientov, ktorí mali na začiatku dokázateľné protilátky proti receptoru pre fosfolipázu A2 typu M (anti-PLA2R), definovali imunologickú remisiu ako vymiznutie týchto protilátok. Po prvom negatívnom výsledku ich podľa metodiky prestali vyšetrovať. Takto možno zachytiť čas prvej negativity. O prípadnom opätovnom objavení sa protilátok pred klinickým relapsom poskytuje tento postup podstatne menej informácií. [1]</p>
<p>Takrolimus patrí medzi inhibítory kalcineurínu. K skorému poklesu proteinúrie môže prispieť aj jeho pôsobenie na podocyty. Po ústupe tvorby patogénnych protilátok zasa môže proteinúria určitý čas pretrvávať. Rozdiel v proteinúrii po šiestich mesiacoch preto sám osebe nevysvetľuje, či bola kombinácia účinnejšia pri potlačení autoimunitného procesu. [1, 2]</p>
<p>Po roku malo hodnotiteľný výsledok 371 pacientov. V remisii bolo 68 % pacientov liečených takrolimom, 58 % pri rituximabe a 81 % pri kombinácii. Po dvoch rokoch sú v tabuľke už len údaje o 200 pacientoch. Zmena podielu remisií medzi kontrolami môže súvisieť aj s tým, ktorí pacienti sa dožili príslušnej kontroly a ako dlho ich pracovisko sledovalo. Z týchto prierezových údajov nezistíme, koľkí zostali nepretržite v remisii po vysadení takrolimu. [1]</p>
<p>Pri osobitnej analýze času do remisie autori zohľadnili aj udalosti, ktoré menia možnosť pozorovať odpoveď na pôvodnú liečbu. Patrili k nim nasadenie ďalšieho imunosupresíva, úmrtie a začatie pravidelnej dialyzačnej liečby. Táto analýza má iný význam ako podiel pacientov v remisii v deň kontroly. [1]</p>
<h2>Kto sa dostal do menovateľa pri hodnotení relapsov</h2>
<p>V priebehu sledovania dosiahlo úplnú remisiu 241 pacientov. Po nej zaznamenali relaps u 38 z 91 pacientov liečených takrolimom, u 3 zo 49 pri rituximabe a u 16 zo 101 pri kombinovanej liečbe. Autori za relaps považovali stratu už dosiahnutej remisie spojenú so vzostupom proteinúrie aspoň na dvojnásobok najnižšej hodnoty počas remisie. [1]</p>
<p>Týchto 241 pacientov nemožno stotožniť s 93 pacientmi, ktorí boli v úplnej remisii pri šesťmesačnej kontrole. Časť pacientov dosiahla úplnú remisiu neskôr. Pacientovi, u ktorého proteinúria klesala pomaly, preto mohol po dosiahnutí remisie do konca sledovania zostať len krátky čas, v ktorom sa dal zachytiť relaps. Navyše už porovnávame vybraných pacientov, ktorí na úvodnú liečbu odpovedali.</p>
<p>Aj ďalšie podávanie rituximabu mení význam dlhodobého porovnania. V skupine s rituximabom dostalo udržiavaciu liečbu týmto liekom 56 zo 119 pacientov, pri kombinácii 81 zo 165. Autori uvádzajú, že ďalšie dávky podali až po zhodnotení primárneho výsledku. Pri hodnotení dvojročného priebehu by nás zaujímalo aj to, podľa akého nálezu a kedy sa lekár u jednotlivých pacientov rozhodol liečbu zopakovať. [1]</p>
<h2>Možné vysvetlenie účinku kombinácie</h2>
<p>Autori uvažujú o tom, či pri veľkej proteinúrii nemôžu straty rituximabu močom znížiť množstvo lieku dostupné v krvnom obehu. Ak by takrolimus dostatočne skoro znížil proteinúriu, mohol by tieto straty obmedziť. Vyšší podiel imunologických remisií pri kombinácii v osobitnej analýze je s touto predstavou zlučiteľný. [1]</p>
<p>Na jej overenie by bolo potrebné sledovať koncentrácie rituximabu v krvi a v moči v časovej súvislosti s poklesom proteinúrie, zmenami počtu B-lymfocytov a vývojom titra anti-PLA2R. Zo samotného poradia klinických výsledkov sa nedá rozlíšiť, či takrolimus ovplyvnil množstvo dostupného rituximabu alebo či sa účinky oboch liekov na proteinúriu sčítali iným mechanizmom.</p>
<h2>Čo vieme z randomizovaných skúšaní</h2>
<p>V randomizovanej štúdii MENTOR porovnávali rituximab s cyklosporínom. Po 24 mesiacoch bolo v úplnej alebo čiastočnej remisii 60 % pacientov pri rituximabe a 20 % pri cyklosporíne. Pri hodnotení inhibítora kalcineurínu má teda význam sledovať aj obdobie po ukončení jeho podávania. [3]</p>
<p>V štúdii STARMEN dostala jedna skupina striedavo glukokortikoidy a cyklofosfamid. V druhej skupine začali takrolimom a rituximab podali až po šiestich mesiacoch. Po 24 mesiacoch dosiahlo úplnú alebo čiastočnú remisiu 36 zo 43 pacientov v prvej a 25 zo 43 v druhej skupine. V novom retrospektívnom súbore podávali rituximab už na začiatku. Výsledok štúdie STARMEN preto nerieši otázku, či súbežné začatie oboch liekov prináša oproti samotnému rituximabu trvalý úžitok. [1, 4]</p>
<h2>Cena skorej odpovede</h2>
<p>Aspoň jednu nežiaducu udalosť zaznamenali u 52 % pacientov pri takrolime, 58 % pri rituximabe a 57 % pri kombinácii (p = 0,44). Infekciu však prekonalo 13 pacientov (7 %), 18 pacientov (15 %) a 25 pacientov (15 %, p = 0,02). Podobný celkový podiel nežiaducich udalostí môže zakrývať klinicky dôležité rozdiely medzi jednotlivými druhmi komplikácií. Pri nerovnakej dĺžke sledovania a rozdielnej sprievodnej liečbe nemožno z týchto počtov určiť, akú časť infekcií spôsobil konkrétny liek. [1]</p>
<p>Odporúčania iniciatívy Kidney Disease: Improving Global Outcomes (KDIGO) vychádzajú pri voľbe imunosupresie z rizika progresie choroby. Osobitne zaujímavou skupinou pre priame randomizované porovnanie sú pacienti s pretrvávajúcim ťažkým nefrotickým syndrómom, u ktorých záleží aj na rýchlosti poklesu proteinúrie. Popri čase do prvej remisie bude rozhodujúce, koľkí z nich zostanú v remisii po ukončení liečby takrolimom, s akou funkciou obličiek a po koľkých infekčných komplikáciách. [1, 2]</p>
<h2>Literatúra a ďalšie zdroje</h2>
<ol>
<li><small><em>Mingwei Jiang, Rui Lu, Lei Wei, Meilan Zhou, Yan Yu, Lijuan Zhao, Yichen Liu, Jin Zhao, Shiren Sun. Effectiveness and Safety of Rituximab-Tacrolimus Combination in Primary Membranous Nephropathy. Kidney International Reports. 2026, článok 107259, predbežná verzia po prijatí do tlače. <a href="https://doi.org/10.1016/j.ekir.2026.107259" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2026.107259</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/?term=10.1016%2Fj.ekir.2026.107259%5Bdoi%5D" target="_blank" rel="noopener noreferrer">PubMed, vyhľadanie podľa DOI</a> · <a href="https://www.sciencedirect.com/science/article/pii/S2468024926034923" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://ars.els-cdn.com/content/image/1-s2.0-S2468024926034923-mmc1.pdf" target="_blank" rel="noopener noreferrer">Príloha (PDF)</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) Glomerular Diseases Work Group. KDIGO 2021 Clinical Practice Guideline for the Management of Glomerular Diseases. Kidney International. 2021, 100 (4S), S1 až S276. <a href="https://doi.org/10.1016/j.kint.2021.05.021" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2021.05.021</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34556256/" target="_blank" rel="noopener noreferrer">PubMed 34556256</a> · <a href="https://www.sciencedirect.com/science/article/pii/S0085253821005627" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://kdigo.org/wp-content/uploads/2024/05/KDIGO-2021-Glomerular-Diseases-Guideline_English_2024-Chapter-Updates.pdf" target="_blank" rel="noopener noreferrer">Odporúčania (PDF)</a></em></small></li>
<li><small><em>Fernando C Fervenza, Gerald B Appel, Sean J Barbour, Brad H Rovin, Richard A Lafayette, Nabeel Aslam, Jonathan A Jefferson, Patrick E Gipson, Dana V Rizk, John R Sedor, James F Simon, Ellen T McCarthy, Paul Brenchley, Sanjeev Sethi, Carmen Avila-Casado, Heather Beanlands, John C Lieske, David Philibert, Tingting Li, Lesley F Thomas, Dolly F Green, Luis A Juncos, Lada Beara-Lasic, Samuel S Blumenthal, Amy N Sussman, Stephen B Erickson, Michelle Hladunewich, Pietro A Canetta, Lee A Hebert, Nelson Leung, Jay Radhakrishnan, Heather N Reich, Samir V Parikh, Debbie S Gipson, Dominic K Lee, Bruno R da Costa, Peter Jüni, Daniel C Cattran, MENTOR Investigators. Rituximab or Cyclosporine in the Treatment of Membranous Nephropathy. The New England Journal of Medicine. 2019, 381 (1), 36 až 46. <a href="https://doi.org/10.1056/NEJMoa1814427" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa1814427</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31269364/" target="_blank" rel="noopener noreferrer">PubMed 31269364</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa1814427" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Gema Fernández-Juárez, Jorge Rojas-Rivera, Anne-Els van de Logt, Joana Justino, Angel Sevillano, Fernando Caravaca-Fontán, Ana Ávila, Cristina Rabasco, Virginia Cabello, Alfonso Varela, Montserrat Díez, Guillermo Martín-Reyes, Marian Goicoechea Diezhandino, Luis F Quintana, Irene Agraz, Juan Ramón Gómez-Martino, Mercedes Cao, Antolina Rodríguez-Moreno, Begoña Rivas, Cristina Galeano, Jose Bonet, Ana Romera, Amir Shabaka, Emmanuelle Plaisier, Mario Espinosa, Jesus Egido, Alfonso Segarra, Gérard Lambeau, Pierre Ronco, Jack Wetzels, Manuel Praga, STARMEN Investigators. The STARMEN trial indicates that alternating treatment with corticosteroids and cyclophosphamide is superior to sequential treatment with tacrolimus and rituximab in primary membranous nephropathy. Kidney International. 2021, 99 (4), 986 až 998. <a href="https://doi.org/10.1016/j.kint.2020.10.014" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2020.10.014</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33166580/" target="_blank" rel="noopener noreferrer">PubMed 33166580</a> · <a href="https://www.sciencedirect.com/science/article/pii/S0085253820312515" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
HTML,
]];

$suppressNewsletter = true;
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'suppress_newsletter' => $suppressNewsletter,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_rituximab-takrolimus-primarna-membranova-nefropatia_article',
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
