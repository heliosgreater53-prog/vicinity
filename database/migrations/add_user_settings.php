<?php

declare(strict_types=1);

/**
 * Migration: Create user_settings table to persist notification toggles,
 * privacy visibility, appearance/density/language, additional community areas,
 * blocked users, muted keywords, connected apps, and 3-month community cooldown.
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

$pdo->exec("
    CREATE TABLE IF NOT EXISTS `user_settings` (
        `user_id` INT UNSIGNED NOT NULL PRIMARY KEY,
        `preferences` LONGTEXT NULL,
        `additional_areas` TEXT NULL,
        `blocked_user_ids` TEXT NULL,
        `muted_keywords` TEXT NULL,
        `connected_apps` TEXT NULL,
        `community_changed_at` DATETIME NULL,
        `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        CONSTRAINT `fk_user_settings_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");

echo "Ensured table: user_settings\n";
echo "Migration complete!\n";
