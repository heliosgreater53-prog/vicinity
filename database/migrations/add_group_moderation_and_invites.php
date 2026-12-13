<?php
/**
 * Migration: Add group moderation & invitations support
 * - community_members.is_muted
 * - community_bans
 * - community_invitations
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

// 1. Add is_muted column to community_members
$cols = $pdo->query("DESCRIBE community_members")->fetchAll(PDO::FETCH_COLUMN);
if (!in_array('is_muted', $cols, true)) {
    $pdo->exec("ALTER TABLE `community_members` ADD COLUMN `is_muted` TINYINT(1) NOT NULL DEFAULT 0 AFTER `role`");
    echo "Added column: community_members.is_muted\n";
} else {
    echo "Column exists: community_members.is_muted\n";
}

// 2. Create community_bans table
$pdo->exec("CREATE TABLE IF NOT EXISTS `community_bans` (
    `id`           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `community_id` INT UNSIGNED NOT NULL,
    `user_id`      INT UNSIGNED NOT NULL,
    `banned_by`    INT UNSIGNED NULL,
    `created_at`   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_cb` (`community_id`, `user_id`),
    INDEX `idx_cb_community` (`community_id`),
    INDEX `idx_cb_user` (`user_id`),
    CONSTRAINT `fk_cb_community` FOREIGN KEY (`community_id`) REFERENCES `communities` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_cb_user`      FOREIGN KEY (`user_id`)      REFERENCES `users` (`id`)       ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
echo "Ensured table: community_bans\n";

// 3. Create community_invitations table
$pdo->exec("CREATE TABLE IF NOT EXISTS `community_invitations` (
    `id`           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `community_id` INT UNSIGNED NOT NULL,
    `inviter_id`   INT UNSIGNED NOT NULL,
    `invitee_id`   INT UNSIGNED NOT NULL,
    `status`       ENUM('pending','accepted','declined') NOT NULL DEFAULT 'pending',
    `created_at`   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_ci` (`community_id`, `invitee_id`),
    INDEX `idx_ci_invitee_status` (`invitee_id`, `status`),
    CONSTRAINT `fk_ci_community` FOREIGN KEY (`community_id`) REFERENCES `communities` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_ci_inviter`   FOREIGN KEY (`inviter_id`)   REFERENCES `users` (`id`)       ON DELETE CASCADE,
    CONSTRAINT `fk_ci_invitee`   FOREIGN KEY (`invitee_id`)   REFERENCES `users` (`id`)       ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
echo "Ensured table: community_invitations\n";

echo "Migration complete!\n";
