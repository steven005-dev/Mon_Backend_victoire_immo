<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\TypeBiens;
class Biens extends Model
{
    protected $primaryKey = 'idbien';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'idbien',
        'titre',
        'description',
        'prix',
        'superficie',
        'type',
        'statut',
        'ville',
        'commune',
        'quartier',
        'disponible',
        'latitude',
        'longitude'
    ];

    protected $casts = [
        'prix' => 'float',
        'superficie' => 'float',
        'type' => TypeBiens::class,
        'disponible' => 'boolean',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

      // 🔗 Relations
    public function images()
    {
        return $this->hasMany(ImageBien::class, 'bienId');
    }

    public function favoris()
    {
        return $this->hasMany(Favori::class, 'bienId');
    }

    public function rendezvous()
    {
        return $this->hasMany(RendezVous::class, 'bienId');
    }

    public function demandes()
    {
        return $this->hasMany(Interet::class, 'bienId');
    }
}
