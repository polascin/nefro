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
    'title'        => 'Zamestnanosť pri dialýze. Čo možno vyčítať z rozdielov medzi metódami',
    'slug'         => 'zamestnanost-pri-dialyze',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'V dominikánskom prieskume pracovalo 46,7 % pacientov na automatizovanej peritoneálnej dialýze a 28,5 % pacientov na hemodialýze. Z tohto rozdielu nemožno určiť, komu voľba metódy pomohla udržať si prácu.',
    'content'      => <<<'HTML'
<p>V pätnástich dialyzačných strediskách v Dominikánskej republike pracovalo za odmenu 46,7 % pacientov liečených automatizovanou peritoneálnou dialýzou a 28,5 % pacientov liečených hemodialýzou. Rozdiel predstavoval 18,2 percentuálneho bodu. Koľkým ľuďom pomohla automatizovaná peritoneálna dialýza udržať si prácu, z tohto prieskumu nevieme. Autori zistili, kto pracoval v čase rozhovoru. Nesledovali, kto mal prácu už pri rozhodovaní o spôsobe liečby a čo sa s jeho zamestnaním stalo neskôr. [1]</p>
<p>Výsledok prieskumu má dve možné vysvetlenia. Človek, ktorý má nastúpiť do práce každý deň v rovnakom čase, si môže práve preto vybrať liečbu, ktorá mu ponechá voľné dopoludnie. Ak sa ho o niekoľko mesiacov opýtame, či pracuje, do odpovede sa premietne aj dôvod, pre ktorý si túto liečbu vybral. Rovnaký výsledok prieskumu by sme mohli dostať aj vtedy, keby mu až zmena liečebného režimu umožnila vrátiť sa do práce. V rozhovoroch pacienti opisujú aj to, ako pracovné povinnosti ovplyvňujú ich výber dialyzačného režimu. [1, 8, 9]</p>
<figure><img src="img/zamestnanost-pri-dialyze.png" alt="Červená sklenená oblička vedľa hodín, ceruzky a zápisníka na pracovnom stole pripomína potrebu zladiť dialýzu s pracovným časom." width="1600" height="1000"><figcaption>Ilustračná scéna. Hodiny vedľa sklenenej obličky na pracovnom stole pripomínajú, že pri plánovaní dialýzy treba rátať aj s pracovným časom pacienta.</figcaption></figure>
<h2>Pracovné ťažkosti sa začínajú pred prvou dialýzou</h2>
<p>V americkej analýze 496 989 pacientov, ktorí začali pravidelnú hemodialýzu v rokoch 2006 až 2015, pracovalo šesť mesiacov pred začatím liečby 129 622 ľudí, približne 26 %. Pri začatí hemodialýzy ich pracovalo 75 719, približne 15 %. Autori započítali plný aj čiastočný pracovný úväzok. Pokles zamestnanosti sa teda začal ešte pred prvou hemodialýzou. [2]</p>
<p>Odčítaním oboch počtov zistíme, o koľko pracujúcich v súbore ubudlo. Ak chceme vedieť, koľkí z pôvodne pracujúcich o zamestnanie prišli, musíme u tých istých ľudí porovnať stav v oboch termínoch. Medzitým totiž mohol začať pracovať aj niekto, kto pri prvom zisťovaní zamestnanie nemal. Na hodnotenie návratu do práce potrebujeme ešte inú informáciu. Treba vedieť, kto už predtým pracoval a kedy prácu prerušil. [2, 6]</p>
<p>Dánska štúdia umožňuje pozrieť sa ďalej do minulosti. Autori prepojili nefrologický register s údajmi o sociálnych dávkach. V rokoch 2005 až 2019 identifikovali 4 469 ľudí vo veku od 18 do 65 rokov, ktorí prvý raz začali dialyzačnú liečbu, a 2 294 príjemcov prvej transplantovanej obličky. Už tri roky pred začatím dialýzy aj tri roky pred transplantáciou bola zamestnanosť v oboch skupinách nižšia ako u porovnateľných osôb, ktoré autori vybrali ku každej skupine osobitne. [3]</p>
<p>Pri začatí dialýzy pracovalo podľa dánskych registrov 11 % pacientov a 61 % osôb v príslušnej porovnávacej skupine. Pri transplantácii boli tieto podiely 20 % a 67 %. Priame porovnanie jedenástich a dvadsiatich percent by bolo zavádzajúce. Ide o dva odlišné okamihy v priebehu choroby a o rozdielne skupiny pacientov. Ani po transplantácii sa zamestnanosť nevrátila na úroveň porovnávacej skupiny. Obnovenie funkcie obličky a návrat do pracovného pomeru majú rozdielne predpoklady. [3, 8]</p>
<p>Na prácu sa preto oplatí pýtať už v ambulancii pri sledovaní pacienta s pokročilou chronickou chorobou obličiek. Údaj o povolaní v anamnéze ľahko zostane rovnaký aj v čase, keď pacient už nezvláda celý pracovný deň, prestal pracovať na zmeny alebo je dlhšie práceneschopný. Pre plánovanie liečby má väčšiu výpovednú hodnotu opis posledného bežného pracovného týždňa a toho, čo sa odvtedy zmenilo. Ide o praktickú interpretáciu pozorovaní z registrov a rozhovorov s pacientmi. [2, 3, 8]</p>
<h2>Tri dialyzačné režimy a tri rozdielne skupiny pacientov</h2>
<p>Erwin I. Campos a spoluautori zaradili do prierezovej štúdie 885 pacientov vo veku od 18 do 60 rokov. Podmienkou bolo aspoň 30 dní liečby nahrádzajúcej funkciu obličiek. Na prieskume sa zúčastnilo šesť hemodialyzačných stredísk a deväť pracovísk peritoneálnej dialýzy. Zastúpené boli verejné aj súkromné zariadenia. Priemerný vek pacientov bol 45,7 roka, muži tvorili 62,3 % súboru. Prípady s neúplnými údajmi o hlavných sledovaných premenných autori vyradili. Na výskum nedostali osobitný grant a neuviedli žiadny konflikt záujmov. [1]</p>
<p>Rozhovory viedol na všetkých pracoviskách ten istý lekár v poslednom roku špecializačnej prípravy v nefrológii. Za pracujúceho považoval každého, kto v čase rozhovoru uviedol akúkoľvek platenú činnosť vrátane samostatnej zárobkovej činnosti. Takto vymedzenej práci sa venovalo 280 z 885 opýtaných, teda 31,6 %. Z odpovede sa nedá usúdiť, či príjem pacientovi postačoval alebo či pracoval v rozsahu, aký si želal. [1]</p>
<p>Pri automatizovanej peritoneálnej dialýze (APD, <em>automated peritoneal dialysis</em>) pracovalo 63 zo 135 pacientov. Pri kontinuálnej ambulantnej peritoneálnej dialýze (CAPD, <em>continuous ambulatory peritoneal dialysis</em>) to bolo 102 z 346 pacientov, teda 29,5 %. Pri hemodialýze pracovalo 115 zo 404 opýtaných. Najviac pracujúcich v absolútnom počte tak bolo v najväčšej skupine, ktorá mala súčasne najnižší podiel pracujúcich. [1]</p>
<p>V tabuľke o druhu práce sa objavuje aj počet 298. Autori tu k pracujúcim priradili ďalších 11 ľudí, ktorí uviedli neplatenú prácu v domácnosti, a sedem študujúcich. Pri hodnotení pracovného času sa vracajú k 280 ľuďom s platenou prácou. Rozlíšenie má význam aj mimo štatistiky. Človek, ktorý sa stará o domácnosť alebo študuje, môže mať rovnako pevne určené denné povinnosti ako zamestnanec. V hlavnom ukazovateli štúdie by sa prípadné zlepšenie jeho schopnosti plniť tieto povinnosti neprejavilo. [1, 9, 11]</p>
<h2>Čo sa zmení, keď obe formy peritoneálnej dialýzy spojíme</h2>
<p>Ak obe skupiny zlúčime, zistíme, že pri peritoneálnej dialýze pracovalo 165 zo 481 pacientov, teda 34,3 %. Rozdiel oproti hemodialýze pri tomto porovnaní nedosiahol štatistickú významnosť (p = 0,063). Takmer tri štvrtiny pacientov na peritoneálnej dialýze sa liečili metódou CAPD. Podiel pracujúcich v tejto početnejšej skupine sa od podielu pri hemodialýze líšil iba málo (p = 0,760). Zlúčením oboch foriem preto dostaneme výsledok oveľa bližší hodnote pri CAPD. [1]</p>
<p>Pri samostatnom porovnaní APD s hemodialýzou bol neupravený pomer šancí na platenú prácu 2,20 s 95 % intervalom spoľahlivosti od 1,47 do 3,28. V porovnaní s CAPD bol pri APD podiel pracujúcich vyšší o 17,2 percentuálneho bodu a pomer šancí dosiahol 2,09 (95 % interval spoľahlivosti od 1,39 do 3,15). Obe porovnania zostali štatisticky významné aj po Bonferroniho korekcii na viacnásobné porovnávanie. [1]</p>
<p>Pomer šancí 2,20 môže pri zbežnom čítaní vyvolať predstavu, že pri APD pracovalo viac ako dvojnásobné percento pacientov. Podiely 46,7 % a 28,5 % ukazujú, prečo by to bol omyl. Pri výpočte šance porovnávame počet pracujúcich s počtom nepracujúcich v tej istej skupine. Pri APD teda porovnávame 63 pracujúcich so 72 nepracujúcimi, pri hemodialýze 115 s 289. Pomer týchto dvoch šancí vyjadruje inú veličinu ako pomer podielov pracujúcich. [1]</p>
<p>V logistickej regresii autori poradie obrátili. Za referenčnú skupinu zvolili pacientov na APD a zohľadnili vek, pohlavie, vzdelanie a verejný alebo súkromný charakter pracoviska. Pri hemodialýze bol upravený pomer šancí oproti APD 0,487 (95 % interval spoľahlivosti od 0,312 do 0,759, p = 0,001). Nižšia šanca pri hemodialýze zodpovedá smeru rozdielu v pôvodnom porovnaní. O koľko by sa konkrétnemu pacientovi zmenila pravdepodobnosť udržania práce po prechode na APD, model nevyčísľuje. [1]</p>
<p>Pri CAPD oproti APD dosiahol upravený pomer šancí 0,738 (95 % interval spoľahlivosti od 0,458 do 1,190, p = 0,214). Po zohľadnení uvedených premenných zostáva odhad nepresný. Interval zahŕňa aj hodnotu jedna, pri ktorej sú šance rovnaké. Zároveň pripúšťa pomerne veľký rozdiel v neprospech CAPD. Na záver o rovnocennosti oboch režimov tieto údaje nestačia. [1]</p>
<h2>Rozdiely medzi súkromnými a verejnými pracoviskami</h2>
<p>Zo 135 pacientov na APD sa 47 liečilo v súkromnom zariadení. Zo 346 pacientov na CAPD sa v takomto zariadení liečil jediný človek. Pri hemodialýze ich bolo 60 zo 404. V celom súbore sa liečba v súkromnom stredisku spájala s vyššou šancou na platenú prácu aj po úprave o ďalšie premenné. Pomer šancí oproti verejným pracoviskám bol 1,73 (95 % interval spoľahlivosti od 1,07 do 2,79). [1]</p>
<p>Zaradenie typu strediska do regresného modelu nevyrieši nedostatok porovnateľných pacientov. Ak by nás zaujímalo, ako sa líši zamestnanosť medzi APD a CAPD výlučne v súkromných zariadeniach, na jednej strane porovnania by zostal jediný pacient. O rozdiele medzi oboma metódami v tomto prostredí teda vieme veľmi málo. Pri prenose výsledkov do iného systému zdravotnej starostlivosti je to podstatnejší údaj ako samotná hodnota p. [1]</p>
<p>Líšilo sa aj vzdelanie. Vysokoškolské vzdelanie uviedlo 35 zo 135 pacientov na APD a 36 z 346 na CAPD. Takmer rovnaké počty pripadajú na skupiny veľmi rozdielnej veľkosti. Vzdelanie sa v analýze zohľadnilo, no predchádzajúce povolanie autori nezisťovali. Podľa dosiahnutého vzdelania nedokážeme určiť, či človek môže presunúť začiatok pracovného času, pracovať z domu alebo počas zmeny odísť na výmenu dialyzačného roztoku. [1, 8]</p>
<p>Chýbali aj údaje o pridružených ochoreniach, funkčnom stave, invalidite, únave, depresii a presnom trvaní liečby. Práve sebestačnosť môže ovplyvniť výber domácej liečby i schopnosť vykonávať povolanie. Pri krehkom pacientovi, ktorý potrebuje pomoc inej osoby, sa k jeho časovým možnostiam pridáva dostupnosť tejto pomoci. Veľkosť ani smer prípadného prínosu APD pre zamestnanosť takejto skupiny sa zo štúdie nedajú určiť. [1, 8, 10]</p>
<h2>Cievny prístup a okolnosti začatia hemodialýzy</h2>
<p>Zo 404 pacientov liečených hemodialýzou malo 250 artériovenóznu fistulu, 66 tunelizovaný a 88 netunelizovaný katéter. Medzi pacientmi s fistulou pracovalo 32,8 %, s tunelizovaným katétrom 27,3 % a s netunelizovaným katétrom 17,0 %. V samostatnej analýze hemodialyzovaných pacientov zohľadnili autori vek, pohlavie, vzdelanie a typ strediska. Pri netunelizovanom katétri bol pomer šancí na platenú prácu oproti fistule 0,498 (95 % interval spoľahlivosti od 0,255 do 0,928). Pri tunelizovanom katétri dosiahol 0,864 (od 0,449 do 1,620). [1]</p>
<p>Autori upozorňujú na možné vysvetlenie prvého rozdielu. Pacient s netunelizovaným katétrom mohol začať hemodialýzu len nedávno alebo neplánovane. V čase rozhovoru sa ešte nemusel zotaviť zo zhoršenia zdravotného stavu, ktoré začatiu liečby predchádzalo. Bez dátumu prerušenia práce a podrobností o začatí dialýzy sa tento priebeh nedá odlíšiť od prípadného vplyvu samotného prístupu. Z uvedeného pomeru šancí preto nemožno predpovedať návrat do práce po vytvorení fistuly. [1, 2]</p>
<h2>Zamestnanosť v systematických prehľadoch a zmeny poistenia v americkej kohorte</h2>
<p>V systematickom prehľade, ktorý pripravili Lilli Kirkeskov a spoluautori, zahŕňala dialyzačná časť 33 štúdií so 162 059 účastníkmi. Vážený priemer podielu pracujúcich bol 26,3 %, jednotlivé štúdie však uvádzali hodnoty od 10,5 % do 59,7 %. K charakteristikám spojeným so zamestnanosťou patrili peritoneálna dialýza aj vyššie vzdelanie. Prehľad zahŕňal prierezové aj kohortové štúdie. Priemer z takto rozdielnych súborov by bol málo použiteľným meradlom úspešnosti konkrétneho dialyzačného strediska. [4]</p>
<p>Prehľad Cochrane sa zameral na ľudí, ktorí dialýzu začínali. K otázke zamestnanosti po jednom roku poskytli údaje len dve štúdie s 593 účastníkmi. Pri peritoneálnej dialýze oproti hemodialýze bol pomer pravdepodobností, že pacient bude po roku pracovať, 0,83 (95 % interval spoľahlivosti od 0,20 do 3,43). Výsledky oboch štúdií sa výrazne líšili (miera heterogenity I² = 97 %). Autori hodnotili istotu dôkazov ako veľmi nízku. [5]</p>
<p>Bodový odhad je síce nižší ako jedna, ale interval pripúšťa výrazne nižšiu aj výrazne vyššiu zamestnanosť pri peritoneálnej dialýze. Navyše ide o súhrnné porovnanie peritoneálnej dialýzy s hemodialýzou. V dominikánskom prieskume vynikol rozdiel až pri samostatnom hodnotení APD. Ani presnejší odhad pre všetky formy peritoneálnej dialýzy spolu by nemusel vystihnúť, ako sa konkrétny režim dá zladiť s konkrétnou prácou. [1, 5]</p>
<p>Richard A. Hirth a spoluautori využili v americkej kohorte iný spôsob dlhodobého sledovania. U pacientov, ktorí začali dialýzu v rokoch 2013 až 2018, určili spôsob liečby v treťom mesiaci a ďalej sledovali zmeny zdravotného poistenia poskytovaného prostredníctvom zamestnávateľa až do tridsiateho mesiaca. Osobitne skúmali stratu poistenia a jeho získanie. Každá z týchto udalostí prichádzala do úvahy u inej skupiny ľudí. [6]</p>
<p>Stratu poistenia sledovali u 18 408 pacientov, ktorí pri začatí dialýzy pracovali na plný úväzok a poistenie mali aj po troch mesiacoch. V porovnaní s peritoneálnou dialýzou bol u pacientov bez fistuly liečených hemodialýzou v stredisku pomer okamžitých rizík straty poistenia 1,26 (95 % interval spoľahlivosti od 1,18 do 1,36). Pri hemodialýze s fistulou bol 1,14 (od 1,05 do 1,24). [6]</p>
<p>Získanie poistenia hodnotili u 104 952 ľudí, ktorí pri začatí dialýzy nepracovali a po troch mesiacoch takéto poistenie nemali. V rovnakom poradí dosiahli pomery okamžitých rizík získania poistenia 0,55 (95 % interval spoľahlivosti od 0,49 do 0,61) a 0,59 (od 0,52 do 0,67). V oboch analýzach teda výsledok vyznieval priaznivejšie pre peritoneálnu dialýzu. Zmena poistenia však môže súvisieť aj so zamestnaním iného člena domácnosti. V slovenskej ambulancii by sme sa na návrat do práce museli opýtať priamo pacienta. [6]</p>
<h2>Koľko z pracovného dňa zaberie liečba</h2>
<p>Pri APD možno výmeny dialyzačného roztoku naplánovať na noc. Pre človeka s pevnou dennou pracovnou zmenou môže byť táto možnosť rozhodujúca. Pri CAPD môže byť rovnako dôležité, či má na pracovisku vhodné miesto a čas na výmenu. V dominikánskom súbore uviedlo pružný pracovný čas 73 zo 102 pracujúcich na CAPD, 26 zo 63 na APD a 53 zo 115 na hemodialýze. Tieto údaje opisujú výlučne ľudí, ktorí v čase prieskumu mali platenú prácu. [1, 8]</p>
<p>Vysoký podiel pružného pracovného času pri CAPD pripúšťa aj obrátený výklad. Možno si pri tomto režime udržali prácu predovšetkým ľudia, ktorí si mohli sami rozvrhnúť deň. O pracovnom čase tých, čo zamestnanie stratili, tabuľka nič nehovorí. Ak by sme chceli overiť význam pružného pracovného času, potrebovali by sme poznať možnosti úpravy pracovnej zmeny ešte pred rozhodnutím o dialýze. [1, 8]</p>
<p>Aj pri hemodialýze sa možnosti líšia podľa pracoviska. V americkom prieskume z roku 2004 bola v strediskách, ktoré ponúkali dialyzačnú zmenu so začiatkom o 17.00 alebo neskôr, vyššia zamestnanosť pacientov vo veku od 18 do 54 rokov. Upravený pomer šancí bol 1,54 (95 % interval spoľahlivosti od 1,42 do 1,68). V novšej americkej analýze súvisela dostupnosť dialýzy po 17.00 s udržaním zamestnania v polroku pred začatím hemodialýzy. [2, 7]</p>
<p>V staršom prieskume boli jednotkou pozorovania strediská. Nevieme, koľkí z pracujúcich skutočne využívali večerný termín. Stredisko mohlo otvoriť neskorú zmenu práve preto, že sa v ňom liečilo veľa pracujúcich. Pre pacienta, ktorý sa rozhoduje dnes, má preto väčší význam overiť si dostupnosť konkrétneho termínu vrátane dopravy domov, ako poznať priemerný rozdiel medzi pracoviskami. [7, 10]</p>
<h2>Rozhovor o práci v nefrologickej ambulancii</h2>
<p>V rozhovoroch s 27 pacientmi zo štyroch holandských ambulancií sa medzi prekážkami objavovali čakanie na ošetrenie, fyzická náročnosť práce aj pracovná zmluva na určitý čas. Šesť účastníkov malo chronickú chorobu obličiek v štádiu G3b alebo G4, ôsmi sa liečili dialýzou a trinásti mali funkčný transplantát. Pacienti opisovali aj možnosti úpravy pracovných úloh, skrátenia pracovného času a práce na diaľku. Ide o skúsenosti malej skupiny v konkrétnych sociálnych podmienkach. [8]</p>
<p>Širší pohľad ponúka syntéza 37 kvalitatívnych štúdií s 1 374 účastníkmi zo 17 krajín alebo regiónov. Pacienti opisovali náročný rozvrh liečby, nedostatok energie a kognitívne ťažkosti. Niektorí váhali, či zamestnávateľovi povedať, že sa liečia dialýzou, alebo mu to vôbec nepovedali. Z takýchto výpovedí sa nedá vypočítať, ako často sa jednotlivé ťažkosti vyskytujú. Pomáhajú však vysvetliť, prečo ani voľné hodiny medzi výkonmi nemusia byť využiteľným pracovným časom. [9]</p>
<p>Účastníci konferencie iniciatívy <em>Kidney Disease: Improving Global Outcomes</em> (KDIGO) o začatí dialýzy zdôraznili pri voľbe metódy ciele pacienta, miestne možnosti, kvalitu a bezpečnosť liečby. Ide o konferenčný konsenzus. Neurčuje, ktorá metóda má dostať prednosť u pracujúceho človeka. Nasledujúci postup je možným uplatnením týchto zásad pri rozhovore v ambulancii. [10]</p>
<p>Najprv má zmysel zistiť, čo chce pacient zachovať. Pre jedného je to celý úväzok, pre iného možnosť vrátiť sa po práceneschopnosti aspoň na časť dňa. Ak už prestal pracovať, užitočný je dátum poslednej odpracovanej zmeny a dôvod, pre ktorý ďalšiu nezvládol. Ak sa termín dialýzy prekrýva s pracovnou zmenou, riešenie budeme hľadať inde ako pri únave, ktorá pretrváva aj v deň bez dialýzy. [8, 9]</p>
<p>Potom možno s pacientom prejsť jeho pracovný deň od odchodu z domu po návrat. Pri hemodialýze doň treba započítať aj cestu, čakanie a čas, ktorý pacient po výkone potrebuje na zotavenie. Pri domácej liečbe treba preveriť, kedy sa môžu uskutočniť výmeny, či je potrebná pomoc ďalšej osoby a či sa dá rovnaký režim dodržať aj pri striedaní pracovných zmien. Ak sa ukáže prekážka, ktorú možno odstrániť zmenou termínu, dá sa o nej rokovať so strediskom ešte pred definitívnou voľbou metódy. [1, 8, 9, 10]</p>
<p>Po začatí liečby sa oplatí vrátiť k pôvodnej dohode. Ak pacient naďalej pracuje, no musel sa vzdať väčšiny pracovných hodín, v prieskume by stále patril medzi zamestnaných. Ak sa po dlhšej prestávke vrátil na rovnaký skrátený úväzok, môže ísť o podstatné zlepšenie. Až porovnanie s východiskovým stavom a s tým, čo chcel pacient dosiahnuť, dáva obom odpovediam klinický význam. [1, 8, 9]</p>
<h2>Čo môže objasniť ďalší výskum</h2>
<p>Registrovaná štúdia NCT07922772 má porovnať úvodný režim peritoneálnej dialýzy počas piatich alebo šiestich dní v týždni s každodennou liečbou. Podľa registra sa do 23. decembra 2026 nábor účastníkov ešte nezačal. Primárne sa má počas 24 mesiacov hodnotiť celkový počet udalostí zahŕňajúcich úmrtie, dlhodobý prechod na hemodialýzu, peritonitídu súvisiacu s peritoneálnou dialýzou a hospitalizáciu trvajúcu aspoň 24 hodín. Práca je súčasťou širšieho sekundárneho hodnotenia účasti na bežných životných činnostiach. [11]</p>
<p>Aj keby voľný deň bez dialýzy uľahčil pacientom každodenné fungovanie, zostane otvorená otázka, či si viac ľudí udrží platenú prácu pri APD ako pri hemodialýze. Na jej zodpovedanie treba začať sledovať pracujúcich ešte pred voľbou metódy a zaznamenať aj to, ktoré režimy boli pre každého z nich skutočne dostupné. Pri plánovaní liečby môže stredisko už dnes pacientovi povedať, ktoré termíny mu vie ponúknuť. Až potom má zmysel porovnávať ich s jeho pracovným rozvrhom. [1, 5, 7, 10, 11]</p>
<h2>Literatúra</h2>
<p><small><em>1. Erwin I. Campos, B. Patricia Mosqueda, Josefina Méndez, Gina Toribio Castillo, Sergio Hernández-Ordóñez, Yamile Anaya-Jiménez, Elianny S. Polanco, Zulma Lara, Marcia Abreu, Juancarlos Durán P., Miguel Angel Cuevas-Budhart, J. Emilio Sánchez-Álvarez, Alfonso Ramos-Sánchez. Employment among patients on peritoneal dialysis and hemodialysis: A multicenter cross-sectional study in the Dominican Republic. Nefrología (English Edition). 21. 12. 2026, online, 501685. <a href="https://doi.org/10.1016/j.nefroe.2026.501685" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.nefroe.2026.501685</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43223807/" target="_blank" rel="noopener noreferrer">PMID 43223807</a> · <a href="https://www.revistanefrologia.com/en-employment-among-patients-on-peritoneal-articulo-S2013251426002580" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</em></small></p>
<p><small><em>2. Yuxin Nie, Beth Witten, Dori Schatell, Shervin Assari, Xiaoqiang Ding, Rajiv Saran, Jennifer L Bragg-Gresham. Changes in employment status prior to initiation of maintenance hemodialysis in the USA from 2006 to 2015. Clin Kidney J. 2020, 13(3), 434 až 441. <a href="https://doi.org/10.1093/ckj/sfz077" target="_blank" rel="noopener noreferrer">DOI 10.1093/ckj/sfz077</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32699624/" target="_blank" rel="noopener noreferrer">PMID 32699624</a> · <a href="https://academic.oup.com/ckj/advance-article/doi/10.1093/ckj/sfz077/5516481" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</em></small></p>
<p><small><em>3. Rasmus Kirkeskov Carlsen, Lilli Kirkeskov, Margit S. Riis, Rikke K. Jacobsen, Frederikke Hørdam Gronemann, Merete Osler, Janne Petersen, Niels Henrik Buus. Employment before and after initiation of dialysis or kidney transplantation - a Danish nationwide registry-based cohort study. BMC Nephrol. 2025, 26(1), 48. <a href="https://doi.org/10.1186/s12882-025-03969-9" target="_blank" rel="noopener noreferrer">DOI 10.1186/s12882-025-03969-9</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39885398/" target="_blank" rel="noopener noreferrer">PMID 39885398</a> · <a href="https://bmcnephrol.biomedcentral.com/articles/10.1186/s12882-025-03969-9" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</em></small></p>
<p><small><em>4. Lilli Kirkeskov, Rasmus K. Carlsen, Thomas Lund, Niels Henrik Buus. Employment of patients with kidney failure treated with dialysis or kidney transplantation - a systematic review and meta-analysis. BMC Nephrol. 2021, 22(1), 348. <a href="https://doi.org/10.1186/s12882-021-02552-2" target="_blank" rel="noopener noreferrer">DOI 10.1186/s12882-021-02552-2</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34686138/" target="_blank" rel="noopener noreferrer">PMID 34686138</a> · <a href="https://bmcnephrol.biomedcentral.com/articles/10.1186/s12882-021-02552-2" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</em></small></p>
<p><small><em>5. Isabelle Ethier, Ashik Hayat, Juan Pei, Carmel M Hawley, Ross S Francis, Germaine Wong, Jonathan C Craig, Andrea K Viecelli, Htay Htay, Samantha Ng, Saskia Leibowitz, David W Johnson, Yeoungjee Cho. Peritoneal dialysis versus haemodialysis for people commencing dialysis. Cochrane Database Syst Rev. 2024, číslo 6, CD013800. <a href="https://doi.org/10.1002/14651858.cd013800.pub2" target="_blank" rel="noopener noreferrer">DOI 10.1002/14651858.cd013800.pub2</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38899545/" target="_blank" rel="noopener noreferrer">PMID 38899545</a> · <a href="https://www.cochrane.org/evidence/CD013800_peritoneal-dialysis-versus-haemodialysis-people-starting-long-term-dialysis" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</em></small></p>
<p><small><em>6. Richard A. Hirth, Paula A. Guro, Ali Imtiaz, Mary K. Oerline, John M. Hollingsworth, Vahakn B. Shahinian. Changes in Employment Status After Initiation of Peritoneal and In-Center Hemodialysis. Am J Kidney Dis. 2026, 87(5), 621 až 633.e1. <a href="https://doi.org/10.1053/j.ajkd.2025.11.007" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2025.11.007</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41548738/" target="_blank" rel="noopener noreferrer">PMID 41548738</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638626000041" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</em></small></p>
<p><small><em>7. Nancy Kutner, Tess Bowles, Rebecca Zhang, Yijian Huang, Stephen Pastan. Dialysis facility characteristics and variation in employment rates: a national study. Clin J Am Soc Nephrol. 2008, 3(1), 111 až 116. <a href="https://doi.org/10.2215/cjn.02990707" target="_blank" rel="noopener noreferrer">DOI 10.2215/cjn.02990707</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/18178781/" target="_blank" rel="noopener noreferrer">PMID 18178781</a> · <a href="https://www.ovid.com/01277230-200801000-00020" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</em></small></p>
<p><small><em>8. Sijrike F. van der Mei, Manna A. Alma, Angelique E. de Rijk, Sandra Brouwer, Ron T. Gansevoort, Casper F.M. Franssen, Stephan J.L. Bakker, Marc H. Hemmelder, Ralf Westerhuis, Marjolijn van Buren, Annemieke Visser. Barriers to and Facilitators of Sustained Employment: A Qualitative Study of Experiences in Dutch Patients With CKD. Am J Kidney Dis. 2021, 78(6), 780 až 792. <a href="https://doi.org/10.1053/j.ajkd.2021.04.008" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2021.04.008</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34118302/" target="_blank" rel="noopener noreferrer">PMID 34118302</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638621006387" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</em></small></p>
<p><small><em>9. Ao Zhang, Adam Martin, Karine Manera, Chandana Guha, Martin Howell, Patrizia Natale, Nicole Scholes-Robertson, Dharshana Sabanayagam, Adeera Levin, Wolfgang Winkelmayer, Kevin F. Erickson, Germaine Wong, Allison Jaure, Anita van Zwieten. Paid Employment and Ability to Work Among People Receiving Dialysis: A Systematic Review of Qualitative Studies. Am J Kidney Dis. 2026, 87(6), 761 až 774.e1. <a href="https://doi.org/10.1053/j.ajkd.2026.01.008" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2026.01.008</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41866019/" target="_blank" rel="noopener noreferrer">PMID 41866019</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638626007560" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</em></small></p>
<p><small><em>10. Christopher T. Chan, Peter J. Blankestijn, Laura M. Dember, Maurizio Gallieni, David C.H. Harris, Charmaine E. Lok, Rajnish Mehrotra, Paul E. Stevens, Angela Yee-Moon Wang, Michael Cheung, David C. Wheeler, Wolfgang C. Winkelmayer, Carol A. Pollock, Conference Participants. Dialysis initiation, modality choice, access, and prescription: conclusions from a Kidney Disease: Improving Global Outcomes (KDIGO) Controversies Conference. Kidney Int. 2019, 96(1), 37 až 47. <a href="https://doi.org/10.1016/j.kint.2019.01.017" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2019.01.017</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30987837/" target="_blank" rel="noopener noreferrer">PMID 30987837</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253819301383" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</em></small></p>
<p><small><em>11. ClinicalTrials.gov. Days-Off Versus Daily Initial Peritoneal Dialysis Prescription. <a href="https://clinicaltrials.gov/study/NCT07922772" target="_blank" rel="noopener noreferrer">NCT07922772</a>. Záznam overený 23. 12. 2026.</em></small></p>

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
    'log_prefix' => 'add_zamestnanost-pri-dialyze_article',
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
