@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Modifier le Technicien</h1>
    <form action="{{ route('techniciens.update', $technicien->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control" value="{{ $technicien->nom }}" required>
        </div>
        <div class="form-group">
            <label>Prénom</label>
            <input type="text" name="prenom" class="form-control" value="{{ $technicien->prenom }}" required>
        </div>
        <div class="form-group">
            <label>Spécialité</label>
            <input type="text" name="specialite" class="form-control" value="{{ $technicien->specialite }}">
        </div>
        <button type="submit" class="btn btn-success">Mettre à jour</button>
    </form>
</div>
@endsection
