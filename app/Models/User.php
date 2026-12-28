<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

/**
 * User Model
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $password
 * @property string|null $avatar
 * @property string|null $bio
 * @property string|null $location
 * @property string|null $handle
 * @property string|null $phone
 * @property string|null $lga
 * @property string $created_at
 * @property string $updated_at
 */
class User extends Model
{
    public const LGA_LABELS = [
        'surulere'        => 'Surulere LGA',
        'lagos-island'    => 'Lagos Island LGA',
        'ikeja'           => 'Ikeja LGA',
        'yaba'            => 'Yaba LGA',
        'lekki'           => 'Lekki LGA',
        'victoria-island' => 'Victoria Island LGA',
        'mushin'          => 'Mushin LGA',
        'mainland'        => 'Mainland LGA',
        'apapa'           => 'Apapa LGA',
        'other'           => 'Other',
    ];

    protected static string $table = 'users';
    protected static string $primaryKey = 'id';

    protected static array $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'bio',
        'location',
        'handle',
        'phone',
        'lga',
        'is_verified',
        'verified_at',
        'profile_flair',
        'role',
        'is_suspended',
        'suspended_until',
        'ban_reason',
    ];

    protected static array $hidden = [
        'password',
    ];

    /**
     * Get posts created by this user.
     *
     * @return Post[]
     */
    public function posts(): array
    {
        return Post::hydrateAll(
            Post::query()->where('user_id', $this->id)->latest()->get()
        );
    }

    /**
     * Get businesses created by this user.
     *
     * @return Business[]
     */
    public function businesses(): array
    {
        return Business::hydrateAll(
            Business::query()->where('user_id', $this->id)->latest()->get()
        );
    }

    /**
     * Format the user's signed-up community (neighborhood + LGA) for display.
     */
    public function communityLabel(): string
    {
        $lga      = trim((string) ($this->lga ?? ''));
        $location = trim((string) ($this->location ?? ''));
        $lgaKey   = strtolower($lga);

        if ($lga !== '' && $lgaKey !== 'other') {
            $lgaText = self::LGA_LABELS[$lgaKey] ?? ucwords(str_replace('-', ' ', $lga)) . ' LGA';
            $baseName = str_ireplace(' LGA', '', $lgaText);

            if ($location !== '' && stripos($location, $baseName) === false) {
                return "{$location}, {$lgaText}";
            }

            return $lgaText;
        }

        if ($location !== '') {
            return $location;
        }

        return 'No community set';
    }

    public function isVerified(): bool
    {
        return (bool) ($this->is_verified ?? false);
    }

    public function role(): string
    {
        $r = strtolower(trim((string) ($this->role ?? 'member')));
        return in_array($r, ['admin', 'moderator', 'member'], true) ? $r : 'member';
    }

    public function isAdmin(): bool
    {
        return $this->role() === 'admin';
    }

    public function isModerator(): bool
    {
        return $this->role() === 'moderator';
    }

    public function isStaff(): bool
    {
        return in_array($this->role(), ['admin', 'moderator'], true);
    }

    public function isSuspended(): bool
    {
        if (empty($this->is_suspended)) {
            return false;
        }
        $until = trim((string) ($this->suspended_until ?? ''));
        if ($until !== '') {
            $ts = strtotime($until);
            if ($ts !== false && $ts <= time()) {
                return false;
            }
        }
        return true;
    }
}
