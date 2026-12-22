<?php

// Odborný článok: energeticke-napoje-kava-suicidalita-oblicky-krvny-tlak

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
    'title'        => 'Energetické nápoje, káva a riziko samovraždy: čo ukazuje metaanalýza a prečo sa pýtať aj v nefrológii',
    'slug'         => 'energeticke-napoje-kava-suicidalita-oblicky-krvny-tlak',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Metaanalýza 17 štúdií spája energetické nápoje s vyššími šancami na pokus o samovraždu (OR 1,81), kávu s nižším rizikom. Istota dôkazov je nízka a pre nefrológa sú dôležité aj krvný tlak a akútne poškodenie obličiek.',
    'content'      => <<<'HTML'
<p>Energetický nápoj a šálka kávy obsahujú tú istú látku, s duševným zdravím však súvisia opačným smerom. Metaanalýza 17 štúdií s 1 574 548 účastníkmi zistila, že ľudia, ktorí pili aspoň jeden energetický nápoj mesačne, mali vyššie šance na pokus o samovraždu (pomer šancí [OR] 1,81; 95 % interval spoľahlivosti [IS] 1,43 až 2,29). Pitie kávy súviselo s nižším rizikom (pomer rizík [RR] 0,72; 95 % IS 0,53 až 0,98) [1].</p>
<p>Titulok, že energetické nápoje „strojnásobia“ riziko samovraždy, tieto údaje nepodporujú. Najvyšší odhad, OR 2,88, platí pre 21 až 30 nápojov mesačne, týka sa pokusov, nie dokonaných samovrážd, a vyjadruje pomer šancí [1]. Autori sami upozorňujú, že súvislosť pravdepodobne odráža celkový životný štýl. Pre lekára má napriek tomu praktickú hodnotu: otázka na energetické nápoje môže otvoriť rozhovor o spánku, návykových látkach, nálade, krvnom tlaku aj obličkách.</p>
<figure>
<a href="img/energeticke-napoje-kava-suicidalita-oblicky-krvny-tlak.webp" rel="noopener noreferrer" target="_blank"><img src="img/energeticke-napoje-kava-suicidalita-oblicky-krvny-tlak.webp" alt="Neoznačená kovová plechovka s ľadovým leskom a šálka kávy oproti sebe v kontrastnom svetle." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna k porovnaniu energetických nápojov a kávy. Nejde o konkrétny výrobok.</figcaption>
</figure>
<h2>Čo metaanalýza spojila</h2>
<p>Autori prehľadali štyri databázy a zo 665 záznamov zaradili 17 štúdií: deväť o energetických nápojoch, šesť o káve a dve o kofeíne. Sedem pochádzalo z Kórey a päť zo Spojených štátov. Priemerný vek účastníkov bol 15 až 48 rokov a časť prác sa týkala výlučne dospievajúcich, študentov, vojakov, žien alebo pacientov s bipolárnou poruchou [1].</p>
<div class="table-responsive" role="region" aria-label="Výsledky metaanalýzy podľa druhu a množstva nápoja" tabindex="0"><table>
<caption>Energetické nápoje, káva a suicidálne správanie podľa metaanalýzy z roku 2025</caption>
<thead><tr><th scope="col">Expozícia</th><th scope="col">Pokus o samovraždu</th><th scope="col">Samovražedné myšlienky</th></tr></thead>
<tbody>
<tr><th scope="row">Energetické nápoje celkovo</th><td>OR 1,81 (1,43 až 2,29)</td><td>OR 1,96 (1,33 až 2,90)</td></tr>
<tr><th scope="row">1 až 10 mesačne</th><td>OR 1,34 (1,20 až 1,50)</td><td>OR 1,37 (1,09 až 1,71)</td></tr>
<tr><th scope="row">11 až 20 mesačne</th><td>OR 1,61 (1,38 až 1,88)</td><td>OR 2,06 (1,13 až 3,78)</td></tr>
<tr><th scope="row">21 až 30 mesačne</th><td>OR 2,88 (2,49 až 3,34)</td><td>OR 2,78 (1,13 až 6,81)</td></tr>
<tr><th scope="row">Káva celkovo</th><td>RR 0,72 (0,53 až 0,98)</td><td>v hlavnej analýze neuvedené</td></tr>
<tr><th scope="row">Káva, 61 až 90 šálok mesačne</th><td>RR 0,51 (0,39 až 0,66)</td><td>v hlavnej analýze neuvedené</td></tr>
</tbody></table></div>
<p>V zátvorkách sú 95 % intervaly spoľahlivosti. Každý súhrnný odhad vychádza iba zo štyroch štúdií. Pri energetických nápojoch riziko stúpalo s množstvom, pri káve sa pri spotrebe do 30 šálok mesačne významná súvislosť nezistila [1].</p>
<h2>Prečo z toho nevyplýva príčinnosť</h2>
<p>Istota dôkazov podľa systému GRADE bola pri pokusoch o samovraždu nízka a pri samovražedných myšlienkach veľmi nízka. Autori uvádzajú vysokú heterogenitu, najmä preto, že štúdie zisťovali počet nápojov, nie dávku kofeínu [1]. K tomu pristupujú ďalšie dôvody na opatrnosť:</p>
<ul>
<li><strong>Obrátená príčinnosť.</strong> Človek v kríze zle spí, je unavený a po stimulancii siahne častejšie. Nápoj je potom prejavom ťažkostí, nie ich príčinou.</li>
<li><strong>Spoločné rizikové faktory.</strong> Všetkých päť štúdií, ktoré to hodnotili, našlo súvislosť spotreby kofeínu s užívaním návykových látok, najmä alkoholu a cigariet [1].</li>
<li><strong>Odlišná populácia.</strong> Pijani kávy a energetických nápojov sa líšia vekom, pohlavím aj sociálnym prostredím. Porovnanie „káva oproti energetickému nápoju“ nie je priamym porovnaním dvoch skupín v jednej štúdii.</li>
</ul>
<p>Pomer šancí navyše nie je pomer rizík. Pri zriedkavej udalosti sa obe čísla podobajú, pri samovražedných myšlienkach, ktoré sú medzi dospievajúcimi pomerne časté, pomer šancí relatívne riziko nadhodnocuje.</p>
<p>Podobný obraz priniesol systematický prehľad 57 štúdií u detí a mladých ľudí do 21 rokov. Pitie energetických nápojov súviselo s fajčením, alkoholom, inými návykovými látkami, krátkym a nekvalitným spánkom, psychickou nepohodou aj rizikom samovraždy. Autori odporúčajú uplatniť zásadu predbežnej opatrnosti a volajú po dlhodobých štúdiách, ktoré by príčinnosť objasnili [2].</p>
<h2>Môže za rozdiel zloženie?</h2>
<p>Samotný kofeín rozdiel zjavne nevysvetlí, inak by káva súvisela s rizikom rovnakým smerom. Uvažuje sa o cukre, tauríne, guarane, ženšene, rýchlosti vypitia a o kombinácii s alkoholom. Žiadne z týchto vysvetlení zatiaľ nemá dôkaz, ktorý by ho spojil so samovražedným správaním.</p>
<p>Európsky úrad pre bezpečnosť potravín (EFSA) považuje pre zdravých dospelých za bezpečnú jednorazovú dávku kofeínu do 200 mg a dennú spotrebu do 400 mg. Ďalšie zložky energetických nápojov, teda taurín a glukuronolaktón v bežných koncentráciách, by podľa neho bezpečnosť jednorazovej dávky kofeínu do 200 mg nemali ovplyvniť. Koncentráciu kofeínu v týchto nápojoch uvádza na úrovni 300 až 320 mg/l. Pre deti a dospievajúcich údaje na odvodenie bezpečného príjmu nestačia, ako orientačná hodnota môžu slúžiť 3 mg/kg denne [3].</p>
<p>Z toho sa dá vypočítať, že pollitrová plechovka obsahuje približne 150 až 160 mg kofeínu. Dospelý sa dvoma takýmito plechovkami vypitými naraz dostane nad hranicu jednorazovej dávky. Pri dospievajúcom s hmotnosťou 50 kg zodpovedá orientačnej dennej hodnote práve jedna plechovka. Hodnotenie EFSA platí pre zdravú populáciu, nie pre pacientov s CKD, hypertenziou alebo arytmiou.</p>
<h2>Krvný tlak a srdce</h2>
<p>Pre nefrológa je najlepšie doložený krátkodobý vplyv na krvný tlak. Metaanalýza 17 randomizovaných štúdií u zdravých dospelých zistila po vypití energetického nápoja vzostup systolického tlaku o 4,71 mm Hg po 60 až 80 minútach (95 % IS 2,97 až 6,45; stredná istota dôkazov) a diastolického o 4,51 mm Hg po 120 minútach (95 % IS 2,60 až 6,42; nízka istota). Významný vplyv na pokojovú srdcovú frekvenciu ani na interval QTc sa nezistil [4].</p>
<p>Jedna malá skrížená štúdia však naznačuje, že nerozhoduje iba kofeín. Osemnásť mladých dobrovoľníkov vypilo 946 ml energetického nápoja alebo kontrolného nápoja s rovnakým obsahom kofeínu, 320 mg. Po šiestich hodinách bol systolický tlak oproti východiskovej hodnote vyšší o 4,72 mm Hg po energetickom nápoji a o 0,83 mm Hg po samotnom kofeíne (p = 0,01) [5].</p>
<p>Prechodný vzostup o 5 mm Hg zdravému človeku neublíži. U pacienta s nekontrolovanou hypertenziou, ktorý vypije niekoľko plechoviek denne, však môže skresliť meranie v ambulancii aj výsledok 24-hodinového monitorovania. Pred označením hypertenzie za rezistentnú je preto otázka na energetické nápoje namieste. Vplyv dlhodobého pitia na tlak pri CKD tieto práce nehodnotili.</p>
<p>U dospievajúcich je signál podobný. Randomizovaná štúdia so 17 zdravými deťmi a mladistvými porovnala jednorazové vypitie energetického nápoja v množstve prispôsobenom hmotnosti s placebom. Medián 24-hodinového systolického tlaku bol 115,9 oproti 110,6 mm Hg (p = 0,013) a diastolického 66,1 oproti 62,6 mm Hg (p = 0,005) [6]. Súbor je malý, rozdiel sa však udržal v celodennom priemere, nielen v prvej hodine. Pri vyšetrovaní novozistenej hypertenzie u mladistvého má preto otázka na energetické nápoje svoje miesto ešte pred rozsiahlou diagnostikou sekundárnych príčin.</p>
<p>U ľudí s hypertenziou zvýšilo 200 až 300 mg kofeínu systolický tlak v priemere o 8,1 mm Hg (95 % IS 5,7 až 10,6) a diastolický o 5,7 mm Hg (95 % IS 4,1 až 7,4) najmenej na tri hodiny. Pri dvojtýždňovom pravidelnom pití kávy sa vzostup nepozoroval [7]. Naznačuje to vznik tolerancie. Praktický dôsledok je jednoduchý: pred meraním tlaku sa treba spýtať nielen na lieky, ale aj na čas poslednej dávky kofeínu.</p>
<h2>Akútne poškodenie obličiek: zriedkavé kazuistiky, veľké množstvá</h2>
<p>Dôkazy o priamom poškodení obličiek tvoria jednotlivé prípady. Spája ich mimoriadne vysoká spotreba:</p>
<ul>
<li>Muž vo veku 21 rokov pil mesiac dva litre denne. Kreatinín mu stúpol na 10,32 mg/dl (približne 912 µmol/l) a po vysadení sa asi za dva týždne upravil bez dialýzy. Autor našiel v literatúre iba štyri podobné prípady [8].</li>
<li>Muž vo veku 40 rokov pil dva až tri týždne denne približne 3 až 3,5 litra. Kreatinín stúpol z 0,9 na 5,5 mg/dl a do dvoch dní po vysadení sa upravil [9].</li>
<li>U ženy vo veku 62 rokov sa pri nadmernej spotrebe objavilo súčasne akútne poškodenie obličiek a akútna hepatitída, obe s úpravou po vysadení [10].</li>
</ul>
<p>Mechanizmus nie je známy. Do úvahy prichádza hypovolémia, rabdomyolýza, vazokonstrikcia alebo účinok niektorej zložky. Kazuistika nedokáže určiť, čo bolo príčinou, a nehovorí nič o frekvencii. Americký úrad FDA dostal v rokoch 2004 až 2012 spolu 166 hlásení nežiaducich udalostí po energetických nápojoch, zlyhanie obličiek opisovali tri z nich [9]. Pri nejasnom akútnom poškodení obličiek u mladého človeka patrí otázka na energetické nápoje do anamnézy, hneď vedľa nesteroidových antiflogistík, kreatínu a návykových látok.</p>
<h2>Káva a sladené nápoje pri riziku CKD</h2>
<p>Aj pri obličkách vychádza káva z observačných prác priaznivo. Metaanalýza štyroch kohort s 25 849 účastníkmi uviedla u konzumentov kávy nižšie riziko vzniku chronickej choroby obličiek (CKD) (RR 0,87; 95 % IS 0,81 až 0,95) [11]. Opäť ide o asociáciu, nie o dôvod kávu predpisovať.</p>
<p>Pri sladených nápojoch je obraz menej istý, než sa zvykne uvádzať. Porovnanie najvyššej a najnižšej spotreby cukrom sladených nápojov nedosiahlo štatistickú významnosť (RR 1,30; 95 % IS 0,88 až 1,94). Riziko sa zvyšovalo až pri viac ako siedmich porciách týždenne [12]. Energetické nápoje v tejto analýze samostatne hodnotené neboli.</p>
<p>Rozdiel medzi kávou a sladeným nápojom vidno aj pri obličkových kameňoch. V troch veľkých amerických kohortách s 217 883 účastníkmi mali ľudia s najvyšším príjmom kofeínu o 26 až 31 % nižšie riziko prvého kameňa [13]. V príbuznej analýze súviseli cukrom sladené kolové nápoje s rizikom vyšším o 23 % a ostatné sladené nápoje o 33 %, kým káva s kofeínom s rizikom nižším o 26 % [14]. Kam patria energetické nápoje, ktoré spájajú kofeín s cukrom, tieto práce neurčili. Odporúčať ich na prevenciu kameňov by bolo chybou.</p>
<p>Pre pacientov s už prítomnou CKD existuje americká populačná analýza, v ktorej mal vzťah príjmu kofeínu a celkovej mortality tvar písmena U so zlomom pri 277 mg denne. Lineárna súvislosť sa nezistila [15]. Ide o observačný výsledok, ktorý nestačí na určenie odporúčanej dávky. Je však v súlade s opatrnosťou pri vysokom príjme.</p>
<h2>Osobitosti pokročilej CKD a dialýzy</h2>
<p>Pri zlyhaní obličiek sa mení význam zložiek, ktoré zdravý človek ľahko vylúči. Hromadenie taurínu u pacientov so zlyhaním obličiek bolo opísané už pred viac ako dvadsiatimi rokmi [16]. Klinické dôsledky pravidelného pitia nápojov s koncentráciou okolo 4 g/l pri dialýze nepoznáme a bezpečnú dávku nemožno odvodiť z hodnotenia pre zdravú populáciu.</p>
<p>K tomu pristupuje objem, cukor a podľa zloženia aj sodík, draslík alebo fosfátové prísady. Pre pacienta s obmedzením tekutín znamená pollitrová plechovka podstatnú časť denného príjmu. Údaje o obsahu fosfátov nebývajú na obale vyčíslené, preto je užitočné prezrieť zloženie konkrétneho výrobku.</p>
<h2>Samovražedné riziko v nefrológii</h2>
<p>Téma samovrážd sa nefrológie týka aj bez energetických nápojov. V americkom registri bola miera samovrážd u pacientov so zlyhaním obličiek 24,2 na 100 000 pacientorokov, 1,84-krát vyššia ako v bežnej populácii (95 % IS 1,50 až 2,27). Rizikovými faktormi boli okrem iného vek od 75 rokov, mužské pohlavie, závislosť od alkoholu alebo drog a nedávna hospitalizácia pre duševné ochorenie [17].</p>
<p>Taiwanská štúdia so 63 854 dialyzovanými pacientmi zistila štandardizovaný pomer mortality 2,38 (95 % IS 1,99 až 2,82), v prvom roku dialýzy 3,15 [18]. Depresiu potvrdenú klinickým rozhovorom má podľa metaanalýzy 22,8 % dialyzovaných a 21,4 % pacientov s CKD v štádiách 1 až 5 [19]. Prvé mesiace po začatí dialýzy sú teda obdobím, keď má otázka na náladu a beznádej svoje miesto rovnako ako otázka na suchú hmotnosť.</p>
<h2>Keď skríning odhalí depresiu</h2>
<p>Pýtať sa má zmysel iba vtedy, ak po otázke nasleduje pomoc. Pri CKD nie je samozrejmé, že stačí predpísať antidepresívum. V randomizovanej štúdii CAST u pacientov s CKD bez dialýzy a s depresívnou poruchou sa po 12 týždňoch depresívne skóre zmenilo o −4,1 bodu pri sertralíne a o −4,2 bodu pri placebe (p = 0,82). Nauzea alebo vracanie sa pri sertralíne vyskytli u 22,7 % oproti 10,4 % a hnačka u 13,4 % oproti 3,1 % pacientov [20].</p>
<p>Výsledok neznamená, že depresia pri CKD je neliečiteľná alebo že má pacient antidepresívum vysadiť. Hovorí, že účinok sertralínu sa v tejto populácii oproti placebu nepotvrdil a že liečbu treba plánovať so psychiatrom alebo psychológom, sledovať jej účinok a pri zlyhaní ju zmeniť. Zároveň treba riešiť bolesť, svrbenie, nespavosť, anémiu a sociálnu izoláciu.</p>
<p>U pacienta, ktorý užíva psychofarmaká, je otázka na kofeín užitočná aj z farmakologického hľadiska. Davido upozorňuje najmä na klozapín, ktorého hladinu môže kofeín mierne zvýšiť, a na rozpor medzi stimulanciom a liekmi na spanie [21].</p>
<h2>Ako sa pýtať</h2>
<p>Francúzsky psychiater Guillaume Davido, ktorý metaanalýzu komentoval pre Medscape, navrhuje chápať pitie energetických nápojov ako varovný signál a u ľudí s psychickými ťažkosťami sa naň pýtať [21]. V ambulancii stačí niekoľko viet:</p>
<ol>
<li>Koľko kávy, energetických nápojov a iných zdrojov kofeínu pijete v bežný deň a o ktorej posledný?</li>
<li>Prečo ich potrebujete? Únava môže znamenať anémiu, spánkové apnoe, depresiu, urémiu alebo nevhodnú liečbu.</li>
<li>Pijete ich s alkoholom alebo pri športe?</li>
<li>Ako spíte a akú máte v posledných týždňoch náladu?</li>
</ol>
<p>Pri náznaku beznádeje sa treba na samovražedné myšlienky opýtať priamo. Pri aktuálnych myšlienkach s plánom alebo úmyslom pacient nemá odísť sám a potrebuje bezodkladné psychiatrické vyšetrenie. Množstvo vypitých nápojov nie je nástroj na odhad samovražedného rizika a ich vysadenie nenahrádza liečbu.</p>
<h2>Zhrnutie dôkazov</h2>
<p>Pomerne spoľahlivo vieme, že energetické nápoje krátkodobo zvyšujú krvný tlak. Akútne poškodenie obličiek po extrémnych množstvách je možné, ale opísané iba v kazuistikách. Súvislosť so samovražedným správaním je opakovaná a rastie s množstvom, istota dôkazov je však nízka a príčinnosť neoverená. „Ochranný účinok“ kávy je rovnako iba asociáciou.</p>
<p>Zmeniť názor by mohli prospektívne štúdie, ktoré zmerajú dávku kofeínu, východiskový duševný stav, spánok a užívanie iných látok. Dovtedy je energetický nápoj užitočnejší ako téma rozhovoru než ako vysvetlenie samovražedného správania.</p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=alkohol-zdravy-napoj-medicinske-odporucania">Alkohol ako „zdravý nápoj“ a medicínske odporúčania</a></li>
<li><a href="article.php?slug=kava-mikrobiota-lawsonibacter-nefrologicka-prax">Káva, črevná mikrobiota a nefrologická prax</a></li>
</ul>
<h2>Zdroje</h2>
<ol>
<li><small><em>Chen Ee Low, Nicole Shi Min Chew, Sean Loke, Jia Yang Tan, Shayne Phee, Ainsley Ryan Yan Bin Lee, Cyrus Su Hui Ho. Association of Coffee and Energy Drink Intake with Suicide Attempts and Suicide Ideation: A Systematic Review and Meta-Analysis. Nutrients. 2025, 17(11), 1911. <a href="https://doi.org/10.3390/nu17111911" target="_blank" rel="noopener noreferrer">DOI 10.3390/nu17111911</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40507181/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12157705/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://www.mdpi.com/2072-6643/17/11/1911" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>C Ajibo, A Van Griethuysen, S Visram, A A Lake. Consumption of energy drinks by children and young people: a systematic review examining evidence of physical effects and consumer attitudes. Public health. 2024, 227, 274-281. <a href="https://doi.org/10.1016/j.puhe.2023.08.024" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.puhe.2023.08.024</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38228408/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0033350623003189" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>EFSA Panel on Dietetic Products, Nutrition and Allergies (NDA). Scientific Opinion on the safety of caffeine. EFSA Journal. 2015, 13(5). <a href="https://doi.org/10.2903/j.efsa.2015.4102" target="_blank" rel="noopener noreferrer">DOI 10.2903/j.efsa.2015.4102</a> · <a href="https://doi.wiley.com/10.2903/j.efsa.2015.4102" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Pedro I B Gualberto, Vinícius V Benvindo, Gustavo Waclawovsky, Luís F Deresz. Acute effects of energy drink consumption on cardiovascular parameters in healthy adults: a systematic review and meta-analysis of randomized clinical trials. Nutrition reviews. 2024, 82(8), 1028-1045. <a href="https://doi.org/10.1093/nutrit/nuad112" target="_blank" rel="noopener noreferrer">DOI 10.1093/nutrit/nuad112</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37695306/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/nutritionreviews/article/82/8/1028/7268826" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Emily A Fletcher, Carolyn S Lacey, Melenie Aaron, Mark Kolasa, Andrew Occiano, Sachin A Shah. Randomized Controlled Trial of High-Volume Energy Drink Versus Caffeine Consumption on ECG and Hemodynamic Parameters. Journal of the American Heart Association. 2017, 6(5), e004448. <a href="https://doi.org/10.1161/JAHA.116.004448" target="_blank" rel="noopener noreferrer">DOI 10.1161/JAHA.116.004448</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/28446495/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC5524057/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://www.ahajournals.org/doi/10.1161/JAHA.116.004448" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Felix S Oberhoffer, Robert Dalla-Pozza, André Jakob, Nikolaus A Haas, Guido Mandilaras, Pengzhu Li. Energy drinks: effects on pediatric 24-h ambulatory blood pressure monitoring. A randomized trial. Pediatric research. 2023, 94(3), 1172-1179. <a href="https://doi.org/10.1038/s41390-023-02598-y" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41390-023-02598-y</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37061642/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10444612/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://www.nature.com/articles/s41390-023-02598-y" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Arthur Eumann Mesas, Luz M Leon-Muñoz, Fernando Rodriguez-Artalejo, Esther Lopez-Garcia. The effect of coffee on blood pressure and cardiovascular disease in hypertensive individuals: a systematic review and meta-analysis. The American journal of clinical nutrition. 2011, 94(4), 1113-26. <a href="https://doi.org/10.3945/ajcn.111.016667" target="_blank" rel="noopener noreferrer">DOI 10.3945/ajcn.111.016667</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/21880846/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0002916523024814" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Ahmet Murt. Energy drink-induced acute kidney injury: a case report and review of the literature. Journal of medical case reports. 2025, 19(1), 522. <a href="https://doi.org/10.1186/s13256-025-05614-3" target="_blank" rel="noopener noreferrer">DOI 10.1186/s13256-025-05614-3</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41121389/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12539089/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://jmedicalcasereports.biomedcentral.com/articles/10.1186/s13256-025-05614-3" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Elisa Greene, Kristy Oman, Mary Lefler. Energy drink-induced acute kidney injury. The Annals of pharmacotherapy. 2014, 48(10), 1366-70. <a href="https://doi.org/10.1177/1060028014541997" target="_blank" rel="noopener noreferrer">DOI 10.1177/1060028014541997</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/24986632/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.sagepub.com/doi/10.1177/1060028014541997" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Raed Al Yacoub, Debra Luczkiewicz, Christopher Kerr. Acute kidney injury and hepatitis associated with energy drink consumption: a case report. Journal of medical case reports. 2020, 14(1), 23. <a href="https://doi.org/10.1186/s13256-019-2340-0" target="_blank" rel="noopener noreferrer">DOI 10.1186/s13256-019-2340-0</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31992329/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC6988357/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://jmedicalcasereports.biomedcentral.com/articles/10.1186/s13256-019-2340-0" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Thatsaphan Srithongkul, Patompong Ungprasert. Coffee Consumption is Associated with a Decreased Risk of Incident Chronic Kidney Disease: A Systematic Review and Meta-analysis of Cohort Studies. European journal of internal medicine. 2020, 77, 111-116. <a href="https://doi.org/10.1016/j.ejim.2020.04.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ejim.2020.04.018</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32317238/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0953620520301321" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Wei-Cheng Lo, Shih-Hsiang Ou, Chu-Lin Chou, Jin-Shuen Chen, Mei-Yi Wu, Mai-Szu Wu. Sugar- and artificially-sweetened beverages and the risks of chronic kidney disease: a systematic review and dose-response meta-analysis. Journal of nephrology. 2021, 34(6), 1791-1804. <a href="https://doi.org/10.1007/s40620-020-00957-0" target="_blank" rel="noopener noreferrer">DOI 10.1007/s40620-020-00957-0</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33502726/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/joneph/article/34/6/1791/8325846" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Pietro Manuel Ferraro, Eric N Taylor, Giovanni Gambaro, Gary C Curhan. Caffeine intake and the risk of kidney stones. The American journal of clinical nutrition. 2014, 100(6), 1596-603. <a href="https://doi.org/10.3945/ajcn.114.089987" target="_blank" rel="noopener noreferrer">DOI 10.3945/ajcn.114.089987</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/25411295/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC4232021/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S000291652304861X" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Pietro Manuel Ferraro, Eric N Taylor, Giovanni Gambaro, Gary C Curhan. Soda and other beverages and the risk of kidney stones. Clinical journal of the American Society of Nephrology. 2013, 8(8), 1389-95. <a href="https://doi.org/10.2215/CJN.11661112" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.11661112</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/23676355/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC3731916/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://www.ovid.com/01277230-201308000-00017" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Wen-Long Cao, Jian-Duan Zhang, Jing Xiong. Association Between Caffeine Intake and Mortality Among Patients with Chronic Kidney Disease: A Population-Based Study. Current medical science. 2026, 46(1), 212-220. <a href="https://doi.org/10.1007/s11596-025-00160-x" target="_blank" rel="noopener noreferrer">DOI 10.1007/s11596-025-00160-x</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41505074/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://link.springer.com/10.1007/s11596-025-00160-x" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Mohamed E Suliman, Peter Bárány, José C Divino Filho, Bengt Lindholm, Jonas Bergström. Accumulation of taurine in patients with renal failure. Nephrology, dialysis, transplantation. 2002, 17(3), 528-9. <a href="https://doi.org/10.1093/ndt/17.3.528" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/17.3.528</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/11865115/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/ndt/article/17/3/528/1807735" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Manjula Kurella, Paul L Kimmel, Belinda S Young, Glenn M Chertow. Suicide in the United States end-stage renal disease program. Journal of the American Society of Nephrology. 2005, 16(3), 774-81. <a href="https://doi.org/10.1681/ASN.2004070550" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.2004070550</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/15659561/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ovid.com/00001751-200503000-00027" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>I-Ming Chen, Po-Hsien Lin, Vin-Cent Wu, Chi-Shin Wu, Jia-Chi Shan, Shu-Sen Chang, Shih-Cheng Liao. Suicide deaths among patients with end-stage renal disease receiving dialysis: A population-based retrospective cohort study of 64,000 patients in Taiwan. Journal of affective disorders. 2018, 227, 7-10. <a href="https://doi.org/10.1016/j.jad.2017.10.020" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.jad.2017.10.020</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/29045916/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0165032717312685" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Suetonia Palmer, Mariacristina Vecchio, Jonathan C Craig, Marcello Tonelli, David W Johnson, Antonio Nicolucci, Fabio Pellegrini, Valeria Saglimbene, Giancarlo Logroscino, Steven Fishbane, Giovanni F M Strippoli. Prevalence of depression in chronic kidney disease: systematic review and meta-analysis of observational studies. Kidney international. 2013, 84(1), 179-91. <a href="https://doi.org/10.1038/ki.2013.77" target="_blank" rel="noopener noreferrer">DOI 10.1038/ki.2013.77</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/23486521/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253815559279" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>S Susan Hedayati, L Parker Gregg, Thomas Carmody, Nishank Jain, Marisa Toups, A John Rush, Robert D Toto, Madhukar H Trivedi. Effect of Sertraline on Depressive Symptoms in Patients With Chronic Kidney Disease Without Dialysis Dependence: The CAST Randomized Clinical Trial. JAMA. 2017, 318(19), 1876-1890. <a href="https://doi.org/10.1001/jama.2017.17131" target="_blank" rel="noopener noreferrer">DOI 10.1001/jama.2017.17131</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/29101402/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC5710375/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://jamanetwork.com/journals/jama/fullarticle/10.1001/jama.2017.17131" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Veronique Duqueroy, Guillaume Davido. Energy Drinks May Raise Suicide Risk: What to Ask Your Patients. Medscape, 4. 9. 2025. Sekundárny zdroj. <a href="https://www.medscape.com/viewarticle/energy-drinks-may-triple-suicide-risk-coffee-does-opposite-2025a1000ne8" target="_blank" rel="noopener noreferrer">Medscape</a></em></small></li>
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
    'log_prefix' => 'add_energeticke-napoje-kava-suicidalita-oblicky-krvny-tlak_article',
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
