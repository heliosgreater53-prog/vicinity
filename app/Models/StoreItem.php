<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

/**
 * StoreItem Model (Neighborhood Store — Buy / Sell / Swap / Free)
 *
 * @property int         $id
 * @property int         $user_id
 * @property string      $title
 * @property string      $description
 * @property string      $listing_type
 * @property string      $category
 * @property string      $condition_state
 * @property float|null  $price
 * @property string      $location
 * @property string|null $lga
 * @property string|null $images_json
 * @property string|null $contact_phone
 * @property string      $status
 * @property int         $views_count
 * @property string      $created_at
 * @property string      $updated_at
 */
class StoreItem extends Model
{
    public const CATEGORIES = [
        'Electronics',
        'Phones & Gadgets',
        'Furniture & Home',
        'Fashion & Apparel',
        'Appliances',
        'Books & Study',
        'Kids & Baby',
        'Sports & Outdoors',
        'Vehicles & Bikes',
        'Food & Produce',
        'Tools & Hardware',
        'Other',
    ];

    public const CONDITIONS = [
        'new'      => 'Brand New',
        'like_new' => 'Like New',
        'good'     => 'Good Condition',
        'fair'     => 'Fair / Used',
    ];

    protected static string $table = 'store_items';
    protected static string $primaryKey = 'id';

    protected static array $fillable = [
        'user_id',
        'title',
        'description',
        'listing_type',
        'category',
        'condition_state',
        'price',
        'location',
        'lga',
        'images_json',
        'contact_phone',
        'status',
        'views_count',
    ];

    public function seller(): ?User
    {
        return User::find((int) $this->user_id);
    }

    /** @return string[] */
    public function images(): array
    {
        if (empty($this->images_json)) {
            return [];
        }
        $decoded = json_decode((string) $this->images_json, true);
        return is_array($decoded) ? array_values(array_filter($decoded, 'is_string')) : [];
    }

    public function primaryImage(): string
    {
        $imgs = $this->images();
        return $imgs[0] ?? '/img/placeholder-cover.svg';
    }

    public function formattedPrice(): string
    {
        return match ($this->listing_type) {
            'free' => 'Free',
            'swap' => 'Open to Swap',
            default => $this->price !== null ? '₦' . number_format((float) $this->price, 0) : 'Contact for price',
        };
    }

    public function conditionLabel(): string
    {
        return self::CONDITIONS[$this->condition_state] ?? 'Good';
    }
}
