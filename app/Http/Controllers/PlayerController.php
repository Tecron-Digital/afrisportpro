<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Player;
use App\Models\Team;
use Illuminate\Support\Facades\Storage;

class PlayerController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'age' => 'required|integer|min:16|max:50',
            'team_id' => 'required|exists:teams,id',
            'height' => 'nullable|integer',
            'weight' => 'nullable|integer',
            'preferred_foot' => 'nullable|string|max:20',
            'dob' => 'nullable|date',
            'country' => 'nullable|string|max:100',
            'number' => 'nullable|integer',
            'joined_at' => 'nullable|date',
            'contract_until' => 'nullable|date',
            'photo_url' => 'nullable|string|max:255',
            'appearances' => 'nullable|integer',
            'goals' => 'nullable|integer',
            'assists' => 'nullable|integer',
            'yellow_cards' => 'nullable|integer',
            'red_cards' => 'nullable|integer',
            'clean_sheets' => 'nullable|integer',
        ]);

        $player = new Player();
        $player->first_name = $validated['first_name'];
        $player->middle_name = $validated['middle_name'] ?? null;
        $player->last_name = $validated['last_name'];
        $player->position = $validated['position'];
        $player->age = $validated['age'];
        $player->team_id = $validated['team_id'];
        $player->height = $validated['height'] ?? null;
        $player->weight = $validated['weight'] ?? null;
        $player->preferred_foot = $validated['preferred_foot'] ?? null;
        $player->dob = $validated['dob'] ?? null;
        $player->country = $validated['country'] ?? null;
        $player->number = $validated['number'] ?? null;
        $player->joined_at = $validated['joined_at'] ?? null;
        $player->contract_until = $validated['contract_until'] ?? null;
        $player->photo_url = $validated['photo_url'] ?? null;
        $player->appearances = $validated['appearances'] ?? null;
        $player->goals = $validated['goals'] ?? null;
        $player->assists = $validated['assists'] ?? null;
        $player->yellow_cards = $validated['yellow_cards'] ?? null;
        $player->red_cards = $validated['red_cards'] ?? null;
        $player->clean_sheets = $validated['clean_sheets'] ?? null;

        // Handle file upload for player photo
        if ($request->hasFile('photo_file')) {
            $path = $request->file('photo_file')->store('players', 'public');
            $player->photo_url = $path;
        }

        $player->save();

        return redirect()->route('admin.players')->with('success', 'Player created successfully.');
    }

    public function update(Request $request, Player $player)
    {
        $validated = $request->validate([
            'first_name' => 'sometimes|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'sometimes|string|max:255',
            'position' => 'sometimes|string|max:255',
            'age' => 'sometimes|integer|min:16|max:50',
            'team_id' => 'sometimes|exists:teams,id',
            'height' => 'nullable|integer',
            'weight' => 'nullable|integer',
            'preferred_foot' => 'nullable|string|max:20',
            'dob' => 'nullable|date',
            'country' => 'nullable|string|max:100',
            'number' => 'nullable|integer',
            'joined_at' => 'nullable|date',
            'contract_until' => 'nullable|date',
            'photo_url' => 'nullable|string|max:255',
            'appearances' => 'nullable|integer',
            'goals' => 'nullable|integer',
            'assists' => 'nullable|integer',
            'yellow_cards' => 'nullable|integer',
            'red_cards' => 'nullable|integer',
            'clean_sheets' => 'nullable|integer',
            'photo_file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle file upload for player photo
        if ($request->hasFile('photo_file')) {
            // Delete old photo if exists and is a local file
            if ($player->photo_url && str_starts_with($player->photo_url, 'players/')) {
                \Storage::disk('public')->delete($player->photo_url);
            }
            $path = $request->file('photo_file')->store('players', 'public');
            $player->photo_url = $path;
        } elseif (isset($validated['photo_url'])) {
            // Only update photo_url if no file uploaded
            $player->photo_url = $validated['photo_url'];
        }

        // Update all other fields
        foreach ($validated as $key => $value) {
            if ($key !== 'photo_url' && $key !== 'photo_file') {
                $player->$key = $value;
            }
        }
        $player->save();

        return redirect()->route('admin.players')->with('success', 'Player updated successfully.');
    }

    public function delete(Player $player)
    {
        $player->delete();
        return redirect()->back()->with('success', 'Player deleted successfully.');
    }

    public function listPlayers()
    {
        $players = Player::all();
        return view('list.players', compact('players'));
    }

    public function singlePlayer($id)
    {
        $player = Player::findOrFail($id);
        return view('list.player', compact('player'));
    }

    public function show(Player $player)
    {
        $teams = Team::all(); // Fetch all teams
        return view('admin.players.show', compact('player', 'teams'));
    }

    public function create()
    {
        $teams = Team::all();
        return view('admin.players.create', compact('teams'));
    }
}
