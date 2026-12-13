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
    'title'        => 'Hemoperfúzia HA130 pri svrbení na hemodialýze',
    'slug'         => 'hemoperfuzia-ha130-pruritus-hemodialyza',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'V pilotnej štúdii klesol po šiestich mesiacoch týždennej hemoperfúzie HA130 medián skóre svrbenia z 21,5 na 9,0 bodu. Abstrakt opisuje jednu skupinu, preto z neho nemožno určiť, akú časť zmeny možno pripísať kolóne.',
    'content'      => <<<'HTML'
<p>V pilotnej štúdii Giuseppeho Coppolina a spoluautorov klesol po šiestich mesiacoch týždennej hemoperfúzie s kolónou HA130 medián skóre svrbenia z 21,5 na 9,0 bodu. Autori zaradili 12 klinicky stabilných pacientov na udržiavacej hemodialýze. Štúdia súbežne sledovala záťaž svrbenia a koncentrácie zápalových mediátorov. Na odhad účinku samotnej hemoperfúzie by však bolo potrebné súbežné porovnanie s pacientmi, ktorí pokračujú v rovnakej dialýze bez kolóny. [1]</p>
<figure>
<img src="img/hemoperfuzia-ha130-pruritus-hemodialyza.png" alt="Pórovitá guľa obklopená časticami ako abstraktné znázornenie adsorpcie na živici pri hemoperfúzii." width="1600" height="1000">
<figcaption>Pórovitá guľa a rozptýlené častice ilustrujú adsorpciu na živici pri hemoperfúzii.</figcaption>
</figure>

