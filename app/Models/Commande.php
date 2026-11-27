<?php

namespace App\Models;

use App\Enums\StatutCommande;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Commande extends Model
{
    protected $table = 'commandes';

    protected $fillable = [
        'table_restaurant_id',
        'nom_client',
        'prenom_client',
        'code_suivi',
        'statut',
        'serveur_id',
        'cuisinier_id',
        'transmise_at',
        'motif_refus',
        'total',
    ];

    protected function casts(): array
    {
        return [
            'statut' => StatutCommande::class,
            'transmise_at' => 'datetime',
            'total' => 'integer',
        ];
    }

    public function tableRestaurant(): BelongsTo
    {
        return $this->belongsTo(TableRestaurant::class, 'table_restaurant_id');
    }

    public function serveur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'serveur_id');
    }

    public function cuisinier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cuisinier_id');
    }

    public function lignes(): HasMany
    {
        return $this->hasMany(CommandeLigne::class, 'commande_id');
    }

    public function historiqueStatuts(): HasMany
    {
        return $this->hasMany(HistoriqueStatut::class, 'commande_id');
    }

    public function paiements(): HasMany
    {
        return $this->hasMany(Paiement::class, 'commande_id');
    }

    public function ticket(): HasOne
    {
        return $this->hasOne(Ticket::class, 'commande_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'commande_id');
    }
}