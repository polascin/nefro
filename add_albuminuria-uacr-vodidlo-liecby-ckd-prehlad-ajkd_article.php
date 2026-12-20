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
    'title'        => 'Albuminúria ako vodidlo liečby chronickej choroby obličiek: návrh prehľadu v AJKD a hranice dôkazov',
    'slug'         => 'albuminuria-uacr-vodidlo-liecby-ckd-prehlad-ajkd',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Prehľad v AJKD navrhuje riadiť liečbu CKD opakovaným meraním UACR. Pokles UACR o 30 % súvisí s nižším rizikom progresie, liečba podľa cieľovej hodnoty UACR však zatiaľ nebola testovaná.',
    'content'      => <<<'HTML'
<p>Prehľadový článok Ishfaqa Rashida, Hidda J. L. Heerspinka a Lesley A. Inkerovej v American Journal of Kidney Diseases (AJKD) navrhuje, aby sa pomer albumínu a kreatinínu v moči (UACR) pri chronickej chorobe obličiek (CKD) nepoužíval len na diagnostiku a zaradenie do rizikovej kategórie, ale aj ako priebežné vodidlo liečby. Abstrakt sa odvoláva na metaanalýzu, podľa ktorej prínos liečby vo forme poklesu UACR o 30 % a viac súvisí v priemere s približne 20 % prínosom na progresiu CKD. Tomu zodpovedá aktualizovaná metaanalýza 48 randomizovaných štúdií. Z toho autori vyvodzujú prístup liečby zameranej na cieľ (treat-to-target): opakované meranie UACR, identifikáciu reziduálnej albuminúrie a jej využitie ako dôvodu na zintenzívnenie liečby. [1, 5]</p>
<p>Hranica tohto návrhu je zásadná. Vzťah medzi poklesom albuminúrie a prognózou bol preukázaný na úrovni skupín v klinických štúdiach, nie na úrovni jednotlivého pacienta. Stratégiu, ktorá by liečbu titrovala podľa dosiahnutej hodnoty UACR, v randomizovanej štúdii s tvrdými cieľmi zatiaľ nikto netestoval. Odporúčania Kidney Disease: Improving Global Outcomes (KDIGO) z roku 2024 cieľovú hodnotu UACR nestanovujú a upozorňujú, že pokles UACR až o 50 % pri opakovanom meraní môže byť len náhodným kolísaním. [2]</p>
<p>Plný text prehľadu nebol pri príprave článku dostupný. Tézy prehľadu preto preberáme len z abstraktu a dôkazy, o ktoré sa opierajú, sme overili priamo v primárnych prácach.</p>
<figure>
<a href="img/albuminuria-uacr-vodidlo-liecby-ckd-prehlad-ajkd.webp" rel="noopener noreferrer" target="_blank"><img src="img/albuminuria-uacr-vodidlo-liecby-ckd-prehlad-ajkd.webp" alt="Ilustračná scéna: priesvitný glomerulus, z ktorého unikajú drobné žiariace častice do tmavého priestoru." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna k albuminúrii ako prejavu poškodenia glomerulovej filtračnej bariéry. Nejde o histologickú snímku.</figcaption>
</figure>
<h2>Čo prehľad tvrdí</h2>
<p>Ide o prehľadový článok (v PubMed zaradený ako Review), publikovaný vo zväzku 89, čísle 1 (január 2027) časopisu AJKD. Z abstraktu nevyplýva, že by išlo o systematický prehľad s vlastnou metaanalýzou. Heerspink a Inkerová sú spoluautormi metaanalýz, ktoré albuminúriu ako náhradný ukazovateľ hodnotili. [3, 4, 5, 6] Abstrakt formuluje päť hlavných téz [1]:</p>
<ul>
<li>Albuminúria odráža poškodenie glomerulov aj systémové cievne poškodenie a na liečbu reaguje rýchlo, na rozdiel od neskorých cieľov, ako je zlyhanie obličiek.</li>
<li>Epidemiologické dáta ukazujú plynulý, stupňovitý vzťah medzi východiskovou hodnotou UACR aj jej zmenou a následným rizikom zlyhania obličiek, kardiovaskulárnych príhod a úmrtia.</li>
<li>Analýzy na úrovni štúdií ukazujú, že účinok liečby na zmenu UACR súvisí s jej dlhodobým účinkom na progresiu CKD naprieč skupinami liekov aj populáciami. Prínos liečby vo forme poklesu UACR o 30 % a viac súvisí približne s 20 % prínosom na progresiu CKD.</li>
<li>Reziduálna albuminúria počas liečby označuje pacientov s pretrvávajúco vysokým rizikom a je dôvodom na zintenzívnenie liečby.</li>
<li>Kombinovaná liečba môže v niektorých situáciách znížiť UACR o viac ako 50 %. Autori preto navrhujú stratifikáciu rizika podľa albuminúrie a prístup liečby zameranej na cieľ s opakovaným meraním UACR.</li>
</ul>
<p>Prvé tri tézy sú zhrnutím publikovaných dát a dajú sa overiť v primárnych prácach. Štvrtá je čiastočne podložená post hoc analýzami veľkých štúdií. Piata, teda liečba zameraná na cieľ, je návrhom autorov, nie výsledkom intervenčnej štúdie. V ďalšom texte tento rozdiel zreteľne oddeľujeme.</p>
<h2>Albuminúria ako ukazovateľ rizika</h2>
<p>KDIGO 2024 definuje CKD ako abnormality štruktúry alebo funkcie obličiek trvajúce viac ako 3 mesiace a riziko klasifikuje podľa kombinácie kategórie glomerulovej filtrácie (G1 až G5) a albuminúrie: A1 s UACR pod 30 mg/g (pod 3 mg/mmol), A2 s UACR 30 až 300 mg/g (3 až 30 mg/mmol) a A3 s UACR nad 300 mg/g (nad 30 mg/mmol). Farebná tepelná mapa vyjadruje relatívne riziko nepriaznivých udalostí v populácii, nie absolútne riziko konkrétneho pacienta. KDIGO preto ako bod správnej praxe uvádza testovať ľudí s rizikom CKD aj ľudí s CKD súčasne meraním albumínu v moči a hodnotením glomerulovej filtrácie. [2]</p>
<p>Jedným z najstarších dokladov sily albuminúrie ako prognostického faktora je post hoc analýza štúdie RENAAL u 1 513 pacientov s diabetom 2. typu a diabetickou nefropatiou. Východisková albuminúria bola najsilnejším prediktorom obličkového výsledku zo všetkých meraných rizikových faktorov. Pacienti s albuminúriou 3,0 g/g a viac mali po úprave na ďalšie faktory 5,2-násobne vyššie riziko obličkového cieľa (95 % interval spoľahlivosti, IS, 4,3 až 6,3) a 8,1-násobne vyššie riziko konečného štádia ochorenia obličiek (95 % IS 6,1 až 10,8) než pacienti s hodnotou pod 1,5 g/g. [7]</p>
<h2>Od rizikového markera k náhradnému ukazovateľu</h2>
<p>To, že vyššia albuminúria znamená vyššie riziko, ešte neznamená, že jej zníženie liečbou riziko zníži. Pre náhradný ukazovateľ treba preukázať dve veci: že zmena markera u jednotlivcov súvisí so zmenou rizika a že účinok liečby na marker predpovedá jej účinok na klinický cieľ. Obe otázky riešili dve súbežné metaanalýzy publikované v roku 2019.</p>
<p>Observačná metaanalýza CKD Prognosis Consortium zahŕňala 28 kohort so 693 816 osobami, z ktorých 80 % malo diabetes. Pre primárnu analýzu bolo k dispozícii 675 904 osôb a 7 461 prípadov konečného štádia ochorenia obličiek. Pokles UACR o 30 % počas 2 rokov súvisel s upraveným pomerom rizík (HR) 0,83 (95 % IS 0,74 až 0,94), po korekcii na regresné zriedenie 0,78 (95 % IS 0,66 až 0,92). Vzťah bol silnejší pri vyššej východiskovej albuminúrii. Pri UACR 300 mg/g a viac autori odhadli, že pokles o 30 % za 2 roky znamená absolútne zníženie 10-ročného rizika konečného štádia ochorenia obličiek o viac ako 1 percentuálny bod, aj v skorých štádiách CKD. [3]</p>
<p>Druhá metaanalýza použila individuálne dáta z 41 porovnaní liečby v randomizovaných štúdiách s 29 979 účastníkmi (71 % s diabetom) a mediánom sledovania 3,4 roka. Klinickým cieľom bolo konečné štádium ochorenia obličiek, odhadovaná glomerulová filtrácia (eGFR) pod 15 ml/min/1,73 m² alebo zdvojnásobenie sérového kreatinínu. Každé zníženie geometrického priemeru albuminúrie o 30 % liečbou oproti kontrole súviselo v priemere s o 27 % nižším rizikom klinického cieľa (95 % bayesovský interval vierohodnosti, BCI, 5 až 45 %). Koeficient determinácie R² bol 0,47 (95 % BCI 0,02 až 0,96), pri obmedzení na pacientov s východiskovou albuminúriou nad 30 mg/g 0,72 (95 % BCI 0,05 až 0,99). Autori sami uviedli, že pri nízkej východiskovej albuminúrii je vzťah menej istý. [4]</p>
<p>Číslo, na ktoré sa odvoláva nový prehľad, pochádza z aktualizovanej metaanalýzy v Nature Medicine. Zahŕňala individuálne dáta zo 48 randomizovaných štúdií s 85 681 účastníkmi. Každé zníženie geometrického priemeru UACR o 30 % za 6 mesiacov v liečenej skupine oproti kontrole súviselo v priemere s o 19 % nižším rizikom zlyhania obličiek alebo zdvojnásobenia sérového kreatinínu (95 % BCI 5 až 30 %). Medián R² bol 0,66 (95 % BCI 0,06 až 0,98) a jasný dôkaz, že by sa vzťah líšil podľa príčiny CKD, sa nenašiel. [5] Odhad účinku je teda nižší ako v analýze z roku 2019 a interval vierohodnosti zostáva široký.</p>
<p>Na workshope Národnej obličkovej nadácie (NKF) v spolupráci s americkým Úradom pre potraviny a liečivá (FDA) a Európskou agentúrou pre lieky (EMA) z roku 2018 sa dospelo k záveru, že skorá zmena albuminúrie aj sklon glomerulovej filtrácie spĺňajú za určitých podmienok kritériá náhradného ukazovateľa, ale podpora pre zmenu glomerulovej filtrácie je silnejšia. Zníženie UACR o 30 % aj spomalenie poklesu eGFR o 0,5 až 1,0 ml/min/1,73 m² za rok zodpovedali v kohortách aj v štúdiách HR približne 0,7 pre klinický cieľ. Autori zdôraznili, že použitie každého z ukazovateľov treba obmedziť na situácie, v ktorých je pravdepodobné, že bude fungovať. [6]</p>
<h2>Čo ukázali jednotlivé štúdie</h2>
<p>V štúdii RENAAL losartan znížil albuminúriu za prvých 6 mesiacov o 28 % (95 % IS 25 až 36 %), kým pri placebe sa zvýšila o 4 %. Každé zníženie albuminúrie o 50 % v prvých 6 mesiacoch súviselo s o 36 % nižším rizikom obličkového cieľa a s o 45 % nižším rizikom konečného štádia ochorenia obličiek počas ďalšieho sledovania. Podľa autorov antialbuminurický účinok vysvetľoval väčšinu špecifického nefroprotektívneho účinku losartanu, ktorý presahoval zníženie krvného tlaku. [7]</p>
<p>Podobný vzťah sa ukázal aj pri inhibítoroch sodíkovo-glukózového kotransportéra 2 (SGLT2). V post hoc analýze štúdie CREDENCE s 3 836 pacientmi s diabetom 2. typu a UACR nad 300 mg/g kanagliflozín znížil UACR do 26. týždňa o 31 % (95 % IS 27 až 36 %). Každý pokles UACR o 30 % v tomto období nezávisle súvisel s nižším rizikom primárneho obličkového cieľa (HR 0,71; 95 % IS 0,67 až 0,76), veľkých kardiovaskulárnych príhod (HR 0,92; 95 % IS 0,88 až 0,96) a hospitalizácie pre srdcové zlyhávanie alebo kardiovaskulárneho úmrtia (HR 0,86; 95 % IS 0,81 až 0,90). [8]</p>
<p>V post hoc analýze štúdie DAPA-CKD so 4 304 pacientmi dapagliflozín znížil UACR do 4. mesiaca o 36,4 % (95 % IS 30,2 až 42,5 %) u pacientov s diabetom 2. typu a o 20,5 % (95 % IS 11,6 až 29,5 %) u pacientov bez diabetu. Gradient rizika podľa poklesu UACR bol v oboch skupinách podobný. [9] Menší pokles UACR u pacientov bez diabetu teda neznamenal, že by vzťah medzi poklesom a prognózou u nich neplatil.</p>
<p>Ide o asociácie v rámci randomizovaných štúdií, nie o randomizované porovnanie rôznych cieľových hodnôt UACR. Pacienti, u ktorých albuminúria klesla viac, sa mohli od ostatných líšiť aj v iných, nemeraných vlastnostiach.</p>
<h2>Reziduálna albuminúria</h2>
<p>Pojem reziduálna albuminúria označuje albuminúriu, ktorá pretrváva po nasadení liečby. V štúdii RENAAL mala albuminúria v 6. mesiaci takmer rovnaký lineárny vzťah k obličkovému výsledku ako východisková albuminúria. Autori už v roku 2004 navrhli, aby sa zníženie reziduálnej albuminúrie na najnižšiu dosiahnuteľnú úroveň stalo cieľom budúcich nefroprotektívnych liečebných postupov. [7]</p>
<p>V štúdii CREDENCE zostala reziduálna albuminúria v 26. týždni silným nezávislým rizikovým faktorom obličkových aj kardiovaskulárnych udalostí, a to celkovo aj v každej liečebnej skupine. [8] V štúdii DAPA-CKD mali pacienti s reziduálnou albuminúriou v 4. mesiaci relatívne vysoký výskyt obličkových cieľov bez ohľadu na to, či užívali dapagliflozín alebo placebo. Autori z toho vyvodzujú, že na udržanie obličkového a kardiovaskulárneho zdravia môže byť potrebná ďalšia liečba pridaná k inhibítoru systému renín-angiotenzín (RAS) a dapagliflozínu. [9] Ide o interpretáciu post hoc analýzy, nie o výsledok štúdie, ktorá by pridanie ďalšieho lieku pri reziduálnej albuminúrii testovala.</p>
<p>Táto logika sa už premietla do odporúčaní. KDIGO 2024 navrhuje nesteroidového antagonistu mineralokortikoidových receptorov s preukázaným obličkovým alebo kardiovaskulárnym prínosom pre dospelých s diabetom 2. typu, eGFR nad 25 ml/min/1,73 m², normálnou koncentráciou draslíka a albuminúriou nad 30 mg/g napriek maximálnej tolerovanej dávke inhibítora RAS (2A). Ako najvhodnejších kandidátov označuje pacientov s pretrvávajúcou albuminúriou napriek inej štandardnej liečbe. [2]</p>
<h2>Kedy nižšia albuminúria neznamená lepšiu prognózu</h2>
<p>Dôležitý protiargument proti mechanickému „čím nižší UACR, tým lepšie“ poskytli štúdie duálnej blokády systému renín-angiotenzín. V štúdii ONTARGET s 25 620 účastníkmi s vysokým cievnym rizikom kombinácia ramiprilu a telmisartanu znižovala proteinúriu viac ako monoterapia: nárast vylučovania albumínu bol pri kombinácii menší ako pri ramiprile. Výskyt primárneho obličkového cieľa (dialýza, zdvojnásobenie sérového kreatinínu alebo úmrtie) však bol pri kombinácii vyšší (14,5 % oproti 13,5 % pri ramiprile; HR 1,09; 95 % IS 1,01 až 1,18). [11]</p>
<p>V štúdii VA NEPHRON-D s 1 448 pacientmi s diabetom 2. typu a UACR aspoň 300 mg/g pridanie lisinoprilu k losartanu neprinieslo významný prínos na primárny cieľ (HR 0,88; 95 % IS 0,70 až 1,12). Štúdiu predčasne ukončili pre bezpečnosť: kombinácia zvýšila výskyt hyperkaliémie (6,3 oproti 2,6 udalosti na 100 osoborokov) a akútneho poškodenia obličiek (12,2 oproti 6,7 udalosti na 100 osoborokov). [12] KDIGO 2024 preto odporúča vyhnúť sa akejkoľvek kombinácii inhibítora angiotenzín konvertujúceho enzýmu (ACEI), blokátora receptora pre angiotenzín II (ARB) a priameho inhibítora renínu (1B). [2]</p>
<p>Z toho vyplýva praktické obmedzenie celej koncepcie. Pokles UACR je dobrým náhradným ukazovateľom pri liekoch, ktorých nefroprotektívny účinok bol overený v štúdiách s tvrdými cieľmi. Nie je však automatickou zárukou prínosu pri každej intervencii, ktorá albuminúriu zníži, najmä ak súčasne pridáva hemodynamické riziko, hyperkaliémiu alebo akútne poškodenie obličiek. S tým je v súlade aj záver workshopu NKF, FDA a EMA, podľa ktorého platnosť náhradného ukazovateľa závisí od podmienok. [6]</p>
<h2>Štyri piliere a sila kombinácií</h2>
<p>Súčasná liečba CKD s albuminúriou stojí na liekoch, ktorých prínos bol preukázaný v štúdiách s tvrdými obličkovými cieľmi. KDIGO 2024 odporúča inhibítor RAS (ACEI alebo ARB) pri CKD s albuminúriou A3 bez diabetu (1B) a pri A2 a A3 s diabetom (1B), pri A2 bez diabetu ho navrhuje (2C), a to v najvyššej schválenej dávke, ktorú pacient toleruje. Inhibítor SGLT2 odporúča pri diabete 2. typu s CKD a eGFR aspoň 20 ml/min/1,73 m² (1A) a u dospelých s CKD s eGFR aspoň 20 ml/min/1,73 m² a UACR aspoň 200 mg/g (20 mg/mmol) alebo so srdcovým zlyhávaním (1A). [2]</p>
<ul>
<li>V štúdii EMPA-KIDNEY so 6 609 pacientmi empagliflozín znížil výskyt progresie ochorenia obličiek alebo kardiovaskulárneho úmrtia z 16,9 % na 13,1 % (HR 0,72; 95 % IS 0,64 až 0,82) počas mediánu 2,0 roka, s podobným účinkom u pacientov s diabetom aj bez neho. [14]</li>
<li>V štúdii FIDELIO-DKD s 5 734 pacientmi s diabetom 2. typu a CKD na maximálnej dávke blokády RAS finerenón znížil výskyt primárneho obličkového cieľa zo 21,1 % na 17,8 % (HR 0,82; 95 % IS 0,73 až 0,93) počas mediánu 2,6 roka. Ukončenie liečby pre hyperkaliémiu bolo pri finerenóne častejšie (2,3 % oproti 0,9 %). [13]</li>
<li>V štúdii FLOW s 3 533 pacientmi s diabetom 2. typu a CKD semaglutid 1,0 mg týždenne znížil riziko veľkých obličkových udalostí o 24 % (331 oproti 410 prvým udalostiam; HR 0,76; 95 % IS 0,66 až 0,88) počas mediánu 3,4 roka. Ročný sklon eGFR bol pri semaglutide menej strmý o 1,16 ml/min/1,73 m². [15]</li>
</ul>
<p>Pri agonistoch receptora pre glukagónu podobný peptid 1 (GLP-1) KDIGO 2024 odporúča dlhodobo pôsobiaci preparát u dospelých s diabetom 2. typu a CKD, ktorí nedosiahli individuálny glykemický cieľ napriek metformínu a inhibítoru SGLT2 alebo ich nemôžu užívať (1B). Odporúčanie je formulované z glykemického hľadiska. Výsledky štúdie FLOW boli publikované až po vydaní odporúčaní. [2, 15]</p>
<p>Prehľad Rashida a spol. uvádza, že kombinovaná liečba môže v niektorých situáciách znížiť UACR o viac ako 50 %. [1] Najlepšie to dokladá štúdia CONFIDENCE, ktorá randomizovala pacientov s CKD, diabetom 2. typu, eGFR 30 až 90 ml/min/1,73 m² a UACR 100 až 5 000 mg/g, liečených inhibítorom RAS, na finerenón, empagliflozín alebo ich súčasné nasadenie. Východiskový medián UACR bol 579 mg/g. Po 180 dňoch bol pokles UACR pri kombinácii o 29 % väčší ako pri samotnom finerenóne (pomer 0,71; 95 % IS 0,61 až 0,82) a o 32 % väčší ako pri samotnom empagliflozíne (pomer 0,68; 95 % IS 0,59 až 0,79). Symptomatická hypotenzia, akútne poškodenie obličiek a hyperkaliémia vedúca k ukončeniu liečby boli zriedkavé. [16] V prieskumnej analýze podľa kvartilov východiskového glykovaného hemoglobínu (HbA1c) kombinácia znížila UACR oproti východiskovej hodnote o 53 %, 47 %, 63 % a 55 %. [17]</p>
<p>CONFIDENCE však hodnotila UACR po 180 dňoch, nie obličkové zlyhanie ani úmrtie. Či súčasné nasadenie dvoch liekov prinesie viac ako ich postupné pridávanie, a či sa väčší pokles UACR premietne do úmernej redukcie tvrdých cieľov, štúdia nehovorí. Štúdia, ktorá by testovala štvorkombináciu inhibítora RAS, inhibítora SGLT2, finerenónu a agonistu receptora GLP-1 s tvrdými cieľmi, v citovaných prácach nefiguruje. Odhad prínosu štvorkombinácie preto stojí na predpoklade, že sa účinky jednotlivých liekov sčítavajú.</p>
<h2>Liečba zameraná na cieľ: návrh verzus súčasné dôkazy</h2>
<p>Podstatou návrhu autorov je opakovane merať UACR, pri pretrvávajúcej albuminúrii liečbu zintenzívniť a pokles UACR vnímať ako marker odpovede na liečbu. [1] Klinicky je to lákavé, pretože UACR reaguje v priebehu týždňov, kým zmena glomerulovej filtrácie sa ukáže až po rokoch. Pri aplikácii na jednotlivého pacienta však narážame na tri problémy.</p>
<p>Prvým je biologická variabilita. Austrálska prospektívna štúdia so 157 klinicky stabilnými ambulantnými pacientmi merala UACR v ranných vzorkách v dvoch po sebe nasledujúcich dňoch. Na to, aby zmena s 95 % istotou znamenala skutočnú zmenu stavu, bola pri UACR v pásme mikroalbuminúrie (27 až 265 mg/g) potrebná zmena o ±170 %, pri makroalbuminúrii (nad 265 mg/g) o ±83 % a pri proteinúrii v nefrotickom pásme o ±48 %. [10] KDIGO 2024 uvádza, že 95 % IS pri opakovanom meraní UACR je približne 50 %. Za zmenu prekračujúcu očakávanú variabilitu považuje až zdvojnásobenie UACR a pokles až o 50 % hodnotí ako zlučiteľný s náhodným kolísaním. [2]</p>
<p>Druhým problémom je rozdiel medzi skupinovou a individuálnou úrovňou. Hranica 30 % v metaanalýzach označuje rozdiel geometrických priemerov medzi liečenou a kontrolnou skupinou. [4, 5] Nie je to individuálna hranica, ktorej prekročenie by u konkrétneho pacienta potvrdilo „odpoveď“ na liečbu. Na základe uvedených údajov o variabilite (ide o našu interpretáciu, nie o tvrdenie autorov prehľadu) jedno porovnanie dvoch náhodných vzoriek nestačí na to, aby sa pokles o 30 % u jednotlivca dal odlíšiť od šumu. Rozumným kompromisom, opäť ako náš návrh, je porovnávať priemer z dvoch alebo troch meraní pred zmenou liečby a po nej, v rovnakom type vzorky a v rovnakom laboratóriu.</p>
<p>Tretím problémom je chýbajúci dôkaz o samotnej stratégii. Citované práce ukazujú, že nižšia dosiahnutá albuminúria súvisí s lepšou prognózou. Neukazujú, že pacienti liečení podľa vopred stanoveného cieľa UACR majú lepšie výsledky než pacienti liečení podľa súčasných odporúčaní. Skúsenosť s duálnou blokádou RAS ukazuje, že bez takéhoto dôkazu sa môže intenzifikácia zameraná na marker obrátiť proti pacientovi. [11, 12] Liečba zameraná na cieľ je teda zdôvodnenou hypotézou, nie overeným postupom.</p>
<p>Odporúčania KDIGO 2024 zatiaľ stoja na konzervatívnejšej pozícii. Albuminúriu a glomerulovú filtráciu odporúčajú hodnotiť pri CKD aspoň raz ročne a častejšie u pacientov s vyšším rizikom progresie vtedy, keď meranie ovplyvní liečebné rozhodnutia. Orientačná frekvencia podľa tepelnej mapy je 1 až 4 a viac meraní ročne. [2]</p>
<h2>Správne meranie ako predpoklad</h2>
<p>Ak má UACR slúžiť na rozhodovanie, musí sa merať štandardne. KDIGO 2024 uprednostňuje UACR pred semikvantitatívnymi testovacími prúžkami a vzorku z prvého ranného moču zo stredného prúdu. Hodnotu UACR aspoň 30 mg/g (3 mg/mmol) z náhodnej vzorky odporúča potvrdiť ďalšou vzorkou z prvého ranného moču. Po náhodnom zistení zvýšeného UACR treba vyšetrenie na potvrdenie CKD zopakovať. [2]</p>
<p>Falošne zvýšený UACR môže spôsobiť hematúria, menštruácia, fyzická záťaž, symptomatická infekcia močových ciest, nízka hmotnosť a nízke vylučovanie kreatinínu napríklad pri akútnom poškodení obličiek alebo nízkom príjme bielkovín. Ženy majú pre nižšie vylučovanie kreatinínu pri rovnakom vylučovaní albumínu vyšší UACR než muži. U starších a krehkých ľudí môže byť UACR vyšší v dôsledku úbytku svalovej hmoty a KDIGO odporúča zohľadniť sarkopéniu pri interpretácii. [2]</p>
<h2>Albuminúria v rovnici rizika zlyhania obličiek</h2>
<p>UACR je súčasťou štvorpremennej rovnice Kidney Failure Risk Equation (KFRE) spolu s vekom, pohlavím a eGFR. [2] KDIGO 2024 odporúča pri CKD G3 až G5 používať externe validovanú rovnicu na odhad absolútneho rizika zlyhania obličiek (1A). Päťročné riziko 3 až 5 % možno použiť pri rozhodovaní o odoslaní k nefrológovi, dvojročné riziko nad 10 % pri načasovaní multidisciplinárnej starostlivosti a dvojročné riziko nad 40 % pri edukácii o metódach a príprave na náhradu funkcie obličiek vrátane cievneho prístupu a odoslania na transplantáciu. [2]</p>
<p>V medzinárodnej validácii s 31 kohortami a 721 357 pacientmi s CKD G3 až G5 z viac ako 30 krajín mala pôvodná rovnica C-štatistiku 0,90 (95 % IS 0,89 až 0,92) pre 2 roky a 0,88 (95 % IS 0,86 až 0,90) pre 5 rokov. V niektorých kohortách mimo Severnej Ameriky však riziko nadhodnocovala. Korekčný faktor, ktorý znižoval východiskové riziko o 32,9 % pre 2 roky a o 16,5 % pre 5 rokov, zlepšil kalibráciu v 12 z 15 a v 10 z 13 kohort mimo Severnej Ameriky. [18] Z toho podľa nás vyplýva, že pri slovenských pacientoch je rozumné používať verziu rovnice s kalibráciou pre populácie mimo Severnej Ameriky.</p>
<p>Prehľad Rashida a spol. hovorí o stratifikácii rizika podľa albuminúrie. [1] Z pohľadu KDIGO je presnejšie hovoriť o stratifikácii podľa kombinácie albuminúrie a glomerulovej filtrácie s prepočtom na absolútne riziko, pretože tepelná mapa sama osebe individuálnu predpoveď neumožňuje. [2]</p>
<h2>Osobitné skupiny pacientov</h2>
<p><strong>CKD bez diabetu.</strong> V aktualizovanej metaanalýze sa jasný dôkaz, že by vzťah medzi poklesom UACR a prognózou závisel od príčiny CKD, nenašiel. [5] V DAPA-CKD bol pokles UACR u pacientov bez diabetu menší, gradient rizika však podobný. [9] Pri glomerulopatiách sa v praxi aj v štúdiách často používa pomer bielkovín a kreatinínu v moči (UPCR), ktorého výsledky sa s UACR nedajú zamieňať bez prepočtu.</p>
<p><strong>Nízka východisková albuminúria.</strong> Pri UACR pod 30 mg/g je vzťah medzi zmenou albuminúrie a klinickým cieľom menej istý [4] a pri malých absolútnych hodnotách je relatívna variabilita merania najvyššia. [10] Pri albuminúrii A1 preto pri hodnotení účinku liečby dáva väčší zmysel sledovať sklon glomerulovej filtrácie.</p>
<p><strong>Starší a krehkí pacienti.</strong> Okrem vplyvu sarkopénie na UACR [2] treba pri zintenzívňovaní liečby zvažovať riziko hypotenzie, hyperkaliémie a akútneho poškodenia obličiek, ktoré pri kombinácii viacerých hemodynamicky aktívnych liekov rastie. [12] Absolútny prínos intenzifikácie treba vážiť proti očakávanej dĺžke života a konkurenčnému riziku úmrtia z iných príčin.</p>
<p><strong>Dialýza a transplantácia.</strong> Citované randomizované štúdie zaraďovali pacientov s definovanou glomerulovou filtráciou, napríklad FLOW od 25 ml/min/1,73 m², CONFIDENCE od 30 ml/min/1,73 m² a EMPA-KIDNEY od 20 ml/min/1,73 m², a pacientov na dialýze nezahŕňali. [14, 15, 16] Koncepcia liečby zameranej na cieľ podľa UACR sa na dialyzovaných pacientov nevzťahuje. Či a ako ju preniesť na príjemcov transplantátu obličky, citované práce nehodnotili.</p>
<h2>Čo z toho vyplýva pre slovenskú prax</h2>
<p>Najväčšou medzerou nie je to, či UACR merať každé tri alebo každých šesť mesiacov, ale to, či sa meria vôbec. V metaanalýze individuálnych dát z CKD Prognosis Consortium s viac ako 3 miliónmi ľudí s diabetom alebo artériovou hypertenziou malo UACR vyšetrené počas dvojročného obdobia v klinických kohortách bežnej populácie 35,1 % ľudí s diabetom a len 4,1 % ľudí s hypertenziou. Medzi vyšetrenými pritom malo UACR aspoň 30 mg/g 32,1 % ľudí s diabetom a 21,9 % ľudí s hypertenziou. [19] Publikované slovenské údaje o tom, ako často sa UACR v ambulanciách meria, sa pri príprave článku nepodarilo nájsť.</p>
<p>Pre ambulanciu nefrológa, diabetológa a všeobecného lekára z toho vyplýva niekoľko praktických krokov, ktoré sú v súlade s odporúčaniami KDIGO a nevyžadujú prijať liečbu zameranú na cieľ ako overený postup:</p>
<ul>
<li>Merať UACR, a nielen eGFR, u ľudí s diabetom, hypertenziou a ďalšími rizikovými faktormi CKD a pri CKD aspoň raz ročne, pri vyššom riziku častejšie. [2]</li>
<li>Uvádzať jednotky jednoznačne. Výsledok môže byť v mg/mmol alebo v mg/g a väčšina citovaných štúdií používa mg/g: 3 mg/mmol zodpovedá 30 mg/g a 30 mg/mmol zodpovedá 300 mg/g. [2]</li>
<li>Hodnotu, ktorá vedie k zmene liečby, potvrdiť ďalšou vzorkou prvého ranného moču a vyhnúť sa odberu po záťaži, pri menštruácii alebo infekcii. [2]</li>
<li>Pred nasadením lieku s antialbuminurickým účinkom a s odstupom po ňom zaznamenať UACR, aby bolo možné posúdiť odpoveď na liečbu aj reziduálnu albuminúriu. Pri interpretácii rátať s variabilitou merania. [2, 10]</li>
<li>Pretrvávajúcu albuminúriu napriek maximálnej tolerovanej dávke inhibítora RAS a liečbe inhibítorom SGLT2 vnímať ako signál na prehodnotenie liečby, pri diabete 2. typu vrátane nesteroidového antagonistu mineralokortikoidových receptorov podľa KDIGO. [2]</li>
<li>Pri CKD G3 až G5 dopĺňať UACR a eGFR výpočtom KFRE, ktorý lepšie odhadne absolútne riziko než samotná kategória na tepelnej mape. [2, 18]</li>
</ul>
<p>V dialyzačnom stredisku má téma význam skôr nepriamy: dôsledné meranie albuminúrie a včasná nefroprotektívna liečba v predialyzačnej starostlivosti patria k spôsobom, ako začiatok náhrady funkcie obličiek oddialiť. KFRE zároveň pomáha načasovať prípravu cievneho prístupu a edukáciu o metódach. [2]</p>
<h2>Limity</h2>
<ul>
<li>Plný text prehľadu nebol dostupný. Tézy prehľadu sú prevzaté z abstraktu a nevieme posúdiť, ako autori v plnom texte konkrétne navrhujú frekvenciu meraní, cieľové hodnoty ani postup zintenzívňovania liečby.</li>
<li>Ide o prehľadový článok, nie o intervenčnú štúdiu. Návrh liečby zameranej na cieľ podľa UACR nebol testovaný v randomizovanej štúdii s tvrdými cieľmi.</li>
<li>Vzťah medzi poklesom UACR a prognózou je odvodený z rozdielov medzi skupinami v štúdiách. Na úrovni jednotlivca ho obmedzuje biologická variabilita UACR.</li>
<li>Hodnotenie zostáva neisté pri nízkej východiskovej albuminúrii a pre intervencie s iným mechanizmom účinku, ako ukázali štúdie duálnej blokády RAS.</li>
<li>Dôkazy o kombináciách liekov stoja na zmene UACR za 180 dní. Údaje o štvorkombinácii s tvrdými cieľmi chýbajú.</li>
<li>Publikované údaje o frekvencii merania UACR na Slovensku sa nepodarilo nájsť, preto sa opierame o medzinárodné kohorty.</li>
</ul>
<h2>Záver</h2>
<p>Prehľad Rashida, Heerspinka a Inkerovej dobre zhŕňa, prečo je albuminúria viac než diagnostický údaj: je silným prediktorom rizika, rýchlo reaguje na liečbu a pokles UACR o 30 % súvisí v metaanalýze 48 randomizovaných štúdií s priemerne o 19 % nižším rizikom zlyhania obličiek alebo zdvojnásobenia kreatinínu. Reziduálna albuminúria počas liečby označuje pacientov s pretrvávajúcim vysokým rizikom. Návrh liečiť podľa cieľovej hodnoty UACR je však zatiaľ hypotézou: individuálna variabilita merania je veľká, odporúčania cieľovú hodnotu nestanovujú a skúsenosť s duálnou blokádou RAS ukazuje, že nižšia albuminúria sama osebe nezaručuje prínos. V praxi je dnes najväčší prínos v tom, aby sa UACR meral štandardne, opakovane a pri rozhodovaní sa využívala spolu s eGFR a KFRE.</p>
<hr>
<p><em>Článok je určený zdravotníckym pracovníkom. Nenahrádza individuálne posúdenie pacienta.</em></p>
<h2>Zdroje</h2>
<ol>
<li><small><em>Ishfaq Rashid, Hiddo J. L. Heerspink, Lesley A. Inker. An Albuminuria-Guided Approach to Risk Stratification and Therapeutic Decision-Making in CKD. American Journal of Kidney Diseases. 2027, 89(1), 122-135. <a href="https://doi.org/10.1053/j.ajkd.2026.06.033" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2026.06.033</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42971273/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ajkd.org/article/S0272-6386(26)01191-1/fulltext" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group. KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney International. 2024, 105(4S), S117-S314. <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.kidney-international.org/article/S0085-2538(23)00766-4/fulltext" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Josef Coresh, Hiddo J. L. Heerspink, Yingying Sang, Kunihiro Matsushita, Johan Arnlov, Brad C. Astor, Corri Black, Nigel J. Brunskill, Juan-Jesus Carrero, Harold I. Feldman, Caroline S. Fox, Lesley A. Inker, Areef Ishani, Sadayoshi Ito, Simerjot Jassal, Tsuneo Konta, Kevan Polkinghorne, Solfrid Romundstad, Marit D. Solbu, Nikita Stempniewicz, Benedicte Stengel, Marcello Tonelli, Mitsumasa Umesawa, Sushrut S. Waikar, Chi-Pang Wen, Jack F. M. Wetzels, Mark Woodward, Morgan E. Grams, Csaba P. Kovesdy, Andrew S. Levey, Ron T. Gansevoort, Chronic Kidney Disease Prognosis Consortium and Chronic Kidney Disease Epidemiology Collaboration. Change in albuminuria and subsequent risk of end-stage kidney disease: an individual participant-level consortium meta-analysis of observational studies. The Lancet Diabetes &amp; Endocrinology. 2019, 7(2), 115-127. <a href="https://doi.org/10.1016/S2213-8587(18)30313-9" target="_blank" rel="noopener noreferrer">DOI 10.1016/S2213-8587(18)30313-9</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30635225/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.thelancet.com/journals/landia/article/PIIS2213-8587(18)30313-9/fulltext" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Hiddo J. L. Heerspink, Tom Greene, Hocine Tighiouart, Ron T. Gansevoort, Josef Coresh, Andrew L. Simon, Tak Mao Chan, Fan Fan Hou, Julia B. Lewis, Francesco Locatelli, Manuel Praga, Francesco Paolo Schena, Andrew S. Levey, Lesley A. Inker, Chronic Kidney Disease Epidemiology Collaboration. Change in albuminuria as a surrogate endpoint for progression of kidney disease: a meta-analysis of treatment effects in randomised clinical trials. The Lancet Diabetes &amp; Endocrinology. 2019, 7(2), 128-139. <a href="https://doi.org/10.1016/S2213-8587(18)30314-0" target="_blank" rel="noopener noreferrer">DOI 10.1016/S2213-8587(18)30314-0</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30635226/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.thelancet.com/journals/landia/article/PIIS2213-8587(18)30314-0/fulltext" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Hiddo J. L. Heerspink, Willem H. Collier, Juhi Chaudhari, Shiyuan Miao, Hocine Tighiouart, Gerald B. Appel, Fernando Caravaca-Fontán, Jürgen Floege, Thierry Hannedouche, Enyu Imai, Tazeen H. Jafar, Julia B. Lewis, Philip K. T. Li, Francesco Locatelli, Bart D. Maes, Brendon L. Neuen, Vlado Perkovic, Ronald D. Perrone, Giuseppe Remuzzi, Francesco P. Schena, Christoph Wanner, Tom Greene, Lesley A. Inker. A meta-analysis of albuminuria as a surrogate endpoint for kidney failure. Nature Medicine. 2026, 32(1), 281-287. <a href="https://doi.org/10.1038/s41591-025-04057-z" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41591-025-04057-z</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41198855/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nature.com/articles/s41591-025-04057-z" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Andrew S. Levey, Ron T. Gansevoort, Josef Coresh, Lesley A. Inker, Hiddo L. Heerspink, Morgan E. Grams, Tom Greene, Hocine Tighiouart, Kunihiro Matsushita, Shoshana H. Ballew, Yingying Sang, Edward Vonesh, Jian Ying, Tom Manley, Dick de Zeeuw, Kai-Uwe Eckardt, Adeera Levin, Vlado Perkovic, Luxia Zhang, Kerry Willis. Change in Albuminuria and GFR as End Points for Clinical Trials in Early Stages of CKD: A Scientific Workshop Sponsored by the National Kidney Foundation in Collaboration With the US Food and Drug Administration and European Medicines Agency. American Journal of Kidney Diseases. 2020, 75(1), 84-104. <a href="https://doi.org/10.1053/j.ajkd.2019.06.009" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2019.06.009</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31473020/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ajkd.org/article/S0272-6386(19)30883-2/fulltext" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Dick de Zeeuw, Giuseppe Remuzzi, Hans-Henrik Parving, William F. Keane, Zhongxin Zhang, Shahnaz Shahinfar, Steve Snapinn, Mark E. Cooper, William E. Mitch, Barry M. Brenner. Proteinuria, a target for renoprotection in patients with type 2 diabetic nephropathy: lessons from RENAAL. Kidney International. 2004, 65(6), 2309-2320. <a href="https://doi.org/10.1111/j.1523-1755.2004.00653.x" target="_blank" rel="noopener noreferrer">DOI 10.1111/j.1523-1755.2004.00653.x</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/15149345/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.kidney-international.org/article/S0085-2538(15)49977-6/fulltext" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Megumi Oshima, Brendon L. Neuen, JingWei Li, Vlado Perkovic, David M. Charytan, Dick de Zeeuw, Robert Edwards, Tom Greene, Adeera Levin, Kenneth W. Mahaffey, Luca De Nicola, Carol Pollock, Norman Rosenthal, David C. Wheeler, Meg J. Jardine, Hiddo J. L. Heerspink. Early Change in Albuminuria with Canagliflozin Predicts Kidney and Cardiovascular Outcomes: A PostHoc Analysis from the CREDENCE Trial. Journal of the American Society of Nephrology. 2020, 31(12), 2925-2936. <a href="https://doi.org/10.1681/ASN.2020050723" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.2020050723</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32998938/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ovid.com/10.1681/ASN.2020050723" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Dominique van Mil, Priya Vart, Glenn M. Chertow, Ron T. Gansevoort, Peter Rossing, Robert D. Toto, Ricardo Correa-Rotter, Anna Maria Langkilde, C. David Sjöström, David C. Wheeler, Hiddo J. L. Heerspink. Baseline, Early Changes, and Residual Albuminuria: Post Hoc Analysis of a Randomized Clinical Trial of Dapagliflozin in Chronic Kidney Disease. Clinical Journal of the American Society of Nephrology. 2024, 19(12), 1574-1584. <a href="https://doi.org/10.2215/CJN.0000000000000550" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.0000000000000550</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39475817/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ovid.com/10.2215/CJN.0000000000000550" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Chetana N. Naresh, Andrew Hayen, Alexander Weening, Jonathan C. Craig, Steven J. Chadban. Day-to-day variability in spot urine albumin-creatinine ratio. American Journal of Kidney Diseases. 2013, 62(6), 1095-1101. <a href="https://doi.org/10.1053/j.ajkd.2013.06.016" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2013.06.016</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/23958401/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ajkd.org/article/S0272-6386(13)01007-X/fulltext" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Johannes F. E. Mann, Roland E. Schmieder, Matthew McQueen, Leanne Dyal, Helmut Schumacher, Janice Pogue, Xingyu Wang, Aldo Maggioni, Andrzej Budaj, Suphachai Chaithiraphan, Kenneth Dickstein, Matyas Keltai, Kaj Metsärinne, Ali Oto, Alexander Parkhomenko, Leopoldo S. Piegas, Tage L. Svendsen, Koon K. Teo, Salim Yusuf, ONTARGET investigators. Renal outcomes with telmisartan, ramipril, or both, in people at high vascular risk (the ONTARGET study): a multicentre, randomised, double-blind, controlled trial. The Lancet. 2008, 372(9638), 547-553. <a href="https://doi.org/10.1016/S0140-6736(08)61236-2" target="_blank" rel="noopener noreferrer">DOI 10.1016/S0140-6736(08)61236-2</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/18707986/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.thelancet.com/journals/lancet/article/PIIS0140-6736(08)61236-2/fulltext" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Linda F. Fried, Nicholas Emanuele, Jane H. Zhang, Mary Brophy, Todd A. Conner, William Duckworth, David J. Leehey, Peter A. McCullough, Theresa O'Connor, Paul M. Palevsky, Robert F. Reilly, Stephen L. Seliger, Stuart R. Warren, Suzanne Watnick, Peter Peduzzi, Peter Guarino, VA NEPHRON-D Investigators. Combined angiotensin inhibition for the treatment of diabetic nephropathy. The New England Journal of Medicine. 2013, 369(20), 1892-1903. <a href="https://doi.org/10.1056/NEJMoa1303154" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa1303154</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/24206457/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa1303154" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>George L. Bakris, Rajiv Agarwal, Stefan D. Anker, Bertram Pitt, Luis M. Ruilope, Peter Rossing, Peter Kolkhof, Christina Nowack, Patrick Schloemer, Amer Joseph, Gerasimos Filippatos, FIDELIO-DKD Investigators. Effect of Finerenone on Chronic Kidney Disease Outcomes in Type 2 Diabetes. The New England Journal of Medicine. 2020, 383(23), 2219-2229. <a href="https://doi.org/10.1056/NEJMoa2025845" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2025845</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33264825/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2025845" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>The EMPA-KIDNEY Collaborative Group, William G. Herrington, Natalie Staplin, Christoph Wanner, Jennifer B. Green, Sibylle J. Hauske, Jonathan R. Emberson, David Preiss, Parminder Judge, Kaitlin J. Mayne, Sarah Y. A. Ng, Emily Sammons, Doreen Zhu, Michael Hill, Will Stevens, Karl Wallendszus, Susanne Brenner, Alfred K. Cheung, Zhi-Hong Liu, Jing Li, Lai Seong Hooi, Wen Liu, Takashi Kadowaki, Masaomi Nangaku, Adeera Levin, David Cherney, Aldo P. Maggioni, Roberto Pontremoli, Rajat Deo, Shinya Goto, Xavier Rossello, Katherine R. Tuttle, Dominik Steubl, Michaela Petrini, Dan Massey, Jens Eilbracht, Martina Brueckmann, Martin J. Landray, Colin Baigent, Richard Haynes. Empagliflozin in Patients with Chronic Kidney Disease. The New England Journal of Medicine. 2023, 388(2), 117-127. <a href="https://doi.org/10.1056/NEJMoa2204233" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2204233</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36331190/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2204233" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Vlado Perkovic, Katherine R. Tuttle, Peter Rossing, Kenneth W. Mahaffey, Johannes F. E. Mann, George Bakris, Florian M. M. Baeres, Thomas Idorn, Heidrun Bosch-Traberg, Nanna Leonora Lausvig, Richard Pratley, FLOW Trial Committees and Investigators. Effects of Semaglutide on Chronic Kidney Disease in Patients with Type 2 Diabetes. The New England Journal of Medicine. 2024, 391(2), 109-121. <a href="https://doi.org/10.1056/NEJMoa2403347" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2403347</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38785209/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2403347" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Rajiv Agarwal, Jennifer B. Green, Hiddo J. L. Heerspink, Johannes F. E. Mann, Janet B. McGill, Amy K. Mottl, Julio Rosenstock, Peter Rossing, Muthiah Vaduganathan, Meike Brinker, Robert Edfors, Na Li, Markus F. Scheerer, Charlie Scott, Masaomi Nangaku, CONFIDENCE Investigators. Finerenone with Empagliflozin in Chronic Kidney Disease and Type 2 Diabetes. The New England Journal of Medicine. 2025, 393(6), 533-543. <a href="https://doi.org/10.1056/NEJMoa2410659" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2410659</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40470996/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2410659" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Janet B. McGill, Jennifer B. Green, Hiddo J. L. Heerspink, Johannes F. E. Mann, Amy K. Mottl, Julio Rosenstock, Peter Rossing, Muthiah Vaduganathan, Masaomi Nangaku, Meike Brinker, Charlie Scott, Katja Rohwedder, Li Li, Na Li, Margarida Seco, Rajiv Agarwal. Impact of Simultaneous Initiation of Finerenone and Empagliflozin on Albuminuria Irrespective of Baseline HbA1c Levels: A Participant-Level Exploratory Analysis of the Randomised CONFIDENCE Trial. Diabetes, Obesity and Metabolism. 2026, 28(9), 7964-7973. <a href="https://doi.org/10.1111/dom.70949" target="_blank" rel="noopener noreferrer">DOI 10.1111/dom.70949</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42297748/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://dom-pubs.onlinelibrary.wiley.com/doi/10.1111/dom.70949" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Navdeep Tangri, Morgan E. Grams, Andrew S. Levey, Josef Coresh, Lawrence J. Appel, Brad C. Astor, Gabriel Chodick, Allan J. Collins, Ognjenka Djurdjev, C. Raina Elley, Marie Evans, Amit X. Garg, Stein I. Hallan, Lesley A. Inker, Sadayoshi Ito, Sun Ha Jee, Csaba P. Kovesdy, Florian Kronenberg, Hiddo J. Lambers Heerspink, Angharad Marks, Girish N. Nadkarni, Sankar D. Navaneethan, Robert G. Nelson, Stephanie Titze, Mark J. Sarnak, Benedicte Stengel, Mark Woodward, Kunitoshi Iseki, CKD Prognosis Consortium. Multinational Assessment of Accuracy of Equations for Predicting Risk of Kidney Failure: A Meta-analysis. JAMA. 2016, 315(2), 164-174. <a href="https://doi.org/10.1001/jama.2015.18202" target="_blank" rel="noopener noreferrer">DOI 10.1001/jama.2015.18202</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/26757465/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://jamanetwork.com/journals/jama/fullarticle/10.1001/jama.2015.18202" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Jung-Im Shin, Alex R. Chang, Morgan E. Grams, Josef Coresh, Shoshana H. Ballew, Aditya Surapaneni, Kunihiro Matsushita, Henk J. G. Bilo, Juan J. Carrero, Gabriel Chodick, Kenn B. Daratha, Simerjot K. Jassal, Girish N. Nadkarni, Robert G. Nelson, Christoph Nowak, Nikita Stempniewicz, Keiichi Sumida, Jamie P. Traynor, Mark Woodward, Yingying Sang, Ron T. Gansevoort, CKD Prognosis Consortium. Albuminuria Testing in Hypertension and Diabetes: An Individual-Participant Data Meta-Analysis in a Global Consortium. Hypertension. 2021, 78(4), 1042-1052. <a href="https://doi.org/10.1161/HYPERTENSIONAHA.121.17323" target="_blank" rel="noopener noreferrer">DOI 10.1161/HYPERTENSIONAHA.121.17323</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34365812/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ahajournals.org/doi/10.1161/HYPERTENSIONAHA.121.17323" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
<p><small><em>Poznámka k dôkazom: Spracovaný prehľad [1] bol overený v PubMed (typ publikácie Review, bez errata a stiahnutia) a v Crossrefe. Jeho plný text nebol dostupný (vydavateľ uzavrel prístup, OpenAlex uvádza uzavretý prístup), preto sú tézy prehľadu prevzaté len z abstraktu. Odporúčania KDIGO 2024 [2] boli overené v plnom texte. Údaje o frekvencii testovania [19] boli overené v plnom texte v PMC. Ostatné čísla sú prevzaté z abstraktov v PubMed. Analýza [17] je prieskumná a štúdie [7, 8, 9] sú post hoc analýzy. K prácam [12] a [18] existuje erratum, citované údaje sú z aktuálnych abstraktov.</em></small></p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=albuminuria-uacr-workshop-nkf-impact">Albuminúria pri chronickej chorobe obličiek. Kedy uprednostniť pomer albumínu ku kreatinínu?</a></li>
<li><a href="article.php?slug=finerenon-empagliflozin-confidence-albuminuria-krvny-tlak">Finerenón s empagliflozínom pri CKD a diabete 2. typu: vysvetľuje pokles albuminúrie krvný tlak?</a></li>
<li><a href="article.php?slug=kombinovana-nefroprotektivna-liecba-ckd-ras-sglt2-finerenon">Kombinovaná nefroprotektívna liečba pri chronickej chorobe obličiek: ako vrstviť inhibítory RAS, inhibítory SGLT2 a finerenón</a></li>
<li><a href="article.php?slug=semaglutid-oblickove-vysledky-flow">Semaglutid v štúdii FLOW a obličkové výsledky pri diabete 2. typu</a></li>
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
    'log_prefix' => 'add_albuminuria-uacr-vodidlo-liecby-ckd-prehlad-ajkd_article',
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
