<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Business;
use App\Models\Event;
use App\Models\Post;
use App\Models\SavedItem;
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

        if ($userId > 0) {
            try {
                $rows = Database::getInstance()->getPdo()->prepare(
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
                        'saved_id'   => (int) $entry->id,
                        'created_at' => (string) $entry->created_at,
                        'item'       => $target,
                    ];

                    match ($entry->item_type) {
                        'post'     => $savedPosts[]      = $record,
                        'business' => $savedBusinesses[] = $record,
                        'event'    => $savedEvents[]     = $record,
                        default    => null,
                    };
                }
            } catch (\Throwable $e) {
                // graceful fallback
            }
        }

        $totalSaved = count($savedPosts) + count($savedBusinesses) + count($savedEvents);

        return $this->view('saved.index', [
            'title'           => 'Saved Items – Vicinity',
            'savedPosts'      => $savedPosts,
            'savedBusinesses' => $savedBusinesses,
            'savedEvents'     => $savedEvents,
            'totalSaved'      => $totalSaved,
        ]);
    }

    /**
     * Toggle bookmark state for a post, business, or event in real time.
     */
    public function toggle(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $userId   = (int) auth()->id();
        $itemType = strtolower(trim((string) ($request->post('item_type') ?? $request->json('item_type') ?? '')));
        $itemId   = (int) ($request->post('item_id') ?? $request->json('item_id') ?? 0);

        if (!in_array($itemType, ['post', 'business', 'event'], true) || $itemId <= 0) {
            return $this->json(['error' => 'Invalid item specified.'], 422);
        }

        try {
            $db  = Database::getInstance();
            $pdo = $db->getPdo();

            $exists = match ($itemType) {
                'post'     => Post::find($itemId) !== null,
                'business' => Business::find($itemId) !== null,
                'event'    => Event::find($itemId) !== null,
            };

            if (!$exists) {
                return $this->json(['error' => ucfirst($itemType) . ' not found.'], 404);
            }

            $chk = $pdo->prepare(
                "SELECT id FROM saved_items WHERE user_id = :uid AND item_type = :type AND item_id = :iid LIMIT 1"
            );
            $chk->execute([':uid' => $userId, ':type' => $itemType, ':iid' => $itemId]);
            $existingIds = $chk->fetchAll(\PDO::FETCH_COLUMN);

            if (!empty($existingIds)) {
                $del = $pdo->prepare(
                    "DELETE FROM saved_items WHERE user_id = :uid AND item_type = :type AND item_id = :iid"
                );
                $del->execute([':uid' => $userId, ':type' => $itemType, ':iid' => $itemId]);
                $saved = false;
            } else {
                $db->table('saved_items')->insert([
                    'user_id'    => $userId,
                    'item_type'  => $itemType,
                    'item_id'    => $itemId,
                    'created_at' => now(),
                ]);
                $saved = true;
            }

            $cnt = $pdo->prepare("SELECT COUNT(*) FROM saved_items WHERE user_id = :uid");
            $cnt->execute([':uid' => $userId]);
            $totalSaved = (int) $cnt->fetchColumn();

            return $this->json([
                'ok'          => true,
                'saved'       => $saved,
                'item_type'   => $itemType,
                'item_id'     => $itemId,
                'total_saved' => $totalSaved,
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not update bookmark.'], 500);
        }
    }
}
