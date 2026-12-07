<?php

namespace App\Services;

use App\Enums\TypeMouvement;
use App\Models\Commande;
use App\Models\Ingredient;
use App\Models\MouvementStock;
use App\Models\Plat;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class StockService
{
    /**
     * Vérifie la disponibilité des ingrédients avant création d'une commande
     * à partir d'un tableau de lignes ['plat_id' => int, 'quantite' => int].
     *
     * @param  array<int, array{plat_id: int, quantite: int}>  $lignes
     */
    public function verifierPourLignes(array $lignes): void
    {
        $besoinsParIngredient = $this->calculerBesoinsDepuisTableau($lignes);

        if (empty($besoinsParIngredient)) {
            return;
        }

        $ingredients = Ingredient::query()
            ->whereIn('id', array_keys($besoinsParIngredient))
            ->get()
            ->keyBy('id');

        $this->verifierStockIngredients($ingredients, $besoinsParIngredient);
    }

    public function consommerPourCommande(Commande $commande, ?int $userId = null): void
    {
        $commande->loadMissing('lignes.plat.recettes.ingredient');

        $besoinsParIngredient = $this->calculerBesoinsDepuisCommande($commande);

        if (empty($besoinsParIngredient)) {
            return;
        }

        DB::transaction(function () use ($commande, $besoinsParIngredient, $userId): void {
            // Évite une double décrémentation pour la même commande
            $dejaConsomme = MouvementStock::where('commande_id', $commande->id)
                ->where('type', TypeMouvement::Sortie)
                ->lockForUpdate()
                ->exists();

            if ($dejaConsomme) {
                return;
            }

            $ingredients = Ingredient::whereIn('id', array_keys($besoinsParIngredient))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $this->verifierStockIngredients($ingredients, $besoinsParIngredient);

            $typeSortie = TypeMouvement::Sortie;

            foreach ($besoinsParIngredient as $ingredientId => $besoinTotal) {
                $ingredient = $ingredients->get($ingredientId);
                $nouveauStock = round(
                    (float) $ingredient->quantite_stock + ($typeSortie->facteurStock() * $besoinTotal),
                    3
                );

                $ingredient->update([
                    'quantite_stock' => $nouveauStock,
                ]);

                MouvementStock::create([
                    'ingredient_id' => $ingredient->id,
                    'type' => $typeSortie,
                    'quantite' => $besoinTotal,
                    'motif' => "Commande #{$commande->code_suivi}",
                    'user_id' => $userId,
                    'commande_id' => $commande->id,
                ]);
            }
        });
    }

    public function restaurerPourCommande(Commande $commande, ?int $userId = null, string $motif = 'Annulation commande'): void
    {
        DB::transaction(function () use ($commande, $userId, $motif): void {
            $mouvementsSortie = MouvementStock::where('commande_id', $commande->id)
                ->where('type', TypeMouvement::Sortie)
                ->lockForUpdate()
                ->get();

            if ($mouvementsSortie->isEmpty()) {
                return;
            }

            $dejaRestaure = MouvementStock::where('commande_id', $commande->id)
                ->where('type', TypeMouvement::Entree)
                ->lockForUpdate()
                ->exists();

            if ($dejaRestaure) {
                return;
            }

            $ingredientIds = $mouvementsSortie->pluck('ingredient_id')->unique()->values();
            $ingredients = Ingredient::whereIn('id', $ingredientIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $typeEntree = TypeMouvement::Entree;

            foreach ($mouvementsSortie as $mouvement) {
                $ingredient = $ingredients->get($mouvement->ingredient_id);
                if (! $ingredient) {
                    continue;
                }

                $qteRetour = (float) $mouvement->quantite;
                $nouveauStock = round(
                    (float) $ingredient->quantite_stock + ($typeEntree->facteurStock() * $qteRetour),
                    3
                );

                $ingredient->update([
                    'quantite_stock' => $nouveauStock,
                ]);

                MouvementStock::create([
                    'ingredient_id' => $ingredient->id,
                    'type' => $typeEntree,
                    'quantite' => $qteRetour,
                    'motif' => "{$motif} — Commande #{$commande->code_suivi}",
                    'user_id' => $userId,
                    'commande_id' => $commande->id,
                ]);
            }
        });
    }

    /**
     * @param  array<int, array{plat_id: int, quantite: int}>  $lignes
     * @return array<int, float>
     */
    private function calculerBesoinsDepuisTableau(array $lignes): array
    {
        $platIds = collect($lignes)->pluck('plat_id')->filter()->unique()->values();
        if ($platIds->isEmpty()) {
            return [];
        }

        $plats = Plat::query()
            ->with('recettes')
            ->whereIn('id', $platIds)
            ->get()
            ->keyBy('id');

        $besoinsParIngredient = [];

        foreach ($lignes as $ligne) {
            $plat = $plats->get((int) ($ligne['plat_id'] ?? 0));
            $qteCommande = (int) ($ligne['quantite'] ?? 0);

            if (! $plat || $qteCommande <= 0) {
                continue;
            }

            foreach ($plat->recettes as $recette) {
                $ingredientId = (int) $recette->ingredient_id;
                $besoin = round((float) $recette->quantite_utilisee * $qteCommande, 3);

                if ($besoin > 0) {
                    $besoinsParIngredient[$ingredientId] = round(
                        ($besoinsParIngredient[$ingredientId] ?? 0.0) + $besoin,
                        3
                    );
                }
            }
        }

        return $besoinsParIngredient;
    }

    /**
     * @return array<int, float>
     */
    private function calculerBesoinsDepuisCommande(Commande $commande): array
    {
        $besoinsParIngredient = [];

        foreach ($commande->lignes as $ligne) {
            $qteCommande = (int) $ligne->quantite;
            $plat = $ligne->plat;

            if (! $plat || $qteCommande <= 0) {
                continue;
            }

            foreach ($plat->recettes as $recette) {
                $ingredientId = (int) $recette->ingredient_id;
                $besoin = round((float) $recette->quantite_utilisee * $qteCommande, 3);

                if ($besoin > 0) {
                    $besoinsParIngredient[$ingredientId] = round(
                        ($besoinsParIngredient[$ingredientId] ?? 0.0) + $besoin,
                        3
                    );
                }
            }
        }

        return $besoinsParIngredient;
    }

    /**
     * @param  \Illuminate\Support\Collection<int|string, Ingredient>  $ingredients
     * @param  array<int, float>  $besoinsParIngredient
     */
    private function verifierStockIngredients($ingredients, array $besoinsParIngredient): void
    {
        foreach ($besoinsParIngredient as $ingredientId => $besoinTotal) {
            $ingredient = $ingredients->get($ingredientId);

            if (! $ingredient || (float) $ingredient->quantite_stock < $besoinTotal) {
                $nom = $ingredient?->nom ?? "Ingrédient #{$ingredientId}";
                $dispo = $ingredient?->quantite_stock ?? 0;
                $unite = $ingredient?->unite ?? '';

                throw new RuntimeException(
                    "Stock insuffisant pour {$nom} (requis : {$besoinTotal} {$unite}, disponible : {$dispo} {$unite})."
                );
            }
        }
    }
}