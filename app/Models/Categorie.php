<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categorie extends Model
{
    protected $table = 'categories';

    protected $fillable = [
        'nom',
        'ordre_affichage',
    ];

    protected function casts(): array
    {
        return [
            'ordre_affichage' => 'integer',
        ];
    }

    public function plats(): HasMany
    {
        return $this->hasMany(Plat::class, 'categorie_id');
    }
}