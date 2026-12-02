<footer id="infos" class="bb-footer bb-grain">
  <div class="bb-footer__main">
    <div class="container">
      <div class="row g-5">

        <!-- Colonne Marque & Réseaux -->
        <div class="col-lg-4">
          <a class="bb-logo mb-4" href="{{ isset($table) ? '#categories' : url('/#categories') }}" aria-label="GUSTO - Retour en haut de la carte">
            <img class="bb-logo__mark" src="{{ asset('front/assets/images/babuka-logo-mark.svg') }}" alt="Logo GUSTO" width="48" height="48">
            <span class="bb-logo__text">GUS<span>TO</span></span>
          </a>
          <p class="bb-footer__about">
            @isset($table)
              Service en salle à la <strong>Table {{ $table->numero }}</strong> : consultez la carte, composez votre commande et suivez sa préparation avec l'équipe de salle et de cuisine.
            @else
              Aperçu de la carte GUSTO : découvrez nos catégories, nos plats et nos allergènes avant de scanner le QR code de votre table en salle.
            @endisset
          </p>
          <ul class="bb-socials bb-socials--ghost" aria-label="Réseaux sociaux">
            <li><a href="#" target="_blank" rel="noopener noreferrer" aria-label="GUSTO sur Facebook"><i class="bi bi-facebook" aria-hidden="true"></i></a></li>
            <li><a href="#" target="_blank" rel="noopener noreferrer" aria-label="GUSTO sur Instagram"><i class="bi bi-instagram" aria-hidden="true"></i></a></li>
            <li><a href="#" target="_blank" rel="noopener noreferrer" aria-label="GUSTO sur TikTok"><i class="bi bi-tiktok" aria-hidden="true"></i></a></li>
            <li><a href="#" target="_blank" rel="noopener noreferrer" aria-label="GUSTO sur YouTube"><i class="bi bi-youtube" aria-hidden="true"></i></a></li>
          </ul>
        </div>

        <!-- Colonne Navigation Menu (reliée au header) -->
        <div class="col-6 col-lg-2">
          <h2 class="bb-footer__title">La Carte</h2>
          <ul class="bb-footer__list">
            <li><a href="{{ isset($table) ? '#categories' : url('/#categories') }}">Catégories</a></li>
            <li><a href="{{ isset($table) ? '#carte' : url('/#carte') }}">Aperçu de la Carte</a></li>
            @isset($table)
              <li><a href="#panier">Mon Panier</a></li>
            @else
              <li><a href="{{ url('/#parcours') }}">Commander à table</a></li>
            @endisset
            <li><a href="{{ isset($table) ? '#infos' : '#infos' }}">Infos &amp; Horaires</a></li>
          </ul>
        </div>

        <!-- Colonne Service en Salle / Mode Vitrine -->
        <div class="col-6 col-lg-2">
          @isset($table)
            <h2 class="bb-footer__title">Table {{ $table->numero }}</h2>
            <ul class="bb-footer__list">
              <li><a href="#categories">Table {{ $table->numero }} active</a></li>
              <li><a href="#carte">Allergènes &amp; Plats</a></li>
              <li><a href="#panier">Commande en cours</a></li>
              <li><a href="#infos">Moyens de paiement</a></li>
            </ul>
          @else
            <h2 class="bb-footer__title">Mode Vitrine</h2>
            <ul class="bb-footer__list">
              <li><a href="{{ url('/#categories') }}">Explorer la carte</a></li>
              <li><a href="{{ url('/#parcours') }}">Scanner un QR code</a></li>
              <li><a href="{{ url('/#carte') }}">Allergènes &amp; Plats</a></li>
              <li><a href="#infos">Moyens de paiement</a></li>
            </ul>
          @endisset
        </div>

        <!-- Colonne Contact & Horaires d'ouverture -->
        <div class="col-lg-4">
          <h2 class="bb-footer__title">Contact &amp; Horaires</h2>
          <ul class="bb-footer__contact">
            <li>
              <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
              <address class="mb-0">42 Rue du Port<br>Quartier Maritime, Abidjan</address>
            </li>
            <li>
              <i class="bi bi-telephone-fill" aria-hidden="true"></i>
              <a href="tel:+2250102030405" aria-label="Appeler le restaurant">+225 01 02 03 04 05</a>
            </li>
            <li>
              <i class="bi bi-envelope-fill" aria-hidden="true"></i>
              <a href="mailto:contact@GUSTO.ci">contact@GUSTO.ci</a>
            </li>
          </ul>
          <ul class="bb-hours mt-4" aria-label="Horaires d'ouverture de la salle">
            <li>
              <span class="bb-hours__day">Lundi - Jeudi</span>
              <span class="bb-hours__time">11h00 - 23h00</span>
            </li>
            <li>
              <span class="bb-hours__day">Vendredi - Samedi</span>
              <span class="bb-hours__time">11h00 - 01h00</span>
            </li>
            <li>
              <span class="bb-hours__day">Dimanche</span>
              <span class="bb-hours__time">12h00 - 22h00</span>
            </li>
            <li class="is-closed">
              <span class="bb-hours__day">Jours fériés</span>
              <span class="bb-hours__time">Fermé</span>
            </li>
          </ul>
        </div>

      </div>
    </div>
  </div>

  <!-- Barre inférieure : Copyright, Légal & Paiements enregistrés en salle -->
  <div class="bb-footer__bottom">
    <div class="container">
      <div class="bb-footer__bottom-inner">
        <p class="mb-0">&copy; <span data-bb-year>2026</span> GUSTO. Tous droits réservés.</p>
        <ul class="bb-footer__legal">
          <li><a href="#confidentialite">Confidentialité</a></li>
          <li><a href="#mentions-legales">Mentions légales</a></li>
        </ul>
        <div class="bb-payments" aria-label="Moyens d'encaissement en salle">
          <span>ESPÈCES</span>
          <span>CARTE</span>
          <span>MOBILE MONEY</span>
        </div>
      </div>
    </div>
  </div>
</footer>