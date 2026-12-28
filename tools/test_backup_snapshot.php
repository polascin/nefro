<?php

declare(strict_types=1);

require_once __DIR__ . '/../backup_snapshot.php';

$checks = 0;
function backupTest(bool $ok, string $message): void
{
    global $checks;
    ++$checks;
    if (!$ok) {
        throw new RuntimeException($message);
    }
}

// Identifikátor snapshotu je UTC a triediteľný.
backupTest(backupSnapshotId(0) === '19700101T000000Z', 'ID snapshotu musí byť UTC.');
backupTest(preg_match(BACKUP_SNAPSHOT_ID_PATTERN, backupSnapshotId()) === 1, 'ID snapshotu musí sedieť so vzorom.');

// SQL hodnoty: NULL, čísla, reťazce s diakritikou a úvodzovkami, binárne dáta ako hex.
$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
backupTest(backupSqlValue($pdo, null) === 'NULL', 'NULL hodnota.');
backupTest(backupSqlValue($pdo, 42) === '42' && backupSqlValue($pdo, 1.5) === '1.5', 'Číselné hodnoty bez úvodzoviek.');
backupTest(backupSqlValue($pdo, "Ľubomír O'Neil") === "'Ľubomír O''Neil'", 'Reťazec s apostrofom sa escapuje.');
backupTest(backupSqlValue($pdo, "\x00\xff\xfe") === '0x00fffe', 'Binárne dáta ako hex literál.');
backupTest(backupSqlValue($pdo, '') === "''", 'Prázdny reťazec ostáva prázdny reťazec.');

// INSERT dávky: správny počet príkazov a poradie stĺpcov.
$rows = [];
for ($i = 1; $i <= 5; $i++) {
    $rows[] = ['id' => $i, 'name' => 'n' . $i, 'blob' => $i === 3 ? "\xff" : null];
}
$statements = iterator_to_array(backupInsertStatements($pdo, 'tab`le', ['id', 'name', 'blob'], $rows, 2), false);
backupTest(count($statements) === 3, 'Päť riadkov po dvoch dáva tri INSERTy.');
backupTest(str_starts_with($statements[0], 'INSERT INTO `tab``le` (`id`, `name`, `blob`) VALUES'), 'Hlavička INSERT escapuje spätné úvodzovky.');
backupTest(str_contains($statements[1], "(3, 'n3', 0xff)"), 'Binárny stĺpec v dávke je hex.');
backupTest(str_contains($statements[2], "(5, 'n5', NULL);"), 'Posledná dávka končí bodkočiarkou.');
backupTest(iterator_to_array(backupInsertStatements($pdo, 't', ['id'], [], 2), false) === [], 'Prázdna tabuľka nedáva INSERT.');

// Dump SQLite „databázy“ cez rovnaké INSERT funkcie je čitateľný späť.
$pdo->exec('CREATE TABLE t (id INTEGER PRIMARY KEY, name TEXT, data BLOB)');
$pdo->exec("INSERT INTO t VALUES (1, 'Ľ''x', X'00FF')");
$stmt = $pdo->query('SELECT * FROM t');
$sql = implode('', iterator_to_array(backupInsertStatements($pdo, 't', ['id', 'name', 'data'], $stmt->fetchAll(PDO::FETCH_ASSOC)), false));
$pdo->exec('CREATE TABLE t2 (id INTEGER PRIMARY KEY, name TEXT, data BLOB)');
$pdo->exec(str_replace('INSERT INTO `t`', 'INSERT INTO `t2`', str_replace('0x00ff', "X'00FF'", $sql)));
$restored = $pdo->query('SELECT name, hex(data) AS h FROM t2')->fetch(PDO::FETCH_ASSOC);
backupTest($restored['name'] === "Ľ'x" && $restored['h'] === '00FF', 'Dump sa dá načítať späť bez straty.');

