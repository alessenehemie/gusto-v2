<?php

namespace App\Events;

use App\Models\Commande;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NouvelleCommandeCreee implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Commande $commande) {}

    public function broadcastOn(): Channel
    {
        return new Channel('serveur.commandes');
    }

    public function broadcastAs(): string
    {
        return 'NouvelleCommandeCreee';
    }

    /**
     * Données envoyées en temps réel au tableau de bord serveur.
     *
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        $commande = $this->commande->loadMissing('tableRestaurant');

        $statutValeur = $commande->statut instanceof \BackedEnum
            ? $commande->statut->value
            : (string) ($commande->statut ?? '');

        return [
            'id' => $commande->id,
            'code_suivi' => $commande->code_suivi,
            'numero' => $commande->numero ?? $commande->code_suivi ?? (string) $commande->id,
            'statut' => $statutValeur,
            'table_id' => $commande->table_restaurant_id ?? $commande->table_id ?? null,
            'table_nom' => $commande->tableRestaurant->nom
                ?? $commande->tableRestaurant->numero
                ?? null,
            'total' => $commande->total ?? null,
            'created_at' => $commande->created_at?->toIso8601String(),
        ];
    }
}