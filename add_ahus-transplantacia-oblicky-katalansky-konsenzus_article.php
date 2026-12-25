<?php

/**
 * add_ahus-transplantacia-oblicky-katalansky-konsenzus_article.php
 * Hlavný zdroj: PMID 43234637, doi 10.1016/j.nefroe.2026.501709.
 * Autori zdroja sú v source_authors.php.
 */

if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

$articles = [];

$articles[] = [
    'title'        => 'Atypický hemolyticko-uremický syndróm a transplantácia obličky: čo navrhuje katalánsky konsenzus',
    'slug'         => 'ahus-transplantacia-oblicky-katalansky-konsenzus',
    'author'       => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top'       => 0,
    'excerpt'      => 'Konsenzus odporúča profylaktickú inhibíciu C5 pri vysokom riziku recidívy, teda pri variantoch CFH, CFB a C3 alebo po strate štepu. Holandské skúsenosti s liečbou až pri recidíve ukazujú, že diskusia nie je uzavretá.',
    'content'      => <<<'HTML'
<p>Atypický hemolyticko-uremický syndróm (aHUS) sa po transplantácii obličky môže vrátiť a štep zničiť v priebehu týždňov. Katalánska transplantačná spoločnosť vydala konsenzus, ktorý vedie od podozrenia cez genetické vyšetrenie až po rozhodnutie o profylaktickej inhibícii zložky C5. Profylaxiu odporúča pri vysokom riziku recidívy: pri patogénnych variantoch v génoch <em>CFH</em>, <em>CFB</em> a <em>C3</em> alebo po strate predchádzajúceho štepu pre recidívu [1].</p>
<p>Pre pracovisko, ktoré pacienta na transplantáciu pripravuje, je hlavný odkaz jednoduchý. Príčinu pôvodnej trombotickej mikroangiopatie treba objasniť pred zaradením na čakaciu listinu, nie po objavení schistocytov v prvom pooperačnom týždni.</p>
<figure>
<a href="img/ahus-transplantacia-oblicky-katalansky-konsenzus.webp" rel="noopener noreferrer" target="_blank"><img src="img/ahus-transplantacia-oblicky-katalansky-konsenzus.webp" alt="Pohľad do arterioly, v ktorej sieť fibrínu a doštičiek čiastočne uzatvára priesvit a rozbíja červené krvinky na úlomky." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna k trombotickej mikroangiopatii v malej cieve obličky. Nejde o histologický preparát pacienta.</figcaption>
</figure>
<h2>O aký dokument ide</h2>
<p>Pracovná skupina vznikla v roku 2021 a spojila všetky katalánske pracoviská transplantácie obličiek u dospelých aj detí. Odporúčania vychádzajú z naratívneho prehľadu literatúry a štruktúrovaného konsenzu. Nejde teda o systematický prehľad ani o odporúčanie KDIGO a pri väčšine tvrdení nie je uvedený stupeň dôkazu. Viacerí autori deklarujú honoráre alebo konzultačnú činnosť pre výrobcov inhibítorov komplementu [1].</p>
<p>Plný text je voľne dostupný na stránke časopisu a náš rozbor vychádza z neho.</p>
<h2>Trombotická mikroangiopatia nie je diagnóza</h2>
<p>Trombotická mikroangiopatia (TMA) opisuje poškodenie endotelu s mikrotrombami. V krvi sa prejaví neimunitnou hemolytickou anémiou so schistocytmi, zvýšenou laktátdehydrogenázou, nízkym haptoglobínom a trombocytopéniou. Po transplantácii sa vyskytuje u 0,8 až 15&nbsp;% príjemcov [2] a jej príčina môže byť rôzna:</p>
<ul>
<li>recidíva aHUS s poruchou regulácie alternatívnej cesty komplementu,</li>
<li>trombotická trombocytopenická purpura s nedostatkom ADAMTS13,</li>
<li>protilátkami sprostredkovaná rejekcia,</li>
<li>inhibítory kalcineurínu a mTOR,</li>
<li>vírusové infekcie, napríklad cytomegalovírus alebo parvovírus B19,</li>
<li>ischemicko-reperfúzne poškodenie a ťažká hypertenzia.</li>
</ul>
<p>Novovzniknutá TMA je po transplantácii častejšia ako recidíva. Recidivujúca forma je však takmer vždy sprostredkovaná komplementom [2]. Rozlíšenie nie je akademické: podporná liečba komplementovú formu nezastaví.</p>
<p>Zákernosť spočíva v tom, že krvný obraz môže byť normálny. V holandskej skupine s neskorou recidívou malo systémovú TMA iba 3 z 8&nbsp;pacientov, u ostatných päť sa pomaly zhoršovala funkcia štepu bez hematologického nálezu [3]. Pri nejasnom poklese filtrácie u pacienta s anamnézou aHUS preto normálny počet trombocytov recidívu nevylučuje a biopsia má veľkú cenu.</p>
<h2>Genetika určuje riziko, nie osud</h2>
<p>Konsenzus odporúča vyšetrenie aspoň génov <em>CFH</em>, <em>CD46</em> (<em>MCP</em>), <em>CFI</em>, <em>C3</em>, <em>CFB</em>, <em>THBD</em>, <em>CFHR1</em>, <em>CFHR5</em> a <em>DGKE</em>, určenie rizikových haplotypov, prestavieb v oblasti <em>CFH/CFHR</em> a protilátok proti faktoru H.</p>
<div class="table-responsive" role="region" aria-label="Riziko recidívy aHUS podľa génu" tabindex="0"><table>
<caption>Frekvencia recidívy aHUS po transplantácii obličky podľa postihnutého génu</caption>
<thead><tr><th scope="col">Gén</th><th scope="col">Podiel pacientov s aHUS</th><th scope="col">Recidíva po transplantácii</th></tr></thead>
<tbody>
<tr><th scope="row"><em>CFH</em></th><td>20 až 30&nbsp;%</td><td>75 až 90&nbsp;%</td></tr>
<tr><th scope="row"><em>CFI</em></th><td>2 až 12&nbsp;%</td><td>45 až 80&nbsp;%</td></tr>
<tr><th scope="row"><em>CFB</em></th><td>1 až 2&nbsp;%</td><td>100&nbsp;%</td></tr>
<tr><th scope="row"><em>C3</em></th><td>5 až 10&nbsp;%</td><td>40 až 70&nbsp;%</td></tr>
<tr><th scope="row"><em>MCP</em></th><td>10 až 15&nbsp;%</td><td>15 až 20&nbsp;%</td></tr>
</tbody></table></div>
<p>Percentá pochádzajú z malých historických súborov z obdobia pred inhibítormi C5. Pri <em>CFB</em> je variant taký vzácny, že údaj 100&nbsp;% stojí na niekoľkých pacientoch. Pozornému čitateľovi neujde ani to, že <em>CFI</em> má v tabuľke podobné alebo vyššie rozpätie ako <em>C3</em>, hoci ho konsenzus radí iba do stredného rizika.</p>
<div class="table-responsive" role="region" aria-label="Stratifikácia rizika recidívy aHUS" tabindex="0"><table>
<caption>Stratifikácia rizika recidívy a navrhovaný postup podľa konsenzu</caption>
<thead><tr><th scope="col">Riziko</th><th scope="col">Kto doň patrí</th><th scope="col">Postup</th></tr></thead>
<tbody>
<tr><th scope="row">Vysoké</th><td>predchádzajúca recidíva, patogénny variant <em>CFH</em>, <em>CFB</em> alebo <em>C3</em>, prestavba <em>CFH/CFHR1</em></td><td>profylaktická inhibícia C5, liečbu neukončovať</td></tr>
<tr><th scope="row">Stredné</th><td>patogénny variant <em>CFI</em>, variant nejasného významu v <em>CFH</em>, <em>CFB</em> alebo <em>C3</em>, homozygotný rizikový haplotyp <em>CFH-H3</em>, protilátky proti faktoru H</td><td>individuálne, po 12&nbsp;mesiacoch bez recidívy možno zvážiť postupné vysadenie</td></tr>
<tr><th scope="row">Nízke</th><td>izolovaný variant <em>MCP</em>, variant <em>DGKE</em> alebo <em>THBD</em>, vymiznuté protilátky, sekundárne formy, negatívna genetika</td><td>dôsledné sledovanie, ak je liečba okamžite dostupná</td></tr>
</tbody></table></div>
<p>Negatívny genetický nález riziko znižuje, no diagnózu nevylučuje. Podľa konsenzu sa približne u tretiny pacientov príčinný variant dnešnými metódami nenájde.</p>
<h2>Prečo profylaxia: argumenty zástancov</h2>
<p>Najčastejšie citovaným podkladom je celosvetový register aHUS. Z 344&nbsp;pacientov po transplantácii dostávalo ekulizumab 188. Kto ho mal už v čase transplantácie, dosiahol do šiestich mesiacov medián eGFR 60,6&nbsp;ml/min/1,73 m². Pri začatí až po transplantácii to bolo 31,5&nbsp;ml/min/1,73 m² u pacientov so známou diagnózou a 9,6&nbsp;ml/min/1,73 m² u tých, ktorým aHUS diagnostikovali až po výkone [4].</p>
<p>Rozdiel je veľký, ale nejde o čistý účinok profylaxie. Do skupín s neskorou liečbou sa dostali práve tí, u ktorých choroba recidivovala. Pacienti bez profylaxie, u ktorých sa nič nestalo, v porovnaní chýbajú.</p>
<p>Biologický argument je silný. Ischémia a reperfúzia poškodzujú endotel hneď po obnovení prietoku a recidíva prichádza často v prvých týždňoch. Štep sa po nej zotavuje horšie ako natívna oblička. Čakanie preto môže stáť funkciu, ktorá sa už nevráti.</p>
<h2>Prečo nie vždy: holandská skúsenosť</h2>
<p>V Holandsku sa od roku 2016 transplantuje bez rutinnej profylaxie. Ekulizumab sa podáva až pri recidíve, zároveň sa kladie dôraz na šetrenie endotelu: nižšie cieľové hladiny takrolimu a dôslednú liečbu vysokého tlaku. V sérii 17 príjemcov od živých darcov recidivovala choroba u jedného pacienta počas mediánu 25&nbsp;mesiacov, hoci 16 z nich malo patogénny alebo pravdepodobne patogénny variant v géne komplementu [5].</p>
<p>Neskoršie sledovanie bolo menej ružové. Celková frekvencia recidívy dosiahla 23&nbsp;%, pri dlhšom sledovaní rovnakého pracoviska 33&nbsp;% (10 z 30&nbsp;pacientov) [6]. Záchranná liečba zlepšila alebo stabilizovala funkciu u 14 z 15&nbsp;pacientov, na konci sledovania však malo šesť z nich eGFR pod 30&nbsp;ml/min/1,73 m² a tri z týchto štepov zanikli. Vysadenie ekulizumabu sa podarilo iba u troch zo siedmich, u ktorých sa oň lekári pokúsili [3].</p>
<p>Priame porovnanie oboch stratégií máme iba z nerandomizovaných kohort. V 38-člennej holandskej skupine so záchrannou stratégiou bolo šesťročné prežívanie štepu 87,1&nbsp;%, v 35-člennej britskej skupine s profylaxiou 65,6&nbsp;% (p = 0,189) [6]. Toto číslo neznamená, že profylaxia škodí. Britskí pacienti mali častejšie najrizikovejšie zmeny <em>CFH</em> (31&nbsp;% oproti 5&nbsp;%) a zriedkavejšie dostali obličku od živého darcu (20&nbsp;% oproti 66&nbsp;%).</p>
<div class="table-responsive" role="region" aria-label="Profylaxia a záchranná liečba aHUS po transplantácii" tabindex="0"><table>
<caption>Profylaxia a záchranná liečba: čo ktorá stratégia vyžaduje</caption>
<thead><tr><th scope="col">Hľadisko</th><th scope="col">Profylaxia inhibítorom C5</th><th scope="col">Liečba pri recidíve</th></tr></thead>
<tbody>
<tr><th scope="row">Hlavná výhoda</th><td>chráni štep v najrizikovejšom období</td><td>časť pacientov liek nikdy nebude potrebovať</td></tr>
<tr><th scope="row">Hlavné riziko</th><td>dlhodobá náchylnosť na meningokokovú infekciu, vysoké náklady</td><td>nezvratná strata funkcie pri neskorom rozpoznaní</td></tr>
<tr><th scope="row">Podmienka</th><td>očkovanie pred transplantáciou, zabezpečená úhrada</td><td>časté kontroly, dostupná biopsia a liek k dispozícii bez odkladu</td></tr>
<tr><th scope="row">Vhodnosť podľa konsenzu</th><td>vysoké riziko</td><td>nízke riziko, individuálne stredné</td></tr>
</tbody></table></div>
<p>Náš výklad: pri vysokorizikovom variante <em>CFH</em> alebo po strate štepu je profylaxia lepšie podložená a katalánsky návrh je rozumný. Pri strednom riziku rozhoduje, či pracovisko dokáže recidívu rozpoznať a liečiť v priebehu hodín až dní. Tam, kde by schvaľovanie lieku trvalo týždne, nie je záchranná stratégia bezpečnou alternatívou.</p>
<h2>Kedy možno liečbu ukončiť</h2>
<p>Konsenzus vysadenie neodporúča pri vysokorizikových variantoch ani po recidíve v štepe. Pri strednom riziku pripúšťa postupné ukončenie po roku bez recidívy.</p>
<p>Údaje o natívnych obličkách sú povzbudivejšie. Vo francúzskej prospektívnej štúdii recidivovalo po vysadení ekulizumabu 13 z 55&nbsp;pacientov (23&nbsp;%). Riziko zvyšoval vzácny variant v géne komplementu, ženské pohlavie a vyššia hladina sC5b-9 [7]. V britskej štúdii SETS aHUS sa choroba vrátila u 4 z 28&nbsp;pacientov, všetci mali zistenú príčinu poruchy regulácie komplementu [8]. Časť vysokorizikových pacientov však bola z britskej štúdie vylúčená. Na príjemcov štepu sa tieto výsledky preto nedajú preniesť bez výhrad.</p>
<h2>Ekulizumab a ravulizumab</h2>
<p>Obe protilátky viažu C5. Ravulizumab má dlhší polčas a udržiavaciu dávku možno u dospelých podávať každých osem týždňov namiesto dvoch. V dvojročnej analýze štúdií fázy 3 dosiahlo úplnú odpoveď TMA 61&nbsp;% dospelých a 90&nbsp;% detí bez predchádzajúcej liečby inhibítorom C5 [9]. Pre príjemcov obličky sú údaje skromnejšie. Konsenzus cituje najmä španielsku štúdiu 68&nbsp;pacientov zo 14 pracovísk bez recidívy a straty štepu počas šiestich mesiacov a použitie ravulizumabu sám hodnotí úrovňou dôkazu 2 a stupňom odporúčania B.</p>
<p>V časti o plazmaferéze sme v dokumente našli vnútorný nesúlad. Text uvádza polčas ekulizumabu 92,9 až 291 hodín a prepočítava ho na dva až štyri dni. V skutočnosti je 291 hodín približne 12&nbsp;dní a na inom mieste sa v konsenze uvádza polčas 11&nbsp;dní. Odporúčané posunutie prvej plazmaferézy o 72 až 96 hodín preto nepreberáme. Dávkovanie a potrebu doplnkovej dávky po plazmaferéze alebo pri podaní imunoglobulínov treba overiť v platnom súhrne charakteristických vlastností lieku.</p>
<p>Opatrnosť je potrebná aj pri nefrotickej proteinúrii, lebo protilátka sa stráca močom a komplement nemusí byť dostatočne potlačený. Laboratórne sa účinok najčastejšie sleduje aktivitou klasickej cesty (CH50), ktorá má byť nižšia ako 10&nbsp;%, a prípadne hladinou lieku. Test ukladania C5b-9 na endotelové bunky v kultúre považuje konsenzus za užitočný v zložitých situáciách, zároveň priznáva protichodné výsledky a chýbajúce overenie na väčších súboroch.</p>
<h2>Meningokok: riziko, ktoré očkovanie neodstráni</h2>
<p>Liečba ekulizumabom zvyšuje výskyt invazívneho meningokokového ochorenia približne 1 000- až 2 000-násobne. V americkom súbore 16 prípadov bolo 14&nbsp;pacientov očkovaných aspoň jednou dávkou [10]. Podľa farmakovigilančnej databázy výrobcu sa frekvencia hlásení v bežnej praxi v roku 2024 pohybovala okolo 0,25 prípadu na 100&nbsp;pacientorokov pri ekulizumabe a 0,10 pri ravulizumabe [11].</p>
<p>Konsenzus preto odporúča:</p>
<ul>
<li>očkovať proti meningokokom skupín A, C, W, Y aj B najmenej dva týždne pred začatím liečby, u kandidátov ideálne ešte pred zaradením na čakaciu listinu,</li>
<li>pri neodkladnom začatí liečby podávať antibiotickú profylaxiu,</li>
<li>pri voľbe antibiotika myslieť na penicilín, ktorý uprednostňuje časť zahraničných odporúčaní, a na narastajúcu rezistenciu kmeňov.</li>
</ul>
<p>Niektorí odborníci navrhujú antibiotickú profylaxiu počas celej liečby inhibítorom C5. O jej trvaní má rozhodnúť pracovisko podľa miestnych pravidiel.</p>
<p>Pacient aj jeho rodina musia vedieť, že horúčka, silná bolesť hlavy alebo krvácavé škvrny na koži sú dôvodom na okamžité vyšetrenie, aj keď bol očkovaný.</p>
<h2>Živý darca z rodiny</h2>
<p>Pri TMA s genetickou príčinou konsenzus odporúča príbuznému darcovi sa vyhnúť. Negatívny test darcu bezpečnosť nezaručuje, lebo časť príčinných variantov zostáva neznáma. Ohrozený je aj darca: strata jednej obličky a chirurgická záťaž by u nosiča mohli chorobu vyvolať. Nepríbuzný živý darca tento problém nemá a krátka ischémia je pri aHUS výhodou.</p>
<h2>Otázky pred zaradením na čakaciu listinu</h2>
<ol>
<li>Je príčina zlyhania obličiek skutočne objasnená? Hypertenzia s TMA v biopsii alebo nejasné rýchle zlyhanie v mladom veku si zaslúžia prehodnotenie.</li>
<li>Vyšetrili sa gény komplementu vrátane prestavieb <em>CFH/CFHR</em> a protilátky proti faktoru H? Je starší nález potrebné aktualizovať?</li>
<li>Do ktorej rizikovej skupiny pacient patrí a kto o stratégii rozhodol?</li>
<li>Je dokončené očkovanie?</li>
<li>Kto a ako rýchlo zabezpečí inhibítor C5, ak recidíva príde cez víkend?</li>
<li>Je dohodnutý imunosupresívny režim, cieľový tlak a rozpis kontrol v prvých troch mesiacoch?</li>
</ol>
<p>Zoznam je naším zhrnutím konsenzu pre predtransplantačnú ambulanciu. Úhradu inhibítorov C5 v slovenských podmienkach sme neoverovali a treba ju vyriešiť s poisťovňou pred transplantáciou.</p>
<h2>Hranice dokumentu</h2>
<ul>
<li>Naratívny prehľad nezaručuje, že sa zohľadnili všetky relevantné práce.</li>
<li>Porovnanie profylaxie so záchrannou liečbou v randomizovanej štúdii neexistuje.</li>
<li>Odporúčania vznikli v systéme, ktorý má skúsené laboratóriá a sieť pracovísk. Inde môžu byť ťažšie uskutočniteľné.</li>
<li>Nové inhibítory vrátane iptakopanu a krovalimabu sa pri aHUS skúmajú, u príjemcov obličky ich však konsenzus neodporúča.</li>
</ul>
<p>Medzinárodný rámec poskytujú závery konferencií KDIGO z rokov 2015 a 2022 [12, 13]. Katalánsky dokument ich dopĺňa o praktickú organizáciu starostlivosti, nenahrádza ich.</p>
<h2>Záver</h2>
<p>Transplantácia je dnes pre pacienta s aHUS reálnou možnosťou, ak sa o riziku recidívy rozhodne vopred. Pri vysokom riziku má profylaktická inhibícia C5 dobré odôvodnenie. Pri strednom a nízkom riziku je rovnocennou otázkou, či pracovisko dokáže zachytiť recidívu včas. Bez genetického vyšetrenia a hotového plánu sa zodpovedne nedá zvoliť ani jedna cesta.</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><em>Ignacio Revuela, Gema Ariceta, Carla Burballa, Christian Cordoba, Álvaro Madrid, Anna Manonelles, Anna Vila, Francesc Moreso. Update on atypical hemolytic uremic syndrome and kidney transplantation: Consensus document of the Catalan Society of Transplantation. Nefrologia. 2026:501709, publikované elektronicky pred zaradením do čísla. <a href="https://doi.org/10.1016/j.nefroe.2026.501709" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.nefroe.2026.501709</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/43234637/" target="_blank" rel="noopener noreferrer">PubMed 43234637</a>. <a href="https://www.revistanefrologia.com/en-update-on-atypical-hemolytic-uremic-articulo-S2013251426002610" target="_blank" rel="noopener noreferrer">plný text u vydavateľa</a>.</em></li>
<li><em>Anuja Java, Matthew A Sparks, David Kavanagh. Post-transplant Thrombotic Microangiopathy. Journal of the American Society of Nephrology. 2025;36(5):940-951. <a href="https://doi.org/10.1681/ASN.0000000645" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1681/ASN.0000000645</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/39888686/" target="_blank" rel="noopener noreferrer">PubMed 39888686</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12059091/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Caroline Duineveld, Romy N Bouwmeester, Kioa L Wijnsma, F J Bemelman, J W van der Heijden, S P Berger, L P W J van den Heuvel, Nicole C A J van de Kar, Jack F M Wetzels, Dutch aHUS Working Group. Eculizumab Rescue Therapy in Patients With Recurrent Atypical Hemolytic Uremic Syndrome After Kidney Transplantation. Kidney international reports. 2023;8(4):715-726. <a href="https://doi.org/10.1016/j.ekir.2023.01.016" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.ekir.2023.01.016</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/37069997/" target="_blank" rel="noopener noreferrer">PubMed 37069997</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10105043/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Andrew M Siedlecki, Nicole Isbel, Johan Vande Walle, Jennifer James Eggleston, David J Cohen, Global aHUS Registry. Eculizumab Use for Kidney Transplantation in Patients With a Diagnosis of Atypical Hemolytic Uremic Syndrome. Kidney international reports. 2019;4(3):434-446. <a href="https://doi.org/10.1016/j.ekir.2018.11.010" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.ekir.2018.11.010</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/30899871/" target="_blank" rel="noopener noreferrer">PubMed 30899871</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC6409407/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Caroline Duineveld, Jacobien C Verhave, Stefan P Berger, Nicole C A J van de Kar, Jack F M Wetzels. Living Donor Kidney Transplantation in Atypical Hemolytic Uremic Syndrome: A Case Series. American journal of kidney diseases. 2017;70(6):770-777. <a href="https://doi.org/10.1053/j.ajkd.2017.06.024" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1053/j.ajkd.2017.06.024</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/28821363/" target="_blank" rel="noopener noreferrer">PubMed 28821363</a>.</em></li>
<li><em>Caroline Duineveld, Emily K Glover, Romy N Bouwmeester, Nicole C A J van de Kar, David Kavanagh, Jack F M Wetzels, Neil S Sheerin. Kidney Transplantation in Patients With aHUS: A Comparison of Eculizumab Prophylaxis Versus Rescue Therapy. Transplantation. 2025;109(3):511-518. <a href="https://doi.org/10.1097/TP.0000000000005135" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1097/TP.0000000000005135</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/39049128/" target="_blank" rel="noopener noreferrer">PubMed 39049128</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11834958/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Fadi Fakhouri, Marc Fila, Aurélie Hummel, David Ribes, Anne-Laure Sellier-Leclerc, Simon Ville, Claire Pouteil-Noble, Jean-Philippe Coindre, Moglie Le Quintrec, Eric Rondeau, Olivia Boyer, François Provôt, Djamal Djeddi, William Hanf, Yahsou Delmas, Ferielle Louillet, Annie Lahoche, Guillaume Favre, Valérie Châtelet, Emma Allain Launay, Claire Presne, Ariane Zaloszyc, Sophie Caillard, Stéphane Bally, Quentin Raimbourg, Leïla Tricot, Christiane Mousson, Aurélie Le Thuaut, Chantal Loirat, Véronique Frémeaux-Bacchi. Eculizumab discontinuation in children and adults with atypical hemolytic-uremic syndrome: a prospective multicenter study. Blood. 2021;137(18):2438-2449. <a href="https://doi.org/10.1182/blood.2020009280" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1182/blood.2020009280</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/33270832/" target="_blank" rel="noopener noreferrer">PubMed 33270832</a>.</em></li>
<li><em>Andrew Bryant, Jan Lecouturier, Giovany Orozco-Leal, Victoria Brocklebank, Sonya Carnell, Thomas Chadwick, Sarah Dunn, Sally Johnson, David Kavanagh, Ciara Kennedy, Michael Malina, Emma Montgomery, Colin Muirhead, Yemi Oluboyede, Luke Vale, Chris Weetman, Edwin Wong, Neil S Sheerin, SETS aHUS Consortium. Eculizumab withdrawal and monitoring in atypical haemolytic uraemic syndrome (SETS aHUS): a multicentre, open label, prospective, single arm trial. The Lancet regional health. Europe. 2025;56:101392. <a href="https://doi.org/10.1016/j.lanepe.2025.101392" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.lanepe.2025.101392</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/41550273/" target="_blank" rel="noopener noreferrer">PubMed 41550273</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12811780/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Bradley P Dixon, David Kavanagh, Alvaro Domingo Madrid Aris, Brigitte Adams, Hee Gyung Kang, Edward Wang, Katherine Garlo, Masayo Ogawa, Praveen Amancha, Sourish Chakravarty, Nils Heyne, Seong Heon Kim, Spero Cataland, Sung-Soo Yoon, Yoshitaka Miyakawa, Yosu Luque, Melissa Muff-Luett, Kazuki Tanaka, Larry A Greenbaum. Ravulizumab in Atypical Hemolytic Uremic Syndrome: An Analysis of 2-Year Efficacy and Safety Outcomes in 2 Phase 3 Trials. Kidney medicine. 2024;6(8):100855. <a href="https://doi.org/10.1016/j.xkme.2024.100855" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.xkme.2024.100855</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/39105067/" target="_blank" rel="noopener noreferrer">PubMed 39105067</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11298908/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Lucy A McNamara, Nadav Topaz, Xin Wang, Susan Hariri, LeAnne Fox, Jessica R MacNeil. High Risk for Invasive Meningococcal Disease Among Patients Receiving Eculizumab (Soliris) Despite Receipt of Meningococcal Vaccine. MMWR. Morbidity and mortality weekly report. 2017;66(27):734-737. <a href="https://doi.org/10.15585/mmwr.mm6627e1" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.15585/mmwr.mm6627e1</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/28704351/" target="_blank" rel="noopener noreferrer">PubMed 28704351</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC5687588/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Cynthia Carrillo Infante, Arshad Mujeebuddin. Eculizumab and ravulizumab clinical trial and real-world pharmacovigilance of meningococcal infections across indications. PloS one. 2025;20(9):e0332073. <a href="https://doi.org/10.1371/journal.pone.0332073" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1371/journal.pone.0332073</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/40938812/" target="_blank" rel="noopener noreferrer">PubMed 40938812</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12431217/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Timothy H J Goodship, H Terence Cook, Fadi Fakhouri, Fernando C Fervenza, Véronique Frémeaux-Bacchi, David Kavanagh, Carla M Nester, Marina Noris, Matthew C Pickering, Santiago Rodríguez de Córdoba, Lubka T Roumenina, Sanjeev Sethi, Richard J H Smith, Conference Participants. Atypical hemolytic uremic syndrome and C3 glomerulopathy: conclusions from a "Kidney Disease: Improving Global Outcomes" (KDIGO) Controversies Conference. Kidney international. 2017;91(3):539-551. <a href="https://doi.org/10.1016/j.kint.2016.10.005" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.kint.2016.10.005</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/27989322/" target="_blank" rel="noopener noreferrer">PubMed 27989322</a>.</em></li>
<li><em>Marina Vivarelli, Jonathan Barratt, Laurence H Beck, Fadi Fakhouri, Daniel P Gale, Elena Goicoechea de Jorge, Marta Mosca, Marina Noris, Matthew C Pickering, Katalin Susztak, Joshua M Thurman, Michael Cheung, Jennifer M King, Michel Jadoul, Wolfgang C Winkelmayer, Richard J H Smith, for Conference Participants. The role of complement in kidney disease: conclusions from a Kidney Disease: Improving Global Outcomes (KDIGO) Controversies Conference. Kidney international. 2024;106(3):369-391. <a href="https://doi.org/10.1016/j.kint.2024.05.015" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.kint.2024.05.015</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/38844295/" target="_blank" rel="noopener noreferrer">PubMed 38844295</a>.</em></li>
</ol>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=ekulizumab-prevencia-abmr-transplantacia-oblicky">Ekulizumab v prevencii protilátkami sprostredkovanej rejekcie po transplantácii obličky</a></li>
<li><a href="article.php?slug=geneticke-testovanie-obliciek-zriedkavo">Genetické testovanie pri ochoreniach obličiek sa stále ponúka príliš zriedkavo</a></li>
<li><a href="article.php?slug=ockovanie-ckd-transplantacia-oblicky-vakciny-nacasovanie">Očkovanie pri chronickej chorobe obličiek (CKD) a po transplantácii obličky: praktický prehľad vakcín a načasovania</a></li>
<li><a href="article.php?slug=kardiorenalne-riziko-predtransplantacne-vysetrenie-esc-era">Vyšetrenie kardiovaskulárneho rizika pri chorobe obličiek podľa synopsy ESC a ERA</a></li>
</ul>
HTML,
];

// ── Vkladanie do databázy ──────────────────────────────────────────────────────

// POZOR: každý vložený článok zaradí samostatné avízo pre KAŽDÉHO odberateľa.
// Pri dávke N článkov to znamená N × počet odberateľov e-mailov naraz
// (2026-09-09: 12 článkov = 144 e-mailov). Preto je predvolená hodnota `false`.
// Na `true` prepni vedome — pri jednom článku, ktorý má ísť do newslettera.
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_ahus-transplantacia-oblicky-katalansky-konsenzus_article',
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
