<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Techniciens extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'prenom',
        'specialite',
    ];

    // Relation : un technicien peut réaliser plusieurs réparations
    public function reparations()
    {
        return $this->hasMany(Reparations::class);
    }
}
