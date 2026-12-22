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
    'title'        => 'Antikoagulácia pri venóznom tromboembolizme v pokročilej CKD: odporúčanie UKKA 2026 a slovenské SPC',
    'slug'         => 'antikoagulacia-vte-pokrocila-ckd-ukka',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Britské odporúčanie UKKA pri VTE v CKD G4 až G5D: dávkovanie podľa Cockcroftovho-Gaultovho klírensu (1A), apixaban v G4, na dialýze heparíny a VKA. Väčšina návrhov má stupeň 2C alebo 2D.',
    'content'      => <<<'HTML'
<p>Britská obličková spoločnosť UK Kidney Association (UKKA) vydala v septembri 2026 klinické odporúčanie o antikoagulačnej liečbe venózneho tromboembolizmu (VTE) u dospelých s pokročilou chronickou chorobou obličiek (CKD), teda v štádiu G4, G5 bez dialýzy a u pacientov liečených hemodialýzou alebo peritoneálnou dialýzou [1]. Rieši výber vzorca na dávkovanie, dávku nízkomolekulového heparínu (LMWH), meranie anti-Xa aktivity, použitie priamych perorálnych antikoagulancií (DOAC) a tromboprofylaxiu hospitalizovaných pacientov.</p>
<p>Hodnota odporúčania je v štruktúre, nie v sile dôkazov. Silný stupeň 1 majú v súhrnnej tabuľke iba tri odporúčania: dávkovanie antikoagulancií podľa klírensu kreatinínu vypočítaného Cockcroftovým-Gaultovým vzorcom (1A), sledovanie warfarínu pomocou INR (1A) a hodnotenie kontroly warfarínu časom v terapeutickom rozmedzí (1B). Všetko ostatné sú slabšie návrhy (stupeň 2) opreté o observačné údaje alebo o konsenzus expertov získaný Delphi metódou. Pre slovenského lekára je dôležité aj to, že viaceré britské návrhy idú za rámec súhrnu charakteristických vlastností lieku (SPC), ktorý v Slovenskej republike platí pre centrálne registrované antikoagulanciá v znení Európskej agentúry pre lieky (EMA).</p>
<figure>
<a href="img/antikoagulacia-venozny-tromboembolizmus-pokrocila-ckd-ukka.webp" rel="noopener noreferrer" target="_blank"><img src="img/antikoagulacia-venozny-tromboembolizmus-pokrocila-ckd-ukka.webp" alt="Priesvitná dolná končatina s hlbokými žilami a malou krvnou zrazeninou, v pozadí dve obličky." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna k venóznemu tromboembolizmu pri pokročilej chronickej chorobe obličiek. Nejde o snímku konkrétneho pacienta ani prípravku.</figcaption>
</figure>
<h2>Prečo je pokročilá CKD pri VTE osobitný problém</h2>
<p>Riziko VTE stúpa s klesajúcou funkciou obličiek a pacienti s CKD, ktorí VTE prekonajú, majú vyššiu mortalitu ako pacienti s normálnou funkciou obličiek. Podľa observačných údajov, ktoré odporúčanie zhŕňa, je výskyt pľúcnej embólie (PE) a hlbokej venóznej trombózy (HVT) osobitne vysoký u dialyzovaných, vyšší pri hemodialýze ako pri peritoneálnej dialýze, najmä pri centrálnom venóznom katétri [1]. Na druhej strane CKD približne 1,5-násobne zvyšuje riziko veľkého krvácania a podľa údajov štúdie DOPPS, ktoré odporúčanie cituje, prekoná veľké krvácanie do troch rokov od začiatku dialýzy až jeden zo siedmich pacientov [1]. Každé rozhodnutie o antikoagulácii je preto kompromisom medzi dvoma zvýšenými rizikami.</p>
<p>Druhým problémom je chýbajúci dôkazový základ. Registračné štúdie DOAC pri VTE vylúčili pacientov s klírensom kreatinínu (CrCl) pod 30 ml/min; v štúdii AMPLIFY s apixabanom bola hranica 25 ml/min a dialyzovaní pacienti sa nezúčastnili [1, 4, 18]. Výsledok štúdie AMPLIFY s 5 395 pacientmi, v ktorej mal apixaban oproti enoxaparínu s warfarínom porovnateľnú účinnosť a menej veľkého krvácania (0,6 % oproti 1,8 %; relatívne riziko 0,31; 95 % interval spoľahlivosti [IS] 0,17 až 0,55), sa preto na dialyzovaného pacienta preniesť nedá [4]. Systematický prehľad autorov odporúčania z roku 2022 našiel medzi 14 503 záznamami 53 vhodných prác. V randomizovaných štúdiách pri CrCl 30 až 50 ml/min DOAC v porovnaní s warfarínom významne neznížili recidívu VTE (relatívne riziko 0,68; 95 % IS 0,42 až 1,11), ale znížili krvácanie (relatívne riziko 0,65; 95 % IS 0,45 až 0,94). Pre CrCl pod 30 ml/min boli k dispozícii takmer výlučne observačné práce [2].</p>

<h2>Ako odporúčanie vzniklo a ako čítať jeho stupne</h2>
<p>Systematická rešerš bola registrovaná v databáze PROSPERO (CRD42020219449), pokrývala databázy EMBASE, Ovid MEDLINE a CINAHL do 1. marca 2024 a abstrakty aj plné texty posudzovali vždy dvaja autori [1]. Tam, kde dôkazy chýbali, sa odporúčanie opiera o modifikovanú Delphi metódu. Prvé dve kolá dokončilo 21 britských kardiológov, nefrológov a hematológov, ktorí hodnotili 160 výrokov. Konsenzus na zaradenie do odporúčania dosiahlo 72 výrokov, okrem iného redukcia terapeutickej dávky LMWH, sledovanie minimálnej (trough) anti-Xa aktivity a použitie apixabanu mimo registrácie pri fibrilácii predsiení [3].</p>
<p>UKKA používa dvojstupňovú silu odporúčania a štvorstupňovú kvalitu dôkazov. Stupeň 1 („odporúčame“) znamená, že prínos jasne prevažuje nad rizikom takmer u všetkých pacientov; stupeň 2 („navrhujeme“) znamená vyrovnanejší alebo neistý pomer. Písmeno A označuje konzistentné randomizované štúdie, B randomizované štúdie s vážnymi nedostatkami, C observačné štúdie a D iba kazuistiky alebo názor expertov [1]. Stupeň 2D je teda formalizovaný názor skúsených klinikov.</p>
<p>Medzi súhrnnou tabuľkou a podrobným textom publikácie sú drobné nezrovnalosti v stupňoch (napríklad pri redukcii enoxaparínu v štádiu G5 2C oproti 2D) a v slovesách „navrhujeme“ a „odporúčame“ pri tromboprofylaxii [1]. Klinický zmysel nemenia, pri citovaní konkrétneho stupňa je však potrebná opatrnosť.</p>

