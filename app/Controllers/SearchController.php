<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;
use Core\Controller;
use Core\Database;
use Core\Request;
use Core\Response;

/**
 * SearchController – live global search suggestions across
 * posts, businesses, events, and communities.
 */
class SearchController extends Controller
{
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
                'businesses'  => [],
                'events'      => [],
                'communities' => [],
            ]);
        }

        $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q);
        $like    = '%' . $escaped . '%';
        $userId  = (int) auth()->id();
        $user    = auth()->user();

        try {
            $pdo = Database::getInstance()->getPdo();

            $posts       = $this->searchPosts($pdo, $like, $userId, $user);
            $businesses  = $this->searchBusinesses($pdo, $like);
            $events      = $this->searchEvents($pdo, $like);
            $communities = $this->searchCommunities($pdo, $like);

            return $this->json([
                'query'       => $q,
                'posts'       => $posts,
                'businesses'  => $businesses,
                'events'      => $events,
                'communities' => $communities,
            ]);
        } catch (\Throwable $e) {
            return $this->json(['error' => 'Search failed'], 500);
        }
    }

    /**
     * Search posts visible to the current user (community main feed + joined group feeds).
     *
     * @return array<int, array<string, mixed>>
     */
    private function searchPosts(\PDO $pdo, string $like, int $userId, ?User $user): array
    {
        $lga      = trim((string) ($user->lga ?? ''));
        $location = trim((string) ($user->location ?? ''));
        $lgaKey   = strtolower($lga);

        if ($lga !== '' && $lgaKey !== 'other') {
            $mainCond   = "LOWER(TRIM(COALESCE(u.lga, ''))) = :comm_val";
            $commParam  = $lgaKey;
        } elseif ($location !== '') {
            $mainCond   = "(u.lga IS NULL OR TRIM(u.lga) = '' OR LOWER(TRIM(u.lga)) = 'other') AND LOWER(TRIM(COALESCE(u.location, ''))) = :comm_val";
            $commParam  = strtolower($location);
        } else {
            $mainCond   = "p.user_id = :comm_val";
            $commParam  = $userId;
        }

        $sql = "SELECT p.id, p.title, p.content, p.feed, p.community_id, p.is_anonymous, p.created_at,
                       u.name AS author_name,
                       c.name AS group_name
                  FROM posts p
                  JOIN users u ON u.id = p.user_id
                  LEFT JOIN communities c ON c.id = p.community_id
                 WHERE (
                        (p.feed = 'main' AND {$mainCond})
                     OR (p.feed = 'group' AND EXISTS (
                            SELECT 1 FROM community_members cm
                             WHERE cm.community_id = p.community_id AND cm.user_id = :uid_group
                        ))
                 )
                   AND (p.content LIKE :q1 ESCAPE '\\\\' OR p.title LIKE :q3 ESCAPE '\\\\' OR (p.is_anonymous = 0 AND u.name LIKE :q2 ESCAPE '\\\\'))
                 ORDER BY p.created_at DESC, p.id DESC
                 LIMIT 4";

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
            $content = trim(preg_replace('/\s+/', ' ', (string) $row['content']));
            $baseText = $rawTitle !== '' ? ($rawTitle . ': ' . $content) : $content;
            $snippet = mb_strlen($baseText) > 72 ? mb_substr($baseText, 0, 72) . '…' : $baseText;
            $isAnon  = ((int) ($row['is_anonymous'] ?? 0)) === 1;
            $author  = $isAnon ? 'Anonymous Neighbor' : ($row['author_name'] ?: 'Community Member');
            $where   = $row['feed'] === 'group' && !empty($row['group_name'])
                ? $row['group_name']
                : 'Community Feed';
            $url = $row['feed'] === 'group'
                ? '/community?post=' . (int) $row['id'] . '#feed'
                : '/home?post=' . (int) $row['id'];

            return [
                'id'       => (int) $row['id'],
                'title'    => $snippet,
                'subtitle' => "{$author} • {$where} • " . date('M j', strtotime((string) $row['created_at'])),
                'url'      => $url,
            ];
        }, $stmt->fetchAll(\PDO::FETCH_ASSOC));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function searchBusinesses(\PDO $pdo, string $like): array
    {
        $stmt = $pdo->prepare(
            "SELECT id, name, category, address
               FROM businesses
              WHERE name LIKE :q1 ESCAPE '\\\\'
                 OR category LIKE :q2 ESCAPE '\\\\'
                 OR address LIKE :q3 ESCAPE '\\\\'
                 OR COALESCE(description, '') LIKE :q4 ESCAPE '\\\\'
              ORDER BY rating DESC, id DESC
              LIMIT 4"
        );
        $stmt->execute([':q1' => $like, ':q2' => $like, ':q3' => $like, ':q4' => $like]);

        return array_map(function (array $row): array {
            return [
                'id'       => (int) $row['id'],
                'title'    => $row['name'],
                'subtitle' => trim($row['category'] . ($row['address'] ? ' • ' . $row['address'] : '')),
                'url'      => '/businesses/' . (int) $row['id'],
            ];
        }, $stmt->fetchAll(\PDO::FETCH_ASSOC));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function searchEvents(\PDO $pdo, string $like): array
    {
        $stmt = $pdo->prepare(
            "SELECT id, title, location, event_date, event_time
               FROM events
              WHERE is_discoverable = 1
                AND (
                    title LIKE :q1 ESCAPE '\\\\'
                 OR location LIKE :q2 ESCAPE '\\\\'
                 OR COALESCE(venue, '') LIKE :q3 ESCAPE '\\\\'
                 OR COALESCE(description, '') LIKE :q4 ESCAPE '\\\\'
                )
              ORDER BY event_date DESC, id DESC
              LIMIT 4"
        );
        $stmt->execute([':q1' => $like, ':q2' => $like, ':q3' => $like, ':q4' => $like]);

        return array_map(function (array $row): array {
            $dateLabel = !empty($row['event_date']) ? date('M j', strtotime((string) $row['event_date'])) : '';
            $metaParts = array_filter([$dateLabel, $row['event_time'] ?? '', $row['location'] ?? '']);

            return [
                'id'       => (int) $row['id'],
                'title'    => $row['title'],
                'subtitle' => implode(' • ', $metaParts),
                'url'      => '/events?event=' . (int) $row['id'],
            ];
        }, $stmt->fetchAll(\PDO::FETCH_ASSOC));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function searchCommunities(\PDO $pdo, string $like): array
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

        $stmt = $pdo->prepare(
            "SELECT id, name, category, members_count
               FROM communities
              WHERE name LIKE :q1 ESCAPE '\\\\'
                 OR category LIKE :q2 ESCAPE '\\\\'
                 OR COALESCE(description, '') LIKE :q3 ESCAPE '\\\\'
              ORDER BY members_count DESC, id DESC
              LIMIT 4"
        );
        $stmt->execute([':q1' => $like, ':q2' => $like, ':q3' => $like]);

        return array_map(function (array $row) use ($categoryLabels): array {
            $catKey   = strtolower((string) ($row['category'] ?? ''));
            $catLabel = $categoryLabels[$catKey] ?? $row['category'];
            $count    = (int) ($row['members_count'] ?? 1);

            return [
                'id'       => (int) $row['id'],
                'title'    => $row['name'],
                'subtitle' => "{$catLabel} • {$count} member" . ($count === 1 ? '' : 's'),
                'url'      => '/community?group=' . (int) $row['id'] . '#discover',
            ];
        }, $stmt->fetchAll(\PDO::FETCH_ASSOC));
    }
}
