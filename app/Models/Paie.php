<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paie extends Model
{
    use HasFactory;

    protected $fillable = [
        'employe_id',
        'mois',
        'salaire_base',
        'primes',
        'retenues',
        'salaire_net',
        'statut',
        'date_paiement',
    ];

    public function employe()
    {
        return $this->belongsTo(Employe::class);
    }
}
