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
    'title'        => 'Intravenózne železo pri CKD bez dialýzy: sieťová metaanalýza nenašla rozdiel medzi prípravkami',
    'slug'         => 'iv-zelezo-ckd-bez-dialyzy-sietova-metaanalyza',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Sieťová metaanalýza 26 skúšaní: intravenózne železo zvyšuje hemoglobín pri CKD bez dialýzy viac než perorálne, v multicentrických skúšaniach len o 3,4 až 5,5 g/l. Rozdiel medzi prípravkami sa nepreukázal.',
    'content'      => <<<'HTML'
<p>Intravenózne železo zvyšuje hemoglobín u dospelých s chronickou chorobou obličiek (CKD), ktorí nie sú liečení dialýzou, pravdepodobne viac než perorálne železo. Nová sieťová metaanalýza randomizovaných skúšaní však ukazuje, že veľkosť tohto rozdielu je neistá. V celej sieti sa priemerný rozdiel podľa prípravku pohybuje od 6,4 do 8,4 g/l, v multicentrických skúšaniach len od 3,4 do 5,5 g/l a 95 % predikčné intervaly pri všetkých štyroch prípravkoch zahŕňajú nulu [1]. Rozdiel medzi jednotlivými intravenóznymi prípravkami sa nepreukázal a autori výslovne upozorňujú, že to neznamená ich rovnocennosť.</p>

<p>Prácu publikoval 19. decembra 2026 v časopise Journal of Nephrology štvorčlenný tím z Bahiana School of Medicine and Public Health v brazílskom Salvadore [1]. Prichádza rok po odporúčaniach KDIGO 2026 pre anémiu pri CKD, ktoré u pacientov mimo hemodialýzy nechávajú voľbu medzi perorálnym a intravenóznym železom na hodnotách a preferenciách pacienta a výber intravenózneho prípravku riešia iba neodstupňovaným praktickým bodom [2]. Metaanalýza teda vstupuje do otázky, ktorú odporúčania zámerne nechali otvorenú. Jej hlavné posolstvo je skôr zdržanlivé: z hemoglobínu sa poradie prípravkov určiť nedá a rozdiely, na ktorých v praxi záleží, treba hľadať najmä v bezpečnostnom profile.</p>

<figure>
<a href="img/iv-zelezo-ckd-bez-dialyzy-sietova-metaanalyza.webp" rel="noopener noreferrer" target="_blank"><img src="img/iv-zelezo-ckd-bez-dialyzy-sietova-metaanalyza.webp" alt="Priesvitná oblička, štyri sklené liekovky s tmavým roztokom železa a niekoľko tabliet perorálneho železa." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna k porovnaniu intravenózneho a perorálneho železa pri chronickej chorobe obličiek bez dialýzy. Nejde o snímku konkrétneho pacienta ani prípravku.</figcaption>
</figure>

<h2>Klinická otázka a čo jej predchádzalo</h2>

<p>Odporúčanie 2.4 KDIGO 2026 navrhuje u ľudí s anémiou a CKD, ktorí nie sú liečení hemodialýzou, použiť perorálne alebo intravenózne železo podľa hodnôt a preferencií pacienta, stupňa anémie a deficitu železa a podľa relatívnej účinnosti, znášanlivosti, dostupnosti a ceny jednotlivých možností. Má stupeň 2D, teda ide o slabé odporúčanie opreté o veľmi nízku istotu dôkazov, a podľa pracovnej skupiny sa vzťahuje aj na peritoneálnu dialýzu, príjemcov transplantovanej obličky a deti [2]. Prahy na začatie liečby a ich súvislosti podrobne rozoberá samostatný článok portálu o <a href="article.php?slug=zelezo-anemia-ckd-kdigo-2026-erbp">železe pri anémii v CKD podľa KDIGO 2026 a komentára ERBP</a>.</p>

<p>Pracovná skupina KDIGO opiera toto odporúčanie o 13 skúšaní, ktoré priamo porovnávali intravenózne a perorálne železo u 1 868 dospelých s CKD bez dialýzy, ktorí nedostávali prostriedky stimulujúce erytropoézu (ESA) ani inhibítory prolylhydroxylázy faktora indukovaného hypoxiou (HIF-PHI), a o päť randomizovaných skúšaní s 800 dospelými, ktorí ESA už dostávali [2]. Intravenózne železo v nich zvyšovalo hemoglobín približne o 3 až 5 g/l viac než perorálne. Jasný vplyv na celkovú mortalitu, kardiovaskulárne príhody, infekcie, závažné nežiaduce udalosti či potrebu transfúzií sa nepreukázal, istota dôkazov však bola veľmi nízka a intervaly spoľahlivosti zahŕňali významný prínos aj významnú škodu. Perorálne železo je lacné, nevyžaduje ďalšie návštevy zdravotníckeho zariadenia a šetrí žily, ktoré bude pacient neskôr potrebovať na vytvorenie arteriovenózneho prístupu. Pracovná skupina preto nedala ani jednej ceste systematickú prednosť [2].</p>

<p>O výbere intravenózneho prípravku hovorí praktický bod 2.4: má ho určovať cena, preferencia pacienta, bezpečnosť, znášanlivosť a odporúčané dávkovacie schémy [2]. Komentár European Renal Best Practice (ERBP) považuje túto formuláciu za príliš všeobecnú a dopĺňa, že rozhodovať majú aj konkrétne klinické okolnosti. Ako príklad uvádza karboxymaltózu železitú, ktorú u čerstvo transplantovaných pacientov neodporúča pre vysoké riziko ťažkej hypofosfatémie. U európskych pacientov s CKD bez dialýzy, na peritoneálnej dialýze a po transplantácii odporúča podávať intravenózne železo vo vyšších jednotlivých dávkach s menším počtom podaní, a to so zreteľom na náklady, počet návštev, dopravu, šetrenie miest pre cievny prístup a kvalitu života [3].</p>

<p>Širší dôkazový základ k ceste podania zhŕňa prehľad Cochrane z roku 2019, ktorý zahŕňa aj dialyzovaných pacientov a príjemcov štepu. V 39 štúdiách s 3 852 účastníkmi intravenózne železo zvyšovalo hemoglobín v priemere o 0,72 g/dl, teda približne o 7 g/l (95 % interval spoľahlivosti, IS, 0,39 až 1,05 g/dl), a zvyšovalo podiel pacientov, ktorí dosiahli cieľový hemoglobín (relatívne riziko 1,71; 95 % IS 1,43 až 2,04) [4]. Na druhej strane zvyšovalo výskyt alergických reakcií alebo hypotenzie (relatívne riziko 3,56; 95 % IS 1,88 až 6,74; v absolútnych číslach 24 oproti 7 na 1 000 pacientov) a znižovalo gastrointestinálne nežiaduce účinky (150 oproti 319 na 1 000). Pre mortalitu (relatívne riziko 1,12; 95 % IS 0,64 až 1,94) ani kvalitu života dôkazy nestačili; istota bola nízka alebo veľmi nízka [4]. Kým otázka cesty podania mala pomerne ustálenú odpoveď, pre výber konkrétneho intravenózneho prípravku je priamych porovnaní málo.</p>

