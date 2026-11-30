<?php

namespace Database\Seeders;

use App\Models\Categorie;
use App\Models\Plat;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Entrées' => Categorie::firstOrCreate(
                ['nom' => 'Entrées'],
                ['description' => 'Pour bien commencer le repas']
            ),
            'Plats principaux' => Categorie::firstOrCreate(
                ['nom' => 'Plats principaux'],
                ['description' => 'Nos plats copieux préparés à la commande']
            ),
            'Desserts' => Categorie::firstOrCreate(
                ['nom' => 'Desserts'],
                ['description' => 'Douceurs sucrées maison']
            ),
            'Boissons' => Categorie::firstOrCreate(
                ['nom' => 'Boissons'],
                ['description' => 'Boissons fraîches, jus et cocktails']
            ),
        ];

        $entreesId = $categories['Entrées']->id;
        $platsId = $categories['Plats principaux']->id;
        $dessertsId = $categories['Desserts']->id;
        $boissonsId = $categories['Boissons']->id;

        // 1. Déplacer "Allocos & poisson frit" vers "Plats principaux"
        Plat::where('nom', 'Allocos & poisson frit')->update([
            'categorie_id' => $platsId,
            'disponible' => true,
        ]);

        // 2. Entrées (dont une salade et d'autres entrées)
        $entrees = [
            [
                'nom' => 'Salade fraîcheur avocat & crevettes',
                'description' => 'Mesclun croquant, avocat frais, tomates cerises et crevettes sautées.',
                'prix' => 3000,
            ],
            [
                'nom' => 'Samoussas croustillants au bœuf',
                'description' => 'Trois triangles dorés servis avec une sauce relevée maison.',
                'prix' => 2000,
            ],
            [
                'nom' => 'Accras de morue',
                'description' => 'Beignets parfumés aux herbes fraîches, servis chauds.',
                'prix' => 2500,
            ],
        ];

        foreach ($entrees as $item) {
            Plat::updateOrCreate(
                ['nom' => $item['nom']],
                [
                    'categorie_id' => $entreesId,
                    'description' => $item['description'],
                    'prix' => $item['prix'],
                    'disponible' => true,
                ]
            );
        }

        // 3. 4 nouveaux plats dans "Plats principaux"
        $platsPrincipaux = [
            [
                'nom' => 'Capitaine braisé & attiéké',
                'description' => 'Poisson capitaine grillé aux épices, servi avec attiéké et piment frais.',
                'prix' => 6500,
            ],
            [
                'nom' => 'Burger gourmet GUSTO & frites',
                'description' => 'Steak grillé, cheddar fondant, oignons caramélisés et frites maison.',
                'prix' => 5500,
            ],
            [
                'nom' => 'Émincé de bœuf sauce poivre & riz',
                'description' => 'Tendres lamelles de bœuf nappées d’une sauce au poivre vert.',
                'prix' => 6000,
            ],
            [
                'nom' => 'Pâtes crémeuses au poulet grillé',
                'description' => 'Tagliatelles, aiguillettes de poulet marinées, crème légère et parmesan.',
                'prix' => 5000,
            ],
        ];

        foreach ($platsPrincipaux as $item) {
            Plat::updateOrCreate(
                ['nom' => $item['nom']],
                [
                    'categorie_id' => $platsId,
                    'description' => $item['description'],
                    'prix' => $item['prix'],
                    'disponible' => true,
                ]
            );
        }

        // 4. Desserts
        $desserts = [
            [
                'nom' => 'Fondant au chocolat & glace vanille',
                'description' => 'Cœur coulant au chocolat noir accompagné d’une boule de glace vanille.',
                'prix' => 2500,
            ],
            [
                'nom' => 'Salade de fruits tropicaux',
                'description' => 'Mangue, ananas, papaye et banane fraîchement découpés.',
                'prix' => 2000,
            ],
            [
                'nom' => 'Tiramisu maison',
                'description' => 'Biscuits imbibés au café doux et crème mascarpone légère.',
                'prix' => 2800,
            ],
        ];

        foreach ($desserts as $item) {
            Plat::updateOrCreate(
                ['nom' => $item['nom']],
                [
                    'categorie_id' => $dessertsId,
                    'description' => $item['description'],
                    'prix' => $item['prix'],
                    'disponible' => true,
                ]
            );
        }

        // 5. Boissons
        $boissons = [
            [
                'nom' => 'Jus de bissap glacé',
                'description' => 'Infusion de fleurs d’hibiscus parfumée à la menthe et à l’ananas.',
                'prix' => 1500,
            ],
            [
                'nom' => 'Jus de gingembre citronné',
                'description' => 'Pressé frais avec une touche de citron vert et de sucre de canne.',
                'prix' => 1500,
            ],
            [
                'nom' => 'Eau minérale fraîche (1L)',
                'description' => 'Servie bien fraîche à table.',
                'prix' => 1000,
            ],
            [
                'nom' => 'Soda frais au choix',
                'description' => 'Cola, limonade ou soda orange servi frais.',
                'prix' => 1200,
            ],
        ];

        foreach ($boissons as $item) {
            Plat::updateOrCreate(
                ['nom' => $item['nom']],
                [
                    'categorie_id' => $boissonsId,
                    'description' => $item['description'],
                    'prix' => $item['prix'],
                    'disponible' => true,
                ]
            );
        }
    }
}