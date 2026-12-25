<?php

/**
 * add_best-fluids-vyvazeny-krystaloid-naklady-transplantacia_article.php
 * Hlavný zdroj: PMID 43239798, doi 10.1097/TP.0000000000005948.
 * Autori zdroja sú v source_authors.php.
 */

if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

$articles = [];

$articles[] = [
    'title'        => 'BEST-Fluids: vyvážený kryštaloid po transplantácii obličky znížil oneskorený nástup funkcie štepu bez preukázaného zvýšenia nákladov',
    'slug'         => 'best-fluids-vyvazeny-krystaloid-naklady-transplantacia',
    'author'       => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top'       => 0,
    'excerpt'      => 'Ekonomická analýza 807 príjemcov obličky od mŕtveho darcu: ročné náklady 92 772 oproti 94 890 austrálskym dolárom (p = 0,80), oneskorený nástup funkcie štepu 30 % oproti 40 %.',
    'content'      => <<<'HTML'
<p>Vyvážený roztok Plasma-Lyte 148 znížil v štúdii BEST-Fluids výskyt oneskoreného nástupu funkcie štepu oproti 0,9&nbsp;% roztoku chloridu sodného zo 40 na 30&nbsp;%. Nová ekonomická analýza ukazuje, že tento prínos nesprevádzalo preukázateľné zvýšenie nákladov: ročná starostlivosť stála v priemere 92 772 austrálskych dolárov pri vyváženom roztoku a 94 890 pri chloride sodnom (p = 0,80) [1].</p>
<p>Tvrdenie, že vyvážený roztok šetrí peniaze, by však bolo prehnané. Rozdiel nákladov bol malý a štatisticky neistý a počet rokov života upravených o kvalitu (QALY) sa v prvom roku nelíšil. Presnejšie je povedať, že zmena roztoku prináša klinický úžitok a ekonomický argument proti nej sa nenašiel.</p>
<figure>
<a href="img/best-fluids-vyvazeny-krystaloid-naklady-transplantacia.webp" rel="noopener noreferrer" target="_blank"><img src="img/best-fluids-vyvazeny-krystaloid-naklady-transplantacia.webp" alt="Dva infúzne vaky s čírym roztokom na stojane v operačnej sále, v rozostrenom pozadí pracuje transplantačný tím." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna k perioperačnej infúznej liečbe pri transplantácii obličky. Nejde o snímku pacienta ani konkrétneho výrobku.</figcaption>
</figure>
<h2>Prečo na chloride záleží</h2>
<p>Roztok 0,9&nbsp;% chloridu sodného obsahuje 154&nbsp;mmol/l sodíka aj chloridu. Koncentrácia chloridu je teda výrazne vyššia ako v plazme. Pri väčších objemoch vzniká hyperchloremická metabolická acidóza. Presun draslíka z buniek pri acidóze potom môže zvýšiť kaliémiu, hoci roztok draslík neobsahuje. Predpokladá sa aj nepriaznivý vplyv nadbytku chloridu na prietok krvi obličkou.</p>
<p>Plasma-Lyte 148 obsahuje na liter 140&nbsp;mmol sodíka, 5&nbsp;mmol draslíka, 1,5&nbsp;mmol horčíka, 98&nbsp;mmol chloridu, 27&nbsp;mmol acetátu a 23&nbsp;mmol glukonátu [2]. Práve prítomnosť draslíka bola dlho dôvodom, prečo sa mu pri transplantácii lekári vyhýbali. Údaje túto obavu nepotvrdili.</p>
<h2>Čo ukázala pôvodná štúdia</h2>
<p>BEST-Fluids prebiehala v 16 nemocniciach Austrálie a Nového Zélandu ako pragmatická, dvojito zaslepená randomizovaná štúdia zabudovaná do registra. Zaradila dospelých aj deti s transplantáciou obličky od mŕtveho darcu. Vylúčení boli príjemcovia viacerých orgánov a pacienti s hmotnosťou pod 20 kg. Skúšaný roztok sa podával počas operácie a do 48 hodín po nej, objem a rýchlosť určoval ošetrujúci lekár [3].</p>
<p>Oneskorený nástup funkcie štepu, definovaný ako dialýza v prvých siedmich dňoch, sa vyskytol u 121 zo 404&nbsp;pacientov s vyváženým roztokom a u 160 zo 403&nbsp;pacientov s chloridom sodným. Upravené relatívne riziko bolo 0,74 (95&nbsp;% IS 0,66 až 0,84) a upravený rozdiel rizík 10,1 percentuálneho bodu (95&nbsp;% IS 3,5 až 16,6) [3].</p>
<p>Z absolútneho rozdielu vychádza, že na zabránenie jednému prípadu treba vyvážený roztok podať približne desiatim príjemcom. Podľa hraníc intervalu spoľahlivosti to môže byť šesť až 29&nbsp;pacientov. Ide o náš výpočet pre túto populáciu a sedemdňový horizont.</p>
<h2>Čo pridáva ekonomická analýza</h2>
<p>Hodnotenie nákladov sa opieralo o tých istých 807&nbsp;pacientov. Náklady sa počítali z pohľadu platiteľa zdravotnej starostlivosti počas 12&nbsp;mesiacov od prijatia na transplantáciu a zahŕňali infúzne roztoky aj ostatnú zdravotnú starostlivosť, v cenách roku 2021 [1].</p>
<div class="table-responsive" role="region" aria-label="Ekonomické a klinické výsledky BEST-Fluids" tabindex="0"><table>
<caption>Výsledky počas 12&nbsp;mesiacov</caption>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">Plasma-Lyte 148 (404&nbsp;pacientov)</th><th scope="col">0,9&nbsp;% chlorid sodný (403&nbsp;pacientov)</th><th scope="col">Hodnota p</th></tr></thead>
<tbody>
<tr><th scope="row">Priemerné celkové náklady</th><td>92 772 austrálskych dolárov</td><td>94 890 austrálskych dolárov</td><td>0,80</td></tr>
<tr><th scope="row">Oneskorený nástup funkcie štepu</th><td>30&nbsp;%</td><td>40&nbsp;%</td><td>menej ako 0,01</td></tr>
<tr><th scope="row">Roky života upravené o kvalitu (QALY)</th><td>0,92</td><td>0,93</td><td>0,83</td></tr>
</tbody></table></div>
<p>Bodový rozdiel nákladov je 2 118 austrálskych dolárov v prospech vyváženého roztoku, teda približne 2&nbsp;% celkovej sumy. Záver podľa autorov obstál aj v analýzach citlivosti.</p>
<h2>Ako tento výsledok správne čítať</h2>
<h3>Nevýznamný rozdiel nie je dôkaz rovnosti</h3>
<p>Hodnota p = 0,80 znamená, že údaje rozdiel nepreukázali. Neznamená, že náklady sú rovnaké. Na to by bola potrebná vopred stanovená hranica ekvivalencie a interval spoľahlivosti, ktorý by sa do nej zmestil. Abstrakt interval neuvádza. Náklady po transplantácii majú navyše veľký rozptyl, pretože niekoľko pacientov s dlhou hospitalizáciou alebo stratou štepu dokáže priemer výrazne posunúť. Štúdia s 807&nbsp;pacientmi bola navrhnutá na zachytenie rozdielu vo funkcii štepu, nie v nákladoch.</p>
<h3>Rovnaké QALY neznamenajú, že na výsledku nezáleží</h3>
<p>QALY spája dĺžku a kvalitu života. Niekoľko dialýz v prvom týždni sa do ročného súčtu premietne nepatrne, aj keď ich pacient aj oddelenie vnímajú ako vážnu komplikáciu. Hlavný dlhodobý dôsledok, teda prípadný rozdiel v prežívaní štepu, sa za 12&nbsp;mesiacov prejaviť nestihne.</p>
<h3>Prečo sa menej dialýz nepremietlo do jasnej úspory</h3>
<p>Americká analýza 12 097 transplantácií spájala oneskorený nástup funkcie štepu s nákladmi vyššími približne o 18 000 dolárov a s hospitalizáciou dlhšou o šesť dní [4]. Pri rozdiele desiatich percentuálnych bodov vo výskyte by to pri jednoduchom prepočte znamenalo asi 1 800 dolárov na jedného príjemcu. Poradie veľkosti teda zodpovedá bodovému rozdielu v štúdii BEST-Fluids, hoci meny, obdobia a zdravotné systémy nemožno priamo porovnávať. V rozptyle celkových nákladov sa taká suma ľahko stratí.</p>
<h2>Zapadá to do ostatných dôkazov?</h2>
<p>Staršia Cochranova analýza z roku 2016 rozdiel vo výskyte oneskoreného nástupu funkcie štepu nenašla (RR 1,03; 95&nbsp;% IS 0,62 až 1,70), hoci acidóza bola pri vyvážených roztokoch miernejšia. Zahŕňala však iba šesť malých štúdií a 70&nbsp;% účastníkov malo živého darcu, pri ktorom je táto komplikácia zriedkavá [5].</p>
<p>Po zverejnení BEST-Fluids sa obraz zmenil:</p>
<div class="table-responsive" role="region" aria-label="Metaanalýzy vyvážených roztokov pri transplantácii obličky" tabindex="0"><table>
<caption>Súhrnné analýzy: vyvážený roztok oproti 0,9&nbsp;% chloridu sodnému</caption>
<thead><tr><th scope="col">Práca</th><th scope="col">Podklad</th><th scope="col">Relatívne riziko oneskoreného nástupu funkcie štepu</th></tr></thead>
<tbody>
<tr><th scope="row">Wan a spol., Cochrane 2016</th><td>3 štúdie, 298 účastníkov</td><td>1,03 (95&nbsp;% IS 0,62 až 1,70)</td></tr>
<tr><th scope="row">Pereira a spol., 2024</th><td>12 štúdií, 1 668&nbsp;pacientov</td><td>0,82 (95&nbsp;% IS 0,71 až 0,94)</td></tr>
<tr><th scope="row">Chang a spol., 2024</th><td>11 štúdií, 1 717&nbsp;pacientov</td><td>0,82 (95&nbsp;% IS 0,69 až 0,98)</td></tr>
</tbody></table></div>
<p>Novšie metaanalýzy [6, 7] nie sú nezávislým potvrdením. Zdieľajú tie isté štúdie a najväčšiu váhu v nich má práve BEST-Fluids. Vplyv na kreatinín v prvom týždni, diurézu a dĺžku hospitalizácie nepreukázali.</p>
<h2>Kaliémia: obava, ktorá sa obrátila</h2>
<p>Už v roku 2005 porovnala dvojito zaslepená štúdia Ringerov laktát s chloridom sodným, prevažne pri transplantácii od živého darcu. Predčasne ju ukončili z bezpečnostných dôvodov: kaliémiu nad 6&nbsp;mmol/l malo 5 z 26&nbsp;pacientov s chloridom sodným a nikto z 25&nbsp;pacientov s Ringerovým laktátom [8].</p>
<p>Pri mŕtvom darcovi sa s Plasma-Lyte 148 zaznamenala hyperkaliémia u 50&nbsp;% pacientov, s chloridom sodným u 80&nbsp;%. Liečbu pre ňu potrebovalo 21&nbsp;% oproti 64&nbsp;% [9]. Štúdia mala iba 49 účastníkov. Súhrnný odhad v austrálskom odporúčaní je opatrnejší: riziko hyperkaliémie sa pri vyvážených roztokoch nezvýšilo (RR 0,87; 95&nbsp;% IS 0,59 až 1,27), jeho zníženie však nie je isté [2].</p>
<p>Štyri až päť milimolov draslíka na liter je menej alebo približne toľko, koľko má pacient v plazme. Taký roztok hyperkaliémiu nespôsobí riedením a obmedzením acidózy môže pomôcť. <strong>Pri oligúrii a hyperkaliémii však zostáva rozhodujúce kontrolovať draslík, liečiť príčinu a nepodávať tekutiny naslepo, nech je vak akýkoľvek.</strong></p>
<h2>Čo hovoria odporúčania</h2>
<p>Austrálsko-novozélandská skupina CARI v roku 2025 odporučila vyvážené roztoky u príjemcov obličky od mŕtveho darcu so strednou istotou dôkazov. Odhadla o 69 prípadov oneskoreného nástupu funkcie štepu menej na 1 000&nbsp;pacientov (95&nbsp;% IS o 23 až 111). Pri živom darcovi ich iba navrhuje, s nízkou istotou, lebo očakávaný prínos je asi sedem prípadov na 1 000 [2].</p>
<p>Rozdiel medzi 101 prípadmi na 1 000 v štúdii BEST-Fluids a 69 v odporúčaní vyplýva z iného relatívneho účinku a základného rizika. Pracovisko s nízkym výskytom tejto komplikácie môže čakať menší absolútny prínos.</p>
<h2>Oneskorený nástup funkcie štepu: na čo si dať pozor</h2>
<p>Komplikácia sa spája s horšou prognózou. Metaanalýza uviedla pri jej výskyte o 41&nbsp;% vyššie riziko straty štepu (RR 1,41; 95&nbsp;% IS 1,27 až 1,56) a o 38&nbsp;% vyššie riziko akútnej rejekcie [10]. Horší výsledok sa pozoroval najmä vtedy, keď trvala dlhšie ako dva týždne [11].</p>
<p>Z tejto súvislosti sa nedá odvodiť, že jej zníženie roztokom predĺži život štepu. Oneskorený nástup funkcie je sčasti príčinou a sčasti prejavom horšej kvality orgánu, dlhšej ischémie a stavu príjemcu. Definícia založená na dialýze navyše závisí od rozhodnutia lekára. Pacient dialyzovaný jediný raz pre hyperkaliémiu a pacient odkázaný na dialýzu tri týždne sú v štatistike rovnakým prípadom. Práve pri roztokoch je to dôležité: ak vyvážený roztok zmierni acidózu a hyperkaliémiu, môže znížiť počet dialýz bez toho, aby sa štep zotavil rýchlejšie. Abstrakty oboch analýz na túto otázku odpoveď nedávajú.</p>
<p>Roztok je len jedným z ovplyvniteľných faktorov. Hypotermická strojová perfúzia znížila podľa Cochranovho prehľadu výskyt oneskoreného nástupu funkcie (RR 0,78; 95&nbsp;% IS 0,69 až 0,88) a pri kontinuálnom použití zlepšila aj ročné prežívanie štepu [12]. Obe opatrenia pôsobia v inej fáze a navzájom sa nevylučujú, ich spoločný účinok však tieto práce nehodnotili.</p>
<h2>Čo z toho plynie pre transplantačné pracovisko</h2>
<ol>
<li>Pri transplantácii od mŕtveho darcu má byť vyvážený kryštaloid východiskovou voľbou. Podporuje to randomizovaná štúdia aj odporúčanie CARI.</li>
<li>Zmena sa musí týkať celého reťazca: operačnej sály, prebúdzacej izby aj oddelenia. V štúdii sa roztok podával až 48 hodín.</li>
<li>Vyvážené roztoky nie sú navzájom totožné. Najsilnejší dôkaz sa viaže na Plasma-Lyte 148. Prenos na Ringerov laktát alebo iné prípravky je pravdepodobný, ale menej podložený.</li>
<li>Druh roztoku nenahrádza úvahu o objeme. Preťaženie tekutinami škodí pri každom zložení.</li>
<li>Ak nemocnica zmenu zavádza, oplatí sa sledovať výskyt dialýzy v prvom týždni, kaliémiu, dĺžku hospitalizácie a cenu roztokov pred zmenou a po nej.</li>
</ol>
<p>Austrálske sumy nemožno prepočítať kurzom na slovenské pomery. Cena infúznych vakov, úhrada hospitalizácie aj náklady na dialýzu sú iné. Prenosná je štruktúra úvahy: cena roztoku tvorí pri transplantácii zanedbateľnú časť nákladov, kým dialýza a dlhšia hospitalizácia nie. Slovenské náklady sme nehodnotili.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Ročný horizont nezachytí prípadný rozdiel v prežívaní štepu ani náklady na návrat k dialýze.</li>
<li>Perspektíva platiteľa nezahŕňa výdavky pacienta a stratu príjmu.</li>
<li>Abstrakt neuvádza intervaly spoľahlivosti nákladov ani podrobnosti analýz citlivosti. Plný text je síce pod otvorenou licenciou, vydavateľova stránka nám ho však automaticky nesprístupnila.</li>
<li>Medzi podporovateľmi pôvodnej štúdie je uvedený výrobca roztokov Baxter. Štúdia bola dvojito zaslepená a podporili ju aj verejné granty.</li>
<li>Výsledky sa netýkajú príjemcov s hmotnosťou pod 20 kg ani súčasnej transplantácie viacerých orgánov.</li>
</ul>
<h2>Záver</h2>
<p>Pri transplantácii obličky od mŕtveho darcu je vyvážený kryštaloid jednoduchým opatrením s doloženým krátkodobým prínosom. Ekonomická analýza odstraňuje obavu, že by sa zaň platilo citeľne vyššími ročnými nákladmi, ale úsporu ani dlhšie prežívanie štepu nedokazuje. Na to treba dlhodobé registrové sledovanie účastníkov.</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><em>Winnie Chen, Martin Howell, Kirsten Howard, David W Johnson, Carmel Hawley, Magid Fahim, Elaine M Pascoe, Charani Kiriwandeniya, Laura E Hickey, Liza Vergara, Pushparaj Velayudham, Andreea Zaharia, Hayley Candler, Julie Varghese, Donna Reidlinger, Steven J Chadban, Michael G Collins, BEST-Fluids Investigators. A Within-trial Cost-effectiveness Analysis of Balanced Crystalloid Solution Versus Saline in Deceased Donor Kidney Transplantation (BEST-Fluids). Transplantation. 2026, publikované elektronicky pred zaradením do čísla. <a href="https://doi.org/10.1097/TP.0000000000005948" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1097/TP.0000000000005948</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/43239798/" target="_blank" rel="noopener noreferrer">PubMed 43239798</a>.</em></li>
<li><em>Colm O'Reilly, David Tunnicliffe, Allan Blackley, Michael Collins, Emmy O'Neill, Siah Kim, Karthik Venkataraman, Emily See, Ross Francis. CARI Guideline: Evidence-Based Recommendations for Balanced Electrolyte Solutions to Improve Kidney Transplant Outcomes. Kidney international reports. 2025;10(8):2566-2574. <a href="https://doi.org/10.1016/j.ekir.2025.05.051" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.ekir.2025.05.051</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/40814637/" target="_blank" rel="noopener noreferrer">PubMed 40814637</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12347848/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Michael G Collins, Magid A Fahim, Elaine M Pascoe, Carmel M Hawley, David W Johnson, Julie Varghese, Laura E Hickey, Philip A Clayton, Kathryn B Dansie, Rachael C McConnochie, Liza A Vergara, Charani Kiriwandeniya, Donna Reidlinger, Peter F Mount, Laurence Weinberg, Colin J McArthur, P Toby Coates, Zoltan H Endre, David Goodman, Kirsten Howard, Martin Howell, Jagadish S Jamboti, John Kanellis, Jerome M Laurence, Wai H Lim, Steven J McTaggart, Philip J O'Connell, Helen L Pilmore, Germaine Wong, Steven J Chadban, BEST-Fluids Investigators, Australasian Kidney Trials Network. Balanced crystalloid solution versus saline in deceased donor kidney transplantation (BEST-Fluids): a pragmatic, double-blind, randomised, controlled trial. Lancet. 2023;402(10396):105-117. <a href="https://doi.org/10.1016/S0140-6736(23)00642-6" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/S0140-6736(23)00642-6</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/37343576/" target="_blank" rel="noopener noreferrer">PubMed 37343576</a>.</em></li>
<li><em>Daniel W Kim, Demetra Tsapepas, Kristen L King, S Ali Husain, Frank A Corvino, Allison Dillon, Weiying Wang, Tracy J Mayne, Sumit Mohan. Financial impact of delayed graft function in kidney transplantation. Clinical transplantation. 2020;34(10):e14022. <a href="https://doi.org/10.1111/ctr.14022" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1111/ctr.14022</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/32573812/" target="_blank" rel="noopener noreferrer">PubMed 32573812</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8415124/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Susan Wan, Matthew A Roberts, Peter Mount. Normal saline versus lower-chloride solutions for kidney transplantation. The Cochrane database of systematic reviews. 2016;2016(8):CD010741. <a href="https://doi.org/10.1002/14651858.CD010741.pub2" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1002/14651858.CD010741.pub2</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/27502170/" target="_blank" rel="noopener noreferrer">PubMed 27502170</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8552440/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Lucas Carvalho Pereira, Igor Carvalho Pereira, Thamiris Dias Delfino Cabral, Patricia Viana, Arthur Mendonça Ribeiro, Sara Amaral. Balanced Crystalloids Versus Normal Saline in Kidney Transplant Patients: An Updated Systematic Review, Meta-analysis, and Trial Sequential Analysis. Anesthesia and analgesia. 2024;139(1):58-67. <a href="https://doi.org/10.1213/ANE.0000000000006932" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1213/ANE.0000000000006932</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/38578867/" target="_blank" rel="noopener noreferrer">PubMed 38578867</a>.</em></li>
<li><em>Tzu Chang, Ming-Chieh Shih, Yi-Luen Wu, Tsung-Ta Wu, Jen-Ting Yang, Chun-Yu Wu. Comparative efficacy of balanced crystalloids versus 0.9% saline on delayed graft function and perioperative outcomes in kidney transplantation: a meta-analysis of randomised controlled trials. British journal of anaesthesia. 2024;133(6):1173-1182. <a href="https://doi.org/10.1016/j.bja.2024.08.008" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.bja.2024.08.008</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/39277457/" target="_blank" rel="noopener noreferrer">PubMed 39277457</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11589481/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Catherine M N O'Malley, Robert J Frumento, Mark A Hardy, Alan I Benvenisty, Tricia E Brentjens, John S Mercer, Elliott Bennett-Guerrero. A randomized, double-blind comparison of lactated Ringer's solution and 0.9% NaCl during renal transplantation. Anesthesia and analgesia. 2005;100(5):1518-1524. <a href="https://doi.org/10.1213/01.ANE.0000150939.28904.81" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1213/01.ANE.0000150939.28904.81</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/15845718/" target="_blank" rel="noopener noreferrer">PubMed 15845718</a>.</em></li>
<li><em>L Weinberg, L Harris, R Bellomo, F L Ierino, D Story, G Eastwood, M Collins, L Churilov, P F Mount. Effects of intraoperative and early postoperative normal saline or Plasma-Lyte 148® on hyperkalaemia in deceased donor renal transplantation: a double-blind randomized trial. British journal of anaesthesia. 2017;119(4):606-615. <a href="https://doi.org/10.1093/bja/aex163" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1093/bja/aex163</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/29121282/" target="_blank" rel="noopener noreferrer">PubMed 29121282</a>.</em></li>
<li><em>Sri G Yarlagadda, Steven G Coca, Richard N Formica, Emilio D Poggio, Chirag R Parikh. Association between delayed graft function and allograft and patient survival: a systematic review and meta-analysis. Nephrology, dialysis, transplantation. 2009;24(3):1039-47. <a href="https://doi.org/10.1093/ndt/gfn667" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1093/ndt/gfn667</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/19103734/" target="_blank" rel="noopener noreferrer">PubMed 19103734</a>.</em></li>
<li><em>Mateus Swarovsky Helfer, Jeferson de Castro Pompeo, Otávio Roberto Silva Costa, Alessandra Rosa Vicari, Adriana Reginato Ribeiro, Roberto Ceratti Manfro. Long-term effects of delayed graft function duration on function and survival of deceased donor kidney transplants. Jornal brasileiro de nefrologia. 2019;41(2):231-241. <a href="https://doi.org/10.1590/2175-8239-jbn-2018-0065" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1590/2175-8239-jbn-2018-0065</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/30300438/" target="_blank" rel="noopener noreferrer">PubMed 30300438</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC6699432/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Samuel J Tingle, Emily R Thompson, Rodrigo S Figueiredo, John Ag Moir, Michael Goodfellow, David Talbot, Colin H Wilson. Normothermic and hypothermic machine perfusion preservation versus static cold storage for deceased donor kidney transplantation. The Cochrane database of systematic reviews. 2024;7(7):CD011671. <a href="https://doi.org/10.1002/14651858.CD011671.pub3" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1002/14651858.CD011671.pub3</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/38979743/" target="_blank" rel="noopener noreferrer">PubMed 38979743</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11232102/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
</ol>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=hypotermicka-strojova-perfuzia-holandsko-dcd-dbd">Hypotermická strojová perfúzia ako národný štandard: prínos najmä pre obličky od darcov po obehovej smrti</a></li>
<li><a href="article.php?slug=transplantacia-oblicky-prijemcovia-nad-70-rokov-mortalita">Transplantácia obličky po sedemdesiatke: mortalita prvého roka a úloha včasného zlyhania štepu</a></li>
<li><a href="article.php?slug=genericky-takrolimus-bioekvivalencia-transplantacia-obliciek">Generický takrolimus nebol u príjemcov obličky bioekvivalentný s originálom, údolná koncentrácia rozdiel neodhalila</a></li>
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
    'log_prefix' => 'add_best-fluids-vyvazeny-krystaloid-naklady-transplantacia_article',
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
