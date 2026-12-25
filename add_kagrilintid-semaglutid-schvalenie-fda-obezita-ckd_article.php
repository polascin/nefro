<?php
/**
 * add_kagrilintid-semaglutid-schvalenie-fda-obezita-ckd_article.php
 * Odborný článok, idempotentný UPSERT. Individuálne avíza sa neposielajú.
 */

// Ochrana – len admin alebo CLI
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
    'title'        => 'Semaglutid s kagrilintidom na liečbu obezity: čo schválenie FDA znamená pre pacienta s CKD',
    'slug'         => 'kagrilintid-semaglutid-schvalenie-fda-obezita-ckd',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'FDA schválila prvú kombináciu agonistu GLP-1 a analógu amylínu. Hmotnosť klesla o 20,4 %, ochrana obličiek však doložená nie je a skúsenosti pri eGFR pod 30 ml/min/1,73 m² chýbajú.',
    'content'      => <<<'HTML'
<p>Americký Úrad pre kontrolu potravín a liečiv (FDA) schválil 17. decembra 2026 prvú fixnú kombináciu agonistu receptora GLP-1 a analógu amylínu na liečbu obezity. Podkožná injekcia so semaglutidom a kagrilintidom (Glemway, vo vývoji CagriSema) sa podáva raz týždenne spolu s diétou so zníženým obsahom energie a pohybom [1, 2]. V registračnej štúdii REDEFINE 1 klesla hmotnosť za 68&nbsp;týždňov v priemere o 20,4&nbsp;%, pri placebe o 3,0&nbsp;% [3].</p>
<p>Pre nefrológa je podstatnejšie, čo k dispozícii nie je. Samotný semaglutid má pri diabete 2. typu a chronickej chorobe obličiek (CKD) veľkú štúdiu s obličkovými príhodami. Kombinácia ju nemá, jej vplyv na kardiovaskulárne príhody sa ešte skúma a o výsledku štúdie priamo pri CKD zverejnil výrobca iba strohú vetu. Tento text oddeľuje, čo je pri novom lieku doložené, čo sa dá rozumne odvodiť a čo zatiaľ nevieme.</p>
<figure>
<a href="img/kagrilintid-semaglutid-schvalenie-fda-obezita-ckd.webp" rel="noopener noreferrer" target="_blank"><img src="img/kagrilintid-semaglutid-schvalenie-fda-obezita-ckd.webp" alt="Priehľadné injekčné pero s dvomi komorami, tyrkysovou a jantárovou, pred sklenými modelmi dvoch obličiek na tmavom pozadí." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna ku kombinácii dvoch účinných látok v jednej injekcii. Nejde o konkrétny výrobok.</figcaption>
</figure>
<h2>Čo presne FDA schválila</h2>
<p>Liek je určený dospelým s obezitou alebo s nadváhou a aspoň jedným pridruženým ochorením súvisiacim s hmotnosťou. Začína sa dávkou 0,25&nbsp;mg semaglutidu a 0,25&nbsp;mg kagrilintidu raz týždenne a zvyšuje sa najskôr po štyroch týždňoch cez 0,5&nbsp;mg, 1&nbsp;mg a 1,7&nbsp;mg až na 2,4&nbsp;mg z každej zložky. Udržiavacia dávka je 1,7&nbsp;mg alebo 2,4&nbsp;mg z každej látky podľa znášanlivosti a odpovede [1].</p>
<p>Informácia o lieku obsahuje dôležité rozlíšenie. Semaglutid ako zložka má indikáciu na zníženie rizika veľkých kardiovaskulárnych príhod u ľudí s kardiovaskulárnym ochorením a nadváhou alebo obezitou. Pri kombinácii však text výslovne uvádza, že takáto účinnosť stanovená nebola. O spomalení CKD sa v indikácii nehovorí vôbec [1].</p>
<p>V Európskej únii liek dostupný nie je. V zozname nových liekov, ktoré posudzuje Európska agentúra pre lieky (EMA), sa k 9. decembru 2026 kagrilintid nenachádzal [4]. Slovenský lekár sa s ním preto môže stretnúť najmä u pacienta, ktorý si liečbu priniesol zo zahraničia.</p>
<h2>Prečo spájať amylín s GLP-1</h2>
<p>Amylín je peptid, ktorý beta-bunky pankreasu vylučujú spolu s inzulínom. Podieľa sa na regulácii chuti do jedla. Kagrilintid je jeho dlhodobo pôsobiaci analóg, ktorý aktivuje amylínové receptory aj receptor pre kalcitonín, semaglutid pôsobí na receptory GLP-1. V pokusoch na zvieratách znížila kombinácia hmotnosť, tukové tkanivo a príjem potravy viac než každá látka osobitne [1].</p>
<p>Obe zložky majú biologický polčas približne týždeň [1]. To umožňuje podanie raz týždenne, no zároveň znamená, že nežiaduci účinok po vynechaní ďalšej dávky neustúpi zo dňa na deň. Pri vracaní a hypovolémii je to pre obličky podstatná vlastnosť.</p>
<h2>REDEFINE 1: obezita bez diabetu</h2>
<p>Dvojito zaslepená štúdia fázy 3a zaradila 3 417 dospelých s indexom telesnej hmotnosti (BMI) najmenej 30&nbsp;kg/m², alebo najmenej 27&nbsp;kg/m² pri aspoň jednej komplikácii obezity. Diabetes bol vylučovacím kritériom. Kombináciu dostalo 2 108 účastníkov, samotný semaglutid 2,4&nbsp;mg 302, samotný kagrilintid 2,4&nbsp;mg 302 a placebo 705. Všetci mali aj podporu zmeny životného štýlu [3].</p>
<p>Podľa publikácie bol rozdiel oproti placebu 17,3 percentuálneho bodu (95&nbsp;% interval spoľahlivosti [IS] 16,6 až 18,1) [3]. V informácii FDA je mierne odlišný údaj, 17,7 percentuálneho bodu (95&nbsp;% IS 17,0 až 18,3), pretože pri placebe uvádza pokles o 2,8&nbsp;%, nie o 3,0&nbsp;% [1]. Rozdiel je klinicky bezvýznamný. Pri citovaní však treba uviesť, z ktorého dokumentu číslo pochádza.</p>
<div class="table-responsive" role="region" aria-label="Pokles hmotnosti po 68&nbsp;týždňoch podľa informácie o lieku FDA" tabindex="0"><table>
<caption>Pokles hmotnosti po 68&nbsp;týždňoch podľa informácie o lieku FDA</caption>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">REDEFINE 1, kombinácia</th><th scope="col">Semaglutid 2,4&nbsp;mg</th><th scope="col">Kagrilintid 2,4&nbsp;mg</th><th scope="col">Placebo</th><th scope="col">REDEFINE 2, kombinácia</th><th scope="col">Placebo</th></tr></thead>
<tbody>
<tr><th scope="row">Počet účastníkov</th><td>2 108</td><td>302</td><td>302</td><td>705</td><td>904</td><td>302</td></tr>
<tr><th scope="row">Priemerný pokles hmotnosti</th><td>20,4&nbsp;%</td><td>14,9&nbsp;%</td><td>11,3&nbsp;%</td><td>2,8&nbsp;%</td><td>13,9&nbsp;%</td><td>3,1&nbsp;%</td></tr>
<tr><th scope="row">Úbytok aspoň 5&nbsp;%</th><td>92,2&nbsp;%</td><td>83,8&nbsp;%</td><td>77,7&nbsp;%</td><td>29,3&nbsp;%</td><td>83,9&nbsp;%</td><td>29,0&nbsp;%</td></tr>
<tr><th scope="row">Úbytok aspoň 20&nbsp;%</th><td>53,5&nbsp;%</td><td>26,6&nbsp;%</td><td>14,9&nbsp;%</td><td>1,8&nbsp;%</td><td>23,1&nbsp;%</td><td>0,4&nbsp;%</td></tr>
</tbody></table></div>
<p>Údaje zahŕňajú všetkých randomizovaných bez ohľadu na to, či liečbu dokončili [1]. Číslo „približne 23&nbsp;%“, ktoré sa objavuje v správach, opisuje hypotetický stav, keby všetci zostali na liečbe [2, 5]. Do rozhovoru s pacientom patrí skôr nižší údaj.</p>
<p>Priame porovnanie so semaglutidom vychádza v prospech kombinácie o 5,5 percentuálneho bodu (95&nbsp;% IS 4,3 až 6,7) [1]. Podobný rozdiel, 6,5 bodu (95&nbsp;% IS 4,6 až 8,4), zistila menšia štúdia REDEFINE 5 s 331 účastníkmi v Japonsku a na Taiwane, v ktorej kontrolnú skupinu tvoril priamo semaglutid [6].</p>
<h2>REDEFINE 2: diabetes účinok na hmotnosť zmenšuje</h2>
<p>V druhej registračnej štúdii malo všetkých 1 206 účastníkov diabetes 2. typu. Podľa publikácie schudli pri kombinácii v priemere o 13,7&nbsp;%, pri placebe o 3,4&nbsp;% (rozdiel 10,4 percentuálneho bodu; 95&nbsp;% IS 9,5 až 11,2). Glykovaný hemoglobín najviac 6,5&nbsp;% dosiahlo 73,5&nbsp;% oproti 15,9&nbsp;% účastníkov [7].</p>
<p>Menší úbytok pri diabete je známy aj z iných inkretínových liekov. Pre nefrologickú ambulanciu je tento odhad reprezentatívnejší než titulkových 20&nbsp;%, lebo diabetes má veľká časť pacientov s CKD.</p>
<p>Pri glykémii je prínos kagrilintidu nad rámec semaglutidu malý. V štúdii REIMAGINE 2 s 2 713 účastníkmi klesol glykovaný hemoglobín pri kombinácii o 1,91 a pri rovnakej dávke semaglutidu o 1,75 percentuálneho bodu. Rozdiel 0,16 bodu (95&nbsp;% IS 0,05 až 0,27) je štatisticky významný, klinicky však skromný [8].</p>
<h2>Ako obstála kombinácia pri tirzepatide</h2>
<p>Najdôležitejšie porovnanie dopadlo pre nový liek nepriaznivo. V otvorenej štúdii REDEFINE 4 s 809 dospelými s obezitou sa po 84&nbsp;týždňoch nepodarilo preukázať, že kombinácia nie je horšia než tirzepatid 15&nbsp;mg. Pri hodnotení všetkých účastníkov bol úbytok 20,2&nbsp;% oproti 23,6&nbsp;%, pri predpoklade úplného dodržania liečby 23,0&nbsp;% oproti 25,5&nbsp;% [9]. Ide o výsledky oznámené výrobcom, recenzovanú publikáciu sme k dátumu prípravy článku nenašli.</p>
<p>Sieťová metaanalýza v BMJ s 262 štúdiami odhadla po roku podobný úbytok pri tirzepatide (14,9&nbsp;%) aj pri kombinácii (14,8&nbsp;%) oproti samotnej úprave životného štýlu. Rešerš sa však skončila v novembri 2025, teda pred oznámením REDEFINE 4. Autori zároveň konštatovali, že žiadny z hodnotených liekov presvedčivo neznížil výskyt zlyhania obličiek a že nižšiu celkovú mortalitu mal doloženú iba podkožný semaglutid [10].</p>
<h2>Čo vieme o obličkách</h2>
<h3>Farmakokinetika: porucha funkcie obličiek expozíciu výrazne nemení</h3>
<p>V osobitnej štúdii dostalo jednorazovú dávku 0,6&nbsp;mg kagrilintidu 33 ľudí s rôznou funkciou obličiek. V porovnaní s normálnou funkciou bola celková expozícia pri ľahkej poruche 1,23-násobná, pri stredne ťažkej 1,18-násobná a pri ťažkej 1,21-násobná (90&nbsp;% IS 0,87 až 1,68). Autori nepovažujú úpravu dávky za potrebnú [11]. Aj informácia FDA uvádza, že ľahká, stredne ťažká a ťažká porucha funkcie obličiek farmakokinetiku oboch zložiek klinicky významne nemení [1].</p>
<p>Tento záver má úzke hranice. Ťažkú poruchu malo iba päť účastníkov, podala sa jediná dávka na úrovni štvrtiny cieľovej udržiavacej a pacienti liečení dialýzou boli vylúčení [11]. Farmakokinetika navyše hovorí o koncentrácii lieku, nie o tom, ako pacient s pokročilou CKD znesie týždne nauzey a nízkeho príjmu tekutín.</p>
<h3>Účinnosť pri zníženej filtrácii</h3>
<p>Úbytok hmotnosti sa v registračných štúdiách pozoroval bez ohľadu na odhadovanú glomerulovú filtráciu (eGFR) v rozmedzí od 30 do menej ako 90&nbsp;ml/min/1,73 m² [1]. Pod hranicou 30&nbsp;ml/min/1,73 m² takýto údaj chýba. Pri čítaní informácie o lieku ľahko vznikne omyl: údaj, že 10&nbsp;% účastníkov malo stredne ťažkú a 0,4&nbsp;% ťažkú poruchu funkcie obličiek, sa netýka kombinácie, ale štúdie SELECT so samotným semaglutidom [1].</p>
<h3>Štúdia priamo pri CKD: hotová, ale nepublikovaná</h3>
<p>Kombinácia už bola skúšaná aj u pacientov, ktorých lieči nefrológ. Dvojito zaslepená štúdia fázy 2 (NCT06131372) porovnala kombináciu, semaglutid, kagrilintid a placebo pri diabete 2. typu, CKD a BMI najmenej 27&nbsp;kg/m². Vstupnými podmienkami boli eGFR od 15 do menej ako 90&nbsp;ml/min/1,73 m², pomer albumínu ku kreatinínu v moči (UACR) od 100 do menej ako 5 000&nbsp;mg/g a maximálna tolerovaná dávka inhibítora enzýmu konvertujúceho angiotenzín (ACE) alebo sartanu. Register uvádza 626 účastníkov a hlavný ukazovateľ, zmenu UACR po 26&nbsp;týždňoch [12].</p>
<p>Výrobca v máji 2026 oznámil, že UACR sa pri kombinácii „numericky“ znížil a bezpečnosť zodpovedala predchádzajúcim štúdiám. Veľkosť účinku, interval spoľahlivosti ani porovnanie so semaglutidom neuviedol a podrobnosti odložil na odborný kongres [13]. V registri k dátumu prípravy článku výsledky neboli a publikáciu sme nenašli.</p>
<p>Slovo „numericky“ sa v takýchto správach zvyčajne používa vtedy, keď sa štatistická významnosť nepreukázala alebo sa o nej nehovorí. To je naša interpretácia, nie tvrdenie výrobcu. Kým nebudú zverejnené úplné údaje, túto štúdiu nemožno uvádzať ako doklad ochrany obličiek ani ako dôkaz, že kagrilintid obličkám neprospieva.</p>
<h3>Čo má semaglutid a kombinácia nie</h3>
<p>Štúdia FLOW zaradila 3 533 pacientov s diabetom 2. typu a CKD. Semaglutid 1&nbsp;mg týždenne znížil výskyt závažných obličkových príhod alebo úmrtia z obličkových či kardiovaskulárnych príčin (331 oproti 410 prvým príhodám; pomer hazardov [HR] 0,76; 95&nbsp;% IS 0,66 až 0,88) aj celkovú mortalitu (HR 0,80; 95&nbsp;% IS 0,67 až 0,95) počas mediánu 3,4&nbsp;roka [14].</p>
<p>Pri obezite bez diabetu sú dôkazy slabšie, no existujú. V štúdii SELECT sa vopred určený obličkový ukazovateľ vyskytol pri semaglutide 2,4&nbsp;mg u 1,8&nbsp;% a pri placebe u 2,2&nbsp;% účastníkov (HR 0,78; 95&nbsp;% IS 0,63 až 0,96). Absolútny rozdiel je teda 0,4 percentuálneho bodu [15]. V malej randomizovanej štúdii so 101 pacientmi s nadváhou alebo obezitou a CKD bez diabetu znížil semaglutid UACR po 24&nbsp;týždňoch oproti placebu o 52,1&nbsp;% (95&nbsp;% IS 33,4 až 65,5) [16].</p>
<p>Kombinácia obsahuje semaglutid, takže očakávať podobný smer účinku je biologicky rozumné. Dôkazom to však nie je. Pridaný kagrilintid môže prínos zvýšiť, nezmeniť alebo ho časť pacientov nevyužije, lebo liečbu pre nežiaduce účinky ukončí. Pri pacientovi s diabetom 2. typu a CKD, u ktorého je cieľom ochrana obličiek, má preto prednosť liek s doloženým účinkom na klinické príhody.</p>
<h2>Krvný tlak: vítaný účinok, ktorý treba sledovať</h2>
<p>V REDEFINE 1 klesol systolický tlak pri kombinácii o 9,9&nbsp;mm Hg a pri placebe o 2,9&nbsp;mm Hg, rozdiel bol 7,0&nbsp;mm Hg (95&nbsp;% IS 5,9 až 8,0). U ľudí s diabetom v REDEFINE 2 bol rozdiel 4,1&nbsp;mm Hg [1]. Podľa samostatnej analýzy REDEFINE 1 znížilo alebo ukončilo antihypertenzívnu liečbu 39,6&nbsp;% používateľov kombinácie, ktorí ju užívali, oproti 18,8&nbsp;% pri placebe [17].</p>
<p>Druhou stranou je hypotenzia, ktorú malo 2&nbsp;% účastníkov oproti 0,4&nbsp;%, a ortostatická hypotenzia, 2&nbsp;% oproti 0,3&nbsp;%. Častejšie sa vyskytli pri súčasnej antihypertenzívnej liečbe a pri úbytku hmotnosti aspoň o 20&nbsp;% [1]. Pacient s CKD, ktorý užíva inhibítor ACE alebo sartan, diuretikum a inhibítor SGLT2, patrí presne do tejto skupiny.</p>
<h2>Bezpečnosť očami nefrológa</h2>
<h3>Akútne poškodenie obličiek pri strate tekutín</h3>
<p>Medzi upozorneniami lieku je akútne poškodenie obličiek v dôsledku hypovolémie. Vychádza z hlásení po uvedení semaglutidu na trh. Opisujú akútne poškodenie aj zhoršenie CKD, v niektorých prípadoch s potrebou hemodialýzy, väčšinou po nauzee, vracaní alebo hnačke. Funkciu obličiek treba kontrolovať pri príznakoch, ktoré môžu viesť k strate tekutín, najmä na začiatku a pri zvyšovaní dávky [1].</p>
<p>Tráviace ťažkosti sú pritom časté. V REDEFINE 1 ich malo 79,6&nbsp;% účastníkov pri kombinácii a 39,9&nbsp;% pri placebe [3]. V spojených údajoch oboch štúdií malo nauzeu 52&nbsp;%, zápchu 29&nbsp;%, vracanie 26&nbsp;% a hnačku 24&nbsp;%. Závažné tráviace nežiaduce účinky sa vyskytli u 4&nbsp;% oproti 1&nbsp;% [1].</p>
<h3>Močové kamene</h3>
<p>Menej nápadný je údaj o urolitiáze. Zaznamenala sa u 1,5&nbsp;% účastníkov s kombináciou a u 0,7&nbsp;% s placebom, závažné prípady u 0,3&nbsp;% oproti nule [1]. Informácia o lieku príčinu nevysvetľuje. Do úvahy prichádza nižší príjem tekutín, straty pri hnačke, rýchle chudnutie a zmena stravy, ide však o hypotézu. U pacienta s opakovanou litiázou je to dôvod dohodnúť sa vopred na cieľovom objeme moču.</p>
<h3>Žlčník, pankreas, oči a anestézia</h3>
<ul>
<li>Cholelitiáza sa vyskytla u 2&nbsp;% oproti 1&nbsp;%, cholecystitída u 0,9&nbsp;% oproti 0,3&nbsp;% a akútna pankreatitída u 0,2&nbsp;% oproti nule [1].</li>
<li>Diabetickú retinopatiu hlásilo v REDEFINE 2 5&nbsp;% oproti 4&nbsp;% účastníkov. Pacienta s retinopatiou treba sledovať, lebo rýchle zlepšenie glykémie ju môže prechodne zhoršiť [1].</li>
<li>Upozornenie sa týka aj zriedkavej nearteritickej prednej ischemickej neuropatie zrakového nervu. Príčinná súvislosť s agonistami GLP-1 potvrdená nie je [1].</li>
<li>Pred celkovou anestéziou alebo hlbokou sedáciou musí tím o liečbe vedieť pre riziko aspirácie [1]. Platí to aj pre zakladanie cievneho prístupu, zavedenie peritoneálneho katétra alebo transplantáciu.</li>
<li>Kombinácia je kontraindikovaná pri medulárnom karcinóme štítnej žľazy v osobnej alebo rodinnej anamnéze, pri syndróme mnohopočetnej endokrinnej neoplázie typu 2 a po závažnej reakcii z precitlivenosti na niektorú zložku [1].</li>
</ul>
<h2>Kreatinín po veľkom schudnutí klame</h2>
<p>Veľký úbytok hmotnosti neznamená iba stratu tuku. V podštúdii REDEFINE 1 s denzitometriou tvorilo približne 67&nbsp;% úbytku tukové tkanivo a 33&nbsp;% beztukové mäkké tkanivo [5]. Kreatinín vzniká vo svaloch, takže jeho pokles môže predstierať zlepšenie filtrácie. Kombinovaný odhad z kreatinínu a cystatínu C je presnejší než odhad z jedného ukazovateľa a hodí sa najmä pri nízkej svalovej hmote, hoci cystatín C ovplyvňuje aj zápal, štítna žľaza a telesná stavba [18].</p>
<p>Rovnaký problém má eGFR indexovaná na 1,73 m². Pri zmene telesného povrchu sa indexovaná a absolútna hodnota rozchádzajú, čo je dôležité pri dávkovaní liekov s úzkym terapeutickým rozpätím.</p>
<h2>Osobitné skupiny</h2>
<h3>CKD G4 až G5 a dialýza</h3>
<p>Európsky súhrn charakteristických vlastností samotného semaglutidu 2,4&nbsp;mg (Wegovy) neodporúča liečbu pri eGFR pod 30&nbsp;ml/min/1,73 m² vrátane terminálneho zlyhania obličiek pre obmedzené skúsenosti. Pri stredne ťažkej poruche upozorňuje na možný častejší výskyt tráviacich ťažkostí [19]. Americká informácia o kombinácii takéto obmedzenie neobsahuje, čo odráža odlišný regulačný prístup, nie nové dôkazy o bezpečnosti pri dialýze. Pacientov liečených dialýzou štúdie farmakokinetiky ani registračný program nepokrývajú.</p>
<h3>Po transplantácii obličky a pred ňou</h3>
<p>Informácia o lieku údaje o takrolime, cyklosporíne ani mykofenoláte neuvádza. V ustálenom stave sa vyprázdňovanie žalúdka zjavne nemenilo, na začiatku liečby však vplyv na rýchlosť vstrebávania perorálnych liekov vylúčiť nemožno a pri úzkom terapeutickom rozpätí sa odporúča častejšia kontrola [1]. Pri takrolime z toho prakticky vyplýva kontrola koncentrácie po začatí, po každom zvýšení dávky a vždy pri vracaní alebo hnačke. Vo všeobecnosti platí, že nový liek bez skúseností u transplantovaných nemá byť prvou voľbou, ak existuje preskúmanejšia možnosť.</p>
<h3>Starší a krehkí pacienti</h3>
<p>V štúdii SELECT malo pri semaglutide zlomeninu bedra alebo panvy viac pacientov vo veku aspoň 75&nbsp;rokov než pri placebe (2,4&nbsp;% oproti 0,6&nbsp;%) [1]. Pri CKD s poruchou minerálového a kostného metabolizmu, sarkopéniou alebo pádmi v anamnéze treba pred začatím silnejšej kombinácie posúdiť svalovú silu a výživu, nielen BMI.</p>
<h2>Čo to znamená pre ambulanciu</h2>
<p>Nasledujúci postup je klinickou interpretáciou dostupných údajov, nie odporúčaním odbornej spoločnosti:</p>
<ol>
<li><strong>Pomenovať cieľ.</strong> Ak má liečba znížiť riziko zlyhania obličiek alebo úmrtia pri diabete 2. typu a CKD, dôkazy má semaglutid v dávke zo štúdie FLOW. Kombinácia je zatiaľ liekom na zníženie hmotnosti.</li>
<li><strong>Pred začatím zistiť východiskový stav.</strong> Patrí sem eGFR, UACR, draslík, tlak v stoji, zoznam diuretík a antihypertenzív, pri diabete aj inzulín, deriváty sulfonylurey a vyšetrenie očného pozadia.</li>
<li><strong>Dohodnúť plán na deň, keď pacient vracia.</strong> Má vedieť, kedy volať, a lekár má mať rozhodnuté, ktoré lieky vtedy dočasne vynechať.</li>
<li><strong>Kontrolovať pri zmene dávky.</strong> Tlak a znášanlivosť sa menia práve vtedy, laboratórne vyšetrenie je nevyhnutné pri príznakoch straty tekutín.</li>
<li><strong>Nehodnotiť obličky len podľa kreatinínu.</strong> Po veľkom schudnutí pomôže cystatín C a trend UACR.</li>
</ol>
<h2>Otvorené otázky</h2>
<p>Kardiovaskulárnu bezpečnosť a účinnosť hodnotí štúdia REDEFINE 3 so 7 076 účastníkmi s kardiovaskulárnym ochorením, z ktorých 61&nbsp;% má diabetes 2. typu [20]. Register uvádza ukončenie zberu údajov pre hlavný ukazovateľ v septembri 2027 [21]. Obličková štúdia s klinickými príhodami ohlásená nie je. Najbližšou odpoveďou pre nefrológov tak bude úplné zverejnenie štúdie fázy 2 s UACR.</p>
<p>Neznáme zostáva aj to, či dávka 2,4&nbsp;mg z každej zložky prináša viac než nižšie dávky. V štúdii REDEFINE 9 s 309 účastníkmi bol úbytok 20,7&nbsp;% pri 1,7&nbsp;mg a 21,0&nbsp;% pri 1,0&nbsp;mg z každej látky [22]. Tieto odhady predpokladajú dodržanie liečby a dávky sa medzi sebou formálne neporovnávali. Pre pacienta s CKD, ktorý vyššiu dávku neznáša, je to napriek tomu povzbudivé zistenie.</p>
<h2>Obmedzenia dôkazov</h2>
<p>Všetky registračné štúdie financoval výrobca. Trvali 68&nbsp;týždňov, zatiaľ čo liečba obezity je dlhodobá. Pacientov s pokročilou CKD zahrnuli málo alebo vôbec, obličkové ukazovatele neboli hlavným výsledkom a údaje z REDEFINE 4 a zo štúdie pri CKD poznáme iba zo správ výrobcu a z odborných médií. Podiel tukového a beztukového tkaniva preberáme zo sekundárneho zdroja.</p>
<h2>Záver</h2>
<p>Kombinácia semaglutidu a kagrilintidu znižuje hmotnosť viac než samotný semaglutid a výrazne znižuje aj krvný tlak. Tirzepatidu sa v priamom porovnaní nevyrovnala. Porucha funkcie obličiek nevyžaduje podľa farmakokinetiky úpravu dávky, pri eGFR pod 30&nbsp;ml/min/1,73 m² a pri dialýze však chýbajú klinické skúsenosti. Ochrana obličiek pri nej zostáva hypotézou a riziko hypovolémie skutočnosťou, s ktorou treba rátať od prvej dávky.</p>
<hr>
<p><em>Text je určený zdravotníckym pracovníkom a nenahrádza platný súhrn charakteristických vlastností lieku ani individuálne klinické rozhodnutie. Údaje pochádzajú z úplnej informácie o lieku FDA, abstraktov uvedených štúdií, plného textu farmakokinetickej štúdie a záznamov registra. Výsledky REDEFINE 4 a štúdie pri CKD sú z nerecenzovaných zdrojov. Stav k 25. decembru 2026.</em></p>
<h2>Literatúra</h2>
<ol>
<li><small><em>U.S. Food and Drug Administration. GLEMWAY (semaglutide and cagrilintide) injection, for subcutaneous use. Prescribing information. Revidované v decembri 2026. <a href="https://www.accessdata.fda.gov/drugsatfda_docs/label/2026/220573Orig1s000lbl.pdf" target="_blank" rel="noopener noreferrer">FDA, PDF</a></em></small></li>
<li><small><em>Novo Nordisk. FDA Approves Glemway for Obesity. Tlačová správa výrobcu, 17. 12. 2026. <a href="https://www.novonordisk-us.com/media/press-releases/fda-approves-glemway-obesity.html" target="_blank" rel="noopener noreferrer">Novo Nordisk</a></em></small></li>
<li><small><em>W Timothy Garvey, Matthias Blüher, Cynthia Karenina Osorto Contreras, Melanie J Davies, Eva Winning Lehmann, Kirsi H Pietiläinen, Domenica Rubino, Paolo Sbraccia, Thomas Wadden, Niels Zeuthen, John P H Wilding, REDEFINE 1 Study Group. Coadministered Cagrilintide and Semaglutide in Adults with Overweight or Obesity. N Engl J Med. 2025, 393(7), 635-647. <a href="https://doi.org/10.1056/NEJMoa2502081" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2502081</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40544433/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="http://www.nejm.org/doi/10.1056/NEJMoa2502081" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>European Medicines Agency. Applications for new human medicines under evaluation by the CHMP. December 2026, údaje k 9. 12. 2026. <a href="https://www.ema.europa.eu/en/medicines/medicines-human-use-under-evaluation" target="_blank" rel="noopener noreferrer">EMA</a></em></small></li>
<li><small><em>Medscape Medical News. FDA Approves Glemway, First Amylin/GLP-1 Combo for Obesity. December 2026. Východiskový sekundárny zdroj. <a href="https://www.medscape.com/viewarticle/fda-approves-glemway-first-amylin-glp-1-combo-obesity-2026a1001d7g" target="_blank" rel="noopener noreferrer">Medscape</a></em></small></li>
<li><small><em>Toshimasa Yamauchi, Niels-Peter Becker, Christoffer Andersen Hagemann, Kuo-Chin Huang, Arihiro Kiyosue, Soo Lim, Yukiko Onishi, Ananda Kosuvaripalli, Tomoko Takano, Yasushi Ishigaki, REDEFINE 5 study group. Efficacy and safety of co-administered cagrilintide and semaglutide versus semaglutide alone in adults with overweight or obesity with or without type 2 diabetes in Japan and Taiwan (REDEFINE 5): a multicentre, randomised, active-controlled, phase 3a trial. Lancet Diabetes Endocrinol. 2026, 14(6), 450-462. <a href="https://doi.org/10.1016/S2213-8587(25)00402-4" target="_blank" rel="noopener noreferrer">DOI 10.1016/S2213-8587(25)00402-4</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42009015/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2213858725004024" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Melanie J Davies, Harpreet S Bajaj, Christa Broholm, Astrid Eliasen, W Timothy Garvey, Carel W le Roux, Ildiko Lingvay, Christian Bøge Lyndgaard, Julio Rosenstock, Sue D Pedersen, REDEFINE 2 Study Group. Cagrilintide-Semaglutide in Adults with Overweight or Obesity and Type 2 Diabetes. N Engl J Med. 2025, 393(7), 648-659. <a href="https://doi.org/10.1056/NEJMoa2502082" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2502082</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40544432/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="http://www.nejm.org/doi/10.1056/NEJMoa2502082" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>John B Buse, Harpreet S Bajaj, Stine-Mathilde Dalskov, Lucienne Donaldson, Helene H Hansen Duus, Therese Wilbek Fabricius, Martin Haluzík, Ildiko Lingvay, Sue D Pedersen, Richard E Pratley, Akshay B Jain, REIMAGINE 2 study group. Cagrilintide-semaglutide (CagriSema) versus semaglutide or cagrilintide in people with type 2 diabetes (REIMAGINE 2): a double-blind, randomised, controlled, phase 3 study. Lancet Diabetes Endocrinol. 2026, 14(8), 662-677. <a href="https://doi.org/10.1016/S2213-8587(26)00125-7" target="_blank" rel="noopener noreferrer">DOI 10.1016/S2213-8587(26)00125-7</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42251859/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2213858726001257" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Healio Endocrinology. Zepbound bests CagriSema for weight loss among adults with obesity. 23. 2. 2026. Sekundárny zdroj, výsledky oznámené výrobcom. <a href="https://www.healio.com/news/endocrinology/20260223/zepbound-bests-cagrisema-for-weight-loss-among-adults-with-obesity" target="_blank" rel="noopener noreferrer">Healio</a></em></small></li>
<li><small><em>Kailei Nong, Qingyang Shi, Xinran Xie, Yang Wang, Arnav Agarwal, Gordon H Guyatt, Haojie Zhang, Yiyuan Gao, Kamlesh Khunti, Carel W Le Roux, Indah S Widyahening, Qinlin Fan, Tianyou Liu, Yunhe Mao, Ivan D Florez, Heyue Du, Xiaohui Pan, Xinyu Zou, Chaoyang Wang, Xiaodong Sun, Jing Li, Qiukui Hao, Qingyi Jia, Feng Sun, Zhiming Zhu, Thomas Agoritsas, Haoming Tian, Per Olav Vandvik, Sheyu Li. Comparative effects of drugs for adults with overweight or obesity: systematic review and network meta-analysis. BMJ. 2026, 394, e372161. <a href="https://doi.org/10.1136/bmj-2026-372161" target="_blank" rel="noopener noreferrer">DOI 10.1136/bmj-2026-372161</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42419792/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.bmj.com/lookup/doi/10.1136/bmj-2026-372161" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Mette J F Nielsen, Niels-Peter Becker, Helene H Hansen Duus, Katrine Kirkeby, Viera Kupčová, Britt W Lauenborg, Benjamin Low, Olivia Svolgaard, Louise Witten. Renal or Hepatic Impairment Does Not Affect Pharmacokinetics, Safety, or Tolerability of Subcutaneous Cagrilintide. Clin Pharmacokinet. 2026, 65(7), 1087-1099. <a href="https://doi.org/10.1007/s40262-026-01654-0" target="_blank" rel="noopener noreferrer">DOI 10.1007/s40262-026-01654-0</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42228334/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13356073/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://link.springer.com/10.1007/s40262-026-01654-0" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>ClinicalTrials.gov. NCT06131372: Efficacy and Safety of Co-administered Cagrilintide and Semaglutide (CagriSema 2.4&nbsp;mg/2.4&nbsp;mg) Once Weekly Versus Semaglutide 2.4&nbsp;mg, Cagrilintide 2.4&nbsp;mg and Placebo in People With Chronic Kidney Disease and Type 2 Diabetes Living With Overweight or Obesity. Záznam registra, overené 25. 12. 2026. <a href="https://clinicaltrials.gov/study/NCT06131372" target="_blank" rel="noopener noreferrer">ClinicalTrials.gov</a></em></small></li>
<li><small><em>Novo Nordisk A/S. Form 6-K, finančná správa za prvý štvrťrok 2026, 6. 5. 2026. Nerecenzovaný zdroj výrobcu. <a href="https://www.sec.gov/Archives/edgar/data/353278/000035327826000018/caq12026.htm" target="_blank" rel="noopener noreferrer">SEC</a></em></small></li>
<li><small><em>Vlado Perkovic, Katherine R Tuttle, Peter Rossing, Kenneth W Mahaffey, Johannes F E Mann, George Bakris, Florian M M Baeres, Thomas Idorn, Heidrun Bosch-Traberg, Nanna Leonora Lausvig, Richard Pratley, FLOW Trial Committees and Investigators. Effects of Semaglutide on Chronic Kidney Disease in Patients with Type 2 Diabetes. N Engl J Med. 2024, 391(2), 109-121. <a href="https://doi.org/10.1056/NEJMoa2403347" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2403347</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38785209/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="http://www.nejm.org/doi/10.1056/NEJMoa2403347" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Helen M Colhoun, Ildiko Lingvay, Paul M Brown, John Deanfield, Kirstine Brown-Frandsen, Steven E Kahn, Jorge Plutzky, Koichi Node, Alexander Parkhomenko, Lars Rydén, John P H Wilding, Johannes F E Mann, Katherine R Tuttle, Thomas Idorn, Naveen Rathor, A Michael Lincoff. Long-term kidney outcomes of semaglutide in obesity and cardiovascular disease in the SELECT trial. Nat Med. 2024, 30(7), 2058-2066. <a href="https://doi.org/10.1038/s41591-024-03015-5" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41591-024-03015-5</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38796653/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11271413/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://www.nature.com/articles/s41591-024-03015-5" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Ellen M Apperloo, Jose L Gorriz, Maria Jose Soler, Secundino Cigarrán Guldris, Josep M Cruzado, Maria Jesús Puchades, Marina López-Martínez, Femke Waanders, Gozewijn D Laverman, Annemarie van der Aart-van der Beek, Klaas Hoogenberg, André P van Beek, Jacobien Verhave, Sofia B Ahmed, Roland E Schmieder, Christoph Wanner, David Z I Cherney, Niels Jongs, Hiddo J L Heerspink. Semaglutide in patients with overweight or obesity and chronic kidney disease without diabetes: a randomized double-blind placebo-controlled clinical trial. Nat Med. 2025, 31(1), 278-285. <a href="https://doi.org/10.1038/s41591-024-03327-6" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41591-024-03327-6</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39455729/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nature.com/articles/s41591-024-03327-6" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Subodh Verma, Morten Böttcher, Paul Brown, Dror Dicker, Domenica Rubino, Paolo Sbraccia, Arya M Sharma, Lærke Smedegaard, Rasmus Sørrig, W Timothy Garvey. CagriSema Reduces Blood Pressure in Adults With Overweight or Obesity: REDEFINE 1. Hypertension. 2026, 83(2), e26055. <a href="https://doi.org/10.1161/HYPERTENSIONAHA.125.26055" target="_blank" rel="noopener noreferrer">DOI 10.1161/HYPERTENSIONAHA.125.26055</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41328546/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12822771/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://www.ahajournals.org/doi/10.1161/HYPERTENSIONAHA.125.26055" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>American Diabetes Association Professional Practice Committee for Diabetes. 11. Chronic Kidney Disease and Risk Management: Standards of Care in Diabetes-2027. Diabetes care. 2027, 50(Supplement_1), S279-S295. <a href="https://doi.org/10.2337/dc27-S011" target="_blank" rel="noopener noreferrer">DOI 10.2337/dc27-S011</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43182996/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13875158/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://diabetesjournals.org/care/article/50/Supplement_1/S279/173021/11-Chronic-Kidney-Disease-and-Risk-Management" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>European Medicines Agency. Wegovy (semaglutide): súhrn charakteristických vlastností lieku, časti 4.2, 4.4, 4.8 a 5.2. <a href="https://www.ema.europa.eu/en/documents/product-information/wegovy-epar-product-information_en.pdf" target="_blank" rel="noopener noreferrer">EMA, PDF</a></em></small></li>
<li><small><em>Matthew A Cavender, Ania M Jastreboff, Alice Y Y Cheng, Melanie J Davies, Lucienne Donaldson, Lars-Ole Gerlach, Silas Hinsch Gylvin, Jacob Bonde Jacobsen, Nikolaus Marx, Cynthia Karenina Osorto Contreras, Carel W le Roux, A Michael Lincoff. Design and baseline characteristics of the CagriSema cardiovascular outcomes trial (REDEFINE 3). Am Heart J. 2027, 304, 107626. <a href="https://doi.org/10.1016/j.ahj.2026.107626" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ahj.2026.107626</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42838477/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0002870326002887" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>ClinicalTrials.gov. NCT05669755: REDEFINE 3. Záznam registra, overené 25. 12. 2026. <a href="https://clinicaltrials.gov/study/NCT05669755" target="_blank" rel="noopener noreferrer">ClinicalTrials.gov</a></em></small></li>
<li><small><em>Sean Wharton, Christa Broholm, Deborah Horn, Alexandru Remus Pinta, Domenica Rubino, Zara Rebecca Broholm, Stephen C Bain. Efficacy and safety of co-administered cagrilintide-semaglutide (CagriSema) 1·7&nbsp;mg each and 1·0&nbsp;mg each in adults with overweight or obesity (REDEFINE 9): a multicentre, randomised, double-blind within-dose-level, placebo-controlled, parallel-group, phase 3b trial. Lancet Diabetes Endocrinol. 2027, 15(1), 26-38. <a href="https://doi.org/10.1016/S2213-8587(26)00275-5" target="_blank" rel="noopener noreferrer">DOI 10.1016/S2213-8587(26)00275-5</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43033821/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2213858726002755" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=farmakologicka-liecba-obezity-pokrocile-ckd-dialyza">Farmakologická liečba obezity pri pokročilej CKD a pri dialýze: indikácie a bezpečnosť</a></li>
<li><a href="article.php?slug=semaglutid-chudnutie-egfr-kreatinin-cystatin-c">Pacient schudol pri liečbe semaglutidom: môžeme dôverovať jeho eGFR?</a></li>
<li><a href="article.php?slug=tirzepatid-vs-semaglutid-ucinnost-bezpecnost-nefro">Tirzepatid verzus semaglutid pri redukcii hmotnosti: účinnosť, bezpečnosť a význam pre nefrologickú prax</a></li>
<li><a href="article.php?slug=semaglutid-oblickove-vysledky-flow">Semaglutid v štúdii FLOW a obličkové výsledky pri diabete 2. typu</a></li>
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
    'log_prefix' => 'add_kagrilintid-semaglutid-schvalenie-fda-obezita-ckd_article',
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
