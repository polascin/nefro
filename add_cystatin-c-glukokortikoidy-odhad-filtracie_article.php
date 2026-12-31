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
    'title' => 'Keď pri liečbe glukokortikoidmi stúpne cystatín C',
    'slug' => 'cystatin-c-glukokortikoidy-odhad-filtracie',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Systémové glukokortikoidy môžu zvýšiť koncentráciu cystatínu C aj pri nezmenenej glomerulovej filtrácii. V štokholmskej štúdii sa k meranej filtrácii v priemere najviac priblížil kombinovaný odhad z kreatinínu a cystatínu C.',
    'content' => <<<'HTML'
<p><strong>Systémové glukokortikoidy môžu zvýšiť koncentráciu cystatínu C aj pri nezmenenej glomerulovej filtrácii. V štokholmskej štúdii sa k meranej filtrácii v priemere najviac priblížil kombinovaný odhad z kreatinínu a cystatínu C.</strong></p>
<figure><img src="img/cystatin-c-glukokortikoidy-odhad-filtracie.webp" alt="Skúmavky so sérom po centrifugácii krvi na laboratórne vyšetrenie" loading="lazy"></figure>
<p>Ak po začatí glukokortikoidovej liečby klesne proteinúria, kreatinín sa významnejšie nezmení a cystatín C stúpne, v laboratórnom náleze pribudne aj nižšia hodnota odhadovanej glomerulovej filtrácie (eGFR) z cystatínu C. Posledné dva údaje vyjadrujú tú istú zmenu. Keby sme ich považovali za dva nezávislé dôkazy zhoršenia funkcie obličiek, pripísali by sme jednému meraniu priveľkú váhu. [1, 2]</p>
<h2>Prečo bolo potrebné merať filtráciu</h2>
<p>Cystatín C sa často vyšetruje práve vtedy, keď máme pochybnosti o výpovednej hodnote kreatinínu. Pri výraznom úbytku svalovej hmoty môže byť tvorba kreatinínu nízka a odhad filtrácie z neho neprimerane vysoký. Ak sa odhady rozchádzajú, zo samotného rozdielu sa nedozvieme, na ktorej strane je väčšia chyba. [1, 3]</p>
<p>Rovnakú ťažkosť má výskumník, ak porovná koncentrácie cystatínu C u ľudí užívajúcich určitý liek a u ostatných. Slučkové diuretikum častejšie dostane pacient s retenciou tekutín. Vyšší cystatín C u liečených môže odrážať horšiu filtráciu už v čase, keď sa lekár rozhodol diuretikum predpísať. Porovnanie s kreatinínom by do analýzy vnieslo ďalší nepriamy odhad. [2]</p>
<p>Russel a spolupracovníci mali v štokholmskom súbore k dispozícii údaje 5 595 dospelých, ktorým ambulantne vyšetrili kreatinín a cystatín C a glomerulovú filtráciu zmerali pomocou klírensu iohexolu. Mohli preto skúmať, či sa pri porovnateľnej meranej filtrácii koncentrácia cystatínu C líšila podľa užívanej liečby. Porovnávali rôznych pacientov a pri opakovaných vyšetreniach aj nálezy u toho istého človeka. Postupne zohľadnili klinické charakteristiky a súbežnú liečbu. [2]</p>
<h2>Ktoré rozdiely môžu ovplyvniť rozhodnutie</h2>
<p>Po zohľadnení meranej filtrácie a ďalších premenných pretrvala súvislosť vyššieho cystatínu C s užívaním systémových glukokortikoidov, opioidov a slučkových diuretík. Autori hodnotili veľkosť rozdielu ako potenciálne klinicky významnú najmä pri vyšších odhadovaných denných dávkach glukokortikoidov. Pri opioidoch a slučkových diuretikách bol rozdiel malý. Pri paracetamole sa po zohľadnení ďalších liekov súvislosť nepotvrdila. [2]</p>
<p>Pri liekoch podávaných súčasne možno ľahko pripísať zmenu nesprávnemu lieku. Ani porovnanie opakovaných nálezov u toho istého človeka celkom neodstráni vplyv ochorenia. Medzi odbermi sa mohla zmeniť jeho aktivita, výživa i liečba. Štúdia nebola randomizovaným pokusom s podaním glukokortikoidu. Nedáva podklad na odpočítanie pevnej hodnoty od nameranej koncentrácie cystatínu C. [1, 2]</p>
<h2>Kombinovaná rovnica a jej hranice</h2>
<p>Odhad z cystatínu C u užívateľov uvedených liekov podhodnocoval meranú filtráciu výraznejšie ako u ostatných. Kreatinínový odhad ju v oboch skupinách v priemere nadhodnocoval podobne. Najmenšiu systematickú odchýlku mala rovnica, ktorá využíva oba markery. Ide o výpočet zo sérových koncentrácií v jednej rovnici. Aritmetický priemer dvoch údajov z výsledkového listu ju nenahrádza. [2, 3]</p>
<p>Malá priemerná odchýlka pripúšťa aj značnú chybu u jednotlivca. U človeka s výraznou stratou svalstva, aktívnym zápalom a vysokou dávkou glukokortikoidu máme súčasne dôvod pochybovať o oboch markeroch. Nemožno predpokladať, že sa chyby práve uňho navzájom vyrovnajú. Na tieto obmedzenia upozorňujú aj odporúčania Kidney Disease: Improving Global Outcomes (KDIGO). [3]</p>
<h2>Čo si poznačiť k odberu</h2>
<p>Na časovej osi má miesto posledný nález pred liečbou, deň začatia glukokortikoidu, zmeny dávky a dátumy oboch laboratórnych vyšetrení. Súbežne posudzujeme diurézu, objemový stav, močový sediment, proteinúriu a vývoj ochorenia, pre ktoré pacient liečbu dostáva. Novú oligúriu alebo vzostup kreatinínu nemožno vysvetliť samotným vplyvom glukokortikoidu na cystatín C. [1, 2, 3]</p>
<p>Ak od rozdielu medzi odhadmi závisí dávka lieku s úzkym terapeutickým rozmedzím, treba si najskôr ujasniť, aký ukazovateľ funkcie obličiek vyžaduje jeho dávkovanie. Pri stabilnom stave a pretrvávajúcej neistote, ktorá by zmenila rozhodnutie, má význam zmerať glomerulovú filtráciu exogénnym markerom. Pri rýchlo sa meniacej funkcii obličiek je už predpoklad ustálených koncentrácií problematický. Výsledky ambulantného súboru vtedy nemožno mechanicky preniesť na akútnu situáciu. [2, 3]</p>
<h2>Literatúra</h2>
<ol>
<li><small><em>Marta Kalousová. Které léky ovlivňují sérové koncentrace cystatinu C nezávisle na měřené glomerulární filtraci?. Postgraduální nefrologie. 2026;24(4):25-26. <a href="https://www.postgradualninefrologie.cz/cislo-xxiv-4/ktere-leky-ovlivnuji-serove-koncentrace-cystatinu-c-nezavisle-na-merene-glomerul/" target="_blank" rel="noopener noreferrer">Plný text u vydavateľa</a></em></small></li>
<li><small><em>William A Russel, Rik Olde Engberink, Antoine Creon, Aurora Caldinelli, Anne-Laure Faucon, Morgan E Grams, Edouard L Fu, Lesley A Inker, Andrew S Levey, Juan Jesus Carrero. Medications Influencing Serum Cystatin C Independent of Measured GFR. J Am Soc Nephrol. 2026;37(10):2221-2235. <a href="https://doi.org/10.1681/ASN.0000001108" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.0000001108</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41996189/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ovid.com/jnls/jasn/abstract/10.1681/asn.0000001108~medications-influencing-serum-cystatin-c-independent-of?redirectionsource=fulltextview" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://europepmc.org/article/MED/41996189" target="_blank" rel="noopener noreferrer">Europe PMC</a></em></small></li>
<li><small><em>Adeera Levin, Sofia B Ahmed, Juan Jesus Carrero, Bethany Foster, Anna Francis, Rasheeda K Hall, Will G Herrington, Guy Hill, Lesley A Inker, Rümeyza Kazancıoğlu, Edmund Lamb, Peter Lin, Magdalena Madero, Natasha McIntyre, Kelly Morrow, Glenda Roberts, Dharshana Sabanayagam, Elke Schaeffner, Michael Shlipak, Rukshana Shroff, Navdeep Tangri, Teerawat Thanachayanont, Ifeoma Ulasi, Germaine Wong, Chih-Wei Yang, Luxia Zhang, Karen A Robinson, Lisa Wilson, Renee F Wilson, Bertram L Kasiske, Michael Cheung, Amy Earley, Paul E Stevens. Executive summary of the KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease: known knowns and known unknowns. Kidney Int. 2024;105(4):684-701. <a href="https://doi.org/10.1016/j.kint.2023.10.016" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.016</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38519239/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253823007640" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://europepmc.org/article/MED/38519239" target="_blank" rel="noopener noreferrer">Europe PMC</a> · <a href="https://kdigo.org/wp-content/uploads/2024/03/KDIGO-2024-CKD-Guideline.pdf" target="_blank" rel="noopener noreferrer">Úplné odporúčania KDIGO</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_cystatin-c-glukokortikoidy-odhad-filtracie_article',
]);
echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) . PHP_EOL;
exit(empty($result['errors']) && $result['queued'] === 0 ? 0 : 1);
