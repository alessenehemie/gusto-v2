@extends('layouts.serveur')

@section('title', 'Poste Salle')

@push('header-actions')
    <x-notification-bell
        :count="$notificationsCount ?? 0"
        :items="$notificationsItems ?? []"
        :feed-url="Route::has('serveur.notifications.feed') ? route('serveur.notifications.feed') : null"
        :mark-read-url="Route::has('serveur.notifications.read') ? route('serveur.notifications.read') : null"
    />
@endpush

@push('styles')
<style>
    .serveur-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .serveur-kpi-card {
        background-color: var(--gusto-surface);
        border: 1px solid var(--gusto-border);
        border-radius: 14px;
        padding: 1.1rem 1.2rem;
    }

    .serveur-kpi-label {
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--gusto-muted);
        margin-bottom: 0.35rem;
    }

    .serveur-kpi-value {
        font-size: 1.65rem;
        font-weight: 800;
        color: var(--gusto-ink);
        line-height: 1.15;
    }

    .serveur-section-title {
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--gusto-muted);
        margin-bottom: 0.85rem;
    }

    .serveur-orders-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 1rem;
    }

    .serveur-empty-box {
        background-color: var(--gusto-surface);
        border: 1px solid var(--gusto-border);
        border-radius: 14px;
        padding: 1.5rem;
        text-align: center;
        color: var(--gusto-muted);
    }

    .serveur-btn-serve {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.5rem 0.9rem;
        border-radius: 10px;
        border: none;
        background-color: var(--gusto-accent);
        color: #fff;
        font-size: 0.86rem;
        font-weight: 700;
        cursor: pointer;
    }

    .serveur-btn-serve:hover {
        background-color: var(--gusto-accent-hover);
    }
</style>
@endpush

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
        <div>
            <h1 class="h4 mb-1 fw-bold">Service en salle</h1>
            <p class="mb-0 small" style="color: var(--gusto-muted);">
                Suivi des tables, commandes à servir et alertes en temps réel.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            @if (Route::has('serveur.tables.index'))
                <a href="{{ route('serveur.tables.index') }}" class="btn btn-sm btn-outline-light" style="min-height: 40px; display: inline-flex; align-items: center; gap: 0.4rem; border-radius: 10px;">
                    <i class="bi bi-grid-3x3-gap" aria-hidden="true"></i>
                    <span>Tables</span>
                </a>
            @endif
            @if (Route::has('serveur.commandes.index'))
                <a href="{{ route('serveur.commandes.index') }}" class="btn btn-sm btn-outline-light" style="min-height: 40px; display: inline-flex; align-items: center; gap: 0.4rem; border-radius: 10px;">
                    <i class="bi bi-receipt" aria-hidden="true"></i>
                    <span>Toutes les commandes</span>
                </a>
            @endif
        </div>
    </div>

    <div class="serveur-kpi-grid">
        <div class="serveur-kpi-card">
            <div class="serveur-kpi-label">Tables actives</div>
            <div class="serveur-kpi-value">{{ $tablesActives ?? 0 }}</div>
        </div>

        <div class="serveur-kpi-card">
            <div class="serveur-kpi-label">Commandes en cours</div>
            <div class="serveur-kpi-value">{{ $commandesEnCours ?? 0 }}</div>
        </div>

        <div class="serveur-kpi-card">
            <div class="serveur-kpi-label">Plats prêts à servir</div>
            <div class="serveur-kpi-value" style="color: var(--gusto-gold);">{{ $platsPrets ?? 0 }}</div>
        </div>
    </div>

    <h2 class="serveur-section-title">Commandes actives</h2>

    @php
        $commandesList = $commandes ?? collect();
    @endphp

    @if ($commandesList->isNotEmpty())
        <div class="serveur-orders-grid">
            @foreach ($commandesList as $commande)
                <x-order-card :commande="$commande" :show-table="true" :show-allergens="true">
                    <x-slot:actions>
                        @if (($commande->statut ?? null) === 'pret' && Route::has('serveur.commandes.servir'))
                            <button type="button"
                                    class="serveur-btn-serve"
                                    data-bs-toggle="modal"
                                    data-bs-target="#gusto-confirm-modal"
                                    data-confirm-title="Marquer comme servie"
                                    data-confirm-message="Confirmer que la commande #{{ $commande->numero ?? $commande->id }} a bien été servie à table ?"
                                    data-confirm-submit="Servir"
                                    data-confirm-action="{{ route('serveur.commandes.servir', $commande) }}">
                                <i class="bi bi-check2-circle" aria-hidden="true"></i>
                                <span>Servir</span>
                            </button>
                        @endif
                    </x-slot:actions>
                </x-order-card>
            @endforeach
        </div>
    @else
        <div class="serveur-empty-box">
            Aucune commande active en salle pour le moment.
        </div>
    @endif

    <x-confirm-modal
        id="gusto-confirm-modal"
        title="Confirmer l’action"
        message="Êtes-vous sûr de vouloir continuer ?"
        confirm-label="Confirmer"
        cancel-label="Annuler"
        method="PATCH"
        :danger="false"
    />
@endsection