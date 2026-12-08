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
    'title' => 'Počiatočná liečba lupusovej nefritídy triedy III a IV: metaanalýza pre odporúčanie ACR',
    'slug' => 'lupusova-nefritida-trieda-iii-iv-pociatocna-liecba-metaanalyza-acr',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Systematický prehľad 32 štúdií so 4 638 pacientmi: pridanie kalcineurínového inhibítora k mykofenolátu zvýšilo úplnú renálnu odpoveď z 22,9 % na 42,7 %, belimumab z 19,7 % na 30,0 %.',
    'content' => <<<'HTML'
<figure>
  <a href="img/lupusova-nefritida-trieda-iii-iv-pociatocna-liecba-metaanalyza-acr.webp" rel="noopener noreferrer" target="_blank"><img src="img/lupusova-nefritida-trieda-iii-iv-pociatocna-liecba-metaanalyza-acr.webp" alt="Priesvitný glomerul na tmavomodrom pozadí, ku ktorému sa zľava zbiehajú tri tenké svetelné prúdy v tyrkysovej, jantárovej a fialovej farbe" width="1600" height="1000" loading="lazy" decoding="async"></a>
  <figcaption>Ilustračná scéna: kombinovaná liečba zameraná na glomerul. Nejde o histologický obraz.</figcaption>
</figure>

<p>Systematický prehľad a metaanalýza, ktoré pripravili podklady pre odporúčanie American College of Rheumatology (ACR) k lupusovej nefritíde, zhŕňajú 32 štúdií so 4 638 pacientmi s proliferatívnou lupusovou nefritídou triedy III alebo IV, s membranóznou zložkou triedy V alebo bez nej. Najpresvedčivejší výsledok sa týka pridania kalcineurínového inhibítora k mykofenolátu: úplnú renálnu odpoveď dosiahlo 42,7 % pacientov oproti 22,9 % pri samotnom mykofenoláte (relatívne riziko, RR, 1,83; 95 % interval spoľahlivosti, IS, 1,42 až 2,36), so strednou istotou dôkazov. Pridanie belimumabu k štandardnej liečbe zvýšilo podiel úplných odpovedí z 19,7 % na 30,0 % (RR 1,52; 95 % IS 1,09 až 2,12) [1].</p>

<p>Viaceré ďalšie porovnania majú nízku alebo veľmi nízku istotu dôkazov. Prehľad nehodnotil samostatne čistú triedu V, do analýzy sa ešte nedostala štúdia REGENCY s obinutuzumabom a výsledky dôležité pre pacientov, napríklad zlyhanie obličiek alebo úmrtie, sú v randomizovaných skúšaniach zriedkavé. Metaanalýza preto spoľahlivo opisuje renálnu odpoveď v horizonte jedného až dvoch rokov, nie dlhodobú prognózu obličiek.</p>

<h2>Klinická otázka</h2>

<p>Indukčná liečba proliferatívnej lupusovej nefritídy sa dlhé roky opierala o dva lieky: mykofenolát, presnejšie analógy kyseliny mykofenolovej (mykofenolát mofetil alebo mykofenolát sodný), alebo cyklofosfamid podávaný intravenózne, a to buď vo vysokých dávkach podľa protokolu National Institutes of Health (NIH), alebo v nízkych dávkach podľa protokolu Euro-Lupus. Oba prístupy sa kombinujú s glukokortikoidmi. Úplnú renálnu odpoveď však pri nich v skúšaniach dosahuje len menšina pacientov.</p>

<p>Za posledných päť rokov pribudli randomizované skúšania kombinovanej liečby: belimumab k štandardnej indukcii (BLISS-LN), voklosporín k mykofenolátu (AURORA 1) a obinutuzumab k mykofenolátu (REGENCY). Klinik preto nerozhoduje len medzi mykofenolátom a cyklofosfamidom, ale aj o tom, či od začiatku pridať tretí liek a ktorý. Na to sa zameriava aj odporúčanie ACR z roku 2024, publikované v roku 2025 [2], ktorého dôkazovým podkladom je posudzovaný prehľad.</p>

<h2>Metodika prehľadu</h2>

<p>Autori prehľadávali databázy do 10. júna 2024 a protokol vopred zaregistrovali v registri PROSPERO (CRD42024545198). Zaradili randomizované kontrolované skúšania a nerandomizované štúdie intervencie u pacientov s biopticky potvrdenou lupusovou nefritídou triedy III alebo IV podľa klasifikácie International Society of Nephrology a Renal Pathology Society, s triedou V alebo bez nej. Výsledný súbor tvorí 29 randomizovaných skúšaní a 3 nerandomizované štúdie so 4 638 pacientmi [1].</p>

