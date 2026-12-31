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
    'title' => 'Akútna hemodialýza pri ťažkej hyponatriémii. Koľko sodíka pacient získa?',
    'slug' => 'akutna-hemodialyza-tazka-hyponatriemia',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Počas dvojhodinovej hemodialýzy stúpla v publikovanej kazuistike natriémia zo 119 na 126 mmol/l. Aj pri nízkych prietokoch a najnižšej dostupnej koncentrácii sodíka v dialyzáte sa tak podstatná časť prípustnej dennej korekcie vyčerpala už počas výkonu.',
    'content' => <<<'HTML'
<p><strong>Počas dvojhodinovej hemodialýzy stúpla v publikovanej kazuistike natriémia zo 119 na 126 mmol/l. Aj pri nízkych prietokoch a najnižšej dostupnej koncentrácii sodíka v dialyzáte sa tak podstatná časť prípustnej dennej korekcie vyčerpala už počas výkonu.</strong></p>
<figure><img src="img/akutna-hemodialyza-tazka-hyponatriemia.webp" alt="Schéma prestupu rozpustených látok cez membránu dutého vlákna dialyzátora" loading="lazy"></figure>
<p>Pri anúrii a ťažkej hyponatriémii sa rozhoduje súčasne o naliehavosti náhrady funkcie obličiek aj o tom, ako rýchlo môžeme zmeniť tonicitu vnútorného prostredia. Dialýza zvolená pre azotémiu pritom od začiatku ovplyvňuje aj natriémiu. V kazuistike Jakuba Štěpána nebola kontinuálna liečba v čase rozhodovania dostupná. Priebeh umožňuje podrobne rozobrať, čo sa dá ovplyvniť pred začatím intermitentnej hemodialýzy a čo sa ukáže až pri kontrolnom odbere. [1]</p>
<h2>Tri hodnoty pred prvou dialýzou</h2>
<p>Pacienta s vracaním, akútnou pankreatitídou a anurickým akútnym poškodením obličiek prijali s výraznou azotémiou. Vstupné laboratórne vyšetrenie ukázalo koncentráciu sodíka 118 mmol/l. Pri vyšetrení žilovej krvi na analyzátore krvných plynov namerali 113 mmol/l. Pri hodnotení zmeny počas hemodialýzy autor uvádza ako východiskovú hodnotu 119 mmol/l. [1]</p>
<p>Každé z týchto čísel má v opise svoje miesto. Rozdiel medzi výsledkom z analyzátora krvných plynov a výsledkom z laboratória sa nedá bez ďalších údajov interpretovať ako pokles natriémie. Rovnako nemožno od hodnoty po dialýze odpočítať najnižšie číslo z príjmu a celý rozdiel pripísať dialyzátoru. Na rekonštrukciu priebehu potrebujeme pri každom výsledku čas odberu, spôsob merania a údaj o infúziách podaných v medziobdobí. [1]</p>
<p>Pri hodnotení celkovej korekcie sa však čas pred dialýzou nesmie stratiť. Začiatkom mimotelového obehu sa nezačína nové obdobie, v ktorom by bolo možné znovu využiť celý prípustný vzostup natriémie. To je praktický dôvod, aby sa pri preklade pacienta spolu s posledným výsledkom odovzdal aj priebeh od prvého odberu. [1, 3]</p>
<h2>Čo určuje prestup sodíka</h2>
<p>V opísanom prípade nastavili koncentráciu sodíka v dialyzáte na 130 mmol/l. Na použitom prístroji to bola najnižšia dostupná hodnota. Aj pri tomto nastavení zostal oproti plazme výrazný koncentračný rozdiel v prospech prestupu sodíka do krvi. Menší dialyzátor, nízke prietoky a skrátenie výkonu obmedzili možnosť výmeny látok. Smer difúzie sodíka tým nezmenili. [1, 3]</p>
<p>Z rozdielu koncentrácií na začiatku výkonu sa nedá priamo vypočítať konečná natriémia. Prestup závisí aj od účinnosti dialýzy, trvania výkonu a meniaceho sa gradientu. Zmena koncentrácie v organizme závisí od množstva telesnej vody, od prívodu vody a sodíka aj od odstraňovania tekutiny. Vzostup o 7 mmol/l preto neudáva množstvo sodíka, ktoré pacient prijal cez membránu. Na výpočet jeho bilancie údaje v kazuistike nestačia. [1, 3]</p>
<h2>Hemodynamická stabilita nevypovedá o rýchlosti korekcie</h2>
<p>Pacient bol počas hemodialýzy obehovo stabilný. Bezprostredne po nej bola natriémia 126 mmol/l. Autor pripúšťa podiel infúznej liečby podanej ešte na urgentnom príjme. Po ďalšej infúznej liečbe klesla koncentrácia sodíka približne za päť hodín na 122 mmol/l. Nasledujúca kontrola s odstupom približne dvadsiatich hodín ukázala 125 mmol/l. [1]</p>
<p>Posledné dve merania by pri samostatnom hodnotení vyvolali dojem pozvoľnej korekcie. Medzičasom však natriémia dosiahla vyššiu hodnotu a liečba sa cielene zmenila. Pri posudzovaní rizika osmotického demyelinizačného syndrómu je preto dôležité zaznamenať aj najvyššiu nameranú hodnotu a čas, za ktorý ju pacient dosiahol. Z odberov s dlhším odstupom sa nedá spätne vylúčiť ďalší výkyv. [1, 3]</p>
<p>Pri ťažkej chronickej hyponatriémii opisuje Pirklbauer v odbornom prehľade kontrolu natriémie počas hemodialýzy v hodinových intervaloch a pri príliš rýchlom vzostupe možnosť podať intravenózne roztok glukózy. U anurického pacienta treba aj tento objem zahrnúť do bilancie. Autor upozorňuje, že podklady na voľbu dialyzačných parametrov pochádzajú najmä z fyziologických úvah a klinických skúseností. Akútna symptomatická hyponatriémia si vyžaduje samostatné posúdenie naliehavosti úvodnej korekcie. [3]</p>
<h2>Čo umožní kontinuálna liečba</h2>
<p>Pri kontinuálnej náhrade funkcie obličiek možno rozložiť výmenu látok na dlhší čas. Aj štandardný roztok však môže pri veľmi nízkej natriémii vytvoriť priveľký gradient. Rozhodujúce je, s akým dialyzačným a substitučným roztokom sa liečba začne a ako sa jeho zloženie prispôsobí ďalšiemu vývoju. [2]</p>
<p>Tandukar a spolupracovníci retrospektívne vyhodnotili 19 pacientov, u ktorých pri kontinuálnej liečbe používali roztoky so zníženou koncentráciou sodíka. Priemerná vstupná natriémia bola 121 mmol/l. Za prvých 24 hodín stúpla v priemere o 3 mmol/l. U dvoch pacientov bol vzostup vyšší ako 6 mmol/l. Osmotický demyelinizačný syndróm nezaznamenali. Malý súbor z jedného pracoviska bez kontrolnej skupiny dokladá uskutočniteľnosť postupu. Nedokáže spoľahlivo odhadnúť riziko zriedkavej komplikácie ani porovnať bezpečnosť oboch metód. [2]</p>
<p>Pre službukonajúci tím má najväčší význam dohoda ešte pred pripojením pacienta. Z ktorého odberu vychádzame, aká zmena už nastala, kedy bude dostupný ďalší výsledok a kto podľa neho upraví výkon alebo infúznu liečbu? Ak odpoveď na poslednú otázku príde až po odpojení pacienta, možnosť ovplyvniť prestup sodíka počas dialýzy už pominula.</p>
<h2>Literatúra</h2>
<ol>
<li><small><em>Jakub Štěpán. Akutní hemodialýza u pacienta s těžkou hyponatremií. Postgraduální nefrologie. 2026;24(4):29-33. <a href="https://www.postgradualninefrologie.cz/cislo-xxiv-4/akutni-hemodialyza-u-pacienta-s-tezkou-hyponatremii/" target="_blank" rel="noopener noreferrer">Plný text u vydavateľa</a></em></small></li>
<li><small><em>Srijan Tandukar, Catherine Kim, Kartik Kalra, Siddharth Verma, Paul M Palevsky, Chethan Puttarajappa. Severe Hyponatremia and Continuous Renal Replacement Therapy: Safety and Effectiveness of Low-Sodium Dialysate. Kidney Med. 2020;2(4):437-449. <a href="https://doi.org/10.1016/j.xkme.2020.05.007" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.xkme.2020.05.007</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32775984/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2590059520301102" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://europepmc.org/article/MED/32775984" target="_blank" rel="noopener noreferrer">Europe PMC</a></em></small></li>
<li><small><em>Markus Pirklbauer. Hemodialysis treatment in patients with severe electrolyte disorders: Management of hyperkalemia and hyponatremia. Hemodial Int. 2020;24(3):282-289. <a href="https://doi.org/10.1111/hdi.12845" target="_blank" rel="noopener noreferrer">DOI 10.1111/hdi.12845</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32436307/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/hdi.12845" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://europepmc.org/article/MED/32436307" target="_blank" rel="noopener noreferrer">Europe PMC</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_akutna-hemodialyza-tazka-hyponatriemia_article',
]);
echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) . PHP_EOL;
exit(empty($result['errors']) && $result['queued'] === 0 ? 0 : 1);
