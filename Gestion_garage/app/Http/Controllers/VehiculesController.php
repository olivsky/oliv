<?php

namespace App\Http\Controllers;

use App\Models\Vehicule;
use App\Models\Vehicules;
use Illuminate\Http\Request;

class VehiculeController extends Controller
{
    // Liste des véhicules
    public function index()
    {
        $vehicules = Vehicules::all();
        return view('vehicules.index', compact('vehicules'));
    }

    // Formulaire de création
    public function create()
    {
        return view('vehicules.create');
    }

    // Enregistrement
    public function store(Request $request)
    {
        $request->validate([
            'immatriculation' => 'required|unique:vehicules',
            'marque' => 'required|string',
            'modele' => 'required|string',
        ]);

        Vehicules::create($request->all());
        return redirect()->route('vehicules.index')->with('success', 'Véhicule ajouté avec succès');
    }

    // Afficher un véhicule
    public function show( $vehicule)
    {
        return view('vehicules.show', compact('vehicule'));
    }

    // Formulaire d’édition
    public function edit(Vehicules $vehicule)
    {
        return view('vehicules.edit', compact('vehicule'));
    }

    // Mise à jour
    public function update(Request $request, Vehicules $vehicule)
    {
        $request->validate([
            'immatriculation' => 'required|unique:vehicules,immatriculation,' . $vehicule->id,
            'marque' => 'required|string',
            'modele' => 'required|string',
        ]);

        $vehicule->update($request->all());
        return redirect()->route('vehicules.index')->with('success', 'Véhicule mis à jour');
    }

    // Suppression
    public function destroy(Vehicules $vehicule)
    {
        $vehicule->delete();
        return redirect()->route('vehicules.index')->with('success', 'Véhicule supprimé');
    }
}