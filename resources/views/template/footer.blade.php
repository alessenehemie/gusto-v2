<footer id="contact"  class="bb-footer bb-grain">
  <div class="bb-footer__main">
    <div class="container">
      <div class="row g-5">

        <!-- Colonne Marque & Réseaux -->
        <div class="col-lg-4">
          <a class="bb-logo mb-4" href="/" aria-label="Babuka - Retour à l'accueil">
            <img class="bb-logo__mark" src="front/assets/images/babuka-logo-mark.svg" alt="Logo Babuka" width="48" height="48">
            <span class="bb-logo__text">Babu<span>ka</span></span>
          </a>
          <p class="bb-footer__about">
            Restaurant en salle avec commande rapide par QR code à votre table, suivi en temps réel de la préparation et gestion centralisée entre la salle, la cuisine et l'administration.
          </p>
          <ul class="bb-socials bb-socials--ghost" aria-label="Réseaux sociaux">
            <li><a href="#" target="_blank" rel="noopener noreferrer" aria-label="Babuka sur Facebook"><i class="bi bi-facebook" aria-hidden="true"></i></a></li>
            <li><a href="#" target="_blank" rel="noopener noreferrer" aria-label="Babuka sur Instagram"><i class="bi bi-instagram" aria-hidden="true"></i></a></li>
            <li><a href="#" target="_blank" rel="noopener noreferrer" aria-label="Babuka sur TikTok"><i class="bi bi-tiktok" aria-hidden="true"></i></a></li>
            <li><a href="#" target="_blank" rel="noopener noreferrer" aria-label="Babuka sur YouTube"><i class="bi bi-youtube" aria-hidden="true"></i></a></li>
          </ul>
        </div>

        <!-- Colonne Le Restaurant -->
        <div class="col-6 col-lg-2">
          <h2 class="bb-footer__title">Le Restaurant</h2>
          <ul class="bb-footer__list">
            <li><a href="/">Commande QR Code</a></li>
            <li><a href="/">Aperçu de la Carte</a></li>
            <li><a href="/">Infos &amp; Horaires</a></li>
            @auth
              <li><a href="{{ route('dashboard') }}">Tableau de Bord</a></li>
            @else
              <li><a href="{{ route('login') }}">Connexion Personnel</a></li>
            @endauth
          </ul>
        </div>

        <!-- Colonne Service en Salle -->
        <div class="col-6 col-lg-2">
          <h2 class="bb-footer__title">En Salle</h2>
          <ul class="bb-footer__list">
            <li><a href="#parcours">Scanner sa Table</a></li>
            <li><a href="#parcours">Suivi en Direct</a></li>
            <li><a href="#carte">Allergènes &amp; Plats</a></li>
            <li><a href="#infos">Règlement en Salle</a></li>
          </ul>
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
              <a href="mailto:contact@babuka.ci">contact@GUSTO.ci</a>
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