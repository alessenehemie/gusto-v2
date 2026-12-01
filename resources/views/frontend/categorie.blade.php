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
    $slugCat = \Illuminate\Support\Str::slug($categorie->nom);
    $fichiersParCategorie = [
        'entrees' => [
            'front/assets/images/categories/Entrées.webp',
            'front/assets/images/categories/entrees.webp',
            'front/assets/images/categories/entrees.jpg',
            'front/assets/images/categories/entrees.jpeg',
            'front/assets/images/categories/entrees.png',
        ],
        'plats-principaux' => [
            'front/assets/images/categories/Plats principaux.webp',
            'front/assets/images/categories/plats principaux.webp',
            'front/assets/images/categories/plats-principaux.webp',
            'front/assets/images/categories/plats-principaux.jpg',
            'front/assets/images/categories/plats-principaux.jpeg',
            'front/assets/images/categories/plats-principaux.png',
        ],
        'desserts' => [
            'front/assets/images/categories/Desserts.webp',
            'front/assets/images/categories/desserts.webp',
            'front/assets/images/categories/desserts.jpg',
            'front/assets/images/categories/desserts.jpeg',
            'front/assets/images/categories/desserts.png',
        ],
        'boissons' => [
            'front/assets/images/categories/Boissons.webp',
            'front/assets/images/categories/boissons.webp',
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

        <a href="{{ route('client.menu.table', ['jeton' => $table->jeton_qr]) }}" class="bb-btn bb-btn--outline gusto-cat-touch-btn">
          <i class="bi bi-arrow-left" aria-hidden="true"></i>
          <span>Toutes les catégories</span>
        </a>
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

      <!-- Liste des plats / boissons / desserts de cette catégorie -->
      <div class="row g-3 g-md-4 gy-4 gy-md-5">
        @forelse ($plats as $plat)
          @php
            $listeAllergenes = $plat->allergenes instanceof \Illuminate\Support\Collection
                ? $plat->allergenes->pluck('nom')->filter()->implode(', ')
                : (is_string($plat->allergenes) ? $plat->allergenes : '');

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

              <h2 class="bb-dish-card__title mt-3">{{ $plat->nom }}</h2>

              @if (!empty($plat->description))
                <p class="bb-dish-card__text gusto-cat-muted">{{ $plat->description }}</p>
              @endif

              @if ($listeAllergenes !== '')
                <p class="small gusto-cat-muted mb-3">
                  <i class="bi bi-exclamation-circle me-1" aria-hidden="true"></i>Allergènes : {{ $listeAllergenes }}
                </p>
              @endif

              <div class="bb-dish-card__foot mt-auto">
                <p class="bb-price mb-0">
                  <span class="bb-price__now">{{ number_format($plat->prix, 0, ',', ' ') }} FCFA</span>
                </p>
                <span class="small fw-semibold gusto-cat-muted">Table {{ $table->numero }}</span>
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
    </div>
  </section>
@endsection