<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Plat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PanierController extends Controller
{
    public const SESSION_KEY = 'gusto.panier';
    public const QUANTITE_MAX = 50;
    public const COMMENTAIRE_MAX = 200;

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

            // Si un commentaire est soumis lors de l'ajout, on met à jour la consigne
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