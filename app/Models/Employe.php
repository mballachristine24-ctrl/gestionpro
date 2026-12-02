<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employe extends Model
{
    use HasFactory;

    protected $fillable = [
    'user_id',
    'matricule',
    'nom',
    'prenom',
    'email',
    'telephone',
    'poste',
    'departement',
    'date_embauche',
    'photo',
    'solde_conges',
];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function contrats()
    {
        return $this->hasMany(Contrat::class);
    }

    public function conges()
    {
        return $this->hasMany(Conge::class);
    }

    public function paies()
    {
        return $this->hasMany(Paie::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }
        public function presences()
    {
        return $this->hasMany(Presence::class);
    }

}