<h2>Kedy má úprava dialýzy zmysel</h2>
<p>Otázka pre dialyzačné stredisko znie, či u dospelého pacienta s pretrvávajúcim svrbením pri chronickej chorobe obličiek prinesie pridanie HA130 k existujúcej hemodialýze citeľnú úľavu. Záleží na porovnaní s tým, čo by sa stalo pri zachovaní rovnakej dialýzy a rovnakej starostlivosti o symptóm. Výsledok je užitočný, ak pacient lepšie spí, menej ho ruší nutkanie poškriabať sa alebo ho svrbenie menej obmedzuje cez deň. Pre rozhodovanie má význam aj to, ako dlho úľava trvá a akú záťaž si vyžiada. Konferenčný konsenzus Kidney Disease: Improving Global Outcomes (KDIGO) kladie pri hodnotení symptómov dôraz práve na priority konkrétneho pacienta. [1, 6, 9]</p>
<p>Svrbenie sa môže meniť aj počas zavedeného dialyzačného režimu. V prospektívnej kohorte 747 pacientov na hemodialýze zo šiestich európskych krajín sa hodnotilo každé tri mesiace počas 18 mesiacov. V priebehu sledovania sa záťaž u jednotlivých pacientov menila. Novovzniknuté svrbenie sa spájalo s horším spánkom a výraznejšou únavou oproti pacientom bez svrbenia. Kohorta približuje prirodzený priebeh symptómu a jeho dôsledky. Keďže bola pozorovacia a používala iný nástroj, nedá sa z nej odvodiť, o koľko by kleslo skóre u pacientov z pilotnej štúdie bez hemoperfúzie. [1, 4]</p>
<h2>Čo merala pilotná štúdia</h2>
<p>Coppolino a spoluautori opísali prospektívne sledovanie klinicky stabilných pacientov so zlyhaním obličiek a so svrbením. K štandardnej hemodialýze pridali raz týždenne hemoperfúziu cez živicovú kolónu HA130. Svrbenie hodnotili na začiatku a na konci šesťmesačného sledovania. Koncentrácie zápalových mediátorov merali opakovane. Verejný abstrakt opisuje jednu skupinu a neuvádza porovnávacie rameno. Neuvádza ani podrobný dialyzačný predpis či pravidlá pre zmenu inej liečby, ktoré by umožnili posúdiť, ktoré ďalšie okolnosti sa mohli spolu s intervenciou zmeniť. [1]</p>
<p>Použitá škála <em>Uraemic Pruritus in Dialysis Patients</em> (UP-Dial) má 14 položiek v troch oblastiach. Zachytáva prejavy a príznaky, psychosociálnu záťaž a spánok. Celkové skóre preto zahŕňa viac než intenzitu svrbenia. Prierezová práca u 258 pacientov navrhla pásma do 12 bodov pre mierne, 13 až 21 pre stredne závažné a od 22 bodov pre závažné svrbenie. Tieto hranice pomáhajú zaradiť výsledok jednotlivca. Neurčujú najmenšiu zmenu, ktorú jednotlivec považuje za zmysluplnú, a nedovoľujú z mediánu zistiť, koľko pacientov prešlo do miernejšieho pásma. [2, 3]</p>
<p>Rozdiel medzi publikovanými mediánmi je 12,5 bodu. Ide o odčítanie dvoch skupinových súhrnov. Keby sa skóre každého účastníka vyhodnotilo po dvojiciach, medián individuálnych rozdielov by mohol byť iný. Abstrakt uvádza p = 0,007 pre zmenu celkového skóre a p = 0,02 pre oblasť prejavov a príznakov. Neuvádza interval spoľahlivosti pre veľkosť zmeny ani počet pacientov, ktorí dosiahli vopred určenú hranicu zlepšenia. Z 12 zaradených pacientov sa navyše nedá podľa abstraktu bezpečne určiť, koľkí poskytli kompletné hodnotenia na začiatku aj na konci sledovania. [1, 2]</p>
<p>Výsledok prirodzene vyvoláva otázku, či pokles pretrvával počas celého sledovania. Skóre v dvoch časových bodoch však neukazuje, kedy sa úľava dostavila, či kolísala medzi výkonmi ani čo sa stalo po skončení intervencie. Ak sa pacient zaradí do štúdie v období výrazných ťažkostí, časť rozdielu pri ďalšom meraní môže vzniknúť návratom od nezvyčajne vysokého východiskového skóre k jeho obvyklej hodnote. K zmene môže prispieť aj očakávanie úľavy, pozornosť tímu alebo súbežná liečba. Bez rovnako sledovanej porovnávacej skupiny nemožno tieto vplyvy kvantifikovať. [1, 4]</p>
<h2>Zápalové mediátory a hranice mechanistického vysvetlenia</h2>
<p>Pri hemodialýze prechádzajú rozpustené látky cez membránu prevažne difúziou. Hemodiafiltrácia využíva aj konvekčný prenos s prúdom vody. Pri hemoperfúzii sa látky viažu na povrch sorbentu. Odlišný mechanizmus umožňuje meniť spektrum odstraňovaných látok. To je dôvod na meranie koncentrácií v mechanistických štúdiách. O úľave konkrétneho pacienta však rozhoduje výsledok, ktorý zachytí samotné svrbenie a jeho dôsledky. Pri hodnotení adsorpčnej kolóny treba sledovať obidve roviny. [5, 6, 12]</p>
<p>V pilotnej štúdii autori uviedli klesajúci trend koncentrácií interleukínu 6 (IL-6), interleukínu 8 (IL-8), interleukínu 1 alfa a epidermálneho rastového faktora. Zlepšenie skóre súviselo s poklesom IL-6 a epidermálneho rastového faktora. Uvádzané korelačné koeficienty boli 0,57 a 0,59, príslušné hodnoty p boli 0,05 a 0,04. Pri ďalších sledovaných mediátoroch abstrakt uvádza aj výsledky bez štatisticky významnej zmeny. Ide o súbor exploračných pozorovaní. Abstrakt neuvádza, ako autori zohľadnili počet testovaných ukazovateľov alebo aké presné boli odhady korelácií. [1]</p>
<p>Pokles koncentrácie v krvi počas mesiacov môže odrážať zmenu tvorby, distribúcie alebo eliminácie látky. Na doloženie priameho zachytávania kolónou by bolo potrebné meranie, ktoré vyčísli odstraňovanie pri konkrétnom výkone. Na doloženie sprostredkovania klinického účinku by zasa bolo treba ukázať, že zmena mediátora súvisí so zmenou symptómu spôsobom, ktorý obstojí po zohľadnení iných príčin. Súbežný pokles koncentrácie a skóre sám osebe tieto podmienky nespĺňa. Hypotéza o zápalovej zložke svrbenia tak zostáva predmetom skúmania a výsledok nedáva základ na výber pacientov podľa koncentrácie IL-6. [1, 6, 12]</p>
<p>Príklad toho, čo dokáže priame meranie na kolóne, priniesli Eleonora Riccio a spoluautori pri hemodiafiltrácii s endogénnou reinfúziou. U 12 chronicky hemodialyzovaných pacientov s prejavmi zápalu merali interleukín 6 v ultrafiltráte pred živicovou kolónou a za ňou. Za kolónou namerali nižšiu koncentráciu, kým koncentrácia v plazme sa po výkone nezmenila. Použili iný systém aj iné miesto odberu ako pilotná štúdia HA130. Zistenie preto pomáha vysvetliť, prečo je pri hodnotení mechanizmu potrebné rozlíšiť meranie počas výkonu od dlhodobej zmeny v krvi. O účinku HA130 na svrbenie táto práca nerozhoduje. [1, 15]</p>
<h2>Čo ukázalo porovnanie s dialýzou bez kolóny</h2>
<p>Delong Zhao a spoluautori publikovali multicentrické faktoriálne skúšanie z 37 čínskych stredísk. V štyroch ramenách publikácia uvádza 438 pacientov. Schéma priebehu skúšania uvádza 440 pacientov pri randomizácii a dvoch, ktorí po zaradení odstúpili. Podľa abstraktu mali účastníci pretrvávajúce svrbenie, no v tabuľke vstupných kritérií chýba požadovaná intenzita svrbenia. Nízkopriepustnú hemodialýzu dostávalo 108 pacientov a vysokopriepustnú 111. Pri kombinácii s HA130 boli počty 109 pri nízkopriepustnej a 110 pri vysokopriepustnej hemodialýze. Pacienti a miestni ošetrujúci lekári poznali pridelenú liečbu. Podľa publikácie boli hodnotitelia výsledkov zaslepení. Primárny ukazovateľ sa týkal poklesu koncentrácií beta-2-mikroglobulínu a parathormónu. Svrbenie hodnotené modifikovanou Duoovou stupnicou bolo sekundárnym ukazovateľom. [5]</p>
<p>Po 12 mesiacoch autori uviedli pokles skóre oproti východisku o 63 % pri nízkopriepustnej hemodialýze s HA130 (95 % interval spoľahlivosti 55 až 71 %) a o 51 % pri vysokopriepustnej hemodialýze s HA130 (95 % interval spoľahlivosti 40 až 62 %). V ramenách bez kolóny sa skóre zvýšilo. Rozdiel medzi vysokopriepustnou hemodialýzou s HA130 a rovnakou modalitou bez kolóny bol štatisticky významný (p &lt; 0,001). Hodnoty 63 % a 51 % vyjadrujú zmenu skóre od východiska v jednotlivých ramenách. Z nich samotných sa nedá určiť rozdiel medzi ramenami ani podiel pacientov s klinicky významnou úľavou. Výsledok sa tiež nedá prepočítať na body UP-Dial z pilotnej štúdie. [1, 2, 5]</p>
<p>Doplnková tabuľka ukazuje rozdiel vo východiskovej záťaži svrbenia. Pri vysokopriepustnej hemodialýze bez HA130 bol medián Duoovho skóre 8 bodov a pri tej istej modalite s HA130 14 bodov. Po 12 mesiacoch boli mediány 12 a 6 bodov. Tento absolútny opis pomáha pri čítaní relatívnych zmien. Skupina s východiskovým mediánom 14 mala väčší priestor na pokles než skupina s mediánom 8. Zo štyroch skupinových mediánov nemožno spätne zrekonštruovať párové zmeny ani individuálnu odpoveď. Podobne nemožno z poklesu parathormónu odvodiť, koľko pacientov pocítilo úľavu. Záťaž svrbenia treba hodnotiť priamo. [5, 6]</p>
<p>Pri čítaní skúšania treba brať do úvahy straty zo sledovania a spôsob, akým sa v publikácii uvádzajú. Súčet počtov pacientov s dokončeným sledovaním v jednotlivých ramenách sa nezhoduje s celkovým počtom v texte. V registri je uvedených 440 zaradených a sekundárny výsledok je formulovaný všeobecne ako kvalita života. Publikácia pomenúva modifikované Duoovo skóre svrbenia. V registri sa takto špecifikovaný ukazovateľ nedá potvrdiť. Odlišnosť v špecifikácii a nezrovnalosť v počtoch znižujú dôveru v presnosť odhadu. Očakávanie účinku mohlo ovplyvniť výpoveď pacienta aj pri zaslepenom hodnotiteľovi. [5]</p>
<p>Zhao a spoluautori zaznamenávali nežiaduce udalosti a medzi ramenami nezistili rozdiel v ich výskyte. Medzi najčastejšie udalosti patrili hypotenzia a poruchy koagulácie. Tým sa dá opísať pozorovanie v sledovanom súbore. Presnosť, s akou možno vylúčiť zriedkavé komplikácie, zostáva obmedzená. V novom pilote verejný abstrakt uvádza bezpečnosť medzi cieľmi, ale neuvádza počty nežiaducich udalostí, ukončenia liečby pre nežiaduce udalosti ani ich menovatele. Samostatný záver o bezpečnosti šesťmesačnej týždennej hemoperfúzie teda z pilotnej práce vyvodiť nemožno. [1, 5]</p>
<p>Na prenos výsledku vplýva aj výber účastníkov. Zhao a spoluautori požadovali vstupnú koncentráciu parathormónu najmenej 300 pg/ml a pacientov s hodnotou vyššou ako 800 pg/ml vylúčili. Medzi ďalšie dôvody na vylúčenie patrili závažná hypotenzia, aktívne krvácanie a nízky počet trombocytov. Tieto hranice vymedzujú skúmaných pacientov. Samy osebe nepodporujú predpis hemoperfúzie podľa parathormónu a nedávajú oporu pre odhad bezpečnosti u pacientov, ktorí boli zo skúšania vyradení už pri výbere. [5]</p>
<h2>Ako zapadajú ostatné eliminačné metódy</h2>
<p>Systematický prehľad účinku očisťovania krvi na svrbenie vyhľadával štúdie do februára 2024. Najväčšie zahrnuté skúšanie s hemoadsorpciou publikovali Zhao a spoluautori. Súhrn prehľadu preto čiastočne stojí na tom istom porovnaní. Ďalšie práce sa líšili výberom pacientov, základnou modalitou, sorbentom, časovaním výkonu a nástrojom na hodnotenie svrbenia. Autori prehľadu hodnotili hemoadsorpciu ako sľubnú, no upozornili, že potvrdenie dlhodobého prínosu si vyžaduje kvalitnejšie skúšania. [5, 6]</p>
<p>Wen-Hong Li a spoluautori v staršej práci porovnávali pravidelnú hemodialýzu s dvoma režimami hemoperfúzie, s HA130 a s HA330. Hemoperfúziu pridávali raz za dva týždne a hodnotili svrbenie po štyroch a ôsmich týždňoch. V oboch ramenách s kolónou skóre kleslo. Autori však pacientov, ktorí odstúpili, nahrádzali tak, aby v každom ramene štúdiu dokončilo 30 pacientov. Takýto postup môže narušiť porovnateľnosť skupín vytvorených pridelením liečby, najmä ak s odstúpením súvisela tolerancia alebo odpoveď. Práca podporuje možnosť symptomatického účinku pri inom režime. Presný účinok týždennej HA130 sa z nej odvodiť nedá. [5, 6, 14]</p>
<p>Metaanalýza hemodiafiltrácie oproti hemodialýze zahrnula spolu pre všetky hodnotené ukazovatele 24 randomizovaných skúšaní s 2 382 pacientmi. V súhrnnej analýze svrbenia sa prínos hemodiafiltrácie nepreukázal. Štúdie sa líšili dialyzačným predpisom, kvalitou zaslepenia a spôsobom merania symptómov. V prierezovej štúdii z 15 švajčiarskych stredísk bolo 73 % zo 413 účastníkov liečených hemodiafiltráciou. Svrbenie spojené s chronickou chorobou obličiek malo približne 25 % účastníkov a analýza nezistila súvislosť intenzity s dialyzačnou modalitou. Prierezové pozorovanie podporuje záver, že symptóm pretrváva aj pri širokom používaní hemodiafiltrácie. O účinku prechodu jednotlivca z jednej modality na druhú rozhoduje lepšie randomizované porovnanie. [7, 8]</p>
<p>Štúdie hemodiafiltrácie skúmajú zmenu dialyzačnej modality. Skúšania prídavnej hemoperfúzie hodnotia pridanie adsorpčnej kolóny. Navyše sa do štúdií zaraďovali pacienti s rôznou východiskovou záťažou. Čínske skúšanie priamo porovnalo rameno s HA130 a bez nej pri vysokopriepustnej hemodialýze. Nevyriešilo otázku prídavného účinku pri zavedenej hemodiafiltrácii. Aj panel expertov pre kombinovanú hemoadsorpciu a hemodialýzu upozornil, že rozdiely medzi používanými postupmi sťažujú zovšeobecnenie výsledkov. [5, 7, 8, 12]</p>
<h2>Čo je uplatniteľné v dialyzačnom stredisku</h2>
<p>Konferenčný dokument KDIGO a nadväzujúci workshop o úlohe sestier podporujú aktívne zisťovanie symptómov a opakované hodnotenie toho, čo pacienta zaťažuje. Pri svrbení to znamená zistiť, odkedy trvá, kedy sa zhoršuje, ako zasahuje do spánku a čo sa už skúšalo. Následné hodnotenie má používať rovnakú stupnicu a porovnateľné obdobie, na ktoré sa otázky vzťahujú. Jedna otázka o najhoršej intenzite sa dá opakovať s malou záťažou. Viacrozmerná škála môže byť užitočná, ak je pre konkrétneho pacienta dôležité zachytiť aj zmenu spánku alebo fungovania. [2, 4, 9, 10]</p>
<p>Pri rozhovore má význam rozlíšiť, či pacient vníma úľavu len po dialýze alebo aj medzi výkonmi. Na meranie medzi výkonmi sa dá vopred dohodnúť deň a čas, aby sa výsledok porovnával za podobných okolností. Hodnotenie tesne po výkone a hodnotenie cez dlhší medzidialyzačný interval môžu zachytiť rozdielne časti priebehu ťažkostí. Ide o praktický návrh na dokumentáciu, ktorý vychádza z pozorovaného kolísania symptómu a z odporúčania opakovane sledovať pacientom hodnotené výsledky. Pilot s dvoma meraniami nedáva podklad na určenie optimálneho času hodnotenia. [1, 4, 9, 10]</p>
<p>Pri pretrvávajúcom svrbení je súčasťou posúdenia hľadanie iných príčin a kontrola dialyzačného predpisu. Z praktického hľadiska sa oplatí zachytiť súbežné zmeny starostlivosti už pri prvom meraní. Zmena kožnej liečby alebo úprava dialýzy medzi návštevami komplikuje pripísanie zlepšenia jedinému zásahu. U človeka, ktorého budí svrbenie, môže byť výsledkom dohodnutým vopred menšie rušenie spánku. Ak ho najviac obmedzuje nutkanie poškriabať sa počas dňa, treba sledovať najmä tento problém. Ide o uplatnenie princípu hodnotiť záťaž podľa pacientových priorít. [1, 4, 9, 10]</p>
<p>Príklad toho, ako vopred definovať klinickú odpoveď, poskytuje skúšanie KALM-1. U dospelých na hemodialýze so stredne závažným až závažným svrbením porovnávalo difelikefalín s placebom a ako primárny výsledok sledovalo podiel pacientov s poklesom týždenného priemeru najhoršej intenzity aspoň o tri body na 11-bodovej stupnici po 12 týždňoch. Difelikefalín je podľa slovenského znenia súhrnu charakteristických vlastností lieku schválený na liečbu stredne závažného až závažného pruritu spojeného s chronickou chorobou obličiek u dospelých na hemodialýze. Pre hemoperfúziu je tu podstatná metodika skúšania. Rozdielne merania a komparátory neumožňujú porovnať veľkosť účinku oboch postupov. [1, 5, 11, 13]</p>
<p>Pri tomto skúšaní dosiahlo prah zlepšenia 82 zo 158 pacientov s dostupným hodnotením po difelikefalíne a 51 zo 165 po placebe. Po doplnení chýbajúcich hodnôt štatistickým postupom sa medzi 378 randomizovanými pacientmi odhadla odpoveď na 49,1 % oproti 27,9 %. Rozdiel odhadov predstavuje 21,2 percentuálneho bodu. Aj v placebovom ramene teda časť pacientov dosiahla vopred stanovenú hranicu zlepšenia. Je to príklad, prečo samotný pokles skóre v jednej liečenej skupine nestačí na určenie, koľko úľavy možno očakávať od pridanej intervencie. Veľkosť placebovej odpovede z tejto štúdie sa na skúšanie hemoperfúzie preniesť nedá. [1, 11]</p>
<p>Pilot sa týka klinicky stabilných pacientov na udržiavacej hemodialýze. Jeho výsledok neposkytuje odhad účinku pre peritoneálnu dialýzu, pokročilú chronickú chorobu obličiek pred začatím dialýzy ani obdobie po transplantácii. Podobne zostáva neistá prenositeľnosť na krehkých pacientov s opakovanou intradialyzačnou hypotenziou alebo na pacientov s komplikovaným cievnym prístupom. Pri posudzovaní prídavnej mimotelovej intervencie treba v takých situáciách zohľadniť toleranciu výkonu, antikoaguláciu a cievny prístup. Dostupná literatúra umožňuje pomenovať, čo by bolo potrebné sledovať, ale neposkytuje spoľahlivý odhad pomeru prínosu a rizika pre tieto skupiny. [1, 5, 6, 9]</p>
<p>Pre slovenské dialyzačné stredisko je v súčasnosti priamo využiteľné systematické hodnotenie symptómu a dokumentovanie reakcie na starostlivosť. Výsledok pilotnej práce nedáva podklad na plošné pridávanie HA130 pre svrbenie ani na prechod z hemodiafiltrácie na hemodialýzu s kolónou. Pri uvažovaní o ďalšom overovaní má význam vopred určiť výsledok, ktorý bude pre pacienta predstavovať úľavu, a vedľa neho sledovať hypotenzné a koagulačné udalosti, prerušenia výkonu a ukončenia intervencie. Klinický výsledok a bezpečnostné udalosti majú byť hodnotené v rovnako sledovaných ramenách. [5, 6, 7, 9, 10, 12]</p>
<h2>Aké porovnanie by zmenilo rozhodovanie</h2>
<p>Najviac by pomohlo randomizované skúšanie pridania HA130 k súčasnému dialyzačnému predpisu. Kontrolné rameno by malo pokračovať v rovnakej modalite s rovnakým sledovaním symptómov a s rovnakými pravidlami pre súbežnú liečbu. Pri širokom používaní vysokopriepustnej hemodialýzy a hemodiafiltrácie záleží na tom, aby sa výsledok dal vyhodnotiť aj podľa východiskovej modality. Opakované merania pred zaradením by pomohli opísať kolísanie záťaže. Spolu s priemerným rozdielom by bolo užitočné uvádzať podiel pacientov s klinicky zmysluplnou úľavou, chýbajúce hodnotenia a dôvody prerušenia. [4, 5, 6, 7, 12]</p>
<p>Register štúdie SAILING uvádza otvorené randomizované porovnanie štandardnej hemodialýzy s prídavnou HA130 oproti samotnej hemodialýze u pacientov so známkami zápalu. Hlavným ukazovateľom je zmena sérovej koncentrácie IL-6 do tretieho mesiaca. Svrbenie hodnotené vizuálnou analógovou stupnicou je sekundárnym ukazovateľom. Podľa verejného záznamu sa účastníci ešte zaraďujú a výsledky v registri nie sú uvedené. Skúšanie môže spresniť odhad biologického účinku v tejto vybranej skupine. Pri hodnotení úľavy od svrbenia bude záležať na tom, koľko účastníkov malo symptóm už na začiatku a ako sa zohľadní otvorený dizajn. [12, 16]</p>
<p>Oddelene by sa oplatilo sledovať, koľko pacientov si zvolený režim dokázalo udržať a čo viedlo k jeho ukončeniu. Ak hodnotenie poskytujú len pacienti, ktorí výkony tolerujú a pokračujú v nich, koncový priemer môže skresľovať obraz o prínose pre všetkých zaradených. Výsledok podľa pôvodného pridelenia, spolu s opisom chýbajúcich hodnotení, by pomohol posúdiť, či úľava obstojí aj pri prerušovaní výkonov. Pri dlhšom sledovaní by bolo užitočné odlíšiť úľavu počas pravidelných výkonov od možného pretrvávania po vysadení kolóny. Dostupné porovnania sa líšia frekvenciou hemoperfúzie a neposkytujú priamy odhad, ktorý by umožnil vybrať najvhodnejší interval podľa symptómu. [1, 5, 6, 14]</p>
<p>Biomarkery majú v takom skúšaní miesto ako vopred určené mechanistické výsledky. Údaje z pilotu môžu pomôcť vybrať hypotézy, ktoré sa oplatí testovať. O praktickom význame kolóny by však rozhodovala presvedčivá a pretrvávajúca zmena symptómu pri prijateľnej bezpečnosti. Pokles skóre v pilotnej štúdii a podporný výsledok z otvoreného skúšania s kontrolnými ramenami odôvodňujú ďalšie skúmanie. Presný účinok pridania HA130 v dnešnej praxi zostáva neistý. [1, 5, 6, 7, 12]</p>
<h2>Zdroje</h2>
<ol>
<li><small><em>Giuseppe Coppolino, Davide Mauro, Antonietta Errante, Sara Pugliese, Francesco Dragone, Antonio Castelliti, Alessandro F Colombo, Federico Ruosi, Maria Teresa Zicarelli, Irma Figlia, Antonio Nicoletti, Marta Greco, Davide Bolignano. From Molecular Clearance to Symptom Relief: Hemoadsorption with HA130 for Cytokine Reduction and Therapeutic Strategy in Dialysis-Associated Pruritus. Blood Purification, 2026, abpag031, online pred zaradením do čísla. <a href="https://doi.org/10.1159/bpu/abpag031" target="_blank" rel="noopener noreferrer">DOI 10.1159/bpu/abpag031</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43159309/" target="_blank" rel="noopener noreferrer">PubMed 43159309</a> · <a href="https://academic.oup.com/bpu/advance-article/doi/10.1159/bpu/abpag031/9204769" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</em></small></li>
<li><small><em>S Nochaiwong, C Ruengorn, R Awiphan, S Panyathong, K Noppakun, W Chongruksut, S Chiewchanvit. Development of a multidimensional assessment tool for uraemic pruritus: Uraemic Pruritus in Dialysis Patients (UP-Dial). British Journal of Dermatology, 2017, 176(6), 1516 až 1524. <a href="https://doi.org/10.1111/bjd.15268" target="_blank" rel="noopener noreferrer">DOI 10.1111/bjd.15268</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/28012182/" target="_blank" rel="noopener noreferrer">PubMed 28012182</a> · <a href="https://academic.oup.com/bjd/article/176/6/1516/6687217" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</em></small></li>
<li><small><em>S Nochaiwong, C Ruengorn, K Koyratkoson, C Chaisai, R Awiphan, K Thavorn, K Noppakun, Y Suteeka, S Panyathong, W Chongruksut, S Nanta, S Chiewchanvit, Thai Renal Outcomes Research (THOR) Investigators. Clinical interpretation of the Uremic Pruritus in Dialysis Patients (UP-Dial) scale: a novel instrument for the assessment of uremic pruritus. Journal of the European Academy of Dermatology and Venereology, 2018, 32(7), 1188 až 1194. <a href="https://doi.org/10.1111/jdv.14609" target="_blank" rel="noopener noreferrer">DOI 10.1111/jdv.14609</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/28960570/" target="_blank" rel="noopener noreferrer">PubMed 28960570</a> · <a href="https://onlinelibrary.wiley.com/doi/10.1111/jdv.14609" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</em></small></li>
<li><small><em>Marc G Vervloet, Charlotte Tu, Sammantha Fuller, James Fotheringham, Ronald L Pisoni, Thilo Schaufler, Despina Ruessmann, Roberto Pecoits-Filho, Angelo Karaboyas. Longitudinal Trajectories of CKD-Associated Pruritus. Kidney International Reports, 2026, 11(1), 86 až 93. <a href="https://doi.org/10.1016/j.ekir.2025.10.023" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2025.10.023</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41541787/" target="_blank" rel="noopener noreferrer">PubMed 41541787</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2468024925006679" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12799582/" target="_blank" rel="noopener noreferrer">Plný text</a>.</em></small></li>
<li><small><em>Delong Zhao, Yuanda Wang, Yong Wang, Aili Jiang, Ning Cao, Yani He, Junxia Wang, Zhiyong Guo, Wenhu Liu, Wei Shi, Lirong Hao, Jinyu Li, Wenge Li, Caili Wang, Jianqin Wang, Hongli Lin, Wei Shi, Lihua Wang, Hongli Jiang, Guohua Ding, Yun Li, Wenbo Hu, Hua Yue, Jian Liu, Xiaoping Yang, Yibin Yang, Guohui Liu, Hong Li, Yuefei Xiao, Niansong Wang, Gengru Jiang, Guoying Ma, Jie Wang, Ying Li, Rongshan Li, Qian Li, Shiren Sun, Jundong Jiao, Chunsheng Xi, Guangyan Cai, Xuefeng Sun, Xiangmei Chen. Randomized Control Study on Hemoperfusion Combined with Hemodialysis versus Standard Hemodialysis: Effects on Middle-Molecular-Weight Toxins and Uremic Pruritus. Blood Purification, 2022, 51(10), 812 až 822. <a href="https://doi.org/10.1159/000525225" target="_blank" rel="noopener noreferrer">DOI 10.1159/000525225</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35952629/" target="_blank" rel="noopener noreferrer">PubMed 35952629</a> · <a href="https://karger.com/article/doi/10.1159/000525225" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://doi.org/10.6084/m9.figshare.20473221" target="_blank" rel="noopener noreferrer">Suplement</a> · <a href="https://clinicaltrials.gov/study/NCT02461953" target="_blank" rel="noopener noreferrer">Register</a>.</em></small></li>
<li><small><em>Matteo Marcello, Davide Marturano, Claudio Ronco, Monica Zanella. The role of blood purification therapies in the treatment of chronic kidney disease-associated pruritus: a systematic review. Clinical Kidney Journal, 2024, 17(9), sfae266. <a href="https://doi.org/10.1093/ckj/sfae266" target="_blank" rel="noopener noreferrer">DOI 10.1093/ckj/sfae266</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39319306/" target="_blank" rel="noopener noreferrer">PubMed 39319306</a> · <a href="https://academic.oup.com/ckj/article/17/9/sfae266/7745509" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11420667/" target="_blank" rel="noopener noreferrer">Plný text</a>.</em></small></li>
<li><small><em>Yerly Paola Sanchez, Rocio Ayala Romero, Sandra M Campbell, Stephanie Thompson, Clara Bohm, Jennifer MacRae, Sara N Davison, Aminu K Bello, Mark Courtney, Navdeep Tangri, Rita S Suri, Michael Walsh, David Collister. The Impact of Hemodiafiltration Versus Hemodialysis on Uremic Symptoms, Physical Function: A Systematic Review and Meta-analysis of Randomized Controlled Trials. Kidney Medicine, 2025, 7(11), 101100. <a href="https://doi.org/10.1016/j.xkme.2025.101100" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.xkme.2025.101100</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41220608/" target="_blank" rel="noopener noreferrer">PubMed 41220608</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2590059525001360" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</em></small></li>
<li><small><em>Nancy Helou, Dina Nobre, Tanguy Corre, Olivier Bonny, Robin Chazot, Anne Cherpillod, Sophie De Seigneux, David Fumeaux, Zina Fumeaux, Antoine Humbert, David Jaques, Ould Maouloud Hemett, Patricia Mehier, Grzegorz Nowak, Olivier Phan, Anne-Hélène Reboux, Alain Rossier, Floriane Seydtaghia, Daniel Teta, Gérard Vogel, Menno Pruijm. Prevalence, severity, and determinants of CKD-associated pruritus in a Swiss hemodialysis population with widespread use of hemodiafiltration: a cross-sectional study. BMC Nephrology, 2025, 26(1), 640. <a href="https://doi.org/10.1186/s12882-025-04570-w" target="_blank" rel="noopener noreferrer">DOI 10.1186/s12882-025-04570-w</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41249950/" target="_blank" rel="noopener noreferrer">PubMed 41249950</a> · <a href="https://link.springer.com/article/10.1186/s12882-025-04570-w" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12625539/" target="_blank" rel="noopener noreferrer">Plný text</a>.</em></small></li>
<li><small><em>Rajnish Mehrotra, Sara N Davison, Ken Farrington, Jennifer E Flythe, Marjorie Foo, Magdalena Madero, Rachael L Morton, Yusuke Tsukamoto, Mark L Unruh, Michael Cheung, Michel Jadoul, Wolfgang C Winkelmayer, Edwina A Brown, Conference Participants. Managing the symptom burden associated with maintenance dialysis: conclusions from a Kidney Disease: Improving Global Outcomes (KDIGO) Controversies Conference. Kidney International, 2023, 104(3), 441 až 454. <a href="https://doi.org/10.1016/j.kint.2023.05.019" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.05.019</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37290600/" target="_blank" rel="noopener noreferrer">PubMed 37290600</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S008525382300399X" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://kdigo.org/wp-content/uploads/2023/08/KDIGO-Symptoms-Based-Complications-in-Dialysis-Conference-Report_Final.pdf" target="_blank" rel="noopener noreferrer">Plný text KDIGO</a>.</em></small></li>
<li><small><em>Paul Bennett, Madeleine Warren, Zehra Aydin, Joachim Beige, Elaine Bowes, Michael Cheung, Jeanette Finderup, Daniel Gallego, Manfred Hecking, Helen Hurst, Jennifer M King, Werner Kleophas, Anastasia Liossatou, Pedro Martins, Afra Masià-Plana, Yvette Meuleman, Luca Neri, Edita Noruišienė, John Ortiz, Marianne Rix, Stefano Stuard, Yusuke Tsukamoto. Kidney Disease: Improving Global Outcomes (KDIGO) Workshop on the Nurse's Role in Managing the Symptoms of People Receiving Dialysis. Kidney International Reports, 2025, 10(2), 313 až 320. <a href="https://doi.org/10.1016/j.ekir.2024.11.029" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2024.11.029</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39990881/" target="_blank" rel="noopener noreferrer">PubMed 39990881</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2468024924020515" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11843113/" target="_blank" rel="noopener noreferrer">Plný text</a>.</em></small></li>
<li><small><em>Steven Fishbane, Aamir Jamal, Catherine Munera, Warren Wen, Frédérique Menzaghi, KALM-1 Trial Investigators. A Phase 3 Trial of Difelikefalin in Hemodialysis Patients with Pruritus. The New England Journal of Medicine, 2020, 382(3), 222 až 232. <a href="https://doi.org/10.1056/NEJMoa1912770" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa1912770</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31702883/" target="_blank" rel="noopener noreferrer">PubMed 31702883</a> · <a href="https://www.nejm.org/doi/full/10.1056/NEJMoa1912770" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://clinicaltrials.gov/study/NCT03422653" target="_blank" rel="noopener noreferrer">Register KALM-1</a>.</em></small></li>
<li><small><em>Thiago Reis, Vincenzo Cantaluppi, Marlies Ostermann, Alessandra Brendolan, Guang-Yan Cai, Laurent Juillard, Björn Meijers, Lynn Gomez, Huu Dung Nguyen, Gonzalo Ramírez-Guerrero, Matteo Floris, Rajasekara Chakravarthi, Jolanta Małyszko, Dimitris Petras, Gerasimos Bamihas, Xiaoqiang Ding, Ghada Ankawi, Mario Cozzolino, Faeq Husain-Syed, Anna Lorenzin, Francisco Maduell, Hongli Lin, Jonny Lau, Claudio Ronco. Hemoadsorption Combined with Hemodialysis (HAHD): a Consensus Statement from an International Expert Panel. Nephrology Dialysis Transplantation, 2026, gfag046, online pred zaradením do čísla. <a href="https://doi.org/10.1093/ndt/gfag046" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfag046</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41773954/" target="_blank" rel="noopener noreferrer">PubMed 41773954</a> · <a href="https://academic.oup.com/ndt/advance-article/doi/10.1093/ndt/gfag046/8504118" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</em></small></li>
<li><small><em>Európska agentúra pre lieky. Kapruvia (difelikefalín). Súhrn charakteristických vlastností lieku, slovenské znenie, časť 4.1. <a href="https://www.ema.europa.eu/sk/documents/product-information/kapruvia-epar-product-information_sk.pdf" target="_blank" rel="noopener noreferrer">Informácia o lieku</a> · <a href="https://www.ema.europa.eu/en/medicines/human/EPAR/kapruvia" target="_blank" rel="noopener noreferrer">Záznam EMA</a>.</em></small></li>
<li><small><em>Wen-Hong Li, Yu-Min Yin, Hao Chen, Xiao-Dan Wang, He Yun, Hui Li, Jie Luo, Jin-Wen Wang. Curative effect of neutral macroporous resin hemoperfusion on treating hemodialysis patients with refractory uremic pruritus. Medicine, 2017, 96(12), e6160. <a href="https://doi.org/10.1097/MD.0000000000006160" target="_blank" rel="noopener noreferrer">DOI 10.1097/MD.0000000000006160</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/28328802/" target="_blank" rel="noopener noreferrer">PubMed 28328802</a> · <a href="https://www.ovid.com/jnls/md-journal/fulltext/10.1097/md.0000000000006160~curative-effect-of-neutral-macroporous-resin-hemoperfusion" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC5371439/" target="_blank" rel="noopener noreferrer">Plný text</a>.</em></small></li>
<li><small><em>Eleonora Riccio, Mauro Cataldi, Maristella Minco, Gennaro Argentino, Roberta Russo, Stefania Brancaccio, Andrea Memoli, Lucia Grumetto, Loredana Postiglione, Bruna Guida, Bruno Memoli. Evidence that p-cresol and IL-6 are adsorbed by the HFR cartridge: towards a new strategy to decrease systemic inflammation in dialyzed patients? PLOS ONE, 2014, 9(4), e95811. <a href="https://doi.org/10.1371/journal.pone.0095811" target="_blank" rel="noopener noreferrer">DOI 10.1371/journal.pone.0095811</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/24755610/" target="_blank" rel="noopener noreferrer">PubMed 24755610</a> · <a href="https://journals.plos.org/plosone/article?id=10.1371/journal.pone.0095811" target="_blank" rel="noopener noreferrer">Vydavateľ</a>.</em></small></li>
<li><small><em>Botkin Hospital. The Use of Sorption Technologies in Patients Receiving Program Hemodialysis With Inflammatory Syndrome. <a href="https://clinicaltrials.gov/study/NCT07123909" target="_blank" rel="noopener noreferrer">ClinicalTrials.gov, NCT07123909</a>.</em></small></li>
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
    'log_prefix' => 'add_hemoperfuzia-ha130-pruritus-hemodialyza_article',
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
