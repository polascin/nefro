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
    'title'        => 'Generatívna AI vo výučbe zdravotníkov: podrobnejšia spätná väzba a prínos pri zručnostiach, nie pri vedomostiach',
    'slug'         => 'generativna-ai-spatna-vazba-nacvik-zrucnosti-medicinske-vzdelavanie',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Spätná väzba z GPT bola častejšie konkrétna než od pedagógov (64,2 % oproti 46,6 %). Metaanalýza u študentov ošetrovateľstva ukázala prínos pri zručnostiach, pri vedomostiach nie.',
    'content'      => <<<'HTML'
<p>Tri práce publikované v decembri 2026 sa pozerajú na generatívnu umelú inteligenciu (AI, z angl. artificial intelligence) vo výučbe zdravotníkov z rôznych strán. Brazílska prierezová štúdia porovnala písomnú spätnú väzbu k testovým otázkam, ktorú vytvoril model GPT, so spätnou väzbou pedagógov. Taiwanská metaanalýza randomizovaných štúdií zhrnula vplyv generatívnej AI na výsledky študentov ošetrovateľstva. Čínska exploračná štúdia overovala problémovo orientované vyučovanie antimikrobiálnej liečby, v ktorom AI pripravovala kazuistiky, súhrny odporúčaní a testové otázky [1, 2, 3].</p>
<p>Spoločný záver je triezvejší, než by naznačovali titulky. Spätná väzba z jazykového modelu bola podľa nezávislých hodnotiteľov častejšie konkrétna a podrobná, nie však preukázateľne správnejšia. Súhrnný účinok na študentov ošetrovateľstva bol priaznivý najmä pri zručnostiach, pri vedomostiach sa významný rozdiel nepreukázal. Pri antimikrobiálnej liečbe sa priemerné skóre skupín štatisticky nelíšilo. Pre nefrologickú výučbu z toho vyplýva skôr návod, ako AI zapájať a merať, než potvrdenie, že výučbu zlepší sama osebe.</p>
<figure>
<a href="img/generativna-ai-spatna-vazba-nacvik-zrucnosti-medicinske-vzdelavanie.webp" rel="noopener noreferrer" target="_blank"><img src="img/generativna-ai-spatna-vazba-nacvik-zrucnosti-medicinske-vzdelavanie.webp" alt="Notebook so žiariacou rozvetvenou štruktúrou na obrazovke, vedľa neho model obličky a stetoskop, pri okraji stola ruky študenta." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna k spätnej väzbe a nácviku s pomocou generatívnej umelej inteligencie vo výučbe. Nejde o snímku konkrétnej osoby ani produktu.</figcaption>
</figure>
<h2>Prečo práve spätná väzba</h2>
<p>Formatívna spätná väzba, teda vysvetlenie, prečo je odpoveď správna alebo nesprávna a čo si má študent doplniť, je ústredným prvkom učenia [1]. Jej slabinou je kapacita: kvalitné vysvetlenie ku každej otázke a každému študentovi stojí pedagóga čas, ktorý na klinickom pracovisku zvyčajne nemá. Veľké jazykové modely (LLM, z angl. large language models) dokážu takýto text vytvoriť okamžite a vo veľkom objeme. Otázka preto nie je, či ho vytvoria, ale či je správny, užitočný a či jeho používanie nenahrádza vlastné uvažovanie študenta.</p>
<p>Portál sa súhrnným dôkazom o AI v nefrologickom vzdelávaní, virtuálnym pacientom a návrhu kazuistickej výučby už venoval v článkoch <a href="article.php?slug=umela-inteligencia-nefrologicke-vzdelavanie-dokazy-hranice">Umelá inteligencia v nefrologickom vzdelávaní: možnosti, dôkazy a hranice</a>, <a href="article.php?slug=ai-mapovanie-kurikula-simulovany-pacient-vzdelavanie">Umelá inteligencia vo výučbe medicíny: mapa kurikula a simulovaný pacient</a> a <a href="article.php?slug=ai-nefrologicka-vyucba-kazuistika-hodnotenie">AI vo výučbe nefrológie: od kazuistiky k overeniu samostatných schopností</a>. Tento text na ne nadväzuje tromi novými prácami, ktoré sa týkajú najmä spätnej väzby a nácviku zručností.</p>
<div class="table-responsive" role="region" aria-label="Prehľad troch spracovaných prác" tabindex="0"><table>
<thead><tr><th scope="col">Práca</th><th scope="col">Dizajn a súbor</th><th scope="col">Hlavný výsledok</th><th scope="col">Hlavné obmedzenie</th></tr></thead>
<tbody>
<tr><th scope="row">Gonzaga a spol. [1]</th><td>Prierezová štúdia, 193 párových hodnotení spätnej väzby k testovým otázkam, 32 študentov hodnotilo spätnú väzbu AI</td><td>AI častejšie konkrétna (64,2 % oproti 46,6 %) a podrobná (49,2 % oproti 32,6 %); správnosť bez významného rozdielu</td><td>Hodnotí text spätnej väzby, nie učenie; jedno prostredie, otázky vybrané podľa dostupnosti</td></tr>
<tr><th scope="row">Ho a spol. [2]</th><td>Systematický prehľad 10 randomizovaných štúdií, 9 v metaanalýze, študenti ošetrovateľstva</td><td>Súhrnné Hedgesovo g 0,668 (p = 0,006); prínos pri zručnostiach, pri vedomostiach nevýznamný</td><td>Heterogenita I² 91,13 %; spracované len z abstraktu</td></tr>
<tr><th scope="row">He a spol. [3]</th><td>Exploračná porovnávacia štúdia, 120 študentov farmaceutických odborov (82 a 38)</td><td>Priemerné skóre bez významného rozdielu (g 0,27; 95 % IS −0,12 až 0,66); viac najlepších výsledkov (39,0 % oproti 10,5 %)</td><td>Nevyvážené skupiny, malá sila, balík intervencií bez možnosti oddeliť podiel AI</td></tr>
</tbody></table></div>
<h2>Spätná väzba od jazykového modelu a od pedagógov</h2>
<p>Gonzaga a spol. vybrali podľa dostupnosti 198 otázok s výberom odpovede, 100 z prvého a 98 zo siedmeho semestra štúdia medicíny. Ku každej otázke existovala spätná väzba od pedagóga a spätná väzba vytvorená modelom GPT. Traja vyškolení odborníci ich hodnotili nezávisle a bez znalosti pôvodu textu, výsledok určila väčšina hlasov. Po vylúčení neúplných párov a jedného prípadu, v ktorom sa nezhodoval text otázky, zostalo 193 párových hodnotení. Autori použili presný McNemarov test, párové rozdiely rizík s intervalmi spoľahlivosti (IS) získanými metódou bootstrap a úpravu na mieru falošných objavov (FDR, z angl. false discovery rate) [1].</p>
<p>Spätná väzba AI bola častejšie hodnotená ako konkrétna (64,2 % oproti 46,6 %; rozdiel 17,6 percentuálneho bodu, 95 % IS 5,7 až 29,0; q = 0,021) a ako podrobná (49,2 % oproti 32,6 %; rozdiel 16,6 bodu, 95 % IS 6,2 až 27,5; q = 0,021). Pri správnosti bol rozdiel menší a nevýznamný (84,5 % oproti 76,7 %; q = 0,197), opravný charakter mali oba zdroje porovnateľne často (91,2 % oproti 89,6 %). Väčšie rozdiely pri otázkach z prvého semestra boli len opisné, formálna interakcia medzi zdrojom spätnej väzby a semestrom sa nepreukázala. Tridsaťdva študentov siedmeho semestra hodnotilo individualizovanú spätnú väzbu AI na sedembodovej škále v priemere 6,75 (smerodajná odchýlka 0,35), s výrazným stropovým efektom [1].</p>
<p>Údaje ukazujú, ako odborníci posúdili text, nie to, či sa študenti s jeho pomocou naučili viac. Približne každé šieste vysvetlenie z modelu nebolo hodnotené ako správne a rovnaký problém mala takmer štvrtina vysvetlení pedagógov, čo samo osebe hovorí o potrebe kontroly oboch zdrojov. Autori odporúčajú používať AI pod dohľadom ako prvý návrh alebo doplnok spätnej väzby, nie ako náhradu pedagóga, a zdôrazňujú miestne overenie, pretože modely sa rýchlo menia [1]. Ide o ich interpretáciu. Štúdia nemerala vedomosti, zručnosti ani správanie študentov a hodnotenie študentmi zachytáva spokojnosť, nie účinok.</p>
<h2>Metaanalýza u študentov ošetrovateľstva: zručnosti áno, vedomosti nie</h2>
<p>Ho a spol. prehľadali osem databáz do 23. januára 2026 a zaradili randomizované štúdie, ktoré skúmali intervencie s generatívnou AI u študentov ošetrovateľstva. Riziko skreslenia hodnotili nástrojom Cochrane RoB 2, výsledky spájali modelom náhodných účinkov ako štandardizovaný rozdiel priemerov (Hedgesovo g). Z desiatich zaradených štúdií prispelo do metaanalýzy deväť [2].</p>
<p>Súhrnný účinok na výsledky učenia bol priaznivý a štatisticky významný (Hedgesovo g 0,668; p = 0,006), heterogenita však bola veľmi vysoká (I² 91,13 %). Výsledky týkajúce sa zručností vychádzali v prospech generatívnej AI, pri osvojovaní vedomostí sa významný prínos nepreukázal. Exploračné porovnanie medzi štúdiami naznačilo rozdiel medzi kategóriami výsledkov, rozdiel medzi jednotlivými formami AI významný nebol. Sebadôvera študentov sa zlepšila, súhrnný účinok na spokojnosť významný nebol (g 0,720; p = 0,197) [2].</p>
<p>Autori upozorňujú, že porovnania nedokazujú nadradenosť konkrétnej formy AI, a odporúčajú voliť nástroj podľa cieľa výučby a pod vedením pedagóga. Ako otázky pre ďalší výskum výslovne uvádzajú dlhodobé zapamätanie, správu biometrických údajov a prevenciu kognitívneho odovzdávania úloh nástroju (angl. cognitive offloading) [2]. Plný text práce sa pri príprave článku nepodarilo legálne načítať, preto tu neuvádzame počty účastníkov, odhady pre jednotlivé podskupiny ani zoznam skúmaných foriem AI. Pri I² nad 90 % treba súhrnné g čítať ako priemer veľmi rozdielnych štúdií, nie ako očakávaný účinok v konkrétnom kurze.</p>
<h2>AI vo výučbe antimikrobiálnej liečby</h2>
<p>He a spol. opísali koncept AI-PLA, teda problémovo orientované vyučovanie doplnené o AI, literatúru a simulované hodnotenie. Učitelia pomocou štyroch modelov (DeepSeek, ChatGPT, Kimi a ERNIE) pripravili klinické kazuistiky, súhrny odporúčaní a testové otázky. Všetky výstupy ručne skontrolovali, súhrny porovnali klinickí farmaceuti s pôvodnými dokumentmi a študenti s rozhraním modelov priamo nepracovali. Intervenčná skupina riešila kazuistiky samostatne podľa štruktúrovaného postupu, kontrolná skupina študovala z prezentácií, učebníc a statických kazuistík. Obe skupiny mali 16 študijných hodín v priebehu dvoch týždňov [3].</p>
<p>Zo 141 vhodných študentov farmaceutických odborov zo štyroch čínskych univerzít malo úplné údaje 120, z toho 82 v intervenčnej a 38 v kontrolnej skupine. Priemerné skóre v teste z klinického použitia antimikrobiálnych liekov bolo v intervenčnej skupine vyššie (77,80 ± 25,92 oproti 71,05 ± 23,11), rozdiel však nebol významný (Hedgesovo g 0,27; 95 % IS −0,12 až 0,66; p = 0,173). Rozloženie do pásiem skóre sa líšilo (Fisherov presný test p = 0,003): v najvyššom pásme 81 až 100 bodov bolo 32 z 82 študentov (39,0 %) oproti 4 z 38 (10,5 %). Podiel študentov s výsledkom do 60 bodov bol v oboch skupinách takmer rovnaký (25,6 % a 26,3 %). Po štandardizácii na rozloženie ročníkov zostal rozdiel v najvyššom pásme zachovaný (37,0 % oproti 6,0 %), žiadna zo siedmich podskupín však po úprave na FDR nebola významná [3].</p>
<p>Interpretácia vyžaduje opatrnosť. Test mal päť položiek po 20 bodoch, takže z opisu vyplýva, že pásmo 81 až 100 zodpovedá plnému počtu bodov, teda všetkým piatim správnym odpovediam. Ide o náš odvodený výpočet, autori ho takto nepomenúvajú. Skupiny sa výrazne líšili zložením ročníkov (v intervenčnej skupine prevažovali študenti vyšších ročníkov, v kontrolnej študenti posledného ročníka) a hraničné rozdiely boli aj vo východiskových vedomostiach. Metodika hovorí o randomizácii na úrovni jednotlivcov, časť o obmedzeniach o pridelení podľa skupín, čo je vnútorný rozpor. Autori sami uvádzajú dodatočne vypočítanú silu testu približne 0,27, chýbajúce sledovanie po 6 až 12 mesiacoch a to, že intervencia spájala problémovo orientované vyučovanie, obsah z AI a hodnotenie tvorené AI, takže účinok nemožno pripísať samotnej AI [3].</p>
<h2>Ako to zapadá do ďalších dôkazov</h2>
<p>Rozdiel medzi zručnosťami a vedomosťami sa objavuje aj v širších metaanalýzach, hoci nie jednotne. Li a spol. v 11 randomizovaných štúdiách so 786 študentmi medicíny nenašli významný rozdiel vo vedomostiach (štandardizovaný rozdiel priemerov, SMD 0,27; 95 % IS −0,31 až 0,85), pri praktických zručnostiach áno (SMD 0,63; 95 % IS 0,10 až 1,16) [4]. Xie a spol. v 31 štúdiách s 2 615 študentmi nepreukázali u študentov všeobecného lekárstva prínos pre vedomosti (SMD 0,22; 95 % IS −0,13 až 0,56) ani pre klinické zručnosti (SMD 0,27; 95 % IS −0,13 až 0,66), kým u študentov ošetrovateľstva bol účinok na vedomosti významný (SMD 1,11; 95 % IS 0,54 až 1,69). Istotu dôkazov hodnotili ako nízku až veľmi nízku [5].</p>
<p>Wang a spol. v 20 randomizovaných štúdiách s 1 413 účastníkmi naopak opísali vyššie skóre vedomostí (SMD 0,99; 95 % IS 0,49 až 1,49; nízka istota) aj klinických zručností (SMD 1,09; 95 % IS 0,81 až 1,38; stredná istota). Interval predikcie pre vedomosti však siahal od −0,57 do 2,56, takže smer účinku v novom prostredí nemožno vopred predpokladať [6]. Najrozsiahlejší prehľad Lai a spol. zaradil 66 randomizovaných štúdií s 4 911 účastníkmi. Väčšina mala vysoké riziko skreslenia, istota dôkazov bola nízka až veľmi nízka a žiadna štúdia nemerala zmenu správania v praxi ani výsledky u pacientov. Autori odporúčajú používať AI opatrne a v pilotnom režime [7]. Lu a spol. vo viacúrovňovej metaanalýze 22 štúdií opísali najväčší odhad pri klinickom výkone (g 0,81; 95 % IS 0,51 až 1,11), pri klinickom uvažovaní nevýznamný výsledok založený len na dvoch štúdiách (g 0,04; 95 % IS −0,36 až 0,44), opäť s nízkou istotou [8].</p>
<p>Spoločné črty sú zrejmé: veľká heterogenita, krátke sledovanie, hodnotenie bezprostredne po intervencii a malé súbory. Komparátorom je často tradičná prednáška, nie rovnako intenzívna výučba bez AI, takže časť účinku môže patriť samotnej zmene didaktiky. Z dnešných dôkazov nevyplýva, že by AI zlepšovala vedomosti študentov medicíny. Signál pri zručnostiach je konzistentnejší, no stále neistý.</p>
<h2>Druhá strana: odovzdávanie myslenia a nesprávne výstupy</h2>
<p>Najjasnejší doklad tohto rizika pochádza z experimentu mimo zdravotníctva. Bastani a spol. v terénnom experimente s takmer tisíckou stredoškolákov zistili, že prístup k modelu GPT-4 počas precvičovania zlepšil známky o 48 % pri bežnom rozhraní a o 127 % pri verzii upravenej na ochranu učenia. Po odobratí prístupu však mali študenti s bežným rozhraním o 17 % horšie výsledky než tí, ktorí AI nepoužívali. Verzia s ochrannými pokynmi tento negatívny účinok do veľkej miery zmiernila [9]. Študenti podľa autorov používali model ako barlu, ktorá riešila úlohy za nich.</p>
<p>V medicíne je k dispozícii zatiaľ najmä nepriama opora. V observačnej štúdii zo štyroch poľských endoskopických centier klesla po zavedení AI na detekciu polypov záchytnosť adenómov pri kolonoskopii vykonanej bez AI z 28,4 % (226 z 795) na 22,4 % (145 z 648), čo zodpovedá absolútnemu rozdielu −6,0 percentuálneho bodu (95 % IS −10,5 až −1,6) [10]. Týka sa to lekárov v praxi, teda možnej straty už nadobudnutej zručnosti (angl. deskilling). Ke a spol. pre študentov opisujú iné riziko, takzvaný never-skilling: študent, ktorý sa od začiatku spolieha na AI, si základné klinické uvažovanie vôbec nevytvorí. Výslovne uvádzajú, že priame dôkazy z medicínskeho vzdelávania chýbajú, a navrhujú trojfázový postup: najprv schopnosť bez AI, potom nácvik kritického posúdenia výstupov, až nakoniec používanie AI pod dohľadom [11]. Ide o perspektívu a výskumný program, nie o overený postup.</p>
<p>Druhým rizikom sú vecne nesprávne výstupy, ktoré pôsobia presvedčivo. Pri citáciách je problém dobre zdokumentovaný. V práci Chelliho a spol. bolo halucinovaných, teda s nesprávnymi aspoň dvoma z údajov názov, prvý autor a rok, 39,6 % odkazov z GPT-3.5, 28,6 % z GPT-4 a 91,4 % z modelu Bard [12]. V nefrologickej štúdii Suppadungsuka a spol. z roku 2023 bolo zo 610 odkazov, ktoré navrhol ChatGPT-3.5, 31 % vymyslených a len 20 % úplne správnych [13]. Ide o staršie verzie modelov a súčasné modely môžu byť presnejšie, chyby však nezmizli. Napokon aj v štúdii Gonzagu a spol. nebola správnosť spätnej väzby z AI ani od pedagógov samozrejmá [1].</p>
<h2>Odporúčania vzdelávacích spoločností a európska regulácia</h2>
<p>Medzinárodná asociácia pre vzdelávanie v zdravotníckych profesiách (AMEE) vydala k AI viacero metodických príručiek. Príručka č. 158 sa venuje etike: zberu a vlastníctvu údajov, súkromiu, súhlasu, skresleniu, transparentnosti, zodpovednosti a autonómii [14]. Príručka č. 178 rieši hodnotenie študentov v čase AI vrátane úlohy AI ako tútora, potrebných kompetencií pedagógov a priznávania použitia AI pri hodnotených prácach [15]. Ide o odporúčania odborníkov, nie o normy založené na výsledkoch randomizovaných štúdií.</p>
<p>V Európskej únii platí nariadenie (EÚ) 2024/1689 o umelej inteligencii. Medzi vysokorizikové systémy zaraďuje v prílohe III aj systémy AI určené na hodnotenie výsledkov vzdelávania, a to aj vtedy, ak tieto výsledky riadia ďalší priebeh učenia vo vzdelávacích inštitúciách [16]. Či konkrétny nástroj na spätnú väzbu patrí medzi vysokorizikové systémy, závisí od jeho určeného účelu a vyžaduje právne posúdenie. Nástroj, ktorý študentov hodnotí alebo podľa výsledkov usmerňuje, si takéto posúdenie zaslúži skôr než pomôcka na precvičovanie. Organizačným otázkam správy AI na pracovisku sa venuje článok <a href="article.php?slug=ai-governance-klinicka-prax-nefrologia">UI v klinickej praxi: správa, pracovné postupy a ľudský dohľad</a>.</p>
<h2>Kde by mohla pomôcť nefrologická výučba: návrhy na overenie</h2>
<p>Nasledujúce príklady sú návrhy. Žiadna z citovaných štúdií ich neskúmala, ich účinnosť nie je známa a pred zavedením by mali prejsť pilotným overením. Vychádzajú z toho, čo spracované práce naznačujú: AI ako zdroj podrobnejšieho prvého návrhu spätnej väzby, obsah kontrolovaný odborníkom a hodnotenie zručností na novom prípade bez pomoci AI.</p>
<p><strong>Inteligentný tútor pre nefrológiu.</strong> Lekár v špecializačnej príprave by riešil otázky z oblasti CKD, porúch vnútorného prostredia alebo dialýzy a tútor by namiesto hotovej odpovede kládol doplňujúce otázky a odkazoval na príslušnú pasáž odporúčania. Taká úprava zodpovedá verzii s ochrannými pokynmi z experimentu Bastaniho a spol. [9]. Spätnú väzbu k otázkam by vopred skontroloval nefrológ a zaznamenávalo by sa, kedy model odporúčanie skreslil. Praktickú skúsenosť s otázkami tvorenými AI opisuje článok <a href="article.php?slug=otazky-umelej-inteligencie-odborne-skusky">Ako obstáli skúškové otázky vytvorené umelou inteligenciou pri hodnotení chirurgmi</a>.</p>
<p><strong>Simulácia intradialyzačnej hypotenzie pre sestry.</strong> Vetvený scenár by sestre postupne ukazoval vývoj tlaku krvi, príznaky a parametre ultrafiltrácie a po každom rozhodnutí by vysvetlil jeho dôsledky. Obsah by musel zodpovedať miestnemu ošetrovateľskému štandardu dialyzačného strediska a schváliť by ho mal nefrológ s vedúcou sestrou. Metaanalýza Ho a spol. naznačuje prínos generatívnej AI práve pri zručnostiach študentov ošetrovateľstva [2], prenos na sestry v dialyzačnej praxi však nikto neoveroval.</p>
<p><strong>Vetvená kazuistika infekcie pri CKD a dávkovanie antibiotík.</strong> AI by vytvorila varianty jednej kazuistiky, napríklad pacienta v štádiu G4, pacienta liečeného hemodialýzou a pacienta po transplantácii obličky, s rozhodnutiami o výbere a dávkovaní antibiotika. Dávkovanie by sa kontrolovalo podľa platného súhrnu charakteristických vlastností lieku a kazuistiky by pred použitím overil nefrológ alebo klinický farmakológ. Takéto usporiadanie zodpovedá postupu v štúdii He a spol., v ktorej obsah z AI prešiel odbornou kontrolou a študenti s modelom priamo nepracovali [3]. Zároveň platí jej hlavný výsledok: priemerné skóre sa významne nezlepšilo.</p>
<p>Ak by sa niektorý z návrhov skúšal, odpoveď na podstatnú otázku dá len primerane navrhnuté porovnanie: vstupný test bez AI, rovnako intenzívna kontrolná výučba, záverečné hodnotenie na novom prípade bez prístupu k AI s odstupom niekoľkých týždňov a zaznamenávanie chýb vo výstupoch modelu. Bez toho sa ľahko zamení spokojnosť študentov za učenie.</p>
<h2>Obmedzenia dôkazov</h2>
<p>Žiadna zo spracovaných prác nemerala výsledky u pacientov ani zmenu klinického správania. Štúdia Gonzagu a spol. hodnotí kvalitu textu, nie učenie, a pochádza z jedného vzdelávacieho prostredia [1]. Metaanalýza Ho a spol. je zaťažená veľmi vysokou heterogenitou a bola spracovaná len z abstraktu [2]. Štúdia He a spol. má nevyvážené skupiny, malú silu, vnútorný rozpor v opise pridelenia do skupín a hrubé meradlo s piatimi položkami [3]. Ani jedna práca nesledovala dlhodobé zapamätanie. Výsledky boli získané s konkrétnymi verziami modelov, ktoré sa medzičasom menia, a štúdie s nepriaznivým výsledkom môžu byť v literatúre zastúpené menej. Ani jedna práca sa netýkala nefrológie, prenos na nefrologickú výučbu je preto úsudok, nie zistenie.</p>
<h2>Záver</h2>
<p>Generatívna AI dokáže vytvoriť spätnú väzbu, ktorú odborníci hodnotia častejšie ako konkrétnu a podrobnú než spätnú väzbu pedagógov, a vo výučbe ošetrovateľstva súvisí s lepšími výsledkami pri zručnostiach. Zlepšenie vedomostí sa nepreukázalo a v štúdii o antimikrobiálnej liečbe sa priemerné skóre významne nezmenilo. Dôkazy majú nízku istotu, krátke sledovanie a vysokú heterogenitu. Rozumné je preto používať AI ako kontrolovaný prvý návrh spätnej väzby a materiálov, schopnosti študenta overovať bez nej a každé nasadenie v nefrologickej výučbe chápať ako pilot, ktorý treba zmerať.</p>
<h2>Zdroje</h2>
<ol>
<li><small><em>Marcelo Lima Gonzaga, Marcos Kubrusly, Juliana Silva Arruda, Neusa Goya, Diego Bastos Porto, Damile Pinheiro Machado, Isadora Néri Viana, Ana Beatriz Teófilo Macedo Dos Santos, David M Harris, Hermano Alexandre Lima Rocha. Comparing generative AI and faculty feedback in medical education: A cross-sectional observational study. Medical Teacher. 2026, 1-10. Epub 21. 12. 2026. <a href="https://doi.org/10.1080/0142159X.2026.2775498" target="_blank" rel="noopener noreferrer">DOI 10.1080/0142159X.2026.2775498</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43220063/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.tandfonline.com/doi/full/10.1080/0142159X.2026.2775498" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Mei-Chen Ho, Ya-Ling Tzeng, Shao-Yun Chien, Yi-Tseng Tsai, Yu-Chia Chang, Rong-Sian Dai. Effects of generative AI modalities on nursing students' learning outcomes: A systematic review and meta-analysis of randomized controlled trials. Nurse Education Today. 2026, 170, 107562. <a href="https://doi.org/10.1016/j.nedt.2026.107562" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.nedt.2026.107562</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43211418/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.sciencedirect.com/science/article/pii/S0260691726005903" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Jia He, Yufeng Liu, Jinque Luo, Ziwei Deng, Xiaolin Liao, Neng Liu, Yueping Jiang, Aimin Wang, Shao Liu. Implementing the AI-PLA teaching philosophy in antimicrobial education: An exploratory evaluation of student acceptance and learning outcomes. Medicine (Baltimore). 2026, 105(51), e52007. <a href="https://doi.org/10.1097/MD.0000000000052007" target="_blank" rel="noopener noreferrer">DOI 10.1097/MD.0000000000052007</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43210600/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ovid.com/jnls/md-journal/fulltext/10.1097/md.0000000000052007~implementing-the-ai-pla-teaching-philosophy-in-antimicrobial" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Juan Li, Kaiyu Yin, Yida Wang, Xiaoqin Jiang, Dongxu Chen. Effectiveness of generative artificial intelligence-based teaching versus traditional teaching methods in medical education: a meta-analysis of randomized controlled trials. BMC Medical Education. 2025, 25(1), 1175. <a href="https://doi.org/10.1186/s12909-025-07750-2" target="_blank" rel="noopener noreferrer">DOI 10.1186/s12909-025-07750-2</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40830476/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://bmcmededuc.biomedcentral.com/articles/10.1186/s12909-025-07750-2" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Guanli Xie, Jianglong Liao, Xiaoxia Tang, Han Fu, Duo Liu, Li Deng, Tao Wang, Xin Hong. The impact of generative artificial intelligence on clinical skills and knowledge acquisition in medical undergraduates: a systematic review and meta-analysis. BMC Medical Education. 2026, 26(1), 1144. <a href="https://doi.org/10.1186/s12909-026-09458-3" target="_blank" rel="noopener noreferrer">DOI 10.1186/s12909-026-09458-3</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42163202/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://bmcmededuc.biomedcentral.com/articles/10.1186/s12909-026-09458-3" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Chao Wang, Niuniu Sun, Xinjuan Pan, Pan Liu, Zhujing Ma, Wenyu Wang, Yiming Jin. The impact of integrating generative artificial intelligence into medical education on short-term learning outcomes: a systematic review and meta-analysis of randomized controlled trials. BMC Medical Education. 2026, 26(1), 983. <a href="https://doi.org/10.1186/s12909-026-09320-6" target="_blank" rel="noopener noreferrer">DOI 10.1186/s12909-026-09320-6</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42063033/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://bmcmededuc.biomedcentral.com/articles/10.1186/s12909-026-09320-6" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Nai Ming Lai, Yin Sear Lim, Min Thein Win, Prabal Bhargava, Paraidathathu Thomas, Qi Chwen Ong. The Effectiveness of Artificial Intelligence in Undergraduate Health Professions Education: Systematic Review and Meta-Analysis of Randomized Controlled Trials. JMIR Medical Education. 2026, 12, e88933. <a href="https://doi.org/10.2196/88933" target="_blank" rel="noopener noreferrer">DOI 10.2196/88933</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42085678/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://mededu.jmir.org/2026/1/e88933" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Lu Lu, Tian-Zheng Wang, Xing-Ling Chen, Sheng-Rong Lin, Qiang-Qiang Zhao, Zhi-Guo Wu, Min-Qi Lu, Zhao-Yi Huang, Shi-Hao Ni, Zhong-Qi Yang. AI-Supported Interventions in Health Professions Education: Instructional Component-Informed Systematic Review and Multilevel Meta-Analysis. JMIR Medical Education. 2026, 12, e110601. <a href="https://doi.org/10.2196/110601" target="_blank" rel="noopener noreferrer">DOI 10.2196/110601</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43159711/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://mededu.jmir.org/2026/1/e110601" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Hamsa Bastani, Osbert Bastani, Alp Sungu, Haosen Ge, Özge Kabakcı, Rei Mariman. Generative AI without guardrails can harm learning: Evidence from high school mathematics. Proceedings of the National Academy of Sciences of the United States of America. 2025, 122(26), e2422633122. <a href="https://doi.org/10.1073/pnas.2422633122" target="_blank" rel="noopener noreferrer">DOI 10.1073/pnas.2422633122</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40560616/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.pnas.org/doi/10.1073/pnas.2422633122" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Krzysztof Budzyń, Marcin Romańczyk, Diana Kitala, Paweł Kołodziej, Marek Bugajski, Hans O Adami, Johannes Blom, Marek Buszkiewicz, Natalie Halvorsen, Cesare Hassan, Tomasz Romańczyk, Øyvind Holme, Krzysztof Jarus, Shona Fielding, Melina Kunar, Maria Pellise, Nastazja Pilonis, Michał Filip Kamiński, Mette Kalager, Michael Bretthauer, Yuichi Mori. Endoscopist deskilling risk after exposure to artificial intelligence in colonoscopy: a multicentre, observational study. The Lancet Gastroenterology &amp; Hepatology. 2025, 10(10), 896-903. <a href="https://doi.org/10.1016/S2468-1253(25)00133-5" target="_blank" rel="noopener noreferrer">DOI 10.1016/S2468-1253(25)00133-5</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40816301/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.thelancet.com/journals/langas/article/PIIS2468-1253(25)00133-5/fulltext" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Yuhe Ke, Liyuan Jin, Jasmine Chiat Ling Ong, Arun J Thirunavukarasu, Josip Car, Carol Y Cheung, Yih Chung Tham, Daniel Shu Wei Ting, Marcus Eng Hock Ong, Scott Compton, Aditee Narayan, Pearse A Keane, Tien Yin Wong, David W Bates, Patrick Tan, Nan Liu. AI-induced never-skilling in medical education. Nature Medicine. 2026, 32(6), 1997-2006. <a href="https://doi.org/10.1038/s41591-026-04438-y" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41591-026-04438-y</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42174254/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nature.com/articles/s41591-026-04438-y" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Mikaël Chelli, Jules Descamps, Vincent Lavoué, Christophe Trojani, Michel Azar, Marcel Deckert, Jean-Luc Raynier, Gilles Clowez, Pascal Boileau, Caroline Ruetsch-Chelli. Hallucination Rates and Reference Accuracy of ChatGPT and Bard for Systematic Reviews: Comparative Analysis. Journal of Medical Internet Research. 2024, 26, e53164. <a href="https://doi.org/10.2196/53164" target="_blank" rel="noopener noreferrer">DOI 10.2196/53164</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38776130/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.jmir.org/2024/1/e53164" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Supawadee Suppadungsuk, Charat Thongprayoon, Pajaree Krisanapan, Supawit Tangpanithandee, Oscar Garcia Valencia, Jing Miao, Poemlarp Mekraksakit, Kianoush Kashani, Wisit Cheungpasitporn. Examining the Validity of ChatGPT in Identifying Relevant Nephrology Literature: Findings and Implications. Journal of Clinical Medicine. 2023, 12(17), 5550. <a href="https://doi.org/10.3390/jcm12175550" target="_blank" rel="noopener noreferrer">DOI 10.3390/jcm12175550</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37685617/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.mdpi.com/2077-0383/12/17/5550" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Ken Masters. Ethical use of Artificial Intelligence in Health Professions Education: AMEE Guide No. 158. Medical Teacher. 2023, 45(6), 574-584. <a href="https://doi.org/10.1080/0142159X.2023.2186203" target="_blank" rel="noopener noreferrer">DOI 10.1080/0142159X.2023.2186203</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36912253/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.tandfonline.com/doi/full/10.1080/0142159X.2023.2186203" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Ken Masters, Heather MacNeil, Jennifer Benjamin, Tamara Carver, Kataryna Nemethy, Sofia Valanci-Aroesty, David C M Taylor, Brent Thoma, Thomas Thesen. Artificial Intelligence in Health Professions Education assessment: AMEE Guide No. 178. Medical Teacher. 2025, 47(9), 1410-1424. <a href="https://doi.org/10.1080/0142159X.2024.2445037" target="_blank" rel="noopener noreferrer">DOI 10.1080/0142159X.2024.2445037</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39787028/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.tandfonline.com/doi/full/10.1080/0142159X.2024.2445037" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Nariadenie Európskeho parlamentu a Rady (EÚ) 2024/1689 z 13. júna 2024, ktorým sa stanovujú harmonizované pravidlá v oblasti umelej inteligencie (akt o umelej inteligencii). Úradný vestník Európskej únie L, 12. 7. 2024. <a href="https://eur-lex.europa.eu/eli/reg/2024/1689/oj" target="_blank" rel="noopener noreferrer">EUR-Lex</a></em></small></li>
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
    'log_prefix' => 'add_generativna-ai-spatna-vazba-nacvik-zrucnosti-medicinske-vzdelavanie_article',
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
