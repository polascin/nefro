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
    'title'        => 'Kolchicín nezabránil perioperačnému akútnemu poškodeniu obličiek: obličková podštúdia COP-AF',
    'slug'         => 'kolchicin-perioperacne-akutne-poskodenie-obliciek-cop-af',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'V podštúdii randomizovanej štúdie COP-AF s 2 947 pacientmi po hrudníkovej operácii kolchicín nezmenil riziko akútneho poškodenia obličiek (4,7 % oproti 4,4 %; RR 1,07).',
    'content'      => <<<'HTML'
<p>Kolchicín v dávke 0,5 mg dvakrát denne počas 10 dní neznížil riziko akútneho poškodenia obličiek (AKI) po veľkej nekardiálnej hrudníkovej operácii. V predšpecifikovanej obličkovej podštúdii randomizovanej, placebom kontrolovanej štúdie COP-AF s 2 947 pacientmi vzniklo AKI u 4,7 % pacientov s kolchicínom a u 4,4 % s placebom, relatívne riziko (RR) 1,07 s 95 % intervalom spoľahlivosti (IS) 0,76 až 1,50. Výsledok platí pre populáciu prevažne so zachovanou funkciou obličiek (priemerná odhadovaná glomerulová filtrácia, eGFR, 83 ml/min/1,73 m²), bez pacientov s eGFR pod 30 ml/min/1,73 m² a bez možnosti spoľahlivo posúdiť AKI liečené dialýzou. [1]</p>
<p>Práca, publikovaná v januárovom čísle American Journal of Kidney Diseases (AJKD), je ďalším v rade dôkladne vykonaných perioperačných štúdií, ktoré otestovali biologicky zdôvodnenú intervenciu a prínos pre obličky nenašli. Redakcia ju doplnila editoriálom autorov T. C. Lew, D. Palamuthusingam a M. S. Y. Ng s názvom „Colchicine for Acute Kidney Injury Prevention? The Jury Is Out“, teda s tým, že otázka zostáva otvorená. [2] Plný text editoriálu nebol pri príprave tohto článku dostupný, preto jeho argumenty neuvádzame a ďalší rozbor vychádza z primárnych prác.</p>
<p>Pre nefrológa a internistu má výsledok dva praktické rozmery. Prvý je jednoznačný: kolchicín nie je nástroj na prevenciu perioperačného AKI. Druhý je jemnejší: kolchicín sa čoraz viac používa ako dlhodobá protizápalová liečba v kardiológii, pričom jeho bezpečnosť pri chronickej chorobe obličiek (CKD), dialýze a liekových interakciách zostáva pre nefrologickú prax podstatnejšia než jeho neutrálny účinok na perioperačný kreatinín.</p>
<figure>
<a href="img/kolchicin-perioperacne-akutne-poskodenie-obliciek-cop-af.webp" rel="noopener noreferrer" target="_blank"><img src="img/kolchicin-perioperacne-akutne-poskodenie-obliciek-cop-af.webp" alt="Ilustračná scéna: priesvitná oblička a kvety jesienky jesennej pred tlmeným obrysom hrudníka a pľúc." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná poloschematická scéna k téme kolchicínu a perioperačného poškodenia obličiek. Nejde o snímku konkrétneho pacienta ani lieku.</figcaption>
</figure>
<h2>Perioperačné AKI ako cieľ prevencie</h2>
<p>Pooperačné AKI je častá komplikácia veľkých operácií. Konsenzus Acute Disease Quality Initiative a PeriOperative Quality Initiative (ADQI a POQI) z roku 2021 zdôrazňuje, že je silne spojené nielen s krátkodobými chirurgickými komplikáciami, ale aj s neskorším rozvojom CKD, kardiovaskulárnymi príhodami a úmrtím. Rizikovými faktormi sú najmä vyšší vek, CKD a diabetes mellitus. Prevencia podľa konsenzu stojí na identifikácii vysokého východiskového rizika, monitorovaní a obmedzení nefrotoxických vplyvov, liečba na balíku opatrení, ktoré majú zabrániť sekundárnemu poškodeniu obličiek. Konsenzus odporúča definovať pooperačné AKI ako AKI podľa kritérií KDIGO vzniknuté do 7 dní od operácie. [3]</p>
<p>Odporúčania KDIGO pre AKI z roku 2012 definujú AKI ako vzostup sérového kreatinínu o ≥ 0,3 mg/dl (≥ 26,5 µmol/l) do 48 hodín, vzostup na ≥ 1,5-násobok východiskovej hodnoty, o ktorom je známe alebo sa predpokladá, že nastal v predchádzajúcich 7 dňoch, alebo diurézu pod 0,5 ml/kg/h počas 6 hodín. [4] Farmakologická prevencia AKI v nich má prevažne negatívnu podobu: odporúčajú nepoužívať nízku dávku dopamínu, rekombinantný IGF-1, navrhujú nepoužívať fenoldopam, atriový natriuretický peptid ani N-acetylcysteín na prevenciu AKI u kriticky chorých s hypotenziou. Protizápalovú liečbu ako preventívnu stratégiu odporúčania nehodnotia. [4]</p>
<p>Biologické zdôvodnenie protizápalového prístupu uvádzajú autori v protokole podštúdie: operačný stres a ischemicko-reperfúzne poškodenie spúšťajú v obličke zápalovú odpoveď, ktorá sa podieľa na náhlom poklese jej funkcie. Kolchicín inhibuje migráciu leukocytov, väzbou na beta-tubulín narúša funkciu mikrotubulov a znižuje uvoľňovanie prozápalových cytokínov. Schéma v protokole zahŕňa aj inhibíciu inflamazómu NLRP3. [5] Ide o hypotézu postavenú na mechanizme a na prospechu kolchicínu v iných indikáciách. Autori protokolu označili túto hypotézu za neoverenú a výslovne uvádzajú, že dlhodobé podávanie nízkej dávky kolchicínu nemalo preukázaný priaznivý účinok na funkciu obličiek. [5]</p>
<h2>Kolchicín v kardiológii: od prospechu k neistote</h2>
<p>Záujem o kolchicín ako protizápalovú liečbu aterosklerózy vychádza z dvoch veľkých randomizovaných štúdií. V štúdii COLCOT dostávalo 4 745 pacientov do 30 dní po infarkte myokardu kolchicín 0,5 mg denne alebo placebo. Pri mediáne sledovania 22,6 mesiaca sa primárny zložený ukazovateľ vyskytol u 5,5 % pacientov s kolchicínom a 7,1 % s placebom (pomer rizík, HR, 0,77; 95 % IS 0,61 až 0,96). Pneumónia ako závažná nežiaduca udalosť bola s kolchicínom častejšia (0,9 % oproti 0,4 %). [6] V štúdii LoDoCo2 s 5 522 pacientmi s chronickou koronárnou chorobou a mediánom sledovania 28,6 mesiaca bol výskyt primárneho ukazovateľa 6,8 % oproti 9,6 % (HR 0,69; 95 % IS 0,57 až 0,83). Úmrtnosť z nekardiovaskulárnych príčin bola s kolchicínom numericky vyššia (HR 1,51; 95 % IS 0,99 až 2,31). [7]</p>
<p>Obraz skomplikovala štúdia CLEAR SYNERGY. U 7 062 pacientov po infarkte myokardu sa pri mediáne sledovania 3 roky primárny ukazovateľ vyskytol u 9,1 % s kolchicínom a 9,3 % s placebom (HR 0,99; 95 % IS 0,85 až 1,16), hoci C-reaktívny proteín bol po 3 mesiacoch s kolchicínom nižší. Hnačka bola s kolchicínom častejšia (10,2 % oproti 6,6 %). [8] Kolchicín teda znižuje C-reaktívny proteín, jeho klinický prínos však nie je rovnaký vo všetkých populáciách. Pre túto tému je dôležité, že nijaká z týchto štúdií nebola navrhnutá na hodnotenie obličkových výsledkov.</p>
<p>Údaje o vplyve dlhodobého kolchicínu na obličky sú obmedzené. V podštúdii LoDoCo2 s 1 776 účastníkmi a mediánom expozície 32,7 mesiaca kolchicín v porovnaní s placebom nebol spojený so zmenou kreatinínu ani močoviny v krvi. Bol spojený s miernym zvýšením alanínaminotransferázy (30 U/l oproti 26 U/l) a kreatínkinázy (123 U/l oproti 110 U/l). Stredne závažné až výrazné zvýšenie kreatínkinázy (viac ako 5 až 10-násobok hornej hranice normy) malo 6 pacientov (0,7 %) s kolchicínom a 2 (0,2 %) s placebom. [9] V tomto porovnaní vzoriek odobratých na konci štúdie teda dlhodobá nízka dávka nebola spojená so zhoršením ani so zlepšením funkcie obličiek.</p>
<h2>Štúdia COP-AF a jej obličková podštúdia</h2>
<p>COP-AF (Colchicine for the Prevention of Perioperative Atrial Fibrillation) bola randomizovaná, dvojito zaslepená štúdia v 45 centrách v 11 krajinách. V rokoch 2018 až 2023 zaradila 3 209 pacientov vo veku ≥ 55 rokov pred veľkou nekardiálnou hrudníkovou operáciou. Pacienti dostávali kolchicín 0,5 mg dvakrát denne alebo placebo, prvú dávku do 4 hodín pred operáciou, celkovo 10 dní. Zaslepení boli pacienti, zdravotníci, zberatelia údajov aj hodnotitelia výsledkov. Spoločnými primárnymi ukazovateľmi boli klinicky významná perioperačná fibrilácia predsiení a poškodenie myokardu po nekardiochirurgickej operácii (MINS) do 14 dní. [10]</p>
<p>Hlavná štúdia bola negatívna. Klinicky významná fibrilácia predsiení sa vyskytla u 6,4 % pacientov s kolchicínom a 7,5 % s placebom (HR 0,85; 95 % IS 0,65 až 1,10), MINS u 18,3 % oproti 20,3 % (HR 0,89; 95 % IS 0,76 až 1,05). Neinfekčná hnačka bola s kolchicínom výrazne častejšia (8,3 % oproti 2,4 %; HR 3,64; 95 % IS 2,54 až 5,22), väčšinou mala podľa autorov benígny priebeh. Zložený ukazovateľ sepsy alebo infekcie bol 6,4 % oproti 5,2 % (HR 1,24; 95 % IS 0,93 až 1,66). [10]</p>
<p>Obličková podštúdia bola vopred plánovaná a jej protokol autori publikovali v roku 2023, pred zverejnením výsledkov. [5] Vylučovacími kritériami boli fibrilácia predsiení v anamnéze, antiarytmická liečba a predoperačná eGFR pod 30 ml/min/1,73 m². [1] Sérový kreatinín sa meral pred randomizáciou a v 1., 2. a 3. pooperačný deň alebo do prepustenia. Diuréza sa nehodnotila, pretože mimo jednotky intenzívnej starostlivosti ju nemožno spoľahlivo merať. [5] Primárnym ukazovateľom bolo perioperačné AKI definované ako vzostup kreatinínu o ≥ 0,3 mg/dl do 48 hodín alebo o ≥ 50 % do 7 dní po operácii, teda kreatinínová časť kritérií KDIGO. [1, 4] Protokol plánoval osem alternatívnych definícií AKI a hodnotenie modifikácie účinku prítomnosťou CKD, definovanej ako eGFR pod 60 ml/min/1,73 m². [5]</p>
<p>Za zmienku stojí predpoklad, na ktorom stál výpočet veľkosti vzorky. Autori počítali s výskytom AKI 15 % v skupine s placebom; pri vzorke 3 000 pacientov by štúdia mala 85 % silu odhaliť 25 % relatívne zníženie rizika. V predchádzajúcich prácach sa výskyt AKI po hrudníkových operáciách pohyboval od 5 do 40 % podľa typu operácie a definície. [5] Autori tiež uviedli hypotézu, že absolútny prínos kolchicínu bude väčší u pacientov s CKD, ktorí majú najvyššie riziko AKI. [5]</p>
<h2>Výsledky</h2>
<p>Z 3 209 pacientov hlavnej štúdie bolo do podštúdie zaradených 2 947 (vlastný prepočet: 91,8 %), 1 476 v skupine s kolchicínom a 1 471 v skupine s placebom. Priemerný vek bol 68 rokov a priemerná eGFR 83 ml/min/1,73 m². [1]</p>
<div class="table-responsive" role="region" aria-label="Hlavné výsledky obličkovej podštúdie COP-AF" tabindex="0">
<table>
<thead>
<tr><th scope="col">Ukazovateľ</th><th scope="col">Kolchicín</th><th scope="col">Placebo</th><th scope="col">Účinok (95 % IS)</th></tr>
</thead>
<tbody>
<tr><td>Randomizovaní v podštúdii</td><td>1 476</td><td>1 471</td><td></td></tr>
<tr><td>Perioperačné AKI, počet (%)</td><td>67 (4,7 %)</td><td>63 (4,4 %)</td><td>RR 1,07 (0,76 až 1,50); p = 0,72</td></tr>
<tr><td>Rozdiel rizika AKI, celý súbor</td><td colspan="2"></td><td>0,3 percentuálneho bodu (−1,2 až 1,8)</td></tr>
<tr><td>Rozdiel rizika AKI, pacienti s CKD</td><td colspan="2"></td><td>−0,9 percentuálneho bodu</td></tr>
<tr><td>Rozdiel rizika AKI, pacienti bez CKD</td><td colspan="2"></td><td>0,5 percentuálneho bodu; p pre interakciu = 0,62</td></tr>
</tbody>
</table>
</div>
<p>Abstrakt neuvádza intervaly spoľahlivosti pre rozdiely v podskupinách ani počty pacientov s CKD. Podľa súhrnu autorov boli výsledky zhodné pri viacerých alternatívnych definíciách AKI aj u pacientov s CKD. [1] Percentá v abstrakte nezodpovedajú jednoduchému podielu počtu udalostí a počtu randomizovaných (67 z 1 476 je 4,5 %, 63 z 1 471 je 4,3 %; vlastný prepočet). Rozdiel pravdepodobne súvisí s menovateľom obmedzeným na pacientov s dostupnými pooperačnými hodnotami kreatinínu alebo s imputáciou chýbajúcich údajov, ktorú protokol plánoval. [5] Abstrakt to bližšie nešpecifikuje a na záver štúdie to nemá vplyv.</p>
<h2>Ako výsledok čítať</h2>
<p><strong>Čo ukazujú dáta.</strong> V tejto populácii kolchicín riziko AKI nezmenil. Interval spoľahlivosti pre rozdiel rizika od −1,2 do 1,8 percentuálneho bodu je úzky: absolútne zníženie rizika väčšie ako približne 1,2 percentuálneho bodu je pri danom východiskovom riziku málo pravdepodobné. Relatívne vyjadrenie pôsobí menej presne, interval RR od 0,76 do 1,50 zahŕňa tak zníženie rizika o štvrtinu, ako aj jeho zvýšenie o polovicu. Pri nízkom absolútnom riziku je však pre klinické rozhodovanie podstatnejší absolútny rozdiel.</p>
<p><strong>Kde je hranica záveru.</strong> Výskyt AKI s placebom (4,4 %) bol približne tretinový oproti predpokladu v protokole (15 %). Štúdia preto mala pre relatívny účinok menšiu silu, než sa plánovalo. Nejde o metodickú chybu, ale o vlastnosť populácie: pacienti mali v priemere zachovanú funkciu obličiek a hrudníková chirurgia nesie menšie obličkové riziko než napríklad kardiochirurgia s mimotelovým obehom. Pre porovnanie, v kardiochirurgickej štúdii SIRS s rizikovejšími pacientmi vzniklo AKI u približne 40 % operovaných. [11] Či by kolchicín pomohol v rizikovejšej populácii, štúdia nevylučuje ani nepotvrdzuje.</p>
<p><strong>Podskupina s CKD.</strong> Numericky priaznivejší rozdiel rizika u pacientov s CKD (−0,9 percentuálneho bodu) oproti pacientom bez CKD (0,5 percentuálneho bodu) nie je dôkazom rozdielneho účinku. Test interakcie bol nevýznamný (p = 0,62) a pri malom počte udalostí v podskupine treba takýto rozdiel považovať za náhodné kolísanie, kým ho nepotvrdí iná štúdia. Vopred formulovaná hypotéza autorov o väčšom prínose pri CKD sa nepotvrdila. [1, 5]</p>
<p><strong>Ťažké AKI a dialýza.</strong> Autori sami uvádzajú, že podštúdia nemala dostatočnú silu na odhalenie malých, klinicky významných účinkov na AKI liečené dialýzou. [1] Záver o neutrálnom účinku sa preto týka predovšetkým AKI definovaného vzostupom kreatinínu; pre ťažké formy AKI zostáva odhad neistý.</p>
<p><strong>Kreatinín ako ukazovateľ.</strong> Hodnotenie stálo výlučne na sérovom kreatiníne v prvých troch pooperačných dňoch, bez diurézy a bez biomarkerov tubulárneho poškodenia. Protokol uvádza, že v predchádzajúcej práci autorov sa 93 % perioperačných AKI vyskytlo v prvých troch dňoch, takže pevný harmonogram odberov by mal zachytiť väčšinu udalostí a zároveň zabrániť skreslenému zisťovaniu medzi skupinami. [5] Subklinické tubulárne poškodenie, ktoré kreatinín nezachytí, štúdia nehodnotila.</p>
<p><strong>Interpretácia autorov a otvorené otázky.</strong> Autori uzatvárajú, že riziko perioperačného AKI sa medzi kolchicínom a placebom nelíšilo. [1] Editoriál svojím názvom naznačuje, že otázku protizápalovej prevencie AKI nepovažuje za uzavretú. [2] Hypotézy, ktoré z dostupných údajov vyplývajú, sú dve: buď zápalová zložka perioperačného AKI nie je pri tomto type operácie rozhodujúca, alebo kolchicín v použitej dávke a načasovaní nezasahuje relevantnú dráhu dostatočne. Štúdia medzi nimi nerozlišuje.</p>
<h2>Zapadá do série negatívnych perioperačných štúdií</h2>
<p>Výsledok COP-AF nie je ojedinelý. Výskumná skupina okolo A. X. Garga predtým otestovala niekoľko perioperačných intervencií s podobne definovaným AKI ako hlavným obličkovým ukazovateľom. V obličkovej podštúdii POISE-2 s 6 905 pacientmi pred nekardiálnou operáciou aspirín nezmenil riziko AKI (13,4 % oproti 12,3 %; upravené RR 1,10; 95 % IS 0,96 až 1,25) a nezmenil ho ani klonidín (13,0 % oproti 12,7 %; upravené RR 1,03; 95 % IS 0,90 až 1,18). V post hoc analýze boli veľké krvácanie a klinicky významná hypotenzia spojené s vyšším rizikom následného AKI. [12] V štúdii SIRS u 7 286 pacientov operovaných s mimotelovým obehom metylprednizolón nezmenil výskyt AKI, definovaného širšie ako vzostup kreatinínu do 14 dní alebo dialýza do 30 dní (40,6 % oproti 39,2 %; upravené RR 1,04; 95 % IS 0,96 až 1,11), a to ani u pacientov s predoperačnou CKD. [11]</p>
<p>Spoločný obraz týchto štúdií je pre prax dôležitý. Kortikoid aj kolchicín, dva lieky s odlišným protizápalovým mechanizmom, v perioperačnom období obličky neochránili, hoci išlo o rozdielne typy operácií. Post hoc nálezy z POISE-2 zároveň naznačujú, že na vzniku perioperačného AKI sa podieľa hemodynamika a krvné straty. Ide však o asociáciu z post hoc analýzy, nie o dôkaz príčinnej súvislosti. [12]</p>
<h2>Bezpečnosť kolchicínu pri chronickej chorobe obličiek a dialýze</h2>
<p>Pre nefrológa je dôležitejšie, ako s kolchicínom zaobchádzať u pacienta, ktorý ho už užíva pre dnu, perikarditídu alebo z kardiologickej indikácie. Kolchicín sa metabolizuje cez CYP3A4 a je substrátom P-glykoproteínu. [13] Informácia o lieku upozorňuje, že porucha funkcie obličiek alebo pečene a súbežné inhibítory týchto dráh zvyšujú riziko toxicity vrátane krvných dyskrázií a neuromuskulárnej toxicity. [14]</p>
<p>Vo farmakokinetickej štúdii s jednorazovou dávkou 0,6 mg bola expozícia kolchicínu (plocha pod krivkou) u pacientov so stredne ťažkou a ťažkou poruchou funkcie obličiek až dvojnásobná (48,9 a 48,0 ng·h/ml) oproti osobám s normálnou funkciou, miernou poruchou a pacientom v terminálnom štádiu na hemodialýze (24,7 až 31,7 ng·h/ml). Do dialyzátu sa dostalo v priemere len 5,2 % dávky. [15] Štúdia mala po 8 osôb v skupine a hodnotila jednorazovú dávku, preto z nej nemožno usudzovať na bezpečnosť opakovaného podávania. Hemodialýzou sa v nej odstránila len malá časť dávky.</p>
<p>Klinický význam interakcií ilustruje retrospektívna štúdia 116 hospitalizovaných pacientov, ktorí dostali klaritromycín a kolchicín počas jednej hospitalizácie. Pri súbežnom podávaní zomrelo 9 z 88 pacientov (10,2 %), pri postupnom 1 z 28 (3,6 %). Nezávislými faktormi spojenými s úmrtím boli dlhšie prekrývanie liečby, východisková porucha funkcie obličiek (RR 9,1; 95 % IS 1,75 až 47,06) a rozvoj pancytopénie. [13] Ide o observačné údaje s malým počtom udalostí a širokými intervalmi spoľahlivosti, smer rizika je však jednoznačný.</p>
<p>Americká informácia o lieku pre kolchicín 0,5 mg v kardiovaskulárnej indikácii (LODOCO, revízia 06/2023) uvádza ako kontraindikácie zlyhanie obličiek s klírensom kreatinínu pod 15 ml/min, ťažkú poruchu funkcie pečene, existujúce krvné dyskrázie a súčasné užívanie silných inhibítorov CYP3A4 alebo P-glykoproteínu. Pri stredne ťažkej poruche funkcie obličiek odporúča vyhnúť sa súčasnému podávaniu so stredne silnými inhibítormi CYP3A4 a pri akejkoľvek poruche funkcie obličiek pacienta pozorne sledovať. Ako príklady interagujúcich liekov uvádza cyklosporín a klaritromycín a upozorňuje, že statíny, fibráty a cyklosporín môžu zosilniť myotoxicitu. [14] Slovenské súhrny charakteristických vlastností kolchicínových prípravkov sa pri príprave článku nepodarilo overiť automatizovaným prístupom; pri predpise treba vychádzať z aktuálneho znenia na stránke Štátneho ústavu pre kontrolu liečiv (ŠÚKL).</p>
<h2>Osobitné skupiny</h2>
<p><strong>Pokročilá CKD.</strong> COP-AF nezaraďovala pacientov s eGFR pod 30 ml/min/1,73 m². [1] Pri ťažkej poruche funkcie obličiek je expozícia kolchicínu vyššia a informácia o lieku pri poruche funkcie obličiek upozorňuje na riziko toxicity. [14, 15] Výsledok preto nemožno prenášať na pacientov v štádiách G4 a G5.</p>
<p><strong>Dialyzovaní pacienti.</strong> Údaje o perioperačnom účinku kolchicínu u dialyzovaných pacientov nie sú. Americká informácia o lieku LODOCO pri klírense kreatinínu pod 15 ml/min kardiovaskulárne použitie kontraindikuje. [14] Ak pacient na dialýze užíva kolchicín z inej indikácie, napríklad pre dnu, rozhodnutie o dávke a pokračovaní patrí do individuálneho posúdenia s ohľadom na interakcie a príznaky toxicity. Hemodialýza odstraňuje len malý podiel dávky. [15]</p>
<p><strong>Pacienti po transplantácii obličky.</strong> Abstrakt podštúdie o transplantovaných pacientoch neinformuje a štúdia sa na nich nezameriavala. Pri imunosupresii cyklosporínom pripomína informácia o lieku riziko interakcie s kolchicínom a zosilnenia myotoxicity. [14] Pri iných imunosupresívach, ktoré ovplyvňujú CYP3A4 alebo P-glykoproteín, treba interakciu posúdiť podľa ich súhrnu charakteristických vlastností.</p>
<p><strong>Starší a krehkí pacienti.</strong> Priemerný vek v podštúdii bol 68 rokov a vstupným kritériom vek ≥ 55 rokov. [1] Neinfekčná hnačka postihla v hlavnej štúdii 8,3 % pacientov s kolchicínom. [10] U staršieho pacienta po operácii môže hnačka sama prispieť k deplécii objemu, štúdia však tento vzťah neanalyzovala. Údaje o krehkosti abstrakty neuvádzajú.</p>
<h2>Čo z toho vyplýva pre prax</h2>
<p>Pre slovenskú ambulanciu a dialyzačné stredisko vyplývajú zo štúdie tri praktické body. Prvý: kolchicín sa nemá podávať s cieľom chrániť obličky pred perioperačným poškodením. Štúdia je veľká, zaslepená a vopred plánovaná a takýto prístup v podobnej populácii nepodporuje. [1] Druhý: prevencia perioperačného AKI zostáva postavená na identifikácii vysokého východiskového rizika, monitorovaní a obmedzení nefrotoxických vplyvov, ako uvádza konsenzus ADQI a POQI. Po prekonanom AKI má zmysel cielené sledovanie funkcie obličiek. [3] Tretí: u pacienta s CKD, ktorý kolchicín užíva, treba pred operáciou a počas hospitalizácie myslieť na interakcie s perioperačne podávanými liekmi, najmä makrolidmi, azolovými antimykotikami a niektorými blokátormi kalciových kanálov, a na to, že porucha funkcie obličiek znižuje klírens kolchicínu. [13, 14]</p>
<p>V nefrologickej konzultácii pri plánovanej hrudníkovej operácii to znamená prakticky toto: zhodnotiť východiskovú eGFR a riziko AKI, prehodnotiť lieky ovplyvňujúce funkciu obličiek a lieky, ktorých toxicita pri poruche funkcie obličiek stúpa, vrátane kolchicínu a naplánovať kontrolu kreatinínu v prvých pooperačných dňoch. Konkrétny postup pri pokračovaní alebo prerušení kolchicínu v perioperačnom období COP-AF nerieši; je to individuálne rozhodnutie podľa indikácie, funkcie obličiek a súbežnej liečby.</p>
<h2>Limity</h2>
<ul>
<li>Plný text pôvodnej práce ani editoriálu nebol pri príprave článku dostupný; údaje o výsledkoch vychádzajú z abstraktu v PubMed, metodika z voľne dostupného protokolu podštúdie.</li>
<li>Populácia so zachovanou funkciou obličiek (priemerná eGFR 83 ml/min/1,73 m²), bez pacientov s eGFR pod 30 ml/min/1,73 m² a bez dialyzovaných.</li>
<li>Nízky výskyt AKI v skupine s placebom (4,4 % oproti predpokladaným 15 %), a teda menšia sila pre relatívny účinok, než sa plánovalo.</li>
<li>Nedostatočná sila pre AKI liečené dialýzou a ťažké formy AKI.</li>
<li>AKI hodnotené iba podľa kreatinínu v prvých troch pooperačných dňoch, bez diurézy a biomarkerov tubulárneho poškodenia.</li>
<li>Len nekardiálna hrudníková chirurgia; výsledok nemožno bez ďalších dôkazov prenášať na kardiochirurgiu, cievnu ani brušnú chirurgiu.</li>
<li>Krátkodobé sledovanie bez údajov o dlhodobej funkcii obličiek po AKI.</li>
<li>Podskupinová analýza CKD bez uvedených počtov pacientov a intervalov spoľahlivosti v abstrakte.</li>
</ul>
<h2>Záver</h2>
<p>V predšpecifikovanej obličkovej podštúdii randomizovanej štúdie COP-AF s 2 947 pacientmi po veľkej nekardiálnej hrudníkovej operácii kolchicín 0,5 mg dvakrát denne počas 10 dní nezmenil riziko perioperačného AKI (4,7 % oproti 4,4 %; RR 1,07; 95 % IS 0,76 až 1,50). Výsledok je zhodný s neutrálnymi výsledkami iných perioperačných intervencií vrátane kortikoidov. Kolchicín preto nemá miesto v prevencii perioperačného AKI. Otvorenou otázkou zostáva, či by protizápalová stratégia pomohla v rizikovejších populáciách, a v nefrologickej praxi zostáva hlavnou témou bezpečnosť kolchicínu pri CKD, dialýze a liekových interakciách.</p>
<hr>
<p><em>Článok je určený zdravotníckym pracovníkom. Nenahrádza individuálne posúdenie pacienta.</em></p>
<h2>Zdroje</h2>
<ol>
<li><small><em>Amit X Garg, Meaghan S Cuerden, Jessica M Sontrop, Michael Ke Wang, P J Devereaux, Juan P Cata, Matthew T V Chan, Edith Fleischmann, Ascensión Martín Grande, Giovanni Landoni, Donna E Maziak, Sean R McLean, Chirag R Parikh, Ekaterine Popova, Cara Reimer, Juan Carlos Trujillo Reyes, Pavel Roshanov, Daniel I Sessler, Sadeesh Srinathan, Anna Gonzalez Tallada, David Conen, COP-AF Investigators. Colchicine and Perioperative Acute Kidney Injury: A Substudy of the COP-AF Randomized Clinical Trial. American Journal of Kidney Diseases. 2027, 89(1), 7-18. <a href="https://doi.org/10.1053/j.ajkd.2026.06.019" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2026.06.019</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42965558/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ajkd.org/article/S0272-6386(26)01127-3/fulltext" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Ting Chia Lew, Dharmenaan Palamuthusingam, Monica Suet Ying Ng. Colchicine for Acute Kidney Injury Prevention? The Jury Is Out. American Journal of Kidney Diseases. 2027, 89(1), 1-3. Editoriál. <a href="https://doi.org/10.1053/j.ajkd.2026.10.001" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2026.10.001</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43076835/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ajkd.org/article/S0272-6386(26)01157-1/fulltext" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>John R Prowle, Lui G Forni, Max Bell, Michelle S Chew, Mark Edwards, Morgan E Grams, Michael P W Grocott, Kathleen D Liu, David McIlroy, Patrick T Murray, Marlies Ostermann, Alexander Zarbock, Sean M Bagshaw, Raquel Bartz, Samira Bell, Azra Bihorac, Tong J Gan, Charles E Hobson, Michael Joannidis, Jay L Koyner, Denny Z H Levett, Ravindra L Mehta, Timothy E Miller, Michael G Mythen, Mitra K Nadim, Rupert M Pearse, Thomas Rimmele, Claudio Ronco, Andrew D Shaw, John A Kellum. Postoperative acute kidney injury in adult non-cardiac surgery: joint consensus report of the Acute Disease Quality Initiative and PeriOperative Quality Initiative. Nature Reviews Nephrology. 2021, 17(9), 605-618. <a href="https://doi.org/10.1038/s41581-021-00418-2" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41581-021-00418-2</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33976395/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nature.com/articles/s41581-021-00418-2" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) Acute Kidney Injury Work Group. KDIGO Clinical Practice Guideline for Acute Kidney Injury. Kidney International Supplements. 2012, 2(1), 1-138. Bez samostatného záznamu v PubMed. <a href="https://doi.org/10.1038/kisup.2012.1" target="_blank" rel="noopener noreferrer">DOI 10.1038/kisup.2012.1</a> · <a href="https://kdigo.org/wp-content/uploads/2016/10/KDIGO-2012-AKI-Guideline-English.pdf" target="_blank" rel="noopener noreferrer">KDIGO</a></em></small></li>
<li><small><em>Amit X Garg, Meaghan Cuerden, Juan Cata, Matthew T V Chan, P J Devereaux, Edith Fleischmann, Ascensión Martín Grande, Barbara Kabon, Giovanni Landoni, Donna E Maziak, Sean McLean, Chirag Parikh, Ekaterine Popova, Cara Reimer, Juan Carlos Trujillo Reyes, Pavel Roshanov, Daniel I Sessler, Sadeesh Srinathan, Jessica M Sontrop, Anna Gonzalez Tallada, Michael Ke Wang, Jennifer R Wells, David Conen. Effect of Colchicine on the Risk of Perioperative Acute Kidney Injury: Clinical Protocol of a Substudy of the Colchicine for the Prevention of Perioperative Atrial Fibrillation Randomized Clinical Trial. Canadian Journal of Kidney Health and Disease. 2023, 10, 20543581231185427. <a href="https://doi.org/10.1177/20543581231185427" target="_blank" rel="noopener noreferrer">DOI 10.1177/20543581231185427</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37457622/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.sagepub.com/doi/10.1177/20543581231185427" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10338661/" target="_blank" rel="noopener noreferrer">PMC</a></em></small></li>
<li><small><em>Jean-Claude Tardif, Simon Kouz, David D Waters, Olivier F Bertrand, Rafael Diaz, Aldo P Maggioni, Fausto J Pinto, Reda Ibrahim, Habib Gamra, Ghassan S Kiwan, Colin Berry, José López-Sendón, Petr Ostadal, Wolfgang Koenig, Denis Angoulvant, Jean C Grégoire, Marc-André Lavoie, Marie-Pierre Dubé, David Rhainds, Mylène Provencher, Lucie Blondeau, Andreas Orfanos, Philippe L L'Allier, Marie-Claude Guertin, François Roubille. Efficacy and Safety of Low-Dose Colchicine after Myocardial Infarction. New England Journal of Medicine. 2019, 381(26), 2497-2505. <a href="https://doi.org/10.1056/NEJMoa1912388" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa1912388</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31733140/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nejm.org/doi/full/10.1056/NEJMoa1912388" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Stefan M Nidorf, Aernoud T L Fiolet, Arend Mosterd, John W Eikelboom, Astrid Schut, Tjerk S J Opstal, Salem H K The, Xiao-Fang Xu, Mark A Ireland, Timo Lenderink, Donald Latchem, Pieter Hoogslag, Anastazia Jerzewski, Peter Nierop, Alan Whelan, Randall Hendriks, Henk Swart, Jeroen Schaap, Aaf F M Kuijper, Maarten W J van Hessen, Pradyot Saklani, Isabel Tan, Angus G Thompson, Allison Morton, Chris Judkins, Willem A Bax, Maurits Dirksen, Marco Alings, Graeme J Hankey, Charley A Budgeon, Jan G P Tijssen, Jan H Cornel, Peter L Thompson, LoDoCo2 Trial Investigators. Colchicine in Patients with Chronic Coronary Disease. New England Journal of Medicine. 2020, 383(19), 1838-1847. <a href="https://doi.org/10.1056/NEJMoa2021372" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2021372</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32865380/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nejm.org/doi/full/10.1056/NEJMoa2021372" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Sanjit S Jolly, Marc-André d'Entremont, Shun Fu Lee, Rajibul Mian, Jessica Tyrwhitt, Sasko Kedev, Gilles Montalescot, Jan H Cornel, Goran Stanković, Raul Moreno, Robert F Storey, Timothy D Henry, Shamir R Mehta, Matthias Bossard, Petr Kala, Jamie Layland, Biljana Zafirovska, P J Devereaux, John Eikelboom, John A Cairns, Binita Shah, Tej Sheth, Sanjib K Sharma, Wadea Tarhuni, David Conen, Sarah Tawadros, Shahar Lavi, Salim Yusuf, CLEAR Investigators. Colchicine in Acute Myocardial Infarction. New England Journal of Medicine. 2025, 392(7), 633-642. <a href="https://doi.org/10.1056/NEJMoa2405922" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2405922</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39555823/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nejm.org/doi/full/10.1056/NEJMoa2405922" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Amber van Broekhoven, Niekbachsh Mohammadnia, Max J M Silvis, Jonathan Los, Aernoud T L Fiolet, Tjerk S J Opstal, Arend Mosterd, John W Eikelboom, Stefan M Nidorf, Charley A Budgeon, Elizabeth Byrnes, Willem A Bax, Jan G P Tijssen, Dominique P V de Kleijn, Peter L Thompson, Saloua El Messaoudi, Jan H Cornel. The Effect of Years-Long Exposure to Low-Dose Colchicine on Renal and Liver Function and Blood Creatine Kinase Levels: Safety Insights from the Low-Dose Colchicine 2 (LoDoCo2) Trial. Clinical Drug Investigation. 2022, 42(11), 977-985. <a href="https://doi.org/10.1007/s40261-022-01209-8" target="_blank" rel="noopener noreferrer">DOI 10.1007/s40261-022-01209-8</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36208364/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://link.springer.com/article/10.1007/s40261-022-01209-8" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>David Conen, Michael Ke Wang, Ekaterine Popova, Matthew T V Chan, Giovanni Landoni, Juan P Cata, Cara Reimer, Sean R McLean, Sadeesh K Srinathan, Juan Carlos Trujillo Reyes, Ascension Martín Grande, Anna Gonzalez Tallada, Daniel I Sessler, Edith Fleischmann, Barbara Kabon, Luca Voltolini, Patrícia Cruz, Donna E Maziak, Laura Gutiérrez-Soriano, William F McIntyre, Vikas Tandon, Elisabeth Martínez-Téllez, Juan Jose Guerra-Londono, Deborah DuMerton, Randolph H L Wong, Anna L McGuire, Biniam Kidane, Diego Parise Roux, Yaron Shargall, Jennifer R Wells, Sandra N Ofori, Jessica Vincent, Lizhen Xu, Zhuoru Li, John W Eikelboom, Sanjit S Jolly, Jeff S Healey, P J Devereaux, COP-AF Investigators. Effect of colchicine on perioperative atrial fibrillation and myocardial injury after non-cardiac surgery in patients undergoing major thoracic surgery (COP-AF): an international randomised trial. The Lancet. 2023, 402(10413), 1627-1635. <a href="https://doi.org/10.1016/S0140-6736(23)01689-6" target="_blank" rel="noopener noreferrer">DOI 10.1016/S0140-6736(23)01689-6</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37640035/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.thelancet.com/journals/lancet/article/PIIS0140-6736(23)01689-6/fulltext" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Amit X Garg, Matthew T V Chan, Meaghan S Cuerden, P J Devereaux, Seyed Hesameddin Abbasi, Ainslie Hildebrand, François Lamontagne, Andre Lamy, Nicolas Noiseux, Chirag R Parikh, Vlado Perkovic, Mackenzie Quantz, Antoine Rochon, Alistair Royse, Daniel I Sessler, Pallav J Shah, Jessica M Sontrop, Georgios I Tagarakis, Kevin H Teoh, Jessica Vincent, Michael Walsh, Jean-Pierre Yared, Salim Yusuf, Richard P Whitlock, SIRS Investigators. Effect of methylprednisolone on acute kidney injury in patients undergoing cardiac surgery with a cardiopulmonary bypass pump: a randomized controlled trial. CMAJ. 2019, 191(9), E247-E256. <a href="https://doi.org/10.1503/cmaj.181644" target="_blank" rel="noopener noreferrer">DOI 10.1503/cmaj.181644</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30833491/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.cmaj.ca/lookup/doi/10.1503/cmaj.181644" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Amit X Garg, Andrea Kurz, Daniel I Sessler, Meaghan Cuerden, Andrea Robinson, Marko Mrkobrada, Chirag R Parikh, Richard Mizera, Philip M Jones, Maria Tiboni, Adrià Font, Virginia Cegarra, Maria Fernanda Rojas Gomez, Christian S Meyhoff, Tomas VanHelder, Matthew T V Chan, David Torres, Joel Parlow, Miriam de Nadal Clanchet, Mohammed Amir, Seyed Javad Bidgoli, Laura Pasin, Kristian Martinsen, German Malaga, Paul Myles, Rey Acedillo, Pavel S Roshanov, Michael Walsh, George Dresser, Priya Kumar, Edith Fleischmann, Juan Carlos Villar, Thomas Painter, Bruce Biccard, Sergio Bergese, Sadeesh Srinathan, Juan P Cata, Vincent Chan, Bhupendra Mehra, Duminda N Wijeysundera, Kate Leslie, Patrice Forget, Richard Whitlock, Salim Yusuf, P J Devereaux, POISE-2 Investigators. Perioperative aspirin and clonidine and risk of acute kidney injury: a randomized clinical trial. JAMA. 2014, 312(21), 2254-2264. <a href="https://doi.org/10.1001/jama.2014.15284" target="_blank" rel="noopener noreferrer">DOI 10.1001/jama.2014.15284</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/25399007/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://jama.jamanetwork.com/article.aspx?doi=10.1001/jama.2014.15284" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>I F N Hung, A K L Wu, V C C Cheng, B S F Tang, K W To, C K Yeung, P C Y Woo, S K P Lau, B M Y Cheung, K Y Yuen. Fatal interaction between clarithromycin and colchicine in patients with renal insufficiency: a retrospective study. Clinical Infectious Diseases. 2005, 41(3), 291-300. <a href="https://doi.org/10.1086/431592" target="_blank" rel="noopener noreferrer">DOI 10.1086/431592</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/16007523/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/cid/article-lookup/doi/10.1086/431592" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>U.S. Food and Drug Administration. LODOCO (colchicine) tablets, for oral use. Prescribing Information. Revízia 06/2023. Regulačný dokument bez DOI a záznamu v PubMed. <a href="https://www.accessdata.fda.gov/drugsatfda_docs/label/2023/215727s000lbl.pdf" target="_blank" rel="noopener noreferrer">FDA</a></em></small></li>
<li><small><em>Suman Wason, David Mount, Robert Faulkner. Single-dose, open-label study of the differences in pharmacokinetics of colchicine in subjects with renal impairment, including end-stage renal disease. Clinical Drug Investigation. 2014, 34(12), 845-855. <a href="https://doi.org/10.1007/s40261-014-0238-6" target="_blank" rel="noopener noreferrer">DOI 10.1007/s40261-014-0238-6</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/25385362/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://link.springer.com/article/10.1007/s40261-014-0238-6" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
<p><small><em>Poznámka k dôkazom: Existencia, bibliografické údaje a autori pôvodnej práce [1] a editoriálu [2] boli overené v PubMed a Crossref; retrakcia ani erratum nie sú evidované. Plný text oboch prác bol pri príprave nedostupný (stránka vydavateľa pre automatizovaný prístup vyžadovala overenie CAPTCHA), preto všetky čísla z obličkovej podštúdie pochádzajú z abstraktu v PubMed a obsah editoriálu sa nereferuje, uvádza sa len jeho názov. Metodika podštúdie (harmonogram odberov kreatinínu, výpočet veľkosti vzorky, definícia CKD, mechanizmus) bola overená v plnom texte protokolu v PMC [5]. Údaje zo štúdií [6 až 13, 15] pochádzajú z abstraktov v PubMed, definícia AKI a odporúčania KDIGO z plného textu odporúčaní [4], údaje o lieku LODOCO z americkej informácie o lieku [14]. Slovenské súhrny charakteristických vlastností kolchicínových prípravkov sa nepodarilo overiť. Výpočty označené ako vlastný prepočet nie sú súčasťou pôvodných prác.</em></small></p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=dapagliflozin-kardiochirurgia-aki-mercuri-2">Dapagliflozín pred kardiochirurgickou operáciou znížil výskyt akútneho poškodenia obličiek. Meniť perioperačnú prax je zatiaľ predčasné</a></li>
<li><a href="article.php?slug=zapal-terapeuticky-ciel-ckd-renalne-kardiovaskularne-vysledky">Zápal pri chronickej chorobe obličiek: od rizikového biomarkera k liečebnému cieľu</a></li>
<li><a href="article.php?slug=liecba-ckd-2026-vrstvena-nefroprotekcia-post-aki">Liečba chronickej choroby obličiek v roku 2026: vrstvená nefroprotekcia, presná stratifikácia rizika a sledovanie po AKI</a></li>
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
    'log_prefix' => 'add_kolchicin-perioperacne-akutne-poskodenie-obliciek-cop-af_article',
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
