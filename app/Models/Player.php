<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'position',
        'age',
        'team_id',
        'height',
        'weight',
        'preferred_foot',
        'dob',
        'country',
        'number',
        'joined_at',
        'contract_until',
        'photo_url',
        'appearances',
        'goals',
        'tackles',
        'passes',
        'assists',
        'yellow_cards',
        'red_cards',
        'clean_sheets',
    ];

    // Accessor for full name (for backward compatibility)
    public function getNameAttribute()
    {
        return trim($this->first_name . ' ' . ($this->middle_name ? $this->middle_name . ' ' : '') . $this->last_name);
    }

    function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function incrementStat($stat)
    {
        $this->$stat = ($this->$stat ?? 0) + 1;
        $this->save();
    }
}
