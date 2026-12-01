@extends('layouts.client')

@section('title', 'Menu — GUSTO')

@section('content')
  @php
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

    $resoudreImageCategorie = function ($categorie, string $fallbackParDefaut) use ($fichiersParCategorie): string {
        $valeur = trim((string) ($categorie->image ?? $categorie->photo ?? ''));

        if ($valeur !== '') {
            if (\Illuminate\Support\Str::startsWith($valeur, ['http://', 'https://'])) {
                return $valeur;
            }
            $nettoye = ltrim($valeur, '/');
            if (\Illuminate\Support\Str::startsWith($nettoye, ['storage/', 'front/'])) {
                return asset($nettoye);
            }
            return asset('storage/' . $nettoye);
        }

        $slugCat = \Illuminate\Support\Str::slug($categorie->nom ?? '');
        if (isset($fichiersParCategorie[$slugCat])) {
            foreach ($fichiersParCategorie[$slugCat] as $cheminCandidat) {
                if (file_exists(public_path($cheminCandidat))) {
                    return asset($cheminCandidat);
                }
            }
        }

        return $fallbackParDefaut;
    };

    $categoriesParId = collect($categories)->keyBy('id');
  @endphp

  <style>
    html,
    body {
      background: transparent !important;
    }

    body::before {
      content: "";
      position: fixed;
      inset: 0;
      background-image: url("{{ asset('front/assets/images/hero.jpg') }}");
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      z-index: -2;
      pointer-events: none;
    }

    body::after {
      content: "";
      position: fixed;
      inset: 0;
      background: rgba(255, 250, 242, 0.90);
      z-index: -1;
      pointer-events: none;
    }

    main,
    section,
    .bb-section,
    .bb-bg-cream,
    [class*="bg-white"],
    [class*="bg-cream"],
    [class*="bg-light"] {
      background-color: transparent !important;
    }
  </style>

  <!-- ==== 03. Catégories de la carte ================================= -->
  <section id="categories" class="bb-section bb-bg-cream py-5" aria-labelledby="categories-title">
    <div class="container">
      <div class="bb-section-head bb-section-head--center mb-5" data-bb-anim="up">
        <p class="bb-eyebrow"><i class="bi bi-grid-3x3-gap-fill" aria-hidden="true"></i>La carte du restaurant — Table {{ $table->numero }}</p>
        <h2 class="bb-section-head__title" id="categories-title">Nos grandes <em>catégories</em></h2>
        <p class="bb-section-head__text">Cliquez sur une catégorie pour découvrir les plats disponibles à votre table.</p>
      </div>

      <div class="row g-4 g-lg-5 justify-content-center" data-bb-anim-group="up">
        @forelse ($categories as $index => $categorie)
          @php
            $urlCategorieImage = $resoudreImageCategorie($categorie, asset('front/assets/images/category-burgers.webp'));
          @endphp

          <div class="col-12 col-sm-6 col-md-4 col-lg-3 px-3">
            <a class="bb-category-card d-block h-100 w-100" style="max-width: 100%;" href="{{ route('client.menu.categorie', $categorie) }}" data-bb-anim="up">
              <span class="bb-category-card__media d-block w-100">
                <img
                  class="w-100"
                  src="{{ $urlCategorieImage }}"
                  alt="{{ $categorie->nom }}"
                  width="500"
                  height="500"
                  loading="lazy"
                  decoding="async"
                >
                <span class="bb-category-card__tally" aria-hidden="true">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
              </span>
              <span class="bb-category-card__title mt-3 d-block">{{ $categorie->nom }}</span>
              <span class="bb-category-card__count d-block">
                {{ $categorie->description ?? 'Découvrir la catégorie' }}
              </span>
            </a>
          </div>
        @empty
          <div class="col-12">
            <div class="alert alert-light border text-center mb-0">
              Aucune catégorie disponible pour le moment.
            </div>
          </div>
        @endforelse
      </div>
    </div>
  </section>

  <!-- ==== 04. Aperçu des plats (FCFA & Allergènes) =================== -->
  <section id="carte" class="bb-section py-5" aria-labelledby="signature-title">
    <div class="container">
      <div class="bb-section-head-row mb-5">
        <div class="bb-section-head" data-bb-anim="up">
          <p class="bb-eyebrow"><i class="bi bi-fire" aria-hidden="true"></i>Aperçu de la carte</p>
          <h2 class="bb-section-head__title" id="signature-title">Nos plats <em>disponibles</em> en salle</h2>
          <p class="bb-section-head__text">
            Tarifs en FCFA. Vous êtes actuellement sur la <strong>Table {{ $table->numero }}</strong>. Cliquez sur une catégorie ci-dessus pour filtrer par famille de plats.
          </p>
        </div>
        <a class="bb-btn bb-btn--outline" href="#categories" data-bb-anim="up">
          Table {{ $table->numero }} active<i class="bi bi-qr-code-scan" aria-hidden="true"></i>
        </a>
      </div>

      <div class="row g-4 gy-5" data-bb-anim-group="up">
        @forelse ($plats as $plat)
          @php
            $listeAllergenes = $plat->allergenes instanceof \Illuminate\Support\Collection
                ? $plat->allergenes->pluck('nom')->filter()->implode(', ')
                : (is_string($plat->allergenes) ? $plat->allergenes : '');

            $categorieDuPlat = $plat->categorie ?? $categoriesParId->get($plat->categorie_id);
            $fallbackPlat = $categorieDuPlat
                ? $resoudreImageCategorie($categorieDuPlat, asset('front/assets/images/signature-burger.webp'))
                : asset('front/assets/images/signature-burger.webp');

            $valeurPhoto = trim((string) ($plat->photo ?? $plat->image ?? ''));

            if ($valeurPhoto === '') {
                $urlPhoto = $fallbackPlat;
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
            <article class="bb-dish-card h-100 d-flex flex-column" data-bb-anim="up">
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

              @if (!empty($plat->badge))
                <div class="bb-dish-card__badges">
                  <span class="bb-badge bb-badge--hot">{{ $plat->badge }}</span>
                </div>
              @endif

              <h3 class="bb-dish-card__title mt-3">{{ $plat->nom }}</h3>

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
              Aucun plat disponible pour le moment.
            </div>
          </div>
        @endforelse
      </div>
    </div>
  </section>
@endsection