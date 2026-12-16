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
    'title'        => 'Remodelácia srdca pri automatizovanej a kontinuálnej ambulantnej peritoneálnej dialýze',
    'slug'         => 'apd-capd-remodelacia-srdca',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'V retrospektívnej kohorte bol pri poslednej echokardiografii index hmotnosti ľavej komory vyšší pri kontinuálnej ambulantnej ako pri automatizovanej peritoneálnej dialýze. Výsledok nedokazuje účinok voľby modality.',
    'content'      => <<<'HTML'
<p>V čínskej kohorte pacientov, ktorí ukončili peritoneálnu dialýzu, bol pri poslednej echokardiografii index hmotnosti ľavej komory vyšší pri kontinuálnej ambulantnej peritoneálnej dialýze (CAPD) ako pri automatizovanej peritoneálnej dialýze (APD). Rozdiel po zohľadnení vstupných charakteristík dosiahol 20,816 g/m². Väčší bol aj predozadný rozmer ľavej predsiene. Pre voľbu spôsobu liečby je rozhodujúce, do akej miery možno tieto rozdiely pripísať samotnému predpisu a či vôbec predpovedajú výsledky dôležité pre pacienta. Retrospektívna štúdia tieto otázky necháva otvorené. <sup>[<a href="#zdroj-1">1</a>, <a href="#zdroj-2">2</a>]</sup></p>
<figure>
<img src="img/apd-capd-remodelacia-srdca.png" alt="Štylizovaný obrys srdca nad vlnami pripomína súvis medzi objemovou záťažou a prestavbou srdca." width="1600" height="1000">
<figcaption>Ilustračná grafika k objemovej záťaži a remodelácii srdca pri peritoneálnej dialýze.</figcaption>
</figure>
<h2>Čo sa pri voľbe spôsobu dialýzy skutočne mení</h2>
<p>Pri CAPD pacient alebo osoba, ktorá mu pomáha, vykonáva výmeny roztoku ručne. Pri APD ich podľa nastaveného predpisu vykonáva cyklovač, spravidla v noci. Po jeho odpojení môže peritoneálna dutina zostať bez roztoku alebo môže predpis obsahovať dennú náplň. Dvaja pacienti liečení APD tak môžu mať odlišnú dĺžku kontaktu roztoku s membránou aj odlišný podiel odstraňovania tekutiny počas dňa. Pri posudzovaní echokardiografického nálezu záleží na tom, ktorú z týchto možností pacient skutočne používa. Informácia, že má doma cyklovač, na to nestačí. <sup>[<a href="#zdroj-2">2</a> až <a href="#zdroj-6">6</a>]</sup></p>
<p>Objem ultrafiltrátu vyjadruje, koľko vody sa peritoneálnou cestou odstránilo. Odstránené množstvo sodíka závisí aj od jeho koncentrácie v odtekajúcom roztoku. Pri krátkej glukózovej výmene môže spočiatku prechádzať membránou voda rýchlejšie než sodík. Po predĺžení výmeny sa dostane do roztoku viac sodíka, ale u pacienta s rýchlym peritoneálnym prenosom sa môže pri dlhej glukózovej výmene príliš skoro oslabiť osmotický gradient a časť tekutiny sa môže spätne vstrebať. Výhodná dĺžka výmeny preto závisí od vlastností membrány aj od toho, čo má daná výmena dosiahnuť. <sup>[<a href="#zdroj-4">4</a> až <a href="#zdroj-8">8</a>]</sup></p>
<p>V súbore 659 pacientov zistili Maharjan a Davenport pri prvom hodnotení membrány nižšiu peritoneálnu ultrafiltráciu a menšie odstránenie sodíka pri APD bez dennej náplne než pri CAPD. Pri APD s dennou náplňou boli podľa autorov tieto ukazovatele podobné ako pri CAPD. Metaanalýza siedmich kohort so 683 pacientmi odhadla pri APD priemerne o 56 mmol menšie denné odstránenie sodíka peritoneálnou cestou. Interval spoľahlivosti (IS) pre rozdiel APD oproti CAPD siahal od mínus 106 do mínus 6 mmol za deň a heterogenita medzi štúdiami bola vysoká (I² 87,2 %). V ďalšej kohorte Jaquesa a Davenporta sa vzťah medzi odstráneným sodíkom a ultrafiltráciou menil podľa spôsobu liečby a transportných vlastností membrány. Množstvo tekutiny zaznamenané pri výmene tak samo osebe neodpovedá na otázku sodíkovej bilancie. <sup>[<a href="#zdroj-6">6</a> až <a href="#zdroj-8">8</a>]</sup></p>
<p>Tieto výsledky zároveň vysvetľujú, prečo je predčasné pripísať menšiu hmotnosť ľavej komory v novej kohorte lepšiemu odstraňovaniu sodíka pri APD. Čínska štúdia neporovnala denné bilancie podľa konkrétnych predpisov a systematicky nemerala hydratáciu. Objemová záťaž je biologicky prijateľným vysvetlením, ale v tejto práci ju nebolo možné overiť ako mechanizmus pozorovaného rozdielu. Navyše celkovú bilanciu tvorí príjem, odstránenie peritoneálnou cestou a výdaj močom. Rovnaká peritoneálna ultrafiltrácia môže mať iný význam u pacienta so zachovanou diurézou ako u pacienta s anúriou. <sup>[<a href="#zdroj-1">1</a>, <a href="#zdroj-3">3</a> až <a href="#zdroj-8">8</a>]</sup></p>
<h2>Koho a kedy vyšetrili</h2>
<p>Ai a spoluautori spätne vyhodnotili dokumentáciu jedného dialyzačného pracoviska nemocnice Xinqiao v Číne. Z 709 pacientov, ktorí peritoneálnu dialýzu ukončili od novembra 2011 do mája 2024, zaradili 514. Na APD bolo 216 pacientov a na CAPD 298. Analýza nezahrnula pacientov mladších ako 18 rokov alebo starších ako 75 rokov pri začatí liečby, liečených kratšie ako tri mesiace, s ejekčnou frakciou ľavej komory pod 45 % ani so závažnejším vstupným srdcovým ochorením. Medzi vylučujúce diagnózy patrili klinické srdcové zlyhávanie, koronárna choroba, pretrvávajúca arytmia a stredne závažná až závažná chlopňová chyba. Priemerný vek bol približne 38 rokov a diabetes malo 30 % pacientov. V analyzovanom súbore nikto medzi APD a CAPD neprešiel. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Echokardiografiu pri začatí liečby robili v časovom okne, ktoré siahalo pred začiatok aj po ňom. Ako výsledok použili posledné dostupné vyšetrenie pred ukončením peritoneálnej dialýzy. Vyšetrenia po prechode na hemodialýzu nezahrnuli. Čas posledného merania sa medzi pacientmi líšil a dôvod, pre ktorý sa uskutočnilo, spätne nebolo možné spoľahlivo určiť. Medián trvania peritoneálnej dialýzy bol 19,5 mesiaca, pri APD 24 a pri CAPD 18 mesiacov. Tieto údaje hovoria o trvaní liečby. Čas medzi dvojicou echokardiografií sa s ním nemusí zhodovať. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Hmotnosť ľavej komory vypočítali z lineárnych rozmerov ľavej komory a hrúbky jej stien. Index získali vydelením telesným povrchom. Pri ľavej predsieni použili predozadný rozmer. Jediný rozmer postačuje na porovnanie konkrétneho merania, no necharakterizuje celý objem ani funkciu predsiene. V inej kohorte 121 pacientov pri začatí peritoneálnej dialýzy sa väčší echokardiografický index objemu ľavej predsiene spájal s rýchlejším následným poklesom reziduálnej funkcie obličiek. Táto súvislosť ukazuje význam predsiene pri hodnotení pacienta, ale týka sa inej veličiny a príčinu poklesu funkcie neurčuje. <sup>[<a href="#zdroj-1">1</a>, <a href="#zdroj-13">13</a>]</sup></p>
<h2>Aký rozdiel našli</h2>
<p>Vstupné priemery indexu hmotnosti ľavej komory boli 152,63 g/m² pri APD a 155,02 g/m² pri CAPD. Vstupný predozadný rozmer ľavej predsiene bol 36,64 a 36,94 mm. Index hmotnosti ľavej komory sa od vstupného po posledné meranie zvýšil v priemere o 6,14 g/m² pri APD a o 28,19 g/m² pri CAPD. Rozmer predsiene sa pri APD zmenšil v priemere o 0,92 mm a pri CAPD zväčšil o 2,16 mm. Ide o zmeny pozorované počas rôzne dlhých intervalov. Nevyjadrujú rýchlosť remodelácie ani výsledok po jednotnom čase liečby. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Pri poslednej echokardiografii bol neupravený rozdiel v indexe hmotnosti ľavej komory medzi CAPD a APD 24,446 g/m² (95 % IS 16,661 až 32,232). V plne upravenom modeli bol rozdiel 20,816 g/m² (95 % IS 15,661 až 25,972). Predozadný rozmer ľavej predsiene bol v plne upravenom modeli pri CAPD väčší o 3,255 mm (95 % IS 2,650 až 3,860). Referenciou bola APD. Plné modely zohľadňovali vstupnú echokardiografickú hodnotu, trvanie liečby, systolický tlak, diurézu a ďalšie merané klinické údaje. Ide o absolútne rozdiely v jednotkách echokardiografických ukazovateľov. Nedajú sa prepočítať na relatívne riziko srdcového zlyhávania alebo na počet hospitalizácií, ktorým by zmena liečby predišla. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Smer asociácie zostal rovnaký pri vylučovaní jednotlivých zaznamenaných dôvodov ukončenia a pri vážení, ktoré kládlo väčšiu váhu na pacientov s podobnou pravdepodobnosťou výberu liečby. Pri inom postupe, stabilizovanom inverznom vážení, sa skupiny pred orezaním extrémnych váh dostatočne nevyvážili. Ide o rozdiel medzi zhodou odhadov a kvalitou porovnania, z ktorého vznikli. Presvedčivá zhoda medzi modelmi nemôže nahradiť údaje o premenných, ktoré výskumníci vôbec nemerali. V analýze podskupín po korekcii na viacnásobné testovanie zostala interakcia s telesným povrchom pri rozmere predsiene. Tento exploračný nález zatiaľ neposkytuje hranicu telesného povrchu pre výber APD alebo CAPD. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Úprava o vstupnú echokardiografiu je dôležitá, lebo výsledný rozmer má zmysel čítať spolu s hodnotou pri začiatku liečby. Časť vstupných vyšetrení však prebehla až po začatí dialýzy. Ak sa už vtedy menila hydratácia, rozdiel pri prvom meraní mohol odrážať aj skorú odpoveď na liečbu. Model zároveň pracoval s trvaním celého obdobia na peritoneálnej dialýze, ktoré môže samo súvisieť s dôvodom jej ukončenia. Primárna analýza použila iba kompletné záznamy, bez dopĺňania chýbajúcich hodnôt. Pri spätnej rekonštrukcii priebehu to zároveň kladie väčšiu váhu na to, ktorí pacienti mali obe echokardiografie a potrebné klinické údaje. Autori model zopakovali aj bez premennej vyjadrujúcej trvanie liečby. Podobný výsledok znižuje obavu, že asociácia vznikla iba touto voľbou modelu. Otázku výberu pacientov a načasovania echokardiografie ponecháva otvorenú. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<h2>Koho analýza nezachytila</h2>
<p>Zaradenie záviselo od udalosti, ktorá nastala až po výbere liečby. Do súboru vstúpili pacienti po ukončení peritoneálnej dialýzy, vrátane pacientov po transplantácii, po prechode na hemodialýzu alebo po klinickom zhoršení. Pacienti, ktorí na peritoneálnej dialýze ďalej úspešne pokračovali, do porovnania nevstúpili. Ak k ukončeniu liečby prispievali súčasne jej predpis aj stav srdca alebo hydratácie, samotný výber ukončených liečob mohol ovplyvniť veľkosť pozorovanej asociácie. Dôležitý je aj dôvod poslednej echokardiografie. Meranie pri neplánovanom vyšetrení pre dýchavicu má iný klinický kontext ako plánovaná kontrola pred transplantáciou. V tejto kohorte sa tieto situácie spätne spoľahlivo rozlíšiť nedali. <sup>[<a href="#zdroj-1">1</a>]</sup></p>
<p>Na hemodialýzu prešlo 310 z 514 pacientov. Pri 78 nebol dôvod ukončenia známy. Prechod na hemodialýzu sa v tabuľke prekrýva s dôvodmi, ako sú zlyhanie ultrafiltrácie alebo peritonitída. Kategórie preto nemožno sčítať. Podiel úmrtí medzi pacientmi, ktorí z programu odišli, sa takisto nedá čítať ako riziko úmrtia všetkých pacientov, ktorí v danom období začali s APD alebo CAPD. Práca prináša údaje o štruktúre srdca vo vybranej kohorte. Porovnanie bezpečnosti, hospitalizácií pre srdcové zlyhávanie a prežívania by vyžadovalo sledovať aj tých, ktorí pokračujú. <sup>[<a href="#zdroj-1">1</a>, <a href="#zdroj-2">2</a>, <a href="#zdroj-11">11</a>]</sup></p>
<p>Pozorovanie je najbližšie mladšiemu dospelému, ktorý nemá závažné srdcové ochorenie a používa jeden spôsob peritoneálnej dialýzy bez zmeny. Pre krehkých seniorov, pacientov s výraznou systolickou dysfunkciou alebo klinickým srdcovým zlyhávaním je prenositeľnosť obmedzená samotnými kritériami výberu. Z údajov nemožno odvodiť účinok ani pri pokročilej chronickej chorobe obličiek pred začatím dialýzy, pri hemodialýze alebo po transplantácii. V týchto situáciách sa mení liečba aj význam faktorov, ktoré určujú objemový stav. Zaradenie transplantácie medzi dôvody ukončenia len opisuje poslednú fázu pozorovania na peritoneálnej dialýze. <sup>[<a href="#zdroj-1">1</a>, <a href="#zdroj-3">3</a> až <a href="#zdroj-5">5</a>]</sup></p>
<h2>Čo ukázali priame porovnania a výsledky dôležité pre pacienta</h2>
<p>Staršie echokardiografické práce jednotný smer nepotvrdzujú. Jang, Kwon a Kim pri prierezovom hodnotení 44 pacientov, z ktorých 26 bolo na CAPD a 18 na APD, nezistili štatisticky preukázaný rozdiel v indexe hmotnosti ľavej komory ani v priemernom ambulantnom tlaku. Bavbek a spoluautori hodnotili 32 pacientov na CAPD a 30 na APD. Pri APD zaznamenali vyšší index hmotnosti ľavej komory, 185,12 oproti 129,30 g/m². To je opačný smer než u Ai a spoluautorov. Obe staršie štúdie merali pacientov v jednom časovom bode. Nová štúdia použila dve dostupné merania a upravila výsledok o vstupnú hodnotu, ale vybrala len pacientov po ukončení liečby. Rozdiely môžu súvisieť s výberom, predpismi a načasovaním, pričom z dostupných údajov nemožno určiť ich relatívny význam. <sup>[<a href="#zdroj-1">1</a>, <a href="#zdroj-9">9</a>, <a href="#zdroj-10">10</a>]</sup></p>
<p>Systematický prehľad Cochrane u dospelých so zlyhaním obličiek do augusta 2024 našiel dve randomizované štúdie, v ktorých spolu pridelili liečbu 131 účastníkom. Jedna trvala šesť mesiacov a druhá dva roky. Istota dôkazov pri väčšine posudzovaných ukazovateľov bola nízka až veľmi nízka. Týka sa to úmrtí, hospitalizácií, peritonitídy, reziduálnej funkcie obličiek, hydratácie, tlaku a kvality života. Pri takýchto počtoch a trvaní sledovania môže byť klinicky dôležitý účinok stále prítomný v oboch smeroch. Prehľad nepodáva nezávislé potvrdenie echokardiografických rozdielov v novej kohorte. <sup>[<a href="#zdroj-1">1</a>, <a href="#zdroj-2">2</a>]</sup></p>
<p>Aj výsledky prežívania závisia od zdroja a dizajnu. V prospektívnej holandskej multicentrickej štúdii adekvátnosti dialýzy (<em>Netherlands Cooperative Study on the Adequacy of Dialysis</em>, NECOSAD) bolo po troch mesiacoch na APD 87 a na CAPD 562 pacientov. Počas päťročného sledovania bol neupravený pomer hazardov úmrtia pre APD oproti CAPD 0,98 (95 % IS 0,62 až 1,54). Súhrn Luo a spoluautorov zo 17 štúdií s viac ako 230 000 pacientmi našiel priaznivejší upravený odhad pre APD (pomer hazardov 0,87, 95 % IS 0,77 až 0,99). Väčší počet pacientov spresňuje súhrnný odhad, no výber spôsobu domácej liečby v nerandomizovaných štúdiách môže súvisieť so zdravotným stavom, sebestačnosťou a dostupnosťou liečby. Výsledky preto nestačia na tvrdenie, že APD predlžuje život prostredníctvom menšej hmotnosti ľavej komory. <sup>[<a href="#zdroj-1">1</a>, <a href="#zdroj-2">2</a>, <a href="#zdroj-11">11</a>, <a href="#zdroj-12">12</a>]</sup></p>
<h2>Čo má zmysel preveriť v ambulancii</h2>
<p>Pri novom náleze väčšej hmotnosti ľavej komory alebo dilatácie ľavej predsiene má pre rozhodnutie o dialýze význam vedieť, v akom stave bol pacient v deň vyšetrenia. V ambulancii sa dá echokardiografický nález posúdiť spolu s vývojom hmotnosti a tlaku, príznakmi kongescie, čistou ultrafiltráciou pri jednotlivých výmenách a zmenami dennej diurézy. Výsledok môže upozorniť na potrebu prehodnotenia predpisu alebo objasnenia kardiologickej príčiny. Jedna hodnota indexu bez takéhoto kontextu má obmedzenú výpovednú hodnotu o tom, ako dobre konkrétny predpis plní ciele liečby. To platí aj v situácii, keď je týždenný klírens močoviny v očakávanom rozmedzí. <sup>[<a href="#zdroj-1">1</a>, <a href="#zdroj-3">3</a> až <a href="#zdroj-5">5</a>, <a href="#zdroj-8">8</a>]</sup></p>
<p>Medzinárodná spoločnosť pre peritoneálnu dialýzu (ISPD) odporúča nastavovať liečbu podľa cieľov pacienta a udržiavať euvolémiu s prihliadnutím na peritoneálnu ultrafiltráciu, diurézu a ochranu reziduálnej funkcie obličiek. Na určenie rýchlosti peritoneálneho prenosu odporúča štvorhodinový peritoneálny ekvilibračný test medzi šiestym a dvanástym týždňom liečby a neskôr podľa klinickej indikácie. Pri podozrení na nízku ultrafiltráciu patrí do úvahy aj mechanická príčina alebo únik roztoku. Skrátenie glukózovej výmeny má fyziologický zmysel pri rýchlom prenose s predčasnou stratou osmotického gradientu. Pri krátkych nočných výmenách a pretrvávajúcej kongescii však treba poznať denný predpis aj celkovú bilanciu. Samotné predĺženie času na cyklovači nemusí riešiť príčinu. <sup>[<a href="#zdroj-3">3</a> až <a href="#zdroj-8">8</a>]</sup></p>
<p>Pri dlhej výmene možno podľa odporúčaní zvážiť ikodextrín, najmä keď glukózová výmena neposkytuje dostatočnú ultrafiltráciu. Slovenský súhrn charakteristických vlastností lieku uvádza náhradu jednej glukózovej výmeny denne pri chronickom zlyhaní obličiek na CAPD alebo APD. Ide o úpravu predpisu v schválenej indikácii. Liečba samotného echokardiografického nálezu medzi schválené indikácie nepatrí. Pri ikodextríne je potrebné overiť glukózovo špecifickú metódu merania glykémie, pretože maltóza môže pri nekompatibilnom prístroji alebo prúžkoch viesť k falošne vysokej hodnote. Na túto skutočnosť treba myslieť aj pri prijatí do nemocnice. Medzi kontraindikácie patria okrem precitlivenosti intolerancia maltózy alebo izomaltózy, poruchy metabolizmu glykogénu a ťažká laktátová acidóza. <sup>[<a href="#zdroj-3">3</a> až <a href="#zdroj-5">5</a>, <a href="#zdroj-17">17</a>]</sup></p>
<p>Pri stabilnom tlaku, primeranej bilancii a dobre zvládnuteľnom režime tento echokardiografický výsledok sám osebe neodôvodňuje zmenu z CAPD na APD. Naopak, pretrvávajúca kongescia, pokles diurézy alebo opakované problémy s vypúšťaním sú konkrétne dôvody na posúdenie predpisu. Napríklad v hypotetickej situácii, keď pacient na nočnej APD stráca reziduálnu diurézu a zvyšuje sa mu hmotnosť, má zmysel najprv zistiť, koľko tekutiny odstráni v noci a čo sa deje cez deň. U pacienta na CAPD s rýchlym prenosom a slabou ultrafiltráciou pri dlhej výmene môže naopak zohrávať úlohu iné časovanie. Obe úvahy vychádzajú z meraných problémov pri konkrétnom predpise. <sup>[<a href="#zdroj-3">3</a> až <a href="#zdroj-8">8</a>]</sup></p>
<p>Pri rozhovore o domácej liečbe treba zohľadniť aj dostupnosť podpory a to, ktorá časť dňa môže zostať voľná pre prácu, oddych alebo pomoc rodiny. Pre krehkého pacienta môže byť uskutočniteľnosť pravidelných výmen podstatnejšia než priemerný rozdiel v echokardiografii z mladej kohorty. V slovenskom stredisku sa dá téma preniesť do praxe pri pravidelnom hodnotení denníka výmen, zvyškového močenia a priebehu tlaku, aj keď pracovisko nemá možnosť pravidelne merať telesné zloženie. Zmysel má zaznamenať aj zmeny predpisu medzi echokardiografiami, aby bolo možné nález interpretovať spolu s priebehom liečby. Ide o praktické použitie odporúčaní na hodnotenie objemu a liečebnej záťaže. Kohorta Ai neurčila frekvenciu kontrol ani indikačnú hranicu na zmenu spôsobu peritoneálnej dialýzy. <sup>[<a href="#zdroj-1">1</a>, <a href="#zdroj-3">3</a> až <a href="#zdroj-5">5</a>]</sup></p>
<p>V dokumentácii sa oplatí zachytiť, čo sa po úprave predpisu zmenilo z pohľadu pacienta. Menšia dýchavica, ustálenie hmotnosti a schopnosť dodržiavať výmeny sú odlišné informácie od zmeny echokardiografického rozmeru. Pri súčasnom poklese tlaku alebo diurézy môže väčšia ultrafiltrácia znamenať, že sa dosiahla za cenu horšej tolerancie liečby. Takýto priebeh si vyžaduje spoločné posúdenie príznakov a meraní. Ak je klinicky indikovaná opakovaná echokardiografia, pomôže zaznamenať čas vyšetrenia vo vzťahu k výmene, aktuálnu hmotnosť a dôvod kontroly. Ide o návrh na lepšiu interpretáciu nálezu, odvodený z obmedzení kohorty a z odporúčaní pre hodnotenie objemu. <sup>[<a href="#zdroj-1">1</a>, <a href="#zdroj-3">3</a>, <a href="#zdroj-5">5</a>]</sup></p>
<h2>Čo dopĺňajú nové skúšania</h2>
<p>Prvé údaje z dokončeného registrovaného skúšania NCT05449067 boli prednesené na kongrese American Society of Nephrology v roku 2026. V otvorenom randomizovanom skríženom skúšaní pacienti bez diabetu striedali dve dvanásťtýždňové obdobia. Porovnávali nočnú APD so vzdialeným dohľadom a CAPD. Z 123 randomizovaných pacientov dokončilo obe obdobia 111. Pri primárnom ukazovateli, ustálenom týždennom Kt/V močoviny, bol rozdiel 0,01 (95 % IS mínus 0,04 až 0,05) pri hranici noninferiority mínus 0,10. Kt/V vyjadruje klírens močoviny násobený časom a vztiahnutý na distribučný objem močoviny. Výsledok sa týka tohto ukazovateľa v danom skúšaní. V abstrakte sa v priebehu krátkeho sledovania nepreukázal rozdiel v nežiaducich udalostiach ani v ambulantnom tlaku. Úplná analýza bezpečnosti a dlhodobé echokardiografické výsledky v ňom nie sú. Rozdiely v niektorých ukazovateľoch kvality života a sociálneho fungovania sa týkajú kombinácie nočnej APD so vzdialeným dohľadom. Na určenie samostatného prínosu dohľadu by ho bolo potrebné porovnať pri rovnakom dialyzačnom predpise. Od sledovania rozdielov v echokardiografii odlišuje toto skúšanie aj úzky výber pacientov bez diabetu a krátky čas na každom spôsobe liečby. <sup>[<a href="#zdroj-14">14</a>, <a href="#zdroj-15">15</a>]</sup></p>
<p>V registri NCT05738525 je ďalšie porovnanie APD so vzdialeným monitorovaním a CAPD. Medzi plánované primárne ukazovatele patria čas do úmrtia alebo zlyhania techniky a zmena kvality života do 156 týždňov. Register pri kontrole ešte neobsahoval výsledky a údaj o nábore bol naposledy aktualizovaný v júni 2023. Na otázku z čínskej kohorty by presnejšie odpovedalo sledovanie pacientov od začatia liečby s echokardiografiou v stanovených termínoch, záznamom dôvodu neplánovaného vyšetrenia, meraním objemu a zachytením zmien predpisu. Ak by sa rozdiely v štruktúre srdca opakovali, ďalším krokom by bolo overiť ich vzťah k príznakom, hospitalizáciám a prežívaniu. <sup>[<a href="#zdroj-1">1</a>, <a href="#zdroj-2">2</a>, <a href="#zdroj-16">16</a>]</sup></p>

