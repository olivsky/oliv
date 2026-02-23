<?php

namespace App\Http\Controllers;

use App\Models\Techniciens;
use Illuminate\Http\Request;

class TechniciensController extends Controller
{
    public function index()
{
    $techniciens = Techniciens::all();
    return view('Techniciens.index', compact('techniciens'));
}

public function store(Request $request)
{
    $request->validate([
        'nom' => 'required|string',
        'prenom' => 'required|string',
        'specialite' => 'nullable|string',
    ]);

    Techniciens::create($request->all());
    return redirect()->route('techniciens.index');
}

}
