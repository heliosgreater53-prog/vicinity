<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

/**
 * Notification Model
 *
 * @property int $id
 * @property int $user_id
 * @property string $title
 * @property string $message
 * @property string $type
 * @property string $category
 * @property string|null $icon
 * @property string|null $icon_color
 * @property int|null $actor_id
 * @property string|null $link
 * @property string|null $dedupe_key
 * @property int $is_read
 * @property string $created_at
 */
class Notification extends Model
{
    protected static string $table = 'notifications';
    protected static string $primaryKey = 'id';

    protected static array $fillable = [
        'user_id',
        'title',
        'message',
        'type',
        'category',
        'icon',
        'icon_color',
        'actor_id',
        'link',
        'dedupe_key',
        'is_read',
    ];

    public function markAsRead(): void
    {
        $this->update(['is_read' => 1]);
    }
}