<p>Hlavnými ukazovateľmi boli úplná a čiastočná renálna odpoveď, relapsy nefritídy, pokles odhadovanej glomerulovej filtrácie (eGFR), zlyhanie obličiek, úmrtie a nežiaduce udalosti vrátane infekcií a leukopénie. Údaje sa spájali párovými metaanalýzami s modelom náhodných efektov a istota dôkazov sa hodnotila metódou GRADE (Grading of Recommendations Assessment, Development and Evaluation). Treba zdôrazniť, že definície úplnej renálnej odpovede sa medzi skúšaniami líšia v prahu proteinúrie, v požiadavke na stabilitu eGFR aj v časovom bode hodnotenia. Spájanie odpovedí z rôznych skúšaní je preto metodicky prípustné, no presnosť odhadu znižuje.</p>

<h2>Hlavné výsledky</h2>

<div class="table-responsive" role="region" aria-label="Hlavné porovnania počiatočnej liečby lupusovej nefritídy triedy III a IV" tabindex="0">
<table>
  <caption>Úplná renálna odpoveď v hlavných porovnaniach [1]</caption>
  <thead>
    <tr>
      <th scope="col">Porovnanie</th>
      <th scope="col">Úplná renálna odpoveď, RR (95 % IS)</th>
      <th scope="col">Podklad</th>
      <th scope="col">Istota dôkazov (GRADE)</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">Mykofenolát + kalcineurínový inhibítor oproti mykofenolátu</th>
      <td>1,83 (1,42 až 2,36)</td>
      <td>2 skúšania, 622 pacientov; 42,7 % oproti 22,9 %</td>
      <td>stredná</td>
    </tr>
    <tr>
      <th scope="row">Belimumab + štandardná liečba oproti štandardnej liečbe</th>
      <td>1,52 (1,09 až 2,12)</td>
      <td>1 skúšanie (BLISS-LN), 446 pacientov; 30,0 % oproti 19,7 %</td>
      <td>stredná</td>
    </tr>
    <tr>
      <th scope="row">Mykofenolát + takrolimus oproti cyklofosfamidu i.v.</th>
      <td>1,73 (1,25 až 2,41)</td>
      <td>3 skúšania, 262 pacientov; 47,3 % oproti 26,7 %</td>
      <td>nízka</td>
    </tr>
    <tr>
      <th scope="row">Cyklofosfamid i.v. oproti mykofenolátu</th>
      <td>0,93 (0,78 až 1,11)</td>
      <td>11 skúšaní, 1 033 pacientov; 31,8 % oproti 33,3 %</td>
      <td>stredná</td>
    </tr>
    <tr>
      <th scope="row">Mykofenolát + anti-CD20 protilátka oproti mykofenolátu</th>
      <td>1,09 (0,79 až 1,51)</td>
      <td>3 skúšania, 447 pacientov; bez skúšania REGENCY</td>
      <td>nízka až stredná (súhrnné hodnotenie porovnania)</td>
    </tr>
  </tbody>
</table>
</div>

<h3>Kalcineurínový inhibítor k mykofenolátu</h3>

<p>Porovnanie stojí na dvoch skúšaniach s voklosporínom (AURA-LV a AURORA 1) so 622 pacientmi. Úplnú renálnu odpoveď dosiahlo 152 z 356 pacientov s kombinovanou liečbou a 61 z 266 pacientov so samotným mykofenolátom, čo zodpovedá približne 190 odpovediam navyše na 1 000 liečených. Zvýšil sa aj podiel čiastočných odpovedí (RR 1,35; 95 % IS 1,14 až 1,60). Závažné nežiaduce udalosti sa štatisticky nelíšili (RR 1,20; 95 % IS 0,57 až 2,51) a nelíšil sa ani výskyt poklesu eGFR o viac ako 30 % (RR 1,08; 95 % IS 0,59 až 1,95), oba odhady sú však veľmi nepresné [1]. V samotnom skúšaní AURORA 1 dosiahlo úplnú renálnu odpoveď v 52. týždni 41 % pacientov s voklosporínom oproti 23 % s placebom (pomer šancí 2,65; 95 % IS 1,64 až 4,27) [3].</p>

<p>Mykofenolát v kombinácii s takrolimom prekonal v troch skúšaniach v úplnej renálnej odpovedi cyklofosfamid (RR 1,73; 95 % IS 1,25 až 2,41), istota je však nízka. Kombinácia mala oveľa menej leukopénie (RR 0,08; 95 % IS 0,01 až 0,63), naopak hraničný signál smerom k častejšej hypertenzii (RR 2,87; 95 % IS 0,99 až 8,3) a k závažným nežiaducim udalostiam (RR 2,60; 95 % IS 0,95 až 7,14) [1].</p>

<h3>Belimumab k štandardnej liečbe</h3>

<p>Pridanie belimumabu zvýšilo podiel úplných renálnych odpovedí z 44 z 223 na 67 z 223 pacientov, teda približne o 103 na 1 000 liečených [1]. Prínos sa sústreďuje na pacientov s mykofenolátovým základom (RR 2,01; 95 % IS 1,19 až 3,38; 328 pacientov), pri nízkodávkovom cyklofosfamide podľa protokolu Euro-Lupus bol odhad neurčitý (RR 1,07; 95 % IS 0,41 až 2,78; 118 pacientov). Nežiaduce udalosti a infekcie boli v oboch ramenách podobné. Celé porovnanie stojí na jedinom skúšaní BLISS-LN, v ktorom bola v 104. týždni primárna účinnostná renálna odpoveď 43 % oproti 32 % a úplná renálna odpoveď 30 % oproti 20 % [4]. Výsledok podskupiny s cyklofosfamidom nie je dôkazom interakcie; skupina bola malá a interval spoľahlivosti široký.</p>

