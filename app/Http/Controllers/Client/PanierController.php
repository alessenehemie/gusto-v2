<?php

namespace App\Http\Controllers\Client;

use App\Enums\StatutCommande;
use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\CommandeLigne;
use App\Models\Plat;
use App\Models\TableRestaurant;
use App\Services\CommandeNotificationService;
use App\Services\StockService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;

class PanierController extends Controller
{
    public const SESSION_KEY = 'gusto.panier';
    public const QUANTITE_MAX = 50;
    public const COMMENTAIRE_MAX = 200;

    public function __construct(
        private readonly StockService $stockService,
        private readonly CommandeNotificationService $notificationService
    ) {}

    public function ajouter(Request $request, Plat $plat): RedirectResponse
    {
        if (! $plat->disponible) {
            return back()->withErrors([
                'panier' => "Le plat « {$plat->nom} » est actuellement indisponible.",
            ]);
        }

        $validated = $request->validate([
            'quantite' => ['nullable', 'integer', 'min:1', 'max:' . self::QUANTITE_MAX],
            'commentaire' => ['nullable', 'string', 'max:' . self::COMMENTAIRE_MAX],
        ], [
            'quantite.integer' => 'La quantité doit être un nombre entier.',
            'quantite.min' => 'La quantité minimale est de 1.',
            'quantite.max' => 'La quantité maximale par plat est de ' . self::QUANTITE_MAX . '.',
            'commentaire.max' => 'Le commentaire ne doit pas dépasser ' . self::COMMENTAIRE_MAX . ' caractères.',
        ]);

        $quantiteAjoutee = (int) ($validated['quantite'] ?? 1);
        $commentaire = $this->nettoyerCommentaire($validated['commentaire'] ?? null);
        $prixUnitaire = (int) $plat->prix;

        $panier = $this->lirePanier($request);
        $cle = (string) $plat->id;

        if (isset($panier[$cle])) {
            $nouvelleQuantite = min(self::QUANTITE_MAX, (int) $panier[$cle]['quantite'] + $quantiteAjoutee);

            $panier[$cle]['nom'] = $plat->nom;
            $panier[$cle]['prix_unitaire'] = $prixUnitaire;
            $panier[$cle]['photo'] = $plat->photo;
            $panier[$cle]['quantite'] = $nouvelleQuantite;
            $panier[$cle]['sous_total'] = $nouvelleQuantite * $prixUnitaire;

            if ($request->exists('commentaire')) {
                $panier[$cle]['commentaire'] = $commentaire;
            }
        } else {
            $panier[$cle] = [
                'plat_id' => $plat->id,
                'nom' => $plat->nom,
                'prix_unitaire' => $prixUnitaire,
                'photo' => $plat->photo,
                'quantite' => $quantiteAjoutee,
                'commentaire' => $commentaire,
                'sous_total' => $quantiteAjoutee * $prixUnitaire,
            ];
        }

        $this->enregistrerPanier($request, $panier);

        return back()->with('status', "« {$plat->nom} » ajouté au panier.");
    }

    public function modifier(Request $request, Plat $plat): RedirectResponse
    {
        $validated = $request->validate([
            'quantite' => ['required', 'integer', 'min:0', 'max:' . self::QUANTITE_MAX],
            'commentaire' => ['nullable', 'string', 'max:' . self::COMMENTAIRE_MAX],
        ], [
            'quantite.required' => 'Veuillez indiquer une quantité.',
            'quantite.integer' => 'La quantité doit être un nombre entier.',
            'quantite.min' => 'La quantité ne peut pas être négative.',
            'quantite.max' => 'La quantité maximale par plat est de ' . self::QUANTITE_MAX . '.',
            'commentaire.max' => 'Le commentaire ne doit pas dépasser ' . self::COMMENTAIRE_MAX . ' caractères.',
        ]);

        $panier = $this->lirePanier($request);
        $cle = (string) $plat->id;

        if (! isset($panier[$cle])) {
            return back()->withErrors([
                'panier' => 'Ce plat ne figure plus dans votre panier.',
            ]);
        }

        $quantite = (int) $validated['quantite'];

        if ($quantite === 0) {
            unset($panier[$cle]);
            $this->enregistrerPanier($request, $panier);

            return back()->with('status', "« {$plat->nom} » retiré du panier.");
        }

        if (! $plat->disponible) {
            return back()->withErrors([
                'panier' => "Le plat « {$plat->nom} » est devenu indisponible. Vous pouvez le retirer de votre panier.",
            ]);
        }

        $prixUnitaire = (int) $plat->prix;
        $commentaire = $request->exists('commentaire')
            ? $this->nettoyerCommentaire($validated['commentaire'])
            : ($panier[$cle]['commentaire'] ?? null);

        $panier[$cle]['nom'] = $plat->nom;
        $panier[$cle]['prix_unitaire'] = $prixUnitaire;
        $panier[$cle]['photo'] = $plat->photo;
        $panier[$cle]['quantite'] = $quantite;
        $panier[$cle]['commentaire'] = $commentaire;
        $panier[$cle]['sous_total'] = $quantite * $prixUnitaire;

        $this->enregistrerPanier($request, $panier);

        return back()->with('status', "Ligne mise à jour pour « {$plat->nom} ».");
    }

    public function supprimer(Request $request, Plat $plat): RedirectResponse
    {
        $panier = $this->lirePanier($request);
        $cle = (string) $plat->id;

        if (isset($panier[$cle])) {
            unset($panier[$cle]);
            $this->enregistrerPanier($request, $panier);
        }

        return back()->with('status', "« {$plat->nom} » supprimé du panier.");
    }