<h2>Prečo perorálne železo často nestačí: hepcidín a vstrebávanie</h2>

<p>Hepcidín je pečeňový hormón, ktorý blokuje feroportín, jediný známy exportér železa z buniek. Tým obmedzuje vstrebávanie železa v enterocytoch aj jeho uvoľňovanie z makrofágov. Pri CKD sa na zvýšení hepcidínu podieľa zápal aj znížené vylučovanie obličkami, čo vysvetľuje, prečo perorálne železo u časti pacientov zlyháva aj pri dobrej adherencii.</p>

<p>Menej známe je, že hepcidín zvyšuje aj samotná dávka perorálneho železa. U 54 mladých žien s feritínom ≤ 20 µg/l bez anémie zvýšili dávky ≥ 60 mg železa hepcidín ešte o 24 hodín neskôr a frakčné vstrebávanie nasledujúcej dávky kleslo o 35 až 45 %. Šesťnásobne vyššia dávka (40 až 240 mg) zvýšila množstvo vstrebaného železa len trojnásobne, zo 6,7 na 18,1 mg [5]. V nadväzujúcom randomizovanom skúšaní u žien s vyčerpanými zásobami železa bolo kumulatívne frakčné vstrebávanie pri podávaní 60 mg každý druhý deň 21,8 % oproti 16,3 % pri každodennom podávaní a celkovo sa vstrebalo 175,3 oproti 131,0 mg. Rozdelenie dennej dávky 120 mg na dve dávky vstrebávanie nezlepšilo a zvýšilo hepcidín [6]. Odporúčania KDIGO z týchto prác preberajú údaj, že podávanie 60 mg každý druhý deň zvyšuje vstrebávanie o 34 %, zároveň však priznávajú, že pri CKD to nebolo dostatočne skúmané, a porovnanie dávkovania každý druhý deň s každodenným u pacientov bez dialýzy zaraďujú medzi výskumné priority [2]. Prenos týchto zistení na staršiu, zápalom zaťaženú populáciu s CKD je teda zatiaľ hypotéza, nie overený postup.</p>

<p>Intravenózne železo črevnú bariéru obchádza. Väčšina prípravkov sa najprv vychytáva v makrofágoch retikuloendotelového systému, ktoré železo postupne odovzdávajú transferínu [2]. Pre bezpečnosť je dôležitý ďalší mechanizmus: niektoré prípravky vrátane karboxymaltózy železitej zvyšujú intaktný fibroblastový rastový faktor 23 (FGF23), pravdepodobne v súvislosti so sacharidovým obalom komplexu [2]. Nasleduje strata fosfátu močom, pokles kalcitriolu, sklon k hypokalciémii a sekundárna hyperparatyreóza [7]. Tento rozdiel medzi prípravkami je biologicky podložený a v randomizovaných skúšaniach dobre merateľný [8].</p>

<h2>Ako bola metaanalýza urobená</h2>

<p>Autori prehľadali PubMed, Embase, CENTRAL a dva registre klinických skúšaní a zaradili randomizované skúšania intravenózneho železa u dospelých s CKD bez dialýzy. Protokol registrovali v databáze PROSPERO (CRD420261385327) [1]. Zmenu hemoglobínu syntetizovali sieťovou metaanalýzou s náhodnými efektmi vo frekventistickom aj bayesovskom rámci, s perorálnym železom ako referenciou. Výsledky týkajúce sa fosfátu spracovali opisne, bez kvantitatívnej syntézy. Istotu dôkazov hodnotili nástrojmi CINeMA a GRADE [1].</p>

<p>Sieťová metaanalýza spája priame porovnania (napríklad karboxymaltóza železitá oproti perorálnemu železu) s nepriamymi, odvodenými cez spoločný komparátor. Predpokladom je tranzitivita: skúšania v rôznych vetvách siete sa nesmú systematicky líšiť v ničom, čo ovplyvňuje účinok, napríklad v závažnosti anémie, súbežnej liečbe ESA, dávke železa alebo dĺžke sledovania. Pri porovnaní intravenóznych prípravkov medzi sebou je tento predpoklad zraniteľný, pretože každý prípravok sa podáva v inej schéme a v inej celkovej dávke.</p>

<p>Pre tento článok bol dostupný iba štruktúrovaný abstrakt; plný text je u vydavateľa za prístupovou bránou. Z abstraktu nevieme, aké perorálne prípravky a dávky slúžili ako komparátor, aká bola dĺžka sledovania, koľko pacientov dostávalo ESA, ako bola definovaná hypersenzitívna reakcia, aké bolo riziko skreslenia jednotlivých skúšaní ani koľko priamych porovnaní medzi intravenóznymi prípravkami sieť obsahovala. Abstrakt uvádza, že rešerš siahala do decembra 2026, hoci podľa záznamu v PubMed bol rukopis prijatý na posúdenie 31. októbra 2026. Môže ísť o aktualizáciu rešerše počas recenzného konania; bez plného textu to nemožno overiť.</p>

<h2>Výsledky</h2>

<p>Do prehľadu bolo zaradených 26 skúšaní, z ktorých 16 so 6 279 účastníkmi prispelo do siete pre hemoglobín [1]. Oproti perorálnemu železu boli priemerné rozdiely v hemoglobíne tieto:</p>

<div class="table-responsive" role="region" aria-label="Rozdiel v hemoglobíne oproti perorálnemu železu podľa intravenózneho prípravku" tabindex="0"><table>
<caption>Priemerný rozdiel v hemoglobíne oproti perorálnemu železu v sieťovej metaanalýze [1]. Pôvodné hodnoty v g/dl sú prepočítané na g/l (krát 10).</caption>
<thead><tr><th scope="col">Intravenózny prípravok</th><th scope="col">Priemerný rozdiel (95 % IS)</th><th scope="col">95 % predikčný interval</th><th scope="col">Istota dôkazov</th></tr></thead>
<tbody>
<tr><th scope="row">Karboxymaltóza železitá</th><td>8,4 g/l (4,3 až 12,4)</td><td>zahŕňa nulu</td><td>veľmi nízka</td></tr>
<tr><th scope="row">Sacharát železa</th><td>7,5 g/l (3,3 až 11,8)</td><td>zahŕňa nulu</td><td>veľmi nízka</td></tr>
<tr><th scope="row">Derizomaltóza železitá</th><td>6,7 g/l (0,9 až 12,4)</td><td>zahŕňa nulu</td><td>nízka</td></tr>
<tr><th scope="row">Ferumoxytol</th><td>6,4 g/l (1,2 až 11,6)</td><td>zahŕňa nulu</td><td>nízka</td></tr>
<tr><th scope="row">Iba multicentrické skúšania</th><td>3,4 až 5,5 g/l podľa prípravku</td><td>neuvedené v abstrakte</td><td>neuvedené v abstrakte</td></tr>
</tbody>
</table></div>

