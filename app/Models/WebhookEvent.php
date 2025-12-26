<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebhookEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference',
        'event',
        'processed_at',
    ];

    protected $casts = [
        'processed_at' => 'datetime',
    ];

    /**
     * Clean up old webhook events (older than 30 days)
     */
    public static function cleanupOldEvents()
    {
        self::where('processed_at', '<', \Carbon\Carbon::now()->subDays(30))->delete();
    }
}
