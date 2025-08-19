@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>{{ $player->name }}</h1>
            <div>
                <a href="{{ route('players.edit', [$team->id, $player->id]) }}" class="btn btn-warning">Modifier</a>
                <a href="{{ route('teams.players.index', $team->id) }}" class="btn btn-secondary">Retour à la liste</a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                @if($player->photo)
                    <img src="{{ asset('storage/'.$player->photo) }}" class="img-fluid rounded" alt="{{ $player->name }}">
                @else
                    <div class="text-center py-5 bg-light rounded">
                        <span class="text-muted">Aucune photo</span>
                    </div>
                @endif
            </div>
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Informations du joueur</h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item"><strong>Équipe:</strong> {{ $team->name }}</li>
                            <li class="list-group-item"><strong>Âge:</strong> {{ $player->age }} ans</li>
                            <li class="list-group-item"><strong>Nationalité:</strong> {{ $player->nationality }}</li>
                            <li class="list-group-item"><strong>Poste:</strong> {{ $player->position }}</li>
                            <li class="list-group-item"><strong>Numéro:</strong> {{ $player->jersey_number }}</li>
                            <li class="list-group-item"><strong>Salaire:</strong> {{ number_format($player->salary, 0, ',', ' ') }} €/an</li>
                            <li class="list-group-item"><strong>Taille/Poids:</strong> {{ $player->height }} cm / {{ $player->weight }} kg</li>
                            <li class="list-group-item"><strong>Vitesse:</strong> {{ $player->speed }}/100</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection