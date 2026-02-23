@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Modifier le Véhicule</h1>
    <form action="{{ route('vehicules.update', $vehicule->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Immatriculation</label>
            <input type="text" name="immatriculation" class="form-control" value="{{ $vehicule->immatriculation }}" required>
        </div>
        <div class="form-group">
            <label>Marque</label>
            <input type="text" name="marque" class="form-control" value="{{ $vehicule->marque }}" required>
        </div>
        <div class="form-group">
            <label>Modèle</label>
            <input type="text" name="modele" class="form-control" value="{{ $vehicule->modele }}" required>
        </div>
        <button type="submit" class="btn btn-success">Mettre à jour</button>
    </form>
</div>
@endsection
