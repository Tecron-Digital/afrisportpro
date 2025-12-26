<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    use HasFactory;


    function leagues()
    {
        return $this->hasMany(League::class, 'state_id', 'id');
    }
    /**
     * Get the teams associated with the state through leagues.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasManyThrough
     */

    public function teams()
    {
        return $this->hasManyThrough(Team::class, League::class, 'state_id', 'league_id', 'id', 'id');
    }
}
