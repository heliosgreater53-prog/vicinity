<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;
use App\Services\NotificationService;
use App\Services\PointsService;
use Core\Controller;
use Core\Database;
use Core\Request;
use Core\Response;

/**
 * AdminController – centralized Vicinity Administration & Moderation Center.
 */
class AdminController extends Controller
{
    private function logAudit(
        \PDO $pdo,
        int $adminId,
        string $action,
        ?string $targetType,
        ?int $targetId,
        string $summary,
        array $meta = []
    ): void {
        try {
            $pdo->prepare(
                "INSERT INTO admin_audit_logs (admin_id, action, target_type, target_id, summary, meta_json, created_at)
                 VALUES (:aid, :act, :tt, :tid, :sum, :mj, NOW())"
            )->execute([
                ':aid' => $adminId,
                ':act' => mb_substr($action, 0, 80),
                ':tt'  => $targetType !== null ? mb_substr($targetType, 0, 50) : null,
                ':tid' => $targetId,
                ':sum' => mb_substr($summary, 0, 255),
                ':mj'  => !empty($meta) ? json_encode($meta) : null,
            ]);
        } catch (\Throwable) {}
    }

    public function index(Request $request): Response
    {
        $pdo       = Database::getInstance()->getPdo();
        $me        = auth()->user();
        $scores    = PointsService::scoresByUser(null);
        $perks     = PointsService::getPerks(true);

        $stats = [
            'total_users'           => (int) $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
            'online_now'            => (int) $pdo->query("SELECT COUNT(*) FROM users WHERE last_seen_at IS NOT NULL AND last_seen_at >= DATE_SUB(NOW(), INTERVAL 5 MINUTE)")->fetchColumn(),
            'new_7d'                => (int) $pdo->query("SELECT COUNT(*) FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetchColumn(),
            'total_posts'           => (int) $pdo->query("SELECT COUNT(*) FROM posts WHERE deleted_at IS NULL")->fetchColumn(),
            'pending_reports'       => (int) $pdo->query("SELECT COUNT(*) FROM post_reports")->fetchColumn(),
            'pending_verifications' => (int) $pdo->query("SELECT COUNT(*) FROM verification_requests WHERE status = 'pending'")->fetchColumn(),
            'open_tickets'          => (int) $pdo->query("SELECT COUNT(*) FROM support_tickets WHERE status != 'closed'")->fetchColumn(),
            'active_store'          => (int) $pdo->query("SELECT COUNT(*) FROM store_items WHERE status = 'active'")->fetchColumn(),
            'active_giveaways'      => (int) $pdo->query("SELECT COUNT(*) FROM store_giveaways WHERE status = 'active'")->fetchColumn(),
            'active_pulse'          => (int) $pdo->query("SELECT COUNT(*) FROM pulse_alerts WHERE status = 'active'")->fetchColumn(),
            'pending_rewards'       => (int) $pdo->query("SELECT COUNT(*) FROM point_redemptions WHERE status = 'pending'")->fetchColumn(),
        ];

        $lgaBreakdown = $pdo->query(
            "SELECT COALESCE(NULLIF(TRIM(lga), ''), 'other') AS lga_slug, COUNT(*) AS cnt
               FROM users
              GROUP BY lga_slug
              ORDER BY cnt DESC
              LIMIT 10"
        )->fetchAll(\PDO::FETCH_ASSOC);

        $reports = $pdo->query(
            "SELECT pr.id, pr.post_id, pr.user_id AS reporter_id, pr.reason, pr.details, pr.created_at,
                    rep.name AS reporter_name,
                    p.title AS post_title, p.content AS post_content, p.media_url, p.deleted_at AS post_deleted_at,
                    p.user_id AS author_id, auth.name AS author_name, auth.email AS author_email
               FROM post_reports pr
               JOIN users rep ON rep.id = pr.user_id
               JOIN posts p ON p.id = pr.post_id
               JOIN users auth ON auth.id = p.user_id
              ORDER BY (p.deleted_at IS NULL) DESC, pr.created_at DESC
              LIMIT 60"
        )->fetchAll(\PDO::FETCH_ASSOC);

        $verifications = $pdo->query(
            "SELECT vr.*, u.name AS requester_name, u.email AS requester_email, u.is_verified AS user_is_verified,
                    b.name AS business_name, b.is_verified AS business_is_verified
               FROM verification_requests vr
               JOIN users u ON u.id = vr.user_id
               LEFT JOIN businesses b ON vr.entity_type = 'business' AND b.id = vr.entity_id
              ORDER BY FIELD(vr.status, 'pending', 'approved', 'rejected'), vr.is_priority DESC, vr.created_at DESC
              LIMIT 80"
        )->fetchAll(\PDO::FETCH_ASSOC);

        $userRows = $pdo->query(
            "SELECT id, name, handle, email, location, lga, role, is_verified, is_suspended, suspended_until, ban_reason, last_seen_at, created_at
               FROM users
              ORDER BY FIELD(role, 'admin', 'moderator', 'member'), created_at DESC
              LIMIT 150"
        )->fetchAll(\PDO::FETCH_ASSOC);

        $users = [];
        foreach ($userRows as $ur) {
            $uid  = (int) $ur['id'];
            $pts  = (int) ($scores[$uid]['points'] ?? 0);
            $tier = PointsService::tierForPoints($pts);
            $uObj = User::hydrate($ur);
            $users[] = array_merge($ur, [
                'community_label' => $uObj->communityLabel(),
                'lifetime_points' => $pts,
                'tier'            => $tier,
                'is_online'       => !empty($ur['last_seen_at']) && strtotime((string) $ur['last_seen_at']) >= (time() - 300),
            ]);
        }

        $redemptions = $pdo->query(
            "SELECT pr.*, u.name AS user_name, u.email AS user_email, sp.title AS perk_title, sp.effect_type
               FROM point_redemptions pr
               JOIN users u ON u.id = pr.user_id
               LEFT JOIN shop_perks sp ON sp.perk_key = pr.perk_key
              ORDER BY FIELD(pr.status, 'pending', 'fulfilled', 'cancelled'), pr.created_at DESC, pr.id DESC
              LIMIT 60"
        )->fetchAll(\PDO::FETCH_ASSOC);

        $tickets = $pdo->query(
            "SELECT st.*, r.name AS resolver_name
               FROM support_tickets st
               LEFT JOIN users r ON r.id = st.resolved_by
              ORDER BY FIELD(st.status, 'open', 'in_review', 'closed'), st.created_at DESC
              LIMIT 60"
        )->fetchAll(\PDO::FETCH_ASSOC);

        $newsItems = $pdo->query(
            "SELECT n.id, n.headline, n.category, n.area, n.is_breaking, n.helpful_count, n.created_at, u.name AS author_name
               FROM news_articles n
               JOIN users u ON u.id = n.user_id
              ORDER BY n.created_at DESC LIMIT 25"
        )->fetchAll(\PDO::FETCH_ASSOC);

        $pulseAlerts = $pdo->query(
            "SELECT pa.id, pa.category, pa.severity, pa.title, pa.area, pa.status, pa.still_count, pa.resolved_count, pa.created_at,
                    u.name AS author_name
               FROM pulse_alerts pa
               JOIN users u ON u.id = pa.user_id
              ORDER BY FIELD(pa.status, 'active', 'resolved'), pa.created_at DESC LIMIT 25"
        )->fetchAll(\PDO::FETCH_ASSOC);

        $storeItems = $pdo->query(
            "SELECT s.id, s.title, s.listing_type, s.price, s.category, s.status, s.boosted_until, s.created_at,
                    u.name AS seller_name
               FROM store_items s
               JOIN users u ON u.id = s.user_id
              ORDER BY s.created_at DESC LIMIT 25"
        )->fetchAll(\PDO::FETCH_ASSOC);

        $giveaways = $pdo->query(
            "SELECT g.id, g.title, g.prize_name, g.status, g.entry_mode, g.created_at, u.name AS host_name,
                    (SELECT COUNT(*) FROM store_giveaway_entries e WHERE e.giveaway_id = g.id) AS entries_count
               FROM store_giveaways g
               JOIN users u ON u.id = g.user_id
              ORDER BY FIELD(g.status, 'active', 'ended'), g.created_at DESC LIMIT 25"
        )->fetchAll(\PDO::FETCH_ASSOC);

        $auditLogs = $pdo->query(
            "SELECT l.*, u.name AS admin_name
               FROM admin_audit_logs l
               LEFT JOIN users u ON u.id = l.admin_id
              ORDER BY l.id DESC LIMIT 60"
        )->fetchAll(\PDO::FETCH_ASSOC);

        return $this->view('admin.index', [
            'title'         => 'Admin Dashboard – Vicinity',
            'me'            => $me,
            'stats'         => $stats,
            'lgaBreakdown'  => $lgaBreakdown,
            'reports'       => $reports,
            'verifications' => $verifications,
            'users'         => $users,
            'perks'         => array_values($perks),
            'redemptions'   => $redemptions,
            'tickets'       => $tickets,
            'newsItems'     => $newsItems,
            'pulseAlerts'   => $pulseAlerts,
            'storeItems'    => $storeItems,
            'giveaways'     => $giveaways,
            'auditLogs'     => $auditLogs,
            'lgaOptions'    => User::LGA_LABELS,
        ]);
    }

    // ── Moderation: Post Reports ──────────────────────────────────────────────

    public function resolveReport(Request $request, string|int $id): Response
    {
        $reportId = (int) $id;
        $action   = strtolower(trim((string) ($request->post('action') ?? $request->json('action') ?? 'dismiss')));
        $adminId  = (int) auth()->id();

        if (!in_array($action, ['dismiss', 'delete_post', 'suspend_author'], true)) {
            return $this->json(['error' => 'Invalid moderation action.'], 422);
        }

        try {
            $pdo  = Database::getInstance()->getPdo();
            $stmt = $pdo->prepare(
                "SELECT pr.id, pr.post_id, p.user_id AS author_id, p.title AS post_title, u.role AS author_role
                   FROM post_reports pr
                   JOIN posts p ON p.id = pr.post_id
                   JOIN users u ON u.id = p.user_id
                  WHERE pr.id = :id LIMIT 1"
            );
            $stmt->execute([':id' => $reportId]);
            $rep = $stmt->fetch(\PDO::FETCH_ASSOC);
            if (!$rep) {
                return $this->json(['error' => 'Report not found.'], 404);
            }

            $postId   = (int) $rep['post_id'];
            $authorId = (int) $rep['author_id'];

            if ($action === 'delete_post' || $action === 'suspend_author') {
                $pdo->prepare("UPDATE posts SET deleted_at = NOW(), updated_at = NOW() WHERE id = :pid")
                    ->execute([':pid' => $postId]);
                $pdo->prepare("DELETE FROM post_reports WHERE post_id = :pid")->execute([':pid' => $postId]);

                if ($action === 'suspend_author' && $authorId !== $adminId && ($rep['author_role'] ?? 'member') !== 'admin') {
                    $until = date('Y-m-d H:i:s', time() + 7 * 86400);
                    $pdo->prepare(
                        "UPDATE users SET is_suspended = 1, suspended_until = :u, ban_reason = :r WHERE id = :uid"
                    )->execute([
                        ':u'   => $until,
                        ':r'   => 'Post violated Vicinity Community Guidelines.',
                        ':uid' => $authorId,
                    ]);
                    $this->logAudit($pdo, $adminId, 'report_suspend', 'post', $postId, "Removed post #{$postId} and suspended author #{$authorId} for 7 days.");
                    return $this->json(['ok' => true, 'message' => 'Post removed and author suspended for 7 days.']);
                }

                NotificationService::notifyUser($authorId, [
                    'title'      => 'Post removed by moderation',
                    'message'    => 'One of your posts was removed after violating Vicinity Community Guidelines.',
                    'type'       => 'moderation_notice',
                    'category'   => 'system',
                    'icon'       => 'fa-solid fa-triangle-exclamation',
                    'icon_color' => '#dc2626',
                    'actor_id'   => $adminId,
                    'link'       => '/guidelines',
                ]);
                $this->logAudit($pdo, $adminId, 'report_delete_post', 'post', $postId, "Removed reported post #{$postId}.");
                return $this->json(['ok' => true, 'message' => 'Post removed and report cleared.']);
            }

            $pdo->prepare("DELETE FROM post_reports WHERE id = :id")->execute([':id' => $reportId]);
            $this->logAudit($pdo, $adminId, 'report_dismiss', 'post', $postId, "Dismissed report #{$reportId} on post #{$postId}.");
            return $this->json(['ok' => true, 'message' => 'Report dismissed.']);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not process report.'], 500);
        }
    }

    // ── Moderation: News, Pulse, Store & Giveaways ────────────────────────────

    public function moderateNews(Request $request, string|int $id): Response
    {
        $newsId  = (int) $id;
        $action  = strtolower(trim((string) ($request->post('action') ?? $request->json('action') ?? '')));
        $adminId = (int) auth()->id();

        try {
            $pdo = Database::getInstance()->getPdo();
            if ($action === 'unbreak') {
                $pdo->prepare("UPDATE news_articles SET is_breaking = 0 WHERE id = :id")->execute([':id' => $newsId]);
                $this->logAudit($pdo, $adminId, 'news_unbreak', 'news', $newsId, "Removed Breaking flag from news #{$newsId}.");
                return $this->json(['ok' => true, 'message' => 'Breaking flag removed.']);
            }
            if ($action === 'delete') {
                $pdo->prepare("DELETE FROM news_articles WHERE id = :id")->execute([':id' => $newsId]);
                $this->logAudit($pdo, $adminId, 'news_delete', 'news', $newsId, "Deleted news article #{$newsId}.");
                return $this->json(['ok' => true, 'message' => 'News article deleted.']);
            }
            return $this->json(['error' => 'Invalid news action.'], 422);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not update news article.'], 500);
        }
    }

    public function moderatePulse(Request $request, string|int $id): Response
    {
        $alertId = (int) $id;
        $action  = strtolower(trim((string) ($request->post('action') ?? $request->json('action') ?? '')));
        $adminId = (int) auth()->id();

        try {
            $pdo = Database::getInstance()->getPdo();
            if ($action === 'resolve') {
                $pdo->prepare("UPDATE pulse_alerts SET status = 'resolved', resolved_at = NOW() WHERE id = :id")->execute([':id' => $alertId]);
                $this->logAudit($pdo, $adminId, 'pulse_resolve', 'pulse', $alertId, "Marked utility alert #{$alertId} resolved.");
                return $this->json(['ok' => true, 'message' => 'Alert marked resolved.']);
            }
            if ($action === 'delete') {
                $pdo->prepare("DELETE FROM pulse_alerts WHERE id = :id")->execute([':id' => $alertId]);
                $this->logAudit($pdo, $adminId, 'pulse_delete', 'pulse', $alertId, "Deleted utility alert #{$alertId}.");
                return $this->json(['ok' => true, 'message' => 'Alert removed.']);
            }
            return $this->json(['error' => 'Invalid alert action.'], 422);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not update alert.'], 500);
        }
    }

    public function moderateStore(Request $request, string|int $id): Response
    {
        $itemId  = (int) $id;
        $action  = strtolower(trim((string) ($request->post('action') ?? $request->json('action') ?? '')));
        $adminId = (int) auth()->id();

        try {
            $pdo = Database::getInstance()->getPdo();
            if ($action === 'mark_sold') {
                $pdo->prepare("UPDATE store_items SET status = 'sold', updated_at = NOW() WHERE id = :id")->execute([':id' => $itemId]);
                $this->logAudit($pdo, $adminId, 'store_mark_sold', 'store', $itemId, "Marked store listing #{$itemId} as sold.");
                return $this->json(['ok' => true, 'message' => 'Listing closed (marked sold).']);
            }
            if ($action === 'delete') {
                $pdo->prepare("DELETE FROM store_items WHERE id = :id")->execute([':id' => $itemId]);
                $this->logAudit($pdo, $adminId, 'store_delete', 'store', $itemId, "Removed store listing #{$itemId}.");
                return $this->json(['ok' => true, 'message' => 'Store listing deleted.']);
            }
            return $this->json(['error' => 'Invalid store action.'], 422);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not update store listing.'], 500);
        }
    }

    public function moderateGiveaway(Request $request, string|int $id): Response
    {
        $gaId    = (int) $id;
        $action  = strtolower(trim((string) ($request->post('action') ?? $request->json('action') ?? '')));
        $adminId = (int) auth()->id();

        try {
            $pdo = Database::getInstance()->getPdo();
            if ($action === 'end') {
                $pdo->prepare("UPDATE store_giveaways SET status = 'ended', ended_at = NOW(), updated_at = NOW() WHERE id = :id")->execute([':id' => $gaId]);
                $this->logAudit($pdo, $adminId, 'giveaway_end', 'giveaway', $gaId, "Closed giveaway #{$gaId} early.");
                return $this->json(['ok' => true, 'message' => 'Giveaway ended.']);
            }
            if ($action === 'delete') {
                $pdo->prepare("DELETE FROM store_giveaways WHERE id = :id")->execute([':id' => $gaId]);
                $this->logAudit($pdo, $adminId, 'giveaway_delete', 'giveaway', $gaId, "Deleted giveaway #{$gaId}.");
                return $this->json(['ok' => true, 'message' => 'Giveaway removed.']);
            }
            return $this->json(['error' => 'Invalid giveaway action.'], 422);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not update giveaway.'], 500);
        }
    }

    // ── Verifications ─────────────────────────────────────────────────────────

    public function reviewVerification(Request $request, string|int $id): Response
    {
        $reqId    = (int) $id;
        $decision = strtolower(trim((string) ($request->post('decision') ?? $request->json('decision') ?? '')));
        $note     = trim((string) ($request->post('reviewer_note') ?? $request->json('reviewer_note') ?? ''));
        $adminId  = (int) auth()->id();

        if (!in_array($decision, ['approved', 'rejected'], true)) {
            return $this->json(['error' => 'Decision must be approved or rejected.'], 422);
        }

        try {
            $pdo  = Database::getInstance()->getPdo();
            $stmt = $pdo->prepare("SELECT * FROM verification_requests WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $reqId]);
            $vr = $stmt->fetch(\PDO::FETCH_ASSOC);
            if (!$vr) {
                return $this->json(['error' => 'Verification request not found.'], 404);
            }

            $pdo->prepare(
                "UPDATE verification_requests SET status = :st, reviewer_note = :note, reviewed_at = NOW(), updated_at = NOW() WHERE id = :id"
            )->execute([
                ':st'   => $decision,
                ':note' => $note !== '' ? $note : null,
                ':id'   => $reqId,
            ]);

            if ($vr['entity_type'] === 'business') {
                $pdo->prepare(
                    "UPDATE businesses SET is_verified = :v, verified_at = " . ($decision === 'approved' ? 'NOW()' : 'NULL') . " WHERE id = :eid"
                )->execute([':v' => $decision === 'approved' ? 1 : 0, ':eid' => (int) $vr['entity_id']]);
            } else {
                $pdo->prepare(
                    "UPDATE users SET is_verified = :v, verified_at = " . ($decision === 'approved' ? 'NOW()' : 'NULL') . " WHERE id = :eid"
                )->execute([':v' => $decision === 'approved' ? 1 : 0, ':eid' => (int) $vr['entity_id']]);
            }

            $targetLink = $vr['entity_type'] === 'business'
                ? '/businesses/' . (int) $vr['entity_id']
                : '/people/' . (int) $vr['entity_id'];

            NotificationService::notifyUser((int) $vr['user_id'], [
                'title'      => $decision === 'approved' ? 'Verification Approved!' : 'Verification Update',
                'message'    => $decision === 'approved'
                    ? 'Your ' . $vr['entity_type'] . ' now displays the official Vicinity Verified badge.'
                    : 'Your verification request was not approved.' . ($note !== '' ? " Note: {$note}" : ''),
                'type'       => 'verification_update',
                'category'   => 'system',
                'icon'       => $decision === 'approved' ? 'fa-solid fa-circle-check' : 'fa-solid fa-circle-xmark',
                'icon_color' => $decision === 'approved' ? '#0ea5e9' : '#ef4444',
                'actor_id'   => $adminId,
                'link'       => $targetLink,
            ]);

            $this->logAudit($pdo, $adminId, 'verification_' . $decision, (string) $vr['entity_type'], (int) $vr['entity_id'], ucfirst($decision) . " verification request #{$reqId}.");

            return $this->json([
                'ok'      => true,
                'status'  => $decision,
                'message' => $decision === 'approved' ? 'Verified badge granted!' : 'Request rejected.',
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not process verification request.'], 500);
        }
    }

    // ── Users & Roles ─────────────────────────────────────────────────────────

    public function updateUserRole(Request $request, string|int $id): Response
    {
        $me      = auth()->user();
        $adminId = (int) auth()->id();
        if (!$me || !$me->isAdmin()) {
            return $this->json(['error' => 'Only full admins can change user roles.'], 403);
        }

        $targetId = (int) $id;
        $role     = strtolower(trim((string) ($request->post('role') ?? $request->json('role') ?? '')));
        if (!in_array($role, ['member', 'moderator', 'admin'], true)) {
            return $this->json(['error' => 'Invalid role selected.'], 422);
        }
        if ($targetId === $adminId) {
            return $this->json(['error' => 'You cannot change your own role here.'], 422);
        }

        try {
            $pdo = Database::getInstance()->getPdo();
            $pdo->prepare("UPDATE users SET role = :r WHERE id = :id")->execute([':r' => $role, ':id' => $targetId]);
            $this->logAudit($pdo, $adminId, 'user_role', 'user', $targetId, "Updated user #{$targetId} role to {$role}.");
            return $this->json(['ok' => true, 'role' => $role, 'message' => "Role updated to " . ucfirst($role) . "."]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not update role.'], 500);
        }
    }

    public function toggleUserVerified(Request $request, string|int $id): Response
    {
        $targetId = (int) $id;
        $adminId  = (int) auth()->id();

        try {
            $pdo  = Database::getInstance()->getPdo();
            $stmt = $pdo->prepare("SELECT is_verified, name FROM users WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $targetId]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);
            if (!$row) {
                return $this->json(['error' => 'User not found.'], 404);
            }

            $next = !empty($row['is_verified']) ? 0 : 1;
            $pdo->prepare(
                "UPDATE users SET is_verified = :v, verified_at = " . ($next ? 'NOW()' : 'NULL') . " WHERE id = :id"
            )->execute([':v' => $next, ':id' => $targetId]);

            $this->logAudit($pdo, $adminId, 'user_verify', 'user', $targetId, ($next ? 'Verified' : 'Unverified') . " user #{$targetId} ({$row['name']}).");
            return $this->json([
                'ok'          => true,
                'is_verified' => (bool) $next,
                'message'     => $next ? 'Verified badge granted.' : 'Verified badge removed.',
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not update verified status.'], 500);
        }
    }

    public function suspendUser(Request $request, string|int $id): Response
    {
        $targetId = (int) $id;
        $adminId  = (int) auth()->id();
        $me       = auth()->user();

        if ($targetId === $adminId) {
            return $this->json(['error' => 'You cannot suspend your own account.'], 422);
        }

        $action = strtolower(trim((string) ($request->post('action') ?? $request->json('action') ?? 'suspend')));
        $days   = (int) ($request->post('days') ?? $request->json('days') ?? 7);
        $reason = trim((string) ($request->post('reason') ?? $request->json('reason') ?? 'Violation of Vicinity Community Guidelines.'));

        try {
            $pdo  = Database::getInstance()->getPdo();
            $stmt = $pdo->prepare("SELECT id, name, role FROM users WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $targetId]);
            $target = $stmt->fetch(\PDO::FETCH_ASSOC);
            if (!$target) {
                return $this->json(['error' => 'User not found.'], 404);
            }
            if (($target['role'] ?? 'member') === 'admin' && (!$me || !$me->isAdmin())) {
                return $this->json(['error' => 'Only admins can suspend another admin.'], 403);
            }

            if ($action === 'unban') {
                $pdo->prepare("UPDATE users SET is_suspended = 0, suspended_until = NULL, ban_reason = NULL WHERE id = :id")
                    ->execute([':id' => $targetId]);
                $this->logAudit($pdo, $adminId, 'user_unban', 'user', $targetId, "Lifted suspension on {$target['name']} (#{$targetId}).");
                return $this->json(['ok' => true, 'is_suspended' => false, 'message' => 'User suspension lifted.']);
            }

            $until = $days > 0 ? date('Y-m-d H:i:s', time() + min(365, $days) * 86400) : null;
            $pdo->prepare(
                "UPDATE users SET is_suspended = 1, suspended_until = :u, ban_reason = :r WHERE id = :id"
            )->execute([
                ':u'  => $until,
                ':r'  => mb_substr($reason !== '' ? $reason : 'Account suspended by admin.', 0, 500),
                ':id' => $targetId,
            ]);

            $durText = $days > 0 ? "{$days} days" : 'indefinitely';
            $this->logAudit($pdo, $adminId, 'user_suspend', 'user', $targetId, "Suspended {$target['name']} (#{$targetId}) {$durText}.");
            return $this->json([
                'ok'           => true,
                'is_suspended' => true,
                'message'      => "User suspended {$durText}.",
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not update suspension status.'], 500);
        }
    }

    public function adjustUserPoints(Request $request, string|int $id): Response
    {
        $targetId = (int) $id;
        $adminId  = (int) auth()->id();
        $delta    = (int) ($request->post('delta') ?? $request->json('delta') ?? 0);
        $reason   = trim((string) ($request->post('reason') ?? $request->json('reason') ?? ''));

        if ($delta === 0 || abs($delta) > 10000) {
            return $this->json(['error' => 'Point adjustment must be between -10000 and +10000 (non-zero).'], 422);
        }
        if ($reason === '') {
            $reason = $delta > 0 ? 'Community bonus awarded by admin' : 'Points adjusted by moderation';
        }

        try {
            $pdo = Database::getInstance()->getPdo();
            $chk = $pdo->prepare("SELECT name FROM users WHERE id = :id LIMIT 1");
            $chk->execute([':id' => $targetId]);
            $name = $chk->fetchColumn();
            if (!$name) {
                return $this->json(['error' => 'User not found.'], 404);
            }

            $pdo->prepare(
                "INSERT INTO point_adjustments (user_id, admin_id, delta, reason, created_at)
                 VALUES (:uid, :aid, :d, :r, NOW())"
            )->execute([
                ':uid' => $targetId,
                ':aid' => $adminId,
                ':d'   => $delta,
                ':r'   => mb_substr($reason, 0, 255),
            ]);

            $sign = $delta > 0 ? '+' : '';
            NotificationService::notifyUser($targetId, [
                'title'      => ($delta > 0 ? 'Bonus Points Awarded!' : 'Points Adjusted'),
                'message'    => "{$sign}{$delta} Vicinity Points: {$reason}",
                'type'       => 'points_adjust',
                'category'   => 'system',
                'icon'       => 'fa-solid fa-coins',
                'icon_color' => $delta > 0 ? '#f59e0b' : '#ef4444',
                'actor_id'   => $adminId,
                'link'       => '/points',
            ]);

            $this->logAudit($pdo, $adminId, 'points_adjust', 'user', $targetId, "{$sign}{$delta} pts for {$name} (#{$targetId}): {$reason}");

            $summary = PointsService::summaryForUser($targetId);
            return $this->json([
                'ok'      => true,
                'message' => "{$sign}{$delta} pts applied to {$name}.",
                'summary' => $summary,
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not adjust points.'], 500);
        }
    }

    // ── Point Shop Catalog & Fulfillment ──────────────────────────────────────

    public function savePerk(Request $request): Response
    {
        $adminId     = (int) auth()->id();
        $perkId      = (int) ($request->post('id') ?? $request->json('id') ?? 0);
        $title       = trim((string) ($request->post('title') ?? $request->json('title') ?? ''));
        $description = trim((string) ($request->post('description') ?? $request->json('description') ?? ''));
        $cost        = max(1, (int) ($request->post('cost') ?? $request->json('cost') ?? 50));
        $category    = trim((string) ($request->post('category') ?? $request->json('category') ?? 'Rewards'));
        $icon        = trim((string) ($request->post('icon') ?? $request->json('icon') ?? 'fa-gift'));
        $effectType  = strtolower(trim((string) ($request->post('effect_type') ?? $request->json('effect_type') ?? 'custom_reward')));
        $durRaw      = $request->post('duration_hours') ?? $request->json('duration_hours') ?? null;
        $durationHrs = ($durRaw !== null && $durRaw !== '') ? max(1, (int) $durRaw) : null;
        $flairVal    = trim((string) ($request->post('flair_value') ?? $request->json('flair_value') ?? ''));
        $rewardCode  = trim((string) ($request->post('reward_code') ?? $request->json('reward_code') ?? ''));
        $stockRaw    = $request->post('stock_limit') ?? $request->json('stock_limit') ?? null;
        $stockLimit  = ($stockRaw !== null && $stockRaw !== '') ? max(1, (int) $stockRaw) : null;
        $isActive    = (int) ($request->post('is_active') ?? $request->json('is_active') ?? 1) ? 1 : 0;

        $validEffects = ['boost_store', 'boost_post', 'giveaway_multiplier', 'verify_fast_track', 'avatar_flair', 'custom_reward'];
        if (!in_array($effectType, $validEffects, true)) {
            $effectType = 'custom_reward';
        }
        if (mb_strlen($title) < 2 || mb_strlen($description) < 4) {
            return $this->json(['error' => 'Please enter a perk title and description.'], 422);
        }

        if (!str_starts_with($icon, 'fa-')) {
            $icon = 'fa-gift';
        }

        try {
            $pdo = Database::getInstance()->getPdo();
            if ($perkId > 0) {
                $pdo->prepare(
                    "UPDATE shop_perks
                        SET title = :t, description = :d, cost = :c, category = :cat, icon = :ic,
                            effect_type = :ef, duration_hours = :dh, flair_value = :fv,
                            reward_code = :rc, stock_limit = :sl, is_active = :act, updated_at = NOW()
                      WHERE id = :id"
                )->execute([
                    ':t'   => mb_substr($title, 0, 140),
                    ':d'   => mb_substr($description, 0, 500),
                    ':c'   => $cost,
                    ':cat' => mb_substr($category ?: 'Rewards', 0, 60),
                    ':ic'  => mb_substr($icon, 0, 80),
                    ':ef'  => $effectType,
                    ':dh'  => $durationHrs,
                    ':fv'  => $flairVal !== '' ? mb_substr($flairVal, 0, 40) : null,
                    ':rc'  => $rewardCode !== '' ? mb_substr($rewardCode, 0, 160) : null,
                    ':sl'  => $stockLimit,
                    ':act' => $isActive,
                    ':id'  => $perkId,
                ]);
                $this->logAudit($pdo, $adminId, 'perk_update', 'shop_perk', $perkId, "Updated Point Shop perk \"{$title}\" ({$cost} pts).");
                return $this->json(['ok' => true, 'message' => 'Perk updated!']);
            }

            $slug = strtolower(trim((string) preg_replace('/[^a-z0-9]+/i', '_', $title), '_'));
            if ($slug === '') $slug = 'perk';
            $perkKey = mb_substr($slug, 0, 50) . '_' . substr((string) time(), -4);
            $maxSort = (int) $pdo->query("SELECT COALESCE(MAX(sort_order), 0) FROM shop_perks")->fetchColumn();

            $pdo->prepare(
                "INSERT INTO shop_perks
                 (perk_key, title, description, cost, category, icon, effect_type, duration_hours, flair_value, reward_code, stock_limit, is_active, sort_order, created_at, updated_at)
                 VALUES (:pk, :t, :d, :c, :cat, :ic, :ef, :dh, :fv, :rc, :sl, :act, :so, NOW(), NOW())"
            )->execute([
                ':pk'  => $perkKey,
                ':t'   => mb_substr($title, 0, 140),
                ':d'   => mb_substr($description, 0, 500),
                ':c'   => $cost,
                ':cat' => mb_substr($category ?: 'Rewards', 0, 60),
                ':ic'  => mb_substr($icon, 0, 80),
                ':ef'  => $effectType,
                ':dh'  => $durationHrs,
                ':fv'  => $flairVal !== '' ? mb_substr($flairVal, 0, 40) : null,
                ':rc'  => $rewardCode !== '' ? mb_substr($rewardCode, 0, 160) : null,
                ':sl'  => $stockLimit,
                ':act' => $isActive,
                ':so'  => $maxSort + 1,
            ]);
            $newId = (int) $pdo->lastInsertId();
            $this->logAudit($pdo, $adminId, 'perk_create', 'shop_perk', $newId, "Created Point Shop perk \"{$title}\" ({$cost} pts).");
            return $this->json(['ok' => true, 'id' => $newId, 'message' => "Perk \"{$title}\" added to the Point Shop!"], 201);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not save perk.'], 500);
        }
    }

    public function togglePerk(Request $request, string|int $id): Response
    {
        $perkId  = (int) $id;
        $adminId = (int) auth()->id();

        try {
            $pdo  = Database::getInstance()->getPdo();
            $stmt = $pdo->prepare("SELECT title, is_active FROM shop_perks WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $perkId]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);
            if (!$row) {
                return $this->json(['error' => 'Perk not found.'], 404);
            }
            $next = !empty($row['is_active']) ? 0 : 1;
            $pdo->prepare("UPDATE shop_perks SET is_active = :a, updated_at = NOW() WHERE id = :id")
                ->execute([':a' => $next, ':id' => $perkId]);
            $this->logAudit($pdo, $adminId, 'perk_toggle', 'shop_perk', $perkId, ($next ? 'Enabled' : 'Disabled') . " perk \"{$row['title']}\".");
            return $this->json(['ok' => true, 'is_active' => (bool) $next, 'message' => $next ? 'Perk enabled.' : 'Perk paused.']);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not toggle perk.'], 500);
        }
    }

    public function fulfillRedemption(Request $request, string|int $id): Response
    {
        $redId   = (int) $id;
        $adminId = (int) auth()->id();
        $action  = strtolower(trim((string) ($request->post('action') ?? $request->json('action') ?? 'fulfill')));

        if (!in_array($action, ['fulfill', 'cancel'], true)) {
            return $this->json(['error' => 'Invalid action.'], 422);
        }

        try {
            $pdo  = Database::getInstance()->getPdo();
            $stmt = $pdo->prepare("SELECT * FROM point_redemptions WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $redId]);
            $rd = $stmt->fetch(\PDO::FETCH_ASSOC);
            if (!$rd) {
                return $this->json(['error' => 'Redemption record not found.'], 404);
            }

            $newStatus = $action === 'fulfill' ? 'fulfilled' : 'cancelled';
            $pdo->prepare(
                "UPDATE point_redemptions SET status = :st, fulfilled_by = :aid, fulfilled_at = NOW() WHERE id = :id"
            )->execute([':st' => $newStatus, ':aid' => $adminId, ':id' => $redId]);

            NotificationService::notifyUser((int) $rd['user_id'], [
                'title'      => $action === 'fulfill' ? 'Reward Fulfilled!' : 'Reward Refunded',
                'message'    => $action === 'fulfill'
                    ? "Your Point Shop reward ({$rd['perk_key']}) has been marked fulfilled by an admin!"
                    : "Your Point Shop claim ({$rd['perk_key']}) was cancelled and {$rd['cost']} pts were refunded.",
                'type'       => 'points_reward',
                'category'   => 'system',
                'icon'       => $action === 'fulfill' ? 'fa-solid fa-gift' : 'fa-solid fa-rotate-left',
                'icon_color' => $action === 'fulfill' ? '#16a34a' : '#f59e0b',
                'actor_id'   => $adminId,
                'link'       => '/points',
            ]);

            $this->logAudit($pdo, $adminId, 'redemption_' . $action, 'point_redemption', $redId, ucfirst($action) . " redemption #{$redId} ({$rd['perk_key']}).");
            return $this->json(['ok' => true, 'status' => $newStatus, 'message' => $action === 'fulfill' ? 'Marked fulfilled!' : 'Cancelled & points refunded.']);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not update redemption.'], 500);
        }
    }

    // ── Support Tickets Inbox ─────────────────────────────────────────────────

    public function updateTicket(Request $request, string|int $id): Response
    {
        $ticketId = (int) $id;
        $adminId  = (int) auth()->id();
        $status   = strtolower(trim((string) ($request->post('status') ?? $request->json('status') ?? '')));
        $note     = trim((string) ($request->post('admin_note') ?? $request->json('admin_note') ?? ''));

        if (!in_array($status, ['open', 'in_review', 'closed'], true)) {
            return $this->json(['error' => 'Invalid ticket status.'], 422);
        }

        try {
            $pdo  = Database::getInstance()->getPdo();
            $stmt = $pdo->prepare("SELECT * FROM support_tickets WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $ticketId]);
            $ticket = $stmt->fetch(\PDO::FETCH_ASSOC);
            if (!$ticket) {
                return $this->json(['error' => 'Support ticket not found.'], 404);
            }

            $pdo->prepare(
                "UPDATE support_tickets
                    SET status = :st,
                        admin_note = :note,
                        resolved_by = " . ($status === 'closed' ? ':aid' : 'NULL') . ",
                        resolved_at = " . ($status === 'closed' ? 'NOW()' : 'NULL') . "
                  WHERE id = :id"
            )->execute(array_merge([
                ':st'   => $status,
                ':note' => $note !== '' ? $note : null,
                ':id'   => $ticketId,
            ], $status === 'closed' ? [':aid' => $adminId] : []));

            if (!empty($ticket['user_id']) && ($status === 'closed' || $note !== '')) {
                NotificationService::notifyUser((int) $ticket['user_id'], [
                    'title'      => 'Support Update: ' . $ticket['subject'],
                    'message'    => 'Ticket status is now ' . str_replace('_', ' ', $status) . ($note !== '' ? " — \"{$note}\"" : '.'),
                    'type'       => 'support_update',
                    'category'   => 'system',
                    'icon'       => 'fa-solid fa-headset',
                    'icon_color' => '#26a65b',
                    'actor_id'   => $adminId,
                    'link'       => '/help',
                ]);
            }

            $this->logAudit($pdo, $adminId, 'ticket_update', 'support_ticket', $ticketId, "Updated support ticket #{$ticketId} -> {$status}.");
            return $this->json(['ok' => true, 'status' => $status, 'message' => 'Ticket updated.']);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not update support ticket.'], 500);
        }
    }

    // ── Broadcast Announcements ───────────────────────────────────────────────

    public function broadcast(Request $request): Response
    {
        $adminId = (int) auth()->id();
        $target  = strtolower(trim((string) ($request->post('target') ?? $request->json('target') ?? 'all')));
        $title   = trim((string) ($request->post('title') ?? $request->json('title') ?? ''));
        $message = trim((string) ($request->post('message') ?? $request->json('message') ?? ''));
        $link    = trim((string) ($request->post('link') ?? $request->json('link') ?? '/home'));

        if (mb_strlen($title) < 3 || mb_strlen($message) < 5) {
            return $this->json(['error' => 'Please enter an announcement title and message.'], 422);
        }
        if ($link === '' || !str_starts_with($link, '/')) {
            $link = '/home';
        }

        try {
            $pdo = Database::getInstance()->getPdo();
            if ($target === 'all' || $target === '') {
                $userIds = array_map('intval', $pdo->query(
                    "SELECT id FROM users WHERE is_suspended = 0"
                )->fetchAll(\PDO::FETCH_COLUMN));
                $scopeLabel = 'All Neighbors';
            } else {
                $stmt = $pdo->prepare(
                    "SELECT id FROM users WHERE is_suspended = 0 AND LOWER(TRIM(COALESCE(lga, ''))) = :lga"
                );
                $stmt->execute([':lga' => $target]);
                $userIds = array_map('intval', $stmt->fetchAll(\PDO::FETCH_COLUMN));
                $scopeLabel = User::LGA_LABELS[$target] ?? $target;
            }

            if (empty($userIds)) {
                return $this->json(['error' => 'No active users matched that audience.'], 422);
            }

            NotificationService::notifyUsers($userIds, [
                'title'      => $title,
                'message'    => $message,
                'type'       => 'admin_announcement',
                'category'   => 'system',
                'icon'       => 'fa-solid fa-bullhorn',
                'icon_color' => '#26a65b',
                'actor_id'   => $adminId,
                'link'       => $link,
            ]);

            $cnt = count($userIds);
            $this->logAudit($pdo, $adminId, 'broadcast', 'announcement', null, "Sent announcement \"{$title}\" to {$cnt} user(s) ({$scopeLabel}).");

            return $this->json([
                'ok'      => true,
                'sent_to' => $cnt,
                'message' => "Announcement sent to {$cnt} neighbor" . ($cnt === 1 ? '' : 's') . "!",
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not send announcement.'], 500);
        }
    }
}
