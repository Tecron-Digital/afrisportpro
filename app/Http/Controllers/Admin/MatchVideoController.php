<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MatchVideo;
use App\Models\MatchGame;
use Illuminate\Http\Request;

class MatchVideoController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    /**
     * Show list of match videos
     */
    public function index()
    {
        $videos = MatchVideo::with('match')->latest()->paginate(20);
        return view('admin.match-videos.index', compact('videos'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        $matches = MatchGame::with('homeTeam', 'awayTeam')->latest()->get();
        return view('admin.match-videos.create', compact('matches'));
    }

 /**
 * Store new video
 */
public function store(Request $request)
{
    $request->validate([
        'match_id' => 'required|exists:match_games,id',
        'type' => 'required|in:live,highlight',
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'youtube_url' => 'required|url',
        'status' => 'required|in:coming_soon,available,archived',
        'is_premium' => 'nullable|boolean',
    ]);

    // Extract video ID from URL
    parse_str(parse_url($request->youtube_url, PHP_URL_QUERY), $params);
    $videoId = $params['v'] ?? null;

    if (!$videoId) {
        return back()->withErrors(['youtube_url' => 'Invalid YouTube URL'])->withInput();
    }

    MatchVideo::create([
        'match_id' => $request->match_id,
        'type' => $request->type,
        'title' => $request->title,
        'description' => $request->description,
        'youtube_url' => $request->youtube_url,
        'youtube_video_id' => $videoId,
        'status' => $request->status,
        'is_premium' => $request->boolean('is_premium', true),
        'published_at' => now(),
    ]);

    return redirect()->back()->with('success', 'Video added successfully.');
}
    /**
     * Show edit form
     */
    public function edit(MatchVideo $matchVideo)
    {
        $matches = MatchGame::with('homeTeam', 'awayTeam')->latest()->get();
        return view('admin.match-videos.edit', compact('matchVideo', 'matches'));
    }

 /**
 * Update video
 */
public function update(Request $request, MatchVideo $matchVideo)
{
    $request->validate([
        'match_id' => 'required|exists:match_games,id',
        'type' => 'required|in:live,highlight',
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'youtube_url' => 'required|url',
        'status' => 'required|in:coming_soon,available,archived',
        'is_premium' => 'nullable|boolean',
        'published_at' => 'nullable|date',
    ]);

    // Extract video ID from URL
    parse_str(parse_url($request->youtube_url, PHP_URL_QUERY), $params);
    $videoId = $params['v'] ?? null;

    if (!$videoId) {
        return back()->withErrors(['youtube_url' => 'Invalid YouTube URL'])->withInput();
    }

    $matchVideo->update([
        'match_id' => $request->match_id,
        'type' => $request->type,
        'title' => $request->title,
        'description' => $request->description,
        'youtube_url' => $request->youtube_url,
        'youtube_video_id' => $videoId,
        'status' => $request->status,
        'is_premium' => $request->boolean('is_premium', true),
        'published_at' => $request->published_at ? now() : $matchVideo->published_at,
    ]);

    return redirect()->back()->with('success', 'Video updated successfully.');
}


    /**
     * Delete video
     */
    public function destroy(MatchVideo $matchVideo)
    {
        $matchVideo->delete();
        return redirect()->route('admin.match-videos.index')->with('success', 'Video deleted successfully.');
    }
}
