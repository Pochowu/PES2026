@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Liste des Équipes</h1>
        <a href="{{ route('teams.create') }}" class="btn btn-primary">Créer une équipe</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        @foreach($teams as $team)
        <div class="col-md-4 mb-4">
            <div class="card">
                @if($team->logo)
                <img src="{{ asset('storage/'.$team->logo) }}" class="card-img-top" alt="{{ $team->name }}" style="height: 200px; object-fit: contain;">
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $team->name }}</h5>
                    <p class="card-text">
                        Ville: {{ $team->city }}<br>
                        Coach: {{ $team->coach }}<br>
                        Stade: {{ $team->stadium }}<br>
                        Joueurs: {{ $team->player_count }}
                    </p>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('teams.show', $team->id) }}" class="btn btn-info btn-sm">Voir</a>
                        <a href="{{ route('teams.edit', $team->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                        <a href="{{ route('teams.players.index', $team->id) }}" class="btn btn-primary btn-sm">Joueurs</a>
                        <form action="{{ route('teams.destroy', $team->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr?')">Supprimer</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endsection