<p>Medzi intravenóznymi prípravkami navzájom sa rozdiel v hemoglobíne nezistil, s veľmi nízkou istotou. Karboxymaltóza železitá podľa autorov môže znižovať fosfát viac než ostatné prípravky železa; tento záver vychádza zo štyroch skúšaní a má nízku istotu. Hypersenzitívna reakcia sa vyskytla u 10 z 897 pacientov liečených intravenóznym železom a u žiadneho z 752 pacientov liečených perorálne, čo zodpovedá rozdielu rizík 12,0 na 1 000 pacientov (95 % IS 2,2 až 21,8) [1].</p>

<p>Autori uzatvárajú, že intravenózne železo môže pri CKD bez dialýzy zvyšovať hemoglobín viac než perorálne, veľkosť prínosu je však neistá a môže byť menšia ako 0,5 g/dl, teda 5 g/l. Rozdiely medzi prípravkami sa nepreukázali a neprítomnosť rozdielu nepovažujú za dôkaz rovnocennosti [1].</p>

<h2>Ako čítať tieto čísla</h2>

<p><strong>Interval spoľahlivosti a predikčný interval nehovoria o tom istom.</strong> Interval spoľahlivosti opisuje neistotu odhadu priemerného účinku naprieč skúšaniami. Predikčný interval zohľadňuje aj rozdiely medzi skúšaniami a hovorí, v akom rozpätí možno očakávať účinok v novom prostredí. To, že všetky predikčné intervaly zahŕňajú nulu, znamená, že pri existujúcej heterogenite nemožno vylúčiť prostredie, v ktorom intravenózne železo hemoglobín oproti perorálnemu nezvýši viac. Neznamená to, že účinok neexistuje.</p>

<p><strong>Multicentrické skúšania ukazujú menší účinok.</strong> Pri obmedzení na multicentrické skúšania klesli odhady na 3,4 až 5,5 g/l [1]. Takýto vzorec sa v metaanalýzach často spája s tým, že menšie skúšania z jedného pracoviska účinok nadhodnocujú, či už pre metodické slabiny alebo pre selektívne publikovanie. Bez plného textu je to len pravdepodobné vysvetlenie, nie overený záver. Je však pozoruhodné, že rozsah 3,4 až 5,5 g/l sa takmer presne kryje s odhadom 3 až 5 g/l, ku ktorému dospela nezávislá rešeršná skupina KDIGO [2]. Dva prístupy s odlišnou metodikou tak vedú k podobnému číslu, ktoré je pravdepodobne realistickejšie než bodové odhady celej siete.</p>

<p><strong>Hemoglobín je náhradný ukazovateľ.</strong> Abstrakt neuvádza výsledky pre mortalitu, hospitalizácie, kardiovaskulárne príhody, potrebu ESA, transfúzie ani kvalitu života. Či je rozdiel 3 až 5 g/l klinicky významný, najmä u pacientov, ktorí ešte nedostávajú ESA, považuje za neisté aj pracovná skupina KDIGO [2]. Pre porovnanie: skúšanie FIND-CKD hodnotilo odpoveď ako vzostup hemoglobínu aspoň o 10 g/l [9].</p>

<p><strong>Neprítomnosť rozdielu nie je dôkaz rovnocennosti.</strong> Bodové odhady jednotlivých prípravkov sa líšia najviac o 2 g/l a ich intervaly spoľahlivosti sa široko prekrývajú. Poradie podľa bodového odhadu, v ktorom je karboxymaltóza železitá prvá, preto nemožno čítať ako jej prevahu. Na preukázanie rovnocennosti by bolo treba vopred stanovenú hranicu a interval, ktorý celý leží v jej vnútri. Takú analýzu abstrakt neopisuje.</p>

<p><strong>Prípravok sa nedá oddeliť od dávky.</strong> V skúšaní REPAIR-IDA dostali pacienti dve dávky karboxymaltózy železitej po 750 mg, teda spolu 1 500 mg, kým v porovnávacej vetve až päť dávok sacharátu železa po 200 mg, teda najviac 1 000 mg [10]. Rozdiel medzi „prípravkami“ v sieti je preto vždy aj rozdielom medzi dávkovacími schémami a celkovým podaným železom.</p>

<h2>Priame porovnania: čo pridávajú jednotlivé skúšania</h2>

<p><strong>FIND-CKD</strong> randomizovalo 626 pacientov s CKD bez dialýzy, anémiou a deficitom železa, ktorí neboli liečení ESA, v pomere 1 : 1 : 2 na karboxymaltózu železitú s cieľovým feritínom 400 až 600 µg/l, karboxymaltózu železitú s cieľovým feritínom 100 až 200 µg/l alebo perorálne železo, so sledovaním 56 týždňov [9]. Primárny ukazovateľ, teda potreba inej liečby anémie alebo dva po sebe idúce hemoglobíny pod 100 g/l, nastal u 23,5 %, 32,2 % a 31,8 % pacientov. Rozdiel oproti perorálnemu železu bol významný len pre vetvu s vyšším cieľovým feritínom: pomer rizík (HR) 0,65; 95 % IS 0,44 až 0,95. Vzostup hemoglobínu aspoň o 10 g/l dosiahlo v tejto vetve viac pacientov (HR 2,04; 95 % IS 1,52 až 2,72). Výskyt nežiaducich udalostí bol porovnateľný [9]. Z pohľadu siete je dôležité, že pri nižšom cieľovom feritíne sa karboxymaltóza železitá od perorálneho železa v primárnom ukazovateli nelíšila: rozhodovala dávkovacia stratégia, nie samotný prípravok.</p>

<p><strong>REPAIR-IDA</strong> porovnalo u 2 584 pacientov s CKD bez dialýzy karboxymaltózu železitú (2 × 750 mg v priebehu týždňa) so sacharátom železa (200 mg v najviac piatich infúziách počas 14 dní) [10]. Priemerný vzostup hemoglobínu do 56. dňa bol 11,3 oproti 9,2 g/l (95 % IS rozdielu 1,3 až 2,8 g/l) a vzostup aspoň o 10 g/l dosiahlo 48,6 oproti 41,0 % pacientov. V primárnom zloženom bezpečnostnom ukazovateli sa skupiny nelíšili, v skupine s karboxymaltózou však bolo viac protokolom definovaných, prevažne prechodných hypertenzných epizód [10]. Ide o štatisticky významný, ale malý rozdiel pri vyššej celkovej dávke.</p>

<p><strong>FERWON-NEPHRO</strong> randomizovalo 1 538 pacientov s CKD bez dialýzy (priemerná eGFR 35,5 ml/min/1,73 m²) v pomere 2 : 1 na jednorazovú dávku 1 000 mg derizomaltózy železitej alebo sacharát železa po 200 mg až v piatich dávkach [11]. Závažné alebo ťažké hypersenzitívne reakcie sa vyskytli u 0,3 % oproti 0 % pacientov (rozdiel rizík 0,29 %; 95 % IS -0,19 až 0,77). Zložené kardiovaskulárne nežiaduce udalosti, sekundárny ukazovateľ otvoreného skúšania, boli zriedkavejšie pri derizomaltóze (4,1 oproti 6,9 %; p = 0,025). Hemoglobín stúpal rýchlejšie v prvých štyroch týždňoch a zmena do 8. týždňa splnila kritérium noninferiority [11].</p>

