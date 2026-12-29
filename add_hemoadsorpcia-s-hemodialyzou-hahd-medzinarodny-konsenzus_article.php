<?php

// Odborný článok: hemoadsorpcia-s-hemodialyzou-hahd-medzinarodny-konsenzus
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
    'title'        => 'Hemoadsorpcia spojená s hemodialýzou: čo konsenzus HAHD odporúča a čo dokázať nemôže',
    'slug'         => 'hemoadsorpcia-s-hemodialyzou-hahd-medzinarodny-konsenzus',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Medzinárodný panel zjednotil názvoslovie, preskripciu a sledovanie hemoadsorpcie spojenej s hemodialýzou. Rutinné použitie neodporúča. Metóda patrí k ťažkostiam, ktoré pretrvávajú po vyčerpaní štandardnej liečby.',
    'content'      => <<<'HTML'
<p>Svrbenie, nepokojné nohy, únava alebo dlhé zotavovanie po dialýze často pretrvávajú aj pri dobrom Kt/V. Jedným z navrhovaných riešení je pridať do okruhu kolónu so sorbentom, ktorá zachytí látky prechádzajúce membránou nedostatočne. Metóda sa označuje skratkou HAHD, <em>hemoadsorption combined with hemodialysis</em>. Používa sa v mnohých krajinách, zakaždým však inak, takže výsledky sa dajú ťažko porovnať.</p>
<p>Panel 24 odborníkov vedený Claudiom Roncom preto publikoval konsenzus o názvosloví, výbere pacientov, preskripcii, sledovaní a koncových ukazovateľoch budúcich štúdií [1]. Dokument je voľne prístupný a čítali sme plné znenie prijatého rukopisu. Najdôležitejšia veta je v ňom zároveň najstriedmejšia: na rutinné používanie u pacientov bez uvedených ťažkostí nie je dostatok dôkazov.</p>
<figure>
<a href="img/hemoadsorpcia-s-hemodialyzou-hahd-medzinarodny-konsenzus.webp" rel="noopener noreferrer" target="_blank"><img src="img/hemoadsorpcia-s-hemodialyzou-hahd-medzinarodny-konsenzus.webp" alt="Priehľadná kolóna naplnená drobnými guľôčkami sorbentu zapojená v krvnom okruhu pred dialyzátorom s dutými vláknami" width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna: adsorpčná kolóna je pri HAHD zapojená v sérii pred dialyzátorom. Nejde o konkrétny výrobok.</figcaption>
</figure>
<h2>Prečo pridávať tretí mechanizmus</h2>
<p>Bežná dialýza využíva difúziu a konvekciu. Difúzia rýchlo odstraňuje malé molekuly, s rastúcou veľkosťou jej účinnosť klesá. Konvekcia pri hemodiafiltrácii (HDF) pomáha pri stredných molekulách. Obe metódy však narážajú na toxíny viazané na bielkoviny, napríklad indoxylsulfát a p-krezylsulfát, lebo cez membránu prechádza iba ich voľná frakcia. Sorbent je v priamom kontakte s krvou, preto môže zachytiť aj časť týchto látok.</p>
<p>Zlepšenie závisí od toho, s čím ho porovnáme. Španielska štúdia 20 pacientov sledovala pokles beta-2-mikroglobulínu počas jednej procedúry pri šiestich kombináciách [2]. Konsenzus uvádza tieto hodnoty [1]:</p>
<div class="table-responsive" role="region" aria-label="Pokles beta-2-mikroglobulínu s hemoadsorpciou a bez nej" tabindex="0">
<table>
<thead><tr><th scope="col">Metóda</th><th scope="col">Bez kolóny</th><th scope="col">S kolónou HA130</th><th scope="col">Hodnota p</th></tr></thead>
<tbody>
<tr><th scope="row">nízkopriepustná hemodialýza</th><td>4,6 %</td><td>13,7 %</td><td>&lt; 0,001</td></tr>
<tr><th scope="row">vysokopriepustná hemodialýza</th><td>72,7 %</td><td>78,8 %</td><td>&gt; 0,05</td></tr>
<tr><th scope="row">HDF</th><td>83,9 %</td><td>86,0 %</td><td>0,008</td></tr>
</tbody>
</table>
</div>
<p>Samotná HDF bez kolóny teda odstránila viac beta-2-mikroglobulínu ako vysokopriepustná dialýza s kolónou. Pri HDF pridal sorbent približne dva percentuálne body a sám panel spochybňuje, či taký rozdiel niečo znamená. Pre stredisko, ktoré HDF nepoužíva, z toho plynie jasné poradie: najprv využiť to, čo má za sebou randomizované skúšania s mortalitou, až potom uvažovať o adsorpcii.</p>
<h2>Komu ju panel navrhuje</h2>
<p>Konsenzus vyhradzuje HAHD pacientom, ktorí majú ťažko zvládnuteľné problémy pripisované hromadeniu uremických toxínov a u ktorých sa štandardná liečba vyčerpala. Ako príklady uvádza:</p>
<ul>
<li>svrbenie pri chronickej chorobe obličiek,</li>
<li>syndróm nepokojných nôh,</li>
<li>dlhé zotavovanie po dialýze a chronickú únavu,</li>
<li>sarkopéniu a krehkosť,</li>
<li>v Japonsku dialyzačnú amyloidózu, pri ktorej sa používa iný sorbent.</li>
</ul>
<p>Pred začatím treba príznak zmerať validovanou škálou a určiť, aká zmena bude pre pacienta významná. Bez východiskovej hodnoty sa po dvoch mesiacoch nedá rozhodnúť, či má liečba pokračovať. „Štandardná liečba sa vyčerpala“ by pri svrbení malo znamenať aspoň kontrolu dialyzačnej dávky, fosfatémie a parathormónu, starostlivosť o suchú pokožku, vylúčenie kožnej choroby a pokus o farmakoterapiu.</p>
<h2>Preskripcia podľa konsenzu</h2>
<div class="table-responsive" role="region" aria-label="Preskripcia HAHD podľa konsenzu" tabindex="0">
<table>
<thead><tr><th scope="col">Parameter</th><th scope="col">Návrh panela</th></tr></thead>
<tbody>
<tr><th scope="row">Zapojenie</th><td>v sérii pred dialyzátorom, s nízkopriepustnou, vysokopriepustnou aj rozšírenou hemodialýzou a s HDF</td></tr>
<tr><th scope="row">Frekvencia</th><td>obvykle raz týždenne. Pri ťažkých stavoch na začiatku trikrát týždenne dva týždne, potom dvakrát týždenne dva týždne a ďalej raz týždenne</td></tr>
<tr><th scope="row">Trvanie</th><td>počas celej dialýzy. Dvojhodinový variant s odpojením kolóny je bežný v Číne</td></tr>
<tr><th scope="row">Dialyzát</th><td>bez zmeny prietoku a zloženia, sorbent elektrolyty neovplyvňuje</td></tr>
<tr><th scope="row">Antikoagulácia</th><td>zvyčajne bez zvýšenia dávky heparínu</td></tr>
<tr><th scope="row">Príprava kolóny</th><td>podľa návodu výrobcu konkrétneho výrobku</td></tr>
</tbody>
</table>
</div>
<p>Ide o názor expertov založený na existujúcej praxi. Porovnanie frekvencií ani dĺžok liečby z hľadiska príznakov alebo prežívania neexistuje.</p>
<h2>Lieky: riziko, na ktoré sa zabúda</h2>
<p>Sorbent si nevyberá. Konsenzus upozorňuje na antimikrobiálne lieky, antikonvulzíva a priame inhibítory faktora Xa. Pokles ich koncentrácie môže znamenať zlyhanie liečby infekcie, epileptický záchvat alebo trombózu. Údaje z chronickej dialýzy sú obmedzené a väčšina poznatkov pochádza z akútnej medicíny a z iných kolón [1].</p>
<p>Panel odporúča podávať lieky podľa možnosti až po dialýze. Na inom mieste pritom uvádza posledných 60 až 30 minút procedúry, čo nie je to isté. Ak kolóna zostáva zapojená do konca, bezpečnejšie je podanie po jej odpojení. Pri liekoch s úzkym terapeutickým rozpätím má zmysel meranie koncentrácie a konzultácia s klinickým farmakológom.</p>
<p>Adsorbovať sa môžu aj laboratórne ukazovatele, napríklad NT-proBNP, prokalcitonín, myoglobín a bilirubín. Vzorky preto treba odoberať pred začiatkom procedúry. C-reaktívny proteín a feritín sú na zachytenie príliš veľké.</p>
<h2>Bezpečnosť</h2>
<p>Staršie sorbenty spôsobovali pokles krvných doštičiek a leukocytov. Pri dnešných živiciach je to podľa panela zriedkavé. V sledovaní 75 pacientov s viac ako 2 000 procedúrami v každom období sa predčasné zrážanie okruhu vyskytlo v 1,62 % dvojhodinových a v 1,79 % štvorhodinových procedúr. Anafylaktoidné reakcie sa nezaznamenali [1].</p>
<p>Za dôvod na odklad panel považuje počet trombocytov do 20 000/mm³ a neutrofilov do 1 000/mm³. Hranice sám označuje za arbitrárne. Pri krvácaní alebo pred invazívnym výkonom treba postupovať prísnejšie podľa stavu pacienta.</p>
<h2>Čo ukázali klinické štúdie</h2>
<p><strong>Svrbenie.</strong> Najväčšie randomizované skúšanie zaradilo 438 pacientov s chronickým úporným svrbením do štyroch skupín. Po 12 mesiacoch kleslo skóre svrbenia o 63 % pri kombinácii s nízkopriepustnou a o 51 % pri kombinácii s vysokopriepustnou dialýzou [3]. Skúšanie však bolo otvorené a svrbenie hodnotí pacient, ktorý vie, že dostáva novú liečbu. Bez zaslepenia nemožno oddeliť účinok kolóny od očakávania. Podobný smer mali aj menšie práce [4], vrátane pilotnej štúdie bez kontrolnej skupiny, ktorú sme rozobrali <a href="article.php?slug=hemoperfuzia-ha130-pruritus-hemodialyza">v samostatnom článku</a>.</p>
<p><strong>Mortalita.</strong> Metaanalýza 12 štúdií uvádza lepšie jednoročné aj dvojročné prežívanie s hemoperfúziou (pomer šancí na prežitie 3,35 a 2,88), po troch rokoch rozdiel významný nebol [5]. Takýto obrovský účinok je sám osebe varovaním. Pre porovnanie, metaanalýza individuálnych údajov z piatich skúšaní HDF zistila pokles mortality o 16 % (HR 0,84; 95 % IS 0,74 až 0,95) [6]. Konsenzus správne uvádza, že údaje o hemoperfúzii neumožňujú záver o predĺžení života a že žiadne randomizované skúšanie nemalo prežívanie ako primárny ukazovateľ.</p>
<p><strong>Toxíny viazané na bielkoviny.</strong> V porovnaní 20 pacientov sa odstránenie indoxylsulfátu a p-krezylsulfátu pri dialýze so stredne priepustnou membránou a kolónou nelíšilo od HDF. Pri konvenčných stredných molekulách bola lepšia HDF [7]. Malý súbor nedokazuje rovnocennosť.</p>
<h2>Prečo niektoré toxíny membránou neprejdú</h2>
<p>Prestup látky cez dialyzačnú membránu závisí od jej veľkosti, náboja a väzby na bielkoviny. Malé molekuly, napríklad močovina, difundujú ľahko. S rastúcim polomerom molekuly difúzia klesá, preto sa pri stredných molekulách uplatňuje konvekcia, teda strhávanie látok prúdom vody cez membránu.</p>
<p>Osobitnú skupinu tvoria toxíny viazané na bielkoviny. Indoxylsulfát a p-krezylsulfát sú malé molekuly, ale v krvi sú z veľkej časti naviazané na albumín. Cez membránu prejde len ich voľná frakcia, ktorá sa priebežne dopĺňa z viazanej zásoby. Výsledkom je, že ich koncentrácia pred dialýzou zostáva vysoká aj pri dobrom Kt/V.</p>
<p>Sorbent pôsobí inak. Krv prechádza cez vrstvu guľôčok z polystyrén-divinylbenzénu a látky sa zachytávajú na ich povrchu podľa fyzikálno-chemickej afinity, nie podľa veľkosti pórov. Práve preto môže zachytiť aj časť látok viazaných na bielkoviny a zápalové mediátory. Z tej istej vlastnosti však vyplýva hlavné riziko: sorbent nerozlišuje medzi toxínom a liekom.</p>
<h2>Fenotypy a výber pacienta</h2>
<p>Konsenzus navrhuje vyberať pacientov podľa prevažujúceho profilu zadržiavaných látok, nie podľa ukazovateľov adekvátnosti. Rozlišuje zápalový fenotyp, fenotyp s príznakmi z toxínov viazaných na bielkoviny, fenotyp s prevahou stredných molekúl a neurokognitívny fenotyp [8]. Ide o návrh, ktorý nebol prospektívne overený.</p>
<p>Ako príklad premysleného výberu uvádza panel japonskú prax pri dialyzačnej amyloidóze: fenotypom je pacient na dlhodobej dialýze, podfenotypom pacient so syndrómom karpálneho tunela a endotypom pacient s doloženým ukladaním beta-2-mikroglobulínu. Práve posledná skupina má najsilnejší dôvod na liečbu zameranú na jeho odstraňovanie [1]. Tento postup sa zatiaľ nedá prenášať na iné indikácie.</p>
<h2>Ako čítať samotný konsenzus</h2>
<p>Autori sú vo svojich obmedzeniach nezvyčajne otvorení a čitateľ by ich mal poznať:</p>
<ul>
<li>Panelisti metódu sami pravidelne používajú. Pacienti v paneli neboli.</li>
<li>Protokol nebol registrovaný, hlasovanie nebolo anonymné a na prijatie stačila dvojtretinová väčšina. Presné percentá súhlasu sa nezaznamenali.</li>
<li>Sila dôkazov sa nehodnotila metódou GRADE, lebo kvalitné údaje chýbajú.</li>
<li>Konferenciu podporili grantom viaceré firmy vrátane výrobcu kolón Jafron Biomedical. Podľa vyhlásenia do textu nezasahovali.</li>
</ul>
<p>Nejde teda o klinické odporúčanie v prísnom zmysle. Panel to hovorí priamo: vytvoriť odporúčané postupy pre HAHD zatiaľ nie je možné. Hodnota dokumentu spočíva v tom, že budúce štúdie môžu používať rovnaké názvy, rovnakú preskripciu a rovnaké ukazovatele.</p>
<h2>Kde HAHD nie je prvou otázkou</h2>
<p>Pri troch z uvádzaných indikácií existuje liečba s lepšou oporou v dôkazoch a tú treba vyčerpať skôr.</p>
<ul>
<li><strong>Svrbenie:</strong> okrem optimalizácie dialýzy a fosfatémie prichádzajú do úvahy lokálna starostlivosť o pokožku a farmakologická liečba. Difelikefalín bol overený v randomizovanom skúšaní s validovanou škálou intenzity svrbenia, ktorú konsenzus odporúča používať aj v štúdiách HAHD [1].</li>
<li><strong>Syndróm nepokojných nôh:</strong> treba vylúčiť nedostatok železa, posúdiť lieky, ktoré príznaky zhoršujú, a zvážiť zavedenú liečbu.</li>
<li><strong>Sarkopénia a krehkosť:</strong> rozhodujúca je výživa a cvičenie vrátane cvičenia počas dialýzy. Pri krehkosti má zmysel aj cielený skríning, ktorému sa venuje <a href="article.php?slug=skala-klinickej-krehkosti-sila-stisku-ruky-skrining-dialyza">samostatný článok</a>.</li>
</ul>
<p>Ak sa tieto kroky preskočia, HAHD sa stane drahou náhradou za nevykonanú základnú starostlivosť.</p>
<h2>Čo by si malo stredisko ujasniť pred prvou kolónou</h2>
<ol>
<li>Má pacient optimalizovanú dialýzu vrátane možnosti HDF?</li>
<li>Aký príznak liečime, akou škálou ho meriame a kedy liečbu ukončíme, ak nepomôže?</li>
<li>Kto skontroluje lieky a presunie ich podanie?</li>
<li>Je výrobok určený na tento účel a kto ho uhradí? Konsenzus uvádza, že HA130 je schválená v Európskej únii a v Taliansku predražuje dialýzu o 20 až 50 %. Slovenskú úhradu sme neoverovali.</li>
<li>Budú sa výsledky zaznamenávať tak, aby z nich mal úžitok aj ďalší pacient?</li>
</ol>
<h2>Záver</h2>
<p>HAHD má rozumné biologické zdôvodnenie, prijateľnú krátkodobú bezpečnosť a sľubné údaje pri svrbení. Dôkaz o vplyve na prežívanie nemá. Konsenzus ju správne stavia do úlohy individuálnej liečby pri ťažkostiach, ktoré zostali po vyčerpaní overených možností, s vopred určeným cieľom a termínom prehodnotenia.</p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=hemoperfuzia-mco-membrana-kardiovaskularne-prihody">Hemoperfúzia, membrána MCO a kardiovaskulárne príhody</a></li>
<li><a href="article.php?slug=hemoperfuzia-ha130-pruritus-hemodialyza">Hemoperfúzia HA130 pri svrbení na hemodialýze</a></li>
</ul>
<h2>Zdroje</h2>
<ol>
<li><small><em>Thiago Reis, Vincenzo Cantaluppi, Marlies Ostermann, Alessandra Brendolan, Guang-Yan Cai, Laurent Juillard, Björn Meijers, Lynn Gomez, Huu Dung Nguyen, Gonzalo Ramírez-Guerrero, Matteo Floris, Rajasekara Chakravarthi, Jolanta Małyszko, Dimitris Petras, Gerasimos Bamihas, Xiaoqiang Ding, Ghada Ankawi, Mario Cozzolino, Faeq Husain-Syed, Anna Lorenzin, Francisco Maduell, Hongli Lin, Jonny Lau, Claudio Ronco. Hemoadsorption combined with hemodialysis (HAHD): a consensus statement from an international expert panel. Nephrology, dialysis, transplantation. 2026, 42(1), 160-175. <a href="https://doi.org/10.1093/ndt/gfag046" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfag046</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41773954/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Francisco Maduell, Victor Joaquin Escudero-Saiz, Elena Cuadrado-Payán, Maria Rodriguez-Garcia, Lida María Rodas, Néstor Fontseré, Maria Del Carmen Salgado, Gregori Casals, Nayra Rico, José Jesús Broseta. Comparing hemodialysis and hemodiafiltration performance with and without hemoadsorption. Clinical kidney journal. 2025, 18(5), sfaf146. <a href="https://doi.org/10.1093/ckj/sfaf146" target="_blank" rel="noopener noreferrer">DOI 10.1093/ckj/sfaf146</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40400788/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12093098/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Delong Zhao, Yuanda Wang, Yong Wang, Aili Jiang, Ning Cao, Yani He, Junxia Wang, Zhiyong Guo, Wenhu Liu, Wei Shi, Lirong Hao, Jinyu Li, Wenge Li, Caili Wang, Jianqin Wang, Hongli Lin, Wei Shi, Lihua Wang, Hongli Jiang, Guohua Ding, Yun Li, Wenbo Hu, Hua Yue, Jian Liu, Xiaoping Yang, Yibin Yang, Guohui Liu, Hong Li, Yuefei Xiao, Niansong Wang, Gengru Jiang, Guoying Ma, Jie Wang, Ying Li, Rongshan Li, Qian Li, Shiren Sun, Jundong Jiao, Chunsheng Xi, Guangyan Cai, Xuefeng Sun, Xiangmei Chen. Randomized Control Study on Hemoperfusion Combined with Hemodialysis versus Standard Hemodialysis: Effects on Middle-Molecular-Weight Toxins and Uremic Pruritus. Blood purification. 2022, 51(10), 812-822. <a href="https://doi.org/10.1159/000525225" target="_blank" rel="noopener noreferrer">DOI 10.1159/000525225</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35952629/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Wen-Hong Li, Yu-Min Yin, Hao Chen, Xiao-Dan Wang, He Yun, Hui Li, Jie Luo, Jin-Wen Wang. Curative effect of neutral macroporous resin hemoperfusion on treating hemodialysis patients with refractory uremic pruritus. Medicine. 2017, 96(12), e6160. <a href="https://doi.org/10.1097/MD.0000000000006160" target="_blank" rel="noopener noreferrer">DOI 10.1097/MD.0000000000006160</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/28328802/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC5371439/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Wendi Cheng, Yashuang Luo, Haiyin Wang, Xiaoxiao Qin, Xin Liu, Yuyan Fu, Claudio Ronco. Survival Outcomes of Hemoperfusion and Hemodialysis versus Hemodialysis in Patients with End-Stage Renal Disease: A Systematic Review and Meta-Analysis. Blood purification. 2022, 51(3), 213-225. <a href="https://doi.org/10.1159/000514187" target="_blank" rel="noopener noreferrer">DOI 10.1159/000514187</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33971651/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8985078/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Robin W M Vernooij, Carinna Hockham, Giovanni Strippoli, Suetonia Green, Jörgen Hegbrant, Andrew Davenport, Claudia Barth, Bernard Canaud, Mark Woodward, Peter J Blankestijn, Michiel L Bots, CONVINCE Scientific Committee, HDF Pooling Project Investigators. Haemodiafiltration versus haemodialysis for kidney failure: an individual patient data meta-analysis of randomised controlled trials. Lancet. 2024, S0140-6736(24)01859-2. <a href="https://doi.org/10.1016/S0140-6736(24)01859-2" target="_blank" rel="noopener noreferrer">DOI 10.1016/S0140-6736(24)01859-2</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39489903/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Gonzalo Ramírez-Guerrero, Cristian Pedreros-Rosales, María José Cáceres, Katherine Saravia, Alejandra Urizar, Armando Rojas, Thiago Reis, Hans Müller-Ortiz, Claudio Ronco. Comparable Efficacy of Medium Cut-Off Dialysis Plus HA130 Hemoadsorption and Postfilter Hemodiafiltration in Removing Protein-Bound Uremic Toxins. Kidney medicine. 2026, 8(7), 101389. <a href="https://doi.org/10.1016/j.xkme.2026.101389" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.xkme.2026.101389</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42375686/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13312152/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Gonzalo Ramírez-Guerrero, Cristian Pedreros-Rosales, Matteo Marcello, Claudio Ronco. Hemoadsorption/Hemodialysis: Rationale, Indications, and Practical Application. Contributions to nephrology. 2026, 201, 124-136. <a href="https://doi.org/10.1159/000552912" target="_blank" rel="noopener noreferrer">DOI 10.1159/000552912</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42721092/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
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
    'log_prefix' => 'add_hemoadsorpcia-s-hemodialyzou-hahd-medzinarodny-konsenzus_article',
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
