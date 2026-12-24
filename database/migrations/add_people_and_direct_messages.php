<?php

declare(strict_types=1);

/**
 * Migration: Create friendships and direct_messages tables for the People page
 * (Discover, Friends, Mutual Friends / People You May Know, Requests) and
 * real-time friend Messenger chat with live online presence.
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
    CREATE TABLE IF NOT EXISTS `friendships` (
        `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `requester_id` INT UNSIGNED NOT NULL,
        `addressee_id` INT UNSIGNED NOT NULL,
        `status` ENUM('pending', 'accepted', 'declined') NOT NULL DEFAULT 'pending',
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY `uq_friendship_pair` (`requester_id`, `addressee_id`),
        INDEX `idx_fs_addressee_status` (`addressee_id`, `status`),
        INDEX `idx_fs_requester_status` (`requester_id`, `status`),
        CONSTRAINT `fk_fs_requester` FOREIGN KEY (`requester_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
        CONSTRAINT `fk_fs_addressee` FOREIGN KEY (`addressee_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");
echo "Ensured table: friendships\n";

$pdo->exec("
    CREATE TABLE IF NOT EXISTS `direct_messages` (
        `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `sender_id` INT UNSIGNED NOT NULL,
        `receiver_id` INT UNSIGNED NOT NULL,
        `message` TEXT NOT NULL,
        `is_read` TINYINT(1) NOT NULL DEFAULT 0,
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX `idx_dm_pair` (`sender_id`, `receiver_id`, `id`),
        INDEX `idx_dm_receiver_read` (`receiver_id`, `is_read`, `id`),
        CONSTRAINT `fk_dm_sender` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
        CONSTRAINT `fk_dm_receiver` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");
echo "Ensured table: direct_messages\n";

echo "Migration complete!\n";