<p><strong>Ferumoxytol oproti sacharátu železa</strong> porovnalo skúšanie fázy II so 162 pacientmi, v ktorom boli spolu zaradení dialyzovaní aj nedialyzovaní pacienti s CKD [12]. Hemoglobín sa do 5. týždňa zvýšil o 8 oproti 7 g/l, rozdiel 1 g/l (95 % IS -2 až 4 g/l), a profil nežiaducich udalostí bol podobný.</p>

<p>Staršia sieťová metaanalýza z roku 2020 (34 skúšaní, celá populácia s CKD vrátane dialyzovaných, výsledok nedostatočná odpoveď na liečbu) radila ferumoxytol a karboxymaltózu železitú medzi najúčinnejšie prípravky [13]. Nová práca takéto poradie nepotvrdzuje, čo ilustruje, aké krehké je poradie v sieťových metaanalýzach postavené na malých rozdieloch a nepriamych porovnaniach.</p>

<p>Mimo nefrológie priniesla v roku 2026 sieťová metaanalýza u pacientov s anémiou z nedostatku železa rôznej etiológie podobný obraz: karboxymaltóza železitá v prvých 4 až 8 týždňoch rýchlejšie dopĺňala zásoby železa, za cenu vyššieho rizika hypofosfatémie, a vplyv na hemoglobín bol pri karboxymaltóze a derizomaltóze vo väčšine časových bodov porovnateľný [14].</p>

<h2>Bezpečnosť: infekcie, kardiovaskulárne príhody a hypersenzitivita</h2>

<p>Najväčšou výhradou voči intravenóznemu železu pri CKD bez dialýzy zostáva skúšanie REVOKE [15]. Pacienti v štádiu G3 a G4 s anémiou z nedostatku železa dostali buď perorálny síran železnatý (69 pacientov, 325 mg trikrát denne počas 8 týždňov), alebo sacharát železa (67 pacientov, 200 mg každé dva týždne, spolu 1 g). Primárnym ukazovateľom bol sklon meranej glomerulovej filtrácie počas dvoch rokov. Nezávislá rada pre monitorovanie bezpečnosti skúšanie predčasne ukončila: rozdiel v sklone glomerulovej filtrácie bol nepravdepodobný (rozdiel -0,35 ml/min/1,73 m²; 95 % IS -2,9 až 2,3), zato v intravenóznej vetve bolo viac závažných nežiaducich udalostí. Závažných kardiovaskulárnych príhod bolo 55 u 17 pacientov oproti 36 u 19 pacientov v perorálnej vetve (upravený pomer incidencií 2,51; 95 % IS 1,56 až 4,04), hospitalizácií pre infekciu pomer incidencií 2,12 (95 % IS 1,24 až 3,64) [15].</p>

<p>Výsledok REVOKE nemožno ignorovať, ale ani zovšeobecniť. Ide o malé skúšanie, ktoré nebolo navrhnuté na bezpečnostné výsledky, a vyšší počet príhod v intravenóznej vetve pripadal na menší počet pacientov, čo naznačuje zhlukovanie opakovaných udalostí. FIND-CKD s väčším počtom pacientov rozdiel v kardiovaskulárnych ani infekčných príhodách nezistilo [9], prehľad Cochrane nenašiel rozdiel v mortalite [4] a rešeršná skupina KDIGO nezistila jasný vplyv na tvrdé výsledky, pri veľmi nízkej istote [2]. Komentár ERBP pripomína, že hoci skúšania zvýšené riziko infekcií nepreukázali, ich protokoly počas infekcie podávanie železa prerušovali, a podporuje praktický bod o dočasnom prerušení liečby pri systémovej infekcii [3].</p>

<p>Hypersenzitívne reakcie sú pri moderných prípravkoch zriedkavé, ale reálne. Nová metaanalýza ich zistila u 10 z 897 pacientov liečených intravenózne a u nikoho z 752 liečených perorálne [1]; z abstraktu však nie je jasné, či ide o všetky reakcie, alebo len o závažné. Prehľad Cochrane uvádza pre alergické reakcie alebo hypotenziu 24 oproti 7 na 1 000 pacientov [4]. V skúšaní FIRM u 1 997 pacientov s anémiou z nedostatku železa rôznej etiológie sa stredne ťažké až ťažké hypersenzitívne reakcie vrátane anafylaxie alebo stredne ťažká až ťažká hypotenzia vyskytli u 0,6 % pacientov po ferumoxytole a u 0,7 % po karboxymaltóze železitej, bez jedinej anafylaxie [16]. Systematický prehľad z roku 2026, ktorý zahrnul 11 268 pacientov z randomizovaných skúšaní, uvádza závažné alebo ťažké hypersenzitívne reakcie u 0,14 % pacientov po derizomaltóze železitej, 0,59 % po karboxymaltóze železitej a 0,50 % po ferumoxytole [17]. Pomer pre derizomaltózu oproti karboxymaltóze bol 0,21, ale 95 % interval vierohodnosti 0,03 až 1,73 zahŕňa jednotku, takže ani tu rozdiel nie je preukázaný [17].</p>

<p>Praktické zásady sa preto netýkajú voľby prípravku, ale prostredia podania. Podľa KDIGO 2026 sa intravenózne železo má podávať len tam, kde vedia zvládnuť akútnu hypersenzitívnu a hypotenznú reakciu, bez prekročenia maximálnej jednotlivej dávky. Premedikácia kortikoidmi alebo antihistaminikami nie je rutinne potrebná a testovacia dávka sa spravidla nevyžaduje, pretože jej znášanlivosť riziko reakcie nepredpovedá [2]. Praktické súvislosti rýchlejšieho podania rozoberá článok o <a href="article.php?slug=60-minutova-infuzia-dextranu-zeleza-bezpecnost-prax">60-minútovej infúzii dextránu železa</a>.</p>

<h2>Fosfát, FGF23 a kosť</h2>

<p>Záver metaanalýzy, že karboxymaltóza železitá môže znižovať fosfát viac než ostatné prípravky, stojí len na štyroch skúšaniach a má nízku istotu [1]. Mechanizmus a veľkosť účinku sú však dobre doložené mimo siete. V dvoch identicky navrhnutých randomizovaných skúšaniach s 245 pacientmi s anémiou z nedostatku železa, z ktorých boli pacienti so zníženou funkciou obličiek vylúčení, viedla karboxymaltóza železitá (750 mg v 0. a 7. deň) k hypofosfatémii pod 2,0 mg/dl (približne 0,65 mmol/l, prepočet redakcie) u 75,0 % a 73,7 % pacientov, derizomaltóza železitá (1 000 mg jednorazovo) u 7,9 % a 8,1 % [8]. Upravený rozdiel rizík bol -67,0 % (95 % IS -77,4 až -51,5) a -65,8 % (95 % IS -76,6 až -49,8) [8]. V skúšaní FIRM bola hypofosfatémia po ferumoxytole 0,4 % a po karboxymaltóze železitej 38,7 % [16].</p>

