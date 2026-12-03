<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Compteur extends Model
{
    public $timestamps = false;

    protected $table = 'compteurs';

    protected $fillable = [
        'restaurant_id',
        'cle',
        'valeur',
    ];

    protected function casts(): array
    {
        return [
            'restaurant_id' => 'integer',
            'valeur' => 'integer',
        ];
    }

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class, 'restaurant_id');
    }
}