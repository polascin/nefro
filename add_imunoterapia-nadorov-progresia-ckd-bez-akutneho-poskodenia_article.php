<?php

/**
 * add_imunoterapia-nadorov-progresia-ckd-bez-akutneho-poskodenia_article.php
 * Hlavný zdroj: PMID 43240940, doi 10.1136/jitc-2026-016432.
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
    'title'        => 'Po imunoterapii nádorov sa CKD často zhoršuje aj bez zachyteného akútneho poškodenia obličiek',
    'slug'         => 'imunoterapia-nadorov-progresia-ckd-bez-akutneho-poskodenia',
    'author'       => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top'       => 0,
    'excerpt'      => 'V kohorte 17 718 pacientov liečených inhibítormi kontrolných bodov splnilo kritériá progresívnej CKD 15,4 % sledovaných päť rokov. Väčšina nemala predtým AKI a nefrológ pravidelne sledoval iba pätinu.',
    'content'      => <<<'HTML'
<p>Akútna intersticiálna nefritída po inhibítoroch imunitných kontrolných bodov je dobre známa komplikácia. Menej sa vie, čo sa s obličkami deje po rokoch, keď pacient nádor prežije. Kohorta z dvoch bostonských onkologických centier ukazuje, že trvalý pokles filtrácie je častý a že v 59&nbsp;% prípadov mu nepredchádzala zachytená epizóda akútneho poškodenia obličiek (AKI) [1].</p>
<p>Zo štúdie nevyplýva, že za pokles zodpovedá samotná imunoterapia. Autori to hovoria otvorene a väčšina kohorty nemala kontrolnú skupinu. Pre nefrológa je však dôležitý aj druhý výsledok, ktorý na otázke príčiny nezávisí: z pacientov s progresívnou chronickou chorobou obličiek (CKD), ktorí prežili päť rokov, malo pravidelnú nefrologickú starostlivosť iba 20&nbsp;%.</p>
<figure>
<a href="img/imunoterapia-nadorov-progresia-ckd-bez-akutneho-poskodenia.webp" rel="noopener noreferrer" target="_blank"><img src="img/imunoterapia-nadorov-progresia-ckd-bez-akutneho-poskodenia.webp" alt="Dve obličky v pozdĺžnom reze, medzi nimi prúdia svietiace lymfocyty, pravá oblička je popretkávaná sieťou jazvovitého tkaniva." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna k dlhodobým zmenám obličiek po imunoterapii. Nejde o snímku pacienta.</figcaption>
</figure>
<h2>Najprv menovateľ: 25 397 alebo 17 718&nbsp;pacientov</h2>
<p>Abstrakt uvádza 25 397&nbsp;pacientov, ktorí začali liečbu inhibítormi kontrolných bodov. Toto číslo prevzali aj súhrny štúdie. Plný text však spresňuje, že po vylúčeniach sa analyzovalo <strong>17 718&nbsp;pacientov</strong>. Vypadli najmä osoby bez dostupných laboratórnych údajov, bez kontrolného kreatinínu, s už prítomným zlyhaním obličiek a účastníci zaslepených štúdií s neznámou liečbou [1].</p>
<p>Druhá nejasnosť je drobnejšia. Primárny ukazovateľ dosiahlo 1 110&nbsp;pacientov, z nich 450 (41&nbsp;%) malo AKI pred progresiou alebo súčasne s ňou a 650 (59&nbsp;%) nie. Súčet je 1 100, desať pacientov chýba. Na závere to nič nemení, no pri citovaní absolútnych počtov treba o rozdiele vedieť.</p>
<h2>Koho a ako autori sledovali</h2>
<p>Išlo o dospelých, ktorí dostali prvú dávku od júla 2010 do marca 2024, so sledovaním do augusta 2025. Priemerný vek bol 65&nbsp;rokov, ženy tvorili 47&nbsp;% a priemerná východisková eGFR bola 85&nbsp;ml/min/1,73 m². Najčastejšie išlo o nádory hrudníka (28&nbsp;%), kože vrátane melanómu (16&nbsp;%) a tráviaceho traktu (15&nbsp;%). Inhibítor PD-1 dostávalo 70&nbsp;% pacientov, kombinovanú imunoterapiu 12&nbsp;% [1].</p>
<p>Progresívnu CKD definovali ako prvú z týchto udalostí, vždy s trvaním aspoň 90&nbsp;dní:</p>
<ul>
<li>novovzniknutá CKD: pokles eGFR o viac ako 25&nbsp;% na hodnotu pod 60&nbsp;ml/min/1,73 m²,</li>
<li>progresia už prítomnej CKD: pokles eGFR o viac ako 30&nbsp;%,</li>
<li>zlyhanie obličiek: eGFR pod 10&nbsp;ml/min/1,73 m², dialýza alebo transplantácia.</li>
</ul>
<p>Definícia je prísnejšia než samotné prekročenie hranice 60&nbsp;ml/min/1,73 m². Pokles o 30&nbsp;% má navyše overený vzťah k tvrdému výsledku: v metaanalýze 35 kohort bolo pri východiskovej eGFR pod 60&nbsp;ml/min/1,73 m² riziko zlyhania obličiek po poklese o 30&nbsp;% viac ako päťnásobné (HR 5,4; 95&nbsp;% IS 4,5 až 6,4) [2].</p>
<h2>Čo znamená 15 a 19 percent</h2>
<p>Kritériá splnilo 15,4&nbsp;% pacientov sledovaných päť rokov a 19,2&nbsp;% pacientov sledovaných desať rokov. Medián času od prvej dávky bol 442&nbsp;dní, polovica udalostí nastala medzi 203. a 840. dňom. Prevažovala novovzniknutá CKD. Medzi pacientmi s diabetom sledovanými päť rokov bol podiel 27,1&nbsp;% [1].</p>
<p>Tieto percentá treba čítať pozorne. Menovateľom sú vždy iba pacienti, ktorí sa daného roku dožili a naďalej chodili na laboratórne kontroly. Nejde teda o kumulatívnu incidenciu v celej kohorte. Číslo odpovedá na otázku, aký podiel dlhodobo prežívajúcich má progresívnu CKD. Neodpovedá na otázku, aké riziko má pacient v deň, keď imunoterapiu začína. Na tú by bol potrebný odhad, ktorý počíta so smrťou ako konkurenčnou udalosťou v celej vstupnej populácii.</p>
<h2>Ak nebolo AKI, čo sa stalo</h2>
<p>Doterajší výskum sa sústredil na akútnu fázu. Medzinárodná štúdia 429&nbsp;pacientov s AKI po imunoterapii opísala medián nástupu 16&nbsp;týždňov, tubulointersticiálnu nefritídu u 82,7&nbsp;% bioptovaných a zotavenie funkcie u 64,3&nbsp;% pacientov [3]. V skoršej multicentrickej práci sa funkcia úplne upravila iba u 40&nbsp;% a čiastočne u ďalších 45&nbsp;% [4]. Metaanalýza uvádza, že po AKI spojenom s imunoterapiou prešlo do CKD 32&nbsp;% pacientov [5].</p>
<p>Cesta od AKI k CKD teda existuje. V novej kohorte však vysvetľuje menšinu prípadov. Autori ponúkajú dve hypotézy. Buď prebieha tlmený intersticiálny zápal, ktorý kreatinín nezdvihne natoľko, aby splnil kritériá AKI, no zanechá jazvy, alebo má chronické poškodenie iný mechanizmus. Biopsie, ktoré by medzi nimi rozhodli, k dispozícii nie sú.</p>
<p>Musíme počítať aj s menej exotickými vysvetleniami:</p>
<ul>
<li><strong>Nezachytené AKI.</strong> Vyšetrenia mimo siete oboch centier sa do údajov nedostali. Krátka epizóda medzi dvoma odbermi mohla ujsť.</li>
<li><strong>Iné nefrotoxické vplyvy.</strong> Cisplatina, pemetrexed, inhibítory angiogenézy, kontrastné látky, obštrukcia, nefrektómia, opakovaná hypovolémia.</li>
<li><strong>Bežná CKD.</strong> Vek, diabetes, hypertenzia a ateroskleróza pokračujú aj počas onkologickej liečby.</li>
</ul>
<p>Kreatinín môže skresľovať opačným smerom. Pri strate svalovej hmoty klesá jeho tvorba a eGFR sa nadhodnocuje. V podskupine 31&nbsp;pacientov, ktorým zmerali kreatinín aj cystatín C v ten istý deň, vychádzala kombinovaná eGFR u väčšiny nižšie [1]. Skutočný výskyt CKD tak mohol byť skôr vyšší než nižší.</p>
<h2>Je na vine imunoterapia?</h2>
<p>Autori sa o odpoveď pokúsili v analýze citlivosti pri melanóme. Porovnali 247&nbsp;pacientov v štádiu 2 až 3c, ktorí dostali adjuvantnú alebo neoadjuvantnú imunoterapiu, so 453&nbsp;pacientmi s melanómom in situ liečenými iba chirurgicky. Riziko progresívnej CKD bolo pri imunoterapii vyššie (HR 1,64; 95&nbsp;% IS 1,00 až 2,69; p = 0,048) [1].</p>
<p>Výsledok je hraničný a porovnanie nerovné. Pacient s melanómom in situ nemá pokročilý nádor, nepodstupuje opakované zobrazovacie vyšetrenia s kontrastnou látkou a jeho kreatinín sa kontroluje zriedkavejšie. Aj samotné častejšie odbery zvyšujú pravdepodobnosť, že sa pokles filtrácie zachytí.</p>
<p>Opačný výsledok priniesla izraelská kohorta. U pacientov s východiskovou eGFR 15 až 60&nbsp;ml/min/1,73 m² nebola imunoterapia spojená s vyšším rizikom progresie než chemoterapia: HR 0,83 v analýze s časovo premennou expozíciou a 0,81 v párovanom porovnaní [6]. Ani pri eGFR pod 30&nbsp;ml/min/1,73 m² sa v inej práci nelíšil ročný výskyt zlyhania obličiek medzi imunoterapiou (10,0&nbsp;%), nefrotoxickou (6,2&nbsp;%) a nenefrotoxickou liečbou (9,3&nbsp;%), p = 0,28 [7].</p>
<div class="table-responsive" role="region" aria-label="Prečo sa závery štúdií o imunoterapii a CKD líšia" tabindex="0"><table>
<caption>Prečo sa závery štúdií líšia</caption>
<thead><tr><th scope="col">Štúdia</th><th scope="col">Populácia</th><th scope="col">Porovnanie</th><th scope="col">Výsledok</th></tr></thead>
<tbody>
<tr><th scope="row">Mistry a spol., 2026</th><td>melanóm, 247 a 453&nbsp;pacientov</td><td>imunoterapia oproti chirurgickej liečbe melanómu in situ</td><td>HR 1,64 (95&nbsp;% IS 1,00 až 2,69)</td></tr>
<tr><th scope="row">Abu-Amer a spol., 2026</th><td>eGFR 15 až 60&nbsp;ml/min/1,73 m², párovanie 80 a 80&nbsp;pacientov</td><td>imunoterapia oproti chemoterapii</td><td>HR 0,81, bez dôkazu vyššieho rizika</td></tr>
<tr><th scope="row">Tiu a spol., 2023</th><td>eGFR pod 30&nbsp;ml/min/1,73 m², 91, 113 a 130&nbsp;pacientov</td><td>imunoterapia oproti inej protinádorovej liečbe</td><td>zlyhanie obličiek do roka 10,0&nbsp;%, 6,2&nbsp;% a 9,3&nbsp;%; p = 0,28</td></tr>
</tbody></table></div>
<p>Rozpor je zdanlivý. Prvá práca porovnáva systémovú liečbu so žiadnou, ďalšie dve s inou systémovou liečbou. Spolu naznačujú, že onkologický pacient má zvýšené riziko straty funkcie obličiek a že samotná imunoterapia v ňom nemusí byť horšia ako chemoterapia. <strong>Obava z CKD preto nie je dôvodom na odmietnutie účinnej imunoterapie.</strong></p>
<h2>Kto je ohrozený viac</h2>
<p>V modeli upravenom o ostatné premenné sa s progresívnou CKD spájali [1]:</p>
<ul>
<li>vek (HR 1,31 na každých 10&nbsp;rokov; 95&nbsp;% IS 1,23 až 1,40),</li>
<li>ženské pohlavie (HR 1,30; 95&nbsp;% IS 1,15 až 1,47),</li>
<li>diabetes (HR 1,40; 95&nbsp;% IS 1,20 až 1,64),</li>
<li>nižšia východisková eGFR (HR 1,11 na každých 10&nbsp;ml/min; 95&nbsp;% IS 1,08 až 1,15),</li>
<li>nádory tráviaceho traktu (HR 1,80), močovopohlavného systému (HR 1,79) a hrudníka (HR 1,89).</li>
</ul>
<p>Pri nádoroch tráviaceho traktu sa v modeli s konkurenčným rizikom smrti smer asociácie obrátil. Autori to pripisujú horšiemu prežívaniu: kto skôr zomrie, nestihne CKD vyvinúť. Je to názorná pripomienka, že pomer rizík z jedného modelu nemožno čítať ako absolútne riziko.</p>
<p>Inhibítory protónovej pumpy majú pevnejšiu oporu ako rizikový faktor akútnej príhody. V metaanalýze 14 observačných štúdií sa ich užívanie spájalo s vyšším výskytom AKI po imunoterapii (OR 1,84; 95&nbsp;% IS 1,16 až 2,90) [5]. Preveriť, či ich pacient naozaj potrebuje, je jednoduchý krok s malým rizikom.</p>
<h2>Starostlivosť, ktorá sa nekoná</h2>
<p>Najpraktickejšia časť štúdie vznikla ručným prechádzaním dokumentácie 256&nbsp;pacientov, ktorí mali do piatich rokov progresívnu CKD a prežili [1].</p>
<div class="table-responsive" role="region" aria-label="Starostlivosť o CKD päť rokov po začatí imunoterapie" tabindex="0"><table>
<caption>Starostlivosť o CKD päť rokov po začatí imunoterapie (256&nbsp;pacientov)</caption>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">Počet</th><th scope="col">Podiel</th></tr></thead>
<tbody>
<tr><th scope="row">Odoslanie k nefrológovi</th><td>120</td><td>47&nbsp;%</td></tr>
<tr><th scope="row">Aspoň jedno vyšetrenie nefrológom</th><td>107</td><td>42&nbsp;%</td></tr>
<tr><th scope="row">Pokračujúca nefrologická starostlivosť</th><td>52</td><td>20&nbsp;%</td></tr>
<tr><th scope="row">Kvantifikovaná proteinúria alebo albuminúria</th><td>111</td><td>43&nbsp;%</td></tr>
<tr><th scope="row">Vyšetrený cystatín C</th><td>32</td><td>13&nbsp;%</td></tr>
<tr><th scope="row">Krvný tlak pod 120/80 mm Hg</th><td>43</td><td>17&nbsp;%</td></tr>
<tr><th scope="row">Inhibítor ACE alebo blokátor receptora AT1</th><td>89</td><td>35&nbsp;%</td></tr>
<tr><th scope="row">Inhibítor SGLT2 (z 50 vhodných pacientov)</th><td>8</td><td>16&nbsp;%</td></tr>
<tr><th scope="row">Inhibítor protónovej pumpy</th><td>88</td><td>34&nbsp;%</td></tr>
</tbody></table></div>
<p>Vzdialenosť bydliska tieto rozdiely nevysvetlila. Aj medzi pacientmi, ktorí bývali blízko centra, navštívilo nefrológa 42 až 44&nbsp;% a sledovaných zostalo 19 až 22&nbsp;%. Údaje pochádzajú z americkej akademickej siete a na slovenské pomery sa nedajú preniesť číslom. Otázku, ktorú kladú, si však môžeme položiť aj u nás: kto u vyliečeného onkologického pacienta zodpovedá za kreatinín, ktorý sa ustálil na vyššej hodnote?</p>
<h2>Návrh postupu</h2>
<p>Odporúčanie KDIGO pre CKD z roku 2024 stavia hodnotenie na eGFR a albuminúrii súčasne a pri dostupnosti cystatínu C uprednostňuje kombinovaný odhad filtrácie [8]. Osobitný protokol na dlhodobé sledovanie po imunoterapii v ňom nie je. Nasledujúce body sú preto našou klinickou interpretáciou:</p>
<ol>
<li><strong>Pred liečbou</strong> stanoviť východiskový kreatinín, eGFR, močový sediment a pomer albumínu alebo bielkovín ku kreatinínu v moči. Bez východiskovej hodnoty sa neskorší nález ťažko posudzuje.</li>
<li><strong>Počas liečby</strong> rozlišovať náhly vzostup kreatinínu, ktorý vyžaduje rýchle vyšetrenie na nefritídu, a pomalý pokles filtrácie, ktorý potrebuje potvrdenie s odstupom najmenej 90&nbsp;dní.</li>
<li><strong>Po skončení liečby</strong> v kontrolách pokračovať. Štvrtina udalostí nastala až po 840 dňoch, teda v čase, keď sa onkologické návštevy predlžujú.</li>
<li><strong>Pri strate hmotnosti alebo svalov</strong> doplniť cystatín C, najmä ak sa podľa eGFR dávkuje liek.</li>
<li><strong>Pri potvrdenej CKD</strong> liečiť ako pri každej inej CKD: krvný tlak, blokáda renínovo-angiotenzínového systému pri albuminúrii, inhibítor SGLT2 podľa indikácie, kontrola inhibítorov protónovej pumpy a nesteroidových antiflogistík.</li>
</ol>
<p>Pri podozrení na nefritídu ostáva prvou voľbou kortikosteroid a prerušenie imunoterapie [9]. Začiatok kortikosteroidnej liečby do troch dní sa spájal s vyššou šancou na zotavenie ako neskorší začiatok (OR 2,09; 95&nbsp;% IS 1,16 až 3,79) [3]. Pri pomalom poklese eGFR bez dôkazu zápalu však kortikosteroidy nie sú odôvodnené.</p>
<h2>Dve hypotetické situácie</h2>
<p><strong>Rýchly vzostup.</strong> Pacient s nádorom pľúc má desiaty týždeň po začatí imunoterapie kreatinín 180 µmol/l namiesto pôvodných 90 µmol/l a užíva omeprazol. Dvojnásobok východiskovej hodnoty spĺňa kritériá AKI. Na mieste je vyšetrenie močového sedimentu a proteinúrie, vylúčenie obštrukcie a hypovolémie, vysadenie podozrivých liekov a rýchla dohoda s onkológom o ďalšom postupe vrátane biopsie.</p>
<p><strong>Pomalý pokles.</strong> Pacientka po adjuvantnej liečbe melanómu mala pred liečbou eGFR 88&nbsp;ml/min/1,73 m². O dva roky má 58&nbsp;ml/min/1,73 m² a po troch mesiacoch rovnakú hodnotu. Ani jeden vzostup kreatinínu nepôsobil akútne. Pokles o tretinu pod hranicu 60&nbsp;ml/min/1,73 m² s potvrdením po 90 dňoch pritom zodpovedá definícii použitej v štúdii. Patrí sem albuminúria, cystatín C, meranie krvného tlaku a hľadanie príčiny, nie čakanie na ďalší pokles.</p>
<p>Obe situácie sú vymyslené. Ilustrujú, prečo laboratórne upozornenie na AKI nestačí: druhú pacientku by neoznačilo.</p>
<h2>Prečo na CKD po vyliečení nádoru záleží</h2>
<p>Trvalý pokles filtrácie môže obmedziť ďalšiu protinádorovú liečbu aj účasť v klinickom skúšaní. Na túto súvislosť upozornila už konferencia KDIGO o onkonefrológii: porucha funkcie obličiek zhoršuje prognózu onkologického pacienta a znižuje možnosti liečby, pričom údajov o nových liekoch pri CKD je málo [10]. Riziko pôsobí aj druhým smerom. Človek, ktorý prežil nádor, má pred sebou roky, v ktorých sa uplatní kardiovaskulárne riziko spojené s CKD, a práve to sa dá ovplyvniť.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Retrospektívny dizajn, dve pracoviská jednej oblasti a prevažne belošská populácia.</li>
<li>Pre väčšinu kohorty chýba kontrolná skupina, takže príčinnú súvislosť s imunoterapiou nemožno vyvodiť.</li>
<li>Za pätnásť rokov sa zmenili indikácie, prežívanie aj liečba CKD.</li>
<li>Údaje o liečbe nefritídy a o opätovnom podaní imunoterapie boli neúplné.</li>
<li>Vhodnosť pre inhibítor SGLT2 autori posudzovali iba u pacientov s diabetom 2. typu od roku 2022. Dnešné indikácie sú širšie, takže medzera v liečbe môže byť väčšia.</li>
<li>Doplnkové tabuľky sme nemali k dispozícii.</li>
</ul>
<h2>Záver</h2>
<p>Neprítomnosť AKI počas imunoterapie nezaručuje, že obličky zostali bez následkov. Štúdia nedokazuje, že ich poškodil liek, a nedáva dôvod imunoterapiu obmedzovať. Dáva dôvod neprestať merať kreatinín a albuminúriu, keď sa onkologické sledovanie končí, a zapojiť nefrológa skôr, než sa z dlhodobo prežívajúceho onkologického pacienta stane pacient s pokročilou CKD.</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><em>Kavita Mistry, Tianqi Ouyang, David Synnott, Joyita Bharati, Sherley Mejia, Daiana Moreno, Andrew Cao, Anna Kirkpatrick, Shruti Gupta, Api Chewcharat, Leyre Zubiri, Kerry L Reynolds, Dennis G Moledina, Meghan Sise. Risk of developing progressive chronic kidney disease and linkage to nephrology care among patients treated with immune checkpoint inhibitors. Journal for immunotherapy of cancer. 2026;14(12):e016432. <a href="https://doi.org/10.1136/jitc-2026-016432" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1136/jitc-2026-016432</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/43240940/" target="_blank" rel="noopener noreferrer">PubMed 43240940</a>. <a href="https://jitc.bmj.com/content/14/12/e016432" target="_blank" rel="noopener noreferrer">plný text u vydavateľa</a>.</em></li>
<li><em>Josef Coresh, Tanvir Chowdhury Turin, Kunihiro Matsushita, Yingying Sang, Shoshana H Ballew, Lawrence J Appel, Hisatomi Arima, Steven J Chadban, Massimo Cirillo, Ognjenka Djurdjev, Jamie A Green, Gunnar H Heine, Lesley A Inker, Fujiko Irie, Areef Ishani, Joachim H Ix, Csaba P Kovesdy, Angharad Marks, Takayoshi Ohkubo, Varda Shalev, Anoop Shankar, Chi Pang Wen, Paul E de Jong, Kunitoshi Iseki, Benedicte Stengel, Ron T Gansevoort, Andrew S Levey, New Collective Author. Decline in estimated glomerular filtration rate and subsequent risk of end-stage renal disease and mortality. JAMA. 2014;311(24):2518-2531. <a href="https://doi.org/10.1001/jama.2014.6634" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1001/jama.2014.6634</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/24892770/" target="_blank" rel="noopener noreferrer">PubMed 24892770</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC4172342/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Shruti Gupta, Samuel A P Short, Meghan E Sise, Jason M Prosek, Sethu M Madhavan, Maria Jose Soler, Marlies Ostermann, Sandra M Herrmann, Ala Abudayyeh, Shuchi Anand, Ilya Glezerman, Shveta S Motwani, Naoka Murakami, Rimda Wanchoo, David I Ortiz-Melo, Arash Rashidi, Ben Sprangers, Vikram Aggarwal, A Bilal Malik, Sebastian Loew, Christopher A Carlos, Wei-Ting Chang, Pazit Beckerman, Zain Mithani, Chintan V Shah, Amanda D Renaghan, Sophie De Seigneux, Luca Campedel, Abhijat Kitchlu, Daniel Sanghoon Shin, Sunil Rangarajan, Priya Deshpande, Gaia Coppock, Mark Eijgelsheim, Harish Seethapathy, Meghan D Lee, Ian A Strohbehn, Dwight H Owen, Marium Husain, Clara Garcia-Carro, Sheila Bermejo, Nuttha Lumlertgul, Nina Seylanova, Lucy Flanders, Busra Isik, Omar Mamlouk, Jamie S Lin, Pablo Garcia, Aydin Kaghazchi, Yuriy Khanin, Sheru K Kansal, Els Wauters, Sunandana Chandra, Kai M Schmidt-Ott, Raymond K Hsu, Maria C Tio, Suraj Sarvode Mothi, Harkarandeep Singh, Deborah Schrag, Kenar D Jhaveri, Kerry L Reynolds, Frank B Cortazar, David E Leaf, ICPi-AKI Consortium Investigators. Acute kidney injury in patients treated with immune checkpoint inhibitors. Journal for immunotherapy of cancer. 2021;9(10):e003467. <a href="https://doi.org/10.1136/jitc-2021-003467" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1136/jitc-2021-003467</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/34625513/" target="_blank" rel="noopener noreferrer">PubMed 34625513</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8496384/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Frank B Cortazar, Zoe A Kibbelaar, Ilya G Glezerman, Ala Abudayyeh, Omar Mamlouk, Shveta S Motwani, Naoka Murakami, Sandra M Herrmann, Sandhya Manohar, Anushree C Shirali, Abhijat Kitchlu, Shayan Shirazian, Amer Assal, Anitha Vijayan, Amanda DeMauro Renaghan, David I Ortiz-Melo, Sunil Rangarajan, A Bilal Malik, Jonathan J Hogan, Alex R Dinh, Daniel Sanghoon Shin, Kristen A Marrone, Zain Mithani, Douglas B Johnson, Afrooz Hosseini, Deekchha Uprety, Shreyak Sharma, Shruti Gupta, Kerry L Reynolds, Meghan E Sise, David E Leaf. Clinical Features and Outcomes of Immune Checkpoint Inhibitor-Associated AKI: A Multicenter Study. Journal of the American Society of Nephrology. 2020;31(2):435-446. <a href="https://doi.org/10.1681/ASN.2019070676" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1681/ASN.2019070676</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/31896554/" target="_blank" rel="noopener noreferrer">PubMed 31896554</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC7003302/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Arjunmohan Mohan, Pajaree Krisanapan, Supawit Tangpanithandee, Charat Thongprayoon, Swetha Rani Kanduri, Wisit Cheungpasitporn, Sandra M Herrmann. Association of Proton Pump Inhibitor Use and Immune Checkpoint Inhibitor-Mediated Acute Kidney Injury: A Meta-Analysis and a Review of Related Outcomes. American journal of nephrology. 2024;55(4):439-449. <a href="https://doi.org/10.1159/000538274" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1159/000538274</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/38471492/" target="_blank" rel="noopener noreferrer">PubMed 38471492</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11870660/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Nabil Abu-Amer, Amir Givon, Nirit Agay, Havi Murad, Noi Horesh, Margarita Kunin, Orit Erman, Adva Vaisman, Haim Mayan, Pazit Beckerman, Ronen Loebstein. Chronic kidney disease outcomes in patients treated with immune checkpoint inhibitors. Clinical kidney journal. 2026;19(8):sfag224. <a href="https://doi.org/10.1093/ckj/sfag224" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1093/ckj/sfag224</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/42564623/" target="_blank" rel="noopener noreferrer">PubMed 42564623</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13444171/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Bruce C Tiu, Ian A Strohbehn, Sophia Zhao, Tianqi Ouyang, Paul Hanna, Qiyu Wang, Shruti Gupta, David E Leaf, Kerry L Reynolds, Meghan E Sise. Safety of Immune Checkpoint Inhibitors in Patients With Advanced Chronic Kidney Disease: A Retrospective Cohort Study. The oncologist. 2023;28(6):e379-e390. <a href="https://doi.org/10.1093/oncolo/oyad001" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1093/oncolo/oyad001</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/36821637/" target="_blank" rel="noopener noreferrer">PubMed 36821637</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10243781/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group. KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney international. 2024;105(4S):S117-S314. <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.kint.2023.10.018</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed 38490803</a>.</em></li>
<li><em>Elena-Bianca Barbir, Abhijat Kitchlu, Sandra M Herrmann. Immune checkpoint inhibitor-associated nephritis-treatment standard. Nephrology, dialysis, transplantation. 2024;39(11):1785-1798. <a href="https://doi.org/10.1093/ndt/gfae184" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1093/ndt/gfae184</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/39138117/" target="_blank" rel="noopener noreferrer">PubMed 39138117</a>.</em></li>
<li><em>Camillo Porta, Aristotelis Bamias, Farhad R Danesh, Alicja Dębska-Ślizień, Maurizio Gallieni, Morie A Gertz, Jan T Kielstein, Petra Tesarova, Germaine Wong, Michael Cheung, David C Wheeler, Wolfgang C Winkelmayer, Jolanta Małyszko, Conference Participants. KDIGO Controversies Conference on onco-nephrology: understanding kidney impairment and solid-organ malignancies, and managing kidney cancer. Kidney international. 2020;98(5):1108-1119. <a href="https://doi.org/10.1016/j.kint.2020.06.046" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.kint.2020.06.046</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/33126977/" target="_blank" rel="noopener noreferrer">PubMed 33126977</a>.</em></li>
</ol>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=vcasny-zachyt-ici-aki-inhibitory-kontrolnych-bodov">Akútne poškodenie obličiek pri liečbe inhibítormi imunitných kontrolných bodov: včasný záchyt, biopsia a návrat k liečbe</a></li>
<li><a href="article.php?slug=multimorbidita-discordancia-egfr-kreatinin-cystatin-c">Multimorbidita a rozpor medzi eGFR z kreatinínu a z cystatínu C</a></li>
<li><a href="article.php?slug=albuminuria-uacr-vodidlo-liecby-ckd-prehlad-ajkd">Albuminúria ako vodidlo liečby chronickej choroby obličiek: návrh prehľadu v AJKD a hranice dôkazov</a></li>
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
    'log_prefix' => 'add_imunoterapia-nadorov-progresia-ckd-bez-akutneho-poskodenia_article',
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
