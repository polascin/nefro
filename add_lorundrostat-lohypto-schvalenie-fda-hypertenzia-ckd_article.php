<?php

/**
 * Odborný článok: schválenie lorundrostatu (Lohypto) FDA, 21. 12. 2026.
 * Východisko: Medscape Medical News; údaje overené v texte schválenom FDA
 * a v primárnych publikáciách (Launch-HTN, Advance-HTN, Explore-CKD).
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
    'title'        => 'Lorundrostat schválený v USA: účinný na krvný tlak, bez dôkazu ochrany obličiek',
    'slug'         => 'lorundrostat-lohypto-schvalenie-fda-hypertenzia-ckd',
    'author'       => 'MUDr. Ľubomír Polaščín',
    'published_at' => '2026-12-25 10:40:54',
    'is_top'       => 0,
    'excerpt'      => 'FDA schválil lorundrostat (Lohypto) na nedostatočne kontrolovanú hypertenziu. Tlak znížil o 8,9 mm Hg viac ako placebo. Pri CKD platí nižšia dávka, hrozí hyperkaliémia a dôkaz spomalenia choroby obličiek chýba.',
    'content'      => <<<'HTML'
<p class="article-dek"><em>Americký úrad FDA schválil lorundrostat (Lohypto) na liečbu nedostatočne kontrolovanej hypertenzie. Tlak znižuje presvedčivo. Pre nefrológa je však dôležitejšie to, čo sa do krátkej správy nezmestilo: nižšia dávka pri chronickej chorobe obličiek, hyperkaliémia približne u každého šiesteho až siedmeho takého pacienta s albuminúriou, pokles filtrácie, ktorý kreatinín nadhodnocuje, a zastavená štúdia s iným liekom rovnakej skupiny.</em></p>

<p>Lorundrostat 50&nbsp;mg raz denne znížil v štúdii Launch-HTN systolický krvný tlak po šiestich týždňoch o 8,9&nbsp;mm Hg viac ako placebo (95&nbsp;% interval spoľahlivosti, IS, 4,6 až 13,2&nbsp;mm Hg) <a href="#odborny-zdroj-1">[1]</a>. Na tomto výsledku stojí rozhodnutie amerického Úradu pre potraviny a lieky (FDA), ktoré výrobca oznámil 21.&nbsp;decembra 2026 a o ktorom informoval aj Medscape <a href="#odborny-zdroj-2">[2]</a> <a href="#odborny-zdroj-3">[3]</a>. Liek je určený dospelým, ktorých hypertenziu nestačia kontrolovať iné lieky, a podáva sa v kombinácii s nimi. V USA má byť dostupný začiatkom januára 2027.</p>

<p>Dôkaz sa týka krvného tlaku. Informácia o lieku schválená FDA (prescribing information, ďalej schválený text) výslovne uvádza, že neexistuje kontrolovaná štúdia, ktorá by preukázala zníženie rizika kardiovaskulárnych príhod lorundrostatom <a href="#odborny-zdroj-1">[1]</a>. Rovnako chýba štúdia, ktorá by preukázala spomalenie chronickej choroby obličiek (CKD). Na tomto rozdiele záleží o to viac, že v septembri 2026 bola pre nepravdepodobný prínos zastavená veľká obličková štúdia s príbuzným liekom.</p>

<figure><a href="img/lorundrostat-lohypto-schvalenie-fda-hypertenzia-ckd.webp" target="_blank" rel="noopener noreferrer"><img src="img/lorundrostat-lohypto-schvalenie-fda-hypertenzia-ckd.webp" alt="Oblička s nadobličkou na hornom póle, z kôry nadobličky vychádza riednuci prúd jantárových častíc znázorňujúcich aldosterón, ktorého zdroj tlmí modrozelené svetlo" width="1600" height="1000" loading="lazy" decoding="async"></a><figcaption>Ilustračná scéna, nie snímka pacienta ani výrobku. Lorundrostat tlmí tvorbu aldosterónu priamo v kôre nadobličky.</figcaption></figure>

<h2>Prečo zasahovať do tvorby aldosterónu</h2>

<p>Aldosterón zadržiava sodík a vodu, zvyšuje vylučovanie draslíka a podporuje zápal a fibrózu v cievach, srdci a obličkách. Pri liečbe inhibítorom angiotenzín konvertujúceho enzýmu (ACE) alebo sartanom sa jeho tvorba nemusí potlačiť natrvalo. Únik aldosterónu spod blokády sa opisuje približne u 30 až 40&nbsp;% pacientov <a href="#odborny-zdroj-4">[4]</a>. Jeho sekréciu totiž riadi aj koncentrácia draslíka, nielen angiotenzín&nbsp;II.</p>

<p>Antagonisty mineralokortikoidových receptorov, teda spironolaktón, eplerenón a finerenón, blokujú miesto účinku. Inhibítory aldosterónsyntázy zasahujú o krok skôr: tlmia enzým CYP11B2, ktorý v kôre nadobličiek dokončuje syntézu aldosterónu. Prekážkou vývoja bola dlho podobnosť s enzýmom CYP11B1, potrebným na tvorbu kortizolu. Lorundrostat je voči CYP11B2 vysoko selektívny. Dávka 50&nbsp;mg znižuje plazmatický aldosterón v priebehu dávkovacieho intervalu v priemere o 55 až 81&nbsp;%, dávka 25&nbsp;mg o 45 až 70&nbsp;% <a href="#odborny-zdroj-1">[1]</a>. V štúdii Launch-HTN nemal ani jeden pacient liečený lorundrostatom nedostatok glukokortikoidov potvrdený stimulačným testom <a href="#odborny-zdroj-5">[5]</a>.</p>

<p>Z mechanizmu vyplýva jedna výhoda a jedno obmedzenie. Nejde o steroidný blokátor receptora, preto sa neočakáva gynekomastia ani poruchy cyklu, ktoré poznáme pri spironolaktóne. Riziko hyperkaliémie však zostáva. Menej aldosterónu znamená menej vylúčeného draslíka bez ohľadu na to, či sa zablokuje receptor alebo syntéza.</p>

<h2>Na akých štúdiách schválenie stojí</h2>

<p>Štúdia fázy&nbsp;II Target-HTN s 200 účastníkmi pomohla vybrať dávku. U pacientov s potlačenou aktivitou renínu znížila dávka 50&nbsp;mg systolický tlak oproti placebu o 9,6&nbsp;mm Hg a dávka 100&nbsp;mg o 7,8&nbsp;mm Hg, vyššia dávka teda ďalší účinok nepriniesla <a href="#odborny-zdroj-6">[6]</a>. Schválenie sa opiera o tri nadväzujúce štúdie, ktoré sa líšia aj vstupnou odhadovanou glomerulovou filtráciou (eGFR).</p>

<div class="table-responsive" role="region" aria-label="Štúdie, o ktoré sa opiera schválenie lorundrostatu" tabindex="0">
  <table>
    <thead>
      <tr>
        <th scope="col">Štúdia</th>
        <th scope="col">Pacienti</th>
        <th scope="col">Porovnanie a trvanie</th>
        <th scope="col">Rozdiel systolického tlaku oproti placebu</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <th scope="row">Launch-HTN, fáza&nbsp;III</th>
        <td>1&nbsp;083 pacientov užívajúcich 2 až 5 antihypertenzív, priemerná eGFR 91&nbsp;ml/min/1,73&nbsp;m²</td>
        <td>50&nbsp;mg, 50&nbsp;mg s možným zvýšením na 100&nbsp;mg alebo placebo, 12 týždňov</td>
        <td>V ambulancii v 6. týždni −8,9&nbsp;mm Hg (95&nbsp;% IS −13,2 až −4,6)</td>
      </tr>
      <tr>
        <th scope="row">Advance-HTN, fáza&nbsp;II</th>
        <td>285 pacientov po trojtýždňovej štandardizovanej liečbe, priemerná eGFR 76&nbsp;ml/min/1,73&nbsp;m²</td>
        <td>Rovnaké tri skupiny, 12 týždňov</td>
        <td>24-hodinový priemer v 12. týždni −7,9&nbsp;mm Hg (97,5&nbsp;% IS −13,3 až −2,6) pri dávke 50&nbsp;mg</td>
      </tr>
      <tr>
        <th scope="row">Explore-CKD, fáza&nbsp;II</th>
        <td>59 pacientov s CKD a albuminúriou, liečených blokátorom systému renín-angiotenzín a inhibítorom SGLT2</td>
        <td>25&nbsp;mg alebo placebo, skrížené usporiadanie, 4 týždne v každom období</td>
        <td>V ambulancii v 4. týždni −7,5&nbsp;mm Hg (95&nbsp;% IS −12,3 až −2,7)</td>
      </tr>
    </tbody>
  </table>
</div>

<p><small>Zdroje: schválený text FDA a publikované práce <a href="#odborny-zdroj-1">[1]</a> <a href="#odborny-zdroj-5">[5]</a> <a href="#odborny-zdroj-7">[7]</a> <a href="#odborny-zdroj-8">[8]</a>. SGLT2 je sodíkovo-glukózový kotransportér 2.</small></p>

<h3>Launch-HTN: účinok v bežnej ambulantnej liečbe</h3>

<p>Pacienti mali vstupný tlak v priemere 148/87&nbsp;mm Hg, 60&nbsp;% z nich užívalo tri alebo viac antihypertenzív a takmer všetci diuretikum <a href="#odborny-zdroj-1">[1]</a>. V šiestom týždni klesol systolický tlak o 16,8&nbsp;mm Hg po lorundrostate a o 7,9&nbsp;mm Hg po placebe. Takmer polovica poklesu v liečenej skupine sa teda objavila aj bez účinnej látky. Hodnotu pod 130&nbsp;mm Hg dosiahlo 44,1&nbsp;% pacientov oproti 24,1&nbsp;% <a href="#odborny-zdroj-5">[5]</a>.</p>

<p>Často citovaný rozdiel 11,6&nbsp;mm Hg pochádza z dvanásteho týždňa. Tento ukazovateľ bol vopred určený, ale prieskumný a bez korekcie na viacnásobné testovanie <a href="#odborny-zdroj-1">[1]</a>. Na opis potvrdeného účinku je preto vhodnejšia hodnota 8,9&nbsp;mm Hg. Zvýšenie dávky na 100&nbsp;mg u pacientov, ktorí nedosiahli cieľ, neprinieslo ďalší úžitok <a href="#odborny-zdroj-5">[5]</a>. Schválené sú tablety s obsahom 25 a 50&nbsp;mg.</p>

<p>Medzi zdrojmi je drobný rozdiel. Časopis JAMA uvádza pre primárny ukazovateľ −9,1&nbsp;mm Hg (95&nbsp;% IS −13,3 až −4,9), schválený text −8,9&nbsp;mm Hg <a href="#odborny-zdroj-5">[5]</a> <a href="#odborny-zdroj-1">[1]</a>. Na závere to nič nemení. Oprava, ktorú JAMA uverejnila vo februári 2026, sa týkala iba mena v prílohe.</p>

<h3>Advance-HTN: účinok potvrdený počas 24 hodín</h3>

<p>Advance-HTN odpovedá na námietku, že meranie v ambulancii účinok skresľuje. Pacienti najprv prešli na štandardizovanú kombináciu dvoch alebo troch liekov a zaradili sa iba tí, ktorým zostal 24-hodinový priemer aspoň 130/80&nbsp;mm Hg. Rozdiel oproti placebu bol 7,9&nbsp;mm Hg <a href="#odborny-zdroj-7">[7]</a>. Daňou za dôkladnejšiu základnú liečbu bola vyššia kaliémia: hodnotu nad 6,0&nbsp;mmol/l malo 5&nbsp;% pacientov so stálou dávkou 50&nbsp;mg, 7&nbsp;% pacientov v skupine s úpravou dávky a nikto v skupine s placebom. Autori Launch-HTN rozdiel medzi štúdiami spájajú aj s vysokou dávkou sartanu, ktorá bola súčasťou štandardizovanej liečby <a href="#odborny-zdroj-5">[5]</a>.</p>

<h2>Chronická choroba obličiek: čo naozaj vieme</h2>

<p>Údaje o pacientoch s CKD pochádzajú z dvoch malých súborov. Ich rozsah treba poznať skôr, než sa začne hovoriť o ochrane obličiek.</p>

<h3>Explore-CKD: 59 pacientov a štyri týždne</h3>

<p>Účastníci mali priemerný vek 64,6 roka, 76&nbsp;% z nich diabetes 2.&nbsp;typu, eGFR podľa cystatínu&nbsp;C v priemere 43&nbsp;ml/min/1,73&nbsp;m² a geometrický priemer pomeru albumínu ku kreatinínu v moči (UACR) 517&nbsp;mg/g, teda približne 58&nbsp;mg/mmol. Lorundrostat 25&nbsp;mg pridaný k blokátoru systému renín-angiotenzín a k inhibítoru SGLT2 znížil systolický tlak o 7,5&nbsp;mm Hg a UACR o 25,6&nbsp;% oproti placebu (95&nbsp;% IS 11,2 až 37,7&nbsp;%) <a href="#odborny-zdroj-8">[8]</a>.</p>

<p>FDA uvádza z tej istej štúdie o niečo menší rozdiel tlaku, 6,9&nbsp;mm Hg (95&nbsp;% IS 1,9 až 11,9), vypočítaný u 57 pacientov <a href="#odborny-zdroj-1">[1]</a>. Dôležitejší je bezpečnostný údaj, ktorý v abstrakte publikácie nenájdeme v plnom znení. Autori píšu o akútnom poškodení obličiek ako o dôvode ukončenia liečby. Schválený text dopĺňa, že u jedného pacienta išlo o závažné akútne poškodenie obličiek vyžadujúce dialýzu <a href="#odborny-zdroj-1">[1]</a> <a href="#odborny-zdroj-8">[8]</a>. Jeden prípad pri 58 liečených nedovoľuje odhadnúť riziko. Ukazuje však, že rezerva takého pacienta je malá.</p>

<h3>Podskupina s CKD v štúdii Launch-HTN</h3>

<p>Analýza predstavená na kongrese Americkej nefrologickej spoločnosti (ASN) v októbri 2026 zahŕňala pacientov s eGFR pod 60&nbsp;ml/min/1,73&nbsp;m² alebo s UACR aspoň 30&nbsp;mg/g. Ide o kongresový abstrakt, nie o recenzovanú publikáciu. Rozdiel systolického tlaku oproti placebu bol v 12.&nbsp;týždni 9,6&nbsp;mm Hg u pacientov s CKD a 12,2&nbsp;mm Hg u pacientov bez nej. U pacientov so vstupnou albuminúriou klesol UACR o 52,2&nbsp;% viac ako po placebe (95&nbsp;% IS 36,6 až 64,0&nbsp;%). Potvrdený draslík nad 6,0&nbsp;mmol/l mali traja pacienti s CKD liečení lorundrostatom (2,4&nbsp;%) a nikto z pacientov bez CKD <a href="#odborny-zdroj-9">[9]</a>.</p>

<p>Zloženie tejto podskupiny je pre nefrológa poučné. Zo 192 pacientov s CKD malo 88 štádium&nbsp;1 a 56 štádium&nbsp;2. V štádiu&nbsp;3 ich bolo 48, z toho len päť v štádiu 3b. Inhibítor SGLT2 užívalo 9,4&nbsp;% <a href="#odborny-zdroj-10">[10]</a>. Výsledok preto hovorí najmä o pacientoch s albuminúriou a zachovanou filtráciou. Pri eGFR 30 až 44&nbsp;ml/min/1,73&nbsp;m² sa použitie opiera prevažne o tretinu účastníkov Explore-CKD, čo je približne dvadsať ľudí sledovaných štyri týždne.</p>

<p>Metaanalýza piatich randomizovaných štúdií s tromi inhibítormi aldosterónsyntázy (1&nbsp;148 pacientov s CKD) dospela k podobnému obrazu: systolický tlak nižší o 7,9&nbsp;mm Hg, UACR nižší o 31,7&nbsp;% a eGFR nižšia o 2,05&nbsp;ml/min/1,73&nbsp;m² oproti placebu <a href="#odborny-zdroj-11">[11]</a>. Všetko sú to náhradné ukazovatele.</p>

<h2>Varovný signál: zastavená štúdia EASi-KIDNEY</h2>

<p>Pokles albuminúrie sa zvykne považovať za prísľub ochrany obličiek. Vicadrostat, príbuzný inhibítor aldosterónsyntázy, tento prísľub vo fáze&nbsp;II spĺňal. V dávke 10&nbsp;mg znížil UACR o 39&nbsp;%, kým placebo o 3&nbsp;%, a účinok pretrval aj pri súbežnom empagliflozíne <a href="#odborny-zdroj-12">[12]</a>. Nasledovala veľká štúdia EASi-KIDNEY, ktorá porovnávala vicadrostat pridaný k empagliflozínu so samotným empagliflozínom.</p>

<p>V septembri 2026 ju zadávateľ na odporúčanie nezávislej komisie pre monitorovanie údajov ukončil. Priebežné údaje nedávali reálnu nádej na klinický prínos v primárnom zloženom ukazovateli, ktorý zahŕňal progresiu CKD, hospitalizáciu pre srdcové zlyhávanie a kardiovaskulárnu smrť. Podľa zadávateľa nebol dôvodom nový bezpečnostný problém <a href="#odborny-zdroj-4">[4]</a> <a href="#odborny-zdroj-13">[13]</a>. Podľa registra bolo zaradených 8&nbsp;371 účastníkov <a href="#odborny-zdroj-14">[14]</a>. Úplné výsledky zatiaľ nie sú publikované.</p>

<p>Preniesť tento výsledok na lorundrostat priamo nemožno. Ide o inú molekulu a účastníkov nevyberali pre nekontrolovanú hypertenziu. Prehliadnuť ho však tiež nemožno. Oslabuje úvahu, že pokles UACR o štvrtinu či polovicu po pridaní inhibítora aldosterónsyntázy bude znamenať menej dialýz. V čase písania článku nie je známa ani prebiehajúca štúdia fázy&nbsp;III, ktorá by u lorundrostatu hodnotila obličkové príhody u pacientov s CKD <a href="#odborny-zdroj-4">[4]</a>. Pri baxdrostate také štúdie prebiehajú, vždy v kombinácii s dapagliflozínom. Jedna sleduje progresiu CKD a primárne dokončenie má plánované na február 2028, druhá obličkové príhody a kardiovaskulárnu mortalitu s termínom v decembri 2029 <a href="#odborny-zdroj-15">[15]</a> <a href="#odborny-zdroj-16">[16]</a>.</p>

<h2>Bezpečnosť: čísla závisia od definície</h2>

<p>Údaj o výskyte hyperkaliémie sa pri tej istej štúdii pohybuje od jedného do ôsmich percent. Nejde o chybu. Každý zdroj počíta niečo iné.</p>

<div class="table-responsive" role="region" aria-label="Hyperkaliémia pri lorundrostate podľa použitej definície" tabindex="0">
  <table>
    <thead>
      <tr>
        <th scope="col">Definícia</th>
        <th scope="col">Lorundrostat</th>
        <th scope="col">Placebo</th>
      </tr>
    </thead>
    <tbody>
      <tr><th scope="row">Launch-HTN, 50&nbsp;mg: hlásená nežiaduca udalosť <a href="#odborny-zdroj-1">[1]</a></th><td>6,5&nbsp;%</td><td>1,1&nbsp;%</td></tr>
      <tr><th scope="row">Launch-HTN, 50&nbsp;mg: draslík nad 5,5&nbsp;mmol/l <a href="#odborny-zdroj-1">[1]</a></th><td>8,2&nbsp;%</td><td>1,9&nbsp;%</td></tr>
      <tr><th scope="row">Launch-HTN, 50&nbsp;mg: udalosť, ktorá si vyžiadala zásah do liečby <a href="#odborny-zdroj-5">[5]</a></th><td>2,0&nbsp;%</td><td>0,4&nbsp;%</td></tr>
      <tr><th scope="row">Launch-HTN, 50&nbsp;mg: draslík nad 6,0&nbsp;mmol/l <a href="#odborny-zdroj-5">[5]</a></th><td>1,1&nbsp;%</td><td>0,7&nbsp;%</td></tr>
      <tr><th scope="row">Explore-CKD, 25&nbsp;mg: hlásená nežiaduca udalosť <a href="#odborny-zdroj-1">[1]</a></th><td>15,5&nbsp;%</td><td>3,5&nbsp;%</td></tr>
      <tr><th scope="row">Explore-CKD, 25&nbsp;mg: draslík nad 5,5&nbsp;mmol/l <a href="#odborny-zdroj-1">[1]</a></th><td>17,2&nbsp;%</td><td>3,5&nbsp;%</td></tr>
    </tbody>
  </table>
</div>

<p>Pri CKD bola hyperkaliémia častejšia aj napriek polovičnej dávke a povinnému inhibítoru SGLT2, a to už počas štyroch týždňov. Výrazne sa prejavil aj vek. V štúdii Launch-HTN sa hyperkaliémia vyskytla u 7&nbsp;% liečených vo veku 65 až 74 rokov a u 21&nbsp;% liečených vo veku od 75 rokov (11 z 53 pacientov), v skupine s placebom v týchto vekových kategóriách ani raz <a href="#odborny-zdroj-1">[1]</a>.</p>

<p>Druhým rizikom je hyponatriémia, na ktorú sa pri tejto liekovej skupine ľahko zabudne. V Launch-HTN ju hlásili u 15,6&nbsp;% liečených a u 8,1&nbsp;% pacientov s placebom, sodík pod 130&nbsp;mmol/l malo 2,4&nbsp;% oproti 1,1&nbsp;% <a href="#odborny-zdroj-1">[1]</a>. Takmer všetci užívali tiazidové alebo tiazidom podobné diuretikum, takže v praxi pôjde o rovnakú kombináciu. Hypotenzia sa vyskytla u 12,1&nbsp;% liečených oproti 4,8&nbsp;%. Liečbu pre nežiaducu udalosť trvalo ukončilo 2,6&nbsp;% oproti 1,9&nbsp;% <a href="#odborny-zdroj-1">[1]</a>.</p>

<h2>Pokles eGFR: kreatinín ho nadhodnocuje</h2>

<p>Zhoršenie funkcie obličiek je v schválenom texte najčastejšou nežiaducou reakciou: 19,1&nbsp;% oproti 4,1&nbsp;% po placebe. Kreatinínová eGFR klesla v 12.&nbsp;týždni o 8,0&nbsp;ml/min/1,73&nbsp;m² viac ako po placebe, pokles sa približne v ôsmom týždni ustálil a po vysadení sa filtrácia zvýšila <a href="#odborny-zdroj-1">[1]</a>. To zodpovedá hemodynamickému účinku, aký poznáme z blokády systému renín-angiotenzín a z inhibítorov SGLT2.</p>

<p>Lorundrostat má však ešte jednu vlastnosť. Tlmí transportér MATE1, ktorým sa kreatinín vylučuje v proximálnom tubule. Kreatinín v sére potom stúpa aj bez zmeny filtrácie. Autori Launch-HTN preto filtráciu odhadovali aj podľa cystatínu&nbsp;C. Pri kreatiníne klesla eGFR po lorundrostate o 9,3&nbsp;%, pri cystatíne&nbsp;C o 4,1&nbsp;% v skupine so stálou dávkou 50&nbsp;mg <a href="#odborny-zdroj-5">[5]</a>.</p>

<p>Toto číslo treba čítať spolu s placebom. V placebovej skupine sa eGFR zvýšila o 0,4&nbsp;% podľa kreatinínu a o 3,4&nbsp;% podľa cystatínu&nbsp;C <a href="#odborny-zdroj-5">[5]</a>. Rozdiel medzi skupinami je tak podľa jednoduchého odčítania publikovaných priemerov približne 9,7 percentuálneho bodu pri kreatiníne a 7,5 percentuálneho bodu pri cystatíne&nbsp;C. Skreslenie vylučovania kreatinínu teda vysvetľuje časť poklesu, nie celý. Zvyšok najskôr zodpovedá skutočnému zníženiu filtrácie, ktoré je pravdepodobne prevažne funkčné.</p>

<p>Pre prax z toho vyplýva jednoduchá pomôcka. Ak kreatinín po nasadení stúpne viac, než zodpovedá poklesu tlaku a stavu pacienta, stanovenie cystatínu&nbsp;C pomôže odlíšiť zmenu tubulárnej sekrécie od poklesu filtrácie. Hodnotu eGFR pred liečbou a počas nej treba porovnávať tou istou metódou.</p>

<h2>Dávkovanie, ktoré krátka správa vynechala</h2>

<p>Medscape uvádza dávku 50&nbsp;mg a nižšiu začiatočnú dávku pri vyššom riziku <a href="#odborny-zdroj-3">[3]</a>. Pri zníženej funkcii obličiek je však schválené dávkovanie presnejšie a prísnejšie <a href="#odborny-zdroj-1">[1]</a>.</p>

<div class="table-responsive" role="region" aria-label="Dávkovanie lorundrostatu schválené FDA podľa funkcie obličiek a pečene" tabindex="0">
  <table>
    <thead>
      <tr>
        <th scope="col">Situácia</th>
        <th scope="col">Dávkovanie raz denne podľa FDA</th>
      </tr>
    </thead>
    <tbody>
      <tr><th scope="row">Odporúčaná dávka</th><td>50&nbsp;mg</td></tr>
      <tr><th scope="row">Zvýšené riziko hyperkaliémie alebo hyponatriémie</th><td>Začať 25&nbsp;mg, pri dobrej znášanlivosti po 4 týždňoch možno zvýšiť na 50&nbsp;mg</td></tr>
      <tr><th scope="row">eGFR 45 až menej ako 60&nbsp;ml/min/1,73&nbsp;m²</th><td>25&nbsp;mg, podľa potreby a znášanlivosti po 4 týždňoch 50&nbsp;mg</td></tr>
      <tr><th scope="row">eGFR 30 až menej ako 45&nbsp;ml/min/1,73&nbsp;m²</th><td>25&nbsp;mg, zvýšenie sa neuvádza</td></tr>
      <tr><th scope="row">eGFR pod 30&nbsp;ml/min/1,73&nbsp;m²</th><td>Bezpečnosť a účinnosť neboli stanovené</td></tr>
      <tr><th scope="row">Ťažká porucha funkcie pečene (Child-Pugh&nbsp;C)</th><td>Najviac 25&nbsp;mg, pri súčasnej eGFR pod 60&nbsp;ml/min/1,73&nbsp;m² sa neodporúča</td></tr>
    </tbody>
  </table>
</div>

<p>Kontraindikácie schválený text neuvádza žiadne. To neznamená, že liek je vhodný pre každého. Do Launch-HTN sa nemohli zaradiť pacienti s eGFR pod 45&nbsp;ml/min/1,73&nbsp;m², s draslíkom nad 5,0&nbsp;mmol/l alebo so sodíkom pod 135&nbsp;mmol/l. Vylúčení boli aj tí, ktorí v predchádzajúcom mesiaci užívali antagonistu mineralokortikoidových receptorov alebo blokátor epitelového sodíkového kanála <a href="#odborny-zdroj-1">[1]</a>. Pre kombináciu so spironolaktónom, eplerenónom, finerenónom či amiloridom preto pivotná štúdia oporu nedáva.</p>

<p>Lorundrostat tlmí aj P-glykoproteín. Dvojnásobok odporúčanej dávky zvýšil celkovú expozíciu digoxínu o 67&nbsp;% a jeho maximálnu koncentráciu o 95&nbsp;%. Expozícia metformínu stúpla pri štvornásobnej dávke o 19&nbsp;% <a href="#odborny-zdroj-1">[1]</a>.</p>

<h2>Dialýza a transplantácia</h2>

<p>Pre pacientov liečených dialýzou údaje chýbajú. Farmakokinetika sa pri ťažkej poruche funkcie obličiek klinicky významne nezmenila <a href="#odborny-zdroj-1">[1]</a>, o bezpečnosti ani o prínose to však nehovorí. Opatrnosť podporujú dve veľké štúdie s receptorovou blokádou. V štúdii ACHIEVE spironolaktón 25&nbsp;mg neznížil u 2&nbsp;538 dialyzovaných pacientov výskyt kardiovaskulárnej smrti alebo hospitalizácie pre srdcové zlyhávanie (pomer hazardov 0,92; 95&nbsp;% IS 0,78 až 1,09) <a href="#odborny-zdroj-17">[17]</a>. ALCHEMIST so 644 hemodialyzovanými pacientmi, predčasne ukončená pre nedostatok financií, priniesla pomer hazardov 1,00 (95&nbsp;% IS 0,73 až 1,36) <a href="#odborny-zdroj-18">[18]</a>. Či by zníženie tvorby aldosterónu dopadlo inak ako blokáda receptora, zostáva hypotézou.</p>

<p>U pacientov po transplantácii obličky sa zatiaľ neskúmal žiadny inhibítor aldosterónsyntázy. Hypertenziu tu často udržiava kalcineurínový inhibítor aktiváciou kotransportéra sodíka a chloridov a rezerva pre draslík je úzka <a href="#odborny-zdroj-19">[19]</a>. Pribúda aj možná interakcia: takrolimus a cyklosporín sú substrátmi P-glykoproteínu. Schválený text ich menovite neuvádza a klinická štúdia tejto kombinácie nie je k dispozícii, ide teda o farmakologickú úvahu. Na opatrnosť stačí.</p>

<h2>Miesto medzi ostatnými možnosťami</h2>

<p>Lorundrostat je v USA druhým schváleným inhibítorom aldosterónsyntázy. Baxdrostat (Baxfendy) znížil v štúdii BaxHTN systolický tlak v 12.&nbsp;týždni oproti placebu o 8,7&nbsp;mm Hg pri dávke 1&nbsp;mg a o 9,8&nbsp;mm Hg pri dávke 2&nbsp;mg <a href="#odborny-zdroj-20">[20]</a>. Priame porovnanie oboch liekov neexistuje. Rozdiel je v údajoch pre obličky: pri baxdrostate FDA uvádza, že bezpečnosť a účinnosť neboli stanovené pri eGFR pod 45&nbsp;ml/min/1,73&nbsp;m² <a href="#odborny-zdroj-21">[21]</a>, pri lorundrostate leží táto hranica na 30&nbsp;ml/min/1,73&nbsp;m². Vyjadruje to, koho výrobca skúmal, nie dokázanú vyššiu bezpečnosť. V štúdii baxdrostatu u pacientov s CKD bola hyperkaliémia hlásená u 41&nbsp;% liečených oproti 5&nbsp;% po placebe, no pacienti sa sledovali 26 týždňov, nie štyri <a href="#odborny-zdroj-22">[22]</a>.</p>

<p>Najsilnejším porovnaním zostáva spironolaktón. V štúdii PATHWAY-2 znížil systolický tlak meraný doma o 8,7&nbsp;mm Hg viac ako placebo a prekonal bisoprolol aj doxazosín <a href="#odborny-zdroj-23">[23]</a>. Sieťová metaanalýza 30 štúdií z decembra 2026 ho naďalej označuje za liek s najsilnejšími dôkazmi pri rezistentnej hypertenzii <a href="#odborny-zdroj-24">[24]</a>. Proti spironolaktónu sa lorundrostat priamo netestoval. Aj samotný odhad jeho účinku je menej istý, než naznačuje množstvo publikácií. Zastrešujúci prehľad našiel desať metaanalýz, z ktorých sedem venovaných iba lorundrostatu vychádzalo z tých istých štúdií, a ich metodická kvalita bola prevažne nízka až kriticky nízka <a href="#odborny-zdroj-25">[25]</a>.</p>

<p>Pri pokročilejšej CKD existujú overené postupy. Chlortalidón znížil v štúdii CLICK pri priemernej eGFR 23&nbsp;ml/min/1,73&nbsp;m² 24-hodinový systolický tlak o 10,5&nbsp;mm Hg viac ako placebo <a href="#odborny-zdroj-26">[26]</a>. V štúdii AMBER umožnil patiromér zotrvať na spironolaktóne 86&nbsp;% pacientov s eGFR 25 až 45&nbsp;ml/min/1,73&nbsp;m² oproti 66&nbsp;% s placebom <a href="#odborny-zdroj-27">[27]</a>.</p>

<h2>Čo to znamená pre prax na Slovensku</h2>

<p>Lohypto je schválené iba v USA. Informácia o žiadosti o registráciu lorundrostatu v Európskej únii sa k 25.&nbsp;decembru 2026 vo verejných zdrojoch nenašla. Bližšie má k európskym pacientom baxdrostat: výbor pre humánne lieky Európskej agentúry pre lieky (EMA) odporučil jeho registráciu 12.&nbsp;novembra 2026 pre dospelých s hypertenziou nedostatočne kontrolovanou najmenej dvoma liekmi <a href="#odborny-zdroj-28">[28]</a>. O dostupnosti a úhrade na Slovensku zatiaľ nemožno hovoriť.</p>

<p>Skúsenosti z týchto štúdií však možno využiť už teraz. Nasledujúce body sú klinickou interpretáciou, nie prevzatým odporúčaním.</p>

<ol>
  <li><strong>Najprv potvrdiť, že hypertenzia je naozaj nekontrolovaná.</strong> Odporúčania Medzinárodnej spoločnosti pre hypertenziu (ISH) z roku 2026 aj KDIGO z roku 2021 stavajú liečbu na štandardizovanom meraní <a href="#odborny-zdroj-29">[29]</a> <a href="#odborny-zdroj-30">[30]</a>. Nasleduje overenie adherencie, príjmu soli, liekov zvyšujúcich tlak a sekundárnych príčin vrátane primárneho aldosteronizmu.</li>
  <li><strong>Využiť dostupnú liečbu.</strong> Pri CKD ide o maximálnu znášanú dávku jedného blokátora systému renín-angiotenzín, diuretikum primerané filtrácii, blokátor kalciových kanálov a podľa indikácie inhibítor SGLT2. Potom prichádza na rad antagonista mineralokortikoidových receptorov, ak to kaliémia dovolí.</li>
  <li><strong>Inhibítor aldosterónsyntázy považovať za antihypertenzívum.</strong> Dôvodom na jeho podanie je tlak. Samotná albuminúria ani snaha spomaliť CKD dnes takým dôvodom nie sú.</li>
  <li><strong>Vopred naplánovať laboratórne kontroly.</strong> Schválený text žiada vyšetriť draslík a sodík pred liečbou a potom pravidelne, presné intervaly však neurčuje <a href="#odborny-zdroj-1">[1]</a>. Rozumným vodidlom je postup KDIGO pri inhibítoroch ACE a sartanoch, teda kontrola tlaku, kreatinínu a draslíka do 2 až 4 týždňov od začatia alebo zvýšenia dávky <a href="#odborny-zdroj-30">[30]</a>. Pri veku od 75 rokov, eGFR pod 60&nbsp;ml/min/1,73&nbsp;m² alebo vyššom vstupnom draslíku je namieste skoršia kontrola.</li>
  <li><strong>Myslieť na akútne ochorenie.</strong> Vracanie, hnačka alebo nízky príjem tekutín pri súčasnej blokáde systému renín-angiotenzín, diuretiku, inhibítore SGLT2 a potlačenom aldosteróne vytvárajú podmienky na akútne poškodenie obličiek, hyperkaliémiu aj hyponatriémiu.</li>
</ol>

<h2>Obmedzenia dôkazov</h2>

<p>Placebom kontrolovaná časť hlavných štúdií trvala dvanásť týždňov, v prípade CKD štyri. Dlhšie údaje pochádzajú prevažne z otvoreného pokračovania. Aspoň rok sa lorundrostatom liečilo 687 pacientov <a href="#odborny-zdroj-1">[1]</a>, čo na zachytenie zriedkavých udalostí stačí iba čiastočne. Pretrvávanie účinku počas 48 týždňov uvádza výrobca v tlačovej správe <a href="#odborny-zdroj-2">[2]</a>, úplná publikácia tohto pokračovania zatiaľ chýba. Všetky pivotné štúdie financoval výrobca a jeho zamestnanci patria medzi autorov. Chýba porovnanie s aktívnou liečbou a chýbajú údaje o infarkte myokardu, cievnej mozgovej príhode, srdcovom zlyhávaní, zlyhaní obličiek a úmrtí.</p>

<h2>Záver</h2>

<p>Lorundrostat je účinné antihypertenzívum s novým miestom zásahu a s dávkovaním, ktoré ráta aj s eGFR od 30&nbsp;ml/min/1,73&nbsp;m². Nefrológ ho môže vnímať ako ďalšiu možnosť pre pacienta, ktorému osvedčená kombinácia vrátane spironolaktónu nestačí alebo ju neznáša. Liekom na chronickú chorobu obličiek sa schválením nestal. Po zastavení štúdie EASi-KIDNEY je zrejmé, že pokles albuminúrie pri tejto liekovej skupine nemožno vydávať za dôkaz ochrany obličiek.</p>

<h3>Súvisiace články</h3>

<ul>
  <li><a href="article.php?slug=baxdrostat-rezistentna-hypertenzia-bax24">Baxdrostat pri rezistentnej hypertenzii: výsledky štúdie Bax24</a></li>
  <li><a href="article.php?slug=nekontrolovana-rezistentna-hypertenzia-aldosteronova-os">Nekontrolovaná a rezistentná hypertenzia: diagnostika, aldosterónová os a nové liečebné možnosti</a></li>
  <li><a href="article.php?slug=ish-2026-hypertenzia-chronicka-choroba-obliciek">Odporúčania ISH 2026 pre hypertenziu pri chronickej chorobe obličiek</a></li>
</ul>

<hr>

<h2>Zdroje</h2>

<p><small><em>Rešerš bola uzavretá 25.&nbsp;decembra 2026. Plný text bol dostupný pri štúdii Launch-HTN, prehľade <a href="#odborny-zdroj-4">[4]</a>, odporúčaniach KDIGO a oboch textoch schválených FDA. Pri ostatných štúdiách a metaanalýzach vychádzajú údaje z abstraktu a z textu schváleného FDA. Zdroje 9 a 10 sú kongresové príspevky a neprešli úplným recenzným konaním.</em></small></p>

<p id="odborny-zdroj-1"><small><em><strong>1.</strong> Mineralys Therapeutics, Inc. LOHYPTO (lorundrostat) tablets, for oral use. Prescribing Information. Schválené FDA, december 2026. <a href="https://mineralystx.com/wp-content/uploads/2026/12/Final-Lohypto-PI-122026.pdf" target="_blank" rel="noopener noreferrer">Plné znenie (PDF)</a>.</em></small></p>
<p id="odborny-zdroj-2"><small><em><strong>2.</strong> Mineralys Therapeutics, Inc. FDA Approves Mineralys Therapeutics’ Lohypto (lorundrostat) for Adults with Hypertension Not Adequately Controlled on Other Antihypertensive Medications. Tlačová správa, 21. decembra 2026. <a href="https://ir.mineralystx.com/news-events/press-releases/detail/132/fda-approves-mineralys-therapeutics-lohypto" target="_blank" rel="noopener noreferrer">Stránka výrobcu</a>.</em></small></p>
<p id="odborny-zdroj-3"><small><em><strong>3.</strong> Východisková správa: Mia Sims. FDA Approves Lohypto for High Blood Pressure. Medscape Medical News, 21. decembra 2026. <a href="https://www.medscape.com/viewarticle/fda-approves-lohypto-high-blood-pressure-2026a1001dla" target="_blank" rel="noopener noreferrer">Medscape</a>.</em></small></p>
<p id="odborny-zdroj-4"><small><em><strong>4.</strong> Polenus P, Karanović Štambuk S. Aldosterone Synthase Inhibitors in Chronic Kidney Disease. Medicina (Kaunas). 2026;62(11):2231. DOI: <a href="https://doi.org/10.3390/medicina62112231" target="_blank" rel="noopener noreferrer">10.3390/medicina62112231</a>. PubMed: <a href="https://pubmed.ncbi.nlm.nih.gov/43091628/" target="_blank" rel="noopener noreferrer">PMID 43091628</a>. <a href="https://www.mdpi.com/1648-9144/62/11/2231" target="_blank" rel="noopener noreferrer">Stránka vydavateľa</a>. Prehľadový článok.</em></small></p>
<p id="odborny-zdroj-5"><small><em><strong>5.</strong> Saxena M, Laffin L, Borghi C, Fernandez Fernandez B, Ghali JK, Kopjar B, Polu K, Roger SD, Slingsby BT, Strutz F, Vogt L, Weir MR, Rodman D; Launch-HTN Investigators. Lorundrostat in Participants With Uncontrolled Hypertension and Treatment-Resistant Hypertension: The Launch-HTN Randomized Clinical Trial. JAMA. 2025;334(5):409 až 418. DOI: <a href="https://doi.org/10.1001/jama.2025.9413" target="_blank" rel="noopener noreferrer">10.1001/jama.2025.9413</a>. PubMed: <a href="https://pubmed.ncbi.nlm.nih.gov/40587141/" target="_blank" rel="noopener noreferrer">PMID 40587141</a>. <a href="https://jamanetwork.com/journals/jama/fullarticle/10.1001/jama.2025.9413" target="_blank" rel="noopener noreferrer">Stránka vydavateľa</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12210145/" target="_blank" rel="noopener noreferrer">Plný text v PMC</a>. Oprava mena v prílohe: JAMA. 2026;335(6):553 až 554.</em></small></p>
<p id="odborny-zdroj-6"><small><em><strong>6.</strong> Laffin LJ, Rodman D, Luther JM, Vaidya A, Weir MR, Rajicic N, Slingsby BT, Nissen SE; Target-HTN Investigators. Aldosterone Synthase Inhibition With Lorundrostat for Uncontrolled Hypertension: The Target-HTN Randomized Clinical Trial. JAMA. 2023;330(12):1140 až 1150. DOI: <a href="https://doi.org/10.1001/jama.2023.16029" target="_blank" rel="noopener noreferrer">10.1001/jama.2023.16029</a>. PubMed: <a href="https://pubmed.ncbi.nlm.nih.gov/37690061/" target="_blank" rel="noopener noreferrer">PMID 37690061</a>. <a href="https://jamanetwork.com/journals/jama/fullarticle/10.1001/jama.2023.16029" target="_blank" rel="noopener noreferrer">Stránka vydavateľa</a>.</em></small></p>
<p id="odborny-zdroj-7"><small><em><strong>7.</strong> Laffin LJ, Kopjar B, Melgaard C, Wolski K, Ibbitson J, Bhikam S, Weir MR, Ofili EO, Mehra R, Luther JM, Cohen DL, Sarraju A, Wilkinson MJ, Flack JM, Rodman D, Nissen SE; Advance-HTN Investigators. Lorundrostat Efficacy and Safety in Patients with Uncontrolled Hypertension. N Engl J Med. 2025;392(18):1813 až 1823. DOI: <a href="https://doi.org/10.1056/NEJMoa2501440" target="_blank" rel="noopener noreferrer">10.1056/NEJMoa2501440</a>. PubMed: <a href="https://pubmed.ncbi.nlm.nih.gov/40267417/" target="_blank" rel="noopener noreferrer">PMID 40267417</a>. <a href="https://www.nejm.org/doi/full/10.1056/NEJMoa2501440" target="_blank" rel="noopener noreferrer">Stránka vydavateľa</a>.</em></small></p>
<p id="odborny-zdroj-8"><small><em><strong>8.</strong> Weir MR, Bhaduri S, Lee K, Galvez OG, Kooienga LA, Kopjar B, Novin M, Rodman DM; Explore-CKD Trial Group. Results from the Phase 2 Explore-CKD Trial of lorundrostat, a novel aldosterone synthase inhibitor, in participants with uncontrolled hypertension, chronic kidney disease, and albuminuria. Kidney Int. 2026;110(6):1571 až 1581. DOI: <a href="https://doi.org/10.1016/j.kint.2026.08.021" target="_blank" rel="noopener noreferrer">10.1016/j.kint.2026.08.021</a>. PubMed: <a href="https://pubmed.ncbi.nlm.nih.gov/42778148/" target="_blank" rel="noopener noreferrer">PMID 42778148</a>. <a href="https://www.kidney-international.org/article/S0085-2538(26)00808-2/fulltext" target="_blank" rel="noopener noreferrer">Stránka vydavateľa</a>.</em></small></p>
<p id="odborny-zdroj-9"><small><em><strong>9.</strong> Kongresový abstrakt: Vogt L, Heagerty PJ, Bhaduri S. Blood Pressure and Albuminuria Reduction with Lorundrostat in CKD Stages 1 to 3 in the Launch-HTN Trial. J Am Soc Nephrol. 2026;37(10S), abstrakt TH-OR038. DOI: <a href="https://doi.org/10.1681/ASN.2026fy6zb248" target="_blank" rel="noopener noreferrer">10.1681/ASN.2026fy6zb248</a>. <a href="https://www.asn-online.org/education/kidneyweek/2026/program-abstract.aspx?controlId=4552575" target="_blank" rel="noopener noreferrer">Program ASN Kidney Week 2026</a>.</em></small></p>
<p id="odborny-zdroj-10"><small><em><strong>10.</strong> Kongresová prezentácia: Vogt L, Heagerty P, Bhaduri S. Lorundrostat for Hypertension in CKD: Results From the LAUNCH-HTN Trial. Európske stretnutie o hypertenzii a kardiovaskulárnej ochrane (ESH), jún 2026. <a href="https://mineralystx.com/wp-content/uploads/2026/06/ESH_2026_Launch-HTN_CKD_Oral_2026-06-01.pdf" target="_blank" rel="noopener noreferrer">Prezentácia (PDF)</a>.</em></small></p>
<p id="odborny-zdroj-11"><small><em><strong>11.</strong> Theodorakopoulou M, Iatridi F, Theodosiadi A, Hecking M, Strippoli G, Sarafidis P. Efficacy and safety of selective aldosterone synthase inhibitors for blood pressure reduction in patients with CKD: a meta-analysis of randomized controlled trials. J Hypertens. 2026;44(10):1684 až 1691. DOI: <a href="https://doi.org/10.1097/HJH.0000000000004399" target="_blank" rel="noopener noreferrer">10.1097/HJH.0000000000004399</a>. PubMed: <a href="https://pubmed.ncbi.nlm.nih.gov/42554270/" target="_blank" rel="noopener noreferrer">PMID 42554270</a>. <a href="https://www.ovid.com/jnls/jhypertension/abstract/10.1097/hjh.0000000000004399~efficacy-and-safety-of-selective-aldosterone-synthase" target="_blank" rel="noopener noreferrer">Stránka vydavateľa</a>.</em></small></p>
<p id="odborny-zdroj-12"><small><em><strong>12.</strong> Tuttle KR, Hauske SJ, Canziani ME, Caramori ML, Cherney D, Cronin L, Heerspink HJL, Hugo C, Nangaku M, Rotter RC, Silva A, Shah SV, Sun Z, Urbach D, de Zeeuw D, Rossing P; ASi in CKD group. Efficacy and safety of aldosterone synthase inhibition with and without empagliflozin for chronic kidney disease: a randomised, controlled, phase 2 trial. Lancet. 2024;403(10424):379 až 390. DOI: <a href="https://doi.org/10.1016/S0140-6736(23)02408-X" target="_blank" rel="noopener noreferrer">10.1016/S0140-6736(23)02408-X</a>. PubMed: <a href="https://pubmed.ncbi.nlm.nih.gov/38109916/" target="_blank" rel="noopener noreferrer">PMID 38109916</a>. <a href="https://www.thelancet.com/journals/lancet/article/PIIS0140-6736(23)02408-X/fulltext" target="_blank" rel="noopener noreferrer">Stránka vydavateľa</a>.</em></small></p>
<p id="odborny-zdroj-13"><small><em><strong>13.</strong> Odborné spravodajstvo: Abigail Brooks. Vicadrostat EASi-KIDNEY Trial Discontinued for Lack of Benefit in CKD. HCPLive, 15. septembra 2026. <a href="https://www.hcplive.com/view/vicadrostat-easi-kidney-trial-discontinued-for-lack-of-benefit-in-ckd" target="_blank" rel="noopener noreferrer">HCPLive</a>.</em></small></p>
<p id="odborny-zdroj-14"><small><em><strong>14.</strong> ClinicalTrials.gov. EASi-KIDNEY, NCT06531824. Stav záznamu z novembra 2026. <a href="https://clinicaltrials.gov/study/NCT06531824" target="_blank" rel="noopener noreferrer">Register</a>.</em></small></p>
<p id="odborny-zdroj-15"><small><em><strong>15.</strong> ClinicalTrials.gov. Baxdrostat s dapagliflozínom a progresia CKD, NCT06268873. <a href="https://clinicaltrials.gov/study/NCT06268873" target="_blank" rel="noopener noreferrer">Register</a>.</em></small></p>
<p id="odborny-zdroj-16"><small><em><strong>16.</strong> ClinicalTrials.gov. Baxdrostat s dapagliflozínom, obličkové príhody a kardiovaskulárna mortalita, NCT06742723. <a href="https://clinicaltrials.gov/study/NCT06742723" target="_blank" rel="noopener noreferrer">Register</a>.</em></small></p>
<p id="odborny-zdroj-17"><small><em><strong>17.</strong> Walsh M, Collister D, Gallagher M, Mark PB, de Zoysa JR, Tyrwhitt J, Tennankore K, Reis G, Xavier D, Liu WJ, Zuo L, Wang AY, Félix C, Sola L, Arici M, Villanueva R, Jha V, Précoma D, Rabbat CG, Alavudeen SS, Faruqui AR, López-Flecher M, Pyne L, Wald R, Yuan F, Balasubramanian K, Lee SF, Kuptsova A, Christou C, Devereaux PJ; ACHIEVE Investigators. Spironolactone versus placebo in patients undergoing maintenance dialysis (ACHIEVE): an international, parallel-group, randomised controlled trial. Lancet. 2025;406(10504):695 až 704. DOI: <a href="https://doi.org/10.1016/S0140-6736(25)01198-5" target="_blank" rel="noopener noreferrer">10.1016/S0140-6736(25)01198-5</a>. PubMed: <a href="https://pubmed.ncbi.nlm.nih.gov/40818850/" target="_blank" rel="noopener noreferrer">PMID 40818850</a>. <a href="https://www.thelancet.com/journals/lancet/article/PIIS0140-6736(25)01198-5/fulltext" target="_blank" rel="noopener noreferrer">Stránka vydavateľa</a>.</em></small></p>
<p id="odborny-zdroj-18"><small><em><strong>18.</strong> Rossignol P, Zannad F, Massy Z, Azizi M, Chorfa F, Coadic J, Ferreira JP, Saraiva F, Mottier D, Guillemin F, Ngueyon Sime W, Bouali S, Rossignol B, Nortier J, Simon I, Robino C, Davin M, Bataille PM, Chantrel F, Castin N, Esnault V, Kazes I, Hannedouche T, Kamar N, Achard JM, Fenerol C, Achard-Hottelart C, Dimitrov Y, Girerd N, Maucort-Boulch D, Frimat L; ALCHEMIST study group. Spironolactone in patients on chronic haemodialysis at high risk of adverse cardiovascular outcomes (ALCHEMIST): a multicentre, double-blind, randomised, placebo-controlled trial and updated meta-analysis. Lancet. 2025;406(10504):705 až 718. DOI: <a href="https://doi.org/10.1016/S0140-6736(25)01194-8" target="_blank" rel="noopener noreferrer">10.1016/S0140-6736(25)01194-8</a>. PubMed: <a href="https://pubmed.ncbi.nlm.nih.gov/40818851/" target="_blank" rel="noopener noreferrer">PMID 40818851</a>. <a href="https://www.thelancet.com/journals/lancet/article/PIIS0140-6736(25)01194-8/fulltext" target="_blank" rel="noopener noreferrer">Stránka vydavateľa</a>. Opravy: Lancet. 2025;406(10512):1564 a 2026;407(10527):496.</em></small></p>
<p id="odborny-zdroj-19"><small><em><strong>19.</strong> Corrêa LMA, Brandão LKV, Santiago CBG, Barbosa AA, Mazur GR, de Santana GC, Silva YRD, Dante LE, Dutra Júnior IF. Aldosterone Synthase Inhibition in Kidney Transplantation: Class Rationale, Translational Promise, and the Limits of Current Evidence. Clin Transplant. 2026;40(5):e70555. DOI: <a href="https://doi.org/10.1111/ctr.70555" target="_blank" rel="noopener noreferrer">10.1111/ctr.70555</a>. PubMed: <a href="https://pubmed.ncbi.nlm.nih.gov/42090239/" target="_blank" rel="noopener noreferrer">PMID 42090239</a>. <a href="https://onlinelibrary.wiley.com/doi/10.1111/ctr.70555" target="_blank" rel="noopener noreferrer">Stránka vydavateľa</a>. Názorový článok.</em></small></p>
<p id="odborny-zdroj-20"><small><em><strong>20.</strong> Flack JM, Azizi M, Brown JM, Dwyer JP, Fronczek J, Jones ESW, Olsson DS, Perl S, Shibata H, Wang JG, Wilderäng U, Wittes J, Williams B; BaxHTN Investigators. Efficacy and Safety of Baxdrostat in Uncontrolled and Resistant Hypertension. N Engl J Med. 2025;393(14):1363 až 1374. DOI: <a href="https://doi.org/10.1056/NEJMoa2507109" target="_blank" rel="noopener noreferrer">10.1056/NEJMoa2507109</a>. PubMed: <a href="https://pubmed.ncbi.nlm.nih.gov/40888730/" target="_blank" rel="noopener noreferrer">PMID 40888730</a>. <a href="https://www.nejm.org/doi/full/10.1056/NEJMoa2507109" target="_blank" rel="noopener noreferrer">Stránka vydavateľa</a>.</em></small></p>
<p id="odborny-zdroj-21"><small><em><strong>21.</strong> AstraZeneca Pharmaceuticals LP. BAXFENDY (baxdrostat) tablet, film coated. Prescribing Information. DailyMed, verzia z 18. septembra 2026. <a href="https://dailymed.nlm.nih.gov/dailymed/drugInfo.cfm?setid=b1fc1ee7-facc-4099-b3db-a4c1daeaa4be" target="_blank" rel="noopener noreferrer">DailyMed</a>.</em></small></p>
<p id="odborny-zdroj-22"><small><em><strong>22.</strong> Dwyer JP, Maklad N, Vedin O, Monyak J, Myte R, Chertow GM, Heerspink HJL, Little DJ. Efficacy and Safety of Baxdrostat in Participants with CKD and Uncontrolled Hypertension: A Randomized, Double-Blind, Placebo-Controlled Trial. J Am Soc Nephrol. 2026;37(2):299 až 311. DOI: <a href="https://doi.org/10.1681/ASN.0000000849" target="_blank" rel="noopener noreferrer">10.1681/ASN.0000000849</a>. PubMed: <a href="https://pubmed.ncbi.nlm.nih.gov/40913594/" target="_blank" rel="noopener noreferrer">PMID 40913594</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC12889919/" target="_blank" rel="noopener noreferrer">Plný text v PMC</a>.</em></small></p>
<p id="odborny-zdroj-23"><small><em><strong>23.</strong> Williams B, MacDonald TM, Morant S, Webb DJ, Sever P, McInnes G, Ford I, Cruickshank JK, Caulfield MJ, Salsbury J, Mackenzie I, Padmanabhan S, Brown MJ; British Hypertension Society’s PATHWAY Studies Group. Spironolactone versus placebo, bisoprolol, and doxazosin to determine the optimal treatment for drug-resistant hypertension (PATHWAY-2): a randomised, double-blind, crossover trial. Lancet. 2015;386(10008):2059 až 2068. DOI: <a href="https://doi.org/10.1016/S0140-6736(15)00257-3" target="_blank" rel="noopener noreferrer">10.1016/S0140-6736(15)00257-3</a>. PubMed: <a href="https://pubmed.ncbi.nlm.nih.gov/26414968/" target="_blank" rel="noopener noreferrer">PMID 26414968</a>. <a href="https://www.thelancet.com/journals/lancet/article/PIIS0140-6736(15)00257-3/fulltext" target="_blank" rel="noopener noreferrer">Stránka vydavateľa</a>.</em></small></p>
<p id="odborny-zdroj-24"><small><em><strong>24.</strong> Zhao P, Fu W, Cui L, Huang W, Lin L. Comparative Efficacy of Pharmacological Treatments for Resistant Hypertension: A Systematic Review and Network Meta-Analysis of Randomized Controlled Trials. J Am Heart Assoc. 2026;15(23):e050712. DOI: <a href="https://doi.org/10.1161/JAHA.126.050712" target="_blank" rel="noopener noreferrer">10.1161/JAHA.126.050712</a>. PubMed: <a href="https://pubmed.ncbi.nlm.nih.gov/43069415/" target="_blank" rel="noopener noreferrer">PMID 43069415</a>. <a href="https://www.ahajournals.org/doi/10.1161/JAHA.126.050712" target="_blank" rel="noopener noreferrer">Stránka vydavateľa</a>.</em></small></p>
<p id="odborny-zdroj-25"><small><em><strong>25.</strong> Elariny Z, Salem O, Salaheldin MA, Ahmed A, Rabie F, Sayed MM, Harish M, Ali M, Eliwa SA, Elshorbagy M, ElHarouni S, Abdelmeguid A, Ahmed R, Nabeh OA. When Methods Matter: An Umbrella Review of Lorundrostat and the Impact of Analytical Decisions on Reported Blood Pressure and Safety Outcomes. Am J Cardiovasc Drugs. 2026;26(5):603 až 619. DOI: <a href="https://doi.org/10.1007/s40256-026-00817-5" target="_blank" rel="noopener noreferrer">10.1007/s40256-026-00817-5</a>. PubMed: <a href="https://pubmed.ncbi.nlm.nih.gov/42489850/" target="_blank" rel="noopener noreferrer">PMID 42489850</a>. <a href="https://link.springer.com/article/10.1007/s40256-026-00817-5" target="_blank" rel="noopener noreferrer">Stránka vydavateľa</a>.</em></small></p>
<p id="odborny-zdroj-26"><small><em><strong>26.</strong> Agarwal R, Sinha AD, Cramer AE, Balmes-Fenwick M, Dickinson JH, Ouyang F, Tu W. Chlorthalidone for Hypertension in Advanced Chronic Kidney Disease. N Engl J Med. 2021;385(27):2507 až 2519. DOI: <a href="https://doi.org/10.1056/NEJMoa2110730" target="_blank" rel="noopener noreferrer">10.1056/NEJMoa2110730</a>. PubMed: <a href="https://pubmed.ncbi.nlm.nih.gov/34739197/" target="_blank" rel="noopener noreferrer">PMID 34739197</a>. <a href="https://www.nejm.org/doi/full/10.1056/NEJMoa2110730" target="_blank" rel="noopener noreferrer">Stránka vydavateľa</a>.</em></small></p>
<p id="odborny-zdroj-27"><small><em><strong>27.</strong> Agarwal R, Rossignol P, Romero A, Garza D, Mayo MR, Warren S, Ma J, White WB, Williams B. Patiromer versus placebo to enable spironolactone use in patients with resistant hypertension and chronic kidney disease (AMBER): a phase 2, randomised, double-blind, placebo-controlled trial. Lancet. 2019;394(10208):1540 až 1550. DOI: <a href="https://doi.org/10.1016/S0140-6736(19)32135-X" target="_blank" rel="noopener noreferrer">10.1016/S0140-6736(19)32135-X</a>. PubMed: <a href="https://pubmed.ncbi.nlm.nih.gov/31533906/" target="_blank" rel="noopener noreferrer">PMID 31533906</a>. <a href="https://www.thelancet.com/journals/lancet/article/PIIS0140-6736(19)32135-X/fulltext" target="_blank" rel="noopener noreferrer">Stránka vydavateľa</a>.</em></small></p>
<p id="odborny-zdroj-28"><small><em><strong>28.</strong> Európska agentúra pre lieky. Baxfendy. Stanovisko výboru CHMP z 12. novembra 2026. <a href="https://www.ema.europa.eu/en/medicines/human/EPAR/baxfendy" target="_blank" rel="noopener noreferrer">EMA</a>.</em></small></p>
<p id="odborny-zdroj-29"><small><em><strong>29.</strong> Stergiou GS, Kario K, Aristizabal D, Beheiry H, Cho MC, Colombari DSA, Itoh H, Jafar TH, Jones E, Li Y, Romero CA, Steckelings UM, Williams B. 2026 International Society of Hypertension Global Hypertension Practice Guidelines. J Hypertens. 2026;44(12):2157 až 2188. DOI: <a href="https://doi.org/10.1097/HJH.0000000000004451" target="_blank" rel="noopener noreferrer">10.1097/HJH.0000000000004451</a>. PubMed: <a href="https://pubmed.ncbi.nlm.nih.gov/42909506/" target="_blank" rel="noopener noreferrer">PMID 42909506</a>. <a href="https://www.ovid.com/jnls/jhypertension/fulltext/10.1097/hjh.0000000000004451~2026-international-society-of-hypertension-global" target="_blank" rel="noopener noreferrer">Stránka vydavateľa</a>.</em></small></p>
<p id="odborny-zdroj-30"><small><em><strong>30.</strong> Kidney Disease: Improving Global Outcomes (KDIGO) Blood Pressure Work Group. KDIGO 2021 Clinical Practice Guideline for the Management of Blood Pressure in Chronic Kidney Disease. Kidney Int. 2021;99(3S):S1 až S87. DOI: <a href="https://doi.org/10.1016/j.kint.2020.11.003" target="_blank" rel="noopener noreferrer">10.1016/j.kint.2020.11.003</a>. PubMed: <a href="https://pubmed.ncbi.nlm.nih.gov/33637192/" target="_blank" rel="noopener noreferrer">PMID 33637192</a>. <a href="https://kdigo.org/wp-content/uploads/2016/10/KDIGO-2021-BP-GL.pdf" target="_blank" rel="noopener noreferrer">Plný text KDIGO (PDF)</a>.</em></small></p>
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
    'log_prefix' => 'add_lorundrostat-lohypto-schvalenie-fda-hypertenzia-ckd_article',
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
