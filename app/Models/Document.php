<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'employe_id',
        'titre',
        'type',
        'fichier',
    ];

    public function employe()
    {
        return $this->belongsTo(Employe::class);
    }
}
