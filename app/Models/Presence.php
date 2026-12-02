<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Presence extends Model
{
    protected $fillable = [
        'employe_id',
        'date_presence',
        'heure_arrivee',
        'heure_depart',
        'statut', // present, retard, absent, conge
        'motif',
    ];

    public function employe()
    {
        return $this->belongsTo(Employe::class);
    }
}
