<?php

declare(strict_types=1);

/**
 * P1 autori: hydratácia contentu len pre unmapped slugy musí zachovať identity
 * oproti načítaniu s plným contentom. Beží na pamäťovej SQLite so syntetickými
 * riadkami. Produkčnú databázu neotvára.
 *
 * Chýbajúca konfigurácia v db_config.php musí skončiť kódom 1. Inak by
 * izolovaný beh (NEFRO_ENV_PATH bez údajov DB) vypísal chybu a prešiel.
 */

if (getenv('NEFRO_PARITY_PROBE') === 'fail-config') {
    require_once dirname(__DIR__) . '/db_config.php';
    fwrite(STDERR, "Author identity parity: db_config pokračoval po neúplnej konfigurácii.\n");
    exit(2);
}

$checks = 0;
function authorParityTest(bool $ok, string $message): void
{
    global $checks;
    ++$checks;
    if (!$ok) {
        throw new RuntimeException($message);
    }
}

/**
 * Dve slová po najmenej štyroch písmenách, celé veľkými. Iniciály (G.K. LO) nie.
 */
function authorParityShoutedPair(string $name): bool
{
    if ($name === '' || $name !== mb_strtoupper($name, 'UTF-8')) {
        return false;
    }

    $longWords = 0;
    foreach (preg_split('/\s+/u', trim($name)) ?: [] as $word) {
        $letters = preg_replace('/[^\p{L}]/u', '', $word) ?? '';
        if (mb_strlen($letters, 'UTF-8') >= 4) {
            ++$longWords;
        }
    }

    return $longWords >= 2;
}

