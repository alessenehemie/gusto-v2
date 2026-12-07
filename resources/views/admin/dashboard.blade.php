@extends('layouts.admin')

@section('title', 'Tableau de bord')

@push('header-actions')
    @if (Route::has('admin.plats.create'))
        <a href="{{ route('admin.plats.create') }}"
           class="btn btn-sm"
           style="background-color: var(--gusto-accent); color: #fff; font-weight: 600; border-radius: 10px; min-height: 40px; display: inline-flex; align-items: center; gap: 0.4rem;">
            <i class="bi bi-plus-lg" aria-hidden="true"></i>
            <span>Nouveau plat</span>
        </a>
    @endif
@endpush

@push('styles')
<style>
    /* Mode jour par défaut */
    .admin-dash-hero,
    .admin-kpi-card,
    .admin-quick-card,
    .admin-panel {
        background-color: rgba(255, 255, 255, 0.95);
        border: 1px solid var(--gusto-border, #e5dfd5);
        color: #1f1d1b;
    }

    .admin-dash-hero {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.96), rgba(248, 244, 238, 0.94));
        border-radius: 16px;
        padding: 1.35rem 1.5rem;
        margin-bottom: 1.5rem;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }

    .admin-dash-hero__title {
        margin: 0 0 0.25rem;
        font-size: 1.35rem;
        font-weight: 800;
        color: #1f1d1b;
    }

    .admin-dash-hero__sub,
    .admin-kpi-label,
    .admin-quick-card__desc {
        color: #5c534a;
    }

    .admin-dash-hero__sub {
        margin: 0;
        font-size: 0.9rem;
    }

    .admin-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .admin-kpi-card {
        border-radius: 14px;
        padding: 1.1rem 1.25rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 0.65rem;
    }

    .admin-kpi-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
    }

    .admin-kpi-label {
        font-size: 0.76rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }

    .admin-kpi-icon {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(242, 177, 56, 0.16);
        color: #b4690e;
        font-size: 1rem;
    }

    .admin-kpi-value {
        font-size: 1.75rem;
        font-weight: 800;
        color: #1f1d1b;
        line-height: 1.1;
    }

    .admin-quick-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .admin-quick-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 1rem 1.15rem;
        border-radius: 14px;
        text-decoration: none;
        transition: border-color 0.15s ease, transform 0.15s ease, background-color 0.15s ease;
    }

    .admin-quick-card:hover {
        color: #1f1d1b;
        background-color: #ffffff;
        border-color: rgba(230, 74, 25, 0.55);
        transform: translateY(-1px);
    }

    .admin-quick-card__title {
        font-weight: 700;
        font-size: 0.95rem;
        color: #1f1d1b;
    }

    .admin-quick-card__desc {
        font-size: 0.8rem;
    }

    .admin-panel {
        border-radius: 14px;
        overflow: hidden;
    }

    .admin-panel__head {
        padding: 0.95rem 1.25rem;
        border-bottom: 1px solid var(--gusto-border, #e5dfd5);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
    }

    .admin-panel__title {
        margin: 0;
        font-size: 0.95rem;
        font-weight: 700;
        color: #1f1d1b;
    }

    .admin-mini-table {
        width: 100%;
        border-collapse: collapse;
        color: #1f1d1b;
    }

    .admin-mini-table th {
        background-color: #f4efe8;
        color: #5c534a;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        padding: 0.7rem 1.15rem;
        border-bottom: 1px solid var(--gusto-border, #e5dfd5);
    }

    .admin-mini-table td {
        padding: 0.75rem 1.15rem;
        border-bottom: 1px solid var(--gusto-border, #e5dfd5);
        vertical-align: middle;
        font-size: 0.9rem;
    }

    .admin-mini-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* Mode nuit (si .dark ou [data-theme="dark"] est présent sur html ou body) */
    html.dark .admin-dash-hero,
    body.dark .admin-dash-hero,
    [data-theme="dark"] .admin-dash-hero {
        background: linear-gradient(135deg, rgba(31, 27, 23, 0.92), rgba(40, 35, 30, 0.86));
        color: var(--gusto-cream);
    }

    html.dark .admin-kpi-card,
    body.dark .admin-kpi-card,
    [data-theme="dark"] .admin-kpi-card,
    html.dark .admin-quick-card,
    body.dark .admin-quick-card,
    [data-theme="dark"] .admin-quick-card,
    html.dark .admin-panel,
    body.dark .admin-panel,
    [data-theme="dark"] .admin-panel {
        background-color: rgba(31, 27, 23, 0.92);
        color: var(--gusto-ink);
    }

    html.dark .admin-dash-hero__title,
    body.dark .admin-dash-hero__title,
    [data-theme="dark"] .admin-dash-hero__title,
    html.dark .admin-panel__title,
    body.dark .admin-panel__title,
    [data-theme="dark"] .admin-panel__title,
    html.dark .admin-quick-card__title,
    body.dark .admin-quick-card__title,
    [data-theme="dark"] .admin-quick-card__title,
    html.dark .admin-kpi-value,
    body.dark .admin-kpi-value,
    [data-theme="dark"] .admin-kpi-value {
        color: var(--gusto-cream);
    }

    html.dark .admin-dash-hero__sub,
    body.dark .admin-dash-hero__sub,
    [data-theme="dark"] .admin-dash-hero__sub,
    html.dark .admin-kpi-label,
    body.dark .admin-kpi-label,
    [data-theme="dark"] .admin-kpi-label,
    html.dark .admin-quick-card__desc,
    body.dark .admin-quick-card__desc,
    [data-theme="dark"] .admin-quick-card__desc {
        color: var(--gusto-muted);
    }

    html.dark .admin-mini-table,
    body.dark .admin-mini-table,
    [data-theme="dark"] .admin-mini-table {
        color: var(--gusto-ink);
    }

    html.dark .admin-mini-table th,
    body.dark .admin-mini-table th,
    [data-theme="dark"] .admin-mini-table th {
        background-color: var(--gusto-surface-2);
        color: var(--gusto-muted);
    }
</style>
@endpush

@section('content')
    @php
        $categoriesCount = $categoriesCount ?? (\Illuminate\Support\Facades\Schema::hasTable('categories') ? \App\Models\Categorie::count() : 0);
        $platsCount = $platsCount ?? (\Illuminate\Support\Facades\Schema::hasTable('plats') ? \App\Models\Plat::count() : 0);
        $platsDisponiblesCount = $platsDisponiblesCount ?? (\Illuminate\Support\Facades\Schema::hasTable('plats') ? \App\Models\Plat::where('disponible', true)->count() : 0);
        $tablesCount = $tablesCount ?? (\Illuminate\Support\Facades\Schema::hasTable('tables_restaurant') ? \App\Models\TableRestaurant::count() : 0);
        $derniersPlats = $derniersPlats ?? (\Illuminate\Support\Facades\Schema::hasTable('plats') ? \App\Models\Plat::with('categorie')->latest()->take(5)->get() : collect());
    @endphp

    <section class="admin-dash-hero">
        <div>
            <h2 class="admin-dash-hero__title">Pilotage GUSTO</h2>
            <p class="admin-dash-hero__sub">
                Vue d'ensemble du catalogue, de la salle et des accès back-office.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            @if (Route::has('admin.categories.create'))
                <a href="{{ route('admin.categories.create') }}"
                   class="btn btn-sm btn-outline-dark"
                   style="min-height: 40px; display: inline-flex; align-items: center; gap: 0.4rem; border-radius: 10px;">
                    <i class="bi bi-tag" aria-hidden="true"></i>
                    <span>Nouvelle catégorie</span>
                </a>
            @endif
        </div>
    </section>

    <div class="admin-kpi-grid">
        <div class="admin-kpi-card">
            <div class="admin-kpi-top">
                <span class="admin-kpi-label">Catégories</span>
                <span class="admin-kpi-icon"><i class="bi bi-tags" aria-hidden="true"></i></span>
            </div>
            <div class="admin-kpi-value">{{ $categoriesCount }}</div>
        </div>

        <div class="admin-kpi-card">
            <div class="admin-kpi-top">
                <span class="admin-kpi-label">Plats au menu</span>
                <span class="admin-kpi-icon"><i class="bi bi-egg-fried" aria-hidden="true"></i></span>
            </div>
            <div class="admin-kpi-value">{{ $platsCount }}</div>
        </div>

        <div class="admin-kpi-card">
            <div class="admin-kpi-top">
                <span class="admin-kpi-label">Plats disponibles</span>
                <x-status-badge status="disponible" label="Actifs" />
            </div>
            <div class="admin-kpi-value" style="color: #16a34a;">{{ $platsDisponiblesCount }}</div>
        </div>

        <div class="admin-kpi-card">
            <div class="admin-kpi-top">
                <span class="admin-kpi-label">Tables configurées</span>
                <span class="admin-kpi-icon"><i class="bi bi-qr-code" aria-hidden="true"></i></span>
            </div>
            <div class="admin-kpi-value" style="color: #b4690e;">{{ $tablesCount }}</div>
        </div>
    </div>

    <div class="admin-quick-grid">
        @if (Route::has('admin.categories.index'))
            <a href="{{ route('admin.categories.index') }}" class="admin-quick-card">
                <div>
                    <div class="admin-quick-card__title">Gérer les catégories</div>
                    <div class="admin-quick-card__desc">Ordre d'affichage et rubriques</div>
                </div>
                <i class="bi bi-arrow-right" aria-hidden="true"></i>
            </a>
        @endif

        @if (Route::has('admin.plats.index'))
            <a href="{{ route('admin.plats.index') }}" class="admin-quick-card">
                <div>
                    <div class="admin-quick-card__title">Gérer les plats</div>
                    <div class="admin-quick-card__desc">Prix, photos et disponibilité</div>
                </div>
                <i class="bi bi-arrow-right" aria-hidden="true"></i>
            </a>
        @endif

        @if (Route::has('serveur.dashboard'))
            <a href="{{ route('serveur.dashboard') }}" class="admin-quick-card">
                <div>
                    <div class="admin-quick-card__title">Vue poste serveur</div>
                    <div class="admin-quick-card__desc">Vérifier l'espace salle</div>
                </div>
                <i class="bi bi-arrow-right" aria-hidden="true"></i>
            </a>
        @endif

        @if (Route::has('cuisinier.dashboard'))
            <a href="{{ route('cuisinier.dashboard') }}" class="admin-quick-card">
                <div>
                    <div class="admin-quick-card__title">Vue poste cuisine</div>
                    <div class="admin-quick-card__desc">Vérifier l'écran KDS</div>
                </div>
                <i class="bi bi-arrow-right" aria-hidden="true"></i>
            </a>
        @endif
    </div>

    <div class="admin-panel">
        <div class="admin-panel__head">
            <h3 class="admin-panel__title">Derniers plats ajoutés</h3>
            @if (Route::has('admin.plats.index'))
                <a href="{{ route('admin.plats.index') }}" class="small text-decoration-none" style="color: #b4690e; font-weight: 600;">
                    Voir tout
                </a>
            @endif
        </div>

        <div class="table-responsive">
            <table class="admin-mini-table">
                <thead>
                    <tr>
                        <th>Plat</th>
                        <th>Catégorie</th>
                        <th>Prix</th>
                        <th>État</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($derniersPlats as $plat)
                        <tr>
                            <td class="fw-semibold">{{ $plat->nom }}</td>
                            <td class="text-muted">{{ $plat->categorie?->nom ?? 'Non classé' }}</td>
                            <td class="fw-semibold">{{ number_format((int) $plat->prix, 0, ',', ' ') }} FCFA</td>
                            <td>
                                <x-status-badge
                                    :status="$plat->disponible ? 'disponible' : 'indisponible'"
                                    :label="$plat->disponible ? 'Disponible' : 'Indisponible'"
                                />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">
                                Aucun plat à afficher pour le moment.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection