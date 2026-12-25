<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\NotificationService;
use Core\Controller;
use Core\Database;
use Core\Request;
use Core\Response;

class NewsController extends Controller
{
    public const CATEGORIES = [
        'local'     => ['label' => 'Local News', 'icon' => 'fa-newspaper'],
        'community' => ['label' => 'Community', 'icon' => 'fa-people-roof'],
        'safety'    => ['label' => 'Safety', 'icon' => 'fa-shield-halved'],
        'utilities' => ['label' => 'Utilities & Power', 'icon' => 'fa-bolt'],
        'business'  => ['label' => 'Business', 'icon' => 'fa-store'],
        'events'    => ['label' => 'Events', 'icon' => 'fa-calendar-days'],
        'sports'    => ['label' => 'Sports', 'icon' => 'fa-futbol'],
        'opinion'   => ['label' => 'Reports & Opinion', 'icon' => 'fa-pen-nib'],
    ];

    private const ALLOWED_MIME = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    private const MAX_SIZE     = 5 * 1024 * 1024;
    private const UPLOAD_DIR   = 'uploads/news';

    public function index(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->redirect('/login');
        }

        $articles = self::fetchArticles((int) auth()->id());

        return $this->view('news.index', [
            'title'      => 'Local News – Vicinity',
            'articles'   => $articles,
            'categories' => self::CATEGORIES,
        ]);
    }

    public function feed(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $category = trim((string) ($request->get('category') ?? ''));
        $q        = trim((string) ($request->get('q') ?? ''));
        return $this->json([
            'ok'       => true,
            'articles' => self::fetchArticles((int) auth()->id(), $category, $q),
        ]);
    }

    public function show(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $articleId = (int) $id;
        $userId    = (int) auth()->id();

        try {
            $pdo = Database::getInstance()->getPdo();
            $pdo->prepare("UPDATE news_articles SET views_count = views_count + 1 WHERE id = :id")
                ->execute([':id' => $articleId]);
            $all = self::fetchArticles($userId);
            foreach ($all as $a) {
                if ($a['id'] === $articleId) {
                    return $this->json(['ok' => true, 'article' => $a]);
                }
            }
            return $this->json(['error' => 'Article not found.'], 404);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not load article.'], 500);
        }
    }

    public function store(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $userId     = (int) auth()->id();
        $user       = auth()->user();
        $headline   = trim((string) ($request->post('headline') ?? $request->json('headline') ?? ''));
        $summary    = trim((string) ($request->post('summary') ?? $request->json('summary') ?? ''));
        $body       = trim((string) ($request->post('body') ?? $request->json('body') ?? ''));
        $category   = strtolower(trim((string) ($request->post('category') ?? $request->json('category') ?? 'local')));
        $area       = trim((string) ($request->post('area') ?? $request->json('area') ?? ''));
        $isBreaking = !empty($request->post('is_breaking') ?? $request->json('is_breaking')) ? 1 : 0;

        if (!array_key_exists($category, self::CATEGORIES)) {
            $category = 'local';
        }
        if (mb_strlen($headline) < 5) {
            return $this->json(['error' => 'Please enter a headline (at least 5 characters).'], 422);
        }
        if (mb_strlen($body) < 15) {
            return $this->json(['error' => 'Please write the full news report (at least 15 characters).'], 422);
        }
        if ($summary === '') {
            $flat = trim(preg_replace('/\s+/', ' ', $body) ?? $body);
            $summary = mb_strlen($flat) > 180 ? mb_substr($flat, 0, 177) . '...' : $flat;
        }

        $coverImage = $this->handleUpload('cover_image', $userId);
        if (!$coverImage) {
            $urlInput = trim((string) ($request->post('cover_url') ?? $request->json('cover_url') ?? ''));
            if ($urlInput !== '' && (str_starts_with($urlInput, '/') || preg_match('#^https?://#i', $urlInput))) {
                $coverImage = mb_substr($urlInput, 0, 500);
            }
        }

        try {
            $pdo = Database::getInstance()->getPdo();
            $stmt = $pdo->prepare(
                "INSERT INTO news_articles (user_id, headline, summary, body, category, area, lga, cover_image, is_breaking, helpful_count, views_count, created_at, updated_at)
                 VALUES (:uid, :h, :s, :b, :c, :a, :l, :img, :br, 0, 0, NOW(), NOW())"
            );
            $stmt->execute([
                ':uid' => $userId,
                ':h'   => mb_substr($headline, 0, 180),
                ':s'   => mb_substr($summary, 0, 360),
                ':b'   => $body,
                ':c'   => $category,
                ':a'   => $area !== '' ? mb_substr($area, 0, 150) : ($user ? $user->communityLabel() : null),
                ':l'   => $user->lga ?? null,
                ':img' => $coverImage,
                ':br'  => $isBreaking,
            ]);
            $articleId = (int) $pdo->lastInsertId();

            $recipients = NotificationService::communityNeighborIds($userId);
            $catLabel   = self::CATEGORIES[$category]['label'] ?? 'News';
            NotificationService::notifyUsers($recipients, [
                'title'      => ($isBreaking ? 'Breaking: ' : "{$catLabel}: ") . mb_substr($headline, 0, 90),
                'message'    => ($user->name ?? 'A neighbor') . ' published a news report on Vicinity.',
                'type'       => 'news_report',
                'category'   => $category === 'safety' ? 'security' : 'posts',
                'icon'       => 'fa-solid fa-newspaper',
                'icon_color' => $isBreaking ? '#dc2626' : '#267c26',
                'actor_id'   => $userId,
                'link'       => '/news?article=' . $articleId,
            ]);

            return $this->json([
                'ok'         => true,
                'article_id' => $articleId,
                'articles'   => self::fetchArticles($userId),
            ], 201);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not publish news report.'], 500);
        }
    }

    public function update(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $articleId  = (int) $id;
        $userId     = (int) auth()->id();
        $headline   = trim((string) ($request->post('headline') ?? $request->json('headline') ?? ''));
        $summary    = trim((string) ($request->post('summary') ?? $request->json('summary') ?? ''));
        $body       = trim((string) ($request->post('body') ?? $request->json('body') ?? ''));
        $category   = strtolower(trim((string) ($request->post('category') ?? $request->json('category') ?? 'local')));
        $area       = trim((string) ($request->post('area') ?? $request->json('area') ?? ''));
        $isBreaking = !empty($request->post('is_breaking') ?? $request->json('is_breaking')) ? 1 : 0;

        if (!array_key_exists($category, self::CATEGORIES)) {
            $category = 'local';
        }
        if (mb_strlen($headline) < 5 || mb_strlen($body) < 15) {
            return $this->json(['error' => 'Headline and report body are required.'], 422);
        }
        if ($summary === '') {
            $flat = trim(preg_replace('/\s+/', ' ', $body) ?? $body);
            $summary = mb_strlen($flat) > 180 ? mb_substr($flat, 0, 177) . '...' : $flat;
        }

        try {
            $pdo = Database::getInstance()->getPdo();
            $chk = $pdo->prepare("SELECT user_id FROM news_articles WHERE id = :id LIMIT 1");
            $chk->execute([':id' => $articleId]);
            $owner = $chk->fetchColumn();
            if (!$owner || (int) $owner !== $userId) {
                return $this->json(['error' => 'You can only edit your own news report.'], 403);
            }

            $pdo->prepare(
                "UPDATE news_articles
                    SET headline = :h, summary = :s, body = :b, category = :c, area = :a, is_breaking = :br, updated_at = NOW()
                  WHERE id = :id"
            )->execute([
                ':h'  => mb_substr($headline, 0, 180),
                ':s'  => mb_substr($summary, 0, 360),
                ':b'  => $body,
                ':c'  => $category,
                ':a'  => $area !== '' ? mb_substr($area, 0, 150) : null,
                ':br' => $isBreaking,
                ':id' => $articleId,
            ]);

            return $this->json(['ok' => true, 'articles' => self::fetchArticles($userId)]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not update report.'], 500);
        }
    }

    public function destroy(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $articleId = (int) $id;
        $userId    = (int) auth()->id();

        try {
            $pdo = Database::getInstance()->getPdo();
            $del = $pdo->prepare("DELETE FROM news_articles WHERE id = :id AND user_id = :uid");
            $del->execute([':id' => $articleId, ':uid' => $userId]);
            if ($del->rowCount() === 0) {
                return $this->json(['error' => 'You can only delete your own news report.'], 403);
            }
            return $this->json(['ok' => true, 'articles' => self::fetchArticles($userId)]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not delete report.'], 500);
        }
    }

    public function toggleHelpful(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $articleId = (int) $id;
        $userId    = (int) auth()->id();

        try {
            $pdo = Database::getInstance()->getPdo();
            $chk = $pdo->prepare("SELECT id FROM news_reactions WHERE article_id = :aid AND user_id = :uid LIMIT 1");
            $chk->execute([':aid' => $articleId, ':uid' => $userId]);
            $existing = $chk->fetchColumn();
            if ($existing) {
                $pdo->prepare("DELETE FROM news_reactions WHERE id = :id")->execute([':id' => (int) $existing]);
                $helpful = false;
            } else {
                $pdo->prepare("INSERT INTO news_reactions (article_id, user_id, created_at) VALUES (:aid, :uid, NOW())")
                    ->execute([':aid' => $articleId, ':uid' => $userId]);
                $helpful = true;
            }
            $cntStmt = $pdo->prepare("SELECT COUNT(*) FROM news_reactions WHERE article_id = :aid");
            $cntStmt->execute([':aid' => $articleId]);
            $cnt = (int) $cntStmt->fetchColumn();
            $pdo->prepare("UPDATE news_articles SET helpful_count = :c WHERE id = :aid")
                ->execute([':c' => $cnt, ':aid' => $articleId]);

            return $this->json([
                'ok'            => true,
                'article_id'    => $articleId,
                'is_helpful'    => $helpful,
                'helpful_count' => $cnt,
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not update vote.'], 500);
        }
    }

    public const BREAKING_HOURS = 10;

    public static function fetchArticles(int $viewerId, string $category = '', string $q = ''): array
    {
        try {
            $pdo = Database::getInstance()->getPdo();
            // Auto-expire breaking news older than 10 hours so it moves permanently into Related News
            try {
                $pdo->exec(
                    "UPDATE news_articles
                        SET is_breaking = 0
                      WHERE is_breaking = 1
                        AND created_at <= DATE_SUB(NOW(), INTERVAL " . self::BREAKING_HOURS . " HOUR)"
                );
            } catch (\Throwable) {}

            $sql = "SELECT n.*, u.name AS author_name, u.avatar AS author_avatar, u.is_verified AS author_verified,
                           (nr.id IS NOT NULL) AS is_helpful
                      FROM news_articles n
                      JOIN users u ON u.id = n.user_id
                      LEFT JOIN news_reactions nr ON nr.article_id = n.id AND nr.user_id = :vid
                     WHERE 1=1";
            $params = [':vid' => $viewerId];
            if ($category !== '' && $category !== 'all') {
                if ($category === 'breaking') {
                    $sql .= " AND n.is_breaking = 1 AND n.created_at > DATE_SUB(NOW(), INTERVAL " . self::BREAKING_HOURS . " HOUR)";
                } else {
                    $sql .= " AND n.category = :cat";
                    $params[':cat'] = $category;
                }
            }
            if ($q !== '') {
                $sql .= " AND (n.headline LIKE :q1 OR n.summary LIKE :q2 OR n.body LIKE :q3 OR COALESCE(n.area,'') LIKE :q4)";
                $like = '%' . $q . '%';
                $params[':q1'] = $like;
                $params[':q2'] = $like;
                $params[':q3'] = $like;
                $params[':q4'] = $like;
            }
            $sql .= " ORDER BY n.created_at DESC, n.id DESC LIMIT 80";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            $windowSec = self::BREAKING_HOURS * 3600;
            $nowTs = time();

            return array_map(static function (array $r) use ($viewerId, $windowSec, $nowTs): array {
                $meta = self::CATEGORIES[$r['category']] ?? self::CATEGORIES['local'];
                $ts   = strtotime((string) $r['created_at']) ?: $nowTs;
                $diff = max(0, $nowTs - $ts);
                $ago  = $diff < 60 ? 'Just now' : ($diff < 3600 ? floor($diff / 60) . 'm ago' : ($diff < 86400 ? floor($diff / 3600) . 'h ago' : date('M j, Y', $ts)));
                $expiresTs = $ts + $windowSec;
                $remainingSec = max(0, $expiresTs - $nowTs);
                $activeBreaking = !empty($r['is_breaking']) && $diff < $windowSec;
                $remH = (int) floor($remainingSec / 3600);
                $remM = (int) floor(($remainingSec % 3600) / 60);
                $remLabel = $activeBreaking ? ($remH > 0 ? "{$remH}h {$remM}m left" : "{$remM}m left") : '';

                $wordCount = str_word_count(strip_tags((string) $r['body']));
                $readMins  = max(1, (int) ceil($wordCount / 200));
                $author    = (string) ($r['author_name'] ?: 'Neighbor');

                return [
                    'id'                       => (int) $r['id'],
                    'user_id'                  => (int) $r['user_id'],
                    'is_mine'                  => (int) $r['user_id'] === $viewerId,
                    'headline'                 => (string) $r['headline'],
                    'summary'                  => (string) $r['summary'],
                    'body'                     => (string) $r['body'],
                    'category'                 => (string) $r['category'],
                    'category_label'           => $meta['label'],
                    'category_icon'            => $meta['icon'],
                    'area'                     => (string) ($r['area'] ?? ''),
                    'cover_image'              => $r['cover_image'] ?: null,
                    'is_breaking'              => $activeBreaking,
                    'breaking_expires_ts'      => $expiresTs,
                    'breaking_remaining_label' => $remLabel,
                    'read_minutes'             => $readMins,
                    'helpful_count'            => (int) ($r['helpful_count'] ?? 0),
                    'is_helpful'               => (bool) ($r['is_helpful'] ?? false),
                    'views_count'              => (int) ($r['views_count'] ?? 0),
                    'author_name'              => $author,
                    'author_initials'          => strtoupper(mb_substr($author, 0, 2)),
                    'author_avatar'            => $r['author_avatar'] ?: null,
                    'author_verified'          => (bool) ($r['author_verified'] ?? false),
                    'time_ago'                 => $ago,
                    'published_date'           => date('M j, Y • g:i A', $ts),
                ];
            }, $rows);
        } catch (\Throwable) {
            return [];
        }
    }

    private function handleUpload(string $field, int $userId): ?string
    {
        if (empty($_FILES[$field]) || ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return null;
        }
        $file = $_FILES[$field];
        if (($file['size'] ?? 0) > self::MAX_SIZE) {
            return null;
        }
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = $finfo ? (string) finfo_file($finfo, $file['tmp_name']) : '';
        if ($finfo) finfo_close($finfo);
        if (!in_array($mime, self::ALLOWED_MIME, true)) {
            return null;
        }
        $ext = match ($mime) {
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/gif'  => 'gif',
            'image/webp' => 'webp',
            default      => 'jpg',
        };
        $uploadRoot = dirname(__DIR__, 2) . '/public/' . self::UPLOAD_DIR;
        if (!is_dir($uploadRoot)) {
            mkdir($uploadRoot, 0755, true);
        }
        $filename = 'news_' . $userId . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $uploadRoot . '/' . $filename)) {
            return null;
        }
        return '/' . self::UPLOAD_DIR . '/' . $filename;
    }
}
