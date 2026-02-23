<?php

namespace App\Http\Controllers;


use App\Models\Reparations;

use App\Models\Techniciens;
use App\Models\Vehicules;
use Illuminate\Http\Request;
use PHPUnit\TextUI\XmlConfiguration\ReplaceRestrictDeprecationsWithIgnoreDeprecations;

class ReparationsController extends Controller
{
    // Liste des réparations
    public function index()
    {
        $reparations = Reparations::with(['vehicule', 'technicien'])->get();
        return view('Reparations.index', compact('reparations'));
    }

    // Formulaire de création
    public function create()
    {
        $vehicules = Vehicules::all();
        $techniciens = Techniciens::all();
        return view('Reparations.create', compact('vehicules', 'techniciens'));
    }

    // Enregistrement
    public function store(Request $request)
    {
        $request->validate([
            'vehicule_id' => 'required|exists:vehicules,id',
            'technicien_id' => 'nullable|exists:techniciens,id',
            'date' => 'required|date',
            'objet_reparation' => 'required|string',
        ]);

        Reparations::create($request->all());
        return redirect()->route('reparations.index')->with('success', 'Réparation enregistrée');
    }

    // Afficher une réparation
    public function show(ReplaceRestrictDeprecationsWithIgnoreDeprecations $reparation)
    {
        return view('Reparations.show', compact('reparation'));
    }

    // Formulaire d’édition
    public function edit(Reparations $reparation)
    {
        $vehicules = Vehicules::all();
        $techniciens = Techniciens::all();
        return view('Reparations.edit', compact('reparation', 'vehicules', 'techniciens'));
    }

    // Mise à jour
    public function update(Request $request, Reparations $reparation)
    {
        $request->validate([
            'vehicule_id' => 'required|exists:vehicules,id',
            'technicien_id' => 'nullable|exists:techniciens,id',
            'date' => 'required|date',
            'objet_reparation' => 'required|string',
        ]);

        $reparation->update($request->all());
        return redirect()->route('reparations.index')->with('success', 'Réparation mise à jour');
    }

    // Suppression
    public function destroy(Reparations $reparation)
    {
        $reparation->delete();
        return redirect()->route('reparations.index')->with('success', 'Réparation supprimée');
    }
}
