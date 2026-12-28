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
    'title'        => 'Päťdesiat rokov hemodiafiltrácie a otázka kratšej dialýzy',
    'slug'         => 'hemodiafiltracia-giessen-patdesiat-rokov-trvanie-dialyzy',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'V štúdii CONVINCE bola celková mortalita pri vysokoobjemovej hemodiafiltrácii nižšia ako pri vysokopriepustnej hemodialýze. Či možno pri prechode na hemodiafiltráciu bezpečne skrátiť dialýzu, štúdia neskúmala.',
    'content'      => <<<'HTML'
<p>V roku 1978 opísali lekári z Giessenu šesť pacientov, ktorých liečili hemodiafiltráciou tri hodiny trikrát týždenne. Za jednu z hlavných predností novej metódy považovali možnosť skrátiť dialýzu. O takmer polstoročie neskôr sa v štúdii CONVINCE pri vysokoobjemovej hemodiafiltrácii preukázala nižšia celková mortalita ako pri vysokopriepustnej hemodialýze. Pri zaradení do štúdie bol medián trvania jednej dialýzy v oboch skupinách 240 minút. [1, 2, 8, 10]</p>
<p>Pri zmene dialyzačného predpisu rozhodujeme o voľbe metódy aj o trvaní výkonu. Výsledky randomizovaných štúdií nám pomáhajú posúdiť prínos hemodiafiltrácie u pacienta, u ktorého môžeme dosiahnuť dostatočný konvekčný objem. V štúdii CONVINCE však autori neporovnávali kratšiu hemodiafiltráciu s dlhšou. [8, 9, 11]</p>
<figure>
<img src="img/hemodiafiltracia-giessen-patdesiat-rokov-trvanie-dialyzy.png" alt="Presýpacie hodiny medzi červeným a tyrkysovým prúdom symbolizujú čas potrebný na hemodiafiltráciu." width="1600" height="1000">
<figcaption>
Ilustračná scéna s presýpacími hodinami pripomína, že od trvania výkonu závisí aj objem krvi, ktorý pri rovnakom prietoku prejde dialyzátorom.
</figcaption>
</figure>
<h2>Čo chceli v Giessene dosiahnuť</h2>
<p>V decembri 2026 sa Volker Wizemann so spoluautormi v časopise <em>Artificial Organs</em> vrátil k okolnostiam, za ktorých v roku 1976 v Giessene so zdravotným bratom Norbertom Weberom spojil hemodialýzu s hemofiltráciou. Použili improvizovaný mimotelový okruh. Wizemann bol pri vzniku metódy a je aj spoluautorom pôvodných prác. Jeho retrospektívny pohľad preto môžeme porovnať s tým, čo vtedy autori merali a čo z nameraných hodnôt usudzovali. [1, 2, 3]</p>
<p>Pri hemodialýze prechádzajú rozpustené látky cez membránu difúziou v smere koncentračného gradientu. Pri hemofiltrácii ich cez membránu unáša prúd filtrovanej vody. Rozsah tohto konvekčného transportu závisí aj od toho, do akej miery membrána príslušnú látku prepúšťa. Pri hemodiafiltrácii (HDF) sa oba deje uplatňujú súčasne. Už v pôvodnom porovnaní použili autori pri jednotlivých metódach rovnaké membrány. Pri kombinácii difúzie a konvekcie dosiahli vyššie klírensy malých i väčších molekúl ako pri každej metóde osobitne. [2, 10, 11]</p>
<p>Heinrich-Wolfgang Leber a spoluautori sledovali šesť pacientov pol roka. Pri trojhodinových výkonoch neuviedli nežiaduce účinky a odstraňovanie nadbytočnej vody hodnotili ako lepšie tolerované než pri hemodialýze. Z ich záveru je zrejmé, aký praktický význam pripisovali vyššiemu klírensu. Predpokladali, že pacient bude môcť pri každom výkone stráviť na dialýze menej času. V takej malej skupine však ani polročné sledovanie nemohlo vylúčiť menej časté nežiaduce udalosti. [2]</p>
<p>V práci z roku 1980 autori uvádzajú desať náhodne vybraných pacientov. Z tohto údaja sa nedá usúdiť, či im aj spôsob liečby pridelili náhodne. Pacientov liečili dva a pol až tri roky buď štvorhodinovou hemodialýzou, alebo trojhodinovou kombináciou hemofiltrácie a hemodialýzy, vždy trikrát týždenne. Líšili sa aj použité dialyzátory. [3]</p>
<p>V sledovaných biochemických parametroch a v krvnom tlaku autori nezistili rozdiel. Pacienti sa podľa ich opisu počas kombinovanej liečby cítili lepšie. Pri takomto usporiadaní štúdie sa nedá oddeliť vplyv dĺžky výkonu od vplyvu membrány a spôsobu očisťovania krvi. Podobné hodnoty krvného tlaku a laboratórnych parametrov po niekoľkých rokoch nevypovedajú o rovnocennosti oboch postupov z hľadiska prežívania. [3]</p>
<h2>Prečo bolo potrebné automaticky nahrádzať tekutinu</h2>
<p>Ak má konvekcia významne prispieť k odstráneniu rozpustených látok, cez membránu treba prefiltrovať väčší objem vody, než aký chceme pacientovi pri dialýze odobrať. Rozdiel sa musí vrátiť do krvného obehu v podobe sterilného nepyrogénneho substitučného roztoku. Presnosť, s akou sa tieto dva veľké objemy navzájom vyrovnajú, rozhoduje o výslednej bilancii tekutín. [3, 10]</p>
<p>Podľa Wizemanna a spoluautorov zaviedli v Giessene automaticky riadenú HDF v roku 1979. V publikácii z nasledujúceho roka už Leber, Wizemann a Techert opisujú prístroj, ktorý automaticky dopĺňal potrebný objem substitučného roztoku. Dnes sa pri online HDF substitučný roztok pripravuje počas výkonu z dialyzačného roztoku. Na jeho prípravu treba zodpovedajúcu úpravu vody, filtračný systém a prístroj schopný presne riadiť ultrafiltráciu. [1, 3, 4, 10]</p>
<p>Pri postdilučnej HDF sa substitučný roztok privádza do krvi za dialyzátorom. Konvekčný objem za výkon je súčtom substitučného objemu a čistej ultrafiltrácie. V dokumentácii preto záleží aj na tom, ktorý údaj sa z prístroja prepíše. Ak jeden lekár hodnotí objem podaného substitučného roztoku a druhý celkový konvekčný objem, pri tom istom výkone sa ich údaje budú líšiť práve o objem tekutiny, ktorý sa pacientovi odobral. [10, 11]</p>
<p>Rozdiel má bezprostredný význam pri porovnávaní dvoch dialýz toho istého pacienta. Predstavme si, že substitučný objem zostal rovnaký, ale pri druhom výkone bolo potrebné odobrať viac vody. Celkový konvekčný objem sa zväčšil aj bez zmeny substitúcie. Z vyššieho čísla v zázname by sme mylne usúdili, že sa podarilo zvýšiť objem podaného roztoku. Z potreby dosiahnuť určitý konvekčný objem sa nedá odvodiť, koľko vody má pacient pri dialýze stratiť. [10, 11]</p>
<p>Pri predilúcii priteká substitučný roztok do krvi pred dialyzátorom. Krv sa zriedi ešte pred prechodom cez membránu, takže v rovnakom objeme filtrátu môže byť menej príslušnej látky. Pri porovnávaní údajov z rôznych stredísk preto potrebujeme poznať aj miesto podania roztoku. Protokol štúdie CONVINCE uprednostňoval postdilúciu a pre iný spôsob podania počítal s prepočtom objemu. [10, 11]</p>
<h2>Klírens počas výkonu a koncentrácia pred ďalšou dialýzou</h2>
<p>V roku 2000 uverejnil Wizemann so spoluautormi výsledky štúdie, v ktorej ponechali trvanie výkonu v oboch skupinách rovnaké. Po randomizácii bolo v skupine online HDF 23 pacientov a v skupine nízkopriepustnej hemodialýzy 21. Výkon trval štyri a pol hodiny. Použili membrány z rovnakého materiálu, polysulfónu, a ultračistý dialyzačný roztok. Účinnosť odstraňovania malých molekúl bola v oboch skupinách porovnateľná. [4]</p>
<p>Pri HDF klesla predialyzačná koncentrácia beta-2-mikroglobulínu v plazme v priebehu prvých šiestich mesiacov na 18 mg/l. Na tejto úrovni sa udržala ďalších 18 mesiacov. Pri nízkopriepustnej hemodialýze sa počas dvoch rokov pohybovala od 32 do 43 mg/l. Napriek rozdielu v koncentrácii beta-2-mikroglobulínu autori nezistili rozdiel v chorobnosti, úmrtnosti ani vo výskyte hypotenzie počas dialýzy. Pri počte zaradených pacientov sa tým klinický prínos nedal spoľahlivo vylúčiť. [4]</p>
<p>Ak by sme rovnaký pokles koncentrácie očakávali pri prechode z dnešnej vysokopriepustnej hemodialýzy na HDF, prehliadli by sme zmenu porovnávacej liečby. Pracovná skupina EuDial Európskej nefrologickej asociácie zahrnula do metaanalýzy predialyzačných koncentrácií beta-2-mikroglobulínu sedem štúdií. Pri porovnaní HDF s vysokopriepustnou hemodialýzou štatisticky významný rozdiel nezistila. [4, 10]</p>
<p>Klírens počas dialýzy a koncentrácia pred ďalšou dialýzou opisujú odlišné javy. Prvý údaj charakterizuje schopnosť odstraňovať látku z krvi za jednotku času. Do druhej hodnoty sa premieta aj tvorba látky v organizme a jej odstraňovanie v období medzi výkonmi. Pri zachovanej zvyškovej funkcii obličiek sa na odstraňovaní beta-2-mikroglobulínu podieľajú aj obličky. Rozdiel v klírense dosiahnutom počas niekoľkých hodín sa preto nemusí v rovnakej miere prejaviť pri nasledujúcom odbere krvi. [4, 10]</p>
<p>Ani presvedčivý rozdiel v koncentrácii jednej látky by ešte nevysvetľoval prípadný rozdiel v prežívaní. Väčšie odstránenie stredných molekúl je jedným z možných vysvetlení priaznivého účinku HDF. Podiel jednotlivých látok a prípadný význam lepšej obehovej tolerancie zostávajú otvorené. [8, 10, 11]</p>
<h2>Prečo sa výsledky prvých veľkých štúdií rozchádzali</h2>
<p>V štúdii <em>Convective Transport Study</em> (CONTRAST) zaradili pri randomizácii 358 pacientov do skupiny postdilučnej online HDF a 356 do skupiny, ktorá pokračovala v liečbe nízkopriepustnou hemodialýzou. Za priemerne tri roky sledovania pripadalo na 1 000 osoborokov v prvej skupine 121 úmrtí a v druhej 127. Pomer hazardov úmrtia bol 0,95 s 95 % intervalom spoľahlivosti od 0,75 do 1,20. Výsledok bol zlučiteľný s nižšou aj vyššou mortalitou pri HDF. [5]</p>
<p>V tureckej randomizovanej štúdii porovnávali postdilučnú online HDF už s vysokopriepustnou hemodialýzou. U 782 pacientov sledovali ako primárny ukazovateľ úmrtie z akejkoľvek príčiny alebo nefatálnu kardiovaskulárnu príhodu. Priemerný čas sledovania bol 22,7 mesiaca. Podiel pacientov, ktorí prežili bez príhody, dosiahol pri HDF 77,6 % a pri hemodialýze 74,8 %. Rozdiel nebol štatisticky významný (p = 0,28). Ani vo výskyte hypotenzie počas výkonu sa skupiny významne nelíšili. [6]</p>
<p>V oboch prácach sa priaznivejší výsledok ukázal, keď autori osobitne hodnotili pacientov, u ktorých sa podarilo dosiahnuť väčší objem. V tureckej štúdii išlo o dodatočnú analýzu podskupiny pacientov, u ktorých medián substitučného objemu presiahol 17,4 l na výkon. Túto hodnotu nemožno priamo porovnať s cieľovým konvekčným objemom v neskoršej štúdii CONVINCE. Okrem odlišnej definície objemu sa líši aj spôsob, akým sa pacient do príslušnej skupiny dostal. [5, 6, 8, 10]</p>
<p>O zaradení na HDF alebo hemodialýzu rozhodla randomizácia. O tom, aký objem sa u pacienta napokon dosiahol, spolurozhodovali funkcia cievneho prístupu, prietok krvi mimotelovým okruhom a trvanie výkonu. Pacient s dobre fungujúcou fistulou môže mať už pred začatím štúdie inú prognózu než pacient, u ktorého sa potrebný prietok opakovane nedarí dosiahnuť. Pri dodatočnom rozdelení podľa objemu sa pôvodná porovnateľnosť skupín môže stratiť. [5, 7, 10, 12]</p>
<p>Ďalšie skreslenie vzniká, ak pacientov s nedostatočným prietokom krvi po randomizácii vyradia len z ramena HDF. Pracovná skupina EuDial na tento problém upozornila pri hodnotení tureckej aj španielskej štúdie. V kontrolnej skupine môžu zostať aj pacienti, ktorí by pri pridelení na HDF z rovnakého dôvodu zo štúdie vypadli. Takto vzniknutý rozdiel v prognóze by sa sčasti pripísal samotnej metóde. [10]</p>
<h2>Ako sa v štúdii CONVINCE zmenila klinická otázka</h2>
<p>Autori štúdie <em>Comparison of High-Dose Haemodiafiltration with High-Flux Haemodialysis</em> (CONVINCE) zaradili dospelých, ktorí sa už aspoň tri mesiace liečili vysokopriepustnou hemodialýzou. Ešte pred randomizáciou mal lekár posúdiť, či bude u konkrétneho pacienta možné dosiahnuť konvekčný objem aspoň 23 l na výkon. Pacient musel byť schopný vypĺňať dotazníky. Podľa protokolu mal byť ochotný absolvovať dialýzu trikrát týždenne, zakaždým aspoň štyri hodiny. [8, 11]</p>
<p>V oboch ramenách sa ocitli pacienti, u ktorých sa vysokoobjemová HDF považovala za uskutočniteľnú. Výsledok teda dobre zodpovedá rozhodovaniu u pacienta, ktorému môžeme reálne ponúknuť obidve metódy. Oveľa menej sa z neho dozvieme o pacientovi, u ktorého je dosiahnutie potrebného objemu od začiatku málo pravdepodobné. [8, 10, 11]</p>
<p>Autori v protokole otvorenej medzinárodnej štúdie plánovali zaradiť 1 800 pacientov. Napokon ich randomizovali 1 360. Nábor sťažili obmedzenia počas pandémie. Údaje z ďalšieho sledovania chýbali u 18 pacientov v skupine HDF a u 12 pacientov v skupine hemodialýzy. Ďalších 16 pacientov v každej skupine zo štúdie odstúpilo. Primárnym ukazovateľom zostalo úmrtie z akejkoľvek príčiny. V skupine liečenej HDF dosiahol priemerný konvekčný objem 25,3 l na výkon. Pri hodnotení výsledku treba rozlišovať medzi vstupným predpokladom dosiahnuť 23 l a priemerným dosiahnutým objemom v liečebnom ramene. [8, 11]</p>
<p>Počas sledovania s mediánom 30 mesiacov zomrelo 118 zo 683 pacientov zaradených do skupiny HDF (17,3 %) a 148 zo 677 pacientov v skupine vysokopriepustnej hemodialýzy (21,9 %). Pomer hazardov úmrtia bol 0,77 s 95 % intervalom spoľahlivosti od 0,65 do 0,93. Rozdiel medzi publikovanými zaokrúhlenými podielmi predstavuje 4,6 percentuálneho bodu v prospech HDF. [8]</p>
<p>Tento absolútny rozdiel opisuje úmrtia zaznamenané počas celého sledovania. Jednotliví pacienti vstupovali do výpočtu s rôzne dlhým časom pozorovania. Ak by sme chceli vyjadriť pravdepodobnosť úmrtia presne do konca tridsiateho mesiaca, potrebovali by sme odhad prežívania k tomuto časovému bodu. Samotný údaj o mediáne sledovania na takýto prepočet nestačí. Rovnako nemožno pomer hazardov 0,77 čítať ako pokles absolútnej pravdepodobnosti úmrtia o 23 percentuálnych bodov. [8, 11]</p>
<p>Pri jednotlivých príčinách úmrtia je odhad menej presný. Z kardiovaskulárnych príčin zomrelo 31 zo 683 pacientov v skupine HDF a 37 zo 677 v skupine hemodialýzy. Pomer hazardov bol 0,81 s 95 % intervalom spoľahlivosti od 0,49 do 1,33. Pri opakovaných hospitalizáciách z akejkoľvek nefatálnej príčiny bol pomer hazardov 1,11 s 95 % intervalom spoľahlivosti od 0,98 do 1,25. Oba ukazovatele boli sekundárne. Autori intervaly spoľahlivosti nekorigovali na viacnásobné porovnávanie. Z výsledku pre celkovú mortalitu preto nemožno automaticky vyvodiť, že pacient bude menej často hospitalizovaný. [8]</p>
<p>Metaanalýza individuálnych údajov zo súboru 4 153 účastníkov piatich randomizovaných štúdií priniesla pri mediáne sledovania 30 mesiacov pomer hazardov úmrtia z akejkoľvek príčiny 0,84 s 95 % intervalom spoľahlivosti od 0,74 do 0,95. Zahŕňa aj pacientov zo štúdie CONVINCE. Jej prínos spočíva najmä v možnosti posúdiť výsledky naprieč štúdiami a podskupinami podľa spoločnej metodiky. [8, 9]</p>
<p>Autori nezistili presvedčivé rozdiely v účinku medzi hodnotenými podskupinami. Zároveň pozorovali, že s rastúcim konvekčným objemom mortalita postupne klesala. Pri interpretácii tohto vzťahu platí rovnaká výhrada ako pri starších štúdiách. Pacientov neprideľovali náhodne na jednotlivé hodnoty konvekčného objemu. Z priebehu krivky sa nedá určiť objem, pri ktorom by sa u konkrétneho pacienta začínal alebo končil účinok liečby. [5, 6, 9, 10]</p>
<p>Britská registrová štúdia <em>High-Volume Haemodiafiltration vs High-Flux Haemodialysis Registry Trial</em> (H4RT) má podľa protokolu zložený primárny ukazovateľ. Zahŕňa úmrtie z inej príčiny ako nádorové ochorenie alebo hospitalizáciu pre kardiovaskulárnu príhodu či infekciu. Celková mortalita je samostatným sekundárnym ukazovateľom. Primárnemu ukazovateľu štúdie CONVINCE teda zodpovedá jeden zo sekundárnych ukazovateľov štúdie H4RT. [8, 14]</p>
<h2>Čas výkonu v dialyzačnom predpise</h2>
<p>Čas sa v histórii HDF objavuje v dvoch rozdielnych súvislostiach. V pôvodných prácach ho chceli skrátiť, lebo sa zvýšil klírens. V protokole CONVINCE bol dostatočne dlhý výkon jedným z predpokladov, aby sa vôbec dal dosiahnuť plánovaný konvekčný objem. Pri rovnakom prietoku krvi a rovnakej filtračnej frakcii pretečie za kratší čas dialyzátorom menej krvi a úmerne sa zmenší aj objem filtrátu. [2, 3, 11]</p>
<p>Pri nezmenenom množstve vody, ktoré treba pacientovi odobrať, má skrátenie výkonu ešte iný dôsledok. Za každú hodinu sa musí odstrániť viac tekutiny. Aj keby sa zvýšením prietoku krvi podarilo zachovať pôvodný konvekčný objem, priemerná rýchlosť čistej ultrafiltrácie zostane vyššia. Údaj o dosiahnutom konvekčnom objeme teda sám osebe nevystihuje nároky, ktoré zmena predpisu kladie na obeh pacienta. [10, 11]</p>
<p>V prospektívnej multicentrickej štúdii sa pracoviská pokúsili dosiahnuť pri postdilučnej HDF aspoň 22 l na výkon. Do úvahy prichádzalo predĺženie výkonu, zvýšenie prietoku krvi a úprava filtračnej frakcie, teda podielu prietoku, ktorý sa filtruje cez membránu. S predĺžením výkonu nesúhlasil ani jeden účastník. Čas zostal rovnaký, zvýšili sa prietok krvi a filtračná frakcia. [7]</p>
<p>Po úprave predpisu dosiahlo cieľ 71 z 86 účastníkov, po ďalších ôsmich týždňoch 66 z 83 hodnotených. Skúsenosť je užitočná pri rozhovore s pacientom, ktorý nechce stráviť v stredisku viac času. U časti pacientov možno zvýšiť konvekčný objem aj pri doterajšom trvaní dialýzy. Zo štúdie však nevyplýva, že po úspešnej úprave možno výkon ešte aj skrátiť. Autori sledovali dosiahnuteľnosť objemu a zvolili iný cieľ ako neskôr v štúdii CONVINCE. [7, 8]</p>
<p>V singapurskej retrospektívnej kohorte 1 404 dospelých analyzovali viac ako 291 000 výkonov z rokov 2019 až 2023. S dosiahnutím vyššieho konvekčného objemu súvisel väčší prietok krvi aj dlhšie trvanie výkonu. Približne 29 % variability dosiahnutého objemu pripísali autori faktorom súvisiacim so strediskom. Typ cievneho prístupu v ich modeli nepatril medzi štatisticky významné prediktory. [12]</p>
<p>Tento výsledok sa dá zladiť s pozorovaním, že pacienti s nižším objemom mali v prospektívnej štúdii častejšie centrálny venózny katéter. Typ cievneho prístupu a skutočný prietok krvi počas dialýzy poskytujú odlišnú informáciu. Singapurská analýza zahŕňala pacientov, ktorí sa už liečili HDF dlhšie ako tri mesiace. Nezachytáva teda všetky okolnosti, za ktorých sa lekár rozhodoval, či s HDF vôbec začne. [7, 10, 12]</p>
<h2>Čo možno pacientovi povedať o tolerancii liečby</h2>
<p>Lepšiu toleranciu odstraňovania tekutiny opisovali už autori z Giessenu. V neskorších prácach sa však hypotenzia počas dialýzy definovala rôzne. Niekde sa hodnotil pokles krvného tlaku, inde sa prihliadalo aj na príznaky. Pracovná skupina EuDial v metaanalýze troch štúdií nepreukázala štatisticky významný rozdiel vo výskyte intradialyzačnej hypotenzie medzi HDF a vysokopriepustnou hemodialýzou. Pacientovi s opakovanými hypotenziami preto nemožno sľúbiť, že po zmene metódy ťažkosti ustúpia. [2, 6, 10]</p>
<p>Aj hodnotenie bezpečnosti má svoje medze. V štúdii CONVINCE etická komisia schválila obmedzenie hlásenia nežiaducich udalostí na závažné udalosti súvisiace s primárnym a sekundárnymi ukazovateľmi. Z hlavnej publikácie preto nezískame úplný prehľad o menej závažných ťažkostiach pri jednotlivých výkonoch. [8]</p>
<p>Iný pohľad ponúkajú samotní pacienti. V štúdii CONVINCE hodnotili pred randomizáciou a potom každé tri mesiace osem oblastí kvality života súvisiacej so zdravím. Návratnosť dotazníkov dosiahla 84 %. V oboch skupinách sa hodnotenie časom zhoršovalo. V modeli, ktorý zohľadnil aj rozdiel v mortalite, sa pri HDF pomalšie zhoršovalo hodnotenie štyroch oblastí. Išlo o telesné a kognitívne funkcie, účasť na spoločenskom živote a vplyv bolesti na bežné činnosti. [13]</p>
<p>Pre rozhovor s pacientom je podstatný smer zmeny. Pomalšie zhoršovanie hodnotených schopností má iný význam ako ich zlepšenie po prechode na HDF. Navyše išlo o sekundárnu analýzu otvorenej štúdie. Pacienti vedeli, akú liečbu dostávajú, a sami hodnotili svoje schopnosti. Z ich odpovedí nemožno vyvodiť záver o výsledku objektívneho neuropsychologického vyšetrenia. [11, 13]</p>
<h2>Rozhodnutie pri ďalšom predpise</h2>
<p>Európsky konsenzus navrhuje pred dlhodobým rozhodnutím o metóde overiť, či pacient dokáže vysokoobjemovú HDF absolvovať a ako ju toleruje. Pracovná skupina výslovne uvádza, že jej stanovisko má pomôcť pri rozhodovaní. Neurčuje záväzný štandard pre každého pacienta. [10]</p>
<p>V dialyzačnom stredisku sa dá tento návrh uplatniť porovnaním záznamov z viacerých výkonov. Pri každom má zmysel porovnať predpísaný a skutočný čas, dosiahnutý prietok krvi, spôsob podania substitučného roztoku, jeho objem a čistú ultrafiltráciu. K tomu patrí priebeh krvného tlaku a opis ťažkostí pacientom. Ak niektoré výkony prebehli namiesto plánovanej HDF ako hemodialýza, pri hodnotení uskutočniteľnosti liečby ich treba započítať tiež. [7, 10, 11, 12]</p>
<p>Osobitnú opatrnosť si vyžaduje krehký pacient, ktorý opakovane nezvládne dokončiť plánovaný výkon. Samotný vek nám nepovie, či toleruje potrebný prietok a trvanie dialýzy. Ani neprítomnosť preukázaného rozdielu medzi vekovými podskupinami nerieši otázku, aký prínos má HDF pre človeka, ktorý by nesplnil podmienky zaradenia do štúdie. Do štúdie CONVINCE nezaraďovali ani pacientov, u ktorých sa v nasledujúcich šiestich mesiacoch očakávala transplantácia obličky od živého darcu. Výsledky sa týkajú udržiavacej dialýzy. Nemožno nimi zdôvodniť predpis kontinuálnej liečby pri akútnom poškodení obličiek ani rozhodnutie o začatí dialýzy pri pokročilej chronickej chorobe obličiek. [8, 9, 10, 11]</p>
<p>Ak pacient pri prechode na HDF žiada kratšiu dialýzu, treba s ním osobitne prebrať, čo by sa skrátením zmenilo pri odstraňovaní vody a čo pri očisťovaní krvi. Na posúdenie dlhodobej bezpečnosti kratšieho režimu by sme potrebovali priame porovnanie rôzne dlhých výkonov s vopred určenými klinickými ukazovateľmi. Výsledok štúdie CONVINCE podporuje voľbu vysokoobjemovej HDF u vhodne vybraných pacientov. Sám osebe však nie je dôvodom na skrátenie dialýzy. [8, 10, 11]</p>
<h2>Literatúra</h2>
<p><small><em>1. Volker Wizemann, Franz Techert, Faeq Husain‐Syed, Thiago Reis, Claudio Ronco. Hemodiafiltration at 50: The Giessen Origins and Five Decades of Technological Evolution. Artificial Organs. Online 16. 12. 2026. <a href="https://doi.org/10.1111/aor.70304" target="_blank" rel="noopener noreferrer">DOI 10.1111/aor.70304</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43199380/" target="_blank" rel="noopener noreferrer">PubMed 43199380</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/aor.70304" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>2. Heinrich‐Wolfgang Leber, Volker Wizemann, G. Goubeaud, Peter Rawer, Georg Schütterle. Hemodiafiltration: A New Alternative To Hemofiltration And Conventional Hemodialysis. Artificial Organs. 1978, 2, 150 až 153. <a href="https://doi.org/10.1111/j.1525-1594.1978.tb03444.x" target="_blank" rel="noopener noreferrer">DOI 10.1111/j.1525-1594.1978.tb03444.x</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/687172/" target="_blank" rel="noopener noreferrer">PubMed 687172</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/j.1525-1594.1978.tb03444.x" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>3. Heinrich‐W. Leber, Volker Wizemann, Franz Techert. Simultaneous hemofiltration/hemodialysis (HF/HD): short- and long-term tolerance. Introduction of a system for automatic fluid replacement. Artificial Organs. 1980, 4, 108 až 112. <a href="https://doi.org/10.1111/j.1525-1594.1980.tb03914.x" target="_blank" rel="noopener noreferrer">DOI 10.1111/j.1525-1594.1980.tb03914.x</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/7396762/" target="_blank" rel="noopener noreferrer">PubMed 7396762</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/j.1525-1594.1980.tb03914.x" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>4. V. Wizemann, C. Lotz, F. Techert, S. Uthoff. On-line haemodiafiltration versus low-flux haemodialysis. A prospective randomized study. Nephrology Dialysis Transplantation. 2000, 15 Suppl 1, 43 až 48. <a href="https://doi.org/10.1093/oxfordjournals.ndt.a027963" target="_blank" rel="noopener noreferrer">DOI 10.1093/oxfordjournals.ndt.a027963</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/10737166/" target="_blank" rel="noopener noreferrer">PubMed 10737166</a> · <a href="https://academic.oup.com/ndt/article-lookup/doi/10.1093/oxfordjournals.ndt.a027963" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>5. Muriel P.C. Grooteman, Marinus A. van den Dorpel, Michiel L. Bots, E. Lars Penne, Neelke C. van der Weerd, Albert H.A. Mazairac, Claire H. den Hoedt, Ingeborg van der Tweel, Renée Lévesque, Menso J. Nubé, Piet M. ter Wee, Peter J. Blankestijn, CONTRAST Investigators. Effect of Online Hemodiafiltration on All-Cause Mortality and Cardiovascular Outcomes. Journal of the American Society of Nephrology. 2012, 23, 1087 až 1096. <a href="https://doi.org/10.1681/asn.2011121140" target="_blank" rel="noopener noreferrer">DOI 10.1681/asn.2011121140</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/22539829/" target="_blank" rel="noopener noreferrer">PubMed 22539829</a> · <a href="https://www.ovid.com/00001751-201206000-00019" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>6. E. Ok, G. Asci, H. Toz, E. S. Ok, F. Kircelli, M. Yilmaz, E. Hur, M. S. Demirci, C. Demirci, S. Duman, A. Basci, S. M. Adam, I. O. Isik, M. Zengin, G. Suleymanlar, M. E. Yilmaz, M. Ozkahya, Turkish Online Haemodiafiltration Study. Mortality and cardiovascular events in online haemodiafiltration (OL-HDF) compared with high-flux dialysis: results from the Turkish OL-HDF Study. Nephrology Dialysis Transplantation. 2013, 28, 192 až 202. <a href="https://doi.org/10.1093/ndt/gfs407" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfs407</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/23229932/" target="_blank" rel="noopener noreferrer">PubMed 23229932</a> · <a href="https://academic.oup.com/ndt/article-lookup/doi/10.1093/ndt/gfs407" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>7. Camiel L M de Roij van Zuijdewijn, Isabelle Chapdelaine, Menso J Nubé, Peter J Blankestijn, Michiel L Bots, Constantijn J A M Konings, Ton K Kremer Hovinga, Femke M Molenaar, Neelke C van der Weerd, Muriel P C Grooteman. Achieving high convection volumes in postdilution online hemodiafiltration: a prospective multicenter study. Clinical Kidney Journal. 2017, 10, 804 až 812. <a href="https://doi.org/10.1093/ckj/sfw140" target="_blank" rel="noopener noreferrer">DOI 10.1093/ckj/sfw140</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/29225810/" target="_blank" rel="noopener noreferrer">PubMed 29225810</a> · <a href="https://academic.oup.com/ckj/article/10/6/804/2999358" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>8. Peter J. Blankestijn, Robin W.M. Vernooij, Carinna Hockham, Giovanni F.M. Strippoli, Bernard Canaud, Jörgen Hegbrant, Claudia Barth, Adrian Covic, Krister Cromm, Andrea Cucui, Andrew Davenport, Matthias Rose, Marietta Török, Mark Woodward, Michiel L. Bots, CONVINCE Scientific Committee Investigators. Effect of Hemodiafiltration or Hemodialysis on Mortality in Kidney Failure. New England Journal of Medicine. 2023, 389, 700 až 709. <a href="https://doi.org/10.1056/nejmoa2304820" target="_blank" rel="noopener noreferrer">DOI 10.1056/nejmoa2304820</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37326323/" target="_blank" rel="noopener noreferrer">PubMed 37326323</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2304820" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>9. Robin W M Vernooij, Carinna Hockham, Giovanni Strippoli, Suetonia Green, Jörgen Hegbrant, Andrew Davenport, Claudia Barth, Bernard Canaud, Mark Woodward, Peter J Blankestijn, Michiel L Bots, CONVINCE Scientific Committee, HDF Pooling Project Investigators. Haemodiafiltration versus haemodialysis for kidney failure: an individual patient data meta-analysis of randomised controlled trials. The Lancet. 2024, 404, 1742 až 1749. <a href="https://doi.org/10.1016/s0140-6736(24)01859-2" target="_blank" rel="noopener noreferrer">DOI 10.1016/s0140-6736(24)01859-2</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39489903/" target="_blank" rel="noopener noreferrer">PubMed 39489903</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0140673624018592" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>10. Yuri Battaglia, Rukshana Shroff, Björn Meijers, Ionut Nistor, Gaetano Alfano, Casper Franssen, Valerie Luyckx, Vassilios Liakopoulos, Alessandro Mantovani, Federica Baciga, Federica Caccia, Claudia Momentè, Andrew Davenport, Peter J Blankestijn, Adrian Covic, Christian Combe, Carlo Basile. Haemodiafiltration versus high-flux haemodialysis, a Consensus Statement from the EuDial Working Group of the ERA. Nephrology Dialysis Transplantation. 2025, 40, 1590 až 1614. <a href="https://doi.org/10.1093/ndt/gfaf024" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfaf024</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39914451/" target="_blank" rel="noopener noreferrer">PubMed 39914451</a> · <a href="https://academic.oup.com/ndt/article/40/8/1590/8003757" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>11. Peter J Blankestijn, Kathrin I Fischer, Claudia Barth, Krister Cromm, Bernard Canaud, Andrew Davenport, Diederick E Grobbee, Jörgen Hegbrant, Kit C Roes, Matthias Rose, Giovanni FM Strippoli, Robin WM Vernooij, Mark Woodward, G Ardine de Wit, Michiel L Bots. Benefits and harms of high-dose haemodiafiltration versus high-flux haemodialysis: the comparison of high-dose haemodiafiltration with high-flux haemodialysis (CONVINCE) trial protocol. BMJ Open. 2020, 10, e033228. <a href="https://doi.org/10.1136/bmjopen-2019-033228" target="_blank" rel="noopener noreferrer">DOI 10.1136/bmjopen-2019-033228</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32029487/" target="_blank" rel="noopener noreferrer">PubMed 32029487</a> · <a href="https://bmjopen.bmj.com/lookup/doi/10.1136/bmjopen-2019-033228" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>12. Cindy Chan, Sugandha Saxena, Yan Yi Cheung, Nandakumar Mooppil, Akira Wu, Luca Neri, Jeffrey L. Hymes, Franklin W. Maddux, Benjamin E. Hippen, Milind Nikam. Success in Achieving Relatively High Targeted Convection Volumes in Multi-Ethnic Individuals Receiving Hemodiafiltration in Singapore. Hemodialysis International. 2026, 30, 305 až 312. <a href="https://doi.org/10.1111/hdi.70061" target="_blank" rel="noopener noreferrer">DOI 10.1111/hdi.70061</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41714165/" target="_blank" rel="noopener noreferrer">PubMed 41714165</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/hdi.70061" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>13. Matthias Rose, Felix H. Fischer, Gregor Liegl, Giovanni F.M. Strippoli, Carina Hockham, Robin W.M. Vernooij, Claudia Barth, Bernard Canaud, Adrian Covic, Krister Cromm, Andrea M. Cucui, Andrew Davenport, Kathrin I. Fischer, Jörgen Hegbrant, Hanna Jaha, Anna Schappert, Marietta Török, Mark Woodward, Michiel L. Bots, Peter J. Blankestijn, CONVINCE Scientific Committee and CONVINCE Investigators. The CONVINCE randomized trial found positive effects on quality of life for patients with chronic kidney disease treated with hemodiafiltration. Kidney International. 2024, 106, 961 až 971. <a href="https://doi.org/10.1016/j.kint.2024.07.014" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2024.07.014</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39089577/" target="_blank" rel="noopener noreferrer">PubMed 39089577</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253824005349" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>14. Fergus J. Caskey, Sunita Procter, Stephanie J. MacNeill, Julia Wade, Jodi Taylor, Leila Rooshenas, Yumeng Liu, Ammar Annaw, Karen Alloway, Andrew Davenport, Albert Power, Ken Farrington, Sandip Mitra, David C. Wheeler, Kristian Law, Helen Lewis-White, Yoav Ben-Shlomo, Will Hollingworth, Jenny Donovan, J. Athene Lane. The high-volume haemodiafiltration vs high-flux haemodialysis registry trial (H4RT): a multi-centre, unblinded, randomised, parallel-group, superiority study to compare the effectiveness and cost-effectiveness of high-volume haemodiafiltration and high-flux haemodialysis in people with kidney failure on maintenance dialysis using linkage to routine healthcare databases for outcomes. Trials. 2022, 23, 532. <a href="https://doi.org/10.1186/s13063-022-06357-y" target="_blank" rel="noopener noreferrer">DOI 10.1186/s13063-022-06357-y</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35761367/" target="_blank" rel="noopener noreferrer">PubMed 35761367</a> · <a href="https://trialsjournal.biomedcentral.com/articles/10.1186/s13063-022-06357-y" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>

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
    'log_prefix' => 'add_hemodiafiltracia-giessen-patdesiat-rokov-trvanie-dialyzy_article',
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
