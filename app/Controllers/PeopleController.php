<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Event;
use App\Models\User;
use App\Services\NotificationService;
use App\Services\UserSettingsService;
use Core\Controller;
use Core\Database;
use Core\Request;
use Core\Response;

/**
 * PeopleController
 *
 * Handles the People directory (Discover, People You May Know via mutual friends,
 * Friends, Requests), friend actions, blocking, and real-time 1-to-1 Messenger
 * chat + online presence for friends.
 */
class PeopleController extends Controller
{
    public function index(Request $request): Response
    {
        $userId = (int) (auth()->id() ?? 0);
        if ($userId <= 0) {
            return $this->redirect('/login');
        }

        $this->touchPresence($userId);

        $q = trim((string) ($request->get('q') ?? ''));
        $directory = $this->buildDirectoryPayload($userId, $q);

        return $this->view('people.index', [
            'title'     => 'People – Vicinity',
            'directory' => $directory,
            'search'    => $q,
        ]);
    }

    /**
     * GET /api/people/state?q=...
     */
    public function state(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $userId = (int) auth()->id();
        $this->touchPresence($userId);

        $q = trim((string) ($request->get('q') ?? ''));
        $directory = $this->buildDirectoryPayload($userId, $q);

        return $this->json(array_merge(['ok' => true], $directory));
    }

    /**
     * GET /people/:id
     * Full profile page for any registered user: details, businesses, hosted events,
     * communities, and friends (with "Mutual" label & Add Friend action).
     */
    public function profile(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->redirect('/login');
        }

        $viewerId = (int) auth()->id();
        $targetId = (int) $id;
        $this->touchPresence($viewerId);

        if ($targetId <= 0) {
            session()->flash('error', 'User not found.');
            return $this->redirect('/people');
        }

