@extends('layouts.admin')

@section('title', "Journal d'audit — GUSTO")

@section('content')
@php
    $libellesActions = [
        'plat.created' => 'Création de plat',
        'plat.updated' => 'Modification de plat',
        'plat.deleted' => 'Suppression de plat',
        'categorie.created' => 'Création de catégorie',
        'categorie.updated' => 'Modification de catégorie',
        'categorie.deleted' => 'Suppression de catégorie',
        'stock.adjusted' => 'Ajustement de stock',
        'ingredient.created' => 'Ajout d’ingrédient',
        'ingredient.updated' => 'Modification d’ingrédient',
        'ingredient.deleted' => 'Suppression d’ingrédient',
        'recette.created' => 'Ajout de recette',
        'recette.updated' => 'Modification de recette',
        'recette.deleted' => 'Suppression de recette',
        'table.created' => 'Création de table',
        'table.updated' => 'Modification de table',
        'table.deleted' => 'Suppression de table',
    ];

    $libellesEntites = [
        'App\\Models\\Plat' => 'Plat',
        'App\\Models\\Categorie' => 'Catégorie',
        'App\\Models\\Ingredient' => 'Ingrédient',
        'App\\Models\\Recette' => 'Recette',
        'App\\Models\\TableRestaurant' => 'Table',
        'App\\Models\\Commande' => 'Commande',
        'App\\Models\\User' => 'Utilisateur',
    ];

    $labelsChamps = [
        'nom' => 'Nom',
        'prix' => 'Prix',
        'photo' => 'Photo',
        'disponible' => 'Disponibilité',
        'description' => 'Description',
        'categorie_id' => 'Catégorie',
        'quantite' => 'Quantité',
        'stock' => 'Stock',
        'seuil_alerte' => 'Seuil d’alerte',
        'unite' => 'Unité',
        'numero' => 'Numéro',
        'capacite' => 'Capacité',
        'actif' => 'Statut',
    ];

    $traduireEntite = function (?string $entite) use ($libellesEntites): string {
        if (!$entite) {
            return '—';
        }
        return $libellesEntites[$entite] ?? class_basename($entite);
    };
@endphp

<div class="container-fluid py-2 py-md-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
        <div>
            <h1 class="h4 mb-1">Journal d'audit</h1>
            <p class="text-muted small mb-0">Traçabilité des actions effectuées dans le back-office.</p>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">Filtres</div>
        <div class="card-body">
            <form action="{{ route('admin.audit.index') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small">Entité</label>
                    <select name="entite" class="form-select form-select-sm">
                        <option value="">Toutes les entités</option>
                        @foreach ($entites as $itemEntite)
                            <option value="{{ $itemEntite }}" {{ ($entite ?? '') === $itemEntite ? 'selected' : '' }}>
                                {{ $traduireEntite($itemEntite) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label small">Action</label>
                    <input type="text"
                           name="action"
                           value="{{ $action ?? '' }}"
                           class="form-control form-control-sm"
                           placeholder="Ex. plat.updated, stock, creation...">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-sm btn-primary flex-grow-1">Filtrer</button>
                    <a href="{{ route('admin.audit.index') }}" class="btn btn-sm btn-outline-secondary">Réinitialiser</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Événements enregistrés ({{ $logs->total() }})</div>
        <div class="table-responsive">
            <table class="table table-sm table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Utilisateur</th>
                        <th>Action</th>
                        <th>Entité</th>
                        <th>ID</th>
                        <th>Détails des modifications</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        @php
                            $actionLabel = $libellesActions[$log->action] ?? ucfirst(str_replace(['.', '_'], ' ', $log->action));
                            $entiteLabel = $traduireEntite($log->entite);

                            $avant = is_array($log->avant) ? $log->avant : (json_decode($log->avant ?? '[]', true) ?: []);
                            $apres = is_array($log->apres) ? $log->apres : (json_decode($log->apres ?? '[]', true) ?: []);

                            $changements = [];
                            foreach ($labelsChamps as $cle => $label) {
                                $aChampsAvant = array_key_exists($cle, $avant);
                                $aChampsApres = array_key_exists($cle, $apres);

                                if (!$aChampsAvant && !$aChampsApres) {
                                    continue;
                                }

                                $oldVal = $avant[$cle] ?? null;
                                $newVal = $apres[$cle] ?? null;

                                if ($oldVal !== $newVal) {
                                    if ($cle === 'disponible') {
                                        $oldTxt = $oldVal ? 'Disponible' : 'Indisponible';
                                        $newTxt = $newVal ? 'Disponible' : 'Indisponible';
                                    } elseif ($cle === 'actif') {
                                        $oldTxt = $oldVal ? 'Actif' : 'Inactif';
                                        $newTxt = $newVal ? 'Actif' : 'Inactif';
                                    } elseif ($cle === 'prix') {
                                        $oldTxt = $oldVal !== null ? number_format((float) $oldVal, 0, ',', ' ') . ' FCFA' : 'Non défini';
                                        $newTxt = $newVal !== null ? number_format((float) $newVal, 0, ',', ' ') . ' FCFA' : 'Non défini';
                                    } elseif ($cle === 'photo') {
                                        $oldTxt = $oldVal ? 'Photo existante' : 'Aucune photo';
                                        $newTxt = $newVal ? 'Photo ajoutée/mise à jour' : 'Photo supprimée';
                                    } else {
                                        $oldTxt = ($oldVal !== null && $oldVal !== '') ? (string) $oldVal : 'Vide';
                                        $newTxt = ($newVal !== null && $newVal !== '') ? (string) $newVal : 'Vide';
                                    }

                                    $changements[] = "{$label} : {$oldTxt} → {$newTxt}";
                                }
                            }

                            $titreElement = $apres['nom'] ?? ($avant['nom'] ?? ($apres['titre'] ?? ($avant['titre'] ?? null)));
                        @endphp
                        <tr>
                            <td class="text-nowrap">{{ optional($log->created_at)->format('d/m/Y H:i:s') ?? '—' }}</td>
                            <td>{{ $log->user->name ?? ($log->user_id ? ('Utilisateur #' . $log->user_id) : 'Système') }}</td>
                            <td><span class="badge bg-secondary">{{ $actionLabel }}</span></td>
                            <td>{{ $entiteLabel }}</td>
                            <td>{{ $log->entite_id ?? '—' }}</td>
                            <td style="min-width: 260px;">
                                @if ($titreElement)
                                    <div class="fw-semibold small mb-1">{{ $titreElement }}</div>
                                @endif

                                @if (count($changements) > 0)
                                    <ul class="list-unstyled small mb-0">
                                        @foreach ($changements as $changement)
                                            <li>• {{ $changement }}</li>
                                        @endforeach
                                    </ul>
                                @elseif (!empty($avant) || !empty($apres))
                                    <span class="text-muted small">Mise à jour enregistrée</span>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                            <td class="text-nowrap small text-muted">{{ $log->adresse_ip ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Aucun événement d'audit enregistré pour le moment.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($logs->hasPages())
            <div class="card-footer">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection