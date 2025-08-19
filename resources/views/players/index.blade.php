@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Joueurs de {{ $team->name }}</h1>
        <div>
            <a href="{{ route('teams.index') }}" class="btn btn-secondary">Retour aux équipes</a>
            <a href="{{ route('players.create', $team->id) }}" class="btn btn-primary">Ajouter un joueur</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Photo</th>
                <th>Nom</th>
                <th>Poste</th>
                <th>Numéro</th>
                <th>Âge</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($players as $player)
            <tr>
                <td>
                    @if($player->photo)
                        <img src="{{ asset('storage/'.$player->photo) }}" alt="{{ $player->name }}" width="50" height="50" class="rounded-circle">
                    @else
                        <span class="text-muted">Aucune photo</span>
                    @endif
                </td>
                <td>{{ $player->name }}</td>
                <td>{{ $player->position }}</td>
                <td>{{ $player->jersey_number }}</td>
                <td>{{ $player->age }} ans</td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="{{ route('players.show', [$team->id, $player->id]) }}" class="btn btn-info btn-sm">Voir</a>
                        <a href="{{ route('players.edit', [$team->id, $player->id]) }}" class="btn btn-warning btn-sm">Modifier</a>
                        <form action="{{ route('players.destroy', [$team->id, $player->id]) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr?')">Supprimer</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection