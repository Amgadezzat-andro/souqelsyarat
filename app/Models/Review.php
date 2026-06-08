<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'reviewer_name',
        'video_url',
        'rating',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'rating' => 'integer',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Scope to get only active reviews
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
        return $query->orderBy('sort_order', 'asc')->orderBy('created_at', 'desc');
    }

    /**
     * Get YouTube embed URL from video URL
     */
    public function getYouTubeEmbedUrlAttribute()
    {
        if (!$this->video_url) {
            return null;
        }

        // Check if it's a YouTube URL
        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $this->video_url, $matches)) {
            return 'https://www.youtube.com/embed/' . $matches[1];
        }

        // Check if it's a Vimeo URL
        if (preg_match('/vimeo\.com\/(\d+)/', $this->video_url, $matches)) {
            return 'https://player.vimeo.com/video/' . $matches[1];
        }

        // Return original URL if it's a direct video URL
        return $this->video_url;
    }

    /**
     * Check if video URL is YouTube
     */
    public function isYouTube()
    {
        return strpos($this->video_url ?? '', 'youtube.com') !== false || strpos($this->video_url ?? '', 'youtu.be') !== false;
    }

    /**
     * Check if video URL is Vimeo
     */
    public function isVimeo()
    {
        return strpos($this->video_url ?? '', 'vimeo.com') !== false;
    }
}
