<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Team extends Model
{
    use HasFactory;


    function players(){
        return $this->hasMany(Player::class);
    }

    function league(){
        return $this->belongsTo(League::class);
    }

    protected static function booted()
    {
        static::creating(function ($team) {
            if (empty($team->slug)) {
                $team->slug = Str::slug($team->name);
            }
        });
        static::updating(function ($team) {
            $team->slug = Str::slug($team->name);
        });
    }
}
