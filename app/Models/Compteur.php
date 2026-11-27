<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Compteur extends Model
{
    public $timestamps = false;

    protected $table = 'compteurs';

    protected $fillable = [
        'cle',
        'valeur',
    ];

    protected function casts(): array
    {
        return [
            'valeur' => 'integer',
        ];
    }
}