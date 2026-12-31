<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
require_once __DIR__ . '/article_publisher.php';

/** @var PDO $pdo */
$articles = [[
    'title' => 'Čo zostane zo sebestačnosti po začatí dialýzy v starobe?',
    'slug' => 'krehkost-sebestacnost-dialyza-v-starobe',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'U staršieho človeka so zlyhávaním obličiek sa oplatí ešte pred rozhodnutím o dialýze zaznamenať, čo zvládne sám. Ak sa po hospitalizácii nevráti k pôvodnej sebestačnosti, bez tejto informácie sa ťažko hodnotí, čo sa vlastne zmenilo.',
    'content' => <<<'HTML'
<p><strong>U staršieho človeka so zlyhávaním obličiek sa oplatí ešte pred rozhodnutím o dialýze zaznamenať, čo zvládne sám. Ak sa po hospitalizácii nevráti k pôvodnej sebestačnosti, bez tejto informácie sa ťažko hodnotí, čo sa vlastne zmenilo.</strong></p>
<figure><img src="img/krehkost-sebestacnost-dialyza-v-starobe.webp" alt="Ruka staršieho človeka pri vstávaní zo stoličky s opierkami" loading="lazy"></figure>
<p>Odhadovaná glomerulová filtrácia (eGFR) pomáha posúdiť, ako ďaleko pokročila chronická choroba obličiek. O tom, či sa pacient po návrate z dialýzy dokáže sám postaviť, prejsť na toaletu a pripraviť si jedlo, vypovedá málo. Práve tieto činnosti môžu rozhodovať o tom, či bude môcť naďalej bývať doma. Božena Jurašková v geriatrickom pohľade na prognózu ochorenia obličiek obracia pozornosť na funkčnú rezervu pacienta a podmienky, v ktorých žije. [1]</p>
<h2>Ktorý stav považujeme za východiskový</h2>
<p>Pri akútnom prijatí opisujeme stav, v akom pacienta vidíme. Na posúdenie prognózy potrebujeme vedieť aj to, ako fungoval pred ochorením, ktoré viedlo k hospitalizácii. Ak potreboval pomoc už pri obliekaní, má odkázanosť na pomoc pri prepustení iný význam ako u človeka, ktorý ešte donedávna nakupoval aj pre chorú manželku. Rozdiel sa stratí, ak sa v dokumentácii pri oboch objaví iba údaj o obmedzenej mobilite.</p>
<p>Užitočné je oddeliť základné denné činnosti od zložitejších úkonov. Pacient sa môže samostatne najesť aj obliecť, no prípravu liekov, dopravu a vybavovanie termínov už prevzala rodina. Pri plánovaní liečby sa preto pýtame, kto čo robí, odkedy a prečo. Inú výpovednú hodnotu má pomoc zvyčajná v domácnosti a inú prevzatie úlohy, ktorú pacient prestal zvládať. Takto možno v ambulancii konkretizovať funkčné a sociálne hodnotenie, ktoré opisuje autorka. [1]</p>
<h2>Čo ukázalo sledovanie po začatí dialýzy</h2>
<p>Kurella Tamura a spolupracovníci prepojili americký register dialyzovaných pacientov s opakovanými hodnoteniami obyvateľov zariadení dlhodobej ošetrovateľskej starostlivosti. Sledovali 3 702 ľudí, ktorí začali dialyzačnú liečbu. Mali teda k dispozícii aj údaje o vývoji sebestačnosti pred jej začatím. Po troch mesiacoch si pôvodnú funkčnú úroveň zachovalo 39 % sledovaných. Po roku 58 % pôvodného súboru zomrelo a pôvodnú funkčnú úroveň si zachovalo 13 % celého súboru. [2]</p>
<p>Pri rozhovore s rodinou záleží na menovateli. Údaj 13 % zahŕňa podmienku, že pacient žil a súčasne si zachoval sebestačnosť v rozsahu spred dialýzy. Ak by sme hodnotili len ľudí, ktorí sa dožili ročnej kontroly, odpovedali by sme na inú otázku.</p>
<p>Pokles funkčnej zdatnosti bol badateľný aj po zohľadnení jej predchádzajúceho vývoja. Z časovej súvislosti však nemožno určiť, aký podiel pripadal na ochorenie, pre ktoré bolo treba začať dialýzu, na hospitalizáciu či na záťaž samotnou liečbou. V štúdii chýbala porovnateľná skupina liečená konzervatívne. Navyše išlo o obyvateľov zariadení ošetrovateľskej starostlivosti z konca minulého storočia. Na samostatne žijúceho človeka odoslaného do predialyzačnej ambulancie sa tieto percentá nedajú preniesť. [2]</p>
<h2>Prežívanie a sebestačnosť sa môžu vyvíjať rozdielne</h2>
<p>Voorendová a spolupracovníci v systematickom prehľade porovnali kohorty pacientov, ktorí sa rozhodli pre dialýzu alebo pre konzervatívnu starostlivosť. Pri voľbe dialýzy zistili nižšiu úmrtnosť. Títo pacienti však bývali mladší, menej krehkí, mali menej pridružených ochorení aj funkčných obmedzení. Vlastnosti, ktoré ovplyvnili výber liečby, ovplyvňovali aj šancu dožiť sa ďalšej kontroly. Štatistická úprava takéto rozdiely odstráni len do tej miery, do akej ich autori jednotlivých štúdií zachytili. [3]</p>
<p>Nižšia úmrtnosť v jednej analýze a strata sebestačnosti v druhej si teda neprotirečia. Z oboch spolu sa nedá vypočítať, koľko času doma získa konkrétny pacient začatím dialýzy. Práve na to sa pritom môže pýtať, keď chce vedieť, čo mu dialýza prinesie.</p>
<h2>Čo možno zmeniť ešte pred rozhodnutím</h2>
<p>Pri úbytku svalovej hmoty môže kreatinínový odhad nadhodnotiť glomerulovú filtráciu. Slabosť, spomalená chôdza a chudnutie zároveň vyžadujú posúdenie výživy a svalovej funkcie. Samotné spresnenie filtrácie nevysvetlí, prečo pacient prestal chodiť von. Treba odlíšiť dýchavicu pri prevodnení, ortostatické ťažkosti pri liečbe hypertenzie, obavy z ďalšieho pádu aj chýbajúci sprievod. Každá z týchto okolností mení ďalší postup. [1, 4]</p>
<p>Odporúčania iniciatívy Kidney Disease: Improving Global Outcomes (KDIGO) z roku 2024 spájajú rozhodnutie o začatí dialýzy s príznakmi, klinickým nálezom, kvalitou života, preferenciami pacienta, filtráciou a laboratórnymi odchýlkami. Pri hodnotení krehkosti má zmysel zaznamenať aj to, čo je ešte ovplyvniteľné. Ak pacienta pri chôdzi obmedzuje najmä dýchavica, po zvládnutí prevodnenia sa k chôdzi vrátime a znovu ju posúdime. [1, 4]</p>
<p>Do záveru vyšetrenia patrí aj cieľ, podľa ktorého budeme spolu s pacientom hodnotiť priebeh liečby. Pre niekoho je ním schopnosť presunúť sa bez cudzej pomoci z postele do kresla. Pri ďalšej kontrole sa dá celkom presne zistiť, či sa to podarilo, akú pomoc ešte potrebuje a či ju má doma kto poskytnúť.</p>
<h2>Literatúra</h2>
<ol>
<li><small><em>Božena Jurašková. Prognóza chronického onemocnění ledvin ve stáří z geriatrické perspektivy. Postgraduální nefrologie. 2026;24(4):17-20. <a href="https://www.postgradualninefrologie.cz/cislo-xxiv-4/prognoza-chronickeho-onemocneni-ledvin-ve-stari-z-geriatricke-perspektivy/" target="_blank" rel="noopener noreferrer">Plný text u vydavateľa</a></em></small></li>
<li><small><em>Manjula Kurella Tamura, Kenneth E Covinsky, Glenn M Chertow, Kristine Yaffe, C Seth Landefeld, Charles E McCulloch. Functional status of elderly adults before and after initiation of dialysis. N Engl J Med. 2009;361(16):1539-1547. <a href="https://doi.org/10.1056/NEJMoa0904655" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa0904655</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/19828531/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.nejm.org/doi/abs/10.1056/NEJMoa0904655" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://europepmc.org/article/MED/19828531" target="_blank" rel="noopener noreferrer">Europe PMC</a></em></small></li>
<li><small><em>Carlijn G N Voorend, Mathijs van Oevelen, Wouter R Verberne, Iris D van den Wittenboer, Olaf M Dekkers, Friedo Dekker, Alferso C Abrahams, Marjolijn van Buren, Simon P Mooijaart, Willem Jan W Bos. Survival of patients who opt for dialysis versus conservative care: a systematic review and meta-analysis. Nephrol Dial Transplant. 2022;37(8):1529-1544. <a href="https://doi.org/10.1093/ndt/gfac010" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfac010</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35195249/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://academic.oup.com/ndt/article/37/8/1529/6534933" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://europepmc.org/article/MED/35195249" target="_blank" rel="noopener noreferrer">Europe PMC</a></em></small></li>
<li><small><em>Adeera Levin, Sofia B Ahmed, Juan Jesus Carrero, Bethany Foster, Anna Francis, Rasheeda K Hall, Will G Herrington, Guy Hill, Lesley A Inker, Rümeyza Kazancıoğlu, Edmund Lamb, Peter Lin, Magdalena Madero, Natasha McIntyre, Kelly Morrow, Glenda Roberts, Dharshana Sabanayagam, Elke Schaeffner, Michael Shlipak, Rukshana Shroff, Navdeep Tangri, Teerawat Thanachayanont, Ifeoma Ulasi, Germaine Wong, Chih-Wei Yang, Luxia Zhang, Karen A Robinson, Lisa Wilson, Renee F Wilson, Bertram L Kasiske, Michael Cheung, Amy Earley, Paul E Stevens. Executive summary of the KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease: known knowns and known unknowns. Kidney Int. 2024;105(4):684-701. <a href="https://doi.org/10.1016/j.kint.2023.10.016" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.016</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38519239/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253823007640" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://europepmc.org/article/MED/38519239" target="_blank" rel="noopener noreferrer">Europe PMC</a> · <a href="https://kdigo.org/wp-content/uploads/2024/03/KDIGO-2024-CKD-Guideline.pdf" target="_blank" rel="noopener noreferrer">Úplné odporúčania KDIGO</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_krehkost-sebestacnost-dialyza-v-starobe_article',
]);
echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) . PHP_EOL;
exit(empty($result['errors']) && $result['queued'] === 0 ? 0 : 1);
