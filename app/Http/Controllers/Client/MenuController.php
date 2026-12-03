<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use App\Models\Plat;
use App\Models\TableRestaurant;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function show(): View
    {
        $table = $this->tableCourante();
        $categories = $this->categoriesOrdonnees();

        $plats = Plat::query()
            ->with(['categorie', 'allergenes'])
            ->orderBy('nom')
            ->get();

        return view('frontend.menu', array_merge([
            'table' => $table,
            'restaurant' => $table->restaurant,
            'categories' => $categories,
            'plats' => $plats,
        ], $this->donneesPanier()));
    }

    public function vitrineCategorie(Categorie $categorie): View
    {
        $categories = $this->categoriesOrdonnees();

        $plats = Plat::query()
            ->with(['categorie', 'allergenes'])
            ->where('categorie_id', $categorie->id)
            ->orderBy('nom')
            ->get();

        return view('frontend.vitrine-categorie', [
            'categorie' => $categorie,
            'categories' => $categories,
            'plats' => $plats,
        ]);
    }

    public function categorie(Categorie $categorie): View
    {
        $table = $this->tableCourante();
        $categories = $this->categoriesOrdonnees();

        $plats = Plat::query()
            ->with(['categorie', 'allergenes'])
            ->where('categorie_id', $categorie->id)
            ->orderBy('nom')
            ->get();

        return view('frontend.categorie', array_merge([
            'table' => $table,
            'restaurant' => $table->restaurant,
            'categorie' => $categorie,
            'categories' => $categories,
            'plats' => $plats,
        ], $this->donneesPanier()));
    }

    private function tableCourante(): TableRestaurant
    {
        return TableRestaurant::with('restaurant')->findOrFail(session('table_id'));
    }

    private function categoriesOrdonnees(): Collection
    {
        $ordreCategories = [
            'Entrées' => 1,
            'Plats principaux' => 2,
            'Burgers' => 3,
            'Pizzas' => 4,
            'Grillades' => 5,
            'Poissons & Mer' => 6,
            'Desserts' => 7,
            'Boissons' => 8,
        ];

        return Categorie::all()->sortBy(function ($cat) use ($ordreCategories) {
            return $ordreCategories[$cat->nom] ?? 99;
        })->values();
    }

    /**
     * @return array{panier: array<string, array<string, mixed>>, totalFcfa: int, nombreArticles: int}
     */
    private function donneesPanier(): array
    {
        /** @var array<string, array<string, mixed>> $panier */
        $panier = session('gusto.panier', []);
        /** @var EloquentCollection<int, mixed> $lignes */
        $lignes = collect($panier);

        return [
            'panier' => $panier,
            'totalFcfa' => (int) $lignes->sum('sous_total'),
            'nombreArticles' => (int) $lignes->sum('quantite'),
        ];
    }
}