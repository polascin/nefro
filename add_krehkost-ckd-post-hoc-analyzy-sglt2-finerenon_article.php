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
    'title'        => 'Krehkosť a nefroprotektívna liečba: čo ukazujú post hoc analýzy štúdií s inhibítormi SGLT2 a finerenónom',
    'slug'         => 'krehkost-ckd-post-hoc-analyzy-sglt2-finerenon',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Relatívny prínos inhibítorov SGLT2 a finerenónu sa v štyroch post hoc analýzach nelíšil podľa indexu krehkosti. Krehkosť sa však v žiadnej štúdii nemerala validovaným nástrojom.',
    'content'      => <<<'HTML'
<p>Štyri post hoc analýzy veľkých randomizovaných štúdií s inhibítormi sodíkovo-glukózového kotransportéra 2 (SGLT2) a finerenónom zhodne ukazujú, že relatívny prínos liečby u pacientov s chronickou chorobou obličiek sa nemení so stupňom krehkosti a absolútny prínos je u „najkrehkejších“ účastníkov číselne rovnaký alebo väčší. Narativný prehľad autorov C. Yang, D. Chen, L. Chepulis, D. Nair a P. Vart v American Journal of Kidney Diseases však upozorňuje na hranicu tohto zistenia: krehkosť sa v žiadnej z týchto štúdií neposudzovala formálne, iba dodatočne odhadovala z údajov zozbieraných na iný účel. [1]</p>
<p>Pre nefrológa a internistu je to praktická otázka. Krehký pacient s chronickou chorobou obličiek je v ambulancii častý, no v registračných štúdiách vzácny. Dobrá správa je, že dostupné dáta nepodporujú zadržiavanie nefroprotektívnej liečby len pre vek alebo krehkosť. Menej dobrá je, že „krehkosť“ v týchto analýzach znamená najmä nahromadenie chorôb a laboratórnych odchýlok, nie stratu funkčnej rezervy, ktorú vidíme pri lôžku.</p>
<p>Článok preto rozoberá dve roviny: čo presne namerali jednotlivé post hoc analýzy (DAPA-CKD, EMPA-KIDNEY, CANVAS s CREDENCE a FIDELITY) a čo z nich pre krehkého pacienta s chronickou chorobou obličiek naozaj vyplýva.</p>
<figure>
<a href="img/krehkost-ckd-post-hoc-analyzy-sglt2-finerenon.webp" rel="noopener noreferrer" target="_blank"><img src="img/krehkost-ckd-post-hoc-analyzy-sglt2-finerenon.webp" alt="Ilustračná scéna: ruka staršieho človeka na drevenej palici a pred ňou žiariaca priesvitná oblička." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna k téme krehkosti pri chronickej chorobe obličiek. Nejde o snímku konkrétneho pacienta.</figcaption>
</figure>
<h2>Krehkosť pri chronickej chorobe obličiek</h2>
<p>Krehkosť je viacsystémový syndróm zníženej fyziologickej rezervy, ktorý silno a nezávisle predpovedá chorobnosť aj úmrtnosť. U ľudí s ochorením obličiek je častá a objavuje sa v mladšom veku ako v bežnej populácii. [4] Systematický prehľad 18 kohortových štúdií s 22 788 účastníkmi uvádza medián prevalencie krehkosti pri chronickej chorobe obličiek 41,8 % s rozpätím 2,8 až 81,5 %. Krehkosť bola spojená s vyššou celkovou úmrtnosťou (súhrnný pomer rizík, HR, 1,48; 95 % interval spoľahlivosti, IS, 1,21 až 1,81) a s pádmi (HR 1,83; 95 % IS 1,40 až 2,37). [2] Široké rozpätie prevalencie zrejme odráža najmä to, akým nástrojom a v akej populácii sa krehkosť meria.</p>
<p>Rovnakú skúsenosť prinášajú rutinné záznamy. V britskej kohorte z primárnej starostlivosti so 140 674 osobami s chronickou chorobou obličiek (priemerný vek 77,5 roka) malo podľa elektronického indexu krehkosti krehkosť 75,3 % z nich, oproti 45,4 % bez ochorenia obličiek. Stredná a ťažká krehkosť boli spojené s vyššou celkovou úmrtnosťou (HR 1,60 a 2,16). [3] Ide o observačné dáta, preto opisujú asociáciu, nie príčinnú súvislosť.</p>
<h3>Tri nástroje, tri rôzne konštrukty</h3>
<p>Fenotyp krehkosti podľa Friedovej vznikol v Cardiovascular Health Study u 5 317 osôb vo veku 65 rokov a viac. Krehkosť definuje prítomnosť aspoň troch z piatich kritérií: neúmyselný úbytok hmotnosti, subjektívne vyčerpanie, slabosť meraná silou stisku ruky, pomalá chôdza a nízka telesná aktivita. [5] Je to fyzický syndróm, ktorý sa musí merať.</p>
<p>Škála klinickej krehkosti (Clinical Frailty Scale, CFS) Rockwooda a spolupracovníkov je naopak klinický úsudok: lekár zaradí pacienta do kategórie podľa celkového funkčného stavu. Pôvodná sedemstupňová verzia silno korelovala s indexom krehkosti (r = 0,80) a každý stupeň zvyšoval riziko úmrtia a umiestnenia do zariadenia. [6] Index krehkosti založený na hromadení deficitov (cumulative deficit approach) je tretí prístup: spočíta podiel prítomných zdravotných deficitov z vopred určeného zoznamu. Fenotyp a index nie sú zameniteľné. Majú odlišný účel a mali by sa vnímať ako doplnkové. [7]</p>
<p>Pri chronickej chorobe obličiek majú tieto nástroje overenú prognostickú hodnotu. Systematický prehľad a metaanalýza 105 štúdií uvádza pre fenotyp podľa Friedovej u pacientov so zlyhaním obličiek upravený HR pre úmrtie 2,01 (95 % IS 1,35 až 2,98) a pre hospitalizáciu 1,89 (95 % IS 1,25 až 2,85). Zhoda medzi subjektívnym dojmom lekára a štruktúrovaným nástrojom bola nízka. [8] Pre klinickú prax je to dôležité upozornenie: „od oka“ krehkosť spoľahlivo nerozpoznáme.</p>
<h2>Prečo vôbec vznikla otázka liečby krehkých</h2>
<p>Klinické štúdie liečby chronickej choroby obličiek zaraďujú mladších a zdravších pacientov, než akých liečime. V anglickej primárnej starostlivosti spĺňalo vstupné kritériá štúdie CREDENCE 0,9 %, štúdie DAPA-CKD 2,2 % a štúdie EMPA-KIDNEY 8,0 % ľudí s chronickou chorobou obličiek. Účastníci štúdií boli o 9 až 14 rokov mladší ako reálna populácia. [9] Pri dialyzovaných je obraz podobný: metaanalýza 186 randomizovaných štúdií ukázala, že účastníci boli mladší ako populácia amerického registra (priemerný vek 58,9 vs. 61,2 roka) a ich úmrtnosť počas štúdie bola menej ako polovičná. [10]</p>
<p>Lekári preto pri krehkom pacientovi extrapolujú a často váhajú. Obávajú sa nežiaducich účinkov, interakcií pri polyfarmácii a pochybujú, či sa prínos stihne prejaviť. Skupina klinikov a pracovníkov európskych regulačných autorít v roku 2023 sformulovala osem odporúčaní, ako do vývoja a hodnotenia liekov zahrnúť funkčné ukazovatele a krehkosť, s konštatovaním, že zaraďovanie starších ľudí do štúdií sa za desaťročia takmer nezlepšilo. [11] Post hoc analýzy podľa krehkosti sú čiastočnou odpoveďou na túto požiadavku.</p>
<h2>Čo je prehľad Yanga a spolupracovníkov</h2>
<p>Ide o narativný prehľad, nie o systematický prehľad ani metaanalýzu. Autori z Groningenu, Hamiltonu a Nashvillu v ňom zhrnuli, ako nedávne štúdie liečby modifikujúcej priebeh chronickej choroby obličiek hodnotili účinok podľa krehkosti. Podľa abstraktu tieto štúdie zistili konzistentný prínos naprieč skupinami krehkosti, potenciálne väčší v najkrehkejšej skupine. Krehkosť sa však v žiadnej z nich formálne neposudzovala a použité náhradné ukazovatele nemuseli zachytiť jej viacrozmerný charakter potrebný pre rozhodovanie o liečbe. [1]</p>
<p>Plný text prehľadu nebol pri príprave článku dostupný. Zoznam literatúry v Crossrefe však obsahuje práve štyri post hoc analýzy: DAPA-CKD, EMPA-KIDNEY, spojenú analýzu CANVAS a CREDENCE a analýzu FIDELITY. Ich výsledky preto uvádzame priamo z plných textov týchto prác, nie z prehľadu. Treba dodať, že P. Vart je posledným podpisom prehľadu a zároveň prvým podpisom analýzy DAPA-CKD. [1, 12]</p>
<h2>Štyri post hoc analýzy v číslach</h2>
<div class="table-responsive" role="region" aria-label="Prehľad post hoc analýz liečby chronickej choroby obličiek podľa krehkosti" tabindex="0">
<table>
<thead>
<tr><th scope="col">Analýza</th><th scope="col">Liek a populácia</th><th scope="col">Ukazovateľ krehkosti</th><th scope="col">Hlavný výsledok podľa krehkosti</th></tr>
</thead>
<tbody>
<tr><td>DAPA-CKD [12]</td><td>dapagliflozín 10 mg, 4 303 pacientov, odhadovaná glomerulová filtrácia (eGFR) 25 až 75 ml/min/1,73 m², pomer albumínu a kreatinínu v moči (UACR) 200 až 5 000 mg/g</td><td>index krehkosti, 32 položiek; tri kategórie</td><td>HR 0,50; 0,62; 0,64 pre primárny ukazovateľ; p pre interakciu 0,67</td></tr>
<tr><td>EMPA-KIDNEY [13]</td><td>empagliflozín 10 mg, 6 609 pacientov, eGFR 20 až menej ako 90 ml/min/1,73 m²</td><td>predpovedané riziko hospitalizácie z modelu; tretiny</td><td>celkový HR 0,72; účinok v podskupinách zhodný; odhadovaný absolútny prínos najväčší v hornej tretine</td></tr>
<tr><td>CANVAS a CREDENCE [14]</td><td>kanagliflozín, 14 543 pacientov s diabetes mellitus 2. typu</td><td>index krehkosti, 27 premenných; hranica 0,25</td><td>závažné kardiovaskulárne príhody (MACE) u krehkých HR 0,80, u nekrehkých 0,91; p pre interakciu 0,27</td></tr>
<tr><td>FIDELITY [15]</td><td>finerenón 10 alebo 20 mg, 12 990 pacientov s diabetes mellitus 2. typu a chronickou chorobou obličiek</td><td>index krehkosti, 30 charakteristík; kvartily</td><td>p pre interakciu 0,93 (obličkový) a 0,35 (kardiovaskulárny ukazovateľ)</td></tr>
</tbody>
</table>
</div>
<h3>DAPA-CKD: dapagliflozín</h3>
<p>Index krehkosti s 32 položkami z anamnézy, vitálnych funkcií, laboratória a dotazníka EQ-5D sa dal vypočítať u 4 303 zo 4 304 pacientov. Do kategórie bez krehkosti alebo s miernou krehkosťou (index ≤ 0,210) patrilo 1 162 pacientov (27,0 %), stredne krehkých bolo 1 642 (38,2 %) a ťažko krehkých 1 499 (34,8 %). Krehkejší pacienti boli starší, častejšie mali diabetes, kardiovaskulárne ochorenie a srdcové zlyhávanie. [12]</p>
<p>Primárny zložený ukazovateľ (trvalý pokles eGFR o ≥ 50 %, zlyhanie obličiek, úmrtie z obličkovej alebo kardiovaskulárnej príčiny) dapagliflozín znížil vo všetkých troch kategóriách: HR 0,50 (95 % IS 0,33 až 0,76), 0,62 (0,45 až 0,85) a 0,64 (0,49 až 0,83), p pre interakciu 0,67. Výskyt primárneho ukazovateľa v skupine s placebom stúpal s krehkosťou: 6,1, 6,0 a 10,0 príhody na 100 pacientorokov. Absolútne zníženie rizika bolo 5,2 %, 4,1 % a 6,6 %. Autori z toho uvádzajú počet pacientov potrebných na liečbu 20, 25 a 16 pri mediáne sledovania približne dvoch rokov. [12]</p>
<p>Pri kardiovaskulárnom ukazovateli (hospitalizácia pre srdcové zlyhávanie alebo kardiovaskulárne úmrtie) a celkovej úmrtnosti sa relatívny účinok tiež nelíšil, absolútny prínos však narastal s krehkosťou (p pre interakciu 0,02 pre oba ukazovatele). U najmenej krehkých bol absolútny rozdiel pri oboch ukazovateľoch prakticky nulový, u ťažko krehkých 3,9 % pri kardiovaskulárnom ukazovateli a 3,3 % pri úmrtnosti. [12] Je to logické: kardiovaskulárne príhody a úmrtia sa v málo krehkej, mladšej skupine počas dvoch rokov takmer nevyskytli.</p>
<p>Závažné nežiaduce udalosti boli s dapagliflozínom číselne menej časté vo všetkých kategóriách (16,9 vs. 20,1 %, 26,3 vs. 30,7 % a 42,9 vs. 47,8 %). Jeden signál si zaslúži pozornosť: zlomeniny sa u ťažko krehkých vyskytli u 5,7 % s dapagliflozínom a 3,6 % s placebom (pomer šancí 1,63; 95 % IS 0,99 až 2,68). Rozdiel nie je štatisticky významný a p pre interakciu bolo 0,26, no pri pacientovi s rizikom pádov ho netreba prehliadnuť. [12]</p>
<h3>EMPA-KIDNEY: empagliflozín</h3>
<p>Autori EMPA-KIDNEY zámerne nepoužili Rockwoodov index. Krehkosť nahradili predpovedaným rizikom hospitalizácie počas sledovania, ktoré odhadli z modelu logistickej regresie. Najsilnejšími prediktormi boli NT-proBNP, zhoršená pohyblivosť podľa EQ-5D a diabetes. Model mal plochu pod krivkou ROC 0,70 (95 % IS 0,69 až 0,71). Analýza zahŕňala 6 609 pacientov s mediánom sledovania 2,0 roka. [13]</p>
<p>Empagliflozín znížil riziko progresie ochorenia obličiek alebo kardiovaskulárneho úmrtia (HR 0,72; 95 % IS 0,64 až 0,82) a celkových hospitalizácií (HR 0,86; 95 % IS 0,78 až 0,95), bez rozdielu účinku podľa predpovedaného rizika hospitalizácie, multimorbidity, polyfarmácie či kvality života. Na 1 000 liečených ročne odhadli autori odvrátenie 35, 25 a 14 primárnych príhod v hornej, strednej a dolnej tretine krehkosti a 74, 32 a 16 hospitalizácií. [13]</p>
<p>Tieto absolútne čísla sú modelové: vznikli aplikovaním celkového HR na výskyt príhod v placebovej skupine danej podskupiny. Nie sú to priamo namerané rozdiely. Väčší absolútny prínos v hornej tretine je tak predovšetkým dôsledkom vyššieho východiskového rizika pri nezmenenom relatívnom účinku. [13]</p>
<h3>CANVAS a CREDENCE: kanagliflozín</h3>
<p>Spojená analýza 14 543 účastníkov (10 142 z programu CANVAS a 4 401 zo štúdie CREDENCE) použila index krehkosti s 27 premennými a za krehkých považovala účastníkov s indexom nad 0,25. Krehkých bolo 56 %. Kanagliflozín znížil výskyt závažných kardiovaskulárnych príhod u krehkých (HR 0,80; 95 % IS 0,70 až 0,90) aj nekrehkých (HR 0,91; 95 % IS 0,75 až 1,09), p pre interakciu 0,27. Podobne to bolo pri kardiovaskulárnej úmrtnosti (HR 0,79 vs. 0,94) a celkovej úmrtnosti (HR 0,81 vs. 0,93). [14]</p>
<p>Pre nefrológa je dôležitý detail: medzi 27 premennými indexu bola aj chronická choroba obličiek a diabetická nefropatia. Zo 4 401 účastníkov CREDENCE preto ako krehkých klasifikovali 3 699, teda podľa nášho prepočtu 84 %. [14] Analýza navyše hodnotila kardiovaskulárne ukazovatele a úmrtnosť, nie obličkové výsledky. Nežiaduce udalosti boli u krehkých a nekrehkých podobné; osmotická diuréza bola s kanagliflozínom relatívne menej zvýšená u krehkých (HR 1,67) ako u nekrehkých (HR 3,05), p pre interakciu 0,01. Hypovolémia bola u krehkých častejšia s kanagliflozínom (HR 1,32; 95 % IS 1,07 až 1,62). [14]</p>
<h3>FIDELITY: finerenón</h3>
<p>Spojená analýza štúdií FIDELIO-DKD a FIGARO-DKD zahŕňala 12 990 pacientov s diabetes mellitus 2. typu a chronickou chorobou obličiek na maximálne tolerovanej dávke inhibítora systému renín-angiotenzín. Index krehkosti z 30 charakteristík rozdelil pacientov do kvartilov. [15]</p>
<p>Výskyt obličkového ukazovateľa (zlyhanie obličiek, trvalý pokles eGFR o ≥ 57 % alebo úmrtie z obličkovej príčiny) stúpal od najmenej po najviac krehký kvartil z 1,43 na 3,75 na 100 osoborokov s placebom a z 1,04 na 2,95 s finerenónom. Kardiovaskulárnych príhod pribúdalo s krehkosťou ešte strmšie: s placebom z 1,57 na 9,65 na 100 osoborokov. Relatívny účinok finerenónu sa podľa krehkosti nelíšil (p pre interakciu 0,93 pre obličkový a 0,35 pre kardiovaskulárny ukazovateľ). [15]</p>
<p>V najmenej krehkom kvartile mal finerenón pri kardiovaskulárnom ukazovateli číselne nepriaznivý, štatisticky nevýznamný HR 1,14 (95 % IS 0,84 až 1,54), v ostatných troch kvartiloch 0,84 až 0,87. Hyperkaliémia bola s finerenónom približne dvojnásobne častejšia vo všetkých kvartiloch a závažné nežiaduce udalosti aj hyperkaliémia pribúdali s krehkosťou v oboch ramenách. Autori výslovne uvádzajú, že ľudia s najťažšou krehkosťou sa do štúdií nedostali. [15]</p>
<h2>Prečo „index krehkosti“ z randomizovanej štúdie nie je krehkosť</h2>
<p>Na tento problém upozorňuje abstrakt prehľadu Yanga a spolupracovníkov. [1] Index krehkosti sa v štúdiách skladá z toho, čo protokol zbieral: z anamnézy chorôb, laboratórnych hodnôt a krátkeho dotazníka kvality života. Autori analýzy DAPA-CKD sami uvádzajú, že v štúdii chýbali testy svalovej sily a funkčnej kapacity aj údaje o kognícii a aktivitách denného života. [12] Autori FIDELITY konštatujú, že index sa sústreďuje na multimorbiditu a aktivity denného života zachytáva len čiastočne cez EQ-5D. [15]</p>
<p>Práca R. Bousetta a spolupracovníkov porovnala zloženie indexov krehkosti z randomizovaných štúdií a z kohortových štúdií. Počet deficitov bol podobný, no v kardiovaskulárnych štúdiách tvorili kardiometabolické deficity medián 47 % položiek oproti 19 % v kohortách a ukazovatele fyzickej funkcie len 4 % oproti 17 %. Autori odporúčajú opatrnosť, kým sa takéto indexy neoveria voči výsledkom dôležitým pre krehkých ľudí. [16]</p>
<p>Z toho vyplývajú dva dôsledky pre interpretáciu. Po prvé, „najkrehkejšia“ skupina v týchto štúdiách je najmä skupina s najvyšším kardiorenálnym rizikom. Ak index obsahuje diabetes, srdcové zlyhávanie, albuminúriu či samotnú chronickú chorobu obličiek, zákonite vyberá ľudí, u ktorých sa vyskytne viac obličkových a kardiovaskulárnych príhod. Po druhé, pri rovnakom relatívnom účinku musí byť absolútny prínos v takejto skupine väčší. Väčší absolútny prínos u „krehkých“ je teda predvídateľný dôsledok konštrukcie indexu a vyššieho východiskového rizika, nie dôkaz, že lieky pôsobia lepšie pri krehkosti. Toto je naša interpretácia, nie výsledok uvedených analýz.</p>
<h2>Čo ukazujú dáta, čo tvrdia autori a čo zostáva otvorené</h2>
<p><strong>Dáta.</strong> V štyroch veľkých randomizovaných programoch s viac ako 38 000 účastníkmi sa relatívny účinok inhibítorov SGLT2 a finerenónu nelíšil podľa indexov krehkosti alebo ich náhrad. Výskyt príhod s krehkosťou stúpal v oboch ramenách, v DAPA-CKD a FIDELITY rovnako aj výskyt závažných nežiaducich udalostí. Pomer nežiaducich udalostí medzi liekom a placebom sa u krehkejších nezhoršoval, s výnimkou jednotlivých signálov opísaných vyššie. [12, 13, 14, 15]</p>
<p><strong>Interpretácia autorov.</strong> Autori analýzy DAPA-CKD uzatvárajú, že relatívny prínos dapagliflozínu bol konzistentný vo všetkých kategóriách krehkosti bez rozdielu v bezpečnosti. [12] Autori EMPA-KIDNEY a analýzy CANVAS s CREDENCE idú ďalej a výslovne podporujú liečbu inhibítormi SGLT2 bez ohľadu na krehkosť. [13, 14] Autori FIDELITY zdôrazňujú, že ich zistenia sú len generujúce hypotézy. [15] Yang a spolupracovníci dodávajú, že použité náhradné ukazovatele nemusia stačiť na rozhodovanie o liečbe krehkého jednotlivca. [1]</p>
<p><strong>Neisté.</strong> Nevieme, ako tieto lieky pôsobia u ľudí s fenotypovou krehkosťou podľa Friedovej alebo s CFS 6 a vyšším, u ľudí s kognitívnou poruchou, v zariadeniach sociálnych služieb ani u najstarších. Nevieme, či ovplyvňujú výsledky dôležité pre krehkých: sebestačnosť, pády, kogníciu, dni strávené doma. Nevieme ani, ako sa bezpečnosť správa mimo prísne monitorovaného prostredia štúdie.</p>
<p><strong>Hypotéza.</strong> Ak relatívny účinok zostáva rovnaký a absolútne riziko s krehkosťou rastie, mohol by byť absolútny prínos u skutočne krehkých ešte väčší. Rovnako dobre však môže u nich narastať riziko hypovolémie, akútneho poškodenia obličiek, hyperkaliémie a pádov. Kratšia očakávaná dĺžka života navyše môže obmedziť čas, za ktorý sa nefroprotekcia prejaví. Odpoveď môže dať len štúdia, ktorá krehkosť zmeria na začiatku validovaným nástrojom.</p>
<h2>Čo hovoria odporúčania</h2>
<p>Odporúčania Kidney Disease: Improving Global Outcomes (KDIGO) 2024 odporúčajú inhibítor SGLT2 pri diabetes mellitus 2. typu, chronickej chorobe obličiek a eGFR ≥ 20 ml/min/1,73 m² (1A) a u dospelých s chronickou chorobou obličiek s eGFR ≥ 20 a UACR ≥ 200 mg/g alebo so srdcovým zlyhávaním (1A). Pri eGFR 20 až 45 a UACR pod 200 mg/g ho navrhujú (2B). Raz začatý inhibítor SGLT2 je podľa odporúčaní rozumné ponechať aj pri poklese eGFR pod 20, pokiaľ ho pacient toleruje a nezačne sa liečba nahrádzajúca funkciu obličiek. Je rozumné ho dočasne prerušiť pri dlhšom hladovaní, operácii alebo kritickom ochorení. [17]</p>
<p>Pri diabetes mellitus 2. typu, eGFR nad 25 ml/min/1,73 m², normálnej kaliémii a pretrvávajúcej albuminúrii napriek maximálne tolerovanej dávke inhibítora systému renín-angiotenzín navrhujú KDIGO liečbu nesteroidovým antagonistom mineralokortikoidových receptorov s preukázaným obličkovým alebo kardiovaskulárnym prínosom (2A). Draslík treba po začatí liečby pravidelne kontrolovať. [17]</p>
<p>Krehkosť sa v KDIGO 2024 objavuje najmä pri cieľoch liečby. Odporúčania uvádzajú, že krehkosť môže meniť ciele odvodené od mladších pacientov, a pri krehkosti, vysokom riziku pádov a zlomenín, veľmi obmedzenej očakávanej dĺžke života alebo symptomatickej ortostatickej hypotenzii navrhujú zvážiť menej intenzívne znižovanie krvného tlaku (praktický bod 3.4.1). Pri krehkosti a sarkopénii pripúšťajú vyšší príjem bielkovín (praktický bod 3.3.1.5). Pri sarkopénii eGFR z kreatinínu nadhodnocuje funkciu obličiek. [17] Odporúčanie European Renal Best Practice (ERBP) pre starších pacientov s chronickou chorobou obličiek štádia 3b a vyššieho, pripravené spolu s Európskou úniou geriatrických spoločností, už v roku 2016 konštatovalo, že dôkazový základ je obmedzený, pretože štúdie túto skupinu vylučujú. [18]</p>
<h2>Osobitné skupiny</h2>
<p><strong>Dialyzovaní pacienti.</strong> Žiadna zo štyroch analýz nezahŕňala pacientov na dialýze. Vstupné kritériá DAPA-CKD (eGFR 25 až 75), EMPA-KIDNEY (eGFR od 20) a FIDELITY (eGFR od 25) dialyzovaných vylučovali. [12, 13, 15] Pri dialýze sa krehkosť využíva skôr pri prognóze a plánovaní starostlivosti. Na portáli sme sa venovali validácii škály klinickej krehkosti hodnotenej sestrou na dialýze a krehkosti u mladších dialyzovaných pacientov.</p>
<p><strong>Pokročilá chronická choroba obličiek u starších.</strong> V holandskej kohorte DIALOGICA s 589 pacientmi vo veku 65 rokov a viac s eGFR 10 až 20 malo CFS ≥ 5 21 % pacientov. Takéto skóre bolo spojené s vyššou ročnou úmrtnosťou (upravený HR 3,09; 95 % IS 1,75 až 5,54). [20] Práve títo pacienti v štúdiách inhibítorov SGLT2 a finerenónu prakticky chýbajú.</p>
<p><strong>Príjemcovia transplantovanej obličky.</strong> Uvedené post hoc analýzy o nich údaje neposkytujú.</p>
<p><strong>Najkrehkejší a najstarší.</strong> Aj „ťažko krehkí“ v DAPA-CKD mali priemerný vek 66,4 roka a zvládli protokol s návštevami každé štyri mesiace. [12] Takáto populácia sa podstatne líši od pacienta s CFS 7 v zariadení sociálnych služieb.</p>
<h2>Čo z toho pre slovenskú ambulanciu a dialyzačné stredisko</h2>
<p>Krehkosť sama osebe nie je dôvodom nezačať inhibítor SGLT2 alebo finerenón u pacienta, ktorý spĺňa indikáciu podľa KDIGO a ktorého ciele liečby zahŕňajú spomalenie progresie a prevenciu kardiovaskulárnych príhod. Dáta zo štyroch programov tento postoj podporujú, hoci s obmedzením opísaným vyššie. [12, 13, 14, 15]</p>
<p>Krehkosť má však zmysel merať, pretože mení najmä bezpečnostný plán a ciele, nie samotnú indikáciu. Škála CFS má po fyzickom fenotype najlepšie doložené psychometrické vlastnosti pri ochorení obličiek a dá sa v ambulancii použiť bez prístrojov. Existujúce nástroje však nezachytávajú celé spektrum psychosociálnych a fyziologických domén krehkosti. [19] Fenotyp podľa Friedovej vyžaduje dynamometer a meranie rýchlosti chôdze, no prináša objektívne údaje. [5, 8]</p>
<p>V praxi to znamená pri krehkom pacientovi s inhibítorom SGLT2 venovať pozornosť hydratácii, diuretikám a ortostatickej hypotenzii a vysvetliť pacientovi aj jeho blízkym, kedy liek dočasne vysadiť. Pri finerenóne sledovať draslík podľa schémy KDIGO a zvážiť interakcie pri polyfarmácii. Pri rozhodovaní zohľadniť očakávanú dĺžku života a priority pacienta; KDIGO pri starších ľuďoch zdôrazňuje multimorbiditu, polyfarmáciu, krehkosť a stanovenie priorít. [17] Zlomeninový signál pri dapagliflozíne u ťažko krehkých je štatisticky neistý, no u pacienta s pádmi v anamnéze je dôvodom na prevenciu pádov, nie na vylúčenie liečby. [12]</p>
<h2>Limity</h2>
<ul>
<li>Spracovaný zdroj je narativný prehľad bez systematického vyhľadávania. Pri príprave článku bol dostupný len abstrakt a úplný zoznam literatúry, nie plný text prehľadu.</li>
<li>Všetky štyri analýzy sú post hoc a testy interakcií v podskupinách majú obmedzenú štatistickú silu. Autori FIDELITY svoju analýzu výslovne označujú za generujúcu hypotézy, bez korekcie na mnohopočetné porovnania.</li>
<li>Krehkosť sa v žiadnej štúdii nemerala validovaným nástrojom. Indexy sa líšili počtom položiek (27 až 32), hranicami aj delením do skupín, preto sa výsledky nedajú priamo porovnať ani spojiť.</li>
<li>Indexy obsahovali kardiorenálne deficity, ktoré samy zvyšujú riziko hodnotených príhod. Väčší absolútny prínos u „krehkých“ preto čiastočne odráža vyššie východiskové riziko.</li>
<li>Absolútne prínosy v EMPA-KIDNEY sú modelové odhady, nie priamo namerané rozdiely.</li>
<li>Do štúdií sa nedostali ľudia s najťažšou krehkosťou, dialyzovaní a prevažne ani najstarší pacienti. Sledovanie trvalo len niekoľko rokov, v DAPA-CKD a EMPA-KIDNEY s mediánom približne dva roky.</li>
<li>Všetky štyri programy sponzorovali výrobcovia liekov (AstraZeneca, Boehringer Ingelheim s Eli Lilly, Janssen, Bayer). Pri FIDELITY sa sponzor podieľal aj na analýze, pri analýze CANVAS a CREDENCE podľa autorov nie.</li>
</ul>
<h2>Záver</h2>
<p>Post hoc analýzy DAPA-CKD, EMPA-KIDNEY, CANVAS s CREDENCE a FIDELITY zhodne ukazujú, že relatívny prínos inhibítorov SGLT2 a finerenónu pri chronickej chorobe obličiek sa nelíši podľa indexov krehkosti a absolútny prínos je v rizikovejších skupinách číselne väčší. Narativný prehľad Yanga a spolupracovníkov pripomína, že tieto indexy merajú najmä multimorbiditu a kardiorenálne riziko, nie funkčnú krehkosť. Pre klinickú prax z toho vyplýva, že krehkosť nie je dôvodom upierať pacientovi indikovanú nefroprotekciu, ale je dôvodom merať ju, prispôsobiť bezpečnostný plán a ciele liečby. Pre výskum vyplýva, že ďalšie štúdie by mali krehkosť merať na začiatku validovaným nástrojom a sledovať výsledky dôležité pre krehkých ľudí.</p>
<hr>
<p><em>Článok je určený zdravotníckym pracovníkom. Nenahrádza individuálne posúdenie pacienta.</em></p>
<h2>Zdroje</h2>
<ol>
<li><small><em>Changyuan Yang, Da Chen, Lynne Chepulis, Devika Nair, Priya Vart. Frailty Assessment and Treatment Effects in Clinical Trials of Disease-Modifying Therapies for CKD. American Journal of Kidney Diseases. 2027, 89(1), 115-121. <a href="https://doi.org/10.1053/j.ajkd.2026.06.032" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2026.06.032</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42966593/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638626011868" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Fan Mei, Qianqian Gao, Fei Chen, Li Zhao, Yi Shang, Kaiyan Hu, Weiyi Zhang, Bing Zhao, Bin Ma. Frailty as a Predictor of Negative Health Outcomes in Chronic Kidney Disease: A Systematic Review and Meta-Analysis. Journal of the American Medical Directors Association. 2021, 22(3), 535-543.e7. <a href="https://doi.org/10.1016/j.jamda.2020.09.033" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.jamda.2020.09.033</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33218914/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S1525861020308331" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Thomas J Wilkinson, Joanne Miksza, Francesco Zaccardi, Claire Lawson, Andrew C Nixon, Hannah M L Young, Kamlesh Khunti, Alice C Smith. Associations between frailty trajectories and cardiovascular, renal, and mortality outcomes in chronic kidney disease. Journal of Cachexia, Sarcopenia and Muscle. 2022, 13(5), 2426-2435. <a href="https://doi.org/10.1002/jcsm.13047" target="_blank" rel="noopener noreferrer">DOI 10.1002/jcsm.13047</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35851589/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1002/jcsm.13047" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Devika Nair, Christine K Liu, Rasha Raslan, Mara McAdams-DeMarco, Rasheeda K Hall. Frailty in Kidney Disease: A Comprehensive Review to Advance Its Clinical and Research Applications. American Journal of Kidney Diseases. 2025, 85(1), 89-103. <a href="https://doi.org/10.1053/j.ajkd.2024.04.018" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2024.04.018</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38906506/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638624008369" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>L P Fried, C M Tangen, J Walston, A B Newman, C Hirsch, J Gottdiener, T Seeman, R Tracy, W J Kop, G Burke, M A McBurnie, Cardiovascular Health Study Collaborative Research Group. Frailty in older adults: evidence for a phenotype. The Journals of Gerontology Series A: Biological Sciences and Medical Sciences. 2001, 56(3), M146-M156. <a href="https://doi.org/10.1093/gerona/56.3.M146" target="_blank" rel="noopener noreferrer">DOI 10.1093/gerona/56.3.M146</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/11253156/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/biomedgerontology/article-lookup/doi/10.1093/gerona/56.3.M146" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kenneth Rockwood, Xiaowei Song, Chris MacKnight, Howard Bergman, David B Hogan, Ian McDowell, Arnold Mitnitski. A global clinical measure of fitness and frailty in elderly people. Canadian Medical Association Journal. 2005, 173(5), 489-495. <a href="https://doi.org/10.1503/cmaj.050051" target="_blank" rel="noopener noreferrer">DOI 10.1503/cmaj.050051</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/16129869/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="http://www.cmaj.ca/cgi/doi/10.1503/cmaj.050051" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Matteo Cesari, Giovanni Gambassi, Gabor Abellan van Kan, Bruno Vellas. The frailty phenotype and the frailty index: different instruments for different purposes. Age and Ageing. 2014, 43(1), 10-12. <a href="https://doi.org/10.1093/ageing/aft160" target="_blank" rel="noopener noreferrer">DOI 10.1093/ageing/aft160</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/24132852/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/ageing/article-lookup/doi/10.1093/ageing/aft160" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Alisha Puri, Anita M Lloyd, Aminu K Bello, Marcello Tonelli, Sandra M Campbell, Karthik Tennankore, Sara N Davison, Stephanie Thompson. Frailty Assessment Tools in Chronic Kidney Disease: A Systematic Review and Meta-analysis. Kidney Medicine. 2025, 7(3), 100960. <a href="https://doi.org/10.1016/j.xkme.2024.100960" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.xkme.2024.100960</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39980935/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2590059524001717" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Anna K Forbes, William Hinton, Michael D Feher, William Elson, José M Ordóñez-Mena, Mark Joy, Xuejuan Fan, Debasish Banerjee, Nicholas I Cole, Neil Munro, Martin Whyte, Rebecca J Suckling, Pauline A Swift, Simon de Lusignan. A comparison of sodium-glucose co-transporter 2 inhibitor kidney outcome trial participants with a real-world chronic kidney disease primary care population. Nephrology Dialysis Transplantation. 2024, 40(1), 71-82. <a href="https://doi.org/10.1093/ndt/gfae071" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfae071</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38520170/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/ndt/article/40/1/71/7633975" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Brendan Smyth, Anna Haber, Konlawij Trongtrakul, Carmel Hawley, Vlado Perkovic, Mark Woodward, Meg Jardine. Representativeness of Randomized Clinical Trial Cohorts in End-stage Kidney Disease: A Meta-analysis. JAMA Internal Medicine. 2019, 179(10), 1316-1324. K článku bolo publikované erratum (PMID 31589254). <a href="https://doi.org/10.1001/jamainternmed.2019.1501" target="_blank" rel="noopener noreferrer">DOI 10.1001/jamainternmed.2019.1501</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31282924/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://jamanetwork.com/journals/jamainternalmedicine/fullarticle/2737750" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Michael Denkinger, Wilma Knol, Antonio Cherubini, Anita Simonds, Christos Lionis, Denis Lacombe, Elena Petelos, Mary McCarthy, Patrick Ouvrard, Philip Van Kerrebroeck, Piotr Szymański, Amelia Cupelli, Andrea Laslop, Armin Koch, Bruno Sepodes, Carla Torre, Elina Rönnemaa, Ewa Bałkowiec-Iskra, Maria Teresa Herdeiro, Mário Miguel Rosa, Martine Trauffler, Nikica Mirošević Skvrce, Sabine Mayrhofer, Michael Berntgen, Ivana Silva, Francesca Cerreta. Inclusion of functional measures and frailty in the development and evaluation of medicines for older adults. The Lancet Healthy Longevity. 2023, 4(12), e724-e729. <a href="https://doi.org/10.1016/S2666-7568(23)00208-8" target="_blank" rel="noopener noreferrer">DOI 10.1016/S2666-7568(23)00208-8</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37977177/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2666756823002088" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Priya Vart, Jawad H Butt, Niels Jongs, Meir Schechter, Glenn M Chertow, David C Wheeler, Roberto Pecoits-Filho, Anna Maria Langkilde, Ricardo Correa-Rotter, Peter Rossing, John J V McMurray, Hiddo J L Heerspink. Efficacy and Safety of Dapagliflozin in Patients With Chronic Kidney Disease Across the Spectrum of Frailty. The Journals of Gerontology: Series A. 2024, 79(2), glad181. <a href="https://doi.org/10.1093/gerona/glad181" target="_blank" rel="noopener noreferrer">DOI 10.1093/gerona/glad181</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37527836/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/biomedgerontology/article/doi/10.1093/gerona/glad181/7235046" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kaitlin J Mayne, Rebecca J Sardell, Natalie Staplin, Parminder K Judge, Doreen Zhu, Emily Sammons, David Z I Cherney, Alfred K Cheung, Aldo P Maggioni, Masaomi Nangaku, Xavier Rossello, Katherine R Tuttle, Katsuhito Ihara, Tomoko Iwata, Christoph Wanner, Jonathan Emberson, David Preiss, Martin J Landray, Colin Baigent, Richard Haynes, William G Herrington, EMPA-KIDNEY Collaborative Group. Frailty, Multimorbidity, and Polypharmacy: Exploratory Analyses of the Effects of Empagliflozin from the EMPA-KIDNEY Trial. Clinical Journal of the American Society of Nephrology. 2024, 19(9), 1119-1129. <a href="https://doi.org/10.2215/CJN.0000000000000498" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.0000000000000498</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40179340/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ovid.com/10.2215/CJN.0000000000000498" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Tu N Nguyen, Jie Yu, Vlado Perkovic, Meg Jardine, Kenneth W Mahaffey, Clara K Chow, Clare Arnott, Richard I Lindley. The Efficacy and Safety of Canagliflozin by Frailty Status in Participants of the CANVAS and CREDENCE Trials. Journal of the American Geriatrics Society. 2025, 73(6), 1787-1796. <a href="https://doi.org/10.1111/jgs.19444" target="_blank" rel="noopener noreferrer">DOI 10.1111/jgs.19444</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40105285/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://agsjournals.onlinelibrary.wiley.com/doi/10.1111/jgs.19444" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Peter Rossing, Andreas L Birkenfeld, Paola Fioretto, Janet B McGill, Stefan D Anker, Bertram Pitt, Katja Rohwedder, Andrea Scalise, Charlie Scott, Gerasimos Filippatos, FIDELIO-DKD and FIGARO-DKD Investigators. Finerenone and Clinical Outcomes in CKD and Type 2 Diabetes by Frailty Index: FIDELITY Post Hoc Analysis. Clinical Journal of the American Society of Nephrology. 2025, 20(7), 968-977. <a href="https://doi.org/10.2215/CJN.0000000700" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.0000000700</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40315020/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ovid.com/10.2215/CJN.0000000700" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Rîme Bousetta, David A McAllister, Heather Wightman, Jim Lewsey, Peter Hanlon. Does the frailty index applied to randomised controlled trials really measure frailty? Age and Ageing. 2025, 54(10), afaf314. <a href="https://doi.org/10.1093/ageing/afaf314" target="_blank" rel="noopener noreferrer">DOI 10.1093/ageing/afaf314</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41134536/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/ageing/article/doi/10.1093/ageing/afaf314/8300892" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group. KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney International. 2024, 105(4S), S117-S314. <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253823007664" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Ken Farrington, Adrian Covic, Ionut Nistor, Filippo Aucella, Naomi Clyne, Leen De Vos, Andrew Findlay, Denis Fouque, Tomasz Grodzicki, Osasuyi Iyasere, Kitty J Jager, Hanneke Joosten, Juan Florencio Macias, Andrew Mooney, Evi Nagler, Dorothea Nitsch, Maarten Taal, James Tattersall, Marijke Stryckers, Dieneke van Asselt, Nele Van den Noortgate, Sabine van der Veer, Wim van Biesen. Clinical Practice Guideline on management of older patients with chronic kidney disease stage 3b or higher (eGFR&lt;45 mL/min/1.73 m2): a summary document from the European Renal Best Practice Group. Nephrology Dialysis Transplantation. 2017, 32(1), 9-16. <a href="https://doi.org/10.1093/ndt/gfw411" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfw411</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/28391313/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/ndt/article-lookup/doi/10.1093/ndt/gfw411" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Devika Nair, Ilana Mittleman, Juliana Magro, Benjamin Catanese, Mary F Hannan, Melissa D Hladek, Jingyao Hong, Nan-Su Huang, Matthew H Taylor, Karthik K Tennankore, Dawn F Wolfgram, Rasheeda K Hall, Mara McAdams-DeMarco, Kidney Disease Aging Research Collaborative. Frailty in Focus: A Scoping Review of Frailty Instruments from the Kidney Disease Aging Research Collaborative. Clinical Journal of the American Society of Nephrology. 2026, 21(5), 775-790. <a href="https://doi.org/10.2215/CJN.0000000998" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.0000000998</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41563838/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ovid.com/10.2215/CJN.0000000998" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Imre Demirhan, Micha Jongejan, Mathijs van Oevelen, Keanu Kiriwenno, Simon P Mooijaart, Marianne C Verhaar, Willem Jan W Bos, Hanneke Joosten, Trijntje T Cnossen, Marjolijn van Buren, Alferso C Abrahams, DIALOGICA Study Group. Clinical Frailty Scale, Surprise Question and 1-year Mortality in Older Patients with Advanced CKD. Kidney360. 2026, 7(1), 107-116. <a href="https://doi.org/10.34067/KID.0000000936" target="_blank" rel="noopener noreferrer">DOI 10.34067/KID.0000000936</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40839396/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ovid.com/10.34067/KID.0000000936" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
<p><small><em>Poznámka k dôkazom: Spracovaný narativný prehľad [1] bol overený v PubMed (PMID 42966593, typ Review, bez retrakcie či errata), v Crossrefe a OpenAlex. Plný text nebol dostupný (vydavateľ blokuje automatizovaný prístup), preto tvrdenia o prehľade vychádzajú z abstraktu a zo zoznamu literatúry v Crossrefe. Všetky čísla zo štyroch post hoc analýz [12, 13, 14, 15] boli overené v plných textoch v PubMed Central. Odporúčania KDIGO 2024 [17] boli overené v plnom texte. Ostatné zdroje boli overené v abstraktoch v PubMed. Percento krehkých v CREDENCE (84 %) je náš prepočet z údajov analýzy [14].</em></small></p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=klinicka-krehkost-cfs-mortalita-dialyza-validacia">Krehkosť hodnotená sestrou predpovedá mortalitu na dialýze: multicentrická validácia škály klinickej krehkosti</a></li>
<li><a href="article.php?slug=krehkost-negeriatricki-dialyzovani-pacienti-frail-skala">Krehkosť u dialyzovaných pacientov mladších než 65 rokov: čo prináša prierezová štúdia z Tbilisi</a></li>
<li><a href="article.php?slug=sglt2-starsi-pacienti-ckd">Inhibítory SGLT2 u starších pacientov s chronickou chorobou obličiek</a></li>
<li><a href="article.php?slug=polyfarmacia-depreskripcia-starsi-pacienti-ckd">Polyfarmácia a depreskripcia u starších pacientov s chronickou chorobou obličiek</a></li>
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
    'log_prefix' => 'add_krehkost-ckd-post-hoc-analyzy-sglt2-finerenon_article',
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