function authorParityProbeConfigFailure(): void
{
    $ini = tempnam(sys_get_temp_dir(), 'nefro-parity-ini-');
    if ($ini === false) {
        throw new RuntimeException('Author identity parity: nepodarilo sa pripraviť skúšobnú konfiguráciu.');
    }
    file_put_contents($ini, "APP_ENV=test\n");

    /** @var array<string, string> $env */
    $env = getenv();
    $env['NEFRO_ENV_PATH'] = $ini;
    $env['NEFRO_PARITY_PROBE'] = 'fail-config';

    $process = proc_open(
        [PHP_BINARY, __FILE__],
        [1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
        $pipes,
        null,
        $env
    );
    if (!is_resource($process)) {
        @unlink($ini);
        throw new RuntimeException('Author identity parity: nepodarilo sa spustiť skúšku konfigurácie.');
    }

    $stdout = stream_get_contents($pipes[1]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    $code = proc_close($process);
    @unlink($ini);

    authorParityTest($code === 1, "Neúplná konfigurácia DB musí skončiť kódom 1, nie {$code}.");
    authorParityTest(
        is_string($stdout) && str_contains($stdout, 'Databázová konfigurácia je nekompletná.'),
        'Neúplná konfigurácia DB musí vypísať pôvodnú správu.',
    );
}

authorParityProbeConfigFailure();

define('NEFRO_DB_SKIP_CONNECT', true);
require_once dirname(__DIR__) . '/db_config.php';

$src = (string) file_get_contents(dirname(__DIR__) . '/db_config.php');
authorParityTest(
    str_contains($src, 'function hydrateArticleContentForUnmappedAuthors'),
    'db_config musí obsahovať hydrateArticleContentForUnmappedAuthors.',
);
authorParityTest(
    str_contains($src, 'function buildPublishedAuthorCatalog'),
    'db_config musí obsahovať buildPublishedAuthorCatalog.',
);
authorParityTest(
    str_contains($src, 'hydrateArticleContentForUnmappedAuthors($pdo, $rows)'),
    'katalóg autorov musí volať hydrate.',
);
authorParityTest(
    str_contains($src, 'author_index_v1'),
    'signatúra cache musí verziovať author_index.',
);
authorParityTest(
    str_contains($src, 'NEFRO_DB_SKIP_CONNECT'),
    'db_config musí vedieť načítať funkcie bez pripojenia.',
);

$map = function_exists('getSourceArticleAuthors') ? getSourceArticleAuthors() : [];
authorParityTest($map !== [], 'source_authors mapa nesmie byť prázdna.');

$mappedSlug = 'postdilucna-hdf-nizsi-prietok-dialyzatu-japonsko';
authorParityTest(isset($map[$mappedSlug]), 'Mapa musí obsahovať syntetický mapovaný slug.');
$sakurai = (string) ($map[$mappedSlug][0] ?? '');
authorParityTest($sakurai === 'Kenji Sakurai', 'Prvé meno v mape musí byť Kenji Sakurai.');
authorParityTest(
    normalizeAuthorIdentity('KENJI SAKURAI') === normalizeAuthorIdentity('Kenji Sakurai'),
    'Veľkosť písmen nemení kľúč filtra.',
);
authorParityTest(authorParityShoutedPair('KENJI SAKURAI'), 'Pravidlo musí zachytiť dve dlhé slová veľkými písmenami.');
authorParityTest(!authorParityShoutedPair('Kenji Sakurai'), 'Opravené meno nesmie spadať do pravidla.');
authorParityTest(!authorParityShoutedPair('G.K. LO'), 'Iniciály s priezviskom nesmú spadať do pravidla.');
authorParityTest(!authorParityShoutedPair('T.E. WARKENTIN'), 'Jedno dlhé priezvisko s iniciálami nesmie spadať do pravidla.');
foreach ($map as $slug => $names) {
    foreach ($names as $name) {
        authorParityTest(
            !authorParityShoutedPair((string) $name),
            "Kurátorské meno {$name} ({$slug}) nesmie byť dve dlhé slová celé veľkými písmenami.",
        );
    }
}

$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec(
    'CREATE TABLE articles (
        id INTEGER PRIMARY KEY,
        title TEXT,
        slug TEXT,
        author TEXT,
        excerpt TEXT,
        published_at TEXT,
        content TEXT,
        is_published INTEGER,
        is_top INTEGER,
        sort_order INTEGER,
        updated_at TEXT
    )'
);
$pdo->exec('CREATE TABLE users (id INTEGER PRIMARY KEY)');

$unmappedSlug = 'audit-synthetic-unmapped';
$hiddenSlug = 'audit-synthetic-hidden';
$insert = $pdo->prepare(
    'INSERT INTO articles
        (id, title, slug, author, excerpt, published_at, content, is_published, is_top, sort_order, updated_at)
     VALUES
        (:id, :title, :slug, :author, :excerpt, :published_at, :content, :is_published, :is_top, :sort_order, :updated_at)'
);
$insert->execute([
    'id' => 1,
    'title' => 'Syntetický mapovaný článok',
    'slug' => $mappedSlug,
    'author' => 'Ada Lovelace',
    'excerpt' => 'Výňatok',
    'published_at' => '2026-12-01 08:00:00',
    'content' => '<p>Zdroj: Iný Autor, Synthetic Journal. 2026.</p>',
    'is_published' => 1,
    'is_top' => 0,
    'sort_order' => 2,
    'updated_at' => '2026-12-01 08:00:00',
]);
$insert->execute([
    'id' => 2,
    'title' => 'Syntetický nemapovaný článok',
    'slug' => $unmappedSlug,
    'author' => 'Ada Lovelace',
    'excerpt' => 'Výňatok',
    'published_at' => '2026-12-02 08:00:00',
    'content' => '<p>Zdroj: Jane Doe, Synthetic Journal. 2026.</p>',
    'is_published' => 1,
    'is_top' => 1,
    'sort_order' => 1,
    'updated_at' => '2026-12-02 08:00:00',
]);
$insert->execute([
    'id' => 3,
    'title' => 'Syntetický nezverejnený článok',
    'slug' => $hiddenSlug,
    'author' => 'Hidden Person',
    'excerpt' => 'Výňatok',
    'published_at' => '2026-12-03 08:00:00',
    'content' => '<p>Zdroj: Hidden Person, Synthetic Journal. 2026.</p>',
    'is_published' => 0,
    'is_top' => 0,
    'sort_order' => 3,
    'updated_at' => '2026-12-03 08:00:00',
]);

$stmt = $pdo->query(
    'SELECT id, title, slug, author, excerpt, published_at, content, is_top, sort_order
     FROM articles WHERE is_published = 1
     ORDER BY is_top DESC, sort_order ASC, published_at DESC, id ASC
     LIMIT 80'
);
$fullRows = $stmt->fetchAll(PDO::FETCH_ASSOC);
authorParityTest(count($fullRows) === 2, 'Vzorka musí obsahovať presne dva publikované články.');
authorParityTest(
    !in_array($hiddenSlug, array_column($fullRows, 'slug'), true),
    'Nepublikovaný článok nesmie byť vo vzorke.',
);

$liteRows = [];
foreach ($fullRows as $row) {
    $lite = $row;
    unset($lite['content']);
    $liteRows[] = $lite;
}
hydrateArticleContentForUnmappedAuthors($pdo, $liteRows);

$mappedChecked = 0;
$unmappedChecked = 0;
foreach ($fullRows as $i => $full) {
    $slug = (string) ($full['slug'] ?? '');
    $fullIds = articleAuthorIdentities($full);
    $liteIds = articleAuthorIdentities($liteRows[$i]);
    authorParityTest(
        $fullIds === $liteIds,
        "Identity musia sedieť pre slug={$slug}.",
    );
    if ($slug !== '' && isset($map[$slug])) {
        $mappedChecked++;
        authorParityTest(
            ($liteRows[$i]['content'] ?? 'x') === '',
            "Mapovaný slug {$slug} nesmie ťahať content.",
        );
        authorParityTest(
            in_array('Kenji Sakurai', $fullIds, true),
            'Mapovaný článok musí niesť meno z mapy.',
        );
    } else {
        $unmappedChecked++;
        authorParityTest(
            array_key_exists('content', $liteRows[$i]) && (string) $liteRows[$i]['content'] !== '',
            "Unmapped slug {$slug} musí doplniť content.",
        );
        authorParityTest(
            in_array('Jane Doe', $liteIds, true),
            'Unmapped článok musí vziať prvého autora zo značky Zdroj:.',
        );
    }
}

authorParityTest($mappedChecked === 1, 'Vzorka musí obsahovať jeden mapovaný článok.');
authorParityTest($unmappedChecked === 1, 'Vzorka musí obsahovať jeden unmapped článok.');

$cachePath = projectStatsCachePath();
$cacheBackup = is_file($cachePath) ? file_get_contents($cachePath) : null;
try {
    if (is_file($cachePath)) {
        unlink($cachePath);
    }
    $t0 = hrtime(true);
    $authors = fetchProjectAuthors($pdo);
    $coldMs = (hrtime(true) - $t0) / 1e6;
    authorParityTest($authors !== [], 'fetchProjectAuthors musí vrátiť autorov.');
    $sample = (string) ($authors[0]['author'] ?? '');
    authorParityTest($sample === 'Ada Lovelace', 'Najčastejší autor vzorky musí byť Ada Lovelace.');
    $t0 = hrtime(true);
    $filtered = fetchPublishedArticlesByAuthor($pdo, $sample);
    $warmMs = (hrtime(true) - $t0) / 1e6;
    authorParityTest(count($filtered) === 2, "Filter pre „{$sample}“ musí nájsť oba publikované články.");
    authorParityTest(
        $warmMs < $coldMs || $warmMs < 50.0,
        sprintf('Teplý filter (%.1f ms) musí byť rýchlejší než studený katalóg (%.1f ms) alebo pod 50 ms.', $warmMs, $coldMs),
    );
    authorParityTest(
        !in_array($hiddenSlug, array_column($filtered, 'slug'), true),
        'Filter nesmie vrátiť nepublikovaný článok.',
    );

    $again = fetchPublishedArticlesByAuthor($pdo, $sample);
    authorParityTest(
        array_column($filtered, 'id') === array_column($again, 'id'),
        'Opakovaný filter z cache musí vrátiť rovnaké ID.',
    );
    $byShouted = fetchPublishedArticlesByAuthor($pdo, 'KENJI SAKURAI');
    authorParityTest(
        array_column($byShouted, 'slug') === [$mappedSlug],
        'Starý zápis veľkými písmenami musí nájsť ten istý článok.',
    );
} finally {
    if ($cacheBackup === false || $cacheBackup === null) {
        if (is_file($cachePath)) {
            unlink($cachePath);
        }
    } else {
        file_put_contents($cachePath, $cacheBackup);
    }
}

echo "Author identity parity: $checks PASS (mapped=$mappedChecked unmapped=$unmappedChecked cold_ms="
    . round($coldMs, 1) . " warm_ms=" . round($warmMs, 1) . ")\n";
