<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Business;
use App\Models\BusinessProduct;
use App\Models\BusinessService;
use App\Models\SavedItem;
use App\Services\NotificationService;
use Core\Controller;
use Core\Database;
use Core\Request;
use Core\Response;

class BusinessController extends Controller
{
    // ── Upload configuration ──────────────────────────────────────────────────

    /** Allowed MIME types for image uploads */
    private const ALLOWED_MIME = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

    /** Max file size in bytes (2 MB) */
    private const MAX_SIZE = 2 * 1024 * 1024;

    /** Public-relative path for uploaded business images */
    private const UPLOAD_DIR = 'uploads/businesses';

    // ── Actions ───────────────────────────────────────────────────────────────

    public function index(Request $request): Response
    {
        $category   = $request->get('category');
        $search     = $request->get('q');
        $businesses = [];
        $dbError    = null;

        try {
            $query = Business::query();
            if ($category && $category !== 'All') {
                $query->where('category', $category);
            }
            if ($search) {
                $query->where('name', 'LIKE', "%{$search}%");
            }
            $businesses = Business::hydrateAll($query->latest()->get());
        } catch (\Throwable $e) {
            $dbError = $e->getMessage();
        }

        $savedBusinessIds = SavedItem::savedIdsForUser((int) (auth()->id() ?? 0), 'business');

        return $this->view('business.index', [
            'title'            => 'Local Businesses – Vicinity',
            'businesses'       => $businesses,
            'category'         => $category,
            'search'           => $search,
            'dbError'          => $dbError,
            'savedBusinessIds' => $savedBusinessIds,
        ]);
    }

    public function detail(Request $request, string|int $id): Response
    {
        $business = null;
        $products = [];
        $services = [];

        try {
            $business = Business::find((int) $id);
            if ($business) {
                $products = $business->products();
                $services = $business->businessServices();
            }
        } catch (\Throwable) {
            // ignore DB errors; view handles missing data gracefully
        }

        if (!$business) {
            session()->flash('error', 'The requested business listing was not found.');
            return $this->redirect('/businesses');
        }

        $userId           = (int) (auth()->id() ?? 0);
        $savedBusinessIds = SavedItem::savedIdsForUser($userId, 'business');
        $isFollowing      = false;
        $followersCount   = 0;
        $reviewsPayload   = ['average' => 0.0, 'count' => 0, 'distribution' => [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0], 'is_owner' => false, 'my_review' => null, 'reviews' => []];
        $hasPendingVerify = false;

        try {
            $pdo = Database::getInstance()->getPdo();
            $cntStmt = $pdo->prepare("SELECT COUNT(*) FROM business_followers WHERE business_id = :bid");
            $cntStmt->execute([':bid' => (int) $business->id]);
            $followersCount = (int) $cntStmt->fetchColumn();

            if ($userId > 0) {
                $fStmt = $pdo->prepare(
                    "SELECT 1 FROM business_followers WHERE business_id = :bid AND user_id = :uid LIMIT 1"
                );
                $fStmt->execute([':bid' => (int) $business->id, ':uid' => $userId]);
                $isFollowing = (bool) $fStmt->fetchColumn();
            }

            $reviewsPayload = BusinessReviewController::buildPayload($pdo, (int) $business->id, $userId, (int) $business->user_id);

            $vStmt = $pdo->prepare(
                "SELECT 1 FROM verification_requests WHERE entity_type = 'business' AND entity_id = :bid AND status = 'pending' LIMIT 1"
            );
            $vStmt->execute([':bid' => (int) $business->id]);
            $hasPendingVerify = (bool) $vStmt->fetchColumn();
        } catch (\Throwable) {
            // graceful fallback
        }

        return $this->view('business.detail', [
            'title'            => $business->name . ' – Vicinity',
            'business'         => $business,
            'products'         => $products,
            'services'         => $services,
            'isSaved'          => isset($savedBusinessIds[(int) $business->id]),
            'isFollowing'      => $isFollowing,
            'followersCount'   => $followersCount,
            'reviewsPayload'   => $reviewsPayload,
            'hasPendingVerify' => $hasPendingVerify,
        ]);
    }

    public function create(): Response
    {
        return $this->view('business.list', [
            'title' => 'Register a Business – Vicinity',
        ]);
    }

