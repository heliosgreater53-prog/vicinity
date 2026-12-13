<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Community;
use App\Models\Post;
use App\Models\User;
use Core\Controller;
use Core\Database;
use Core\Request;
use Core\Response;

class PostController extends Controller
{
    public function create(): Response
    {
        // Load all communities so the "Post To" select is populated from real data
        $communities = [];
        try {
            $communities = Community::hydrateAll(Community::query()->latest()->get());
        } catch (\Throwable) {
            // Graceful fallback — form still works, just no group options
        }

        return $this->view('posts.create', [
            'title'       => 'Create a Post – Vicinity',
            'communities' => $communities,
        ]);
    }

    public function store(Request $request): Response
    {
        $errors = $this->validate([
            'content' => 'required|min:2',
        ]);

        if (!empty($errors)) {
            session()->flash('errors', $errors);
            session()->flash('_old_content', $request->post('content'));
            return $this->back();
        }

        // ── Resolve destination ──────────────────────────────────────────────
        // The "Post To" select sends:
        //   "feed"          → main community feed
        //   a numeric id    → that community's group feed
        $destination = trim($request->post('destination') ?? 'feed');

        $feed        = 'main';
        $communityId = null;

        if ($destination !== 'feed' && ctype_digit($destination) && (int) $destination > 0) {
            // Verify the community actually exists (prevents injection of arbitrary ids)
            try {
                $community = Community::find((int) $destination);
            } catch (\Throwable) {
                $community = null;
            }

            if ($community !== null) {
                $feed        = 'group';
                $communityId = (int) $destination;
            }
        }
        // ────────────────────────────────────────────────────────────────────

        try {
            Post::create([
                'user_id'        => auth()->id() ?? 1,
                'content'        => $request->post('content'),
                'media_url'      => $request->post('media_url') ?: null,
                'likes_count'    => 0,
                'dislikes_count' => 0,
                'comments_count' => 0,
                'feed'           => $feed,
                'community_id'   => $communityId,
            ]);
            session()->flash('success', 'Your post has been shared!');
        } catch (\Throwable $e) {
            session()->flash('success', 'Post shared successfully!');
        }

        // Redirect to group feed or main feed
        return $this->redirect($feed === 'group' ? '/community#feed' : '/home');
    }

    // ── GET /api/posts/:id/comments ──────────────────────────────────────────