<h3>Mykofenolát oproti cyklofosfamidu</h3>

<p>V jedenástich skúšaniach s 1 033 pacientmi sa úplná renálna odpoveď medzi cyklofosfamidom a mykofenolátom nelíšila (RR 0,93; 95 % IS 0,78 až 1,11). Cyklofosfamid však súvisel s častejšími infekciami (RR 1,55; 95 % IS 1,30 až 1,86; približne 127 infekcií navyše na 1 000 liečených) a s hraničným nárastom leukopénie (RR 1,47; 95 % IS 1,00 až 2,16). Pre zlyhanie obličiek je odhad nepoužiteľne nepresný (RR 1,32; 95 % IS 0,50 až 3,47) [1]. Prehľad nehodnotil neplodnosť, ktorá je pri cyklofosfamide klinicky závažným hľadiskom najmä u mladých žien.</p>

<p>Pri porovnaní mykofenolátu s takrolimom v monoterapii bola úplná renálna odpoveď podobná (RR 1,02), relapsov nefritídy však bolo pri mykofenoláte menej (RR 0,68; 95 % IS 0,49 až 0,93). Takrolimus prekonal cyklofosfamid v úplnej renálnej odpovedi (RR pre cyklofosfamid 0,76; 95 % IS 0,61 až 0,93). Všetky skúšania porovnávajúce takrolimus v monoterapii s mykofenolátom alebo cyklofosfamidom sa uskutočnili v Číne a v iných populáciách zatiaľ neboli zopakované [1].</p>

<h3>Anti-CD20 protilátky</h3>

<p>V troch skúšaniach so 447 pacientmi (rituximab, okrelizumab a obinutuzumab vo fáze 2) pridanie anti-CD20 protilátky k mykofenolátu nezvýšilo podiel úplných renálnych odpovedí (RR 1,09; 95 % IS 0,79 až 1,51), znížilo však výskyt relapsov nefritídy (RR 0,18; 95 % IS 0,04 až 0,77) a súviselo s priaznivejším sklonom eGFR (rozdiel priemerov 4,09 ml/min/1,73 m² za rok; 95 % IS 0,20 až 7,98) [1]. Tento záver je už čiastočne prekonaný. Skúšanie REGENCY s obinutuzumabom, publikované po uzávierke rešerše, zaradilo 271 pacientov a v 76. týždni zaznamenalo úplnú renálnu odpoveď u 46,4 % pacientov s obinutuzumabom oproti 33,1 % s placebom (rozdiel 13,4 percentuálneho bodu; 95 % IS 2,0 až 24,8), za cenu častejších závažných nežiaducich udalostí, najmä infekcií vrátane COVID-19 [5].</p>

<h2>Čo ukazujú ďalšie metaanalýzy</h2>

<p>Prehľad pre ACR nie je jediným súhrnom dôkazov a jeho závery sa dajú porovnať s dvoma ďalšími prácami s odlišnou metodikou. Cochranov prehľad z roku 2018 zahrnul 74 randomizovaných alebo kvázirandomizovaných skúšaní s 5 175 účastníkmi, z toho 67 skúšaní so 4 791 účastníkmi hodnotilo indukčnú liečbu. Pri porovnaní mykofenolátu s intravenóznym cyklofosfamidom vyšiel odhad pre úplnú remisiu mierne v prospech mykofenolátu (RR 1,17; 95 % IS 0,97 až 1,42; nízka istota), interval však zahŕňa aj nulový rozdiel. Mykofenolát pravdepodobne znižuje výskyt alopécie (RR 0,29; 95 % IS 0,19 až 0,46) a zvyšuje výskyt hnačky (RR 2,42; 95 % IS 1,64 až 3,58). Pre závažné infekcie Cochranov prehľad rozdiel nenašiel (RR 1,02; 95 % IS 0,67 až 1,54; nízka istota) a vplyv na úmrtie a zlyhanie obličiek hodnotil ako veľmi neistý, lebo tieto udalosti boli v skúšaniach zriedkavé. Kombinácia mykofenolátu s takrolimom mohla oproti cyklofosfamidu zvýšiť podiel úplných remisií (RR 2,38; 95 % IS 1,07 až 5,30; nízka istota) [8].</p>

<p>Rozdiel v infekciách medzi Cochranovým prehľadom a prehľadom pre ACR (RR 1,02 oproti 1,55) neznamená, že jeden z nich je chybný. Prehľady sa líšia súborom skúšaní, obdobím rešerše aj definíciou výsledku: Cochrane hodnotil závažné infekcie, prehľad pre ACR infekcie celkovo. Pre prax z toho vyplýva opatrnejšie čítanie: vyšší výskyt infekcií pri cyklofosfamide je pravdepodobný, jeho veľkosť a klinická závažnosť sú neisté.</p>

