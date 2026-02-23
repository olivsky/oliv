@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Liste des Véhicules</h1>
    <a href="{{ route('vehicules.create') }}" class="btn btn-primary mb-3">Ajouter un véhicule</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Immatriculation</th>
                <th>Marque</th>
                <th>Modèle</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($vehicules as $vehicule)
            <tr>
                <td>{{ $vehicule->immatriculation }}</td>
                <td>{{ $vehicule->marque }}</td>
                <td>{{ $vehicule->modele }}</td>
                <td>
                    <a href="{{ route('vehicules.show', $vehicule->id) }}" class="btn btn-info">Voir</a>
                    <a href="{{ route('vehicules.edit', $vehicule->id) }}" class="btn btn-warning">Modifier</a>
                    <form action="{{ route('vehicules.destroy', $vehicule->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
