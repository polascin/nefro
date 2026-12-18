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
    'title'        => 'Vonkajšia opora VasQ pri distálnej radiocefalickej fistule: randomizovaná štúdia bez preukázaného prínosu',
    'slug'         => 'vasq-externa-opora-distalna-radiocefalicka-fistula',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'V randomizovanej štúdii so 70 pacientmi dozrelo po 12 mesiacoch 88,2 % distálnych radiocefalických fistúl s oporou VasQ a 83,3 % bez nej (p = 0,28). Prínos pre dozrievanie ani priechodnosť sa nepreukázal.',
    'content'      => <<<'HTML'
<p>Randomizovaná štúdia z barcelonskej Hospital Clínic nepreukázala, že vonkajšia opora anastomózy VasQ zlepší dozrievanie distálnej radiocefalickej arteriovenóznej fistuly. Po 12 mesiacoch dozrelo podľa odhadu Kaplana a Meiera 88,2 % fistúl v skupine s pomôckou a 83,3 % pri štandardnej operácii (p = 0,28). Primárna priechodnosť bola 71,2 % oproti 58,6 % (p = 0,21). Rozdiely mali priaznivý smer, ale štúdia so 70 pacientmi nemala dosť sily, aby ich potvrdila alebo vylúčila.</p>
<p>Výsledok je dôležitý preto, že doterajšie priaznivé údaje o pomôcke VasQ pochádzali najmä z jednoramenných a retrospektívnych súborov, z malej randomizovanej štúdie pri brachiocefalickej fistule a zo štúdií, na ktorých sa podieľal výrobca. Pri distálnej fistule na predlaktí, ktorá je pre mnohých chirurgov prvou voľbou, chýbalo randomizované porovnanie. Nová štúdia túto medzeru čiastočne zapĺňa a zároveň ukazuje, aký veľký by musel byť ďalší pokus, aby dal jednoznačnú odpoveď.</p>
<figure>
<img src="img/vasq-externa-opora-distalna-radiocefalicka-fistula.png" alt="Ilustračná scéna predlaktia so zvýrazneným spojením tepny a žily v oblasti zápästia, obopnutým jemnou kovovou mriežkou." width="1600" height="1000">
<figcaption>
Ilustračná poloschematická scéna radiocefalickej arteriovenóznej anastomózy s vonkajšou oporou. Nejde o snímku konkrétneho pacienta ani presné zobrazenie výrobku.
</figcaption>
</figure>
<h2>Prečo distálna fistula zlyháva</h2>
<p>Natívna arteriovenózna fistula (AVF) zostáva pre väčšinu pacientov liečených hemodialýzou prístupom s najmenším rizikom infekcie a s najdlhšou životnosťou, ak dozreje a dá sa spoľahlivo punktovať. Distálna radiocefalická fistula pri zápästí má navyše tú výhodu, že ponecháva proximálne cievy pre ďalší prístup. Jej slabinou je primárne zlyhanie. Systematický prehľad Ahmeda Al-Jaishiho a spoluautorov, ktorý zahrnul 62 kohort s 12 383 pacientmi, odhadol podiel primárneho zlyhania AVF na 23 % (95 % interval spoľahlivosti 18 až 28 %). Primárna priechodnosť po roku dosiahla 60 % a sekundárna 71 %. Metaregresia naznačila, že v štúdiách s novším náborom bola primárna priechodnosť nižšia. Odhad zahŕňa rôzne lokalizácie fistuly a rôzne definície zlyhania, preto ho treba chápať ako orientačný. [7]</p>
<p>Za skorým zlyhaním distálnej fistuly stojí najčastejšie stenóza v jukstaanastomotickom úseku žily, teda v niekoľkých centimetroch za spojením tepny a žily. Žila, ktorá sa po vytvorení anastomózy ocitne v arteriálnom tlaku a prietoku, sa musí rozšíriť a jej stena zhrubnúť. V mieste ohybu a pri anastomóze vzniká turbulentné prúdenie s oscilujúcim šmykovým napätím. Tento hemodynamický profil sa spája s proliferáciou buniek hladkého svalstva a s neointimálnou hyperpláziou. Chirurgická manipulácia, mobilizácia žily a jej rotácia alebo napätie pri šití tento proces ďalej zosilňujú.</p>
<p>Pomôcka VasQ je nitinolová vonkajšia opora, ktorá sa pri operácii nasadí na anastomózu a priľahlý úsek žily. Má udržať stály uhol a geometriu spojenia a obmedziť radiálne rozťahovanie žilovej steny tesne za anastomózou. Autori prvej randomizovanej štúdie predpokladali, že stabilizácia geometrie zníži turbulentné prúdenie a tým aj neointimálnu hyperpláziu. Ide o mechanistický predpoklad, ktorý dáva zmysel, ale klinicky ho treba doložiť výsledkami, nie priemermi ciev. [2]</p>
<h2>Čo doteraz ukázali štúdie</h2>
<p>Nikolaos Karydis a spoluautori randomizovali 40 pacientov s plánovanou brachiocefalickou fistulou v štyroch centrách vo Veľkej Británii a v Izraeli. Primárnym ukazovateľom bola bezpečnosť, teda závažné nežiaduce udalosti súvisiace s pomôckou, a tie sa nevyskytli. Dozretie po troch mesiacoch dosiahlo 85 % pacientov s pomôckou a 80 % kontrol, primárna priechodnosť po šiestich mesiacoch bola 80 % oproti 66 %. Ani jeden rozdiel nebol štatisticky významný. Pri pomôcke boli väčšie priemery žily po troch aj šiestich mesiacoch a vyššia funkčná priechodnosť po šiestich mesiacoch (100 % oproti 56 %, p = 0,01). Funkčnú priechodnosť však bolo možné hodnotiť iba u pacientov, ktorí už boli na dialýze, a štúdiu financoval výrobca pomôcky. Autori sami uviedli malý súbor a obmedzenú silu pre sekundárne ukazovatele. [2]</p>
<p>Americká registračná štúdia, ktorú publikovali Ellen Dillavou a spoluautori, bola jednoramenná. Pomôcku implantovali 144 pacientom v 16 centrách, z toho 129 pri brachiocefalickej a 15 pri radiocefalickej fistule. Primárna priechodnosť po šiestich mesiacoch dosiahla 66 % a prekročila vopred stanovený výkonnostný cieľ 55 % odvodený z literatúry. Fyziologické dozretie dosiahlo 92,4 % pacientov, steal syndróm sa vyskytol u 2,1 % a infekcia u 0,7 %. Kumulatívna priechodnosť po dvoch rokoch bola 76,6 % (95 % interval spoľahlivosti 67,9 až 83,4 %). Porovnanie s výkonnostným cieľom z literatúry nenahrádza súbežnú kontrolnú skupinu, pretože do štúdie vstúpili vybraní pacienti s presne vymedzenými rozmermi ciev. Radiocefalických fistúl bolo v súbore iba 15. [3]</p>
<p>Európska multicentrická retrospektívna séria, ktorú publikovali Robert Shahverdyan, Paola Tabbi a Gaspar Mestres, prvý autor novej randomizovanej štúdie, zahrnula 51 fistúl s pomôckou, z toho 36 radiocefalických. Dozretie dosiahlo 91 % pacientov a primárna priechodnosť bola 77 % po 6, 12 aj 18 mesiacoch. V jednocentrovej retrospektívnej analýze Shahverdyana a Hussaina s 394 fistulami dozrelo do štyroch týždňov 81,9 % radiocefalických fistúl s pomôckou a 69,7 % fistúl v anatomickej tabatierke (p = 0,009). Päťročná primárna, asistovaná primárna ani sekundárna priechodnosť sa nelíšila. Porovnanie s fistulou v tabatierke však nie je porovnaním s rovnakou operáciou bez pomôcky a výber techniky nebol náhodný. [4, 5]</p>
<p>Jednoramenná metaanalýza, ktorú publikovali Xuanwei Li a spoluautori, spojila šesť štúdií so 146 pacientmi. Odhad primárnej priechodnosti po šiestich mesiacoch bol 76,4 % a sekundárnej 76,5 %. Takýto súhrnný podiel bez kontrolnej skupiny opisuje, čo sa stalo s fistulami s pomôckou vo vybraných súboroch. Neodpovedá na otázku, o koľko lepšie by dopadli tie isté fistuly bez nej. Práve preto mala randomizovaná štúdia pri distálnej radiocefalickej fistule taký význam. [6]</p>
<h2>Ako bola štúdia navrhnutá</h2>
<p>Gaspar Mestres a spoluautori z cievnej chirurgie a z jednotky cievnych prístupov nefrologickej kliniky Hospital Clínic v Barcelone zaradili v období od februára 2023 do apríla 2025 pacientov, ktorí potrebovali primárnu distálnu radiocefalickú fistulu. Štúdia bola prospektívna, jednocentrová a zaregistrovaná v britskom registri ISRCTN pod číslom ISRCTN17794752. Sedemdesiat pacientov rozdelili v pomere 1 : 1 na štandardné vytvorenie fistuly (36 pacientov) alebo na vytvorenie fistuly s pomôckou VasQ (34 pacientov). [1]</p>
<p>Primárnym ukazovateľom bolo dozretie fistuly, hodnotené klinicky aj ultrazvukom. Sekundárne ukazovatele zahŕňali primárnu, asistovanú primárnu a sekundárnu priechodnosť a funkčnosť, teda použiteľnosť fistuly na dialýzu. Pacientov sledovali klinicky a ultrazvukom po 1, 3, 6 a 12 mesiacoch. Výsledky porovnali Kaplanovou a Meierovou metódou a log-rank testom. Analýza prebehla podľa pôvodného pridelenia. U štyroch pacientov pridelených do skupiny VasQ chirurg pre nález počas operácie pomôcku nepoužil. Títo pacienti zostali v analýze v skupine VasQ, čo je metodicky správne, no zároveň mierne oslabuje rozdiel medzi skupinami. [1]</p>
<p>Abstrakt uvádza, že východiskové klinické a ultrazvukové charakteristiky boli v skupinách porovnateľné. Presné hodnoty priemerov tepny a žily ani podiel diabetikov, žien a pacientov už liečených dialýzou abstrakt neuvádza, hoci pre úspech radiocefalickej fistuly patria k rozhodujúcim premenným. Plný text štúdie nebol v čase prípravy článku voľne dostupný, preto článok vychádza z abstraktu a bibliografického záznamu.</p>
<h2>Výsledky</h2>
<p>Technický úspech operácie dosiahli u všetkých pacientov. Dĺžka operácie a perioperačné komplikácie sa medzi skupinami nelíšili a komplikácie súvisiace s pomôckou nezaznamenali. Zo sledovania vypadlo desať pacientov: šiesti zomreli a štyria boli cenzurovaní z iných dôvodov. [1]</p>
<div class="table-responsive" role="region" aria-label="Výsledky štúdie VasQ po 12 mesiacoch" tabindex="0">
<table>
<thead>
<tr><th scope="col">Ukazovateľ po 12 mesiacoch</th><th scope="col">Štandardná operácia (n = 36)</th><th scope="col">VasQ (n = 34)</th><th scope="col">p</th></tr>
</thead>
<tbody>
<tr><th scope="row">Klinické dozretie</th><td>83,3 %</td><td>88,2 %</td><td>0,28</td></tr>
<tr><th scope="row">Ultrazvukové dozretie</th><td>83,3 %</td><td>88,2 %</td><td>0,40</td></tr>
<tr><th scope="row">Primárna priechodnosť</th><td>58,6 %</td><td>71,2 %</td><td>0,21</td></tr>
<tr><th scope="row">Asistovaná primárna priechodnosť</th><td>73,6 %</td><td>83,5 %</td><td>0,26</td></tr>
<tr><th scope="row">Sekundárna priechodnosť</th><td>73,6 %</td><td>83,5 %</td><td>0,26</td></tr>
<tr><th scope="row">Funkčnosť</th><td>81,0 %</td><td>69,4 %</td><td>0,72</td></tr>
</tbody>
</table>
</div>
<p>Hodnoty sú odhady Kaplana a Meiera. Abstrakt k nim uvádza aj smerodajné chyby, pri dozretí 6,2 a 5,5 percentuálneho bodu, pri primárnej priechodnosti 8,5 a 8,2 bodu a pri funkčnosti 8,6 a 11,2 bodu. Už samotná veľkosť smerodajných chýb ukazuje, že rozdiely okolo 5 až 12 percentuálnych bodov sú v takom malom súbore v rámci náhodného kolísania. Sériové ultrazvukové merania nezistili rozdiel v priemeroch ciev ani v prietoku počas sledovania. [1]</p>
<p>Pri funkčnosti abstrakt uvádza 81,0 % oproti 69,4 % v rovnakom poradí ako pri ostatných ukazovateľoch, teda pre kontrolnú skupinu a pre skupinu VasQ. Ak je toto poradie správne, funkčnosť bola číselne vyššia bez pomôcky, hoci rozdiel nebol významný. Bez plného textu sa nedá posúdiť, koľko pacientov bolo v tomto ukazovateli hodnotiteľných. Funkčnosť sa dá hodnotiť iba u tých, ktorí už fistulu na dialýzu používajú, a tento menovateľ býva v štúdiách cievnych prístupov podstatne menší než počet randomizovaných pacientov. Rozpor medzi priaznivejším smerom dozretia a priechodnosti a opačným smerom funkčnosti je ďalším dôvodom nečítať číselné rozdiely ako dôkaz účinku.</p>
<p>Autori v závere píšu, že implantácia bola bezpečná a že dozretie a priechodnosť boli s pomôckou „sústavne vyššie, hoci nevýznamne“. Odporúčajú prospektívne multicentrické štúdie. Táto formulácia je interpretáciou autorov. Dáta samy ukazujú, že účinok sa nepreukázal a že interval možných účinkov zahŕňa nulový aj klinicky významný prínos.</p>
<h2>Prečo 70 pacientov nestačí</h2>
<p>Pre orientáciu poslúži jednoduchý odvodený výpočet, ktorý v štúdii nie je. Ak by skutočný rozdiel v dozretí bol taký, aký štúdia pozorovala, teda približne 83 % oproti 88 %, bolo by na jeho potvrdenie s 80 % silou a obojstrannou hladinou významnosti 0,05 potrebných rádovo okolo 800 pacientov v každej skupine. Pri primárnej priechodnosti s rozdielom okolo 12 percentuálnych bodov by to bolo približne 220 pacientov v skupine. Výpočet predpokladá jednoduché porovnanie podielov bez cenzúry a straty zo sledovania, preto skutočná potrebná veľkosť by bola ešte vyššia. Slúži iba na ilustráciu, že negatívny výsledok malej štúdie neznamená dôkaz neúčinnosti.</p>
<p>Druhou stránkou je vysoká úspešnosť kontrolnej skupiny. Dozretie 83,3 % pri štandardnej distálnej fistule je výrazne lepšie, než by naznačoval priemer z metaanalýzy Al-Jaishiho, kde bol podiel primárneho zlyhania 23 %. Skúsené centrum s predoperačným ultrazvukovým mapovaním a so starostlivým výberom pacientov dosahuje výsledky, pri ktorých zostáva pre akúkoľvek pomôcku málo priestoru. Absolútny prínos intervencie je tým menší, čím lepší je štandard, s ktorým sa porovnáva. [1, 7]</p>
<h2>Ako výsledok zapadá do doterajších dôkazov</h2>
<p>Obe randomizované štúdie, britsko-izraelská pri brachiocefalickej fistule a barcelonská pri distálnej radiocefalickej fistule, majú spoločný obraz. Primárny ukazovateľ alebo hlavný ukazovateľ účinnosti sa nelíšil, číselné rozdiely mali priaznivý smer a štúdie boli malé. V staršej štúdii boli pri pomôcke väčšie priemery žily, v novej sa priemery ani prietoky nelíšili. Rozdiel môže súvisieť s lokalizáciou fistuly, pretože brachiocefalická a radiocefalická fistula majú odlišnú hemodynamiku aj mechanizmy zlyhania. [1, 2]</p>
<p>Jednoramenné a retrospektívne súbory ukazujú vysoké podiely dozretia, od 81,9 % do 92,4 % podľa definície a doby hodnotenia. Tieto čísla sú porovnateľné s kontrolnou skupinou barcelonskej štúdie, čo naznačuje, že podstatná časť dobrých výsledkov v nekontrolovaných sériách môže pochádzať z výberu pacientov a zo skúsenosti pracovísk. Rovnaký autor sa podieľal na európskej sérii aj na novej randomizovanej štúdii, preto ide aj o cenné vnútorné porovnanie: v kontrolovanom pokuse vyšiel rozdiel menší, než by sa dalo čakať zo sérií. [1, 3, 4, 5, 6]</p>
<p>Aktualizácia odporúčaní KDOQI pre cievne prístupy z roku 2019 presunula dôraz z univerzálnej preferencie fistuly na individuálny plán celoživotnej liečby obličkového zlyhania. Prístup sa má voliť podľa pacienta, jeho prognózy, ciev a plánu ďalšej liečby. V tomto rámci sa pomôcka, ktorá zvyšuje náklady operácie, posudzuje podľa toho, či pre konkrétneho pacienta zvýši pravdepodobnosť použiteľného prístupu v čase, keď ho bude potrebovať. Takýto dôkaz zatiaľ nie je k dispozícii. [8]</p>
<h2>Čo z toho vyplýva pre prax</h2>
<p>Pre nefrologickú ambulanciu a dialyzačné stredisko vyplýva z novej štúdie najmä to, že rozhodujúce pre úspech distálnej fistuly zostávajú overené kroky. Včasné odoslanie na vytvorenie prístupu, ochrana žíl na nedominantnej ruke pred venepunkciami a kanyláciou, predoperačné ultrazvukové mapovanie a sledovanie dozrievania s včasným riešením stenózy majú pre pacienta väčší význam než samotná voľba pomôcky. Tieto zásady sú v slovenskej praxi dobre známe a dajú sa realizovať bez ďalších nákladov. [7, 8]</p>
<p>Rutinné použitie vonkajšej opory pri distálnej radiocefalickej fistule nová štúdia nepodporuje. Zároveň ho nevylučuje. Pomôcka bola v oboch randomizovaných štúdiách bezpečná, bez závažných komplikácií súvisiacich so zariadením. Ak ju pracovisko používa, je rozumné zaznamenávať výsledky systematicky, s rovnakými definíciami dozretia, priechodnosti a funkčnosti a s údajmi o pacientoch bez pomôcky. Len tak sa dá posúdiť, či prináša výhodu v konkrétnej populácii.</p>
<p>Otvorenou otázkou zostáva, či by mohla mať väčší význam u pacientov s vyšším rizikom zlyhania, napríklad pri menšom priemere žily, u žien, pri diabete alebo vo vyššom veku. Tieto premenné sa v retrospektívnych analýzach spájali s nižšou pravdepodobnosťou dozretia. Overiť to môže iba dostatočne veľká randomizovaná štúdia s vopred určenými podskupinami. Pre pacienta sú najdôležitejšie ukazovatele použiteľnosť fistuly na dialýzu, čas do odstránenia tunelizovaného katétra a počet zákrokov potrebných na udržanie prístupu. [5]</p>
<h2>Limity</h2>
<ul>
<li>Jednocentrová štúdia s 34 a 36 pacientmi v skupinách nemala silu zachytiť rozdiely rádu 5 až 12 percentuálnych bodov.</li>
<li>Štyria pacienti zo skupiny VasQ pomôcku nedostali. Analýza podľa pôvodného pridelenia je správna, ale zmenšuje pozorovaný rozdiel.</li>
<li>Desať pacientov vypadlo zo sledovania, šesť z nich zomrelo. Pri malých počtoch môže aj nerovnomerné rozdelenie strát posunúť odhady.</li>
<li>Pri chirurgickej intervencii nie je možné zaslepenie operatéra a pravdepodobne ani hodnotiteľov dozretia. Abstrakt spôsob hodnotenia neopisuje.</li>
<li>Kontrolná skupina mala vysokú úspešnosť, čo obmedzuje prenos výsledkov na pracoviská s inou skúsenosťou a iným výberom pacientov.</li>
<li>Článok vychádza z abstraktu. Východiskové charakteristiky, menovatele pri funkčnosti a údaje o zákrokoch na udržanie priechodnosti neboli k dispozícii.</li>
</ul>
<h2>Záver</h2>
<p>Prvá randomizovaná štúdia s vonkajšou oporou VasQ pri distálnej radiocefalickej fistule nepreukázala lepšie dozrievanie ani priechodnosť. Pomôcka bola bezpečná a číselné rozdiely mali väčšinou priaznivý smer, no štúdia bola na ich potvrdenie príliš malá a funkčnosť bola číselne lepšia bez pomôcky. Pre klinickú prax to znamená pokračovať v overenom postupe vytvárania a sledovania distálnej fistuly. O rutinnom použití pomôcky by mala rozhodnúť až multicentrická štúdia s výsledkami dôležitými pre pacienta.</p>
<hr>
<p><em>Článok je určený zdravotníckym pracovníkom. Nenahrádza individuálne posúdenie pacienta cievnym chirurgom a nefrológom.</em></p>
<h2>Zdroje</h2>
<ol>
<li><small><em>Gaspar Mestres, Daniel Gil-Sala, Victoria Gamé, Xavier Yugueros, Valentin Lozano, Eduard Casajuana, Carla L. Blanco Amil, Néstor Fontseré. Use of the VasQ external support device in distal forearm radiocephalic arteriovenous fistulas: A randomized clinical trial. The Journal of Vascular Access. 2026. Online vydanie zo 16. decembra 2026, článok 11297298261512584. <a href="https://doi.org/10.1177/11297298261512584" target="_blank" rel="noopener noreferrer">DOI 10.1177/11297298261512584</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43199805/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.sagepub.com/doi/10.1177/11297298261512584" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://www.isrctn.com/ISRCTN17794752" target="_blank" rel="noopener noreferrer">Register ISRCTN17794752</a></em></small></li>
<li><small><em>Nikolaos Karydis, Paul Bevis, Timothy Beckitt, Daniel Silverberg, Moshe Halak, Francis Calder. An Implanted Blood Vessel Support Device for Arteriovenous Fistulas: A Randomized Controlled Trial. American Journal of Kidney Diseases. 2020, 75(1), 45-53. <a href="https://doi.org/10.1053/j.ajkd.2019.05.023" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2019.05.023</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31447072/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ajkd.org/article/S0272-6386(19)30828-1/fulltext" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Ellen D. Dillavou, John F. Lucas, Kenneth Woodside, Jason Burgess, Alik Farber, Dirk Hentschel, Charles Keith Ozaki. VasQ U.S. pivotal study demonstrates the safety and effectiveness of an external vascular support for arteriovenous fistula creation. Journal of Vascular Surgery. 2023, 78(5), 1302-1312.e3. <a href="https://doi.org/10.1016/j.jvs.2023.07.054" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.jvs.2023.07.054</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37527689/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Robert Shahverdyan, Paola Tabbi, Gaspar Mestres. Multicenter European real-world utilization of VasQ anastomotic external support device for arteriovenous fistulae. Journal of Vascular Surgery. 2022, 75(1), 248-254. <a href="https://doi.org/10.1016/j.jvs.2021.07.120" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.jvs.2021.07.120</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34314835/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Robert Shahverdyan, Mohamad A. Hussain. Long-term outcomes of radiocephalic arteriovenous fistulas created in anatomical snuffbox or with VasQ external support device. Journal of Vascular Surgery. 2025, 82(1), 229-239. <a href="https://doi.org/10.1016/j.jvs.2025.03.166" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.jvs.2025.03.166</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40464722/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Xuanwei Li, Congyuan Ma, Wenlai Li, Yue Li, Meng Zhang, Ping Zhu. Efficacy and safety of implantable vascular support in the treatment of arteriovenous fistula: A single-arm meta-analyses. The Journal of Vascular Access. 2025, 26(2), 422-431. <a href="https://doi.org/10.1177/11297298231223537" target="_blank" rel="noopener noreferrer">DOI 10.1177/11297298231223537</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38197230/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Ahmed A. Al-Jaishi, Matthew J. Oliver, Sonia M. Thomas, Charmaine E. Lok, Joyce C. Zhang, Amit X. Garg, Sarah D. Kosa, Robert R. Quinn, Louise M. Moist. Patency Rates of the Arteriovenous Fistula for Hemodialysis: A Systematic Review and Meta-analysis. American Journal of Kidney Diseases. 2014, 63(3), 464-478. <a href="https://doi.org/10.1053/j.ajkd.2013.08.023" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2013.08.023</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/24183112/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Charmaine E. Lok, Thomas S. Huber, Timmy Lee, Surendra Shenoy, Alexander S. Yevzlin, Kenneth Abreo, Michael Allon, Arif Asif, Brad C. Astor, Marc H. Glickman, Janet Graham, Louise M. Moist, Dheeraj K. Rajan, Cynthia Roberts, Tushar J. Vachharajani, Rudolph P. Valentini, National Kidney Foundation. KDOQI Clinical Practice Guideline for Vascular Access: 2019 Update. American Journal of Kidney Diseases. 2020, 75(4 Suppl 2), S1-S164. <a href="https://doi.org/10.1053/j.ajkd.2019.12.001" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2019.12.001</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32778223/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
</ol>
<p><small><em>Poznámka k dôkazom: Hlavná štúdia bola overená v zázname PubMed (abstrakt, autori, afiliácie) a v Crossrefe. Plný text nebol voľne dostupný. Údaje o ďalších štúdiách pochádzajú z ich abstraktov v PubMed. Odhad potrebnej veľkosti súboru je vlastný orientačný výpočet autora článku, nie údaj zo štúdie.</em></small></p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=balon-s-liekom-juxtaanastomoticka-stenoza-radiocefalickej-fistuly">Balón s liekom pri juxtaanastomotickej stenóze radiocefalickej fistuly: dvojročné výsledky</a></li>
<li><a href="article.php?slug=cievne-pristupy-hemodialyza-historia-life-plan">Cievne prístupy pre hemodialýzu: od prvých kanýl k plánu na celý život</a></li>
<li><a href="article.php?slug=chlopnovy-uzaver-arteriovenoznej-fistuly-angioplastika">Uzáver arteriovenóznej fistuly spôsobený žilovou chlopňou: výsledky angioplastiky</a></li>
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
    'log_prefix' => 'add_vasq-externa-opora-distalna-radiocefalicka-fistula_article',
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
