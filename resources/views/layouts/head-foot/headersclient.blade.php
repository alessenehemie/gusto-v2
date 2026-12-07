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
          <span class="bb-btn bb-btn--sm d-none d-md-inline-flex" aria-label="Numéro de table">
            <i class="bi bi-qr-code-scan" aria-hidden="true"></i>
            <span>Table {{ $table->numero }}</span>
          </span>

          <a href="#panier"
             class="bb-btn bb-btn--sm gusto-mobile-cart-btn"
             aria-label="Voir le panier"
             title="{{ number_format($totalFcfaHeader, 0, ',', ' ') }} FCFA">
            <i class="bi bi-bag" aria-hidden="true"></i>
            <span class="d-none d-sm-inline">Panier</span>
            <span class="badge rounded-pill bg-light text-dark ms-1" id="cart-count">{{ $nbArticlesHeader }}</span>
            @if ($totalFcfaHeader > 0)
              <span class="d-none d-xl-inline ms-1 small fw-semibold">
                · {{ number_format($totalFcfaHeader, 0, ',', ' ') }} FCFA
              </span>
            @endif
          </a>
        @else
          <a href="{{ url('/#parcours') }}" class="bb-btn bb-btn--sm d-none d-sm-inline-flex" aria-label="Scanner le QR code de table">
            <i class="bi bi-qr-code-scan" aria-hidden="true"></i>
            <span>Mode vitrine</span>
          </a>
        @endisset

        <button type="button"
                class="bb-burger"
                data-bb-menu-open
                aria-label="Ouvrir le menu mobile"
                aria-controls="bb-mobile-menu"
                aria-expanded="false">
          <i class="bi bi-list" aria-hidden="true"></i>
        </button>
      </div>

    </div>
  </div>
</header>

<div id="bb-mobile-menu" class="gusto-mobile-drawer" hidden>
  <div class="gusto-mobile-drawer__panel">
    <div class="d-flex align-items-center justify-content-between mb-3">
      <strong class="fs-6">Menu GUSTO</strong>
      <button type="button" class="btn btn-sm btn-outline-secondary" data-bb-menu-close aria-label="Fermer le menu mobile">
        <i class="bi bi-x-lg" aria-hidden="true"></i>
      </button>
    </div>

    <ul class="list-unstyled d-flex flex-column gap-2 mb-3">
      <li><a class="d-block py-1 text-decoration-none" href="{{ isset($table) ? '#categories' : url('/#categories') }}" data-bb-menu-close>Catégories</a></li>
      <li><a class="d-block py-1 text-decoration-none" href="{{ isset($table) ? '#carte' : url('/#carte') }}" data-bb-menu-close>La carte</a></li>
      <li><a class="d-block py-1 text-decoration-none" href="{{ isset($table) ? '#infos' : url('/#infos') }}" data-bb-menu-close>Infos &amp; Horaires</a></li>
      @isset($table)
        <li>
          <a class="d-block py-1 text-decoration-none fw-semibold" href="#panier" data-bb-menu-close>
            <i class="bi bi-bag me-1" aria-hidden="true"></i>
            Panier ({{ $nbArticlesHeader }})
          </a>
        </li>
      @endisset
    </ul>
  </div>
</div>

<style>
  .gusto-mobile-drawer {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.55);
    z-index: 1080;
    display: none;
  }
  .gusto-mobile-drawer.is-open {
    display: block;
  }
  .gusto-mobile-drawer__panel {
    position: fixed;
    top: 0;
    right: 0;
    width: min(82vw, 320px);
    height: 100vh;
    background: var(--gusto-client-btn-bg, #ffffff);
    color: var(--gusto-client-btn-ink, #1c1815);
    padding: 1.25rem;
    overflow-y: auto;
    box-shadow: -8px 0 24px rgba(0, 0, 0, 0.25);
  }
  @media (max-width: 991.98px) {
    .bb-header__actions .gusto-mobile-cart-btn {
      display: inline-flex !important;
      align-items: center;
      padding: 0.35rem 0.6rem;
    }
  }
</style>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const drawer = document.getElementById('bb-mobile-menu');
    if (!drawer) return;

    const openButtons = document.querySelectorAll('[data-bb-menu-open]');
    const closeButtons = drawer.querySelectorAll('[data-bb-menu-close]');

    function setDrawerOpen(open) {
      drawer.hidden = !open;
      drawer.classList.toggle('is-open', open);
      openButtons.forEach((btn) => btn.setAttribute('aria-expanded', String(open)));
    }

    openButtons.forEach((btn) => {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        setDrawerOpen(drawer.hidden);
      });
    });

    closeButtons.forEach((btn) => {
      btn.addEventListener('click', function () {
        setDrawerOpen(false);
      });
    });

    drawer.addEventListener('click', function (e) {
      if (e.target === drawer) {
        setDrawerOpen(false);
      }
    });
  });
</script>