<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImageBien extends Model
{
    protected $primaryKey = 'idimage';
    public $incrementing = false;
    protected $keyType = 'string';

      protected $fillable = [
        'idimage',
        'url',
        'bienId'
    ];

    public function bien()
    {
        return $this->belongsTo(Biens::class, 'bienId');
    }

}