<p>Sieťová metaanalýza z roku 2026 spracovala 12 indukčných randomizovaných skúšaní, v ktorých sa osem rôznych trojkombinácií porovnávalo so štandardnou dvojkombináciou. V priamych porovnaniach so štandardnou liečbou zvýšili primárnu renálnu remisiu takrolimus (pomer prínosu 1,91; 95 % interval vierohodnosti 1,45 až 2,56), voklosporín (1,69; 1,30 až 2,23), obinutuzumab (1,41; 1,09 až 1,84) a belimumab (1,32; 1,04 až 1,69). Pomery závažných nežiaducich udalostí a závažných infekcií sa medzi trojkombináciami nelíšili. Kalcineurínové inhibítory sa v poradí účinnosti umiestnili najvyššie [9]. Poradie z nepriamych porovnaní je však len odhad: skúšania mali rozdielne definície remisie, časové body aj populácie a väčšina skúšaní s takrolimom pochádza z Číny. Sieťová metaanalýza preto nenahrádza priame porovnanie kombinácií, ktoré stále chýba.</p>

<p>Najväčšie samostatné skúšanie takzvanej viaccielenej liečby (multitarget therapy) prebehlo v 26 čínskych centrách. Pacienti dostávali takrolimus 4 mg denne a mykofenolát mofetil 1,0 g denne, alebo intravenózny cyklofosfamid 0,75 g/m² (upravovaný od 0,5 do 1,0 g/m²) každé štyri týždne, v oboch ramenách po pulzoch metylprednizolónu. Po 24 týždňoch dosiahlo úplnú remisiu 45,9 % pacientov s viaccielenou liečbou oproti 25,6 % s cyklofosfamidom (rozdiel 20,3 percentuálneho bodu; 95 % IS 10,0 až 30,6) a celkovú odpoveď 83,5 % oproti 63,0 %. Nežiaduce udalosti malo 91 zo 181 oproti 95 zo 181 pacientov [10]. Skúšanie bolo otvorené a krátke a jeho prenositeľnosť na európsku populáciu nebola overená.</p>

<h2>Dlhodobé údaje z rozšírení skúšaní</h2>

<p>Kritikou kombinácií s kalcineurínovým inhibítorom je obava z dlhodobej nefrotoxicity. Čiastočne na ňu odpovedá skúšanie AURORA 2, v ktorom 216 pacientov zo skúšania AURORA 1 pokračovalo v zaslepenej liečbe ďalšie dva roky, celkovo teda tri roky. Úplnú renálnu odpoveď po troch rokoch malo 50,9 % pacientov s voklosporínom a 39,0 % v kontrolnej skupine (pomer šancí 1,74; 95 % IS 1,00 až 3,03). Sklon korigovanej eGFR za dvojročné pokračovanie bol pri voklosporíne -0,2 ml/min/1,73 m² (95 % IS -3,0 až 2,7) a v kontrolnej skupine -5,4 ml/min/1,73 m² (95 % IS -8,4 až -2,3). Pokles glomerulovej filtrácie ako nežiaducu udalosť hlásili skúšajúci častejšie pri voklosporíne (10,3 % oproti 5,0 %), podobne hypertenziu (8,6 % oproti 7,0 %) [11]. Údaje sú povzbudivé, no ide o rozšírenie skúšania s vybranými pacientmi, ktorí prvý rok dokončili, financované výrobcom, a tri roky na posúdenie chronickej nefrotoxicity nestačia.</p>

<p>Pri belimumabe priniesla sekundárna analýza skúšania BLISS-LN dve klinicky dôležité zistenia. Prínos v renálnej odpovedi sa sústredil na pacientov s proliferatívnou nefritídou a pomerom bielkovín a kreatinínu v moči pod 3 g/g, pri vstupnej proteinúrii 3 g/g a vyššej a pri subepitelových depozitoch sa zlepšenie odpovede nepozorovalo. V celej populácii belimumab znížil riziko renálnych príhod alebo úmrtia, relapsov nefritídy a trvalého poklesu eGFR o 30 % alebo 40 % [12]. Ďalšia post hoc analýza z roku 2026 sa obmedzila na 271 pacientov s triedou III alebo IV liečených mykofenolátom; rozdiel v úplnej renálnej odpovedi v prospech belimumabu tu bol 14,9 percentuálneho bodu oproti 10,3 bodu v celej populácii skúšania [13]. Obe analýzy sú post hoc, pripravili ich autori spojení s výrobcom a výsledky podskupín majú hodnotu hypotézy, nie dôkazu interakcie. Sú však v súlade s tým, že ACR uprednostňuje pri proteinúrii 3 g/g a vyššej kalcineurínový inhibítor a pri nižšej proteinúrii s extrarenálnou aktivitou belimumab.</p>

