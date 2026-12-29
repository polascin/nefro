<?php

// Odborný článok: sars-cov-2-unik-t-lymfocytom-hla-transplantacia-dialyza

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
    'title'        => 'SARS-CoV-2 uniká aj T-lymfocytom: čo to znamená pre transplantovaných a dialyzovaných',
    'slug'         => 'sars-cov-2-unik-t-lymfocytom-hla-transplantacia-dialyza',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Štúdia v PNAS ukazuje, že 35 % charakteristických mutácií znepokojujúcich variantov oslabuje predkladanie vírusu T-lymfocytom. Bunková imunita tým nezaniká, pre príjemcov obličky má však osobitný význam.',
    'content'      => <<<'HTML'
<p>Pri nových variantoch SARS-CoV-2 sa zvyčajne pýtame, či ich ešte zachytia protilátky. Práca publikovaná v časopise PNAS v septembri 2026 obracia pozornosť na druhú vetvu imunity. Podľa nej 35 % mutácií charakteristických pre znepokojujúce varianty a 39 % neskorších mutácií vírusu uľahčuje únik pred cytotoxickými T-lymfocytmi, pretože zhoršuje predkladanie vírusových úlomkov molekulami HLA I. triedy [1].</p>
<p>Pre väčšinu ľudí z toho nevyplýva dôvod na poplach. T-lymfocyty rozoznávajú na víruse množstvo miest a strata jedného obranu nezlomí. Príjemca transplantovanej obličky je však v inej situácii: protilátok po očkovaní tvorí málo, odpoveď T-lymfocytov má tlmenú liekmi a infekcia uňho môže pretrvávať mesiace. Práve preto má téma miesto v nefrológii.</p>
<figure>
<a href="img/sars-cov-2-unik-t-lymfocytom-hla-transplantacia-dialyza.webp" rel="noopener noreferrer" target="_blank"><img src="img/sars-cov-2-unik-t-lymfocytom-hla-transplantacia-dialyza.webp" alt="Modro svietiaci cytotoxický T-lymfocyt sa dotýka inej bunky, nad nimi voľne plávajú koronavírusy s červenými výbežkami." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna k úniku SARS-CoV-2 pred bunkovou imunitou. Nejde o mikroskopickú snímku ani o skutočné pomery veľkostí.</figcaption>
</figure>
<h2>Ako T-lymfocyt vidí vírus</h2>
<p>Protilátka sa viaže na povrch vírusu. Cytotoxický T-lymfocyt CD8+ vírus samotný nevidí. Rozpozná krátky úlomok vírusovej bielkoviny, ktorý mu infikovaná bunka ukáže na molekule HLA I. triedy. Aby rozpoznanie zlyhalo, stačí mutácia na jednom z dvoch miest: úlomok sa na HLA neuchytí, alebo sa uchytí, no receptor T-lymfocytu ho už nepozná.</p>
<p>Génov HLA existuje medzi ľuďmi veľké množstvo variantov. Mutácia, ktorá vírusu pomôže v tele jedného človeka, preto môže byť v tele druhého bezcenná. Z toho vychádzal dlhoročný predpoklad, že únik pred T-lymfocytmi je záležitosťou jednotlivca s dlhotrvajúcou infekciou a na šírenie vírusu v populácii vplyv nemá [2]. Nová práca tento predpoklad spochybňuje.</p>
<h3>Prečo sú tieto dve vetvy imunity odlišné</h3>
<p>Neutralizačná protilátka môže infekcii zabrániť, pretože zachytí vírus pred vstupom do bunky. T-lymfocyt prichádza na rad až potom, keď je bunka nakazená. Obmedzuje šírenie vírusu v tele a prispieva k tomu, aby sa z nákazy nestal zápal pľúc. Strata protilátkovej ochrany sa preto prejaví vlnou nových infekcií. Oslabenie T-lymfocytov by sa prejavilo menej nápadne: dlhším vylučovaním vírusu alebo ťažším priebehom u časti ľudí.</p>
<p>Rozdielna je aj zraniteľnosť. Účinné neutralizačné protilátky sa sústreďujú na niekoľko miest hrotového proteínu, a tak stačí málo zmien, aby stratili účinok. Terapeutické protilátky používané do nástupu variantu omikron o účinnosť postupne prišli práve takto [2]. Epitopy pre T-lymfocyty sú roztrúsené takmer po celom víruse vrátane vnútorných bielkovín.</p>
<h2>Čo autori zistili</h2>
<p>Ruský tím vedený Georgijom Bazykinom spojil genómové údaje o šírení mutácií s frekvenciou HLA v rôznych krajinách. Podľa Medscape vychádzal z 1 450 publikovaných epitopov, ktoré pokrývajú 63 % aminokyselinových pozícií vírusu [2]. Z abstraktu práce vyplývajú tri hlavné zistenia [1]:</p>
<ol>
<li>Mutácie, ktoré znižujú predkladanie bežnými alelami HLA, sú časté: 35 % mutácií charakteristických pre znepokojujúce varianty a 39 % všetkých neskorších.</li>
<li>Mutácie umožňujúce únik pred rozšírenejšími alelami dosahujú vyššiu frekvenciu, najmä v krajinách, kde sú tieto alely časté.</li>
<li>Mutácie nahromadené pri bežnom prenose zodpovedajú frekvencii HLA v populácii rovnako dobre alebo lepšie než tie, ktoré vznikli pri pretrvávajúcich infekciách. Selekcia sa teda neobmedzuje na ľudí s oslabenou imunitou.</li>
</ol>
<p>V malom laboratórnom pokuse tím overil sedem variantov jedného epitopu z proteínu ORF3a proti trom receptorom T-lymfocytov. Tri varianty so zemepisnými znakmi úniku rozpoznávanie výrazne oslabili alebo úplne zrušili [2].</p>
<h3>Ako tieto čísla čítať</h3>
<p>Údaj 35 % nehovorí, že vírus unikol 35 % bunkovej imunity. Opisuje podiel mutácií s predpovedaným oslabením väzby aspoň na niektorú bežnú alelu. Väčšina únikových variantov zostala vzácna: približne 96 % mutácií po variante delta a vyše 98 % po omikrone nikdy neprekročilo frekvenciu 1 % [2]. Väzbu na HLA navyše zväčša odhadoval počítačový model. Súvislosť medzi frekvenciou alel a mutácií je zemepisná a môžu ju ovplyvniť aj iné rozdiely medzi krajinami, napríklad poradie vĺn alebo intenzita sekvenovania.</p>
<p>Autori hovoria o jednej z hybných síl evolúcie vírusu. Klinické dôsledky, teda ťažší priebeh alebo slabšiu ochranu po očkovaní, práca podľa dostupného abstraktu nehodnotila.</p>
<h3>Čo by tvrdenie posilnilo</h3>
<p>Presvedčivejšie než porovnanie krajín by bolo sledovanie dvojíc, v ktorých poznáme HLA oboch ľudí a vírus pred prenosom aj po ňom. Ak má selekcia prebiehať počas bežnej akútnej infekcie, úniková mutácia by sa mala častejšie presadiť u nositeľa príslušnej alely a po prenose na človeka bez nej postupne ustúpiť. Takéto údaje sa zbierajú ťažko, lebo akútna infekcia trvá niekoľko dní. Kým chýbajú, je výklad autorov dobre podložená hypotéza.</p>
<h2>Nezávislé dôkazy: áno aj nie</h2>
<h3>Únik je skutočný</h3>
<p>Najlepšie preskúmaným príkladom je mutácia L452R. Zasahuje úsek hrotového proteínu, ktorý je pre nositeľov alely HLA-A*24:02 hlavným cieľom. Zmena nezabránila väzbe na HLA, ale preklopila úlomok tak, že ho nerozpoznal nijaký z testovaných receptorov [3]. Druhá skupina ukázala, že ľudia po infekcii variantom BA.5 si proti zmenenému úseku nové T-lymfocyty nevytvorili. Zostáva im „slepé miesto“, hoci na ostatné epitopy reagujú dobre [4].</p>
<p>Tento príklad odhaľuje aj slabinu predpovedí založených na väzbe. Mutácia L452R by v modeli, ktorý hodnotí iba väzbu na HLA, unikla pozornosti.</p>
<h3>Celková odpoveď sa však drží</h3>
<p>Po nástupe omikronu zostalo u očkovaných zachovaných 84 % odpovede T-lymfocytov CD4+ a 85 % odpovede CD8+. Jeden človek rozpoznával v mediáne desať až jedenásť epitopov hrotového proteínu. Naproti tomu rozpoznávanie receptorovej domény omikronu pamäťovými B-lymfocytmi kleslo na 42 % [5]. Juhoafrická práca dospela k podobnému výsledku, zachovaných zostalo 70 až 80 % odpovede [6].</p>
<p>Zachovaná zostala aj po ďalších rokoch vývoja vírusu. U 39 očkovaných juhoafrických zdravotníkov po prekonanej infekcii rozpoznávali T-lymfocyty všetky testované varianty vrátane silne zmeneného BA.2.86. Väčšina mala aj T-lymfocyty proti nukleokapsidu a membránovému proteínu, ktoré dnešné vakcíny mRNA neobsahujú [7].</p>
<p>Obe zistenia platia súčasne. Vírus sa T-lymfocytom postupne prispôsobuje, no široká odpoveď proti mnohým cieľom to zatiaľ vyrovnáva. Otázka znie, čo sa stane u človeka, ktorého odpoveď široká nie je.</p>
<h2>Prečo je príjemca obličky v inej pozícii</h2>
<h3>Menej protilátok aj menej T-lymfocytov</h3>
<p>Holandská štúdia zmerala imunitu šesť mesiacov po očkovaní vakcínou mRNA-1273. Rozdiely medzi skupinami sú veľké [8]:</p>
<div class="table-responsive" role="region" aria-label="Imunitná odpoveď šesť mesiacov po očkovaní" tabindex="0">
<table>
<thead><tr><th scope="col">Skupina</th><th scope="col">Protilátky proti S1</th><th scope="col">Odpoveď T-lymfocytov</th></tr></thead>
<tbody>
<tr><th scope="row">Kontroly</th><td>100 %</td><td>75,0 %</td></tr>
<tr><th scope="row">Chronická choroba obličiek G4 až G5</th><td>98,7 %</td><td>69,4 %</td></tr>
<tr><th scope="row">Dialýza</th><td>95,1 %</td><td>52,6 %</td></tr>
<tr><th scope="row">Po transplantácii obličky</th><td>56,6 %</td><td>12,9 %</td></tr>
</tbody>
</table>
</div>
<p><small>Podiel osôb s preukázateľnou odpoveďou. T-lymfocyty sa hodnotili testom uvoľňovania interferónu gama. Išlo o pôvodnú vakcínu a skoršie obdobie pandémie.</small></p>
<p>Ak odpoveď stojí na niekoľkých málo klonoch, strata jedného epitopu môže vážiť viac než u zdravého človeka. Je to logická hypotéza, priamo ju zatiaľ nikto u transplantovaných neoveril.</p>
<p>Závisí to aj od konkrétneho lieku. V štúdii 140 pacientov s imunosupresiou pre autoimunitné a glomerulové choroby súviselo podávanie takrolimu so slabšou odpoveďou T-lymfocytov, kým vyčerpanie B-lymfocytov bránilo tvorbe protilátok. Po dvoch dávkach vakcíny nemalo nijakú odpoveď iba 8,7 % pacientov bez predchádzajúcej infekcie [9]. Väčšia práca s 2 686 pacientmi s rôznymi poruchami imunity zistila, že slabšia protilátková odpoveď aj slabšia odpoveď T-lymfocytov sa spájali s ťažkým priebehom [10].</p>
<h3>Dialýza stojí medzi oboma pólmi</h3>
<p>Dialyzovaný pacient bez imunosupresie si protilátky väčšinou vytvorí, no ich hladina klesá. V dlhodobo sledovanom súbore dialyzovaných sa po troch dávkach vakcíny zistila protilátková blokáda väzby omikronu na receptor ACE2 len v 38 % vzoriek a pred štvrtou dávkou v 16 %. Po štvrtej dávke ju malo 80 % dialyzovaných a zosilnela aj odpoveď T-lymfocytov [11]. Čísla patria k starším vakcínam, princíp však zostáva: v tejto skupine rozhoduje pravidelné obnovovanie ochrany.</p>
<h3>Odpoveď T-lymfocytov u nich má klinický význam</h3>
<p>V belgickej kohorte príjemcov obličky po troch dávkach vakcíny BNT162b2 ochorelo počas šiestich mesiacov 32 % pacientov. Riziko najlepšie predpovedali neutralizačné protilátky a odpoveď interferónom gama na podjednotku S2, ktorá sa medzi variantmi mení málo [12]. Analyzovaných bolo len 54 pacientov a nález si vyžaduje potvrdenie. Podporuje však predstavu, že T-lymfocyty môžu slabšiu tvorbu protilátok čiastočne nahradiť.</p>
<p>Rovnako vyznieva skúsenosť s rituximabom, ktorý nefrológ podáva pri ANCA vaskulitíde alebo membránovej nefropatii. Pacienti s vyčerpanými B-lymfocytmi mali odpoveď T-lymfocytov dokonca zvýšenú a očkovanie sa u nich spájalo s 4,8-násobne nižšou šancou stredne ťažkého alebo ťažkého priebehu, aj keď protilátky nevytvorili [13]. Očkovanie preto má zmysel aj vtedy, keď sérologický výsledok zostane negatívny.</p>
<h3>Dlhá infekcia ako dielňa vírusu</h3>
<p>Nemecký tím opísal pacienta s polycystickou chorobou obličiek, ktorý sa nakazil krátko po transplantácii a zostal pozitívny vyše 140 dní. Vírus v ňom nahromadil mutácie podobné neskorším znepokojujúcim variantom a uniknutý variant slabšie reagoval na protilátky. Po úprave imunosupresie pacient vytvoril neutralizačné protilátky a infekcia ustúpila [14].</p>
<p>U pacienta s lymfómom liečeného rituximabom pribudlo za 318 dní 40 zmien genómu. Dvanásť z nich oslabilo alebo zrušilo väzbu známych epitopov na HLA I. triedy [15]. Nová práca z PNAS dopĺňa, že na vznik takýchto zmien dlhá infekcia nie je nevyhnutná. Príjemcov transplantátu teda nemožno označovať za hlavný zdroj variantov. Naďalej však platí, že pretrvávajúcu infekciu u nich treba aktívne hľadať a liečiť, v prvom rade pre nich samých.</p>
<h2>Riziko nezmizlo ani s omikronom</h2>
<p>Metaanalýza štúdií z éry omikronu zistila, že zo všetkých skupín s oslabenou imunitou mali najvyššie riziko úmrtia na covid-19 príjemcovia transplantátov: relatívne riziko 6,78 (95 % IS 4,41 až 10,43) oproti ľuďom bez takéhoto stavu. Pri hospitalizácii to bolo 6,75 (3,41 až 13,37) [16]. Metaanalýza nerozlišuje všetky orgány a neupravené rozdiely vo veku a chorobách môžu odhad zvyšovať, poradie rizika je však výstižné.</p>
<p>Americké údaje dopĺňajú, že úmrtnosť príjemcov obličky počas pandémie stúpla z 3,54 na 6,40 úmrtia na 100 osoborokov a najvyššia bola v období variantov delta a omikron, teda už po zavedení vakcín [17]. Zahŕňa všetky príčiny smrti, takže samotnému vírusu ju pripísať nemožno.</p>
<div class="table-responsive" role="region" aria-label="Zložky ochrany pred covidom-19 po transplantácii obličky" tabindex="0">
<table>
<thead><tr><th scope="col">Zložka ochrany</th><th scope="col">Čo ju oslabuje po transplantácii</th><th scope="col">Čo ju oslabuje na strane vírusu</th><th scope="col">Čo s tým možno urobiť</th></tr></thead>
<tbody>
<tr><th scope="row">Vlastné protilátky</th><td>mykofenolát, rituximab</td><td>mutácie hrotového proteínu</td><td>opakované očkovanie aktuálnou vakcínou</td></tr>
<tr><th scope="row">Podané monoklonové protilátky</th><td>nezávisia od imunity príjemcu</td><td>jediná mutácia v mieste väzby</td><td>overiť účinnosť proti kolujúcim variantom</td></tr>
<tr><th scope="row">T-lymfocyty</th><td>inhibítory kalcineurínu, antitymocytový globulín</td><td>postupná strata jednotlivých epitopov</td><td>očkovanie, primeraná imunosupresia</td></tr>
<tr><th scope="row">Antivirotiká</th><td>liekové interakcie</td><td>zriedkavá rezistencia</td><td>včasný test a plán pre takrolimus</td></tr>
</tbody>
</table>
</div>
<h2>Čo si z toho odniesť do praxe</h2>
<h3>Očkovanie: áno, a opakovane</h3>
<p>Spoločné usmernenie ESCMID a ESOT z roku 2026 pripúšťa, že imunitná odpoveď po transplantácii je oslabená. Zvýšiť ju môže opakovanie dávok, pri covide-19 aj ďalšie posilňovacie dávky, a očkovanie po uplynutí prvých 6 až 12 mesiacov od transplantácie. Častejšie závažné nežiaduce udalosti týkajúce sa štepu štúdie nezaznamenali [18]. Únik pred T-lymfocytmi na tomto odporúčaní nič nemení. Podrobnosti o načasovaní sú <a href="article.php?slug=ockovanie-ckd-transplantacia-oblicky-vakciny-nacasovanie">v samostatnom článku</a>.</p>
<h3>Monoklonové protilátky: ochrana s dátumom spotreby</h3>
<p>Skúšanie SUPERNOVA ukázalo, ako rýchlo sa účinnosť stráca. Sipavibart znížil výskyt symptomatického covidu-19 u ľudí s oslabenou imunitou o 34,9 %. Proti variantom s mutáciou F456L, ktoré prevládli už v čase zverejnenia, však účinnosť nepreukázal [19]. Pred podaním preto treba overiť, čo práve koluje a ktorý prípravok je v danom čase registrovaný a účinný.</p>
<p>Pri pemivibarte zaznamenala skupina ľudí bez závažnej poruchy imunity 1,9 % príhod oproti 11,9 % pri placebe za šesť mesiacov. U pacientov s oslabenou imunitou placebová skupina chýbala a anafylaktickú reakciu malo 0,6 % všetkých liečených [20]. Údaj o relatívnej účinnosti sa teda na príjemcov transplantátu nedá preniesť priamo.</p>
<h3>Včasná liečba a takrolimus</h3>
<p>Príjemca obličky s príznakmi má byť testovaný hneď, nie po víkende. Pri nirmatrelvire s ritonavirom je nevyhnutný plán pre takrolimus. V kanadskom súbore 51 pacientov takrolimus vysadili deň pred začiatkom liečby a vrátili tri dni po jej skončení. Akútna rejekcia sa nevyskytla, no v prvom odbere malo 48 % vyšetrených pacientov koncentráciu pod cieľom a 14 % nad ním [21]. Interakcia sa teda dá zvládnuť, ale iba s kontrolou koncentrácií.</p>
<p>Belgické pracovisko použilo iný režim, takrolimus vysadilo 12 hodín pred prvou dávkou. Zo 14 pacientov nikto nezomrel ani nedostal vírusový zápal pľúc, dvaja však mali včasný návrat infekcie [22]. Aj pri dobrom priebehu preto treba pacienta skontrolovať po skončení liečby.</p>
<h3>Test bunkovej imunity: zatiaľ nie rutinne</h3>
<p>Stanovenie odpovede T-lymfocytov na SARS-CoV-2 láka, hranica ochrany však nie je určená. Negatívny výsledok očkovanie nezakazuje a pozitívny neznamená, že pacient môže zanedbať včasné testovanie.</p>
<h3>Imunosupresia pri dlhej infekcii</h3>
<p>Pri opakovane pozitívnom náleze s príznakmi treba spolu s infektológom zvážiť antivirotickú liečbu, sekvenovanie vírusu a dočasné zníženie imunosupresie. Vždy sa pritom váži riziko rejekcie. Dôkazy sú prevažne z kazuistík.</p>
<h2>Čo ešte nevieme</h2>
<ul>
<li>Či únik pred T-lymfocytmi zvyšuje závažnosť ochorenia alebo znižuje účinnosť vakcín.</li>
<li>Či majú príjemcovia transplantátu s častými alelami HLA vyššie riziko prelomovej infekcie. Transplantačné centrá pritom HLA typizáciu pacientov majú k dispozícii.</li>
<li>Či by vakcíny zamerané na málo premenlivé vnútorné bielkoviny vírusu ochránili ľudí s oslabenou imunitou lepšie.</li>
<li>Ako sa únik pred HLA I. triedy premieta do odpovede T-lymfocytov CD4+, ktorú práca nehodnotila.</li>
</ul>
<p>Hlavnú prácu sme hodnotili podľa abstraktu a podrobného referátu Medscape, plný text nebol pre automatizovaný prístup dostupný. Medscape ju označuje za veľmi kontroverznú. Populačná genetická analýza ukazuje súvislosti, nie priamy klinický následok.</p>
<h2>Záver</h2>
<p>SARS-CoV-2 sa prispôsobuje aj tej časti imunity, ktorú sme považovali za stabilnú oporu. Tá opora zatiaľ drží, u príjemcov obličky je však od začiatku tenšia. Praktickú odpoveď poznáme aj bez ďalších štúdií: očkovať opakovane, testovať včas, liečiť hneď a pretrvávajúcu infekciu nepovažovať za banalitu.</p>
<h2>Súvisiace články</h2>
<ul>
<li><a href="article.php?slug=ockovanie-ckd-transplantacia-oblicky-vakciny-nacasovanie">Očkovanie pri CKD a po transplantácii obličky</a></li>
<li><a href="article.php?slug=vzv-bunkova-imunita-elispot-kandidati-transplantacie-oblicky">Bunková imunita proti VZV u kandidátov transplantácie obličky</a></li>
<li><a href="article.php?slug=pots-po-covide-a-ckd">POTS po covide a CKD</a></li>
</ul>
<h2>Zdroje</h2>
<ol>
<li><small><em>Ekaterina D Riumina, Evgeniia I Alekseeva, Galya V Klink, Stepan Feigin, Iaroslava Vinogradova, Natalia Ivanova, Dmitry Dianov, Ksenia Zornikova, Vassa Davydova, Apollinariya Bogolyubova, Georgii A Bazykin. HLA class I escape drives the evolution of SARS-CoV-2 in human populations. Proceedings of the National Academy of Sciences of the United States of America. 2026, 123(35), e2619192123. <a href="https://doi.org/10.1073/pnas.2619192123" target="_blank" rel="noopener noreferrer">DOI 10.1073/pnas.2619192123</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42636373/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13534678/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Barbara Zenz. SARS-CoV-2 Evolves to Evade T-Cell Immunity. Medscape, 18. 12. 2026. Sekundárny zdroj. <a href="https://www.medscape.com/viewarticle/sars-cov-2-also-evolves-evade-t-cell-immunity-2026a1001d7k" target="_blank" rel="noopener noreferrer">Medscape</a></em></small></li>
<li><small><em>Takeshi Nakama, Aaron Wall, Garry Dolton, Li Rong Tan, Hannah Thomas, Hiroshi Hamana, Yoshiki Aritsu, Toong Seng Tan, Mako Toyoda, Yoshihiko Goto, Huanyu Li, Mizuki Kitamatsu, Keiko Udaka, Yusuke Miyashita, Hiroyuki Oshiumi, Kimitoshi Nakamura, Yoji Nagasaki, Rumi Minami, Hirotomo Nakata, Pierre J Rizkallah, Hiroyuki Kishi, Takamasa Ueno, Andrew K Sewell, Chihiro Motozono. Position-5-driven reorientation of an immunodominant HLA-A*24:02 SARS-CoV-2 epitope drives universal T cell escape. JCI insight. 2026, 11(9), e202235. <a href="https://doi.org/10.1172/jci.insight.202235" target="_blank" rel="noopener noreferrer">DOI 10.1172/jci.insight.202235</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41842944/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13232003/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Huanyu Li, Yoshiki Aritsu, Takeshi Nakama, Aaron Wall, Yan Jin, Yoshihiko Goto, Yuka Tajima, Kyoko Yamada, Yoji Nagasaki, Rumi Minami, Hirotomo Nakata, Yusuke Tomita, Takuro Sakagami, Mizuki Kitamatsu, Hiroshi Hamana, Hiroyuki Kishi, So Nakagawa, Takamasa Ueno, Andrew K Sewell, Chihiro Motozono. Escape at an immunodominant SARS-CoV-2 spike epitope is not compensated by variant-specific CD8 T cells in HLA-A⁎24:02+ individuals. Cell reports. 2026, 45(11), 118292. <a href="https://doi.org/10.1016/j.celrep.2026.118292" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.celrep.2026.118292</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43033437/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Alison Tarke, Camila H Coelho, Zeli Zhang, Jennifer M Dan, Esther Dawen Yu, Nils Methot, Nathaniel I Bloom, Benjamin Goodwin, Elizabeth Phillips, Simon Mallal, John Sidney, Gilberto Filaci, Daniela Weiskopf, Ricardo da Silva Antunes, Shane Crotty, Alba Grifoni, Alessandro Sette. SARS-CoV-2 vaccination induces immunological T cell memory able to cross-recognize variants from Alpha to Omicron. Cell. 2022, 185(5), 847-859.e11. <a href="https://doi.org/10.1016/j.cell.2022.01.015" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.cell.2022.01.015</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35139340/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8784649/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Roanne Keeton, Marius B Tincho, Amkele Ngomti, Richard Baguma, Ntombi Benede, Akiko Suzuki, Khadija Khan, Sandile Cele, Mallory Bernstein, Farina Karim, Sharon V Madzorera, Thandeka Moyo-Gwete, Mathilda Mennen, Sango Skelem, Marguerite Adriaanse, Daniel Mutithu, Olukayode Aremu, Cari Stek, Elsa du Bruyn, Mieke A Van Der Mescht, Zelda de Beer, Talita R de Villiers, Annie Bodenstein, Gretha van den Berg, Adriano Mendes, Amy Strydom, Marietjie Venter, Jennifer Giandhari, Yeshnee Naidoo, Sureshnee Pillay, Houriiyah Tegally, Alba Grifoni, Daniela Weiskopf, Alessandro Sette, Robert J Wilkinson, Tulio de Oliveira, Linda-Gail Bekker, Glenda Gray, Veronica Ueckermann, Theresa Rossouw, Michael T Boswell, Jinal N Bhiman, Penny L Moore, Alex Sigal, Ntobeko A B Ntusi, Wendy A Burgers, Catherine Riou. T cell responses to SARS-CoV-2 spike cross-recognize Omicron. Nature. 2022, 603(7901), 488-492. <a href="https://doi.org/10.1038/s41586-022-04460-3" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41586-022-04460-3</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35102311/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8930768/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Rofhiwa Nesamari, Millicent A Omondi, Richard Baguma, Maxine A Höft, Amkele Ngomti, Anathi A Nkayi, Asiphe S Besethi, Siyabulela F J Magugu, Paballo Mosala, Avril Walters, Gesina M Clark, Mathilda Mennen, Sango Skelem, Marguerite Adriaanse, Alba Grifoni, Alessandro Sette, Roanne S Keeton, Ntobeko A B Ntusi, Catherine Riou, Wendy A Burgers. Post-pandemic memory T cell response to SARS-CoV-2 is durable, broadly targeted, and cross-reactive to the hypermutated BA.2.86 variant. Cell host &amp; microbe. 2024, 32(2), 162-169.e3. <a href="https://doi.org/10.1016/j.chom.2023.12.003" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.chom.2023.12.003</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38211583/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10901529/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Jan-Stephan F Sanders, A Lianne Messchendorp, Rory D de Vries, Carla C Baan, Debbie van Baarle, Rob van Binnendijk, Dimitri A Diavatopoulos, Daryl Geers, Katharina S Schmitz, Corine H GeurtsvanKessel, Gerco den Hartog, Marcia M L Kho, Marion P G Koopmans, Renate G van der Molen, Ester B M Remmerswaal, Nynke Rots, Ron T Gansevoort, Frederike J Bemelman, Luuk B Hilbrands, Marlies E J Reinders, VACcination Immune Response Study (RECOVAC) Collaborators. Antibody and T-Cell Responses 6 Months After Coronavirus Disease 2019 Messenger RNA-1273 Vaccination in Patients With Chronic Kidney Disease, on Dialysis, or Living With a Kidney Transplant. Clinical infectious diseases. 2023, 76(3), e188-e199. <a href="https://doi.org/10.1093/cid/ciac557" target="_blank" rel="noopener noreferrer">DOI 10.1093/cid/ciac557</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35796536/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC9278186/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Maria Prendecki, Candice Clarke, Helena Edwards, Stacey McIntyre, Paige Mortimer, Sarah Gleeson, Paul Martin, Tina Thomson, Paul Randell, Anand Shah, Aran Singanayagam, Liz Lightstone, Alison Cox, Peter Kelleher, Michelle Willicombe, Stephen P McAdoo. Humoral and T-cell responses to SARS-CoV-2 vaccination in patients receiving immunosuppression. Annals of the rheumatic diseases. 2021, 80(10), 1322-1329. <a href="https://doi.org/10.1136/annrheumdis-2021-220626" target="_blank" rel="noopener noreferrer">DOI 10.1136/annrheumdis-2021-220626</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34362747/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8350975/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Eleanor Barnes, Carl S Goodyear, Michelle Willicombe, Charlotte Gaskell, Stefan Siebert, Thushan I de Silva, Sam M Murray, Daniel Rea, John A Snowden, Miles Carroll, Sarah Pirrie, Sarah J Bowden, Susanna J Dunachie, Alex Richter, Zixiang Lim, Jack Satsangi, Gordon Cook, Ann Pope, Ana Hughes, Molly Harrison, Sean H Lim, Paul Miller, Paul Klenerman, PITCH consortium, Neil Basu, Ashley Gilmour, Sophie Irwin, Georgina Meacham, Thomas Marjot, Stavros Dimitriadis, Peter Kelleher, Maria Prendecki, Candice Clarke, Paige Mortimer, Stacey McIntyre, Rachael Selby, Naomi Meardon, Dung Nguyen, Tom Tipton, Stephanie Longet, Stephen Laidlaw, Kim Orchard, Georgina Ireland, CONSENSUS, David Thomas, Pamela Kearns, Amanda Kirkham, Iain B McInnes, OCTAVE Collaborative Group. SARS-CoV-2-specific immune responses and clinical outcomes after COVID-19 vaccination in patients with immune-suppressive disease. Nature medicine. 2023, 29(7), 1760-1774. <a href="https://doi.org/10.1038/s41591-023-02414-4" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41591-023-02414-4</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37414897/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10353927/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Matthias Becker, Anne Cossmann, Karsten Lürken, Daniel Junker, Jens Gruber, Jennifer Juengling, Gema Morillas Ramos, Andrea Beigel, Eike Wrenger, Gerhard Lonnemann, Metodi V Stankov, Alexandra Dopfer-Jablonka, Philipp D Kaiser, Bjoern Traenkle, Ulrich Rothbauer, Gérard Krause, Nicole Schneiderhan-Marra, Monika Strengert, Alex Dulovic, Georg M N Behrens. Longitudinal cellular and humoral immune responses after triple BNT162b2 and fourth full-dose mRNA-1273 vaccination in haemodialysis patients. Frontiers in immunology. 2022, 13, 1004045. <a href="https://doi.org/10.3389/fimmu.2022.1004045" target="_blank" rel="noopener noreferrer">DOI 10.3389/fimmu.2022.1004045</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36275672/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC9582343/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Delphine Kemlin, Nicolas Gemander, Stéphanie Depickère, Véronique Olislagers, Daphnée Georges, Alexandra Waegemans, Pieter Pannus, Anne Lemy, Maria E Goossens, Isabelle Desombere, Johan Michiels, Marylène Vandevenne, Leo Heyndrickx, Kevin K Ariën, André Matagne, Margaret E Ackerman, Alain Le Moine, Arnaud Marchant. Humoral and cellular immune correlates of protection against COVID-19 in kidney transplant recipients. American journal of transplantation. 2023, 23(5), 649-658. <a href="https://doi.org/10.1016/j.ajt.2023.02.015" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ajt.2023.02.015</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36773936/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC9911984/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Reza Zonozi, Lucy C Walters, Aaron Shulkin, Vivek Naranbhai, Pravarut Nithagon, Gabriel Sauvage, Clarety Kaeske, Katherine Cosgrove, Anusha Nathan, Rhoda Tano-Menka, Alton C Gayton, Matthew A Getz, Fernando Senjobe, Daniel Worrall, A John Iafrate, Caroline Fromson, Sydney B Montesi, Deepak A Rao, Jeffrey A Sparks, Zachary S Wallace, Jocelyn R Farmer, Bruce D Walker, Richelle C Charles, Karen Laliberte, John L Niles, Gaurav D Gaiha. T cell responses to SARS-CoV-2 infection and vaccination are elevated in B cell deficiency and reduce risk of severe COVID-19. Science translational medicine. 2023, 15(724), eadh4529. <a href="https://doi.org/10.1126/scitranslmed.adh4529" target="_blank" rel="noopener noreferrer">DOI 10.1126/scitranslmed.adh4529</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38019932/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12949954/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Sebastian Weigang, Jonas Fuchs, Gert Zimmer, Daniel Schnepf, Lisa Kern, Julius Beer, Hendrik Luxenburger, Jakob Ankerhold, Valeria Falcone, Janine Kemming, Maike Hofmann, Robert Thimme, Christoph Neumann-Haefelin, Svenja Ulferts, Robert Grosse, Daniel Hornuss, Yakup Tanriver, Siegbert Rieg, Dirk Wagner, Daniela Huzly, Martin Schwemmle, Marcus Panning, Georg Kochs. Within-host evolution of SARS-CoV-2 in an immunosuppressed COVID-19 patient as a source of immune escape variants. Nature communications. 2021, 12(1), 6405. <a href="https://doi.org/10.1038/s41467-021-26602-3" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41467-021-26602-3</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34737266/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8568958/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Oksana V Stanevich, Evgeniia I Alekseeva, Maria Sergeeva, Artem V Fadeev, Kseniya S Komissarova, Anna A Ivanova, Tamara S Simakova, Kirill A Vasilyev, Anna-Polina Shurygina, Marina A Stukova, Ksenia R Safina, Elena R Nabieva, Sofya K Garushyants, Galya V Klink, Evgeny A Bakin, Jullia V Zabutova, Anastasia N Kholodnaia, Olga V Lukina, Irina A Skorokhod, Viktoria V Ryabchikova, Nadezhda V Medvedeva, Dmitry A Lioznov, Daria M Danilenko, Dmitriy M Chudakov, Andrey B Komissarov, Georgii A Bazykin. SARS-CoV-2 escape from cytotoxic T cells during long-term COVID-19. Nature communications. 2023, 14(1), 149. <a href="https://doi.org/10.1038/s41467-022-34033-x" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41467-022-34033-x</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36627290/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC9831376/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Akvile Chapman, Francis Berenbaum, Giuseppe Curigliano, Triantafyllos Pliakas, Aziz Sheikh, Sultan Abduljawad. Risk of Severe Outcomes From COVID-19 in Immunocompromised People During the Omicron Era: A Systematic Review and Meta-Analysis. Clinical therapeutics. 2025, 47(9), 770-787. <a href="https://doi.org/10.1016/j.clinthera.2025.07.006" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.clinthera.2025.07.006</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40850887/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Byron Smith, Sumi Nair, Hani Wadei, Martin Mai, Hasan Khamash, Carrie Schinstock, Yun Liang, Ahmed Abdelrheem, Walter Park, Andrew Badley, Mark D Stegall. Increased Mortality in Kidney Transplant Recipients During the Delta/Omicron Era of the COVID-19 Pandemic Despite Widespread Vaccination. Clinical transplantation. 2025, 39(1), e70071. <a href="https://doi.org/10.1111/ctr.70071" target="_blank" rel="noopener noreferrer">DOI 10.1111/ctr.70071</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39777936/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Olivier Epaulard, Cristina Nicoleta Ciurea, Umang Agrawal, Elisa Cordero, Mario Fernández-Ruiz, Laura Maria Francisca Kuijpers, Luciana Lepore, Maricar Malinis, Conor Moran, Daniel Pan, Rubeshkumar Polani Chandrasekar, Yael Shachor-Meyouhas, Varol Tunali, Paul Yonga, Saskia Bos, Xavier Charmetant, Milan Sonneveld, Paolo A Grossi, Zitta Barrella Harboe, Oriol Manuel, Blin Nagavci, Albert Vollaard. ESCMID/ESOT guidelines on vaccination of adult solid organ transplant recipients. Transplant international. 2026, 39, 17959. <a href="https://doi.org/10.3389/ti.2026.17959" target="_blank" rel="noopener noreferrer">DOI 10.3389/ti.2026.17959</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43249628/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13915580/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Ghady Haidar, Steven Thomas, Paul Loubet, Ross I Baker, Thomas Benfield, Jim Boonyaratanakornkit, Sasisopin Kiertiburanakul, Alfred H J Kim, Erin E Longbrake, Jean-Michel Molina, Roger Paredes, David Tucker, Alison Uriel, Julia Weinmann-Menke, Anastasia A Aksyuk, Lindsay E Clegg, Alexander Currie, Haitao Yang, Karin Flyrin, Michael Gibbs, Manish Shroff, John L Perez, Lee-Jah Chang, Taylor S Cohen, SUPERNOVA study group. Efficacy and safety of sipavibart for prevention of COVID-19 in individuals who are immunocompromised (SUPERNOVA): a randomised, controlled, double-blind, phase 3 trial. The Lancet. Infectious diseases. 2025, 25(7), 813-826. <a href="https://doi.org/10.1016/S1473-3099(24)00804-1" target="_blank" rel="noopener noreferrer">DOI 10.1016/S1473-3099(24)00804-1</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40015292/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Cameron R Wolfe, Jonathan Cohen, Kathryn Mahoney, Anna Holmes, Natalia Betancourt, Deepali Gupta, Kazima Tosh, Kristin Narayan, Ed Campanaro, Chloe Katz, Anne-Marie Phelan, Ilker Yalcin, Mark Wingertzahn, Pamela Hawn, Pete Schmidt, Yong Li, Myra Popejoy. Safety and Efficacy of Pemivibart, a Long-Acting Monoclonal Antibody, for Prevention of Symptomatic COVID-19: Interim Results From a Phase 3 Randomized Clinical Trial (CANOPY). Clinical infectious diseases. 2025, 81(3), 439-450. <a href="https://doi.org/10.1093/cid/ciaf265" target="_blank" rel="noopener noreferrer">DOI 10.1093/cid/ciaf265</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40410927/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12497959/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Pierre Giguère, Marie-Josée Deschenes, MacKenzie Van Loon, Stephanie Hoar, Todd Fairhead, Rinu Pazhekattu, Greg Knoll, Jolanta Karpinski, Namrata Parikh, Jessica McDougall, Michaeline McGuinty, Swapnil Hiremath. Management and Outcome of COVID-19 Infection Using Nirmatrelvir/Ritonavir in Kidney Transplant Patients. Clinical journal of the American Society of Nephrology. 2023, 18(7), 913-919. <a href="https://doi.org/10.2215/CJN.0000000000000186" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.0000000000000186</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37099447/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10356141/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Arnaud Devresse, Sébastien Briol, Julien De Greef, Florian Lemaitre, Lidvine Boland, Vincent Haufroid, Anais Scohy, Benoit Kabamba, Jean Cyr Yombi, Leila Belkhir, Tom Darius, Antoine Buemi, Kristell De Potter, Rebecca Mantegazza, Bertrand Bearzatto, Eric Goffin, Nada Kanaan. Safety, Efficacy, and Relapse of Nirmatrelvir-Ritonavir in Kidney Transplant Recipients Infected With SARS-CoV-2. Kidney international reports. 2022, 7(11), 2356-2363. <a href="https://doi.org/10.1016/j.ekir.2022.08.026" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2022.08.026</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36060621/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC9420244/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
</ol>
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
    'log_prefix' => 'add_sars-cov-2-unik-t-lymfocytom-hla-transplantacia-dialyza_article',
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
