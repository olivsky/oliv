@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Détails du Technicien</h1>
    <ul>
        <li><strong>Nom :</strong> {{ $technicien->nom }}</li>
        <li><strong>Prénom :</strong> {{ $technicien->prenom }}</li>
        <li><strong>Spécialité :</strong> {{ $technicien->specialite ?? 'Non spécifiée' }}</li>
    </ul>
    <a href="{{ route('techniciens.index') }}" class="btn btn-secondary">Retour</a>
</div>
@endsection
