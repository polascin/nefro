<?php

declare(strict_types=1);

/**
 * Hlavičková bunka v publikovanom HTML článku musí mať scope.
 * Bez neho čítačka nevie, či ide o stĺpec alebo riadok.
 * Kontrola berie len telo článku v heredoce HTML, nie PHP okolo neho.
 */

$checks = 0;

function articleTableScopeTest(bool $ok, string $message): void
{
    global $checks;
    ++$checks;
    if (!$ok) {
        throw new RuntimeException($message);
    }
}

$bare = '~<th(?:\s[^>]*)?>~i';
$sampleBare = '<th>Ukazovateľ</th>';
$sampleScoped = '<th scope="col">Ukazovateľ</th>';
articleTableScopeTest(preg_match($bare, $sampleBare) === 1, 'Vzorka bez scope musí byť nález.');
articleTableScopeTest(
    preg_match($bare, $sampleScoped) === 1 && preg_match('~\sscope\s*=~i', $sampleScoped) === 1,
    'Vzorka so scope musí ostať rozpoznateľná.'
);

$root = dirname(__DIR__);
$files = glob($root . '/add_*_article.php') ?: [];
articleTableScopeTest($files !== [], 'Nenašiel sa žiadny skript článku.');

$offenders = [];
$scopedHeaders = 0;
$parsedArticles = 0;
foreach ($files as $file) {
    $text = (string) file_get_contents($file);
    if (preg_match("~'content'\\s*=>\\s*<<<'HTML'\\R(.*?)\\RHTML,~s", $text, $match) !== 1) {
        continue;
    }
    ++$parsedArticles;
    if (preg_match_all($bare, $match[1], $tags, PREG_SET_ORDER) === false) {
        throw new RuntimeException('Regulárny výraz pre bunky th zlyhal.');
    }
    foreach ($tags as $tag) {
        if (preg_match('~\sscope\s*=~i', $tag[0]) !== 1) {
            $offenders[] = basename($file) . ': ' . $tag[0];
        } else {
            ++$scopedHeaders;
        }
    }
}

articleTableScopeTest($parsedArticles >= 100, 'Zo skriptov článkov sa nepodarilo prečítať telo HTML.');
articleTableScopeTest($scopedHeaders >= 20, 'Kontrola nenašla očakávané hlavičky so scope.');

articleTableScopeTest(
    $offenders === [],
    "Hlavička tabuľky nemá scope:\n" . implode("\n", $offenders)
);

echo 'Article table header scope: ' . $checks . " PASS\n";
