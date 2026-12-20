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
    'title'        => 'Pomer bielkovín a albumínu ku kreatinínu v jednorazovej vzorke moču počas akútneho poškodenia obličiek',
    'slug'         => 'upcr-uacr-jednorazova-vzorka-moc-akutne-poskodenie-obliciek',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'V kohorte 100 hospitalizovaných pacientov sa UPCR a UACR v jednorazovej vzorke počas AKI zhodovali s 24-hodinovým zberom horšie než po zotavení a 24-hodinové vylučovanie nadhodnocovali o 36 až 56 %.',
    'content'      => <<<'HTML'
<p><strong>Počas aktívneho akútneho poškodenia obličiek (AKI) sa pomer bielkovín a kreatinínu (UPCR) ani pomer albumínu a kreatinínu (UACR) v jednorazovej vzorke moču nezhodoval dostatočne s 24-hodinovým zberom.</strong> V prospektívnej thajskej kohorte 100 hospitalizovaných dospelých bol Linov koeficient zhody počas AKI 0,68 pre UPCR a 0,81 pre UACR a po ústupe AKI sa zlepšil na 0,83 a 0,89. Hranice zhody boli počas AKI veľmi široké. Pomery z jednorazovej vzorky navyše systematicky nadhodnocovali 24-hodinové vylučovanie o 36 až 56 %, a to v aktívnej fáze aj po zotavení. [1]</p>
<p>Hranica tohto zistenia je zreteľná: ide o jedno centrum, iba o hospitalizovaných pacientov a o porovnanie meracích metód, nie o štúdiu klinických výsledkov. Práca nehovorí, že pomery v jednorazovej vzorke sú pri AKI nepoužiteľné. Hovorí, že presná hodnota počas neustáleného stavu je menej spoľahlivá, než ju v praxi zvyčajne čítame, a že pri rozhodnutiach, ktoré stoja na konkrétnom čísle, treba pamätať na fázu ochorenia. [1]</p>
<p>Plný text článku nebol pri príprave dostupný. Všetky údaje o štúdii pochádzajú zo štruktúrovaného abstraktu v PubMed a metadát vydavateľa. Výklad mechanizmov a praktické dôsledky sú preto zreteľne oddelené od toho, čo štúdia priamo ukázala.</p>
<figure>
<a href="img/upcr-uacr-jednorazova-vzorka-moc-akutne-poskodenie-obliciek.webp" rel="noopener noreferrer" target="_blank"><img src="img/upcr-uacr-jednorazova-vzorka-moc-akutne-poskodenie-obliciek.webp" alt="Ilustračná scéna: skúmavka so vzorkou moču, nádoba na 24-hodinový zber a priesvitná oblička s glomerulom." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná poloschematická scéna k porovnaniu jednorazovej vzorky moču a 24-hodinového zberu. Nejde o snímku konkrétneho pacienta ani výrobku.</figcaption>
</figure>
<h2>Na čom stojí pomer v jednorazovej vzorke</h2>
<p>Koncentrácia bielkovín alebo albumínu v moči sama osebe veľa nepovie, pretože závisí od toho, koľko vody obličky práve vylučujú. Rovnaké denné vylučovanie albumínu dá v zriedenom moči nízku a v koncentrovanom moči vysokú koncentráciu. Pomer ku kreatinínu v tej istej vzorke tento vplyv riedenia z veľkej časti odstraňuje: kreatinín sa zriedi alebo zahustí rovnako ako bielkovina. [2]</p>
<p>Pomer však nemeria vylučovanie za čas. Meria podiel dvoch koncentrácií a na denné vylučovanie ho prepočítavame cez predpoklad, že sa kreatinín vylučuje stálou rýchlosťou. Odporúčanie KDIGO (Kidney Disease: Improving Global Outcomes) z roku 2024 to uvádza výslovne: číselná zhoda UACR v mg/g s vylučovaním albumínu v mg/d stojí na predpoklade, že vylučovanie kreatinínu je približne 1 g/d (10 mmol/d). Pri nízkom vylučovaní kreatinínu pomer stratu albumínu alebo bielkovín nadhodnotí, pri vysokom ju podhodnotí. [2]</p>
<p>V praxi to vyjadruje jednoduchý vzťah: denné vylučovanie bielkovín sa približne rovná UPCR vynásobenému skutočným denným vylučovaním kreatinínu. Ak pacient vylučuje namiesto predpokladaného 1 g kreatinínu len 0,6 g za deň, pomer 1,0 g/g zodpovedá približne 0,6 g bielkovín za deň, nie 1,0 g. Ide o odvodený ilustračný výpočet, nie o údaj zo štúdie.</p>
<p>Klasická práca Ginsberga a kolegov z roku 1983, ktorá rozšírila používanie UPCR, opísala dobrú koreláciu so 24-hodinovým zberom na 46 vzorkách. Autori však už vtedy podmienili hranice pre nefrotickú (viac ako 3,5 mg/mg) a fyziologickú (menej ako 0,2 mg/mg) proteinúriu stabilnou funkciou obličiek a upozornili na rozdiely vo vylučovaní kreatinínu medzi ľuďmi. [3] Pri AKI je práve táto podmienka porušená.</p>
<h2>Prečo AKI narúša predpoklad ustáleného stavu</h2>
<p>V ustálenom stave sa denne vylúči toľko kreatinínu, koľko ho svalová hmota vytvorí, a bilancia kreatinínu je nulová. Keď glomerulová filtrácia náhle klesne, tvorba kreatinínu pokračuje, no vylučovanie klesne. Kreatinín sa hromadí v tele a jeho sérová koncentrácia stúpa dovtedy, kým sa vylučovanie pri vyššej plazmatickej koncentrácii znovu nevyrovná s tvorbou. Počas tejto doby je bilancia kreatinínu kladná a vylučovanie kreatinínu je nižšie než jeho tvorba. Pri zotavovaní je to naopak: filtrácia stúpne skôr, než sa sérová koncentrácia stihne znížiť, a vylučovanie môže prechodne prevýšiť tvorbu.</p>
<p>Waikar a Bonventre túto kinetiku modelovali na princípe hmotnostnej bilancie. Dvadsaťštyri hodín po 90-percentnom poklese klírensu kreatinínu stúpol sérový kreatinín v simulácii o 246 % pri normálnej východiskovej funkcii, ale len o 47 % pri chronickej chorobe obličiek (CKD) štádia 4. Absolútny vzostup bol pritom takmer rovnaký, približne 1,8 až 2,0 mg/dl. [4] Pre tému tohto článku z toho vyplýva, že rýchlosť a rozsah zmien vo vylučovaní kreatinínu závisia od východiskovej funkcie aj od závažnosti poškodenia.</p>
<p>Tí istí autori v roku 2010 ukázali, že normalizácia močových biomarkerov ku kreatinínu je pri meniacej sa glomerulovej filtrácii zaťažená touto dynamikou. V časovaných zberoch hospitalizovaných pacientov s meniacou sa filtráciou alebo s kritickým ochorením sa vylučovanie kreatinínu výrazne líšilo medzi pacientmi aj u toho istého pacienta v čase. Podľa klinickej situácie môže pomer ku kreatinínu skutočné vylučovanie biomarkera nadhodnotiť aj podhodnotiť. Autori výslovne uviedli, že sa to týka aj albumínu, a za najpresnejší spôsob kvantifikácie považovali časovaný zber moču. [5]</p>
<p>K tomu pristupujú faktory, ktoré nesúvisia s filtráciou. Hospitalizovaní pacienti môžu mať znížený príjem potravy, úbytok svalovej hmoty a premenlivú diurézu. Tabuľka 16 odporúčania KDIGO 2024 uvádza medzi príčinami falošne vysokého UACR a UPCR nízku hmotnosť, nízky príjem bielkovín a výslovne aj nižšie vylučovanie kreatinínu pri AKI. [2]</p>
<h2>Koncentrácia, pomer a vylučovanie za čas</h2>
<p>V klinickej reči sa tieto pojmy často zlievajú, hoci každý odpovedá na inú otázku. Koncentrácia albumínu alebo bielkovín (mg/l) opisuje vzorku a závisí od diurézy. Pomer ku kreatinínu (mg/g, mg/mmol, g/g) je odhad, ktorý riedenie koriguje, no nesie predpoklad stáleho vylučovania kreatinínu. Vylučovanie za čas (mg/d, g/d) z časovaného zberu je priame meranie toho, koľko bielkoviny obličky za daný čas skutočne vylúčili, a od kreatinínu nezávisí. [2, 5]</p>
<p>Dvadsaťštyrihodinový zber má vlastné slabiny. KDIGO 2024 ho označuje za rozhodujúci spôsob dôkazu albuminúrie, súčasne však pripomína, že časované vzorky sa často zbierajú chybne, a ako prvý test preto odporúča vzorku prvého ranného moču. [2] Úplnosť zberu sa bežne posudzuje podľa množstva vylúčeného kreatinínu. Pri AKI je však nízke vylučovanie kreatinínu skutočné, nie je len znakom neúplného zberu, takže táto kontrola stráca časť svojej výpovednej hodnoty. Ide o interpretáciu odvodenú z kinetiky kreatinínu, štúdia ju v abstrakte nerieši. [5]</p>
<h2>Albuminúria nie je proteinúria</h2>
<p>UACR meria jednu bielkovinu, ktorá pri glomerulovom poškodení prevláda. UPCR zachytáva všetky bielkoviny vrátane bielkovín s nízkou molekulovou hmotnosťou, ktoré sa za normálnych okolností filtrujú a v proximálnom tubule takmer úplne spätne vstrebávajú. KDIGO 2024 pripomína, že pri meraní iba albumínu môže uniknúť neglomerulová proteinúria, teda tubulová proteinúria alebo proteinúria z nadprodukcie. [2] Odporúčanie KDIGO 2021 pre glomerulové choroby uvádza, že pri glomerulonefritíde tvorí albumín priemerne asi 65 % celkových bielkovín v moči a že prepočet medzi albumínom a celkovými bielkovinami je pri vylučovaní bielkovín pod 500 mg/d nespoľahlivý. [6]</p>
<p>Pri AKI s tubulovým poškodením je preto rozumné očakávať, že sa UPCR a UACR budú správať odlišne a že vyššia celková proteinúria nemusí znamenať glomerulovú chorobu. Štúdia tento rozdiel v abstrakte nerozkladá. Je však v súlade s tým, že zhoda s 24-hodinovým zberom bola počas AKI horšia pre UPCR (koeficient 0,68) než pre UACR (0,81). [1] Prečo to tak bolo, abstrakt nevysvetľuje. Zložitejšie zloženie bielkovín v moči a analytické vlastnosti stanovenia celkových bielkovín, na ktoré upozorňuje KDIGO 2024, sú možným vysvetlením, nie overeným záverom. [2]</p>
<h2>Čo bolo známe o zhode pomerov s 24-hodinovým zberom</h2>
<p>Validačné práce mimo AKI ukazujú dobrú koreláciu, no horšiu zhodu jednotlivých hodnôt. Systematický prehľad 16 štúdií z roku 2005, prevažne u pacientiek s preeklampsiou a pacientov s ochorením obličiek, našiel citlivosť UPCR pre významnú proteinúriu od 69 do 96 % a špecificitu od 41 do 97 %. Autori uzavreli, že UPCR je užitočný najmä na vylúčenie významnej proteinúrie. [7]</p>
<p>V kohorte NEPTUNE (Nephrotic Syndrome Study Network) s biopticky overenými glomerulovými chorobami bola pri 827 párových meraniach u 302 pacientov korelácia medzi UPCR a 24-hodinovým vylučovaním len stredná: r = 0,60 u dospelých a 0,67 u detí. Po logaritmickej transformácii sa zlepšila na 0,85 a 0,82. [8] Aj pri glomerulovej proteinúrii mimo AKI teda môže jednotlivá hodnota UPCR od 24-hodinového vylučovania podstatne odbočiť.</p>
<p>Pri albuminúrii nízkeho stupňa ukázali Witte a kolegovia na 241 účastníkoch, že UACR z prvého ranného moču sa s 24-hodinovým vylučovaním zhoduje lepšie než náhodná vzorka. Prevalencia mikroalbuminúrie bola 10,0 % podľa 24-hodinového zberu, 7,5 % podľa prvého ranného moču a 22,4 % podľa UACR v náhodnej vzorke. [9] Aj tu náhodná vzorka nadhodnocovala, hoci z iných dôvodov než pri AKI.</p>
<p>V tehotenstve pri podozrení na preeklampsiu zahrnula metaanalýza z roku 2012 dvadsať štúdií s 2 978 ženami. Plocha pod súhrnnou krivkou ROC pre UPCR bola 0,69 a žiadna hranica nedosiahla súhrnnú citlivosť aj špecificitu nad 80 %. Autori zdôraznili veľkú heterogenitu medzi štúdiami. [10]</p>
<p>U príjemcov transplantovanej obličky korelovala v práci z jedného španielskeho centra s 8 549 vzorkami od 472 pacientov hodnota UPCR s 24-hodinovou proteinúriou s r = 0,76, no pri proteinúrii nad 1 g/24 h ju UPCR nadhodnocoval. [11] Malá retrospektívna práca so 46 príjemcami naznačila, že úprava UPCR podľa odhadnutého vylučovania kreatinínu zlepšuje koreláciu s 24-hodinovým zberom (r = 0,87 oproti 0,77). [12]</p>
<p>Nová thajská štúdia pridáva do tohto obrazu chýbajúcu situáciu: neustálený stav pri aktívnom AKI. Ako referenciu nepoužila len 24-hodinový zber, ale aj porovnanie s tými istými pacientmi po ústupe AKI. [1]</p>
<h2>Dizajn štúdie</h2>
<p>Suwatronnakorn a kolegovia z Chulalongkornovej univerzity v Bangkoku zaradili do prospektívnej párovej kohortovej štúdie 100 hospitalizovaných dospelých s AKI. Aktívnu fázu AKI definovali ako obdobie od diagnózy po ústup. Ústup znamenal návrat sérového kreatinínu na východiskovú hodnotu alebo na hodnotu aspoň o 50 % nižšiu než vrchol, pretrvávajúci najmenej 48 hodín. [1]</p>
<p>Sledovaným výsledkom bola zhoda a spoľahlivosť UPCR a UACR v jednorazovej vzorke v porovnaní s hodnotami z 24-hodinového zberu. Autori použili Linov koeficient zhody (CCC, concordance correlation coefficient) a analýzu podľa Blanda a Altmana, ktorá kvantifikuje systematickú odchýlku a náhodnú chybu. Hranice zhody definovali ako rozsah, v ktorom sa očakáva 95 % rozdielov medzi oboma metódami. [1]</p>
<p>Na rozdiel od bežného korelačného koeficientu CCC zohľadňuje aj systematický posun: dve metódy môžu spolu tesne korelovať, a predsa sa trvalo líšiť o tretinu. CCC 1,0 znamená dokonalú zhodu. Abstrakt neuvádza počet párových meraní na pacienta, načasovanie odberov, rozloženie štádií AKI, typ laboratórnych metód ani to, či sa koeficienty počítali na logaritmovaných hodnotách. [1]</p>
<h2>Výsledky</h2>
<div class="table-responsive" role="region" aria-label="Zhoda pomerov v jednorazovej vzorke s 24-hodinovým zberom počas AKI a po jeho ústupe" tabindex="0">
<table>
<thead>
<tr><th scope="col">Ukazovateľ</th><th scope="col">Počas aktívneho AKI</th><th scope="col">Po ústupe AKI</th></tr>
</thead>
<tbody>
<tr><td>CCC pre UACR</td><td>0,81</td><td>0,89</td></tr>
<tr><td>CCC pre UPCR</td><td>0,68</td><td>0,83</td></tr>
<tr><td>Hranice zhody pre UACR</td><td>0,22 až 8,37</td><td>0,40 až 5,48</td></tr>
<tr><td>Hranice zhody pre UPCR</td><td>0,31 až 7,99</td><td>0,47 až 4,91</td></tr>
<tr><td>Systematické nadhodnotenie oproti 24-hodinovému zberu</td><td colspan="2">36 až 56 % v oboch fázach</td></tr>
</tbody>
</table>
</div>
<p>Pomery z jednorazovej vzorky sa počas AKI od 24-hodinového zberu líšili viac než po zotavení. Zlepšenie spoľahlivosti po ústupe AKI bolo podľa autorov štatisticky významné (P = 0,001). Hranice zhody sa po ústupe významne zúžili. [1]</p>
<p>Abstrakt neuvádza jednotky hraníc zhody. Ich podoba, hodnoty okolo 1 a asymetrické rozpätie, zodpovedá Blandovej a Altmanovej analýze na logaritmickej škále, vyjadrenej ako podiel hodnoty z jednorazovej vzorky a hodnoty z 24-hodinového zberu. Pri takomto čítaní by počas AKI mohol pomer v jednorazovej vzorke u jednotlivého pacienta ležať približne od pätiny po osemnásobok skutočného denného vylučovania. Ide o našu interpretáciu, ktorú bez plného textu nemožno potvrdiť.</p>
<p>Systematické nadhodnotenie o 36 až 56 % pretrvávalo aj po ústupe AKI. Návrat k ustálenému stavu teda zlepšil presnosť, keďže rozptyl rozdielov sa zmenšil, no systematický posun neodstránil. Nespoľahlivosť pomerov bola najvýraznejšia u pacientov so zachovanou východiskovou funkciou obličiek, pri závažnom AKI a pri hemodynamických príčinách AKI. [1]</p>
<h2>Ako výsledky čítať</h2>
<p><strong>Čo ukazujú dáta.</strong> Počas aktívneho AKI je zhoda UPCR a UACR s 24-hodinovým zberom horšia než po zotavení, rozptyl individuálnych rozdielov je veľký a pomery v oboch fázach v priemere nadhodnocujú 24-hodinové vylučovanie. UPCR sa správal horšie než UACR. [1]</p>
<p><strong>Interpretácia autorov.</strong> Pomery v jednorazovej vzorke sú počas aktívneho AKI významne nepresné a pri určovaní východiskovej proteinúrie alebo pri sledovaní odpovede na liečbu počas AKI je potrebná opatrnosť. [1]</p>
<p><strong>Hypotézy, ktoré štúdia priamo netestovala.</strong> Najväčšia nestabilita pri zachovanej východiskovej funkcii a pri závažnom AKI je v súlade s kinetikou kreatinínu: pri normálnej východiskovej funkcii a veľkom poklese filtrácie sa vylučovanie kreatinínu mení najrýchlejšie a najviac. [4] Hemodynamické AKI sa často spája s rýchlymi zmenami filtrácie, diurézy a koncentrácie moču v priebehu dňa, takže jednorazová vzorka zachytí len krátky úsek premenlivého deja. Pretrvávajúce nadhodnotenie aj po ústupe AKI je zlučiteľné s nízkym vylučovaním kreatinínu u hospitalizovaných pacientov so zníženým príjmom potravy a svalovou hmotou, teda s faktorom, ktorý KDIGO 2024 uvádza ako príčinu falošne vysokého pomeru. [2] Z abstraktu nie je jasné, či autori vylučovanie kreatinínu analyzovali priamo.</p>
<p><strong>Neistota.</strong> Ústup AKI bol definovaný sérovým kreatinínom, ktorý nemusí odrážať úplné zotavenie, na čo upozorňujú aj autori. Nevieme, ako sa overovala úplnosť 24-hodinových zberov, a nevieme, ako veľmi sa výsledky menia podľa výšky proteinúrie. Pri nízkych hodnotách môže mať rovnaký relatívny rozdiel malý klinický význam, pri hraničných hodnotách okolo rozhodovacích prahov môže zmeniť kategóriu. [1]</p>
<h2>Čo hovoria odporúčania</h2>
<p><strong>KDIGO 2024 pre CKD.</strong> Na úvodné vyšetrenie albuminúrie odporúča UACR, prednostne z prvého ranného moču v strednom prúde. Ak sa meria celková bielkovina, uprednostňuje UPCR. Pozitívny nález UACR aspoň 30 mg/g (3 mg/mmol) v náhodnej vzorke odporúča potvrdiť vzorkou prvého ranného moču. Pri výrazne odlišnej tvorbe kreatinínu pripúšťa časovaný zber alebo prepočet cez odhadnuté vylučovanie kreatinínu, ak by výsledok zmenil klinické rozhodnutie. AKI uvádza medzi stavmi, pri ktorých je pomer falošne zvýšený. [2]</p>
<p><strong>KDIGO 2021 pre glomerulové choroby.</strong> Pri pacientoch, u ktorých sa začína alebo zintenzívňuje imunosupresia, alebo pri zmene klinického stavu odporúča stanoviť celkové vylučovanie bielkovín z 24-hodinového zberu. Ak zber nie je možný, odporúča UPCR z alikvotu zamýšľaného 12- až 24-hodinového zberu alebo z prvého ranného moču. Náhodné jednorazové stanovenie UPCR pri glomerulonefritíde neodporúča, pokiaľ sa vzorka neodoberá v rovnakom čase dňa, za podobnej fyzickej aktivity a u stabilného pacienta. Prvý ranný moč podľa tohto odporúčania podhodnocuje 24-hodinové vylučovanie približne o 20 %. [6]</p>
<p><strong>KDIGO 2012 pre AKI.</strong> Proteinúriu uvádza v tabuľke markerov poškodenia obličiek pri akútnom ochorení obličiek aj pri CKD a odporúča zhodnotiť pacienta 3 mesiace po AKI z hľadiska ústupu, vzniku alebo zhoršenia CKD. Spôsob kvantifikácie proteinúrie počas AKI nerieši. [13]</p>
<p>Systematický prehľad Leveyho a kolegov, ktorý zhrnul odporúčania na detekciu a stratifikáciu akútnych aj chronických ochorení obličiek, uvádza, že ak treba albuminúriu potvrdiť pre denné kolísanie alebo pre stavy ovplyvňujúce vylučovanie kreatinínu, má sa merať vylučovanie albumínu z časovaného zberu. [14] Nová štúdia tento princíp prvýkrát kvantifikuje priamo počas aktívneho AKI. [1]</p>
<h2>Praktické dôsledky</h2>
<h3>Podozrenie na glomerulopatiu počas AKI</h3>
<p>Pacient s AKI a vysokým UPCR je bežná situácia na internom oddelení aj na nefrologickej konzultácii. Výsledky štúdie podporujú opatrnosť pri doslovnom čítaní čísla. Hodnota v nefrotickom pásme počas AKI môže reálne denné vylučovanie nadhodnotiť a celková bielkovina môže obsahovať podstatnú tubulovú zložku. Súčasné stanovenie UACR pomáha odhadnúť, aký podiel proteinúrie je albumínový. Hodnotu treba čítať spolu s močovým sedimentom, sérovým albumínom, sérologickým vyšetrením a klinickým priebehom. [1, 2, 6]</p>
<h3>Indikácia biopsie</h3>
<p>Rozhodnutie o biopsii pri AKI nestojí na presnej výške proteinúrie, ale na celkovom klinickom obraze: aktívny sediment, sérologické nálezy, priebeh a nevysvetlené zhoršovanie funkcie. Štúdia nehodnotila, či by iný spôsob merania proteinúrie zmenil indikáciu biopsie. Z jej výsledkov však vyplýva, že ak má proteinúria rozhodnúť pri hraničnom náleze, napríklad pri odhade, či ide o nefrotický syndróm, je rozumné ju kvantifikovať 24-hodinovým zberom, ako odporúča KDIGO 2021 pred začatím imunosupresie. [1, 6]</p>
<h3>Sledovanie odpovede na liečbu</h3>
<p>Pri glomerulonefritíde so súčasným AKI, napríklad pri lupusovej nefritíde alebo vaskulitíde, sa v prvých týždňoch liečby mení proteinúria aj filtrácia. Ak sa so zotavením zvyšuje vylučovanie kreatinínu, môže UPCR klesnúť aj bez rovnako veľkého poklesu skutočného vylučovania bielkovín, a naopak. Ide o odvodenú interpretáciu, nie o výsledok štúdie. Zodpovedá však záveru autorov, že pri sledovaní odpovede na liečbu počas AKI je potrebná opatrnosť. [1, 5] Zmenu proteinúrie v tomto období je vhodné potvrdiť opakovaným meraním za porovnateľných podmienok alebo časovaným zberom.</p>
<h3>Zápis východiskovej proteinúrie</h3>
<p>Hodnota UPCR alebo UACR nameraná počas hospitalizácie s AKI sa často dostane do prepúšťacej správy ako východisková proteinúria a ďalší lekár ju porovnáva s ambulantnými hodnotami. Praktické je pri takom výsledku uviesť, že bol získaný počas aktívneho AKI, a hodnotu po stabilizácii zopakovať. [1]</p>
<p>Na meraní po AKI záleží. V kohorte ASSESS-AKI (Assessment, Serial Evaluation, and Subsequent Sequelae in Acute Kidney Injury) s 1 538 účastníkmi, z ktorých 769 malo počas hospitalizácie AKI, sa UACR stanovoval priemerne 91 dní po prepustení. Pri mediáne sledovania 4,7 roka sa každé zdvojnásobenie UACR spájalo s vyšším rizikom progresie choroby obličiek (pomer rizík, HR, 1,53; 95 % interval spoľahlivosti, IS, 1,45 až 1,62). U pacientov po AKI mal UACR C-štatistiku 0,82. [15] V kohorte CRIC (Chronic Renal Insufficiency Cohort) s 554 pacientmi s CKD, u ktorých sa UPCR meral do jedného roka po AKI (medián 147 dní), sa každé zdvojnásobenie UPCR spájalo s rizikom progresie s HR 2,99 (95 % IS 2,54 až 3,52) a C-štatistikou 0,80. Používanie inhibítorov systému renín-angiotenzín po AKI kleslo. [16] Ide o observačné asociácie. Spolu s novou štúdiou však podporujú rozdelenie úloh: počas AKI pomer len orientačne, po stabilizácii ako východisko pre ďalšie rozhodovanie.</p>
<h2>Osobitné skupiny</h2>
<p><strong>Pacienti so zachovanou východiskovou funkciou.</strong> Podľa abstraktu boli pomery najmenej spoľahlivé práve u nich. [1] Paradoxne ide o pacientov, u ktorých by sa zvýšená proteinúria počas AKI najľahšie interpretovala ako nová glomerulová choroba.</p>
<p><strong>Starší a krehkí pacienti.</strong> Pri nízkej svalovej hmote a nízkom príjme bielkovín je vylučovanie kreatinínu nízke aj bez AKI, takže pomer vylučovanie nadhodnocuje. [2] Pri AKI sa oba vplyvy môžu sčítať. Štúdia neuvádza analýzu podľa veku ani svalovej hmoty.</p>
<p><strong>Príjemcovia transplantovanej obličky.</strong> Waikar a kolegovia výslovne uviedli zlú funkciu štepu medzi situáciami, v ktorých nízke vylučovanie kreatinínu ovplyvňuje pomer ku kreatinínu. [5] Oneskorený nástup funkcie štepu alebo akútne zhoršenie funkcie sú typickým neustáleným stavom. Aj mimo AKI UPCR u príjemcov pri vyššej proteinúrii nadhodnocuje 24-hodinové vylučovanie. [11] Či platia thajské výsledky aj pre transplantovanú obličku, štúdia podľa abstraktu nehodnotila.</p>
<p><strong>Dialyzovaní pacienti.</strong> Nová štúdia sa pacientov na udržiavacej dialýze netýka. Pacienti s AKI vyžadujúcim dialýzu sú však typickým príkladom neustáleného stavu a ich zaradenie v kohorte abstrakt nešpecifikuje. [1]</p>
<p><strong>Tehotné ženy.</strong> Abstrakt neuvádza, či boli tehotné ženy zaradené. Pri preeklampsii je diagnostická presnosť UPCR aj bez AKI heterogénna. [10] AKI v tehotenstve preto vyžaduje osobitnú opatrnosť pri čítaní pomeru.</p>
<h2>Čo z toho vyplýva pre slovenskú prax</h2>
<p>Pomer bielkovín alebo albumínu ku kreatinínu zostáva rozumným prvým testom aj u hospitalizovaného pacienta s AKI. Je lacný, rýchly a pri veľkých rozdieloch, napríklad pri zjavne masívnej proteinúrii alebo pri jej neprítomnosti, dáva užitočnú orientáciu. Nemá sa však čítať ako presné denné vylučovanie.</p>
<ul>
<li>Pri výsledku UPCR alebo UACR počas aktívneho AKI uvádzať v dokumentácii, v akej fáze AKI bol získaný.</li>
<li>Ak má proteinúria rozhodnúť o biopsii alebo o začatí či zintenzívnení imunosupresie, uprednostniť 24-hodinový zber, ideálne so stanovením UPCR aj v alikvote zberu. [6]</li>
<li>Pri rozdiele medzi UPCR a UACR zvážiť tubulovú zložku proteinúrie. [2, 6]</li>
<li>Po ústupe AKI zopakovať UACR alebo UPCR, prednostne z prvého ranného moču, a výsledok použiť ako východisko pre ďalšie sledovanie a nefroprotektívnu liečbu. [2, 13, 15, 16]</li>
<li>Pri pacientoch s veľmi nízkou alebo veľmi vysokou svalovou hmotou mať na pamäti, že pomer je skreslený aj mimo AKI. [2]</li>
</ul>
<p>Štúdia nedáva dôvod meniť laboratórne metódy. Užitočná môže byť poznámka pri výsledku alebo v internom postupe, že pomer v jednorazovej vzorke predpokladá ustálenú funkciu obličiek.</p>
<h2>Limity</h2>
<ul>
<li>Spracované len zo štruktúrovaného abstraktu. Plný text nebol dostupný, takže chýbajú údaje o počte meraní, načasovaní odberov, štádiách AKI, metódach stanovenia a kontrole úplnosti 24-hodinových zberov.</li>
<li>Jedno centrum v Thajsku a výlučne hospitalizovaní pacienti. Podľa autorov to obmedzuje prenos na miernejšie AKI v ambulantnej starostlivosti.</li>
<li>Ústup AKI bol definovaný sérovým kreatinínom, ktorý nemusí odrážať úplné zotavenie.</li>
<li>Kohorta so 100 pacientmi obmedzuje presnosť podskupinových analýz podľa východiskovej funkcie, závažnosti a príčiny AKI.</li>
<li>Referenčný 24-hodinový zber je sám zaťažený chybou zberu, osobitne u hospitalizovaných pacientov.</li>
<li>Štúdia porovnáva meracie metódy. Nehodnotí, či by iný spôsob merania zmenil diagnózu, indikáciu biopsie, liečbu alebo klinické výsledky.</li>
<li>Jednotky a stupnica hraníc zhody nie sú v abstrakte uvedené. Ich výklad ako podielu hodnôt je naša interpretácia.</li>
</ul>
<h2>Záver</h2>
<p>Pomery UPCR a UACR v jednorazovej vzorke moču predpokladajú ustálené vylučovanie kreatinínu, ktoré pri aktívnom AKI neplatí. Prospektívna kohorta 100 hospitalizovaných pacientov ukázala horšiu zhodu s 24-hodinovým zberom počas AKI než po zotavení, s Linovým koeficientom 0,68 pre UPCR a 0,81 pre UACR, veľmi široké hranice zhody a systematické nadhodnotenie o 36 až 56 %. Výsledky sú zatiaľ z jedného centra a dostupné len v rozsahu abstraktu. V praxi z nich vyplýva čítať pomer počas AKI orientačne, pri rozhodnutiach o biopsii a imunosupresii uprednostniť časovaný zber a východiskovú proteinúriu stanoviť až po stabilizácii funkcie obličiek.</p>
<hr>
<p><em>Článok je určený zdravotníckym pracovníkom. Nenahrádza individuálne posúdenie pacienta.</em></p>
<h2>Zdroje</h2>
<ol>
<li><small><em>Banpot Suwatronnakorn, Aschariya Wipattanakitcharoen, Thunyatorn Wuttiputhanun, Asada Leelahavanichkul, Natavudh Townamchai, Yingyos Avihingsanon, Suwasin Udomkarnjananun. Reliability of Spot Urine Protein-to-Creatinine and Urine Albumin-to-Creatinine Ratios in Acute Kidney Injury: A Cohort Study. American Journal of Kidney Diseases. 2027, 89(1), 74-84.e1. <a href="https://doi.org/10.1053/j.ajkd.2026.06.026" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2026.06.026</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42901297/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ajkd.org/article/S0272-6386(26)01180-7/fulltext" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group. KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney International. 2024, 105(4S), S117-S314. <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253823007664" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>J M Ginsberg, B S Chang, R A Matarese, S Garella. Use of single voided urine samples to estimate quantitative proteinuria. The New England Journal of Medicine. 1983, 309(25), 1543-1546. <a href="https://doi.org/10.1056/NEJM198312223092503" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJM198312223092503</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/6656849/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nejm.org/doi/abs/10.1056/NEJM198312223092503" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Sushrut S Waikar, Joseph V Bonventre. Creatinine kinetics and the definition of acute kidney injury. Journal of the American Society of Nephrology. 2009, 20(3), 672-679. <a href="https://doi.org/10.1681/ASN.2008070669" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.2008070669</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/19244578/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ovid.com/00001751-200903000-00030" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Sushrut S Waikar, Venkata S Sabbisetti, Joseph V Bonventre. Normalization of urinary biomarkers to creatinine during changes in glomerular filtration rate. Kidney International. 2010, 78(5), 486-494. <a href="https://doi.org/10.1038/ki.2010.165" target="_blank" rel="noopener noreferrer">DOI 10.1038/ki.2010.165</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/20555318/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S008525381554564X" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) Glomerular Diseases Work Group. KDIGO 2021 Clinical Practice Guideline for the Management of Glomerular Diseases. Kidney International. 2021, 100(4S), S1-S276. <a href="https://doi.org/10.1016/j.kint.2021.05.021" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2021.05.021</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34556256/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253821005627" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Christopher P Price, Ronald G Newall, James C Boyd. Use of protein:creatinine ratio measurements on random urine samples for prediction of significant proteinuria: a systematic review. Clinical Chemistry. 2005, 51(9), 1577-1586. <a href="https://doi.org/10.1373/clinchem.2005.049742" target="_blank" rel="noopener noreferrer">DOI 10.1373/clinchem.2005.049742</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/16020501/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/clinchem/article/51/9/1577/5629961" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Marie C Hogan, Heather N Reich, Peter J Nelson, Sharon G Adler, Daniel C Cattran, Gerald B Appel, Debbie S Gipson, Matthias Kretzler, Jonathan P Troost, John C Lieske. The relatively poor correlation between random and 24-hour urine protein excretion in patients with biopsy-proven glomerular diseases. Kidney International. 2016, 90(5), 1080-1089. <a href="https://doi.org/10.1016/j.kint.2016.06.020" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2016.06.020</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/27528553/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S008525381630309X" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Elsbeth C Witte, Hiddo J Lambers Heerspink, Dick de Zeeuw, Stephan J L Bakker, Paul E de Jong, Ronald Gansevoort. First morning voids are more reliable than spot urine samples to assess microalbuminuria. Journal of the American Society of Nephrology. 2009, 20(2), 436-443. <a href="https://doi.org/10.1681/ASN.2008030292" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.2008030292</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/19092125/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ovid.com/00001751-200902000-00026" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>R K Morris, R D Riley, M Doug, J J Deeks, M D Kilby. Diagnostic accuracy of spot urinary protein and albumin to creatinine ratios for detection of significant proteinuria or adverse pregnancy outcome in patients with suspected pre-eclampsia: systematic review and meta-analysis. BMJ. 2012, 345, e4342. <a href="https://doi.org/10.1136/bmj.e4342" target="_blank" rel="noopener noreferrer">DOI 10.1136/bmj.e4342</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/22777026/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.bmj.com/lookup/doi/10.1136/bmj.e4342" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>C Rodelo-Haad, E Esquivias-Motta, M L Agüera, P Aljama, A Rodríguez-Benot. 24-Hour Proteinuria Versus Spot Protein-Creatinine Ratio for Kidney Transplant Management in Clinical Practice. Transplantation Proceedings. 2018, 50(2), 560-564. <a href="https://doi.org/10.1016/j.transproceed.2017.09.071" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.transproceed.2017.09.071</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/29579852/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0041134517309429" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Gabriel Ledesma, Verónica Mercado, Gilda Carreño, Raquel Díaz, Angel Gallegos, Yesika Amezquita, Rocío Echarri, Yolanda Hernández, Silvia Caldés, Carmen Bollain, Antonio Cirugeda. Comparison of 24-Hour Proteinuria Quantification With Protein-to-Creatinine Ratio in Spot Urine and Protein-to-Creatinine Ratio Adjusted to Estimated Creatinine Excretion Rate in Kidney Transplant Recipients. Transplantation Proceedings. 2026, 58(2), 249-251. <a href="https://doi.org/10.1016/j.transproceed.2025.11.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.transproceed.2025.11.018</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41672850/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0041134526000473" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) Acute Kidney Injury Work Group. KDIGO Clinical Practice Guideline for Acute Kidney Injury. Kidney International Supplements. 2012, 2(1), 1-138. <a href="https://kdigo.org/wp-content/uploads/2016/10/KDIGO-2012-AKI-Guideline-English.pdf" target="_blank" rel="noopener noreferrer">Vydavateľ (KDIGO, PDF)</a></em></small></li>
<li><small><em>Andrew S Levey, Cassandra Becker, Lesley A Inker. Glomerular filtration rate and albuminuria for detection and staging of acute and chronic kidney disease in adults: a systematic review. JAMA. 2015, 313(8), 837-846. <a href="https://doi.org/10.1001/jama.2015.0602" target="_blank" rel="noopener noreferrer">DOI 10.1001/jama.2015.0602</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/25710660/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://jama.jamanetwork.com/article.aspx?doi=10.1001/jama.2015.0602" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Chi-Yuan Hsu, Vernon M Chinchilli, Steven Coca, Prasad Devarajan, Nasrollah Ghahramani, Alan S Go, Raymond K Hsu, T Alp Ikizler, James Kaufman, Kathleen D Liu, Chirag R Parikh, W Brian Reeves, Mark Wurfel, Michael Zappitelli, Paul L Kimmel, Edward D Siew, ASSESS-AKI Investigators. Post-Acute Kidney Injury Proteinuria and Subsequent Kidney Disease Progression: The Assessment, Serial Evaluation, and Subsequent Sequelae in Acute Kidney Injury (ASSESS-AKI) Study. JAMA Internal Medicine. 2020, 180(3), 402-410. <a href="https://doi.org/10.1001/jamainternmed.2019.6390" target="_blank" rel="noopener noreferrer">DOI 10.1001/jamainternmed.2019.6390</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31985750/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://jamanetwork.com/journals/jamainternalmedicine/fullarticle/2759742" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Yuenting Diana Kwong, Kathleen D Liu, Ian E McCoy, Anthony N Muiru, Matthew R Weir, Mark L Unruh, Hernan Rincon-Choles, Alan S Go, L Lee Hamm, Jing Chen, Jesse Y Hsu, Xiaoming Zhang, Chi-Yuan Hsu, CRIC Study Investigators. Optimizing Proteinuria Evaluation and Management after Acute Kidney Injury: Insights from the Chronic Renal Insufficiency Cohort Study. Kidney360. 2026, 7(3), 527-534. <a href="https://doi.org/10.34067/KID.0000001024" target="_blank" rel="noopener noreferrer">DOI 10.34067/KID.0000001024</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41910487/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ovid.com/10.34067/KID.0000001024" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
<p><small><em>Poznámka k dôkazom: Primárna štúdia [1] bola overená v PubMed (štruktúrovaný abstrakt), v Crossrefe a v OpenAlex. Plný text na stránke vydavateľa bol pri príprave pre bezpečnostné overenie stránky nedostupný, preto sa všetky údaje o štúdii obmedzujú na abstrakt. Záznam v PubMed neobsahuje erratum ani stiahnutie. Odporúčania KDIGO 2024 [2], KDIGO 2021 [6] a KDIGO 2012 [13] boli overené v plnom texte. Ostatné zdroje boli overené v PubMed v rozsahu abstraktu. Číselný príklad prepočtu UPCR a výklad hraníc zhody ako podielu hodnôt sú odvodené a v texte tak označené.</em></small></p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=uacr-upcr-prognosticka-informacia-ckd">UACR a UPCR pri CKD: podobná prognostická informácia, rozdielne klinické použitie</a></li>
<li><a href="article.php?slug=biopsia-obliciek-glomerularne-ochorenia">Biopsia obličiek pri glomerulárnych ochoreniach: čo stále rozhoduje a kde sú výnimky</a></li>
<li><a href="article.php?slug=liecba-ckd-2026-vrstvena-nefroprotekcia-post-aki">Liečba chronickej choroby obličiek v roku 2026: vrstvená nefroprotekcia, presná stratifikácia rizika a sledovanie po AKI</a></li>
<li><a href="article.php?slug=minuta-nefro-24-hodinovy-zber-mocu">Ako doma správne zbierať moč počas 24 hodín</a></li>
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
    'log_prefix' => 'add_upcr-uacr-jednorazova-vzorka-moc-akutne-poskodenie-obliciek_article',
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
