@php
  $panierHeader = session('gusto.panier', []);
  $nbArticlesHeader = $nombreArticlesPanier ?? (int) collect($panierHeader)->sum('quantite');
  $totalFcfaHeader = $totalFcfaPanier ?? (int) collect($panierHeader)->sum('sous_total');
@endphp

<header class="bb-header bb-header--sticky" data-bb-header>
  <div class="container">
    <div class="bb-header__inner">

      <!-- Logo (ramène en haut de la carte client ou à l'accueil en vitrine) -->
      <a class="bb-logo" href="{{ isset($table) ? '#categories' : url('/#categories') }}" aria-label="Carte du restaurant">
        <img class="bb-logo__mark" src="{{ asset('front/assets/images/babuka-logo-mark.svg') }}" alt="Logo du restaurant" width="48" height="48">
        <span class="bb-logo__text">GUS<span>TO</span></span>
      </a>

      <!-- Navigation adaptée à la table ou à la vitrine -->
      <nav class="bb-nav" aria-label="Navigation du menu" data-bb-nav>
        <ul class="bb-nav__list">
          <li class="bb-nav__item">
            <a class="bb-nav__link" href="{{ isset($table) ? '#categories' : url('/#categories') }}">Catégories</a>
          </li>
          <li class="bb-nav__item">
            <a class="bb-nav__link" href="{{ isset($table) ? '#carte' : url('/#carte') }}">La carte</a>
          </li>
          <li class="bb-nav__item">
            <a class="bb-nav__link" href="{{ isset($table) ? '#infos' : url('/#infos') }}">Infos &amp; Horaires</a>
          </li>
        </ul>
      </nav>

      <!-- Repère de table, panier & menu mobile -->
      <div class="bb-header__actions">
        @isset($table)
          <span class="bb-btn bb-btn--sm" aria-label="Numéro de table">
            <i class="bi bi-qr-code-scan" aria-hidden="true"></i>
            <span>Table {{ $table->numero }}</span>
          </span>

          <a href="#panier"
             class="bb-btn bb-btn--sm"
             aria-label="Voir le panier"
             title="{{ number_format($totalFcfaHeader, 0, ',', ' ') }} FCFA">
            <i class="bi bi-bag" aria-hidden="true"></i>
            <span>Panier</span>
            <span class="badge rounded-pill bg-light text-dark ms-1" id="cart-count">{{ $nbArticlesHeader }}</span>
            @if ($totalFcfaHeader > 0)
              <span class="d-none d-xl-inline ms-1 small fw-semibold">
                · {{ number_format($totalFcfaHeader, 0, ',', ' ') }} FCFA
              </span>
            @endif
          </a>
        @else
          <a href="{{ url('/#parcours') }}" class="bb-btn bb-btn--sm" aria-label="Scanner le QR code de table">
            <i class="bi bi-qr-code-scan" aria-hidden="true"></i>
            <span>Mode vitrine</span>
          </a>
        @endisset

        <button type="button" class="bb-burger" data-bb-menu-open aria-label="Ouvrir le menu mobile" aria-controls="bb-mobile-menu">
          <i class="bi bi-list" aria-hidden="true"></i>
        </button>
      </div>

    </div>
  </div>
</header>