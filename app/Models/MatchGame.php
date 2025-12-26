<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MatchGame extends Model
{
    use HasFactory;

    protected $fillable = [
        'home_team_id',
        'away_team_id',
        'league_id',
        'season_id',
        'match_date',
        'status',
    ];

    public function home()
    {
        return $this->belongsTo(Team::class, 'home_team_id');
    }

    public function away()
    {
        return $this->belongsTo(Team::class, 'away_team_id');
    }


    public function events()
    {
        return $this->hasMany(MatchGameEvent::class, 'match_id');
    }

public function league()
{
    return $this->belongsTo(League::class);
}

public function season()
{
    return $this->belongsTo(Season::class);
}

public function videos()
{
    return $this->hasMany(MatchVideo::class, 'match_id');
}

public function getStateAttribute()
{
    return $this->league?->state;
}

}
