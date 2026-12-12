<?php

// Ochrana – len admin alebo CLI
if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

$articles = [[
    'title' => 'Semaglutid a ročný sklon eGFR: metaanalýza randomizovaných skúšaní',
    'slug' => 'semaglutid-rocny-sklon-egfr-metaanalyza',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Metaanalýza piatich skúšaní so 37 267 účastníkmi: pokles eGFR pomalší o 0,60 ml/min/1,73 m² za rok s veľmi nízkou istotou, MACE-3 nižšie s vysokou istotou. Kľúčovým dôkazom pre CKD ostáva FLOW.',
    'content' => <<<'HTML'
<p>Nová metaanalýza piatich randomizovaných skúšaní so semaglutidom spojila údaje 37 267 dospelých s diabetom 2. typu aj bez neho. Ročný pokles odhadovanej glomerulovej filtrácie (eGFR) bol pri semaglutide pomalší o 0,60 ml/min/1,73 m² za rok. Autori však istotu tohto hlavného výsledku hodnotia ako veľmi nízku. Najpevnejší výsledok práce je kardiovaskulárny: pokles závažných kardiovaskulárnych príhod s vysokou istotou dôkazov. [1]</p>
<p>Pre nefrológa je práca užitočná najmä tým, že ukazuje, kde sa dôkazy o obličkových účinkoch semaglutidu skutočne opierajú o pevný základ a kde ešte nie. Rozhodujúce dáta stále pochádzajú zo štúdie FLOW. Rozšírenie na ľudí bez diabetu a bez CKD stojí na sekundárnych a exploračných analýzach.</p>
<figure><a href="img/semaglutid-rocny-sklon-egfr-metaanalyza.webp" rel="noopener noreferrer" target="_blank"><img src="img/semaglutid-rocny-sklon-egfr-metaanalyza.webp" alt="Poloschematická ilustrácia dvoch priesvitných obličiek s cievnym zásobením pred tmavým pozadím, za nimi plynulá krivka, ktorá sa postupne vyrovnáva." width="1600" height="1000" loading="lazy" decoding="async"></a><figcaption>Ilustračná poloschematická scéna: obličky a spomalenie poklesu filtrácie. Nejde o snímku pacienta ani o graf z citovanej štúdie.</figcaption></figure>
<h2>Prečo sa sleduje ročný sklon eGFR</h2>
<p>Klasické obličkové koncové ukazovatele, teda zlyhanie obličiek, trvalý pokles eGFR o 40 až 57 % alebo úmrtie z obličkových príčin, sa pri pacientoch s menej pokročilou chorobou vyskytujú zriedka. Skúšanie, ktoré by ich chcelo zachytiť u ľudí so zachovanou funkciou obličiek, by muselo trvať veľmi dlho a zaradiť desaťtisíce účastníkov. Preto sa ako náhradný ukazovateľ čoraz častejšie používa sklon eGFR.</p>
<p>Celkový sklon (total slope) sa počíta od randomizácie zvyčajne do tretieho roka a zahŕňa aj skorý akútny pokles filtrácie po nasadení lieku. Chronický sklon sa počíta až od približne troch mesiacov. Metaanalýza individuálnych údajov 186 312 účastníkov zo 66 skúšaní ukázala, že účinok liečby na celkový sklon veľmi tesne zodpovedá účinku na klinický obličkový ukazovateľ (medián koeficientu determinácie R² 0,97) a že vzťah je podobný pri diabete, glomerulových chorobách aj CKD inej príčiny. [2]</p>
<p>Klinický význam rovnakého rozdielu v sklone však závisí od východiskového rizika. V observačnej metaanalýze konzorcia CKD Prognosis Consortium súviselo spomalenie poklesu o 0,75 ml/min/1,73 m² za rok počas dvoch rokov s pomerom rizík zlyhania obličiek približne 0,70. V modelovej populácii s päťročným rizikom zlyhania obličiek 8,3 % by taký rozdiel znížil absolútne riziko o 1,6 percentuálneho bodu, v populácii s rizikom 0,58 % iba o 0,13 bodu. [3] Táto okolnosť je pre interpretáciu novej metaanalýzy podstatná, pretože spája veľmi rozdielne populácie.</p>
<h2>Metodika metaanalýzy</h2>
<p>Peichen Zhang a Tianzhi Zang prehľadali databázy PubMed/MEDLINE, Embase a CENTRAL do septembra 2026. Protokol registrovali v PROSPERO (CRD420261496524). Zaradili randomizované skúšania semaglutidu oproti placebu u dospelých s diabetom 2. typu a vysokým kardiovaskulárnym rizikom alebo CKD a u dospelých bez diabetu s nadváhou alebo obezitou. [1]</p>
<p>Spoločnými primárnymi ukazovateľmi boli trojzložkové závažné kardiovaskulárne príhody (MACE-3, teda kardiovaskulárne úmrtie, nefatálny infarkt myokardu a nefatálna cievna mozgová príhoda) a obličkový zložený ukazovateľ. Hlavným predmetom analýzy bol ročný celkový sklon eGFR. Autori použili model s náhodnými efektmi, riziko skreslenia hodnotili nástrojom RoB 2 a istotu dôkazov metódou GRADE. [1]</p>
<p>Abstrakt menovite uvádza len štúdiu FLOW. Zoznam ostatných štyroch skúšaní, ich vstupné charakteristiky a presné definície obličkového ukazovateľa v jednotlivých štúdiách sme v dostupnom abstrakte overiť nemohli. Plný text nebol v čase spracovania prístupný.</p>
<h2>Hlavné výsledky</h2>
<p>Päť skúšaní zahŕňalo 37 267 účastníkov, z toho 37 250 s údajmi o sklone eGFR. Ročný celkový pokles eGFR bol pri semaglutide pomalší o 0,60 ml/min/1,73 m² (95 % IS 0,20 až 1,00). Autori vykonali sieť analýz citlivosti s rôznymi modelmi a výbermi štúdií. Rozdiel vylúčil nulu v 12 z nich (deväť odlišných analýz). Predikčný interval, ktorý odhaduje rozsah účinku v novom podobnom skúšaní, vylúčil nulu iba v analýze bez štúdie FLOW. [1]</p>
<div class="table-responsive" role="region" aria-label="Hlavné výsledky metaanalýzy semaglutidu" tabindex="0">
<table>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">Odhad (95 % IS)</th><th scope="col">Istota podľa GRADE</th></tr></thead>
<tbody>
<tr><th scope="row">Ročný celkový sklon eGFR</th><td>rozdiel 0,60 ml/min/1,73 m² za rok (0,20 až 1,00)</td><td>veľmi nízka</td></tr>
<tr><th scope="row">MACE-3</th><td>HR 0,82 (0,77 až 0,87)</td><td>vysoká</td></tr>
<tr><th scope="row">Obličkový zložený ukazovateľ, všetky definície</th><td>HR 0,82 (0,64 až 1,07)</td><td>nízka</td></tr>
<tr><th scope="row">Obličkový ukazovateľ bez kardiovaskulárneho úmrtia</th><td>HR 0,80 (0,72 až 0,90)</td><td>analýza citlivosti</td></tr>
<tr><th scope="row">Hospitalizácia alebo príhoda srdcového zlyhávania</th><td>HR 0,83 (0,70 až 0,99)</td><td>veľmi nízka, exploračne</td></tr>
<tr><th scope="row">Celková mortalita</th><td>HR 0,85 (0,73 až 0,99)</td><td>stredná, exploračne</td></tr>
<tr><th scope="row">Kardiovaskulárne úmrtie</th><td>HR 0,85 (0,70 až 1,03)</td><td>nízka</td></tr>
<tr><th scope="row">Závažné nežiaduce udalosti</th><td>RR 0,92 (0,87 až 0,98)</td><td>veľmi nízka</td></tr>
</tbody>
</table>
</div>
<p>Pri srdcovom zlyhávaní a celkovej mortalite predikčné intervaly zahŕňali hodnotu 1, preto ich autori označujú za exploračné. Prerušenie liečby bolo pri semaglutide častejšie, abstrakt však neuvádza jeho veľkosť ani príčiny. [1]</p>
<h2>Ako výsledky čítať</h2>
<p><strong>Čo ukazujú dáta.</strong> V spojených randomizovaných skúšaniach bol pri semaglutide pokles eGFR pomalší a kardiovaskulárnych príhod bolo menej. Kardiovaskulárny výsledok je presný a konzistentný. Obličkový zložený ukazovateľ v analýze všetkých definícií nevylúčil nulový účinok, po vyčlenení kardiovaskulárneho úmrtia už áno. [1]</p>
<p><strong>Prečo je istota sklonu eGFR veľmi nízka.</strong> Abstrakt dôvody neuvádza podrobne. Z jeho údajov vyplývajú najmä dva: populácie sa zásadne líšia (CKD s albuminúriou, kardiovaskulárne riziko pri diabete, obezita bez diabetu) a predikčný interval je pri zahrnutí FLOW široký. Vo FLOW bol rozdiel v ročnom sklone 1,16 ml/min/1,73 m², teda takmer dvojnásobný oproti spoločnému odhadu. [1][4] Takýto rozptyl je biologicky očakávaný: u ľudí s pokročilejšou albuminurickou CKD je absolútny pokles eGFR rýchlejší a liečba ho môže spomaliť viac.</p>
<p><strong>Interpretácia.</strong> Údaj, že predikčný interval vylúčil nulu len bez FLOW, neznamená, že by obličkový signál vznikal mimo FLOW. Skôr ukazuje, že FLOW sa svojím výraznejším účinkom od ostatných skúšaní odlišuje a zvyšuje heterogenitu. Ide o našu interpretáciu, abstrakt ju výslovne neuvádza. Pre klinika z nej vyplýva, že spoločný odhad 0,60 ml/min/1,73 m² za rok je priemer cez veľmi rozdielne skupiny a pre konkrétneho pacienta s albuminurickou CKD je informatívnejší výsledok FLOW.</p>
<p><strong>Odvodený prepočet.</strong> Ak by rozdiel 0,60 ml/min/1,73 m² za rok pretrval lineárne päť rokov, predstavoval by približne 3 ml/min/1,73 m². Ide o náš ilustračný výpočet, nie o údaj zo štúdie. Pri človeku so zachovanou funkciou obličiek a nízkym rizikom by mal takýto rozdiel malý absolútny význam, pri rýchlo progredujúcej CKD väčší. [3]</p>
<h2>Kontext ďalších dôkazov</h2>
<p><strong>FLOW.</strong> Do skúšania vstúpilo 3 533 pacientov s diabetom 2. typu a CKD s albuminúriou (eGFR 50 až 75 ml/min/1,73 m² a pomer albumínu ku kreatinínu v moči nad 300 až do 5 000 mg/g, alebo eGFR 25 až menej ako 50 a pomer nad 100 až do 5 000 mg/g). Podkožný semaglutid 1,0 mg týždenne znížil pri mediáne sledovania 3,4 roka riziko primárneho ukazovateľa (zlyhanie obličiek, pokles eGFR aspoň o 50 %, úmrtie z obličkových alebo kardiovaskulárnych príčin) s HR 0,76 (95 % IS 0,66 až 0,88). Zloženie len z obličkových zložiek malo HR 0,79 (0,66 až 0,94). Skúšanie bolo predčasne ukončené pre účinnosť na základe vopred plánovanej priebežnej analýzy. [4]</p>
<p><strong>FLOW a inhibítory SGLT2.</strong> Inhibítor SGLT2 užívalo na začiatku 550 účastníkov. V tejto podskupine bol HR primárneho ukazovateľa 1,07 (0,69 až 1,67), u ostatných 0,73 (0,63 až 0,85). Test interakcie nebol významný (p = 0,109) a podskupina mala malú štatistickú silu. Rozdiel v celkovom sklone eGFR bol 0,75 (−0,01 až 1,5) ml/min/1,73 m² za rok pri súčasnom inhibítore SGLT2 a 1,25 (0,91 až 1,58) bez neho. [5] Otázka, koľko pridá semaglutid k už zavedenému inhibítoru SGLT2, teda zostáva otvorená.</p>
<p><strong>SELECT.</strong> U 17 604 dospelých s nadváhou alebo obezitou a preukázaným kardiovaskulárnym ochorením bez diabetu sa semaglutid 2,4 mg týždenne spájal s nižším výskytom vopred určeného obličkového zloženého ukazovateľa (1,8 % oproti 2,2 %, HR 0,78, 0,63 až 0,96). Ten však zahŕňal aj vznik makroalbuminúrie. Rozdiel v eGFR po 104 týždňoch bol 0,75 ml/min/1,73 m² v celej populácii a 2,19 ml/min/1,73 m² u účastníkov so vstupnou eGFR pod 60. [6]</p>
<p><strong>Spoločná analýza SELECT, FLOW a SOUL.</strong> Vopred plánovaná analýza individuálnych údajov 30 787 účastníkov ukázala HR 0,84 (0,77 až 0,91) pre obličkový zložený ukazovateľ vrátane kardiovaskulárneho úmrtia a HR 0,80 (0,69 až 0,92) bez neho. [7] Nová metaanalýza tak smerom výsledkov zodpovedá predchádzajúcim spoločným analýzam, pridáva však výslovný odhad pre sklon eGFR a hodnotenie istoty dôkazov.</p>
<p><strong>Celá skupina agonistov receptora GLP-1.</strong> Metaanalýza desiatich skúšaní s 71 351 účastníkmi s diabetom 2. typu zistila pri dlhodobo pôsobiacich agonistoch receptora GLP-1 zníženie obličkového zloženého ukazovateľa o 17 % (HR 0,83, 0,75 až 0,92) bez rozdielu medzi podkožnou a perorálnou formou. [8]</p>
<h2>Čo hovoria odporúčania</h2>
<p>Odporúčanie KDIGO 2022 pre diabetes pri CKD (4.2.1, sila 1B) odporúča dlhodobo pôsobiaci agonista receptora GLP-1 pacientom s diabetom 2. typu a CKD, ktorí nedosiahli individuálny glykemický cieľ napriek metformínu a inhibítoru SGLT2 alebo ich nemôžu užívať. [9][10] Toto odporúčanie vzniklo pred zverejnením FLOW a jeho primárnym zdôvodnením bola kontrola glykémie a kardiovaskulárny prínos. Usmernenie KDIGO 2024 pre CKD sa zameriava na hodnotenie a liečbu CKD všeobecne a pri diabete odkazuje na usmernenie z roku 2022. [11] Nová metaanalýza nemení postavenie semaglutidu v týchto odporúčaniach, ani neprináša dôkaz, ktorý by odôvodňoval jeho podávanie ľuďom bez diabetu len s cieľom chrániť obličky.</p>
<h2>Klinický význam pre nefrológa</h2>
<p>Pri pacientovi s diabetom 2. typu a albuminurickou CKD zodpovedá jeho situácii najlepšie štúdia FLOW. Tam je obličkový prínos semaglutidu podložený tvrdým klinickým ukazovateľom a je klinicky významný. Nová metaanalýza tento prínos nespochybňuje, iba ukazuje, že spojenie s inými populáciami ho rozriedi a zneistí.</p>
<p>Pri človeku s obezitou bez diabetu a bez CKD je obličkový argument slabší. Údaje zo SELECT sú povzbudivé, opierajú sa však o sekundárny ukazovateľ ovplyvnený albuminúriou a o malé absolútne rozdiely. Rozhodnutie o liečbe tu vychádza predovšetkým z kardiovaskulárneho rizika a z indikácie pre obezitu, nie z očakávanej ochrany obličiek.</p>
<p>Pri pacientovi, ktorý už užíva inhibítor SGLT2, sú údaje o ďalšom obličkovom prínose semaglutidu z podskupiny FLOW neisté. To nie je dôvod liečbu nepridať, ak je indikovaná z iného dôvodu, ale je to dôvod nepreceňovať očakávaný obličkový účinok kombinácie.</p>
<h2>Limity</h2>
<ul>
<li>Dostupný bol iba abstrakt. Zoznam zaradených skúšaní, ich individuálne odhady a dôvody zníženia istoty sme nemohli overiť.</li>
<li>Päť skúšaní sa líši populáciou, dávkou a spôsobom podania semaglutidu, dĺžkou sledovania aj definíciou obličkového ukazovateľa.</li>
<li>Sklon eGFR je náhradný ukazovateľ. Jeho vzťah ku klinickým výsledkom je dobre podložený, absolútny prínos však závisí od východiskového rizika populácie.</li>
<li>Kreatinín ovplyvňuje aj svalová hmota. Pri výraznom úbytku hmotnosti môže eGFR odhadovaná z kreatinínu skresliť skutočnú zmenu filtrácie. Abstrakt neuvádza, či autori túto otázku riešili.</li>
<li>Analýzy srdcového zlyhávania a mortality sú exploračné.</li>
<li>Všetky zaradené skúšania financoval výrobca lieku. Pri metaanalýze to neznamená skreslenie, ale obmedzuje to nezávislosť zdrojových údajov.</li>
</ul>
<h2>Záver</h2>
<p>Metaanalýza potvrdzuje smer známych výsledkov: semaglutid znižuje kardiovaskulárne príhody s vysokou istotou a pokles eGFR spomaľuje o 0,60 ml/min/1,73 m² za rok, no s veľmi nízkou istotou. Pre pacientov s diabetom 2. typu a albuminurickou CKD ostáva rozhodujúcim dôkazom štúdia FLOW. Pre ľudí bez diabetu a bez CKD nová práca neprináša dôvod predpisovať semaglutid kvôli obličkám.</p>
<hr>
<p><em>Článok je určený zdravotníckym pracovníkom. Nenahrádza individuálne posúdenie pacienta ani aktuálny súhrn charakteristických vlastností lieku.</em></p>
<h2>Literatúra</h2>
<ol>
<li><small><em>Peichen Zhang, Tianzhi Zang. Annual Total eGFR Slope and Cardiovascular and Kidney Outcomes of Semaglutide in Adults With and Without Type 2 Diabetes: A Systematic Review and Meta-Analysis of Randomised Controlled Trials. Diabetes Obes Metab. 2026. Online pred tlačou 10. 12. 2026. DOI: 10.1111/dom.71604. <a href="https://pubmed.ncbi.nlm.nih.gov/43168141/" target="_blank" rel="noopener noreferrer">PubMed 43168141</a> · <a href="https://doi.org/10.1111/dom.71604" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Lesley A Inker, Willem Collier, Tom Greene, Shiyuan Miao, Juhi Chaudhari, Gerald B Appel, Sunil V Badve, Fernando Caravaca-Fontán, Lucia Del Vecchio, Jürgen Floege, Marian Goicoechea, Benjamin Haaland, William G Herrington, Enyu Imai, Tazeen H Jafar, Julia B Lewis, Philip K T Li, Bart D Maes, Brendon L Neuen, Ronald D Perrone, Giuseppe Remuzzi, Francesco P Schena, Christoph Wanner, Jack F M Wetzels, Mark Woodward, Hiddo J L Heerspink, CKD-EPI Clinical Trials Consortium. A meta-analysis of GFR slope as a surrogate endpoint for kidney failure. Nat Med. 2023;29(7):1867-1876. DOI: 10.1038/s41591-023-02418-0. <a href="https://pubmed.ncbi.nlm.nih.gov/37330614/" target="_blank" rel="noopener noreferrer">PubMed 37330614</a> · <a href="https://doi.org/10.1038/s41591-023-02418-0" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Morgan E Grams, Yingying Sang, Shoshana H Ballew, Kunihiro Matsushita, Brad C Astor, Juan Jesus Carrero, Alex R Chang, Lesley A Inker, Timothy Kenealy, Csaba P Kovesdy, Brian J Lee, Adeera Levin, David Naimark, Michelle J Pena, Jesse D Schold, Varda Shalev, Jack F M Wetzels, Mark Woodward, Ron T Gansevoort, Andrew S Levey, Josef Coresh. Evaluating Glomerular Filtration Rate Slope as a Surrogate End Point for ESKD in Clinical Trials: An Individual Participant Meta-Analysis of Observational Data. J Am Soc Nephrol. 2019;30(9):1746-1755. DOI: 10.1681/ASN.2019010008. <a href="https://pubmed.ncbi.nlm.nih.gov/31292199/" target="_blank" rel="noopener noreferrer">PubMed 31292199</a> · <a href="https://doi.org/10.1681/ASN.2019010008" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Vlado Perkovic, Katherine R Tuttle, Peter Rossing, Kenneth W Mahaffey, Johannes F E Mann, George Bakris, Florian M M Baeres, Thomas Idorn, Heidrun Bosch-Traberg, Nanna Leonora Lausvig, Richard Pratley, FLOW Trial Committees and Investigators. Effects of Semaglutide on Chronic Kidney Disease in Patients with Type 2 Diabetes. N Engl J Med. 2024;391(2):109-121. DOI: 10.1056/NEJMoa2403347. <a href="https://pubmed.ncbi.nlm.nih.gov/38785209/" target="_blank" rel="noopener noreferrer">PubMed 38785209</a> · <a href="https://doi.org/10.1056/NEJMoa2403347" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Johannes F E Mann, Peter Rossing, George Bakris, Nicolas Belmar, Heidrun Bosch-Traberg, Robert Busch, David M Charytan, Samy Hadjadj, Pieter Gillard, José Luis Górriz, Thomas Idorn, Linong Ji, Kenneth W Mahaffey, Vlado Perkovic, Søren Rasmussen, Roland E Schmieder, Richard E Pratley, Katherine R Tuttle. Effects of semaglutide with and without concomitant SGLT2 inhibitor use in participants with type 2 diabetes and chronic kidney disease in the FLOW trial. Nat Med. 2024;30(10):2849-2856. DOI: 10.1038/s41591-024-03133-0. <a href="https://pubmed.ncbi.nlm.nih.gov/38914124/" target="_blank" rel="noopener noreferrer">PubMed 38914124</a> · <a href="https://doi.org/10.1038/s41591-024-03133-0" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Helen M Colhoun, Ildiko Lingvay, Paul M Brown, John Deanfield, Kirstine Brown-Frandsen, Steven E Kahn, Jorge Plutzky, Koichi Node, Alexander Parkhomenko, Lars Rydén, John P H Wilding, Johannes F E Mann, Katherine R Tuttle, Thomas Idorn, Naveen Rathor, A Michael Lincoff. Long-term kidney outcomes of semaglutide in obesity and cardiovascular disease in the SELECT trial. Nat Med. 2024;30(7):2058-2066. DOI: 10.1038/s41591-024-03015-5. <a href="https://pubmed.ncbi.nlm.nih.gov/38796653/" target="_blank" rel="noopener noreferrer">PubMed 38796653</a> · <a href="https://doi.org/10.1038/s41591-024-03015-5" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Johannes F E Mann, Sunil V Badve, Florian M M Baeres, Nicolas Belmar, Kirstine Brown-Frandsen, John B Buse, Helen M Colhoun, John E Deanfield, Mads D M Engelmann, G Kees Hovingh, Thomas Idorn, A Michael Lincoff, Ildiko Lingvay, Kenneth W Mahaffey, Darren K McGuire, Richard E Pratley, Søren Rasmussen, Peter Rossing, Naveed Sattar, Katherine R Tuttle, Vlado Perkovic. Effect of semaglutide on kidney outcomes in the SELECT, FLOW, and SOUL trials: a prespecified pooled analysis. Lancet Diabetes Endocrinol. 2026;14(10):818-830. DOI: 10.1016/S2213-8587(26)00134-8. <a href="https://pubmed.ncbi.nlm.nih.gov/42567173/" target="_blank" rel="noopener noreferrer">PubMed 42567173</a> · <a href="https://doi.org/10.1016/S2213-8587(26)00134-8" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Matthew M Y Lee, Naveed Sattar, Rodica Pop-Busui, John Deanfield, Scott S Emerson, Silvio E Inzucchi, Johannes F E Mann, Nikolaus Marx, Sharon L Mulvagh, Neil R Poulter, Sunil V Badve, Richard E Pratley, Vlado Perkovic, John B Buse, Darren K McGuire, SOUL Trial Investigators. Cardiovascular and Kidney Outcomes and Mortality With Long-Acting Injectable and Oral Glucagon-Like Peptide 1 Receptor Agonists in Individuals With Type 2 Diabetes: A Systematic Review and Meta-analysis of Randomized Trials. Diabetes Care. 2025;48(5):846-859. DOI: 10.2337/dc25-0241. <a href="https://pubmed.ncbi.nlm.nih.gov/40156846/" target="_blank" rel="noopener noreferrer">PubMed 40156846</a> · <a href="https://doi.org/10.2337/dc25-0241" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) Diabetes Work Group. KDIGO 2022 Clinical Practice Guideline for Diabetes Management in Chronic Kidney Disease. Kidney Int. 2022;102(5S):S1-S127. DOI: 10.1016/j.kint.2022.06.008. <a href="https://pubmed.ncbi.nlm.nih.gov/36272764/" target="_blank" rel="noopener noreferrer">PubMed 36272764</a> · <a href="https://doi.org/10.1016/j.kint.2022.06.008" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Ian H de Boer, Kamlesh Khunti, Tami Sadusky, Katherine R Tuttle, Joshua J Neumiller, Connie M Rhee, Sylvia E Rosas, Peter Rossing, George Bakris. Diabetes Management in Chronic Kidney Disease: A Consensus Report by the American Diabetes Association (ADA) and Kidney Disease: Improving Global Outcomes (KDIGO). Diabetes Care. 2022;45(12):3075-3090. DOI: 10.2337/dci22-0027. <a href="https://pubmed.ncbi.nlm.nih.gov/36189689/" target="_blank" rel="noopener noreferrer">PubMed 36189689</a> · <a href="https://doi.org/10.2337/dci22-0027" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group. KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney Int. 2024;105(4S):S117-S314. DOI: 10.1016/j.kint.2023.10.018. <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed 38490803</a> · <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
<p><small><em>Poznámka k dôkazom: hlavná metaanalýza bola spracovaná zo štruktúrovaného abstraktu v PubMed, plný text nebol dostupný. Výsledky FLOW, SELECT, spoločnej analýzy a ďalších prác sú prevzaté z ich abstraktov v PubMed. Znenie odporúčania KDIGO 4.2.1 bolo overené v plnom texte konsenzu ADA a KDIGO. Prepočet na päť rokov a výklad predikčného intervalu sú vlastnou interpretáciou autora článku.</em></small></p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=semaglutid-oblickove-vysledky-flow">Semaglutid v štúdii FLOW a obličkové výsledky pri diabete 2. typu</a></li>
<li><a href="article.php?slug=semaglutid-select-flow-soul">Obličkové výsledky semaglutidu v štúdiách SELECT, FLOW a SOUL</a></li>
<li><a href="article.php?slug=peroralny-semaglutid-soul">Perorálny semaglutid v štúdii SOUL a obličkové výsledky</a></li>
<li><a href="article.php?slug=inkretinove-receptory-oblickove-vysledky">Obličkové účinky inkretínovej liečby a hranice dôkazu pre jednotlivé receptory</a></li>
</ul>
HTML,
]];

// Avíza sa pri publikovaní neposielajú (enqueue_newsletter = false), kým ich autor výslovne neschváli.
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'semaglutid-rocny-sklon-egfr-metaanalyza',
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
