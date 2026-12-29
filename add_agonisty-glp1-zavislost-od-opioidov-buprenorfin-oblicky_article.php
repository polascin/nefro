<?php

// Odborný článok: agonisty-glp1-zavislost-od-opioidov-buprenorfin-oblicky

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
    'title'        => 'Agonisty GLP-1 pri závislosti od opioidov: menej návštev urgentu, no zatiaľ bez dôkazu účinku',
    'slug'         => 'agonisty-glp1-zavislost-od-opioidov-buprenorfin-oblicky',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Pacienti na buprenorfíne s predpísaným agonistom GLP-1 mali za 180 dní o 36 % nižšiu mieru návštev urgentu. Rozdiel sa však nepotvrdil pri udalostiach priamo spojených s opioidmi a randomizovaný dôkaz chýba.',
    'content'      => <<<'HTML'
<p>Dospelí so závislosťou od opioidov, ktorí popri buprenorfíne dostali agonistu receptora GLP-1, navštívili počas 180 dní urgentný príjem zriedkavejšie než porovnateľní pacienti bez tejto liečby. Upravený pomer mier bol 0,64 (95 % IS 0,42 až 0,95) a buprenorfín mali pokrytých viac dní [1]. Výsledok je zaujímavý, no nehovorí, že agonista GLP-1 lieči závislosť. Keď sa analýza obmedzila na udalosti s diagnózou závislosti od opioidov alebo predávkovania, rozdiel štatisticky významný nebol [2].</p>
<p>Nefrológa sa téma týka z dvoch strán. Agonisty GLP-1 predpisuje pacientom s diabetom 2. typu a chronickou chorobou obličiek (CKD), ktorým semaglutid v štúdii FLOW znížil riziko závažných obličkových príhod [3]. A opioidy sú v dialyzačnej populácii bežné: v amerických údajoch z rokov 2006 až 2010 malo každý rok aspoň jeden predpis viac ako 60 % dialyzovaných a približne pätina ich užívala dlhodobo [4].</p>
<figure>
<a href="img/agonisty-glp1-zavislost-od-opioidov-buprenorfin-oblicky.webp" rel="noopener noreferrer" target="_blank"><img src="img/agonisty-glp1-zavislost-od-opioidov-buprenorfin-oblicky.webp" alt="Hrdzavá reťaz s puknutým ohnivom, z ktorého vychádza zlaté svetlo, vedľa nej neoznačené injekčné pero a jedna tableta." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna k skúmaniu agonistov GLP-1 pri závislosti od opioidov. Nejde o snímku konkrétneho pacienta ani prípravku.</figcaption>
</figure>
<h2>Prečo by liek na diabetes mohol ovplyvniť závislosť</h2>
<p>Receptory pre GLP-1 nie sú iba v pankrease a žalúdku. Nachádzajú sa aj v mezolimbickom systéme, ktorý riadi motiváciu a odmenu prostredníctvom dopamínu. Práve táto oblasť sa podieľa na vzniku závislosti [5]. Predstava je jednoduchá: ak liek tlmí nutkanie jesť, mohol by tlmiť aj nutkanie siahnuť po droge. V predklinických pokusoch sa to v niektorých modeloch potvrdilo [6].</p>
<p>Od tejto predstavy k liečbe vedie dlhá cesta. Závislosť od opioidov nie je iba otázkou odmeny. Patrí k nej fyzická závislosť, abstinenčný syndróm, bolesť a sociálne okolnosti. Buprenorfín a metadón pôsobia priamo na opioidnom receptore a bránia abstinenčným príznakom. Agonista GLP-1 to nedokáže, preto sa skúma iba ako doplnok.</p>
<h2>Čo presne štúdia porovnávala</h2>
<p>Tím z Massachusetts General Hospital použil elektronické zdravotné záznamy jedného veľkého zdravotníckeho systému. Zaradil 273 dospelých na buprenorfíne, ktorým bol predpísaný agonista GLP-1, a k nim v pomere 1 : 1 priradil 273 pacientov bez neho. Páry sa zhodovali podľa veku, pohlavia, diabetu, obezity, poistenia, bezdomovectva a predchádzajúcich návštev urgentu. Priemerný vek bol 49,9 roka, ženy tvorili 50,6 %, obezitu malo 61,9 % a diabetes 33,7 % účastníkov [1].</p>
<p>Do skupiny agonistov GLP-1 patrili dulaglutid, liraglutid, semaglutid a tirzepatid, ktorý účinkuje aj na receptor pre GIP. Sledovanie sa začalo prvým predpisom agonistu GLP-1, v kontrolnej skupine priradeným predpisom buprenorfínu [2]. Primárnym ukazovateľom bola miera všetkých návštev urgentu, teda aj pre úraz, infekciu či bolesť na hrudníku.</p>
<div class="table-responsive" role="region" aria-label="Výsledky kohortovej štúdie po 180 dňoch" tabindex="0">
<table>
<thead><tr><th scope="col">Ukazovateľ za 180 dní</th><th scope="col">S agonistom GLP-1</th><th scope="col">Bez neho</th><th scope="col">Upravený odhad (95 % IS)</th></tr></thead>
<tbody>
<tr><th scope="row">Aspoň jedna návšteva urgentu</th><td>18,3 %</td><td>26 %</td><td>HR prvej návštevy 0,66 (0,46 až 0,95)</td></tr>
<tr><th scope="row">Miera návštev urgentu (primárny)</th><td></td><td></td><td>pomer mier 0,64 (0,42 až 0,95)</td></tr>
<tr><th scope="row">Aspoň jedna hospitalizácia</th><td>7,7 %</td><td>13,9 %</td><td>HR prvej hospitalizácie 0,51 (0,30 až 0,87)</td></tr>
<tr><th scope="row">Miera hospitalizácií</th><td></td><td></td><td>pomer mier 0,53 (0,28 až 1,00)</td></tr>
<tr><th scope="row">Dni pokryté buprenorfínom, medián</th><td>156</td><td>141</td><td>p &lt; 0,001</td></tr>
<tr><th scope="row">Pokrytých aspoň 80 % dní</th><td>66,5 %</td><td>50,5 %</td><td>p &lt; 0,001</td></tr>
</tbody>
</table>
</div>
<p><small>HR: pomer hazardov; IS: interval spoľahlivosti. Upravené odhady a pokrytie buprenorfínom pochádzajú z abstraktu štúdie [1], podiely pacientov s udalosťou zo správy Medscape [2].</small></p>
<p>Absolútny rozdiel v podiele pacientov s návštevou urgentu bol 7,7 percentuálneho bodu. Interval pri miere hospitalizácií siaha až po hodnotu 1,00, takže tento výsledok je hraničný.</p>
<h2>Prečo opatrnosť nie je prehnaná</h2>
<h3>Rozdiel sa stratil tam, kde by mal byť najjasnejší</h3>
<p>Ak by agonista GLP-1 tlmil samotnú závislosť, očakávali by sme menej predávkovaní a menej príhod spojených s opioidmi. Práve pri nich sa významný rozdiel nenašiel. Vysvetlenia sú dve a údaje medzi nimi nerozhodnú: takýchto udalostí mohlo byť primálo, alebo sa zlepšilo niečo iné, napríklad glykémia, hmotnosť či celková starostlivosť. Autori navyše upozorňujú, že príhody liečené mimo urgentu sa nemuseli zachytiť [2].</p>
<h3>Kto dostane agonistu GLP-1</h3>
<p>Lekár drahý injekčný liek s postupným zvyšovaním dávky zvyčajne predpíše pacientovi, ktorý chodí na kontroly, má stabilné poistenie a dôveruje mu. Taký pacient aj bez lieku častejšie pokračuje v buprenorfíne. Párovanie podľa siedmich znakov tento rozdiel zmenší, no motiváciu ani vzťah k liečbe nezachytí. Lepšie pokrytie buprenorfínom preto môže byť účinkom lieku aj znakom toho, koho si liek vybral.</p>
<p>Nerovnaký začiatok sledovania je ďalšou možnou príčinou skreslenia. Pacient, ktorému pridali agonistu GLP-1, mohol byť na buprenorfíne už dlho ustálený, kým priradený pacient mohol byť v nestabilnejšej fáze liečby. Pokrytie sa odhadovalo z predpisov, nie z overeného výdaja, a u mnohých pacientov trvala liečba agonistom GLP-1 iba časť sledovania [2].</p>
<h3>Čo tieto čísla nehovoria</h3>
<p>Rozdiel 7,7 percentuálneho bodu láka k výpočtu, koľko pacientov treba liečiť, aby jeden neskončil na urgente. Pri pozorovacej štúdii by takéto číslo budilo falošný dojem, že poznáme účinok lieku. Poznáme iba rozdiel medzi dvoma skupinami, ktoré sa mohli líšiť aj v tom, čo sa do záznamov nedostalo.</p>
<p>Pomáha predstaviť si, aký výsledok by hypotézu podporil presvedčivejšie. Účinok by mal byť najväčší pri príhodách spojených s opioidmi a malý alebo nulový pri úrazoch či infekciách. Mal by rásť s dĺžkou skutočného užívania. A mal by sa objaviť aj v porovnaní s iným novým, rovnako náročne predpisovaným liekom. Prvú podmienku táto štúdia nesplnila, ďalšie dve z dostupných údajov posúdiť nemožno.</p>
<h2>Zapadá výsledok do ostatných dôkazov?</h2>
<p>Pozorovacích štúdií pribudlo viac a väčšina ukazuje rovnakým smerom. Cenná je najmä otázka, s čím sa agonisty GLP-1 porovnávali.</p>
<ul>
<li><strong>Bez liečby GLP-1.</strong> V databáze 136 amerických zdravotníckych systémov mali pacienti so závislosťou od opioidov a predpisom agonistu GLP-1 alebo GIP nižšiu mieru predávkovania (upravený pomer mier 0,60; 95 % IS 0,43 až 0,83) [5]. V inej databázovej kohorte s 8 052 pacientmi v každej skupine zomrelo do piatich rokov 4,9 % liečených oproti 10,9 % neliečených [7]. Taký veľký rozdiel v celkovej úmrtnosti skôr budí podozrenie z rozdielnosti skupín, než dokazuje účinok.</li>
<li><strong>Proti iným antidiabetikám.</strong> Emulácia cieľovej štúdie u pacientov s diabetom 2. typu a závislosťou od opioidov zistila pri semaglutide nižšie riziko predávkovania než pri ostatných antidiabetikách, HR od 0,32 do 0,58 [8].</li>
<li><strong>Proti jednotlivým triedam u veteránov.</strong> Semaglutid a tirzepatid sa spájali s nižším rizikom predávkovania než inzulín (HR 0,32; 95 % IS 0,14 až 0,71) a inhibítory SGLT2 (HR 0,25; 0,09 až 0,68). Oproti metformínu (0,75; 0,38 až 1,45), derivátom sulfonylurey (0,82; 0,33 až 1,96) a inhibítorom DPP-4 (1,20; 0,52 až 2,78) sa rozdiel nepreukázal [9].</li>
<li><strong>Veľká kohorta veteránov.</strong> V porovnaní s inhibítormi SGLT2 sa agonisty GLP-1 u ľudí s už prítomnou závislosťou spájali s menším počtom návštev urgentu spojených s návykovými látkami (HR 0,69; 0,61 až 0,78). Za tri roky to bolo približne o 9 udalostí menej na 1 000 osôb [10].</li>
</ul>
<p>Tretí bod je najpoučnejší. Ak výsledok závisí od toho, s ktorým liekom porovnávame, časť zdanlivého účinku pravdepodobne vytvára výber pacientov. Inzulín dostávajú chorľavejší ľudia s dlhším diabetom.</p>
<p>Osobitnú skupinu tvoria pacienti na metadóne. V databázovej kohorte 1 157 liečených a rovnakého počtu priradených osôb s diabetom 2. typu sa agonisty GLP-1 spájali s častejším záznamom remisie závislosti (HR 1,75; 95 % IS 1,24 až 2,47), s menším počtom infarktov myokardu (0,58; 0,41 až 0,80) a hypoglykémií (0,50; 0,33 až 0,77) [11]. Pokles hypoglykémií je najskôr dôsledkom toho, že porovnávaní pacienti dostávali inzulín alebo deriváty sulfonylurey. Aj to ukazuje, ako výrazne výber porovnávacej liečby ovplyvňuje výsledok.</p>
<p>Tieto databázy sa navyše môžu prekrývať. Tri z citovaných prác použili tú istú sieť TriNetX a dve záznamy amerických veteránov. Šesť priaznivých publikácií preto neznamená šesť nezávislých potvrdení.</p>
<p>Sporné sú aj pokusy na zvieratách. Systematický prehľad opisuje, že exenatid a liraglutid u hlodavcov znižovali vyhľadávanie a samopodávanie opioidov [6]. Iná práca však u myší nezistila vplyv exendínu-4 na odmeňovací účinok morfínu, abstinenčné príznaky ani samopodávanie remifentanilu, hoci pri alkohole účinok pozorovala [12].</p>
<h2>Randomizované štúdie: jedna skončila predčasnými odchodmi</h2>
<p>V registri ClinicalTrials.gov sme našli jedinú ukončenú randomizovanú štúdiu agonistu GLP-1 pri závislosti od opioidov so zverejnenými výsledkami. Pilotné skúšanie s liraglutidom v pobytovej liečbe malo 12 účastníkov s liraglutidom a 13 s placebom. Štúdiu dokončil jeden z dvanástich v liraglutidovej skupine a osem z trinástich v placebovej. Osem ľudí z liraglutidovej skupiny účasť samo ukončilo, pre nežiaducu udalosť bol vyradený jeden [13]. Výsledky o túžbe po droge sú preto nepoužiteľné a o účinnosti nevypovedajú ani jedným smerom. Upozorňujú však na problém, ktorý databázové kohorty vidieť nedovolia: znášanlivosť a ochotu pokračovať.</p>
<p>Prebieha väčšia dvojito zaslepená štúdia so semaglutidom u 200 ambulantných pacientov, z toho 100 na buprenorfíne a 100 na metadóne. Hodnotí abstinenciu od nepredpísaných opioidov overenú vyšetrením moču a ukončenie zberu hlavných údajov sa očakáva v apríli 2027 [14, 15]. Ďalšia registrovaná štúdia skúma pridanie tirzepatidu k buprenorfínu u plánovaných 310 účastníkov, s očakávaným termínom v marci 2028 [16].</p>
<p>Pri alkohole sú dôkazy ďalej. V 26-týždňovej štúdii so 108 pacientmi so závislosťou od alkoholu a obezitou znížil semaglutid podiel dní s ťažkým pitím o 13,7 percentuálneho bodu viac než placebo (95 % IS 5,4 až 22,0) [17]. Prenášať tento výsledok na opioidy by však bolo predčasné. Pokus s exendínom-4 pripomína, že mechanizmy sa môžu líšiť [12].</p>
<p>Ani pri alkohole však nejde o jednoznačný účinok na všetky ukazovatele. V menšej štúdii so 48 osobami, ktoré liečbu nevyhľadávali, znížil semaglutid množstvo vypitého alkoholu v laboratórnom teste a túžbu po ňom, priemerný počet nápojov na kalendárny deň však neovplyvnil [18]. V štúdii s perorálnym semaglutidom u 50 účastníkov sa primárny ukazovateľ, túžba vyvolaná podnetom v laboratóriu, významne nezmenil, hoci dní s ťažkým pitím ubudlo [19].</p>
<h2>Čo to znamená pri chorobe obličiek</h2>
<h3>Prečo na opioidoch pri CKD záleží</h3>
<p>V americkej kohorte CRIC s 3 939 pacientmi s CKD sa užívanie opioidov spájalo s obličkovým zloženým ukazovateľom (HR 1,4; 95 % IS 1,2 až 1,7), s úmrtím (HR 1,5; 1,2 až 2,0) aj s častejšou hospitalizáciou (pomer mier 1,7; 1,6 až 1,9). Autori pripúšťajú, že opioid mohli dostávať chorší pacienti [20]. Po transplantácii obličky predpovedalo užívanie najvyšších dávok v prvom roku viac ako dvojnásobné riziko úmrtia v roku nasledujúcom (HR 2,24; 1,93 až 2,60) [21].</p>
<p>Ide o predpísané opioidy, nie o diagnostikovanú závislosť, a tieto dve situácie nemožno zamieňať. Chronická bolesť pri dialýze je skutočná a nedostatočne liečená. Pacient s dlhodobým predpisom si zaslúži pátranie po príznakoch závislosti rovnako ako po príčine bolesti.</p>
<h3>Buprenorfín a obličky</h3>
<p>Buprenorfín sa vylučuje obličkami iba v menšej miere, približne z 30 %. Podľa súhrnu charakteristických vlastností lieku (SPC) depotného prípravku sa dávka pri poruche funkcie obličiek upravovať nemusí, pri klírense kreatinínu pod 30 ml/min sa však odporúča opatrnosť, pretože sa hromadia jeho metabolity [22]. Staršia farmakokinetická štúdia to dokladá číslami: klírens buprenorfínu bol pri zlyhaní obličiek podobný ako pri normálnej funkcii, koncentrácie norbuprenorfínu boli však v mediáne štvornásobné a buprenorfín-3-glukuronidu pätnásťnásobné [23]. SPC upozorňuje aj na opatrnosť pri liekoch predlžujúcich interval QT, čo je pri dialýze a posunoch draslíka a vápnika podstatné.</p>
<h3>Agonista GLP-1 a obličky</h3>
<p>SPC semaglutidu nevyžaduje úpravu dávky pri miernej, stredne ťažkej ani ťažkej poruche funkcie obličiek, skúsenosti v konečnom štádiu choroby obličiek sú však obmedzené. Varuje pred dehydratáciou pri nevoľnosti, vracaní a hnačke, ktorá môže v zriedkavých prípadoch zhoršiť funkciu obličiek [24]. V štúdii FLOW ukončilo liečbu pre tráviace ťažkosti 4,5 % pacientov so semaglutidom a 1,1 % s placebom [25].</p>
<h3>Kde sa účinky stretávajú</h3>
<p>Opioidy spomaľujú črevnú pasáž a semaglutid spomaľuje vyprázdňovanie žalúdka. Zápcha pri CKD zhoršuje komfort a môže prispieť k hyperkaliémii, u pacienta na peritoneálnej dialýze aj k poruche funkcie katétra. Nevoľnosť po nasadení agonistu GLP-1 sa dá navyše ľahko zameniť za abstinenčný príznak alebo urémiu. Ide o klinickú úvahu, kombináciu u pacientov s pokročilou CKD hodnotené štúdie osobitne neskúmali.</p>
<h3>Modelová situácia</h3>
<p>Hypotetický pacient má 52 rokov, diabetes 2. typu, eGFR 34 ml/min/1,73 m², albuminúriu a je tretí rok stabilizovaný na buprenorfíne. Dôvodom na semaglutid sú jeho obličky a diabetes, nie závislosť. Pred začatím liečby stojí za to dohodnúť sa na troch veciach: kto z ambulancií ho zavolá po každom zvýšení dávky, čo urobí pri vracaní trvajúcom viac ako deň a že pri zmene hmotnosti či chuti do jedla nebude sám meniť dávku buprenorfínu. Ak je na depotnej injekcii, výpadok tabliet pri vracaní mu nehrozí. Pri podjazykovej forme sa na užívanie počas nevoľnosti treba spýtať priamo.</p>
<h2>Praktické dôsledky</h2>
<ul>
<li><strong>Indikácia sa nemení.</strong> Agonista GLP-1 patrí pacientovi s diabetom 2. typu, CKD alebo obezitou podľa platných odporúčaní. Závislosť od opioidov nie je dôvodom na jeho predpis mimo klinickej štúdie.</li>
<li><strong>Závislosť nie je ani dôvodom na odopretie.</strong> Ak má pacient na buprenorfíne jasnú kardiorenálnu indikáciu, dostupné údaje nenaznačujú, že by liek zhoršoval zotrvanie v liečbe. Pilotná štúdia s liraglutidom však pripomína, že znášanlivosť treba sledovať aktívne.</li>
<li><strong>Buprenorfín či metadón sa nesmie vynechať.</strong> Nádej vkladaná do nového lieku nesmie oslabiť liečbu, ktorej účinok je doložený.</li>
<li><strong>Dávku zvyšovať pomaly a v kontakte s adiktológom.</strong> Pri vracaní treba skontrolovať objemový stav, kreatinín, draslík a prehodnotiť diuretiká, inhibítory SGLT2 a blokátory systému renín-angiotenzín.</li>
<li><strong>Pri dialyzovaných sa pýtať na opioidy.</strong> Predpis opioidu sa u nich spájal s vyššou úmrtnosťou a hospitalizáciami. Autori zdôrazňujú, že príčinnosť odvodiť nemožno [4], no dlhodobý predpis si zaslúži pravidelné prehodnotenie.</li>
</ul>
<h2>Obmedzenia prehľadu</h2>
<p>Hlavnú štúdiu sme hodnotili podľa abstraktu a správy Medscape, plný text je za platobnou bránou. Analýza udalostí spojených s opioidmi preto pochádza zo sekundárneho zdroja. Všetky citované práce o znížení predávkovaní sú pozorovacie, väčšinou americké, a pacienti so závažnou CKD v nich nie sú osobitne vyhodnotení. V Európe sa navyše líšia dostupné opioidy, organizácia substitučnej liečby aj prístup k agonistom GLP-1.</p>
<h2>Záver</h2>
<p>Agonisty GLP-1 sú pri závislosti od opioidov sľubnou hypotézou s prevažne zhodným, no metodicky zraniteľným pozorovacím podkladom. Skutočnú odpoveď prinesú až štúdie, ktoré sa skončia v rokoch 2027 a 2028. Do tých čias má pacient dostať buprenorfín alebo metadón pre závislosť a agonistu GLP-1 vtedy, keď ho potrebujú jeho obličky, srdce alebo metabolizmus.</p>
<h2>Súvisiace články</h2>
<ul>
<li><a href="article.php?slug=glp1-kompulzivne-spravanie-food-noise-nefrologia">Agonisty GLP-1 a kompulzívne správanie</a></li>
<li><a href="article.php?slug=glp1-lieky-renalne-benefity-dokazy-prax-nefrologia">Obličkové prínosy liekov na báze GLP-1</a></li>
<li><a href="article.php?slug=chronicka-bolest-analgetika-bezpecnost-ckd">Chronická bolesť a bezpečnosť analgetík pri CKD</a></li>
</ul>
<h2>Zdroje</h2>
<ol>
<li><small><em>Thao Do Vy Le, Susan Regan, Sarah Elizabeth Wakeman. Association of Glucagon-Like Peptide-1 Receptor Agonist Treatment With Acute Care Utilization and Buprenorphine Retention Among Adults With Opioid Use Disorder. Substance use &amp; addiction journal. 2026, 29767342261503910. <a href="https://doi.org/10.1177/29767342261503910" target="_blank" rel="noopener noreferrer">DOI 10.1177/29767342261503910</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43131395/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Medscape Medical News, redakčná správa. GLP-1s Linked to Fewer Emergency Department Visits in Opioid Use Disorder. Medscape, 14. 12. 2026. Sekundárny zdroj. <a href="https://www.medscape.com/viewarticle/glp-1-receptor-agonists-linked-fewer-emergency-department-2026a1001cgc" target="_blank" rel="noopener noreferrer">Medscape</a></em></small></li>
<li><small><em>Vlado Perkovic, Katherine R Tuttle, Peter Rossing, Kenneth W Mahaffey, Johannes F E Mann, George Bakris, Florian M M Baeres, Thomas Idorn, Heidrun Bosch-Traberg, Nanna Leonora Lausvig, Richard Pratley, FLOW Trial Committees and Investigators. Effects of Semaglutide on Chronic Kidney Disease in Patients with Type 2 Diabetes. The New England journal of medicine. 2024, 391(2), 109-121. <a href="https://doi.org/10.1056/NEJMoa2403347" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2403347</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38785209/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Paul L Kimmel, Chyng-Wen Fwu, Kevin C Abbott, Anne W Eggers, Prudence P Kline, Paul W Eggers. Opioid Prescription, Morbidity, and Mortality in United States Dialysis Patients. Journal of the American Society of Nephrology. 2017, 28(12), 3658-3670. <a href="https://doi.org/10.1681/ASN.2017010098" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.2017010098</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/28935654/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC5698071/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Fares Qeadan, Ashlie McCunn, Benjamin Tingey. The association between glucose-dependent insulinotropic polypeptide and/or glucagon-like peptide-1 receptor agonist prescriptions and substance-related outcomes in patients with opioid and alcohol use disorders: A real-world data analysis. Addiction. 2025, 120(2), 236-250. <a href="https://doi.org/10.1111/add.16679" target="_blank" rel="noopener noreferrer">DOI 10.1111/add.16679</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39415416/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11707322/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Hezekiah C T Au, Pak Ho Lam, Fateen Kabir, Chen Lily Huang, Christine E Dri, Gia Han Le, Angela T H Kwan, Sabrina Wong, Kayla M Teopiz, Roger S McIntyre. Glucagon-like peptide-1 receptor agonists for the treatment of opioid use disorders: a systematic review. Acta neuropsychiatrica. 2025, 37, e85. <a href="https://doi.org/10.1017/neu.2025.10038" target="_blank" rel="noopener noreferrer">DOI 10.1017/neu.2025.10038</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40899147/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13130282/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Dhairya A Lakhani, Wanhong Zheng. Association of GLP-1 receptor agonist use with long-term outcomes in patients with opioid use disorder. Journal of addictive diseases. 2027, 45(1), 113-121. <a href="https://doi.org/10.1080/10550887.2026.2653228" target="_blank" rel="noopener noreferrer">DOI 10.1080/10550887.2026.2653228</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42116696/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>William Wang, Nora D Volkow, QuangQiu Wang, Nathan A Berger, Pamela B Davis, David C Kaelber, Rong Xu. Semaglutide and Opioid Overdose Risk in Patients With Type 2 Diabetes and Opioid Use Disorder. JAMA network open. 2024, 7(9), e2435247. <a href="https://doi.org/10.1001/jamanetworkopen.2024.35247" target="_blank" rel="noopener noreferrer">DOI 10.1001/jamanetworkopen.2024.35247</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39320894/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11425147/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Kevin P Kennedy, Ryan Bremseth-Vining, Kevin G Lynch, Nicholas Reville, Jonathan Zhang, Jasmin Moshfegh, David W Oslin. GLP-1 Receptor Agonists and All-Cause Overdose Risk in Veterans With Type 2 Diabetes and Opioid Use Disorder. The Journal of clinical psychiatry. 2026, 87(3), 25m16212. <a href="https://doi.org/10.4088/JCP.25m16212" target="_blank" rel="noopener noreferrer">DOI 10.4088/JCP.25m16212</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42474323/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13527612/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Miao Cai, Taeyoung Choi, Yan Xie, Ziyad Al-Aly. Glucagon-like peptide-1 receptor agonists and risk of substance use disorders among US veterans with type 2 diabetes: cohort study. BMJ. 2026, 392, e086886. <a href="https://doi.org/10.1136/bmj-2025-086886" target="_blank" rel="noopener noreferrer">DOI 10.1136/bmj-2025-086886</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41781010/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12958796/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Jane Y Pan, Igor Elman, Krisha Panchal, Kathryn Moynihan Ramsey, Mark Albanese, Dan J Elman, David J Ramsey. GLP-1 Receptor Agonist Treatment and Health Outcomes in Methadone-Treated Patients with Opioid Use Disorder and Diabetes. Journal of general internal medicine. 2026, 41(16), 4724-4733. <a href="https://doi.org/10.1007/s11606-026-10515-2" target="_blank" rel="noopener noreferrer">DOI 10.1007/s11606-026-10515-2</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42151525/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13838820/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Annika Billefeld Bornebusch, Anders Fink-Jensen, Gitta Wörtwein, Randy J Seeley, Morgane Thomsen. Glucagon-Like Peptide-1 Receptor Agonist Treatment Does Not Reduce Abuse-Related Effects of Opioid Drugs. eNeuro. 2019, 6(2), ENEURO.0443-18.2019. <a href="https://doi.org/10.1523/ENEURO.0443-18.2019" target="_blank" rel="noopener noreferrer">DOI 10.1523/ENEURO.0443-18.2019</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31058214/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC6498420/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Use of a GLP-1R Agonist to Treat Opioid Use Disorder. ClinicalTrials.gov, identifikátor NCT04199728. Ukončená štúdia, zverejnené výsledky. Citované 29. 12. 2026. <a href="https://clinicaltrials.gov/study/NCT04199728" target="_blank" rel="noopener noreferrer">Register štúdie</a></em></small></li>
<li><small><em>Christopher S Freet, Kirsten Shuler, Sarah Kawasaki, Eric Weintraub, Aaron Greenblatt, Mat Kladney, Edward Nunes, Katrina L Foster, Lan Kong, Nazia Raja-Khan, H Harrington Cleveland, Patricia S Grigson, Scott C Bunce, Timothy R Brick, Jennifer E Nyland. Efficacy of the GLP-1 receptor agonist, semaglutide, in abstinence from illicit and nonprescribed opioids in an outpatient population with OUD: a randomized, double-blind, placebo-controlled clinical trial protocol. Addiction science &amp; clinical practice. 2025, 20(1), 89. <a href="https://doi.org/10.1186/s13722-025-00618-2" target="_blank" rel="noopener noreferrer">DOI 10.1186/s13722-025-00618-2</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41168808/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12573902/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>GLP-1R Agonist Treatment for Opioid Use Disorder. ClinicalTrials.gov, identifikátor NCT06548490. Prebieha nábor. Citované 29. 12. 2026. <a href="https://clinicaltrials.gov/study/NCT06548490" target="_blank" rel="noopener noreferrer">Register štúdie</a></em></small></li>
<li><small><em>Evaluation of Tirzepatide as an Adjunct to Buprenorphine for the Treatment of Opioid Use Disorder. ClinicalTrials.gov, identifikátor NCT06651177. Prebieha nábor. Citované 29. 12. 2026. <a href="https://clinicaltrials.gov/study/NCT06651177" target="_blank" rel="noopener noreferrer">Register štúdie</a></em></small></li>
<li><small><em>Mette Kruse Klausen, Signe Keller Justesen, Julie Niemann Pedersen, Line Rasmussen, Andreas Jensen, Mathias Ebbesen Jensen, Ulla B Knorr, Marianne Lerbæk Bergmann, Jens Juul Holst, Bolette Hartmann, George F Koob, Helene Benveniste, Nora D Volkow, Claus Thorn Ekstrøm, Gitte Moos Knudsen, Tina Vilsbøll, Anders Fink-Jensen. Once-weekly semaglutide versus placebo in patients with alcohol use disorder and comorbid obesity: a randomised, double-blind, placebo-controlled trial. Lancet. 2026, 407(10540), 1687-1698. <a href="https://doi.org/10.1016/S0140-6736(26)00305-3" target="_blank" rel="noopener noreferrer">DOI 10.1016/S0140-6736(26)00305-3</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42070571/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Christian S Hendershot, Michael P Bremmer, Michael B Paladino, Georgios Kostantinis, Thomas A Gilmore, Neil R Sullivan, Amanda C Tow, Sarah S Dermody, Mark A Prince, Robyn Jordan, Sherry A McKee, Paul J Fletcher, Eric D Claus, Klara R Klein. Once-Weekly Semaglutide in Adults With Alcohol Use Disorder: A Randomized Clinical Trial. JAMA psychiatry. 2025, 82(4), 395-405. <a href="https://doi.org/10.1001/jamapsychiatry.2024.4789" target="_blank" rel="noopener noreferrer">DOI 10.1001/jamapsychiatry.2024.4789</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39937469/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11822619/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Joseph P Schacht, Joseph T Sakai, Kristen Raymond, Robert Shelton. Oral Semaglutide for Alcohol Use Disorder: A Randomized Clinical Trial. The American journal of psychiatry. 2026, 183(9), 636-645. <a href="https://doi.org/10.1176/appi.ajp.20260003" target="_blank" rel="noopener noreferrer">DOI 10.1176/appi.ajp.20260003</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42522065/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13567346/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Min Zhan, Rebecca M Doerfler, Dawei Xie, Jing Chen, Hsiang-Yu Chen, Clarissa J Diamantidis, Mahboob Rahman, Ana C Ricardo, James Sondheimer, Louise Strauss, Lee-Ann Wagner, Matthew R Weir, Jeffrey C Fink, CRIC Study Investigators. Association of Opioids and Nonsteroidal Anti-inflammatory Drugs With Outcomes in CKD: Findings From the CRIC (Chronic Renal Insufficiency Cohort) Study. American journal of kidney diseases. 2020, 76(2), 184-193. <a href="https://doi.org/10.1053/j.ajkd.2019.12.010" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2019.12.010</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32317121/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC7387229/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>K L Lentine, N N Lam, A S Naik, D A Axelrod, Z Zhang, V R Dharnidharka, G P Hess, D L Segev, R Ouseph, H Randall, T Alhamad, R Devraj, R Gadi, B L Kasiske, D C Brennan, M A Schnitzler. Prescription opioid use before and after kidney transplant: Implications for posttransplant outcomes. American journal of transplantation. 2018, 18(12), 2987-2999. <a href="https://doi.org/10.1111/ajt.14714" target="_blank" rel="noopener noreferrer">DOI 10.1111/ajt.14714</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/29498196/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC6119653/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Buvidal (buprenorfín, depotná injekcia): súhrn charakteristických vlastností lieku. Európska agentúra pre lieky (EMA), EPAR, informácia o lieku. Citované 29. 12. 2026. <a href="https://www.ema.europa.eu/en/documents/product-information/buvidal-epar-product-information_en.pdf" target="_blank" rel="noopener noreferrer">SPC (PDF)</a> · <a href="https://www.ema.europa.eu/en/medicines/human/EPAR/buvidal" target="_blank" rel="noopener noreferrer">EMA</a></em></small></li>
<li><small><em>C W Hand, J W Sear, J Uppington, M J Ball, H J McQuay, R A Moore. Buprenorphine disposition in patients with renal impairment: single and continuous dosing, with special reference to metabolites. British journal of anaesthesia. 1990, 64(3), 276-82. <a href="https://doi.org/10.1093/bja/64.3.276" target="_blank" rel="noopener noreferrer">DOI 10.1093/bja/64.3.276</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/2328175/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Ozempic (semaglutid): súhrn charakteristických vlastností lieku. Európska agentúra pre lieky (EMA), EPAR, informácia o lieku. Citované 29. 12. 2026. <a href="https://www.ema.europa.eu/en/documents/product-information/ozempic-epar-product-information_en.pdf" target="_blank" rel="noopener noreferrer">SPC (PDF)</a> · <a href="https://www.ema.europa.eu/en/medicines/human/EPAR/ozempic" target="_blank" rel="noopener noreferrer">EMA</a></em></small></li>
<li><small><em>Katherine R Tuttle, Margit R Andersen, Mustafa Arici, Ecenur Guder Arslan, Srikanth Bellary, Thomas Idorn, Linong Ji, Zdravko Kamenov, Naoki Kashihara, Kenneth W Mahaffey, Johannes F E Mann, Vlado Perkovic, Søren Rasmussen, Peter Rossing, Philip Andreas Schytz, L Sreenivasamurthy, Richard E Pratley. Safety outcomes of semaglutide by chronic kidney disease severity in the FLOW trial. Kidney international. 2026, S0085-2538(26)00847-1. <a href="https://doi.org/10.1016/j.kint.2026.09.026" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2026.09.026</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42901325/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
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
    'log_prefix' => 'add_agonisty-glp1-zavislost-od-opioidov-buprenorfin-oblicky_article',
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
