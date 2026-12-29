<?php

// Odborný článok: adpkd-traviace-tazkosti-uzkost-objem-obliciek-pecene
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
    'title'        => 'Tráviace ťažkosti pri ADPKD: veľkosť obličiek ich nemusí vysvetliť',
    'slug'         => 'adpkd-traviace-tazkosti-uzkost-objem-obliciek-pecene',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'V tureckej štúdii 48 pacientov s ADPKD tráviace príznaky nesúviseli s objemom obličiek ani pečene, ale s úzkosťou. Malý súbor s miernym postihnutím nevylučuje útlak orgánmi. Mení však otázky, ktoré sa oplatí položiť.',
    'content'      => <<<'HTML'
<p>Plnosť po jedle, nafukovanie, reflux alebo zápcha sa pri autozómovo dominantnej polycystickej chorobe obličiek (ADPKD) zvyčajne pripíšu zväčšeným orgánom. Vysvetlenie je logické a niekedy správne. Skupina z Istanbulu ho teraz overila meraním: u 48 pacientov porovnala závažnosť tráviacich ťažkostí s objemom obličiek a pečene na magnetickej rezonancii, s úzkosťou, depresiou a stravou. S objemom orgánov ťažkosti nesúviseli. V konečnom modeli zostala jediným nezávislým činiteľom úzkosť [1].</p>
<p>Výsledok je užitočný, no ľahko sa dá prečítať nesprávne. Neznamená, že cysty nikdy neutláčajú črevo, ani že sú ťažkosti „psychické“. Štúdiu sme hodnotili podľa abstraktu, plný text je za platobnou bránou.</p>
<figure>
<a href="img/adpkd-traviace-tazkosti-uzkost-objem-obliciek-pecene.webp" rel="noopener noreferrer" target="_blank"><img src="img/adpkd-traviace-tazkosti-uzkost-objem-obliciek-pecene.webp" alt="Priehľadná silueta brucha s polycystickými obličkami a črevom, od ktorého vedú svetelné nervové dráhy k mozgu" width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna: tráviace ťažkosti pri polycystickej chorobe obličiek môžu súvisieť s cystami aj s osou medzi črevom a mozgom.</figcaption>
</figure>
<h2>Koho štúdia zahŕňala</h2>
<p>Išlo o prierezovú štúdiu. Priemerný vek bol 44 rokov, 60,4 % tvorili muži a priemerná odhadovaná glomerulová filtrácia (eGFR) bola 75 ml/min/1,73 m². Väčšina pacientov teda mala zachovanú alebo mierne zníženú funkciu obličiek. Tráviace ťažkosti merala škála <em>Gastrointestinal Symptom Rating Scale</em> (GSRS), úzkosť a depresiu nemocničná škála HADS a stravu dotazník stredomorského stravovania MEDAS. Objemy orgánov sa prepočítali na výšku [1].</p>
<p>Klinicky významnú úzkosť malo 39,6 % a depresiu 41,7 % pacientov. Ide o výsledok skríningového dotazníka, nie o psychiatrickú diagnózu.</p>
<h2>Čo sa zistilo</h2>
<ul>
<li>Celkové skóre GSRS nesúviselo s výškovo upraveným objemom obličiek, pečene ani ich súčtom.</li>
<li>Nesúviselo ani s mierou dodržiavania stredomorskej stravy.</li>
<li>Súviselo s úzkosťou aj depresiou, v modeli s viacerými premennými však iba s úzkosťou (β = 0,025; p &lt; 0,001).</li>
<li>Pacienti užívajúci tolvaptán mali väčšie obličky, skóre tráviacich ťažkostí však podobné ako ostatní.</li>
</ul>
<p>Koeficient β sám osebe nehovorí, či je vplyv úzkosti klinicky veľký. Na to by bolo treba poznať spôsob výpočtu skóre a najmenšiu zmenu, ktorú pacient vníma. Abstrakt tieto údaje neuvádza. Porovnanie podľa tolvaptánu nie je randomizované. Nedá sa z neho odvodiť, že liek tráviace ťažkosti nespôsobuje ani že im bráni.</p>
<h2>Prečo iné práce objem pečene obviňujú</h2>
<p>Na prvý pohľad sú staršie výsledky v rozpore. Pri polycystickej chorobe pečene súvisel väčší objem pečene s výraznejšími príznakmi (r = 0,516) a s horšou fyzickou zložkou kvality života. Súbor 82 pacientov však zahŕňal 33 osôb so stredne ťažkým a 23 s ťažkým postihnutím, teda s objemom pečene nad 1 600 a nad 3 200 ml po korekcii na výšku [2].</p>
<p>Iná práca toho istého holandského pracoviska, ktorá overovala dotazník PLD-Q, vzťah medzi celkovým skóre a objemom pečene nepotvrdila (r = 0,138 v holandskej a 0,254 v americkej skupine). Zároveň však pacienti s polycystickou pečeňou mali vyššie skóre ako pacienti s polycystickými obličkami bez postihnutia pečene [3].</p>
<p>Najpravdepodobnejšie vysvetlenie spočíva v rozsahu postihnutia. Kým sú orgány zväčšené mierne, rozdiely v objeme príznaky nevysvetľujú. Pri masívnej hepatomegálii už mechanický útlak význam má. Ide o našu interpretáciu, ktorú by musela overiť štúdia s celým spektrom objemov. Pri 48 pacientoch navyše mohla slabšia súvislosť jednoducho uniknúť. Neprítomnosť štatistickej významnosti nie je dôkazom, že vzťah neexistuje.</p>
<div class="table-responsive" role="region" aria-label="Porovnanie štúdií o objeme orgánov a príznakoch" tabindex="0">
<table>
<thead><tr><th scope="col">Štúdia</th><th scope="col">Pacienti</th><th scope="col">Vzťah objemu a príznakov</th></tr></thead>
<tbody>
<tr><th scope="row">Istanbul 2026 [1]</th><td>48 s ADPKD, eGFR v priemere 75 ml/min/1,73 m²</td><td>nezistený</td></tr>
<tr><th scope="row">Neijenhuis 2018 [2]</th><td>82 s polycystickou pečeňou, často ťažkou</td><td>r = 0,516</td></tr>
<tr><th scope="row">Neijenhuis 2016 [3]</th><td>overenie dotazníka v Holandsku a USA</td><td>nepreukázaný</td></tr>
</tbody>
</table>
</div>
<h2>Úzkosť: príčina, následok alebo spoločný menovateľ</h2>
<p>Prierezová štúdia nevie určiť smer. Úzkosť môže zosilniť vnímanie črevných podnetov a meniť motilitu. Chronické ťažkosti a obava z ich príčiny môžu úzkosť vyvolať. A obe môžu mať spoločný pôvod v bolesti, nespavosti alebo v samotnej skúsenosti s dedičnou chorobou. Do dotazníka úzkosti sa navyše môžu premietnuť aj telesné pocity, hoci HADS sa ich snaží obmedziť.</p>
<p>Psychická záťaž pri ADPKD je dobre opísaná. Prehľad z roku 2024 vymenúva bolesť, narušenie bežného života, depresiu, úzkosť a pocit viny z prenosu choroby na deti [4]. Tráviace a psychické príznaky sa pri chronickej chorobe obličiek často vyskytujú v zhlukoch, v ktorých jeden príznak ťahá ostatné [5]. Zistenie z Istanbulu do tohto obrazu zapadá, nie je preň však jedinečné.</p>
<h2>Prečo sa pri ADPKD ťažkosti hromadia</h2>
<p>ADPKD nie je ochorenie jedného orgánu. Okrem obličiek a pečene postihuje pankreas, srdcové chlopne a cievy a prejavuje sa bolesťou, hypertenziou a obmedzením bežného života [6]. Pacient tak žije s viacerými zdrojmi ťažkostí naraz a nie všetky má zmysel vysvetľovať jedným mechanizmom.</p>
<p>Pri tráviacich ťažkostiach prichádzajú do úvahy aspoň štyri cesty. Mechanický útlak žalúdka a čriev zväčšenými orgánmi vyvoláva rýchlu sýtosť a plnosť. Zmenená motilita môže súvisieť s tlakom aj s vegetatívnou reguláciou. Lieky, najmä viazače fosfátu, prípravky železa a pri pokročilej chorobe aj uremická gastropatia, pridávajú vlastný podiel. A napokon os medzi črevom a mozgom mení prah vnímania bežných črevných podnetov.</p>
<p>Prierezová štúdia dokáže zachytiť len to, čo merala. Objem orgánov a dotazník úzkosti sú dve z týchto ciest; motilitu, lieky ani vnímanie bolesti autori nemerali. Výsledok preto neznamená, že ostatné cesty nepôsobia.</p>
<h2>Čo urobiť v ambulancii</h2>
<p>Prvým krokom nie je dotazník úzkosti, ale vylúčenie príčin, ktoré nesmú uniknúť. Pri ADPKD medzi ne patria:</p>
<ul>
<li>infekcia alebo krvácanie do cysty, najmä pri horúčke a novej lokalizovanej bolesti,</li>
<li>nefrolitiáza a prietrž brušnej steny,</li>
<li>divertikulitída, najmä u pacientov so zlyhaním obličiek,</li>
<li>výrazná polycystická pečeň s útlakom žalúdka, rýchlou sýtosťou, chudnutím alebo ascitom,</li>
<li>nežiaduce účinky liekov: viazačov fosfátu, železa, metformínu, agonistov receptora GLP-1, imunosupresív,</li>
<li>varovné príznaky bez ohľadu na ADPKD: krvácanie, anémia, chudnutie, dysfágia a nový začiatok ťažkostí vo vyššom veku.</li>
</ul>
<p>Pri známej polycystickej pečeni pomôže špecifický dotazník PLD-Q. Hranica 32 bodov rozlíšila v štúdii 198 pacientov liečených od neliečených so senzitivitou 85,0 % a špecificitou 71,4 % [7]. Takto možno vybrať pacienta na podrobnejšie vyšetrenie a prípadnú konzultáciu na pracovisku, ktoré sa polycystickej pečeni venuje. Postupu pri postihnutí pečene sa venujú aj prvé odporúčania KDIGO pre ADPKD z roku 2025 [8] a komentár pracovnej skupiny ERA [9].</p>
<p>Ak je útlak nepravdepodobný a varovné príznaky chýbajú, dáva zmysel spýtať sa na úzkosť, spánok, bolesť a obavy z choroby. Vhodná môže byť otázka: „Čoho sa pri tých ťažkostiach najviac obávate?“ Pacient sa dozvie, že jeho príznaky berieme vážne, a my zistíme, či čaká na transplantáciu, bojí sa o deti alebo má v rodine prasknutú aneuryzmu.</p>
<p>Formulácia rozhoduje. Veta „nesúvisí to s obličkami, je to z nervov“ poškodí dôveru a štúdia ju nepodporuje. Vhodnejšie je povedať, že veľkosť cýst príznaky v tomto prípade zrejme nevysvetľuje a že trávenie a stres sa navzájom ovplyvňujú, preto sa budeme venovať obom.</p>
<h2>Tolvaptán a tráviace ťažkosti</h2>
<p>Pacienti liečení tolvaptánom mali v štúdii väčšie obličky, no podobné skóre tráviacich ťažkostí ako ostatní [1]. Z toho nemožno vyvodiť, že liek tráviace ťažkosti nespôsobuje. Skupiny neboli randomizované a liečbu dostávajú pacienti s rýchlejšou progresiou, teda iná populácia.</p>
<p>Hlavným prejavom liečby tolvaptánom je aquaretický účinok: polyúria, smäd a nočné močenie. Práve pre ne časť pacientov liečbu prerušuje. Pri rozhovore o ťažkostiach má preto zmysel oddeliť ťažkosti z aquarézy od tráviacich a osobitne sledovať pečeňové testy podľa súhrnu charakteristických vlastností lieku. Odporúčania KDIGO 2025 venujú liečbe aj sledovaniu samostatnú časť [8].</p>
<h2>Čo štúdia neoveruje</h2>
<p>Psychologickú ani farmakologickú liečbu nikto v tejto práci neskúšal. Predpoklad, že liečba úzkosti zmierni tráviace ťažkosti pri ADPKD, zostáva hypotézou. Aj zásah zameraný na brušnú stenu mal obmedzený výsledok. V malom kórejskom skúšaní s 23 pacientmi s ADPKD a výraznou polycystickou pečeňou sa cvičenie spevňujúce brušnú stenu spájalo so zmiernením bolesti, tráviace príznaky sa však nezlepšili [10].</p>
<h2>Obmedzenia</h2>
<p>Súbor je malý a pochádza zrejme z jedného regiónu, eGFR bola u väčšiny zachovaná a chýba kontrolná skupina bez ADPKD. Bez nej nevieme, či je vzťah úzkosti a tráviacich ťažkostí pri ADPKD silnejší ako v bežnej populácii. V abstrakte chýbajú údaje o rozdelení objemov, o užívaných liekoch a o tom, či sa sledovali jednotlivé skupiny príznakov, napríklad reflux oddelene od zápchy.</p>
<h2>Záver</h2>
<p>Pri miernom až stredne veľkom zväčšení orgánov nemožno tráviace ťažkosti pacienta s ADPKD automaticky pripísať cystám. Úzkosť je častá, dá sa zistiť krátkym dotazníkom a zaslúži si pozornosť aj sama osebe. Pri masívnej polycystickej pečeni, varovných príznakoch alebo horúčke však hľadanie telesnej príčiny zostáva na prvom mieste.</p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=polycysticke-oblicky-objem-sonografia-ct">Polycystické obličky: objem podľa sonografie a CT</a></li>
<li><a href="article.php?slug=adpkd-kreatinin-cystatin-c-pokles-filtracie">Kreatinín a cystatín C pri hodnotení poklesu filtrácie v ADPKD</a></li>
</ul>
<h2>Zdroje</h2>
<ol>
<li><small><em>Seyda Gul Ozcan, Yagmur Ersoy, Nermin Cansu Tekgol, Sabri Sirolu, Zeynep Atli, Ahmet Murt, Mevlut Tamer Dincer, Sinan Trabulus, Nurhan Seyahi. Gastrointestinal Symptoms in ADPKD: Associations with Kidney-Liver Volume, Psychosocial Factors, and Dietary Patterns[1]. Journal of nephrology. 2026, aajag320. <a href="https://doi.org/10.1093/joneph/aajag320" target="_blank" rel="noopener noreferrer">DOI 10.1093/joneph/aajag320</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43242305/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Myrte K Neijenhuis, Wietske Kievit, Stef Mh Verheesen, Hedwig M D'Agnolo, Tom Jg Gevers, Joost Ph Drenth. Impact of liver volume on polycystic liver disease-related symptoms and quality of life. United European gastroenterology journal. 2018, 6(1), 81-88. <a href="https://doi.org/10.1177/2050640617705577" target="_blank" rel="noopener noreferrer">DOI 10.1177/2050640617705577</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/29435317/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC5802666/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Myrte K Neijenhuis, Tom J G Gevers, Marie C Hogan, Patrick S Kamath, Titus F M Wijnands, Ralf C P M van den Ouweland, Marie E Edwards, Jeff A Sloan, Wietske Kievit, Joost P H Drenth. Development and Validation of a Disease-Specific Questionnaire to Assess Patient-Reported Symptoms in Polycystic Liver Disease. Hepatology. 2016, 64(1), 151-60. <a href="https://doi.org/10.1002/hep.28545" target="_blank" rel="noopener noreferrer">DOI 10.1002/hep.28545</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/26970415/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC4917464/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Niloufar Ebrahimi, Pranav S Garimella, Fouad T Chebib, Matthew A Sparks, Edgar V Lerma, Mohadese Golsorkhi, Zohreh Gholizadeh Ghozloujeh, Amir Abdipour, Sayna Norouzi. Mental Health and Autosomal Dominant Polycystic Kidney Disease: A Narrative Review. Kidney360. 2024, 5(8), 1200-1206. <a href="https://doi.org/10.34067/KID.0000000000000504" target="_blank" rel="noopener noreferrer">DOI 10.34067/KID.0000000000000504</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38976329/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11371356/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Kamyar Kalantar-Zadeh, Mark B Lockwood, Connie M Rhee, Ekamol Tantisattamo, Sharon Andreoli, Alessandro Balducci, Paul Laffin, Tess Harris, Richard Knight, Latha Kumaraswami, Vassilios Liakopoulos, Siu-Fai Lui, Sajay Kumar, Maggie Ng, Gamal Saadi, Ifeoma Ulasi, Allison Tong, Philip Kam-Tao Li. Patient-centred approaches for the management of unpleasant symptoms in kidney disease. Nature reviews. Nephrology. 2022, 18(3), 185-198. <a href="https://doi.org/10.1038/s41581-021-00518-z" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41581-021-00518-z</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34980890/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Matteo Righini, Raul Mancini, Marco Busutti, Andrea Buscaroli. Autosomal Dominant Polycystic Kidney Disease: Extrarenal Involvement. International journal of molecular sciences. 2024, 25(5), 2554. <a href="https://doi.org/10.3390/ijms25052554" target="_blank" rel="noopener noreferrer">DOI 10.3390/ijms25052554</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38473800/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10932244/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Thijs R M Barten, Christian B Staring, Marie C Hogan, Tom J G Gevers, Joost P H Drenth, DIPAK consortium. Expanding the clinical application of the polycystic liver disease questionnaire: determination of a clinical threshold to select patients for therapy. HPB. 2023, 25(8), 890-897. <a href="https://doi.org/10.1016/j.hpb.2023.04.004" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.hpb.2023.04.004</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37095030/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) ADPKD Work Group. KDIGO 2025 Clinical Practice Guideline for the Evaluation, Management, and Treatment of Autosomal Dominant Polycystic Kidney Disease (ADPKD). Kidney international. 2025, 107(2S), S1-S239. <a href="https://doi.org/10.1016/j.kint.2024.07.009" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2024.07.009</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39848759/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Roman-Ulrich Müller, Emilie Cornec-Le Gall, Jan Degenhardt, Ron Gansevoort, Jan Halbritter, Richard Taubert, Joost P H Drenth. KDIGO 2025 ADPKD guideline: a commentary on diagnosis and management of hepatopancreatic manifestations by the ERA Working Group Genes &amp; Kidney. Nephrology, dialysis, transplantation. 2025, 41(1), 171-179. <a href="https://doi.org/10.1093/ndt/gfaf159" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfaf159</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40810467/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12836103/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Jaeyeong Yoo, Jin Eop Kim, Jisu Kim, Sohyun Jeon, Young-Jin Song, Kwang-Ho Choi, Gwangeon Sim, Myunkyu Cho, Jong-Woo Yoon, Hyunsuk Kim. Effectiveness of abdominal bracing core exercises as rehabilitation therapy for reducing abdominal symptoms in patients with autosomal dominant polycystic kidney disease and significant polycystic liver disease. Renal failure. 2025, 47(1), 2457519. <a href="https://doi.org/10.1080/0886022X.2025.2457519" target="_blank" rel="noopener noreferrer">DOI 10.1080/0886022X.2025.2457519</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40069175/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11905316/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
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
    'log_prefix' => 'add_adpkd-traviace-tazkosti-uzkost-objem-obliciek-pecene_article',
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
