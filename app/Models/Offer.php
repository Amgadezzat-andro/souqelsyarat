<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'title_ar',
        'description',
        'description_ar',
        'validity',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'validity' => 'date',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Scope: only active offers.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: offers that should be shown publicly —
     * active, and either permanent (no expiry) or not yet expired.
     */
    public function scopeVisible($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('validity')->orWhereDate('validity', '>=', now()->toDateString());
            });
    }

    /**
     * Whether the offer has expired.
     */
    public function getIsExpiredAttribute(): bool
    {
        return $this->validity !== null && $this->validity->isPast();
    }

    /**
     * Localized title (falls back to English when Arabic is missing).
     */
    public function getLocalizedTitleAttribute()
    {
        return app()->getLocale() === 'ar' && $this->title_ar ? $this->title_ar : $this->title;
    }

    /**
     * Localized description (falls back to English when Arabic is missing).
     */
    public function getLocalizedDescriptionAttribute()
    {
        return app()->getLocale() === 'ar' && $this->description_ar ? $this->description_ar : $this->description;
    }
}
