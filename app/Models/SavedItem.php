<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

/**
 * SavedItem Model (Bookmarked posts, businesses, events)
 *
 * @property int $id
 * @property int $user_id
 * @property string $item_type
 * @property int $item_id
 * @property string $created_at
 */
class SavedItem extends Model
{
    protected static string $table = 'saved_items';
    protected static string $primaryKey = 'id';

    protected static array $fillable = [
        'user_id',
        'item_type',
        'item_id',
        'collection_id',
    ];

    public function item(): mixed
    {
        return match ($this->item_type) {
            'post'     => Post::find($this->item_id),
            'business' => Business::find($this->item_id),
            'event'    => Event::find($this->item_id),
            'store'    => StoreItem::find($this->item_id),
            default    => null,
        };
    }

    /**
     * Return a map of [item_id => true] for items saved by a user.
     *
     * @return array<int, bool>
     */
    public static function savedIdsForUser(int $userId, string $itemType): array
    {
        if ($userId <= 0) {
            return [];
        }

        try {
            $stmt = static::db()->getPdo()->prepare(
                "SELECT item_id FROM saved_items WHERE user_id = :uid AND item_type = :type"
            );
            $stmt->execute([':uid' => $userId, ':type' => $itemType]);
            $ids = $stmt->fetchAll(\PDO::FETCH_COLUMN);

            $map = [];
            foreach ($ids as $id) {
                $map[(int) $id] = true;
            }
            return $map;
        } catch (\Throwable) {
            return [];
        }
    }
}
