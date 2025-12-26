<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MatchVideo extends Model
{
    use HasFactory;

    protected $fillable = [
        'match_id',
        'type',
        'title',
        'description',
        'youtube_url',
        'status',
        'is_premium',
        'published_at',
        'archived_at',
    ];

    protected $casts = [
        'is_premium' => 'boolean',
        'published_at' => 'datetime',
        'archived_at' => 'datetime',
    ];

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        // Validate YouTube URL format on create/update
        static::saving(function ($model) {
            if ($model->youtube_url) {
                $model->youtube_video_id = MatchVideo::extractVideoId($model->youtube_url);
                if (!$model->youtube_video_id) {
                    throw new \InvalidArgumentException('Invalid YouTube URL format.');
                }
            }
        });
    }

    /**
     * Extract video ID from YouTube URL
     */
    public static function extractVideoId($url)
    {
        // Handle various YouTube URL formats
        $patterns = [
            '/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]{11})/',
            '/youtube\.com\/embed\/([a-zA-Z0-9_-]{11})/',
            '/youtube\.com\/v\/([a-zA-Z0-9_-]{11})/',
            '/^([a-zA-Z0-9_-]{11})$/', // Just the video ID
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $url, $matches)) {
                return $matches[1];
            }
        }

        return null;
    }

    public function matchGame()
    {
        return $this->belongsTo(MatchGame::class, 'match_id');
    }

    /**
     * Alias for matchGame relationship for backward compatibility
     */
    public function match()
    {
        return $this->belongsTo(MatchGame::class, 'match_id');
    }

    /**
     * Scope to get only live streams
     */
    public function scopeLive($query)
    {
        return $query->where('type', 'live');
    }

    /**
     * Scope to get only highlights
     */
    public function scopeHighlight($query)
    {
        return $query->where('type', 'highlight');
    }

    /**
     * Scope to get available videos only
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available')->whereNotNull('published_at');
    }

    /**
     * Scope to get premium videos only
     */
    public function scopePremium($query)
    {
        return $query->where('is_premium', true);
    }

    /**
     * Get embed URL for YouTube
     */
    public function getEmbedUrl(): string
    {
        return "https://www.youtube.com/embed/{$this->youtube_video_id}";
    }

    /**
     * Check if video is available
     */
    public function isAvailable(): bool
    {
        return $this->status === 'available' && $this->published_at;
    }
}
