<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Recette extends Model
{
    protected $table = 'recettes';

    protected $fillable = [
        'plat_id',
        'ingredient_id',
        'quantite_utilisee',
    ];

    protected function casts(): array
    {
        return [
            'quantite_utilisee' => 'decimal:3',
        ];
    }

    public function plat(): BelongsTo
    {
        return $this->belongsTo(Plat::class, 'plat_id');
    }

    public function ingredient(): BelongsTo
    {
        return $this->belongsTo(Ingredient::class, 'ingredient_id');
    }
}