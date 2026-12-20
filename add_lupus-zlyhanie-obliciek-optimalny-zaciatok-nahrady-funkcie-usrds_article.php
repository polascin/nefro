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
    'title'        => 'Začiatok náhrady funkcie obličiek pri lupuse v USA: optimálne len u tretiny pacientov (kongresový abstrakt)',
    'slug'         => 'lupus-zlyhanie-obliciek-optimalny-zaciatok-nahrady-funkcie-usrds',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Kongresový abstrakt z registra USRDS: z 9 251 dospelých so zlyhaním obličiek pri SLE začalo náhradu funkcie obličiek optimálne len 32,3 %. Rozdiely v mortalite podľa spôsobu začatia sú nekorigované.',
    'content'      => <<<'HTML'
<p><strong>Ide o kongresový abstrakt, nie o recenzovaný článok.</strong> V údajoch amerického registra United States Renal Data System (USRDS) začalo náhradu funkcie obličiek v rokoch 2013 až 2021 spolu 9 251 dospelých so zlyhaním obličiek pripísaným systémovému lupus erythematosus (SLE). Len 32,3 % z nich začalo spôsobom, ktorý autori označili za optimálny: transplantáciou obličky, peritoneálnou dialýzou, domácou hemodialýzou alebo strediskovou hemodialýzou cez funkčnú arteriovenóznu fistulu či štep. Ostatní začali strediskovou hemodialýzou cez katéter. [1]</p>
<p>V podskupine 6 137 pacientov sledovaných päť rokov bola kumulatívna mortalita najvyššia po začatí hemodialýzy len cez katéter (32,9 %) a najnižšia po začatí transplantáciou (2,7 %). Ide však o nekorigované porovnania skupín, ktoré sa od začiatku líšili vekom, zdravotným stavom aj prístupom k starostlivosti. Rozdiel teda neukazuje, o koľko by sa zmenila prognóza, keby rovnaký pacient začal inak. [1]</p>
<p>Abstrakt odzrkadľuje známy problém: pacienti s lupusovou nefritídou bývajú mladí, často dlhodobo sledovaní reumatológom, a predsa sa k dialýze dostávajú bez pripraveného prístupu a bez plánu transplantácie. Prácu predstavili na kongrese ACR Convergence 2026 a 16. decembra 2026 o nej informoval spravodajský portál ReachMD. Článok vychádza z textu abstraktu, tabuľky a grafy abstraktu sme nemali k dispozícii. [1, 2]</p>
<figure>
<a href="img/lupus-zlyhanie-obliciek-optimalny-zaciatok-nahrady-funkcie-usrds.webp" rel="noopener noreferrer" target="_blank"><img src="img/lupus-zlyhanie-obliciek-optimalny-zaciatok-nahrady-funkcie-usrds.webp" alt="Ilustračná scéna: predlaktie s arteriovenóznou fistulou a v pozadí tri cesty k transplantácii, peritoneálnej dialýze a hemodialýze." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná poloschematická scéna k voľbe spôsobu začatia náhrady funkcie obličiek. Nejde o snímku konkrétneho pacienta.</figcaption>
</figure>
<h2>Prečo na spôsobe začatia záleží práve pri lupuse</h2>
<p>Systematický prehľad 187 prác s 18 309 pacientmi ukázal, že päťročné riziko zlyhania obličiek v rozvinutých krajinách kleslo zo 16 % v 70. rokoch na 11 % v polovici 90. rokov a potom sa ďalej nezlepšovalo. Pri triede IV dosahovalo 15-ročné riziko v 2000. rokoch 44 %. [3] V USRDS bolo v rokoch 1995 až 2010 evidovaných 16 649 pacientov so zlyhaním obličiek pri lupusovej nefritíde. Počas mediánu sledovania 4,4 roka 42,6 % z nich zomrelo, 45,3 % bolo zaradených na čakaciu listinu a transplantáciu podstúpilo 28,7 %. Afroamerickí pacienti mali po úprave na ďalšie faktory menšiu pravdepodobnosť transplantácie (pomer rizík, HR, 0,54; 95 % interval spoľahlivosti, IS, 0,51 až 0,58) a vyššie riziko úmrtia (HR 1,23; 95 % IS 1,17 až 1,30). [4]</p>
<p>Prognóza sa v USA v priebehu rokov zlepšovala. Medzi kohortami 1995 až 1999 a 2010 až 2014 klesla mortalita pacientov so zlyhaním obličiek pri lupusovej nefritíde z 11,1 na 6,7 úmrtia na 100 pacientorokov. Úmrtia na kardiovaskulárne choroby klesli o 44 % a na infekcie o 63 %. [5] Práve tieto dve príčiny úmrtí súvisia so spôsobom náhrady funkcie obličiek, ako ukazujú práce o cievnom prístupe a o transplantácii uvedené nižšie.</p>
<h3>Pojem optimálneho začatia</h3>
<p>Pojem „optimálny začiatok“ dialýzy sa v literatúre používa najmenej od kanadskej štúdie STARRT. V desiatich centrách v roku 2006 začalo optimálne, teda ambulantne a s arteriovenóznou fistulou, štepom alebo katétrom na peritoneálnu dialýzu, 39,5 % z 339 pacientov. Medzi pacientmi na hemodialýze to bolo len 19,8 %. Optimálny začiatok súvisel s nižším výskytom kombinovaného ukazovateľa úmrtia, transfúzie alebo následnej hospitalizácie (HR 0,47; 95 % IS 0,32 až 0,68). Suboptimálny začiatok bol častý aj u pacientov, ktorých nefrológ sledoval dlhšie ako rok. [6] Včasné odoslanie k nefrológovi teda samo osebe nestačí, rozhoduje to, čo sa v tomto čase pripraví.</p>
<p>Systematický prehľad 62 kohortových štúdií s 586 337 účastníkmi ukázal, že pacienti dialyzovaní cez katéter mali v porovnaní s pacientmi s fistulou vyššie riziko úmrtia (relatívne riziko 1,53; 95 % IS 1,41 až 1,67), smrteľných infekcií (2,12; 1,79 až 2,52) a kardiovaskulárnych príhod (1,38; 1,24 až 1,54). Riziko skreslenia výberom bolo vysoké. [7] Ide o observačné dáta: časť nadmerného rizika nesie samotný katéter, časť vyplýva z toho, kto katéter dostane.</p>
<p>Novšia americká analýza 49 057 pacientov z juhovýchodu USA, ktorí začali dialýzu v rokoch 2015 až 2019, rozdelila začiatok do štyroch kategórií podľa predchádzajúcej nefrologickej starostlivosti, typu dialýzy a cievneho prístupu. Pacienti s neoptimálnym začiatkom mali v porovnaní s pacientmi s najlepšie pripraveným začiatkom o 57 % nižšiu pravdepodobnosť odoslania do transplantačného centra do 12 mesiacov (korigovaný HR 0,43; 95 % IS 0,41 až 0,44) a po odoslaní menšiu pravdepodobnosť začatia vyšetrení. [8] Spôsob začatia dialýzy teda môže ovplyvniť aj neskorší prístup k transplantácii.</p>
<h2>Čo sa už vedelo o kvalite starostlivosti pri lupusovej nefritíde</h2>
<p>Laura Plantinga, posledná autorka abstraktu, sa téme venuje dlhodobo. V kohorte 6 594 pacientov, ktorí začali liečbu zlyhania obličiek pri lupusovej nefritíde v rokoch 2005 až 2011, malo nefrologickú starostlivosť pred začatím 71 % a trvalý cievny prístup len 24 %. Černošskí a hispánski pacienti mali menšiu pravdepodobnosť predchádzajúcej nefrologickej starostlivosti (pomer šancí 0,73; 95 % IS 0,63 až 0,85, resp. 0,73; 0,60 až 0,88) a zaradenia na čakaciu listinu v prvom roku. Pacienti poistení v programe Medicaid (verejné poistenie pre osoby s nízkym príjmom) alebo bez poistenia boli v porovnaní so súkromne poistenými zaraďovaní na čakaciu listinu výrazne zriedkavejšie (HR 0,51; 95 % IS 0,44 až 0,58, resp. 0,36; 0,29 až 0,44). [9]</p>
<p>V porovnaní s ostatnými pacientmi so zlyhaním obličiek mali pacienti s lupusovou nefritídou častejšie nefrologickú starostlivosť pred začatím (71 % oproti 66 %) a častejšie boli v prvom roku zaradení na čakaciu listinu (206 oproti 86 na 1 000 pacientorokov). Trvalý cievny prístup pri začatí dialýzy však mali zriedkavejšie (24 % oproti 36 %; korigovaný pomer šancí 0,63; 95 % IS 0,59 až 0,67). [10] Tento rozpor sa v amerických dátach o lupuse opakuje: pacient je v sústavnej starostlivosti, ale prechod na dialýzu nie je naplánovaný.</p>
<p>Ani po začatí cez katéter sa situácia rýchlo nezlepšovala. Z pacientov so SLE, ktorí v roku 2010 začali hemodialýzu len cez katéter, dostalo trvalý prístup do roka 46,1 %, v porovnaní s 54,5 % ostatných pacientov. Po úprave na ďalšie faktory sa rozdiel stratil (HR 1,00; 95 % IS 0,86 až 1,17). [11] Pri transplantácii novšie údaje z rokov 2012 až 2019 ukazujú, že pacienti s lupusovou nefritídou boli odosielaní do transplantačného centra aspoň tak často ako ostatní (58 % do konca sledovania), ale zriedkavejšie ešte pred začatím dialýzy. [12]</p>
<h2>Ako bola štúdia navrhnutá</h2>
<p>Autori z Kalifornskej univerzity v San Franciscu a nemocnice Highland v Oaklande identifikovali v USRDS dospelých vo veku 18 až 99 rokov, ktorí začali náhradu funkcie obličiek od 1. januára 2013 do 31. decembra 2021 a mali ako príčinu zlyhania obličiek uvedený SLE. Použili kódy ICD-10-CM M32.10, M32.14 a M32.15 a kód ICD-9 710.0. Podmienkou zaradenia boli úplné údaje o prvej metóde liečby a type cievneho prístupu. Sledovanie trvalo do 31. decembra 2022. Pre päťročné výsledky obmedzili súbor na pacientov, ktorí začali do 31. decembra 2018. [1]</p>
<p>Za optimálny začiatok považovali transplantáciu obličky, peritoneálnu dialýzu, domácu hemodialýzu alebo strediskovú hemodialýzu cez funkčnú arteriovenóznu fistulu (AVF) či arteriovenózny štep (AVG). Za suboptimálny považovali strediskovú hemodialýzu cez katéter, aj keď už mal pacient založenú dozrievajúcu fistulu alebo štep. Podiel optimálneho začatia porovnávali podľa charakteristík pacientov a jedno- a päťročné kumulatívne výsledky podľa typu začatia, oboje testom chí-kvadrát. Porovnanie s inými príčinami zlyhania obličiek bolo len kvalitatívne. [1]</p>
<p>Presnosť kódovania príčiny zlyhania obličiek v USRDS pri SLE bola overovaná proti zdravotnej dokumentácii jedného newyorského centra. Citlivosť bola 79 %, špecificita 99,9 % a pozitívna prediktívna hodnota 93 %. Z pacientov s biopticky potvrdenou lupusovou nefritídou malo SLE ako príčinu v registri uvedené len 73 %. [13] Súbor teda pravdepodobne nezachytil všetkých pacientov s lupusom, no tí zaradení lupus s vysokou pravdepodobnosťou majú.</p>
<h2>Výsledky</h2>
<p>Súbor tvorilo 9 251 pacientov s priemerným vekom 42,5 ± 15,7 roka, z toho 79,9 % žien. Optimálne začalo 32,3 %, teda približne 2 990 pacientov (odvodený výpočet). Suboptimálny začiatok bol štatisticky významne častejší u pacientov vo veku 18 až 39 rokov, u černošských pacientov, u pacientov poistených v programe Medicaid a u nepoistených. Pacienti s predchádzajúcou nefrologickou starostlivosťou začínali optimálne častejšie ako pacienti bez nej (P &lt; 0,001). Konkrétne podiely v podskupinách sú v grafe, ktorý v texte abstraktu nie je. [1]</p>
<p>Päťročnú kumulatívnu mortalitu hodnotili u 6 137 pacientov. Bola najvyššia po začatí strediskovej hemodialýzy len cez katéter (32,9 %) a najnižšia po začatí transplantáciou (2,7 %). Pacienti, ktorí začali domácou dialýzou, mali podľa autorov približne dvojnásobnú pravdepodobnosť transplantácie do piatich rokov v porovnaní s pacientmi, ktorí začali strediskovou hemodialýzou. Mortalitu ostatných skupín, absolútne podiely transplantácií a jednoročné výsledky text abstraktu neuvádza. [1]</p>
<p>Pri porovnaní s inými príčinami zlyhania obličiek začínali pacienti so SLE optimálne zriedkavejšie ako pacienti s glomerulonefritídou alebo cystickými chorobami obličiek, ale častejšie ako pacienti s diabetickou alebo hypertenznou príčinou. [1]</p>
<div class="table-responsive" role="region" aria-label="Hlavné údaje z abstraktu" tabindex="0">
<table>
<thead>
<tr><th scope="col">Ukazovateľ</th><th scope="col">Hodnota</th><th scope="col">Poznámka</th></tr>
</thead>
<tbody>
<tr><td>Počet pacientov (začiatok 2013 až 2021)</td><td>9 251</td><td>úplné údaje o metóde a prístupe</td></tr>
<tr><td>Priemerný vek</td><td>42,5 ± 15,7 roka</td><td>79,9 % žien</td></tr>
<tr><td>Optimálny začiatok</td><td>32,3 %</td><td>transplantácia, PD, domáca HD, HD cez AVF alebo AVG</td></tr>
<tr><td>Päťročná mortalita, začiatok HD len cez katéter</td><td>32,9 %</td><td>n = 6 137 (začiatok 2013 až 2018), nekorigované</td></tr>
<tr><td>Päťročná mortalita, začiatok transplantáciou</td><td>2,7 %</td><td>nekorigované, vybraná skupina</td></tr>
<tr><td>Transplantácia do 5 rokov, domáca dialýza oproti strediskovej HD</td><td>približne dvojnásobná</td><td>bez absolútnych čísel a IS</td></tr>
</tbody>
</table>
</div>
<p><small>PD: peritoneálna dialýza, HD: hemodialýza, AVF: arteriovenózna fistula, AVG: arteriovenózny štep, IS: interval spoľahlivosti. Zdroj: abstrakt [1].</small></p>
<h2>Ako výsledky čítať</h2>
<h3>Čo ukazujú dáta</h3>
<p>V tejto americkej kohorte začali dve tretiny pacientov so zlyhaním obličiek pri SLE liečbu strediskovou hemodialýzou cez katéter. Suboptimálny začiatok bol častejší u mladších, černošských, nepoistených a v programe Medicaid poistených pacientov a menej častý u pacientov, ktorých už predtým sledoval nefrológ. Medzi skupinami podľa typu začatia sa výrazne líšila nekorigovaná päťročná mortalita aj podiel transplantácií. [1]</p>
<h3>Čo je interpretácia autorov</h3>
<p>Autori uzatvárajú, že pacienti so suboptimálnym začiatkom mali vyššiu pravdepodobnosť úmrtia a nižšiu pravdepodobnosť transplantácie v priebehu piatich rokov. Zistené rozdiely považujú za prejav nerovností podľa veku, rasy, poistenia a včasného zapojenia nefrológa. Zdôrazňujú úlohu reumatológa, ktorý je pre pacienta so SLE hlavným dlhodobým lekárom, pri včasnom zapojení nefrológa do spoločnej starostlivosti. [1]</p>
<h3>Čo zostáva neisté</h3>
<p>Porovnanie mortality 32,9 % a 2,7 % je porovnaním dvoch veľmi odlišných skupín. Začiatok transplantáciou znamená preemptívnu transplantáciu, ktorú pri lupuse podstupuje menej ako 5 % pacientov a ktorá predpokladá pokojnú chorobu, dobrý celkový stav a dokončené vyšetrenia. [14, 15] Katéter môže byť naopak aj znakom neplánovaného začatia, napríklad pri rýchlo progredujúcej aktívnej nefritíde, infekcii alebo počas hospitalizácie, keď plánovaný prístup nemusí byť reálne možný. Abstrakt tieto situácie neodlišuje. Abstrakt neuvádza úpravu na vek, pridružené choroby, aktivitu SLE, dĺžku nefrologickej starostlivosti ani spôsob prijatia na dialýzu.</p>
<p>Podobne platí, že dvojnásobne častejšia transplantácia po začatí domácou dialýzou môže odrážať výber pacientov. Domácu dialýzu pravdepodobne častejšie volia ľudia s lepšou sociálnou oporou a celkovým stavom, ktorí sú zároveň vhodnejšími kandidátmi na transplantáciu. Abstrakt túto možnosť nehodnotil. Kategória „optimálny začiatok“ navyše spája veľmi rozdielne metódy, od preemptívnej transplantácie po hemodialýzu cez fistulu. Ako jeden ukazovateľ kvality prípravy je užitočná, ako prognostická skupina už menej.</p>
<p>Hypotézou, ktorú abstrakt neskúmal, je, že skoršie zapojenie nefrológa alebo cielené odosielanie reumatológom zvýši podiel optimálnych začiatkov a zlepší prežívanie. Je biologicky aj organizačne pravdepodobná, podporujú ju aj staršie práce o katétroch a predialyzačnej starostlivosti [6, 7, 8], ale v populácii so SLE ju zatiaľ žiadna intervenčná štúdia nepotvrdila.</p>
<h2>Transplantácia ako preferovaná liečba</h2>
<p>Pri lupusovej nefritíde je dôkazový základ pre transplantáciu pomerne konzistentný, hoci pochádza z observačných štúdií. V celoštátnej kohorte 9 659 pacientov so zlyhaním obličiek pri lupusovej nefritíde zaradených na čakaciu listinu bola transplantácia spojená s nižšou celkovou mortalitou (korigovaný HR 0,30; 95 % IS 0,27 až 0,33), najmä nižším počtom úmrtí na kardiovaskulárne choroby (HR 0,26) a infekcie (HR 0,41). Porovnávaní boli len pacienti na čakacej listine, čo zmenšuje, ale neodstraňuje skreslenie výberom. [16]</p>
<p>Systematický prehľad a metaanalýza 16 porovnávacích observačných štúdií, pripravená ako podklad pre odporúčania American College of Rheumatology (ACR) z roku 2024, hodnotila istotu dôkazov, že transplantácia znižuje celkovú, kardiovaskulárnu a infekčnú mortalitu v porovnaní s dialýzou, ako vysokú. Preemptívna transplantácia bola spojená s nižším rizikom zlyhania štepu a úmrtia, s nízkou istotou dôkazov. [17]</p>
<p>Podiel preemptívnych transplantácií pri lupuse v USRDS stúpol od roku 1985 do roku 2019 len z 3,02 % na 4,65 %. Pri polycystickej chorobe obličiek za rovnaké obdobie stúpol z 3,14 % na 16,71 %. Pacienti s lupusom po preemptívnej transplantácii mali v porovnaní s diabetikmi nižšie riziko zlyhania štepu (HR 0,85; 95 % IS 0,76 až 0,95) aj úmrtia (HR 0,56; 95 % IS 0,50 až 0,64). [14] Autori nízky podiel pripisujú obavám z horších výsledkov. Ich údaje tieto obavy pri preemptívnej transplantácii nepotvrdzujú.</p>
<p>Častou obavou je recidíva nefritídy v štepe. V registri United Network for Organ Sharing malo klinicky zistenú recidívu 167 z 6 850 príjemcov so SLE transplantovaných v rokoch 1987 až 2006, teda 2,44 %. Recidíva štvornásobne zvyšovala riziko zlyhania štepu, no pripadalo na ňu len 7 % prípadov zlyhania štepu, kým na rejekciu 43 %. [18]</p>
<p>Odporúčania Kidney Disease: Improving Global Outcomes (KDIGO) z roku 2024 pre lupusovú nefritídu uvádzajú, že pacient so zlyhaním obličiek môže byť liečený hemodialýzou, peritoneálnou dialýzou alebo transplantáciou a že transplantácia je uprednostnená pred dlhodobou dialýzou. Transplantáciu možno vykonať, len čo je choroba pokojná. Aktivita lupusu po zlyhaní obličiek obvykle klesá, ale vzplanutia sú možné, preto je potrebné pravidelné sledovanie. [15]</p>
<h2>Dialýza: metóda a cievny prístup</h2>
<p>KDIGO 2024 konštatuje, že pri zlyhaní obličiek z lupusovej nefritídy chýbajú údaje, ktoré by uprednostňovali jeden druh dialýzy. Trojročné prežívanie a úmrtnosť na kardiovaskulárne a infekčné komplikácie sú pri hemodialýze a peritoneálnej dialýze podobné. [15] Metaanalýza pre ACR dospela k rovnakému záveru: metóda dialýzy nesúvisela s mortalitou (vysoká istota) ani s infekciami, kardiovaskulárnymi komplikáciami a vzplanutiami SLE (nízka istota). [17] Výber medzi hemodialýzou a peritoneálnou dialýzou sa teda môže riadiť preferenciami pacienta, jeho životnou situáciou a plánom transplantácie.</p>
<p>Odporúčania National Kidney Foundation Kidney Disease Outcomes Quality Initiative (KDOQI) pre cievny prístup z roku 2019 posúvajú dôraz od hesla „najprv fistula“ k individuálnemu prístupu a stavajú do popredia individuálny celoživotný plán náhrady funkcie obličiek (ESKD Life-Plan), ktorý zohľadňuje aj budúce metódy liečby. Pri väčšine incidentných aj prevalentných pacientov na hemodialýze odporúčajú arteriovenózny prístup (AVF alebo AVG) pred centrálnym venóznym katétrom (CVK) pre nižšie riziko infekcie (podmienené odporúčanie, nízka kvalita dôkazov). [19] K odporúčaniam bolo v roku 2021 vydané erratum.</p>
<p>Pri lupuse je osobitnou otázkou trombofília. KDIGO 2024 upozorňuje, že pacienti s antifosfolipidovými protilátkami môžu mať trombózy cievneho prístupu alebo štepu a môžu potrebovať profylaktickú antikoaguláciu. [15] Pri plánovaní prístupu aj transplantácie preto má zmysel poznať profil antifosfolipidových protilátok a predchádzajúce trombózy.</p>
<h2>Osobitné skupiny</h2>
<p><strong>Mladí dospelí.</strong> Skupina 18 až 39 rokov začínala suboptimálne častejšie. [1] Ide o pacientov s dlhou očakávanou dĺžkou života, pre ktorých majú rozhodnutia o prvom prístupe a o transplantácii najdlhšie trvajúce následky. Vysvetlenie abstrakt neponúka; do úvahy prichádzajú agresívnejší priebeh, prechod z detskej do dospelej starostlivosti, horšia dostupnosť poistenia a nedostatočná nadväznosť starostlivosti. Ide o hypotézy.</p>
<p><strong>Starší a krehkí pacienti.</strong> Abstrakt výsledky pre vyššie vekové skupiny osobitne neuvádza. Pri krehkom pacientovi s obmedzenou prognózou môže byť katéter alebo peritoneálna dialýza rozumnou voľbou a KDOQI výslovne pripúšťa CVK pri obmedzenej očakávanej dĺžke života alebo pri vyčerpaných možnostiach arteriovenózneho prístupu. [19] Paušálne hodnotenie každého začatia cez katéter ako zlyhania starostlivosti by u týchto pacientov nebolo namieste.</p>
<p><strong>Pacienti s rýchlou progresiou.</strong> Abstrakt neoddelil pacientov, u ktorých choroba progredovala rýchlo, napríklad pri aktívnej proliferatívnej nefritíde, a na prípravu prístupu nebol čas, od pacientov, ktorí sa k zlyhaniu obličiek blížili postupne. Pre hodnotenie kvality starostlivosti je toto rozlíšenie podstatné.</p>
<p><strong>Pacienti po transplantácii.</strong> Analýza sa týkala len prvej metódy liečby. Pacienti so zlyhávajúcim štepom, ktorí sa vracajú na dialýzu, do nej nespadajú, hoci pri nich ide o rovnakú otázku prípravy prístupu.</p>
<h2>Čo z toho vyplýva pre slovenskú prax</h2>
<p>Výsledky pochádzajú z amerického systému, v ktorom hrá zásadnú úlohu typ poistenia. Na Slovensko sa nedajú preniesť priamo a porovnateľné slovenské údaje o spôsobe začatia náhrady funkcie obličiek pri lupusovej nefritíde sme nenašli. Mechanizmus, ktorý abstrakt opisuje, je však všeobecný: pacient je dlhodobo v starostlivosti reumatológa, často aj nefrológa, a predsa začne dialýzu cez katéter bez plánu transplantácie.</p>
<p>Pre nefrologickú ambulanciu z toho vyplýva niekoľko praktických bodov, ktoré vychádzajú z citovaných odporúčaní a z logiky dát, nie z intervenčnej štúdie:</p>
<ul>
<li>Pacienta s lupusovou nefritídou a trvalo klesajúcou funkciou obličiek viesť v spoločnej starostlivosti reumatológa a nefrológa a plán náhrady funkcie obličiek otvoriť skôr, než je dialýza bezprostredne potrebná. [1, 15]</li>
<li>Pri rozhovore o metódach predstaviť transplantáciu ako uprednostňovanú liečbu, vrátane možnosti preemptívnej transplantácie od žijúceho darcu, a včas začať vyšetrenia. [15, 17]</li>
<li>Peritoneálnu dialýzu ponúknuť ako rovnocennú alternatívu hemodialýzy, ak to zodpovedá preferenciám a situácii pacienta. [15, 17]</li>
<li>Pri plánovanej hemodialýze zvážiť včasné založenie arteriovenózneho prístupu v súlade s celoživotným plánom a pri antifosfolipidových protilátkach vopred zvážiť riziko trombózy. [15, 19]</li>
<li>Ak pacient začne cez katéter, nezabudnúť na následný plán: trvalý prístup, prípadne prechod na peritoneálnu dialýzu a odoslanie na transplantačné vyšetrenia. [8, 11]</li>
</ul>
<p>Pre dialyzačné strediská môže byť užitočné sledovať vlastný podiel optimálnych začiatkov, a to oddelene podľa príčiny zlyhania obličiek. Ukazovateľ v tomto zmysle nemá slúžiť na hodnotenie jednotlivých lekárov, ale na odhalenie miest, kde sa pacient stratí medzi ambulanciami.</p>
<h2>Limity</h2>
<ul>
<li>Kongresový abstrakt ACR Convergence 2026, nie recenzovaný článok. Úplné metódy, tabuľky a grafy neboli k dispozícii a výsledky sa v plnej publikácii môžu zmeniť.</li>
<li>Porovnania výsledkov podľa typu začatia sú nekorigované (test chí-kvadrát), bez intervalov spoľahlivosti v texte abstraktu. Nedajú sa interpretovať príčinne.</li>
<li>Kategória „optimálny začiatok“ spája metódy s veľmi odlišným výberom pacientov, najmä preemptívnu transplantáciu.</li>
<li>Pacienti s chýbajúcimi údajmi o metóde alebo prístupe boli vylúčení. Počet vylúčených abstrakt neuvádza.</li>
<li>Príčina zlyhania obličiek je v USRDS kódovaná s obmedzenou citlivosťou, časť pacientov s lupusovou nefritídou mohla byť zaradená pod inú príčinu. [13]</li>
<li>Abstrakt nerozlišuje plánované a neplánované začatie, aktivitu SLE ani dĺžku nefrologickej starostlivosti.</li>
<li>Porovnanie s inými príčinami zlyhania obličiek bolo len kvalitatívne.</li>
<li>Americký systém poistenia a organizácie starostlivosti obmedzuje prenositeľnosť na slovenské podmienky.</li>
</ul>
<h2>Záver</h2>
<p>V americkom registri začala v rokoch 2013 až 2021 len tretina dospelých so zlyhaním obličiek pri SLE náhradu funkcie obličiek transplantáciou, domácou dialýzou alebo hemodialýzou cez arteriovenózny prístup. Suboptimálny začiatok bol častejší u mladších, černošských a nedostatočne poistených pacientov a zriedkavejší pri predchádzajúcej nefrologickej starostlivosti. Rozdiely v päťročnej mortalite, 32,9 % po začatí cez katéter a 2,7 % po transplantácii, sú nekorigované a nepreukazujú príčinnú súvislosť. Abstrakt nič nemení na odporúčaniach. Pripomína však, že u mladého pacienta s lupusovou nefritídou býva čas na prípravu transplantácie a prístupu k dispozícii a že ho treba využiť.</p>
<hr>
<p><em>Článok je určený zdravotníckym pracovníkom. Nenahrádza individuálne posúdenie pacienta.</em></p>
<h2>Zdroje</h2>
<ol>
<li><small><em>Nejma Wais, Maria Dall'Era, Patti Katz, Jinoos Yazdany, Laura Plantinga. Two-Thirds of U.S. Patients with SLE-Attributed End-Stage Kidney Disease Initiate Kidney Replacement Therapy Under Suboptimal Conditions. Kongresový abstrakt č. 2862, ACR Convergence 2026, 10. novembra 2026. Arthritis &amp; Rheumatology. 2026, 78(suppl 9). Abstrakt nemá pridelený DOI ani PMID. <a href="https://acrabstracts.org/abstract/two-thirds-of-u-s-patients-with-sle-attributed-end-stage-kidney-disease-initiate-kidney-replacement-therapy-under-suboptimal-conditions/" target="_blank" rel="noopener noreferrer">ACR Meeting Abstracts</a></em></small></li>
<li><small><em>ReachMD (redakcia). Only 32.3% Had Optimal KRT Starts in SLE-Attributed Kidney Failure. ReachMD, 16. decembra 2026. Sekundárny spravodajský zdroj. <a href="https://reachmd.com/news/only-323-had-optimal-krt-starts-in-sle-attributed-kidney-failure/2489338/" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Maria G Tektonidou, Abhijit Dasgupta, Michael M Ward. Risk of End-Stage Renal Disease in Patients With Lupus Nephritis, 1971-2015: A Systematic Review and Bayesian Meta-Analysis. Arthritis &amp; Rheumatology. 2016, 68(6), 1432-1441. <a href="https://doi.org/10.1002/art.39594" target="_blank" rel="noopener noreferrer">DOI 10.1002/art.39594</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/26815601/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://acrjournals.onlinelibrary.wiley.com/doi/10.1002/art.39594" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Donal J Sexton, Scott Reule, Craig Solid, Shu-Cheng Chen, Allan J Collins, Robert N Foley. ESRD from lupus nephritis in the United States, 1995-2010. Clinical Journal of the American Society of Nephrology. 2015, 10(2), 251-259. <a href="https://doi.org/10.2215/CJN.02350314" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.02350314</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/25534208/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ovid.com/01277230-201502000-00015" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>April Jorge, Zachary S Wallace, Yuqing Zhang, Na Lu, Karen H Costenbader, Hyon K Choi. All-Cause and Cause-Specific Mortality Trends of End-Stage Renal Disease Due to Lupus Nephritis From 1995 to 2014. Arthritis &amp; Rheumatology. 2019, 71(3), 403-410. <a href="https://doi.org/10.1002/art.40729" target="_blank" rel="noopener noreferrer">DOI 10.1002/art.40729</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30225916/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://acrjournals.onlinelibrary.wiley.com/doi/10.1002/art.40729" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>David C Mendelssohn, Bryan Curtis, Karen Yeates, Serge Langlois, Jennifer M MacRae, Lisa M Semeniuk, Fernando Camacho, Philip McFarlane, STARRT Study investigators. Suboptimal initiation of dialysis with and without early referral to a nephrologist. Nephrology Dialysis Transplantation. 2011, 26(9), 2959-2965. <a href="https://doi.org/10.1093/ndt/gfq843" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfq843</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/21282303/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/ndt/article-lookup/doi/10.1093/ndt/gfq843" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Pietro Ravani, Suetonia C Palmer, Matthew J Oliver, Robert R Quinn, Jennifer M MacRae, Davina J Tai, Neesh I Pannu, Chandra Thomas, Brenda R Hemmelgarn, Jonathan C Craig, Braden Manns, Marcello Tonelli, Giovanni F M Strippoli, Matthew T James. Associations between hemodialysis access type and clinical outcomes: a systematic review. Journal of the American Society of Nephrology. 2013, 24(3), 465-473. <a href="https://doi.org/10.1681/ASN.2012070643" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.2012070643</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/23431075/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ovid.com/00001751-201303000-00017" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Jessica L Harding, Chengcheng Hu, Laura McPherson, Maxime Raffray, Mohammad Kazem Fallahzadeh, Stephen O Pastan, Rachel E Patzer, Sahar Bayat-Makoei, Megan Urbanski. Pre-dialysis care and access type are associated with transplant referral, evaluation, and waitlisting. Communications Medicine. 2026, 6(1), 333. <a href="https://doi.org/10.1038/s43856-026-01584-9" target="_blank" rel="noopener noreferrer">DOI 10.1038/s43856-026-01584-9</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41975097/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nature.com/articles/s43856-026-01584-9" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Laura C Plantinga, Cristina Drenkard, Rachel E Patzer, Mitchel Klein, Michael R Kramer, Stephen Pastan, S Sam Lim, William M McClellan. Sociodemographic and geographic predictors of quality of care in United States patients with end-stage renal disease due to lupus nephritis. Arthritis &amp; Rheumatology. 2015, 67(3), 761-772. <a href="https://doi.org/10.1002/art.38983" target="_blank" rel="noopener noreferrer">DOI 10.1002/art.38983</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/25692867/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://acrjournals.onlinelibrary.wiley.com/doi/10.1002/art.38983" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Laura C Plantinga, Rachel E Patzer, Cristina Drenkard, Stephen O Pastan, Jason Cobb, William McClellan, Sung Sam Lim. Comparison of quality-of-care measures in U.S. patients with end-stage renal disease secondary to lupus nephritis vs. other causes. BMC Nephrology. 2015, 16, 39. <a href="https://doi.org/10.1186/s12882-015-0037-1" target="_blank" rel="noopener noreferrer">DOI 10.1186/s12882-015-0037-1</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/25884409/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://bmcnephrol.biomedcentral.com/articles/10.1186/s12882-015-0037-1" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Laura C Plantinga, S Sam Lim, Rachel E Patzer, Stephen O Pastan, Cristina Drenkard. Comparison of vascular access outcomes in patients with end-stage renal disease attributed to systemic lupus erythematosus vs. other causes: a retrospective cohort study. BMC Nephrology. 2016, 17(1), 64. <a href="https://doi.org/10.1186/s12882-016-0274-y" target="_blank" rel="noopener noreferrer">DOI 10.1186/s12882-016-0274-y</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/27388761/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://bmcnephrol.biomedcentral.com/articles/10.1186/s12882-016-0274-y" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Laura McPherson, Laura C Plantinga, Penelope P Howards, Michael Kramer, Stephen O Pastan, Rachel E Patzer. Referral and evaluation for kidney transplantation among patients with lupus nephritis-related end-stage kidney disease. Lupus. 2024, 33(1), 48-57. <a href="https://doi.org/10.1177/09612033231219739" target="_blank" rel="noopener noreferrer">DOI 10.1177/09612033231219739</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38019182/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.sagepub.com/doi/10.1177/09612033231219739" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Anna Broder, Wenzhu B Mowrey, Peter Izmirly, Karen H Costenbader. Validation of Systemic Lupus Erythematosus Diagnosis as the Primary Cause of Renal Failure in the US Renal Data System. Arthritis Care &amp; Research. 2017, 69(4), 599-604. <a href="https://doi.org/10.1002/acr.22972" target="_blank" rel="noopener noreferrer">DOI 10.1002/acr.22972</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/27390299/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://acrjournals.onlinelibrary.wiley.com/doi/10.1002/acr.22972" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Gabriel Contreras, Javier Pagan, Tali Elfassy, Miguel Bandes, Nicolas Bustamante, Mariella Ortigosa-Goggins, Laura Aponte Becerra, Jair Munoz Mendoza, Yelena Drexler, Shawn Alonso, David Roth. Trends of preemptive kidney transplantation in lupus compared to other primary diseases leading to end stage kidney disease in the United States of America. Lupus. 2025, 34(8), 775-786. <a href="https://doi.org/10.1177/09612033251344189" target="_blank" rel="noopener noreferrer">DOI 10.1177/09612033251344189</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40391526/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.sagepub.com/doi/10.1177/09612033251344189" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) Lupus Nephritis Work Group. KDIGO 2024 Clinical Practice Guideline for the management of LUPUS NEPHRITIS. Kidney International. 2024, 105(1S), S1-S69. <a href="https://doi.org/10.1016/j.kint.2023.09.002" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.09.002</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38182286/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://kdigo.org/wp-content/uploads/2024/01/KDIGO-2024-Lupus-Nephritis-Guideline.pdf" target="_blank" rel="noopener noreferrer">Vydavateľ (KDIGO)</a></em></small></li>
<li><small><em>April Jorge, Zachary S Wallace, Na Lu, Yuqing Zhang, Hyon K Choi. Renal Transplantation and Survival Among Patients With Lupus Nephritis: A Cohort Study. Annals of Internal Medicine. 2019, 170(4), 240-247. <a href="https://doi.org/10.7326/M18-1570" target="_blank" rel="noopener noreferrer">DOI 10.7326/M18-1570</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30665236/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.acpjournals.org/doi/10.7326/M18-1570" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Hassan Kawtharany, April Jorge, Muayad Azzam, Christie M Bartels, Joanne S Cunha, Kimberly DeQuattro, Andrea Fava, Gabriel Figueroa-Parra, Shivani Garg, Jessica Greco, Maria C Cuéllar-Gutiérrez, Priyanka Iyer, Andrew S Johannemann, Shanthini Kasturi, Jana Khawandi, Kyriakos A Kirou, Alexandra Legge, Kelly V Liang, Megan M Lockwood, Alain Sanchez-Rodriguez, Marat Turgunbaev, Jessica N Williams, Lisa R Sammaritano, Anca Askanase, Bonnie L Bermas, Maria Dall'Era, Alí Duarte-García, Linda T Hiraki, Brad Rovin, Mary Beth F Son, Amy S Turner, Reem A Mustafa. Renal Replacement Therapy in Lupus Nephritis-Related End-Stage Kidney Disease: A Systematic Review and Meta-Analysis. ACR Open Rheumatology. 2025, 7(12), e70121. <a href="https://doi.org/10.1002/acr2.70121" target="_blank" rel="noopener noreferrer">DOI 10.1002/acr2.70121</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41294263/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://acrjournals.onlinelibrary.wiley.com/doi/10.1002/acr2.70121" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Gabriel Contreras, Adela Mattiazzi, Giselle Guerra, Luis M Ortega, Elaine C Tozman, Hua Li, Leonardo Tamariz, Cristiane Carvalho, Warren Kupin, Marco Ladino, Baudouin LeClercq, Isabel Jaraba, Decio Carvalho, Efrain Carles, David Roth. Recurrence of lupus nephritis after kidney transplantation. Journal of the American Society of Nephrology. 2010, 21(7), 1200-1207. <a href="https://doi.org/10.1681/ASN.2009101093" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.2009101093</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/20488956/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ovid.com/00001751-201007000-00021" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Charmaine E Lok, Thomas S Huber, Timmy Lee, Surendra Shenoy, Alexander S Yevzlin, Kenneth Abreo, Michael Allon, Arif Asif, Brad C Astor, Marc H Glickman, Janet Graham, Louise M Moist, Dheeraj K Rajan, Cynthia Roberts, Tushar J Vachharajani, Rudolph P Valentini, National Kidney Foundation. KDOQI Clinical Practice Guideline for Vascular Access: 2019 Update. American Journal of Kidney Diseases. 2020, 75(4 Suppl 2), S1-S164. Erratum: Am J Kidney Dis. 2021, 77(4), 551. <a href="https://doi.org/10.1053/j.ajkd.2019.12.001" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2019.12.001</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32778223/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638619311370" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
<p><small><em>Poznámka k dôkazom: Primárnym zdrojom je kongresový abstrakt ACR Convergence 2026 (č. 2862), overený v plnom znení abstraktu na stránke ACR Meeting Abstracts. Tabuľka 1 a grafy abstraktu neboli dostupné, preto článok neuvádza čísla, ktoré sú len v nich. Abstrakt nie je recenzovaná publikácia a nemá DOI ani PMID. Správa ReachMD slúžila len na dohľadanie primárneho zdroja. Ostatné práce boli overené v PubMed (abstrakty) a v Crossrefe, odporúčania KDIGO 2024 v plnom texte a odporúčania KDOQI 2019 v abstrakte a v publikovanom súhrne odporúčaní. Stiahnutie ani erratum sa pri citovaných prácach nenašli, okrem uvedeného errata k odporúčaniam KDOQI.</em></small></p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=kdigo-2024-lupusova-nefritida-klinicka-prax">Ako aplikovať odporúčania KDIGO 2024 pre lupusovú nefritídu v klinickej praxi</a></li>
<li><a href="article.php?slug=porovnanie-usmerneni-lupusova-nefritida-acr-eular-kdigo">Porovnanie troch hlavných usmernení pre lupusovú nefritídu: ACR 2025, EULAR 2025 a KDIGO 2024</a></li>
<li><a href="article.php?slug=nacasovanie-cievneho-pristupu-avf-avg-pred-hemodialyzou">Načasovanie cievneho prístupu pred hemodialýzou: AVF potrebuje väčší predstih než AVG</a></li>
<li><a href="article.php?slug=predialyzacna-edukacia-volba-peritonealnej-dialyzy">Predialyzačná edukácia a voľba peritoneálnej dialýzy: čo ukázala poľská kohorta</a></li>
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
    'log_prefix' => 'add_lupus-zlyhanie-obliciek-optimalny-zaciatok-nahrady-funkcie-usrds_article',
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
