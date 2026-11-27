<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TableRestaurant extends Model
{
    protected $table = 'tables_restaurant';

    protected $fillable = [
        'numero',
        'capacite',
        'jeton_qr',
        'actif',
    ];

    protected function casts(): array
    {
        return [
            'capacite' => 'integer',
            'actif' => 'boolean',
        ];
    }

    public function commandes(): HasMany
    {
        return $this->hasMany(Commande::class, 'table_restaurant_id');
    }
}