<?php
namespace App\Http\Controllers;

use App\Models\League;
use App\Models\MatchGame;
use App\Models\Player;
use App\Models\Post;
use App\Models\State;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PageController extends Controller
{
    public function home()
    {
        // News: latest posts
        $news = Post::latest()->take(3)->get();
        // Standings: example, top 6 teams by points (assuming 'points' column exists)
        $standings = Team::with('league')
            ->orderByDesc('points')
            ->take(6)
            ->get(['id', 'name', 'logo', 'matches_played', 'won', 'drawn', 'lost', 'goals_for', 'goals_against', 'goal_difference', 'points']);
        // Fixtures: next 5 scheduled matches
        $fixtures = MatchGame::with(['home', 'away', 'league'])
            ->where('status', 'scheduled')
            ->orderBy('start_date_time')
            ->take(5)
            ->get();
        // Featured Players: top 4 players (example: by goals, or just latest)
        $featuredPlayers = Player::latest()->take(4)->get();
        // Top performers
        $topScorer     = \App\Models\Player::orderByDesc('goals')->with('team')->first();
        $topAssist     = \App\Models\Player::orderByDesc('assists')->with('team')->first();
        $topTackler    = \App\Models\Player::orderByDesc('tackles')->with('team')->first();
        $topCleanSheet = \App\Models\Player::orderByDesc('clean_sheets')->with('team')->first();
        $topPasser     = \App\Models\Player::orderByDesc('passes')->with('team')->first();
        $teams         = Team::inRandomOrder()->limit(10)->get();

        // Live streams and match highlights
        $liveStreams = \App\Models\MatchVideo::live()
            ->available()
            ->with('match.home', 'match.away')
            ->latest()
            ->take(3)
            ->get();
        
        $highlights = \App\Models\MatchVideo::highlight()
            ->available()
            ->with('match.home', 'match.away')
            ->latest()
            ->take(6)
            ->get();

        // Check user subscription for premium content
        $userHasSubscription = auth()->check() ? auth()->user()->hasActiveSubscription() : false;

        return view('home', compact(
            'news',
            'standings',
            'fixtures',
            'featuredPlayers',
            'topScorer',
            'topAssist',
            'topTackler',
            'topCleanSheet',
            'topPasser',
            'teams',
            'liveStreams',
            'highlights',
            'userHasSubscription'
        ));
    }

    public function matches(Request $request)
    {
        $leagues = \App\Models\League::orderBy('name')->get();
        $seasons = \App\Models\Season::orderBy('year', 'desc')->get();
        $leagueId = $request->input('league');
        if (!$leagueId) {
            $firstLeague = $leagues->first();
            if ($firstLeague) {
                return redirect()->route('fixtures', array_merge($request->except('league'), ['league' => $firstLeague->id]));
            }
        }
        $query = \App\Models\MatchGame::with(['home', 'away', 'league', 'season']);

        // Filter by search (team or league name)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('home', function($q) use ($search) {
                $q->where('name', 'like', "%$search%");
            })
            ->orWhereHas('away', function($q) use ($search) {
                $q->where('name', 'like', "%$search%");
            })
            ->orWhereHas('league', function($q) use ($search) {
                $q->where('name', 'like', "%$search%");
            });
        }

        // Filter by season
        if ($request->filled('season')) {
            $query->where('season_id', $request->input('season'));
        }

        // Require league selection
        $leagueId = $request->input('league');
        $matches = collect();
        if ($leagueId) {
            $query->where('league_id', $leagueId);

            // Filter by league
            if ($request->filled('league')) {
                $query->where('league_id', $request->input('league'));
            }

                // Tab filter: upcoming or recent
                $tab = $request->input('tab', 'upcoming');
                if ($tab === 'upcoming') {
                    $query->where('start_date_time', '>', now());
                } elseif ($tab === 'recent') {
                    $query->where('start_date_time', '<=', now())
                      ->whereNotNull('home_team_score')
                      ->whereNotNull('away_team_score');
                }
                $today = now()->format('Y-m-d');
                $weekAgo = now()->subWeek()->format('Y-m-d');
                $twoWeeksAhead = now()->addWeeks(2)->format('Y-m-d');
                if ($tab === 'recent') {
                    $defaultStart = $weekAgo;
                    $defaultEnd = $today;
                } else {
                    $defaultStart = $today;
                    $defaultEnd = $twoWeeksAhead;
                }
                $startDate = $request->input('start_date', $defaultStart);
                $endDate = $request->input('end_date', $defaultEnd);
                if ($startDate && $endDate) {
                    $query->whereBetween('start_date_time', [
                        $startDate . ' 00:00:00',
                        $endDate . ' 23:59:59'
                    ]);
                } elseif ($startDate) {
                    $query->where('start_date_time', '>=', $startDate . ' 00:00:00');
                } elseif ($endDate) {
                    $query->where('start_date_time', '<=', $endDate . ' 23:59:59');
                }
                if ($tab === 'upcoming') {
                    $query->orderBy('start_date_time', 'asc'); // Nearest upcoming first
                } elseif ($tab === 'recent') {
                    $query->orderBy('start_date_time', 'desc'); // Most recent first
                }
                $matches = $query->paginate(20);
        } else {
            $matches = collect();
        }
        return view('pages.matches', compact('matches', 'leagues', 'seasons'));
    }

    public function players(Request $request)
    {
        $query = Player::with(['team.league']);

        // Filtering
        if ($request->filled('league_id')) {
            $query->whereHas('team', function ($q) use ($request) {
                $q->where('league_id', $request->league_id);
            });
        }
        if ($request->filled('team_id')) {
            $query->where('team_id', $request->team_id);
        }
        if ($request->filled('age')) {
            $query->where('age', $request->age);
        }
        if ($request->filled('position')) {
            $query->where('position', $request->position);
        }
        if ($request->filled('name')) {
            $query->where(function ($q) use ($request) {
                $q->where('first_name', 'like', '%' . $request->name . '%')
                    ->orWhere('middle_name', 'like', '%' . $request->name . '%')
                    ->orWhere('last_name', 'like', '%' . $request->name . '%');
            });
        }

        $players   = $query->paginate(12)->withQueryString();
        $leagues   = League::all();
        $teams     = Team::all();
        $positions = Player::select('position')->distinct()->pluck('position');
        $ages      = Player::select('age')->distinct()->orderBy('age')->pluck('age');

        return view('pages.players', compact('players', 'leagues', 'teams', 'positions', 'ages'));
    }

    public function player($id)
    {
        $player = Player::with(['team', 'team.league'])->findOrFail($id);
        // Get teammates (other players in the same team, excluding this player)
        $teammates = Player::where('team_id', $player->team_id)
            ->where('id', '!=', $player->id)
            ->get();
        return view('pages.player', compact('player', 'teammates'));
    }

    public function aboutUs()
    {
        return view('pages.about-us');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function partners()
    {
        $partners = \App\Models\Partner::orderBy('created_at', 'desc')->paginate(20);
        return view('pages.partners', compact('partners'));
    }

    public function news()
    {
        $news = Post::latest()->paginate(10);
        return view('pages.news')->with("news", $news);
    }

    public function privacyPolicy()
    {
        return view('pages.privacy-policy');
    }

    public function termsAndConditions()
    {
        return view('pages.terms-and-conditions');
    }

    public function teams()
    {
        $states = State::with(['teams' => function ($q) {$q->orderBy('name');}, 'teams.league'])->orderBy('name')->get();
        return view('pages.teams', compact('states'));
    }

    public function leagues()
    {
        $states = State::with(['teams.league', 'leagues' => function ($q) {$q->orderBy('name');}])->orderBy('name')->get();
        return view('pages.leagues', compact('states'));
    }
    public function team($slug)
    {
        $team = Team::with(['players', 'league'])->where('slug', $slug)->firstOrFail();
        // Fetch matches where this team is home or away
        $matches = \App\Models\MatchGame::with(['home', 'away', 'league'])
            ->where('home_team_id', $team->id)
            ->orWhere('away_team_id', $team->id)
            ->orderByDesc('start_date_time')
            ->take(10)
            ->get();
        // Standings for the league (for the table tab)
        $standings = Team::where('league_id', $team->league_id)->get()->map(function ($team) {
            $matches = \App\Models\MatchGame::where('league_id', $team->league_id)
                ->where(function ($q) use ($team) {
                    $q->where('home_team_id', $team->id)->orWhere('away_team_id', $team->id);
                })->where('status', 'completed')->get();
            $points = 0; $played = 0; $won = 0; $drawn = 0; $lost = 0; $gf = 0; $ga = 0;
            foreach ($matches as $match) {
                $isHome = $match->home_team_id == $team->id;
                $isAway = $match->away_team_id == $team->id;
                if (! $isHome && ! $isAway) {
                    continue;
                }
                $played++;
                $homeGoals = $match->home_team_score ?? 0;
                $awayGoals = $match->away_team_score ?? 0;
                if ($isHome) {
                    $gf += $homeGoals;
                    $ga += $awayGoals;
                    if ($homeGoals > $awayGoals) {
                        $won++;
                    } elseif ($homeGoals == $awayGoals) {
                        $drawn++;
                    } else {
                        $lost++;
                    }
                } else {
                    $gf += $awayGoals;
                    $ga += $homeGoals;
                    if ($awayGoals > $homeGoals) {
                        $won++;
                    } elseif ($awayGoals == $homeGoals) {
                        $drawn++;
                    } else {
                        $lost++;
                    }
                }
            }
            $points = $won * 3 + $drawn;
            return [
                'team'   => $team,
                'played' => $played,
                'won'    => $won,
                'drawn'  => $drawn,
                'lost'   => $lost,
                'gf'     => $gf,
                'ga'     => $ga,
                'gd'     => $gf - $ga,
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
            return strcmp($a['team']->name, $b['team']->name);
        }) // close sort
        ->values(); // close values
        return view('pages.team', compact('team', 'matches', 'standings'));
    }

    public function showPartner($id)
    {
        $partner = \App\Models\Partner::findOrFail($id);
        return view('pages.partner', compact('partner'));
    }

    public function singleNews($slug)
    {
        $post = \App\Models\Post::where('slug', $slug)->firstOrFail();
        return view('pages.singlenews', compact('post'));
    }

    public function match($id)
    {
        // Get match with all details
        $match = \App\Models\MatchGame::with([
            'home', 'away', 'league', 'state',
            'events' => function ($q) {
                $q->orderBy('minute');
            },
        ])->findOrFail($id);
        return view('pages.match', compact('match'));
    }

    public function sendContact(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name'  => 'required|string|max:50',
            'email'      => 'required|email|max:100',
            'message'    => 'required|string|max:2000',
        ]);

        $data = [
            'first_name'      => $validated['first_name'],
            'last_name'       => $validated['last_name'],
            'email'           => $validated['email'],
            'message_content' => $validated['message'],
        ];

        Mail::send([], [], function ($message) use ($data) {
            $message->to('afrisportpro@gmail.com')
                ->subject('New Contact Form Submission')
                ->setBody(
                    '<b>Name:</b> ' . e($data['first_name']) . ' ' . e($data['last_name']) . '<br>' .
                    '<b>Email:</b> ' . e($data['email']) . '<br>' .
                    '<b>Message:</b><br>' . nl2br(e($data['message_content'])),
                    'text/html'
                )
                ->replyTo($data['email']);
        });

        return back()->with('success', 'Thank you for contacting us! We will get back to you soon.');
    }
    public function league($id, Request $request)
    {
        $league = League::with(['teams' => function ($q) {$q->orderBy('name');}])->findOrFail($id);
        // Fixtures: all matches for this league (paginated)
        $fixtures = \App\Models\MatchGame::where('league_id', $league->id)->orderBy('start_date_time', 'desc')->paginate(10);
        // Teams: all teams in this league
        $teams = $league->teams;
        // Standings: basic standings by points (W=3, D=1, L=0), then alphabetically by team name
        $standings = $teams->map(function ($team) use ($league) {
            $matches = \App\Models\MatchGame::where('league_id', $league->id)
                ->where(function ($q) use ($team) {
                    $q->where('home_team_id', $team->id)->orWhere('away_team_id', $team->id);
                })->where('status', 'completed')->get();
            $points = 0; $played = 0; $won = 0; $drawn = 0; $lost = 0; $gf = 0; $ga = 0;
            foreach ($matches as $match) {
                $isHome = $match->home_team_id == $team->id;
                $isAway = $match->away_team_id == $team->id;
                if (! $isHome && ! $isAway) {
                    continue;
                }
                $played++;
                $homeGoals = $match->home_team_score ?? 0;
                $awayGoals = $match->away_team_score ?? 0;
                if ($isHome) {
                    $gf += $homeGoals;
                    $ga += $awayGoals;
                    if ($homeGoals > $awayGoals) {
                        $won++;
                    } elseif ($homeGoals == $awayGoals) {
                        $drawn++;
                    } else {
                        $lost++;
                    }
                } else {
                    $gf += $awayGoals;
                    $ga += $homeGoals;
                    if ($awayGoals > $homeGoals) {
                        $won++;
                    } elseif ($awayGoals == $homeGoals) {
                        $drawn++;
                    } else {
                        $lost++;
                    }
                }
            }
            $points = $won * 3 + $drawn;
            return [
                'team'   => $team,
                'played' => $played,
                'won'    => $won,
                'drawn'  => $drawn,
                'lost'   => $lost,
                'gf'     => $gf,
                'ga'     => $ga,
                'gd'     => $gf - $ga,
                'points' => $points
            ];
        })->sort(function($a, $b) {
            if ($a['points'] !== $b['points']) {
                return $b['points'] <=> $a['points'];
            }
            if ($a['gd'] !== $b['gd']) {
                return $b['gd'] <=> $a['gd'];
            }
            return strcmp($a['team']->name, $b['team']->name);
        })->values();
        // Stats: top scorer, assist, etc.
        $players       = \App\Models\Player::whereIn('team_id', $teams->pluck('id'))->get();
        $topScorer     = $players->sortByDesc('goals')->first();
        $topAssist     = $players->sortByDesc('assists')->first();
        $topPasser     = $players->sortByDesc('passes')->first();
        $topCleanSheet = $players->sortByDesc('clean_sheets')->first();
        $topTackler    = $players->sortByDesc('tackles')->first();
        $topDribbler   = $players->sortByDesc('dribbles')->first() ?? null;
        $topRating     = null; // Placeholder if you have ratings
        return view('pages.league', compact('league', 'fixtures', 'standings', 'teams', 'topScorer', 'topAssist', 'topPasser', 'topCleanSheet', 'topTackler', 'topDribbler', 'topRating'));
    }
    public function singleLeague($slug)
    {
        $league = \App\Models\League::where('slug', $slug)->with(['teams' => function ($q) {$q->orderBy('name');}])->firstOrFail();
        // Fixtures: all matches for this league (paginated)
        $fixtures = \App\Models\MatchGame::where('league_id', $league->id)->orderBy('start_date_time', 'asc')->paginate(10);
        // Teams: all teams in this league
        $teams = $league->teams;
        // Standings: basic standings by points (W=3, D=1, L=0), then alphabetically by team name
        $standings = $teams->map(function ($team) use ($league) {
            $matches = \App\Models\MatchGame::where('league_id', $league->id)
                ->where(function ($q) use ($team) {
                    $q->where('home_team_id', $team->id)->orWhere('away_team_id', $team->id);
                })->where('status', 'completed')->get();
            $points = 0; $played = 0; $won = 0; $drawn = 0; $lost = 0; $gf = 0; $ga = 0;
            foreach ($matches as $match) {
                $isHome = $match->home_team_id == $team->id;
                $isAway = $match->away_team_id == $team->id;
                if (! $isHome && ! $isAway) {
                    continue;
                }

                $played++;
                $homeGoals = $match->home_team_score ?? 0;
                $awayGoals = $match->away_team_score ?? 0;
                if ($isHome) {
                    $gf += $homeGoals;
                    $ga += $awayGoals;
                    if ($homeGoals > $awayGoals) {
                        $won++;
                    } elseif ($homeGoals == $awayGoals) {
                        $drawn++;
                    } else {
                        $lost++;
                    }

                } else {
                    $gf += $awayGoals;
                    $ga += $homeGoals;
                    if ($awayGoals > $homeGoals) {
                        $won++;
                    } elseif ($awayGoals == $homeGoals) {
                        $drawn++;
                    } else {
                        $lost++;
                    }

                }
            }
            $points = $won * 3 + $drawn;
            return [
                'team'   => $team,
                'played' => $played,
                'won'    => $won,
                'drawn'  => $drawn,
                'lost'   => $lost,
                'gf'     => $gf,
                'ga'     => $ga,
                'gd'     => $gf - $ga,
                'points' => $points,
            ];
        })->sort(function($a, $b) {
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
        })->values();
        // Stats: top scorer, assist, etc.
        $players       = \App\Models\Player::whereIn('team_id', $teams->pluck('id'))->get();
        $topScorer     = $players->sortByDesc('goals')->first();
        $topAssist     = $players->sortByDesc('assists')->first();
        $topPasser     = $players->sortByDesc('passes')->first();
        $topCleanSheet = $players->sortByDesc('clean_sheets')->first();
        $topTackler    = $players->sortByDesc('tackles')->first();
        $topDribbler   = $players->sortByDesc('dribbles')->first() ?? null;
        $topRating     = null; // Placeholder if you have ratings
        return view('pages.league', compact('league', 'fixtures', 'standings', 'teams', 'topScorer', 'topAssist', 'topPasser', 'topCleanSheet', 'topTackler', 'topDribbler', 'topRating'));
    }
}
