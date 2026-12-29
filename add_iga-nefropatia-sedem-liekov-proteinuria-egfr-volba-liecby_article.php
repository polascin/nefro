<?php

// Odborný článok: iga-nefropatia-sedem-liekov-proteinuria-egfr-volba-liecby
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
    'title'        => 'Sedem liekov na IgA nefropatiu: čo o nich vieme a čo ešte nie',
    'slug'         => 'iga-nefropatia-sedem-liekov-proteinuria-egfr-volba-liecby',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Pri IgA nefropatii pribudli inhibítory APRIL a BAFF aj inhibítory komplementu. Pri časti z nich je doložená stabilizácia filtrácie na 24 mesiacov, pri iných zatiaľ len pokles proteinúrie. Prehľad dôkazov a praktických rozdielov.',
    'content'      => <<<'HTML'
<p>Nefrológ, ktorý sa IgA nefropatii (IgAN) nevenuje denne, má dnes ťažkú úlohu. Za tri roky pribudlo niekoľko registrovaných liekov s odlišným mechanizmom, odlišným spôsobom podania a veľmi odlišnou úrovňou dôkazov. Rozhovor s Brentom Alperom publikovaný na portáli Medscape prináša pohľad lekára, ktorý tieto lieky používa [1]. Ide o sekundárny zdroj a názor jednotlivca; jeho tvrdenia sme overili v pôvodných štúdiách, v odporúčaniach KDIGO 2025 a v registračných informáciách.</p>
<p>Pri jednom bode sa text s registračnými údajmi rozchádza, čo uvádzame nižšie.</p>
<figure>
<a href="img/iga-nefropatia-sedem-liekov-proteinuria-egfr-volba-liecby.webp" rel="noopener noreferrer" target="_blank"><img src="img/iga-nefropatia-sedem-liekov-proteinuria-egfr-volba-liecby.webp" alt="Glomerulus s mezangiálnymi usadeninami, okolo ktorého sa zbiehajú svetelné dráhy z B-lymfocytov a z komplementovej kaskády" width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna: tvorba abnormálneho IgA a aktivácia komplementu ako dva terapeutické ciele pri IgA nefropatii.</figcaption>
</figure>
<h2>Základ sa nemení</h2>
<p>Choroba sa začína tvorbou IgA s nedostatkom galaktózy a protilátok proti nemu. Imunokomplexy sa usádzajú v mezangiu, aktivujú komplement a vedú k zápalu, glomeruloskleróze a intersticiálnej fibróze. Z toho vyplývajú dva smery liečby: znížiť tvorbu patogénneho IgA a potlačiť následky už vzniknutých usadenín.</p>
<p>Podporná liečba zostáva základom pre všetkých. Odporúčania KDIGO 2025 odporúčajú liberálnejší prístup k biopsii a prísnejší cieľ proteinúrie: pod 0,5 g/deň, ideálne pod 0,3 g/deň, pri stabilnej filtrácii. Novým konceptom je súčasné pôsobenie na tvorbu patogénneho IgA aj na následky straty nefrónov pomocou úpravy životosprávy, blokády renínovo-angiotenzínového systému, inhibítorov SGLT2 alebo duálneho antagonistu endotelínových a angiotenzínových receptorov [2].</p>
<p>Prečo taký prísny cieľ? Metaanalýza 23 štúdií s 15 289 pacientmi ukázala, že aj proteinúria 0,5 až 1,0 g/deň zvyšuje riziko nepriaznivého vývoja (súhrnný HR 1,73 pri vstupnej a 2,87 pri časovo spriemerovanej hodnote) a spája sa so strmším poklesom filtrácie o 1,02 ml/min/1,73 m² ročne [3]. Britský register RaDaR s 2 299 dospelými pacientmi zistil, že do zlyhania obličiek alebo úmrtia sa počas sledovania dostala polovica pacientov a že takmer všetci sú ohrození zlyhaním počas života, ak sa pokles filtrácie neudrží na úrovni do 1 ml/min/1,73 m² ročne [4].</p>
<h2>Čo o jednotlivých liekoch vieme</h2>
<p>Rozhodujúce je rozlíšiť lieky, pri ktorých bolo preukázané spomalenie poklesu filtrácie, od tých, pri ktorých zatiaľ poznáme len pokles proteinúrie.</p>
<div class="table-responsive" role="region" aria-label="Prehľad liečby IgA nefropatie podľa dostupných dôkazov" tabindex="0">
<table>
<thead><tr><th scope="col">Liek</th><th scope="col">Mechanizmus</th><th scope="col">Podanie</th><th scope="col">Hlavný doložený výsledok</th></tr></thead>
<tbody>
<tr><th scope="row">Predĺžene uvoľňovaný budezonid</th><td>pôsobenie na slizničný imunitný systém čreva</td><td>perorálne 9 mesiacov</td><td>Časovo vážený priemer eGFR za 2 roky o 5,05 ml/min/1,73 m² vyšší ako pri placebe. [5]</td></tr>
<tr><th scope="row">Sparsentan</th><td>duálny antagonista endotelínových a angiotenzínových receptorov</td><td>perorálne denne</td><td>Chronický dvojročný sklon eGFR mínus 2,7 oproti mínus 3,8 ml/min/1,73 m² ročne pri irbesartane (p = 0,037). [6]</td></tr>
<tr><th scope="row">Atrasentan</th><td>selektívny antagonista endotelínového receptora A</td><td>perorálne denne</td><td>Rozdiel v zmene eGFR po 136 týždňoch 2,4 ml/min/1,73 m² (95 % IS mínus 0,1 až 4,8; p = 0,057), teda tesne pod hranicou významnosti. [7]</td></tr>
<tr><th scope="row">Iptakopan</th><td>inhibítor faktora B</td><td>perorálne dvakrát denne</td><td>Ročný sklon eGFR mínus 3,10 oproti mínus 6,12 ml/min/1,73 m². Zložený ukazovateľ zlyhania obličiek u 21,4 % oproti 33,5 % (HR 0,57). [8]</td></tr>
<tr><th scope="row">Sibeprenlimab</th><td>inhibítor APRIL</td><td>podkožne každé 4 týždne</td><td>Ročný sklon eGFR +0,3 oproti mínus 4,2 ml/min/1,73 m². Zložený ukazovateľ u 0,4 % oproti 11,2 %. [9]</td></tr>
<tr><th scope="row">Atacicept</th><td>inhibítor BAFF a APRIL</td><td>podkožne týždenne</td><td>Ročný sklon eGFR za 104 týždňov mínus 0,60 oproti mínus 5,60 ml/min/1,73 m². Progresia u 5,1 % oproti 17,8 % (HR 0,24). [10]</td></tr>
<tr><th scope="row">Ravulizumab</th><td>inhibítor terminálneho komplementu</td><td>intravenózne každých 8 týždňov</td><td>Pokles proteinúrie o 43,4 % oproti placebu v 34. týždni. Údaje o eGFR zatiaľ nie sú. [11]</td></tr>
</tbody>
</table>
</div>
<p>Pri troch liekoch zo siedmich je teda doložená stabilizácia filtrácie na 24 mesiacov v randomizovaných skúšaniach fázy 3. Pri ravulizumabe ide zatiaľ o priebežnú analýzu s náhradným ukazovateľom. Pri atrasentane bol kľúčový sekundárny ukazovateľ tesne nevýznamný, hoci sklon eGFR a pokles proteinúrie priaznivý smer potvrdzujú.</p>
<p>Z registračných textov FDA vyplýva rovnaké rozlíšenie. Iptakopan a sparsentan majú v USA indikáciu formulovanú ako spomalenie poklesu funkcie obličiek, kým ravulizumab, atacicept a atrasentan boli schválené zrýchleným postupom na základe poklesu proteinúrie s výslovnou poznámkou, že vplyv na pokles filtrácie zatiaľ nebol preukázaný. Trvalá registrácia môže závisieť od potvrdzujúceho skúšania.</p>
<h2>Kde sa rozhovor rozchádza s registračnými údajmi</h2>
<p>Alper uvádza, že predĺžene uvoľňovaný budezonid bol schválený pre pacientov s proteinúriou nad 1 500 mg/deň a že túto hranicu preberajú aj poisťovne [1]. Platilo to pre pôvodné zrýchlené schválenie v USA. Aktuálna americká informácia o lieku už takú hranicu neobsahuje a uvádza zníženie straty funkcie obličiek u dospelých s primárnou IgAN s rizikom progresie. V Európskej únii je v súhrne charakteristických vlastností lieku uvedené vylučovanie bielkovín aspoň 1,0 g/deň alebo pomer bielkovín ku kreatinínu v moči aspoň 0,8 g/g. Európska indikácia sparsentanu uvádza aspoň 1,0 g/deň, respektíve pomer aspoň 0,75 g/g.</p>
<p>Pri prenose americkej skúsenosti na slovenskú prax treba preto vychádzať z aktuálneho súhrnu charakteristických vlastností konkrétneho lieku a z podmienok úhrady. Tie sme neoverovali a pred predpísaním ich treba zistiť.</p>
<h2>Riziko a praktické rozdiely</h2>
<p>Pri inhibítoroch komplementu je nevyhnutné očkovanie proti meningokokom pred začatím liečby. V skúšaní s ravulizumabom sa meningokoková infekcia nevyskytla [11], pri iptakopane boli závažné infekcie častejšie ako pri placebe (6,7 % oproti 2,1 %) [8]. Pri sibeprenlimabe a atacicepte bol výskyt závažných nežiaducich udalostí nižší ako pri placebe, čo zrejme odráža menej príhod spojených s progresiou choroby.</p>
<p>Pri výbere zaváži aj spôsob podania a trvanie. Budezonid sa podáva deväť mesiacov a potom sa vysadzuje, čo mnohí pacienti vítajú. Ravulizumab vyžaduje infúziu v zdravotníckom zariadení, atacicept týždennú injekciu a sibeprenlimab injekciu raz za štyri týždne. Tieto rozdiely sú pre pacienta často dôležitejšie než malé rozdiely v číslach.</p>
<h2>Ako čítať sklon eGFR</h2>
<p>Väčšina nových skúšaní uvádza ako hlavný výsledok ročný sklon odhadovanej glomerulovej filtrácie. Je užitočné vedieť, čo toto číslo zahŕňa a čo nie.</p>
<p>Celkový sklon zachytáva celé obdobie vrátane prvých týždňov. Chronický sklon sa počíta až od chvíle, keď odznie počiatočná zmena filtrácie. Pri liekoch, ktoré znižujú vnútroglomerulový tlak, teda pri blokáde renínovo-angiotenzínového systému, inhibítoroch SGLT2 aj antagonistoch endotelínových receptorov, filtrácia na začiatku prechodne klesne a neskôr sa pokles spomalí. Celkový a chronický sklon preto nie sú zameniteľné. V skúšaní PROTECT bol dvojročný chronický sklon pri sparsentane oproti irbesartanu lepší o 1,1 ml/min/1,73 m² ročne (p = 0,037), kým celkový dvojročný sklon o 1,0 ml/min/1,73 m² ročne s hodnotou p 0,058 [6].</p>
<p>Druhý rozdiel je v porovnávacej liečbe. Sparsentan sa porovnával s maximálne titrovaným irbesartanom, teda s aktívnou liečbou, kým väčšina ostatných liekov s placebom pridaným k podpornej liečbe. Rozdiely medzi skupinami preto nemožno zoraďovať do poradia účinnosti.</p>
<p>Tretí rozdiel sa týka proteinúrie. Pokles o 40 až 50 % z východiskovej hodnoty znamená u pacienta s 1 g za deň niečo iné ako u pacienta s 3 g za deň. Preto má pri sledovaní väčšiu výpovednú hodnotu dosiahnutá absolútna hodnota než percentuálna zmena.</p>
<h2>Bezpečnostné body, na ktoré sa pri novom lieku zabúda</h2>
<ul>
<li><strong>Inhibítory komplementu:</strong> očkovanie proti meningokokom pred začatím liečby, poučenie pacienta o príznakoch a o tom, že pri horúčke má vyhľadať lekára bezodkladne.</li>
<li><strong>Antagonisty endotelínových receptorov:</strong> zadržiavanie tekutín a opatrnosť pri srdcovom zlyhávaní; sledovanie pečeňových testov podľa súhrnu charakteristických vlastností lieku.</li>
<li><strong>Predĺžene uvoľňovaný budezonid:</strong> aj pri lokálnom pôsobení sa vyskytli periférne edémy, hypertenzia, svalové kŕče a akné; v skúšaní NefIgArd boli častejšie než pri placebe [5].</li>
<li><strong>Inhibítory BAFF a APRIL:</strong> pokles koncentrácie imunoglobulínov a riziko infekcií pri dlhodobom podávaní.</li>
<li><strong>Všetky:</strong> plánované tehotenstvo a dojčenie, očkovací kalendár a interakcie s ostatnou liečbou.</li>
</ul>
<h2>Čo zostáva otvorené</h2>
<ul>
<li><strong>Kombinácie.</strong> Žiadne skúšanie neporovnalo kombináciu dvoch cielených liekov s jedným. U pacientov s východiskovou proteinúriou nad 2 g/deň je cieľ pod 0,5 g/deň jedným liekom často nedosiahnuteľný. Súbežné podanie zostáva nepreskúmané vrátane rizika infekcií.</li>
<li><strong>Priame porovnania.</strong> Neexistujú a pravdepodobne ani nevzniknú. Nepriame porovnanie štúdií s odlišnými populáciami a trvaním nenahrádza priame.</li>
<li><strong>Ako dlho liečiť.</strong> Pri mykofenoláte sa po vysadení pokles filtrácie zrýchlil z 2,9 na 6,1 ml/min/1,73 m² ročne [12]. Podobný údaj pre nové lieky chýba.</li>
<li><strong>Sekvencia.</strong> Ktorý liek začať ako prvý a kedy prejsť na iný, nie je overené.</li>
</ul>
<h2>Čo robiť dnes</h2>
<ol>
<li>Stanoviť riziko podľa proteinúrie, východiskovej filtrácie a rýchlosti jej poklesu a určiť cieľ pod 0,5 g/deň.</li>
<li>Vyčerpať podpornú liečbu: maximálnu tolerovanú blokádu renínovo-angiotenzínového systému, inhibítor SGLT2, kontrolu tlaku, obmedzenie soli, zanechanie fajčenia.</li>
<li>Po 3 až 6 mesiacoch prehodnotiť. Ak proteinúria pretrváva nad cieľom, zvážiť cielenú liečbu podľa dostupnosti a úhrady.</li>
<li>Pri výbere uprednostniť lieky s doloženým vplyvom na filtráciu, ak nie je dôvod postupovať inak.</li>
<li>Rozhodovať spolu s pacientom: spôsob podania, trvanie, očkovanie, plán kontrol.</li>
<li>Nezabudnúť na plánovanie tehotenstva. KDIGO 2025 odporúča pred počatím prerušiť blokádu renínovo-angiotenzínového systému, inhibítor SGLT2, sparsentan, Nefecon aj systémové kortikoidy [2].</li>
</ol>
<h2>Nefarmakologické opatrenia, ktoré sa prehliadajú</h2>
<p>Pri sústredení na nové lieky sa ľahko vynechá to, čo má pacient v rukách. Patrí sem obmedzenie soli, ktoré zlepšuje účinok blokády renínovo-angiotenzínového systému, kontrola krvného tlaku, zanechanie fajčenia, úprava hmotnosti a primeraná pohybová aktivita. Odporúčania KDIGO 2025 ich uvádzajú ako súčasť liečby zameranej na dôsledky straty nefrónov [2].</p>
<p>Druhou prehliadanou oblasťou je sledovanie. Pri cielenej liečbe je potrebné pravidelne hodnotiť proteinúriu aj filtráciu, lebo práve ich vývoj rozhoduje o pokračovaní. Jednorazový pokles proteinúrie bez následnej kontroly nestačí.</p>
<p>Tretia oblasť je očkovanie a prevencia infekcií u pacienta, ktorý dostáva imunomodulačnú liečbu. Plán očkovania je vhodné dohodnúť pred jej začatím, nie až pri prvej komplikácii.</p>
<h2>Obmedzenia tohto prehľadu</h2>
<p>Východiskový rozhovor je klinická skúsenosť jedného lekára v americkom prostredí s odlišnou dostupnosťou liekov aj úhradou. Údaje o jednotlivých liekoch pochádzajú z abstraktov skúšaní fázy 3, nie z plných textov. Skúšania sa líšili vstupnými kritériami, trvaním aj definíciou zloženého ukazovateľa, preto ich čísla nie sú priamo porovnateľné.</p>
<h2>Záver</h2>
<p>Pri IgA nefropatii sa za posledné roky zmenil cieľ aj možnosti. Prísnejší cieľ proteinúrie má oporu v registri aj v metaanalýze. Pri výbere lieku je užitočné pýtať sa najprv, či je doložené spomalenie poklesu filtrácie, alebo zatiaľ len pokles proteinúrie, a až potom porovnávať pohodlie podávania. Kombinovaná liečba je dnes otázkou pre klinické skúšania, nie pre bežnú prax.</p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=iga-nefropatia-kidney-week-2026-styri-studie-fazy-3">IgA nefropatia po Kidney Week 2026: štyri štúdie fázy 3</a></li>
<li><a href="article.php?slug=sibeprenlimab-povetacicept-ravulizumab-iga-nefropatia">Sibeprenlimab, povetacicept a ravulizumab pri IgA nefropatii</a></li>
<li><a href="article.php?slug=iga-nefropatia-kdigo-2025-kdoqi">IgA nefropatia podľa KDIGO 2025 a KDOQI US Commentary</a></li>
</ul>
<h2>Zdroje</h2>
<ol>
<li><small><em>Arnold B. Alper, Jr. The Evolving Therapeutic Landscape of IgA Nephropathy - A Clinician’s Perspective. Medscape, 17. 12. 2026. Sekundárny zdroj. <a href="https://www.medscape.com/viewarticle/igan-new-therapeutics-qa-2026a1001arc" target="_blank" rel="noopener noreferrer">Medscape</a></em></small></li>
<li><small><em>Jürgen Floege, Jonathan Barratt, H Terence Cook, Irene L Noronha, Heather N Reich, Yusuke Suzuki, Sydney C W Tang, Hernán Trimarchi, Ethan M Balk, Craig E Gordon, Gaelen P Adam, Marcello A Tonelli, Amy Earley, Brad H Rovin. Executive summary of the KDIGO 2025 Clinical Practice Guideline for the Management of Immunoglobulin A Nephropathy (IgAN) and Immunoglobulin A Vasculitis (IgAV). Kidney international. 2025, 108(4), 548-554. <a href="https://doi.org/10.1016/j.kint.2025.04.003" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2025.04.003</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40975525/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Yuya Yamaguchi, Takaaki Kosugi, Takaya Sasaki, Kotaro Haruhara, Yusuke Okabayashi, Masahiro Okabe, Akihiro Shimizu, Shinya Yokote, Sradha Kotwal, Min Jun, Brendon L Neuen, Kazuhiko Tsuruya, Hiroyuki Ueda, Nobuo Tsuboi, Takashi Yokoo. The Association between Low-Grade Proteinuria and Adverse Kidney Outcomes in IgA Nephropathy: A Systematic Review and Meta-Analysis. Clinical journal of the American Society of Nephrology. 2026, 21(4), 615-625. <a href="https://doi.org/10.2215/CJN.0000000952" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.0000000952</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41385286/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13065120/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>David Pitcher, Fiona Braddon, Bruce Hendry, Alex Mercer, Kate Osmaston, Moin A Saleem, Retha Steenkamp, Katie Wong, A Neil Turner, Kaijun Wang, Daniel P Gale, Jonathan Barratt. Long-Term Outcomes in IgA Nephropathy. Clinical journal of the American Society of Nephrology. 2023, 18(6), 727-738. <a href="https://doi.org/10.2215/CJN.0000000000000135" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.0000000000000135</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37055195/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10278810/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Richard Lafayette, Jens Kristensen, Andrew Stone, Jürgen Floege, Vladimir Tesař, Hernán Trimarchi, Hong Zhang, Necmi Eren, Alexander Paliege, Heather N Reich, Brad H Rovin, Jonathan Barratt, NefIgArd trial investigators. Efficacy and safety of a targeted-release formulation of budesonide in patients with primary IgA nephropathy (NefIgArd): 2-year results from a randomised phase 3 trial. Lancet. 2023, 402(10405), 859-870. <a href="https://doi.org/10.1016/S0140-6736(23)01554-4" target="_blank" rel="noopener noreferrer">DOI 10.1016/S0140-6736(23)01554-4</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37591292/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Brad H Rovin, Jonathan Barratt, Hiddo J L Heerspink, Charles E Alpers, Stewart Bieler, Dong-Wan Chae, Ulysses A Diva, Jürgen Floege, Loreto Gesualdo, Jula K Inrig, Donald E Kohan, Radko Komers, Laura Ann Kooienga, Richard Lafayette, Bart Maes, Robert Małecki, Alex Mercer, Irene L Noronha, Se Won Oh, Chen Au Peh, Manuel Praga, Priscila Preciado, Jai Radhakrishnan, Michelle N Rheault, William E Rote, Sydney C W Tang, Vladimir Tesar, Howard Trachtman, Hernán Trimarchi, James A Tumlin, Muh Geot Wong, Vlado Perkovic, DUPRO steering committee and PROTECT Investigators. Efficacy and safety of sparsentan versus irbesartan in patients with IgA nephropathy (PROTECT): 2-year results from a randomised, active-controlled, phase 3 trial. Lancet. 2023, 402(10417), 2077-2090. <a href="https://doi.org/10.1016/S0140-6736(23)02302-4" target="_blank" rel="noopener noreferrer">DOI 10.1016/S0140-6736(23)02302-4</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37931634/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Hiddo J L Heerspink, Meg J Jardine, Donald E Kohan, Richard Lafayette, Adeera Levin, Adrian Liew, Hong Zhang, Irene L Noronha, Gianna Mastroianni-Kirsztajn, Stephen Chow, Dae Eun Choi, Jicheng Lv, Hernán Trimarchi, Ping Fu, Siegbert Guenther, Shuping Yang, Junhao Liu, Swapna Rahalkar, Amit Lodha, Marion Dahlke, Dmitrij Kollins, Jonathan Barratt, ALIGN study group. Atrasentan in patients with IgA nephropathy (ALIGN): final 2·5-year results from a randomised, double-blind, placebo-controlled, phase 3 trial. Lancet. 2026, 407(10546), 2387-2401. <a href="https://doi.org/10.1016/S0140-6736(26)00960-8" target="_blank" rel="noopener noreferrer">DOI 10.1016/S0140-6736(26)00960-8</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42242268/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Jonathan Barratt, Necmi Eren, Naoki Kashihara, Bart Maes, Dana V Rizk, Brad Rovin, Hernán Trimarchi, Hong Zhang, Weiming Wang, Ismail Kocyigit, Chuanming Hao, Vladimir Tesař, Kenan Turgutalp, Li Yang, Guangqun Xing, Valter Duro Garcia, Seung Hyeok Han, Wanhong Lu, Antonio Pisani, Julia Weinmann-Menke, Frank Eitner, Nicolas Guerard, Dmytro Butylin, Luca Monaco, Emil Scosyrev, Annabel Magirr, Ronny Renfurm, Thomas Hach, Vlado Perkovic, APPLAUSE-IgAN Study Group. Iptacopan in IgA Nephropathy - Final 24-Month Data. The New England journal of medicine. 2026, 395(5), 465-477. <a href="https://doi.org/10.1056/NEJMoa2600743" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2600743</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41910396/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Dana V Rizk, Jonathan Barratt, Yusuke Suzuki, Hong Zhang, Muh Geot Wong, Adrian Liew, Richard Lafayette, Vladimír Tesař, Hernán Trimarchi, Kevin Carroll, Ian S D Roberts, Vivekanand Jha, Alejandra Quevedo, Seung Hyeok Han, Rosnawati Yahya, Chee Kay Cheung, Raja Ramachandran, Michael Walsh, Bobby Chacko, Manuel Praga, Jin-Bor Chen, José Suassuna, Jing Xia, Lokesh Shah, Vlado Perkovic, VISIONARY Trial Investigators Group. Sibeprenlimab in IgA Nephropathy - Final Phase 3 Trial Analysis. The New England journal of medicine. 2026, 395(23), 2332-2343. <a href="https://doi.org/10.1056/NEJMoa2609127" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2609127</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42911185/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Jonathan Barratt, Robert M Brenner, Sean J Barbour, Kirk N Campbell, Tom Doan, Necmi Eren, Jürgen Floege, Marshall W Fordyce, Vivekanand Jha, Zeeshan Khawaja, Beom Seok Kim, Adrian Liew, Bart Maes, Atanu Pal, Roberto Pecoits-Filho, Richard K S Phoon, Dana V Rizk, Hitoshi Suzuki, Vladimír Tesař, Hernán Trimarchi, Xuelian Wei, Lixi Yu, Hong Zhang, Richard Lafayette, ORIGIN Phase 3 Trial Investigators. Atacicept in IgA Nephropathy - Phase 3 Trial Final Efficacy Analysis. The New England journal of medicine. 2026, 395(24), 2436-2447. <a href="https://doi.org/10.1056/NEJMoa2610103" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2610103</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42911181/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Jonathan Barratt, Youssef M K Farag, Kara Rice, Tobin J Cammett, Lesley A Inker, Hernán Trimarchi, Annette Bruchfeld, Hiddo J L Heerspink, Adrian Liew, Kevin Carroll, Hong Zhang, Sayna Norouzi, Shuang Hou, Sehoon Park, Miguel Ángel Pérez Valdivia, Jai Radhakrishnan, Yusuke Suzuki, Bonnie Schneider, John Marsala, Cynthia Carrillo-Infante, Stephen L Lake, Ajay K Singh, Stephen Nolan, Richard A Lafayette, I CAN Trial Group. Ravulizumab in IgA Nephropathy - Interim Analysis of a Phase 3 Trial. The New England journal of medicine. 2026, 395(19), 1921-1931. <a href="https://doi.org/10.1056/NEJMoa2607544" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2607544</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42912700/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Fan Fan Hou, Di Xie, Jun Wang, Xin Xu, Xiaobing Yang, Jun Ai, Sheng Nie, Min Liang, Guobao Wang, Nan Jia, MAIN Trial Investigators. Effectiveness of Mycophenolate Mofetil Among Patients With Progressive IgA Nephropathy: A Randomized Clinical Trial. JAMA network open. 2023, 6(2), e2254054. <a href="https://doi.org/10.1001/jamanetworkopen.2022.54054" target="_blank" rel="noopener noreferrer">DOI 10.1001/jamanetworkopen.2022.54054</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36745456/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12578496/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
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
    'log_prefix' => 'add_iga-nefropatia-sedem-liekov-proteinuria-egfr-volba-liecby_article',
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
