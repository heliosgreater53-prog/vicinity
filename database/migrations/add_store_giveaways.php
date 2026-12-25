<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/core/helpers.php';
require_once dirname(__DIR__, 2) . '/core/Database.php';

$envFile = dirname(__DIR__, 2) . '/.env';
if (file_exists($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) continue;
        [$k, $v] = explode('=', $line, 2);
        $_ENV[trim($k)] = trim($v);
    }
}

$pdo = \Core\Database::getInstance()->getPdo();

$ensureCol = static function (\PDO $pdo, string $table, string $col, string $def): void {
    $cols = $pdo->query("DESCRIBE `{$table}`")->fetchAll(\PDO::FETCH_COLUMN);
    if (!in_array($col, $cols, true)) {
        $pdo->exec("ALTER TABLE `{$table}` ADD COLUMN `{$col}` {$def}");
        echo "Added column: {$table}.{$col}\n";
    } else {
        echo "Column exists: {$table}.{$col}\n";
    }
};

$ensureCol($pdo, 'store_items', 'buyer_id', 'INT UNSIGNED NULL');
$ensureCol($pdo, 'store_items', 'bought_at', 'DATETIME NULL');

$pdo->exec("CREATE TABLE IF NOT EXISTS `store_giveaways` (
    `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id`     INT UNSIGNED NOT NULL,
    `title`       VARCHAR(160) NOT NULL,
    `prize_name`  VARCHAR(160) NOT NULL,
    `description` TEXT NOT NULL,
    `category`    VARCHAR(80) NOT NULL DEFAULT 'Other',
    `location`    VARCHAR(255) NOT NULL,
    `image_url`   VARCHAR(500) NULL,
    `max_winners` INT UNSIGNED NOT NULL DEFAULT 1,
    `ends_at`     DATETIME NULL,
    `status`      ENUM('active','ended') NOT NULL DEFAULT 'active',
    `ended_at`    DATETIME NULL,
    `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_sg_status` (`status`, `created_at`),
    CONSTRAINT `fk_sg_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
echo "Ensured table: store_giveaways\n";

$pdo->exec("CREATE TABLE IF NOT EXISTS `store_giveaway_entries` (
    `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `giveaway_id` INT UNSIGNED NOT NULL,
    `user_id`     INT UNSIGNED NOT NULL,
    `is_winner`   TINYINT(1) NOT NULL DEFAULT 0,
    `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_sge_ga_user` (`giveaway_id`, `user_id`),
    INDEX `idx_sge_ga` (`giveaway_id`),
    CONSTRAINT `fk_sge_ga` FOREIGN KEY (`giveaway_id`) REFERENCES `store_giveaways` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_sge_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
echo "Ensured table: store_giveaway_entries\n";

// Seed 1 active + 1 past giveaway if empty so users can immediately see both states
$gCnt = (int) $pdo->query("SELECT COUNT(*) FROM store_giveaways")->fetchColumn();
$users = $pdo->query("SELECT id FROM users ORDER BY id ASC LIMIT 3")->fetchAll(\PDO::FETCH_COLUMN);
if ($gCnt === 0 && count($users) >= 2) {
    $host = (int) $users[0];
    $u2   = (int) $users[1];
    $u3   = (int) ($users[2] ?? $users[1]);

    $ins = $pdo->prepare(
        "INSERT INTO store_giveaways (user_id, title, prize_name, description, category, location, max_winners, ends_at, status, ended_at, created_at)
         VALUES (:uid, :t, :p, :d, :c, :loc, :mw, :ea, :st, :ended, :cr)"
    );

    // Active giveaway
    $ins->execute([
        ':uid' => $host,
        ':t'   => 'Neighborhood Weekend Tech Bundle',
        ':p'   => 'Bluetooth Earbuds + USB-C Fast Charger',
        ':d'   => 'Giving away a lightly used wireless earbud set and fast charger to a lucky neighbor in Surulere! Join below before the draw closes.',
        ':c'   => 'Phones & Gadgets',
        ':loc' => 'Bode Thomas, Surulere',
        ':mw'  => 1,
        ':ea'  => date('Y-m-d H:i:s', time() + 86400 * 5),
        ':st'  => 'active',
        ':ended' => null,
        ':cr'  => date('Y-m-d H:i:s', time() - 3600 * 4),
    ]);
    $activeId = (int) $pdo->lastInsertId();
    $pdo->prepare("INSERT IGNORE INTO store_giveaway_entries (giveaway_id, user_id, is_winner) VALUES (?, ?, 0)")
        ->execute([$activeId, $u2]);

    // Past giveaway with winner
    $ins->execute([
        ':uid' => $host,
        ':t'   => 'December Coffee Voucher Giveaway',
        ':p'   => '₦5,000 Local Cafe Voucher',
        ':d'   => 'Thank you to everyone who participated in our holiday neighborhood giveaway!',
        ':c'   => 'Food & Produce',
        ':loc' => 'Adeniran Ogunsanya, Surulere',
        ':mw'  => 1,
        ':ea'  => date('Y-m-d H:i:s', time() - 86400 * 2),
        ':st'  => 'ended',
        ':ended' => date('Y-m-d H:i:s', time() - 86400 * 2),
        ':cr'  => date('Y-m-d H:i:s', time() - 86400 * 7),
    ]);
    $pastId = (int) $pdo->lastInsertId();
    $pdo->prepare("INSERT IGNORE INTO store_giveaway_entries (giveaway_id, user_id, is_winner) VALUES (?, ?, 1)")
        ->execute([$pastId, $u3]);
    echo "Seeded 1 active and 1 past giveaway.\n";
}

echo "Store giveaways migration complete!\n";
