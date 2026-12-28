<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\SavedItem;
use App\Models\StoreItem;
use App\Models\User;
use App\Services\NotificationService;
use Core\Controller;
use Core\Database;
use Core\Request;
use Core\Response;

class StoreController extends Controller
{
    private const ALLOWED_MIME = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    private const MAX_SIZE     = 5 * 1024 * 1024;
    private const UPLOAD_DIR   = 'uploads/store';

    public function index(Request $request): Response
    {
        $userId      = (int) (auth()->id() ?? 0);
        $category    = trim((string) ($request->get('category') ?? ''));
        $q           = trim((string) ($request->get('q') ?? ''));
        $activeTab   = strtolower(trim((string) ($request->get('tab') ?? 'buy')));
        if (!in_array($activeTab, ['buy', 'sell', 'giveaways'], true)) {
            $activeTab = 'buy';
        }
        $items       = [];
        $myListings  = [];

        try {
            $pdo = Database::getInstance()->getPdo();
            $sql = "SELECT s.*, u.name AS seller_name, u.avatar AS seller_avatar, u.is_verified AS seller_verified, u.profile_flair AS seller_flair
                      FROM store_items s
                      JOIN users u ON u.id = s.user_id
                     ORDER BY (s.boosted_until IS NOT NULL AND s.boosted_until > NOW()) DESC,
                              FIELD(s.status, 'active', 'reserved', 'sold'),
                              s.created_at DESC, s.id DESC";
            $items = $pdo->query($sql)->fetchAll(\PDO::FETCH_ASSOC);

            if ($userId > 0) {
                foreach ($items as $it) {
                    if ((int) $it['user_id'] === $userId) {
                        $myListings[] = $it;
                    }
                }
            }
        } catch (\Throwable) {
            $items = [];
        }

        $savedStoreIds = SavedItem::savedIdsForUser($userId, 'store');
        $giveaways     = self::fetchGiveaways($userId);

        $friendIds = [];
        if ($userId > 0) {
            try {
                $pdo   = Database::getInstance()->getPdo();
                $fStmt = $pdo->prepare(
                    "SELECT CASE WHEN requester_id = :u1 THEN addressee_id ELSE requester_id END AS fid
                       FROM friendships
                      WHERE status = 'accepted' AND (requester_id = :u2 OR addressee_id = :u3)"
                );
                $fStmt->execute([':u1' => $userId, ':u2' => $userId, ':u3' => $userId]);
                $friendIds = array_flip(array_map('intval', $fStmt->fetchAll(\PDO::FETCH_COLUMN)));
            } catch (\Throwable) {}
        }

        return $this->view('store.index', [
            'title'           => 'Store – Vicinity',
            'items'           => $items,
            'myListings'      => $myListings,
            'activeGiveaways' => $giveaways['active'],
            'pastGiveaways'   => $giveaways['past'],
            'savedStoreIds'   => $savedStoreIds,
            'friendIds'       => $friendIds,
            'category'        => $category,
            'search'          => $q,
            'activeTab'       => $activeTab,
            'currentUserId'   => $userId,
            'categories'      => StoreItem::CATEGORIES,
            'conditions'      => StoreItem::CONDITIONS,
        ]);
    }

    public function create(): Response
    {
        return $this->redirect('/store?tab=sell');
    }

    public function store(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->redirect('/login');
        }

        $userId = (int) auth()->id();
        $errors = $this->validate([
            'title'       => 'required|min:3|max:150',
            'description' => 'required|min:5',
            'category'    => 'required',
            'location'    => 'required',
        ]);

        $listingType = strtolower(trim((string) ($request->post('listing_type') ?? 'sell')));
        if (!in_array($listingType, ['sell', 'swap', 'free'], true)) {
            $listingType = 'sell';
        }

        $condition = strtolower(trim((string) ($request->post('condition_state') ?? 'good')));
        if (!array_key_exists($condition, StoreItem::CONDITIONS)) {
            $condition = 'good';
        }

        $priceRaw = trim((string) ($request->post('price') ?? ''));
        $price    = null;
        if ($listingType === 'sell') {
            if ($priceRaw === '' || !is_numeric($priceRaw) || (float) $priceRaw < 0) {
                $errors['price'][] = 'Please enter a valid price for a sale listing.';
            } else {
                $price = round((float) $priceRaw, 2);
            }
        }

        if (!empty($errors)) {
            session()->flash('errors', $errors);
            foreach (['title', 'description', 'category', 'location', 'price', 'contact_phone'] as $f) {
                session()->flash('_old_' . $f, $request->post($f));
            }
            session()->flash('error', 'Please check the highlighted fields and try again.');
            return $this->redirect('/store?tab=sell');
        }

        $uploaded = $this->handleMultiUpload('images', $userId);
        $user     = auth()->user();

