<?php

namespace App\Http\Controllers\Serveur;

use App\Enums\StatutCommande;
use App\Events\StatutCommandeMisAJour;
use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\TableRestaurant;
use App\Services\CommandeNotificationService;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;

class DashboardController extends Controller
{
    public function __construct(
        private readonly StockService $stockService,
        private readonly CommandeNotificationService $commandeNotifications
    ) {}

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

        try {
            $commandeMiseAJour = DB::transaction(function () use ($request, $commande): Commande {
                $commandeVerrouillee = Commande::query()
                    ->whereKey($commande->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (! $commandeVerrouillee->statut->peutPasserA(StatutCommande::Validee)) {
                    throw new RuntimeException(
                        "La commande #{$commandeVerrouillee->code_suivi} ne peut plus être validée."
                    );
                }

                $this->stockService->consommerPourCommande($commandeVerrouillee, $request->user()?->id);

                $commandeVerrouillee->update([
                    'statut' => StatutCommande::Validee,
                    'serveur_id' => $request->user()?->id,
                    'transmise_at' => $commandeVerrouillee->transmise_at ?? now(),
                    'motif_refus' => null,
                ]);

                return $commandeVerrouillee->fresh();
            });
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        $this->commandeNotifications->notifierNouvelleCommandeCuisine($commandeMiseAJour, $request->user()?->id);

        StatutCommandeMisAJour::dispatch($commandeMiseAJour);

        return back()->with('status', "Commande #{$commandeMiseAJour->code_suivi} validée et stock mis à jour.");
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

        $commandeMiseAJour = DB::transaction(function () use ($request, $commande, $validated): Commande {
            $commandeVerrouillee = Commande::query()
                ->whereKey($commande->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->stockService->restaurerPourCommande(
                $commandeVerrouillee,
                $request->user()?->id,
                'Refus commande'
            );

            $commandeVerrouillee->update([
                'statut' => StatutCommande::Refusee,
                'serveur_id' => $request->user()?->id,
                'motif_refus' => trim($validated['motif_refus']),
            ]);

            return $commandeVerrouillee->fresh();
        });

        StatutCommandeMisAJour::dispatch($commandeMiseAJour);

        return back()->with('status', "Commande #{$commandeMiseAJour->code_suivi} refusée.");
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