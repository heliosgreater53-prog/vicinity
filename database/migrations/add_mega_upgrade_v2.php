<?php

declare(strict_types=1);

/**
 * Migration: Add store_offers, event_reminders_sent, and posts.edited_at / posts.deleted_at.
 * Safe / idempotent to re-run.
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
        $file = $baseDir . str_replace('\\', '/', substr($class, $len)) . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

Core\Application::getInstance($root);
$pdo = Core\Database::getInstance()->getPdo();

// 1. store_offers
$pdo->exec("
    CREATE TABLE IF NOT EXISTS `store_offers` (
        `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
        `item_id` INT UNSIGNED NOT NULL,
        `buyer_id` INT UNSIGNED NOT NULL,
        `seller_id` INT UNSIGNED NOT NULL,
        `amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
        `message` VARCHAR(500) NULL DEFAULT NULL,
        `status` ENUM('pending','accepted','declined') NOT NULL DEFAULT 'pending',
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        KEY `idx_store_offers_item` (`item_id`),
        KEY `idx_store_offers_buyer` (`buyer_id`),
        KEY `idx_store_offers_seller` (`seller_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");
echo "Ensured table store_offers\n";

// 2. event_reminders_sent
$pdo->exec("
    CREATE TABLE IF NOT EXISTS `event_reminders_sent` (
        `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
        `event_id` INT UNSIGNED NOT NULL,
        `user_id` INT UNSIGNED NOT NULL,
        `window_key` VARCHAR(16) NOT NULL,
        `sent_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        UNIQUE KEY `uq_event_reminder` (`event_id`, `user_id`, `window_key`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");
echo "Ensured table event_reminders_sent\n";

// 3. posts.edited_at & posts.deleted_at
$ensureColumn = function (string $table, string $column, string $definition) use ($pdo): void {
    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM information_schema.COLUMNS
          WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :t AND COLUMN_NAME = :c"
    );
    $stmt->execute([':t' => $table, ':c' => $column]);
    if ((int) $stmt->fetchColumn() === 0) {
        $pdo->exec("ALTER TABLE `{$table}` ADD COLUMN `{$column}` {$definition}");
        echo "Added {$table}.{$column}\n";
    } else {
        echo "Exists {$table}.{$column}\n";
    }
};

$ensureColumn('posts', 'edited_at', 'DATETIME NULL DEFAULT NULL AFTER `updated_at`');
$ensureColumn('posts', 'deleted_at', 'DATETIME NULL DEFAULT NULL AFTER `edited_at`');

echo "Migration complete.\n";
