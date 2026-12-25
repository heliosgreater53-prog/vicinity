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

$pdo->exec("CREATE TABLE IF NOT EXISTS `news_articles` (
    `id`             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id`        INT UNSIGNED NOT NULL,
    `headline`       VARCHAR(180) NOT NULL,
    `summary`        VARCHAR(360) NOT NULL,
    `body`           TEXT NOT NULL,
    `category`       VARCHAR(50) NOT NULL DEFAULT 'local',
    `area`           VARCHAR(150) NULL,
    `lga`            VARCHAR(80) NULL,
    `cover_image`    VARCHAR(500) NULL,
    `is_breaking`    TINYINT(1) NOT NULL DEFAULT 0,
    `helpful_count`  INT UNSIGNED NOT NULL DEFAULT 0,
    `views_count`    INT UNSIGNED NOT NULL DEFAULT 0,
    `created_at`     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_na_cat` (`category`, `created_at`),
    INDEX `idx_na_breaking` (`is_breaking`, `created_at`),
    CONSTRAINT `fk_na_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
echo "Ensured table: news_articles\n";

$pdo->exec("CREATE TABLE IF NOT EXISTS `news_reactions` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `article_id` INT UNSIGNED NOT NULL,
    `user_id`    INT UNSIGNED NOT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_nr_article_user` (`article_id`, `user_id`),
    CONSTRAINT `fk_nr_article` FOREIGN KEY (`article_id`) REFERENCES `news_articles` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_nr_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
echo "Ensured table: news_reactions\n";

// Seed starter news stories only if empty so the Newsroom looks rich on first visit
$cnt = (int) $pdo->query("SELECT COUNT(*) FROM news_articles")->fetchColumn();
$uid = (int) $pdo->query("SELECT id FROM users ORDER BY id ASC LIMIT 1")->fetchColumn();
if ($cnt === 0 && $uid > 0) {
    $ins = $pdo->prepare(
        "INSERT INTO news_articles (user_id, headline, summary, body, category, area, lga, is_breaking, helpful_count, views_count, created_at)
         VALUES (:uid, :h, :s, :b, :c, :a, :l, :br, :hc, :vc, :ts)"
    );
    $ins->execute([
        ':uid' => $uid,
        ':h'   => 'Weekend Community Cleanup Scheduled Across Bode Thomas & Agbebi',
        ':s'   => 'Residents and local businesses are teaming up this Saturday morning to clear drainage channels and refresh street corners.',
        ':b'   => "Neighborhood associations around Bode Thomas, Agbebi Street, and Adeniran Ogunsanya have confirmed a coordinated cleanup exercise beginning at 7:00 AM this Saturday.\n\nLocal shops are volunteering refreshments and trash bags, while waste collection trucks are scheduled to pick up bagged refuse by 11:00 AM. Residents are encouraged to bring gloves and invite neighbors on their street.\n\nContact your local community group on Vicinity to coordinate meeting points.",
        ':c'   => 'community',
        ':a'   => 'Bode Thomas / Agbebi',
        ':l'   => 'surulere',
        ':br'  => 1,
        ':hc'  => 6,
        ':vc'  => 42,
        ':ts'  => date('Y-m-d H:i:s', time() - 3600 * 3),
    ]);
    $ins->execute([
        ':uid' => $uid,
        ':h'   => 'Power Feeder Maintenance Update for Surulere Residents',
        ':s'   => 'Scheduled transformer switching is expected to wrap up by early evening with phased restoration across adjoining streets.',
        ':b'   => "Technical crews have been spotted working along the feeder line serving parts of Bode Thomas and Adeniran Ogunsanya.\n\nRestoration is expected in phases once line testing finishes. Residents using inverters or generators are advised to confirm voltage stability before switching heavy appliances back on.",
        ':c'   => 'utilities',
        ':a'   => 'Adeniran Ogunsanya',
        ':l'   => 'surulere',
        ':br'  => 0,
        ':hc'  => 4,
        ':vc'  => 29,
        ':ts'  => date('Y-m-d H:i:s', time() - 3600 * 9),
    ]);
    $ins->execute([
        ':uid' => $uid,
        ':h'   => 'New Artisans & Small Businesses Join the Vicinity Directory',
        ':s'   => 'Ten neighborhood businesses are now searchable with real customer reviews, operating hours, and direct follow updates.',
        ':b'   => "More local shops, tailors, repair specialists, and cafes are listing their services on Vicinity this month.\n\nNeighbors can now leave verified star ratings, read firsthand experiences, and follow favorite spots to receive real-time alerts whenever hours or menus change. Business owners can also apply for official verification badges in the Verification Center.",
        ':c'   => 'business',
        ':a'   => 'Surulere LGA',
        ':l'   => 'surulere',
        ':br'  => 0,
        ':hc'  => 5,
        ':vc'  => 31,
        ':ts'  => date('Y-m-d H:i:s', time() - 3600 * 24),
    ]);
    echo "Seeded initial news articles.\n";
}

echo "News migration complete!\n";
