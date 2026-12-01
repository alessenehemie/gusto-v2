<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use App\Models\JournalAudit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class CategorieController extends Controller
{
    public function index(): View
    {
        $categories = Categorie::withCount('plats')
            ->orderBy('ordre_affichage')
            ->orderBy('nom')
            ->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:120'],
            'ordre_affichage' => ['required', 'integer', 'min:0'],
        ]);

        $categorie = Categorie::create($validated);

        $this->enregistrerAudit('categorie.created', $categorie, null, $categorie->toArray());

        return redirect()
            ->route('admin.categories.index')
            ->with('status', 'Catégorie créée.');
    }

    public function edit(Categorie $categorie): View
    {
        return view('admin.categories.edit', compact('categorie'));
    }

    public function update(Request $request, Categorie $categorie): RedirectResponse
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:120'],
            'ordre_affichage' => ['required', 'integer', 'min:0'],
        ]);

        $anciennes = $categorie->toArray();
        $categorie->update($validated);

        $this->enregistrerAudit('categorie.updated', $categorie, $anciennes, $categorie->fresh()->toArray());

        return redirect()
            ->route('admin.categories.index')
            ->with('status', 'Catégorie mise à jour.');
    }

    public function destroy(Categorie $categorie): RedirectResponse
    {
        if ($categorie->plats()->exists()) {
            return back()->withErrors([
                'categorie' => 'Impossible de supprimer cette catégorie car des plats y sont rattachés.',
            ]);
        }

        $anciennes = $categorie->toArray();
        $categorie->delete();

        $this->enregistrerAudit('categorie.deleted', $categorie, $anciennes, null);

        return redirect()
            ->route('admin.categories.index')
            ->with('status', 'Catégorie supprimée.');
    }

   private function enregistrerAudit(string $action, Categorie $categorie, ?array $anciennes, ?array $nouvelles): void
    {
        JournalAudit::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'entite' => Categorie::class,
            'entite_id' => $categorie->id,
            'avant' => $anciennes,
            'apres' => $nouvelles,
            'adresse_ip' => request()->ip(),
        ]);
    }
}