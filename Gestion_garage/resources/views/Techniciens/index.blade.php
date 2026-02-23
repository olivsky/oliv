@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Liste des Techniciens</h1>
    <a href="{{ route('techniciens.create') }}" class="btn btn-primary mb-3">Ajouter un technicien</a>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Spécialité</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($techniciens as $tech)
            <tr>
                <td>{{ $tech->nom }}</td>
                <td>{{ $tech->prenom }}</td>
                <td>{{ $tech->specialite }}</td>
                <td>
                    <a href="{{ route('techniciens.edit', $tech->id) }}" class="btn btn-warning">Modifier</a>
                    <form action="{{ route('techniciens.destroy', $tech->id) }}" method="POST" style="display:inline;">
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