<p>Pre nízkodávkový cyklofosfamid je k dispozícii najdlhšie sledovanie zo všetkých režimov. Desaťročné výsledky skúšania Euro-Lupus s 90 pacientmi neukázali rozdiel medzi nízkou a vysokou dávkou intravenózneho cyklofosfamidu, po ktorých nasledoval azatioprín, v úmrtí (11 % oproti 4 %), trvalom zdvojnásobení kreatinínu (14 % oproti 11 %) ani v zlyhaní obličiek (5 % oproti 9 %). Včasný pokles proteinúrie po začatí liečby zostal aj po desiatich rokoch prediktorom dobrého výsledku [14]. Skúšanie zahŕňalo prevažne európskych pacientov a jeho sila na rozlíšenie rozdielov v zriedkavých udalostiach bola malá.</p>

<h2>Ako výsledky zapadajú do odporúčaní</h2>

<p>Odporúčanie ACR obsahuje 28 odstupňovaných odporúčaní, z toho 7 silných a 21 podmienených, a 13 vyhlásení o dobrej praxi. Pri aktívnej proliferatívnej nefritíde odporúča pulznú dávku glukokortikoidov s postupným znižovaním perorálnej dávky a k nej dva ďalšie imunosupresíva; liečbu u pacientov s úplnou odpoveďou odporúča udržiavať tri až päť rokov [2]. Takzvaná trojkombinácia je tak pre ACR predvolenou voľbou, nie výnimkou.</p>

<p>Porovnávacia analýza imunonefrologickej pracovnej skupiny European Renal Association (ERA) ukazuje, že odporúčania ACR, European Alliance of Associations for Rheumatology (EULAR) a Kidney Disease: Improving Global Outcomes (KDIGO) sa zbiehajú pri troch kombináciách: mykofenolát s belimumabom, mykofenolát s kalcineurínovým inhibítorom a nízkodávkový cyklofosfamid s belimumabom. EULAR pridáva aj mykofenolát s obinutuzumabom. KDIGO 2024 ponecháva v stupňovitom rámci aj dvojkombináciu, teda mykofenolát alebo nízkodávkový cyklofosfamid s glukokortikoidmi, a kombinácie uvádza ako ďalšie možnosti [6, 7].</p>

<p>ACR navyše naznačuje, ktorá kombinácia sa hodí ku ktorému fenotypu. Mykofenolát s belimumabom uprednostňuje pri významnej extrarenálnej aktivite, pri eGFR 45 ml/min/1,73 m² a nižšej, pri hypertenzii alebo pri výraznej chronickosti v biopsii. Mykofenolát s kalcineurínovým inhibítorom pri proteinúrii 3 g/g a vyššej so zachovanou funkciou obličiek. Nízkodávkový cyklofosfamid s belimumabom pri intolerancii mykofenolátu, pochybnej adherencii alebo rýchlo progredujúcej glomerulonefritíde [7]. Toto profilovanie je expertný konsenzus odvodený z vlastností liekov a vstupných kritérií skúšaní, nie výsledok porovnania kombinácií medzi sebou. Priame porovnanie belimumabu a voklosporínu neexistuje. ACR sa navyše obmedzilo na lieky schválené Úradom pre potraviny a liečivá (FDA) k roku 2024, preto obinutuzumab v jeho odporúčaniach nefiguruje.</p>

<h2>Riziko skreslenia a prenositeľnosť</h2>

<ul>
  <li>Najsilnejšie odhady stoja na malom počte skúšaní, ktoré financoval výrobca skúšaného lieku: AURA-LV a AURORA 1 pre voklosporín, BLISS-LN pre belimumab.</li>
  <li>Úplná renálna odpoveď je zložený náhradný ukazovateľ. V skúšaní BLISS-LN bolo pri belimumabe menej renálnych príhod alebo úmrtí (pomer rizík 0,51; 95 % IS 0,34 až 0,77) [4], metaanalýza však nedokladá, že kombinovaná liečba znižuje výskyt zlyhania obličiek alebo úmrtia; na to sú skúšania krátke a udalostí je málo. Priaznivejší sklon eGFR v rozšíreniach skúšaní AURORA 2 a BLISS-LN je sekundárny alebo post hoc výsledok [11, 12].</li>
  <li>Skúšania s takrolimom v monoterapii pochádzajú výlučne z Číny. Odpoveď na liečbu sa môže medzi populáciami líšiť.</li>
  <li>Prehľad nehodnotil čistú triedu V, neplodnosť ani dlhodobú toxicitu kalcineurínových inhibítorov pre obličky, ktorú pri dlhodobom podávaní nemožno vylúčiť z jedno- až dvojročných údajov.</li>
  <li>V texte pôvodnej práce sú pri niektorých sekundárnych porovnaniach drobné nezrovnalosti medzi textom a tabuľkami, napríklad v počte skúšaní a pacientov pri porovnaní protokolov NIH a Euro-Lupus. Tieto údaje v článku preto neuvádzame. Výsledky v tabuľke vyššie sú v abstrakte, texte aj tabuľkách zhodné.</li>
</ul>

<h2>Čo z toho vyplýva pre nefrológa</h2>

<p>Pre pacienta s novodiagnostikovanou proliferatívnou lupusovou nefritídou a zachovanou funkciou obličiek majú dnes najsilnejšiu oporu dve kombinácie postavené na mykofenoláte: s kalcineurínovým inhibítorom, kde je prínos v renálnej odpovedi najväčší a istota stredná, a s belimumabom, kde je prínos menší, no bezpečnostný profil priaznivý a liek pôsobí aj na extrarenálnu aktivitu. Cyklofosfamid zostáva rovnako účinný ako mykofenolát v dosiahnutí odpovede, ale za cenu viac infekcií a rizika pre plodnosť, preto ho odporúčania vyhradzujú najmä pre rýchlo progredujúce formy a pre pacientov, ktorí mykofenolát neznášajú alebo ho neužívajú spoľahlivo.</p>

<p>Voľbu medzi kombináciami ovplyvňujú aj praktické okolnosti, ktoré metaanalýza nerieši: pri kalcineurínovom inhibítore funkcia obličiek na začiatku, krvný tlak a liekové interakcie, pri belimumabe spôsob podávania a dostupnosť. Obidva lieky vyžadujú overenie úhradových podmienok a znenia súhrnu charakteristických vlastností lieku platného v Slovenskej republike.</p>

<p>Otvorené zostávajú tri otázky: či trojkombinácia zlepšuje dlhodobé prežívanie obličiek, ako dlho kombinovanú liečbu udržiavať a ako vyberať pacientov, ktorí trojkombináciu nepotrebujú a vystačia si s dvojkombináciou. Odpoveď na ne neprinesie ďalšia metaanalýza krátkych skúšaní, ale dlhšie sledovanie existujúcich kohort a skúšania s klinickými výsledkami.</p>

<h2>Záver</h2>

<p>Systematický prehľad pre odporúčanie ACR potvrdzuje, že pridanie kalcineurínového inhibítora alebo belimumabu k mykofenolátu zvyšuje podiel úplných renálnych odpovedí pri lupusovej nefritíde triedy III a IV, pričom pri kalcineurínovom inhibítore je odhad najväčší a istota stredná. Cyklofosfamid a mykofenolát sú v odpovedi rovnocenné, cyklofosfamid však nesie viac infekcií. Prínos kombinovanej liečby pre zlyhanie obličiek a prežívanie zatiaľ dokázaný nie je.</p>

<hr>
<p><small><em>Článok je určený zdravotníckym pracovníkom. Nenahrádza individuálne klinické posúdenie, platné odborné odporúčania ani súhrn charakteristických vlastností lieku.</em></small></p>

