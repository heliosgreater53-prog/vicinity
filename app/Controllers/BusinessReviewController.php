<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Business;
use App\Services\NotificationService;
use Core\Controller;
use Core\Database;
use Core\Request;
use Core\Response;

class BusinessReviewController extends Controller
{
    public function index(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $businessId = (int) $id;
        $userId     = (int) auth()->id();

        try {
            $pdo = Database::getInstance()->getPdo();
            $biz = Business::find($businessId);
            if (!$biz) {
                return $this->json(['error' => 'Business not found.'], 404);
            }

            $payload = self::buildPayload($pdo, $businessId, $userId, (int) $biz->user_id);
            return $this->json(array_merge(['ok' => true], $payload));
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not load reviews.'], 500);
        }
    }

    public function store(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $businessId = (int) $id;
        $userId     = (int) auth()->id();

        $rating = (int) ($request->post('rating') ?? $request->json('rating') ?? 0);
        $title  = trim((string) ($request->post('title') ?? $request->json('title') ?? ''));
        $body   = trim((string) ($request->post('body') ?? $request->json('body') ?? ''));

        if ($rating < 1 || $rating > 5) {
            return $this->json(['error' => 'Please select a star rating from 1 to 5.'], 422);
        }
        if (mb_strlen($body) < 5) {
            return $this->json(['error' => 'Please write at least 5 characters in your review.'], 422);
        }
        if (mb_strlen($body) > 1500) {
            return $this->json(['error' => 'Review is too long (max 1500 characters).'], 422);
        }
        if (mb_strlen($title) > 120) {
            $title = mb_substr($title, 0, 120);
        }

        try {
            $pdo = Database::getInstance()->getPdo();
            $biz = Business::find($businessId);
            if (!$biz) {
                return $this->json(['error' => 'Business not found.'], 404);
            }
            if ((int) $biz->user_id === $userId) {
                return $this->json(['error' => 'Business owners cannot review their own business.'], 422);
            }

            $chk = $pdo->prepare(
                "SELECT id FROM business_reviews WHERE business_id = :bid AND user_id = :uid LIMIT 1"
            );
            $chk->execute([':bid' => $businessId, ':uid' => $userId]);
            $existingId = $chk->fetchColumn();

            if ($existingId) {
                $pdo->prepare(
                    "UPDATE business_reviews SET rating = :r, title = :t, body = :b, updated_at = NOW() WHERE id = :id"
                )->execute([
                    ':r'  => $rating,
                    ':t'  => $title !== '' ? $title : null,
                    ':b'  => $body,
                    ':id' => (int) $existingId,
                ]);
            } else {
                $pdo->prepare(
                    "INSERT INTO business_reviews (business_id, user_id, rating, title, body, created_at, updated_at)
                     VALUES (:bid, :uid, :r, :t, :b, NOW(), NOW())"
                )->execute([
                    ':bid' => $businessId,
                    ':uid' => $userId,
                    ':r'   => $rating,
                    ':t'   => $title !== '' ? $title : null,
                    ':b'   => $body,
                ]);
            }

            self::recalculateRating($pdo, $businessId);

            if ((int) $biz->user_id > 0 && (int) $biz->user_id !== $userId) {
                $actor = auth()->user();
                $actorName = $actor->name ?? 'A neighbor';
                NotificationService::notifyUser((int) $biz->user_id, [
                    'title'      => "New {$rating}-star review on {$biz->name}",
                    'message'    => "{$actorName} left a review: \"" . (mb_strlen($body) > 85 ? mb_substr($body, 0, 82) . '...' : $body) . "\"",
                    'type'       => 'business_review',
                    'category'   => 'businesses',
                    'icon'       => 'fa-solid fa-star',
                    'icon_color' => '#f59e0b',
                    'actor_id'   => $userId,
                    'link'       => '/businesses/' . $businessId . '#reviews',
                ]);
            }

            $payload = self::buildPayload($pdo, $businessId, $userId, (int) $biz->user_id);
            return $this->json(array_merge(['ok' => true, 'message' => $existingId ? 'Review updated!' : 'Review posted!'], $payload));
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not save review.'], 500);
        }
    }

    public function reply(Request $request, string|int $id, string|int $reviewId): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $businessId = (int) $id;
        $revId      = (int) $reviewId;
        $userId     = (int) auth()->id();
        $replyText  = trim((string) ($request->post('reply') ?? $request->json('reply') ?? ''));

        if ($replyText === '') {
            return $this->json(['error' => 'Reply cannot be empty.'], 422);
        }
        if (mb_strlen($replyText) > 1000) {
            return $this->json(['error' => 'Reply is too long (max 1000 characters).'], 422);
        }

