<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    // use HasApiTokens, HasFactory, Notifiable;
    use HasFactory, Notifiable;

    /**
     * Les colonnes autorisées pour l’insertion/mise à jour
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * Les colonnes cachées lors de la sérialisation (ex: JSON)
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Les colonnes qui doivent être castées automatiquement
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Exemple de relation : un utilisateur peut créer plusieurs véhicules
     */
    public function vehicules()
    {
        return $this->hasMany(Vehicules::class);
    }

    /**
     * Exemple de relation : un utilisateur peut enregistrer plusieurs réparations
     */
    public function reparations()
    {
        return $this->hasMany(Reparations::class);
    }
    public function isAdmin() { return $this->role === 'admin'; }
}
