<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Business;
use App\Models\Event;
use App\Models\Post;
use App\Models\SavedItem;
use App\Models\StoreItem;
use Core\Controller;
use Core\Database;
use Core\Request;
use Core\Response;

class SavedController extends Controller
{
    public function index(Request $request): Response
    {
        $userId          = (int) (auth()->id() ?? 0);
        $savedPosts      = [];
        $savedBusinesses = [];
        $savedEvents     = [];
        $savedStore      = [];
        $collections     = [];

        if ($userId > 0) {
            try {
                $pdo = Database::getInstance()->getPdo();

                $cStmt = $pdo->prepare(
                    "SELECT sc.*,
                            (SELECT COUNT(*) FROM saved_items si WHERE si.collection_id = sc.id AND si.user_id = :uid1) AS items_count
                       FROM saved_collections sc
                      WHERE sc.user_id = :uid2
                      ORDER BY sc.name ASC"
                );
                $cStmt->execute([':uid1' => $userId, ':uid2' => $userId]);
                $collections = $cStmt->fetchAll(\PDO::FETCH_ASSOC);

                $rows = $pdo->prepare(
                    "SELECT * FROM saved_items WHERE user_id = :uid ORDER BY created_at DESC, id DESC"
                );
                $rows->execute([':uid' => $userId]);
                $entries = SavedItem::hydrateAll($rows->fetchAll(\PDO::FETCH_ASSOC));

                foreach ($entries as $entry) {
                    $target = $entry->item();
                    if (!$target) {
                        continue;
                    }

                    $record = [
                        'saved_id'      => (int) $entry->id,
                        'collection_id' => $entry->collection_id !== null ? (int) $entry->collection_id : null,
                        'created_at'    => (string) $entry->created_at,
                        'item'          => $target,
                    ];

                    match ($entry->item_type) {
                        'post'     => $savedPosts[]      = $record,
                        'business' => $savedBusinesses[] = $record,
                        'event'    => $savedEvents[]     = $record,
                        'store'    => $savedStore[]      = $record,
                        default    => null,
                    };
                }
            } catch (\Throwable) {
                // graceful fallback
            }
        }

        $totalSaved = count($savedPosts) + count($savedBusinesses) + count($savedEvents) + count($savedStore);

        return $this->view('saved.index', [
            'title'           => 'Saved Items – Vicinity',
            'savedPosts'      => $savedPosts,
            'savedBusinesses' => $savedBusinesses,
            'savedEvents'     => $savedEvents,
            'savedStore'      => $savedStore,
            'collections'     => $collections,
            'totalSaved'      => $totalSaved,
        ]);
    }

