<?php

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

$ensureColumn = static function (\PDO $pdo, string $table, string $column, string $definition): void {
    $cols = $pdo->query("DESCRIBE `{$table}`")->fetchAll(\PDO::FETCH_COLUMN);
    if (!in_array($column, $cols, true)) {
        $pdo->exec("ALTER TABLE `{$table}` ADD COLUMN `{$column}` {$definition}");
        echo "Added column: {$table}.{$column}\n";
    } else {
        echo "Column exists: {$table}.{$column}\n";
    }
};

// 1. Real Verification columns on businesses & users
$ensureColumn($pdo, 'businesses', 'is_verified', 'TINYINT(1) NOT NULL DEFAULT 0');
$ensureColumn($pdo, 'businesses', 'verified_at', 'DATETIME NULL');
$ensureColumn($pdo, 'users', 'is_verified', 'TINYINT(1) NOT NULL DEFAULT 0');
$ensureColumn($pdo, 'users', 'verified_at', 'DATETIME NULL');

// Ensure saved_items.item_type supports 'store'
$savedItemTypeCol = $pdo->query("SHOW COLUMNS FROM `saved_items` LIKE 'item_type'")->fetch(\PDO::FETCH_ASSOC);
if ($savedItemTypeCol && str_contains(strtolower((string) $savedItemTypeCol['Type']), 'enum') && !str_contains(strtolower((string) $savedItemTypeCol['Type']), "'store'")) {
    $pdo->exec("ALTER TABLE `saved_items` MODIFY COLUMN `item_type` VARCHAR(32) NOT NULL");
    echo "Widened saved_items.item_type to VARCHAR(32)\n";
}

