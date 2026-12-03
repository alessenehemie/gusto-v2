@extends('layouts.client')

@section('title', $categorie->nom . ' — GUSTO')

@push('styles')
<style>
  :root {
    --cat-card-bg: rgba(28, 25, 22, 0.88);
    --cat-card-foot-bg: rgba(44, 39, 34, 0.90);
    --cat-card-border: rgba(250, 245, 236, 0.16);
    --cat-ink: #f7f2e8;
    --cat-muted: #d5cbc0;
    --cat-outline-bg: rgba(255, 250, 242, 0.92);
    --cat-outline-ink: #1c1815;
  }

  html[data-theme="light"] {
    --cat-card-bg: rgba(255, 255, 255, 0.88);
    --cat-card-foot-bg: rgba(248, 243, 234, 0.92);
    --cat-card-border: rgba(28, 24, 21, 0.12);
    --cat-ink: #1c1815;
    --cat-muted: #5e554b;
    --cat-outline-bg: rgba(255, 255, 255, 0.92);
    --cat-outline-ink: #1c1815;
  }

  main,
  section,
  .bb-section,
  .bb-bg-cream,
  [class*="bg-white"],
  [class*="bg-cream"],
  [class*="bg-light"] {
    background: transparent !important;
    background-color: transparent !important;
  }

  .gusto-cat-muted {
    color: var(--cat-muted) !important;
  }

  .gusto-cat-dish-card {
    background: var(--cat-card-bg) !important;
    border: 1px solid var(--cat-card-border) !important;
    border-radius: 16px;
    padding: 0.9rem;
    color: var(--cat-ink);
  }

  .gusto-cat-touch-btn {
    min-height: 44px;
    display: inline-flex;
    align-items: center;
  }

  .gusto-cat-nav {
    flex-wrap: nowrap !important;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    padding-bottom: 0.35rem;
    scrollbar-width: thin;
  }

  .gusto-cat-nav .bb-btn {
    flex: 0 0 auto;
    white-space: nowrap;
  }

  html[data-theme="dark"] .bb-section-head__title,
  html[data-theme="dark"] h1,
  html[data-theme="dark"] h2,
  html[data-theme="dark"] .bb-dish-card__title {
    color: var(--cat-ink) !important;
  }

  html[data-theme="dark"] .bb-dish-card__text,
  html[data-theme="dark"] .bb-dish-card__foot .text-muted {
    color: var(--cat-muted) !important;
  }

  html[data-theme="dark"] .bb-dish-card__foot {
    background: var(--cat-card-foot-bg) !important;
    border-top: 1px solid var(--cat-card-border) !important;
    border-radius: 12px;
    padding: 0.65rem 0.8rem;
  }

  html[data-theme="dark"] .bb-btn--outline {
    background-color: var(--cat-outline-bg) !important;
    color: var(--cat-outline-ink) !important;
    border-color: rgba(255, 250, 242, 0.75) !important;
  }

  @media (max-width: 575.98px) {
    .bb-section {
      padding-top: 2rem !important;
      padding-bottom: 2rem !important;
    }
  }
</style>
@endpush