<h2>Odporúčanie 1.1: dávkovanie podľa Cockcroftovho-Gaultovho klírensu</h2>
<p>Pre DOAC, LMWH aj fondaparinux UKKA odporúča určovať dávku podľa CrCl vypočítaného Cockcroftovým-Gaultovým vzorcom (stupeň 1A). Pre antagonisty vitamínu K (VKA) považuje Delphi panel za primeranú eGFR podľa aktuálneho vzorca odporúčaného britskou inštitúciou NICE [1]. Argument je jednoduchý: registračné štúdie DOAC, LMWH a fondaparinuxu určovali úpravu dávky podľa Cockcroftovho-Gaultovho CrCl, nie podľa eGFR, a SPC tieto hranice prevzali. SPC edoxabanu to uvádza výslovne a vzorec aj prikladá [8].</p>
<p>Rozdiel medzi vzorcami nie je akademický. V registri ORBIT-AF II s pacientmi s fibriláciou predsiení sa pri CKD zhodovali CrCl a eGFR pri rozhodnutí o dávke DOAC iba u 79,9 až 80,7 % z 2 184 pacientov. Nesprávne zaradenie dávky bolo najčastejšie pri rivaroxabane (41,9 % používateľov), menej pri dabigatrane (5,7 %) a apixabane (4,6 %). Pacienti s CKD, ktorí dostali pre použitie eGFR nižšiu dávku, ako by zodpovedalo CrCl, mali po roku vyššie riziko veľkých kardiovaskulárnych a neurologických príhod (upravený pomer rizík [HR] 2,93; 95 % IS 1,08 až 7,92) [5]. Ide o asociáciu z registra pri inej indikácii, ukazuje však, že eGFR indexovaná na 1,73 m² a CrCl v ml/min nie sú zameniteľné.</p>
<p>Sérový kreatinín ovplyvňuje svalová hmota, strava, hydratácia a lieky a pri akútnom poškodení obličiek (AKI) neodráža aktuálnu filtráciu [1]. Pri obezite sa britský okrúhly stôl NHS England prikláňal k upravenej telesnej hmotnosti s koeficientom 0,4, bez zhody, od akej hmotnosti ju použiť [1].</p>

<h2>Liečba akútneho VTE v štádiu G4</h2>
<p>Pri eGFR 15 až 29 ml/min/1,73 m² UKKA navrhuje štyri rovnocenné možnosti [1]:</p>
<ul>
<li>apixaban 10 mg dvakrát denne sedem dní, potom 5 mg dvakrát denne (2B),</li>
<li>edoxaban 30 mg raz denne po najmenej piatich dňoch LMWH (2B),</li>
<li>samotný LMWH, teda dalteparín, enoxaparín alebo tinzaparín (2C),</li>
<li>LMWH alebo nefrakcionovaný heparín (UFH) s VKA aspoň päť dní a do dosiahnutia INR ≥ 2,0 v dvoch po sebe idúcich meraniach, potom samotný VKA (2B).</li>
</ul>
<p>Rivaroxaban v zozname chýba, hoci SPC jeho použitie pri CrCl 15 až 29 ml/min s opatrnosťou pripúšťa a pri VTE uvádza plnú úvodnú dávku 15 mg dvakrát denne tri týždne [7]. Delphi panel mal výhrady práve k tejto vysokej úvodnej dávke [1]. Autori odporúčania sa opierajú aj o randomizovanú štúdiu COBRRA s 2 760 pacientmi s akútnym VTE. V nej sa klinicky významné krvácanie počas troch mesiacov vyskytlo u 3,3 % pacientov liečených apixabanom (44 z 1 345) a u 7,1 % liečených rivaroxabanom (96 z 1 355), relatívne riziko 0,46 (95 % IS 0,33 až 0,65) [19]. Podľa UKKA štúdia nezahŕňala pacientov s CrCl pod 30 ml/min [1]. Prenos jej výsledku do štádia G4 je teda interpretácia autorov, nie priamy dôkaz.</p>
<p>Apixaban je medzi DOAC najmenej závislý od obličiek, obličkami sa vylučuje asi 27 % jeho celkového klírensu [1, 6]. Pri ťažkej poruche funkcie obličiek (CrCl 15 až 29 ml/min) je plocha pod krivkou koncentrácie (AUC) podľa SPC o 44 % vyššia ako pri normálnej funkcii, maximálna koncentrácia sa nemení [6]. Edoxaban sa obličkami vylučuje asi z 50 % a pri CrCl pod 30 ml/min stúpa jeho AUC o 72 % [8]. Dabigatran má najvyšší podiel obličkovej eliminácie, UKKA ho uvádza okolo 80 %, a pri CrCl pod 30 ml/min je kontraindikovaný [1, 9].</p>
<p>Pri LMWH v štádiu G4 UKKA navrhuje zvážiť úvodnú redukciu dávky: dalteparín o tretinu na 133 IU/kg denne (2D), enoxaparín na 1 mg/kg raz denne (2C) a tinzaparín o tretinu na 125 IU/kg denne (2D) [1]. Pri enoxaparíne to zodpovedá SPC, ktoré pre CrCl 15 až 30 ml/min uvádza liečebnú dávku 100 IU/kg (1 mg/kg) raz denne [10]. Dôkazy pre redukciu sú nepriame. Retrospektívne práce pri hemodialýze aj pri eGFR pod 30 ml/min neukázali jasný rozdiel vo veľkom krvácaní medzi LMWH a UFH, kým štúdia so zníženou funkciou obličiek pri dalteparíne v dávke 100 IU/kg dvakrát denne opísala jeho kumuláciu [1]. Súčasťou každého z týchto rozhodnutí má byť spoločné rozhodovanie s pacientom (2C), na ktoré autori pripravili aj štruktúrovaný zoznam otázok [1].</p>

