<?php

declare(strict_types=1);

namespace App\Models;

use Core\Database;
use Core\Model;

/**
 * Community Model (Neighborhood groups)
 *
 * @property int $id
 * @property int $user_id
 * @property string $name
 * @property string $category
 * @property string|null $description
 * @property string $privacy
 * @property string|null $banner
 * @property int $members_count
 * @property string $created_at
 * @property string $updated_at
 */
class Community extends Model
{
    protected static string $table = 'communities';
    protected static string $primaryKey = 'id';

    protected static array $fillable = [
        'user_id',
        'name',
        'category',
        'description',
        'privacy',
        'banner',
        'members_count',
    ];

    public function user(): ?User
    {
        return User::find($this->user_id);
    }

    /**
     * Return communities where the given user is a member or admin (and not banned).
     *
     * @return Community[]
     */
    public static function forUser(int $userId): array
    {
        if ($userId <= 0) {
            return [];
        }

        $pdo  = Database::getInstance()->getPdo();
        $stmt = $pdo->prepare(
            'SELECT DISTINCT c.*
               FROM communities c
          LEFT JOIN community_members cm ON cm.community_id = c.id AND cm.user_id = :uid1
          LEFT JOIN community_bans cb    ON cb.community_id = c.id AND cb.user_id = :uid2
              WHERE (cm.user_id IS NOT NULL OR c.user_id = :uid3)
                AND cb.id IS NULL
           ORDER BY c.created_at DESC'
        );
        $stmt->execute([
            ':uid1' => $userId,
            ':uid2' => $userId,
            ':uid3' => $userId,
        ]);

        return static::hydrateAll($stmt->fetchAll(\PDO::FETCH_ASSOC) ?: []);
    }

    /**
     * Check whether a user can post to a community (member or admin, and not banned).
     */
    public static function isMemberOrAdmin(int $communityId, int $userId): bool
    {
        if ($communityId <= 0 || $userId <= 0) {
            return false;
        }

        $pdo  = Database::getInstance()->getPdo();
        $stmt = $pdo->prepare(
            'SELECT c.id
               FROM communities c
          LEFT JOIN community_members cm ON cm.community_id = c.id AND cm.user_id = :uid1
          LEFT JOIN community_bans cb    ON cb.community_id = c.id AND cb.user_id = :uid2
              WHERE c.id = :cid
                AND (cm.user_id IS NOT NULL OR c.user_id = :uid3)
                AND cb.id IS NULL
              LIMIT 1'
        );
        $stmt->execute([
            ':cid'  => $communityId,
            ':uid1' => $userId,
            ':uid2' => $userId,
            ':uid3' => $userId,
        ]);

        return (bool) $stmt->fetchColumn();
    }
}