<h2>Zdroje</h2>
<ol>
<li id="zdroj-1"><em>Yuxin Ai, Yifan Li, Hongtu Hu, Yuqi Zhu, Wang Xin, Shuiqin Gong, Mengying Yao, Shuangjiang Li, Heng Yao, Yu Cao, Mengda Tang, Yinghui Huang. Automated versus continuous ambulatory peritoneal dialysis and cardiac remodeling: a retrospective cohort study. Clinical Kidney Journal. 2026, 19(12), sfag408.</em> <a href="https://doi.org/10.1093/ckj/sfag408" target="_blank" rel="noopener noreferrer">DOI</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43169414/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/ckj/advance-article/doi/10.1093/ckj/sfag408/9122390" target="_blank" rel="noopener noreferrer">vydavateľ</a> · <a href="https://europepmc.org/articles/PMC13852894" target="_blank" rel="noopener noreferrer">plný text v archíve</a></li>
<li id="zdroj-2"><em>Esmee Driehuis, Marga Eshuis, Alferso Abrahams, Karlien François, Robin WM Vernooij. Automated peritoneal dialysis versus continuous ambulatory peritoneal dialysis for people with kidney failure. Cochrane Database of Systematic Reviews. 2024, (9), CD006515.</em> <a href="https://doi.org/10.1002/14651858.CD006515.pub2" target="_blank" rel="noopener noreferrer">DOI</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39258519/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.cochrane.org/evidence/CD006515_automated-peritoneal-dialysis-better-continuous-ambulatory-peritoneal-dialysis-people-kidney-failure" target="_blank" rel="noopener noreferrer">vydavateľ</a> · <a href="https://europepmc.org/articles/PMC11388675" target="_blank" rel="noopener noreferrer">plný text v archíve</a></li>
<li id="zdroj-3"><em>Edwina A Brown, Peter G Blake, Neil Boudville, Simon Davies, Javier de Arteaga, Jie Dong, Fred Finkelstein, Marjorie Foo, Helen Hurst, David W Johnson, Mark Johnson, Adrian Liew, Thyago Moraes, Jeff Perl, Rukshana Shroff, Isaac Teitelbaum, Angela Yee-Moon Wang, Bradley Warady. International Society for Peritoneal Dialysis practice recommendations: Prescribing high-quality goal-directed peritoneal dialysis. Peritoneal Dialysis International: Journal of the International Society for Peritoneal Dialysis. 2020, 40(3), 244 až 253.</em> <a href="https://doi.org/10.1177/0896860819895364" target="_blank" rel="noopener noreferrer">DOI</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32063219/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.sagepub.com/doi/full/10.1177/0896860819895364" target="_blank" rel="noopener noreferrer">vydavateľ</a></li>
<li id="zdroj-4"><em>Johann Morelle, Joanna Stachowska-Pietka, Carl Öberg, Liliana Gadola, Vincenzo La Milia, Zanzhe Yu, Mark Lambie, Rajnish Mehrotra, Javier de Arteaga, Simon Davies. ISPD recommendations for the evaluation of peritoneal membrane dysfunction in adults: Classification, measurement, interpretation and rationale for intervention. Peritoneal Dialysis International: Journal of the International Society for Peritoneal Dialysis. 2021, 41(4), 352 až 372.</em> <a href="https://doi.org/10.1177/0896860820982218" target="_blank" rel="noopener noreferrer">DOI</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33563110/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.sagepub.com/doi/10.1177/0896860820982218" target="_blank" rel="noopener noreferrer">vydavateľ</a></li>
<li id="zdroj-5"><em>Jennifer E. Flythe, Tara I. Chang, Martin P. Gallagher, Elizabeth Lindley, Magdalena Madero, Pantelis A. Sarafidis, Mark L. Unruh, Angela Yee-Moon Wang, Daniel E. Weiner, Michael Cheung, Michel Jadoul, Wolfgang C. Winkelmayer, Kevan R. Polkinghorne, for Conference Participants. Blood pressure and volume management in dialysis: conclusions from a Kidney Disease: Improving Global Outcomes (KDIGO) Controversies Conference. Kidney International. 2020, 97(5), 861 až 876.</em> <a href="https://doi.org/10.1016/j.kint.2020.01.046" target="_blank" rel="noopener noreferrer">DOI</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32278617/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253820302313" target="_blank" rel="noopener noreferrer">vydavateľ</a> · <a href="https://kdigo.org/wp-content/uploads/2017/05/KDIGO-BP-Volume-in-Dialysis-FINAL.pdf" target="_blank" rel="noopener noreferrer">plný text KDIGO</a></li>
<li id="zdroj-6"><em>Sarju Raj Singh Maharjan, Andrew Davenport. Comparison of sodium removal in peritoneal dialysis patients treated by continuous ambulatory and automated peritoneal dialysis. Journal of Nephrology. 2019, 32(6), 1011 až 1019.</em> <a href="https://doi.org/10.1007/s40620-019-00646-7" target="_blank" rel="noopener noreferrer">DOI</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31502219/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/joneph/article/32/6/1011/8328120" target="_blank" rel="noopener noreferrer">vydavateľ</a> · <a href="https://europepmc.org/articles/PMC6821665" target="_blank" rel="noopener noreferrer">plný text v archíve</a></li>
<li id="zdroj-7"><em>Silvio Borrelli, Vincenzo La Milia, Luca De Nicola, Gianfranca Cabiddu, Roberto Russo, Michele Provenzano, Roberto Minutolo, Giuseppe Conte, Carlo Garofalo, On behalf of Study group Peritoneal Dialysis of Italian Society of Nephrology. Sodium removal by peritoneal dialysis: a systematic review and meta-analysis. Journal of Nephrology. 2019, 32(2), 231 až 239.</em> <a href="https://doi.org/10.1007/s40620-018-0507-1" target="_blank" rel="noopener noreferrer">DOI</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/29978446/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/joneph/article/32/2/231/8328181" target="_blank" rel="noopener noreferrer">vydavateľ</a></li>
<li id="zdroj-8"><em>David A Jaques, Andrew Davenport. Characterization of sodium removal to ultrafiltration volume in a peritoneal dialysis outpatient cohort. Clinical Kidney Journal. 2021, 14(3), 917 až 924.</em> <a href="https://doi.org/10.1093/ckj/sfaa035" target="_blank" rel="noopener noreferrer">DOI</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33777375/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/ckj/article/14/3/917/5816695" target="_blank" rel="noopener noreferrer">vydavateľ</a> · <a href="https://europepmc.org/articles/PMC7986363" target="_blank" rel="noopener noreferrer">plný text v archíve</a></li>
<li id="zdroj-9"><em>Jong Soon Jang, Soon Kil Kwon, Hye-Young Kim. Comparison of Blood Pressure Control and Left Ventricular Hypertrophy in Patients on Continuous Ambulatory Peritoneal Dialysis (CAPD) and Automated Peritoneal Dialysis (APD). Electrolytes &amp; Blood Pressure. 2011, 9(1), 16 až 22.</em> <a href="https://doi.org/10.5049/ebp.2011.9.1.16" target="_blank" rel="noopener noreferrer">DOI</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/21998602/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://enbpr.org/DOIx.php?id=10.5049/EBP.2011.9.1.16" target="_blank" rel="noopener noreferrer">vydavateľ</a></li>
<li id="zdroj-10"><em>Nüket Bavbek, Hatice Akay, Mustafa Altay, Ebru Uz, Faruk Turgut, Mehtap E. Uyar, A. Karanfil, Yusuf Selcoki, Ali Akcay, Murat Duranay. Serum BNP Concentration and Left Ventricular Mass in CAPD and Automated Peritoneal Dialysis Patients. Peritoneal Dialysis International: Journal of the International Society for Peritoneal Dialysis. 2007, 27(6), 663 až 668.</em> <a href="https://doi.org/10.1177/089686080702700612" target="_blank" rel="noopener noreferrer">DOI</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/17984428/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.sagepub.com/doi/10.1177/089686080702700612" target="_blank" rel="noopener noreferrer">vydavateľ</a></li>
<li id="zdroj-11"><em>Wieneke Marleen Michels, Marion Verduijn, Elisabeth Wilhelmina Boeschoten, Friedo Wilhelm Dekker, Raymond Theodorus Krediet, NECOSAD Study Group. Similar survival on automated peritoneal dialysis and continuous ambulatory peritoneal dialysis in a large prospective cohort. Clinical Journal of the American Society of Nephrology. 2009, 4(5), 943 až 949.</em> <a href="https://doi.org/10.2215/cjn.04440908" target="_blank" rel="noopener noreferrer">DOI</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/19357244/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ovid.com/jnls/cjasn/abstract/10.2215/cjn.04440908~similar-survival-on-automated-peritoneal-dialysis-and" target="_blank" rel="noopener noreferrer">vydavateľ</a> · <a href="https://europepmc.org/articles/PMC2676179" target="_blank" rel="noopener noreferrer">plný text v archíve</a></li>
<li id="zdroj-12"><em>Pei-Ting Luo, Wei Li, Xin-Yang Li, Yu Zhang, Bing Du, Wen-Peng Cui. Impact of peritoneal dialysis modality on patient and PD survival: A systematic review. Peritoneal Dialysis International. 2023, 43(2), 128 až 138.</em> <a href="https://doi.org/10.1177/08968608221140788" target="_blank" rel="noopener noreferrer">DOI</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36476184/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.sagepub.com/doi/10.1177/08968608221140788" target="_blank" rel="noopener noreferrer">vydavateľ</a></li>
<li id="zdroj-13"><em>Seung Jun Kim, Hyung Jung Oh, Dong Eun Yoo, Dong Ho Shin, Mi Jung Lee, Jung Tak Park, Seung Hyeok Han, Tae-Hyun Yoo, Kyu Hun Choi, Shin-Wook Kang. Left Atrial Enlargement Is Associated with a Rapid Decline in Residual Renal Function in ESRD Patients on Peritoneal Dialysis. Journal of the American Society of Echocardiography. 2012, 25(4), 421 až 427.</em> <a href="https://doi.org/10.1016/j.echo.2011.12.005" target="_blank" rel="noopener noreferrer">DOI</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/22222197/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0894731711009357" target="_blank" rel="noopener noreferrer">vydavateľ</a></li>
<li id="zdroj-14"><em>Xianhui Qin, Jun Ai, Lei Zhang, Fan Fan Hou. Nocturnal Automated vs. Continuous Ambulatory Peritoneal Dialysis in Patients with ESKD: A Multicenter Randomized Crossover Trial. Journal of the American Society of Nephrology. 2026, 37(10S), FR-PO1087. Kongresový abstrakt.</em> <a href="https://doi.org/10.1681/ASN.2026s2rdc3jh" target="_blank" rel="noopener noreferrer">DOI</a> · <a href="https://www.asn-online.org/education/kidneyweek/2026/program-abstract.aspx?controlId=4559618" target="_blank" rel="noopener noreferrer">vydavateľ</a></li>
<li id="zdroj-15"><em>Nanfang Hospital, Southern Medical University. Nocturnal APD vs. CAPD in Non-diabetic ESKD. ClinicalTrials.gov, NCT05449067.</em> <a href="https://clinicaltrials.gov/study/NCT05449067" target="_blank" rel="noopener noreferrer">Register</a></li>
<li id="zdroj-16"><em>Chinese PLA General Hospital. Comparative Study of Prognosis and QOL Between APD-RPM and CAPD. ClinicalTrials.gov, NCT05738525.</em> <a href="https://clinicaltrials.gov/study/NCT05738525" target="_blank" rel="noopener noreferrer">Register</a></li>
<li id="zdroj-17"><em>Štátny ústav pre kontrolu liečiv. Extraneal. Súhrn charakteristických vlastností lieku, 09/2024.</em> <a href="https://www.sukl.sk/document/download?dok_id=841320&amp;dok_sec=6df279da5de0cc5e0c967490b8cb500e" target="_blank" rel="noopener noreferrer">Súhrn charakteristických vlastností lieku</a> · <a href="https://www.sukl.sk/extraneal-12471" target="_blank" rel="noopener noreferrer">registračný záznam</a></li>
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
    'log_prefix' => 'add_apd-capd-remodelacia-srdca_article',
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
