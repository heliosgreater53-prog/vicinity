<?php

declare(strict_types=1);

namespace App\Services;

use Core\Database;

/**
 * UserSettingsService
 *
 * Manages persisted user settings (notifications, privacy, appearance,
 * community areas, blocked users, muted keywords, connected apps, and
 * the 3-month community change cooldown).
 */
class UserSettingsService
{
    public const COMMUNITY_COOLDOWN_MODIFY = '+3 months';

    /**
     * Default preference values (used whenever a key is unset).
     */
    public static function defaults(): array
    {
        return [
            // Push notifications
            'push_group_posts'      => true,
            'push_events'           => true,
            'push_comments'         => true,
            'push_likes'            => true,
            'push_group_invites'    => true,
            'push_businesses'       => true,
            'push_security'         => true,
            'push_vicinity'         => true,

            // Email notifications
            'email_weekly_digest'   => true,
            'email_security_alerts' => true,
            'email_featured_content'=> false,

            // Privacy visibility
            'vis_profile'           => 'everyone',
            'vis_email'             => 'private',
            'vis_phone'             => 'private',
            'vis_groups'            => 'neighbors',
            'vis_events'            => 'everyone',
            'vis_saved'             => 'private',

            // Appearance & region
            'theme'                 => 'light',
            'density'               => 'comfortable',
            'language'              => 'en',
            'region'                => 'ng',

            // Community preferences
            'pref_show_distance'    => true,
            'pref_auto_translate'   => false,
            'pref_suggest_groups'   => true,
        ];
    }

    /**
     * Default connected apps list if none customized yet.
     *
     * @return array<int, array<string, string>>
     */
    public static function defaultConnectedApps(): array
    {
        return [
            [
                'id'        => 'vicinity-web',
                'name'      => 'Vicinity Web Browser',
                'scope'     => 'Full community access & live notifications',
                'connected' => date('M Y'),
            ],
            [
                'id'        => 'vicinity-calendar',
                'name'      => 'Neighborhood Events Sync',
                'scope'     => 'Read RSVP events & reminders',
                'connected' => date('M Y'),
            ],
        ];
    }

    /**
     * Return full normalized settings payload for a user.
     */
    public static function getForUser(int $userId): array
    {
        $defaults = self::defaults();
        $result = [
            'preferences'          => $defaults,
            'additional_areas'     => [],
            'blocked_user_ids'     => [],
            'muted_keywords'       => [],
            'connected_apps'       => self::defaultConnectedApps(),
            'community_changed_at' => null,
            'can_change_community' => true,
            'next_change_at'       => null,
            'next_change_label'    => null,
            'days_remaining'       => 0,
        ];

        if ($userId <= 0) {
            return $result;
        }

        try {
            $pdo  = Database::getInstance()->getPdo();
            $stmt = $pdo->prepare("SELECT * FROM user_settings WHERE user_id = :uid LIMIT 1");
            $stmt->execute([':uid' => $userId]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$row) {
                return $result;
            }

            if (!empty($row['preferences'])) {
                $decoded = json_decode((string) $row['preferences'], true);
                if (is_array($decoded)) {
                    $result['preferences'] = array_merge($defaults, $decoded);
                }
            }

            if (!empty($row['additional_areas'])) {
                $areas = json_decode((string) $row['additional_areas'], true);
                if (is_array($areas)) {
                    $result['additional_areas'] = array_values(array_unique(array_filter(
                        array_map(fn ($v) => strtolower(trim((string) $v)), $areas)
                    )));
                }
            }

            if (!empty($row['blocked_user_ids'])) {
                $blocked = json_decode((string) $row['blocked_user_ids'], true);
                if (is_array($blocked)) {
                    $result['blocked_user_ids'] = array_values(array_unique(array_filter(
                        array_map('intval', $blocked),
                        fn (int $id) => $id > 0 && $id !== $userId
                    )));
                }
            }

            if (!empty($row['muted_keywords'])) {
                $kw = json_decode((string) $row['muted_keywords'], true);
                if (is_array($kw)) {
                    $result['muted_keywords'] = array_values(array_unique(array_filter(
                        array_map(fn ($v) => trim((string) $v), $kw)
                    )));
                }
            }

            if ($row['connected_apps'] !== null) {
                $apps = json_decode((string) $row['connected_apps'], true);
                if (is_array($apps)) {
                    $result['connected_apps'] = $apps;
                }
            }

            if (!empty($row['community_changed_at'])) {
                $changedAt = (string) $row['community_changed_at'];
                $result['community_changed_at'] = $changedAt;
                $nextTs = strtotime(self::COMMUNITY_COOLDOWN_MODIFY, strtotime($changedAt));
                if ($nextTs !== false && time() < $nextTs) {
                    $result['can_change_community'] = false;
                    $result['next_change_at']       = date('Y-m-d H:i:s', $nextTs);
                    $result['next_change_label']    = date('M j, Y', $nextTs);
                    $result['days_remaining']       = max(1, (int) ceil(($nextTs - time()) / 86400));
                }
            }
        } catch (\Throwable $e) {
            error_log('UserSettingsService::getForUser error: ' . $e->getMessage());
        }

        return $result;
    }

