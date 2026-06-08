<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Blog extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'title_ar',
        'slug',
        'excerpt',
        'excerpt_ar',
        'content',
        'content_ar',
        'featured_image',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'meta_image',
        'status',
        'published_at',
        'views',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($blog) {
            if (empty($blog->slug)) {
                $blog->slug = Str::slug($blog->title);
            }
        });

        static::updating(function ($blog) {
            if ($blog->isDirty('title') && empty($blog->slug)) {
                $blog->slug = Str::slug($blog->title);
            }
        });
    }

    /**
     * Scope for published blogs
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->where('published_at', '<=', now());
    }

    /**
     * Scope for latest first by published date
     */
    public function scopeLatestPosts($query)
    {
        return $query->orderBy('published_at', 'desc');
    }

    /**
     * Get the URL to the blog post
     */
    public function getUrlAttribute()
    {
        return route('blog.show', $this->slug);
    }

    /**
     * Get the featured image URL
     */
    public function getFeaturedImageUrlAttribute()
    {
        if ($this->featured_image) {
            return asset('storage/' . $this->featured_image);
        }
        return asset('images/default-blog.jpg');
    }

    /**
     * Get the meta image URL
     */
    public function getMetaImageUrlAttribute()
    {
        if ($this->meta_image) {
            return asset('storage/' . $this->meta_image);
        }
        if ($this->featured_image) {
            return asset('storage/' . $this->featured_image);
        }
        return asset('images/logo.png');
    }

    /**
     * Get reading time in minutes
     */
    public function getReadingTimeAttribute()
    {
        $content = $this->getLocalizedContent();
        $words = str_word_count(strip_tags($content));
        $minutes = ceil($words / 200); // Average reading speed: 200 words per minute
        return $minutes;
    }

    /**
     * Get localized title
     */
    public function getLocalizedTitle()
    {
        $locale = app()->getLocale();
        if ($locale === 'ar' && !empty($this->title_ar)) {
            return $this->title_ar;
        }
        return $this->title ?? 'Blog Post';
    }

    /**
     * Get localized excerpt
     */
    public function getLocalizedExcerpt()
    {
        $locale = app()->getLocale();
        if ($locale === 'ar' && !empty($this->excerpt_ar)) {
            return $this->excerpt_ar;
        }
        return $this->excerpt;
    }

    /**
     * Get localized content
     */
    public function getLocalizedContent()
    {
        $locale = app()->getLocale();
        if ($locale === 'ar' && !empty($this->content_ar)) {
            return $this->content_ar;
        }
        return $this->content ?? '';
    }
}