<h2>Štádium G5 a dialýza: heparíny a VKA, nie DOAC</h2>
<p>Pri eGFR pod 15 ml/min/1,73 m² bez dialýzy aj pri hemodialýze a peritoneálnej dialýze odporúčanie pri akútnom VTE navrhuje LMWH (2D), UFH (2D) alebo LMWH či UFH s prechodom na VKA (2B), opäť so zvážením redukcie LMWH na rovnaké dávky ako v štádiu G4 [1]. Infúzia UFH je podľa autorov vhodná len pre hospitalizovaných, vyžaduje priebežné sledovanie, nesie riziko nestabilnej antikoagulácie a vyššie riziko heparínom indukovanej trombocytopénie (HIT) ako alternatívy [1]. Hodnoteniu podozrenia na HIT sa venuje <a href="article.php?slug=4t-skore-heparinom-indukovana-trombocytopenia">článok o skóre 4T</a>.</p>
<p>Najdôležitejšie je, čo v odporúčaní pre štádium G5 a dialýzu chýba: apixaban na liečbu akútneho VTE. Delphi panel sa na ňom nezhodol pre neistotu, či používať nasycovaciu dávku 10 mg dvakrát denne a akú udržiavaciu dávku zvoliť [1]. Pritom observačné údaje sú v prospech apixabanu pomerne konzistentné:</p>
<ul>
<li>V analýze piatich amerických databáz poistných udalostí s 29 790 pacientmi s VTE a CKD mal apixaban v porovnaní s warfarínom nižšie riziko recidívy VTE (HR 0,78; 95 % IS 0,66 až 0,92) aj veľkého krvácania (HR 0,76; 95 % IS 0,65 až 0,88). Štádium G4 tvorilo 12,8 % a štádium G5 alebo dialýza 12,0 % súboru a štádium CKD účinok významne nemenilo [15].</li>
<li>V registri USRDS s 12 206 dialyzovanými pacientmi bol apixaban počas šiestich mesiacov spojený s nižším rizikom recidívy VTE (HR 0,58; 95 % IS 0,43 až 0,77) a veľkého krvácania (HR 0,78; 95 % IS 0,62 až 0,98), mortalita sa nelíšila (HR 1,04; 95 % IS 0,94 až 1,16) [16].</li>
<li>V inej analýze USRDS (2 302 pacientov s apixabanom a 9 263 s warfarínom) bol apixaban spojený s nižším rizikom veľkého krvácania (HR 0,81; 95 % IS 0,70 až 0,94), intrakraniálneho krvácania (HR 0,69; 95 % IS 0,48 až 0,98) a krvácania do tráviaceho traktu (HR 0,82; 95 % IS 0,69 až 0,96), bez rozdielu v recidíve VTE a mortalite [17]. Podľa UKKA polovica pacientov užívala 5 mg a 40,5 % 2,5 mg dvakrát denne [1].</li>
<li>V retrospektívnej multicentrickej kohorte s 203 pacientmi s ťažkou CKD alebo na dialýze bolo klinicky významné krvácanie častejšie pri štandardnej dávke 5 mg dvakrát denne ako pri 2,5 mg dvakrát denne (14,4 % oproti 3,8 %; p = 0,02), recidíva VTE bola podobná (6,4 % oproti 7,7 %) [18]. Súbor bol malý a skupina so štandardnou dávkou častejšie dostala aj nasycovaciu dávku [1, 18].</li>
</ul>
<p>Všetky tieto práce sú retrospektívne, porovnania s warfarínom nemajú údaje o kvalite kontroly INR a väčšinou ani spoľahlivé informácie o dávke apixabanu [1]. Konzistentný signál menej krvácania pri apixabane je preto hypotézou podporenou observačnými údajmi, nie dôkazom, ktorý by umožnil určiť dávku. Prospektívna štúdia VERDICT (NCT02664155), ktorá mala skúmať znížené dávky DOAC pri CrCl 15 až 50 ml/min, bola pre nedostatočný nábor ukončená [1].</p>

<h2>Farmakokinetika apixabanu na hemodialýze</h2>
<p>V najčastejšie citovanej štúdii ustáleného stavu sedem hemodialyzovaných pacientov užívalo apixaban 2,5 mg dvakrát denne osem dní. Medzi prvým a ôsmym dňom stúpla AUC za 24 hodín z 628 na 2 054 ng·h/ml a minimálna koncentrácia zo 45 na 132 ng/ml. Hemodialýza odstránila iba 4 % liečiva. Po vymývacom období dostalo päť pacientov 5 mg dvakrát denne a AUC stúpla na 6 045 ng·h/ml, minimálna koncentrácia na 218 ng/ml, teda nad 90. percentil pre túto dávku pri zachovanej funkcii obličiek [20]. Autori z toho vyvodili, že 2,5 mg dvakrát denne zodpovedá expozícii štandardnej dávky pri normálnej funkcii obličiek a 5 mg dvakrát denne vedie k supraterapeutickým hladinám [20].</p>
<p>Novšie údaje tento záver neprijímajú bez výhrad. Vo farmakokinetickej podštúdii randomizovanej štúdie RENAL-AF bol medián AUC za 12 hodín v ustálenom stave 2 475 ng·h/ml pri 5 mg a 1 269 ng·h/ml pri 2,5 mg dvakrát denne a koncentrácie sa medzi pacientmi s krvácaním a bez neho výrazne prekrývali [21]. UKKA podľa dostupných prác uvádza, že pri rovnakej dávke sa expozícia apixabanu medzi hemodialyzovanými pacientmi a pacientmi s CrCl 15 až 60 ml/min bez dialýzy výrazne nelíšila a že peritoneálna dialýza je pravdepodobne spojená s vyššou expozíciou [1]. SPC dopĺňa, že po jednorazovej dávke 5 mg podanej hneď po hemodialýze bola AUC o 36 % vyššia ako pri normálnej funkcii obličiek a hemodialýza začatá dve hodiny po podaní znížila AUC o 14 %, čo zodpovedá dialyzačnému klírensu 18 ml/min [6]. Dialýza teda apixaban spoľahlivo neodstráni a pri predávkovaní ju SPC za účinný spôsob eliminácie nepovažuje [6].</p>
<p>Malá štúdia teda podporuje nižšiu dávku, rozsiahlejšie farmakokinetické údaje však ukazujú veľkú variabilitu a slabý vzťah medzi hladinou a krvácaním. Hranica medzi dostatočnou a nadmernou expozíciou pri akútnej PE na dialýze zostáva neznáma.</p>

<h2>Kontext z fibrilácie predsiení: RENAL-AF a AXADIA-AFNET 8</h2>
<p>Jediné randomizované údaje o apixabane pri hemodialýze pochádzajú z prevencie cievnej mozgovej príhody pri fibrilácii predsiení, teda z inej indikácie s inou dávkou a inou dĺžkou liečby. Štúdia RENAL-AF randomizovala 154 hemodialyzovaných pacientov na apixaban 5 mg dvakrát denne (2,5 mg pri veku ≥ 80 rokov alebo hmotnosti ≤ 60 kg) alebo warfarín. Pre problémy s náborom bola predčasne ukončená. Čas v terapeutickom rozmedzí (TTR) pri warfaríne bol iba 44 %. Ročný výskyt veľkého alebo klinicky významného krvácania menšieho rozsahu bol 32 % pri apixabane a 26 % pri warfaríne (HR 1,20; 95 % IS 0,63 až 2,30), autori však sami uvádzajú, že štúdia nemala dostatočnú silu na záver [21].</p>
<p>Štúdia AXADIA-AFNET 8 porovnávala u 97 hemodialyzovaných pacientov apixaban 2,5 mg dvakrát denne s fenprokumónom (cieľové INR 2,0 až 3,0). Kombinovaný bezpečnostný ukazovateľ, teda veľké krvácanie, klinicky významné krvácanie menšieho rozsahu alebo úmrtie, nastal u 45,8 % pacientov s apixabanom a 51,0 % s fenprokumónom (HR 0,93; 95 % IS 0,53 až 1,65). Noninferiorita sa štatisticky nepotvrdila (p = 0,157) a TTR pri fenprokumóne bol 50,7 % [22]. Pre VTE z oboch štúdií vyplýva, že krvácanie je u dialyzovaných pacientov na antikoagulácii veľmi časté, VKA sa u nich riadia ťažko a randomizované údaje o dávke apixabanu chýbajú. Podrobnejšie sa fibrilácii predsiení pri CKD venuje <a href="article.php?slug=fibrilacia-predsieni-ckd-liecba">samostatný článok</a>.</p>