    public function store(Request $request): Response
    {
        $userId = auth()->id();
        if (!$userId) {
            session()->flash('error', 'You must be logged in to register a business.');
            return $this->redirect('/login');
        }

        // ── Validation (required core fields only) ─────────────────────────
        $errors = $this->validate([
            'name'     => 'required|min:2|max:150',
            'category' => 'required',
            'address'  => 'required',
        ]);

        if (!empty($errors)) {
            session()->flash('errors', $errors);
            foreach (['name','category','address','description','phone','email',
                      'website','opening_hours','price_range'] as $f) {
                session()->flash('_old_' . $f, $request->post($f));
            }
            return $this->back();
        }

        // ── Handle image uploads ────────────────────────────────────────────
        $logoPath      = $this->handleUpload('logo',         $userId);
        $coverPath     = $this->handleUpload('cover_image',  $userId);

        // ── Persist the Business record ─────────────────────────────────────
        try {
            $business = Business::create([
                'user_id'       => $userId,
                'name'          => $request->post('name'),
                'category'      => $request->post('category'),
                'address'       => $request->post('address'),
                'phone'         => $request->post('phone')         ?: null,
                'email'         => $request->post('email')         ?: null,
                'website'       => $request->post('website')       ?: null,
                'description'   => $request->post('description')   ?: null,
                'logo'          => $logoPath,
                'cover_image'   => $coverPath,
                // `image` mirrors cover for card thumbnails on the directory page
                'image'         => $coverPath,
                'rating'        => 5.0,
                'reviews_count' => 0,
                'price_range'   => $request->post('price_range')   ?: '₦₦ • Moderate',
                'status'        => 'Open Now',
                'opening_hours' => $request->post('opening_hours') ?: '8AM - 8PM',
            ]);
        } catch (\Throwable $e) {
            session()->flash('error', 'Failed to register business: ' . $e->getMessage());
            return $this->back();
        }

        // ── Persist Products (optional) ─────────────────────────────────────
        $rawProducts = $request->post('products');
        if (is_array($rawProducts)) {
            foreach ($rawProducts as $item) {
                $pName = trim((string) ($item['name'] ?? ''));
                if ($pName === '') {
                    continue;
                }
                try {
                    BusinessProduct::create([
                        'business_id' => $business->id,
                        'name'        => $pName,
                        'description' => trim((string) ($item['description'] ?? '')) ?: null,
                        'price'       => trim((string) ($item['price']       ?? '')) ?: null,
                    ]);
                } catch (\Throwable) {
                    // Non-fatal: skip invalid row
                }
            }
        }

        // ── Persist Services (optional) ─────────────────────────────────────
        $rawServices = $request->post('services');
        if (is_array($rawServices)) {
            foreach ($rawServices as $item) {
                $sName = trim((string) ($item['name'] ?? ''));
                if ($sName === '') {
                    continue;
                }
                try {
                    BusinessService::create([
                        'business_id' => $business->id,
                        'name'        => $sName,
                        'description' => trim((string) ($item['description'] ?? '')) ?: null,
                        'icon'        => trim((string) ($item['icon']        ?? '')) ?: 'fa-circle-check',
                    ]);
                } catch (\Throwable) {
                    // Non-fatal: skip invalid row
                }
            }
        }

        $actor      = auth()->user();
        $actorName  = $actor->name ?? 'A neighbor';
        $recipients = NotificationService::allUserIds((int) $userId);
        NotificationService::notifyUsers($recipients, [
            'title'      => 'New business: ' . $business->name,
            'message'    => "{$actorName} listed {$business->name} ({$business->category}) at {$business->address}",
            'type'       => 'new_business',
            'category'   => 'businesses',
            'icon'       => 'fa-solid fa-store',
            'icon_color' => '#6d597a',
            'actor_id'   => (int) $userId,
            'link'       => '/businesses/' . (int) $business->id,
        ]);

        session()->flash('success', 'Your business has been successfully registered!');
        return $this->redirect('/businesses/' . $business->id);
    }

