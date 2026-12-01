@extends('layouts.admin')

@section('title', 'Catégories du menu')

@push('header-actions')
    <a href="{{ route('admin.categories.create') }}"
       class="btn btn-sm"
       style="background-color: var(--gusto-accent); color: #fff; font-weight: 600; border-radius: 10px; min-height: 40px; display: inline-flex; align-items: center; gap: 0.4rem;">
        <i class="bi bi-plus-lg" aria-hidden="true"></i>
        <span>Nouvelle catégorie</span>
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

    .gusto-ordre-pill {
        display: inline-block;
        padding: 0.2rem 0.6rem;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 700;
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
                        <th style="width: 110px;">Ordre</th>
                        <th>Nom</th>
                        <th style="width: 140px;">Plats liés</th>
                        <th class="text-end" style="width: 210px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $categorie)
                        <tr>
                            <td>
                                <span class="gusto-ordre-pill">#{{ $categorie->ordre_affichage }}</span>
                            </td>
                            <td class="fw-semibold">{{ $categorie->nom }}</td>
                            <td style="color: var(--gusto-muted);">{{ $categorie->plats_count }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('admin.categories.edit', $categorie) }}" class="gusto-action-btn">
                                        <i class="bi bi-pencil" aria-hidden="true"></i>
                                        <span>Modifier</span>
                                    </a>

                                    <button type="button"
                                            class="gusto-action-btn gusto-action-btn--danger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#gusto-confirm-modal"
                                            data-confirm-title="Supprimer la catégorie"
                                            data-confirm-message="Êtes-vous sûr de vouloir supprimer la catégorie « {{ addslashes($categorie->nom) }} » ?"
                                            data-confirm-submit="Supprimer"
                                            data-confirm-action="{{ route('admin.categories.destroy', $categorie) }}">
                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                        <span>Supprimer</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4" style="color: var(--gusto-muted);">
                                Aucune catégorie enregistrée pour le moment.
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