<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\NotificationService;
use App\Services\PointsService;
use Core\Controller;
use Core\Database;
use Core\Request;
use Core\Response;

class PointsController extends Controller
{
    public function index(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->redirect('/login');
        }

        $userId  = (int) auth()->id();
        $summary = PointsService::summaryForUser($userId);
        $pdo     = Database::getInstance()->getPdo();

        // Eligible targets for targeted perks
        $myStoreItems = [];
        $myPosts      = [];
        $myGiveaways  = [];
        $myPendingVer = null;
        $isVerified   = false;

        try {
            $uStmt = $pdo->prepare("SELECT is_verified FROM users WHERE id = :uid LIMIT 1");
            $uStmt->execute([':uid' => $userId]);
            $isVerified = ((int) $uStmt->fetchColumn()) === 1;

            $sStmt = $pdo->prepare(
                "SELECT id, title, price, listing_type, boosted_until
                   FROM store_items
                  WHERE user_id = :uid AND status = 'active'
                  ORDER BY created_at DESC LIMIT 30"
            );
            $sStmt->execute([':uid' => $userId]);
            $myStoreItems = $sStmt->fetchAll(\PDO::FETCH_ASSOC);

            $pStmt = $pdo->prepare(
                "SELECT id, title, content, boosted_until, created_at
                   FROM posts
                  WHERE user_id = :uid AND deleted_at IS NULL
                  ORDER BY created_at DESC LIMIT 30"
            );
            $pStmt->execute([':uid' => $userId]);
            $myPosts = $pStmt->fetchAll(\PDO::FETCH_ASSOC);

            $gStmt = $pdo->prepare(
                "SELECT g.id, g.title, g.prize_name, e.has_multiplier
                   FROM store_giveaway_entries e
                   JOIN store_giveaways g ON g.id = e.giveaway_id
                  WHERE e.user_id = :uid AND g.status = 'active'
                  ORDER BY g.created_at DESC"
            );
            $gStmt->execute([':uid' => $userId]);
            $myGiveaways = $gStmt->fetchAll(\PDO::FETCH_ASSOC);

            $vStmt = $pdo->prepare(
                "SELECT id, entity_type, is_priority
                   FROM verification_requests
                  WHERE user_id = :uid AND status = 'pending'
                  ORDER BY id DESC LIMIT 1"
            );
            $vStmt->execute([':uid' => $userId]);
            $myPendingVer = $vStmt->fetch(\PDO::FETCH_ASSOC) ?: null;
        } catch (\Throwable) {}

