<?php

namespace App\Http\Controllers\Cuisinier;

use App\Enums\StatutCommande;
use App\Events\StatutCommandeMisAJour;
use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Services\CommandeNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly CommandeNotificationService $commandeNotifications
    ) {}

    public function index(): View
    {
        $statutsCuisine = [
            StatutCommande::Validee->value,
            StatutCommande::EnCours->value,
            StatutCommande::Prete->value,
        ];

        $commandes = Commande::query()
            ->with(['tableRestaurant', 'lignes.plat', 'cuisinier'])
            ->whereIn('statut', $statutsCuisine)
            ->orderByRaw(
                'CASE WHEN statut = ? THEN 0 WHEN statut = ? THEN 1 ELSE 2 END',
                [
                    StatutCommande::Validee->value,
                    StatutCommande::EnCours->value,
                ]
            )
            ->oldest('created_at')
            ->get();

        $enAttenteCount = Commande::query()
            ->where('statut', StatutCommande::Validee->value)
            ->count();

        $enPreparationCount = Commande::query()
            ->where('statut', StatutCommande::EnCours->value)
            ->count();

        $pretesCount = Commande::query()
            ->where('statut', StatutCommande::Prete->value)
            ->count();

        return view('cuisinier.index', [
            'commandes' => $commandes,
            'enAttenteCount' => $enAttenteCount,
            'enPreparationCount' => $enPreparationCount,
            'pretesCount' => $pretesCount,
        ]);
    }

    public function preparer(Request $request, Commande $commande): RedirectResponse
    {
        if (! $commande->statut->peutPasserA(StatutCommande::EnCours)) {
            return back()->with(
                'error',
                "La commande #{$commande->code_suivi} ne peut pas passer en préparation depuis le statut « {$commande->statut->label()} »."
            );
        }

        $commande->update([
            'statut' => StatutCommande::EnCours,
            'cuisinier_id' => $request->user()?->id,
        ]);

        StatutCommandeMisAJour::dispatch($commande->fresh());

        return back()->with('status', "Préparation lancée pour la commande #{$commande->code_suivi}.");
    }

    public function pret(Request $request, Commande $commande): RedirectResponse
    {
        if (! $commande->statut->peutPasserA(StatutCommande::Prete)) {
            return back()->with(
                'error',
                "La commande #{$commande->code_suivi} ne peut pas être marquée prête depuis le statut « {$commande->statut->label()} »."
            );
        }

        $commande->update([
            'statut' => StatutCommande::Prete,
            'cuisinier_id' => $commande->cuisinier_id ?? $request->user()?->id,
        ]);

        $commandeMiseAJour = $commande->fresh();

        $this->commandeNotifications->notifierCommandePreteServeur(
            $commandeMiseAJour,
            $request->user()?->id
        );

        StatutCommandeMisAJour::dispatch($commandeMiseAJour);

        return back()->with('status', "Commande #{$commandeMiseAJour->code_suivi} marquée comme prête.");
    }
}