<p>Pre CKD bez dialýzy je k dispozícii len malé exploratívne dvojito zaslepené skúšanie ExplorIRON-CKD s 26 pacientmi v štádiu G3a až G5 [18]. Intaktný FGF23 sa jeden až dva dni po prvej dávke zvýšil o 146,1 % po karboxymaltóze železitej a o 3,0 % po derizomaltóze železitej (mediány). Fosfát po karboxymaltóze klesol, s významným rozdielom dva týždne po prvej dávke, výraznejšie klesol aj 1,25-dihydroxyvitamín D a menili sa ukazovatele kostného obratu [18]. Ide o biochemické náhradné ukazovatele v malom súbore, nie o klinické zlomeniny.</p>

<p>Klinické dôsledky opisujú prehľadové práce. Pretrvávajúca hypofosfatémia môže viesť k myopatii, osteomalácii a zlomeninám [7]. Medzi rizikové faktory patria opakované infúzie, závažnosť deficitu železa a zachovaná funkcia obličiek; súbežný deficit vitamínu D alebo hyperparatyreóza zvyšujú riziko metabolického ochorenia kostí [19]. Príznaky, ako únava, bolesti svalov a kostí, sa prekrývajú s príznakmi samotného deficitu železa, čo diagnostiku oneskoruje [19, 20]. KDIGO 2026 odporúča sledovať fosfát najmä u príjemcov transplantovanej obličky, v skorších štádiách CKD a pri opakovanom podávaní [2].</p>

<p>Regulačné orgány na riziko reagovali opakovane. Po hodnotení periodických správ o bezpečnosti parenterálnych prípravkov železa dospel Výbor pre hodnotenie farmakovigilančných rizík (PRAC) Európskej agentúry pre lieky (EMA) k záveru, že príčinná súvislosť medzi karboxymaltózou železitou a hypofosfatemickou osteomaláciou je prinajmenšom primerane možná. Súhrn charakteristických vlastností lieku bol doplnený o odporúčanie sledovať fosfát pri opakovaných vyšších dávkach, dlhodobej liečbe a rizikových faktoroch a pri pretrvávajúcej hypofosfatémii liečbu prehodnotiť [21]. Dňa 3. septembra 2026 začal PRAC na žiadosť rakúskej liekovej agentúry preskúmanie podľa článku 31 smernice 2001/83/ES, ktoré sa týka všetkých injekčných prípravkov železa [20]. Podnetom boli hlásenia závažnej hypofosfatémie vrátane osteomalácie aj po jednej alebo dvoch dávkach karboxymaltózy železitej u ľudí bez známych rizikových faktorov a prípady oneskorenej diagnózy. Rozsah preskúmania bol rozšírený na všetky injekčné prípravky, pretože podobné prípady boli hlásené aj pri iných z nich. K 21. decembru 2026 je postup podľa stránky EMA v štádiu hodnotenia [20]. Za povšimnutie stojí, že informácia o lieku uvádza hypofosfatémiu po karboxymaltóze ako častú, teda najviac u jedného z desiatich pacientov [20], kým v skúšaniach so systematickým meraním fosfátu bola jej incidencia výrazne vyššia [8, 16]. Rozdiel môže súvisieť s definíciou, populáciou a frekvenciou meraní.</p>

<p>Pre nefrológa z toho vyplýva interpretácia, ktorú údaje priamo netestovali, ale ktorá je v súlade s mechanizmom aj s odporúčaniami: riziko hypofosfatémie je najvyššie tam, kde obličky ešte dokážu na FGF23 odpovedať fosfatúriou, teda v skorších štádiách CKD a po transplantácii [2, 3, 19]. V štádiu G4 a G5, kde prevažuje sklon k hyperfosfatémii, je jeho klinický význam pravdepodobne menší, systematické údaje pre túto skupinu však chýbajú.</p>

<h2>Ferumoxytol a európske podmienky</h2>

<p>Ferumoxytol bol v Európskej únii registrovaný 15. júna 2012 pod názvom Rienso. Dňa 13. apríla 2015 Európska komisia registráciu zrušila na žiadosť držiteľa, ktorý uviedol, že liek natrvalo stiahne z trhu z obchodných dôvodov [22]. Komentár ERBP potvrdzuje, že ferumoxytol sa v EÚ nepredáva [3]. Údaje o ferumoxytole v sieti preto pre rozhodovanie v slovenskej ambulancii nemajú priamy význam. Prakticky sa voľba zužuje na karboxymaltózu železitú, derizomaltózu železitú, sacharát železa a ďalšie prípravky z tabuľky 4 odporúčaní KDIGO 2026 [2]. Aktuálnu dostupnosť a podmienky úhrady jednotlivých prípravkov na Slovensku treba overiť v platnom zozname kategorizovaných liekov; tento článok ich neoveruje.</p>

<h2>Osobitné skupiny</h2>

<p><strong>Pokročilá CKD pred dialýzou.</strong> U pacientov v štádiu G4 a G5, u ktorých sa plánuje hemodialýza, je šetrenie žíl predlaktia argumentom pre perorálne železo, ak je účinné a dobre znášané [2], a pre schémy s menším počtom intravenóznych podaní, ak je intravenózne železo potrebné [3]. Abstrakt metaanalýzy výsledky podľa eGFR neuvádza.</p>

<p><strong>Peritoneálna dialýza.</strong> KDIGO 2026 používa pre peritoneálnu dialýzu rovnaké prahy na začatie liečby ako pre CKD bez dialýzy a odporúčanie 2.4 na ňu výslovne vzťahuje [2]. Či metaanalýza zahŕňala pacientov na peritoneálnej dialýze, z abstraktu nevyplýva.</p>

<p><strong>Hemodialýza.</strong> Táto populácia do analýzy nepatrí. Proaktívne podávanie sacharátu železa v skúšaní PIVOTAL u 2 141 hemodialyzovaných pacientov znížilo výskyt zloženého kardiovaskulárneho ukazovateľa alebo úmrtia (29,3 oproti 32,3 %; HR 0,85; 95 % IS 0,73 až 1,00) a potrebnú dávku ESA [23]. Tento výsledok nemožno preniesť na pacientov bez dialýzy; KDIGO 2026 uvádza randomizované overenie proaktívneho vysokodávkového intravenózneho železa u pacientov mimo hemodialýzy medzi výskumnými prioritami [2].</p>

<p><strong>Transplantácia obličky.</strong> Odporúčanie 2.4 sa vzťahuje aj na príjemcov štepu [2]. Pre pretrvávajúcu hyperparatyreózu a nadbytok FGF23 ERBP u čerstvo transplantovaných pacientov karboxymaltózu železitú neodporúča, alebo pri jej podaní požaduje tesné sledovanie fosfátu [3].</p>

