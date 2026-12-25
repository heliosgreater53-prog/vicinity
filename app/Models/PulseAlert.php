<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

class PulseAlert extends Model
{
    public const CATEGORIES = [
        'power'    => ['label' => 'Power / PHCN', 'icon' => 'fa-bolt', 'color' => '#f59e0b'],
        'water'    => ['label' => 'Water Supply', 'icon' => 'fa-droplet', 'color' => '#0ea5e9'],
        'road'     => ['label' => 'Road & Traffic', 'icon' => 'fa-road', 'color' => '#8b5cf6'],
        'security' => ['label' => 'Security Alert', 'icon' => 'fa-shield-halved', 'color' => '#ef4444'],
        'internet' => ['label' => 'Internet / Telecom', 'icon' => 'fa-wifi', 'color' => '#14b8a6'],
        'other'    => ['label' => 'General Utility', 'icon' => 'fa-circle-info', 'color' => '#64748b'],
    ];

    protected static string $table = 'pulse_alerts';
    protected static string $primaryKey = 'id';

    protected static array $fillable = [
        'user_id',
        'category',
        'severity',
        'title',
        'description',
        'area',
        'lga',
        'status',
        'still_count',
        'resolved_count',
        'resolved_at',
    ];

    public function categoryMeta(): array
    {
        return self::CATEGORIES[$this->category] ?? self::CATEGORIES['other'];
    }
}
