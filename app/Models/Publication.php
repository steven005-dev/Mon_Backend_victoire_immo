<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Publication extends Model
{
     protected $primaryKey = 'idpublication';
    public $incrementing = false;
    protected $keyType = 'string';

     protected $fillable = [
        'idpublication',
        'titre',
        'description',
        'rubrique',
        'datePublication',
        'image',
        'utilisateurId'
    ];

    protected $casts = [
        'datePublication' => 'datetime',
    ];

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'utilisateurId');
    }
}