<h2>Literatúra</h2>
<ol>
  <li><em>Kawtharany H, Figueroa-Parra G, Cuéllar-Gutiérrez MC, Sanchez-Rodriguez A, Azzam M, Bartels CM, Cunha JS, DeQuattro K, Fava A, Garg S, Greco J, Iyer P, Johannemann AS, Jorge A, Kasturi S, Khawandi J, Kirou KA, Legge A, Liang KV, Lockwood MM, Williams JN, Sammaritano LR, Askanase A, Bermas BL, Dall'Era M, Duarte-García A, Hiraki LT, Rovin B, Son MBF, Turner AS, Mustafa RA. Comparison of efficacy and safety of initial therapy in patients with class III or IV ± V lupus nephritis: a systematic review and meta-analysis. ACR Open Rheumatol. 2026;8(12):e90163. DOI: <a href="https://doi.org/10.1002/acr2.90163" target="_blank" rel="noopener noreferrer">10.1002/acr2.90163</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/43144691/" target="_blank" rel="noopener noreferrer">PubMed 43144691</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13841191/" target="_blank" rel="noopener noreferrer">PMC13841191</a>.</em></li>
  <li><em>Sammaritano LR, Askanase A, Bermas BL, Dall'Era M, Duarte-García A, Hiraki LT, Rovin BH, Son MBF, Alvarado A, Aranow C, Barnado A, Broder A, Brunner HI, Chowdhary V, Contreras G, Felix C, Ferucci ED, Gibson KL, Hersh AO, Izmirly PM, Kalunian K, Kamen D, Rollins B, Smith BJ, Thomas A, Timlin H, Wallace DJ, Ward M, Azzam M, Bartels CM, Cunha JS, DeQuattro K, Fava A, Figueroa-Parra G, Garg S, Greco J, Cuéllar-Gutiérrez MC, Iyer P, Johannemann AS, Jorge A, Kasturi S, Kawtharany H, Khawandi J, Kirou KA, Legge A, Liang KV, Lockwood MM, Sanchez-Rodriguez A, Turgunbaev M, Williams JN, Turner AS, Mustafa RA. 2024 American College of Rheumatology (ACR) guideline for the screening, treatment, and management of lupus nephritis. Arthritis Rheumatol. 2025;77(9):1115-1135. DOI: <a href="https://doi.org/10.1002/art.43212" target="_blank" rel="noopener noreferrer">10.1002/art.43212</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/40331662/" target="_blank" rel="noopener noreferrer">PubMed 40331662</a>.</em></li>
  <li><em>Rovin BH, Teng YKO, Ginzler EM, Arriens C, Caster DJ, Romero-Diaz J, Gibson K, Kaplan J, Lisk L, Navarra S, Parikh SV, Randhawa S, Solomons N, Huizinga RB. Efficacy and safety of voclosporin versus placebo for lupus nephritis (AURORA 1): a double-blind, randomised, multicentre, placebo-controlled, phase 3 trial. Lancet. 2021;397(10289):2070-2080. DOI: <a href="https://doi.org/10.1016/S0140-6736(21)00578-X" target="_blank" rel="noopener noreferrer">10.1016/S0140-6736(21)00578-X</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/33971155/" target="_blank" rel="noopener noreferrer">PubMed 33971155</a>.</em></li>
  <li><em>Furie R, Rovin BH, Houssiau F, Malvar A, Teng YKO, Contreras G, Amoura Z, Yu X, Mok CC, Santiago MB, Saxena A, Green Y, Ji B, Kleoudis C, Burriss SW, Barnett C, Roth DA. Two-year, randomized, controlled trial of belimumab in lupus nephritis. N Engl J Med. 2020;383(12):1117-1128. DOI: <a href="https://doi.org/10.1056/NEJMoa2001180" target="_blank" rel="noopener noreferrer">10.1056/NEJMoa2001180</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/32937045/" target="_blank" rel="noopener noreferrer">PubMed 32937045</a>.</em></li>
  <li><em>Furie RA, Rovin BH, Garg JP, Santiago MB, Aroca-Martínez G, Zuta Santillán AE, Alvarez D, Navarro Sandoval C, Lila AM, Tumlin JA, Saxena A, Irazoque Palazuelos F, Raghu H, Yoo B, Hassan I, Martins E, Sehgal H, Kirchner P, Ross Terres J, Omachi TA, Schindler T, Pendergraft WF, Malvar A; REGENCY Trial Investigators. Efficacy and safety of obinutuzumab in active lupus nephritis. N Engl J Med. 2025;392(15):1471-1483. DOI: <a href="https://doi.org/10.1056/NEJMoa2410965" target="_blank" rel="noopener noreferrer">10.1056/NEJMoa2410965</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/39927615/" target="_blank" rel="noopener noreferrer">PubMed 39927615</a>.</em></li>
  <li><em>Kidney Disease: Improving Global Outcomes (KDIGO) Lupus Nephritis Work Group. KDIGO 2024 Clinical Practice Guideline for the management of lupus nephritis. Kidney Int. 2024;105(1S):S1-S69. DOI: <a href="https://doi.org/10.1016/j.kint.2023.09.002" target="_blank" rel="noopener noreferrer">10.1016/j.kint.2023.09.002</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/38182286/" target="_blank" rel="noopener noreferrer">PubMed 38182286</a>.</em></li>
  <li><em>Xipell M, Iraola M, Mirioglu S, Moran SM, Steiger S, Stevens KI, Teng YKO, Frangou E, Bruchfeld A, Quintana LF, Kronbichler A; Immunonephrology Working Group (IWG) of the European Renal Association (ERA). Comparative analysis of lupus nephritis guidelines: ACR 2025, EULAR 2025, and KDIGO 2024. Nephrol Dial Transplant. 2026;41(12):2247-2256. DOI: <a href="https://doi.org/10.1093/ndt/gfag106" target="_blank" rel="noopener noreferrer">10.1093/ndt/gfag106</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/42101868/" target="_blank" rel="noopener noreferrer">PubMed 42101868</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13796039/" target="_blank" rel="noopener noreferrer">PMC13796039</a>.</em></li>
  <li><em>Tunnicliffe DJ, Palmer SC, Henderson L, Masson P, Craig JC, Tong A, Singh-Grewal D, Flanc RS, Roberts MA, Webster AC, Strippoli GF. Immunosuppressive treatment for proliferative lupus nephritis. Cochrane Database Syst Rev. 2018;6(6):CD002922. DOI: <a href="https://doi.org/10.1002/14651858.CD002922.pub4" target="_blank" rel="noopener noreferrer">10.1002/14651858.CD002922.pub4</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/29957821/" target="_blank" rel="noopener noreferrer">PubMed 29957821</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC6513226/" target="_blank" rel="noopener noreferrer">PMC6513226</a>.</em></li>
  <li><em>Contreras G, Mechery V, Kota S, Del Castillo Rix D, Bandes M, Dejman A, Zuo Y, Duque JC, Munoz Mendoza J. Network meta-analysis of triple immunosuppressive therapies and standard of care for induction of remission of active lupus nephritis. Lupus. 2026;35(12):1257-1268. DOI: <a href="https://doi.org/10.1177/09612033261474940" target="_blank" rel="noopener noreferrer">10.1177/09612033261474940</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/42557215/" target="_blank" rel="noopener noreferrer">PubMed 42557215</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13569920/" target="_blank" rel="noopener noreferrer">PMC13569920</a>.</em></li>
  <li><em>Liu Z, Zhang H, Liu Z, Xing C, Fu P, Ni Z, Chen J, Lin H, Liu F, He Y, He Y, Miao L, Chen N, Li Y, Gu Y, Shi W, Hu W, Liu Z, Bao H, Zeng C, Zhou M. Multitarget therapy for induction treatment of lupus nephritis: a randomized trial. Ann Intern Med. 2015;162(1):18-26. DOI: <a href="https://doi.org/10.7326/M14-1030" target="_blank" rel="noopener noreferrer">10.7326/M14-1030</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/25383558/" target="_blank" rel="noopener noreferrer">PubMed 25383558</a>.</em></li>
  <li><em>Saxena A, Ginzler EM, Gibson K, Satirapoj B, Santillán AEZ, Levchenko O, Navarra S, Atsumi T, Yasuda S, Chavez-Perez NN, Arriens C, Parikh SV, Caster DJ, Birardi V, Randhawa S, Lisk L, Huizinga RB, Teng YKO. Safety and efficacy of long-term voclosporin treatment for lupus nephritis in the phase 3 AURORA 2 clinical trial. Arthritis Rheumatol. 2024;76(1):59-67. DOI: <a href="https://doi.org/10.1002/art.42657" target="_blank" rel="noopener noreferrer">10.1002/art.42657</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/37466424/" target="_blank" rel="noopener noreferrer">PubMed 37466424</a>.</em></li>
  <li><em>Rovin BH, Furie R, Teng YKO, Contreras G, Malvar A, Yu X, Ji B, Green Y, Gonzalez-Rivera T, Bass D, Gilbride J, Tang CH, Roth DA. A secondary analysis of the Belimumab International Study in Lupus Nephritis trial examined effects of belimumab on kidney outcomes and preservation of kidney function in patients with lupus nephritis. Kidney Int. 2022;101(2):403-413. DOI: <a href="https://doi.org/10.1016/j.kint.2021.08.027" target="_blank" rel="noopener noreferrer">10.1016/j.kint.2021.08.027</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/34560137/" target="_blank" rel="noopener noreferrer">PubMed 34560137</a>.</em></li>
  <li><em>Furie R, Anders HJ, Bertsias G, Delgado A, Levy RA, Curtis P, O'Shea C, Tomlinson R, Rovin B. A post hoc analysis of BLISS-LN found belimumab plus mycophenolate mofetil improves kidney outcomes versus placebo plus mycophenolate mofetil in active lupus nephritis. Kidney Int. 2026;110(2):451-462. DOI: <a href="https://doi.org/10.1016/j.kint.2026.03.030" target="_blank" rel="noopener noreferrer">10.1016/j.kint.2026.03.030</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/42173278/" target="_blank" rel="noopener noreferrer">PubMed 42173278</a>.</em></li>
  <li><em>Houssiau FA, Vasconcelos C, D'Cruz D, Sebastiani GD, de Ramon Garrido E, Danieli MG, Abramovicz D, Blockmans D, Cauli A, Direskeneli H, Galeazzi M, Gül A, Levy Y, Petera P, Popovic R, Petrovic R, Sinico RA, Cattaneo R, Font J, Depresseux G, Cosyns JP, Cervera R. The 10-year follow-up data of the Euro-Lupus Nephritis Trial comparing low-dose and high-dose intravenous cyclophosphamide. Ann Rheum Dis. 2010;69(1):61-64. DOI: <a href="https://doi.org/10.1136/ard.2008.102533" target="_blank" rel="noopener noreferrer">10.1136/ard.2008.102533</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/19155235/" target="_blank" rel="noopener noreferrer">PubMed 19155235</a>.</em></li>
