<?php

declare(strict_types=1);

require_once __DIR__ . '/../newsletter_notifications.php';

$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$pdo->exec('CREATE TABLE articles (
    id INTEGER PRIMARY KEY, title TEXT NOT NULL, slug TEXT NOT NULL UNIQUE,
    excerpt TEXT NOT NULL, published_at TEXT NULL, is_published INTEGER NOT NULL,
    suppress_newsletter INTEGER NOT NULL DEFAULT 0
)');
$insert = $pdo->prepare('INSERT INTO articles (id,title,slug,excerpt,published_at,is_published) VALUES (?, ?, ?, ?, ?, ?)');
$start = '2026-11-30 08:00:00';
$end = '2026-12-07 08:00:00';
$rows = [
    [1, 'old', '2026-11-29 23:59:59', 1],
    [2, 'previous-window-end', $start, 1],
    [3, 'first-new-article', '2026-11-30 08:00:01', 1],
    [4, 'postdilucna-hdf-nizsi-prietok-dialyzatu-japonsko', '2026-12-06 11:12:00', 1],
    [5, 'minuta-nefro-published', '2026-12-06 11:12:00', 1],
    [6, 'unpublished', '2026-12-06 12:00:00', 0],
    [7, 'current-window-end', $end, 1],
    [8, 'following-window', '2026-12-07 08:00:01', 1],
    [9, 'missing-publish-time', null, 1],
    [50, 'sympatikus-a-kognicia-pri-ckd', '2026-12-05 11:00:00', 1],
    [51, 'liecba-obezity-hmotnost-a-oblickove-vysledky', '2026-12-05 11:00:00', 1],
    [52, 'hyperkaliemia-od-odberu-po-patiromer', '2026-12-05 11:00:00', 1],
    [53, 'kreatin-kreatinin-a-merana-filtracia', '2026-12-05 11:00:00', 1],
    [54, 'ako-overit-zdravotne-rady-umelej-inteligencie', '2026-12-05 11:00:00', 1],
    [55, 'doveryhodnost-udajov-nefrologia-umela-inteligencia', '2026-12-05 11:00:00', 1],
];
foreach ($rows as [$id, $slug, $publishedAt, $isPublished]) {
    $insert->execute([$id, 'Title ' . $id, $slug, 'Public excerpt', $publishedAt, $isPublished]);
}
for ($id = 10; $id < 50; ++$id) {
    $insert->execute([$id, 'Title ' . $id, 'additional-article-' . $id, 'Public excerpt', '2026-12-05 12:00:00', 1]);
}
$insert->execute([56, 'Excluded', 'first-new', 'Test', '2026-12-05 11:00:00', 1]);
$pdo->exec('UPDATE articles SET suppress_newsletter = 1 WHERE id = 56');
$expectedIds = array_merge([7, 5, 4], range(49, 10), [3]);
$articles = getWeeklyDigestArticles($pdo, $start, $end);
if (array_map('intval', array_column($articles, 'id')) !== $expectedIds) {
    throw new RuntimeException('Weekly digest must include all public articles in (start, end] except explicit exclusions, independently of type or instant alerts.');
}
$following = getWeeklyDigestArticles($pdo, $end, '2026-12-14 08:00:00');
if (array_map('intval', array_column($following, 'id')) !== [8]) {
    throw new RuntimeException('An article on the window boundary must appear exactly once.');
}
$html = buildWeeklyDigestArticlesHtml($articles);
foreach ($articles as $article) {
    $href = 'article.php?slug=' . urlencode((string) $article['slug']);
    if (!str_contains($html, $href)) {
        throw new RuntimeException('Missing public article link: ' . $href);
    }
}

foreach (['article_newsletter_queue', 'nl_sub_queue'] as $queue) {
    $pdo->exec("CREATE TABLE $queue (article_id INTEGER NOT NULL)");
}
verifyArticleNewsletterSuppression($pdo, 'first-new');
foreach (['article_newsletter_queue', 'nl_sub_queue'] as $queue) {
    $pdo->exec("INSERT INTO $queue VALUES (56)");
    try {
        verifyArticleNewsletterSuppression($pdo, 'first-new');
        throw new LogicException("Missed queue entry in $queue");
    } catch (RuntimeException $e) {
        if (!str_contains($e->getMessage(), 'fronte avíz')) {
            throw $e;
        }
    }
    $pdo->exec("DELETE FROM $queue");
}

echo "Weekly digest eligibility, boundaries, suppression and links: PASS\n";
