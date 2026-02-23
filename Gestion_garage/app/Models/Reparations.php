<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reparations extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicule_id',
        'technicien_id',
        'date',
        'duree_main_oeuvre',
        'objet_reparation',
    ];

    // Relation : une réparation appartient à un véhicule
    public function vehicule()
    {
        return $this->belongsTo(Vehicules::class);
    }

    // Relation : une réparation peut être faite par un technicien
    public function technicien()
    {
        return $this->belongsTo(Techniciens::class);
    }
}