        return $this->view('points.index', [
            'title'        => 'Vicinity Point Shop – Rewards & Tiers',
            'summary'      => $summary,
            'perks'        => PointsService::getPerks(false),
            'rules'        => PointsService::EARNING_RULES,
            'myStoreItems' => $myStoreItems,
            'myPosts'      => $myPosts,
            'myGiveaways'  => $myGiveaways,
            'myPendingVer' => $myPendingVer,
            'isVerified'   => $isVerified,
        ]);
    }

    public function summaryApi(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }
        return $this->json([
            'ok'      => true,
            'summary' => PointsService::summaryForUser((int) auth()->id()),
        ]);
    }

    public function redeem(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $userId   = (int) auth()->id();
        $perkKey  = trim((string) ($request->post('perk_key') ?? $request->json('perk_key') ?? ''));
        $targetId = (int) ($request->post('target_id') ?? $request->json('target_id') ?? 0);

        $perks = PointsService::getPerks(false);
        $perk  = $perks[$perkKey] ?? null;
        if (!$perk) {
            return $this->json(['error' => 'This perk is unavailable or inactive.'], 422);
        }

        if ($perk['stock_limit'] !== null && (int) $perk['remaining_stock'] <= 0) {
            return $this->json(['error' => 'Sorry, this reward is currently out of stock!'], 422);
        }

        $cost    = (int) $perk['cost'];
        $summary = PointsService::summaryForUser($userId);
        if ((int) $summary['balance'] < $cost) {
            return $this->json([
                'error' => "You need {$cost} pts for this perk, but you currently have {$summary['balance']} pts.",
            ], 422);
        }

        try {
            $pdo        = Database::getInstance()->getPdo();
            $effect     = (string) ($perk['effect_type'] ?? 'custom_reward');
            $targetType = $perk['needs_target'];
            $expiresAt  = null;
            $status     = 'fulfilled';
            $meta       = [];
            $msg        = 'Perk activated!';

            if ($effect === 'boost_store') {
                if ($targetId <= 0) {
                    return $this->json(['error' => 'Please select one of your active Store listings to boost.'], 422);
                }
                $chk = $pdo->prepare("SELECT id, title, status FROM store_items WHERE id = :id AND user_id = :uid LIMIT 1");
                $chk->execute([':id' => $targetId, ':uid' => $userId]);
                $item = $chk->fetch(\PDO::FETCH_ASSOC);
                if (!$item || ($item['status'] ?? '') !== 'active') {
                    return $this->json(['error' => 'Only your own active Store listings can be boosted.'], 422);
                }
                $hours     = max(1, (int) ($perk['duration_hours'] ?? 48));
                $expiresAt = date('Y-m-d H:i:s', time() + $hours * 3600);
                $pdo->prepare("UPDATE store_items SET boosted_until = :exp, updated_at = NOW() WHERE id = :id")
                    ->execute([':exp' => $expiresAt, ':id' => $targetId]);
                $meta = ['label' => (string) $item['title']];
                $msg  = "\"{$item['title']}\" is now Featured on the Store for {$hours} hours!";
            } elseif ($effect === 'boost_post') {
                if ($targetId <= 0) {
                    return $this->json(['error' => 'Please select one of your posts to boost.'], 422);
                }
                $chk = $pdo->prepare("SELECT id, title, content, deleted_at FROM posts WHERE id = :id AND user_id = :uid LIMIT 1");
                $chk->execute([':id' => $targetId, ':uid' => $userId]);
                $post = $chk->fetch(\PDO::FETCH_ASSOC);
                if (!$post || !empty($post['deleted_at'])) {
                    return $this->json(['error' => 'Post not found or deleted.'], 422);
                }
                $hours     = max(1, (int) ($perk['duration_hours'] ?? 24));
                $expiresAt = date('Y-m-d H:i:s', time() + $hours * 3600);
                $pdo->prepare("UPDATE posts SET boosted_until = :exp, updated_at = NOW() WHERE id = :id")
                    ->execute([':exp' => $expiresAt, ':id' => $targetId]);
                $label = trim((string) ($post['title'] ?: mb_substr((string) $post['content'], 0, 50)));
                $meta  = ['label' => $label];
                $msg   = "Your post is now Boosted for {$hours} hours!";
            } elseif ($effect === 'giveaway_multiplier') {
                if ($targetId <= 0) {
                    return $this->json(['error' => 'Join an active giveaway first, then select it for a 2× Lucky Entry boost.'], 422);
                }
                $chk = $pdo->prepare(
                    "SELECT e.id, e.has_multiplier, g.title, g.status
                       FROM store_giveaway_entries e
                       JOIN store_giveaways g ON g.id = e.giveaway_id
                      WHERE e.giveaway_id = :gid AND e.user_id = :uid
                      LIMIT 1"
                );
                $chk->execute([':gid' => $targetId, ':uid' => $userId]);
                $entry = $chk->fetch(\PDO::FETCH_ASSOC);
                if (!$entry || ($entry['status'] ?? '') !== 'active') {
                    return $this->json(['error' => 'You must be participating in that active giveaway first.'], 422);
                }
                if ((int) ($entry['has_multiplier'] ?? 0) === 1) {
                    return $this->json(['error' => 'You already activated 2× Lucky Entry on this giveaway!'], 422);
                }
                $pdo->prepare("UPDATE store_giveaway_entries SET has_multiplier = 1 WHERE id = :eid")
                    ->execute([':eid' => (int) $entry['id']]);
                $meta = ['label' => (string) $entry['title']];
                $msg  = "2× Lucky Entry activated for \"{$entry['title']}\"!";
            } elseif ($effect === 'verify_fast_track') {
                $chk = $pdo->prepare(
                    "SELECT id, is_priority FROM verification_requests
                      WHERE user_id = :uid AND status = 'pending'
                      ORDER BY id DESC LIMIT 1"
                );
                $chk->execute([':uid' => $userId]);
                $vr = $chk->fetch(\PDO::FETCH_ASSOC);
                if (!$vr) {
                    return $this->json(['error' => 'Submit a verification request in the Verification Center first, then fast-track it here.'], 422);
                }
                if ((int) ($vr['is_priority'] ?? 0) === 1) {
                    return $this->json(['error' => 'Your pending verification request is already Fast-Tracked!'], 422);
                }
                $targetId = (int) $vr['id'];
                $pdo->prepare("UPDATE verification_requests SET is_priority = 1, updated_at = NOW() WHERE id = :id")
                    ->execute([':id' => $targetId]);
                $meta = ['label' => 'Priority Review'];
                $msg  = 'Your verification request is now marked Priority Fast-Track!';
            } elseif ($effect === 'avatar_flair' && !empty($perk['flair_value'])) {
                $flairVal = (string) $perk['flair_value'];
                if (in_array($flairVal, $summary['unlocked_flairs'], true)) {
                    return $this->json(['error' => 'You already unlocked this profile flair! Use Equip below.'], 422);
                }
                $targetType = 'flair';
                $targetId   = null;
                $pdo->prepare("UPDATE users SET profile_flair = :fl WHERE id = :uid")
                    ->execute([':fl' => $flairVal, ':uid' => $userId]);
                $meta = ['flair' => $flairVal, 'label' => $perk['title']];
                $msg  = "{$perk['title']} unlocked and equipped!";
            } else {
                // Custom Community Reward / Voucher
                $targetType = 'custom_reward';
                $targetId   = null;
                $code       = !empty($perk['reward_code']) ? (string) $perk['reward_code'] : null;
                $status     = $code !== null ? 'fulfilled' : 'pending';
                $meta       = array_filter([
                    'label'       => $perk['title'],
                    'reward_code' => $code,
                ]);
                $msg = $code !== null
                    ? "{$perk['title']} unlocked! Voucher code: {$code}"
                    : "{$perk['title']} claimed! An admin will fulfill your reward shortly.";
            }

            $pdo->prepare(
                "INSERT INTO point_redemptions (user_id, perk_key, target_type, target_id, cost, meta_json, status, expires_at, created_at)
                 VALUES (:uid, :pk, :tt, :tid, :cost, :mj, :st, :exp, NOW())"
            )->execute([
                ':uid'  => $userId,
                ':pk'   => $perkKey,
                ':tt'   => $targetType,
                ':tid'  => $targetId > 0 ? $targetId : null,
                ':cost' => $cost,
                ':mj'   => !empty($meta) ? json_encode($meta) : null,
                ':st'   => $status,
                ':exp'  => $expiresAt,
            ]);

            NotificationService::notifyUser($userId, [
                'title'      => 'Perk Unlocked: ' . $perk['title'],
                'message'    => $msg . " (-{$cost} pts)",
                'type'       => 'points_redeem',
                'category'   => 'system',
                'icon'       => 'fa-solid ' . $perk['icon'],
                'icon_color' => '#36a036',
                'actor_id'   => $userId,
                'link'       => '/points',
            ]);

            return $this->json([
                'ok'      => true,
                'message' => $msg,
                'summary' => PointsService::summaryForUser($userId),
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not redeem perk right now.'], 500);
        }
    }

    public function equipFlair(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $userId = (int) auth()->id();
        $flair  = trim((string) ($request->post('flair') ?? $request->json('flair') ?? ''));
        $summary = PointsService::summaryForUser($userId);

        if ($flair !== '' && !in_array($flair, $summary['unlocked_flairs'], true)) {
            return $this->json(['error' => 'Unlock this flair in the Point Shop first.'], 403);
        }

        try {
            $pdo = Database::getInstance()->getPdo();
            $pdo->prepare("UPDATE users SET profile_flair = :fl WHERE id = :uid")
                ->execute([':fl' => $flair !== '' ? $flair : null, ':uid' => $userId]);

            return $this->json([
                'ok'      => true,
                'message' => $flair !== '' ? 'Profile flair equipped!' : 'Profile flair removed.',
                'summary' => PointsService::summaryForUser($userId),
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not update profile flair.'], 500);
        }
    }
}
