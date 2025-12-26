<?php

namespace App\Http\Controllers;

use App\Models\MatchGame;
use App\Models\MatchGameEvent;
use App\Models\Player;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MatchGameEventController extends Controller
{
    public function store(Request $request, $matchId)
    {
        $request->validate([
            'type' => 'required',
            'minute' => 'required|integer|min:0|max:120',
            'team_id' => 'nullable|exists:teams,id',
            'player_id' => 'nullable|exists:players,id',
            'assist_player_id' => 'nullable|exists:players,id',
            'extra_minute' => 'nullable|integer|min:0|max:15',
        ]);

        DB::transaction(function () use ($request, $matchId) {
            $event = MatchGameEvent::create([
                'match_id' => $matchId,
                'type' => $request->type,
                'minute' => $request->minute,
                'extra_minute' => $request->extra_minute,
                'team_id' => $request->team_id,
                'player_id' => $request->player_id,
                'assist_player_id' => $request->assist_player_id,
            ]);

            // Update player and match stats
            $match = MatchGame::findOrFail($matchId);
            if ($request->player_id) {
                $player = Player::find($request->player_id);
                switch ($request->type) {
                    case 'goal':
                        $player->goals = ($player->goals ?? 0) + 1;
                        $match->home_team_score += ($request->team_id == $match->home_team_id) ? 1 : 0;
                        $match->away_team_score += ($request->team_id == $match->away_team_id) ? 1 : 0;
                        break;
                    case 'own_goal':
                        $player->goals = ($player->goals ?? 0) + 1;
                        $match->home_team_score += ($request->team_id == $match->away_team_id) ? 1 : 0;
                        $match->away_team_score += ($request->team_id == $match->home_team_id) ? 1 : 0;
                        break;
                    case 'assist':
                        $player->assists = ($player->assists ?? 0) + 1;
                        break;
                    case 'yellow_card':
                        $player->yellow_cards = ($player->yellow_cards ?? 0) + 1;
                        break;
                    case 'red_card':
                        $player->red_cards = ($player->red_cards ?? 0) + 1;
                        break;
                    case 'tackle':
                        $player->tackles = ($player->tackles ?? 0) + 1;
                        break;
                    case 'pass':
                        $player->passes = ($player->passes ?? 0) + 1;
                        break;
                }
                $player->save();
            }
            // Assist player
            if ($request->assist_player_id) {
                $assistPlayer = Player::find($request->assist_player_id);
                $assistPlayer->assists = ($assistPlayer->assists ?? 0) + 1;
                $assistPlayer->save();
            }
            $match->save();
        });
        return redirect()->back()->with('success', 'Event recorded and stats updated!');
    }

    public function destroy($matchId, $eventId)
    {
        $event = MatchGameEvent::findOrFail($eventId);
        $match = $event->match;
        // Reverse player and match stats
        if ($event->player_id) {
            $player = $event->player;
            switch ($event->type) {
                case 'goal':
                    $player->goals = max(0, ($player->goals ?? 0) - 1);
                    $match->home_team_score -= ($event->team_id == $match->home_team_id) ? 1 : 0;
                    $match->away_team_score -= ($event->team_id == $match->away_team_id) ? 1 : 0;
                    break;
                case 'own_goal':
                    $player->goals = max(0, ($player->goals ?? 0) - 1);
                    $match->home_team_score -= ($event->team_id == $match->away_team_id) ? 1 : 0;
                    $match->away_team_score -= ($event->team_id == $match->home_team_id) ? 1 : 0;
                    break;
                case 'assist':
                    $player->assists = max(0, ($player->assists ?? 0) - 1);
                    break;
                case 'yellow_card':
                    $player->yellow_cards = max(0, ($player->yellow_cards ?? 0) - 1);
                    break;
                case 'red_card':
                    $player->red_cards = max(0, ($player->red_cards ?? 0) - 1);
                    break;
                case 'tackle':
                    $player->tackles = max(0, ($player->tackles ?? 0) - 1);
                    break;
                case 'pass':
                    $player->passes = max(0, ($player->passes ?? 0) - 1);
                    break;
            }
            $player->save();
        }
        // Reverse assist stat
        if ($event->assist_player_id) {
            $assistPlayer = $event->assistPlayer;
            $assistPlayer->assists = max(0, ($assistPlayer->assists ?? 0) - 1);
            $assistPlayer->save();
        }
        $match->save();
        $event->delete();
        return redirect()->back()->with('success', 'Event deleted and stats reversed!');
    }
}
