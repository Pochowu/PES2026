@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Ajouter un joueur à {{ $team->name }}</h1>
        
        <form action="{{ route('players.store', $team->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="photo" class="form-label">Photo</label>
                        <input type="file" class="form-control" id="photo" name="photo">
                    </div>
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Nom complet</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="age" class="form-label">Âge</label>
                        <input type="number" class="form-control" id="age" name="age" min="16" max="50" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="nationality" class="form-label">Nationalité</label>
                        <input type="text" class="form-control" id="nationality" name="nationality" required>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="position" class="form-label">Poste</label>
                        <select class="form-select" id="position" name="position" required>
                            <option value="">Sélectionner un poste</option>
                            <option value="Gardien">Gardien</option>
                            <option value="Défenseur">Défenseur</option>
                            <option value="Milieu">Milieu</option>
                            <option value="Attaquant">Attaquant</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="jersey_number" class="form-label">Numéro de maillot</label>
                        <input type="number" class="form-control" id="jersey_number" name="jersey_number" min="1" max="99" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="salary" class="form-label">Salaire (€/an)</label>
                        <input type="number" class="form-control" id="salary" name="salary" min="0" step="1000" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="weight" class="form-label">Poids (kg)</label>
                            <input type="number" class="form-control" id="weight" name="weight" min="40" max="150" step="0.1" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="height" class="form-label">Taille (cm)</label>
                            <input type="number" class="form-control" id="height" name="height" min="150" max="220" step="0.1" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="speed" class="form-label">Vitesse (1-100)</label>
                        <input type="number" class="form-control" id="speed" name="speed" min="1" max="100" required>
                    </div>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">Ajouter le joueur</button>
            <a href="{{ route('teams.players.index', $team->id) }}" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
@endsection