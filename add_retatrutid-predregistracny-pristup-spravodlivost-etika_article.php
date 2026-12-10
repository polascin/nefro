<?php
/**
 * add_retatrutid-predregistracny-pristup-spravodlivost-etika_article.php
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
    'title'        => 'Kto dostane retatrutid? Predregistračný prístup, sivý trh a otázka spravodlivosti',
    'slug'         => 'retatrutid-predregistracny-pristup-spravodlivost-etika',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),
    'is_top'       => 0,
    'excerpt'      => 'Bioetici v komentári pre Medscape tvrdia, že prístup k neschválenému retatrutidu určuje skôr infraštruktúra a sociálne postavenie než klinická potreba. Čo je overené a čo z toho plynie pre nefrológa.',
    'content'      => <<<'HTML'
<p>Retatrutid ešte nie je registrovaný liek, a predsa sa okolo neho vytvoril trh. V USA ho výrobca od augusta 2026 poskytuje malému počtu pacientov cez program rozšíreného prístupu (expanded access) Úradu pre potraviny a liečivá (FDA), zároveň sa však pod jeho názvom predávajú produkty neznámeho zloženia cez telemedicínske služby a predajcov takzvaných výskumných peptidov. Julia S. Etkin a Andrew McFadyen, autori s bioetickým zameraním z Charité Universitätsmedizin Berlin a z The Hospital for Sick Children v Toronte, v komentári pre Medscape z 8. decembra 2026 tvrdia, že tieto dve cesty spolu triedia pacientov skôr podľa sociálneho postavenia než podľa klinickej potreby [1].</p>

<p>Komentár je etická argumentácia, nie štúdia. Pre nefrológa je napriek tomu dôležitý z dvoch dôvodov. Retatrutid má v štúdiách výrazný účinok na hmotnosť a prvé signály aj na albuminúriu, takže o neho budú žiadať aj pacienti s chronickou chorobou obličiek (CKD). A pacient, ktorý si liek zaobstará mimo zdravotníctva, prichádza do ambulancie s nežiaducimi účinkami, ktoré sa obličiek priamo týkajú. Tento článok oddeľuje to, čo je o retatrutide overené v primárnych zdrojoch, od interpretácie autorov komentára a od otázok, ktoré zatiaľ nikto nezodpovedal.</p>

<figure><a href="img/retatrutid-predregistracny-pristup-spravodlivost-etika.webp" target="_blank" rel="noopener noreferrer"><img src="img/retatrutid-predregistracny-pristup-spravodlivost-etika.webp" alt="Jedna zapečatená sklenená liekovka v úzkom lúči teplého svetla v pozadí a množstvo neoznačených liekoviek a striekačiek v chladnom tieni v popredí ako symbol nerovného prístupu k skúšanému lieku." width="1600" height="1000" loading="lazy" decoding="async"></a><figcaption>Ilustračná scéna: jedna liekovka v svetle a mnoho neoznačených v tieni. Nejde o snímku konkrétneho prípravku.</figcaption></figure>

<h2>Čo je retatrutid a čo o ňom vieme z klinických štúdií</h2>

<p>Retatrutid (LY3437943) je jedna molekula, ktorá aktivuje tri receptory: receptor glukózovo-dependentného inzulinotropného polypeptidu (GIP), receptor glukagónu podobného peptidu 1 (GLP-1) a receptor glukagónu. Podáva sa podkožne raz týždenne. Oproti semaglutidu (agonista receptora GLP-1) a tirzepatidu (agonista receptorov GIP a GLP-1) pridáva glukagónovú zložku, od ktorej sa očakáva vyšší energetický výdaj a výraznejší účinok na pečeňový tuk.</p>

<p>V štúdii fázy 2 u 338 dospelých s obezitou bez diabetu klesla hmotnosť po 48 týždňoch pri dávke 12 mg v priemere o 24,2 % oproti 2,1 % pri placebe. Najčastejšie nežiaduce účinky boli gastrointestinálne, závislé od dávky a zmiernené nižšou úvodnou dávkou; srdcová frekvencia sa zvyšovala v závislosti od dávky s vrcholom v 24. týždni [2].</p>

<p>Na jeseň 2026 vyšli výsledky programu fázy 3 TRIUMPH:</p>

<ul>
<li><strong>TRIUMPH-1</strong> zaradil 2 339 dospelých s obezitou bez diabetu na 80 týždňov. Hmotnosť klesla o 17,6 % (4 mg), 23,7 % (9 mg) a 25,0 % (12 mg) oproti 3,9 % pri placebe; rozdiel oproti placebu bol 19,8 a 21,0 percentuálneho bodu pre dávky 9 a 12 mg (p &lt; 0,001). Najčastejšie nežiaduce udalosti boli gastrointestinálne [3].</li>
<li><strong>TRIUMPH-2</strong> zaradil 1 152 dospelých s obezitou a diabetes mellitus 2. typu. Po 80 týždňoch bol pokles hmotnosti 11,9 %, 16,8 % a 18,8 % oproti 5,1 % pri placebe; rozdiel pri dávke 12 mg bol 13,8 percentuálneho bodu (95 % CI 11,8 až 15,8). Liečbu pre nežiaduce udalosti alebo úmrtie trvalo ukončilo 12 % pacientov pri dávke 9 mg a 8 % pri 12 mg oproti 5 % pri placebe. Častejšia bola hypotenzia (6 % pri 12 mg oproti menej ako 1 %) a dyzestézia (7 % oproti 1 %) [4].</li>
<li>Vnorené štúdie ukázali zmiernenie bolesti kolena pri osteoartróze (index WOMAC) [5] a pokles apnoicko-hypopnoického indexu pri obštrukčnom spánkovom apnoe; v TRIUMPH-1-OSA o 21,9 až 24,4 udalosti za hodinu viac než pri placebe pri dávkach 9 a 12 mg [6].</li>
</ul>

<p>Všetky tieto štúdie financoval výrobca. Spoločnosť Eli Lilly v auguste 2026 uviedla, že má kompletný balík klinických údajov a žiadosť o registráciu (Biologics License Application) plánuje podať FDA v prvom štvrťroku 2027 [21]. Retatrutid teda v čase prípravy tohto článku nie je v USA schválený; podľa autorov komentára ho neschválil žiadny regulačný orgán [1]. Výsledky o tvrdých kardiovaskulárnych a obličkových ukazovateľoch zatiaľ nie sú k dispozícii.</p>

<h2>Retatrutid a obličky: signál, nie dôkaz</h2>

<p>Nefrologický záujem stojí zatiaľ na jednej post hoc analýze dvoch štúdií fázy 2. Heerspink a spolupracovníci hodnotili 281 pacientov s diabetom 2. typu a 338 pacientov s nadváhou alebo obezitou bez diabetu, všetkých s odhadovanou glomerulovou filtráciou (eGFR) aspoň 45 ml/min/1,73 m². U pacientov s diabetom znížil retatrutid 12 mg po 36 týždňoch pomer albumínu a kreatinínu v moči (ACR) o 37,0 % oproti placebu (95 % CI 7,0 až 57,3); eGFR sa nezmenila. U pacientov s obezitou bez diabetu klesol ACR po 48 týždňoch pri dávkach 8 a 12 mg o 28,0 % a 31,5 % a eGFR vypočítaná z kreatinínu vzrástla o 5,3 a 8,5 ml/min/1,73 m²; podobný vzostup ukázala eGFR z cystatínu C aj kombinovaná rovnica [7].</p>

<p>Výklad má jasné hranice. Východisková eGFR bola okolo 90 ml/min/1,73 m² a medián ACR 13 mg/g pri diabete a 7 mg/g pri obezite, takže išlo väčšinou o ľudí s normoalbuminúriou a absolútny pokles albuminúrie bol podľa samotných autorov malý [7]. Vzostup eGFR po výraznom úbytku hmotnosti môže odrážať hemodynamickú zmenu aj zmenu objemu tela, na ktorý sa filtrácia indexuje; zo samotnej eGFR sa nedá usudzovať na ochranu obličiek. Preto beží mechanistická štúdia fázy 2b TRANSCEND-CKD so 146 pacientmi s nadváhou alebo obezitou a eGFR od 25 do 75 ml/min/1,73 m², ktorá meria glomerulovú filtráciu klírensom iohexolu a obličkovú hemodynamiku magnetickou rezonanciou [8]. Otázku tvrdých kardiovaskulárnych a obličkových výsledkov má zodpovedať štúdia TRIUMPH-Outcomes (NCT06383390) [8].</p>

<p>Pre porovnanie: pri agonistoch receptora GLP-1 už tvrdé údaje existujú. V štúdii FLOW znížil semaglutid u 3 533 pacientov s diabetom 2. typu a CKD riziko kompozitného obličkového ukazovateľa o 24 % (HR 0,76; 95 % CI 0,66 až 0,88) [9]. V štúdii SELECT u ľudí s obezitou a kardiovaskulárnym ochorením bez diabetu znížil riziko závažných kardiovaskulárnych príhod (HR 0,80; 95 % CI 0,72 až 0,90) [10]. Extrapolácia týchto výsledkov na retatrutid je hypotéza: glukagónová zložka má vlastné hemodynamické a metabolické účinky a v štúdiách fázy 2 sa pri nej zvyšovala srdcová frekvencia [2].</p>

<h2>Rozšírený prístup v USA: ako je program nastavený</h2>

<p>Rozšírený prístup, v slovenskej terminológii najbližšie terapeutické použitie neregistrovaného lieku, je podľa FDA cesta pre pacienta so závažným alebo bezprostredne život ohrozujúcim ochorením, pre ktorého nie je dostupná porovnateľná alebo uspokojivá alternatíva. Podmienkou je, že potenciálny prínos ospravedlní riziko a poskytnutie lieku nenaruší klinické skúšania potrebné na jeho registráciu [11]. Komentár pripomína, že dnešný rámec vyrástol z tlaku pacientov s HIV/AIDS v osemdesiatych a deväťdesiatych rokoch a dnes sa uplatňuje najmä v onkológii a pri zriedkavých chorobách [1].</p>

<p>Program pre retatrutid je úzky. Registračný záznam NCT07629401 bol prvýkrát zverejnený 5. júna 2026 [12] a podľa AJMC výrobca otvorenie programu oznámil 3. augusta 2026 [14]. Podmienky zverejnené v registri aj na stránke výrobcu [12, 13]:</p>

<ul>
<li>vek aspoň 18 rokov,</li>
<li>refraktérna obezita s indexom telesnej hmotnosti (BMI) aspoň 35 kg/m² napriek dodržiavanej a tolerovanej liečbe najvyššou dostupnou dávkou lieku na dlhodobú liečbu obezity,</li>
<li>aspoň dve závažné alebo život ohrozujúce komplikácie obezity, ktoré sa liečia podľa štandardu,</li>
<li>nemožnosť zaradenia do prebiehajúceho klinického skúšania retatrutidu alebo porovnateľného lieku,</li>
<li>prediskutovanie všetkých štandardných možností vrátane bariatrickej chirurgie formou zdieľaného rozhodovania.</li>
</ul>

<p>Liek je bezplatný, ale administratívna záťaž leží na lekárovi. Ten sa stáva zadávateľom (sponzorom) individuálnej žiadosti o povolenie na použitie skúšaného lieku (investigational new drug, IND), musí získať súhlas inštitucionálnej etickej komisie (institutional review board, IRB), zabezpečiť príjem, uchovávanie pri kontrolovanej teplote, výdaj a vrátenie lieku a hlásiť nežiaduce udalosti aj záverečnú správu. Priama zásielka pacientovi nie je možná [13].</p>

<p>Program vznikol po jednotlivom prípade. Podľa správy AJMC, ktorá preberá zistenia agentúry STAT, výrobca v apríli 2026 poskytol retatrutid 79-ročnému pacientovi s refraktérnou obezitou, obštrukčným spánkovým apnoe a pľúcnou hypertenziou na žiadosť vedúceho lekára z amerických Národných inštitútov zdravia (NIH). Viacerí lekári, ktorí žiadali o prístup pre vlastných pacientov, podľa tej istej správy týždne nedostali vecnú odpoveď [14]. Ide o novinárske zistenia, nie o overený záznam.</p>

<h2>Argument autorov: spravodlivosť rozdeľovania</h2>

<p>Etkin a McFadyen nespochybňujú samotnú existenciu rozšíreného prístupu. Ich výhrada je distributívna: kto sa k lieku dostane, závisí od infraštruktúry a známostí, nie od potreby. Argumentáciu možno zhrnúť do štyroch bodov [1].</p>

<p><strong>Prístup kopíruje infraštruktúru.</strong> Komunitné praxe síce môžu využiť nezávislé etické komisie, no zriedka majú personál na prípravu žiadosti, komunikáciu s výrobcom a plnenie ohlasovacích povinností. Program je preto v praxi dostupný najmä v akademických centrách. Prípad pacienta odporučeného lekárom z NIH podľa autorov naznačuje, že blízkosť k odborníkom zvýhodňuje dobre prepojených pacientov.</p>

<p><strong>Rozšírený prístup neprináša poznanie.</strong> Väčšina žiadostí prebieha ako samostatné individuálne IND na rôznych pracoviskách, bez kontrolnej skupiny, bez spoločného protokolu a s hlásením obmedzeným na bezpečnostné udalosti. Výsledky sa takmer nikdy nezlučujú ani neanalyzujú. Autori to formulujú ostro: rozšírený prístup sa od sivého trhu líši zaručenou kvalitou lieku a regulačným dohľadom, ale podobá sa mu v tom, že sprístupňuje neschválený liek a takmer nič nepridáva k poznaniu, či účinkuje.</p>

<p><strong>Dopyt vytvára marketing a stigma, krytie ho neuspokojí.</strong> V USA je priama reklama liekov na predpis spotrebiteľom legálna a pri registrovaných agonistoch GLP-1 veľmi intenzívna. Medicare má zo zákona zakázané hradiť lieky používané výlučne na chudnutie; Medicaid ich hradiť smie, ale nemusí [18]. Dočasný program Medicare GLP-1 Bridge hradí vybrané agonisty GLP-1 od 1. júla 2026 a podľa KFF potrvá do konca roka 2027 [18, 19]. Autori argumentujú aj stigmou: podľa prieskumu vo Veľkej Británii dve tretiny používateľov liečbu pred okolím tají a ženy čelia odsudzovaniu častejšie než muži [20]. Ide však o prieskum, ktorý zadala internetová lekáreň, a jeho metodika nie je publikovaná v recenzovanom časopise, preto má tento údaj len ilustračnú hodnotu.</p>

<p><strong>Výrobca je strážca aj budúci príjemca.</strong> Výsledkom je podľa autorov dvojúrovňový systém, v ktorom o prístupe rozhoduje spoločnosť, ktorá z budúceho predaja bude profitovať. Autori hovoria o štrukturálnom konflikte záujmov bez ohľadu na úmysly spoločnosti [1].</p>

<h2>Sivý trh: čo je doložené</h2>

<p>Že retatrutid koluje mimo klinických skúšaní, nie je len tvrdenie komentára. FDA v septembri 2025 v upozorňujúcom liste internetovému predajcovi označila ponúkané prípravky s retatrutidom za neschválené nové lieky a nesprávne označené lieky podľa federálneho zákona o potravinách, liekoch a kozmetike [16]. Vo svojom prehľade k neschváleným agonistom GLP-1 FDA uvádza, že prípravky označené „na výskumné účely“ alebo „nie na humánne použitie“ sa predávajú priamo spotrebiteľom aj s návodom na dávkovanie a že úrad dostal hlásenia nežiaducich udalostí vrátane úmrtí u ľudí, ktorí takéto prípravky s retatrutidom použili [15]. Z týchto hlásení sa nedá určiť príčinná súvislosť ani to, čo prípravky skutočne obsahovali.</p>

<p>Pre internistu a nefrológa je poučná kazuistika z augusta 2026. Muž v polovici štvrtej dekády s dlhoročným diabetom 1. typu si podal prípravok kúpený na internete ako retatrutid. Nasledovalo ťažké vracanie, hnačka, hyperglykémia, ketonémia až 4,3 mmol/l a akútne poškodenie obličiek; vyžadoval intravenózny inzulín a tekutiny a počas zotavovania opakovane hypoglykemizoval. V stolici sa našla <em>Shigella flexneri</em>, takže podiel infekcie a prípravku na priebehu nemožno oddeliť [17]. Kazuistika nedokazuje kauzalitu, ale ukazuje mechanizmus, ktorý nefrológ pozná: gastrointestinálne straty, vynechaný inzulín a dehydratácia sú priama cesta k prerenálnemu poškodeniu obličiek.</p>

<p>Komentár upozorňuje aj na riziko pre samotný vývoj lieku. Ak sa zlúčenina šíri v populácii, ktorá je predmetom skúšania, a jej použitie sa nehlási, môže sa narušiť dôkazová základňa potrebná na registráciu [1]. Ide o logickú úvahu autorov; údaje o tom, či k tomu v štúdiách TRIUMPH došlo, nie sú známe.</p>

<h2>Pohľad zo Slovenska</h2>

<p>Americké reálie (Medicare, Medicaid, priama reklama liekov spotrebiteľom) sa na Slovensko nedajú preniesť priamo. Otázka spravodlivého prístupu k neregistrovanému lieku však má aj tu svoj právny rámec. Podľa § 46 ods. 3 zákona č. 362/2011 Z. z. o liekoch a zdravotníckych pomôckach možno povoliť terapeutické použitie lieku pre jedného pacienta alebo skupinu pacientov pri ohrození života alebo pri riziku závažného zhoršenia zdravotného stavu, okrem iného pri skúšanom lieku pre pacienta po skončení jeho účasti v klinickom skúšaní, ak liek poskytuje zadávateľ bezodplatne (písm. c), alebo pri skúšanom lieku, ktorý je predmetom žiadosti o registráciu, pre pacienta, ktorý v klinickom skúšaní nebol (písm. d). Povolenie vydáva Ministerstvo zdravotníctva SR na žiadosť poskytovateľa zdravotnej starostlivosti, ak nie je dostupný porovnateľný registrovaný liek, a vyžaduje sa predchádzajúci písomný súhlas pacienta (§ 46 ods. 4). Zákon pozná aj liečebný program podľa § 46a [22].</p>

<p>Z textu zákona vyplýva, že podmienkou písmena d) je podaná žiadosť o registráciu. Či a kedy výrobca požiada o registráciu retatrutidu v Európskej únii, sme v čase prípravy článku vo verejne dostupných zdrojoch neoverili. Slovenská úprava teda obsahuje iné vstupné podmienky než americký rozšírený prístup a otázka „ohrozenia života alebo rizika závažného zhoršenia zdravotného stavu“ pri obezite bude predmetom individuálneho posúdenia. Distributívna námietka autorov komentára však platí aj tu: žiadosť pripravuje poskytovateľ, ktorý na to má kapacitu.</p>

<h2>Čo z toho vyplýva pre nefrologickú prax</h2>

<p>Nasledujúce body nie sú odporúčaním odbornej spoločnosti. Ide o praktické dôsledky odvodené z uvedených zdrojov.</p>

<ul>
<li><strong>Pýtať sa aktívne.</strong> Pri nevysvetliteľnom akútnom poškodení obličiek, náhlej zmene hmotnosti, hypotenzii alebo dekompenzácii diabetu sa oplatí cielene pýtať aj na prípravky kúpené mimo lekárne. Kazuistika aj FDA opisujú predaj s označením „na výskumné účely“, ktoré pacient nemusí považovať za liek [15, 17].</li>
<li><strong>Bez súdenia.</strong> Ak je stigma jedným z motívov utajovania liečby, odsudzujúca reakcia lekára môže viesť k tomu, že pacient prestane o liečbe hovoriť. Konkrétne údaje o tom, ako stigma ovplyvňuje výpovede pacientov, sú však slabé (pozri vyššie).</li>
<li><strong>Dokumentovať a hlásiť.</strong> Podozrenie na nežiaduci účinok neregistrovaného prípravku patrí do zdravotnej dokumentácie a do hlásenia nežiaducich účinkov Štátnemu ústavu pre kontrolu liečiv. Hlásenia z praxe sú jediný spôsob, ako sa signál dostane k regulátorovi.</li>
<li><strong>Nevzťahovať výsledky štúdií na prípravky zo sivého trhu.</strong> Účinnosť a bezpečnosť zo štúdií TRIUMPH platia pre skúšaný liek s overeným zložením, dávkou a postupnou titráciou. Pri prípravku neznámeho pôvodu nie je zaručené nič z toho [15].</li>
<li><strong>Osobitné skupiny bez údajov.</strong> Pacienti liečení dialýzou a pacienti po transplantácii obličky v publikovaných štúdiách retatrutidu chýbajú; TRANSCEND-CKD zaraďuje eGFR od 25 do 75 ml/min/1,73 m² [8]. O dávkovaní, bezpečnosti a interakciách v týchto skupinách preto nevieme nič overené.</li>
</ul>

<h2>Hranice komentára a otvorené otázky</h2>

<p>Komentár Etkin a McFadyen je normatívny text. Neprináša nové údaje, ale výklad. Jeho opisná časť sa opiera o kombináciu primárnych zdrojov (FDA, register štúdií, stránka výrobcu) a novinárskych správ; tvrdenie o zvýhodnení dobre prepojených pacientov stojí na jednom medializovanom prípade. Údaj o stigme pochádza z komerčného prieskumu. Autori nedokladajú, aký je skutočný rozsah sivého trhu s retatrutidom ani koľko pacientov program rozšíreného prístupu doteraz zaradil. Komentár je prvou z dvoch častí; druhá má rozobrať, ako by mal vyzerať eticky obhájiteľný model predregistračného prístupu [1].</p>

<p>Otvorené zostávajú klinické otázky, ktoré nefrológa zaujímajú najviac: či zníženie albuminúrie pri retatrutide prinesie aj spomalenie progresie CKD, aký je dlhodobý bezpečnostný profil glukagónovej zložky, ako liek pôsobí pri pokročilej CKD, na dialýze a po transplantácii. Kým štúdie TRANSCEND-CKD a TRIUMPH-Outcomes neprinesú výsledky, je retatrutid pre nefrológa liekom s veľmi výrazným účinkom na hmotnosť, ale s nepreukázaným účinkom na obličky.</p>

<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=retatrutid-expanded-access-lekar-pacient-bariery">Retatrutid a bariéry procesu expanded access v praxi</a></li>
<li><a href="article.php?slug=retatrutid-mimo-schvalenia-neregulovane-pouzivanie">Retatrutid mimo schválenia: keď experimentálny liek predbehne reguláciu</a></li>
<li><a href="article.php?slug=retatrutid-sivy-trh-chudnutie-kardiovaskularne-symptomy">„Sivý trh“ s retatrutidom a kardiovaskulárne symptómy</a></li>
<li><a href="article.php?slug=stigma-glp1-komunikacia-s-pacientom-nefrologia">Stigma okolo liečby GLP-1</a></li>
</ul>

<p><em>Poznámka k dôkazom: Hlavný zdroj je etický komentár (názor autorov). Údaje o účinnosti a bezpečnosti retatrutidu pochádzajú z randomizovaných štúdií financovaných výrobcom, obličkové údaje z post hoc analýzy štúdií fázy 2. Údaje o priebehu programu rozšíreného prístupu pochádzajú čiastočne z novinárskych správ. Článok neodporúča použitie retatrutidu mimo klinického skúšania alebo povoleného terapeutického použitia.</em></p>

<hr>

<h3>Zdroje</h3>
<ol class="references">
<li><em><strong>Zdroj:</strong> Etkin JS, McFadyen A. Who Gets to Access Retatrutide? The Ethics of an Emerging Market. Medscape Gastroenterology, 8. 12. 2026. <a href="https://www.medscape.com/viewarticle/who-gets-access-retatrutide-ethics-emerging-market-2026a1001afa" target="_blank" rel="noopener noreferrer">Medscape</a>.</em></li>
<li><em>Jastreboff AM, Kaplan LM, Frías JP, Wu Q, Du Y, Gurbuz S, Coskun T, Haupt A, Milicevic Z, Hartman ML. Triple-Hormone-Receptor Agonist Retatrutide for Obesity: A Phase 2 Trial. N Engl J Med. 2023;389(6):514-526. DOI: <a href="https://doi.org/10.1056/NEJMoa2301972" target="_blank" rel="noopener noreferrer">10.1056/NEJMoa2301972</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/37366315/" target="_blank" rel="noopener noreferrer">PubMed 37366315</a>.</em></li>
<li><em>Jastreboff AM, Kaplan LM, Davies MJ, Wilding JPH, Ahmad NN, Murray M, Du Y, Makarova N, Giblin K, Schloot NC, Wang Y. Retatrutide, a Triple Hormone Receptor Agonist, for Treatment of Obesity. N Engl J Med. 2026;395(18):1781-1793. DOI: <a href="https://doi.org/10.1056/NEJMoa2604169" target="_blank" rel="noopener noreferrer">10.1056/NEJMoa2604169</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/42814954/" target="_blank" rel="noopener noreferrer">PubMed 42814954</a>.</em></li>
<li><em>Bellido V, le Roux CW, Ekinci EI, Bjornstad P, Frias JP, Giblin K, Eyde S, Park SY, Ferro J, Johnson C, Taylor A. Retatrutide in adults with obesity and type 2 diabetes (TRIUMPH-2): a double-blind, parallel-group, randomised, placebo-controlled, phase 3 trial. Lancet. 2026;408(10563):1455-1472. DOI: <a href="https://doi.org/10.1016/S0140-6736(26)01861-1" target="_blank" rel="noopener noreferrer">10.1016/S0140-6736(26)01861-1</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/42810372/" target="_blank" rel="noopener noreferrer">PubMed 42810372</a>.</em></li>
<li><em>Schnitzer TJ, Hunter DJ, Conaghan PG, Sharma AM, Pedersen SD, Chen K, Park SY, Makarova N, Giblin K, Forrester T. Retatrutide Once Weekly in Adults with Knee Osteoarthritis Pain and Obesity. N Engl J Med. 2026, online pred tlačou. DOI: <a href="https://doi.org/10.1056/NEJMoa2610676" target="_blank" rel="noopener noreferrer">10.1056/NEJMoa2610676</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/43001755/" target="_blank" rel="noopener noreferrer">PubMed 43001755</a>.</em></li>
<li><em>Grunstein RR, Somers VK, Azarbarzin A, Malhotra A, Sands SA, Lucey BP, Allen SE, Giblin K, Falcon BL, Park SY, Lou J, Krueger K. Retatrutide Once Weekly for Treatment of Obstructive Sleep Apnea. N Engl J Med. 2026, online pred tlačou. DOI: <a href="https://doi.org/10.1056/NEJMoa2611477" target="_blank" rel="noopener noreferrer">10.1056/NEJMoa2611477</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/42904878/" target="_blank" rel="noopener noreferrer">PubMed 42904878</a>.</em></li>
<li><em>Heerspink HJL, Lu Z, Du Y, Duffin KL, Coskun T, Haupt A, Hartman ML. The Effect of Retatrutide on Kidney Parameters in Participants With Type 2 Diabetes Mellitus and/or Obesity. Kidney Int Rep. 2025;10(6):1980-1992. DOI: <a href="https://doi.org/10.1016/j.ekir.2025.03.049" target="_blank" rel="noopener noreferrer">10.1016/j.ekir.2025.03.049</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/40630318/" target="_blank" rel="noopener noreferrer">PubMed 40630318</a>.</em></li>
<li><em>Heerspink HJL, van Raalte DH, Bjornstad P, Bunck MC, Wu P, Tunali I, Milicevic Z, Koeneman L. Rationale, design and baseline characteristics of the TRANSCEND-CKD trial of retatrutide in patients with chronic kidney disease. Nephrol Dial Transplant. 2026;41(6):1058-1068. DOI: <a href="https://doi.org/10.1093/ndt/gfaf230" target="_blank" rel="noopener noreferrer">10.1093/ndt/gfaf230</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/41160422/" target="_blank" rel="noopener noreferrer">PubMed 41160422</a>.</em></li>
<li><em>Perkovic V, Tuttle KR, Rossing P, Mahaffey KW, Mann JFE, Bakris G, Baeres FMM, Idorn T, Bosch-Traberg H, Lausvig NL, Pratley R. Effects of Semaglutide on Chronic Kidney Disease in Patients with Type 2 Diabetes. N Engl J Med. 2024;391(2):109-121. DOI: <a href="https://doi.org/10.1056/NEJMoa2403347" target="_blank" rel="noopener noreferrer">10.1056/NEJMoa2403347</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/38785209/" target="_blank" rel="noopener noreferrer">PubMed 38785209</a>.</em></li>
<li><em>Lincoff AM, Brown-Frandsen K, Colhoun HM, Deanfield J, Emerson SS, Esbjerg S, Hardt-Lindberg S, Hovingh GK, Kahn SE, Kushner RF, Lingvay I, Oral TK, Michelsen MM, Plutzky J, Tornøe CW, Ryan DH. Semaglutide and Cardiovascular Outcomes in Obesity without Diabetes. N Engl J Med. 2023;389(24):2221-2232. DOI: <a href="https://doi.org/10.1056/NEJMoa2307563" target="_blank" rel="noopener noreferrer">10.1056/NEJMoa2307563</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/37952131/" target="_blank" rel="noopener noreferrer">PubMed 37952131</a>.</em></li>
<li><em>U.S. Food and Drug Administration. Expanded Access. <a href="https://www.fda.gov/news-events/public-health-focus/expanded-access" target="_blank" rel="noopener noreferrer">fda.gov</a>.</em></li>
<li><em>Eli Lilly and Company. Pre-approval Expanded Access of Retatrutide (LY3437943). ClinicalTrials.gov NCT07629401. <a href="https://clinicaltrials.gov/study/NCT07629401" target="_blank" rel="noopener noreferrer">ClinicalTrials.gov</a>.</em></li>
<li><em>Lilly Medical. What are the details of the expanded access program for retatrutide? <a href="https://medical.lilly.com/us/products/answers/is-there-an-expanded-access-program-for-retatrutide-416668" target="_blank" rel="noopener noreferrer">medical.lilly.com</a>.</em></li>
<li><em>Lilly Expands Retatrutide Access Amid Doctor Pushback. AJMC, 2026. <a href="https://www.ajmc.com/view/lilly-expands-retatrutide-access-amid-doctor-pushback" target="_blank" rel="noopener noreferrer">ajmc.com</a>.</em></li>
<li><em>U.S. Food and Drug Administration. FDA’s Concerns with Unapproved GLP-1 Drugs Used for Weight Loss. <a href="https://www.fda.gov/drugs/drug-alerts-and-statements/fdas-concerns-unapproved-glp-1-drugs-used-weight-loss" target="_blank" rel="noopener noreferrer">fda.gov</a>.</em></li>
<li><em>U.S. Food and Drug Administration. Warning Letter: ASN Labs, 9. 9. 2025. <a href="https://www.fda.gov/inspections-compliance-enforcement-and-criminal-investigations/warning-letters/asn-labs-09092025" target="_blank" rel="noopener noreferrer">fda.gov</a>.</em></li>
<li><em>Branine N. Online-Sourced Retatrutide Complicating Impending Diabetic Ketoacidosis in a Patient With Type 1 Diabetes and Concurrent Shigella Gastroenteritis. Cureus. 2026;18(8):e115260. DOI: <a href="https://doi.org/10.7759/cureus.115260" target="_blank" rel="noopener noreferrer">10.7759/cureus.115260</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/42669023/" target="_blank" rel="noopener noreferrer">PubMed 42669023</a>.</em></li>
<li><em>KFF. What to Know About the BALANCE Model for GLP-1s in Medicare and Medicaid and the Medicare GLP-1 Bridge (aktualizované 11. 5. 2026). <a href="https://www.kff.org/medicare/what-to-know-about-the-balance-model-for-glp-1s-in-medicare-and-medicaid/" target="_blank" rel="noopener noreferrer">kff.org</a>.</em></li>
<li><em>Medicare.gov. Weight loss drugs (Medicare GLP-1 Bridge). <a href="https://www.medicare.gov/coverage/weight-loss-drugs" target="_blank" rel="noopener noreferrer">medicare.gov</a>.</em></li>
<li><em>Two-Thirds of Weight Loss Drug Users Treat in Secret. EMJ, 2026 (sekundárna správa o prieskume Simple Online Pharmacy). <a href="https://www.emjreviews.com/general-healthcare/news/two-thirds-of-weight-loss-drug-users-treat-in-secret/" target="_blank" rel="noopener noreferrer">emjreviews.com</a>.</em></li>
<li><em>Eli Lilly and Company. Lilly reports second-quarter 2026 financial results (príloha 99.1 k formuláru 8-K, 5. 8. 2026). <a href="https://www.sec.gov/Archives/edgar/data/59478/000005947826000077/q226lillysalesandearningsp.htm" target="_blank" rel="noopener noreferrer">sec.gov</a>.</em></li>
<li><em>Zákon č. 362/2011 Z. z. o liekoch a zdravotníckych pomôckach a o zmene a doplnení niektorých zákonov, § 46 a § 46a, v znení účinnom od 1. 11. 2026. <a href="https://www.slov-lex.sk/ezbierky/pravne-predpisy/SK/ZZ/2011/362/20261101" target="_blank" rel="noopener noreferrer">Slov-Lex</a>.</em></li>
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
    'log_prefix' => 'add_retatrutid-predregistracny-pristup-spravodlivost-etika_article',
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
