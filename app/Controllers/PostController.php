<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Community;
use App\Models\Post;
use App\Models\User;
use App\Services\NotificationService;
use App\Services\PollService;
use Core\Controller;
use Core\Database;
use Core\Request;
use Core\Response;

class PostController extends Controller
{
    private const ALLOWED_IMAGE_MIME = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    private const ALLOWED_VIDEO_MIME = [
        'video/mp4',
        'video/webm',
        'video/ogg',
        'video/quicktime',
        'video/x-msvideo',
        'video/x-matroska',
    ];
    private const ALLOWED_DOC_MIME = [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'text/plain',
        'application/zip',
        'application/octet-stream', // some DOCX/DOC probes on Windows return zip/octet-stream; checked alongside ext
    ];

    private const MAX_IMAGE_SIZE = 6 * 1024 * 1024;   // 6 MB
    private const MAX_VIDEO_SIZE = 50 * 1024 * 1024;  // 50 MB
    private const MAX_DOC_SIZE   = 10 * 1024 * 1024;  // 10 MB

    private const MEDIA_UPLOAD_DIR = 'uploads/posts';

    public function create(Request $request): Response
    {
        $userId      = (int) (auth()->id() ?? 0);
        $communities = [];
        try {
            $communities = Community::forUser($userId);
        } catch (\Throwable) {
            // Graceful fallback
        }

        $selectedDestination = trim((string) ($request->get('destination') ?? 'feed'));
        if ($selectedDestination !== 'feed') {
            $allowedIds = array_map(static fn(Community $c): string => (string) $c->id, $communities);
            if (!in_array($selectedDestination, $allowedIds, true)) {
                $selectedDestination = 'feed';
            }
        }

        return $this->view('posts.create', [
            'title'               => 'Create a Post – Vicinity',
            'communities'         => $communities,
            'selectedDestination' => $selectedDestination,
        ]);
    }

    /**
     * POST /api/posts/upload-media?kind=image|video|document
     * Supports fast chunked multipart FormData (`chunk_b64`, `chunk_index`, `total_chunks`, `upload_id`)
     * as well as single-request FormData/JSON payloads. Avoids broken upload_tmp_dir & mod_fcgid pipe hangs.
     */
    public function uploadMedia(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $userId = (int) auth()->id();

        // Release PHP session file lock immediately so concurrent pollers or subsequent chunks never stall
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }

        $kind = strtolower(trim((string) ($request->post('kind') ?? $request->get('kind') ?? $request->header('X-File-Kind') ?? 'image')));
        if (!in_array($kind, ['image', 'video', 'document'], true)) {
            return $this->json(['error' => 'Unsupported attachment kind.'], 422);
        }

        $origName = trim((string) ($request->post('filename') ?? $request->header('X-File-Name') ?? $request->get('filename') ?? ''));
        $origName = rawurldecode($origName);
        $baseName = basename(str_replace('\\', '/', $origName));
        if ($baseName === '' || $baseName === '.' || $baseName === '..') {
            $baseName = $kind . '_attachment';
        }
        $clientExt = strtolower(pathinfo($baseName, PATHINFO_EXTENSION));

        $maxSize = match ($kind) {
            'video'    => self::MAX_VIDEO_SIZE,
            'document' => self::MAX_DOC_SIZE,
            default    => self::MAX_IMAGE_SIZE,
        };

        $uploadRoot = dirname(__DIR__, 2) . '/public/' . self::MEDIA_UPLOAD_DIR;
        if (!is_dir($uploadRoot)) {
            mkdir($uploadRoot, 0755, true);
        }

