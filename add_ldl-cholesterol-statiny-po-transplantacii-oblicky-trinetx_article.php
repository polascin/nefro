<?php

/**
 * add_ldl-cholesterol-statiny-po-transplantacii-oblicky-trinetx_article.php
 * Hlavný zdroj: PMID 43159217, doi 10.1111/ctr.70787.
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
    'title'        => 'LDL cholesterol po transplantácii obličky: prečo hodnota do 2,6 mmol/l nie je liečebným cieľom',
    'slug'         => 'ldl-cholesterol-statiny-po-transplantacii-oblicky-trinetx',
    'author'       => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top'       => 0,
    'excerpt'      => 'V kohorte TriNetX sa LDL cholesterol do 2,6 mmol/l po transplantácii obličky spájal s nižším výskytom kardiovaskulárnych príhod (aHR 0,85). Hodnota do 1,8 mmol/l ďalší prínos neukázala. Čo z toho možno vyvodiť a čo nie.',
    'content'      => <<<'HTML'
<p>Príjemcovia transplantovanej obličky, ktorí pri liečbe statínom dosiahli LDL cholesterol (LDL-C) najviac 2,6&nbsp;mmol/l (100&nbsp;mg/dl), mali v americkej kohorte menej kardiovaskulárnych príhod než pacienti s vyššou hodnotou: 25,4&nbsp;% oproti 30,2&nbsp;%, upravený pomer rizík (aHR) 0,85 (95&nbsp;% interval spoľahlivosti, IS, 0,76 až 0,95). Hodnota do 1,8&nbsp;mmol/l (70&nbsp;mg/dl) ďalší prínos nepriniesla a neprejavil sa ani pri intenzívnejšom statíne [1].</p>
<p>Znie to ako návod na cieľovú hodnotu po transplantácii. Nie je ním. Štúdia porovnávala pacientov podľa toho, aký LDL-C <em>mali</em>, nie podľa toho, aký im niekto <em>určil</em>. Samotní autori upozorňujú, že výsledok sa nemá čítať ako liečebný cieľ. Napriek tomu stojí za pozornosť, pretože ukazuje, kde sa v potransplantačnej starostlivosti stráca viac než na rozdiele medzi 1,8 a 2,6&nbsp;mmol/l.</p>
<figure>
<a href="img/ldl-cholesterol-statiny-po-transplantacii-oblicky-trinetx.webp" rel="noopener noreferrer" target="_blank"><img src="img/ldl-cholesterol-statiny-po-transplantacii-oblicky-trinetx.webp" alt="Koronárna artéria v pozdĺžnom reze so žltkastým aterosklerotickým plátom v stene, popri ktorom prúdia červené krvinky." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna k ateroskleróze koronárnej artérie. Nejde o snímku pacienta.</figcaption>
</figure>
<h2>Prečo cieľ po transplantácii chýba</h2>
<p>Statíny po transplantácii obličky sa opierajú najmä o jednu veľkú randomizovanú štúdiu. ALERT zaradila 2&nbsp;102&nbsp;pacientov a porovnávala fluvastatín s placebom. Po priemerne 5,1&nbsp;roka bol LDL-C pri fluvastatíne nižší o 32&nbsp;%, no primárny ukazovateľ (srdcová smrť, nefatálny infarkt myokardu alebo koronárna intervencia) sa štatisticky významne neznížil: pomer rizík 0,83 (95&nbsp;% IS 0,64 až 1,06). Srdcových úmrtí a nefatálnych infarktov spolu bolo menej, 70 oproti 104 (0,65; 95&nbsp;% IS 0,48 až 0,88) [2]. V otvorenom predĺžení na 6,7&nbsp;roka už rozdiel v pôvodnom primárnom ukazovateli významnosť dosiahol (HR 0,79; 95&nbsp;% IS 0,63 až 0,99), celková mortalita ani strata štepu sa však nelíšili [3].</p>
<p>ALERT teda odpovedala na otázku, či podávať statín. Na otázku, ako nízko má LDL-C klesnúť, nie. Cochranov prehľad z roku 2014 hodnotil dôkazy ako nepresné a priame porovnanie rôznych statínových režimov nedokázal zhrnúť [4]. Metaanalýza 27 štúdií z roku 2024 zistila pri užívaní statínov menej závažných kardiovaskulárnych príhod (RR 0,87; 95&nbsp;% IS 0,67 až 0,96) aj nižšiu mortalitu (RR 0,84; 95&nbsp;% IS 0,74 až 0,94). Sedemnásť z týchto štúdií však bolo observačných a istotu dôkazu pre mortalitu autori označili za nízku. Aj oni uzavreli, že dávkovanie a cieľové hodnoty zostávajú otvorené [5].</p>
<p>Odporúčania túto medzeru odrážajú. KDIGO z roku 2013 navrhuje dospelým po transplantácii obličky liečbu statínom (stupeň 2B) a u väčšiny pacientov nepovažuje opakované meranie lipidov za potrebné [6]. Je to stratégia „nasadiť a netitrovať“. Odporúčanie KDIGO pre chronickú chorobu obličiek (CKD) z roku 2024 ju pri CKD spresnilo: režim sa má vyberať tak, aby bol absolútny pokles LDL-C čo najväčší [7]. Základné odporúčania na statín v tomto dokumente sa však výslovne vzťahujú na ľudí bez dialýzy a bez transplantovanej obličky.</p>
<p>Pracovná skupina KDIGO vysvetlila, prečo je odporúčanie po transplantácii iba slabé: primárna analýza ALERT nebola štatisticky významná a ide o jedinú randomizovanú štúdiu. Liečbu napriek tomu považovala za opodstatnenú u všetkých dospelých príjemcov, lebo ich kardiovaskulárne riziko časom rastie. Výnimku pripustila pri mladších pacientoch, napríklad do 30&nbsp;rokov bez tradičných rizikových faktorov. Takýto človek môže statín odmietnuť, ak malému absolútnemu prínosu pripisuje menšiu váhu než ďalšiemu lieku a jeho rizikám [6].</p>
<p>Všeobecné odporúčania sa medzitým posunuli iným smerom. Európska aktualizácia z roku 2025 aj americké odporúčania z roku 2026 vychádzajú z toho, že prínos závisí od skoršieho, hlbšieho a trvalého zníženia aterogénnych lipoproteínov [15]. Transplantovaný pacient sa tak ocitá medzi dvoma prístupmi: nefrologickým, ktorý cieľ neurčuje, a kardiologickým, ktorý ho určuje podľa rizika. Práve preto vznikla potreba údajov priamo z tejto populácie.</p>
<h2>Koho štúdia sledovala</h2>
<p>Zeleke a spolupracovníci použili sieť TriNetX, ktorá združuje elektronickú zdravotnú dokumentáciu amerických zdravotníckych zariadení. Hľadali dospelých po transplantácii samotnej obličky v rokoch 2010 až 2021, ktorí dostali statín do roka od výkonu. Rozhodujúci bol posledný LDL-C nameraný medzi prvým a druhým rokom po transplantácii. Výsledky sa sledovali do novembra 2025, priemerne 5,6&nbsp;roka [1].</p>
<p>Cesta k analyzovanej vzorke je rovnako poučná ako výsledok:</p>
<div class="table-responsive" role="region" aria-label="Od všetkých príjemcov k analyzovanej vzorke" tabindex="0"><table>
<caption>Od všetkých príjemcov k analyzovanej vzorke [1]</caption>
<thead><tr><th scope="col">Krok</th><th scope="col">Počet pacientov</th></tr></thead>
<tbody>
<tr><th scope="row">Transplantácia samotnej obličky 2010 až 2021</th><td>37&nbsp;811</td></tr>
<tr><th scope="row">Statín predpísaný do jedného roka</th><td>19&nbsp;450 (51,4&nbsp;%)</td></tr>
<tr><th scope="row">Z nich so záznamom LDL-C medzi 1. a 2. rokom</th><td>11&nbsp;345 (58&nbsp;%)</td></tr>
<tr><th scope="row">LDL-C najviac 100&nbsp;mg/dl / nad 100&nbsp;mg/dl</th><td>8&nbsp;107 / 3&nbsp;238</td></tr>
<tr><th scope="row">Po párovaní podľa skóre náchylnosti (propensity score)</th><td>3&nbsp;232 / 3&nbsp;232</td></tr>
<tr><th scope="row">Hodnotení pre primárny ukazovateľ</th><td>2&nbsp;108 / 2&nbsp;155</td></tr>
</tbody></table></div>
<p>Posledný riadok v abstrakte nenájdeme. Pacienti, ktorí niektorú zo sledovaných príhod prekonali už pred meraním LDL-C, sa do hodnotenia primárneho ukazovateľa nedostali. Percentá 25,4 a 30,2 sa preto týkajú 4&nbsp;263 ľudí, nie 6&nbsp;464, a vypovedajú skôr o prvej príhode než o sekundárnej prevencii.</p>
<p>Priemerný vek bol 56,6&nbsp;roka, muži tvorili 61,6&nbsp;%, diabetes malo 57,8&nbsp;% a koronárnu chorobu srdca 30,4&nbsp;% pacientov. Takrolimus užívalo viac ako 91&nbsp;%, cyklosporín menej než 5&nbsp;% [1]. V tom sa kohorta líši od éry štúdie ALERT a približuje sa dnešnej praxi.</p>
<h3>Na koho sa výsledok vzťahuje</h3>
<p>Párovanie malo aj menej nápadný dôsledok. Skupina s nižším LDL-C bola pred ním staršia (57,5 oproti 54,5&nbsp;roka), častejšie mala diabetes (60,8&nbsp;% oproti 50,8&nbsp;%) aj koronárnu chorobu srdca (32,8&nbsp;% oproti 24,5&nbsp;%). Párovaním sa z nej vybralo iba 3&nbsp;232 z 8&nbsp;107 ľudí, a to tých, ktorí sa podobali pacientom s vyšším LDL-C. Výsledok preto najlepšie opisuje o niečo mladšieho príjemcu s nižším výskytom koronárnej choroby. O starších pacientoch s diabetom a koronárnou chorobou, ktorí boli v nespárovanej časti zastúpení častejšie, hovorí menej [1].</p>
<p>Po párovaní sa skupiny až na malý rozdiel v krvnom tlaku zhodovali v sledovaných charakteristikách, od imunosupresie po výskyt rejekcie. Zhoda v meraných znakoch však nezaručuje zhodu v nemeraných. Autori vypočítali, že na úplné vysvetlenie výsledku pri hranici 2,6&nbsp;mmol/l by stačil nemeraný faktor, ktorý by s nízkym LDL-C aj s príhodami súvisel s pomerom rizík 1,63. Na posunutie intervalu spoľahlivosti k jednotke by stačilo 1,29. Či takú silu má rozdiel v dodržiavaní liečby, z údajov zistiť nemožno.</p>
<h2>Čo vyšlo pri troch hraniciach</h2>
<p>Primárnym ukazovateľom bol rozšírený súbor závažných kardiovaskulárnych príhod (MACE): infarkt myokardu, cievna mozgová príhoda, srdcové zlyhávanie, zastavenie srdca alebo smrť z akejkoľvek príčiny.</p>
<div class="table-responsive" role="region" aria-label="Výsledky podľa hranice LDL cholesterolu" tabindex="0"><table>
<caption>Výsledky po párovaní podľa dosiahnutého LDL-C, aHR (95&nbsp;% IS) [1]</caption>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">Do 1,8&nbsp;mmol/l oproti vyššiemu</th><th scope="col">Do 2,6&nbsp;mmol/l oproti vyššiemu</th><th scope="col">Do 3,4&nbsp;mmol/l oproti vyššiemu</th></tr></thead>
<tbody>
<tr><th scope="row">Rozšírený MACE</th><td>1,01 (0,91 až 1,12)</td><td>0,85 (0,76 až 0,95)</td><td>0,81 (0,67 až 0,97)</td></tr>
<tr><th scope="row">Infarkt myokardu</th><td>0,93 (0,79 až 1,09)</td><td>0,76 (0,63 až 0,91)</td><td>0,64 (0,48 až 0,84)</td></tr>
<tr><th scope="row">Srdcové zlyhávanie</th><td>1,00 (0,89 až 1,14)</td><td>0,85 (0,73 až 0,98)</td><td>0,74 (0,58 až 0,93)</td></tr>
<tr><th scope="row">Cievna mozgová príhoda</th><td>0,94 (0,78 až 1,13)</td><td>0,84 (0,68 až 1,03)</td><td>0,72 (0,51 až 1,03)</td></tr>
<tr><th scope="row">Celková mortalita</th><td>1,01 (0,92 až 1,11)</td><td>0,89 (0,80 až 1,00)</td><td>0,96 (0,80 až 1,17)</td></tr>
</tbody></table></div>
<p>Pri hranici 2,6&nbsp;mmol/l bol absolútny rozdiel v rozšírenom MACE 4,8 percentuálneho bodu. Podieľali sa na ňom najmä infarkty (6,8&nbsp;% oproti 9,1&nbsp;%) a srdcové zlyhávanie (13,8&nbsp;% oproti 16,6&nbsp;%). Rozdiel v mortalite, 16,2&nbsp;% oproti 18,8&nbsp;%, zostal na hranici štatistickej významnosti [1].</p>
<p>Porovnanie „do 70“ oproti „nad 70&nbsp;mg/dl“ má slabinu: v druhej skupine sú spolu pacienti s výbornou aj zlou hodnotou. Autori preto doplnili analýzu so spoločnou referenčnou skupinou 71 až 100&nbsp;mg/dl. Ani v nej nemali pacienti do 70&nbsp;mg/dl menej príhod (aHR 1,03; 95&nbsp;% IS 0,92 až 1,16). Naopak, pásmo 71 až 100&nbsp;mg/dl vyšlo lepšie než hodnoty nad 100&nbsp;mg/dl (aHR 0,88; 95&nbsp;% IS 0,77 až 0,99) [1].</p>
<p>Výsledok nestojí iba na srdcovom zlyhávaní. Po jeho vynechaní zostala súvislosť pri hranici 2,6&nbsp;mmol/l podobná (aHR 0,82; 95&nbsp;% IS 0,72 až 0,94) a pri hranici 1,8&nbsp;mmol/l nevýznamná (0,92; 95&nbsp;% IS 0,83 až 1,02) [1]. Posledný interval stojí za povšimnutie: pripúšťa aj zníženie rizika o 17&nbsp;%. Štúdia teda prínos nižších hodnôt nedokázala, ale ani nevylúčila.</p>
<h2>Prečo to nedokazuje, že pod 1,8&nbsp;mmol/l sa už neoplatí ísť</h2>
<p>Biologicky by bolo zvláštne, keby pokles LDL-C pod určitou hodnotou prestal pôsobiť. Metaanalýza individuálnych údajov z 28 randomizovaných štúdií ukázala na každý 1&nbsp;mmol/l poklesu LDL-C o 21&nbsp;% menej závažných cievnych príhod. Relatívny prínos sa zmenšoval s klesajúcou filtráciou, z RR 0,78 pri eGFR aspoň 60&nbsp;ml/min/1,73 m² na 0,85 pri eGFR 30 až 44&nbsp;ml/min/1,73 m², a u dialyzovaných sa nepreukázal (0,94; 99&nbsp;% IS 0,79 až 1,11) [8]. Zmenšený účinok pri horšej funkcii obličiek je teda doložený, dno účinku nie.</p>
<p>Nulový výsledok pri nízkom LDL-C má aspoň tri možné vysvetlenia:</p>
<ul>
<li><strong>Obrátená príčinnosť.</strong> Nízky cholesterol môže byť následkom podvýživy, ochorenia pečene alebo ťažkej choroby. Túto možnosť pripúšťajú aj autori.</li>
<li><strong>Indikácia.</strong> Pacient s najvyšším rizikom dostáva najintenzívnejšiu liečbu, a preto má najnižší LDL-C. Párovanie to zmierni, nie odstráni.</li>
<li><strong>Iné mechanizmy.</strong> Po transplantácii sa na riziku podieľajú imunosupresia, diabetes, hypertenzia, chronický zápal a funkcia štepu. Časť príhod, najmä srdcové zlyhávanie, s LDL-C súvisí len nepriamo.</li>
</ul>
<p>Autori sa pokúsili podoprieť nulový výsledok takzvanou E-hodnotou. Tá udáva, aká silná by musela byť súvislosť nemeraného faktora s expozíciou aj s výsledkom, aby zistenie vysvetlila; malá hodnota znamená, že stačí slabé skreslenie [9]. Pri hranici 70&nbsp;mg/dl vyšla E-hodnota 1,11 a autori v nej vidia potvrdenie, že prínos naozaj chýba. S týmto výkladom nesúhlasíme. E-hodnota posudzuje odolnosť nájdeného účinku. Nulový výsledok ňou potvrdiť nemožno a hodnota blízka jednej svedčí skôr o jeho krehkosti.</p>
<h2>Intenzita statínu: pozor na definíciu</h2>
<p>Stredne až vysoko intenzívna liečba sa s nižším výskytom príhod nespájala (33,2&nbsp;% oproti 32,8&nbsp;%; aHR 1,09; 95&nbsp;% IS 1,00 až 1,18) a celková mortalita pri nej bola dokonca vyššia (aHR 1,11; 95&nbsp;% IS 1,02 až 1,22) [1]. Autori to pripisujú výberu rizikovejších pacientov na silnejšiu liečbu, keďže ani jedna kardiovaskulárna zložka sa samostatne nezhoršila. Je to pravdepodobné vysvetlenie, nie dokázané.</p>
<p>Dôležité je, čo sa za „stredne až vysoko intenzívnu“ liečbu považovalo: atorvastatín od 20&nbsp;mg, rozuvastatín od 10&nbsp;mg a simvastatín od 20&nbsp;mg denne. To sú prakticky dávky, ktoré KDIGO uvádza ako odporúčané pre pokročilú CKD a po transplantácii: atorvastatín 20&nbsp;mg, rozuvastatín 10&nbsp;mg, simvastatín 40&nbsp;mg, pravastatín 40&nbsp;mg, fluvastatín 80&nbsp;mg [6]. Štúdia teda neporovnávala štandardnú dávku s vysokou. Porovnávala dávky zväčša nižšie, než sú odporúčané, s dávkami na úrovni odporúčania a vyššími. <strong>Kto by z nej vyvodil, že po transplantácii stačí nízka dávka, urobil by záver, ktorý nerandomizované porovnanie neunesie.</strong></p>
<p>Autori porovnali intenzitu liečby aj medzi pacientmi, ktorí mali LDL-C v rovnakom pásme 71 až 100&nbsp;mg/dl. Rozdiel nenašli (aHR pre MACE 0,94; 95&nbsp;% IS 0,77 až 1,12). Usudzujú z toho, že záleží na dosiahnutej hodnote, nie na ceste k nej [1]. Je to v súlade s poznatkami z randomizovaných štúdií, kde prínos zodpovedá veľkosti poklesu LDL-C [8], v tejto práci však ide o nepriamy dôkaz.</p>
<p>Zaujímavý je jeden prieskumný signál. U pacientov, ktorým LDL-C zostal nad 2,6&nbsp;mmol/l, sa intenzívnejšia liečba spájala s nižším výskytom príhod (aHR 0,75; 95&nbsp;% IS 0,63 až 0,90), test interakcie však tesne nevyšiel (p = 0,052) [1]. Je to námet na štúdiu, nie na zmenu praxe.</p>
<h2>Kde sú slabé miesta</h2>
<ul>
<li><strong>Adherencia.</strong> Kto pravidelne užíva statín, pravdepodobne pravidelne užíva aj takrolimus a chodí na kontroly. Lepší výsledok potom nemusí byť zásluhou cholesterolu. Autori to označujú za závažné obmedzenie.</li>
<li><strong>Výber prežívajúcich.</strong> Kto zomrel alebo stratil štep skôr, než mu zmerali LDL-C, v štúdii chýba.</li>
<li><strong>Jedno meranie.</strong> LDL-C sa v čase mení, rovnako ako dávka statínu. Obe sa brali ako nemenné.</li>
<li><strong>Krvný tlak.</strong> Po párovaní zostal v skupine s nižším LDL-C o niečo nižší, 133,8/75,7 oproti 135,7/77,0&nbsp;mm Hg. Aj to mohlo k rozdielu prispieť.</li>
<li><strong>Chýbajúce údaje.</strong> Typ darcu, dĺžka dialýzy, proteinúria a vývoj funkcie štepu neboli k dispozícii.</li>
<li><strong>Skoršie meranie.</strong> Keď sa použil LDL-C zo 6. až 12. mesiaca, súvislosť stratila štatistickú významnosť (aHR 0,88; 95&nbsp;% IS 0,77 až 1,02). Vzorka bola menšia, bodový odhad podobný.</li>
</ul>
<p>Pri čítaní práce sme narazili na dve nepresnosti. Autori píšu, že statín dostala „menej než polovica“ príjemcov, uvádzajú však 51,4&nbsp;%, teda o niečo viac než polovicu. A hoci výsledok opisujú ako päťročný výskyt, tie isté percentá inde vzťahujú na celé sledovanie s priemerom 5,6&nbsp;roka. Podiely preto čítame ako výskyt počas sledovania, nie ako presný päťročný odhad rizika.</p>
<h2>Ako výsledok zapadá medzi iné kohorty</h2>
<p>Analýza 58&nbsp;264 amerických príjemcov s poistením Medicare zistila pri užívaní statínu iba o 5&nbsp;% nižšiu mortalitu (aHR 0,95; 95&nbsp;% IS 0,90 až 0,99). Medzi pacientmi liečenými takrolimom rozdiel nebol štatisticky významný (0,97; 95&nbsp;% IS 0,92 až 1,03), výraznejší bol pri inhibítoroch mTOR (0,73; 95&nbsp;% IS 0,57 až 0,92) [10]. Zeleke a spolupracovníci túto prácu citujú s tým, že prínos sa ukázal iba pri takrolime. Abstrakt pôvodnej publikácie hovorí opak.</p>
<p>Kórejská kohorta 714&nbsp;pacientov zaznamenala pri včasnom statíne nižšiu mortalitu a menej strát štepu, no nie menej závažných kardiovaskulárnych príhod [11]. Observačné práce sa teda zhodujú v smere, nie však v tom, ktorý výsledok sa mení. Presne to možno čakať, ak sa v nich mieša účinok liečby s rozdielmi medzi pacientmi.</p>
<p>Pri inhibítoroch PCSK9 je dôkazov po transplantácii zatiaľ málo. V štúdii so 197&nbsp;príjemcami s vysokým kardiovaskulárnym rizikom znížil evolokumab cholesterol, počet kardiovaskulárnych príhod sa však počas 24&nbsp;mesiacov medzi skupinami významne nelíšil [12]. Na posúdenie klinického účinku bola priveľmi malá.</p>
<h2>Čo z toho pre ambulanciu</h2>
<p>Najpresvedčivejšie číslo celej práce nie je pomer rizík. Je ním skutočnosť, že takmer polovica príjemcov statín počas prvého roka nedostala a pri dvoch z piatich liečených chýbal v druhom roku záznam o LDL-C. Sú to americké údaje a pre Slovensko porovnateľný prehľad nepoznáme. Otázku si však môže položiť každé transplantačné centrum aj ambulancia. Nasledujúce body sú našou interpretáciou, opretou o uvedené zdroje:</p>
<ol>
<li><strong>Skontrolovať, či pacient statín má.</strong> Odporúčanie KDIGO je síce slabé (2B), opiera sa však o jedinú veľkú randomizovanú štúdiu v tejto populácii.</li>
<li><strong>Zmerať LDL-C po ustálení imunosupresie.</strong> KDIGO to rutinne nevyžaduje. Jedno meranie však odhalí nezačatú, nedostatočnú alebo neužívanú liečbu.</li>
<li><strong>Pri hodnote nad 2,6&nbsp;mmol/l hľadať príčinu.</strong> Do úvahy prichádza adherencia, dávka, interakcia, diabetes, proteinúria, hypotyreóza, kortikosteroidy, cyklosporín alebo inhibítor mTOR.</li>
<li><strong>Nízky LDL-C nepovažovať za dôvod na zníženie dávky.</strong> Štúdia nezistila pri hodnotách do 1,8&nbsp;mmol/l viac príhod ani viac nežiaducich účinkov. Pri pacientovi po infarkte myokardu platia ciele sekundárnej prevencie, ktoré táto práca nespochybňuje.</li>
<li><strong>Nezostať pri cholesterole.</strong> Aj v skupine s priaznivým LDL-C prekonal príhodu každý štvrtý pacient. Krvný tlak, diabetes, fajčenie, hmotnosť a voľba imunosupresie si zaslúžia rovnakú pozornosť.</li>
</ol>
<h3>Dve hypotetické situácie</h3>
<p><strong>Pacient bez statínu.</strong> Päťdesiatdvaročný muž je rok po transplantácii, má potransplantačný diabetes, kreatinín stabilný a LDL-C 3,6&nbsp;mmol/l. Statín mu pred výkonom vysadili a nikto ho nevrátil. Tu netreba riešiť, či má byť cieľom 2,6 alebo 1,8&nbsp;mmol/l. Rozhodujúci krok je liečbu začať v dávke, ktorú pripúšťa jeho imunosupresia, a o niekoľko týždňov overiť účinok aj znášanlivosť.</p>
<p><strong>Pacientka po infarkte.</strong> Šesťdesiatosemročná žena užíva atorvastatín 20&nbsp;mg a takrolimus, LDL-C má 2,3&nbsp;mmol/l a pred dvoma rokmi prekonala infarkt myokardu. Podľa skúmanej práce by patrila do priaznivejšej skupiny. Ľudia s prekonanou príhodou sa však do primárnej analýzy nedostali, takže štúdia na jej otázku neodpovedá. O zosilnení liečby, napríklad ezetimibom, má rozhodnúť dohoda s kardiológom podľa zásad sekundárnej prevencie.</p>
<p>Obe situácie sú vymyslené. Ukazujú, že tá istá hodnota LDL-C má pri rôznych pacientoch rôzny význam.</p>
<h3>Interakcie s imunosupresiou</h3>
<p>Dávku statínu po transplantácii určuje aj kalcineurínový inhibítor. Cyklosporín zvyšuje expozíciu rozuvastatínu približne 7-násobne a súbežné podávanie je podľa slovenského súhrnu charakteristických vlastností lieku kontraindikované [13]. Expozíciu atorvastatínu zvyšuje 8,7-násobne; ak je kombinácia nevyhnutná, denná dávka atorvastatínu nemá prekročiť 10&nbsp;mg [14]. Tabuľka KDIGO s dávkou 20&nbsp;mg preto pri cyklosporíne neplatí automaticky. Pri takrolime sme v týchto dvoch dokumentoch rovnaké obmedzenie nenašli, opatrnosť si však vyžadujú ďalšie lieky, ktoré príjemca štepu často dostáva: azolové antimykotiká a niektoré makrolidy.</p>
<p>Závažné nežiaduce účinky boli v štúdii zriedkavé. Myopatiu malo 0,9 až 1,4&nbsp;%, poškodenie pečene 3,0 až 4,4&nbsp;% a rabdomyolýzu 0,5 až 1,5&nbsp;% pacientov, bez rozdielu podľa LDL-C či intenzity liečby [1]. Údaje pochádzajú z diagnostických kódov, takže presnú frekvenciu z nich odvodiť nemožno.</p>
<h2>Čo by otázku rozhodlo</h2>
<p>Potrebná by bola randomizovaná štúdia, ktorá by príjemcov pridelila k rôznym cieľovým hodnotám. Investigátori ALERT podľa citovanej práce odhadli, že na preukázanie rozdielu v srdcových úmrtiach a nefatálnych infarktoch by bolo treba približne 6&nbsp;800&nbsp;pacientov [1]. V registri ClinicalTrials.gov sme 26. 12. 2026 štúdiu porovnávajúcu ciele LDL-C po transplantácii obličky nenašli. Dovtedy zostáva rozhodovanie na úrovni úsudku.</p>
<h2>Záver</h2>
<p>LDL-C do 2,6&nbsp;mmol/l sa po transplantácii obličky spájal s nižším výskytom infarktu a srdcového zlyhávania. Či za to môže samotný cholesterol, štúdia rozhodnúť nevie. Pre prax z nej vyplýva skromnejší, ale použiteľný odkaz: overiť, že statín pacient dostal a užíva, aspoň raz skontrolovať výsledok a zvyšnú pozornosť venovať rizikám, ktoré statín neovplyvní.</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><em>Meron Zeleke, Nilang Patel, Dhiren Kumar, Pawan Sinhmar, Sindhura Bobba, Amber B Paulus, Scott Silvey, Sriram Sriperumbuduri, Gaurav Gupta. LDL Cholesterol Thresholds and Cardiovascular Outcomes After Kidney Transplantation: A Propensity-Matched Cohort Study. Clinical transplantation. 2026;40(12):e70787. <a href="https://doi.org/10.1111/ctr.70787" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1111/ctr.70787</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/43159217/" target="_blank" rel="noopener noreferrer">PubMed 43159217</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13850831/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Hallvard Holdaas, Bengt Fellström, Alan G Jardine, Ingar Holme, Gudrun Nyberg, Per Fauchald, Carola Grönhagen-Riska, Søren Madsen, Hans-Hellmut Neumayer, Edward Cole, Bart Maes, Patrice Ambühl, Anders G Olsson, Anders Hartmann, Dag O Solbu, Terje R Pedersen, Assessment of LEscol in Renal Transplantation (ALERT) Study Investigators. Effect of fluvastatin on cardiac outcomes in renal transplant recipients: a multicentre, randomised, placebo-controlled trial. Lancet (London, England). 2003;361(9374):2024-31. <a href="https://doi.org/10.1016/S0140-6736(03)13638-0" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/S0140-6736(03)13638-0</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/12814712/" target="_blank" rel="noopener noreferrer">PubMed 12814712</a>.</em></li>
<li><em>H Holdaas, B Fellström, E Cole, G Nyberg, A G Olsson, T R Pedersen, S Madsen, C Grönhagen-Riska, H-H Neumayer, B Maes, P Ambühl, A Hartmann, B Staffler, A G Jardine, Assessment of LEscol in Renal Transplantation (ALERT) Study Investigators. Long-term cardiac outcomes in renal transplant recipients receiving fluvastatin: the ALERT extension study. American journal of transplantation. 2005;5(12):2929-36. <a href="https://doi.org/10.1111/j.1600-6143.2005.01105.x" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1111/j.1600-6143.2005.01105.x</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/16303007/" target="_blank" rel="noopener noreferrer">PubMed 16303007</a>.</em></li>
<li><em>Suetonia C Palmer, Sankar D Navaneethan, Jonathan C Craig, Vlado Perkovic, David W Johnson, Sagar U Nigwekar, Jorgen Hegbrant, Giovanni Fm Strippoli. HMG CoA reductase inhibitors (statins) for kidney transplant recipients. The Cochrane database of systematic reviews. 2014;2014(1):CD005019. <a href="https://doi.org/10.1002/14651858.CD005019.pub4" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1002/14651858.CD005019.pub4</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/24470059/" target="_blank" rel="noopener noreferrer">PubMed 24470059</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8860132/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Ioannis Bellos, Pagona Lagiou, Vassiliki Benetou, Smaragdi Marinaki. Efficacy and safety of statin therapy in kidney transplant recipients: a systematic review and meta-analysis. Lipids in health and disease. 2024;23(1):293. <a href="https://doi.org/10.1186/s12944-024-02276-w" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1186/s12944-024-02276-w</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/39261803/" target="_blank" rel="noopener noreferrer">PubMed 39261803</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11389595/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Kidney Disease: Improving Global Outcomes (KDIGO) Lipid Work Group. KDIGO Clinical Practice Guideline for Lipid Management in Chronic Kidney Disease. Kidney International Supplements. 2013;3(3):259-305. <a target="_blank" rel="noopener noreferrer" href="https://kdigo.org/wp-content/uploads/2017/02/KDIGO-2013-Lipids-Guideline-English.pdf">plný text na stránke KDIGO</a>. Súhrn odporúčania: <a target="_blank" rel="noopener noreferrer" href="https://pubmed.ncbi.nlm.nih.gov/24323134/">PubMed 24323134</a>.</em></li>
<li><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group. KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney international. 2024;105(4S):S117-S314. <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.kint.2023.10.018</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed 38490803</a>.</em></li>
<li><em>Cholesterol Treatment Trialists' (CTT) Collaboration, William Herrington, Jonathan Emberson, Borislava Mihaylova, Lisa Blackwell, Christina Reith, Marit Solbu, Patrick Mark, Bengt Fellström, Alan Jardine, Christoph Wanner, Hallvard Holdaas, Jordan Fulcher, Richard Haynes, Martin Landray, Anthony Keech, John Simes, Rory Collins, Colin Baigent. Impact of renal function on the effects of LDL cholesterol lowering with statin-based regimens: a meta-analysis of individual participant data from 28 randomised trials. The lancet. Diabetes &amp; endocrinology. 2016;4(10):829-39. <a href="https://doi.org/10.1016/S2213-8587(16)30156-5" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/S2213-8587(16)30156-5</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/27477773/" target="_blank" rel="noopener noreferrer">PubMed 27477773</a>.</em></li>
<li><em>Tyler J VanderWeele, Peng Ding. Sensitivity Analysis in Observational Research: Introducing the E-Value. Annals of internal medicine. 2017;167(4):268-274. <a href="https://doi.org/10.7326/M16-2607" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.7326/M16-2607</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/28693043/" target="_blank" rel="noopener noreferrer">PubMed 28693043</a>.</em></li>
<li><em>Sunjae Bae, JiYoon B Ahn, Corey Joseph, Ryan Whisler, Mark A Schnitzler, Krista L Lentine, Bernard S Kadosh, Dorry L Segev, Mara A McAdams-DeMarco. Statins in Kidney Transplant Recipients: Usage, All-Cause Mortality, and Interactions with Maintenance Immunosuppressive Agents. Journal of the American Society of Nephrology. 2023;34(6):1069-1077. <a href="https://doi.org/10.1681/ASN.0000000000000112" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1681/ASN.0000000000000112</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/36890643/" target="_blank" rel="noopener noreferrer">PubMed 36890643</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10278772/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Seung Hyuk Yim, Hyun Jeong Kim, Han Ro, Jung-Hwa Ryu, Myung-Gyu Kim, Jae Berm Park, Chan-Duck Kim, Seungyeup Han, Sik Lee, Jaesok Yang, Kyu Ha Huh, Myoung Soo Kim, Juhan Lee. Benefits of statin therapy within a year after kidney transplantation. Scientific reports. 2024;14(1):2002. <a href="https://doi.org/10.1038/s41598-024-52513-6" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1038/s41598-024-52513-6</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/38263253/" target="_blank" rel="noopener noreferrer">PubMed 38263253</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10805738/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Torki Alotaibi, Ayman Maher Nagib, Ahmed Denewar, Hasaneen Aboateya, Medhat A Halim, Tarek Mahmoud, Mohamad Abdelmonem, Zakaria El-Sayed, Mohamed Mostafa, Mohamed Emam, Abdulaziz Alotaibi, Prasad Nair, Osama Gheith. Inhibition of Proprotein Convertase Subtilisin/Kexin-9 After Kidney Transplant: Single-Center Experience Among Patients With High Cardiovascular Risk. Experimental and clinical transplantation. 2024;22(Suppl 1):315-322. <a href="https://doi.org/10.6002/ect.MESOT2023.P111" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.6002/ect.MESOT2023.P111</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/38385418/" target="_blank" rel="noopener noreferrer">PubMed 38385418</a>.</em></li>
<li><em>Štátny ústav pre kontrolu liečiv. Rosuvastatin Mylan, súhrn charakteristických vlastností lieku, časti 4.3 a 4.5. <a target="_blank" rel="noopener noreferrer" href="https://www.sukl.sk/buxus/docs/download/SPC00607498.docx">dokument na stránke ŠÚKL</a>.</em></li>
<li><em>European Medicines Agency. Lipitor (atorvastatín), referral podľa článku 30, príloha III, časti 4.4 a 4.5. <a target="_blank" rel="noopener noreferrer" href="https://www.ema.europa.eu/en/documents/referral/lipitor-article-30-referral-annex-iii_en.pdf">dokument na stránke EMA</a>.</em></li>
<li><em>Simone Finocchiaro, Maria Sara Mauro, Costanza Bordonaro, Kamil Bujak, Chiara Cosentino, Luigi Cutore, Giacinto Di Leo, Francesco Nasisi, Pietro Redigolo, Davide Capodanno. Comparison of the 2025 ESC/EAS and 2026 ACC/AHA Guidelines for Dyslipidemia Management. European journal of preventive cardiology. 2026. <a href="https://doi.org/10.1093/eurjpc/zwag413" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1093/eurjpc/zwag413</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/42579320/" target="_blank" rel="noopener noreferrer">PubMed 42579320</a>.</em></li>
</ol>
<p><em>Východiskový sekundárny zdroj: ReachMD. LDL-C ≤100 mg/dL Linked to Fewer Events After Kidney Transplant. 14. 12. 2026. <a href="https://reachmd.com/news/ldl-c-100-mgdl-linked-to-fewer-events-after-kidney-transplant/2489327/" target="_blank" rel="noopener noreferrer">správa ReachMD</a>. Údaje o štúdii sme overili v plnom texte pôvodnej práce.</em></p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=dyslipidemia-ckd-acc-aha-2026-nefrologicka-prax">Dyslipidémia pri chronickej chorobe obličiek: čo z odporúčaní ACC/AHA 2026 mení nefrologickú prax</a></li>
<li><a href="article.php?slug=statiny-ckd-dialyza-gradient-prinosu-dokazy">Prečo prínos statínov klesá s pokročilosťou CKD: SHARP, 4D a AURORA</a></li>
<li><a href="article.php?slug=priciny-umrtia-po-transplantacii-obliciek-francuzska-kohorta">Príčiny úmrtia po transplantácii obličky: francúzska multicentrická kohorta</a></li>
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
    'log_prefix' => 'add_ldl-cholesterol-statiny-po-transplantacii-oblicky-trinetx_article',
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
