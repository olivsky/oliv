@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Ajouter un Technicien</h1>

    <form action="{{ route('techniciens.store') }}" method="POST">
        @csrf
        <div class="form-group mb-3">
            <label for="nom">Nom</label>
            <input type="text" name="nom" id="nom" class="form-control" required>
        </div>

        <div class="form-group mb-3">
            <label for="prenom">Prénom</label>
            <input type="text" name="prenom" id="prenom" class="form-control" required>
        </div>

        <div class="form-group mb-3">
            <label for="specialite">Spécialité</label>
            <input type="text" name="specialite" id="specialite" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">Enregistrer</button>
        <a href="{{ route('techniciens.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
