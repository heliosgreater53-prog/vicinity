<?php

declare(strict_types=1);

namespace App\Services;

use Core\Database;

class PointsService
{
    public const EARNING_RULES = [
        ['key' => 'posts',        'label' => 'Publish a feed post',           'pts' => 3,  'cap' => 'Max 3/day',     'type' => 'contribution', 'icon' => 'fa-pen-to-square'],
        ['key' => 'news',         'label' => 'Publish a local news report',   'pts' => 4,  'cap' => 'Max 2/day',     'type' => 'contribution', 'icon' => 'fa-newspaper'],
        ['key' => 'reviews',      'label' => 'Write a business review',       'pts' => 4,  'cap' => 'Max 3/day',     'type' => 'contribution', 'icon' => 'fa-star'],
        ['key' => 'comments',     'label' => 'Comment on neighbor posts',     'pts' => 2,  'cap' => 'Max 5/day',     'type' => 'contribution', 'icon' => 'fa-comment-dots'],
        ['key' => 'store_free',   'label' => 'List a Free / Swap Store item', 'pts' => 6,  'cap' => 'Max 2/day',     'type' => 'contribution', 'icon' => 'fa-arrows-rotate'],
        ['key' => 'store_sell',   'label' => 'List a Store item for sale',    'pts' => 3,  'cap' => 'Max 2/day',     'type' => 'contribution', 'icon' => 'fa-bag-shopping'],
        ['key' => 'giveaways',    'label' => 'Host a neighborhood giveaway',  'pts' => 8,  'cap' => 'Max 2/day',     'type' => 'contribution', 'icon' => 'fa-gift'],
        ['key' => 'events',       'label' => 'Organize a community event',    'pts' => 6,  'cap' => 'Max 2/day',     'type' => 'contribution', 'icon' => 'fa-calendar-days'],
        ['key' => 'post_likes',   'label' => 'Neighbor likes your post',      'pts' => 1,  'cap' => 'Unlimited',     'type' => 'impact',       'icon' => 'fa-thumbs-up'],
        ['key' => 'comment_likes','label' => 'Neighbor likes your comment',   'pts' => 1,  'cap' => 'Unlimited',     'type' => 'impact',       'icon' => 'fa-heart'],
        ['key' => 'news_helpful', 'label' => 'News report marked Helpful',    'pts' => 2,  'cap' => 'Unlimited',     'type' => 'impact',       'icon' => 'fa-circle-check'],
        ['key' => 'event_rsvps',  'label' => 'Neighbor RSVPs to your event',  'pts' => 1,  'cap' => 'Unlimited',     'type' => 'impact',       'icon' => 'fa-user-check'],
        ['key' => 'ga_referrals', 'label' => 'Friend joins via your invite',  'pts' => 3,  'cap' => 'Unlimited',     'type' => 'impact',       'icon' => 'fa-user-plus'],
        ['key' => 'verified',     'label' => 'Verified Neighbor status',      'pts' => 15, 'cap' => 'One-time',      'type' => 'impact',       'icon' => 'fa-shield-halved'],
    ];

    public const PERKS = [
        'boost_store' => [
            'key'         => 'boost_store',
            'title'       => 'Boost Store Listing (48h)',
            'description' => 'Pin your active Store item with a Featured badge at the top of the Buy tab for 48 hours.',
            'cost'        => 50,
            'icon'        => 'fa-rocket',
            'category'    => 'Visibility',
            'needs_target'=> 'store_item',
        ],
        'boost_post' => [
            'key'         => 'boost_post',
            'title'       => 'Boost Feed Post (24h)',
            'description' => 'Highlight your post or Lost & Found alert near the top of the neighborhood feed for 24 hours.',
            'cost'        => 30,
            'icon'        => 'fa-bullhorn',
            'category'    => 'Visibility',
            'needs_target'=> 'post',
        ],
        'giveaway_multiplier' => [
            'key'         => 'giveaway_multiplier',
            'title'       => 'Giveaway 2× Lucky Entry',
            'description' => 'Double your random draw weight and display a 2× Lucky badge in an active giveaway.',
            'cost'        => 25,
            'icon'        => 'fa-ticket',
            'category'    => 'Giveaways',
            'needs_target'=> 'giveaway',
        ],
        'verify_fast_track' => [
            'key'         => 'verify_fast_track',
            'title'       => 'Verification Fast-Track',
            'description' => 'Flag your verification request as Priority Review in the Verification Center.',
            'cost'        => 60,
            'icon'        => 'fa-circle-check',
            'category'    => 'Trust',
            'needs_target'=> 'verification',
        ],
        'flair_emerald' => [
            'key'         => 'flair_emerald',
            'title'       => 'Emerald Glow Ring',
            'description' => 'Unlock a glowing emerald aura around your avatar on your profile, feed, and leaderboard.',
            'cost'        => 40,
            'icon'        => 'fa-sparkles',
            'category'    => 'Profile Flair',
            'needs_target'=> null,
            'flair_value' => 'emerald',
        ],
        'flair_gold' => [
            'key'         => 'flair_gold',
            'title'       => 'Golden Pillar Ring',
            'description' => 'Unlock a warm gold ring around your avatar across Vicinity.',
            'cost'        => 55,
            'icon'        => 'fa-crown',
            'category'    => 'Profile Flair',
            'needs_target'=> null,
            'flair_value' => 'gold',
        ],
        'flair_star' => [
            'key'         => 'flair_star',
            'title'       => 'Neighborhood Star Flair',
            'description' => 'Unlock a sky-blue star halo around your avatar to stand out in discussions.',
            'cost'        => 45,
            'icon'        => 'fa-star',
            'category'    => 'Profile Flair',
            'needs_target'=> null,
            'flair_value' => 'star',
        ],
    ];

