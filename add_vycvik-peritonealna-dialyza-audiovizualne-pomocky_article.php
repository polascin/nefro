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
    'title'        => 'Výcvik pri peritoneálnej dialýze a skorý prechod na hemodialýzu',
    'slug'         => 'vycvik-peritonealna-dialyza-audiovizualne-pomocky',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Vo francúzskom registri sa audiovizuálna pomôcka pri výcviku na peritoneálnu dialýzu spájala s nižšou šancou na skorý prechod na hemodialýzu. Príčinný účinok zostáva nepreukázaný.',
    'content'      => <<<'HTML'
<p>Vo francúzskom registri prechádzali pacienti, pri ktorých sestra použila audiovizuálnu pomôcku pri výcviku na peritoneálnu dialýzu (PD), v prvých šiestich mesiacoch menej často na hemodialýzu (HD). Upravený pomer šancí bol 0,70. Z registra však nevieme určiť, či ju vysvetľuje pomôcka, spôsob, akým ju sestra použila, alebo rozdiely medzi pacientmi a pracoviskami. Pri rozhodovaní v ambulancii má preto význam najmä otázka, kde môže pomôcka doplniť praktický výcvik a ako overiť, že pacient zvládne liečbu doma. [1, 2]</p>
<figure>
<img src="img/vycvik-peritonealna-dialyza-audiovizualne-pomocky.png" alt="Tyrkysové vlny a priesvitné plochy s jantárovými bodmi symbolizujú opakovanú audiovizuálnu ukážku pri výcviku na domácu dialýzu." width="1600" height="1000">
<figcaption>
Ilustračná scéna. Tyrkysové vlny a rad priesvitných plôch s jantárovými bodmi znázorňujú zvuk a sled obrazov pri výcviku na domácu dialýzu.
</figcaption>
</figure>
<h2>Čo znamená udržať pacienta na peritoneálnej dialýze</h2>
<p>Prvé týždne domácej liečby preveria, či sa dá postup naučený pod dohľadom opakovať v bežnom živote. Pacient potrebuje vedieť vykonať výmenu, udržať aseptickú techniku, rozpoznať odchýlku a vedieť, komu ju oznámiť. Niektoré z týchto úloh sa dajú dobre ukázať obrazom a zvukom. Pri iných sa zručnosť prejaví až pri samostatnom predvedení postupu alebo pri odpovedi na otázku, čo by pacient urobil v neočakávanej situácii. Znalosť správneho poradia krokov, praktická zručnosť a udržanie liečby doma sú tri odlišné výsledky. [2, 3, 14]</p>
<p>Francúzska štúdia sa zamerala na posledný z nich. Za skorý prechod považovala HD trvajúcu dlhšie než dva mesiace v prvých šiestich mesiacoch PD. Takéto vymedzenie vylučuje krátke preklenovacie liečby. Zahŕňa však aj situácie, ktoré výcvik sotva ovplyvní. Dlhší prechod môže byť primeranou odpoveďou na klinickú komplikáciu, zmenu možností domácej starostlivosti alebo na preferencie pacienta. Samotný počet prechodov preto treba čítať spolu s dôvodmi. Úmrtie, transplantácia a obnovenie funkcie obličiek sú samostatné udalosti a majú iný význam než prechod na HD. Pri hodnotení kvality programu má význam vedieť, kto a prečo z PD odišiel, aj to, čo pacient od liečby očakával. [1, 3, 13]</p>
<h2>Koho sledovali a čo sestry zaznamenávali</h2>
<p>Lucile Moisan a spoluautori retrospektívne analyzovali ošetrovateľský modul frankofónneho Registra peritoneálnej dialýzy (RDPLF, <em>Registre de dialyse péritonéale de langue française</em>). Zaradili dospelých, ktorí začali samostatnú PD v metropolitnom Francúzsku od roku 2010 do roku 2020. Sledovanie uzavreli na konci roku 2023. Vylúčili asistovanú PD a strediská s menej ako piatimi novými pacientmi v danom období. Analýza zahŕňala 2 737 pacientov zo 78 stredísk. Medián veku bol 59 rokov a medzikvartilové rozpätie 46 až 69 rokov. Diabetes malo 650 pacientov. Približne polovicu pacientov liečili kontinuálnou ambulantnou peritoneálnou dialýzou. [1]</p>
<p>Pri 2 715 pacientoch viedla výcvik sestra, ktorú register označil ako špecializovanú na PD. Pri 2 511 bol teoretický výcvik označený ako prispôsobený pacientovi. Písomné materiály dostalo 2 322 pacientov, hodnotiaci formulár sa použil pri 1 808 a audiovizuálna pomôcka pri 883. Pomôcky sa mohli kombinovať. Porovnanie teda sleduje prítomnosť audiovizuálneho prvku v obvyklej starostlivosti. Register neuvádza, či pacient sledoval krátku ukážku, celý výmenný postup alebo materiál, ku ktorému sa mohol doma vracať. Z jedného poľa v registri preto nemožno zostaviť výcvikový program, ktorý by sa dal zopakovať na inom pracovisku. [1]</p>
<p>Pomôcku sestry použili približne pri tretine pacientov. Za pravidelnú prax strediska autori považovali použitie aspoň pri troch štvrtinách jeho pacientov. Túto podmienku splnili štyri strediská. Register neukazuje, podľa čoho strediská rozhodovali o použití pomôcky. Niektoré pracoviská mohli pomôcku ponúkať najmä pacientom, ktorým taký spôsob učenia vyhovoval. Inde mohla byť súčasťou lepšie vybaveného alebo dôslednejšie organizovaného výcviku. Na odhad prínosu pre jednotlivca by sme potrebovali vedieť, ako sestry rozhodovali, komu pomôcku ponúknu, aj to, ako vyzerala následná starostlivosť. [1, 2]</p>
<h2>Veľkosť a neistota pozorovanej súvislosti</h2>
<p>V celej kohorte nastal skorý prechod u 204 z 2 737 pacientov, teda približne u 7,5 %. V opisných údajoch z prvého súboru po doplnení chýbajúcich hodnôt nastal u 51 z 883 pacientov s audiovizuálnou pomôckou (5,8 %) a u 153 z 1 854 pacientov bez nej (8,3 %). Rozdiel približne 2,5 percentuálneho bodu opisuje tieto dve skupiny. Jeho použitie ako predpokladaného účinku by vyžadovalo porovnateľné skupiny a rovnaké podmienky výcviku. [1]</p>
<p>V logistickej regresii bol upravený pomer šancí (OR, z anglického <em>odds ratio</em>) 0,70 s 95 % intervalom spoľahlivosti (IS) 0,50 až 0,98. Odhad vyjadruje o 30 % nižšiu šancu na skorý prechod v použitom modeli. Podiely pacientov a pomer šancí zohľadňujú odlišné veličiny, preto z tohto odhadu nemožno vypočítať, koľkým prechodom by pracovisko pridaním videa predišlo. Horná hranica intervalu je blízko hodnoty 1. Pri čítaní odhadu treba zohľadniť aj rozdiely medzi skupinami, ktoré register nezachytil. [1]</p>
<p>Neupravený pomer šancí bol 0,68 (95 % IS 0,50 až 0,95). V dodatku je pri analýze bez doplnenia chýbajúcich hodnôt podobný neupravený výsledok (OR 0,70, 95 % IS 0,50 až 0,96). Táto kontrola podporuje stabilitu neupravenej súvislosti. O stabilite upraveného modelu z nej nemožno usudzovať. [1]</p>
<p>Pri písomnej pomôcke bol upravený OR 0,83 (95 % IS 0,55 až 1,24). Interval zahŕňa nižšiu aj vyššiu šancu na prechod. Použitie hodnotiaceho formulára sa presvedčivo nespájalo s výsledkom ani v jednorozmernej analýze. V registri pritom chýbal obsah formulára a spôsob hodnotenia. Jedna sestra môže zaznamenať, či pacient opísal postup, iná môže sledovať celú samostatnú výmenu. Takéto rozdiely sa pri premennej „použitý formulár“ stratia. Takmer všeobecné zapojenie špecializovaných sestier podobne obmedzuje porovnanie s výcvikom, ktorý vedie sestra bez tejto skúsenosti. [1, 2]</p>
<h2>Kto prechádzal na hemodialýzu častejšie</h2>
<p>Predchádzajúca HD sa v kohorte spájala s vyššou šancou na skorý prechod oproti priamej PD (upravený OR 2,35, 95 % IS 1,60 až 3,44). Podobnú súvislosť ukázal Register renálnych údajov Spojených štátov (<em>United States Renal Data System</em>). Retrospektívna kohorta zahŕňala 263 013 osôb, ktoré začali PD do roka od začatia dialýzy. Pri porovnaní pacientov, ktorí začali PD po HD, s pacientmi, ktorých prvou modalitou bola PD, bol upravený pomer hazardov prechodu na strediskovú HD 1,55 (95 % IS 1,52 až 1,59). Skupiny sa líšili záťažou pridružených ochorení aj predchádzajúcou nefrologickou starostlivosťou. Výsledky preto podporujú pozornejšie sledovanie tejto skupiny. Príčinný podiel úvodnej HD alebo kratšej prípravy z nich určiť nemožno. Pri kontrole má zmysel zistiť, prečo bola prvá modalita zvolená a aké otázky alebo praktické prekážky zostali pacientovi pri prechode na PD. [1, 12, 13]</p>
<p>V porovnaní s pacientmi mladšími ako 40 rokov bol upravený OR 0,55 (95 % IS 0,37 až 0,76) vo veku 40 až 65 rokov a 0,61 (95 % IS 0,38 až 0,81) nad 65 rokov. Vekové hranice autori odvodili z údajov. Starší účastníci navyše predstavovali vybranú skupinu schopnú samostatnej liečby. Výsledok neposkytuje vekovú hranicu pre intenzívnejší výcvik. Pre krehkých pacientov odkázaných na pomoc z tejto analýzy odhad nemáme. V praxi pomôže posúdiť schopnosť vykonať výmenu, dostupnosť pomoci a životné podmienky konkrétneho pacienta. [1, 2, 13]</p>
<h2>Čo ukázali randomizované štúdie</h2>
<p>V austrálskej a novozélandskej štúdii <em>Targeted Education Approach to Improve Peritoneal Dialysis</em> (TEACH-PD) sa randomizovalo 42 stredísk. Výcvik sestier aj pacientov vychádzal z jednotného programu zostaveného podľa odporúčaní Medzinárodnej spoločnosti pre peritoneálnu dialýzu (ISPD). Kontrolné strediská pokračovali v obvyklom výcviku. Prvá infekcia súvisiaca s PD sa zaznamenala u 296 zo 667 pacientov v skupine so štandardizovaným programom a u 297 zo 795 v kontrolnej skupine do dvoch rokov od začiatku výcviku. Pomer subdistribučných hazardov pri zohľadnení konkurenčných udalostí bol 1,230 (95 % IS 1,004 až 1,507). Primárny ukazovateľ spájal peritonitídu, infekciu výstupu katétra a infekciu tunela. [4]</p>
<p>Pri vopred určenom sekundárnom ukazovateli prešlo na HD na viac než 180 dní 224 zo 667 pacientov oproti 257 zo 795 v kontrolnej skupine (OR 1,05, 95 % IS 0,84 až 1,31). Program teda nemal preukázaný prínos pri prechode na HD. Porovnanie s francúzskou kohortou je nepriame. TEACH-PD skúmala zmenu celého programu, francúzsky register jednu pomôcku v rôznych programoch. Líšil sa aj časový rámec a spôsob merania prechodu. Nepriaznivý výsledok pri infekciách je dôvodom overovať, ako sa zmena výcviku premietne do výsledkov po zavedení na konkrétnom pracovisku. Z tejto štúdie sa nedá určiť účinok samotnej audiovizuálnej ukážky. [1, 4]</p>
<p>Nopsopon a spoluautori zahrnuli do systematického prehľadu 11 randomizovaných štúdií s 1 506 pacientmi. V metaanalýze použili údaje z ôsmich štúdií. Pri prechode na HD vychádzal súhrnný odhad zo šiestich štúdií. Pomer rizík bol 1,09 (95 % IS 0,67 až 1,77). Rôznorodosť zásahov a šírka intervalu ponechávajú otvorenú možnosť prínosu aj nepriaznivého výsledku. Rešerš sa skončila v roku 2021, takže TEACH-PD do syntézy nevstúpila. Ani jeden z týchto zdrojov neposkytuje spoľahlivý dôkaz, že skúmané zmeny výcviku pomáhajú udržať PD. Účinok audiovizuálnej pomôcky na skorý prechod na HD zostáva bez nezávislého potvrdenia. [4, 5]</p>
<p>Menšie randomizované skúšanie so 150 pacientmi porovnalo opakovaný výcvik s pozorovaním výmeny, ústne zopakovanie postupu a obvyklú starostlivosť. Čas do prvej peritonitídy sa medzi skupinami presvedčivo nelíšil. Pri pozorovaní výmeny bol oproti obvyklej starostlivosti nižší výskyt prvej neenterálnej peritonitídy. Ide o sekundárny výsledok pri opakovanom výcviku. Je vhodným podkladom pre ďalšie skúmanie praktickej kontroly techniky, kým ako dôkaz účinku audiovizuálnej pomôcky pri prvom výcviku nestačí. [9, 14]</p>
<h2>Infekcia ako možné vysvetlenie</h2>
<p>Jedna z hypotéz je, že zrozumiteľná ukážka pomôže predísť chybám pri výmene a tým časti peritonitíd. Francúzska práca neukazuje, či medzi audiovizuálnou pomôckou a menším počtom prechodov na HD leží práve tento mechanizmus. Staršia analýza z toho istého registra spojila zvukovú pomôcku s menším počtom ďalších epizód peritonitídy po prvej epizóde. Zahŕňala samostatných pacientov aj pacientov s pomocou rodiny a obdobie zberu sa prekrývalo. Výsledok má význam pre výskumnú hypotézu. Prekrývanie súborov a odlišný ukazovateľ vylučujú nezávislé potvrdenie súvislosti so skorým prechodom na HD. [1, 8]</p>
<p>Aj medzinárodné pozorovania závisia od toho, koho a ako štúdia sleduje. V jednej analýze štúdie dialyzačných výsledkov a klinickej praxe pri peritoneálnej dialýze (PDOPPS, <em>Peritoneal Dialysis Outcomes and Practice Patterns Study</em>) sa dlhší výcvik na úrovni strediska spájal s nižšou mierou peritonitídy. Súbor zahŕňal aj pacientov, ktorí už boli dlhšie liečení PD. Druhá analýza z tej istej výskumnej siete sledovala pacientov krátko po začatí liečby a nenašla presvedčivú súvislosť peritonitídy s miestom, spôsobom, načasovaním ani dĺžkou výcviku. Tieto zistenia neodôvodňujú jednotnú minimálnu dĺžku výcviku na prevenciu skorého prechodu na HD. [2, 6, 7]</p>
<p>Pri videovýcviku na diaľku môže sestra sledovať výkon v domácom prostredí a podľa potreby ho nechať zopakovať. Talianska práca opísala tento postup pri automatizovanej PD u 42 školených osôb, z ktorých 33 boli pomocníci. Bez súbežnej kontroly poskytuje najmä údaje o uskutočniteľnosti. Malá pilotná štúdia mobilnej simulácie sa zamerala na opakovaný výcvik. Po pridaní simulácie k obvyklej starostlivosti sa pri krátkodobom hodnotení zlepšili vedomosti a technické zručnosti. Výučba s videom pred praktickou hodinou je predmetom ďalšieho registrovaného skúšania. Jeho hlavným ukazovateľom je praktická zručnosť pri kontinuálnej ambulantnej PD. V registri je stav skúšania označený ako neznámy. Záznam neposkytuje výsledok o udržaní PD. [10, 11, 15]</p>
<h2>Kde môže byť francúzsky odhad skreslený</h2>
<p>Účasť pracovísk v ošetrovateľskom module bola dobrovoľná. Do kohorty sa dostali pacienti, ktorí už začali samostatnú PD. Výsledky preto opisujú vybranú skupinu, ktorá dospela k samostatnej liečbe. Ľudia liečení asistovanou PD alebo inou modalitou do analýzy nevstúpili. Výber do kohorty môže meniť súvislosť veku i funkčného stavu s výsledkom. Pri prenose do iného programu záleží aj na tom, ktoré úlohy preberá rodina či profesionálny pomocník. [1, 2, 13]</p>
<p>Autorom chýbali podrobnosti o zdravotnej gramotnosti, psychosociálnych podmienkach, predpise PD, zavádzaní katétra a organizácii jednotlivých pracovísk. Strediská sa môžu líšiť intenzitou podpory, dostupnosťou návštev aj prahom pre zmenu modality. Pre nízku vnútrotriednu koreláciu (1 %) autori upustili od viacúrovňového modelu. To nevylučuje skreslenie rozdielmi medzi strediskami. Ak sestra ponúkala pomôcku podľa potrieb pacienta, výber mohol odhad posunúť oboma smermi. Navyše sa skúmalo viac znakov výcviku a premenné do modelu vyberali podľa jednorozmerných výsledkov. Interval spoľahlivosti v tabuľke nevystihuje neistotu vyplývajúcu z týchto rozhodnutí. Výsledok o audiovizuálnej pomôcke preto treba overiť v prospektívnom porovnaní s vopred dohodnutou intervenciou a definíciou výsledku. [1, 3, 4]</p>
<p>Autori vytvorili viacnásobnou imputáciou päť súborov s doplnenými hodnotami. V metodike hovoria o predpoklade, že chýbanie nezávisí od nameraných ani nenameraných údajov. V časti o limitoch používajú širší predpoklad, podľa ktorého chýbanie môže závisieť od dostupných údajov. Ide o odlišné predpoklady. Ak po zohľadnení registrovaných údajov súviselo chýbanie s nepozorovanými ťažkosťami pri výcviku, imputácia ich nemusí vystihnúť. Binárny výsledok navyše nehovorí, kedy sa prechod udial a ako zohľadniť skorú transplantáciu alebo smrť, ktoré ďalšiemu pozorovaniu prechodu zabránia. Z odhadu preto nemožno odvodiť individuálnu pravdepodobnosť prechodu pre pacienta s inými vyhliadkami na transplantáciu. [1, 3]</p>
<h2>Ako overiť účinok pomôcky</h2>
<p>Prospektívne porovnanie by malo v oboch skupinách zachovať rovnaký priestor na praktický nácvik. Pred začatím treba určiť, čo presne má audiovizuálna pomôcka naučiť, kedy ju sestra použije a či ju bude mať pacient k dispozícii aj doma. Pri porovnaní celých stredísk treba už pri návrhu zohľadniť, že výsledky pacientov z jedného pracoviska môžu byť podobnejšie. Pri porovnaní jednotlivcov na tom istom pracovisku treba sledovať, či sa tá istá pomôcka nedostala aj ku kontrolnej skupine. Pri oboch prístupoch treba presne opísať spoločné časti výcviku a jeho úpravu v intervenčnej skupine. [1, 2, 4]</p>
<p>Bezprostredne po výcviku možno pozorovať samostatnú výmenu alebo riešenie modelovej situácie. Opakované posúdenie o niekoľko týždňov napovie, či sa zručnosť udržala. Peritonitídu a prechod na HD má zmysel vyhodnotiť oddelene. Lepšie zvládnutie výmeny môže byť hodnotným výsledkom aj pri rovnakom počte prechodov na HD, napríklad ak väčšinu prechodov v súbore určujú príčiny mimo dosahu výcviku. K hodnoteniu patrí aj skúsenosť pacienta a pomocníka. Rovnaký výsledok praktickej skúšky nevystihuje, koľko podpory pacient potreboval ani akú záťaž predstavuje liečba doma. [2, 3, 5, 11]</p>
<h2>Čo má zmysel pri výcviku zaznamenať</h2>
<p>Stanovisko ISPD z roku 2025 kladie dôraz na prípravu pacienta a pomocníka, overenie zručností priamym pozorovaním a podporu po výcviku. Odporúčanie ISPD o peritonitíde zdôrazňuje priame pozorovanie techniky a jej opätovné posúdenie. Pre slovenské pracovisko sa to dá premietnuť do existujúceho výcviku vedeného sestrou. Obrazový alebo zvukový materiál môže doplniť ukážku jedného konkrétneho postupu. Sestra potom sleduje, či ho pacient alebo pomocník dokáže predviesť samostatne a ako by sa zachoval pri probléme. Spôsob ukážky možno prispôsobiť zdravotnej gramotnosti, zraku, sluchu, jemnej motorike a používanému systému. O samostatnosti rozhoduje praktické zvládnutie liečby a dostupná podpora. [2, 13, 14]</p>
<p>Pred výcvikom je užitočné ujasniť si, kto bude liečbu doma reálne vykonávať. Človek s pokročilou chronickou chorobou obličiek, ktorý sa medzi modalitami ešte rozhoduje, potrebuje porozumieť možnostiam a ich dôsledkom pre svoj život. Pacient pripravujúci sa na samostatnú PD potrebuje nácvik vlastného postupu. Pri asistovanej liečbe sa hodnotí aj zručnosť osoby, ktorá bude s výmenou pomáhať, a plán pre prípad jej neprítomnosti. Francúzska analýza skúmala výcvik pacientov určených na samostatnú PD. Účinok výcviku pacienta a pomocníka zostal otvorený. [1, 2, 13]</p>
<p>Pri hodnotení programu je užitočné poznať aj okolnosti začiatku PD. Plánované začatie PD s časom na výcvik a prechod po neplánovanej HD môžu na jednom pracovisku viesť k rovnakému liečebnému predpisu, ale potreby týchto pacientov sa môžu podstatne líšiť. Záznam predchádzajúcej modality, výcviku a dostupnej pomoci umožní výsledky opísať podľa toho, ako pacient do programu vstúpil. Porovnanie dvoch pracovísk podľa jediného súhrnného podielu prechodov by tieto rozdiely zakrylo. [1, 3, 12, 13]</p>
<p>Pri rozbore jednotlivých prechodov možno odlíšiť situáciu, v ktorej pacient naďalej chce domácu liečbu, ale stratil pomoc, od situácie, v ktorej sa po skúsenosti s PD rozhodol pre HD. V prvom prípade sa dá preskúmať, či bola reálne dostupná asistencia a čo by si jej obnovenie vyžadovalo. V druhom je zmena modality súčasťou spoločného rozhodnutia. V oboch môže byť prechod klinicky primeraný. Ak sa všetky prechody hodnotia ako zlyhania výcviku, pracovisko stratí informáciu o tom, či má upraviť výcvik, služby alebo spôsob, akým s pacientom preberá výber modality. [2, 3, 13]</p>
<p>Podpora po výcviku môže nadviazať na problém pozorovaný pri nácviku. Ak pacient postup pozná, ale opakovane vynechá krok pri samostatnej výmene, sestra môže precvičiť práve tento krok a overiť celý postup pri nasledujúcej príležitosti. Ak sa po hospitalizácii zmenia jeho schopnosti alebo osoba, ktorá doma pomáha, treba zručnosť posúdiť znova. Podobne má po peritonitíde význam prejsť s pacientom okolnosti, v ktorých liečbu vykonáva, a pozorovať techniku. Vysvetlenie infekcie sa neopiera iba o to, ako pacient predviedol výmenu. [2, 14]</p>
<p>Po začatí domácej PD má zmysel na kontrole rozlíšiť, či je problém v technike, organizácii pomoci alebo v samotnej liečbe. Pri prechode na HD je vhodné zaznamenať bezprostredný dôvod aj okolnosti, ktoré k nemu prispeli. Pre vlastné hodnotenie programu je vhodné vopred určiť, ako sa eviduje dĺžka HD, transplantácia, úmrtie a návrat na PD. Ak pracovisko zavádza audiovizuálnu pomôcku, môže popri klinických udalostiach sledovať aj to, či bola reálne použitá, komu vyhovovala a ktoré kroky bolo potrebné precvičiť znova. Také údaje pomôžu upraviť výcvik, aj keď je prechodov na HD v jednom stredisku málo. [2, 3, 14]</p>
<p>Audiovizuálna pomôcka môže doplniť nácvik kroku, pri ktorom pacient potrebuje názornú ukážku. Francúzsky výsledok je podnetom skúmať jej prínos pre udržanie liečby. Rozhodnutie o samostatnej či asistovanej PD však naďalej vychádza z pozorovaných zručností, cieľov pacienta a podpory, ktorú má doma k dispozícii. [1, 2, 4, 13]</p>
<h2>Zdroje</h2>
<ol>
<li><small><em>Lucile Moisan, Clémence Béchade, Annabel Boyer, Thierry Lobbedez, Sonia Guillouët. Impact of Nurse-Led Educational Practices During Peritoneal Dialysis Training on Early Transfer to Haemodialysis: A Cohort Study From French Peritoneal Dialysis Registry. Journal of Renal Care. 2026, 52(4), e70096. <a href="https://doi.org/10.1111/jorc.70096" target="_blank" rel="noopener noreferrer">DOI 10.1111/jorc.70096</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/43142708/" target="_blank" rel="noopener noreferrer">PMID 43142708</a>, <a href="https://onlinelibrary.wiley.com/doi/10.1111/jorc.70096" target="_blank" rel="noopener noreferrer">Vydavateľ</a>, <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13840320/" target="_blank" rel="noopener noreferrer">Plný text v PubMed Central</a>, <a href="https://pmc-oa-opendata.s3.amazonaws.com/PMC13840320.1/JORC-52-0-s001.docx" target="_blank" rel="noopener noreferrer">Dodatok</a>.</em></small></li>
<li><small><em>Josephine SF Chow, Gillian Brunier, Ana E Figueiredo, Helen Hurst, Diana Perez Moran, Joanna Lee Neumann, Rajnish Mehrotra, Lily Mushahar, Trudi Fuge, Carla Maria Avesani, Ngar Yee Chow, David W Johnson. Teaching peritoneal dialysis: A position paper for the International Society for Peritoneal Dialysis. Perit Dial Int. 2025, 45(6), 327-343. <a href="https://doi.org/10.1177/08968608251375512" target="_blank" rel="noopener noreferrer">DOI 10.1177/08968608251375512</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/40966019/" target="_blank" rel="noopener noreferrer">PMID 40966019</a>, <a href="https://journals.sagepub.com/doi/10.1177/08968608251375512" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</em></small></li>
<li><small><em>Rob R Quinn, David W Johnson, Rajnish Mehrotra, Simon J Davies, Angela Yee-Moon Wang, Annie-Claire Nadeau-Fredette, Jeffrey Perl, Ali K Abu-Alfa, Olof Heimbürger, Annabel Boyer, Arpana Iyengar, Danielle Eleri Fox, Thyago Proença de Moraes, Mignon McCulloch, Patricia Gooden, Nancy Verdin, Mark Lambie. 2026 ISPD Position Statement on tracking and reporting loss from PD therapy. Perit Dial Int. 2026, 46(6), 608-618. <a href="https://doi.org/10.1177/08968608261461639" target="_blank" rel="noopener noreferrer">DOI 10.1177/08968608261461639</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/42307417/" target="_blank" rel="noopener noreferrer">PMID 42307417</a>, <a href="https://journals.sagepub.com/doi/10.1177/08968608261461639" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</em></small></li>
<li><small><em>Josephine SF. Chow, Neil Boudville, Suetonia Green, Yeoungjee Cho, Gabor Mihala, Jessica Kasza, Ruth Campbell, Hayley Candler, Carmel M. Hawley, Laura E. Hickey, Charani Kiriwandeniya, Misa Matsuyama, Ramya Movva, Elaine M. Pascoe, Donna M. Reidlinger, Andrea Valks, Pushparaj Velayudham, Liza Vergara, Carolyn Armstrong, Bernadette Buisman, Keri-Lu Equinox, Ana E. Figueiredo, Trudi Fuge, Rachel Haselden, Ashik Hayat, Kirsten Howard, Martin Howell, Allison Jaure, Matthew D. Jose, Anna Lee, Susana San Miguel, Jo-Anne Moodie, Thu T. Nguyen, Walaa WM. Saweirs, Genevieve Z. Steiner-Lim, Melinda Tomlins, Megan Upjohn, David Voss, Rachael C. Walker, David W. Johnson, The Collaborative Authors. Standardised training for reducing peritoneal dialysis-related infection: a cluster randomised controlled study. eClinicalMedicine. 2026, 98, 104089. <a href="https://doi.org/10.1016/j.eclinm.2026.104089" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.eclinm.2026.104089</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/42542615/" target="_blank" rel="noopener noreferrer">PMID 42542615</a>, <a href="https://linkinghub.elsevier.com/retrieve/pii/S2589537026003421" target="_blank" rel="noopener noreferrer">Vydavateľ</a>, <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13427580/" target="_blank" rel="noopener noreferrer">Plný text v PubMed Central</a>.</em></small></li>
<li><small><em>Tanawin Nopsopon, Piyawat Kantagowit, Chitsanucha Chumsri, Piyaporn Towannang, Apinya Wechpradit, Nipa Aiyasanon, Ruchdaporn Phaichan, Talerngsak Kanjanabuch, Krit Pongpirul. Nurse-based educational interventions in patients with peritoneal dialysis: A systematic review and meta-analysis. International Journal of Nursing Studies Advances. 2022, 4, 100102. <a href="https://doi.org/10.1016/j.ijnsa.2022.100102" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ijnsa.2022.100102</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/38745642/" target="_blank" rel="noopener noreferrer">PMID 38745642</a>, <a href="https://linkinghub.elsevier.com/retrieve/pii/S2666142X22000418" target="_blank" rel="noopener noreferrer">Vydavateľ</a>, <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11080474/" target="_blank" rel="noopener noreferrer">Plný text v PubMed Central</a>.</em></small></li>
<li><small><em>Jeffrey Perl, Douglas S. Fuller, Brian A. Bieber, Neil Boudville, Talerngsak Kanjanabuch, Yasuhiko Ito, Sharon J. Nessim, Beth M. Piraino, Ronald L. Pisoni, Bruce M. Robinson, Douglas E. Schaubel, Martin J. Schreiber, Isaac Teitelbaum, Graham Woodrow, Junhui Zhao, David W. Johnson. Peritoneal Dialysis-Related Infection Rates and Outcomes: Results From the Peritoneal Dialysis Outcomes and Practice Patterns Study (PDOPPS). American Journal of Kidney Diseases. 2020, 76(1), 42-53. <a href="https://doi.org/10.1053/j.ajkd.2019.09.016" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2019.09.016</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/31932094/" target="_blank" rel="noopener noreferrer">PMID 31932094</a>, <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638619311059" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</em></small></li>
<li><small><em>Melissa S Cheetham, Junhui Zhao, Keith McCullough, Douglas S Fuller, Yeoungjee Cho, Rathika Krishnasamy, Neil Boudville, Ana E Figueiredo, Yasuhiko Ito, Talerngsak Kanjanabuch, Jeffrey Perl, Beth M Piraino, Ronald L Pisoni, Cheuk C Szeto, Isaac Teitelbaum, Graham Woodrow, David W Johnson. International peritoneal dialysis training practices and the risk of peritonitis. Nephrology Dialysis Transplantation. 2022, 37(5), 937-949. <a href="https://doi.org/10.1093/ndt/gfab298" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfab298</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/34634100/" target="_blank" rel="noopener noreferrer">PMID 34634100</a>, <a href="https://academic.oup.com/ndt/article/37/5/937/6388401" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</em></small></li>
<li><small><em>Hélène Bonnal, Clémence Bechade, Annabel Boyer, Thierry Lobbedez, Sonia Guillouët, Christian Verger, Maxence Ficheux, Antoine Lanot. Effects of educational practices on the peritonitis risk in peritoneal dialysis: a retrospective cohort study with data from the French peritoneal Dialysis registry (RDPLF). BMC Nephrol. 2020, 21(1), 205. <a href="https://doi.org/10.1186/s12882-020-01867-w" target="_blank" rel="noopener noreferrer">DOI 10.1186/s12882-020-01867-w</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/32471380/" target="_blank" rel="noopener noreferrer">PMID 32471380</a>, <a href="https://bmcnephrol.biomedcentral.com/articles/10.1186/s12882-020-01867-w" target="_blank" rel="noopener noreferrer">Vydavateľ</a>, <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC7260816/" target="_blank" rel="noopener noreferrer">Plný text v PubMed Central</a>.</em></small></li>
<li><small><em>Ying Xu, Yuhui Zhang, Bin Yang, Suping Luo, Zhikai Yang, David W Johnson, Jie Dong. Prevention of peritoneal dialysis-related peritonitis by regular patient retraining via technique inspection or oral education: a randomized controlled trial. Nephrology Dialysis Transplantation. 2020, 35(4), 676-686. <a href="https://doi.org/10.1093/ndt/gfz238" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfz238</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/31821491/" target="_blank" rel="noopener noreferrer">PMID 31821491</a>, <a href="https://academic.oup.com/ndt/article/35/4/676/5671776" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</em></small></li>
<li><small><em>Loris Neri, Giusto Viglino. Results of a new model of videotraining for patients and caregivers for peritoneal dialysis: food for (AI) thought? Journal of Nephrology. 2026, 39(1), 125-132. <a href="https://doi.org/10.1093/joneph/aajaf027" target="_blank" rel="noopener noreferrer">DOI 10.1093/joneph/aajaf027</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/41955295/" target="_blank" rel="noopener noreferrer">PMID 41955295</a>, <a href="https://academic.oup.com/joneph/article/39/1/125/8626360" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</em></small></li>
<li><small><em>Jun-Ming Su, Chia-Ching Liao, I-Kuan Wang, Chih-Jung Wu, Ya-Fang Ho. Development and preliminary evaluation of a mobile-based situational simulation retraining system for patients undergoing peritoneal dialysis: A pilot study. DIGITAL HEALTH. 2026, 12, 20552076261481014. <a href="https://doi.org/10.1177/20552076261481014" target="_blank" rel="noopener noreferrer">DOI 10.1177/20552076261481014</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/42625994/" target="_blank" rel="noopener noreferrer">PMID 42625994</a>, <a href="https://journals.sagepub.com/doi/10.1177/20552076261481014" target="_blank" rel="noopener noreferrer">Vydavateľ</a>, <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13490787/" target="_blank" rel="noopener noreferrer">Plný text v PubMed Central</a>.</em></small></li>
<li><small><em>Lawrence Slapcoff, Kaitlyn Repeck, Brian Bieber, Purna Mukhopadhyay, Eric Young, Ronald L. Pisoni, Mihran Naljayan, Dinesh Chatoth, Nupur Gupta, Thao Pascual, Lauren Stern, Jenny Shen, Jeffrey Perl. Initial versus Early Hemodialysis-to-Peritoneal Dialysis Initiation: Temporal Trends and Clinical Outcomes in the United States. Clinical Journal of the American Society of Nephrology. Publikované online 9. decembra 2026. <a href="https://doi.org/10.2215/cjn.0000001270" target="_blank" rel="noopener noreferrer">DOI 10.2215/cjn.0000001270</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/43159134/" target="_blank" rel="noopener noreferrer">PMID 43159134</a>, <a href="https://www.ovid.com/jnls/cjasn/abstract/10.2215/cjn.0000001270~initial-versus-early-hemodialysis-to-peritoneal-dialysis" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</em></small></li>
<li><small><em>Jeffrey Perl, Edwina A. Brown, Christopher T. Chan, Cécile Couchoud, Simon J. Davies, Rümeyza Kazancioğlu, Scott Klarenbach, Adrian Liew, Daniel E. Weiner, Michael Cheung, Michel Jadoul, Wolfgang C. Winkelmayer, Martin E. Wilkie, for Conference Participants. Home dialysis: conclusions from a Kidney Disease: Improving Global Outcomes (KDIGO) Controversies Conference. Kidney International. 2023, 103(5), 842-858. <a href="https://doi.org/10.1016/j.kint.2023.01.006" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.01.006</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/36731611/" target="_blank" rel="noopener noreferrer">PMID 36731611</a>, <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253823000510" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</em></small></li>
<li><small><em>Philip Kam-Tao Li, Kai Ming Chow, Yeoungjee Cho, Stanley Fan, Ana E Figueiredo, Tess Harris, Talerngsak Kanjanabuch, Yong-Lim Kim, Magdalena Madero, Jolanta Malyszko, Rajnish Mehrotra, Ikechi G Okpechi, Jeff Perl, Beth Piraino, Naomi Runnegar, Isaac Teitelbaum, Jennifer Ka-Wah Wong, Xueqing Yu, David W Johnson. ISPD peritonitis guideline recommendations: 2022 update on prevention and treatment. Perit Dial Int. 2022, 42(2), 110-153. <a href="https://doi.org/10.1177/08968608221080586" target="_blank" rel="noopener noreferrer">DOI 10.1177/08968608221080586</a>, <a href="https://pubmed.ncbi.nlm.nih.gov/35264029/" target="_blank" rel="noopener noreferrer">PMID 35264029</a>, <a href="https://journals.sagepub.com/doi/10.1177/08968608221080586" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</em></small></li>
<li><small><em>ClinicalTrials.gov. Flipped Classroom Approach in Continuous Ambulatory Peritoneal Dialysis Training. <a href="https://clinicaltrials.gov/study/NCT06221228" target="_blank" rel="noopener noreferrer">Registračný záznam NCT06221228</a>.</em></small></li>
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
    'log_prefix' => 'add_vycvik-peritonealna-dialyza-audiovizualne-pomocky_article',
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