<h2>Hemodialyzačný okruh a predĺžená liečba</h2>
<p>Pri pacientovi na hemodialýze s terapeutickou antikoaguláciou UKKA navrhuje začať dialýzu bez dodatočnej antikoagulácie okruhu (2D). Opiera sa o malú štúdiu, podľa ktorej je u pacientov na perorálnej antikoagulácii dialýza bez heparínu možná, a o konsenzus panelu [1]. Pri profylaktickej dávke LMWH sa antikoagulácia okruhu podáva podľa bežného protokolu (2D) [1].</p>
<p>O predĺženej antikoagulácii po úvodnej liečebnej fáze (zvyčajne po troch až šiestich mesiacoch) sa má rozhodovať individuálne a spolu s pacientom, pretože recidíva VTE aj krvácanie sú v tejto populácii častejšie ako v štúdiách s bežnou populáciou (2D) [1]. Ak sa liečba predlžuje, UKKA navrhuje [1]:</p>
<ul>
<li>u pacienta na čakacej listine na transplantáciu obličky od zosnulého darcu VKA, pretože jeho účinok sa dá pred neplánovanou operáciou rýchlo zvrátiť a čakať na vylúčenie DOAC nie je možné (2D),</li>
<li>pri warfaríne s TTR nad 65 % pokračovať vo warfaríne s cieľovým INR 2,5 (2B),</li>
<li>pri TTR pod 65 % zvážiť prechod na nízku dávku DOAC: v štádiu G4 apixaban 2,5 mg dvakrát denne, rivaroxaban 10 mg raz denne alebo edoxaban 30 mg raz denne, v štádiu G5 a na dialýze apixaban 2,5 mg dvakrát denne,</li>
<li>pri pacientovi v štádiu G4, ktorý už užíva DOAC, prejsť na nižšiu dávku sekundárnej prevencie (2C).</li>
</ul>
<p>Dôraz na TTR má praktický dôvod. Štúdie pri ťažkej CKD a dialýze uvádzajú TTR prevažne od 44 do 62 %; nad 65 % sa dostali práce zo Švédska a Holandska, kde je kontrola antikoagulácie dobrá aj v bežnej populácii [1]. Odporúčanie preto navrhuje dohodnúť s pacientom miesto merania INR (2D) a pri TTR pod 65 % antikoaguláciu prehodnotiť so zreteľom na adherenciu, kognitívne funkcie a interakcie (2C) [1].</p>

<h2>Transplantovaní pacienti s eGFR 15 až 29 ml/min/1,73 m²</h2>
<p>Pre príjemcov transplantovanej obličky s eGFR 15 až 29 ml/min/1,73 m² UKKA navrhuje apixaban v plnej dávke ako pri VTE (10 mg dvakrát denne sedem dní, potom 5 mg dvakrát denne; 2C), LMWH (2C) alebo LMWH či UFH s VKA (2B) [1]. Edoxaban v tejto skupine neuvádza, pretože údaje o ňom chýbajú [1]. Interakcia s takrolimom a cyklosporínom cez CYP3A4 a P-glykoproteín je teoreticky významná. Malé observačné súbory, ktoré odporúčanie cituje, však nenašli u príjemcov transplantovanej obličky na kalcineurínových inhibítoroch hladiny apixabanu a rivaroxabanu mimo rozsahu známeho z registračných štúdií a nenaznačili viac krvácania pri DOAC ako pri VKA [1]. Ide o desiatky až nízke stovky pacientov, bezpečnosť teda nepotvrdzujú.</p>

<h2>Tromboprofylaxia u akútne chorých hospitalizovaných pacientov</h2>
<p>Pri akútnom internom ochorení v štádiu G4 UKKA navrhuje LMWH alebo UFH a pri CrCl nad 20 ml/min aj fondaparinux (2C). Konkrétne dávky (2D) sú: dalteparín 2 500 IU raz denne, tinzaparín 2 500 až 3 500 IU raz denne, enoxaparín 20 mg raz denne, UFH 5 000 IU dvakrát až trikrát denne subkutánne a fondaparinux 1,5 mg raz denne [1]. V štádiu G5 a na dialýze platí to isté bez fondaparinuxu [1]. Dávka enoxaparínu 20 mg pri CrCl 15 až 30 ml/min zodpovedá SPC [10]. SPC fondaparinuxu uvádza pri CrCl pod 20 ml/min kontraindikáciu a pri CrCl 20 až 50 ml/min dávku 1,5 mg [11], britský návrh je s ním teda v súlade.</p>
<p>Dôkazy sú tu tiež slabé. Väčšina prác sledovala profylaktické dávky iba štyri až desať dní, takže nie je jasné, či pri dlhšej hospitalizácii nedochádza ku kumulácii [1]. V jednom americkom projekte zlepšovania kvality mali pacienti s CrCl pod 30 ml/min pri profylaxii enoxaparínom vyššie riziko veľkého krvácania ako pri UFH (relatívne riziko 4,68; 95 % IS 1,06 až 20,59). Išlo však o dávku 30 mg raz denne, nie o 20 mg, ktoré uvádza európske SPC [1, 10, 25].</p>

<h2>Anti-Xa aktivita: čo, kedy a s akou istotou</h2>
<p>Pri terapeutickej dávke LMWH v pokročilej CKD možno podľa UKKA zvážiť meranie minimálnej (trough) anti-Xa aktivity (2C). Ak sa meria, vzorka sa má odobrať pred ďalšou dávkou, a to do piatej dávky od začiatku liečby a po každej zmene dávky, a po stabilizácii zvážiť týždenné kontroly (2D). Cieľová minimálna aktivita je pod 0,3 IU/ml (2D). Pri profylaktických dávkach UKKA meranie anti-Xa neodporúča (2D) [1]. Delphi panel sa zhodol iba na minimálnej hodnote, pretože vrcholovú hodnotu ovplyvňuje presné načasovanie odberu a medzi pacientmi sa výrazne líši. Minimálna hodnota lepšie zachytí kumuláciu [1, 3].</p>
<p>Tu sa britské odporúčanie rozchádza s inými. Americká hematologická spoločnosť (ASH) v odporúčaní z roku 2018 navrhuje pri CrCl pod 30 ml/min dávku LMWH neupravovať podľa anti-Xa aktivity (podmienené odporúčanie). Namiesto toho navrhuje zvážiť dávku upravenú podľa SPC alebo prechod na antikoagulans s menšou obličkovou elimináciou [14]. Systematický prehľad z roku 2025 zahrnul 48 štúdií, všetky s vysokým rizikom skreslenia. Päť z nich ukázalo pri sledovaní anti-Xa aj bez neho porovnateľný výskyt krvácania a trombózy, korelácia hladín s klinickými príhodami bola slabá alebo žiadna a autori uzavreli, že meranie anti-Xa nie je v súčasnosti opodstatnené [24]. V jednocentrovej kohorte s 499 pacientmi so zníženou funkciou obličiek viedla vopred plánovaná redukcia dávky LMWH k hladinám v cieľovom rozmedzí iba u 19 % pacientov a hladina anti-Xa nesúvisela s krvácaním, trombózou ani úmrtím [23].</p>
<p>Britské odporúčanie preto opiera svoj návrh najmä o konsenzus expertov a o jednocentrovú analýzu pacientov liečených dalteparínom, v ktorej bola minimálna anti-Xa aktivita vyššia u pacientov s krvácaním a medián času do kumulácie (minimálna hodnota nad 0,25 IU/ml) bol 19 dní [1]. Hranica 0,3 IU/ml je však pracovná hodnota z konsenzu, nie validovaný cieľ. Pre DOAC UKKA rutinné meranie hladín neodporúča, okrem situácií s osobitným dôvodom, napríklad pri interakcii (2C) [1].</p>

