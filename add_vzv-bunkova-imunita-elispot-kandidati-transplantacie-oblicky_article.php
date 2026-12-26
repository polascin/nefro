<?php

/**
 * add_vzv-bunkova-imunita-elispot-kandidati-transplantacie-oblicky_article.php
 * Hlavný zdroj: PMID 43162619, doi 10.3389/fimmu.2026.2001430.
 * Autori zdroja sú v source_authors.php.
 */

if (php_sapi_name() !== 'cli') {
    require_once __DIR__ . '/auth.php';
    requireAdmin();
    requireAdminMutationConfirmation('Vložiť alebo aktualizovať článok');
}
require_once __DIR__ . '/db_config.php';
/** @var \PDO $pdo */
require_once __DIR__ . '/article_publisher.php';

$articles = [];

$articles[] = [
    'title'        => 'Protilátky proti VZV pred transplantáciou obličky nehovoria o ochrane pred pásovým oparom',
    'slug'         => 'vzv-bunkova-imunita-elispot-kandidati-transplantacie-oblicky',
    'author'       => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top'       => 0,
    'excerpt'      => 'Kórejská štúdia so 130 účastníkmi našla iba slabú zhodu medzi VZV IgG a bunkovou odpoveďou v teste ELISPOT (kappa 0,27 a 0,28). Čo to znamená pre sérológiu a očkovanie kandidátov na transplantáciu obličky.',
    'content'      => <<<'HTML'
<p>Pozitívne protilátky IgG proti vírusu varicella-zoster (VZV) hovoria, že sa kandidát na transplantáciu obličky s vírusom stretol. Nehovoria, ako dobre ho jeho T-lymfocyty udržia v latencii, keď sa začne imunosupresia. Kórejská štúdia so 130&nbsp;účastníkmi tento rozdiel vyčíslila: zhoda medzi IgG a bunkovou odpoveďou bola iba slabá, s koeficientom kappa 0,27 pre glykoproteín E a 0,28 pre proteín IE63 [1].</p>
<p>Prakticky z toho zatiaľ nevyplýva nový test pred transplantáciou. Štúdia nesledovala, kto dostane pásový opar, a hranicu ochrany neurčila. Vyplýva z nej skôr pripomienka: sérologické vyšetrenie odpovedá na otázku ovčích kiahní, nie na otázku pásového oparu. Pásovému oparu možno predchádzať očkovaním, najlepšie skôr, než pacient dostane štep.</p>
<figure>
<a href="img/vzv-bunkova-imunita-elispot-kandidati-transplantacie-oblicky.webp" rel="noopener noreferrer" target="_blank"><img src="img/vzv-bunkova-imunita-elispot-kandidati-transplantacie-oblicky.webp" alt="T-lymfocyt sa výbežkami dotýka bunky, v ktorej sú viditeľné častice herpetického vírusu s dvadsaťstennou kapsidou." width="1600" height="1000" loading="lazy" decoding="async"></a>
<figcaption>Ilustračná scéna: T-lymfocyt rozpoznáva bunku infikovanú herpetickým vírusom. Nejde o mikroskopickú snímku.</figcaption>
</figure>
<h2>Dve choroby, dve otázky</h2>
<p>VZV spôsobí pri prvom stretnutí ovčie kiahne a potom celoživotne pretrváva v senzorických gangliách. Reaktivácia sa prejaví ako pásový opar. Pred transplantáciou preto riešime dva rozdielne problémy:</p>
<ul>
<li><strong>Je pacient vnímavý voči primárnej infekcii?</strong> Séronegatívnemu dospelému hrozia po transplantácii ťažké ovčie kiahne. Na túto otázku odpovedá IgG.</li>
<li><strong>Udrží latentný vírus pod kontrolou?</strong> O tom rozhoduje najmä bunková imunita. IgG o nej informuje len okrajovo.</li>
</ul>
<p>Druhá otázka sa týka takmer každého. V španielskej kohorte 444&nbsp;príjemcov obličky sa počas mediánu 48&nbsp;mesiacov vyskytlo 35 epizód pásového oparu. Diseminovaná infekcia vznikla v 17,1&nbsp;% z nich a postherpetická neuralgia v 28,6&nbsp;% [2]. V novšej juhokórejskej kohorte bol výskyt u neočkovaných príjemcov 16,4&nbsp;prípadu na 1&nbsp;000&nbsp;osoborokov [3].</p>
<h2>Čo štúdia merala</h2>
<p>Jo a spolupracovníci využili zvyšky krvi odobratej na krížovú skúšku v jednej soulskej nemocnici od júna 2021 do februára 2025. Porovnali 50 zdravých žijúcich darcov obličky, 50 kandidátov na transplantáciu obličky a 30 kandidátov na transplantáciu pečene. Kto bol proti VZV očkovaný, do štúdie sa nedostal [1].</p>
<p>Bunkovú odpoveď merali metódou ELISPOT. Tá počíta bunky, ktoré po stretnutí s vírusovým antigénom uvoľnia interferón gama. Výsledok sa udáva ako počet škvŕn (SFU) na milión mononukleárových buniek periférnej krvi. Použili tri antigény:</p>
<ul>
<li><strong>gE</strong>, glykoproteín E na obale VZV, ktorý je zároveň antigénom rekombinantnej vakcíny,</li>
<li><strong>IE63</strong>, skorý regulačný proteín VZV, opísaný aj v latentne infikovaných gangliách,</li>
<li><strong>pp65</strong> cytomegalovírusu (CMV) na porovnanie.</li>
</ul>
<p>Za zistiteľnú odpoveď na VZV sa považovalo viac ako 10&nbsp;SFU. Hranicu autori odvodili od rozloženia hodnôt u zdravých séropozitívnych darcov a zdôrazňujú, že neoznačuje ochranu pred ochorením.</p>
<p>Kandidáti na transplantáciu obličky boli mladší než ostatní, s mediánom 43,5&nbsp;roka oproti 55,0 a 56,5&nbsp;roka. Dialýzou sa liečilo 68&nbsp;% z nich, s mediánom trvania necelých šesť mesiacov. Vek je tu dôležitý, pretože bunková odpoveď na VZV s ním klesá.</p>
<h2>Protilátky a bunky sa nezhodujú</h2>
<p>IgG proti VZV malo 121 zo 130&nbsp;účastníkov (93,1&nbsp;%). Všetkých deväť séronegatívnych bolo medzi kandidátmi na transplantáciu obličky, teda 18&nbsp;% tejto skupiny [1].</p>
<div class="table-responsive" role="region" aria-label="Zhoda protilátok a bunkovej odpovede na VZV" tabindex="0"><table>
<caption>Zhoda protilátok a bunkovej odpovede (viac ako 10&nbsp;SFU) [1]</caption>
<thead><tr><th scope="col">Skupina</th><th scope="col">Odpoveď na gE</th><th scope="col">Odpoveď na IE63</th></tr></thead>
<tbody>
<tr><th scope="row">IgG pozitívni (121)</th><td>110 (90,9&nbsp;%)</td><td>102 (84,3&nbsp;%)</td></tr>
<tr><th scope="row">IgG negatívni (9)</th><td>5 (55,6&nbsp;%)</td><td>3 (33,3&nbsp;%)</td></tr>
<tr><th scope="row">Celková zhoda</th><td>87,7&nbsp;%</td><td>83,1&nbsp;%</td></tr>
<tr><th scope="row">Cohenovo kappa</th><td>0,270</td><td>0,280</td></tr>
</tbody></table></div>
<p>Na prvý pohľad si čísla odporujú: zhoda 88&nbsp;% a kappa iba 0,27. Vysvetlenie je v skladbe súboru. Keď je takmer každý pozitívny v oboch testoch, vysoká zhoda vznikne aj náhodou a kappa ju odráta. Pri deviatich séronegatívnych ľuďoch je navyše odhad neistý. Kappa tu preto nehovorí, že jeden z testov je zlý. Hovorí, že z výsledku jedného sa druhý spoľahlivo odhadnúť nedá.</p>
<p>Klinicky zaujímavé sú obe nezhodné skupiny. Jedenásť séropozitívnych účastníkov nemalo zistiteľnú odpoveď na gE a devätnásť na IE63. Naopak, niektorí séronegatívni kandidáti bunkovú odpoveď mali. Autori opisujú pacienta so systémovým lupusom po mykofenoláte a takrolime, ktorý nemal IgG, no jeho lymfocyty na gE reagovali so 74&nbsp;SFU [1]. Takýto človek sa s vírusom pravdepodobne stretol a protilátky stratil, alebo ich použitá súprava nezachytila. Pre bezpečnosť ho aj tak treba považovať za séronegatívneho.</p>
<p>Oba antigény VZV spolu korelovali (rho 0,619), pri hranici 10&nbsp;SFU sa však výsledok líšil u 22 zo 130&nbsp;účastníkov, teda u 16,9&nbsp;%. V diskusii článku sa uvádza 10&nbsp;%. Vychádzame z počtov vo výsledkoch, ktoré sa dajú prepočítať.</p>
<h3>Rozdiel, ktorý po úprave zmizol</h3>
<p>Odpoveď na IE63 bola u séropozitívnych kandidátov na transplantáciu obličky vyššia než u kandidátov na transplantáciu pečene, 24 oproti 15&nbsp;SFU (p = 0,019). Po zohľadnení veku a pohlavia rozdiel stratil štatistickú významnosť (p = 0,215). Pečeňoví kandidáti boli totiž v mediáne o trinásť rokov starší a častejšie muži [1]. Kto by z abstraktu prevzal iba prvý údaj, pripísal by chorobe pečene to, čo pravdepodobne súvisí s vekom.</p>
<p>Pri CMV to bolo naopak: hrubé porovnanie rozdiel neukázalo (p = 0,121), po úprave mali kandidáti na transplantáciu obličky odpoveď vyššiu než darcovia aj kandidáti na transplantáciu pečene. Vzhľadom na hornú hranicu merania 4&nbsp;000&nbsp;SFU, ktorú dosiahla najmenej štvrtina kandidátov na transplantáciu obličky, treba veľkosť tohto rozdielu brať s rezervou.</p>
<h2>Vek uberá VZV a pridáva CMV</h2>
<p>Medián odpovede na gE klesol z 54&nbsp;SFU u ľudí do 50&nbsp;rokov na 27&nbsp;SFU u ľudí nad 60&nbsp;rokov. Odpoveď na CMV sa správala opačne, z 1&nbsp;780 stúpla na 3&nbsp;064&nbsp;SFU [1]. Zodpovedá to známemu javu, pri ktorom opakované podnety latentného CMV časom rozširujú zásobu špecifických pamäťových buniek. Silná odpoveď na jeden herpetický vírus teda nevypovedá o ochrane pred druhým.</p>
<p>Po úprave o vek a pohlavie sa odpoveď na VZV medzi darcami a kandidátmi nelíšila. Podporuje to staršiu holandskú prácu, v ktorej malo 97 dialyzovaných pacientov podobné počty buniek reagujúcich na VZV aj hladiny IgG ako 89 zdravých ľudí. Nižšiu bunkovú imunitu mali starší pacienti a pacienti po predchádzajúcej transplantácii [4]. Samotné zlyhanie obličiek teda zjavne nevymaže pamäť na VZV. Vyšší výskyt pásového oparu u dialyzovaných musí mať aj iné vysvetlenie, napríklad zhoršenú funkciu T-lymfocytov v uremickom prostredí. To však zostáva hypotézou.</p>
<h2>Prvý mesiac po transplantácii</h2>
<p>Najnápadnejšia časť štúdie je zároveň najmenšia. Deväť príjemcov malo vzorky pred transplantáciou, po jednom a po troch mesiacoch.</p>
<div class="table-responsive" role="region" aria-label="Bunková odpoveď pred transplantáciou a po nej" tabindex="0"><table>
<caption>Medián odpovede u deviatich príjemcov, SFU na milión buniek [1]</caption>
<thead><tr><th scope="col">Antigén</th><th scope="col">Pred transplantáciou</th><th scope="col">1. mesiac</th><th scope="col">3. mesiac</th></tr></thead>
<tbody>
<tr><th scope="row">VZV gE</th><td>30</td><td>8</td><td>20</td></tr>
<tr><th scope="row">VZV IE63</th><td>30</td><td>12</td><td>12</td></tr>
<tr><th scope="row">CMV pp65</th><td>1&nbsp;394</td><td>82</td><td>1&nbsp;088</td></tr>
</tbody></table></div>
<p>Pred transplantáciou nemal zistiteľnú odpoveď na gE jeden pacient z deviatich, po mesiaci šiesti. Pokles je biologicky očakávaný: spadá do obdobia indukcie a najsilnejšej imunosupresie. Tri okolnosti však bránia robiť z neho pravidlo:</p>
<ul>
<li>Skupina vznikla podľa dostupnosti vzoriek. Tvorili ju ľudia vo veku 13 až 43&nbsp;rokov, všetci so štepom od žijúceho darcu.</li>
<li>Po vynechaní jediného séronegatívneho príjemcu zmena pri VZV stratila štatistickú významnosť (p = 0,062 pre gE aj IE63).</li>
<li>Test pracuje s pevným počtom buniek. Ak antitymocytový globulín zníži podiel T-lymfocytov, výsledok klesne, aj keď zostávajúce bunky fungujú normálne. Autori zloženie buniek posúdiť nemohli.</li>
</ul>
<p>Počas troch rokov nemal nikto z deviatich pásový opar ani ochorenie vyvolané CMV. Nie je to dôkaz bezpečnosti. Pri takom malom počte by sa opar nemusel objaviť, ani keby bolo riziko výrazne zvýšené.</p>
<p>Dlhší pohľad ponúka holandská štúdia 60&nbsp;príjemcov vyšetrených pred transplantáciou a dva až tri roky po nej. Počet buniek reagujúcich na VZV sa v párovom porovnaní nezmenil, po transplantácii však bol nižší než u zdravých kontrol. Hladina IgG klesla. Pacienti po rejekcii alebo akútnej infekcii mali buniek menej [5]. Obe práce sa dajú spojiť do jedného obrazu, skorý prepad a neskoršia čiastočná obnova, no kým ich niekto nespojí v jednej dostatočne veľkej kohorte, zostáva to domnienkou.</p>
<h2>Prečo ELISPOT zatiaľ nepatrí do rutiny</h2>
<p>Test by mal cenu, keby zmenil rozhodnutie. Dnes to nedokáže z troch dôvodov.</p>
<p><strong>Chýba hranica ochrany.</strong> Nepozná ju ani výrobca vakcíny. Súhrn charakteristických vlastností Shingrixu uvádza, že imunologický korelát ochrany sa nestanovil a úroveň odpovede, ktorá chráni pred pásovým oparom, nie je známa [6].</p>
<p><strong>Chýba prognostická štúdia.</strong> Pokus o ňu sa v Kórei uskutočnil. Štúdiu AVE-KT, ktorá mala overiť, či ELISPOT pred transplantáciou predpovie reaktiváciu VZV, ukončili pre pomalý nábor po desiatich účastníkoch (NCT02081729) [7].</p>
<p><strong>Výsledok by odporúčanie nezmenil.</strong> Rekombinantná vakcína je určená imunosuprimovaným a ľuďom, ktorých imunosupresia čaká. Očkovať má zmysel pacienta s vysokým aj nízkym ELISPOT-om.</p>
<p>K tomu pristupujú praktické prekážky. Test potrebuje živé bunky, v štúdii sa vyžadovala životaschopnosť po rozmrazení aspoň 80&nbsp;% a dostatočná reakcia v pozitívnej kontrole. Inkubácia s antigénom trvala 24 hodín a merania sa robili dvojmo. Rôzne laboratóriá používajú rôzne peptidy, počty buniek aj hranice pozitivity. Hodnotu 10&nbsp;SFU z jedného pracoviska preto nemožno preniesť na iné.</p>
<h2>Čo má oporu: sérológia a očkovanie</h2>
<h3>Séronegatívny kandidát</h3>
<p>KDIGO odporúča vyšetriť u kandidátov VZV IgG a séronegatívnych zaočkovať proti ovčím kiahňam najmenej štyri týždne pred transplantáciou (obe 1C) [8]. Vakcína je živá, preto sa nesmie podať pacientovi, ktorý už užíva imunosupresiu. V holandskej štúdii vytvorilo protilátky 40 z 52 očkovaných kandidátov (77&nbsp;%) [9]. Že nejde o formalitu, ukazuje kazuistika 33-ročného príjemcu obličky, u ktorého sa tri týždne po živej vakcíne rozvinula diseminovaná infekcia vakcínovým kmeňom s hepatitídou [10].</p>
<h3>Séropozitívny kandidát</h3>
<p>Rekombinantná vakcína s glykoproteínom E neobsahuje živý vírus. V Európskej únii je registrovaná na prevenciu pásového oparu a postherpetickej neuralgie od 50&nbsp;rokov a od 18&nbsp;rokov u ľudí so zvýšeným rizikom. Podávajú sa dve dávky s odstupom dvoch mesiacov, najviac šiestich. Ak je človek imunosuprimovaný alebo ním čoskoro bude, druhú dávku možno podať už o jeden až dva mesiace. Na prevenciu ovčích kiahní určená nie je [6]. Zrýchlená schéma je pre kandidáta s neistým termínom transplantácie podstatná.</p>
<p>Americký poradný výbor ACIP odporúča dve dávky dospelým od 19&nbsp;rokov, ktorí sú alebo budú imunosuprimovaní [11].</p>
<p>Staršia živá vakcína proti pásovému oparu mala v kórejskej kohorte 424&nbsp;príjemcov podobný smer účinku, ak sa podala pred transplantáciou: výskyt za päť rokov bol 3,9&nbsp;% u očkovaných a 13,7&nbsp;% u neočkovaných (aHR 0,18; 95&nbsp;% IS 0,05 až 0,60) [16]. KDIGO dáva prednosť neživej vakcíne [8]. Jej výhodou pred transplantáciou je aj to, že nevyžaduje štvortýždňový odstup pre možnú virémiu. Pacient tak môže zostať aktívny na čakacej listine.</p>
<h3>Dôkazy o účinku po transplantácii</h3>
<p>Randomizovaná štúdia s 264&nbsp;príjemcami obličky, očkovanými 4 až 18&nbsp;mesiacov po transplantácii, potvrdila protilátkovú aj bunkovú odpoveď trvajúcu najmenej rok, bez nárastu rejekcií oproti placebu [12]. Klinický účinok však nemerala. Dlhodobé sledovanie 68&nbsp;účastníkov ukázalo zvýšenú imunitu ešte po štyroch až ôsmich rokoch [13]. Viacerí autori tejto práce sú zamestnancami výrobcu.</p>
<p>Údaje o samotnom ochorení sú observačné, ale zhodujú sa:</p>
<ul>
<li>V bostonskej kohorte 2&nbsp;595&nbsp;príjemcov rôznych orgánov, z toho 1&nbsp;126 obličiek, malo dokončené očkovanie pred transplantáciou o polovicu nižšie riziko pásového oparu (aHR 0,48; 95&nbsp;% IS 0,29 až 0,81). Obe dávky pred transplantáciou však stihlo iba 32&nbsp;% pacientov. Postherpetickú neuralgiu nemal nikto z úplne zaočkovaných [14].</li>
<li>V soulskej kohorte 1&nbsp;761&nbsp;príjemcov obličky vzniklo 78&nbsp;prípadov u neočkovaných a ani jeden u 388 očkovaných (aHR 0,06; 95&nbsp;% IS 0,00 až 0,43). Sledovanie po očkovaní bolo krátke, spolu 398&nbsp;osoborokov [3].</li>
</ul>
<p>Očkovaní pacienti sa od neočkovaných líšia aj v iných ohľadoch, napríklad v prístupe k prevencii. Veľkosť účinku preto môže byť nadhodnotená.</p>
<h2>Miesto antivirotickej profylaxie</h2>
<p>Valganciklovir a ganciklovir podávané proti CMV pôsobia aj na VZV. V španielskej kohorte bol pri profylaxii výskyt pásového oparu v prvom roku nižší, odhad je však veľmi nepresný (aHR 0,08; 95&nbsp;% IS 0,01 až 1,13) [2]. Pri preemptívnom prístupe, keď sa liečba začína až pri dôkaze vírusu, táto vedľajšia ochrana chýba. Po skončení profylaxie zaniká. V kórejskej štúdii dostávalo antivirotickú profylaxiu päť z deviatich sériovo vyšetrovaných príjemcov, čo ďalej obmedzuje výklad ich priaznivého priebehu.</p>
<h2>Návrh pre predtransplantačnú ambulanciu</h2>
<p>Body spájajú citované odporúčania s našou interpretáciou:</p>
<ol>
<li>VZV IgG vyšetriť <strong>pri zaradení</strong>, nie až tesne pred výkonom. Séronegatívny pacient potrebuje čas na živú vakcínu a na štvortýždňový odstup.</li>
<li>Pred živou vakcínou overiť, či pacient neužíva imunosupresiu, napríklad pre glomerulonefritídu, lupus alebo zlyhaný štep.</li>
<li>Séropozitívnemu kandidátovi ponúknuť rekombinantnú vakcínu bez čakania na termín transplantácie. Pri plánovanom žijúcom darcovi zvážiť zrýchlenú schému.</li>
<li>Pozitívne IgG <strong>nezapisovať ako „chránený pred pásovým oparom“</strong>. Presnejší zápis je „prekonaná infekcia VZV, riziko reaktivácie trvá“.</li>
<li>Kto dostane štep pred dokončením očkovania, má mať v prepúšťacej správe uvedené, kedy ho doplniť. Štúdia s príjemcami obličky očkovala od štvrtého mesiaca po výkone.</li>
<li>Pacienta poučiť, že jednostranná bolesť alebo pľuzgiere v jednom dermatóme sú dôvodom ozvať sa v ten istý deň.</li>
</ol>
<p>Podmienky úhrady rekombinantnej vakcíny na Slovensku sme z primárneho zdroja overiť nevedeli. Pred odporúčaním pacientovi ich treba zistiť v aktuálnom zozname kategorizovaných liekov a v príslušnej zdravotnej poisťovni.</p>
<h2>Tri hypotetické situácie</h2>
<p><strong>Séronegatívny kandidát bez imunosupresie.</strong> Tridsaťštyriročný pacient s IgA nefropatiou, hemodialyzovaný štyri mesiace, má VZV IgG negatívne a brat je vhodným darcom. Živá vakcína proti ovčím kiahňam má prednosť pred termínom operácie: medzi poslednou dávkou a transplantáciou majú uplynúť aspoň štyri týždne. ELISPOT by na tomto postupe nič nezmenil, ani keby vyšiel pozitívny.</p>
<p><strong>Séronegatívna kandidátka s imunosupresiou.</strong> Štyridsaťročná žena s lupusovou nefritídou užíva mykofenolát a IgG má negatívne. Živá vakcína je kontraindikovaná. Rekombinantná vakcína na prevenciu ovčích kiahní určená nie je a údajov o jej použití v tejto situácii je málo [10]. Na mieste je konzultácia s infektológom, overenie anamnézy a očkovania, ochrana prostredníctvom zaočkovaných blízkych a vopred dohodnutý postup pri kontakte s ochorením. Práve tu by raz mohol bunkový test pomôcť rozlíšiť stratu protilátok od skutočnej vnímavosti. Dnes na to nie je overený.</p>
<p><strong>Séropozitívny kandidát na čakacej listine.</strong> Šesťdesiatročný pacient čaká na štep od zosnulého darcu a termín nemožno predvídať. Prvú dávku rekombinantnej vakcíny možno podať hneď, druhú o jeden až dva mesiace. V bostonskej kohorte patrilo k očkovaným iba jednou dávkou najviac tých, ktorí ju dostali v poslednom mesiaci pred výkonom [14]. Začali teda neskoro.</p>
<p>Všetky tri situácie sú vymyslené a nenahrádzajú individuálne posúdenie.</p>
<h2>Obmedzenia štúdie</h2>
<ul>
<li>Jedno pracovisko, vzorky vybrané podľa dostupnosti, prierezový dizajn.</li>
<li>Iba deväť séronegatívnych účastníkov, všetci z jednej skupiny.</li>
<li>Úprava iba o vek a pohlavie.</li>
<li>Horná hranica merania 4&nbsp;000&nbsp;SFU, ktorá obmedzila hodnotenie odpovede na CMV.</li>
<li>Klinické výsledky celej skupiny sa nesledovali. Prediktívna hodnota testu sa preto posúdiť nedala.</li>
<li>Očkovaní ľudia chýbajú, takže o odpovedi na vakcínu štúdia nehovorí nič.</li>
</ul>
<h2>Čo priniesie ďalší výskum</h2>
<p>Dánska prospektívna štúdia HINT (NCT05604911) sleduje bunkovú aj protilátkovú odpoveď na rekombinantnú vakcínu u kandidátov a príjemcov obličky v rôznom čase od transplantácie [15]. Mohla by odpovedať na otázku, kedy je očkovanie najúčinnejšie. Na otázku, či sa oplatí merať ELISPOT, bude treba štúdiu, ktorá spojí výsledok testu so skutočnými prípadmi pásového oparu.</p>
<h2>Záver</h2>
<p>Protilátky proti VZV a bunková imunita merajú rôzne veci a zamieňať ich nemožno. ELISPOT tento rozdiel zviditeľnil, klinické rozhodnutie však zatiaľ neposúva. Pred transplantáciou obličky zostávajú rozhodujúce dva jednoduché kroky: včas nájsť séronegatívneho pacienta a séropozitívneho zaočkovať proti pásovému oparu skôr, než sa začne imunosupresia.</p>
<hr>
<h2>Zdroje</h2>
<ol>
<li><em>Seong Hwan Jo, Hyeyoung Lee, Seo-A Park, Hye-Sun Park, Byung Ha Chung, Sun Cheol Park, Young Kyoung You, Eun-Jee Oh. VZV- and CMV-specific cell-mediated immunity in transplant candidates and healthy controls, with exploratory longitudinal assessment after kidney transplantation. Frontiers in immunology. 2026;17:2001430. <a href="https://doi.org/10.3389/fimmu.2026.2001430" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.3389/fimmu.2026.2001430</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/43162619/" target="_blank" rel="noopener noreferrer">PubMed 43162619</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13847830/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Mario Fernández-Ruiz, Julia Origüen, David Lora, Francisco López-Medrano, Esther González, Natalia Polanco, Rafael San Juan, Tamara Ruiz-Merlo, Patricia Parra, Amado Andrés, José María Aguado. Herpes zoster in kidney transplant recipients: protective effect of anti-cytomegalovirus prophylaxis and natural killer cell count. A single-center cohort study. Transplant international. 2018;31(2):187-197. <a href="https://doi.org/10.1111/tri.13076" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1111/tri.13076</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/28940695/" target="_blank" rel="noopener noreferrer">PubMed 28940695</a>.</em></li>
<li><em>Kyungsup Kwon, So Yun Lim, Euijin Chang, Seongman Bae, Hyunwook Kwon, Jiwon Jung, Min Jae Kim, Sung Shin, Yong Pil Chong, Young Hoon Kim, Sang-Ho Choi, Sang-Oh Lee, Sung-Han Kim. Clinical Effectiveness of the Recombinant Zoster Vaccine for Preventing Herpes Zoster in Individuals With Kidney Transplants: A Retrospective Cohort Study. Transplant infectious disease. 2026. <a href="https://doi.org/10.1111/tid.70300" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1111/tid.70300</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/42583900/" target="_blank" rel="noopener noreferrer">PubMed 42583900</a>.</em></li>
<li><em>Christien Rondaan, Anoek A E de Joode, Sander van Assen, Nicolaas A Bos, Ralf Westerhuis, Johanna Westra. Increased incidence of herpes zoster in patients on renal replacement therapy cannot be explained by intrinsic defects of cellular or humoral immunity to varicella-zoster virus. Antiviral research. 2018;158:206-212. <a href="https://doi.org/10.1016/j.antiviral.2018.08.006" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.antiviral.2018.08.006</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/30102958/" target="_blank" rel="noopener noreferrer">PubMed 30102958</a>.</em></li>
<li><em>Christien Rondaan, Anoek A E de Joode, Lei Wang, Mark Siderius, Elisabeth Raveling-Eelsing, Coretta van Leer-Buter, Sander van Assen, Nicolaas A Bos, Johanna Westra. Immune response to varicella-zoster virus before and after renal transplantation. Antiviral research. 2020;183:104938. <a href="https://doi.org/10.1016/j.antiviral.2020.104938" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.antiviral.2020.104938</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/32979400/" target="_blank" rel="noopener noreferrer">PubMed 32979400</a>.</em></li>
<li><em>Európska agentúra pre lieky. Shingrix, súhrn charakteristických vlastností lieku, časti 4.1, 4.2 a 5.1. <a target="_blank" rel="noopener noreferrer" href="https://www.ema.europa.eu/sk/documents/product-information/shingrix-epar-product-information_sk.pdf">slovenské znenie na stránke EMA</a>.</em></li>
<li><em>ClinicalTrials.gov. Assessment of VZV-specific ELISPOT Assay for Predicting VZV Infection in Kidney Transplant Recipients (AVE-KT), NCT02081729. <a target="_blank" rel="noopener noreferrer" href="https://clinicaltrials.gov/study/NCT02081729">záznam v registri</a>.</em></li>
<li><em>Steven J Chadban, Curie Ahn, David A Axelrod, Bethany J Foster, Bertram L Kasiske, Vijah Kher, Deepali Kumar, Rainer Oberbauer, Julio Pascual, Helen L Pilmore, James R Rodrigue, Dorry L Segev, Neil S Sheerin, Kathryn J Tinckam, Germaine Wong, Gregory A Knoll. KDIGO Clinical Practice Guideline on the Evaluation and Management of Candidates for Kidney Transplantation. Transplantation. 2020;104(4S1 Suppl 1):S11-S103. <a href="https://doi.org/10.1097/TP.0000000000003136" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1097/TP.0000000000003136</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/32301874/" target="_blank" rel="noopener noreferrer">PubMed 32301874</a>.</em></li>
<li><em>Marcia M L Kho, Joke M Zuijderwijk, Annemiek A van der Eijk, Ronella de Kuiper, Marieken J Boer-Verschragen, Willem Weimar, Nicole M van Besouw. Humoral and cellular response after varicella vaccination in VZV IgG seronegative kidney transplant candidates. Vaccine. 2017;35(1):71-76. <a href="https://doi.org/10.1016/j.vaccine.2016.11.043" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.vaccine.2016.11.043</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/27899225/" target="_blank" rel="noopener noreferrer">PubMed 27899225</a>.</em></li>
<li><em>Megan A Berman, Richard E Rupp. Disseminated vaccine-induced varicella infection in a kidney transplant recipient. American journal of transplantation. 2023;23(11):1806-1810. <a href="https://doi.org/10.1016/j.ajt.2023.05.034" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.ajt.2023.05.034</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/37286085/" target="_blank" rel="noopener noreferrer">PubMed 37286085</a>.</em></li>
<li><em>Tara C Anderson, Nina B Masters, Angela Guo, Leah Shepersky, Andrew J Leidner, Grace M Lee, Camille N Kotton, Kathleen L Dooling. Use of Recombinant Zoster Vaccine in Immunocompromised Adults Aged ≥19 Years: Recommendations of the Advisory Committee on Immunization Practices - United States, 2022. MMWR. Morbidity and mortality weekly report. 2022;71(3):80-84. <a href="https://doi.org/10.15585/mmwr.mm7103a2" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.15585/mmwr.mm7103a2</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/35051134/" target="_blank" rel="noopener noreferrer">PubMed 35051134</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC8774159/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Peter Vink, Josep Maria Ramon Torrell, Ana Sanchez Fructuoso, Sung-Joo Kim, Sang-Il Kim, Jeff Zaltzman, Fernanda Ortiz, Josep Maria Campistol Plana, Ana Maria Fernandez Rodriguez, Henar Rebollo Rodrigo, Magda Campins Marti, Rafael Perez, Francisco Manuel González Roncero, Deepali Kumar, Yang-Jen Chiang, Karen Doucette, Lissa Pipeleers, Maria Luisa Agüera Morales, Maria Luisa Rodriguez-Ferrero, Antonio Secchi, Shelly A McNeil, Laura Campora, Emmanuel Di Paolo, Mohamed El Idrissi, Marta López-Fauqued, Bruno Salaun, Thomas C Heineman, Lidia Oostvogels, Z-041 Study Group. Immunogenicity and Safety of the Adjuvanted Recombinant Zoster Vaccine in Chronically Immunosuppressed Adults Following Renal Transplant: A Phase 3, Randomized Clinical Trial. Clinical infectious diseases. 2020;70(2):181-190. <a href="https://doi.org/10.1093/cid/ciz177" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1093/cid/ciz177</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/30843046/" target="_blank" rel="noopener noreferrer">PubMed 30843046</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC6938982/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Melinda M Hutton, Peter E Vink, Adrienne Kuxhausen, Manyee Tsang, Ana Sánchez Fructuoso, Tom Robberechts, Rafael Pérez, Jae Berm Park, Fernanda Ortiz, Deepali Kumar, Yang-Jen Chiang, Fatine Atig, Agnes Mwakingwe-Omari, Zoster-073 study group. Long-term immunogenicity and safety of RZV primary vaccination and revaccination in kidney transplant recipients. The Journal of infection. 2026;93(1):106758. <a href="https://doi.org/10.1016/j.jinf.2026.106758" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.jinf.2026.106758</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/42140500/" target="_blank" rel="noopener noreferrer">PubMed 42140500</a>.</em></li>
<li><em>Sara R Rendell, Kelly Farrell, David J Regan, Rie Maurer, Stefan G Tullius, Jamil R Azzi, Nahel Elias, Leonardo V Riella, Anna E Rutherford, Shimul A Shah, Emily D Bethea, Antonio Coppolino, Nathaniel B Langer, Brian C Keller, Eriberto Michel, Gregory D Lewis, Akinobu Itoh, Michael M Givertz, Linda Irwin, Ruanne V Barnabas, Lindsey R Baden, Ann E Woolley. Real-world evaluation of recombinant zoster vaccine uptake and outcomes in solid organ transplant recipients: A retrospective cohort study. American journal of transplantation. 2026. <a href="https://doi.org/10.1016/j.ajt.2026.09.033" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.ajt.2026.09.033</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/42805436/" target="_blank" rel="noopener noreferrer">PubMed 42805436</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC13842505/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Sebastian Rask Hamm, Sunil Kumar Saini, Annemette Hald, Anna V Vaaben, Natasja Wulff Pedersen, Moises Alberto Suarez-Zdunek, Zitta Barrella Harboe, Helle Bruunsgaard, Isik Somuncu Johansen, Carsten Schade Larsen, Claus Bistrup, Henrik Birn, Søren Schwartz Sørensen, Sine Reker Hadrup, Susanne Dam Nielsen. Herpes Virus Infections in Kidney Transplant Patients (HINT) - a prospective observational cohort study. BMC infectious diseases. 2023;23(1):687. <a href="https://doi.org/10.1186/s12879-023-08663-5" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1186/s12879-023-08663-5</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/37845608/" target="_blank" rel="noopener noreferrer">PubMed 37845608</a>. <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10578002/" target="_blank" rel="noopener noreferrer">PubMed Central</a>.</em></li>
<li><em>Si-Ho Kim, Kyungmin Huh, Kyo Won Lee, Jae Berm Park, Woo Seong Huh, Jae-Hoon Ko, Sun Young Cho, Cheol-In Kang, Doo Ryeon Chung, Kyong Ran Peck. Clinical effectiveness of zoster vaccine live in kidney transplant recipients immunized prior to transplantation: a retrospective single-centre cohort study. Clinical microbiology and infection. 2023;29(7):911-917. <a href="https://doi.org/10.1016/j.cmi.2023.02.014" target="_blank" rel="noopener noreferrer">DOI a vydavateľ: 10.1016/j.cmi.2023.02.014</a>. <a href="https://pubmed.ncbi.nlm.nih.gov/36868356/" target="_blank" rel="noopener noreferrer">PubMed 36868356</a>.</em></li>
</ol>
<p><em>Východiskový sekundárny zdroj: ReachMD. VZV IgG and Cellular Immunity Diverge Before Kidney Transplant. 23. 12. 2026. <a href="https://reachmd.com/news/vzv-igg-and-cellular-immunity-diverge-before-kidney-transplant/2489410/" target="_blank" rel="noopener noreferrer">správa ReachMD</a>. Údaje o štúdii sme overili v plnom texte pôvodnej práce.</em></p>
<h3>Súvisiace články</h3>
<ul>
<li><a href="article.php?slug=ockovanie-ckd-transplantacia-oblicky-vakciny-nacasovanie">Očkovanie pri chronickej chorobe obličiek (CKD) a po transplantácii obličky: praktický prehľad vakcín a načasovania</a></li>
<li><a href="article.php?slug=ttv-biomarker-imunosupresia-transplantacia-oblicky">Biomarkerom riadené znižovanie imunosupresie po transplantácii obličky: TTV ako meradlo imunitnej aktivity</a></li>
<li><a href="article.php?slug=belatacept-everolimus-mykofenolat-cmv-transplantacia-obliciek">Belatacept s everolimom alebo s mykofenolátom: riziko CMV po transplantácii obličky</a></li>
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
    'log_prefix' => 'add_vzv-bunkova-imunita-elispot-kandidati-transplantacie-oblicky_article',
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
