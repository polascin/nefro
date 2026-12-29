<?php

// Odborný článok: hypokaliemia-polyuria-nkcc2-darpp-32-koncentracia-mocu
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
    'title'        => 'Polyúria pri hypokaliémii: nová stopa vedie k fosfatáze v Henleovej slučke',
    'slug'         => 'hypokaliemia-polyuria-nkcc2-darpp-32-koncentracia-mocu',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'U myší s nedostatkom draslíka sa v dreni obličky „vypol“ kotransportér NKCC2 a tubulus prestal odpovedať na vazopresínový signál. Práca dopĺňa známy úbytok akvaporínu 2. Pre klinika zostáva kľúčová substitúcia draslíka.',
    'content'      => <<<'HTML'
<p>Pacient s dlhodobou hypokaliémiou močí veľa, moč je riedky a dezmopresín nepomáha. Tento obraz pozná nefrológia desaťročia. Dlho sa vysvetľoval najmä úbytkom vodného kanála akvaporínu 2 (AQP2) v zbernom kanáliku. Japonskí a americkí autori teraz v časopise <em>JASN</em> ukázali na myšiach ďalší článok reťazca: v hrubom vzostupnom ramene Henleovej slučky získava prevahu enzým proteínfosfatáza 1 (PP1) a deaktivuje transportér, ktorý vytvára osmotický gradient drene [1].</p>
<p>Ide o experimentálnu prácu a k dispozícii sme mali jej abstrakt. Liečbu pacientov nemení. Dobre však vysvetľuje, prečo pri hypokaliémii zlyháva účinok vazopresínu na viacerých miestach naraz.</p>
<figure>
<a href="img/hypokaliemia-polyuria-nkcc2-darpp-32-koncentracia-mocu.webp" rel="noopener noreferrer" target="_blank"><img src="img/hypokaliemia-polyuria-nkcc2-darpp-32-koncentracia-mocu.webp" alt="Rez obličkou so zvýraznenou Henleovou slučkou a zberným kanálikom v dreni, okolo ktorých ubúda svetlo" width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna: pri nedostatku draslíka slabne koncentračná schopnosť drene obličky. Schematické znázornenie, nie mikroskopický nález.</figcaption>
</figure>
<h2>Čo potrebuje oblička na koncentrovanie moču</h2>
<p>Koncentrovaný moč vyžaduje dve veci. Dreň musí byť hyperosmolárna a stena zberného kanálika musí prepustiť vodu. O prvú podmienku sa stará kotransportér sodíka, draslíka a dvoch chloridov (NKCC2) v hrubom vzostupnom ramene Henleovej slučky, ten istý, ktorý blokuje furosemid. O druhú sa stará AQP2.</p>
<p>Vazopresín riadi oboje. Cez receptor V2 zvyšuje tvorbu cyklického adenozínmonofosfátu (cAMP). V zbernom kanáliku tak podporuje presun AQP2 do membrány, v dreňovej časti hrubého ramena fosforyláciu NKCC2. U myší bez adenylylcyklázy 6 táto odpoveď na dezmopresín v dreňovej časti hrubého ramena chýba [2].</p>
<h2>Čo sme vedeli doteraz</h2>
<p>Klasická práca z roku 1996 ukázala, že po 11 dňoch bez draslíka kleslo u potkanov množstvo AQP2 vo vnútornej dreni na 27 % kontrolných hodnôt a denná diuréza stúpla z 11 na 30 ml. Po návrate draslíka do stravy sa oboje upravilo do siedmich dní [3].</p>
<p>Neskoršie experimenty pridali tri dôležité poznatky:</p>
<ul>
<li>Osmolalita moču klesla už po 12 hodinách diéty bez draslíka, teda skôr, ako sa znížila kaliémia [4]. Tubulus reaguje na nedostatok draslíka rýchlejšie ako laboratórny výsledok.</li>
<li>Už po jednom dni sa AQP2 v bunkách zberného kanálika odbúrava autofágiou [5].</li>
<li>Klesá aj prepis génu pre AQP2. Podieľa sa na tom histónová deacetyláza 3 a jej blokáda polyúriu potkanov zmiernila [6].</li>
</ul>
<p>Súhrnná analýza rôznych zvieracích modelov získanej rezistencie na vazopresín potvrdila, že stratu AQP2 majú spoločnú. Prispieva k nej utlmený prepis génu, celkový útlm tvorby bielkovín aj ich zvýšené odbúravanie [7].</p>
<h2>Čo pridáva nová práca</h2>
<p>Harada a spolupracovníci kŕmili myši tri alebo sedem dní kontrolnou stravou, stravou s nízkym alebo s vysokým obsahom draslíka. Nedostatok draslíka znížil fosforyláciu NKCC2 v dreňovej časti hrubého ramena. Súčasne sa zhoršila schopnosť koncentrovať moč a klesla expresia génov, ktoré dreň chránia pred osmotickým stresom [1].</p>
<p>Nasledoval zdanlivý paradox. Kinázy SPAK a OSR1, ktoré NKCC2 aktivujú, boli pri nedostatku draslíka fosforylované viac, nie menej. Ak je transportér napriek tomu menej fosforylovaný, musí prevážiť jeho defosforylácia. Podporila to skúška s kalykulínom A, inhibítorom fosfatáz. Fosforyláciu NKCC2 zvýšil, dezmopresín nie.</p>
<h3>Prepínač DARPP-32</h3>
<p>Sekvenovanie RNA priviedlo autorov k bielkovine DARPP-32. Jej funkcia závisí od toho, na ktorom mieste je fosforylovaná:</p>
<div class="table-responsive" role="region" aria-label="Dva stavy bielkoviny DARPP-32" tabindex="0">
<table>
<thead><tr><th scope="col">Miesto fosforylácie</th><th scope="col">Dôsledok</th><th scope="col">Pri nedostatku draslíka</th></tr></thead>
<tbody>
<tr><th scope="row">treonín 34</th><td>DARPP-32 brzdí PP1, NKCC2 zostáva fosforylovaný</td><td>ustupuje</td></tr>
<tr><th scope="row">treonín 75</th><td>DARPP-32 brzdí proteínkinázu A, signál cAMP slabne</td><td>prevažuje</td></tr>
</tbody>
</table>
</div>
<p>Nedostatok draslíka celkové množstvo DARPP-32 znížil a zvyšok presunul do druhého stavu. Forskolín, ktorý tvorbu cAMP zvyšuje priamo, potom fosforyláciu NKCC2 zvyšoval slabšie. Porucha teda leží aj za receptorom V2, čo zodpovedá tomu, že samotný dezmopresín fosforyláciu neobnovil. Inhibítor cyklín-dependentnej kinázy 5 (CP-681301) prepínač vrátil, fosforyláciu NKCC2 zvýšil a koncentračnú schopnosť zlepšil, polyúriu však upravil iba čiastočne [1].</p>
<p>DARPP-32 v obličke nie je nová bielkovina. V dreňovej časti hrubého ramena sa opísala už začiatkom deväťdesiatych rokov v súvislosti s účinkom dopamínu na sodíkovo-draslíkovú pumpu [8] a vonkajšia dreň má aj veľa PP1 [9]. Nové je spojenie s draslíkom, NKCC2 a polyúriou.</p>
<h2>Zapadá to do širšieho obrazu?</h2>
<p>Áno, no s jedným dôležitým rozdielom. V distálnom stočenom kanáliku pôsobí nedostatok draslíka opačne. Aktivuje dráhu WNK/SPAK a kotransportér sodíka a chloridu, čím zadržiava sodík a zvyšuje krvný tlak. Vysoký príjem draslíka naopak aktivuje formu PP1, ktorá tento kotransportér defosforyluje [10]. Rovnaký signál tak v dvoch susedných úsekoch nefrónu vedie k odlišnému výsledku. Rozhoduje zrejme miestna výbava regulačných bielkovín. Toto porovnanie dvoch prác je naša interpretácia.</p>
<h2>Koľko draslíka musí chýbať</h2>
<p>Zaujímavým zistením starších experimentov je, že porucha koncentrovania moču predchádza poklesu kaliémie. U potkanov klesla osmolalita moču už po 12 hodinách bezdraslíkovej diéty, kým koncentrácia draslíka v sére sa znížila až po troch dňoch [4]. Vysvetľuje to, prečo môže mať pacient s dlhodobo hraničnou kaliémiou polyúriu, ktorá sa zdá neprimeraná laboratórnemu nálezu.</p>
<p>Dôvodom je rozdiel medzi koncentráciou v sére a celkovou zásobou draslíka v organizme. Približne 98 % draslíka je vnútri buniek. Kaliémia je preto neskorým a hrubým ukazovateľom. Pri posudzovaní zásob pomáha vylučovanie draslíka močom: nízke vylučovanie svedčí pre mimoobličkovú stratu alebo nízky príjem, zachované alebo vysoké vylučovanie pri hypokaliémii svedčí pre stratu obličkami.</p>
<h2>Prečo sa drň obličky mení ako celok</h2>
<p>Koncentrovanie moču závisí od protiprúdového systému. Hrubé vzostupné rameno Henleovej slučky čerpá sodík a chlorid do interstícia drene bez toho, aby prepúšťalo vodu. Vzniknutá hyperosmolalita umožňuje, aby voda opúšťala zberný kanálik pod vplyvom vazopresínu. Ak zlyhá ktorýkoľvek článok, koncentračná schopnosť klesá.</p>
<p>Nová práca preto dopĺňa dôležitý detail: pri nedostatku draslíka nejde iba o stratu vodného kanála v zbernom kanáliku, ale aj o oslabenie samotného gradientu. Autori zároveň zistili zníženú expresiu génov, ktoré bunky drene chránia pred osmotickým stresom [1]. Staršie práce opísali v podobnom modeli aj premenu buniek vo vonkajšej dreni [11] a pokles regulačného faktora TonEBP [12]. Dreň teda na nedostatok draslíka reaguje ako celok, nie jedným transportérom.</p>
<h2>Čo z toho vyplýva pre prax</h2>
<p>Zo samotnej myšacej štúdie nevyplýva žiadny nový liečebný postup. Súhrn starších aj nových experimentov však podporuje niekoľko návykov, ktoré majú klinickú logiku:</p>
<ol>
<li><strong>Pri polyúrii vyšetriť draslík a vápnik skôr, ako sa začne koncentračný test.</strong> Hypokaliémia aj hyperkalciémia môžu vyvolať obraz rezistencie na vazopresín. Test vykonaný pred úpravou draslíka môže pacientovi prisúdiť nesprávnu diagnózu.</li>
<li><strong>Nečakať efekt od dezmopresínu, kým draslík chýba.</strong> Pri zachovanom príjme vody pridáva aj riziko hyponatriémie.</li>
<li><strong>Doplniť draslík a hľadať príčinu.</strong> Do úvahy prichádzajú diuretiká, vracanie, hnačka, primárny hyperaldosteronizmus, renálna tubulárna acidóza, Bartterov a Gitelmanov syndróm. Zároveň treba vyšetriť horčík, bez jeho úpravy sa hypokaliémia koriguje ťažko.</li>
<li><strong>Rátať s oneskorením.</strong> U potkanov trvala úprava dni [3]. Kazuistika dospelého s ťažkou hypokaliémiou pri chronickej hnačke z nadmerného pitia sladeného nápoja opisuje úplný ústup nefropatie aj polyúrie po substitúcii a odstránení príčiny [13].</li>
<li><strong>Počas substitúcie sledovať diurézu, natriémiu a kaliémiu.</strong> Pri obmedzenom prístupe k vode hrozí hypernatriémia, pri zníženej funkcii obličiek zasa prestrelenie do hyperkaliémie.</li>
</ol>
<p>Užitočné je aj opačné čítanie. Ak polyúria pretrváva týždne po úprave draslíka, hypokaliémia nemusela byť jej príčinou, ale následkom inej tubulopatie. Vtedy je na mieste ďalšia diagnostika vrátane genetickej.</p>
<h2>Hranice dôkazu</h2>
<ul>
<li>Všetky mechanistické údaje pochádzajú z myší C57BL/6J a z rezov ich obličiek. Potvrdenie na ľudskom tkanive chýba.</li>
<li>Diéta s veľmi nízkym obsahom draslíka trvajúca niekoľko dní nenapodobňuje roky užívania diuretík.</li>
<li>Názov práce hovorí o asociácii. Farmakologický zásah príčinnosť podporuje, inhibítory kináz však pôsobia aj na iné ciele. Presvedčivejší by bol model bez DARPP-32 iba v hrubom vzostupnom ramene.</li>
<li>CP-681301 je výskumná látka. O jej klinickom použití pri polyúrii nemožno na základe tejto štúdie uvažovať.</li>
<li>Z abstraktu nemožno posúdiť veľkosť účinku, počty zvierat ani rozptyl výsledkov.</li>
</ul>
<h2>Záver</h2>
<p>Polyúria pri hypokaliémii má prinajmenšom dve zložky. V zbernom kanáliku ubúda AQP2 a v hrubom vzostupnom ramene podľa novej práce slabne NKCC2 pre prevahu fosfatázy. Oba deje obchádzajú účinok vazopresínu, preto dezmopresín nenahradí to, čo treba urobiť najprv: doplniť draslík, skontrolovať horčík a nájsť príčinu straty.</p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=ai-ekg-monitorovanie-tazkej-hypokaliemie">AI-EKG pri ťažkej hypokaliémii: skorší odhad, nie náhrada laboratória</a></li>
</ul>
<h2>Zdroje</h2>
<ol>
<li><small><em>Wataru Harada, Yujiro Maeoka, Ryo Yakushiji, Hiroaki Ariyoshi, Yuho Adachi, Yosuke Osaki, Naoki Ishiuchi, Kensuke Sasaki, James A McCormick, Takao Masaki. Association of a DARPP-32-PP1 Switch with Hypokalemia-Associated Polyuria. Journal of the American Society of Nephrology. 2026. <a href="https://doi.org/10.1681/ASN.0000001375" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.0000001375</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43237262/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Timo Rieg, Tong Tang, Shinichi Uchida, H Kirk Hammond, Robert A Fenton, Volker Vallon. Adenylyl cyclase 6 enhances NKCC2 expression and mediates vasopressin-induced phosphorylation of NKCC2 and NCC. The American journal of pathology. 2013, 182(1), 96-106. <a href="https://doi.org/10.1016/j.ajpath.2012.09.014" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ajpath.2012.09.014</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/23123217/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC3532715/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>D Marples, J Frøkiaer, J Dørup, M A Knepper, S Nielsen. Hypokalemia-induced downregulation of aquaporin-2 water channel expression in rat kidney medulla and cortex. The Journal of clinical investigation. 1996, 97(8), 1960-8. <a href="https://doi.org/10.1172/JCI118628" target="_blank" rel="noopener noreferrer">DOI 10.1172/JCI118628</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/8621781/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC507266/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>H Amlal, C M Krane, Q Chen, M Soleimani. Early polyuria and urinary concentrating defect in potassium deprivation. American journal of physiology. Renal physiology. 2000, 279(4), F655-63. <a href="https://doi.org/10.1152/ajprenal.2000.279.4.F655" target="_blank" rel="noopener noreferrer">DOI 10.1152/ajprenal.2000.279.4.F655</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/10997915/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Sookkasem Khositseth, Panapat Uawithya, Poorichaya Somparn, Komgrid Charngkaew, Nattakan Thippamom, Jason D Hoffert, Fahad Saeed, D Michael Payne, Shu-Hui Chen, Robert A Fenton, Trairak Pisitkun. Autophagic degradation of aquaporin-2 is an early event in hypokalemia-induced nephrogenic diabetes insipidus. Scientific reports. 2015, 5, 18311. <a href="https://doi.org/10.1038/srep18311" target="_blank" rel="noopener noreferrer">DOI 10.1038/srep18311</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/26674602/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC4682130/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Long Xu, Haixia Xie, Shan Hu, Xiaoduo Zhao, Mengke Han, Qiaojuan Liu, Pinning Feng, Weidong Wang, Chunling Li. HDAC3 inhibition improves urinary-concentrating defect in hypokalaemia by promoting AQP2 transcription. Acta physiologica. 2022, 234(4), e13802. <a href="https://doi.org/10.1111/apha.13802" target="_blank" rel="noopener noreferrer">DOI 10.1111/apha.13802</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35178888/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>Angela Mak, Chih-Chien Sung, Trairak Pisitkun, Sookkasem Khositseth, Mark A Knepper. 'Aquaporin-omics': mechanisms of aquaporin-2 loss in polyuric disorders. The Journal of physiology. 2024, 602(13), 3191-3206. <a href="https://doi.org/10.1113/JP284634" target="_blank" rel="noopener noreferrer">DOI 10.1113/JP284634</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37114282/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10603215/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>J Fryckstedt, B Meister, A Aperia. Control of electrolyte transport in the kidney through a dopamine- and cAMP-regulated phosphoprotein, DARPP-32. Journal of autonomic pharmacology. 1992, 12(3), 183-9. <a href="https://doi.org/10.1111/j.1474-8673.1992.tb00376.x" target="_blank" rel="noopener noreferrer">DOI 10.1111/j.1474-8673.1992.tb00376.x</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/1321155/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>D Li, A Aperia, G Celsi, E F da Cruz e Silva, P Greengard, B Meister. Protein phosphatase-1 in the kidney: evidence for a role in the regulation of medullary Na(+)-K(+)-ATPase. The American journal of physiology. 1995, 269(5 Pt 2), F673-80. <a href="https://doi.org/10.1152/ajprenal.1995.269.5.F673" target="_blank" rel="noopener noreferrer">DOI 10.1152/ajprenal.1995.269.5.F673</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/7503233/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>P Richard Grimm, Anamaria Tatomir, Lena L Rosenbaek, Bo Young Kim, Dimin Li, Eric J Delpire, Robert A Fenton, Paul A Welling. Dietary potassium stimulates Ppp1Ca-Ppp1r1a dephosphorylation of kidney NaCl cotransporter and reduces blood pressure. The Journal of clinical investigation. 2023, 133(21), e158498. <a href="https://doi.org/10.1172/JCI158498" target="_blank" rel="noopener noreferrer">DOI 10.1172/JCI158498</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/37676724/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10617769/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Anna Iervolino, Federica Prosperi, Luigi R De La Motte, Federica Petrillo, Manuela Spagnuolo, Mariavittoria D'Acierno, Sabrina Siccardi, Alessandra F Perna, Birgitte M Christensen, Sebastian Frische, Giovambattista Capasso, Francesco Trepiccione. Potassium depletion induces cellular conversion in the outer medullary collecting duct altering Notch signaling pathway. Scientific reports. 2020, 10(1), 5708. <a href="https://doi.org/10.1038/s41598-020-61882-7" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41598-020-61882-7</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/32235870/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC7109050/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a></em></small></li>
<li><small><em>Un Sil Jeon, Ki-Hwan Han, Soo-Hyun Park, Sang Do Lee, Mee Rie Sheen, Ju-Young Jung, Wan Young Kim, Jeff M Sands, Jin Kim, H Moo Kwon. Downregulation of renal TonEBP in hypokalemic rats. American journal of physiology. Renal physiology. 2007, 293(1), F408-15. <a href="https://doi.org/10.1152/ajprenal.00502.2006" target="_blank" rel="noopener noreferrer">DOI 10.1152/ajprenal.00502.2006</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/17409277/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
<li><small><em>A Buridi, L Corman, R Redinger. Hypokalemic nephropathy and nephrogenic diabetes insipidus due to excessive consumption of a soft drink. Southern medical journal. 1998, 91(11), 1079-82. <a href="https://doi.org/10.1097/00007611-199811000-00021" target="_blank" rel="noopener noreferrer">DOI 10.1097/00007611-199811000-00021</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/9824198/" target="_blank" rel="noopener noreferrer">PubMed</a></em></small></li>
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
    'log_prefix' => 'add_hypokaliemia-polyuria-nkcc2-darpp-32-koncentracia-mocu_article',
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
