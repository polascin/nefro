<?php

// Odborný článok: vcasny-zachyt-ici-aki-inhibitory-kontrolnych-bodov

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
    'title'        => 'Akútne poškodenie obličiek pri liečbe inhibítormi imunitných kontrolných bodov: včasný záchyt, biopsia a návrat k liečbe',
    'slug'         => 'vcasny-zachyt-ici-aki-inhibitory-kontrolnych-bodov',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Pri nefritíde vyvolanej inhibítormi kontrolných bodov rozhoduje čas: začatie kortikosteroidov do troch dní súviselo s vyššou šancou na obnovu funkcie obličiek. Moč ani krv však diagnózu samy nepotvrdia.',
    'content'      => <<<'HTML'
<p>Pacient liečený inhibítorom imunitných kontrolných bodov (ICI, <em>immune checkpoint inhibitor</em>) príde na plánovanú infúziu, cíti sa dobre a jeho sérový kreatinín je o polovicu vyšší než pred mesiacom. Táto nenápadná situácia je najčastejším začiatkom obličkovej komplikácie imunoterapie. Od rýchlosti, s akou ju onkológ a nefrológ rozlúštia, závisí funkcia obličiek aj ďalšia protinádorová liečba.</p>
<p>V najväčšej medzinárodnej kohorte so 429 pacientmi sa funkcia obličiek obnovila u 64,3 % z nich. Ak sa kortikosteroidy začali podávať do troch dní od diagnózy, šanca na obnovu bola približne dvojnásobná oproti neskoršiemu začiatku (upravený pomer šancí [OR] 2,09; 95 % interval spoľahlivosti [IS] 1,16 až 3,79) [1]. Ide o observačný údaj, zhoduje sa s ním však aj konsenzus 34. konferencie ADQI (<em>Acute Disease Quality Initiative</em>) z roku 2026 [2].</p>
<figure>
<a href="img/vcasny-zachyt-ici-aki-inhibitory-kontrolnych-bodov.webp" rel="noopener noreferrer" target="_blank"><img src="img/vcasny-zachyt-ici-aki-inhibitory-kontrolnych-bodov.webp" alt="Prierez obličkovým tkanivom s tubulmi obklopenými svietiacimi T-lymfocytmi, znázornenie zápalu interstícia pri imunoterapii nádorov." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna k tubulointersticiálnej nefritíde pri imunoterapii. Nejde o histologickú snímku konkrétneho pacienta.</figcaption>
</figure>
<h2>Ako často sa komplikácia vyskytuje</h2>
<p>Treba rozlišovať dva pojmy. Akútne poškodenie obličiek (AKI) z akejkoľvek príčiny postihne podľa observačných údajov až 20 % pacientov liečených ICI. Poškodenie, ktoré spôsobila samotná imunoterapia (ICI-AKI), sa udáva približne u 2 až 5 % [2]. Väčšina vzostupov kreatinínu u onkologického pacienta má teda inú príčinu: hypovolémiu, sepsu, obštrukciu, kontrastnú látku alebo inú nefrotoxickú liečbu.</p>
<p>Odhady sa líšia podľa definície a populácie. Metaanalýza 16 štúdií s 10 726 pacientmi vypočítala ročnú incidenciu ICI-AKI 1,4 % (95 % IS 1,0 až 2,1 %) [3], novšia analýza 21 štúdií so 60 799 pacientmi 2,61 % (95 % IS 1,95 až 3,28 %) [4]. Pre jedného pacienta je riziko malé. Pri rozšírenom používaní imunoterapie sa s ním však stretne každé nefrologické pracovisko.</p>
<h2>Čo sa v obličke deje</h2>
<p>Protilátky proti CTLA-4, PD-1 a PD-L1 rušia brzdu, ktorou nádor tlmí T-lymfocyty. Tá istá brzda chráni aj zdravé tkanivá. V obličke je výsledkom najčastejšie akútna tubulointersticiálna nefritída, ktorú konsenzus ADQI uvádza v 80 až 90 % biopsií [2]. V kohorte 429 pacientov ju potvrdilo 125 zo 151 biopsií (82,7 %) [1], v staršej kohorte bola hlavným nálezom u 93 % zo 60 bioptovaných [5].</p>
<p>Predpokladá sa niekoľko mechanizmov: strata tolerancie voči vlastným antigénom, reaktivácia T-lymfocytov, ktoré boli predtým senzibilizované liekom, a miestna tvorba cytokínov. S liekovou hypotézou je v súlade súvislosť s inhibítormi protónovej pumpy (IPP). Pravdepodobná je, v ľudskej obličke však nie je priamo dokázaná.</p>
<p>Menej časté sú glomerulové ochorenia, na ktoré treba myslieť pri výraznej proteinúrii alebo aktívnom močovom sedimente. Opísané sú aj elektrolytové poruchy [6].</p>
<p>Systematický prehľad biopticky potvrdených glomerulových ochorení pri ICI našiel najčastejšie pauciimunitnú glomerulonefritídu a renálnu vaskulitídu (27 %), podocytopatie (24 %) a C3 glomerulonefritídu (11 %). U 41 % pacientov bola súčasne prítomná intersticiálna nefritída. Náhradu funkcie obličiek potrebovalo 25 % pacientov a 19 % zostalo od dialýzy závislých [7]. Ide o súbor publikovaných prípadov, takže ťažké priebehy v ňom môžu byť nadmerne zastúpené. Pre prax z neho vyplýva, že hematúria s rýchlym poklesom filtrácie alebo nefrotická proteinúria patria medzi najsilnejšie dôvody na biopsiu.</p>
<h2>Nielen kreatinín: sodík, draslík a vápnik</h2>
<p>Imunoterapia mení aj vnútorné prostredie. Metaanalýza randomizovaných štúdií pri pokročilom nemalobunkovom karcinóme pľúc zistila hyponatriémiu u 8,7 % pacientov liečených ICI a u 4,9 % v kontrolných ramenách s chemoterapiou (pomer rizík 1,78; 95 % IS 1,12 až 2,80). Hypokaliémia sa vyskytla u 10,4 % oproti 5,9 % (pomer rizík 1,62; 95 % IS 1,30 až 2,02) [8].</p>
<p>Najčastejšou príčinou hyponatriémie je syndróm neprimeranej antidiurézy. Endokrinné príčiny sú zriedkavé, ale nebezpečné, preto pri hypotenzii, únave a hyponatriémii treba vyšetriť kortizol a funkciu štítnej žľazy. Hypokaliémia môže upozorniť na proximálnu alebo distálnu renálnu tubulovú acidózu. Hyperkalciémia môže súvisieť s tvorbou peptidu podobného parathormónu, s granulomatóznou reakciou podobnou sarkoidóze alebo s rýchlou progresiou nádoru [9]. Metabolická acidóza s normálnou aniónovou medzerou pri iba mierne zvýšenom kreatiníne preto nie je vedľajší nález.</p>
<h2>Kto má vyššie riziko</h2>
<p>Dve veľké multicentrické štúdie sa zhodujú v dvoch faktoroch: nižšia východisková glomerulová filtrácia a užívanie IPP [1, 5]. Staršia z nich pridáva kombinovanú liečbu dvoma ICI [5], novšia mimoobličkové imunitne podmienené nežiaduce udalosti [1]. Kolitída, tyreoiditída alebo kožná reakcia by teda mali zvýšiť pozornosť aj pri kontrole kreatinínu.</p>
<p>Metaanalýza 14 štúdií s 12 694 pacientmi potvrdila súvislosť IPP s ICI-AKI (OR 1,84; 95 % IS 1,16 až 2,90) [10]. Príčinnosť to nedokazuje. Pacienti s IPP bývajú chorľavejší a užívajú viac liekov. Prehodnotiť potrebu IPP pred začatím imunoterapie je napriek tomu rozumný krok s malým rizikom, ak pacient nemá jasnú indikáciu, napríklad nedávne krvácanie do tráviaceho traktu.</p>
<h2>Kedy na komplikáciu myslieť</h2>
<p>Medián času od začatia ICI po vznik AKI bol 16 týždňov (medzikvartilové rozpätie 8 až 32), no 11,4 % prípadov vzniklo po viac ako roku. Od poslednej infúzie uplynuli v mediáne tri týždne [1]. Dlhý odstup od začiatku liečby teda diagnózu nevylučuje. Kohorta zachytila najmä závažnejšie prípady: 48,5 % pacientov malo 3. štádium AKI a 7,7 % potrebovalo dialýzu [1].</p>
<p>Záludný je najmä pomalý vzostup. Onkológ Apar Kishor Ganti z Nebrasky v rozhovore pre Medscape opisuje kreatinín, ktorý v postupných kontrolách stúpne z 1,1 na 1,3, potom na 1,5 a napokon na 1,6 mg/dl. Žiadny z týchto krokov sám osebe nepôsobí alarmujúco, za tri mesiace však ide o vzostup takmer o polovicu [11]. V prepočte je to približne z 97 na 141 µmol/l. Pri každej infúzii preto treba výsledok porovnať s hodnotou pred liečbou a pri kumulatívnom vzostupe osloviť nefrológa bez čakania na ďalší cyklus. Komplikácia sa môže objaviť aj po ukončení imunoterapie [11].</p>
<p>Močový nález pomáha menej, než by sme čakali:</p>
<ul>
<li>pyúriu malo 57,8 % pacientov,</li>
<li>pomer bielkoviny ku kreatinínu v moči aspoň 0,3 g/g malo 61,7 %,</li>
<li>krv v moči aspoň na jeden kríž malo 39,7 %,</li>
<li>eozinofíliu v krvi aspoň 500 buniek/µl malo 16,5 % [1].</li>
</ul>
<p>Uvedené podiely zodpovedajú oprave článku z roku 2023, ktorá zmenila pôvodné údaje o pyúrii a proteinúrii. Normálny močový sediment ICI-AKI nevylučuje a pyúria ju nepotvrdzuje. ADQI to zhŕňa jednoznačne: žiadny klinický znak spoľahlivo neodlíši ICI-AKI od iných príčin [2].</p>
<h2>Úskalia kreatinínu u onkologického pacienta</h2>
<p>Bežné rovnice na odhad glomerulovej filtrácie vznikli v populáciách bez nádorového ochorenia. Pri úbytku svalstva kreatinín filtráciu nadhodnocuje, takže pacient s hodnotou v referenčnom rozmedzí môže mať významne zníženú funkciu. Prehľad venovaný tejto otázke odporúča v bežnej praxi rovnice CKD-EPI s kreatinínom alebo cystatínom C a pri hraničných rozhodnutiach o liečbe meranú filtráciu [12].</p>
<p>Ani cystatín C nie je bezchybný. Jeho hladinu ovplyvňujú kortikosteroidy, zápal a funkcia štítnej žľazy, teda okolnosti, ktoré sa pri imunoterapii často stretnú. Navyše niektoré protinádorové lieky, napríklad inhibítory tyrozínkináz, tlmia tubulovú sekréciu kreatinínu a zvyšujú jeho hladinu bez poklesu filtrácie. Pred podaním vysokých dávok kortikosteroidov sa preto oplatí overiť, či ide o skutočné poškodenie. V neustálenom stave neplatí žiadna rovnica eGFR a rozhoduje vývoj hodnôt.</p>
<h2>Prvých 48 hodín</h2>
<p>Nasledujúci postup je praktickým zhrnutím citovaných prác a bežnej diagnostiky AKI, nie doslovným prepisom jedného odporúčania.</p>
<ol>
<li><strong>Overiť vzostup.</strong> Porovnať kreatinín s hodnotou pred začatím imunoterapie, nielen s poslednou kontrolou. Pri strate svalovej hmoty môže aj „normálna“ hodnota znamenať výrazný pokles filtrácie.</li>
<li><strong>Vylúčiť bežné príčiny.</strong> Zhodnotiť objemový stav, krvný tlak, infekciu a kontrastnú látku a urobiť ultrasonografiu na vylúčenie obštrukcie.</li>
<li><strong>Vyšetriť moč.</strong> Sediment, albuminúriu a proteinúriu, pri podozrení na glomerulové ochorenie aj príslušnú sérológiu.</li>
<li><strong>Prejsť lieky.</strong> Prerušiť lieky, ktoré vyvolávajú tubulointersticiálnu nefritídu, najmä IPP, nesteroidové antiflogistiká a podozrivé antibiotiká, ak to klinický stav dovoľuje.</li>
<li><strong>Dohodnúť sa s onkológom.</strong> Rozhodnúť o odložení ďalšej dávky ICI a posúdiť iné podozrivé protinádorové lieky, napríklad cisplatinu, pemetrexed alebo inhibítory VEGF.</li>
<li><strong>Zvážiť biopsiu skôr, ako sa rozbehne dlhá liečba.</strong></li>
</ol>
<h2>Biopsia alebo empirická liečba</h2>
<p>Biopsia obličky zostáva zlatým štandardom [2, 6]. V kohorte 429 pacientov ju však podstúpilo iba 151, teda približne tretina [1]. Dôvody sú zrozumiteľné: antikoagulácia, trombocytopénia, jediná oblička po nefrektómii alebo celkový stav.</p>
<p>Najväčší význam má vtedy, keď jej výsledok zmení liečbu. Platí to pri súbežnom podávaní iného nefrotoxického lieku, pri výraznej proteinúrii, pri podozrení na glomerulonefritídu a pri zlyhaní kortikosteroidov. Cena omylu je dvojstranná. Zbytočné vysoké dávky kortikosteroidov prinášajú infekcie a hyperglykémiu a mylné označenie za ICI-AKI môže pacienta pripraviť o účinnú onkologickú liečbu. Čakanie na biopsiu zasa nesmie znamenať stratu dní. Pri vysokej pravdepodobnosti nefritídy a nedostupnej biopsii je empirické začatie liečby obhájiteľné.</p>
<h2>Biomarkery: sľubné, ale nie pre rutinu</h2>
<p>Najďalej pokročil močový chemokín CXCL9, ktorý priťahuje aktivované T-lymfocyty. V multicentrickej práci rozlíšil biopticky potvrdenú intersticiálnu nefritídu od iných foriem AKI s plochou pod krivkou 0,84 [13]. Ďalšia štúdia s overením v španielskej kohorte uviedla hodnotu 0,83 (95 % IS 0,74 až 0,92), kým TNF-α dosiahol iba 0,63 [14].</p>
<p>Zhoda dvoch nezávislých prác je povzbudivá. Chýba však jednotná metóda merania, všeobecne prijatá rozhodovacia hranica a štúdia, ktorá by ukázala, že liečba riadená biomarkerom zlepší výsledok pacienta. ADQI preto močové, krvné ani zobrazovacie biomarkery do bežnej praxe zatiaľ neodporúča [2].</p>
<p>Zobrazovacie metódy zatiaľ očakávania nesplnili. V biopticky overenom súbore 32 hodnotených pacientov sa vychytávanie fluórdeoxyglukózy v obličkách medzi intersticiálnou nefritídou, inou príčinou AKI a kontrolami významne nelíšilo [15]. S intersticiálnou nefritídou bolo iba päť pacientov, takže štúdia mohla menší rozdiel prehliadnuť. Zvýšené vychytávanie na onkologickom PET/CT však diagnózu nenahradí.</p>
<h2>Kortikosteroidy: včas, no nie zbytočne dlho</h2>
<p>Liečba kortikosteroidmi do 14 dní od diagnózy súvisela s vyššou šancou na obnovu funkcie obličiek (upravený OR 2,64; 95 % IS 1,58 až 4,41) [1]. Rovnakým smerom ukazuje metaanalýza (OR 1,82; 95 % IS 1,17 až 2,83), ktorá nenašla dodatočný prínos z kombinácie vnútrožilového a perorálneho podania [3]. Randomizovaná štúdia chýba. Výsledok môže skresľovať to, že skorú liečbu dostali pacienti s rýchlejšie rozpoznanou alebo typickejšou nefritídou.</p>
<p>Medián úvodnej dávky v kohorte bol 60 mg prednizónu alebo jeho ekvivalentu denne a medián trvania 41 dní [1]. Je to opis praxe, nie dôkaz optimálnej dávky. Americká onkologická spoločnosť (ASCO) vo všeobecnosti odporúča pri toxicite 3. stupňa prerušiť ICI, začať vysoké dávky kortikosteroidov a znižovať ich počas najmenej 4 až 6 týždňov [16]. Európska spoločnosť ESMO má vlastné odporúčanie s postupom podľa orgánov [17].</p>
<p>O dĺžke liečby sa vedie diskusia. V kohorte 165 pacientov sa recidíva ICI-AKI alebo úmrtie do 30 dní po skončení kortikosteroidov vyskytli u 8,9 % pacientov s liečbou do 28 dní a u 11 % s liečbou 29 až 84 dní (p = 0,90) [18]. Kratší režim teda môže byť bezpečný, päť a dvanásť udalostí však na dôkaz rovnocennosti nestačí. ADQI považuje optimálnu dávku aj trvanie za neisté [2].</p>
<p>Ak kreatinín po primeranej liečbe neklesá, treba sa vrátiť k diagnóze a biopsiu doplniť, ak sa ešte neurobila. Liečba šetriaca kortikosteroidy sa pri závislosti od nich alebo pri rezistencii používa [19], opiera sa však o malé súbory a patrí na pracovisko so skúsenosťami.</p>
<h3>Infliximab pri závislosti od kortikosteroidov alebo ťažkom priebehu</h3>
<p>Najviac údajov je o infliximabe. V prvom súbore desiatich pacientov s recidívou alebo nedostatočnou odpoveďou sa funkcia obličiek úplne obnovila u štyroch, čiastočne u štyroch a u dvoch sa nezlepšila [20]. Novšia práca porovnala 28 pacientov liečených kortikosteroidmi s infliximabom a 27 liečených iba kortikosteroidmi, všetkých s 3. alebo 4. stupňom postihnutia. Podanie infliximabu do 30 dní od začiatku kortikosteroidov súviselo s rýchlejšou odpoveďou obličiek, prežívanie bez progresie nádoru sa nelíšilo. Dlhšie trvanie odpovede sa po úprave o ďalšie faktory nepotvrdilo [21].</p>
<p>Ani jedna z týchto prác nebola randomizovaná. Infliximab je v tejto indikácii použitím mimo schválených indikácií a pred podaním treba vylúčiť aktívnu infekciu, najmä tuberkulózu a hepatitídu B. Rozhodnutie patrí do spoločného posúdenia onkológa a nefrológa.</p>
<h2>Obnova funkcie a prognóza</h2>
<p>Funkcia obličiek sa obnovila u 90,9 % pacientov s 1. štádiom AKI, u 70,8 % s 2. štádiom a u 50,0 % s 3. štádiom, v mediáne po siedmich týždňoch [1]. Priaznivejší výsledok mali pacienti, ktorí súčasne užívali liek vyvolávajúci tubulointersticiálnu nefritídu [1, 5]. Možno preto, že jeho vysadením sa odstránila časť príčiny.</p>
<p>V staršej kohorte súviselo nezotavenie funkcie obličiek s vyššou mortalitou [5]. Podľa metaanalýzy zameranej na IPP prešla ICI-AKI do chronickej choroby obličiek (CKD) u 32 % pacientov [10]. Pacient po ICI-AKI preto potrebuje nefrologickú kontrolu aj po normalizácii kreatinínu, s vyšetrením eGFR a albuminúrie.</p>
<h2>Možno sa k imunoterapii vrátiť?</h2>
<p>U vybraných pacientov áno. V kohorte 429 pacientov sa k ICI vrátilo 121 a recidívu malo 20 z nich (16,5 %), v mediáne po desiatich týždňoch. Prežívanie sa medzi pacientmi, ktorí liečbu obnovili, a ostatnými nelíšilo [1]. Metaanalýzy uvádzajú recidívu v 18,0 % [3] a 14,07 % prípadov [4]. ADQI hovorí o menej ako 20 % a opatrný návrat k liečbe u vybraných pacientov podporuje [2].</p>
<p>Čísla treba čítať s vedomím výberu. K liečbe sa častejšie vracali pacienti s ľahším priebehom a zotavenou funkciou [1]. Riziko recidívy po ťažkej AKI s dialýzou tak môže byť podhodnotené. Rozhodnutie závisí od odpovede nádoru, dostupnosti inej liečby, závažnosti prvej epizódy, stupňa zotavenia a pacientových priorít. Rozumnou podmienkou je vysadený IPP, ak nie je nevyhnutný, a častejšie kontroly kreatinínu v prvých mesiacoch.</p>
<h2>Osobitné skupiny</h2>
<h3>Príjemcovia transplantovanej obličky</h3>
<p>Tu je riziko iného rádu. Metaanalýza individuálnych údajov 343 príjemcov orgánov, z ktorých 70,9 % malo transplantovanú obličku, zistila do jedného roka akútnu rejekciu u 36,2 % a stratu štepu u 18,4 %. Objektívnu odpoveď nádoru dosiahlo 31,6 % pacientov, pri kožnom skvamocelulárnom karcinóme 61,0 %. Udržiavacia liečba inhibítorom mTOR s kortikosteroidom súvisela s nižším rizikom rejekcie (pomer hazardov 0,30; 95 % IS 0,14 až 0,63) [22].</p>
<p>Vo francúzskej kohorte 34 príjemcov obličky vznikla biopticky potvrdená rejekcia u 26,5 %, v mediáne po 52 dňoch, a o štep prišlo 15 % pacientov [23]. Vzostup kreatinínu po začatí ICI je preto u transplantovaného pacienta až do dokázania opaku podozrením na rejekciu. Pacient musí vopred vedieť, že môže prísť o štep.</p>
<h3>Pacienti liečení dialýzou a s pokročilou CKD</h3>
<p>Dialyzovaní pacienti boli z registračných štúdií vylúčení. V sérii 19 dialyzovaných pacientov s bežným dávkovaním ICI malo imunitne podmienenú nežiaducu udalosť 32 % a udalosť 3. až 4. stupňa 11 % pacientov [24]. Súbor je primalý na záver o bezpečnosti, neposkytuje však dôvod imunoterapiu pre dialýzu automaticky odmietnuť. Pri pokročilej CKD bez dialýzy treba s pacientom otvorene hovoriť o tom, že aj čiastočne vratná epizóda môže dialýzu urýchliť.</p>
<h2>Čo si z toho odniesť do praxe</h2>
<ul>
<li>Pred prvou dávkou ICI poznať východiskový kreatinín, eGFR a močový nález a prehodnotiť potrebu IPP a nesteroidových antiflogistík.</li>
<li>Kreatinín kontrolovať pred každou infúziou a porovnávať ho s východiskovou hodnotou.</li>
<li>Pri vzostupe najprv hľadať bežné príčiny, no nefrológa prizvať v priebehu hodín až dní, nie po ďalšom cykle.</li>
<li>Normálny močový nález nepovažovať za dôkaz proti nefritíde.</li>
<li>Pri pravdepodobnej ICI-AKI liečbu kortikosteroidmi neodkladať, dlhý režim však nepredlžovať bez dôvodu.</li>
<li>O návrate k imunoterapii rozhodovať spoločne s onkológom a pacientom po zhodnotení obnovy funkcie.</li>
</ul>
<h2>Hranice dôkazov</h2>
<p>Takmer všetky údaje o liečbe pochádzajú z retrospektívnych kohort. V nich diagnózu často stanovil ošetrujúci lekár bez biopsie, takže medzi prípadmi ICI-AKI môžu byť aj iné príčiny. Čas začatia kortikosteroidov nebol pridelený náhodne. Metaanalýzy spájajú práce s rozdielnymi definíciami AKI aj obnovy funkcie. Pri konsenze ADQI sme mali k dispozícii abstrakt, nie plné znenie všetkých jeho výrokov.</p>
<p>Prednosť potrebujú tri otázky: aká dávka a dĺžka kortikosteroidov postačuje, či CXCL9 dokáže u časti pacientov nahradiť biopsiu a kto sa môže k imunoterapii vrátiť s prijateľným rizikom.</p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=vzostup-kreatininu-imunitne-kontrolne-body">Vzostup kreatinínu počas liečby inhibítormi imunitných kontrolných bodov</a></li>
<li><a href="article.php?slug=postkongres-eha-asco-2026-onkonefrologia">Onkonefrológia po kongresoch EHA a ASCO 2026</a></li>
</ul>
<h2>Zdroje</h2>
<ol>
<li><small><em>Shruti Gupta, Samuel A P Short, Meghan E Sise, Jason M Prosek, Sethu M Madhavan, Maria Jose Soler, Marlies Ostermann, Sandra M Herrmann, Ala Abudayyeh, Shuchi Anand, Ilya Glezerman, Shveta S Motwani, Naoka Murakami, Rimda Wanchoo, David I Ortiz-Melo, Arash Rashidi, Ben Sprangers, Vikram Aggarwal, A Bilal Malik, Sebastian Loew, Christopher A Carlos, Wei-Ting Chang, Pazit Beckerman, Zain Mithani, Chintan V Shah, Amanda D Renaghan, Sophie De Seigneux, Luca Campedel, Abhijat Kitchlu, Daniel Sanghoon Shin, Sunil Rangarajan, Priya Deshpande, Gaia Coppock, Mark Eijgelsheim, Harish Seethapathy, Meghan D Lee, Ian A Strohbehn, Dwight H Owen, Marium Husain, Clara Garcia-Carro, Sheila Bermejo, Nuttha Lumlertgul, Nina Seylanova, Lucy Flanders, Busra Isik, Omar Mamlouk, Jamie S Lin, Pablo Garcia, Aydin Kaghazchi, Yuriy Khanin, Sheru K Kansal, Els Wauters, Sunandana Chandra, Kai M Schmidt-Ott, Raymond K Hsu, Maria C Tio, Suraj Sarvode Mothi, Harkarandeep Singh, Deborah Schrag, Kenar D Jhaveri, Kerry L Reynolds, Frank B Cortazar, David E Leaf, ICPi-AKI Consortium Investigators. Acute kidney injury in patients treated with immune checkpoint inhibitors. Journal for immunotherapy of cancer. 2021, 9(10), e003467. <a href="https://doi.org/10.1136/jitc-2021-003467" target="_blank" rel="noopener noreferrer">DOI 10.1136/jitc-2021-003467</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34625513/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8496384/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://jitc.bmj.com/lookup/doi/10.1136/jitc-2021-003467" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Shruti Gupta, Roberta Fenoglio, Naoka Murakami, Elad Sharon, Sandra M Herrmann, Biruh T Workeneh, Dario Roccatello, Jack A Blau, Marlies Ostermann, Claudio Ronco, Amanda DeMauro Renaghan, Mitchell H Rosner, David E Leaf, on behalf of the ADQI Conference Participants. Immune Checkpoint Inhibitor-Associated Acute Kidney Injury: A Report from the 34th Acute Disease Quality Initiative (ADQI) Consensus Conference. Journal of the American Society of Nephrology. 2026, 37(10), 2329-2344. <a href="https://doi.org/10.1681/ASN.0000001232" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.0000001232</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42536415/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13641466/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://www.ovid.com/10.1681/ASN.0000001232" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Cheng-Wei Ho, Nai-Wen Kang, Tzu-Hsuan Yeh, Min-Hsiang Chuang, Wen-Wen Tsai, Hsien-Yi Wang, Vin-Cent Wu, Heng-Chih Pan, Jui-Yi Chen. Immune checkpoint inhibitors-associated acute kidney injury: a systematic review and meta-analysis of incidence, kidney recovery, and recurrent risk. Cancer immunology, immunotherapy. 2025, 74(10), 324. <a href="https://doi.org/10.1007/s00262-025-04147-4" target="_blank" rel="noopener noreferrer">DOI 10.1007/s00262-025-04147-4</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41026215/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12484524/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://link.springer.com/10.1007/s00262-025-04147-4" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Danyang Zhang, Xia Gu, Danyang Li, Yue Yang, Wenge Li. Evolving epidemiology and improving safety of rechallenge in immune checkpoint inhibitor-associated acute kidney injury: an updated meta-analysis. Frontiers in immunology. 2026, 17, 1777744. <a href="https://doi.org/10.3389/fimmu.2026.1777744" target="_blank" rel="noopener noreferrer">DOI 10.3389/fimmu.2026.1777744</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41816339/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12971670/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://www.frontiersin.org/articles/10.3389/fimmu.2026.1777744/full" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Frank B Cortazar, Zoe A Kibbelaar, Ilya G Glezerman, Ala Abudayyeh, Omar Mamlouk, Shveta S Motwani, Naoka Murakami, Sandra M Herrmann, Sandhya Manohar, Anushree C Shirali, Abhijat Kitchlu, Shayan Shirazian, Amer Assal, Anitha Vijayan, Amanda DeMauro Renaghan, David I Ortiz-Melo, Sunil Rangarajan, A Bilal Malik, Jonathan J Hogan, Alex R Dinh, Daniel Sanghoon Shin, Kristen A Marrone, Zain Mithani, Douglas B Johnson, Afrooz Hosseini, Deekchha Uprety, Shreyak Sharma, Shruti Gupta, Kerry L Reynolds, Meghan E Sise, David E Leaf. Clinical Features and Outcomes of Immune Checkpoint Inhibitor-Associated AKI: A Multicenter Study. Journal of the American Society of Nephrology. 2020, 31(2), 435-446. <a href="https://doi.org/10.1681/ASN.2019070676" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.2019070676</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31896554/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC7003302/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://www.ovid.com/10.1681/ASN.2019070676" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Sandra M Herrmann, Ala Abudayyeh, Shruti Gupta, Prakash Gudsoorkar, Nattawat Klomjit, Shveta S Motwani, Sabine Karam, Verônica T Costa E Silva, Sheikh B Khalid, Shuchi Anand, Jaya Kala, David E Leaf, Naoka Murakami, Arash Rashidi, Rimda Wanchoo, Abhijat Kitchlu. Diagnosis and management of immune checkpoint inhibitor-associated nephrotoxicity: a position statement from the American Society of Onco-nephrology. Kidney international. 2025, 107(1), 21-32. <a href="https://doi.org/10.1016/j.kint.2024.09.017" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2024.09.017</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39455026/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253824007245" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Abhijat Kitchlu, Kenar D Jhaveri, Shikha Wadhwani, Priya Deshpande, Ziv Harel, Teruko Kishibe, Kammi Henriksen, Rimda Wanchoo. A Systematic Review of Immune Checkpoint Inhibitor-Associated Glomerular Disease. Kidney international reports. 2021, 6(1), 66-77. <a href="https://doi.org/10.1016/j.ekir.2020.10.002" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2020.10.002</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33426386/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC7783581/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2468024920316405" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Luca Cantini, Filippo Merloni, Silvia Rinaldi, Edoardo Lenci, Giulia Marcantognini, Tania Meletani, Ilaria Fiordoliva, Francesca Morgese, Mariangela Torniai, Giulia Ricci, Riccardo Giampieri, Rossana Berardi. Electrolyte disorders in advanced non-small cell lung cancer patients treated with immune check-point inhibitors: A systematic review and meta-analysis. Critical reviews in oncology/hematology. 2020, 151, 102974. <a href="https://doi.org/10.1016/j.critrevonc.2020.102974" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.critrevonc.2020.102974</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32416348/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S1040842820301128" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Nupur N Uppal, Biruh T Workeneh, Helbert Rondon-Berrios, Kenar D Jhaveri. Electrolyte and Acid-Base Disorders Associated with Cancer Immunotherapy. Clinical journal of the American Society of Nephrology. 2022, 17(6), 922-933. <a href="https://doi.org/10.2215/CJN.14671121" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.14671121</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35063968/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC9269647/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://www.ovid.com/10.2215/CJN.14671121" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Arjunmohan Mohan, Pajaree Krisanapan, Supawit Tangpanithandee, Charat Thongprayoon, Swetha Rani Kanduri, Wisit Cheungpasitporn, Sandra M Herrmann. Association of Proton Pump Inhibitor Use and Immune Checkpoint Inhibitor-Mediated Acute Kidney Injury: A Meta-Analysis and a Review of Related Outcomes. American journal of nephrology. 2024, 55(4), 439-449. <a href="https://doi.org/10.1159/000538274" target="_blank" rel="noopener noreferrer">DOI 10.1159/000538274</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38471492/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11870660/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://karger.com/article/doi/10.1159/000538274" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Keith Mulvihill, rozhovor s Aparom Kishorom Gantim. Q&A: Catching ICI-Induced Kidney Damage Early. Medscape, 24. 11. 2026. Sekundárny zdroj. <a href="https://www.medscape.com/viewarticle/q-catching-ici-induced-kidney-damage-early-2026a10019q7" target="_blank" rel="noopener noreferrer">Medscape</a></em></small></li>
<li><small><em>Sophie E Claudel, Malini Gandhi, Ankit B Patel, Ashish Verma. Estimating kidney function in patients with cancer: A narrative review. Acta physiologica. 2023, 238(2), e13977. <a href="https://doi.org/10.1111/apha.13977" target="_blank" rel="noopener noreferrer">DOI 10.1111/apha.13977</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37057998/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11839183/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/apha.13977" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Shruti Gupta, Kavita Mistry, Firasat M Alikhan, Sherley M Mejia, Sagar Sadarangani, Andrew Cao, Sophia L Wells, Emma Koval, Cathleen Liang, Jessica L Ortega, Leyre Zubiri, Joie Sun, Aleigha R Lawless, Alexa C Peterkin, Isabela J Kernin, Roya Best, Thomas J Otten, Karla Sofia Yamada, Wassim Obeid, Ryan Sullivan, Harriet Kluger, Elizabeth I Buchbinder, Kerry L Reynolds, Alexandra-Chloé Villani, Chirag R Parikh, Dennis G Moledina, Meghan E Sise. Urinary C-X-C-motif ligand 9 (CXCL9) in immune checkpoint inhibitor-associated acute interstitial nephritis. Kidney international. 2025, 108(3), 491-496. <a href="https://doi.org/10.1016/j.kint.2025.05.029" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2025.05.029</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40578686/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12341002/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253825004892" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Coraima Claudia Nava Chavez, Sheila Bermejo, Victor Cuenca Narvaez, Omar Al Refai, Gurparneet Kaur Sohi, Callen Giesen, Lisa Kottschade, Svetomir N Markovic, Nelson Leung, John C Lieske, Maria Jose Soler, Sandra M Herrmann. Urinary CXCL-9 outperforms TNF-α for non-invasive diagnosis of immune checkpoint inhibitor-associated acute interstitial nephritis. Nephrology, dialysis, transplantation. 2026, 41(8), 1457-1466. <a href="https://doi.org/10.1093/ndt/gfag016" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfag016</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41642247/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/ndt/article/41/8/1457/8465384" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Rafaella Maria da Cunha Lyrio, Victor D Cuenca Narvaez, Coraima Claudia Nava Chavez, Omar Al Refai, Michael Bold, Nelson Leung, Sandra M Herrmann. F18-FDG PET-CT in immune checkpoint inhibitor-associated acute interstitial nephritis: what is the diagnostic value? Clinical kidney journal. 2026, 19(3), sfag042. <a href="https://doi.org/10.1093/ckj/sfag042" target="_blank" rel="noopener noreferrer">DOI 10.1093/ckj/sfag042</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41877892/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13006872/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://academic.oup.com/ckj/article/doi/10.1093/ckj/sfag042/8475373" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Bryan J Schneider, Jarushka Naidoo, Bianca D Santomasso, Christina Lacchetti, Sherry Adkins, Milan Anadkat, Michael B Atkins, Kelly J Brassil, Jeffrey M Caterino, Ian Chau, Marianne J Davies, Marc S Ernstoff, Leslie Fecher, Monalisa Ghosh, Ishmael Jaiyesimi, Jennifer S Mammen, Aung Naing, Loretta J Nastoupil, Tanyanika Phillips, Laura D Porter, Cristina A Reichner, Carole Seigel, Jung-Min Song, Alexander Spira, Maria Suarez-Almazor, Umang Swami, John A Thompson, Praveen Vikas, Yinghong Wang, Jeffrey S Weber, Pauline Funchain, Kathryn Bollin. Management of Immune-Related Adverse Events in Patients Treated With Immune Checkpoint Inhibitor Therapy: ASCO Guideline Update. Journal of clinical oncology. 2021, 39(36), 4073-4126. <a href="https://doi.org/10.1200/JCO.21.01440" target="_blank" rel="noopener noreferrer">DOI 10.1200/JCO.21.01440</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34724392/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://ascopubs.org/doi/10.1200/JCO.21.01440" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>J Haanen, M Obeid, L Spain, F Carbonnel, Y Wang, C Robert, A R Lyon, W Wick, M Kostine, S Peters, K Jordan, J Larkin, ESMO Guidelines Committee. Electronic address: clinicalguidelines@esmo.org. Management of toxicities from immunotherapy: ESMO Clinical Practice Guideline for diagnosis, treatment and follow-up. Annals of oncology. 2022, 33(12), 1217-1238. <a href="https://doi.org/10.1016/j.annonc.2022.10.001" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.annonc.2022.10.001</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36270461/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0923753422041874" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Shruti Gupta, Clara Garcia-Carro, Jason M Prosek, Ilya Glezerman, Sandra M Herrmann, Pablo Garcia, Ala Abudayyeh, Nuttha Lumlertgul, A Bilal Malik, Sebastian Loew, Pazit Beckerman, Amanda D Renaghan, Christopher A Carlos, Arash Rashidi, Zain Mithani, Priya Deshpande, Sunil Rangarajan, Chintan V Shah, Sophie De Seigneux, Luca Campedel, Abhijat Kitchlu, Daniel Sanghoon Shin, Gaia Coppock, David I Ortiz-Melo, Ben Sprangers, Vikram Aggarwal, Karolina Benesova, Rimda Wanchoo, Naoka Murakami, Frank B Cortazar, Kerry L Reynolds, Meghan E Sise, Maria Jose Soler, David E Leaf, ICPi-AKI Consortium Investigators. Shorter versus longer corticosteroid duration and recurrent immune checkpoint inhibitor-associated AKI. Journal for immunotherapy of cancer. 2022, 10(9), e005646. <a href="https://doi.org/10.1136/jitc-2022-005646" target="_blank" rel="noopener noreferrer">DOI 10.1136/jitc-2022-005646</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36137651/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC9511654/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://jitc.bmj.com/lookup/doi/10.1136/jitc-2022-005646" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Elena-Bianca Barbir, Abhijat Kitchlu, Sandra M Herrmann. Immune checkpoint inhibitor-associated nephritis-treatment standard. Nephrology, dialysis, transplantation. 2024, 39(11), 1785-1798. <a href="https://doi.org/10.1093/ndt/gfae184" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfae184</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39138117/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/ndt/article/39/11/1785/7733108" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Jamie S Lin, Omar Mamlouk, Umut Selamet, Amanda Tchakarov, William F Glass, Rahul A Sheth, Rachel M Layman, Ramona Dadu, Noha Abdelwahab, Maen Abdelrahim, Adi Diab, Cassian Yee, Ala Abudayyeh. Infliximab for the treatment of patients with checkpoint inhibitor-associated acute tubular interstitial nephritis. Oncoimmunology. 2021, 10(1), 1877415. <a href="https://doi.org/10.1080/2162402X.2021.1877415" target="_blank" rel="noopener noreferrer">DOI 10.1080/2162402X.2021.1877415</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33643693/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC7872057/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://www.tandfonline.com/doi/full/10.1080/2162402X.2021.1877415" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Nada Youssef, Masroor Habeeb, Hong Chen, Zainab Alhamal, Omar Mamlouk, Heather Lin, Valda Page, Amanda Tchakarov, Sreyashi Basu, Adi Diab, Padmanee Sharma, Ala Abudayyeh. Infliximab for Grade III or IV Immune Checkpoint Inhibitor Nephritis Clinical and Translational Evidence. Kidney international reports. 2026, 11(1), 32-42. <a href="https://doi.org/10.1016/j.ekir.2025.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2025.10.018</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41541786/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12799554/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S246802492500662X" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Nida Saleem, Jiayue Wang, Angela Rejuso, Armando Teixeira-Pinto, Jacqueline H Stephens, Annabelle Wilson, Anh Kieu, Ryan P Gately, Farzaneh Boroumand, Edmund Chung, Billie Bonevski, Matteo S Carlino, Robert Carroll, Wai H Lim, Jonathan C Craig, Naoka Murakami, Germaine Wong. Outcomes of Solid Organ Transplant Recipients With Advanced Cancers Receiving Immune Checkpoint Inhibitors: A Systematic Review and Individual Participant Data Meta-Analysis. JAMA oncology. 2025, 11(10), 1150-1159. <a href="https://doi.org/10.1001/jamaoncol.2025.2374" target="_blank" rel="noopener noreferrer">DOI 10.1001/jamaoncol.2025.2374</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40545616/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12183638/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://jamanetwork.com/journals/jamaoncology/fullarticle/2835689" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Tristan Legris, Marion Sallée, Xavier Charmetant, Olivier Thaunat, Marie Matignon, Nizar Joher, Vincent Pernin, Antoine Sicard, Hannah Kaminski, Lionel Couzi, Valérie Moal. Immune Checkpoint Inhibitors in Kidney Transplant Recipients: A French Multicenter Retrospective Cohort Study. Transplantation direct. 2025, 11(9), e1851. <a href="https://doi.org/10.1097/TXD.0000000000001851" target="_blank" rel="noopener noreferrer">DOI 10.1097/TXD.0000000000001851</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40755508/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12316348/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://journals.lww.com/10.1097/TXD.0000000000001851" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Ian A Strohbehn, Meghan Lee, Harish Seethapathy, Donald Chute, Osama Rahma, Amanda Guidon, Tomas G Neilan, Daniel A Zlotoff, Daniel Okin, Michelle Rengarajan, Kerry Reynolds, Meghan E Sise. Safety and Efficacy of Immune Checkpoint Inhibitors in Patients on Dialysis: A Retrospective Case Series. American journal of kidney diseases. 2020, 76(2), 299-302. <a href="https://doi.org/10.1053/j.ajkd.2020.02.451" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2020.02.451</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32417401/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC7997681/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638620306685" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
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
    'log_prefix' => 'add_vcasny-zachyt-ici-aki-inhibitory-kontrolnych-bodov_article',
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
