<?php

/**
 * add_alportov-syndrom-proteinuria-genotyp-zlyhanie-obliciek-radar_article.php
 * Hlavný zdroj: PMID 43237257, doi 10.1681/ASN.0000001376.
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
    'title'        => 'Alportov syndróm: pri vyššej proteinúrii a pokročilejšej CKD genotyp stráca časť prognostickej váhy',
    'slug'         => 'alportov-syndrom-proteinuria-genotyp-zlyhanie-obliciek-radar',
    'author'       => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top'       => 0,
    'excerpt'      => 'Údaje 1 032 účastníkov britského registra RaDaR: pri eGFR 45 ml/min/1,73 m² bol medián času do zlyhania obličiek 3,0 roka pri vyššej a 6,5 roka pri nižšej proteinúrii.',
    'content'      => <<<'HTML'
<p>Pri Alportovom syndróme sa prognóza tradične odvodzuje od génu, typu dedičnosti a pohlavia. Britská kohorta 1 032&nbsp;osôb s patogénnymi variantmi v génoch <em>COL4A3</em>, <em>COL4A4</em> a <em>COL4A5</em> ukazuje, že k tomuto odhadu treba pridať proteinúriu a aktuálnu funkciu obličiek. Pri vyššej proteinúrii a v pokročilejších štádiách chronickej choroby obličiek (CKD) dôkazy o samostatnom prognostickom význame genotypu slabli [1].</p>
<p>Genotyp tým význam nestráca. Rozhoduje o tom, ako skoro sa proteinúria objaví, koho treba vyšetriť v rodine a kto môže byť darcom obličky. Keď však pacient už má výraznú proteinúriu a zníženú filtráciu, práve tieto dva údaje hovoria o najbližších rokoch viac ako názov variantu.</p>
<figure>
<a href="img/alportov-syndrom-proteinuria-genotyp-zlyhanie-obliciek-radar.webp" rel="noopener noreferrer" target="_blank"><img src="img/alportov-syndrom-proteinuria-genotyp-zlyhanie-obliciek-radar.webp" alt="Rez stenou glomerulovej kapiláry: vľavo súvislá sieťovitá bazálna membrána, vpravo rozvláknená a prepúšťajúca drobné častice bielkovín." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna k narušenej sieti kolagénu typu IV v bazálnej membráne glomerulu. Nejde o elektrónovomikroskopickú snímku pacienta.</figcaption>
</figure>
<h2>Tri gény, viac klinických obrazov</h2>
<p>Gény <em>COL4A3</em>, <em>COL4A4</em> a <em>COL4A5</em> kódujú reťazce α3, α4 a α5 kolagénu typu IV, ktorý tvorí nosnú sieť zrelej bazálnej membrány glomerulu. Porucha ktoréhokoľvek z nich oslabí celú sieť. Klinické spektrum siaha od izolovanej mikroskopickej hematúrie po zlyhanie obličiek s percepčnou poruchou sluchu a očnými zmenami [2].</p>
<p>Z hľadiska rizika sa oplatí rozlišovať tieto situácie:</p>
<ul>
<li><strong>X-viazaná forma u mužov</strong> (variant v <em>COL4A5</em>). Neliečení muži dospejú k zlyhaniu obličiek väčšinou v druhej až piatej dekáde života [3].</li>
<li><strong>Autozómovo recesívna forma</strong> (varianty v oboch alelách <em>COL4A3</em> alebo <em>COL4A4</em>). Priebeh je ťažký u oboch pohlaví, neliečení pacienti potrebujú náhradu funkcie obličiek väčšinou v druhej až tretej dekáde [3].</li>
<li><strong>Heterozygotné ženy s variantom v <em>COL4A5</em></strong>. V európskej kohorte 195 rodín dosiahlo do 40. roku života zlyhanie obličiek 12&nbsp;% žien a 90&nbsp;% mužov [4].</li>
<li><strong>Heterozygoti s variantom v <em>COL4A3</em> alebo <em>COL4A4</em></strong>. Predpokladané patogénne varianty sa v populačných databázach našli približne u jedného zo 106 ľudí [5].</li>
</ul>
<p>Poslednú skupinu časť autorov označuje ako autozómovo dominantný Alportov syndróm, iní sa tomuto názvu vyhýbajú. Rozdiel nie je iba terminologický: ovplyvňuje, koľkým ľuďom oznámime diagnózu dedičnej choroby obličiek. V článku preto používame opisné pomenovanie „heterozygotný genotyp“, ktoré zvolili aj autori štúdie.</p>
<h2>Ako štúdia vznikla</h2>
<p>Autori využili národný register zriedkavých chorôb obličiek RaDaR, ktorý zahŕňa viac ako 25 000&nbsp;pacientov a je prepojený s britským registrom náhrady funkcie obličiek [6]. Účastníkov rozdelili na dve skupiny. Genotyp Alportovho syndrómu, teda X-viazanú formu u mužov alebo autozómovo recesívnu formu, malo 475&nbsp;osôb (46&nbsp;%). Zvyšných 557 malo heterozygotné genotypy. Ženy tvorili 47&nbsp;% súboru a medián sledovania bol 11,6&nbsp;roka (medzikvartilové rozpätie 7,6 až 19,1&nbsp;roka) [1].</p>
<p>Vývoj eGFR a proteinúrie hodnotili zmiešanými regresnými modelmi, prežívanie obličiek Kaplanovou-Meierovou metódou a Coxovou regresiou. Ide o retrospektívnu kohortu. Dokáže opísať priebeh a súvislosti, nie však to, či by zníženie proteinúrie konkrétnym liekom zmenilo prognózu.</p>
<h2>Pokles filtrácie sa so štádiom zrýchľuje</h2>
<p>Pri X-viazanej forme u mužov klesala eGFR v 1. štádiu CKD o 1,4&nbsp;ml/min/1,73 m² za rok (95&nbsp;% IS 0,8 až 2,0), v 4. štádiu o 6,4&nbsp;ml/min/1,73 m² za rok (95&nbsp;% IS 5,8 až 7,0). Zrýchľovanie sa pozorovalo pri všetkých genotypoch [1].</p>
<p>Pre prax z toho vyplýva nepríjemný dôsledok: lineárne predĺženie doterajšieho priebehu môže zostávajúci čas nadhodnotiť. Pacient, ktorý desať rokov strácal približne 1 až 2&nbsp;ml/min/1,73 m² ročne, nemusí týmto tempom pokračovať, keď filtrácia klesne pod 30&nbsp;ml/min/1,73 m². Platí to aj pre plánovanie klinických štúdií. Ak majú skupiny rozdielne zastúpené štádiá CKD, rozdiel v sklone eGFR môže odrážať zloženie skupín, nie účinok lieku.</p>
<h2>Proteinúria ako spoločný menovateľ</h2>
<p>U jednotlivých pacientov proteinúria stúpala s klesajúcou eGFR a pri genotypoch Alportovho syndrómu sa objavila skôr. Takmer všetci pacienti s dostupnými údajmi, ktorí dospeli k zlyhaniu obličiek, mali predtým proteinúriu aspoň 0,3&nbsp;g/g [1]. Zlyhanie obličiek bez predchádzajúcej proteinúrie bolo teda v tejto kohorte výnimočné a malo by viesť k otázke, či nejde o inú alebo pridruženú príčinu. Túto poslednú úvahu dopĺňame my, štúdia ju netestovala.</p>
<div class="table-responsive" role="region" aria-label="Prežívanie obličiek po dosiahnutí hranice proteinúrie" tabindex="0"><table>
<caption>Podiel pacientov bez zlyhania obličiek päť rokov po dosiahnutí hranice proteinúrie</caption>
<thead><tr><th scope="col">Hranica proteinúrie</th><th scope="col">Genotyp Alportovho syndrómu</th><th scope="col">Heterozygotný genotyp</th></tr></thead>
<tbody>
<tr><th scope="row">aspoň 1,0&nbsp;g/g</th><td>75&nbsp;% (95&nbsp;% IS 64 až 83&nbsp;%)</td><td>84&nbsp;% (95&nbsp;% IS 74 až 90&nbsp;%)</td></tr>
<tr><th scope="row">aspoň 3,0&nbsp;g/g</th><td>64&nbsp;% (95&nbsp;% IS 50 až 75&nbsp;%)</td><td>77&nbsp;% (95&nbsp;% IS 61 až 87&nbsp;%)</td></tr>
</tbody></table></div>
<p>Hodnota 1,0&nbsp;g/g zodpovedá približne 113&nbsp;mg/mmol. Heterozygoti mali v oboch riadkoch priaznivejšie bodové odhady, intervaly spoľahlivosti sa však prekrývajú. Podstatné je iné: aj z heterozygotov s proteinúriou nad 1&nbsp;g/g približne každý šiesty stratil do piatich rokov funkciu obličiek. Predstava benígneho nosičstva sa na takého pacienta nehodí.</p>
<p>Druhý pohľad vychádza z funkcie obličiek. Pri eGFR 45&nbsp;ml/min/1,73 m² bol medián času do zlyhania obličiek 3,0&nbsp;roka (95&nbsp;% IS 1,6 až 5,4) pri proteinúrii nad mediánom a 6,5&nbsp;roka (95&nbsp;% IS od 5,1, hornú hranicu nebolo možné odhadnúť) pri proteinúrii pod mediánom, p menej ako 0,001. Rovnaký smer mali výsledky aj pri eGFR 90 a 60&nbsp;ml/min/1,73 m² [1].</p>
<h2>Prečo genotyp v pokročilom štádiu slabne</h2>
<p>Autori uzatvárajú, že dôkazy o nezávislom vzťahu genotypu k výsledku sa pri vyššej proteinúrii a v neskorších štádiách CKD zmenšovali. Ponúka sa biologické vysvetlenie. Vrodená porucha kolagénu určuje, kedy sa membrána začne rozpadávať a kedy začnú trpieť podocyty. Od určitého bodu však stratu nefrónov poháňajú mechanizmy spoločné pre mnohé glomerulové choroby: hyperfiltrácia zvyšných glomerulov, tubulointersticiálny zápal a fibróza. Ide o interpretáciu, ktorú registrové údaje nemôžu potvrdiť.</p>
<p>Existuje aj metodické vysvetlenie. Keď porovnávame iba pacientov, ktorí už dosiahli proteinúriu 1&nbsp;g/g, heterozygoti v tejto skupine nie sú typickými heterozygotmi. Sú to tí s nepriaznivejším priebehom, ktorí sa do porovnania vôbec dostali. Rozdiel medzi genotypmi sa tým prirodzene zmenší. „Slabší dôkaz o vplyve genotypu“ preto nie je to isté ako „genotyp nemá vplyv“.</p>
<h2>Heterozygoti: ako zosúladiť rozdielne čísla</h2>
<p>Údaje o riziku pri heterozygotných variantoch v <em>COL4A3</em> a <em>COL4A4</em> pôsobia protirečivo. Spoločné odporúčanie ERKNet, ERA a ESPN uvádza na základe populačných štúdií riziko 5. štádia CKD do 60&nbsp;rokov pod 3&nbsp;% [3]. V tom istom dokumente sa cituje kohorta 252&nbsp;osôb z 82 rodín, v ktorej zlyhanie obličiek dosiahla približne štvrtina s mediánom veku 67&nbsp;rokov. Japonská kohorta osôb s hematúriou odhadla medián veku pri zlyhaní obličiek na 72&nbsp;rokov, pričom 75,3&nbsp;% jej účastníkov malo pri genetickej diagnóze proteinúriu [7].</p>
<p>Rozpor vysvetľuje výber. Populačné databázy zachytávajú aj ľudí, ktorí o variante nevedia a nikdy nepotrebovali nefrológa. Hematúriu má iba asi dve tretiny nosičov [8]. Kohorty zo špecializovaných pracovísk naopak sústreďujú rodiny s nápadným priebehom. RaDaR patrí k druhej skupine, preto sa jeho čísla nesmú použiť pri náhodne zistenom variante u človeka s normálnym močovým nálezom.</p>
<p>Odporúčanie zároveň varuje pred opačnou chybou. Pri takej častej prítomnosti variantov v populácii nemožno každú proteinúriu u heterozygota automaticky pripísať kolagénu. Treba myslieť na ďalšiu chorobu, napríklad IgA nefropatiu, a biopsia môže byť užitočná [3].</p>
<h2>Čo vieme o liečbe</h2>
<p>Najsilnejšiu oporu má blokáda renínovo-angiotenzínového systému. V kohorte troch generácií postihnutých rodín sa neliečení príbuzní dostali na dialýzu v mediáne vo veku 22&nbsp;rokov. Pri začatí liečby v štádiu proteinúrie sa medián posunul na 40&nbsp;rokov, pri začatí až v štádiu zníženej funkcie obličiek iba na 25&nbsp;rokov [9]. Údaje sú observačné, no závislosť od načasovania je výrazná.</p>
<p>Randomizovaná štúdia EARLY PRO-TECT Alport s ramiprilom u detí mala iba 66 účastníkov, z nich 22 randomizovaných. Pomer rizík progresie bol 0,51 s veľmi širokým intervalom spoľahlivosti 0,12 až 2,20, výsledok teda nebol štatisticky významný. Bezpečnostný problém sa neukázal [10].</p>
<p>Európske odporúčanie z týchto údajov vyvodzuje praktické pravidlá [3]:</p>
<ul>
<li>blokátor renínovo-angiotenzínového systému začať a titrovať do maximálnej dávky pri zistení mikroalbuminúrie bez ohľadu na genetickú podskupinu,</li>
<li>u chlapcov a mužov s X-viazanou formou a u oboch pohlaví s autozómovo recesívnou formou zvážiť začiatok už pri mikroskopickej hematúrii, po druhom roku života,</li>
<li>u heterozygotov iba s izolovanou mikroskopickou hematúriou liečbu nezačínať,</li>
<li>u dospelých s CKD a albuminúriou napriek blokáde zvážiť pridanie inhibítora SGLT2, nie však ako monoterapiu.</li>
</ul>
<p>Odporúčanie k inhibítorom SGLT2 má povahu názoru expertov a opiera sa o štúdie iných chorôb obličiek. Priamu odpoveď u mladých ľudí hľadá randomizovaná štúdia DOUBLE PRO-TECT Alport s dapagliflozinom u pacientov vo veku 10 až 39&nbsp;rokov [11]. Pri finerenóne zatiaľ máme pri Alportovom syndróme sľubné výsledky na myšiach [12], ktoré na zmenu liečby pacientov nestačia.</p>
<h2>Poučenie zo štúdie s bardoxolónom</h2>
<p>Prečo toľko záleží na výbere ukazovateľa, ukázal bardoxolón. V štúdii CARDINAL bola eGFR po 100&nbsp;týždňoch liečby o 7,4&nbsp;ml/min/1,73 m² vyššia ako pri placebe. Po štvortýždňovom vysadení sa rozdiel zmenšil a v dodatočnej analýze bez dopĺňania chýbajúcich hodnôt už nebol štatisticky významný (1,5&nbsp;ml/min/1,73 m²; 95&nbsp;% IS od poklesu o 1,9 po vzostup o 4,9). Zlyhanie obličiek nastalo u troch pacientov v každej skupine [13].</p>
<p>Liek, ktorý mení samotnú filtráciu, môže teda zlepšiť eGFR bez dôkazu, že chráni nefróny. Údaje z RaDaR ponúkajú pre budúce štúdie užitočné východisko: umožňujú vybrať pacientov s vyšším rizikom podľa proteinúrie a štádia CKD a lepšie odhadnúť očakávaný počet udalostí. Neoverujú však, či je pokles proteinúrie pri Alportovom syndróme spoľahlivým náhradným ukazovateľom účinku liečby. Na to treba randomizované štúdie, v ktorých sa zmení proteinúria aj tvrdý výsledok.</p>
<h2>Čo si odniesť do ambulancie</h2>
<ol>
<li><strong>Pri každej kontrole hodnotiť eGFR aj albuminúriu alebo proteinúriu.</strong> Jednorazová hodnota má menšiu cenu ako vývoj v čase.</li>
<li><strong>Heterozygota s proteinúriou sledovať ako pacienta s CKD.</strong> Pre asymptomatických dospelých heterozygotov odporúčanie navrhuje kontrolu moču v intervale jedného až dvoch rokov a každoročné meranie krvného tlaku. Po objavení mikroalbuminúrie a začatí liečby navrhuje kontroly každých 6 až 12&nbsp;mesiacov [3].</li>
<li><strong>S prípravou na náhradu funkcie obličiek začať včas.</strong> Pri eGFR okolo 45&nbsp;ml/min/1,73 m² a vysokej proteinúrii bol medián do zlyhania obličiek tri roky. To je krátky čas na rozhovor o transplantácii, vyšetrenie darcov a prípadné vytvorenie cievneho prístupu.</li>
<li><strong>Mediány nepoužívať ako osobnú predpoveď.</strong> Interval spoľahlivosti 1,6 až 5,4&nbsp;roka sa týka mediánu skupiny a priebeh u jednotlivca sa môže líšiť ešte viac.</li>
</ol>
<h2>Transplantácia a príbuzní darcovia</h2>
<p>Výsledky transplantácie sú pri Alportovom syndróme priaznivé. V kohorte 73&nbsp;pacientov s 93 štepmi neovplyvnila závažnosť mutácie prežívanie pacientov ani štepov. Glomerulonefritída s protilátkami proti bazálnej membráne vznikla iba u jedného pacienta, opakovala sa však aj v ďalšom štepe a oba zničila [14].</p>
<p>Citlivejšia je otázka darcovstva v rodine. Európske odporúčanie považuje príbuzných s heterozygotnými variantmi iba za poslednú možnosť [3]. Skoršie odporúčania expertov boli prísnejšie a darcovstvo heterozygotov s variantmi v <em>COL4A3</em> a <em>COL4A4</em> neodporúčali [15]. Genetické vyšetrenie potenciálneho príbuzného darcu preto patrí do predtransplantačnej prípravy a jeho výsledok treba vysvetliť skôr, než rodina s darcovstvom začne počítať.</p>
<h2>Obmedzenia štúdie</h2>
<ul>
<li>Register zachytáva pacientov, ktorí sa dostali do nefrologickej starostlivosti. Ľahšie formy v ňom budú zastúpené menej.</li>
<li>Skoršia liečba, výber lieku a dĺžka jeho užívania sa medzi pacientmi líšili a abstrakt neuvádza, ako sa zohľadnili.</li>
<li>Údaje o proteinúrii nemali všetci účastníci.</li>
<li>Skupina heterozygotov zrejme spája ženy s X-viazanou formou a nosičov variantov v <em>COL4A3</em> a <em>COL4A4</em>, hoci ich riziko nie je rovnaké.</li>
<li>Pri príprave článku bol dostupný iba abstrakt. Výsledky Coxových modelov, medián proteinúrie použitý na rozdelenie skupín ani analýzy podľa typu variantu sme nemohli overiť.</li>
</ul>
<h2>Záver</h2>
<p>Genetická diagnóza odpovedá na otázku, prečo je pacient chorý a kto ďalší v rodine je ohrozený. Proteinúria a eGFR hovoria, ako ďaleko choroba pokročila a ako rýchlo sa približuje zlyhanie obličiek. Pri Alportovom syndróme potrebujeme oboje a pri heterozygotoch s proteinúriou nás genotyp nemá uspokojiť.</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><em>Katie Wong, David Pitcher, Sherry Masoud, Konstantinos Tzoumkas, Angela Branson, Thomas Oates, Susie Gear, Hannah Russell, Klaus Francke, Elif Inan-Eroglu, Khaled Abdelgawwad, Shiguang Liu, Pronabesh Dasmahaptra, Julie Lin, Alex Mercer, Bruce Hendry, Rachel Lennon, A Neil Turner, Daniel P Gale, RaDaR Consortium. Proteinuria, Genotype, and Kidney Outcomes in Alport Syndrome. Journal of the American Society of Nephrology. 2026, publikované elektronicky pred zaradením do čísla. <a href="https://doi.org/10.1681/ASN.0000001376" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1681/ASN.0000001376</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/43237257/" target="_blank" rel="noopener noreferrer">PubMed 43237257</a>.</em></li>
<li><em>Clifford E Kashtan, Jie Ding, Guido Garosi, Laurence Heidet, Laura Massella, Koichi Nakanishi, Kandai Nozu, Alessandra Renieri, Michelle Rheault, Fang Wang, Oliver Gross. Alport syndrome: a unified classification of genetic disorders of collagen IV α345: a position paper of the Alport Syndrome Classification Working Group. Kidney international. 2018;93(5):1045-1051. <a href="https://doi.org/10.1016/j.kint.2017.12.018" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.kint.2017.12.018</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/29551517/" target="_blank" rel="noopener noreferrer">PubMed 29551517</a>.</em></li>
<li><em>Roser Torra, Beata Lipska-Zietkiewicz, Frederic Acke, Corinne Antignac, Jan Ulrich Becker, Emilie Cornec-Le Gall, Albertien M van Eerde, Nicolas Feltgen, Rossella Ferrari, Daniel P Gale, Susie Gear, Oliver Gross, Stefanie Haeberle, Laurence Heidet, Rachel Lennon, Laura Massella, Kristina Pfau, Maria Del Prado Venegas Pizarro, Rezan Topaloglu, Tanja Wlodkowski, Heidi Zealey, ERKNet, ERA Genes&amp;Kidney and ESPN Inherited renal disorders working group. Diagnosis, management and treatment of the Alport syndrome - 2024 guideline on behalf of ERKNet, ERA and ESPN. Nephrology, dialysis, transplantation. 2025;40(6):1091-1106. <a href="https://doi.org/10.1093/ndt/gfae265" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1093/ndt/gfae265</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/39673454/" target="_blank" rel="noopener noreferrer">PubMed 39673454</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12209846/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Jean Philippe Jais, Bertrand Knebelmann, Iannis Giatras, Mario De Marchi, Gianfranco Rizzoni, Alessandra Renieri, Manfred Weber, Oliver Gross, Kai-Olaf Netzer, Frances Flinter, Yves Pirson, Karin Dahan, Jörgen Wieslander, Ulf Persson, Karl Tryggvason, Paula Martin, Jens Michael Hertz, Cornelis Schröder, Marek Sanak, Maria Fernanda Carvalho, Juan Saus, Corinne Antignac, Hubert Smeets, Marie Claire Gubler. X-linked Alport syndrome: natural history and genotype-phenotype correlations in girls and women belonging to 195 families: a "European Community Alport Syndrome Concerted Action" study. Journal of the American Society of Nephrology. 2003;14(10):2603-10. <a href="https://doi.org/10.1097/01.asn.0000090034.71205.74" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1097/01.asn.0000090034.71205.74</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/14514738/" target="_blank" rel="noopener noreferrer">PubMed 14514738</a>.</em></li>
<li><em>Joel Gibson, Rachel Fieldhouse, Melanie M Y Chan, Omid Sadeghi-Alavijeh, Leslie Burnett, Valerio Izzi, Anton V Persikov, Daniel P Gale, Helen Storey, Judy Savige, Genomics England Research Consortium. Prevalence Estimates of Predicted Pathogenic COL4A3-COL4A5 Variants in a Population Sequencing Database and Their Implications for Alport Syndrome. Journal of the American Society of Nephrology. 2021;32(9):2273-2290. <a href="https://doi.org/10.1681/ASN.2020071065" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1681/ASN.2020071065</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/34400539/" target="_blank" rel="noopener noreferrer">PubMed 34400539</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8729840/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Katie Wong, David Pitcher, Fiona Braddon, Lewis Downward, Retha Steenkamp, Sherry Masoud, Nicholas Annear, Jonathan Barratt, Coralie Bingham, Richard J Coward, Tina Chrysochou, David Game, Sian Griffin, Matt Hall, Sally Johnson, Durga Kanigicherla, Fiona Karet Frankl, David Kavanagh, Larissa Kerecuk, Eamonn R Maher, Shabbir Moochhala, Jenny Pinney, John A Sayer, Roslyn Simms, Smeeta Sinha, Shalabh Srivastava, Frederick W K Tam, Kay Thomas, A Neil Turner, Stephen B Walsh, Aoife Waters, Patricia Wilson, Edwin Wong, Karla Therese L Sy, Kui Huang, Jamie Ye, Dorothea Nitsch, Moin Saleem, Detlef Bockenhauer, Kate Bramham, Daniel P Gale, RaDaR consortium. Description and Cross-Sectional Analyses of 25,880 Adults and Children in the UK National Registry of Rare Kidney Diseases Cohort. Kidney international reports. 2024;9(7):2067-2083. <a href="https://doi.org/10.1016/j.ekir.2024.04.062" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.ekir.2024.04.062</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/39081723/" target="_blank" rel="noopener noreferrer">PubMed 39081723</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11284373/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Yu Tanaka, Tomoko Horinouchi, Shuhei Aoyama, Yuka Kimura, Yuta Inoki, Yuta Ichikawa, Chika Ueda, Hideaki Kitakado, Atsushi Kondo, Nana Sakakibara, China Nagano, Tomohiko Yamamura, Shingo Ishimori, Kandai Nozu. Heterozygous COL4A3/COL4A4 variants: diagnostic trends and clinical kidney outcomes. Clinical kidney journal. 2026;19(10):sfag301. <a href="https://doi.org/10.1093/ckj/sfag301" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1093/ckj/sfag301</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/42824368/" target="_blank" rel="noopener noreferrer">PubMed 42824368</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13627838/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Judy Savige, Mary Huang. Autosomal Dominant Alport Syndrome. Journal of the American Society of Nephrology. 2026;37(8):1828-1839. <a href="https://doi.org/10.1681/ASN.0000001158" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1681/ASN.0000001158</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/42172079/" target="_blank" rel="noopener noreferrer">PubMed 42172079</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13441091/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Oliver Gross, Christoph Licht, Hans J Anders, Bernd Hoppe, Bodo Beck, Burkhard Tönshoff, Britta Höcker, Simone Wygoda, Jochen H H Ehrich, Lars Pape, Martin Konrad, Wolfgang Rascher, Jörg Dötsch, Dirk E Müller-Wiefel, Peter Hoyer, Study Group Members of the Gesellschaft für Pädiatrische Nephrologie, Bertrand Knebelmann, Yves Pirson, Jean-Pierre Grunfeld, Patrick Niaudet, Pierre Cochat, Laurence Heidet, Said Lebbah, Roser Torra, Tim Friede, Katharina Lange, Gerhard A Müller, Manfred Weber. Early angiotensin-converting enzyme inhibition in Alport syndrome delays renal failure and improves life expectancy. Kidney international. 2012;81(5):494-501. <a href="https://doi.org/10.1038/ki.2011.407" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1038/ki.2011.407</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/22166847/" target="_blank" rel="noopener noreferrer">PubMed 22166847</a>.</em></li>
<li><em>Oliver Gross, Burkhard Tönshoff, Lutz T Weber, Lars Pape, Kay Latta, Henry Fehrenbach, Baerbel Lange-Sperandio, Hildegard Zappel, Peter Hoyer, Hagen Staude, Sabine König, Ulrike John, Jutta Gellermann, Bernd Hoppe, Matthias Galiano, Britta Hoecker, Rasmus Ehren, Christian Lerch, Clifford E Kashtan, Markus Harden, Jan Boeckhaus, Tim Friede, German Pediatric Nephrology (GPN) Study Group and EARLY PRO-TECT Alport Investigators. A multicenter, randomized, placebo-controlled, double-blind phase 3 trial with open-arm comparison indicates safety and efficacy of nephroprotective therapy with ramipril in children with Alport's syndrome. Kidney international. 2020;97(6):1275-1286. <a href="https://doi.org/10.1016/j.kint.2019.12.015" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.kint.2019.12.015</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/32299679/" target="_blank" rel="noopener noreferrer">PubMed 32299679</a>.</em></li>
<li><em>Oliver Gross, Jan Boeckhaus, Lutz T Weber, Hiddo J L Heerspink, James F Simon, Rees Ahmed, Christoph Gerst, Ulrike Duerr, Florian Walker, Ralf Tostmann, Jürgen Helm, Thomas Asendorf, Tim Friede, study group of the German Society of Pediatric Nephrology. Protocol and rationale for a randomized controlled SGLT2 inhibitor trial in paediatric and young adult populations with chronic kidney disease: DOUBLE PRO-TECT Alport. Nephrology, dialysis, transplantation. 2025;40(4):679-687. <a href="https://doi.org/10.1093/ndt/gfae180" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1093/ndt/gfae180</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/39122650/" target="_blank" rel="noopener noreferrer">PubMed 39122650</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11960741/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Zhihui Zhu, Karoline A T Rosenkranz, Yoshihiro Kusunoki, Chenyu Li, Martin Klaus, Oliver Gross, Maria-Lucia Angelotti, Giulia Antonelli, Luigi Cirillo, Paola Romagnani, Nassim Bouteldja, Alireza Vafaei Sadr, Roman D Bülow, Peter Boor, Hans-Joachim Anders. Finerenone Added to RAS/SGLT2 Blockade for CKD in Alport Syndrome. Results of a Randomized Controlled Trial with Col4a3-/- Mice. Journal of the American Society of Nephrology. 2023;34(9):1513-1520. <a href="https://doi.org/10.1681/ASN.0000000000000186" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1681/ASN.0000000000000186</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/37428955/" target="_blank" rel="noopener noreferrer">PubMed 37428955</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10482061/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Bradley A Warady, Pablo E Pergola, Rajiv Agarwal, Sharon Andreoli, Gerald B Appel, Sripal Bangalore, Geoffrey A Block, Arlene B Chapman, Melanie P Chin, Keisha L Gibson, Angie Goldsberry, Kazumoto Iijima, Lesley A Inker, Clifford E Kashtan, Bertrand Knebelmann, Laura H Mariani, Colin J Meyer, Kandai Nozu, Megan O'Grady, Michelle N Rheault, Arnold L Silva, Peter Stenvinkel, Roser Torra, Glenn M Chertow. Effects of Bardoxolone Methyl in Alport Syndrome. Clinical journal of the American Society of Nephrology. 2022;17(12):1763-1774. <a href="https://doi.org/10.2215/CJN.02400222" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.2215/CJN.02400222</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/36411058/" target="_blank" rel="noopener noreferrer">PubMed 36411058</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC9718021/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Valentine Gillion, Karin Dahan, Jean-Pierre Cosyns, Pascale Hilbert, Michel Jadoul, Eric Goffin, Nathalie Godefroid, Martine De Meyer, Michel Mourad, Yves Pirson, Nada Kanaan. Genotype and Outcome After Kidney Transplantation in Alport Syndrome. Kidney international reports. 2018;3(3):652-660. <a href="https://doi.org/10.1016/j.ekir.2018.01.008" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.ekir.2018.01.008</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/29854973/" target="_blank" rel="noopener noreferrer">PubMed 29854973</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC5976824/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Judy Savige, Beata S Lipska-Zietkiewicz, Elizabeth Watson, Jens Michael Hertz, Constantinos Deltas, Francesca Mari, Pascale Hilbert, Pavlina Plevova, Peter Byers, Agne Cerkauskaite, Martin Gregory, Rimante Cerkauskiene, Danica Galesic Ljubanovic, Francesca Becherucci, Carmela Errichiello, Laura Massella, Valeria Aiello, Rachel Lennon, Louise Hopkinson, Ania Koziell, Adrian Lungu, Hansjorg Martin Rothe, Julia Hoefele, Miriam Zacchia, Tamara Nikuseva Martic, Asheeta Gupta, Albertien van Eerde, Susie Gear, Samuela Landini, Viviana Palazzo, Laith Al-Rabadi, Kathleen Claes, Anniek Corveleyn, Evelien Van Hoof, Micheel van Geel, Maggie Williams, Emma Ashton, Hendica Belge, Elisabet Ars, Agnieszka Bierzynska, Concetta Gangemi, Alessandra Renieri, Helen Storey, Frances Flinter. Guidelines for Genetic Testing and Management of Alport Syndrome. Clinical journal of the American Society of Nephrology. 2022;17(1):143-154. <a href="https://doi.org/10.2215/CJN.04230321" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.2215/CJN.04230321</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/34930753/" target="_blank" rel="noopener noreferrer">PubMed 34930753</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8763160/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
</ol>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=geneticke-testovanie-obliciek-zriedkavo">Genetické testovanie pri ochoreniach obličiek sa stále ponúka príliš zriedkavo</a></li>
<li><a href="article.php?slug=negativny-geneticky-test-oblicky-sekvenovanie-exomu">Negatívny genetický test nevylučuje genetickú príčinu choroby obličiek</a></li>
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
    'log_prefix' => 'add_alportov-syndrom-proteinuria-genotyp-zlyhanie-obliciek-radar_article',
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
