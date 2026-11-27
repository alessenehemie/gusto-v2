<?php

namespace App\Models;

use App\Enums\StatutCommande;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistoriqueStatut extends Model
{
    public const UPDATED_AT = null;

    protected $table = 'historique_statuts';

    protected $fillable = [
        'commande_id',
        'statut',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'statut' => StatutCommande::class,
            'created_at' => 'datetime',
        ];
    }

    public function commande(): BelongsTo
    {
        return $this->belongsTo(Commande::class, 'commande_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}