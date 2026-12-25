<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\PulseAlert;
use App\Services\NotificationService;
use Core\Controller;
use Core\Database;
use Core\Request;
use Core\Response;

class PulseController extends Controller
{
    public function index(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->redirect('/login');
        }

        $userId = (int) auth()->id();
        $alerts = self::fetchAlerts($userId);

        return $this->view('pulse.index', [
            'title'      => 'Community Pulse – Utility & Alert Status Board',
            'alerts'     => $alerts,
            'categories' => PulseAlert::CATEGORIES,
        ]);
    }

    public function feed(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $category = trim((string) ($request->get('category') ?? ''));
        $status   = trim((string) ($request->get('status') ?? ''));
        $alerts   = self::fetchAlerts((int) auth()->id(), $category, $status);

        return $this->json(['ok' => true, 'alerts' => $alerts]);
    }

    public function store(Request $request): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $userId   = (int) auth()->id();
        $user     = auth()->user();
        $category = strtolower(trim((string) ($request->post('category') ?? $request->json('category') ?? 'power')));
        $severity = strtolower(trim((string) ($request->post('severity') ?? $request->json('severity') ?? 'warning')));
        $title    = trim((string) ($request->post('title') ?? $request->json('title') ?? ''));
        $desc     = trim((string) ($request->post('description') ?? $request->json('description') ?? ''));
        $area     = trim((string) ($request->post('area') ?? $request->json('area') ?? ''));

        if (!array_key_exists($category, PulseAlert::CATEGORIES)) $category = 'other';
        if (!in_array($severity, ['info', 'warning', 'critical'], true)) $severity = 'warning';

        if (mb_strlen($title) < 4) {
            return $this->json(['error' => 'Please enter a short headline (min 4 chars).'], 422);
        }
        if ($area === '') {
            return $this->json(['error' => 'Please specify the affected street or area.'], 422);
        }
        if ($desc === '') {
            $desc = $title;
        }

        try {
            $pdo = Database::getInstance()->getPdo();
            $stmt = $pdo->prepare(
                "INSERT INTO pulse_alerts (user_id, category, severity, title, description, area, lga, status, still_count, resolved_count, created_at, updated_at)
                 VALUES (:uid, :cat, :sev, :title, :desc, :area, :lga, 'active', 1, 0, NOW(), NOW())"
            );
            $stmt->execute([
                ':uid'   => $userId,
                ':cat'   => $category,
                ':sev'   => $severity,
                ':title' => mb_substr($title, 0, 150),
                ':desc'  => $desc,
                ':area'  => mb_substr($area, 0, 150),
                ':lga'   => $user->lga ?? null,
            ]);
            $alertId = (int) $pdo->lastInsertId();

            $pdo->prepare(
                "INSERT IGNORE INTO pulse_confirmations (alert_id, user_id, vote, created_at) VALUES (:aid, :uid, 'still', NOW())"
            )->execute([':aid' => $alertId, ':uid' => $userId]);

            $catLabel = PulseAlert::CATEGORIES[$category]['label'] ?? 'Alert';
            $recipients = NotificationService::communityNeighborIds($userId);
            NotificationService::notifyUsers($recipients, [
                'title'      => "{$catLabel} alert: {$title}",
                'message'    => "Reported in {$area}" . ($severity === 'critical' ? ' (CRITICAL)' : ''),
                'type'       => 'pulse_alert',
                'category'   => $category === 'security' ? 'security' : 'system',
                'icon'       => 'fa-solid ' . (PulseAlert::CATEGORIES[$category]['icon'] ?? 'fa-triangle-exclamation'),
                'icon_color' => PulseAlert::CATEGORIES[$category]['color'] ?? '#f59e0b',
                'actor_id'   => $userId,
                'link'       => '/pulse',
            ]);

            return $this->json([
                'ok'     => true,
                'alerts' => self::fetchAlerts($userId),
            ], 201);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not post alert.'], 500);
        }
    }

    public function confirm(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $alertId = (int) $id;
        $userId  = (int) auth()->id();
        $vote    = strtolower(trim((string) ($request->post('vote') ?? $request->json('vote') ?? '')));

        if (!in_array($vote, ['still', 'resolved'], true)) {
            return $this->json(['error' => 'Invalid vote.'], 422);
        }

        try {
            $pdo = Database::getInstance()->getPdo();
            $chk = $pdo->prepare("SELECT id FROM pulse_alerts WHERE id = :id LIMIT 1");
            $chk->execute([':id' => $alertId]);
            if (!$chk->fetchColumn()) {
                return $this->json(['error' => 'Alert not found.'], 404);
            }

            $pdo->prepare(
                "INSERT INTO pulse_confirmations (alert_id, user_id, vote, created_at)
                 VALUES (:aid, :uid, :v, NOW())
                 ON DUPLICATE KEY UPDATE vote = VALUES(vote), created_at = NOW()"
            )->execute([':aid' => $alertId, ':uid' => $userId, ':v' => $vote]);

            $counts = $pdo->prepare(
                "SELECT
                   SUM(CASE WHEN vote = 'still' THEN 1 ELSE 0 END) AS still_cnt,
                   SUM(CASE WHEN vote = 'resolved' THEN 1 ELSE 0 END) AS res_cnt
                 FROM pulse_confirmations WHERE alert_id = :aid"
            );
            $counts->execute([':aid' => $alertId]);
            $c = $counts->fetch(\PDO::FETCH_ASSOC);
            $stillCnt = (int) ($c['still_cnt'] ?? 0);
            $resCnt   = (int) ($c['res_cnt'] ?? 0);

            $newStatus = ($resCnt >= 3 && $resCnt > $stillCnt) ? 'resolved' : 'active';
            $pdo->prepare(
                "UPDATE pulse_alerts
                    SET still_count = :s, resolved_count = :r, status = :st,
                        resolved_at = " . ($newStatus === 'resolved' ? 'COALESCE(resolved_at, NOW())' : 'NULL') . ",
                        updated_at = NOW()
                  WHERE id = :id"
            )->execute([':s' => $stillCnt, ':r' => $resCnt, ':st' => $newStatus, ':id' => $alertId]);

            $alerts = self::fetchAlerts($userId);
            $updated = null;
            foreach ($alerts as $a) {
                if ($a['id'] === $alertId) { $updated = $a; break; }
            }

            return $this->json([
                'ok'     => true,
                'alert'  => $updated,
                'alerts' => $alerts,
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not record confirmation.'], 500);
        }
    }

    public function resolve(Request $request, string|int $id): Response
    {
        if (!auth()->check()) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        $alertId = (int) $id;
        $userId  = (int) auth()->id();

        try {
            $pdo = Database::getInstance()->getPdo();
            $pdo->prepare(
                "UPDATE pulse_alerts
                    SET status = IF(status = 'active', 'resolved', 'active'),
                        resolved_at = IF(status = 'active', NOW(), NULL),
                        updated_at = NOW()
                  WHERE id = :id AND user_id = :uid"
            )->execute([':id' => $alertId, ':uid' => $userId]);

            return $this->json([
                'ok'     => true,
                'alerts' => self::fetchAlerts($userId),
            ]);
        } catch (\Throwable) {
            return $this->json(['error' => 'Could not update alert status.'], 500);
        }
    }

    public static function fetchAlerts(int $viewerId, string $category = '', string $status = ''): array
    {
        try {
            $pdo = Database::getInstance()->getPdo();
            $sql = "SELECT pa.*, u.name AS reporter_name, u.is_verified AS reporter_verified,
                           pc.vote AS my_vote
                      FROM pulse_alerts pa
                      JOIN users u ON u.id = pa.user_id
                      LEFT JOIN pulse_confirmations pc ON pc.alert_id = pa.id AND pc.user_id = :vid
                     WHERE 1=1";
            $params = [':vid' => $viewerId];
            if ($category !== '' && $category !== 'all') {
                $sql .= " AND pa.category = :cat";
                $params[':cat'] = $category;
            }
            if ($status !== '' && in_array($status, ['active', 'resolved'], true)) {
                $sql .= " AND pa.status = :st";
                $params[':st'] = $status;
            }
            $sql .= " ORDER BY FIELD(pa.status, 'active', 'resolved'), FIELD(pa.severity, 'critical', 'warning', 'info'), pa.created_at DESC LIMIT 60";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            return array_map(static function (array $r) use ($viewerId): array {
                $meta = PulseAlert::CATEGORIES[$r['category']] ?? PulseAlert::CATEGORIES['other'];
                $diff = max(0, time() - strtotime((string) $r['created_at']));
                $ago  = $diff < 60 ? 'Just now' : ($diff < 3600 ? floor($diff / 60) . 'm ago' : ($diff < 86400 ? floor($diff / 3600) . 'h ago' : date('M j', strtotime((string) $r['created_at']))));
                return [
                    'id'                => (int) $r['id'],
                    'user_id'           => (int) $r['user_id'],
                    'is_mine'           => (int) $r['user_id'] === $viewerId,
                    'category'          => (string) $r['category'],
                    'category_label'    => $meta['label'],
                    'category_icon'     => $meta['icon'],
                    'category_color'    => $meta['color'],
                    'severity'          => (string) $r['severity'],
                    'title'             => (string) $r['title'],
                    'description'       => (string) $r['description'],
                    'area'              => (string) $r['area'],
                    'status'            => (string) $r['status'],
                    'still_count'       => (int) $r['still_count'],
                    'resolved_count'    => (int) $r['resolved_count'],
                    'my_vote'           => $r['my_vote'] ?: null,
                    'reporter_name'     => (string) $r['reporter_name'],
                    'reporter_verified' => (bool) ($r['reporter_verified'] ?? false),
                    'time_ago'          => $ago,
                ];
            }, $rows);
        } catch (\Throwable) {
            return [];
        }
    }
}