// tar príkaz: iba existujúce bezpečné adresáre, bez shellu.
$root = sys_get_temp_dir() . '/nefro-backup-' . bin2hex(random_bytes(6));
mkdir($root . '/pdf', 0777, true);
mkdir($root . '/private/publications', 0777, true);
$tar = backupTarCommand($root, ['pdf', 'img', '../etc', 'private/publications', 'x;rm -rf /', '/pdf/'], $root . '/out.tar');
backupTest($tar['included'] === ['pdf', 'private/publications'], 'Zahrnú sa iba existujúce adresáre.');
backupTest($tar['skipped'] === ['img', '../etc', 'x;rm -rf /'], 'Neexistujúce a nebezpečné cesty sa vynechajú: ' . json_encode($tar['skipped']));
backupTest($tar['command'][0] === 'tar' && in_array('-C', $tar['command'], true) && end($tar['command']) === 'private/publications', 'tar argumenty sú pole bez shellu.');

// Retencia: neúplné snapshoty sa mažú prednostne, kompletné nad limit od najstaršieho.
$dest = $root . '/backups';
mkdir($dest);
$make = static function (string $id, ?string $result) use ($dest): void {
    mkdir($dest . '/' . $id);
    if ($result !== null) {
        file_put_contents($dest . '/' . $id . '/manifest.json', json_encode(['result' => $result]));
    }
    file_put_contents($dest . '/' . $id . '/db.sql.gz', 'x');
};
$make('20261001T030000Z', 'complete');
$make('20261002T030000Z', 'complete');
$make('20261003T030000Z', 'incomplete');
$make('20261004T030000Z', 'complete');
$make('20261005T030000Z', null);
mkdir($dest . '/cudzi-adresar');
$removed = backupPruneSnapshots($dest, 2);
sort($removed);
backupTest($removed === ['20261001T030000Z', '20261003T030000Z', '20261005T030000Z'], 'Retencia: ' . json_encode($removed));
backupTest(is_dir($dest . '/20261002T030000Z') && is_dir($dest . '/20261004T030000Z') && is_dir($dest . '/cudzi-adresar'), 'Ostatné adresáre ostávajú.');
backupTest(backupPruneSnapshots($dest, 0) === ['20261002T030000Z', '20261004T030000Z'], 'keep=0 zmaže všetky kompletné.');

