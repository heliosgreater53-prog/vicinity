<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Community;
use App\Models\Post;
use App\Models\SavedItem;
use App\Services\LeaderboardService;
use App\Services\PollService;
use App\Services\UserSettingsService;
use Core\Controller;
use Core\Database;
use Core\Request;
use Core\Response;

class CommunityController extends Controller
{
    private const ALLOWED_MIME = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    private const MAX_SIZE     = 5 * 1024 * 1024;
    private const UPLOAD_DIR   = 'uploads/communities';

    public function index(Request $request): Response
    {
        $communities             = [];
        $communityPosts          = [];
        $joinedCommunityIds      = [];
        $pendingInvitationsCount = 0;
        $userId                  = (int) (auth()->id() ?? 0);

        try {
            $communities = Community::hydrateAll(Community::query()->latest()->get());
        } catch (\Throwable $e) {
            // graceful fallback
        }

        if ($userId > 0) {
            try {
                $pdo  = Database::getInstance()->getPdo();
                $stmt = $pdo->prepare(
                    "SELECT community_id FROM community_members WHERE user_id = :uid"
                );
                $stmt->execute([':uid' => $userId]);
                $joinedCommunityIds = array_map('intval', $stmt->fetchAll(\PDO::FETCH_COLUMN));

                if (!empty($joinedCommunityIds)) {
                    $cPh = implode(',', array_fill(0, count($joinedCommunityIds), '?'));
                    $gpStmt = $pdo->prepare(
                        "SELECT * FROM posts
                          WHERE feed = 'group'
                            AND deleted_at IS NULL
                            AND community_id IN ({$cPh})
                          ORDER BY (boosted_until IS NOT NULL AND boosted_until > NOW()) DESC,
                                   created_at DESC, id DESC
                          LIMIT 50"
                    );
                    $gpStmt->execute($joinedCommunityIds);
                    $communityPosts = Post::hydrateAll($gpStmt->fetchAll(\PDO::FETCH_ASSOC));

                    $userSettings  = UserSettingsService::getForUser($userId);
                    $blockedIds    = array_flip($userSettings['blocked_user_ids'] ?? []);
                    $mutedKeywords = $userSettings['muted_keywords'] ?? [];
                    if (!empty($blockedIds) || !empty($mutedKeywords)) {
                        $communityPosts = array_values(array_filter($communityPosts, function (Post $post) use ($blockedIds, $mutedKeywords): bool {
                            if (isset($blockedIds[(int) ($post->user_id ?? 0)])) {
                                return false;
                            }
                            $content = (string) ($post->content ?? '');
                            foreach ($mutedKeywords as $kw) {
                                if ($kw !== '' && stripos($content, $kw) !== false) {
                                    return false;
                                }
                            }
                            return true;
                        }));
                    }
                }

                $invStmt = $pdo->prepare(
                    "SELECT COUNT(*) FROM community_invitations WHERE invitee_id = :uid AND status = 'pending'"
                );
                $invStmt->execute([':uid' => $userId]);
                $pendingInvitationsCount = (int) $invStmt->fetchColumn();
            } catch (\Throwable $e) {
                // graceful fallback
            }
        }

        $savedPostIds = SavedItem::savedIdsForUser($userId, 'post');
        $postIds      = array_map(static fn (Post $p): int => (int) $p->id, $communityPosts);
        $pollsByPost  = PollService::forPosts($postIds, $userId);
        $postMeta     = [];

        if ($userId > 0 && !empty($postIds)) {
            try {
                $pdo = Database::getInstance()->getPdo();
                $ph  = implode(',', array_fill(0, count($postIds), '?'));

                $rStmt = $pdo->prepare("SELECT post_id, reaction FROM post_reactions WHERE user_id = ? AND post_id IN ({$ph})");
                $rStmt->execute(array_merge([$userId], $postIds));
                $reactions = [];
                foreach ($rStmt->fetchAll(\PDO::FETCH_ASSOC) as $r) {
                    $reactions[(int) $r['post_id']] = (string) $r['reaction'];
                }

                $pStmt = $pdo->prepare("SELECT post_id FROM post_pins WHERE user_id = ? AND post_id IN ({$ph})");
                $pStmt->execute(array_merge([$userId], $postIds));
                $pinnedSet = array_flip(array_map('intval', $pStmt->fetchAll(\PDO::FETCH_COLUMN)));

                $repStmt = $pdo->prepare("SELECT post_id FROM post_reports WHERE user_id = ? AND post_id IN ({$ph})");
                $repStmt->execute(array_merge([$userId], $postIds));
                $reportedSet = array_flip(array_map('intval', $repStmt->fetchAll(\PDO::FETCH_COLUMN)));

                foreach ($postIds as $pid) {
                    $postMeta[$pid] = [
                        'reaction' => $reactions[$pid] ?? null,
                        'pinned'   => isset($pinnedSet[$pid]),
                        'reported' => isset($reportedSet[$pid]),
                        'saved'    => isset($savedPostIds[$pid]),
                    ];
                }

                if (!empty($pinnedSet)) {
                    usort($communityPosts, static function (Post $a, Post $b) use ($pinnedSet): int {
                        $pa = isset($pinnedSet[(int) $a->id]) ? 1 : 0;
                        $pb = isset($pinnedSet[(int) $b->id]) ? 1 : 0;
                        if ($pa !== $pb) {
                            return $pb <=> $pa;
                        }
                        return strcmp((string) ($b->created_at ?? ''), (string) ($a->created_at ?? ''));
                    });
                }
            } catch (\Throwable) {
                // graceful fallback
            }
        }

        return $this->view('community.index', [
            'title'                   => 'Neighborhood Communities – Vicinity',
            'communities'             => $communities,
            'communityPosts'          => $communityPosts,
            'postMeta'                => $postMeta,
            'pollsByPost'             => $pollsByPost,
            'topNeighbors'            => LeaderboardService::topNeighborsThisWeek(5),
            'joinedCommunityIds'      => $joinedCommunityIds,
            'myGroupsCount'           => count($joinedCommunityIds),
            'pendingInvitationsCount' => $pendingInvitationsCount,
            'savedPostIds'            => $savedPostIds,
        ]);
    }

