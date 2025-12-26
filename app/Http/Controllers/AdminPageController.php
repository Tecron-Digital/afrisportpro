<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MatchGame;
use App\Models\Team;
use App\Models\Player;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\League;
use App\Models\Certificate; // Add this import
use App\Models\State;

class AdminPageController extends Controller
{
    public function home()
    {
        // Example data for the home page
        $data = [
            'upcoming_matches_count' => MatchGame::where('start_date_time', '>', now())->count(),
            'teams_count' => Team::count(),
            'players_count' => Player::count(),
            'upcoming_matches' => MatchGame::where('start_date_time', '>', now())->orderBy('start_date_time', 'asc')->paginate(10),
            'recent_players' => Player::orderBy('created_at', 'desc')->paginate(10),
        ];

        return view('admin.home', compact('data'));
    }

    public function settings()
    {
        return view('admin.settings');
    }

    public function profile()
    {
        return view('admin.profile');
    }

    public function matches(Request $request)
    {
        $now = now();
        $twoDaysAgo = $now->copy()->subDays(2);

        $query = \App\Models\MatchGame::with(['league', 'home', 'away', 'season']);

        // Filter by search (team or league name)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->whereHas('home', function($q2) use ($search) {
                    $q2->where('name', 'like', "%$search%");
                })
                ->orWhereHas('away', function($q2) use ($search) {
                    $q2->where('name', 'like', "%$search%");
                })
                ->orWhereHas('league', function($q2) use ($search) {
                    $q2->where('name', 'like', "%$search%");
                });
            });
        }

        // Filter by league
        if ($request->filled('league')) {
            $query->where('league_id', $request->input('league'));
        }

        // Filter by season
        if ($request->filled('season')) {
            $query->where('season_id', $request->input('season'));
        }

        // Filter by status (upcoming/completed)
        if ($request->filled('status')) {
            if ($request->input('status') === 'upcoming') {
                $query->where('start_date_time', '>', now());
            } elseif ($request->input('status') === 'completed') {
                $query->where('start_date_time', '<=', now());
            }
        }

        $matches = $query->orderByDesc('start_date_time')->paginate(12)->withQueryString();
        $leagues = \App\Models\League::orderBy('name')->get();
        $seasons = \App\Models\Season::orderBy('year', 'desc')->get();
        return view('admin.matches', compact('matches', 'leagues', 'seasons'));
    }

    public function teams(Request $request)
    {
        $leagueId = $request->input('league_id');
        $query = Team::query();

        if ($leagueId) {
            $query->where('league_id', $leagueId);
        }

        $teams = $query->orderBy('created_at', 'desc')->paginate(10);
        $leagues = League::all();

        return view('admin.teams', compact('teams', 'leagues'));
    }

    public function players()
    {
        $players = Player::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.players', compact('players'));
    }

    public function categories()
    {
        $categories = PostCategory::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.categories', compact('categories'));
    }

    public function posts()
    {
        $posts = Post::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.posts', compact('posts'));
    }

    public function leagues()
    {
        $leagues = League::orderBy('created_at', 'desc')->paginate(10);
        $states = \App\Models\State::orderBy('name')->get();
        return view('admin.leagues', compact('leagues', 'states'));
    }

    public function certificates()
    {
        $certificates = Certificate::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.certificates', compact('certificates'));
    }

    public function states()
    {
        $states = State::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.states', compact('states'));
    }

    public function addLeagueTeam()
    {
        $leagues = \App\Models\League::orderBy('created_at', 'desc')->get();
        return view('admin.add_league_team', compact('leagues'));
    }
}
