<?php

// Odborný článok: konsenzus ADA a EASD 2026, rozšírené 2026-12-29 podľa plného znenia
// (Diabetologia, CC BY, PMC13830398). Prvá verzia z 2026-10-02 vychádzala iba z abstraktu.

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
    'title'        => 'Konsenzus ADA a EASD 2026: diabetes 2. typu prestáva byť ochorením glykémie',
    'slug'         => 'konsenzus-ada-easd-2026-diabetes-2-typu-nefrologia',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Inhibítor SGLT2 ako základ ochrany obličiek bez ohľadu na albuminúriu, semaglutid a finerenón ako ďalšie vrstvy. Podrobný rozbor konsenzu ADA a EASD 2026 vrátane miest, kde autori sami priznávajú medzery v dôkazoch.',
    'content'      => <<<'HTML'
<p>Americká diabetologická asociácia (ADA) a Európska asociácia pre štúdium diabetu (EASD) predstavili 2. októbra 2026 na kongrese v Miláne nový spoločný konsenzus o liečbe diabetu 2. typu u netehotných dospelých. Súčasne vyšiel v časopisoch Diabetes Care a Diabetologia [1, 2]. Pre nefrológa je hlavná správa jednoduchá: pri chronickej chorobe obličiek (CKD) má byť inhibítor SGLT2 základom liečby bez ohľadu na albuminúriu, pridať sa má agonista receptora GLP-1 s preukázaným prínosom a pri albuminúrii nesteroidový antagonista mineralokortikoidových receptorov.</p>
<p>Prvá verzia tohto článku vychádzala iba z abstraktu. Táto rozšírená verzia z 29. decembra 2026 sa opiera o plné znenie dokumentu, ktoré je v časopise Diabetologia voľne dostupné [2]. Pridáva presné odporúčania pre CKD, absolútne čísla z kľúčových štúdií aj miesta, kde autori otvorene píšu, čo zatiaľ nevedia.</p>
<figure>
<a href="img/konsenzus-ada-easd-2026-diabetes.webp" rel="noopener noreferrer" target="_blank"><img src="img/konsenzus-ada-easd-2026-diabetes.webp" alt="Úzky lúč svetla dopadá na kryštálik cukru a rozširuje sa do pásu, ktorý z tmy odhaľuje priesvitné srdce, dve obličky a pečeň." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna, nie klinický záznam. Svetlo, ktoré roky smerovalo na jediný ukazovateľ, sa rozširuje na orgány rozhodujúce o prognóze pacienta.</figcaption>
</figure>
<h2>Čo sa zmenilo oproti roku 2022</h2>
<p>Konsenzus vychádza od roku 2006 a predchádzajúca verzia je z roku 2022. Tá sa venovala najmä hyperglykémii. Aktualizácia sa zameriava na celkovú starostlivosť o človeka s diabetom 2. typu a s rizikom viacerých pridružených dlhodobých ochorení [2]. V šestnásťčlennom paneli sú aj odborníci zameraní na obličky, Sylvia E. Rosas a Peter Rossing.</p>
<p>Prakticky sa menia tri veci:</p>
<ul>
<li><strong>Načasovanie.</strong> Inhibítor SGLT2, liečba založená na GLP-1 alebo oboje majú väčšine pacientov prospieť skoro, potenciálne už od diagnózy.</li>
<li><strong>Dôvod.</strong> Liek sa vyberá podľa srdca, obličiek, hmotnosti a pečene, nie iba podľa glykovaného hemoglobínu (HbA1c).</li>
<li><strong>Úloha metformínu.</strong> Prestáva byť povinným prvým krokom. Prínos inhibítorov SGLT2 a agonistov GLP-1 pre srdce a obličky sa nelíšil podľa toho, či pacient metformín užíval.</li>
</ul>
<p>Pri metformíne sú autori opatrní. Údaje pochádzajú z analýz podskupín, ktoré randomizácia nechráni, a preto ich za definitívne nepovažujú [2]. Metformín naďalej účinne a lacno znižuje glykémiu. Nesmie však byť dôvodom, prečo pacient s CKD čaká na liek chrániaci obličky.</p>
<h2>Odporúčania pre CKD doslova a v súvislostiach</h2>
<p>Dokument definuje CKD odhadovanou glomerulovou filtráciou (eGFR) pod 60 ml/min/1,73 m² alebo albuminúriou, pričom nález treba potvrdiť opakovaným vyšetrením [3]. Pre týchto pacientov formuluje nasledujúce odporúčania [2]:</p>
<div class="table-responsive" role="region" aria-label="Odporúčania konsenzu ADA a EASD 2026 pre chronickú chorobu obličiek" tabindex="0">
<table>
<thead><tr><th scope="col">Liečba</th><th scope="col">Komu</th><th scope="col">Čo konsenzus hovorí</th></tr></thead>
<tbody>
<tr><th scope="row">Inhibítor SGLT2</th><td>CKD bez ohľadu na albuminúriu</td><td>Má sa začať na zlepšenie obličkových výsledkov a srdcového zlyhávania a na zníženie veľkých kardiovaskulárnych príhod. Pokračovať sa má, kým nie je indikovaná náhrada funkcie obličiek</td></tr>
<tr><th scope="row">Liečba založená na GLP-1 s preukázaným prínosom</th><td>CKD</td><td>Má sa začať s rovnakým cieľom. Na zníženie rizika progresie CKD je indikovaný semaglutid</td></tr>
<tr><th scope="row">Nesteroidový antagonista mineralokortikoidových receptorov</th><td>CKD a pomer albumínu ku kreatinínu v moči nad 3 mg/mmol (30 mg/g)</td><td>Má sa použiť na zlepšenie obličkových výsledkov a srdcového zlyhávania, pri eGFR nad 25 ml/min/1,73 m²</td></tr>
<tr><th scope="row">Skorá kombinácia</th><td>Súčasne kardiovaskulárne ochorenie, CKD a srdcové zlyhávanie</td><td>Má sa zvážiť</td></tr>
</tbody>
</table>
</div>
<p><small>Voľný preklad odporúčaní z plného znenia konsenzu [2]. Do liečby založenej na GLP-1 patria agonisty receptora GLP-1 a duálny agonista tirzepatid.</small></p>
<p>Rozdiel medzi „má sa začať“ a „má sa zvážiť“ je zámerný. Jednotlivé lieky majú za sebou veľké randomizované štúdie s klinickými výsledkami. Kombinácia ako celok ich nemá.</p>
<h2>Inhibítor SGLT2: základ aj bez albuminúrie</h2>
<p>Odporúčanie bez albuminurickej podmienky má dnes pevnú oporu. Metaanalýza konzorcia SMART-C z desiatich štúdií so 70 361 účastníkmi zistila 25,4 príhody progresie CKD na 1 000 pacientorokov pri inhibítore SGLT2 a 40,3 pri placebe (HR 0,62; 95 % IS 0,57 až 0,68). Pri albuminúrii do 30 mg/g bol HR 0,58 (0,44 až 0,76) a pri eGFR pod 30 ml/min/1,73 m² HR 0,71 (0,60 až 0,83) [4].</p>
<p>Z toho vyplývajú dve praktické veci. Nízka albuminúria nie je dôvodom liek nenasadiť. A slabý účinok na glykémiu pri nízkej eGFR nie je dôvodom liek vysadiť, pretože pri CKD sa nepodáva pre cukor.</p>
<h3>Úvodný pokles eGFR</h3>
<p>Po začatí liečby eGFR zvyčajne mierne klesne. Pokles je hemodynamický a po vysadení lieku sa spravidla upraví. Čím skôr sa budú tieto lieky predpisovať, tým častejšie ho uvidí všeobecný lekár a diabetológ. Bez vysvetlenia vopred hrozí, že skončí práve liečba, ktorá mala obličky chrániť. Rozsiahlejší pokles, hypotenziu alebo známky objemovej deplécie však treba vyšetriť, nie pripísať lieku automaticky.</p>
<h3>Ketoacidóza</h3>
<p>Výskyt diabetickej ketoacidózy v kardiovaskulárnych štúdiách bol nízky, 0,1 až 0,6 % oproti menej ako 0,1 až 0,3 % pri placebe. Môže však prebehnúť aj pri takmer normálnej glykémii. Konsenzus odporúča pacienta poučiť a liek dočasne prerušiť pri dlhšom hladovaní alebo výraznom obmedzení sacharidov, pred operáciou, pri akútnom ochorení, infekcii a pri vynechaní alebo znížení inzulínu [2].</p>
<h2>Semaglutid a agonisty GLP-1: druhá vrstva</h2>
<p>Rozhodujúca pre obličky bola štúdia FLOW. Medzi 3 533 pacientmi s diabetom 2. typu a CKD nastala hlavná obličková alebo kardiovaskulárna príhoda u 331 z 1 767 liečených semaglutidom a u 410 z 1 766 pacientov s placebom, teda u 18,7 % oproti 23,2 %. Pomer hazardov bol 0,76 (95 % IS 0,66 až 0,88) pri mediáne sledovania 3,4 roka. Kardiovaskulárnych úmrtí bolo menej o 29 % a všetkých úmrtí o 20 % [5].</p>
<p>Metaanalýza 11 štúdií s 85 373 účastníkmi ukazuje, že u pacientov s diabetom 2. typu nejde o ojedinelý výsledok. Agonisty GLP-1 znížili zložený obličkový ukazovateľ o 18 % (HR 0,82; 0,73 až 0,93) a samotné zlyhanie obličiek o 16 % (HR 0,84; 0,72 až 0,99). Pre nežiaduce účinky však pacienti liečbu ukončovali častejšie (RR 1,51; 1,18 až 1,94) [6].</p>
<h3>Nie každý liek z tejto skupiny má rovnaký dôkaz</h3>
<p>Konsenzus výslovne žiada prihliadať na rozdiely vnútri triedy. Na spomalenie progresie CKD je indikovaný subkutánny semaglutid. Pri perorálnom semaglutide sa v štúdii SOUL spomalil pokles eGFR, no zníženie závažných obličkových príhod sa nepreukázalo. Tirzepatid sa v štúdii SURPASS-CVOT spájal s menším počtom veľkých obličkových príhod než dulaglutid, rozdiel však tvorila najmä nová výrazná albuminúria a analýza bola exploračná [2]. Pri zámene jedného prípravku za druhý preto treba myslieť aj na to, čo sa s ním skutočne dokázalo.</p>
<h2>Finerenón: tretia vrstva pri albuminúrii</h2>
<p>Spoločná analýza FIDELITY zahŕňala 13 026 pacientov s diabetom 2. typu a CKD. Obličkový zložený ukazovateľ nastal u 5,5 % pacientov s finerenónom a u 7,1 % s placebom (HR 0,77; 95 % IS 0,67 až 0,88), kardiovaskulárny u 12,7 % a 14,4 % (HR 0,86; 0,78 až 0,95). Trvalé ukončenie liečby pre hyperkaliémiu bolo zriedkavé, no častejšie pri finerenóne: 1,7 % oproti 0,6 % [7].</p>
<p>Účastníci museli mať pri skríningu draslík pod 4,8 mmol/l a užívať maximálnu znášanú dávku blokátora systému renín-angiotenzín [2]. Pacient z ambulancie s draslíkom 5,2 mmol/l do tejto skupiny nepatril a prínos z nej naňho nemožno preniesť bez rozmyslu.</p>
<h2>Kombinácia: kde sa odporúčanie dostáva pred dôkazy</h2>
<p>Najviac pozornosti vzbudila veta o skorej kombinácii inhibítora SGLT2 a liečby založenej na GLP-1. Konsenzus ju pripúšťa u pacientov s vysokým rizikom bez ohľadu na HbA1c, lebo prínosy „môžu“ byť aditívne. V záverečnom zozname otvorených otázok však autori píšu, že presvedčivé dôkazy o tom, či sa majú obe skupiny kombinovať rutinne a v akom poradí, stále chýbajú [2]. V poznámke k liečebnej schéme sa dodáva, že súčasné nasadenie oboch liekov údaje nenaznačujú, hoci prínos každého z nich doložený je [3].</p>
<p>Táto otvorenosť je namieste. Pozrime sa na čísla:</p>
<ul>
<li>Vo FLOW užívalo inhibítor SGLT2 na začiatku iba 550 z 3 533 účastníkov. V tejto podskupine mal hlavnú príhodu 41 z 277 pacientov so semaglutidom a 38 z 273 s placebom (HR 1,07; 0,69 až 1,67). Bez inhibítora SGLT2 bol HR 0,73 (0,63 až 0,85). Test interakcie významný nebol (p = 0,109) a autori upozorňujú na malú štatistickú silu [8].</li>
<li>Metaanalýza troch štúdií agonistov GLP-1 zistila zhodný účinok bez ohľadu na inhibítor SGLT2, no ten užívalo len 10,2 % zo 17 072 účastníkov [9].</li>
</ul>
<p>Údaje teda neukazujú, že by sa účinky rušili, ale veľkosť pridaného prínosu odhadujú nepresne. Rozumný záver znie: kombináciu pri vysokom riziku ponúknuť, lieky pridávať postupne a pacientovi nesľubovať súčet percent z dvoch rôznych štúdií.</p>
<p>Inak je na tom dvojica finerenón a empagliflozín. V štúdii CONFIDENCE sa obe liečby začali naraz a po 180 dňoch znížili albuminúriu o 29 % viac než samotný finerenón a o 32 % viac než samotný empagliflozín [10]. Albuminúria je však náhradný ukazovateľ. Vplyv súčasného začatia na zlyhanie obličiek štúdia nehodnotila. Viac o hraniciach týchto kombinácií píšeme <a href="article.php?slug=kombinacna-liecba-ckd-styri-piliere-hranice-dokazov">v článku o štyroch pilieroch</a>.</p>
<h2>Nízke riziko: relatívny účinok nestačí</h2>
<p>Odporúčanie začať „potenciálne už od diagnózy“ neznamená, že každý má rovnaký úžitok. Pri zachovanej funkcii obličiek, nízkej albuminúrii a bez kardiovaskulárneho ochorenia býva absolútny prínos počas niekoľkých rokov malý. Konsenzus preto žiada rozhodovať podľa východiskového absolútneho rizika a časového horizontu. Pri obmedzených zdrojoch má mať prednosť najrizikovejšia skupina [2].</p>
<p>Práve tu má nefrológ čo ponúknuť. Bez eGFR a albuminúrie sa riziko odhadnúť nedá. Pacient s eGFR 75 ml/min/1,73 m² a albuminúriou 40 mg/mmol vyzerá podľa kreatinínu zdravo, patrí však medzi tých, ktorí z liečby získajú najviac.</p>
<h2>Metformín, sulfonylurea a inzulín pri zníženej eGFR</h2>
<p>Posun k orgánovej ochrane nezrušil renálne pravidlá pre staršie lieky [2]:</p>
<ul>
<li><strong>Metformín</strong> sa nemá používať pri eGFR pod 30 ml/min/1,73 m² a pod 45 ml/min/1,73 m² treba zvážiť zníženie dávky. Pri dlhodobom užívaní sa odporúča kontrola vitamínu B12.</li>
<li><strong>Glibenklamid</strong> sa pri CKD spravidla neodporúča. Deriváty sulfonylurey sú prvým kandidátom na vysadenie u krehkého pacienta.</li>
<li><strong>Inzulín</strong> treba s poklesom eGFR znižovať. Riziko hypoglykémie aj trvanie účinku s poruchou funkcie obličiek rastú.</li>
<li><strong>Inhibítory DPP-4</strong> možno použiť aj pri nízkej eGFR, sitagliptín, saxagliptín a alogliptín s úpravou dávky. Saxagliptín sa spájal s častejšou hospitalizáciou pre srdcové zlyhávanie.</li>
</ul>
<p>Keď sa k zavedenému inzulínu pridáva agonista GLP-1 alebo inhibítor SGLT2, konsenzus odporúča dávku inzulínu znížiť a glykémiu merať častejšie, najmä ak je HbA1c blízko cieľa. Pri diabete s CKD je to častá chyba: nový liek sa pridá, starý režim zostane a pacient skončí s hypoglykémiou. Podrobnosti sú v článku <a href="article.php?slug=hypoglykemia-diabetes-2-typu-pokrocila-ckd">o hypoglykémii pri pokročilej CKD</a>.</p>
<h2>Ciele: glykémia, tlak a lipidy</h2>
<p>Pre väčšinu dospelých s dostatočným očakávaným prežívaním zostáva primeraný HbA1c približne 48 až 53 mmol/mol (6,5 až 7 %), pri krehkosti a pokročilých komplikáciách voľnejší [2]. Pri pokročilej CKD a dialýze treba navyše pamätať, že HbA1c skresľuje anémia, transfúzie aj liečba erytropoetínom.</p>
<p>Všeobecný cieľ krvného tlaku je pod 130/80 mm Hg. Pri vysokom kardiovaskulárnom alebo obličkovom riziku má byť podporovaný systolický tlak pod 120 mm Hg [2]. Podporuje to napríklad štúdia BPROAD s 12 821 pacientmi s diabetom 2. typu, v ktorej prísnejší cieľ znížil výskyt veľkých kardiovaskulárnych príhod z 2,09 na 1,65 na 100 osoborokov (HR 0,79; 0,69 až 0,90). Symptomatická hypotenzia a hyperkaliémia však boli častejšie [11]. U pacienta s CKD, blokátorom renín-angiotenzínového systému a finerenónom to nie je zanedbateľná poznámka.</p>
<h2>Remisia a životný štýl z pohľadu obličiek</h2>
<p>Dokument stavia životný štýl na základ liečby. Zdôrazňuje stredomorskú stravu, úbytok hmotnosti a pohyb počas celých 24 hodín vrátane spánku. Pri veľkom úbytku hmotnosti po operácii alebo pri liečbe založenej na GLP-1 pripomína dostatok bielkovín a silové cvičenie, aby pacient nestrácal svaly [2]. Pri CKD treba príjem bielkovín stanoviť individuálne a nezvyšovať ho automaticky.</p>
<p>Zaujímavý je údaj zo štúdie Look AHEAD. Účastníci, ktorí aspoň raz dosiahli remisiu diabetu, mali o 33 % nižší výskyt CKD s vysokým rizikom (HR 0,67; 0,52 až 0,87) [12]. Je to asociácia, nie dôkaz, že remisia obličky ochránila. Remisiu ľahšie dosiahne človek s kratším a miernejším diabetom.</p>
<p>Intenzívny diétny režim mení aj hemodynamiku. Pri prudkom chudnutí treba sledovať tlak, kreatinín a draslík a včas znížiť diuretiká, antihypertenzíva či inzulín. Ketogénna diéta spolu s inhibítorom SGLT2 zvyšuje riziko ketoacidózy, na čo konsenzus výslovne upozorňuje.</p>
<h2>Čo dokument necháva nefrológovi</h2>
<h3>Dialýza</h3>
<p>Inhibítor SGLT2 má podľa konsenzu pokračovať, kým nie je indikovaná náhrada funkcie obličiek. O agonistoch GLP-1 po začatí dialýzy osobitné odporúčanie nemá. Údaje sú zatiaľ slabé. V dodatočnej analýze štyroch štúdií pokračovalo v semaglutide po začatí dialýzy 71 ľudí a závažné nežiaduce udalosti malo 45 % z nich oproti 57 % s placebom [13]. Kohorta 2 492 hemodialyzovaných s predpisom agonistu GLP-1 a rovnako početnej priradenej skupiny zistila nižšiu úmrtnosť (pomer mier 0,83; 0,73 až 0,95), no výber pacientov mohol výsledok ovplyvniť [14]. Pokračovanie po začatí dialýzy sa teda javí ako prijateľné, prínos dokázaný nie je.</p>
<h3>Transplantácia</h3>
<p>Dokument spomína jedinú retrospektívnu prácu, v ktorej sa agonisty GLP-1 u príjemcov obličky s diabetom spájali s lepším prežívaním štepu aj pacienta [2]. Na odporúčanie to nestačí. Rozhodovanie zostáva individuálne, s ohľadom na infekcie, objemový stav a vstrebávanie imunosupresív pri vracaní.</p>
<h3>Plán pre dni choroby</h3>
<p>Autori píšu, že pacient má vedieť lieky počas ochorenia primerane upraviť. Pri kombinácii inhibítora SGLT2, agonistu GLP-1, diuretika, blokátora systému renín-angiotenzín a finerenónu je to nevyhnutné. Plán má byť písomný a má obsahovať tri veci: čo pri vracaní, hnačke alebo horúčke prerušiť, kedy sa ozvať a kedy sa k liečbe vrátiť. Tretí bod sa zabúda najčastejšie a z dočasného prerušenia sa stane trvalé.</p>
<h2>Ako to môže vyzerať v ambulancii</h2>
<p>Hypotetická pacientka má 61 rokov, diabetes 2. typu, BMI 33 kg/m², eGFR 48 ml/min/1,73 m² a pomer albumínu ku kreatinínu 35 mg/mmol. Užíva metformín, gliklazid a sartán, HbA1c má 57 mmol/mol, draslík 4,6 mmol/l.</p>
<ol>
<li><strong>Najprv inhibítor SGLT2.</strong> Dôvodom je CKD, nie HbA1c. Súčasne sa skontroluje objemový stav, dávka diuretika a vysvetlí sa očakávaný pokles eGFR.</li>
<li><strong>Prehodnotiť gliklazid.</strong> Pri pridávaní ďalšej liečby prináša hlavne riziko hypoglykémie.</li>
<li><strong>Potom semaglutid.</strong> Má dôvod obličkový aj hmotnostný. Dávka sa zvyšuje pomaly, pri vracaní sa kontroluje kreatinín.</li>
<li><strong>Pri pretrvávajúcej albuminúrii finerenón.</strong> Vyžaduje kontrolu draslíka pred začatím, po začatí aj po zmene dávky.</li>
<li><strong>Dohodnúť zodpovednosť.</strong> V správe má byť napísané, kto liek predpíše, kto skontroluje laboratórium a kedy.</li>
</ol>
<p>Poradie je naším praktickým návrhom. Konsenzus optimálnu postupnosť neurčuje, uvádza ju medzi nezodpovedanými otázkami. Dostupnosť a úhradu treba overiť podľa platných podmienok, pretože odborné odporúčanie nie je indikačné obmedzenie poisťovne.</p>
<h2>Ako dokument čítať kriticky</h2>
<ul>
<li><strong>Je to konsenzus odborníkov.</strong> Vychádza zo systematického vyhľadávania prác od mája 2022 do decembra 2025 a hodnotenie dôkazov sa opieralo o metodiku GRADE. Autori však uvádzajú, že odporúčania odrážajú aj hodnoty a preferencie panelu, a k jednotlivým bodom nepripájajú triedu odporúčania ani úroveň dôkazu tak, ako to robia napríklad kardiologické usmernenia.</li>
<li><strong>Konflikty záujmov sú rozsiahle.</strong> Viacerí členovia panelu deklarujú spoluprácu s výrobcami inkretínovej liečby a inhibítorov SGLT2. Závery to samo osebe nespochybňuje, no pri odporúčaniach, ktoré idú nad rámec randomizovaných dôkazov, to treba vedieť.</li>
<li><strong>Medzery autori priznávajú.</strong> Patrí k nim cieľová glykémia pod 53 mmol/mol, ciele pre kontinuálne monitorovanie, liečba ľudí, ktorí nemajú chudnúť, aj otázka, kedy v starobe liečbu zmierniť.</li>
</ul>
<p>Kontinuálne monitorovanie glukózy konsenzus odporúča zvážiť najmä pri liečbe inzulínom. Neskoršie štandardy ADA na rok 2027 idú ďalej a rozoberáme ich <a href="article.php?slug=standardy-ada-2027-diabetes-ckd-krvny-tlak-nefrologia">v samostatnom článku</a>.</p>
<h2>Záver</h2>
<p>Konsenzus nepriniesol nový liek. Zmenil otázku, ktorou sa liečba začína: nie „o koľko treba znížiť HbA1c“, ale „ktorý orgán treba chrániť a aké je jeho riziko“. Pri CKD je odpoveď podložená pre inhibítor SGLT2, semaglutid aj finerenón jednotlivo. Pri ich skorej kombinácii je zatiaľ rozumná, no nie dokázaná.</p>
<p>Autori dokument uzatvárajú tvrdením, že zásadne zlepšiť výsledky pacientov možno už s dnešnými prostriedkami, ak sa budú používať dôsledne a spravodlivo. Pre nás to znamená vyšetriť albuminúriu, liek skutočne predpísať a nenechať pacienta čakať na to, kto z lekárov začne.</p>
<h2>Súvisiace články</h2>
<ul>
<li><a href="article.php?slug=styri-piliere-diabetes-ckd-g4-g5">Štyri piliere liečby pri diabete a CKD G4 až G5</a></li>
<li><a href="article.php?slug=prehadzovanie-glp1-agonistov-prakticky-postup-ckd">Prechod medzi agonistami GLP-1 pri CKD</a></li>
<li><a href="article.php?slug=kontinualne-monitorovanie-glukozy-diabetes-2-typu-bez-inzulinu">Kontinuálne monitorovanie glukózy bez inzulínu</a></li>
<li><a href="article.php?slug=masld-diagnostika-fibroza-nefrologicka-prax">Diagnostika fibrózy pri MASLD v nefrologickej praxi</a></li>
</ul>
<h2>Zdroje</h2>
<ol>
<li><small><em>Melanie J Davies, Vanita R Aroda, Mandeep Bajaj, Nuha A ElSayed, Francesco Giorgino, Jennifer Green, Rita R Kalyani, Nisa M Maruthur, Chantal Mathieu, Sylvia E Rosas, Peter Rossing, Tommy Slater, Tsvetalina Tankova, Pinar Topsever, Apostolos Tsapas, John B Buse. Management of Type 2 Diabetes, 2026. A Consensus Report by the American Diabetes Association (ADA) and the European Association for the Study of Diabetes (EASD). Diabetes care. 2026, 49(12), 2166-2210. <a href="https://doi.org/10.2337/dci26-0141" target="_blank" rel="noopener noreferrer">DOI 10.2337/dci26-0141</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42825450/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Melanie J Davies, Vanita R Aroda, Mandeep Bajaj, Nuha A ElSayed, Francesco Giorgino, Jennifer Green, Rita R Kalyani, Nisa M Maruthur, Chantal Mathieu, Sylvia E Rosas, Peter Rossing, Tommy Slater, Tsvetalina Tankova, Pinar Topsever, Apostolos Tsapas, John B Buse. Management of type 2 diabetes, 2026. A consensus report by the American Diabetes Association (ADA) and the European Association for the Study of Diabetes (EASD). Diabetologia. 2027, 70(1), 60-116. <a href="https://doi.org/10.1007/s00125-026-06855-7" target="_blank" rel="noopener noreferrer">DOI 10.1007/s00125-026-06855-7</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42825923/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13830398/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Medscape. Management of Type 2 Diabetes: ADA/EASD Guidelines. Zhrnutie odporúčaní s legendami k obrázkom konsenzu, 8. 10. 2026. Sekundárny zdroj. <a href="https://reference.medscape.com/cc2/p10/management-type-2-diabetes-ada-easd-guidelines-2026a100112t" target="_blank" rel="noopener noreferrer">Medscape</a></em></small></li>
<li><small><em>Brendon L Neuen, Robert A Fletcher, Stefan D Anker, Deepak L Bhatt, Javed Butler, David Z I Cherney, Kieran F Docherty, Silvio E Inzucchi, Meg J Jardine, Kenneth W Mahaffey, Finnian R McCausland, Darren K McGuire, John J V McMurray, Bruce Neal, Milton Packer, Siddharth M Patel, Vlado Perkovic, Marc S Sabatine, Rebecca J Sardell, Scott D Solomon, Muthiah Vaduganathan, Christoph Wanner, David C Wheeler, Faiez Zannad, Richard Haynes, Natalie Staplin, William G Herrington, Hiddo J L Heerspink, SGLT2 Inhibitor Meta-Analysis Cardio-Renal Trialists’ Consortium (SMART-C). SGLT2 Inhibitors and Kidney Outcomes by Glomerular Filtration Rate and Albuminuria: A Meta-Analysis. JAMA. 2026, 335(3), 233-244. <a href="https://doi.org/10.1001/jama.2025.20834" target="_blank" rel="noopener noreferrer">DOI 10.1001/jama.2025.20834</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41203232/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12595549/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Vlado Perkovic, Katherine R Tuttle, Peter Rossing, Kenneth W Mahaffey, Johannes F E Mann, George Bakris, Florian M M Baeres, Thomas Idorn, Heidrun Bosch-Traberg, Nanna Leonora Lausvig, Richard Pratley, FLOW Trial Committees and Investigators. Effects of Semaglutide on Chronic Kidney Disease in Patients with Type 2 Diabetes. The New England journal of medicine. 2024, 391(2), 109-121. <a href="https://doi.org/10.1056/NEJMoa2403347" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2403347</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38785209/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Sunil V Badve, Anika Bilal, Matthew M Y Lee, Naveed Sattar, Hertzel C Gerstein, Christian T Ruff, John J V McMurray, Peter Rossing, George Bakris, Kenneth W Mahaffey, Johannes F E Mann, Helen M Colhoun, Katherine R Tuttle, Richard E Pratley, Vlado Perkovic. Effects of GLP-1 receptor agonists on kidney and cardiovascular disease outcomes: a meta-analysis of randomised controlled trials. The lancet. Diabetes &amp; endocrinology. 2025, 13(1), 15-28. <a href="https://doi.org/10.1016/S2213-8587(24)00271-7" target="_blank" rel="noopener noreferrer">DOI 10.1016/S2213-8587(24)00271-7</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39608381/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Rajiv Agarwal, Gerasimos Filippatos, Bertram Pitt, Stefan D Anker, Peter Rossing, Amer Joseph, Peter Kolkhof, Christina Nowack, Martin Gebel, Luis M Ruilope, George L Bakris, FIDELIO-DKD and FIGARO-DKD investigators. Cardiovascular and kidney outcomes with finerenone in patients with type 2 diabetes and chronic kidney disease: the FIDELITY pooled analysis. European heart journal. 2022, 43(6), 474-484. <a href="https://doi.org/10.1093/eurheartj/ehab777" target="_blank" rel="noopener noreferrer">DOI 10.1093/eurheartj/ehab777</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35023547/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8830527/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Johannes F E Mann, Peter Rossing, George Bakris, Nicolas Belmar, Heidrun Bosch-Traberg, Robert Busch, David M Charytan, Samy Hadjadj, Pieter Gillard, José Luis Górriz, Thomas Idorn, Linong Ji, Kenneth W Mahaffey, Vlado Perkovic, Søren Rasmussen, Roland E Schmieder, Richard E Pratley, Katherine R Tuttle. Effects of semaglutide with and without concomitant SGLT2 inhibitor use in participants with type 2 diabetes and chronic kidney disease in the FLOW trial. Nature medicine. 2024, 30(10), 2849-2856. <a href="https://doi.org/10.1038/s41591-024-03133-0" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41591-024-03133-0</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38914124/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11485243/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Brendon L Neuen, Robert A Fletcher, Lauren Heath, Adam Perkovic, Muthiah Vaduganathan, Sunil V Badve, Katherine R Tuttle, Richard Pratley, Hertzel C Gerstein, Vlado Perkovic, Hiddo J L Heerspink. Cardiovascular, Kidney, and Safety Outcomes With GLP-1 Receptor Agonists Alone and in Combination With SGLT2 Inhibitors in Type 2 Diabetes: A Systematic Review and Meta-Analysis. Circulation. 2024, 150(22), 1781-1790. <a href="https://doi.org/10.1161/CIRCULATIONAHA.124.071689" target="_blank" rel="noopener noreferrer">DOI 10.1161/CIRCULATIONAHA.124.071689</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39210781/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Rajiv Agarwal, Jennifer B Green, Hiddo J L Heerspink, Johannes F E Mann, Janet B McGill, Amy K Mottl, Julio Rosenstock, Peter Rossing, Muthiah Vaduganathan, Meike Brinker, Robert Edfors, Na Li, Markus F Scheerer, Charlie Scott, Masaomi Nangaku, CONFIDENCE Investigators. Finerenone with Empagliflozin in Chronic Kidney Disease and Type 2 Diabetes. The New England journal of medicine. 2025, 393(6), 533-543. <a href="https://doi.org/10.1056/NEJMoa2410659" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2410659</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40470996/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Yufang Bi, Mian Li, Yan Liu, Tingzhi Li, Jieli Lu, Peng Duan, Fengmei Xu, Qijuan Dong, Ailiang Wang, Tiange Wang, Ruizhi Zheng, Yuhong Chen, Min Xu, Xiaohu Wang, Xinhuan Zhang, Yanbo Niu, Zhiqiang Kang, Chunru Lu, Jing Wang, Xinwen Qiu, An Wang, Shujing Wu, Jingya Niu, Jingya Wang, Zhiyun Zhao, Huanfeng Pan, Xiaohua Yang, Xiaohong Niu, Shuguang Pang, Xiaoliang Zhang, Yuancheng Dai, Qin Wan, Shihong Chen, Qidong Zheng, Shaoping Dai, Juan Deng, Leshan Liu, Guixia Wang, Huiqi Zhu, Weidong Tang, Haixia Liu, Zhenfang Guo, Guang Ning, Jiang He, Yu Xu, Weiqing Wang, BPROAD Research Group. Intensive Blood-Pressure Control in Patients with Type 2 Diabetes. The New England journal of medicine. 2025, 392(12), 1155-1167. <a href="https://doi.org/10.1056/NEJMoa2412006" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2412006</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39555827/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Edward W Gregg, Haiying Chen, Michael P Bancks, Raoul Manalac, Nisa Maruthur, Medha Munshi, Rena Wing, Look AHEAD Research Group. Impact of remission from type 2 diabetes on long-term health outcomes: findings from the Look AHEAD study. Diabetologia. 2024, 67(3), 459-469. <a href="https://doi.org/10.1007/s00125-023-06048-6" target="_blank" rel="noopener noreferrer">DOI 10.1007/s00125-023-06048-6</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38233592/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10844408/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Klara R Klein, Anna Menacher, John B Buse, Johannes F E Mann, Katherine R Tuttle, Kajsa Kvist, Margit R Andersen, Manuel Mayrdorfer, Ildiko Lingvay. Safety of Semaglutide After Dialysis Initiation: An Individual-Level Pooled Analysis. Diabetes care. 2026, 49(6), 999-1005. <a href="https://doi.org/10.2337/dc26-0112" target="_blank" rel="noopener noreferrer">DOI 10.2337/dc26-0112</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41893299/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13191398/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Steph Karpinski, Rizwan Qazi, Terrence Bjordahl, Scott Sibbel, Eric Weinhandl, Francesca Tentori, Steven M Brunelli. Glucagon-Like Peptide-1 Receptor Agonist Use and Risks of Hospitalization and Mortality in Patients with ESKD. Clinical journal of the American Society of Nephrology. 2026, 21(11), 1928-1935. <a href="https://doi.org/10.2215/CJN.0000001208" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.0000001208</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42640716/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13784646/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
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
    'log_prefix' => 'add_konsenzus-ada-easd-2026-diabetes-2-typu-nefrologia_article',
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
