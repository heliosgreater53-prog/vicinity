<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Business;
use App\Models\Event;
use App\Models\Post;
use App\Models\StoreItem;
use Core\Controller;
use Core\Database;
use Core\Request;
use Core\Response;

/**
 * Rich Messaging Enhancements (DM & Group Chat):
 * - Attachment uploads (images, PDF/DOC/TXT, audio)
 * - Reactions (emoji toggle)
 * - Edit / Delete own messages
 * - Typing indicators
 * - Share card resolution (post, business, event, store)
 */
class MessageShareController extends Controller
{
    private const UPLOAD_DIR = 'uploads/chat';
    private const MAX_IMAGE_SIZE = 10 * 1024 * 1024;
    private const MAX_VIDEO_SIZE = 50 * 1024 * 1024;
    private const MAX_AUDIO_SIZE = 15 * 1024 * 1024;
    private const MAX_FILE_SIZE  = 15 * 1024 * 1024;

    private const IMAGE_MIMES = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        'image/webp' => 'webp',
    ];
    private const VIDEO_MIMES = [
        'video/mp4'        => 'mp4',
        'video/webm'       => 'webm',
        'video/ogg'        => 'ogv',
        'video/quicktime'  => 'mov',
        'video/x-msvideo'  => 'avi',
        'video/x-matroska' => 'mkv',
    ];
    private const AUDIO_MIMES = [
        'audio/mpeg' => 'mp3',
        'audio/mp3'  => 'mp3',
        'audio/webm' => 'webm',
        'audio/ogg'  => 'ogg',
        'audio/mp4'  => 'm4a',
        'audio/wav'  => 'wav',
        'audio/x-wav' => 'wav',
    ];
    private const DOC_EXTS = ['pdf', 'doc', 'docx', 'txt', 'csv', 'xls', 'xlsx', 'ppt', 'pptx'];
    private const DOC_MIMES = [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.ms-excel',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'application/vnd.ms-powerpoint',
        'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        'text/plain',
        'text/csv',
        'application/zip',
        'application/octet-stream',
    ];

    /**
     * POST /api/messages/upload
     * Supports chunked FormData (`chunk_b64`, `chunk_index`, `total_chunks`, `upload_id`),
     * single-request base64 (`data`), and classic multipart `$_FILES['file']`.
     * Accepts images, videos, audio, and documents reliably even when upload_tmp_dir is unset.
     */
    public function uploadAttachment(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }
        $userId = (int) auth()->id();

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }

        $uploadRoot = dirname(__DIR__, 2) . '/public/' . self::UPLOAD_DIR;
        if (!is_dir($uploadRoot)) {
            mkdir($uploadRoot, 0755, true);
        }

        $origName = trim((string) ($request->post('filename') ?? $request->header('X-File-Name') ?? ''));
        $origName = rawurldecode($origName);
        if ($origName === '' && !empty($_FILES['file']['name'])) {
            $origName = (string) $_FILES['file']['name'];
        }
        $baseName  = basename(str_replace('\\', '/', $origName !== '' ? $origName : 'attachment'));
        $clientExt = strtolower(pathinfo($baseName, PATHINFO_EXTENSION));

        // ── Mode A: Chunked upload (bypasses PHP 2MB/8MB limits & broken upload_tmp_dir) ──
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
                $comma = strpos($chunkB64, ',');
                $chunkB64 = $comma !== false ? substr($chunkB64, $comma + 1) : '';
            }
            $bin = $chunkB64 !== '' ? base64_decode($chunkB64, true) : '';
            if ($bin === false || $bin === '') {
                return $this->json(['error' => 'Empty upload chunk.'], 422);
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
            if ($curSize + strlen($bin) > self::MAX_VIDEO_SIZE) {
                @unlink($partPath);
                return $this->json(['error' => 'File exceeds maximum 50 MB limit.'], 422);
            }
            if (file_put_contents($partPath, $bin, FILE_APPEND | LOCK_EX) === false) {
                @unlink($partPath);
                return $this->json(['error' => 'Could not write file chunk.'], 500);
            }

            if ($idx < $total - 1) {
                return $this->json(['ok' => true, 'complete' => false, 'chunk_index' => $idx]);
            }

            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime  = $finfo ? (string) finfo_file($finfo, $partPath) : '';
            if ($finfo) finfo_close($finfo);

            $resolved = $this->resolveAttachmentType($mime, $clientExt, (int) filesize($partPath), $errMsg);
            if ($resolved === null) {
                @unlink($partPath);
                return $this->json(['error' => $errMsg], 422);
            }

            [$kind, $ext] = $resolved;
            $filename = 'chat_' . $kind . '_' . $userId . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $destPath = $uploadRoot . '/' . $filename;
            if (!@rename($partPath, $destPath)) {
                if (!@copy($partPath, $destPath)) {
                    @unlink($partPath);
                    return $this->json(['error' => 'Could not finalize uploaded file.'], 500);
                }
                @unlink($partPath);
            }

            return $this->json([
                'ok'              => true,
                'complete'        => true,
                'attachment_url'  => '/' . self::UPLOAD_DIR . '/' . $filename,
                'attachment_type' => $kind,
                'attachment_name' => $baseName,
                'size'            => (int) filesize($destPath),
            ]);
        }

        // ── Mode B: Single-request multipart `$_FILES['file']` ──
        if (!empty($_FILES['file']) && ($_FILES['file']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $file = $_FILES['file'];
            $size = (int) ($file['size'] ?? 0);
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime  = $finfo ? (string) finfo_file($finfo, $file['tmp_name']) : '';
            if ($finfo) finfo_close($finfo);

            $resolved = $this->resolveAttachmentType($mime, $clientExt, $size, $errMsg);
            if ($resolved === null) {
                return $this->json(['error' => $errMsg], 422);
            }

            [$kind, $ext] = $resolved;
            $filename = 'chat_' . $kind . '_' . $userId . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $destPath = $uploadRoot . '/' . $filename;
            if (!move_uploaded_file($file['tmp_name'], $destPath)) {
                return $this->json(['error' => 'Could not save attachment.'], 500);
            }

            return $this->json([
                'ok'              => true,
                'complete'        => true,
                'attachment_url'  => '/' . self::UPLOAD_DIR . '/' . $filename,
                'attachment_type' => $kind,
                'attachment_name' => $baseName,
                'size'            => $size,
            ]);
        }

        return $this->json(['error' => 'No file uploaded (or file exceeded server size limit).'], 422);
    }

    /**
     * @return array{0: string, 1: string}|null  [kind: 'image'|'video'|'audio'|'file', ext]
     */
    private function resolveAttachmentType(string $mime, string $clientExt, int $size, ?string &$errorMsg = null): ?array
    {
        $errorMsg = null;

        if (isset(self::IMAGE_MIMES[$mime])) {
            if ($size > self::MAX_IMAGE_SIZE) {
                $errorMsg = 'Image exceeds 10 MB limit.';
                return null;
            }
            return ['image', self::IMAGE_MIMES[$mime]];
        }

        if (isset(self::VIDEO_MIMES[$mime]) || (in_array($clientExt, ['mp4', 'webm', 'ogv', 'ogg', 'mov', 'avi', 'mkv'], true) && (str_starts_with($mime, 'video/') || $mime === 'application/octet-stream'))) {
            if ($size > self::MAX_VIDEO_SIZE) {
                $errorMsg = 'Video exceeds 50 MB limit.';
                return null;
            }
            $ext = self::VIDEO_MIMES[$mime] ?? ($clientExt !== '' ? $clientExt : 'mp4');
            return ['video', $ext];
        }

        if (isset(self::AUDIO_MIMES[$mime])) {
            if ($size > self::MAX_AUDIO_SIZE) {
                $errorMsg = 'Audio exceeds 15 MB limit.';
                return null;
            }
            return ['audio', self::AUDIO_MIMES[$mime]];
        }

        if ($mime === 'application/pdf' || (in_array($clientExt, self::DOC_EXTS, true) && in_array($mime, self::DOC_MIMES, true))) {
            if ($size > self::MAX_FILE_SIZE) {
                $errorMsg = 'Document exceeds 15 MB limit.';
                return null;
            }
            $ext = $mime === 'application/pdf' ? 'pdf' : $clientExt;
            return ['file', $ext];
        }

        $errorMsg = 'Unsupported file type. Send photos, videos (MP4/WebM/MOV), audio, or documents (PDF, DOC, DOCX, TXT, XLS, PPT).';
        return null;
    }

    public function setTyping(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }
        $userId   = (int) auth()->id();
        $scope    = strtolower(trim((string) ($request->post('scope') ?? $request->json('scope') ?? 'dm')));
        $targetId = (int) ($request->post('target_id') ?? $request->json('target_id') ?? 0);
        $rawFlag  = $request->post('is_typing') ?? $request->json('is_typing');
        $isTyping = $rawFlag === null ? true : filter_var($rawFlag, FILTER_VALIDATE_BOOLEAN);

        if (!in_array($scope, ['dm', 'group'], true) || $targetId <= 0) {
            return $this->json(['ok' => false], 422);
        }
        // In DMs, a user cannot send a typing state to themselves
        if ($scope === 'dm' && $targetId === $userId) {
            return $this->json(['ok' => true, 'is_typing' => false]);
        }

        try {
            $pdo = Database::getInstance()->getPdo();
            if (!$isTyping) {
                $pdo->prepare(
                    "DELETE FROM typing_states WHERE user_id = :uid AND scope = :sc AND target_id = :tid"
                )->execute([':uid' => $userId, ':sc' => $scope, ':tid' => $targetId]);
                return $this->json(['ok' => true, 'is_typing' => false]);
            }

            $pdo->prepare(
                "INSERT INTO typing_states (user_id, scope, target_id, updated_at)
                 VALUES (:uid, :sc, :tid, NOW())
                 ON DUPLICATE KEY UPDATE updated_at = NOW()"
            )->execute([':uid' => $userId, ':sc' => $scope, ':tid' => $targetId]);
            return $this->json(['ok' => true, 'is_typing' => true]);
        } catch (\Throwable) {
            return $this->json(['ok' => false]);
        }
    }

    public function reactDm(Request $request, string|int $messageId): Response
    {
        return $this->toggleReaction('direct_message_reactions', 'direct_messages', (int) $messageId, $request);
    }

    public function reactGroup(Request $request, string|int $messageId): Response
    {
        return $this->toggleReaction('community_message_reactions', 'community_messages', (int) $messageId, $request);
    }

    private function toggleReaction(string $reactTable, string $msgTable, int $messageId, Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }
        $userId = (int) auth()->id();
        $emoji  = trim((string) ($request->post('emoji') ?? $request->json('emoji') ?? ''));
        $allowed = ['👍', '❤️', '😂', '😮', '😢', '🙏', '🔥'];
        if (!in_array($emoji, $allowed, true)) {
            return $this->json(['error' => 'Unsupported reaction emoji.'], 422);
        }

        try {
            $pdo = Database::getInstance()->getPdo();
            $exists = $pdo->prepare("SELECT id FROM `{$msgTable}` WHERE id = :mid LIMIT 1");
            $exists->execute([':mid' => $messageId]);
            if (!$exists->fetchColumn()) {
                return $this->json(['error' => 'Message not found.'], 404);
            }

            $chk = $pdo->prepare(
                "SELECT id FROM `{$reactTable}` WHERE message_id = :mid AND user_id = :uid AND emoji = :em LIMIT 1"
            );
            $chk->execute([':mid' => $messageId, ':uid' => $userId, ':em' => $emoji]);
            $rid = $chk->fetchColumn();
            if ($rid) {
                $pdo->prepare("DELETE FROM `{$reactTable}` WHERE id = :id")->execute([':id' => (int) $rid]);
            } else {
                $pdo->prepare(
                    "INSERT INTO `{$reactTable}` (message_id, user_id, emoji, created_at) VALUES (:mid, :uid, :em, NOW())"
                )->execute([':mid' => $messageId, ':uid' => $userId, ':em' => $emoji]);
            }

            $reactions = self::loadReactionsForMessages($pdo, $reactTable, [$messageId], $userId)[$messageId] ?? [];
            return $this->json(['ok' => true, 'message_id' => $messageId, 'reactions' => $reactions]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not update reaction.'], 500);
        }
    }

    public function editDm(Request $request, string|int $messageId): Response
    {
        return $this->editMessage('direct_messages', 'sender_id', (int) $messageId, $request);
    }

    public function editGroup(Request $request, string|int $messageId): Response
    {
        return $this->editMessage('community_messages', 'user_id', (int) $messageId, $request);
    }

    private function editMessage(string $table, string $ownerCol, int $messageId, Request $request): Response
    {
        if (!auth()->check()) return $this->json(['error' => 'Unauthorized'], 401);
        $userId = (int) auth()->id();
        $text = trim((string) ($request->post('message') ?? $request->json('message') ?? ''));
        if ($text === '' || mb_strlen($text) > 1000) {
            return $this->json(['error' => 'Message must be between 1 and 1000 characters.'], 422);
        }

        try {
            $pdo = Database::getInstance()->getPdo();
            $stmt = $pdo->prepare(
                "UPDATE `{$table}` SET message = :msg, edited_at = NOW() WHERE id = :id AND `{$ownerCol}` = :uid AND deleted_at IS NULL"
            );
            $stmt->execute([':msg' => $text, ':id' => $messageId, ':uid' => $userId]);
            if ($stmt->rowCount() === 0) {
                return $this->json(['error' => 'Message not found or cannot be edited.'], 403);
            }
            return $this->json(['ok' => true, 'id' => $messageId, 'message' => $text, 'edited' => true]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not edit message.'], 500);
        }
    }

    public function deleteDm(Request $request, string|int $messageId): Response
    {
        return $this->deleteMessage('direct_messages', 'sender_id', (int) $messageId);
    }

    public function deleteGroup(Request $request, string|int $messageId): Response
    {
        return $this->deleteMessage('community_messages', 'user_id', (int) $messageId);
    }

    private function deleteMessage(string $table, string $ownerCol, int $messageId): Response
    {
        if (!auth()->check()) return $this->json(['error' => 'Unauthorized'], 401);
        $userId = (int) auth()->id();
        try {
            $pdo = Database::getInstance()->getPdo();
            $stmt = $pdo->prepare(
                "UPDATE `{$table}` SET deleted_at = NOW(), message = '', attachment_url = NULL WHERE id = :id AND `{$ownerCol}` = :uid"
            );
            $stmt->execute([':id' => $messageId, ':uid' => $userId]);
            if ($stmt->rowCount() === 0) {
                return $this->json(['error' => 'Message not found or cannot be deleted.'], 403);
            }
            return $this->json(['ok' => true, 'id' => $messageId, 'deleted' => true]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not delete message.'], 500);
        }
    }

    /**
     * Load grouped reaction pills for a batch of message IDs.
     *
     * @param int[] $messageIds
     * @return array<int, array<int, array{emoji:string,count:int,mine:bool}>>
     */
    public static function loadReactionsForMessages(\PDO $pdo, string $reactTable, array $messageIds, int $viewerId): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $messageIds))));
        if (empty($ids)) return [];
        $ph = implode(',', array_fill(0, count($ids), '?'));
        try {
            $stmt = $pdo->prepare(
                "SELECT message_id, emoji, COUNT(*) AS cnt, MAX(CASE WHEN user_id = ? THEN 1 ELSE 0 END) AS mine
                   FROM `{$reactTable}`
                  WHERE message_id IN ({$ph})
                  GROUP BY message_id, emoji"
            );
            $stmt->execute(array_merge([$viewerId], $ids));
            $map = [];
            foreach ($stmt->fetchAll(\PDO::FETCH_ASSOC) as $r) {
                $map[(int) $r['message_id']][] = [
                    'emoji' => (string) $r['emoji'],
                    'count' => (int) $r['cnt'],
                    'mine'  => (bool) $r['mine'],
                ];
            }
            return $map;
        } catch (\Throwable) {
            return [];
        }
    }

    /**
     * Resolve a shared entity card (post, business, event, store).
     */
    public static function resolveShareCard(?string $type, ?int $id): ?array
    {
        if (!$type || !$id) return null;
        try {
            return match ($type) {
                'post' => ($p = Post::find($id)) ? [
                    'type' => 'post', 'id' => $id, 'icon' => 'fa-newspaper',
                    'title' => $p->title ?: mb_substr(strip_tags((string) $p->content), 0, 60),
                    'subtitle' => 'Community Post', 'url' => '/home?post=' . $id,
                ] : null,
                'business' => ($b = Business::find($id)) ? [
                    'type' => 'business', 'id' => $id, 'icon' => 'fa-store',
                    'title' => $b->name, 'subtitle' => $b->category . ' • ' . $b->address,
                    'url' => '/businesses/' . $id,
                ] : null,
                'event' => ($e = Event::find($id)) ? [
                    'type' => 'event', 'id' => $id, 'icon' => 'fa-calendar-days',
                    'title' => $e->title, 'subtitle' => date('M j', strtotime((string) $e->event_date)) . ' • ' . $e->displayLocation(),
                    'url' => '/events?event=' . $id,
                ] : null,
                'store' => ($s = StoreItem::find($id)) ? [
                    'type' => 'store', 'id' => $id, 'icon' => 'fa-bag-shopping',
                    'title' => $s->title, 'subtitle' => $s->formattedPrice() . ' • ' . $s->location,
                    'url' => '/store/' . $id,
                ] : null,
                default => null,
            };
        } catch (\Throwable) {
            return null;
        }
    }
}
