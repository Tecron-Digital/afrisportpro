<?php
namespace App\Http\Controllers;

use App\Models\League;
use App\Models\MatchGame;
use App\Models\Team;
use Illuminate\Http\Request;

class MatchGameController extends Controller
{
    public function index()
    {
        $matchGames = MatchGame::all();
        return view('admin.matches.index', compact('matchGames')); // Update to use 'admin.matches.index'
    }

    public function create()
    {
        $teams   = Team::all();
        $leagues = League::all();
        return view('admin.matches.create', compact('teams', 'leagues'));
    }

    public function singleMatchGame($id)
    {
        $matchGame = MatchGame::with(['home', 'away', 'league', 'events', 'videos'])->findOrFail($id);
        
        // Get related matches from same league (upcoming/completed, limit 6)
        $relatedMatches = MatchGame::where('league_id', $matchGame->league_id)
            ->where('id', '!=', $id)
            ->with(['home', 'away', 'league'])
            ->orderBy('start_date_time', 'desc')
            ->limit(6)
            ->get();
        
        return view('pages.match')->with('match', $matchGame)->with('relatedMatches', $relatedMatches);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'season_id'       => 'required|exists:seasons,id',
            'league_id'       => 'required|exists:leagues,id',
            'home_team_id'    => 'required|exists:teams,id',
            'away_team_id'    => 'required|exists:teams,id|different:home_team_id',
            'start_date_time' => 'nullable|date',
            'meta_data'       => 'nullable|json',
            'referee'         => 'nullable|string|max:255',
            'venue'           => 'nullable|string|max:255',
        ]);

        $matchGame                  = new MatchGame();
        $matchGame->season_id       = $validated['season_id'];
        $matchGame->league_id       = $validated['league_id'];
        $matchGame->home_team_id    = $validated['home_team_id'];
        $matchGame->away_team_id    = $validated['away_team_id'];
        $matchGame->home_team_score = $validated['home_team_score'] ?? 0;
        $matchGame->away_team_score = $validated['away_team_score'] ?? 0;
        $matchGame->start_date_time = $validated['start_date_time'] ?? null;
        $matchGame->meta_data       = $validated['meta_data'] ?? null;
        $matchGame->referee         = $validated['referee'] ?? null;
        $matchGame->venue           = $validated['venue'] ?? null;
        $matchGame->status          = 'scheduled';
        $matchGame->save();

        return redirect()->route('admin.matches')->with('success', 'Match game created successfully.');
    }

    public function update(Request $request, MatchGame $matchGame)
    {
        $validated = $request->validate([
            'league_id'       => 'sometimes|exists:leagues,id',
            'home_team_id'    => 'sometimes|exists:teams,id',
            'away_team_id'    => 'sometimes|exists:teams,id|different:home_team_id',
            'home_team_score' => 'sometimes|integer|min:0',
            'away_team_score' => 'sometimes|integer|min:0',
            'start_date_time' => 'sometimes|date',
            'meta_data'       => 'sometimes|json',
            'referee'         => 'sometimes|string|max:255',
            'venue'           => 'sometimes|string|max:255',
            'status'          => 'sometimes|in:scheduled,ongoing,completed,postponed',
            'duration'        => 'sometimes|integer|min:0',
        ]);

        if (isset($validated['league_id'])) {
            $matchGame->league_id = $validated['league_id'];
        }
        if (isset($validated['home_team_id'])) {
            $matchGame->home_team_id = $validated['home_team_id'];
        }
        if (isset($validated['away_team_id'])) {
            $matchGame->away_team_id = $validated['away_team_id'];
        }
        if (isset($validated['home_team_score'])) {
            $matchGame->home_team_score = $validated['home_team_score'];
        }
        if (isset($validated['away_team_score'])) {
            $matchGame->away_team_score = $validated['away_team_score'];
        }
        if (isset($validated['start_date_time'])) {
            $matchGame->start_date_time = $validated['start_date_time'];
        }
        if (isset($validated['meta_data'])) {
            $matchGame->meta_data = $validated['meta_data'];
        }
        if (isset($validated['referee'])) {
            $matchGame->referee = $validated['referee'];
        }
        if (isset($validated['venue'])) {
            $matchGame->venue = $validated['venue'];
        }
        if (isset($validated['status'])) {
            $matchGame->status = $validated['status'];
        }
        if (isset($validated['duration'])) {
            $matchGame->duration = $validated['duration'];
        }
        $matchGame->save();

        return redirect()->back()->with('success', 'Match game updated successfully.');
    }

    public function destroy(MatchGame $matchGame)
    {
        $matchGame->delete();

        return redirect()->route('admin.matches')->with('success', 'Match game deleted successfully.');
    }

    public function show(MatchGame $matchGame)
    {
        return view('admin.matches.show')->with('match', $matchGame);
    }

    /**
     * AJAX endpoint: Get teams by league
     */
    public function getTeamsByLeague($leagueId)
    {
        $teams = Team::where('league_id', $leagueId)
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        return response()->json($teams);
    }
}
