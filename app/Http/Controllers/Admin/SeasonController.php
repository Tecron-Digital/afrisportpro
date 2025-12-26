<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Season;
use Illuminate\Http\Request;

class SeasonController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    /**
     * Display a listing of seasons
     */
    public function index()
    {
        $seasons = Season::latest()->paginate(15);
        return view('admin.seasons.index', compact('seasons'));
    }

    /**
     * Show the form for creating a new season
     */
    public function create()
    {
        return view('admin.seasons.create');
    }

    /**
     * Store a newly created season
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:seasons',
            'year' => 'nullable|integer|min:2000|max:2099',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_active' => 'nullable|boolean',
            'description' => 'nullable|string',
        ]);

        // If marking as active, deactivate all others
        if (!empty($validated['is_active'])) {
            Season::where('is_active', true)->update(['is_active' => false]);
        }

        Season::create($validated);

        return redirect()->route('admin.seasons.index')
            ->with('success', 'Season created successfully');
    }

    /**
     * Show the form for editing a season
     */
    public function edit(Season $season)
    {
        return view('admin.seasons.edit', compact('season'));
    }

    /**
     * Update the specified season
     */
    public function update(Request $request, Season $season)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:seasons,name,' . $season->id,
            'year' => 'nullable|integer|min:2000|max:2099',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_active' => 'nullable|boolean',
            'description' => 'nullable|string',
        ]);

        // If marking as active, deactivate all others
        if (!empty($validated['is_active'])) {
            Season::where('is_active', true)->where('id', '!=', $season->id)->update(['is_active' => false]);
        }

        $season->update($validated);

        return redirect()->route('admin.seasons.index')
            ->with('success', 'Season updated successfully');
    }

    /**
     * Set a season as the current active season
     */
    public function setCurrent(Season $season)
    {
        // Deactivate all other seasons
        Season::where('is_active', true)->where('id', '!=', $season->id)->update(['is_active' => false]);

        // Activate this season
        $season->update(['is_active' => true]);

        return redirect()->route('admin.seasons.index')
            ->with('success', 'Season "' . $season->name . '" is now the current season');
    }

    /**
     * Delete the specified season
     */
    public function destroy(Season $season)
    {
        $season->delete();

        return redirect()->route('admin.seasons.index')
            ->with('success', 'Season deleted successfully');
    }

    /**
     * AJAX: Get teams by league
     */
    public function getTeamsByLeague($leagueId)
    {
        $teams = \App\Models\Team::where('league_id', $leagueId)
            ->select('id', 'name')
            ->get();

        return response()->json($teams);
    }
}
