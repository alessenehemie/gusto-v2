<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use App\Models\Plat;
use App\Models\Recette;
use Illuminate\Database\Seeder;

class AutresRecettesSeeder extends Seeder
{
    public function run(): void
    {
        // On garde plat_id = 1 tel quel (déjà seedé dans recettes)
        $platsCibles = Plat::query()
            ->where('id', '>', 1)
            ->orderBy('id')
            ->get()
            ->keyBy('id');

        if ($platsCibles->isEmpty()) {
            $this->command?->warn('Aucun plat avec id > 1 trouvé.');

            return;
        }

        // Format : plat_id => [ 'Nom ingrédient' => ['unite' => ..., 'seuil_min' => ..., 'stock_init' => ..., 'quantite_utilisee' => ...] ]
        $catalogueRecettes = [
            // 2 : Alloco & poisson frit
            2 => [
                'Banane plantain mûre' => ['unite' => 'kg', 'seuil_min' => 5.000, 'stock_init' => 30.000, 'quantite_utilisee' => 0.400],
                'Poisson frit (portion)' => ['unite' => 'portion', 'seuil_min' => 5.000, 'stock_init' => 25.000, 'quantite_utilisee' => 1.000],
                'Ail & épices' => ['unite' => 'kg', 'seuil_min' => 1.000, 'stock_init' => 5.000, 'quantite_utilisee' => 0.020],
            ],
            // 4 : Salade fraîcheur avocat & crevettes
            4 => [
                'Avocat frais' => ['unite' => 'pièce', 'seuil_min' => 10.000, 'stock_init' => 40.000, 'quantite_utilisee' => 1.000],
                'Crevettes décortiquées' => ['unite' => 'kg', 'seuil_min' => 2.000, 'stock_init' => 10.000, 'quantite_utilisee' => 0.150],
                'Mesclun & tomates cerises' => ['unite' => 'kg', 'seuil_min' => 3.000, 'stock_init' => 15.000, 'quantite_utilisee' => 0.180],
            ],
            // 5 : Samoussas croustillants au bœuf
            5 => [
                'Bœuf haché' => ['unite' => 'kg', 'seuil_min' => 3.000, 'stock_init' => 15.000, 'quantite_utilisee' => 0.120],
                'Feuilles de brick / pâte' => ['unite' => 'pièce', 'seuil_min' => 20.000, 'stock_init' => 100.000, 'quantite_utilisee' => 3.000],
                'Ail & épices' => ['unite' => 'kg', 'seuil_min' => 1.000, 'stock_init' => 5.000, 'quantite_utilisee' => 0.015],
            ],
            // 6 : Accras de morue
            6 => [
                'Morue dessalée' => ['unite' => 'kg', 'seuil_min' => 2.000, 'stock_init' => 12.000, 'quantite_utilisee' => 0.180],
                'Farine & herbes fraîches' => ['unite' => 'kg', 'seuil_min' => 3.000, 'stock_init' => 15.000, 'quantite_utilisee' => 0.120],
                'Ail & épices' => ['unite' => 'kg', 'seuil_min' => 1.000, 'stock_init' => 5.000, 'quantite_utilisee' => 0.020],
            ],
            // 7 : Capitaine braisé & attiéké
            7 => [
                'Poisson capitaine' => ['unite' => 'kg', 'seuil_min' => 4.000, 'stock_init' => 20.000, 'quantite_utilisee' => 0.450],
                'Attiéké' => ['unite' => 'kg', 'seuil_min' => 5.000, 'stock_init' => 30.000, 'quantite_utilisee' => 0.300],
                'Ail & épices' => ['unite' => 'kg', 'seuil_min' => 1.000, 'stock_init' => 5.000, 'quantite_utilisee' => 0.025],
            ],
            // 8 : Burger gourmet GUSTO & frites
            8 => [
                'Steak haché gourmet' => ['unite' => 'pièce', 'seuil_min' => 10.000, 'stock_init' => 40.000, 'quantite_utilisee' => 1.000],
                'Pain burger & cheddar' => ['unite' => 'portion', 'seuil_min' => 10.000, 'stock_init' => 40.000, 'quantite_utilisee' => 1.000],
                'Pommes de terre (frites)' => ['unite' => 'kg', 'seuil_min' => 5.000, 'stock_init' => 30.000, 'quantite_utilisee' => 0.250],
            ],
            // 9 : Émincé de bœuf sauce poivre & riz
            9 => [
                'Bœuf émincé' => ['unite' => 'kg', 'seuil_min' => 3.000, 'stock_init' => 18.000, 'quantite_utilisee' => 0.250],
                'Riz parfumé' => ['unite' => 'kg', 'seuil_min' => 10.000, 'stock_init' => 50.000, 'quantite_utilisee' => 0.200],
                'Sauce poivre & crème' => ['unite' => 'l', 'seuil_min' => 2.000, 'stock_init' => 10.000, 'quantite_utilisee' => 0.080],
            ],
            // 10 : Pâtes crémeuses au poulet grillé
            10 => [
                'Tagliatelles' => ['unite' => 'kg', 'seuil_min' => 4.000, 'stock_init' => 20.000, 'quantite_utilisee' => 0.220],
                'Poulet fermier' => ['unite' => 'kg', 'seuil_min' => 5.000, 'stock_init' => 25.000, 'quantite_utilisee' => 0.200],
                'Crème fraîche' => ['unite' => 'l', 'seuil_min' => 2.000, 'stock_init' => 10.000, 'quantite_utilisee' => 0.100],
            ],
            // 11 : Fondant au chocolat & glace vanille
            11 => [
                'Chocolat noir pâtissier' => ['unite' => 'kg', 'seuil_min' => 2.000, 'stock_init' => 10.000, 'quantite_utilisee' => 0.120],
                'Glace vanille' => ['unite' => 'boule', 'seuil_min' => 15.000, 'stock_init' => 60.000, 'quantite_utilisee' => 1.000],
            ],
            // 12 : Salade de fruits tropicaux
            12 => [
                'Mangue, ananas & papaye' => ['unite' => 'kg', 'seuil_min' => 4.000, 'stock_init' => 20.000, 'quantite_utilisee' => 0.250],
                'Banane douce' => ['unite' => 'pièce', 'seuil_min' => 10.000, 'stock_init' => 50.000, 'quantite_utilisee' => 1.000],
            ],
            // 13 : Tiramisu maison
            13 => [
                'Mascarpone & biscuits' => ['unite' => 'portion', 'seuil_min' => 10.000, 'stock_init' => 35.000, 'quantite_utilisee' => 1.000],
                'Café & cacao' => ['unite' => 'kg', 'seuil_min' => 1.000, 'stock_init' => 5.000, 'quantite_utilisee' => 0.030],
            ],
            // 14 : Jus de bissap glacé
            14 => [
                'Fleurs d\'hibiscus & menthe' => ['unite' => 'kg', 'seuil_min' => 2.000, 'stock_init' => 10.000, 'quantite_utilisee' => 0.050],
                'Eau filtrée' => ['unite' => 'l', 'seuil_min' => 10.000, 'stock_init' => 50.000, 'quantite_utilisee' => 0.330],
            ],
            // 15 : Jus de gingembre citronné
            15 => [
                'Gingembre frais' => ['unite' => 'kg', 'seuil_min' => 2.000, 'stock_init' => 10.000, 'quantite_utilisee' => 0.060],
                'Citron vert' => ['unite' => 'pièce', 'seuil_min' => 15.000, 'stock_init' => 60.000, 'quantite_utilisee' => 1.000],
                'Eau filtrée' => ['unite' => 'l', 'seuil_min' => 10.000, 'stock_init' => 50.000, 'quantite_utilisee' => 0.330],
            ],
            // 16 : Eau minérale fraîche (1L)
            16 => [
                'Eau minérale 1,5L' => ['unite' => 'bouteille', 'seuil_min' => 15.000, 'stock_init' => 60.000, 'quantite_utilisee' => 0.667],
            ],
            // 17 : Soda frais au choix
            17 => [
                'Canette / bouteille soda' => ['unite' => 'unité', 'seuil_min' => 15.000, 'stock_init' => 60.000, 'quantite_utilisee' => 1.000],
            ],
        ];

        foreach ($catalogueRecettes as $platId => $ingredientsDef) {
            if (! $platsCibles->has($platId)) {
                $this->command?->warn("Plat #{$platId} absent de la table plats : ignoré.");
                continue;
            }

            foreach ($ingredientsDef as $nomIngredient => $cfg) {
                $ingredient = Ingredient::query()->firstOrCreate(
                    ['nom' => $nomIngredient],
                    [
                        'unite' => $cfg['unite'],
                        'quantite_stock' => $cfg['stock_init'],
                        'seuil_min' => $cfg['seuil_min'],
                        'date_peremption' => null,
                    ]
                );

                Recette::query()->updateOrCreate(
                    [
                        'plat_id' => $platId,
                        'ingredient_id' => $ingredient->id,
                    ],
                    [
                        'quantite_utilisee' => $cfg['quantite_utilisee'],
                    ]
                );
            }
        }
    }
}