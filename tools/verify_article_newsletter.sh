#!/usr/bin/env bash
# Read-only production check. Do not invoke the digest sender, even in dry-run mode.
set -euo pipefail
if (($# == 0)); then
	echo "Usage: bash tools/verify_article_newsletter.sh SLUG [SLUG ...]" >&2
	exit 2
fi
for slug in "$@"; do
	if [[ ! $slug =~ ^[a-z0-9][a-z0-9-]{0,79}$ ]]; then
		echo "Invalid article slug" >&2
		exit 2
	fi
done
ssh -o BatchMode=yes -o ConnectTimeout=20 websupport "cd polascin.net/sub/nefro && php -- $*" <<'PHP'
<?php
require 'db_config.php';
require 'newsletter_notifications.php';
if (empty($argv[1])) {
    exit(2);
}
$pdo->exec('START TRANSACTION READ ONLY');
try {
    $read = $pdo->prepare('SELECT id, category, published_at FROM articles WHERE slug = ? AND is_published = 1');
    foreach (array_slice($argv, 1) as $slug) {
        $read->execute([$slug]);
        $article = $read->fetch(PDO::FETCH_ASSOC);
        if (!$article) {
            throw new RuntimeException("Missing published article: $slug");
        }
        verifyArticleNewsletterSuppression($pdo, $slug);
        echo json_encode($article + ['slug' => $slug, 'suppress_newsletter' => 1,
            'user_queue' => 0, 'subscriber_queue' => 0, 'digest' => false, 'digest_html' => false],
            JSON_THROW_ON_ERROR), PHP_EOL;
    }
} finally {
    $pdo->rollBack();
}
PHP
