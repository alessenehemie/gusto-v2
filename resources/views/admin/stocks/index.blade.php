@extends('layouts.admin')

@section('title', 'Gestion des stocks & recettes — GUSTO')

@section('content')
<div class="container-fluid py-2 py-md-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
        <div>
            <h1 class="h4 mb-1">Gestion des stocks &amp; recettes</h1>
            <p class="text-muted small mb-0">Suivi des ingrédients, alertes de seuil/péremption, mouvements et recettes par plat.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('admin.stocks.index') }}"
               class="btn btn-sm {{ empty($filtre) ? 'btn-dark text-white' : 'btn-outline-dark' }}">
                Tous ({{ $ingredients->count() }})
            </a>
            <a href="{{ route('admin.stocks.index', ['filtre' => 'alerte']) }}"
               class="btn btn-sm {{ ($filtre ?? '') === 'alerte' ? 'btn-danger text-white' : 'btn-outline-danger' }}">
                Sous seuil ({{ $alertesSeuilCount }})
            </a>
            <a href="{{ route('admin.stocks.index', ['filtre' => 'peremption']) }}"
               class="btn btn-sm {{ ($filtre ?? '') === 'peremption' ? 'btn-warning text-dark' : 'btn-outline-warning text-dark' }}">
                Péremption ≤ 7j ({{ $alertesPeremptionCount }})
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <ul class="nav nav-tabs mb-4" id="stocksRecettesTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-semibold" id="tab-stock-btn" data-bs-toggle="tab" data-bs-target="#pane-stock" type="button" role="tab">
                Stock &amp; mouvements
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-semibold" id="tab-recettes-btn" data-bs-toggle="tab" data-bs-target="#pane-recettes" type="button" role="tab">
                Recettes par plat ({{ $plats->count() }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-semibold" id="tab-nouvel-btn" data-bs-toggle="tab" data-bs-target="#pane-nouvel" type="button" role="tab">
                + Nouvel ingrédient
            </button>
        </li>
    </ul>

    <div class="tab-content" id="stocksRecettesTabsContent">
        {{-- ONGLET 1 : STOCK & MOUVEMENTS --}}
        <div class="tab-pane fade show active" id="pane-stock" role="tabpanel">
            <div class="card mb-4">
                <div class="card-header fw-semibold">Stock des ingrédients</div>
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Ingrédient</th>
                                <th>Stock actuel</th>
                                <th>Seuil min</th>
                                <th>Péremption</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($ingredients as $ing)
                                @php
                                    $estSousSeuil = (float) $ing->quantite_stock <= (float) $ing->seuil_min;
                                    $datePermFormatted = $ing->date_peremption ? \Illuminate\Support\Carbon::parse($ing->date_peremption)->format('d/m/Y') : '—';
                                    $datePermInput = $ing->date_peremption ? \Illuminate\Support\Carbon::parse($ing->date_peremption)->format('Y-m-d') : '';
                                @endphp
                                <tr class="{{ $estSousSeuil ? 'table-warning' : '' }}">
                                    <td class="fw-semibold">
                                        {{ $ing->nom }}
                                        @if ($estSousSeuil)
                                            <span class="badge bg-danger ms-1">Alerte</span>
                                        @endif
                                    </td>
                                    <td>{{ number_format((float) $ing->quantite_stock, 3, '.', ' ') }} {{ $ing->unite }}</td>
                                    <td>{{ number_format((float) $ing->seuil_min, 3, '.', ' ') }} {{ $ing->unite }}</td>
                                    <td>{{ $datePermFormatted }}</td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-1">
                                            <button type="button"
                                                    class="btn btn-sm btn-success"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalAjustement"
                                                    data-action="{{ route('admin.ingredients.ajustement', $ing) }}"
                                                    data-nom="{{ $ing->nom }}"
                                                    data-unite="{{ $ing->unite }}">
                                                Ajuster
                                            </button>
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-primary"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalModifier"
                                                    data-action="{{ route('admin.ingredients.update', $ing) }}"
                                                    data-nom="{{ $ing->nom }}"
                                                    data-unite="{{ $ing->unite }}"
                                                    data-seuil="{{ $ing->seuil_min }}"
                                                    data-peremption="{{ $datePermInput }}">
                                                Modifier
                                            </button>
                                            <form action="{{ route('admin.ingredients.destroy', $ing) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cet ingrédient ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Suppr.</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">Aucun ingrédient trouvé.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header fw-semibold">Derniers mouvements de stock (mouvements_stock)</div>
                <div class="table-responsive">
                    <table class="table table-sm table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Ingrédient</th>
                                <th>Type</th>
                                <th>Quantité</th>
                                <th>Motif</th>
                                <th>Commande</th>
                                <th>Utilisateur</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($mouvements as $mvt)
                                <tr>
                                    <td>{{ $mvt->created_at }}</td>
                                    <td>{{ $mvt->ingredient->nom ?? ('#' . $mvt->ingredient_id) }}</td>
                                    <td>
                                        <span class="badge {{ $mvt->type === 'entree' ? 'bg-success' : 'bg-warning text-dark' }}">
                                            {{ $mvt->type }}
                                        </span>
                                    </td>
                                    <td>{{ number_format((float) $mvt->quantite, 3, '.', ' ') }}</td>
                                    <td>{{ $mvt->motif }}</td>
                                    <td>{{ $mvt->commande_id ? ('#' . $mvt->commande_id) : '—' }}</td>
                                    <td>{{ $mvt->user->name ?? ($mvt->user_id ? ('#' . $mvt->user_id) : '—') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-3">Aucun mouvement enregistré.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- ONGLET 2 : RECETTES PAR PLAT --}}
        <div class="tab-pane fade" id="pane-recettes" role="tabpanel">
            <div class="card">
                <div class="card-header fw-semibold">Recettes par plat</div>
                <div class="card-body">
                    @foreach ($plats as $plat)
                        <div class="border rounded p-3 mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <strong>{{ $plat->nom }}</strong>
                                <span class="badge bg-secondary">{{ $plat->recettes->count() }} ingrédient(s)</span>
                            </div>

                            @if ($plat->recettes->isNotEmpty())
                                <div class="table-responsive mb-2">
                                    <table class="table table-sm mb-0">
                                        <thead>
                                            <tr>
                                                <th>Ingrédient</th>
                                                <th>Quantité / portion</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($plat->recettes as $rec)
                                                <tr>
                                                    <td>{{ $rec->ingredient->nom ?? ('#' . $rec->ingredient_id) }}</td>
                                                    <td>
                                                        <form action="{{ route('admin.recettes.update', $rec) }}" method="POST" class="d-flex gap-1 align-items-center">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="number" step="0.001" min="0.001" name="quantite_utilisee" value="{{ $rec->quantite_utilisee }}" class="form-control form-control-sm" style="width: 90px;" required>
                                                            <span class="small text-muted">{{ $rec->ingredient->unite ?? '' }}</span>
                                                            <button type="submit" class="btn btn-sm btn-outline-primary">MAJ</button>
                                                        </form>
                                                    </td>
                                                    <td>
                                                        <form action="{{ route('admin.recettes.destroy', $rec) }}" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger">Retirer</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif

                            <form action="{{ route('admin.plats.recettes.store', $plat) }}" method="POST" class="row g-2 align-items-end">
                                @csrf
                                <div class="col-md-6">
                                    <label class="form-label small mb-1">Ajouter un ingrédient</label>
                                    <select name="ingredient_id" class="form-select form-select-sm" required>
                                        <option value="">-- Choisir un ingrédient --</option>
                                        @foreach ($ingredients as $ingOption)
                                            <option value="{{ $ingOption->id }}">{{ $ingOption->nom }} ({{ $ingOption->unite }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small mb-1">Quantité utilisée / portion</label>
                                    <input type="number" step="0.001" min="0.001" name="quantite_utilisee" class="form-control form-control-sm" required placeholder="Ex. 0.250">
                                </div>
                                <div class="col-md-2 d-grid">
                                    <button type="submit" class="btn btn-sm btn-dark">+ Ajouter</button>
                                </div>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ONGLET 3 : NOUVEL INGRÉDIENT --}}
        <div class="tab-pane fade" id="pane-nouvel" role="tabpanel">
            <div class="card">
                <div class="card-header fw-semibold">Nouvel ingrédient</div>
                <div class="card-body">
                    <form action="{{ route('admin.ingredients.store') }}" method="POST" class="row g-2 align-items-end">
                        @csrf
                        <div class="col-md-3">
                            <label class="form-label small">Nom</label>
                            <input type="text" name="nom" class="form-control form-control-sm" required placeholder="Ex. Tomates fraîches">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small">Unité</label>
                            <input type="text" name="unite" class="form-control form-control-sm" required placeholder="kg, portion, pièce">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small">Stock initial</label>
                            <input type="number" step="0.001" min="0" name="quantite_stock" class="form-control form-control-sm" value="0" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small">Seuil min</label>
                            <input type="number" step="0.001" min="0" name="seuil_min" class="form-control form-control-sm" value="0" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small">Péremption</label>
                            <input type="date" name="date_peremption" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-1 d-grid">
                            <button type="submit" class="btn btn-sm btn-primary">Ajouter</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL AJUSTEMENT STOCK --}}
<div class="modal fade" id="modalAjustement" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="formAjustement" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Ajuster le stock — <span id="ajustNom"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Type de mouvement</label>
                    <select name="type" class="form-select">
                        <option value="entree">+ Entrée</option>
                        <option value="sortie">- Sortie</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Quantité (<span id="ajustUnite"></span>)</label>
                    <input type="number" step="0.001" min="0.001" name="quantite" class="form-control" required>
                </div>
                <div class="mb-0">
                    <label class="form-label">Motif</label>
                    <input type="text" name="motif" class="form-control" placeholder="Ex. Livraison, Périmé..." required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-success">Valider</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL MODIFIER INGRÉDIENT --}}
<div class="modal fade" id="modalModifier" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="formModifier" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title">Modifier l'ingrédient</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nom</label>
                    <input type="text" id="modNom" name="nom" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Unité</label>
                    <input type="text" id="modUnite" name="unite" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Seuil min</label>
                    <input type="number" step="0.001" min="0" id="modSeuil" name="seuil_min" class="form-control" required>
                </div>
                <div class="mb-0">
                    <label class="form-label">Péremption</label>
                    <input type="date" id="modPeremption" name="date_peremption" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-primary">Sauver</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalAjust = document.getElementById('modalAjustement');
    if (modalAjust) {
        modalAjust.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            document.getElementById('formAjustement').action = btn.getAttribute('data-action');
            document.getElementById('ajustNom').textContent = btn.getAttribute('data-nom');
            document.getElementById('ajustUnite').textContent = btn.getAttribute('data-unite');
        });
    }

    const modalMod = document.getElementById('modalModifier');
    if (modalMod) {
        modalMod.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            document.getElementById('formModifier').action = btn.getAttribute('data-action');
            document.getElementById('modNom').value = btn.getAttribute('data-nom');
            document.getElementById('modUnite').value = btn.getAttribute('data-unite');
            document.getElementById('modSeuil').value = btn.getAttribute('data-seuil');
            document.getElementById('modPeremption').value = btn.getAttribute('data-peremption');
        });
    }
});
</script>
@endsection