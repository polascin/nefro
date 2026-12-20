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
    'title'        => 'Depresívne príznaky a nové periférne artériové ochorenie pri CKD: desaťročné dáta z kohorty CRIC',
    'slug'         => 'depresivne-symptomy-periferne-arteriove-ochorenie-ckd-cric',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'V kohorte CRIC mali dospelí s CKD a zvýšeným skóre BDI vyššie riziko nového periférneho artériového ochorenia (HR 1,23). Ide o asociáciu; fajčenie a nečinnosť vysvetľujú len jej časť.',
    'content'      => <<<'HTML'
<p>U dospelých s chronickou chorobou obličiek (CKD) z americkej kohorty CRIC (Chronic Renal Insufficiency Cohort) bolo v čase zaradenia zvýšené skóre depresívnych príznakov spojené s vyšším rizikom nového periférneho artériového ochorenia (PAD) počas mediánu sledovania 10 rokov. Po úprave na ďalšie faktory bol pomer rizík (HR) 1,23 (95 % interval spoľahlivosti, IS, 1,02 až 1,47). Ide o observačnú štúdiu: ukazuje asociáciu, nie príčinný vzťah, a nepreukazuje, že liečba depresie riziko PAD zníži. [1]</p>
<p>Hrubá miera nového PAD bola 3,6 udalosti na 100 osoborokov u ľudí so zvýšenými depresívnymi príznakmi a 2,2 na 100 osoborokov u ostatných. Fajčenie sprostredkovalo podľa mediačnej analýzy približne 20 % a telesná nečinnosť približne 10 % pozorovanej asociácie. Väčšina súvislosti tak zostáva nevysvetlená. Depresia nebola diagnostikovaná psychiatrickým vyšetrením, ale definovaná skóre dotazníka. [1]</p>
<p>Pre nefrologickú prax má štúdia skôr orientačný ako normatívny význam. Pripomína, že pacient s CKD a depresívnymi príznakmi má často aj nepriaznivý cievny profil a že dve pomerne časté, no ľahko prehliadnuteľné diagnózy sa môžu stretnúť u toho istého človeka.</p>
<figure>
<a href="img/depresivne-symptomy-periferne-arteriove-ochorenie-ckd-cric.webp" rel="noopener noreferrer" target="_blank"><img src="img/depresivne-symptomy-periferne-arteriove-ochorenie-ckd-cric.webp" alt="Ilustračná scéna: priesvitné dolné končatiny s tepnami a obličky, nad nimi tlmený sivý oblak." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná poloschematická scéna k vzťahu depresívnych príznakov a periférneho artériového ochorenia pri chronickej chorobe obličiek. Nejde o snímku konkrétneho pacienta.</figcaption>
</figure>
<h2>Prečo spájať depresiu a periférne artériové ochorenie</h2>
<p>Periférne artériové ochorenie dolných končatín, v slovenskej klinickej praxi často označované ako ischemická choroba dolných končatín, je pri CKD časté a dlho môže prebiehať bez typických klaudikácií. V kohorte CRIC sa počas mediánu 5,9 roka vyvinulo PAD u 17,8 % z 3 174 účastníkov; definované bolo členkovo-ramenným indexom (ABI) pod 0,90 alebo potvrdenou klinickou udalosťou. Ženy mali po úprave 1,53-krát vyššie riziko než muži (95 % IS 1,27 až 1,84), najmä v mladšom veku. [2] V inej analýze tej istej kohorty bolo nové PAD okrem tradičných rizikových faktorov spojené aj so zápalovými a protrombotickými ukazovateľmi, napríklad s C-reaktívnym proteínom, fibrinogénom a myeloperoxidázou, ako aj s glykovaným hemoglobínom a inzulínovou rezistenciou. [3] Podobný obraz ukázala už skoršia prierezová analýza prevalentného PAD. [4]</p>
<p>Depresia je pri CKD rovnako bežná. Metaanalýza observačných štúdií s 55 982 účastníkmi odhadla prevalenciu depresie diagnostikovanej štruktúrovaným rozhovorom na 21,4 % pri CKD v štádiách 1 až 5 (95 % IS 11,1 až 37,2), na 22,8 % pri dialýze (18,6 až 27,6) a na 25,7 % po transplantácii obličky (12,8 až 44,9). Podľa sebahodnotiacich dotazníkov boli odhady vyššie, pri dialýze 39,3 %, čo autori vysvetľujú aj tým, že dotazníky môžu depresiu nadhodnocovať. [5] Pri vstupe do štúdie CRIC a Hispanic CRIC malo zvýšené depresívne príznaky 27,4 % z 3 853 účastníkov, pri odhadovanej glomerulovej filtrácii (eGFR) aspoň 60 ml/min/1,73 m² 23,6 % a pri eGFR pod 30 ml/min/1,73 m² 33,8 %. Antidepresíva užívalo len 31,0 % ľudí so zvýšenými príznakmi. [6]</p>
<p>Depresia pri CKD má aj prognostický význam. Metaanalýza 22 kohortových štúdií s 83 381 účastníkmi zistila vyššie riziko úmrtia z akejkoľvek príčiny (relatívne riziko 1,59; 95 % IS 1,35 až 1,87). Pri kardiovaskulárnej mortalite bol odhad neistý (1,88; 0,84 až 4,19) a po úprave na preexistujúce kardiovaskulárne ochorenie sa asociácia s celkovou mortalitou zoslabila na 1,36 (1,23 až 1,50). [7]</p>
<h2>Čo už vieme o depresii a cievnych udalostiach pri CKD</h2>
<p>Súvislosť depresie s aterosklerotickými ochoreniami nie je nová. Americká kardiologická asociácia (AHA) v roku 2014 na základe systematického prehľadu odporučila považovať depresiu za rizikový faktor nepriaznivej prognózy po akútnom koronárnom syndróme. [8] Pri CKD sa táto otázka skúmala hlavne v kohorte CRIC.</p>
<p>D'Oro a spol. analyzovali 2 585 účastníkov CRIC s CKD v štádiách 2 až 4 bez kardiovaskulárneho ochorenia na začiatku. Depresiu, definovanú rovnako ako v novej štúdii skóre Beckovho dotazníka depresie (BDI) aspoň 11, malo 640 z nich (25 %). Depresia bola spojená s vyšším rizikom zloženého kardiovaskulárneho ukazovateľa, ktorý zahŕňal cievnu mozgovú príhodu, infarkt myokardu, srdcové zlyhanie a PAD (upravený HR 1,29; 95 % IS 1,03 až 1,62). [9] Pre samotné PAD bol v tejto analýze počet udalostí malý: nové PAD malo 69 účastníkov (2,7 %) a upravený HR bol približne 1,6 s intervalom 0,94 až 2,73, teda bez štatistickej významnosti. [9] Udalosti v tejto analýze posudzovali dvaja lekári podľa štandardných definícií a ABI sa v jej opise nespomína. Rozdiel oproti 24 % v novej práci pravdepodobne súvisí s dĺžkou sledovania, s vylúčením ľudí s kardiovaskulárnym ochorením na začiatku a s definíciou PAD, ktorá v novej analýze zahŕňala aj nový patologický ABI. [1, 9]</p>
<p>Hernandez a spol. sledovali 4 839 dospelých s CKD bez dialýzy v kohorte CRIC počas mediánu 8,3 roka. Zvýšené depresívne príznaky (BDI aspoň 11) malo 27,3 % účastníkov. Po úprave vrátane užívania antidepresív boli spojené s vyšším rizikom kardiovaskulárnej udalosti (HR 1,21; 95 % IS 1,06 až 1,36), hospitalizácie (relatívne riziko 1,28; 1,24 až 1,32) a úmrtia (HR 1,20; 1,06 až 1,36), nie však s progresiou CKD. Kardiovaskulárny ukazovateľ aj tu zahŕňal PAD. [10] Užívanie antidepresív bolo v tejto analýze spojené s vyššou mortalitou a počtom hospitalizácií, čo autori interpretujú opatrne: observačné dáta nedokážu oddeliť účinok liečby od závažnosti choroby, pre ktorú bola nasadená. [10]</p>
<p>Z druhej strany na problém pozerá metaanalýza 13 observačných štúdií s 681 959 pacientmi, ktorí už PAD mali. Depresia nebola spojená s celkovou mortalitou (HR 1,15; 95 % IS 0,97 až 1,36), ale bola spojená s veľkou amputáciou (HR 1,36; 1,21 až 1,54), so závažnými končatinovými udalosťami (pomer šancí 1,24; 1,16 až 1,33) a so závažnými kardiovaskulárnymi udalosťami (HR 1,24; 1,15 až 1,35). [11] Nová práca z CRIC dopĺňa skoršiu fázu: či depresívne príznaky predchádzajú vzniku PAD.</p>
<h2>Ako bola štúdia navrhnutá</h2>
<p>Chronic Renal Insufficiency Cohort (CRIC) je multicentrická prospektívna kohorta dospelých s CKD v Spojených štátoch. Do analýz PAD v tejto kohorte boli zaraďovaní ľudia vo veku 21 až 74 rokov, prijímaní v rokoch 2003 až 2008. [3] Nizamuddin a spol. analyzovali 2 757 dospelých s ľahkou až stredne ťažkou CKD. Keďže skúmali nové PAD, analyzovaný súbor zrejme tvorili ľudia bez PAD na začiatku; presné kritériá zaradenia uvádza plný text, ku ktorému sme nemali prístup. [1]</p>
<p>Expozíciou bolo skóre BDI aspoň 11 pri vstupe do štúdie. Táto hranica má oporu vo validačnej štúdii u 272 ambulantných pacientov s CKD v štádiách 2 až 5 bez dialýzy, v ktorej BDI 11 a viac identifikovalo veľkú depresívnu epizódu s citlivosťou 89 % (95 % IS 78 až 96) a špecifickosťou 88 % (83 až 92) v porovnaní so štruktúrovaným psychiatrickým rozhovorom. [12] Zvýšené depresívne príznaky však nie sú to isté ako diagnóza depresie. Dotazník zachytáva aj somatické príznaky, ako je únava, poruchy spánku alebo nechutenstvo, ktoré môžu mať pri CKD aj iný pôvod. [12]</p>
<p>Primárnym ukazovateľom bolo nové PAD, definované ako ABI pod 0,9 alebo potvrdená klinická udalosť (amputácia alebo angioplastika). Sekundárnym ukazovateľom bolo nové PAD alebo úmrtie. Autori použili Coxove modely proporcionálnych rizík a mediačnú analýzu na odhad podielu asociácie, ktorý by mohol prechádzať cez fajčenie a telesnú nečinnosť. V analýzach citlivosti posúvali hranicu BDI na viac ako 14 a na 16 a viac. [1] Hranica 16 sa ukázala ako optimálna v nedávnej validácii BDI u hispánskych pacientov s CKD z kohorty Hispanic CRIC. [13]</p>
<h2>Výsledky</h2>
<p>Zvýšené depresívne príznaky malo pri vstupe 25 % účastníkov. Počas mediánu sledovania 10 rokov sa nové PAD vyvinulo u 24 % analyzovaných. [1] Hlavné údaje z abstraktu zhŕňa tabuľka.</p>
<div class="table-responsive" role="region" aria-label="Hlavné výsledky štúdie CRIC o depresívnych príznakoch a novom periférnom artériovom ochorení" tabindex="0">
<table>
<thead>
<tr><th scope="col">Ukazovateľ</th><th scope="col">Výsledok</th></tr>
</thead>
<tbody>
<tr><td>Počet analyzovaných dospelých s CKD</td><td>2 757</td></tr>
<tr><td>Zvýšené depresívne príznaky (BDI aspoň 11) pri vstupe</td><td>25 %</td></tr>
<tr><td>Medián sledovania</td><td>10 rokov</td></tr>
<tr><td>Nové PAD počas sledovania</td><td>24 % účastníkov</td></tr>
<tr><td>Miera nového PAD, BDI aspoň 11</td><td>3,6 na 100 osoborokov</td></tr>
<tr><td>Miera nového PAD, BDI pod 11</td><td>2,2 na 100 osoborokov</td></tr>
<tr><td>Upravený HR pre nové PAD</td><td>1,23 (95 % IS 1,02 až 1,47)</td></tr>
<tr><td>Podiel asociácie sprostredkovaný fajčením</td><td>20 %</td></tr>
<tr><td>Podiel asociácie sprostredkovaný telesnou nečinnosťou</td><td>10 %</td></tr>
<tr><td>Nové PAD alebo úmrtie</td><td>podobná asociácia, číselné údaje abstrakt neuvádza</td></tr>
<tr><td>Hranica BDI viac ako 14 a 16 a viac</td><td>výsledky sa nelíšili</td></tr>
</tbody>
</table>
</div>
<p>Z hrubých mier vyplýva absolútny rozdiel 1,4 udalosti na 100 osoborokov a pomer mier približne 1,6. Ide o náš výpočet z neupravených údajov abstraktu. Upravený HR 1,23 je výrazne nižší, čo naznačuje, že veľkú časť hrubého rozdielu vysvetľujú iné charakteristiky ľudí s depresívnymi príznakmi. [1]</p>
<h2>Asociácia, nie kauzalita</h2>
<p>Dáta ukazujú, že ľudia s CKD a zvýšeným skóre BDI na začiatku mali počas desiatich rokov častejšie nové PAD, aj po štatistickej úprave. To je zistenie. Tvrdenie v laickom zhrnutí autorov, že depresívne príznaky riziko PAD „zvyšujú“, je už interpretácia, ktorá z observačného dizajnu priamo nevyplýva. [1]</p>
<p>Prvým dôvodom na opatrnosť je zvyškový vplyv zavádzajúcich faktorov (reziduálny confounding), ktorý autori sami uvádzajú ako hlavný limit. [1] V kohorte CRIC sa ľudia s depresívnymi príznakmi líšili od ostatných v mnohých ohľadoch. V analýze D'Oro a spol. boli častejšie ženy (56 % oproti 46 %), častejšie mali príjem domácnosti pod 20 000 dolárov (53 % oproti 26 %), častejšie nemali stredoškolské vzdelanie (31 % oproti 15 %), mali nižšiu eGFR a vyššiu albuminúriu. [9] V analýze Hernandezovej a spol. aktívne fajčilo 17,3 % ľudí s BDI aspoň 11 oproti 10,5 % ostatných a cukrovku malo 60 % oproti 47,7 %. [10] Sociálne a ekonomické postavenie, prístup k starostlivosti a kvalita kontroly rizikových faktorov sa dajú v modeli zachytiť len čiastočne.</p>
<p>Druhým dôvodom je možná obrátená kauzalita. PAD, aj nediagnostikované, znižuje schopnosť chôdze a telesnú výkonnosť [14], čo môže samo prispievať k depresívnym príznakom. Prehľad Callegariho a spol. uvádza prácu, podľa ktorej pokles telesnej aktivity predchádzal nárastu depresívnych príznakov počas jedného roka. [15] Ak by časť účastníkov mala pri vstupe subklinické postihnutie tepien, ktoré ABI ešte nezachytil, asociácia by mohla čiastočne odrážať práve tento smer.</p>
<p>Tretím dôvodom je meranie expozície. Skóre BDI bolo zmerané na začiatku a v abstrakte nie je informácia, či autori zohľadnili jeho zmeny v čase alebo liečbu depresie počas sledovania. Za desať rokov sa depresívne príznaky môžu zlepšiť aj zhoršiť. Diagnózu depresie psychiatrickým rozhovorom štúdia nemala. [1]</p>
<p>Mediačná analýza je užitočná, ale jej predpoklady sú prísne: vyžaduje, aby vzťahy medzi expozíciou, sprostredkujúcim faktorom a výsledkom neboli skreslené nezmeranými zavádzajúcimi faktormi. Výsledok, podľa ktorého fajčenie a nečinnosť vysvetľujú spolu asi tretinu asociácie, preto treba čítať ako odhad. Autori sami konštatujú, že väčšina súvislosti zostáva nevysvetlená. [1]</p>
<h2>Úskalia členkovo-ramenného indexu pri CKD</h2>
<p>Definícia PAD v štúdii stojí prevažne na ABI pod 0,9. Pri CKD a cukrovke je to slabé miesto. Mediokalcinóza tepien predkolenia môže znemožniť ich stlačenie manžetou a falošne zvýšiť ABI nad 1,4, hoci zobrazovacie vyšetrenie potvrdí významné PAD. [16] Časť ľudí s PAD tak mohla zostať nezachytená. Ak by sa takéto chybné zaradenie týkalo rovnako ľudí s depresívnymi príznakmi aj bez nich, skôr by asociáciu oslabilo. Ak by súviselo s faktormi spojenými s depresiou, napríklad s cukrovkou, mohlo by ju skresliť oboma smermi. Z abstraktu nevieme, ako autori naložili s hodnotami ABI nad 1,4.</p>
<p>Odporúčanie Amerického kardiologického kolégia a Americkej kardiologickej asociácie (ACC/AHA) z roku 2024 vyžaduje uvádzať pokojový ABI ako patologický (0,90 a menej), hraničný (0,91 až 0,99), normálny (1,00 až 1,40) alebo ako nestlačiteľné tepny (viac ako 1,40). Pri podozrení na PAD a ABI nad 1,40 odporúča meranie tlaku na palci nohy a prstovo-ramenného indexu (TBI) s analýzou kriviek (trieda 1). TBI 0,70 a menej považuje za patologický. [16] Odporúčanie Európskej kardiologickej spoločnosti (ESC) z roku 2024 odporúča pri nestlačiteľných tepnách alebo ABI nad 1,40 doplniť tlak na palci, TBI alebo analýzu dopplerovských kriviek (trieda I, úroveň B) a pri cukrovke alebo CKD s normálnym pokojovým ABI zvážiť meranie TBI (trieda IIa, úroveň B). [14]</p>
<h2>Možné mechanizmy: hypotézy, nie dôkazy</h2>
<p>Štúdia mechanizmy priamo nemerala, okrem mediačnej analýzy fajčenia a nečinnosti. Nasledujúce vysvetlenia preto treba chápať ako hypotézy opreté o iné práce.</p>
<p>Behaviorálna cesta je najlepšie podložená. Depresia sa spája s telesnou nečinnosťou, nevhodnou stravou, užívaním návykových látok, horšou adherenciou k liečbe a menšou účasťou na rehabilitačných programoch vrátane riadeného cvičenia. [15] V kohorte CRIC ľudia so zvýšenými depresívnymi príznakmi aktívne fajčili častejšie [10] a fajčenie bolo nezávislým rizikovým faktorom nového PAD. [3] V novej štúdii vysvetľovali tieto dva faktory spolu asi tretinu asociácie. [1]</p>
<p>Biologické vysvetlenia sú menej isté. Prehľad Callegariho a spol. opisuje, že chronický psychický stres aktivuje os hypotalamus, hypofýza a nadobličky a sympatikový nervový systém. Dlhodobé pôsobenie stresových hormónov môže podľa autorov prispievať k inzulínovej rezistencii, hypertenzii, zápalu, zvýšenej reaktivite trombocytov a dysfunkcii endotelu. U pacientov s PAD bola opísaná aj autonómna dysregulácia meraná variabilitou srdcovej frekvencie. [15] Pri CKD sa nové PAD v kohorte CRIC spájalo so zápalovými ukazovateľmi [3] a v štúdii CAST koreloval vysoko citlivý C-reaktívny proteín so somatickými depresívnymi príznakmi a únavou, nie však s nesomatickými príznakmi. [17] Tieto zistenia sú zlučiteľné so spoločným zápalovým pozadím, no nedokazujú, že depresia sama zápal a aterosklerózu poháňa. Rovnako dobre môže pokročilejšia choroba so zápalom vyvolávať únavu a ďalšie somatické príznaky, ktoré zvyšujú skóre BDI.</p>
<h2>Čo hovoria odporúčania</h2>
<p>Odporúčanie ACC/AHA 2024 považuje CKD za stav, ktorý zvyšuje riziko PAD: medzi ľudí so zvýšeným rizikom zaraďuje každého vo veku 65 rokov a viac a ľudí vo veku 50 až 64 rokov s CKD alebo inými rizikovými faktormi aterosklerózy. U nich považuje skríning PAD pokojovým ABI za rozumný (trieda 2a). Upozorňuje tiež, že CKD a PAD zdieľajú zápalové a oxidačné patofyziologické pozadie a že pacienti s PAD a CKD, najmä s chorobou obličiek v konečnom štádiu, majú vysoké kardiovaskulárne riziko aj riziko amputácie. [16]</p>
<p>To isté odporúčanie zaraďuje depresiu medzi faktory, ktoré u pacienta s už známym PAD zvyšujú riziko závažných kardiovaskulárnych a končatinových udalostí. Na posúdenie uvádza jednoduché nástroje, Geriatrickú škálu depresie alebo dotazník PHQ-9 (Patient Health Questionnaire-9). [16] Európske odporúčanie ESC 2024 upozorňuje, že depresia sa pri PAD spája s väčším zhoršením funkčnej výkonnosti, a odporúča zvážiť dotazníkové hodnotenie telesnej aj duševnej kvality života (trieda IIa, úroveň B). [14] Ani jedno z odporúčaní neuvádza depresiu ako dôvod na skríning PAD u ľudí bez príznakov.</p>
<p>Pre skríning depresie pri CKD je praktickou oporou prehľad v časopise American Journal of Kidney Diseases z roku 2026, ktorý predstavuje názor expertov, nie formálne odporúčanie. Navrhuje skríning sebahodnotiacim dotazníkom pri začatí starostlivosti a potom každých 6 až 12 mesiacov. Pri pozitívnom výsledku treba vylúčiť iné príčiny príznakov, napríklad nedostatočnú dialýzu alebo hypotyreózu, a overiť prítomnosť smútku alebo straty záujmu. [18] Pre PHQ-9 uvádza prehľad pri dialýze hranicu 10 a viac. [18]</p>
<p>Dôkazy o liečbe depresie pri CKD sú skromné. V randomizovanej štúdii CAST s 201 pacientmi s CKD v štádiách 3 až 5 bez dialýzy a s veľkou depresívnou poruchou nebol sertralín počas 12 týždňov účinnejší ako placebo (rozdiel v zmene skóre hodnotiacej škály QIDS-C16, Quick Inventory of Depressive Symptomatology, 0,1; 95 % IS −1,1 až 1,3). [19] V štúdii ASCEND u 120 hemodialyzovaných pacientov viedol sertralín po 12 týždňoch k mierne nižšiemu skóre depresie než kognitívno-behaviorálna terapia (odhad účinku −1,84; 95 % IS −3,54 až −0,13), za cenu častejších nežiaducich účinkov. Kontrolná skupina bez liečby chýbala. [20] Žiadna z týchto štúdií neskúmala cievne udalosti. Nevieme teda, či liečba depresie mení riziko PAD.</p>
<h2>Osobitné skupiny</h2>
<p><strong>Dialýza.</strong> Kohorta CRIC zaraďovala ľudí s CKD bez dialýzy, takže výsledky sa na dialyzovaných pacientov nedajú priamo preniesť. Depresívne príznaky sú pri dialýze podľa dotazníkov ešte častejšie [5] a nestlačiteľné tepny predkolenia sú pri CKD a cukrovke časté. [14, 16] Pri vyšetrovaní PAD u dialyzovaného pacienta preto samotný ABI často nestačí. Pri hodnotení depresívnych príznakov treba vylúčiť aj nedostatočnú dávku dialýzy [18] a pamätať, že únava, poruchy spánku a nechutenstvo môžu mať pri chronickej chorobe aj iný pôvod. [12]</p>
<p><strong>Transplantácia obličky.</strong> Prevalencia depresie po transplantácii je podľa metaanalýzy podobná ako pri CKD, okolo štvrtiny pacientov pri diagnostike rozhovorom, no s veľkou neistotou odhadu. [5] Údaje o depresii a novom PAD u príjemcov obličky štúdia neposkytuje.</p>
<p><strong>Starší a krehkí pacienti.</strong> U starších ľudí sa somatické príznaky depresie prekrývajú s krehkosťou, chronickou bolesťou a obmedzenou pohyblivosťou. Odporúčanie ACC/AHA uvádza pri PAD aj Geriatrickú škálu depresie, pri ktorej sa skóre 6 a viac spájalo s horšou prognózou. [16] Kohorta CRIC zaraďovala ľudí do 74 rokov [3], takže najstarší pacienti sú v dátach zastúpení len cez starnutie kohorty.</p>
<p><strong>Ženy.</strong> V kohorte CRIC mali ženy vyššie riziko nového PAD, najmä v mladšom veku [2], a medzi ľuďmi s depresívnymi príznakmi boli zastúpené častejšie. [9] Či sa asociácia depresie a PAD medzi pohlaviami líši, abstrakt nehodnotí.</p>
<h2>Praktický význam pre ambulanciu a dialyzačné stredisko</h2>
<p>Štúdia nemení odporúčané postupy a nezakladá nový skríningový program. Z dostupných dát a odporúčaní však možno odvodiť niekoľko rozumných krokov, ktoré nepresahujú to, čo už odporúčania pripúšťajú.</p>
<ul>
<li>Ak sa u pacienta s CKD zistia zvýšené depresívne príznaky, je to dôvod pozrieť sa aj na jeho cievne riziko: fajčenie, pohybovú aktivitu, lipidy, glykémiu, krvný tlak a stav dolných končatín. Odvykanie od fajčenia a primeraná pohybová aktivita sú žiaduce bez ohľadu na to, či je súvislosť s PAD príčinná. [1, 16]</li>
<li>U pacienta s CKD vo veku 50 rokov a viac, ktorý patrí do skupiny so zvýšeným rizikom podľa ACC/AHA, je skríning PAD pokojovým ABI rozumný. Pri ABI nad 1,40 je potrebné doplniť TBI alebo analýzu kriviek; pri CKD s normálnym ABI európske odporúčanie pripúšťa zvážiť TBI. [14, 16]</li>
<li>U pacienta so známym PAD má zmysel pýtať sa na náladu a stratu záujmu, napríklad dotazníkom PHQ-9, pretože depresia sa pri PAD spája s horšími končatinovými aj kardiovaskulárnymi výsledkami a s horšou adherenciou k liečbe a cvičeniu. [11, 15, 16]</li>
<li>Pozitívny dotazník nie je diagnóza. Diagnózu depresie a voľbu liečby treba overiť klinicky a podľa potreby v spolupráci s psychiatrom, psychológom alebo všeobecným lekárom. Pri antidepresívach treba pri CKD rátať s obmedzeným dôkazovým základom a s nežiaducimi účinkami. [18, 19, 20]</li>
</ul>
<h2>Limity</h2>
<ul>
<li>Observačná kohortová štúdia: zistenie je asociácia, príčinnosť nemožno odvodiť. Autori ako hlavný limit uvádzajú zvyškový vplyv zavádzajúcich faktorov a skreslenie. [1]</li>
<li>Expozíciou bolo skóre BDI, nie diagnóza depresie stanovená psychiatrickým rozhovorom. Somatické položky dotazníka sa prekrývajú s príznakmi CKD.</li>
<li>BDI bol podľa abstraktu hodnotený pri vstupe; zmeny príznakov a liečby počas desaťročného sledovania nie sú v abstrakte opísané.</li>
<li>Definícia PAD stojí prevažne na ABI pod 0,9, ktorý pri mediokalcinóze tepien môže PAD prehliadnuť.</li>
<li>Mediačná analýza predpokladá, že výsledky neskresľujú nezmerané zavádzajúce faktory; podiely 20 % a 10 % sú odhady.</li>
<li>Kohorta zahŕňala dospelých s ľahkou až stredne ťažkou CKD bez dialýzy v Spojených štátoch. Prenos na dialyzovaných pacientov, príjemcov obličky a slovenskú populáciu je obmedzený.</li>
<li>Článok vychádza z abstraktu primárnej práce. Údaje o východiskových charakteristikách, kovariátoch a zloženom ukazovateli PAD alebo úmrtie z plného textu sme nemohli overiť.</li>
</ul>
<h2>Záver</h2>
<p>V kohorte CRIC bolo zvýšené skóre depresívnych príznakov u dospelých s CKD spojené s vyšším rizikom nového PAD počas desiatich rokov (upravený HR 1,23; 95 % IS 1,02 až 1,47). Fajčenie a telesná nečinnosť vysvetľovali len menšiu časť tejto asociácie. Výsledok zapadá do širšieho obrazu, v ktorom sa depresia pri CKD spája s kardiovaskulárnymi udalosťami a mortalitou, no nedokazuje príčinný vzťah a neukazuje, že liečba depresie riziko PAD zníži. Prakticky podporuje to, aby sa pri pacientovi s CKD posudzovala súčasne psychická záťaž aj cievne riziko, a pripomína obmedzenia ABI pri nestlačiteľných tepnách.</p>
<hr>
<p><em>Článok je určený zdravotníckym pracovníkom. Nenahrádza individuálne posúdenie pacienta.</em></p>
<h2>Zdroje</h2>
<ol>
<li><small><em>Mohammad Nizamuddin, Celestin Missikpode, Hsiang-Yu Chen, James P. Lash, Grace Wang, Michael J. Fischer; CRIC Study Investigators. Depressive Symptoms and Incident Peripheral Arterial Disease Among Adults With CKD: Findings From the Chronic Renal Insufficiency Cohort (CRIC) Study. American Journal of Kidney Diseases. 2027, 89(1), 43-53. <a href="https://doi.org/10.1053/j.ajkd.2026.06.027" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2026.06.027</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42913995/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ajkd.org/article/S0272-6386(26)01181-9/fulltext" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Grace J. Wang, Pamela A. Shaw, Raymond R. Townsend, Amanda H. Anderson, Dawei Xie, Xue Wang, Lisa C. Nessel, Emile R. Mohler, Stephen M. Sozio, Bernard G. Jaar, Jing Chen, Jackson Wright, Jonathan J. Taliercio, Akinlolu Ojo, Ana C. Ricardo, Eva Lustigova, Ronald M. Fairman, Harold I. Feldman, Bonnie Ky, CRIC Study Investigators. Sex Differences in the Incidence of Peripheral Artery Disease in the Chronic Renal Insufficiency Cohort. Circulation: Cardiovascular Quality and Outcomes. 2016, 9(2 Suppl 1), S86-S93. <a href="https://doi.org/10.1161/CIRCOUTCOMES.115.002180" target="_blank" rel="noopener noreferrer">DOI 10.1161/CIRCOUTCOMES.115.002180</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/26908866/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ahajournals.org/doi/10.1161/CIRCOUTCOMES.115.002180" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Jing Chen, Emile R. Mohler, Dawei Xie, Michael Shlipak, Raymond R. Townsend, Lawrence J. Appel, Akinlolu Ojo, Martin Schreiber, Lisa Nessel, Xiaoming Zhang, Dominic Raj, Louise Strauss, Claudia M. Lora, Mahboob Rahman, L. Lee Hamm, Jiang He, CRIC Study Investigators. Traditional and non-traditional risk factors for incident peripheral arterial disease among patients with chronic kidney disease. Nephrology Dialysis Transplantation. 2016, 31(7), 1145-1151. <a href="https://doi.org/10.1093/ndt/gfv418" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfv418</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/26682964/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/ndt/article-lookup/doi/10.1093/ndt/gfv418" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Jing Chen, Emile R. Mohler, Dawei Xie, Michael G. Shlipak, Raymond R. Townsend, Lawrence J. Appel, Dominic S. Raj, Akinlolu O. Ojo, Martin J. Schreiber, Louise F. Strauss, Xiaoming Zhang, Xin Wang, Jiang He, L. Lee Hamm, CRIC Investigators. Risk factors for peripheral arterial disease among patients with chronic kidney disease. The American Journal of Cardiology. 2012, 110(1), 136-141. <a href="https://doi.org/10.1016/j.amjcard.2012.02.061" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.amjcard.2012.02.061</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/22465315/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0002914912008648" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Suetonia Palmer, Mariacristina Vecchio, Jonathan C. Craig, Marcello Tonelli, David W. Johnson, Antonio Nicolucci, Fabio Pellegrini, Valeria Saglimbene, Giancarlo Logroscino, Steven Fishbane, Giovanni F. M. Strippoli. Prevalence of depression in chronic kidney disease: systematic review and meta-analysis of observational studies. Kidney International. 2013, 84(1), 179-191. <a href="https://doi.org/10.1038/ki.2013.77" target="_blank" rel="noopener noreferrer">DOI 10.1038/ki.2013.77</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/23486521/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253815559279" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Michael J. Fischer, Dawei Xie, Neil Jordan, Willem J. Kop, Marie Krousel-Wood, Manjula Kurella Tamura, John W. Kusek, Virginia Ford, Leigh K. Rosen, Louise Strauss, Valerie L. Teal, Kristine Yaffe, Neil R. Powe, James P. Lash, CRIC Study Group Investigators. Factors associated with depressive symptoms and use of antidepressant medications among participants in the Chronic Renal Insufficiency Cohort (CRIC) and Hispanic-CRIC Studies. American Journal of Kidney Diseases. 2012, 60(1), 27-38. <a href="https://doi.org/10.1053/j.ajkd.2011.12.033" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2011.12.033</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/22497791/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638612004611" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Suetonia C. Palmer, Mariacristina Vecchio, Jonathan C. Craig, Marcello Tonelli, David W. Johnson, Antonio Nicolucci, Fabio Pellegrini, Valeria Saglimbene, Giancarlo Logroscino, S. Susan Hedayati, Giovanni F. M. Strippoli. Association between depression and death in people with CKD: a meta-analysis of cohort studies. American Journal of Kidney Diseases. 2013, 62(3), 493-505. <a href="https://doi.org/10.1053/j.ajkd.2013.02.369" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2013.02.369</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/23623139/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638613005891" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Judith H. Lichtman, Erika S. Froelicher, James A. Blumenthal, Robert M. Carney, Lynn V. Doering, Nancy Frasure-Smith, Kenneth E. Freedland, Allan S. Jaffe, Erica C. Leifheit-Limson, David S. Sheps, Viola Vaccarino, Lawson Wulsin, American Heart Association Statistics Committee of the Council on Epidemiology and Prevention and the Council on Cardiovascular and Stroke Nursing. Depression as a risk factor for poor prognosis among patients with acute coronary syndrome: systematic review and recommendations: a scientific statement from the American Heart Association. Circulation. 2014, 129(12), 1350-1369. <a href="https://doi.org/10.1161/CIR.0000000000000019" target="_blank" rel="noopener noreferrer">DOI 10.1161/CIR.0000000000000019</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/24566200/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ahajournals.org/doi/10.1161/CIR.0000000000000019" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Anthony D'Oro, Devansh Himanshu Patel, Sojin Wass, Trygve Dolber, Khurram Nasir, Mirela Dobre, Mahboob Rahman, Sadeer Al-Kindi. Depression and incident cardiovascular disease among patients with chronic kidney disease. International Journal of Cardiology Cardiovascular Risk and Prevention. 2023, 18, 200199. <a href="https://doi.org/10.1016/j.ijcrp.2023.200199" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ijcrp.2023.200199</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37534371/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2772487523000326" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Rosalba Hernandez, Dawei Xie, Xue Wang, Neil Jordan, Ana C. Ricardo, Amanda H. Anderson, Clarissa J. Diamantidis, John W. Kusek, Kristine Yaffe, James P. Lash, Michael J. Fischer, CRIC Study Investigators. Depressive Symptoms, Antidepressants, and Clinical Outcomes in Chronic Kidney Disease: Findings from the CRIC Study. Kidney Medicine. 2024, 6(4), 100790. <a href="https://doi.org/10.1016/j.xkme.2024.100790" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.xkme.2024.100790</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38476844/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2590059524000013" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Chuwen Chen, Lijia Wei, Jing Hu, Huanrui Hu, Bin Huang, Jichun Zhao, Wayne W. Zhang, Xiyang Chen. Impact of comorbid depression on clinical outcomes in patients with peripheral artery disease: a systematic review and meta-analysis. Frontiers in Cardiovascular Medicine. 2026, 13, 1854607. <a href="https://doi.org/10.3389/fcvm.2026.1854607" target="_blank" rel="noopener noreferrer">DOI 10.3389/fcvm.2026.1854607</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42699239/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.frontiersin.org/articles/10.3389/fcvm.2026.1854607/full" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>S. Susan Hedayati, Abu T. Minhajuddin, Robert D. Toto, David W. Morris, A. John Rush. Validation of depression screening scales in patients with CKD. American Journal of Kidney Diseases. 2009, 54(3), 433-439. <a href="https://doi.org/10.1053/j.ajkd.2009.03.016" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2009.03.016</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/19493600/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638609006386" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Ana C. Ricardo, Sunho Park, Eunice Carmona-Powell, Claire Larkin, Arabela Quiroga, Michael J. Fischer, Claudia M. Lora, Jinsong Chen, Celestine Missikpode, Madison Pineda, Xiaoming Zhang, Jesse Y. Hsu, Stewart Shankman, James Lash, CRIC Study Investigators. Validation of the Beck Depression Inventory in US Hispanic Patients with CKD. Clinical Journal of the American Society of Nephrology. 2025, 20(4), 495-501. <a href="https://doi.org/10.2215/CJN.0000000655" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.0000000655</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39960770/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ovid.com/10.2215/CJN.0000000655" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Lucia Mazzolai, Gisela Teixido-Tura, Stefano Lanzi, Vinko Boc, Eduardo Bossone, Marianne Brodmann, Alessandra Bura-Rivière, Julie De Backer, Sebastien Deglise, Alessandro Della Corte, Christian Heiss, Marta Kałużna-Oleksy, Donata Kurpas, Carmel M. McEniery, Tristan Mirault, Agnes A. Pasquet, Alex Pitcher, Hannah A. I. Schaubroeck, Oliver Schlager, Per Anton Sirnes, Muriel G. Sprynger, Eugenio Stabile, Françoise Steinbach, Matthias Thielmann, Roland R. J. van Kimmenade, Maarit Venermo, Jose F. Rodriguez-Palomares, ESC Scientific Document Group. 2024 ESC Guidelines for the management of peripheral arterial and aortic diseases. European Heart Journal. 2024, 45(36), 3538-3700. <a href="https://doi.org/10.1093/eurheartj/ehae179" target="_blank" rel="noopener noreferrer">DOI 10.1093/eurheartj/ehae179</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39210722/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/eurheartj/article/45/36/3538/7738955" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Santiago Callegari, Eman Mubarak, Gaëlle Romain, Jonathan Golledge, Carlos Mena-Hurtado, Kim G. Smolderen. Role of Depression and Anxiety in Peripheral Artery Disease: Correlates, Outcomes, and Considerations for Treatment. Arteriosclerosis, Thrombosis, and Vascular Biology. 2026, 46(4), e322135. <a href="https://doi.org/10.1161/ATVBAHA.125.322135" target="_blank" rel="noopener noreferrer">DOI 10.1161/ATVBAHA.125.322135</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41711026/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ahajournals.org/doi/10.1161/ATVBAHA.125.322135" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Heather L. Gornik, Herbert D. Aronow, Philip P. Goodney, Shipra Arya, Luke Packard Brewster, Lori Byrd, Venita Chandra, Douglas E. Drachman, Jennifer M. Eaves, Jonathan K. Ehrman, John N. Evans, Thomas S. D. Getchius, J. Antonio Gutiérrez, Beau M. Hawkins, Connie N. Hess, Karen J. Ho, W. Schuyler Jones, Esther S. H. Kim, Scott Kinlay, Lee Kirksey, Debra Kohlman-Trigoboff, Chandler A. Long, Amy West Pollak, Saher S. Sabri, Lawrence B. Sadwin, Eric A. Secemsky, Maya Serhal, Mehdi H. Shishehbor, Diane Treat-Jacobson, Luke R. Wilkins. 2024 ACC/AHA/AACVPR/APMA/ABC/SCAI/SVM/SVN/SVS/SIR/VESS Guideline for the Management of Lower Extremity Peripheral Artery Disease: A Report of the American College of Cardiology/American Heart Association Joint Committee on Clinical Practice Guidelines. Circulation. 2024, 149(24), e1313-e1410. <a href="https://doi.org/10.1161/CIR.0000000000001251" target="_blank" rel="noopener noreferrer">DOI 10.1161/CIR.0000000000001251</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38743805/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ahajournals.org/doi/10.1161/CIR.0000000000001251" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>L. Parker Gregg, Thomas Carmody, Dustin Le, Nina Bharadwaj, Madhukar H. Trivedi, S. Susan Hedayati. Depression and the Effect of Sertraline on Inflammatory Biomarkers in Patients with Nondialysis CKD. Kidney360. 2020, 1(6), 436-446. <a href="https://doi.org/10.34067/KID.0000062020" target="_blank" rel="noopener noreferrer">DOI 10.34067/KID.0000062020</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35368605/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ovid.com/10.34067/KID.0000062020" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>L. Parker Gregg, Lynnel Goodman, Ella Q. Carroll, S. Susan Hedayati. A Practical Primer on How to Detect and Treat Depression in CKD. American Journal of Kidney Diseases. 2026, 87(2), 239-245. <a href="https://doi.org/10.1053/j.ajkd.2025.07.020" target="_blank" rel="noopener noreferrer">DOI 10.1053/j.ajkd.2025.07.020</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41241128/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0272638625011588" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>S. Susan Hedayati, L. Parker Gregg, Thomas Carmody, Nishank Jain, Marisa Toups, A. John Rush, Robert D. Toto, Madhukar H. Trivedi. Effect of Sertraline on Depressive Symptoms in Patients With Chronic Kidney Disease Without Dialysis Dependence: The CAST Randomized Clinical Trial. JAMA. 2017, 318(19), 1876-1890. <a href="https://doi.org/10.1001/jama.2017.17131" target="_blank" rel="noopener noreferrer">DOI 10.1001/jama.2017.17131</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/29101402/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://jama.jamanetwork.com/article.aspx?doi=10.1001/jama.2017.17131" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Rajnish Mehrotra, Daniel Cukor, Mark Unruh, Tessa Rue, Patrick Heagerty, Scott D. Cohen, Laura M. Dember, Yaminette Diaz-Linhart, Amelia Dubovsky, Tom Greene, Nancy Grote, Nancy Kutner, Madhukar H. Trivedi, Davin K. Quinn, Nisha Ver Halen, Steven D. Weisbord, Bessie A. Young, Paul L. Kimmel, S. Susan Hedayati. Comparative Efficacy of Therapies for Treatment of Depression for Patients Undergoing Maintenance Hemodialysis: A Randomized Clinical Trial. Annals of Internal Medicine. 2019, 170(6), 369-379. <a href="https://doi.org/10.7326/M18-2229" target="_blank" rel="noopener noreferrer">DOI 10.7326/M18-2229</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/30802897/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.acpjournals.org/doi/10.7326/M18-2229" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
<p><small><em>Poznámka k dôkazom: Primárna práca (Nizamuddin a spol., Am J Kidney Dis 2027) bola overená v PubMed (PMID 42913995), v Crossrefe a v OpenAlex; plný text nebol dostupný, preto sa všetky údaje o štúdii opierajú len o štruktúrovaný abstrakt. Záznam v PubMed neobsahuje erratum ani stiahnutie. Odporúčanie ACC/AHA 2024 bolo overené v plnom texte v PMC, odporúčanie ESC 2024 v plnom texte verzie uloženej v repozitári Ženevskej univerzity. Práce D'Oro a spol., Hernandezovej a spol., Callegariho a spol. a Greggovej a spol. (2026) boli overené v plnom texte v PMC, ostatné zdroje v abstraktoch v PubMed. Absolútny rozdiel a pomer hrubých mier sú náš odvodený výpočet. K odporúčaniu ACC/AHA 2024 bola publikovaná oprava (Circulation 2025, 151(14), e918; PMID 40193537); jej obsah sme neoverovali.</em></small></p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=periferne-arteriove-ochorenie-abi-skrining-ckd">Periférne arteriové ochorenie pri CKD: prečo prah ABI pod 0,9 nestačí</a></li>
<li><a href="article.php?slug=periferne-arteriove-ochorenie-hemodialyza-prevalencia-metaanalyza">Periférne artériové ochorenie u pacientov na hemodialýze: metaanalýza prevalencie</a></li>
<li><a href="article.php?slug=psychicka-tiesen-dusevna-porucha-nefrologia">Psychická tieseň nie je vždy duševná porucha: význam pre nefrologickú prax</a></li>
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
    'log_prefix' => 'add_depresivne-symptomy-periferne-arteriove-ochorenie-ckd-cric_article',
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
