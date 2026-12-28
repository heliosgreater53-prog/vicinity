<?php

declare(strict_types=1);

/**
 * Migration: Admin Dashboard tables, user role/suspension columns,
 * DB-driven Point Shop perks, point adjustments, audit logs, and admin seed.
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

\Core\Application::getInstance($root);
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

// 1. User roles & moderation status
$ensureColumn($pdo, 'users', 'role', "ENUM('member','moderator','admin') NOT NULL DEFAULT 'member' AFTER `is_verified`");
$ensureColumn($pdo, 'users', 'is_suspended', 'TINYINT(1) NOT NULL DEFAULT 0 AFTER `role`');
$ensureColumn($pdo, 'users', 'suspended_until', 'DATETIME NULL AFTER `is_suspended`');
$ensureColumn($pdo, 'users', 'ban_reason', 'VARCHAR(500) NULL AFTER `suspended_until`');

// 2. Support ticket admin tracking
$ensureColumn($pdo, 'support_tickets', 'admin_note', 'TEXT NULL');
$ensureColumn($pdo, 'support_tickets', 'resolved_by', 'INT UNSIGNED NULL');
$ensureColumn($pdo, 'support_tickets', 'resolved_at', 'DATETIME NULL');

// 3. Point redemption fulfillment tracking
$ensureColumn($pdo, 'point_redemptions', 'status', "ENUM('fulfilled','pending','cancelled') NOT NULL DEFAULT 'fulfilled' AFTER `meta_json`");
$ensureColumn($pdo, 'point_redemptions', 'fulfilled_by', 'INT UNSIGNED NULL AFTER `status`');
$ensureColumn($pdo, 'point_redemptions', 'fulfilled_at', 'DATETIME NULL AFTER `fulfilled_by`');

// 4. DB-driven Point Shop catalog (shop_perks)
$pdo->exec("
    CREATE TABLE IF NOT EXISTS `shop_perks` (
        `id`             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `perk_key`       VARCHAR(64) NOT NULL,
        `title`          VARCHAR(140) NOT NULL,
        `description`    VARCHAR(500) NOT NULL,
        `cost`           INT UNSIGNED NOT NULL DEFAULT 50,
        `category`       VARCHAR(60) NOT NULL DEFAULT 'General',
        `icon`           VARCHAR(80) NOT NULL DEFAULT 'fa-sparkles',
        `effect_type`    ENUM('boost_store','boost_post','giveaway_multiplier','verify_fast_track','avatar_flair','custom_reward') NOT NULL DEFAULT 'custom_reward',
        `duration_hours` INT UNSIGNED NULL,
        `flair_value`    VARCHAR(40) NULL,
        `reward_code`    VARCHAR(160) NULL,
        `stock_limit`    INT UNSIGNED NULL,
        `is_active`      TINYINT(1) NOT NULL DEFAULT 1,
        `sort_order`     INT NOT NULL DEFAULT 0,
        `created_at`     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at`     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY `uq_sp_key` (`perk_key`),
        INDEX `idx_sp_active` (`is_active`, `sort_order`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");
echo "Ensured table: shop_perks\n";

$defaultPerks = [
    ['boost_store', 'Boost Store Listing (48h)', 'Pin your active Store item with a Featured badge at the top of the Buy tab for 48 hours.', 50, 'Visibility', 'fa-rocket', 'boost_store', 48, null, 1],
    ['boost_post', 'Boost Feed Post (24h)', 'Highlight your post or Lost & Found alert near the top of the neighborhood feed for 24 hours.', 30, 'Visibility', 'fa-bullhorn', 'boost_post', 24, null, 2],
    ['giveaway_multiplier', 'Giveaway 2× Lucky Entry', 'Double your random draw weight and display a 2× Lucky badge in an active giveaway.', 25, 'Giveaways', 'fa-ticket', 'giveaway_multiplier', null, null, 3],
    ['verify_fast_track', 'Verification Fast-Track', 'Flag your verification request as Priority Review in the Verification Center.', 60, 'Trust', 'fa-circle-check', 'verify_fast_track', null, null, 4],
    ['flair_emerald', 'Emerald Glow Ring', 'Unlock a glowing emerald aura around your avatar on your profile, feed, and leaderboard.', 40, 'Profile Flair', 'fa-sparkles', 'avatar_flair', null, 'emerald', 5],
    ['flair_star', 'Neighborhood Star Flair', 'Unlock a violet star halo around your avatar to stand out in discussions.', 45, 'Profile Flair', 'fa-star', 'avatar_flair', null, 'star', 6],
    ['flair_gold', 'Golden Pillar Ring', 'Unlock a warm gold ring around your avatar across Vicinity.', 55, 'Profile Flair', 'fa-crown', 'avatar_flair', null, 'gold', 7],
];

$insPerk = $pdo->prepare(
    "INSERT IGNORE INTO `shop_perks`
     (`perk_key`, `title`, `description`, `cost`, `category`, `icon`, `effect_type`, `duration_hours`, `flair_value`, `is_active`, `sort_order`, `created_at`, `updated_at`)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?, NOW(), NOW())"
);
foreach ($defaultPerks as $dp) {
    $insPerk->execute($dp);
}
echo "Seeded default perks into shop_perks.\n";

// 5. Admin manual point adjustments
$pdo->exec("
    CREATE TABLE IF NOT EXISTS `point_adjustments` (
        `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `user_id`    INT UNSIGNED NOT NULL,
        `admin_id`   INT UNSIGNED NOT NULL,
        `delta`      INT NOT NULL,
        `reason`     VARCHAR(255) NOT NULL,
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX `idx_padj_user` (`user_id`, `created_at`),
        CONSTRAINT `fk_padj_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");
echo "Ensured table: point_adjustments\n";

// 6. Admin Audit Log
$pdo->exec("
    CREATE TABLE IF NOT EXISTS `admin_audit_logs` (
        `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `admin_id`    INT UNSIGNED NOT NULL,
        `action`      VARCHAR(80) NOT NULL,
        `target_type` VARCHAR(50) NULL,
        `target_id`   INT UNSIGNED NULL,
        `summary`     VARCHAR(255) NOT NULL,
        `meta_json`   TEXT NULL,
        `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX `idx_aal_created` (`created_at`),
        INDEX `idx_aal_admin` (`admin_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");
echo "Ensured table: admin_audit_logs\n";

// 7. Create / ensure Admin account with password "admin123"
$adminEmail = 'admin@vicinity.local';
$hash       = password_hash('admin123', PASSWORD_BCRYPT);

$existing = $pdo->prepare("SELECT id FROM users WHERE email = :em LIMIT 1");
$existing->execute([':em' => $adminEmail]);
$adminId = (int) $existing->fetchColumn();

if ($adminId > 0) {
    $pdo->prepare(
        "UPDATE users
            SET password = :pw, role = 'admin', is_verified = 1, verified_at = COALESCE(verified_at, NOW()),
                is_suspended = 0, suspended_until = NULL, ban_reason = NULL
          WHERE id = :id"
    )->execute([':pw' => $hash, ':id' => $adminId]);
    echo "Updated existing admin account #{$adminId} ({$adminEmail}).\n";
} else {
    $pdo->prepare(
        "INSERT INTO users (name, email, password, handle, bio, location, lga, is_verified, verified_at, role, is_suspended, created_at, updated_at)
         VALUES (:name, :email, :pw, :handle, :bio, :loc, :lga, 1, NOW(), 'admin', 0, NOW(), NOW())"
    )->execute([
        ':name'   => 'Vicinity Admin',
        ':email'  => $adminEmail,
        ':pw'     => $hash,
        ':handle' => 'vicinityadmin',
        ':bio'    => 'Vicinity platform administrator & neighborhood moderator.',
        ':loc'    => 'Lagos',
        ':lga'    => 'surulere',
    ]);
    $adminId = (int) $pdo->lastInsertId();
    echo "Created admin account #{$adminId} ({$adminEmail}).\n";
}

echo "Admin Dashboard migration complete!\n";
