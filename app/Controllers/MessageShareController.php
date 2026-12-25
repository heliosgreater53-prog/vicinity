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
    private const MAX_SIZE   = 12 * 1024 * 1024;
    private const ALLOWED_MIME = [
        'image/jpeg' => ['image', 'jpg'],
        'image/png'  => ['image', 'png'],
        'image/gif'  => ['image', 'gif'],
        'image/webp' => ['image', 'webp'],
        'application/pdf' => ['file', 'pdf'],
        'text/plain' => ['file', 'txt'],
        'audio/mpeg' => ['audio', 'mp3'],
        'audio/webm' => ['audio', 'webm'],
        'audio/ogg'  => ['audio', 'ogg'],
        'audio/mp4'  => ['audio', 'm4a'],
    ];

    public function uploadAttachment(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }
        $userId = (int) auth()->id();

        if (empty($_FILES['file']) || ($_FILES['file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return $this->json(['error' => 'No file uploaded.'], 422);
        }
        $file = $_FILES['file'];
        if (($file['size'] ?? 0) > self::MAX_SIZE) {
            return $this->json(['error' => 'File exceeds 12 MB limit.'], 422);
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = $finfo ? (string) finfo_file($finfo, $file['tmp_name']) : '';
        if ($finfo) finfo_close($finfo);

        if (!isset(self::ALLOWED_MIME[$mime])) {
            return $this->json(['error' => 'Supported files: JPG, PNG, GIF, WebP, PDF, TXT, MP3/OGG/WebM audio.'], 422);
        }

        [$kind, $ext] = self::ALLOWED_MIME[$mime];
        $uploadRoot = dirname(__DIR__, 2) . '/public/' . self::UPLOAD_DIR;
        if (!is_dir($uploadRoot)) {
            mkdir($uploadRoot, 0755, true);
        }

        $filename = 'chat_' . $userId . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $uploadRoot . '/' . $filename)) {
            return $this->json(['error' => 'Could not save attachment.'], 500);
        }

        return $this->json([
            'ok'              => true,
            'attachment_url'  => '/' . self::UPLOAD_DIR . '/' . $filename,
            'attachment_type' => $kind,
            'attachment_name' => basename((string) ($file['name'] ?? $filename)),
        ]);
    }

    public function setTyping(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }
        $userId   = (int) auth()->id();
        $scope    = strtolower(trim((string) ($request->post('scope') ?? $request->json('scope') ?? 'dm')));
        $targetId = (int) ($request->post('target_id') ?? $request->json('target_id') ?? 0);

        if (!in_array($scope, ['dm', 'group'], true) || $targetId <= 0) {
            return $this->json(['ok' => false], 422);
        }

        try {
            $pdo = Database::getInstance()->getPdo();
            $pdo->prepare(
                "INSERT INTO typing_states (user_id, scope, target_id, updated_at)
                 VALUES (:uid, :sc, :tid, NOW())
                 ON DUPLICATE KEY UPDATE updated_at = NOW()"
            )->execute([':uid' => $userId, ':sc' => $scope, ':tid' => $targetId]);
            return $this->json(['ok' => true]);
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