// Dry run cez skutočný skript: nič nezapíše, neznámy parameter vracia 2.
$projectRoot = dirname(__DIR__);
$descriptors = [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']];
$run = static function (array $args) use ($projectRoot, $descriptors): array {
    $process = proc_open(array_merge([PHP_BINARY, $projectRoot . '/backup_snapshot.php'], $args), $descriptors, $pipes, $projectRoot);
    fclose($pipes[0]);
    $out = (string) stream_get_contents($pipes[1]);
    $err = (string) stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    return [proc_close($process), $out, $err];
};
[$code, $out] = $run(['--dry-run', '--dest=' . str_replace('\\', '/', $dest) . '/dry', '--paths=pdf,neexistuje']);
backupTest($code === 0 && str_contains($out, 'Dry run') && str_contains($out, 'vynechané') && !is_dir($dest . '/dry'), 'Dry run nič nezapíše: ' . $out);
[$code] = $run(['--neznamy']);
backupTest($code === 2, 'Neznámy parameter vracia kód 2.');
[$code] = $run(['--dest=../mimo', '--dry-run']);
backupTest($code === 2, 'Cesta s .. sa odmietne.');
[$code] = $run(['--git-dir=../iny.git', '--dry-run']);
backupTest($code === 2, 'Git adresár s .. sa odmietne.');
[$code] = $run(['--git-ref=main/../../iny', '--dry-run']);
backupTest($code === 2, 'Git referencia s .. sa odmietne.');

// An incomplete invocation must fail and must not prune a previous usable backup.
$partialDest = $dest . '/partial';
mkdir($partialDest);
mkdir($partialDest . '/20261001T030000Z');
file_put_contents($partialDest . '/20261001T030000Z/manifest.json', '{"result":"complete"}');
[$code, $out] = $run(['--skip-db', '--skip-files', '--dest=' . str_replace('\\', '/', $partialDest)]);
backupTest($code === 1 && str_contains($out, 'RESULT: incomplete'), 'Skipped backup parts must not report success.');
backupTest(is_dir($partialDest . '/20261001T030000Z'), 'Incomplete runs must preserve prior backups.');
$lock = fopen($partialDest . '/.snapshot.lock', 'c');
flock($lock, LOCK_EX);
[$code, $out, $err] = $run(['--skip-db', '--skip-files', '--dest=' . str_replace('\\', '/', $partialDest)]);
backupTest($code === 1 && str_contains($err, 'zámok'), 'Concurrent backup must fail without touching artifacts.');
flock($lock, LOCK_UN);
fclose($lock);

// Súbory zhodné s gitom idú do zoznamu, zvyšok do taru. Skript beží v kópii projektu.
$copy = $root . '/kopia';
$exec = static function (array $command, ?array $env = null) use ($root): array {
    $log = tmpfile();
    $process = proc_open($command, [0 => ['null'], 1 => $log, 2 => $log], $pipes, $root, $env);
    $code = proc_close($process);
    rewind($log);
    return [$code, (string) stream_get_contents($log)];
};
[$gitCode] = $exec(['git', '--version']);
if ($gitCode !== 0) {
    echo "Backup snapshot: git nie je dostupný, kontroly --git-dir NOT_RUN\n";
} else {
    foreach (['pdf/.tmp', 'img/prazdny', 'private/backups'] as $directory) {
        mkdir($copy . '/' . $directory, 0777, true);
    }
    copy($projectRoot . '/backup_snapshot.php', $copy . '/backup_snapshot.php');
    file_put_contents($copy . '/pdf/zhodný súbor.pdf', "rovnaký\r\nobsah");
    file_put_contents($copy . '/pdf/zmena.pdf', 'aaaa');
    file_put_contents($copy . '/pdf/dlzka.pdf', 'a');
    file_put_contents($copy . '/pdf/zmazany.pdf', 'x');
    $git = static function (string ...$arguments) use ($exec, $copy): void {
        [$code, $out] = $exec(array_merge(['git', '-C', $copy, '-c', 'user.name=t', '-c', 'user.email=t@example.invalid', '-c', 'core.autocrlf=false', '-c', 'commit.gpgsign=false', '-c', 'core.hooksPath=/dev/null'], $arguments));
        backupTest($code === 0, 'git ' . $arguments[0] . ': ' . $out);
    };
    $git('init', '-q', '-b', 'main');
    $git('add', 'pdf');
    $git('commit', '-q', '-m', 'test');
    unlink($copy . '/pdf/zmazany.pdf');
    file_put_contents($copy . '/pdf/zmena.pdf', 'bbbb'); // rovnaká dĺžka, iný obsah
    file_put_contents($copy . '/pdf/dlzka.pdf', 'aa');
    file_put_contents($copy . '/pdf/-mimo gitu.pdf', 'nový');
    file_put_contents($copy . '/pdf/.tmp/docasny', 'x');

    $source = backupGitBlobs($copy . '/.git', 'main', ['pdf', 'img']);
    $split = backupSplitFiles($copy, ['pdf', 'img'], $source['blobs']);
    sort($split['archive']);
    backupTest($split['archive'] === ['img', 'img/prazdny', 'pdf', 'pdf/-mimo gitu.pdf', 'pdf/dlzka.pdf', 'pdf/zmena.pdf'], 'Do archívu patrí všetko, čo nie je zhodné s gitom: ' . json_encode($split['archive']));
    backupTest(count($split['git']) === 1 && str_ends_with($split['git'][0], "\tpdf/zhodný súbor.pdf"), 'V zozname gitu je iba zhodný súbor.');

    $snapshot = static function (string $gitDir, ?array $env = null) use ($exec, $copy): array {
        foreach (glob($copy . '/private/backups/2*Z') ?: [] as $old) {
            backupRemoveDirectory($old);
        }
        $prior = $copy . '/private/backups/20200101T000000Z';
        mkdir($prior);
        file_put_contents($prior . '/manifest.json', '{"result":"complete"}');
        [$code, $out] = $exec([PHP_BINARY, $copy . '/backup_snapshot.php', '--skip-db', '--paths=pdf,img', '--git-dir=' . str_replace('\\', '/', $gitDir)], $env);
        backupTest(is_file($prior . '/manifest.json'), 'Neúspešný beh nesmie zmazať predchádzajúcu zálohu.');
        $created = array_values(array_diff(glob($copy . '/private/backups/2*Z') ?: [], [$prior]));
        return [$code, $out, $created[0] ?? null];
    };
    $listTar = static function (string $dir) use ($exec, $root): array {
        $target = $root . '/rozbalene-' . bin2hex(random_bytes(4));
        mkdir($target);
        [$code, $out] = $exec(['tar', '-xf', $dir . '/files.tar', '-C', $target]);
        backupTest($code === 0, 'Archív sa musí rozbaliť: ' . $out);
        return backupSplitFiles($target, ['pdf', 'img'], [])['archive'];
    };
    [, $out, $dir] = $snapshot($copy . '/.git');
    $manifest = json_decode((string) file_get_contents($dir . '/manifest.json'), true);
    $names = $listTar($dir);
    sort($names);
    backupTest($names === $split['archive'], 'Obsah taru zodpovedá rozdeleniu: ' . json_encode($names));
    backupTest($manifest['git']['commit'] === $source['commit'] && $manifest['git']['count'] === 1, 'Manifest uvádza commit a počet: ' . $out);
    backupTest(isset($manifest['sha256']['git-files.tsv']) && !is_file($dir . '/.tar-files'), 'Zoznam gitu má súčet a pomocný súbor je odstránený.');

    [, $out, $dir] = $snapshot($copy . '/neexistuje.git');
    $manifest = json_decode((string) file_get_contents($dir . '/manifest.json'), true);
    backupTest(!isset($manifest['git']) && !is_file($dir . '/git-files.tsv') && preg_grep('~^pdf/zhodn~', $listTar($dir)) !== [], 'Bez gitu vzniká plný archív: ' . $out);

    if (DIRECTORY_SEPARATOR === '/') {
        // Náhradný tar: chyba archivácie a zlyhanie zápisu manifestu ako pri vyčerpanej kvóte.
        mkdir($root . '/bin');
        $env = array_merge(getenv(), ['PATH' => $root . '/bin:' . getenv('PATH')]);
        $fakeTar = static function (string $body) use ($root): void {
            file_put_contents($root . '/bin/tar', "#!/bin/sh\necho x > \"\$2\"\n" . $body . "\n");
            chmod($root . '/bin/tar', 0755);
        };
        $fakeTar('exit 2');
        [$code, $out, $dir] = $snapshot($copy . '/.git', $env);
        backupTest($code === 1 && $dir !== null && !is_file($dir . '/files.tar'), 'Nedokončený tar nesmie zostať na disku: ' . $out);
        $fakeTar('mkdir "$(dirname "$2")/manifest.json"');
        [$code, $out, $dir] = $snapshot($copy . '/.git', $env);
        backupTest($code === 1 && $dir === null && str_contains($out, 'RESULT: failed'), 'Pri zlyhaní zápisu sa rozrobený snapshot odstráni: ' . $out);
    }
}

// Git marks its loose objects read-only on Windows. Only normalize objects in this disposable fixture before final teardown.
if (PHP_OS_FAMILY === 'Windows' && is_dir($copy . '/.git/objects')) {
    $objects = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($copy . '/.git/objects', FilesystemIterator::SKIP_DOTS));
    foreach ($objects as $object) {
        if (!$object->isLink() && $object->isFile() && ($object->getPerms() & 0200) === 0 && !chmod($object->getPathname(), 0600)) {
            throw new RuntimeException('Cannot clear read-only attribute of a temporary Git object.');
        }
    }
}

backupRemoveDirectory($root);
backupTest(!is_dir($root), 'Upratanie dočasného koreňa.');

echo "Backup snapshot: $checks PASS\n";