// 2. Business Reviews
$pdo->exec("CREATE TABLE IF NOT EXISTS `business_reviews` (
    `id`               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `business_id`      INT UNSIGNED NOT NULL,
    `user_id`          INT UNSIGNED NOT NULL,
    `rating`           TINYINT UNSIGNED NOT NULL DEFAULT 5,
    `title`            VARCHAR(150) NULL,
    `body`             TEXT NOT NULL,
    `photo_url`        VARCHAR(500) NULL,
    `owner_reply`      TEXT NULL,
    `owner_replied_at` DATETIME NULL,
    `created_at`       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_br_biz_user` (`business_id`, `user_id`),
    INDEX `idx_br_biz` (`business_id`, `created_at`),
    CONSTRAINT `fk_br_biz` FOREIGN KEY (`business_id`) REFERENCES `businesses` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_br_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
echo "Ensured table: business_reviews\n";

// 3. Verification Requests
$pdo->exec("CREATE TABLE IF NOT EXISTS `verification_requests` (
    `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id`       INT UNSIGNED NOT NULL,
    `entity_type`   ENUM('business','user') NOT NULL,
    `entity_id`     INT UNSIGNED NOT NULL,
    `evidence_note` TEXT NOT NULL,
    `contact_info`  VARCHAR(255) NULL,
    `document_url`  VARCHAR(500) NULL,
    `status`        ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
    `reviewer_note` VARCHAR(500) NULL,
    `reviewed_at`   DATETIME NULL,
    `created_at`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_vr_entity` (`entity_type`, `entity_id`),
    INDEX `idx_vr_status` (`status`, `created_at`),
    CONSTRAINT `fk_vr_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
echo "Ensured table: verification_requests\n";

// 4. Store Items (Neighborhood Buy / Sell / Swap / Free)
$pdo->exec("CREATE TABLE IF NOT EXISTS `store_items` (
    `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id`         INT UNSIGNED NOT NULL,
    `title`           VARCHAR(150) NOT NULL,
    `description`     TEXT NOT NULL,
    `listing_type`    ENUM('sell','swap','free') NOT NULL DEFAULT 'sell',
    `category`        VARCHAR(80) NOT NULL DEFAULT 'Other',
    `condition_state` ENUM('new','like_new','good','fair') NOT NULL DEFAULT 'good',
    `price`           DECIMAL(12,2) NULL,
    `location`        VARCHAR(255) NOT NULL,
    `lga`             VARCHAR(80) NULL,
    `images_json`     TEXT NULL,
    `contact_phone`   VARCHAR(60) NULL,
    `status`          ENUM('active','reserved','sold') NOT NULL DEFAULT 'active',
    `views_count`     INT UNSIGNED NOT NULL DEFAULT 0,
    `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_si_status` (`status`, `created_at`),
    INDEX `idx_si_category` (`category`),
    INDEX `idx_si_lga` (`lga`),
    CONSTRAINT `fk_si_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
echo "Ensured table: store_items\n";

// 5. Post Polls
$pdo->exec("CREATE TABLE IF NOT EXISTS `post_polls` (
    `id`              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `post_id`         INT UNSIGNED NOT NULL,
    `question`        VARCHAR(255) NOT NULL,
    `allows_multiple` TINYINT(1) NOT NULL DEFAULT 0,
    `ends_at`         DATETIME NULL,
    `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_poll_post` (`post_id`),
    CONSTRAINT `fk_poll_post` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
echo "Ensured table: post_polls\n";

$pdo->exec("CREATE TABLE IF NOT EXISTS `post_poll_options` (
    `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `poll_id`     INT UNSIGNED NOT NULL,
    `label`       VARCHAR(160) NOT NULL,
    `votes_count` INT UNSIGNED NOT NULL DEFAULT 0,
    `sort_order`  INT UNSIGNED NOT NULL DEFAULT 0,
    INDEX `idx_ppo_poll` (`poll_id`, `sort_order`),
    CONSTRAINT `fk_ppo_poll` FOREIGN KEY (`poll_id`) REFERENCES `post_polls` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
echo "Ensured table: post_poll_options\n";

$pdo->exec("CREATE TABLE IF NOT EXISTS `post_poll_votes` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `poll_id`    INT UNSIGNED NOT NULL,
    `option_id`  INT UNSIGNED NOT NULL,
    `user_id`    INT UNSIGNED NOT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_ppv_user_opt` (`poll_id`, `option_id`, `user_id`),
    INDEX `idx_ppv_poll_user` (`poll_id`, `user_id`),
    CONSTRAINT `fk_ppv_poll` FOREIGN KEY (`poll_id`) REFERENCES `post_polls` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_ppv_opt` FOREIGN KEY (`option_id`) REFERENCES `post_poll_options` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_ppv_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
echo "Ensured table: post_poll_votes\n";

// 6. Custom Saved Collections
$pdo->exec("CREATE TABLE IF NOT EXISTS `saved_collections` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id`    INT UNSIGNED NOT NULL,
    `name`       VARCHAR(80) NOT NULL,
    `icon`       VARCHAR(60) NOT NULL DEFAULT 'fa-folder',
    `color`      VARCHAR(20) NOT NULL DEFAULT '#26a65b',
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_sc_user_name` (`user_id`, `name`),
    INDEX `idx_sc_user` (`user_id`),
    CONSTRAINT `fk_sc_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
echo "Ensured table: saved_collections\n";

$ensureColumn($pdo, 'saved_items', 'collection_id', 'INT UNSIGNED NULL');

// 7. Utility & Alert Status Board (Community Pulse)
$pdo->exec("CREATE TABLE IF NOT EXISTS `pulse_alerts` (
    `id`             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id`        INT UNSIGNED NOT NULL,
    `category`       ENUM('power','water','road','security','internet','other') NOT NULL DEFAULT 'power',
    `severity`       ENUM('info','warning','critical') NOT NULL DEFAULT 'warning',
    `title`          VARCHAR(150) NOT NULL,
    `description`    TEXT NOT NULL,
    `area`           VARCHAR(150) NOT NULL,
    `lga`            VARCHAR(80) NULL,
    `status`         ENUM('active','resolved') NOT NULL DEFAULT 'active',
    `still_count`    INT UNSIGNED NOT NULL DEFAULT 1,
    `resolved_count` INT UNSIGNED NOT NULL DEFAULT 0,
    `resolved_at`    DATETIME NULL,
    `created_at`     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_pa_status` (`status`, `created_at`),
    INDEX `idx_pa_cat` (`category`),
    INDEX `idx_pa_lga` (`lga`),
    CONSTRAINT `fk_pa_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
echo "Ensured table: pulse_alerts\n";

$pdo->exec("CREATE TABLE IF NOT EXISTS `pulse_confirmations` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `alert_id`   INT UNSIGNED NOT NULL,
    `user_id`    INT UNSIGNED NOT NULL,
    `vote`       ENUM('still','resolved') NOT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_pconf_alert_user` (`alert_id`, `user_id`),
    CONSTRAINT `fk_pconf_alert` FOREIGN KEY (`alert_id`) REFERENCES `pulse_alerts` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_pconf_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
echo "Ensured table: pulse_confirmations\n";

// 8. Threaded Comments & Comment Likes
$ensureColumn($pdo, 'post_comments', 'parent_id', 'INT UNSIGNED NULL AFTER `user_id`');
$ensureColumn($pdo, 'post_comments', 'likes_count', 'INT UNSIGNED NOT NULL DEFAULT 0 AFTER `content`');
$ensureColumn($pdo, 'post_comments', 'updated_at', 'DATETIME NULL AFTER `created_at`');

$pdo->exec("CREATE TABLE IF NOT EXISTS `post_comment_likes` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `comment_id` INT UNSIGNED NOT NULL,
    `user_id`    INT UNSIGNED NOT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_pcl_comment_user` (`comment_id`, `user_id`),
    CONSTRAINT `fk_pcl_comment` FOREIGN KEY (`comment_id`) REFERENCES `post_comments` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_pcl_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
echo "Ensured table: post_comment_likes\n";

// 9. Richer Messaging (DMs & Group Chat)
$ensureColumn($pdo, 'direct_messages', 'reply_to_id', 'INT UNSIGNED NULL');
$ensureColumn($pdo, 'direct_messages', 'attachment_url', 'VARCHAR(500) NULL');
$ensureColumn($pdo, 'direct_messages', 'attachment_type', 'VARCHAR(30) NULL');
$ensureColumn($pdo, 'direct_messages', 'attachment_name', 'VARCHAR(255) NULL');
$ensureColumn($pdo, 'direct_messages', 'share_type', 'VARCHAR(30) NULL');
$ensureColumn($pdo, 'direct_messages', 'share_id', 'INT UNSIGNED NULL');
$ensureColumn($pdo, 'direct_messages', 'edited_at', 'DATETIME NULL');
$ensureColumn($pdo, 'direct_messages', 'deleted_at', 'DATETIME NULL');
$ensureColumn($pdo, 'direct_messages', 'read_at', 'DATETIME NULL');

$pdo->exec("CREATE TABLE IF NOT EXISTS `direct_message_reactions` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `message_id` INT UNSIGNED NOT NULL,
    `user_id`    INT UNSIGNED NOT NULL,
    `emoji`      VARCHAR(16) NOT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_dmr_msg_user_emoji` (`message_id`, `user_id`, `emoji`),
    CONSTRAINT `fk_dmr_msg` FOREIGN KEY (`message_id`) REFERENCES `direct_messages` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_dmr_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
echo "Ensured table: direct_message_reactions\n";

$ensureColumn($pdo, 'community_messages', 'reply_to_id', 'INT UNSIGNED NULL');
$ensureColumn($pdo, 'community_messages', 'attachment_url', 'VARCHAR(500) NULL');
$ensureColumn($pdo, 'community_messages', 'attachment_type', 'VARCHAR(30) NULL');
$ensureColumn($pdo, 'community_messages', 'attachment_name', 'VARCHAR(255) NULL');
$ensureColumn($pdo, 'community_messages', 'share_type', 'VARCHAR(30) NULL');
$ensureColumn($pdo, 'community_messages', 'share_id', 'INT UNSIGNED NULL');
$ensureColumn($pdo, 'community_messages', 'edited_at', 'DATETIME NULL');
$ensureColumn($pdo, 'community_messages', 'deleted_at', 'DATETIME NULL');

$pdo->exec("CREATE TABLE IF NOT EXISTS `community_message_reactions` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `message_id` INT UNSIGNED NOT NULL,
    `user_id`    INT UNSIGNED NOT NULL,
    `emoji`      VARCHAR(16) NOT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_cmr_msg_user_emoji` (`message_id`, `user_id`, `emoji`),
    CONSTRAINT `fk_cmr_msg` FOREIGN KEY (`message_id`) REFERENCES `community_messages` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_cmr_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
echo "Ensured table: community_message_reactions\n";

$pdo->exec("CREATE TABLE IF NOT EXISTS `typing_states` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id`    INT UNSIGNED NOT NULL,
    `scope`      ENUM('dm','group') NOT NULL,
    `target_id`  INT UNSIGNED NOT NULL,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_ts_user_scope_target` (`user_id`, `scope`, `target_id`),
    INDEX `idx_ts_scope_target` (`scope`, `target_id`, `updated_at`),
    CONSTRAINT `fk_ts_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
echo "Ensured table: typing_states\n";

// 10. Support Tickets (Contact Us & Bug Reports)
$pdo->exec("CREATE TABLE IF NOT EXISTS `support_tickets` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id`    INT UNSIGNED NULL,
    `type`       ENUM('contact','bug') NOT NULL DEFAULT 'contact',
    `name`       VARCHAR(120) NOT NULL,
    `email`      VARCHAR(160) NOT NULL,
    `subject`    VARCHAR(200) NOT NULL,
    `message`    TEXT NOT NULL,
    `page_url`   VARCHAR(300) NULL,
    `severity`   VARCHAR(30) NULL,
    `status`     ENUM('open','in_review','closed') NOT NULL DEFAULT 'open',
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_st_type_status` (`type`, `status`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
echo "Ensured table: support_tickets\n";

// Seed initial utility alerts only if table is empty (so Community Pulse feels alive right away)
$pulseCount = (int) $pdo->query("SELECT COUNT(*) FROM pulse_alerts")->fetchColumn();
$firstUserId = (int) $pdo->query("SELECT id FROM users ORDER BY id ASC LIMIT 1")->fetchColumn();
if ($pulseCount === 0 && $firstUserId > 0) {
    $seed = $pdo->prepare(
        "INSERT INTO pulse_alerts (user_id, category, severity, title, description, area, lga, status, still_count, resolved_count, created_at)
         VALUES (:uid, :cat, :sev, :title, :desc, :area, :lga, :status, :still, :res, :created)"
    );
    $seed->execute([
        ':uid' => $firstUserId, ':cat' => 'power', ':sev' => 'warning',
        ':title' => 'Feeder line maintenance affecting Bode Thomas',
        ':desc' => 'Electricity supply went off around 9:30 AM. EKEDC team reportedly working on transformer switching along Adeniran Ogunsanya.',
        ':area' => 'Bode Thomas / Adeniran Ogunsanya', ':lga' => 'surulere', ':status' => 'active', ':still' => 4, ':res' => 0,
        ':created' => date('Y-m-d H:i:s', time() - 3600 * 2),
    ]);
    $seed->execute([
        ':uid' => $firstUserId, ':cat' => 'road', ':sev' => 'info',
        ':title' => 'Slow traffic near National Stadium junction',
        ':desc' => 'Road resurfacing crew occupying the inner lane inbound Funsho Williams Avenue. Expect 15–20 min delays.',
        ':area' => 'National Stadium', ':lga' => 'surulere', ':status' => 'active', ':still' => 2, ':res' => 0,
        ':created' => date('Y-m-d H:i:s', time() - 3600 * 5),
    ]);
    echo "Seeded initial Community Pulse alerts.\n";
}

echo "Mega features migration complete!\n";
