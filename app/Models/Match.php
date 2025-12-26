namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Match extends Model
{
    use HasFactory;

    protected $fillable = [
        'home_team_id',
        'away_team_id',
        'league_id',
        'match_date',
    ];

    public function homeTeam()
    {
        return $this->belongsTo(Team::class, 'home_team_id');
    }

    public function awayTeam()
    {
        return $this->belongsTo(Team::class, 'away_team_id');
    }

    public function league()
    {
        return $this->belongsTo(League::class);
    }

    public function season()
    {
        return $this->belongsTo(Season::class);
    }

    /**
     * Get match videos (live streams and highlights)
     */
    public function videos()
    {
        return $this->hasMany(MatchVideo::class);
    }

    /**
     * Get live stream for this match
     */
    public function liveStream()
    {
        return $this->videos()->live()->available()->first();
    }

    /**
     * Get highlights for this match
     */
    public function highlights()
    {
        return $this->videos()->highlight()->available();
    }
}
