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
    'title'        => 'Sezónnosť peritonitídy pri peritoneálnej dialýze: malý zimný pokles, veľká neistota',
    'slug'         => 'sezonnost-peritonitidy-peritonealna-dialyza',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Metaanalýza ôsmich retrospektívnych štúdií: v lete o 14 % viac peritonitíd pri PD ako v zime, istota je však veľmi nízka. Konzistentnejšie sa sezónne menia gramnegatívne peritonitídy.',
    'content'      => <<<'HTML'
<p>Peritonitída spojená s peritoneálnou dialýzou (PD) je závažná komplikácia tejto metódy, ktorá môže viesť k odstráneniu katétra, prechodu na hemodialýzu aj k úmrtiu. Otázka, či jej výskyt kolíše podľa ročného obdobia, sa v literatúre objavuje už štvrťstoročie. Prvé práce z Hongkongu a Kórey opisovali letné vrcholy v horúcich a vlhkých mesiacoch, veľký austrálsky register naopak celkový sezónny vzor nenašiel. Systematický prehľad s viacúrovňovou metaanalýzou, ktorý v decembri 2026 publikovali Ghizzardi a spolupracovníci v časopise Journal of Nephrology, tieto práce kvantitatívne zjednotil [1].</p>
<p>Výsledok je skromný a pre prax možno užitočnejší, než keby bol dramatický. V zime bola incidencia peritonitíd v priemere o niečo nižšia ako v ostatných ročných obdobiach, rozdiel bol však malý a nepresný a autori hodnotia istotu dôkazov ako veľmi nízku. Rozdiely medzi centrami boli rádovo väčšie ako rozdiely medzi ročnými obdobiami. Konzistentnejší než celková miera sa javil sezónny výkyv peritonitíd vyvolaných gramnegatívnymi baktériami [1].</p>
<figure>
<a href="img/sezonnost-peritonitida-peritonealna-dialyza-metaanalyza.webp" rel="noopener noreferrer" target="_blank"><img src="img/sezonnost-peritonitida-peritonealna-dialyza-metaanalyza.webp" alt="Vak s roztokom na peritoneálnu dialýzu na stole pri okne, v ktorom ten istý strom ukazuje jar, leto, jeseň a zimu." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna k sezónnosti peritonitídy pri peritoneálnej dialýze. Nejde o snímku konkrétneho pacienta ani prípravku.</figcaption>
</figure>
<h2>Prečo sa sezónnosťou vôbec zaoberať</h2>
<p>Peritonitída pri PD nie je len infekčná epizóda. Odporúčania Medzinárodnej spoločnosti pre peritoneálnu dialýzu (International Society for Peritoneal Dialysis, ISPD) z roku 2022 jednotne definovali jej dôsledky vrátane odstránenia katétra, prechodu na hemodialýzu, hospitalizácie a úmrtia súvisiaceho s peritonitídou a stanovili cieľ, aby celková miera peritonitíd v programe nepresahovala 0,40 epizódy na pacientorok rizika a aby viac ako 80 % pacientov zostalo za rok bez peritonitídy [2]. Tie isté odporúčania zaviedli novú kategóriu enterickej peritonitídy a ako ovplyvniteľné rizikové faktory uvádzajú okrem iného domáce zvieratá, hypokaliémiu a užívanie blokátorov histamínových H2 receptorov [2].</p>
<p>Skutočné miery sa medzi krajinami aj centrami výrazne líšia. V medzinárodnej prospektívnej kohorte PDOPPS (Peritoneal Dialysis Outcomes and Practice Patterns Study) so 7 051 dospelými pacientmi z 209 centier v siedmich krajinách bola hrubá miera 0,28 epizódy na pacientorok. Na úrovni krajín sa pohybovala od 0,26 (95 % interval spoľahlivosti, IS, 0,24 až 0,27) v USA po 0,40 (95 % IS 0,36 až 0,46) v Thajsku a v 10 % centier presiahla 0,50 epizódy na pacientorok [3]. V Thajsku boli zároveň častejšie gramnegatívne a kultivačne negatívne peritonitídy [3]. Táto variabilita je dôležitým pozadím: ak by ročné obdobie menilo riziko o niekoľko percent, v porovnaní s rozdielmi medzi centrami by šlo o malý signál.</p>
<p>Sezónnosť by však mala praktický význam, aj keby bola malá. Ak by sa riziko predvídateľne zvyšovalo v určitých mesiacoch, centrum by mohlo pred týmto obdobím cielene zopakovať zaškolenie, skontrolovať starostlivosť o výstupové miesto katétra alebo upozorniť pacientov na hnačkové ochorenia. Ak sezónnosť neexistuje, také kampane odčerpávajú čas sestier, ktorý by bol užitočnejší inde. Práve preto je otázka, či je sezónny vzor skutočný, univerzálny alebo len lokálny, viac než akademická.</p>
<h2>Čo ukázali jednotlivé štúdie</h2>
<p>Pôvodné práce, z ktorých metaanalýza čerpala, sú retrospektívne a navzájom veľmi odlišné veľkosťou aj podnebím. Autori metaanalýzy uvádzajú osem zaradených štúdií [1]. Úplný zoznam sme bez prístupu k plnému textu nemohli overiť. Nasledujúce práce sme našli v PubMed vlastným vyhľadávaním. Všetky sú retrospektívne, skúmali sezónnosť peritonitídy pri PD a zodpovedajú opisu súboru v abstrakte. Ich prehľad preto slúži ako kontext, nie ako presný opis súboru metaanalýzy.</p>
<p>Najstaršia z nich, práca Kima a spolupracovníkov z Kórey, analyzovala 80 pacientov liečených kontinuálnou ambulantnou PD a 53 epizód peritonitídy v 1 123 pacientomesiacoch. Incidencia bola najvyššia v júli (0,180 epizódy na pacientomesiac) a najnižšia v novembri (0,013). V teplom období (mesiace s priemernou teplotou ≥ 15 °C) bola 0,074 a v chladnom 0,024 epizódy na pacientomesiac. Mesačná frekvencia korelovala s teplotou (r = 0,53) aj s relatívnou vlhkosťou (r = 0,59). V tejto malej kohorte pribúdali v horúcich a vlhkých mesiacoch najmä grampozitívne peritonitídy, gramnegatívne boli rozložené rovnomernejšie [4].</p>
<p>Szeto a spolupracovníci z Hongkongu zaznamenali v rokoch 1995 až 2001 v jednom centre 1 344 epizód v 24 059 pacientomesiacoch. Peritonitíd bolo viac v júli a auguste (pomer šancí 1,17; 95 % IS 1,03 až 1,32) a menej v decembri (pomer šancí 0,79; 95 % IS 0,61 až 0,98). Sezónne kolísanie bolo štatisticky významné pre gramnegatívne peritonitídy okrem pseudomonádových (p = 0,002) a pre peritonitídy so súčasnou infekciou výstupového miesta, ktoré vrcholili v júli. Autori odporúčali udržiavať chladné a suché domáce prostredie [5]. Pri čítaní abstraktu treba upozorniť na nesúlad: slovný záver hovorí o vrchole v horúcich a vlhkých mesiacoch, korelačné koeficienty s vlhkosťou a teplotou sú však uvedené ako záporné hodnoty (v absolútnej hodnote 0,346 a 0,264). Bez plného textu nevieme posúdiť, či ide o chybu zápisu.</p>
<p>Najväčší súbor priniesol register ANZDATA. Cho a spolupracovníci analyzovali všetkých 6 610 pacientov liečených PD v Austrálii od októbra 2003 do decembra 2008. Celková miera bola 0,59 epizódy na pacientorok. V porovnaní so zimou boli pomery incidencií (RR) pre leto 1,02 (95 % IS 0,95 až 1,09), jeseň 1,01 (0,94 až 1,08) a jar 0,99 (0,92 až 1,06). Celkovú sezónnosť register teda nepotvrdil. Sezónne sa však menili peritonitídy vyvolané koaguláza-negatívnymi stafylokokmi (vrchol na jar a v lete), korynebaktériami (vrchol v zime) a gramnegatívnymi baktériami (vrchol v lete a na jeseň). Výsledky liečby sa podľa ročného obdobia nelíšili [6]. Z tých istých údajov vznikla aj analýza podľa klimatických pásiem Köppenovej klasifikácie. Pacienti v tropickom pásme mali kratší čas do prvej peritonitídy (upravený pomer rizík, HR, 1,15; 95 % IS 1,01 až 1,31), vyššiu celkovú mieru a vyššiu pravdepodobnosť mykotickej peritonitídy (pomer šancí 2,18; 95 % IS 1,22 až 3,90), pričom antimykotickú profylaxiu dostávali menej často [7].</p>
<p>Európske práce sú menšie. V španielskej Astúrii (171 epizód, 0,498 epizódy na pacientorok) sa celková incidencia medzi ročnými obdobiami nelíšila, gramnegatívne peritonitídy však boli častejšie na jar a v lete. Dni, keď vznikla gramnegatívna peritonitída, mali vyššiu priemernú teplotu (15,46 °C) ako dni s grampozitívnou peritonitídou (13,61 °C), vlhkosť sa nelíšila [8]. Na Malte (137 pacientov, 144 peritonitíd v rokoch 2008 až 2012) autori nenašli rozdiel v celkovej miere infekcií súvisiacich s PD medzi ročnými obdobiami. Zistili jarný vrchol grampozitívnych infekcií a vyššiu mieru gramnegatívnych peritonitíd v teplom období (0,13 oproti 0,07 epizódy na pacientorok rizika) [9].</p>
<p>Z Číny pochádzajú dve práce so zreteľnejším letným signálom. Zeng a spolupracovníci analyzovali 667 epizód u 401 pacientov v rokoch 2011 až 2019. Peritonitíd spojených s hnačkou bolo viac v lete a ako hlavnú príčinu letných peritonitíd autori identifikovali konzumáciu surovej a studenej stravy. Miera gramnegatívnych peritonitíd korelovala s mesačnou priemernou teplotou (r = 0,504) aj vlhkosťou (r = 0,561), podobne ako miera peritonitíd vyvolaných enterobaktériami. Prognóza letných epizód bola horšia [10]. V provincii Chu-nan zaznamenali Hu a spolupracovníci 448 epizód v rokoch 2009 až 2017 pri celkovej incidencii 0,17 epizódy na pacientorok. V lete bola celková incidencia (0,246) aj incidencia gramnegatívnych peritonitíd (0,048 epizódy na pacientorok) najvyššia. Celková incidencia korelovala s teplotou, nie s vlhkosťou, a výsledky liečby sa medzi ročnými obdobiami nelíšili [11].</p>
<p>Japonská práca Sakuradu a spolupracovníkov je opakom veľkého registra: 126 pacientov, 42 epizód za desať rokov, incidencia 0,12 epizódy na pacientorok. Pomery incidencií oproti zime sa pohybovali od 1,56 do 2,42, s intervalmi spoľahlivosti siahajúcimi od 0,57 do 6,23. Autori uzavreli, že sezónnosť nezistili [12]. Takto široké intervaly však skôr ukazujú, že pri niekoľkých desiatkach epizód nemožno sezónnosť ani potvrdiť, ani vylúčiť.</p>
<p>Už samotné pôvodné štúdie teda ukazujú vzor, ktorý metaanalýza neskôr kvantifikovala. Celková miera peritonitíd sa medzi ročnými obdobiami mení málo alebo vôbec, zastúpenie jednotlivých pôvodcov sa však v čase mení opakovane, najčastejšie v prospech gramnegatívnych baktérií v teplých mesiacoch. Smer však nie je jednotný: v Kórei pribúdali v lete skôr grampozitívne peritonitídy [4], na Malte vrcholili na jar [9].</p>
<h2>Metodika metaanalýzy</h2>
<p>Ghizzardi a spolupracovníci prehľadali databázy PubMed, CENTRAL, Scopus, CINAHL a ScienceDirect do apríla 2026. Zaradili osem retrospektívnych štúdií s 32 pozorovaniami typu štúdia a ročné obdobie, teda štyri ročné obdobia z každej štúdie [1]. Z pôvodných publikácií znovu odvodili počty epizód a čas sledovania (pacientoroky) pre každé ročné obdobie. Čas sledovania bolo možné získať zo siedmich štúdií [1].</p>
<p>Metaanalýza odpovedala na tri otázky. Prvou bola absolútna incidencia v jednotlivých ročných obdobiach. Druhou boli pomery incidencií medzi ročnými obdobiami v rámci tej istej štúdie. Treťou bol ekologický vzťah medzi incidenciou a priemernou teplotou ročného obdobia [1]. Rozlíšenie prvých dvoch otázok je dôležité. Absolútne miery porovnávajú centrá, ktoré sa líšia populáciou, typom PD, zaškolením, mikrobiologickou diagnostikou aj definíciou epizódy. Pomer incidencií v rámci jednej štúdie porovnáva to isté centrum samo so sebou, takže tieto rozdiely do značnej miery odpadajú.</p>
<h3>Viacúrovňový model</h3>
<p>Štyri pozorovania z tej istej štúdie nie sú nezávislé, pretože zdieľajú pacientov, postupy aj laboratórium. Viacúrovňový model to zohľadňuje tak, že ročné obdobia vnára do štúdií a variabilitu rozdeľuje na dve úrovne: medzi štúdiami a medzi ročnými obdobiami v rámci štúdie [1]. Bežná metaanalýza, ktorá by s 32 pozorovaniami narábala ako s nezávislými, by presnosť odhadu umelo zväčšila.</p>
<h3>Hartungova, Knappova, Sidikova a Jonkmanova metóda</h3>
<p>Absolútne miery autori spojili modelom náhodných účinkov s upraveným Hartungovým, Knappovým, Sidikovým a Jonkmanovým (HKSJ) postupom [1]. Klasický DerSimonianov a Lairdov postup pri malom počte štúdií a značnej heterogenite systematicky podhodnocuje neistotu. V simuláciách mohol pri nominálnej 5 % hladine významnosti dosiahnuť chybu prvého druhu viac ako 30 %, kým pri HKSJ nanajvýš dvojnásobne prekročila nominálnu hodnotu. V empirickom súbore 689 cochranovských metaanalýz bolo 25,1 % výsledkov významných podľa DerSimonianovej a Lairdovej metódy po prepočte metódou HKSJ nevýznamných [13]. Autori tejto simulácie zároveň upozorňujú, že opatrnosť je potrebná aj pri HKSJ, ak je štúdií päť alebo menej a výrazne sa líšia veľkosťou [13]. Metaanalýza sezónnosti mala sedem až osem štúdií veľmi nerovnakej veľkosti, od niekoľkých desiatok epizód po celonárodný register, teda len o málo viac, než je hranica tohto upozornenia.</p>
<h3>Predikčný interval</h3>
<p>Interval spoľahlivosti súhrnného odhadu v modeli náhodných účinkov hovorí, ako presne poznáme priemer skutočných účinkov v sledovaných štúdiách. Predikčný interval hovorí niečo iné: v akom rozmedzí by sa s 95 % pravdepodobnosťou nachádzala skutočná hodnota v novom, porovnateľnom prostredí [14, 15]. Pri vysokej heterogenite môže byť priemer odhadnutý pomerne presne, a predikčný interval napriek tomu siaha od zanedbateľných po veľmi vysoké hodnoty. V analýze cochranovských metaanalýz s heterogenitou pripúšťal 95 % predikčný interval nulový alebo opačný účinok v 72,4 % štatisticky významných metaanalýz [15]. Pre lekára, ktorého zaujíma jeho vlastné centrum, je preto predikčný interval informatívnejší ako interval spoľahlivosti.</p>
<h3>Teplota z reanalýzy ERA5</h3>
<p>Pôvodné štúdie uvádzali teplotu rôzne alebo vôbec. Autori preto teplotu zjednotili pomocou reanalýzy ERA5 [1]. ERA5 je globálna reanalýza Európskeho centra pre strednodobé predpovede počasia (ECMWF), pripravovaná v rámci programu Copernicus. Spája numerický model atmosféry s historickými meraniami a poskytuje konzistentný záznam stavu atmosféry s hodinovým rozlíšením a horizontálnym rozlíšením 31 km [16]. Výhodou je, že pre všetky centrá je teplota odvodená rovnakým postupom. Ide však o odhad pre bunku siete a ročné obdobie, nie o teplotu, ktorej bol vystavený konkrétny pacient v byte, pri výmene vakov alebo pri ošetrovaní výstupového miesta.</p>
<h2>Hlavné výsledky</h2>
<p>V siedmich štúdiách s údajmi o čase sledovania bola súhrnná incidencia 0,44 epizódy na pacientorok na jar, 0,44 v lete, 0,45 na jeseň a 0,39 v zime [1]. Heterogenita bola veľmi vysoká (I² ≥ 98 %) a predikčné intervaly siahali od 0,05 do 2,9 epizódy na pacientorok [1].</p>
<div class="table-responsive" role="region" aria-label="Súhrnné odhady metaanalýzy sezónnosti peritonitídy pri peritoneálnej dialýze" tabindex="0"><table>
<caption>Súhrnné výsledky metaanalýzy podľa abstraktu [1]</caption>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">Odhad</th><th scope="col">Poznámka k interpretácii</th></tr></thead>
<tbody>
<tr><th scope="row">Incidencia na jar</th><td>0,44 epizódy na pacientorok</td><td>7 štúdií s časom sledovania</td></tr>
<tr><th scope="row">Incidencia v lete</th><td>0,44 epizódy na pacientorok</td><td>7 štúdií s časom sledovania</td></tr>
<tr><th scope="row">Incidencia na jeseň</th><td>0,45 epizódy na pacientorok</td><td>7 štúdií s časom sledovania</td></tr>
<tr><th scope="row">Incidencia v zime</th><td>0,39 epizódy na pacientorok</td><td>7 štúdií s časom sledovania</td></tr>
<tr><th scope="row">Heterogenita absolútnych mier</th><td>I² ≥ 98 %</td><td>predikčné intervaly 0,05 až 2,9</td></tr>
<tr><th scope="row">Leto oproti zime, v rámci štúdií</th><td>RR 1,14 (95 % IS 1,02 až 1,28)</td><td>globálny test rozdielu medzi ročnými obdobiami p = 0,12</td></tr>
<tr><th scope="row">Ostatné obdobia oproti zime</th><td>o 10 až 14 % vyššia incidencia</td><td>presné intervaly pre jar a jeseň abstrakt neuvádza</td></tr>
<tr><th scope="row">Teplota, na každých 5 °C</th><td>RR 1,05 (95 % IS 0,98 až 1,11)</td><td>teplota do veľkej miery kolineárna s ročným obdobím</td></tr>
<tr><th scope="row">Gramnegatívne peritonitídy</th><td>sezónne kolísanie v 6 zo 7 štúdií</td><td>naratívna syntéza, nie súhrnný odhad</td></tr>
</tbody>
</table></div>
<p>Rozdiel medzi zimou (0,39) a ostatnými ročnými obdobiami (0,44 až 0,45) je v absolútnych číslach približne 0,05 až 0,06 epizódy na pacientorok. Ide o náš prepočet zo súhrnných odhadov, ktorý nemá vlastný interval spoľahlivosti. V programe so 40 pacientmi by to počas troch zimných mesiacov znamenalo v priemere približne pol epizódy menej ako v inom ročnom období. Predikčný interval 0,05 až 2,9 je naproti tomu takmer šesťdesiatnásobný rozsah. Hovorí, že skutočná miera v novom centre môže byť kdekoľvek medzi výborným programom a programom so závažným problémom. Ročné obdobie je v tomto obraze malý činiteľ.</p>
<p>V porovnaní v rámci štúdií bola incidencia v ostatných ročných obdobiach o 10 až 14 % vyššia ako v zime. Pre leto dosiahol pomer incidencií 1,14 (95 % IS 1,02 až 1,28), globálny test rozdielu medzi všetkými štyrmi ročnými obdobiami však štatisticky významný nebol (p = 0,12) [1]. Jeden párový rozdiel, ktorý tesne prekročí hranicu významnosti, pri nevýznamnom globálnom teste a štyroch porovnávaných skupinách nemožno čítať ako potvrdený účinok.</p>
<p>Pomer incidencií na každé zvýšenie priemernej teploty ročného obdobia o 5 °C bol 1,05 (95 % IS 0,98 až 1,11) [1]. Interval zahŕňa nulový účinok a autori zároveň uvádzajú, že teplota bola do veľkej miery kolineárna s ročným obdobím [1]. V miernom pásme je leto takmer vždy teplejšie ako zima, takže model nedokáže oddeliť vplyv teploty od iných okolností, ktoré sa s ročným obdobím menia, napríklad stravovania, cestovania, dovoleniek, dostupnosti personálu, výskytu respiračných a črevných infekcií či pohybovej aktivity.</p>
<p>Šesť zo siedmich štúdií s údajmi o pôvodcoch uviedlo sezónne kolísanie gramnegatívnych peritonitíd [1]. Toto zistenie je v abstrakte opísané naratívne, bez súhrnného odhadu. Autori z neho vyvodzujú, že sezónnosť gramnegatívnych peritonitíd môže byť relevantnejšia ako sezónnosť celkovej miery [1].</p>
<h2>Ako autori hodnotia istotu dôkazov</h2>
<p>Autori uzatvárajú, že dôkazy veľmi nízkej istoty naznačujú malý a nepresný pokles incidencie peritonitíd v zime a že veľmi neistý je aj akýkoľvek vzťah k teplote prostredia [1]. Lokálny sezónny dohľad považujú za rozumný, plošné sezónne preventívne odporúčania podľa nich dôkazy nepodporujú [1]. Abstrakt neuvádza, akým systémom autori istotu hodnotili. Dôvody nízkej istoty sú však zjavné aj z dostupných údajov: všetky štúdie sú retrospektívne, heterogenita je extrémna, odhady sú nepresné a pôvodné práce sa líšia definíciami ročných období, typom PD, obdobím sledovania aj mikrobiologickými postupmi.</p>
<h2>Mechanizmy: čo je doložené a čo je hypotéza</h2>
<p>Sezónny výkyv gramnegatívnych peritonitíd má biologicky zrozumiteľné vysvetlenia. Žiadne z nich však nebolo v uvedených prácach priamo testované a treba ich čítať ako hypotézy.</p>
<p><strong>Črevná cesta.</strong> Gramnegatívne peritonitídy, najmä vyvolané enterobaktériami, často súvisia s črevom. ISPD 2022 preto vyčlenila enterickú peritonitídu ako samostatnú kategóriu [2]. V čínskej kohorte boli peritonitídy spojené s hnačkou v lete častejšie a autori za hlavnú príčinu letných peritonitíd považovali surovú a studenú stravu [10]. Hu a spolupracovníci uviedli črevnú dysfunkciu ako rizikový faktor letných peritonitíd [11]. Prirodzenou hypotézou je, že letná gastroenteritída a hnačka zvyšujú priestup baktérií cez črevnú stenu. Hnačka môže viesť aj k hypokaliémii, ktorú ISPD 2022 uvádza ako ovplyvniteľný rizikový faktor peritonitídy [2]. Či práve hypokaliémia sprostredkúva letný nárast, údaje nedokladajú.</p>
<p><strong>Koža a výstupové miesto.</strong> Potenie, vlhkosť a teplo môžu meniť kolonizáciu kože a výstupového miesta katétra. V Hongkongu malo sezónne kolísanie aj zastúpenie peritonitíd so súčasnou infekciou výstupového miesta, s vrcholom v júli [5]. Austrálsky register zistil jarný a letný vrchol koaguláza-negatívnych stafylokokov [6] a maltská práca jarný vrchol grampozitívnych infekcií [9]. Odporúčania ISPD pre infekcie súvisiace s katétrom z roku 2023 stanovujú cieľ, aby miera infekcií výstupového miesta nepresiahla 0,40 epizódy na pacientorok rizika, a upresňujú odporúčania na krytie výstupového miesta [17]. Abstrakt týchto odporúčaní sezónne prispôsobenie postupov nespomína.</p>
<p><strong>Voda, hygiena a prostredie.</strong> Pri výmenách v domácom prostredí je hygiena rúk základom prevencie kontaminácie. V regiónoch, kde je v horúcom období obmedzený prístup k bezpečnej vode, môže byť hygiena ťažšia. Prehľad Vedeckej poradnej rady ERA o klimatických zmenách a obličkách uvádza obmedzený prístup k bezpečnej vode a chladeniu, závislosť od dialýzy a prerušenie starostlivosti pri živelných pohromách medzi faktormi, ktoré zvyšujú zraniteľnosť [18]. Pre peritonitídu pri PD v európskych podmienkach však tento mechanizmus doložený nie je.</p>
<p><strong>Mykotické peritonitídy.</strong> Vyššia pravdepodobnosť mykotických peritonitíd v tropickom pásme Austrálie sa spájala s nižším použitím antimykotickej profylaxie [7]. Ukazuje to, ako ťažko sa oddeľuje vplyv podnebia od vplyvu praxe centra.</p>
<h2>Klimatické zmeny a obličky v širšom rámci</h2>
<p>Metaanalýza vyšla v čase, keď sa nefrologické spoločnosti čoraz viac venujú vplyvu klimatických zmien na choroby obličiek. Spomínaný prehľad Vedeckej poradnej rady ERA (Európska renálna asociácia) z decembra 2026 konštatuje, že najsilnejšie epidemiologické dôkazy spájajú expozíciu teplu s akútnym poškodením obličiek (AKI). Dôkazy, že opakované poškodenie teplom prispieva k vzniku alebo progresii chronickej choroby obličiek (CKD), sú podľa neho obmedzené [18]. Ako zdroj AKI uvádza aj infekcie citlivé na podnebie, napríklad dengue, leptospirózu, maláriu a závažné hnačkové ochorenia, predovšetkým v krajinách s obmedzenými zdrojmi [18].</p>
<p>Metaanalýza sezónnosti peritonitídy do tohto rámca zapadá skôr ako varovanie pred prílišnou extrapoláciou. Teplota je síce lákavý a merateľný ukazovateľ, pri peritonitíde však zatiaľ nevieme odlíšiť jej vplyv od všetkého, čo sa mení spolu s ročným obdobím. Pomer incidencií 1,05 na 5 °C s intervalom zahŕňajúcim nulu je dôvod na ďalší výskum, nie na projekcie dôsledkov otepľovania pre PD programy.</p>
<h2>Obmedzenia, ktoré treba mať na pamäti</h2>
<p>Prvé obmedzenie vyplýva z povahy údajov. Všetky zaradené štúdie sú retrospektívne a väčšina pochádza z jedného centra. Metaanalýza nepracovala s údajmi jednotlivých pacientov, ale s počtami epizód a časom sledovania, ktoré autori spätne odvodili z publikovaných tabuliek a textov [1]. Pri takomto odvodení vznikajú chyby zaokrúhľovania a pri prácach, ktoré čas sledovania podľa ročných období neuvádzajú, aj predpoklady o jeho rozdelení.</p>
<p>Druhé obmedzenie je ekologický charakter analýzy teploty. Priemerná teplota ročného obdobia z reanalýzy ERA5 je vlastnosťou miesta a času, nie expozíciou pacienta [1, 16]. Pacient liečený PD trávi veľkú časť dňa v interiéri a teplota v byte, klimatizácia a vlhkosť v kúpeľni nemusia s vonkajšou teplotou úzko súvisieť. Kolinearita teploty s ročným obdobím navyše znemožňuje oddeliť ich vplyv [1].</p>
<p>Tretím obmedzením sú malé štúdie s veľkou váhou v počte pozorovaní. Japonská práca so 42 epizódami za desať rokov [12] prispieva štyrmi pozorovaniami rovnako ako celonárodný register [6]. Váhy v modeli síce zohľadňujú presnosť, metóda HKSJ však pri malom počte nerovnako veľkých štúdií zostáva citlivá [13].</p>
<p>Štvrtým obmedzením je, že pojem ročného obdobia nie je univerzálny. Subtropické monzúnové podnebie Hongkongu, kontinentálne podnebie Kórey, stredomorské podnebie Malty, atlantické podnebie Astúrie a austrálske tropické aj mierne pásmo skrývajú pod tým istým slovom „leto“ veľmi odlišné podmienky. Súhrnný pomer incidencií pre leto preto spája javy, ktoré nemusia mať spoločnú príčinu.</p>
<p>Piatym obmedzením je naša úroveň prístupu. Plný text metaanalýzy bol v čase prípravy článku dostupný iba za platenou bránou vydavateľa a článok vychádza z abstraktu, záznamu v PubMed a z pôvodných štúdií. Podrobnosti o zaradených štúdiách, váhach, analýzach citlivosti, hodnotení rizika skreslenia a o systéme hodnotenia istoty preto neuvádzame. Samotné súhrnné odhady sme overili v abstrakte publikovanom v PubMed.</p>
<h2>Osobitné situácie</h2>
<p>Údaje sa týkajú pacientov liečených PD a nedovoľujú závery pre podskupiny. Abstrakt metaanalýzy neuvádza samostatné výsledky pre kontinuálnu ambulantnú a automatizovanú PD, pre asistovanú PD ani pre deti [1]. Pri asistovanej PD u starších a krehkých pacientov by mohli sezónne zmeny dostupnosti opatrovateľov či návštevných sestier zohrávať väčšiu úlohu ako počasie. To je však hypotéza, ktorú žiadna z uvedených prác netestovala.</p>
<p>Pre pacientov liečených hemodialýzou ani pre príjemcov transplantovanej obličky z týchto prác nemožno vyvodzovať nič. Iné sú tam infekčné vstupné brány aj mikrobiológia.</p>
<h2>Slovenské podmienky ako interpretácia</h2>
<p>Pre slovenské podmienky neexistujú publikované údaje o sezónnosti peritonitíd pri PD, ktoré by sme mohli overiť. Nasledujúce úvahy sú preto interpretáciou, nie dôkazom. Slovensko leží v miernom pásme so zreteľne odlíšenými ročnými obdobiami a horúcimi letami. Podnebím má bližšie k miernemu pásmu Kórey, Astúrie či južnej Austrálie ako k subtropickému Hongkongu alebo tropickej severnej Austrálii. Práce z mierneho pásma ukazovali skôr stabilnú celkovú mieru a premenlivé zastúpenie pôvodcov [4, 6, 8].</p>
<p>V programe s desiatkami pacientov a niekoľkými až nižšími desiatkami epizód ročne bude akýkoľvek sezónny vzor zaťažený veľkým náhodným kolísaním, podobne ako v japonskej práci [12]. Praktický zmysel má preto skôr dlhodobé sledovanie celkovej miery peritonitíd a podielu pacientov bez peritonitídy, teda cieľových ukazovateľov ISPD [2], spolu so spektrom pôvodcov. Ak centrum zbiera tieto údaje s dátumom epizódy a výsledkom kultivácie, môže po niekoľkých rokoch posúdiť, či sa u neho gramnegatívne alebo enterické peritonitídy hromadia v teplých mesiacoch. Takýto záver by mal oporu vo vlastných údajoch, nie v prenose z iného podnebia.</p>
<p>Pri jednotlivom pacientovi sa z metaanalýzy nedá odvodiť nijaké sezónne opatrenie. Hnačka, gastroenteritída a hypokaliémia sú však u pacienta liečeného PD dôležité v každom ročnom období [2]. Kultivačne negatívne peritonitídy si zaslúžia dôslednú mikrobiologickú diagnostiku bez ohľadu na sezónu. Portál sa im venoval v článkoch o <a href="article.php?slug=kultivacne-negativna-peritonitida-pd-lyza-vodou-16s-rrna">lýze výpustku vodou a sekvenovaní 16S rRNA</a> a o <a href="article.php?slug=mycobacterium-fortuitum-kultivacne-negativna-peritonitida-pd">peritonitíde vyvolanej Mycobacterium fortuitum</a>. Liečbe relapsujúcej peritonitídy sa venuje článok o <a href="article.php?slug=taurolidin-relapsujuca-peritonitida-peritonealna-dialyza">adjuvantnom taurolidíne</a>.</p>
<h2>Čo by pomohlo odpovedať presnejšie</h2>
<p>Otvorené otázky sú dosť konkrétne. Prvou je, či sa sezónnosť gramnegatívnych a enterických peritonitíd potvrdí v analýze jednotlivých pacientov z viacerých registrov s jednotnou definíciou epizódy a pôvodcu. Druhou je, či expozícia meraná bližšie k pacientovi (teplota a vlhkosť v mieste bydliska v deň výmeny, nie priemer ročného obdobia) súvisí s rizikom nezávisle od ročného obdobia. Treťou je, či cielené opatrenie pred rizikovým obdobím, napríklad opakované zaškolenie zamerané na hygienu a hnačkové ochorenia, zníži počet epizód v centrách, ktoré lokálny sezónny vzor preukázali. Na takú otázku by bola vhodná randomizovaná štúdia na úrovni centier. V PubMed ani v registri ClinicalTrials.gov sme takú štúdiu nenašli.</p>
<h2>Záver</h2>
<p>Viacúrovňová metaanalýza ôsmich retrospektívnych štúdií naznačuje, že incidencia peritonitídy pri PD je v zime o niečo nižšia ako v ostatných ročných obdobiach, napríklad v lete o 14 % (RR 1,14; 95 % IS 1,02 až 1,28). Globálny test rozdielu však nebol významný, istota dôkazov je veľmi nízka a vzťah k teplote zostáva neistý [1]. Rozdiely medzi centrami (predikčné intervaly 0,05 až 2,9 epizódy na pacientorok) sú oveľa väčšie ako rozdiely medzi ročnými obdobiami. Konzistentnejším signálom je sezónne kolísanie gramnegatívnych peritonitíd, ktoré opisuje väčšina pôvodných prác [1, 5, 6, 8, 9, 10, 11].</p>
<p>Pre prax z toho vyplýva rozumný lokálny dohľad nad mierou peritonitíd a spektrom pôvodcov v čase, plošné sezónne preventívne odporúčania však dôkazy nepodporujú [1]. Prenos zistení na slovenské klimatické pomery je interpretáciou, ktorú by mali overiť až údaje zo slovenských PD programov.</p>
<h2>Zdroje</h2>
<ol>
<li><small><em>Greta Ghizzardi, Arianna Magon, Linda Saccomani, Filippo Mangione, Pier Mario Perrone, Silvana Castaldi, Silvia Belloni, Gianluca Conte, Cristina Arrigoni, Rosario Caruso. Seasonality and peritoneal dialysis-associated peritonitis: a systematic review and multilevel meta-analysis. Journal of Nephrology. 2026, Epub 15. 12. 2026, aajag307. <a href="https://doi.org/10.1093/joneph/aajag307" target="_blank" rel="noopener noreferrer">DOI 10.1093/joneph/aajag307</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43190328/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/joneph/advance-article/doi/10.1093/joneph/aajag307/9242097" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Philip Kam-Tao Li, Kai Ming Chow, Yeoungjee Cho, Stanley Fan, Ana E Figueiredo, Tess Harris, Talerngsak Kanjanabuch, Yong-Lim Kim, Magdalena Madero, Jolanta Malyszko, Rajnish Mehrotra, Ikechi G Okpechi, Jeff Perl, Beth Piraino, Naomi Runnegar, Isaac Teitelbaum, Jennifer Ka-Wah Wong, Xueqing Yu, David W Johnson. ISPD peritonitis guideline recommendations: 2022 update on prevention and treatment. Peritoneal Dialysis International. 2022, 42(2), 110-153. <a href="https://doi.org/10.1177/08968608221080586" target="_blank" rel="noopener noreferrer">DOI 10.1177/08968608221080586</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35264029/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.sagepub.com/doi/10.1177/08968608221080586" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Jeffrey Perl, Douglas S Fuller, Brian A Bieber, Neil Boudville, Talerngsak Kanjanabuch, Yasuhiko Ito, Sharon J Nessim, Beth M Piraino, Ronald L Pisoni, Bruce M Robinson, Douglas E Schaubel, Martin J Schreiber, Isaac Teitelbaum, Graham Woodrow, Junhui Zhao, David W Johnson. Peritoneal Dialysis-Related Infection Rates and Outcomes: Results From the Peritoneal Dialysis Outcomes and Practice Patterns Study (PDOPPS). American Journal of Kidney Diseases. 2020, 76(1), 42-53. <a href="https://doi.org/10.1053/j.ajkd.2019.09.016" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2019.09.016</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31932094/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638619311059" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>M J Kim, J H Song, Y J Park, G A Kim, S W Lee. The influence of seasonal factors on the incidence of peritonitis in continuous ambulatory peritoneal dialysis in the temperate zone. Advances in Peritoneal Dialysis. 2000, 16, 243-247. <a href="https://pubmed.ncbi.nlm.nih.gov/11045303/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Cheuk-Chun Szeto, Kai-Ming Chow, Teresa Yuk-Hwa Wong, Chi-Bon Leung, Philip Kam-Tao Li. Influence of climate on the incidence of peritoneal dialysis-related peritonitis. Peritoneal Dialysis International. 2003, 23(6), 580-586. <a href="https://doi.org/10.1177/089686080302300611" target="_blank" rel="noopener noreferrer">DOI 10.1177/089686080302300611</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/14703200/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.sagepub.com/doi/10.1177/089686080302300611" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Yeoungjee Cho, Sunil V Badve, Carmel M Hawley, Stephen P McDonald, Fiona G Brown, Neil Boudville, Kathryn J Wiggins, Kym M Bannister, Philip A Clayton, David W Johnson. Seasonal variation in peritoneal dialysis-associated peritonitis: a multi-centre registry study. Nephrology Dialysis Transplantation. 2012, 27(5), 2028-2036. <a href="https://doi.org/10.1093/ndt/gfr582" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfr582</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/21980154/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/ndt/article-lookup/doi/10.1093/ndt/gfr582" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Yeoungjee Cho, Sunil V Badve, Carmel M Hawley, Stephen P McDonald, Fiona G Brown, Neil Boudville, Kathryn J Wiggins, Kym M Bannister, Philip Clayton, David W Johnson. Effects of climatic region on peritonitis risk, microbiology, treatment, and outcomes: a multicenter registry study. Peritoneal Dialysis International. 2013, 33(1), 75-85. <a href="https://doi.org/10.3747/pdi.2011.00317" target="_blank" rel="noopener noreferrer">DOI 10.3747/pdi.2011.00317</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/22942270/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.sagepub.com/doi/10.3747/pdi.2011.00317" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Miguel Núñez-Moral, J Emilio Sánchez-Álvarez, Isabel González-Díaz, Beatriz Peláez-Requejo, Aurora Quintana-Fernández, Carmen Rodríguez-Suárez. Seasonal variations and influence of the weather on the appearance of peritoneal infection. Nefrología. 2014, 34(6), 743-748. <a href="https://doi.org/10.3265/Nefrologia.pre2014.Jul.12420" target="_blank" rel="noopener noreferrer">DOI 10.3265/Nefrologia.pre2014.Jul.12420</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/25415574/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Jesmar Buttigieg, Angela Borg Cauchi, Marilyn Rogers, Emanuel Farrugia, Stephen Fava. Seasonal Variation in the Peritoneal Dialysis-Related Infections: A Single Center Experience in the Mediterranean. Therapeutic Apheresis and Dialysis. 2016, 20(5), 501-506. <a href="https://doi.org/10.1111/1744-9987.12416" target="_blank" rel="noopener noreferrer">DOI 10.1111/1744-9987.12416</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/27629524/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/1744-9987.12416" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Ying Zeng, Xiaomei Jiang, Sheng Feng, Linsen Jiang, Zhi Wang, Huaying Shen, Shan Jiang. The influence of seasonal factors on the incidence of peritoneal dialysis-associated peritonitis. Renal Failure. 2020, 42(1), 807-817. <a href="https://doi.org/10.1080/0886022X.2020.1804401" target="_blank" rel="noopener noreferrer">DOI 10.1080/0886022X.2020.1804401</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32781861/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.tandfonline.com/doi/full/10.1080/0886022X.2020.1804401" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Jing Hu, Bin Yi, Hao Zhang. Influence of climatic factors on single-center peritoneal dialysis-associated peritonitis. Zhong Nan Da Xue Xue Bao. Yi Xue Ban (Journal of Central South University. Medical Sciences). 2022, 47(5), 639-649. <a href="https://doi.org/10.11817/j.issn.1672-7347.2022.210506" target="_blank" rel="noopener noreferrer">DOI 10.11817/j.issn.1672-7347.2022.210506</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35753734/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10929920/" target="_blank" rel="noopener noreferrer">PubMed Central</a></em></small></li>
<li><small><em>Tsutomu Sakurada, Rie Fujishima, Shohei Yamada, Kaori Kohatsu, Shigeki Kojima, Kenichiro Koitabashi, Yugo Shibagaki. Seasonality of peritoneal dialysis-related peritonitis in Japan: a single-center, 10-year study. Clinical and Experimental Nephrology. 2021, 25(1), 52-57. <a href="https://doi.org/10.1007/s10157-020-01953-1" target="_blank" rel="noopener noreferrer">DOI 10.1007/s10157-020-01953-1</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32783172/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://link.springer.com/10.1007/s10157-020-01953-1" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Joanna IntHout, John P A Ioannidis, George F Borm. The Hartung-Knapp-Sidik-Jonkman method for random effects meta-analysis is straightforward and considerably outperforms the standard DerSimonian-Laird method. BMC Medical Research Methodology. 2014, 14, 25. <a href="https://doi.org/10.1186/1471-2288-14-25" target="_blank" rel="noopener noreferrer">DOI 10.1186/1471-2288-14-25</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/24548571/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://bmcmedresmethodol.biomedcentral.com/articles/10.1186/1471-2288-14-25" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Richard D Riley, Julian P T Higgins, Jonathan J Deeks. Interpretation of random effects meta-analyses. BMJ. 2011, 342, d549. <a href="https://doi.org/10.1136/bmj.d549" target="_blank" rel="noopener noreferrer">DOI 10.1136/bmj.d549</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/21310794/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.bmj.com/content/342/bmj.d549" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Joanna IntHout, John P A Ioannidis, Maroeska M Rovers, Jelle J Goeman. Plea for routinely presenting prediction intervals in meta-analysis. BMJ Open. 2016, 6(7), e010247. <a href="https://doi.org/10.1136/bmjopen-2015-010247" target="_blank" rel="noopener noreferrer">DOI 10.1136/bmjopen-2015-010247</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/27406637/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://bmjopen.bmj.com/content/6/7/e010247" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Hans Hersbach, Bill Bell, Paul Berrisford, Shoji Hirahara, András Horányi, Joaquín Muñoz-Sabater, Julien Nicolas, Carole Peubey, Raluca Radu, Dinand Schepers, Adrian Simmons, Cornel Soci, Saleh Abdalla, Xavier Abellan, Gianpaolo Balsamo, Peter Bechtold, Gionata Biavati, Jean Bidlot, Massimo Bonavita, Giovanna De Chiara, Per Dahlgren, Dick Dee, Michail Diamantakis, Rossana Dragani, Johannes Flemming, Richard Forbes, Manuel Fuentes, Alan Geer, Leo Haimberger, Sean Healy, Robin J. Hogan, Elías Hólm, Marta Janisková, Sarah Keeley, Patrick Laloyaux, Philippe Lopez, Cristina Lupu, Gabor Radnoti, Patricia de Rosnay, Iryna Rozum, Freja Vamborg, Sebastien Villaume, Jean-Noël Thépaut. The ERA5 global reanalysis. Quarterly Journal of the Royal Meteorological Society. 2020, 146(730), 1999-2049. <a href="https://doi.org/10.1002/qj.3803" target="_blank" rel="noopener noreferrer">DOI 10.1002/qj.3803</a> · <a href="https://rmets.onlinelibrary.wiley.com/doi/10.1002/qj.3803" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kai Ming Chow, Philip Kam-Tao Li, Yeoungjee Cho, Ali Abu-Alfa, Sunita Bavanandan, Edwina A Brown, Brett Cullis, Dawn Edwards, Isabelle Ethier, Helen Hurst, Yasuhiko Ito, Thyago Proença de Moraes, Johann Morelle, Naomi Runnegar, Anjali Saxena, Simon Wai-Yin So, Na Tian, David W Johnson. ISPD Catheter-related Infection Recommendations: 2023 Update. Peritoneal Dialysis International. 2023, 43(3), 201-219. <a href="https://doi.org/10.1177/08968608231172740" target="_blank" rel="noopener noreferrer">DOI 10.1177/08968608231172740</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37232412/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.sagepub.com/doi/10.1177/08968608231172740" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Samar Abd ElHafeez, Peter Boor, Jose Manuel Valdivielso, Ivo Laranjinha, Annette Bruchfeld, Gulay Demirtas, Charles J Ferro, Sandrine Florquin, Mehmet Kanbay, Juan F Navarro-González, Anna Peired, Francesco Pesce, Marianne C Verhaar, Giovambattista Capasso, ERA Scientific Advisory Board (SAB). Climate change: an emerging major driver of kidney disease? Nephrology Dialysis Transplantation. 2026, Epub 18. 12. 2026, gfag282. <a href="https://doi.org/10.1093/ndt/gfag282" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfag282</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43210080/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/ndt/advance-article/doi/10.1093/ndt/gfag282/9260701" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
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
    'log_prefix' => 'add_sezonnost-peritonitidy-peritonealna-dialyza_article',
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
