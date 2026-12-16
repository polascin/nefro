<?php

// Ochrana prístupu
if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

$articles = [[
    'title' => 'Obinutuzumab pri primárnej membranóznej nefropatii. Stanovisko CHMP a výsledky štúdie MAJESTY',
    'slug' => 'obinutuzumab-primarna-membranozna-nefropatia-chmp-majesty',
    'author' => 'MUDr. Ľubomír Polaščín',
    'excerpt' => 'Pri obinutuzumabe dosiahlo úplnú remisiu v 104. týždni viac pacientov ako pri takrolime. Čo vieme o zachovaní funkcie obličiek a koho sa týka návrh na rozšírenie registrácie v Európskej únii?',
    'content' => <<<'HTML'
<p>Predstavme si pacienta, ktorému pri primárnej membranóznej nefropatii po liečbe výrazne klesla proteinúria. Keď sa ho na kontrole pýtame na opuchy, povie, že už dávno ustúpili. Jeho však zaujíma, či sa o niekoľko rokov vyhne dialýze. V štúdii MAJESTY dosiahli pacienti liečení obinutuzumabom úplnú remisiu častejšie ako pacienti liečení takrolimom. Na otázku o budúcej potrebe dialýzy nám výsledok štúdie zatiaľ nedáva odpoveď. [1]</p>
<h2>Koho sa týka stanovisko európskeho výboru</h2>
<p>Výbor pre lieky na humánne použitie (CHMP) Európskej agentúry pre lieky prijal 10. decembra 2026 kladné stanovisko k rozšíreniu registrácie lieku Gazyvaro. Navrhovaná indikácia sa týka dospelých s primárnou membranóznou nefropatiou so stredným až vysokým rizikom progresívnej straty funkcie obličiek. Práve druhá časť vety rozhoduje o tom, ktorých pacientov sa odporúčanie týka. Samotná diagnóza na zaradenie do tejto skupiny nestačí. [2, 3]</p>
<p>O zmene registrácie rozhoduje Európska komisia. Kladné stanovisko výboru tento krok nenahrádza a nehovorí ani o úhrade liečby na Slovensku. V súhrne stanoviska nenájdeme výsledky jednotlivých skúšaní ani poradie, v akom má nefrológ voliť imunosupresíva. Pri hodnotení účinnosti preto vychádzam z publikácie Fernanda Fervenzu a spolupracovníkov, z registra skúšaní a z podrobného opisu štúdie v americkej dokumentácii lieku. [1, 2, 4, 5]</p>
<figure><img src="img/obinutuzumab-primarna-membranozna-nefropatia-chmp-majesty.webp" alt="Schematické znázornenie väzby monoklonovej protilátky na antigén CD20 na povrchu B-lymfocytu." width="1600" height="1000" loading="lazy"></figure>
<h2>Riziko sa mení aj počas sledovania</h2>
<p>O závažnosti nálezu pri prvej návšteve nás môže presvedčiť už rozsah opuchov a nízka koncentrácia albumínu v sére. Pri rozhodovaní o imunosupresii potrebujeme vedieť aj to, čo predchádzalo dnešnému vyšetreniu. Ako sa menila proteinúria po úprave podpornej liečby? Klesá glomerulová filtrácia? Prekonal pacient tromboembolickú príhodu alebo závažnú infekciu v súvislosti s nefrotickým syndrómom? Každá z týchto okolností môže zmeniť rozhodnutie, ako dlho ešte možno vyčkávať na spontánnu remisiu. [6]</p>
<p>U pacienta s preukázanými protilátkami proti receptoru fosfolipázy A2 typu M (anti-PLA2R) máme k dispozícii ďalší údaj o aktivite ochorenia. Pokles titra až vymiznutie protilátok môže predchádzať ústupu proteinúrie. Ak sa riadime výlučne množstvom bielkovín v moči, môžeme v tomto období pokladať liečbu za neúčinnú priskoro. U pacienta, ktorý mal negatívny nález anti-PLA2R už pri stanovení diagnózy, takúto možnosť sledovať odpoveď nemáme. [6]</p>
<p>Obinutuzumab je humanizovaná monoklonová protilátka typu II proti povrchovému antigénu CD20. Po väzbe naň dochádza k úbytku B-lymfocytov. Počet B-lymfocytov v periférnej krvi, titer cirkulujúcich autoprotilátok a množstvo bielkovín v moči pritom vypovedajú o rôznych dejoch. Z úbytku B-lymfocytov ešte nevieme určiť, kedy sa u konkrétneho pacienta upraví priepustnosť glomerulovej filtračnej bariéry. [1, 5, 6]</p>
<h2>Koho zaradili do štúdie MAJESTY</h2>
<p>Do otvoreného multicentrického skúšania tretej fázy zaradili 142 dospelých s biopticky potvrdenou primárnou membranóznou nefropatiou. Pred randomizáciou už dostávali inhibítor renínovo-angiotenzínového systému v maximálnej tolerovanej dávke. Vstupná hranica proteinúrie závisela od dĺžky tejto liečby. Pomer bielkovín ku kreatinínu v moči z 24-hodinového zberu musel dosahovať aspoň 5 g/g po najmenej troch mesiacoch alebo aspoň 4 g/g po najmenej šiestich mesiacoch. Ide o pomer k množstvu vylúčeného kreatinínu. Jednotku g/g nemožno pri opise vstupných kritérií svojvoľne zameniť za gramy za deň. [4, 5]</p>
<p>Odhadovaná glomerulová filtrácia (eGFR) musela dosahovať aspoň 40 ml/min/1,73 m². Protokol umožňoval splniť funkčné kritérium aj na základe klírensu kreatinínu z celodenného zberu moču. Priemerná vstupná eGFR dosahovala 84 ml/min/1,73 m². Pri extrapolácii výsledkov na pacienta s pokročilou chronickou chorobou obličiek treba mať na pamäti aj tento priemer. [4, 5]</p>
<p>Zo skúšania vylúčili pacientov so sekundárnou membranóznou nefropatiou aj pacientov s diabetom 1. alebo 2. typu. V ambulancii sa pritom stretávame aj s diabetikom, u ktorého biopsia potvrdí primárnu membranóznu nefropatiu. Histologický nález môže zodpovedať nálezu u účastníkov štúdie, ale o pomere prínosu a rizika liečby pri súčasnom diabete máme z tohto skúšania menej informácií. [4, 5]</p>
<h2>V ktorom okamihu porovnávame obe liečby</h2>
<p>Pacienti v prvej skupine dostali po 1 000 mg obinutuzumabu intravenózne na začiatku liečby a v 2., 24. a 26. týždni. V druhej skupine užívali takrolimus perorálne. Dávku lekári upravovali podľa koncentrácie liečiva v krvi pred podaním ďalšej dávky. Do 52. týždňa bola cieľová koncentrácia 5 až 7 ng/ml. Počas nasledujúcich ôsmich týždňov dávku postupne znižovali až do vysadenia. [5]</p>
<p>V čase hodnotenia primárneho ukazovateľa v 104. týždni teda už dávno uplynul termín plánovaného vysadenia takrolimu. To je podstatné pre klinickú interpretáciu. Pacient, ktorému pri užívaní takrolimu ustúpila proteinúria a po vysadení sa vrátila, sa na konci sledovania mohol ocitnúť v rovnakej skupine ako pacient, u ktorého proteinúria vôbec neklesla. Pri rozhovore o ďalšej liečbe by nás, prirodzene, zaujímalo, ktorý z týchto priebehov mal náš pacient. [5, 6]</p>
<p>Protokol vopred určoval aj podmienky prechodu na záchrannú liečbu. Patrili k nim nedostatočný pokles proteinúrie pri priebežných kontrolách a relaps po dosiahnutí remisie. Obinutuzumab mohol v tejto fáze dostať aj pacient pôvodne pridelený na liečbu takrolimom. Ak po zmene liečby dosiahol remisiu, preňho to bol priaznivý výsledok. Pri posudzovaní účinnosti pôvodne pridelenej liečby sa však už medzi úspešne liečených nezapočítal. [5]</p>
<h2>Prečo samotný pokles proteinúrie nestačil</h2>
<p>Úplná remisia vyžadovala pomer bielkovín ku kreatinínu v moči najviac 0,3 g/g a zachovanie eGFR aspoň na úrovni 85 % východiskovej hodnoty. Do hodnoteného týždňa pacient nesmel prejsť na záchrannú liečbu, splniť kritériá zlyhania liečby ani predčasne ukončiť účasť v skúšaní. Normalizácia sérovej koncentrácie albumínu medzi podmienkami nebola. [1, 5]</p>
<p>Rozdiel medzi laboratórnym nálezom a výsledkom celej liečby dobre ilustruje tabuľka 26 v americkej dokumentácii. Hranicu proteinúrie splnilo 39 pacientov v skupine s obinutuzumabom a 13 v skupine s takrolimom. Všetky podmienky úplnej remisie súčasne splnilo 26 a 4 pacienti. Z týchto súhrnných údajov nemožno zistiť, u koľkých pacientov s nízkou proteinúriou bola jedinou prekážkou znížená filtrácia. Dôvody sa mohli prekrývať. [5]</p>
<p>Na liečbu obinutuzumabom randomizovali 72 pacientov. U jedného chýbal v 104. týždni údaj potrebný na posúdenie remisie. Preto autori uvádzajú 26 remisií zo 71 hodnotiteľných prípadov. Pri takrolime zaznamenali 4 remisie zo 70. V americkej tabuľke počítali podiel zo všetkých pacientov pridelených na príslušnú liečbu, teda 26 zo 72 (36,1 %) a 4 zo 70 (5,7 %). [1, 5, 7]</p>
<p>V publikovanej analýze autori chýbajúci údaj zohľadnili metódou viacnásobnej imputácie. <strong>Úplnú remisiu v 104. týždni dosiahlo podľa tohto odhadu 37 % pacientov pri obinutuzumabe a 6 % pri takrolime.</strong> Upravený rozdiel bol 31 percentuálnych bodov (95 % interval spoľahlivosti 18 až 44 percentuálnych bodov, p &lt; 0,001). Pri úprave sa zohľadnil región a východisková koncentrácia anti-PLA2R. [1, 5]</p>
<h2>Medze záveru o ochrane funkcie obličiek</h2>
<p>Výsledok bol v prospech obinutuzumabu aj pri spoločnom hodnotení úplnej a čiastočnej remisie v 104. týždni a pri hodnotení úplnej remisie v 76. týždni. Pri ďalšom ukazovateli, pretrvávajúcom poklese eGFR aspoň o 30 %, už rozdiel nedosiahol štatistickú významnosť. Vopred určené poradie testovania malo praktický dôsledok. Pri trvaní úplnej remisie a zmene skóre únavy už autori formálne netestovali štatistickú významnosť rozdielov. [1]</p>
<p>Ako je možné, že pri definícii remisie sa zohľadnila aj funkcia obličiek a o jej ochrane stále nevieme dosť? Pri prvej analýze stačilo, aby pacient mal v určenom čase priveľkú proteinúriu, a kritériá remisie nesplnil, hoci sa mu filtrácia vôbec nezmenila. Druhá analýza sleduje, či filtrácia významne a trvalo klesla. Aj pri veľkom rozdiele v počte remisií preto môže zostať rozdiel vo výskyte pretrvávajúceho poklesu filtrácie neistý. Rovnako by bolo chybou vyhlásiť na základe tohto výsledku obe liečby za rovnocenné z hľadiska dlhodobej prognózy. [1, 5]</p>
<h2>Čo vieme o porovnaní s rituximabom a cyklofosfamidom</h2>
<p>Odporúčania iniciatívy Kidney Disease: Improving Global Outcomes (KDIGO) z roku 2021 uvádzajú podľa rizika progresie rituximab, cyklofosfamid v kombinácii s glukokortikoidmi alebo liečbu inhibítorom kalcineurínu. Vznikli pred zverejnením výsledkov MAJESTY. Otázku, či dať u konkrétneho pacienta prednosť obinutuzumabu pred rituximabom, priamo neriešia. [6]</p>
<p>Už v štúdii MENTOR sa ukázalo, ako veľmi záleží na čase hodnotenia. Po 12 mesiacoch dosiahlo úplnú alebo čiastočnú remisiu 60 % pacientov pri rituximabe a 52 % pri cyklosporíne. Po 24 mesiacoch boli príslušné podiely 60 % a 20 %. Na prvý pohľad by sa mohlo zdať, že stačí postaviť vedľa seba percentá z oboch skúšaní. V MENTOR však do primárneho výsledku zarátali aj čiastočné remisie a porovnávacím liekom bol cyklosporín. Navyše pacientov nikto náhodne nerozdelil medzi rituximab a obinutuzumab. [1, 8]</p>
<p>Pilotná štúdia RI-CYCLO porovnávala rituximab s cyklickým režimom glukokortikoidov a cyklofosfamidu. Autori nezistili presvedčivú výhodu rituximabu z hľadiska účinnosti ani bezpečnosti. V systematickom prehľade Cochrane poukázali autori na dlhodobý prínos kombinácie alkylačnej látky s kortikosteroidmi aj na častejšie nežiaduce udalosti. Pri úvahách o náhrade tejto liečby u pacienta s rýchlo klesajúcou filtráciou nám stále chýba priame porovnanie s obinutuzumabom v štúdii MAJESTY. [9, 10]</p>
<h2>Bezpečnosť pri rozhodovaní o liečbe</h2>
<p>Nežiaduce udalosti tretieho alebo vyššieho stupňa zaznamenali u 16 pacientov pri obinutuzumabe a u 13 pri takrolime. Závažné nežiaduce udalosti hlásili u 12 a 10 pacientov. Ide o dve odlišné klasifikácie, preto počty nesčítavame. Výskyt závažných infekcií bol 3 pri obinutuzumabe a 4 pri takrolime na 100 pacientorokov. Počas záchrannej liečby zomrel v každej skupine jeden pacient. Z týchto malých počtov nemožno spoľahlivo vyvodiť, že niektorý režim je bezpečnejší. [1]</p>
<p>Pri obinutuzumabe autori uvádzajú reakcie súvisiace s infúziou, infekcie dýchacích ciest a neutropéniu. Pred začatím liečby treba myslieť aj na možnú reaktiváciu vírusu hepatitídy B. V liekovej dokumentácii sa uvádza vyšetrenie povrchového antigénu vírusu hepatitídy B a protilátok proti jeho jadrovému antigénu. Samotný negatívny výsledok vyšetrenia povrchového antigénu by prekonanú infekciu nezachytil. [1, 5]</p>
<p>Pri hodnotení MAJESTY treba zohľadniť otvorené usporiadanie skúšania a financovanie spoločnosťou F. Hoffmann-La Roche. Laboratórne kritériá a vopred určené pravidlá pre záchrannú liečbu obmedzovali priestor na subjektívne hodnotenie. Lekár aj pacient však vedeli, ktorú liečbu dostáva, a na výsledku sa podieľalo aj predčasné ukončenie účasti. [1, 4, 5]</p>
<p>Pacientovi z úvodu možno povedať, že pri liečbe obinutuzumabom bola po dvoch rokoch väčšia pravdepodobnosť úplnej remisie ako po skúšanom režime s takrolimom. Či sa tento rozdiel po rokoch prejaví aj menšou potrebou dialýzy alebo transplantácie obličky, zostáva otvorené. Pri ďalšej kontrole preto bude popri proteinúrii stále dôležitý priebeh glomerulovej filtrácie. [1]</p>
<h2>Zdroje</h2>
<p><small><em>1. Fernando C Fervenza, Fan Fan Hou, Chuan-Ming Hao, Gianna M Kirsztajn, Loreto Gesualdo, Tomasz Hryszko, Antonio Pisani, Dario Roccatello, Andrew S Bomback, Julie Rae, Farima Barmaki, Eriola Berisha, Thomas Schindler, Theodore A Omachi, Jay P Garg, Ana Malvar, MAJESTY Trial Investigators. Obinutuzumab or Tacrolimus in Primary Membranous Nephropathy. New England Journal of Medicine. 2026;395(10):959-971. <a href="https://doi.org/10.1056/NEJMoa2602678" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2602678</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42246654/" target="_blank" rel="noopener noreferrer">PubMed 42246654</a> · <a href="https://www.nejm.org/doi/full/10.1056/NEJMoa2602678" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>2. European Medicines Agency, Committee for Medicinal Products for Human Use. Gazyvaro, obinutuzumab. Summary of opinion (post authorisation). 10. 12. 2026. <a href="https://www.ema.europa.eu/en/medicines/human/variation/gazyvaro-1" target="_blank" rel="noopener noreferrer">EMA</a> · <a href="https://www.ema.europa.eu/en/documents/smop/chmp-post-authorisation-summary-positive-opinion-gazyvaro-vr-0000350995_en.pdf" target="_blank" rel="noopener noreferrer">Stanovisko výboru</a></em></small></p>
<p><small><em>3. Joyani Das (red.). CHMP Recommends Antibody Therapy for Membranous Nephropathy. Medscape News Europe. 14. 12. 2026. <a href="https://www.medscape.com/viewarticle/chmp-recommends-antibody-therapy-membranous-nephropathy-2026a1001cfe" target="_blank" rel="noopener noreferrer">Medscape</a></em></small></p>
<p><small><em>4. Hoffmann-La Roche. MAJESTY. <a href="https://clinicaltrials.gov/study/NCT04629248" target="_blank" rel="noopener noreferrer">ClinicalTrials.gov, NCT04629248</a></em></small></p>
<p><small><em>5. Genentech. Gazyva (obinutuzumab). U.S. Prescribing Information. 2026. <a href="https://www.accessdata.fda.gov/drugsatfda_docs/label/2026/125486s044lbl.pdf" target="_blank" rel="noopener noreferrer">Americká dokumentácia lieku, tabuľka 26</a></em></small></p>
<p><small><em>6. Kidney Disease: Improving Global Outcomes (KDIGO) Glomerular Diseases Work Group. KDIGO 2021 Clinical Practice Guideline for the Management of Glomerular Diseases. Kidney International. 2021;100(4S):S1-S276. <a href="https://doi.org/10.1016/j.kint.2021.05.021" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2021.05.021</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34556256/" target="_blank" rel="noopener noreferrer">PubMed 34556256</a> · <a href="https://www.kidney-international.org/article/S0085-2538(21)00562-7/fulltext" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://kdigo.org/wp-content/uploads/2024/05/KDIGO-2021-Glomerular-Diseases-Guideline_English_2024-Chapter-Updates.pdf" target="_blank" rel="noopener noreferrer">Odporúčania, kapitola 3</a></em></small></p>
<p><small><em>7. Roche. Half-Year Results 2026. MAJESTY. Prezentácia zadávateľa štúdie, 23. 7. 2026. <a href="https://docs.publicnow.com/viewDoc?filename=29336%5CEXT%5C3357E00AC1B2284736262009D8FE8E9FABD4EDD1_3E41868E88F01F55612148344F9D6A121D0FCCBE.PDF#page=45" target="_blank" rel="noopener noreferrer">Údaj o chýbajúcom meraní</a></em></small></p>
<p><small><em>8. Fernando C Fervenza, Gerald B Appel, Sean J Barbour, Brad H Rovin, Richard A Lafayette, Nabeel Aslam, Jonathan A Jefferson, Patrick E Gipson, Dana V Rizk, John R Sedor, James F Simon, Ellen T McCarthy, Paul Brenchley, Sanjeev Sethi, Carmen Avila-Casado, Heather Beanlands, John C Lieske, David Philibert, Tingting Li, Lesley F Thomas, Dolly F Green, Luis A Juncos, Lada Beara-Lasic, Samuel S Blumenthal, Amy N Sussman, Stephen B Erickson, Michelle Hladunewich, Pietro A Canetta, Lee A Hebert, Nelson Leung, Jay Radhakrishnan, Heather N Reich, Samir V Parikh, Debbie S Gipson, Dominic K Lee, Bruno R da Costa, Peter Jüni, Daniel C Cattran, MENTOR Investigators. Rituximab or Cyclosporine in the Treatment of Membranous Nephropathy. New England Journal of Medicine. 2019;381(1):36-46. <a href="https://doi.org/10.1056/NEJMoa1814427" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa1814427</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/31269364/" target="_blank" rel="noopener noreferrer">PubMed 31269364</a> · <a href="https://www.nejm.org/doi/full/10.1056/NEJMoa1814427" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>9. Francesco Scolari, Elisa Delbarba, Domenico Santoro, Loreto Gesualdo, Antonello Pani, Nadia Dallera, Laila-Yasmin Mani, Marisa Santostefano, Sandro Feriozzi, Marco Quaglia, Giuliano Boscutti, Angelo Ferrantelli, Carmelita Marcantoni, Patrizia Passerini, Riccardo Magistroni, Federico Alberici, Gian Marco Ghiggeri, Claudio Ponticelli, Pietro Ravani, RI-CYCLO Investigators. Rituximab or Cyclophosphamide in the Treatment of Membranous Nephropathy: The RI-CYCLO Randomized Trial. Journal of the American Society of Nephrology. 2021;32(4):972-982. <a href="https://doi.org/10.1681/ASN.2020071091" target="_blank" rel="noopener noreferrer">DOI 10.1681/ASN.2020071091</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/33649098/" target="_blank" rel="noopener noreferrer">PubMed 33649098</a> · <a href="https://www.ovid.com/jnls/jasn/abstract/10.1681/asn.2020071091~rituximab-or-cyclophosphamide-in-the-treatment-of-membranous?redirectionsource=fulltextview" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
<p><small><em>10. Thilo C von Groote, Gabrielle Williams, Eric H Au, Yizhi Chen, Anna T Mathew, Elisabeth M Hodson, David J Tunnicliffe. Immunosuppressive treatment for primary membranous nephropathy in adults with nephrotic syndrome. Cochrane Database of Systematic Reviews. 2021;11(11):CD004293. <a href="https://doi.org/10.1002/14651858.CD004293.pub4" target="_blank" rel="noopener noreferrer">DOI 10.1002/14651858.CD004293.pub4</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/34778952/" target="_blank" rel="noopener noreferrer">PubMed 34778952</a> · <a href="https://www.cochranelibrary.com/cdsr/doi/10.1002/14651858.CD004293.pub4/full" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></p>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'obinutuzumab-primarna-membranozna-nefropatia-chmp-majesty',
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
