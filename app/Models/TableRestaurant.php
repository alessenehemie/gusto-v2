<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class TableRestaurant extends Model
{
    protected $table = 'tables_restaurant';

    protected $fillable = [
        'restaurant_id',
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

    protected static function booted(): void
    {
        static::creating(function (TableRestaurant $table): void {
            if (empty($table->jeton_qr)) {
                $table->jeton_qr = 'table-' . Str::lower(Str::random(10));
            }
        });
    }

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class, 'restaurant_id');
    }

    public function commandes(): HasMany
    {
        return $this->hasMany(Commande::class, 'table_restaurant_id');
    }

    public function urlMenu(): string
    {
        return route('client.menu.table', ['jeton' => $this->jeton_qr]);
    }

    public function regenererJetonQr(): string
    {
        $this->jeton_qr = 'table-' . Str::lower(Str::random(10));
        $this->save();

        return $this->jeton_qr;
    }
}