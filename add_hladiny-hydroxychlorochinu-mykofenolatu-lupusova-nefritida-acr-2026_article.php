<?php

// Odborný článok: hladiny-hydroxychlorochinu-mykofenolatu-lupusova-nefritida-acr-2026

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
    'title'        => 'Hladiny liekov pri lupusovej nefritíde: hydroxychlorochín, mykofenolát a postrehy z ACR 2026',
    'slug'         => 'hladiny-hydroxychlorochinu-mykofenolatu-lupusova-nefritida-acr-2026',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Rovnaká dávka neznamená rovnakú hladinu. Pre hydroxychlorochín sa navrhuje rozmedzie 750 až menej ako 1 150 ng/ml; pri CKD v štádiu 3 a vyššom sú šance na nadmernú hladinu 2,3-násobné.',
    'content'      => <<<'HTML'
<p>Pacientka s lupusovou nefritídou má predpísaných 5 mg hydroxychlorochínu na kilogram denne, a napriek tomu má relaps. Iná s rovnakou dávkou a zníženou filtráciou má v krvi toxickú koncentráciu. Predpis o skutočnej expozícii lieku vypovedá iba čiastočne. Práve meranie hladín označila reumatologička Shivani Garg z Yale za jeden z hlavných praktických odkazov kongresu American College of Rheumatology (ACR) v roku 2026. Popri ňom spomenula včasné rozpoznanie rizika, častejšie používanie obinutuzumabu a starostlivosť o srdce, obličky a metabolizmus [1].</p>
<p>Najsilnejší podklad má návrh referenčného rozmedzia hydroxychlorochínu v plnej krvi, 750 až menej ako 1 150 ng/ml. Vychádza z údajov 2 010 pacientov so systémovým lupus erythematosus (SLE). Pacienti s chronickou chorobou obličiek (CKD) v štádiu 3 a vyššom mali 2,3-násobne vyššie šance, že hornú hranicu prekročia [2]. Ide o observačné údaje. Randomizovanú štúdiu, ktorá by ukázala, že úprava dávky podľa hladiny zlepší výsledok pacienta, sme nenašli.</p>
<figure>
<a href="img/hladiny-hydroxychlorochinu-mykofenolatu-lupusova-nefritida-acr-2026.webp" rel="noopener noreferrer" target="_blank"><img src="img/hladiny-hydroxychlorochinu-mykofenolatu-lupusova-nefritida-acr-2026.webp" alt="Skúmavka s krvou presvietená fialovým lúčom, za ňou rozostrený sklenený model obličky." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna k meraniu hladín liekov pri lupusovej nefritíde. Nejde o snímku konkrétneho pacienta ani laboratória.</figcaption>
</figure>
<h2>Prečo dávka nestačí</h2>
<p>Hydroxychlorochín sa ukladá v tkanivách, vylučuje sa pomaly a čiastočne obličkami. Hladinu ovplyvňuje telesná hmotnosť, funkcia obličiek, interakcie a najmä to, či pacient liek naozaj užíva. Liečba trvá roky, nežiaduce účinky na sietnicu sa sčítavajú s časom a relaps prichádza až týždne po vynechaní. Klinické sledovanie preto problém odhalí neskoro.</p>
<p>V prospektívnej kohorte 247 pacientov s 962 návštevami malo na začiatku 45 % pacientov hladinu pod 750 ng/ml. Hladina pod 200 ng/ml predpovedala 6,7-násobne vyššie šance na aktívny SLE a hladina od 200 do 750 ng/ml 2,6-násobne vyššie šance v porovnaní s terapeutickým rozmedzím. U pacientov s filtráciou do 75 ml/min/1,73 m² však dávka 5 mg/kg denne časom viedla k nadmerným hladinám [3]. Jedna a tá istá dávka teda môže byť pre časť pacientov nízka a pre inú vysoká.</p>
<h2>Dilema medzi sietnicou a relapsom</h2>
<p>Odporúčanie EULAR z roku 2023 určuje cieľovú dávku 5 mg/kg skutočnej telesnej hmotnosti denne s prihliadnutím na riziko relapsu a poškodenia sietnice [4]. KDIGO 2024 uvádza úvodnú dávku približne 5 mg/kg denne a pri odhadovanej glomerulovej filtrácii (eGFR) pod 30 ml/min/1,73 m² jej zníženie aspoň o 25 % [5].</p>
<p>Obavy o sietnicu sú oprávnené. V kohorte 4 677 dlhodobých používateľov vznikla retinopatia do 15 rokov u 125 pacientov. CKD v štádiu 3 a vyššom riziko takmer zdvojnásobila (pomer hazardov [HR] 1,95; 95 % interval spoľahlivosti [IS] 1,25 až 3,04) a ďalšími rizikovými faktormi boli vyšší vek, ženské pohlavie a tamoxifén [6].</p>
<p>Príliš opatrné dávkovanie má však svoju cenu. V štúdii s 2 974 používateľmi hydroxychlorochínu so SLE súvisela dávka do 5 mg/kg denne s vyššími šancami na hospitalizáciu pre aktívny lupus oproti vyššej dávke (upravený pomer šancí [OR] 4,20; 95 % IS 1,45 až 12,19) [7]. Do kľúčového porovnania vstúpilo iba 122 hospitalizovaných pacientov, preto je interval široký. Tieto dve riziká nemožno vyriešiť jedným číslom v miligramoch na kilogram. Hladina môže pomôcť nájsť pacienta, ktorému treba pridať, aj pacienta, ktorému treba ubrať.</p>
<h2>Čo vieme priamo o lupusovej nefritíde</h2>
<p>Francúzski autori merali hydroxychlorochín u 171 pacientov s nefritídou triedy III, IV alebo V, spolu v 1 282 vzorkách. Pacienti v remisii, ktorí neskôr prekonali obličkový relaps, mali nižšiu priemernú hladinu ako tí, ktorí v remisii zostali (0,59 oproti 0,81 mg/l; p = 0,005). Autori navrhli cieľ nad 0,6 mg/l, teda 600 ng/ml, a výslovne žiadali prospektívne overenie [8]. KDIGO tento údaj spomína ako možný orientačný bod, nie ako povinný cieľ [5].</p>
<p>Rozdiel medzi hranicami 600 a 750 ng/ml nie je rozporom, ktorý by bolo treba zahladiť. Prvá pochádza zo súboru s nefritídou a z obličkových relapsov, druhá zo súborov so SLE a z celkovej aktivity ochorenia. Podobný záver priniesla menšia americká štúdia, v ktorej hladiny 750 až 1 200 ng/ml súviseli o 66 % nižším výskytom akútnych návštev a hospitalizácií pre lupus; zaznamenala však iba 39 takýchto udalostí u 181 pacientov [9].</p>
<div class="table-responsive" role="region" aria-label="Orientačný výklad hladiny hydroxychlorochínu" tabindex="0"><table>
<caption>Orientačný výklad hladiny hydroxychlorochínu v plnej krvi podľa observačných štúdií</caption>
<thead><tr><th scope="col">Hladina (ng/ml)</th><th scope="col">Čo môže znamenať</th><th scope="col">Rozumný ďalší krok</th></tr></thead>
<tbody>
<tr><th scope="row">pod 200</th><td>pravdepodobné vynechávanie viacerých dávok</td><td>nekonfrontačný rozhovor, prekážky v užívaní, kontrola</td></tr>
<tr><th scope="row">200 až 749</th><td>nižšia expozícia, vyššie šance na aktivitu SLE</td><td>overiť užívanie, dávku, hmotnosť a čas odberu</td></tr>
<tr><th scope="row">750 až 1 149</th><td>navrhované referenčné rozmedzie</td><td>pokračovať, sledovať klinický stav a oči</td></tr>
<tr><th scope="row">1 150 a viac</th><td>vyššie šance na toxicitu bez ďalšieho prínosu</td><td>skontrolovať eGFR, zvážiť zníženie dávky, očné vyšetrenie</td></tr>
</tbody></table></div>
<p>Hranice v tabuľke vychádzajú z prác [2, 3, 10], stĺpec s ďalším krokom je naša klinická interpretácia.</p>
<h2>Nízka hladina nie je usvedčenie</h2>
<p>Farmakokinetické modelovanie ukázalo, že pri dávke 400 mg denne a úplnom dodržiavaní liečby je náhodná hladina pod 200 ng/ml mimoriadne zriedkavá, vyskytuje sa v menej ako 0,1 % prípadov. Opačne to však neplatí. Aj pri vynechaní 80 % dávok by túto hranicu nedosiahlo iba asi 60 % vzoriek. Hladina navyše medzi maximom a minimom klesá v priemere o 29,9 % a po dvoch až štyroch dňoch bez lieku rýchlo padá pod 200 ng/ml [10].</p>
<p>Z toho vyplývajú dve praktické pravidlá. Pri každom odbere treba zapísať čas poslednej dávky a výsledok hodnotiť v kontexte, nie ako skúšku poctivosti. Pacient, ktorý liek vynecháva zo strachu o zrak, potrebuje iný rozhovor než pacient, ktorý si ho nemôže dovoliť alebo naň zabúda.</p>
<p>Dôležité je aj to, z čoho laboratórium hladinu stanovuje. Uvedené rozmedzia platia pre plnú krv. Hodnoty zo séra alebo z plazmy s nimi nemožno zamieňať, pretože liek sa hromadí v krvných bunkách. Pred zavedením vyšetrenia sa preto treba s laboratóriom dohodnúť na materiáli, metóde a jednotkách.</p>
<h2>Mykofenolát: údaje existujú, rutina zatiaľ nie</h2>
<p>Kyselina mykofenolová má medzi pacientmi veľké rozdiely v expozícii. V jednej farmakokinetickej štúdii sa plocha pod krivkou koncentrácie (AUC) prepočítaná na dávku líšila až desaťnásobne [11]. Metaanalýza 16 štúdií so 433 pacientmi s lupusovou nefritídou zistila u odpovedajúcich pacientov vyššiu AUC ako u neodpovedajúcich (51,4 oproti 30,3 mg·h/l; vážený rozdiel 16,83; 95 % IS 10,59 až 23,06). Vzťah medzi AUC a nežiaducimi účinkami sa nepotvrdil [12].</p>
<p>Novšia práca z roku 2026 navrhuje hranicu 30 mg·h/l na dosiahnutie remisie a 24 mg·h/l na jej udržanie. Rozlišovacia schopnosť prvej hranice bola slabá (plocha pod krivkou ROC 0,61) a druhá vychádzala iba z troch relapsov [13]. Na rozhodovanie u jednotlivca je to málo.</p>
<p>Meranie má podľa nášho názoru najväčší význam v troch situáciách: pri nedostatočnej odpovedi napriek primeranej dávke, pri podozrení na vynechávanie liekov a pri toxicite pri bežnej dávke. Jednorazová minimálna hladina je pri mykofenoláte menej spoľahlivým obrazom celkovej expozície ako AUC, pretože liek prechádza enterohepatálnym obehom. Interakcie s inhibítormi protónovej pumpy a so sevelamerom treba hľadať skôr, než sa dávka zvýši.</p>
<h2>Vplyv zníženej funkcie obličiek</h2>
<p>Nefrológ vstupuje do dávkovania hydroxychlorochínu v troch bodoch. Po prvé, eGFR sa pri aktívnej nefritíde rýchlo mení a dávka nastavená pri 90 ml/min/1,73 m² nemusí byť vhodná o tri mesiace pri 40. Po druhé, riziko nadmernej hladiny sa v novej kohorte objavilo už pri filtrácii do 75 ml/min/1,73 m² [3], teda nad hranicou, pri ktorej KDIGO odporúča dávku znížiť. Po tretie, skríning sietnice má pri eGFR pod 60 ml/min/1,73 m² podľa britských odporúčaní, ktoré KDIGO cituje, začať už po roku liečby a pokračovať každoročne [5].</p>
<p>Pri dialýze sú údaje obmedzené. Pacienti na náhrade funkcie obličiek boli z francúzskej štúdie s nefritídou vylúčení [8], takže navrhované hranice sa na nich nedajú automaticky preniesť. Zníženie dávky a očné kontroly sú rozumné, presný cieľ hladiny však nepoznáme.</p>
<p>Vysadiť hydroxychlorochín iba pre pokles eGFR nie je správny reflex. Prehľad jeho použitia v nefrológii pripomína nielen účinok pri lupusovej nefritíde, ale aj riziko nezvratného poškodenia sietnice a zriedkavej kardiomyopatie. Meranie hladín považuje za sľubný nástroj, ktorý zatiaľ nie je štandardom [14].</p>
<h2>Obinutuzumab: od štúdie k registrácii</h2>
<p>Autorka komentára uvádza, že obinutuzumab používa častejšie najmä pri aktívnom alebo ťažšom ochorení, a odvoláva sa na výraznejšie odstránenie B-lymfocytov v tkanive [1]. Klinickým základom je štúdia 3. fázy REGENCY s 271 pacientmi. Úplnú obličkovú odpoveď v 76. týždni dosiahlo 46,4 % pacientov s obinutuzumabom a štandardnou liečbou a 33,1 % pacientov s placebom a štandardnou liečbou (upravený rozdiel 13,4 percentuálneho bodu; 95 % IS 2,0 až 24,8). Závažných nežiaducich udalostí, najmä infekcií, bolo pri obinutuzumabe viac [15].</p>
<p>V Európskej únii je liek v kombinácii s mykofenolátmofetilom registrovaný na liečbu dospelých s aktívnou lupusovou nefritídou triedy III alebo IV, so súčasnou triedou V alebo bez nej. Podáva sa 1 000 mg vnútrožilovo na začiatku, v 2., 24. a 26. týždni a potom každých šesť mesiacov. Pred liečbou je povinný skríning hepatitídy B, pretože hrozí jej reaktivácia až s fulminantným priebehom [16]. Registrácia neznamená automatickú úhradu na Slovensku, tú treba overiť pred začatím liečby.</p>
<p>Dodatočná analýza staršej štúdie NOBILITY naznačila aj pomalší pokles eGFR, s rozdielom 4,1 ml/min/1,73 m² ročne (95 % IS 0,14 až 8,08) [17]. Ide o výsledok post hoc, ktorý hypotézu o dlhodobej ochrane obličiek podporuje, no nedokazuje. Pri SLE mimo ťažkej nefritídy priniesla v roku 2026 pozitívny výsledok štúdia ALLEGORY: odpoveď v hlavnom ukazovateli bola o 23,1 percentuálneho bodu častejšia ako pri placebe (95 % IS 12,5 až 33,6) [18].</p>
<h2>Biomarkery a zásah pred prejavením choroby</h2>
<p>Proteinúria je oneskorený a nešpecifický ukazovateľ, pretože nerozlíši aktívny zápal od jazvy. Analýza močových bielkovín u 225 pacientov s nefritídou ukázala, že pokles niektorých markerov po troch mesiacoch liečby predpovedal jednoročnú odpoveď lepšie než proteinúria: plocha pod krivkou bola pri CD206 0,91, pri CD163 0,89 a pri proteinúrii 0,80 [19]. Do ambulancie tieto testy ešte nepatria. Chýba štandardizácia aj dôkaz, že liečba podľa nich zlepší prognózu, a biopsiu zatiaľ nenahradia.</p>
<p>Ešte ďalej ide myšlienka zachytiť ochorenie pred jeho úplným rozvojom. Štúdia SMILE bola navrhnutá tak, aby zistila, či hydroxychlorochín spomalí pribúdanie znakov SLE u ľudí s neúplným ochorením [20]. K dispozícii sme mali jej protokol, nie výsledky. Liečiť človeka iba pre pozitívne antinukleárne protilátky preto dôvod nie je.</p>
<h2>Kardiorenálna a metabolická ochrana</h2>
<p>Liečba lupusovej nefritídy sa nekončí imunosupresiou. Porovnanie odporúčaní ACR, EULAR a KDIGO označuje nefroprotektívnu liečbu za čoraz uznávanejší pilier starostlivosti popri včasnej kombinovanej liečbe a rýchlom znižovaní glukokortikoidov [21].</p>
<p>Agonisty receptora GLP-1 v kohorte pacientov so SLE a diabetom 2. typu súviseli v porovnaní s inhibítormi DPP-4 s nižším rizikom progresie ochorenia obličiek (HR 0,77; 95 % IS 0,60 až 0,98) a závažných kardiovaskulárnych príhod (HR 0,66; 95 % IS 0,48 až 0,91) [22]. Inhibítory SGLT2 súviseli u pacientov so SLE a diabetom s nižším rizikom lupusovej nefritídy (HR 0,55; 95 % IS 0,40 až 0,77) a dialýzy (HR 0,29; 95 % IS 0,17 až 0,48) [23].</p>
<p>Taký veľký účinok, spolu so 65 % znížením celkovej mortality v druhej práci, je skôr dôvodom na opatrnosť než na nadšenie. Pravdepodobne sa v ňom odráža aj výber zdravších pacientov. Obe štúdie zahrnuli iba ľudí s diabetom. U ostatných sa rozhoduje podľa CKD, albuminúrie, srdcového zlyhávania a infekčného rizika, nie podľa samotnej diagnózy lupusu.</p>
<h2>Ako to preniesť do ambulancie</h2>
<ol>
<li>Pri každej kontrole prepočítať dávku hydroxychlorochínu na aktuálnu hmotnosť a eGFR.</li>
<li>Hladinu v plnej krvi zvážiť pri relapse, nedostatočnej odpovedi, podozrení na vynechávanie, poklese eGFR a pred zvýšením imunosupresie.</li>
<li>Zapísať čas poslednej dávky, materiál a metódu. Prekvapivý výsledok zopakovať skôr, než sa liečba zásadne zmení.</li>
<li>Pri nízkej hladine najprv hľadať dôvod. Pridanie ďalšieho imunosupresíva pacientovi, ktorý neužíva základný liek, prináša riziko bez jasného prínosu.</li>
<li>Pri vysokej hladine skontrolovať funkciu obličiek a dohodnúť očné vyšetrenie. Liek nevysadzovať bez náhradného plánu.</li>
<li>Pri každej návšteve posúdiť aj krvný tlak, albuminúriu, lipidy, glykémiu, fajčenie a očkovanie.</li>
</ol>
<p>Dostupnosť a úhradu stanovenia hydroxychlorochínu na slovenských pracoviskách sme neoverovali, treba ju zistiť v spádovom laboratóriu.</p>
<h2>Sila dôkazov</h2>
<p>Najpevnejší základ má randomizovaná štúdia REGENCY. Vzťah hladín hydroxychlorochínu k aktivite SLE sa opakuje vo viacerých kohortách, no nízka hladina môže byť aj znakom celkovo horšieho prístupu k liečbe. Pri mykofenoláte je súvislosť s odpoveďou presvedčivá, prínos cieleného dávkovania však treba overiť v randomizovanej štúdii, čo žiadajú aj autori metaanalýzy [12].</p>
<p>Východiskový zdroj je krátky súhrn odborného videokomentára. Jednotlivé tvrdenia sme preto overovali v pôvodných prácach, väčšinou na úrovni abstraktu. Kongresové abstrakty z ACR 2026, na ktoré sa komentár mohol odvolávať, v ňom menovite uvedené nie sú, a preto ich necitujeme.</p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=kdigo-2024-lupusova-nefritida-klinicka-prax">Odporúčania KDIGO 2024 pre lupusovú nefritídu v klinickej praxi</a></li>
<li><a href="article.php?slug=mocovy-egf-obinutuzumab-lupusova-nefritida">Močový EGF pri lupusovej nefritíde počas liečby obinutuzumabom</a></li>
<li><a href="article.php?slug=porovnanie-usmerneni-lupusova-nefritida-acr-eular-kdigo">Porovnanie usmernení ACR, EULAR a KDIGO pre lupusovú nefritídu</a></li>
</ul>
<h2>Zdroje</h2>
<ol>
<li><small><em>Shivani Garg. ACR 2026: Drug Monitoring, Earlier Risk Detection, and Emerging Treatment Strategies in SLE and Lupus Nephritis. Medscape, 3. 12. 2026. Sekundárny zdroj. <a href="https://www.medscape.com/viewarticle/mdangle-acr-2026-sle-lupus-nephritis-clinical-impact-2026a10010f2" target="_blank" rel="noopener noreferrer">Medscape</a></em></small></li>
<li><small><em>Shivani Garg, Benoît Blanchet, Yann Nguyen, Fauzia Hollnagel, Ada Clarke, Michelle Petri, Murray B Urowitz, John G Hanly, Caroline Gordon, Sang-Cheol Bae, Juanita Romero-Diaz, Jorge Sanchez-Guerrero, Ann E Clarke, Sasha Bernatsky, Daniel J Wallace, David A Isenberg, Anisur Rahman, Joan T Merrill, Paul R Fortin, Dafna D Gladman, Ian N Bruce, Ellen M Ginzler, Mary Anne Dooley, Rosalind Ramsey-Goldman, Susan Manzi, Andreas Jönsen, Graciela S Alarcón, Ronald F Van Vollenhoven, Cynthia Aranow, Véronique Le Guern, Meggan Mackay, Guillermo Ruiz-Irastorza, S Sam Lim, Murat Inanc, Kenneth C Kalunian, Søren Jacobsen, Christine A Peschken, Diane L Kamen, Anca Askanase, Jill Buyon, Julie Chezel, Alicja Puszkiel, Nathalie Costedoat-Chalumeau. Defining Optimally Safe and Effective Blood Levels of Hydroxychloroquine in Lupus: An Important Step Toward Precision Drug Monitoring. Arthritis &amp; rheumatology. 2026, 78(5), 1102-1113. <a href="https://doi.org/10.1002/art.70010" target="_blank" rel="noopener noreferrer">DOI 10.1002/art.70010</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41367131/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13129619/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://acrjournals.onlinelibrary.wiley.com/doi/10.1002/art.70010" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Jay J Patel, Fauzia Hollangel, Caroline Packee, Amita Kapoor, Brad Rovin, Nathalie Costedoat-Chalumeau, Shivani Garg. Real-World Longitudinal Data on the Impact of Hydroxychloroquine Blood Level Monitoring on Lupus Outcomes: Results of a Prospective Longitudinal Cohort Study. Arthritis care &amp; research. 2026, 78(11), 1618-1630. <a href="https://doi.org/10.1002/acr.80059" target="_blank" rel="noopener noreferrer">DOI 10.1002/acr.80059</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41983645/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13463390/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://acrjournals.onlinelibrary.wiley.com/doi/10.1002/acr.80059" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Antonis Fanouriakis, Myrto Kostopoulou, Jeanette Andersen, Martin Aringer, Laurent Arnaud, Sang-Cheol Bae, John Boletis, Ian N Bruce, Ricard Cervera, Andrea Doria, Thomas Dörner, Richard A Furie, Dafna D Gladman, Frederic A Houssiau, Luís Sousa Inês, David Jayne, Marios Kouloumas, László Kovács, Chi Chiu Mok, Eric F Morand, Gabriella Moroni, Marta Mosca, Johanna Mucke, Chetan B Mukhtyar, György Nagy, Sandra Navarra, Ioannis Parodis, José M Pego-Reigosa, Michelle Petri, Bernardo A Pons-Estel, Matthias Schneider, Josef S Smolen, Elisabet Svenungsson, Yoshiya Tanaka, Maria G Tektonidou, Yk Onno Teng, Angela Tincani, Edward M Vital, Ronald F van Vollenhoven, Chris Wincup, George Bertsias, Dimitrios T Boumpas. EULAR recommendations for the management of systemic lupus erythematosus: 2023 update. Annals of the rheumatic diseases. 2024, 83(1), 15-29. <a href="https://doi.org/10.1136/ard-2023-224762" target="_blank" rel="noopener noreferrer">DOI 10.1136/ard-2023-224762</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37827694/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0003496724003868" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) Lupus Nephritis Work Group. KDIGO 2024 Clinical Practice Guideline for the management of LUPUS NEPHRITIS. Kidney international. 2024, 105(1S), S1-S69. <a href="https://doi.org/10.1016/j.kint.2023.09.002" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.09.002</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38182286/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253823006270" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>April M Jorge, Ronald B Melles, Michael F Marmor, Baijun Zhou, Yuqing Zhang, Hyon K Choi. Risk Factors for Hydroxychloroquine Retinopathy and Its Subtypes. JAMA network open. 2024, 7(5), e2410677. <a href="https://doi.org/10.1001/jamanetworkopen.2024.10677" target="_blank" rel="noopener noreferrer">DOI 10.1001/jamanetworkopen.2024.10677</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38722628/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11082687/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://jamanetwork.com/journals/jamanetworkopen/fullarticle/2818491" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Jacquelyn Nestor, Hyon Choi, Christian Mancini, Baijun Zhou, Yuqing Zhang, Karen H Costenbader, April Jorge. Hydroxychloroquine Dose and Hospitalizations for Active Lupus. Arthritis &amp; rheumatology. 2024, 76(10), 1512-1517. <a href="https://doi.org/10.1002/art.42924" target="_blank" rel="noopener noreferrer">DOI 10.1002/art.42924</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38831643/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11421966/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://acrjournals.onlinelibrary.wiley.com/doi/10.1002/art.42924" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Cátia Cunha, Suceena Alexander, Damien Ashby, Janet Lee, Gary Chusney, Tom D Cairns, Liz Lightstone. Hydroxycloroquine blood concentration in lupus nephritis: a determinant of disease outcome? Nephrology, dialysis, transplantation. 2018, 33(9), 1604-1610. <a href="https://doi.org/10.1093/ndt/gfx318" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfx318</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/29186572/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC7170714/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://academic.oup.com/ndt/article/33/9/1604/4656151" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Shivani Garg, Brad C Astor, Callie Saric, Giancarlo Valiente, Lexie Kolton, Betty Chewning, Christie M Bartels. Therapeutic Hydroxychloroquine Blood Levels Are Associated With Fewer Hospitalizations and Possible Reduction of Health Disparities in Lupus. Arthritis care &amp; research. 2024, 76(12), 1606-1616. <a href="https://doi.org/10.1002/acr.25422" target="_blank" rel="noopener noreferrer">DOI 10.1002/acr.25422</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39187461/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11605782/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://acrjournals.onlinelibrary.wiley.com/doi/10.1002/acr.25422" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Stephen Balevic, Kai Sun, Jennifer L Rogers, Amanda Eudy, Rebecca Eli Sadun, Mithu Maheswaranathan, Jayanth Doss, Lisa Criscione-Schreiber, Tyler O'Malley, Megan Clowse, Daniel Weiner. Interpreting hydroxychloroquine blood levels for medication non-adherence: a pharmacokinetic study. Lupus science &amp; medicine. 2024, 11(1), e001090. <a href="https://doi.org/10.1136/lupus-2023-001090" target="_blank" rel="noopener noreferrer">DOI 10.1136/lupus-2023-001090</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38688714/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11086411/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://lupus.bmj.com/lookup/doi/10.1136/lupus-2023-001090" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Azrin N Abd Rahman, Susan E Tett, Halim A Abdul Gafor, Brett C McWhinney, Christine E Staatz. Exposure-effect relationship of mycophenolic acid and prednisolone in adult patients with lupus nephritis. British journal of clinical pharmacology. 2015, 80(5), 1064-75. <a href="https://doi.org/10.1111/bcp.12678" target="_blank" rel="noopener noreferrer">DOI 10.1111/bcp.12678</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/25959850/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC4631179/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://bpspubs.onlinelibrary.wiley.com/doi/10.1111/bcp.12678" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Thunyatorn Wuttiputhanun, Nuanjanthip Naiyarakseree, Suwasin Udomkarnjananun, Wonngarm Kittanamongkolchai, Leelahavanichkul Asada, Pajaree Chariyavilaskul, Natavudh Townamchai, Yingyos Avihingsanon. Therapeutic drug monitoring of mycophenolic acid and clinical outcomes of lupus nephritis: a systematic review and meta-analysis. Lupus science &amp; medicine. 2024, 11(1), e001093. <a href="https://doi.org/10.1136/lupus-2023-001093" target="_blank" rel="noopener noreferrer">DOI 10.1136/lupus-2023-001093</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38233072/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10806523/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://lupus.bmj.com/lookup/doi/10.1136/lupus-2023-001093" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Ritika Panwar, Sheetal Singh, Priyanka Naithani, Neeru Sharma, Parmeshar Singh Sidhu, Bhaskar Krishnamoorthy, Aman Sharma, Manish Rathi, Smita Pattanaik. Mycophenolic Acid Exposure in Lupus Nephritis: Correlation With Therapeutic Response and Adverse Events to Standard Clinical Dose. Therapeutic drug monitoring. 2026, 48(6), 751-761. <a href="https://doi.org/10.1097/FTD.0000000000001448" target="_blank" rel="noopener noreferrer">DOI 10.1097/FTD.0000000000001448</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41962009/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ovid.com/10.1097/FTD.0000000000001448" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Indu Ramachandra Rao, Ashwija Kolakemar, Srinivas Vinayak Shenoy, Ravindra Attur Prabhu, Shankar Prasad Nagaraju, Dharshan Rangaswamy, Mohan Varadanayakanahalli Bhojaraja. Hydroxychloroquine in nephrology: current status and future directions. Journal of nephrology. 2023, 36(8), 2191-2208. <a href="https://doi.org/10.1007/s40620-023-01733-6" target="_blank" rel="noopener noreferrer">DOI 10.1007/s40620-023-01733-6</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37530940/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10638202/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://academic.oup.com/joneph/article/36/8/2191/8304237" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Richard A Furie, Brad H Rovin, Jay P Garg, Mittermayer B Santiago, Gustavo Aroca-Martínez, Adolfina Elizabeth Zuta Santillán, Damaris Alvarez, Cleyber Navarro Sandoval, Alexander M Lila, James A Tumlin, Amit Saxena, Fedra Irazoque Palazuelos, Harini Raghu, Bongin Yoo, Imran Hassan, Elsa Martins, Himanshi Sehgal, Petra Kirchner, Jorge Ross Terres, Theodore A Omachi, Thomas Schindler, William F Pendergraft, Ana Malvar, REGENCY Trial Investigators. Efficacy and Safety of Obinutuzumab in Active Lupus Nephritis. The New England journal of medicine. 2025, 392(15), 1471-1483. <a href="https://doi.org/10.1056/NEJMoa2410965" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2410965</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39927615/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2410965" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Gazyvaro (obinutuzumab): súhrn charakteristických vlastností lieku. Európska agentúra pre lieky (EMA), EPAR, informácia o lieku. Citované 22. 12. 2026. <a href="https://www.ema.europa.eu/en/documents/product-information/gazyvaro-epar-product-information_en.pdf" target="_blank" rel="noopener noreferrer">SPC (PDF)</a> · <a href="https://www.ema.europa.eu/en/medicines/human/EPAR/gazyvaro" target="_blank" rel="noopener noreferrer">EMA</a></em></small></li>
<li><small><em>Brad H Rovin, Richard A Furie, Jorge A Ross Terres, Sophia Giang, Thomas Schindler, Armando Turchetta, Jay P Garg, William F Pendergraft, Ana Malvar. Kidney Outcomes and Preservation of Kidney Function With Obinutuzumab in Patients With Lupus Nephritis: A Post Hoc Analysis of the NOBILITY Trial. Arthritis &amp; rheumatology. 2024, 76(2), 247-254. <a href="https://doi.org/10.1002/art.42734" target="_blank" rel="noopener noreferrer">DOI 10.1002/art.42734</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37947366/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://acrjournals.onlinelibrary.wiley.com/doi/10.1002/art.42734" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Richard A Furie, Maria Dall'Era, Edward M Vital, Jay P Garg, Fedra Irazoque Palazuelos, Adolfina E Zuta Santillán, Jorge Ravelo-Hernández, Mittermayer B Santiago, Beatriz Zazueta Montiel, Stella Botha, Piotr Leszczyński, Viviane Angelina de Souza, Sandra A Sicsik, Luis Bellatin, Asokan Naidoo, Zahir Amoura, Maria Antonietta D'Agostino, Sunil Kumar, Biruh Workeneh, Julie Rae, Huiyan A Mao, Felix Erblang, Oliver Meier, Justine C Maller, Anca D Askanase, ALLEGORY Trial Investigators. Efficacy and Safety of Obinutuzumab in Active Systemic Lupus Erythematosus. The New England journal of medicine. 2026, 395(3), 243-254. <a href="https://doi.org/10.1056/NEJMoa2516150" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2516150</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41789864/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2516150" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Andrea Fava, Jill Buyon, Laurence Magder, Jeff Hodgin, Avi Rosenberg, Dawit S Demeke, Deepak A Rao, Arnon Arazi, Alessandra Ida Celia, Chaim Putterman, Jennifer H Anolik, Jennifer Barnas, Maria Dall'Era, David Wofsy, Richard Furie, Diane Kamen, Kenneth Kalunian, Judith A James, Joel Guthridge, Mohamed G Atta, Jose Monroy Trujillo, Derek Fine, Robert Clancy, H Michael Belmont, Peter Izmirly, William Apruzzese, Daniel Goldman, Celine C Berthier, Paul Hoover, Nir Hacohen, Soumya Raychaudhuri, Anne Davidson, Betty Diamond, Accelerating Medicines Partnership in RA/SLE network, Michelle Petri. Urine proteomic signatures of histological class, activity, chronicity, and treatment response in lupus nephritis. JCI insight. 2024, 9(2), e172569. <a href="https://doi.org/10.1172/jci.insight.172569" target="_blank" rel="noopener noreferrer">DOI 10.1172/jci.insight.172569</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38258904/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10906224/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://insight.jci.org/articles/view/172569" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Nancy J Olsen, Judith A James, Cristina Arriens, Mariko L Ishimori, Daniel J Wallace, Diane L Kamen, Benjamin F Chong, Duanping Liao, Vernon M Chinchilli, David R Karp. Study of Anti-Malarials in Incomplete Lupus Erythematosus (SMILE): study protocol for a randomized controlled trial. Trials. 2018, 19(1), 694. <a href="https://doi.org/10.1186/s13063-018-3076-7" target="_blank" rel="noopener noreferrer">DOI 10.1186/s13063-018-3076-7</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30572906/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC6302430/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://trialsjournal.biomedcentral.com/articles/10.1186/s13063-018-3076-7" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Marc Xipell, Maria Iraola, Safak Mirioglu, Sarah M Moran, Stefanie Steiger, Kate I Stevens, Y K Onno Teng, Eleni Frangou, Annette Bruchfeld, Luis F Quintana, Andreas Kronbichler, Immunonephrology Working Group (IWG) of the European Renal Association (ERA). Comparative analysis of lupus nephritis guidelines: ACR 2025, EULAR 2025, and KDIGO 2024. Nephrology, dialysis, transplantation. 2026, 41(12), 2247-2256. <a href="https://doi.org/10.1093/ndt/gfag106" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfag106</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42101868/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13796039/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://academic.oup.com/ndt/article/41/12/2247/8673144" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>April Jorge, Aakash V Patel, Baijun Zhou, Lingxiao Zhang, Hyon Choi. Glucagon-Like Peptide-1 Receptor Agonist Use and the Risk of Adverse Cardiac and Kidney Outcomes Among Patients With Systemic Lupus Erythematosus and Lupus Nephritis. Arthritis &amp; rheumatology. 2026, 78(3), 665-671. <a href="https://doi.org/10.1002/art.43403" target="_blank" rel="noopener noreferrer">DOI 10.1002/art.43403</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40994310/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13501418/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://acrjournals.onlinelibrary.wiley.com/doi/10.1002/art.43403" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Fu-Shun Yen, Shiow-Ing Wang, Chih-Cheng Hsu, Chii-Min Hwu, James Cheng-Chung Wei. Sodium-Glucose Cotransporter-2 Inhibitors and Nephritis Among Patients With Systemic Lupus Erythematosus. JAMA network open. 2024, 7(6), e2416578. <a href="https://doi.org/10.1001/jamanetworkopen.2024.16578" target="_blank" rel="noopener noreferrer">DOI 10.1001/jamanetworkopen.2024.16578</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38865122/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11170305/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://jamanetwork.com/journals/jamanetworkopen/fullarticle/2819905" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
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
    'log_prefix' => 'add_hladiny-hydroxychlorochinu-mykofenolatu-lupusova-nefritida-acr-2026_article',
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
