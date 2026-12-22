<?php

// Odborný článok: kratke-videa-pamat-pozornost-edukacia-pacientov-ckd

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
    'title'        => 'Krátke videá, pozornosť a pamäť: čo znamenajú nové údaje pre edukáciu pacientov s CKD',
    'slug'         => 'kratke-videa-pamat-pozornost-edukacia-pacientov-ckd',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Po sérii krátkych videí si účastníci zapamätali menej než po súvislom videu (43 % oproti 66 % správnych odpovedí). Pri CKD, kde kognitívnu poruchu má asi 40 % pacientov, to má dôsledky pre edukáciu.',
    'content'      => <<<'HTML'
<p>Slovné spojenie <em>brain rot</em>, voľne „hnitie mozgu“, označuje údajný úpadok myslenia po dlhom sledovaní nekvalitného digitálneho obsahu [1]. Nie je to diagnóza a štúdie, ktorými sa zvykne dokladať, žiadne poškodenie mozgu nepreukázali. Ukázali niečo skromnejšie a pre prax užitočnejšie: ak sa má človek z videa niečo naučiť, záleží na tom, či dostane súvislý výklad alebo sériu nesúvisiacich úryvkov.</p>
<p>V randomizovanom experimente s 57 vysokoškolákmi dosiahla skupina, ktorá sledovala krátke videá, priemernú presnosť spomínania 0,433 a skupina so súvislým desaťminútovým videom 0,664 (p &lt; 0,001) [2]. V nefrológii to nie je okrajová téma. Kognitívnu poruchu má podľa metaanalýzy približne 40 % pacientov s chronickou chorobou obličiek (CKD) a 53 % hemodialyzovaných [3]. Práve im pritom odovzdávame veľa zložitých informácií o diéte, liekoch, cievnom prístupe a výbere liečby.</p>
<figure>
<a href="img/kratke-videa-pamat-pozornost-edukacia-pacientov-ckd.webp" rel="noopener noreferrer" target="_blank"><img src="img/kratke-videa-pamat-pozornost-edukacia-pacientov-ckd.webp" alt="Rozdrobené svetelné dlaždice na jednej strane modelu mozgu a jeden súvislý zlatý pás svetla na druhej." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna k rozdielu medzi rozdrobeným a súvislým obsahom. Nejde o snímku mozgu konkrétneho človeka.</figcaption>
</figure>
<h2>Ako experiment prebiehal</h2>
<p>Účastníci boli náhodne rozdelení do dvoch skupín, 28 sledovalo krátke videá a 29 súvislé video. Obe ukážky trvali asi desať minút. Prvá bola zložená z klipov dlhých 30 až 60 sekúnd v náhodnom poradí, druhá mala jeden príbeh. Všetci vedeli, že nasleduje test pamäti, a mozgovú aktivitu počas sledovania aj vybavovania zaznamenávala funkčná magnetická rezonancia [2].</p>
<p>Rozdiel v presnosti bol veľký (Cohenovo d −1,65). Pri vybavovaní mala skupina s krátkymi videami nižšiu aktivitu v ľavom klaustre, nucleus caudatus a strednom temporálnom gyre a slabšie funkčné prepojenie medzi nucleus caudatus a klaustrom (p = 0,004) [2]. Autori to vykladajú ako horšiu integráciu informácií, slabšiu kognitívnu kontrolu a menej účinné spracovanie významu.</p>
<p>Tá istá skupina publikovala v roku 2026 ďalšie tri experimenty. Krátke videá v nich viedli k nižšej bezprostrednej presnosti pamäti pri zámernom aj nezámernom učení. Ak si účastníci mali obsah vedome zapamätať, aj rýchlejšie zabúdali. Synchronizácia mozgovej aktivity medzi účastníkmi bola nižšia v oblastiach spojených s priestorovou pozornosťou, epizodickou pamäťou a kognitívnou kontrolou a vyššia v oblastiach, ktoré reagujú na nápadné podnety [4].</p>
<h2>Čo z toho nevyplýva</h2>
<ul>
<li><strong>Trvalé poškodenie.</strong> Merala sa pamäť krátko po jednej desaťminútovej ukážke. O dlhodobých následkoch experiment nehovorí nič.</li>
<li><strong>Účinok samotnej dĺžky.</strong> Skupiny sa líšili aj súvislosťou deja a zaujatím. Autori to uvádzajú ako možné skreslenie [2]. Séria nadväzujúcich krátkych videí o jednej téme môže pôsobiť inak než náhodne pospájané klipy.</li>
<li><strong>Prenos na pacientov.</strong> Účastníkmi boli zdraví vysokoškoláci. Starší človek s CKD môže na rozdrobený obsah reagovať horšie, ale štúdia to neskúmala.</li>
<li><strong>Vplyv zvyku na presnosť.</strong> Presnosť pamäti nesúvisela so skóre v žiadnom z troch dotazníkov o návykovom používaní krátkych videí [2].</li>
</ul>
<p>Opatrnosť si žiada aj zobrazovací nález. V skupine s krátkymi videami súvisela vyššia aktivita klaustra s horšou pamäťou [2], hoci skupina ako celok mala aktivitu nižšiu. Autori to vysvetľujú neúčinnou kompenzáciou. Pri malom počte účastníkov je to však dodatočná interpretácia, ktorú treba overiť. Zmena signálu vo funkčnej magnetickej rezonancii nie je známkou choroby.</p>
<h2>Širší obraz: asociácie zo 71 štúdií</h2>
<p>Najväčšia syntéza zahrnula 71 štúdií s 98 299 účastníkmi. Častejšie sledovanie krátkych videí súviselo s horšími kognitívnymi výsledkami (r = −0,34), najmä s horšou pozornosťou (r = −0,38) a slabšou inhibičnou kontrolou (r = −0,41). Súvislosť s horším duševným zdravím bola slabšia (r = −0,21), najvýraznejšia pri strese (r = −0,34) a úzkosti (r = −0,33). Výsledky boli podobné u mladých aj dospelých [5].</p>
<p>Korelácia −0,34 znamená, že oba javy zdieľajú približne 12 % variability. Smer pôsobenia však neurčuje. Človek s oslabenou pozornosťou môže krátke videá vyhľadávať práve preto, že sú nenáročné. Úzkosť alebo nespavosť môžu viesť k dlhému večernému prezeraniu a to môže spánok ďalej zhoršiť. Pamäť a usudzovanie navyše hodnotilo iba málo zaradených prác [5].</p>
<h2>Prečo je to dôležité pri CKD</h2>
<p>Metaanalýza 50 štúdií s 25 289 pacientmi uviedla kognitívnu poruchu u 53 % hemodialyzovaných, 39 % pacientov na peritoneálnej dialýze, 32 % pacientov bez dialýzy a 26 % po transplantácii. Najčastejšie boli narušené pozornosť a výkonné funkcie [3]. Sú to práve tie schopnosti, ktoré človek potrebuje, aby zo zmesi krátkych klipov vybral podstatné, odlíšil spoľahlivý zdroj a premenil informáciu na konkrétny krok.</p>
<p>Z týchto dvoch zistení by sa dalo usúdiť, že krátke videá pacientom s CKD škodia. Taký záver by bol predčasný. Primeranejšia je pracovná hypotéza: čím je pozornosť pacienta krehkejšia, tým viac pomôže súvislý, pokojný a opakovateľný výklad. Priame porovnanie formátov u pacientov s CKD sme nenašli.</p>
<p>Príčin kognitívnej poruchy je pri CKD viac: cievne ochorenie mozgu, zápal, uremické toxíny, porucha hematoencefalickej bariéry a oxidačný stres. Prehľad z roku 2025 tieto dráhy opisuje najmä na základe laboratórnych a zvieracích modelov a medzi skúmané intervencie zaraďuje aj pohyb a transplantáciu obličky [6]. Vysvetlenie „mozog pokazený telefónom“ teda u pacienta s CKD zakrýva oveľa pravdepodobnejšie príčiny.</p>
<p>Druhou prekážkou je obmedzená zdravotná gramotnosť, teda ťažkosti s vyhľadaním, pochopením a použitím zdravotných informácií. Podľa systematického prehľadu sa týka 25 % pacientov bez dialýzy, 27 % dialyzovaných (95 % interval spoľahlivosti 19 až 35 %) a 14 % pacientov po transplantácii [7]. Kognitívna porucha a nízka zdravotná gramotnosť sa môžu prekrývať, nie sú však to isté. Prvá si žiada vyšetrenie, druhá zrozumiteľnejšiu komunikáciu.</p>
<h2>Video ako nástroj edukácie funguje, ale nie na všetko</h2>
<p>Systematický prehľad 59 štúdií o edukačných videách pri chronických chorobách vrátane CKD zistil zlepšenie vedomostí v 30 zo 40 hodnotení (75 %). Zdravotné správanie sa zlepšilo v 21 z 38 (56 %), závažnosť choroby iba v 23 zo 69 (33 %). Takmer polovica randomizovaných štúdií mala stredné alebo vysoké riziko skreslenia [8]. Vedomosť teda nie je to isté ako zmena správania a zmena správania ešte nie je lepší klinický výsledok.</p>
<p>V nefrológii stoja za pozornosť dve práce:</p>
<ul>
<li>V 14 dialyzačných strediskách si 252 pacientov počas hemodialýzy pozrelo video o transplantácii. Vedomosti stúpli z 2,53 na 4,62 bodu z piatich a počet začatých predtransplantačných vyšetrení sa zvýšil o 85 % (pomer mier 1,85; 95 % interval spoľahlivosti 1,02 až 3,35). Zaradenie na čakaciu listinu sa významne nezmenilo [9]. Štúdia porovnávala obdobie pred intervenciou a po nej bez kontrolnej skupiny.</li>
<li>V randomizovanej štúdii so 100 pacientmi vo veku od 65 rokov s pokročilou CKD zlepšili znalosti o konzervatívnej liečbe video aj ústny výklad podľa scenára, rozdiel medzi nimi sa nezistil (p = 0,68). Video však ako užitočné hodnotilo 96 % divákov [10].</li>
</ul>
<p>Druhý výsledok je pre malé pracovisko povzbudivý. Dobre pripravený rozhovor môže byť rovnako užitočný ako nahrávka. Video ho nemusí nahradiť, môže ho odľahčiť a umožniť pacientovi, aby si výklad pustil znova doma s rodinou.</p>
<p>Celkový pohľad na elektronické intervencie pri CKD tlmí prehnané očakávania. Prehľad Cochrane pripustil možné zlepšenie príjmu sodíka a hospodárenia s tekutinami, istota dôkazov však bola nízka a vplyv na mortalitu neistý (pomer rizík 0,74; 95 % interval spoľahlivosti 0,53 až 1,03) [11]. Zaradené štúdie používali rôzne nástroje, od textových správ po telemonitorovanie, takže o krátkych videách osobitne nevypovedajú.</p>
<h2>Overenie porozumenia je dôležitejšie než formát</h2>
<p>Najpraktickejšou odpoveďou na rozdrobenú pozornosť je metóda spätného vysvetlenia (<em>teach-back</em>). Zdravotník požiada pacienta, aby vlastnými slovami povedal alebo predviedol, čo urobí, a nejasnosti hneď opraví. Systematický prehľad šiestich štúdií s 520 pacientmi s CKD našiel náznaky zlepšenia vedomostí, vlastnej účinnosti a sebaopatery. Metaanalýza pre rôznorodosť štúdií nebola možná a údaje o kvalite života boli obmedzené [12].</p>
<p>Rozdiel medzi otázkami je podstatný. Na „Rozumeli ste?“ väčšina pacientov prikývne. „Ukážte mi, ako si doma odmeriate tlak a čo zapíšete,“ odhalí chybu hneď. Rovnaký princíp sa dá použiť po akomkoľvek videu, krátkom aj dlhom.</p>
<p>Príklad z peritoneálnej dialýzy: namiesto jedného štyridsaťminútového filmu môže tím pripraviť súvislú sériu, v ktorej každá časť zodpovedá jednému kroku výmeny. Po každej časti pacient krok predvedie. Dĺžka jednej časti je krátka, celok však zostáva súvislý. Tým sa líši od náhodného prúdu klipov, ktorý skúmal experiment. Ide o hypotetický príklad, nie o postup overený v citovaných štúdiách.</p>
<h2>Kvalita videí o obličkách na sociálnych sieťach</h2>
<p>Dostupné hodnotenia sa týkajú najmä čínskych platforiem, takže na slovenský obsah sa dajú preniesť iba opatrne. Zo 78 videí o chronickom zlyhaní obličiek v čínskej verzii TikToku bolo 94,87 % od zdravotníkov, a predsa bol medián skóre spoľahlivosti DISCERN 39 a kvalita väčšinou slabá alebo stredná. Dlhšie videá boli spoľahlivejšie (r = 0,384) a kvalitnejšie (r = 0,469), popularita s kvalitou nesúvisela [13].</p>
<p>Pri 263 videách o transplantácii obličky získavali najviac reakcií osobné príbehy pacientov a kratšie videá [14]. Pri diabetickej chorobe obličiek mali kvalitnejší obsah spravidla odborníci [15]. Spoločný odkaz je jednoduchý: počet pozretí nie je meradlom správnosti a ani biely plášť v zábere nezaručuje úplnú informáciu.</p>
<h2>Ako pripraviť video pre pacienta s CKD</h2>
<p>Nasledujúce zásady sú našou interpretáciou uvedených prác, nie overeným protokolom:</p>
<ol>
<li><strong>Jedno video, jedna úloha.</strong> Napríklad ako si odmerať krvný tlak pred návštevou. Krátke trvanie neprekáža, ak je myšlienka celá.</li>
<li><strong>Zachovať súvislosť.</strong> Pri dlhšej téme radšej očíslovaná séria s rovnakou stavbou než náhodné klipy.</li>
<li><strong>Pomalé tempo a málo rušivých prvkov.</strong> Titulky pomôžu pri poruche sluchu, rýchly strih a hudba nie.</li>
<li><strong>Zopakovať jeden konkrétny krok</strong> a povedať, kedy volať na pracovisko.</li>
<li><strong>Overiť porozumenie.</strong> Požiadať pacienta, aby postup vysvetlil vlastnými slovami alebo ho ukázal.</li>
<li><strong>Pridať tlačenú verziu</strong> a zapojiť blízku osobu, najmä pri známej kognitívnej poruche.</li>
</ol>
<p>Hemodialýza je pre takúto edukáciu príležitosťou aj pascou. Pacient má čas, ale môže byť unavený alebo hypotenzný. Vhodnejší je krátky súvislý blok v stabilnej časti procedúry než dlhé prehrávanie rôznych videí na spoločnej obrazovke. Ani tento detail nemá za sebou porovnávaciu štúdiu.</p>
<h2>Kedy myslieť na kognitívnu poruchu</h2>
<p>Ak pacient opakovane nerozumie pokynom, zabúda na lieky alebo si zamieňa dni dialýzy, vysvetlenie „veľa pozerá do telefónu“ je nebezpečne pohodlné. Treba posúdiť anémiu, hypoglykémiu, depresiu, poruchu spánku, nežiaduce účinky liekov, dávku dialýzy, poruchu sluchu a zraku a cievne ochorenie mozgu. Náhla zmena vedomia alebo myslenia je dôvodom na urgentné vyšetrenie.</p>
<p>Kogníciu sa pritom oplatí podporovať aj inak. V štúdii IMPCT so 121 hemodialyzovanými pacientmi sa výkonné funkcie, teda hlavný ukazovateľ, po troch mesiacoch medzi skupinami nelíšili. V ramene s kombinovaným kognitívnym a pohybovým tréningom počas dialýzy sa zlepšilo celkové kognitívne skóre MoCA o 2,1 bodu (95 % interval spoľahlivosti 0,4 až 3,9) [16]. Ide o sekundárny výsledok, ktorý potrebuje potvrdenie.</p>
<h2>Poučenie pre vzdelávanie lekárov</h2>
<p>Rovnaká otázka sa týka nás. Minútové video dokáže pripomenúť známy fakt alebo upozorniť na novú štúdiu. Na pochopenie metodiky, rozporu medzi štúdiami alebo rozhodovania pri konkrétnom pacientovi potrebujeme súvislý text, prednášku alebo diskusiu. Experimenty na vysokoškolákoch tento predpoklad podporujú, na lekároch ho nikto z citovaných autorov neoveril.</p>
<h2>Čo by mala ukázať ďalšia štúdia</h2>
<p>Užitočný výskum by u pacientov s CKD porovnal rovnaký obsah v troch podobách: ako súvislé video, ako nadväzujúcu sériu a ako rozhovor s overením porozumenia. Mal by zohľadniť východiskovú kogníciu, zdravotnú gramotnosť, zrak a sluch. Vedomosti by nemal merať iba hneď, ale aj po niekoľkých týždňoch, a sledovať, či pacient postup skutočne používa, napríklad či správne meria krvný tlak alebo dodrží aseptický postup pri výmene. Až potom bude možné povedať, či záleží na dĺžke videa, na jeho súvislosti alebo na ľudskom kontakte po ňom.</p>
<h2>Záver pre prax</h2>
<p>Rozdrobený obsah zhoršil bezprostredné zapamätanie v malých, ale opakovaných experimentoch jednej výskumnej skupiny. Asociačné štúdie ukazujú miernu súvislosť s horšou pozornosťou a duševným zdravím bez dôkazu príčiny. Pacientom s CKD preto netreba videá zakazovať. Zmysel má ponúknuť im súvislý, overený a zrozumiteľný obsah a potom sa opýtať, čo si zapamätali.</p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=ckd-mozog-kognitivne-poruchy-cievne-poskodenie">CKD a mozog: kognitívne poruchy a cievne poškodenie</a></li>
<li><a href="article.php?slug=video-kd-podpora-rozhodovania-starsi-pokrocila-ckd">Video ako podpora rozhodovania starších pacientov s pokročilou CKD</a></li>
</ul>
<h2>Zdroje</h2>
<ol>
<li><small><em>Paolo Spriano. Is ‘Brain Rot’ Real? What Short Videos May Do to Cognition. Medscape, 29. 7. 2026. Sekundárny zdroj. <a href="https://www.medscape.com/viewarticle/brain-rot-real-what-short-videos-may-do-cognition-2026a1000pro" target="_blank" rel="noopener noreferrer">Medscape</a></em></small></li>
<li><small><em>Meiting Wei, Jiang Liu, Huabin Wang, QinXuan Li, Guang-Heng Dong. Fragmented learning from short videos modulates neural activity and connectivity during memory retrieval. NPJ science of learning. 2026, 11(1), 15. <a href="https://doi.org/10.1038/s41539-025-00399-y" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41539-025-00399-y</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41519954/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12992597/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://www.nature.com/articles/s41539-025-00399-y" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Jialing Zhang, Leiyun Wu, Peixin Wang, Yajing Pan, Xingtong Dong, Linpei Jia, Aihua Zhang. Prevalence of cognitive impairment and its predictors among chronic kidney disease patients: A systematic review and meta-analysis. PloS one. 2024, 19(6), e0304762. <a href="https://doi.org/10.1371/journal.pone.0304762" target="_blank" rel="noopener noreferrer">DOI 10.1371/journal.pone.0304762</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38829896/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11146742/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://journals.plos.org/plosone/article?id=10.1371/journal.pone.0304762" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Meiting Wei, Yandan Li, Haosen Ni, Zhenglong Li, Jiang Liu, Guang-Heng Dong. Learning via short videos impairs memory accuracy and reduces brain synchrony. Communications psychology. 2026, 4(1), 120. <a href="https://doi.org/10.1038/s44271-026-00476-x" target="_blank" rel="noopener noreferrer">DOI 10.1038/s44271-026-00476-x</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42204284/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13493826/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://www.nature.com/articles/s44271-026-00476-x" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Lan Nguyen, Jared Walters, Siddharth Paul, Shay Monreal Ijurco, Georgia E Rainey, Nupur Parekh, Gabriel Blair, Miranda Darrah. Feeds, feelings, and focus: A systematic review and meta-analysis examining the cognitive and mental health correlates of short-form video use. Psychological bulletin. 2025, 151(9), 1125-1146. <a href="https://doi.org/10.1037/bul0000498" target="_blank" rel="noopener noreferrer">DOI 10.1037/bul0000498</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41231585/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://doi.apa.org/doi/10.1037/bul0000498" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Taylor D Andrews, Gregory S Day, Sarosh R Irani, Takahisa Kanekiyo, LaTonya J Hickson. Uremic Toxins, CKD, and Cognitive Dysfunction. Journal of the American Society of Nephrology. 2025, 36(6), 1208-1226. <a href="https://doi.org/10.1681/ASN.0000000675" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.0000000675</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40009460/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12147973/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://www.ovid.com/10.1681/ASN.0000000675" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Dominic M Taylor, Simon D S Fraser, J Andrew Bradley, Clare Bradley, Heather Draper, Wendy Metcalfe, Gabriel C Oniscu, Charles R V Tomson, Rommel Ravanan, Paul J Roderick, ATTOM investigators. A Systematic Review of the Prevalence and Associations of Limited Health Literacy in CKD. Clinical journal of the American Society of Nephrology. 2017, 12(7), 1070-1084. <a href="https://doi.org/10.2215/CJN.12921216" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.12921216</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/28487346/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC5498363/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://www.ovid.com/01277230-201707000-00008" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Nikita Deshpande, Meng Wu, Colleen Kelly, Nicole Woodrick, Debra A Werner, Anna Volerman, Valerie G Press. Video-Based Educational Interventions for Patients With Chronic Illnesses: Systematic Review. Journal of medical Internet research. 2023, 25, e41092. <a href="https://doi.org/10.2196/41092" target="_blank" rel="noopener noreferrer">DOI 10.2196/41092</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37467015/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10398560/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://www.jmir.org/2023/1/e41092" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Thomas A Morinelli, David J Taber, Zemin Su, James R Rodrigue, Zachary Sutton, Misty Chastain, Tiffany Thompkins Tindal, Erin Weeda, Patrick D Mauldin, Michael Casey, John Bian, Prabhakar Baliga, Derek A DuBay. A Dialysis Center Educational Video Intervention Increases Patient Self-Efficacy and Kidney Transplant Evaluations. Progress in transplantation. 2022, 32(1), 27-34. <a href="https://doi.org/10.1177/15269248211064882" target="_blank" rel="noopener noreferrer">DOI 10.1177/15269248211064882</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34874194/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.sagepub.com/doi/10.1177/15269248211064882" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Nwamaka D Eneanya, Shananssa G Percy, Taylor L Stallings, Wei Wang, David J R Steele, Michael J Germain, Jane O Schell, Michael K Paasche-Orlow, Angelo E Volandes. Use of a Supportive Kidney Care Video Decision Aid in Older Patients: A Randomized Controlled Trial. American journal of nephrology. 2020, 51(9), 736-744. <a href="https://doi.org/10.1159/000509711" target="_blank" rel="noopener noreferrer">DOI 10.1159/000509711</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32791499/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC7543741/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://karger.com/article/doi/10.1159/000509711" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Jessica K Stevenson, Zoe C Campbell, Angela C Webster, Clara K Chow, Allison Tong, Jonathan C Craig, Katrina L Campbell, Vincent Ws Lee. eHealth interventions for people with chronic kidney disease. The Cochrane database of systematic reviews. 2019, 8(8), CD012379. <a href="https://doi.org/10.1002/14651858.CD012379.pub2" target="_blank" rel="noopener noreferrer">DOI 10.1002/14651858.CD012379.pub2</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31425608/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC6699665/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://doi.wiley.com/10.1002/14651858.CD012379.pub2" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Hemamali M H Jagodage, Amanda McGuire, Charrlotte Seib, Ann Bonner. Effectiveness of teach-back for chronic kidney disease patient education: A systematic review. Journal of renal care. 2024, 50(2), 92-103. <a href="https://doi.org/10.1111/jorc.12462" target="_blank" rel="noopener noreferrer">DOI 10.1111/jorc.12462</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37010245/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/jorc.12462" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kai Wang, Xianjiao Tan, Pei Liu. Quality and reliability of Chinese short videos on TikTok related to chronic renal failure: cross-sectional study. Frontiers in public health. 2025, 13, 1652579. <a href="https://doi.org/10.3389/fpubh.2025.1652579" target="_blank" rel="noopener noreferrer">DOI 10.3389/fpubh.2025.1652579</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41312243/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12646988/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://www.frontiersin.org/articles/10.3389/fpubh.2025.1652579/full" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Yuanyuan Wang, Xiaoqin Chen, Qiling Tan. Assessing the Reliability and Quality of Kidney Transplantation Information on Short-Video Sharing Platforms: A Cross-sectional Analysis. Transplantation proceedings. 2026, 58(4), 660-670. <a href="https://doi.org/10.1016/j.transproceed.2026.03.008" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.transproceed.2026.03.008</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41967994/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0041134526001727" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Shuo Lin, Jianjie Ju, Zhouhua Wang. Information quality assessment and user engagement prediction of short videos about diabetic kidney disease on TikTok and bilibili. Scientific reports. 2025, 15(1), 43572. <a href="https://doi.org/10.1038/s41598-025-27650-1" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41598-025-27650-1</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41381617/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12698846/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://www.nature.com/articles/s41598-025-27650-1" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Nidhi Ghildayal, Yi Liu, Jingyao Hong, Yiting Li, Xiaomeng Chen, Marlís González Fernández, Michelle C Carlson, Derek M Fine, Lawrence J Appel, Marie Diener-West, David M Charytan, Aarti Mathur, Dorry L Segev, Mara McAdams-DeMarco. Intradialytic Cognitive and Aerobic Exercise Training to Preserve Cognitive Function: IMPCT, a Multi-Dialysis Center 2 × 2 Factorial Block-Randomized Controlled Trial. American journal of nephrology. 2026, 57(1), 1-13. <a href="https://doi.org/10.1159/000546296" target="_blank" rel="noopener noreferrer">DOI 10.1159/000546296</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40349685/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12173432/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://karger.com/article/doi/10.1159/000546296" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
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
    'log_prefix' => 'add_kratke-videa-pamat-pozornost-edukacia-pacientov-ckd_article',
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
