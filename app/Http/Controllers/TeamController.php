<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;
use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::all();
        return view('teams.index', compact('teams'));
    }

    public function create()
    {
        return view('teams.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'coach' => 'required|string|max:255',
            'stadium' => 'required|string|max:255',
        ]);

        $data = $request->all();

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('team_logos', 'public');
            $data['logo'] = $path;
        }

        Team::create($data);

        return redirect()->route('teams.index')->with('success', 'Équipe créée avec succès.');
    }

    public function show(Team $team)
    {
        return view('teams.show', compact('team'));
    }

    public function edit(Team $team)
    {
        return view('teams.edit', compact('team'));
    }

    public function update(Request $request, Team $team)
    {
        $request->validate([
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'coach' => 'required|string|max:255',
            'stadium' => 'required|string|max:255',
        ]);

        $data = $request->all();

        if ($request->hasFile('logo')) {
            // Supprimer l'ancien logo si nécessaire
            if ($team->logo) {
                Storage::disk('public')->delete($team->logo);
            }
            
            $path = $request->file('logo')->store('team_logos', 'public');
            $data['logo'] = $path;
        }

        $team->update($data);

        return redirect()->route('teams.index')->with('success', 'Équipe mise à jour avec succès.');
    }

    public function destroy(Team $team)
    {
        // Supprimer le logo si nécessaire
        if ($team->logo) {
            Storage::disk('public')->delete($team->logo);
        }
        
        $team->delete();
        return redirect()->route('teams.index')->with('success', 'Équipe supprimée avec succès.');
    }
}