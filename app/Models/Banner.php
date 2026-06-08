<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    /** Top rotating hero slider on the homepage */
    const CATEGORY_SLIDER = 'homepage_slider';

    /** New / Used split panels shown directly under the slider */
    const CATEGORY_UNDER_SLIDER = 'under_slider';

    /**
     * Available banner categories => human label.
     */
    public static function categories(): array
    {
        return [
            self::CATEGORY_SLIDER => 'Homepage Slider',
            self::CATEGORY_UNDER_SLIDER => 'Under Slider (New / Used)',
        ];
    }

    protected $fillable = [
        'category',
        'title',
        'title_ar',
        'description',
        'description_ar',
        'desktop_image',
        'mobile_image',
        'video',
        'link_url',
        'button_text',
        'button_text_ar',
        'is_active',
        'sort_order'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer'
    ];

    /**
     * Scope to get only active banners
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to order by sort_order
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('created_at');
    }

    /**
     * Scope to filter by category
     */
    public function scopeCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Human readable category label
     */
    public function getCategoryLabelAttribute()
    {
        return self::categories()[$this->category] ?? $this->category;
    }

    /**
     * Get the desktop image URL
     */
    public function getDesktopImageUrlAttribute()
    {
        return asset('images/banners/desktop/' . $this->desktop_image);
    }

    /**
     * Get the mobile image URL
     */
    public function getMobileImageUrlAttribute()
    {
        return asset('images/banners/mobile/' . $this->mobile_image);
    }

    /**
     * Get the video URL (null when the banner has no video)
     */
    public function getVideoUrlAttribute()
    {
        return $this->video ? asset('images/banners/videos/' . $this->video) : null;
    }

    /**
     * Get localized title
     */
    public function getLocalizedTitleAttribute()
    {
        return app()->getLocale() === 'ar' && $this->title_ar ? $this->title_ar : $this->title;
    }

    /**
     * Get localized description
     */
    public function getLocalizedDescriptionAttribute()
    {
        return app()->getLocale() === 'ar' && $this->description_ar ? $this->description_ar : $this->description;
    }

    /**
     * Get localized button text
     */
    public function getLocalizedButtonTextAttribute()
    {
        return app()->getLocale() === 'ar' && $this->button_text_ar ? $this->button_text_ar : $this->button_text;
    }
}