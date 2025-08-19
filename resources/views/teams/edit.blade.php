@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Modifier l'équipe: {{ $team->name }}</h1>
        
        <form action="{{ route('teams.update', $team->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="logo" class="form-label">Logo de l'équipe</label>
                <input type="file" class="form-control" id="logo" name="logo">
                @if($team->logo)
                    <div class="mt-2">
                        <img src="{{ asset('storage/'.$team->logo) }}" width="100" class="img-thumbnail">
                        <small>Logo actuel</small>
                    </div>
                @endif
            </div>
            
            <div class="mb-3">
                <label for="name" class="form-label">Nom de l'équipe</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ $team->name }}" required>
            </div>
            
            <div class="mb-3">
                <label for="city" class="form-label">Ville</label>
                <input type="text" class="form-control" id="city" name="city" value="{{ $team->city }}" required>
            </div>
            
            <div class="mb-3">
                <label for="coach" class="form-label">Entraîneur</label>
                <input type="text" class="form-control" id="coach" name="coach" value="{{ $team->coach }}" required>
            </div>
            
            <div class="mb-3">
                <label for="stadium" class="form-label">Stade</label>
                <input type="text" class="form-control" id="stadium" name="stadium" value="{{ $team->stadium }}" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Mettre à jour</button>
            <a href="{{ route('teams.index') }}" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
@endsection