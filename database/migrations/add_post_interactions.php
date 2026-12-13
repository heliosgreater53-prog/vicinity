<?php
/**
 * Migration: Add post interactions (reactions, comments, pins, reports)
 * - posts.dislikes_count
 * - post_reactions
 * - post_comments
 * - post_pins
 * - post_reports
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

// 1. Add dislikes_count to posts
$cols = $pdo->query("DESCRIBE posts")->fetchAll(PDO::FETCH_COLUMN);
if (!in_array('dislikes_count', $cols, true)) {
    $pdo->exec("ALTER TABLE `posts` ADD COLUMN `dislikes_count` INT UNSIGNED NOT NULL DEFAULT 0 AFTER `likes_count`");
    echo "Added column: posts.dislikes_count\n";
} else {
    echo "Column exists: posts.dislikes_count\n";
}

// 2. post_reactions
$pdo->exec("CREATE TABLE IF NOT EXISTS `post_reactions` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `post_id`    INT UNSIGNED NOT NULL,
    `user_id`    INT UNSIGNED NOT NULL,
    `reaction`   ENUM('like','dislike') NOT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_pr_post_user` (`post_id`, `user_id`),
    INDEX `idx_pr_post` (`post_id`),
    CONSTRAINT `fk_pr_post` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_pr_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
echo "Ensured table: post_reactions\n";

// 3. post_comments
$pdo->exec("CREATE TABLE IF NOT EXISTS `post_comments` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `post_id`    INT UNSIGNED NOT NULL,
    `user_id`    INT UNSIGNED NOT NULL,
    `content`    TEXT NOT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_pc_post` (`post_id`, `id`),
    CONSTRAINT `fk_pc_post` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_pc_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
echo "Ensured table: post_comments\n";

// 4. post_pins
$pdo->exec("CREATE TABLE IF NOT EXISTS `post_pins` (
    `id`        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `post_id`   INT UNSIGNED NOT NULL,
    `user_id`   INT UNSIGNED NOT NULL,
    `pinned_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_pp_post_user` (`post_id`, `user_id`),
    INDEX `idx_pp_user` (`user_id`),
    CONSTRAINT `fk_pp_post` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_pp_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
echo "Ensured table: post_pins\n";

// 5. post_reports
$pdo->exec("CREATE TABLE IF NOT EXISTS `post_reports` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `post_id`    INT UNSIGNED NOT NULL,
    `user_id`    INT UNSIGNED NOT NULL,
    `reason`     VARCHAR(100) NOT NULL DEFAULT 'inappropriate',
    `details`    VARCHAR(500) NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_prep_post_user` (`post_id`, `user_id`),
    INDEX `idx_prep_post` (`post_id`),
    CONSTRAINT `fk_prep_post` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_prep_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
echo "Ensured table: post_reports\n";

echo "Migration complete!\n";
