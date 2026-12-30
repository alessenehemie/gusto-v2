<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Allergene;
use App\Models\Categorie;
use App\Models\Compteur;
use App\Models\Ingredient;
use App\Models\Plat;
use App\Models\Recette;
use App\Models\Restaurant;
use App\Models\TableRestaurant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role as SpatieRole;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Rôles Spatie
        foreach (Role::cases() as $roleEnum) {
            SpatieRole::firstOrCreate([
                'name' => $roleEnum->value,
                'guard_name' => 'web',
            ]);
        }

        // 2. Restaurant
        Restaurant::firstOrCreate(
            ['nom' => 'GUSTO'],
            [
                'adresse' => 'Cocody Riviera, Abidjan',
                'telephone' => '+225 07 00 00 00 00',
                'email' => 'contact@gusto.ci',
                'url_publique' => config('app.url'),
                'delai_inactivite_minutes' => 30,
            ]
        );

        // 3. Utilisateurs (admin, serveur, cuisinier)
        $comptes = [
            ['nom' => 'Alesse', 'prenom' => 'Admin', 'email' => 'admin@gusto.ci', 'role' => Role::Admin],
            ['nom' => 'Kouassi', 'prenom' => 'Serveur', 'email' => 'serveur@gusto.ci', 'role' => Role::Serveur],
            ['nom' => 'Bamba', 'prenom' => 'Cuisinier', 'email' => 'cuisinier@gusto.ci', 'role' => Role::Cuisinier],
        ];

        foreach ($comptes as $compte) {
            $user = User::firstOrCreate(
                ['email' => $compte['email']],
                [
                    'nom' => $compte['nom'],
                    'prenom' => $compte['prenom'],
                    'password' => Hash::make('Gusto2026!'),
                    'role' => $compte['role'],
                    'actif' => true,
                    'email_verified_at' => now(),
                ]
            );

            $user->syncRoles([$compte['role']->value]);
        }

        // 4. Tables
        for ($i = 1; $i <= 6; $i++) {
            TableRestaurant::firstOrCreate(
                ['numero' => 'T' . str_pad((string) $i, 2, '0', STR_PAD_LEFT)],
                [
                    'capacite' => $i <= 4 ? 4 : 6,
                    'jeton_qr' => Str::random(24),
                    'actif' => true,
                ]
            );
        }

        // 5. Catégories & Allergènes
        $entrees = Categorie::firstOrCreate(['nom' => 'Entrées'], ['ordre_affichage' => 1]);
        $platsPrincipaux = Categorie::firstOrCreate(['nom' => 'Plats principaux'], ['ordre_affichage' => 2]);
        $desserts = Categorie::firstOrCreate(['nom' => 'Desserts'], ['ordre_affichage' => 3]);
        $boissons = Categorie::firstOrCreate(['nom' => 'Boissons'], ['ordre_affichage' => 4]);

        $arachide = Allergene::firstOrCreate(['nom' => 'Arachides']);
        $gluten = Allergene::firstOrCreate(['nom' => 'Gluten']);
        $poisson = Allergene::firstOrCreate(['nom' => 'Poisson']);

        // 6. Ingrédients
        $riz = Ingredient::firstOrCreate(
            ['nom' => 'Riz parfumé'],
            ['unite' => 'kg', 'quantite_stock' => 50.000, 'seuil_min' => 10.000]
        );
        $poulet = Ingredient::firstOrCreate(
            ['nom' => 'Poulet fermier'],
            ['unite' => 'kg', 'quantite_stock' => 25.000, 'seuil_min' => 5.000]
        );
        $ail = Ingredient::firstOrCreate(
            ['nom' => 'Ail & épices'],
            ['unite' => 'kg', 'quantite_stock' => 5.000, 'seuil_min' => 1.000]
        );
        $eau = Ingredient::firstOrCreate(
            ['nom' => 'Eau minérale 1,5L'],
            ['unite' => 'bouteille', 'quantite_stock' => 60.000, 'seuil_min' => 15.000]
        );

        // 7. Plats & Recettes
        $pouletBraise = Plat::firstOrCreate(
            ['nom' => 'Poulet braisé & riz'],
            [
                'categorie_id' => $platsPrincipaux->id,
                'description' => 'Poulet mariné grillé accompagné de riz parfumé.',
                'prix' => 4500,
                'disponible' => true,
            ]
        );
        $pouletBraise->allergenes()->syncWithoutDetaching([$arachide->id, $gluten->id]);

        Recette::firstOrCreate(['plat_id' => $pouletBraise->id, 'ingredient_id' => $poulet->id], ['quantite_utilisee' => 0.350]);
        Recette::firstOrCreate(['plat_id' => $pouletBraise->id, 'ingredient_id' => $riz->id], ['quantite_utilisee' => 0.200]);
        Recette::firstOrCreate(['plat_id' => $pouletBraise->id, 'ingredient_id' => $ail->id], ['quantite_utilisee' => 0.020]);

        $allocoPoisson = Plat::firstOrCreate(
            ['nom' => 'Alloco & poisson frit'],
            [
                'categorie_id' => $entrees->id,
                'description' => 'Bananes plantains frites et poisson assaisonné.',
                'prix' => 3500,
                'disponible' => true,
            ]
        );
        $allocoPoisson->allergenes()->syncWithoutDetaching([$poisson->id]);

        $eauMinerale = Plat::firstOrCreate(
            ['nom' => 'Eau minérale fraîche'],
            [
                'categorie_id' => $boissons->id,
                'description' => 'Bouteille fraîche servie à table.',
                'prix' => 1000,
                'disponible' => true,
            ]
        );
        Recette::firstOrCreate(['plat_id' => $eauMinerale->id, 'ingredient_id' => $eau->id], ['quantite_utilisee' => 1.000]);

        // 8. Compteur tickets
        Compteur::firstOrCreate(['cle' => 'ticket_numero'], ['valeur' => 0]);

        // 9. Menu complet (entrées, plats principaux, desserts, boissons)
        $this->call(MenuSeeder::class);
    }
}