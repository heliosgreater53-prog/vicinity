<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Business;
use App\Models\Event;
use App\Models\Post;
use Core\Controller;
use Core\Database;
use Core\Request;
use Core\Response;

class HomeController extends Controller
{
    public function index(Request $request): Response
    {
        $posts      = [];
        $events     = [];
        $businesses = [];
        $currentUser = auth()->user();

        try {
            // Only show main-feed posts posted by people in the current user's community
            $lga      = trim((string) ($currentUser->lga ?? ''));
            $location = trim((string) ($currentUser->location ?? ''));
            $lgaKey   = strtolower($lga);
            $userId   = (int) ($currentUser->id ?? 0);
            $pdo      = Database::getInstance()->getPdo();

            if ($lga !== '' && $lgaKey !== 'other') {
                $stmt = $pdo->prepare(
                    "SELECT p.*
                       FROM posts p
                       JOIN users u ON u.id = p.user_id
                      WHERE p.feed = 'main'
                        AND LOWER(TRIM(COALESCE(u.lga, ''))) = :lga
                      ORDER BY p.created_at DESC, p.id DESC
                      LIMIT 20"
                );
                $stmt->execute([':lga' => $lgaKey]);
                $posts = Post::hydrateAll($stmt->fetchAll(\PDO::FETCH_ASSOC));
            } elseif ($location !== '') {
                $stmt = $pdo->prepare(
                    "SELECT p.*
                       FROM posts p
                       JOIN users u ON u.id = p.user_id
                      WHERE p.feed = 'main'
                        AND (u.lga IS NULL OR TRIM(u.lga) = '' OR LOWER(TRIM(u.lga)) = 'other')
                        AND LOWER(TRIM(COALESCE(u.location, ''))) = :location
                      ORDER BY p.created_at DESC, p.id DESC
                      LIMIT 20"
                );
                $stmt->execute([':location' => strtolower($location)]);
                $posts = Post::hydrateAll($stmt->fetchAll(\PDO::FETCH_ASSOC));
            } elseif ($userId > 0) {
                $stmt = $pdo->prepare(
                    "SELECT p.*
                       FROM posts p
                      WHERE p.feed = 'main'
                        AND p.user_id = :uid
                      ORDER BY p.created_at DESC, p.id DESC
                      LIMIT 20"
                );
                $stmt->execute([':uid' => $userId]);
                $posts = Post::hydrateAll($stmt->fetchAll(\PDO::FETCH_ASSOC));
            }

            $events     = Event::hydrateAll(Event::query()->latest('event_date')->limit(3)->get());
            $businesses = Business::hydrateAll(Business::query()->latest()->limit(4)->get());
        } catch (\Throwable $e) {
            // Database not yet configured or connection offline - views handle empty state gracefully
        }

        return $this->view('home.index', [
            'title'      => 'Vicinity – Local Feed',
            'posts'      => $posts,
            'events'     => $events,
            'businesses' => $businesses,
        ]);
    }
}
