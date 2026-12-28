<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\SavedItem;
use App\Services\NotificationService;
use App\Services\PollService;
use Core\Controller;
use Core\Database;
use Core\Request;
use Core\Response;

/**
 * GroupController – JSON API for group membership, chat, and presence.
 *
 * All endpoints require authentication; unauthenticated requests receive 401.
 *
 * Route parameters (:id) are injected by the router as the second argument
 * after $request, matching the framework's dispatch pattern.
 */
class GroupController extends Controller
{
    // ── Auth guard ────────────────────────────────────────────────────────────

    private function guard(): bool
    {
        return auth()->check();
    }

    // ── GET /api/groups/mine ──────────────────────────────────────────────────
    /**
     * Return only communities the current user is a member or admin of.
     */
    public function mine(Request $request): Response
    {
        if (!$this->guard()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $userId = (int) auth()->id();

        try {
            $db = Database::getInstance();

            $rows = $db->getPdo()->prepare(
                "SELECT c.id, c.name, c.category, c.description, c.privacy, c.banner,
                        c.members_count, cm.role
                   FROM communities c
                   JOIN community_members cm ON cm.community_id = c.id
                  WHERE cm.user_id = :uid
                  ORDER BY c.created_at DESC"
            );
            $rows->execute([':uid' => $userId]);
            $result = $rows->fetchAll(\PDO::FETCH_ASSOC);

            return $this->json($result);
        } catch (\Throwable $e) {
            return $this->json(['error' => 'Server error'], 500);
        }
    }

    // ── POST /api/groups/:id/join ─────────────────────────────────────────────
    /**
     * Join the authenticated user to a community and return its group posts.
     */
    public function join(Request $request, string|int $id): Response
    {
        if (!$this->guard()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $communityId = (int) $id;
        $userId      = (int) auth()->id();

        try {
            $db  = Database::getInstance();
            $pdo = $db->getPdo();

            $community = $db->table('communities')->find($communityId);
            if (!$community) {
                return $this->json(['error' => 'Group not found'], 404);
            }

            if ($this->isBanned($pdo, $communityId, $userId)) {
                return $this->json([
                    'ok'     => false,
                    'banned' => true,
                    'error'  => 'You cannot join this group because you were banned by the admin.',
                ], 403);
            }

            return $this->json($this->performJoin($pdo, $db, $communityId, $userId, $community));
        } catch (\Throwable $e) {
            return $this->json(['error' => 'Server error'], 500);
        }
    }

    // ── POST /api/groups/:id/leave ────────────────────────────────────────────
    /**
     * Remove the authenticated user from a community.
     */
    public function leave(Request $request, string|int $id): Response
    {
        if (!$this->guard()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $communityId = (int) $id;
        $userId      = (int) auth()->id();

        try {
            $db  = Database::getInstance();
            $pdo = $db->getPdo();

            $community = $db->table('communities')->find($communityId);
            if (!$community) {
                return $this->json(['error' => 'Group not found'], 404);
            }

            $del = $pdo->prepare(
                "DELETE FROM community_members WHERE community_id = :cid AND user_id = :uid"
            );
            $del->execute([':cid' => $communityId, ':uid' => $userId]);

            // Recalculate and update accurate member count
            $cntStmt = $pdo->prepare("SELECT COUNT(*) FROM community_members WHERE community_id = :cid");
            $cntStmt->execute([':cid' => $communityId]);
            $membersCount = (int) $cntStmt->fetchColumn();

            $db->table('communities')
                ->where('id', $communityId)
                ->update(['members_count' => $membersCount]);

            // Total joined groups for current user
            $myCntStmt = $pdo->prepare("SELECT COUNT(*) FROM community_members WHERE user_id = :uid");
            $myCntStmt->execute([':uid' => $userId]);
            $myGroupsCount = (int) $myCntStmt->fetchColumn();

            return $this->json([
                'ok'              => true,
                'joined'          => false,
                'community_id'    => $communityId,
                'members_count'   => $membersCount,
                'my_groups_count' => $myGroupsCount,
            ]);
        } catch (\Throwable $e) {
            return $this->json(['error' => 'Server error'], 500);
        }
    }

    // ── POST /api/groups/heartbeat ────────────────────────────────────────────
    /**
     * Update the authenticated user's last_seen_at to now (online presence).
     */
    public function heartbeat(Request $request): Response
    {
        if (!$this->guard()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        try {
            Database::getInstance()
                ->table('users')
                ->where('id', (int) auth()->id())
                ->update(['last_seen_at' => now()]);

            return $this->json(['ok' => true]);
        } catch (\Throwable) {
            return $this->json(['ok' => false]);
        }
    }

    // ── GET /api/groups/:id ───────────────────────────────────────────────────
    /**
     * Return basic group/community info plus the current user's role/moderation status.
     */
    public function show(Request $request, string|int $id): Response
    {
        if (!$this->guard()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $communityId = (int) $id;
        $userId      = (int) auth()->id();

        try {
            $db  = Database::getInstance();
            $pdo = $db->getPdo();
            $row = $db->table('communities')->find($communityId);

            if (!$row) {
                return $this->json(['error' => 'Group not found'], 404);
            }

            if ($this->isBanned($pdo, $communityId, $userId)) {
                return $this->json([
                    'banned' => true,
                    'error'  => 'You have been banned from this group.',
                ], 403);
            }

            $member = $this->getMembership($pdo, $communityId, $userId);
            $row['is_admin'] = $this->isAdmin($pdo, $communityId, $userId);
            $row['is_muted'] = $member ? (bool) $member['is_muted'] : false;
            $row['my_role']  = $member['role'] ?? null;

            return $this->json($row);
        } catch (\Throwable) {
            return $this->json(['error' => 'Server error'], 500);
        }
    }

    // ── GET /api/groups/:id/members ───────────────────────────────────────────
    /**
     * Return all members of a group with their role, online status, and mute state.
     * Admins also receive banned users for unban management.
     */
    public function members(Request $request, string|int $id): Response
    {
        if (!$this->guard()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $communityId = (int) $id;
        $userId      = (int) auth()->id();

        try {
            $pdo = Database::getInstance()->getPdo();

            if ($this->isBanned($pdo, $communityId, $userId)) {
                return $this->json(['banned' => true, 'error' => 'You have been banned from this group.'], 403);
            }

            $stmt = $pdo->prepare(
                "SELECT u.id, u.name, cm.role, cm.is_muted,
                        CASE
                          WHEN u.last_seen_at IS NOT NULL
                           AND u.last_seen_at >= DATE_SUB(NOW(), INTERVAL 5 MINUTE)
                          THEN 1 ELSE 0
                        END AS is_online
                   FROM community_members cm
                   JOIN users u ON u.id = cm.user_id
                  WHERE cm.community_id = :cid
                  ORDER BY
                        FIELD(cm.role, 'admin','moderator','member'),
                        is_online DESC,
                        u.name ASC"
            );
            $stmt->execute([':cid' => $communityId]);
            $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            $members = array_map(function (array $row): array {
                return [
                    'id'        => (int)  $row['id'],
                    'name'      =>        $row['name'],
                    'initials'  => strtoupper(substr($row['name'], 0, 2)),
                    'role'      =>        $row['role'],
                    'is_online' => (bool) $row['is_online'],
                    'is_muted'  => (bool) $row['is_muted'],
                ];
            }, $rows);

            $isAdmin     = $this->isAdmin($pdo, $communityId, $userId);
            $bannedUsers = [];

            if ($isAdmin) {
                $banStmt = $pdo->prepare(
                    "SELECT u.id, u.name, cb.created_at
                       FROM community_bans cb
                       JOIN users u ON u.id = cb.user_id
                      WHERE cb.community_id = :cid
                      ORDER BY cb.created_at DESC"
                );
                $banStmt->execute([':cid' => $communityId]);
                $bannedUsers = array_map(function (array $row): array {
                    return [
                        'id'       => (int) $row['id'],
                        'name'     =>       $row['name'],
                        'initials' => strtoupper(substr($row['name'], 0, 2)),
                    ];
                }, $banStmt->fetchAll(\PDO::FETCH_ASSOC));
            }

            return $this->json([
                'is_admin'     => $isAdmin,
                'members'      => $members,
                'banned_users' => $bannedUsers,
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Server error'], 500);
        }
    }

    // ── GET /api/groups/:id/messages ─────────────────────────────────────────
    /**
     * Return group chat messages (optionally only messages with id > ?since)
     * plus live moderation status (banned / is_muted) for the current user.
     */
    public function messages(Request $request, string|int $id): Response
    {
        if (!$this->guard()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $communityId = (int) $id;
        $userId      = (int) auth()->id();
        $since       = (int) ($request->get('since') ?? 0);

        try {
            $pdo = Database::getInstance()->getPdo();

            if ($this->isBanned($pdo, $communityId, $userId)) {
                return $this->json([
                    'banned'   => true,
                    'is_muted' => false,
                    'messages' => [],
                    'error'    => 'You have been banned from this group.',
                ], 403);
            }

            $member  = $this->getMembership($pdo, $communityId, $userId);
            $isMuted = $member ? (bool) $member['is_muted'] : false;

            $sql = "SELECT cm.id, cm.user_id, cm.message, cm.reply_to_id,
                           cm.attachment_url, cm.attachment_type, cm.attachment_name,
                           cm.share_type, cm.share_id, cm.edited_at, cm.deleted_at, cm.created_at,
                           u.name
                      FROM community_messages cm
                      JOIN users u ON u.id = cm.user_id
                     WHERE cm.community_id = :cid"
                 . ($since > 0 ? " AND cm.id > :since" : "")
                 . " ORDER BY cm.id ASC
                     LIMIT 50";

            $params = [':cid' => $communityId];
            if ($since > 0) {
                $params[':since'] = $since;
            }

            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            $msgIds = array_map(static fn (array $r): int => (int) $r['id'], $rows);
            $reactMap = MessageShareController::loadReactionsForMessages($pdo, 'community_message_reactions', $msgIds, $userId);
            $replyMap = [];
            foreach ($rows as $r) {
                $replyMap[(int) $r['id']] = [
                    'id'      => (int) $r['id'],
                    'name'    => $r['name'],
                    'message' => !empty($r['deleted_at']) ? 'Message deleted' : (string) $r['message'],
                ];
            }

            $typingNames = [];
            try {
                $tStmt = $pdo->prepare(
                    "SELECT u.name FROM typing_states ts
                       JOIN users u ON u.id = ts.user_id
                      WHERE ts.scope = 'group' AND ts.target_id = :cid AND ts.user_id != :uid
                        AND ts.updated_at >= DATE_SUB(NOW(), INTERVAL 6 SECOND)"
                );
                $tStmt->execute([':cid' => $communityId, ':uid' => $userId]);
                $typingNames = $tStmt->fetchAll(\PDO::FETCH_COLUMN);
            } catch (\Throwable) {}

            $messages = array_map(function (array $row) use ($reactMap, $replyMap): array {
                $id = (int) $row['id'];
                return [
                    'id'              => $id,
                    'user_id'         => (int) $row['user_id'],
                    'name'            => $row['name'],
                    'initials'        => strtoupper(substr($row['name'], 0, 2)),
                    'message'         => !empty($row['deleted_at']) ? '' : (string) $row['message'],
                    'deleted'         => !empty($row['deleted_at']),
                    'edited'          => !empty($row['edited_at']),
                    'reply_to'        => (!empty($row['reply_to_id']) && isset($replyMap[(int) $row['reply_to_id']])) ? $replyMap[(int) $row['reply_to_id']] : null,
                    'attachment_url'  => !empty($row['deleted_at']) ? null : ($row['attachment_url'] ?? null),
                    'attachment_type' => !empty($row['deleted_at']) ? null : ($row['attachment_type'] ?? null),
                    'attachment_name' => !empty($row['deleted_at']) ? null : ($row['attachment_name'] ?? null),
                    'share_card'      => MessageShareController::resolveShareCard($row['share_type'] ?? null, !empty($row['share_id']) ? (int) $row['share_id'] : null),
                    'reactions'       => $reactMap[$id] ?? [],
                    'created_at'      => $row['created_at'],
                    'time_ago'        => $this->timeAgo($row['created_at']),
                ];
            }, $rows);

            return $this->json([
                'banned'       => false,
                'is_muted'     => $isMuted,
                'typing_names' => $typingNames,
                'messages'     => $messages,
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Server error'], 500);
        }
    }

    // ── POST /api/groups/:id/messages ─────────────────────────────────────────
    /**
     * Send a new message to a group chatroom.
     */
    public function sendMessage(Request $request, string|int $id): Response
    {
        if (!$this->guard()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $text           = trim((string) ($request->post('message') ?? $request->json('message') ?? ''));
        $replyToId      = (int) ($request->post('reply_to_id') ?? $request->json('reply_to_id') ?? 0);
        $attachmentUrl  = trim((string) ($request->post('attachment_url') ?? $request->json('attachment_url') ?? ''));
        $attachmentType = trim((string) ($request->post('attachment_type') ?? $request->json('attachment_type') ?? ''));
        $attachmentName = trim((string) ($request->post('attachment_name') ?? $request->json('attachment_name') ?? ''));
        $shareType      = strtolower(trim((string) ($request->post('share_type') ?? $request->json('share_type') ?? '')));
        $shareId        = (int) ($request->post('share_id') ?? $request->json('share_id') ?? 0);

        if ($text === '' && $attachmentUrl === '' && ($shareType === '' || $shareId <= 0)) {
            return $this->json(['error' => 'Message cannot be empty'], 422);
        }
        if (mb_strlen($text) > 1000) {
            return $this->json(['error' => 'Message too long (max 1000 chars)'], 422);
        }

        $communityId = (int) $id;
        $userId      = (int) auth()->id();
        $createdAt   = now();

        try {
            $db  = Database::getInstance();
            $pdo = $db->getPdo();

            if (!$db->table('communities')->find($communityId)) {
                return $this->json(['error' => 'Group not found'], 404);
            }

            if ($this->isBanned($pdo, $communityId, $userId)) {
                return $this->json(['error' => 'You have been banned from this group.', 'banned' => true], 403);
            }

            $member = $this->getMembership($pdo, $communityId, $userId);
            if (!$member) {
                return $this->json(['error' => 'You must be a member of this group to chat.'], 403);
            }
            if ((bool) $member['is_muted']) {
                return $this->json(['error' => 'You are muted in this group and cannot send messages.', 'is_muted' => true], 403);
            }

            $newId = $db->table('community_messages')->insert([
                'community_id'    => $communityId,
                'user_id'         => $userId,
                'message'         => $text,
                'reply_to_id'     => $replyToId > 0 ? $replyToId : null,
                'attachment_url'  => $attachmentUrl !== '' ? $attachmentUrl : null,
                'attachment_type' => $attachmentType !== '' ? $attachmentType : null,
                'attachment_name' => $attachmentName !== '' ? $attachmentName : null,
                'share_type'      => in_array($shareType, ['post', 'business', 'event', 'store'], true) ? $shareType : null,
                'share_id'        => ($shareType !== '' && $shareId > 0) ? $shareId : null,
                'created_at'      => $createdAt,
            ]);

            $user = $db->table('users')->select('name')->find($userId);
            $name = $user['name'] ?? 'Unknown';

            return $this->json([
                'id'              => (int) $newId,
                'user_id'         => $userId,
                'name'            => $name,
                'initials'        => strtoupper(substr($name, 0, 2)),
                'message'         => $text,
                'deleted'         => false,
                'edited'          => false,
                'reply_to'        => null,
                'attachment_url'  => $attachmentUrl !== '' ? $attachmentUrl : null,
                'attachment_type' => $attachmentType !== '' ? $attachmentType : null,
                'attachment_name' => $attachmentName !== '' ? $attachmentName : null,
                'share_card'      => MessageShareController::resolveShareCard(
                    in_array($shareType, ['post', 'business', 'event', 'store'], true) ? $shareType : null,
                    $shareId > 0 ? $shareId : null
                ),
                'reactions'       => [],
                'created_at'      => $createdAt,
                'time_ago'        => 'Just now',
            ], 201);
        } catch (\Throwable) {
            return $this->json(['error' => 'Server error'], 500);
        }
    }

    // ── Moderation: Mute / Unmute / Ban / Unban ───────────────────────────────

    public function muteMember(Request $request, string|int $id, string|int $uid): Response
    {
        return $this->setMuteState((int) $id, (int) $uid, true);
    }

    public function unmuteMember(Request $request, string|int $id, string|int $uid): Response
    {
        return $this->setMuteState((int) $id, (int) $uid, false);
    }

    private function setMuteState(int $communityId, int $targetUserId, bool $mute): Response
    {
        if (!$this->guard()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $actorId = (int) auth()->id();

        try {
            $pdo = Database::getInstance()->getPdo();

            if (!$this->isAdmin($pdo, $communityId, $actorId)) {
                return $this->json(['error' => 'Only group admins can manage members.'], 403);
            }
            if ($targetUserId === $actorId) {
                return $this->json(['error' => 'Admins cannot mute themselves.'], 422);
            }

            $target = $this->getMembership($pdo, $communityId, $targetUserId);
            if (!$target) {
                return $this->json(['error' => 'Member not found in this group.'], 404);
            }
            if ($target['role'] === 'admin') {
                return $this->json(['error' => 'Cannot mute another admin.'], 422);
            }

            $stmt = $pdo->prepare(
                "UPDATE community_members SET is_muted = :muted WHERE community_id = :cid AND user_id = :uid"
            );
            $stmt->execute([
                ':muted' => $mute ? 1 : 0,
                ':cid'   => $communityId,
                ':uid'   => $targetUserId,
            ]);

            return $this->json(['ok' => true, 'user_id' => $targetUserId, 'is_muted' => $mute]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Server error'], 500);
        }
    }

    public function banMember(Request $request, string|int $id, string|int $uid): Response
    {
        if (!$this->guard()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $communityId  = (int) $id;
        $targetUserId = (int) $uid;
        $actorId      = (int) auth()->id();

        try {
            $db  = Database::getInstance();
            $pdo = $db->getPdo();

            if (!$this->isAdmin($pdo, $communityId, $actorId)) {
                return $this->json(['error' => 'Only group admins can ban members.'], 403);
            }
            if ($targetUserId === $actorId) {
                return $this->json(['error' => 'Admins cannot ban themselves.'], 422);
            }

            $target = $this->getMembership($pdo, $communityId, $targetUserId);
            if ($target && $target['role'] === 'admin') {
                return $this->json(['error' => 'Cannot ban another admin.'], 422);
            }

            $banStmt = $pdo->prepare(
                "INSERT INTO community_bans (community_id, user_id, banned_by, created_at)
                 VALUES (:cid, :uid, :by, NOW())
                 ON DUPLICATE KEY UPDATE banned_by = VALUES(banned_by), created_at = NOW()"
            );
            $banStmt->execute([':cid' => $communityId, ':uid' => $targetUserId, ':by' => $actorId]);

            $delMember = $pdo->prepare(
                "DELETE FROM community_members WHERE community_id = :cid AND user_id = :uid"
            );
            $delMember->execute([':cid' => $communityId, ':uid' => $targetUserId]);

            $delInv = $pdo->prepare(
                "DELETE FROM community_invitations WHERE community_id = :cid AND invitee_id = :uid"
            );
            $delInv->execute([':cid' => $communityId, ':uid' => $targetUserId]);

            $membersCount = $this->syncMembersCount($pdo, $db, $communityId);

            return $this->json([
                'ok'            => true,
                'user_id'       => $targetUserId,
                'members_count' => $membersCount,
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Server error'], 500);
        }
    }

    public function unbanMember(Request $request, string|int $id, string|int $uid): Response
    {
        if (!$this->guard()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $communityId  = (int) $id;
        $targetUserId = (int) $uid;
        $actorId      = (int) auth()->id();

        try {
            $pdo = Database::getInstance()->getPdo();

            if (!$this->isAdmin($pdo, $communityId, $actorId)) {
                return $this->json(['error' => 'Only group admins can unban users.'], 403);
            }

            $stmt = $pdo->prepare(
                "DELETE FROM community_bans WHERE community_id = :cid AND user_id = :uid"
            );
            $stmt->execute([':cid' => $communityId, ':uid' => $targetUserId]);

            return $this->json(['ok' => true, 'user_id' => $targetUserId]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Server error'], 500);
        }
    }

    // ── Invitations (Overlay Candidates, Send Invite, Real-Time Feed) ────────

    public function inviteCandidates(Request $request, string|int $id): Response
    {
        if (!$this->guard()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $communityId = (int) $id;
        $actorId     = (int) auth()->id();
        $q           = trim((string) $request->get('q', ''));

        try {
            $pdo = Database::getInstance()->getPdo();

            if (!$this->isAdmin($pdo, $communityId, $actorId)) {
                return $this->json(['error' => 'Only group admins can invite users.'], 403);
            }

            $params = [
                ':cid1' => $communityId,
                ':cid2' => $communityId,
                ':cid3' => $communityId,
                ':self' => $actorId,
            ];

            $whereSearch = '';
            if ($q !== '') {
                $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q);
                $like    = '%' . $escaped . '%';
                $whereSearch = " AND (u.name LIKE :q1 ESCAPE '\\\\' OR COALESCE(u.handle, '') LIKE :q2 ESCAPE '\\\\' OR u.email LIKE :q3 ESCAPE '\\\\')";
                $params[':q1'] = $like;
                $params[':q2'] = $like;
                $params[':q3'] = $like;
            }

            $sql = "SELECT u.id, u.name, u.handle, u.location, u.lga,
                           (cm.id IS NOT NULL) AS is_member,
                           (cb.id IS NOT NULL) AS is_banned,
                           (ci.status = 'pending') AS is_invited
                      FROM users u
                      LEFT JOIN community_members cm
                        ON cm.community_id = :cid1 AND cm.user_id = u.id
                      LEFT JOIN community_bans cb
                        ON cb.community_id = :cid2 AND cb.user_id = u.id
                      LEFT JOIN community_invitations ci
                        ON ci.community_id = :cid3 AND ci.invitee_id = u.id
                     WHERE u.id != :self {$whereSearch}
                     ORDER BY is_member ASC, u.name ASC
                     LIMIT 50";

            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            $users = array_map(function (array $row): array {
                return [
                    'id'         => (int)  $row['id'],
                    'name'       =>        $row['name'],
                    'handle'     =>        $row['handle'] ?: null,
                    'initials'   => strtoupper(substr($row['name'], 0, 2)),
                    'is_member'  => (bool) $row['is_member'],
                    'is_banned'  => (bool) $row['is_banned'],
                    'is_invited' => (bool) $row['is_invited'],
                ];
            }, $rows);

            return $this->json($users);
        } catch (\Throwable) {
            return $this->json(['error' => 'Server error'], 500);
        }
    }

    public function invite(Request $request, string|int $id): Response
    {
        if (!$this->guard()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $communityId = (int) $id;
        $actorId     = (int) auth()->id();
        $inviteeId   = (int) $request->post('user_id');

        if ($inviteeId <= 0) {
            return $this->json(['error' => 'Invalid user specified.'], 422);
        }

        try {
            $db  = Database::getInstance();
            $pdo = $db->getPdo();

            $community = $db->table('communities')->find($communityId);
            if (!$community) {
                return $this->json(['error' => 'Group not found'], 404);
            }
            if (!$this->isAdmin($pdo, $communityId, $actorId)) {
                return $this->json(['error' => 'Only group admins can invite users.'], 403);
            }
            if (!$db->table('users')->find($inviteeId)) {
                return $this->json(['error' => 'User not found'], 404);
            }
            if ($this->getMembership($pdo, $communityId, $inviteeId)) {
                return $this->json(['error' => 'User is already a member of this group.'], 422);
            }
            if ($this->isBanned($pdo, $communityId, $inviteeId)) {
                return $this->json(['error' => 'This user is banned from the group. Unban them first.'], 422);
            }

            $stmt = $pdo->prepare(
                "INSERT INTO community_invitations (community_id, inviter_id, invitee_id, status, created_at, updated_at)
                 VALUES (:cid, :inviter, :invitee, 'pending', NOW(), NOW())
                 ON DUPLICATE KEY UPDATE inviter_id = VALUES(inviter_id), status = 'pending', updated_at = NOW()"
            );
            $stmt->execute([
                ':cid'     => $communityId,
                ':inviter' => $actorId,
                ':invitee' => $inviteeId,
            ]);

            $inviter     = auth()->user();
            $inviterName = $inviter->name ?? 'A group admin';
            $groupName   = $community['name'] ?? 'Community Group';
            NotificationService::notifyUser($inviteeId, [
                'title'      => "Group invitation: {$groupName}",
                'message'    => "{$inviterName} invited you to join {$groupName}",
                'type'       => 'group_invite',
                'category'   => 'groups',
                'icon'       => 'fa-solid fa-envelope-open-text',
                'icon_color' => '#36a036',
                'actor_id'   => $actorId,
                'link'       => '/community#invitations',
            ]);

            return $this->json(['ok' => true, 'status' => 'pending', 'user_id' => $inviteeId]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Server error'], 500);
        }
    }

    public function invitations(Request $request): Response
    {
        if (!$this->guard()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $userId = (int) auth()->id();

        try {
            $pdo  = Database::getInstance()->getPdo();
            $stmt = $pdo->prepare(
                "SELECT ci.id, ci.community_id, ci.created_at,
                        c.name AS group_name, c.category, c.description, c.members_count,
                        u.name AS inviter_name
                   FROM community_invitations ci
                   JOIN communities c ON c.id = ci.community_id
                   JOIN users u ON u.id = ci.inviter_id
                  WHERE ci.invitee_id = :uid
                    AND ci.status = 'pending'
                  ORDER BY ci.updated_at DESC, ci.id DESC"
            );
            $stmt->execute([':uid' => $userId]);
            $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            $result = array_map(function (array $row): array {
                return [
                    'id'            => (int) $row['id'],
                    'community_id'  => (int) $row['community_id'],
                    'group_name'    => $row['group_name'],
                    'category'      => $row['category'],
                    'description'   => $row['description'] ?: 'You were invited to join this neighborhood circle.',
                    'members_count' => (int) ($row['members_count'] ?? 1),
                    'inviter_name'  => $row['inviter_name'],
                    'time_ago'      => $this->timeAgo($row['created_at']),
                ];
            }, $rows);

            return $this->json($result);
        } catch (\Throwable) {
            return $this->json(['error' => 'Server error'], 500);
        }
    }

    public function acceptInvitation(Request $request, string|int $id): Response
    {
        if (!$this->guard()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $inviteId = (int) $id;
        $userId   = (int) auth()->id();

        try {
            $db  = Database::getInstance();
            $pdo = $db->getPdo();

            $stmt = $pdo->prepare(
                "SELECT * FROM community_invitations WHERE id = :id AND invitee_id = :uid AND status = 'pending' LIMIT 1"
            );
            $stmt->execute([':id' => $inviteId, ':uid' => $userId]);
            $invite = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$invite) {
                return $this->json(['error' => 'Invitation not found'], 404);
            }

            $communityId = (int) $invite['community_id'];
            $community   = $db->table('communities')->find($communityId);
            if (!$community) {
                return $this->json(['error' => 'Group not found'], 404);
            }

            if ($this->isBanned($pdo, $communityId, $userId)) {
                return $this->json([
                    'ok'     => false,
                    'banned' => true,
                    'error'  => 'You cannot join this group because you were banned by the admin.',
                ], 403);
            }

            $upd = $pdo->prepare(
                "UPDATE community_invitations SET status = 'accepted', updated_at = NOW() WHERE id = :id"
            );
            $upd->execute([':id' => $inviteId]);

            $payload = $this->performJoin($pdo, $db, $communityId, $userId, $community);
            $payload['invitation_id'] = $inviteId;

            return $this->json($payload);
        } catch (\Throwable) {
            return $this->json(['error' => 'Server error'], 500);
        }
    }

    public function declineInvitation(Request $request, string|int $id): Response
    {
        if (!$this->guard()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $inviteId = (int) $id;
        $userId   = (int) auth()->id();

        try {
            $pdo  = Database::getInstance()->getPdo();
            $stmt = $pdo->prepare(
                "UPDATE community_invitations SET status = 'declined', updated_at = NOW()
                  WHERE id = :id AND invitee_id = :uid AND status = 'pending'"
            );
            $stmt->execute([':id' => $inviteId, ':uid' => $userId]);

            return $this->json(['ok' => true, 'invitation_id' => $inviteId]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Server error'], 500);
        }
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    private function performJoin(\PDO $pdo, Database $db, int $communityId, int $userId, array $community): array
    {
        $check = $pdo->prepare(
            "SELECT id FROM community_members WHERE community_id = :cid AND user_id = :uid LIMIT 1"
        );
        $check->execute([':cid' => $communityId, ':uid' => $userId]);
        $wasMember = (bool) $check->fetchColumn();

        if (!$wasMember) {
            $role = ((int) $community['user_id'] === $userId) ? 'admin' : 'member';
            $db->table('community_members')->insert([
                'community_id' => $communityId,
                'user_id'      => $userId,
                'role'         => $role,
                'is_muted'     => 0,
                'joined_at'    => now(),
            ]);

            $joinerRow  = $db->table('users')->select('name')->find($userId);
            $joinerName = $joinerRow['name'] ?? 'A neighbor';
            $groupName  = $community['name'] ?? 'your group';
            $admins     = NotificationService::groupAdminIds($communityId, $userId);
            NotificationService::notifyUsers($admins, [
                'title'      => "New member in {$groupName}",
                'message'    => "{$joinerName} joined your group",
                'type'       => 'group_join',
                'category'   => 'groups',
                'icon'       => 'fa-solid fa-user-plus',
                'icon_color' => '#36a036',
                'actor_id'   => $userId,
                'link'       => "/community?group={$communityId}",
            ]);
        }

        // Clear any pending invitation for this group
        $pdo->prepare(
            "UPDATE community_invitations SET status = 'accepted', updated_at = NOW()
              WHERE community_id = :cid AND invitee_id = :uid AND status = 'pending'"
        )->execute([':cid' => $communityId, ':uid' => $userId]);

        $membersCount = $this->syncMembersCount($pdo, $db, $communityId);

        $postsStmt = $pdo->prepare(
            "SELECT p.id, p.user_id, p.community_id, p.post_type, p.title, p.content,
                    p.media_url, p.video_url, p.document_url, p.document_name,
                    p.allow_comments, p.is_anonymous, p.likes_count, p.dislikes_count, p.comments_count, p.created_at, p.edited_at,
                    u.name AS author_name, u.handle AS author_handle,
                    c.name AS group_name,
                    pr.reaction AS _user_reaction,
                    (pp.id IS NOT NULL) AS _is_pinned,
                    (prep.id IS NOT NULL) AS _is_reported
               FROM posts p
               LEFT JOIN users u ON u.id = p.user_id
               LEFT JOIN communities c ON c.id = p.community_id
               LEFT JOIN post_reactions pr ON pr.post_id = p.id AND pr.user_id = :uid1
               LEFT JOIN post_pins pp ON pp.post_id = p.id AND pp.user_id = :uid2
               LEFT JOIN post_reports prep ON prep.post_id = p.id AND prep.user_id = :uid3
              WHERE p.feed = 'group' AND p.deleted_at IS NULL AND p.community_id = :cid
              ORDER BY (pp.id IS NOT NULL) DESC, p.created_at DESC, p.id DESC
              LIMIT 50"
        );
        $postsStmt->execute([
            ':uid1' => $userId,
            ':uid2' => $userId,
            ':uid3' => $userId,
            ':cid'  => $communityId,
        ]);
        $rawPosts = $postsStmt->fetchAll(\PDO::FETCH_ASSOC);

        $savedPostIds = SavedItem::savedIdsForUser($userId, 'post');
        $postIds      = array_map(static fn (array $p): int => (int) $p['id'], $rawPosts);
        $pollsByPost  = PollService::forPosts($postIds, $userId);

        $posts = array_map(function (array $p) use ($savedPostIds, $pollsByPost, $userId): array {
            $isAnon     = ((int) ($p['is_anonymous'] ?? 0)) === 1;
            $authorName = $isAnon ? 'Anonymous Neighbor' : ($p['author_name'] ?: 'Community Member');
            $typeKey    = strtolower(trim((string) ($p['post_type'] ?? 'general')));
            $pid        = (int) $p['id'];
            return [
                'id'              => $pid,
                'user_id'         => (int) $p['user_id'],
                'is_mine'         => (int) $p['user_id'] === $userId,
                'community_id'    => (int) $p['community_id'],
                'post_type'       => $typeKey,
                'post_type_label' => \App\Models\Post::TYPE_LABELS[$typeKey] ?? 'General',
                'title'           => $p['title'] ?? null,
                'author_name'     => $authorName,
                'author_handle'   => $isAnon ? null : ($p['author_handle'] ?: null),
                'initials'        => $isAnon ? '?' : strtoupper(substr($authorName, 0, 2)),
                'group_name'      => $p['group_name'] ?: '',
                'content'         => $p['content'],
                'media_url'       => $p['media_url'],
                'video_url'       => $p['video_url'] ?? null,
                'document_url'    => $p['document_url'] ?? null,
                'document_name'   => $p['document_name'] ?? null,
                'allow_comments'  => ((int) ($p['allow_comments'] ?? 1)) === 1,
                'is_anonymous'    => $isAnon,
                'likes_count'     => (int) ($p['likes_count'] ?? 0),
                'dislikes_count'  => (int) ($p['dislikes_count'] ?? 0),
                'user_reaction'   => $p['_user_reaction'] ?? null,
                'is_pinned'       => (bool) ($p['_is_pinned'] ?? false),
                'is_reported'     => (bool) ($p['_is_reported'] ?? false),
                'is_edited'       => !empty($p['edited_at']),
                'comments_count'  => (int) ($p['comments_count'] ?? 0),
                'is_saved'        => isset($savedPostIds[$pid]),
                'poll'            => $pollsByPost[$pid] ?? null,
                'created_at'      => $p['created_at'],
                'formatted_date'  => date('M j, Y', strtotime($p['created_at'])),
            ];
        }, $rawPosts);

        $myCntStmt = $pdo->prepare("SELECT COUNT(*) FROM community_members WHERE user_id = :uid");
        $myCntStmt->execute([':uid' => $userId]);
        $myGroupsCount = (int) $myCntStmt->fetchColumn();

        return [
            'ok'              => true,
            'joined'          => true,
            'community_id'    => $communityId,
            'members_count'   => $membersCount,
            'my_groups_count' => $myGroupsCount,
            'posts'           => $posts,
        ];
    }

    private function syncMembersCount(\PDO $pdo, Database $db, int $communityId): int
    {
        $cntStmt = $pdo->prepare("SELECT COUNT(*) FROM community_members WHERE community_id = :cid");
        $cntStmt->execute([':cid' => $communityId]);
        $membersCount = (int) $cntStmt->fetchColumn();

        $db->table('communities')
            ->where('id', $communityId)
            ->update(['members_count' => $membersCount]);

        return $membersCount;
    }

    private function getMembership(\PDO $pdo, int $communityId, int $userId): ?array
    {
        $stmt = $pdo->prepare(
            "SELECT id, role, is_muted FROM community_members WHERE community_id = :cid AND user_id = :uid LIMIT 1"
        );
        $stmt->execute([':cid' => $communityId, ':uid' => $userId]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    private function isAdmin(\PDO $pdo, int $communityId, int $userId): bool
    {
        $member = $this->getMembership($pdo, $communityId, $userId);
        return $member !== null && $member['role'] === 'admin';
    }

    private function isBanned(\PDO $pdo, int $communityId, int $userId): bool
    {
        $stmt = $pdo->prepare(
            "SELECT id FROM community_bans WHERE community_id = :cid AND user_id = :uid LIMIT 1"
        );
        $stmt->execute([':cid' => $communityId, ':uid' => $userId]);
        return (bool) $stmt->fetchColumn();
    }

    private function timeAgo(string $datetime): string
    {
        $diff = time() - strtotime($datetime);

        if ($diff < 60)   return 'Just now';
        if ($diff < 3600) return floor($diff / 60) . 'm ago';
        if ($diff < 86400) return floor($diff / 3600) . 'h ago';

        return date('M j', strtotime($datetime));
    }
}

