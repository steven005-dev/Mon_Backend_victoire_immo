<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Interet extends Model
{
    protected $primaryKey = 'idinteret';
    public $incrementing = false;
    protected $keyType = 'string';

     protected $fillable = [
        'idinteret',
        'utilisateurId',
        'bienId',
        'telephone',
        'date'
    ];

    protected $casts = [
        'date' => 'datetime',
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