    public static function tierForPoints(int $lifetimePoints): array
    {
        if ($lifetimePoints >= 500) {
            return [
                'key'          => 'pillar',
                'label'        => 'Neighborhood Pillar',
                'icon'         => 'fa-crown',
                'tone'         => 'amber',
                'min'          => 500,
                'next_label'   => null,
                'next_min'     => null,
                'progress_pct' => 100,
            ];
        }
        if ($lifetimePoints >= 200) {
            $pct = (int) min(100, round((($lifetimePoints - 200) / 300) * 100));
            return [
                'key'          => 'guide',
                'label'        => 'Local Guide',
                'icon'         => 'fa-compass',
                'tone'         => 'sky',
                'min'          => 200,
                'next_label'   => 'Neighborhood Pillar',
                'next_min'     => 500,
                'progress_pct' => $pct,
            ];
        }
        if ($lifetimePoints >= 50) {
            $pct = (int) min(100, round((($lifetimePoints - 50) / 150) * 100));
            return [
                'key'          => 'active',
                'label'        => 'Active Neighbor',
                'icon'         => 'fa-bolt',
                'tone'         => 'emerald',
                'min'          => 50,
                'next_label'   => 'Local Guide',
                'next_min'     => 200,
                'progress_pct' => $pct,
            ];
        }

        $pct = (int) min(100, round(($lifetimePoints / 50) * 100));
        return [
            'key'          => 'new',
            'label'        => 'New Neighbor',
            'icon'         => 'fa-seedling',
            'tone'         => 'slate',
            'min'          => 0,
            'next_label'   => 'Active Neighbor',
            'next_min'     => 50,
            'progress_pct' => $pct,
        ];
    }

