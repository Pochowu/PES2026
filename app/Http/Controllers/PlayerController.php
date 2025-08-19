<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;

use App\Models\Player;
use App\Models\Team;
use Illuminate\Http\Request;

class PlayerController extends Controller
{
    public function index(Team $team)
    {
        $players = $team->players;
        return view('players.index', compact('team', 'players'));
    }

    public function create(Team $team)
    {
        return view('players.create', compact('team'));
    }

    public function store(Request $request, Team $team)
    {
        $request->validate([
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:16|max:50',
            'nationality' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'jersey_number' => 'required|integer|min:1|max:99',
            'salary' => 'required|numeric|min:0',
            'weight' => 'required|numeric|min:40|max:150',
            'height' => 'required|numeric|min:150|max:220',
            'speed' => 'required|integer|min:0|max:100',
        ]);

        $data = $request->all();
        $data['team_id'] = $team->id;

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('player_photos', 'public');
            $data['photo'] = $path;
        }

        Player::create($data);

        // Mettre à jour le compteur de joueurs
        $team->increment('player_count');

        return redirect()->route('teams.players.index', $team->id)
            ->with('success', 'Joueur ajouté avec succès.');
    }

    public function show(Team $team, Player $player)
    {
        return view('players.show', compact('team', 'player'));
    }

    public function edit(Team $team, Player $player)
    {
        return view('players.edit', compact('team', 'player'));
    }

    public function update(Request $request, Team $team, Player $player)
    {
        $request->validate([
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:16|max:50',
            'nationality' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'jersey_number' => 'required|integer|min:1|max:99',
            'salary' => 'required|numeric|min:0',
            'weight' => 'required|numeric|min:40|max:150',
            'height' => 'required|numeric|min:150|max:220',
            'speed' => 'required|integer|min:0|max:100',
        ]);

        $data = $request->all();

        if ($request->hasFile('photo')) {
            // Supprimer l'ancienne photo si nécessaire
            if ($player->photo) {
                Storage::disk('public')->delete($player->photo);
            }
            
            $path = $request->file('photo')->store('player_photos');
            $data['photo'] = $path;
        }

        $player->update($data);

        return redirect()->route('teams.players.index', $team->id)
            ->with('success', 'Joueur mis à jour avec succès.');
    }

    public function destroy(Team $team, Player $player)
    {
        // Supprimer la photo si nécessaire
        if ($player->photo) {
            Storage::disk('public')->delete($player->photo);
        }
        
        $player->delete();
        
        // Mettre à jour le compteur de joueurs
        $team->decrement('player_count');

        return redirect()->route('teams.players.index', $team->id)
            ->with('success', 'Joueur supprimé avec succès.');
    }
}