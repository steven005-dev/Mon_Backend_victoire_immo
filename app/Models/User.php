<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $primaryKey = 'idutilisateur';
    public $incrementing = false;
    protected $keyType = 'string';
public const ROLE_CLIENT = 'client';
public const ROLE_ADMIN = 'admin';
// fillable fields
    protected $fillable = [
    'idutilisateur',
    'nom',
    'prenom',
    'email',
    'telephone',
    'password',
    'role',
    'lieuResidence',
    'dateCreation'
    ];

// relations
public function favoris()
{
    return $this->hasMany(Favori::class, 'utilisateurId');
}

public function notifications()
{
    return $this->hasMany(Notification::class, 'utilisateurId');
}

public function publications()
{
    return $this->hasMany(Publication::class, 'utilisateurId');
}

public function demandes()
{
    return $this->hasMany(Interet::class, 'utilisateurId');
}

public function rendezvous()
{
    return $this->hasMany(RendezVous::class, 'utilisateurId');
}
// role checkers
public function isAdmin()
{
    return $this->role === self::ROLE_ADMIN;
}

public function isClient()
{
    return $this->role === self::ROLE_CLIENT;
}

//jWT methods
public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'dateCreation' => 'datetime',
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
