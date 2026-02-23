@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Détails de la Réparation</h1>
    <ul>
        <li><strong>Véhicule :</strong> {{ $reparation->vehicule->immatriculation }} - {{ $reparation->vehicule->marque }}</li>
        <li><strong>Technicien :</strong> {{ $reparation->technicien ? $reparation->technicien->nom : 'Non assigné' }}</li>
        <li><strong>Date :</strong> {{ $reparation->date }}</li>
        <li><strong>Durée main d’œuvre :</strong> {{ $reparation->duree_main_oeuvre ?? 'Non précisée' }} minutes</li>
        <li><strong>Objet :</strong> {{ $reparation->objet_reparation }}</li>
    </ul>
    <a href="{{ route('reparations.index') }}" class="btn btn-secondary">Retour</a>
</div>
@endsection
