<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use Core\Database;

/**
 * Centralized Notification Service
 *
 * Handles creation, deduplication, automated scheduling (event reminders &
 * Vicinity platform pushes), audience resolution, and UI payload formatting.
 */
class NotificationService
{
    private const AVATAR_COLORS = [
        '#36a036',
        '#2b7a78',
        '#e07a5f',
        '#6d597a',
        '#0284c7',
        '#d97706',
    ];

    /**
     * Create a single notification for one user.
     */
    public static function notifyUser(int $userId, array $data): ?int
    {
        if ($userId <= 0) {
            return null;
        }

        try {
            $pdo = Database::getInstance()->getPdo();
            $dedupeKey = isset($data['dedupe_key']) && $data['dedupe_key'] !== ''
                ? mb_substr((string) $data['dedupe_key'], 0, 120)
                : null;

            if ($dedupeKey !== null) {
                $chkDisp = $pdo->prepare(
                    "SELECT 1 FROM notification_dispatches WHERE user_id = :uid AND dedupe_key = :dk LIMIT 1"
                );
                $chkDisp->execute([':uid' => $userId, ':dk' => $dedupeKey]);
                if ($chkDisp->fetchColumn()) {
                    return null;
                }

                $chkNotif = $pdo->prepare(
                    "SELECT 1 FROM notifications WHERE user_id = :uid AND dedupe_key = :dk LIMIT 1"
                );
                $chkNotif->execute([':uid' => $userId, ':dk' => $dedupeKey]);
                if ($chkNotif->fetchColumn()) {
                    return null;
                }
            }

            $title = mb_substr(trim((string) ($data['title'] ?? 'Vicinity Notification')), 0, 150);
            $message = trim((string) ($data['message'] ?? ''));
            $type = mb_substr((string) ($data['type'] ?? 'general'), 0, 50);

            // Respect the recipient's notification preference toggles
            if (!UserSettingsService::allowsNotificationType($userId, $type)) {
                return null;
            }
            $category = self::normalizeCategory((string) ($data['category'] ?? 'system'));
            $icon = isset($data['icon']) ? mb_substr((string) $data['icon'], 0, 60) : self::defaultIconForCategory($category);
            $iconColor = isset($data['icon_color']) ? mb_substr((string) $data['icon_color'], 0, 30) : self::defaultColorForCategory($category);
            $actorId = isset($data['actor_id']) && (int) $data['actor_id'] > 0 ? (int) $data['actor_id'] : null;
            $link = isset($data['link']) && $data['link'] !== '' ? mb_substr((string) $data['link'], 0, 255) : null;

            $stmt = $pdo->prepare(
                "INSERT INTO notifications
                    (user_id, title, message, type, category, icon, icon_color, actor_id, link, dedupe_key, is_read, created_at)
                 VALUES
                    (:uid, :title, :msg, :type, :cat, :icon, :color, :actor, :link, :dk, 0, NOW())"
            );
            $stmt->execute([
                ':uid'   => $userId,
                ':title' => $title,
                ':msg'   => $message,
                ':type'  => $type,
                ':cat'   => $category,
                ':icon'  => $icon,
                ':color' => $iconColor,
                ':actor' => $actorId,
                ':link'  => $link,
                ':dk'    => $dedupeKey,
            ]);
            $newId = (int) $pdo->lastInsertId();

            if ($dedupeKey !== null) {
                $pdo->prepare(
                    "INSERT IGNORE INTO notification_dispatches (user_id, dedupe_key, created_at)
                     VALUES (:uid, :dk, NOW())"
                )->execute([':uid' => $userId, ':dk' => $dedupeKey]);
            }

            return $newId;
        } catch (\Throwable $e) {
            error_log('NotificationService::notifyUser error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Send the same notification to a list of user IDs (unique, positive ints).
     */
    public static function notifyUsers(array $userIds, array $data, ?int $excludeUserId = null): int
    {
        $sent = 0;
        $seen = [];
        foreach ($userIds as $rawId) {
            $uid = (int) $rawId;
            if ($uid <= 0 || isset($seen[$uid]) || ($excludeUserId !== null && $uid === $excludeUserId)) {
                continue;
            }
            $seen[$uid] = true;

            $perUserData = $data;
            if (!empty($data['dedupe_prefix'])) {
                $perUserData['dedupe_key'] = $data['dedupe_prefix'] . ':' . $uid;
                unset($perUserData['dedupe_prefix']);
            }
            if (self::notifyUser($uid, $perUserData) !== null) {
                $sent++;
            }
        }
        return $sent;
    }

    /**
     * Resolve user IDs in the same main-feed community as the actor (matching HomeController scoping).
     *
     * @return int[]
     */
    public static function communityNeighborIds(int $actorId): array
    {
        try {
            $pdo = Database::getInstance()->getPdo();
            $uStmt = $pdo->prepare("SELECT id, lga, location FROM users WHERE id = :uid LIMIT 1");
            $uStmt->execute([':uid' => $actorId]);
            $actor = $uStmt->fetch(\PDO::FETCH_ASSOC);
            if (!$actor) {
                return [];
            }

            $lga = strtolower(trim((string) ($actor['lga'] ?? '')));
            $loc = strtolower(trim((string) ($actor['location'] ?? '')));

            if ($lga !== '' && $lga !== 'other') {
                $stmt = $pdo->prepare(
                    "SELECT id FROM users
                      WHERE id != :uid
                        AND LOWER(TRIM(COALESCE(lga, ''))) = :lga"
                );
                $stmt->execute([':uid' => $actorId, ':lga' => $lga]);
                return array_map('intval', $stmt->fetchAll(\PDO::FETCH_COLUMN));
            }

            if ($loc !== '') {
                $stmt = $pdo->prepare(
                    "SELECT id FROM users
                      WHERE id != :uid
                        AND (lga IS NULL OR TRIM(lga) = '' OR LOWER(TRIM(lga)) = 'other')
                        AND LOWER(TRIM(COALESCE(location, ''))) = :loc"
                );
                $stmt->execute([':uid' => $actorId, ':loc' => $loc]);
                return array_map('intval', $stmt->fetchAll(\PDO::FETCH_COLUMN));
            }

            return [];
        } catch (\Throwable) {
            return [];
        }
    }

    /**
     * Resolve all other platform user IDs (excluding optional actor).
     *
     * @return int[]
     */
    public static function allUserIds(?int $excludeUserId = null): array
    {
        try {
            $pdo = Database::getInstance()->getPdo();
            if ($excludeUserId !== null && $excludeUserId > 0) {
                $stmt = $pdo->prepare("SELECT id FROM users WHERE id != :uid");
                $stmt->execute([':uid' => $excludeUserId]);
                return array_map('intval', $stmt->fetchAll(\PDO::FETCH_COLUMN));
            }
            return array_map('intval', $pdo->query("SELECT id FROM users")->fetchAll(\PDO::FETCH_COLUMN));
        } catch (\Throwable) {
            return [];
        }
    }

    /**
     * Resolve member IDs of a group/community.
     *
     * @return int[]
     */
    public static function groupMemberIds(int $communityId, ?int $excludeUserId = null): array
    {
        try {
            $pdo = Database::getInstance()->getPdo();
            $stmt = $pdo->prepare(
                "SELECT user_id FROM community_members WHERE community_id = :cid"
            );
            $stmt->execute([':cid' => $communityId]);
            $ids = array_map('intval', $stmt->fetchAll(\PDO::FETCH_COLUMN));
            if ($excludeUserId !== null) {
                $ids = array_values(array_filter($ids, fn (int $id) => $id !== $excludeUserId));
            }
            return $ids;
        } catch (\Throwable) {
            return [];
        }
    }

    /**
     * Resolve admin user IDs of a group/community (plus community owner).
     *
     * @return int[]
     */
    public static function groupAdminIds(int $communityId, ?int $excludeUserId = null): array
    {
        try {
            $pdo = Database::getInstance()->getPdo();
            $stmt = $pdo->prepare(
                "SELECT user_id FROM community_members WHERE community_id = :cid AND role = 'admin'"
            );
            $stmt->execute([':cid' => $communityId]);
            $ids = array_map('intval', $stmt->fetchAll(\PDO::FETCH_COLUMN));

            $ownerStmt = $pdo->prepare("SELECT user_id FROM communities WHERE id = :cid LIMIT 1");
            $ownerStmt->execute([':cid' => $communityId]);
            $ownerId = (int) ($ownerStmt->fetchColumn() ?: 0);
            if ($ownerId > 0 && !in_array($ownerId, $ids, true)) {
                $ids[] = $ownerId;
            }

            if ($excludeUserId !== null) {
                $ids = array_values(array_filter($ids, fn (int $id) => $id !== $excludeUserId));
            }
            return array_values(array_unique($ids));
        } catch (\Throwable) {
            return [];
        }
    }

    /**
     * Resolve follower IDs of a business.
     *
     * @return int[]
     */
    public static function businessFollowerIds(int $businessId, ?int $excludeUserId = null): array
    {
        try {
            $pdo = Database::getInstance()->getPdo();
            $stmt = $pdo->prepare("SELECT user_id FROM business_followers WHERE business_id = :bid");
            $stmt->execute([':bid' => $businessId]);
            $ids = array_map('intval', $stmt->fetchAll(\PDO::FETCH_COLUMN));
            if ($excludeUserId !== null) {
                $ids = array_values(array_filter($ids, fn (int $id) => $id !== $excludeUserId));
            }
            return $ids;
        } catch (\Throwable) {
            return [];
        }
    }

    /**
     * Trigger scheduled notifications for a user (safe and deduplicated):
     * - Trigger #3: Event reminders when an event is 1-3 days away
     * - Trigger #7: Vicinity platform broadcasts / welcome notice
     */
    public static function syncScheduledNotificationsForUser(int $userId): void
    {
        if ($userId <= 0) {
            return;
        }

        try {
            $pdo = Database::getInstance()->getPdo();
            $todayTs = strtotime(date('Y-m-d'));
            $startDate = date('Y-m-d', strtotime('+1 day', $todayTs));
            $endDate   = date('Y-m-d', strtotime('+3 days', $todayTs));

            // 1. Event reminders (1 to 3 days before the event)
            $evStmt = $pdo->prepare(
                "SELECT DISTINCT e.id, e.title, e.event_date, e.event_time, e.venue, e.location, e.is_online
                   FROM events e
                   LEFT JOIN event_rsvps er ON er.event_id = e.id AND er.user_id = :uid1
                  WHERE e.event_date BETWEEN :start AND :end
                    AND (e.is_discoverable = 1 OR e.user_id = :uid2 OR er.id IS NOT NULL)"
            );
            $evStmt->execute([
                ':uid1'  => $userId,
                ':uid2'  => $userId,
                ':start' => $startDate,
                ':end'   => $endDate,
            ]);

            foreach ($evStmt->fetchAll(\PDO::FETCH_ASSOC) as $ev) {
                $evDate = (string) $ev['event_date'];
                $daysAway = (int) round((strtotime($evDate) - $todayTs) / 86400);
                if ($daysAway < 1 || $daysAway > 3) {
                    continue;
                }

                $whenLabel = match ($daysAway) {
                    1 => 'tomorrow',
                    2 => 'in 2 days',
                    default => 'in 3 days',
                };

                $timeRaw = trim((string) ($ev['event_time'] ?? ''));
                $ts = $timeRaw !== '' ? strtotime($timeRaw) : false;
                $timeFmt = $ts !== false ? date('g:i A', $ts) : $timeRaw;
                $place = trim((string) ($ev['venue'] ?: $ev['location'] ?: 'Your neighborhood'));
                if (($ev['is_online'] ?? 'no') === 'yes') {
                    $place = 'Online event';
                }

                $dateFmt = date('D, M j', strtotime($evDate));
                self::notifyUser($userId, [
                    'title'      => 'Event reminder: ' . (string) $ev['title'],
                    'message'    => "Happening {$whenLabel} ({$dateFmt}" . ($timeFmt !== '' ? " at {$timeFmt}" : '') . ") — {$place}",
                    'type'       => 'event_reminder',
                    'category'   => 'events',
                    'icon'       => 'fa-solid fa-calendar-days',
                    'icon_color' => '#e07a5f',
                    'link'       => '/events?event=' . (int) $ev['id'],
                    'dedupe_key' => 'event_reminder:' . (int) $ev['id'] . ':' . $userId . ':' . $evDate,
                ]);
            }

            // 1b. RSVP-specific 24h & 1h countdown reminders tracked in event_reminders_sent
            try {
                $rsvpStmt = $pdo->prepare(
                    "SELECT e.id, e.title, e.event_date, e.event_time, e.venue, e.location, e.is_online
                       FROM event_rsvps er
                       JOIN events e ON e.id = er.event_id
                      WHERE er.user_id = :uid
                        AND e.event_date >= CURDATE()
                        AND e.event_date <= DATE_ADD(CURDATE(), INTERVAL 2 DAY)"
                );
                $rsvpStmt->execute([':uid' => $userId]);
                $nowTs = time();
                $insRem = $pdo->prepare(
                    "INSERT IGNORE INTO event_reminders_sent (event_id, user_id, window_key, sent_at)
                     VALUES (:eid, :uid, :wk, NOW())"
                );
                foreach ($rsvpStmt->fetchAll(\PDO::FETCH_ASSOC) as $rev) {
                    $evTime  = trim((string) ($rev['event_time'] ?? ''));
                    $startTs = strtotime((string) $rev['event_date'] . ' ' . ($evTime !== '' ? $evTime : '09:00:00'));
                    if ($startTs === false) {
                        continue;
                    }
                    $diff = $startTs - $nowTs;
                    if ($diff <= 0 || $diff > 86400) {
                        continue;
                    }
                    $windowKey = $diff <= 3600 ? '1h' : '24h';
                    $insRem->execute([
                        ':eid' => (int) $rev['id'],
                        ':uid' => $userId,
                        ':wk'  => $windowKey,
                    ]);
                    if ($insRem->rowCount() > 0) {
                        $place = ($rev['is_online'] ?? 'no') === 'yes'
                            ? 'Online event'
                            : trim((string) ($rev['venue'] ?: $rev['location'] ?: 'Your neighborhood'));
                        $timeLabel = $evTime !== '' ? date('g:i A', $startTs) : 'Today';
                        self::notifyUser($userId, [
                            'title'      => ($windowKey === '1h' ? 'Starting soon: ' : 'Tomorrow/Today: ') . (string) $rev['title'],
                            'message'    => ($windowKey === '1h'
                                ? "Starts in under an hour ({$timeLabel}) at {$place}."
                                : "Reminder: You're RSVP'd for {$timeLabel} at {$place}."),
                            'type'       => 'event_rsvp_reminder_' . $windowKey,
                            'category'   => 'events',
                            'icon'       => 'fa-solid fa-bell',
                            'icon_color' => '#36a036',
                            'link'       => '/events?event=' . (int) $rev['id'],
                            'dedupe_key' => 'rsvp_rem:' . (int) $rev['id'] . ':' . $userId . ':' . $windowKey,
                        ]);
                    }
                }
            } catch (\Throwable) {}

            // 2. Vicinity platform broadcasts (active rows in vicinity_broadcasts)
            $bStmt = $pdo->query(
                "SELECT id, title, message, category, link
                   FROM vicinity_broadcasts
                  WHERE is_active = 1
                  ORDER BY id ASC"
            );
            foreach ($bStmt->fetchAll(\PDO::FETCH_ASSOC) as $b) {
                self::notifyUser($userId, [
                    'title'      => (string) $b['title'],
                    'message'    => (string) $b['message'],
                    'type'       => 'vicinity_push',
                    'category'   => (string) ($b['category'] ?: 'system'),
                    'icon'       => 'fa-solid fa-bullhorn',
                    'icon_color' => '#16a34a',
                    'link'       => $b['link'] ?: '/home',
                    'dedupe_key' => 'vicinity_broadcast:' . (int) $b['id'] . ':' . $userId,
                ]);
            }
        } catch (\Throwable $e) {
            error_log('NotificationService::syncScheduledNotificationsForUser error: ' . $e->getMessage());
        }
    }

    /**
     * Push an announcement from Vicinity to all users (or one user) right now.
     */
    public static function pushVicinityNotification(string $title, string $message, string $link = '/home', ?int $targetUserId = null): int
    {
        try {
            $pdo = Database::getInstance()->getPdo();
            if ($targetUserId !== null && $targetUserId > 0) {
                $id = self::notifyUser($targetUserId, [
                    'title'      => $title,
                    'message'    => $message,
                    'type'       => 'vicinity_push',
                    'category'   => 'system',
                    'icon'       => 'fa-solid fa-bullhorn',
                    'icon_color' => '#16a34a',
                    'link'       => $link,
                ]);
                return $id !== null ? 1 : 0;
            }

            $stmt = $pdo->prepare(
                "INSERT INTO vicinity_broadcasts (title, message, category, link, is_active, created_at)
                 VALUES (:title, :msg, 'system', :link, 1, NOW())"
            );
            $stmt->execute([
                ':title' => mb_substr($title, 0, 150),
                ':msg'   => $message,
                ':link'  => $link,
            ]);
            $broadcastId = (int) $pdo->lastInsertId();

            $userIds = self::allUserIds();
            return self::notifyUsers($userIds, [
                'title'         => $title,
                'message'       => $message,
                'type'          => 'vicinity_push',
                'category'      => 'system',
                'icon'          => 'fa-solid fa-bullhorn',
                'icon_color'    => '#16a34a',
                'link'          => $link,
                'dedupe_prefix' => 'vicinity_broadcast:' . $broadcastId,
            ]);
        } catch (\Throwable) {
            return 0;
        }
    }

    /**
     * Return unread count for a user cleanly (for layouts & APIs).
     */
    public static function unreadCountForUser(int $userId): int
    {
        if ($userId <= 0) {
            return 0;
        }

        try {
            $pdo = Database::getInstance()->getPdo();
            $stmt = $pdo->prepare(
                "SELECT COUNT(*) FROM notifications WHERE user_id = :uid AND is_read = 0"
            );
            $stmt->execute([':uid' => $userId]);
            return (int) $stmt->fetchColumn();
        } catch (\Throwable) {
            return 0;
        }
    }

    /**
     * Fetch formatted notifications for a user (ordered newest first).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function listForUser(int $userId, int $limit = 80, int $sinceId = 0): array
    {
        if ($userId <= 0) {
            return [];
        }

        try {
            $pdo = Database::getInstance()->getPdo();
            $limit = max(1, min(200, $limit));

            $sql = "SELECT n.*, u.name AS actor_name
                      FROM notifications n
                      LEFT JOIN users u ON u.id = n.actor_id
                     WHERE n.user_id = :uid";
            if ($sinceId > 0) {
                $sql .= " AND n.id > :since";
            }
            $sql .= " ORDER BY n.id DESC LIMIT {$limit}";

            $stmt = $pdo->prepare($sql);
            $params = [':uid' => $userId];
            if ($sinceId > 0) {
                $params[':since'] = $sinceId;
            }
            $stmt->execute($params);
            $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            return array_map([self::class, 'formatRow'], $rows);
        } catch (\Throwable) {
            return [];
        }
    }

    /**
     * Convert a DB row into the standardized frontend notification payload.
     */
    public static function formatRow(array $row): array
    {
        $category = self::normalizeCategory((string) ($row['category'] ?? self::inferCategoryFromType((string) ($row['type'] ?? 'system'))));
        $actorName = trim((string) ($row['actor_name'] ?? ''));
        $avatar = null;
        $avatarColor = null;
        if ($actorName !== '') {
            $avatar = strtoupper(mb_substr($actorName, 0, 2));
            $avatarColor = self::AVATAR_COLORS[((int) ($row['actor_id'] ?? 0)) % count(self::AVATAR_COLORS)];
        }

        $createdAt = (string) ($row['created_at'] ?? date('Y-m-d H:i:s'));
        $ts = strtotime($createdAt) ?: time();

        return [
            'id'          => (int) $row['id'],
            'type'        => (string) ($row['type'] ?? 'general'),
            'category'    => $category,
            'title'       => (string) $row['title'],
            'message'     => (string) $row['message'],
            'time'        => self::timeAgo($createdAt),
            'created_at'  => $createdAt,
            'timestamp'   => $ts * 1000,
            'read'        => ((int) ($row['is_read'] ?? 0)) === 1,
            'avatar'      => $avatar,
            'avatarColor' => $avatarColor,
            'icon'        => $row['icon'] ?: self::defaultIconForCategory($category),
            'iconColor'   => $row['icon_color'] ?: self::defaultColorForCategory($category),
            'link'        => $row['link'] ?: self::defaultLinkForCategory($category),
        ];
    }

    public static function normalizeCategory(string $category): string
    {
        $cat = strtolower(trim($category));
        $aliases = [
            'post'       => 'posts',
            'posts'      => 'posts',
            'event'      => 'events',
            'events'     => 'events',
            'group'      => 'groups',
            'groups'     => 'groups',
            'business'   => 'businesses',
            'businesses' => 'businesses',
            'giveaway'   => 'giveaways',
            'giveaways'  => 'giveaways',
            'security'   => 'security',
            'system'     => 'system',
            'general'    => 'system',
        ];
        return $aliases[$cat] ?? 'system';
    }

    private static function inferCategoryFromType(string $type): string
    {
        $t = strtolower($type);
        if (str_contains($t, 'giveaway')) {
            return 'giveaways';
        }
        if (str_contains($t, 'post') || str_contains($t, 'comment') || str_contains($t, 'like')) {
            return 'posts';
        }
        if (str_contains($t, 'event')) {
            return 'events';
        }
        if (str_contains($t, 'group')) {
            return 'groups';
        }
        if (str_contains($t, 'business')) {
            return 'businesses';
        }
        if (str_contains($t, 'security')) {
            return 'security';
        }
        return 'system';
    }

    private static function defaultIconForCategory(string $category): string
    {
        return match ($category) {
            'posts'      => 'fa-solid fa-newspaper',
            'events'     => 'fa-solid fa-calendar-days',
            'groups'     => 'fa-solid fa-users',
            'businesses' => 'fa-solid fa-store',
            'giveaways'  => 'fa-solid fa-trophy',
            'security'   => 'fa-solid fa-shield-halved',
            default      => 'fa-solid fa-bullhorn',
        };
    }

    private static function defaultColorForCategory(string $category): string
    {
        return match ($category) {
            'posts'      => '#36a036',
            'events'     => '#e07a5f',
            'groups'     => '#2b7a78',
            'businesses' => '#6d597a',
            'giveaways'  => '#f59e0b',
            'security'   => '#c0392b',
            default      => '#16a34a',
        };
    }

    private static function defaultLinkForCategory(string $category): string
    {
        return match ($category) {
            'posts'      => '/home',
            'events'     => '/events',
            'groups'     => '/community',
            'businesses' => '/businesses',
            'giveaways'  => '/store?tab=giveaways&past=1',
            'security'   => '/settings#account',
            default      => '/notifications',
        };
    }

    private static function timeAgo(string $datetime): string
    {
        $ts = strtotime($datetime);
        if ($ts === false) {
            return 'Just now';
        }
        $diff = max(0, time() - $ts);
        if ($diff < 60) {
            return 'Just now';
        }
        if ($diff < 3600) {
            return floor($diff / 60) . ' min ago';
        }
        if ($diff < 86400) {
            $h = (int) floor($diff / 3600);
            return $h === 1 ? '1 hour ago' : "{$h} hours ago";
        }
        if ($diff < 604800) {
            $d = (int) floor($diff / 86400);
            return $d === 1 ? '1 day ago' : "{$d} days ago";
        }
        return date('M j, g:i a', $ts);
    }
}
