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
    'title' => 'Disekcia a aneuryzma aorty pri polycystickej chorobe obličiek. Koho vyšetrovať?',
    'slug' => 'adpkd-disekcia-aneuryzma-aorty-riziko',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'V japonskej kohorte súvisela autozómovo dominantná polycystická choroba obličiek s vyšším rizikom disekcie alebo aneuryzmy aorty. Pri samostatnom hodnotení oboch diagnóz bola súvislosť presvedčivejšia pri disekcii. Prínos plošného skríningu aorty sa v štúdii nehodnotil.',
    'content' => <<<'HTML'
<p><strong>V japonskej kohorte súvisela autozómovo dominantná polycystická choroba obličiek s vyšším rizikom disekcie alebo aneuryzmy aorty. Pri samostatnom hodnotení oboch diagnóz bola súvislosť presvedčivejšia pri disekcii. Prínos plošného skríningu aorty sa v štúdii nehodnotil.</strong></p>
<figure><img src="img/adpkd-disekcia-aneuryzma-aorty-riziko.webp" alt="Vretenovité rozšírenie úseku aorty so zachovanou celistvosťou steny" loading="lazy"></figure>
<p>Keď sa pri autozómovo dominantnej polycystickej chorobe obličiek (ADPKD, z anglického autosomal dominant polycystic kidney disease) v rodinnej anamnéze objaví údaj o aneuryzme, oplatí sa zistiť, ktorej tepny sa týkal. Aneuryzma intrakraniálnej tepny, rozšírenie koreňa aorty a aneuryzma brušnej aorty vedú k odlišným otázkam o vyšetrení príbuzných. Ani v prípade samotnej aorty sa poznatky o jednotlivých úsekoch nedajú ľubovoľne zamieňať. [1, 4]</p>
<h2>Čo sa dá zistiť zo zdravotníckej databázy</h2>
<p>Nakayama a spolupracovníci využili japonskú databázu DeSC Healthcare. Do analýzy zaradili 2 568 283 osôb bez predchádzajúceho záznamu o disekcii alebo aneuryzme aorty. Diagnózu ADPKD mali podľa kódov medzinárodnej klasifikácie chorôb zaznamenanú u 1 102 osôb. Medián veku celej kohorty bol 68 rokov a medián sledovania 1 043 dní. [2]</p>
<p>Počas sledovania zaznamenali v celom súbore 15 019 prípadov disekcie alebo aneuryzmy aorty. Tento počet sa vzťahuje na celú databázovú kohortu. Na presnosť odhadu pre pacientov s ADPKD má však rozhodujúci vplyv aj počet udalostí v oveľa menšej skupine s touto diagnózou. Veľký počet porovnávaných osôb bez ADPKD nedokáže celkom vyvážiť neistotu, s akou odhadujeme výskyt zriedkavej udalosti u chorých. [2]</p>
<p>Databáza zachytáva čas, keď sa diagnóza objavila v záznamoch. Pri asymptomatickej aneuryzme mohla medzi začiatkom dilatácie a prvým vyšetrením uplynúť dlhá doba. Pacient sledovaný pre polycystické obličky môže absolvovať viac zobrazovacích vyšetrení, a tým má aj väčšiu príležitosť na náhodný záchyt aneuryzmy. Autori možnosť takéhoto skreslenia výslovne uvádzajú. [2]</p>
<h2>Ktorý interval spoľahlivosti patrí k výsledku</h2>
<p>Po zohľadnení ďalších premenných bol pomer rizík pre kombinovaný výsledok 1,76. Český komentár uvádza 95 % interval spoľahlivosti od 1,13 do 2,76. V abstrakte pôvodnej práce je horná hranica 2,73. Pre hodnotenie odhadu preto používame pôvodný údaj 1,76 s 95 % intervalom spoľahlivosti od 1,13 do 2,73. Odlišná posledná číslica nemení smer súvislosti. [1, 2]</p>
<p>Ďalší rozdiel sa týka indexu telesnej hmotnosti. V komentári je vyššia kategória vymedzená hodnotou nad 25 kg/m². Pôvodná práca porovnávala osoby s hodnotou najmenej 25 kg/m² s osobami pod touto hranicou. Pri hodnote presne 25 kg/m² by tak obe formulácie zaradili pacienta rozdielne. Autori opisujú výraznejšiu súvislosť vo vyššej kategórii. Zo samotnej analýzy podskupín nevyplýva indikácia na zobrazovacie vyšetrenie podľa telesnej hmotnosti. [1, 2]</p>
<h2>Prečo oddeliť disekciu od aneuryzmy</h2>
<p>Pri disekcii dosiahol upravený pomer rizík 2,53 s 95 % intervalom spoľahlivosti od 1,13 do 5,66. Pri aneuryzme bol 1,56 s intervalom od 0,94 do 2,60. Druhý interval zahŕňa aj hodnotu 1, pri ktorej sa riziká nelíšia. Údaje pripúšťajú zvýšené riziko aneuryzmy, ale jeho veľkosť ani samotnú prítomnosť nemožno z tohto samostatného výsledku spoľahlivo určiť. Ani pri disekcii nie je odhad presný. [2]</p>
<p>Z týchto dvoch čísel nemožno vyvodiť, že pri ADPKD sa disekcia vyskytuje častejšie ako aneuryzma. Každý pomer porovnáva pacientov s ADPKD s osobami bez nej pri rovnakej diagnóze. Na porovnanie početnosti oboch ochorení v skupine s ADPKD by sme potrebovali ich samostatné absolútne incidencie. Rovnako nemožno z rozdielu medzi oboma bodovými odhadmi usudzovať na rozdielny mechanizmus poškodenia cievnej steny. [2]</p>
<p>Aj staršia taiwanská populačná štúdia Sunga a spolupracovníkov našla pri ADPKD vyšší výskyt kombinácie aneuryzmy a disekcie aorty. V oboch prípadoch išlo o observačné údaje. V japonskom súbore chýbali informácie o príslušnom genetickom variante a ani po štatistickej úprave nemožno vylúčiť vplyv ďalších rozdielov medzi skupinami. Výsledok preto neumožňuje prisúdiť konkrétnemu variantu génu určitú mieru rizika. [2, 3]</p>
<h2>Kedy cielene vyšetriť aortu</h2>
<p>Jana Reiterová v komentári otvára otázku širšieho využitia echokardiografie pri ADPKD. Rozsah vyšetrenia je dôležitý už pri formulovaní žiadanky. Transtorakálna echokardiografia sa štandardne využíva na posúdenie koreňa aorty a sledovanie jeho rozmerov. Normálny nález v tomto úseku nevylúči aneuryzmu v inom úseku aorty. [1, 4]</p>
<p>Odporúčania Kidney Disease: Improving Global Outcomes (KDIGO) z roku 2025 v praktickom bode 6.2.2 uvádzajú skríning aneuryziem aorty u ľudí s ADPKD a ich prvostupňových príbuzných, ak sa v rodine vyskytla aneuryzma koreňa alebo hrudnej aorty. Pri indikovanom skríningu prichádza podľa vyšetrovaného úseku do úvahy kontrastná počítačová tomografia alebo angiografia magnetickou rezonanciou. Súvislosť ADPKD s aneuryzmou brušnej aorty hodnotí pracovná skupina ako neistú. [4]</p>
<p>V anamnéze je preto užitočný aj údaj o operácii aorty u rodiča či súrodenca. Ak je k dispozícii operačná alebo prepúšťacia správa, dá sa z nej často zistiť, či išlo o koreň, vzostupnú časť hrudnej aorty alebo brušnú aortu. Takéto spresnenie môže zmeniť indikáciu vyšetrenia celej rodiny. Samotný pomer rizík z databázy neodpovie na otázku, koľkým disekciám by sa dalo predísť pravidelným vyšetrovaním všetkých pacientov s ADPKD.</p>
<h2>Literatúra</h2>
<ol>
<li><small><em>Jana Reiterová. Incidence aneuryzmatu aorty nebo disekce aorty u pacientů s autozomálně dominantní polycystickou chorobou ledvin. Postgraduální nefrologie. 2026;24(4):23-24. <a href="https://www.postgradualninefrologie.cz/cislo-xxiv-4/incidence-aneuryzmatu-aorty-nebo-disekce-aorty-u-pacientu-s-autozomalne-dominant/" target="_blank" rel="noopener noreferrer">Plný text u vydavateľa</a></em></small></li>
<li><small><em>Takashin Nakayama, Hidehiro Kaneko, Yuta Suzuki, Akira Okada, Hiroyuki Morita, Katsuhito Fujiu, Norifumi Takeda, Tatsuhiko Azegami, Takashi Yokoo, Norihiko Takeda, Koichi Node, Hideo Yasunaga, Masaomi Nangaku, Kaori Hayashi. Association of Autosomal Dominant Polycystic Kidney Disease With Incident Aortic Dissection or Aneurysm. Am J Kidney Dis. 2026;87(6):799-807.e1. <a href="https://doi.org/10.1053/j.ajkd.2025.12.004" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2025.12.004</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41881380/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638626007572" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://europepmc.org/article/MED/41881380" target="_blank" rel="noopener noreferrer">Europe PMC</a></em></small></li>
<li><small><em>Pei-Hsun Sung, Yao-Hsu Yang, Hsin-Ju Chiang, John Y Chiang, Chi-Jen Chen, Chien-Ting Liu, Cheuk-Man Yu, Hon-Kan Yip. Risk of aortic aneurysm and dissection in patients with autosomal-dominant polycystic kidney disease: a nationwide population-based cohort study. Oncotarget. 2017;8(34):57594-57604. <a href="https://doi.org/10.18632/oncotarget.16338" target="_blank" rel="noopener noreferrer">DOI 10.18632/oncotarget.16338</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/28915698/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.oncotarget.com/lookup/doi/10.18632/oncotarget.16338" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://europepmc.org/article/MED/28915698" target="_blank" rel="noopener noreferrer">Europe PMC</a></em></small></li>
<li><small><em>Vicente E Torres, Curie Ahn, Thijs R M Barten, Godela Brosnahan, Melissa A Cadnapaphornchai, Arlene B Chapman, Emilie Cornec-Le Gall, Joost P H Drenth, Ron T Gansevoort, Peter C Harris, Tess Harris, Shigeo Horie, Max C Liebau, Michele Liew, Andrew J Mallett, Changlin Mei, Djalila Mekahli, Dwight Odland, Albert C M Ong, Luiz F Onuchic, York P-C Pei, Ronald D Perrone, Gopala K Rangan, Brian Rayner, Roser Torra, Ethan M Balk, Craig E Gordon, Amy Earley, Reem A Mustafa, Olivier Devuyst. KDIGO 2025 clinical practice guideline for the evaluation, management, and treatment of autosomal dominant polycystic kidney disease (ADPKD): executive summary. Kidney Int. 2025;107(2):234-254. <a href="https://doi.org/10.1016/j.kint.2024.07.010" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2024.07.010</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39848746/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253824004812" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://europepmc.org/article/MED/39848746" target="_blank" rel="noopener noreferrer">Europe PMC</a> · <a href="https://kdigo.org/wp-content/uploads/2025/01/KDIGO-2025-ADPKD-Guideline.pdf" target="_blank" rel="noopener noreferrer">Úplné odporúčania KDIGO</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_adpkd-disekcia-aneuryzma-aorty-riziko_article',
]);
echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) . PHP_EOL;
exit(empty($result['errors']) && $result['queued'] === 0 ? 0 : 1);