@section('content')
  @php
    $panier = $panier ?? session('gusto.panier', []);
    $totalFcfa = (int) ($totalFcfa ?? collect($panier)->sum('sous_total'));
    $nombreArticles = (int) ($nombreArticles ?? collect($panier)->sum('quantite'));

    $slugCat = \Illuminate\Support\Str::slug($categorie->nom);
    $fichiersParCategorie = [
        'entrees' => [
            'front/assets/images/categories/entrees.webp',
            'front/assets/images/categories/Entrées.webp',
            'front/assets/images/categories/entrees.jpg',
            'front/assets/images/categories/entrees.jpeg',
            'front/assets/images/categories/entrees.png',
        ],
        'plats-principaux' => [
            'front/assets/images/categories/plats-principaux.webp',
            'front/assets/images/categories/Plats principaux.webp',
            'front/assets/images/categories/plats principaux.webp',
            'front/assets/images/categories/plats-principaux.jpg',
            'front/assets/images/categories/plats-principaux.jpeg',
            'front/assets/images/categories/plats-principaux.png',
        ],
        'desserts' => [
            'front/assets/images/categories/desserts.webp',
            'front/assets/images/categories/Desserts.webp',
            'front/assets/images/categories/desserts.jpg',
            'front/assets/images/categories/desserts.jpeg',
            'front/assets/images/categories/desserts.png',
        ],
        'boissons' => [
            'front/assets/images/categories/boissons.webp',
            'front/assets/images/categories/Boissons.webp',
            'front/assets/images/categories/boissons.jpg',
            'front/assets/images/categories/boissons.jpeg',
            'front/assets/images/categories/boissons.png',
        ],
    ];

    $fallbackPhoto = asset('front/assets/images/signature-burger.webp');
    if (isset($fichiersParCategorie[$slugCat])) {
        foreach ($fichiersParCategorie[$slugCat] as $cheminCandidat) {
            if (file_exists(public_path($cheminCandidat))) {
                $fallbackPhoto = asset($cheminCandidat);
                break;
            }
        }
    }
  @endphp

  <section class="bb-section bb-bg-cream py-5">
    <div class="container">
      <!-- En-tête de la catégorie -->
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
          <p class="bb-eyebrow mb-1">
            <i class="bi bi-grid-3x3-gap-fill" aria-hidden="true"></i>
            Table {{ $table->numero }} — Catégorie
          </p>
          <h1 class="bb-section-head__title mb-0">{{ $categorie->nom }}</h1>
        </div>

        <div class="d-flex flex-wrap gap-2">
          <a href="{{ route('client.menu.table', ['jeton' => $table->jeton_qr]) }}" class="bb-btn bb-btn--outline gusto-cat-touch-btn">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            <span>Toutes les catégories</span>
          </a>
        </div>
      </div>

      <!-- Barre de navigation rapide entre catégories -->
      <div class="d-flex gap-2 mb-4 mb-md-5 gusto-cat-nav" role="navigation" aria-label="Autres catégories">
        @foreach ($categories as $cat)
          <a
            href="{{ route('client.menu.categorie', $cat) }}"
            class="bb-btn bb-btn--sm gusto-cat-touch-btn {{ $cat->id === $categorie->id ? '' : 'bb-btn--outline' }}"
            @if ($cat->id === $categorie->id) aria-current="page" @endif
          >
            {{ $cat->nom }}
          </a>
        @endforeach
      </div>

      @if (session('gusto.dernier_code_suivi'))
        <div
          class="d-flex flex-wrap align-items-center justify-content-between gap-3 rounded-4 p-3 px-4 mb-4 shadow-sm"
          style="background: rgba(255, 250, 242, 0.94); border: 1px solid rgba(196, 92, 46, 0.28); color: #1c1815;"
        >
          <div class="d-flex align-items-center gap-2">
            <i class="bi bi-receipt fs-5" style="color: #c45c2e;" aria-hidden="true"></i>
            <span>
              Commande en cours : <strong style="color: #9e431b;">#{{ session('gusto.dernier_code_suivi') }}</strong>
            </span>
          </div>
          <a
            href="{{ route('client.commande.suivi', ['code_suivi' => session('gusto.dernier_code_suivi')]) }}"
            class="bb-btn bb-btn--primary bb-btn--sm"
          >
            <span>Suivre ma commande</span>
            <i class="bi bi-arrow-right" aria-hidden="true"></i>
          </a>
        </div>
      @endif

      <!-- Erreurs de validation -->
      @if ($errors->any())
        <div class="alert alert-danger rounded-3 mb-4" role="alert">
          <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <!-- Liste des plats / boissons / desserts de cette catégorie -->
      <div class="row g-3 g-md-4 gy-4 gy-md-5">
        @forelse ($plats as $plat)
          @php
            $allergenesCollection = $plat->allergenes instanceof \Illuminate\Support\Collection
                ? $plat->allergenes->filter(fn ($a) => !empty($a->nom ?? $a))
                : collect();

            $estDisponible = (bool) ($plat->disponible ?? true);

            $valeurPhoto = trim((string) ($plat->photo ?? $plat->image ?? ''));

            if ($valeurPhoto === '') {
                $urlPhoto = $fallbackPhoto;
            } elseif (\Illuminate\Support\Str::startsWith($valeurPhoto, ['http://', 'https://'])) {
                $urlPhoto = $valeurPhoto;
            } else {
                $cheminNettoye = ltrim($valeurPhoto, '/');
                if (\Illuminate\Support\Str::startsWith($cheminNettoye, ['storage/', 'front/'])) {
                    $urlPhoto = asset($cheminNettoye);
                } else {
                    $urlPhoto = asset('storage/' . $cheminNettoye);
                }
            }
          @endphp

          <div class="col-12 col-sm-6 col-lg-4">
            <article class="bb-dish-card gusto-cat-dish-card h-100 d-flex flex-column">
              <div class="bb-dish-card__media bb-ratio bb-ratio--1x1">
                <img
                  src="{{ $urlPhoto }}"
                  alt="{{ $plat->nom }}"
                  width="800"
                  height="800"
                  loading="lazy"
                  decoding="async"
                >
              </div>

              <div class="d-flex align-items-center justify-content-between gap-2 mt-3 flex-wrap">
                <h2 class="bb-dish-card__title mb-0">{{ $plat->nom }}</h2>

                @if ($estDisponible)
                  <span class="badge rounded-pill text-bg-success">Disponible</span>
                @else
                  <span class="badge rounded-pill text-bg-secondary">Indisponible</span>
                @endif
              </div>

              @if (!empty($plat->description))
                <p class="bb-dish-card__text gusto-cat-muted mt-2">{{ $plat->description }}</p>
              @endif

              {{-- Pastilles d'allergènes --}}
              @if ($allergenesCollection->isNotEmpty())
                <div class="d-flex flex-wrap gap-1 mb-3" aria-label="Allergènes">
                  @foreach ($allergenesCollection as $allergene)
                    <span class="badge rounded-pill bg-warning-subtle text-dark border border-warning-subtle">
                      <i class="bi bi-exclamation-triangle-fill me-1" aria-hidden="true"></i>{{ is_object($allergene) ? $allergene->nom : $allergene }}
                    </span>
                  @endforeach
                </div>
              @endif

              <div class="bb-dish-card__foot mt-auto">
                <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                  <p class="bb-price mb-0">
                    <span class="bb-price__now">{{ number_format((int) $plat->prix, 0, ',', ' ') }} FCFA</span>
                  </p>
                  <span class="small fw-semibold gusto-cat-muted">Table {{ $table->numero }}</span>
                </div>

                @if ($estDisponible)
                  <form method="POST" action="{{ route('client.panier.ajouter', $plat) }}" class="w-100">
                    @csrf
                    <div class="row g-2 mb-2">
                      <div class="col-4">
                        <label for="cat-qte-{{ $plat->id }}" class="form-label small gusto-cat-muted mb-1">Qté</label>
                        <input
                          id="cat-qte-{{ $plat->id }}"
                          type="number"
                          name="quantite"
                          value="1"
                          min="1"
                          max="50"
                          class="form-control form-control-sm gusto-cat-touch-btn"
                        >
                      </div>
                      <div class="col-8">
                        <label for="cat-com-{{ $plat->id }}" class="form-label small gusto-cat-muted mb-1">Commentaire (≤ 200 car.)</label>
                        <input
                          id="cat-com-{{ $plat->id }}"
                          type="text"
                          name="commentaire"
                          maxlength="200"
                          placeholder="Ex. sans piment..."
                          class="form-control form-control-sm gusto-cat-touch-btn"
                        >
                      </div>
                    </div>

                    <button type="submit" class="bb-btn bb-btn--primary w-100 justify-content-center gusto-cat-touch-btn">
                      Ajouter au panier <i class="bi bi-plus-lg" aria-hidden="true"></i>
                    </button>
                  </form>
                @else
                  <button type="button" class="bb-btn bb-btn--outline w-100 justify-content-center gusto-cat-touch-btn" disabled>
                    Indisponible pour le moment
                  </button>
                @endif
              </div>
            </article>
          </div>
        @empty
          <div class="col-12">
            <div class="gusto-cat-dish-card text-center mb-0">
              Aucun produit disponible dans la catégorie <strong>{{ $categorie->nom }}</strong> pour le moment.
            </div>
          </div>
        @endforelse
      </div>

      <!-- Récapitulatif du panier en session -->
      <div id="panier" class="mt-5 pt-3">
        <div class="gusto-cat-dish-card p-4">
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div>
              <h2 class="h4 mb-1">Votre panier — Table {{ $table->numero }}</h2>
              <p class="small gusto-cat-muted mb-0">{{ $nombreArticles }} article(s) en session</p>
            </div>

            @if (!empty($panier))
              <form method="POST" action="{{ route('client.panier.vider') }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger gusto-cat-touch-btn">
                  <i class="bi bi-trash me-1" aria-hidden="true"></i>Vider le panier
                </button>
              </form>
            @endif
          </div>

          @if (empty($panier))
            <p class="small gusto-cat-muted mb-0">
              Votre panier est vide. Ajoutez un article disponible pour commencer.
            </p>
          @else
            <div class="vstack gap-3">
              @foreach ($panier as $ligne)
                <div class="border rounded-3 p-3" style="border-color: var(--cat-card-border) !important;">
                  <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    <div>
                      <div class="fw-bold">{{ $ligne['nom'] }}</div>
                      <div class="small gusto-cat-muted">
                        {{ number_format((int) $ligne['prix_unitaire'], 0, ',', ' ') }} FCFA × {{ (int) $ligne['quantite'] }}
                      </div>
                      @if (!empty($ligne['commentaire']))
                        <div class="small text-warning mt-1">
                          <i class="bi bi-chat-left-text me-1" aria-hidden="true"></i>{{ $ligne['commentaire'] }}
                        </div>
                      @endif
                    </div>

                    <div class="fw-bold text-end text-nowrap">
                      {{ number_format((int) $ligne['sous_total'], 0, ',', ' ') }} FCFA
                    </div>
                  </div>

                  <div class="d-flex flex-column flex-md-row align-items-stretch align-items-md-center justify-content-between gap-2 pt-2 border-top" style="border-color: var(--cat-card-border) !important;">
                    <form method="POST" action="{{ route('client.panier.modifier', $ligne['plat_id']) }}" class="d-flex flex-wrap gap-2 flex-grow-1">
                      @csrf
                      @method('PATCH')
                      <input
                        type="number"
                        name="quantite"
                        value="{{ (int) $ligne['quantite'] }}"
                        min="0"
                        max="50"
                        aria-label="Quantité pour {{ $ligne['nom'] }}"
                        class="form-control form-control-sm gusto-cat-touch-btn"
                        style="max-width: 85px;"
                      >
                      <input
                        type="text"
                        name="commentaire"
                        value="{{ $ligne['commentaire'] ?? '' }}"
                        maxlength="200"
                        placeholder="Commentaire (≤ 200 car.)"
                        aria-label="Commentaire pour {{ $ligne['nom'] }}"
                        class="form-control form-control-sm gusto-cat-touch-btn flex-grow-1"
                      >
                      <button type="submit" class="btn btn-sm btn-primary gusto-cat-touch-btn">
                        Mettre à jour
                      </button>
                    </form>

                    <form method="POST" action="{{ route('client.panier.supprimer', $ligne['plat_id']) }}">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-outline-danger gusto-cat-touch-btn w-100">
                        Retirer
                      </button>
                    </form>
                  </div>
                </div>
              @endforeach
            </div>

            <div class="d-flex justify-content-between align-items-center border-top pt-3 mt-4" style="border-color: var(--cat-card-border) !important;">
              <span class="fw-bold fs-6">Total de la commande</span>
              <span class="fw-bold fs-5">{{ number_format($totalFcfa, 0, ',', ' ') }} FCFA</span>
            </div>

            <form method="POST" action="{{ route('client.panier.valider') }}" class="border-top pt-3 mt-3" style="border-color: var(--cat-card-border) !important;">
              @csrf
              <div class="row g-2 mb-3">
                <div class="col-12 col-sm-6">
                  <label for="cat_nom_client" class="form-label small gusto-cat-muted mb-1">Nom *</label>
                  <input
                    id="cat_nom_client"
                    type="text"
                    name="nom_client"
                    value="{{ old('nom_client') }}"
                    maxlength="50"
                    required
                    placeholder="Ex. Koné"
                    class="form-control form-control-sm gusto-cat-touch-btn"
                  >
                </div>
                <div class="col-12 col-sm-6">
                  <label for="cat_prenom_client" class="form-label small gusto-cat-muted mb-1">Prénom *</label>
                  <input
                    id="cat_prenom_client"
                    type="text"
                    name="prenom_client"
                    value="{{ old('prenom_client') }}"
                    maxlength="100"
                    required
                    placeholder="Ex. Aya"
                    class="form-control form-control-sm gusto-cat-touch-btn"
                  >
                </div>
              </div>

              <button type="submit" class="bb-btn bb-btn--primary w-100 justify-content-center gusto-cat-touch-btn">
                Valider la commande <i class="bi bi-check2-circle ms-1" aria-hidden="true"></i>
              </button>
            </form>
          @endif
        </div>
      </div>
    </div>
  </section>
@endsection