<p><strong>Súbežné srdcové zlyhávanie.</strong> Skúšania s tvrdými výsledkami pochádzajú z kardiológie a nevyberali pacientov podľa CKD. V skúšaní IRONMAN s 1 137 pacientmi so srdcovým zlyhávaním a deficitom železa bol pomer výskytu primárneho ukazovateľa (opakované hospitalizácie pre srdcové zlyhávanie a kardiovaskulárne úmrtie) po derizomaltóze železitej 0,82 (95 % IS 0,66 až 1,02; p = 0,070) [24]. V skúšaní HEART-FID s 3 065 pacientmi karboxymaltóza železitá oproti placebu hierarchický zložený ukazovateľ významne neovplyvnila (pomer víťazstiev 1,10; 99 % IS 0,99 až 1,23) [25]. Tieto práce riešia inú klinickú otázku a nemožno ich použiť ako dôkaz pre liečbu anémie pri CKD bez dialýzy.</p>

<p><strong>Starší a krehkí pacienti.</strong> Abstrakt neuvádza výsledky podľa veku. Počet návštev, doprava a mobilita, ktoré odporúčania uvádzajú medzi kritériami voľby, majú u nich väčšiu váhu [2, 3].</p>

<h2>Čo z toho vyplýva pre prax</h2>

<p><strong>Čo ukazujú údaje.</strong> Intravenózne železo zvyšuje hemoglobín viac než perorálne, pravdepodobne o 3 až 5 g/l [1, 2], bez preukázaného rozdielu medzi prípravkami [1], za cenu zriedkavých hypersenzitívnych reakcií [1, 4]. Karboxymaltóza železitá vyvoláva hypofosfatémiu výrazne častejšie než derizomaltóza železitá alebo ferumoxytol [8, 16].</p>

<p><strong>Čo hovoria odporúčania.</strong> KDIGO 2026 necháva voľbu cesty podania na pacientovi a klinickej situácii a odporúča prejsť z perorálneho na intravenózne železo, ak optimálny perorálny režim po 1 až 3 mesiacoch nestačí alebo ho pacient zle znáša [2]. ERBP s tým súhlasí, zdôrazňuje klinické okolnosti pri výbere prípravku a pre Európu odporúča menej časté podania vyšších dávok [3].</p>

<p><strong>Interpretácia.</strong> Keďže z hemoglobínu nevyplýva prednosť žiadneho prípravku, rozumné je vyberať podľa bezpečnostného profilu, počtu potrebných podaní a dostupnosti. U pacienta v štádiu G3, po transplantácii, s deficitom vitamínu D, s hyperparatyreózou alebo s plánom opakovaného podávania má zmysel uprednostniť prípravok s menším vplyvom na fosfát, alebo pri karboxymaltóze železitej fosfát kontrolovať. Opiera sa o mechanizmus, skúšania mimo CKD a odporúčania, nie o priame porovnanie klinických výsledkov.</p>

<p><strong>Čo zostáva hypotézou.</strong> Či podávanie perorálneho železa každý druhý deň zlepší jeho účinnosť pri CKD [2, 6], či má proaktívne intravenózne železo pri CKD bez dialýzy podobný prínos ako pri hemodialýze [2, 23] a či menší vplyv na fosfát znamená menej zlomenín a osteomalácie v tejto populácii, zatiaľ nevieme.</p>

<h2>Limity</h2>

<p>Hlavným obmedzením tohto spracovania je, že vychádza iba z abstraktu. Chýbajú údaje o charakteristike zaradených skúšaní, rizikách skreslenia, dávkach, dĺžke sledovania, súbežnej liečbe ESA, definícii hypersenzitivity a o konzistencii priamych a nepriamych dôkazov v sieti. Nepodarilo sa overiť ani záznam v PROSPERO, ani financovanie a konflikty záujmov autorov. Meno posledného autora, José A. Moura-Neto, sa nachádza aj v zozname členov pracovnej skupiny KDIGO 2026 pre anémiu [2]; zhodu mien uvádzame pre úplnosť, bez hodnotenia jej významu.</p>

<p>Samotná metaanalýza má limity, ktoré autori priznávajú: nízku až veľmi nízku istotu dôkazov, predikčné intervaly zahŕňajúce nulu, menší účinok v multicentrických skúšaniach a opisné spracovanie fosfátu zo štyroch skúšaní. K tomu pristupuje náhradný ukazovateľ namiesto výsledkov dôležitých pre pacientov, nemožnosť oddeliť účinok prípravku od dávky a malý počet hypersenzitívnych reakcií, pre ktorý je odhad rozdielu rizík nepresný.</p>

<h2>Záver</h2>

<p>Sieťová metaanalýza 26 randomizovaných skúšaní potvrdzuje, že intravenózne železo zvyšuje hemoglobín pri CKD bez dialýzy viac než perorálne, ale rozdiel je pravdepodobne menší, než naznačujú staršie odhady, a v multicentrických skúšaniach bodové odhady neprekračujú 5,5 g/l. Medzi intravenóznymi prípravkami sa rozdiel v hemoglobíne nenašiel, čo nie je dôkaz ich zameniteľnosti. Pri výbere prípravku tak do popredia vystupuje bezpečnosť, najmä riziko hypofosfatémie po karboxymaltóze železitej, ktoré je predmetom prebiehajúceho preskúmania EMA, a praktické okolnosti: počet podaní, šetrenie žíl a dostupnosť. Rozhodnutie medzi perorálnou a intravenóznou cestou zostáva podľa odporúčaní KDIGO 2026 otázkou spoločného rozhodovania s pacientom.</p>