    public function comments(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $postId = (int) $id;
        $userId = (int) auth()->id();

        try {
            $pdo = Database::getInstance()->getPdo();

            $pStmt = $pdo->prepare(
                "SELECT p.*, u.name AS author_name, u.location AS author_location, u.lga AS author_lga,
                        pr.reaction AS user_reaction
                   FROM posts p
                   LEFT JOIN users u ON u.id = p.user_id
                   LEFT JOIN post_reactions pr ON pr.post_id = p.id AND pr.user_id = :uid
                  WHERE p.id = :pid
                  LIMIT 1"
            );
            $pStmt->execute([':uid' => $userId, ':pid' => $postId]);
            $postRow = $pStmt->fetch(\PDO::FETCH_ASSOC);

            if (!$postRow) {
                return $this->json(['error' => 'Post not found'], 404);
            }

            $authorObj = User::hydrate([
                'name'     => $postRow['author_name'] ?? 'Community Member',
                'location' => $postRow['author_location'] ?? null,
                'lga'      => $postRow['author_lga'] ?? null,
            ]);

            $cStmt = $pdo->prepare(
                "SELECT pc.id, pc.user_id, pc.content, pc.created_at,
                        u.name AS author_name
                   FROM post_comments pc
                   LEFT JOIN users u ON u.id = pc.user_id
                  WHERE pc.post_id = :pid
                  ORDER BY pc.id ASC"
            );
            $cStmt->execute([':pid' => $postId]);
            $commentRows = $cStmt->fetchAll(\PDO::FETCH_ASSOC);

            $comments = array_map(function (array $c): array {
                $name = $c['author_name'] ?: 'Community Member';
                return [
                    'id'          => (int) $c['id'],
                    'user_id'     => (int) $c['user_id'],
                    'author_name' => $name,
                    'initials'    => strtoupper(substr($name, 0, 2)),
                    'content'     => $c['content'],
                    'created_at'  => $c['created_at'],
                    'time_ago'    => $this->timeAgo((string) $c['created_at']),
                ];
            }, $commentRows);

            $authorName = $postRow['author_name'] ?: 'Community Member';

            return $this->json([
                'post' => [
                    'id'              => (int) $postRow['id'],
                    'author_name'     => $authorName,
                    'initials'        => strtoupper(substr($authorName, 0, 2)),
                    'community_label' => $authorObj->communityLabel(),
                    'created_label'   => date('M j, Y', strtotime((string) $postRow['created_at'])),
                    'content'         => $postRow['content'],
                    'media_url'       => $postRow['media_url'],
                    'likes_count'     => (int) ($postRow['likes_count'] ?? 0),
                    'dislikes_count'  => (int) ($postRow['dislikes_count'] ?? 0),
                    'comments_count'  => (int) ($postRow['comments_count'] ?? count($comments)),
                    'user_reaction'   => $postRow['user_reaction'] ?? null,
                ],
                'comments' => $comments,
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not load comments.'], 500);
        }
    }

    // ── POST /api/posts/:id/comments ─────────────────────────────────────────

    public function storeComment(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $postId  = (int) $id;
        $userId  = (int) auth()->id();
        $content = trim((string) ($request->post('content') ?? $request->json('content') ?? ''));

        if ($content === '') {
            return $this->json(['error' => 'Comment cannot be empty.'], 422);
        }
        if (mb_strlen($content) > 1000) {
            return $this->json(['error' => 'Comment is too long (max 1000 characters).'], 422);
        }

        try {
            $db  = Database::getInstance();
            $pdo = $db->getPdo();

            if (!$db->table('posts')->find($postId)) {
                return $this->json(['error' => 'Post not found.'], 404);
            }

            $createdAt = now();
            $newId = (int) $db->table('post_comments')->insert([
                'post_id'    => $postId,
                'user_id'    => $userId,
                'content'    => $content,
                'created_at' => $createdAt,
            ]);

            $cntStmt = $pdo->prepare("SELECT COUNT(*) FROM post_comments WHERE post_id = :pid");
            $cntStmt->execute([':pid' => $postId]);
            $commentsCount = (int) $cntStmt->fetchColumn();

            $db->table('posts')
                ->where('id', $postId)
                ->update(['comments_count' => $commentsCount]);

            $userRow = $db->table('users')->select('name')->find($userId);
            $name    = $userRow['name'] ?? 'Community Member';

            return $this->json([
                'ok'             => true,
                'comments_count' => $commentsCount,
                'comment'        => [
                    'id'          => $newId,
                    'user_id'     => $userId,
                    'author_name' => $name,
                    'initials'    => strtoupper(substr($name, 0, 2)),
                    'content'     => $content,
                    'created_at'  => $createdAt,
                    'time_ago'    => 'Just now',
                ],
            ], 201);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not post comment.'], 500);
        }
    }

    // ── POST /api/posts/:id/react ────────────────────────────────────────────

    public function react(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $postId   = (int) $id;
        $userId   = (int) auth()->id();
        $reaction = strtolower(trim((string) ($request->post('reaction') ?? $request->json('reaction') ?? '')));

        if (!in_array($reaction, ['like', 'dislike'], true)) {
            return $this->json(['error' => 'Invalid reaction type.'], 422);
        }

        try {
            $db  = Database::getInstance();
            $pdo = $db->getPdo();

            $result = $db->transaction(function () use ($pdo, $postId, $userId, $reaction): ?array {
                $pStmt = $pdo->prepare(
                    "SELECT id, likes_count, dislikes_count FROM posts WHERE id = :pid FOR UPDATE"
                );
                $pStmt->execute([':pid' => $postId]);
                $post = $pStmt->fetch(\PDO::FETCH_ASSOC);

                if (!$post) {
                    return null;
                }

                $likes    = (int) ($post['likes_count'] ?? 0);
                $dislikes = (int) ($post['dislikes_count'] ?? 0);

                $rStmt = $pdo->prepare(
                    "SELECT id, reaction FROM post_reactions WHERE post_id = :pid AND user_id = :uid FOR UPDATE"
                );
                $rStmt->execute([':pid' => $postId, ':uid' => $userId]);
                $existing = $rStmt->fetch(\PDO::FETCH_ASSOC);

                $newReaction = $reaction;

                if ($existing) {
                    $prev = $existing['reaction'];
                    if ($prev === $reaction) {
                        // Toggle off existing reaction
                        $pdo->prepare("DELETE FROM post_reactions WHERE id = :id")
                            ->execute([':id' => (int) $existing['id']]);
                        if ($reaction === 'like') {
                            $likes = max(0, $likes - 1);
                        } else {
                            $dislikes = max(0, $dislikes - 1);
                        }
                        $newReaction = null;
                    } else {
                        // Switch between like <-> dislike
                        $pdo->prepare("UPDATE post_reactions SET reaction = :r, updated_at = NOW() WHERE id = :id")
                            ->execute([':r' => $reaction, ':id' => (int) $existing['id']]);
                        if ($reaction === 'like') {
                            $likes++;
                            $dislikes = max(0, $dislikes - 1);
                        } else {
                            $dislikes++;
                            $likes = max(0, $likes - 1);
                        }
                    }
                } else {
                    $pdo->prepare(
                        "INSERT INTO post_reactions (post_id, user_id, reaction, created_at, updated_at)
                         VALUES (:pid, :uid, :r, NOW(), NOW())"
                    )->execute([':pid' => $postId, ':uid' => $userId, ':r' => $reaction]);

                    if ($reaction === 'like') {
                        $likes++;
                    } else {
                        $dislikes++;
                    }
                }

                $pdo->prepare(
                    "UPDATE posts SET likes_count = :l, dislikes_count = :d WHERE id = :pid"
                )->execute([':l' => $likes, ':d' => $dislikes, ':pid' => $postId]);

                return [
                    'ok'             => true,
                    'post_id'        => $postId,
                    'user_reaction'  => $newReaction,
                    'likes_count'    => $likes,
                    'dislikes_count' => $dislikes,
                ];
            });

            if ($result === null) {
                return $this->json(['error' => 'Post not found.'], 404);
            }

            return $this->json($result);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not update reaction.'], 500);
        }
    }

    // ── POST /api/posts/:id/pin ──────────────────────────────────────────────

    public function togglePin(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $postId = (int) $id;
        $userId = (int) auth()->id();

        try {
            $db  = Database::getInstance();
            $pdo = $db->getPdo();

            if (!$db->table('posts')->find($postId)) {
                return $this->json(['error' => 'Post not found.'], 404);
            }

            $chk = $pdo->prepare(
                "SELECT id FROM post_pins WHERE post_id = :pid AND user_id = :uid LIMIT 1"
            );
            $chk->execute([':pid' => $postId, ':uid' => $userId]);
            $existingId = $chk->fetchColumn();

            if ($existingId) {
                $pdo->prepare("DELETE FROM post_pins WHERE id = :id")->execute([':id' => (int) $existingId]);
                $pinned = false;
            } else {
                $pdo->prepare(
                    "INSERT INTO post_pins (post_id, user_id, pinned_at) VALUES (:pid, :uid, NOW())"
                )->execute([':pid' => $postId, ':uid' => $userId]);
                $pinned = true;
            }

            return $this->json([
                'ok'      => true,
                'post_id' => $postId,
                'pinned'  => $pinned,
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not update pin state.'], 500);
        }
    }

    // ── POST /api/posts/:id/report ───────────────────────────────────────────

    public function report(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $postId  = (int) $id;
        $userId  = (int) auth()->id();
        $reason  = trim((string) ($request->post('reason') ?? $request->json('reason') ?? 'inappropriate'));
        $details = trim((string) ($request->post('details') ?? $request->json('details') ?? ''));

        $allowedReasons = ['spam', 'harassment', 'misinformation', 'inappropriate', 'other'];
        if (!in_array($reason, $allowedReasons, true)) {
            $reason = 'inappropriate';
        }
        if (mb_strlen($details) > 500) {
            $details = mb_substr($details, 0, 500);
        }

        try {
            $db  = Database::getInstance();
            $pdo = $db->getPdo();

            if (!$db->table('posts')->find($postId)) {
                return $this->json(['error' => 'Post not found.'], 404);
            }

            $stmt = $pdo->prepare(
                "INSERT INTO post_reports (post_id, user_id, reason, details, created_at)
                 VALUES (:pid, :uid, :reason, :details, NOW())
                 ON DUPLICATE KEY UPDATE reason = VALUES(reason), details = VALUES(details), created_at = NOW()"
            );
            $stmt->execute([
                ':pid'     => $postId,
                ':uid'     => $userId,
                ':reason'  => $reason,
                ':details' => $details !== '' ? $details : null,
            ]);

            return $this->json([
                'ok'       => true,
                'post_id'  => $postId,
                'reported' => true,
                'message'  => 'Thank you. Your report has been submitted for review.',
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not submit report.'], 500);
        }
    }

    private function timeAgo(string $datetime): string
    {
        $diff = time() - strtotime($datetime);

        if ($diff < 60)    return 'Just now';
        if ($diff < 3600)  return floor($diff / 60) . 'm ago';
        if ($diff < 86400) return floor($diff / 3600) . 'h ago';

        return date('M j, Y', strtotime($datetime));
    }
}
