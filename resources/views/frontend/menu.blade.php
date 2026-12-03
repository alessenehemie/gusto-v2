@extends('layouts.client')

@section('title', 'Menu — GUSTO')

@section('content')
  @php
    $panier = $panier ?? session('gusto.panier', []);
    $totalFcfa = (int) ($totalFcfa ?? collect($panier)->sum('sous_total'));
    $nombreArticles = (int) ($nombreArticles ?? collect($panier)->sum('quantite'));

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
        <p class="bb-section-head__text">Cliquez sur une catégorie pour découvrir les plats de votre table.</p>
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

  <!-- ==== 04. Plats (FCFA, Allergènes & Ajout Panier) ================ -->
  <section id="carte" class="bb-section py-5" aria-labelledby="signature-title">
    <div class="container">
      <div class="bb-section-head-row mb-4">
        <div class="bb-section-head" data-bb-anim="up">
          <p class="bb-eyebrow"><i class="bi bi-fire" aria-hidden="true"></i>Carte de la salle</p>
          <h2 class="bb-section-head__title" id="signature-title">Nos plats — <em>Table {{ $table->numero }}</em></h2>
          <p class="bb-section-head__text">
            Tarifs en FCFA. Ajoutez vos plats au panier avec une consigne (200 caractères maximum).
          </p>
        </div>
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

      {{-- Erreurs de validation --}}
      @if ($errors->any())
        <div class="alert alert-danger rounded-3 mb-4" role="alert">
          <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <div class="row g-4 gy-5" data-bb-anim-group="up">
        @forelse ($plats as $plat)
          @php
            $allergenesCollection = $plat->allergenes instanceof \Illuminate\Support\Collection
                ? $plat->allergenes->filter(fn ($a) => !empty($a->nom ?? $a))
                : collect();

            $estDisponible = (bool) ($plat->disponible ?? true);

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

              <div class="d-flex align-items-center justify-content-between gap-2 mt-3 flex-wrap">
                <h3 class="bb-dish-card__title mb-0">{{ $plat->nom }}</h3>

                @if ($estDisponible)
                  <span class="badge rounded-pill text-bg-success">Disponible</span>
                @else
                  <span class="badge rounded-pill text-bg-secondary">Indisponible</span>
                @endif
              </div>

              @if (!empty($plat->badge))
                <div class="bb-dish-card__badges mt-2">
                  <span class="bb-badge bb-badge--hot">{{ $plat->badge }}</span>
                </div>
              @endif

              @if (!empty($plat->description))
                <p class="bb-dish-card__text mt-2">{{ $plat->description }}</p>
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

              <div class="bb-dish-card__foot mt-auto pt-2 border-top">
                <p class="bb-price mb-2">
                  <span class="bb-price__now">{{ number_format((int) $plat->prix, 0, ',', ' ') }} FCFA</span>
                </p>

                @if ($estDisponible)
                  <form method="POST" action="{{ route('client.panier.ajouter', $plat) }}" class="w-100">
                    @csrf
                    <div class="row g-2 mb-2">
                      <div class="col-4">
                        <label for="qte-{{ $plat->id }}" class="form-label small mb-1">Qté</label>
                        <input
                          id="qte-{{ $plat->id }}"
                          type="number"
                          name="quantite"
                          value="1"
                          min="1"
                          max="50"
                          class="form-control form-control-sm"
                        >
                      </div>
                      <div class="col-8">
                        <label for="com-{{ $plat->id }}" class="form-label small mb-1">Commentaire (≤ 200 car.)</label>
                        <input
                          id="com-{{ $plat->id }}"
                          type="text"
                          name="commentaire"
                          maxlength="200"
                          placeholder="Ex. sans piment..."
                          class="form-control form-control-sm"
                        >
                      </div>
                    </div>

                    <button type="submit" class="bb-btn bb-btn--primary w-100 justify-content-center">
                      Ajouter au panier <i class="bi bi-plus-lg" aria-hidden="true"></i>
                    </button>
                  </form>
                @else
                  <button type="button" class="bb-btn bb-btn--outline w-100 justify-content-center" disabled>
                    Indisponible pour le moment
                  </button>
                @endif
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

      <!-- ==== 05. Panier en session (Table active) =================== -->
      <div id="panier" class="mt-5 pt-4">
        <div class="card border shadow-sm rounded-4">
          <div class="card-body p-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
              <div>
                <h2 class="h4 mb-1">Votre panier — Table {{ $table->numero }}</h2>
                <p class="text-muted small mb-0">{{ $nombreArticles }} article(s) en session</p>
              </div>

              @if (!empty($panier))
                <form method="POST" action="{{ route('client.panier.vider') }}">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-trash me-1" aria-hidden="true"></i>Vider le panier
                  </button>
                </form>
              @endif
            </div>

            @if (empty($panier))
              <div class="alert alert-light border mb-0">
                Votre panier est vide. Ajoutez un plat disponible ci-dessus pour commencer.
              </div>
            @else
              <div class="vstack gap-3">
                @foreach ($panier as $ligne)
                  <div class="border rounded-3 p-3">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                      <div>
                        <div class="fw-bold">{{ $ligne['nom'] }}</div>
                        <div class="small text-muted">
                          {{ number_format((int) $ligne['prix_unitaire'], 0, ',', ' ') }} FCFA × {{ (int) $ligne['quantite'] }}
                        </div>
                        @if (!empty($ligne['commentaire']))
                          <div class="small text-warning-emphasis mt-1">
                            <i class="bi bi-chat-left-text me-1" aria-hidden="true"></i>{{ $ligne['commentaire'] }}
                          </div>
                        @endif
                      </div>

                      <div class="fw-bold text-end text-nowrap">
                        {{ number_format((int) $ligne['sous_total'], 0, ',', ' ') }} FCFA
                      </div>
                    </div>

                    <div class="d-flex flex-column flex-md-row align-items-stretch align-items-md-center justify-content-between gap-2 pt-2 border-top">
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
                          class="form-control form-control-sm"
                          style="max-width: 85px;"
                        >
                        <input
                          type="text"
                          name="commentaire"
                          value="{{ $ligne['commentaire'] ?? '' }}"
                          maxlength="200"
                          placeholder="Commentaire (≤ 200 car.)"
                          aria-label="Commentaire pour {{ $ligne['nom'] }}"
                          class="form-control form-control-sm flex-grow-1"
                        >
                        <button type="submit" class="btn btn-sm btn-dark">
                          Mettre à jour
                        </button>
                      </form>

                      <form method="POST" action="{{ route('client.panier.supprimer', $ligne['plat_id']) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-secondary w-100">
                          Retirer
                        </button>
                      </form>
                    </div>
                  </div>
                @endforeach
              </div>

              <div class="d-flex justify-content-between align-items-center border-top pt-3 mt-4">
                <span class="fw-bold fs-6">Total de la commande</span>
                <span class="fw-bold fs-5">{{ number_format($totalFcfa, 0, ',', ' ') }} FCFA</span>
              </div>

              <form method="POST" action="{{ route('client.panier.valider') }}" class="border-top pt-3 mt-3">
                @csrf
                <div class="row g-2 mb-3">
                  <div class="col-12 col-sm-6">
                    <label for="nom_client" class="form-label small mb-1">Nom *</label>
                    <input
                      id="nom_client"
                      type="text"
                      name="nom_client"
                      value="{{ old('nom_client') }}"
                      maxlength="50"
                      required
                      placeholder="Ex. Koné"
                      class="form-control form-control-sm"
                    >
                  </div>
                  <div class="col-12 col-sm-6">
                    <label for="prenom_client" class="form-label small mb-1">Prénom *</label>
                    <input
                      id="prenom_client"
                      type="text"
                      name="prenom_client"
                      value="{{ old('prenom_client') }}"
                      maxlength="100"
                      required
                      placeholder="Ex. Aya"
                      class="form-control form-control-sm"
                    >
                  </div>
                </div>

                <button type="submit" class="bb-btn bb-btn--primary w-100 justify-content-center">
                  Valider la commande <i class="bi bi-check2-circle ms-1" aria-hidden="true"></i>
                </button>
              </form>
            @endif
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection