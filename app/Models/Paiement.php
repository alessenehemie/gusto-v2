<?php

namespace App\Models;

use App\Enums\MoyenPaiement;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Paiement extends Model
{
    protected $table = 'paiements';

    protected $fillable = [
        'commande_id',
        'moyen',
        'montant',
        'annule',
        'motif_annulation',
        'encaisse_par',
        'annule_par',
    ];

    protected function casts(): array
    {
        return [
            'moyen' => MoyenPaiement::class,
            'montant' => 'integer',
            'annule' => 'boolean',
        ];
    }

    public function commande(): BelongsTo
    {
        return $this->belongsTo(Commande::class, 'commande_id');
    }

    public function encaissePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'encaisse_par');
    }

    public function annulePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'annule_par');
    }
}