<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use App\Models\Plat;
use App\Models\TableRestaurant;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function show(): View
    {
        $table = TableRestaurant::with('restaurant')->findOrFail(session('table_id'));

        $categories = $this->categoriesOrdonnees();

        $plats = Plat::query()
            ->with('allergenes')
            ->where('disponible', true)
            ->orderBy('nom')
            ->get();

        return view('frontend.menu', [
            'table' => $table,
            'restaurant' => $table->restaurant,
            'categories' => $categories,
            'plats' => $plats,
        ]);
    }

    public function vitrineCategorie(Categorie $categorie): View
    {
        $categories = $this->categoriesOrdonnees();

        $plats = Plat::query()
            ->with(['categorie', 'allergenes'])
            ->where('categorie_id', $categorie->id)
            ->where('disponible', true)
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
        $table = TableRestaurant::with('restaurant')->findOrFail(session('table_id'));

        $categories = $this->categoriesOrdonnees();

        $plats = Plat::query()
            ->with('allergenes')
            ->where('categorie_id', $categorie->id)
            ->where('disponible', true)
            ->orderBy('nom')
            ->get();

        return view('frontend.categorie', [
            'table' => $table,
            'restaurant' => $table->restaurant,
            'categorie' => $categorie,
            'categories' => $categories,
            'plats' => $plats,
        ]);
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
}