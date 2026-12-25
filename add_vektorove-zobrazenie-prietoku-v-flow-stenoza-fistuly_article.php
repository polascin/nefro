<?php

/**
 * add_vektorove-zobrazenie-prietoku-v-flow-stenoza-fistuly_article.php
 * Hlavný zdroj: PMID 43213276, doi 10.1002/jum.70593.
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
    'title'        => 'Vektorové zobrazenie prietoku pri stenóze fistuly: najlepšie rozlišoval prietok v brachiálnej artérii',
    'slug'         => 'vektorove-zobrazenie-prietoku-v-flow-stenoza-fistuly',
    'author'       => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top'       => 0,
    'excerpt'      => 'V štúdii V-Flow so 102 pacientmi dosiahla plocha pod ROC krivkou pri prietoku v brachiálnej artérii 0,905. Hranicu 367 ml/min treba overiť v inej populácii, na indikáciu angioplastiky nestačí.',
    'content'      => <<<'HTML'
<p>Vektorové zobrazenie prietoku ukazuje smer a rýchlosť prúdiacej krvi v každom bode ultrazvukového obrazu. Pri arteriovenóznej fistule, kde sa prúd láme, víri a miestami obracia, je to lákavá možnosť. Čínska štúdia so 102 hemodialyzovanými pacientmi zistila najlepšiu rozlišovaciu schopnosť pri objemovom prietoku v brachiálnej artérii: plocha pod ROC krivkou bola 0,905 (95&nbsp;% IS 0,839 až 0,971) [1].</p>
<p>Práve tu sa oplatí spozornieť. Objemový prietok v brachiálnej artérii nie je nový ukazovateľ a dá sa zmerať aj bežným duplexným vyšetrením. Štúdia tak nepriamo potvrdzuje hodnotu jednoduchého merania. Pridaná hodnota samotných vektorových parametrov zostáva otvorená.</p>
<figure>
<a href="img/vektorove-zobrazenie-prietoku-v-flow-stenoza-fistuly.webp" rel="noopener noreferrer" target="_blank"><img src="img/vektorove-zobrazenie-prietoku-v-flow-stenoza-fistuly.webp" alt="Priesvitné spojenie artérie so žilou, v artérii sú prúdnice rovnobežné, v prvom úseku žily sa menia na víry." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna k prúdeniu krvi v anastomóze arteriovenóznej fistuly. Nejde o ultrazvukový záznam pacienta.</figcaption>
</figure>
<h2>Čo bežný Doppler nevidí</h2>
<p>Klasické dopplerovské vyšetrenie meria zložku rýchlosti v smere ultrazvukového lúča. Skutočnú rýchlosť dopočítava podľa uhla, ktorý nastaví vyšetrujúci. V priamej tepne s usporiadaným prúdom to stačí. V anastomóze a v zakrivenom úseku žily sa však smer prúdu mení z milimetra na milimeter a jediný správny uhol neexistuje.</p>
<p>Vektorové metódy sledujú ten istý bod z viacerých smerov a skladajú z nich výsledný vektor. Výrobcovia používajú rôzne riešenia a obchodné názvy, V-Flow je jedným z nich. Zo záznamu sa potom odvodzujú ukazovatele, ktoré bežný Doppler neposkytuje:</p>
<ul>
<li><strong>šmykové napätie na stene</strong> (wall shear stress, WSS), teda sila, ktorou prúd pôsobí na endotel v smere toku,</li>
<li><strong>oscilačný index šmyku</strong> (OSI), ktorý vyjadruje, ako často sa smer tejto sily mení,</li>
<li><strong>index turbulencie</strong>, miera neusporiadanosti vektorov v zvolenej oblasti.</li>
</ul>
<h2>Prečo na prúdení záleží</h2>
<p>Miesta s nízkym a kmitajúcim šmykovým napätím sa v modeloch fistuly zhodujú s miestami, kde neskôr vznikajú stenózy. Výpočtový model skutočnej fistuly na zápästí ukázal takéto narušené prúdenie na dne anastomózy a v ohybe žily za ňou [2]. Ide o oblasť, ktorú nefrológ pozná ako najčastejšie miesto juxtaanastomotickej stenózy.</p>
<p>V-Flow umožňuje podobné veličiny odhadnúť priamo pri lôžku. V súbore 21&nbsp;pacientov mal najnižšie šmykové napätie zakrivený úsek a najvyšší oscilačný index oblasť anastomózy [3]. Či meranie dokáže stenózu predpovedať skôr, než vznikne, tieto prierezové práce nezisťovali.</p>
<h2>Usporiadanie novej štúdie</h2>
<p>Autori zaradili 102&nbsp;pacientov dialyzovaných cez natívnu fistulu. Rozdelili ich dvoma spôsobmi: podľa dostatočnosti prietoku krvi a podľa prítomnosti stenózy. V skupinách porovnali bežné ultrazvukové parametre s parametrami V-Flow [1].</p>
<p>Abstrakt neuvádza, čím sa stenóza potvrdila. Nevieme, či bola referenčným vyšetrením angiografia, duplexná ultrasonografia alebo klinický obraz, ani či vyšetrujúci poznal zaradenie pacienta. Z textu nie je celkom jasné ani to, na ktoré z dvoch delení sa vzťahuje uvedená plocha pod krivkou.</p>
<p>Táto nejasnosť nie je formalita. Ak by sa prietokom v brachiálnej artérii určovala skupina s nedostatočným prietokom krvi, ukazovateľ by z veľkej časti predpovedal sám seba. A ak by stenózu určovalo to isté ultrazvukové vyšetrenie, výsledok by bol nadhodnotený.</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Hlavné výsledky štúdie V-Flow" tabindex="0"><table>
<caption>Hlavné výsledky podľa abstraktu</caption>
<thead><tr><th scope="col">Parameter</th><th scope="col">Zistenie</th></tr></thead>
<tbody>
<tr><th scope="row">Objemový prietok v brachiálnej artérii</th><td>plocha pod ROC krivkou 0,905 (95&nbsp;% IS 0,839 až 0,971)</td></tr>
<tr><th scope="row">Prahová hodnota</th><td>367&nbsp;ml/min, senzitivita 88,0&nbsp;%, špecificita 89,0&nbsp;%</td></tr>
<tr><th scope="row">Index turbulencie 5 a 10 mm od anastomózy</th><td>pri stenóze nižší, rozdiel výraznejší vo vzdialenosti 5 mm</td></tr>
<tr><th scope="row">Priemerné šmykové napätie na prednej stene blízko anastomózy</th><td>pri stenóze vyššie ako v skupine bez stenózy</td></tr>
</tbody></table></div>
<p>Nižšia turbulencia pri stenóze môže prekvapiť. Za zúžením by sme čakali vírenie, nie pokoj. Možným vysvetlením je, že stenóza znížila celkový prietok a s ním aj energiu prúdu v mieste merania blízko anastomózy, alebo že sa meralo pred zúžením, nie za ním. Bez údajov o polohe stenóz to nemožno rozhodnúť.</p>
<h2>Rovnaká metóda, rozdielne smery</h2>
<p>Pri porovnaní s ďalšími prácami sa ukáže, prečo sa vektorové parametre zatiaľ nedajú používať podľa jednoduchej tabuľky.</p>
<div class="table-responsive" role="region" aria-label="Vektorové zobrazenie prietoku pri fistule v klinických štúdiách" tabindex="0"><table>
<caption>Vektorové zobrazenie prietoku pri fistule v klinických štúdiách</caption>
<thead><tr><th scope="col">Štúdia</th><th scope="col">Pacienti</th><th scope="col">Miesto merania</th><th scope="col">Nález pri stenóze alebo dysfunkcii</th></tr></thead>
<tbody>
<tr><th scope="row">Chen Yingshan a spol., 2026</th><td>102</td><td>blízko anastomózy</td><td>vyššie WSS na prednej stene, nižšia turbulencia</td></tr>
<tr><th scope="row">Peng a spol., 2026</th><td>113</td><td>brachiálna artéria</td><td>nižšie WSS (medián 1,18 oproti 1,65 Pa)</td></tr>
<tr><th scope="row">Chen Nanjie a spol., 2026</th><td>37</td><td>fistula</td><td>nižšie WSS aj turbulencia, tuhšia stena</td></tr>
<tr><th scope="row">Nguyen a spol., 2020</th><td>12, z nich 5 s angiografiou</td><td>stenóza</td><td>nižšia koncentrácia vektorov pri závažnejšom zúžení</td></tr>
</tbody></table></div>
<p>Šmykové napätie bolo pri stenóze v jednej práci vyššie, v dvoch nižšie. Nemusí to byť rozpor. V prívodnej tepne napätie klesá, lebo stenóza znižuje prietok. Priamo v zúženom mieste naopak stúpa, lebo sa prúd zrýchľuje. <strong>Číslo bez presne určeného miesta merania preto nemá diagnostický význam.</strong></p>
<p>Samostatná diagnostická schopnosť vektorových ukazovateľov je zatiaľ skromná. V štúdii so 113&nbsp;pacientmi dosiahlo priemerné šmykové napätie v brachiálnej artérii plochu pod krivkou 0,719, teda podobne ako priemer tepny (0,721) a index rezistencie (0,728). Spojenie všetkých troch parametrov ju zvýšilo na 0,806 [4]. V menšej práci s 37&nbsp;pacientmi sa skupiny líšili tuhosťou steny a vektorovými parametrami, hoci priemer cievy bol podobný [5].</p>
<h2>Čo znamená hranica 367&nbsp;ml/min</h2>
<p>Prahovú hodnotu autori vybrali pomocou najvyššieho Youdenovho indexu, teda tak, aby v ich vlastnom súbore súčet senzitivity a špecificity vyšiel čo najlepšie. Takýto postup výsledok takmer vždy prikrášli. V novej skupine pacientov treba počítať s horšou presnosťou.</p>
<p>Aj keby sa presnosť potvrdila, význam výsledku závisí od toho, koho vyšetrujeme. Zo senzitivity 88&nbsp;% a špecificity 89&nbsp;% sme vypočítali:</p>
<div class="table-responsive" role="region" aria-label="Prediktívne hodnoty pri rôznom výskyte stenózy" tabindex="0"><table>
<caption>Prediktívne hodnoty pri rôznom výskyte stenózy (vlastný výpočet)</caption>
<thead><tr><th scope="col">Výskyt stenózy vo vyšetrovanej skupine</th><th scope="col">Pravdepodobnosť stenózy pri prietoku pod hranicou</th><th scope="col">Pravdepodobnosť stenózy pri prietoku nad hranicou</th></tr></thead>
<tbody>
<tr><th scope="row">10&nbsp;%</th><td>47&nbsp;%</td><td>1&nbsp;%</td></tr>
<tr><th scope="row">20&nbsp;%</th><td>67&nbsp;%</td><td>3&nbsp;%</td></tr>
<tr><th scope="row">50&nbsp;%</th><td>89&nbsp;%</td><td>12&nbsp;%</td></tr>
</tbody></table></div>
<p>Pri plošnom vyšetrovaní pacientov bez ťažkostí by teda bola pozitívna hodnota falošná približne v každom druhom prípade. Pri klinickom podozrení je užitočnosť podstatne väčšia.</p>
<p>Pre porovnanie: španielska randomizovaná štúdia so sledovaním prietoku použila ako kritérium intervencie prietok pod 500&nbsp;ml/min, pokles o 25&nbsp;% alebo významnú stenózu s hemodynamickým dôsledkom [6]. Hodnota 367&nbsp;ml/min je nižšia. Kto by na ňu čakal, mohol by časť klesajúcich prietokov zachytiť neskoro. Trend u jedného pacienta je preto cennejší než jednorazové porovnanie s univerzálnou hranicou.</p>
<h2>Ako merať prietok, aby sa dal porovnávať</h2>
<p>Najpoužiteľnejší výsledok štúdie sa týka jednoduchého merania. To má zmysel iba vtedy, ak sa opakuje rovnakým spôsobom. Pri bežnej duplexnej ultrasonografii sa oplatí dodržať niekoľko zásad:</p>
<ul>
<li>merať v priamom úseku brachiálnej artérie nad lakťom, kde je prúd usporiadaný, a zapísať presné miesto,</li>
<li>dopplerovský uhol držať najviac na 60 stupňoch a vzorkovací objem nastaviť na celú šírku tepny,</li>
<li>priemer tepny merať kolmo na stenu, lebo jeho chyba sa do výpočtu prietoku premieta druhou mocninou,</li>
<li>spriemerovať viac srdcových cyklov, pri fibrilácii predsiení ešte viac,</li>
<li>vyšetrovať mimo dialýzy alebo na jej začiatku a zaznamenať krvný tlak. Hypotenzia prietok zníži aj bez stenózy.</li>
</ul>
<p>Pri vysokom rozdvojení brachiálnej artérie treba merať obe vetvy, inak vyjde prietok falošne nízky. Kto na tieto podmienky nemyslí, môže považovať za zhoršenie fistuly to, čo je iba zmenou techniky.</p>
<h2>Nízky prietok nie je vždy stenóza žily</h2>
<p>Prietok v brachiálnej artérii je súhrnom všetkého, čo sa deje pred fistulou aj za ňou. Znižuje ho stenóza prívodnej tepny, kalcifikácia stien pri diabete, srdcové zlyhávanie s nízkym výdajom, hypovolémia, nedostatočné dozretie fistuly aj čiastočná trombóza. Naopak, stenóza v odtokovej žile s dobre vyvinutými vedľajšími vetvami nemusí prietok v tepne znížiť vôbec, a predsa zvyšuje venózny tlak a predlžuje krvácanie.</p>
<p>Ani dokonalé meranie prietoku preto nepovie, kde stenóza je. Odpovie len na otázku, či fistula vedie dosť krvi. Vektorové zobrazenie by mohlo doplniť lokálnu informáciu, práve v tomto smere sú však výsledky štúdií zatiaľ nejednotné.</p>
<h2>Miesto v diagnostickom postupe</h2>
<p>Prvým vyšetrením zostáva fistula pod rukou a fonendoskopom. Pohmat víru, posluch šelestu a skúška so zdvihnutím končatiny nestoja nič a v rukách vyškoleného lekára sú na stenózu dostatočne presné na to, aby boli súčasťou každého sledovania [7].</p>
<p>Druhým krokom je duplexná ultrasonografia. V retrospektívnom porovnaní s angiografiou, ktoré zahŕňalo 780 stenóz, zachytila maximálna systolická rýchlosť aspoň 500 cm/s stenózu 50&nbsp;% a viac so senzitivitou 89&nbsp;% a pozitívnou prediktívnou hodnotou 99&nbsp;%. Pomer rýchlostí bol naopak nespoľahlivý [8].</p>
<p>Vektorové zobrazenie by mohlo pomôcť tam, kde duplex zlyháva: v ostrom ohybe pri anastomóze, pri viacerých nadväzujúcich zúženiach alebo pri nesúlade medzi rýchlosťou a klinickým obrazom. V malej práci s angiografiou koreloval stupeň stenózy s koncentráciou vektorov, nie s maximálnou rýchlosťou [9]. Ide o deväť stenóz u piatich pacientov, teda o podnet na výskum.</p>
<h2>Nález stenózy ešte nie je indikáciou na výkon</h2>
<p>Presnejšie zobrazenie so sebou nesie riziko, že sa bude dilatovať viac fistúl bez prospechu pre pacienta. Aktualizácia KDOQI z roku 2019 nenašla dostatok dôkazov na odporúčanie rutinného prístrojového sledovania fistúl nad rámec klinického vyšetrenia a neodporúča preventívnu angioplastiku stenózy bez klinických indikátorov [10, 11].</p>
<p>Dôkazy pritom nie sú jednoznačné. Španielska štúdia s 207&nbsp;pacientmi zaznamenala pri pravidelnom meraní prietoku nižší výskyt trombóz (0,025 oproti 0,086 na pacienta a rok) a lepšiu sekundárnu priechodnosť (HR 0,49; 95&nbsp;% IS 0,26 až 0,93). Primárna priechodnosť sa nezmenila [6]. Cochranov prehľad našiel pri fistulách menej trombóz po preventívnej korekcii, autori však dôkazy nepovažovali za postačujúce na riadenie praxe a upozornili na nárast počtu výkonov [12].</p>
<p>Rozumný postup preto spája nález s klinickým obrazom: predĺženým krvácaním po dialýze, ťažkou kanyláciou, zmenou víru, vzostupom venózneho tlaku, poklesom prietoku alebo dialyzačnej dávky.</p>
<h2>Hypotetický príklad</h2>
<p>Pacientka s dvojročnou radiocefalickou fistulou má pri kontrole prietok 420&nbsp;ml/min. Je to nad hranicou zo štúdie, pred tromi mesiacmi však mala na rovnakom prístroji 780&nbsp;ml/min. Dialyzačná sestra zároveň upozorňuje na slabší vír a ťažšiu kanyláciu.</p>
<p>Jednorazová hodnota by podľa prahu 367&nbsp;ml/min pôsobila uspokojivo. Pokles takmer o polovicu spolu s klinickým nálezom je však dôvodom na podrobné duplexné vyšetrenie bez odkladu. Pacient s dlhodobo stabilným prietokom 350&nbsp;ml/min, bezproblémovou kanyláciou a dostatočnou dialyzačnou dávkou naopak výkon potrebovať nemusí. Príklad je vymyslený a ukazuje, prečo prahová hodnota nenahrádza sledovanie v čase.</p>
<h2>Čo by presvedčilo</h2>
<ol>
<li>Prospektívna štúdia s angiografiou ako referenčným vyšetrením a so zaslepeným hodnotením.</li>
<li>Vopred určená prahová hodnota overená na inom pracovisku a inom prístroji.</li>
<li>Presne definované miesta merania a údaje o opakovateľnosti medzi vyšetrujúcimi.</li>
<li>Priame porovnanie s duplexnou ultrasonografiou: koľko stenóz navyše metóda zachytí a koľko zbytočných angiografií ušetrí.</li>
<li>Výsledok dôležitý pre pacienta, teda trombóza, strata prístupu a počet intervencií.</li>
</ol>
<h2>Obmedzenia</h2>
<ul>
<li>Malý súbor a pravdepodobne jedno pracovisko, abstrakt počet pracovísk neuvádza.</li>
<li>Prahová hodnota sa odvodila aj hodnotila v tej istej skupine.</li>
<li>Referenčná metóda, zaslepenie a poloha stenóz nie sú z abstraktu známe.</li>
<li>Vektorové ukazovatele závisia od prístroja a výpočtového postupu výrobcu, hodnoty z rôznych systémov nemožno zamieňať.</li>
<li>Autori navrhujú meranie prietoku pomocou V-Flow ako klinický referenčný štandard. Na taký záver údaje nestačia.</li>
</ul>
<h2>Záver pre prax</h2>
<p>V-Flow rozširuje pohľad na prúdenie vo fistule a pomáha pochopiť, prečo stenózy vznikajú na typických miestach. Na rozhodovanie o výkone však zatiaľ stačí dôkladné klinické vyšetrenie, duplexná ultrasonografia a opakované meranie prietoku v brachiálnej artérii rovnakým spôsobom. Hodnotu 367&nbsp;ml/min treba brať ako výsledok jedného súboru, nie ako hranicu na odoslanie na angiografiu.</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><em>Chen Yingshan, Ma Fengyan, Ma Haonan, Lin Liujing, Yu Zhiyuan, Wang Jinhong. Dynamic Vector Flow Ultrasound Imaging in the Detection of Arteriovenous Fistula Stenosis for Dialysis Access. Journal of ultrasound in medicine. 2026, publikované elektronicky pred zaradením do čísla. <a href="https://doi.org/10.1002/jum.70593" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1002/jum.70593</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/43213276/" target="_blank" rel="noopener noreferrer">PubMed 43213276</a>.</em></li>
<li><em>Bogdan Ene-Iordache, Cristina Semperboni, Gabriele Dubini, Andrea Remuzzi. Disturbed flow in a patient-specific arteriovenous fistula for hemodialysis: Multidirectional and reciprocating near-wall flow patterns. Journal of biomechanics. 2015;48(10):2195-200. <a href="https://doi.org/10.1016/j.jbiomech.2015.04.013" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.jbiomech.2015.04.013</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/25920898/" target="_blank" rel="noopener noreferrer">PubMed 25920898</a>.</em></li>
<li><em>Jiaxiang Ding, Yigang Du, Rui Zhao, Qinghua Yang, Lei Zhu, Yisha Tong, Chaoyang Wen, Mei Wang. Detection of Abnormal Wall Shear Stress and Oscillatory Shear Index via Ultrasound Vector Flow Imaging as Possible Indicators for Arteriovenous Fistula Stenosis in Hemodialysis. Ultrasound in medicine &amp; biology. 2023;49(8):1830-1836. <a href="https://doi.org/10.1016/j.ultrasmedbio.2023.04.007" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.ultrasmedbio.2023.04.007</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/37270353/" target="_blank" rel="noopener noreferrer">PubMed 37270353</a>.</em></li>
<li><em>Shunli Peng, Chengyin Yang, Shurong Yin, Jie Hu, Xuemei He. Brachial artery wall shear stress as measured by ultrasound vector flow imaging for evaluating arteriovenous fistula stenosis in patients on hemodialysis. Quantitative imaging in medicine and surgery. 2026;16(6):471. <a href="https://doi.org/10.21037/qims-2025-1-2836" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.21037/qims-2025-1-2836</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/42273137/" target="_blank" rel="noopener noreferrer">PubMed 42273137</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13247888/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Nanjie Chen, Baochun Guo, Zhen Wang, Shaoting Huang. Elastography and Vector Flow Imaging Detect Arteriovenous Fistula Stenosis Independent of Luminal Diameter. Journal of vascular and interventional radiology. 2026;38(1):109163. <a href="https://doi.org/10.1016/j.jvir.2026.109163" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.jvir.2026.109163</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/42946122/" target="_blank" rel="noopener noreferrer">PubMed 42946122</a>.</em></li>
<li><em>Inés Aragoncillo, Soraya Abad, Silvia Caldés, Yésika Amézquita, Almudena Vega, Antonio Cirugeda, Cristina Moratilla, José Ibeas, Ramón Roca-Tey, Cristina Fernández, Nicolás Macías, Borja Quiroga, Ana Blanco, Maite Villaverde, Caridad Ruiz, Belén Martín, Asunción M Ruiz, Jara Ampuero, Fernando de Alvaro, Juan M López-Gómez. Adding access blood flow surveillance reduces thrombosis and improves arteriovenous fistula patency: a randomized controlled trial. The journal of vascular access. 2017;18(4):352-358. <a href="https://doi.org/10.5301/jva.5000700" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.5301/jva.5000700</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/28430315/" target="_blank" rel="noopener noreferrer">PubMed 28430315</a>.</em></li>
<li><em>Luis Coentrão, Luc Turmel-Rodrigues. Monitoring dialysis arteriovenous fistulae: it's in our hands. The journal of vascular access. 2013;14(3):209-15. <a href="https://doi.org/10.5301/jva.5000141" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.5301/jva.5000141</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/23599144/" target="_blank" rel="noopener noreferrer">PubMed 23599144</a>.</em></li>
<li><em>Kellie Wo, Byron J Morrison, Russell N Harada. Developing Duplex Ultrasound Criteria for Diagnosis of Arteriovenous Fistula Stenosis. Annals of vascular surgery. 2017;38:99-104. <a href="https://doi.org/10.1016/j.avsg.2016.04.013" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.avsg.2016.04.013</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/27521824/" target="_blank" rel="noopener noreferrer">PubMed 27521824</a>.</em></li>
<li><em>Tin-Quoc Nguyen, Marie Sand Traberg, Jacob Bjerring Olesen, Søren Thorup Heerwagen, Andreas Hjelm Brandt, Thor Bechsgaard, Brian Lindegaard Pedersen, Ramin Moshavegh, Lars Lönn, Jørgen Arendt Jensen, Michael Bachmann Nielsen, Kristoffer Lindskov Hansen. Flow Complexity Estimation in Dysfunctional Arteriovenous Dialysis Fistulas using Vector Flow Imaging. Ultrasound in medicine &amp; biology. 2020;46(9):2493-2504. <a href="https://doi.org/10.1016/j.ultrasmedbio.2020.05.021" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.ultrasmedbio.2020.05.021</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/32595057/" target="_blank" rel="noopener noreferrer">PubMed 32595057</a>.</em></li>
<li><em>Charmaine E Lok, Thomas S Huber, Timmy Lee, Surendra Shenoy, Alexander S Yevzlin, Kenneth Abreo, Michael Allon, Arif Asif, Brad C Astor, Marc H Glickman, Janet Graham, Louise M Moist, Dheeraj K Rajan, Cynthia Roberts, Tushar J Vachharajani, Rudolph P Valentini, National Kidney Foundation. KDOQI Clinical Practice Guideline for Vascular Access: 2019 Update. American journal of kidney diseases. 2020;75(4 Suppl 2):S1-S164. <a href="https://doi.org/10.1053/j.ajkd.2019.12.001" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1053/j.ajkd.2019.12.001</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/32778223/" target="_blank" rel="noopener noreferrer">PubMed 32778223</a>.</em></li>
<li><em>Hyung Seok Lee, Sung Gyun Kim. A Korean perspective on the 2019 Kidney Disease Outcomes Quality Initiative guidelines for vascular access: what has changed and what should be changed in practice?. Kidney research and clinical practice. 2021;40(1):29-39. <a href="https://doi.org/10.23876/j.krcp.20.144" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.23876/j.krcp.20.144</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/33653020/" target="_blank" rel="noopener noreferrer">PubMed 33653020</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8041626/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Pietro Ravani, Robert R Quinn, Matthew J Oliver, Divya J Karsanji, Matthew T James, Jennifer M MacRae, Suetonia C Palmer, Giovanni F M Strippoli. Pre-emptive correction for haemodialysis arteriovenous access stenosis. The Cochrane database of systematic reviews. 2016;2016(1):CD010709. <a href="https://doi.org/10.1002/14651858.CD010709.pub2" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1002/14651858.CD010709.pub2</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/26741512/" target="_blank" rel="noopener noreferrer">PubMed 26741512</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC6486172/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
</ol>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=b-flow-stenoza-fistuly-pred-angioplastikou">Zobrazenie stenózy fistuly metódou B-Flow pred angioplastikou</a></li>
<li><a href="article.php?slug=ultrazvuk-fistuly-prvy-den">Čo predpovie ultrazvuk fistuly prvý deň po operácii</a></li>
<li><a href="article.php?slug=kriteria-dozrievania-avf-ultrazvuk-uab-kdoqi">Ultrazvukové kritériá dozrievania AV fistuly: UAB alebo KDOQI</a></li>
<li><a href="article.php?slug=chlopnovy-uzaver-arteriovenoznej-fistuly-angioplastika">Uzáver arteriovenóznej fistuly spôsobený žilovou chlopňou: výsledky angioplastiky</a></li>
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
    'log_prefix' => 'add_vektorove-zobrazenie-prietoku-v-flow-stenoza-fistuly_article',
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
