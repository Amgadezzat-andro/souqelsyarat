<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'title_ar',
        'description',
        'description_ar',
        'desktop_image',
        'mobile_image',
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