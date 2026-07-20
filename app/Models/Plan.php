<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'duration_days',
        'price_afn',
        'price_pkr',
        'max_students',
        'max_branches',
        'has_ai_assistant',
        'has_advanced_analytics',
        'is_recommended',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'has_ai_assistant' => 'boolean',
            'has_advanced_analytics' => 'boolean',
            'is_recommended' => 'boolean',
        ];
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }
}
