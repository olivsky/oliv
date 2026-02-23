@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Modifier la Réparation</h1>
    <form action="{{ route('reparations.update', $reparation->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Véhicule</label>
            <select name="vehicule_id" class="form-control" required>
                @foreach($vehicules as $vehicule)
                    <option value="{{ $vehicule->id }}" {{ $vehicule->id == $reparation->vehicule_id ? 'selected' : '' }}>
                        {{ $vehicule->immatriculation }} - {{ $vehicule->marque }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Technicien</label>
            <select name="technicien_id" class="form-control">
                <option value="">-- Aucun --</option>
                @foreach($techniciens as $tech)
                    <option value="{{ $tech->id }}" {{ $tech->id == $reparation->technicien_id ? 'selected' : '' }}>
                        {{ $tech->nom }} {{ $tech->prenom }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Date</label>
            <input type="date" name="date" class="form-control" value="{{ $reparation->date }}" required>
        </div>
        <div class="form-group">
            <label>Objet de la réparation</label>
            <textarea name="objet_reparation" class="form-control" required>{{ $reparation->objet_reparation }}</textarea>
        </div>
        <button type="submit" class="btn btn-success">Mettre à jour</button>
    </form>
</div>
@endsection
