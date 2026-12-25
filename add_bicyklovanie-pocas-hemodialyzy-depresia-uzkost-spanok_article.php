<?php

/**
 * add_bicyklovanie-pocas-hemodialyzy-depresia-uzkost-spanok_article.php
 * Hlavný zdroj: PMID 43240656, doi 10.1053/j.jrn.2026.12.004.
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
    'title'        => 'Bicyklovanie počas hemodialýzy zmiernilo depresívne príznaky, úzkosť a poruchy spánku, dialyzačnú dávku nezvýšilo',
    'slug'         => 'bicyklovanie-pocas-hemodialyzy-depresia-uzkost-spanok',
    'author'       => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top'       => 0,
    'excerpt'      => 'Randomizovaná štúdia so 105 pacientmi: 12 týždňov cvičenia trikrát týždenne zlepšilo skóre depresie, úzkosti a spánku. Preukázateľné zlepšenie URR nepriniesla.',
    'content'      => <<<'HTML'
<p>Tridsať minút šliapania do pedálov počas hemodialýzy, trikrát týždenne počas 12&nbsp;týždňov, zmiernilo depresívne a úzkostné príznaky a zlepšilo kvalitu spánku. Dialyzačná adekvátnosť vyjadrená percentuálnym poklesom koncentrácie močoviny (URR) sa oproti štandardnej starostlivosti preukázateľne nezmenila [1].</p>
<p>Obe polovice výsledku sú pre dialyzačné stredisko rovnako dôležité. Prvá podporuje cvičenie ako súčasť starostlivosti o symptómy. Druhá bráni tomu, aby sa z neho stal argument na skrátenie dialýzy. A veľkosť prínosu treba posudzovať opatrne, lebo väčšie a metodicky prísnejšie štúdie boli zdržanlivejšie.</p>
<figure>
<a href="img/bicyklovanie-pocas-hemodialyzy-depresia-uzkost-spanok.webp" rel="noopener noreferrer" target="_blank"><img src="img/bicyklovanie-pocas-hemodialyzy-depresia-uzkost-spanok.webp" alt="Nohy pacienta v dialyzačnom kresle na pedáloch malého ergometra, v pozadí dialyzačný prístroj s krvnými linkami a dialyzátorom." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna cvičenia počas hemodialýzy. Nejde o fotografiu účastníka štúdie ani konkrétneho prístroja.</figcaption>
</figure>
<h2>Prečo sa tri príznaky skúmajú spolu</h2>
<p>Depresia, úzkosť a nespavosť sa u dialyzovaných pacientov často vyskytujú súčasne a navzájom sa zhoršujú. Pri diagnostike pomocou štruktúrovaného rozhovoru sa depresia zistila u 22,8&nbsp;% dialyzovaných pacientov (95&nbsp;% IS 18,6 až 27,6&nbsp;%) [2]. Dotazníky ju často nadhodnocujú, lebo únava, nechutenstvo a porucha spánku môžu byť aj prejavom urémie.</p>
<p>Farmakologická liečba má svoje hranice. V randomizovanej štúdii porovnávajúcej sertralín s kognitívno-behaviorálnou terapiou bol po 12&nbsp;týždňoch účinok sertralínu o niečo lepší, vyskytlo sa však pri ňom viac nežiaducich udalostí [3]. Placebová skupina v tejto štúdii nebola. Nefarmakologický postup, ktorý možno poskytnúť priamo počas dialýzy, je preto lákavý.</p>
<h2>Usporiadanie štúdie</h2>
<p>Prospektívna multicentrická randomizovaná štúdia zaradila 105 hemodialyzovaných pacientov, 100 z nich ju dokončilo. Intervenčná skupina absolvovala 12&nbsp;týždňov bicyklovania počas dialýzy pod dohľadom, 30 minút trikrát týždenne. Kontrolná skupina mala bežnú starostlivosť [1].</p>
<p>Primárnym výsledkom bola zmena troch dotazníkových skóre:</p>
<ul>
<li>Beckov inventár depresie, druhá verzia (BDI-II),</li>
<li>Beckov inventár úzkosti (BAI),</li>
<li>Pittsburský index kvality spánku (PSQI).</li>
</ul>
<p>Medzi sekundárne ukazovatele patrili lipidy a URR. Miesto štúdie zostalo v abstrakte zakryté značkou z recenzného konania, takže krajinu ani typ pracovísk z neho nemožno zistiť.</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Výsledky 12-týždňového cvičenia počas hemodialýzy" tabindex="0"><table>
<caption>Výsledky po 12&nbsp;týždňoch podľa abstraktu</caption>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">Postavenie v štúdii</th><th scope="col">Výsledok pri cvičení</th><th scope="col">Hodnota p</th></tr></thead>
<tbody>
<tr><th scope="row">Depresívne príznaky (BDI-II)</th><td>primárny</td><td>zlepšenie</td><td>menej ako 0,001</td></tr>
<tr><th scope="row">Úzkosť (BAI)</th><td>primárny</td><td>zlepšenie, v kontrolnej skupine mierne zhoršenie</td><td>menej ako 0,001</td></tr>
<tr><th scope="row">Kvalita spánku (PSQI)</th><td>primárny</td><td>zlepšenie</td><td>0,009</td></tr>
<tr><th scope="row">Triacylglyceroly, LDL a HDL cholesterol</th><td>sekundárny</td><td>priaznivá zmena oproti kontrole</td><td>menej ako 0,001</td></tr>
<tr><th scope="row">URR</th><td>sekundárny</td><td>interakcia skupiny a času nevýznamná</td><td>neuvedená</td></tr>
</tbody></table></div>
<p>Cvičenie sa podľa autorov znášalo dobre a nevyvolalo hemodynamickú nestabilitu.</p>
<p>V tabuľke chýba to podstatné: o koľko bodov sa skóre zmenilo a aké boli intervaly spoľahlivosti. Abstrakt tieto údaje neobsahuje. Nízka hodnota p hovorí, že rozdiel pravdepodobne nie je náhodný. Nehovorí, či ho pacient pocítil. Pri dotazníkoch je to zásadná otázka, lebo každý má minimálny rozdiel, ktorý je pre pacienta badateľný.</p>
<h2>Zapadá výsledok do predchádzajúcich dôkazov?</h2>
<p>Smer áno, najmä pri depresii. Cochranov prehľad 89 štúdií so 4 291 účastníkmi dospel k záveru, že cvičenie depresívne príznaky u dialyzovaných pravdepodobne zmierňuje (štandardizovaný rozdiel priemerov 0,65 v prospech cvičenia; 95&nbsp;% IS 0,22 až 1,07; stredná istota dôkazov) a že účinok môže byť väčší pri cvičení trvajúcom dlhšie ako štyri mesiace. Vplyv na mortalitu, kardiovaskulárne príhody a duševnú zložku kvality života zostal neistý. Kvalita zaradených štúdií bola prevažne nízka [4].</p>
<p>Iná metaanalýza vypočítala pre aeróbne cvičenie pokles Beckovho skóre o 7,57 bodu (95&nbsp;% IS 6,89 až 8,25). Jej autori zároveň upozornili na stredné až vysoké riziko skreslenia a rôznorodosť, pre ktorú väčšinu ostatných príznakov nebolo možné súhrnne vyhodnotiť [5]. Pri spánku sa uvádza zlepšenie indexu PSQI o 5,27 bodu (95&nbsp;% IS 2,77 až 7,76), avšak prevažne podľa vlastného hodnotenia pacientov. Objektívne merania spánku boli zriedkavé a ich výsledky nejednotné [6].</p>
<h3>Prečo veľká britská štúdia nepotvrdila zlepšenie kvality života</h3>
<p>Štúdia PEDAL randomizovala 379&nbsp;pacientov na šesť mesiacov cvičenia počas dialýzy alebo bežnú starostlivosť. Rozdiel vo fyzickej zložke kvality života bol 2,4 bodu (95&nbsp;% IS od poklesu o 0,1 po vzostup o 4,8; p = 0,055) a zdatnosť meraná spotrebou kyslíka sa nezlepšila. Autori opísali slabú spoluprácu (47&nbsp;%) a ešte slabšiu adherenciu k predpísanému cvičeniu (18&nbsp;%) [7].</p>
<p>V novej štúdii ju zo 105&nbsp;pacientov dokončilo 100. V štúdii PEDAL malo vyšetrenie po šiestich mesiacoch 243 z 379 randomizovaných. Rozdiel môže vyplývať z kratšieho trvania, dôslednejšieho dohľadu, ale aj z výberu motivovanejších a zdatnejších pacientov. Kým nepoznáme vstupné kritériá a počet oslovených, nevieme, akej časti bežného dialyzačného strediska sa výsledok týka.</p>
<h3>Kardiovaskulárny prínos</h3>
<p>Šesťmesačný program bicyklovania v štúdii CYCLE-HD zmenšil hmotnosť ľavej komory o 11,1 g (95&nbsp;% IS 6,43 až 15,79) a nezvýšil výskyt arytmií. Fyzická výkonnosť ani kvalita života sa však nezmenili [8]. Cvičenie teda môže pôsobiť na srdce, aj keď ho pacient subjektívne nepocíti, a naopak zlepšiť náladu bez merateľného prírastku zdatnosti.</p>
<div class="table-responsive" role="region" aria-label="Randomizované štúdie cvičenia počas hemodialýzy" tabindex="0"><table>
<caption>Tri randomizované štúdie cvičenia počas hemodialýzy</caption>
<thead><tr><th scope="col">Štúdia</th><th scope="col">Zaradení a hodnotení</th><th scope="col">Trvanie</th><th scope="col">Primárny ukazovateľ</th><th scope="col">Výsledok</th></tr></thead>
<tbody>
<tr><th scope="row">Elsayed a spol., 2026</th><td>105 a 100</td><td>12&nbsp;týždňov</td><td>depresia, úzkosť, spánok</td><td>zlepšenie všetkých troch skóre</td></tr>
<tr><th scope="row">PEDAL, 2021</th><td>379 a 243</td><td>6&nbsp;mesiacov</td><td>fyzická zložka kvality života</td><td>bez štatisticky významného zlepšenia</td></tr>
<tr><th scope="row">CYCLE-HD, 2021</th><td>130 a 101</td><td>6&nbsp;mesiacov</td><td>hmotnosť ľavej komory</td><td>pokles o 11,1 g</td></tr>
</tbody></table></div>
<p>Štúdie si neprotirečia, lebo každá merala niečo iné. Spoločne naznačujú, že cvičenie počas dialýzy nie je univerzálnym prostriedkom na zlepšenie kvality života. Má skôr niekoľko čiastkových účinkov a ich veľkosť závisí od toho, či pacient skutočne cvičí.</p>
<h2>Čo je dôležité pre pacientov</h2>
<p>Medzinárodný prieskum medzi 1 181&nbsp;pacientmi, opatrovateľmi a zdravotníkmi zaradil medzi spoločné priority hemodialyzačných štúdií problémy s cievnym prístupom, adekvátnosť dialýzy, únavu, kardiovaskulárne choroby a mortalitu. Depresii prisudzovali väčší význam zdravotníci ako pacienti, tí naopak vyššie hodnotili možnosť cestovať, čas bez dialýzy a pocit vyčerpania po nej [9].</p>
<p>Únavu nová štúdia medzi hlavnými výsledkami neuvádza. Pri rozhovore s pacientom sa preto oplatí začať otázkou, ktorý príznak ho obmedzuje najviac. Ak je to nespavosť alebo skľúčenosť, má ponuka cvičenia oporu v údajoch. Ak je to únava, dôkazy sú slabšie: Cochranov prehľad pripúšťa možné zlepšenie, súhrnný výpočet však nebolo možné urobiť [4].</p>
<h2>Adekvátnosť dialýzy: čo sa dalo čakať</h2>
<p>Predpoklad je fyziologicky rozumný. Pri práci svalov sa zvyšuje ich prekrvenie a močovina uložená v zle perfundovanom tkanive sa ľahšie dostáva do obehu, odkiaľ ju dialyzátor odstráni. Metaanalýzy to čiastočne podporujú: jedna uvádza vzostup Kt/V o 0,07 (95&nbsp;% IS 0,01 až 0,12) [10], druhá o 0,15 (95&nbsp;% IS 0,08 až 0,21), no s vysokou heterogenitou [11]. Systematický prehľad zameraný priamo na adekvátnosť označil dôkazy o Kt/V za nejednoznačné a na klírens beta-2-mikroglobulínu nenašiel vplyv. Priaznivejšie vyznelo odstraňovanie fosfátu [12], ktoré však metaanalýza randomizovaných štúdií nepotvrdila [11].</p>
<p>Nová štúdia do tejto mozaiky pridáva ďalší nepreukázaný účinok. Správne ho treba formulovať takto: nenašiel sa dôkaz, že cvičenie zvyšuje URR. To nie je dôkaz, že URR neovplyvňuje, lebo adekvátnosť bola sekundárnym ukazovateľom a abstrakt neuvádza veľkosť rozdielu ani jeho interval spoľahlivosti.</p>
<p>URR má navyše vlastné obmedzenia. Nezohľadňuje ultrafiltráciu ani tvorbu močoviny počas dialýzy a nič nevypovedá o stredne veľkých molekulách. Odporúčanie KDOQI vychádza z modelovaného spKt/V s cieľom 1,4 a minimom 1,2 na jednu dialýzu pri režime trikrát týždenne [13].</p>
<p>Praktický záver je jednoznačný: <strong>pacient, ktorý počas dialýzy cvičí, potrebuje rovnaký dialyzačný čas a rovnakú predpísanú dávku ako pacient, ktorý necvičí.</strong></p>
<h3>Čo robiť, keď je dialyzačná dávka nízka</h3>
<p>Nízke spKt/V alebo URR má vlastný diagnostický postup, v ktorom cvičenie nie je prvým krokom. Treba overiť skutočný čas dialýzy, prietok krvi, recirkuláciu a funkciu cievneho prístupu, správnosť odberu vzoriek a až potom upraviť dialyzátor, prietoky alebo trvanie. Ak by sa pokles adekvátnosti pripísal tomu, že pacient prestal cvičiť, mohla by uniknúť stenóza fistuly.</p>
<h2>Lipidy: zaujímavý, ale nepriamy výsledok</h2>
<p>Autori zaznamenali pokles triacylglycerolov a LDL cholesterolu a vzostup HDL cholesterolu. Je to náhradný ukazovateľ v populácii, v ktorej vzťah lipidov k prognóze skresľuje podvýživa a zápal. Bez údajov o príjme potravy, zmene hypolipidemickej liečby a type dialyzátora nemožno určiť, čo zmenu spôsobilo. Na predpis cvičenia „kvôli cholesterolu“ tento výsledok nestačí.</p>
<h2>Najväčšia slabina: účastník vie, že cvičí</h2>
<p>Cvičenie nemožno zaslepiť. Pacient v intervenčnej skupine vie, že dostáva niečo navyše, a trikrát týždenne sa mu niekto osobne venuje. Kontrolná skupina podľa abstraktu náhradnú pozornosť nemala. Dotazník nálady a úzkosti pritom vypĺňa sám pacient. Časť účinku preto môže patriť spoločenskému kontaktu, očakávaniu alebo prerušeniu štvorhodinovej nečinnosti.</p>
<p>Pre prax to nemusí byť prekážka. Ak pacientovi pomôže program ako celok, je menej dôležité, ktorá jeho zložka rozhodla. Pre vedecký záver je to však podstatné. Štúdia nepreukázala, že úzkosť zmierňuje samotná svalová práca, a jej výsledok nemožno preniesť na bicykel postavený ku kreslu bez dohľadu a povzbudenia.</p>
<h2>Ako by program mohol vyzerať v dialyzačnom stredisku</h2>
<p>Autori odporúčajú cvičenie rutinne začleniť do starostlivosti. Na taký záver považujeme jednu 12-týždňovú štúdiu so 100 hodnotenými pacientmi za príliš slabý podklad, najmä po skúsenosti so štúdiou PEDAL. Rozumné je ponúknuť ho pacientom, ktorí oň majú záujem a nemajú kontraindikáciu. Pri organizácii pomôže niekoľko zásad, ktoré sú našou klinickou interpretáciou, nie protokolom štúdie:</p>
<ul>
<li><strong>Výber a vyšetrenie.</strong> Program odložiť pri nestabilnej angine pectoris, dekompenzovanom srdcovom zlyhávaní, nekontrolovanej hypertenzii alebo arytmii, závažnej hyperkaliémii, akútnej infekcii a čerstvom výkone na dolnej končatine.</li>
<li><strong>Cievny prístup.</strong> Pri fistule na hornej končatine je bicyklovanie nohami možné, ihly a linky však musia byť pevne zaistené a rameno v pokoji. Pri dialýze cez femorálny katéter cvičenie dolných končatín nie je vhodné.</li>
<li><strong>Načasovanie.</strong> Uprednostniť prvú polovicu dialýzy. Neskôr pribúda ultrafiltrovaný objem a s ním aj riziko hypotenzie.</li>
<li><strong>Intenzita.</strong> Začať krátkymi úsekmi s nízkym odporom a predlžovať ich podľa subjektívnej námahy, krvného tlaku a pulzu.</li>
<li><strong>Personál.</strong> Určiť konkrétnu osobu, ktorá program vedie. Nízka adherencia v štúdii PEDAL ukazuje, že samotný predpis nestačí.</li>
</ul>
<p>Pozitívny skríning depresie zároveň vyžaduje klinické zhodnotenie vrátane otázky na samovražedné myšlienky. Cvičenie môže liečbu dopĺňať, stredne ťažkú a ťažkú depresiu však nemá nahrádzať.</p>
<h2>Čo zostáva otvorené</h2>
<ul>
<li>Ako dlho zlepšenie pretrvá po skončení programu s dohľadom.</li>
<li>Či sa zmena skóre prejaví menším užívaním psychofarmák, lepšou adherenciou alebo menším počtom hospitalizácií.</li>
<li>Aký účinok by mal program oproti kontrole s rovnakou mierou pozornosti.</li>
<li>Či z neho majú prospech aj krehkí a veľmi starí pacienti, ktorí sú v štúdiách cvičenia zastúpení slabo.</li>
</ul>
<h2>Obmedzenia nášho rozboru</h2>
<p>Dostupný bol iba abstrakt. Nepoznáme presné hodnoty skóre, vstupné kritériá, spôsob utajenia randomizácie, počet pacientov v skupinách ani to, ako sa zohľadnilo päť osôb, ktoré štúdiu nedokončili. Hodnotenie veľkosti prínosu preto ponechávame otvorené.</p>
<h2>Záver</h2>
<p>Bicyklovanie počas hemodialýzy je realizovateľné a môže zmierniť príznaky, ktoré pacienti znášajú ťažko a lekári ich často nezachytia. Dôkazy sú najpevnejšie pri depresii, slabšie pri úzkosti a spánku. Dialyzačnú dávku nenahrádza ani nezvyšuje spôsobom, na ktorý by sa dalo spoľahnúť.</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><em>Mohamed Mamdouh Elsayed, Marwa Mohamed Hassan, Heba Essam Abou El Wafa, Raghda Ashraf Ali AboTawila, Iman Ezzat Elgohary. Impact of Intradialytic Exercise on the "Symptom Cluster" of Depression, Anxiety and Sleep Quality, and Secondary Metabolic Outcomes in Hemodialysis Patients: A randomized controlled trial. Journal of renal nutrition. 2026, publikované elektronicky pred zaradením do čísla. <a href="https://doi.org/10.1053/j.jrn.2026.12.004" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1053/j.jrn.2026.12.004</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/43240656/" target="_blank" rel="noopener noreferrer">PubMed 43240656</a>.</em></li>
<li><em>Suetonia Palmer, Mariacristina Vecchio, Jonathan C Craig, Marcello Tonelli, David W Johnson, Antonio Nicolucci, Fabio Pellegrini, Valeria Saglimbene, Giancarlo Logroscino, Steven Fishbane, Giovanni F M Strippoli. Prevalence of depression in chronic kidney disease: systematic review and meta-analysis of observational studies. Kidney international. 2013;84(1):179-91. <a href="https://doi.org/10.1038/ki.2013.77" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1038/ki.2013.77</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/23486521/" target="_blank" rel="noopener noreferrer">PubMed 23486521</a>.</em></li>
<li><em>Rajnish Mehrotra, Daniel Cukor, Mark Unruh, Tessa Rue, Patrick Heagerty, Scott D Cohen, Laura M Dember, Yaminette Diaz-Linhart, Amelia Dubovsky, Tom Greene, Nancy Grote, Nancy Kutner, Madhukar H Trivedi, Davin K Quinn, Nisha Ver Halen, Steven D Weisbord, Bessie A Young, Paul L Kimmel, S Susan Hedayati. Comparative Efficacy of Therapies for Treatment of Depression for Patients Undergoing Maintenance Hemodialysis: A Randomized Clinical Trial. Annals of internal medicine. 2019;170(6):369-379. <a href="https://doi.org/10.7326/M18-2229" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.7326/M18-2229</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/30802897/" target="_blank" rel="noopener noreferrer">PubMed 30802897</a>.</em></li>
<li><em>Amelie Bernier-Jean, Nadim A Beruni, Nicola P Bondonno, Gabrielle Williams, Armando Teixeira-Pinto, Jonathan C Craig, Germaine Wong. Exercise training for adults undergoing maintenance dialysis. The Cochrane database of systematic reviews. 2022;1(1):CD014653. <a href="https://doi.org/10.1002/14651858.CD014653" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1002/14651858.CD014653</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/35018639/" target="_blank" rel="noopener noreferrer">PubMed 35018639</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8752366/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Nicholas Hargrove, Nada El Tobgy, Olivia Zhou, Mark Pinder, Brittany Plant, Nicole Askin, Laura Bieber, David Collister, Reid Whitlock, Navdeep Tangri, Clara Bohm. Effect of Aerobic Exercise on Dialysis-Related Symptoms in Individuals Undergoing Maintenance Hemodialysis: A Systematic Review and Meta-Analysis of Clinical Trials. Clinical journal of the American Society of Nephrology. 2021;16(4):560-574. <a href="https://doi.org/10.2215/CJN.15080920" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.2215/CJN.15080920</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/33766925/" target="_blank" rel="noopener noreferrer">PubMed 33766925</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8092056/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Silvia Valera, José Carlos Diz, Belén Rey-Fernández, Daniel González-Devesa, Adrián García-Fresneda, Carlos Ayán. Efficacy of physical exercise on sleep quality in patients with chronic kidney disease: a systematic review and meta-analysis. Sleep &amp; breathing = Schlaf &amp; Atmung. 2024;28(1):381-392. <a href="https://doi.org/10.1007/s11325-023-02891-4" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1007/s11325-023-02891-4</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/37566185/" target="_blank" rel="noopener noreferrer">PubMed 37566185</a>.</em></li>
<li><em>Sharlene A Greenwood, Pelagia Koufaki, Jamie H Macdonald, Sunil Bhandari, James O Burton, Indranil Dasgupta, Kenneth Farrington, Ian Ford, Philip A Kalra, Sharon Kean, Mick Kumwenda, Iain C Macdougall, Claudia-Martina Messow, Sandip Mitra, Chante Reid, Alice C Smith, Maarten W Taal, Peter C Thomson, David C Wheeler, Claire White, Magdi Yaqoob, Thomas H Mercer. Randomized Trial-PrEscription of intraDialytic exercise to improve quAlity of Life in Patients Receiving Hemodialysis. Kidney international reports. 2021;6(8):2159-2170. <a href="https://doi.org/10.1016/j.ekir.2021.05.034" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.ekir.2021.05.034</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/34386665/" target="_blank" rel="noopener noreferrer">PubMed 34386665</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8343798/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Matthew P M Graham-Brown, Daniel S March, Robin Young, Patrick J Highton, Hannah M L Young, Darren R Churchward, Maurice Dungey, David J Stensel, Nicolette C Bishop, Nigel J Brunskill, Alice C Smith, Gerry P McCann, Alex McConnachie, James O Burton. A randomized controlled trial to investigate the effects of intra-dialytic cycling on left ventricular mass. Kidney international. 2021;99(6):1478-1486. <a href="https://doi.org/10.1016/j.kint.2021.02.027" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.kint.2021.02.027</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/34023029/" target="_blank" rel="noopener noreferrer">PubMed 34023029</a>.</em></li>
<li><em>Nicole Evangelidis, Allison Tong, Braden Manns, Brenda Hemmelgarn, David C Wheeler, Peter Tugwell, Sally Crowe, Tess Harris, Wim Van Biesen, Wolfgang C Winkelmayer, Benedicte Sautenet, Donal O'Donoghue, Helen Tam-Tham, Sajeda Youssouf, Sreedhar Mandayam, Angela Ju, Carmel Hawley, Carol Pollock, David C Harris, David W Johnson, Dena E Rifkin, Francesca Tentori, John Agar, Kevan R Polkinghorne, Martin Gallagher, Peter G Kerr, Stephen P McDonald, Kirsten Howard, Martin Howell, Jonathan C Craig, Standardized Outcomes in Nephrology-Hemodialysis (SONG-HD) Initiative. Developing a Set of Core Outcomes for Trials in Hemodialysis: An International Delphi Survey. American journal of kidney diseases. 2017;70(4):464-475. <a href="https://doi.org/10.1053/j.ajkd.2016.11.029" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1053/j.ajkd.2016.11.029</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/28238554/" target="_blank" rel="noopener noreferrer">PubMed 28238554</a>.</em></li>
<li><em>Jiang Pu, Zheng Jiang, Weihua Wu, Li Li, Liling Zhang, Ying Li, Qi Liu, Santao Ou. Efficacy and safety of intradialytic exercise in haemodialysis patients: a systematic review and meta-analysis. BMJ open. 2019;9(1):e020633. <a href="https://doi.org/10.1136/bmjopen-2017-020633" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1136/bmjopen-2017-020633</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/30670499/" target="_blank" rel="noopener noreferrer">PubMed 30670499</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC6347951/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Gustavo D Ferreira, Maristela Bohlke, Christiano M Correa, Etiene C Dias, Rafael B Orcy. Does Intradialytic Exercise Improve Removal of Solutes by Hemodialysis? A Systematic Review and Meta-analysis. Archives of physical medicine and rehabilitation. 2019;100(12):2371-2380. <a href="https://doi.org/10.1016/j.apmr.2019.02.009" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.apmr.2019.02.009</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/30922880/" target="_blank" rel="noopener noreferrer">PubMed 30922880</a>.</em></li>
<li><em>Danielle L Kirkman, Matthew Scott, Jason Kidd, Jamie H Macdonald. The effects of intradialytic exercise on hemodialysis adequacy: A systematic review. Seminars in dialysis. 2019;32(4):368-378. <a href="https://doi.org/10.1111/sdi.12785" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1111/sdi.12785</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/30968465/" target="_blank" rel="noopener noreferrer">PubMed 30968465</a>.</em></li>
<li><em>National Kidney Foundation. KDOQI Clinical Practice Guideline for Hemodialysis Adequacy: 2015 update. American journal of kidney diseases. 2015;66(5):884-930. <a href="https://doi.org/10.1053/j.ajkd.2015.07.015" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1053/j.ajkd.2015.07.015</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/26498416/" target="_blank" rel="noopener noreferrer">PubMed 26498416</a>.</em></li>
</ol>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=cvicenie-pocas-hemodialyzy-mortalita-hospitalizacie">Cvičenie počas hemodialýzy, mortalita a hospitalizácie</a></li>
<li><a href="article.php?slug=sebestacnost-a-vyber-cvicenia-pri-chorobe-obliciek">Výber pohybovej liečby pri chronickej chorobe obličiek podľa toho, čo pacient zvládne sám</a></li>
<li><a href="article.php?slug=priznaky-po-zacati-hemodialyzy-reset-dialysis">Ktoré príznaky ustúpia po začatí hemodialýzy?</a></li>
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
    'log_prefix' => 'add_bicyklovanie-pocas-hemodialyzy-depresia-uzkost-spanok_article',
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