        try {
            $pdo = Database::getInstance()->getPdo();
            $biz = Business::find($businessId);
            if (!$biz || (int) $biz->user_id !== $userId) {
                return $this->json(['error' => 'Only the business owner can reply to reviews.'], 403);
            }

            $rStmt = $pdo->prepare(
                "SELECT id, user_id FROM business_reviews WHERE id = :rid AND business_id = :bid LIMIT 1"
            );
            $rStmt->execute([':rid' => $revId, ':bid' => $businessId]);
            $rev = $rStmt->fetch(\PDO::FETCH_ASSOC);
            if (!$rev) {
                return $this->json(['error' => 'Review not found.'], 404);
            }

            $pdo->prepare(
                "UPDATE business_reviews SET owner_reply = :reply, owner_replied_at = NOW() WHERE id = :rid"
            )->execute([':reply' => $replyText, ':rid' => $revId]);

            NotificationService::notifyUser((int) $rev['user_id'], [
                'title'      => "{$biz->name} replied to your review",
                'message'    => mb_strlen($replyText) > 90 ? mb_substr($replyText, 0, 87) . '...' : $replyText,
                'type'       => 'business_reply',
                'category'   => 'businesses',
                'icon'       => 'fa-solid fa-reply',
                'icon_color' => '#26a65b',
                'actor_id'   => $userId,
                'link'       => '/businesses/' . $businessId . '#reviews',
            ]);

            $payload = self::buildPayload($pdo, $businessId, $userId, (int) $biz->user_id);
            return $this->json(array_merge(['ok' => true, 'message' => 'Owner reply posted!'], $payload));
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not post reply.'], 500);
        }
    }

    public function destroy(Request $request, string|int $id, string|int $reviewId): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $businessId = (int) $id;
        $revId      = (int) $reviewId;
        $userId     = (int) auth()->id();

        try {
            $pdo = Database::getInstance()->getPdo();
            $biz = Business::find($businessId);
            if (!$biz) {
                return $this->json(['error' => 'Business not found.'], 404);
            }

            $del = $pdo->prepare("DELETE FROM business_reviews WHERE id = :rid AND business_id = :bid AND user_id = :uid");
            $del->execute([':rid' => $revId, ':bid' => $businessId, ':uid' => $userId]);
            if ($del->rowCount() === 0) {
                return $this->json(['error' => 'You can only delete your own review.'], 403);
            }

            self::recalculateRating($pdo, $businessId);
            $payload = self::buildPayload($pdo, $businessId, $userId, (int) $biz->user_id);
            return $this->json(array_merge(['ok' => true, 'message' => 'Review removed.'], $payload));
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not delete review.'], 500);
        }
    }

    public static function recalculateRating(\PDO $pdo, int $businessId): void
    {
        $stmt = $pdo->prepare(
            "SELECT COUNT(*) AS cnt, COALESCE(AVG(rating), 0) AS avg_rating FROM business_reviews WHERE business_id = :bid"
        );
        $stmt->execute([':bid' => $businessId]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        $cnt = (int) ($row['cnt'] ?? 0);
        $avg = $cnt > 0 ? round((float) $row['avg_rating'], 2) : 0.00;

        $pdo->prepare("UPDATE businesses SET rating = :r, reviews_count = :c WHERE id = :bid")
            ->execute([':r' => $avg, ':c' => $cnt, ':bid' => $businessId]);
    }

    public static function buildPayload(\PDO $pdo, int $businessId, int $viewerId, int $ownerId): array
    {
        $stmt = $pdo->prepare(
            "SELECT br.*, u.name AS author_name, u.handle AS author_handle, u.avatar AS author_avatar, u.is_verified AS author_verified
               FROM business_reviews br
               JOIN users u ON u.id = br.user_id
              WHERE br.business_id = :bid
              ORDER BY br.created_at DESC, br.id DESC"
        );
        $stmt->execute([':bid' => $businessId]);
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $dist = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        $sum  = 0;
        $myReview = null;
        $reviews = [];

        foreach ($rows as $r) {
            $star = max(1, min(5, (int) $r['rating']));
            $dist[$star]++;
            $sum += $star;
            $authorName = (string) ($r['author_name'] ?: 'Neighbor');
            $item = [
                'id'               => (int) $r['id'],
                'business_id'      => (int) $r['business_id'],
                'user_id'          => (int) $r['user_id'],
                'rating'           => $star,
                'title'            => $r['title'] ?: '',
                'body'             => (string) $r['body'],
                'owner_reply'      => $r['owner_reply'] ?: null,
                'owner_replied_at' => !empty($r['owner_replied_at']) ? date('M j, Y', strtotime((string) $r['owner_replied_at'])) : null,
                'author_name'      => $authorName,
                'author_handle'    => !empty($r['author_handle']) ? '@' . ltrim((string) $r['author_handle'], '@') : null,
                'author_avatar'    => $r['author_avatar'] ?: null,
                'author_verified'  => (bool) ($r['author_verified'] ?? false),
                'initials'         => strtoupper(mb_substr($authorName, 0, 2)),
                'is_mine'          => (int) $r['user_id'] === $viewerId,
                'created_label'    => date('M j, Y', strtotime((string) $r['created_at'])),
            ];
            if ($item['is_mine']) {
                $myReview = $item;
            }
            $reviews[] = $item;
        }

        $count = count($reviews);
        return [
            'average'      => $count > 0 ? round($sum / $count, 1) : 0.0,
            'count'        => $count,
            'distribution' => $dist,
            'is_owner'     => $viewerId === $ownerId,
            'my_review'    => $myReview,
            'reviews'      => $reviews,
        ];
    }
}
