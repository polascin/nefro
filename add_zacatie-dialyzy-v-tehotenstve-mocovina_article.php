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
    'title'        => 'Začatie dialýzy v tehotenstve. Ako interpretovať koncentráciu močoviny',
    'slug'         => 'zacatie-dialyzy-v-tehotenstve-mocovina',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'U 19 žien, ktoré začali dialýzu počas tehotenstva, súvisela nižšia priemerná koncentrácia močoviny pred hemodialýzou s neskorším pôrodom. Z priemeru za celé obdobie liečby nemožno určiť, kedy dialýzu začať.',
    'content'      => <<<'HTML'
<p>V uruguajskej štúdii 19 žien, ktoré začali dialýzu počas tehotenstva, súvisela nižšia priemerná koncentrácia močoviny pred hemodialýzou s neskorším pôrodom. Pri 17 tehotenstvách, z ktorých sa narodili živé deti, dokázali autori podľa tohto priemeru spätne rozlíšiť všetky pôrody pred dovŕšením 34 týždňov gravidity od neskorších pôrodov. Pri rozhodovaní o prvej dialýze však tento údaj ešte nemohli poznať. Do priemeru zahrnuli odbery až do skončenia tehotenstva. [1]</p>
<p>U tehotnej ženy s pokročilou chronickou chorobou obličiek sa význam tohto vyšetrenia v priebehu liečby mení. Pred začatím dialýzy prispieva k rozhodnutiu, dokedy možno pokračovať v konzervatívnej liečbe. Po začatí dialýzy pomáha posúdiť, či pri zachovanej funkcii vlastných obličiek postačuje súčasný dialyzačný režim. Pre každé z týchto rozhodnutí máme iné podklady. [1, 2, 3, 11]</p>
<figure><img src="img/zacatie-dialyzy-v-tehotenstve-mocovina.png" alt="Svetlý obrys obličky medzi modrými a ružovými krivkami pripomínajúcimi siluetu tehotnej ženy." width="1600" height="1000"><figcaption>Ilustračná scéna. Ružová línia vedľa obličky pripomína obrys brucha tehotnej ženy.</figcaption></figure>
<h2>Kedy začať rozhovor o dialýze</h2>
<p>Ak má žena napriek liečbe hyperkaliémiu, acidózu alebo prevodnenie, prípadne ju uremické príznaky obmedzujú v bežnom živote, indikácia dialýzy môže vyplynúť už z jej zdravotného stavu. V tehotenstve sa však žena môže cítiť dobre, objem tekutín aj krvný tlak sa darí upraviť, ale funkcia obličiek sa zhoršuje. Obavy z nepriaznivého vplyvu urémie na plod môžu predchádzať ťažkostiam matky. [2, 11]</p>
<p>Podľa zdôvodnenia bodu 5.2.5 britského odporúčania z roku 2019 je pri zhoršovaní funkcie obličiek a vzostupe koncentrácie močoviny nad 15 mmol/l čas hovoriť so ženou o prínose, rizikách a praktickom zabezpečení dialýzy. Rozhovor má zahŕňať aj možnosť skoršieho pôrodu. Význam tejto alternatívy rastie, keď sa tehotenstvo blíži k 34. týždňu alebo už žena tento gestačný vek dosiahla. [2]</p>
<p>Autori navrhujú začať hemodialýzu pri koncentrácii močoviny 17 až 20 mmol/l za predpokladu, že riziká predčasného pôrodu prevažujú nad rizikami začatia dialýzy. Ide o slabé odporúčanie založené na dôkazoch veľmi nízkej kvality (2D). Časť podkladov pochádza z obdobia, keď boli možnosti pôrodníckej aj nefrologickej starostlivosti podstatne odlišné. Aj závery konferencie iniciatívy <em>Kidney Disease: Improving Global Outcomes</em> (KDIGO) uverejnené v roku 2025 ponechávajú otázku optimálnej koncentrácie močoviny na začatie dialýzy otvorenú. [2, 11]</p>
<p>Pri rovnakej koncentrácii močoviny sa preto môže postup líšiť podľa gestačného veku, rýchlosti zhoršovania funkcie obličiek, krvného tlaku, bilancie tekutín a ostatných laboratórnych výsledkov. Pôrodník dopĺňa informáciu o raste plodu a množstve plodovej vody. Pre rozhodovanie má význam aj to, ako sa tieto nálezy menia medzi kontrolami. Samotné prekročenie jednej hodnoty nevystihuje riziko ďalšieho pokračovania tehotenstva. [2, 11]</p>
<p>Funkciu obličiek počas gravidity hodnotíme podľa sérovej koncentrácie kreatinínu a jej vývoja. Bežné rovnice na odhad glomerulovej filtrácie nie sú v tehotenstve validované. Ak sa v štúdii uvádza ako vstupné kritérium odhadovaná glomerulová filtrácia, treba si všimnúť, z ktorého obdobia pochádza hodnota kreatinínu použitá na výpočet. [1, 2, 3]</p>
<h2>Skúsenosť jedného pracoviska v Montevideu</h2>
<p>Ricardo Silvariño a spoluautori retrospektívne vyhodnotili 19 po sebe nasledujúcich tehotenstiev u 19 žien, ktoré začali dialýzu v nemocnici Hospital de Clínicas v Montevideu od januára 2000 do decembra 2020. Pracovisko prijímalo ženy z celého Uruguaja. Na tomto pracovisku rozhodovali lekári o indikácii dialýzy, úpravách liečby aj o termíne pôrodu. [1]</p>
<p>Podmienkou zaradenia bola odhadovaná glomerulová filtrácia najviac 40 ml/min/1,73 m². Hoci ju lekári vypočítali pri prvej prenatálnej kontrole, použili poslednú dostupnú sérovú koncentráciu kreatinínu pred počatím. Zo súboru vylúčili ženy liečené pravidelnou dialýzou už pred otehotnením aj ženy, ktoré potrebovali dialýzu pre akútne poškodenie obličiek súvisiace s tehotenstvom. [1]</p>
<p>Zloženie súboru vymedzuje otázku, na ktorú štúdia dokáže odpovedať. Vieme, za akých okolností začali lekári dialyzovať týchto 19 žien a ako sa ich tehotenstvá skončili. Nevieme, koľko ďalších žien s porovnateľnou funkciou obličiek donosilo dieťa bez dialýzy ani koľko tehotenstiev sa skončilo ešte pred prípadnou indikáciou liečby. Z tejto série preto nemožno odhadnúť pravdepodobnosť, že konkrétna žena s takouto glomerulovou filtráciou bude počas gravidity potrebovať dialýzu. [1]</p>
<p>Liečbu začali pri priemernom gestačnom veku 18,8 ± 8,7 týždňa. U dvoch žien bolo rozhodujúcou indikáciou prevodnenie, ktoré sa nepodarilo zvládnuť konzervatívne. U ďalších 17 žien (89,5 %) pretrvávala azotémia aj po úprave zistiteľných reverzibilných príčin. Autori u nich vyžadovali najmenej tri po sebe nasledujúce merania s koncentráciou močovinového dusíka v krvi (<em>blood urea nitrogen</em>, BUN) aspoň 37,4 mg/dl. [1]</p>
<h2>Čo znamenajú hodnoty uvádzané v mg/dl</h2>
<p>V pôvodnej dokumentácii zaznamenávali v Montevideu hmotnostnú koncentráciu močoviny. Pri spracovaní údajov ju autori vydelili číslom 2,14 a výsledok uviedli ako BUN. Obe koncentrácie možno vyjadriť v mg/dl. Pri čítaní zahraničnej práce je preto rozhodujúce, či číslo vyjadruje hmotnosť celej molekuly močoviny alebo len dusíka, ktorý obsahuje. [1]</p>
<p>Podľa prepočtu v britskom odporúčaní zodpovedá BUN 35 mg/dl koncentrácii močoviny 12,5 mmol/l. Ak je BUN vyjadrený v mg/dl, koncentráciu močoviny v mmol/l dostaneme vydelením približne 2,8. Nasledujúce hodnoty v mmol/l sú zaokrúhlené prepočty z údajov uruguajskej štúdie. [1, 2]</p>
<ul>
<li><strong>Pri rozhodovaní o začatí dialýzy</strong> zodpovedala opakovane nameraná hodnota BUN 37,4 mg/dl koncentrácii močoviny približne 13,4 mmol/l.</li>
<li><strong>V čase začatia liečby</strong> bol priemerný BUN v celom súbore 51,4 ± 14,0 mg/dl, teda priemerná koncentrácia močoviny približne 18,4 mmol/l.</li>
<li><strong>Počas hemodialyzačnej liečby</strong> dosiahol priemerný BUN pred výkonom 24,6 ± 4,6 mg/dl, čo zodpovedá priemernej koncentrácii močoviny približne 8,8 mmol/l.</li>
<li><strong>Pri dodatočnom rozdelení súboru</strong> použili autori BUN 23,4 mg/dl, teda približne 8,4 mmol/l močoviny. V pôvodných laboratórnych záznamoch tejto hranici zodpovedalo 50 mg/dl močoviny. [1]</li>
</ul>
<p>Rozdiel medzi prvými dvoma údajmi vysvetľuje, prečo sa postup pracoviska nedá opísať vetou, že ženy začali dialýzu pri močovine 13,4 mmol/l. Táto hodnota bola dolnou hranicou opakovaných meraní pre jednu z indikácií. Skutočná koncentrácia pri prvom výkone mohla byť vyššia. Ani zhoda priemeru celého súboru s rozpätím v britskom odporúčaní nevypovedá o tom, koľko jednotlivých žien začalo liečbu v tomto rozpätí. [1, 2]</p>
<h2>Ako vznikol rozdiel takmer šiestich týždňov</h2>
<p>Pätnásť žien začalo liečbu hemodialýzou. Štyri začali peritoneálnou dialýzou, ktorú si zvolili vopred. Počas tehotenstva zle tolerovali objem dialyzačného roztoku v brušnej dutine a všetky prešli na hemodialýzu pred 20. týždňom. Ich skúsenosť poukazuje na možný praktický problém pri liečbe. Štyri prípady z prvých rokov sledovania neumožňujú porovnať bezpečnosť oboch metód. [1]</p>
<p>Do priemeru BUN zahrnuli autori odbery v strede týždňa pred hemodialýzou. U každej ženy mali údaje za viac ako 80 % týždňov hemodialyzačnej liečby. Obdobie peritoneálnej dialýzy do výpočtu nezahrnuli. Aj priemerný počet hodín liečby za týždeň sa vzťahoval len na obdobie hemodialýzy. Najmenej 20 hodín týždenne sa dialyzovalo 13 z 19 žien. [1]</p>
<p>Dve tehotenstvá sa skončili úmrtím plodu. Pri 17 tehotenstvách, z ktorých sa narodili živé deti, zistili autori silnú nepriamu koreláciu medzi priemerným BUN pred hemodialýzou a gestačným vekom pri pôrode. Pearsonov korelačný koeficient dosiahol -0,863 (95 % interval spoľahlivosti od -0,950 do -0,653, p &lt; 0,001). [1]</p>
<p>Keď zahrnuli aj obe úmrtia plodu, hodnotili gestačný vek pri skončení tehotenstva. Smer súvislosti sa zachoval, korelačný koeficient bol -0,704 (95 % interval spoľahlivosti od -0,878 do -0,367, p &lt; 0,001). Táto analýza ukazuje, do akej miery výsledok závisel od vylúčenia dvoch tehotenstiev. O vplyve dialyzačného režimu na riziko úmrtia plodu nevypovedá. [1]</p>
<p>Pri priemernej hodnote BUN pod 23,4 mg/dl dosiahlo všetkých deväť tehotenstiev so živonarodeným dieťaťom aspoň 34 týždňov. Pri priemere na tejto hranici alebo nad ňou sa všetkých osem živých detí narodilo skôr. Priemerný gestačný vek pri pôrode bol 35,4 ± 1,3 týždňa oproti 29,8 ± 1,9 týždňa. Rozdiel vypočítaný z publikovaných priemerov predstavuje 5,6 týždňa. [1]</p>
<p>V tabuľke venovanej dialyzačnej liečbe má skupina s vyšším BUN desať žien, v porovnaní gestačného veku pri pôrode osem. Rozdiel tvoria práve dve tehotenstvá, ktoré sa skončili úmrtím plodu. Pri hodnotení prognózy ženy, ktorá ešte len začína liečbu, by sme vopred nevedeli, do ktorého z týchto súborov bude patriť. [1]</p>
<h2>Prečo sa hranica 8,4 mmol/l nedá použiť ako liečebný cieľ</h2>
<p>Autori zvolili deliacu hodnotu až pri spracovaní výsledkov. To, ako presne rozlišuje skoršie a neskoršie pôrody, hodnotili v tom istom malom súbore. Porovnanie neupravili o ďalšie prognostické faktory. Rozdiel 100 percentuálnych bodov v podiele pôrodov po dosiahnutí 34 týždňov preto opisuje rozdelenie týchto 17 tehotenstiev. Pri nulovom podiele v porovnávanej skupine nemožno vyjadriť ich pomer konečným číslom. Interval spoľahlivosti pre rozdiel priemerov autori neuviedli. [1]</p>
<p>Pri interpretácii je ešte závažnejšie, že termín pôrodu určoval aj koniec obdobia, z ktorého sa priemer počítal. Ak žena porodila skoro, neskoršie odbery už nemohli do jej priemeru vstúpiť. Pri dlhšom tehotenstve mohol priemer zahŕňať aj obdobie po viacerých úpravách dialyzačného režimu. Ani takmer úplné záznamy zo všetkých týždňov liečby tento rozdiel neodstránia. [1]</p>
<p>Pre prax by bolo užitočné vedieť, či zvýšenie dávky dialýzy znižuje riziko predčasného pôrodu. Porovnať by sme museli ženy v rovnakom týždni gravidity, s podobnou reziduálnou funkciou obličiek a porovnateľným pôrodníckym nálezom. Potom by sme sledovali priebeh tehotenstva podľa toho, ako sa liečba zmenila. Zo spätne vypočítaných priemerov sa účinok takejto zmeny určiť nedá. [1, 3]</p>
<p>Koncentrácia močoviny odráža aj príjem bielkovín, mieru katabolizmu a vylučovanie močoviny vlastnými obličkami. Dve ženy s rovnakou koncentráciou pred výkonom tak môžu potrebovať rozdielny rozsah dialyzačnej liečby. Podľa účastníkov konferencie KDIGO možno reziduálnu funkciu posúdiť pomocou klírensu močoviny a kreatinínu z 24-hodinového zberu moču. Pri zmene koncentrácie močoviny je preto užitočné vedieť, čo sa v rovnakom období dialo s diurézou, výživou a celkovým stavom ženy. [5, 11]</p>
<h2>Čo ukázali staršie práce o močovine</h2>
<p>Asamiya a spoluautori sledovali 28 tehotných žien liečených hemodialýzou. Biochemické údaje od 12. týždňa do pôrodu analyzovali pri 20 tehotenstvách. Vyšší BUN súvisel s nižšou pôrodnou hmotnosťou a nižším gestačným vekom pri pôrode. Pôrodnej hmotnosti aspoň 1 500 g alebo gestačnému veku aspoň 32 týždňov v ich súbore zodpovedal BUN približne 48 až 49 mg/dl alebo menej. Už v tejto práci autori ponechali otvorenú otázku, či nižší BUN priamo prispel k priaznivejšiemu výsledku. [4]</p>
<p>V brazílskej štúdii 93 tehotenstiev hodnotili Luders a spoluautori iný výsledok. Do zloženého ukazovateľa zahrnuli perinatálne úmrtie a extrémne predčasný pôrod. V metodike definovali extrémne predčasný pôrod ako narodenie živého dieťaťa pred 30. týždňom. V záhlaví tabuľky 1 uviedli hranicu ≤ 30 týždňov. Zaznamenali 17 takýchto príhod. Pri 15 z nich dosahoval priemerný BUN v strede týždňa aspoň 35 mg/dl. V porovnaní s nižšími hodnotami bol pomer šancí na nepriaznivý výsledok 6,4 (95 % interval spoľahlivosti od 1,4 do 30,0). [5]</p>
<p>Široký interval spoľahlivosti ukazuje, ako nepresne možno z týchto údajov odhadnúť veľkosť súvislosti. Aj schopnosť samotného BUN rozlíšiť tehotenstvá s nepriaznivým výsledkom od ostatných bola obmedzená. Plocha pod krivkou vyjadrujúcou vzťah medzi citlivosťou a podielom falošne pozitívnych výsledkov dosiahla 0,69 (95 % interval spoľahlivosti od 0,57 do 0,81). Pri hodnotení hmotnosti plodu sa aj po zohľadnení ďalších premenných uplatnila popri BUN reziduálna diuréza. [5]</p>
<p>BUN 35 mg/dl zodpovedá približne 12,5 mmol/l močoviny. Britské odporúčanie v bode 5.2.3 navrhuje pri predpisovaní hemodialýzy počas tehotenstva zohľadniť reziduálnu funkciu obličiek a usilovať sa o koncentráciu močoviny pred výkonom pod 12,5 mmol/l (2C). Týka sa už prebiehajúcej hemodialýzy. Brazílska a uruguajská práca sledovali odlišné výsledky a ani jedna priamo neporovnávala liečbu vedenú k dvom rôznym cieľovým koncentráciám. [1, 2, 5]</p>
<h2>Intenzita dialýzy u žien liečených pred počatím a počas gravidity</h2>
<p>Pri porovnaní 22 tehotenstiev v Toronte so 70 tehotenstvami v americkom registri zistila Michelle A. Hladunewich so spoluautormi výrazný rozdiel u žien liečených dialýzou už pred počatím. Pri intenzívnejšom režime v Toronte bol medián gestačného veku pri pôrode 36 týždňov oproti 27 týždňom v americkom súbore. Kanadský súbor zahŕňal tehotenstvá z rokov 2000 až 2013, americký z rokov 1990 až 2011. Pracoviská sa teda líšili aj obdobím sledovania. Výsledok u žien dlhodobo liečených dialýzou nemožno bez výhrad preniesť na ženy, ktoré začínajú liečbu počas gravidity. [2, 6]</p>
<p>Aj metaregresia Piccoliovej a spoluautorov zistila v sériách žien liečených hemodialýzou vzťah medzi týždenným počtom hodín liečby a výskytom predčasných pôrodov. Vzťah medzi priemermi jednotlivých súborov však neudáva, o koľko sa zmení riziko u konkrétnej ženy po pridaní hodín dialýzy. Novší systematický prehľad zahŕňal 14 observačných štúdií, z nich deväť retrospektívnych. Porovnanie sťažovali aj rozdiely v definíciách sledovaných výsledkov. [7, 8]</p>
<p>Začatie dialýzy počas tehotenstva priamo skúmala medzinárodná retrospektívna štúdia, do ktorej Jennifer Yo a jej spoluautori zaradili 169 tehotenstiev u 149 žien. Podmienkou bola odhadovaná glomerulová filtrácia v priebehu 12 mesiacov pred počatím pod 30 ml/min/1,73 m² alebo sérová koncentrácia kreatinínu pri prvom meraní počas gravidity aspoň 150 µmol/l. Dialýzu začali pri 79 tehotenstvách (46,7 %). Medián gestačného veku pri začatí bol 21,4 týždňa, medzikvartilové rozpätie od 13,3 do 25,0 týždňa. [3]</p>
<p>Nepriaznivé výsledky u matiek a plodov boli častejšie v skupine, v ktorej ženy začali dialýzu. Pri porovnaní treba rátať so skreslením vyplývajúcim zo samotnej indikácie liečby. Závažnejší stav môže súčasne viesť k začatiu dialýzy aj k skoršiemu pôrodu. Autori nezistili štatisticky významnú súvislosť medzi týždenným počtom hodín dialýzy a nepriaznivými výsledkami. Z toho nemožno usúdiť, že kratší a dlhší režim sú rovnocenné. [3]</p>
<p>Výsledky týchto prác sa dajú zosúladiť, ak rozlíšime, čo sa v nich porovnávalo. Počet hodín vyjadruje čas, ktorý žena strávila na hemodialýze. Priemerná koncentrácia močoviny počas liečby zahŕňa aj príspevok vlastných obličiek. Zachovaná reziduálna funkcia by mohla vysvetliť časť rozdielu medzi ženami, ktoré začínajú dialýzu počas tehotenstva, a ženami dlhodobo závislými od dialýzy. Rozsah tohto vplyvu uruguajská práca neurčila. [1, 3, 6, 11]</p>
<h2>Čo pripraviť ešte pred prvým výkonom</h2>
<p>Pri zhoršovaní funkcie obličiek má zmysel prebrať so ženou aj voľbu cievneho prístupu. Z 23 žien v medzinárodnej observačnej štúdii začalo počas gravidity hemodialýzu 20 a u troch sa jej začatie plánovalo. Z desiatich artériovenóznych fistúl vytvorených počas tehotenstva sa šesť podarilo použiť ešte v gravidite, dve zostali nepoužité a dve primárne zlyhali. Štyri ženy napriek vytvoreniu fistuly potrebovali pri začatí liečby katéter. [9]</p>
<p>Pre prax z toho vyplýva potreba odlíšiť prístup použiteľný pri najbližšom výkone od prístupu, ktorý môže žena potrebovať po pôrode. Pri úvahe o vytvorení fistuly zaváži predpokladaný čas do prvej dialýzy, miestne skúsenosti aj to, akému prístupu dáva žena prednosť. Malý počet sledovaných žien a rozdielny postup pracovísk neumožňujú vyhlásiť jeden prístup za bezpečnejší. [1, 9]</p>
<p>U žien, ktoré začínajú hemodialýzu počas gravidity, britská pracovná skupina v zdôvodnení odporúčania uprednostňuje pozvoľný začiatok s následnou úpravou liečby podľa biochemických výsledkov a stavu matky a plodu. Pri kontrole predpisu je užitočné zaznamenať aj deň odberu vo vzťahu k dialyzačnému režimu. Izolovanú hodnotu po inom intervale medzi výkonmi nemožno bez ďalšieho porovnávať s priemerom z pravidelných odberov v strede týždňa. [1, 2, 5]</p>
<p>Predĺženie času dialýzy a zvýšenie objemu ultrafiltrácie sú dve rozdielne úpravy predpisu. Aj keď chceme zlepšiť odstraňovanie močoviny, o objeme tekutiny, ktorý treba pri výkone odstrániť, rozhodujeme podľa aktuálneho stavu ženy. V priebehu tehotenstva sa mení aj jej telesná hmotnosť. Ak by sme počas celej gravidity ponechali pôvodnú cieľovú hmotnosť po dialýze, aj fyziologický prírastok by sme mohli mylne pokladať za nadbytok tekutiny. [2]</p>
<p>V zdôvodnení britského odporúčania sa preto uvádza, že cieľ ultrafiltrácie má lekár klinicky prehodnotiť aspoň raz týždenne. Ide o odborný konsenzus. Pri dlhých a častých výkonoch autori odporúčajú sledovať elektrolyty vrátane horčíka a hodnotiť kalciovo-fosfátovú rovnováhu v intervaloch jedného až dvoch týždňov. Podľa výsledkov môže byť potrebná aj zmena zloženia dialyzačného roztoku. Súčasťou starostlivosti je posúdenie výživy a individuálna konzultácia o stravovaní. [2]</p>
<p>Práve pri poklese močoviny sa oplatí vrátiť k údajom o výžive. Ak žena v posledných týždňoch jedla menej a znížil sa aj príjem bielkovín, samotný pokles koncentrácie močoviny by mohol vyvolať mylný dojem, že sa zlepšila účinnosť dialýzy. Pokles pri nezmenenom predpise je v takejto situácii dôvodom objasniť príčinu zmeny ešte pred ďalšou úpravou liečby. [2, 11]</p>
<p>V Montevideu malo počas hemodialýzy hypotenziu 8 z 19 žien. U 16 žien zaznamenali počas gravidity niektorú z foriem hypertenzie. Z nich 14 malo chronickú artériovú hypertenziu už pred otehotnením. Preeklampsia alebo eklampsia sa vyskytla u siedmich žien, u šiestich z nich sa rozvinula pri už prítomnej chronickej hypertenzii. Reštrikciu rastu plodu zaznamenali pri 12 tehotenstvách. Tieto skupiny sa prekrývajú. Z údajov nemožno určiť, či by zmena intenzity dialýzy výskyt komplikácií znížila. [1]</p>
<h2>O čom hovoriť so ženou pred pôrodom a po ňom</h2>
<p>Pri rozhovore o pravdepodobnosti narodenia živého dieťaťa záleží aj na tom, v ktorom týždni sa rozhovor odohráva. V austrálskom a novozélandskom registri sledovali 77 tehotenstiev u 73 žien. Po vylúčení elektívnych ukončení bol podiel živonarodených detí pri počatí pred začatím dialýzy 91 % oproti 63 % pri počatí počas pravidelnej dialyzačnej liečby. Rozdiel súvisel najmä so skorými stratami tehotenstva v druhej skupine. Pri obmedzení na tehotenstvá, ktoré dosiahli aspoň 20 týždňov, boli príslušné podiely 91 % a 76 % (p = 0,28). [10]</p>
<p>Žena, ktorá už tento gestačný vek dosiahla, má časť obdobia spojeného s rizikom straty tehotenstva za sebou. Pri vysvetľovaní jej vyhliadok má preto väčšiu výpovednú hodnotu údaj o tehotenstvách, ktoré pokračovali aspoň tak dlho ako jej vlastné. Ani takto vybraná skupina však nezohľadňuje jej aktuálny krvný tlak, vývoj funkcie obličiek a rast plodu. [2, 10, 11]</p>
<p>Ďalšia otázka sa týka pokračovania dialýzy po pôrode. Podľa uruguajského dialyzačného registra bolo 12 mesiacov po skončení tehotenstva v pravidelnom dialyzačnom programe 15 z 19 žien (78,9 %). Štyri mali dostatočnú funkciu vlastných obličiek na to, aby sa v tom čase zaobišli bez dialýzy. Ide o stav po roku. Laboratórne hodnoty, ktoré autori uvádzajú v tej istej tabuľke, pochádzajú z obdobia do prepustenia z nemocnice. [1]</p>
<p>Pre plánovanie ďalšej starostlivosti je toto časové rozlíšenie podstatné. Ešte pred pôrodom možno so ženou prebrať aj možnosť dlhodobej dialýzy a pripraviť jej pokračovanie. Po skončení tehotenstva treba znovu posúdiť, či funkcia vlastných obličiek postačuje na zvládnutie objemovej a metabolickej záťaže. Dôvod, pre ktorý sa lekári rozhodli začať dialýzu počas gravidity v záujme ochrany plodu, už vtedy pominul. Pokročilá chronická choroba obličiek, s ktorou žena do tehotenstva vstupovala, si vyžaduje samostatné posúdenie. [1, 2, 11]</p>
<h2>Literatúra</h2>
<ol>
<li><p><small><em>Ricardo Silvariño, Maria Pia Figueroa, Lucia Diz, Valentina Zubiaurre, Paula Parnizari, Paula Oholeguy, Cecilia Baccino, Sofía San Román, Oscar Noboa. Dialysis initiation during pregnancy in women with advanced chronic kidney disease. Front Nephrol. 2026, 6, 2032006. <a href="https://doi.org/10.3389/fneph.2026.2032006" target="_blank" rel="noopener noreferrer">DOI 10.3389/fneph.2026.2032006</a> <a href="https://pubmed.ncbi.nlm.nih.gov/43246278/" target="_blank" rel="noopener noreferrer">PubMed 43246278</a> <a href="https://www.frontiersin.org/articles/10.3389/fneph.2026.2032006/full" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p></li>
<li><p><small><em>Kate Wiles, Lucy Chappell, Katherine Clark, Louise Elman, Matt Hall, Liz Lightstone, Germin Mohamed, Durba Mukherjee, Catherine Nelson-Piercy, Philip Webster, Rebecca Whybrow, Kate Bramham. Clinical practice guideline on pregnancy and renal disease. BMC Nephrol. 2019, 20(1), 401. <a href="https://doi.org/10.1186/s12882-019-1560-2" target="_blank" rel="noopener noreferrer">DOI 10.1186/s12882-019-1560-2</a> <a href="https://pubmed.ncbi.nlm.nih.gov/31672135/" target="_blank" rel="noopener noreferrer">PubMed 31672135</a> <a href="https://bmcnephrol.biomedcentral.com/articles/10.1186/s12882-019-1560-2" target="_blank" rel="noopener noreferrer">Vydavateľ</a> <a href="https://ukkidney.org/sites/default/files/FINAL-Pregnancy-Guideline-September-2019.pdf" target="_blank" rel="noopener noreferrer">Úplné odporúčanie</a></em></small></p></li>
<li><p><small><em>Jennifer H. Yo, Alejandra Orozco-Guillén, Dominique S. Genest, Giorgina B. Piccoli, Gianfranca Cabiddu, Rossella Attini, Tiina Podymow, Margarita Ibarra-Hernandez, Kate Wiles, Kate Bramham, Shilpanjali Jesudason, Michelle A. Hladunewich. A Multinational Cohort Study of Dialysis Initiation During Pregnancy. Kidney Int Rep. 2025, 10(7), 2202 až 2212. <a href="https://doi.org/10.1016/j.ekir.2025.03.057" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2025.03.057</a> <a href="https://pubmed.ncbi.nlm.nih.gov/40677311/" target="_blank" rel="noopener noreferrer">PubMed 40677311</a> <a href="https://linkinghub.elsevier.com/retrieve/pii/S2468024925002001" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p></li>
<li><p><small><em>Yukari Asamiya, Shigeru Otsubo, Yoshio Matsuda, Naoki Kimata, Kan Kikuchi, Naoko Miwa, Keiko Uchida, Michio Mineshima, Minoru Mitani, Hiroaki Ohta, Kosaku Nitta, Takashi Akiba. The importance of low blood urea nitrogen levels in pregnant patients undergoing hemodialysis to optimize birth weight and gestational age. Kidney Int. 2009, 75(11), 1217 až 1222. <a href="https://doi.org/10.1038/ki.2009.48" target="_blank" rel="noopener noreferrer">DOI 10.1038/ki.2009.48</a> <a href="https://pubmed.ncbi.nlm.nih.gov/19242506/" target="_blank" rel="noopener noreferrer">PubMed 19242506</a> <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253815535904" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p></li>
<li><p><small><em>Claudio Luders, Silvia Maria Titan, Soubhi Kahhale, Rossana Pulcineli Francisco, Marcelo Zugaib. Risk Factors for Adverse Fetal Outcome in Hemodialysis Pregnant Women. Kidney Int Rep. 2018, 3(5), 1077 až 1088. <a href="https://doi.org/10.1016/j.ekir.2018.04.013" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2018.04.013</a> <a href="https://pubmed.ncbi.nlm.nih.gov/30197974/" target="_blank" rel="noopener noreferrer">PubMed 30197974</a> <a href="https://linkinghub.elsevier.com/retrieve/pii/S2468024918301086" target="_blank" rel="noopener noreferrer">Vydavateľ</a> <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC6127404/" target="_blank" rel="noopener noreferrer">Plný text</a></em></small></p></li>
<li><p><small><em>Michelle A. Hladunewich, Susan Hou, Ayodele Odutayo, Tom Cornelis, Andreas Pierratos, Marc Goldstein, Karthik Tennankore, Johannes Keunen, Dini Hui, Christopher T. Chan. Intensive Hemodialysis Associates with Improved Pregnancy Outcomes: A Canadian and United States Cohort Comparison. J Am Soc Nephrol. 2014, 25(5), 1103 až 1109. <a href="https://doi.org/10.1681/asn.2013080825" target="_blank" rel="noopener noreferrer">DOI 10.1681/asn.2013080825</a> <a href="https://pubmed.ncbi.nlm.nih.gov/24525032/" target="_blank" rel="noopener noreferrer">PubMed 24525032</a> <a href="https://www.ovid.com/00001751-201405000-00029" target="_blank" rel="noopener noreferrer">Vydavateľ</a> <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC4005313/" target="_blank" rel="noopener noreferrer">Plný text</a></em></small></p></li>
<li><p><small><em>Giorgina Barbara Piccoli, Fosca Minelli, Elisabetta Versino, Gianfranca Cabiddu, Rossella Attini, Federica Neve Vigotti, Alessandro Rolfo, Domenica Giuffrida, Nicoletta Colombi, Antonello Pani, Tullia Todros. Pregnancy in dialysis patients in the new millennium: a systematic review and meta-regression analysis correlating dialysis schedules and pregnancy outcomes. Nephrol Dial Transplant. 2016, 31(11), 1915 až 1934. <a href="https://doi.org/10.1093/ndt/gfv395" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfv395</a> <a href="https://pubmed.ncbi.nlm.nih.gov/26614270/" target="_blank" rel="noopener noreferrer">PubMed 26614270</a> <a href="https://academic.oup.com/ndt/article-lookup/doi/10.1093/ndt/gfv395" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p></li>
<li><p><small><em>Hayet Baouche, Jean-Philippe Jais, Samy Meriem, Mimi Kareche, Olivier Moranne, Cécile Vigneau, Cécile Couchoud. Pregnancy in women on chronic dialysis in the last decade (2010-2020): a systematic review. Clin Kidney J. 2023, 16(1), 138 až 150. <a href="https://doi.org/10.1093/ckj/sfac204" target="_blank" rel="noopener noreferrer">DOI 10.1093/ckj/sfac204</a> <a href="https://pubmed.ncbi.nlm.nih.gov/36726433/" target="_blank" rel="noopener noreferrer">PubMed 36726433</a> <a href="https://academic.oup.com/ckj/article/16/1/138/6696399" target="_blank" rel="noopener noreferrer">Vydavateľ</a> <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC9871848/" target="_blank" rel="noopener noreferrer">Plný text</a></em></small></p></li>
<li><p><small><em>Shilpanjali Jesudason, Erandi Hewawasam, Brona Moloney, Rachel Tan, Joule Li, Hannah Blakey, Kate Bramham, Matthew Hall, Rajiv Juneja, Elizabeth Jarvis, Liz Lightstone, Graham Lipkin, Michelle A. Hladunewich. Comparison of catheters or new arteriovenous fistulas for commencement of haemodialysis in pregnant women with chronic kidney disease: an international observational study. J Nephrol. 2022, 35(6), 1689 až 1698. <a href="https://doi.org/10.1007/s40620-022-01288-y" target="_blank" rel="noopener noreferrer">DOI 10.1007/s40620-022-01288-y</a> <a href="https://pubmed.ncbi.nlm.nih.gov/35347647/" target="_blank" rel="noopener noreferrer">PubMed 35347647</a> <a href="https://academic.oup.com/joneph/article/35/6/1689/8325704" target="_blank" rel="noopener noreferrer">Vydavateľ</a> <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC9300570/" target="_blank" rel="noopener noreferrer">Plný text</a></em></small></p></li>
<li><p><small><em>Shilpanjali Jesudason, Blair S. Grace, Stephen P. McDonald. Pregnancy Outcomes According to Dialysis Commencing Before or After Conception in Women with ESRD. Clin J Am Soc Nephrol. 2014, 9(1), 143 až 149. <a href="https://doi.org/10.2215/cjn.03560413" target="_blank" rel="noopener noreferrer">DOI 10.2215/cjn.03560413</a> <a href="https://pubmed.ncbi.nlm.nih.gov/24235285/" target="_blank" rel="noopener noreferrer">PubMed 24235285</a> <a href="https://www.ovid.com/01277230-201401000-00020" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p></li>
<li><p><small><em>Giorgina Barbara Piccoli, Sofia B. Ahmed, Fadi Fakhouri, Vesna D. Garovic, Michelle A. Hladunewich, Shilpanjali Jesudason, Jai Prakash, Angela C. Webster, Elena Zakharova, Michael Cheung, Jennifer M. King, Michel Jadoul, Wolfgang C. Winkelmayer, Christina M. Wyatt, Conference Participants. Women and kidney health: conclusions from a Kidney Disease: Improving Global Outcomes (KDIGO) Controversies Conference. Kidney Int. 2025, 108(3), 355 až 379. <a href="https://doi.org/10.1016/j.kint.2025.02.021" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2025.02.021</a> <a href="https://pubmed.ncbi.nlm.nih.gov/40439632/" target="_blank" rel="noopener noreferrer">PubMed 40439632</a> <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253825002467" target="_blank" rel="noopener noreferrer">Vydavateľ</a> <a href="https://kdigo.org/wp-content/uploads/2025/12/KDIGO-2025-Women-and-Kidney-Health-Conference-Report_Final.pdf" target="_blank" rel="noopener noreferrer">Správa KDIGO</a></em></small></p></li>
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
    'log_prefix' => 'add_zacatie-dialyzy-v-tehotenstve-mocovina_article',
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
