@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Nouvelle Réparation</h1>
    <form action="{{ route('reparations.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Véhicule</label>
            <select name="vehicule_id" class="form-control" required>
                @foreach($vehicules as $vehicule)
                    <option value="{{ $vehicule->id }}">{{ $vehicule->immatriculation }} - {{ $vehicule->marque }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Technicien</label>
            <select name="technicien_id" class="form-control">
                <option value="">-- Aucun --</option>
                @foreach($techniciens as $tech)
                    <option value="{{ $tech->id }}">{{ $tech->nom }} {{ $tech->prenom }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Date</label>
            <input type="date" name="date" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Objet de la réparation</label>
            <textarea name="objet_reparation" class="form-control" required></textarea>
        </div>
        <button type="submit" class="btn btn-success">Enregistrer</button>
    </form>
</div>
@endsection
