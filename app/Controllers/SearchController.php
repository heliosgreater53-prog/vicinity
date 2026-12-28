<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;
use App\Services\UserSettingsService;
use Core\Controller;
use Core\Database;
use Core\Request;
use Core\Response;

/**
 * SearchController – unified global search page & live header autocomplete
 * across posts, people, store, businesses, events, news, and communities.
 */
class SearchController extends Controller
{
    public function index(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->redirect('/login');
        }

        $q         = trim((string) $request->get('q', ''));
        $tabRaw    = strtolower(trim((string) $request->get('tab', 'all')));
        $validTabs = ['all', 'posts', 'people', 'store', 'businesses', 'events', 'news', 'communities'];
        $activeTab = in_array($tabRaw, $validTabs, true) ? $tabRaw : 'all';

        $results = [
            'posts'       => [],
            'people'      => [],
            'store'       => [],
            'businesses'  => [],
            'events'      => [],
            'news'        => [],
            'communities' => [],
        ];

        if (mb_strlen($q) >= 1) {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q);
            $like    = '%' . $escaped . '%';
            $userId  = (int) auth()->id();
            $user    = auth()->user();

            try {
                $pdo        = Database::getInstance()->getPdo();
                $settings   = UserSettingsService::getForUser($userId);
                $blockedIds = $settings['blocked_user_ids'] ?? [];

                $results['posts']       = $this->searchPosts($pdo, $like, $userId, $user, 24);
                $results['people']      = $this->searchPeople($pdo, $like, $userId, $blockedIds, 24);
                $results['store']       = $this->searchStore($pdo, $like, 24);
                $results['businesses']  = $this->searchBusinesses($pdo, $like, 24);
                $results['events']      = $this->searchEvents($pdo, $like, 24);
                $results['news']        = $this->searchNews($pdo, $like, 24);
                $results['communities'] = $this->searchCommunities($pdo, $like, 24);
            } catch (\Throwable) {
                // View handles empty state gracefully
            }
        }

        $totalCount = 0;
        foreach ($results as $list) {
            $totalCount += count($list);
        }

        return $this->view('search.index', [
            'title'      => ($q !== '' ? "Search: {$q} – " : 'Search – ') . 'Vicinity',
            'query'      => $q,
            'activeTab'  => $activeTab,
            'results'    => $results,
            'totalCount' => $totalCount,
        ]);
    }

    public function suggest(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $q = trim((string) $request->get('q', ''));
        if (mb_strlen($q) <= 1) {
            return $this->json([
                'query'       => $q,
                'posts'       => [],
                'people'      => [],
                'store'       => [],
                'businesses'  => [],
                'events'      => [],
                'news'        => [],
                'communities' => [],
            ]);
        }

        $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q);
        $like    = '%' . $escaped . '%';
        $userId  = (int) auth()->id();
        $user    = auth()->user();

        try {
            $pdo        = Database::getInstance()->getPdo();
            $settings   = UserSettingsService::getForUser($userId);
            $blockedIds = $settings['blocked_user_ids'] ?? [];

            return $this->json([
                'query'       => $q,
                'posts'       => $this->searchPosts($pdo, $like, $userId, $user, 3),
                'people'      => $this->searchPeople($pdo, $like, $userId, $blockedIds, 3),
                'store'       => $this->searchStore($pdo, $like, 3),
                'businesses'  => $this->searchBusinesses($pdo, $like, 3),
                'events'      => $this->searchEvents($pdo, $like, 3),
                'news'        => $this->searchNews($pdo, $like, 3),
                'communities' => $this->searchCommunities($pdo, $like, 3),
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Search failed'], 500);
        }
    }

    /**
     * Search posts visible to the current user (community main feed + joined group feeds).
     *
     * @return array<int, array<string, mixed>>
     */
    private function searchPosts(\PDO $pdo, string $like, int $userId, ?User $user, int $limit = 4): array
    {
        $lga      = trim((string) ($user->lga ?? ''));
        $location = trim((string) ($user->location ?? ''));
        $lgaKey   = strtolower($lga);

        if ($lga !== '' && $lgaKey !== 'other') {
            $mainCond  = "LOWER(TRIM(COALESCE(u.lga, ''))) = :comm_val";
            $commParam = $lgaKey;
        } elseif ($location !== '') {
            $mainCond  = "(u.lga IS NULL OR TRIM(u.lga) = '' OR LOWER(TRIM(u.lga)) = 'other') AND LOWER(TRIM(COALESCE(u.location, ''))) = :comm_val";
            $commParam = strtolower($location);
        } else {
            $mainCond  = "p.user_id = :comm_val";
            $commParam = $userId;
        }

        $lim = max(1, min(50, $limit));
        $sql = "SELECT p.id, p.post_type, p.title, p.content, p.feed, p.community_id, p.is_anonymous,
                       p.likes_count, p.comments_count, p.created_at,
                       u.name AS author_name,
                       c.name AS group_name
                  FROM posts p
                  JOIN users u ON u.id = p.user_id
                  LEFT JOIN communities c ON c.id = p.community_id
                 WHERE p.deleted_at IS NULL
                   AND (
                        (p.feed = 'main' AND {$mainCond})
                     OR (p.feed = 'group' AND EXISTS (
                            SELECT 1 FROM community_members cm
                             WHERE cm.community_id = p.community_id AND cm.user_id = :uid_group
                        ))
                 )
                   AND (p.content LIKE :q1 ESCAPE '\\\\' OR COALESCE(p.title, '') LIKE :q3 ESCAPE '\\\\' OR (p.is_anonymous = 0 AND u.name LIKE :q2 ESCAPE '\\\\'))
                 ORDER BY p.created_at DESC, p.id DESC
                 LIMIT {$lim}";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':comm_val'  => $commParam,
            ':uid_group' => $userId,
            ':q1'        => $like,
            ':q2'        => $like,
            ':q3'        => $like,
        ]);

        return array_map(function (array $row): array {
            $rawTitle = trim((string) ($row['title'] ?? ''));
            $content  = trim(preg_replace('/\s+/', ' ', (string) $row['content']));
            $baseText = $rawTitle !== '' ? ($rawTitle . ': ' . $content) : $content;
            $snippet  = mb_strlen($baseText) > 90 ? mb_substr($baseText, 0, 90) . '…' : $baseText;
            $isAnon   = ((int) ($row['is_anonymous'] ?? 0)) === 1;
            $author   = $isAnon ? 'Anonymous Neighbor' : ($row['author_name'] ?: 'Community Member');
            $where    = $row['feed'] === 'group' && !empty($row['group_name'])
                ? $row['group_name']
                : 'Community Feed';
            $url = $row['feed'] === 'group'
                ? '/community?post=' . (int) $row['id'] . '#feed'
                : '/home?post=' . (int) $row['id'];

            return [
                'id'       => (int) $row['id'],
                'title'    => $snippet,
                'heading'  => $rawTitle !== '' ? $rawTitle : null,
                'excerpt'  => mb_strlen($content) > 150 ? mb_substr($content, 0, 150) . '…' : $content,
                'author'   => $author,
                'where'    => $where,
                'likes'    => (int) ($row['likes_count'] ?? 0),
                'comments' => (int) ($row['comments_count'] ?? 0),
                'date'     => date('M j, Y', strtotime((string) $row['created_at'])),
                'subtitle' => "{$author} • {$where} • " . date('M j', strtotime((string) $row['created_at'])),
                'url'      => $url,
            ];
        }, $stmt->fetchAll(\PDO::FETCH_ASSOC));
    }

    /**
     * @param int[] $blockedIds
     * @return array<int, array<string, mixed>>
     */
    private function searchPeople(\PDO $pdo, string $like, int $viewerId, array $blockedIds, int $limit = 4): array
    {
        $lim = max(1, min(50, $limit));
        $stmt = $pdo->prepare(
            "SELECT id, name, handle, avatar, bio, location, lga, is_verified, profile_flair
               FROM users
              WHERE name LIKE :q1 ESCAPE '\\\\'
                 OR COALESCE(handle, '') LIKE :q2 ESCAPE '\\\\'
                 OR COALESCE(bio, '') LIKE :q3 ESCAPE '\\\\'
                 OR COALESCE(location, '') LIKE :q4 ESCAPE '\\\\'
                 OR COALESCE(lga, '') LIKE :q5 ESCAPE '\\\\'
              ORDER BY (id = :vid) DESC, is_verified DESC, name ASC
              LIMIT {$lim}"
        );
        $stmt->execute([
            ':q1'  => $like,
            ':q2'  => $like,
            ':q3'  => $like,
            ':q4'  => $like,
            ':q5'  => $like,
            ':vid' => $viewerId,
        ]);

        $blockedMap = array_flip($blockedIds);
        $out = [];
        foreach ($stmt->fetchAll(\PDO::FETCH_ASSOC) as $row) {
            $uid = (int) $row['id'];
            if (isset($blockedMap[$uid])) {
                continue;
            }
            $uObj   = User::hydrate($row);
            $comm   = $uObj->communityLabel();
            $handle = !empty($row['handle']) ? '@' . ltrim((string) $row['handle'], '@') : '';
            $sub    = trim(implode(' • ', array_filter([$handle, $comm !== 'No community set' ? $comm : ''])));

            $out[] = [
                'id'            => $uid,
                'title'         => (string) $row['name'],
                'initials'      => strtoupper(mb_substr((string) $row['name'], 0, 2)),
                'avatar'        => $row['avatar'] ?: null,
                'handle'        => $handle,
                'community'     => $comm,
                'is_verified'   => (bool) ($row['is_verified'] ?? false),
                'profile_flair' => !empty($row['profile_flair']) ? (string) $row['profile_flair'] : null,
                'subtitle'      => $sub ?: 'Vicinity Neighbor',
                'url'           => '/people/' . $uid,
            ];
        }
        return $out;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function searchStore(\PDO $pdo, string $like, int $limit = 4): array
    {
        $lim = max(1, min(50, $limit));
        $stmt = $pdo->prepare(
            "SELECT s.id, s.title, s.description, s.listing_type, s.category, s.price, s.location, s.images_json, s.status,
                    u.name AS seller_name
               FROM store_items s
               JOIN users u ON u.id = s.user_id
              WHERE s.title LIKE :q1 ESCAPE '\\\\'
                 OR COALESCE(s.description, '') LIKE :q2 ESCAPE '\\\\'
                 OR COALESCE(s.category, '') LIKE :q3 ESCAPE '\\\\'
                 OR COALESCE(s.location, '') LIKE :q4 ESCAPE '\\\\'
                 OR u.name LIKE :q5 ESCAPE '\\\\'
              ORDER BY FIELD(s.status, 'active', 'reserved', 'sold'), s.created_at DESC, s.id DESC
              LIMIT {$lim}"
        );
        $stmt->execute([':q1' => $like, ':q2' => $like, ':q3' => $like, ':q4' => $like, ':q5' => $like]);

        return array_map(function (array $row): array {
            $ltype = (string) ($row['listing_type'] ?? 'sell');
            $price = match ($ltype) {
                'free'  => 'Free',
                'swap'  => 'Swap',
                default => $row['price'] !== null ? '₦' . number_format((float) $row['price'], 0) : 'Contact',
            };
            $imgs = !empty($row['images_json']) ? (json_decode((string) $row['images_json'], true) ?: []) : [];
            $thumb = $imgs[0] ?? '/img/placeholder-cover.svg';

            return [
                'id'           => (int) $row['id'],
                'title'        => (string) $row['title'],
                'price_label'  => $price,
                'listing_type' => $ltype,
                'status'       => (string) ($row['status'] ?? 'active'),
                'category'     => (string) ($row['category'] ?? ''),
                'location'     => (string) ($row['location'] ?? ''),
                'thumb'        => $thumb,
                'subtitle'     => "{$price} • {$row['category']} • {$row['location']}",
                'url'          => '/store/' . (int) $row['id'],
            ];
        }, $stmt->fetchAll(\PDO::FETCH_ASSOC));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function searchBusinesses(\PDO $pdo, string $like, int $limit = 4): array
    {
        $lim = max(1, min(50, $limit));
        $stmt = $pdo->prepare(
            "SELECT id, name, category, address, rating, status, is_verified, logo, cover_image, image
               FROM businesses
              WHERE name LIKE :q1 ESCAPE '\\\\'
                 OR category LIKE :q2 ESCAPE '\\\\'
                 OR address LIKE :q3 ESCAPE '\\\\'
                 OR COALESCE(description, '') LIKE :q4 ESCAPE '\\\\'
              ORDER BY rating DESC, id DESC
              LIMIT {$lim}"
        );
        $stmt->execute([':q1' => $like, ':q2' => $like, ':q3' => $like, ':q4' => $like]);

        return array_map(function (array $row): array {
            $thumb = $row['logo'] ?: $row['cover_image'] ?: $row['image'] ?: '/img/placeholder-logo.svg';
            return [
                'id'          => (int) $row['id'],
                'title'       => (string) $row['name'],
                'category'    => (string) ($row['category'] ?? 'Local'),
                'rating'      => (float) ($row['rating'] ?? 0),
                'status'      => (string) ($row['status'] ?? 'Open Now'),
                'is_verified' => (bool) ($row['is_verified'] ?? false),
                'thumb'       => $thumb,
                'subtitle'    => trim($row['category'] . ($row['address'] ? ' • ' . $row['address'] : '')),
                'url'         => '/businesses/' . (int) $row['id'],
            ];
        }, $stmt->fetchAll(\PDO::FETCH_ASSOC));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function searchEvents(\PDO $pdo, string $like, int $limit = 4): array
    {
        $lim = max(1, min(50, $limit));
        $stmt = $pdo->prepare(
            "SELECT id, title, location, venue, event_date, event_time, attendees_count, banner
               FROM events
              WHERE is_discoverable = 1
                AND (
                    title LIKE :q1 ESCAPE '\\\\'
                 OR location LIKE :q2 ESCAPE '\\\\'
                 OR COALESCE(venue, '') LIKE :q3 ESCAPE '\\\\'
                 OR COALESCE(description, '') LIKE :q4 ESCAPE '\\\\'
                )
              ORDER BY event_date DESC, id DESC
              LIMIT {$lim}"
        );
        $stmt->execute([':q1' => $like, ':q2' => $like, ':q3' => $like, ':q4' => $like]);

        return array_map(function (array $row): array {
            $dateLabel = !empty($row['event_date']) ? date('M j', strtotime((string) $row['event_date'])) : '';
            $metaParts = array_filter([$dateLabel, $row['event_time'] ?? '', $row['location'] ?? '']);

            return [
                'id'              => (int) $row['id'],
                'title'           => (string) $row['title'],
                'event_date'      => (string) ($row['event_date'] ?? ''),
                'attendees_count' => (int) ($row['attendees_count'] ?? 0),
                'banner'          => $row['banner'] ?: '/img/placeholder-event.svg',
                'subtitle'        => implode(' • ', $metaParts),
                'url'             => '/events?event=' . (int) $row['id'],
            ];
        }, $stmt->fetchAll(\PDO::FETCH_ASSOC));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function searchNews(\PDO $pdo, string $like, int $limit = 4): array
    {
        $lim = max(1, min(50, $limit));
        $stmt = $pdo->prepare(
            "SELECT n.id, n.headline, n.summary, n.category, n.area, n.is_breaking, n.helpful_count, n.created_at,
                    u.name AS author_name
               FROM news_articles n
               JOIN users u ON u.id = n.user_id
              WHERE n.headline LIKE :q1 ESCAPE '\\\\'
                 OR COALESCE(n.summary, '') LIKE :q2 ESCAPE '\\\\'
                 OR COALESCE(n.body, '') LIKE :q3 ESCAPE '\\\\'
                 OR COALESCE(n.area, '') LIKE :q4 ESCAPE '\\\\'
                 OR COALESCE(n.category, '') LIKE :q5 ESCAPE '\\\\'
              ORDER BY (n.is_breaking = 1 AND n.created_at > DATE_SUB(NOW(), INTERVAL 10 HOUR)) DESC,
                       n.created_at DESC, n.id DESC
              LIMIT {$lim}"
        );
        $stmt->execute([':q1' => $like, ':q2' => $like, ':q3' => $like, ':q4' => $like, ':q5' => $like]);

        $now = time();
        return array_map(function (array $row) use ($now): array {
            $ts         = strtotime((string) $row['created_at']) ?: $now;
            $isBreaking = !empty($row['is_breaking']) && (($now - $ts) <= 10 * 3600);
            $cat        = (string) ($row['category'] ?? 'Local');
            $area       = (string) ($row['area'] ?? '');
            $subParts   = array_filter([$cat, $area, date('M j', $ts)]);

            return [
                'id'          => (int) $row['id'],
                'title'       => (string) $row['headline'],
                'summary'     => (string) ($row['summary'] ?? ''),
                'category'    => $cat,
                'area'        => $area,
                'author'      => (string) ($row['author_name'] ?? 'Neighbor'),
                'is_breaking' => $isBreaking,
                'helpful'     => (int) ($row['helpful_count'] ?? 0),
                'subtitle'    => implode(' • ', $subParts),
                'url'         => '/news?article=' . (int) $row['id'],
            ];
        }, $stmt->fetchAll(\PDO::FETCH_ASSOC));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function searchCommunities(\PDO $pdo, string $like, int $limit = 4): array
    {
        $categoryLabels = [
            'sports'      => 'Sports & Fitness',
            'business'    => 'Business & Trade',
            'environment' => 'Environment',
            'arts'        => 'Arts & Culture',
            'food'        => 'Food & Cooking',
            'tech'        => 'Technology',
            'education'   => 'Education',
            'health'      => 'Health',
            'security'    => 'Security & Safety',
            'faith'       => 'Faith & Spirituality',
            'hobby'       => 'Hobbies & Interests',
            'other'       => 'Other',
        ];

        $lim  = max(1, min(50, $limit));
        $stmt = $pdo->prepare(
            "SELECT id, name, category, members_count, banner
               FROM communities
              WHERE name LIKE :q1 ESCAPE '\\\\'
                 OR category LIKE :q2 ESCAPE '\\\\'
                 OR COALESCE(description, '') LIKE :q3 ESCAPE '\\\\'
              ORDER BY members_count DESC, id DESC
              LIMIT {$lim}"
        );
        $stmt->execute([':q1' => $like, ':q2' => $like, ':q3' => $like]);

        return array_map(function (array $row) use ($categoryLabels): array {
            $catKey   = strtolower((string) ($row['category'] ?? ''));
            $catLabel = $categoryLabels[$catKey] ?? $row['category'];
            $count    = (int) ($row['members_count'] ?? 1);

            return [
                'id'       => (int) $row['id'],
                'title'    => (string) $row['name'],
                'category' => (string) $catLabel,
                'members'  => $count,
                'banner'   => $row['banner'] ?: '/img/placeholder-community.svg',
                'subtitle' => "{$catLabel} • {$count} member" . ($count === 1 ? '' : 's'),
                'url'      => '/community?group=' . (int) $row['id'] . '#discover',
            ];
        }, $stmt->fetchAll(\PDO::FETCH_ASSOC));
    }
}
