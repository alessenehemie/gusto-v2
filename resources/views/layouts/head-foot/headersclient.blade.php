<header class="bb-header bb-header--sticky" data-bb-header>
  <div class="container">
    <div class="bb-header__inner">

      <!-- Logo (ramène en haut de la carte client) -->
      <a class="bb-logo" href="#categories" aria-label="Carte du restaurant">
        <img class="bb-logo__mark" src="{{ asset('front/assets/images/babuka-logo-mark.svg') }}" alt="Logo du restaurant" width="48" height="48">
        <span class="bb-logo__text">GUS<span>TO</span></span>
      </a>

      <!-- Navigation adaptée à la table -->
      <nav class="bb-nav" aria-label="Navigation du menu" data-bb-nav>
        <ul class="bb-nav__list">
          <li class="bb-nav__item">
            <a class="bb-nav__link" href="#categories">Catégories</a>
          </li>
          <li class="bb-nav__item">
            <a class="bb-nav__link" href="#carte">La carte</a>
          </li>
          <li class="bb-nav__item">
            <a class="bb-nav__link" href="#infos">Infos &amp; Horaires</a>
          </li>
        </ul>
      </nav>

      <!-- Repère de table, panier & menu mobile -->
      <div class="bb-header__actions">
        <span class="bb-btn bb-btn--sm" aria-label="Numéro de table">
          <i class="bi bi-qr-code-scan" aria-hidden="true"></i>
          <span>Table {{ $table->numero }}</span>
        </span>

        <a href="#panier" class="bb-btn bb-btn--sm" aria-label="Voir le panier">
          <i class="bi bi-bag" aria-hidden="true"></i>
          <span>Panier</span>
          <span class="badge rounded-pill bg-light text-dark ms-1" id="cart-count">0</span>
        </a>

        <button type="button" class="bb-burger" data-bb-menu-open aria-label="Ouvrir le menu mobile" aria-controls="bb-mobile-menu">
          <i class="bi bi-list" aria-hidden="true"></i>
        </button>
      </div>

    </div>
  </div>
</header>