<h2>Kde sa britské odporúčanie rozchádza so slovenským SPC</h2>
<p>DOAC, fondaparinux (Arixtra) a niektoré enoxaparíny, napríklad Inhixa, sú v Európskej únii registrované centrálne, takže ich SPC v znení EMA platí aj na Slovensku. Pri národne registrovaných LMWH treba vychádzať zo SPC konkrétneho prípravku. Pri ich porovnaní s návrhmi UKKA treba rozlišovať tri situácie: súlad so SPC, použitie, ktoré SPC „neodporúča“ (mimo registrácie), a použitie, ktoré SPC výslovne kontraindikuje.</p>
<div class="table-responsive" role="region" aria-label="Porovnanie návrhov UKKA so SPC EMA" tabindex="0"><table>
<caption>Návrhy UKKA pri pokročilej CKD v porovnaní so SPC v znení EMA</caption>
<thead><tr><th scope="col">Liečivo a situácia</th><th scope="col">Návrh UKKA [1]</th><th scope="col">SPC EMA</th><th scope="col">Vzťah k SPC</th></tr></thead>
<tbody>
<tr><th scope="row">Apixaban, liečba VTE, CrCl 15 až 29 ml/min</th><td>10 mg 2× denne 7 dní, potom 5 mg 2× denne (2B)</td><td>použiť s opatrnosťou, dávka bez úpravy [6]</td><td>v súlade</td></tr>
<tr><th scope="row">Apixaban, CrCl pod 15 ml/min alebo dialýza</th><td>akútna liečba neodporúčaná pre chýbajúcu zhodu; sekundárna prevencia 2,5 mg 2× denne (2D)</td><td>nie sú klinické skúsenosti, neodporúča sa [6]</td><td>sekundárna prevencia mimo registrácie, nie kontraindikácia</td></tr>
<tr><th scope="row">Rivaroxaban, CrCl 15 až 29 ml/min</th><td>akútna liečba nezaradená; predĺžená prevencia 10 mg raz denne (2C)</td><td>použiť s opatrnosťou; pod 15 ml/min neodporúča sa [7]</td><td>UKKA je prísnejšie ako SPC</td></tr>
<tr><th scope="row">Edoxaban, CrCl 15 až 29 ml/min</th><td>30 mg raz denne po najmenej 5 dňoch LMWH (2B)</td><td>30 mg raz denne pri CrCl 15 až 50 ml/min; pod 15 ml/min a na dialýze neodporúča sa [8]</td><td>v súlade</td></tr>
<tr><th scope="row">Dabigatran, CrCl pod 30 ml/min</th><td>nepoužívať</td><td>kontraindikácia [9]</td><td>v súlade</td></tr>
<tr><th scope="row">Enoxaparín, liečba VTE, CrCl 15 až 30 ml/min</th><td>1 mg/kg raz denne (2C)</td><td>100 IU/kg (1 mg/kg) raz denne [10]</td><td>v súlade</td></tr>
<tr><th scope="row">Enoxaparín, liečba VTE, CrCl pod 15 ml/min a dialýza</th><td>1 mg/kg raz denne (2D)</td><td>neodporúča sa pre nedostatok údajov, okrem antikoagulácie dialyzačného okruhu [10]</td><td>mimo registrácie</td></tr>
<tr><th scope="row">Enoxaparín, profylaxia, CrCl pod 30 ml/min</th><td>20 mg raz denne (2D)</td><td>20 mg raz denne pri CrCl 15 až 30 ml/min; pod 15 ml/min neodporúča sa [10]</td><td>v súlade do 15 ml/min, pod touto hranicou mimo registrácie</td></tr>
<tr><th scope="row">Fondaparinux, profylaxia</th><td>1,5 mg raz denne pri CrCl nad 20 ml/min (2D)</td><td>1,5 mg pri CrCl 20 až 50 ml/min; pod 20 ml/min kontraindikácia [11]</td><td>v súlade</td></tr>
</tbody></table></div>
<p>Najdôležitejší rozdiel sa týka apixabanu pri dialýze. V Spojených štátoch je apixaban pri hemodialýze schválený na liečbu a prevenciu VTE [1]. V Európe SPC pri CrCl pod 15 ml/min a na dialýze uvádza, že nie sú klinické skúsenosti a použitie sa neodporúča [6]. To nie je kontraindikácia v zmysle časti 4.3 SPC, ale použitie mimo registrácie, ktoré má lekár odôvodniť a s pacientom prediskutovať. Rovnaký charakter má návrh enoxaparínu 1 mg/kg denne pri CrCl pod 15 ml/min alebo na dialýze. Naopak, pri dabigatrane je CrCl pod 30 ml/min výslovnou kontraindikáciou [9] a pri fondaparinuxe je ňou CrCl pod 20 ml/min [11]. Dialyzovaný pacient teda pri týchto dvoch liečivách nie je v sivej zóne mimo registrácie, ale v kontraindikácii.</p>
<p>Britské odporúčanie pracuje s dalteparínom, enoxaparínom a tinzaparínom. K nadroparínu sa nevyjadruje a dávky navrhnuté pre iné LMWH sa naň nedajú automaticky preniesť; pri pokročilej CKD treba vychádzať z jeho platného SPC. Dostupnosť a úhrada jednotlivých prípravkov na Slovensku nie sú predmetom tohto prehľadu.</p>

