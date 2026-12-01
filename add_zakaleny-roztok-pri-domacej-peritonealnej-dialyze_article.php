<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}
require_once __DIR__ . '/db_config.php';
require_once __DIR__ . '/article_publisher.php';

if (!(($pdo ?? null) instanceof PDO)) {
    throw new RuntimeException('Databázové pripojenie nie je dostupné.');
}

$articles = [[
    'title' => 'Zakalený roztok pri domácej peritoneálnej dialýze? Zavolajte hneď',
    'slug' => 'zakaleny-roztok-pri-domacej-peritonealnej-dialyze',
    'author' => 'MUDr. Ľubomír Polaščín',
    'published_at' => '2026-11-28 16:32:00',
    'is_top' => 0,
    'excerpt' => 'Aj jediný zakalený vak môže byť prvým príznakom zápalu pobrušnice. Kedy zavolať do strediska, čo povedať pri telefonáte a prečo si vak ponechať.',
    'content' => <<<'HTML'
<p><strong>Ak je vypustený roztok zakalený, hneď zavolajte svojmu dialyzačnému tímu, aj keď vás nič nebolí a nemáte horúčku.</strong> Nečakajte na ďalšiu výmenu. Večer, v noci alebo cez víkend použite pohotovostný kontakt svojho strediska.</p>
<figure><img src="img/zakaleny-roztok-pri-domacej-peritonealnej-dialyze-original.png" alt="Cez číry roztok vo vaku vľavo vidno tmavú čiaru. Cez zakalený roztok vo vaku vpravo ju nevidno."><figcaption>Po každej výmene si všimnite, či je vypustený roztok číry.</figcaption></figure>
<h2>Čo urobiť s prvým zakaleným vakom</h2>
<p>Vak ponechajte uzavretý. Pri telefonáte povedzte, kedy ste si zákal všimli, či vás bolí brucho, máte horúčku alebo vám je nevoľno. Dialyzačný tím vám povie, kam máte prísť a ako priniesť vak na vyšetrenie.</p>
<h2>Prečo záleží na čase</h2>
<p>Zákal môže byť prvým príznakom peritonitídy, teda zápalu pobrušnice. Pobrušnica je tenká blana, ktorá vystiela brušnú dutinu a pokrýva brušné orgány. Zákal má aj iné príčiny, ale kým tím zápal nevylúči, postupuje ako pri podozrení na peritonitídu. <strong>Aj pri novej bolesti brucha zavolajte hneď, hoci je vypustený roztok číry.</strong></p>
<p>V laboratóriu spočítajú biele krvinky vo vypustenom roztoku a vyšetria, či v ňom rastú mikroorganizmy. Pri podozrení na infekciu má tím začať liečbu antibiotikami čo najskôr po odbere vzorky. Na výsledok kultivácie sa nečaká.</p>
<p>V austrálskej štúdii PROMPT sledovali 159 epizód peritonitídy. U pacientov, ktorí prišli do nemocnice, sa dlhšie čakanie na prvú dávku antibiotika spájalo s vyššou pravdepodobnosťou odstránenia dialyzačného katétra alebo úmrtia do 30 dní. Išlo o pozorovanie bežnej starostlivosti. Z výsledku nemožno určiť, ako jednotlivého pacienta ovplyvní hodina čakania doma.</p>
<h2>Zdroje</h2>
<p><small><em>Li PK, Chow KM, Cho Y, Fan S, Figueiredo AE, Harris T, Kanjanabuch T, Kim YL, Madero M, Malyszko J, Mehrotra R, Okpechi IG, Perl J, Piraino B, Runnegar N, Teitelbaum I, Wong JK, Yu X, Johnson DW. ISPD peritonitis guideline recommendations: 2022 update on prevention and treatment. Peritoneal Dialysis International. 2022;42(2):110-153. <a href="https://doi.org/10.1177/08968608221080586">DOI</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/35264029/">PubMed</a> · <a href="https://journals.sagepub.com/doi/10.1177/08968608221080586">Vydavateľ</a>.</em></small></p>
<p><small><em>Muthucumarana K, Howson P, Crawford D, Burrows S, Swaminathan R, Irish A. The Relationship Between Presentation and the Time of Initial Administration of Antibiotics With Outcomes of Peritonitis in Peritoneal Dialysis Patients: The PROMPT Study. Kidney International Reports. 2016;1(2):65-72. <a href="https://doi.org/10.1016/j.ekir.2016.05.003">DOI</a> · <a href="https://pubmed.ncbi.nlm.nih.gov/29142915/">PubMed</a> · <a href="https://www.sciencedirect.com/science/article/pii/S2468024916300092">Vydavateľ</a>.</em></small></p>
<p><small><em>University Health Network, Toronto General Hospital. <a href="https://www.uhn.ca/Medicine/Clinics/Home_Peritoneal_Dialysis/Documents/HomePeritonealDialysis_manual.pdf">Home Peritoneal Dialysis Unit Patient Manual</a>. 13. vydanie, január 2026, kapitola o peritonitíde. Cambridge University Hospitals. <a href="https://www.cuh.nhs.uk/patient-information/peritoneal-dialysis-pd-peritonitis-information/">Peritoneal Dialysis (PD): Peritonitis Information</a>. Verzia 6, máj 2025.</em></small></p>
HTML,
]];
$result = upsertArticles($pdo, $articles, 'popularne', [
    'enqueue_newsletter' => false,
    'regenerate_pdf' => true,
    'log_prefix' => 'zakaleny-roztok',
]);
echo json_encode($result, JSON_UNESCAPED_UNICODE), PHP_EOL;
exit(empty($result['errors']) ? 0 : 1);
