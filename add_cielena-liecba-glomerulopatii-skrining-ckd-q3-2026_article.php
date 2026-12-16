<?php
/**
 * add_cielena-liecba-glomerulopatii-skrining-ckd-q3-2026_article.php
 * Odborný článok: Cielená liečba glomerulopatií a skríning chronickej choroby obličiek: klinická analýza regulačných a odborných míľnikov 3. štvrťroka 2026
 */

// Ochrana prístupu pre administrátora alebo CLI
if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

// ── Dáta článku ───────────────────────────────────────────────────────────────

$articles = [];

$articles[] = [
    'title'        => 'Cielená liečba glomerulopatií a skríning chronickej choroby obličiek: klinická analýza regulačných a odborných míľnikov 3. štvrťroka 2026',
    'slug'         => 'cielena-liecba-glomerulopatii-skrining-ckd-q3-2026',
    'author'       => 'MUDr. Ľubomír Polaščín',
    'published_at' => '2026-10-18 21:20:04',
    'is_top'       => 0,
    'excerpt'      => 'Pri atacicepte a iptakopane sa hodnotila proteinúria, pri finerenóne albuminúria a pri obinutuzumabe úplná remisia. Prehľad vysvetľuje rozdiely medzi výsledkami skúšaní a uvádza, kedy podľa európskych odporúčaní zopakovať vyšetrenie funkcie obličiek a albuminúrie.',
    'content'      => <<<'HTML'
<h2>Čo sa v treťom štvrťroku 2026 zmenilo</h2>
<p>Pri hodnotení liečby glomerulových chorôb záleží na tom, čo sa v moči meralo, kedy sa odobrala vzorka a s čím sa výsledok porovnával. V štúdiách ORIGIN 3 a APPEAR-C3G autori hodnotili pomer celkových bielkovín ku kreatinínu v moči (UPCR), v štúdii FINE-ONE pomer albumínu ku kreatinínu v moči (UACR). V štúdii MAJESTY musel pacient na dosiahnutie úplnej remisie okrem nízkej proteinúrie spĺňať aj podmienku zachovanej funkcie obličiek a ďalšie kritériá. Percentuálne výsledky týchto skúšaní preto nemožno použiť na zostavenie poradia účinnosti liekov.<sup>2,3,5,8</sup></p>
<p>V treťom štvrťroku 2026 americký Úrad pre kontrolu potravín a liečiv (FDA) zrýchleným postupom schválil atacicept pri primárnej nefropatii s depozitmi imunoglobulínu A (IgA) a rozšíril indikácie finerenónu o chronickú chorobu obličiek pri diabete 1. typu. Pri obinutuzumabe išlo v tom čase o prioritné posúdenie žiadosti. Iptakopan pri C3 glomerulopatii schválil FDA už v marci 2025. Americké regulačné rozhodnutia samy osebe neurčujú indikácie ani podmienky úhrady liekov na Slovensku.<sup>1,4,6,7</sup></p>
<figure class="article-figure">
  <img src="img/cielena-liecba-glomerulopatii-skrining-ckd-q3-2026.png" alt="Ilustrácia glomerulovej filtračnej bariéry a molekúl liekov" width="1600" height="1000" loading="lazy">
  <figcaption><strong>Obrázok 1.</strong> Schematické znázornenie cielenej liečby glomerulopatií. Pri hodnotení odpovede na liečbu sa popri proteinúrii sleduje aj funkcia obličiek.</figcaption>
</figure>
<h2>1. Atacicept pri primárnej IgA nefropatii</h2>
<p>Atacicept (Trutakna) je fúzny proteín, ktorý viaže dva faktory dôležité pre prežívanie a diferenciáciu B-lymfocytov. Sú nimi faktor aktivujúci B-lymfocyty (BAFF) a ligand indukujúci proliferáciu (APRIL). Blokáda ich účinku znižuje tvorbu imunoglobulínu A1 s nedostatkom galaktózy. Pri hodnotení odpovede na liečbu však treba rozlišovať medzi zmenou koncentrácie imunoglobulínov v sére, poklesom proteinúrie a priebehom glomerulovej filtrácie.<sup>1,2</sup></p>
<h3>Koho zaradili do štúdie ORIGIN 3</h3>
<p>V dvojito zaslepenej randomizovanej štúdii tretej fázy ORIGIN 3 (NCT04716231) mali dospelí s biopticky potvrdenou IgA nefropatiou odhadovanú glomerulovú filtráciu (eGFR) aspoň 30 ml/min/1,73 m². Vstupné kritérium proteinúrie sa dalo splniť dvoma spôsobmi. V 24-hodinovom zbere moču muselo byť vylučovanie bielkovín aspoň 1,0 g za deň alebo UPCR aspoň 1,0 g/g. Pacienti užívali inhibítor renínovo-angiotenzínového systému v stabilnej, najvyššej tolerovanej dávke.<sup>1,2</sup></p>
<p>Vylučovanie bielkovín za deň a pomer bielkovín ku kreatinínu sú dva odlišné údaje, aj keď mali v tomto protokole číselne rovnakú vstupnú hranicu. U človeka s nízkym denným vylučovaním kreatinínu môže pomer prekročiť stanovenú hranicu aj vtedy, keď je denná strata bielkovín menšia ako jeden gram.</p>
<h3>Výsledok po 36 týždňoch</h3>
<p>Do vopred plánovanej priebežnej analýzy zahrnuli Lafayette a spolupracovníci 203 pacientov. Atacicept v dávke 150 mg podkožne raz týždenne dostávalo 106 pacientov a placebo 97. UPCR v 24-hodinovom zbere moču klesol oproti východiskovej hodnote pri atacicepte o 45,7 % a pri placebe o 6,8 %. <strong>Relatívne zníženie UPCR oproti placebu predstavovalo 41,8 %</strong> (95 % interval spoľahlivosti 28,9 až 52,3 %, <em>p</em> &lt; 0,001).<sup>1,2</sup></p>
<p>Abstrakt publikácie vyjadruje odhad 41,8 v percentuálnych bodoch. Spôsob výpočtu vysvetľuje tabuľka 1 v dokumentácii FDA. Po liečbe zostalo v skupine s ataciceptom 54,3 % a v skupine s placebom 93,2 % východiskovej hodnoty. Po vydelení 0,543 hodnotou 0,932 dostaneme približne 0,583. Tomu zodpovedá po zaokrúhlení relatívne zníženie o 42 %, ako uvádza FDA. Jednoduchým odčítaním oboch poklesov by sme dostali iný údaj, 38,9 percentuálneho bodu.<sup>1,2</sup></p>
<p>Nežiaduce udalosti zaznamenali u 59,3 % pacientov pri atacicepte a u 50,0 % pri placebe. Väčšinou boli mierne až stredne závažné. Pred začatím liečby treba posúdiť prítomnosť aktívnej infekcie. Podľa americkej dokumentácie sa živé vakcíny neodporúčajú počas 30 dní pred začatím liečby ani v jej priebehu.<sup>1,2</sup></p>
<h3>Čo bolo známe pri schválení a čo pribudlo v septembri</h3>
<p>Dňa 7. júla 2026 FDA zrýchleným postupom schválil atacicept na zníženie proteinúrie u dospelých s primárnou IgA nefropatiou s rizikom progresie. V čase rozhodnutia ešte nebolo preukázané, či liek dlhodobo spomaľuje pokles funkcie obličiek.<sup>1</sup></p>
<p>Dňa 15. septembra 2026 zadávateľ štúdie oznámil výsledky analýzy 428 pacientov. Za 104 týždňov sledovania uviedol priemerný ročný pokles eGFR o 0,6 ml/min/1,73 m² pri atacicepte a o 5,6 ml/min/1,73 m² pri placebe. Rozdiel v ročnej zmene eGFR predstavoval 5,0 ml/min/1,73 m² v prospech ataciceptu (95 % interval spoľahlivosti 3,6 až 6,5). <strong>Zdrojom týchto dvojročných údajov bola v sledovanom štvrťroku tlačová správa zadávateľa.</strong> Recenzovaná priebežná analýza opisovala kratšie sledovanie a menší súbor pacientov.<sup>2,11</sup></p>
<h2>2. Iptakopan pri C3 glomerulopatii</h2>
<p>Pri C3 glomerulopatii vedie porucha regulácie alternatívnej dráhy komplementu k jej nadmernej aktivácii. Iptakopan (Fabhalta) inhibuje faktor B tejto dráhy. V Spojených štátoch je od marca 2025 schválený na zníženie proteinúrie u dospelých s C3 glomerulopatiou.<sup>3,4</sup></p>
<h3>Zaslepená fáza a otvorené pokračovanie štúdie APPEAR-C3G</h3>
<p>Kavanagh a spolupracovníci zaradili do štúdie APPEAR-C3G (NCT04817618) pacientov vo veku 18 až 60 rokov s biopticky potvrdenou C3 glomerulopatiou vo vlastných obličkách. Pri vstupnom vyšetrení museli mať koncentráciu zložky komplementu C3 v sére pod 77 mg/dl, UPCR aspoň 1,0 g/g a eGFR aspoň 30 ml/min/1,73 m². Pri posudzovaní použiteľnosti výsledkov u starších pacientov alebo pri recidíve choroby v transplantovanej obličke treba tieto obmedzenia zohľadniť.<sup>3,4</sup></p>
<p>Pacienti užívali najvyššiu tolerovanú dávku inhibítora renínovo-angiotenzínového systému. Protokol umožňoval aj súbežnú liečbu glukokortikoidom alebo mykofenolátom, prípadne oboma liekmi. V dvojito zaslepenej fáze dostávalo 38 pacientov iptakopan v dávke 200 mg perorálne dvakrát denne a 36 pacientov placebo.<sup>3,4</sup></p>
<p>Po šiestich mesiacoch klesol UPCR v 24-hodinovom zbere moču pri iptakopane o 30,2 %, kým pri placebe stúpol o 7,6 %. <strong>Relatívne zníženie oproti placebu dosiahlo 35,1 %</strong> (95 % interval spoľahlivosti 13,8 až 51,1 %, <em>p</em> = 0,0014). Závažné nežiaduce udalosti zaznamenali u troch pacientov pri iptakopane a u jedného pri placebe.<sup>3</sup></p>
<p>Počas ďalších šiestich mesiacov dostávali iptakopan aj účastníci pôvodne zaradení do skupiny s placebom. U pacientov liečených iptakopanom od začiatku pokles proteinúrie pretrvával aj v 12. mesiaci. Po prechode z placeba na iptakopan bol rozsah poklesu podobný ako v prvej skupine počas úvodného polroka. V druhom polroku už chýbala súbežná kontrolná skupina s placebom. Otvorené pokračovanie preto nemožno interpretovať ako ročné randomizované porovnanie s placebom.<sup>4</sup></p>
<h3>Riziko infekcií pri inhibícii komplementu</h3>
<p>Pri liečbe iptakopanom hrozia závažné infekcie vyvolané opuzdrenými baktériami, najmä pneumokokmi, meningokokmi a <em>Haemophilus influenzae</em> typu b. Podľa americkej dokumentácie treba najmenej dva týždne pred prvou dávkou skontrolovať a podľa potreby doplniť očkovanie proti pneumokokom a meningokokom vrátane séroskupín A, C, W, Y a B. Ak liečba neznesie odklad a očkovanie nie je aktuálne, treba zabezpečiť antibakteriálnu profylaxiu a čo najskôr doplniť očkovanie. Riziko invazívnej infekcie pretrváva aj po očkovaní.<sup>4</sup></p>
<h2>3. Finerenón pri diabete 1. typu a chronickej chorobe obličiek</h2>
<p>Dňa 16. septembra 2026 FDA schválil rozšírenie indikácie finerenónu (Kerendia) na zníženie UACR u dospelých s chronickou chorobou obličiek pri diabete 1. typu. V rozhodnutí sa uvádza, že od zníženia albuminúrie sa očakáva zníženie rizika pretrvávajúceho poklesu eGFR a zlyhania obličiek. Rozsah tohto očakávaného prínosu nemožno priamo odvodiť z percentuálnej zmeny albuminúrie.<sup>5,6</sup></p>
<h3>Ako sa hodnotila albuminúria v štúdii FINE-ONE</h3>
<p>Heerspink a spolupracovníci randomizovali v dvojito zaslepenej štúdii tretej fázy FINE-ONE (NCT05901831) 242 dospelých s diabetom 1. typu. Pri zaradení mali eGFR od 25 do menej ako 90 ml/min/1,73 m² a UACR od 200 do menej ako 5 000 mg/g. Všetci dostávali inzulín a stabilnú dávku inhibítora angiotenzín konvertujúceho enzýmu alebo blokátora receptora angiotenzínu II. Na liečbu finerenónom v dávke 10 alebo 20 mg denne podľa eGFR pridelili 120 pacientov, na placebo 122.<sup>5,6</sup></p>
<p>Pri hodnotení primárneho ukazovateľa autori spriemerovali zmeny logaritmicky transformovaného UACR oproti východiskovej hodnote v treťom a šiestom mesiaci. Za sledované obdobie klesol UACR pri finerenóne o 34 % a pri placebe o 12 %. Pri porovnaní s placebom bol pomer geometrických priemerov UACR po zohľadnení východiskových hodnôt 0,75 (95 % interval spoľahlivosti 0,65 až 0,87, <em>p</em> &lt; 0,001). <strong>Relatívne zníženie oproti placebu o 25 % sa vzťahuje na obe merania spolu.</strong> Pri samostatnom hodnotení jednotlivých návštev uvádza FDA zníženie oproti placebu o 22 % v treťom mesiaci a o 28 % v šiestom mesiaci.<sup>5,6</sup></p>
<p>Po šiestich mesiacoch klesla eGFR oproti východiskovej hodnote pri finerenóne o 5,6 ml/min/1,73 m² a pri placebe o 2,7 ml/min/1,73 m². Po vysadení skúšanej liečby sa hodnoty priblížili k východiskovým. Z krátkodobej zmeny filtrácie počas liečby preto nemožno spoľahlivo odhadnúť rýchlosť jej dlhodobého poklesu.<sup>5</sup></p>
<h3>Kaliémia pri vstupe do štúdie a pri začatí liečby</h3>
<p>Finerenón dostalo 119 zo 120 pacientov pridelených na túto liečbu. Hyperkaliémiu zaznamenali u 12 pacientov pri finerenóne (10,1 %) a u štyroch pri placebe (3,3 %). Dvaja pacienti pre hyperkaliémiu ukončili liečbu finerenónom (1,7 %).<sup>5,6</sup></p>
<p>Do štúdie mohli vstúpiť len pacienti s kaliémiou najviac 4,8 mmol/l. Americká dokumentácia lieku rozlišuje aj pásmo nad 4,8 až do 5,0 mmol/l vrátane. V tomto rozmedzí možno podľa klinického stavu zvážiť začatie liečby s dodatočnou kontrolou kaliémie počas prvých štyroch týždňov. Pri kaliémii nad 5,0 mmol/l sa liečba nezačína. Dokumentácia uvádza kontrolu kaliémie štyri týždne po začatí liečby, štyri týždne po úprave dávky a potom pravidelne.<sup>6</sup></p>
<h2>4. Obinutuzumab a takrolimus pri primárnej membranóznej nefropatii</h2>

<h3>Prioritné posúdenie žiadosti a priebeh štúdie MAJESTY</h3>
<p>Dňa 15. júla 2026 spoločnosť Roche oznámila, že FDA prijal na prioritné posúdenie žiadosť o rozšírenie indikácie obinutuzumabu (Gazyva/Gazyvaro) o primárnu membranóznu nefropatiu u dospelých. Obinutuzumab je humanizovaná monoklonová protilátka typu II proti antigénu CD20 na povrchu B-lymfocytov.<sup>7,8,12</sup></p>

<p>Fervenza a spolupracovníci zaradili do otvorenej multicentrickej štúdie tretej fázy <strong>MAJESTY</strong> (NCT04629248) 142 dospelých s biopticky potvrdenou primárnou membranóznou nefropatiou. Pri plánovanom pomere randomizácie 1 : 1 pridelili <strong>72 pacientov na liečbu obinutuzumabom a 70 na liečbu takrolimom</strong>. Obinutuzumab podávali intravenózne v dávke 1 000 mg na začiatku liečby a v 2., 24. a 26. týždni. Po 52 týždňoch perorálnej liečby takrolimom jeho dávku počas nasledujúcich ôsmich týždňov postupne znižovali až do vysadenia.<sup>8,12</sup></p>

<ul>
  <li><strong>Úplná remisia v 104. týždni.</strong> Pomer bielkovín ku kreatinínu v moči musel byť najviac 0,3 g/g a eGFR musela dosahovať aspoň 85 % východiskovej hodnoty. Do hodnotenia v 104. týždni pacient nesmel prejsť na záchrannú liečbu, splniť kritériá zlyhania liečby ani predčasne ukončiť účasť v štúdii. Normalizácia koncentrácie albumínu v sére sa nevyžadovala.<sup>8,12</sup></li>
  <li><strong>Výsledok primárnej analýzy.</strong> V skupine s obinutuzumabom chýbal u jedného pacienta údaj potrebný na posúdenie remisie. Úplnú remisiu dosiahlo 26 zo 71 pacientov s dostupnými údajmi pri obinutuzumabe a 4 zo 70 pri takrolime. Po viacnásobnej imputácii chýbajúcich údajov boli odhadované podiely <strong>37 % pri obinutuzumabe a 6 % pri takrolime</strong>. Upravený rozdiel predstavoval 31 percentuálnych bodov (95 % interval spoľahlivosti 18 až 44 percentuálnych bodov, <em>p</em> &lt; 0,001).<sup>8</sup></li>
  <li><strong>Sekundárne ukazovatele.</strong> V prospech obinutuzumabu vyznelo aj spoločné hodnotenie úplnej alebo čiastočnej remisie v 104. týždni a hodnotenie úplnej remisie v 76. týždni. Pri pretrvávajúcom poklese eGFR aspoň o 30 % sa štatisticky významný rozdiel nepreukázal. Vzhľadom na vopred určené poradie testovania už autori formálne netestovali významnosť rozdielov v trvaní úplnej remisie ani v zmene skóre únavy.<sup>8</sup></li>
  <li><strong>Bezpečnosť.</strong> Nežiaduce udalosti tretieho alebo vyššieho stupňa zaznamenali u 16 pacientov (22 %) pri obinutuzumabe a u 13 (19 %) pri takrolime. Závažné nežiaduce udalosti hlásili u 12 (17 %) a 10 pacientov (14 %). Na 100 pacientorokov pripadalo pri obinutuzumabe 61 infekcií, z toho 3 závažné, a pri takrolime 57 infekcií, z toho 4 závažné. Pri obinutuzumabe autori uvádzajú reakcie súvisiace s infúziou, infekcie dýchacích ciest a neutropéniu.<sup>8</sup></li>
</ul>
<h3>Prehľad výsledkov štyroch klinických skúšaní</h3>
<div class="table-responsive">
  <table class="article-table">
    <thead>
      <tr>
        <th scope="col">Liek</th>
        <th scope="col">Cieľ a podávanie v štúdii</th>
        <th scope="col">Štúdia a počet pacientov</th>
        <th scope="col">Primárny výsledok</th>
        <th scope="col">Bezpečnosť</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>Atacicept<sup>1,2</sup></td>
        <td>BAFF a APRIL, 150 mg podkožne raz týždenne</td>
        <td>ORIGIN 3, priebežná analýza 203 pacientov</td>
        <td>V 36. týždni relatívne zníženie UPCR oproti placebu o 41,8 %</td>
        <td>Živé vakcíny sa neodporúčajú 30 dní pred liečbou ani počas nej.</td>
      </tr>
      <tr>
        <td>Iptakopan<sup>3,4</sup></td>
        <td>Faktor B komplementu, 200 mg perorálne dvakrát denne</td>
        <td>APPEAR-C3G, 74 pacientov</td>
        <td>V 6. mesiaci relatívne zníženie UPCR oproti placebu o 35,1 %</td>
        <td>Riziko invazívnej meningokokovej infekcie aj po očkovaní.</td>
      </tr>
      <tr>
        <td>Finerenón<sup>5,6</sup></td>
        <td>Mineralokortikoidový receptor, 10 alebo 20 mg perorálne denne</td>
        <td>FINE-ONE, 242 pacientov</td>
        <td>Relatívne zníženie UACR oproti placebu o 25 % pri spoločnom hodnotení 3. a 6. mesiaca</td>
        <td>Hyperkaliémia u 10,1 % pri finerenóne a u 3,3 % pri placebe. Pre hyperkaliémiu ukončilo liečbu 1,7 % pacientov užívajúcich finerenón.</td>
      </tr>
      <tr>
        <td>Obinutuzumab<sup>8,12</sup></td>
        <td>CD20, 1 000 mg intravenózne na začiatku a v 2., 24. a 26. týždni</td>
        <td>MAJESTY, 142 pacientov (obinutuzumab 72, takrolimus 70)</td>
        <td>Úplná remisia v 104. týždni pri obinutuzumabe u 37 % a pri takrolime u 6 % po imputácii</td>
        <td>Reakcie súvisiace s infúziou, infekcie dýchacích ciest a neutropénia.</td>
      </tr>
    </tbody>
  </table>
</div>
<h2>5. Vyhľadávanie chronickej choroby obličiek pri srdcovocievnych ochoreniach</h2>
<p>Európska kardiologická spoločnosť (ESC) v spolupráci s Európskou renálnou asociáciou (ERA) uverejnila v auguste 2026 odporúčania pre pacientov so srdcovocievnymi ochoreniami a chronickou chorobou obličiek. U pacientov so srdcovocievnym ochorením odporúča pri skríningu chronickej choroby obličiek vyšetriť <strong>eGFR aj albuminúriu</strong> (trieda odporúčania I, úroveň dôkazov C). Na stanovenie albuminúrie sa uprednostňuje UACR v jednorazovej vzorke moču.<sup>9,10</sup></p>
<p>Pri zachovanej eGFR môže byť zvýšená albuminúria prvým prejavom poškodenia obličiek. Samotné stanovenie kreatinínu v sére by ho vtedy nezachytilo. Naopak, aj pri nízkej albuminúrii môže byť filtrácia znížená natoľko, že treba prehodnotiť dávku lieku vylučovaného obličkami. Ani jeden z týchto nálezov sám osebe neurčuje, ktoré lieky má pacient dostať.<sup>9</sup></p>
<h3>Kedy vyšetrenia zopakovať</h3>
<p>Pri novom, neočakávanom poklese eGFR alebo vzostupe albuminúrie odporúčajú autori zopakovať obe vyšetrenia v priebehu dní až týždňov, aby sa včas rozpoznalo prípadné akútne poškodenie obličiek. Na potvrdenie chronického trvania nálezu odporúčajú dve merania eGFR a UACR v časovom odstupe najmenej troch mesiacov. Pri podozrení na akútne poškodenie obličiek by bolo chybou čakať s kontrolou tri mesiace.<sup>9,10</sup></p>
<ul>
  <li><strong>eGFR aspoň raz ročne</strong> treba skontrolovať pri diabete alebo pri vysokom riziku zhoršenia funkcie obličiek, napríklad pri zvýšenej albuminúrii alebo už zníženej eGFR.<sup>9</sup></li>
  <li><strong>Albuminúriu aspoň raz ročne</strong> treba kontrolovať pri diabete, hypertenzii, zníženej eGFR, pozitívnom náleze krvi v moči pri vyšetrení testovacím prúžkom alebo vtedy, keď by zistenie albuminúrie či jej nárast zmenili liečbu.<sup>9</sup></li>
</ul>
<h2>Ako čítať výsledky pri rozhodovaní o liečbe</h2>
<p>Pri kontrole pacienta s IgA nefropatiou alebo C3 glomerulopatiou možno porovnať aktuálny UPCR s hodnotou pred liečbou. V štúdii FINE-ONE bol primárnym ukazovateľom pokles albuminúrie. Ak máme v dokumentácii pred liečbou len UPCR a po liečbe len UACR, z týchto dvoch hodnôt sa percentuálny pokles použitý v štúdii vypočítať nedá.<sup>1 až 6</sup></p>
<p>V štúdii MAJESTY dosiahli pacienti pri obinutuzumabe úplnú remisiu v 104. týždni častejšie ako pri takrolime. Rozdiel vo výskyte pretrvávajúceho poklesu eGFR aspoň o 30 % nebol štatisticky významný. Aj u pacienta s výrazným ústupom proteinúrie má preto pri ďalších kontrolách význam sledovať, ako sa mení glomerulová filtrácia.<sup>8,9</sup></p>
<h2>Literatúra</h2>
<ol class="references-list">
  <li>U.S. Food and Drug Administration. Trutakna (atacicept-vymj). <a href="https://www.accessdata.fda.gov/drugsatfda_docs/appletter/2026/761486Orig1s000ltr.pdf" target="_blank" rel="noopener noreferrer">Rozhodnutie zo 7. 7. 2026</a> · <a href="https://www.accessdata.fda.gov/drugsatfda_docs/label/2026/761486Orig1s000lbl.pdf" target="_blank" rel="noopener noreferrer">Dokumentácia lieku, časť 14 a tabuľka 1</a> · <a href="https://clinicaltrials.gov/study/NCT04716231" target="_blank" rel="noopener noreferrer">Register štúdie ORIGIN 3</a></li>
  <li>Richard Lafayette, Sean J Barbour, Robert M Brenner, Kirk N Campbell, Tom Doan, Necmi Eren, Jürgen Floege, Vivekanand Jha, Beom Seok Kim, Adrian Liew, Bart Maes, Atanu Pal, Roberto Pecoits-Filho, Richard K S Phoon, Dana V Rizk, Hitoshi Suzuki, Vladimir Tesař, Hernán Trimarchi, Xuelian Wei, Hong Zhang, Jonathan Barratt, ORIGIN Phase 3 Trial Investigators. A Phase 3 Trial of Atacicept in Patients with IgA Nephropathy. <em>New England Journal of Medicine</em>. 2026;394(7):647-657. <a href="https://doi.org/10.1056/NEJMoa2510198" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2510198</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41196369/" target="_blank" rel="noopener noreferrer">PubMed 41196369</a> · <a href="https://www.nejm.org/doi/full/10.1056/NEJMoa2510198" target="_blank" rel="noopener noreferrer">Vydavateľ</a></li>
  <li>David Kavanagh, Andrew S Bomback, Marina Vivarelli, Carla M Nester, Giuseppe Remuzzi, Ming-Hui Zhao, Edwin K S Wong, Yaqin Wang, Induja Krishnan, Imelda Schuhmann, Angelo J Trapani, Nicholas J A Webb, Matthias Meier, Rubeen K Israni, Richard J H Smith, APPEAR-C3G investigators. Oral iptacopan therapy in patients with C3 glomerulopathy: a randomised, double-blind, parallel group, multicentre, placebo-controlled, phase 3 study. <em>The Lancet</em>. 2025;406(10512):1587-1598. <a href="https://doi.org/10.1016/S0140-6736(25)01148-1" target="_blank" rel="noopener noreferrer">DOI 10.1016/S0140-6736(25)01148-1</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41016405/" target="_blank" rel="noopener noreferrer">PubMed 41016405</a> · <a href="https://www.sciencedirect.com/science/article/pii/S0140673625011481" target="_blank" rel="noopener noreferrer">Vydavateľ</a></li>
  <li>U.S. Food and Drug Administration. Fabhalta (iptacopan). Marec 2025. <a href="https://www.accessdata.fda.gov/drugsatfda_docs/label/2025/218276s004lbl.pdf" target="_blank" rel="noopener noreferrer">Dokumentácia lieku vrátane výsledkov APPEAR-C3G</a></li>
  <li>Hiddo J L Heerspink, Andreas L Birkenfeld, David Z I Cherney, Helen M Colhoun, Per-Henrik Groop, Linong Ji, Niels Jongs, Chantal Mathieu, Richard E Pratley, Sylvia E Rosas, Peter Rossing, Jay S Skyler, Katherine R Tuttle, Robert Lawatscheck, Meike Brinker, Markus F Scheerer, Julie Russell, Patrick Schloemer, Janet B McGill, FINE-ONE Investigators. Finerenone in Type 1 Diabetes and Chronic Kidney Disease. <em>New England Journal of Medicine</em>. 2026;394(10):947-957. <a href="https://doi.org/10.1056/NEJMoa2512854" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2512854</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41780000/" target="_blank" rel="noopener noreferrer">PubMed 41780000</a> · <a href="https://www.nejm.org/doi/full/10.1056/NEJMoa2512854" target="_blank" rel="noopener noreferrer">Vydavateľ</a></li>
  <li>U.S. Food and Drug Administration. Kerendia (finerenone). NDA 215341/S-011. <a href="https://www.accessdata.fda.gov/drugsatfda_docs/appletter/2026/215341Orig1s011ltr.pdf" target="_blank" rel="noopener noreferrer">Rozhodnutie zo 16. 9. 2026</a> · <a href="https://www.accessdata.fda.gov/drugsatfda_docs/label/2026/215341s011lbl.pdf" target="_blank" rel="noopener noreferrer">Dokumentácia lieku, časti 1, 2, 6 a 14.2</a></li>
  <li>F. Hoffmann-La Roche. <a href="https://www.roche.com/media/releases/med-cor-2026-07-15" target="_blank" rel="noopener noreferrer">FDA grants Priority Review to Roche’s Gazyva/Gazyvaro for adults with primary membranous nephropathy</a>. Tlačová správa, 15. 7. 2026.</li>
  <li>Fernando C Fervenza, Fan Fan Hou, Chuan-Ming Hao, Gianna M Kirsztajn, Loreto Gesualdo, Tomasz Hryszko, Antonio Pisani, Dario Roccatello, Andrew S Bomback, Julie Rae, Farima Barmaki, Eriola Berisha, Thomas Schindler, Theodore A Omachi, Jay P Garg, Ana Malvar, MAJESTY Trial Investigators. Obinutuzumab or Tacrolimus in Primary Membranous Nephropathy. <em>New England Journal of Medicine</em>. 2026;395(10):959-971. <a href="https://doi.org/10.1056/NEJMoa2602678" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2602678</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42246654/" target="_blank" rel="noopener noreferrer">PubMed 42246654</a> · <a href="https://www.nejm.org/doi/full/10.1056/NEJMoa2602678" target="_blank" rel="noopener noreferrer">Vydavateľ</a></li>
  <li>Kevin Damman, Jozine M Ter Maaten, Kaitlin J Mayne, Davide Bolignano, Elizabeth M Brown, Bruno R da Costa, Anna Dagre, Ron T Gansevoort, Cristina Gavina, Andreas Goette, Diana A Gorog, Nina Nikolova Gotcheva, Marta Kaluzna-Oleksy, Dearbhla M Kelly, Oleksii Korzh, Jennifer S Lees, Olivia Manfrini, Pieter Martens, Julio Nunez, Eugenio Stabile, Isabella Sudano, Marieta P Theodorakopoulou, Simon Winther, William G Herrington, ESC Guidelines Advisory Group. 2026 ESC Guidelines for the management of cardiovascular disease and chronic kidney disease, in collaboration with the European Renal Association (ERA). <em>European Heart Journal</em>. 28. 8. 2026, ehag098. <a href="https://doi.org/10.1093/eurheartj/ehag098" target="_blank" rel="noopener noreferrer">DOI 10.1093/eurheartj/ehag098</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42661426/" target="_blank" rel="noopener noreferrer">PubMed 42661426</a> · <a href="https://academic.oup.com/eurheartj/advance-article/doi/10.1093/eurheartj/ehag098/8766283" target="_blank" rel="noopener noreferrer">Vydavateľ</a>. <a href="https://doi.org/10.1093/eurheartj/ehag884" target="_blank" rel="noopener noreferrer">Oficiálna oprava z 26. októbra 2026</a> (DOI 10.1093/eurheartj/ehag884).</li>
  <li>European Society of Cardiology. <a href="https://www.escardio.org/guidelines/clinical-practice-guidelines/all-esc-practice-guidelines/cvd-chronic-kidney-disease/" target="_blank" rel="noopener noreferrer">2026 ESC Clinical Practice Guidelines on Cardiovascular Disease and Chronic Kidney Disease</a>. 2026.</li>
  <li>Vera Therapeutics. <a href="https://ir.veratx.com/news-releases/news-release-details/vera-therapeutics-announces-trutaknatm-atacicept-vymj-stabilized" target="_blank" rel="noopener noreferrer">ORIGIN 3, výsledky záverečnej analýzy účinnosti po dvoch rokoch</a>. Tlačová správa zadávateľa, 15. 9. 2026.</li>
  <li>Genentech. <em>Gazyva (obinutuzumab). U.S. Prescribing Information.</em> 2026. Štúdia MAJESTY, tabuľka 26 a poznámka a. <a href="https://www.accessdata.fda.gov/drugsatfda_docs/label/2026/125486s044lbl.pdf#page=50" target="_blank" rel="noopener">Dokumentácia lieku na stránke FDA</a>.</li>
  <li>Alex Hillenbrand, odborná kontrola Chelsie Derman. <em>10 Nephrology Headlines You Missed in Q3 2026</em>. HCPLive, 6. októbra 2026. <a href="https://www.hcplive.com/view/10-nephrology-headlines-you-missed-in-q3-2026" target="_blank" rel="noopener">Spravodajský prehľad, ktorý bol podnetom na článok</a>.</li>
</ol>
HTML,
];

// ── Vkladanie do databázy ──────────────────────────────────────────────────────

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_cielena-liecba-glomerulopatii-skrining-ckd-q3-2026_article',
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