        try {
            $pdo = Database::getInstance()->getPdo();

            $uStmt = $pdo->prepare(
                "SELECT id, name, handle, email, phone, avatar, bio, location, lga, is_verified, profile_flair, last_seen_at, created_at,
                        CASE
                          WHEN last_seen_at IS NOT NULL
                           AND last_seen_at >= DATE_SUB(NOW(), INTERVAL 5 MINUTE)
                          THEN 1 ELSE 0
                        END AS is_online
                   FROM users WHERE id = :id LIMIT 1"
            );
            $uStmt->execute([':id' => $targetId]);
            $uRow = $uStmt->fetch(\PDO::FETCH_ASSOC);

            if (!$uRow) {
                session()->flash('error', 'That user account does not exist.');
                return $this->redirect('/people');
            }

            $targetUserObj  = User::hydrate($uRow);
            $viewerSettings = UserSettingsService::getForUser($viewerId);
            $targetSettings = UserSettingsService::getForUser($targetId);
            $targetPrefs    = $targetSettings['preferences'] ?? [];
            $isSelf         = ($viewerId === $targetId);
            $isBlocked      = in_array($targetId, $viewerSettings['blocked_user_ids'], true);

            // Viewer's friend graph & pending requests
            $friendMap = [];
            $fStmt = $pdo->query("SELECT requester_id, addressee_id FROM friendships WHERE status = 'accepted'");
            foreach ($fStmt->fetchAll(\PDO::FETCH_ASSOC) as $fr) {
                $a = (int) $fr['requester_id'];
                $b = (int) $fr['addressee_id'];
                $friendMap[$a][$b] = true;
                $friendMap[$b][$a] = true;
            }
            $viewerFriends = $friendMap[$viewerId] ?? [];

            $viewerOutgoing = [];
            $viewerIncoming = [];
            $vpStmt = $pdo->prepare(
                "SELECT id, requester_id, addressee_id FROM friendships
                  WHERE status = 'pending' AND (requester_id = :v1 OR addressee_id = :v2)"
            );
            $vpStmt->execute([':v1' => $viewerId, ':v2' => $viewerId]);
            foreach ($vpStmt->fetchAll(\PDO::FETCH_ASSOC) as $vp) {
                $reqId = (int) $vp['requester_id'];
                $addId = (int) $vp['addressee_id'];
                if ($reqId === $viewerId) {
                    $viewerOutgoing[$addId] = (int) $vp['id'];
                } else {
                    $viewerIncoming[$reqId] = (int) $vp['id'];
                }
            }

            $relation  = 'none';
            $requestId = null;
            if ($isSelf) {
                $relation = 'self';
            } elseif (isset($viewerFriends[$targetId])) {
                $relation = 'friend';
            } elseif (isset($viewerOutgoing[$targetId])) {
                $relation  = 'outgoing_pending';
                $requestId = $viewerOutgoing[$targetId];
            } elseif (isset($viewerIncoming[$targetId])) {
                $relation  = 'incoming_pending';
                $requestId = $viewerIncoming[$targetId];
            }

            // Target user's businesses
            $bStmt = $pdo->prepare(
                "SELECT * FROM businesses WHERE user_id = :tid ORDER BY id DESC"
            );
            $bStmt->execute([':tid' => $targetId]);
            $businesses = $bStmt->fetchAll(\PDO::FETCH_ASSOC);

            // Target user's hosted events
            $eStmt = $pdo->prepare(
                "SELECT * FROM events
                  WHERE user_id = :tid AND (is_discoverable = 1 OR user_id = :vid)
                  ORDER BY event_date DESC, id DESC"
            );
            $eStmt->execute([':tid' => $targetId, ':vid' => $viewerId]);
            $hostedEvents = Event::hydrateAll($eStmt->fetchAll(\PDO::FETCH_ASSOC));

            // Target user's communities (joined or created)
            $cStmt = $pdo->prepare(
                "SELECT DISTINCT c.*,
                        COALESCE(cm.role, CASE WHEN c.user_id = :tid1 THEN 'admin' ELSE 'member' END) AS member_role
                   FROM communities c
                   LEFT JOIN community_members cm ON cm.community_id = c.id AND cm.user_id = :tid2
                  WHERE cm.user_id = :tid3 OR c.user_id = :tid4
                  ORDER BY c.name ASC"
            );
            $cStmt->execute([
                ':tid1' => $targetId,
                ':tid2' => $targetId,
                ':tid3' => $targetId,
                ':tid4' => $targetId,
            ]);
            $communities = $cStmt->fetchAll(\PDO::FETCH_ASSOC);

            // Target user's accepted friends + mutual label + viewer relation (for Add button)
            $tfStmt = $pdo->prepare(
                "SELECT u.id, u.name, u.handle, u.avatar, u.location, u.lga, u.last_seen_at,
                        CASE
                          WHEN u.last_seen_at IS NOT NULL
                           AND u.last_seen_at >= DATE_SUB(NOW(), INTERVAL 5 MINUTE)
                          THEN 1 ELSE 0
                        END AS is_online
                   FROM friendships f
                   JOIN users u ON u.id = CASE
                        WHEN f.requester_id = :tid1 THEN f.addressee_id
                        ELSE f.requester_id
                   END
                  WHERE (f.requester_id = :tid2 OR f.addressee_id = :tid3)
                    AND f.status = 'accepted'
                  ORDER BY u.name ASC"
            );
            $tfStmt->execute([':tid1' => $targetId, ':tid2' => $targetId, ':tid3' => $targetId]);

            $blockedByViewerMap = array_flip($viewerSettings['blocked_user_ids']);
            $targetFriends = [];
            $mutualCount   = 0;

            foreach ($tfStmt->fetchAll(\PDO::FETCH_ASSOC) as $fr) {
                $fid = (int) $fr['id'];
                if ($fid === $targetId || isset($blockedByViewerMap[$fid])) {
                    continue;
                }

                $fObj      = User::hydrate($fr);
                $isMutual  = !$isSelf && isset($viewerFriends[$fid]);
                if ($isMutual) {
                    $mutualCount++;
                }

                $vRel   = 'none';
                $vReqId = null;
                if ($fid === $viewerId) {
                    $vRel = 'self';
                } elseif (isset($viewerFriends[$fid])) {
                    $vRel = 'friend';
                } elseif (isset($viewerOutgoing[$fid])) {
                    $vRel   = 'outgoing_pending';
                    $vReqId = $viewerOutgoing[$fid];
                } elseif (isset($viewerIncoming[$fid])) {
                    $vRel   = 'incoming_pending';
                    $vReqId = $viewerIncoming[$fid];
                }

                $fOnline = (bool) $fr['is_online'];
                $targetFriends[] = [
                    'id'              => $fid,
                    'name'            => (string) $fr['name'],
                    'handle'          => $this->cleanHandle($fr['handle'] ?? null),
                    'initials'        => strtoupper(mb_substr((string) $fr['name'], 0, 2)),
                    'avatar'          => $fr['avatar'] ?: null,
                    'community_label' => $fObj->communityLabel(),
                    'is_online'       => $fOnline,
                    'status_label'    => $this->presenceLabel($fOnline, $fr['last_seen_at'] ?? null),
                    'is_mutual'       => $isMutual,
                    'viewer_relation' => $vRel,
                    'viewer_req_id'   => $vReqId,
                ];
            }

            usort($targetFriends, function (array $a, array $b): int {
                return ($b['is_mutual'] <=> $a['is_mutual'])
                    ?: ($b['is_online'] <=> $a['is_online'])
                    ?: strcmp($a['name'], $b['name']);
            });

            $isOnline = (bool) $uRow['is_online'];
            $visEmail = $targetPrefs['vis_email'] ?? 'private';
            $visPhone = $targetPrefs['vis_phone'] ?? 'private';
            $showEmail = $isSelf || $visEmail === 'everyone' || ($visEmail === 'neighbors' && $relation === 'friend');
            $showPhone = $isSelf || $visPhone === 'everyone' || ($visPhone === 'neighbors' && $relation === 'friend');

            $profile = [
                'id'              => $targetId,
                'name'            => (string) $uRow['name'],
                'handle'          => $this->cleanHandle($uRow['handle'] ?? null),
                'initials'        => strtoupper(mb_substr((string) $uRow['name'], 0, 2)),
                'avatar'          => $uRow['avatar'] ?: null,
                'bio'             => $uRow['bio'] ?: null,
                'community_label' => $targetUserObj->communityLabel(),
                'location'        => $uRow['location'] ?: null,
                'lga'             => $uRow['lga'] ?: null,
                'is_verified'     => (bool) ($uRow['is_verified'] ?? false),
                'profile_flair'   => !empty($uRow['profile_flair']) ? (string) $uRow['profile_flair'] : null,
                'email'           => $showEmail ? ($uRow['email'] ?: null) : null,
                'phone'           => $showPhone ? ($uRow['phone'] ?: null) : null,
                'is_online'       => $isOnline,
                'status_label'    => $this->presenceLabel($isOnline, $uRow['last_seen_at'] ?? null),
                'member_since'    => !empty($uRow['created_at']) ? date('M Y', strtotime((string) $uRow['created_at'])) : 'Member',
                'is_self'         => $isSelf,
                'is_blocked'      => $isBlocked,
                'relation'        => $relation,
                'request_id'      => $requestId,
                'mutual_count'    => $mutualCount,
            ];

            // Active Store listings for this user
            $storeListings = [];
            try {
                $sStmt = $pdo->prepare(
                    "SELECT id, title, price, listing_type, condition_grade, location, images_json, status, created_at
                       FROM store_items
                      WHERE user_id = :tid AND status != 'sold'
                      ORDER BY created_at DESC, id DESC
                      LIMIT 8"
                );
                $sStmt->execute([':tid' => $targetId]);
                foreach ($sStmt->fetchAll(\PDO::FETCH_ASSOC) as $sr) {
                    $imgs = json_decode((string) ($sr['images_json'] ?? '[]'), true);
                    $thumb = (is_array($imgs) && !empty($imgs[0])) ? (string) $imgs[0] : '/img/placeholder-cover.svg';
                    $ltype = (string) ($sr['listing_type'] ?? 'sell');
                    $priceLabel = match ($ltype) {
                        'free'  => 'Free',
                        'swap'  => 'Swap / Trade',
                        default => '₦' . number_format((float) ($sr['price'] ?? 0), 0),
                    };
                    $storeListings[] = [
                        'id'          => (int) $sr['id'],
                        'title'       => (string) $sr['title'],
                        'price_label' => $priceLabel,
                        'status'      => (string) ($sr['status'] ?? 'active'),
                        'location'    => (string) ($sr['location'] ?? ''),
                        'thumb'       => $thumb,
                    ];
                }
            } catch (\Throwable) {}

            // Past giveaway wins for this user
            $giveawayWins = [];
            try {
                $gwStmt = $pdo->prepare(
                    "SELECT g.id, g.title, g.prize_name, g.location, g.image_url, g.ended_at,
                            u.name AS host_name
                       FROM store_giveaway_entries e
                       JOIN store_giveaways g ON g.id = e.giveaway_id
                       JOIN users u ON u.id = g.user_id
                      WHERE e.user_id = :tid AND e.is_winner = 1
                      ORDER BY g.ended_at DESC, g.id DESC
                      LIMIT 8"
                );
                $gwStmt->execute([':tid' => $targetId]);
                foreach ($gwStmt->fetchAll(\PDO::FETCH_ASSOC) as $gw) {
                    $giveawayWins[] = [
                        'id'         => (int) $gw['id'],
                        'title'      => (string) $gw['title'],
                        'prize_name' => (string) $gw['prize_name'],
                        'location'   => (string) $gw['location'],
                        'image_url'  => $gw['image_url'] ?: null,
                        'host_name'  => (string) $gw['host_name'],
                        'ended_label'=> !empty($gw['ended_at']) ? date('M j, Y', strtotime((string) $gw['ended_at'])) : 'Winner',
                    ];
                }
            } catch (\Throwable) {}

            // Earned Community Badges
            $badges = [];
            if ($profile['is_verified']) {
                $badges[] = ['label' => 'Verified Neighbor', 'icon' => 'fa-circle-check', 'tone' => 'sky'];
            }
            try {
                $gaHostCnt = (int) $pdo->query("SELECT COUNT(*) FROM store_giveaways WHERE user_id = {$targetId}")->fetchColumn();
                if ($gaHostCnt > 0) {
                    $badges[] = ['label' => 'Giveaway Host', 'icon' => 'fa-gift', 'tone' => 'amber'];
                }
            } catch (\Throwable) {}
            try {
                $revCnt = (int) $pdo->query("SELECT COUNT(*) FROM business_reviews WHERE user_id = {$targetId}")->fetchColumn();
                if ($revCnt >= 2) {
                    $badges[] = ['label' => 'Top Reviewer', 'icon' => 'fa-star', 'tone' => 'gold'];
                }
            } catch (\Throwable) {}
            if (count($hostedEvents) > 0) {
                $badges[] = ['label' => 'Event Organizer', 'icon' => 'fa-calendar-check', 'tone' => 'emerald'];
            }
            $isAdminComm = false;
            foreach ($communities as $cm) {
                if (($cm['member_role'] ?? '') === 'admin' || (int) ($cm['user_id'] ?? 0) === $targetId) {
                    $isAdminComm = true;
                    break;
                }
            }
            if ($isAdminComm) {
                $badges[] = ['label' => 'Community Leader', 'icon' => 'fa-shield-halved', 'tone' => 'indigo'];
            }

            // Recent public posts authored by this user
            $userPosts = [];
            try {
                $upStmt = $pdo->prepare(
                    "SELECT id, post_type, title, content, media_url, likes_count, comments_count, boosted_until, created_at
                       FROM posts
                      WHERE user_id = :tid AND deleted_at IS NULL AND feed = 'main' AND is_anonymous = 0
                      ORDER BY (boosted_until IS NOT NULL AND boosted_until > NOW()) DESC, created_at DESC, id DESC
                      LIMIT 10"
                );
                $upStmt->execute([':tid' => $targetId]);
                foreach ($upStmt->fetchAll(\PDO::FETCH_ASSOC) as $pr) {
                    $typeKey   = strtolower(trim((string) ($pr['post_type'] ?? 'general')));
                    $typeLabel = \App\Models\Post::TYPE_LABELS[$typeKey] ?? 'General';
                    $content   = trim(preg_replace('/\s+/', ' ', (string) ($pr['content'] ?? '')));
                    $userPosts[] = [
                        'id'             => (int) $pr['id'],
                        'type_label'     => $typeLabel,
                        'title'          => !empty($pr['title']) ? (string) $pr['title'] : null,
                        'excerpt'        => mb_strlen($content) > 140 ? mb_substr($content, 0, 140) . '…' : $content,
                        'media_url'      => $pr['media_url'] ?: null,
                        'likes_count'    => (int) ($pr['likes_count'] ?? 0),
                        'comments_count' => (int) ($pr['comments_count'] ?? 0),
                        'is_boosted'     => !empty($pr['boosted_until']) && strtotime((string) $pr['boosted_until']) > time(),
                        'date_label'     => !empty($pr['created_at']) ? date('M j, Y', strtotime((string) $pr['created_at'])) : '',
                    ];
                }
            } catch (\Throwable) {}

            // Published news reports authored by this user
            $userNews = [];
            try {
                $unStmt = $pdo->prepare(
                    "SELECT id, headline, summary, category, area, is_breaking, helpful_count, created_at
                       FROM news_articles
                      WHERE user_id = :tid
                      ORDER BY created_at DESC, id DESC
                      LIMIT 8"
                );
                $unStmt->execute([':tid' => $targetId]);
                $nowTs = time();
                foreach ($unStmt->fetchAll(\PDO::FETCH_ASSOC) as $nr) {
                    $ts = strtotime((string) ($nr['created_at'] ?? '')) ?: $nowTs;
                    $userNews[] = [
                        'id'            => (int) $nr['id'],
                        'headline'      => (string) $nr['headline'],
                        'summary'       => (string) ($nr['summary'] ?? ''),
                        'category'      => (string) ($nr['category'] ?? 'Local'),
                        'area'          => (string) ($nr['area'] ?? ''),
                        'is_breaking'   => !empty($nr['is_breaking']) && (($nowTs - $ts) <= 10 * 3600),
                        'helpful_count' => (int) ($nr['helpful_count'] ?? 0),
                        'date_label'    => date('M j, Y', $ts),
                    ];
                }
            } catch (\Throwable) {}

            $pointsSummary = \App\Services\PointsService::summaryForUser($targetId);

            return $this->view('people.show', [
                'title'         => $profile['name'] . ' – Profile – Vicinity',
                'profile'       => $profile,
                'pointsSummary' => $pointsSummary,
                'badges'        => $badges,
                'userPosts'     => $userPosts,
                'userNews'      => $userNews,
                'storeListings' => $storeListings,
                'giveawayWins'  => $giveawayWins,
                'businesses'    => $businesses,
                'hostedEvents'  => $hostedEvents,
                'communities'   => $communities,
                'targetFriends' => $targetFriends,
                'today'         => date('Y-m-d'),
            ]);
        } catch (\Throwable $e) {
            error_log('PeopleController::profile error: ' . $e->getMessage());
            session()->flash('error', 'Could not load user profile.');
            return $this->redirect('/people');
        }
    }

    /**
     * POST /api/people/:id/add
     */
    public function addFriend(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $userId   = (int) auth()->id();
        $targetId = (int) $id;

        if ($targetId <= 0 || $targetId === $userId) {
            return $this->json(['error' => 'Invalid user specified.'], 422);
        }

        try {
            $db  = Database::getInstance();
            $pdo = $db->getPdo();

            $target = $db->table('users')->find($targetId);
            if (!$target) {
                return $this->json(['error' => 'User not found.'], 404);
            }

            $settings = UserSettingsService::getForUser($userId);
            if (in_array($targetId, $settings['blocked_user_ids'], true)) {
                return $this->json(['error' => 'Unblock this user in Settings before sending a friend request.'], 422);
            }

            $chk = $pdo->prepare(
                "SELECT * FROM friendships
                  WHERE (requester_id = :me1 AND addressee_id = :other1)
                     OR (requester_id = :other2 AND addressee_id = :me2)
                  LIMIT 1"
            );
            $chk->execute([
                ':me1'    => $userId,
                ':other1' => $targetId,
                ':other2' => $targetId,
                ':me2'    => $userId,
            ]);
            $existing = $chk->fetch(\PDO::FETCH_ASSOC);

            $actor = auth()->user();
            $actorName = $actor->name ?? 'A neighbor';

            if ($existing) {
                $status = (string) $existing['status'];
                if ($status === 'accepted') {
                    return $this->json([
                        'ok'        => true,
                        'relation'  => 'friend',
                        'message'   => 'You are already friends.',
                        'directory' => $this->buildDirectoryPayload($userId),
                    ]);
                }

                if ($status === 'pending') {
                    if ((int) $existing['requester_id'] === $targetId) {
                        // Other user already requested us -> accept immediately
                        $pdo->prepare("UPDATE friendships SET status = 'accepted', updated_at = NOW() WHERE id = :id")
                            ->execute([':id' => (int) $existing['id']]);

                        NotificationService::notifyUser($targetId, [
                            'title'      => 'Friend request accepted',
                            'message'    => "{$actorName} accepted your friend request.",
                            'type'       => 'friend_accept',
                            'category'   => 'system',
                            'icon'       => 'fa-solid fa-user-check',
                            'icon_color' => '#36a036',
                            'actor_id'   => $userId,
                            'link'       => '/people#friends',
                        ]);

                        return $this->json([
                            'ok'        => true,
                            'relation'  => 'friend',
                            'message'   => "You and {$target['name']} are now friends!",
                            'directory' => $this->buildDirectoryPayload($userId),
                        ]);
                    }

                    return $this->json([
                        'ok'        => true,
                        'relation'  => 'outgoing_pending',
                        'message'   => 'Friend request already sent.',
                        'directory' => $this->buildDirectoryPayload($userId),
                    ]);
                }

                // Previously declined -> reopen request
                $pdo->prepare(
                    "UPDATE friendships
                        SET requester_id = :me, addressee_id = :other, status = 'pending', updated_at = NOW()
                      WHERE id = :id"
                )->execute([
                    ':me'    => $userId,
                    ':other' => $targetId,
                    ':id'    => (int) $existing['id'],
                ]);
            } else {
                $pdo->prepare(
                    "INSERT INTO friendships (requester_id, addressee_id, status, created_at, updated_at)
                     VALUES (:me, :other, 'pending', NOW(), NOW())"
                )->execute([
                    ':me'    => $userId,
                    ':other' => $targetId,
                ]);
            }

            NotificationService::notifyUser($targetId, [
                'title'      => 'New friend request',
                'message'    => "{$actorName} sent you a friend request.",
                'type'       => 'friend_request',
                'category'   => 'system',
                'icon'       => 'fa-solid fa-user-plus',
                'icon_color' => '#36a036',
                'actor_id'   => $userId,
                'link'       => '/people#requests',
            ]);

            return $this->json([
                'ok'        => true,
                'relation'  => 'outgoing_pending',
                'message'   => "Friend request sent to {$target['name']}.",
                'directory' => $this->buildDirectoryPayload($userId),
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not send friend request.'], 500);
        }
    }

    /**
     * POST /api/people/:id/cancel
     * Cancel an outgoing pending friend request.
     */
    public function cancelRequest(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $userId   = (int) auth()->id();
        $targetId = (int) $id;

        try {
            $pdo = Database::getInstance()->getPdo();
            $pdo->prepare(
                "DELETE FROM friendships WHERE requester_id = :me AND addressee_id = :other AND status = 'pending'"
            )->execute([':me' => $userId, ':other' => $targetId]);

            return $this->json([
                'ok'        => true,
                'message'   => 'Friend request cancelled.',
                'directory' => $this->buildDirectoryPayload($userId),
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not cancel request.'], 500);
        }
    }

    /**
     * POST /api/people/requests/:id/accept
     */
    public function acceptRequest(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $userId    = (int) auth()->id();
        $requestId = (int) $id;

        try {
            $pdo = Database::getInstance()->getPdo();
            $stmt = $pdo->prepare(
                "SELECT f.*, u.name AS requester_name
                   FROM friendships f
                   JOIN users u ON u.id = f.requester_id
                  WHERE f.id = :fid AND f.addressee_id = :uid AND f.status = 'pending'
                  LIMIT 1"
            );
            $stmt->execute([':fid' => $requestId, ':uid' => $userId]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$row) {
                return $this->json(['error' => 'Friend request not found.'], 404);
            }

            $requesterId = (int) $row['requester_id'];
            $pdo->prepare("UPDATE friendships SET status = 'accepted', updated_at = NOW() WHERE id = :fid")
                ->execute([':fid' => $requestId]);

            // Remove any stale opposite row so pair remains unique
            $pdo->prepare(
                "DELETE FROM friendships WHERE requester_id = :me AND addressee_id = :req AND id != :fid"
            )->execute([':me' => $userId, ':req' => $requesterId, ':fid' => $requestId]);

            $actor     = auth()->user();
            $actorName = $actor->name ?? 'A neighbor';
            NotificationService::notifyUser($requesterId, [
                'title'      => 'Friend request accepted',
                'message'    => "{$actorName} accepted your friend request.",
                'type'       => 'friend_accept',
                'category'   => 'system',
                'icon'       => 'fa-solid fa-user-check',
                'icon_color' => '#36a036',
                'actor_id'   => $userId,
                'link'       => '/people#friends',
            ]);

            return $this->json([
                'ok'        => true,
                'message'   => "You are now friends with {$row['requester_name']}!",
                'directory' => $this->buildDirectoryPayload($userId),
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not accept friend request.'], 500);
        }
    }

    /**
     * POST /api/people/requests/:id/decline
     */
    public function declineRequest(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $userId    = (int) auth()->id();
        $requestId = (int) $id;

        try {
            $pdo = Database::getInstance()->getPdo();
            $stmt = $pdo->prepare(
                "DELETE FROM friendships WHERE id = :fid AND addressee_id = :uid AND status = 'pending'"
            );
            $stmt->execute([':fid' => $requestId, ':uid' => $userId]);

            return $this->json([
                'ok'        => true,
                'message'   => 'Friend request declined.',
                'directory' => $this->buildDirectoryPayload($userId),
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not decline friend request.'], 500);
        }
    }

    /**
     * POST /api/people/:id/unfriend
     */
    public function unfriend(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $userId   = (int) auth()->id();
        $targetId = (int) $id;

        try {
            $pdo = Database::getInstance()->getPdo();
            $pdo->prepare(
                "DELETE FROM friendships
                  WHERE (requester_id = :me1 AND addressee_id = :other1)
                     OR (requester_id = :other2 AND addressee_id = :me2)"
            )->execute([
                ':me1'    => $userId,
                ':other1' => $targetId,
                ':other2' => $targetId,
                ':me2'    => $userId,
            ]);

            return $this->json([
                'ok'        => true,
                'message'   => 'Removed from your friends list.',
                'directory' => $this->buildDirectoryPayload($userId),
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not remove friend.'], 500);
        }
    }

    /**
     * POST /api/people/:id/block
     */
    public function block(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $userId   = (int) auth()->id();
        $targetId = (int) $id;

        if ($targetId <= 0 || $targetId === $userId) {
            return $this->json(['error' => 'Invalid user specified.'], 422);
        }

        try {
            $pdo = Database::getInstance()->getPdo();
            $settings = UserSettingsService::getForUser($userId);
            $blocked = $settings['blocked_user_ids'];
            if (!in_array($targetId, $blocked, true)) {
                $blocked[] = $targetId;
                UserSettingsService::savePartial($userId, ['blocked_user_ids' => $blocked]);
            }

            // Clear any friendship or pending request between the two users
            $pdo->prepare(
                "DELETE FROM friendships
                  WHERE (requester_id = :me1 AND addressee_id = :other1)
                     OR (requester_id = :other2 AND addressee_id = :me2)"
            )->execute([
                ':me1'    => $userId,
                ':other1' => $targetId,
                ':other2' => $targetId,
                ':me2'    => $userId,
            ]);

            return $this->json([
                'ok'        => true,
                'message'   => 'User blocked. You can manage blocked users anytime in Settings.',
                'directory' => $this->buildDirectoryPayload($userId),
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not block user.'], 500);
        }
    }

    // ── Direct Messenger Real-Time API ────────────────────────────────────────

    /**
     * GET /api/messages/contacts
     * Returns accepted friends with live online status, last message, and unread counts.
     */
    public function messagesContacts(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $userId = (int) auth()->id();
        $this->touchPresence($userId);

        try {
            $pdo = Database::getInstance()->getPdo();
            $settings = UserSettingsService::getForUser($userId);
            $blockedMap = array_flip($settings['blocked_user_ids']);

            $stmt = $pdo->prepare(
                "SELECT u.id, u.name, u.handle, u.avatar, u.last_seen_at,
                        CASE
                          WHEN u.last_seen_at IS NOT NULL
                           AND u.last_seen_at >= DATE_SUB(NOW(), INTERVAL 5 MINUTE)
                          THEN 1 ELSE 0
                        END AS is_online
                   FROM friendships f
                   JOIN users u ON u.id = CASE
                        WHEN f.requester_id = :me1 THEN f.addressee_id
                        ELSE f.requester_id
                   END
                  WHERE (f.requester_id = :me2 OR f.addressee_id = :me3)
                    AND f.status = 'accepted'
                  ORDER BY is_online DESC, u.name ASC"
            );
            $stmt->execute([':me1' => $userId, ':me2' => $userId, ':me3' => $userId]);
            $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            $contacts = [];
            $totalUnread = 0;

            foreach ($rows as $row) {
                $fid = (int) $row['id'];
                if ($fid === $userId || isset($blockedMap[$fid])) {
                    continue;
                }

                $lastStmt = $pdo->prepare(
                    "SELECT message, attachment_type, attachment_name, deleted_at, created_at
                       FROM direct_messages
                      WHERE (sender_id = :me1 AND receiver_id = :f1)
                         OR (sender_id = :f2 AND receiver_id = :me2)
                      ORDER BY id DESC
                      LIMIT 1"
                );
                $lastStmt->execute([':me1' => $userId, ':f1' => $fid, ':f2' => $fid, ':me2' => $userId]);
                $lastRow = $lastStmt->fetch(\PDO::FETCH_ASSOC);

                $lastPreview = '';
                if ($lastRow) {
                    if (!empty($lastRow['deleted_at'])) {
                        $lastPreview = 'Message deleted';
                    } elseif (trim((string) ($lastRow['message'] ?? '')) !== '') {
                        $lastPreview = (string) $lastRow['message'];
                    } elseif (!empty($lastRow['attachment_type'])) {
                        $lastPreview = match ((string) $lastRow['attachment_type']) {
                            'image' => 'Photo',
                            'video' => 'Video',
                            'audio' => 'Audio',
                            default => 'Document' . (!empty($lastRow['attachment_name']) ? ': ' . $lastRow['attachment_name'] : ''),
                        };
                    }
                }

                $unrStmt = $pdo->prepare(
                    "SELECT COUNT(*) FROM direct_messages WHERE sender_id = :f AND receiver_id = :me AND is_read = 0"
                );
                $unrStmt->execute([':f' => $fid, ':me' => $userId]);
                $unread = (int) $unrStmt->fetchColumn();
                $totalUnread += $unread;

                $isOnline = (bool) $row['is_online'];
                $contacts[] = [
                    'id'              => $fid,
                    'name'            => (string) $row['name'],
                    'handle'          => $this->cleanHandle($row['handle'] ?? null),
                    'initials'        => strtoupper(mb_substr((string) $row['name'], 0, 2)),
                    'avatar'          => $row['avatar'] ?: null,
                    'is_online'       => $isOnline,
                    'status_label'    => $this->presenceLabel($isOnline, $row['last_seen_at'] ?? null),
                    'last_message'    => $lastPreview,
                    'last_time'       => !empty($lastRow['created_at']) ? date('g:i A', strtotime((string) $lastRow['created_at'])) : '',
                    'unread_count'    => $unread,
                ];
            }

            return $this->json([
                'ok'           => true,
                'contacts'     => $contacts,
                'total_unread' => $totalUnread,
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not load messenger contacts.'], 500);
        }
    }

    /**
     * GET /api/messages/:id?since=...
     */
    public function conversation(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $userId   = (int) auth()->id();
        $friendId = (int) $id;
        $since    = max(0, (int) ($request->get('since') ?? 0));

        try {
            $pdo = Database::getInstance()->getPdo();
            if (!$this->areFriends($pdo, $userId, $friendId)) {
                return $this->json(['error' => 'You can only chat with people on your friends list.'], 403);
            }

            $uStmt = $pdo->prepare(
                "SELECT id, name, handle, avatar, last_seen_at,
                        CASE
                          WHEN last_seen_at IS NOT NULL
                           AND last_seen_at >= DATE_SUB(NOW(), INTERVAL 5 MINUTE)
                          THEN 1 ELSE 0
                        END AS is_online
                   FROM users WHERE id = :fid LIMIT 1"
            );
            $uStmt->execute([':fid' => $friendId]);
            $fRow = $uStmt->fetch(\PDO::FETCH_ASSOC);
            if (!$fRow) {
                return $this->json(['error' => 'Friend not found.'], 404);
            }

            $sql = "SELECT dm.id, dm.sender_id, dm.receiver_id, dm.message, dm.is_read, dm.read_at,
                           dm.reply_to_id, dm.attachment_url, dm.attachment_type, dm.attachment_name,
                           dm.share_type, dm.share_id, dm.edited_at, dm.deleted_at, dm.created_at
                      FROM direct_messages dm
                     WHERE ((dm.sender_id = :me1 AND dm.receiver_id = :f1)
                         OR (dm.sender_id = :f2 AND dm.receiver_id = :me2))"
                 . ($since > 0 ? " AND dm.id > :since" : "")
                 . " ORDER BY dm.id ASC LIMIT 120";

            $params = [':me1' => $userId, ':f1' => $friendId, ':f2' => $friendId, ':me2' => $userId];
            if ($since > 0) {
                $params[':since'] = $since;
            }

            $mStmt = $pdo->prepare($sql);
            $mStmt->execute($params);
            $rows = $mStmt->fetchAll(\PDO::FETCH_ASSOC);

            // Mark incoming unread messages from this friend as read (with timestamp for read receipts)
            $pdo->prepare(
                "UPDATE direct_messages SET is_read = 1, read_at = COALESCE(read_at, NOW())
                  WHERE sender_id = :f AND receiver_id = :me AND is_read = 0"
            )->execute([':f' => $friendId, ':me' => $userId]);

            // Check typing indicator ONLY from the OTHER person ($friendId typing to $userId)
            $isTyping     = false;
            $typingUserId = null;
            $typingName   = null;
            if ($friendId !== $userId) {
                try {
                    $tStmt = $pdo->prepare(
                        "SELECT u.id, u.name
                           FROM typing_states ts
                           JOIN users u ON u.id = ts.user_id
                          WHERE ts.user_id = :f
                            AND ts.scope = 'dm'
                            AND ts.target_id = :me
                            AND ts.user_id != :not_me
                            AND ts.updated_at >= DATE_SUB(NOW(), INTERVAL 6 SECOND)
                          LIMIT 1"
                    );
                    $tStmt->execute([':f' => $friendId, ':me' => $userId, ':not_me' => $userId]);
                    $tRow = $tStmt->fetch(\PDO::FETCH_ASSOC);
                    if ($tRow) {
                        $isTyping     = true;
                        $typingUserId = (int) $tRow['id'];
                        $typingName   = (string) $tRow['name'];
                    }
                } catch (\Throwable) {}
            }

            $msgIds = array_map(static fn (array $r): int => (int) $r['id'], $rows);
            $reactionsMap = MessageShareController::loadReactionsForMessages($pdo, 'direct_message_reactions', $msgIds, $userId);
            $replyMap = [];
            foreach ($rows as $r) {
                $replyMap[(int) $r['id']] = [
                    'id'      => (int) $r['id'],
                    'message' => !empty($r['deleted_at']) ? 'Message deleted' : (string) $r['message'],
                    'sent'    => (int) $r['sender_id'] === $userId,
                ];
            }

            $messages = array_map(function (array $r) use ($userId, $reactionsMap, $replyMap): array {
                $id = (int) $r['id'];
                $replyTo = null;
                if (!empty($r['reply_to_id']) && isset($replyMap[(int) $r['reply_to_id']])) {
                    $replyTo = $replyMap[(int) $r['reply_to_id']];
                }
                $shareCard = MessageShareController::resolveShareCard(
                    $r['share_type'] ?? null,
                    !empty($r['share_id']) ? (int) $r['share_id'] : null
                );
                return [
                    'id'              => $id,
                    'sender_id'       => (int) $r['sender_id'],
                    'sent'            => (int) $r['sender_id'] === $userId,
                    'message'         => !empty($r['deleted_at']) ? '' : (string) $r['message'],
                    'deleted'         => !empty($r['deleted_at']),
                    'edited'          => !empty($r['edited_at']),
                    'is_read'         => (bool) ($r['is_read'] ?? false),
                    'read_at'         => $r['read_at'] ?? null,
                    'reply_to'        => $replyTo,
                    'attachment_url'  => !empty($r['deleted_at']) ? null : ($r['attachment_url'] ?? null),
                    'attachment_type' => !empty($r['deleted_at']) ? null : ($r['attachment_type'] ?? null),
                    'attachment_name' => !empty($r['deleted_at']) ? null : ($r['attachment_name'] ?? null),
                    'share_card'      => $shareCard,
                    'reactions'       => $reactionsMap[$id] ?? [],
                    'time'            => date('g:i A', strtotime((string) $r['created_at'])),
                    'time_ago'        => $this->timeAgo((string) $r['created_at']),
                    'created_at'      => (string) $r['created_at'],
                ];
            }, $rows);

            $isOnline = (bool) $fRow['is_online'];
            return $this->json([
                'ok'               => true,
                'is_typing'        => $isTyping,
                'typing_user_id'   => $typingUserId,
                'typing_user_name' => $typingName,
                'friend'           => [
                    'id'           => (int) $fRow['id'],
                    'name'         => (string) $fRow['name'],
                    'handle'       => $this->cleanHandle($fRow['handle'] ?? null),
                    'initials'     => strtoupper(mb_substr((string) $fRow['name'], 0, 2)),
                    'avatar'       => $fRow['avatar'] ?: null,
                    'is_online'    => $isOnline,
                    'status_label' => $this->presenceLabel($isOnline, $fRow['last_seen_at'] ?? null),
                ],
                'messages' => $messages,
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not load conversation.'], 500);
        }
    }

    /**
     * POST /api/messages/:id
     */
    public function sendDirectMessage(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $userId         = (int) auth()->id();
        $friendId       = (int) $id;
        $text           = trim((string) ($request->post('message') ?? $request->json('message') ?? ''));
        $replyToId      = (int) ($request->post('reply_to_id') ?? $request->json('reply_to_id') ?? 0);
        $attachmentUrl  = trim((string) ($request->post('attachment_url') ?? $request->json('attachment_url') ?? ''));
        $attachmentType = trim((string) ($request->post('attachment_type') ?? $request->json('attachment_type') ?? ''));
        $attachmentName = trim((string) ($request->post('attachment_name') ?? $request->json('attachment_name') ?? ''));
        $shareType      = strtolower(trim((string) ($request->post('share_type') ?? $request->json('share_type') ?? '')));
        $shareId        = (int) ($request->post('share_id') ?? $request->json('share_id') ?? 0);

        if ($text === '' && $attachmentUrl === '' && ($shareType === '' || $shareId <= 0)) {
            return $this->json(['error' => 'Message cannot be empty.'], 422);
        }
        if (mb_strlen($text) > 1000) {
            return $this->json(['error' => 'Message too long (max 1000 chars).'], 422);
        }

        $this->touchPresence($userId);

        try {
            $db  = Database::getInstance();
            $pdo = $db->getPdo();

            if (!$this->areFriends($pdo, $userId, $friendId)) {
                return $this->json(['error' => 'You can only chat with people on your friends list.'], 403);
            }

            $createdAt = now();
            $newId = (int) $db->table('direct_messages')->insert([
                'sender_id'       => $userId,
                'receiver_id'     => $friendId,
                'message'         => $text,
                'reply_to_id'     => $replyToId > 0 ? $replyToId : null,
                'attachment_url'  => $attachmentUrl !== '' ? $attachmentUrl : null,
                'attachment_type' => $attachmentType !== '' ? $attachmentType : null,
                'attachment_name' => $attachmentName !== '' ? $attachmentName : null,
                'share_type'      => in_array($shareType, ['post', 'business', 'event', 'store'], true) ? $shareType : null,
                'share_id'        => ($shareType !== '' && $shareId > 0) ? $shareId : null,
                'is_read'         => 0,
                'created_at'      => $createdAt,
            ]);

            // Clear typing indicator on send
            try {
                $pdo->prepare("DELETE FROM typing_states WHERE user_id = :u AND scope = 'dm' AND target_id = :t")
                    ->execute([':u' => $userId, ':t' => $friendId]);
            } catch (\Throwable) {}

            $shareCard = MessageShareController::resolveShareCard(
                in_array($shareType, ['post', 'business', 'event', 'store'], true) ? $shareType : null,
                $shareId > 0 ? $shareId : null
            );

            return $this->json([
                'ok'      => true,
                'message' => [
                    'id'              => $newId,
                    'sender_id'       => $userId,
                    'sent'            => true,
                    'message'         => $text,
                    'deleted'         => false,
                    'edited'          => false,
                    'is_read'         => false,
                    'read_at'         => null,
                    'reply_to'        => null,
                    'attachment_url'  => $attachmentUrl !== '' ? $attachmentUrl : null,
                    'attachment_type' => $attachmentType !== '' ? $attachmentType : null,
                    'attachment_name' => $attachmentName !== '' ? $attachmentName : null,
                    'share_card'      => $shareCard,
                    'reactions'       => [],
                    'time'            => date('g:i A', strtotime($createdAt)),
                    'time_ago'        => 'Just now',
                    'created_at'      => $createdAt,
                ],
            ], 201);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not send message.'], 500);
        }
    }

    /**
     * Static helper for layouts/main.php sidebar badge.
     */
    public static function pendingRequestsCountForUser(int $userId): int
    {
        if ($userId <= 0) {
            return 0;
        }

        try {
            $pdo  = Database::getInstance()->getPdo();
            $stmt = $pdo->prepare(
                "SELECT COUNT(*) FROM friendships WHERE addressee_id = :uid AND status = 'pending'"
            );
            $stmt->execute([':uid' => $userId]);
            return (int) $stmt->fetchColumn();
        } catch (\Throwable) {
            return 0;
        }
    }

    // ── Internal Directory Builder ───────────────────────────────────────────

    private function buildDirectoryPayload(int $userId, string $q = ''): array
    {
        try {
            $pdo = Database::getInstance()->getPdo();
            $settings = UserSettingsService::getForUser($userId);
            $blockedMap = array_flip($settings['blocked_user_ids']);

            // 1. Accepted friend adjacency list across users (to compute mutual friends)
            $friendMap = [];
            $fStmt = $pdo->query("SELECT requester_id, addressee_id FROM friendships WHERE status = 'accepted'");
            foreach ($fStmt->fetchAll(\PDO::FETCH_ASSOC) as $fr) {
                $a = (int) $fr['requester_id'];
                $b = (int) $fr['addressee_id'];
                $friendMap[$a][$b] = true;
                $friendMap[$b][$a] = true;
            }
            $myFriends = $friendMap[$userId] ?? [];

            // 2. Pending requests involving current user
            $outgoingPending = [];
            $incomingPending = [];
            $pStmt = $pdo->prepare(
                "SELECT id, requester_id, addressee_id, created_at
                   FROM friendships
                  WHERE status = 'pending' AND (requester_id = :uid1 OR addressee_id = :uid2)"
            );
            $pStmt->execute([':uid1' => $userId, ':uid2' => $userId]);
            foreach ($pStmt->fetchAll(\PDO::FETCH_ASSOC) as $pr) {
                $reqId = (int) $pr['requester_id'];
                $addId = (int) $pr['addressee_id'];
                if ($reqId === $userId) {
                    $outgoingPending[$addId] = (int) $pr['id'];
                } else {
                    $incomingPending[$reqId] = [
                        'id'         => (int) $pr['id'],
                        'created_at' => (string) $pr['created_at'],
                    ];
                }
            }

            // 3. Load all registered users (including current user, tagged is_self)
            $uStmt = $pdo->prepare(
                "SELECT id, name, handle, avatar, bio, location, lga, is_verified, last_seen_at,
                        (id = :self_uid) AS is_self,
                        CASE
                          WHEN id = :self_uid2 OR (last_seen_at IS NOT NULL AND last_seen_at >= DATE_SUB(NOW(), INTERVAL 5 MINUTE))
                          THEN 1 ELSE 0
                        END AS is_online
                   FROM users
                  ORDER BY is_self DESC, is_online DESC, name ASC"
            );
            $uStmt->execute([':self_uid' => $userId, ':self_uid2' => $userId]);
            $rows = $uStmt->fetchAll(\PDO::FETCH_ASSOC);

            $nameById = [];
            foreach ($rows as $r) {
                $nameById[(int) $r['id']] = (string) $r['name'];
            }

            $mayKnow  = [];
            $discover = [];
            $friends  = [];
            $requests = [];
            $qLower   = mb_strtolower(ltrim($q, '@'));

            foreach ($rows as $r) {
                $uid    = (int) $r['id'];
                $isSelf = ($uid === $userId);
                if (!$isSelf && isset($blockedMap[$uid])) {
                    continue;
                }

                $uObj        = User::hydrate($r);
                $cleanHandle = $this->cleanHandle($r['handle'] ?? null);
                $isFriend    = !$isSelf && isset($myFriends[$uid]);

                $relation  = 'none';
                $requestId = null;
                $reqAgo    = null;
                if ($isSelf) {
                    $relation = 'self';
                } elseif ($isFriend) {
                    $relation = 'friend';
                } elseif (isset($incomingPending[$uid])) {
                    $relation  = 'incoming_pending';
                    $requestId = $incomingPending[$uid]['id'];
                    $reqAgo    = $this->timeAgo($incomingPending[$uid]['created_at']);
                } elseif (isset($outgoingPending[$uid])) {
                    $relation  = 'outgoing_pending';
                    $requestId = $outgoingPending[$uid];
                }

                // Mutual friends between current user and this candidate
                $mutualIds   = [];
                $mutualNames = [];
                if (!$isSelf) {
                    $theirFriends = $friendMap[$uid] ?? [];
                    foreach ($myFriends as $fid => $_) {
                        if ($fid !== $uid && isset($theirFriends[$fid])) {
                            $mutualIds[] = $fid;
                        }
                    }
                    $mutualNames = array_values(array_filter(array_map(
                        fn (int $fid) => $nameById[$fid] ?? null,
                        array_slice($mutualIds, 0, 2)
                    )));
                }

                $isOnline = (bool) $r['is_online'];
                $item = [
                    'id'              => $uid,
                    'is_self'         => $isSelf,
                    'is_verified'     => (bool) ($r['is_verified'] ?? false),
                    'name'            => (string) $r['name'],
                    'handle'          => $cleanHandle,
                    'initials'        => strtoupper(mb_substr((string) $r['name'], 0, 2)),
                    'avatar'          => $r['avatar'] ?: null,
                    'bio'             => $r['bio'] ?: null,
                    'community_label' => $uObj->communityLabel(),
                    'is_online'       => $isOnline,
                    'status_label'    => $isSelf ? 'Online' : $this->presenceLabel($isOnline, $r['last_seen_at'] ?? null),
                    'relation'        => $relation,
                    'request_id'      => $requestId,
                    'requested_ago'   => $reqAgo,
                    'mutual_count'    => count($mutualIds),
                    'mutual_names'    => $mutualNames,
                ];

                if ($isFriend) {
                    $friends[] = $item;
                }
                if ($relation === 'incoming_pending') {
                    $requests[] = $item;
                }

                // Search filter applies to Discover & People You May Know
                if ($qLower !== '') {
                    $nameMatch   = str_contains(mb_strtolower($item['name']), $qLower);
                    $handleMatch = $cleanHandle !== null && str_contains(mb_strtolower($cleanHandle), $qLower);
                    if (!$nameMatch && !$handleMatch) {
                        continue;
                    }
                }

                if (!$isSelf && !$isFriend && count($mutualIds) > 0) {
                    $mayKnow[] = $item;
                } else {
                    $discover[] = $item;
                }
            }

            // Sort People You May Know by highest mutual count first
            usort($mayKnow, fn (array $a, array $b) => ($b['mutual_count'] <=> $a['mutual_count']) ?: strcmp($a['name'], $b['name']));

            return [
                'may_know' => $mayKnow,
                'discover' => $discover,
                'friends'  => $friends,
                'requests' => $requests,
                'counts'   => [
                    'may_know' => count($mayKnow),
                    'discover' => count($mayKnow) + count($discover),
                    'friends'  => count($friends),
                    'requests' => count($requests),
                ],
            ];
        } catch (\Throwable $e) {
            error_log('PeopleController::buildDirectoryPayload error: ' . $e->getMessage());
            return [
                'may_know' => [],
                'discover' => [],
                'friends'  => [],
                'requests' => [],
                'counts'   => ['may_know' => 0, 'discover' => 0, 'friends' => 0, 'requests' => 0],
            ];
        }
    }

    private function areFriends(\PDO $pdo, int $userA, int $userB): bool
    {
        if ($userA <= 0 || $userB <= 0 || $userA === $userB) {
            return false;
        }
        $stmt = $pdo->prepare(
            "SELECT 1 FROM friendships
              WHERE ((requester_id = :a1 AND addressee_id = :b1)
                 OR  (requester_id = :b2 AND addressee_id = :a2))
                AND status = 'accepted'
              LIMIT 1"
        );
        $stmt->execute([':a1' => $userA, ':b1' => $userB, ':b2' => $userB, ':a2' => $userA]);
        return (bool) $stmt->fetchColumn();
    }

    private function touchPresence(int $userId): void
    {
        if ($userId <= 0) {
            return;
        }
        try {
            Database::getInstance()
                ->table('users')
                ->where('id', $userId)
                ->update(['last_seen_at' => now()]);
        } catch (\Throwable) {
            // ignore
        }
    }

    private function cleanHandle(?string $handle): ?string
    {
        if ($handle === null) {
            return null;
        }
        $clean = ltrim(trim($handle), '@');
        return $clean !== '' ? $clean : null;
    }

    private function presenceLabel(bool $isOnline, ?string $lastSeenAt): string
    {
        if ($isOnline) {
            return 'Online';
        }
        if (empty($lastSeenAt)) {
            return 'Offline';
        }
        return 'Active ' . $this->timeAgo($lastSeenAt);
    }

    private function timeAgo(string $datetime): string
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
            return floor($diff / 60) . 'm ago';
        }
        if ($diff < 86400) {
            return floor($diff / 3600) . 'h ago';
        }
        return date('M j', $ts);
    }
}