<h2>Zdroje</h2>
<ol>
<li><small><em>João Pedro Vieira de Melo, Eduardo França Magalhães, Luan Portugal Villas Boas, José A Moura-Neto. Intravenous iron formulations in non-dialysis kidney disease: a network meta-analysis. Journal of Nephrology. 2026, aajag316. Epub 19. 12. 2026. <a href="https://doi.org/10.1093/joneph/aajag316" target="_blank" rel="noopener noreferrer">DOI 10.1093/joneph/aajag316</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43220026/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/joneph/advance-article/doi/10.1093/joneph/aajag316/9261455" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Marcello Tonelli, Jeffery S. Berns, Biykem Bozkurt, Rebecca S. Cheung, Yarieli Cuevas, Emmanuel E. Effa, Michele F. Eisenga, Steven Fishbane, Yelena Z. Ginzburg, Volker H. Haase, S. Susan Hedayati, Siah Kim, José A. Moura-Neto, Evi V. Nagler, Patrick Rossignol, Manisha Sahay, Tetsuhiro Tanaka, Angela Yee-Moon Wang, David C. Wheeler, Jodie L. Babitt; Kidney Disease: Improving Global Outcomes (KDIGO) Anemia Work Group. KDIGO 2026 Clinical Practice Guideline for the Management of Anemia in Chronic Kidney Disease (CKD). Kidney International. 2026, 109(1S), S1-S99. <a href="https://doi.org/10.1016/j.kint.2025.06.006" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2025.06.006</a> · bez záznamu v PubMed · <a href="https://kdigo.org/guidelines/anemia-in-ckd/" target="_blank" rel="noopener noreferrer">KDIGO</a></em></small></li>
<li><small><em>Lucia Del Vecchio, Aleix Cases, Michele F Eisenga, Jolanta Małyszko, Jonathan Barratt, Davide Bolignano. KDIGO 2026 Clinical Practice Guideline for Anemia in Chronic Kidney Disease (CKD): a commentary from the European Renal Best Practice (ERBP). Nephrology Dialysis Transplantation. 2026, 41(8), 1554-1572. Oprava: Nephrology Dialysis Transplantation. 2026, 41(11), 2095, DOI 10.1093/ndt/gfag192. <a href="https://doi.org/10.1093/ndt/gfag014" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfag014</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41604211/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/ndt/article/41/8/1554/8443332" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Emma L O'Lone, Elisabeth M Hodson, Ionut Nistor, Davide Bolignano, Angela C Webster, Jonathan C Craig. Parenteral versus oral iron therapy for adults and children with chronic kidney disease. Cochrane Database of Systematic Reviews. 2019, (2), CD007857. <a href="https://doi.org/10.1002/14651858.CD007857.pub3" target="_blank" rel="noopener noreferrer">DOI 10.1002/14651858.CD007857.pub3</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30790278/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.cochranelibrary.com/cdsr/doi/10.1002/14651858.CD007857.pub3/full" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Diego Moretti, Jeroen S Goede, Christophe Zeder, Markus Jiskra, Vaiya Chatzinakou, Harold Tjalsma, Alida Melse-Boonstra, Gary Brittenham, Dorine W Swinkels, Michael B Zimmermann. Oral iron supplements increase hepcidin and decrease iron absorption from daily or twice-daily doses in iron-depleted young women. Blood. 2015, 126(17), 1981-1989. <a href="https://doi.org/10.1182/blood-2015-05-642223" target="_blank" rel="noopener noreferrer">DOI 10.1182/blood-2015-05-642223</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/26289639/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://ashpublications.org/blood/article/126/17/1981/34441/Oral-iron-supplements-increase-hepcidin-and" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Nicole U Stoffel, Colin I Cercamondi, Gary Brittenham, Christophe Zeder, Anneke J Geurts-Moespot, Dorine W Swinkels, Diego Moretti, Michael B Zimmermann. Iron absorption from oral iron supplements given on consecutive versus alternate days and as single morning doses versus twice-daily split dosing in iron-depleted women: two open-label, randomised controlled trials. The Lancet Haematology. 2017, 4(11), e524-e533. <a href="https://doi.org/10.1016/S2352-3026(17)30182-5" target="_blank" rel="noopener noreferrer">DOI 10.1016/S2352-3026(17)30182-5</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/29032957/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2352302617301825" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Benedikt Schaefer, Moritz Tobiasch, Sonja Wagner, Bernhard Glodny, Herbert Tilg, Myles Wolf, Heinz Zoller. Hypophosphatemia after intravenous iron therapy: Comprehensive review of clinical findings and recommendations for management. Bone. 2022, 154, 116202. <a href="https://doi.org/10.1016/j.bone.2021.116202" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.bone.2021.116202</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34534708/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S8756328221003689" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Myles Wolf, Janet Rubin, Maureen Achebe, Michael J Econs, Munro Peacock, Erik A Imel, Lars L Thomsen, Thomas O Carpenter, Thomas Weber, Vincent Brandenburg, Heinz Zoller. Effects of Iron Isomaltoside vs Ferric Carboxymaltose on Hypophosphatemia in Iron-Deficiency Anemia: Two Randomized Clinical Trials. JAMA. 2020, 323(5), 432-443. <a href="https://doi.org/10.1001/jama.2019.22450" target="_blank" rel="noopener noreferrer">DOI 10.1001/jama.2019.22450</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32016310/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://jamanetwork.com/journals/jama/fullarticle/2760391" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Iain C Macdougall, Andreas H Bock, Fernando Carrera, Kai-Uwe Eckardt, Carlo Gaillard, David Van Wyck, Bernard Roubert, Jacqueline G Nolen, Simon D Roger; FIND-CKD Study Investigators. FIND-CKD: a randomized trial of intravenous ferric carboxymaltose versus oral iron in patients with chronic kidney disease and iron deficiency anaemia. Nephrology Dialysis Transplantation. 2014, 29(11), 2075-2084. <a href="https://doi.org/10.1093/ndt/gfu201" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfu201</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/24891437/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/ndt/article-lookup/doi/10.1093/ndt/gfu201" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Jane E Onken, David B Bregman, Robert A Harrington, David Morris, John Buerkert, Douglas Hamerski, Hussain Iftikhar, Roberto Mangoo-Karim, Edouard R Martin, Carlos O Martinez, George Edward Newman, Wajeh Y Qunibi, Dennis L Ross, Bhupinder Singh, Mark T Smith, Angelia Butcher, Todd A Koch, Lawrence T Goodnough. Ferric carboxymaltose in patients with iron-deficiency anemia and impaired renal function: the REPAIR-IDA trial. Nephrology Dialysis Transplantation. 2014, 29(4), 833-842. <a href="https://doi.org/10.1093/ndt/gft251" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gft251</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/23963731/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/ndt/article-lookup/doi/10.1093/ndt/gft251" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Sunil Bhandari, Philip A Kalra, Mario Berkowitz, Diogo Belo, Lars L Thomsen, Myles Wolf. Safety and efficacy of iron isomaltoside 1000/ferric derisomaltose versus iron sucrose in patients with chronic kidney disease: the FERWON-NEPHRO randomized, open-label, comparative trial. Nephrology Dialysis Transplantation. 2021, 36(1), 111-120. <a href="https://doi.org/10.1093/ndt/gfaa011" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfaa011</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32049331/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/ndt/article/36/1/111/5734687" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Iain C Macdougall, William E Strauss, Justin McLaughlin, Zhu Li, Frank Dellanna, Joachim Hertel. A randomized comparison of ferumoxytol and iron sucrose for treating iron deficiency anemia in patients with CKD. Clinical Journal of the American Society of Nephrology. 2014, 9(4), 705-712. <a href="https://doi.org/10.2215/CJN.05320513" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.05320513</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/24458078/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC3974353/" target="_blank" rel="noopener noreferrer">PubMed Central</a></em></small></li>
<li><small><em>Marcel Adler, Francisco Herrera-Gómez, Débora Martín-García, Marie Gavid, F Javier Álvarez, Carlos Ochoa-Sangrador. The Impact of Iron Supplementation for Treating Anemia in Patients with Chronic Kidney Disease: Results from Pairwise and Network Meta-Analyses of Randomized Controlled Trials. Pharmaceuticals (Basel). 2020, 13(5), 85. <a href="https://doi.org/10.3390/ph13050085" target="_blank" rel="noopener noreferrer">DOI 10.3390/ph13050085</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32365757/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.mdpi.com/1424-8247/13/5/85" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Francino Machado de Azevedo Filho, Mariana Millan Fachi, Layssa Andrade Oliveira, Haliton Alves de Oliveira, Rosa Camila Lucchetta. Time-dependent trade-offs among intravenous iron formulations for iron-deficiency anemia: a longitudinal systematic review and network meta-analysis. Hematology, Transfusion and Cell Therapy. 2026, 48(2), 106435. <a href="https://doi.org/10.1016/j.htct.2026.106435" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.htct.2026.106435</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41921282/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2531137926001823" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Rajiv Agarwal, John W Kusek, Maria K Pappas. A randomized trial of intravenous and oral iron in chronic kidney disease. Kidney International. 2015, 88(4), 905-914. <a href="https://doi.org/10.1038/ki.2015.163" target="_blank" rel="noopener noreferrer">DOI 10.1038/ki.2015.163</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/26083656/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC4589436/" target="_blank" rel="noopener noreferrer">PubMed Central</a></em></small></li>
<li><small><em>N Franklin Adkinson, William E Strauss, Iain C Macdougall, Kristine E Bernard, Michael Auerbach, Robert F Kaper, Glenn M Chertow, Julie S Krop. Comparative safety of intravenous ferumoxytol versus ferric carboxymaltose in iron deficiency anemia: A randomized trial. American Journal of Hematology. 2018, 93(5), 683-690. <a href="https://doi.org/10.1002/ajh.25060" target="_blank" rel="noopener noreferrer">DOI 10.1002/ajh.25060</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/29417614/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1002/ajh.25060" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Stephen Divers, Christopher Elder, Patrick C Foy, Jason A Freed, Brooke Peters, Johannes Pöhlmann, Richard F Pollock. Systematic review and meta-analysis of hypersensitivity reactions after high-dose IV iron. Blood Advances. 2026, 10(22), 7536-7542. <a href="https://doi.org/10.1182/bloodadvances.2026019945" target="_blank" rel="noopener noreferrer">DOI 10.1182/bloodadvances.2026019945</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42747867/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://ashpublications.org/bloodadvances/article/10/22/7536/570967/Systematic-review-and-meta-analysis-of" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Xenophon Kassianides, Sunil Bhandari. The differential effect of modern intravenous iron on fibroblast growth factor 23 and phosphate in non-dialysis dependent CKD: the exploratory randomized controlled double-blind ExplorIRON-CKD study. BMC Nephrology. 2024, 25(1), 54. <a href="https://doi.org/10.1186/s12882-023-03440-7" target="_blank" rel="noopener noreferrer">DOI 10.1186/s12882-023-03440-7</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38347520/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://bmcnephrol.biomedcentral.com/articles/10.1186/s12882-023-03440-7" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Matthijs Strubbe, Karel David, Bernard Peene, Bert Eeckhout, Bart Van der Schueren, Brigitte Decallonne, Roman Vangoitsenhoven, Dirk Vanderschueren, Leen Antonio. No longer to be ignored: Hypophosphatemia following intravenous iron administration. Reviews in Endocrine and Metabolic Disorders. 2025, 26(1), 125-135. <a href="https://doi.org/10.1007/s11154-024-09926-5" target="_blank" rel="noopener noreferrer">DOI 10.1007/s11154-024-09926-5</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39648248/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://link.springer.com/10.1007/s11154-024-09926-5" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>European Medicines Agency. Parenteral iron-containing medicinal products: referral podľa článku 31 (EMA/REF/0000369747), začiatok postupu 3. 9. 2026, stav k 21. 12. 2026: hodnotenie prebieha. Bez DOI a záznamu v PubMed. <a href="https://www.ema.europa.eu/en/medicines/human/referrals/parenteral-iron-containing-medicinal-products" target="_blank" rel="noopener noreferrer">EMA</a></em></small></li>
<li><small><em>European Medicines Agency, CMDh. Iron (parenteral preparations, except for iron dextran): CMDh scientific conclusions and grounds for the variation, amendments to the product information and timetable for the implementation. PSUSA/00010236/202001. Bez DOI a záznamu v PubMed. <a href="https://www.ema.europa.eu/en/documents/psusa/iron-parenteral-preparations-except-iron-dextran-cmdh-scientific-conclusions-and-grounds-variation-amendments-product-information-and-timetable-implementation-psusa00010236202001_en.pdf" target="_blank" rel="noopener noreferrer">EMA</a></em></small></li>
<li><small><em>European Medicines Agency. Rienso (ferumoxytol): stiahnutá registrácia, európska verejná hodnotiaca správa (EPAR). Bez DOI a záznamu v PubMed. <a href="https://www.ema.europa.eu/en/medicines/human/EPAR/rienso" target="_blank" rel="noopener noreferrer">EMA</a></em></small></li>
<li><small><em>Iain C Macdougall, Claire White, Stefan D Anker, Sunil Bhandari, Kenneth Farrington, Philip A Kalra, John J V McMurray, Heather Murray, Charles R V Tomson, David C Wheeler, Christopher G Winearls, Ian Ford; PIVOTAL Investigators and Committees. Intravenous Iron in Patients Undergoing Maintenance Hemodialysis. The New England Journal of Medicine. 2019, 380(5), 447-458. <a href="https://doi.org/10.1056/NEJMoa1810742" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa1810742</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30365356/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nejm.org/doi/full/10.1056/NEJMoa1810742" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Paul R Kalra, John G F Cleland, Mark C Petrie, Elizabeth A Thomson, Philip A Kalra, Iain B Squire, Fozia Z Ahmed, Abdallah Al-Mohammad, Peter J Cowburn, Paul W X Foley, Fraser J Graham, Alan G Japp, Rebecca E Lane, Ninian N Lang, Andrew J Ludman, Iain C Macdougall, Pierpaolo Pellicori, Robin Ray, Michele Robertson, Alison Seed, Ian Ford; IRONMAN Study Group. Intravenous ferric derisomaltose in patients with heart failure and iron deficiency in the UK (IRONMAN): an investigator-initiated, prospective, randomised, open-label, blinded-endpoint trial. The Lancet. 2022, 400(10369), 2199-2209. <a href="https://doi.org/10.1016/S0140-6736(22)02083-9" target="_blank" rel="noopener noreferrer">DOI 10.1016/S0140-6736(22)02083-9</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36347265/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0140673622020839" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Robert J Mentz, Jyotsna Garg, Frank W Rockhold, Javed Butler, Carmine G De Pasquale, Justin A Ezekowitz, Gregory D Lewis, Eileen O'Meara, Piotr Ponikowski, Richard W Troughton, Yee Weng Wong, Lilin She, Josephine Harrington, Robert Adamczyk, Nicole Blackman, Adrian F Hernandez; HEART-FID Investigators. Ferric Carboxymaltose in Heart Failure with Iron Deficiency. The New England Journal of Medicine. 2023, 389(11), 975-986. <a href="https://doi.org/10.1056/NEJMoa2304968" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2304968</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37632463/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nejm.org/doi/full/10.1056/NEJMoa2304968" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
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
    'log_prefix' => 'add_iv-zelezo-ckd-bez-dialyzy-sietova-metaanalyza_article',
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
