@extends('layouts.admin')

@section('title', 'Modifier la catégorie')

@push('styles')
<style>
    .gusto-card {
        background-color: var(--gusto-surface);
        border: 1px solid var(--gusto-border);
        border-radius: 14px;
        padding: 1.35rem;
        max-width: 680px;
    }

    .gusto-label {
        display: block;
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--gusto-ink);
        margin-bottom: 0.45rem;
    }

    .gusto-input {
        width: 100%;
        min-height: 44px;
        padding: 0.6rem 0.85rem;
        border-radius: 10px;
        border: 1px solid var(--gusto-border);
        background-color: var(--gusto-surface-2);
        color: var(--gusto-ink);
        font-size: 0.92rem;
    }

    .gusto-input:focus {
        outline: none;
        border-color: var(--gusto-accent);
    }

    .gusto-field-error {
        margin-top: 0.35rem;
        font-size: 0.82rem;
        color: #ff8a65;
    }

    .gusto-btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        min-height: 42px;
        padding: 0.5rem 1.05rem;
        border-radius: 10px;
        border: none;
        background-color: var(--gusto-accent);
        color: #fff;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
    }

    .gusto-btn-primary:hover {
        background-color: var(--gusto-accent-hover);
    }

    .gusto-btn-secondary {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        min-height: 42px;
        padding: 0.5rem 1rem;
        border-radius: 10px;
        border: 1px solid var(--gusto-border);
        background-color: var(--gusto-surface-2);
        color: var(--gusto-ink);
        font-size: 0.9rem;
        font-weight: 600;
        text-decoration: none;
    }

    .gusto-btn-secondary:hover {
        color: var(--gusto-ink);
        border-color: var(--gusto-cream);
    }
</style>
@endpush

@section('content')
    <div class="gusto-card">
        <form method="POST" action="{{ route('admin.categories.update', $categorie) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nom" class="gusto-label">Nom de la catégorie</label>
                <input id="nom"
                       name="nom"
                       type="text"
                       class="gusto-input"
                       value="{{ old('nom', $categorie->nom) }}"
                       maxlength="120"
                       required
                       autofocus>
                @error('nom')
                    <div class="gusto-field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="ordre_affichage" class="gusto-label">Ordre d'affichage</label>
                <input id="ordre_affichage"
                       name="ordre_affichage"
                       type="number"
                       class="gusto-input"
                       value="{{ old('ordre_affichage', $categorie->ordre_affichage) }}"
                       min="0"
                       required>
                @error('ordre_affichage')
                    <div class="gusto-field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="gusto-btn-primary">
                    <i class="bi bi-check-lg" aria-hidden="true"></i>
                    <span>Mettre à jour</span>
                </button>

                <a href="{{ route('admin.categories.index') }}" class="gusto-btn-secondary">
                    <i class="bi bi-arrow-left" aria-hidden="true"></i>
                    <span>Retour</span>
                </a>
            </div>
        </form>
    </div>
@endsection