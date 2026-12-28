<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Business;
use App\Services\NotificationService;
use Core\Controller;
use Core\Database;
use Core\Request;
use Core\Response;

class VerificationController extends Controller
{
    public function index(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->redirect('/login');
        }

        $userId      = (int) auth()->id();
        $currentUser = auth()->user();
        $isStaff     = $currentUser && $currentUser->isStaff();
        $pdo         = Database::getInstance()->getPdo();

        $myBizStmt = $pdo->prepare("SELECT id, name, category, is_verified, verified_at FROM businesses WHERE user_id = :uid ORDER BY id DESC");
        $myBizStmt->execute([':uid' => $userId]);
        $myBusinesses = $myBizStmt->fetchAll(\PDO::FETCH_ASSOC);

        if ($isStaff) {
            $reqStmt = $pdo->query(
                "SELECT vr.*, u.name AS requester_name, u.email AS requester_email, u.is_verified AS user_is_verified,
                        b.name AS business_name, b.is_verified AS business_is_verified
                   FROM verification_requests vr
                   JOIN users u ON u.id = vr.user_id
                   LEFT JOIN businesses b ON vr.entity_type = 'business' AND b.id = vr.entity_id
                  ORDER BY FIELD(vr.status, 'pending', 'approved', 'rejected'), vr.is_priority DESC, vr.created_at DESC"
            );
            $allRequests = $reqStmt->fetchAll(\PDO::FETCH_ASSOC);
        } else {
            $reqStmt = $pdo->prepare(
                "SELECT vr.*, u.name AS requester_name, u.email AS requester_email, u.is_verified AS user_is_verified,
                        b.name AS business_name, b.is_verified AS business_is_verified
                   FROM verification_requests vr
                   JOIN users u ON u.id = vr.user_id
                   LEFT JOIN businesses b ON vr.entity_type = 'business' AND b.id = vr.entity_id
                  WHERE vr.user_id = :uid
                  ORDER BY FIELD(vr.status, 'pending', 'approved', 'rejected'), vr.is_priority DESC, vr.created_at DESC"
            );
            $reqStmt->execute([':uid' => $userId]);
            $allRequests = $reqStmt->fetchAll(\PDO::FETCH_ASSOC);
        }

        $meStmt = $pdo->prepare("SELECT id, name, is_verified, verified_at FROM users WHERE id = :uid LIMIT 1");
        $meStmt->execute([':uid' => $userId]);
        $me = $meStmt->fetch(\PDO::FETCH_ASSOC) ?: [];

        return $this->view('verification.index', [
            'title'        => 'Verification Center – Vicinity',
            'myBusinesses' => $myBusinesses,
            'allRequests'  => $allRequests,
            'me'           => $me,
            'isStaff'      => $isStaff,
        ]);
    }

    public function submit(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $userId     = (int) auth()->id();
        $entityType = strtolower(trim((string) ($request->post('entity_type') ?? $request->json('entity_type') ?? 'user')));
        $entityId   = (int) ($request->post('entity_id') ?? $request->json('entity_id') ?? $userId);
        $note       = trim((string) ($request->post('evidence_note') ?? $request->json('evidence_note') ?? ''));
        $contact    = trim((string) ($request->post('contact_info') ?? $request->json('contact_info') ?? ''));

        if (!in_array($entityType, ['business', 'user'], true)) {
            return $this->json(['error' => 'Invalid verification type.'], 422);
        }
        if (mb_strlen($note) < 10) {
            return $this->json(['error' => 'Please provide at least 10 characters explaining your proof of identity or business ownership.'], 422);
        }

        try {
            $pdo = Database::getInstance()->getPdo();

            if ($entityType === 'business') {
                $biz = Business::find($entityId);
                if (!$biz || (int) $biz->user_id !== $userId) {
                    return $this->json(['error' => 'You can only request verification for a business you own.'], 403);
                }
                if ($biz->isVerified()) {
                    return $this->json(['error' => 'This business is already verified.'], 422);
                }
            } else {
                $entityId = $userId;
            }

            $chk = $pdo->prepare(
                "SELECT id FROM verification_requests WHERE entity_type = :et AND entity_id = :eid AND status = 'pending' LIMIT 1"
            );
            $chk->execute([':et' => $entityType, ':eid' => $entityId]);
            if ($chk->fetchColumn()) {
                return $this->json(['error' => 'A verification request is already pending for this listing.'], 422);
            }

            $pdo->prepare(
                "INSERT INTO verification_requests (user_id, entity_type, entity_id, evidence_note, contact_info, status, created_at, updated_at)
                 VALUES (:uid, :et, :eid, :note, :contact, 'pending', NOW(), NOW())"
            )->execute([
                ':uid'     => $userId,
                ':et'      => $entityType,
                ':eid'     => $entityId,
                ':note'    => $note,
                ':contact' => $contact !== '' ? $contact : null,
            ]);

            $id = (int) $pdo->lastInsertId();
            return $this->json([
                'ok'      => true,
                'id'      => $id,
                'message' => 'Verification request submitted! You can track or review it in the Verification Center.',
            ], 201);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not submit verification request.'], 500);
        }
    }

    public function review(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $reviewer = auth()->user();
        if (!$reviewer || !$reviewer->isStaff()) {
            return $this->json(['error' => 'Only administrators or moderators can approve verification requests.'], 403);
        }

        $reqId    = (int) $id;
        $decision = strtolower(trim((string) ($request->post('decision') ?? $request->json('decision') ?? '')));
        $note     = trim((string) ($request->post('reviewer_note') ?? $request->json('reviewer_note') ?? ''));

        if (!in_array($decision, ['approved', 'rejected'], true)) {
            return $this->json(['error' => 'Decision must be approved or rejected.'], 422);
        }

        try {
            $pdo = Database::getInstance()->getPdo();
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
                'actor_id'   => (int) auth()->id(),
                'link'       => $targetLink,
            ]);

            return $this->json([
                'ok'      => true,
                'status'  => $decision,
                'message' => $decision === 'approved' ? 'Verified badge granted!' : 'Request rejected.',
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not process verification decision.'], 500);
        }
    }
}
