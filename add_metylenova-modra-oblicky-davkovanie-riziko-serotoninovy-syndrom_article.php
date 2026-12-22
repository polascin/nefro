<?php

// Odborný článok: metylenova-modra-oblicky-davkovanie-riziko-serotoninovy-syndrom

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
    'title'        => 'Metylénová modrá: liek pri methemoglobinémii, nie doplnok na pamäť. Čo má vedieť nefrológ',
    'slug'         => 'metylenova-modra-oblicky-davkovanie-riziko-serotoninovy-syndrom',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Metylénová modrá sa propaguje ako prostriedok na myslenie a dlhovekosť. Vylučuje sa najmä obličkami: pri eGFR 15 až 29 ml/min/1,73 m² stúpa jej expozícia o 192 % a SPC dovoľuje jedinú dávku 1 mg/kg.',
    'content'      => <<<'HTML'
<p>Metylénová modrá (metyltionínium-chlorid) je v lekárstve viac ako storočie. Na sociálnych sieťach sa však z antidota stal údajný prostriedok na lepšiu pamäť, energiu a dlhovekosť [1]. Pre pacienta s chronickou chorobou obličiek (CKD) to nie je neškodná móda. Látka sa vylučuje prevažne močom, silno blokuje monoaminooxidázu A a pri deficite glukóza-6-fosfátdehydrogenázy (G6PD) môže vyvolať hemolýzu [2, 3].</p>
<p>Európsky súhrn charakteristických vlastností lieku (SPC) pozná jedinú indikáciu injekčného prípravku: akútnu symptomatickú liečbu methemoglobinémie vyvolanej liekmi a chemickými látkami. Pri ťažkej poruche funkcie obličiek pripúšťa jednu dávku 1 mg/kg a pre pacientov v konečnom štádiu choroby obličiek, dialyzovaných aj nedialyzovaných, uvádza, že údaje chýbajú [2]. Na perorálne užívanie bez lekárskeho dohľadu na zlepšenie myslenia sa žiadna z týchto informácií preniesť nedá.</p>
<figure>
<a href="img/metylenova-modra-oblicky-davkovanie-riziko-serotoninovy-syndrom.webp" rel="noopener noreferrer" target="_blank"><img src="img/metylenova-modra-oblicky-davkovanie-riziko-serotoninovy-syndrom.webp" alt="Modré farbivo sa rozptyľuje v pohári s vodou, za ním rozostrený anatomický model dvoch obličiek." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna k metylénovej modrej a obličkám. Nejde o snímku konkrétneho pacienta ani prípravku.</figcaption>
</figure>
<h2>Tri účinky jednej molekuly</h2>
<p>Metylénová modrá prijíma a odovzdáva elektróny. V erytrocyte ju enzým závislý od NADPH redukuje na leukometylénovú modrú, ktorá mení methemoglobín späť na hemoglobín schopný prenášať kyslík. Reakcia potrebuje NADPH z pentózového cyklu. Pri deficite G6PD ho nie je dosť, liek zlyhá a oxidačná záťaž môže vyvolať hemolýzu. Deficit G6PD je preto kontraindikáciou [2].</p>
<p>Druhý účinok sa týka ciev. Látka tlmí dráhu oxidu dusnatého a cyklického guanozínmonofosfátu, a tým zmierňuje patologickú vazodilatáciu [4]. Na tomto účinku stojí jej použitie pri vazoplegickom šoku.</p>
<p>Tretí účinok je farmakologicky najzradnejší. Metylénová modrá je silný vratný inhibítor monoaminooxidázy A. Po vnútrožilovom podaní sa pri opísaných koncentráciách očakáva úplná inhibícia tohto enzýmu [3]. Kto ju kombinuje s antidepresívom, dostáva v skutočnosti kombináciu s inhibítorom monoaminooxidázy.</p>
<h2>Sľub lepšej pamäti a jeho skúška</h2>
<p>Záujem o účinok na mozog nevznikol na sociálnych sieťach. Vychádzal z laboratórnych údajov o tlmení agregácie proteínu tau. Rozhodujúcou skúškou bola randomizovaná štúdia 3. fázy s 891 pacientmi s miernou až stredne ťažkou Alzheimerovou chorobou. Leukometyltionínium v dávke 75 mg alebo 125 mg dvakrát denne sa po 15 mesiacoch v hlavnej analýze nelíšilo od kontroly ani v kognitívnej škále (p = 0,98 a p = 0,93), ani v škále denných činností (p = 0,87 a p = 0,95). Pri vyšších dávkach sa dokonca objavoval od dávky závislý, klinicky nevýznamný pokles hemoglobínu [5].</p>
<p>Kontrolná skupina dostávala 4 mg látky dvakrát denne, aby zafarbenie moču neprezradilo zaradenie. Zástancovia liečby v tom vidia možné vysvetlenie neutrálneho výsledku. Je to hypotéza, nie dôkaz účinnosti nízkej dávky. Pre zdravého človeka, ktorý si kvapká roztok neznámej čistoty do vody, z tejto štúdie nevyplýva žiadny prínos.</p>
<h2>Čo sa deje pri zníženej funkcii obličiek</h2>
<p>Väčšina dávky sa vylúči močom, zvyčajne v redukovanej forme. Terminálny polčas po vnútrožilovom podaní je priemerne 24,7 hodiny. SPC uvádza farmakokinetické údaje po jednorazovej dávke 1 mg/kg pri rôznom stupni poruchy funkcie obličiek [2]:</p>
<div class="table-responsive" role="region" aria-label="Expozícia a dávkovanie metylénovej modrej podľa funkcie obličiek" tabindex="0"><table>
<caption>Vnútrožilová metylénová modrá pri methemoglobinémii podľa SPC prípravku Methylthioninium chloride Proveblue (dospelí)</caption>
<thead><tr><th scope="col">eGFR (ml/min/1,73 m²)</th><th scope="col">Zmena AUC liečiva</th><th scope="col">Zmena AUC metabolitu azúru B</th><th scope="col">Najvyššia kumulatívna dávka</th></tr></thead>
<tbody>
<tr><th scope="row">60 až 89</th><td>+52 %</td><td>+29 %</td><td>bez úpravy, 7 mg/kg</td></tr>
<tr><th scope="row">30 až 59</th><td>+116 %</td><td>+94 %</td><td>2 mg/kg</td></tr>
<tr><th scope="row">15 až 29</th><td>+192 %</td><td>+339 %</td><td>1 mg/kg, jediná dávka</td></tr>
<tr><th scope="row">konečné štádium, s dialýzou aj bez nej</th><td>údaje chýbajú</td><td>údaje chýbajú</td><td>bezpečnosť a účinnosť neboli stanovené</td></tr>
</tbody></table></div>
<p>Pri methemoglobinémii vyvolanej anilínom alebo dapsónom je najvyššia kumulatívna dávka 4 mg/kg aj pri zachovanej funkcii obličiek [2]. Pri poruche funkcie obličiek má prednosť nižšia z oboch hraníc.</p>
<p>Zaujímavý je rozdiel medzi maximálnou koncentráciou a celkovou expozíciou. Pri eGFR 15 až 29 ml/min/1,73 m² stúpla maximálna koncentrácia liečiva iba o 15 %, plocha pod krivkou koncentrácie (AUC) však o 192 % a polčas sa predĺžil na 33 hodín [2]. Prvá dávka teda nebude výrazne „silnejšia“, bude však pôsobiť dlhšie. Riziko rastie najmä pri opakovaní, a práve to je režim, ktorý propagujú predajcovia doplnkov: malé množstvo každý deň.</p>
<p>Metylénová modrá navyše silno blokuje transportéry OCT2, MATE1 a MATE2-K. SPC upozorňuje na možné prechodné zvýšenie expozície liekov, ktoré obličky vylučujú touto cestou, napríklad metformínu, cimetidínu a acikloviru. Klinický význam nie je známy [2]. Tubulová sekrécia kreatinínu využíva tie isté transportéry, takže mierny vzostup kreatinínu bez poklesu filtrácie je teoreticky možný. Tento záver je naším odvodením z mechanizmu, nie výsledkom klinickej štúdie.</p>
<h2>Sérotonínový syndróm: najčastejšie prehliadané riziko</h2>
<p>Prehľad opísaných prípadov toxicity pre centrálny nervový systém vyhodnotil 13 zo 14 ako sérotonínovú toxicitu podľa Hunterových kritérií. Závažný stav vznikol aj po dávke iba 1 mg/kg [6]. To je dolná hranica bežného terapeutického dávkovania.</p>
<p>SPC odporúča vyhnúť sa kombinácii so selektívnymi inhibítormi spätného vychytávania sérotonínu, s inhibítormi spätného vychytávania sérotonínu a noradrenalínu, s inhibítormi monoaminooxidázy a s opioidmi. Menovite uvádza bupropión, buspirón, klomipramín, mirtazapín, venlafaxín, tramadol, fentanyl, petidín a dextrometorfán. Ak sa podaniu nedá vyhnúť, treba zvoliť najnižšiu možnú dávku a pacienta štyri hodiny pozorne sledovať [2].</p>
<p>V nefrológii je tento zoznam mimoriadne aktuálny. Podľa metaanalýzy má depresiu potvrdenú klinickým rozhovorom 22,8 % dialyzovaných pacientov [7] a mnohí dostávajú antidepresívum, iní tramadol na bolesť alebo mirtazapín na nechutenstvo a svrbenie. Zmätenosť, tras, klonus, potenie a horúčka po podaní metylénovej modrej sa na dialýze ľahko pripíšu infekcii, urémii alebo dysekvilibriu. Vyvolávajúcu kombináciu odhalí iba cielená otázka na lieky aj doplnky.</p>
<p>Novší systematický prehľad zhromaždil 50 prípadov sérotonínového syndrómu po metylénovej modrej. Všetci pacienti súčasne užívali sérotonínergné antidepresívum a jeden zomrel. Väčšina prípadov vznikla pri operácii prištítnych teliesok, kde sa látka používala na ich zafarbenie, alebo pri liečbe vazoplegického šoku. Autori zároveň opísali pacienta, u ktorého syndróm vznikol po perorálnom močovom analgetiku s obsahom metylénovej modrej [8]. Predstava, že kvapky alebo tablety sú na rozdiel od infúzie bezpečné, teda neplatí.</p>
<p>Operácia prištítnych teliesok je v nefrológii bežná pri ťažkej sekundárnej alebo terciárnej hyperparatyreóze. Ak operačný tím plánuje farbenie metylénovou modrou, nefrológ by mal vopred upozorniť na antidepresíva, opioidy a zníženú elimináciu. Pooperačná zmätenosť po takomto výkone má v diferenciálnej diagnostike popri hypokalciémii aj sérotonínovú toxicitu [9].</p>
<h2>Kedy sa s ňou stretne nefrológ</h2>
<h3>Methemoglobinémia po dapsóne a rasburikáze</h3>
<p>Dapsón sa používa u transplantovaných pacientov ako náhradná profylaxia pneumocystovej pneumónie. V súbore 26 príjemcov obličky, ktorí mali pred liečbou normálnu aktivitu G6PD, vznikla methemoglobinémia u 12 (46 %). Polovica z nich nemala pri zistení príznaky a hemoglobín klesol v priemere o 19 % [10]. Pri nevysvetlenej dýchavici, cyanóze alebo prehĺbení anémie po transplantácii preto treba myslieť aj na dapsón. Pulzný oxymeter môže zavádzať, rozhoduje CO-oxymetria [2].</p>
<p>Rasburikáza, podávaná pri syndróme rozpadu nádoru, môže vyvolať methemoglobinémiu najmä u osôb s deficitom G6PD. Práve im metylénová modrá nepomôže a môže spustiť hemolýzu [11]. Reflexné podanie „antidota“ bez otázky na deficit G6PD tu môže uškodiť.</p>
<h3>Vazoplegický a septický šok</h3>
<p>Toto použitie je mimo schválenej indikácie. V randomizovanej štúdii s 91 pacientmi so septickým šokom sa pri včasnom podaní skrátil čas do ukončenia vazopresorickej podpory zo 94 na 69 hodín (p &lt; 0,001). Mortalita sa nelíšila [12].</p>
<p>Metaanalýzy si v otázke mortality protirečia. Staršia, s vyhľadávaním do februára 2024, uviedla pri zahrnutí samotných randomizovaných štúdií zníženie (pomer rizík 0,66; 95 % interval spoľahlivosti 0,47 až 0,94) [13]. Novšia zahrnula deväť randomizovaných štúdií s 535 účastníkmi, vyhľadávala do februára 2026 a významné zníženie krátkodobej mortality nepotvrdila. Nenašla ani významný vplyv na potrebu náhrady funkcie obličiek [14]. Rozdiel sa dá vysvetliť pribudnutím štúdií a malými počtami, pri ktorých jeden súbor zmení celkový odhad. Odpoveď má priniesť štúdia EMPRESS s plánovanými 566 pacientmi a s 28-dňovou mortalitou ako hlavným ukazovateľom [15].</p>
<p>Po operáciách srdca s mimotelovým obehom odborný algoritmus z roku 2026 ponecháva ako základ noradrenalín s včasným pridaním vazopresínu. Metylénovú modrú, hydroxokobalamín a kortikosteroidy zaraďuje medzi doplnkové možnosti pri refraktérnom stave [16].</p>
<p>Dôležitá je aj dávka. V štúdii zameranej na jej hľadanie zvyšovala metylénová modrá pri septickom šoku stredný artériový tlak, srdcový index aj cievny odpor už pri 1 mg/kg. S rastúcou dávkou však stúpal rozdiel parciálneho tlaku oxidu uhličitého medzi žalúdkom a artériovou krvou, čo je znak horšieho prekrvenia splanchnickej oblasti. Autori preto vysoké dávky neodporučili [17]. Vyšší tlak na monitore teda nemusí znamenať lepšie prekrvenie orgánov vrátane obličiek.</p>
<h3>Encefalopatia po ifosfamide</h3>
<p>Ifosfamid spája onkológiu s nefrológiou dvojnásobne: poškodzuje tubuly a pri zníženej funkcii obličiek stúpa riziko neurotoxicity. Metylénová modrá sa pri encefalopatii podáva už desaťročia, dôkazy sú však slabé. Prehľad z roku 2006 nenašiel kontrolovanú štúdiu a upozornil, že príznaky ustúpili v podobnom čase aj bez nej [18]. Novší prehľad uvádza priaznivú odpoveď u 28 liečených pacientov, opäť bez kontrolnej skupiny [19]. Prednosť má prerušenie ifosfamidu, úprava vnútorného prostredia a kontrola ostatných liekov. Ak pacient užíva antidepresívum, môže metylénová modrá neurologický obraz zhoršiť.</p>
<h3>Ochrana obličiek pri transplantácii pečene</h3>
<p>V retrospektívnom súbore 415 príjemcov pečene od žijúceho darcu bolo akútne poškodenie obličiek po podaní metylénovej modrej pred reperfúziou menej časté (30,0 % oproti 40,8 %; p = 0,049). Rozdiel sa týkal najmä najľahšieho 1. štádia a mortalita bola rovnaká [20]. Jednocentrová práca s hraničnou štatistickou významnosťou neoprávňuje používať látku na ochranu obličiek.</p>
<h2>Modrý moč, falošné hodnoty a dialyzačný monitor</h2>
<p>Zafarbenie moču, stolice a kože domodra až dozelena je očakávané. Klinicky dôležitejšie sú tri situácie:</p>
<ul>
<li><strong>Saturácia.</strong> Pulzná oxymetria môže byť počas podávania nespoľahlivá a modrá koža sťažuje rozpoznanie cyanózy [2].</li>
<li><strong>Vyšetrenie moču.</strong> Koncentrácia od 5 mg/l rušila na testovanom analyzátore väčšinu parametrov chemického vyšetrenia moču [21]. Proteinúriu a hematúriu preto treba posúdiť až po vymiznutí farbiva.</li>
<li><strong>Hlásenie úniku krvi pri hemodialýze.</strong> Falošný poplach je dobre doložený pri hydroxokobalamíne, ktorý sa pri vazoplégii niekedy podáva spolu s metylénovou modrou alebo namiesto nej. V kazuistike z roku 2026 dostal pacient obe látky, dialýzu opakovane prerušil falošný poplach pripísaný hydroxokobalamínu a pomohla výmena typu prístroja [22]. V staršom prípade tím prešiel na kontinuálnu náhradu funkcie obličiek [23].</li>
</ul>
<p>Pre samotnú metylénovú modrú sme takto podrobne opísané rušenie detektora úniku krvi nenašli. Pri zafarbení dialyzátu je však rozumné vylúčiť skutočný únik krvi a informovať o podaní farbiva celý dialyzačný tím.</p>
<h2>Keď metylénová modrá nie je možná</h2>
<p>Pri deficite G6PD alebo nevyhnutnej sérotonínergnej liečbe treba pri methemoglobinémii hľadať iné riešenie: odstrániť vyvolávajúcu látku, podať kyslík a podľa závažnosti zvážiť transfúziu alebo výmennú transfúziu. Ako alternatíva sa uvádza aj kyselina askorbová. Pri poruche funkcie obličiek však nie je neškodná. Kazuistika 74-ročnej pacientky opisuje akútne tubulové poškodenie s kryštálmi šťaveľanu vápenatého po opakovaných dávkach 100 g vnútrožilového vitamínu C týždenne. Funkcia obličiek sa neobnovila a pacientka zostala odkázaná na dialýzu [24]. Išlo o extrémne dávky v rámci alternatívnej liečby nádoru, varovanie pred nekontrolovaným podávaním pri CKD je však namieste.</p>
<p>Hemodialýzu SPC spomína pri ťažkej hemolýze po predávkovaní [2]. Neznamená to, že by dialýza metylénovú modrú spoľahlivo odstránila. Údaj o jej dialyzačnom klírense v SPC nie je.</p>
<h2>Ako hovoriť s pacientom, ktorý ju užíva</h2>
<p>Nemecké združenie lekárnikov podľa správy Medscape výslovne neodporúča metylénovú modrú záujemcom o takéto užívanie vydávať [1]. Chemická alebo akvaristická látka nemá zaručenú čistotu, koncentráciu ani lekársku kontrolu. Rozhovor by mal byť vecný a bez zosmiešňovania, inak pacient užívanie nabudúce zatají. Užitočné je:</p>
<ol>
<li>opýtať sa priamo na „modré kvapky“ a doplnky z internetu, najmä pri modrom či zelenom moči, nejasnej anémii alebo neuropsychiatrických príznakoch,</li>
<li>skontrolovať antidepresíva, opioidy a ďalšie sérotonínergné lieky,</li>
<li>pri podozrení na hemolýzu vyšetriť krvný obraz, retikulocyty, laktátdehydrogenázu, haptoglobín, bilirubín a methemoglobín,</li>
<li>pripomenúť, že dlhý polčas pri CKD predlžuje aj čas, počas ktorého hrozí interakcia,</li>
<li>pri podozrení na sérotonínový syndróm látku aj sérotonínergné lieky vysadiť a pacienta odoslať na urgentné vyšetrenie.</li>
</ol>
<p>Pacient by nemal pre pokus s doplnkom svojvoľne prerušiť antidepresívum. Bezpečným riešením je vynechať metylénovú modrú, nie potrebnú liečbu.</p>
<h2>Čo je isté a čo nie</h2>
<p>Dobre doložené sú účinok pri získanej methemoglobinémii, inhibícia monoaminooxidázy A, riziko pri deficite G6PD a vyššia expozícia pri poruche funkcie obličiek. Pri vazoplegickom šoku je pravdepodobný hemodynamický účinok, prínos pre prežívanie a obličky však nie je dokázaný. Zlepšenie pamäti u zdravých ľudí nemá oporu v štúdii s klinicky významným výsledkom, ktorú by sme pri tejto rešerši našli, a veľká štúdia pri Alzheimerovej chorobe bola neutrálna.</p>
<p>Úplne chýbajú údaje o dlhodobom perorálnom užívaní pri CKD a o farmakokinetike u dialyzovaných. V tejto situácii je zdržanlivosť odôvodnená farmakológiou, nie iba nedostatkom štúdií.</p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=litium-sedem-mytov-nefrologicka-perspektiva">Lítium: sedem mýtov z nefrologickej perspektívy</a></li>
<li><a href="article.php?slug=longevity-normalne-vysledky-cielene-testovanie-ckd">Dlhovekosť, normálne výsledky a cielené testovanie CKD</a></li>
</ul>
<h2>Zdroje</h2>
<ol>
<li><small><em>Michael van den Heuvel. Methylene Blue: Miracle Cure or Dangerous Trend? Medscape, 10. 4. 2025. Sekundárny zdroj. <a href="https://www.medscape.com/viewarticle/methylene-blue-miracle-cure-or-dangerous-trend-2025a10008l2" target="_blank" rel="noopener noreferrer">Medscape</a></em></small></li>
<li><small><em>Methylthioninium chloride Proveblue 5 mg/ml: súhrn charakteristických vlastností lieku. Európska agentúra pre lieky (EMA), EPAR, informácia o lieku. Citované 22. 12. 2026. <a href="https://www.ema.europa.eu/en/documents/product-information/methylthioninium-chloride-proveblue-epar-product-information_en.pdf" target="_blank" rel="noopener noreferrer">SPC (PDF)</a> · <a href="https://www.ema.europa.eu/en/medicines/human/EPAR/methylthioninium-chloride-proveblue" target="_blank" rel="noopener noreferrer">EMA</a></em></small></li>
<li><small><em>R R Ramsay, C Dunford, P K Gillman. Methylene blue and serotonin toxicity: inhibition of monoamine oxidase A (MAO A) confirms a theoretical prediction. British journal of pharmacology. 2007, 152(6), 946-51. <a href="https://doi.org/10.1038/sj.bjp.0707430" target="_blank" rel="noopener noreferrer">DOI 10.1038/sj.bjp.0707430</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/17721552/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC2078225/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://bpspubs.onlinelibrary.wiley.com/doi/10.1038/sj.bjp.0707430" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>S Peter Stawicki, Carrie Sims, Babak Sarani, Michael D Grossman, Vicente H Gracias. Methylene blue and vasoplegia: who, when, and how? Mini reviews in medicinal chemistry. 2008, 8(5), 472-90. <a href="https://doi.org/10.2174/138955708784223477" target="_blank" rel="noopener noreferrer">DOI 10.2174/138955708784223477</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/18473936/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.eurekaselect.com/openurl/content.php?genre=article&amp;issn=1389-5575&amp;volume=8&amp;issue=5&amp;spage=472" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Serge Gauthier, Howard H Feldman, Lon S Schneider, Gordon K Wilcock, Giovanni B Frisoni, Jiri H Hardlund, Hans J Moebius, Peter Bentham, Karin A Kook, Damon J Wischik, Bjoern O Schelter, Charles S Davis, Roger T Staff, Luc Bracoud, Kohkan Shamsi, John M D Storey, Charles R Harrington, Claude M Wischik. Efficacy and safety of tau-aggregation inhibitor therapy in patients with mild or moderate Alzheimer's disease: a randomised, controlled, double-blind, parallel-arm, phase 3 trial. Lancet. 2016, 388(10062), 2873-2884. <a href="https://doi.org/10.1016/S0140-6736(16)31275-2" target="_blank" rel="noopener noreferrer">DOI 10.1016/S0140-6736(16)31275-2</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/27863809/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC5164296/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0140673616312752" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>P Ken Gillman. CNS toxicity involving methylene blue: the exemplar for understanding and predicting drug interactions that precipitate serotonin toxicity. Journal of psychopharmacology. 2011, 25(3), 429-36. <a href="https://doi.org/10.1177/0269881109359098" target="_blank" rel="noopener noreferrer">DOI 10.1177/0269881109359098</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/20142303/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.sagepub.com/doi/10.1177/0269881109359098" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Suetonia Palmer, Mariacristina Vecchio, Jonathan C Craig, Marcello Tonelli, David W Johnson, Antonio Nicolucci, Fabio Pellegrini, Valeria Saglimbene, Giancarlo Logroscino, Steven Fishbane, Giovanni F M Strippoli. Prevalence of depression in chronic kidney disease: systematic review and meta-analysis of observational studies. Kidney international. 2013, 84(1), 179-91. <a href="https://doi.org/10.1038/ki.2013.77" target="_blank" rel="noopener noreferrer">DOI 10.1038/ki.2013.77</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/23486521/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253815559279" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Zachary D Zuschlag, Matthew W Warren, Susan K Schultz. Serotonin Toxicity and Urinary Analgesics: A Case Report and Systematic Literature Review of Methylene Blue-Induced Serotonin Syndrome. Psychosomatics. 2018, 59(6), 539-546. <a href="https://doi.org/10.1016/j.psym.2018.06.012" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.psym.2018.06.012</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30104021/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0033318218303190" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>S C Stanford, B J Stanford, P K Gillman. Risk of severe serotonin toxicity following co-administration of methylene blue and serotonin reuptake inhibitors: an update on a case report of post-operative delirium. Journal of psychopharmacology. 2010, 24(10), 1433-8. <a href="https://doi.org/10.1177/0269881109105450" target="_blank" rel="noopener noreferrer">DOI 10.1177/0269881109105450</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/19423610/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.sagepub.com/doi/10.1177/0269881109105450" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>N Mitsides, D Green, R Middleton, D New, E Lamerton, J Allen, J Redshaw, P R Chadwick, C P K Subudhi, G Wood. Dapsone-induced methemoglobinemia in renal transplant recipients: more prevalent than previously thought. Transplant infectious disease. 2014, 16(1), 37-43. <a href="https://doi.org/10.1111/tid.12161" target="_blank" rel="noopener noreferrer">DOI 10.1111/tid.12161</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/24215452/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/tid.12161" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Moeed Ahmed, Thomas Sanchez, Selinam Norgbe, Christopher R Picking, Paul G Millner. Rasburicase-Induced Methemoglobinemia. Cureus. 2021, 13(4), e14406. <a href="https://doi.org/10.7759/cureus.14406" target="_blank" rel="noopener noreferrer">DOI 10.7759/cureus.14406</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33987056/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8110197/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://www.cureus.com/articles/54196-rasburicase-induced-methemoglobinemia" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Miguel Ibarra-Estrada, Eduardo Kattan, Pavel Aguilera-González, Laura Sandoval-Plascencia, Uriel Rico-Jauregui, Carlos A Gómez-Partida, Iris X Ortiz-Macías, José A López-Pulgarín, Quetzalcóatl Chávez-Peña, Julio C Mijangos-Méndez, Guadalupe Aguirre-Avalos, Glenn Hernández. Early adjunctive methylene blue in patients with septic shock: a randomized controlled trial. Critical care. 2023, 27(1), 110. <a href="https://doi.org/10.1186/s13054-023-04397-7" target="_blank" rel="noopener noreferrer">DOI 10.1186/s13054-023-04397-7</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36915146/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10010212/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://ccforum.biomedcentral.com/articles/10.1186/s13054-023-04397-7" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Afrah Alkazemi, Sayed Abdulmotaleb Almoosawy, Anwar Murad, Abdulrahman Alfares. Methylene Blue for Septic Shock: A Systematic Review and Meta-analysis of Randomized and Prospective Observational Studies. Journal of intensive care medicine. 2026, 41(2), 108-117. <a href="https://doi.org/10.1177/08850666241300312" target="_blank" rel="noopener noreferrer">DOI 10.1177/08850666241300312</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39574288/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.sagepub.com/doi/10.1177/08850666241300312" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>David Rene Rodríguez-Lima, Adelaida Rodríguez-Villegas, Juan Diego Toro Egas, Esther María Campo Bautista. The Effectiveness of Methylene Blue in Adult Shock: A Systematic Review, Meta-Analysis, and Trial Sequential Analysis of Randomized Controlled Trials. Journal of clinical medicine. 2026, 15(12), 4481. <a href="https://doi.org/10.3390/jcm15124481" target="_blank" rel="noopener noreferrer">DOI 10.3390/jcm15124481</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42355649/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13302755/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://www.mdpi.com/2077-0383/15/12/4481" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Jing-Chao Luo, Li Ma, Ming-Hao Luo, Miguel Ibarra-Estrada, Pei-Jing Yan, Zheng-Ang Zhang, Mei Meng, Eduardo Kattan, Sen Lu, Chun Pan, Jean-Louis Teboul, Glenn Hernández, Xiao-Bo Huang. Early Methylene Blue for Mortality Reduction in High-Dose VasoPREssor-Dependent Septic Shock (EMPRESS): protocol for a multicenter randomized controlled trial. Scandinavian journal of trauma, resuscitation and emergency medicine. 2026, 34(1), 44. <a href="https://doi.org/10.1186/s13049-026-01563-y" target="_blank" rel="noopener noreferrer">DOI 10.1186/s13049-026-01563-y</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41580807/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12918194/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://link.springer.com/10.1186/s13049-026-01563-y" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Subhasis Chatterjee, Jamel Ortoleva, Rakesh C Arora, Kelci R Dalton, Daniel T Engelman, Natalia Ivascu Girardi, Michael C Grant, Travis J Miles, Marc R Moon, Orlando R Suero, Erica Wittwer, Patrick M Wieruszewski. Management Algorithm for Vasoplegic Shock After Cardiac Surgery: An Interdisciplinary Collaboration. The Annals of thoracic surgery. 2026, 122(4), 909-920. <a href="https://doi.org/10.1016/j.athoracsur.2026.06.013" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.athoracsur.2026.06.013</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42309294/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0003497526005771" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Nicole P Juffermans, Marc G Vervloet, Catharina R G Daemen-Gubbels, Jan M Binnekade, Martin de Jong, A B Johan Groeneveld. A dose-finding study of methylene blue to inhibit nitric oxide actions in the hemodynamics of human septic shock. Nitric oxide. 2010, 22(4), 275-80. <a href="https://doi.org/10.1016/j.niox.2010.01.006" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.niox.2010.01.006</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/20109575/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S1089860310000212" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Priti N Patel. Methylene blue for management of Ifosfamide-induced encephalopathy. The Annals of pharmacotherapy. 2006, 40(2), 299-303. <a href="https://doi.org/10.1345/aph.1G114" target="_blank" rel="noopener noreferrer">DOI 10.1345/aph.1G114</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/16391008/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.sagepub.com/doi/10.1345/aph.1G114" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Halima Abahssain, Badreddine Moukafih, Hajar Essangri, Hind Mrabti, Bouchra Meddah, Fadila Guessous, Fatima Zahra Fadhil, Amine Souadka, Hassan Errihani. Methylene blue and ifosfamide-induced encephalopathy: Myth or reality? Journal of oncology pharmacy practice. 2021, 27(1), 143-149. <a href="https://doi.org/10.1177/1078155220971843" target="_blank" rel="noopener noreferrer">DOI 10.1177/1078155220971843</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33153383/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.sagepub.com/doi/10.1177/1078155220971843" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Akira Katayama, Ezeldeen Abuelkasem, Yaroslava Longhitano, Raymond M Planinsic, Austin C Smith, David W Wang. Methylene Blue Administration Reduces Acute Kidney Injury After Living Donor Liver Transplantation: A Single-Center Retrospective Study. Health science reports. 2026, 9(3), e72025. <a href="https://doi.org/10.1002/hsr2.72025" target="_blank" rel="noopener noreferrer">DOI 10.1002/hsr2.72025</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41804495/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12967447/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1002/hsr2.72025" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Ivan Stevic, Tina Kllapi, Vipin Bhayana, Arish Jasani, Angela C Rutledge. Determining susceptibility of routine clinical biochemistry assays to methylene blue interference. Clinical biochemistry. 2025, 137, 110940. <a href="https://doi.org/10.1016/j.clinbiochem.2025.110940" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.clinbiochem.2025.110940</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40320108/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0009912025000694" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Ranim Razzouk, Ahmed Zaky Fadel, Garvin Hoo Sang, Charmaine E Lok, Tushar Malavade. Blood Leak Alarms With Hydroxocobalamin Administration. American journal of kidney diseases. 2026, 88(6), 1021-1024. <a href="https://doi.org/10.1053/j.ajkd.2026.05.026" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2026.05.026</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42790687/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638626011297" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Wisit Cheungpasitporn, John Hui, Kianoush B Kashani, Erica D Wittwer, Robert C Albright, John J Dillon. High-dose hydroxocobalamin for vasoplegic syndrome causing false blood leak alarm. Clinical kidney journal. 2017, 10(3), 357-362. <a href="https://doi.org/10.1093/ckj/sfx004" target="_blank" rel="noopener noreferrer">DOI 10.1093/ckj/sfx004</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/28616214/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC5466086/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://academic.oup.com/ckj/article-lookup/doi/10.1093/ckj/sfx004" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Sasmit Roy, Prabal Chourasia, Vikram Sangani, Praveen Kumar Errabelli, Sumit S Patel, Sreedhar Adapa. Megadose Vitamin C Prescription Through Alternative Medicine Leading to End-Stage Renal Disease: Case Study and Literature Review. Journal of investigative medicine high impact case reports. 2023, 11, 23247096231158954. <a href="https://doi.org/10.1177/23247096231158954" target="_blank" rel="noopener noreferrer">DOI 10.1177/23247096231158954</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36914980/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10017928/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://journals.sagepub.com/doi/10.1177/23247096231158954" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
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
    'log_prefix' => 'add_metylenova-modra-oblicky-davkovanie-riziko-serotoninovy-syndrom_article',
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
