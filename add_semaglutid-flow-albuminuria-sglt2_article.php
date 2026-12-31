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
    'title' => 'Semaglutid v štúdii FLOW. Čo vieme o ochrane obličiek pri súbežnej liečbe gliflozínom?',
    'slug' => 'semaglutid-flow-albuminuria-sglt2',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'V štúdii FLOW znížil semaglutid u pacientov s diabetom 2. typu a chronickou chorobou obličiek riziko primárnej príhody o 24 %. Na otázku, aký veľký prínos možno očakávať po pridaní semaglutidu ku gliflozínu, odpovedá tá istá štúdia s podstatne menšou presnosťou.',
    'content' => <<<'HTML'
<p><strong>V štúdii FLOW znížil semaglutid u pacientov s diabetom 2. typu a chronickou chorobou obličiek riziko primárnej príhody o 24 %. Na otázku, aký veľký prínos možno očakávať po pridaní semaglutidu ku gliflozínu, odpovedá tá istá štúdia s podstatne menšou presnosťou.</strong></p>
<figure><img src="img/semaglutid-flow-albuminuria-sglt2.webp" alt="Injekčné pero na podkožné podávanie lieku" loading="lazy"></figure>
<p>Pri hodnotení agonistov receptora pre glukagónu podobný peptid 1 (GLP-1) záleží na tom, čo autori jednotlivých štúdií zahrnuli medzi obličkové príhody. Vznik výraznej albuminúrie, trvalý pokles glomerulovej filtrácie a začatie dialýzy majú pre pacienta rozdielne dôsledky. Karolína Krátká a Ivan Rychlík opisujú posun od sledovania albuminúrie v kardiovaskulárnych štúdiách k priamemu hodnoteniu progresie choroby obličiek. Práve preto sa oplatí rozobrať výsledok štúdie FLOW po jednotlivých zložkách. [1, 2]</p>
<h2>Ktorých pacientov vyšetrovali</h2>
<p>Do štúdie zaradili dospelých s diabetom 2. typu. Pri odhadovanej glomerulovej filtrácii (eGFR) od 50 do 75 ml/min/1,73 m² sa vyžadoval pomer albumínu ku kreatinínu v moči nad 300 mg/g. Pri eGFR od 25 do menej ako 50 ml/min/1,73 m² stačila hodnota nad 100 mg/g. V oboch skupinách musela byť nižšia ako 5 000 mg/g. Pri nižšej filtrácii sa tak do štúdie mohol dostať aj pacient s menej výraznou albuminúriou. Pacient s normálnou albuminúriou vstupné kritériá nespĺňal. [2]</p>
<p>Český prehľad uvádza, že účastníkov zaraďovali v rokoch 2019 až 2024. V podrobnom opise metodiky autori FLOW uvádzajú skríning a randomizáciu od júna 2019 do mája 2021. Rok 2024 je rokom publikovania hlavných výsledkov. Pri údaji o nábore sa preto držíme pôvodnej metodiky. Medián sledovania po randomizácii bol 3,4 roka. [1, 2, 3]</p>
<h2>Čo znamená pokles rizika o 24 %</h2>
<p>Zo 3 533 pacientov pridelili 1 767 na liečbu semaglutidom s cieľovou dávkou 1 mg podkožne raz týždenne a 1 766 na placebo. Primárny výsledok zahŕňal zlyhanie obličiek, pokles eGFR najmenej o polovicu oproti východiskovej hodnote alebo úmrtie z obličkovej či kardiovaskulárnej príčiny. Pod zlyhaním obličiek sa rozumelo začatie dialýzy, transplantácia obličky alebo pokles eGFR pod 15 ml/min/1,73 m² podľa definície protokolu. Samotné zvýšenie albuminúrie medzi tieto udalosti nepatrilo. [2]</p>
<p>Prvú takúto príhodu malo 331 pacientov pri semaglutide a 410 pri placebe. Pomer rizík bol 0,76 pri 95 % intervale spoľahlivosti od 0,66 do 0,88 (p = 0,0003). Ide o relatívne vyjadrenie rozdielu v čase do prvej príhody. Tvrdenie, že semaglutid znížil potrebu dialýzy o 24 %, by jednej zložke pripísalo výsledok celého kombinovaného ukazovateľa. [2]</p>
<p>Po obmedzení analýzy na obličkové zložky zostal rozdiel v prospech semaglutidu. Pomer rizík dosiahol 0,79 s 95 % intervalom spoľahlivosti od 0,66 do 0,94. Pri kardiovaskulárnom úmrtí bol 0,71 s intervalom od 0,56 do 0,89. K priaznivému výsledku teda prispeli aj udalosti, ktoré priamo súviseli s progresiou choroby obličiek. Ročný pokles eGFR bol pri semaglutide v priemere o 1,16 ml/min/1,73 m² pomalší. [2]</p>
<h2>Gliflozín už pri vstupe do štúdie</h2>
<p>Inhibítor sodíkovo-glukózového kotransportéra 2 (SGLT2), teda gliflozín, užívalo pri randomizácii 550 pacientov. Ďalších 2 983 ho neužívalo. Pri prideľovaní semaglutidu alebo placeba výskumníci na túto okolnosť prihliadali. O užívaní samotného gliflozínu však nerozhodovala randomizácia v štúdii FLOW. Priame porovnanie užívateľov a neužívateľov gliflozínu by preto bolo zaťažené aj rozdielmi, ktoré viedli k jeho predpísaniu. [3]</p>
<p>Spomedzi pacientov liečených gliflozínom malo primárnu príhodu 41 z 277 pri semaglutide a 38 z 273 pri placebe. Pomer rizík 1,07 mal široký 95 % interval spoľahlivosti od 0,69 do 1,67. V skupine bez gliflozínu bol pomer rizík 0,73 s intervalom od 0,63 do 0,85. Pri teste interakcie vyšla hodnota p = 0,109. [3]</p>
<p>V menšej skupine je teda výsledok zlučiteľný s klinicky významným prínosom aj s nepriaznivým účinkom. Zistenie, že rozdiel medzi podskupinami nedosiahol štatistickú významnosť, nepotvrdzuje rovnakú veľkosť účinku v oboch. Rovnako by bolo predčasné na základe bodového odhadu 1,07 uzavrieť, že pri gliflozíne účinok semaglutidu vymizne. Na spoľahlivé rozlíšenie menších rozdielov nemala táto analýza dostatočnú štatistickú silu. [3]</p>
<h2>Čo pridáva vývoj filtrácie</h2>
<p>U pacientov, ktorí užívali gliflozín, bol rozdiel v ročnej zmene eGFR v prospech semaglutidu 0,75 ml/min/1,73 m² s 95 % intervalom spoľahlivosti od −0,01 do 1,50. U ostatných bol rozdiel 1,25 ml/min/1,73 m² s intervalom od 0,91 do 1,58. Ani tu sa interakcia nepotvrdila. Opakované merania filtrácie dopĺňajú obraz o priebehu choroby aj u tých pacientov, ktorí počas sledovania nedosiahli hranicu definujúcu primárnu príhodu. [3]</p>
<p>V metaanalýze randomizovaných štúdií Badveho a spolupracovníkov dosiahol u pacientov s diabetom 2. typu pomer rizík pre samotné zlyhanie obličiek pri agonistoch receptora GLP-1 oproti placebu 0,84 s 95 % intervalom spoľahlivosti od 0,72 do 0,99. Táto analýza podporuje prínos skupiny liekov aj pri klinicky závažnom výsledku. Presnú veľkosť dodatočného účinku konkrétnej kombinácie z nej nemožno odvodiť. [4]</p>
<h2>Ktoré rozhodnutie FLOW nevyriešila</h2>
<p>Pri hodnotení pacienta so zníženou filtráciou má význam zaznamenať aj albuminúriu a liečbu, pri ktorej sme ju namerali. Práve tieto informácie ukážu, nakoľko sa jeho situácia podobá situácii účastníkov FLOW. Štúdia sa po plánovanej priebežnej analýze skončila predčasne. Dlhodobý priebeh po ďalších rokoch súbežnej liečby preto zostáva menej istý. [2, 3]</p>
<p>Ak pacient gliflozín už dostáva, celkový výsledok FLOW ostáva dôležitý, ale pri rozhovore o očakávanom prínose treba uviesť aj neistotu menšej podskupiny. Štúdia neporovnala začatie oboch liekov naraz s ich postupným pridávaním. Poradie nasadenia sa z jej výsledkov určiť nedá.</p>
<h2>Literatúra</h2>
<ol>
<li><small><em>Karolína Krátká, Ivan Rychlík. Renoprotektivní účinky agonistů receptoru GLP 1. Postgraduální nefrologie. 2026;24(4):5-9. <a href="https://www.postgradualninefrologie.cz/cislo-xxiv-4/renoprotektivni-ucinky-agonistu-receptoru-glp-1/" target="_blank" rel="noopener noreferrer">Plný text u vydavateľa</a></em></small></li>
<li><small><em>Vlado Perkovic, Katherine R Tuttle, Peter Rossing, Kenneth W Mahaffey, Johannes F E Mann, George Bakris, Florian M M Baeres, Thomas Idorn, Heidrun Bosch-Traberg, Nanna Leonora Lausvig, Richard Pratley, FLOW Trial Committees and Investigators. Effects of Semaglutide on Chronic Kidney Disease in Patients with Type 2 Diabetes. N Engl J Med. 2024;391(2):109-121. <a href="https://doi.org/10.1056/NEJMoa2403347" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2403347</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38785209/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2403347" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://europepmc.org/article/MED/38785209" target="_blank" rel="noopener noreferrer">Europe PMC</a></em></small></li>
<li><small><em>Johannes F E Mann, Peter Rossing, George Bakris, Nicolas Belmar, Heidrun Bosch-Traberg, Robert Busch, David M Charytan, Samy Hadjadj, Pieter Gillard, José Luis Górriz, Thomas Idorn, Linong Ji, Kenneth W Mahaffey, Vlado Perkovic, Søren Rasmussen, Roland E Schmieder, Richard E Pratley, Katherine R Tuttle. Effects of semaglutide with and without concomitant SGLT2 inhibitor use in participants with type 2 diabetes and chronic kidney disease in the FLOW trial. Nat Med. 2024;30(10):2849-2856. <a href="https://doi.org/10.1038/s41591-024-03133-0" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41591-024-03133-0</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38914124/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nature.com/articles/s41591-024-03133-0" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://europepmc.org/article/MED/38914124" target="_blank" rel="noopener noreferrer">Europe PMC</a></em></small></li>
<li><small><em>Sunil V Badve, Anika Bilal, Matthew M Y Lee, Naveed Sattar, Hertzel C Gerstein, Christian T Ruff, John J V McMurray, Peter Rossing, George Bakris, Kenneth W Mahaffey, Johannes F E Mann, Helen M Colhoun, Katherine R Tuttle, Richard E Pratley, Vlado Perkovic. Effects of GLP-1 receptor agonists on kidney and cardiovascular disease outcomes: a meta-analysis of randomised controlled trials. Lancet Diabetes Endocrinol. 2025;13(1):15-28. <a href="https://doi.org/10.1016/S2213-8587(24)00271-7" target="_blank" rel="noopener noreferrer">DOI 10.1016/S2213-8587(24)00271-7</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39608381/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2213858724002717" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://europepmc.org/article/MED/39608381" target="_blank" rel="noopener noreferrer">Europe PMC</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_semaglutid-flow-albuminuria-sglt2_article',
]);
echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) . PHP_EOL;
exit(empty($result['errors']) && $result['queued'] === 0 ? 0 : 1);
