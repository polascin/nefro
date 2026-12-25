<?php

/**
 * add_rezaci-vysokotlakovy-balon-recidiva-stenozy-fistuly_article.php
 * Hlavný zdroj: PMID 43234306, doi 10.1016/j.avsg.2026.12.102.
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
    'title'        => 'Rezací alebo vysokotlakový balón pri recidíve stenózy fistuly: lepšia priechodnosť, neistý záver',
    'slug'         => 'rezaci-vysokotlakovy-balon-recidiva-stenozy-fistuly',
    'author'       => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top'       => 0,
    'excerpt'      => 'Pri rezacom balóne bola ročná primárna priechodnosť 54 %, pri vysokotlakovom 34 %. Údaje však pochádzajú z nerandomizovaného výberu 100 záznamov s nezrovnalosťami v sledovaných udalostiach.',
    'content'      => <<<'HTML'
<p>Stenóza natívnej arteriovenóznej fistuly sa po angioplastike často vracia. V čínskej kohorte pacientov s recidívou bola po roku primárna priechodnosť pri použití rezacieho balóna 54&nbsp;% a pri vysokotlakovom balóne 34&nbsp;%. Sekundárna priechodnosť bola 90&nbsp;% oproti 62&nbsp;% [1].</p>
<p>Rozdiel vyzerá presvedčivo, no sami autori varujú, že z neho nemožno spoľahlivo vyvodiť účinok liečby ani nákladovú efektívnosť. Ich práca je opätovnou analýzou vybraných záznamov, v ktorých si niektoré údaje odporujú. Cenná je práve tým, že tieto nedostatky ukazuje.</p>
<figure>
<a href="img/rezaci-vysokotlakovy-balon-recidiva-stenozy-fistuly.webp" rel="noopener noreferrer" target="_blank"><img src="img/rezaci-vysokotlakovy-balon-recidiva-stenozy-fistuly.webp" alt="Pozdĺžny rez zúženou žilou, v ktorej rozvinutý balón s pozdĺžnymi čepieľkami tlačí na zhrubnutú stenu." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna angioplastiky zúženej žily rezacím balónom. Nejde o snímku pacienta ani konkrétneho výrobku.</figcaption>
</figure>
<h2>Prečo stenóza recidivuje</h2>
<p>Podkladom väčšiny stenóz fistuly je neointimálna hyperplázia. Žila, ktorá sa ocitla v obehu s arteriálnym tlakom a vysokým prietokom, reaguje množením myofibroblastov a tvorbou väziva. Angioplastika lúmen rozšíri tým, že zhrubnutú stenu natrhne a roztiahne. Zároveň ju poraní, a tým môže spustiť ďalšie hojenie a nové zúženie.</p>
<p><strong>Vysokotlakový balón</strong> prekonáva tuhé väzivo silou. Umožňuje dilatáciu pri tlakoch, ktoré by bežný balón nezniesol, a pri tuhých stenózach žíl fistuly je štandardnou voľbou.</p>
<p><strong>Rezací balón</strong> má na povrchu tenké pozdĺžne čepieľky. Pri rozvinutí vytvoria riadené zárezy, takže stena povolí pri nižšom tlaku a na vopred určených miestach. Teoretickou výhodou je menej chaotické trhanie steny, rizikom hlbšie poranenie až perforácia.</p>
<p>Že menšie poranenie vedie k menšej recidíve, je rozumná hypotéza. Ako dôkaz ju však použiť nemožno.</p>
<h2>Čo autori naozaj urobili</h2>
<p>Vychádzali z prospektívnej nerandomizovanej kohorty a znovu analyzovali 100 vybraných záznamov, po 50 v každej skupine. Zrekonštruovali Kaplanove-Meierove odhady a obmedzený priemerný čas priechodnosti do 12&nbsp;mesiacov. Náklady hodnotili po položkách a v exploračných nepárových analýzach. Osobitne skúmali, ako výsledok menia nezrovnalosti v sledovaných udalostiach, neznáme párovanie pacientov a možné dvojité započítanie nemocničných úhrad [1].</p>
<p>Z opisu vyplývajú tri otázky, na ktoré abstrakt neodpovedá: podľa čoho sa záznamy vybrali, kto rozhodol o type balóna a prečo sa pôvodné páry pacientov nedali obnoviť. Každá z nich môže výsledok posunúť viac než samotný balón.</p>
<h2>Priechodnosť</h2>
<div class="table-responsive" role="region" aria-label="Priechodnosť fistuly po 12&nbsp;mesiacoch" tabindex="0"><table>
<caption>Zaznamenaná priechodnosť po 12&nbsp;mesiacoch</caption>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">Rezací balón (50&nbsp;pacientov)</th><th scope="col">Vysokotlakový balón (50&nbsp;pacientov)</th><th scope="col">Rozdiel</th></tr></thead>
<tbody>
<tr><th scope="row">Primárna priechodnosť</th><td>54&nbsp;%</td><td>34&nbsp;%</td><td>20 percentuálnych bodov</td></tr>
<tr><th scope="row">Sekundárna priechodnosť</th><td>90&nbsp;%</td><td>62&nbsp;%</td><td>28 percentuálnych bodov</td></tr>
</tbody></table></div>
<p>Primárna priechodnosť sa končí prvou ďalšou intervenciou alebo trombózou. Sekundárna trvá, kým sa prístup darí zachrániť, hoci aj opakovanými výkonmi. Pre pacienta je druhý ukazovateľ často dôležitejší, lebo hovorí, či o fistulu príde.</p>
<p>Intervaly spoľahlivosti abstrakt neuvádza. Orientačne sme ich preto odhadli sami z percent a počtu pacientov, bez zohľadnenia cenzorovania: pri primárnej priechodnosti vychádza rozdiel 20 percentuálnych bodov s 95&nbsp;% intervalom približne od 1 do 39, pri sekundárnej 28 bodov s intervalom približne od 12 do 44. Je to hrubý prepočet, nie výsledok štúdie. Ukazuje, že aj bez systematickej chyby je neistota pri primárnej priechodnosti veľká.</p>
<h2>Náklady: rozdiel, ktorý mení znamienko</h2>
<p>Vstupný výkon s rezacím balónom bol drahší o 1 814 čínskych jüanov (95&nbsp;% IS 1 220 až 2 408). Samostatná položka zdravotných výdavkov za 12&nbsp;mesiacov bola naopak nižšia o 6 385 jüanov (95&nbsp;% IS 5 158 až 7 612). Nebolo však jasné, či sa niektoré úhrady nenachádzajú v oboch položkách. Podľa toho, aký prekryv autori predpokladali, sa celkový rozdiel pohyboval od úspory 14 550 jüanov po zvýšenie nákladov o 5 283 jüanov [1].</p>
<p>Interval, ktorý zahŕňa výraznú úsporu aj výrazné predraženie, nie je podkladom na rozhodnutie o nákupe. Čínske úhrady sa navyše nedajú preniesť do slovenského systému. Použiteľná je skôr metodická lekcia: pri hodnotení nákladov cievneho prístupu treba vopred určiť, ktoré výkony, hospitalizácie a materiál sa počítajú a do ktorej položky patria.</p>
<h2>Čo hovoria randomizované štúdie</h2>
<p>Najbližšie k otázke štúdie má singapurská práca pri stenózach odolných voči bežnej angioplastike. Zo 516&nbsp;pacientov, ktorí súhlasili s účasťou, sa pre neuspokojivý výsledok bežného balóna randomizovalo 71. Primárna priechodnosť liečenej lézie po šiestich mesiacoch bola 66,4&nbsp;% pri rezacom a 39,9&nbsp;% pri vysokotlakovom balóne (p = 0,01), sekundárna 96,5&nbsp;% a 80,0&nbsp;% (p = 0,03). Jedinou závažnou komplikáciou bola perforácia žily po rezacom balóne [2].</p>
<p>Novšia brazílska štúdia randomizovala 190&nbsp;pacientov na rezací alebo konvenčný balón bez podmienky odolnej stenózy. Primárna priechodnosť po 12&nbsp;mesiacoch sa nelíšila (56,1&nbsp;% a 51,8&nbsp;%; p = 0,65). Sekundárna bola pri rezacom balóne vyššia (93,9&nbsp;% a 78,2&nbsp;%; p = 0,02) a strata prístupu pre trombózu zriedkavejšia (2,3&nbsp;% a 11,1&nbsp;%; p = 0,022) [3].</p>
<div class="table-responsive" role="region" aria-label="Rezací balón v porovnávacích štúdiách a metaanalýzach" tabindex="0"><table>
<caption>Rezací balón v porovnávacích štúdiách a metaanalýzach</caption>
<thead><tr><th scope="col">Práca</th><th scope="col">Porovnanie</th><th scope="col">Primárna priechodnosť</th><th scope="col">Poznámka</th></tr></thead>
<tbody>
<tr><th scope="row">Aftab a spol., 2014, randomizovaná</th><td>vysokotlakový balón, 71&nbsp;pacientov</td><td>66,4&nbsp;% a 39,9&nbsp;% po 6&nbsp;mesiacoch</td><td>iba odolné stenózy</td></tr>
<tr><th scope="row">Franco a spol., 2026, randomizovaná</th><td>konvenčný balón, 190&nbsp;pacientov</td><td>56,1&nbsp;% a 51,8&nbsp;% po 12&nbsp;mesiacoch</td><td>lepšia sekundárna priechodnosť</td></tr>
<tr><th scope="row">Pang a spol., 2024, metaanalýza</th><td>vysokotlakový balón, 180&nbsp;pacientov</td><td>RR 1,45 (95&nbsp;% IS 1,08 až 1,96) po 6&nbsp;mesiacoch</td><td>iba tri štúdie</td></tr>
<tr><th scope="row">Agarwal a spol., 2015, metaanalýza</th><td>konvenčný alebo vysokotlakový balón, 1 034 účastníkov</td><td>67,2&nbsp;% a 55,6&nbsp;% po 6&nbsp;mesiacoch</td><td>tri štúdie</td></tr>
<tr><th scope="row">Deng a spol., 2026, nerandomizovaná</th><td>vysokotlakový balón, 100 záznamov</td><td>54&nbsp;% a 34&nbsp;% po 12&nbsp;mesiacoch</td><td>recidivujúce stenózy, nekonzistentné záznamy</td></tr>
</tbody></table></div>
<p>Metaanalýzy podporujú lepšiu priechodnosť po šiestich mesiacoch [4, 5]. Technická úspešnosť sa pritom nelíšila. Sieťová metaanalýza 20 štúdií však priniesla nesúlad: výhoda rezacieho balóna z priameho porovnania sa v sieťovom modeli nepotvrdila, výskyt komplikácií bol vyšší a v podskupine natívnych fistúl sa významné rozdiely nenašli [6].</p>
<p>Spoločným menovateľom je indikácia. <strong>Prínos rezacieho balóna sa javí najpravdepodobnejší tam, kde bežná alebo vysokotlaková dilatácia zanechá významnú reziduálnu stenózu.</strong> Pri nevybraných stenózach je rozdiel v primárnej priechodnosti malý alebo žiadny.</p>
<h2>Recidíva je iná situácia ako prvá stenóza</h2>
<p>Deng a spolupracovníci sa venovali skupine, o ktorej randomizované údaje takmer chýbajú. Podporný nález priniesla skoršia retrospektívna práca so 149&nbsp;pacientmi s restenózou: asistovaná primárna priechodnosť počas 20&nbsp;mesiacov bola 90,6&nbsp;% pri rezacom a 37,9&nbsp;% pri vysokotlakovom balóne. S prognózou súvisela aj hrúbka intimy pred výkonom [7]. Taký veľký rozdiel však vzbudzuje podozrenie, že sa skupiny líšili aj inak než balónom.</p>
<p>Pri recidíve má navyše zmysel pýtať sa, či je správnou odpoveďou ďalší balón. Rozhoduje interval od posledného výkonu, lokalizácia, stav odtokovej žily a možnosť chirurgickej revízie. Alternatívou je aj balón s liekom. V štúdii IN.PACT AV Access bola po 36&nbsp;mesiacoch primárna priechodnosť liečenej lézie 43,1&nbsp;% pri balóne s paklitaxelom a 28,6&nbsp;% pri bežnom balóne [8]. Štúdia PAVE s 212&nbsp;pacientmi naopak prínos nepreukázala (HR 1,18; 95&nbsp;% IS 0,78 až 1,79) [9]. V oboch prípadoch sa pred podaním lieku vykonala vysokotlaková dilatácia.</p>
<h2>Bezpečnosť: malé čísla, konkrétne riziko</h2>
<p>Čepieľky zarezávajú do steny, ktorá je v okolí stenózy nerovnomerne hrubá. Hrozí preto extravazácia, hematóm a v krajnom prípade perforácia. V randomizovanej štúdii pri odolných stenózach sa vyskytla jedna perforácia žily na 36&nbsp;pacientov s rezacím balónom [2]. Brazílska štúdia uvádza menšie komplikácie pri 10,3&nbsp;% výkonov a žiadnu závažnú [3]. Sieťová metaanalýza naopak hodnotila rezací balón ako techniku s najvyšším rizikom komplikácií [6].</p>
<p>Z týchto údajov nemožno odvodiť presné riziko, vyplýva z nich však požiadavka na pracovisko. Kto rezací balón používa, má mať poruke stentgraft primeranej veľkosti a skúsenosť s jeho zavedením. Rovnako dôležitý je výber priemeru: rezací balón sa nemá predimenzovať v snahe nahradiť ním ďalšiu dilatáciu.</p>
<h2>Na polohe stenózy záleží</h2>
<p>Abstrakt neuvádza, kde sa stenózy nachádzali. Pri interpretácii to chýba, lebo jednotlivé miesta sa správajú odlišne:</p>
<ul>
<li><strong>Juxtaanastomotický úsek</strong> sa dá často riešiť aj chirurgicky, posunutím anastomózy vyššie. Pri opakovanej recidíve je to možnosť, ktorú treba s cievnym chirurgom prebrať pred ďalšou angioplastikou.</li>
<li><strong>Kanylačný úsek</strong> poškodzujú opakované vpichy. Zmena techniky punkcie môže byť rovnako dôležitá ako výkon.</li>
<li><strong>Oblúk hlavovej žily</strong> pri brachiocefalickej fistule má sklon k rýchlej recidíve a k ruptúre pri dilatácii. Rezací balón si tu vyžaduje osobitnú opatrnosť.</li>
<li><strong>Centrálna žila</strong> má iný mechanizmus zúženia, často po zavedenom katétri. Výsledky z periférnej fistuly sa na ňu nevzťahujú.</li>
</ul>
<p>Podobne treba odlíšiť spätné stiahnutie steny (recoil) hneď po výkone od skutočnej recidívy po mesiacoch. V prvom prípade rozhoduje mechanická sila a prípadne stentgraft, v druhom biológia hojenia.</p>
<h2>Kedy fistulu dilatovať</h2>
<p>Voľba balóna je až druhá otázka. Prvou je, či stenóza spôsobuje klinický problém. Aktualizácia KDOQI z roku 2019 neodporúča preventívnu angioplastiku stenózy, ktorú nesprevádzajú klinické príznaky poruchy prístupu [10, 11]. Dôvodom je nedostatok dôkazov, že takýto výkon zlepšuje priechodnosť.</p>
<p>Cochranov prehľad ponúka pri fistulách o niečo priaznivejší obraz: preventívna korekcia znížila riziko trombózy (RR 0,50; 95&nbsp;% IS 0,35 až 0,71) aj straty prístupu (RR 0,50; 95&nbsp;% IS 0,29 až 0,86). Údaje o strate prístupu však pochádzali prevažne z jedného pracoviska a autori ich nepovažovali za dostatočné na zmenu praxe. Upozornili aj na možný nárast počtu výkonov a ich komplikácií [12].</p>
<p>Klinické indikátory, ktoré výkon odôvodňujú, sú v praxi najmä predĺžené krvácanie po vytiahnutí ihiel, ťažkosti s kanyláciou, zmena šelestu alebo víru, opuch končatiny, stúpajúci venózny tlak, klesajúci prietok a nevysvetlený pokles dialyzačnej dávky.</p>
<h2>Čo by mal obsahovať záznam z výkonu</h2>
<p>Najpoučnejšia stránka tejto práce je opis toho, čo sa z dokumentácie nedalo zistiť. Pracovisko, ktoré chce svoje výsledky hodnotiť, potrebuje pri každej angioplastike zaznamenať:</p>
<ul>
<li>klinickú indikáciu a dátum predchádzajúcej intervencie na tej istej lézii,</li>
<li>lokalizáciu, dĺžku a stupeň stenózy pred výkonom a reziduálnu stenózu po ňom,</li>
<li>typ a priemer balóna, najvyšší tlak a trvanie inflácie, prípadný prechod na iný balón,</li>
<li>komplikácie vrátane extravazácie a potreby stentgraftu,</li>
<li>prietok v brachiálnej artérii pred výkonom a po ňom,</li>
<li>dátum a dôvod ďalšej intervencie, trombózy alebo opustenia prístupu.</li>
</ul>
<p>S týmito údajmi možno po roku odpovedať na otázku, na ktorú táto analýza odpovedať nemohla. Zoznam je naším návrhom, nie súčasťou publikácie.</p>
<h2>Hypotetický príklad</h2>
<p>Pacient s rádiocefalickou fistulou má tretiu stenózu toho istého úseku za 14&nbsp;mesiacov. Prvé dva výkony vysokotlakovým balónom boli technicky úspešné, reziduálna stenóza nepresiahla 30&nbsp;%. Teraz stúpol venózny tlak a predlžuje sa krvácanie po dialýze.</p>
<p>Indikácia na výkon je zrejmá. Údaje z čínskej kohorty by zvádzali k rezaciemu balónu. Predchádzajúce výkony však nezlyhali pre odolnosť steny, ale pre recidívu po úspešnej dilatácii, a práve pre túto situáciu randomizovaný dôkaz chýba. Rovnocennými možnosťami sú balón s liekom alebo chirurgická revízia. Rozhodnutie má vychádzať z dĺžky intervalu medzi výkonmi, z polohy stenózy a z toho, aké ďalšie cievne prístupy pacientovi zostávajú. Príklad je vymyslený.</p>
<h2>Obmedzenia</h2>
<ul>
<li>Pacienti neboli randomizovaní a záznamy sa vyberali. O type balóna mohol rozhodnúť nález, skúsenosť operatéra aj cena.</li>
<li>Záznamy o sledovaných udalostiach si miestami odporovali, takže neistý je aj samotný odhad priechodnosti.</li>
<li>Pôvodné párovanie pacientov nebolo dostupné, preto sa použili menej presné nepárové analýzy.</li>
<li>Súbor je malý a abstrakt neuvádza bezpečnostné výsledky. Pri rezacom balóne je to citeľná medzera.</li>
<li>Plný text sme nemali k dispozícii.</li>
</ul>
<h2>Záver pre prax</h2>
<p>Rezací balón je rozumnou voľbou druhej línie pri stenóze, ktorá nepovolí ani vysokému tlaku. Pri recidíve po technicky úspešnej dilatácii ho možno zvážiť individuálne. Rutinné uprednostnenie pred vysokotlakovým balónom táto štúdia neodôvodňuje a tvrdenie, že sa vyšší vstupný náklad vráti, zostáva nedokázané. Potrebná je randomizovaná štúdia práve u pacientov s opakovanou stenózou, so sekundárnou priechodnosťou a bezpečnosťou medzi hlavnými ukazovateľmi.</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><em>Guifei Deng, Hong Li, Chao Huang, Mei Wu, Xiao Yi Xie, Li Tang, Cong Wang. Patency and medical expenditure after cutting versus high-pressure balloon angioplasty for recurrent arteriovenous fistula stenosis. Annals of vascular surgery. 2026, publikované elektronicky pred zaradením do čísla. <a href="https://doi.org/10.1016/j.avsg.2026.12.102" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.avsg.2026.12.102</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/43234306/" target="_blank" rel="noopener noreferrer">PubMed 43234306</a>.</em></li>
<li><em>Syed Arafat Aftab, Kiang Hiong Tay, Farah G Irani, Richard Hoau Gong Lo, Apoorva Gogna, Benjamin Haaland, Seck Guan Tan, Siew Png Chng, Shanker Pasupathy, Hui Lin Choong, Bien Soo Tan. Randomized clinical trial of cutting balloon angioplasty versus high-pressure balloon angioplasty in hemodialysis arteriovenous fistula stenoses resistant to conventional balloon angioplasty. Journal of vascular and interventional radiology. 2014;25(2):190-8. <a href="https://doi.org/10.1016/j.jvir.2013.10.020" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.jvir.2013.10.020</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/24315548/" target="_blank" rel="noopener noreferrer">PubMed 24315548</a>.</em></li>
<li><em>Ricardo P Franco, Miguel C Riella, Domingos C Chula, Marcia T de Alcântara, Rodrigo P Campos, Thyago P de Moraes, Hugo Abensur. A randomized controlled trial of cutting balloons versus conventional angioplasty in arteriovenous fistula stenosis. The journal of vascular access. 2026;27(3):1105-1112. <a href="https://doi.org/10.1177/11297298251375507" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1177/11297298251375507</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/41178578/" target="_blank" rel="noopener noreferrer">PubMed 41178578</a>.</em></li>
<li><em>Shuyue Pang, Tianying Chang, Mingxin Chang, Xu Huang, Xiaodan Wang, Meijin Song, Zhongtian Wang, Shoulin Zhang. Efficacy of cutting balloon angioplasty versus high-pressure balloon angioplasty for the treatment of arteriovenous fistula stenoses in patients undergoing hemodialysis: Systematic review and meta-analysis. PloS one. 2024;19(1):e0296191. <a href="https://doi.org/10.1371/journal.pone.0296191" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1371/journal.pone.0296191</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/38271445/" target="_blank" rel="noopener noreferrer">PubMed 38271445</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10810470/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Shiv Kumar Agarwal, Girish N Nadkarni, Rabi Yacoub, Achint A Patel, James S Jenkins, Tyrone J Collins, Narender Annapureddy, Damodar Kumbala, Shirisha Bodana, Alexandre M Benjo. Comparison of Cutting Balloon Angioplasty and Percutaneous Balloon Angioplasty of Arteriovenous Fistula Stenosis: A Meta-Analysis and Systematic Review of Randomized Clinical Trials. Journal of interventional cardiology. 2015;28(3):288-95. <a href="https://doi.org/10.1111/joic.12202" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1111/joic.12202</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/25989717/" target="_blank" rel="noopener noreferrer">PubMed 25989717</a>.</em></li>
<li><em>Xin Chen, Chao Zhang, Jukun Wang, Tao Luo. Comparative efficacy and safety of four common balloon angioplasty techniques for an arteriovenous fistula or graft stenosis: a systematic review and network meta-analysis of randomized controlled trials. Annals of translational medicine. 2023;11(6):246. <a href="https://doi.org/10.21037/atm-22-381" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.21037/atm-22-381</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/37082662/" target="_blank" rel="noopener noreferrer">PubMed 37082662</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10113092/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Run-Zhang Zhu, Wang-Cheng Teng, Hao Sun, Xiao-Feng Li, Fen-Fen Duan, Zhan-Hui Gao, Da-Xi Ji. Relationship Between Intimal Thickness on Ultrasonography and Long-Term Patency of Arteriovenous Fistula Restenosis After Cutting Balloon Versus High Pressure Balloon Angioplasty. Annals of vascular surgery. 2023;96:322-327. <a href="https://doi.org/10.1016/j.avsg.2023.04.035" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.avsg.2023.04.035</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/37169248/" target="_blank" rel="noopener noreferrer">PubMed 37169248</a>.</em></li>
<li><em>Robert Lookstein, Hiroaki Haruguchi, Kotaro Suemitsu, Naoko Isogai, Vincent Gallo, Sreekumar Madassery, Sanjay Misra, Hong Wang, Phally S Roffe, Andrew Holden, IN.PACT AV Access Investigators. IN.PACT AV Access Randomized Trial of Drug-Coated Balloons for Dysfunctional Arteriovenous Fistulae: Clinical Outcomes through 36 Months. Journal of vascular and interventional radiology. 2023;34(12):2093-2102.e7. <a href="https://doi.org/10.1016/j.jvir.2023.07.007" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.jvir.2023.07.007</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/37460061/" target="_blank" rel="noopener noreferrer">PubMed 37460061</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11702510/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Narayan Karunanithy, Emily J Robinson, Farhan Ahmad, James O Burton, Francis Calder, Simon Coles, Neelanjan Das, Anthony Dorling, Colin Forman, Ounali Jaffer, Sarah Lawman, Raghuram Lakshminarayan, Rhys Lewlellyn, Janet L Peacock, Raymond Ramnarine, Irene Rebollo Mesa, Shoaib Shaikh, James Simpson, Kate Steiner, Rebecca Suckling, Laszlo Szabo, Douglas Turner, Ashar Wadoodi, Yanzhong Wang, Graeme Weir, C Jason Wilkins, Leanne M Gardner, Michael G Robson. A multicenter randomized controlled trial indicates that paclitaxel-coated balloons provide no benefit for arteriovenous fistulas. Kidney international. 2021;100(2):447-456. <a href="https://doi.org/10.1016/j.kint.2021.02.040" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.kint.2021.02.040</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/33781793/" target="_blank" rel="noopener noreferrer">PubMed 33781793</a>.</em></li>
<li><em>Charmaine E Lok, Thomas S Huber, Timmy Lee, Surendra Shenoy, Alexander S Yevzlin, Kenneth Abreo, Michael Allon, Arif Asif, Brad C Astor, Marc H Glickman, Janet Graham, Louise M Moist, Dheeraj K Rajan, Cynthia Roberts, Tushar J Vachharajani, Rudolph P Valentini, National Kidney Foundation. KDOQI Clinical Practice Guideline for Vascular Access: 2019 Update. American journal of kidney diseases. 2020;75(4 Suppl 2):S1-S164. <a href="https://doi.org/10.1053/j.ajkd.2019.12.001" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1053/j.ajkd.2019.12.001</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/32778223/" target="_blank" rel="noopener noreferrer">PubMed 32778223</a>.</em></li>
<li><em>Hyung Seok Lee, Sung Gyun Kim. A Korean perspective on the 2019 Kidney Disease Outcomes Quality Initiative guidelines for vascular access: what has changed and what should be changed in practice?. Kidney research and clinical practice. 2021;40(1):29-39. <a href="https://doi.org/10.23876/j.krcp.20.144" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.23876/j.krcp.20.144</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/33653020/" target="_blank" rel="noopener noreferrer">PubMed 33653020</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8041626/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Pietro Ravani, Robert R Quinn, Matthew J Oliver, Divya J Karsanji, Matthew T James, Jennifer M MacRae, Suetonia C Palmer, Giovanni F M Strippoli. Pre-emptive correction for haemodialysis arteriovenous access stenosis. The Cochrane database of systematic reviews. 2016;2016(1):CD010709. <a href="https://doi.org/10.1002/14651858.CD010709.pub2" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1002/14651858.CD010709.pub2</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/26741512/" target="_blank" rel="noopener noreferrer">PubMed 26741512</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC6486172/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
</ol>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=skorovaci-balon-balon-s-liekom-stenoza-dialyzacneho-pristupu">Skórovací balón pred balónom s liekom pri stenóze dialyzačného prístupu</a></li>
<li><a href="article.php?slug=balon-s-liekom-juxtaanastomoticka-stenoza-radiocefalickej-fistuly">Balón s liekom pri juxtaanastomotickej stenóze radiocefalickej fistuly: dvojročné výsledky</a></li>
<li><a href="article.php?slug=b-flow-stenoza-fistuly-pred-angioplastikou">Zobrazenie stenózy fistuly metódou B-Flow pred angioplastikou</a></li>
<li><a href="article.php?slug=priechodnost-fistuly-a-stepu-sietova-metaanalyza">Lieky na udržanie priechodnosti dialyzačnej fistuly a štepu</a></li>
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
    'log_prefix' => 'add_rezaci-vysokotlakovy-balon-recidiva-stenozy-fistuly_article',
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
