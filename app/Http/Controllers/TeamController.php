<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Team;
use App\Models\League;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Str;

class TeamController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'coach' => 'nullable|string|max:255',
            'league_id' => 'required|exists:leagues,id',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
            'matches_played' => 'nullable|integer',
            'won' => 'nullable|integer',
            'drawn' => 'nullable|integer',
            'lost' => 'nullable|integer',
            'goals_for' => 'nullable|integer',
            'goals_against' => 'nullable|integer',
            'goal_difference' => 'nullable|integer',
            'points' => 'nullable|integer',
        ]);

        $team = new Team();
        $team->name = $validated['name'];
        $team->coach = $validated['coach'] ?? null;
        $team->league_id = $validated['league_id'];
        $team->matches_played = $validated['matches_played'] ?? 0;
        $team->won = $validated['won'] ?? 0;
        $team->drawn = $validated['drawn'] ?? 0;
        $team->lost = $validated['lost'] ?? 0;
        $team->goals_for = $validated['goals_for'] ?? 0;
        $team->goals_against = $validated['goals_against'] ?? 0;
        $team->goal_difference = $validated['goal_difference'] ?? 0;
        $team->points = $validated['points'] ?? 0;
        $team->slug = Str::slug($team->name);

        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('logos', 'public');
            $team->logo = $logoPath;

            // Generate and save miniature logo (24x24) using Intervention Image v3
            $manager = new ImageManager(new Driver());
            $image = $manager->read($request->file('logo')->getPathname())->cover(24, 24);
            $miniPath = 'logos/small/' . uniqid() . '_mini.jpg';
            $image->toJpeg(70)->save(storage_path('app/public/' . $miniPath));
            $team->logo_small = $miniPath;
        }
        if ($request->hasFile('cover')) {
            $team->cover = $request->file('cover')->store('covers', 'public');
        }

        $team->save();

        return redirect()->route('admin.teams')->with('success', 'Team created successfully.');
    }

    public function update(Request $request,Team $team)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'coach' => 'sometimes|string|max:255',
            'league_id' => 'sometimes|exists:leagues,id',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
            'matches_played' => 'nullable|integer',
            'won' => 'nullable|integer',
            'drawn' => 'nullable|integer',
            'lost' => 'nullable|integer',
            'goals_for' => 'nullable|integer',
            'goals_against' => 'nullable|integer',
            'goal_difference' => 'nullable|integer',
            'points' => 'nullable|integer',
        ]);



        if (isset($validated['name'])) {
            $team->name = $validated['name'];
            $team->slug = Str::slug($team->name);
        }

        if (isset($validated['coach'])) {
            $team->coach = $validated['coach'];
        }

        if (isset($validated['league_id'])) {
            $team->league_id = $validated['league_id'];
        }

        if (isset($validated['matches_played'])) {
            $team->matches_played = $validated['matches_played'];
        }
        if (isset($validated['won'])) {
            $team->won = $validated['won'];
        }
        if (isset($validated['drawn'])) {
            $team->drawn = $validated['drawn'];
        }
        if (isset($validated['lost'])) {
            $team->lost = $validated['lost'];
        }
        if (isset($validated['goals_for'])) {
            $team->goals_for = $validated['goals_for'];
        }
        if (isset($validated['goals_against'])) {
            $team->goals_against = $validated['goals_against'];
        }
        if (isset($validated['goal_difference'])) {
            $team->goal_difference = $validated['goal_difference'];
        }
        if (isset($validated['points'])) {
            $team->points = $validated['points'];
        }

        if ($request->hasFile('logo')) {
            if ($team->logo) {
                Storage::disk('public')->delete($team->logo);
            }
            $logoPath = $request->file('logo')->store('logos', 'public');
            $team->logo = $logoPath;

            // Generate and save miniature logo (24x24) using Intervention Image v3
            if ($team->logo_small) {
                Storage::disk('public')->delete($team->logo_small);
            }
            $manager = new ImageManager(new Driver());
            $image = $manager->read($request->file('logo')->getPathname())->cover(24, 24);
            $miniPath = 'logos/small/' . uniqid() . '_mini.jpg';
            $image->toJpeg(70)->save(storage_path('app/public/' . $miniPath));
            $team->logo_small = $miniPath;
        }

        if ($request->hasFile('cover')) {
            if ($team->cover) {
                Storage::disk('public')->delete($team->cover);
            }
            $team->cover = $request->file('cover')->store('covers', 'public');
        }


        $team->save();

        return redirect()->back()->with('success', 'Team updated successfully.');
    }

    public function destroy($id)
    {
        $team = Team::findOrFail($id);
        $team->delete();

        return redirect()->route('admin.teams')->with('success', 'Team deleted successfully.');
    }

    public function listTeams()
    {
        $teams = Team::all();
        return view('list.teams', compact('teams'));
    }

    public function singleTeam($id)
    {
        $team = Team::findOrFail($id);
        return view('list.team', compact('team'));
    }

    public function show($id)
    {
        $team = Team::findOrFail($id);
        $leagues = League::all(); // Fetch all leagues
        return view('admin.teams.show', compact('team', 'leagues'));
    }
}
