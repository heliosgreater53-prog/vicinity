<?php

declare(strict_types=1);

/**
 * Migration: Add Vicinity Points redemptions table and perk columns.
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

// 1. point_redemptions
$pdo->exec("
    CREATE TABLE IF NOT EXISTS `point_redemptions` (
        `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
        `user_id` INT UNSIGNED NOT NULL,
        `perk_key` VARCHAR(50) NOT NULL,
        `target_type` VARCHAR(40) NULL DEFAULT NULL,
        `target_id` INT UNSIGNED NULL DEFAULT NULL,
        `cost` INT UNSIGNED NOT NULL DEFAULT 0,
        `meta_json` TEXT NULL,
        `expires_at` DATETIME NULL DEFAULT NULL,
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        KEY `idx_pr_user` (`user_id`),
        KEY `idx_pr_perk` (`perk_key`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");
echo "Ensured table point_redemptions\n";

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

$ensureColumn('users', 'profile_flair', 'VARCHAR(40) NULL DEFAULT NULL AFTER `is_verified`');
$ensureColumn('posts', 'boosted_until', 'DATETIME NULL DEFAULT NULL AFTER `deleted_at`');
$ensureColumn('store_items', 'boosted_until', 'DATETIME NULL DEFAULT NULL AFTER `status`');
$ensureColumn('store_giveaway_entries', 'has_multiplier', 'TINYINT(1) NOT NULL DEFAULT 0 AFTER `is_winner`');
$ensureColumn('verification_requests', 'is_priority', 'TINYINT(1) NOT NULL DEFAULT 0 AFTER `status`');

echo "Migration complete.\n";
