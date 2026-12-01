@extends('layouts.admin')

@section('title', 'Plats du menu')

@push('header-actions')
    <a href="{{ route('admin.plats.create') }}"
       class="btn btn-sm"
       style="background-color: var(--gusto-accent); color: #fff; font-weight: 600; border-radius: 10px; min-height: 40px; display: inline-flex; align-items: center; gap: 0.4rem;">
        <i class="bi bi-plus-lg" aria-hidden="true"></i>
        <span>Nouveau plat</span>
    </a>
@endpush

@push('styles')
<style>
    .gusto-card {
        background-color: var(--gusto-surface);
        border: 1px solid var(--gusto-border);
        border-radius: 14px;
        overflow: hidden;
    }

    .gusto-table {
        width: 100%;
        margin-bottom: 0;
        color: var(--gusto-ink);
        border-collapse: collapse;
    }

    .gusto-table th {
        background-color: var(--gusto-surface-2);
        color: var(--gusto-muted);
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        padding: 0.85rem 1rem;
        border-bottom: 1px solid var(--gusto-border);
    }

    .gusto-table td {
        padding: 0.85rem 1rem;
        border-bottom: 1px solid var(--gusto-border);
        vertical-align: middle;
    }

    .gusto-table tbody tr:last-child td {
        border-bottom: none;
    }

    .gusto-table tbody tr:hover td {
        background-color: rgba(250, 245, 236, 0.03);
    }

    .gusto-plat-thumb {
        width: 52px;
        height: 52px;
        border-radius: 10px;
        object-fit: cover;
        background-color: var(--gusto-surface-2);
        border: 1px solid var(--gusto-border);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: var(--gusto-muted);
        font-size: 1.15rem;
        flex-shrink: 0;
    }

    .gusto-cat-pill {
        display: inline-block;
        padding: 0.2rem 0.6rem;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--gusto-gold);
        background-color: rgba(242, 177, 56, 0.12);
        border: 1px solid rgba(242, 177, 56, 0.28);
    }

    .gusto-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        min-height: 36px;
        padding: 0.35rem 0.7rem;
        border-radius: 8px;
        font-size: 0.82rem;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid var(--gusto-border);
        background-color: var(--gusto-surface-2);
        color: var(--gusto-ink);
        cursor: pointer;
    }

    .gusto-action-btn:hover {
        color: var(--gusto-ink);
        border-color: var(--gusto-cream);
    }

    .gusto-action-btn--danger {
        border-color: rgba(230, 74, 25, 0.45);
        color: #ff8a65;
    }

    .gusto-action-btn--danger:hover {
        background-color: rgba(230, 74, 25, 0.16);
        color: #fff;
    }
</style>
@endpush

@section('content')
    @if ($errors->any())
        <div class="admin-flash admin-flash--error" role="alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="gusto-card">
        <div class="table-responsive">
            <table class="gusto-table">
                <thead>
                    <tr>
                        <th style="width: 76px;">Photo</th>
                        <th>Plat</th>
                        <th style="width: 170px;">Catégorie</th>
                        <th style="width: 140px;">Prix</th>
                        <th style="width: 150px;">Disponibilité</th>
                        <th class="text-end" style="width: 280px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($plats as $plat)
                        <tr>
                            <td>
                                @if ($plat->photo)
                                    <img src="{{ asset('storage/' . $plat->photo) }}"
                                         alt="{{ $plat->nom }}"
                                         class="gusto-plat-thumb">
                                @else
                                    <span class="gusto-plat-thumb" aria-hidden="true">
                                        <i class="bi bi-egg-fried"></i>
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $plat->nom }}</div>
                                @if ($plat->description)
                                    <div class="small text-truncate" style="max-width: 360px; color: var(--gusto-muted);">
                                        {{ $plat->description }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="gusto-cat-pill">
                                    {{ $plat->categorie?->nom ?? 'Non classé' }}
                                </span>
                            </td>
                            <td class="fw-semibold">
                                {{ number_format($plat->prix, 0, ',', ' ') }} FCFA
                            </td>
                            <td>
                                <x-status-badge
                                    :status="$plat->disponible ? 'disponible' : 'indisponible'"
                                    :label="$plat->disponible ? 'Disponible' : 'Indisponible'"
                                />
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex flex-wrap justify-content-end gap-2">
                                    <form method="POST"
                                          action="{{ route('admin.plats.toggle-disponibilite', $plat) }}"
                                          class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="gusto-action-btn"
                                                title="Basculer la disponibilité">
                                            <i class="bi bi-arrow-repeat" aria-hidden="true"></i>
                                            <span>{{ $plat->disponible ? 'Masquer' : 'Activer' }}</span>
                                        </button>
                                    </form>

                                    <a href="{{ route('admin.plats.edit', $plat) }}" class="gusto-action-btn">
                                        <i class="bi bi-pencil" aria-hidden="true"></i>
                                        <span>Modifier</span>
                                    </a>

                                    <button type="button"
                                            class="gusto-action-btn gusto-action-btn--danger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#gusto-confirm-modal"
                                            data-confirm-title="Supprimer le plat"
                                            data-confirm-message="Êtes-vous sûr de vouloir supprimer le plat « {{ addslashes($plat->nom) }} » ?"
                                            data-confirm-submit="Supprimer"
                                            data-confirm-action="{{ route('admin.plats.destroy', $plat) }}">
                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                        <span>Supprimer</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4" style="color: var(--gusto-muted);">
                                Aucun plat enregistré pour le moment.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <x-confirm-modal
        id="gusto-confirm-modal"
        title="Confirmer la suppression"
        message="Êtes-vous sûr de vouloir continuer ?"
        confirm-label="Supprimer"
        cancel-label="Annuler"
        method="DELETE"
        :danger="true"
    />
@endsection