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
    'title'        => 'Transplantácia obličky po sedemdesiatke: mortalita prvého roka a úloha včasného zlyhania štepu',
    'slug'         => 'transplantacia-oblicky-prijemcovia-nad-70-rokov-mortalita',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'V katalánskom registri zomrelo v prvom roku 11,5 % príjemcov obličky vo veku aspoň 70 rokov. Pri zlyhaní štepu 22,9 %, pri funkčnom štepe 10,4 %. Riziko zvyšovala aj funkčná závislosť a kardiovaskulárne ochorenie.',
    'content'      => <<<'HTML'
<p>V katalánskej populačnej kohorte zomrelo v prvom roku po transplantácii obličky od zomretého darcu 11,5 % príjemcov vo veku aspoň 70 rokov. Medzi príjemcami, ktorým štep v prvom roku zlyhal, zomrelo 22,9 %, pri zachovanej funkcii štepu 10,4 %. Včasné zlyhanie štepu, funkčná závislosť a kardiovaskulárne ochorenie boli nezávisle spojené s vyššou mortalitou. Najčastejšou príčinou smrti boli infekcie.</p>
<p>Práca, ktorú z katalánskeho registra publikovali Anna Buxeda, María José Pérez-Sáez a spoluautori, neodpovedá na otázku, či sa starším pacientom transplantácia oplatí. Na to by potrebovala porovnanie s pacientmi, ktorí ostali na dialýze. Presnejšie však ukazuje, kde leží riziko prvého roka a ktoré faktory ho zvyšujú. Pre nefrológa, ktorý so staršími pacientmi hovorí o zaradení na čakaciu listinu, sú to užitočné údaje.</p>
<figure>
<img src="img/transplantacia-oblicky-prijemcovia-nad-70-rokov-mortalita.png" alt="Priesvitná oblička vedľa presýpacích hodín, ktorých piesok sčasti pretiekol, v tlmenom jantárovom svetle." width="1600" height="1000">
<figcaption>
Ilustračná symbolická scéna: oblička a presýpacie hodiny ako motív obdobia vyššieho rizika po transplantácii. Nejde o snímku konkrétneho pacienta ani štepu.
</figcaption>
</figure>
<h2>Starší príjemca: väčšie riziko na začiatku, prínos neskôr</h2>
<p>Klasická práca Roberta Wolfeho a spoluautorov z roku 1999 ukázala vzorec, ktorý sa odvtedy opakuje v rôznych populáciách. Riziko smrti bolo v prvých dvoch týždňoch po transplantácii 2,8-krát vyššie než u pacientov, ktorí ďalej čakali na dialýze. Po 18 mesiacoch bolo relatívne riziko 0,32 (95 % interval spoľahlivosti 0,30 až 0,35). Bod, v ktorom sa pravdepodobnosť prežitia vyrovnala, sa podľa podskupiny pohyboval od 5 do 673 dní. Transplantácia teda prináša prínos za cenu počiatočného rizika a dĺžka tohto obdobia závisí od príjemcu a štepu. [2]</p>
<p>U príjemcov nad 70 rokov sa tento vzorec potvrdil v nórskom registri. Kristian Heldal a spoluautori opísali vyššiu mortalitu v prvom roku po transplantácii, no pri pacientoch, ktorí začali dialýzu po roku 2000, bol dlhodobý pomer rizík smrti 0,40 (0,19 až 0,83). V austrálsko-novozélandskej analýze párov, ktorú publikovali Bree Shi, Tracey Ying a Steven Chadban, s 465 príjemcami nad 70 rokov bola mortalita spočiatku vyššia po transplantácii, najmä pre infekcie (1,9 oproti 0,3 úmrtia na 100 pacientorokov). Od deviateho mesiaca sa prejavil narastajúci prínos a päťročné prežitie dosiahlo 80 % oproti 53 % na dialýze. Príjemcovia obličky od darcu s rozšírenými kritériami mali zvýšené riziko smrti až 17 mesiacov. [3, 4]</p>
<p>Najnovšie údaje priniesla emulácia cieľovej štúdie z registra European Renal Association, ktorú publikovali Rachel Hellemans a spoluautori, s 64 036 pacientmi na čakacej listine v Katalánsku, Dánsku, Francúzsku, Nórsku a Spojenom kráľovstve. Transplantácia obličky od štandardného darcu bola spojená s lepším päťročným prežitím v každom veku. Prínos obličky od darcu s rozšírenými kritériami sa s vekom príjemcu zmenšoval. U 75-ročných pri obličke od darcu s rozšírenými kritériami po obehovej smrti bolo odhadované päťročné prežitie 59 % (95 % interval spoľahlivosti 51 až 66 %) oproti 55 % pri pokračovaní dialýzy, s pomerom rizík 0,97 (0,70 až 1,33). Včasná mortalita po transplantácii bola v tejto skupine trojnásobná. [5]</p>
<h2>Kohorta z Katalánska</h2>
<p>Do populačnej kohorty vstúpili všetky prvé transplantácie obličky od zomretého darcu v Katalánsku v rokoch 2014 až 2023, spolu 4 492 transplantácií. Príjemcovia boli rozdelení podľa veku do skupín 18 až 50, 51 až 69 a aspoň 70 rokov. Starších príjemcov bolo 1 403, teda 31,2 %. Ich priemerný vek bol 74,6 roka a priemerný vek ich darcov 74,4 roka. Sledovanými výsledkami boli včasné zlyhanie štepu do 12 mesiacov a mortalita do 12 mesiacov. [1]</p>
<p>Autori použili multivariačné Coxove modely, v ktorých vstupovalo zlyhanie štepu ako premenná závislá od času, a chýbajúce údaje doplnili viacnásobnou imputáciou. Citlivostné analýzy zahŕňali model s tromi stavmi (choroba a smrť), analýzu s orientačným bodom na 90. dni a analýzu s časovým odstupom medzi zlyhaním štepu a úmrtím. Posledná analýza je dôležitá, pretože bez nej by sa do asociácie započítali aj prípady, keď štep zlyháva v rámci toho istého zhoršenia, ktoré vedie k smrti. [1]</p>
<h2>Výsledky</h2>
<p>Včasné zlyhanie štepu do 12 mesiacov postihlo 9,3 % príjemcov vo veku aspoň 70 rokov oproti 4,9 % príjemcov vo veku 18 až 50 rokov. Hlavnými príčinami boli chirurgické komplikácie a primárne nefungujúci štep. Mortalita do jedného roka rástla s vekom: 1,2 % v skupine 18 až 50 rokov, 4,9 % v skupine 51 až 69 rokov a 11,5 % v skupine aspoň 70 rokov (p &lt; 0,001). [1]</p>
<div class="table-responsive" role="region" aria-label="Faktory spojené s mortalitou v prvom roku u príjemcov vo veku aspoň 70 rokov" tabindex="0">
<table>
<thead>
<tr><th scope="col">Faktor u príjemcov ≥ 70 rokov</th><th scope="col">Upravený pomer rizík</th><th scope="col">95 % interval spoľahlivosti</th></tr>
</thead>
<tbody>
<tr><th scope="row">Funkčná závislosť</th><td>2,07</td><td>1,41 až 3,03</td></tr>
<tr><th scope="row">Kardiovaskulárne ochorenie</th><td>1,90</td><td>1,31 až 2,76</td></tr>
<tr><th scope="row">Zlyhanie štepu (časovo závislá premenná)</th><td>3,32</td><td>2,21 až 4,99</td></tr>
<tr><th scope="row">Zlyhanie štepu s 90-dňovým odstupom</th><td>2,25</td><td>1,22 až 4,15</td></tr>
</tbody>
</table>
</div>
<p>Medzi staršími príjemcami bola ročná mortalita pri zlyhaní štepu 22,9 % a pri zachovanej funkcii 10,4 %. Infekcie spôsobili 37,0 % úmrtí v tejto vekovej skupine. Asociácia zlyhania štepu so smrťou s rastúcim časovým odstupom slabla, no aj pri 90-dňovom odstupe zostala významná. To naznačuje, že zlyhanie štepu nie je len sprievodným javom umierania, ale samostatným rizikovým stavom: návrat na dialýzu po veľkej operácii, s imunosupresiou a často s komplikáciami. [1]</p>
<p>Autori uzatvárajú, že starostlivý výber darcu a príjemcu, ktorý minimalizuje včasné zlyhanie štepu, môže v tejto rastúcej populácii zlepšiť prežívanie. Ide o ich interpretáciu. Štúdia netestovala žiadnu stratégiu výberu ani zmenu postupu.</p>
<h2>Ako výsledky čítať</h2>
<p>Ročná mortalita 11,5 % sa nedá priamo porovnať s mortalitou pacientov na dialýze. Kohorta nemala porovnávaciu skupinu pacientov, ktorí ostali na čakacej listine. Starší pacienti na dialýze, ktorí nie sú zaradení na čakaciu listinu, majú vyššiu mortalitu než tí, ktorí boli vybraní na transplantáciu. Porovnávať treba s pacientmi na čakacej listine v rovnakom čase, ako to robia uvedené práce z amerického, nórskeho, austrálsko-novozélandského a európskeho registra. Tie ukazujú, že vyššie riziko prvého roka je súčasťou bilancie, ktorá pri vhodnom darcovi vychádza v prospech transplantácie. [1, 2, 3, 4, 5]</p>
<p>Funkčná závislosť je klinicky najzaujímavejší nález. Ide o jednoducho zistiteľný ukazovateľ potreby pomoci v bežných činnostiach, ktorý v modeli zdvojnásobil riziko smrti. Zodpovedá to širšiemu poznaniu, že kalendárny vek je pri posudzovaní kandidáta menej informatívny než krehkosť, funkčný stav a komorbidity. Pôvodnú definíciu funkčnej závislosti v registri a spôsob jej zisťovania abstrakt neuvádza. Pri prenose do praxe je preto vhodné používať štandardizované nástroje hodnotenia krehkosti a sebestačnosti, ktoré pracovisko pozná a vie opakovať.</p>
<p>Vysoký podiel infekčných úmrtí zapadá do toho, čo ukázala austrálsko-novozélandská analýza. Starší príjemcovia sú zraniteľnejší voči účinkom imunosupresie. Úprava imunosupresie podľa veku je preto častou témou, no abstrakt katalánskej štúdie údaje o indukčnej a udržiavacej liečbe neuvádza. Z tejto práce sa preto nedá usudzovať, ktorý režim je pre starších príjemcov vhodnejší. [1, 4]</p>
<p>Podobnosť veku darcov a príjemcov (priemer 74,4 a 74,6 roka) odráža prax prideľovania starších obličiek starším príjemcom. Táto stratégia skracuje čakanie, no zvyšuje riziko včasného zlyhania štepu. Emulácia cieľovej štúdie z registra ERA, na ktorej sa podieľali aj katalánski autori, ukázala, že prínos najrizikovejších obličiek pre najstarších príjemcov je malý a neistý. Spolu tieto práce naznačujú, že pri starších príjemcoch záleží na kombinácii charakteristík darcu a príjemcu viac než na samotnom veku. [1, 5]</p>
<h2>Čo z toho vyplýva pre ambulanciu a dialyzačné stredisko</h2>
<p>Usmernenie KDIGO z roku 2020 pre hodnotenie kandidátov na transplantáciu obličky v odporúčaní 2.1.1 odporúča nevylučovať pacientov z transplantácie len pre vek (stupeň 1A). V nehodnotenom bode 2.1 radí posudzovať vek v kontexte ďalších komorbidít vrátane krehkosti, ktoré môžu výsledok ovplyvniť. Americký komentár KDOQI k tomuto usmerneniu zdôrazňuje, že pri dlhom čakaní treba krehkosť, kognitívne funkcie a sociálnu oporu hodnotiť opakovane pri každom prehodnotení. Katalánske údaje dávajú tomuto prístupu konkrétnejší obsah: funkčná závislosť a kardiovaskulárne ochorenie patria medzi faktory, ktoré treba pri staršom kandidátovi zvážiť a s pacientom otvorene prebrať. [1, 6, 7]</p>
<p>Pre rozhovor s pacientom vo veku nad 70 rokov môžu byť užitočné tieto body, ktoré vychádzajú z uvedených štúdií. Prvý rok po transplantácii je obdobím vyššieho rizika, najmä infekcií a chirurgických komplikácií. Približne každý desiaty starší príjemca v katalánskom registri prišiel o štep v prvom roku a medzi nimi bola mortalita približne dvojnásobná. Prínos transplantácie sa pri vhodnom darcovi prejavuje neskôr, v austrálsko-novozélandských údajoch po deviatich mesiacoch. Pri obličkách od darcov s rozšírenými kritériami a najmä po obehovej smrti môže byť pre najstarších pacientov rozdiel oproti dialýze malý. Tieto informácie nemajú pacienta odradiť, ale umožniť mu rozhodnúť sa s realistickým očakávaním. [1, 4, 5]</p>
<p>Pre dialyzačné stredisko vyplýva aj praktická úloha: priebežne aktualizovať informácie o funkčnom stave a kardiovaskulárnych ochoreniach pacientov na čakacej listine. Stav pacienta sa počas čakania mení a údaje zo zaradenia môžu byť po rokoch neaktuálne. Ak sa u čakajúceho pacienta objaví výrazná strata sebestačnosti, je vhodné informovať transplantačné centrum a spolu prehodnotiť, či transplantácia stále predstavuje pre pacienta prínos. Tento postup je klinickou interpretáciou, nie výsledkom štúdie. Údaje o slovenských príjemcoch článok nezahŕňa, závery sa vzťahujú na katalánsku populáciu a jej spôsob prideľovania orgánov.</p>
<h2>Limity</h2>
<ul>
<li>Kohorta zahŕňala už vybraných príjemcov z jedného regiónu. Nehovorí nič o pacientoch, ktorí transplantáciu nedostali.</li>
<li>Chýba porovnávacia skupina pacientov na čakacej listine, preto štúdia nemôže hodnotiť prínos transplantácie oproti dialýze.</li>
<li>Ide o observačné údaje. Asociácie funkčnej závislosti, kardiovaskulárneho ochorenia a zlyhania štepu so smrťou nie sú dôkazom kauzality.</li>
<li>Abstrakt neuvádza definíciu funkčnej závislosti, údaje o imunosupresii ani charakteristiky darcov podľa typu darcovstva.</li>
<li>Článok vychádza z abstraktu. Plný text nebol v čase prípravy voľne dostupný.</li>
</ul>
<h2>Záver</h2>
<p>Príjemcovia obličky od zomretého darcu vo veku aspoň 70 rokov mali v katalánskom registri ročnú mortalitu 11,5 % a približne každý desiaty z nich stratil štep v prvom roku. Funkčná závislosť, kardiovaskulárne ochorenie a včasné zlyhanie štepu boli nezávisle spojené s mortalitou. Spolu s prácami, ktoré porovnávajú transplantáciu s pokračovaním dialýzy, výsledky podporujú individuálne posúdenie staršieho kandidáta podľa funkčného stavu a komorbidít, nie podľa veku, a starostlivý výber darcu tak, aby sa znížilo riziko včasného zlyhania štepu.</p>
<hr>
<p><em>Článok je určený zdravotníckym pracovníkom. Nenahrádza individuálne posúdenie kandidáta transplantačným tímom.</em></p>
<h2>Zdroje</h2>
<ol>
<li><small><em>Anna Buxeda, Jordi Comas, Ignacio Cidraque, Almudena Juez, Betty Chamoun, Carla Burballa, Edoardo Melilli, Francesc Moreso, Fritz Diekmann, Anna Vila, Carme Facundo, Emma Arcos, Jaume Tort, Marta Crespo, Dolores Redondo-Pachón, María José Pérez-Sáez. Determinants of Early Post-Transplant Mortality in Kidney Transplant Recipients Aged 70 Years and Older. Nephrology Dialysis Transplantation. 2026, gfag285. <a href="https://doi.org/10.1093/ndt/gfag285" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfag285</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43210252/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Robert A. Wolfe, Valarie B. Ashby, Edgar L. Milford, Akinlolu O. Ojo, Robert E. Ettenger, Lawrence Y.C. Agodoa, Philip J. Held, Friedrich K. Port. Comparison of Mortality in All Patients on Dialysis, Patients on Dialysis Awaiting Transplantation, and Recipients of a First Cadaveric Transplant. New England Journal of Medicine. 1999, 341(23), 1725-1730. <a href="https://doi.org/10.1056/NEJM199912023412303" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJM199912023412303</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/10580071/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>K. Heldal, A. Hartmann, D. C. Grootendorst, D. J. de Jager, T. Leivestad, A. Foss, K. Midtvedt. Benefit of kidney transplantation beyond 70 years of age. Nephrology Dialysis Transplantation. 2010, 25(5), 1680-1687. <a href="https://doi.org/10.1093/ndt/gfp681" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfp681</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/20038521/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC2856560/" target="_blank" rel="noopener noreferrer">Plný text v PubMed Central</a></em></small></li>
<li><small><em>Bree Shi, Tracey Ying, Steven J. Chadban. Survival after kidney transplantation compared with ongoing dialysis for people over 70 years of age: A matched-pair analysis. American Journal of Transplantation. 2023, 23(10), 1551-1560. <a href="https://doi.org/10.1016/j.ajt.2023.07.006" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ajt.2023.07.006</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37460010/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Rachel Hellemans, Nicholas C Chesnaye, Anneke Kramer, Edouard L Fu, Miha Arnol, Anders Åsberg, Claus Bistrup, Pietro Manuel Ferraro, Kristian Heldal, Jaakko Helve, Camille Legeai, James Medcalf, Dorothea Nitsch, Laia Oliveras, María José Pérez-Sáez, Belén Ponte, Emilie Savoye, Mårten Segelmark, Shaminie Shanmugaranjan, Søren S Sørensen, Roser Torra, Alberto Ortiz, Kitty J Jager, Vianda S Stel. Survival benefit of deceased donor kidney transplantation versus continued dialysis: international target trial emulation. BMJ. 2026, 394, e100624. <a href="https://doi.org/10.1136/bmj-2026-100624" target="_blank" rel="noopener noreferrer">DOI 10.1136/bmj-2026-100624</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42759976/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Steven J. Chadban, Curie Ahn, David A. Axelrod, Bethany J. Foster, Bertram L. Kasiske, Vijah Kher, Deepali Kumar, Rainer Oberbauer, Julio Pascual, Helen L. Pilmore, James R. Rodrigue, Dorry L. Segev, Neil S. Sheerin, Kathryn J. Tinckam, Germaine Wong, Gregory A. Knoll. KDIGO Clinical Practice Guideline on the Evaluation and Management of Candidates for Kidney Transplantation. Transplantation. 2020, 104(4S1), S11-S103. <a href="https://doi.org/10.1097/TP.0000000000003136" target="_blank" rel="noopener noreferrer">DOI 10.1097/TP.0000000000003136</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32301874/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.lww.com/transplantjournal/fulltext/2020/04001/kdigo_clinical_practice_guideline_on_the.9.aspx" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Chethan M. Puttarajappa, Carrie A. Schinstock, Christine M. Wu, Nicolae Leca, Vineeta Kumar, Brahm S. Vasudev, Sundaram Hariharan. KDOQI US Commentary on the 2020 KDIGO Clinical Practice Guideline on the Evaluation and Management of Candidates for Kidney Transplantation. American Journal of Kidney Diseases. 2021, 77(6), 833-856. <a href="https://doi.org/10.1053/j.ajkd.2020.11.017" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2020.11.017</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33745779/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
</ol>
<p><small><em>Poznámka k dôkazom: Hlavná štúdia bola overená v zázname PubMed a v Crossrefe na úrovni abstraktu. Porovnávacie štúdie boli overené v abstraktoch v PubMed. Odporúčanie KDIGO 2020 je parafrázované podľa publikovaného znenia usmernenia.</em></small></p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=periferne-arteriove-ochorenie-prognoza-starsi-prijemcovia-oblicky">Periférne artériové ochorenie a prognóza starších príjemcov obličky</a></li>
<li><a href="article.php?slug=klinicka-krehkost-cfs-mortalita-dialyza-validacia">Krehkosť hodnotená sestrou predpovedá mortalitu na dialýze: multicentrická validácia škály klinickej krehkosti</a></li>
<li><a href="article.php?slug=darca-po-obehovej-smrti-vek-darcu-kdri">Riziko obličky od darcu po obehovej smrti závisí od veku darcu: dôsledky pre KDRI</a></li>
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
    'log_prefix' => 'add_transplantacia-oblicky-prijemcovia-nad-70-rokov-mortalita_article',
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
