<?php

declare(strict_types=1);

/**
 * Migration: Add post_type, title, video_url, document_url, document_name,
 * allow_comments, is_anonymous, and notify_members columns to posts table.
 */

$root = dirname(__DIR__, 2);
require_once $root . '/core/helpers.php';

spl_autoload_register(function (string $class) use ($root) {
    $prefixes = [
        'Core\\' => $root . '/core/',
        'App\\'  => $root . '/app/',
    ];
    foreach ($prefixes as $prefix => $baseDir) {
        $len = strlen($prefix);
        if (strncmp($prefix, $class, $len) !== 0) {
            continue;
        }
        $relativeClass = substr($class, $len);
        $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

Core\Application::getInstance($root);
$pdo = Core\Database::getInstance()->getPdo();
$dbName = $pdo->query('SELECT DATABASE()')->fetchColumn();

$columnExists = function (string $column) use ($pdo, $dbName): bool {
    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM information_schema.COLUMNS
          WHERE TABLE_SCHEMA = :db AND TABLE_NAME = 'posts' AND COLUMN_NAME = :col"
    );
    $stmt->execute([':db' => $dbName, ':col' => $column]);
    return (int) $stmt->fetchColumn() > 0;
};

$addCol = function (string $column, string $ddl) use ($pdo, $columnExists): void {
    if ($columnExists($column)) {
        echo "Column already exists: posts.{$column}\n";
        return;
    }
    $pdo->exec("ALTER TABLE `posts` ADD COLUMN `{$column}` {$ddl}");
    echo "Added column: posts.{$column}\n";
};

$addCol('post_type', "VARCHAR(40) NOT NULL DEFAULT 'general' AFTER `user_id`");
$addCol('title', "VARCHAR(120) NULL AFTER `post_type`");
$addCol('video_url', "VARCHAR(255) NULL AFTER `media_url`");
$addCol('document_url', "VARCHAR(255) NULL AFTER `video_url`");
$addCol('document_name', "VARCHAR(255) NULL AFTER `document_url`");
$addCol('allow_comments', "TINYINT(1) NOT NULL DEFAULT 1 AFTER `comments_count`");
$addCol('is_anonymous', "TINYINT(1) NOT NULL DEFAULT 0 AFTER `allow_comments`");
$addCol('notify_members', "TINYINT(1) NOT NULL DEFAULT 1 AFTER `is_anonymous`");

echo "Migration complete!\n";
