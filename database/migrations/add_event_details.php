<?php
/**
 * Migration: Add full event details & settings columns to `events`
 * - category
 * - end_date, end_time
 * - venue, is_online, online_link
 * - rsvp_required, max_attendees
 * - cost_type, cost_amount
 * - is_discoverable, is_recurring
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
$existing = $pdo->query("DESCRIBE events")->fetchAll(PDO::FETCH_COLUMN);

$columns = [
    'category'        => "VARCHAR(100) NULL AFTER `title`",
    'end_date'        => "DATE NULL AFTER `event_time`",
    'end_time'        => "VARCHAR(20) NULL AFTER `end_date`",
    'venue'           => "VARCHAR(150) NULL AFTER `end_time`",
    'is_online'       => "VARCHAR(20) NOT NULL DEFAULT 'no' AFTER `location`",
    'online_link'     => "VARCHAR(255) NULL AFTER `is_online`",
    'rsvp_required'   => "TINYINT(1) NOT NULL DEFAULT 1 AFTER `banner`",
    'max_attendees'   => "INT UNSIGNED NULL AFTER `rsvp_required`",
    'cost_type'       => "ENUM('free','paid','donation') NOT NULL DEFAULT 'free' AFTER `max_attendees`",
    'cost_amount'     => "DECIMAL(10,2) NULL AFTER `cost_type`",
    'is_discoverable' => "TINYINT(1) NOT NULL DEFAULT 1 AFTER `cost_amount`",
    'is_recurring'    => "TINYINT(1) NOT NULL DEFAULT 0 AFTER `is_discoverable`",
];

foreach ($columns as $col => $definition) {
    if (!in_array($col, $existing, true)) {
        $pdo->exec("ALTER TABLE `events` ADD COLUMN `{$col}` {$definition}");
        echo "Added column: events.{$col}\n";
    } else {
        echo "Column exists: events.{$col}\n";
    }
}

echo "Migration complete!\n";
