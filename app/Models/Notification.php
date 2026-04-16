<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\TypeNotification;
class Notification extends Model
{
    protected $primaryKey = 'idnotification';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'idnotification',
        'titre',
        'message',
        'type',
        'lu',
        'dateCreation',
        'utilisateurId'
    ];

     protected $casts = [
        'lu' => 'boolean',
        'type' => TypeNotification::class,
        'dateCreation' => 'datetime',
    ];

     public function utilisateur()
    {
        return $this->belongsTo(User::class, 'utilisateurId');
    }
}
