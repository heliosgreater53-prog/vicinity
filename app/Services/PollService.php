<?php

declare(strict_types=1);

namespace App\Services;

use Core\Database;

class PollService
{
    /**
     * Batch-load polls, options, and current user's votes keyed by post_id.
     *
     * @param int[] $postIds
     * @return array<int, array<string, mixed>>
     */
    public static function forPosts(array $postIds, int $userId): array
    {
        $postIds = array_values(array_unique(array_filter(array_map('intval', $postIds))));
        if (empty($postIds)) {
            return [];
        }

        try {
            $pdo = Database::getInstance()->getPdo();
            $ph  = implode(',', array_fill(0, count($postIds), '?'));

            $stmt = $pdo->prepare("SELECT * FROM post_polls WHERE post_id IN ({$ph})");
            $stmt->execute($postIds);
            $polls = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            if (empty($polls)) {
                return [];
            }

            $pollIds = array_map(static fn (array $r): int => (int) $r['id'], $polls);
            $pPh     = implode(',', array_fill(0, count($pollIds), '?'));

            $oStmt = $pdo->prepare(
                "SELECT * FROM post_poll_options WHERE poll_id IN ({$pPh}) ORDER BY sort_order ASC, id ASC"
            );
            $oStmt->execute($pollIds);
            $optsByPoll = [];
            foreach ($oStmt->fetchAll(\PDO::FETCH_ASSOC) as $opt) {
                $optsByPoll[(int) $opt['poll_id']][] = $opt;
            }

            $userVotesByPoll = [];
            if ($userId > 0) {
                $vStmt = $pdo->prepare(
                    "SELECT poll_id, option_id FROM post_poll_votes WHERE poll_id IN ({$pPh}) AND user_id = ?"
                );
                $vStmt->execute(array_merge($pollIds, [$userId]));
                foreach ($vStmt->fetchAll(\PDO::FETCH_ASSOC) as $vr) {
                    $userVotesByPoll[(int) $vr['poll_id']][] = (int) $vr['option_id'];
                }
            }

            $result = [];
            foreach ($polls as $p) {
                $pollId     = (int) $p['id'];
                $postId     = (int) $p['post_id'];
                $opts       = $optsByPoll[$pollId] ?? [];
                $myVotes    = $userVotesByPoll[$pollId] ?? [];
                $totalVotes = 0;
                foreach ($opts as $o) {
                    $totalVotes += (int) ($o['votes_count'] ?? 0);
                }
                $endsAt  = $p['ends_at'] ?? null;
                $expired = $endsAt !== null && strtotime((string) $endsAt) !== false && strtotime((string) $endsAt) <= time();

                $result[$postId] = [
                    'id'              => $pollId,
                    'post_id'         => $postId,
                    'question'        => (string) $p['question'],
                    'allows_multiple' => (bool) ($p['allows_multiple'] ?? false),
                    'ends_at'         => $endsAt,
                    'ends_label'      => $endsAt ? ($expired ? 'Poll ended ' . date('M j', strtotime((string) $endsAt)) : 'Ends ' . date('M j, g:i A', strtotime((string) $endsAt))) : 'Open poll',
                    'is_expired'      => $expired,
                    'total_votes'     => $totalVotes,
                    'user_votes'      => $myVotes,
                    'has_voted'       => !empty($myVotes),
                    'options'         => array_map(static function (array $o) use ($totalVotes, $myVotes): array {
                        $cnt = (int) ($o['votes_count'] ?? 0);
                        $pct = $totalVotes > 0 ? round(($cnt / $totalVotes) * 100) : 0;
                        return [
                            'id'          => (int) $o['id'],
                            'label'       => (string) $o['label'],
                            'votes_count' => $cnt,
                            'percent'     => (int) $pct,
                            'voted'       => in_array((int) $o['id'], $myVotes, true),
                        ];
                    }, $opts),
                ];
            }

            return $result;
        } catch (\Throwable) {
            return [];
        }
    }

    public static function forPost(int $postId, int $userId): ?array
    {
        $map = self::forPosts([$postId], $userId);
        return $map[$postId] ?? null;
    }
}
