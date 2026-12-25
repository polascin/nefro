<?php
/**
 * add_liecba-obezity-2026-vysadenie-svalstvo-predavkovanie-ckd_article.php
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
    'title'        => 'Liečba obezity v roku 2026: vysadenie, strata svalov a predávkovanie z pohľadu nefrológa',
    'slug'         => 'liecba-obezity-2026-vysadenie-svalstvo-predavkovanie-ckd',
    'author'       => 'MUDr. Ľubomír Polaščín',  // autor projektu; pôvodných autorov zdroja pridaj do source_authors.php (slug → mená)
    'published_at' => date('Y-m-d H:i:s'),   // ← dátum + čas zverejnenia (upraviť ak treba)
    'is_top'       => 0,                     // ← 1 ak má byť featured
    'excerpt'      => 'Desať najčítanejších tém o obezite sme porovnali s pôvodnými prácami. Po vysadení sa vracajú dve tretiny úbytku, obavy o svaly trvajú a predávkovanie semaglutidom sa hemodialýzou nerieši.',
    'content'      => <<<'HTML'
<p>Medscape zverejnil desať tém o obezite, ktoré v roku 2026 lekári čítali najčastejšie [1]. Poradie vypovedá o záujme čitateľov, nie o sile dôkazov. Vedľa metaanalýzy 37 štúdií v ňom stojí štúdia o raňajkách s 19 účastníkmi, na prvom mieste je práve ona.</p>
<p>Prešli sme preto pôvodné práce, z ktorých zoznam vychádza, a hodnotíme ich z pohľadu pacienta s chronickou chorobou obličiek (CKD). Tri závery majú pre prax najväčšiu váhu: po vysadení liekov sa hmotnosť vracia rýchlo, strata svalovej hmoty si zaslúži viac pozornosti, než naznačuje súhrn na Medscape, a pri predávkovaní agonistom receptora GLP-1 hemodialýza liek neodstráni.</p>
<figure>
<a href="img/liecba-obezity-2026-vysadenie-svalstvo-predavkovanie-ckd.webp" rel="noopener noreferrer" target="_blank"><img src="img/liecba-obezity-2026-vysadenie-svalstvo-predavkovanie-ckd.webp" alt="Priečny rez stehnom so stehnovou kosťou, svalmi a prstencom podkožného tuku, ktorý sa na jednej strane rozpadáva na drobné častice." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna k zmenám tukového a svalového tkaniva pri chudnutí. Nejde o snímku pacienta.</figcaption>
</figure>
<div class="table-responsive" role="region" aria-label="Desať tém roka 2026 a ich význam pri CKD" tabindex="0"><table>
<caption>Desať tém roka 2026 a ich význam pri CKD</caption>
<thead><tr><th scope="col">Poradie a téma</th><th scope="col">Hlavný podklad</th><th scope="col">Význam pre nefrológa</th></tr></thead>
<tbody>
<tr><th scope="row">1. Zloženie veľkých raňajok</th><td>Randomizovaná skrížená štúdia, 19 účastníkov, 28 dní na každej diéte</td><td>Malý, diéta s vyšším obsahom bielkovín sa pri CKD nedá prevziať</td></tr>
<tr><th scope="row">2. Predávkovanie agonistami GLP-1</th><td>Údaje toxikologických centier, prehľad z roku 2026</td><td>Veľký, hrozí hypovolémia a akútne poškodenie obličiek</td></tr>
<tr><th scope="row">3. Predregistračný prístup k retatrutidu</th><td>Komentár, k účinnosti štúdie fázy 3</td><td>Stredný, obličkové výsledky zatiaľ chýbajú</td></tr>
<tr><th scope="row">4. a 5. Strata svalovej hmoty</th><td>Systematický prehľad 35 štúdií</td><td>Veľký, sarkopénia skresľuje aj kreatinín</td></tr>
<tr><th scope="row">6. Rozloženie tuku a mozog</th><td>Prierezová analýza 25 997 ľudí</td><td>Malý až stredný, ide o asociáciu</td></tr>
<tr><th scope="row">7. a 8. Vysadenie liečby</th><td>Metaanalýza 37 štúdií, štúdia ATTAIN-MAINTAIN</td><td>Veľký, vracajú sa aj rizikové faktory</td></tr>
<tr><th scope="row">9. Miesto vpichu</th><td>Informácia o lieku, farmakokinetika</td><td>Malý, schválené miesta sú zameniteľné</td></tr>
<tr><th scope="row">10. Počítanie energie</th><td>Názory odborníkov</td><td>Stredný, pri CKD rozhoduje aj zloženie stravy</td></tr>
</tbody></table></div>
<h2>Vysadenie: hmotnosť sa vracia rýchlejšie než po diéte</h2>
<p>Systematický prehľad v BMJ zahrnul 37 štúdií s 9 341 účastníkmi. Lieky na zníženie hmotnosti užívali priemerne 39&nbsp;týždňov, po ukončení ich autori sledovali v priemere 32&nbsp;týždňov. Hmotnosť stúpala o 0,4&nbsp;kg mesačne (95&nbsp;% interval spoľahlivosti [IS] 0,3 až 0,5), teda o 0,3&nbsp;kg mesačne rýchlejšie než po skončení behaviorálnych programov [2].</p>
<p>Pri semaglutide a tirzepatide bol priemerný úbytok pri ukončení liečby 14,7&nbsp;kg a odhadovaný prírastok za prvý rok 9,9&nbsp;kg, čiže približne dve tretiny. Návrat na východiskovú hmotnosť model predpovedal po 1,5&nbsp;roka [2].</p>
<p>Slovo „predpovedal“ je podstatné. Pri novších liekoch mali autori iba osem štúdií a sledovanie najviac 12&nbsp;mesiacov po vysadení, neskorší priebeh je extrapolácia. Projekciou je aj odhad pri krvnom tlaku, lipidoch a glykémii, ktoré sa podľa modelu vrátia na východiskové hodnoty do 1,4&nbsp;roka [2].</p>
<h3>Čo z toho vyplýva pri CKD</h3>
<p>Prehľad nesledoval albuminúriu, pokles filtrácie ani zlyhanie obličiek. Tvrdenie, že vysadenie urýchli progresiu CKD, sa oň oprieť nedá. Návrat hypertenzie, hyperglykémie a hmotnosti však znamená návrat faktorov, ktoré CKD zhoršujú.</p>
<p>Treba rozlíšiť dve situácie. Ak pacient s diabetom 2. typu a CKD užíva semaglutid na zníženie rizika zlyhania obličiek, liečba má vlastný cieľ nezávislý od čísla na váhe. V štúdii FLOW znížil semaglutid 1&nbsp;mg výskyt závažných obličkových príhod alebo úmrtia z obličkových či kardiovaskulárnych príčin (pomer hazardov 0,76; 95&nbsp;% IS 0,66 až 0,88) počas mediánu 3,4&nbsp;roka [3]. Dosiahnutie cieľovej hmotnosti tu nie je dôvodom na vysadenie. Ak sa liek užíva iba na zníženie hmotnosti, rozhodnutie o dĺžke liečby je otvorenejšie a závisí aj od ceny a znášanlivosti.</p>
<h3>Tableta ako udržiavacia liečba</h3>
<p>V štúdii ATTAIN-MAINTAIN dostali účastníci po injekčnej liečbe perorálny orforglipron alebo placebo. Po 52&nbsp;týždňoch si po tirzepatide udržali 74,7&nbsp;% dosiahnutého úbytku oproti 49,2&nbsp;% pri placebe, po semaglutide 79,3&nbsp;% oproti 37,6&nbsp;% [4]. Skupina, ktorá by pokračovala v injekciách, v štúdii chýbala, na čo autori upozorňujú. Nevieme teda, či je prechod na tabletu rovnocenný pokračovaniu.</p>
<p>Údaj o endoskopickej plastike žalúdka zo zoznamu Medscape pochádza z kongresovej prezentácie so 103 pacientmi. Správa sa o náhodnom rozdelení do skupín nezmieňuje a štúdiu financoval výrobca zdravotníckych pomôcok [1, 5]. Na odporúčanie pre prax to nestačí.</p>
<h2>Svalová hmota: menej dôvodov na pokoj, než naznačuje titulok</h2>
<p>Zoznam uvádza dva komentáre s upokojujúcim vyznením: strata svalov je úmerná úbytku hmotnosti a nie je dôvodom na obavy [1]. Systematický prehľad v Annals of Internal Medicine je zdržanlivejší. Z 35 randomizovaných štúdií vyplynulo, že na svalové ukazovatele pripadlo v strednej hodnote 28,3&nbsp;% celkového úbytku (medzikvartilové rozpätie 15,9 až 39,9&nbsp;%) [6].</p>
<p>Vopred stanovenú hranicu prekročilo 65&nbsp;% hodnotení v inkretínových skupinách a 38&nbsp;% v kontrolných skupinách s úbytkom hmotnosti [6]. Medscape uvádza podiely 68&nbsp;% a 50&nbsp;%. Časopis v júli 2026 zverejnil opravu článku, ktorej znenie sme nemali k dispozícii, a tak nevieme, či ňou možno rozdiel vysvetliť. Ani samotný abstrakt nie je celkom jednotný, lebo v závere hovorí o „takmer polovici“ nefarmakologických intervencií. Presné percentá preto treba brať ako orientačné, hlavné zistenie o prekročení hranice približne v dvoch tretinách inkretínových skupín sa nemení.</p>
<p>Porovnanie skupín navyše komplikuje rozdiel v celkovom úbytku, ktorý bol v kontrolných skupinách iba 2,5&nbsp;%. Najdôležitejšia veta prehľadu sa týka toho, čo chýba: žiadna štúdia neuviedla objektívne merané fyzické funkcie a priemerný vek účastníkov nepresiahol 63,7&nbsp;roka [6]. Tvrdenie, že strata svalov nemá dôsledky, tak nie je dokázané. Rovnako nie je dokázané, že dôsledky má.</p>
<h3>Prečo je CKD iná</h3>
<p>Pacient s pokročilou CKD vstupuje do liečby často s nižšou svalovou rezervou. Prispieva k tomu zápal, acidóza, obmedzenia v strave, nízka aktivita a pri dialýze aj straty aminokyselín. Rovnaký podiel stratenej svaloviny preto môže mať u neho väčší funkčný význam. Ide o klinickú úvahu, porovnávacie údaje chýbajú.</p>
<p>Všeobecná rada „jesť dostatok bielkovín“ naráža na odporúčania pri CKD. Bez dialýzy sa pri CKD G3 a vyššej odporúča 0,8&nbsp;g/kg denne, pri dialýze 1,0 až 1,2&nbsp;g/kg [7]. KDIGO odrádza od príjmu nad 1,3&nbsp;g/kg pri riziku progresie a zároveň varuje pred nízkobielkovinovou diétou u metabolicky nestabilných pacientov [8]. Pri chudnutí to v praxi znamená konkrétny cieľ v gramoch, odporový tréning podľa možností a sledovanie sily stisku ruky alebo vstávania zo stoličky.</p>
<h3>Keď kreatinín predstiera zlepšenie</h3>
<p>Úbytok svalov znižuje tvorbu kreatinínu. Názorne to ukazujú východiskové údaje štúdie TRANSCEND-CKD u 146 ľudí s nadváhou alebo obezitou a CKD: meraná glomerulová filtrácia bola v priemere 49,3&nbsp;ml/min/1,73 m², odhad z cystatínu C 49,6, odhad z kreatinínu však 64,2&nbsp;ml/min/1,73 m² [9]. Odhad z kreatinínu teda filtráciu nadhodnotil približne o 15&nbsp;ml/min/1,73 m² ešte pred liečbou. Po výraznom schudnutí má preto odhad doplnený o cystatín C väčšiu cenu než samotný kreatinín.</p>
<h2>Predávkovanie agonistami GLP-1</h2>
<p>Americké toxikologické centrá zaznamenali od roku 2019 nárast telefonátov súvisiacich s týmito liekmi takmer o 1 500&nbsp;% a len od januára do apríla 2025 riešili 3 633 prípadov [1, 10]. Číslo zahŕňa aj otázky na nežiaduce účinky a odráža najmä prudký rast používania. O riziku u jedného pacienta nehovorí.</p>
<h3>Ako k chybe dochádza</h3>
<p>V kalifornských údajoch s 1 047 prípadmi bola najčastejším dôvodom neúmyselná chyba (80,0&nbsp;%). Na urgentnom príjme ošetrili 21,0&nbsp;% pacientov, prijali 4,4&nbsp;% a závažný priebeh malo 0,5&nbsp;% [11]. V menšom súbore so 152 prípadmi pripadlo na chyby pri liečbe 91&nbsp;% a 21&nbsp;% sa týkalo prvého použitia pera [12].</p>
<p>Typické omyly sú podanie denne namiesto raz týždenne, začatie cieľovou dávkou, zdvojenie dávky po podozrení na poruchu pera a pri individuálne pripravovaných roztokoch zámena miligramov, mililitrov a jednotiek inzulínovej striekačky.</p>
<h3>Hypoglykémia: 9&nbsp;% platí iba pre časť pacientov</h3>
<p>Medscape uvádza hypoglykémiu až v 9&nbsp;% prípadov aj bez inzulínu alebo derivátov sulfonylurey [1]. Tento podiel pochádza zo súboru 152 ľudí ošetrených v zdravotníckom zariadení, teda z ťažšej časti spektra [13]. V neselektovaných údajoch bol nižší, 3,8&nbsp;% v Kalifornii [11] a 3,4&nbsp;% v ďalšom regionálnom centre [14].</p>
<p>Pri CKD treba byť napriek tomu opatrnejší. Obličky sa podieľajú na glukoneogenéze a odbúravajú inzulín, takže pacient s pokročilou CKD, ktorý po predávkovaní neje a zároveň dostáva inzulín alebo derivát sulfonylurey, patrí k najohrozenejším.</p>
<h3>Prečo dialýza nepomôže a čo pomôže</h3>
<p>Semaglutid sa viaže na albumín z viac než 99&nbsp;% a jeho polčas je približne týždeň [15]. Prehľad o intoxikácii semaglutidom z roku 2026 preto označuje mimotelové odstraňovanie za neúčinné. Antidotum neexistuje. Závažný priebeh spôsobuje najmä strata tekutín, porucha elektrolytov a akútne poškodenie obličiek po vracaní, ktoré môže trvať dni až týždne [16].</p>
<p>Nefrológa môžu privolať v dvoch situáciách. Prvou je otázka na hemodialýzu ako spôsob odstránenia lieku, na ktorú je odpoveď záporná. Druhou je akútne poškodenie obličiek z hypovolémie, pri ktorom sa indikácia na dialýzu riadi bežnými kritériami. Základom liečby sú antiemetiká, náhrada tekutín a elektrolytov, sledovanie glykémie a ochrana pred aspiráciou [16].</p>
<p>Pri dialyzovanom pacientovi sa tekutiny dopĺňajú opatrne podľa klinického stavu, zvyškovej diurézy a hmotnosti. Pri vracaní treba prehodnotiť aj suchú hmotnosť, ultrafiltráciu, antihypertenzíva a inzulín. Na Slovensku možno prípad konzultovať s Národným toxikologickým informačným centrom na čísle +421 2 5477 4166 [17].</p>
<h3>Prevencia pri prvom predpise</h3>
<ul>
<li>Nechať pacienta ukázať nastavenie dávky a zopakovať, že liek sa podáva raz týždenne v určený deň.</li>
<li>Dohodnúť, čo robiť pri vynechanej dávke a pri podozrení na poruchu pera. Druhú dávku si nemá podať bez porady.</li>
<li>Pri diabete vopred upraviť inzulín alebo derivát sulfonylurey.</li>
<li>Pri CKD určiť, pri akom trvaní vracania alebo hnačky sa má ozvať a ktoré lieky má dovtedy vynechať podľa pokynu lekára.</li>
</ul>
<h2>Retatrutid: 30&nbsp;%, alebo 25&nbsp;%?</h2>
<p>Komentár v zozname kritizuje zložitosť predregistračného prístupu k retatrutidu, trojitému agonistovi receptorov GIP, GLP-1 a glukagónu, a uvádza priemerný úbytok 28 až 30&nbsp;% pri najvyšších dávkach [1]. Publikovaná štúdia TRIUMPH-1 s 2 339 účastníkmi bez diabetu zistila pri dávke 12&nbsp;mg po 80&nbsp;týždňoch pokles o 25,0&nbsp;% oproti 3,9&nbsp;% pri placebe, ak sa započítali všetci randomizovaní [18]. Pri diabete 2. typu to v štúdii TRIUMPH-2 bolo 18,8&nbsp;% oproti 5,1&nbsp;% [19].</p>
<p>Vyššie čísla zvyčajne vyjadrujú účinok pri plnom dodržaní liečby. Pre pacienta je realistickejší údaj zo všetkých randomizovaných.</p>
<p>Obličkové údaje sú predbežné. V dodatočnej analýze dvoch štúdií fázy 2 súvisela dávka 12&nbsp;mg s poklesom pomeru albumínu ku kreatinínu v moči o 31,5&nbsp;% oproti placebu u ľudí s obezitou bez diabetu a s odhadovanou glomerulovou filtráciou (eGFR) vyššou o 8,5&nbsp;ml/min/1,73 m². Väčšina účastníkov mala normálnu albuminúriu aj filtráciu, takže absolútny pokles bol malý [20]. Vzostup eGFR sa nedá automaticky vyložiť ako zlepšenie, môže ísť aj o hemodynamickú zmenu. Odpoveď má priniesť štúdia TRANSCEND-CKD, ktorá filtráciu priamo meria, a štúdia TRIUMPH-Outcomes s klinickými príhodami [9].</p>
<h2>Kde je tuk uložený, je dôležitejšie než BMI</h2>
<p>Analýza 25 997 účastníkov britskej databázy UK Biobank rozlíšila podľa magnetickej rezonancie šesť typov rozloženia tuku. Dva z nich, typ s nadmerným obsahom tuku v pankrease a typ s vysokým podielom tuku pri nie veľmi zvýšenom indexe telesnej hmotnosti (BMI), súviseli s menším objemom sivej hmoty a ďalšími nepriaznivými nálezmi v mozgu [21]. Príčinnosť z takejto analýzy nevyplýva a vyšetrenie tuku v pankrease nemá v bežnej praxi miesto.</p>
<p>Pre nefrológa je prenosná jednoduchšia myšlienka. BMI pri CKD skresľuje zadržiavanie tekutín aj úbytok svalov. Obvod pása, svalová sila a klinické posúdenie hydratácie povedia o riziku viac než jedno číslo. Pri dialýze treba hmotnosť hodnotiť po dialýze a pri podozrení na presun tekutín doplniť objektívnejšie vyšetrenie.</p>
<h2>Dialýza a transplantácia: skupiny, ktoré v zozname chýbajú</h2>
<p>Ani jedna z desiatich tém sa netýka ľudí so zlyhaním obličiek. Pritom práve u nich môže obezita rozhodnúť o prístupe k transplantácii a chudnutie bez kontroly o strate svalovej hmoty.</p>
<p>Najväčší súbor tvorí americká kohorta 151 649 pacientov s diabetom 2. typu, ktorí začali dialýzu. Zmenu indexu telesnej hmotnosti bolo možné hodnotiť iba u 6 474 z nich. Používatelia agonistov GLP-1 schudli v priemere o 4,03&nbsp;kg, ostatní o 1,47&nbsp;kg. Užívanie súviselo s nižšou mortalitou (upravený pomer hazardov 0,77; 95&nbsp;% IS 0,70 až 0,85), s častejším zaradením na čakaciu listinu (1,66; 95&nbsp;% IS 1,28 až 2,13), ale aj s častejšou diabetickou retinopatiou (1,32; 95&nbsp;% IS 1,12 až 1,56) [22].</p>
<p>Úbytok približne štyroch kilogramov je podstatne menší než v registračných štúdiách. Zloženie stratenej hmotnosti táto práca neopisuje, takže nevieme, koľko z nej tvoril tuk, svaly a voda. Observačný dizajn navyše nedovoľuje pripísať nižšiu mortalitu samotnému lieku.</p>
<p>Európsky súhrn charakteristických vlastností semaglutidu 2,4&nbsp;mg (Wegovy) neodporúča liečbu pri eGFR pod 30&nbsp;ml/min/1,73 m² ani pri terminálnom zlyhaní obličiek [23]. Pri rozhodovaní pred transplantáciou preto treba osobitne uviesť cieľovú hmotnosť, kto liečbu vedie, ako sa bude sledovať výživa a čo sa stane s liečbou po operácii. Po transplantácii pripadá do úvahy aj vplyv vracania a hnačky na koncentráciu takrolimu.</p>
<h2>Koľko prínosu je za chudnutím</h2>
<p>Zoznam sa sústreďuje na problémy liečby, menej na otázku, čo pacient okrem nižšej hmotnosti získa. Sieťová metaanalýza v BMJ s 262 štúdiami a 99 791 účastníkmi zistila po roku najväčší úbytok pri tirzepatide (14,9&nbsp;% oproti samotnej úprave životného štýlu), ktorý však znížil najviac nielen tukovú hmotu (o 25,7&nbsp;%), ale aj beztukovú hmotu (o 8,3&nbsp;%) [24].</p>
<p>Nižšia celková mortalita bola doložená iba pri podkožnom semaglutide (pomer rizík 0,81; 95&nbsp;% IS 0,72 až 0,93), najmä vďaka štúdiám u ľudí s vysokým kardiovaskulárnym rizikom. Žiadny liek presvedčivo neznížil výskyt zlyhania obličiek a zlepšenie kvality života nedosiahlo vopred určenú klinicky významnú hranicu [24]. To nie je v rozpore so štúdiou FLOW, ktorá skúmala inú populáciu, pacientov s diabetom a CKD. Ukazuje to však, že väčší úbytok na váhe sa nedá zameniť za lepšiu ochranu orgánov.</p>
<h2>Raňajky, energia a miesto vpichu</h2>
<h3>Raňajky: najčítanejšia téma, najslabší dôkaz</h3>
<p>Devätnásť dospelých absolvovalo dve 28-dňové redukčné diéty, pri ktorých pripadlo 45&nbsp;% energie na ráno. Pri diéte s vyšším obsahom vlákniny schudli v priemere o 4,87&nbsp;kg, pri diéte s vyšším obsahom bielkovín o 3,87&nbsp;kg (p = 0,002). Bielkoviny lepšie tlmili chuť do jedla, vláknina zvýšila podiel baktérií považovaných za prospešné [25].</p>
<p>Diéta s vyšším obsahom bielkovín obsahovala 30&nbsp;% energie z bielkovín a najviac 15 g vlákniny na 2 000&nbsp;kcal [26]. Pri 2 000&nbsp;kcal by to bolo približne 150 g bielkovín denne (náš výpočet), čo je pre väčšinu pacientov s CKD bez dialýzy priveľa. Vláknina je pre nich rozumnejšou voľbou, pri sklone k hyperkaliémii s výberom zdrojov podľa obsahu a využiteľnosti draslíka.</p>
<h3>Počítanie energie</h3>
<p>Energetická bilancia platí, presné počítanie je však mimo laboratória ťažko uskutočniteľné a samo o sebe nestačí [1]. Pri CKD sa k množstvu energie pridáva sodík, fosfátové prísady, draslík a bielkoviny. Pacient, ktorý zje menej, ale prejde na priemyselne spracované potraviny, môže mať menej kalórií a viac fosfátov.</p>
<h3>Miesto vpichu</h3>
<p>Semaglutid dosahuje pri podaní do brucha, stehna a ramena porovnateľnú expozíciu [15]. Tvrdenia zo sociálnych sietí, že niektoré miesto pôsobí lepšie, oporu nemajú. Pri peritoneálnej dialýze je rozumné vyhnúť sa okoliu výstupu katétra a miesta vpichu striedať.</p>
<h2>Čo si odniesť do nefrologickej ambulancie</h2>
<ol>
<li><strong>Pred začatím pomenovať účel.</strong> Ochrana obličiek pri diabete a CKD je dlhodobý cieľ, ktorý sa dosiahnutím cieľovej hmotnosti nekončí.</li>
<li><strong>O trvaní hovoriť na začiatku.</strong> Pacient má vedieť, že po vysadení sa v priemere vracia väčšina úbytku.</li>
<li><strong>Merať funkciu, nielen kilogramy.</strong> Jednoduchý test sily zachytí problém, ktorý váha zakryje.</li>
<li><strong>Po veľkom schudnutí doplniť cystatín C.</strong> Pokles kreatinínu nemusí znamenať zlepšenie filtrácie.</li>
<li><strong>Prvú injekciu predviesť.</strong> Časť chýb vzniká práve pri nej.</li>
<li><strong>Pri predávkovaní chrániť objem, nie čistiť krv.</strong></li>
</ol>
<p>Tieto body sú klinickou interpretáciou. Konferencia KDIGO o obezite a CKD zaradila optimálnu dĺžku farmakoterapie, jej dlhodobú bezpečnosť a použitie v pokročilých štádiách CKD medzi priority výskumu [27], teda medzi otázky bez definitívnej odpovede.</p>
<h2>Obmedzenia prehľadu</h2>
<p>Výber tém určila čítanosť na jednom americkom portáli, nie systematická rešerš. Väčšina citovaných štúdií pacientov s pokročilou CKD a dialýzou nezahrnula alebo ich výsledky neuviedla osobitne. Pri niektorých prácach sme vychádzali z abstraktu. Údaje toxikologických centier závisia od dobrovoľných hlásení, takže nezachytia všetky prípady a nedovoľujú vypočítať riziko na jedného používateľa.</p>
<h2>Záver</h2>
<p>Najčítanejšie témy roka ukazujú, že liečba obezity sa presunula od otázky „funguje to?“ k otázkam „ako dlho, za akú cenu pre svaly a ako bezpečne?“. Pre nefrológa sú to známe otázky. Pri CKD na ne zatiaľ odpovedáme najmä podľa údajov ľudí so zdravšími obličkami, a preto má pravidelné sledovanie objemu, svalovej sily a filtrácie väčšiu váhu než akýkoľvek rebríček.</p>
<hr>
<p><em>Text je určený zdravotníckym pracovníkom a nenahrádza platný súhrn charakteristických vlastností lieku ani individuálne klinické rozhodnutie. Metaanalýzu o vysadení liečby sme čítali v plnom texte, ostatné štúdie v abstraktoch, správy Medscape v plnom znení. Stav k 25. decembru 2026.</em></p>
<h2>Literatúra</h2>
<ol>
<li><small><em>Medscape Medical News. Top 10 Obesity Stories of 2026 That Clinicians Read Most. December 2026. Východiskový sekundárny zdroj. <a href="https://www.medscape.com/viewarticle/top-10-obesity-stories-2026-clinicians-read-most-2026a1001d8g" target="_blank" rel="noopener noreferrer">Medscape</a></em></small></li>
<li><small><em>Sam West, Jadine Scragg, Paul Aveyard, Jason L Oke, Lia Willis, Stella J P Haffner, Heather Knight, Danni Wang, Sarah Morrow, Laura Heath, Susan A Jebb, Dimitrios A Koutoukidis. Weight regain after cessation of medication for weight management: systematic review and meta-analysis. BMJ. 2026, 392, e085304. <a href="https://doi.org/10.1136/bmj-2025-085304" target="_blank" rel="noopener noreferrer">DOI 10.1136/bmj-2025-085304</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41500720/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12776922/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://www.bmj.com/lookup/doi/10.1136/bmj-2025-085304" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Vlado Perkovic, Katherine R Tuttle, Peter Rossing, Kenneth W Mahaffey, Johannes F E Mann, George Bakris, Florian M M Baeres, Thomas Idorn, Heidrun Bosch-Traberg, Nanna Leonora Lausvig, Richard Pratley, FLOW Trial Committees and Investigators. Effects of Semaglutide on Chronic Kidney Disease in Patients with Type 2 Diabetes. N Engl J Med. 2024, 391(2), 109-121. <a href="https://doi.org/10.1056/NEJMoa2403347" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2403347</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38785209/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="http://www.nejm.org/doi/10.1056/NEJMoa2403347" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Louis J Aronne, Deborah B Horn, Carel W le Roux, Ariana M Chao, Wayne Ho, Bruno Halpern, Ryan Griffin, Cathy Xie, Elisa Gomez Valderas, Clare J Lee, Anderson Ribeiro, David M Hyman, Leonard Glass, Neena Xavier. Orforglipron for maintenance of body weight reduction: the double-blind, randomized phase 3b ATTAIN-MAINTAIN trial. Nat Med. 2026, 32(7), 2679-2687. <a href="https://doi.org/10.1038/s41591-026-04386-7" target="_blank" rel="noopener noreferrer">DOI 10.1038/s41591-026-04386-7</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42120723/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13375559/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://www.nature.com/articles/s41591-026-04386-7" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Medscape Medical News. Solutions Emerging for Post-GLP-1 Weight Regain. 2026. Sekundárny zdroj. <a href="https://www.medscape.com/viewarticle/solutions-emerging-post-glp-1-weight-regain-2026a1000ine" target="_blank" rel="noopener noreferrer">Medscape</a></em></small></li>
<li><small><em>John A Batsis, Alessandro Gavras, Danae C Gross, C Ray Cheever, Bruna R Da Silva, Luiz Fernando Meira Filho, Emily P Jones, Dakota Batchek, Simone Khandpekar, Rohan Patel, Bilal Awkal, Annamarie Pape, Marianne Bahna, Mauro Zamboni, Carla M Prado. Effect of Incretin-Based and Nonpharmacologic Weight Loss on Body Composition : A Systematic Review. Ann Intern Med. 2026, 179(7), 996-1013. <a href="https://doi.org/10.7326/ANNALS-25-00478" target="_blank" rel="noopener noreferrer">DOI 10.7326/ANNALS-25-00478</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41996180/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.acpjournals.org/doi/10.7326/ANNALS-25-00478" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>American Diabetes Association Professional Practice Committee for Diabetes. 11. Chronic Kidney Disease and Risk Management: Standards of Care in Diabetes-2027. Diabetes care. 2027, 50(Supplement_1), S279-S295. <a href="https://doi.org/10.2337/dc27-S011" target="_blank" rel="noopener noreferrer">DOI 10.2337/dc27-S011</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43182996/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13875158/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://diabetesjournals.org/care/article/50/Supplement_1/S279/173021/11-Chronic-Kidney-Disease-and-Risk-Management" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Kidney Disease: Improving Global Outcomes (KDIGO) CKD Work Group. KDIGO 2024 Clinical Practice Guideline for the Evaluation and Management of Chronic Kidney Disease. Kidney Int. 2024, 105(4S), S117-S314. <a href="https://doi.org/10.1016/j.kint.2023.10.018" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2023.10.018</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38490803/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253823007664" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Hiddo J L Heerspink, Daniël H van Raalte, Petter Bjornstad, Mathijs C Bunck, Peikun Wu, Ilke Tunali, Zvonko Milicevic, Lisette Koeneman. Rationale, design and baseline characteristics of the TRANSCEND-CKD trial of retatrutide in patients with chronic kidney disease. Nephrol Dial Transplant. 2026, 41(6), 1058-1068. <a href="https://doi.org/10.1093/ndt/gfaf230" target="_blank" rel="noopener noreferrer">DOI 10.1093/ndt/gfaf230</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41160422/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13218929/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://academic.oup.com/ndt/article/41/6/1058/8305911" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Marilynn Larkin. GLP-1 Overdoses on the Rise: Cause for Concern? Medscape, 2026. Sekundárny zdroj. <a href="https://www.medscape.com/viewarticle/glp-1-overdoses-rise-cause-concern-2026a1000dob" target="_blank" rel="noopener noreferrer">Medscape</a></em></small></li>
<li><small><em>Raymond Y Ho, Hsiaoting Regelman, Anita Ma, Shu Yi Lee, Saveena Sandhu, Sarah Shapiro, Justin Lewis, Ben Tsutaoka, Dorie E Apollonio. Changes in Glucagon-Like Peptide-1 Receptor Agonist (GLP-1 RA) Exposures Following Recent Demand for Weight Management: A Retrospective Review of California Poison Control System Data. J Pharm Technol. 2025, 41(4), 165-173. <a href="https://doi.org/10.1177/87551225251332212" target="_blank" rel="noopener noreferrer">DOI 10.1177/87551225251332212</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40371098/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12069307/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://journals.sagepub.com/doi/10.1177/87551225251332212" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Stacy Marshall, Erin Ryan, Jessica Rivera, Lindy Reynolds, Suhkshant Atti. GLP-1 Receptor Agonist Exposures Are Increasingly Common and Generally Associated with Mild Symptoms: A Single Poison Center Experience. J Med Toxicol. 2024, 20(3), 278-285. <a href="https://doi.org/10.1007/s13181-024-01008-x" target="_blank" rel="noopener noreferrer">DOI 10.1007/s13181-024-01008-x</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/38861153/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC11288212/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://link.springer.com/10.1007/s13181-024-01008-x" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Hayley T Gartner, Reeves E Simmons, Herbert Z Wan, Dawn R Sollee, Sophia Sheikh. Clinical Outcomes of Glucagon-Like Peptide-1 Receptor Agonist (GLP-1 RA) and Glucagon-Like Peptide-1/Glucose-Dependent Insulinotropic Polypeptide Receptor Agonist (GLP-1/GIP RA) Exposures Presenting to the Emergency Department. Ann Pharmacother. 2025, 59(12), 1057-1068. <a href="https://doi.org/10.1177/10600280251334642" target="_blank" rel="noopener noreferrer">DOI 10.1177/10600280251334642</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40269635/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://journals.sagepub.com/doi/10.1177/10600280251334642" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Karen Muschler, Rachael Muschalek, Christopher Hoyte. Characterization of glucagon-like peptide-1 (GLP-1) agonist exposures reported to a single United States poison center. Clin Toxicol (Phila). 2025, 63(2), 133-136. <a href="https://doi.org/10.1080/15563650.2024.2444642" target="_blank" rel="noopener noreferrer">DOI 10.1080/15563650.2024.2444642</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/39803696/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.tandfonline.com/doi/full/10.1080/15563650.2024.2444642" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>U.S. Food and Drug Administration. GLEMWAY (semaglutide and cagrilintide) injection, for subcutaneous use. Prescribing information. Revidované v decembri 2026. <a href="https://www.accessdata.fda.gov/drugsatfda_docs/label/2026/220573Orig1s000lbl.pdf" target="_blank" rel="noopener noreferrer">FDA, PDF</a></em></small></li>
<li><small><em>Mehmet Can Girgin, Furkan Altas, Neslihan Kaytuoglu, Behnan Gulunay, Pinar Vargun, Sennaz Sahin, Fırat Kaya, Resad Beyoglu, Sezin Bozkurt, Mehmet Unaldi, Ozgur Karcioglu. Recognition and management of semaglutide overdose and intoxication: a narrative review for clinicians. Daru. 2026, 35(1), 9. <a href="https://doi.org/10.1007/s40199-026-00673-3" target="_blank" rel="noopener noreferrer">DOI 10.1007/s40199-026-00673-3</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/43064885/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13788122/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://link.springer.com/article/10.1007/s40199-026-00673-3" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Národné toxikologické informačné centrum, Bratislava. <a href="https://www.ntic.sk/" target="_blank" rel="noopener noreferrer">NTIC</a></em></small></li>
<li><small><em>Ania M Jastreboff, Lee M Kaplan, Melanie J Davies, John P H Wilding, Nadia N Ahmad, Megan Murray, Yu Du, Nune Makarova, Kathryn Giblin, Nanette C Schloot, Yan Wang, TRIUMPH-1 Investigators. Retatrutide, a Triple Hormone Receptor Agonist, for Treatment of Obesity. N Engl J Med. 2026, 395(18), 1781-1793. <a href="https://doi.org/10.1056/NEJMoa2604169" target="_blank" rel="noopener noreferrer">DOI 10.1056/NEJMoa2604169</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42814954/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="http://www.nejm.org/doi/10.1056/NEJMoa2604169" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Virginia Bellido, Carel W le Roux, Elif I Ekinci, Petter Bjornstad, Juan P Frias, Kathryn Giblin, Sarah Eyde, So Young Park, João Ferro, Caroline Johnson, Amanda Taylor. Retatrutide in adults with obesity and type 2 diabetes (TRIUMPH-2): a double-blind, parallel-group, randomised, placebo-controlled, phase 3 trial. Lancet. 2026, 408(10563), 1455-1472. <a href="https://doi.org/10.1016/S0140-6736(26)01861-1" target="_blank" rel="noopener noreferrer">DOI 10.1016/S0140-6736(26)01861-1</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42810372/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0140673626018611" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Hiddo J L Heerspink, Zeqing Lu, Yu Du, Kevin L Duffin, Tamer Coskun, Axel Haupt, Mark L Hartman. The Effect of Retatrutide on Kidney Parameters in Participants With Type 2 Diabetes Mellitus and/or Obesity. Kidney Int Rep. 2025, 10(6), 1980-1992. <a href="https://doi.org/10.1016/j.ekir.2025.03.049" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.ekir.2025.03.049</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40630318/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12231004/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S2468024925001925" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Miao Yu, Libin Yao, Sanjeev Shahi, Yingqianxi Xu, Meizi Li, Qingtong Zheng, Di Ma, Qi Zhang, Dan Wang, Yang Wu, Xiao Zhou, Haitao Ge, Chunfeng Hu, Yanjia Deng, Kai Liu. Association of Body Fat Distribution Patterns at MRI with Brain Structure, Cognition, and Neurologic Diseases. Radiology. 2026, 318(1), e252610. <a href="https://doi.org/10.1148/radiol.252610" target="_blank" rel="noopener noreferrer">DOI 10.1148/radiol.252610</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41591246/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="http://pubs.rsna.org/doi/10.1148/radiol.252610" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Babak J Orandi, Yusi Chen, Yiting Li, David Charytan, Krista L Lentine, Brian P Lee, Nicole Ali, Mario P DeMarco, Michael A Weintraub, Sunjae Bae, Bonnie E Lonze, Christine J Ren-Fielding, Holly Lofton, Akash Gujral, Dorry L Segev, Mara McAdams-DeMarco. GLP-1 Receptor Agonist Outcomes, Safety, and Body Mass Index Change in a National Cohort of Patients on Dialysis. Clin J Am Soc Nephrol. 2025, 20(8), 1100-1110. <a href="https://doi.org/10.2215/CJN.0000000750" target="_blank" rel="noopener noreferrer">DOI 10.2215/CJN.0000000750</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/40526425/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12342107/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://www.ovid.com/10.2215/CJN.0000000750" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>European Medicines Agency. Wegovy (semaglutide): súhrn charakteristických vlastností lieku, časti 4.2, 4.4, 4.8 a 5.2. <a href="https://www.ema.europa.eu/en/documents/product-information/wegovy-epar-product-information_en.pdf" target="_blank" rel="noopener noreferrer">EMA, PDF</a></em></small></li>
<li><small><em>Kailei Nong, Qingyang Shi, Xinran Xie, Yang Wang, Arnav Agarwal, Gordon H Guyatt, Haojie Zhang, Yiyuan Gao, Kamlesh Khunti, Carel W Le Roux, Indah S Widyahening, Qinlin Fan, Tianyou Liu, Yunhe Mao, Ivan D Florez, Heyue Du, Xiaohui Pan, Xinyu Zou, Chaoyang Wang, Xiaodong Sun, Jing Li, Qiukui Hao, Qingyi Jia, Feng Sun, Zhiming Zhu, Thomas Agoritsas, Haoming Tian, Per Olav Vandvik, Sheyu Li. Comparative effects of drugs for adults with overweight or obesity: systematic review and network meta-analysis. BMJ. 2026, 394, e372161. <a href="https://doi.org/10.1136/bmj-2026-372161" target="_blank" rel="noopener noreferrer">DOI 10.1136/bmj-2026-372161</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/42419792/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://www.bmj.com/lookup/doi/10.1136/bmj-2026-372161" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Claire Fyfe, Gillian Donachie, Petra Louis, Graham W Horgan, Claus Mayer, Leonie Ruddick-Collins, Freda Farquharson, Alan W Walker, Alexandra M Johnstone. Big breakfast diet composition impacts on appetite control and gut health: a randomised weight loss trial in adults with overweight or obesity. Br J Nutr. 2026, 135(11), 1-15. <a href="https://doi.org/10.1017/S000711452610645X" target="_blank" rel="noopener noreferrer">DOI 10.1017/S000711452610645X</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41667211/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13423525/" target="_blank" rel="noopener noreferrer">Plný text (PMC)</a> · <a href="https://www.cambridge.org/core/product/identifier/S000711452610645X/type/journal_article" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
<li><small><em>Marilynn Larkin. Big Breakfast Alters Appetite, Gut Health. Medscape, 2026. Sekundárny zdroj. <a href="https://www.medscape.com/viewarticle/big-breakfast-alters-appetite-gut-health-2026a100066k" target="_blank" rel="noopener noreferrer">Medscape</a></em></small></li>
<li><small><em>Susan L Furth, Helen M Colhoun, Mehmet Kanbay, Aleksandra Kukla, Lee-Ling Lim, Helen L MacLaughlin, Sankar D Navaneethan, Rukshana Shroff, Peter Stenvinkel, Michael Cheung, Jennifer M King, Morgan E Grams, Michel Jadoul, Peter Rossing, Conference Participants. The relationship between obesity and chronic kidney disease: conclusions from a Kidney Disease: Improving Global Outcomes (KDIGO) Controversies Conference. Kidney Int. 2026, 109(3), 442-464. <a href="https://doi.org/10.1016/j.kint.2025.09.019" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2025.09.019</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41176308/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253825007744" target="_blank" rel="noopener noreferrer">Vydavateľ</a></em></small></li>
</ol>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=po-glp1-liecbe-udrzanie-hmotnosti">Po liečbe GLP-1: ktoré postupy pomáhajú udržať nižšiu hmotnosť?</a></li>
<li><a href="article.php?slug=glp1-obezita-vysadenie-dlhodoba-liecba-nefrologicky-pohlad">Liečba obezity agonistami GLP-1: vysadenie, udržiavacia stratégia a nefrologický pohľad</a></li>
<li><a href="article.php?slug=semaglutid-chudnutie-egfr-kreatinin-cystatin-c">Pacient schudol pri liečbe semaglutidom: môžeme dôverovať jeho eGFR?</a></li>
<li><a href="article.php?slug=retatrutid-expanded-access-lekar-pacient-bariery">Retatrutid a „pitting the physician against the patient“: bariéry procesu expanded access v praxi a význam pre nefrológiu</a></li>
<li><a href="article.php?slug=kagrilintid-semaglutid-schvalenie-fda-obezita-ckd">Semaglutid s kagrilintidom na liečbu obezity: čo schválenie FDA znamená pre pacienta s CKD</a></li>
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
    'log_prefix' => 'add_liecba-obezity-2026-vysadenie-svalstvo-predavkovanie-ckd_article',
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
