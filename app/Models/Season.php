<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\MatchGame;
use App\Models\League;

class Season extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'year',
        'start_date',
        'end_date',
        'is_active',
        'description',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Get matches in this season
     */
    public function matches()
    {
        return $this->hasMany(MatchGame::class);
    }

    /**
     * Get leagues in this season
     */
    public function leagues()
    {
        return $this->hasMany(League::class);
    }

    /**
     * Scope to get active seasons
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get current season
     */
    public static function getCurrent()
    {
        return self::where('is_active', true)->first();
    }
}
