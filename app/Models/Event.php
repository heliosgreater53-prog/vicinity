<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

/**
 * Event Model
 *
 * @property int $id
 * @property int $user_id
 * @property string $title
 * @property string|null $category
 * @property string|null $description
 * @property string $event_date
 * @property string $event_time
 * @property string|null $end_date
 * @property string|null $end_time
 * @property string|null $venue
 * @property string $location
 * @property string $is_online
 * @property string|null $online_link
 * @property string|null $banner
 * @property int $attendees_count
 * @property bool $rsvp_required
 * @property int|null $max_attendees
 * @property string $cost_type
 * @property float|null $cost_amount
 * @property bool $is_discoverable
 * @property bool $is_recurring
 * @property string $created_at
 * @property string $updated_at
 */
class Event extends Model
{
    public const CATEGORY_LABELS = [
        'community' => 'Community & Social',
        'sports'    => 'Sports & Fitness',
        'food'      => 'Food & Drink',
        'music'     => 'Music & Entertainment',
        'arts'      => 'Arts & Culture',
        'education' => 'Education & Workshops',
        'business'  => 'Business & Networking',
        'health'    => 'Health & Wellness',
        'charity'   => 'Charity & Volunteering',
        'family'    => 'Family & Kids',
        'tech'      => 'Technology',
        'other'     => 'Other',
    ];

    protected static string $table = 'events';
    protected static string $primaryKey = 'id';

    protected static array $fillable = [
        'user_id',
        'title',
        'category',
        'description',
        'event_date',
        'event_time',
        'end_date',
        'end_time',
        'venue',
        'location',
        'is_online',
        'online_link',
        'banner',
        'attendees_count',
        'rsvp_required',
        'max_attendees',
        'cost_type',
        'cost_amount',
        'is_discoverable',
        'is_recurring',
    ];

    protected static array $casts = [
        'rsvp_required'   => 'bool',
        'is_discoverable' => 'bool',
        'is_recurring'    => 'bool',
        'attendees_count' => 'int',
    ];

    public function user(): ?User
    {
        return User::find($this->user_id);
    }

    public function categoryLabel(): string
    {
        $raw = trim((string) ($this->category ?? ''));
        if ($raw === '') {
            return 'Community';
        }
        return self::CATEGORY_LABELS[strtolower($raw)] ?? $raw;
    }

    public function formattedTime(): string
    {
        $raw = trim((string) ($this->event_time ?? ''));
        if ($raw === '') {
            return 'TBA';
        }
        if (preg_match('/^\d{1,2}:\d{2}(:\d{2})?$/', $raw)) {
            $ts = strtotime($raw);
            if ($ts !== false) {
                return date('g:i A', $ts);
            }
        }
        return $raw;
    }

    public function displayLocation(): string
    {
        $venue    = trim((string) ($this->venue ?? ''));
        $location = trim((string) ($this->location ?? ''));

        if ($venue !== '' && $location !== '' && stripos($location, $venue) === false) {
            return "{$venue}, {$location}";
        }
        return $venue !== '' ? $venue : ($location !== '' ? $location : 'Local Area');
    }
}
