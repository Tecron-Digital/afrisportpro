<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class League extends Model
{
    use HasFactory;

    protected static function booted()
    {
        static::creating(function ($league) {
            if (empty($league->slug)) {
                $league->slug = Str::slug($league->name);
            }
        });
        static::updating(function ($league) {
            $league->slug = Str::slug($league->name);
        });
    }

    function state(){
        return $this->belongsTo(State::class);
    }
    
    function season(){
        return $this->belongsTo(Season::class);
    }
    
    function teams(){
        return $this->hasMany(Team::class);
    }
    function players(){
        return $this->hasManyThrough(Player::class, Team::class, 'league_id', 'team_id', 'id', 'id');
    }
}
