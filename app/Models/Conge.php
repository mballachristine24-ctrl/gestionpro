<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conge extends Model
{
       protected $fillable = [
        'employe_id',
        'type',
        'date_debut',
        'date_fin',
        'nombre_jours',
        'motif',
        'statut',
    ];


    public function employe()
    {
        return $this->belongsTo(Employe::class);
    }
}