    /**
     * GET /api/saved/collections
     * Return user's custom collections list (used by Save-to-Folder popover).
     */
    public function listCollections(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }
        return $this->json(['ok' => true, 'collections' => self::collectionsForUser((int) auth()->id())]);
    }

    /**
     * Static helper for layouts/main.php and SavedController.
     */
    public static function collectionsForUser(int $userId): array
    {
        if ($userId <= 0) {
            return [];
        }
        try {
            $pdo = Database::getInstance()->getPdo();
            $stmt = $pdo->prepare(
                "SELECT sc.id, sc.name, sc.icon, sc.color,
                        (SELECT COUNT(*) FROM saved_items si WHERE si.collection_id = sc.id AND si.user_id = :uid1) AS items_count
                   FROM saved_collections sc
                  WHERE sc.user_id = :uid2
                  ORDER BY sc.name ASC"
            );
            $stmt->execute([':uid1' => $userId, ':uid2' => $userId]);
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\Throwable) {
            return [];
        }
    }

    /**
     * Toggle bookmark state (or save directly into a chosen collection) for a post, business, event, or store item.
     */
    public function toggle(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $userId   = (int) auth()->id();
        $itemType = strtolower(trim((string) ($request->post('item_type') ?? $request->json('item_type') ?? '')));
        $itemId   = (int) ($request->post('item_id') ?? $request->json('item_id') ?? 0);
        $rawCol   = $request->post('collection_id') ?? $request->json('collection_id');
        $hasCol   = $rawCol !== null;
        $colId    = ($rawCol !== null && $rawCol !== '' && $rawCol !== 'none' && (int) $rawCol > 0) ? (int) $rawCol : null;

        if (!in_array($itemType, ['post', 'business', 'event', 'store'], true) || $itemId <= 0) {
            return $this->json(['error' => 'Invalid item specified.'], 422);
        }

        try {
            $db  = Database::getInstance();
            $pdo = $db->getPdo();

            $exists = match ($itemType) {
                'post'     => Post::find($itemId) !== null,
                'business' => Business::find($itemId) !== null,
                'event'    => Event::find($itemId) !== null,
                'store'    => StoreItem::find($itemId) !== null,
            };

            if (!$exists) {
                return $this->json(['error' => ucfirst($itemType) . ' not found.'], 404);
            }

            if ($colId !== null) {
                $vCol = $pdo->prepare("SELECT id FROM saved_collections WHERE id = :cid AND user_id = :uid LIMIT 1");
                $vCol->execute([':cid' => $colId, ':uid' => $userId]);
                if (!$vCol->fetchColumn()) {
                    $colId = null;
                }
            }

            $chk = $pdo->prepare(
                "SELECT id, collection_id FROM saved_items WHERE user_id = :uid AND item_type = :type AND item_id = :iid LIMIT 1"
            );
            $chk->execute([':uid' => $userId, ':type' => $itemType, ':iid' => $itemId]);
            $existing = $chk->fetch(\PDO::FETCH_ASSOC);

            if ($existing) {
                if ($hasCol) {
                    // Explicit folder choice on an already-saved item updates its folder instead of removing it
                    $pdo->prepare("UPDATE saved_items SET collection_id = :cid WHERE id = :id")
                        ->execute([':cid' => $colId, ':id' => (int) $existing['id']]);
                    $saved = true;
                } else {
                    $del = $pdo->prepare(
                        "DELETE FROM saved_items WHERE user_id = :uid AND item_type = :type AND item_id = :iid"
                    );
                    $del->execute([':uid' => $userId, ':type' => $itemType, ':iid' => $itemId]);
                    $saved = false;
                    $colId = null;
                }
            } else {
                $db->table('saved_items')->insert([
                    'user_id'       => $userId,
                    'item_type'     => $itemType,
                    'item_id'       => $itemId,
                    'collection_id' => $colId,
                    'created_at'    => now(),
                ]);
                $saved = true;
            }

            $cnt = $pdo->prepare("SELECT COUNT(*) FROM saved_items WHERE user_id = :uid");
            $cnt->execute([':uid' => $userId]);
            $totalSaved = (int) $cnt->fetchColumn();

            return $this->json([
                'ok'            => true,
                'saved'         => $saved,
                'item_type'     => $itemType,
                'item_id'       => $itemId,
                'collection_id' => $colId,
                'total_saved'   => $totalSaved,
                'collections'   => self::collectionsForUser($userId),
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not update bookmark.'], 500);
        }
    }

    public function createCollection(Request $request): Response
    {
        if (!auth()->check()) return $this->json(['error' => 'Unauthorized'], 401);
        $userId = (int) auth()->id();
        $name   = trim((string) ($request->post('name') ?? $request->json('name') ?? ''));
        $icon   = trim((string) ($request->post('icon') ?? $request->json('icon') ?? 'fa-folder'));
        $color  = trim((string) ($request->post('color') ?? $request->json('color') ?? '#26a65b'));

        if (mb_strlen($name) < 2 || mb_strlen($name) > 80) {
            return $this->json(['error' => 'Collection name must be 2–80 characters.'], 422);
        }
        $allowedIcons = ['fa-folder', 'fa-star', 'fa-heart', 'fa-utensils', 'fa-wrench', 'fa-calendar-check', 'fa-bag-shopping', 'fa-house', 'fa-bolt', 'fa-bookmark'];
        if (!in_array($icon, $allowedIcons, true)) $icon = 'fa-folder';
        if (!preg_match('/^#[0-9a-fA-F]{6}$/', $color)) $color = '#26a65b';

        try {
            $pdo = Database::getInstance()->getPdo();
            $chk = $pdo->prepare("SELECT id FROM saved_collections WHERE user_id = :uid AND name = :n LIMIT 1");
            $chk->execute([':uid' => $userId, ':n' => $name]);
            if ($chk->fetchColumn()) {
                return $this->json(['error' => 'You already have a collection with that name.'], 422);
            }
            $pdo->prepare(
                "INSERT INTO saved_collections (user_id, name, icon, color, created_at) VALUES (:uid, :n, :i, :c, NOW())"
            )->execute([':uid' => $userId, ':n' => $name, ':i' => $icon, ':c' => $color]);
            $cid = (int) $pdo->lastInsertId();

            return $this->json([
                'ok'         => true,
                'collection' => ['id' => $cid, 'name' => $name, 'icon' => $icon, 'color' => $color, 'items_count' => 0],
            ], 201);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not create collection.'], 500);
        }
    }

    public function deleteCollection(Request $request, string|int $id): Response
    {
        if (!auth()->check()) return $this->json(['error' => 'Unauthorized'], 401);
        $userId = (int) auth()->id();
        $cid    = (int) $id;

        try {
            $pdo = Database::getInstance()->getPdo();
            $pdo->prepare("UPDATE saved_items SET collection_id = NULL WHERE collection_id = :cid AND user_id = :uid")
                ->execute([':cid' => $cid, ':uid' => $userId]);
            $pdo->prepare("DELETE FROM saved_collections WHERE id = :cid AND user_id = :uid")
                ->execute([':cid' => $cid, ':uid' => $userId]);
            return $this->json(['ok' => true]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not delete collection.'], 500);
        }
    }

    public function assignCollection(Request $request): Response
    {
        if (!auth()->check()) return $this->json(['error' => 'Unauthorized'], 401);
        $userId  = (int) auth()->id();
        $savedId = (int) ($request->post('saved_id') ?? $request->json('saved_id') ?? 0);
        $rawCid  = $request->post('collection_id') ?? $request->json('collection_id');
        $cid     = ($rawCid === null || $rawCid === '' || (int) $rawCid <= 0) ? null : (int) $rawCid;

        try {
            $pdo = Database::getInstance()->getPdo();
            if ($cid !== null) {
                $chk = $pdo->prepare("SELECT id FROM saved_collections WHERE id = :cid AND user_id = :uid LIMIT 1");
                $chk->execute([':cid' => $cid, ':uid' => $userId]);
                if (!$chk->fetchColumn()) {
                    return $this->json(['error' => 'Collection not found.'], 404);
                }
            }
            $pdo->prepare("UPDATE saved_items SET collection_id = :cid WHERE id = :sid AND user_id = :uid")
                ->execute([':cid' => $cid, ':sid' => $savedId, ':uid' => $userId]);
            return $this->json(['ok' => true, 'saved_id' => $savedId, 'collection_id' => $cid]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not move item.'], 500);
        }
    }
}