    /**
     * Load Point Shop perks from DB (`shop_perks`), falling back to `self::PERKS`.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function getPerks(bool $includeInactive = false): array
    {
        try {
            $pdo = Database::getInstance()->getPdo();
            $where = $includeInactive ? '' : 'WHERE sp.is_active = 1';
            $rows = $pdo->query(
                "SELECT sp.*,
                        (SELECT COUNT(*) FROM point_redemptions pr WHERE pr.perk_key = sp.perk_key AND pr.status != 'cancelled') AS used_count
                   FROM shop_perks sp
                   {$where}
                  ORDER BY sp.sort_order ASC, sp.id ASC"
            )->fetchAll(\PDO::FETCH_ASSOC);

            if (!empty($rows) || $includeInactive) {
                $out = [];
                foreach ($rows as $r) {
                    $key = (string) $r['perk_key'];
                    $eff = (string) ($r['effect_type'] ?? 'custom_reward');
                    $needsTarget = match ($eff) {
                        'boost_store'         => 'store_item',
                        'boost_post'          => 'post',
                        'giveaway_multiplier' => 'giveaway',
                        'verify_fast_track'   => 'verification',
                        default               => null,
                    };
                    $stockLimit = $r['stock_limit'] !== null ? (int) $r['stock_limit'] : null;
                    $usedCount  = (int) ($r['used_count'] ?? 0);
                    $remaining  = $stockLimit !== null ? max(0, $stockLimit - $usedCount) : null;

                    $out[$key] = [
                        'id'              => (int) $r['id'],
                        'key'             => $key,
                        'title'           => (string) $r['title'],
                        'description'     => (string) $r['description'],
                        'cost'            => (int) $r['cost'],
                        'category'        => (string) $r['category'],
                        'icon'            => (string) $r['icon'],
                        'effect_type'     => $eff,
                        'duration_hours'  => $r['duration_hours'] !== null ? (int) $r['duration_hours'] : null,
                        'flair_value'     => !empty($r['flair_value']) ? (string) $r['flair_value'] : null,
                        'reward_code'     => !empty($r['reward_code']) ? (string) $r['reward_code'] : null,
                        'stock_limit'     => $stockLimit,
                        'used_count'      => $usedCount,
                        'remaining_stock' => $remaining,
                        'is_active'       => !empty($r['is_active']),
                        'sort_order'      => (int) ($r['sort_order'] ?? 0),
                        'needs_target'    => $needsTarget,
                    ];
                }
                return $out;
            }
        } catch (\Throwable) {}

        $fallback = [];
        foreach (self::PERKS as $k => $p) {
            $eff = !empty($p['flair_value']) ? 'avatar_flair' : $k;
            $fallback[$k] = array_merge($p, [
                'id'              => 0,
                'effect_type'     => $eff,
                'duration_hours'  => $k === 'boost_store' ? 48 : ($k === 'boost_post' ? 24 : null),
                'reward_code'     => null,
                'stock_limit'     => null,
                'used_count'      => 0,
                'remaining_stock' => null,
                'is_active'       => true,
                'sort_order'      => 0,
            ]);
        }
        return $fallback;
    }

    public static function perkCost(string $perkKey, int $default = 50): int
    {
        $perks = self::getPerks(true);
        return isset($perks[$perkKey]) ? (int) $perks[$perkKey]['cost'] : $default;
    }

    /**
     * Compute earned points across all users (lifetime or last N days) with daily caps.
     *
     * @return array<int, array{points: int, breakdown: array<string, int>}>
     */
    public static function scoresByUser(?int $days = null): array
    {
        $pdo = Database::getInstance()->getPdo();
        $scores = [];

        $add = static function (int $uid, string $key, int $pts) use (&$scores): void {
            if ($uid <= 0 || $pts <= 0) {
                return;
            }
            if (!isset($scores[$uid])) {
                $scores[$uid] = ['points' => 0, 'breakdown' => []];
            }
            $scores[$uid]['points'] += $pts;
            $scores[$uid]['breakdown'][$key] = ($scores[$uid]['breakdown'][$key] ?? 0) + 1;
        };

        $dateFilter = static function (string $col) use ($days): string {
            if ($days === null || $days <= 0) {
                return '1=1';
            }
            return "{$col} >= DATE_SUB(NOW(), INTERVAL {$days} DAY)";
        };

        // 1. Daily-capped contributions
        $cappedQueries = [
            ['key' => 'posts',      'pts' => 3, 'cap' => 3, 'sql' => "SELECT user_id, DATE(created_at) AS d, COUNT(*) AS c FROM posts WHERE deleted_at IS NULL AND is_anonymous = 0 AND " . $dateFilter('created_at') . " GROUP BY user_id, DATE(created_at)"],
            ['key' => 'news',       'pts' => 4, 'cap' => 2, 'sql' => "SELECT user_id, DATE(created_at) AS d, COUNT(*) AS c FROM news_articles WHERE " . $dateFilter('created_at') . " GROUP BY user_id, DATE(created_at)"],
            ['key' => 'reviews',    'pts' => 4, 'cap' => 3, 'sql' => "SELECT user_id, DATE(created_at) AS d, COUNT(*) AS c FROM business_reviews WHERE " . $dateFilter('created_at') . " GROUP BY user_id, DATE(created_at)"],
            ['key' => 'comments',   'pts' => 2, 'cap' => 5, 'sql' => "SELECT user_id, DATE(created_at) AS d, COUNT(*) AS c FROM post_comments WHERE CHAR_LENGTH(TRIM(content)) >= 2 AND " . $dateFilter('created_at') . " GROUP BY user_id, DATE(created_at)"],
            ['key' => 'store_free', 'pts' => 6, 'cap' => 2, 'sql' => "SELECT user_id, DATE(created_at) AS d, COUNT(*) AS c FROM store_items WHERE listing_type IN ('free','swap') AND " . $dateFilter('created_at') . " GROUP BY user_id, DATE(created_at)"],
            ['key' => 'store_sell', 'pts' => 3, 'cap' => 2, 'sql' => "SELECT user_id, DATE(created_at) AS d, COUNT(*) AS c FROM store_items WHERE listing_type = 'sell' AND " . $dateFilter('created_at') . " GROUP BY user_id, DATE(created_at)"],
            ['key' => 'giveaways',  'pts' => 8, 'cap' => 2, 'sql' => "SELECT user_id, DATE(created_at) AS d, COUNT(*) AS c FROM store_giveaways WHERE " . $dateFilter('created_at') . " GROUP BY user_id, DATE(created_at)"],
            ['key' => 'events',     'pts' => 6, 'cap' => 2, 'sql' => "SELECT user_id, DATE(created_at) AS d, COUNT(*) AS c FROM events WHERE " . $dateFilter('created_at') . " GROUP BY user_id, DATE(created_at)"],
        ];

        foreach ($cappedQueries as $q) {
            try {
                foreach ($pdo->query($q['sql'])->fetchAll(\PDO::FETCH_ASSOC) as $r) {
                    $uid = (int) $r['user_id'];
                    $cnt = min($q['cap'], (int) $r['c']);
                    if ($uid > 0 && $cnt > 0) {
                        if (!isset($scores[$uid])) {
                            $scores[$uid] = ['points' => 0, 'breakdown' => []];
                        }
                        $scores[$uid]['points'] += ($cnt * $q['pts']);
                        $scores[$uid]['breakdown'][$q['key']] = ($scores[$uid]['breakdown'][$q['key']] ?? 0) + $cnt;
                    }
                }
            } catch (\Throwable) {}
        }

        // 2. Quality & Community Impact (earned from other neighbors)
        $impactQueries = [
            ['key' => 'post_likes',    'pts' => 1, 'sql' => "SELECT p.user_id, COUNT(*) AS c FROM post_reactions pr JOIN posts p ON p.id = pr.post_id WHERE pr.reaction = 'like' AND pr.user_id != p.user_id AND p.deleted_at IS NULL AND " . $dateFilter('pr.created_at') . " GROUP BY p.user_id"],
            ['key' => 'comment_likes', 'pts' => 1, 'sql' => "SELECT pc.user_id, COUNT(*) AS c FROM post_comment_likes pcl JOIN post_comments pc ON pc.id = pcl.comment_id WHERE pcl.user_id != pc.user_id AND " . $dateFilter('pcl.created_at') . " GROUP BY pc.user_id"],
            ['key' => 'news_helpful',  'pts' => 2, 'sql' => "SELECT n.user_id, COUNT(*) AS c FROM news_reactions nr JOIN news_articles n ON n.id = nr.article_id WHERE nr.user_id != n.user_id AND " . $dateFilter('nr.created_at') . " GROUP BY n.user_id"],
            ['key' => 'event_rsvps',   'pts' => 1, 'sql' => "SELECT e.user_id, COUNT(*) AS c FROM event_rsvps er JOIN events e ON e.id = er.event_id WHERE er.user_id != e.user_id AND " . $dateFilter('er.created_at') . " GROUP BY e.user_id"],
            ['key' => 'ga_referrals',  'pts' => 3, 'sql' => "SELECT referred_by AS user_id, COUNT(*) AS c FROM store_giveaway_entries WHERE referred_by IS NOT NULL AND " . $dateFilter('created_at') . " GROUP BY referred_by"],
        ];

        foreach ($impactQueries as $iq) {
            try {
                foreach ($pdo->query($iq['sql'])->fetchAll(\PDO::FETCH_ASSOC) as $r) {
                    $uid = (int) $r['user_id'];
                    $cnt = (int) $r['c'];
                    if ($uid > 0 && $cnt > 0) {
                        if (!isset($scores[$uid])) {
                            $scores[$uid] = ['points' => 0, 'breakdown' => []];
                        }
                        $scores[$uid]['points'] += ($cnt * $iq['pts']);
                        $scores[$uid]['breakdown'][$iq['key']] = ($scores[$uid]['breakdown'][$iq['key']] ?? 0) + $cnt;
                    }
                }
            } catch (\Throwable) {}
        }

        // 3. Verified bonus (lifetime only)
        if ($days === null) {
            try {
                foreach ($pdo->query("SELECT id FROM users WHERE is_verified = 1")->fetchAll(\PDO::FETCH_COLUMN) as $vid) {
                    $add((int) $vid, 'verified', 15);
                }
            } catch (\Throwable) {}
        }

        // 4. Admin manual point adjustments
        try {
            $adjSql = "SELECT user_id, delta FROM point_adjustments WHERE " . $dateFilter('created_at');
            foreach ($pdo->query($adjSql)->fetchAll(\PDO::FETCH_ASSOC) as $ar) {
                $uid   = (int) $ar['user_id'];
                $delta = (int) $ar['delta'];
                if ($uid <= 0 || $delta === 0) {
                    continue;
                }
                if (!isset($scores[$uid])) {
                    $scores[$uid] = ['points' => 0, 'breakdown' => []];
                }
                $scores[$uid]['points'] = max(0, $scores[$uid]['points'] + $delta);
                $scores[$uid]['breakdown']['adjustments'] = ($scores[$uid]['breakdown']['adjustments'] ?? 0) + $delta;
            }
        } catch (\Throwable) {}

        return $scores;
    }

    /**
     * Full points profile, tier, unlocked flairs, and spendable balance for one user.
     *
     * @return array<string, mixed>
     */
    public static function summaryForUser(int $userId): array
    {
        if ($userId <= 0) {
            return [
                'lifetime'        => 0,
                'weekly'          => 0,
                'spent'           => 0,
                'balance'         => 0,
                'tier'            => self::tierForPoints(0),
                'breakdown'       => [],
                'unlocked_flairs' => [],
                'active_flair'    => null,
                'redemptions'     => [],
            ];
        }

        $allLifetime = self::scoresByUser(null);
        $allWeekly   = self::scoresByUser(7);
        $lifeEntry   = $allLifetime[$userId] ?? ['points' => 0, 'breakdown' => []];
        $weekEntry   = $allWeekly[$userId] ?? ['points' => 0, 'breakdown' => []];
        $lifetime    = (int) $lifeEntry['points'];
        $weekly      = (int) $weekEntry['points'];

        $spent          = 0;
        $redemptions    = [];
        $unlockedFlairs = [];
        $activeFlair    = null;

        try {
            $pdo      = Database::getInstance()->getPdo();
            $allPerks = self::getPerks(true);

            $sStmt = $pdo->prepare("SELECT COALESCE(SUM(cost), 0) FROM point_redemptions WHERE user_id = :uid AND status != 'cancelled'");
            $sStmt->execute([':uid' => $userId]);
            $spent = (int) $sStmt->fetchColumn();

            $rStmt = $pdo->prepare(
                "SELECT id, perk_key, target_type, target_id, cost, meta_json, status, expires_at, created_at
                   FROM point_redemptions
                  WHERE user_id = :uid
                  ORDER BY created_at DESC, id DESC
                  LIMIT 25"
            );
            $rStmt->execute([':uid' => $userId]);
            foreach ($rStmt->fetchAll(\PDO::FETCH_ASSOC) as $r) {
                $pKey   = (string) $r['perk_key'];
                $status = (string) ($r['status'] ?? 'fulfilled');
                $perk   = $allPerks[$pKey] ?? null;
                if ($status !== 'cancelled' && !empty($perk['flair_value'])) {
                    $unlockedFlairs[] = (string) $perk['flair_value'];
                }
                $redemptions[] = [
                    'id'          => (int) $r['id'],
                    'perk_key'    => $pKey,
                    'title'       => $perk['title'] ?? $pKey,
                    'effect_type' => $perk['effect_type'] ?? 'custom_reward',
                    'cost'        => (int) $r['cost'],
                    'status'      => $status,
                    'meta'        => !empty($r['meta_json']) ? (json_decode((string) $r['meta_json'], true) ?: []) : [],
                    'expires_at'  => $r['expires_at'],
                    'created_at'  => !empty($r['created_at']) ? date('M j, g:i A', strtotime((string) $r['created_at'])) : '',
                ];
            }

            $uStmt = $pdo->prepare("SELECT profile_flair FROM users WHERE id = :uid LIMIT 1");
            $uStmt->execute([':uid' => $userId]);
            $fl = $uStmt->fetchColumn();
            $activeFlair = is_string($fl) && $fl !== '' ? $fl : null;
        } catch (\Throwable) {}

        $balance = max(0, $lifetime - $spent);

        return [
            'lifetime'        => $lifetime,
            'weekly'          => $weekly,
            'spent'           => $spent,
            'balance'         => $balance,
            'tier'            => self::tierForPoints($lifetime),
            'breakdown'       => $lifeEntry['breakdown'],
            'unlocked_flairs' => array_values(array_unique($unlockedFlairs)),
            'active_flair'    => $activeFlair,
            'redemptions'     => $redemptions,
        ];
    }
}