<h2>Porovnanie s ESC a ASH</h2>
<p>Európske odporúčanie ESC z roku 2019 pre pľúcnu embóliu uprednostňuje DOAC pred VKA u pacientov, ktorí sú na ne vhodní, ale pri ťažkej poruche funkcie obličiek DOAC neodporúča [12]. Podľa UKKA ESC zároveň odporúča upravené dávkovanie LMWH pri CrCl 15 až 30 ml/min [1]. Americké odporúčanie ASH z roku 2020 pri primárnej liečbe VTE podmienene uprednostňuje DOAC pred VKA, jeho abstrakt však pokročilú CKD osobitne nespomína [13]. Rozdiel v meraní anti-Xa aktivity oproti ASH z roku 2018 je opísaný vyššie [14]. Všetky tri dokumenty sa zhodujú v tom, že pre CrCl pod 15 ml/min a dialýzu randomizované dôkazy chýbajú.</p>

<h2>Čo z odporúčania vyplýva pre prax</h2>
<p>Pevne podložené je dávkovanie podľa Cockcroftovho-Gaultovho CrCl, nie podľa eGFR. V štádiu G4 sú apixaban v plnej dávke a edoxaban po úvodnom LMWH registrovanými možnosťami, ktoré britský panel považuje za rovnocenné s heparínmi a VKA; rivaroxaban SPC nevylučuje, britský konsenzus ho však medzi možnosti nezaradil.</p>
<p>V štádiu G5 a na dialýze je štandardom podľa UKKA heparín alebo heparín s VKA. Apixaban je tu sľubnou, observačnými údajmi podporenou možnosťou mimo registrácie, pre akútnu fázu bez zhody o dávke. Pri predĺženej liečbe britskí experti navrhujú 2,5 mg dvakrát denne. Ak pacient čaká na transplantáciu od zosnulého darcu, odporúčanie preferuje ľahko zvrátiteľný VKA.</p>

<h2>Limity</h2>
<p>Takmer celé odporúčanie stojí na stupňoch C a D. Väčšina dôkazov o DOAC pri pokročilej CKD pochádza z retrospektívnych amerických databáz poistných udalostí a registrov s rizikom zavádzajúcich faktorov, s neistým zaradením štádia CKD, často bez údajov o dávke a s warfarínom ako komparátorom pri neznámom TTR [1, 15 až 18]. Randomizované údaje o apixabane pri dialýze sú len z fibrilácie predsiení a obe štúdie boli malé [21, 22]. Konsenzus Delphi panelu je britský a odráža britskú prax, napríklad široké používanie dalteparínu a tinzaparínu [3]. Rešerš sa končí 1. marcom 2024 a novšie práce sú zahrnuté len výberovo [1]. Odporúčanie výslovne nerieši AKI, nefrotický syndróm, tehotenstvo, HIT, premosťovanie pri výkonoch ani kontinuálnu venovenóznu hemofiltráciu [1].</p>
<p>Zoznam výskumných priorít, ktorý autori pripojili, je zároveň zoznamom otvorených otázok: účinnosť a bezpečnosť apixabanu a rivaroxabanu v štádiách G4 a G5, na dialýze a po transplantácii, optimálne dávky LMWH a UFH vrátane obéznych pacientov, nízke dávky DOAC na sekundárnu prevenciu a vplyv riadenia dávky podľa anti-Xa na klinické výsledky [1].</p>

<h2>Záver</h2>
<p>Odporúčanie UKKA prináša prvé ucelené pravidlá antikoagulácie pri VTE v pokročilej CKD. Jeho najpevnejšou časťou je dávkovanie podľa Cockcroftovho-Gaultovho klírensu, väčšina ostatných návrhov má charakter odborného konsenzu. Pre slovenskú prax je kľúčové rozlíšiť, či je návrh v súlade so SPC, mimo registrácie, alebo v rozpore s kontraindikáciou. Do výsledkov randomizovaných štúdií rozhoduje individuálne posúdenie rizika trombózy a krvácania a dohoda s pacientom.</p>