        // ── Mode A: Chunked FormData upload ──────────────────────────────────
        $uploadId    = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) ($request->post('upload_id') ?? '')) ?? '';
        $chunkIndex  = $request->post('chunk_index');
        $totalChunks = $request->post('total_chunks');
        $chunkB64    = (string) ($request->post('chunk_b64') ?? '');

        if ($uploadId !== '' && $chunkIndex !== null && $totalChunks !== null) {
            $idx   = (int) $chunkIndex;
            $total = (int) $totalChunks;
            if ($idx < 0 || $total < 1 || $idx >= $total || $total > 300) {
                return $this->json(['error' => 'Invalid upload chunk metadata.'], 422);
            }

            if (str_starts_with($chunkB64, 'data:')) {
                $commaPos = strpos($chunkB64, ',');
                $chunkB64 = $commaPos !== false ? substr($chunkB64, $commaPos + 1) : '';
            }
            $chunkBin = $chunkB64 !== '' ? base64_decode($chunkB64, true) : '';
            if ($chunkBin === false || $chunkBin === '') {
                return $this->json(['error' => 'Empty or invalid upload chunk.'], 422);
            }

            $chunksDir = $uploadRoot . '/.chunks';
            if (!is_dir($chunksDir)) {
                mkdir($chunksDir, 0755, true);
            }

            $partPath = $chunksDir . '/' . $userId . '_' . $uploadId . '.part';
            if ($idx === 0) {
                @unlink($partPath);
            } elseif (!is_file($partPath)) {
                return $this->json(['error' => 'Upload session expired. Please retry.'], 422);
            }

            $curSize = is_file($partPath) ? (int) filesize($partPath) : 0;
            if ($curSize + strlen($chunkBin) > $maxSize) {
                @unlink($partPath);
                $mb = (int) round($maxSize / (1024 * 1024));
                return $this->json(['error' => "File exceeds {$mb} MB limit for {$kind}s."], 422);
            }

            if (file_put_contents($partPath, $chunkBin, FILE_APPEND | LOCK_EX) === false) {
                @unlink($partPath);
                return $this->json(['error' => 'Could not write upload chunk.'], 500);
            }

            // Still waiting for more chunks
            if ($idx < $total - 1) {
                return $this->json([
                    'ok'           => true,
                    'complete'     => false,
                    'chunk_index'  => $idx,
                    'total_chunks' => $total,
                ]);
            }

            // Final chunk received -> validate MIME from disk file and move into place
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime  = $finfo ? (string) finfo_file($finfo, $partPath) : '';
            if ($finfo) {
                finfo_close($finfo);
            }

            $ext = $this->validateMimeAndResolveExt($kind, $mime, $clientExt, $errorMsg);
            if ($ext === null) {
                @unlink($partPath);
                return $this->json(['error' => $errorMsg], 422);
            }

            $finalSize = (int) filesize($partPath);
            $prefix = match ($kind) {
                'video'    => 'video_',
                'document' => 'doc_',
                default    => 'post_',
            };
            $filename = $prefix . $userId . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $destPath = $uploadRoot . '/' . $filename;

            if (!@rename($partPath, $destPath)) {
                if (!@copy($partPath, $destPath)) {
                    @unlink($partPath);
                    return $this->json(['error' => 'Failed to finalize uploaded file.'], 500);
                }
                @unlink($partPath);
            }

            return $this->json([
                'ok'        => true,
                'complete'  => true,
                'kind'      => $kind,
                'url'       => '/' . self::MEDIA_UPLOAD_DIR . '/' . $filename,
                'file_name' => $baseName,
                'size'      => $finalSize,
            ]);
        }

        // ── Mode B: Single-request FormData (`data`), JSON base64, or raw php://input ──
        $binary   = '';
        $jsonData = (string) ($request->post('data') ?? $request->json('data') ?? '');
        if ($jsonData !== '' && preg_match('#^data:[^;]+;base64,(.+)$#s', $jsonData, $m)) {
            $decoded = base64_decode($m[1], true);
            $binary  = $decoded !== false ? $decoded : '';
        } else {
            $raw = file_get_contents('php://input');
            if ($raw !== false) {
                $binary = $raw;
            }
        }

        if ($binary === '') {
            return $this->json(['error' => 'No file data received.'], 422);
        }

        if (strlen($binary) > $maxSize) {
            $mb = (int) round($maxSize / (1024 * 1024));
            return $this->json(['error' => "File exceeds {$mb} MB limit for {$kind}s."], 422);
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = $finfo ? (string) finfo_buffer($finfo, $binary) : '';
        if ($finfo) {
            finfo_close($finfo);
        }

        $ext = $this->validateMimeAndResolveExt($kind, $mime, $clientExt, $errorMsg);
        if ($ext === null) {
            return $this->json(['error' => $errorMsg], 422);
        }

        $prefix = match ($kind) {
            'video'    => 'video_',
            'document' => 'doc_',
            default    => 'post_',
        };
        $filename = $prefix . $userId . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $destPath = $uploadRoot . '/' . $filename;

        if (file_put_contents($destPath, $binary) === false) {
            return $this->json(['error' => 'Failed to save uploaded file.'], 500);
        }

        return $this->json([
            'ok'        => true,
            'complete'  => true,
            'kind'      => $kind,
            'url'       => '/' . self::MEDIA_UPLOAD_DIR . '/' . $filename,
            'file_name' => $baseName,
            'size'      => strlen($binary),
        ]);
    }

    private function validateMimeAndResolveExt(string $kind, string $mime, string $clientExt, ?string &$errorMsg = null): ?string
    {
        $errorMsg = null;

        if ($kind === 'image') {
            if (!in_array($mime, self::ALLOWED_IMAGE_MIME, true)) {
                $errorMsg = 'Photo must be JPG, PNG, GIF, or WebP.';
                return null;
            }
            return $this->extensionForImageMime($mime);
        }

        if ($kind === 'video') {
            $validExts = ['mp4', 'webm', 'ogg', 'ogv', 'mov', 'avi', 'mkv'];
            if (in_array($mime, self::ALLOWED_VIDEO_MIME, true)) {
                return $this->extensionForVideoMime($mime, $clientExt);
            }
            if (in_array($clientExt, $validExts, true) && (str_starts_with($mime, 'video/') || $mime === 'application/octet-stream')) {
                return $clientExt;
            }
            $errorMsg = 'Video must be MP4, WebM, MOV, or OGG format.';
            return null;
        }

        $validDocExts = ['pdf', 'doc', 'docx', 'txt'];
        if (!in_array($clientExt, $validDocExts, true) && $mime !== 'application/pdf') {
            $errorMsg = 'Document must be a PDF, DOC, DOCX, or TXT file.';
            return null;
        }
        if ($mime === 'application/pdf') {
            return 'pdf';
        }
        if (in_array($mime, self::ALLOWED_DOC_MIME, true) && in_array($clientExt, $validDocExts, true)) {
            return $clientExt;
        }

        $errorMsg = 'Unsupported document format.';
        return null;
    }

    public function store(Request $request): Response
    {
        $errors = $this->validate([
            'content' => 'required|min:2',
        ]);

        if (!empty($errors)) {
            session()->flash('errors', $errors);
            session()->flash('_old_title', $request->post('title'));
            session()->flash('_old_content', $request->post('content'));
            return $this->back();
        }

        // Resolve destination ("feed" -> main, numeric id -> group)
        $actorId     = (int) (auth()->id() ?? 0);
        $destination = trim((string) ($request->post('destination') ?? 'feed'));
        $feed        = 'main';
        $communityId = null;
        $community   = null;

        if ($destination !== 'feed' && ctype_digit($destination) && (int) $destination > 0) {
            try {
                $community = Community::find((int) $destination);
            } catch (\Throwable) {
                $community = null;
            }

            if ($community === null || !Community::isMemberOrAdmin((int) $destination, $actorId)) {
                session()->flash('errors', ['destination' => 'You must be a member of that group to post in it.']);
                session()->flash('_old_title', $request->post('title'));
                session()->flash('_old_content', $request->post('content'));
                return $this->back();
            }

            $feed        = 'group';
            $communityId = (int) $destination;
        }

        $postType = strtolower(trim((string) ($request->post('type') ?? 'general')));
        if (!array_key_exists($postType, Post::TYPE_LABELS)) {
            $postType = 'general';
        }
        $title = trim((string) ($request->post('title') ?? ''));
        if (mb_strlen($title) > 120) {
            $title = mb_substr($title, 0, 120);
        }

        $allowComments = $request->post('allowComments') ? 1 : 0;
        $isAnonymous   = $request->post('anonymousPost') ? 1 : 0;
        $notifyMembers = $request->post('notifyMembers') ? 1 : 0;

        try {
            $actorId  = $actorId > 0 ? $actorId : 1;
            $mediaUrl = $this->resolveImageUpload($request, $actorId);
            $videoUrl = $this->resolveVideoUpload($request, $actorId);
            [$docUrl, $docName] = $this->resolveDocumentUpload($request, $actorId);

            $post = Post::create([
                'user_id'        => $actorId,
                'post_type'      => $postType,
                'title'          => $title !== '' ? $title : null,
                'content'        => $request->post('content'),
                'media_url'      => $mediaUrl,
                'video_url'      => $videoUrl,
                'document_url'   => $docUrl,
                'document_name'  => $docName,
                'likes_count'    => 0,
                'dislikes_count' => 0,
                'comments_count' => 0,
                'allow_comments' => $allowComments,
                'is_anonymous'   => $isAnonymous,
                'notify_members' => $notifyMembers,
                'feed'           => $feed,
                'community_id'   => $communityId,
            ]);

            // Optional Poll attached to this post
            $pollEnabled  = $request->post('poll_enabled');
            $pollQuestion = trim((string) ($request->post('poll_question') ?? ''));
            $rawOptions   = $request->post('poll_options');
            $pollOptions  = [];
            if (is_array($rawOptions)) {
                foreach ($rawOptions as $opt) {
                    $clean = trim((string) $opt);
                    if ($clean !== '') {
                        $pollOptions[] = mb_substr($clean, 0, 160);
                    }
                }
            }
            if ($pollEnabled && count($pollOptions) >= 2) {
                $questionText = $pollQuestion !== '' ? mb_substr($pollQuestion, 0, 255) : ($title !== '' ? $title : 'Community Poll');
                $allowMulti   = $request->post('poll_multiple') ? 1 : 0;
                $durationHrs  = (int) ($request->post('poll_duration_hours') ?? 0);
                $endsAt       = $durationHrs > 0 ? date('Y-m-d H:i:s', time() + $durationHrs * 3600) : null;

                $pdo = Database::getInstance()->getPdo();
                $pStmt = $pdo->prepare(
                    "INSERT INTO post_polls (post_id, question, allows_multiple, ends_at, created_at)
                     VALUES (:pid, :q, :m, :e, NOW())"
                );
                $pStmt->execute([':pid' => (int) $post->id, ':q' => $questionText, ':m' => $allowMulti, ':e' => $endsAt]);
                $pollId = (int) $pdo->lastInsertId();

                $oStmt = $pdo->prepare(
                    "INSERT INTO post_poll_options (poll_id, label, votes_count, sort_order) VALUES (:poll_id, :label, 0, :ord)"
                );
                foreach (array_slice($pollOptions, 0, 6) as $idx => $lbl) {
                    $oStmt->execute([':poll_id' => $pollId, ':label' => $lbl, ':ord' => $idx]);
                }
            }

            // Notify members / neighbors ONLY if notifyMembers setting is enabled
            if ($notifyMembers === 1) {
                $actor       = auth()->user();
                $displayName = $isAnonymous === 1 ? 'Anonymous Neighbor' : ($actor->name ?? 'A neighbor');
                $rawText     = trim((string) $request->post('content'));
                $snippet     = mb_strlen($rawText) > 95 ? mb_substr($rawText, 0, 92) . '...' : $rawText;

                if ($feed === 'group' && $communityId !== null) {
                    $groupName  = $community->name ?? 'your group';
                    $recipients = NotificationService::groupMemberIds($communityId, $actorId);
                    NotificationService::notifyUsers($recipients, [
                        'title'      => "New post in {$groupName}",
                        'message'    => "{$displayName} posted: \"{$snippet}\"",
                        'type'       => 'group_post',
                        'category'   => 'posts',
                        'icon'       => 'fa-solid fa-comments',
                        'icon_color' => '#2b7a78',
                        'actor_id'   => $isAnonymous === 1 ? null : $actorId,
                        'link'       => "/community?group={$communityId}&post=" . (int) $post->id,
                    ]);
                } else {
                    $commLabel  = $actor ? $actor->communityLabel() : 'your community';
                    $recipients = NotificationService::communityNeighborIds($actorId);
                    NotificationService::notifyUsers($recipients, [
                        'title'      => "New post in {$commLabel}",
                        'message'    => "{$displayName} posted: \"{$snippet}\"",
                        'type'       => 'main_post',
                        'category'   => 'posts',
                        'icon'       => 'fa-solid fa-newspaper',
                        'icon_color' => '#36a036',
                        'actor_id'   => $isAnonymous === 1 ? null : $actorId,
                        'link'       => '/home?post=' . (int) $post->id,
                    ]);
                }
            }

            session()->flash('success', 'Your post has been shared!');
        } catch (\Throwable $e) {
            error_log('Post store error: ' . $e->getMessage());
            session()->flash('error', 'Failed to publish post. Please try again.');
            return $this->back();
        }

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
                "SELECT p.*, u.name AS author_name, u.handle AS author_handle,
                        u.location AS author_location, u.lga AS author_lga,
                        pr.reaction AS user_reaction
                   FROM posts p
                   LEFT JOIN users u ON u.id = p.user_id
                   LEFT JOIN post_reactions pr ON pr.post_id = p.id AND pr.user_id = :uid
                  WHERE p.id = :pid AND p.deleted_at IS NULL
                  LIMIT 1"
            );
            $pStmt->execute([':uid' => $userId, ':pid' => $postId]);
            $postRow = $pStmt->fetch(\PDO::FETCH_ASSOC);

            if (!$postRow) {
                return $this->json(['error' => 'Post not found'], 404);
            }

            $isAnon = ((int) ($postRow['is_anonymous'] ?? 0)) === 1;
            $allowComments = ((int) ($postRow['allow_comments'] ?? 1)) === 1;

            $authorObj = User::hydrate([
                'name'     => $postRow['author_name'] ?? 'Community Member',
                'location' => $postRow['author_location'] ?? null,
                'lga'      => $postRow['author_lga'] ?? null,
            ]);

            $cStmt = $pdo->prepare(
                "SELECT pc.id, pc.user_id, pc.parent_id, pc.content, pc.likes_count, pc.created_at, pc.updated_at,
                        u.name AS author_name, u.is_verified AS author_verified,
                        (pcl.id IS NOT NULL) AS is_liked
                   FROM post_comments pc
                   LEFT JOIN users u ON u.id = pc.user_id
                   LEFT JOIN post_comment_likes pcl ON pcl.comment_id = pc.id AND pcl.user_id = :luid
                  WHERE pc.post_id = :pid
                  ORDER BY pc.id ASC"
            );
            $cStmt->execute([':luid' => $userId, ':pid' => $postId]);
            $commentRows = $cStmt->fetchAll(\PDO::FETCH_ASSOC);

            $comments = array_map(function (array $c) use ($userId): array {
                $name = $c['author_name'] ?: 'Community Member';
                return [
                    'id'              => (int) $c['id'],
                    'user_id'         => (int) $c['user_id'],
                    'parent_id'       => $c['parent_id'] !== null ? (int) $c['parent_id'] : null,
                    'author_name'     => $name,
                    'author_verified' => (bool) ($c['author_verified'] ?? false),
                    'initials'        => strtoupper(substr($name, 0, 2)),
                    'content'         => $c['content'],
                    'likes_count'     => (int) ($c['likes_count'] ?? 0),
                    'is_liked'        => (bool) ($c['is_liked'] ?? false),
                    'is_mine'         => (int) $c['user_id'] === $userId,
                    'is_edited'       => !empty($c['updated_at']),
                    'created_at'      => $c['created_at'],
                    'time_ago'        => $this->timeAgo((string) $c['created_at']),
                ];
            }, $commentRows);

            $authorName = $isAnon ? 'Anonymous Neighbor' : ($postRow['author_name'] ?: 'Community Member');
            $authorInitials = $isAnon ? '?' : strtoupper(substr($authorName, 0, 2));
            $postType = strtolower((string) ($postRow['post_type'] ?? 'general'));

            return $this->json([
                'post' => [
                    'id'              => (int) $postRow['id'],
                    'author_name'     => $authorName,
                    'author_handle'   => $isAnon ? null : ($postRow['author_handle'] ?: null),
                    'initials'        => $authorInitials,
                    'community_label' => $isAnon ? 'Anonymous Post' : $authorObj->communityLabel(),
                    'created_label'   => date('M j, Y', strtotime((string) $postRow['created_at'])),
                    'post_type'       => $postType,
                    'post_type_label' => Post::TYPE_LABELS[$postType] ?? 'General',
                    'title'           => $postRow['title'] ?? null,
                    'content'         => $postRow['content'],
                    'media_url'       => $postRow['media_url'],
                    'video_url'       => $postRow['video_url'] ?? null,
                    'document_url'    => $postRow['document_url'] ?? null,
                    'document_name'   => $postRow['document_name'] ?? null,
                    'allow_comments'  => $allowComments,
                    'is_anonymous'    => $isAnon,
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

        $postId   = (int) $id;
        $userId   = (int) auth()->id();
        $content  = trim((string) ($request->post('content') ?? $request->json('content') ?? ''));
        $parentId = (int) ($request->post('parent_id') ?? $request->json('parent_id') ?? 0);
        $parentId = $parentId > 0 ? $parentId : null;

        if ($content === '') {
            return $this->json(['error' => 'Comment cannot be empty.'], 422);
        }
        if (mb_strlen($content) > 1000) {
            return $this->json(['error' => 'Comment is too long (max 1000 characters).'], 422);
        }

        try {
            $db  = Database::getInstance();
            $pdo = $db->getPdo();

            $postRow = $db->table('posts')->find($postId);
            if (!$postRow) {
                return $this->json(['error' => 'Post not found.'], 404);
            }

            if (array_key_exists('allow_comments', $postRow) && (int) $postRow['allow_comments'] === 0) {
                return $this->json(['error' => 'Comments are disabled for this post.'], 403);
            }

            $parentOwnerId = 0;
            if ($parentId !== null) {
                $pChk = $pdo->prepare("SELECT id, user_id FROM post_comments WHERE id = :cid AND post_id = :pid LIMIT 1");
                $pChk->execute([':cid' => $parentId, ':pid' => $postId]);
                $pRow = $pChk->fetch(\PDO::FETCH_ASSOC);
                if (!$pRow) {
                    $parentId = null;
                } else {
                    $parentOwnerId = (int) $pRow['user_id'];
                }
            }

            $createdAt = now();
            $newId = (int) $db->table('post_comments')->insert([
                'post_id'     => $postId,
                'user_id'     => $userId,
                'parent_id'   => $parentId,
                'content'     => $content,
                'likes_count' => 0,
                'created_at'  => $createdAt,
            ]);

            $cntStmt = $pdo->prepare("SELECT COUNT(*) FROM post_comments WHERE post_id = :pid");
            $cntStmt->execute([':pid' => $postId]);
            $commentsCount = (int) $cntStmt->fetchColumn();

            $db->table('posts')
                ->where('id', $postId)
                ->update(['comments_count' => $commentsCount]);

            $userRow = $db->table('users')->select('name', 'is_verified')->find($userId);
            $name    = $userRow['name'] ?? 'Community Member';

            $postLink = (($postRow['feed'] ?? 'main') === 'group' && !empty($postRow['community_id']))
                ? '/community?group=' . (int) $postRow['community_id'] . '&post=' . $postId
                : '/home?post=' . $postId;

            if ($parentOwnerId > 0 && $parentOwnerId !== $userId) {
                $cSnippet = mb_strlen($content) > 90 ? mb_substr($content, 0, 87) . '...' : $content;
                NotificationService::notifyUser($parentOwnerId, [
                    'title'      => "{$name} replied to your comment",
                    'message'    => "\"{$cSnippet}\"",
                    'type'       => 'comment_reply',
                    'category'   => 'posts',
                    'icon'       => 'fa-solid fa-reply',
                    'icon_color' => '#26a65b',
                    'actor_id'   => $userId,
                    'link'       => $postLink,
                ]);
            }

            $postOwnerId = (int) ($postRow['user_id'] ?? 0);
            if ($postOwnerId > 0 && $postOwnerId !== $userId && $postOwnerId !== $parentOwnerId) {
                $cSnippet = mb_strlen($content) > 90 ? mb_substr($content, 0, 87) . '...' : $content;

                NotificationService::notifyUser($postOwnerId, [
                    'title'      => "{$name} commented on your post",
                    'message'    => "\"{$cSnippet}\"",
                    'type'       => 'post_comment',
                    'category'   => 'posts',
                    'icon'       => 'fa-solid fa-comment',
                    'icon_color' => '#2b7a78',
                    'actor_id'   => $userId,
                    'link'       => $postLink,
                ]);
            }

            return $this->json([
                'ok'             => true,
                'comments_count' => $commentsCount,
                'comment'        => [
                    'id'              => $newId,
                    'user_id'         => $userId,
                    'parent_id'       => $parentId,
                    'author_name'     => $name,
                    'author_verified' => (bool) ($userRow['is_verified'] ?? false),
                    'initials'        => strtoupper(substr($name, 0, 2)),
                    'content'         => $content,
                    'likes_count'     => 0,
                    'is_liked'        => false,
                    'is_mine'         => true,
                    'is_edited'       => false,
                    'created_at'      => $createdAt,
                    'time_ago'        => 'Just now',
                ],
            ], 201);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not post comment.'], 500);
        }
    }

    // ── POST /api/polls/:id/vote ──────────────────────────────────────────────

    public function votePoll(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $pollId   = (int) $id;
        $userId   = (int) auth()->id();
        $optionId = (int) ($request->post('option_id') ?? $request->json('option_id') ?? 0);

        if ($optionId <= 0) {
            return $this->json(['error' => 'Please choose an option.'], 422);
        }

        try {
            $pdo = Database::getInstance()->getPdo();
            $pStmt = $pdo->prepare("SELECT * FROM post_polls WHERE id = :id LIMIT 1");
            $pStmt->execute([':id' => $pollId]);
            $poll = $pStmt->fetch(\PDO::FETCH_ASSOC);
            if (!$poll) {
                return $this->json(['error' => 'Poll not found.'], 404);
            }
            if (!empty($poll['ends_at']) && strtotime((string) $poll['ends_at']) <= time()) {
                return $this->json(['error' => 'This poll has ended.'], 422);
            }

            $oStmt = $pdo->prepare("SELECT id FROM post_poll_options WHERE id = :oid AND poll_id = :pid LIMIT 1");
            $oStmt->execute([':oid' => $optionId, ':pid' => $pollId]);
            if (!$oStmt->fetchColumn()) {
                return $this->json(['error' => 'Invalid poll option.'], 422);
            }

            $allowMultiple = (bool) ($poll['allows_multiple'] ?? false);
            $chk = $pdo->prepare(
                "SELECT id FROM post_poll_votes WHERE poll_id = :pid AND option_id = :oid AND user_id = :uid LIMIT 1"
            );
            $chk->execute([':pid' => $pollId, ':oid' => $optionId, ':uid' => $userId]);
            $existingVote = $chk->fetchColumn();

            if ($existingVote) {
                $pdo->prepare("DELETE FROM post_poll_votes WHERE id = :id")->execute([':id' => (int) $existingVote]);
            } else {
                if (!$allowMultiple) {
                    $pdo->prepare("DELETE FROM post_poll_votes WHERE poll_id = :pid AND user_id = :uid")
                        ->execute([':pid' => $pollId, ':uid' => $userId]);
                }
                $pdo->prepare(
                    "INSERT IGNORE INTO post_poll_votes (poll_id, option_id, user_id, created_at) VALUES (:pid, :oid, :uid, NOW())"
                )->execute([':pid' => $pollId, ':oid' => $optionId, ':uid' => $userId]);
            }

            // Recalculate votes_count for all options in this poll
            $pdo->prepare(
                "UPDATE post_poll_options o
                    SET o.votes_count = (
                        SELECT COUNT(*) FROM post_poll_votes v WHERE v.option_id = o.id
                    )
                  WHERE o.poll_id = :pid"
            )->execute([':pid' => $pollId]);

            $fresh = PollService::forPost((int) $poll['post_id'], $userId);
            return $this->json(['ok' => true, 'poll' => $fresh]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not record vote.'], 500);
        }
    }

    // ── POST /api/comments/:id/like | edit | delete ───────────────────────────

    public function likeComment(Request $request, string|int $id): Response
    {
        if (!auth()->check()) return $this->json(['error' => 'Unauthorized'], 401);
        $commentId = (int) $id;
        $userId    = (int) auth()->id();

        try {
            $pdo = Database::getInstance()->getPdo();
            $chk = $pdo->prepare("SELECT id FROM post_comment_likes WHERE comment_id = :cid AND user_id = :uid LIMIT 1");
            $chk->execute([':cid' => $commentId, ':uid' => $userId]);
            $existing = $chk->fetchColumn();
            if ($existing) {
                $pdo->prepare("DELETE FROM post_comment_likes WHERE id = :id")->execute([':id' => (int) $existing]);
                $liked = false;
            } else {
                $pdo->prepare("INSERT INTO post_comment_likes (comment_id, user_id, created_at) VALUES (:cid, :uid, NOW())")
                    ->execute([':cid' => $commentId, ':uid' => $userId]);
                $liked = true;
            }
            $cntStmt = $pdo->prepare("SELECT COUNT(*) FROM post_comment_likes WHERE comment_id = :cid");
            $cntStmt->execute([':cid' => $commentId]);
            $likes = (int) $cntStmt->fetchColumn();
            $pdo->prepare("UPDATE post_comments SET likes_count = :l WHERE id = :cid")->execute([':l' => $likes, ':cid' => $commentId]);

            return $this->json(['ok' => true, 'comment_id' => $commentId, 'liked' => $liked, 'likes_count' => $likes]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not update comment like.'], 500);
        }
    }

    public function editComment(Request $request, string|int $id): Response
    {
        if (!auth()->check()) return $this->json(['error' => 'Unauthorized'], 401);
        $commentId = (int) $id;
        $userId    = (int) auth()->id();
        $content   = trim((string) ($request->post('content') ?? $request->json('content') ?? ''));
        if ($content === '' || mb_strlen($content) > 1000) {
            return $this->json(['error' => 'Comment must be 1–1000 characters.'], 422);
        }
        try {
            $pdo = Database::getInstance()->getPdo();
            $stmt = $pdo->prepare("UPDATE post_comments SET content = :c, updated_at = NOW() WHERE id = :id AND user_id = :uid");
            $stmt->execute([':c' => $content, ':id' => $commentId, ':uid' => $userId]);
            if ($stmt->rowCount() === 0) {
                return $this->json(['error' => 'You can only edit your own comment.'], 403);
            }
            return $this->json(['ok' => true, 'comment_id' => $commentId, 'content' => $content, 'is_edited' => true]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not edit comment.'], 500);
        }
    }

    public function deleteComment(Request $request, string|int $id): Response
    {
        if (!auth()->check()) return $this->json(['error' => 'Unauthorized'], 401);
        $commentId = (int) $id;
        $userId    = (int) auth()->id();
        try {
            $pdo = Database::getInstance()->getPdo();
            $rowStmt = $pdo->prepare("SELECT id, post_id, user_id FROM post_comments WHERE id = :id LIMIT 1");
            $rowStmt->execute([':id' => $commentId]);
            $row = $rowStmt->fetch(\PDO::FETCH_ASSOC);
            if (!$row || (int) $row['user_id'] !== $userId) {
                return $this->json(['error' => 'You can only delete your own comment.'], 403);
            }
            $postId = (int) $row['post_id'];
            $pdo->prepare("DELETE FROM post_comments WHERE id = :id OR parent_id = :pid")
                ->execute([':id' => $commentId, ':pid' => $commentId]);
            $cntStmt = $pdo->prepare("SELECT COUNT(*) FROM post_comments WHERE post_id = :pid");
            $cntStmt->execute([':pid' => $postId]);
            $count = (int) $cntStmt->fetchColumn();
            $pdo->prepare("UPDATE posts SET comments_count = :c WHERE id = :pid")->execute([':c' => $count, ':pid' => $postId]);

            return $this->json(['ok' => true, 'comment_id' => $commentId, 'post_id' => $postId, 'comments_count' => $count]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not delete comment.'], 500);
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
                    "SELECT id, user_id, content, feed, community_id, likes_count, dislikes_count FROM posts WHERE id = :pid AND deleted_at IS NULL FOR UPDATE"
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
                        $pdo->prepare("DELETE FROM post_reactions WHERE id = :id")
                            ->execute([':id' => (int) $existing['id']]);
                        if ($reaction === 'like') {
                            $likes = max(0, $likes - 1);
                        } else {
                            $dislikes = max(0, $dislikes - 1);
                        }
                        $newReaction = null;
                    } else {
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
                    '_post_owner_id' => (int) ($post['user_id'] ?? 0),
                    '_post_content'  => (string) ($post['content'] ?? ''),
                    '_post_feed'     => (string) ($post['feed'] ?? 'main'),
                    '_post_comm_id'  => $post['community_id'] ?? null,
                ];
            });

            if ($result === null) {
                return $this->json(['error' => 'Post not found.'], 404);
            }

            $ownerId = (int) ($result['_post_owner_id'] ?? 0);
            if ($result['user_reaction'] === 'like' && $ownerId > 0 && $ownerId !== $userId) {
                $actorRow  = $db->table('users')->select('name')->find($userId);
                $actorName = $actorRow['name'] ?? 'A neighbor';
                $rawText   = trim((string) ($result['_post_content'] ?? ''));
                $snippet   = mb_strlen($rawText) > 85 ? mb_substr($rawText, 0, 82) . '...' : $rawText;
                $postLink  = (($result['_post_feed'] ?? 'main') === 'group' && !empty($result['_post_comm_id']))
                    ? '/community?group=' . (int) $result['_post_comm_id'] . '&post=' . $postId
                    : '/home?post=' . $postId;

                NotificationService::notifyUser($ownerId, [
                    'title'      => "{$actorName} liked your post",
                    'message'    => "{$actorName} reacted to: \"{$snippet}\"",
                    'type'       => 'post_like',
                    'category'   => 'posts',
                    'icon'       => 'fa-solid fa-thumbs-up',
                    'icon_color' => '#36a036',
                    'actor_id'   => $userId,
                    'link'       => $postLink,
                ]);
            }

            unset($result['_post_owner_id'], $result['_post_content'], $result['_post_feed'], $result['_post_comm_id']);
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

    // ── POST /api/posts/:id/edit ─────────────────────────────────────────────

    public function updatePost(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $postId  = (int) $id;
        $userId  = (int) auth()->id();
        $title   = trim((string) ($request->post('title') ?? $request->json('title') ?? ''));
        $content = trim((string) ($request->post('content') ?? $request->json('content') ?? ''));

        if ($content === '' || mb_strlen($content) > 5000) {
            return $this->json(['error' => 'Post content must be between 1 and 5,000 characters.'], 422);
        }

        try {
            $pdo  = Database::getInstance()->getPdo();
            $stmt = $pdo->prepare("SELECT id, user_id, deleted_at FROM posts WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $postId]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$row || !empty($row['deleted_at'])) {
                return $this->json(['error' => 'Post not found.'], 404);
            }
            if ((int) $row['user_id'] !== $userId) {
                return $this->json(['error' => 'Only the author can edit this post.'], 403);
            }

            $cleanTitle = $title !== '' ? mb_substr($title, 0, 160) : null;
            $pdo->prepare(
                "UPDATE posts
                    SET title = :title, content = :content, edited_at = NOW(), updated_at = NOW()
                  WHERE id = :id"
            )->execute([
                ':title'   => $cleanTitle,
                ':content' => $content,
                ':id'      => $postId,
            ]);

            return $this->json([
                'ok'      => true,
                'post_id' => $postId,
                'title'   => $cleanTitle,
                'content' => $content,
                'edited'  => true,
                'message' => 'Post updated.',
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not update post.'], 500);
        }
    }

    // ── POST /api/posts/:id/delete ───────────────────────────────────────────

    public function deletePost(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $postId = (int) $id;
        $userId = (int) auth()->id();

        try {
            $pdo  = Database::getInstance()->getPdo();
            $stmt = $pdo->prepare("SELECT id, user_id, deleted_at FROM posts WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $postId]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$row || !empty($row['deleted_at'])) {
                return $this->json(['error' => 'Post not found.'], 404);
            }
            if ((int) $row['user_id'] !== $userId) {
                return $this->json(['error' => 'Only the author can delete this post.'], 403);
            }

            $pdo->prepare("UPDATE posts SET deleted_at = NOW(), updated_at = NOW() WHERE id = :id")
                ->execute([':id' => $postId]);

            return $this->json([
                'ok'      => true,
                'post_id' => $postId,
                'message' => 'Post deleted.',
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not delete post.'], 500);
        }
    }

    // ── Media Resolvers ──────────────────────────────────────────────────────

    private function resolveImageUpload(Request $request, int $userId): ?string
    {
        $mediaUrl = trim((string) ($request->post('media_url') ?? $request->json('media_url') ?? ''));
        if ($mediaUrl !== '' && strlen($mediaUrl) <= 255 && (str_starts_with($mediaUrl, '/') || preg_match('#^https?://#i', $mediaUrl))) {
            return $mediaUrl;
        }

        $uploadRoot = dirname(__DIR__, 2) . '/public/' . self::MEDIA_UPLOAD_DIR;
        if (!is_dir($uploadRoot)) {
            mkdir($uploadRoot, 0755, true);
        }

        $mediaData = trim((string) ($request->post('media_data') ?? $request->json('media_data') ?? ''));
        if ($mediaData !== '' && preg_match('#^data:image/[a-zA-Z0-9.+-]+;base64,(.+)$#s', $mediaData, $m)) {
            $binary = base64_decode($m[1], true);
            if ($binary !== false && $binary !== '' && strlen($binary) <= self::MAX_IMAGE_SIZE) {
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime  = $finfo ? finfo_buffer($finfo, $binary) : null;
                if ($finfo) {
                    finfo_close($finfo);
                }
                if ($mime && in_array($mime, self::ALLOWED_IMAGE_MIME, true)) {
                    $filename = 'post_' . $userId . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $this->extensionForImageMime($mime);
                    if (file_put_contents($uploadRoot . '/' . $filename, $binary) !== false) {
                        return '/' . self::MEDIA_UPLOAD_DIR . '/' . $filename;
                    }
                }
            }
        }

        if (!empty($_FILES['media'])) {
            $file = $_FILES['media'];
            $tmp  = is_array($file['tmp_name'] ?? null) ? ($file['tmp_name'][0] ?? null) : ($file['tmp_name'] ?? null);
            $err  = is_array($file['error'] ?? null) ? (int) ($file['error'][0] ?? UPLOAD_ERR_NO_FILE) : (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
            $size = is_array($file['size'] ?? null) ? (int) ($file['size'][0] ?? 0) : (int) ($file['size'] ?? 0);
            if ($err === UPLOAD_ERR_OK && $tmp && $size > 0 && $size <= self::MAX_IMAGE_SIZE) {
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime  = $finfo ? finfo_file($finfo, $tmp) : null;
                if ($finfo) {
                    finfo_close($finfo);
                }
                if ($mime && in_array($mime, self::ALLOWED_IMAGE_MIME, true)) {
                    $filename = 'post_' . $userId . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $this->extensionForImageMime($mime);
                    if (move_uploaded_file($tmp, $uploadRoot . '/' . $filename)) {
                        return '/' . self::MEDIA_UPLOAD_DIR . '/' . $filename;
                    }
                }
            }
        }

        return null;
    }

    private function resolveVideoUpload(Request $request, int $userId): ?string
    {
        $videoUrl = trim((string) ($request->post('video_url') ?? $request->json('video_url') ?? ''));
        if ($videoUrl !== '' && strlen($videoUrl) <= 255 && (str_starts_with($videoUrl, '/') || preg_match('#^https?://#i', $videoUrl))) {
            return $videoUrl;
        }

        $uploadRoot = dirname(__DIR__, 2) . '/public/' . self::MEDIA_UPLOAD_DIR;
        if (!is_dir($uploadRoot)) {
            mkdir($uploadRoot, 0755, true);
        }

        $videoData = trim((string) ($request->post('video_data') ?? $request->json('video_data') ?? ''));
        if ($videoData !== '' && preg_match('#^data:video/[a-zA-Z0-9.+-]+;base64,(.+)$#s', $videoData, $m)) {
            $binary = base64_decode($m[1], true);
            if ($binary !== false && $binary !== '' && strlen($binary) <= self::MAX_VIDEO_SIZE) {
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime  = $finfo ? (string) finfo_buffer($finfo, $binary) : '';
                if ($finfo) {
                    finfo_close($finfo);
                }
                if (in_array($mime, self::ALLOWED_VIDEO_MIME, true)) {
                    $filename = 'video_' . $userId . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $this->extensionForVideoMime($mime, 'mp4');
                    if (file_put_contents($uploadRoot . '/' . $filename, $binary) !== false) {
                        return '/' . self::MEDIA_UPLOAD_DIR . '/' . $filename;
                    }
                }
            }
        }

        if (!empty($_FILES['video']) && ($_FILES['video']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $file = $_FILES['video'];
            if (($file['size'] ?? 0) > 0 && $file['size'] <= self::MAX_VIDEO_SIZE) {
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime  = $finfo ? (string) finfo_file($finfo, $file['tmp_name']) : '';
                if ($finfo) {
                    finfo_close($finfo);
                }
                if (in_array($mime, self::ALLOWED_VIDEO_MIME, true)) {
                    $clientExt = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
                    $filename  = 'video_' . $userId . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $this->extensionForVideoMime($mime, $clientExt);
                    if (move_uploaded_file($file['tmp_name'], $uploadRoot . '/' . $filename)) {
                        return '/' . self::MEDIA_UPLOAD_DIR . '/' . $filename;
                    }
                }
            }
        }

        return null;
    }

    /**
     * @return array{0: ?string, 1: ?string}
     */
    private function resolveDocumentUpload(Request $request, int $userId): array
    {
        $docUrl  = trim((string) ($request->post('document_url') ?? $request->json('document_url') ?? ''));
        $docName = trim((string) ($request->post('document_name') ?? $request->json('document_name') ?? ''));
        if ($docUrl !== '' && strlen($docUrl) <= 255 && (str_starts_with($docUrl, '/') || preg_match('#^https?://#i', $docUrl))) {
            return [$docUrl, $docName !== '' ? mb_substr($docName, 0, 255) : basename($docUrl)];
        }

        $uploadRoot = dirname(__DIR__, 2) . '/public/' . self::MEDIA_UPLOAD_DIR;
        if (!is_dir($uploadRoot)) {
            mkdir($uploadRoot, 0755, true);
        }

        $docData = trim((string) ($request->post('document_data') ?? $request->json('document_data') ?? ''));
        if ($docData !== '' && preg_match('#^data:([^;]+);base64,(.+)$#s', $docData, $m)) {
            $binary = base64_decode($m[2], true);
            if ($binary !== false && $binary !== '' && strlen($binary) <= self::MAX_DOC_SIZE) {
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime  = $finfo ? (string) finfo_buffer($finfo, $binary) : '';
                if ($finfo) {
                    finfo_close($finfo);
                }
                $clientExt = strtolower(pathinfo($docName, PATHINFO_EXTENSION));
                $ext = $mime === 'application/pdf' ? 'pdf' : (in_array($clientExt, ['pdf', 'doc', 'docx', 'txt'], true) ? $clientExt : null);
                if ($ext !== null && ($mime === 'application/pdf' || in_array($mime, self::ALLOWED_DOC_MIME, true))) {
                    $filename = 'doc_' . $userId . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                    if (file_put_contents($uploadRoot . '/' . $filename, $binary) !== false) {
                        return ['/' . self::MEDIA_UPLOAD_DIR . '/' . $filename, $docName !== '' ? $docName : "Document.{$ext}"];
                    }
                }
            }
        }

        return [null, null];
    }

    private function extensionForImageMime(string $mime): string
    {
        return match ($mime) {
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/gif'  => 'gif',
            'image/webp' => 'webp',
            default      => 'jpg',
        };
    }

    private function extensionForVideoMime(string $mime, string $clientExt = ''): string
    {
        return match ($mime) {
            'video/webm'      => 'webm',
            'video/ogg'       => 'ogv',
            'video/quicktime' => 'mov',
            'video/x-msvideo' => 'avi',
            'video/x-matroska' => 'mkv',
            'video/mp4'       => 'mp4',
            default           => in_array($clientExt, ['mp4', 'webm', 'ogv', 'ogg', 'mov'], true) ? $clientExt : 'mp4',
        };
    }

    private function timeAgo(string $datetime): string
    {
        $diff = time() - strtotime($datetime);

        if ($diff < 60)    return 'Just now';
        if ($diff < 3600)  return floor($diff / 60) . 'm ago';
        if ($diff < 86400) return floor($diff / 3600) . 'h ago';

        return date('M j', strtotime($datetime));
    }
}
