@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Créer une nouvelle équipe</h1>
        
        <form action="{{ route('teams.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="mb-3">
                <label for="logo" class="form-label">Logo de l'équipe</label>
                <input type="file" class="form-control" id="logo" name="logo">
            </div>
            
            <div class="mb-3">
                <label for="name" class="form-label">Nom de l'équipe</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            
            <div class="mb-3">
                <label for="city" class="form-label">Ville</label>
                <input type="text" class="form-control" id="city" name="city" required>
            </div>
            
            <div class="mb-3">
                <label for="coach" class="form-label">Entraîneur</label>
                <input type="text" class="form-control" id="coach" name="coach" required>
            </div>
            
            <div class="mb-3">
                <label for="stadium" class="form-label">Stade</label>
                <input type="text" class="form-control" id="stadium" name="stadium" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Créer l'équipe</button>
            <a href="{{ route('teams.index') }}" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
@endsection