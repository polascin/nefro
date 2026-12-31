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
    'title' => 'Depozitá IgG kappa v glomeruloch. Čo vieme o ich pôvode?',
    'slug' => 'pgnmid-depozita-igg-kappa-dokaz-klonu',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => date('Y-m-d H:i:s'),
    'is_top' => 0,
    'excerpt' => 'Pri proliferatívnej glomerulonefritíde môže imunofluorescencia ukázať depozitá imunoglobulínu G s ľahkým reťazcom kappa bez dôkazu reťazca lambda. Aj takýto nález môže zahŕňať protilátky pochádzajúce z viacerých klonov.',
    'content' => <<<'HTML'
<p><strong>Pri proliferatívnej glomerulonefritíde môže imunofluorescencia ukázať depozitá imunoglobulínu G s ľahkým reťazcom kappa bez dôkazu reťazca lambda. Aj takýto nález môže zahŕňať protilátky pochádzajúce z viacerých klonov.</strong></p>
<figure><img src="img/pgnmid-depozita-igg-kappa-dokaz-klonu.webp" alt="Schéma protilátok s odlišnými variabilnými oblasťami pri stene glomerulovej kapiláry" loading="lazy"></figure>
<p>V anamnéze je lymfóm, v moči nefrotická proteinúria a v glomeruloch depozitá s reštrikciou ľahkého reťazca. Súvislosť medzi prekonaným lymfómom a novým ochorením obličiek sa priam ponúka. Na jej potvrdenie by sme však potrebovali vedieť, či bunky pôvodného lymfómu tvorili práve ten imunoglobulín, ktorý sa teraz ukladá v obličke. Kazuistika Martina Tesařa a spolupracovníkov ukazuje, kde sa toto pátranie môže zastaviť. [1]</p>
<h2>Čo sa podarilo preukázať v obličke</h2>
<p>U pacienta v dlhodobej remisii difúzneho veľkobunkového B-lymfómu sa objavili opuchy, zhoršená funkcia obličiek, výrazná proteinúria a erytrocytúria. Koncentrácia zložky komplementu C3 bola znížená. V sére boli zvýšené koncentrácie oboch voľných ľahkých reťazcov pri zachovanom pomere. Monoklonálny imunoglobulín sa v sére ani v moči nedokázal. Prietoková cytometria periférnej krvi nepoukázala na lymfoproliferáciu. [1]</p>
<p>V bioptickej vzorke boli glomeruly zväčšené, s vyššou bunkovosťou mezangia aj endokapilárne, s lobuláciou kapilárnych klbiek a miestami so zdvojením kontúr bazálnej membrány. Imunofluorescencia preukázala depozitá imunoglobulínu G (IgG) v mezangiu a periférne na kapilárnych kľučkách. Zachytila aj zložky komplementu C3 a C1q. Pri vyšetrení ľahkých reťazcov bola reakcia pozitívna pre kappa a negatívna pre lambda. [1]</p>
<p>Autori nález hodnotili ako proliferatívnu glomerulonefritídu s monoklonálnymi imunoglobulínovými depozitmi (PGNMID, z anglického proliferative glomerulonephritis with monoclonal immunoglobulin deposits). V opise biopsie sa uvádza IgG kappa. Konkrétnu podtriedu IgG u tohto pacienta autori v opise neurčili. Častý výskyt podtriedy IgG3 v iných súboroch nás neoprávňuje doplniť ju do jeho nálezu. [1, 2]</p>
<h2>Monotypia a monoklonalita</h2>
<p>Pri bežnom farbení na kappa a lambda sa pýtame, ktorý typ ľahkého reťazca sa v depozitách nachádza. Ľahký reťazec kappa však tvorí veľa rôznych klonov B-lymfocytov. Protilátky sa môžu navzájom líšiť vo variabilných oblastiach, hoci pri rutinnom farbení dávajú rovnaký výsledok. Monotypia opisuje zhodu vyšetrovaných znakov. Monoklonalita je tvrdenie o pôvode imunoglobulínu. [2]</p>
<p>Javaugue a spolupracovníci porovnali nález v obličke s repertoárom imunoglobulínov v kostnej dreni. Klon zodpovedajúci uloženému imunoglobulínu našli u 23 % pacientov. Samotný negatívny výsledok vyšetrenia drene by stále pripúšťal prítomnosť malého klonu pod hranicou detekcie. Podstatný bol preto ďalší krok priamo v tkanive obličky. [2]</p>
<p>V siedmich prípadoch s depozitmi IgG3 kappa bez zisteného klonu vyšetrili aj variabilné oblasti ľahkých reťazcov. Vo všetkých siedmich vzorkách zachytili všetky testované podskupiny variabilnej oblasti kappa. V týchto konkrétnych depozitách tak preukázali rôznorodosť, ktorú pôvodné farbenie na kappa a lambda nemohlo rozlíšiť. Rozsah podrobne vyšetrenej podskupiny je zároveň hranicou, za ktorú sa pri zovšeobecňovaní výsledku nedá ísť. [2]</p>
<p>Autori preto spochybňujú automatické zaradenie takýchto prípadov medzi monoklonálne gamapatie renálneho významu (MGRS, z anglického monoclonal gammopathy of renal significance). Možnú úlohu infekcie pri vzniku niektorých nálezov predkladajú ako hypotézu. V českej kazuistike chýba vyšetrenie variabilných oblastí, a tak v nej nemožno spätne vyhlásiť depozitá ani za polyklonálne. [1, 2]</p>
<h2>Čo možno vyčítať z odpovede na liečbu</h2>
<p>Pri kontrolách spočiatku klesala proteinúria, hoci funkcia obličiek sa zhoršovala. Zobrazovacie vyšetrenie nepotvrdilo relaps lymfómu. Po podaní rituximabu sa funkcia obličiek ani po dvoch mesiacoch nezlepšila. Nasledovala pulzná liečba glukokortikoidmi a potom udržiavacia liečba s postupným znižovaním dávky. Až v ďalšom priebehu autori opisujú stabilizáciu až mierne zlepšenie funkcie obličiek s poklesom proteinúrie. Výsledok hodnotia ako čiastočnú remisiu. [1]</p>
<p>Pri takomto časovom slede sa nedá oddeliť oneskorený účinok rituximabu od účinku glukokortikoidov. Ani priaznivá odpoveď na liečbu zameranú na B-lymfocyty sama osebe nedokazuje, že ochorenie vyvolal jediný klon. [1, 2]</p>
<p>V staršom retrospektívnom súbore Gumbera a spolupracovníkov sa klon podarilo nájsť u 32 % z 19 pacientov. U ostatných sa pri výbere liečby vychádzalo z predpokladaného typu klonu. Spomedzi 16 liečených dosiahlo renálnu odpoveď 88 %. Bez kontrolnej skupiny a bez dnešných možností podrobnejšie rozlíšiť depozitá nevieme, ktorá podskupina mala z konkrétnej liečby prospech. [3]</p>
<p>Pri spoločnom hodnotení s nefropatológom a hematológom má preto význam uviesť v závere oddelene morfologický obraz, presný rozsah vykonaného farbenia a výsledok pátrania po klone. Ak sa klon nájde, zostáva posúdiť zhodu jeho produktu s depozitmi. V tomto prípade by jednoduché spojenie diagnózy prekonaného lymfómu s nálezom IgG kappa takúto zhodu iba predstieralo.</p>
<h2>Literatúra</h2>
<ol>
<li><small><em>Martin Tesař, Martin Havrda, Karolína Krátká, Renáta Lažanská, Michal Sýkora, Eva Honsová, Ivan Rychlík. Proliferativní glomerulonefritida s monoklonálními imunoglobulinovými depozity aneb jak odhalit a léčit monoklonální mimikry. Postgraduální nefrologie. 2026;24(4):27-28. <a href="https://www.postgradualninefrologie.cz/cislo-xxiv-4/proliferativni-glomerulonefritida-s-monoklonalnimi-imunoglobulinovymi-depozity-a/" target="_blank" rel="noopener noreferrer">Plný text u vydavateľa</a></em></small></li>
<li><small><em>Vincent Javaugue, Virginie Pascal, Samih H Nasr, Sébastien Bender, Paco Derouault, Surendra Dasari, Benjamin J Madden, M Cristine Charlesworth, Lionel Karlin, Céline Lebas, Marc Ulrich, Viviane Gnemmi, Jean-Michel Goujon, Murielle Roussel, Arnaud Jaccard, Nelson Leung, Christophe Sirac, Frank Bridoux. Revisiting proliferative glomerulonephritis with monoclonal immunoglobulin deposits through immunoglobulin repertoire sequencing. Kidney Int. 2025;108(6):1146-1157. <a href="https://doi.org/10.1016/j.kint.2025.07.039" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2025.07.039</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/41005569/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253825007513" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://europepmc.org/article/MED/41005569" target="_blank" rel="noopener noreferrer">Europe PMC</a></em></small></li>
<li><small><em>Ramnika Gumber, Jordana B Cohen, Matthew B Palmer, Sidney M Kobrin, Dan T Vogl, Alan G Wasserstein, Sunita D Nasta, Melissa B Bleicher, Roy D Bloom, Laura Dember, Adam Cohen, Brendan M Weiss, Jonathan J Hogan. A clone-directed approach may improve diagnosis and treatment of proliferative glomerulonephritis with monoclonal immunoglobulin deposits. Kidney Int. 2018;94(1):199-205. <a href="https://doi.org/10.1016/j.kint.2018.02.020" target="_blank" rel="noopener noreferrer">DOI 10.1016/j.kint.2018.02.020</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/29759418/" target="_blank" rel="noopener noreferrer">PubMed</a> · <a href="https://linkinghub.elsevier.com/retrieve/pii/S0085253818302114" target="_blank" rel="noopener noreferrer">Vydavateľ</a> · <a href="https://europepmc.org/article/MED/29759418" target="_blank" rel="noopener noreferrer">Europe PMC</a></em></small></li>
</ol>
HTML,
]];

$result = upsertArticles($pdo, $articles, 'odborne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'add_pgnmid-depozita-igg-kappa-dokaz-klonu_article',
]);
echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) . PHP_EOL;
exit(empty($result['errors']) && $result['queued'] === 0 ? 0 : 1);
