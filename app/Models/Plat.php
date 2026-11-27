<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plat extends Model
{
    protected $table = 'plats';

    protected $fillable = [
        'categorie_id',
        'nom',
        'description',
        'prix',
        'photo',
        'disponible',
    ];

    protected function casts(): array
    {
        return [
            'prix' => 'integer',
            'disponible' => 'boolean',
        ];
    }

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class, 'categorie_id');
    }

    public function allergenes(): BelongsToMany
    {
        return $this->belongsToMany(Allergene::class, 'allergene_plat', 'plat_id', 'allergene_id');
    }

    public function recettes(): HasMany
    {
        return $this->hasMany(Recette::class, 'plat_id');
    }

    public function ingredients(): BelongsToMany
    {
        return $this->belongsToMany(Ingredient::class, 'recettes', 'plat_id', 'ingredient_id')
            ->withPivot('quantite_utilisee')
            ->withTimestamps();
    }

    public function commandeLignes(): HasMany
    {
        return $this->hasMany(CommandeLigne::class, 'plat_id');
    }
}