    /**
     * Save updated preferences, additional areas, blocked users, muted keywords, or connected apps.
     */
    public static function savePartial(int $userId, array $updates): array
    {
        if ($userId <= 0) {
            return self::getForUser(0);
        }

        $current = self::getForUser($userId);
        $pdo = Database::getInstance()->getPdo();

        $prefs = $current['preferences'];
        if (isset($updates['preferences']) && is_array($updates['preferences'])) {
            $allowedKeys = array_keys(self::defaults());
            foreach ($updates['preferences'] as $k => $v) {
                if (!in_array($k, $allowedKeys, true)) {
                    continue;
                }
                $prefs[$k] = self::sanitizePreferenceValue((string) $k, $v);
            }
        }

        $areas = $current['additional_areas'];
        if (array_key_exists('additional_areas', $updates) && is_array($updates['additional_areas'])) {
            $validLgas = ['surulere', 'lagos-island', 'ikeja', 'yaba', 'lekki', 'victoria-island', 'mushin', 'mainland', 'apapa'];
            $areas = [];
            foreach ($updates['additional_areas'] as $a) {
                $slug = strtolower(trim((string) $a));
                if (in_array($slug, $validLgas, true) && !in_array($slug, $areas, true)) {
                    $areas[] = $slug;
                }
            }
        }

        $blocked = $current['blocked_user_ids'];
        if (array_key_exists('blocked_user_ids', $updates) && is_array($updates['blocked_user_ids'])) {
            $blocked = array_values(array_unique(array_filter(
                array_map('intval', $updates['blocked_user_ids']),
                fn (int $id) => $id > 0 && $id !== $userId
            )));
        }

        $keywords = $current['muted_keywords'];
        if (array_key_exists('muted_keywords', $updates) && is_array($updates['muted_keywords'])) {
            $keywords = array_values(array_unique(array_filter(
                array_map(fn ($w) => mb_substr(trim((string) $w), 0, 50), $updates['muted_keywords'])
            )));
        }

        $apps = $current['connected_apps'];
        if (array_key_exists('connected_apps', $updates) && is_array($updates['connected_apps'])) {
            $apps = array_values($updates['connected_apps']);
        }

        $communityChangedAt = array_key_exists('community_changed_at', $updates)
            ? $updates['community_changed_at']
            : $current['community_changed_at'];

        $stmt = $pdo->prepare(
            "INSERT INTO user_settings
                (user_id, preferences, additional_areas, blocked_user_ids, muted_keywords, connected_apps, community_changed_at, updated_at)
             VALUES
                (:uid, :prefs, :areas, :blocked, :kw, :apps, :cca, NOW())
             ON DUPLICATE KEY UPDATE
                preferences          = VALUES(preferences),
                additional_areas     = VALUES(additional_areas),
                blocked_user_ids     = VALUES(blocked_user_ids),
                muted_keywords       = VALUES(muted_keywords),
                connected_apps       = VALUES(connected_apps),
                community_changed_at = VALUES(community_changed_at),
                updated_at           = NOW()"
        );
        $stmt->execute([
            ':uid'     => $userId,
            ':prefs'   => json_encode($prefs, JSON_UNESCAPED_UNICODE),
            ':areas'   => json_encode($areas, JSON_UNESCAPED_UNICODE),
            ':blocked' => json_encode($blocked, JSON_UNESCAPED_UNICODE),
            ':kw'      => json_encode($keywords, JSON_UNESCAPED_UNICODE),
            ':apps'    => json_encode($apps, JSON_UNESCAPED_UNICODE),
            ':cca'     => $communityChangedAt,
        ]);

        return self::getForUser($userId);
    }

    /**
     * Determine whether a notification type should be delivered given user's notification preferences.
     */
    public static function allowsNotificationType(int $userId, string $type): bool
    {
        if ($userId <= 0) {
            return true;
        }

        $settings = self::getForUser($userId);
        $prefs = $settings['preferences'];

        return match ($type) {
            'group_post'                             => !empty($prefs['push_group_posts']),
            'event_reminder', 'new_event'            => !empty($prefs['push_events']),
            'post_comment'                           => !empty($prefs['push_comments']),
            'post_like'                              => !empty($prefs['push_likes']),
            'group_invite', 'group_join'             => !empty($prefs['push_group_invites']),
            'new_business', 'business_update'        => !empty($prefs['push_businesses']),
            'vicinity_push'                          => !empty($prefs['push_vicinity']),
            'security_login', 'security_update',
            'security_email_changed',
            'security_password_changed'              => !empty($prefs['push_security']) || !empty($prefs['email_security_alerts']),
            default                                  => true,
        };
    }

    private static function sanitizePreferenceValue(string $key, mixed $value): mixed
    {
        if (str_starts_with($key, 'push_') || str_starts_with($key, 'email_') || str_starts_with($key, 'pref_')) {
            return filter_var($value, FILTER_VALIDATE_BOOLEAN);
        }

        if (str_starts_with($key, 'vis_')) {
            $val = strtolower(trim((string) $value));
            return in_array($val, ['everyone', 'neighbors', 'groups', 'private'], true) ? $val : 'everyone';
        }

        return match ($key) {
            'theme'    => in_array($value, ['light', 'dark', 'system'], true) ? $value : 'light',
            'density'  => in_array($value, ['comfortable', 'compact'], true) ? $value : 'comfortable',
            'language' => in_array($value, ['en', 'yo', 'ig', 'ha', 'pidgin'], true) ? $value : 'en',
            'region'   => in_array($value, ['ng', 'gh', 'ke', 'za'], true) ? $value : 'ng',
            default    => $value,
        };
    }
}
