@extends('template.app')

@section('title', 'Accueil')

@section('content')
<main id="main">
  <style>
  .bb-hero--has-bg {
    position: relative;
    overflow: hidden;
  }
  .bb-hero--has-bg::before {
    content: "";
    position: absolute;
    inset: 0;
    background-image: var(--hero-bg);
    background-size: cover;
    background-position: center;
    z-index: 0;
  }
  .bb-hero--has-bg .bb-hero__bg-overlay {
    position: absolute;
    inset: 0;
    background: rgba(18, 14, 10, 0.62);
    z-index: 1;
  }
  .bb-hero--has-bg > :not(.bb-hero__bg-overlay) {
    position: relative;
    z-index: 2;
  }
  .bb-hero--has-bg .bb-hero__body {
    color: #fffaf2;
  }
  .bb-hero--has-bg .bb-hero__title,
  .bb-hero--has-bg .bb-hero__text,
  .bb-hero--has-bg .bb-hero__proof p {
    color: #fffaf2;
  }
</style>

  @php
    $trouverImageLocale = function (array $candidats, string $repli): string {
        foreach ($candidats as $chemin) {
            if (file_exists(public_path($chemin))) {
                return asset($chemin);
            }
        }
        return asset($repli);
    };

    $urlHeroPlat = $trouverImageLocale([
        'front/assets/images/hero-plat.jpg',
        'front/assets/images/hero-plat.jpeg',
        'front/assets/images/hero-plat.png',
        'front/assets/images/hero-plat.webp',
        'front/assets/images/hero-plat.avif',
    ], 'front/assets/images/restaurant-hero-dish.webp');

    $urlHeroCuisine = $trouverImageLocale([
        'front/assets/images/hero-cuisine.jpg',
        'front/assets/images/hero-cuisine.jpeg',
        'front/assets/images/hero-cuisine.png',
        'front/assets/images/hero-cuisine.webp',
        'front/assets/images/hero-cuisine.avif',
    ], 'front/assets/images/about-kitchen.webp');
  @endphp

  <!-- ==== 01. Hero =================================================== -->
  <section
    class="bb-hero bb-hero--classic bb-hero--has-bg"
    style="--hero-bg: url('{{ asset('front/assets/images/hero.jpg') }}');"
    data-bb-hero-anim
    aria-labelledby="hero-title"
  >
    <div class="bb-hero__bg-overlay" aria-hidden="true"></div>
    <span class="bb-blob bb-blob--saffron" style="width:420px;height:420px;top:-140px;right:-80px;" aria-hidden="true"></span>
    <span class="bb-dots" style="width:190px;height:190px;left:-30px;bottom:30px;" aria-hidden="true"></span>

    <div class="container">
      <div class="bb-hero__grid">

        <div class="bb-hero__body">
          <p class="bb-eyebrow" data-bb-hero-item><i class="bi bi-qr-code-scan" aria-hidden="true"></i>Commande en salle par QR code</p>
          <h1 class="bb-hero__title" id="hero-title" data-bb-hero-item>Des plats frais en salle, <em>commandés</em> depuis votre table</h1>
          <p class="bb-hero__text bb-lead" data-bb-hero-item>
            Installez-vous à votre table, scannez le QR code posé sur celle-ci pour ouvrir le menu, précisez vos préférences et suivez votre commande en temps réel sans attendre le papier.
          </p>

          <div class="bb-hero__actions" data-bb-hero-item>
            <a class="bb-btn bb-btn--lg" href="#parcours">
              <i class="bi bi-phone" aria-hidden="true"></i>Comment commander à table
            </a>
            @auth
              <a class="bb-btn bb-btn--lg bb-btn--outline" href="{{ route('dashboard') }}">
                <i class="bi bi-speedometer2" aria-hidden="true"></i>Tableau de bord
              </a>
            @else
              <a class="bb-btn bb-btn--lg bb-btn--outline" href="{{ route('login') }}">
                <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>Connexion personnel
              </a>
            @endauth
          </div>

          <div class="bb-hero__proof" data-bb-hero-item>
            <div class="bb-avatars">
              <img src="{{ asset('front/assets/images/customer-avatar-01.webp') }}" alt="Client en salle" width="92" height="92" loading="lazy" decoding="async">
              <img src="{{ asset('front/assets/images/customer-avatar-02.webp') }}" alt="Client en salle" width="92" height="92" loading="lazy" decoding="async">
              <img src="{{ asset('front/assets/images/customer-avatar-04.webp') }}" alt="Client en salle" width="92" height="92" loading="lazy" decoding="async">
              <img src="{{ asset('front/assets/images/customer-avatar-07.webp') }}" alt="Client en salle" width="92" height="92" loading="lazy" decoding="async">
            </div>
            <div>
              <div class="bb-rating" role="img" aria-label="Note de 4,9 sur 5"><i class="bi bi-star-fill" aria-hidden="true"></i><i class="bi bi-star-fill" aria-hidden="true"></i><i class="bi bi-star-fill" aria-hidden="true"></i><i class="bi bi-star-fill" aria-hidden="true"></i><i class="bi bi-star-fill" aria-hidden="true"></i></div>
              <p class="mb-0"><strong>4,9 / 5</strong> sur 2 480 avis en salle</p>
            </div>
          </div>
        </div>

        <div class="bb-hero__media">
          <div class="bb-hero__media-main bb-ratio bb-ratio--4x5" data-bb-hero-media>
            <img src="{{ $urlHeroPlat }}" alt="Plat préparé à la minute servi en salle" width="1200" height="1400" fetchpriority="high" decoding="async">
          </div>

          <div class="bb-hero__media-sub bb-ratio bb-ratio--1x1" data-bb-hero-float>
            <img src="{{ $urlHeroCuisine }}" alt="Équipe en cuisine préparant les commandes" width="1000" height="1000" loading="lazy" decoding="async">
          </div>

          <div class="bb-chip bb-chip--float" style="top:8%; left:-4%;" data-bb-hero-float>
            <span class="bb-chip__icon"><i class="bi bi-stopwatch" aria-hidden="true"></i></span>
            <span>
              <span class="bb-chip__value">&lt; 2 min</span>
              <span class="bb-chip__label">Pour commander à table</span>
            </span>
          </div>

          <div class="bb-seal bb-hero__seal" data-bb-hero-float aria-hidden="true">
            <svg class="bb-seal__text" viewBox="0 0 132 132">
              <defs>
                <path id="gusto-seal-path" d="M66,66 m-47,0 a47,47 0 1,1 94,0 a47,47 0 1,1 -94,0"></path>
              </defs>
              <text font-size="11" font-weight="700" letter-spacing="2.6" fill="#F2B138">
                <textPath href="#gusto-seal-path">SCAN QR CODE &#183; EN SALLE &#183; TEMPS RÉEL &#183; </textPath>
              </text>
            </svg>
            <i class="bi bi-fire bb-seal__icon"></i>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ==== Bandeau défilant =============================================== -->
  <div class="bb-marquee" aria-hidden="true">
    <div class="bb-marquee__track">
      <div class="bb-marquee__group">
        <span class="bb-marquee__item">Commande par QR Code<i class="bi bi-asterisk" aria-hidden="true"></i></span>
        <span class="bb-marquee__item">Produits Frais du Jour<i class="bi bi-asterisk" aria-hidden="true"></i></span>
        <span class="bb-marquee__item">Suivi en Temps Réel<i class="bi bi-asterisk" aria-hidden="true"></i></span>
        <span class="bb-marquee__item">Commentaires Personnalisés<i class="bi bi-asterisk" aria-hidden="true"></i></span>
        <span class="bb-marquee__item">Service en Salle<i class="bi bi-asterisk" aria-hidden="true"></i></span>
      </div>
      <div class="bb-marquee__group">
        <span class="bb-marquee__item">Commande par QR Code<i class="bi bi-asterisk" aria-hidden="true"></i></span>
        <span class="bb-marquee__item">Produits Frais du Jour<i class="bi bi-asterisk" aria-hidden="true"></i></span>
        <span class="bb-marquee__item">Suivi en Temps Réel<i class="bi bi-asterisk" aria-hidden="true"></i></span>
        <span class="bb-marquee__item">Commentaires Personnalisés<i class="bi bi-asterisk" aria-hidden="true"></i></span>
        <span class="bb-marquee__item">Service en Salle<i class="bi bi-asterisk" aria-hidden="true"></i></span>
      </div>
    </div>
  </div>

  <!-- ==== 02. Parcours en salle & Identité du restaurant ============== -->
  <section id="parcours" class="bb-section" aria-labelledby="about-title">
    @php
      $cheminInterieur = $trouverImageLocale([
          'front/assets/images/interieur.avif',
          'front/assets/images/interieur.webp',
          'front/assets/images/interieur.jpg',
      ], 'front/assets/images/restaurant-interior.webp');

      $cheminQrTable = $trouverImageLocale([
          'front/assets/images/categories/qr.jpg',
          'front/assets/images/categories/qr.jpeg',
          'front/assets/images/categories/qr.png',
          'front/assets/images/categories/qr.webp',
          'front/assets/images/qr.jpg',
          'front/assets/images/qr.jpeg',
          'front/assets/images/qr.png',
          'front/assets/images/qr.webp',
      ], 'front/assets/images/fresh-ingredients.webp');
    @endphp
    <div class="container">
      <div class="row align-items-center g-5">

        <div class="col-lg-6">
          <div class="position-relative">
            <div class="bb-ratio bb-ratio--4x3" style="border-radius:var(--bb-radius-xl); overflow:hidden;" data-bb-anim="clip">
              <img src="{{ $cheminInterieur }}" alt="Salle du restaurant prête pour le service" width="1200" height="800" loading="lazy" decoding="async">
            </div>
            <div class="bb-ratio bb-ratio--1x1 d-none d-sm-block" style="position:absolute; right:-8px; bottom:-46px; width:44%; border-radius:var(--bb-radius-lg); overflow:hidden; border:10px solid var(--bb-white); box-shadow:var(--bb-shadow-md);" data-bb-anim="scale" data-bb-delay="0.15">
              <img src="{{ $cheminQrTable }}" alt="Commande à table sur smartphone via QR code" width="1000" height="800" loading="lazy" decoding="async">
            </div>
            <div class="bb-ticket bb-ticket--about" data-bb-anim="left" data-bb-delay="0.2">
              <span class="bb-ticket__pin" aria-hidden="true"></span>
              <span class="bb-ticket__stub"><i class="bi bi-qr-code" aria-hidden="true"></i></span>
              <span class="bb-ticket__body">
                <span class="bb-ticket__value">Sans compte</span>
                <span class="bb-ticket__label">Directement depuis la table</span>
              </span>
            </div>
          </div>
        </div>

        <div class="col-lg-6 ps-lg-5 pt-5 pt-lg-0">
          <p class="bb-eyebrow" data-bb-anim="up"><i class="bi bi-egg-fried" aria-hidden="true"></i>Notre fonctionnement en salle</p>
          <h2 id="about-title" data-bb-anim="up" data-bb-delay="0.05">Une liaison fluide entre <em>la table, la salle et la cuisine</em></h2>
          <p data-bb-anim="up" data-bb-delay="0.1">
            Une fois installé, scannez le QR code de votre table avec votre téléphone. Votre table est reconnue automatiquement : vous composez votre commande en quelques clics, ajoutez vos consignes par plat (par exemple <em>« sans piment »</em>) et suivez chaque étape jusqu'au service.
          </p>

          <div class="bb-docket mt-5" data-bb-anim-group="up">
            <div class="bb-docket__item" data-bb-anim="up">
              <div class="bb-docket__icon"><i class="bi bi-1-circle-fill" aria-hidden="true"></i></div>
              <div>
                <h3 class="bb-docket__title">1. Scannez le QR code de votre table</h3>
                <p class="bb-docket__text">Accès immédiat au menu de votre table, sans création de compte ni saisie complexe.</p>
              </div>
            </div>
            <div class="bb-docket__item" data-bb-anim="up" data-bb-delay="0.05">
              <div class="bb-docket__icon"><i class="bi bi-2-circle-fill" aria-hidden="true"></i></div>
              <div>
                <h3 class="bb-docket__title">2. Commandez avec vos commentaires</h3>
                <p class="bb-docket__text">Consultez prix en FCFA et allergènes, précisez vos remarques sur chaque plat et envoyez en moins de 2 minutes.</p>
              </div>
            </div>
            <div class="bb-docket__item" data-bb-anim="up" data-bb-delay="0.1">
              <div class="bb-docket__icon"><i class="bi bi-3-circle-fill" aria-hidden="true"></i></div>
              <div>
                <h3 class="bb-docket__title">3. Suivez l'avancement en direct</h3>
                <p class="bb-docket__text">Suivez les statuts sans recharger la page (Reçue, Validée, En cours, Prête, Servie) et réglez auprès du serveur.</p>
              </div>
            </div>
          </div>

          <div class="bb-cluster mt-5" data-bb-anim="up" data-bb-delay="0.15">
            <a class="bb-btn" href="#categories">
              Découvrir nos catégories<i class="bi bi-arrow-right" aria-hidden="true"></i>
            </a>
            <div>
              <p class="mb-0" style="font-family:var(--bb-font-script); font-size:1.9rem; line-height:1; color:var(--bb-paprika);">Équipe GUSTO</p>
              <p class="mb-0" style="font-size:var(--bb-fs-xs); font-weight:700; letter-spacing:.12em; text-transform:uppercase; color:var(--bb-muted);">Salle · Cuisine · Direction</p>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ==== 03. Catégories de la carte ================================= -->
  <section id="categories" class="bb-section bb-bg-cream" aria-labelledby="categories-title">
    <div class="container">
      <div class="bb-section-head bb-section-head--center" data-bb-anim="up">
        <p class="bb-eyebrow"><i class="bi bi-grid-3x3-gap-fill" aria-hidden="true"></i>La carte du restaurant</p>
        <h2 class="bb-section-head__title" id="categories-title">Nos grandes <em>catégories</em></h2>
        <p class="bb-section-head__text">Des recettes préparées sur place : entrées, plats principaux, desserts et boissons à découvrir à table.</p>
      </div>

      <div class="row g-4 justify-content-center" data-bb-anim-group="up">
        @foreach ($categories as $index => $categorie)
          @php
            $lienCategorie = session()->has('table_id')
              ? route('client.menu.categorie', $categorie)
              : '#parcours';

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

            $urlCategorieImage = asset('front/assets/images/category-burgers.webp');
            $valeurCategorieImage = trim((string) ($categorie->image ?? $categorie->photo ?? ''));

            if ($valeurCategorieImage !== '') {
                if (\Illuminate\Support\Str::startsWith($valeurCategorieImage, ['http://', 'https://'])) {
                    $urlCategorieImage = $valeurCategorieImage;
                } else {
                    $cheminCatNettoye = ltrim($valeurCategorieImage, '/');
                    if (\Illuminate\Support\Str::startsWith($cheminCatNettoye, ['storage/', 'front/'])) {
                        $urlCategorieImage = asset($cheminCatNettoye);
                    } else {
                        $urlCategorieImage = asset('storage/' . $cheminCatNettoye);
                    }
                }
            } elseif (isset($fichiersParCategorie[$slugCat])) {
                foreach ($fichiersParCategorie[$slugCat] as $cheminCandidat) {
                    if (file_exists(public_path($cheminCandidat))) {
                        $urlCategorieImage = asset($cheminCandidat);
                        break;
                    }
                }
            }
          @endphp
          <div class="col-6 col-md-4 col-lg-3">
            <a class="bb-category-card" href="{{ $lienCategorie }}" data-bb-anim="up">
              <span class="bb-category-card__media">
                <img src="{{ $urlCategorieImage }}" alt="{{ $categorie->nom }}" width="500" height="500" loading="lazy" decoding="async">
                <span class="bb-category-card__tally" aria-hidden="true">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
              </span>
              <span class="bb-category-card__title">{{ $categorie->nom }}</span>
              <span class="bb-category-card__count">{{ $categorie->description ?? 'Découvrir la catégorie' }}</span>
            </a>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- ==== 04. Aperçu des plats (FCFA & Allergènes) =================== -->
  <section id="carte" class="bb-section" aria-labelledby="signature-title">
    <div class="container">
      <div class="bb-section-head-row">
        <div class="bb-section-head" data-bb-anim="up">
          <p class="bb-eyebrow"><i class="bi bi-fire" aria-hidden="true"></i>Aperçu de la carte</p>
          <h2 class="bb-section-head__title" id="signature-title">Quelques plats <em>phares</em> en salle</h2>
          <p class="bb-section-head__text">
            Tarifs indicatifs en FCFA et allergènes signalés. Pour composer votre panier et envoyer votre commande, scannez le QR code de votre table.
          </p>
        </div>
        <a class="bb-btn bb-btn--outline" href="#parcours" data-bb-anim="up">
          Scanner sa table<i class="bi bi-qr-code-scan" aria-hidden="true"></i>
        </a>
      </div>

      <div class="row g-4" data-bb-anim-group="up">
        @forelse ($platsPhares as $plat)
          @php
            $valeurPhoto = trim((string) ($plat->photo ?? $plat->image ?? ''));
            $fallbackPhoto = asset('front/assets/images/signature-burger.webp');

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
          <div class="col-sm-6 col-lg-3">
            <article class="bb-dish-card" data-bb-anim="up">
              <div class="bb-dish-card__media bb-ratio bb-ratio--1x1">
                <img src="{{ $urlPhoto }}" alt="{{ $plat->nom }}" width="800" height="800" loading="lazy" decoding="async">
              </div>
              @if ($plat->categorie)
                <div class="bb-dish-card__badges">
                  <span class="bb-badge bb-badge--hot">{{ $plat->categorie->nom }}</span>
                </div>
              @endif
              <h3 class="bb-dish-card__title">{{ $plat->nom }}</h3>
              @if (!empty($plat->description))
                <p class="bb-dish-card__text">{{ $plat->description }}</p>
              @endif
              @if ($plat->relationLoaded('allergenes') && $plat->allergenes->isNotEmpty())
                <p class="small text-muted mb-3">
                  <i class="bi bi-exclamation-circle me-1" aria-hidden="true"></i>Allergènes : {{ $plat->allergenes->pluck('nom')->implode(', ') }}
                </p>
              @endif
              <div class="bb-dish-card__foot">
                <p class="bb-price">
                  <span class="bb-price__now">{{ number_format($plat->prix, 0, ',', ' ') }} FCFA</span>
                </p>
                <span class="small fw-semibold text-muted">À table via QR</span>
              </div>
            </article>
          </div>
        @empty
          <div class="col-12">
            <div class="alert alert-light border">
              Aucun plat disponible pour l'aperçu de la carte pour le moment.
            </div>
          </div>
        @endforelse
      </div>
    </div>
  </section>

  <!-- ==== 05. Organisation interne & Infos pratiques ================= -->
  <section id="infos" class="bb-section bb-bg-cream" aria-labelledby="why-title">
    <div class="container">
      <div class="row g-5 align-items-center">

        <div class="col-lg-5">
          <p class="bb-eyebrow" data-bb-anim="up"><i class="bi bi-shield-check" aria-hidden="true"></i>Organisation &amp; Fiabilité</p>
          <h2 id="why-title" data-bb-anim="up" data-bb-delay="0.05">Un service clair pour <em>les clients et l'équipe</em></h2>
          <p data-bb-anim="up" data-bb-delay="0.1">
            Chaque commande suit un circuit maîtrisé de la table jusqu'à l'encaissement auprès du serveur, avec un suivi des statuts, des stocks et des tickets numérotés.
          </p>

          <div class="row g-4 mt-3" data-bb-anim-group="up">
            <div class="col-6">
              <div class="bb-stat bb-stat--left" data-bb-anim="up">
                <p class="bb-stat__value"><span data-bb-counter="3">0</span><span class="bb-stat__suffix">s</span></p>
                <p class="bb-stat__label">Mise à jour des statuts</p>
              </div>
            </div>
            <div class="col-6">
              <div class="bb-stat bb-stat--left" data-bb-anim="up">
                <p class="bb-stat__value"><span data-bb-counter="4">0</span><span class="bb-stat__suffix"> rôles</span></p>
                <p class="bb-stat__label">Client, Serveur, Cuisine, Admin</p>
              </div>
            </div>
          </div>

          <div class="mt-4" data-bb-anim="up" data-bb-delay="0.15">
            @auth
              <a class="bb-btn" href="{{ route('dashboard') }}">
                <i class="bi bi-speedometer2" aria-hidden="true"></i>Tableau de bord
              </a>
            @else
              <a class="bb-btn" href="{{ route('login') }}">
                <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>Espace personnel
              </a>
            @endauth
          </div>
        </div>

        <div class="col-lg-7">
          <div class="row g-4" data-bb-anim-group="up">
            <div class="col-md-6">
              <div class="p-4 bg-white rounded-4 shadow-sm h-100" data-bb-anim="up">
                <h3 class="h5 mb-2"><i class="bi bi-phone-vibrate text-warning me-2" aria-hidden="true"></i>Parcours Client</h3>
                <p class="mb-0 small text-muted">Commande sans compte via le QR code de la table, commentaires par plat, suivi des étapes en direct et annulation possible tant que la commande n'est pas en préparation.</p>
              </div>
            </div>
            <div class="col-md-6">
              <div class="p-4 bg-white rounded-4 shadow-sm h-100" data-bb-anim="up">
                <h3 class="h5 mb-2"><i class="bi bi-display text-warning me-2" aria-hidden="true"></i>Salle &amp; Cuisine</h3>
                <p class="mb-0 small text-muted">Validation ou refus motivé par le serveur, transmission vers l'écran cuisine avec commentaires bien visibles, et alerte dès qu'un plat est prêt à être servi.</p>
              </div>
            </div>
            <div class="col-md-6">
              <div class="p-4 bg-white rounded-4 shadow-sm h-100" data-bb-anim="up">
                <h3 class="h5 mb-2"><i class="bi bi-cash-coin text-warning me-2" aria-hidden="true"></i>Encaissement en Salle</h3>
                <p class="mb-0 small text-muted">Après le service, le serveur enregistre le règlement (espèces, carte ou mobile money, y compris paiement mixte) et génère le ticket numéroté.</p>
              </div>
            </div>
            <div class="col-md-6">
              <div class="p-4 bg-white rounded-4 shadow-sm h-100" data-bb-anim="up">
                <h3 class="h5 mb-2"><i class="bi bi-graph-up-arrow text-warning me-2" aria-hidden="true"></i>Pilotage &amp; Stocks</h3>
                <p class="mb-0 small text-muted">Gestion des catégories, plats, tables/QR codes, ingrédients, seuils d'alerte, comptes employés et statistiques du jour depuis l'espace d'administration.</p>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

</main>
@endsection