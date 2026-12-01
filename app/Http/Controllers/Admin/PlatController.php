<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use App\Models\JournalAudit;
use App\Models\Plat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PlatController extends Controller
{
    public function index(): View
    {
        $plats = Plat::with('categorie')
            ->orderBy('categorie_id')
            ->orderBy('nom')
            ->get();

        return view('admin.plats.index', compact('plats'));
    }

    public function create(): View
    {
        $categories = Categorie::orderBy('ordre_affichage')
            ->orderBy('nom')
            ->get();

        return view('admin.plats.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'categorie_id' => ['required', 'integer', 'exists:categories,id'],
            'nom' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'prix' => ['required', 'integer', 'min:0'],
            'photo' => ['nullable', 'image', 'max:2048'],
            'disponible' => ['nullable', 'boolean'],
        ]);

        $data = [
            'categorie_id' => $validated['categorie_id'],
            'nom' => $validated['nom'],
            'description' => $validated['description'] ?? null,
            'prix' => $validated['prix'],
            'disponible' => $request->boolean('disponible'),
        ];

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('plats', 'public');
        }

        $plat = Plat::create($data);

        $this->enregistrerAudit('plat.created', $plat, null, $plat->toArray());

        return redirect()
            ->route('admin.plats.index')
            ->with('status', 'Plat créé.');
    }

    public function edit(Plat $plat): View
    {
        $categories = Categorie::orderBy('ordre_affichage')
            ->orderBy('nom')
            ->get();

        return view('admin.plats.edit', compact('plat', 'categories'));
    }

    public function update(Request $request, Plat $plat): RedirectResponse
    {
        $validated = $request->validate([
            'categorie_id' => ['required', 'integer', 'exists:categories,id'],
            'nom' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'prix' => ['required', 'integer', 'min:0'],
            'photo' => ['nullable', 'image', 'max:2048'],
            'disponible' => ['nullable', 'boolean'],
        ]);

        $anciennes = $plat->toArray();

        $data = [
            'categorie_id' => $validated['categorie_id'],
            'nom' => $validated['nom'],
            'description' => $validated['description'] ?? null,
            'prix' => $validated['prix'],
            'disponible' => $request->boolean('disponible'),
        ];

        if ($request->hasFile('photo')) {
            if ($plat->photo) {
                Storage::disk('public')->delete($plat->photo);
            }
            $data['photo'] = $request->file('photo')->store('plats', 'public');
        }

        $plat->update($data);

        $this->enregistrerAudit('plat.updated', $plat, $anciennes, $plat->fresh()->toArray());

        return redirect()
            ->route('admin.plats.index')
            ->with('status', 'Plat mis à jour.');
    }

    public function destroy(Plat $plat): RedirectResponse
    {
        if ($plat->commandeLignes()->exists()) {
            return back()->withErrors([
                'plat' => 'Impossible de supprimer ce plat car il figure déjà sur des commandes.',
            ]);
        }

        $anciennes = $plat->toArray();
        $anciennePhoto = $plat->photo;

        $plat->delete();

        if ($anciennePhoto) {
            Storage::disk('public')->delete($anciennePhoto);
        }

        $this->enregistrerAudit('plat.deleted', $plat, $anciennes, null);

        return redirect()
            ->route('admin.plats.index')
            ->with('status', 'Plat supprimé.');
    }

    public function toggleDisponibilite(Plat $plat): RedirectResponse
    {
        $anciennes = $plat->toArray();

        $plat->update([
            'disponible' => ! $plat->disponible,
        ]);

        $this->enregistrerAudit('plat.disponibilite', $plat, $anciennes, $plat->fresh()->toArray());

        return back()->with('status', 'Disponibilité du plat mise à jour.');
    }

    private function enregistrerAudit(string $action, Plat $plat, ?array $anciennes, ?array $nouvelles): void
    {
        JournalAudit::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'entite' => Plat::class,
            'entite_id' => $plat->id,
            'avant' => $anciennes,
            'apres' => $nouvelles,
            'adresse_ip' => request()->ip(),
        ]);
    }
}