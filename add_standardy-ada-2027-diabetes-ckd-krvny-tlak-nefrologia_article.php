<?php
/**
 * add_standardy-ada-2027-diabetes-ckd-krvny-tlak-nefrologia_article.php
 * Odborný článok, idempotentný UPSERT. Individuálne avíza sa neposielajú.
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
    'title'        => 'Štandardy ADA 2027 očami nefrológa: SGLT2 v prevencii, nižší krvný tlak a dialýza',
    'slug'         => 'standardy-ada-2027-diabetes-ckd-krvny-tlak-nefrologia',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Nové štandardy ADA rozširujú použitie inhibítorov SGLT2, podporujú systolický tlak pod 120 mm Hg a výslovne zahŕňajú aj pacientov liečených dialýzou. Sila dôkazov sa však medzi odporúčaniami výrazne líši.',
    'content'      => <<<'HTML'
<p>Americká diabetologická asociácia (ADA) vydala 14. decembra 2026 Štandardy starostlivosti o diabetes na rok 2027. Komentár Anne L. Peters pre Medscape sa sústredil na kapitoly o liečbe glykémie a kardiovaskulárnom riziku a zmeny v ostatných častiach označil za prevažne postupné [1]. Z pohľadu nefrológa je obraz iný: nové odporúčania pribudli aj priamo v kapitole o chronickej chorobe obličiek (CKD) [2, 3].</p>
<p>Štyri zmeny stoja za pozornosť. Inhibítor SGLT2 možno zvážiť už v primárnej prevencii CKD. Pri CKD sa odporúča tlak pod 130/80&nbsp;mm Hg a podporuje systolický cieľ pod 120&nbsp;mm Hg, ak ho možno bezpečne dosiahnuť. Kontinuálne monitorovanie glukózy sa výslovne týka aj pacientov liečených dialýzou. Blokáda systému renín-angiotenzín sa nemá prerušovať pre pokles odhadovanej glomerulovej filtrácie (eGFR) do 30&nbsp;%, ak pacient nie je hypovolemický [2]. Sila dôkazov za jednotlivými bodmi sa však výrazne líši.</p>
<figure>
<a href="img/standardy-ada-2027-diabetes-ckd-krvny-tlak-nefrologia.webp" rel="noopener noreferrer" target="_blank"><img src="img/standardy-ada-2027-diabetes-ckd-krvny-tlak-nefrologia.webp" alt="Sklený model srdca a dvoch obličiek spojených aortou a obličkovými tepnami, v krvnom prúde drobné kryštály pripomínajúce glukózu." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna k spoločnému riziku pre srdce a obličky pri diabete. Nejde o snímku pacienta.</figcaption>
</figure>
<h2>Ako štandardy čítať</h2>
<p>ADA aktualizuje dokument každý rok. Odporúčania označuje písmenami: A znamená najsilnejšiu oporu v kvalitných randomizovaných štúdiách alebo metaanalýzach, B v dobre vedených kohortových štúdiách, C v slabších alebo nekontrolovaných údajoch a E názor odborníkov. Písmeno opisuje kvalitu dôkazu, nie veľkosť prínosu. Kapitolu o CKD druhý rok po sebe podporila americká National Kidney Foundation [2].</p>
<p>Ide o americký dokument. Dostupnosť liekov, indikačné obmedzenia a úhrada na Slovensku sa môžu líšiť a pri každom lieku rozhoduje platný súhrn charakteristických vlastností. Pre nefrológiu zostáva základným rámcom odporúčanie KDIGO z roku 2024 [4].</p>
<div class="table-responsive" role="region" aria-label="Zmeny a kľúčové body štandardov ADA 2027 dôležité pre nefrológa" tabindex="0"><table>
<caption>Zmeny a kľúčové body štandardov ADA 2027 dôležité pre nefrológa</caption>
<thead><tr><th scope="col">Oblasť</th><th scope="col">Čo ADA 2027 uvádza</th><th scope="col">Úroveň dôkazu</th><th scope="col">Čo si všimnúť</th></tr></thead>
<tbody>
<tr><th scope="row">Primárna prevencia CKD</th><td>Zvážiť inhibítor SGLT2 pri diabete 2. typu s aterosklerotickým kardiovaskulárnym ochorením alebo jeho rizikom (11.5, nové)</td><td>A</td><td>Slovo „zvážiť“ a chýbajúci absolútny prínos</td></tr>
<tr><th scope="row">Krvný tlak pri CKD</th><td>Menej ako 130/80&nbsp;mm Hg, podporovať systolický tlak pod 120&nbsp;mm Hg, ak je to bezpečné (11.9, upravené)</td><td>A</td><td>Dôkazy pri eGFR pod 30&nbsp;ml/min/1,73 m² sú obmedzené</td></tr>
<tr><th scope="row">Blokáda RAS</th><td>Pokračovať pri poklese eGFR do 30&nbsp;% bez hypovolémie (11.10c, upravené)</td><td>A</td><td>Najprv posúdiť objemový stav a draslík</td></tr>
<tr><th scope="row">Monitorovanie glukózy</th><td>Pri CKD a dialýze môže byť prínosné kontinuálne monitorovanie alebo automatizované podávanie inzulínu (11.8, nové)</td><td>C u dospelých, E u detí</td><td>Glykovaný hemoglobín býva pri dialýze zavádzajúci</td></tr>
<tr><th scope="row">Finerenón s inhibítorom SGLT2</th><td>Možno zvážiť súčasné začatie pri UACR aspoň 100&nbsp;mg/g a eGFR 30 až 90&nbsp;ml/min/1,73 m² (11.14)</td><td>B</td><td>Dokázaný je pokles albuminúrie, nie menej zlyhaní obličiek</td></tr>
<tr><th scope="row">Agonisty GLP-1 pri dialýze</th><td>Možno bezpečne začať alebo pokračovať, ak liek nezávisí od vylučovania obličkami (11.17 a 9.11)</td><td>C</td><td>Opora je najmä v observačných údajoch</td></tr>
<tr><th scope="row">Diabetes po transplantácii</th><td>Dlhodobo možno zvážiť lieky založené na GLP-1 a inhibítory SGLT2 (9.38b, upravené)</td><td>C</td><td>Malé a prevažne retrospektívne súbory</td></tr>
</tbody></table></div>
<p>UACR je pomer albumínu ku kreatinínu v moči, RAS systém renín-angiotenzín. Zostavené podľa kapitol 9 a 11 a súhrnu zmien [2, 3, 5].</p>
<h2>Kapitola 9: orgány pred glykovaným hemoglobínom</h2>
<p>Najviditeľnejšou zmenou je prepracovaný obrázok 9.4. Ľavá strana sa venuje glykémii a hmotnosti, pravá prevencii komplikácií vrátane CKD, srdcového zlyhávania a steatotickej choroby pečene [5]. Komentár na Medscape upozorňuje, že oddelené stĺpce môžu mýliť, lebo kontrola hmotnosti a glykémie spolu súvisia [1].</p>
<p>Obsahovo dôležitejšie je odporúčanie 9.6. Skoré použitie inhibítora SGLT2, liečby založenej na agonistoch receptora GLP-1 alebo ich kombinácie sa má uplatniť už pri dosahovaní glykemických a hmotnostných cieľov. Metformín zostáva v ponuke, nie je však povinným prvým krokom [5].</p>
<p>Pri CKD, teda pri eGFR 20 až 60&nbsp;ml/min/1,73 m² alebo albuminúrii, sa má použiť inhibítor SGLT2 alebo agonista GLP-1 s doloženým prínosom bez ohľadu na glykovaný hemoglobín. Pri eGFR pod 30&nbsp;ml/min/1,73 m² sa na kontrolu glykémie uprednostňuje agonista GLP-1 pre nižšie riziko hypoglykémie [5].</p>
<h3>Drobné rozdiely medzi kapitolami</h3>
<p>Kapitola 9 používa pri CKD spojku „alebo“, kapitola 10 odporúča inhibítor SGLT2 „a/alebo“ liečbu založenú na GLP-1 a kapitola 11 uvádza obe skupiny v samostatných odporúčaniach úrovne A [3, 5, 6]. Nejde o vecný spor. Lekár, ktorý si prečíta iba kapitolu 9, však môže nadobudnúť dojem, že stačí jedna z nich.</p>
<p>Poradie zavádzania zostáva na individuálnom posúdení. Podľa poznámky k obrázku 9.4 dôkazy súčasné začatie oboch skupín nepodporujú, prínos každej z nich pre klinické výsledky však doložený je [5].</p>
<h3>Inzulín pri začatí agonistu GLP-1</h3>
<p>Praktickou novinkou je tabuľka s návrhom zníženia inzulínu. Pri glykovanom hemoglobíne pod 7&nbsp;% navrhuje znížiť bazálnu dávku o 20&nbsp;% a prandiálnu o 50&nbsp;%, pri 7,1 až 8,0&nbsp;% bazálnu o 10 až 20&nbsp;% a prandiálnu o 25&nbsp;%. ADA ju označuje za východisko, nie za jednotný postup [5].</p>
<p>Pri pokročilej CKD treba tieto čísla chápať opatrne. Klírens inzulínu klesá, glykovaný hemoglobín môže byť falošne nízky a pacient s hodnotou 7,5&nbsp;% môže mať v skutočnosti výrazne vyššiu aj kolísavú glykémiu. Rozhodovať má profil glukózy, nie jediná hodnota. Toto je klinická interpretácia, tabuľka osobitné pásma pre CKD neobsahuje.</p>
<h2>Primárna prevencia CKD inhibítorom SGLT2</h2>
<p>Nové odporúčanie 11.5 sa opiera najmä o metaanalýzu individuálnych údajov. Medzi 21 537 účastníkmi s diabetom 2. typu bez CKD znížili inhibítory SGLT2 riziko progresie o polovicu (pomer hazardov [HR] 0,50; 95&nbsp;% interval spoľahlivosti [IS] 0,35 až 0,72) a spomalili chronický pokles eGFR o 0,96&nbsp;ml/min/1,73 m² ročne [3].</p>
<p>Relatívne číslo pôsobí presvedčivo. ADA však v texte neuvádza absolútny počet príhod, ktorý je u ľudí bez CKD prirodzene nízky. Práve preto je formulácia „zvážiť“ primeraná. Zároveň sa odporúčanie netýka všetkých ľudí s diabetom 2. typu, iba tých s aterosklerotickým kardiovaskulárnym ochorením alebo jeho rizikom.</p>
<p>Pri už prítomnej CKD sú dôkazy pevnejšie a širšie. Metaanalýza konzorcia SMART-C s 70 361 účastníkmi zistila pokles rizika progresie CKD z 40,3 na 25,4 príhody na 1 000 pacientorokov (HR 0,62; 95&nbsp;% IS 0,57 až 0,68). Účinok pretrval aj pri eGFR pod 30&nbsp;ml/min/1,73 m² (HR 0,71; 95&nbsp;% IS 0,60 až 0,83) a pri albuminúrii do 30&nbsp;mg/g (HR 0,58; 95&nbsp;% IS 0,44 až 0,76) [7].</p>
<p>Liečba sa podľa ADA aj KDIGO začína pri eGFR aspoň 20&nbsp;ml/min/1,73 m². Ak filtrácia neskôr klesne nižšie, v tolerovanej liečbe sa pokračuje do začatia dialýzy alebo do transplantácie [3, 4]. Pokles pod túto hranicu teda nie je dôvodom na vysadenie.</p>
<h2>Krvný tlak: 130/80, alebo 120?</h2>
<p>Odporúčanie 11.9 má dve vrstvy. Základným cieľom je tlak pod 130/80&nbsp;mm Hg. Systolický cieľ pod 120&nbsp;mm Hg treba podporovať, ak sa dá dosiahnuť bezpečne [3]. V kapitole 10 sa rovnaká formulácia vzťahuje na ľudí s vysokým kardiovaskulárnym alebo obličkovým rizikom [6].</p>
<p>Hlavnou oporou je čínska štúdia BPROAD s 12 821 pacientmi s diabetom 2. typu a zvýšeným kardiovaskulárnym rizikom. Pri cieli pod 120&nbsp;mm Hg vzniklo 1,65 hlavnej príhody na 100 osoborokov, pri cieli pod 140&nbsp;mm Hg 2,09 (HR 0,79; 95&nbsp;% IS 0,69 až 0,90) [8]. Rozdiel zodpovedá približne štyrom až piatim príhodám na 1 000 osoborokov (náš výpočet z publikovaných incidencií).</p>
<p>Pre obličky vyznieva štúdia striedmejšie. Nová albuminúria bola pri intenzívnej liečbe menej častá (HR 0,87; 95&nbsp;% IS 0,77 až 0,97), progresia ani vznik CKD sa však medzi skupinami podstatne nelíšili [3]. Symptomatická hypotenzia a hyperkaliémia boli pri nižšom cieli častejšie [8]. Kritérium zvýšeného rizika na podklade CKD zahŕňalo eGFR od 30 do menej ako 60&nbsp;ml/min/1,73 m² [6], takže prenos na CKD G4 a G5 je neistý.</p>
<p>KDIGO navrhuje pri CKD systolický tlak pod 120&nbsp;mm Hg, no iba slabým odporúčaním (2B), pri dobrej znášanlivosti a pri štandardizovanom meraní v ambulancii. Pri krehkosti, vysokom riziku pádov, veľmi obmedzenej očakávanej dĺžke života alebo symptomatickej posturálnej hypotenzii odporúča zvážiť miernejšiu liečbu [4]. Štandardizované meranie nie je formalita. Hodnota nameraná narýchlo po príchode z chodby býva vyššia a úprava liečby podľa nej môže skončiť hypotenziou.</p>
<p>Dve antihypertenzíva naraz, najlepšie v jednej tablete, sa majú podľa novej verzie začať už pri potvrdenom tlaku aspoň 140/90&nbsp;mm Hg. Predtým bola hranica 150/90&nbsp;mm Hg [2, 6].</p>
<h2>Pokles eGFR do 30&nbsp;% nie je akútne poškodenie obličiek</h2>
<p>Po nasadení inhibítora enzýmu konvertujúceho angiotenzín (ACE), sartanu, inhibítora SGLT2, finerenónu alebo agonistu GLP-1 môže eGFR klesnúť hemodynamicky. ADA zdôrazňuje, že pokles do 30&nbsp;% sa nemá zamieňať s akútnym poškodením obličiek a bez hypovolémie nie je dôvodom na prerušenie blokády RAS [3].</p>
<p>V praxi rozhoduje poradie krokov. Najprv treba posúdiť objemový stav, príjem tekutín, diuretikum a nesteroidové antiflogistiká, potom zopakovať kreatinín a draslík. Pri poklese nad 30&nbsp;% treba hľadať inú príčinu vrátane stenózy obličkovej tepny. Odporúčanie nehovorí, že každý pokles do 30&nbsp;% je neškodný. Ak pacient vracia, má hnačku alebo hypotenziu, ide o inú situáciu.</p>
<p>Súbežné podávanie inhibítora ACE a sartanu sa naďalej neodporúča pre vyššie riziko hyperkaliémie a akútneho poškodenia obličiek bez prínosu [3].</p>
<h2>Finerenón: pevné dôkazy, nové skupiny</h2>
<p>Pri diabete, CKD a albuminúrii odporúča ADA nesteroidový antagonista mineralokortikoidových receptorov s doloženou účinnosťou, ak je eGFR aspoň 25&nbsp;ml/min/1,73 m². Draslík sa kontroluje mesiac po začatí [3]. V spojenej analýze FIDELITY s 13 171 účastníkmi klesol prísny obličkový ukazovateľ zo 7,1&nbsp;% na 5,5&nbsp;% (HR 0,77; 95&nbsp;% IS 0,67 až 0,88) [3].</p>
<h3>Súčasné začatie s empagliflozínom</h3>
<p>Štúdia CONFIDENCE ukázala, že súčasné začatie finerenónu a empagliflozínu znížilo UACR po 180 dňoch o 29&nbsp;% viac než samotný finerenón a o 32&nbsp;% viac než samotný empagliflozín [9]. Odporúčanie 11.14 preto dovoľuje začať obe liečby naraz pri UACR aspoň 100&nbsp;mg/g a eGFR 30 až 90&nbsp;ml/min/1,73 m² u pacientov užívajúcich blokátor RAS [3].</p>
<p>Albuminúria je náhradný ukazovateľ. ADA pripomína, že každé zníženie o 30&nbsp;% oproti kontrole súviselo v priemere s 27&nbsp;% nižším hazardom klinického výsledku [3]. Taký vzťah podporuje očakávanie prínosu, nenahrádza však štúdiu so zlyhaním obličiek ako výsledkom.</p>
<h3>Diabetes 1. typu</h3>
<p>Pri diabete 1. typu sa možnosti dlho obmedzovali na inzulín a blokádu RAS. V štúdii FINE-ONE s 242 účastníkmi znížil finerenón UACR po šiestich mesiacoch o 25&nbsp;% viac než placebo (95&nbsp;% IS 13 až 35). Hyperkaliémia sa vyskytla u 10,1&nbsp;% oproti 3,3&nbsp;% a eGFR klesla o 2,9&nbsp;ml/min/1,73 m² viac, po vysadení sa priblížila k východiskovej hodnote [10]. Americký Úrad pre kontrolu potravín a liečiv (FDA) na tomto základe rozšíril indikáciu finerenónu na zníženie UACR [3]. Pred použitím na Slovensku treba overiť platný európsky súhrn charakteristických vlastností.</p>
<p>Inhibítory SGLT2 pri diabete 1. typu zostávajú problematické. V štúdiách zvýšili absolútne riziko diabetickej ketoacidózy o 2 až 3 percentuálne body oproti placebu [5].</p>
<h2>Dialýza: glykovaný hemoglobín môže upokojiť neprávom</h2>
<p>Kapitola uvádza názorný príklad. U ľudí s diabetom liečených dialýzou bol priemerný glykovaný hemoglobín 7,0&nbsp;%, teda na pohľad dobrý. Kontinuálne monitorovanie však ukázalo priemernú glukózu 214&nbsp;mg/dl (približne 11,9&nbsp;mmol/l), čas v cieľovom rozmedzí 43&nbsp;% a cieľ aspoň 70&nbsp;% splnilo len 22&nbsp;% pacientov [3].</p>
<p>Vysvetlenie je známe: kratšie prežívanie erytrocytov, liečba erytropoetínom, železo, transfúzie a krvné straty glykovaný hemoglobín skresľujú. Ako alternatívu ADA uvádza glykovaný albumín, fruktozamín alebo kontinuálne monitorovanie [2, 3]. Pri hypoalbuminémii, nefrotickom syndróme a peritoneálnej dialýze však treba opatrne čítať aj glykovaný albumín a fruktozamín.</p>
<p>Odporúčanie má u dospelých úroveň C. Hovorí, že pacienti „môžu mať prospech“, nie že monitorovanie znižuje mortalitu alebo počet hospitalizácií. Najväčší zmysel má pravdepodobne pri inzulíne, opakovaných hypoglykémiách a pri nezhode medzi glykovaným hemoglobínom a nameranou glukózou.</p>
<h2>Agonisty GLP-1 pri dialýze: povolené nie je to isté ako dokázané</h2>
<p>Podľa odporúčania 11.17 možno liečbu založenú na GLP-1, ktorá nezávisí od vylučovania obličkami, pri dialýze bezpečne začať alebo v nej pokračovať s cieľom znížiť kardiovaskulárne riziko a mortalitu. Úroveň dôkazu je C [3].</p>
<p>Najväčšou oporou je americká kohorta 151 649 pacientov s diabetom 2. typu, ktorí začali dialýzu. Užívanie agonistu GLP-1 súviselo s nižšou mortalitou (upravený HR 0,77; 95&nbsp;% IS 0,70 až 0,85) a s častejším zaradením na čakaciu listinu na transplantáciu (HR 1,66; 95&nbsp;% IS 1,28 až 2,13) [11]. Liek však pravdepodobne dostávali pacienti v lepšom stave a s lepším prístupom k starostlivosti. Štatistická úprava takéto skreslenie odstráni iba čiastočne.</p>
<p>Kapitola ADA pri tejto kohorte neuvádza nepriaznivý nález: užívanie súviselo aj s častejšou diabetickou retinopatiou (HR 1,32; 95&nbsp;% IS 1,12 až 1,56) [11]. Vyšetrenie očného pozadia pred začatím liečby je preto rozumné. Exenatid a lixisenatid sa pri dialýze používať nemajú [3].</p>
<p>Pri liečbe obezity platí ešte jedno obmedzenie. Európsky súhrn charakteristických vlastností semaglutidu 2,4&nbsp;mg (Wegovy) neodporúča liek pri eGFR pod 30&nbsp;ml/min/1,73 m² ani pri terminálnom zlyhaní obličiek [12]. Odporúčanie odbornej spoločnosti toto obmedzenie neruší.</p>
<h2>Po transplantácii obličky</h2>
<p>Bezprostredne po transplantácii zostáva základom inzulín. Pri dlhodobej liečbe potransplantačného alebo už prítomného diabetu 2. typu možno zvážiť lieky založené na GLP-1 a inhibítory SGLT2, úroveň dôkazu je C. ADA pripomína, že štúdie sú malé, krátke a často retrospektívne [5].</p>
<p>Pri inhibítoroch SGLT2 treba zohľadniť infekcie močových ciest, najmä kým je zavedený ureterálny stent. Pri agonistoch GLP-1 sa nezistila interakcia, ktorá by vyžadovala zmenu dávok imunosupresív, tráviace ťažkosti sa však môžu sčítať s účinkami imunosupresie [5]. Pri vracaní alebo hnačke je preto namieste skontrolovať koncentráciu takrolimu aj funkciu štepu.</p>
<h2>Lipidy: prísnejšie ciele, dialýza osobitne</h2>
<p>U ľudí s diabetom vo veku 40 až 75&nbsp;rokov bez kardiovaskulárneho ochorenia, ale s ďalšími rizikovými faktormi alebo s vypočítaným desaťročným rizikom aspoň 10&nbsp;%, ADA odporúča vysokointenzívny statín a LDL-cholesterol pod 1,8&nbsp;mmol/l. Podporuje aj dosiahnutie hodnoty pod 1,4&nbsp;mmol/l, ktorá je cieľom pri prítomnom aterosklerotickom ochorení [6]. Nulové kalciové skóre nemá byť dôvodom na odklad liečby [6].</p>
<p>Tieto ciele nemožno bez rozmyslu preniesť na dialýzu. KDIGO odporúča statín alebo kombináciu statínu s ezetimibom pri CKD G3a až G5 od 50&nbsp;rokov, výslovne však u ľudí, ktorí nie sú liečení chronickou dialýzou ani transplantáciou [4]. Pri dialýze sa rozhoduje individuálne a zvyčajne sa odlišuje nové začatie od pokračovania v liečbe, ktorú pacient už užíval.</p>
<h2>Bielkoviny: rovnaké číslo, iný cieľ</h2>
<p>Pri CKD G3 a vyššej bez dialýzy odporúča ADA príjem bielkovín 0,8&nbsp;g/kg telesnej hmotnosti denne. Pri dialýze treba zvážiť 1,0 až 1,2&nbsp;g/kg pre riziko proteínovo-energetického deficitu [3]. Pri starších ľuďoch s diabetom sa v tejto verzii rozšírilo rozmedzie na 0,8 až 1,2&nbsp;g/kg [2].</p>
<p>U staršieho pacienta s CKD, ktorý chudne pri agonistovi GLP-1, sa tak stretávajú dva protichodné záujmy. Dokument ich výslovne nerieši. Pri strate svalovej sily alebo nechutenstve má zachovanie výživy zvyčajne prednosť pred prísnym obmedzením bielkovín, ideálne po dohode s nutričným terapeutom.</p>
<h2>Čo zmeniť v ambulancii a čo zatiaľ nie</h2>
<ul>
<li><strong>Pri každom pacientovi s diabetom a CKD skontrolovať, či má UACR aj eGFR.</strong> V Spojených štátoch obe vyšetrenia ročne absolvuje len približne polovica ľudí s diabetom [3]. Slovenský údaj sme neoverovali.</li>
<li><strong>Nevysadiť inhibítor SGLT2 pri poklese eGFR pod 20&nbsp;ml/min/1,73 m².</strong> Dočasné prerušenie pri hladovaní, operácii a závažnom akútnom ochorení zostáva správne [4].</li>
<li><strong>Systolický cieľ pod 120&nbsp;mm Hg ponúknuť vybraným pacientom.</strong> Podmienkou je kvalitné meranie, vyšetrenie tlaku v stoji a kontrola draslíka.</li>
<li><strong>Pri dialýze neveriť samotnému glykovanému hemoglobínu.</strong> Najmä ak pacient užíva inzulín alebo dostáva erytropoetín.</li>
<li><strong>Nezačínať inhibítor SGLT2 u každého s diabetom 2. typu len preto, aby CKD nevznikla.</strong> Odporúčanie sa týka vymedzenej skupiny a znie „zvážiť“.</li>
<li><strong>Nepovažovať agonistu GLP-1 pri dialýze za overený spôsob predĺženia života.</strong> Randomizovaná štúdia s klinickými výsledkami v tejto skupine medzi podkladmi ADA chýba.</li>
</ul>
<h2>Obmedzenia tohto prehľadu</h2>
<p>Vychádzali sme z plného znenia kapitol 9, 10 a 11 a zo súhrnu zmien, nie zo všetkých 17 kapitol. Údaje z viacerých štúdií citujeme tak, ako ich uvádza ADA, a v texte odkazujeme na príslušnú kapitolu. Kľúčové štúdie sme overili v abstraktoch. Niektorí členovia odborného výboru ADA môžu mať vzťahy s výrobcami liekov, ich vyhlásenia sú zverejnené v samostatnej časti dokumentu. Komentár na Medscape je osobným názorom.</p>
<h2>Záver</h2>
<p>Štandardy ADA 2027 posúvajú ochranu obličiek do skoršieho štádia a približujú sa ku KDIGO. Najpevnejšie stoja odporúčania o inhibítoroch SGLT2, semaglutide a finerenóne pri už prítomnej CKD. Nižší cieľ krvného tlaku je dobre podložený pre srdce a cievy, menej pre samotné obličky. Pri dialýze a po transplantácii dokument pripúšťa viac možností liečby, randomizované dôkazy s klinickými výsledkami však zatiaľ chýbajú.</p>
<hr>
<p><em>Text je určený zdravotníckym pracovníkom a nenahrádza platný súhrn charakteristických vlastností lieku ani individuálne klinické rozhodnutie. Kapitoly 9, 10 a 11 a súhrn zmien sme čítali v plnom znení, kľúčové štúdie sme overili v abstraktoch. Stav k 25. decembru 2026.</em></p>
<h2>Literatúra</h2>
<ol>
<li><small><em>Anne L. Peters. 2027 ADA Standards of Care, Sections 9-10: Pharmacologic Approaches to Glycemic Treatment and Cardiovascular Disease. Medscape, december 2026. Východiskový komentár. <a href="https://www.medscape.com/viewarticle/2027-ada-standards-care-sections-9-10-pharmacologic-2026a1001d68" target="_blank" rel="noopener noreferrer">Medscape</a></em></small></li>
<li><small><em>American Diabetes Association Professional Practice Committee for Diabetes. Summary of Revisions: Standards of Care in Diabetes-2027. Diabetes care. 2027, 50(Supplement_1), S6-S11. <a href="https://doi.org/10.2337/dc27-SREV" target="_blank" rel="noopener noreferrer">DOI 10.2337/dc27-SREV</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43183010/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13875149/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://diabetesjournals.org/care/article/50/Supplement_1/S6/173035/Summary-of-Revisions-Standards-of-Care-in-Diabetes" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>American Diabetes Association Professional Practice Committee for Diabetes. 11. Chronic Kidney Disease and Risk Management: Standards of Care in Diabetes-2027. Diabetes care. 2027, 50(Supplement_1), S279-S295. <a href="https://doi.org/10.2337/dc27-S011" target="_blank" rel="noopener noreferrer">DOI 10.2337/dc27-S011</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43182996/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13875158/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://diabetesjournals.org/care/article/50/Supplement_1/S279/173021/11-Chronic-Kidney-Disease-and-Risk-Management" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group. KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney Int. 2024, 105(4S), S117-S314. <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253823007664" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>American Diabetes Association Professional Practice Committee for Diabetes. 9. Pharmacologic Approaches to Glycemic Treatment: Standards of Care in Diabetes-2027. Diabetes care. 2027, 50(Supplement_1), S209-S246. <a href="https://doi.org/10.2337/dc27-S009" target="_blank" rel="noopener noreferrer">DOI 10.2337/dc27-S009</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43183012/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13875164/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://diabetesjournals.org/care/article/50/Supplement_1/S209/173038/9-Pharmacologic-Approaches-to-Glycemic-Treatment" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>American Diabetes Association Professional Practice Committee for Diabetes. 10. Cardiovascular Disease and Risk Management: Standards of Care in Diabetes-2027. Diabetes care. 2027, 50(Supplement_1), S247-S278. <a href="https://doi.org/10.2337/dc27-S010" target="_blank" rel="noopener noreferrer">DOI 10.2337/dc27-S010</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43183014/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13875151/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://diabetesjournals.org/care/article/50/Supplement_1/S247/173040/10-Cardiovascular-Disease-and-Risk-Management" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Brendon L Neuen, Robert A Fletcher, Stefan D Anker, Deepak L Bhatt, Javed Butler, David Z I Cherney, Kieran F Docherty, Silvio E Inzucchi, Meg J Jardine, Kenneth W Mahaffey, Finnian R McCausland, Darren K McGuire, John J V McMurray, Bruce Neal, Milton Packer, Siddharth M Patel, Vlado Perkovic, Marc S Sabatine, Rebecca J Sardell, Scott D Solomon, Muthiah Vaduganathan, Christoph Wanner, David C Wheeler, Faiez Zannad, Richard Haynes, Natalie Staplin, William G Herrington, Hiddo J L Heerspink, SGLT2 Inhibitor Meta-Analysis Cardio-Renal Trialists’ Consortium (SMART-C). SGLT2 Inhibitors and Kidney Outcomes by Glomerular Filtration Rate and Albuminuria: A Meta-Analysis. JAMA. 2026, 335(3), 233-244. <a href="https://doi.org/10.1001/jama.2025.20834" target="_blank" rel="noopener noreferrer">DOI 10.1001/jama.2025.20834</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41203232/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12595549/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://jamanetwork.com/journals/jama/fullarticle/2841163" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Yufang Bi, Mian Li, Yan Liu, Tingzhi Li, Jieli Lu, Peng Duan, Fengmei Xu, Qijuan Dong, Ailiang Wang, Tiange Wang, Ruizhi Zheng, Yuhong Chen, Min Xu, Xiaohu Wang, Xinhuan Zhang, Yanbo Niu, Zhiqiang Kang, Chunru Lu, Jing Wang, Xinwen Qiu, An Wang, Shujing Wu, Jingya Niu, Jingya Wang, Zhiyun Zhao, Huanfeng Pan, Xiaohua Yang, Xiaohong Niu, Shuguang Pang, Xiaoliang Zhang, Yuancheng Dai, Qin Wan, Shihong Chen, Qidong Zheng, Shaoping Dai, Juan Deng, Leshan Liu, Guixia Wang, Huiqi Zhu, Weidong Tang, Haixia Liu, Zhenfang Guo, Guang Ning, Jiang He, Yu Xu, Weiqing Wang, BPROAD Research Group. Intensive Blood-Pressure Control in Patients with Type 2 Diabetes. N Engl J Med. 2025, 392(12), 1155-1167. <a href="https://doi.org/10.1056/NEJMoa2412006" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2412006</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39555827/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="http://www.nejm.org/doi/10.1056/NEJMoa2412006" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Rajiv Agarwal, Jennifer B Green, Hiddo J L Heerspink, Johannes F E Mann, Janet B McGill, Amy K Mottl, Julio Rosenstock, Peter Rossing, Muthiah Vaduganathan, Meike Brinker, Robert Edfors, Na Li, Markus F Scheerer, Charlie Scott, Masaomi Nangaku, CONFIDENCE Investigators. Finerenone with Empagliflozin in Chronic Kidney Disease and Type 2 Diabetes. N Engl J Med. 2025, 393(6), 533-543. <a href="https://doi.org/10.1056/NEJMoa2410659" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2410659</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40470996/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="http://www.nejm.org/doi/10.1056/NEJMoa2410659" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Hiddo J L Heerspink, Andreas L Birkenfeld, David Z I Cherney, Helen M Colhoun, Per-Henrik Groop, Linong Ji, Niels Jongs, Chantal Mathieu, Richard E Pratley, Sylvia E Rosas, Peter Rossing, Jay S Skyler, Katherine R Tuttle, Robert Lawatscheck, Meike Brinker, Markus F Scheerer, Julie Russell, Patrick Schloemer, Janet B McGill, FINE-ONE Investigators. Finerenone in Type 1 Diabetes and Chronic Kidney Disease. N Engl J Med. 2026, 394(10), 947-957. <a href="https://doi.org/10.1056/NEJMoa2512854" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2512854</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41780000/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="http://www.nejm.org/doi/10.1056/NEJMoa2512854" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Babak J Orandi, Yusi Chen, Yiting Li, David Charytan, Krista L Lentine, Brian P Lee, Nicole Ali, Mario P DeMarco, Michael A Weintraub, Sunjae Bae, Bonnie E Lonze, Christine J Ren-Fielding, Holly Lofton, Akash Gujral, Dorry L Segev, Mara McAdams-DeMarco. GLP-1 Receptor Agonist Outcomes, Safety, and Body Mass Index Change in a National Cohort of Patients on Dialysis. Clin J Am Soc Nephrol. 2025, 20(8), 1100-1110. <a href="https://doi.org/10.2215/CJN.0000000750" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.0000000750</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40526425/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12342107/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://www.ovid.com/10.2215/CJN.0000000750" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>European Medicines Agency. Wegovy (semaglutide): súhrn charakteristických vlastností lieku, časti 4.2, 4.4, 4.8 a 5.2. <a href="https://www.ema.europa.eu/en/documents/product-information/wegovy-epar-product-information_en.pdf" target="_blank" rel="noopener noreferrer">EMA, PDF</a></em></small></li>
</ol>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=konsenzus-ada-easd-2026-diabetes-2-typu-nefrologia">Konsenzus ADA a EASD 2026: diabetes 2. typu prestáva byť ochorením glykémie</a></li>
<li><a href="article.php?slug=styri-piliere-diabetes-ckd-g4-g5">Štyri piliere liečby pri diabete 2. typu a CKD G4 až G5</a></li>
<li><a href="article.php?slug=sekvencna-simultanna-kombinovana-liecba-diabetes-ckd">Sekvenčne, alebo naraz? Ako začať kombinovanú kardiorenálnu liečbu pri diabete 2. typu a chronickej chorobe obličiek</a></li>
<li><a href="article.php?slug=ckm-syndrom-usmernenia-acc-aha-ada-asn-nefrologia">CKM syndróm konečne ako „jeden rámec“: čo znamenajú nové ACC/AHA/ADA/ASN usmernenia pre nefrologickú prax</a></li>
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
    'log_prefix' => 'add_standardy-ada-2027-diabetes-ckd-krvny-tlak-nefrologia_article',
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
