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
    'title'        => 'Feritín pri sepse a akútnom poškodení obličiek: silná súvislosť, ale nie predikcia',
    'slug'         => 'feritin-aki-asociovane-so-sepsou-retrospektivna-studia',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Čínska retrospektívna kohorta 808 pacientov so sepsou spojila vyšší feritín s AKI zisteným do 48 hodín od prijatia. Feritín a AKI sa však hodnotili súčasne, takže ide o identifikáciu, nie predpoveď.',
    'content'      => <<<'HTML'
<p>V retrospektívnej kohorte 808 dospelých so sepsou z jednej čínskej nemocnice mali pacienti s akútnym poškodením obličiek (AKI) zisteným do 48 hodín od prijatia vyšší sérový feritín a nižšie sérové železo i saturáciu transferínu než pacienti bez AKI. Pridanie feritínu ku klinickému modelu zvýšilo plochu pod ROC krivkou z 0,730 na 0,846. Hranica tohto zistenia je zásadná: feritín sa meral v rovnakom 48-hodinovom okne, v ktorom sa AKI diagnostikovalo, a väčšina pacientov v skupine s AKI mala v tomto okne jednoznačne zvýšený kreatinín. Štúdia teda opisuje súbežnú prítomnosť, nie predpoveď budúceho poškodenia obličiek. [1]</p>
<p>Spravodajský server ReachMD prácu uviedol titulkom o zlepšení „včasnej predikcie“ AKI asociovaného so sepsou. Názov pôvodnej práce síce hovorí o vzniku AKI, v texte však autori opatrnejšie píšu o „identifikácii“ a v limitoch priznávajú, že časové poradie odberu a vzniku AKI nevedeli určiť. Pre nefrológa je preto užitočnejšie čítať prácu ako príspevok k biológii železa pri sepse než ako návod na nový skríningový test. [1]</p>
<figure>
<a href="img/feritin-aki-asociovane-so-sepsou-retrospektivna-studia.webp" rel="noopener noreferrer" target="_blank"><img src="img/feritin-aki-asociovane-so-sepsou-retrospektivna-studia.webp" alt="Ilustračná scéna: priesvitná oblička obklopená guľovitými bielkovinovými schránkami feritínu v krvnom riečisku." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná poloschematická scéna k vzťahu feritínu a akútneho poškodenia obličiek pri sepse. Nejde o snímku konkrétneho pacienta.</figcaption>
</figure>
<h2>Prečo sa pri sepse a obličkách hovorí o železe</h2>
<p>Akútne poškodenie obličiek asociované so sepsou (SA-AKI, z angl. <em>sepsis-associated acute kidney injury</em>) definuje 28. konsenzuálna konferencia Acute Disease Quality Initiative (ADQI) ako AKI podľa kritérií KDIGO (Kidney Disease: Improving Global Outcomes), ktoré vznikne do 7 dní od začiatku sepsy definovanej podľa kritérií Sepsis-3. ADQI zdôrazňuje, že pacient môže mať klinické aj subklinické AKI a že včasné rozpoznanie rizika je predpokladom podporných opatrení vrátane obmedzenia ďalšieho poškodzovania obličiek. [2] Diagnóza AKI podľa KDIGO z roku 2012 stojí na vzostupe sérového kreatinínu a na poklese diurézy. [3] KDIGO v roku 2026 vydalo aktualizované odporúčanie pre AKI a akútne ochorenie obličiek (AKD), ktoré podľa sekundárneho súhrnu rozširuje diagnostiku o markery štrukturálneho poškodenia a kladie väčší dôraz na predikciu rizika; jeho plné znenie sa pri príprave článku nepodarilo overiť. [4] Sepsu definujú kritériá Sepsis-3 ako život ohrozujúcu orgánovú dysfunkciu spôsobenú dysregulovanou odpoveďou hostiteľa na infekciu. [5]</p>
<p>Zápal mení distribúciu železa v organizme. Hepcidín, ktorého tvorba stúpa pri zápale, znižuje uvoľňovanie železa z buniek cez ferroportín. Výsledkom je hypoferémia: nízke sérové železo a nízka saturácia transferínu pri zachovaných alebo zvýšených zásobách. Tento mechanizmus je súčasťou obrany hostiteľa, pretože obmedzuje dostupnosť železa pre mikroorganizmy. [6] Oblička sa na homeostáze železa podieľa reabsorpciou v tubuloch a poruchy bunkovej a systémovej rovnováhy železa sú podľa súhrnnej práce z roku 2020 príčinou aj dôsledkom poškodenia obličiek. [7]</p>
<p>Klinicky najzaujímavejšia je frakcia železa, ktorá nie je viazaná na transferín, takzvané katalytické železo. V kohorte 807 kriticky chorých s AKI vyžadujúcim náhradu funkcie obličiek zo štúdie ARF Trial Network malo 409 pacientov (51 %) úmrtie do 60. dňa. Vyššie plazmatické katalytické železo a nižší hepcidín boli nezávisle spojené s úmrtím: najvyšší kvintil katalytického železa oproti najnižšiemu so 4,06-násobným a najnižší kvintil hepcidínu oproti najvyššiemu s 3,87-násobným rizikom po úprave. Aj ďalšie sledované ukazovatele železa vrátane feritínu boli s úmrtím spojené, sila asociácie však bola najväčšia pri katalytickom železe a hepcidíne. [8]</p>
<p>Na úrovni buniek sa poškodenie tubulov spája s feroptózou, regulovanou nekrotickou smrťou závislou od železa a od peroxidácie lipidov, ktorú tlmí glutatiónperoxidáza 4. [9] V myšacích modeloch ischemicko-reperfúzneho a oxalátového poškodenia spôsobovala feroptóza synchronizovanú nekrózu tubulov a jej inhibítor ferrostatín 16-86 tubuly chránil. [10] Ide o experimentálne dáta; u človeka so sepsou nie je feroptóza ako príčina AKI preukázaná.</p>
<p>Feritín má v tejto mozaike dvojznačné postavenie. Mimo zápalu odráža zásoby železa. Pri zápale je však reaktantom akútnej fázy a jeho hodnota stúpa aj pri bunkovom poškodení, čo výslovne pripomína aj odporúčanie KDIGO 2026 pre anémiu pri chronickej chorobe obličiek. [11] V zmiešanej kohorte 2 623 pacientov intenzívnej starostlivosti s feritínom aspoň 500 µg/l mali pacienti so sepsou a septickým šokom vyššie maximálne hodnoty než pacienti s inými diagnózami, a maximálny feritín bol spojený s nemocničnou mortalitou (pomer šancí 1,518 na logaritmickú jednotku µg/l; 95 % IS 1,384 až 1,665). Hemofagocytová lymfohistiocytóza tvorila 1,52 % kohorty a hranica 9 083 µg/l ju odlíšila s citlivosťou 92,5 % a špecificitou 91,9 %. [12]</p>
<h2>Ako bola štúdia navrhnutá</h2>
<p>Autori z Druhej pridruženej nemocnice Dalianskej lekárskej univerzity retrospektívne spracovali údaje pacientov so sepsou podľa Sepsis-3 prijatých od 1. januára 2015 do 30. septembra 2024. Podmienkou zaradenia bol vek najmenej 18 rokov a kompletné laboratórne vyšetrenia vrátane feritínu, sérového železa a saturácie transferínu do 48 hodín od prijatia. [1]</p>
<p>Vylúčení boli pacienti s chronickou chorobou obličiek, dekompenzovanou cirhózou, krvácaním z hornej časti tráviacej rúry, malígnym nádorom, hematologickým ochorením, imunitnou poruchou, po transplantácii orgánu, s inou chorobou spojenou s poškodením obličiek a pacienti s dlhodobým alebo aktuálnym užívaním liekov ovplyvňujúcich funkciu obličiek alebo metabolizmus železa. [1]</p>
<p>AKI sa určovalo tak, že autori najprv prevzali klinickú diagnózu zapísanú v dokumentácii do 48 hodín od prijatia a potom ju overili podľa kreatinínových kritérií KDIGO. Kritérium diurézy sa nepoužilo. Ak chýbal kreatinín spred prijatia, za východiskový sa považoval horný limit referenčného rozmedzia laboratória: 104 µmol/l u mužov a 84 µmol/l u žien. [1]</p>
<p>Štatisticky autori porovnali skupiny, vypočítali Spearmanove korelácie, rozdelili ukazovatele železa do kvartilov a zostavili dva modely logistickej regresie. Model 1 obsahoval vek, pohlavie, artériovú hypertenziu, diabetes mellitus, ischemickú chorobu srdca, cievnu mozgovú príhodu, miesto infekcie, leukocyty, trombocyty, prokalcitonín (po logaritmickej transformácii), laktát, D-diméry a stredný artériový tlak. Model 2 k nemu pridal feritín. Diskrimináciu hodnotili ROC krivkami a DeLongovým testom, kalibráciu Hosmerovým-Lemeshowovým testom a kalibračnými grafmi a internú validáciu 1 000 bootstrapovými opakovaniami. [1]</p>
<h2>Výsledky</h2>
<p>Z 808 pacientov malo AKI 310 (38,4 %) a 498 (61,6 %) nie. Medián veku bol 78 rokov v skupine s AKI a 76 rokov v skupine bez AKI. Skupina s AKI mala vyššie skóre SOFA (8,40 ± 3,56 oproti 7,03 ± 3,11), vyšší prokalcitonín, C-reaktívny proteín a D-diméry a nižší hemoglobín (105,33 ± 29,44 oproti 117,70 ± 22,58 g/l). [1]</p>
<div class="table-responsive" role="region" aria-label="Vybrané laboratórne hodnoty podľa prítomnosti AKI" tabindex="0">
<table>
<caption>Vybrané hodnoty do 48 hodín od prijatia, medián (dolný a horný kvartil) [1]</caption>
<thead>
<tr><th scope="col">Ukazovateľ</th><th scope="col">Bez AKI (n = 498)</th><th scope="col">S AKI (n = 310)</th></tr>
</thead>
<tbody>
<tr><td>Sérový kreatinín (µmol/l)</td><td>62,95 (50,06; 75,50)</td><td>194,69 (142,93; 256,27)</td></tr>
<tr><td>Urea (mmol/l)</td><td>6,00 (4,40; 8,32)</td><td>17,60 (12,35; 25,12)</td></tr>
<tr><td>Feritín (ng/ml)</td><td>449,36 (377,85; 522,76)</td><td>615,14 (512,22; 713,02)</td></tr>
<tr><td>Sérové železo (µmol/l)</td><td>13,37 (9,35; 19,81)</td><td>8,43 (4,69; 13,65)</td></tr>
<tr><td>Saturácia transferínu (%)</td><td>33,08 (24,52; 43,41)</td><td>20,56 (14,35; 34,29)</td></tr>
<tr><td>Prokalcitonín (ng/ml)</td><td>0,46 (0,11; 2,49)</td><td>2,36 (0,41; 12,04)</td></tr>
<tr><td>C-reaktívny proteín (mg/l)</td><td>81,29 (29,10; 148,28)</td><td>114,50 (40,47; 199,15)</td></tr>
</tbody>
</table>
</div>
<p>Feritín koreloval s prítomnosťou AKI pozitívne (r = 0,494; 95 % IS 0,439 až 0,546), sérové železo (r = −0,356) a saturácia transferínu (r = −0,327) negatívne. Podiel pacientov s AKI stúpal od najnižšieho po najvyšší kvartil feritínu z 12,4 % na 77,2 %. Pri sérovom železe klesal od 70,8 % v najnižšom kvartile na 22,3 % v najvyššom. Pri saturácii transferínu bol trend podobný, rozdiel medzi tretím a štvrtým kvartilom však nebol významný (p = 0,195). [1]</p>
<p>V modeli 2 bol feritín spojený s AKI s pomerom šancí 2,479 na každých 100 ng/ml (95 % IS 2,123 až 2,894; p &lt; 0,001). Plocha pod ROC krivkou modelu 1 bola 0,730 (95 % IS 0,695 až 0,766) a modelu 2 0,846 (95 % IS 0,818 až 0,874); rozdiel 0,116 (95 % IS 0,085 až 0,147) bol podľa DeLongovho testu významný. Hosmerov-Lemeshowov test nenaznačil zlú kalibráciu ani pri jednom modeli (p = 0,773 a p = 0,310). Bootstrapová validácia dala regresný koeficient feritínu 0,908 (BCa 95 % IS 0,717 až 1,195). [1]</p>
<p>Samotný feritín mal plochu pod ROC krivkou 0,793 (95 % IS 0,761 až 0,826). Hranica s maximálnym Youdenovým indexom bola 525,56 ng/ml, s citlivosťou 0,710 a špecificitou 0,765. [1] Pri prevalencii AKI v kohorte 38,4 % z toho vychádza pozitívna prediktívna hodnota približne 65 % a negatívna približne 81 %, pozitívny pomer vierohodnosti približne 3,0 a negatívny približne 0,38 (odvodený výpočet z publikovanej citlivosti, špecificity a počtov, nie údaj autorov).</p>
<p>Čísla uvedené v správe ReachMD, teda 808 pacientov, 310 s AKI, plocha pod krivkou 0,793, pomer šancí 2,479 na 100 ng/ml, nárast plochy z 0,730 na 0,846, hranica 525,56 ng/ml, citlivosť 0,710 a špecificita 0,765, zodpovedajú plnému textu.</p>
<h2>Identifikácia, nie predikcia</h2>
<p>Najdôležitejšia výhrada vyplýva priamo z tabuľky východiskových hodnôt. Medián kreatinínu v skupine s AKI bol 194,69 µmol/l a dolný kvartil 142,93 µmol/l, teda aspoň tri štvrtiny pacientov s AKI mali v 48-hodinovom okne odberov kreatinín jednoznačne nad horným referenčným limitom. [1] Väčšina AKI v tejto kohorte bola zrejme prítomná už pri prijatí alebo vznikla v prvých hodinách. Feritín tak neodlišuje pacientov, u ktorých sa AKI ešte len vyvinie, ale pacientov, ktorí ho už majú. Autori to priznávajú: niektorí pacienti mohli spĺňať kritériá AKI už vtedy, keď sa merali ukazovatele železa. [1]</p>
<p>Z klinického hľadiska je to podstatné. Model, ktorý s plochou pod krivkou 0,846 rozpoznáva AKI dokázateľné kreatinínom z toho istého odberu, prináša pre diagnostiku málo, pretože kreatinín sa meria tak či tak. Prínos by mal až test, ktorý u pacienta s normálnym kreatinínom pri prijatí predpovie AKI v nasledujúcich dňoch. Takú analýzu, teda podskupinu bez AKI pri prvom odbere a sledovanie vzniku AKI v čase, práca neobsahuje. Okno 48 hodín je navyše užšie ako 7-dňové okno, v ktorom ADQI definuje SA-AKI. [1, 2]</p>
<h3>Prečo vychádza pomer šancí taký veľký</h3>
<p>Pomer šancí 2,479 na 100 ng/ml pôsobí pri bežných hodnotách feritínu pri sepse neobvykle veľko. Prepočítané na 200 ng/ml ide o viac ako šesťnásobné šance (odvodený výpočet, 2,479²). Vysvetlenie treba hľadať v rozložení hodnôt. Medzikvartilové rozpätie feritínu bolo v skupine bez AKI len 378 až 523 ng/ml a v skupine s AKI 512 až 713 ng/ml; mediány sa líšili o približne 166 ng/ml. [1] Jednotka 100 ng/ml teda v tejto kohorte zodpovedá veľkej časti rozdielu medzi skupinami. Pri sepse sa feritín bežne pohybuje v širšom rozpätí a extrémne hodnoty nie sú výnimočné [12]; relatívne úzky rozptyl v tejto kohorte môže súvisieť s prísnymi vylučovacími kritériami. Bez individuálnych dát to nemožno overiť.</p>
<p>Silný efekt na jednotku a silná korelácia s výsledkom zapadajú aj do vysvetlenia, že feritín čiastočne odráža to isté, čo definuje výsledok: závažnosť zápalu a orgánového poškodenia. Model 1 neobsahoval C-reaktívny proteín, skóre SOFA ani hemoglobín, hoci sa skupiny v týchto ukazovateľoch líšili. [1] Skóre SOFA sa do modelu z pochopiteľných dôvodov nedalo zaradiť, lebo zahŕňa kreatinín. To však znamená, že feritín v modeli 2 mohol prevziať úlohu všeobecného markera závažnosti choroby, nie špecifického markera poškodenia obličiek. Nárast plochy pod krivkou o 0,116 preto netreba čítať ako dôkaz, že feritín prináša informáciu o obličkách nezávislú od zápalu.</p>
<h3>Ďalšie signály, ktoré treba vnímať</h3>
<p>V modeli 2 vyšla prekonaná cievna mozgová príhoda (pomer šancí 0,572) a intraabdominálna infekcia (0,378) ako ochranné faktory a respiračná infekcia rovnako (0,609). [1] Biologicky to nemá zrejmé vysvetlenie a pravdepodobnejšie ide o výberový efekt alebo reziduálne skreslenie. Pre interpretáciu feritínu je to dôležité, pretože model s nevysvetlenými ochrannými asociáciami neposkytuje stabilný základ pre úvahy o nezávislom príspevku jedného markera.</p>
<p>Náhradný východiskový kreatinín vo výške horného limitu referenčného rozmedzia (104 a 84 µmol/l) je vyšší než hodnoty, ktoré KDIGO 2012 navrhuje pri chýbajúcom východiskovom kreatiníne odvodiť spätným výpočtom pri predpokladanej glomerulovej filtrácii 75 ml/min/1,73 m²; pre ľudí nad 65 rokov sú to 88 µmol/l u mužov a 71 µmol/l u žien bez afrického pôvodu. [3] Vyšší náhradný základ sťažuje splnenie relatívneho kritéria vzostupu kreatinínu, takže časť ľahšieho AKI mohla zostať nerozpoznaná. Autori sami uvádzajú, že náhradný základ mohol viesť k poddiagnostikovaniu aj nadmernej diagnostike AKI. [1] Chýba aj kritérium diurézy a údaje o štádiách AKI.</p>
<h2>Ako výsledky zapadajú do doterajších dát</h2>
<p>Najviac prác o feritíne pri sepse sa týka mortality, nie vzniku AKI. V databáze MIMIC-IV s 2 451 pacientmi so sepsou bol vstupný feritín lineárne spojený s nemocničnou mortalitou; plocha pod krivkou bola 0,651 a hranica 591,5 ng/ml. AKI bolo v tejto analýze modifikátorom vzťahu. [13] V inej analýze tej istej databázy s 878 pacientmi so SA-AKI mali pacienti v najvyššom kvartile feritínu vyššiu 28-dňovú mortalitu než pacienti v najnižšom kvartile (pomer rizík 1,92; 95 % IS 1,24 až 2,96). [14] Tieto práce podporujú zistenie, že vysoký feritín sprevádza závažnejší priebeh sepsy, nehovoria však nič o tom, či feritín predchádza poškodeniu obličiek.</p>
<p>Existujú aj protichodné údaje. V prospektívnej srbskej štúdii so 112 pacientmi s AKI mali pacienti, ktorým sa funkcia obličiek do 90 dní obnovila, pri prijatí vyšší feritín (medián 284 ng/ml) než pacienti bez obnovy (127,4 ng/ml). [15] V experimente na myšiach viedla delécia ťažkého reťazca feritínu v myeloidných bunkách ku kompenzačnému vzostupu cirkulujúceho ľahkého reťazca feritínu a k ochrane pred zápalom, orgánovou dysfunkciou a úmrtím pri sepse vyvolanej endotoxínom alebo ligáciou a punkciou céka. [16] Tieto výsledky nevyvracajú čínsku kohortu, ukazujú však, že cirkulujúci feritín nie je jednoduchým ukazovateľom škodlivého železa. Rovnaká hodnota môže odrážať zápal, uvoľnenie z poškodených buniek, ochrannú sekvestráciu železa alebo imunomodulačný účinok samotnej molekuly.</p>
<p>Nízke sérové železo a saturácia transferínu pri AKI v čínskej kohorte zodpovedajú hypoferémii zápalu sprostredkovanej hepcidínom. [1, 6] Práca z ARF Trial Network naznačuje, že pre prognózu pri AKI môžu byť informatívnejšie katalytické železo a hepcidín než feritín. [8] Čínska kohorta tieto ukazovatele nemerala.</p>
<h2>Feritín a etablované biomarkery AKI</h2>
<p>Feritín by sa musel porovnávať s biomarkermi, ktoré sú pre AKI overené lepšie. Metaanalýza 19 štúdií s 2 538 pacientmi uviedla pre lipokalín asociovaný s neutrofilovou želatinázou (NGAL) celkovú plochu pod krivkou 0,815 pre predikciu AKI, u kriticky chorých však len 0,728. [17] V multicentrickej validačnej štúdii Sapphire s 728 kriticky chorými bez AKI pri zaradení dosiahol súčin močových koncentrácií TIMP-2 a IGFBP7 (tkanivový inhibítor metaloproteináz 2 a proteín 7 viažuci inzulínu podobný rastový faktor) plochu pod krivkou 0,80 pre AKI štádia 2 alebo 3 do 12 hodín. [18] Zásadný rozdiel oproti čínskej práci je v dizajne: Sapphire zaraďovala pacientov bez AKI a sledovala jeho vznik v presne vymedzenom čase.</p>
<p>Konsenzus ADQI z roku 2020 odporúča kombinovať biomarkery poškodenia a funkcie s klinickými údajmi pri hodnotení rizika, diagnostike a manažmente AKI. [19] Feritín v tomto rámci zatiaľ miesto nemá a čínska kohorta ho tam neposúva, pretože nemeria predikciu, nepracuje s močovými markermi a nemá externú validáciu.</p>
<h2>Čo hovoria odporúčania</h2>
<p>Medzinárodné odporúčania Surviving Sepsis Campaign z roku 2026 feritín v texte neuvádzajú. Pri AKI pri sepse bez jednoznačnej indikácie navrhujú náhradu funkcie obličiek nezačínať (podmienené odporúčanie, stredná istota dôkazov) a pri indikovanej náhrade pripúšťajú kontinuálnu aj intermitentnú metódu (podmienené odporúčanie, nízka istota). Pre nové rýchle testy odpovede hostiteľa konštatujú nedostatok dôkazov na odporúčanie. [20] ADQI 28 označuje biomarkery včasnej diagnostiky SA-AKI za oblasť intenzívneho výskumu, nie za súčasť štandardu. [2] KDIGO 2012 diagnostikuje AKI podľa kreatinínu a diurézy. [3] O tom, či aktualizácia KDIGO 2026 zaraďuje konkrétne biomarkery poškodenia do diagnostických kritérií a ktoré, rozhodne až jej plné znenie. [4]</p>
<p>Pre nefrologickú prax je prakticky dôležitejšie odporúčanie KDIGO 2026 pre anémiu pri chronickej chorobe obličiek. Praktický bod 2.8 navrhuje zvážiť dočasné prerušenie liečby železom počas systémovej infekcie. Odôvodnenie uvádza, že intravenózne železo sa pri aktívnej systémovej infekcii, napríklad pri pneumónii alebo infekcii krvného riečiska z katétra, zvyčajne nepodáva, a že krátke prerušenie pravdepodobne neohrozí doplnenie zásob ani korekciu anémie. [11] Metaanalýza 154 randomizovaných štúdií s 32 920 účastníkmi zistila pri intravenóznom železe oproti perorálnemu alebo žiadnemu vyššie riziko infekcie (relatívne riziko 1,17; 95 % IS 1,04 až 1,31; stredná istota dôkazov). [21]</p>
<h2>Osobitné skupiny</h2>
<p><strong>Chronická choroba obličiek a dialýza.</strong> Pacienti s chronickou chorobou obličiek, s inou chorobou obličiek a s liekmi ovplyvňujúcimi metabolizmus železa boli vylúčení. [1] Výsledky sa preto nedajú preniesť na pacientov s CKD ani na dialyzovaných, u ktorých feritín ovplyvňuje intravenózne železo, chronický zápal a prípadne aj prístup cez katéter. KDIGO 2026 navrhuje u anemických pacientov na hemodialýze začať liečbu železom pri feritíne ≤ 500 ng/ml a saturácii transferínu ≤ 30 %, takže hodnoty okolo hranice 525 ng/ml z čínskej kohorty sú v tejto populácii bežné aj bez sepsy. [11] Hranica z čínskej kohorty u nich nemá interpretovateľný význam.</p>
<p><strong>Transplantácia.</strong> Pacienti po transplantácii orgánu boli vylúčení. [1] U príjemcov obličky je AKI pri sepse častým klinickým problémom, ale táto štúdia k nemu nič nehovorí.</p>
<p><strong>Starší pacienti.</strong> Kohorta bola stará, s mediánom veku 76 až 78 rokov, a vek bol v oboch modeloch slabo spojený s AKI (pomer šancí 1,016 na rok v modeli 2). [1] U starších ľudí s nízkou svalovou hmotou kreatinín poškodenie obličiek podhodnocuje, čo spolu s náhradným východiskovým kreatinínom vo výške horného referenčného limitu zvyšuje riziko nesprávneho zaradenia.</p>
<p><strong>Extrémna hyperferitinémia.</strong> Veľmi vysoký feritín pri sepse má vlastnú diferenciálnu diagnostiku vrátane hemofagocytovej lymfohistiocytózy. [12] Hranica okolo 500 ng/ml s ňou nemá nič spoločné a nemala by odvádzať pozornosť od cieleného hľadania pri hodnotách rádovo vyšších.</p>
<h2>Čo z toho vyplýva pre slovenskú prax</h2>
<p>Pre nemocničné oddelenia a jednotky intenzívnej starostlivosti štúdia nemení postup. Diagnostika SA-AKI zostáva založená na kreatiníne a diuréze podľa KDIGO, s dôrazom na opakované merania u rizikových pacientov. [2, 3] Feritín sa pri sepse často vyšetruje v rámci širšieho panelu; jeho vysoká hodnota je signálom závažnejšieho zápalu a pravdepodobne aj horšej prognózy [13, 14], nie samostatným dôvodom na diagnózu AKI ani na zmenu liečby.</p>
<p>V nefrologickej ambulancii a dialyzačnom stredisku má práca skôr nepriamy význam. Pripomína, že feritín počas akútnej infekcie neodráža zásoby železa a že rozhodnutie o intravenóznom železe počas systémovej infekcie sa má riadiť praktickým bodom KDIGO 2026, nie hodnotou feritínu. [11] Po prekonanej sepse je rozumné posudzovať stav železa až po odznení zápalu.</p>
<p>Pri konzultácii nefrológa na interných oddeleniach alebo na JIS treba zvlášť upozorniť na jednu vec: pomer šancí „na 100 ng/ml“ z jednej kohorty nie je univerzálna konštanta. Závisí od rozloženia hodnôt, od použitej metódy merania feritínu a od výberu pacientov. Hranicu 525,56 ng/ml nemožno bez externej validácie používať ako rozhodovací prah.</p>
<h2>Čo ukazujú dáta, čo interpretujú autori a čo je hypotéza</h2>
<p><strong>Dáta:</strong> u pacientov so sepsou s AKI zisteným do 48 hodín bol feritín vyšší a sérové železo i saturácia transferínu nižšie; feritín pridaný ku klinickému modelu zlepšil diskrimináciu prítomného AKI. [1]</p>
<p><strong>Interpretácia autorov:</strong> feritín môže poskytnúť doplnkovú informáciu pri klinickom hodnotení a identifikácii SA-AKI a porucha metabolizmu železa sa môže podieľať na oxidačnom poškodení tubulov. [1]</p>
<p><strong>Hypotéza:</strong> železo a feroptóza prispievajú k poškodeniu tubulov pri sepse. Podporujú ju experimentálne modely [9, 10, 16] a asociácie katalytického železa s mortalitou pri AKI [8], nie táto kohorta.</p>
<p><strong>Neistota:</strong> časové poradie odberu a vzniku AKI, podiel zápalu na hodnote feritínu, presnosť klasifikácie AKI pri náhradnom východiskovom kreatiníne a prenositeľnosť mimo jedného centra.</p>
<h2>Limity</h2>
<ul>
<li>Retrospektívna štúdia z jedného centra v Číne bez externej validácie; bootstrap overuje stabilitu odhadov, nie prenositeľnosť.</li>
<li>Feritín a AKI sa hodnotili v tom istom 48-hodinovom okne; väčšina pacientov s AKI mala pri odbere zvýšený kreatinín. Ide o súbežnú identifikáciu, nie predikciu.</li>
<li>AKI sa určovalo z klinickej dokumentácie overenej kreatinínovými kritériami KDIGO, bez kritéria diurézy a bez údajov o štádiách.</li>
<li>Pri chýbajúcom predchádzajúcom kreatiníne sa ako východiskový použil horný limit referenčného rozmedzia, nie spätný výpočet podľa KDIGO.</li>
<li>Klinický model neobsahoval C-reaktívny proteín ani hemoglobín; feritín mohol zastúpiť všeobecný marker závažnosti zápalu.</li>
<li>Úzke rozloženie feritínu zväčšuje pomer šancí vyjadrený na 100 ng/ml; nevysvetlené ochranné asociácie niektorých kovariátov naznačujú reziduálne skreslenie.</li>
<li>Vylúčení boli pacienti s chronickou chorobou obličiek, malignitou, hematologickým ochorením, po transplantácii a s liekmi ovplyvňujúcimi metabolizmus železa; výsledky sa nevzťahujú na dialyzovaných ani na príjemcov transplantátu.</li>
<li>Bez hepcidínu, katalytického železa, opakovaných meraní a klinických výsledkov, ako sú náhrada funkcie obličiek, obnova funkcie či mortalita.</li>
</ul>
<h2>Záver</h2>
<p>V čínskej retrospektívnej kohorte bol vyšší feritín silno spojený s AKI prítomným v prvých 48 hodinách hospitalizácie pre sepsu a zlepšil diskrimináciu klinického modelu z 0,730 na 0,846. Výsledok je konzistentný s tým, čo vieme o hypoferémii zápalu a o feritíne ako reaktante akútnej fázy. Nedokazuje však, že feritín predpovedá vznik AKI, a nedáva hranicu použiteľnú pri lôžku. Na overenie by bola potrebná prospektívna štúdia s pacientmi bez AKI pri prijatí, presne zaznamenaným časom vzniku AKI, korektným východiskovým kreatinínom a porovnaním s etablovanými biomarkermi poškodenia tubulov.</p>
<hr>
<p><em>Článok je určený zdravotníckym pracovníkom. Nenahrádza individuálne posúdenie pacienta.</em></p>
<h2>Zdroje</h2>
<ol>
<li><small><em>Pengyi An, Gong Gu, Zhuang Ge, Yingying Dong, Feili Liu, Xuhan Liu, Chuwei Yang. Association of iron-related parameters with the development of sepsis-associated acute kidney injury. Frontiers in Immunology. 2026, 17, 1918644. <a href="https://doi.org/10.3389/fimmu.2026.1918644" target="_blank" rel="noopener noreferrer">DOI 10.3389/fimmu.2026.1918644</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42718519/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.frontiersin.org/articles/10.3389/fimmu.2026.1918644/full" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13553410/" target="_blank" rel="noopener noreferrer">PMC</a>. Podnet: správa ReachMD zo 7. decembra 2026, <a href="https://reachmd.com/news/serum-ferritin-improves-early-sepsis-associated-aki-prediction/2489197/" target="_blank" rel="noopener noreferrer">ReachMD</a> (sekundárny zdroj)</em></small></li>
<li><small><em>Alexander Zarbock, Mitra K Nadim, Peter Pickkers, Hernando Gomez, Samira Bell, Michael Joannidis, Kianoush Kashani, Jay L Koyner, Neesh Pannu, Melanie Meersch, Thiago Reis, Thomas Rimmelé, Sean M Bagshaw, Rinaldo Bellomo, Vicenzo Cantaluppi, Akash Deep, Silvia De Rosa, Xose Perez-Fernandez, Faeq Husain-Syed, Sandra L Kane-Gill, Yvelynne Kelly, Ravindra L Mehta, Patrick T Murray, Marlies Ostermann, John Prowle, Zaccaria Ricci, Emily J See, Antoine Schneider, Danielle E Soranno, Ashita Tolwani, Gianluca Villa, Claudio Ronco, Lui G Forni. Sepsis-associated acute kidney injury: consensus report of the 28th Acute Disease Quality Initiative workgroup. Nature Reviews Nephrology. 2023, 19(6), 401-417. <a href="https://doi.org/10.1038/s41581-023-00683-3" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41581-023-00683-3</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36823168/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nature.com/articles/s41581-023-00683-3" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Arif Khwaja. KDIGO clinical practice guidelines for acute kidney injury. Nephron Clinical Practice. 2012, 120(4), c179-c184. <a href="https://doi.org/10.1159/000339789" target="_blank" rel="noopener noreferrer">DOI 10.1159/000339789</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/22890468/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://karger.com/article/doi/10.1159/000339789" target="_blank" rel="noopener noreferrer">Vydavateľ</a>. Plné znenie: Kidney Disease: Improving Global Outcomes (KDIGO) Acute Kidney Injury Work Group. KDIGO Clinical Practice Guideline for Acute Kidney Injury. Kidney International Supplements. 2012, 2(1), 1-138. <a href="https://kdigo.org/wp-content/uploads/2016/10/KDIGO-2012-AKI-Guideline-English.pdf" target="_blank" rel="noopener noreferrer">KDIGO (PDF)</a></em></small></li>
<li><small><em>F L Zhou, W Wei, Y L Zhao, P Fu. Highlights of the Kidney Disease: Improving Global Outcomes (KDIGO) 2026 clinical practice guideline for acute kidney injury/acute kidney disease. Zhonghua Nei Ke Za Zhi. 2026, 65(8), 784-790. Článok v čínštine, sekundárny súhrn; overený iba abstrakt. <a href="https://doi.org/10.3760/cma.j.cn112138-20260623-00385" target="_blank" rel="noopener noreferrer">DOI 10.3760/cma.j.cn112138-20260623-00385</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42557083/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.yiigle.com/LinkIn.do?linkin_type=DOI&amp;DOI=10.3760/cma.j.cn112138-20260623-00385" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Mervyn Singer, Clifford S Deutschman, Christopher Warren Seymour, Manu Shankar-Hari, Djillali Annane, Michael Bauer, Rinaldo Bellomo, Gordon R Bernard, Jean-Daniel Chiche, Craig M Coopersmith, Richard S Hotchkiss, Mitchell M Levy, John C Marshall, Greg S Martin, Steven M Opal, Gordon D Rubenfeld, Tom van der Poll, Jean-Louis Vincent, Derek C Angus. The Third International Consensus Definitions for Sepsis and Septic Shock (Sepsis-3). JAMA. 2016, 315(8), 801-810. <a href="https://doi.org/10.1001/jama.2016.0287" target="_blank" rel="noopener noreferrer">DOI 10.1001/jama.2016.0287</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/26903338/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://jamanetwork.com/journals/jama/fullarticle/2492881" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Tomas Ganz, Elizabeta Nemeth. Iron homeostasis in host defence and inflammation. Nature Reviews Immunology. 2015, 15(8), 500-510. <a href="https://doi.org/10.1038/nri3863" target="_blank" rel="noopener noreferrer">DOI 10.1038/nri3863</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/26160612/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nature.com/articles/nri3863" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Rachel P L van Swelm, Jack F M Wetzels, Dorine W Swinkels. The multifaceted role of iron in renal health and disease. Nature Reviews Nephrology. 2020, 16(2), 77-98. <a href="https://doi.org/10.1038/s41581-019-0197-5" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41581-019-0197-5</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31554933/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nature.com/articles/s41581-019-0197-5" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>David E Leaf, Mohan Rajapurkar, Suhas S Lele, Banibrata Mukhopadhyay, Emily A S Boerger, Finnian R Mc Causland, Michele F Eisenga, Karandeep Singh, Jodie L Babitt, John A Kellum, Paul M Palevsky, Marta Christov, Sushrut S Waikar. Iron, Hepcidin, and Death in Human AKI. Journal of the American Society of Nephrology. 2019, 30(3), 493-504. <a href="https://doi.org/10.1681/ASN.2018100979" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.2018100979</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30737269/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC6405140/" target="_blank" rel="noopener noreferrer">PMC</a></em></small></li>
<li><small><em>Hülya Bayır, Scott J Dixon, Yulia Y Tyurina, John A Kellum, Valerian E Kagan. Ferroptotic mechanisms and therapeutic targeting of iron metabolism and lipid peroxidation in the kidney. Nature Reviews Nephrology. 2023, 19(5), 315-336. <a href="https://doi.org/10.1038/s41581-023-00689-x" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41581-023-00689-x</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36922653/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nature.com/articles/s41581-023-00689-x" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Andreas Linkermann, Rachid Skouta, Nina Himmerkus, Shrikant R Mulay, Christin Dewitz, Federica De Zen, Agnes Prokai, Gabriele Zuchtriegel, Fritz Krombach, Patrick-Simon Welz, Ricardo Weinlich, Tom Vanden Berghe, Peter Vandenabeele, Manolis Pasparakis, Markus Bleich, Joel M Weinberg, Christoph A Reichel, Jan Hinrich Bräsen, Ulrich Kunzendorf, Hans-Joachim Anders, Brent R Stockwell, Douglas R Green, Stefan Krautwald. Synchronized renal tubular cell death involves ferroptosis. Proceedings of the National Academy of Sciences of the United States of America. 2014, 111(47), 16836-16841. <a href="https://doi.org/10.1073/pnas.1415518111" target="_blank" rel="noopener noreferrer">DOI 10.1073/pnas.1415518111</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/25385600/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.pnas.org/doi/10.1073/pnas.1415518111" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) Anemia Work Group. KDIGO 2026 Clinical Practice Guideline for the Management of Anemia in Chronic Kidney Disease (CKD). Kidney International. 2026, 109(1S), S1-S99. <a href="https://doi.org/10.1016/j.kint.2025.06.006" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2025.06.006</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41485812/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://kdigo.org/wp-content/uploads/2026/04/KDIGO-2026-Anemia-in-CKD-Guideline.pdf" target="_blank" rel="noopener noreferrer">KDIGO (PDF)</a></em></small></li>
<li><small><em>Gunnar Lachmann, Cornelia Knaak, Gerald Vorderwülbecke, Paul La Rosée, Felix Balzer, Thomas Schenk, Friederike S Schuster, Peter Nyvlt, Gritta Janka, Frank M Brunkhorst, Didier Keh, Claudia Spies. Hyperferritinemia in Critically Ill Patients. Critical Care Medicine. 2020, 48(4), 459-465. <a href="https://doi.org/10.1097/CCM.0000000000004131" target="_blank" rel="noopener noreferrer">DOI 10.1097/CCM.0000000000004131</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32205591/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.lww.com/10.1097/CCM.0000000000004131" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Yi-Peng Fang, Hui-Juan Zhang, Zhe Guo, Chun-Hong Ren, Yun-Fei Zhang, Qian Liu, Zhong Wang, Xin Zhang. Effect of Serum Ferritin on the Prognosis of Patients with Sepsis: Data from the MIMIC-IV Database. Emergency Medicine International. 2022, 2022, 2104755. <a href="https://doi.org/10.1155/2022/2104755" target="_blank" rel="noopener noreferrer">DOI 10.1155/2022/2104755</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36523541/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC9747303/" target="_blank" rel="noopener noreferrer">PMC</a></em></small></li>
<li><small><em>Jie Sun, Ying Qi, Yan Wang, Wenxin Wang, Pengpeng Meng, Changjin Han, Bing Chen. Association of Serum Ferritin Levels with Short-Term Mortality Risk in Sepsis-Associated Acute Kidney Injury: A Retrospective Cohort Study. Nephron. 2025, 149(4), 185-196. <a href="https://doi.org/10.1159/000542410" target="_blank" rel="noopener noreferrer">DOI 10.1159/000542410</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39527922/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://karger.com/article/doi/10.1159/000542410" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Zorica M Dimitrijevic, Sonja S Salinger-Martinovic, Radmilo J Jankovic, Branka P Mitic. Elevated Serum Ferritin Levels Are Predictive of Renal Function Recovery among Patients with Acute Kidney Injury. The Tohoku Journal of Experimental Medicine. 2019, 248(2), 63-71. <a href="https://doi.org/10.1620/tjem.248.63" target="_blank" rel="noopener noreferrer">DOI 10.1620/tjem.248.63</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31178527/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.jstage.jst.go.jp/article/tjem/248/2/248_63/_article" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Abolfazl Zarjou, Laurence M Black, Kayla R McCullough, Travis D Hull, Stephanie K Esman, Ravindra Boddu, Sooryanarayana Varambally, Darshan S Chandrashekar, Wenguang Feng, Paolo Arosio, Maura Poli, Jozsef Balla, Subhashini Bolisetty. Ferritin Light Chain Confers Protection Against Sepsis-Induced Inflammation and Organ Injury. Frontiers in Immunology. 2019, 10, 131. <a href="https://doi.org/10.3389/fimmu.2019.00131" target="_blank" rel="noopener noreferrer">DOI 10.3389/fimmu.2019.00131</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30804939/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.frontiersin.org/articles/10.3389/fimmu.2019.00131/full" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Michael Haase, Rinaldo Bellomo, Prasad Devarajan, Peter Schlattmann, Anja Haase-Fielitz, NGAL Meta-analysis Investigator Group. Accuracy of neutrophil gelatinase-associated lipocalin (NGAL) in diagnosis and prognosis in acute kidney injury: a systematic review and meta-analysis. American Journal of Kidney Diseases. 2009, 54(6), 1012-1024. <a href="https://doi.org/10.1053/j.ajkd.2009.07.020" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2009.07.020</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/19850388/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638609010750" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kianoush Kashani, Ali Al-Khafaji, Thomas Ardiles, Antonio Artigas, Sean M Bagshaw, Max Bell, Azra Bihorac, Robert Birkhahn, Cynthia M Cely, Lakhmir S Chawla, Danielle L Davison, Thorsten Feldkamp, Lui G Forni, Michelle Ng Gong, Kyle J Gunnerson, Michael Haase, James Hackett, Patrick M Honore, Eric A J Hoste, Olivier Joannes-Boyau, Michael Joannidis, Patrick Kim, Jay L Koyner, Daniel T Laskowitz, Matthew E Lissauer, Gernot Marx, Peter A McCullough, Scott Mullaney, Marlies Ostermann, Thomas Rimmelé, Nathan I Shapiro, Andrew D Shaw, Jing Shi, Amy M Sprague, Jean-Louis Vincent, Christophe Vinsonneau, Ludwig Wagner, Michael G Walker, R Gentry Wilkerson, Kai Zacharowski, John A Kellum. Discovery and validation of cell cycle arrest biomarkers in human acute kidney injury. Critical Care. 2013, 17(1), R25. <a href="https://doi.org/10.1186/cc12503" target="_blank" rel="noopener noreferrer">DOI 10.1186/cc12503</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/23388612/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://ccforum.biomedcentral.com/articles/10.1186/cc12503" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Marlies Ostermann, Alexander Zarbock, Stuart Goldstein, Kianoush Kashani, Etienne Macedo, Raghavan Murugan, Max Bell, Lui Forni, Louis Guzzi, Michael Joannidis, Sandra L Kane-Gill, Mathieu Legrand, Ravindra Mehta, Patrick T Murray, Peter Pickkers, Mario Plebani, John Prowle, Zaccaria Ricci, Thomas Rimmelé, Mitchell Rosner, Andrew D Shaw, John A Kellum, Claudio Ronco. Recommendations on Acute Kidney Injury Biomarkers From the Acute Disease Quality Initiative Consensus Conference: A Consensus Statement. JAMA Network Open. 2020, 3(10), e2019209. <a href="https://doi.org/10.1001/jamanetworkopen.2020.19209" target="_blank" rel="noopener noreferrer">DOI 10.1001/jamanetworkopen.2020.19209</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33021646/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://jamanetwork.com/journals/jamanetworkopen/fullarticle/2771386" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Hallie C Prescott, Massimo Antonelli, Waleed Alhazzani, Morten Hylander Møller, Fayez Alshamsi, Luciano C P Azevedo, Emilie Belley-Cote, Jan De Waele, Lennie Derde, Joanna C Dionne, Laura Evans, Hayley B Gershengorn, Carol L Hodgson, Kimia Honarmand, Jozef Kesecioglu, Lauralyn McIntyre, Mervyn Mer, Mark E Nunnally, Simon J W Oczkowski, Bram Rochwerg, Olurotimi Olaolu Akinola, Kwame A Akuamoah-Boateng, Laura Alberto, Derek C Angus, Yaseen M Arabi, Elie Azoulay, Maurizio Cecconi, Pauline F Convocar, Gennaro De Pascale, Kent Doi, Bin Du, Moritoki Egi, Marie-Carmelle Elie-Turenne, Ricard Ferrer, Alison Fox-Robichaud, Craig French, Yonathan Freund, Michelle Ng Gong, Caleb P Hale, Naomi E Hammond, Madiha Hashmi, Leo Heunks, Theodore J Iwashyna, Shevin T Jacob, Michael Klompas, Arthur Kwizera, Murdoch Leeies, Joanna D Lejnieks, Mitchell M Levy, Flavia R Machado, Marcelo O Maia, Henry Masur, Ryan C Maves, Steven McGloughlin, Joanne McPeake, Nicholas M Mohr, Sheila Nainan Myatra, Marlies Ostermann, Sandra L Peake, Mathias W Pletz, Jason A Roberts, Regis G Rosa, Robert G Sawyer, Christa A Schorr, Steven Q Simpson, Li Weng, W Joost Wiersinga, Andrew Rhodes, Craig M Coopersmith. Surviving Sepsis Campaign: international guidelines for management of sepsis and septic shock 2026. Intensive Care Medicine. 2026, 52(5), 863-936. <a href="https://doi.org/10.1007/s00134-026-08361-1" target="_blank" rel="noopener noreferrer">DOI 10.1007/s00134-026-08361-1</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41870560/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://link.springer.com/article/10.1007/s00134-026-08361-1" target="_blank" rel="noopener noreferrer">Vydavateľ</a>. Súbežne publikované v Critical Care Medicine. 2026, 54(4), 725-812. <a href="https://doi.org/10.1097/CCM.0000000000007075" target="_blank" rel="noopener noreferrer">DOI 10.1097/CCM.0000000000007075</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41869847/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Akshay A Shah, Killian Donovan, Claire Seeley, Edward A Dickson, Antony J R Palmer, Carolyn Doree, Susan Brunskill, Jack Reid, Austin G Acheson, Anita Sugavanam, Edward Litton, Simon J Stanworth. Risk of Infection Associated With Administration of Intravenous Iron: A Systematic Review and Meta-analysis. JAMA Network Open. 2021, 4(11), e2133935. <a href="https://doi.org/10.1001/jamanetworkopen.2021.33935" target="_blank" rel="noopener noreferrer">DOI 10.1001/jamanetworkopen.2021.33935</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34767026/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://jamanetwork.com/journals/jamanetworkopen/fullarticle/2786255" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
<p><small><em>Poznámka k dôkazom: Primárna práca [1] bola overená v plnom texte (PMC, licencia CC BY) vrátane tabuliek 1 až 6; všetky čísla z nej pochádzajú z plného textu, doplnková tabuľka nebola dostupná. Správa ReachMD slúžila len ako podnet a jej čísla sa zhodujú s plným textom. Odporúčania Surviving Sepsis Campaign 2026 [20], KDIGO 2026 pre anémiu [11] a KDIGO 2012 pre AKI [3] boli overené v plnom znení. Ostatné zdroje boli overené v abstraktoch v PubMed; aktualizované odporúčanie KDIGO 2026 pre AKI a AKD [4] je uvedené len podľa čínskeho sekundárneho súhrnu, ktorého abstrakt bol overený. Pri žiadnom zdroji PubMed neuvádza stiahnutie; k zdrojom [19, 20, 21] PubMed eviduje errata, ich obsah nebol samostatne overený. Prediktívne hodnoty, pomery vierohodnosti a prepočty pomeru šancí sú odvodené výpočty autora článku.</em></small></p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=nahrada-funkcie-obliciek-sepsa-jis-dlhodobe-prezivanie">Náhrada funkcie obličiek pri sepse a dlhodobé prežívanie</a></li>
<li><a href="article.php?slug=zelezo-anemia-ckd-kdigo-2026-erbp">Železo pri anémii v CKD podľa KDIGO 2026: prahy iniciácie, proaktívna i.v. substitúcia a európsky pohľad ERBP</a></li>
<li><a href="article.php?slug=kedy-zacat-krt-pri-aki">Kedy začať náhradnú liečbu obličiek (KRT) pri akútnom poškodení obličiek (AKI)</a></li>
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
    'log_prefix' => 'add_feritin-aki-asociovane-so-sepsou-retrospektivna-studia_article',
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
