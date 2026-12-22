<?php

// Odborný článok: sedenie-pohybova-aktivita-mortalita-ckd-rein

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
    'title'        => 'Sedenie a nízka pohybová aktivita pri CKD: dve samostatné súvislosti s mortalitou v kohorte CKD-REIN',
    'slug'         => 'sedenie-pohybova-aktivita-mortalita-ckd-rein',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'V kohorte CKD-REIN s 2 528 pacientmi súvisel čas sedenia aspoň 7 hodín denne s vyššou mortalitou (HR 1,60) nezávisle od pohybovej aktivity. So zlyhaním obličiek nesúvisel ani jeden z ukazovateľov.',
    'content'      => <<<'HTML'
<p>Francúzska kohorta CKD-REIN ponúka odpoveď na otázku, ktorú si v nefrologickej ambulancii kladieme zriedka: či pacientovi s chronickou chorobou obličiek (CKD) stačí odporučiť viac pohybu, alebo sa ho treba osobitne pýtať aj na to, koľko hodín denne presedí. U 2 528 dospelých s pokročilou CKD bez dialýzy a transplantácie súvisela vysoká pohybová aktivita s nižšou mortalitou pred zlyhaním obličiek (pomer hazardov [HR] 0,63; 95 % interval spoľahlivosti [IS] 0,48 až 0,84) a sedenie aspoň sedem hodín denne s vyššou mortalitou (HR 1,60; 95 % IS 1,31 až 1,96). Obe súvislosti zostali zachované aj po vzájomnej úprave [1].</p>
<p>Rovnako dôležitý je výsledok, ktorý sa nepotvrdil. Ani pohybová aktivita, ani čas sedenia nesúviseli so zlyhaním obličiek [1]. Štúdia teda nepodporuje tvrdenie, že pohyb spomalí stratu filtrácie. Hovorí o prežívaní, a aj to iba v jazyku asociácie.</p>
<figure>
<a href="img/sedenie-pohybova-aktivita-mortalita-ckd-rein.webp" rel="noopener noreferrer" target="_blank"><img src="img/sedenie-pohybova-aktivita-mortalita-ckd-rein.webp" alt="Prázdna stolička v tmavej miestnosti a vedľa nej svetelná stopa kráčajúcej postavy, symbol sedenia a pohybu pri chronickej chorobe obličiek." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna k sedavému správaniu a pohybu pri chronickej chorobe obličiek. Nejde o snímku konkrétneho pacienta.</figcaption>
</figure>
<h2>Pohybová nečinnosť a sedavé správanie nie sú to isté</h2>
<p>Pohybová nečinnosť znamená, že človek nedosahuje odporúčané množstvo aktivity strednej alebo vysokej intenzity. Sedavé správanie opisuje čas bdenia strávený v sede alebo ležmo s nízkym výdajom energie. Pacient, ktorý trikrát týždenne hodinu cvičí a zvyšok dňa presedí, je aktívny a zároveň sedavý. Pacient, ktorý necvičí, ale celý deň chodí po dome a záhrade, je na tom opačne.</p>
<p>V kohorte CKD-REIN bola korelácia medzi oboma ukazovateľmi iba slabá (r = −0,13). Až 28 % účastníkov s vysokou pohybovou aktivitou súčasne uvádzalo dlhé denné sedenie [2]. Otázka „Cvičíte?“ teda sama osebe sedavého pacienta neodhalí.</p>
<p>Pri CKD je sedenie mimoriadne rozšírené. V americkom prieskume NHANES s objektívnym meraním akcelerometrom presedeli ľudia s CKD v priemere 40,8 minúty z každej hodiny, teda takmer dve tretiny času, kým celý súbor 34,4 minúty [3]. Svoj podiel na tom môžu mať únava, anémia, strata svalovej hmoty, komorbidity aj vek. Tie isté faktory však samy zvyšujú mortalitu, a preto je výklad každej observačnej štúdie v tejto oblasti náročný.</p>
<h2>Ako bola štúdia urobená</h2>
<p>CKD-REIN je celoštátna reprezentatívna prospektívna kohorta pacientov sledovaných vo francúzskych nefrologických ambulanciách. Do analýzy vstúpilo 2 528 dospelých s mediánom veku 69 rokov a mediánom odhadovanej glomerulovej filtrácie (eGFR) 32,8 ml/min/1,73 m²; muži tvorili 65 % [1]. Priemerné sledovanie trvalo 47 mesiacov [2].</p>
<p>Pohybovú aktivitu zisťoval dotazník GPAQ (<em>Global Physical Activity Questionnaire</em>) v metabolických ekvivalentoch za týždeň a účastníkov rozdelil na skupiny s nízkou, strednou a vysokou aktivitou. Čas sedenia určovala jediná otázka s hranicou sedem hodín denne. Autori použili modely hazardov špecifických pre príčinu, osobitne pre zlyhanie obličiek a pre úmrtie pred ním. Modely upravili o sociodemografické a klinické ukazovatele aj o ukazovatele zdravotného stavu a oba spôsoby správania do nich zaradili súčasne [1].</p>
<p>Úmrtie a zlyhanie obličiek sú pri pokročilej CKD konkurujúce udalosti: kto zomrie, už dialýzu nezačne. Model hazardov špecifických pre príčinu je vhodný na skúmanie etiologických súvislostí, neodpovedá však priamo na otázku, aké absolútne riziko má konkrétny pacient.</p>
<h2>Čo údaje ukázali</h2>
<p>Nízku aktivitu uviedlo 48 % účastníkov, strednú 25 % a vysokú 27 %. Sedem a viac hodín denne sedelo 37 % z nich. Nižšia aktivita bola častejšia u žien, starších osôb, pri vyššom indexe telesnej hmotnosti a pri depresívnych príznakoch [1].</p>
<div class="table-responsive" role="region" aria-label="Hlavné výsledky kohorty CKD-REIN" tabindex="0"><table>
<caption>Pohybová aktivita, čas sedenia a výsledky v kohorte CKD-REIN</caption>
<thead><tr><th scope="col">Porovnanie</th><th scope="col">Úmrtie pred zlyhaním obličiek</th><th scope="col">Zlyhanie obličiek</th></tr></thead>
<tbody>
<tr><th scope="row">Vysoká oproti nízkej aktivite</th><td>HR 0,63 (95 % IS 0,48 až 0,84)</td><td>bez súvislosti</td></tr>
<tr><th scope="row">Sedenie aspoň 7 hodín oproti kratšiemu</th><td>HR 1,60 (95 % IS 1,31 až 1,96)</td><td>bez súvislosti</td></tr>
<tr><th scope="row">Počet udalostí v súbore</th><td>442 (17 %)</td><td>633 (25 %)</td></tr>
</tbody></table></div>
<p>Podľa odbornej správy o štúdii zomrelo 25 % účastníkov, ktorí mali nízku aktivitu a dlho sedeli, a 7 % tých, ktorí boli veľmi aktívni a sedeli málo. Súvislosť vysokej aktivity s prežívaním bola výraznejšia u osôb mladších ako 75 rokov (HR 0,40) a u osôb bez diabetu (HR 0,53) [2]. Podiely 25 % a 7 % sú neupravené a obe skupiny sa takmer určite líšia vekom aj chorobnosťou. Rozdiel 18 percentuálnych bodov preto nemožno čítať ako prínos, ktorý by pacient získal zmenou správania. Ani výsledky v podskupinách nedokazujú odlišný účinok, ak nie je doložený test interakcie.</p>
<h2>Prečo pohyb nesúvisel so zlyhaním obličiek</h2>
<p>Ponúka sa niekoľko vysvetlení. Pri mediáne eGFR okolo 33 ml/min/1,73 m² môžu o ďalšom priebehu rozhodovať najmä základné ochorenie, albuminúria, krvný tlak a liečba, takže prípadný malý vplyv pohybu v nich zanikne. Autori navyše pripúšťajú, že sledovanie mohlo byť na zachytenie súvislosti prikrátke, najmä pri menej pokročilej CKD [2]. A napokon, súvislosť nemusí existovať.</p>
<p>V bežnej populácii sú údaje o niečo priaznivejšie, ale účinok je malý. Metaanalýza 12 kohort s 1 281 727 účastníkmi našla u najaktívnejších osôb relatívne riziko vzniku CKD 0,91 (95 % IS 0,85 až 0,97) oproti najmenej aktívnym, s nízkou istotou dôkazov podľa systému GRADE [4]. V taiwanskej kohorte 455 506 osôb súviselo dlhé sedenie v práci s vyšším rizikom konečného štádia choroby obličiek (HR 1,19; 95 % IS 1,03 až 1,38) aj po úprave o pohybovú aktivitu [5]. Ide však o iné otázky: vznik choroby u zdravých ľudí nie je to isté ako jej progresia u pacienta v štádiu G3b až G4.</p>
<p>Randomizované štúdie zatiaľ spomalenie poklesu filtrácie nepreukázali. V štúdii RENEXC so 151 pacientmi v štádiách 3 až 5 klesla meraná filtrácia za 12 mesiacov v oboch cvičiacich skupinách rovnako, o 1,8 ml/min/1,73 m²; necvičiaca kontrolná skupina v nej nebola [6]. Štúdia uskutočniteľnosti GFR-Ex randomizovala 74 pacientov, dokončilo ju iba 34. Meraná filtrácia po roku bola 36,1 ml/min/1,73 m² pri cvičení a 33,8 ml/min/1,73 m² v kontrolnej skupine, čo pri takom počte a nerovnomernom odchode účastníkov neumožňuje záver o účinnosti [7].</p>
<h2>Súlad s ostatnými prácami o prežívaní</h2>
<p>Smer výsledkov CKD-REIN zodpovedá starším aj novším údajom. Systematický prehľad 29 štúdií u pacientov s CKD bez dialýzy a po transplantácii obličky opísal jednotný obraz: horšia telesná výkonnosť a nižšia aktivita sprevádzali vyššiu mortalitu bez ohľadu na použitý nástroj merania. Pre rôznorodosť ukazovateľov však autori metaanalýzu neurobili [8].</p>
<p>Cennejšie sú práce s objektívnym meraním. Medzi 3 927 účastníkmi UK Biobank s CKD súviselo aspoň 150 minút aktivity strednej až vysokej intenzity týždenne s nižšou mortalitou (HR 0,64; 95 % IS 0,51 až 0,80) aj s nižším výskytom kardiovaskulárnych ochorení (HR 0,68; 95 % IS 0,55 až 0,83). Riziko úmrtia klesalo približne do 150 minút týždenne a potom sa krivka vyrovnala [9].</p>
<p>V dialyzovanej populácii je obraz iný a prakticky užitočný. U 1 030 japonských hemodialyzovaných pacientov s prežívaním najtesnejšie súvisela ľahká aktivita v dňoch bez dialýzy, teda pomalá chôdza, domáce práce či záhrada. Najnižšie riziko sa pozorovalo pri približne 300 minútach ľahkej aktivity denne v dňoch bez dialýzy a pri 200 minútach v dialyzačných dňoch [10]. Podobne v NHANES súvisela v podskupine 383 osôb s CKD zámena dvoch minút sedenia za ľahkú aktivitu v každej hodine s nižším hazardom úmrtia (HR 0,59; 95 % IS 0,35 až 0,98) [3].</p>
<h2>Môže pohyb sedenie vyvážiť?</h2>
<p>V bežnej populácii pravdepodobne do veľkej miery áno. Harmonizovaná metaanalýza deviatich kohort so 44 370 účastníkmi a meraním akcelerometrom ukázala, že dlhé sedenie súviselo s vyššou mortalitou najmä u málo aktívnych ľudí. Približne 30 až 40 minút aktivity strednej až vysokej intenzity denne túto súvislosť oslabilo [11].</p>
<p>Pacient s eGFR 25 ml/min/1,73 m², diabetom a srdcovým zlyhávaním však často toľko intenzívnej aktivity nezvládne. Práve preto je pre nefrológa dôležité, že v CKD-REIN bol čas sedenia spojený s mortalitou nezávisle od úrovne aktivity. Skrátenie sedenia môže byť pre krehkého pacienta dosiahnuteľnejším cieľom než 150 minút rýchlej chôdze týždenne. Či mu aj predĺži život, zatiaľ nevieme. Je to hypotéza, ktorú treba overiť v randomizovanej štúdii.</p>
<h2>Prečo by sedenie mohlo škodiť aj samo osebe</h2>
<p>Krátkodobé pokusy v bežnej populácii ponúkajú biologicky prijateľné vysvetlenie. Metaanalýza 144 randomizovaných štúdií s 2 216 účastníkmi zistila, že prerušovanie sedenia krátkymi úsekmi pohybu znížilo glykémiu (štandardizovaný rozdiel priemerov −0,22), inzulinémiu (−0,26) aj systolický krvný tlak (−0,29). Na glykémiu pôsobila najmä častosť prestávok, na triacylglyceroly skôr ich dĺžka a intenzita [12]. Sú to však akútne laboratórne účinky, nie dôkaz, že prestávky v sedení znížia počet úmrtí.</p>
<p>Pri CKD sa pridávajú vlastné mechanizmy. Uremické prostredie, metabolická acidóza, zápal, nedostatočný príjem bielkovín a časté hospitalizácie urýchľujú úbytok svalstva. Slabší sval vedie k menšiemu pohybu a ten k ďalšiemu úbytku. Únava, ktorá tento kruh často spúšťa, má pri CKD viacero príčin. Prehľad v časopise Americkej nefrologickej spoločnosti odporúča hľadať najmä anémiu, acidózu a depresiu a pohyb považuje za rozumnú súčasť liečby únavy, hoci štúdie sú malé [13]. Rada „viac sa hýbte“ bez liečby týchto príčin preto často zlyhá.</p>
<h2>Pacienti po transplantácii obličky</h2>
<p>CKD-REIN príjemcov transplantovanej obličky nezahŕňala. Podobný smer súvislosti však ukázala holandská kohorta, v ktorej počas 5,3 roka zomrelo 81 príjemcov obličky. V tretine s najnižšou aktivitou dosiahla mortalita 24,4 %, v strednej 15,0 % a v najaktívnejšej 5,6 %. Úprava o kardiovaskulárnu anamnézu a svalovú hmotu súvislosť podstatne nezmenila [14]. Ani tu nemožno vylúčiť, že menej aktívni boli pacienti s horšou funkciou štepu alebo ťažšími komorbiditami.</p>
<h2>Obrátená príčinnosť a ďalšie zdroje skreslenia</h2>
<p>Najväčším problémom interpretácie je obrátená príčinnosť. Človek s pokročilým srdcovým zlyhávaním, malnutríciou alebo nádorom sedí viac, pretože je chorý, a zomiera skôr z toho istého dôvodu. Úprava o známe komorbidity toto skreslenie zmierni, neodstráni ho. Autori sami uvádzajú možnosť zvyškového skreslenia neupravenými faktormi [1].</p>
<p>Druhým obmedzením je meranie. Dotazník GPAQ má podľa systematického prehľadu dobrú až veľmi dobrú opakovateľnosť, ale jeho zhoda s akcelerometrom, krokomerom a záznamom aktivity je slabá až stredná [15]. Čas sedenia zisťovala jediná otázka, ktorá nebola validovanou škálou [2]. Hranica siedmich hodín je pracovná, nie biologická. Svetová zdravotnícka organizácia (WHO) v odporúčaniach z roku 2020 výslovne uvádza, že dôkazy na určenie prahu sedavého správania nestačia [16].</p>
<p>Napokon ide o jedno vstupné meranie. Zmenu správania počas štyroch rokov, hospitalizácie či postupné krehnutie štúdia v hlavnej analýze nezachytáva. Primárnu publikáciu sme mohli posúdiť na úrovni abstraktu a bibliografického záznamu; údaje, ktoré sú iba v odbornej správe Medscape, sú v zozname zdrojov označené samostatným odkazom.</p>
<h2>Čo dokážu intervencie</h2>
<p>Pri intervenčných štúdiách treba rozlišovať, či menia správanie, telesnú výkonnosť, alebo prežívanie.</p>
<ul>
<li><strong>Zmena sedavého správania.</strong> Randomizovaná pilotná štúdia so 106 pacientmi v štádiách 2 až 5 použila individuálny plán a spätnú väzbu z akcelerometra. V intervenčnej skupine sa čas sedenia v 20. týždni skrátil o 43 minút denne, ale do 24. týždňa účinok zoslabol. Celkový rozdiel medzi skupinami nebol štatisticky významný (−17 minút denne; 95 % IS −43 až 8) [17].</li>
<li><strong>Cvičenie počas hemodialýzy.</strong> Nemecká klastrovo randomizovaná štúdia so 917 analyzovanými pacientmi zlepšila po 12 mesiacoch výkon v teste vstávania zo stoličky za 60 sekúnd o 3,85 opakovania oproti bežnej starostlivosti (95 % IS 2,22 až 5,48) a šesťminútový test chôdze o 37,5 m. Medián dní v nemocnici bol 2 oproti 5 ročne, mortalitu cvičenie neovplyvnilo [18].</li>
<li><strong>Kvalita života.</strong> Britská štúdia PEDAL zlepšenie telesnej zložky kvality života po šiestich mesiacoch bicyklovania počas dialýzy nepreukázala (rozdiel 2,4 bodu; 95 % IS −0,1 až 4,8). Predpísané cvičenie dodržiavalo iba 18 % účastníkov [19].</li>
</ul>
<p>Telesná výkonnosť sa teda zlepšiť dá, trvalá zmena každodenného správania je ťažšia a vplyv na mortalitu žiadna z týchto štúdií nepreukázala. Rozdiel medzi nemeckou a britskou štúdiou zároveň naznačuje, že výsledok závisí od náplne programu, jeho dĺžky a odborného vedenia.</p>
<p>Najdlhší pohľad ponúka austrálska randomizovaná štúdia trojročnej intervencie zameranej na životný štýl pri CKD. Podiel pacientov, ktorí dosahovali odporúčaných 500 metabolických ekvivalentov za týždeň, stúpol v intervenčnej skupine z 29 na 63 %. Prejdená vzdialenosť za šesť minút sa predĺžila a pokles pohyblivosti sa spomalil. Maximálna spotreba kyslíka sa však po počiatočnom zlepšení vrátila takmer na východiskovú úroveň [20]. Štúdia ukazuje, že zmena je možná, ak je podpora dlhodobá a vedená odborníkom.</p>
<h2>Čo pacientom v pohybe bráni</h2>
<p>Systematický prehľad kvalitatívnych štúdií u hemodialyzovaných pacientov opísal prekážky, ktoré jednoduchá výzva neodstráni: ťažkosti spojené s chorobou, obavy o bezpečnosť, nevhodné prostredie a organizáciu pracoviska. Rodina a dialyzačný personál mohli pacienta podporiť, ale aj odradiť [21]. Veta „radšej sa šetrite“, vyslovená s dobrým úmyslom, môže mať väčší účinok než leták o cvičení.</p>
<p>Obavy z pádu nie sú neopodstatnené. V čínskom súbore 472 hemodialyzovaných pacientov bol výskyt pádov 0,31 na pacientorok. S pádmi súvisel vyšší vek, anémia a zhoršený výsledok testu „vstaň a choď“ [22]. Tento test trvá niekoľko minút, nepotrebuje prístroj a pomôže rozhodnúť, či pacientovi odporučiť samostatnú chôdzu, alebo cvičenie pod dohľadom.</p>
<h2>Čo hovoria odporúčania</h2>
<p>KDIGO 2024 odporúča ľuďom s CKD pohybovú aktivitu strednej intenzity v celkovom trvaní aspoň 150 minút týždenne alebo na úrovni zodpovedajúcej ich kardiovaskulárnej a telesnej tolerancii (1D). Označenie 1D znamená silné odporúčanie opreté o dôkazy s veľmi nízkou istotou. Osobitný praktický bod radí vyhýbať sa sedavému správaniu a ďalší prispôsobiť intenzitu a druh cvičenia riziku pádu [23].</p>
<p>WHO odporúča dospelým 150 až 300 minút aktivity strednej intenzity alebo 75 až 150 minút vysokej intenzity týždenne, pravidelné posilňovanie a obmedzenie sedenia. Osobitné odporúčania má aj pre ľudí s chronickým ochorením [16]. Výsledky CKD-REIN tieto odporúčania podporujú, neprinášajú však dôkaz, ktorý by zvýšil ich istotu.</p>
<h2>Ako výsledok použiť v ambulancii a na dialýze</h2>
<p>Zmysluplným krokom je pýtať sa. Autori štúdie navrhujú krátky skríning jednou alebo dvoma otázkami, ktorý trvá menej ako 30 sekúnd [2]. Nástroj <em>Exercise Vital Sign</em> mal pri porovnaní s akcelerometrom u 521 dospelých senzitivitu 67 % a špecificitu 68 % [24]. Na začatie rozhovoru to stačí, na presné zaradenie pacienta nie. Praktický postup, ktorý je našou interpretáciou dostupných údajov, môže vyzerať takto:</p>
<ol>
<li>Opýtať sa na dve veci oddelene: koľko dní a minút týždenne sa pacient hýbe tak, že sa zadýcha, a koľko hodín denne presedí alebo preleží mimo spánku.</li>
<li>Hľadať odstrániteľnú príčinu: anémiu, prevodnenie, bolesť, depresiu, hypotenziu po dialýze, poruchu chôdze či nežiaduci účinok lieku.</li>
<li>Pred zvýšením intenzity posúdiť kardiovaskulárny stav, riziko pádu a pri diabete riziko hypoglykémie a stav nôh.</li>
<li>Krehkému pacientovi navrhnúť najprv prerušovanie sedenia a ľahkú aktivitu, zdatnejšiemu postupné priblíženie k 150 minútam týždenne.</li>
<li>Pri slabosti alebo opakovaných pádoch pacienta odoslať na rehabilitačné vyšetrenie.</li>
</ol>
<p>Hemodialyzovaný pacient presedí alebo preleží niekoľko hodín len počas samotnej liečby. O to väčší význam môžu mať dni bez dialýzy, na ktoré ukazujú aj japonské údaje [10].</p>
<h2>Čo zostáva otvorené</h2>
<p>Chýba randomizovaná štúdia, ktorá by overila, či dlhodobé skrátenie sedenia zníži počet hospitalizácií alebo úmrtí. Nevieme, či je dôležitejší celkový čas sedenia alebo jeho neprerušované trvanie, ani aký prah by mal platiť pri rôznych štádiách CKD. Nejasné je aj to, či by sa súvislosť zachovala pri opakovanom objektívnom meraní.</p>
<p>Pre dnešnú prax je CKD-REIN predovšetkým argumentom, aby sa do anamnézy popri pohybe dostalo aj sedenie. Dlhé sedenie a nízka aktivita označujú pacienta s vyšším rizikom úmrtia. Pohyb je odôvodnené odporúčať pre telesnú výkonnosť a celkové zdravie, nie však s prísľubom, že oddiali dialýzu.</p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=pohybova-rehabilitacia-ckd-g3-g4-rct">Pohybová rehabilitácia pri CKD G3 až G4</a></li>
<li><a href="article.php?slug=kolko-krokov-denne-staci-davkovo-odpovedova-analyza-nefrologia">Koľko krokov denne stačí</a></li>
</ul>
<h2>Zdroje</h2>
<ol>
<li><small><em>Raphaël Bentegeac, Abdou Omorou, Natalia Alencar De Pinho, Elodie Speyer, Marie Metzger, Luc Frimat, Denis Fouque, Maurice Laville, Ziad A. Massy, Philippe Amouyel, Bénédicte Stengel, Aghiles Hamroun. Physical Activity and Sedentary Time in Chronic Kidney Disease: Insights From the CKD-REIN Cohort Prospective Cohort Study. Kidney Medicine. 2026, 101613. <a href="https://doi.org/10.1016/j.xkme.2026.101613" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.xkme.2026.101613</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2590059526003766" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Medscape News UK, redakčná správa. Sitting Time and Inactivity Each Tied to Mortality in Chronic Kidney Disease. Medscape, 3. 12. 2026. Sekundárny zdroj. <a href="https://www.medscape.com/viewarticle/sitting-time-and-inactivity-each-tied-mortality-chronic-2026a1001acp" target="_blank" rel="noopener noreferrer">Medscape</a></em></small></li>
<li><small><em>Srinivasan Beddhu, Guo Wei, Robin L Marcus, Michel Chonchol, Tom Greene. Light-intensity physical activities and mortality in the United States general population and CKD subpopulation. Clinical journal of the American Society of Nephrology. 2015, 10(7), 1145-53. <a href="https://doi.org/10.2215/CJN.08410814" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.08410814</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/25931456/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC4491291/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://www.ovid.com/01277230-201507000-00008" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Samuel Seidu, Mohammad Abdool, Abdullah Almaqhawi, Thomas J Wilkinson, Setor K Kunutsor, Kamlesh Khunti, Tom Yates. Physical activity and risk of chronic kidney disease: systematic review and meta-analysis of 12 cohort studies involving 1,281,727 participants. European journal of epidemiology. 2023, 38(3), 267-280. <a href="https://doi.org/10.1007/s10654-022-00961-7" target="_blank" rel="noopener noreferrer">DOI 10.1007/s10654-022-00961-7</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36626101/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10033580/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://link.springer.com/10.1007/s10654-022-00961-7" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Min-Kuang Tsai, Wayne Gao, Kuo-Liong Chien, Chin-Kun Baw, Chih-Cheng Hsu, Chi-Pang Wen. Associations of Prolonged Occupational Sitting with the Spectrum of Kidney Disease: Results from a Cohort of a Half-Million Asian Adults. Sports medicine - open. 2022, 8(1), 147. <a href="https://doi.org/10.1186/s40798-022-00542-8" target="_blank" rel="noopener noreferrer">DOI 10.1186/s40798-022-00542-8</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36512143/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC9746582/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://sportsmedicine-open.springeropen.com/articles/10.1186/s40798-022-00542-8" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Matthias Hellberg, Peter Höglund, Philippa Svensson, Naomi Clyne. Randomized Controlled Trial of Exercise in CKD-The RENEXC Study. Kidney international reports. 2019, 4(7), 963-976. <a href="https://doi.org/10.1016/j.ekir.2019.04.001" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2019.04.001</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31312771/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC6609793/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2468024919301305" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Mark David Davies, Juliet Briggs, Abdulfattah Alejmi, Jamie Hugo Macdonald, Sharlene A Greenwood. Exercise Training and Progression of Chronic Kidney Disease: The GFR-Exercise (GFR-Ex) Randomized Controlled Feasibility Study. American journal of nephrology. 2026, 1-12. <a href="https://doi.org/10.1159/000549971" target="_blank" rel="noopener noreferrer">DOI 10.1159/000549971</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41642761/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://karger.com/article/doi/10.1159/000549971" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Heather J MacKinnon, Thomas J Wilkinson, Amy L Clarke, Douglas W Gould, Thomas F O'Sullivan, Soteris Xenophontos, Emma L Watson, Sally J Singh, Alice C Smith. The association of physical function and physical activity with all-cause mortality and adverse clinical outcomes in nondialysis chronic kidney disease: a systematic review. Therapeutic advances in chronic disease. 2018, 9(11), 209-226. <a href="https://doi.org/10.1177/2040622318785575" target="_blank" rel="noopener noreferrer">DOI 10.1177/2040622318785575</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30364521/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC6196637/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://journals.sagepub.com/doi/10.1177/2040622318785575" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Chaoyu Xu, Chuanning Yu, Shijian Zhang, Sihua Xu, Yiyuan Xiao, Xiaoya Zeng, Qingrong Zhang, Aigul A Abduldayeva, Gulnur N Doszhanova, Saule A Iskakova, Liangyu Zhao, Tuojian Li, Jianfan Chen, Haitao Chen, Xinfeng Yan. Associations of Physical Activity With Mortality and Cardiovascular Diseases in Adults With Chronic Kidney Disease: A Community-Based Cohort Study. Journal of physical activity &amp; health. 2026, 1-9. <a href="https://doi.org/10.1123/jpah.2025-0874" target="_blank" rel="noopener noreferrer">DOI 10.1123/jpah.2025-0874</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43025408/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.humankinetics.com/view/journals/jpah/aop/article-10.1123-jpah.2025-0874/article-10.1123-jpah.2025-0874.xml" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Atsuko Hiraoka, Yusuke Sakaguchi, Hikaru Kadono, Takayuki Kawaoka, Tatsufumi Oka, Yohei Doi, Yuki Kawano, Hiro Kishimoto, Takafumi Saito, Ryohei Yamamoto, Isao Matsui, Masayuki Mizui, Jun-Ya Kaimori, Yoshitaka Isaka. Accelerometry-Derived Physical Activity Levels and Mortality in Hemodialysis Patients: A Prospective Cohort Study. American journal of kidney diseases. 2026, 87(5), 677-687.e1. <a href="https://doi.org/10.1053/j.ajkd.2025.10.011" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2025.10.011</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41371386/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638625011710" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Ulf Ekelund, Jakob Tarp, Morten W Fagerland, Jostein Steene Johannessen, Bjørge H Hansen, Barbara J Jefferis, Peter H Whincup, Keith M Diaz, Steven Hooker, Virginia J Howard, Ariel Chernofsky, Martin G Larson, Nicole Spartano, Ramachandran S Vasan, Ing-Mari Dohrn, Maria Hagströmer, Charlotte Edwardson, Thomas Yates, Eric J Shiroma, Paddy Dempsey, Katrien Wijndaele, Sigmund A Anderssen, I-Min Lee. Joint associations of accelero-meter measured physical activity and sedentary time with all-cause mortality: a harmonised meta-analysis in more than 44 000 middle-aged and older individuals. British journal of sports medicine. 2020, 54(24), 1499-1506. <a href="https://doi.org/10.1136/bjsports-2020-103270" target="_blank" rel="noopener noreferrer">DOI 10.1136/bjsports-2020-103270</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33239356/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC7719907/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://bjsm.bmj.com/lookup/doi/10.1136/bjsports-2020-103270" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Jen Vanherle, Gregor H L M Franssen, Anna Ivanova, Bert O Eijnde, Wouter M A Franssen. Optimizing physical activity bouts to interrupt sedentary behaviour for cardiometabolic health: a systematic review and meta-analyses of randomized controlled trials. European journal of preventive cardiology. 2026, 33(12), 2200-2216. <a href="https://doi.org/10.1093/eurjpc/zwag079" target="_blank" rel="noopener noreferrer">DOI 10.1093/eurjpc/zwag079</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41920954/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/eurjpc/article/33/12/2200/8571395" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>L Parker Gregg, Maurizio Bossola, Mauricio Ostrosky-Frid, S Susan Hedayati. Fatigue in CKD: Epidemiology, Pathophysiology, and Treatment. Clinical journal of the American Society of Nephrology. 2021, 16(9), 1445-1455. <a href="https://doi.org/10.2215/CJN.19891220" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.19891220</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33858827/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8729574/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://www.ovid.com/10.2215/CJN.19891220" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Dorien M Zelle, Eva Corpeleijn, Ronald P Stolk, Mathieu H G de Greef, Rijk O B Gans, Jaap J Homan van der Heide, Gerjan Navis, Stephan J L Bakker. Low physical activity and risk of cardiovascular and all-cause mortality in renal transplant recipients. Clinical journal of the American Society of Nephrology. 2011, 6(4), 898-905. <a href="https://doi.org/10.2215/CJN.03340410" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.03340410</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/21372213/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC3069385/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://www.ovid.com/01277230-201104000-00030" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Xiaofen D Keating, Ke Zhou, Xiaolu Liu, Michael Hodges, Jingwen Liu, Jianmin Guan, Ashley Phelps, Jose Castro-Piñero. Reliability and Concurrent Validity of Global Physical Activity Questionnaire (GPAQ): A Systematic Review. International journal of environmental research and public health. 2019, 16(21), 4128. <a href="https://doi.org/10.3390/ijerph16214128" target="_blank" rel="noopener noreferrer">DOI 10.3390/ijerph16214128</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31717742/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC6862218/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://www.mdpi.com/1660-4601/16/21/4128" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Fiona C Bull, Salih S Al-Ansari, Stuart Biddle, Katja Borodulin, Matthew P Buman, Greet Cardon, Catherine Carty, Jean-Philippe Chaput, Sebastien Chastin, Roger Chou, Paddy C Dempsey, Loretta DiPietro, Ulf Ekelund, Joseph Firth, Christine M Friedenreich, Leandro Garcia, Muthoni Gichu, Russell Jago, Peter T Katzmarzyk, Estelle Lambert, Michael Leitzmann, Karen Milton, Francisco B Ortega, Chathuranga Ranasinghe, Emmanuel Stamatakis, Anne Tiedemann, Richard P Troiano, Hidde P van der Ploeg, Vicky Wari, Juana F Willumsen. World Health Organization 2020 guidelines on physical activity and sedentary behaviour. British journal of sports medicine. 2020, 54(24), 1451-1462. <a href="https://doi.org/10.1136/bjsports-2020-102955" target="_blank" rel="noopener noreferrer">DOI 10.1136/bjsports-2020-102955</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33239350/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC7719906/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://bjsm.bmj.com/lookup/doi/10.1136/bjsports-2020-102955" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kate Lyden, Robert Boucher, Guo Wei, Na Zhou, Jesse Christensen, Glenn M Chertow, Tom Greene, Srinivasan Beddhu. Targeting Sedentary Behavior in CKD: A Pilot and Feasibility Randomized Controlled Trial. Clinical journal of the American Society of Nephrology. 2021, 16(5), 717-726. <a href="https://doi.org/10.2215/CJN.12300720" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.12300720</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33888536/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8259480/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://www.ovid.com/10.2215/CJN.12300720" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kirsten Anding-Rost, Gero von Gersdorff, Pia von Korn, Gabriele Ihorst, Anika Josef, Margit Kaufmann, Maria Huber, Thomas Bär, Sven Zeißler, Stefan Höfling, Cornelia Breuer, Nadine Gärtner, Mark J Haykowsky, Stefan Degenhardt, Christoph Wanner, Martin Halle. Exercise during Hemodialysis in Patients with Chronic Kidney Failure. NEJM evidence. 2023, 2(9), EVIDoa2300057. <a href="https://doi.org/10.1056/EVIDoa2300057" target="_blank" rel="noopener noreferrer">DOI 10.1056/EVIDoa2300057</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38320198/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://evidence.nejm.org/doi/10.1056/EVIDoa2300057" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Sharlene A Greenwood, Pelagia Koufaki, Jamie H Macdonald, Catherine Bulley, Sunil Bhandari, James O Burton, Indranil Dasgupta, Kenneth Farrington, Ian Ford, Philip A Kalra, Mick Kumwenda, Iain C Macdougall, Claudia-Martina Messow, Sandip Mitra, Chante Reid, Alice C Smith, Maarten W Taal, Peter C Thomson, David C Wheeler, Claire White, Magdi Yaqoob, Thomas H Mercer. Exercise programme to improve quality of life for patients with end-stage kidney disease receiving haemodialysis: the PEDAL RCT. Health technology assessment. 2021, 25(40), 1-52. <a href="https://doi.org/10.3310/hta25400" target="_blank" rel="noopener noreferrer">DOI 10.3310/hta25400</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34156335/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8256322/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://www.journalslibrary.nihr.ac.uk/hta/hta25400" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kassia S Beetham, Rathika Krishnasamy, Tony Stanton, Julian W Sacre, Bettina Douglas, Nicole M Isbel, Jeff S Coombes, Erin J Howden. Effect of a 3-Year Lifestyle Intervention in Patients with Chronic Kidney Disease: A Randomized Clinical Trial. Journal of the American Society of Nephrology. 2022, 33(2), 431-441. <a href="https://doi.org/10.1681/ASN.2021050668" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.2021050668</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34893535/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8819984/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://www.ovid.com/10.1681/ASN.2021050668" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Tianzi Li, Aili Lv, Na Xu, Mei Huang, Yan Su, Bin Zhang, XiaoMei Li. Barriers and facilitators to exercise in haemodialysis patients: A systematic review of qualitative studies. Journal of advanced nursing. 2021, 77(12), 4679-4692. <a href="https://doi.org/10.1111/jan.14960" target="_blank" rel="noopener noreferrer">DOI 10.1111/jan.14960</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34258784/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/jan.14960" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Junqing Liang, Ying Wang, Weilin Zhang, Hong Ding, Yanjun Gao, Rui Wang, Xiaofei Sun, Ying Peng, Liangying Gan, Li Zuo. Incidence and risk factors of falls in patients undergoing hemodialysis: A multicenter survey in northern China. Hemodialysis international. International Symposium on Home Hemodialysis. 2023, 27(2), 155-164. <a href="https://doi.org/10.1111/hdi.13064" target="_blank" rel="noopener noreferrer">DOI 10.1111/hdi.13064</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36744400/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/hdi.13064" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group. KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney international. 2024, 105(4S), S117-S314. <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253823007664" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Jennifer L Kuntz, Deborah R Young, Brian E Saelens, Lawrence D Frank, Richard T Meenan, John F Dickerson, Erin M Keast, Stephen P Fortmann. Validity of the Exercise Vital Sign Tool to Assess Physical Activity. American journal of preventive medicine. 2021, 60(6), 866-872. <a href="https://doi.org/10.1016/j.amepre.2021.01.012" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.amepre.2021.01.012</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33781618/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8154650/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0749379721000933" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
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
    'log_prefix' => 'add_sedenie-pohybova-aktivita-mortalita-ckd-rein_article',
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
