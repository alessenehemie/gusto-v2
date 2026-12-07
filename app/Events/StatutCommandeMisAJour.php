<?php

namespace App\Events;

use App\Models\Commande;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class StatutCommandeMisAJour implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Commande $commande) {}

    public function broadcastOn(): array
    {
        return [
            new Channel('commandes.' . $this->commande->code_suivi),
            new Channel('cuisine.commandes'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'StatutCommandeMisAJour';
    }

    public function broadcastWith(): array
    {
        $statut = $this->commande->statut;

        $statutValeur = $statut instanceof \BackedEnum
            ? $statut->value
            : (string) ($statut ?? '');

        $label = is_object($statut) && method_exists($statut, 'label')
            ? $statut->label()
            : $statutValeur;

        return [
            'id' => $this->commande->id,
            'code_suivi' => $this->commande->code_suivi,
            'statut' => $statutValeur,
            'label' => $label,
            'motif_refus' => $this->commande->motif_refus,
        ];
    }
}