<?php

// Odborný článok: bielkovinove-doplnky-srvatka-kreatin-oblickove-kamene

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
    'title'        => 'Bielkovinové doplnky a obličkové kamene: čo dokazujú štúdie a čo iba zmeny v moči',
    'slug'         => 'bielkovinove-doplnky-srvatka-kreatin-oblickove-kamene',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Srvátkový proteín v krátkej štúdii priemerné zloženie moču nezmenil, u 39 % dobrovoľníkov však vápnik v moči stúpol o viac ako polovicu. Dôkaz, že doplnky zvyšujú výskyt obličkových kameňov, zatiaľ chýba.',
    'content'      => <<<'HTML'
<p>Predstavme si mladého muža s prvou obličkovou kolikou, ktorý popri bežnej strave užíva dve odmerky srvátkového proteínu denne a kreatín. Pýta sa, či si kameň spôsobil doplnkami. Poctivá odpoveď má dve časti. Vysoký príjem bielkovín dokáže zmeniť zloženie moču smerom, ktorý tvorbu kameňov uľahčuje. Že by srvátka, aminokyseliny s rozvetveným reťazcom (BCAA) alebo kreatín naozaj zvyšovali výskyt kameňov, však klinické štúdie zatiaľ nepreukázali.</p>
<p>Podnetom na tento prehľad bola prednáška nefrológa Thomasa Kofmana z parížskej nemocnice Tenon na francúzskom urologickom kongrese 2026, o ktorej informoval Medscape [1]. Kofman pacientov s kolikou užívajúcich doplnky nabáda na opatrnosť, hoci riziko nepovažuje za formálne dokázané. Prešli sme pôvodné práce, o ktoré sa jeho výklad opiera, a doplnili kohortové štúdie a metaanalýzy. Obraz je menej jednoznačný, než naznačuje titulok o proteínoch a kameňoch.</p>
<figure>
<a href="img/bielkovinove-doplnky-srvatka-kreatin-oblickove-kamene.webp" rel="noopener noreferrer" target="_blank"><img src="img/bielkovinove-doplnky-srvatka-kreatin-oblickove-kamene.webp" alt="Jantárové kryštály obličkového kameňa vyrastajú z kôpky srvátkového prášku vedľa odmerky, nad nimi padá kvapka vody." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna k bielkovinovým doplnkom a tvorbe obličkových kameňov. Nejde o snímku konkrétneho pacienta ani výrobku.</figcaption>
</figure>
<h2>Ako môžu bielkoviny podporiť vznik kameňa</h2>
<p>Živočíšne bielkoviny obsahujú sírne aminokyseliny, ktorých oxidáciou vzniká kyselinová záťaž. Oblička na ňu odpovedá vyšším vylučovaním amónia a titrovateľných kyselín, spätným vstrebávaním citrátu a nižšou reabsorpciou vápnika. V moči preto stúpa vápnik, klesá citrát, ktorý kryštalizáciu brzdí, a znižuje sa pH. Kyslý moč zároveň znižuje rozpustnosť kyseliny močovej, ktorej pri príjme purínov z mäsa a rýb pribúda [2].</p>
<p>Najnázornejšie to ukázala metabolická štúdia s desiatimi zdravými osobami na diéte s výrazným obmedzením sacharidov a vysokým podielom bielkovín. Za dva týždne kleslo pH moču zo 6,09 na 5,56, vylučovanie citrátu z 3,98 na 2,34 mmol za deň a vápnik v moči stúpol z 3,99 na 6,44 mmol za deň. Presýtenie moču nedisociovanou kyselinou močovou sa viac ako zdvojnásobilo [3]. Išlo však o celú diétu s obmedzením sacharidov, nie o bežnú stravu doplnenú odmerkou prášku.</p>
<p>Odkiaľ vápnik v moči pochádza, nie je len akademická otázka. V skríženej štúdii s 13 ženami zvýšenie príjmu bielkovín z 1,0 na 2,1 g/kg za deň zvýšilo vápnik v moči z 3,57 na 5,23 mmol za deň. Súčasne stúpla črevná absorpcia vápnika z 18,5 na 26,2 % a podiel močového vápnika kostného pôvodu klesol [4]. V štúdii s obmedzením sacharidov sa naopak vzostup absorpcie dostatočný na vyrovnanie strát nepreukázal [3]. Bielkoviny teda kalciúriu zvyšujú, no kosť pri dostatočnom príjme vápnika a energie nemusí byť jej zdrojom.</p>
<h3>Nie každý kameň reaguje rovnako</h3>
<p>Pri hodnotení doplnku treba vedieť, o aký kameň ide. Pri oxalátovo-vápenatom kameni sú rozhodujúce vápnik, oxalát, citrát a objem moču. Pri urátovom kameni má najväčší význam trvalo kyslý moč, takže pokles pH po vysokej dávke živočíšnych bielkovín môže zavážiť viac než kalciúria. Fosforečnan vápenatý sa naopak vyzráža skôr v menej kyslom moči. Rovnaká zmena stravy preto môže riziko jedného typu kameňa zvýšiť a iného takmer neovplyvniť. Bez rozboru kameňa je rada „vysaďte proteín“ iba odhad.</p>
<h3>Vyššia filtrácia nie je zlepšenie ani poškodenie</h3>
<p>Vyšší príjem bielkovín zvyšuje glomerulovú filtráciu. V metaanalýze zahrnutej do nemeckého súhrnného prehľadu bol rozdiel v priemere 7,18 ml/min/1,73 m² (95 % IS 4,45 až 9,91). Autori prehľadu ho považujú prevažne za fyziologickú odpoveď a zdôrazňujú, že spolu s filtráciou stúpa aj vylučovanie vápnika [2]. Dlhodobý význam tejto hyperfiltrácie u zdravých ľudí sa z krátkych štúdií posúdiť nedá. Pri už prítomnej CKD, jedinej obličke alebo diabete je dôvod na zdržanlivosť silnejší.</p>
<h2>Čo vieme o jednotlivých doplnkoch</h2>
<h3>Srvátkový proteín</h3>
<p>Jediná cielená štúdia u ľudí mala 18 zdravých dobrovoľníkov. Tri dni užívali odmerku srvátkového proteínu a po týždňovej prestávke tri dni albumín. Priemerné vylučovanie vápnika, fosforu, oxalátu, citrátu a kyseliny močovej, pH ani indexy presýtenia sa oproti východiskovému stavu nezmenili. Za priemerom sa však skrýval veľký rozptyl: u 39 % účastníkov stúpol vápnik v moči o viac ako 50 % a pH kleslo u 44 % osôb po srvátke a u 67 % po albumíne [5].</p>
<p>Individuálne výkyvy treba čítať opatrne. Zloženie 24-hodinového moču kolíše zo dňa na deň aj bez zásahu a jediný východiskový zber neumožňuje odlíšiť túto premenlivosť od účinku doplnku. Autori preto právom hovoria o potrebe sledovať najmä ľudí, ktorí už kamene tvoria, nie o dôkaze škodlivosti.</p>
<p>Údaje zo zvierat ukazujú rovnakým smerom. Potkany kŕmené 12 týždňov srvátkovým proteínom mali oproti potkanom na sójovom proteíne viac vápnika a menej citrátu v moči a moč kyslejší. Morfologické ukazovatele obličiek sa nelíšili [6]. Rozdiel medzi živočíšnym a rastlinným zdrojom je zaujímavý, no tvorbu kameňov štúdia priamo nehodnotila.</p>
<h3>Aminokyseliny s rozvetveným reťazcom</h3>
<p>Vplyv BCAA na tvorbu kameňov u ľudí podľa Kofmana nikto neskúmal [1]. Dostupná je randomizovaná štúdia 28 bežcov na 100 km, z ktorých časť dostala 50 g aminokyselinového koncentrátu vrátane 20 g BCAA. Ukazovatele funkcie obličiek ani poškodenia svalov sa medzi skupinami nelíšili [7]. Jednorazová záťaž však nevypovedá o mesiacoch užívania.</p>
<h3>Kreatín</h3>
<p>O kreatíne a kameňoch existuje jediná kazuistika: športovec po litotripsii užíval dva mesiace kreatín a 14 mesiacov po jeho vysadení bol bez recidívy [8]. Z jedného prípadu sa bezpečnosť odvodiť nedá.</p>
<p>Oveľa dôležitejšie je, čo kreatín robí s kreatinínom. Metaanalýza 26 randomizovaných štúdií s 1 036 účastníkmi zistila vzostup kreatinínu v sére v priemere o 0,14 mg/dl (približne 12 µmol/l; 95 % IS 0,05 až 0,22 mg/dl) a pokles filtrácie počítanej z kreatinínu o 10,75 ml/min. Pri meraní klírensom <sup>51</sup>Cr-EDTA sa pokles nepotvrdil [9]. Ide teda o zmenu ukazovateľa, nie o preukázané poškodenie filtrácie.</p>
<p>Zároveň platí, že dôkaz bezpečnosti je slabší, než sa zvykne tvrdiť. Novší prehľad u zdravých aktívnych dospelých našiel iba jednu malú štúdiu, ktorá filtráciu merala nezávisle od kreatinínu, a tá stratila 43 % účastníkov. Autori istotu dôkazov hodnotia ako nízku až veľmi nízku [10]. Opísaná je aj akútna intersticiálna nefritída u 24-ročného vzpierača, ktorý užíval kreatín spolu s viacerými ďalšími prípravkami. Po ich vysadení sa funkcia obličiek obnovila [11]. Pri takejto kombinácii vinníka určiť nemožno.</p>
<p>Tretia metaanalýza, tentoraz 19 randomizovaných a jednej skríženej štúdie, priniesla takmer rovnaký vzostup kreatinínu, 0,13 mg/dl (95 % IS 0,07 až 0,18). Pokles eGFR o 5,2 ml/min/1,73 m² nebol štatisticky významný a interval siahal od poklesu o 15 po vzostup o 4,6. Autori žiadajú štúdie dlhšie ako rok [12]. Pre prax je dôležité, že vzostup o 12 µmol/l môže u svalnatého človeka posunúť eGFR pod 60 ml/min/1,73 m² a vyvolať nesprávnu diagnózu CKD.</p>
<h2>Športovci: rizikový moč, nie dokázaná choroba</h2>
<p>Často citovaná kórejská štúdia ôsmich vrcholových kulturistov s príjmom bielkovín 4,3 g/kg za deň, z toho asi 28 % z doplnkov, sa niekedy uvádza ako dôkaz, že bielkoviny kalciúriu u športovcov nezvyšujú. To z nej nevyplýva. Bola prierezová, bez kontrolnej skupiny, priemerné vylučovanie vápnika 0,3 g za deň presahovalo hornú hranicu normy a zvýšené ho mali tri z ôsmich osôb [13]. Autori sami uvádzajú, že výsledky slúžia najmä na tvorbu hypotéz.</p>
<p>Z publikovaných priemerov sa dá urobiť aj kontrola vierohodnosti. Kulturisti vylúčili močom 24,7 g močovinového dusíka denne a vážili v priemere 94,9 kg [13]. Podľa zaužívaného Maroniho vzorca, teda 6,25 × (dusík močoviny v moči + 0,031 × hmotnosť), to zodpovedá príjmu približne 173 g bielkovín denne. Z jedálneho záznamu však vyšlo 406 g. Ide o náš orientačný prepočet zo skupinových priemerov a vzorec predpokladá vyrovnanú dusíkovú bilanciu, ktorá pri budovaní svalov neplatí. Taký veľký rozdiel však naznačuje, že skutočný príjem mohol byť podstatne nižší, než uvádzal záznam. Údaj 4,3 g/kg preto nemožno používať ako dôkaz, že extrémny príjem je pre obličky neškodný.</p>
<p>Americká štúdia vysokoškolských športovcov vyhodnotila moč 34 športovcov a 10 nešportovcov. Športovci mali často malý objem moču (medián 1,46 l za deň), nízky citrát, vysoký sodík, ženy vysoký vápnik a muži vysokú kyselinu močovú. Presýtenie oxalátom vápenatým a kyselinou močovou bolo vyššie než u kontrol. Na druhej strane mali viac horčíka, ktorý kryštalizáciu brzdí [14]. Koľkým z nich kameň naozaj vznikol, štúdia nesledovala.</p>
<p>Vysoký sodík a málo moču sú pritom samostatné a ovplyvniteľné faktory. Kto cvičí hodinu v horúcej telocvični a vypije po tréningu 300 ml proteínového nápoja, má problém skôr s vodou než s proteínom.</p>
<h2>Čo hovoria veľké kohorty</h2>
<p>Najrozsiahlejší pohľad ponúkajú tri americké kohorty zdravotníkov s 3 108 264 osoborokmi sledovania a 6 308 prvými kameňmi [15]. Riziko sa líšilo podľa zdroja bielkovín:</p>
<div class="table-responsive" role="region" aria-label="Zdroj bielkovín a riziko obličkových kameňov" tabindex="0">
<table>
<thead><tr><th scope="col">Porovnanie</th><th scope="col">Výsledok</th><th scope="col">Zdroj</th></tr></thead>
<tbody>
<tr><th scope="row">Mliečne bielkoviny, najvyššia oproti najnižšej pätine</th><td>HR 0,84 (95 % IS 0,73 až 0,96) v jednej z troch kohort</td><td>[15]</td></tr>
<tr><th scope="row">Živočíšne nemliečne bielkoviny, najvyššia oproti najnižšej pätine</th><td>HR 1,15 (0,97 až 1,36) u mužov; 1,20 (0,99 až 1,46) v staršej kohorte žien</td><td>[15]</td></tr>
<tr><th scope="row">Draslík v strave, najvyššia oproti najnižšej pätine</th><td>HR od 0,44 do 0,67 vo všetkých troch kohortách</td><td>[15]</td></tr>
<tr><th scope="row">Živočíšne nemliečne bielkoviny, súhrn 4 štúdií</th><td>RR 1,11 (1,03 až 1,20)</td><td>[16]</td></tr>
<tr><th scope="row">Mliečne bielkoviny, súhrn 4 štúdií</th><td>RR 0,91 (0,84 až 0,99)</td><td>[16]</td></tr>
<tr><th scope="row">Spracované mäso, súhrn 2 štúdií</th><td>RR 1,29 (1,10 až 1,51)</td><td>[16]</td></tr>
</tbody>
</table>
</div>
<p><small>HR: pomer hazardov; RR: relatívne riziko; IS: interval spoľahlivosti. Ide o asociácie z pozorovacích štúdií.</small></p>
<p>Mliečne bielkoviny sa teda s vyšším rizikom nespájali, v časti údajov skôr s nižším. Srvátka je mliečna bielkovina, no priame prenesenie tohto zistenia na izolát v prášku by bolo chybou. Mlieko a syry prinášajú aj vápnik, ktorý v čreve viaže oxalát, kým čistený izolát ho môže mať podstatne menej. Kohorty navyše vychádzali z dotazníkov o strave a samotné doplnky neanalyzovali.</p>
<p>Súhrnný prehľad systematických prehľadov, ktorý pripravila Nemecká spoločnosť pre výživu, potvrdil, že vyšší príjem bielkovín zvyšuje vápnik v moči, v priemere o 25 mg (0,6 mmol) za 24 hodín. Súvislosť s výskytom kameňov nezistil, istotu tohto záveru však označil iba za „možnú“ a pripomenul, že chýbajú údaje z desaťročí [2]. To nie je v rozpore s metaanalýzou vyššie. Celkový príjem bielkovín a konkrétny zdroj, najmä mäso, sú dve rôzne expozície.</p>
<p>Staršia analýza jednej z týchto kohort sledovala 45 619 mužov počas 14 rokov a pridáva dva praktické detaily. Živočíšne bielkoviny sa s kameňmi spájali iba u mužov s BMI pod 25 kg/m² (RR 1,38; 95 % IS 1,05 až 1,81). Príjem vitamínu C aspoň 1 000 mg denne sa spájal s RR 1,41 (1,11 až 1,80) oproti príjmu pod 90 mg [17]. Vitamín C sa pritom bežne pridáva do prípravkov pre športovcov a pacient ho k proteínu často ani nepripočíta. Analýza podľa BMI je podskupinová a treba ju brať ako podnet, nie ako pravidlo.</p>
<p>Vysoký príjem tekutín sa v tej istej kohorte spájal s RR 0,71 (0,59 až 0,85) a draslík s RR 0,54 (0,42 až 0,68) [17]. Oba odhady sú výraznejšie než čokoľvek, čo sa zistilo pri bielkovinách. Kým sa budeme sporiť o srvátku, tieto dva faktory má pacient k dispozícii hneď.</p>
<h2>Kto kamene už tvorí, má iné pravidlá</h2>
<p>Pre pacienta s opakovanými kalciovými kameňmi máme lepší dôkaz než pre zdravého športovca. V päťročnej randomizovanej štúdii 120 mužov s idiopatickou hyperkalciúriou mala recidívu pätina mužov na diéte s bežným obsahom vápnika a zníženým príjmom živočíšnych bielkovín a soli (12 zo 60), kým pri tradičnej nízkovápnikovej diéte to bolo 23 zo 60. Relatívne riziko bolo 0,49 (95 % IS 0,24 až 0,98) [18].</p>
<p>Štúdia menila naraz vápnik, bielkoviny aj soľ, preto podiel samotných bielkovín nevyčísľuje. Jej posolstvo je však v praxi dobre použiteľné: neobmedzovať vápnik, obmedziť soľ a držať živočíšne bielkoviny na rozumnej miere. Metabolické vyšetrenie rizikových pacientov a diétne opatrenia sú súčasťou odporúčaní Americkej urologickej asociácie z roku 2026 [19], ktoré sme rozobrali <a href="article.php?slug=oblickove-kamene-aua-2026-prevencia-liecba">v samostatnom článku</a>.</p>
<p>Samotná rada pri prvej kolike pritom často nestačí. Po diagnóze kameňa sa v troch amerických kohortách, spolu 7 095 ľudí s potvrdeným kameňom, príjem tekutín zvýšil v porovnaní s ostatnými len o 47 ml denne. Príjem živočíšnych bielkovín sa významne nezmenil a príjem sodíka mierne stúpol [20]. Ak má zmena vydržať, potrebuje konkrétny cieľ a kontrolu.</p>
<h2>Koľko bielkovín je veľa</h2>
<p>Kofman pripomína, že na rekreačný šport do troch tréningov týždenne stačí bežný odporúčaný príjem okolo 0,8 až 1 g/kg za deň a že priemerný Francúz prijíma približne 1,4 g/kg. Väčšina jeho pacientov preto doplnky podľa neho nepotrebuje [1]. Pri vrcholovom silovom tréningu a v období redukcie hmotnosti sú ciele vyššie a doplnok môže byť praktický.</p>
<p>Iná situácia je pri chronickej chorobe obličiek (CKD). KDIGO 2024 navrhuje pri štádiách G3 až G5 príjem 0,8 g/kg za deň a pri riziku progresie varuje pred príjmom nad 1,3 g/kg za deň [21]. Otázka kameňa tu ustupuje otázke filtrácie, acidózy a fosfátov. Dialyzovaný pacient má naopak potrebu bielkovín vyššiu a doplnok mu môže odporučiť nefrológ s nutričným terapeutom.</p>
<h3>Príklad prepočtu</h3>
<p>Hypotetický muž s hmotnosťou 80 kg, ktorý cvičí trikrát týždenne, prijme bežnou stravou 100 g bielkovín denne, teda 1,25 g/kg. Dve odmerky srvátkového proteínu po 25 g ho posunú na 150 g, približne na 1,9 g/kg. To je hodnota uvádzaná pre vrcholových vytrvalcov pod dohľadom [1], nie pre rekreačného cvičenca. Ak má za sebou koliku a vymočí 1,2 litra denne, má zmysel začať pridaním tekutín a návratom k 1 g/kg, nie hľadaním iného prášku.</p>
<p>Rovnaký výpočet s hmotnosťou 60 kg a eGFR 38 ml/min/1,73 m² vedie k inému záveru. Už jedna odmerka navyše k 60 g bielkovín zo stravy znamená 1,4 g/kg, čo pri CKD s rizikom progresie prekračuje hranicu, pred ktorou KDIGO varuje [21].</p>
<h2>Praktický postup v ambulancii</h2>
<ol>
<li><strong>Pýtať sa menovite.</strong> Pacient proteín, kreatín, BCAA ani predtréningovú zmes často nepovažuje za lieky a sám ich neuvedie. Patrí sem aj vitamín C vo vysokej dávke.</li>
<li><strong>Spočítať celok.</strong> Rozhoduje denný príjem na kilogram hmotnosti z jedla aj doplnkov, nie počet odmeriek.</li>
<li><strong>Pred zberom moču nič nemeniť.</strong> Prvý 24-hodinový moč má odrážať obvyklú stravu, tréning aj doplnky. Druhý zber po ich vysadení alebo znížení ukáže, či práve tento pacient patrí medzi tých, ktorým kalciúria stúpa.</li>
<li><strong>Sledovať objem, sodík, vápnik, citrát, kyselinu močovú a pH.</strong> Vylučovanie močoviny pomôže odhadnúť skutočný príjem bielkovín.</li>
<li><strong>Najprv voda a soľ.</strong> Dostatočný objem moču, menej sodíka, bežný príjem vápnika z jedla a viac ovocia a zeleniny majú oporu lepšiu než zákaz konkrétneho prášku.</li>
<li><strong>Kreatinín u užívateľa kreatínu overiť.</strong> Pri nejasnom vzostupe pomôže cystatín C, močový nález a kontrola po vysadení. Albuminúria, hematúria alebo zlý klinický stav sa kreatínom vysvetľovať nesmú.</li>
</ol>
<h2>Hranice dôkazov</h2>
<p>Najväčšou slabinou celej témy je zámena ukazovateľa za výsledok. Vyšší vápnik v moči je rizikový faktor, nie kameň. Štúdie doplnkov trvali dni až mesiace, zahŕňali jednotky až desiatky zdravých ľudí a výskyt kameňov nesledovali. Kohorty ho sledovali, no zasa nehodnotili doplnky. Chýba štúdia, ktorá by oboje spojila, ideálne u ľudí s predchádzajúcim kameňom.</p>
<p>Východiskový text je novinárskym záznamom kongresovej prednášky. Kofmanova obava z budúcej epidémie kalciových kameňov je názorom odborníka, údaje ju zatiaľ nepodporujú ani nevyvracajú.</p>
<h2>Záver</h2>
<p>Zdravému človeku, ktorý dostatočne pije a drží rozumný celkový príjem bielkovín, nemožno na základe dnešných dôkazov povedať, že si odmerkou srvátky privodí kameň. Pri pacientovi, ktorý kameň už mal, je opatrnosť na mieste: časť ľudí môže reagovať výrazným vzostupom kalciúrie a rozhodnúť má opakovaný zber moču, nie dojem. A pri kreatíne si treba dať pozor najmä na to, aby sme zmenený kreatinín nezamenili za chorú obličku.</p>
<h2>Súvisiace články</h2>
<ul>
<li><a href="article.php?slug=protein-kreatin-uz-nie-su-len-fitness-tema-nefrologia">Proteín a kreatín už nie sú výhradne „fitness téma“</a></li>
<li><a href="article.php?slug=vyssi-prijem-bielkovin-merana-gfr-renis">Vyšší príjem bielkovín a meraná glomerulová filtrácia v kohorte RENIS</a></li>
<li><a href="article.php?slug=oblickove-kamene-aua-2026-prevencia-liecba">Obličkové kamene podľa AUA 2026</a></li>
</ul>
<h2>Zdroje</h2>
<ol>
<li><small><em>Nathalie Raffier. High-Protein Diets and Kidney Stone Risk. Medscape, 17. 12. 2026. Sekundárny zdroj. <a href="https://www.medscape.com/viewarticle/high-protein-diets-and-kidney-stone-risk-2026a1001d36" target="_blank" rel="noopener noreferrer">Medscape</a></em></small></li>
<li><small><em>Thomas Remer, Nicole Kalotai, Anna M Amini, Andreas Lehmann, Annemarie Schmidt, Heike A Bischoff-Ferrari, Sarah Egert, Sabine Ellinger, Anja Kroke, Tilman Kühn, Stefan Lorkowski, Katharina Nimptsch, Lukas Schwingshackl, Armin Zittermann, Bernhard Watzl, Roswitha Siener, German Nutrition Society. Protein intake and risk of urolithiasis and kidney diseases: an umbrella review of systematic reviews for the evidence-based guideline of the German Nutrition Society. European journal of nutrition. 2023, 62(5), 1957-1975. <a href="https://doi.org/10.1007/s00394-023-03143-7" target="_blank" rel="noopener noreferrer">DOI 10.1007/s00394-023-03143-7</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37133532/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10349749/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Shalini T Reddy, Chia-Ying Wang, Khashayar Sakhaee, Linda Brinkley, Charles Y C Pak. Effect of low-carbohydrate high-protein diets on acid-base balance, stone-forming propensity, and calcium metabolism. American journal of kidney diseases. 2002, 40(2), 265-74. <a href="https://doi.org/10.1053/ajkd.2002.34504" target="_blank" rel="noopener noreferrer">DOI 10.1053/ajkd.2002.34504</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/12148098/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Jane E Kerstetter, Kimberly O O'Brien, Donna M Caseria, Diane E Wall, Karl L Insogna. The impact of dietary protein on calcium absorption and kinetic measures of bone turnover in women. The Journal of clinical endocrinology and metabolism. 2005, 90(1), 26-31. <a href="https://doi.org/10.1210/jc.2004-0179" target="_blank" rel="noopener noreferrer">DOI 10.1210/jc.2004-0179</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/15546911/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Camila Mithie Hattori, Hans-Göran Tiselius, Ita Pfeferman Heilberg. Whey protein and albumin effects upon urinary risk factors for stone formation. Urolithiasis. 2017, 45(5), 421-428. <a href="https://doi.org/10.1007/s00240-017-0975-0" target="_blank" rel="noopener noreferrer">DOI 10.1007/s00240-017-0975-0</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/28331937/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Virginia A Aparicio, Elena Nebot, Mohamed Tassi, Daniel Camiletti-Moirón, Cristina Sanchez-Gonzalez, Jesús M Porres, Pilar Aranda. Whey versus soy protein diets and renal status in rats. Journal of medicinal food. 2014, 17(9), 1011-6. <a href="https://doi.org/10.1089/jmf.2013.0117" target="_blank" rel="noopener noreferrer">DOI 10.1089/jmf.2013.0117</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/25055031/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Beat Knechtle, Claudia Mrazek, Andrea Wirth, Patrizia Knechtle, Christoph Alexander Rüst, Oliver Senn, Thomas Rosemann, Reinhard Imoberdorf, Peter Ballmer. Branched-chain amino acid supplementation during a 100-km ultra-marathon--a randomized controlled trial. Journal of nutritional science and vitaminology. 2012, 58(1), 36-44. <a href="https://pubmed.ncbi.nlm.nih.gov/23007065/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Hesam Addin Akbari, Amine Ghram, Beat Knechtle, Katja Weiss, Helmi Ben Saad. Effect of creatine supplementation on kidney stones recurrence in an athlete: a case report. La Tunisie medicale. 2022, 100(6), 477-480. <a href="https://pubmed.ncbi.nlm.nih.gov/36206067/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC9585689/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Artur de Souza Almeida, Leonardo Olimpio Dias da Silva, Bianca Namie Abe Takahasi, Bruno Damico Terada, Felipe Giraldo Alvarez Gonçalves, Breno Cordeiro Porto, Rodrigo Afonso da Silva Sardenberg, Carlo Camargo Passerotti, Ronaldo Soares Maia, Farid Samaan, Maxton Thoman, Wilson R Molina, Jose Arnaldo Shiomi da Cruz. Impact of creatine supplementation on kidney health: a systematic review and meta-analysis. International urology and nephrology. 2026, 58(12), 5423-5434. <a href="https://doi.org/10.1007/s11255-026-05287-x" target="_blank" rel="noopener noreferrer">DOI 10.1007/s11255-026-05287-x</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42507286/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13768353/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Fathur Agita Raihan, Agus Supriyanta. Creatine supplementation and kidney function in healthy, physically active adults: a systematic review and meta-analysis and the evidence gap in directly measured glomerular filtration. International urology and nephrology. 2026. <a href="https://doi.org/10.1007/s11255-026-05495-5" target="_blank" rel="noopener noreferrer">DOI 10.1007/s11255-026-05495-5</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43050022/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Bjorg Thorsteinsdottir, Joseph P Grande, Vesna D Garovic. Acute renal failure in a young weight lifter taking multiple food supplements, including creatine monohydrate. Journal of renal nutrition. 2006, 16(4), 341-5. <a href="https://doi.org/10.1053/j.jrn.2006.04.025" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.jrn.2006.04.025</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/17046619/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Andreas Tsiaras, Georgios Loufopoulos, Xenophon Theodoridis, Vassilios Liakopoulos, Kalliopi Anna Poulia, Michail Chourdakis. The Effect of Creatine Supplementation on Kidney Function: A Systematic Review and Meta-Analysis of Randomized Controlled Trials. Journal of renal nutrition. 2026, 36(6), 868-880. <a href="https://doi.org/10.1053/j.jrn.2026.04.010" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.jrn.2026.04.010</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42035842/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Hyerang Kim, Saningun Lee, Ryowon Choue. Metabolic responses to high protein diet in Korean elite bodybuilders with high-intensity resistance exercise. Journal of the International Society of Sports Nutrition. 2011, 8, 10. <a href="https://doi.org/10.1186/1550-2783-8-10" target="_blank" rel="noopener noreferrer">DOI 10.1186/1550-2783-8-10</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/21722409/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC3142197/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Katherine M Theisen, Omar Ayyash, Maria Pere, Matthew Ferroni, Julie Riley, Timothy D Averch, Michelle J Semins. Defining 24-hour urine parameters and kidney stone risk of student athletes. Clinical nephrology. 2022, 97(2), 86-92. <a href="https://doi.org/10.5414/CN110355" target="_blank" rel="noopener noreferrer">DOI 10.5414/CN110355</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34784999/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Pietro Manuel Ferraro, Ernest I Mandel, Gary C Curhan, Giovanni Gambaro, Eric N Taylor. Dietary Protein and Potassium, Diet-Dependent Net Acid Load, and Risk of Incident Kidney Stones. Clinical journal of the American Society of Nephrology. 2016, 11(10), 1834-1844. <a href="https://doi.org/10.2215/CJN.01520216" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.01520216</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/27445166/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC5053786/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Farzaneh Asoudeh, Sepide Talebi, Ahmad Jayedi, Wolfgang Marx, Mohammad Taghi Najafi, Hamed Mohammadi. Associations of Total Protein or Animal Protein Intake and Animal Protein Sources with Risk of Kidney Stones: A Systematic Review and Dose-Response Meta-Analysis. Advances in nutrition. 2022, 13(3), 821-832. <a href="https://doi.org/10.1093/advances/nmac013" target="_blank" rel="noopener noreferrer">DOI 10.1093/advances/nmac013</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35179185/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC9156392/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Eric N Taylor, Meir J Stampfer, Gary C Curhan. Dietary factors and the risk of incident kidney stones in men: new insights after 14 years of follow-up. Journal of the American Society of Nephrology. 2004, 15(12), 3225-32. <a href="https://doi.org/10.1097/01.ASN.0000146012.44570.20" target="_blank" rel="noopener noreferrer">DOI 10.1097/01.ASN.0000146012.44570.20</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/15579526/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Loris Borghi, Tania Schianchi, Tiziana Meschi, Angela Guerra, Franca Allegri, Umberto Maggiore, Almerico Novarini. Comparison of two diets for the prevention of recurrent stones in idiopathic hypercalciuria. The New England journal of medicine. 2002, 346(2), 77-84. <a href="https://doi.org/10.1056/NEJMoa010369" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa010369</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/11784873/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Margaret S Pearle, Brian R Matlaga, Jodi A Antonelli, Gary N Asher, Thomas Chi, Ryan S Hsi, Sennett K Kim, Erin Kirkby, Bodo Knudsen, Kevin Koo, Naim M Maalouf, Vernon M Pais, Ann Paris, Kristina L Penniston, Kymora B Scotland, Necole Streeper, Gregory Tasian, Kyle D Wood, Justin B Ziemba. Medical Management of Kidney Stones: AUA Guideline (2026) Part I: Evaluation of Patients With Kidney Stones and Dietary Management of Patients With Calcium Stones. The Journal of urology. 2026, 216(5), 613-622. <a href="https://doi.org/10.1097/JU.0000000000005227" target="_blank" rel="noopener noreferrer">DOI 10.1097/JU.0000000000005227</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42529981/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Pietro Manuel Ferraro, Tamara Da Silva Cunha, Eric N Taylor, Gary C Curhan. Temporal Trends of Dietary Risk Factors after a Diagnosis of Kidney Stones. Clinical journal of the American Society of Nephrology. 2022, 17(1), 83-89. <a href="https://doi.org/10.2215/CJN.09200721" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.09200721</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34799357/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8763147/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group. KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney international. 2024, 105(4S), S117-S314. <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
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
    'log_prefix' => 'add_bielkovinove-doplnky-srvatka-kreatin-oblickove-kamene_article',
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
