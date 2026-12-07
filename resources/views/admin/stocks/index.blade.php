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
               class="btn btn-sm {{ empty($filtre) ? 'btn-dark text-white' : 'btn-dark bg-opacity-10 text-dark border-dark' }}">
                Tous ({{ $ingredients->count() }})
            </a>
            <a href="{{ route('admin.stocks.index', ['filtre' => 'alerte']) }}"
               class="btn btn-sm {{ ($filtre ?? '') === 'alerte' ? 'btn-danger text-white' : 'btn-danger bg-opacity-10 text-danger border-danger' }}">
                Sous seuil ({{ $alertesSeuilCount }})
            </a>
            <a href="{{ route('admin.stocks.index', ['filtre' => 'peremption']) }}"
               class="btn btn-sm {{ ($filtre ?? '') === 'peremption' ? 'btn-warning text-dark' : 'btn-warning bg-opacity-15 text-dark border-warning' }}">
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

    {{-- 1. Ajouter un ingrédient --}}
    <div class="card mb-4">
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

    {{-- 2. Liste des ingrédients & ajustements --}}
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
                        <th>Ajustement / Entrée</th>
                        <th>Modifier</th>
                        <th>Supprimer</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ingredients as $ing)
                        @php
                            $estSousSeuil = (float) $ing->quantite_stock <= (float) $ing->seuil_min;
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
                            <td>{{ $ing->date_peremption ? \Illuminate\Support\Carbon::parse($ing->date_peremption)->format('d/m/Y') : '—' }}</td>
                            <td>
                                <form action="{{ route('admin.ingredients.ajustement', $ing) }}" method="POST" class="d-flex flex-wrap gap-1">
                                    @csrf
                                    <select name="type" class="form-select form-select-sm" style="width: 95px;">
                                        <option value="entree">+ Entrée</option>
                                        <option value="sortie">- Sortie</option>
                                    </select>
                                    <input type="number" step="0.001" min="0.001" name="quantite" class="form-control form-control-sm" style="width: 90px;" placeholder="Qté" required>
                                    <input type="text" name="motif" class="form-control form-control-sm" style="width: 140px;" placeholder="Motif (ex. Livraison)" required>
                                    <button type="submit" class="btn btn-sm btn-success">OK</button>
                                </form>
                            </td>
                            <td>
                                <form action="{{ route('admin.ingredients.update', $ing) }}" method="POST" class="d-flex flex-wrap gap-1">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="nom" value="{{ $ing->nom }}" class="form-control form-control-sm" style="width: 120px;" required>
                                    <input type="text" name="unite" value="{{ $ing->unite }}" class="form-control form-control-sm" style="width: 75px;" required>
                                    <input type="number" step="0.001" min="0" name="seuil_min" value="{{ $ing->seuil_min }}" class="form-control form-control-sm" style="width: 80px;" required>
                                    <input type="date" name="date_peremption" value="{{ $ing->date_peremption ? \Illuminate\Support\Carbon::parse($ing->date_peremption)->format('Y-m-d') : '' }}" class="form-control form-control-sm" style="width: 130px;">
                                    <button type="submit" class="btn btn-sm btn-outline-primary">Sauver</button>
                                </form>
                            </td>
                            <td>
                                <form action="{{ route('admin.ingredients.destroy', $ing) }}" method="POST" onsubmit="return confirm('Supprimer cet ingrédient ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Suppr.</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-3">Aucun ingrédient trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- 3. Recettes par plat --}}
    <div class="card mb-4">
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
                                                <form action="{{ route('admin.recettes.update', $rec) }}" method="POST" class="d-flex flex-wrap gap-1 align-items-center">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="number" step="0.001" min="0.001" name="quantite_utilisee" value="{{ $rec->quantite_utilisee }}" class="form-control form-control-sm" style="width: 85px;" required>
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

    {{-- 4. Historique des mouvements de stock --}}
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
@endsection