    /**
     * POST /api/businesses/:id/follow
     */
    public function toggleFollow(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $businessId = (int) $id;
        $userId     = (int) auth()->id();

        try {
            $pdo = Database::getInstance()->getPdo();
            if (!Business::find($businessId)) {
                return $this->json(['error' => 'Business not found.'], 404);
            }

            $chk = $pdo->prepare(
                "SELECT id FROM business_followers WHERE business_id = :bid AND user_id = :uid LIMIT 1"
            );
            $chk->execute([':bid' => $businessId, ':uid' => $userId]);
            $existingId = $chk->fetchColumn();

            if ($existingId) {
                $pdo->prepare("DELETE FROM business_followers WHERE id = :id")
                    ->execute([':id' => (int) $existingId]);
                $following = false;
            } else {
                $pdo->prepare(
                    "INSERT INTO business_followers (business_id, user_id, created_at) VALUES (:bid, :uid, NOW())"
                )->execute([':bid' => $businessId, ':uid' => $userId]);
                $following = true;
            }

            $cntStmt = $pdo->prepare("SELECT COUNT(*) FROM business_followers WHERE business_id = :bid");
            $cntStmt->execute([':bid' => $businessId]);
            $followersCount = (int) $cntStmt->fetchColumn();

            return $this->json([
                'ok'              => true,
                'business_id'     => $businessId,
                'following'       => $following,
                'followers_count' => $followersCount,
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not update follow status.'], 500);
        }
    }

    /**
     * POST /businesses/:id/update
     * Business owner updates listing info -> notifies all followers.
     */
    public function update(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->redirect('/login');
        }

        $userId   = (int) auth()->id();
        $business = Business::find((int) $id);
        if (!$business) {
            session()->flash('error', 'Business not found.');
            return $this->redirect('/businesses');
        }

        if ((int) $business->user_id !== $userId) {
            session()->flash('error', 'Only the business owner can update this listing.');
            return $this->redirect('/businesses/' . (int) $business->id);
        }

        $fields = [
            'status'        => 'Status',
            'opening_hours' => 'Opening Hours',
            'price_range'   => 'Price Range',
            'address'       => 'Address',
            'phone'         => 'Phone',
            'description'   => 'Description',
        ];

        $updates = [];
        $changedLabels = [];
        foreach ($fields as $key => $label) {
            $incoming = trim((string) ($request->post($key) ?? ''));
            if ($key === 'address' && $incoming === '') {
                continue;
            }
            $current = trim((string) ($business->$key ?? ''));
            if ($incoming !== $current) {
                $updates[$key] = $incoming !== '' ? $incoming : null;
                $changedLabels[] = $label;
            }
        }

        if (!empty($updates)) {
            $business->update($updates);
            $summary = implode(', ', $changedLabels);
            $followers = NotificationService::businessFollowerIds((int) $business->id, $userId);
            NotificationService::notifyUsers($followers, [
                'title'      => "{$business->name} updated their info",
                'message'    => "Updated {$summary}" . (!empty($updates['status']) ? " (now: {$updates['status']})" : '') . (!empty($updates['opening_hours']) ? " — Hours: {$updates['opening_hours']}" : ''),
                'type'       => 'business_update',
                'category'   => 'businesses',
                'icon'       => 'fa-solid fa-store',
                'icon_color' => '#2b7a78',
                'actor_id'   => $userId,
                'link'       => '/businesses/' . (int) $business->id,
            ]);
            session()->flash('success', 'Business information updated and followers notified.');
        } else {
            session()->flash('success', 'No changes were made.');
        }

        return $this->redirect('/businesses/' . (int) $business->id);
    }

    // ── Private helpers ───────────────────────────────────────────────────────

    /**
     * Handle a single image file upload from $_FILES.
     *
     * Returns the public-relative URL path on success (e.g. "/uploads/businesses/abc.jpg"),
     * or null if no file was uploaded or validation fails.
     */
    private function handleUpload(string $field, int $userId): ?string
    {
        if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $file  = $_FILES[$field];
        $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;

        if ($error !== UPLOAD_ERR_OK) {
            return null; // silently skip — form validation handles required-ness
        }

        // Size guard
        if ($file['size'] > self::MAX_SIZE) {
            session()->flash('error', "The {$field} file is too large. Maximum size is 2 MB.");
            return null;
        }

        // MIME type guard (read actual bytes, not trusting browser MIME)
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, self::ALLOWED_MIME, true)) {
            session()->flash('error', "The {$field} file must be a JPG, PNG, GIF, or WebP image.");
            return null;
        }

        // Derive extension from actual MIME
        $ext = match($mime) {
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/gif'  => 'gif',
            'image/webp' => 'webp',
            default      => 'jpg',
        };

        // Build a unique filename
        $filename   = $field . '_' . $userId . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $uploadRoot = dirname(__DIR__, 2) . '/public/' . self::UPLOAD_DIR;
        $destPath   = $uploadRoot . '/' . $filename;

        if (!is_dir($uploadRoot)) {
            mkdir($uploadRoot, 0755, true);
        }

        if (!move_uploaded_file($file['tmp_name'], $destPath)) {
            return null;
        }

        // Return root-relative URL the app can use with asset()
        return '/' . self::UPLOAD_DIR . '/' . $filename;
    }
}
