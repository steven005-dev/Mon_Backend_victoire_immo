<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favori extends Model
{
    protected $primaryKey = 'idfavoris';
    public $incrementing = false;
    protected $keyType = 'string';

     protected $fillable = [
        'idfavoris',
        'utilisateurId',
        'bienId',
        'dateAjout'
    ];

     protected $casts = [
        'dateAjout' => 'datetime',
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
