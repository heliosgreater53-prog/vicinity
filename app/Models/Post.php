<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

/**
 * Post Model
 *
 * @property int         $id
 * @property int         $user_id
 * @property string      $post_type
 * @property string|null $title
 * @property string      $content
 * @property string|null $media_url
 * @property string|null $video_url
 * @property string|null $document_url
 * @property string|null $document_name
 * @property int         $likes_count
 * @property int         $dislikes_count
 * @property int         $comments_count
 * @property int         $allow_comments
 * @property int         $is_anonymous
 * @property int         $notify_members
 * @property string      $feed           'main' | 'group'
 * @property int|null    $community_id   null when feed = 'main'
 * @property string      $created_at
 * @property string      $updated_at
 */
class Post extends Model
{
    public const TYPE_LABELS = [
        'general'        => 'General',
        'notice'         => 'Notice',
        'event'          => 'Event',
        'business'       => 'Local Business',
        'lostfound'      => 'Lost & Found',
        'recommendation' => 'Recommendation',
        'question'       => 'Question',
        'safety'         => 'Safety Alert',
    ];

    protected static string $table = 'posts';
    protected static string $primaryKey = 'id';

    protected static array $fillable = [
        'user_id',
        'post_type',
        'title',
        'content',
        'media_url',
        'video_url',
        'document_url',
        'document_name',
        'likes_count',
        'dislikes_count',
        'comments_count',
        'allow_comments',
        'is_anonymous',
        'notify_members',
        'feed',
        'community_id',
        'boosted_until',
    ];

    public function user(): ?User
    {
        return User::find($this->user_id);
    }

    public function community(): ?Community
    {
        return $this->community_id ? Community::find((int) $this->community_id) : null;
    }

    public function typeLabel(): string
    {
        $key = strtolower(trim((string) ($this->post_type ?? 'general')));
        return self::TYPE_LABELS[$key] ?? 'General';
    }
}
