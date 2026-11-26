<header class="bb-header bb-header--sticky" data-bb-header>
  <div class="container">
    <div class="bb-header__inner">

      <!-- Logo -->
      <a class="bb-logo" href="/" aria-label="Accueil du restaurant">
        <img class="bb-logo__mark" src="front/assets/images/babuka-logo-mark.svg" alt="Logo du restaurant" width="48" height="48">
        <span class="bb-logo__text">GUS<span>TO</span></span>
      </a>

      <!-- Navigation principale -->
      <nav class="bb-nav" aria-label="Navigation principale" data-bb-nav>
        <ul class="bb-nav__list">
          <li class="bb-nav__item">
            <a class="bb-nav__link" href="/">Accueil</a>
          </li>
          <li class="bb-nav__item">
            <a class="bb-nav__link" href="/#parcours">Parcours QR Code</a>
          </li>
          <li class="bb-nav__item">
            <a class="bb-nav__link" href="/#categories">Catégories</a>
          </li>
          <li class="bb-nav__item">
            <a class="bb-nav__link" href="/#contact">Contacts</a>
          </li>
          <li class="bb-nav__item">
            <a class="bb-nav__link" href="#infos">Infos &amp; Horaires</a>
          </li>
        </ul>
      </nav>

      <!-- Actions -->
      <div class="bb-header__actions">
        @auth
          <a class="bb-btn bb-btn--sm" href="{{ route('dashboard') }}" aria-label="Tableau de bord de l'équipe">
            <i class="bi bi-speedometer2" aria-hidden="true"></i>
            <span>Tableau de bord</span>
          </a>
        @else
          <a class="bb-btn bb-btn--sm" href="{{ route('login') }}" aria-label="Connexion de l'équipe">
            <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>
            <span>Connexion personnel</span>
          </a>
        @endauth
        <button type="button" class="bb-burger" data-bb-menu-open aria-label="Ouvrir le menu mobile" aria-controls="bb-mobile-menu">
          <i class="bi bi-list" aria-hidden="true"></i>
        </button>
      </div>

    </div>
  </div>
</header>