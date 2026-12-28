<?php

declare(strict_types=1);

/**
 * Migration: Add entry mode columns to store_giveaways & store_giveaway_entries.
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

$ensureColumn('store_giveaways', 'entry_mode', "VARCHAR(30) NOT NULL DEFAULT 'open' AFTER `max_winners`");
$ensureColumn('store_giveaways', 'entry_question', "VARCHAR(255) NULL DEFAULT NULL AFTER `entry_mode`");

$ensureColumn('store_giveaway_entries', 'entry_answer', "VARCHAR(500) NULL DEFAULT NULL AFTER `is_winner`");
$ensureColumn('store_giveaway_entries', 'referred_by', "INT(10) UNSIGNED NULL DEFAULT NULL AFTER `entry_answer`");
$ensureColumn('store_giveaway_entries', 'shared_at', "DATETIME NULL DEFAULT NULL AFTER `referred_by`");

echo "Migration complete.\n";
