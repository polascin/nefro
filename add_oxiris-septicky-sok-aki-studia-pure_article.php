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
    'title'        => 'Membrána oXiris pri septickom šoku s akútnym poškodením obličiek. Výsledky a hranice štúdie PURE',
    'slug'         => 'oxiris-septicky-sok-aki-studia-pure',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'V pilotnej štúdii PURE zomrelo do 28 dní 39 zo 100 pacientov s membránou oXiris a 48 zo 102 s bežnou membránou. Rozdiel nebol štatisticky významný a štúdia prínos ani poškodenie nevylúčila.',
    'content'      => <<<'HTML'
<p>V pilotnej randomizovanej štúdii PURE zomrelo do 28 dní 39 zo 100 pacientov liečených membránou oXiris a 48 zo 102 pacientov liečených bežnou membránou. Rozdiel 8,1 percentuálneho bodu vyzerá sľubne, jeho 95 % interval spoľahlivosti však siaha od poklesu mortality o 21,7 bodu až po jej zvýšenie o 5,6 bodu. Štúdia teda prínos membrány nepreukázala, ale ani nevylúčila. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Medzinárodné odporúčania <em>Surviving Sepsis Campaign</em> z roku 2026 navrhujú techniky očisťovania krvi pri sepse a septickom šoku nepoužívať. Ide o podmienené odporúčanie s veľmi nízkou istotou dôkazov. Vyšlo ešte pred publikovaním štúdie PURE a jej výsledok podľa nášho hodnotenia nedáva dôvod postupovať inak. <sup>[<a href="#zdroj-1">1</a>, <a href="#zdroj-2">2</a>]</sup></p>
<figure><img src="img/oxiris-septicky-sok-aki-studia-pure.png" alt="Pohľad do dutého vlákna s tyrkysovou pórovitou stenou, pri ktorej sa držia zlatisté častice, kým stredom prúdia červené krvinky, ako pripomienka adsorpcie na membráne." width="1600" height="1000"><figcaption>Ilustračná scéna zachytáva vnútro dutého vlákna filtra. Zlatisté častice pri stene predstavujú látky, ktoré má membrána viazať, stredom prúdia červené krvinky. Nejde o snímku skutočného výrobku ani o doklad účinku.</figcaption></figure>
<h2>Dve otázky, ktoré treba oddeliť</h2>
<p>Pacient so septickým šokom a akútnym poškodením obličiek (AKI, z angl. <em>acute kidney injury</em>) môže potrebovať kontinuálnu náhradu funkcie obličiek (CRRT, z angl. <em>continuous renal replacement therapy</em>). Prvou otázkou je, či a kedy ju začať. Druhá sa týka filtra: má pracovisko použiť bežnú membránu, alebo membránu, ktorá má navyše viazať endotoxín a cytokíny?</p>
<p>PURE odpovedá iba na druhú otázku. Zaradila pacientov, u ktorých ošetrujúci intenzivista o začatí CRRT rozhodol nezávisle od štúdie. Z jej výsledku preto nemožno odvodiť, že by sa mala CRRT začať skôr alebo len preto, aby sa krv očistila od zápalových mediátorov. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Odporúčania z roku 2026 sú v tomto bode jasné. Ak pacient so sepsou a AKI nemá jednoznačnú indikáciu na náhradu funkcie obličiek, navrhujú ju nepoužiť. Ak ju potrebuje, pripúšťajú kontinuálnu aj intermitentnú metódu. <sup>[<a href="#zdroj-2">2</a>]</sup> Opatrnosť pri včasnom začatí podporuje aj štúdia IDEAL-ICU so 488 randomizovanými pacientmi so septickým šokom a ťažkým AKI, ktorí nemali život ohrozujúce komplikácie AKI. Do 90 dní zomrelo 58 % pacientov pri včasnej a 54 % pri odloženej stratégii. V skupine s odloženým začiatkom 38 % pacientov náhradu funkcie obličiek vôbec nedostalo, 17 % však splnilo kritériá na jej naliehavé začatie. <sup>[<a href="#zdroj-3">3</a>]</sup> Odklad si preto vyžaduje dôsledné sledovanie.</p>
<h2>Ako má membrána pôsobiť</h2>
<p>Základom oXirisu je membrána AN69, kopolymér akrylonitrilu a metalylsulfonátu sodného. Jej povrch je upravený polyetylénimínom, ktorý má zvýšiť väzbu endotoxínu, a je naň naviazaný heparín. Samotný materiál AN69 viaže cytokíny. <sup>[<a href="#zdroj-1">1</a>, <a href="#zdroj-4">4</a>]</sup> Filter tak v jednom okruhu spája náhradu funkcie obličiek s adsorpciou.</p>
<p>V laboratórnom okruhu s ľudskou plazmou zachytil oXiris za dve hodiny približne 68 % pridaného endotoxínu, adsorbér s polymyxínom B približne 83 %. Rozdiel v tomto čase nebol štatisticky významný. Pri cytokínoch bol oXiris porovnateľný s adsorbérom CytoSorb. Dvaja z troch autorov tejto práce boli zamestnancami výrobcu a tretí preň pracoval ako konzultant. <sup>[<a href="#zdroj-5">5</a>]</sup></p>
<p>Pokles koncentrácie v uzavretom okruhu však nehovorí, čo sa stane u pacienta, ktorému sa endotoxín naďalej uvoľňuje z neošetreného ložiska a cytokíny vznikajú v tkanivách. Klinické merania sa rozchádzajú:</p>
<ul>
<li>V zaslepenej skríženej štúdii so 16 pacientmi so septickým šokom klesol endotoxín počas prvého obdobia u 7 z 9 pacientov s oXirisom a u 1 zo 6 pacientov so štandardným filtrom. Do tohto porovnania autori zahrnuli aj dvoch pacientov zo skúšobnej fázy. V druhom období významný pokles nenastal ani v jednej skupine. Štúdia bola čiastočne podporená grantom výrobcu. <sup>[<a href="#zdroj-6">6</a>]</sup></li>
<li>Švajčiarska štúdia ENDoX randomizovala 30 pacientov s ťažkým refraktérnym septickým šokom a vysokou aktivitou endotoxínu do troch skupín. Medián poklesu aktivity endotoxínu za 72 hodín bol 12 % pri štandardnej liečbe, 21 % pri oXirise a 23 % pri polymyxíne B (p = 0,82). Skupiny sa nelíšili ani poklesom cytokínov, ani znižovaním dávok vazopresorov. <sup>[<a href="#zdroj-7">7</a>]</sup></li>
<li>V štúdii ECMORIX so 40 pacientmi s kardiogénnym šokom liečenými mimotelovou membránovou oxygenáciou, ktorí potrebovali aj náhradu funkcie obličiek, sa koncentrácia endotoxínu po 24 hodinách medzi oXirisom a filtrom ST-150 nelíšila. <sup>[<a href="#zdroj-8">8</a>]</sup></li>
</ul>
<p>Všetky tri štúdie boli malé a tretia sa netýkala sepsy. Ukazujú však, že ani samotný predpokladaný mechanizmus nie je u pacientov spoľahlivo potvrdený. V PURE sa endotoxín ani cytokíny v krvi nemerali. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<h2>Ako prebiehala štúdia PURE</h2>
<p>PURE bola pilotná štúdia s paralelnými skupinami. Od januára do novembra 2025 prebiehala na dvoch pracoviskách intenzívnej starostlivosti v Saudskej Arábii. Zaradení boli dospelí so septickým šokom podľa kritérií Sepsis-3 a s AKI podľa kritérií KDIGO (<em>Kidney Disease: Improving Global Outcomes</em>), ktorí potrebovali CRRT. Z 251 vhodných pacientov bolo randomizovaných 204. Dvaja pacienti zo skupiny s oXirisom sa z analýzy vyradili po odvolaní súhlasu s použitím údajov, takže sa hodnotilo 100 a 102 pacientov. Stav na 28. deň bol známy u všetkých hodnotených. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Obe skupiny sa liečili kontinuálnou venovenóznou hemodialýzou na rovnakej prístrojovej platforme, s predpísanou dávkou 20 až 30 ml/kg/h a s nefrakcionovaným heparínom v okruhu. Filter oXiris sa mal podľa protokolu meniť každých 24 hodín, najdlhšie počas 72 hodín. V kontrolnej skupine si pracoviská volili bežnú membránu podľa miestnych zvyklostí. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Typ kontrolného filtra ani interval jeho výmeny sa centrálne nezaznamenávali. Autori upozorňujú, že aj bežné membrány na báze AN69 môžu adsorbovať. Nemožno teda predpokladať, že sa oXiris porovnával s membránou bez adsorpčných vlastností. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Priemerný vek bol v oboch skupinách približne 60 rokov, východiskové skóre orgánového zlyhávania SOFA (z angl. <em>Sequential Organ Failure Assessment</em>) približne 12 bodov a laktát vyše 5 mmol/l. Gramnegatívne baktérie sa vykultivovali približne u troch štvrtín pacientov a najčastejším zdrojom bola brušná infekcia. Skupiny sa napriek randomizácii líšili. Pacienti s oXirisom mali na začiatku nižší, teda horší pomer parciálneho tlaku kyslíka v artériovej krvi k inspiračnej frakcii kyslíka (195,5 oproti 229,8) a o niečo vyššiu dávku noradrenalínu (0,39 oproti 0,36 µg/kg/min). <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<h2>Mortalita do 28 dní</h2>
<p>Primárnym ukazovateľom bolo úmrtie z akejkoľvek príčiny do 28 dní od začatia CRRT. Mortalita bola 39,0 % pri oXirise a 47,1 % v kontrolnej skupine. Pomer rizík bol 0,83 (95 % interval spoľahlivosti 0,60 až 1,14) a p = 0,247. Po úprave o deväť východiskových premenných vyšiel pomer šancí úmrtia 0,61 (95 % interval spoľahlivosti 0,33 až 1,14). Autori túto analýzu označili za exploračnú. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Počet pacientov, ktorých treba liečiť na odvrátenie jedného úmrtia, z týchto údajov neuvádzame. Interval spoľahlivosti zahŕňa prínos aj poškodenie, takže jedno číslo by vyvolalo zdanie presnosti, ktorú štúdia nemá. Rovnako sa rozhodli aj autori. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Cieľ približne 100 pacientov v skupine vychádzal z možností náboru a z dostupnosti filtrov, nie z výpočtu potrebného na dôkaz účinku. <sup>[<a href="#zdroj-1">1</a>]</sup> Podľa nášho orientačného prepočtu by na zachytenie rozdielu medzi mortalitou 47 % a 39 % s 80 % silou testu a na hladine významnosti 5 % bolo potrebných približne 600 pacientov v každej skupine. Štúdia s veľkosťou PURE by takýto skutočný rozdiel odhalila približne v jednom z piatich prípadov. Neprítomnosť štatistickej významnosti preto nie je dôkazom, že membrána nefunguje.</p>
<p>Autori doplnili aj bayesovskú analýzu. Pravdepodobnosť, že šanca úmrtia je pri oXirise nižšia, odhadli na 89,7 %. Číslo zvádza k optimistickému výkladu, má však dve slabiny. Analýza vznikla dodatočne a vychádzala z apriórneho predpokladu odvodeného zo štúdie Tigris, ktorá skúmala iné zariadenie u inak vybraných pacientov. Navyše hovorí o akomkoľvek znížení, aj klinicky zanedbateľnom. Bayesovský pomer šancí 0,75 mal 95 % interval vierohodnosti 0,47 až 1,18, teda takisto nevylúčil nulový ani nepriaznivý účinok. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<h2>Prečo nestačí nižšia dávka noradrenalínu</h2>
<p>Po 72 hodinách bola priemerná dávka noradrenalínu 0,18 µg/kg/min pri oXirise a 0,25 µg/kg/min v kontrolnej skupine. Nižší bol aj laktát (2,2 oproti 2,8 mmol/l), C-reaktívny proteín (54,6 oproti 75,2 mg/l) a skóre SOFA (3,1 oproti 3,5). Pobyt na jednotke intenzívnej starostlivosti trval priemerne 13,7 oproti 16,1 dňa. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Tieto čísla by sa dali čítať ako doklad rýchlejšieho zotavenia. Autori takýto záver výslovne nevyvodzujú. Nevedeli overiť, koľko pacientov sa v danom čase hodnotilo ani ako sa naložilo s údajmi zomretých, preložených a pacientov, ktorým sa vazopresory už vysadili. Preto neuviedli intervaly spoľahlivosti ani hodnoty p. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Pri septickom šoku je to zásadná prekážka. Pacientovi, ktorý zomrel na druhý deň, už po 72 hodinách nemožno nič zmerať. Priemery na začiatku a po troch dňoch tak môžu opisovať rôznych ľudí. Podobne kratší pobyt na jednotke intenzívnej starostlivosti môže znamenať skoršie zotavenie aj skoršie úmrtie.</p>
<p>Opatrnosť podporuje aj vnútorná súvislosť uvedených hodnôt. V pôvodnom skóre SOFA sa už samotná dávka noradrenalínu nad 0,1 µg/kg/min hodnotí štyrmi bodmi. <sup>[<a href="#zdroj-9">9</a>]</sup> Priemerné dávky 0,18 a 0,25 µg/kg/min pri celkovom priemernom skóre 3,1 a 3,5 by sa dali vysvetliť tak, že časť pacientov noradrenalín už nedostávala a iní ho potrebovali veľa, alebo tým, že oba priemery pochádzajú z rozdielnych skupín pacientov. Ide o našu úvahu. Zo zverejnených súhrnných údajov sa nedá rozhodnúť.</p>
<p>Aký rozdiel urobí započítanie úmrtí, ukazuje retrospektívna práca, v ktorej autori porovnali 69 spárovaných dvojíc pacientov s oXirisom a s filtrom M100. Dní bez vazopresorov bolo pri oXirise viac (24 oproti 19, p = 0,04). Keď autori zohľadnili úmrtie ako konkurenčnú udalosť, rozdiel v ukončení liečby vazopresormi sa nepotvrdil. <sup>[<a href="#zdroj-10">10</a>]</sup></p>
<h2>Čo bolo známe pred štúdiou PURE</h2>
<p>Metaanalýza z roku 2023 spojila 14 prác o oXirise so 695 pacientmi a zistila nižšiu 28-dňovú mortalitu (pomer šancí 0,53; 95 % interval spoľahlivosti 0,36 až 0,77). Desať zo 14 prác však bolo observačných a štyri randomizované štúdie mali nejasné riziko skreslenia. Mortalita do 90 dní ani nemocničná mortalita sa nelíšili. Istotu dôkazov autori hodnotili ako nízku až veľmi nízku. <sup>[<a href="#zdroj-11">11</a>]</sup></p>
<p>Druhá metaanalýza zahrnula desať štúdií so 481 kriticky chorými pacientmi. Nižšia mortalita (pomer rizík 0,78; 95 % interval spoľahlivosti 0,62 až 0,98) vyšla zo šiestich nerandomizovaných prác. Jediná randomizovaná štúdia, ktorá uvádzala 28-dňovú mortalitu, významný rozdiel nezistila. <sup>[<a href="#zdroj-12">12</a>]</sup> Sieťová metaanalýza obmedzená na randomizované štúdie odhadla pre oXiris oproti štandardnej liečbe pomer rizík 0,72 s intervalom 0,29 až 1,78 a s veľmi nízkou istotou. <sup>[<a href="#zdroj-13">13</a>]</sup></p>
<p>Priaznivejšie výsledky observačných prác môžu súvisieť s výberom liečby. Filter sa v nich neprideľoval náhodne a jeho voľba mohla závisieť od stavu pacienta, jeho prognózy aj obdobia liečby. Ani novšie kohorty nie sú jednotné. V istanbulskom súbore 360 pacientov prežilo pobyt na jednotke intenzívnej starostlivosti 61,7 % pacientov s oXirisom a 48,9 % so štandardným filtrom. Rozdiel pretrval aj po štatistickej úprave, hoci pacienti s oXirisom mali na začiatku vyššie skóre SOFA. Autori napriek tomu žiadajú overenie v randomizovaných štúdiách. <sup>[<a href="#zdroj-14">14</a>]</sup> V menšej kolumbijskej kohorte, ktorá mala po spárovaní 81 pacientov, bola 28-dňová mortalita 67,9 % pri oXirise a 69,8 % pri membráne AN69ST, teda prakticky rovnaká. <sup>[<a href="#zdroj-15">15</a>]</sup></p>
<p>PURE je medzi randomizovanými štúdiami oXirisu pri septickom šoku, ktoré sme našli, najväčšia. Skrížená štúdia zahrnula 16 a ENDoX 30 pacientov. <sup>[<a href="#zdroj-6">6</a>, <a href="#zdroj-7">7</a>]</sup> V šanghajskej štúdii so 16 pacientmi s chirurgickým septickým šokom a AKI klesla dávka noradrenalínu počas prvých ôsmich hodín pri oXirise viac než pri filtri AN69ST. Na posúdenie mortality bola primalá. <sup>[<a href="#zdroj-16">16</a>]</sup></p>
<h2>Čo naznačujú iné spôsoby očisťovania krvi</h2>
<p>Jednotlivé zariadenia sa líšia tým, čo viažu, ako dlho sa používajú a u koho sa skúšali. Výsledok jedného sa nedá preniesť na druhé. Ich história však vysvetľuje, prečo sú odporúčania zdržanlivé.</p>
<p>Štúdia EUPHRATES porovnala hemoperfúziu s polymyxínom B so simulovaným výkonom u 450 pacientov so septickým šokom a zvýšenou aktivitou endotoxínu. Do 28 dní zomrelo 37,7 % liečených a 34,5 % kontrolných pacientov. <sup>[<a href="#zdroj-17">17</a>]</sup> Nadväzujúca štúdia Tigris zaradila už len 157 pacientov s multiorgánovou dysfunkciou a aktivitou endotoxínu od 0,60 do 0,89. Mortalita bola 39 % oproti 45 %. Upravený pomer šancí 0,67 mal 95 % interval vierohodnosti 0,39 až 1,08 a pravdepodobnosť prínosu vyšla 95,3 %. Po 90 dňoch bol odhad priaznivejší (0,54; 0,32 až 0,87). Závažnú nežiaducu udalosť malo 30 % liečených a 22 % kontrolných pacientov. Štúdia bola otvorená, financovala ju spoločnosť Spectral Medical a výpočet sa opieral aj o podskupinu zo štúdie EUPHRATES. <sup>[<a href="#zdroj-18">18</a>]</sup></p>
<p>Podobne vyznela štúdia CLEANSE s adsorbérom HA-330. Mortalita bola 44 % oproti 58 % a pomer rizík 0,76 (95 % interval spoľahlivosti 0,54 až 1,07). Nábor sa pre pomalý postup a nedostatok financií skončil po 128 zo 206 plánovaných pacientov. <sup>[<a href="#zdroj-19">19</a>]</sup></p>
<p>Neistota má aj druhú stranu. Štúdia COMPACT-2 skúšala pri septickom šoku spojenú plazmafiltráciu s adsorpciou a predčasne sa zastavila pre možné poškodenie. Nemocničná mortalita bola 55,6 % v liečenej a 46,2 % v kontrolnej skupine (p = 0,35). V neplánovanej analýze bola mortalita pri tejto liečbe vyššia než v kontrolnej skupine u pacientov bez ťažkého zlyhania obličiek a stúpala s objemom spracovanej plazmy. <sup>[<a href="#zdroj-20">20</a>]</sup> Neškodnosť očisťovania krvi preto nemožno považovať za samozrejmú.</p>
<p>Autori odporúčaní z roku 2026 vychádzali pri hemoperfúzii zo 41 randomizovaných štúdií. Krátkodobá mortalita bola síce s nízkou istotou nižšia (pomer rizík 0,83; 95 % interval spoľahlivosti 0,71 až 0,98), v štyroch štúdiách s dlhším sledovaním sa však prínos nepotvrdil (1,11; 0,94 až 1,30). Panel zvážil aj vysoké nároky na zdroje a samostatné odporúčanie podľa mechanizmu adsorpcie nevydal. Hemoperfúziu s polymyxínom B osobitne navrhuje nepoužívať, štúdiu Tigris však ešte uvádza ako prebiehajúcu. <sup>[<a href="#zdroj-2">2</a>]</sup></p>
<p>Ústretovejší je ázijsko-tichomorský konsenzus odborníkov zo stretnutia v roku 2024. Navrhuje použiť oXiris u pacientov so sepsou alebo septickým šokom, ktorí potrebujú CRRT a majú hemodynamickú nestabilitu, hyperinflamačný stav, ťažkú laktátovú acidózu alebo poruchu koagulácie. Istotu dôkazov označuje za nízku. Dvaja autori boli zamestnancami distribútora filtra a ostatní od neho dostali honoráre. <sup>[<a href="#zdroj-21">21</a>]</sup> Odporúčania <em>Surviving Sepsis Campaign</em> považujeme pri rozhodovaní za smerodajnejšie, lebo vychádzajú zo systematických prehľadov všetkých techník a zohľadňujú aj nároky na zdroje.</p>
<h2>Ako dôveryhodný je výsledok PURE</h2>
<p>Silnými stránkami sú utajené prideľovanie do skupín, registrácia pred zaradením prvého pacienta, jednoznačný primárny ukazovateľ a úplné údaje o prežití v hodnotenom súbore. Zaslepení boli pacienti a štatistik. <sup>[<a href="#zdroj-1">1</a>]</sup> Mortalitu by nezaslepený personál ovplyvnil ťažšie ako dávku vazopresora.</p>
<p>Proti tomu stoja skutočnosti, ktoré autori otvorene uvádzajú: <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<ul>
<li>Lekári vedeli, akú membránu pacient dostáva. Antibiotiká, ošetrenie zdroja infekcie, tekutiny, kortikosteroidy ani znižovanie dávok vazopresorov sa neriadili spoločným protokolom.</li>
<li>Nezaznamenala sa skutočne podaná dávka, životnosť filtrov ani prestávky v liečbe. Kontrolná skupina sa tak mohla líšiť aj inak než membránou.</li>
<li>Randomizácia nebola stratifikovaná podľa pracoviska a 162 z 202 pacientov pochádzalo z jednej nemocnice.</li>
<li>Pôvodná registrácia opisovala štúdiu na jednom pracovisku. Včasnú aktualizáciu registra po pridaní druhého pracoviska sa nepodarilo doložiť.</li>
<li>Filtre dodal bezplatne výrobca. Podľa autorov do dizajnu, analýzy ani publikovania nezasahoval.</li>
</ul>
<p>K tomu pridávame vlastnú výhradu. Autori sami pripúšťajú, že časť dokumentácie k sekundárnym výsledkom a k pôvodným výpočtom nie je úplná. Z publikovaných počtov úmrtí sme prepočítali pomer rizík, rozdiel rizík aj bayesovský odhad a výsledky sa zhodovali. Prepočet súhrnných čísel však nenahrádza kontrolu údajov jednotlivých pacientov. Prílohy článku sme nemali k dispozícii, preto z nich nič nepreberáme.</p>
<h2>Heparín, výmena filtra a antibiotiká</h2>
<p>K predčasnému zrazeniu filtra alebo okruhu počas prvých 72 hodín došlo u 8 zo 100 pacientov s oXirisom a u 7 zo 102 v kontrolnej skupine. Nežiaducu udalosť spojenú so zariadením autori nezaznamenali. Hlásenia však nikto nezávisle neposudzoval a zriedkavé komplikácie sa systematicky nevyhľadávali. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Heparín naviazaný na povrch membrány má praktický dôsledok. Návod na použitie z roku 2019, ktorý zverejnil americký Úrad pre kontrolu potravín a liečiv (FDA) v súvislosti s núdzovým povolením pri ochorení COVID-19, uvádza ako kontraindikáciu známu alergiu na heparín a heparínom indukovanú trombocytopéniu typu II. Kontraindikácia súvisí so samotnou membránou, preto ju neodstráni ani použitie citrátu na antikoaguláciu okruhu. Osobitnú pozornosť návod žiada u pacientov užívajúcich inhibítory angiotenzín konvertujúceho enzýmu, u ktorých sa v prvých minútach môže objaviť reakcia podobná anafylaxii. Súpravu odporúča meniť každých 24 hodín a najneskôr po 72 hodinách. <sup>[<a href="#zdroj-4">4</a>]</sup> Pred použitím treba overiť aktuálny návod k súprave dodanej na Slovensko.</p>
<p>Častejšia výmena znamená viac spotrebovaných súprav a viac prerušení liečby. V PURE sa nesledovali náklady ani skutočné prestávky. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Osobitnou neznámou je odstraňovanie liekov. Adsorpčná membrána môže okrem mediátorov zachytiť aj antibiotikum, ktoré pacient v septickom šoku naliehavo potrebuje. Podľa prehľadu prác o vankomycíne sa v laboratórnych dynamických modeloch adsorbovalo 12 až 19,5 % počiatočnej dávky, niektoré iné modely však významnú adsorpciu nezistili. V retrospektívnych údajoch pripadlo na adsorpciu približne 5,4 % celkovej eliminácie pri oXirise a 15,9 % pri AN69ST. Klinický význam zostáva nejasný a autori prehľadu odporúčajú upravovať dávku podľa meraných koncentrácií. <sup>[<a href="#zdroj-22">22</a>]</sup> Pri meropeneme existuje farmakokinetický model pre liečbu s oXirisom. Potrebná dávka sa v ňom výrazne líšila podľa toho, aký násobok minimálnej inhibičnej koncentrácie mal liek prekročiť. <sup>[<a href="#zdroj-23">23</a>]</sup> Aj návod k súprave upozorňuje, že dávky liekov môže byť potrebné upraviť, a žiada sledovať ich koncentrácie v krvi. <sup>[<a href="#zdroj-4">4</a>]</sup> V PURE sa koncentrácie antibiotík ani sedatív podľa protokolu nemerali, takže prípadné poddávkovanie by zostalo nerozpoznané. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<h2>Na koho sa výsledky vzťahujú</h2>
<p>PURE okrem iných nezaradila pacientov liečených chronickou dialýzou, po transplantácii orgánu, s dekompenzovanou cirhózou, s metastatickým alebo hematologickým nádorom, s alergiou na heparín, s vnútrolebkovým krvácaním ani s nekontrolovanou poruchou koagulácie. Vylúčila aj pacientov, u ktorých sa rozhodlo o neresuscitovaní alebo o starostlivosti na konci života. <sup>[<a href="#zdroj-1">1</a>]</sup> Práve s takýmito pacientmi sa nefrológ pri konzíliách na jednotke intenzívnej starostlivosti stretáva.</p>
<p>Pre pacienta so septickým šokom liečeného udržiavacou hemodialýzou, pre príjemcu transplantovanej obličky aj pre veľmi krehkého človeka teda zo štúdie nevyplýva priamy odhad účinku. Pacientov s pokročilou chronickou chorobou obličiek bez dialýzy kritériá nevylučovali, samostatný výsledok pre nich však článok neuvádza. Rovnako chýba údaj o obnovení funkcie obličiek, o závislosti od dialýzy a o prežívaní po 28. dni. Pre nefrológa sú to podstatné medzery. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Autori v protokole plánovali aj podskupiny podľa pohlavia, veku, závažnosti stavu, dávky noradrenalínu a závažnosti syndrómu akútnej respiračnej tiesne. Odhady účinku v nich napokon nezverejnili. Nijaká hranica noradrenalínu, laktátu ani iného ukazovateľa, podľa ktorej by sa dal vybrať vhodný pacient, zo štúdie nevyplýva. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<h2>Dôsledky pre pracovisko</h2>
<p>Slovenské odborné usmernenie o liečbe nahrádzajúcej funkciu obličiek z roku 2024 považuje kontinuálnu hemofiltráciu a hemodialýzu za vhodné aj u pacientov so sepsou. Adsorpčné membrány pri sepse osobitne nespomína. <sup>[<a href="#zdroj-24">24</a>]</sup> Lekár sa preto pri rozhodovaní môže oprieť najmä o medzinárodné odporúčania a o návod k zariadeniu.</p>
<p>Z dostupných dôkazov vyvodzujeme nasledujúci postup. Je to naša interpretácia, nie znenie odporúčaní odbornej spoločnosti:</p>
<ul>
<li>O začatí CRRT rozhoduje klinická indikácia na náhradu funkcie obličiek. <sup>[<a href="#zdroj-2">2</a>, <a href="#zdroj-3">3</a>]</sup> Dostupnosť adsorpčnej membrány ju nemení.</li>
<li>oXiris nemá byť rutinnou voľbou pri každom septickom šoku s AKI. Bežná membrána je primeraným štandardom. <sup>[<a href="#zdroj-1">1</a>, <a href="#zdroj-2">2</a>]</sup></li>
<li>Ak pracovisko oXiris vo výnimočnom prípade použije, má vopred určiť dôvod, cieľ a čas, keď liečbu prehodnotí. Použitie nesmie oddialiť antibiotiká ani ošetrenie zdroja infekcie.</li>
<li>Pred pripojením treba vylúčiť alergiu na heparín a heparínom indukovanú trombocytopéniu. <sup>[<a href="#zdroj-4">4</a>, <a href="#zdroj-21">21</a>]</sup></li>
<li>Dávkovanie antibiotík treba konzultovať s klinickým farmaceutom alebo farmakológom a podľa možností merať ich koncentrácie. <sup>[<a href="#zdroj-4">4</a>, <a href="#zdroj-21">21</a>, <a href="#zdroj-22">22</a>]</sup></li>
<li>Do dokumentácie patrí podaná dávka, životnosť filtra, prestávky a neskoršie obnovenie funkcie obličiek. Bez nich sa skúsenosť pracoviska nedá vyhodnotiť.</li>
</ul>
<p>Pokles noradrenalínu po nasadení membrány u konkrétneho pacienta jej účinok nedokazuje. Rovnaký priebeh môže mať úspešná drenáž abscesu alebo účinné antibiotikum.</p>
<h2>Čo by mohlo odpoveď spresniť</h2>
<p>Čínska štúdia OASES má porovnať oXiris s filtrom ST150 u 192 pacientov s abdominálnym septickým šokom, ktorí potrebujú CRRT. Jej prednosťou je presne určený kontrolný filter. Primárnym ukazovateľom je však zmena dávky vazopresorov. Prežívanie a obnovenie funkcie obličiek patria medzi sekundárne ukazovatele. <sup>[<a href="#zdroj-25">25</a>]</sup> V registri ClinicalTrials.gov bola 1. januára 2027 stále vedená ako štúdia pred začatím náboru, záznam sa však od júla 2024 neaktualizoval. <sup>[<a href="#zdroj-26">26</a>]</sup></p>
<p>Ani OASES teda pravdepodobne nerozhodne o prežívaní. Na to by bola potrebná väčšia štúdia s jednotným kontrolným filtrom, zaznamenanou dávkou, meraním antibiotík a so sledovaním obličiek aj po prepustení z jednotky intenzívnej starostlivosti. PURE ukázala, že pacientov možno na takéto porovnanie získať. Za približne desať mesiacov sa na dvoch pracoviskách podarilo zaradiť 204 z 251 vhodných pacientov. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Pri štrnástich citovaných prácach sa opierame najmä o abstrakty. Použité výsledky sa v nich uvádzajú priamo, podrobné hodnotenie metodiky však abstrakt neumožňuje. <sup>[<a href="#zdroj-3">3</a>, <a href="#zdroj-5">5</a>, <a href="#zdroj-8">8</a>, <a href="#zdroj-10">10</a>, <a href="#zdroj-12">12</a>, <a href="#zdroj-14">14</a>, <a href="#zdroj-15">15</a>, <a href="#zdroj-16">16</a>, <a href="#zdroj-17">17</a>, <a href="#zdroj-18">18</a>, <a href="#zdroj-20">20</a>, <a href="#zdroj-22">22</a>, <a href="#zdroj-23">23</a>, <a href="#zdroj-25">25</a>]</sup></p>
<h2>Zdroje</h2>
<ol>
<li id="zdroj-1"><small><em>Ahmed Mady, Waleed Tharwat Aletreby, Khaled Sewify, Fahad Ali Faqihi, Rayan AlShayaa, Khaddash N. Issa, Saleh Almahwi, Jennifer Q. Gano, Adel Ali Alkenani, Ahmed Shaaban, Mohammad Al Odat, Abdullah Alquaydheb, Abdulrahman Alanazi, Basel Almuabbadi, Muhammad Asim Rana, Basheer Abdelrahman, Huda Mhawish, Amr El-Husseini, Marcus Ewert Broman. oXiris-Based Blood Purification Efficacy in Adults with Septic Shock and Acute Kidney Injury: The PURE Multicenter Pilot Randomized Clinical Trial. Journal of Clinical Medicine. 2026, 15(20), 8028. <a href="https://doi.org/10.3390/jcm15208028" target="_blank" rel="noopener noreferrer">DOI 10.3390/jcm15208028</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42941541/" target="_blank" rel="noopener noreferrer">PubMed 42941541</a> · <a href="https://www.mdpi.com/2077-0383/15/20/8028" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-2"><small><em>Hallie C. Prescott, Massimo Antonelli, Waleed Alhazzani, Morten Hylander Møller, Fayez Alshamsi, Luciano C. P. Azevedo, Emilie Belley-Cote, Jan De Waele, Lennie Derde, Joanna C. Dionne, Laura Evans, Hayley B. Gershengorn, Carol L. Hodgson, Kimia Honarmand, Jozef Kesecioglu, Lauralyn McIntyre, Mervyn Mer, Mark E. Nunnally, Simon J. W. Oczkowski, Bram Rochwerg, Olurotimi Olaolu Akinola, Kwame A. Akuamoah-Boateng, Laura Alberto, Derek C. Angus, Yaseen M. Arabi, Elie Azoulay, Maurizio Cecconi, Pauline F. Convocar, Gennaro De Pascale, Kent Doi, Bin Du, Moritoki Egi, Marie-Carmelle Elie-Turenne, Ricard Ferrer, Alison Fox-Robichaud, Craig French, Yonathan Freund, Michelle Ng Gong, Caleb P. Hale, Naomi E. Hammond, Madiha Hashmi, Leo Heunks, Theodore J. Iwashyna, Shevin T. Jacob, Michael Klompas, Arthur Kwizera, Murdoch Leeies, Joanna D. Lejnieks, Mitchell M. Levy, Flavia R. Machado, Marcelo O. Maia, Henry Masur, Ryan C. Maves, Steven McGloughlin, Joanne McPeake, Nicholas M. Mohr, Sheila Nainan Myatra, Marlies Ostermann, Sandra L. Peake, Mathias W. Pletz, Jason A. Roberts, Regis G. Rosa, Robert G. Sawyer, Christa A. Schorr, Steven Q. Simpson, Li Weng, W. Joost Wiersinga, Andrew Rhodes, Craig M. Coopersmith. Surviving Sepsis Campaign: international guidelines for management of sepsis and septic shock 2026. Intensive Care Medicine. 2026, 52(5), 863 až 936. <a href="https://doi.org/10.1007/s00134-026-08361-1" target="_blank" rel="noopener noreferrer">DOI 10.1007/s00134-026-08361-1</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41870560/" target="_blank" rel="noopener noreferrer">PubMed 41870560</a> · <a href="https://link.springer.com/10.1007/s00134-026-08361-1" target="_blank" rel="noopener noreferrer">Vydavateľ</a> Oprava zápisu mien autorov: <a href="https://doi.org/10.1007/s00134-026-08410-9" target="_blank" rel="noopener noreferrer">DOI 10.1007/s00134-026-08410-9</a>.</em></small></li>
<li id="zdroj-3"><small><em>Saber D. Barbar, Raphaël Clere-Jehl, Abderrahmane Bourredjem, Romain Hernu, Florent Montini, Rémi Bruyère, Christine Lebert, Julien Bohé, Julio Badie, Jean-Pierre Eraldi, Jean-Philippe Rigaud, Bruno Levy, Shidasp Siami, Guillaume Louis, Lila Bouadma, Jean-Michel Constantin, Emmanuelle Mercier, Kada Klouche, Damien du Cheyron, Gaël Piton, Djillali Annane, Samir Jaber, Thierry van der Linden, Gilles Blasco, Jean-Paul Mira, Carole Schwebel, Loïc Chimot, Philippe Guiot, Mai-Anh Nay, Ferhat Meziani, Julie Helms, Claire Roger, Benjamin Louart, Remi Trusson, Auguste Dargent, Christine Binquet, Jean-Pierre Quenot, IDEAL-ICU Trial Investigators and the CRICS TRIGGERSEP Network. Timing of Renal-Replacement Therapy in Patients with Acute Kidney Injury and Sepsis. New England Journal of Medicine. 2018, 379(15), 1431 až 1442. <a href="https://doi.org/10.1056/nejmoa1803213" target="_blank" rel="noopener noreferrer">DOI 10.1056/nejmoa1803213</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30304656/" target="_blank" rel="noopener noreferrer">PubMed 30304656</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa1803213" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-4"><small><em>Baxter Healthcare. Návod na použitie súpravy oXiris a informácie pre zdravotníckych pracovníkov, zverejnené k povoleniu na núdzové použitie. U.S. Food and Drug Administration. <a href="https://www.fda.gov/media/137266/download" target="_blank" rel="noopener noreferrer">Dokument FDA 137266</a></em></small></li>
<li id="zdroj-5"><small><em>Benjamin Malard, Corine Lambert, John A. Kellum. In vitro comparison of the adsorption of inflammatory mediators by blood purification devices. Intensive Care Medicine Experimental. 2018, 6(1), 12. <a href="https://doi.org/10.1186/s40635-018-0177-2" target="_blank" rel="noopener noreferrer">DOI 10.1186/s40635-018-0177-2</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/29728790/" target="_blank" rel="noopener noreferrer">PubMed 29728790</a> · <a href="https://icm-experimental.springeropen.com/articles/10.1186/s40635-018-0177-2" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-6"><small><em>Marcus E. Broman, Fredrik Hansson, Jean-Louis Vincent, Mikael Bodelsson. Endotoxin and cytokine reducing properties of the oXiris membrane in patients with septic shock: A randomized crossover double-blind study. PLOS ONE. 2019, 14(8), e0220444. <a href="https://doi.org/10.1371/journal.pone.0220444" target="_blank" rel="noopener noreferrer">DOI 10.1371/journal.pone.0220444</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31369593/" target="_blank" rel="noopener noreferrer">PubMed 31369593</a> · <a href="https://dx.plos.org/10.1371/journal.pone.0220444" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-7"><small><em>Pedro David Wendel-Garcia, Barbara Eberle, Eva-Maria Kleinert, Matthias Peter Hilty, Stephan Blumenthal, Katharina Spanaus, Patricia Fodor, Marco Maggiorini. Effects of enhanced adsorption haemofiltration versus haemoadsorption in severe, refractory septic shock with high levels of endotoxemia: the ENDoX bicentric, randomized, controlled trial. Annals of Intensive Care. 2023, 13(1), 127. <a href="https://doi.org/10.1186/s13613-023-01224-8" target="_blank" rel="noopener noreferrer">DOI 10.1186/s13613-023-01224-8</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38095800/" target="_blank" rel="noopener noreferrer">PubMed 38095800</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2110582025005862" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-8"><small><em>Maxime Nguyen, Marvin Alvarez, Corentin Evezard, Vivien Berthoud, Damien Leleu, Jean-Paul Pais-De-Barros, Olivier Bouchot, Osama Abou-Arab, Belaid Bouhemad, David Masson, Thomas Gautier, Pierre-Grégoire Guinot. Endotoxin removal by the OXIRIS filter for cardiogenic shock requiring veno-arterial extra-corporeal life support: the ECMORIX randomized controlled trial. Annals of Intensive Care. 2025, 15(1), 92. <a href="https://doi.org/10.1186/s13613-025-01499-z" target="_blank" rel="noopener noreferrer">DOI 10.1186/s13613-025-01499-z</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40627256/" target="_blank" rel="noopener noreferrer">PubMed 40627256</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2110582025000883" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-9"><small><em>Simon Lambden, Pierre Francois Laterre, Mitchell M. Levy, Bruno Francois. The SOFA score: development, utility and challenges of accurate assessment in clinical trials. Critical Care. 2019, 23, 374. <a href="https://doi.org/10.1186/s13054-019-2663-7" target="_blank" rel="noopener noreferrer">DOI 10.1186/s13054-019-2663-7</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31775846/" target="_blank" rel="noopener noreferrer">PubMed 31775846</a> · <a href="https://ccforum.biomedcentral.com/articles/10.1186/s13054-019-2663-7" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-10"><small><em>Xiaofang Jiang, Luobei Zhang, Jinghong You, Jing Ma, Yanting Zhang, Chang Hu, Zhiyong Peng, Chang Liu. The use of oXiris hemofilter in the initial continuous renal replacement therapy among patients with septic shock: A propensity score matched analysis. Journal of Critical Care. 2026, 95, 155666. <a href="https://doi.org/10.1016/j.jcrc.2026.155666" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.jcrc.2026.155666</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42341374/" target="_blank" rel="noopener noreferrer">PubMed 42341374</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0883944126002443" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-11"><small><em>Guizhong Wang, Yuxuan He, Qingling Guo, Ying Zhao, Jie He, Yue Chen, Weijia Chen, Yi Zhou, Zichong Peng, Ke Deng, Jianbin Guan, Wenting Xie, Ping Chang, Zhanguo Liu. Continuous renal replacement therapy with the adsorptive oXiris filter may be associated with the lower 28-day mortality in sepsis: a systematic review and meta-analysis. Critical Care. 2023, 27(1), 275. <a href="https://doi.org/10.1186/s13054-023-04555-x" target="_blank" rel="noopener noreferrer">DOI 10.1186/s13054-023-04555-x</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37424026/" target="_blank" rel="noopener noreferrer">PubMed 37424026</a> · <a href="https://ccforum.biomedcentral.com/articles/10.1186/s13054-023-04555-x" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-12"><small><em>Li Ying Siew, Zheng-Yii Lee, Nor'azim Mohd Yunos, Rafidah Atan, Matthew Edward Cove, Nuttha Lumlertgul, Nattachai Srisawat, M. Shahnaz Hasan. Outcomes of extracorporeal blood purification with oXiris® membrane in critically ill patients: A systematic review and meta-analysis. Journal of Critical Care. 2024, 83, 154844. <a href="https://doi.org/10.1016/j.jcrc.2024.154844" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.jcrc.2024.154844</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38901069/" target="_blank" rel="noopener noreferrer">PubMed 38901069</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0883944124003319" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-13"><small><em>Jia-Jin Chen, Pei-Chun Lai, Tao-Han Lee, Yen-Ta Huang. Blood Purification for Adult Patients With Severe Infection or Sepsis/Septic Shock: A Network Meta-Analysis of Randomized Controlled Trials. Critical Care Medicine. 2023, 51(12), 1777 až 1789. <a href="https://doi.org/10.1097/ccm.0000000000005991" target="_blank" rel="noopener noreferrer">DOI 10.1097/ccm.0000000000005991</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37470680/" target="_blank" rel="noopener noreferrer">PubMed 37470680</a> · <a href="https://journals.lww.com/10.1097/CCM.0000000000005991" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-14"><small><em>Payam Rahimi, Furkan Tontu, Batoul Khoundabi, Nuri Burkay Soylu, Tuğba Yücel Yenice, Yasemin Çelik, Zafer Çukurova, Sinan Aşar. Does oXiris Matter? A Comparative Outcome Study in Continuous Renal Replacement Therapy-Treated Septic Intensive Care Unit Patients. Blood Purification. 2026, 55(2), 79 až 90. <a href="https://doi.org/10.1159/000549550" target="_blank" rel="noopener noreferrer">DOI 10.1159/000549550</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41248095/" target="_blank" rel="noopener noreferrer">PubMed 41248095</a> · <a href="https://karger.com/article/doi/10.1159/000549550" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-15"><small><em>David Yepes Gómez, Sara Moreno-Bedoya, Sofía Lohle-Rueda, Juan Rodrigo Moreno-Restrepo, María Palacio-Muñoz, Nicolás Gómez-Correa, Andrea Sierra Ramirez, María Camila Salazar Agudelo, Esteban Villegas-Arbeláez. Use of oXiris® vs standard AN69ST filters in sepsis-associated acute kidney injury requiring continuous renal replacement therapy: a retrospective matched cohort study. Frontiers in Nephrology. 2026, 6, 1810007. <a href="https://doi.org/10.3389/fneph.2026.1810007" target="_blank" rel="noopener noreferrer">DOI 10.3389/fneph.2026.1810007</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42205984/" target="_blank" rel="noopener noreferrer">PubMed 42205984</a> · <a href="https://www.frontiersin.org/articles/10.3389/fneph.2026.1810007/full" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-16"><small><em>Junqi Feng, Shuyi Zhang, Tianyi Ai, Lihui Wang, Yuan Gao, Wen Li, Mingli Zhu. Effect of CRRT with oXiris filter on hemodynamic instability in surgical septic shock with AKI: A pilot randomized controlled trial. The International Journal of Artificial Organs. 2022, 45(10), 801 až 808. <a href="https://doi.org/10.1177/03913988221107947" target="_blank" rel="noopener noreferrer">DOI 10.1177/03913988221107947</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35864718/" target="_blank" rel="noopener noreferrer">PubMed 35864718</a> · <a href="https://journals.sagepub.com/doi/10.1177/03913988221107947" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-17"><small><em>R. Phillip Dellinger, Sean M. Bagshaw, Massimo Antonelli, Debra M. Foster, David J. Klein, John C. Marshall, Paul M. Palevsky, Lawrence S. Weisberg, Christa A. Schorr, Stephen Trzeciak, Paul M. Walker, EUPHRATES Trial Investigators. Effect of Targeted Polymyxin B Hemoperfusion on 28-Day Mortality in Patients With Septic Shock and Elevated Endotoxin Level: The EUPHRATES Randomized Clinical Trial. JAMA. 2018, 320(14), 1455 až 1463. <a href="https://doi.org/10.1001/jama.2018.14618" target="_blank" rel="noopener noreferrer">DOI 10.1001/jama.2018.14618</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30304428/" target="_blank" rel="noopener noreferrer">PubMed 30304428</a> · <a href="https://jama.jamanetwork.com/article.aspx?doi=10.1001/jama.2018.14618" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-18"><small><em>Javier A Neyra, Matthieu Legrand, Mark A Tidswell, Ali Al-Khafaji, Claude Galphin, Ronald Rains, Danielle Davison, Ashita Tolwani, Jen-Ting Chen, William S Bender, Laurence W Busse, Nikhil K Meena, Jeffrey DellaVolpe, George W Williams, Kianoush B Kashani, Kyle J Gunnerson, Blaithin A McMahon, Jonathan Eaton, Sobia Khan, Roopa Kohli-Seth, Sugeet Jagpal, David Klein, Esha Kamaluddin, Debra M Foster, Paul M Walker, George Tomlinson, John A Kellum. Polymyxin B haemoadsorption in endotoxic septic shock (Tigris): a multicentre, open-label, Bayesian, randomised, controlled, phase 3 trial. The Lancet Respiratory Medicine. 2026, 14(5), 443 až 452. <a href="https://doi.org/10.1016/s2213-2600(26)00047-0" target="_blank" rel="noopener noreferrer">DOI 10.1016/s2213-2600(26)00047-0</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41887242/" target="_blank" rel="noopener noreferrer">PubMed 41887242</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2213260026000470" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-19"><small><em>Nattapat Wongtirawit, Watsamon Inyu, Ukrit Prajantasen, Piyarat Phairatwet, Ranistha Ratanarat. HA-330 hemoadsorption in septic shock requiring high-dose norepinephrine: a multicenter randomized controlled trial (CLEANSE). Critical Care. 2026, 30(1), 426. <a href="https://doi.org/10.1186/s13054-026-06121-7" target="_blank" rel="noopener noreferrer">DOI 10.1186/s13054-026-06121-7</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42277846/" target="_blank" rel="noopener noreferrer">PubMed 42277846</a> · <a href="https://link.springer.com/10.1186/s13054-026-06121-7" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-20"><small><em>Elena Garbero, Sergio Livigni, Fiorenza Ferrari, Stefano Finazzi, Martin Langer, Paolo Malacarne, Manlio Cosimo Claudio Meca, Sabino Mosca, Carlo Olivieri, Marco Pozzato, Carlotta Rossi, Mario Tavola, Marina Terzitta, Bruno Viaggi, Guido Bertolini, GiViTI. High dose coupled plasma filtration and adsorption in septic shock patients. Results of the COMPACT-2: a multicentre, adaptive, randomised clinical trial. Intensive Care Medicine. 2021, 47(11), 1303 až 1311. <a href="https://doi.org/10.1007/s00134-021-06501-3" target="_blank" rel="noopener noreferrer">DOI 10.1007/s00134-021-06501-3</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34601619/" target="_blank" rel="noopener noreferrer">PubMed 34601619</a> · <a href="https://link.springer.com/10.1007/s00134-021-06501-3" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-21"><small><em>Ling Zhang, Nattachai Srisawat, Cheng-Chia Lee, Dong Hyun Lee, Kyungho Lee, Zhanguo Liu, Fariz Safhan Mohamad Nor, Ruslinda bt Mustafar, Sadudee Peerapornratana, Huy Minh Pham, Sewa Duu Wen Sewa, Gloria Kai Yan Tang, Yu-Chang Yeh, Mingli Zhu, Qiang Yao, Minmin Wang, Rinaldo Bellomo. Extracorporeal Blood Purification with the oXiris® Filter for Patients with Sepsis and Hyperinflammatory Conditions: The Asia-Pacific oXiris Expert Meeting 2024 Consensus Statements. Blood Purification. 2025, 54(11), 621 až 638. <a href="https://doi.org/10.1159/000548214" target="_blank" rel="noopener noreferrer">DOI 10.1159/000548214</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40929000/" target="_blank" rel="noopener noreferrer">PubMed 40929000</a> · <a href="https://karger.com/article/doi/10.1159/000548214" target="_blank" rel="noopener noreferrer">Vydavateľ</a> Oprava obrázka 1: <a href="https://doi.org/10.1159/000552410" target="_blank" rel="noopener noreferrer">DOI 10.1159/000552410</a>.</em></small></li>
<li id="zdroj-22"><small><em>Hongxia Zou, Xiang Li, Qing Xu, Zhifeng Zhou, Lu Jin, Fang Wang, Yingying Yang, Ling Zhang. Impact of adsorptive CRRT membranes on vancomycin pharmacokinetics in critically ill patients. Renal Failure. 2026, 48(1), 2728756. <a href="https://doi.org/10.1080/0886022x.2026.2728756" target="_blank" rel="noopener noreferrer">DOI 10.1080/0886022x.2026.2728756</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42785982/" target="_blank" rel="noopener noreferrer">PubMed 42785982</a> · <a href="https://www.tandfonline.com/doi/full/10.1080/0886022X.2026.2728756" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-23"><small><em>A Padullés Zamora, R Juvany Roig, E Leiva Badosa, J Sabater Riera, X L Pérez Fernández, P Cárdenas Campos, R Rigo Bonin, P Alía Ramos, F Tubau Quintano, E Sospedra Martinez, H Colom Codina. Optimized meropenem dosage regimens using a pharmacokinetic/pharmacodynamic population approach in patients undergoing continuous venovenous haemodiafiltration with high-adsorbent membrane. Journal of Antimicrobial Chemotherapy. 2019, 74(10), 2979 až 2983. <a href="https://doi.org/10.1093/jac/dkz299" target="_blank" rel="noopener noreferrer">DOI 10.1093/jac/dkz299</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31335959/" target="_blank" rel="noopener noreferrer">PubMed 31335959</a> · <a href="https://academic.oup.com/jac/article/74/10/2979/5537364" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-24"><small><em>Ministerstvo zdravotníctva Slovenskej republiky. Odborné usmernenie na vykonávanie liečby nahradzujúcej funkciu obličiek a mimotelovej eliminačnej liečby. S20649-2024-OZS. Vestník MZ SR. 2024, 72, čiastka 39 až 43, s. 222. <a href="https://cloud.health.gov.sk/s/mbAyeWzdrKR4oY6/download" target="_blank" rel="noopener noreferrer">Vestník MZ SR</a></em></small></li>
<li id="zdroj-25"><small><em>Jianxiao Chen, Zhongwei Zhang, Jing Gao, Yongchao Liu, Biao Zhu, Yuan Gao, Yugang Zhuang, Mingli Zhu. A multicentre, randomised controlled clinical trial evaluating the effect of the adsorptive filter oXiris on haemodynamics in abdominal septic shock patients requiring continuous renal replacement therapy (Oxiris for Abdominal SEptic Shock study). BMJ Open. 2025, 15(7), e094792. <a href="https://doi.org/10.1136/bmjopen-2024-094792" target="_blank" rel="noopener noreferrer">DOI 10.1136/bmjopen-2024-094792</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40633959/" target="_blank" rel="noopener noreferrer">PubMed 40633959</a> · <a href="https://bmjopen.bmj.com/lookup/doi/10.1136/bmjopen-2024-094792" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li id="zdroj-26"><small><em>OXiris for Abdominal SEptic Shock (OASES Study). ClinicalTrials.gov. <a href="https://clinicaltrials.gov/study/NCT06504316" target="_blank" rel="noopener noreferrer">Záznam štúdie NCT06504316</a></em></small></li>
</ol>
HTML,
];

// ── Vkladanie do databázy ──────────────────────────────────────────────────────

// Pri pokyne „bez avíz a newslettera“ nastav na true pre celú túto dávku.
// Samotné vypnutie avíz ponechá článok v týždennom prehľade.
$suppressNewsletter = false;
$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'suppress_newsletter' => $suppressNewsletter,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_oxiris-septicky-sok-aki-studia-pure_article',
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
        exit(1);
    }
    foreach ($result['verified_suppressed'] as $verifiedSlug) {
        echo "$verifiedSlug: 0 avíz v oboch frontoch, bez odkazu vo výbere aj v HTML týždenného prehľadu.\n";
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
