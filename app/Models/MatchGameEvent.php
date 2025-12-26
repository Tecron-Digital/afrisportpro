<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MatchGameEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'match_id',
        'team_id',
        'player_id',
        'assist_player_id',
        'type',
        'minute',
        'extra_minute',
    ];

    public function match()
    {
        return $this->belongsTo(MatchGame::class, 'match_id');
    }
    public function team()
    {
        return $this->belongsTo(Team::class, 'team_id');
    }
    public function player()
    {
        return $this->belongsTo(Player::class, 'player_id');
    }
    public function assistPlayer()
    {
        return $this->belongsTo(Player::class, 'assist_player_id');
    }
}
