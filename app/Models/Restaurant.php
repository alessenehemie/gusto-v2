<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    public function tables(): HasMany
    {
        return $this->hasMany(TableRestaurant::class, 'restaurant_id');
    }

    public function compteurs(): HasMany
    {
        return $this->hasMany(Compteur::class, 'restaurant_id');
    }
}