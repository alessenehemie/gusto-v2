@extends('layouts.admin')

@section('title', 'Modifier le plat')

@push('styles')
<style>
    .gusto-card {
        background-color: var(--gusto-surface);
        border: 1px solid var(--gusto-border);
        border-radius: 14px;
        padding: 1.35rem;
        max-width: 780px;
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

    textarea.gusto-input {
        min-height: 110px;
        resize: vertical;
    }

    .gusto-check-row {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        min-height: 44px;
        padding: 0.5rem 0.85rem;
        border-radius: 10px;
        border: 1px solid var(--gusto-border);
        background-color: var(--gusto-surface-2);
    }

    .gusto-check-row input[type="checkbox"] {
        width: 18px;
        height: 18px;
        accent-color: var(--gusto-accent);
        cursor: pointer;
    }

    .gusto-preview {
        width: 72px;
        height: 72px;
        border-radius: 10px;
        object-fit: cover;
        border: 1px solid var(--gusto-border);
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
        <form method="POST" action="{{ route('admin.plats.update', $plat) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="nom" class="gusto-label">Nom du plat</label>
                    <input id="nom"
                           name="nom"
                           type="text"
                           class="gusto-input"
                           value="{{ old('nom', $plat->nom) }}"
                           maxlength="150"
                           required
                           autofocus>
                    @error('nom')
                        <div class="gusto-field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="categorie_id" class="gusto-label">Catégorie</label>
                    <select id="categorie_id" name="categorie_id" class="gusto-input" required>
                        <option value="">— Choisir une catégorie —</option>
                        @foreach ($categories as $categorie)
                            <option value="{{ $categorie->id }}"
                                    {{ (string) old('categorie_id', $plat->categorie_id) === (string) $categorie->id ? 'selected' : '' }}>
                                {{ $categorie->nom }}
                            </option>
                        @endforeach
                    </select>
                    @error('categorie_id')
                        <div class="gusto-field-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="prix" class="gusto-label">Prix (FCFA)</label>
                    <input id="prix"
                           name="prix"
                           type="number"
                           class="gusto-input"
                           value="{{ old('prix', $plat->prix) }}"
                           min="0"
                           step="1"
                           required>
                    @error('prix')
                        <div class="gusto-field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="photo" class="gusto-label">Nouvelle photo (optionnel)</label>
                    <input id="photo"
                           name="photo"
                           type="file"
                           class="gusto-input"
                           accept="image/*">
                    @error('photo')
                        <div class="gusto-field-error">{{ $message }}</div>
                    @enderror

                    @if ($plat->photo)
                        <div class="d-flex align-items-center gap-2 mt-2">
                            <img src="{{ asset('storage/' . $plat->photo) }}"
                                 alt="{{ $plat->nom }}"
                                 class="gusto-preview">
                            <span class="small" style="color: var(--gusto-muted);">Photo actuelle</span>
                        </div>
                    @endif
                </div>
            </div>

            <div class="mb-3">
                <label for="description" class="gusto-label">Description</label>
                <textarea id="description"
                          name="description"
                          class="gusto-input"
                          maxlength="2000">{{ old('description', $plat->description) }}</textarea>
                @error('description')
                    <div class="gusto-field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="gusto-check-row" for="disponible">
                    <input id="disponible"
                           name="disponible"
                           type="checkbox"
                           value="1"
                           {{ old('disponible', $plat->disponible) ? 'checked' : '' }}>
                    <span class="fw-semibold" style="font-size: 0.9rem;">Plat disponible à la commande</span>
                </label>
                @error('disponible')
                    <div class="gusto-field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="gusto-btn-primary">
                    <i class="bi bi-check-lg" aria-hidden="true"></i>
                    <span>Mettre à jour</span>
                </button>

                <a href="{{ route('admin.plats.index') }}" class="gusto-btn-secondary">
                    <i class="bi bi-arrow-left" aria-hidden="true"></i>
                    <span>Retour</span>
                </a>
            </div>
        </form>
    </div>
@endsection