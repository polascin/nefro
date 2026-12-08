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
 *   • title    : čistý text, bez HTML; zobrazí sa ako <h1> na stránke článku
 *   • slug     : len [a-z0-9-], max 80 znakov; musí byť unikátny v DB
 *                Diakritika → ASCII: á→a, č→c, š→s, ž→z, ľ→l, ô→o, ú→u …
 *   • excerpt  : 1:2 vety (max ~300 znakov), čistý text; zobrazuje sa v zozname
 *   • content  : HTML; NESMIE začínať <h2> zhodným s titulom (duplikát)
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
 *   • is_top   : 0 = bežný článok, 1 = odporúčaný (zobrazí sa vo featured sekcii)
 *   • author   : autor projektu (predvolene 'MUDr. Ľubomír Polaščín').
 *
 *   ⚠ PÔVODNÍ AUTORI ZDROJA (widget „Zúčastnení autori“ + filter ?autor=):
 *      Pole `author` je VŽDY len autor projektu, preto sa pôvodní autori
 *      zdrojového článku k autorom NEpridajú automaticky. Ak je článok
 *      slovenským spracovaním KONKRÉTNEHO zdrojového článku, doplň jeho
 *      pôvodných autorov do  source_authors.php  (mapa slug → [mená]) : tá je
 *      autoritatívna a zobrazí ich vo widgete aj vo filtri.
 *      • Mená zháňaj len z otvorených bibliografických API (Crossref/PubMed/
 *        eutils) alebo verejných tlačových správ : NIE obchádzaním paywallu.
 *      • Notácia „Meno Priezvisko“ (kvôli agregácii naprieč článkami).
 *      • Bez mapy funguje len obmedzený fallback: prvý autor z „Zdroj:“ v obsahu
 *        (značka musí byť presne „Zdroj:“, nie zoznam „Zdroje“).
 */

// Ochrana : len admin alebo CLI
if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

// ── Dáta článku ───────────────────────────────────────────────────────────────

