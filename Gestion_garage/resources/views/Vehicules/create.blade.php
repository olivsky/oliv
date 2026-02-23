@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Ajouter un Véhicule</h1>
    <form action="{{ route('vehicules.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Immatriculation</label>
            <input type="text" name="immatriculation" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Marque</label>
            <input type="text" name="marque" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Modèle</label>
            <input type="text" name="modele" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Enregistrer</button>
    </form>
</div>
@endsection
