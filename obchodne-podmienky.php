<?php

declare(strict_types=1);
/**
 * obchodne-podmienky.php — Obchodné podmienky predaja publikácií
 * ────────────────────────────────────────────────────────────────────────────
 * Samostatný dokument, zámerne oddelený od terms.php. Podmienky používania
 * upravujú prístup k webu a kontu; tu ide o kúpnu zmluvu na digitálny obsah
 * uzatváranú na diaľku, ktorá má vlastné povinné informácie (identifikácia
 * predávajúceho, cena, dodanie, odstúpenie od zmluvy, reklamácie, ADR).
 * Vďaka tomu sa pri zmene cenníka nemusí prečíslovať verzia Podmienok
 * používania ani rozosielať oznámenie o zmene právnych dokumentov.
 */

require_once __DIR__ . '/legal_data.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/publications_common.php';

$info   = legalInfo();
$seller = publicationSeller();
$bank   = publicationBankAccount();

// Verzia a účinnosť žijú v publications_common.php — zapisujú sa ku každej
// objednávke (consent_terms_version), takže nesmú byť len v tejto stránke.

$pageLastUpdated = formatUserDateTime(PUBLICATION_TERMS_EFFECTIVE_DATE, 'd.m.Y');

$legalTitle       = 'Obchodné podmienky predaja publikácií';
$legalDescription = 'Obchodné podmienky predaja elektronických publikácií (e-knihy) na portáli '
    . 'Nefro-projekt Slovensko: cena, platba, dodanie digitálneho obsahu, odstúpenie '
    . 'od zmluvy, reklamácie a licencia na použitie.';
$legalSlug        = 'obchodne-podmienky.php';
$legalHeaderTitle = 'Obchodné podmienky predaja publikácií';
$legalHeaderIntro = 'Elektronické publikácie (e-knihy)';

include 'legal_head.php';
?>

    <main id="main-content" class="container main-content main-content--single-col" role="main">
        <div class="content-wrapper">
            <article class="primary-article legal-article">
                <header>
                    <h2>Obchodné podmienky predaja publikácií</h2>
                    <p class="meta">
                        <?= htmlspecialchars($seller['name'], ENT_QUOTES, 'UTF-8') ?>
                        · Verzia <?= htmlspecialchars(PUBLICATION_TERMS_VERSION, ENT_QUOTES, 'UTF-8') ?>
                        · Účinné od&nbsp;
                        <time datetime="<?= htmlspecialchars(PUBLICATION_TERMS_EFFECTIVE_DATE, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($pageLastUpdated, ENT_QUOTES, 'UTF-8') ?></time>
                    </p>
                    <p>
                        Tieto obchodné podmienky upravujú predaj elektronických publikácií
                        (e-knihy, ďalej len „publikácia“) prostredníctvom stránky
                        <a href="publikacie.php">Publikácie</a> na webovej lokalite
                        <code><?= htmlspecialchars($info['url'], ENT_QUOTES, 'UTF-8') ?></code>.
                        Na ostatné používanie lokality sa vzťahujú
                        <a href="/terms">Podmienky používania</a>; spracúvanie osobných údajov
                        popisujú <a href="/privacy">Zásady ochrany osobných údajov</a>.
                    </p>
                </header>

                <section class="legal-callout" aria-labelledby="pub-terms-disclaimer-heading">
                    <h3 id="pub-terms-disclaimer-heading">Dôležité zdravotnícke upozornenie</h3>
                    <p>
                        Odborné publikácie majú <strong>informačný a vzdelávací charakter</strong> a sú
                        určené zdravotníckym pracovníkom a informovaným pacientom.
                        <strong>Nenahrádzajú odborný lekársky úsudok, vyšetrenie, diagnózu
                        ani liečbu.</strong> Dávkovanie liekov, indikácie a klinické odporúčania
                        si vždy overte v aktuálnom primárnom zdroji. Obsah zachytáva stav poznania
                        v čase vydania a neskôr sa nemusí aktualizovať.
                    </p>
                </section>

                <h3>1. Predávajúci</h3>
                <p>
                    Publikácie predáva <strong><?= htmlspecialchars($seller['name'], ENT_QUOTES, 'UTF-8') ?></strong>,
                    IČO <?= htmlspecialchars($seller['companyId'], ENT_QUOTES, 'UTF-8') ?>,
                    DIČ <?= htmlspecialchars($seller['taxId'], ENT_QUOTES, 'UTF-8') ?>,
                    s miestom podnikania
                    <?= htmlspecialchars($seller['address'], ENT_QUOTES, 'UTF-8') ?>,
                    <?= htmlspecialchars($seller['establishment'], ENT_QUOTES, 'UTF-8') ?>
                    (ďalej len „predávajúci“).
                </p>
                <p>
                    Kontakt pre objednávky, otázky, reklamácie aj odstúpenie od zmluvy:
                    <a href="mailto:<?= htmlspecialchars($seller['email'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($seller['email'], ENT_QUOTES, 'UTF-8') ?></a>.
                    Telefón: <?= htmlspecialchars($seller['phone'], ENT_QUOTES, 'UTF-8') ?>.
                    Komunikácia prebieha v slovenčine.
                </p>
                <p>
                    Zapísaný v <?= htmlspecialchars($seller['registerName'], ENT_QUOTES, 'UTF-8') ?>,
                    registračný orgán <?= htmlspecialchars($seller['registerNumber'], ENT_QUOTES, 'UTF-8') ?>.
                </p>
                <p>
                    <strong><?= htmlspecialchars($seller['vatNote'], ENT_QUOTES, 'UTF-8') ?></strong>
                    K uvedenej cene sa teda nepripočítava daň z pridanej hodnoty.
                </p>

                <h3>2. Predmet predaja</h3>
                <p>
                    Predmetom predaja je <strong>digitálny obsah</strong>: elektronická
                    publikácia dodávaná v súboroch bez technických prostriedkov ochrany
                    (bez DRM). Na stránke každej publikácie je uvedený jej názov, vydanie,
                    rozsah, dostupné formáty a veľkosti súborov.
                </p>
                <p>
                    Publikácie zostavujú obsah, ktorý je na portáli dostupný bezplatne. Ich
                    pridanou hodnotou je zoradenie, jazyková korektúra, zjednotenie terminológie,
                    obsah s vnútornými odkazmi a možnosť čítať celok offline alebo v tlači.
                    Kúpa publikácie nie je podmienkou prístupu k obsahu portálu;
                    ten zostáva voľne dostupný bez platobnej steny.
                </p>
                <p>
                    <strong>Technické požiadavky.</strong> PDF otvorí akýkoľvek prehliadač PDF.
                    EPUB vyžaduje čítačku alebo aplikáciu na čítanie elektronických kníh,
                    AZW3 čítačku Amazon Kindle
                    a ODT program LibreOffice či OpenOffice. Pre prístup k súborom je potrebné
                    internetové pripojenie a funkčná e-mailová adresa.
                </p>

                <h3>3. Cena</h3>
                <p>
                    Cena konkrétnej publikácie a vybraných formátov je uvedená na jej
                    predajnej stránke a v súhrne objednávky pred jej odoslaním.
                    Pri odborných vydaniach SK Nefro Báza je cena jedného formátu
                    <strong><?= htmlspecialchars(formatPublicationPrice(PUBLICATION_PRICE_SINGLE), ENT_QUOTES, 'UTF-8') ?></strong>
                    a pri dvoch a viac formátoch sa uplatní balíková cena
                    <strong><?= htmlspecialchars(formatPublicationPrice(PUBLICATION_PRICE_BUNDLE), ENT_QUOTES, 'UTF-8') ?></strong>.
                    Pri beletrii môže byť cena odlišná; e-kniha Marža z krvi stojí
                    <strong><?= htmlspecialchars(formatPublicationPrice(publicationPriceFor(['pdf'], findPublication('marza-z-krvi'))), ENT_QUOTES, 'UTF-8') ?></strong> za ľubovoľný výber dostupných formátov.
                    Ceny sú konečné a vrátane všetkých daní;
                    k cene sa neúčtuje poštovné ani iné náklady na dodanie, keďže obsah
                    sa dodáva elektronicky.
                </p>
                <p>
                    Cena je uvedená v eurách (EUR). Pri platbe zo zahraničia môže vaša banka
                    účtovať vlastné poplatky za prevod; tie nie sú súčasťou ceny publikácie
                    a nesie ich kupujúci.
                </p>

                <h3>4. Objednávka a uzatvorenie zmluvy</h3>
                <p>
                    Objednávku podáte vyplnením formulára na stránke publikácie. Povinným údajom
                    je e-mailová adresa; potrebujeme ju na doručenie platobných pokynov aj samotnej
                    publikácie. Registrácia na portáli sa nevyžaduje. Fakturačné údaje (meno, firma,
                    IČO, DIČ, adresa) sú voliteľné; vyplňte ich, ak potrebujete doklad na firmu.
                </p>
                <p>
                    Odoslaním formulára vzniká objednávka, ktorú predávajúci bezodkladne potvrdí
                    e-mailom s platobnými pokynmi vrátane variabilného symbolu. Pred odoslaním
                    objednávky máte možnosť skontrolovať a opraviť zadané údaje; údaje neskôr
                    opravíte odpoveďou na potvrdzovací e-mail.
                </p>
                <p>
                    <strong>Kúpna zmluva je uzatvorená pripísaním platby</strong> na účet
                    predávajúceho. Samotná objednávka vás k ničomu nezaväzuje: ak nezaplatíte,
                    nič sa nedeje a objednávka po
                    <?= (int) PUBLICATION_PAYMENT_DAYS ?> dňoch zanikne.
                </p>

                <h3>5. Platba</h3>
                <p>
                    Základným spôsobom platby je <strong>bankový prevod v eurách</strong>
                    na účet predávajúceho:
                </p>
                <div class="info-box-blue">
                    <dl class="donate-bank">
                        <dt>Príjemca</dt>
                        <dd><?= htmlspecialchars($bank['recipient'], ENT_QUOTES, 'UTF-8') ?></dd>
                        <dt>IBAN</dt>
                        <dd><code><?= htmlspecialchars($bank['iban_pretty'], ENT_QUOTES, 'UTF-8') ?></code></dd>
                        <dt>SWIFT / BIC</dt>
                        <dd><code><?= htmlspecialchars($bank['swift'], ENT_QUOTES, 'UTF-8') ?></code></dd>
                        <dt>Banka</dt>
                        <dd><?= htmlspecialchars($bank['bank_name'], ENT_QUOTES, 'UTF-8') ?>,
                            <?= htmlspecialchars($bank['bank_address'], ENT_QUOTES, 'UTF-8') ?></dd>
                        <dt>Kód krajiny</dt>
                        <dd><?= htmlspecialchars($bank['country'], ENT_QUOTES, 'UTF-8') ?></dd>
                    </dl>
                </div>
                <p>
                    <strong>Variabilný symbol je povinný</strong>; bez neho predávajúci nedokáže
                    platbu priradiť k objednávke. Dostanete ho v e-maile s platobnými pokynmi
                    a nájdete ho aj na stránke objednávky spolu s QR kódom, ktorý predvyplní
                    platbu v aplikácii vašej banky.
                </p>
                <p>
                    Okrem prevodu môžete zaplatiť aj <strong>platobnou kartou, cez Apple Pay
                    alebo Google Pay</strong> (platobná brána Stripe), <strong>PayPalom</strong>,
                    <strong>Revolutom</strong>, <strong>cez Ko-fi</strong>, <strong>Viamom</strong>
                    (platba na telefónne číslo) alebo <strong>kryptomenou</strong> (Uphold).
                    Konkrétne odkazy sú na stránke objednávky. Tieto platby spracúvajú uvedené
                    poskytovatelia platobných služieb podľa vlastných podmienok; predávajúci od
                    nich dostane len informáciu o prijatej platbe.
                </p>
                <p>
                    Pri Stripe a PayPale sa číslo objednávky prenesie automaticky. Pri ostatných
                    kanáloch ho prosím <strong>uveďte do poznámky alebo popisu platby</strong>;
                    bez neho musí predávajúci platbu dohľadávať ručne a dodanie sa zdrží.
                    Cena publikácie sa týmto nemení; prípadné poplatky svojej banky alebo
                    peňaženky nesie kupujúci.
                </p>
                <p>
                    <strong>Na tomto portáli sa nespracúvajú platobné údaje.</strong> Platbu
                    vykonávate vo svojej banke alebo u vybraného poskytovateľa platobných služieb;
                    predávajúci nezískava čísla platobných kariet ani prihlasovacie údaje
                    do internetbankingu.
                </p>

                <h3>6. Dodanie digitálneho obsahu</h3>
                <p>
                    Po pripísaní platby a jej spárovaní podľa variabilného symbolu (zvyčajne
                    do jedného pracovného dňa) predávajúci odošle publikáciu na e-mailovú
                    adresu z objednávky. Súbory, ktoré sa zmestia do limitu veľkosti prílohy
                    poštového servera, prídu <strong>priamo v prílohe e-mailu</strong>;
                    objemnejšie súbory sprístupní predávajúci na <strong>stránke objednávky</strong>,
                    ktorej odkaz máte v e-maile. Táto stránka slúži na stiahnutie aj vtedy,
                    ak sa príloha v pošte stratí.
                </p>
                <p>
                    Prístup na stiahnutie je platný
                    <?= (int) round(PUBLICATION_ACCESS_DAYS / 365) ?> roky od potvrdenia platby,
                    s limitom <?= (int) PUBLICATION_DOWNLOAD_MAX ?> stiahnutí. Ak prístup
                    vyprší, limit vyčerpáte alebo odkaz stratíte, napíšte predávajúcemu
                    s variabilným symbolom a prístup bude obnovený bez ďalšej platby.
                </p>
                <p>
                    Ak publikácia nedorazí do troch pracovných dní od úhrady, skontrolujte prosím
                    aj priečinok nevyžiadanej pošty (e-mail s prílohou desiatok megabajtov
                    niektoré filtre odkladajú) a potom nás kontaktujte.
                </p>

                <h3>7. Licencia na použitie</h3>
                <p>
                    Kúpou získavate <strong>nevýhradné, neprenosné právo používať publikáciu
                    na vlastné osobné, študijné a profesijné účely</strong>, a to na
                    neobmedzený čas a na akomkoľvek počte vlastných zariadení. Súbory môžete
                    tlačiť pre svoju potrebu a vytvárať si z nich výpisky a poznámky.
                </p>
                <p>
                    Bez písomného súhlasu predávajúceho nie je dovolené publikáciu ani jej časti
                    ďalej rozširovať, sprístupňovať verejnosti, zdieľať v súborových službách,
                    ďalej predávať, prenajímať ani používať na čerpanie údajov (text and data
                    mining) či trénovanie modelov umelej inteligencie. Výhrada práv na čerpanie
                    údajov podľa čl. 4 ods. 3 smernice (EÚ) 2019/790 a § 51c autorského zákona
                    sa vzťahuje aj na publikácie. Súbory neobsahujú DRM, prosíme preto
                    o korektnosť: výnos z publikácií drží zvyšok portálu voľne dostupný
                    bez platobnej steny a bez reklám.
                </p>
                <p>
                    Citovanie v rozsahu zvyklostí (s uvedením názvu publikácie a autora) je
                    v súlade s autorským zákonom dovolené a vítané.
                </p>

                <h3>8. Odstúpenie od zmluvy</h3>
                <p>
                    Ak ste <strong>spotrebiteľ</strong>, máte pri zmluvách uzatvorených na diaľku
                    právo odstúpiť od zmluvy do <strong>14 dní</strong> bez uvedenia dôvodu.
                </p>
                <div class="info-box-yellow">
                    <p>
                        <strong>Pri digitálnom obsahu toto právo zaniká začatím dodávania</strong>,
                        ak ste pred uplynutím 14-dňovej lehoty udelili výslovný súhlas so
                        začatím dodávania, vyhlásili, že ste boli riadne poučení o strate práva,
                        a predávajúci vám poskytol potvrdenie uzavretej zmluvy na trvanlivom
                        médiu. Obe vyhlásenia, ich čas a verziu podmienok dostanete v e-maile
                        s potvrdením objednávky. Bez týchto podmienok právo nezaniká.
                    </p>
                </div>
                <p>
                    Ak ste súhlas s okamžitým dodaním neudelili alebo vám publikácia ešte nebola
                    sprístupnená, odstúpenie oznámte e-mailom na
                    <a href="mailto:<?= htmlspecialchars($seller['email'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($seller['email'], ENT_QUOTES, 'UTF-8') ?></a>
                    s uvedením variabilného symbolu. Postačuje jednoznačne formulované vyhlásenie;
                    formulár nie je povinný. Predávajúci vám vráti prijaté platby do
                    14 dní od doručenia oznámenia. Použije rovnaký spôsob, akým ste
                    platili, pokiaľ sa s vami nedohodne na inom spôsobe bez poplatkov pre vás.
                </p>
                <p>
                    Ak ste nakupovali <strong>ako podnikateľ</strong> (uviedli ste IČO),
                    právo na odstúpenie od zmluvy podľa spotrebiteľských predpisov sa na vás
                    nevzťahuje.
                </p>

                <h3>9. Reklamácie a vady digitálneho obsahu</h3>
                <p>
                    Predávajúci zodpovedá za to, že dodaný digitálny obsah zodpovedá opisu
                    na stránke publikácie (formáty, rozsah a obsah). Ak je súbor poškodený,
                    neúplný, nedá sa otvoriť alebo nezodpovedá opisu, oznámte to e-mailom
                    na <a href="mailto:<?= htmlspecialchars($seller['email'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($seller['email'], ENT_QUOTES, 'UTF-8') ?></a>
                    s uvedením variabilného symbolu a popisom problému.
                </p>
                <p>
                    Spotrebiteľ má právo žiadať uvedenie digitálneho obsahu do súladu. Predávajúci
                    nápravu zabezpečí bezplatne, v primeranej lehote a bez závažných ťažkostí.
                    Ak náprava nie je možná, nebola vykonaná riadne alebo ide o závažnú vadu,
                    spotrebiteľ má podľa zákonných podmienok právo na primerané zníženie ceny
                    alebo odstúpenie od zmluvy. Tým nie je dotknuté právo na náhradu škody.
                    Predávajúci poskytne aj aktualizácie potrebné na zachovanie súladu počas
                    doby, počas ktorej ich môže spotrebiteľ rozumne očakávať. Pri posudzovaní
                    kompatibility sa vychádza z technických požiadaviek oznámených pred nákupom;
                    toto ustanovenie neobmedzuje zákonné práva spotrebiteľa.
                </p>
                <p>
                    Predávajúci nezodpovedá za rozhodnutia prijaté na základe obsahu publikácie;
                    platí zdravotnícke upozornenie vyššie.
                </p>

                <h3>10. Alternatívne riešenie sporov</h3>
                <p>
                    Ak nie ste s vybavením reklamácie spokojní alebo sa domnievate, že predávajúci
                    porušil vaše práva, môžete sa naň najprv obrátiť so žiadosťou o nápravu
                    (e-mailom). Ak na ňu predávajúci odpovie zamietavo alebo neodpovie do 30 dní,
                    máte ako spotrebiteľ právo podať <strong>návrh na alternatívne riešenie
                    sporu</strong> subjektu ADR podľa zákona č. 391/2015 Z. z., napríklad
                    Slovenskej obchodnej inšpekcii
                    (<a href="https://www.soi.sk/" target="_blank" rel="noopener noreferrer">soi.sk</a>).
                    Zoznam subjektov ADR vedie Ministerstvo hospodárstva SR. Návrh možno podať
                    aj elektronicky. Využitie ADR nevylučuje obrátiť sa na súd.
                </p>
                <p>
                    Orgánom dozoru je
                    <strong><?= htmlspecialchars($seller['supervisoryAuthority'], ENT_QUOTES, 'UTF-8') ?></strong>
                    (<a href="<?= htmlspecialchars($seller['supervisoryAuthorityUrl'], ENT_QUOTES, 'UTF-8') ?>"
                        target="_blank" rel="noopener noreferrer">soi.sk</a>),
                    príslušný podľa miesta podnikania predávajúceho.
                    Adresa orgánu dozoru:
                    <?= htmlspecialchars($seller['supervisoryAuthorityAddress'], ENT_QUOTES, 'UTF-8') ?>.
                </p>

                <h3>11. Osobné údaje</h3>
                <p>
                    Na vybavenie objednávky spracúva predávajúci e-mailovú adresu a voliteľne
                    vyplnené fakturačné údaje, ďalej variabilný symbol, sumu, vybrané formáty
                    a stav objednávky, čas oboch potvrdených súhlasov s verziou týchto
                    podmienok, IP adresu a prehliadač pri podaní objednávky (ochrana pred
                    zneužitím formulára) a evidenciu stiahnutí. Právnym základom je plnenie
                    zmluvy (čl. 6 ods. 1 písm. b GDPR), pri účtovných a daňových dokladoch
                    a pri doklade o súhlase s okamžitým dodaním plnenie zákonnej povinnosti
                    (písm. c), a pri obrane prípadných nárokov oprávnený záujem (písm. f).
                </p>
                <p>
                    <strong>Doby uchovávania sa líšia podľa údaja</strong>; nie všetko sa drží
                    10 rokov. Zaplatená objednávka ako účtovný doklad vrátane dokladu o súhlasoch
                    10 rokov; neuhradená alebo zrušená objednávka 90 dní; IP adresa a prehliadač
                    90 dní (potom sa z objednávky odstránia); prístup na stiahnutie 2 roky
                    a podrobnosti o stiahnutiach 4 roky, potom zostáva len ich počet.
                    Úplný prehľad vrátane vašich práv je v
                    <a href="/privacy">Zásadách ochrany osobných údajov</a>.
                </p>
                <p>
                    Pri platbe kartou alebo peňaženkou vystupujú platobné služby ako
                    <strong>samostatní prevádzkovatelia</strong>, nie ako sprostredkovatelia
                    predávajúceho; určujú vlastné účely (vykonanie platby, prevencia podvodov,
                    povinnosti podľa predpisov o platobných službách). Pri Stripe sa im prenáša
                    vaša e-mailová adresa a číslo objednávky, pri PayPale číslo objednávky
                    a suma; pri ostatných kanáloch im predávajúci neposiela nič a spojenie
                    vytvára váš prehliadač alebo aplikácia.
                </p>
                <p>
                    Objednávka <strong>neznamená prihlásenie na odber noviniek</strong>;
                    newsletter je samostatný a dobrovoľný. Podrobnosti vrátane vašich práv
                    nájdete v <a href="/privacy">Zásadách ochrany osobných údajov</a>.
                </p>

                <h3>12. Záverečné ustanovenia</h3>
                <p>
                    Zmluvný vzťah sa riadi právom
                    <?= htmlspecialchars($info['jurisdiction'], ENT_QUOTES, 'UTF-8') ?>.
                    Ak ste spotrebiteľ, nie sú tým dotknuté práva, ktoré vám priznáva právo
                    štátu vášho obvyklého pobytu.
                </p>
                <p>
                    Predávajúci môže tieto obchodné podmienky meniť; na už uzatvorenú zmluvu sa
                    vždy vzťahuje znenie platné v čase podania objednávky. Aktuálne znenie je
                    vždy na tejto stránke s uvedením verzie a dátumu účinnosti.
                </p>
                <p>
                    Zmluva sa uzatvára v slovenskom jazyku a predávajúci ju archivuje
                    v elektronickej podobe.
                </p>

                <div class="form-actions">
                    <a href="publikacie.php" class="btn-primary">Katalóg publikácií</a>
                    <a href="index.php" class="btn-secondary">Späť na úvod</a>
                </div>

                <?php $legalCurrent = 'obchodne-podmienky'; include 'legal_related.php'; ?>
            </article>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>
