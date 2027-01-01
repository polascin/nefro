<?php

declare(strict_types=1);

/**
 * article_publisher.php
 * ────────────────────────────────────────────────────────────────────────────
 * Zdieľaná pomocná funkcia pre publikovanie a regeneráciu článkov z
 * add_*_article.php skriptov (odborné, popularizačné aj cheatsheety).
 */

require_once __DIR__ . '/db_config.php';
require_once __DIR__ . '/newsletter_notifications.php';
require_once __DIR__ . '/pdf_generator.php';

/**
 * Vloží alebo aktualizuje pole článkov, pri nových článkoch zaradí avízo do
 * fronty a regeneruje PDF. Vráti štatistiky.
 *
 * @param PDO    $pdo       Aktívne PDO pripojenie.
 * @param array  $articles  Pole asociatívnych polí článkov (title, slug, author,
 *                          content, excerpt, published_at, is_top, is_published?).
 * @param string $category  Hodnota stĺpca category ('odborne', 'popularne', 'cheatsheet').
 * @param array  $options   'enqueue_newsletter' => bool (predvol true),
 *                          'suppress_newsletter' => true zakáže avíza aj týždenný prehľad,
 *                          'regenerate_pdf'     => bool (predvol true),
 *                          'is_published'       => bool|null (predvol null),
 *                          'log_prefix'         => string (predvol 'article_publisher').
 *
 * `is_published`:
 *   null  (predvol) — stav zverejnenia sa pri opakovanom behu NEMENÍ. Článok
 *          odpublikovaný v administrácii zostane odpublikovaný aj po
 *          zmení obsahu a opätovnom spustení skriptu. Nový článok sa vloží
 *          zverejnený.
 *   true/false     — stav sa výslovne nastaví, teda skript zverejní alebo
 *          odpublikuje článok.
 *
 * @return array{inserted:int, updated:int, skipped:int, queued:int, errors:array<string>, verified_suppressed:list<string>}
 * @param list<array<string, mixed>> $articles
 * @param array<string, mixed> $options
 */
function upsertArticles(
    PDO $pdo,
    array $articles,
    string $category,
    array $options = [],
): array {
    $suppressNewsletter = (bool) ($options['suppress_newsletter'] ?? false);
    $enqueueNewsletter = !$suppressNewsletter && (bool) ($options['enqueue_newsletter'] ?? true);
    $regeneratePdf = (bool) ($options['regenerate_pdf'] ?? true);
    $logPrefix = (string) ($options['log_prefix'] ?? 'article_publisher');
    // null = stav zverejnenia sa pri aktualizácii nemení.
    $isPublishedOverride = array_key_exists('is_published', $options)
        ? (int) (bool) $options['is_published']
        : null;

    $inserted = 0;
    $updated = 0;
    $skipped = 0;
    $queued = 0;
    $errors = [];
    $verifiedSuppressed = [];

    $stmt = $pdo->prepare(
        "INSERT INTO articles
         (title, slug, author, content, excerpt, category, published_at, is_top, is_published, suppress_newsletter)
         VALUES
         (:title, :slug, :author, :content, :excerpt, :category, :published_at, :is_top, :is_published, :suppress_newsletter)
         ON DUPLICATE KEY UPDATE
            title = VALUES(title),
            author = VALUES(author),
            content = VALUES(content),
            excerpt = VALUES(excerpt),
            category = VALUES(category),
            is_top = VALUES(is_top),
            suppress_newsletter = GREATEST(suppress_newsletter, VALUES(suppress_newsletter)),
            is_published = IF(:is_published_set = 0, is_published, VALUES(is_published))"
    );

    foreach ($articles as $a) {
        try {
            // Šablóny (add_TEMPLATE_*.php) majú prázdne slug/title ako placeholder —
            // takýto „článok“ sa nikdy nesmie dostať do DB (deploy spúšťa každý
            // zmenený add_*_article.php a prázdny slug by vytvoril neplatný riadok).
            $slug = trim((string) ($a['slug'] ?? ''));
            $title = trim((string) ($a['title'] ?? ''));
            if ($slug === '' || preg_match('/^[a-z0-9][a-z0-9-]{0,79}$/', $slug) !== 1 || $title === '') {
                $errors[] = 'Preskočené: neplatný alebo prázdny slug/titul ('
                    . ($slug === '' ? 'prázdny slug' : 'slug: ' . $slug) . ')';
                $skipped++;
                continue;
            }

            $isPublishedValue = $isPublishedOverride !== null
                ? $isPublishedOverride
                : (int) ($a['is_published'] ?? 1);

            $stmt->execute([
                'title' => $title,
                'slug' => $slug,
                'author' => (string) ($a['author'] ?? ''),
                'content' => (string) ($a['content'] ?? ''),
                'excerpt' => (string) ($a['excerpt'] ?? ''),
                'category' => $category,
                'published_at' => (string) ($a['published_at'] ?? date('Y-m-d H:i:s')),
                'is_top' => (int) ($a['is_top'] ?? 0),
                'is_published' => $isPublishedValue,
                'suppress_newsletter' => (int) $suppressNewsletter,
                // Dôležité: `execute($params)` prepíše hodnotu každého
                // placeholdera, ktorý v poli chýba (bindValue sa nezachová).
                // Preto sa parameter posiela priamo v poli.
                'is_published_set' => $isPublishedOverride === null ? 0 : 1,
            ]);

            // rowCount(): 1 = nový INSERT, 2 = UPDATE existujúceho článku, 0 = bez zmeny.
            $rc = $stmt->rowCount();
            // Verify on the publishing database, including an unchanged second run.
            if ($suppressNewsletter) {
                verifyArticleNewsletterSuppression($pdo, $slug);
                $verifiedSuppressed[] = $slug;
            }
            if ($rc === 0) {
                $skipped++;
                continue;
            }

            $articleId = (int) $pdo->lastInsertId();
            if ($articleId === 0) {
                $idStmt = $pdo->prepare('SELECT id FROM articles WHERE slug = :slug');
                $idStmt->execute(['slug' => (string) ($a['slug'] ?? '')]);
                $articleId = (int) $idStmt->fetchColumn();
            }

            if ($rc === 1) {
                $inserted++;
                if ($enqueueNewsletter && $isPublishedValue === 1 && $articleId > 0) {
                    try {
                        $queued += enqueueArticleNewsletterEmails($pdo, $articleId);
                    } catch (\Throwable $qe) {
                        error_log($logPrefix . ' newsletter enqueue error: ' . $qe->getMessage());
                    }
                }
            } else {
                $updated++;
            }

            if ($regeneratePdf && $articleId > 0) {
                try {
                    $pdfRes = generateArticlePdf($pdo, $a + ['id' => $articleId], true);
                    if (!$pdfRes['ok'] && !empty($pdfRes['error'])) {
                        error_log($logPrefix . ' pdf gen: ' . $pdfRes['error']);
                    }
                } catch (\Throwable $pe) {
                    error_log($logPrefix . ' pdf gen error: ' . $pe->getMessage());
                }
            }
        } catch (\PDOException $e) {
            $errors[] = 'Chyba pri článku „' . htmlspecialchars((string) ($a['title'] ?? '')) . '“: ' . $e->getMessage();
            error_log($logPrefix . ' migration error: ' . $e->getMessage());
        }
    }

    return [
        'inserted' => $inserted,
        'updated' => $updated,
        'skipped' => $skipped,
        'queued' => $queued,
        'errors' => $errors,
        'verified_suppressed' => $verifiedSuppressed,
    ];
}
