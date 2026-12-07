<?php

namespace App\Services;

use App\Models\Commande;
use App\Models\Notification;

class CommandeNotificationService
{
    public function notifierNouvelleCommandeCuisine(Commande $commande, ?int $userId = null): void
    {
        $commande->loadMissing('tableRestaurant');

        $table = $commande->tableRestaurant;
        $tableLabel = $table?->numero ?? $table?->nom ?? ('#' . ($commande->table_id ?? ''));
        $ref = $commande->code_suivi ?? ('#' . $commande->id);

        $existeDeja = Notification::query()
            ->where('destinataire', 'cuisine')
            ->where('commande_id', $commande->id)
            ->where('type', 'nouvelle_commande')
            ->where('lue', false)
            ->exists();

        if (! $existeDeja) {
            Notification::create([
                'destinataire' => 'cuisine',
                'user_id'      => $userId,
                'commande_id'  => $commande->id,
                'type'         => 'nouvelle_commande',
                'message'      => trim("Commande {$ref} (Table {$tableLabel}) à préparer"),
                'lue'          => false,
            ]);
        }
    }

    public function notifierCommandePreteServeur(Commande $commande, ?int $userId = null): void
    {
        $commande->loadMissing('tableRestaurant');

        $table = $commande->tableRestaurant;
        $tableLabel = $table?->numero ?? $table?->nom ?? ('#' . ($commande->table_id ?? ''));
        $ref = $commande->code_suivi ?? ('#' . $commande->id);

        $existeDeja = Notification::query()
            ->where('destinataire', 'serveur')
            ->where('commande_id', $commande->id)
            ->where('type', 'commande_prete')
            ->where('lue', false)
            ->exists();

        if (! $existeDeja) {
            Notification::create([
                'destinataire' => 'serveur',
                'user_id'      => $userId,
                'commande_id'  => $commande->id,
                'type'         => 'commande_prete',
                'message'      => trim("Commande {$ref} prête à servir (Table {$tableLabel})"),
                'lue'          => false,
            ]);
        }
    }
}