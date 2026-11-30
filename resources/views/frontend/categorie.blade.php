@extends('layouts.client')

@section('title', $categorie->nom . ' — GUSTO')

@section('content')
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

        <a href="{{ route('client.menu.table', ['jeton' => $table->jeton_qr]) }}" class="bb-btn bb-btn--outline">
          <i class="bi bi-arrow-left" aria-hidden="true"></i>
          <span>Toutes les catégories</span>
        </a>
      </div>

      <!-- Barre de navigation rapide entre catégories -->
      <div class="d-flex flex-wrap gap-2 mb-5">
        @foreach ($categories as $cat)
          <a
            href="{{ route('client.menu.categorie', $cat) }}"
            class="bb-btn bb-btn--sm {{ $cat->id === $categorie->id ? '' : 'bb-btn--outline' }}"
          >
            {{ $cat->nom }}
          </a>
        @endforeach
      </div>

      <!-- Liste des plats / boissons / desserts de cette catégorie -->
      <div class="row g-4 gy-5">
        @forelse ($plats as $plat)
          @php
            $listeAllergenes = $plat->allergenes instanceof \Illuminate\Support\Collection
                ? $plat->allergenes->pluck('nom')->filter()->implode(', ')
                : (is_string($plat->allergenes) ? $plat->allergenes : '');
          @endphp

          <div class="col-12 col-sm-6 col-lg-4">
            <article class="bb-dish-card h-100 d-flex flex-column">
              <div class="bb-dish-card__media bb-ratio bb-ratio--1x1">
                <img
                  src="{{ !empty($plat->image) ? asset('front/assets/images/' . $plat->image) : asset('front/assets/images/signature-burger.webp') }}"
                  alt="{{ $plat->nom }}"
                  width="800"
                  height="800"
                  loading="lazy"
                  decoding="async"
                >
              </div>

              <h2 class="bb-dish-card__title mt-3">{{ $plat->nom }}</h2>

              @if (!empty($plat->description))
                <p class="bb-dish-card__text">{{ $plat->description }}</p>
              @endif

              @if ($listeAllergenes !== '')
                <p class="small text-muted mb-3">
                  <i class="bi bi-exclamation-circle me-1" aria-hidden="true"></i>Allergènes : {{ $listeAllergenes }}
                </p>
              @endif

              <div class="bb-dish-card__foot mt-auto">
                <p class="bb-price mb-0">
                  <span class="bb-price__now">{{ number_format($plat->prix, 0, ',', ' ') }} FCFA</span>
                </p>
                <span class="small fw-semibold text-muted">Table {{ $table->numero }}</span>
              </div>
            </article>
          </div>
        @empty
          <div class="col-12">
            <div class="alert alert-light border text-center mb-0">
              Aucun produit disponible dans la catégorie <strong>{{ $categorie->nom }}</strong> pour le moment.
            </div>
          </div>
        @endforelse
      </div>
    </div>
  </section>
@endsection