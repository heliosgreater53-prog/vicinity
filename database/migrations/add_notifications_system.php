<?php

declare(strict_types=1);

/**
 * Migration: Enhance notifications table (category, icon, icon_color, actor_id, dedupe_key),
 * create business_followers table, and create vicinity_broadcasts table.
 *
 * Safe to run multiple times (idempotent).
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

$columnExists = function (string $table, string $column) use ($pdo, $dbName): bool {
    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM information_schema.COLUMNS
          WHERE TABLE_SCHEMA = :db AND TABLE_NAME = :tbl AND COLUMN_NAME = :col"
    );
    $stmt->execute([':db' => $dbName, ':tbl' => $table, ':col' => $column]);
    return (int) $stmt->fetchColumn() > 0;
};

$indexExists = function (string $table, string $indexName) use ($pdo, $dbName): bool {
    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM information_schema.STATISTICS
          WHERE TABLE_SCHEMA = :db AND TABLE_NAME = :tbl AND INDEX_NAME = :idx"
    );
    $stmt->execute([':db' => $dbName, ':tbl' => $table, ':idx' => $indexName]);
    return (int) $stmt->fetchColumn() > 0;
};

$addCol = function (string $table, string $column, string $ddl) use ($pdo, $columnExists): void {
    if ($columnExists($table, $column)) {
        echo "Column already exists: {$table}.{$column}\n";
        return;
    }
    $pdo->exec("ALTER TABLE `{$table}` ADD COLUMN `{$column}` {$ddl}");
    echo "Added column: {$table}.{$column}\n";
};

// 1. Enhance notifications table
$addCol('notifications', 'category', "VARCHAR(40) NOT NULL DEFAULT 'system' AFTER `type`");
$addCol('notifications', 'icon', "VARCHAR(60) NULL AFTER `category`");
$addCol('notifications', 'icon_color', "VARCHAR(30) NULL AFTER `icon`");
$addCol('notifications', 'actor_id', "INT UNSIGNED NULL AFTER `icon_color`");
$addCol('notifications', 'dedupe_key', "VARCHAR(120) NULL AFTER `link`");

if (!$indexExists('notifications', 'idx_notifications_user_read')) {
    $pdo->exec("CREATE INDEX `idx_notifications_user_read` ON `notifications` (`user_id`, `is_read`, `id`)");
    echo "Added index: idx_notifications_user_read\n";
}

if (!$indexExists('notifications', 'idx_notifications_dedupe')) {
    $pdo->exec("CREATE INDEX `idx_notifications_dedupe` ON `notifications` (`user_id`, `dedupe_key`)");
    echo "Added index: idx_notifications_dedupe\n";
}

// 2. business_followers table (for Follow button + trigger #10)
$pdo->exec("
    CREATE TABLE IF NOT EXISTS `business_followers` (
        `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `business_id` INT UNSIGNED NOT NULL,
        `user_id` INT UNSIGNED NOT NULL,
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY `uq_business_follower` (`business_id`, `user_id`),
        INDEX `idx_bf_user` (`user_id`),
        CONSTRAINT `fk_bf_business` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE CASCADE,
        CONSTRAINT `fk_bf_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");
echo "Ensured table: business_followers\n";

// 3. vicinity_broadcasts table (for Vicinity platform push notifications, trigger #7)
$pdo->exec("
    CREATE TABLE IF NOT EXISTS `vicinity_broadcasts` (
        `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `title` VARCHAR(150) NOT NULL,
        `message` TEXT NOT NULL,
        `category` VARCHAR(40) NOT NULL DEFAULT 'system',
        `link` VARCHAR(255) NULL,
        `is_active` TINYINT(1) NOT NULL DEFAULT 1,
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");
echo "Ensured table: vicinity_broadcasts\n";

// 4. notification_dispatches table (prevents automated reminders/broadcasts from re-appearing after Clear All)
$pdo->exec("
    CREATE TABLE IF NOT EXISTS `notification_dispatches` (
        `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `user_id` INT UNSIGNED NOT NULL,
        `dedupe_key` VARCHAR(120) NOT NULL,
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY `uq_notif_dispatch` (`user_id`, `dedupe_key`),
        CONSTRAINT `fk_nd_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");
echo "Ensured table: notification_dispatches\n";

echo "Migration complete!\n";
