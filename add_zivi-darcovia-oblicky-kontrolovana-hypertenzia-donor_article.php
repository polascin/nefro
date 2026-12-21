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
    'title'        => 'Živí darcovia obličky s kontrolovanou hypertenziou: sedem rokov sledovania v kohorte DONOR',
    'slug'         => 'zivi-darcovia-oblicky-kontrolovana-hypertenzia-donor',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Prospektívna kohorta DONOR: 54 starších darcov s kontrolovanou hypertenziou malo počas 7 rokov podobný vývoj eGFR a albuminúrie (17 % oproti 19 %) ako normotenzní darcovia. Malý súbor neistotu nevylučuje.',
    'content'      => <<<'HTML'
<p>Artériová hypertenzia patrila v starších odporúčaniach medzi časté dôvody na vylúčenie živého darcu obličky. Odporúčania KDIGO (Kidney Disease: Improving Global Outcomes) z roku 2017 pripúšťajú, že kandidát s hypertenziou kontrolovanou jedným alebo dvoma antihypertenzívami a bez poškodenia cieľových orgánov môže byť prijateľný, ak sa o ňom rozhodne individuálne [2]. Opora pre toto odporúčanie bola slabá a pracovná skupina to otvorene priznala. Prospektívna kohorta kanadskej a austrálskej siete DONOR (Donor Nephrectomy Outcomes Research), publikovaná online 17. 12. 2026 v časopise Transplantation Direct, teraz prináša údaje o 54 darcoch s kontrolovanou hypertenziou pred darovaním, ktorých porovnala s 924 normotenznými darcami [1].</p>
<p>Hlavné zistenie je upokojujúce, ale úzke. U starostlivo vybraných, v priemere 58-ročných darcov s dobre kontrolovaným tlakom sa vývoj eGFR (odhadovanej glomerulovej filtrácie) a výskyt albuminúrie počas mediánu siedmich rokov po nefrektómii nelíšili od porovnateľných normotenzných darcov. Malá skupina, nízka štatistická sila a signály v oblasti kardiovaskulárnych udalostí a zlyhania štepu u príjemcov však bránia tomu, aby sa výsledok čítal ako všeobecné povolenie.</p>
<figure>
<a href="img/zivi-darcovia-oblicky-kontrolovana-hypertenzia-donor.webp" rel="noopener noreferrer" target="_blank"><img src="img/zivi-darcovia-oblicky-kontrolovana-hypertenzia-donor.webp" alt="Dve priesvitné obličky spojené tenkou svetelnou líniou, medzi nimi tlakomer bez stupnice." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna k sledovaniu živých darcov obličky s kontrolovanou artériovou hypertenziou. Nejde o snímku konkrétneho pacienta ani prípravku.</figcaption>
</figure>
<h2>Prečo je hypertenzia u darcu citlivá otázka</h2>
<p>Po odstránení jednej obličky klesne celková glomerulová filtrácia približne o tretinu. V kohorte DONOR bol priemerný pokles eGFR u normotenzných darcov v prvom roku 32 ml/min/1,73 m² [5]. Zvyšná oblička sa prispôsobí. Longitudinálna štúdia 21 darcov s podrobným fyziologickým vyšetrením ukázala, že filtrácia jednej obličky sa po darovaní zvýšila asi o 40 % a že tento nárast možno pripísať zväčšeniu filtračnej plochy, teda nárastu ultrafiltračného koeficientu pri hyperperfúzii a hypertrofii glomerulov. Autori nenašli doklad o glomerulovej hypertenzii, prevalencia artériovej hypertenzie medzi darcami však stúpla zo 14 % v skorom období na 57 % po mediáne 6,3 roka [8].</p>
<p>Práve tu vzniká obava. Artériová hypertenzia je v bežnej populácii rizikovým faktorom chronickej choroby obličiek (CKD) a nefrosklerózy, ktorá sa pri štandardnom vyšetrení darcu nemusí prejaviť ani v kreatiníne, ani v albuminúrii. Odporúčania KDIGO upozorňujú, že subklinická patológia alebo starnutie môžu kompenzáciu zvyšnej obličky obmedziť [2]. Z metaanalýzy kohort všeobecnej populácie, z ktorej vychádza kalkulačka rizika zlyhania obličiek pre kandidátov na darovanie, vyplynulo, že každé zvýšenie systolického tlaku o 20 mm Hg súviselo so zvýšením rizika zlyhania obličiek o 42 % a že samotné užívanie antihypertenzív bolo asociované s vyšším rizikom [2, 13].</p>
<p>Na druhej strane stojí nedostatok orgánov. Odmietnutie každého kandidáta s hypertenziou by vyradilo najmä starších príbuzných, ktorí sú pri dobre kontrolovanom tlaku často zdravší ako mnohí mladší kandidáti s inými rizikami. Otázka teda neznie, či je hypertenzia rizikový faktor, ale či darovanie u starostlivo vybraného človeka s už liečenou hypertenziou zhoršuje jeho obličkovú prognózu nad rámec toho, čo by ho čakalo aj bez darovania.</p>
<h2>Čo bolo známe pred štúdiou DONOR</h2>
<p>Dôkazy o darcoch bez hypertenzie sú pomerne bohaté. Metaanalýza 48 štúdií s 5 145 darcami z roku 2006 ukázala, že krvný tlak bol 5 až 10 rokov po darovaní asi o 5 mm Hg vyšší, než by zodpovedalo starnutiu (systolický o 6 mm Hg, IS 2 až 11; diastolický o 4 mm Hg, IS 1 až 7) [9]. Súbežná metaanalýza 48 štúdií s 5 048 darcami zistila po priemerne 7 rokoch glomerulovú filtráciu 30 až 59 ml/min u 12 % a pod 30 ml/min u 0,2 % darcov, pričom po počiatočnom poklese nenasledovala zrýchlená strata funkcie [10].</p>
<p>Pri tvrdom výsledku, zlyhaní obličiek, sa obraz zmenil, keď sa darcovia začali porovnávať so zdravými, podobne vybranými nedarcami namiesto bežnej populácie. V americkej kohorte 96 217 darcov bolo odhadované riziko zlyhania obličiek 15 rokov po darovaní 30,8 na 10 000 darcov oproti 3,9 na 10 000 zdravých nedarcov; odhadované celoživotné riziko bolo 90 na 10 000 darcov, 14 na 10 000 zdravých nedarcov a 326 na 10 000 v nevybranej bežnej populácii [11]. Nórska kohorta 1 901 darcov s mediánom sledovania 15,1 roka zistila pomer rizík (HR) zlyhania obličiek 11,38 (IS 4,37 až 29,6) oproti kontrolám, ktoré by darovať mohli, a mierne vyššiu celkovú aj kardiovaskulárnu mortalitu [12]. Systematický prehľad 52 štúdií potvrdil vyššie relatívne riziko zlyhania obličiek pri nízkom absolútnom výskyte, približne 0,5 udalosti na 1 000 osoborokov [14].</p>
<p>Pre hypertenziu po darovaní je dnes najkvalitnejším zdrojom hlavná analýza tej istej kanadsko-austrálskej kohorty. U 924 normotenzných darcov a 396 nedarcov s rovnakým plánom sledovania sa počas mediánu 7,3 roka hypertenzia vyvinula u 17 % v oboch skupinách (vážený HR 1,11; IS 0,75 až 1,66). Darcovia mali po počiatočnom poklese dokonca o 1,4 ml/min/1,73 m² za rok pomalší pokles eGFR než nedarcovia, ale 47 % z nich malo aspoň raz eGFR 30 až 60 ml/min/1,73 m² (u nedarcov 5 %). Albuminúria sa vyskytla u 15 % darcov a 11 % nedarcov (HR 1,46; IS 0,97 až 2,21) [5].</p>
<p>O darcoch s hypertenziou už pred darovaním sa vedelo oveľa menej. Jednu z prvých štruktúrovaných skúseností opísala Mayo Clinic v roku 2004: zo 148 darcov malo 24 hypertenziu potvrdenú ambulantným monitorovaním tlaku aj ordinačným meraním. Boli starší (53,4 oproti 41,4 roka), po darovaní mali nižšiu glomerulovú filtráciu meranú iotalamátom (61 oproti 68 ml/min/1,73 m²), no po úprave na vek sa samostatný vplyv krvného tlaku nepreukázal. Tlak u hypertonikov po darovaní pri nefarmakologickej aj farmakologickej liečbe klesol a proteinúria ani mikroalbuminúria sa nezmenili. Sledovanie však trvalo len približne 282 dní [7]. Odporúčania KDIGO z roku 2017 našli v systematickej rešerši iba tri štúdie o výsledkoch podľa tlaku pred darovaním, všetky s veľmi nízkou kvalitou [2].</p>
<p>Systematický prehľad a metaanalýza z roku 2026 zahrnuli 17 štúdií so 4 881 darcami s hypertenziou a 40 565 normotenznými darcami pri mediáne sledovania 5 rokov. Rozdiel v riziku zlyhania obličiek, eGFR ≤45 ml/min/1,73 m² ani veľkých kardiovaskulárnych udalostí sa nepreukázal, mortalita však bola u hypertonikov vyššia. Autori sami upozornili na potrebu dlhšieho sledovania, najmä mladších darcov [4]. Väčšina zahrnutých prác bola retrospektívna, výsledky zisťovala heterogénne a často v jednom časovom bode a neskúmala albuminúriu ani trajektóriu eGFR [1].</p>
<h2>Ako bola štúdia navrhnutá</h2>
<p>Living Kidney Donor Safety Study (NCT00319579) je multicentrická prospektívna kohorta, ktorá v rokoch 2004 až 2014 zaradila 1 042 živých darcov a 396 zdravých nedarcov v 17 transplantačných centrách, z toho 12 v Kanade a 5 v Austrálii [1, 6]. Darcovia boli zaradení pred operáciou. Merania pred darovaním zahŕňali štandardizovaný dotazník, krvný tlak, kreatinín stanovený metódou izotopového riedenia s hmotnostnou spektrometriou, proteinúriu a hematúriu. Sledovanie pokračovalo ročnými dotazníkmi, domácimi meraniami tlaku automatickým tlakomerom podľa štandardizovaného postupu a laboratórnymi vyšetreniami do roku 2021. Darcovia absolvovali medián 14 domácich meraní. Východiskové merania sa robili najmenej týždeň pred nefrektómiou, aby sa obmedzil vplyv úzkosti. eGFR sa počítala rovnicou CKD-EPI 2021 [1].</p>
<p>Hypertenzia pred darovaním bola definovaná buď priemerným systolickým tlakom ≥140 mm Hg alebo diastolickým ≥90 mm Hg zo študijných meraní, alebo lekárom stanovenou diagnózou s užívaním antihypertenzív. Kontrolnú skupinu tvorili normotenzní darcovia so štandardnými kritériami. Obe skupiny museli spĺňať rovnaké vstupné kritériá podštúdie: vek 18 až 70 rokov, kreatinín pod 115 µmol/l u mužov a pod 90 µmol/l u žien alebo klírens podľa Cockcrofta a Gaulta nad 80 ml/min, bez proteinúrie a hematúrie, index telesnej hmotnosti pod 35 kg/m², normálna glykémia a bez anamnézy ochorenia obličiek, diabetu, nádoru, kardiovaskulárnej alebo pľúcnej choroby [1].</p>
<p>Skupiny sa pôvodne výrazne líšili. Darcovia s hypertenziou boli starší (58 oproti 47 rokom), častejšie muži a genetickí príbuzní príjemcu, mali vyšší index telesnej hmotnosti, nižšiu eGFR, častejšiu hypercholesterolémiu a rodinnú anamnézu hypertenzie a kardiovaskulárnych udalostí. Autori preto použili váženie inverznou pravdepodobnosťou expozície podľa skóre náchylnosti (propensity score) s váhami pre priemerný účinok u exponovaných. Do modelu vstúpil vek, pohlavie, etnicita, vzťah k príjemcovi, eGFR, fajčenie, index telesnej hmotnosti, hypercholesterolémia, depresia a rodinná anamnéza zlyhania obličiek. Po vážení boli skupiny vyrovnané vo väčšine charakteristík, nie však v krvnom tlaku, ktorý zámerne nebol súčasťou modelu, a v rodinnej anamnéze hypertenzie, infarktu myokardu a cievnej mozgovej príhody [1].</p>
<p>Tento postup má dôsledok, ktorý treba pri čítaní výsledkov mať na pamäti. Do váženej analýzy prispelo všetkých 924 normotenzných darcov, no pre nerovnaké váhy bola ich efektívna veľkosť len 54. Porovnanie je teda v podstate porovnaním 54 hypertonikov s váženou vzorkou, ktorá zodpovedá 54 starším normotenzným darcom. Výpočet sily štúdie počítal s viac ako 80 % silou na zachytenie rozdielu 5 ml/min/1,73 m² v zmene eGFR od začiatku po poslednú návštevu. Na zriedkavé tvrdé udalosti štúdia dimenzovaná nebola. Odhady autori neupravovali na mnohopočetné porovnania a výslovne ich označili za príspevok k poznaniu, ktorý treba potvrdiť [1].</p>
<h2>Kto boli darcovia s hypertenziou</h2>
<p>Zo 54 darcov s hypertenziou bolo 54 % žien a 83 % belochov, priemerný vek bol 58 ± 8 rokov a 63 % bolo geneticky príbuzných príjemcovi. Priemerný tlak zo študijných meraní bol 132/78 mm Hg oproti 120/73 mm Hg u nevážených normotenzných darcov (po vážení 123/74 mm Hg). U 35 z nich bolo k dispozícii 24-hodinové ambulantné monitorovanie s priemerom 126/76 mm Hg. Priemerná eGFR bola 95 ± 12 ml/min/1,73 m² a 15 % malo eGFR pod 80 ml/min/1,73 m² [1].</p>
<p>Diagnóza bola u väčšiny čerstvá: 63 % dostalo diagnózu alebo začalo liečbu v posledných dvoch rokoch pred nefrektómiou, 20 % 3 až 9 rokov a 13 % 10 a viac rokov pred ňou. Antihypertenzíva užívalo 43 z 54 darcov (80 %), 65 % jeden liek a 15 % dva lieky. Z týchto 43 užívalo 29 inhibítor angiotenzín konvertujúceho enzýmu alebo blokátor receptora pre angiotenzín II, 11 diuretikum, 10 blokátor vápnikových kanálov a jeden betablokátor. Medián skóre intenzity antihypertenznej liečby (súčet podielov predpísanej a maximálnej dennej dávky) bol na začiatku aj na konci sledovania 0,50. Jedenásť darcov bez liečby malo lekársku diagnózu hypertenzie a priemer študijných meraní ≥140/90 mm Hg. Autori predpokladajú, že klinické merania, na základe ktorých ich centrá schválili, boli nižšie, keďže kandidát s neliečenou hypertenziou by v Kanade schválený nebol [1].</p>
<p>Je to teda veľmi špecifická skupina: starší ľudia s miernou, väčšinou nedávno zistenou hypertenziou, prevažne na jednom lieku, s nízkou intenzitou liečby, zachovanou funkciou obličiek a bez známok poškodenia cieľových orgánov.</p>
<h2>Výsledky u darcov</h2>
<p>Hlavné výsledky prehľadne zhŕňa tabuľka. Všetky uvedené porovnania sú vážené, ak nie je uvedené inak.</p>
<div class="table-responsive" role="region" aria-label="Vážené výsledky u darcov s hypertenziou a bez nej" tabindex="0"><table>
<thead><tr><th scope="col">Ukazovateľ</th><th scope="col">Darcovia s hypertenziou (n = 54)</th><th scope="col">Normotenzní darcovia, vážená vzorka</th><th scope="col">Rozdiel alebo HR (95 % IS)</th></tr></thead>
<tbody>
<tr><th scope="row">Pokles eGFR za prvý rok</th><td>35,8 %</td><td>34,1 %</td><td>rozdiel 1,7 percentuálneho bodu (-1,1 až 4,5)</td></tr>
<tr><th scope="row">Zmena eGFR od 1. roka po poslednú návštevu</th><td>+6,1 ml/min/1,73 m²</td><td>+1,6 ml/min/1,73 m²</td><td>4,6 (1,3 až 7,9)</td></tr>
<tr><th scope="row">Ročná zmena eGFR od 1. roka</th><td>+0,8 ml/min/1,73 m² za rok</td><td>+0,5 ml/min/1,73 m² za rok</td><td>0,3 (-0,2 až 0,8)</td></tr>
<tr><th scope="row">Medián eGFR pri poslednej návšteve</th><td>67 ml/min/1,73 m²</td><td>62 ml/min/1,73 m²</td><td>neuvádza sa</td></tr>
<tr><th scope="row">eGFR &lt;60 ml/min/1,73 m² aspoň raz</th><td>31 (57 %)</td><td>37 (69 %)</td><td>HR 0,83 (0,56 až 1,23)</td></tr>
<tr><th scope="row">eGFR &lt;45 ml/min/1,73 m² aspoň raz</th><td>12 (22 %)</td><td>7 (13 %)</td><td>HR 1,83 (0,85 až 3,91)</td></tr>
<tr><th scope="row">Nová albuminúria (ACR ≥3 mg/mmol)</th><td>9 (17 %)</td><td>10 z 53 (19 %)</td><td>HR 1,01 (0,47 až 2,15)</td></tr>
<tr><th scope="row">Úmrtie alebo veľká kardiovaskulárna udalosť</th><td>5 (9 %)</td><td>2 (4 %)</td><td>HR 3,57 (1,09 až 11,70)</td></tr>
</tbody></table></div>
<p><strong>Funkcia obličiek.</strong> Pokles eGFR v prvom roku po nefrektómii bol v oboch skupinách prakticky rovnaký, absolútne 33,6 oproti 32,1 ml/min/1,73 m². Po prvom roku eGFR v oboch skupinách mierne stúpala, u hypertonikov o niečo viac. Rozdiel v ročnej zmene (0,3 ml/min/1,73 m² za rok) bol malý a štatisticky nevýznamný, rozdiel v celkovej zmene od prvého roka po poslednú návštevu (4,6 ml/min/1,73 m²) bol štatisticky významný, ale v prospech darcov s hypertenziou. Medián eGFR na konci sledovania bol 67 oproti 62 ml/min/1,73 m². Žiadny darca nedosiahol eGFR pod 30 ml/min/1,73 m² a nikto nedospel k zlyhaniu obličiek [1].</p>
<p>Výsledok pre eGFR pod 45 ml/min/1,73 m² si zaslúži pozornejšie čítanie. V nevážených číslach dosiahlo túto hodnotu aspoň raz 22 % hypertonikov a 7 % normotenzných darcov (nevážený HR 3,45; IS 1,86 až 6,39), aspoň dvakrát 11 % oproti 3 %. Po vážení sa rozdiel zmenšil (HR 1,83; IS 0,85 až 3,91) [1]. Nevážený rozdiel teda zrejme vo veľkej miere súvisel s vekom a ďalšími východiskovými charakteristikami, ktoré váženie vyrovnalo. Široký interval spoľahlivosti však zahŕňa aj takmer štvornásobné zvýšenie rizika, takže z tohto výsledku nemožno vyvodiť, že rozdiel neexistuje.</p>
<p><strong>Albuminúria.</strong> Nová albuminúria s pomerom albumínu ku kreatinínu v moči (ACR) ≥3 mg/mmol (≥30 mg/g) sa vyskytla u 17 % hypertonikov a 19 % vážených normotenzných darcov, v oboch skupinách s incidenciou 3,0 na 100 osoborokov. Geometrický pomer priemerov ACR pri poslednej návšteve bol 1,02 (IS 0,74 až 1,40). Albuminúriu nad 30 mg/mmol nemal žiadny darca s hypertenziou [1].</p>
<p><strong>Kardiovaskulárne udalosti a úmrtie.</strong> Tu sa objavil jediný výraznejší nepriaznivý signál. Zložený ukazovateľ úmrtia alebo veľkej kardiovaskulárnej udalosti (infarkt myokardu, cievna mozgová príhoda, koronárna revaskularizácia) sa vyskytol u 5 z 54 hypertonikov oproti 4 % váženej kontroly, teda 1,5 oproti 0,5 udalosti na 100 osoborokov (vážený HR 3,57; IS 1,09 až 11,70). V neváženej analýze s úpravou na vek, pohlavie, index telesnej hmotnosti a rodinnú anamnézu zlyhania obličiek bol odhad v rovnakom smere, ale menší a nepresný (HR 2,57; IS 0,92 až 7,22). Samotné veľké kardiovaskulárne udalosti postihli 4 darcov s hypertenziou (vážený HR 2,35; IS 0,74 až 7,50) a zomrel jeden [1]. Pri piatich udalostiach je odhad veľmi nestabilný. Dôležitejšie je, že kontrolnou skupinou boli normotenzní darcovia. Štúdia preto nevie oddeliť riziko, ktoré prináša samotná hypertenzia, od rizika, ktoré by mohlo pridať darovanie u človeka s hypertenziou. Na to by bola potrebná kontrolná skupina hypertonikov, ktorí nedarovali.</p>
<p><strong>Liečba a kvalita života.</strong> Intenzita antihypertenznej liečby sa počas sledovania nemenila, medián skóre bol na začiatku aj na konci 0,50. Fyzická zložka kvality života (dotazník SF-36) sa v oboch skupinách tri mesiace po darovaní prechodne zhoršila bez podstatného rozdielu medzi skupinami. Psychická zložka bola u hypertonikov horšia o rok (rozdiel -3,9; IS -7,0 až -0,9) a o tri roky po darovaní, do poslednej návštevy sa rozdiel zmenšil na -1,7 (IS -5,3 až 1,9) [1].</p>
<h2>Výsledky u príjemcov</h2>
<p>Údaje o príjemcoch boli dostupné pre 764 transplantácií: 41 obličiek pochádzalo od darcov s hypertenziou a 723 od normotenzných darcov. Východiskové charakteristiky príjemcov boli podobné (priemerný vek 46 oproti 47 rokom, dialýza pred transplantáciou 61 % oproti 64 %). Zlyhanie štepu nastalo u 8 zo 41 príjemcov (20 %) obličky od hypertonika a u 45 zo 723 (6 %) príjemcov obličky od normotenzného darcu (upravený HR 3,74; IS 1,75 až 8,01). Úmrtie postihlo 7 % príjemcov v každej skupine (HR 1,34; IS 0,41 až 4,34) [1].</p>
<p>Autori sami označili tento výsledok za exploračný. Opiera sa o 41 exponovaných príjemcov a chýbali údaje o imunosupresii, zhode HLA a studenej ischémii, ktoré sa medzi skupinami mohli líšiť [1]. Signál však nie je ojedinelý. V kórejskej celonárodnej prospektívnej kohorte 3 907 príjemcov mali príjemcovia obličky od živého darcu s hypertenziou vyššie riziko straty štepu cenzurovanej na úmrtie (upravený HR 2,91) a ich výsledky sa podobali výsledkom príjemcov obličky od normotenzného zomretého darcu; medián sledovania však bol len 21,8 mesiaca [17]. Metaanalýza 15 prác z roku 2019 odhadla pre hypertenziu darcu (živého aj zomretého) relatívne riziko zlyhania štepu 1,31 (IS 1,06 až 1,63) bez vplyvu na mortalitu príjemcov [18]. Naopak, v americkom registri 37 901 príjemcov hypertenzia vzniknutá u darcu do dvoch rokov po darovaní so zlyhaním štepu nesúvisela (HR 1,03; IS 0,85 až 1,25), hoci vyšší systolický tlak darcu po darovaní áno (HR 1,05 na 10 mm Hg; IS 1,03 až 1,08) [19]. Hypertenzia diagnostikovaná pred darovaním a hypertenzia vzniknutá po ňom sú rozdielne expozície a ich výsledky nemožno zamieňať.</p>
<p>Biologické vysvetlenie je zatiaľ hypotéza: oblička od dlhšie hypertenzného alebo staršieho darcu môže mať menšiu funkčnú rezervu, napríklad pre subklinickú arteriolosklerózu, ktorú bežné predtransplantačné vyšetrenie nezachytí [2]. Ide o úvahu, nie o zistenie štúdie DONOR.</p>
<h2>Čo odporúčania hovoria a ako do nich štúdia zapadá</h2>
<p>Kapitola 10 odporúčaní KDIGO pre živých darcov požaduje meranie tlaku aspoň pri dvoch príležitostiach vyškoleným personálom kalibrovaným prístrojom a pri nejasnom náleze ambulantné monitorovanie alebo opakované štandardizované meranie. Kandidát s hypertenziou kontrolovanou pod 140/90 mm Hg jedným alebo dvoma antihypertenzívami a bez poškodenia cieľových orgánov môže byť prijateľný, pričom rozhodnutie sa má odvíjať od jeho demografického a zdravotného profilu vo vzťahu k prahu prijateľného rizika transplantačného programu. Za poškodenie cieľových orgánov považuje KDIGO prekonanú kardiovaskulárnu udalosť, albuminúriu nad 30 mg/d (ACR nad 3 mg/mmol), zníženú funkciu obličiek (napríklad glomerulová filtrácia pod 60 ml/min/1,73 m²), hypertenznú retinopatiu alebo hypertrofiu ľavej komory. Nekontrolovaná hypertenzia a hypertenzia s poškodením cieľových orgánov sú dôvodom na vylúčenie. Okrem odporúčania 10.6 (informovať kandidáta, že darovanie môže urýchliť vzostup tlaku a potrebu liečby, stupeň 2D) nie sú odporúčania tejto kapitoly odstupňované, pretože rešerš nenašla vhodné štúdie [2].</p>
<p>Britské odporúčania BTS a Renal Association z roku 2018 kritériá pre hypertenziu darcu oproti predchádzajúcej verzii nezmenili, kladú však väčší dôraz na ambulantné monitorovanie tlaku a celkové kardiovaskulárne riziko [3]. Ich plné znenie [3] pripúšťa darovanie pri miernej až stredne ťažkej hypertenzii kontrolovanej pod 140/90 mm Hg (alebo 135/85 mm Hg pri ambulantnom či domácom meraní) jedným alebo dvoma liekmi bez poškodenia cieľových orgánov a vylučuje darcov, u ktorých tlak takto kontrolovaný nie je, ktorí majú retinopatiu, hypertrofiu ľavej komory, proteinúriu alebo prekonanú kardiovaskulárnu chorobu, alebo ktorých celoživotné kardiovaskulárne a obličkové riziko je neprijateľné.</p>
<p>Darcovia v štúdii DONOR tomuto rámcu presne zodpovedajú: dobre kontrolovaný tlak, väčšinou jeden liek, nízka intenzita liečby, bez poškodenia cieľových orgánov. Štúdia tak nepodporuje rozšírenie kritérií, ale v jednej z najväčších a najdlhšie sledovaných prospektívnych kohort s porovnateľnou kontrolnou skupinou dokladá, že súčasná opatrná prax v centrách, ktoré ju používali, nevedie počas siedmich rokov k horšej funkcii obličiek darcu [1].</p>
<p>Odporúčania KDIGO zároveň presadzujú, aby sa o kandidátovi nerozhodovalo podľa jednotlivých rizikových faktorov izolovane, ale podľa odhadu celoživotného rizika zlyhania obličiek z celého profilu [2]. Projekčný model Gramsovej a spolupracovníkov z údajov takmer piatich miliónov osôb ukázal, že odhadované 15-ročné riziko bez darovania je u 40-ročného človeka s profilom typického darcu veľmi nízke a závisí od veku, pohlavia a etnicity; hypertenzia, nižšia eGFR, vyššia albuminúria, fajčenie a obezita ho zvyšujú. Pozorované 15-ročné riziko u amerických darcov bolo 3,5- až 5,3-krát vyššie ako projekcia bez darovania [13]. V modelových celoživotných projekciách bolo riziko najvyššie v najmladšej vekovej skupine [13], čo zodpovedá dlhšiemu zostávajúcemu životu s jednou obličkou. Aj preto sa výsledok štúdie DONOR nedá preniesť na mladých hypertonikov.</p>
<p>Do budúcnosti vstupuje ďalšia premenná. Severoamerické odporúčania ACC/AHA definujú hypertenziu od hodnoty 130/80 mm Hg už od roku 2017 a aktualizácia z roku 2025 túto hranicu potvrdila. Prehľad o hodnotení kandidátov na darovanie z roku 2026 upozorňuje, že viac kandidátov tak môže byť odmietnutých alebo odložených, kým nedosiahnu nové cieľové hodnoty [20]. Darcovia v štúdii DONOR boli klasifikovaní podľa hranice 140/90 mm Hg a ich priemerný tlak 132/78 mm Hg by novú hranicu 130/80 mm Hg nespĺňal. Ako budú tieto zmeny interpretované v hodnotení darcov, zatiaľ nie je jasné.</p>
<h2>Osobitné skupiny a otázky, na ktoré štúdia neodpovedá</h2>
<p><strong>Mladší kandidáti.</strong> Zo 54 darcov s hypertenziou bol mladší ako 40 rokov jediný. Mladý hypertonik má pred sebou desaťročia s jednou obličkou a vyššie celoživotné kardiovaskulárne riziko. Autori výslovne varujú pred extrapoláciou na mladších kandidátov [1].</p>
<p><strong>Etnicita.</strong> Až 83 % darcov s hypertenziou boli belosi s univerzálnym prístupom k zdravotnej starostlivosti. Na darcov afrického pôvodu, u ktorých je riziko zlyhania obličiek po darovaní vyššie [11], výsledok nemožno preniesť. Súvisiacu otázku genotypizácie APOL1 u živých darcov rozoberá <a href="article.php?slug=genotypizacia-apol1-zivy-darca-oblicky">samostatný článok</a>.</p>
<p><strong>Ženy v reprodukčnom veku.</strong> Pri ženách, ktoré po darovaní plánujú tehotenstvo, treba myslieť na samostatné riziko. Retrospektívna ontárijská kohorta zistila gestačnú hypertenziu alebo preeklampsiu v 11 % tehotenstiev po darovaní oproti 5 % u zdravých nedarkýň (pomer šancí 2,4; IS 1,2 až 5,0) [15]. Darkyne s hypertenziou v štúdii DONOR boli v priemere 58-ročné, takže túto otázku štúdia nerieši.</p>
<p><strong>Dlhodobé kardiovaskulárne riziko.</strong> U zdravých darcov bez hypertenzie ontárijská kohorta 2 028 darcov nezistila počas mediánu 6,5 roka vyššie riziko veľkých kardiovaskulárnych udalostí ako u zdravých nedarcov [16]. Pri hypertonikoch je takýto dôkaz k dispozícii len v podobe piatich udalostí z kohorty DONOR a nepresného signálu vyššej mortality z metaanalýzy [1, 4].</p>
<p><strong>Dĺžka sledovania.</strong> Medián siedmich rokov je na prospektívnu kohortu dlhý, na prirodzený vývoj hypertenznej nefrosklerózy krátky. Zlyhanie obličiek sa u darcov v americkom registri objavovalo v priemere 8,6 roka po darovaní [11].</p>
<p>Súvislosti veku darcu s výsledkom štepu sa venuje článok o <a href="article.php?slug=zivi-darcovia-nad-65-rokov-prezivanie-stepu-vek-prijemcu">živých darcoch vo veku 65 rokov a viac</a>, fyziologickej adaptácii zvyšnej obličky článok o <a href="article.php?slug=zivy-darca-adaptacia-filtracie-velkost-prijemcu">adaptácii filtrácie po darovaní</a> a komunikácii absolútneho rizika s kandidátom článok o <a href="article.php?slug=darovanie-oblicky-zijuci-darca-absolutne-riziko-a-slobodny-suhlas">slobodnom súhlase živého darcu</a>.</p>
<h2>Hodnotenie metodiky a limity</h2>
<p>K silným stránkam patrí prospektívny dizajn so zaradením pred operáciou, rovnaký plán ročného sledovania pre všetkých, štandardizované domáce merania tlaku, štandardizované zisťovanie výsledkov pri ročných návštevách, 7 306 meraní eGFR a strata zo sledovania pod 10 %. Váženie podľa skóre náchylnosti vyrovnalo väčšinu meraných rozdielov a výsledky pre eGFR boli zhodné aj v neváženej analýze s úpravou na kovariáty [1].</p>
<p>Limity sú však podstatné a autori ich nezakrývajú:</p>
<ul>
<li>Skupina 54 darcov s hypertenziou je malá a efektívna veľkosť váženej kontrolnej skupiny je tiež 54. Štúdia bola dimenzovaná na rozdiel v zmene eGFR, nie na tvrdé obličkové či kardiovaskulárne výsledky. Neprítomnosť rozdielu preto nie je dôkazom neprítomnosti rozdielu, čo dobre ilustruje interval spoľahlivosti pre eGFR pod 45 ml/min/1,73 m² (0,85 až 3,91).</li>
<li>Malý počet nedovolil stratifikáciu podľa veku ani počtu liekov.</li>
<li>Ako pri každej observačnej štúdii nemožno vylúčiť reziduálne skreslenie. Váženie nezahŕňalo krvný tlak a nevyrovnalo rodinnú anamnézu hypertenzie a kardiovaskulárnych udalostí.</li>
<li>Kontrolná skupina boli normotenzní darcovia, nie hypertonici bez darovania. Riziko pripísateľné darovaniu u človeka s hypertenziou štúdia neurčuje.</li>
<li>Jedenásť darcov bez liečby malo v študijných meraniach priemer ≥140/90 mm Hg. Ukazuje to, aké odlišné môžu byť klinické a štandardizované merania, a podporuje požiadavku opakovaného alebo ambulantného merania.</li>
<li>eGFR je odhad z kreatinínu. Pri meniacej sa svalovej hmote starnúcich darcov môže rozdiel v eGFR o niekoľko ml/min/1,73 m² odrážať nefiltračné determinanty kreatinínu, nielen filtráciu.</li>
<li>Výsledky u príjemcov sú exploračné a bez kľúčových transplantačných kovariátov.</li>
<li>Výsledky sa vzťahujú na darcov z rokov 2004 až 2014 a na zdravotnícke systémy Kanady a Austrálie.</li>
</ul>
<p>Štúdiu financoval Canadian Institutes of Health Research s partnerským príspevkom spoločností Astellas Canada a Novartis. Podľa autorov financujúce subjekty do analýzy ani písania nezasahovali a autori neuvádzajú konflikt záujmov [1].</p>
<h2>Čo z toho vyplýva pre prax</h2>
<p>Údaje štúdie DONOR podporujú, nie rozširujú, existujúci rámec odporúčaní KDIGO a BTS. Pre starostlivo vybraného, staršieho kandidáta s miernou, dobre kontrolovanou hypertenziou na jednom alebo dvoch liekoch, bez poškodenia cieľových orgánov a so zachovanou funkciou obličiek, dnes existuje prospektívny dôkaz, že počas približne siedmich rokov sa jeho eGFR a albuminúria vyvíjajú podobne ako u porovnateľného normotenzného darcu [1, 2, 3].</p>
<p>Klinicky dôležité je, čo z výsledkov nevyplýva. Nevyplýva z nich bezpečnosť pre mladých hypertonikov, pre darcov na troch a viac liekoch, pre darcov s nejasne kontrolovaným tlakom ani pre populácie s vyšším obličkovým rizikom. Nevyplýva z nich ani istota o dlhodobom kardiovaskulárnom riziku darcu a o výsledkoch štepu u príjemcu. Autori odporúčajú o týchto neistotách hovoriť s kandidátom aj s príjemcom [1]. Odporúčania KDIGO navrhujú, aby kandidát vedel, že darovanie môže urýchliť vzostup tlaku a potrebu liečby a že nekontrolovaná hypertenzia môže poškodiť zvyšnú obličku [2].</p>
<p>Z metodiky štúdie vyplýva aj praktický detail: rozdiel medzi klinickými a štandardizovanými domácimi meraniami bol u neliečených darcov taký veľký, že autori odporúčajú u kandidátov s anamnézou hypertenzie ďalšie merania [1]. Zodpovedá to odporúčaniu KDIGO použiť ambulantné monitorovanie alebo opakované štandardizované meranie pri nejasnom náleze a odporúčaniu BTS použiť ho pri vysokom, hraničnom alebo premenlivom tlaku a u liečených kandidátov [2, 3]. KDIGO zároveň pripomína význam prístupu k zdravotnej starostlivosti a pravidelného sledovania u darcov s hypertenziou a BTS zaraďuje meranie tlaku do ročného sledovania každého darcu [2, 3].</p>
<h2>Záver</h2>
<p>Prospektívna kohorta 54 starších darcov s dobre kontrolovanou hypertenziou ukázala počas mediánu siedmich rokov podobný vývoj eGFR a albuminúrie ako u porovnateľných normotenzných darcov, bez zlyhania obličiek a bez eGFR pod 30 ml/min/1,73 m². Ide o najlepší dostupný dôkaz pre opatrnú prax, ktorú odporúčania už pripúšťajú, nie o dôkaz, ktorý by ju rozširoval. Nepresný signál vyššieho výskytu úmrtia alebo kardiovaskulárnych udalostí u darcov a vyššieho výskytu zlyhania štepu u ich príjemcov treba brať ako hypotézu, ktorú musia overiť väčšie a dlhšie štúdie s rozmanitejšou populáciou darcov.</p>
<h2>Zdroje</h2>
<ol>
<li><small><em>Neil Boudville, Jennifer B Arnold, Meaghan S Cuerden, Jessica M Sontrop, Christine Dipchand, Liane S Feldman, John S Gill, Martin Karpinski, Scott Klarenbach, Greg Knoll, Charmaine E Lok, Matthew Miller, Mauricio Monroy-Cuadros, Christopher Nguan, G V Ramesh Prasad, Leroy Storsley, Amit X Garg, Donor Nephrectomy Outcomes Research (DONOR) Network. Outcomes of Living Kidney Donors with Preexisting Hypertension. Transplantation Direct. 2027, 13(1), e2030. Epub 17. 12. 2026. <a href="https://doi.org/10.1097/TXD.0000000000002030" target="_blank" rel="noopener noreferrer">DOI 10.1097/TXD.0000000000002030</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43215036/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ovid.com/10.1097/TXD.0000000000002030" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13885797/" target="_blank" rel="noopener noreferrer">PubMed Central</a></em></small></li>
<li><small><em>Krista L Lentine, Bertram L Kasiske, Andrew S Levey, Patricia L Adams, Josefina Alberú, Mohamed A Bakr, Lorenzo Gallon, Catherine A Garvey, Sandeep Guleria, Philip Kam-Tao Li, Dorry L Segev, Sandra J Taler, Kazunari Tanabe, Linda Wright, Martin G Zeier, Michael Cheung, Amit X Garg. KDIGO Clinical Practice Guideline on the Evaluation and Care of Living Kidney Donors. Transplantation. 2017, 101(8S Suppl 1), S1-S109. <a href="https://doi.org/10.1097/TP.0000000000001769" target="_blank" rel="noopener noreferrer">DOI 10.1097/TP.0000000000001769</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/28742762/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.lww.com/00007890-201708001-00006" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://kdigo.org/wp-content/uploads/2017/07/2017-KDIGO-LD-GL.pdf" target="_blank" rel="noopener noreferrer">KDIGO</a></em></small></li>
<li><small><em>Peter A Andrews, Lisa Burnapp. British Transplantation Society / Renal Association UK Guidelines for Living Donor Kidney Transplantation 2018: Summary of Updated Guidance. Transplantation. 2018, 102(7), e307. <a href="https://doi.org/10.1097/TP.0000000000002253" target="_blank" rel="noopener noreferrer">DOI 10.1097/TP.0000000000002253</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/29688993/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.lww.com/00007890-201807000-00010" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://bts.org.uk/wp-content/uploads/2018/03/BTS_RA_LDKT_Guidelines_FINAL_12.03.18.pdf" target="_blank" rel="noopener noreferrer">Plné znenie (BTS)</a></em></small></li>
<li><small><em>Mariam Eldaba, Sumaiya Ahmed, Swapnil Hiremath, Risa Shorr, Edward G Clark, Kevin D Burns, Greg Knoll, Ann Bugeja. Cardiovascular and Kidney Outcomes of Living Kidney Donors With Preexisting Hypertension: A Systematic Review and Meta-Analysis. American Journal of Hypertension. 2026, 39(4), 586-594. <a href="https://doi.org/10.1093/ajh/hpaf114" target="_blank" rel="noopener noreferrer">DOI 10.1093/ajh/hpaf114</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40570153/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/ajh/article/39/4/586/8175154" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Amit X Garg, Jennifer B Arnold, Meaghan S Cuerden, Christine Dipchand, Liane S Feldman, John S Gill, Martin Karpinski, Scott Klarenbach, Greg Knoll, Charmaine E Lok, Matthew Miller, Mauricio Monroy-Cuadros, Christopher Nguan, G V Ramesh Prasad, Jessica M Sontrop, Leroy Storsley, Neil Boudville. Hypertension and Kidney Function After Living Kidney Donation. JAMA. 2024, 332(4), 287-299. <a href="https://doi.org/10.1001/jama.2024.8523" target="_blank" rel="noopener noreferrer">DOI 10.1001/jama.2024.8523</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38780499/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://jamanetwork.com/journals/jama/fullarticle/2819311" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Amit X Garg, Jennifer B Arnold, Meaghan Cuerden, Christine Dipchand, Liane S Feldman, John S Gill, Martin Karpinski, Scott Klarenbach, Greg A Knoll, Charmaine Lok, Matthew Miller, Mauricio Monroy-Cuadros, Christopher Nguan, G V Ramesh Prasad, Jessica M Sontrop, Leroy Storsley, Neil Boudville. The Living Kidney Donor Safety Study: Protocol of a Prospective Cohort Study. Canadian Journal of Kidney Health and Disease. 2022, 9, 20543581221129442. <a href="https://doi.org/10.1177/20543581221129442" target="_blank" rel="noopener noreferrer">DOI 10.1177/20543581221129442</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36325263/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.sagepub.com/doi/10.1177/20543581221129442" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Stephen C Textor, Sandra J Taler, Nancy Driscoll, Timothy S Larson, James Gloor, Matthew Griffin, Fernando Cosio, Thomas Schwab, Mikel Prieto, Scott Nyberg, Michael Ishitani, Mark Stegall. Blood pressure and renal function after kidney donation from hypertensive living donors. Transplantation. 2004, 78(2), 276-282. <a href="https://doi.org/10.1097/01.tp.0000128168.97735.b3" target="_blank" rel="noopener noreferrer">DOI 10.1097/01.tp.0000128168.97735.b3</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/15280690/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ovid.com/00007890-200407270-00019" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Colin R Lenihan, Stephan Busque, Geraldine Derby, Kristina Blouch, Bryan D Myers, Jane C Tan. Longitudinal study of living kidney donor glomerular dynamics after nephrectomy. The Journal of Clinical Investigation. 2015, 125(3), 1311-1318. <a href="https://doi.org/10.1172/JCI78885" target="_blank" rel="noopener noreferrer">DOI 10.1172/JCI78885</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/25689253/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.jci.org/articles/view/78885" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Neil Boudville, G V Ramesh Prasad, Greg Knoll, Norman Muirhead, Heather Thiessen-Philbrook, Robert C Yang, M Patricia Rosas-Arellano, Abdulrahman Housawi, Amit X Garg, Donor Nephrectomy Outcomes Research (DONOR) Network. Meta-analysis: risk for hypertension in living kidney donors. Annals of Internal Medicine. 2006, 145(3), 185-196. <a href="https://doi.org/10.7326/0003-4819-145-3-200608010-00006" target="_blank" rel="noopener noreferrer">DOI 10.7326/0003-4819-145-3-200608010-00006</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/16880460/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.acpjournals.org/doi/10.7326/0003-4819-145-3-200608010-00006" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>A X Garg, N Muirhead, G Knoll, R C Yang, G V R Prasad, H Thiessen-Philbrook, M P Rosas-Arellano, A Housawi, N Boudville, Donor Nephrectomy Outcomes Research (DONOR) Network. Proteinuria and reduced kidney function in living kidney donors: A systematic review, meta-analysis, and meta-regression. Kidney International. 2006, 70(10), 1801-1810. <a href="https://doi.org/10.1038/sj.ki.5001819" target="_blank" rel="noopener noreferrer">DOI 10.1038/sj.ki.5001819</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/17003822/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253815517845" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Abimereki D Muzaale, Allan B Massie, Mei-Cheng Wang, Robert A Montgomery, Maureen A McBride, Jennifer L Wainright, Dorry L Segev. Risk of end-stage renal disease following live kidney donation. JAMA. 2014, 311(6), 579-586. <a href="https://doi.org/10.1001/jama.2013.285141" target="_blank" rel="noopener noreferrer">DOI 10.1001/jama.2013.285141</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/24519297/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://jama.jamanetwork.com/article.aspx?doi=10.1001/jama.2013.285141" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Geir Mjøen, Stein Hallan, Anders Hartmann, Aksel Foss, Karsten Midtvedt, Ole Øyen, Anna Reisæter, Per Pfeffer, Trond Jenssen, Torbjørn Leivestad, Pål-Dag Line, Magnus Øvrehus, Dag Olav Dale, Hege Pihlstrøm, Ingar Holme, Friedo W Dekker, Hallvard Holdaas. Long-term risks for kidney donors. Kidney International. 2014, 86(1), 162-167. <a href="https://doi.org/10.1038/ki.2013.460" target="_blank" rel="noopener noreferrer">DOI 10.1038/ki.2013.460</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/24284516/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253815302489" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Morgan E Grams, Yingying Sang, Andrew S Levey, Kunihiro Matsushita, Shoshana Ballew, Alex R Chang, Eric K H Chow, Bertram L Kasiske, Csaba P Kovesdy, Girish N Nadkarni, Varda Shalev, Dorry L Segev, Josef Coresh, Krista L Lentine, Amit X Garg, Chronic Kidney Disease Prognosis Consortium. Kidney-Failure Risk Projection for the Living Kidney-Donor Candidate. The New England Journal of Medicine. 2016, 374(5), 411-421. <a href="https://doi.org/10.1056/NEJMoa1510491" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa1510491</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/26544982/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa1510491" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Linda M O'Keeffe, Anna Ramond, Clare Oliver-Williams, Peter Willeit, Ellie Paige, Patrick Trotter, Jonathan Evans, Jonas Wadström, Michael Nicholson, Dave Collett, Emanuele Di Angelantonio. Mid- and Long-Term Health Risks in Living Kidney Donors: A Systematic Review and Meta-analysis. Annals of Internal Medicine. 2018, 168(4), 276-284. <a href="https://doi.org/10.7326/M17-1235" target="_blank" rel="noopener noreferrer">DOI 10.7326/M17-1235</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/29379948/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.acpjournals.org/doi/10.7326/M17-1235" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Amit X Garg, Immaculate F Nevis, Eric McArthur, Jessica M Sontrop, John J Koval, Ngan N Lam, Ainslie M Hildebrand, Peter P Reese, Leroy Storsley, John S Gill, Dorry L Segev, Steven Habbous, Ann Bugeja, Greg A Knoll, Christine Dipchand, Mauricio Monroy-Cuadros, Krista L Lentine, DONOR Network. Gestational hypertension and preeclampsia in living kidney donors. The New England Journal of Medicine. 2015, 372(2), 124-133. <a href="https://doi.org/10.1056/NEJMoa1408932" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa1408932</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/25397608/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nejm.org/doi/10.1056/NEJMoa1408932" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Amit X Garg, Aizhan Meirambayeva, Anjie Huang, Joseph Kim, G V Ramesh Prasad, Greg Knoll, Neil Boudville, Charmaine Lok, Philip McFarlane, Martin Karpinski, Leroy Storsley, Scott Klarenbach, Ngan Lam, Sonia M Thomas, Christine Dipchand, Peter Reese, Mona Doshi, Eric Gibney, Ken Taub, Ann Young, Donor Nephrectomy Outcomes Research Network. Cardiovascular disease in kidney donors: matched cohort study. BMJ. 2012, 344, e1203. <a href="https://doi.org/10.1136/bmj.e1203" target="_blank" rel="noopener noreferrer">DOI 10.1136/bmj.e1203</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/22381674/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.bmj.com/lookup/doi/10.1136/bmj.e1203" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Yu Ho Lee, Jin Sug Kim, Sang Heon Song, Seung Hwan Song, Ho Sik Shin, Jaeseok Yang, Curie Ahn, Kyung Hwan Jeong, Hyeon Seok Hwang, Kotry Study Group. Impact of donor hypertension on graft survival and function in living and deceased donor kidney transplantation: a nationwide prospective cohort study. Journal of Hypertension. 2022, 40(11), 2200-2209. <a href="https://doi.org/10.1097/HJH.0000000000003246" target="_blank" rel="noopener noreferrer">DOI 10.1097/HJH.0000000000003246</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/36093867/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.lww.com/10.1097/HJH.0000000000003246" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Abdulrahman Altheaby, Sultan Al Dalbhi, Yasser Alghamdi, Turky H Almigbal, Khalid N Alotaibi, Mohammed A Batais, Abdulaziz Alodhayani, Abdullah Alkhushail, Mashhor Alhantoushi, Saad M Alsaad. Effect of donor hypertension on renal transplant recipients' blood pressure, allograft outcomes and survival: a systematic review and meta-analysis. American Journal of Cardiovascular Disease. 2019, 9(4), 49-58. DOI nepridelené · <a href="https://pubmed.ncbi.nlm.nih.gov/31516763/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC6737352/" target="_blank" rel="noopener noreferrer">PubMed Central</a></em></small></li>
<li><small><em>Courtenay M Holscher, Tanveen Ishaque, Christine E Haugen, Kyle R Jackson, Jacqueline M Garonzik Wang, Yifan Yu, Fawaz Al Ammary, Dorry L Segev, Allan B Massie. Association Between Living Kidney Donor Postdonation Hypertension and Recipient Graft Failure. Transplantation. 2020, 104(3), 583-590. <a href="https://doi.org/10.1097/TP.0000000000002832" target="_blank" rel="noopener noreferrer">DOI 10.1097/TP.0000000000002832</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32106202/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.lww.com/10.1097/TP.0000000000002832" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Ngan N Lam, Yasar Caliskan, Syed Ali Husain, Krista L Lentine. Evaluation and Counseling of Living Kidney Donor Candidates. Journal of the American Society of Nephrology. 2026, 37(5), 1069-1077. <a href="https://doi.org/10.1681/ASN.0000001082" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.0000001082</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41805749/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.ovid.com/10.1681/ASN.0000001082" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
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
    'log_prefix' => 'add_zivi-darcovia-oblicky-kontrolovana-hypertenzia-donor_article',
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
