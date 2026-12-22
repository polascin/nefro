<?php
/**
 * add_TEMPLATE_article.php
 * ════════════════════════════════════════════════════════════════════════════
 * ŠABLÓNA pre vkladanie nového článku.
 * Postup:
 *   1. Skopíruj tento súbor ako  add_<slug>_article.php
 *   2. Vyplň všetky sekcie označené  ← VYPLNIŤ
 *   3. git add + git commit  →  deploy hook automaticky nahrá súbor na server
 *   4. Spusti cez SSH:
 *      ssh -i "$HOME/.ssh/nefro_deploy" -p 26650 \
 *          uid58858@shell.r1.websupport.sk \
 *          "php /data/8/6/868f981d-e598-4e71-b7f5-246f2e180cef/polascin.net/sub/nefro/add_<slug>_article.php"
 * ════════════════════════════════════════════════════════════════════════════
 *
 * PRAVIDLÁ PRE OBSAH:
 *   • title    – čistý text, bez HTML; zobrazí sa ako <h1> na stránke článku
 *   • slug     – len [a-z0-9-], max 80 znakov; musí byť unikátny v DB
 *                Diakritika → ASCII: á→a, č→c, š→s, ž→z, ľ→l, ô→o, ú→u …
 *   • excerpt  – 1–2 vety (max ~300 znakov), čistý text; zobrazuje sa v zozname
 *   • content  – HTML; NESMIE začínať <h2> zhodným s titulom (duplikát)
 *                Nadpisy sekcií → <h2>…</h2>
 *                Zoznam        → <ul>/<ol> + <li>
 *                Tučné         → <strong>, kurzíva → <em>
 *                Externé linky → <a href="…" target="_blank" rel="noopener noreferrer">
 *                Tabuľka       → <th scope="col"> v <thead>, <th scope="row">
 *                                v <tbody>; CELÚ <table> obaľ do
 *                                <div class="table-responsive" role="region"
 *                                     aria-label="…" tabindex="0">
 *                                (bez wrapperu široká tabuľka rozbije mobil)
 *                Záver (zdroj) → <hr><p><em>Zdroj: …</em></p>
 *   • is_top   – 0 = bežný článok, 1 = odporúčaný (zobrazí sa vo featured sekcii)
 *   • author   – autor projektu (predvolene 'MUDr. Ľubomír Polaščín').
 *
 *   ⚠ PÔVODNÍ AUTORI ZDROJA (widget „Zúčastnení autori“ + filter ?autor=):
 *      Pole `author` je VŽDY len autor projektu, preto sa pôvodní autori
 *      zdrojového článku k autorom NEpridajú automaticky. Ak je článok
 *      slovenským spracovaním KONKRÉTNEHO zdrojového článku, doplň jeho
 *      pôvodných autorov do  source_authors.php  (mapa slug → [mená]) — tá je
 *      autoritatívna a zobrazí ich vo widgete aj vo filtri.
 *      • Mená zháňaj len z otvorených bibliografických API (Crossref/PubMed/
 *        eutils) alebo verejných tlačových správ — NIE obchádzaním paywallu.
 *      • Notácia „Meno Priezvisko“ (kvôli agregácii naprieč článkami).
 *      • Bez mapy funguje len obmedzený fallback: prvý autor z „Zdroj:“ v obsahu
 *        (značka musí byť presne „Zdroj:“, nie zoznam „Zdroje“).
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
    'title'        => 'Antihypertenzná liečba pri chronickej hemodialýze: pokles tlaku ešte nie je kardiovaskulárna ochrana',
    'slug'         => 'hypertenzia-hemodialyza-vyber-antihypertenziv',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Pri hemodialýze antihypertenzíva tlak spoľahlivo znižujú, dôkazy o kardiovaskulárnom prínose sú však slabé. Spironolaktón v štúdii ACHIEVE u 2 538 pacientov príhody neznížil (HR 0,92).',
    'content'      => <<<'HTML'
<p>Artériová hypertenzia sprevádza väčšinu pacientov liečených pravidelnou hemodialýzou. Britská odborná spoločnosť UK Kidney Association (UKKA) odhaduje jej výskyt u dialyzovaných pacientov na približne 90 % [1]. Napriek tomu, že ide o jeden z mála ovplyvniteľných kardiovaskulárnych rizikových faktorov v populácii s mimoriadne vysokou kardiovaskulárnou úmrtnosťou, dôkazy pre jej liečbu sú prekvapivo chudobné. Taliansky naratívny prehľad, ktorý v decembri 2026 publikoval Journal of Nephrology, to formuluje priamo: dôkazy o tom, že antihypertenzíva znižujú krvný tlak, sú podstatne silnejšie než dôkazy o tom, že chránia srdce a cievy [2].</p>

<p>Prehľad Paola Lida a spoluautorov stavia na štruktúrovanej rešerši v PubMed aktualizovanej do novembra 2026, s prednosťou odporúčaní, randomizovaných štúdií a metaanalýz. Autori navrhujú podmienený prístup riadený pridruženými ochoreniami, ktorý vychádza z interdialyzačného krvného tlaku a z farmakokinetiky konkrétneho lieku [2]. K dispozícii je iba abstrakt prehľadu, preto tento článok stavia na primárnych prácach a odporúčaniach, ktoré prehľad zhŕňa, a overuje ich priamo v zdrojoch.</p>

<figure>
<a href="img/antihypertenzna-liecba-chronicka-hemodialyza-kardiovaskularna-ochrana.webp" rel="noopener noreferrer" target="_blank"><img src="img/antihypertenzna-liecba-chronicka-hemodialyza-kardiovaskularna-ochrana.webp" alt="Priesvitné srdce spojené krvnými linkami s dialyzátorom, vedľa manžeta tlakomera." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna k meraniu krvného tlaku pri hemodialýze. Nejde o snímku konkrétneho pacienta ani prípravku.</figcaption>
</figure>

<h2>Prečo sa hypertenzia pri hemodialýze správa inak</h2>

<p>Hlavným mechanizmom hypertenzie u dialyzovaných pacientov je nadbytok sodíka a objemu. Uplatňujú sa však aj ďalšie dráhy: tuhosť artérií, aktivácia systému renín-angiotenzín-aldosterón a sympatikového nervového systému, endotelová dysfunkcia, spánkové apnoe a liečba prostriedkami stimulujúcimi erytropoézu. Toto zhrnutie pochádza z konsenzuálneho dokumentu pracovnej skupiny EURECA-m Európskej renálnej asociácie (ERA, vtedy ERA-EDTA) a pracovnej skupiny pre hypertenziu a obličky Európskej spoločnosti pre hypertenziu (ESH) z roku 2017 [3].</p>

<p>Pre klinika je dôležité, že krvný tlak pacienta na hemodialýze nie je stabilnou veličinou. Pred dialýzou býva pacient objemovo preťažený, po nej často relatívne hypovolemický a tlak sa počas interdialyzačného intervalu postupne zvyšuje. Tlak meraný bezprostredne pred hemodialýzou alebo po nej má s kardiovaskulárnymi príhodami a prežívaním vzťah v tvare J alebo U. Konsenzus EURECA-m to pripisuje najmä nízkej presnosti týchto meraní a osobitným hemodynamickým podmienkam dialýzy, nie tomu, že by vyšší tlak bol pre pacienta prospešný. Zvýšený tlak zistený domácim meraním alebo ambulantným monitorovaním je naopak jasne spojený s kratším prežívaním [3].</p>

<h2>Meranie: aký tlak vlastne liečime</h2>

<p>Systematický prehľad Rajiva Agarwala a spoluautorov z roku 2006 porovnal tlak meraný na dialyzačnom stredisku s interdialyzačným ambulantným monitorovaním krvného tlaku (AMTK, angl. ABPM). Systolický tlak pred dialýzou spravidla nadhodnocoval priemerný tlak z AMTK, no o premenlivú hodnotu, s hranicami zhody od 41,7 do -25,2 mm Hg. Systolický tlak po dialýze tlak z AMTK naopak podhodnocoval, s hranicami zhody od 33,1 do -36,3 mm Hg. Heterogenita štúdií neumožnila odhady spojiť [4]. Pri takom rozptyle môže tlak pred dialýzou u jedného pacienta znamenať hypertenziu a u iného normotenziu.</p>

<p>Prognostický význam merania ukázala kohorta 326 pacientov na dlhodobej hemodialýze. Pacienti si týždeň merali tlak doma, absolvovali AMTK počas interdialyzačného intervalu a dva týždne sa im meral tlak pred dialýzou a po nej. Počas priemerného sledovania 32 mesiacov zomrelo 102 pacientov (31 %). Prognostický význam mal systolický, nie diastolický tlak. Vyššie kvartily systolického tlaku z AMTK a z domáceho merania súviseli s vyššou celkovou úmrtnosťou, zatiaľ čo tlak pred dialýzou a po nej úmrtnosť štatisticky významne nepredpovedal (p = 0,17 a p = 0,997). Najnižšia úmrtnosť bola pri domácom systolickom tlaku 120 až 130 mm Hg a pri systolickom tlaku z AMTK 110 až 120 mm Hg [5]. Ide o observačné zistenie, nie o overený cieľ liečby.</p>

<p>Odporúčanie UKKA z roku 2025 z toho vyvodzuje praktické dôsledky. Interdialyzačné AMTK odporúča ako zlatý štandard diagnostiky hypertenzie pri hemodialýze (stupeň 1C). Na sledovanie a riadenie liečby navrhuje domáce meranie tlaku alebo štandardizované meranie mimo dialyzačnej sály (2C). Rutinné merania na dialyzačnom stredisku majú slúžiť najmä na posúdenie bezpečnosti samotnej procedúry, nie na rozhodovanie o antihypertenzívnej liečbe (2C) [1]. Rovnakým smerom ide prehľad Lida a spoluautorov [2]. Praktickým aspektom domáceho merania sa na portáli venuje aj krátky text <a href="article.php?slug=minuta-nefro-domace-meranie-krvneho-tlaku">o domácom meraní krvného tlaku</a>.</p>

<p>Treba pripomenúť, že odporúčanie KDIGO 2021 pre manažment krvného tlaku pri chronickej chorobe obličiek (CKD) sa výslovne týka pacientov, ktorí nie sú liečení dialýzou. Jeho cieľ systolického tlaku pod 120 mm Hg pri štandardizovanom meraní v ambulancii preto na hemodialyzovaných pacientov prenášať nemožno [6]. Samostatný cieľ pre dialýzu neuvádzajú ani dostupné pasáže odporúčaní Medzinárodnej spoločnosti pre hypertenziu (ISH) z roku 2026, o ktorých sme písali v článku <a href="article.php?slug=ish-2026-hypertenzia-chronicka-choroba-obliciek">Odporúčania ISH 2026 pre hypertenziu pri chronickej chorobe obličiek</a>. Podľa abstraktu odporúčania UKKA v čase jeho prípravy neexistovalo celosvetovo žiadne súčasné klinické odporúčanie pre krvný tlak u dialyzovaných pacientov, najmä pre nedostatok kvalitných dôkazov [1].</p>

<h2>Cieľový tlak: dôkaz chýba</h2>

<p>Žiadna dostatočne veľká randomizovaná štúdia cieľový tlak pre dialyzovaných pacientov neurčila [2]. Najbližšie sa k tejto otázke dostala pilotná štúdia BID (Blood Pressure in Dialysis). Randomizovala 126 hypertenzných pacientov na hemodialýze na intenzívny cieľ štandardizovaného systolického tlaku pred dialýzou 110 až 140 mm Hg alebo na štandardný cieľ 155 až 165 mm Hg. Medián sledovania bol 365 dní. V intenzívnej skupine klesol systolický tlak zo 160 mm Hg na 143 mm Hg za 4,5 mesiaca a od 4. do 12. mesiaca bol rozdiel medzi skupinami v priemere 12,9 mm Hg. V intenzívnej skupine zomreli štyria pacienti, v štandardnej jeden. Pomery incidencií pre intenzívnu oproti štandardnej skupine boli 1,18 (95 % interval spoľahlivosti, IS, 0,40 až 3,33) pre závažné kardiovaskulárne príhody, 1,61 (0,87 až 2,97) pre hospitalizácie a 3,09 (0,96 až 8,78) pre trombózu cievneho prístupu. Masa ľavej komory sa medzi skupinami nelíšila [7].</p>

<p>Autori BID hovoria o možnom bezpečnostnom signáli, ale zdôrazňujú, že malý rozsah a krátke trvanie štúdie neumožňujú definitívny záver [7]. Intervaly spoľahlivosti sú široké a zahŕňajú prínos aj škodu. Štúdia hlavne ukázala, že intenzívnu kontrolu tlaku pri hemodialýze možno v štúdii realizovať, a naznačila, že pri návrhu veľkej štúdie bude kľúčovou otázkou bezpečnosť, najmä pokiaľ ide o cievny prístup.</p>

<p>UKKA preto navrhuje pragmatické rozmedzia pre situáciu, keď sa používajú nestandardizované merania na stredisku: systolický tlak pred dialýzou 140 až 165 mm Hg (2B), diastolický tlak pred dialýzou 60 až 100 mm Hg (2C), systolický tlak po dialýze 120 až 140 mm Hg a diastolický tlak po dialýze aspoň 70 mm Hg (2C). Navrhuje mieriť k dolnej hranici systolického rozmedzia, ak to nezvyšuje výskyt intradialyzačnej hypotenzie (2D), a cieľ prispôsobiť veku a pridruženým ochoreniam [1]. Tieto rozmedzia sú vyjadrením konsenzu pri nízkej kvalite dôkazov, nie výsledkom intervenčnej štúdie s klinickými koncovými ukazovateľmi.</p>

<h2>Objem a suchá hmotnosť ako základ liečby</h2>

<p>Kontrola objemu zostáva podľa prehľadu Lida a spoluautorov základom liečby [2]. Najlepším randomizovaným dokladom je štúdia DRIP (Dry-weight Reduction in Hypertensive Hemodialysis Patients). Zaradila 150 hypertenzných pacientov na dlhodobej hemodialýze: 100 malo postupne znižovanú suchú hmotnosť bez predĺženia dialýzy, 50 tvorilo kontrolnú skupinu. Primárnym ukazovateľom bola zmena systolického tlaku pri interdialyzačnom AMTK. Po štyroch týždňoch sa hmotnosť po dialýze znížila o 0,9 kg a systolický tlak klesol o 6,9 mm Hg (95 % IS -12,4 až -1,3). Po ôsmich týždňoch bola suchá hmotnosť nižšia o 1 kg a systolický tlak o 6,6 mm Hg (95 % IS -12,2 až -1,0). Pribudli intradialyzačné prejavy hypotenzie, ale kvalita života sa v žiadnej oblasti dotazníka nezhoršila [8].</p>

<p>Pokles o necelých 7 mm Hg po odobratí jedného kilogramu je klinicky významný, porovnateľný s účinkom jedného antihypertenzíva v sieťovej metaanalýze [9]. DRIP však trvala osem týždňov a nemala kardiovaskulárne koncové ukazovatele. UKKA odporúča obmedziť soľ najviac na 5 g denne a navrhuje k obmedzeniu soli pridať obmedzenie tekutín a pravidelne a systematicky hodnotiť objemový stav, aby sa podľa neho upravovala suchá hmotnosť a ultrafiltrácia [1]. Pri pacientovi, ktorý nedosahuje kontrolu tlaku alebo má opakovanú intradialyzačnú hypotenziu, navrhuje zvážiť predĺženie dialyzačného času, ak to dovoľujú zdroje (2A) [1]. Nástrojom na presnejšie určenie suchej hmotnosti sa venuje článok <a href="article.php?slug=umela-inteligencia-sucha-hmotnost-hemodialyza">Umelá inteligencia pri určovaní suchej hmotnosti u hemodialyzovaných pacientov</a>.</p>

<h2>Zníženie tlaku a kardiovaskulárny prínos nie sú to isté</h2>

<p>Ústrednou myšlienkou prehľadu je rozlíšenie dvoch otázok, ktoré sa v praxi často zlievajú: či liek pri hemodialýze znižuje tlak a či znižuje kardiovaskulárne príhody a úmrtnosť [2]. Na prvú otázku existuje pomerne bohatý dôkazový základ. Sieťová metaanalýza Shamana a spoluautorov z roku 2020 zahŕňala 40 randomizovaných štúdií so 4 283 dialyzovanými účastníkmi. Inhibítory enzýmu konvertujúceho angiotenzín (ACE), betablokátory, blokátory kalciových kanálov a antagonisty aldosterónu znižovali systolický tlak viac ako placebo, od -4,3 mm Hg (95 % IS -7,2 až -1,5) pri ACE inhibítoroch po -10,8 mm Hg (95 % IS -14,8 až -6,7) pri antagonistoch aldosterónu. Betablokátory znížili systolický tlak oproti ACE inhibítorom o ďalších 4,4 mm Hg (95 % IS -7,4 až -1,3). ACE inhibítory, blokátory receptorov pre angiotenzín II (sartany) a antagonisty aldosterónu boli spojené s rizikom vysadenia pre nežiaduce účinky a s hypotenziou [9].</p>

<p>Pre klinické výsledky sú staršie metaanalýzy optimistickejšie, než dovoľuje novšia generácia štúdií. Heerspink a spoluautori v roku 2009 spojili osem štúdií s 1 679 pacientmi a 495 kardiovaskulárnymi príhodami. Aktívna liečba znížila systolický tlak v priemere o 4,5 mm Hg a súvisela s nižším rizikom kardiovaskulárnych príhod (relatívne riziko, RR, 0,71; 95 % IS 0,55 až 0,92), celkovej úmrtnosti (RR 0,80; 0,66 až 0,96) aj kardiovaskulárnej úmrtnosti (RR 0,71; 0,50 až 0,99) [10]. V tom istom roku Agarwal a Sinha v piatich štúdiách s 1 202 pacientmi opísali pomer rizík (HR) pre kardiovaskulárne príhody 0,69 (95 % IS 0,56 až 0,84) v modeli s pevnými účinkami. Prínos sa však sústreďoval do štúdií s hypertenznými pacientmi (HR 0,49; 0,35 až 0,67), zatiaľ čo v štúdiách, ktoré zaradili aj normotenzných pacientov, nebol štatisticky významný (HR 0,86; 0,67 až 1,12). Autori zároveň zistili známky publikačného skreslenia [11].</p>

<p>Tieto metaanalýzy spájali malé štúdie s rozdielnymi populáciami a liekmi a s publikačným skreslením, ich výsledok preto nemožno bez výhrad preniesť na celú dialyzačnú populáciu. UKKA napriek tomu odporúča antihypertenzíva na zníženie celkovej a kardiovaskulárnej úmrtnosti u dospelých dialyzovaných pacientov (1B) [1]. Lido a spoluautori v roku 2026 dospievajú k triezvejšiemu záveru a pri jednotlivých triedach liekov oddeľujú účinok na tlak od účinku na príhody [2].</p>

<h2>Betablokátory: najväčší pokles tlaku, obmedzené dôkazy o príhodách</h2>

<p>V metaanalýzach zameraných na dialýzu dosahujú betablokátory najväčší pokles tlaku [2, 9]. UKKA ich v roku 2025 navrhuje ako liečbu prvej línie u dospelých na hemodialýze a blokátory kalciových kanálov ako druhú líniu. Obe odporúčania majú stupeň 2B a ich uvedeným zdôvodnením je účinnosť pri znižovaní tlaku [1]. Ide teda o slabšie odporúčanie, ktoré sa opiera hlavne o náhradný ukazovateľ.</p>

<p>Najčastejšie citovanou randomizovanou štúdiou je HDPAL (Hypertension in Hemodialysis Patients Treated With Atenolol or Lisinopril). Zaradila 200 hemodialyzovaných pacientov s hypertenziou a hypertrofiou ľavej komory, ktorí dostávali otvorene lizinopril alebo atenolol trikrát týždenne po dialýze. Domáci tlak sa mal udržiavať pod 140/90 mm Hg pomocou liekov, úpravy suchej hmotnosti a obmedzenia sodíka. Primárnym ukazovateľom bola zmena indexu masy ľavej komory za 12 mesiacov a ten sa medzi skupinami nelíšil. Domáci tlak bol v skupine s lizinoprilom trvalo vyšší, hoci si vyžiadal viac antihypertenzív a väčšie zníženie suchej hmotnosti. Nezávislá bezpečnostná komisia štúdiu ukončila pre kardiovaskulárnu bezpečnosť. Závažné kardiovaskulárne príhody malo 16 pacientov s atenololom (20 príhod) a 28 pacientov s lizinoprilom (43 príhod), pomer incidencií 2,36 (95 % IS 1,36 až 4,23). Hospitalizácie pre srdcové zlyhávanie boli v skupine s lizinoprilom častejšie (pomer incidencií 3,13) a celkové hospitalizácie tiež (1,61; 95 % IS 1,18 až 2,19) [12].</p>

<p>HDPAL je silným argumentom proti tomu, aby ACE inhibítor bol automaticky prvou voľbou pri hemodialýze. Ako dôkaz kardiovaskulárneho prínosu betablokátorov však má hranice: bola otvorená, malá, predčasne ukončená a príhody neboli jej primárnym ukazovateľom. Navyše porovnávala dva aktívne lieky, takže nevieme, či atenolol príhody znižoval, alebo či ich lizinopril zvyšoval, napríklad prostredníctvom horšej kontroly tlaku.</p>

<p>Pre betablokátory pri srdcovom zlyhávaní u dialyzovaných pacientov existuje jediná malá placebom kontrolovaná štúdia [13]. Cice a spoluautori randomizovali 114 dialyzovaných pacientov s dilatačnou kardiomyopatiou na karvedilol alebo placebo k štandardnej liečbe. Po dvoch rokoch zomrelo 51,7 % pacientov s karvedilolom a 73,2 % s placebom (p &lt; 0,01). Kardiovaskulárnych úmrtí bolo 29,3 % oproti 67,9 % a hospitalizácií 34,5 % oproti 58,9 % [14]. Takto veľký rozdiel v malej štúdii treba čítať opatrne, prehľad Lida a spoluautorov ho tiež uvádza ako výsledok jedinej malej štúdie [2]. Metaanalýza Carminatiho a spoluautorov z decembra 2026 našla pri srdcovom zlyhávaní na dialýze okrem tejto štúdie len observačné kohorty. V nich bolo užívanie betablokátorov spojené s nižšou úmrtnosťou (spojený HR 0,79; 95 % IS 0,68 až 0,93), žiadna zo zahrnutých prác však neuvádzala intradialyzačnú hypotenziu [13].</p>

<p>Pokus overiť betablokátory v širšej dialyzačnej populácii narazil na praktické prekážky. Štúdia uskutočniteľnosti BLOCADE (β-Blocker to Lower Cardiovascular Dialysis Events) v Austrálii a na Novom Zélande skríningovala 1 443 pacientov, z ktorých 354 spĺňalo kritériá, 91 dalo súhlas a 72 vstúpilo do úvodnej fázy s karvedilolom. Dávku 6,25 mg dvakrát denne znášalo 49 zo 72 účastníkov (68 %; 95 % IS 57 až 79 %). V dvoch týždňoch po zvýšení dávky bolo pri karvedilole 7 a pri placebe 2 epizódy intradialyzačnej hypotenzie na 100 dialýz (p = 0,1). Plánovaný počet účastníkov sa nepodarilo získať [15]. Veľká štúdia, ktorá by kardiovaskulárny prínos betablokátorov pri hemodialýze potvrdila alebo vyvrátila, dodnes chýba.</p>

<p>Úvahy o betablokátoroch pri hemodialýze nemožno jednoducho preniesť na CKD bez dialýzy a bez známeho kardiovaskulárneho ochorenia, kde sme sa téme venovali v článku <a href="article.php?slug=betablokatory-ckd-bez-kardiovaskularneho-ochorenia">Betablokátory pri chronickej chorobe obličiek bez známeho kardiovaskulárneho ochorenia</a>.</p>

<h2>Dialyzovateľnosť: rozdiely vnútri jednej triedy</h2>

<p>Prehľad zdôrazňuje, že odstraňovanie lieku dialýzou sa líši aj medzi liekmi tej istej triedy a malo by ovplyvňovať dávkovanie [2]. Pri betablokátoroch to najlepšie dokumentujú dve práce. Populačná kohortová štúdia Weira a spoluautorov z kanadskej provincie Ontario porovnala pacientov starších ako 66 rokov na dlhodobej hemodialýze, ktorí začali užívať betablokátor s vysokou dialyzovateľnosťou (atenolol, acebutolol, metoprolol; n = 3 294), s pacientmi, ktorí začali užívať betablokátor s nízkou dialyzovateľnosťou (bisoprolol, propranolol; n = 3 294). Prvá skupina mala v nasledujúcich 180 dňoch vyššie riziko úmrtia (RR 1,4; 95 % IS 1,1 až 1,8). V porovnávacej kohorte bez hemodialýzy takýto rozdiel nebol (RR 1,0; 0,9 až 1,3). Autori sami upozorňujú, že ide o observačnú štúdiu, z ktorej príčinnú súvislosť vyvodiť nemožno [16].</p>

<p>Farmakokinetická randomizovaná skrížená štúdia Tieua a spoluautorov u ôsmich pacientov na vysokopriepustnej hemodialýze však zmenila zaradenie bisoprololu. Dialyzačný klírens stanovený metódou výťažku z dialyzátu bol pri atenolole 72 ml/min, pri metoprolole 87 ml/min, pri bisoprolole 44 ml/min a pri karvedilole 0,2 ml/min. Na rozdiel od starších odhadov sa teda bisoprolol pri moderných membránach dialýzou odstraňuje, kým klírens karvedilolu je zanedbateľný [17]. UKKA navrhuje uprednostňovať betablokátory s nízkou dialyzovateľnosťou (2C) a v zdôvodnení cituje bisoprolol a propranolol ako lieky s nízkou dialyzovateľnosťou podľa Weira a spoluautorov [1, 16]. Medzi týmto zaradením a farmakokinetickými údajmi pre bisoprolol je teda rozpor. Plný text odporúčania farmakokinetickú štúdiu Tieua a spoluautorov necituje.</p>

<div class="table-responsive" role="region" aria-label="Dialyzačný klírens betablokátorov" tabindex="0"><table>
<caption>Dialyzačný klírens štyroch betablokátorov pri vysokopriepustnej hemodialýze (8 pacientov, jednorazová dávka) [17]</caption>
<thead><tr><th scope="col">Liek</th><th scope="col">Klírens, metóda výťažku z dialyzátu (ml/min)</th><th scope="col">Klírens, artériovenózny rozdiel (ml/min)</th></tr></thead>
<tbody>
<tr><th scope="row">Atenolol</th><td>72</td><td>167</td></tr>
<tr><th scope="row">Metoprolol</th><td>87</td><td>114</td></tr>
<tr><th scope="row">Bisoprolol</th><td>44</td><td>96</td></tr>
<tr><th scope="row">Karvedilol</th><td>0,2</td><td>24</td></tr>
</tbody></table></div>

<p>Dlhý polčas v kombinácii s podaním po dialýze môže byť aj výhodou. UKKA pripúšťa, že pri pacientoch, ktorí lieky neužívajú pravidelne, možno zvážiť lieky s dlhým polčasom (atenolol, amlodipín, lizinopril, enalapril) podávané na konci dialýzy (2D) [1]. Takto podávala atenolol aj lizinopril štúdia HDPAL [12].</p>

<h2>Blokátory kalciových kanálov</h2>

<p>Dihydropyridínové blokátory kalciových kanálov sa podľa prehľadu dialýzou neodstraňujú a zabezpečujú vyrovnanú kontrolu tlaku počas interdialyzačného intervalu [2]. UKKA ich navrhuje ako druhú líniu (2B) [1]. V sieťovej metaanalýze sa ich účinok na systolický tlak od ACE inhibítorov nelíšil, pričom nepatrili medzi skupiny, pri ktorých metaanalýza zistila riziko vysadenia pre nežiaduce účinky a hypotenziu [9]. Randomizovanú štúdiu s kardiovaskulárnymi koncovými ukazovateľmi pri hemodialýze, ktorá by ich prínos overila, uvedené zdroje neuvádzajú.</p>

<h2>Inhibítory systému renín-angiotenzín</h2>

<p>V populácii bez dialýzy patria inhibítory systému renín-angiotenzín k pilierom nefroprotekcie a kardioprotekcie. Pri hemodialýze kardiovaskulárne príhody neznížili [2]. Štúdia FOSIDIAL randomizovala 397 pacientov na fosinopril titrovaný z 5 na 20 mg denne alebo placebo na 24 mesiacov. V analýze podľa liečebného zámeru po úprave o nezávislé prediktory fosinopril príhody významne neznížil (RR 0,93; 95 % IS 0,68 až 1,26). Trend k prínosu v analýze podľa protokolu (RR 0,79; 0,59 až 1,1) autori interpretovali ako možný dôsledok nedostatočnej veľkosti štúdie [18].</p>

<p>Japonská štúdia OCTOPUS randomizovala 469 hemodialyzovaných pacientov so zvýšeným tlakom na olmesartan 10 až 40 mg denne alebo na liečbu bez sartanov a ACE inhibítorov. Počas priemerného sledovania 3,5 roka sa tlak medzi skupinami prakticky nelíšil (0,9/0,0 mm Hg). Primárny zložený ukazovateľ nastal u 28,9 % pacientov s olmesartanom a 28,6 % v kontrolnej skupine (HR 1,00; 95 % IS 0,71 až 1,40) a celková úmrtnosť bola 16,2 % oproti 16,7 % (HR 0,97; 0,62 až 1,52) [19]. Spolu s výsledkom HDPAL to znamená, že pre domnienku o osobitnej kardioprotekcii blokády systému renín-angiotenzín pri hemodialýze chýba randomizovaná opora.</p>

<p>Osobitnou kapitolou je talianska štúdia Ciceho a spoluautorov z roku 2010. U 332 hemodialyzovaných pacientov so srdcovým zlyhávaním triedy NYHA II až III a ejekčnou frakciou ľavej komory najviac 40 % pridala k ACE inhibítoru telmisartan alebo placebo. Po troch rokoch bola celková úmrtnosť 35,1 % oproti 54,4 % (HR 0,51; 95 % IS 0,32 až 0,82) a hospitalizácie pre srdcové zlyhávanie 33,9 % oproti 55,1 %. Nežiaduce účinky, najmä hypotenzia, sa vyskytli u 16,3 % a 10,7 % pacientov [20]. Lido a spoluautori upozorňujú, že ide o jedinú štúdiu, ktorá nedokladá bezpečnosť duálnej blokády systému renín-angiotenzín [2]. Výsledok jednej štúdie s nezvyčajne veľkým účinkom preto nie je dôvodom duálnu blokádu u dialyzovaných pacientov rutinne zavádzať.</p>

<p>UKKA na základe účinnosti pri znižovaní tlaku a vyššieho rizika hypotenzie a vysadenia navrhuje ACE inhibítory pri hemodialýze až ako tretiu líniu (2B). Pri peritoneálnej dialýze naopak navrhuje ako prvú líniu ACE inhibítory alebo sartany pre doklady, že môžu spomaliť stratu reziduálnej funkcie obličiek (2B) [1]. Pre peritoneálnu dialýzu navrhuje tlak v ambulancii pod 140/90 mm Hg [1]. Rozdiel medzi hemodialýzou a peritoneálnou dialýzou je tu zásadný a pri prenášaní záverov treba naň myslieť. Pacientov po transplantácii obličky na rozdiel od dialyzovaných pokrýva odporúčanie KDIGO 2021 [6].</p>

<h2>Spironolaktón: dve veľké neutrálne štúdie</h2>

<p>Najväčší pokles tlaku v sieťovej metaanalýze dosiahli antagonisty aldosterónu, za cenu častejšieho vysadenia [9]. V roku 2025 publikoval Lancet dve randomizované štúdie s klinickými koncovými ukazovateľmi. Štúdia ALCHEMIST z Francúzska, Belgicka a Monaka zaradila hemodialyzovaných pacientov s aspoň jedným kardiovaskulárnym ochorením alebo rizikovým faktorom. Po úvodnej fáze so spironolaktónom bolo randomizovaných 644 pacientov na spironolaktón titrovaný na 25 mg denne (n = 320) alebo placebo (n = 324). Štúdia bola predčasne ukončená pre nedostatok financovania, medián sledovania bol 32,6 mesiaca. Primárny ukazovateľ nastal u 24 % pacientov v oboch skupinách (10,66 a 10,70 na 100 pacientorokov; HR 1,00; 95 % IS 0,73 až 1,36). Hyperkaliémia nad 6 mmol/l sa vyskytla u 42 % a 41 % pacientov [21].</p>

<p>Medzinárodná štúdia ACHIEVE v 143 dialyzačných programoch z 12 krajín randomizovala 2 538 pacientov na dlhodobej dialýze, ktorí v úvodnej otvorenej fáze znášali spironolaktón 25 mg denne. Po plánovanej priebežnej analýze bola ukončená pre márnosť. Pri mediáne sledovania 1,8 roka nastal primárny ukazovateľ, kardiovaskulárne úmrtie alebo hospitalizácia pre srdcové zlyhávanie, u 258 pacientov so spironolaktónom (10,46 na 100 pacientorokov) a 276 s placebom (11,33 na 100 pacientorokov; HR 0,92; 95 % IS 0,78 až 1,09). Celková úmrtnosť sa nelíšila (HR 0,95; 0,83 až 1,09) [22]. Prehľad Lida a spoluautorov konštatuje, že obe veľké štúdie kardiovaskulárny prínos spironolaktónu neukázali [2].</p>

<p>Aktualizovaná metaanalýza autorov ALCHEMIST, obmedzená na dvojito zaslepené štúdie, nenašla zníženie celkovej ani kardiovaskulárnej úmrtnosti ani nefatálnych príhod [21]. Metaanalýza Zhua a spoluautorov zo 14 randomizovaných štúdií so 4 525 pacientmi, ktorej kritériá zaradenia pripúšťali okrem placeba aj kontrolnú skupinu bez liečby, opísala nižší výskyt nefatálnych kardiovaskulárnych príhod (RR 0,68; p = 0,04) bez vplyvu na kardiovaskulárnu úmrtnosť (RR 0,75; p = 0,14) a so zvýšeným rizikom závažnej hyperkaliémie (RR 1,35) a gynekomastie alebo bolesti prsníkov (RR 4,23) [23]. Rozdiel medzi oboma syntézami pravdepodobne súvisí s výberom štúdií a so zaslepením, výsledok pre nefatálne príhody je hraničný. UKKA navrhuje zvážiť antagonisty mineralokortikoidových receptorov pri ťažko kontrolovateľnom tlaku, s dôsledným sledovaním draslíka (2B) [1]. Ako antihypertenzívum pri rezistentnej hypertenzii teda spironolaktón miesto má, ako prostriedok kardiovaskulárnej ochrany pri dialýze podľa súčasných dôkazov nie.</p>

<h2>Diuretiká a lieky rezervy</h2>

<p>Kľučkové diuretiká pomáhajú kontrolovať objem, kým pacientovi zostáva diuréza. Alfablokátory, centrálne pôsobiace antihypertenzíva a minoxidil prehľad vyhradzuje pre rezistentnú hypertenziu [2]. Tieto tvrdenia pochádzajú z abstraktu prehľadu a randomizované štúdie s klinickými ukazovateľmi pre tieto skupiny pri hemodialýze v uvedených zdrojoch nie sú.</p>

<h2>Intradialyzačná hypertenzia a hypotenzia</h2>

<p>V sekundárnej analýze randomizovanej štúdie CLIMB (Crit-Line Intradialytic Monitoring Benefit) s 443 prevalentnými hemodialyzovanými pacientmi mali pacienti, ktorým systolický tlak počas dialýzy stúpol aspoň o 10 mm Hg, vyššiu šancu hospitalizácie alebo úmrtia počas šiestich mesiacov než pacienti, ktorým tlak klesol aspoň o 10 mm Hg (pomer šancí 2,17; 95 % IS 1,13 až 4,15) [24]. Ide o asociáciu, nie o dôkaz, že úprava intradialyzačného vzostupu tlaku prognózu zlepší.</p>

<p>Jedinou intervenčnou prácou zameranou priamo na intradialyzačnú hypertenziu v tejto rešerši je pilotná štúdia Inrigovej a spoluautorov. U 25 pacientov s intradialyzačnou hypertenziou titrovali karvedilol až na 50 mg dvakrát denne počas 12 týždňov, bez kontrolnej skupiny. Systolický tlak po dialýze klesol zo 159 na 142 mm Hg, systolický tlak pri 44-hodinovom AMTK zo 155 na 148 mm Hg a podiel dialýz s intradialyzačnou hypertenziou zo 77 % na 28 %. Tlak pred dialýzou sa nezmenil a mierne sa zlepšila vazodilatácia sprostredkovaná prietokom [25]. Autori sami žiadajú randomizované potvrdenie, výsledok je preto hypotézou, nie odporúčaním.</p>

<p>Na opačnej strane stojí intradialyzačná hypotenzia, ktorá obmedzuje každú snahu o intenzívnejšiu liečbu. Flytheová a spoluautori v údajoch zo štúdie HEMO (1 409 pacientov) a z veľkej dialyzačnej siete (10 392 pacientov) zistili, že s úmrtnosťou najsilnejšie súvisí definícia založená na najnižšom tlaku počas dialýzy: systolický tlak pod 90 mm Hg pri vstupnom tlaku pod 160 mm Hg a pod 100 mm Hg pri vstupnom tlaku aspoň 160 mm Hg. Definície založené na príznakoch, zásahoch alebo poklese tlaku s úmrtnosťou nesúviseli [26].</p>

<p>UKKA k hypotenzii pridáva viacero praktických návrhov. Navrhuje, aby pacienti antihypertenzíva pred dialýzou nevynechávali. Ak liek k intradialyzačnej hypotenzii prispieva, navrhuje jeho pravidelné večerné podávanie (2D). Pri sklone k hypotenzii navrhuje znížiť teplotu dialyzačného roztoku (2A) a pri symptomatickej hypotenzii po vylúčení iných príčin skúsiť online hemodiafiltráciu. Hemodiafiltráciu však nemá používať ako spôsob liečby hypertenzie [1]. Pri zavádzaní betablokátora sa ukazuje praktický význam štúdie BLOCADE, v ktorej po zvýšení dávky pribúdali epizódy hypotenzie [15].</p>

<h2>Návrh autorov prehľadu a jeho hranice</h2>

<p>Lido a spoluautori navrhujú podmienený prístup riadený pridruženými ochoreniami, ktorý vychádza z interdialyzačného tlaku a z farmakokinetiky konkrétneho lieku [2]. Z dostupného abstraktu nie je zrejmé, či ide o formalizovaný algoritmus. Na základe citovaných dôkazov ho možno čítať takto: najprv správne meranie mimo dialyzačnej sály a dôsledná kontrola objemu a soli, potom výber lieku podľa toho, čo pacient okrem hypertenzie má. Pri srdcovom zlyhávaní so zníženou ejekčnou frakciou je najviac údajov pre karvedilol, ktorý sa dialýzou prakticky neodstraňuje [14, 17]. Pri izolovanej hypertenzii vychádza z dostupných údajov ako rozumná voľba betablokátor alebo dihydropyridínový blokátor kalciových kanálov [1, 9]. Spironolaktón patrí do úvahy pri rezistentnej hypertenzii s kontrolou draslíka, nie ako kardioprotektívny liek [1, 21, 22]. Táto syntéza je klinickou interpretáciou dostupných údajov, nie výsledkom porovnávacej štúdie stratégií.</p>

<h2>Obmedzenia dôkazového základu</h2>

<p>Prvým obmedzením je samotný východiskový zdroj. Ide o naratívny prehľad, ktorý je dostupný len v abstrakte, a jeho autorský návrh nebol testovaný. Druhým je náhradný ukazovateľ: väčšina štúdií meria tlak, nie príhody, a tlak meraný na dialyzačnom stredisku je navyše nepresný [4]. Tretím je veľkosť a kvalita štúdií s klinickými ukazovateľmi. Pozitívne výsledky pochádzajú z malých štúdií so srdcovým zlyhávaním [14, 20], z otvorenej a predčasne ukončenej štúdie s aktívnym komparátorom [12] alebo z observačných kohort [13, 16]. Väčšie štúdie s klinickými koncovými ukazovateľmi, ACHIEVE, ALCHEMIST, OCTOPUS a FOSIDIAL, boli neutrálne [18, 19, 21, 22]. Štvrtým je dialyzovateľnosť, pre ktorú sú farmakokinetické údaje s modernými membránami vzácne a staršie zaradenia môžu byť nesprávne [17]. Piatym je absencia cieľovej hodnoty tlaku overenej v dostatočne veľkej štúdii [7]. UKKA sama hodnotí väčšinu dôkazov pod svojimi odporúčaniami ako stredne až málo kvalitné [1].</p>

<h2>Záver</h2>

<p>Pri hemodialýze vieme tlak znížiť, ale nevieme dobre, ktorý liek tým pacientovi predĺži život. Rozhodovanie má vychádzať z interdialyzačného tlaku nameraného doma alebo pri AMTK, nie z hodnôt pred dialýzou a po nej. Základom zostáva kontrola objemu a soli. Betablokátory majú najväčší účinok na tlak a britské odporúčanie ich pri hemodialýze navrhuje ako prvú líniu, dôkazy o príhodách sú však obmedzené. Pri betablokátoroch má význam aj dialyzovateľnosť, pričom bisoprolol sa podľa novších meraní dialýzou odstraňuje. Inhibítory systému renín-angiotenzín ani spironolaktón kardiovaskulárne príhody v dialyzačných štúdiách neznížili. Kým nepribudnú veľké randomizované štúdie, výber antihypertenzíva pri hemodialýze zostáva individuálnym rozhodnutím podľa pridružených ochorení, farmakokinetiky a znášanlivosti počas dialýzy.</p>

<h2>Zdroje</h2>
<ol>
<li><small><em>Tim Doulton, Mariyam Adam, Katie Durman, Stanley L S Fan, Anna Forbes, Ed Jenkinson, Charlotte Mallindine, Kieran McCafferty, Manish D Sinha, Douglas J Stewart, Pauline Swift, Indranil Dasgupta. Management of blood pressure in adults, children and young people on dialysis: UK kidney association clinical practice guideline. BMC Nephrology. 2025, 26(1), 532. <a href="https://doi.org/10.1186/s12882-025-04451-2" target="_blank" rel="noopener noreferrer">DOI 10.1186/s12882-025-04451-2</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41013409/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://bmcnephrol.biomedcentral.com/articles/10.1186/s12882-025-04451-2" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Paolo Lido, Aldo Franculli, Andrea Dello Strologo, Pasquale Saporito, Vincenzo Barbera, Paola Peverini, Luca Di Lullo. Antihypertensive Therapy and Cardiovascular Protection in Chronic Haemodialysis. Journal of Nephrology. 2026, Epub 17. 12. 2026. <a href="https://doi.org/10.1093/joneph/aajag311" target="_blank" rel="noopener noreferrer">DOI 10.1093/joneph/aajag311</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43209199/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/joneph/advance-article/doi/10.1093/joneph/aajag311/9260607" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Pantelis A Sarafidis, Alexandre Persu, Rajiv Agarwal, Michel Burnier, Peter de Leeuw, Charles J Ferro, Jean-Michel Halimi, Gunnar H Heine, Michel Jadoul, Faical Jarraya, Mehmet Kanbay, Francesca Mallamaci, Patrick B Mark, Alberto Ortiz, Gianfranco Parati, Roberto Pontremoli, Patrick Rossignol, Luis Ruilope, Patricia Van der Niepen, Raymond Vanholder, Marianne C Verhaar, Andrzej Wiecek, Gregoire Wuerzner, Gérard M London, Carmine Zoccali. Hypertension in dialysis patients: a consensus document by the European Renal and Cardiovascular Medicine (EURECA-m) working group of the European Renal Association-European Dialysis and Transplant Association (ERA-EDTA) and the Hypertension and the Kidney working group of the European Society of Hypertension (ESH). Nephrology Dialysis Transplantation. 2017, 32(4), 620-640. <a href="https://doi.org/10.1093/ndt/gfw433" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfw433</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/28340239/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/ndt/article-lookup/doi/10.1093/ndt/gfw433" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Rajiv Agarwal, Aldo J Peixoto, Sergio F F Santos, Carmine Zoccali. Pre- and postdialysis blood pressures are imprecise estimates of interdialytic ambulatory blood pressure. Clinical Journal of the American Society of Nephrology. 2006, 1(3), 389-398. <a href="https://doi.org/10.2215/CJN.01891105" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.01891105</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/17699236/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ovid.com/01277230-200605000-00009" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Rajiv Agarwal. Blood pressure and mortality among hemodialysis patients. Hypertension. 2010, 55(3), 762-768. <a href="https://doi.org/10.1161/HYPERTENSIONAHA.109.144899" target="_blank" rel="noopener noreferrer">DOI 10.1161/HYPERTENSIONAHA.109.144899</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/20083728/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ahajournals.org/doi/10.1161/HYPERTENSIONAHA.109.144899" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Alfred K Cheung, Tara I Chang, William C Cushman, Susan L Furth, Fan Fan Hou, Joachim H Ix, Gregory A Knoll, Paul Muntner, Roberto Pecoits-Filho, Mark J Sarnak, Sheldon W Tobe, Charles R V Tomson, Lyubov Lytvyn, Jonathan C Craig, David J Tunnicliffe, Martin Howell, Marcello Tonelli, Michael Cheung, Amy Earley, Johannes F E Mann. Executive summary of the KDIGO 2021 Clinical Practice Guideline for the Management of Blood Pressure in Chronic Kidney Disease. Kidney International. 2021, 99(3), 559-569. <a href="https://doi.org/10.1016/j.kint.2020.10.026" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2020.10.026</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33637203/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253820312692" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Dana C Miskulin, Jennifer Gassman, Ronald Schrader, Ambreen Gul, Manisha Jhamb, David W Ploth, Lavinia Negrea, Raymond Y Kwong, Andrew S Levey, Ajay K Singh, Antonia Harford, Susan Paine, Cynthia Kendrick, Mahboob Rahman, Philip Zager. BP in Dialysis: Results of a Pilot Study. Journal of the American Society of Nephrology. 2018, 29(1), 307-316. <a href="https://doi.org/10.1681/ASN.2017020135" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.2017020135</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/29212839/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ovid.com/00001751-201801000-00031" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Rajiv Agarwal, Pooneh Alborzi, Sangeetha Satyan, Robert P Light. Dry-weight reduction in hypertensive hemodialysis patients (DRIP): a randomized, controlled trial. Hypertension. 2009, 53(3), 500-507. <a href="https://doi.org/10.1161/HYPERTENSIONAHA.108.125674" target="_blank" rel="noopener noreferrer">DOI 10.1161/HYPERTENSIONAHA.108.125674</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/19153263/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ahajournals.org/doi/10.1161/HYPERTENSIONAHA.108.125674" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Ahmed M Shaman, Brendan Smyth, Clare Arnott, Suetonia C Palmer, Anastasia S Mihailidou, Meg J Jardine, Martin P Gallagher, Vlado Perkovic, Min Jun. Comparative Efficacy and Safety of BP-Lowering Pharmacotherapy in Patients Undergoing Maintenance Dialysis: A Network Meta-Analysis of Randomized, Controlled Trials. Clinical Journal of the American Society of Nephrology. 2020, 15(8), 1129-1138. <a href="https://doi.org/10.2215/CJN.12201019" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.12201019</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32675281/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ovid.com/10.2215/CJN.12201019" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Hiddo J Lambers Heerspink, Toshiharu Ninomiya, Sophia Zoungas, Dick de Zeeuw, Diederick E Grobbee, Meg J Jardine, Martin Gallagher, Matthew A Roberts, Alan Cass, Bruce Neal, Vlado Perkovic. Effect of lowering blood pressure on cardiovascular events and mortality in patients on dialysis: a systematic review and meta-analysis of randomised controlled trials. The Lancet. 2009, 373(9668), 1009-1015. <a href="https://doi.org/10.1016/S0140-6736(09)60212-9" target="_blank" rel="noopener noreferrer">DOI 10.1016/S0140-6736(09)60212-9</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/19249092/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0140673609602129" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Rajiv Agarwal, Arjun D Sinha. Cardiovascular protection with antihypertensive drugs in dialysis patients: systematic review and meta-analysis. Hypertension. 2009, 53(5), 860-866. <a href="https://doi.org/10.1161/HYPERTENSIONAHA.108.128116" target="_blank" rel="noopener noreferrer">DOI 10.1161/HYPERTENSIONAHA.108.128116</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/19273737/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ahajournals.org/doi/10.1161/HYPERTENSIONAHA.108.128116" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Rajiv Agarwal, Arjun D Sinha, Maria K Pappas, Terri N Abraham, Getachew G Tegegne. Hypertension in hemodialysis patients treated with atenolol or lisinopril: a randomized controlled trial. Nephrology Dialysis Transplantation. 2014, 29(3), 672-681. <a href="https://doi.org/10.1093/ndt/gft515" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gft515</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/24398888/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/ndt/article-lookup/doi/10.1093/ndt/gft515" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Marc Carminati, Aarthiga Sritharan, Matteo Marchetti, Panagiotis Antiochos, Philippe Meyer, Pierre Monney, Thibaut Charlemagne, Olivier Muller, Patrick Yerly, Roger Hullin, Menno Pruijm, Baris Gencer, Henri Lu. Beta-blocker therapy in patients with heart failure receiving maintenance dialysis: a systematic review and meta-analysis. Clinical Kidney Journal. 2026, 19(12), sfag417. <a href="https://doi.org/10.1093/ckj/sfag417" target="_blank" rel="noopener noreferrer">DOI 10.1093/ckj/sfag417</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43214585/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/ckj/article/doi/10.1093/ckj/sfag417/9211943" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Gennaro Cice, Luigi Ferrara, Antonello D'Andrea, Salvatore D'Isa, Attilio Di Benedetto, Antonio Cittadini, Pina Elvira Russo, Paolo Golino, Raffaele Calabrò. Carvedilol increases two-year survival in dialysis patients with dilated cardiomyopathy: a prospective, placebo-controlled trial. Journal of the American College of Cardiology. 2003, 41(9), 1438-1444. <a href="https://doi.org/10.1016/s0735-1097(03)00241-9" target="_blank" rel="noopener noreferrer">DOI 10.1016/s0735-1097(03)00241-9</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/12742278/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0735109703002419" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Matthew A Roberts, Helen L Pilmore, Francesco L Ierino, Sunil V Badve, Alan Cass, Amit X Garg, Nicole M Isbel, Henry Krum, Elaine M Pascoe, Vlado Perkovic, Anish Scaria, Andrew M Tonkin, Liza A Vergara, Carmel M Hawley, BLOCADE Study Collaborative Group. The β-Blocker to Lower Cardiovascular Dialysis Events (BLOCADE) Feasibility Study: A Randomized Controlled Trial. American Journal of Kidney Diseases. 2016, 67(6), 902-911. <a href="https://doi.org/10.1053/j.ajkd.2015.10.029" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2015.10.029</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/26717861/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638615013943" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Matthew A Weir, Stephanie N Dixon, Jamie L Fleet, Matthew A Roberts, Daniel G Hackam, Matthew J Oliver, Rita S Suri, Robert R Quinn, Sundus Ozair, Michael M Beyea, Abhijat Kitchlu, Amit X Garg. β-Blocker dialyzability and mortality in older patients receiving hemodialysis. Journal of the American Society of Nephrology. 2015, 26(4), 987-996. <a href="https://doi.org/10.1681/ASN.2014040324" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.2014040324</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/25359874/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ovid.com/00001751-201504000-00026" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Alvin Tieu, Thomas J Velenosi, Andrew S Kucey, Matthew A Weir, Bradley L Urquhart. β-Blocker Dialyzability in Maintenance Hemodialysis Patients: A Randomized Clinical Trial. Clinical Journal of the American Society of Nephrology. 2018, 13(4), 604-611. <a href="https://doi.org/10.2215/CJN.07470717" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.07470717</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/29519953/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ovid.com/01277230-201804000-00014" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>F Zannad, M Kessler, P Lehert, J P Grünfeld, C Thuilliez, A Leizorovicz, P Lechat. Prevention of cardiovascular events in end-stage renal disease: results of a randomized trial of fosinopril and implications for future studies. Kidney International. 2006, 70(7), 1318-1324. <a href="https://doi.org/10.1038/sj.ki.5001657" target="_blank" rel="noopener noreferrer">DOI 10.1038/sj.ki.5001657</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/16871247/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253815521029" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kunitoshi Iseki, Hisatomi Arima, Kentaro Kohagura, Ichiro Komiya, Shinichiro Ueda, Kiyoyuki Tokuyama, Yoshiki Shiohira, Hajime Uehara, Shigeki Toma, Olmesartan Clinical Trial in Okinawan Patients Under OKIDS (OCTOPUS) Group. Effects of angiotensin receptor blockade (ARB) on mortality and cardiovascular outcomes in patients with long-term haemodialysis: a randomized controlled trial. Nephrology Dialysis Transplantation. 2013, 28(6), 1579-1589. <a href="https://doi.org/10.1093/ndt/gfs590" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfs590</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/23355629/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/ndt/article-lookup/doi/10.1093/ndt/gfs590" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Gennaro Cice, Attilio Di Benedetto, Salvatore D'Isa, Antonello D'Andrea, Daniele Marcelli, Emanuele Gatti, Raffaele Calabrò. Effects of telmisartan added to Angiotensin-converting enzyme inhibitors on mortality and morbidity in hemodialysis patients with chronic heart failure a double-blind, placebo-controlled trial. Journal of the American College of Cardiology. 2010, 56(21), 1701-1708. <a href="https://doi.org/10.1016/j.jacc.2010.03.105" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.jacc.2010.03.105</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/21070920/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0735109710038118" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Patrick Rossignol, Faiez Zannad, Ziad Massy, Michel Azizi, Fatima Chorfa, Julien Coadic, João Pedro Ferreira, Francisca Saraiva, Dominique Mottier, Francis Guillemin, Willy Ngueyon Sime, Sanae Bouali, Bénédicte Rossignol, Joëlle Nortier, Isabelle Simon, Christophe Robino, Manuela Davin, Pierre M Bataille, François Chantrel, Nelly Castin, Vincent Esnault, Isabelle Kazes, Thierry Hannedouche, Nassim Kamar, Jean-Michel Achard, Caroline Fenerol, Carine Achard-Hottelart, Yves Dimitrov, Nicolas Girerd, Delphine Maucort-Boulch, Luc Frimat, ALCHEMIST study group. Spironolactone in patients on chronic haemodialysis at high risk of adverse cardiovascular outcomes (ALCHEMIST): a multicentre, double-blind, randomised, placebo-controlled trial and updated meta-analysis. The Lancet. 2025, 406(10504), 705-718. <a href="https://doi.org/10.1016/S0140-6736(25)01194-8" target="_blank" rel="noopener noreferrer">DOI 10.1016/S0140-6736(25)01194-8</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40818851/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0140673625011948" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Michael Walsh, David Collister, Martin Gallagher, Patrick B Mark, Janak R de Zoysa, Jessica Tyrwhitt, Karthik Tennankore, Gilmar Reis, Denis Xavier, Wen J Liu, Li Zuo, Amanda Y Wang, Camilo Félix, Laura Sola, Mustafa Arici, Russell Villanueva, Vivekanand Jha, Dalton Précoma, Christian G Rabbat, Sheik Sulthan Alavudeen, Atiya R Faruqui, Mavel López-Flecher, Lonnie Pyne, Ron Wald, Fei Yuan, Kumar Balasubramanian, Shun Fu Lee, Alena Kuptsova, Courtney Christou, P J Devereaux, ACHIEVE Investigators. Spironolactone versus placebo in patients undergoing maintenance dialysis (ACHIEVE): an international, parallel-group, randomised controlled trial. The Lancet. 2025, 406(10504), 695-704. <a href="https://doi.org/10.1016/S0140-6736(25)01198-5" target="_blank" rel="noopener noreferrer">DOI 10.1016/S0140-6736(25)01198-5</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40818850/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0140673625011985" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Yifan Zhu, Juan Li, Zhongping Huang, Fengping Qiu. Mineralocorticoid receptor antagonists in dialysis patients after ACHIEVE and ALCHEMIST: updated systematic review and meta-analysis of 14 randomized trials. Renal Failure. 2026, 48(1), 2656561. <a href="https://doi.org/10.1080/0886022X.2026.2656561" target="_blank" rel="noopener noreferrer">DOI 10.1080/0886022X.2026.2656561</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42056760/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.tandfonline.com/doi/full/10.1080/0886022X.2026.2656561" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>J K Inrig, E Z Oddone, V Hasselblad, Barbara Gillespie, U D Patel, D Reddan, R Toto, J Himmelfarb, J F Winchester, J Stivelman, R M Lindsay, L A Szczech. Association of intradialytic blood pressure changes with hospitalization and mortality rates in prevalent ESRD patients. Kidney International. 2007, 71(5), 454-461. <a href="https://doi.org/10.1038/sj.ki.5002077" target="_blank" rel="noopener noreferrer">DOI 10.1038/sj.ki.5002077</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/17213873/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253815523934" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Jula K Inrig, Peter Van Buren, Catherine Kim, Wanpen Vongpatanasin, Thomas J Povsic, Robert Toto. Probing the mechanisms of intradialytic hypertension: a pilot study targeting endothelial cell dysfunction. Clinical Journal of the American Society of Nephrology. 2012, 7(8), 1300-1309. <a href="https://doi.org/10.2215/CJN.10010911" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.10010911</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/22700888/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ovid.com/01277230-201208000-00016" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Jennifer E Flythe, Hui Xue, Katherine E Lynch, Gary C Curhan, Steven M Brunelli. Association of mortality risk with various definitions of intradialytic hypotension. Journal of the American Society of Nephrology. 2015, 26(3), 724-734. <a href="https://doi.org/10.1681/ASN.2014020222" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.2014020222</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/25270068/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ovid.com/00001751-201503000-00024" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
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
    'log_prefix' => 'add_hypertenzia-hemodialyza-vyber-antihypertenziv_article',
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
