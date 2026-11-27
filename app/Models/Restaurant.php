<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Restaurant extends Model
{
    protected $table = 'restaurant';

    protected $fillable = [
        'nom',
        'adresse',
        'telephone',
        'email',
        'url_publique',
        'delai_inactivite_minutes',
    ];

    protected function casts(): array
    {
        return [
            'delai_inactivite_minutes' => 'integer',
        ];
    }
}