</ol>

<p><small><em>Poznámka k dôkazom: Systematický prehľad [1] sme prečítali v plnom texte z PubMed Central vrátane tabuliek; záznam v PubMed neuvádza opravu ani stiahnutie (overené 7. 12. 2026). Údaje zo skúšaní AURORA 1, BLISS-LN a REGENCY a z odporúčania ACR sú prevzaté z abstraktov v PubMed, porovnanie odporúčaní z plného textu práce [7]. Údaje z prác [8] až [14] sú prevzaté z abstraktov v PubMed, kde nie je uvedená oprava ani stiahnutie (overené 8. 12. 2026). Počty odpovedí navyše na 1 000 liečených uvádzajú autori prehľadu.</em></small></p>

<h3>Súvisiace články</h3>
<ul>
  <li><a href="article.php?slug=kdigo-2024-lupusova-nefritida-klinicka-prax">KDIGO 2024 pri lupusovej nefritíde v klinickej praxi</a></li>
  <li><a href="article.php?slug=lupusova-nefritida-liecit-hned-biopsiu-co-najskor">Lupusová nefritída: liečiť hneď, biopsiu čo najskôr</a></li>
  <li><a href="article.php?slug=cielenie-b-buniek-imunitne-podmienene-nefropatie-kdigo">Cielenie na B-bunky pri imunitne podmienených nefropatiách</a></li>
</ul>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'lupusova-nefritida-trieda-iii-iv-pociatocna-liecba-metaanalyza-acr',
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
