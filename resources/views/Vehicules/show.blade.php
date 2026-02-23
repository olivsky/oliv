@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Détails du Véhicule</h1>
    <ul>
        <li><strong>Immatriculation :</strong> {{ $vehicule->immatriculation }}</li>
        <li><strong>Marque :</strong> {{ $vehicule->marque }}</li>
        <li><strong>Modèle :</strong> {{ $vehicule->modele }}</li>
        <li><strong>Couleur :</strong> {{ $vehicule->couleur }}</li>
        <li><strong>Année :</strong> {{ $vehicule->annee }}</li>
        <li><strong>Kilométrage :</strong> {{ $vehicule->kilometrage }}</li>
    </ul>
    <a href="{{ route('vehicules.index') }}" class="btn btn-secondary">Retour</a>
</div>
@endsection
