<?php

namespace App\Services;

use App\Models\Ingredient;
use App\Models\Notification;
use Illuminate\Support\Carbon;

class StockNotificationService
{
    public function verifierIngredient(Ingredient $ingredient, ?int $userId = null, ?int $commandeId = null): void
    {
        $ingredient->refresh();

        $stock = (float) $ingredient->quantite_stock;
        $seuil = (float) $ingredient->seuil_min;

        if ($seuil > 0 && $stock <= $seuil) {
            $existeDeja = Notification::query()
                ->where('destinataire', 'admin')
                ->where('type', 'alerte_stock')
                ->where('lue', false)
                ->where('message', 'like', "%{$ingredient->nom}%")
                ->exists();

            if (! $existeDeja) {
                Notification::create([
                    'destinataire' => 'admin',
                    'user_id'      => $userId,
                    'commande_id'  => $commandeId,
                    'type'         => 'alerte_stock',
                    'message'      => sprintf(
                        'Stock bas : %s (%s %s / seuil %s %s)',
                        $ingredient->nom,
                        number_format($stock, 3, '.', ' '),
                        $ingredient->unite,
                        number_format($seuil, 3, '.', ' '),
                        $ingredient->unite
                    ),
                    'lue'          => false,
                ]);
            }
        }

        if ($ingredient->date_peremption) {
            $datePerm = Carbon::parse($ingredient->date_peremption)->startOfDay();
            $limite7Jours = now()->addDays(7)->endOfDay();

            if ($datePerm->lte($limite7Jours)) {
                $estExpire = $datePerm->lt(now()->startOfDay());
                $labelDate = $datePerm->format('d/m/Y');

                $existePerm = Notification::query()
                    ->where('destinataire', 'admin')
                    ->where('type', 'alerte_peremption')
                    ->where('lue', false)
                    ->where('message', 'like', "%{$ingredient->nom}%{$labelDate}%")
                    ->exists();

                if (! $existePerm) {
                    Notification::create([
                        'destinataire' => 'admin',
                        'user_id'      => $userId,
                        'commande_id'  => $commandeId,
                        'type'         => 'alerte_peremption',
                        'message'      => $estExpire
                            ? "Ingrédient périmé : {$ingredient->nom} (date limite {$labelDate})"
                            : "Péremption proche : {$ingredient->nom} le {$labelDate}",
                        'lue'          => false,
                    ]);
                }
            }
        }
    }
}