    public function vider(Request $request): RedirectResponse
    {
        $request->session()->forget(self::SESSION_KEY);

        return back()->with('status', 'Le panier a été vidé.');
    }

    public function valider(Request $request): RedirectResponse
    {
        $panier = $this->lirePanier($request);

        if (empty($panier)) {
            return back()->withErrors([
                'panier' => 'Votre panier est vide. Ajoutez au moins un plat avant de valider la commande.',
            ]);
        }

        $validated = $request->validate([
            'nom_client' => ['required', 'string', 'max:50'],
            'prenom_client' => ['required', 'string', 'max:100'],
        ], [
            'nom_client.required' => 'Veuillez renseigner votre nom.',
            'nom_client.max' => 'Le nom ne doit pas dépasser 50 caractères.',
            'prenom_client.required' => 'Veuillez renseigner votre prénom.',
            'prenom_client.max' => 'Le prénom ne doit pas dépasser 100 caractères.',
        ]);

        $table = TableRestaurant::findOrFail(session('table_id'));

        $platsEnBase = Plat::query()
            ->whereIn('id', collect($panier)->pluck('plat_id')->filter()->unique())
            ->get()
            ->keyBy('id');

        $lignesAEnregistrer = [];
        $totalCommande = 0;

        foreach ($panier as $ligne) {
            $platId = (int) ($ligne['plat_id'] ?? 0);
            $plat = $platsEnBase->get($platId);

            if (! $plat || ! $plat->disponible) {
                $nomPlat = $ligne['nom'] ?? 'un plat';

                return back()->withErrors([
                    'panier' => "Le plat « {$nomPlat} » n'est plus disponible. Veuillez le retirer ou mettre à jour votre panier.",
                ]);
            }

            $quantite = max(1, min(self::QUANTITE_MAX, (int) ($ligne['quantite'] ?? 1)));
            $prixUnitaire = (int) $plat->prix;
            $sousTotal = $quantite * $prixUnitaire;
            $totalCommande += $sousTotal;

            $lignesAEnregistrer[] = [
                'plat_id' => $plat->id,
                'quantite' => $quantite,
                'prix_unitaire' => $prixUnitaire,
                'commentaire' => $this->nettoyerCommentaire($ligne['commentaire'] ?? null),
            ];
        }

        try {
            $this->stockService->verifierPourLignes($lignesAEnregistrer);
        } catch (RuntimeException $e) {
            return back()->withErrors([
                'panier' => $e->getMessage(),
            ]);
        }

        $commande = DB::transaction(function () use ($table, $validated, $totalCommande, $lignesAEnregistrer) {
            $commande = Commande::create([
                'table_restaurant_id' => $table->id,
                'nom_client' => trim($validated['nom_client']),
                'prenom_client' => trim($validated['prenom_client']),
                'code_suivi' => $this->genererCodeSuivi(),
                'statut' => StatutCommande::Recue,
                'transmise_at' => now(),
                'total' => $totalCommande,
            ]);

            foreach ($lignesAEnregistrer as $ligneData) {
                CommandeLigne::create([
                    'commande_id' => $commande->id,
                    'plat_id' => $ligneData['plat_id'],
                    'quantite' => $ligneData['quantite'],
                    'prix_unitaire' => $ligneData['prix_unitaire'],
                    'commentaire' => $ligneData['commentaire'],
                ]);
            }

            return $commande;
        });

        $this->notificationService->notifierCommandeRecueServeur($commande);

        $request->session()->forget(self::SESSION_KEY);
        $request->session()->put('gusto.dernier_code_suivi', $commande->code_suivi);

        return redirect()
            ->route('client.commande.suivi', ['code_suivi' => $commande->code_suivi])
            ->with('status', "Commande #{$commande->code_suivi} transmise pour la Table {$table->numero} !");
    }

    public function suivi(string $codeSuivi): View
    {
        $commande = Commande::query()
            ->with(['lignes.plat', 'tableRestaurant.restaurant'])
            ->where('code_suivi', $codeSuivi)
            ->firstOrFail();

        $table = $commande->tableRestaurant;

        return view('frontend.commande-suivi', [
            'table' => $table,
            'restaurant' => $table->restaurant,
            'commande' => $commande,
        ]);
    }

    public function statutJson(string $codeSuivi): JsonResponse
    {
        $commande = Commande::query()
            ->where('code_suivi', $codeSuivi)
            ->firstOrFail();

        return response()->json([
            'statut' => $commande->statut->value,
            'label' => $commande->statut->label(),
            'motif_refus' => $commande->motif_refus,
        ]);
    }

    private function genererCodeSuivi(): string
    {
        do {
            $code = 'CMD-' . strtoupper(Str::random(6));
        } while (Commande::where('code_suivi', $code)->exists());

        return $code;
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function lirePanier(Request $request): array
    {
        /** @var array<string, array<string, mixed>> $panier */
        $panier = $request->session()->get(self::SESSION_KEY, []);

        return is_array($panier) ? $panier : [];
    }

    /**
     * @param  array<string, array<string, mixed>>  $panier
     */
    private function enregistrerPanier(Request $request, array $panier): void
    {
        $request->session()->put(self::SESSION_KEY, $panier);
    }

    private function nettoyerCommentaire(?string $commentaire): ?string
    {
        if ($commentaire === null) {
            return null;
        }

        $texte = trim(preg_replace('/\s+/', ' ', $commentaire) ?? $commentaire);

        return $texte === '' ? null : $texte;
    }
}