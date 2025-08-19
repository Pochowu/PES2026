@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>{{ $team->name }}</h1>
            <div>
                <a href="{{ route('teams.edit', $team->id) }}" class="btn btn-warning">Modifier</a>
                <a href="{{ route('teams.players.index', $team->id) }}" class="btn btn-primary">Voir les joueurs</a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                @if($team->logo)
                    <img src="{{ asset('storage/'.$team->logo) }}" class="img-fluid rounded" alt="{{ $team->name }}">
                @else
                    <div class="text-center py-5 bg-light rounded">
                        <span class="text-muted">Aucun logo</span>
                    </div>
                @endif
            </div>
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Informations de l'équipe</h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item"><strong>Ville:</strong> {{ $team->city }}</li>
                            <li class="list-group-item"><strong>Entraîneur:</strong> {{ $team->coach }}</li>
                            <li class="list-group-item"><strong>Stade:</strong> {{ $team->stadium }}</li>
                            <li class="list-group-item"><strong>Nombre de joueurs:</strong> {{ $team->player_count }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection