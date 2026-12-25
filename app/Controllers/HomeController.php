<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Business;
use App\Models\Event;
use App\Models\Post;
use App\Models\SavedItem;
use App\Services\PollService;
use App\Services\UserSettingsService;
use Core\Controller;
use Core\Database;
use Core\Request;
use Core\Response;

class HomeController extends Controller
{
    public function index(Request $request): Response
    {
        $posts       = [];
        $events      = [];
        $businesses  = [];
        $postMeta    = [];
        $currentUser = auth()->user();

        try {
            // Only show main-feed posts posted by people in the current user's community,
            // ordered with user-pinned posts first, preserving relative order inside each group.
            $lga      = trim((string) ($currentUser->lga ?? ''));
            $location = trim((string) ($currentUser->location ?? ''));
            $lgaKey   = strtolower($lga);
            $userId   = (int) ($currentUser->id ?? 0);
            $pdo      = Database::getInstance()->getPdo();

            $userSettings  = $userId > 0 ? UserSettingsService::getForUser($userId) : [];
            $extraAreas    = $userSettings['additional_areas'] ?? [];
            $blockedIds    = array_flip($userSettings['blocked_user_ids'] ?? []);
            $mutedKeywords = $userSettings['muted_keywords'] ?? [];

            $targetLgas = $extraAreas;
            if ($lga !== '' && $lgaKey !== 'other' && !in_array($lgaKey, $targetLgas, true)) {
                array_unshift($targetLgas, $lgaKey);
            }

            $orderSql = "ORDER BY (pp.id IS NOT NULL) DESC, pp.pinned_at DESC, p.created_at DESC, p.id DESC LIMIT 20";

            if (!empty($targetLgas) && ($lga !== '' && $lgaKey !== 'other')) {
                $inPlaceholders = implode(',', array_map(fn ($i) => ":lga{$i}", array_keys($targetLgas)));
                $stmt = $pdo->prepare(
                    "SELECT p.*,
                            pr.reaction AS _user_reaction,
                            (pp.id IS NOT NULL) AS _is_pinned,
                            (prep.id IS NOT NULL) AS _is_reported
                       FROM posts p
                       JOIN users u ON u.id = p.user_id
                       LEFT JOIN post_reactions pr ON pr.post_id = p.id AND pr.user_id = :uid1
                       LEFT JOIN post_pins pp ON pp.post_id = p.id AND pp.user_id = :uid2
                       LEFT JOIN post_reports prep ON prep.post_id = p.id AND prep.user_id = :uid3
                      WHERE p.feed = 'main'
                        AND LOWER(TRIM(COALESCE(u.lga, ''))) IN ({$inPlaceholders})
                      {$orderSql}"
                );
                $params = [
                    ':uid1' => $userId,
                    ':uid2' => $userId,
                    ':uid3' => $userId,
                ];
                foreach (array_values($targetLgas) as $idx => $slug) {
                    $params[":lga{$idx}"] = $slug;
                }
                $stmt->execute($params);
                $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            } elseif ($location !== '') {
                $extraCond = '';
                $params = [
                    ':uid1'     => $userId,
                    ':uid2'     => $userId,
                    ':uid3'     => $userId,
                    ':location' => strtolower($location),
                ];
                if (!empty($extraAreas)) {
                    $inPlaceholders = implode(',', array_map(fn ($i) => ":lga{$i}", array_keys($extraAreas)));
                    $extraCond = " OR LOWER(TRIM(COALESCE(u.lga, ''))) IN ({$inPlaceholders})";
                    foreach (array_values($extraAreas) as $idx => $slug) {
                        $params[":lga{$idx}"] = $slug;
                    }
                }
                $stmt = $pdo->prepare(
                    "SELECT p.*,
                            pr.reaction AS _user_reaction,
                            (pp.id IS NOT NULL) AS _is_pinned,
                            (prep.id IS NOT NULL) AS _is_reported
                       FROM posts p
                       JOIN users u ON u.id = p.user_id
                       LEFT JOIN post_reactions pr ON pr.post_id = p.id AND pr.user_id = :uid1
                       LEFT JOIN post_pins pp ON pp.post_id = p.id AND pp.user_id = :uid2
                       LEFT JOIN post_reports prep ON prep.post_id = p.id AND prep.user_id = :uid3
                      WHERE p.feed = 'main'
                        AND (((u.lga IS NULL OR TRIM(u.lga) = '' OR LOWER(TRIM(u.lga)) = 'other')
                        AND LOWER(TRIM(COALESCE(u.location, ''))) = :location){$extraCond})
                      {$orderSql}"
                );
                $stmt->execute($params);
                $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            } elseif ($userId > 0) {
                $stmt = $pdo->prepare(
                    "SELECT p.*,
                            pr.reaction AS _user_reaction,
                            (pp.id IS NOT NULL) AS _is_pinned,
                            (prep.id IS NOT NULL) AS _is_reported
                       FROM posts p
                       LEFT JOIN post_reactions pr ON pr.post_id = p.id AND pr.user_id = :uid1
                       LEFT JOIN post_pins pp ON pp.post_id = p.id AND pp.user_id = :uid2
                       LEFT JOIN post_reports prep ON prep.post_id = p.id AND prep.user_id = :uid3
                      WHERE p.feed = 'main'
                        AND p.user_id = :uid4
                      {$orderSql}"
                );
                $stmt->execute([
                    ':uid1' => $userId,
                    ':uid2' => $userId,
                    ':uid3' => $userId,
                    ':uid4' => $userId,
                ]);
                $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            } else {
                $rows = [];
            }

            if (!empty($blockedIds) || !empty($mutedKeywords)) {
                $rows = array_values(array_filter($rows, function (array $row) use ($blockedIds, $mutedKeywords): bool {
                    if (isset($blockedIds[(int) ($row['user_id'] ?? 0)])) {
                        return false;
                    }
                    $content = (string) ($row['content'] ?? '');
                    foreach ($mutedKeywords as $kw) {
                        if ($kw !== '' && stripos($content, $kw) !== false) {
                            return false;
                        }
                    }
                    return true;
                }));
            }

            $savedPosts = SavedItem::savedIdsForUser($userId, 'post');

            foreach ($rows as $row) {
                $pid = (int) $row['id'];
                $postMeta[$pid] = [
                    'reaction' => $row['_user_reaction'] ?? null,
                    'pinned'   => (bool) ($row['_is_pinned'] ?? false),
                    'reported' => (bool) ($row['_is_reported'] ?? false),
                    'saved'    => isset($savedPosts[$pid]),
                ];
            }

            $posts      = Post::hydrateAll($rows);
            $postIds    = array_map(static fn (Post $p): int => (int) $p->id, $posts);
            $pollsByPost = PollService::forPosts($postIds, $userId);
            $events     = Event::hydrateAll(Event::query()->latest('event_date')->limit(3)->get());
            $businesses = Business::hydrateAll(Business::query()->latest()->limit(4)->get());
        } catch (\Throwable $e) {
            // Database not yet configured or connection offline - views handle empty state gracefully
            $pollsByPost = [];
        }

        return $this->view('home.index', [
            'title'       => 'Vicinity – Local Feed',
            'posts'       => $posts,
            'postMeta'    => $postMeta,
            'pollsByPost' => $pollsByPost ?? [],
            'events'      => $events,
            'businesses'  => $businesses,
        ]);
    }
}