$articles = [[
    'title' => 'Parathormón v prvých troch rokoch peritoneálnej dialýzy: postupný vzostup napriek intenzifikácii liečby',
    'slug' => 'parathormon-prve-tri-roky-peritonealnej-dialyzy',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Retrospektívna kohorta 325 pacientov z Porta: priemerný iPTH stúpol za tri roky peritoneálnej dialýzy z 341 na 505 pg/ml a podiel ťažkej hyperparatyreózy z 12,3 % na 27,6 %.',
    'content' => <<<'HTML'
<figure>
  <a href="img/parathormon-prve-tri-roky-peritonealnej-dialyzy.webp" rel="noopener noreferrer" target="_blank"><img src="img/parathormon-prve-tri-roky-peritonealnej-dialyzy.webp" alt="Polopriesvitná štítna žľaza pri pohľade zozadu so štyrmi prištítnymi telieskami zvýraznenými jantárovou farbou na tmavom pozadí" width="1600" height="1000" loading="lazy" decoding="async"></a>
  <figcaption>Ilustračná poloschematická scéna: štítna žľaza zozadu so štyrmi prištítnymi telieskami. Nejde o snímku konkrétneho pacienta.</figcaption>
</figure>

<p>Sekundárna hyperparatyreóza je pri peritoneálnej dialýze (PD) rovnako vytrvalým problémom ako pri hemodialýze, len o nej máme menej údajov. Retrospektívna kohorta 325 dospelých pacientov z univerzitnej nemocnice v Porte ukazuje, že intaktný parathormón (iPTH) počas prvých troch rokov PD v priemere stúpal z 341 na 505 pg/ml. Podiel pacientov s hodnotou nad 600 pg/ml sa zvýšil z 12,3 % na 27,6 %, hoci sa súčasne zintenzívnila liečba kalcimimetikom, aktívnym vitamínom D aj viazačmi fosfátov [1].</p>

<p>Najsilnejším prediktorom ťažkej hyperparatyreózy v každom roku bola hodnota iPTH z predchádzajúceho merania. Vyšší sérový fosfát súvisel so stúpajúcou trajektóriou iPTH, vápnik nie. Ide o observačnú štúdiu jedného centra bez klinických výsledkov, takže dokladá priebeh biochemických ukazovateľov a ich vzájomné asociácie, nie prínos konkrétneho liečebného postupu.</p>

<h2>Prečo sa pýtať osobitne na peritoneálnu dialýzu</h2>

<p>Cieľové rozmedzie iPTH pre pacientov s chronickou chorobou obličiek štádia G5D vychádza z odporúčaní KDIGO pre minerálovú a kostnú poruchu pri chronickej chorobe obličiek (CKD-MBD): približne dvoj- až deväťnásobok hornej hranice referenčného rozmedzia použitej metódy [2]. Odporúčanie sa opiera prevažne o observačné údaje a platí rovnako pre hemodialýzu aj PD. Medzi modalitami pritom existujú fyziologické rozdiely: PD odstraňuje solúty kontinuálne, dlhšie zachováva reziduálnu funkciu obličiek a bilancia vápnika i fosfátu závisí od zloženia dialyzačného roztoku a od stravy. Väčšina dôkazov o vývoji parathormónu po začatí dialýzy však pochádza z hemodialyzačných kohort.</p>

<p>Z hemodialýzy vieme, že vysoký parathormón na začiatku dialýzy predznamenáva ťažko ovplyvniteľnú hyperparatyreózu. V analýze 5 683 incidentných pacientov z Dialysis Outcomes and Practice Patterns Study (DOPPS) malo po 9 až 12 mesiacoch hemodialýzy iPTH nad 600 pg/ml 29 % pacientov, ktorí začínali s hodnotou nad 600 pg/ml, ale len 7 % tých, ktorí začínali v rozmedzí 150 až 300 pg/ml; upravený rozdiel rizík bol 19 % (95 % interval spoľahlivosti, IS, 15 až 23 %), a to napriek častejšiemu predpisovaniu aktívneho vitamínu D a kalcimimetík [3]. Portugalská práca kladie tú istú otázku pre PD a predlžuje sledovanie na tri roky.</p>

<h2>Dizajn štúdie</h2>

<p>Autori retrospektívne spracovali údaje dospelých pacientov liečených PD v nemocnici Unidade Local de Saúde de São João v Porte v rokoch 2013 až 2025. Podmienkou zaradenia bolo najmenej 12 mesiacov PD. Vylúčení boli pacienti s viac ako šesťmesačnou predchádzajúcou hemodialýzou alebo s transplantáciou obličky pred začatím PD a pacienti bez dostupnej dokumentácie. Z 444 pacientov liečených PD v sledovanom období tak vypadlo 119: 12 pre chýbajúce záznamy, 70 pre trvanie PD kratšie ako 12 mesiacov a 37 pre predchádzajúcu hemodialýzu alebo transplantáciu [1].</p>

<p>Centrum používalo kontinuálnu ambulantnú aj automatizovanú PD, typ sa však v čase nezaznamenával a pacienti sa analyzovali ako jedna skupina. Štandardom boli glukózové roztoky s koncentráciou vápnika 1,25 mmol/l, ikodextrín s 1,75 mmol/l sa podával podľa indikácie na dlhú výmenu. Vápnik, fosfát, iPTH, alkalická fosfatáza a 25-hydroxyvitamín D sa odčítali pri začatí PD a potom raz ročne počas troch rokov. Pacientov rozdelili podľa iPTH do troch kategórií: pod 150, 150 až 600 a nad 600 pg/ml; poslednú autori označili ako ťažkú hyperparatyreózu. Pre orientáciu v jednotkách bežných v slovenských laboratóriách: 150 pg/ml zodpovedá približne 15,9 pmol/l a 600 pg/ml približne 63,6 pmol/l (prepočet redakcie, faktor 9,43). Trajektórie analyzovali zmiešanými modelmi pre opakované merania, prediktory iPTH nad 600 pg/ml logistickou regresiou osobitne pre prvý, druhý a tretí rok.</p>

<p>Priemerný vek pri začatí PD bol 53 ± 8,1 roka, 57,2 % tvorili muži, diabetes malo 26,2 % pacientov. Najčastejšími príčinami zlyhania obličiek boli chronická glomerulonefritída (24 %), diabetes (20,9 %) a autozómovo dominantná polycystická choroba obličiek (18,2 %). Medián iPTH pri začatí PD bol 281 pg/ml (medzikvartilové rozpätie 180,5 až 451 pg/ml) a medián reziduálnej funkcie obličiek 7,7 ml/min. Medián trvania PD dosiahol 39 mesiacov. Do konca sledovania podstúpilo 29,5 % pacientov transplantáciu, 11,7 % prešlo na hemodialýzu, ďalších 10,2 % dostalo obličku po období hemodialýzy a 14,4 % zomrelo; na PD zostalo 16,6 % [1].</p>

<h2>Výsledky: parathormón stúpal, vápnik sa nemenil</h2>

<div class="table-responsive" role="region" aria-label="Vývoj iPTH, vápnika a fosfátu počas troch rokov peritoneálnej dialýzy" tabindex="0">
<table>
  <thead>
    <tr><th scope="col">Ukazovateľ</th><th scope="col">Začiatok PD</th><th scope="col">1. rok</th><th scope="col">2. rok</th><th scope="col">3. rok</th></tr>
  </thead>
  <tbody>
    <tr><th scope="row">Počet pacientov s meraním</th><td>325</td><td>324</td><td>241</td><td>196</td></tr>
    <tr><th scope="row">iPTH, priemer ± SD (pg/ml)</th><td>341 ± 230</td><td>447 ± 250</td><td>491 ± 305</td><td>505 ± 292</td></tr>
    <tr><th scope="row">iPTH pod 150 pg/ml</th><td>14,2 %</td><td>5,9 %</td><td>10,0 %</td><td>10,7 %</td></tr>
    <tr><th scope="row">iPTH 150 až 600 pg/ml</th><td>73,5 %</td><td>72,2 %</td><td>64,3 %</td><td>61,7 %</td></tr>
    <tr><th scope="row">iPTH nad 600 pg/ml</th><td>12,3 %</td><td>21,9 %</td><td>25,7 %</td><td>27,6 %</td></tr>
    <tr><th scope="row">Fosfát, priemer (mg/dl)</th><td>4,9</td><td>4,8</td><td>4,9</td><td>5,1</td></tr>
  </tbody>
</table>
</div>
<p><small>Údaje z tabuľky 2 pôvodnej práce [1]. Zmena iPTH aj fosfátu v čase p &lt; 0,001. Fosfát 4,9 mg/dl zodpovedá približne 1,58 mmol/l a 5,1 mg/dl približne 1,65 mmol/l (prepočet redakcie).</small></p>

<p>Priemerný iPTH stúpol najviac v prvom roku a potom pokračoval pomalšie. Podiel pacientov v cieľovom rozmedzí 150 až 600 pg/ml klesol z 73,5 % na 61,7 % a podiel nad 600 pg/ml sa viac ako zdvojnásobil. Sérový vápnik sa v čase štatisticky významne nemenil (p = 0,46). Fosfát sa zmenil štatisticky významne, absolútne však len mierne, z 4,9 na 5,1 mg/dl. V zmiešanom modeli upravenom na čas, vápnik a fosfát zostal iPTH pri začatí PD silne spojený s neskoršími hodnotami (p &lt; 0,001), vyšší fosfát bol nezávisle spojený s vyšším iPTH (p = 0,001) a vápnik nie (p = 0,25). Reziduálna funkcia obličiek s trajektóriou iPTH nesúvisela [1].</p>

<h2>Čo predpovedalo ťažkú hyperparatyreózu</h2>

<p>V prvom roku zostali v multivariačnom modeli nezávisle spojené s iPTH nad 600 pg/ml vyšší vstupný iPTH (pomer šancí, OR, 1,004 na 1 pg/ml; 95 % IS 1,003 až 1,006), vyšší vstupný vápnik (OR 2,646 na 1 mEq/l; 95 % IS 1,341 až 5,220) a vyšší fosfát v prvom roku (OR 1,386 na 1 mg/dl; 95 % IS 1,039 až 1,850). Pomer šancí na jednotku pg/ml vyzerá zanedbateľne, na rozdiel 100 pg/ml však zodpovedá približne 1,5-násobným šanciam (odvodený prepočet, nie údaj autorov). V druhom roku bol hlavným nezávislým prediktorom iPTH z prvého roka (OR 1,003; 95 % IS 1,001 až 1,004) a v treťom roku iPTH z druhého roka (OR 1,003; 95 % IS 1,001 až 1,004). Ostatné klinické a biochemické premenné po zohľadnení predchádzajúcej hodnoty iPTH nezávislý vzťah nemali [1].</p>

<p>Autori sami upozorňujú, že pri častom výsledku pomery šancí nadhodnocujú relatívne riziko a nemajú sa čítať ako jeho priamy odhad. Praktický význam zistenia je jednoduchší: kto mal vysoký parathormón včera, má ho s veľkou pravdepodobnosťou vysoký aj zajtra, a to bez ohľadu na ostatné zachytené premenné.</p>

<h2>Liečba sa stupňovala, výsledok sa nezlepšil</h2>

<p>Podiel pacientov liečených cinakalcetom stúpol zo 6,1 % pri začatí PD na 18,1 %, 37,6 % a 46,3 % v treťom roku. Aktívny vitamín D (kalcitriol alebo alfakalcidol) užívalo na začiatku 53,2 % pacientov a v druhom roku 68,6 %, potom sa podiel ustálil. Viazače fosfátov, najmä sevelamer a kombinácia octanu vápenatého s uhličitanom horečnatým, užívalo 58,8 % pacientov na začiatku a 75,6 % v druhom aj treťom roku. Podávanie natívneho vitamínu D mierne kleslo z 32,6 % na 27,5 %. Najintenzívnejšie liečení boli pacienti s iPTH nad 600 pg/ml: v treťom roku dostávalo 60,3 % z nich cinakalcet a 81,1 % aktívny vitamín D [1].</p>

<p>Z dizajnu nevyplýva, že by liečba bola neúčinná. Štúdia nezaznamenávala dávky ani adherenciu a nemá kontrolnú skupinu, takže nevieme, ako by trajektória vyzerala bez intenzifikácie. Liečba bola zjavne reakciou na zhoršujúce sa hodnoty, čo je typické skreslenie indikáciou. Dokladá len to, že v reálnej praxi jedného centra stupňovanie liečby nezabránilo nárastu podielu pacientov s iPTH nad 600 pg/ml.</p>

<h2>Ako výsledky zapadajú do ďalších dôkazov</h2>

<p>Zistenia sú v súlade s hemodialyzačnými dátami DOPPS, podľa ktorých parathormón pred začatím dialýzy predurčuje jeho kontrolu o rok neskôr [3]. Za biologické vysvetlenie sa zvyčajne považuje nodulárna hyperplázia prištítnych teliesok so zníženou expresiou receptorov pre vápnik a vitamín D, ktorá odpoveď na medikamentóznu liečbu oslabuje. Portugalská štúdia túto hypotézu netestovala, histologické ani zobrazovacie údaje nemá.</p>

<p>Dôležitým protipólom je medzinárodná kohorta Peritoneal Dialysis Outcomes and Practice Patterns Study (PDOPPS). Zahŕňala pacientov z ôsmich krajín liečených PD dlhšie ako tri mesiace v rokoch 2014 až 2022, s meraním PTH u 12 642 pacientov. Medián PTH sa medzi krajinami líšil od 161 pg/ml v Japonsku po 363 pg/ml v USA. Vzťah PTH a mortality mal tvar písmena U s najnižším rizikom pri hodnotách 300 až 599 pg/ml; albumínom korigovaný vápnik 9,6 mg/dl a viac bol spojený s mortalitou vyššou takmer o 20 % [4]. Z toho vyplývajú dve veci. Nárast priemerného iPTH z 341 na 505 pg/ml sám osebe neznamená presun do pásma vyššieho rizika, lebo obe hodnoty ležia v rozmedzí, ktoré PDOPPS nespája so zvýšenou mortalitou. Klinicky podstatný je až nárast podielu pacientov nad 600 pg/ml. Zároveň aj PDOPPS je observačná a vzťah k mortalite nedokazuje príčinnosť.</p>

<p>Pri hodnotení treba myslieť aj na rozdiely v praxi. Japonská PD populácia má dlhodobo nižšie hodnoty PTH a iné zvyklosti v liečbe CKD-MBD [4], takže absolútne čísla z jedného portugalského centra sa nedajú mechanicky preniesť inam. Rovnako sa nedá z tejto práce usudzovať o porovnaní s hemodialýzou: autori citujú, že nárast pri hemodialýze býva menší, priame porovnanie modalít však neurobili.</p>

<p>Japonský register Japan Renal Data Registry sledoval 7 393 pacientov liečených PD s mediánom sledovania 3,0 roka; zomrelo 590 z nich, z toho 211 na kardiovaskulárnu príčinu. Vyšší albumínom korigovaný vápnik a vyšší fosfát súviseli s vyššou mortalitou. Nižší fosfát a nižší iPTH súviseli s menej častým prechodom na hemodialýzu a nižší fosfát aj s pomalším poklesom diurézy [5]. Pre PD je táto súvislosť s technickým zlyhaním a reziduálnou funkciou zaujímavá, lebo práve zachovaná diuréza je jednou z výhod metódy. Ide však o asociácie z registra bez možnosti odlíšiť príčinu od sprievodného javu.</p>

<p>Čínska retrospektívna kohorta 771 pacientov liečených PD definovala ťažkú sekundárnu hyperparatyreózu prísnejšie, ako iPTH nad 800 pg/ml pri troch meraniach po pulznej liečbe aktívnym vitamínom D. Takú hyperparatyreózu malo 75 pacientov (9,7 %) a medián doby do jej rozvoja bol 35 mesiacov. Nezávislými rizikovými faktormi boli vyšší vstupný PTH, dlhšie trvanie dialýzy, diabetes a nižšie Kt/V. Pacienti s ťažkou hyperparatyreózou mali vyššiu mortalitu na infekcie (12,0 % oproti 4,3 %) [6]. Zistenie o vstupnom PTH je v súlade s portugalskou kohortou; súvislosť s nižšou dávkou dialýzy naznačuje, že adekvátnosť PD a kontrola fosfátu môžu spolu súvisieť, dôkazom príčinnosti to však nie je.</p>

<p>Pri hodnotení prognostického významu samotného PTH je užitočný širší kontext. Metaanalýza 47 kohortových štúdií s 327 644 pacientmi s chronickou chorobou obličiek, prevažne liečených hemodialýzou, našla 18 % nárast rizika úmrtia na každý 1 mg/dl sérového fosfátu (RR 1,18; 95 % IS 1,12 až 1,25), no s PTH len nevýznamný vzťah (RR 1,01 na 100 pg/ml; 95 % IS 1,00 až 1,02) a s vápnikom hraničný (RR 1,08 na 1 mg/dl; 95 % IS 1,00 až 1,16) [7]. Autori zhodnotili, že dôkazy o silnom a nezávislom vzťahu PTH k mortalite sú slabé. Aj to podporuje čítanie portugalskej práce skôr ako informácie o fosfáte a o organizácii sledovania než ako argumentu pre agresívnejšie znižovanie PTH.</p>

<h2>Čo vieme o liečbe z randomizovaných štúdií</h2>

<p>Randomizovaných štúdií liečby sekundárnej hyperparatyreózy s klinickými výsledkami je málo a takmer všetky sa uskutočnili pri hemodialýze. Najväčšie skúšanie EVOLVE randomizovalo 3 883 pacientov liečených hemodialýzou s mediánom iPTH 693 pg/ml na cinakalcet alebo placebo k bežnej liečbe. Primárny zložený výsledok (úmrtie, infarkt myokardu, hospitalizácia pre nestabilnú angínu, srdcové zlyhávanie alebo periférnu cievnu príhodu) nastal u 48,2 % pacientov s cinakalcetom a 49,2 % s placebom (pomer rizík 0,93; 95 % IS 0,85 až 1,02) v neupravenej analýze podľa zámeru liečby. Hypokalciémia a gastrointestinálne nežiaduce účinky boli pri cinakalcete častejšie [8].</p>

<p>Skúšanie PARADIGM porovnalo u 312 pacientov liečených hemodialýzou s PTH nad 450 pg/ml cinakalcet a analógy vitamínu D v monoterapii počas 12 mesiacov. PTH klesol v priemere o 12,1 % pri cinakalcete a o 7,0 % pri analógoch vitamínu D (rozdiel -5,0 %; 95 % IS -15,4 až 5,4 %), hodnotu 300 pg/ml a nižšiu dosiahlo 19,4 % a 15,3 % pacientov. Cinakalcet viac spôsoboval hypokalciémiu, analógy vitamínu D hyperkalciémiu a hyperfosfatémiu [9]. Ani jedna monoterapia teda pri pokročilej hyperparatyreóze neznížila PTH výrazne, čo dobre zodpovedá portugalskému pozorovaniu, že stupňovanie liečby trend nezvrátilo.</p>

<p>Jediné randomizované údaje priamo z PD pochádzajú z pilotného skúšania PROCEED z Hongkongu. Šesťdesiatpäť pacientov s pokročilou sekundárnou hyperparatyreózou dostalo buď cinakalcet, alebo totálnu paratyreoidektómiu s autotransplantáciou do predlaktia. Po 12 mesiacoch sa nelíšili zmeny indexu hmotnosti ľavej komory, kalciového skóre koronárnych artérií, kalcifikácie chlopní, tuhosti aorty ani kvality života, hoci obe stratégie znížili vápnik, fosfát aj iPTH [10]. V sekundárnych ukazovateľoch paratyreoidektómia viac zvýšila kostnú denzitu driekovej chrbtice a krčka stehnovej kosti; podiel pacientov s osteopéniou alebo osteoporózou podľa T-skóre krčka stehnovej kosti klesol po operácii zo 78,2 % na 51,7 %, pri cinakalcete zo 65,7 % na 52,0 % (nevýznamne) [11]. Malý súbor, krátke sledovanie a chýbajúca histológia kosti robia z týchto výsledkov podklad pre hypotézy, nie pre rozhodnutie o liečbe konkrétneho pacienta.</p>

<h2>Čo z toho vyplýva pre prax</h2>

<p>Odporúčania KDIGO pre CKD-MBD platia pre PD bez zmeny: cieľom je udržať iPTH približne v rozmedzí dvoj- až deväťnásobku hornej hranice referenčného rozmedzia, sledovať trend a nereagovať na izolovanú hodnotu [2]. Portugalská kohorta k tomu pridáva argument, ktorý je skôr organizačný než farmakologický. Hodnotu iPTH pri začatí PD a po prvom roku stojí za to brať ako prognostickú informáciu a pacientov s vysokým vstupným iPTH sledovať pozornejšie. Ide o interpretáciu observačného zistenia, nie o overenú stratégiu: štúdia neukázala, že skoršia alebo intenzívnejšia liečba trajektóriu sploští ani že by to zlepšilo klinické výsledky.</p>

<p>Asociácia fosfátu s rastom iPTH podporuje dôraz na kontrolu fosfátu od začiatku PD, vrátane nutričného poradenstva a primeranej dávky dialýzy. Aj tu treba povedať, že ide o súvislosť, nie o dôkaz, že zníženie fosfátu v tejto populácii iPTH spomalí. Reziduálna funkcia obličiek v tejto kohorte trajektóriu iPTH nepredpovedala, takže zachovaná diuréza nie je dôvodom na menej dôsledné sledovanie.</p>

<p>Pri sledovaní trendu záleží aj na laboratóriu. V práci, v ktorej sa PTH 34 pacientov liečených hemodialýzou meral šiestimi automatizovanými metódami druhej generácie v troch typoch vzoriek, bolo pri porovnaní niektorých dvoch metód zaradených do inej kategórie až 11 z 34 pacientov; autori odporúčajú stanovenie zo séra a jednotný spôsob odberu [12]. Pri zmene laboratória alebo metódy preto môže časť zdanlivého vzostupu alebo poklesu PTH vyplývať z merania, nie zo stavu pacienta. Pevné prahy v pg/ml, napríklad 600 pg/ml, sa z tohto dôvodu nemajú preberať bez ohľadu na metódu.</p>

<p>Otvorené zostáva, či má zmysel cielenejšia kontrola PTH už pred začatím dialýzy, ako naznačujú autori analýzy DOPPS [3], a či by biochemicky lepšia kontrola znamenala menej zlomenín, kardiovaskulárnych príhod alebo úmrtí. Na tieto otázky musia odpovedať prospektívne štúdie s klinickými výsledkami.</p>

<h2>Limity</h2>

<ul>
  <li>Retrospektívny dizajn jedného centra s rizikom reziduálneho zmätenia a výberového skreslenia; prenositeľnosť na iné populácie a liečebné zvyklosti je obmedzená.</li>
  <li>Výrazný úbytok pacientov zo sledovania: z 325 pacientov malo meranie v treťom roku len 196. Transplantácia, prechod na hemodialýzu a úmrtie mohli vytvoriť skreslenie prežívajúcich, takže neskoršie časové body opisujú vybranú podskupinu.</li>
  <li>Vylúčenie pacientov s PD kratšou ako 12 mesiacov ďalej zužuje populáciu.</li>
  <li>Chýbajú klinické výsledky (zlomeniny, kardiovaskulárne príhody, hospitalizácie, mortalita), dávky liekov, adherencia a údaje o liečbe CKD-MBD pred začatím dialýzy.</li>
  <li>Typ PD (kontinuálna ambulantná alebo automatizovaná) sa nezaznamenával, hoci ovplyvňuje odstraňovanie fosfátu aj bilanciu vápnika.</li>
  <li>Hranice kategórií 150 a 600 pg/ml zodpovedajú dvoj- až deväťnásobku hornej hranice len pre konkrétnu metódu stanovenia; pri inej metóde nemusia sedieť.</li>
  <li>Pomery šancí pri častom výsledku nadhodnocujú relatívne riziko.</li>
  <li>V texte pôvodnej práce sú drobné vnútorné nezrovnalosti: pomer šancí pre vek v prvom roku je v tabuľke uvedený ako 0,972 (95 % IS 0,920 až 0,979), v texte ako 0,979 s intervalom 0,920 až 0,949, ktorý bodový odhad neobsahuje; vstupné podiely liečby sa medzi textom a tabuľkou mierne líšia. Tieto údaje preto v článku neuvádzame. Hlavné výsledky o trajektórii iPTH sú v abstrakte, tabuľke aj texte zhodné.</li>
</ul>

<h2>Záver</h2>

<p>Počas prvých troch rokov PD v tejto kohorte iPTH postupne stúpal a podiel pacientov s hodnotou nad 600 pg/ml sa viac ako zdvojnásobil napriek rastúcemu používaniu cinakalcetu, aktívneho vitamínu D a viazačov fosfátov. Najsilnejším prediktorom bola predchádzajúca hodnota iPTH a s rastom súvisel aj fosfát. Pre prax z toho vyplýva skôr dôslednejšie sledovanie od začiatku PD, s dôrazom na fosfát a na jednotnú metódu stanovenia PTH, než nový liečebný algoritmus. Randomizované skúšania z hemodialýzy ani pilotné skúšanie z PD zatiaľ nedokázali, že intenzívnejšie znižovanie PTH zlepšuje klinické výsledky.</p>

<hr>
<p><small><em>Článok je určený zdravotníckym pracovníkom. Nenahrádza individuálne klinické posúdenie ani platné odborné odporúčania.</em></small></p>

<h2>Literatúra</h2>
<ol>
  <li><em>Fernandes BJCM, Lopes MFD, Rocha MTAESMD, Costa MLC, Malheiro AIGB, Oliveira APCRDNE, Pereira Neto RM, Frazão JMMD. Longitudinal trajectories of parathyroid hormone and CKD-MBD management during the first three years of peritoneal dialysis. J Bras Nefrol. 2027;49(1):e20260107. DOI: <a href="https://doi.org/10.1590/2175-8239-JBN-2026-0107en" target="_blank" rel="noopener noreferrer">10.1590/2175-8239-JBN-2026-0107en</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/43118387/" target="_blank" rel="noopener noreferrer">PubMed 43118387</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13831653/" target="_blank" rel="noopener noreferrer">PMC13831653</a>.</em></li>
  <li><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD-MBD Update Work Group. KDIGO 2017 Clinical Practice Guideline Update for the Diagnosis, Evaluation, Prevention, and Treatment of Chronic Kidney Disease-Mineral and Bone Disorder (CKD-MBD). Kidney Int Suppl. 2017;7(1):1-59. DOI: <a href="https://doi.org/10.1016/j.kisu.2017.04.001" target="_blank" rel="noopener noreferrer">10.1016/j.kisu.2017.04.001</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/30675420/" target="_blank" rel="noopener noreferrer">PubMed 30675420</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC6340919/" target="_blank" rel="noopener noreferrer">PMC6340919</a>.</em></li>
  <li><em>Tabibzadeh N, Karaboyas A, Robinson BM, Csomor PA, Spiegel DM, Evenepoel P, Jacobson SH, Ureña-Torres PA, Fukagawa M, Al Salmi I, Liang X, Pisoni RL, Young EW. The risk of medically uncontrolled secondary hyperparathyroidism depends on parathyroid hormone levels at haemodialysis initiation. Nephrol Dial Transplant. 2021;36(1):160-169. DOI: <a href="https://doi.org/10.1093/ndt/gfaa195" target="_blank" rel="noopener noreferrer">10.1093/ndt/gfaa195</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/33068419/" target="_blank" rel="noopener noreferrer">PubMed 33068419</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC7771977/" target="_blank" rel="noopener noreferrer">PMC7771977</a>.</em></li>
  <li><em>Nitta K, Bieber B, Karaboyas A, Johnson DW, Kanjanabuch T, Kim YL, Lambie M, Hartman J, Shen JI, Naljayan M, Pecoits-Filho R, Robinson BM, Pisoni RL, Perl J, Kawanishi H. International variations in serum PTH and calcium levels and their mortality associations in peritoneal dialysis patients: Results from PDOPPS. Perit Dial Int. 2024;44(4):275-286. DOI: <a href="https://doi.org/10.1177/08968608241235516" target="_blank" rel="noopener noreferrer">10.1177/08968608241235516</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/38501163/" target="_blank" rel="noopener noreferrer">PubMed 38501163</a>.</em></li>
  <li><em>Murashima M, Fujii N, Goto S, Hasegawa T, Abe M, Hanafusa N, Fukagawa M, Hamano T. Associations of calcium, phosphate and intact parathyroid hormone levels with mortality, residual kidney function and technical failure among patients on peritoneal dialysis. Clin Kidney J. 2023;16(11):1957-1964. DOI: <a href="https://doi.org/10.1093/ckj/sfad223" target="_blank" rel="noopener noreferrer">10.1093/ckj/sfad223</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/37915934/" target="_blank" rel="noopener noreferrer">PubMed 37915934</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10616493/" target="_blank" rel="noopener noreferrer">PMC10616493</a>.</em></li>
  <li><em>Li Y, Feng X, Chen N, Song S, Yu M, Wang Y, Zhang H, Wang L, Chen M, Tian N. Prognosis and factors related to severe secondary hyperparathyroidism in long-term peritoneal dialysis patients. Ren Fail. 2024;46(1):2356022. DOI: <a href="https://doi.org/10.1080/0886022X.2024.2356022" target="_blank" rel="noopener noreferrer">10.1080/0886022X.2024.2356022</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/38803195/" target="_blank" rel="noopener noreferrer">PubMed 38803195</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11136472/" target="_blank" rel="noopener noreferrer">PMC11136472</a>.</em></li>
  <li><em>Palmer SC, Hayen A, Macaskill P, Pellegrini F, Craig JC, Elder GJ, Strippoli GF. Serum levels of phosphorus, parathyroid hormone, and calcium and risks of death and cardiovascular disease in individuals with chronic kidney disease: a systematic review and meta-analysis. JAMA. 2011;305(11):1119-1127. DOI: <a href="https://doi.org/10.1001/jama.2011.308" target="_blank" rel="noopener noreferrer">10.1001/jama.2011.308</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/21406649/" target="_blank" rel="noopener noreferrer">PubMed 21406649</a>.</em></li>
  <li><em>EVOLVE Trial Investigators; Chertow GM, Block GA, Correa-Rotter R, Drüeke TB, Floege J, Goodman WG, Herzog CA, Kubo Y, London GM, Mahaffey KW, Mix TC, Moe SM, Trotman ML, Wheeler DC, Parfrey PS. Effect of cinacalcet on cardiovascular disease in patients undergoing dialysis. N Engl J Med. 2012;367(26):2482-2494. DOI: <a href="https://doi.org/10.1056/NEJMoa1205624" target="_blank" rel="noopener noreferrer">10.1056/NEJMoa1205624</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/23121374/" target="_blank" rel="noopener noreferrer">PubMed 23121374</a>.</em></li>
  <li><em>Wetmore JB, Gurevich K, Sprague S, Da Roza G, Buerkert J, Reiner M, Goodman W, Cooper K. A randomized trial of cinacalcet versus vitamin D analogs as monotherapy in secondary hyperparathyroidism (PARADIGM). Clin J Am Soc Nephrol. 2015;10(6):1031-1040. DOI: <a href="https://doi.org/10.2215/CJN.07050714" target="_blank" rel="noopener noreferrer">10.2215/CJN.07050714</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/25904755/" target="_blank" rel="noopener noreferrer">PubMed 25904755</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC4455208/" target="_blank" rel="noopener noreferrer">PMC4455208</a>.</em></li>
  <li><em>Wang AY, Lo WK, Cheung SC, Tang TK, Yau YY, Lang BH. Parathyroidectomy versus oral cinacalcet on cardiovascular parameters in peritoneal dialysis patients with advanced secondary hyperparathyroidism (PROCEED): a randomized trial. Nephrol Dial Transplant. 2023;38(8):1823-1835. DOI: <a href="https://doi.org/10.1093/ndt/gfad043" target="_blank" rel="noopener noreferrer">10.1093/ndt/gfad043</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/36869794/" target="_blank" rel="noopener noreferrer">PubMed 36869794</a>.</em></li>
  <li><em>Wang AY, Tang TK, Yau YY, Lo WK. Impact of parathyroidectomy versus oral cinacalcet on bone mineral density in patients on peritoneal dialysis with advanced secondary hyperparathyroidism: the PROCEED pilot randomized trial. Am J Kidney Dis. 2024;83(4):456-466.e1. DOI: <a href="https://doi.org/10.1053/j.ajkd.2023.10.007" target="_blank" rel="noopener noreferrer">10.1053/j.ajkd.2023.10.007</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/38040277/" target="_blank" rel="noopener noreferrer">PubMed 38040277</a>.</em></li>
  <li><em>Joly D, Drueke TB, Alberti C, Houillier P, Lawson-Body E, Martin KJ, Massart C, Moe SM, Monge M, Souberbielle JC. Variation in serum and plasma PTH levels in second-generation assays in hemodialysis patients: a cross-sectional study. Am J Kidney Dis. 2008;51(6):987-995. DOI: <a href="https://doi.org/10.1053/j.ajkd.2008.01.017" target="_blank" rel="noopener noreferrer">10.1053/j.ajkd.2008.01.017</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/18430500/" target="_blank" rel="noopener noreferrer">PubMed 18430500</a>.</em></li>
</ol>

<p><small><em>Poznámka k dôkazom: Pôvodnú prácu [1] sme prečítali v plnom texte z PubMed Central vrátane tabuliek; všetky čísla v článku pochádzajú z abstraktu a tabuliek 1 až 4. Záznam v PubMed neuvádza opravu ani stiahnutie (overené 7. 12. 2026). Údaje DOPPS [3] a PDOPPS [4] sú prevzaté z abstraktov, citované odporúčanie KDIGO [2] z textu pôvodnej práce a záznamu odporúčania. Údaje z prác [5] až [12] sú prevzaté z abstraktov v PubMed, kde nie je uvedená oprava ani stiahnutie (overené 8. 12. 2026). Prepočty jednotiek a prepočet pomeru šancí na 100 pg/ml sú výpočty redakcie, nie údaje autorov.</em></small></p>

<h3>Súvisiace články</h3>
<ul>
  <li><a href="article.php?slug=progresia-kalcifikacie-koronarnych-arterii-ckd-horcik-pth">Progresia kalcifikácie koronárnych artérií pri chronickej chorobe obličiek: horčík a PTH</a></li>
  <li><a href="article.php?slug=nutricne-riziko-albumin-peritonealna-dialyza">Nutričné riziko a albumín pri peritoneálnej dialýze</a></li>
  <li><a href="article.php?slug=tenapanor-vyssia-davka-kostna-resorpcia-crevna-pasaz">Tenapanor vo vyššej dávke, kostná resorpcia a črevná pasáž</a></li>
</ul>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'parathormon-prve-tri-roky-peritonealnej-dialyzy',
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
