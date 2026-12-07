<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use App\Models\MouvementStock;
use App\Models\Plat;
use App\Models\Recette;
use App\Services\StockNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StockController extends Controller
{
    public function __construct(
        private readonly StockNotificationService $stockNotifications
    ) {}

    public function index(Request $request): View
    {
        $filtre = $request->string('filtre')->toString();

        $ingredientsQuery = Ingredient::query()->orderBy('nom');

        if ($filtre === 'alerte') {
            $ingredientsQuery->whereColumn('quantite_stock', '<=', 'seuil_min');
        } elseif ($filtre === 'peremption') {
            $ingredientsQuery->whereNotNull('date_peremption')
                ->whereDate('date_peremption', '<=', now()->addDays(7));
        }

        $ingredients = $ingredientsQuery->get();

        $plats = Plat::query()
            ->with(['recettes.ingredient'])
            ->orderBy('nom')
            ->get();

        $mouvements = MouvementStock::query()
            ->with(['ingredient', 'user', 'commande'])
            ->latest('created_at')
            ->latest('id')
            ->limit(40)
            ->get();

        $alertesSeuilCount = Ingredient::query()
            ->whereColumn('quantite_stock', '<=', 'seuil_min')
            ->count();

        $alertesPeremptionCount = Ingredient::query()
            ->whereNotNull('date_peremption')
            ->whereDate('date_peremption', '<=', now()->addDays(7))
            ->count();

        return view('admin.stocks.index', compact(
            'ingredients',
            'plats',
            'mouvements',
            'filtre',
            'alertesSeuilCount',
            'alertesPeremptionCount'
        ));
    }

    public function storeIngredient(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nom' => ['required', 'string', 'max:120', 'unique:ingredients,nom'],
            'unite' => ['required', 'string', 'max:30'],
            'quantite_stock' => ['required', 'numeric', 'min:0'],
            'seuil_min' => ['required', 'numeric', 'min:0'],
            'date_peremption' => ['nullable', 'date'],
        ]);

        $ingredient = DB::transaction(function () use ($data) {
            $created = Ingredient::query()->create([
                'nom' => $data['nom'],
                'unite' => $data['unite'],
                'quantite_stock' => $data['quantite_stock'],
                'seuil_min' => $data['seuil_min'],
                'date_peremption' => $data['date_peremption'] ?? null,
            ]);

            if ((float) $data['quantite_stock'] > 0) {
                MouvementStock::query()->create([
                    'ingredient_id' => $created->id,
                    'type' => 'entree',
                    'quantite' => $data['quantite_stock'],
                    'motif' => 'Stock initial à la création',
                    'user_id' => Auth::id(),
                    'commande_id' => null,
                ]);
            }

            return $created;
        });

        $this->stockNotifications->verifierIngredient($ingredient, Auth::id());

        return back()->with('status', 'Ingrédient ajouté au stock.');
    }

    public function updateIngredient(Request $request, Ingredient $ingredient): RedirectResponse
    {
        $data = $request->validate([
            'nom' => ['required', 'string', 'max:120', Rule::unique('ingredients', 'nom')->ignore($ingredient->id)],
            'unite' => ['required', 'string', 'max:30'],
            'seuil_min' => ['required', 'numeric', 'min:0'],
            'date_peremption' => ['nullable', 'date'],
        ]);

        $ingredient->update([
            'nom' => $data['nom'],
            'unite' => $data['unite'],
            'seuil_min' => $data['seuil_min'],
            'date_peremption' => $data['date_peremption'] ?? null,
        ]);

        $this->stockNotifications->verifierIngredient($ingredient, Auth::id());

        return back()->with('status', 'Informations de l\'ingrédient mises à jour.');
    }

    public function destroyIngredient(Ingredient $ingredient): RedirectResponse
    {
        if ($ingredient->recettes()->exists()) {
            return back()->with('error', 'Impossible de supprimer cet ingrédient : il est utilisé dans au moins une recette.');
        }

        $ingredient->delete();

        return back()->with('status', 'Ingrédient supprimé.');
    }

    public function ajusterStock(Request $request, Ingredient $ingredient): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(['entree', 'sortie'])],
            'quantite' => ['required', 'numeric', 'gt:0'],
            'motif' => ['required', 'string', 'max:255'],
        ]);

        try {
            DB::transaction(function () use ($ingredient, $data) {
                $locked = Ingredient::query()
                    ->whereKey($ingredient->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $qte = (float) $data['quantite'];
                $actuel = (float) $locked->quantite_stock;

                if ($data['type'] === 'sortie' && $actuel < $qte) {
                    throw new \RuntimeException('Stock insuffisant pour effectuer cette sortie.');
                }

                $nouveauStock = $data['type'] === 'entree'
                    ? $actuel + $qte
                    : $actuel - $qte;

                $locked->update([
                    'quantite_stock' => round($nouveauStock, 3),
                ]);

                MouvementStock::query()->create([
                    'ingredient_id' => $locked->id,
                    'type' => $data['type'],
                    'quantite' => round($qte, 3),
                    'motif' => $data['motif'],
                    'user_id' => Auth::id(),
                    'commande_id' => null,
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        $this->stockNotifications->verifierIngredient($ingredient, Auth::id());

        return back()->with('status', 'Mouvement de stock enregistré.');
    }

    public function storeRecette(Request $request, Plat $plat): RedirectResponse
    {
        $data = $request->validate([
            'ingredient_id' => ['required', 'exists:ingredients,id'],
            'quantite_utilisee' => ['required', 'numeric', 'gt:0'],
        ]);

        $existe = Recette::query()
            ->where('plat_id', $plat->id)
            ->where('ingredient_id', $data['ingredient_id'])
            ->exists();

        if ($existe) {
            return back()->with('error', 'Cet ingrédient figure déjà dans la recette de ce plat.');
        }

        Recette::query()->create([
            'plat_id' => $plat->id,
            'ingredient_id' => $data['ingredient_id'],
            'quantite_utilisee' => round((float) $data['quantite_utilisee'], 3),
        ]);

        return back()->with('status', 'Ingrédient ajouté à la recette.');
    }

    public function updateRecette(Request $request, Recette $recette): RedirectResponse
    {
        $data = $request->validate([
            'quantite_utilisee' => ['required', 'numeric', 'gt:0'],
        ]);

        $recette->update([
            'quantite_utilisee' => round((float) $data['quantite_utilisee'], 3),
        ]);

        return back()->with('status', 'Quantité de la recette mise à jour.');
    }

    public function destroyRecette(Recette $recette): RedirectResponse
    {
        $recette->delete();

        return back()->with('status', 'Ligne retirée de la recette.');
    }
}