<h2>Zdroje</h2>
<ol>
<li><small><em>Kathrine Parker, Albert Power, Kate Bramham, Satarupa Choudhuri, Lauren Hall, Ed Jenkinson, Nicola Lewis, Gregory Y H Lip, Lara Roberts, Huw Roswell, Hannah Stacey, Katherine Stirling, Jecko Thachil, Jung Yin Tsang, Donna Lewis, the guideline authors. Anticoagulation for venous thromboembolism in adults with advanced kidney disease: UK Kidney Association clinical practice guideline. BMC Nephrology. 2026, 27, 763. <a href="https://doi.org/10.1186/s12882-026-05394-y" target="_blank" rel="noopener noreferrer">DOI 10.1186/s12882-026-05394-y</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43199910/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://bmcnephrol.biomedcentral.com/articles/10.1186/s12882-026-05394-y" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kathrine Parker, John Hartemink, Ananya Saha, Roshni Mitra, Penny Lewis, Albert Power, Satarupa Choudhuri, Sandip Mitra, Jecko Thachil. A systematic review of the efficacy and safety of anticoagulants in advanced chronic kidney disease. Journal of Nephrology. 2022, 35(8), 2015-2033. <a href="https://doi.org/10.1007/s40620-022-01413-x" target="_blank" rel="noopener noreferrer">DOI 10.1007/s40620-022-01413-x</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36006608/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/joneph/article/35/8/2015/8326051" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kathrine Parker, John Hartemink, Satarupa Choudhuri, Albert Power, Jung Yin Tsang, Jecko Thachil, Sandip Mitra, Penny Lewis. Development of best practice statements for anticoagulation in advanced kidney disease using the modified Delphi method. Journal of Nephrology. 2026, 39(6), 1238-1245. <a href="https://doi.org/10.1093/joneph/aajag103" target="_blank" rel="noopener noreferrer">DOI 10.1093/joneph/aajag103</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42583885/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/joneph/article/39/6/1238/8759487" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Giancarlo Agnelli, Harry R Buller, Alexander Cohen, Madelyn Curto, Alexander S Gallus, Margot Johnson, Urszula Masiukiewicz, Raphael Pak, John Thompson, Gary E Raskob, Jeffrey I Weitz, AMPLIFY Investigators. Oral apixaban for the treatment of acute venous thromboembolism. The New England Journal of Medicine. 2013, 369(9), 799-808. <a href="https://doi.org/10.1056/NEJMoa1302507" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa1302507</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/23808982/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa1302507" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Ren Jie Robert Yao, DaJuanicia N Holmes, Jason G Andrade, Adeera Levin, Jonathan P Piccini, Christopher B Fordyce. Variability in Nonvitamin K Oral Anticoagulant Dose Eligibility and Adjustment According to Renal Formulae and Clinical Outcomes in Patients With Atrial Fibrillation With and Without Chronic Kidney Disease: Insights From ORBIT-AF II. Journal of the American Heart Association. 2023, 12(6), e026605. <a href="https://doi.org/10.1161/JAHA.122.026605" target="_blank" rel="noopener noreferrer">DOI 10.1161/JAHA.122.026605</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36892077/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ahajournals.org/doi/10.1161/JAHA.122.026605" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Eliquis (apixaban): súhrn charakteristických vlastností lieku. Európska agentúra pre lieky (EMA), EPAR, informácia o lieku. Citované 21. 12. 2026. <a href="https://www.ema.europa.eu/en/documents/product-information/eliquis-epar-product-information_en.pdf" target="_blank" rel="noopener noreferrer">SPC (PDF)</a> · <a href="https://www.ema.europa.eu/en/medicines/human/EPAR/eliquis" target="_blank" rel="noopener noreferrer">EMA</a></em></small></li>
<li><small><em>Xarelto (rivaroxaban): súhrn charakteristických vlastností lieku. Európska agentúra pre lieky (EMA), EPAR, informácia o lieku. Citované 21. 12. 2026. <a href="https://www.ema.europa.eu/en/documents/product-information/xarelto-epar-product-information_en.pdf" target="_blank" rel="noopener noreferrer">SPC (PDF)</a> · <a href="https://www.ema.europa.eu/en/medicines/human/EPAR/xarelto" target="_blank" rel="noopener noreferrer">EMA</a></em></small></li>
<li><small><em>Lixiana (edoxaban): súhrn charakteristických vlastností lieku. Európska agentúra pre lieky (EMA), EPAR, informácia o lieku. Citované 21. 12. 2026. <a href="https://www.ema.europa.eu/en/documents/product-information/lixiana-epar-product-information_en.pdf" target="_blank" rel="noopener noreferrer">SPC (PDF)</a> · <a href="https://www.ema.europa.eu/en/medicines/human/EPAR/lixiana" target="_blank" rel="noopener noreferrer">EMA</a></em></small></li>
<li><small><em>Pradaxa (dabigatran etexilát): súhrn charakteristických vlastností lieku. Európska agentúra pre lieky (EMA), EPAR, informácia o lieku. Citované 21. 12. 2026. <a href="https://www.ema.europa.eu/en/documents/product-information/pradaxa-epar-product-information_en.pdf" target="_blank" rel="noopener noreferrer">SPC (PDF)</a> · <a href="https://www.ema.europa.eu/en/medicines/human/EPAR/pradaxa" target="_blank" rel="noopener noreferrer">EMA</a></em></small></li>
<li><small><em>Inhixa (enoxaparín sodný): súhrn charakteristických vlastností lieku. Európska agentúra pre lieky (EMA), EPAR, informácia o lieku. Citované 21. 12. 2026. <a href="https://www.ema.europa.eu/en/documents/product-information/inhixa-epar-product-information_en.pdf" target="_blank" rel="noopener noreferrer">SPC (PDF)</a> · <a href="https://www.ema.europa.eu/en/medicines/human/EPAR/inhixa" target="_blank" rel="noopener noreferrer">EMA</a></em></small></li>
<li><small><em>Arixtra (fondaparinux sodný): súhrn charakteristických vlastností lieku. Európska agentúra pre lieky (EMA), EPAR, informácia o lieku. Citované 21. 12. 2026. <a href="https://www.ema.europa.eu/en/documents/product-information/arixtra-epar-product-information_en.pdf" target="_blank" rel="noopener noreferrer">SPC (PDF)</a> · <a href="https://www.ema.europa.eu/en/medicines/human/EPAR/arixtra" target="_blank" rel="noopener noreferrer">EMA</a></em></small></li>
<li><small><em>Stavros V Konstantinides, Guy Meyer, Cecilia Becattini, Héctor Bueno, Geert-Jan Geersing, Veli-Pekka Harjola, Menno V Huisman, Marc Humbert, Catriona Sian Jennings, David Jiménez, Nils Kucher, Irene Marthe Lang, Mareike Lankeit, Roberto Lorusso, Lucia Mazzolai, Nicolas Meneveau, Fionnuala Ní Áinle, Paolo Prandoni, Piotr Pruszczyk, Marc Righini, Adam Torbicki, Eric Van Belle, José Luis Zamorano, ESC Scientific Document Group. 2019 ESC Guidelines for the diagnosis and management of acute pulmonary embolism developed in collaboration with the European Respiratory Society (ERS). European Heart Journal. 2020, 41(4), 543-603. <a href="https://doi.org/10.1093/eurheartj/ehz405" target="_blank" rel="noopener noreferrer">DOI 10.1093/eurheartj/ehz405</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31504429/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/eurheartj/article/41/4/543/5556136" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Thomas L Ortel, Ignacio Neumann, Walter Ageno, Rebecca Beyth, Nathan P Clark, Adam Cuker, Barbara A Hutten, Michael R Jaff, Veena Manja, Sam Schulman, Caitlin Thurston, Suresh Vedantham, Peter Verhamme, Daniel M Witt, Ivan D Florez, Ariel Izcovich, Robby Nieuwlaat, Stephanie Ross, Holger J Schünemann, Wojtek Wiercioch, Yuan Zhang, Yuqing Zhang. American Society of Hematology 2020 guidelines for management of venous thromboembolism: treatment of deep vein thrombosis and pulmonary embolism. Blood Advances. 2020, 4(19), 4693-4738. <a href="https://doi.org/10.1182/bloodadvances.2020001830" target="_blank" rel="noopener noreferrer">DOI 10.1182/bloodadvances.2020001830</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33007077/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://ashpublications.org/bloodadvances/article/4/19/4693/463998/American-Society-of-Hematology-2020-Guidelines-for" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Daniel M Witt, Robby Nieuwlaat, Nathan P Clark, Jack Ansell, Anne Holbrook, Jane Skov, Nadine Shehab, Juliet Mock, Tarra Myers, Francesco Dentali, Mark A Crowther, Arnav Agarwal, Meha Bhatt, Rasha Khatib, John J Riva, Yuan Zhang, Gordon Guyatt. American Society of Hematology 2018 guidelines for management of venous thromboembolism: optimal management of anticoagulation therapy. Blood Advances. 2018, 2(22), 3257-3291. <a href="https://doi.org/10.1182/bloodadvances.2018024893" target="_blank" rel="noopener noreferrer">DOI 10.1182/bloodadvances.2018024893</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30482765/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://ashpublications.org/bloodadvances/article/2/22/3257/16107/American-Society-of-Hematology-2018-guidelines-for" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Alexander T Cohen, Janvi Sah, Amol D Dhamane, Theodore Lee, Lisa Rosenblatt, Patrick Hlavacek, Birol Emir, Rachel Delinger, Huseyin Yuce, Xuemei Luo. Effectiveness and Safety of Apixaban versus Warfarin in Venous Thromboembolism Patients with Chronic Kidney Disease. Thrombosis and Haemostasis. 2022, 122(6), 926-938. <a href="https://doi.org/10.1055/s-0041-1740254" target="_blank" rel="noopener noreferrer">DOI 10.1055/s-0041-1740254</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34963185/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.thieme-connect.de/DOI/DOI?10.1055/s-0041-1740254" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>James B Wetmore, Charles A Herzog, Heng Yan, Jorge L Reyes, Eric D Weinhandl, Nicholas S Roetker. Apixaban versus Warfarin for Treatment of Venous Thromboembolism in Patients Receiving Long-Term Dialysis. Clinical Journal of the American Society of Nephrology. 2022, 17(5), 693-702. <a href="https://doi.org/10.2215/CJN.14021021" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.14021021</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35470214/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC9269579/" target="_blank" rel="noopener noreferrer">PubMed Central</a></em></small></li>
<li><small><em>Michael I Ellenbogen, Shirin Ardeshirrouhanifard, Jodi B Segal, Michael B Streiff, Steven B Deitelzweig, Daniel J Brotman. Safety and effectiveness of apixaban versus warfarin for acute venous thromboembolism in patients with end-stage kidney disease: A national cohort study. Journal of Hospital Medicine. 2022, 17(10), 809-818. <a href="https://doi.org/10.1002/jhm.12926" target="_blank" rel="noopener noreferrer">DOI 10.1002/jhm.12926</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35929542/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://shmpublications.onlinelibrary.wiley.com/doi/10.1002/jhm.12926" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Parker Knueppel, Seo Hyoun Bang, Camille Troyer, Alyssa Barriga, Jaekyu Shin, Christine L Cadiz, Connie Abdo, Taylor McCart, Brittany Huynh, Craig Stevens, Crystal Zhou, Nuen Tsang Yang, Machelle Wilson, Tiffany Pon. Evaluation of standard versus reduced dose apixaban for the treatment of venous thromboembolism in patients with severe renal disease (ESRD-VTE). Thrombosis Research. 2022, 220, 91-96. <a href="https://doi.org/10.1016/j.thromres.2022.10.014" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.thromres.2022.10.014</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36306678/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC9850596/" target="_blank" rel="noopener noreferrer">PubMed Central</a></em></small></li>
<li><small><em>Lana A Castellucci, Vivien M Chen, Michael J Kovacs, Alejandro Lazo-Langner, Peter Greenstreet, Susan Kahn, Benoit Côté, Sam Schulman, Kerstin de Wit, James Douketis, Deepa Suryanarayan, Tony Wan, Erik Yeo, Genevieve Le Templier, Huyen A Tran, Abbey Willcox, Helen J Crowther, Ritam Prasad, Sudeep Shivakumar, Etimbuk Umana, Fionnuala Ni Ainle, Tobias Tritschler, Stefano Barco, Jean-Philippe Galanaud, Marc Blondon, Lisa Baumann Kreuziger, Susan Solymoss, Clive Kearon, Erin Thomas, Tim Ramsay, Gregoire Le Gal, Marc Rodger, COBRRA Trial Investigators. Bleeding Risk with Apixaban vs. Rivaroxaban in Acute Venous Thromboembolism. The New England Journal of Medicine. 2026, 394(11), 1051-1060. <a href="https://doi.org/10.1056/NEJMoa2510703" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2510703</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41812192/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa2510703" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Thomas A Mavrakanas, Caroline F Samer, Sharon J Nessim, Gershon Frisch, Mark L Lipman. Apixaban Pharmacokinetics at Steady State in Hemodialysis Patients. Journal of the American Society of Nephrology. 2017, 28(7), 2241-2248. <a href="https://doi.org/10.1681/ASN.2016090980" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.2016090980</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/28302754/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC5491286/" target="_blank" rel="noopener noreferrer">PubMed Central</a></em></small></li>
<li><small><em>Sean D Pokorney, Glenn M Chertow, Hussein R Al-Khalidi, Dianne Gallup, Pat Dignacco, Kurt Mussina, Nisha Bansal, Crystal A Gadegbeku, David A Garcia, Samira Garonzik, Renato D Lopes, Kenneth W Mahaffey, Kelly Matsuda, John P Middleton, Jennifer A Rymer, George H Sands, Ravi Thadhani, Kevin L Thomas, Jeffrey B Washam, Wolfgang C Winkelmayer, Christopher B Granger, RENAL-AF Investigators. Apixaban for Patients With Atrial Fibrillation on Hemodialysis: A Multicenter Randomized Controlled Trial. Circulation. 2022, 146(23), 1735-1745. <a href="https://doi.org/10.1161/CIRCULATIONAHA.121.054990" target="_blank" rel="noopener noreferrer">DOI 10.1161/CIRCULATIONAHA.121.054990</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36335914/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ahajournals.org/doi/10.1161/CIRCULATIONAHA.121.054990" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Holger Reinecke, Christiane Engelbertz, Rupert Bauersachs, Günter Breithardt, Hans-Herbert Echterhoff, Joachim Gerß, Karl Georg Haeusler, Bernd Hewing, Joachim Hoyer, Sabine Juergensmeyer, Thomas Klingenheben, Guido Knapp, Lars Christian Rump, Hans Schmidt-Guertler, Christoph Wanner, Paulus Kirchhof, Dennis Goerlich. A Randomized Controlled Trial Comparing Apixaban With the Vitamin K Antagonist Phenprocoumon in Patients on Chronic Hemodialysis: The AXADIA-AFNET 8 Study. Circulation. 2023, 147(4), 296-309. <a href="https://doi.org/10.1161/CIRCULATIONAHA.122.062779" target="_blank" rel="noopener noreferrer">DOI 10.1161/CIRCULATIONAHA.122.062779</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36335915/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ahajournals.org/doi/10.1161/CIRCULATIONAHA.122.062779" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Paul Hornung, Meriem Khairoun, Friedo W Dekker, Karin A H Kaasjager, Albert Huisman, Lily Jakulj, Willem Jan W Bos, Frits R Rosendaal, Marianne C Verhaar, Gurbey Ocak. Dosage reduction of low weight heparin in patients with renal dysfunction: Effects on anti-Xa levels and clinical outcomes. PLoS One. 2020, 15(10), e0239222. <a href="https://doi.org/10.1371/journal.pone.0239222" target="_blank" rel="noopener noreferrer">DOI 10.1371/journal.pone.0239222</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33001983/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.plos.org/plosone/article?id=10.1371/journal.pone.0239222" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Tessa C C Jaspers, P Christian Remmelzwaal, Eefje P S Weersink, Karina Meijer, Nakisa Khorsand. A systematic review on anti-Xa monitoring in the therapeutic use of low-molecular-weight heparins. Journal of Thrombosis and Haemostasis. 2025, 23(10), 3033-3055. <a href="https://doi.org/10.1016/j.jtha.2025.06.025" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.jtha.2025.06.025</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40617505/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.sciencedirect.com/science/article/pii/S1538783625004143" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Khaled A Elsaid, Christine M Collins. Initiative to improve thromboprophylactic enoxaparin exposure in hospitalized patients with renal impairment. American Journal of Health-System Pharmacy. 2012, 69(5), 390-396. <a href="https://doi.org/10.2146/ajhp110319" target="_blank" rel="noopener noreferrer">DOI 10.2146/ajhp110319</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/22345418/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/ajhp/article/69/5/390/5112858" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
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
    'log_prefix' => 'add_antikoagulacia-vte-pokrocila-ckd-ukka_article',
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
