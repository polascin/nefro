<?php

/**
 * add_normoalbuminuria-acr-pod-3-ckd-mortalita-svedsky-register_article.php
 * Hlavný zdroj: PMID 43165173, doi 10.1001/jamanetworkopen.2026.48479.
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
    'title'        => 'Normálna albuminúria nie je jedna kategória: ACR pod 3 mg/mmol a prognóza pri CKD',
    'slug'         => 'normoalbuminuria-acr-pod-3-ckd-mortalita-svedsky-register',
    'author'       => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top'       => 0,
    'excerpt'      => 'Vo švédskom registri 11 222 pacientov s CKD rástla mortalita už v pásme ACR pod 3 mg/mmol: pri 2,5 až 2,9 mg/mmol bola o 49 % vyššia než pod 0,5 mg/mmol. Prečo to mení prognózu, nie však indikáciu liečby.',
    'content'      => <<<'HTML'
<p>Pomer albumínu ku kreatinínu v moči (ACR) pod 3&nbsp;mg/mmol sa v náleze zvyčajne číta ako „v norme“. U pacientov s pokročilejšou chronickou chorobou obličiek (CKD) však ani vnútri tohto pásma nie je hodnota ako hodnota. V celoštátnej švédskej kohorte 11&nbsp;222&nbsp;pacientov mali tí s ACR 2,5 až 2,9&nbsp;mg/mmol o 49&nbsp;% vyššie riziko smrti než pacienti s ACR pod 0,5&nbsp;mg/mmol (upravený pomer rizík, aHR, 1,49; 95&nbsp;% interval spoľahlivosti, IS, 1,31 až 1,69) [1].</p>
<p>Zistenie patrí k prognóze, nie k liečbe. Štúdia neukázala, že zníženie ACR z 2,5 na 0,5&nbsp;mg/mmol pacientovi pomôže. Ukázala, že tri kategórie albuminúrie, s ktorými denne pracujeme, zakrývajú rozdiel, ktorý sa v absolútnych číslach u starších ľudí s nízkou filtráciou nedá prehliadnuť.</p>
<figure>
<a href="img/normoalbuminuria-acr-pod-3-ckd-mortalita-svedsky-register.webp" rel="noopener noreferrer" target="_blank"><img src="img/normoalbuminuria-acr-pod-3-ckd-mortalita-svedsky-register.webp" alt="Prierez glomerulovou filtračnou bariérou: zlaté molekuly albumínu zostávajú v kapiláre a iba ojedinele prenikajú pomedzi výbežky podocytov." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna: albumín prenikajúci v malom množstve cez filtračnú bariéru. Nejde o mikroskopickú snímku.</figcaption>
</figure>
<h2>Odkiaľ sa vzala hranica 3&nbsp;mg/mmol</h2>
<p>KDIGO delí albuminúriu do troch kategórií. A1 znamená ACR pod 3&nbsp;mg/mmol (pod 30&nbsp;mg/g), teda normálnu až mierne zvýšenú albuminúriu, A2 rozpätie 3 až 30&nbsp;mg/mmol a A3 hodnoty vyššie [2]. Autori švédskej práce pripomínajú, že hranica vznikla v 80. rokoch z rozloženia hodnôt u zdanlivo zdravých ľudí. Neoznačuje bod, v ktorom sa začína biologické riziko [1].</p>
<p>Že je vzťah spojitý, sa vie z bežnej populácie už dlhšie. V americkom prieskume NHANES so 43&nbsp;396 dospelými s ACR pod 30&nbsp;mg/g mal najvyšší kvartil (od 10&nbsp;mg/g, približne 1&nbsp;mg/mmol) vyššiu celkovú mortalitu než najnižší: HR 1,57 (95&nbsp;% IS 1,41 až 1,76) [3]. Konzorcium CKD-PC potvrdilo stupňovitý vzťah medzi ACR a desiatimi nepriaznivými výsledkami v údajoch viac ako 9 miliónov ľudí [4].</p>
<p>Menej sa vedelo o ľuďoch, ktorí CKD už majú. Najbližšie bola americká kohorta CRIC: spomedzi 1&nbsp;629&nbsp;účastníkov s ACR pod 30&nbsp;mg/g sa do desiatich rokov CKD zhoršila u 8,7&nbsp;% pri ACR do 5&nbsp;mg/g, u 11,5&nbsp;% pri 5 až 15&nbsp;mg/g a u 19,5&nbsp;% pri 15&nbsp;mg/g a viac [5]. CRIC však hodnotila iba obličkové výsledky a ACR zmerala raz.</p>
<h2>Koho sledoval švédsky register</h2>
<p>Švédsky obličkový register pokrýva približne 98&nbsp;% nefrologických pracovísk v krajine a je prepojený s registrami hospitalizácií, liekov a úmrtí. Chrysostomou a spolupracovníci z neho vybrali dospelých zaradených v rokoch 2008 až 2024, ktorým aspoň raz namerali ACR pod 3&nbsp;mg/mmol. Vylúčili ľudí po transplantácii obličky a na dialýze. Medián sledovania bol 5,0&nbsp;roka [1].</p>
<p>Nejde o ľudí s takmer zdravými obličkami. Medián veku bol 74&nbsp;rokov, medián odhadovanej glomerulovej filtrácie (eGFR) 30&nbsp;ml/min/1,73 m². Polovica pacientov mala eGFR pod 30. Diabetes malo 36&nbsp;%, kardiovaskulárne ochorenie 55&nbsp;% a srdcové zlyhávanie 29&nbsp;%. Inhibítor systému renín-angiotenzín užívalo 63&nbsp;%, hypolipidemikum 51&nbsp;% a inhibítor SGLT2 iba 5&nbsp;% pacientov.</p>
<p>Je to teda pacient, ktorého nefrológ dobre pozná: starší, s nízkou filtráciou, takmer bez albuminúrie, často s hypertenziou a chorobou srdca. Práve pri ňom nízke ACR zvádza k úsudku, že prognóza je priaznivá.</p>
<h2>Čo ukázali výsledky</h2>
<p>Počas sledovania zomrelo 3&nbsp;815&nbsp;pacientov, závažnú kardiovaskulárnu príhodu (MACE: kardiovaskulárna smrť alebo hospitalizácia pre infarkt myokardu či cievnu mozgovú príhodu) malo 2&nbsp;816 a náhradu funkcie obličiek začalo 777&nbsp;pacientov [1].</p>
<div class="table-responsive" role="region" aria-label="Riziko podľa ACR v pásme pod 3 mg/mmol" tabindex="0"><table>
<caption>Riziko podľa vstupného ACR, aHR (95&nbsp;% IS), referencia ACR pod 0,5&nbsp;mg/mmol [1]</caption>
<thead><tr><th scope="col">ACR (mg/mmol)</th><th scope="col">Smrť z akejkoľvek príčiny</th><th scope="col">MACE</th><th scope="col">Náhrada funkcie obličiek</th></tr></thead>
<tbody>
<tr><th scope="row">0,5 až &lt; 1,0</th><td>1,19 (1,04 až 1,35)</td><td>1,23 (1,06 až 1,42)</td><td>0,91 (0,67 až 1,25)</td></tr>
<tr><th scope="row">1,0 až &lt; 1,5</th><td>1,17 (1,03 až 1,33)</td><td>1,17 (1,01 až 1,36)</td><td>1,00 (0,74 až 1,35)</td></tr>
<tr><th scope="row">1,5 až &lt; 2,0</th><td>1,33 (1,17 až 1,51)</td><td>1,31 (1,13 až 1,52)</td><td>1,02 (0,75 až 1,38)</td></tr>
<tr><th scope="row">2,0 až &lt; 2,5</th><td>1,41 (1,24 až 1,60)</td><td>1,37 (1,18 až 1,59)</td><td>1,34 (1,00 až 1,78)</td></tr>
<tr><th scope="row">2,5 až &lt; 3,0</th><td>1,49 (1,31 až 1,69)</td><td>1,47 (1,27 až 1,70)</td><td>1,40 (1,06 až 1,86)</td></tr>
</tbody></table></div>
<p>Tabuľka ukazuje dva odlišné obrazy. Riziko smrti a kardiovaskulárnych príhod je vyššie hneď od druhého pásma. Riziko dialýzy alebo transplantácie sa odlišuje až od 2&nbsp;mg/mmol a po úprave o ostatné premenné z veľkej časti zoslabne: pri najvyššom pásme z HR 2,59 na 1,40. Podstatnú časť surového rozdielu teda vysvetľuje nižšia eGFR a iné vlastnosti pacientov, nie samotný albumín v moči.</p>
<p>Pri zdvojnásobení ACR stúplo riziko smrti o 10&nbsp;%, riziko MACE o 9&nbsp;% a riziko náhrady funkcie obličiek o 7&nbsp;% (95&nbsp;% IS 0 až 14&nbsp;%). Rýchlejšie klesala aj filtrácia: pri ACR 2,5 až 2,9&nbsp;mg/mmol o 0,71&nbsp;ml/min/1,73 m² za rok viac než v referenčnej skupine (95&nbsp;% IS 0,48 až 0,93) [1].</p>
<h3>Absolútne riziko a chyba v abstrakte</h3>
<p>Do piatich rokov zomrelo 28,9&nbsp;% pacientov s ACR 0,5 až 0,9&nbsp;mg/mmol a 36,2&nbsp;% pacientov s ACR 2,5 až 2,9&nbsp;mg/mmol. MACE prekonalo 23,3&nbsp;% a 27,7&nbsp;%. Pri náhrade funkcie obličiek to bolo 3,7&nbsp;% a 8,5&nbsp;% [1].</p>
<p>Posledný údaj si zaslúži poznámku. Abstrakt pripisuje hodnotu 3,7&nbsp;% pásmu 2,0 až 2,4&nbsp;mg/mmol, hlavný text ju uvádza pri pásme 0,5 až 0,9&nbsp;mg/mmol. Výskyt v tabuľke štúdie (1,1 oproti 2,3&nbsp;prípadu na 100&nbsp;osoborokov) podporuje verziu z textu, preto sa jej držíme. Kto cituje iba abstrakt, prevezme nesprávne priradenie. Abstrakt aj text majú navyše pri mortalite prehodené poradie hraníc intervalov spoľahlivosti. Opravu práce sme k 26. 12. 2026 v PubMede nenašli.</p>
<h2>Zhoda a rozdiely oproti štúdii CRIC</h2>
<p>Švédska práca a CRIC sa v hlavnom posolstve zhodujú, v detailoch nie. V CRIC bolo riziko progresie zreteľne vyššie už od 5&nbsp;mg/g, vo švédskom registri sa riziko náhrady funkcie obličiek odlíšilo až okolo 20&nbsp;mg/g. Vysvetlení je viac:</p>
<ul>
<li><strong>Iný sledovaný výsledok.</strong> CRIC spájala zlyhanie obličiek s poklesom eGFR o 50&nbsp;%. Švédi hodnotili iba začatie dialýzy alebo transplantáciu, ktoré sú zriedkavejšie a závisia aj od rozhodnutia lekára a pacienta.</li>
<li><strong>Iné východisko.</strong> Účastníci CRIC mali priemernú eGFR okolo 50, švédski pacienti medián 30&nbsp;ml/min/1,73 m². Relatívny význam ACR s klesajúcou filtráciou slabne.</li>
<li><strong>Konkurenčné riziko.</strong> Pri mediáne veku 74&nbsp;rokov pacient častejšie zomrie, než začne dialýzu. Na jeden prípad náhrady funkcie obličiek tu pripadlo takmer päť úmrtí.</li>
</ul>
<p>Pre staršieho pacienta s nízkym ACR je teda pravdepodobnejšou hrozbou srdce než dialyzačné stredisko. To má byť vidieť aj na tom, čomu sa pri kontrole venuje najviac času.</p>
<h2>Nielen hodnota, ale aj jej vývoj</h2>
<p>Autori využili aj opakované merania, spolu 44&nbsp;447, s mediánom troch na pacienta. ACR v priemere stúpalo o 34&nbsp;% ročne. Vyššia aktuálna hodnota, strmší vzostup aj väčšia kumulatívna expozícia sa spájali s horším výsledkom. Najsilnejšie vyšiel sklon: pri náhrade funkcie obličiek aHR 16,77 (95&nbsp;% IS 12,07 až 23,26), pri mortalite 4,07 a pri MACE 2,75 [1].</p>
<p>Číslo 16,77 priťahuje pozornosť, no pri lôžku ho použiť nemožno. Vzťahuje sa na zdvojnásobenie <em>rýchlosti</em> zmeny odhadnutej zloženým štatistickým modelom, nie na zdvojnásobenie ACR medzi dvoma kontrolami. Pri aktuálnej hodnote je odhad triezvejší: zdvojnásobenie ACR zodpovedalo aHR 1,52 pre náhradu funkcie obličiek a 1,20 pre smrť.</p>
<p>K priemernému vzostupu o 34&nbsp;% ročne pridávame vlastnú výhradu. Pacienti vstupovali do štúdie v deň, keď im prvýkrát namerali ACR pod 3&nbsp;mg/mmol. Časť z nich mohla mať vtedy náhodne nízku hodnotu alebo práve úspešnú liečbu. Ďalšie merania sa potom prirodzene vracajú nahor. Ide o regresiu k priemeru, ktorá sa so skutočným zhoršovaním môže zmiešať. Štúdia ju osobitne nerozoberá.</p>
<p>Že zmena albuminúrie nesie informáciu, potvrdzuje aj metaanalýza konzorcia CKD-PC s údajmi takmer 700&nbsp;000 ľudí: pokles ACR o 30&nbsp;% počas dvoch rokov sa spájal s nižším rizikom terminálneho zlyhania obličiek (HR 0,83; 95&nbsp;% IS 0,74 až 0,94). Súvislosť však bola silnejšia pri vyššom východiskovom ACR a slabšia pri nízkom [10]. Prenášať ju do pásma A1 preto nemožno bez výhrad.</p>
<p>Autori rozdiel znázornili na dvoch simulovaných pacientoch. Pri nízkom a stabilnom ACR odhadol model päťročné prežívanie na 82,5&nbsp;%, pri vysokom a stúpajúcom na 66,0&nbsp;%. Bez náhrady funkcie obličiek by zostalo 99,1&nbsp;% oproti 94,8&nbsp;% [1]. Sú to modelové krajnosti, nie predpoveď pre konkrétneho človeka. Dobre však ukazujú, kde je absolútny rozdiel veľký a kde malý.</p>
<h2>Prečo jedno meranie nestačí</h2>
<p>Pásma štúdie sú široké pol miligramu na milimol. Biologické kolísanie u jedného človeka je väčšie. V súbore 50 stabilných pacientov s CKD bol vnútroosobný variačný koeficient ACR z náhodnej vzorky 29,7&nbsp;%. Aby sa dala druhá hodnota považovať za skutočne odlišnú, musela byť vyššia aspoň o 124&nbsp;% alebo nižšia aspoň o 55&nbsp;% [6].</p>
<p>V praxi to znamená, že pri prvom výsledku 1,0&nbsp;mg/mmol môže byť ďalšie meranie kdekoľvek medzi približne 0,45 a 2,2&nbsp;mg/mmol bez toho, aby sa v obličkách čokoľvek zmenilo (náš prepočet). Pacient tak môže náhodou prejsť cez päť zo šiestich pásem štúdie. <strong>Pre skupinu je odhad rizika presný, pre jednotlivca z jednej vzorky nie.</strong></p>
<p>KDIGO považuje za dôvod na vyšetrenie zdvojnásobenie ACR, pričom prvým krokom má byť zopakovanie testu [2]. Zdvojnásobenie z 0,4 na 0,8&nbsp;mg/mmol má však iný význam než z 20 na 40. Pri veľmi nízkych hodnotách sa k biologickému kolísaniu pridáva neistota merania albumínu blízko hranice stanoviteľnosti.</p>
<h2>Čo môže nízka albuminúria znamenať</h2>
<p>Výklad mechanizmu zostáva hypotézou. Autori uvažujú o ACR ako o ukazovateli poškodenia endotelu a tuhosti ciev, na ktorom sa podieľajú hemodynamické zmeny, zápal, oxidačný stres a aktivácia systému renín-angiotenzín [1]. Tomu zodpovedá, že súvislosť so smrťou a kardiovaskulárnymi príhodami sa objavila pri nižších hodnotách než súvislosť so zlyhaním obličiek.</p>
<p>Pri vyššej eGFR bol relatívny význam ACR väčší, a to pri MACE (p pre interakciu 0,04) aj pri náhrade funkcie obličiek (p = 0,01). Pri pokročilej CKD prevažuje prognostická váha samotnej filtrácie. Neznamená to, že pacient s eGFR 20&nbsp;ml/min/1,73 m² a ACR 0,3&nbsp;mg/mmol je v bezpečí. Aj v referenčnej skupine s najnižším ACR pripadlo na 100&nbsp;osoborokov 5,6 úmrtia.</p>
<h2>Mení to liečbu?</h2>
<p>Lákavý, ale nesprávny záver by bol, že treba liečiť ACR 2,5&nbsp;mg/mmol. Štúdia žiadnu liečbu netestovala. Indikácie v pásme A1 vychádzajú z iných údajov:</p>
<ul>
<li><strong>Inhibítor ACE alebo blokátor receptora AT1.</strong> KDIGO pri A1 navrhuje zvážiť ho z osobitného dôvodu, napríklad pri hypertenzii alebo srdcovom zlyhávaní so zníženou ejekčnou frakciou [2]. Samotné ACR v hornej časti A1 takým dôvodom nie je.</li>
<li><strong>Inhibítor SGLT2.</strong> Tu nízka albuminúria nie je prekážkou. KDIGO ho odporúča pri srdcovom zlyhávaní bez ohľadu na albuminúriu a pri diabete 2. typu s eGFR od 20&nbsp;ml/min/1,73 m² (1A) a navrhuje ho pri eGFR 20 až 45&nbsp;ml/min/1,73 m² s ACR pod 20&nbsp;mg/mmol (2B) [2].</li>
<li><strong>Finerenón.</strong> Pri CKD bez diabetu sa skúšal u ľudí s ACR od 200 do 3&nbsp;500&nbsp;mg/g, teda približne od 20&nbsp;mg/mmol [7]. Pre pásmo A1 z tejto štúdie oporu nemáme.</li>
</ul>
<p>Pri inhibítoroch SGLT2 dôkazy medzičasom zosilneli. Metaanalýza konzorcia SMART-C z desiatich randomizovaných štúdií so 70&nbsp;361&nbsp;účastníkmi zistila spomalenie progresie CKD aj pri ACR do 30&nbsp;mg/g: HR 0,58 (95&nbsp;% IS 0,44 až 0,76), bez náznaku, že by účinok s nižšou albuminúriou slabol (p pre trend 0,49) [8]. V štúdii EMPA-KIDNEY spomalil empagliflozín pri ACR pod 30&nbsp;mg/g dlhodobý pokles eGFR relatívne o 86&nbsp;% (95&nbsp;% IS 36 až 136), hoci absolútny rozdiel bol menší než pri vysokej albuminúrii [9].</p>
<p>Z týchto údajov pre prax vyplýva dôležitý posun. Pacient s eGFR 32&nbsp;ml/min/1,73 m² a ACR 1&nbsp;mg/mmol nemá prísť o zváženie inhibítora SGLT2 preto, že „nemá albuminúriu“. Vo švédskej kohorte ho malo iba 5&nbsp;% ľudí. Časť obdobia, v ktorom vznikala, predchádza dnešným indikáciám, takže toto číslo nevypovedá o súčasnej kvalite starostlivosti. Ukazuje však, že prognostické odhady pochádzajú prevažne z obdobia bez tejto liečby.</p>
<h3>Má zmysel cielene znižovať albuminúriu v pásme A1?</h3>
<p>Pri A2 a A3 má pokles albuminúrie po začatí liečby význam ako včasný znak jej účinku. V pásme A1 chýba to isté potvrdenie. Relatívna zmena o tretinu tu predstavuje desatiny miligramu na milimol a strácala by sa v bežnom kolísaní. Kto by dávku lieku upravoval podľa toho, či ACR kleslo z 2,4 na 1,7&nbsp;mg/mmol, reagoval by z veľkej časti na šum. Autori štúdie sami uzatvárajú, že optimálny prah na začatie a zosilnenie liečby zostáva neurčený [1].</p>
<p>Rovnako opatrne treba postupovať opačným smerom. Pacient, ktorému po inhibítore systému renín-angiotenzín kleslo ACR z 25 na 2&nbsp;mg/mmol, sa nedostal do rovnakej situácie ako človek, ktorý vyššiu hodnotu nikdy nemal. Štúdia vstupné ACR pred liečbou nerozlišuje. Vysadiť liečbu preto, že „albumín je už v norme“, by bol chybný záver.</p>
<h3>Skupiny, na ktoré sa výsledky nevzťahujú</h3>
<p>Dialyzovaní pacienti a ľudia po transplantácii obličky boli vylúčení. Po transplantácii má albuminúria iné možné príčiny vrátane rejekcie, recidívy základného ochorenia a proteinúrie z vlastných obličiek, takže pásma zo švédskeho registra sa na štep preniesť nedajú. Chýbajú aj deti.</p>
<h2>Ako čítať ACR pod 3&nbsp;mg/mmol</h2>
<p>Nasledujúci postup je naša interpretácia uvedených zdrojov, nie odporúčanie odbornej spoločnosti:</p>
<ol>
<li><strong>Chcieť od laboratória číslo.</strong> Údaj „&lt; 3&nbsp;mg/mmol“ skrýva informáciu. Ak metóda umožňuje spoľahlivé meranie nižších hodnôt, má byť v náleze výsledok.</li>
<li><strong>Hodnotiť spolu s eGFR a kontextom.</strong> Hodnota 2,6&nbsp;mg/mmol pri eGFR 80 a pri eGFR 25&nbsp;ml/min/1,73 m² nemá rovnaký význam.</li>
<li><strong>Zopakovať skôr, než sa vysloví záver.</strong> Najlepšie z prvej rannej vzorky, mimo horúčky, močovej infekcie a veľkej fyzickej záťaže.</li>
<li><strong>Sledovať smer.</strong> Trvalý vzostup potvrdený viacerými meraniami je dôležitejší než poloha jednej hodnoty v pásme.</li>
<li><strong>Využiť ho ako podnet na kontrolu známych rizík.</strong> Krvný tlak, statín, inhibítor SGLT2 podľa indikácie, fajčenie, srdcové zlyhávanie. Tieto kroky majú oporu aj bez zmeny ACR.</li>
<li><strong>Nesľubovať pacientovi, že nižšie ACR znamená dlhší život.</strong> V pásme A1 to nikto nepreukázal.</li>
</ol>
<p>Hypotetický príklad: sedemdesiatštyriročná pacientka s hypertenziou má eGFR 31&nbsp;ml/min/1,73 m² a tri merania ACR počas roka 0,8, 1,4 a 2,3&nbsp;mg/mmol. Každé by bolo v náleze označené ako normálne. Vzostup z prvej na tretiu hodnotu však presahuje bežné kolísanie a výsledok treba overiť. Dôvod na zváženie inhibítora SGLT2 mala už pri prvej návšteve, a to pre eGFR.</p>
<h2>Obmedzenia štúdie</h2>
<ul>
<li>Observačný dizajn: súvislosť medzi ACR a výsledkami nedokazuje príčinu.</li>
<li>Zaradení boli iba pacienti v starostlivosti nefrológa, prevažne s eGFR pod 45&nbsp;ml/min/1,73 m². Na včasnú CKD u všeobecného lekára sa čísla nedajú preniesť.</li>
<li>ACR sa meralo z jednorazovej vzorky v rôznych laboratóriách, hoci pod národnou kontrolou kvality.</li>
<li>Nízky podiel novej nefroprotektívnej liečby. Úprava o jej užívanie výsledky nezmenila, pri 5&nbsp;% liečených však nemohla veľa ukázať.</li>
<li>Údaje o etnicite švédske zákony neumožňujú zbierať.</li>
<li>Doplnkové tabuľky a obrázky sme nemali k dispozícii, vychádzame z plného textu článku.</li>
</ul>
<h2>Záver</h2>
<p>Pri CKD s nízkou filtráciou nie je ACR pod 3&nbsp;mg/mmol jednou kategóriou, ale spojitou stupnicou. Vyššie hodnoty na nej súvisia s vyššou mortalitou a kardiovaskulárnym rizikom, od 2&nbsp;mg/mmol aj s náhradou funkcie obličiek. Slovo „normálna“ by preto nemalo ukončiť úvahu o pacientovi. Rozhodnutie o liečbe sa v tomto pásme opiera o eGFR, diabetes, krvný tlak a srdce, nie o snahu posunúť ACR z dvoch na jednotku.</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><em>Charikleia Chrysostomou, Peter Barany, Juan-Jesus Carrero, Marie Evans, Anne-Laure Faucon. Normoalbuminuria and Adverse Outcomes in Patients With Chronic Kidney Disease. JAMA network open. 2026;9(12):e2648479. <a href="https://doi.org/10.1001/jamanetworkopen.2026.48479" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1001/jamanetworkopen.2026.48479</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/43165173/" target="_blank" rel="noopener noreferrer">PubMed 43165173</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13856696/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group. KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney international. 2024;105(4S):S117-S314. <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.kint.2023.10.018</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed 38490803</a>.</em></li>
<li><em>Minjung Kang, Soie Kwon, Jeonghwan Lee, Jung-Im Shin, Yong Chul Kim, Jae Yoon Park, Eunjin Bae, Eun Young Kim, Dong Ki Kim, Chun Soo Lim, Jung Pyo Lee. Albuminuria within the Normal Range Can Predict All-Cause Mortality and Cardiovascular Mortality. Kidney360. 2022;3(1):74-82. <a href="https://doi.org/10.34067/KID.0003912021" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.34067/KID.0003912021</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/35368577/" target="_blank" rel="noopener noreferrer">PubMed 35368577</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8967601/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Writing Group for the CKD Prognosis Consortium, Morgan E Grams, Josef Coresh, Kunihiro Matsushita, Shoshana H Ballew, Yingying Sang, Aditya Surapaneni, Natalia Alencar de Pinho, Amanda Anderson, Lawrence J Appel, Johan Ärnlöv, Fereidoun Azizi, Nisha Bansal, Samira Bell, Henk J G Bilo, Nigel J Brunskill, Juan J Carrero, Steve Chadban, John Chalmers, Jing Chen, Elizabeth Ciemins, Massimo Cirillo, Natalie Ebert, Marie Evans, Alejandro Ferreiro, Edouard L Fu, Masafumi Fukagawa, Jamie A Green, Orlando M Gutierrez, William G Herrington, Shih-Jen Hwang, Lesley A Inker, Kunitoshi Iseki, Tazeen Jafar, Simerjot K Jassal, Vivekanand Jha, Aya Kadota, Ronit Katz, Anna Köttgen, Tsuneo Konta, Florian Kronenberg, Brian J Lee, Jennifer Lees, Adeera Levin, Helen C Looker, Rupert Major, Cheli Melzer Cohen, Makiko Mieno, Mariko Miyazaki, Olivier Moranne, Isao Muraki, David Naimark, Dorothea Nitsch, Wonsuk Oh, Michelle Pena, Tanjala S Purnell, Charumathi Sabanayagam, Michihiro Satoh, Simon Sawhney, Elke Schaeffner, Ben Schöttker, Jenny I Shen, Michael G Shlipak, Smeeta Sinha, Benedicte Stengel, Keiichi Sumida, Marcello Tonelli, Jose M Valdivielso, Arjan D van Zuilen, Frank L J Visseren, Angela Yee-Moon Wang, Chi-Pang Wen, David C Wheeler, Hiroshi Yatsuya, Kunihiro Yamagata, Jae Won Yang, Ann Young, Haitao Zhang, Luxia Zhang, Andrew S Levey, Ron T Gansevoort. Estimated Glomerular Filtration Rate, Albuminuria, and Adverse Outcomes: An Individual-Participant Data Meta-Analysis. JAMA. 2023;330(13):1266-1277. <a href="https://doi.org/10.1001/jama.2023.17002" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1001/jama.2023.17002</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/37787795/" target="_blank" rel="noopener noreferrer">PubMed 37787795</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10548311/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Ashish Verma, Insa M Schmidt, Sophie Claudel, Ragnar Palsson, Sushrut S Waikar, Anand Srivastava. Association of Albuminuria With Chronic Kidney Disease Progression in Persons With Chronic Kidney Disease and Normoalbuminuria : A Cohort Study. Annals of internal medicine. 2024;177(4):467-475. <a href="https://doi.org/10.7326/M23-2814" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.7326/M23-2814</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/38560911/" target="_blank" rel="noopener noreferrer">PubMed 38560911</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12124184/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Sushrut S Waikar, Casey M Rebholz, Zihe Zheng, Shelley Hurwitz, Chi-Yuan Hsu, Harold I Feldman, Dawei Xie, Kathleen D Liu, Theodore E Mifflin, John H Eckfeldt, Paul L Kimmel, Ramachandran S Vasan, Joseph V Bonventre, Lesley A Inker, Josef Coresh, Chronic Kidney Disease Biomarkers Consortium Investigators. Biological Variability of Estimated GFR and Albuminuria in CKD. American journal of kidney diseases. 2018;72(4):538-546. <a href="https://doi.org/10.1053/j.ajkd.2018.04.023" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1053/j.ajkd.2018.04.023</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/30031564/" target="_blank" rel="noopener noreferrer">PubMed 30031564</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC6469385/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Hiddo J L Heerspink, Brendon L Neuen, Rajiv Agarwal, David Z I Cherney, Carolyn S P Lam, Katherine R Tuttle, Christoph Wanner, Pantelis Sarafidis, Niels Jongs, J David Smeijer, Meike Brinker, Nicole Rethemeier, Patrick Schloemer, Paula Vesterinen, David Goldsbury, Sara Dizayee, Jon W Mares, Vlado Perkovic, FIND-CKD Investigators. Finerenone in Persons with Chronic Kidney Disease without Diabetes. The New England journal of medicine. 2026;395(6):533-545. <a href="https://doi.org/10.1056/NEJMoa2604625" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1056/NEJMoa2604625</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/42246672/" target="_blank" rel="noopener noreferrer">PubMed 42246672</a>.</em></li>
<li><em>Brendon L Neuen, Robert A Fletcher, Stefan D Anker, Deepak L Bhatt, Javed Butler, David Z I Cherney, Kieran F Docherty, Silvio E Inzucchi, Meg J Jardine, Kenneth W Mahaffey, Finnian R McCausland, Darren K McGuire, John J V McMurray, Bruce Neal, Milton Packer, Siddharth M Patel, Vlado Perkovic, Marc S Sabatine, Rebecca J Sardell, Scott D Solomon, Muthiah Vaduganathan, Christoph Wanner, David C Wheeler, Faiez Zannad, Richard Haynes, Natalie Staplin, William G Herrington, Hiddo J L Heerspink, SGLT2 Inhibitor Meta-Analysis Cardio-Renal Trialists’ Consortium (SMART-C). SGLT2 Inhibitors and Kidney Outcomes by Glomerular Filtration Rate and Albuminuria: A Meta-Analysis. JAMA. 2026;335(3):233-244. <a href="https://doi.org/10.1001/jama.2025.20834" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1001/jama.2025.20834</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/41203232/" target="_blank" rel="noopener noreferrer">PubMed 41203232</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12595549/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>EMPA-KIDNEY Collaborative Group. Effects of empagliflozin on progression of chronic kidney disease: a prespecified secondary analysis from the empa-kidney trial. The lancet. Diabetes &amp; endocrinology. 2024;12(1):39-50. <a href="https://doi.org/10.1016/S2213-8587(23)00321-2" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/S2213-8587(23)00321-2</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/38061371/" target="_blank" rel="noopener noreferrer">PubMed 38061371</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC7615591/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Josef Coresh, Hiddo J L Heerspink, Yingying Sang, Kunihiro Matsushita, Johan Arnlov, Brad C Astor, Corri Black, Nigel J Brunskill, Juan-Jesus Carrero, Harold I Feldman, Caroline S Fox, Lesley A Inker, Areef Ishani, Sadayoshi Ito, Simerjot Jassal, Tsuneo Konta, Kevan Polkinghorne, Solfrid Romundstad, Marit D Solbu, Nikita Stempniewicz, Benedicte Stengel, Marcello Tonelli, Mitsumasa Umesawa, Sushrut S Waikar, Chi-Pang Wen, Jack F M Wetzels, Mark Woodward, Morgan E Grams, Csaba P Kovesdy, Andrew S Levey, Ron T Gansevoort, Chronic Kidney Disease Prognosis Consortium and Chronic Kidney Disease Epidemiology Collaboration. Change in albuminuria and subsequent risk of end-stage kidney disease: an individual participant-level consortium meta-analysis of observational studies. The lancet. Diabetes &amp; endocrinology. 2019;7(2):115-127. <a href="https://doi.org/10.1016/S2213-8587(18)30313-9" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/S2213-8587(18)30313-9</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/30635225/" target="_blank" rel="noopener noreferrer">PubMed 30635225</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC6379893/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
</ol>
<p><em>Východiskový sekundárny zdroj: ReachMD. Higher ACR Within Normoalbuminuria Linked to CKD Outcomes. 22. 12. 2026. <a href="https://reachmd.com/news/higher-acr-within-normoalbuminuria-linked-to-ckd-outcomes/2489395/" target="_blank" rel="noopener noreferrer">správa ReachMD</a>. Údaje o štúdii sme overili v plnom texte pôvodnej práce.</em></p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=vysoko-normalna-albuminuria-a1-diabetes-pokles-egfr">Vysoko normálna albuminúria pri diabete 2. typu a rýchlejší pokles eGFR</a></li>
<li><a href="article.php?slug=albuminuria-uacr-vodidlo-liecby-ckd-prehlad-ajkd">Albuminúria ako vodidlo liečby chronickej choroby obličiek: návrh prehľadu v AJKD a hranice dôkazov</a></li>
<li><a href="article.php?slug=diabeticka-choroba-obliciek-bez-makroalbuminurie-metaanalyza">Diabetická choroba obličiek bez makroalbuminúrie: čo ukazujú biopsie</a></li>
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
    'log_prefix' => 'add_normoalbuminuria-acr-pod-3-ckd-mortalita-svedsky-register_article',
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
