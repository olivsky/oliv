@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Liste des Réparations</h1>
    <a href="{{ route('reparations.create') }}" class="btn btn-primary mb-3">Nouvelle réparation</a>

    <table class="table table-hover">
        <thead>
            <tr>
                <th>Véhicule</th>
                <th>Technicien</th>
                <th>Date</th>
                <th>Objet</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reparations as $rep)
            <tr>
                <td>{{ $rep->vehicule->immatriculation }}</td>
                <td>{{ $rep->technicien ? $rep->technicien->nom : 'Non assigné' }}</td>
                <td>{{ $rep->date }}</td>
                <td>{{ $rep->objet_reparation }}</td>
                <td>
                    <a href="{{ route('reparations.edit', $rep->id) }}" class="btn btn-warning">Modifier</a>
                    <form action="{{ route('reparations.destroy', $rep->id) }}" method="POST" style="display:inline;">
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