        try {
            $item = StoreItem::create([
                'user_id'         => $userId,
                'title'           => trim((string) $request->post('title')),
                'description'     => trim((string) $request->post('description')),
                'listing_type'    => $listingType,
                'category'        => trim((string) $request->post('category')),
                'condition_state' => $condition,
                'price'           => $price,
                'location'        => trim((string) $request->post('location')),
                'lga'             => $user->lga ?? null,
                'images_json'     => !empty($uploaded) ? json_encode($uploaded) : null,
                'contact_phone'   => trim((string) ($request->post('contact_phone') ?? '')) ?: null,
                'status'          => 'active',
                'views_count'     => 0,
            ]);

            $actorName  = $user->name ?? 'A neighbor';
            $recipients = NotificationService::communityNeighborIds($userId);
            NotificationService::notifyUsers($recipients, [
                'title'      => 'New in Store: ' . $item->title,
                'message'    => "{$actorName} listed \"{$item->title}\" (" . $item->formattedPrice() . ") in {$item->location}",
                'type'       => 'store_listing',
                'category'   => 'businesses',
                'icon'       => 'fa-solid fa-bag-shopping',
                'icon_color' => '#26a65b',
                'actor_id'   => $userId,
                'link'       => '/store/' . (int) $item->id,
            ]);

            session()->flash('success', 'Your item is now live in the Vicinity Store!');
            return $this->redirect('/store/' . (int) $item->id);
        } catch (\Throwable) {
            session()->flash('error', 'Could not publish listing. Please try again.');
            return $this->redirect('/store?tab=sell');
        }
    }

    public function detail(Request $request, string|int $id): Response
    {
        $itemId = (int) $id;
        $userId = (int) (auth()->id() ?? 0);

        $item = StoreItem::find($itemId);
        if (!$item) {
            session()->flash('error', 'Store listing not found.');
            return $this->redirect('/store');
        }

        try {
            $pdo = Database::getInstance()->getPdo();
            if ((int) $item->user_id !== $userId) {
                $pdo->prepare("UPDATE store_items SET views_count = views_count + 1 WHERE id = :id")
                    ->execute([':id' => $itemId]);
                $item->views_count = (int) ($item->views_count ?? 0) + 1;
            }
        } catch (\Throwable) {}

        $seller   = User::find((int) $item->user_id);
        $buyer    = !empty($item->buyer_id) ? User::find((int) $item->buyer_id) : null;
        $savedIds = SavedItem::savedIdsForUser($userId, 'store');
        $isOwner  = $userId > 0 && (int) $item->user_id === $userId;
        $offers   = self::fetchOffersForItem($itemId, $userId, $isOwner);

        return $this->view('store.detail', [
            'title'    => $item->title . ' – Vicinity Store',
            'item'     => $item,
            'seller'   => $seller,
            'buyer'    => $buyer,
            'isSaved'  => isset($savedIds[$itemId]),
            'isOwner'  => $isOwner,
            'offers'   => $offers,
        ]);
    }

    /**
     * POST /api/store/:id/buy
     * Lets a buyer purchase/claim an active listing. Blocks buying your own listing!
     */
    public function buy(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $itemId = (int) $id;
        $userId = (int) auth()->id();

        try {
            $pdo = Database::getInstance()->getPdo();
            $stmt = $pdo->prepare("SELECT * FROM store_items WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $itemId]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$row) {
                return $this->json(['error' => 'Listing not found.'], 404);
            }
            if ((int) $row['user_id'] === $userId) {
                return $this->json(['error' => 'You cannot buy your own listing.'], 422);
            }
            if (($row['status'] ?? 'active') !== 'active') {
                return $this->json(['error' => 'This item is no longer available.'], 422);
            }

            $pdo->prepare(
                "UPDATE store_items SET status = 'sold', buyer_id = :bid, bought_at = NOW(), updated_at = NOW() WHERE id = :id"
            )->execute([':bid' => $userId, ':id' => $itemId]);

            $buyer = auth()->user();
            $buyerName = $buyer->name ?? 'A neighbor';
            NotificationService::notifyUser((int) $row['user_id'], [
                'title'      => 'Item purchased: ' . $row['title'],
                'message'    => "{$buyerName} claimed/bought your listing \"{$row['title']}\". Message them to arrange pickup!",
                'type'       => 'store_sale',
                'category'   => 'businesses',
                'icon'       => 'fa-solid fa-bag-shopping',
                'icon_color' => '#26a65b',
                'actor_id'   => $userId,
                'link'       => '/store/' . $itemId,
            ]);

            return $this->json([
                'ok'      => true,
                'status'  => 'sold',
                'message' => 'Success! You claimed "' . $row['title'] . '". Message the seller to arrange pickup.',
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not complete purchase.'], 500);
        }
    }

    public function updateStatus(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $itemId = (int) $id;
        $userId = (int) auth()->id();
        $status = strtolower(trim((string) ($request->post('status') ?? $request->json('status') ?? '')));

        if (!in_array($status, ['active', 'reserved', 'sold'], true)) {
            return $this->json(['error' => 'Invalid status.'], 422);
        }

        $item = StoreItem::find($itemId);
        if (!$item || (int) $item->user_id !== $userId) {
            return $this->json(['error' => 'Only the seller can update this listing.'], 403);
        }

        $item->update(['status' => $status]);
        return $this->json(['ok' => true, 'status' => $status]);
    }

    public function destroy(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $itemId = (int) $id;
        $userId = (int) auth()->id();

        $item = StoreItem::find($itemId);
        if (!$item || (int) $item->user_id !== $userId) {
            return $this->json(['error' => 'Only the seller can delete this listing.'], 403);
        }

        Database::getInstance()->table('store_items')->where('id', $itemId)->delete();
        return $this->json(['ok' => true, 'redirect' => '/store']);
    }

    public function updateItem(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }
        $itemId = (int) $id;
        $userId = (int) auth()->id();
        $item   = StoreItem::find($itemId);
        if (!$item || (int) $item->user_id !== $userId) {
            return $this->json(['error' => 'Only the seller can edit this listing.'], 403);
        }

        $title    = trim((string) ($request->post('title') ?? $request->json('title') ?? ''));
        $priceRaw = $request->post('price') ?? $request->json('price') ?? $item->price;
        $price    = max(0, (float) $priceRaw);
        $location = trim((string) ($request->post('location') ?? $request->json('location') ?? ''));
        $phone    = trim((string) ($request->post('contact_phone') ?? $request->json('contact_phone') ?? ''));
        $desc     = trim((string) ($request->post('description') ?? $request->json('description') ?? ''));

        if (mb_strlen($title) < 3) {
            return $this->json(['error' => 'Title must be at least 3 characters.'], 422);
        }

        try {
            $pdo = Database::getInstance()->getPdo();
            $pdo->prepare(
                "UPDATE store_items
                    SET title = :t, price = :p, location = :loc, contact_phone = :ph, description = :d, updated_at = NOW()
                  WHERE id = :id"
            )->execute([
                ':t'   => mb_substr($title, 0, 160),
                ':p'   => $price,
                ':loc' => mb_substr($location !== '' ? $location : (string) $item->location, 0, 255),
                ':ph'  => $phone !== '' ? mb_substr($phone, 0, 40) : null,
                ':d'   => $desc,
                ':id'  => $itemId,
            ]);
            return $this->json(['ok' => true, 'message' => 'Listing updated!']);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not update listing.'], 500);
        }
    }

    public function submitOffer(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }
        $itemId  = (int) $id;
        $buyerId = (int) auth()->id();
        $amount  = (float) ($request->post('amount') ?? $request->json('amount') ?? 0);
        $message = trim((string) ($request->post('message') ?? $request->json('message') ?? ''));

        if ($amount <= 0) {
            return $this->json(['error' => 'Please enter a valid offer amount.'], 422);
        }

        try {
            $pdo  = Database::getInstance()->getPdo();
            $stmt = $pdo->prepare("SELECT * FROM store_items WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $itemId]);
            $item = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$item) {
                return $this->json(['error' => 'Listing not found.'], 404);
            }
            $sellerId = (int) $item['user_id'];
            if ($sellerId === $buyerId) {
                return $this->json(['error' => 'You cannot make an offer on your own listing.'], 422);
            }
            if (($item['status'] ?? 'active') !== 'active') {
                return $this->json(['error' => 'This item is no longer accepting offers.'], 422);
            }

            $pdo->prepare(
                "INSERT INTO store_offers (item_id, buyer_id, seller_id, amount, message, status, created_at, updated_at)
                 VALUES (:iid, :bid, :sid, :amt, :msg, 'pending', NOW(), NOW())"
            )->execute([
                ':iid' => $itemId,
                ':bid' => $buyerId,
                ':sid' => $sellerId,
                ':amt' => round($amount, 2),
                ':msg' => $message !== '' ? mb_substr($message, 0, 500) : null,
            ]);

            $buyer     = auth()->user();
            $buyerName = $buyer->name ?? 'A neighbor';
            $fmtAmt    = '₦' . number_format($amount, 0);

            NotificationService::notifyUser($sellerId, [
                'title'      => "New offer: {$fmtAmt} on {$item['title']}",
                'message'    => "{$buyerName} offered {$fmtAmt}" . ($message !== '' ? ": \"{$message}\"" : '.'),
                'type'       => 'store_offer',
                'category'   => 'businesses',
                'icon'       => 'fa-solid fa-handshake',
                'icon_color' => '#26a65b',
                'actor_id'   => $buyerId,
                'link'       => '/store/' . $itemId,
            ]);

            // Mirror the offer into buyer ↔ seller direct messages for seamless negotiation
            try {
                $chatText = "💰 Offer on \"{$item['title']}\": {$fmtAmt}" . ($message !== '' ? " — {$message}" : '');
                $pdo->prepare(
                    "INSERT INTO direct_messages (sender_id, recipient_id, message, created_at)
                     VALUES (:s, :r, :m, NOW())"
                )->execute([':s' => $buyerId, ':r' => $sellerId, ':m' => $chatText]);
            } catch (\Throwable) {}

            return $this->json([
                'ok'      => true,
                'message' => "Offer of {$fmtAmt} sent to the seller!",
                'offers'  => self::fetchOffersForItem($itemId, $buyerId, false),
            ], 201);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not submit offer.'], 500);
        }
    }

    public function respondOffer(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }
        $offerId  = (int) $id;
        $sellerId = (int) auth()->id();
        $action   = strtolower(trim((string) ($request->post('action') ?? $request->json('action') ?? '')));
        if (!in_array($action, ['accept', 'decline'], true)) {
            return $this->json(['error' => 'Invalid offer action.'], 422);
        }

        try {
            $pdo  = Database::getInstance()->getPdo();
            $stmt = $pdo->prepare(
                "SELECT o.*, i.title AS item_title
                   FROM store_offers o
                   JOIN store_items i ON i.id = o.item_id
                  WHERE o.id = :id
                  LIMIT 1"
            );
            $stmt->execute([':id' => $offerId]);
            $offer = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$offer) {
                return $this->json(['error' => 'Offer not found.'], 404);
            }
            if ((int) $offer['seller_id'] !== $sellerId) {
                return $this->json(['error' => 'Only the seller can respond to this offer.'], 403);
            }

            $newStatus = $action === 'accept' ? 'accepted' : 'declined';
            $pdo->prepare("UPDATE store_offers SET status = :st, updated_at = NOW() WHERE id = :id")
                ->execute([':st' => $newStatus, ':id' => $offerId]);

            if ($newStatus === 'accepted') {
                // Reserve listing and decline other pending offers on this item
                $pdo->prepare("UPDATE store_items SET status = 'reserved', updated_at = NOW() WHERE id = :iid")
                    ->execute([':iid' => (int) $offer['item_id']]);
                $pdo->prepare("UPDATE store_offers SET status = 'declined', updated_at = NOW() WHERE item_id = :iid AND id != :oid AND status = 'pending'")
                    ->execute([':iid' => (int) $offer['item_id'], ':oid' => $offerId]);
            }

            $seller     = auth()->user();
            $sellerName = $seller->name ?? 'The seller';
            $fmtAmt     = '₦' . number_format((float) $offer['amount'], 0);
            $buyerId    = (int) $offer['buyer_id'];

            NotificationService::notifyUser($buyerId, [
                'title'      => $newStatus === 'accepted'
                    ? "Offer accepted: {$offer['item_title']}!"
                    : "Offer declined: {$offer['item_title']}",
                'message'    => $newStatus === 'accepted'
                    ? "{$sellerName} accepted your {$fmtAmt} offer! Message them to arrange pickup."
                    : "{$sellerName} declined your {$fmtAmt} offer on \"{$offer['item_title']}\".",
                'type'       => 'store_offer_' . $newStatus,
                'category'   => 'businesses',
                'icon'       => $newStatus === 'accepted' ? 'fa-solid fa-circle-check' : 'fa-solid fa-circle-xmark',
                'icon_color' => $newStatus === 'accepted' ? '#16a34a' : '#ef4444',
                'actor_id'   => $sellerId,
                'link'       => '/store/' . (int) $offer['item_id'],
            ]);

            try {
                $chatText = $newStatus === 'accepted'
                    ? "✅ I accepted your offer of {$fmtAmt} for \"{$offer['item_title']}\"! Let's arrange pickup."
                    : "Thanks for your offer of {$fmtAmt} on \"{$offer['item_title']}\", I'm going to pass for now.";
                $pdo->prepare(
                    "INSERT INTO direct_messages (sender_id, recipient_id, message, created_at)
                     VALUES (:s, :r, :m, NOW())"
                )->execute([':s' => $sellerId, ':r' => $buyerId, ':m' => $chatText]);
            } catch (\Throwable) {}

            return $this->json([
                'ok'      => true,
                'status'  => $newStatus,
                'item_status' => $newStatus === 'accepted' ? 'reserved' : null,
                'message' => $newStatus === 'accepted' ? 'Offer accepted! Listing marked reserved & buyer notified.' : 'Offer declined.',
                'offers'  => self::fetchOffersForItem((int) $offer['item_id'], $sellerId, true),
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not respond to offer.'], 500);
        }
    }

    /** @return array<int, array<string, mixed>> */
    public static function fetchOffersForItem(int $itemId, int $viewerId, bool $isOwner): array
    {
        if ($viewerId <= 0) {
            return [];
        }
        try {
            $pdo = Database::getInstance()->getPdo();
            if ($isOwner) {
                $stmt = $pdo->prepare(
                    "SELECT o.*, u.name AS buyer_name, u.avatar AS buyer_avatar, u.handle AS buyer_handle, u.is_verified AS buyer_verified
                       FROM store_offers o
                       JOIN users u ON u.id = o.buyer_id
                      WHERE o.item_id = :iid
                      ORDER BY FIELD(o.status, 'pending', 'accepted', 'declined'), o.created_at DESC"
                );
                $stmt->execute([':iid' => $itemId]);
            } else {
                $stmt = $pdo->prepare(
                    "SELECT o.*, u.name AS buyer_name, u.avatar AS buyer_avatar, u.handle AS buyer_handle, u.is_verified AS buyer_verified
                       FROM store_offers o
                       JOIN users u ON u.id = o.buyer_id
                      WHERE o.item_id = :iid AND o.buyer_id = :uid
                      ORDER BY o.created_at DESC"
                );
                $stmt->execute([':iid' => $itemId, ':uid' => $viewerId]);
            }

            return array_map(static function (array $r): array {
                return [
                    'id'              => (int) $r['id'],
                    'item_id'         => (int) $r['item_id'],
                    'buyer_id'        => (int) $r['buyer_id'],
                    'buyer_name'      => (string) $r['buyer_name'],
                    'buyer_avatar'    => $r['buyer_avatar'] ?: null,
                    'buyer_initials'  => strtoupper(mb_substr((string) $r['buyer_name'], 0, 2)),
                    'buyer_handle'    => !empty($r['buyer_handle']) ? '@' . ltrim((string) $r['buyer_handle'], '@') : null,
                    'buyer_verified'  => (bool) ($r['buyer_verified'] ?? false),
                    'amount'          => (float) $r['amount'],
                    'formatted_amt'   => '₦' . number_format((float) $r['amount'], 0),
                    'message'         => $r['message'] ? (string) $r['message'] : '',
                    'status'          => (string) $r['status'],
                    'created_label'   => !empty($r['created_at']) ? date('M j, g:i A', strtotime((string) $r['created_at'])) : '',
                ];
            }, $stmt->fetchAll(\PDO::FETCH_ASSOC));
        } catch (\Throwable) {
            return [];
        }
    }

    // ── Giveaways API ────────────────────────────────────────────────────────

    public function feedGiveaways(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }
        $data = self::fetchGiveaways((int) auth()->id());
        return $this->json(array_merge(['ok' => true], $data));
    }

    public function storeGiveaway(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $userId      = (int) auth()->id();
        $user        = auth()->user();
        $title       = trim((string) ($request->post('title') ?? $request->json('title') ?? ''));
        $prizeName   = trim((string) ($request->post('prize_name') ?? $request->json('prize_name') ?? ''));
        $description = trim((string) ($request->post('description') ?? $request->json('description') ?? ''));
        $category    = trim((string) ($request->post('category') ?? $request->json('category') ?? 'Other'));
        $location    = trim((string) ($request->post('location') ?? $request->json('location') ?? ''));
        $maxWinners    = max(1, min(10, (int) ($request->post('max_winners') ?? $request->json('max_winners') ?? 1)));
        $endsAtRaw     = trim((string) ($request->post('ends_at') ?? $request->json('ends_at') ?? ''));
        $allowedModes  = ['open', 'question', 'verified', 'invite', 'share'];
        $entryMode     = strtolower(trim((string) ($request->post('entry_mode') ?? $request->json('entry_mode') ?? 'open')));
        if (!in_array($entryMode, $allowedModes, true)) {
            $entryMode = 'open';
        }
        $entryQuestion = trim((string) ($request->post('entry_question') ?? $request->json('entry_question') ?? ''));

        if (mb_strlen($title) < 3 || $prizeName === '' || $location === '') {
            return $this->json(['error' => 'Please enter a giveaway title, prize name, and pickup location.'], 422);
        }
        if ($entryMode === 'question' && mb_strlen($entryQuestion) < 3) {
            return $this->json(['error' => 'Please enter the question participants should answer.'], 422);
        }
        if ($description === '') {
            $description = "Join for a chance to win {$prizeName}!";
        }

        $endsAt = null;
        if ($endsAtRaw !== '') {
            $ts = strtotime($endsAtRaw);
            if ($ts !== false) {
                $endsAt = date('Y-m-d H:i:s', $ts);
            }
        }

        $uploaded = $this->handleMultiUpload('image', $userId);
        $imageUrl = $uploaded[0] ?? null;

        try {
            $pdo = Database::getInstance()->getPdo();
            $pdo->prepare(
                "INSERT INTO store_giveaways (user_id, title, prize_name, description, category, location, image_url, max_winners, entry_mode, entry_question, ends_at, status, created_at, updated_at)
                 VALUES (:uid, :t, :p, :d, :c, :loc, :img, :mw, :em, :eq, :ea, 'active', NOW(), NOW())"
            )->execute([
                ':uid' => $userId,
                ':t'   => mb_substr($title, 0, 160),
                ':p'   => mb_substr($prizeName, 0, 160),
                ':d'   => $description,
                ':c'   => $category,
                ':loc' => mb_substr($location, 0, 255),
                ':img' => $imageUrl,
                ':mw'  => $maxWinners,
                ':em'  => $entryMode,
                ':eq'  => $entryMode === 'question' ? mb_substr($entryQuestion, 0, 255) : null,
                ':ea'  => $endsAt,
            ]);

            $recipients = NotificationService::communityNeighborIds($userId);
            NotificationService::notifyUsers($recipients, [
                'title'      => 'New Giveaway: ' . $title,
                'message'    => ($user->name ?? 'A neighbor') . " is giving away \"{$prizeName}\" in the Vicinity Store!",
                'type'       => 'store_giveaway',
                'category'   => 'giveaways',
                'icon'       => 'fa-solid fa-gift',
                'icon_color' => '#26a65b',
                'actor_id'   => $userId,
                'link'       => '/store?tab=giveaways',
            ]);

            return $this->json(array_merge(['ok' => true, 'message' => 'Giveaway published!'], self::fetchGiveaways($userId)), 201);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not create giveaway.'], 500);
        }
    }

    public function joinGiveaway(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $gaId   = (int) $id;
        $userId = (int) auth()->id();

        try {
            $pdo = Database::getInstance()->getPdo();
            $stmt = $pdo->prepare("SELECT * FROM store_giveaways WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $gaId]);
            $ga = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$ga) {
                return $this->json(['error' => 'Giveaway not found.'], 404);
            }
            if (($ga['status'] ?? 'active') !== 'active') {
                return $this->json(['error' => 'This giveaway has already ended.'], 422);
            }
            if ((int) $ga['user_id'] === $userId) {
                return $this->json(['error' => 'You cannot join a giveaway you are hosting.'], 422);
            }

            $chk = $pdo->prepare("SELECT id FROM store_giveaway_entries WHERE giveaway_id = :gid AND user_id = :uid LIMIT 1");
            $chk->execute([':gid' => $gaId, ':uid' => $userId]);
            $existing = $chk->fetchColumn();

            if ($existing) {
                $pdo->prepare("DELETE FROM store_giveaway_entries WHERE id = :id")->execute([':id' => (int) $existing]);
                $msg = 'You left this giveaway.';
            } else {
                $mode        = strtolower(trim((string) ($ga['entry_mode'] ?? 'open')));
                $entryAnswer = trim((string) ($request->post('entry_answer') ?? $request->json('entry_answer') ?? ''));
                $sharedFlag  = filter_var($request->post('shared') ?? $request->json('shared') ?? false, FILTER_VALIDATE_BOOLEAN);
                $refId       = (int) ($request->post('ref') ?? $request->json('ref') ?? 0);

                if ($mode === 'verified') {
                    $vStmt = $pdo->prepare("SELECT is_verified FROM users WHERE id = :uid LIMIT 1");
                    $vStmt->execute([':uid' => $userId]);
                    if ((int) $vStmt->fetchColumn() !== 1) {
                        return $this->json([
                            'error'              => 'Only verified neighbors can join this giveaway.',
                            'needs_verification' => true,
                            'verify_url'         => '/verification',
                        ], 403);
                    }
                }

                if ($mode === 'question' && $entryAnswer === '') {
                    return $this->json([
                        'error'        => 'Please answer the host\'s question to enter.',
                        'needs_answer' => true,
                    ], 422);
                }

                if ($mode === 'share' && !$sharedFlag) {
                    return $this->json([
                        'error'       => 'Please share this giveaway first to unlock entry.',
                        'needs_share' => true,
                    ], 422);
                }

                $validRef = null;
                if ($mode === 'invite' && $refId > 0 && $refId !== $userId && $refId !== (int) $ga['user_id']) {
                    $rChk = $pdo->prepare("SELECT id FROM users WHERE id = :rid LIMIT 1");
                    $rChk->execute([':rid' => $refId]);
                    if ($rChk->fetchColumn()) {
                        $validRef = $refId;
                    }
                }

                $pdo->prepare(
                    "INSERT INTO store_giveaway_entries (giveaway_id, user_id, is_winner, entry_answer, referred_by, shared_at, created_at)
                     VALUES (:gid, :uid, 0, :ans, :ref, :sat, NOW())"
                )->execute([
                    ':gid' => $gaId,
                    ':uid' => $userId,
                    ':ans' => $mode === 'question' ? mb_substr($entryAnswer, 0, 500) : null,
                    ':ref' => $validRef,
                    ':sat' => ($mode === 'share' && $sharedFlag) ? date('Y-m-d H:i:s') : null,
                ]);
                $msg = $mode === 'invite'
                    ? 'You\'re in! Share your personal invite link for bonus entry badges.'
                    : 'You joined the giveaway! Good luck!';
            }

            return $this->json(array_merge(['ok' => true, 'message' => $msg], self::fetchGiveaways($userId)));
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not update giveaway entry.'], 500);
        }
    }

    public function drawGiveaway(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $gaId   = (int) $id;
        $userId = (int) auth()->id();

        try {
            $pdo = Database::getInstance()->getPdo();
            $stmt = $pdo->prepare("SELECT * FROM store_giveaways WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $gaId]);
            $ga = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$ga) {
                return $this->json(['error' => 'Giveaway not found.'], 404);
            }
            if ((int) $ga['user_id'] !== $userId) {
                return $this->json(['error' => 'Only the giveaway host can draw winners.'], 403);
            }
            if (($ga['status'] ?? 'active') !== 'active') {
                return $this->json(['error' => 'Winners have already been drawn for this giveaway.'], 422);
            }

            $eStmt = $pdo->prepare("SELECT id, user_id, has_multiplier FROM store_giveaway_entries WHERE giveaway_id = :gid");
            $eStmt->execute([':gid' => $gaId]);
            $entries = $eStmt->fetchAll(\PDO::FETCH_ASSOC);

            if (empty($entries)) {
                return $this->json(['error' => 'No participants have joined yet — wait for entries before drawing.'], 422);
            }

            // Build weighted draw pool (2× Lucky Entry doubles draw tickets cleanly without duplicate wins)
            $pool = [];
            foreach ($entries as $ent) {
                $pool[] = $ent;
                if (!empty($ent['has_multiplier'])) {
                    $pool[] = $ent;
                }
            }
            shuffle($pool);

            $maxW = max(1, (int) ($ga['max_winners'] ?? 1));
            $winners = [];
            $seenWinnerUsers = [];
            foreach ($pool as $cand) {
                $cid = (int) $cand['user_id'];
                if (isset($seenWinnerUsers[$cid])) {
                    continue;
                }
                $seenWinnerUsers[$cid] = true;
                $winners[] = $cand;
                if (count($winners) >= min($maxW, count($entries))) {
                    break;
                }
            }

            $markStmt = $pdo->prepare("UPDATE store_giveaway_entries SET is_winner = 1 WHERE id = :eid");
            $hostUser = auth()->user();
            $hostName = $hostUser->name ?? 'the host';
            foreach ($winners as $w) {
                $markStmt->execute([':eid' => (int) $w['id']]);
                NotificationService::notifyUser((int) $w['user_id'], [
                    'title'      => "You won: {$ga['title']}!",
                    'message'    => "Congratulations! You won \"{$ga['prize_name']}\" hosted by {$hostName}. Come collect your prize at {$ga['location']}.",
                    'type'       => 'giveaway_winner',
                    'category'   => 'giveaways',
                    'icon'       => 'fa-solid fa-trophy',
                    'icon_color' => '#f59e0b',
                    'actor_id'   => $userId,
                    'link'       => '/store?tab=giveaways&past=1',
                ]);
            }

            $pdo->prepare("UPDATE store_giveaways SET status = 'ended', ended_at = NOW(), updated_at = NOW() WHERE id = :id")
                ->execute([':id' => $gaId]);

            return $this->json(array_merge([
                'ok'      => true,
                'message' => count($winners) . ' winner' . (count($winners) === 1 ? '' : 's') . ' selected and notified!',
            ], self::fetchGiveaways($userId)));
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not draw winners.'], 500);
        }
    }

    /**
     * POST /api/store/giveaways/:id/winner
     * Lets the giveaway host pick a specific participant as the winner, ends the
     * giveaway, moves it to Past Giveaways, and notifies the winner with pickup location.
     */
    public function pickWinner(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $gaId     = (int) $id;
        $userId   = (int) auth()->id();
        $winnerId = (int) ($request->post('winner_id') ?? $request->json('winner_id') ?? 0);

        if ($winnerId <= 0) {
            return $this->json(['error' => 'Please select a valid participant.'], 422);
        }

        try {
            $pdo = Database::getInstance()->getPdo();
            $stmt = $pdo->prepare("SELECT * FROM store_giveaways WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $gaId]);
            $ga = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$ga) {
                return $this->json(['error' => 'Giveaway not found.'], 404);
            }
            if ((int) $ga['user_id'] !== $userId) {
                return $this->json(['error' => 'Only the giveaway creator can select a winner.'], 403);
            }
            if (($ga['status'] ?? 'active') !== 'active') {
                return $this->json(['error' => 'This giveaway has already ended.'], 422);
            }

            $maxWinners = max(1, (int) ($ga['max_winners'] ?? 1));
            $wChk = $pdo->prepare("SELECT COUNT(*) FROM store_giveaway_entries WHERE giveaway_id = :gid AND is_winner = 1");
            $wChk->execute([':gid' => $gaId]);
            $currentWinners = (int) $wChk->fetchColumn();

            $eStmt = $pdo->prepare(
                "SELECT e.id, e.is_winner, u.name
                   FROM store_giveaway_entries e
                   JOIN users u ON u.id = e.user_id
                  WHERE e.giveaway_id = :gid AND e.user_id = :uid
                  LIMIT 1"
            );
            $eStmt->execute([':gid' => $gaId, ':uid' => $winnerId]);
            $entry = $eStmt->fetch(\PDO::FETCH_ASSOC);

            if (!$entry) {
                return $this->json(['error' => 'That user is not participating in this giveaway.'], 404);
            }
            if ((int) $entry['is_winner'] === 1) {
                return $this->json(['error' => 'That participant is already a winner.'], 422);
            }
            if ($currentWinners >= $maxWinners) {
                return $this->json(['error' => "Maximum number of winners ({$maxWinners}) already selected."], 422);
            }

            $pdo->prepare("UPDATE store_giveaway_entries SET is_winner = 1 WHERE id = :eid")
                ->execute([':eid' => (int) $entry['id']]);

            $newWinnersCount = $currentWinners + 1;
            $shouldEnd = $newWinnersCount >= $maxWinners;
            if ($shouldEnd) {
                $pdo->prepare("UPDATE store_giveaways SET status = 'ended', ended_at = NOW(), updated_at = NOW() WHERE id = :id")
                    ->execute([':id' => $gaId]);
            }

            $hostUser   = auth()->user();
            $hostName   = $hostUser->name ?? 'the host';
            $winnerName = (string) ($entry['name'] ?: 'Winner');

            NotificationService::notifyUser($winnerId, [
                'title'      => "You won: {$ga['title']}!",
                'message'    => "Congratulations {$winnerName}! You won \"{$ga['prize_name']}\" hosted by {$hostName}. Please come collect your prize at {$ga['location']}.",
                'type'       => 'giveaway_winner',
                'category'   => 'giveaways',
                'icon'       => 'fa-solid fa-trophy',
                'icon_color' => '#f59e0b',
                'actor_id'   => $userId,
                'link'       => '/store?tab=giveaways&past=1',
            ]);

            $remaining = $maxWinners - $newWinnersCount;
            $msg = $shouldEnd
                ? "{$winnerName} has been crowned winner & notified! Giveaway ended."
                : "{$winnerName} has been crowned winner ({$newWinnersCount}/{$maxWinners}) & notified! Pick {$remaining} more winner" . ($remaining === 1 ? '' : 's') . " or end giveaway anytime.";

            return $this->json(array_merge([
                'ok'      => true,
                'ended'   => $shouldEnd,
                'message' => $msg,
            ], self::fetchGiveaways($userId)));
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not select winner.'], 500);
        }
    }

    public function endGiveaway(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $gaId   = (int) $id;
        $userId = (int) auth()->id();

        try {
            $pdo = Database::getInstance()->getPdo();
            $stmt = $pdo->prepare("SELECT * FROM store_giveaways WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $gaId]);
            $ga = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$ga) {
                return $this->json(['error' => 'Giveaway not found.'], 404);
            }
            if ((int) $ga['user_id'] !== $userId) {
                return $this->json(['error' => 'Only the giveaway creator can end this giveaway.'], 403);
            }

            $pdo->prepare("UPDATE store_giveaways SET status = 'ended', ended_at = NOW(), updated_at = NOW() WHERE id = :id")
                ->execute([':id' => $gaId]);

            return $this->json(array_merge([
                'ok'      => true,
                'message' => 'Giveaway moved to Past Giveaways.',
            ], self::fetchGiveaways($userId)));
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not end giveaway.'], 500);
        }
    }

    /**
     * @return array{active: array<int, array<string, mixed>>, past: array<int, array<string, mixed>>}
     */
    public static function fetchGiveaways(int $viewerId): array
    {
        try {
            $pdo = Database::getInstance()->getPdo();
            $rows = $pdo->query(
                "SELECT g.*, u.name AS host_name, u.avatar AS host_avatar, u.is_verified AS host_verified
                   FROM store_giveaways g
                   JOIN users u ON u.id = g.user_id
                  ORDER BY FIELD(g.status, 'active', 'ended'), g.created_at DESC, g.id DESC"
            )->fetchAll(\PDO::FETCH_ASSOC);

            $viewerVerified = false;
            if ($viewerId > 0) {
                $vvStmt = $pdo->prepare("SELECT is_verified FROM users WHERE id = :uid LIMIT 1");
                $vvStmt->execute([':uid' => $viewerId]);
                $viewerVerified = ((int) $vvStmt->fetchColumn()) === 1;
            }

            $entriesStmt = $pdo->query(
                "SELECT e.giveaway_id, e.user_id, e.is_winner, e.has_multiplier, e.entry_answer, e.referred_by, e.shared_at, e.created_at,
                        u.name, u.avatar, u.handle, u.is_verified
                   FROM store_giveaway_entries e
                   JOIN users u ON u.id = e.user_id
                  ORDER BY e.is_winner DESC, e.created_at ASC"
            );
            $byGa = [];
            $refCountsByGa = [];
            foreach ($entriesStmt->fetchAll(\PDO::FETCH_ASSOC) as $er) {
                $gid = (int) $er['giveaway_id'];
                $byGa[$gid][] = $er;
                $refBy = (int) ($er['referred_by'] ?? 0);
                if ($refBy > 0) {
                    $refCountsByGa[$gid][$refBy] = ($refCountsByGa[$gid][$refBy] ?? 0) + 1;
                }
            }

            $active = [];
            $past   = [];

            foreach ($rows as $r) {
                $gid          = (int) $r['id'];
                $entries      = $byGa[$gid] ?? [];
                $refCounts    = $refCountsByGa[$gid] ?? [];
                $joined       = false;
                $winners      = [];
                $participants = [];
                foreach ($entries as $e) {
                    $euId = (int) $e['user_id'];
                    if ($euId === $viewerId) {
                        $joined = true;
                    }
                    $pName = (string) $e['name'];
                    $person = [
                        'id'             => $euId,
                        'name'           => $pName,
                        'initials'       => strtoupper(mb_substr($pName, 0, 2)),
                        'avatar'         => $e['avatar'] ?: null,
                        'handle'         => !empty($e['handle']) ? '@' . ltrim((string) $e['handle'], '@') : null,
                        'is_verified'    => (bool) ($e['is_verified'] ?? false),
                        'is_winner'      => !empty($e['is_winner']),
                        'has_multiplier' => !empty($e['has_multiplier']),
                        'entry_answer'   => !empty($e['entry_answer']) ? (string) $e['entry_answer'] : null,
                        'referred_count' => (int) ($refCounts[$euId] ?? 0),
                        'shared'         => !empty($e['shared_at']),
                        'joined_at'      => !empty($e['created_at']) ? date('M j, g:i A', strtotime((string) $e['created_at'])) : '',
                    ];
                    $participants[] = $person;
                    if ($person['is_winner']) {
                        $winners[] = $person;
                    }
                }

                $entryMode = strtolower(trim((string) ($r['entry_mode'] ?? 'open')));
                if (!in_array($entryMode, ['open', 'question', 'verified', 'invite', 'share'], true)) {
                    $entryMode = 'open';
                }

                $item = [
                    'id'                 => $gid,
                    'host_id'            => (int) $r['user_id'],
                    'is_host'            => (int) $r['user_id'] === $viewerId,
                    'host_name'          => (string) $r['host_name'],
                    'host_initials'      => strtoupper(mb_substr((string) $r['host_name'], 0, 2)),
                    'host_avatar'        => $r['host_avatar'] ?: null,
                    'host_verified'      => (bool) ($r['host_verified'] ?? false),
                    'title'              => (string) $r['title'],
                    'prize_name'         => (string) $r['prize_name'],
                    'description'        => (string) $r['description'],
                    'category'           => (string) $r['category'],
                    'location'           => (string) $r['location'],
                    'image_url'          => $r['image_url'] ?: null,
                    'max_winners'        => (int) ($r['max_winners'] ?? 1),
                    'entry_mode'         => $entryMode,
                    'entry_question'     => !empty($r['entry_question']) ? (string) $r['entry_question'] : null,
                    'viewer_is_verified' => $viewerVerified,
                    'viewer_id'          => $viewerId,
                    'ends_at'            => !empty($r['ends_at']) ? date('c', strtotime((string) $r['ends_at'])) : null,
                    'ends_at_ms'         => !empty($r['ends_at']) ? (int) (strtotime((string) $r['ends_at']) * 1000) : null,
                    'created_at_ms'      => !empty($r['created_at']) ? (int) (strtotime((string) $r['created_at']) * 1000) : 0,
                    'ends_label'         => !empty($r['ends_at']) ? date('M j, Y • g:i A', strtotime((string) $r['ends_at'])) : 'Until host picks winner',
                    'ended_label'        => !empty($r['ended_at']) ? date('M j, Y', strtotime((string) $r['ended_at'])) : '',
                    'status'             => (string) $r['status'],
                    'entries_count'      => count($entries),
                    'has_joined'         => $joined,
                    'participants'       => $participants,
                    'winners'            => $winners,
                ];

                if ($item['status'] === 'active') {
                    $active[] = $item;
                } else {
                    $past[] = $item;
                }
            }

            return ['active' => $active, 'past' => $past];
        } catch (\Throwable) {
            return ['active' => [], 'past' => []];
        }
    }

    /** @return string[] */
    private function handleMultiUpload(string $field, int $userId): array
    {
        if (empty($_FILES[$field])) {
            return [];
        }
        $files = $_FILES[$field];
        $uploadRoot = dirname(__DIR__, 2) . '/public/' . self::UPLOAD_DIR;
        if (!is_dir($uploadRoot)) {
            mkdir($uploadRoot, 0755, true);
        }

        $urls = [];
        $names = is_array($files['name']) ? $files['name'] : [$files['name']];
        $tmps  = is_array($files['tmp_name']) ? $files['tmp_name'] : [$files['tmp_name']];
        $errs  = is_array($files['error']) ? $files['error'] : [$files['error']];
        $sizes = is_array($files['size']) ? $files['size'] : [$files['size']];

        $count = min(count($names), 5);
        for ($i = 0; $i < $count; $i++) {
            if (($errs[$i] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) continue;
            if (($sizes[$i] ?? 0) > self::MAX_SIZE) continue;
            $tmp = $tmps[$i] ?? '';
            if (!$tmp || !is_uploaded_file($tmp)) continue;

            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime  = $finfo ? (string) finfo_file($finfo, $tmp) : '';
            if ($finfo) finfo_close($finfo);
            if (!in_array($mime, self::ALLOWED_MIME, true)) continue;

            $ext = match ($mime) {
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/gif'  => 'gif',
                'image/webp' => 'webp',
                default      => 'jpg',
            };
            $filename = 'store_' . $userId . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            if (move_uploaded_file($tmp, $uploadRoot . '/' . $filename)) {
                $urls[] = '/' . self::UPLOAD_DIR . '/' . $filename;
            }
        }
        return $urls;
    }
}
