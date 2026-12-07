<?php

namespace App\Http\Controllers\Serveur;

use App\Enums\StatutCommande;
use App\Events\StatutCommandeMisAJour;
use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\TableRestaurant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $statutsActifs = [
            StatutCommande::Recue->value,
            StatutCommande::Validee->value,
            StatutCommande::EnCours->value,
            StatutCommande::Prete->value,
        ];

        $commandes = Commande::query()
            ->with(['tableRestaurant', 'lignes.plat', 'serveur'])
            ->whereIn('statut', $statutsActifs)
            ->orderByRaw(
                "CASE WHEN statut = ? THEN 0 WHEN statut = ? THEN 1 ELSE 2 END",
                [StatutCommande::Recue->value, StatutCommande::Prete->value]
            )
            ->latest('created_at')
            ->get();

        $tablesActives = TableRestaurant::query()
            ->whereHas('commandes', function ($query) use ($statutsActifs) {
                $query->whereIn('statut', $statutsActifs);
            })
            ->count();

        $commandesEnCours = Commande::query()
            ->whereIn('statut', $statutsActifs)
            ->count();

        $platsPrets = Commande::query()
            ->where('statut', StatutCommande::Prete->value)
            ->withCount('lignes')
            ->get()
            ->sum('lignes_count');

        return view('serveur.dashboard', [
            'commandes' => $commandes,
            'tablesActives' => $tablesActives,
            'commandesEnCours' => $commandesEnCours,
            'platsPrets' => (int) $platsPrets,
        ]);
    }

    public function valider(Request $request, Commande $commande): RedirectResponse
    {
        if (! $commande->statut->peutPasserA(StatutCommande::Validee)) {
            return back()->with(
                'error',
                "La commande #{$commande->code_suivi} ne peut pas être validée depuis le statut « {$commande->statut->label()} »."
            );
        }

        $commande->update([
            'statut' => StatutCommande::Validee,
            'serveur_id' => $request->user()?->id,
            'transmise_at' => $commande->transmise_at ?? now(),
            'motif_refus' => null,
        ]);

        StatutCommandeMisAJour::dispatch($commande->fresh());

        return back()->with('status', "Commande #{$commande->code_suivi} validée.");
    }

    public function refuser(Request $request, Commande $commande): RedirectResponse
    {
        if (! $commande->statut->peutPasserA(StatutCommande::Refusee)) {
            return back()->with(
                'error',
                "La commande #{$commande->code_suivi} ne peut pas être refusée depuis le statut « {$commande->statut->label()} »."
            );
        }

        $validated = $request->validate([
            'motif_refus' => ['required', 'string', 'max:255'],
        ], [
            'motif_refus.required' => 'Veuillez renseigner un motif de refus.',
            'motif_refus.max' => 'Le motif de refus ne doit pas dépasser 255 caractères.',
        ]);

        $commande->update([
            'statut' => StatutCommande::Refusee,
            'serveur_id' => $request->user()?->id,
            'motif_refus' => trim($validated['motif_refus']),
        ]);

        StatutCommandeMisAJour::dispatch($commande->fresh());

        return back()->with('status', "Commande #{$commande->code_suivi} refusée.");
    }

    public function servir(Request $request, Commande $commande): RedirectResponse
    {
        if (! $commande->statut->peutPasserA(StatutCommande::Servie)) {
            return back()->with(
                'error',
                "La commande #{$commande->code_suivi} ne peut pas être marquée comme servie depuis le statut « {$commande->statut->label()} »."
            );
        }

        $commande->update([
            'statut' => StatutCommande::Servie,
            'serveur_id' => $commande->serveur_id ?? $request->user()?->id,
        ]);

        StatutCommandeMisAJour::dispatch($commande->fresh());

        return back()->with('status', "Commande #{$commande->code_suivi} marquée comme servie.");
    }
}