    public function create(): Response
    {
        return $this->view('community.create', [
            'title' => 'Create a Community – Vicinity',
        ]);
    }

    public function store(Request $request): Response
    {
        $errors = $this->validate([
            'name'        => 'required|min:3|max:150',
            'category'    => 'required',
            'description' => 'required',
        ]);

        if (!empty($errors)) {
            session()->flash('errors', $errors);
            session()->flash('_old_name', $request->post('name'));
            session()->flash('_old_category', $request->post('category'));
            session()->flash('_old_description', $request->post('description'));
            return $this->back();
        }

        $userId = (int) (auth()->id() ?? 1);
        $uploadedBanner = $this->handleUpload('cover_image', $userId);
        $bannerUrl      = trim((string) ($request->post('banner') ?? ''));
        $banner         = $uploadedBanner ?: ($bannerUrl !== '' ? $bannerUrl : null);

        try {
            $community = Community::create([
                'user_id'       => $userId,
                'name'          => $request->post('name'),
                'category'      => $request->post('category'),
                'description'   => $request->post('description'),
                'privacy'       => $request->post('privacy') === 'private' ? 'private' : 'public',
                'banner'        => $banner,
                'members_count' => 1,
            ]);
            session()->flash('success', 'Community group created successfully!');

            // Auto-add the creator as admin member
            try {
                Database::getInstance()->table('community_members')->insert([
                    'community_id' => (int) $community->id,
                    'user_id'      => $userId,
                    'role'         => 'admin',
                    'joined_at'    => now(),
                ]);
            } catch (\Throwable) { /* ignore if already exists */ }
        } catch (\Throwable $e) {
            session()->flash('error', 'Failed to create community group. Please try again.');
            return $this->back();
        }

        return $this->redirect('/community');
    }

    private function handleUpload(string $field, int $userId): ?string
    {
        if (!isset($_FILES[$field]) || ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $file = $_FILES[$field];
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return null;
        }

        if (($file['size'] ?? 0) > self::MAX_SIZE) {
            session()->flash('error', 'Cover image is too large. Maximum size is 5 MB.');
            return null;
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = $finfo ? finfo_file($finfo, $file['tmp_name']) : null;
        if ($finfo) {
            finfo_close($finfo);
        }

        if (!$mime || !in_array($mime, self::ALLOWED_MIME, true)) {
            session()->flash('error', 'Cover image must be a JPG, PNG, GIF, or WebP file.');
            return null;
        }

        $ext = match ($mime) {
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/gif'  => 'gif',
            'image/webp' => 'webp',
            default      => 'jpg',
        };

        $filename   = 'community_' . $userId . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $uploadRoot = dirname(__DIR__, 2) . '/public/' . self::UPLOAD_DIR;
        if (!is_dir($uploadRoot)) {
            mkdir($uploadRoot, 0755, true);
        }

        $destPath = $uploadRoot . '/' . $filename;
        if (!move_uploaded_file($file['tmp_name'], $destPath)) {
            return null;
        }

        return '/' . self::UPLOAD_DIR . '/' . $filename;
    }
}
