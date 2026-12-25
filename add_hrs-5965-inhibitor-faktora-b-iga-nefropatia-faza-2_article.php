<?php

/**
 * add_hrs-5965-inhibitor-faktora-b-iga-nefropatia-faza-2_article.php
 * Hlavný zdroj: PMID 43237248, doi 10.2215/CJN.0000001280.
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
    'title'        => 'HRS-5965 pri IgA nefropatii: ďalší perorálny inhibítor faktora B znížil proteinúriu v štúdii fázy 2',
    'slug'         => 'hrs-5965-inhibitor-faktora-b-iga-nefropatia-faza-2',
    'author'       => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top'       => 0,
    'excerpt'      => 'Pri dávke 75 mg dvakrát denne bol pomer bielkovín ku kreatinínu po 12 týždňoch o 37,8 % nižší ako pri placebe. Štúdia má 111 pacientov a vplyv na stratu funkcie obličiek nepreukázala.',
    'content'      => <<<'HTML'
<p>HRS-5965 je perorálny inhibítor faktora B, teda liek s rovnakým cieľom, aký má iptakopan. V čínskej multicentrickej štúdii fázy 2 znížil proteinúriu pri IgA nefropatii v závislosti od dávky. Po 12&nbsp;týždňoch bol pomer bielkovín ku kreatinínu v 24-hodinovom moči pri najvyššej dávke o 37,8&nbsp;% nižší ako pri placebe [1].</p>
<p>Výsledok treba čítať v dvoch rovinách. Potvrdzuje, že alternatívna cesta komplementu je pri IgA nefropatii použiteľným liečebným cieľom, a to druhou molekulou od iného výrobcu. O tom, či HRS-5965 oddiali zlyhanie obličiek, však nehovorí nič. Takú otázku si 24-týždňová štúdia so 111 randomizovanými pacientmi ani nemohla položiť.</p>
<figure>
<a href="img/hrs-5965-inhibitor-faktora-b-iga-nefropatia-faza-2.webp" rel="noopener noreferrer" target="_blank"><img src="img/hrs-5965-inhibitor-faktora-b-iga-nefropatia-faza-2.webp" alt="Prierez glomerulom s kapilárnymi kľučkami plnými červených krviniek, na okraji sa zhluky tyrkysových častíc rozpadajú na prach." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna k tlmeniu alternatívnej cesty komplementu v glomerule. Nejde o mikroskopickú snímku pacienta.</figcaption>
</figure>
<h2>Prečo práve faktor B</h2>
<p>IgA nefropatia sa zvyčajne opisuje ako sled na seba nadväzujúcich dejov: tvorba IgA1 s nedostatkom galaktózy, vznik protilátok, tvorba imunokomplexov a ich ukladanie v mezangiu. Poškodenie glomerulu potom závisí aj od toho, ako silno sa na uložených komplexoch aktivuje komplement.</p>
<p>Alternatívna cesta komplementu pritom nie je iba jednou z troch vstupných brán. Pôsobí ako zosilňovač. Faktor B je súčasťou jej C3-konvertázy, ktorá štiepi ďalšie molekuly C3 a uzatvára kladnú spätnú väzbu. Inhibícia faktora B preto zasahuje vysoko v kaskáde: tlmí vznik C3a aj tvorbu C5-konvertázy, a tým nepriamo aj C5a a terminálny komplex C5b-9. Klasickú a lektínovú cestu priamo neblokuje.</p>
<p>Inhibítory C5, napríklad ravulizumab, pôsobia nižšie. Zastavia terminálnu fázu, ukladanie fragmentov C3 však ponechávajú. Ktorý prístup je pri IgA nefropatii výhodnejší, zatiaľ nevieme, lebo priame porovnanie chýba.</p>
<h2>Čo sa o HRS-5965 vedelo pred touto štúdiou</h2>
<p>Prvé podanie človeku sa skúmalo u 82 účastníkov vrátane 16&nbsp;osôb v časti venovanej ťažkej poruche funkcie obličiek. Liek sa rýchlo vstrebával, jeho farmakokinetika nebola lineárna a aktivitu alternatívnej cesty tlmil o viac ako 80&nbsp;%, kým placebo o menej ako 20&nbsp;% [2]. Nelineárna farmakokinetika je praktický detail: zdvojnásobenie dávky nemusí znamenať zdvojnásobenie expozície, takže dávku nemožno odvodiť jednoduchým prepočtom.</p>
<p>Druhou skúšanou chorobou je paroxyzmálna nočná hemoglobinúria. V otvorenej randomizovanej štúdii s 26&nbsp;pacientmi stúpol hemoglobín za 12&nbsp;týždňov v priemere o 37,6&nbsp;g/l pri dávke 50&nbsp;mg a o 37,7&nbsp;g/l pri dávke 75&nbsp;mg dvakrát denne [3]. Pri hemolýze tak obe dávky pôsobili prakticky rovnako. Pri IgA nefropatii sa medzi nimi rozdiel v bodovom odhade ukázal, hoci štúdia dávky navzájom neporovnávala.</p>
<h2>Usporiadanie štúdie</h2>
<p>Štúdia mala dve časti. Do prvej zaradili dospelých s primárnou IgA nefropatiou po najmenej 12&nbsp;týždňoch optimalizovanej blokády renínovo-angiotenzínového systému. Randomizovali ich v pomere 1 : 2 : 2 : 2 na HRS-5965 v dávke 25, 50 alebo 75&nbsp;mg dvakrát denne, alebo na placebo. Liečba trvala 24&nbsp;týždňov a bola dvojito zaslepená [1].</p>
<p>Primárnym ukazovateľom bol pomer hodnoty po 12&nbsp;týždňoch k východiskovej hodnote pomeru bielkovín ku kreatinínu v 24-hodinovom moči (UPCR). Druhá, otvorená časť bez kontrolnej skupiny skúšala dávku 150&nbsp;mg raz denne u 12&nbsp;pacientov.</p>
<p>Randomizačný pomer má dôsledok, ktorý sa v súhrnoch ľahko prehliadne. Pri 111&nbsp;pacientoch vychádza na najnižšiu dávku približne 16&nbsp;osôb a na každú z ostatných skupín približne 32. Ide o náš prepočet z publikovaného pomeru, presné počty abstrakt neuvádza. Odhady účinku sa teda opierajú o malé skupiny.</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Zmena UPCR po 12&nbsp;týždňoch oproti placebu" tabindex="0"><table>
<caption>Zmena pomeru bielkovín ku kreatinínu v 24-hodinovom moči po 12&nbsp;týždňoch</caption>
<thead><tr><th scope="col">Dávka HRS-5965</th><th scope="col">Rozdiel oproti placebu</th><th scope="col">95&nbsp;% interval spoľahlivosti</th><th scope="col">Hodnota p</th></tr></thead>
<tbody>
<tr><th scope="row">25&nbsp;mg dvakrát denne</th><td>pokles o 25,6&nbsp;%</td><td>0,1 až 44,6&nbsp;%</td><td>0,05</td></tr>
<tr><th scope="row">50&nbsp;mg dvakrát denne</th><td>pokles o 28,7&nbsp;%</td><td>9,8 až 43,6&nbsp;%</td><td>0,01</td></tr>
<tr><th scope="row">75&nbsp;mg dvakrát denne</th><td>pokles o 37,8&nbsp;%</td><td>21,0 až 51,0&nbsp;%</td><td>menej ako 0,001</td></tr>
</tbody></table></div>
<p>Najpresvedčivejší je výsledok najvyššej dávky. Pri 25&nbsp;mg sa interval spoľahlivosti prakticky dotýka nuly, takže o účinku tejto dávky možno pochybovať. Intervaly všetkých troch dávok sa zároveň široko prekrývajú. Trend smerom k vyššej dávke je zreteľný, údaje však nedokazujú, že 75&nbsp;mg je lepších ako 50&nbsp;mg.</p>
<p>Pokles proteinúrie pretrvával počas celých 24&nbsp;týždňov a eGFR zostala podľa autorov stabilná. Číselné hodnoty eGFR abstrakt neuvádza. Aktivita alternatívnej cesty klesala v závislosti od dávky a útlm bol trvalý [1].</p>
<p>V druhej časti klesol UPCR po 12&nbsp;týždňoch o 28,7&nbsp;% oproti východiskovej hodnote. Toto číslo sa nesmie porovnávať s tabuľkou vyššie. Tam ide o rozdiel oproti placebu, tu o zmenu v skupine bez kontroly, ktorá zahŕňa aj prirodzené kolísanie proteinúrie a vplyv samotnej účasti v štúdii.</p>
<h2>Porovnanie s iptakopanom a ravulizumabom</h2>
<p>Iptakopan prešiel rovnakou cestou o niekoľko rokov skôr. V štúdii fázy 2 znížil pri dávke 200&nbsp;mg dvakrát denne UPCR po troch mesiacoch o 23&nbsp;% s 80&nbsp;% intervalom spoľahlivosti 8 až 34&nbsp;% [4]. V štúdii fázy 3 APPLAUSE-IgAN bol UPCR po deviatich mesiacoch o 38,3&nbsp;% nižší ako pri placebe (95&nbsp;% IS 26,0 až 48,6&nbsp;%) [5].</p>
<p>Lákavo pôsobí porovnanie 37,8&nbsp;% s 23&nbsp;%, no neobstojí. Štúdie sa líšili vstupnou proteinúriou, zložením pacientov aj štatistickým modelom a jedna z nich uvádza 80&nbsp;% interval spoľahlivosti. Poučný je skôr vývoj účinku samotného iptakopanu: tri mesiace nemusia stačiť na to, aby sa ukázal celý antiproteinurický účinok.</p>
<div class="table-responsive" role="region" aria-label="Inhibícia komplementu pri IgA nefropatii v randomizovaných štúdiách" tabindex="0"><table>
<caption>Inhibícia komplementu pri IgA nefropatii v randomizovaných štúdiách (nepriame porovnanie, údaje nemožno navzájom odpočítavať)</caption>
<thead><tr><th scope="col">Liek a štúdia</th><th scope="col">Cieľ</th><th scope="col">Počet pacientov</th><th scope="col">Rozdiel v proteinúrii oproti placebu</th><th scope="col">Dôkaz o eGFR</th></tr></thead>
<tbody>
<tr><th scope="row">HRS-5965, fáza 2</th><td>faktor B</td><td>111 randomizovaných</td><td>37,8&nbsp;% po 12&nbsp;týždňoch pri 75&nbsp;mg</td><td>nie je</td></tr>
<tr><th scope="row">Iptakopan, fáza 3</th><td>faktor B</td><td>477 v konečnej analýze</td><td>38,3&nbsp;% po 9&nbsp;mesiacoch</td><td>pomalší pokles o 3,02&nbsp;ml/min/1,73 m² za rok</td></tr>
<tr><th scope="row">Ravulizumab, fáza 3, priebežná analýza</th><td>C5</td><td>352 v priebežnej analýze</td><td>43,4&nbsp;% po 34&nbsp;týždňoch</td><td>v priebežnej analýze nehodnotený ako primárny ukazovateľ</td></tr>
</tbody></table></div>
<p>Rozhodujúci údaj o skupine priniesla až konečná analýza APPLAUSE-IgAN. Ročný pokles eGFR bol 3,10&nbsp;ml/min/1,73 m² pri iptakopane a 6,12&nbsp;ml/min/1,73 m² pri placebe. Kombinovaný obličkový ukazovateľ sa vyskytol u 21,4&nbsp;% oproti 33,5&nbsp;% pacientov (HR 0,57; 95&nbsp;% IS 0,40 až 0,81) [6]. V predĺženom sledovaní sa spomalenie udržalo až 48&nbsp;mesiacov a po prechode z placeba na iptakopan sa pokles eGFR zmiernil aj v pôvodnej kontrolnej skupine [7]. To už však nebolo randomizované porovnanie.</p>
<p>Ravulizumab, protilátka proti C5, znížil v priebežnej analýze štúdie fázy 3 UPCR po 34&nbsp;týždňoch o 43,4&nbsp;% oproti placebu (99&nbsp;% IS 30,1 až 54,2&nbsp;%) [8]. Výsledky iptakopanu a ravulizumabu podporujú význam komplementu ako cieľa. Na HRS-5965 ich však nemožno automaticky preniesť: každá molekula má vlastnú farmakokinetiku, selektivitu aj bezpečnosť.</p>
<h2>Čo znamená pokles proteinúrie o tretinu</h2>
<p>Proteinúria je pri IgA nefropatii náhradný ukazovateľ s lepšou oporou než pri mnohých iných chorobách obličiek. Analýza 13 kontrolovaných štúdií ukázala súvislosť medzi vplyvom liečby na proteinúriu a vplyvom na zdvojnásobenie kreatinínu, zlyhanie obličiek alebo úmrtie [9]. Metaanalýza individuálnych údajov 1 037&nbsp;pacientov z 12 randomizovaných štúdií odhadla, že pozorovaný pokles proteinúrie približne o 30&nbsp;% oproti kontrole dáva aspoň 90&nbsp;% pravdepodobnosť priaznivého vplyvu na sklon eGFR [10].</p>
<p>Podľa tohto meradla je výsledok dávky 75&nbsp;mg sľubný. Treba však dodať, čo k nemu patrí. Autori metaanalýzy upozornili na malé štúdie a veľmi široké intervaly dôveryhodnosti. Nenulový prínos navyše neznamená klinicky významný prínos. A dolná hranica intervalu spoľahlivosti pri dávke 75&nbsp;mg je 21&nbsp;%, teda pod uvedenou hranicou.</p>
<p>Naliehavosť účinnej liečby dokladá britský register zriedkavých chorôb obličiek. Medián prežívania obličiek bol 11,4&nbsp;roka a do desiatich rokov dospelo k zlyhaniu obličiek približne 20&nbsp;% pacientov s časovo spriemerovanou proteinúriou pod 0,44&nbsp;g/g [11]. Ani nízka proteinúria teda neznamená nízke celoživotné riziko.</p>
<h2>Miesto v dnešnej liečbe</h2>
<p>Odporúčanie KDIGO z roku 2025 stavia liečbu IgA nefropatie na dvoch pilieroch. Prvým je obmedzenie tvorby patogénneho IgA a imunokomplexov, druhým liečba následkov už vzniknutej straty nefrónov. Cieľom je proteinúria pod 0,5 g denne, ideálne pod 0,3 g denne, a stabilná eGFR [12].</p>
<p>Inhibítor faktora B do tejto schémy nezapadá celkom jednoznačne. Tvorbu IgA neovplyvňuje, no nie je ani všeobecnou nefroprotektívnou liečbou. Tlmí zápal, ktorý uložené imunokomplexy vyvolávajú. Z mechanizmu účinku vyplýva hypotéza, že by mohol dopĺňať liečbu zacielenú na tvorbu IgA. Prospech z kombinácie však táto štúdia neskúmala.</p>
<p>Nejasné zostáva aj to, ako by HRS-5965 pôsobil u pacientov, ktorí už užívajú inhibítor SGLT2, sparsentan alebo cielený budezonid. Abstrakt uvádza ako povinnú základnú liečbu iba blokádu renínovo-angiotenzínového systému.</p>
<h2>Bezpečnosť: porovnateľná s placebom, ale za krátky čas</h2>
<p>Výskyt nežiaducich udalostí bol pri HRS-5965 a placebe porovnateľný a v randomizovanej časti boli všetky mierne alebo stredne závažné [1]. Pri lieku s týmto mechanizmom to nestačí na upokojenie. Najdôležitejším rizikom inhibície komplementu sú infekcie opuzdrenými baktériami, najmä meningokokom a pneumokokom. Sú zriedkavé a závažné, takže malá krátka štúdia ich nemusí zachytiť.</p>
<p>Skúsenosť s iptakopanom je v tomto smere poučná. Priebežná analýza fázy 3 zvýšené riziko infekcií nezaznamenala [5]. Po 24&nbsp;mesiacoch sa závažné infekcie vyskytli u 6,7&nbsp;% pacientov liečených iptakopanom a u 2,1&nbsp;% pacientov s placebom [6]. Rozdiel sa ukázal až pri dlhšom sledovaní väčšieho počtu osôb. To isté môže platiť pre HRS-5965.</p>
<p>Pri ravulizumabe sa v priebežnej analýze fázy 3 nevyskytla meningokoková infekcia ani úmrtie a závažných nežiaducich udalostí bolo menej ako pri placebe, 4,6&nbsp;% oproti 9,0&nbsp;% [8]. Ani tento údaj sa nedá preniesť na inhibítor faktora B. Lieky zasahujú inú časť kaskády a sledovanie sa ešte neskončilo.</p>
<p>Z pohľadu praxe platí, že očkovanie proti opuzdreným baktériám, poučenie o príznakoch závažnej infekcie a dostupnosť rýchleho vyšetrenia patria k liečbe inhibítormi komplementu bez ohľadu na to, či skúšobný program nejakú infekciu zachytil. Konkrétne požiadavky pri HRS-5965 určí až registračná dokumentácia, ak liek k registrácii dospeje.</p>
<h2>Koho sa výsledok netýka</h2>
<p>Pacienti s pokročilou chorobou obličiek, dialyzovaní pacienti a príjemcovia transplantovanej obličky s recidívou IgA nefropatie sú skupiny, pri ktorých by nefrológ odpoveď veľmi potreboval. Abstrakt o nich nehovorí. Štúdia prvého podania človeku síce mala otvorenú časť s jednorazovou dávkou pri ťažkej poruche funkcie obličiek [2], tá však slúžila na posúdenie farmakokinetiky, nie účinnosti.</p>
<p>Opatrnosť je namieste aj pri rýchlo progredujúcej glomerulonefritíde s polmesiačikmi a pri nefrotickom syndróme. KDIGO tieto situácie vyčleňuje osobitne a konštatuje, že pre ne chýbajú veľké klinické štúdie [12]. Inhibícia faktora B v nich zostáva hypotézou.</p>
<h2>Ako čítať hodnotu p = 0,05 pri najnižšej dávke</h2>
<p>Výsledok dávky 25&nbsp;mg je dobrým príkladom toho, prečo sa nemožno riadiť iba hranicou významnosti. Bodový odhad 25,6&nbsp;% by sám osebe pôsobil ako klinicky zaujímavý účinok. Interval spoľahlivosti od 0,1 do 44,6&nbsp;% však hovorí, že údaje sú zlučiteľné s takmer nulovým aj s veľmi výrazným účinkom. Najmenšia skupina v štúdii mala asi polovičný počet pacientov oproti ostatným, takže neistota je tu najväčšia. Záver, že dávka 25&nbsp;mg „funguje“, by bol rovnako predčasný ako záver, že nefunguje.</p>
<p>Pre voľbu dávky do fázy 3 je podstatnejší celkový tvar závislosti: s rastúcou dávkou rástol útlm alternatívnej cesty aj pokles proteinúrie. Zhoda farmakodynamického a klinického ukazovateľa zvyšuje dôveryhodnosť biologického účinku, hoci nenahrádza dôkaz o ochrane obličiek.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Štúdia je malá a jednotlivé dávkové skupiny ešte menšie. Odhady sú preto nepresné.</li>
<li>Primárny ukazovateľ je náhradný a hodnotil sa po 12&nbsp;týždňoch. Vplyv na sklon eGFR ani na zlyhanie obličiek sa neskúmal.</li>
<li>Všetky uvedené pracoviská sú v Číne. IgA nefropatia má v populáciách východnej Ázie čiastočne odlišný priebeh a prenos na európskych pacientov si vyžaduje samostatné overenie.</li>
<li>Časť autorov sú zamestnanci výrobcu Jiangsu Hengrui Pharmaceuticals.</li>
<li>Pri príprave článku bol dostupný iba abstrakt. Východiskovú proteinúriu, eGFR, podiel pacientov liečených inhibítorom SGLT2, výskyt infekcií ani spôsob korekcie na viacnásobné porovnávanie sme preto nemohli posúdiť.</li>
</ul>
<h2>Čo bude nasledovať</h2>
<p>V registri ClinicalTrials.gov je štúdia fázy 3 s HRS-5965 pri primárnej IgA nefropatii (NCT07014826). Uvádza 389 účastníkov, ukončený nábor a dva primárne ukazovatele: zmenu UPCR a celkový ročný sklon eGFR. Dokončenie zberu údajov k primárnemu ukazovateľu sa plánuje na október 2027. Práve sklon eGFR rozhodne, či sa HRS-5965 zaradí vedľa iptakopanu.</p>
<h2>Záver pre prax</h2>
<p>HRS-5965 je zatiaľ skúšaný liek a pre dnešné rozhodovanie v ambulancii výsledok nič nemení. Jeho hodnota spočíva v potvrdení cieľa. Druhá molekula, ktorá inhibuje faktor B, znižuje proteinúriu v podobnom rozsahu ako prvá, a tým klesá pravdepodobnosť, že išlo o náhodný alebo pre jednu látku špecifický jav. Pri pacientovi s pretrvávajúcou proteinúriou má dnes zmysel overiť, či využíva dostupné možnosti s dôkazom o ochrane funkcie obličiek, a zvážiť účasť v klinickom skúšaní.</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><em>Jicheng Lv, Yan Zha, Shuxin Liu, Dongwen Zheng, Xiaowei Li, Rui Yan, Zengyan Li, Yinan Li, Deguang Wang, Hong Wang, Jiangang Wang, Hong Jiang, Deqiong Xie, Yu Xie, Yanning Zhang, Jie Li, Jing Yang, Lin Yang, Huaying Pei, Yanfang Zou, Kaiyun Zhang, Chang Shu, Rong Huang, Liuchao Zhang, Hong Zhang. Efficacy and Safety of HRS-5965 in Patients with Primary IgAN: Multicenter, Randomized, Double-Blind, Placebo-Controlled, Parallel-Group Phase 2 Trial. Clinical journal of the American Society of Nephrology. 2026, publikované elektronicky pred zaradením do čísla. <a href="https://doi.org/10.2215/CJN.0000001280" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.2215/CJN.0000001280</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/43237248/" target="_blank" rel="noopener noreferrer">PubMed 43237248</a>.</em></li>
<li><em>Yi Xu, Fen Tian, Hong Ren, Xian Yu, Xiaoyu Chen, Kun Ye, Feifei Sun, Lin Fang, Yuan Li, Rongxin Ban, Xin Jiang, Chenjing Wang, Yaping Ma, Fu Kuang, Xin Li, Zhigao Zhang, Chaobaihui Ye, Min Hu, Feng He, Chang Shu, Yanfang Zou, Rong Huang, Kai Shen, Guangqun Xing, Yu Cao. HRS-5965, a small-molecule factor B inhibitor, in healthy participants and participants with renal insufficiency: A first-in-human, phase 1 trial. Med. 2025;6(8):100698. <a href="https://doi.org/10.1016/j.medj.2025.100698" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.medj.2025.100698</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/40378845/" target="_blank" rel="noopener noreferrer">PubMed 40378845</a>.</em></li>
<li><em>Li Zhang, Ziwei Liu, Xin Zhao, Bin Hu, Rong Huang, Chang Shu, Fengkui Zhang, Bing Han. Efficacy and safety of HRS-5965 monotherapy in complement inhibitor-naïve patients with paroxysmal nocturnal haemoglobinuria. British journal of haematology. 2025;207(2):571-581. <a href="https://doi.org/10.1111/bjh.20230" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1111/bjh.20230</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/40589217/" target="_blank" rel="noopener noreferrer">PubMed 40589217</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12378936/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Hong Zhang, Dana V Rizk, Vlado Perkovic, Bart Maes, Naoki Kashihara, Brad Rovin, Hernán Trimarchi, Ben Sprangers, Matthias Meier, Dmitrij Kollins, Olympia Papachristofi, Julie Milojevic, Guido Junge, Prasanna Kumar Nidamarthy, Alan Charney, Jonathan Barratt. Results of a randomized double-blind placebo-controlled Phase 2 study propose iptacopan as an alternative complement pathway inhibitor for IgA nephropathy. Kidney international. 2024;105(1):189-199. <a href="https://doi.org/10.1016/j.kint.2023.09.027" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.kint.2023.09.027</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/37914086/" target="_blank" rel="noopener noreferrer">PubMed 37914086</a>.</em></li>
<li><em>Vlado Perkovic, Jonathan Barratt, Brad Rovin, Naoki Kashihara, Bart Maes, Hong Zhang, Hernán Trimarchi, Dmitrij Kollins, Olympia Papachristofi, Severina Jacinto-Sanders, Tobias Merkel, Nicolas Guerard, Ronny Renfurm, Thomas Hach, Dana V Rizk, APPLAUSE-IgAN Investigators. Alternative Complement Pathway Inhibition with Iptacopan in IgA Nephropathy. The New England journal of medicine. 2025;392(6):531-543. <a href="https://doi.org/10.1056/NEJMoa2410316" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1056/NEJMoa2410316</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/39453772/" target="_blank" rel="noopener noreferrer">PubMed 39453772</a>.</em></li>
<li><em>Jonathan Barratt, Necmi Eren, Naoki Kashihara, Bart Maes, Dana V Rizk, Brad Rovin, Hernán Trimarchi, Hong Zhang, Weiming Wang, Ismail Kocyigit, Chuanming Hao, Vladimir Tesař, Kenan Turgutalp, Li Yang, Guangqun Xing, Valter Duro Garcia, Seung Hyeok Han, Wanhong Lu, Antonio Pisani, Julia Weinmann-Menke, Frank Eitner, Nicolas Guerard, Dmytro Butylin, Luca Monaco, Emil Scosyrev, Annabel Magirr, Ronny Renfurm, Thomas Hach, Vlado Perkovic, APPLAUSE-IgAN Study Group. Iptacopan in IgA Nephropathy - Final 24-Month Data. The New England journal of medicine. 2026;395(5):465-477. <a href="https://doi.org/10.1056/NEJMoa2600743" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1056/NEJMoa2600743</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/41910396/" target="_blank" rel="noopener noreferrer">PubMed 41910396</a>.</em></li>
<li><em>Brad H Rovin, Hernán Trimarchi, Bart Maes, Vlado Perkovic, Naoki Kashihara, Hong Zhang, Jonathan Barratt, Hong Cheng, Hajeong Lee, Sang Ho Lee, Soo Kun Lim, Sree Bhushan Raju, Bancha Satirapoj, Nurhan Seyahi, Ya-Chung Tian, Chien Hsing Wu, Zu-Ying Xiong, Hui Xue, Seow Yeing Yee, Katarina Petrovic-Bulatovic, Zenab Attari, Dmytro Butylin, Severina Jacinto-Sanders, Mark Pletscher, Annabel Magirr, Ronny Renfurm, Thomas Hach, Dana V Rizk. Long-term efficacy and safety for the complement factor B inhibitor iptacopan in IgA nephropathy. Kidney international. 2026, publikované elektronicky pred zaradením do čísla. <a href="https://doi.org/10.1016/j.kint.2026.09.017" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.kint.2026.09.017</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/42909451/" target="_blank" rel="noopener noreferrer">PubMed 42909451</a>.</em></li>
<li><em>Jonathan Barratt, Youssef M K Farag, Kara Rice, Tobin J Cammett, Lesley A Inker, Hernán Trimarchi, Annette Bruchfeld, Hiddo J L Heerspink, Adrian Liew, Kevin Carroll, Hong Zhang, Sayna Norouzi, Shuang Hou, Sehoon Park, Miguel Ángel Pérez Valdivia, Jai Radhakrishnan, Yusuke Suzuki, Bonnie Schneider, John Marsala, Cynthia Carrillo-Infante, Stephen L Lake, Ajay K Singh, Stephen Nolan, Richard A Lafayette, I CAN Trial Group. Ravulizumab in IgA Nephropathy - Interim Analysis of a Phase 3 Trial. The New England journal of medicine. 2026;395(19):1921-1931. <a href="https://doi.org/10.1056/NEJMoa2607544" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1056/NEJMoa2607544</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/42912700/" target="_blank" rel="noopener noreferrer">PubMed 42912700</a>.</em></li>
<li><em>Aliza Thompson, Kevin Carroll, Lesley A Inker, Jürgen Floege, Vlado Perkovic, Sonia Boyer-Suavet, Rupert W Major, Judith I Schimpf, Jonathan Barratt, Daniel C Cattran, Barbara S Gillespie, Annamaria Kausz, Alex W Mercer, Heather N Reich, Brad H Rovin, Melissa West, Patrick H Nachman. Proteinuria Reduction as a Surrogate End Point in Trials of IgA Nephropathy. Clinical journal of the American Society of Nephrology. 2019;14(3):469-481. <a href="https://doi.org/10.2215/CJN.08600718" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.2215/CJN.08600718</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/30635299/" target="_blank" rel="noopener noreferrer">PubMed 30635299</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC6419287/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Lesley A Inker, Hiddo J L Heerspink, Hocine Tighiouart, Juhi Chaudhari, Shiyuan Miao, Ulysses Diva, Alex Mercer, Gerald B Appel, James V Donadio, Jürgen Floege, Philip K T Li, Bart D Maes, Francesco Locatelli, Manuel Praga, Francesco P Schena, Andrew S Levey, Tom Greene. Association of Treatment Effects on Early Change in Urine Protein and Treatment Effects on GFR Slope in IgA Nephropathy: An Individual Participant Meta-analysis. American journal of kidney diseases. 2021;78(3):340-349.e1. <a href="https://doi.org/10.1053/j.ajkd.2021.03.007" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1053/j.ajkd.2021.03.007</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/33775708/" target="_blank" rel="noopener noreferrer">PubMed 33775708</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8384669/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>David Pitcher, Fiona Braddon, Bruce Hendry, Alex Mercer, Kate Osmaston, Moin A Saleem, Retha Steenkamp, Katie Wong, A Neil Turner, Kaijun Wang, Daniel P Gale, Jonathan Barratt. Long-Term Outcomes in IgA Nephropathy. Clinical journal of the American Society of Nephrology. 2023;18(6):727-738. <a href="https://doi.org/10.2215/CJN.0000000000000135" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.2215/CJN.0000000000000135</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/37055195/" target="_blank" rel="noopener noreferrer">PubMed 37055195</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10278810/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Jürgen Floege, Jonathan Barratt, H Terence Cook, Irene L Noronha, Heather N Reich, Yusuke Suzuki, Sydney C W Tang, Hernán Trimarchi, Ethan M Balk, Craig E Gordon, Gaelen P Adam, Marcello A Tonelli, Amy Earley, Brad H Rovin. Executive summary of the KDIGO 2025 Clinical Practice Guideline for the Management of Immunoglobulin A Nephropathy (IgAN) and Immunoglobulin A Vasculitis (IgAV). Kidney international. 2025;108(4):548-554. <a href="https://doi.org/10.1016/j.kint.2025.04.003" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.kint.2025.04.003</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/40975525/" target="_blank" rel="noopener noreferrer">PubMed 40975525</a>.</em></li>
</ol>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=iptakopan-iga-nefropatia-applause-igan-24-mesiacov">Iptakopan spomaľuje pokles funkcie obličiek pri IgA nefropatii: konečné 24-mesačné výsledky štúdie APPLAUSE-IgAN</a></li>
<li><a href="article.php?slug=asn-2026-iga-nefropatia-komplement-klinicka-prax">ASN 2026: IgA nefropatia, komplement a hranice zmeny klinickej praxe</a></li>
<li><a href="article.php?slug=iga-nefropatia-kdigo-2025-kdoqi">IgA nefropatia podľa KDIGO 2025 a KDOQI US Commentary: od biopsie po cielenejšiu liečbu</a></li>
<li><a href="article.php?slug=komplement-oblicky-iga-nefropatia-inhibicia-klinik">Komplement v nefrológii: diagnostika, infekčné riziko a cielená inhibícia pri IgA nefropatii</a></li>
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
    'log_prefix' => 'add_hrs-5965-inhibitor-faktora-b-iga-nefropatia-faza-2_article',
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
