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
    'title' => 'Renálna denervácia po troch rokoch. Ako čítať výsledky štúdie SPYRAL HTN-ON MED',
    'slug' => 'renalna-denervacia-spyral-tri-roky',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Po troch rokoch bol v štúdii SPYRAL HTN-ON MED pokles priemerného 24-hodinového systolického tlaku po renálnej denervácii o 4,7 mm Hg väčší ako v kontrolnej skupine. Pri interpretácii výsledku záleží na tom, ako autori hodnotili pacientov, ktorí neskôr podstúpili rovnaký výkon.',
    'content' => <<<'HTML'
<p><strong>Po troch rokoch bol v štúdii SPYRAL HTN-ON MED pokles priemerného 24-hodinového systolického tlaku po renálnej denervácii o 4,7 mm Hg väčší ako v kontrolnej skupine. Pri interpretácii výsledku záleží na tom, ako autori hodnotili pacientov, ktorí neskôr podstúpili rovnaký výkon.</strong></p>
<figure><img src="img/renalna-denervacia-spyral-tri-roky.webp" alt="Prístroj s manžetou na ambulantné monitorovanie krvného tlaku" loading="lazy"></figure>
<p>Pacientovi pred renálnou denerváciou môžeme povedať, o koľko sa v štúdii po výkone znížil tlak krvi. Ak ho však zaujíma, o koľko by mu tlak klesol navyše pri rovnakej medikamentóznej liečbe, potrebujeme údaje aj z kontrolnej skupiny. V trojročnej analýze SPYRAL HTN-ON MED sa medzitým menila liečba v oboch skupinách a väčšina pôvodne kontrolných pacientov napokon denerváciu podstúpila. [1, 2]</p>
<h2>Čo ukázalo zaslepené porovnanie</h2>
<p>Do randomizovanej štúdie zaradili pacientov s nedostatočne kontrolovanou hypertenziou, ktorí užívali jedno až tri antihypertenzíva. Rádiofrekvenčnú renálnu denerváciu podstúpilo 206 pacientov, kontrolný simulovaný výkon 131. Zaradenie do štúdie teda samo osebe neznamenalo, že u každého pacienta bola preukázaná rezistentná hypertenzia napriek vyčerpaniu možností kombinovanej liečby. [2, 3]</p>
<p>Po šiestich mesiacoch klesol priemerný 24-hodinový systolický tlak o 6,5 mm Hg po denervácii a o 4,5 mm Hg po simulovanom výkone. Odhad rozdielu medzi skupinami bol −1,9 mm Hg s 95 % intervalom spoľahlivosti od −4,4 do 0,5 mm Hg (p = 0,12). Ani vopred určená primárna bayesovská analýza nepreukázala prevahu denervácie. Pri systolickom tlaku meranom v ambulancii bol upravený rozdiel −4,9 mm Hg v prospech denervácie (p = 0,0015). Išlo o sekundárny výsledok. [3]</p>
<p>Tento údaj je dôležitý aj pri čítaní najnovšej práce. Štatisticky významný rozdiel zistený neskôr nemení výsledok pôvodnej primárnej analýzy. Po šiestich mesiacoch sa totiž zmenili aj podmienky porovnania. [2, 3]</p>
<h2>Čo sa stalo s kontrolnou skupinou</h2>
<p>Po odtajnení prideleného výkonu mohli pacienti z kontrolnej skupiny podstúpiť denerváciu. Túto možnosť využilo celkovo 97 zo 131 pacientov, teda 74 %. Dvanásti z nich podstúpili zákrok až po trojročnej kontrole. Číslo 74 % preto nemožno čítať ako podiel pacientov, ktorí už pri trojročnom meraní mali za sebou denerváciu. [2]</p>
<p>Ako potom odhadnúť tlak, ktorý by mal pôvodne kontrolný pacient po troch rokoch, keby na výkon nešiel? Autori po prechode na denerváciu prestali v hlavnom porovnaní používať jeho ďalšie merania ako pozorovania z kontrolnej skupiny. Namiesto nich preniesli do ďalšieho sledovania posledný dostupný údaj pred zákrokom. Rovnako postupovali pri antihypertenzívnej liečbe. Tento spôsob doplnenia chýbajúcich hodnôt sa označuje ako last observation carried forward. [2]</p>
<p>Ak sa pacient rozhodol pre výkon pre pretrvávajúci vysoký tlak, môže sa posledná hodnota pred zákrokom líšiť od tej, ktorú by o rok či dva dosiahol po ďalšej úprave liekov. Smer ani veľkosť tejto odchýlky u jednotlivca nepoznáme. Pôvodná randomizácia zaručila náhodné pridelenie výkonu na začiatku štúdie. Neskoršie rozhodnutie pacienta podstúpiť denerváciu už náhodné nebolo. [2]</p>
<h2>Tri roky po randomizácii</h2>
<p>V hlavnej analýze klesol priemerný 24-hodinový systolický tlak oproti vstupnej hodnote o 14,0 mm Hg po denervácii a o 9,3 mm Hg v kontrolnej skupine. Upravený rozdiel bol −4,7 mm Hg s 95 % intervalom spoľahlivosti od −7,7 do −1,6 mm Hg (p = 0,0028). Údaj 14,0 mm Hg teda opisuje celkovú zmenu v aktívnej skupine, kým 4,7 mm Hg vyjadruje rozdiel v poklese medzi skupinami. [2]</p>
<p>Pri systolickom tlaku meranom v ambulancii uvádzajú Kandzari a spolupracovníci v abstrakte rozdiel −7,5 mm Hg. Rovnakú hodnotu prevzala Věra Čertíková Chábová do českého komentára. V časti Výsledky v plnom texte pri odkaze na obrázok 2 je upravený rozdiel −7,4 mm Hg s 95 % intervalom spoľahlivosti od −11,2 do −3,5 mm Hg. V oboch častiach práce je p = 0,0002. [1, 2]</p>
<p>Príčinu rozdielu 0,1 mm Hg autori v uvedenom odseku nevysvetľujú. Obe hodnoty sa vzťahujú na tlak meraný v ambulancii. Pri citovaní odhadu spolu s intervalom spoľahlivosti patrí k tomuto intervalu údaj −7,4 mm Hg z plného textu. Na výsledku 24-hodinového monitorovania sa abstrakt a plný text zhodujú. [2]</p>
<h2>Čo ukázali skutočne namerané hodnoty bez dopĺňania</h2>
<p>Keď autori porovnali dostupné merania bez doplnenia chýbajúcich údajov u pacientov, ktorí prešli na denerváciu, rozdiel v tlaku po troch rokoch nebol štatisticky významný. Pacienti po denervácii však užívali v priemere 2,5 antihypertenzíva, kým pacienti, ktorí zostali bez zákroku, užívali 3,0 (p = 0,019). Aj ukazovateľ zohľadňujúci intenzitu medikamentóznej liečby bol nižší po denervácii. [2]</p>
<p>V tejto analýze sa za cenu porovnania skutočne nameraných hodnôt zmenilo zloženie porovnávaných skupín. Pacienti, ktorí sa počas sledovania rozhodli nepodstúpiť výkon, nemusia byť reprezentatívni pre celú pôvodnú kontrolnú skupinu. Nemožno preto vybrať jednu analýzu podľa toho, či chceme zdôrazniť nižší tlak, alebo menší počet liekov. Obe upozorňujú na úzku súvislosť medzi nameraným tlakom a liečbou potrebnou na jeho dosiahnutie. [2]</p>
<h2>Výber pacienta v nefrologickej ambulancii</h2>
<p>Komentátorka upozorňuje na menej presvedčivý výsledok v podskupine so vstupným priemerným 24-hodinovým systolickým tlakom pod 145 mm Hg. Štatistická významnosť v jednej podskupine a jej neprítomnosť v druhej ešte nepotvrdzujú rozdiel v účinku medzi nimi. Hodnota z rozdelenia pacientov do tretín nemá sama osebe platnosť indikačnej hranice. [1, 2]</p>
<p>V európskom konsenze sa pri výbere pacienta zdôrazňuje potvrdenie nekontrolovaného tlaku ambulantným monitorovaním, posúdenie doterajšej farmakoterapie, jej tolerancie a preferencií pacienta. V štúdii sa počas sledovania v žiadnej zo skupín nezistila nová stenóza renálnej artérie presahujúca 70 % ani potreba implantácie stentu do renálnej artérie. Veľkosť súboru však obmedzuje možnosť zachytiť zriedkavé komplikácie. [2, 4]</p>
<p>Pri kontrole po výkone je užitočné porovnať dva záznamy 24-hodinového monitorovania spolu s presným rozpisom liekov a dávok v čase oboch meraní. Rovnaký tlak pri menšej potrebe liekov môže byť pre pacienta dôležitý. Z tejto štúdie však nevieme určiť, o koľko by výkon znížil jeho riziko cievnej mozgovej príhody alebo zlyhania obličiek.</p>
<h2>Literatúra</h2>
<ol>
<li><small><em>Věra Čertíková Chábová. Tříleté trvání účinnosti radiofrekvenční renální denervace: SPYRAL HTN-ON MED. Postgraduální nefrologie. 2026;24(4):21-22. <a href="https://www.postgradualninefrologie.cz/cislo-xxiv-4/trilete-trvani-ucinnosti-radiofrekvencni-renalni-denervace-spyral-htn-on-med-1/" target="_blank" rel="noopener noreferrer">Plný text u vydavateľa</a></em></small></li>
<li><small><em>David E Kandzari, Felix Mahfoud, Raymond R Townsend, Kazuomi Kario, Michael A Weber, Roland E Schmieder, Konstantinos Tsioufis, Stuart Pocock, Guang Yang, Sandeep Brar, Michael Böhm. Three-Year Durability of Radiofrequency Renal Denervation: SPYRAL HTN-ON MED. J Am Heart Assoc. 2026;15(12):e049081. <a href="https://doi.org/10.1161/JAHA.126.049081" target="_blank" rel="noopener noreferrer">DOI 10.1161/JAHA.126.049081</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42294771/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ahajournals.org/doi/10.1161/JAHA.126.049081" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://europepmc.org/article/MED/42294771" target="_blank" rel="noopener noreferrer">Europe PMC</a></em></small></li>
<li><small><em>David E Kandzari, Raymond R Townsend, Kazuomi Kario, Felix Mahfoud, Michael A Weber, Roland E Schmieder, Stuart Pocock, Konstantinos Tsioufis, Dimitrios Konstantinidis, James Choi, Cara East, Lucas Lauder, Debbie L Cohen, Taisei Kobayashi, Axel Schmid, David P Lee, Adrian Ma, Joachim Weil, Tolga Agdirlioglu, Markus P Schlaich, Sharad Shetty, Chandan M Devireddy, Janice Lea, Jiro Aoki, Andrew S P Sharp, Richard Anderson, Martin Fahy, Vanessa DeBruin, Sandeep Brar, Michael Böhm, SPYRAL HTN-ON MED Investigators. Safety and Efficacy of Renal Denervation in Patients Taking Antihypertensive Medications. J Am Coll Cardiol. 2023;82(19):1809-1823. <a href="https://doi.org/10.1016/j.jacc.2023.08.045" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.jacc.2023.08.045</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37914510/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0735109723066512" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://europepmc.org/article/MED/37914510" target="_blank" rel="noopener noreferrer">Europe PMC</a></em></small></li>
<li><small><em>Emanuele Barbato, Michel Azizi, Roland E Schmieder, Lucas Lauder, Michael Böhm, Sofie Brouwers, Rosa Maria Bruno, Dariusz Dudek, Thomas Kahan, David E Kandzari, Thomas F Lüscher, Gianfranco Parati, Atul Pathak, Flavio L Ribichini, Markus P Schlaich, Andrew S P Sharp, Isabella Sudano, Massimo Volpe, Costas Tsioufis, William Wijns, Felix Mahfoud. Renal denervation in the management of hypertension in adults. A clinical consensus statement of the ESC Council on Hypertension and the European Association of Percutaneous Cardiovascular Interventions (EAPCI). Eur Heart J. 2023;44(15):1313-1330. <a href="https://doi.org/10.1093/eurheartj/ehad054" target="_blank" rel="noopener noreferrer">DOI 10.1093/eurheartj/ehad054</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36790101/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/eurheartj/article/44/15/1313/7036012" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://europepmc.org/article/MED/36790101" target="_blank" rel="noopener noreferrer">Europe PMC</a> · <a href="https://doi.org/10.1093/eurheartj/ehad321" target="_blank" rel="noopener noreferrer">Oprava vydavateľa</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_renalna-denervacia-spyral-tri-roky_article',
]);
echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) . PHP_EOL;
exit(empty($result['errors']) && $result['queued'] === 0 ? 0 : 1);
