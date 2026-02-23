<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicules extends Model
{
    use HasFactory;

    // Colonnes autorisées pour l'insertion/mise à jour
    protected $fillable = [
        'immatriculation',
        'marque',
        'modele',
        'couleur',
        'annee',
        'kilometrage',
        'carrosserie',
        'energie',
        'boite',
    ];

    // Relation : un véhicule peut avoir plusieurs réparations
    public function reparations()
    {
        return $this->hasMany(Reparations::class);
    }
}
