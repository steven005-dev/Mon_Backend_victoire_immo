<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RendezVous extends Model
{
    protected $table = 'rendez_vous';

    protected $primaryKey = 'idrdv';
    public $incrementing = false;
    protected $keyType = 'string';

     protected $fillable = [
        'idrdv',
        'dateRdv',
        'statut',
        'motif',
        'bienId',
        'utilisateurId'
    ];

     protected $casts = [
        'dateRdv' => 'datetime',
    ];

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'utilisateurId');
    }

    public function bien()
    {
        return $this->belongsTo(Biens::class, 'bienId');
    }
}
