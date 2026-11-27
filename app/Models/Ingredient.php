<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ingredient extends Model
{
    protected $table = 'ingredients';

    protected $fillable = [
        'nom',
        'unite',
        'quantite_stock',
        'seuil_min',
        'date_peremption',
    ];

    protected function casts(): array
    {
        return [
            'quantite_stock' => 'decimal:3',
            'seuil_min' => 'decimal:3',
            'date_peremption' => 'date',
        ];
    }

    public function recettes(): HasMany
    {
        return $this->hasMany(Recette::class, 'ingredient_id');
    }

    public function plats(): BelongsToMany
    {
        return $this->belongsToMany(Plat::class, 'recettes', 'ingredient_id', 'plat_id')
            ->withPivot('quantite_utilisee')
            ->withTimestamps();
    }

    public function mouvements(): HasMany
    {
        return $this->hasMany(MouvementStock::class, 'ingredient_id');
    }
}