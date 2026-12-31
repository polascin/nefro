<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
require_once __DIR__ . '/article_publisher.php';

/** @var PDO $pdo */
$articles = [[
    'title' => 'Transplantácia obličky pri mnohopočetnom myelóme. Ako posúdiť trvácnosť remisie?',
    'slug' => 'transplantacia-oblicky-mnohopocetny-myelom-remisia',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Po transplantácii obličky môže mnohopočetný myelóm progredovať bez preukázaného postihnutia štepu. Pri posudzovaní kandidáta na transplantáciu preto treba osobitne zvážiť prognózu myelómu, riziko opätovného poškodenia obličky a možnosti liečby pri relapse.',
    'content' => <<<'HTML'
<p><strong>Po transplantácii obličky môže mnohopočetný myelóm progredovať bez preukázaného postihnutia štepu. Pri posudzovaní kandidáta na transplantáciu preto treba osobitne zvážiť prognózu myelómu, riziko opätovného poškodenia obličky a možnosti liečby pri relapse.</strong></p>
<figure><img src="img/transplantacia-oblicky-mnohopocetny-myelom-remisia.webp" alt="Oblička darcu v konzervačnom roztoku pred transplantáciou" loading="lazy"></figure>
<p>V závere hematologického vyšetrenia môže byť uvedená kompletná remisia a pacient napriek tomu zostáva odkázaný na dialýzu. Liečbou sa podarilo potlačiť tvorbu monoklonálneho imunoglobulínu, ale rozsah nezvratného poškodenia obličiek už neumožnil obnovu ich funkcie. V tejto situácii sa pri príprave na transplantáciu vraciame aj k nálezom z obdobia, keď sa myelóm diagnostikoval. Potrebujeme vedieť, čo vtedy obličky poškodilo a podľa čoho by sme rovnaký proces rozpoznali v štepe. [1]</p>
<h2>Čo znamená stabilná remisia pre transplantačné centrum</h2>
<p>Odporúčanie 9.13.1.1 iniciatívy Kidney Disease: Improving Global Outcomes (KDIGO) z roku 2020 navrhuje pacientov s mnohopočetným myelómom z transplantácie obličky vylúčiť s výnimkou tých, ktorí absolvovali liečebný režim s potenciálom vyliečenia a sú v stabilnej remisii. Sila odporúčania a istota dôkazov sú označené stupňom 2D. Ide o slabé odporúčanie založené na dôkazoch s veľmi nízkou istotou. Samotné odporúčanie neurčuje, po koľkých mesiacoch možno pacienta zaradiť na čakaciu listinu. [2]</p>
<p>Silvie Rajnochová Bloudíčková v prehľade uvádza ako obvyklé minimum vo viacerých centrách veľmi dobrú čiastočnú odpoveď (VGPR, z anglického very good partial response). Rozoberá aj význam cytogenetického rizika a merateľnej reziduálnej choroby (MRD, z anglického measurable residual disease). Ide o klinické spresnenie výberu kandidátov v odbornej praxi. V texte odporúčania KDIGO nenájdeme ustanovenie, podľa ktorého by samotné dosiahnutie VGPR postačovalo na transplantáciu. [1, 2]</p>
<p>Pri hodnotení MRD má význam poznať aj spôsob vyšetrenia, jeho citlivosť a dátum odberu. Opakovane negatívny výsledok pri sledovaní poskytuje inú informáciu ako jediný negatívny nález po intenzívnej liečbe. Pre rozhodnutie o transplantácii obličky zatiaľ chýba overená hranica MRD, pod ktorou by sme mohli považovať riziko relapsu za prijateľné u každého pacienta. [1]</p>
<h2>Jedenásť pacientov, dvanásť transplantácií</h2>
<p>Heybeli a spolupracovníci vyhodnotili v Mayo Clinic 12 transplantácií obličky u 11 pacientov s mnohopočetným myelómom v rokoch 1994 až 2019. Jeden pacient podstúpil transplantáciu opakovane. Pri šiestich transplantáciách bola zdokumentovaná kompletná odpoveď podľa sprísnených kritérií, pri dvoch kompletná odpoveď, pri dvoch veľmi dobrá čiastočná odpoveď a pri dvoch čiastočná odpoveď. Súbor teda zahŕňal aj pacientov s menej hlbokou odpoveďou, než akú by dnes viaceré centrá požadovali. [1, 3]</p>
<p>Pri mediáne sledovania 40 mesiacov zaznamenali hematologickú progresiu po deviatich z dvanástich transplantácií. Pri troch z týchto deviatich epizód sa preukázalo aj obličkové postihnutie. V dvoch prípadoch s postihnutím transplantovanej obličky došlo k strate štepu. Ak by sme údaj 75 % z tejto práce interpretovali ako riziko recidívy myelómovej nefropatie v štepe, výrazne by sme ho nadhodnotili. [3]</p>
<p>Odhadované päťročné prežívanie štepu bolo 66 % a pacientov 61,4 %. Päť pacientov zomrelo s funkčným štepom. Aj v takom malom súbore teda vidno, prečo pri rozhodovaní nestačí odhadnúť pravdepodobnosť, že sa ochorenie vráti do transplantovanej obličky. Dĺžku života s funkčným štepom môže zásadne skrátiť aj priebeh hematologického ochorenia mimo obličky. [3]</p>
<h2>Komu patrí medián 24 mesiacov</h2>
<p>V českom prehľade sa pri opise pacientov liečených bortezomibom uvádza dlhšie prežívanie bez progresie s mediánom 24 mesiacov. V pôvodnej publikácii je tento údaj priradený opačnej skupine. U pacientov, ktorí dostali bortezomib pred transplantáciou alebo po nej, sa medián prežívania bez progresie počas sledovania nedosiahol. Medián 24 mesiacov sa týkal pacientov, ktorí bortezomib nikdy nedostali. Rozdiel nebol štatisticky významný (p = 0,281). [1, 3]</p>
<p>Nedosiahnutý medián neznamená, že v skupine nebola žiadna progresia. Odhadovaná krivka prežívania bez progresie počas hodnotiteľného obdobia neklesla na polovicu. Z výsledku nemožno vypočítať, o koľko mesiacov bortezomib predĺžil remisiu. Navyše sa pri rozdelení pacientov prihliadalo aj na liečbu, ktorú dostali až po transplantácii. V deň rozhodovania o zaradení na čakaciu listinu túto informáciu ešte nebolo možné poznať. [3]</p>
<h2>Odkedy počítať čas do transplantácie</h2>
<p>V sérii Shaha a spolupracovníkov podstúpili piati pacienti transplantáciu obličky po autológnej transplantácii krvotvorných buniek. Medián odstupu medzi oboma výkonmi bol 27 mesiacov. U dvoch pacientov došlo k relapsu myelómu po šiestich a šestnástich mesiacoch od transplantácie obličky. Z pozorovaného odstupu medzi výkonmi sa nedá odvodiť minimálna bezpečná čakacia lehota. [4]</p>
<p>V dokumentácii treba rozlíšiť dátum autológnej transplantácie krvotvorných buniek, dátum dosiahnutia najlepšej odpovede a obdobie, počas ktorého sa táto odpoveď opakovane potvrdila. Ak sa hĺbka odpovede menila ešte pri udržiavacej liečbe, čas od výkonu môže byť podstatne dlhší ako trvanie súčasnej remisie. Intervaly navrhované v prehľade preto treba čítať v súvislosti s rizikovým profilom pacienta. [1, 4]</p>
<h2>Čo si dohodnúť pred zaradením na čakaciu listinu</h2>
<p>Hematológ a transplantačný nefrológ potrebujú spoločný záver o doterajšom priebehu, hĺbke a trvaní odpovede, liečbe potrebnej na jej udržanie a možnostiach ďalšej liečby pri relapse. Z nefrologického hľadiska je užitočné priložiť pôvodnú biopsiu obličky, ak je k dispozícii, a výsledky vyšetrení monoklonálneho imunoglobulínu a voľných ľahkých reťazcov z obdobia aktívnej choroby aj remisie. [1, 3]</p>
<p>Po transplantácii môže byť prvým podnetom na nové vyšetrenie vzostup koncentrácie príslušného voľného ľahkého reťazca, nová proteinúria alebo zhoršenie funkcie štepu. Hematologický relaps a príčinu dysfunkcie štepu treba vyšetrovať súbežne. Ani pri potvrdenej progresii myelómu nemožno bez ďalšieho vyšetrenia pripísať každý vzostup kreatinínu recidíve pôvodného ochorenia. O príčine poškodenia môže rozhodnúť až biopsia štepu. [1, 3]</p>
<p>V oboch publikovaných súboroch sa sledovali pacienti, ktorí už výberom na transplantáciu prešli. Nevieme z nich určiť, ako by sa tým istým ľuďom darilo pri pokračovaní dialýzy. Pre konkrétneho kandidáta je preto podstatné, čo sa o stabilite jeho ochorenia dozvieme ďalším čakaním a čo ho medzitým bude stáť pokračovanie dialyzačnej liečby.</p>
<h2>Literatúra</h2>
<ol>
<li><small><em>Silvie Rajnochová Bloudíčková. Transplantace ledviny u pacientů se selháním ledvin při mnohočetném myelomu: současné možnosti. Postgraduální nefrologie. 2026;24(4):10-16. <a href="https://www.postgradualninefrologie.cz/cislo-xxiv-4/transplantace-ledviny-u-pacientu-se-selhanim-ledvin-pri-mnohocetnem-myelomu-souc/" target="_blank" rel="noopener noreferrer">Plný text u vydavateľa</a></em></small></li>
<li><small><em>Steven J Chadban, Curie Ahn, David A Axelrod, Bethany J Foster, Bertram L Kasiske, Vijah Kher, Deepali Kumar, Rainer Oberbauer, Julio Pascual, Helen L Pilmore, James R Rodrigue, Dorry L Segev, Neil S Sheerin, Kathryn J Tinckam, Germaine Wong, Gregory A Knoll. KDIGO Clinical Practice Guideline on the Evaluation and Management of Candidates for Kidney Transplantation. Transplantation. 2020;104(4S1 Suppl 1):S11-S103. <a href="https://doi.org/10.1097/TP.0000000000003136" target="_blank" rel="noopener noreferrer">DOI 10.1097/TP.0000000000003136</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32301874/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.lww.com/10.1097/TP.0000000000003136" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://europepmc.org/article/MED/32301874" target="_blank" rel="noopener noreferrer">Europe PMC</a> · <a href="https://kdigo.org/wp-content/uploads/2026/04/KDIGO-2020-Transplant-Candidate-Guideline.pdf" target="_blank" rel="noopener noreferrer">Úplné odporúčania KDIGO</a></em></small></li>
<li><small><em>Cihan Heybeli, Andrew J Bentall, Mariam Priya Alexander, Hatem Amer, Francis K Buadi, Angela Dispenzieri, David Dingli, Morie A Gertz, Naim Issa, Prashant Kapoor, Aleksandra Kukla, Shaji Kumar, Elizabeth C Lorenz, S Vincent Rajkumar, Carrie A Schinstock, Nelson Leung. Kidney Transplant Outcomes of Patients With Multiple Myeloma. Kidney Int Rep. 2022;7(4):752-762. <a href="https://doi.org/10.1016/j.ekir.2022.01.003" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2022.01.003</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35497786/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2468024922000031" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://europepmc.org/article/MED/35497786" target="_blank" rel="noopener noreferrer">Europe PMC</a></em></small></li>
<li><small><em>Sapna Shah, Maria Ibrahim, Michael Delaney, Steve Schey, Ceri Bygrave, Matthew Streetly, Reuben Benjamin. Risk of relapse of multiple myeloma following kidney transplantation. Clin Kidney J. 2019;12(2):216-223. <a href="https://doi.org/10.1093/ckj/sfy137" target="_blank" rel="noopener noreferrer">DOI 10.1093/ckj/sfy137</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30976399/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/ckj/article/12/2/216/5301496" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://europepmc.org/article/MED/30976399" target="_blank" rel="noopener noreferrer">Europe PMC</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_transplantacia-oblicky-mnohopocetny-myelom-remisia_article',
]);
echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) . PHP_EOL;
exit(empty($result['errors']) && $result['queued'] === 0 ? 0 : 1);
