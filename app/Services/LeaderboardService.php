<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use Core\Database;

class LeaderboardService
{
    /**
     * Compute the top neighbors over the last 7 days using Vicinity's fair,
     * daily-capped PointsService formula (contributions + neighbor impact).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function topNeighborsThisWeek(int $limit = 5): array
    {
        $limit = max(1, min(15, $limit));

        try {
            $pdo         = Database::getInstance()->getPdo();
            $weekly      = PointsService::scoresByUser(7);
            $lifetimeAll = PointsService::scoresByUser(null);

            if (empty($weekly)) {
                return [];
            }

            uasort($weekly, static fn (array $a, array $b): int => ($b['points'] <=> $a['points']));
            $topIds = array_slice(array_keys($weekly), 0, $limit);
            $ph     = implode(',', array_fill(0, count($topIds), '?'));

            $uStmt = $pdo->prepare(
                "SELECT id, name, handle, avatar, location, lga, is_verified, profile_flair
                   FROM users
                  WHERE id IN ({$ph})"
            );
            $uStmt->execute($topIds);
            $usersById = [];
            foreach ($uStmt->fetchAll(\PDO::FETCH_ASSOC) as $u) {
                $usersById[(int) $u['id']] = $u;
            }

            $list = [];
            $rank = 1;
            foreach ($topIds as $uid) {
                if (!isset($usersById[$uid])) {
                    continue;
                }
                $u    = $usersById[$uid];
                $uObj = User::hydrate($u);
                $bd   = $weekly[$uid]['breakdown'] ?? [];
                $lifePts = (int) ($lifetimeAll[$uid]['points'] ?? $weekly[$uid]['points']);

                $highlights = [];
                if (!empty($bd['giveaways']))    $highlights[] = $bd['giveaways'] . ' giveaway' . ($bd['giveaways'] === 1 ? '' : 's');
                if (!empty($bd['events']))       $highlights[] = $bd['events'] . ' event' . ($bd['events'] === 1 ? '' : 's');
                if (!empty($bd['reviews']))      $highlights[] = $bd['reviews'] . ' review' . ($bd['reviews'] === 1 ? '' : 's');
                if (!empty($bd['news']))         $highlights[] = $bd['news'] . ' report' . ($bd['news'] === 1 ? '' : 's');
                if (!empty($bd['posts']))        $highlights[] = $bd['posts'] . ' post' . ($bd['posts'] === 1 ? '' : 's');
                if (!empty($bd['post_likes']))   $highlights[] = $bd['post_likes'] . ' like' . ($bd['post_likes'] === 1 ? '' : 's');
                if (!empty($bd['news_helpful'])) $highlights[] = $bd['news_helpful'] . ' helpful';

                $list[] = [
                    'rank'            => $rank++,
                    'id'              => $uid,
                    'name'            => (string) $u['name'],
                    'handle'          => !empty($u['handle']) ? '@' . ltrim((string) $u['handle'], '@') : null,
                    'initials'        => strtoupper(mb_substr((string) $u['name'], 0, 2)),
                    'avatar'          => $u['avatar'] ?: null,
                    'is_verified'     => (bool) ($u['is_verified'] ?? false),
                    'profile_flair'   => !empty($u['profile_flair']) ? (string) $u['profile_flair'] : null,
                    'tier'            => PointsService::tierForPoints($lifePts),
                    'community_label' => $uObj->communityLabel(),
                    'score'           => (int) $weekly[$uid]['points'],
                    'lifetime_points' => $lifePts,
                    'summary'         => implode(' · ', array_slice($highlights, 0, 2)),
                    'breakdown'       => $bd,
                ];
            }

            return $list;
        } catch (\Throwable) {
            return [];
        }
    }
}
