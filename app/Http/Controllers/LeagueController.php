<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\League;
use App\Models\State;
use App\Models\Team;
use App\Models\MatchGame;
use App\Models\Player;
use App\Models\MatchGameEvent;
use Illuminate\Support\Str;

class LeagueController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'state_id' => 'required|exists:states,id',
        ]);

        $league = new League();
        $league->name = $request->input('name');
        $league->description = $request->input('description');
        $league->state_id = $request->input('state_id');
        $league->slug = Str::slug($league->name);
        $league->save();

        return redirect()->back()->with('success', 'League created successfully.');
    }

    public function edit($id)
    {
        $league = League::findOrFail($id);
        return view('admin.edit_league', compact('league'));
    }

    public function update(Request $request, $id)
    {
        $league = League::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $league->name = $request->input('name');
        $league->description = $request->input('description');
        $league->slug = Str::slug($league->name);
        $league->save();
        return redirect()->route('admin.leagues')->with('success', 'League updated successfully.');
    }

    public function destroy(League $league)
    {
        $league->delete();
        return redirect()->route('admin.leagues')->with('success', 'League deleted successfully.');
    }

    public function listLeagues()
    {
        $leagues = League::all();
        return view('list.leagues', compact('leagues'));
    }

    public function singleLeague($id)
    {
        $league = League::findOrFail($id);
        return view('list.league', compact('league'));
    }

    public function show(League $league)
    {
        $states = State::all();
        // Fixtures: all matches for this league (paginated)
        $fixtures = MatchGame::where('league_id', $league->id)->orderBy('created_at', 'desc')->paginate(10);
        // Teams: all teams in this league
        $teams = Team::where('league_id', $league->id)->get();
        // Standings: basic standings by points (W=3, D=1, L=0)
        $standings = Team::where('league_id', $league->id)->get()->map(function($team) use ($league) {
            $matches = MatchGame::where('league_id', $league->id)
                ->where(function($q) use ($team) {
                    $q->where('home_team_id', $team->id)->orWhere('away_team_id', $team->id);
                })->get();
            $points = 0; $played = 0; $won = 0; $drawn = 0; $lost = 0; $gf = 0; $ga = 0;
            foreach ($matches as $match) {
                $isHome = $match->home_team_id == $team->id;
                $isAway = $match->away_team_id == $team->id;
                if (!$isHome && !$isAway) continue;
                $played++;
                $homeGoals = $match->home_goals ?? 0;
                $awayGoals = $match->away_goals ?? 0;
                if ($isHome) {
                    $gf += $homeGoals;
                    $ga += $awayGoals;
                    if ($homeGoals > $awayGoals) $won++;
                    elseif ($homeGoals == $awayGoals) $drawn++;
                    else $lost++;
                } else {
                    $gf += $awayGoals;
                    $ga += $homeGoals;
                    if ($awayGoals > $homeGoals) $won++;
                    elseif ($awayGoals == $homeGoals) $drawn++;
                    else $lost++;
                }
            }
            $points = $won * 3 + $drawn;
            return [
                'team' => $team,
                'played' => $played,
                'won' => $won,
                'drawn' => $drawn,
                'lost' => $lost,
                'gf' => $gf,
                'ga' => $ga,
                'gd' => $gf - $ga,
                'points' => $points
            ];
        })
        ->sort(function($a, $b) {
            if ($a['points'] !== $b['points']) {
                return $b['points'] <=> $a['points'];
            }
            if ($a['gd'] !== $b['gd']) {
                return $b['gd'] <=> $a['gd'];
            }
            if ($a['gf'] !== $b['gf']) {
                return $b['gf'] <=> $a['gf'];
            }
            return strcmp($a['team']->name, $b['team']->name);
        })
        ->values();
        // Stats: top scorer, assist, etc.
        $players = Player::whereIn('team_id', $teams->pluck('id'))->get();
        $topScorer = $players->sortByDesc('goals')->first();
        $topAssist = $players->sortByDesc('assists')->first();
        $topPasser = $players->sortByDesc('passes')->first();
        $topCleanSheet = $players->sortByDesc('clean_sheets')->first();
        $topTackler = $players->sortByDesc('tackles')->first();
        $topDribbler = $players->sortByDesc('dribbles')->first() ?? null;
        $topRating = null; // Placeholder if you have ratings
        return view('admin.leagues.show', compact('league', 'states', 'fixtures', 'standings', 'teams', 'topScorer', 'topAssist', 'topPasser', 'topCleanSheet', 'topTackler', 'topDribbler', 'topRating'));
    }
}
