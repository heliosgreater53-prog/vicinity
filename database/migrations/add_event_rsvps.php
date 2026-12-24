<?php
/**
 * Migration: Add `event_rsvps` table for persistent per-user event RSVPs.
 */

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/core/helpers.php';
require_once dirname(__DIR__, 2) . '/core/Database.php';

$envFile = dirname(__DIR__, 2) . '/.env';
if (file_exists($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$k, $v] = explode('=', $line, 2);
        $_ENV[trim($k)] = trim($v);
    }
}

$pdo = \Core\Database::getInstance()->getPdo();

$pdo->exec("CREATE TABLE IF NOT EXISTS `event_rsvps` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `event_id`   INT UNSIGNED NOT NULL,
    `user_id`    INT UNSIGNED NOT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_er_event_user` (`event_id`, `user_id`),
    INDEX `idx_er_event` (`event_id`),
    INDEX `idx_er_user` (`user_id`),
    CONSTRAINT `fk_er_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_er_user`  FOREIGN KEY (`user_id`)  REFERENCES `users` (`id`)  ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
echo "Ensured table: event_rsvps\n";

// Keep existing events' attendees_count aligned with real RSVP rows
$pdo->exec("UPDATE `events` e SET e.attendees_count = (SELECT COUNT(*) FROM `event_rsvps` r WHERE r.event_id = e.id)");
echo "Synchronized events.attendees_count with event_rsvps\n";
echo "Migration complete!\n";
