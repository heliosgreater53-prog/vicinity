<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\NotificationService;
use Core\Controller;
use Core\Database;
use Core\Request;
use Core\Response;

class NotificationController extends Controller
{
    public function index(Request $request): Response
    {
        $userId = (int) (auth()->id() ?? 0);
        $notifications = [];
        $unreadCount = 0;

        if ($userId > 0) {
            NotificationService::syncScheduledNotificationsForUser($userId);
            $notifications = NotificationService::listForUser($userId, 100);
            $unreadCount   = NotificationService::unreadCountForUser($userId);
        }

        return $this->view('notifications.index', [
            'title'         => 'Notifications – Vicinity',
            'notifications' => $notifications,
            'unreadCount'   => $unreadCount,
        ]);
    }

    /**
     * GET /api/notifications/feed
     * Used by global real-time JS polling across all pages.
     */
    public function feed(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $userId  = (int) auth()->id();
        $sinceId = max(0, (int) ($request->get('since_id') ?? 0));
        $limit   = max(1, min(100, (int) ($request->get('limit') ?? 50)));

        NotificationService::syncScheduledNotificationsForUser($userId);

        $notifications = NotificationService::listForUser($userId, $limit);
        $unreadCount   = NotificationService::unreadCountForUser($userId);
        $latestId      = !empty($notifications) ? (int) $notifications[0]['id'] : 0;

        $newNotifications = [];
        if ($sinceId > 0) {
            $newNotifications = array_values(array_filter(
                $notifications,
                fn (array $n): bool => !$n['read'] && (int) $n['id'] > $sinceId
            ));
            // Oldest -> newest so sequential toast slide-ins preserve chronology
            usort($newNotifications, fn (array $a, array $b): int => ((int) $a['id']) <=> ((int) $b['id']));
        } else {
            // On initial load, supply unread items ordered oldest -> newest (layout decides unseen via localStorage)
            $newNotifications = array_values(array_filter(
                $notifications,
                fn (array $n): bool => !$n['read']
            ));
            usort($newNotifications, fn (array $a, array $b): int => ((int) $a['id']) <=> ((int) $b['id']));
        }

        return $this->json([
            'ok'                => true,
            'unread_count'      => $unreadCount,
            'latest_id'         => $latestId,
            'notifications'     => $notifications,
            'new_notifications' => $newNotifications,
        ]);
    }

    /**
     * POST /api/notifications/:id/read
     */
    public function markRead(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $userId  = (int) auth()->id();
        $notifId = (int) $id;

        try {
            $pdo = Database::getInstance()->getPdo();
            $stmt = $pdo->prepare(
                "UPDATE notifications SET is_read = 1 WHERE id = :id AND user_id = :uid"
            );
            $stmt->execute([':id' => $notifId, ':uid' => $userId]);

            return $this->json([
                'ok'           => true,
                'id'           => $notifId,
                'read'         => true,
                'unread_count' => NotificationService::unreadCountForUser($userId),
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not mark notification as read.'], 500);
        }
    }

    /**
     * POST /api/notifications/:id/toggle
     */
    public function toggleRead(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $userId  = (int) auth()->id();
        $notifId = (int) $id;

        try {
            $pdo = Database::getInstance()->getPdo();
            $sel = $pdo->prepare(
                "SELECT is_read FROM notifications WHERE id = :id AND user_id = :uid LIMIT 1"
            );
            $sel->execute([':id' => $notifId, ':uid' => $userId]);
            $current = $sel->fetchColumn();

            if ($current === false) {
                return $this->json(['error' => 'Notification not found.'], 404);
            }

            $next = ((int) $current) === 1 ? 0 : 1;
            $pdo->prepare("UPDATE notifications SET is_read = :r WHERE id = :id AND user_id = :uid")
                ->execute([':r' => $next, ':id' => $notifId, ':uid' => $userId]);

            return $this->json([
                'ok'           => true,
                'id'           => $notifId,
                'read'         => $next === 1,
                'unread_count' => NotificationService::unreadCountForUser($userId),
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not toggle notification status.'], 500);
        }
    }

    /**
     * POST /api/notifications/read-all
     */
    public function apiMarkAllRead(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $userId = (int) auth()->id();

        try {
            $pdo = Database::getInstance()->getPdo();
            $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = :uid")
                ->execute([':uid' => $userId]);

            return $this->json([
                'ok'           => true,
                'unread_count' => 0,
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not mark notifications as read.'], 500);
        }
    }

    /**
     * POST /api/notifications/clear
     * Permanently removes every notification for the signed-in user.
     */
    public function clearAll(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $userId = (int) auth()->id();

        try {
            $pdo = Database::getInstance()->getPdo();
            $pdo->prepare("DELETE FROM notifications WHERE user_id = :uid")
                ->execute([':uid' => $userId]);

            return $this->json([
                'ok'           => true,
                'unread_count' => 0,
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not clear notifications.'], 500);
        }
    }

    public function markAllRead(): Response
    {
        $userId = (int) (auth()->id() ?? 0);
        if ($userId > 0) {
            try {
                Database::getInstance()->getPdo()
                    ->prepare("UPDATE `notifications` SET `is_read` = 1 WHERE `user_id` = ?")
                    ->execute([$userId]);
            } catch (\Throwable) {
                // ignore
            }
        }

        session()->flash('success', 'All notifications marked as read.');
        return $this->back();
    }
}
