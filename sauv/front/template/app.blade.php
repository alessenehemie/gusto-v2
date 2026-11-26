<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- ==== SEO ============================================================ -->
  <title>GUSTO | Restaurant &amp; Commande en salle par QR code</title>
  <meta name="description" content="Restaurant en salle avec commande rapide par QR code à votre table et suivi en temps réel.">
  <meta name="author" content="GUSTO">
  <meta name="robots" content="index, follow">

  <!-- ==== Icons ========================================================== -->
  <link rel="icon" type="image/svg+xml" href="front/assets/images/babuka-logo-mark.svg">
  <link rel="icon" type="image/png" sizes="32x32" href="front/assets/images/favicon-32x32.png">
  <link rel="apple-touch-icon" href="front/assets/images/apple-touch-icon.png">
  <meta name="theme-color" content="#D9552F">

  <!-- ==== Fonts (self hosted, SIL Open Font License) ===================== -->
  <link rel="preload" href="front/assets/fonts/plus-jakarta-sans-latin-normal.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="front/assets/fonts/fraunces-latin-normal.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="front/assets/css/fonts.css">

  <!-- ==== Vendor styles ================================================== -->
  <link rel="stylesheet" href="front/assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="front/assets/icons/bootstrap-icons.min.css">
  <link rel="stylesheet" href="front/assets/css/swiper-bundle.min.css">

  <!-- ==== Babuka styles ================================================== -->
  <link rel="stylesheet" href="front/assets/css/style.css">
  <link rel="stylesheet" href="front/assets/css/responsive.css">

  <!-- ==== Structured data (schema.org Restaurant) ======================== -->
  {{-- <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Restaurant",
      "name": "GUSTO"
    }
  </script> --}}

  <!-- Arms the scroll reveal animations before first paint. Elements stay
       visible when the visitor prefers reduced motion. -->
  <script>
    (function () {
      if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        document.documentElement.classList.add('bb-anim-ready');
      }
    })();
  </script>
</head>

<body>

  <a class="bb-skip-link" href="#main">Aller au contenu principal</a>

  <!-- ==== Preloader ====================================================== -->
  <div class="bb-preloader" data-bb-preloader role="status" aria-live="polite">
    <div class="bb-preloader__mark">
      <span class="bb-preloader__ring" aria-hidden="true"></span>
      <span class="bb-preloader__text">GUSTO prépare votre table</span>
    </div>
  </div>

  <!-- ==== Top bar ======================================================== -->
  <div class="bb-topbar">
    <div class="container">
      <div class="bb-topbar__inner">
        <ul class="bb-topbar__list">
          <li><i class="bi bi-geo-alt-fill" aria-hidden="true"></i>42 Rue du Port, Quartier Maritime, Abidjan</li>
          <li class="d-none d-md-inline-flex"><i class="bi bi-clock-fill" aria-hidden="true"></i>Ouvert aujourd'hui 11h00 - 23h00</li>
        </ul>
        <ul class="bb-topbar__list bb-topbar__list--secondary">
          <li><i class="bi bi-telephone-fill" aria-hidden="true"></i><a href="tel:+2250102030405">+225 01 02 03 04 05</a></li>
          <li><a href="mailto:contact@GUSTO.ci"><i class="bi bi-envelope-fill" aria-hidden="true"></i>contact@GUSTO.ci</a></li>
        </ul>
      </div>
    </div>
  </div>

  <!-- ==== Header ========================================================= -->
  @include('template.header')

  <!-- ==== Main content =================================================== -->
  @yield('content')

  <!-- ==== Footer ========================================================= -->
  @include('template.footer')

  <!-- ==== Mobile menu ==================================================== -->
  <div class="bb-backdrop" data-bb-backdrop></div>
  @include('template.mobile_menu')

  <!-- ==== Search layer =================================================== -->
  <div class="bb-search" data-bb-search aria-hidden="true" role="dialog" aria-modal="true" aria-label="Rechercher dans la carte">
    <button type="button" class="bb-search__close" data-bb-search-close aria-label="Fermer la recherche">
      <i class="bi bi-x-lg" aria-hidden="true"></i>
    </button>
    <div class="bb-search__inner">
      <h2 class="bb-search__title">Que souhaitez-vous manger ?</h2>
      <form class="bb-search__field" role="search" action="#carte" method="get">
        <label class="bb-visually-hidden" for="bb-search-input">Rechercher un plat</label>
        <input class="bb-input" type="search" id="bb-search-input" name="s" placeholder="Essayez burgers, pizza ou dessert" autocomplete="off">
        <button class="bb-btn" type="submit"><i class="bi bi-search" aria-hidden="true"></i>Rechercher</button>
      </form>
    </div>
  </div>

  <!-- ==== Film player ==================================================== -->
  <div class="bb-video" data-bb-video aria-hidden="true" role="dialog" aria-modal="true" aria-label="Présentation vidéo">
    <button type="button" class="bb-video__close" data-bb-video-close aria-label="Fermer la vidéo">
      <i class="bi bi-x-lg" aria-hidden="true"></i>
    </button>
    <div class="bb-video__frame">
      <video data-bb-video-player controls playsinline preload="none" poster="front/assets/images/babuka-film-poster.jpg">
        <source src="front/assets/videos/babuka-film.webm" type="video/webm">
        Votre navigateur ne peut pas lire cette vidéo. <a href="front/assets/videos/babuka-film.webm">Télécharger la vidéo</a>.
      </video>
    </div>
  </div>

  <!-- ==== Lightbox ======================================================= -->
  <div class="bb-lightbox" data-bb-lightbox aria-hidden="true" role="dialog" aria-modal="true" aria-label="Visionneuse d'images">
    <button type="button" class="bb-lightbox__btn bb-lightbox__close" data-bb-lightbox-close aria-label="Fermer la visionneuse">
      <i class="bi bi-x-lg" aria-hidden="true"></i>
    </button>
    <button type="button" class="bb-lightbox__btn bb-lightbox__prev" data-bb-lightbox-prev aria-label="Image précédente">
      <i class="bi bi-arrow-left" aria-hidden="true"></i>
    </button>
    <button type="button" class="bb-lightbox__btn bb-lightbox__next" data-bb-lightbox-next aria-label="Image suivante">
      <i class="bi bi-arrow-right" aria-hidden="true"></i>
    </button>
    <figure class="bb-lightbox__figure">
      <img class="bb-lightbox__img" alt="" data-bb-lightbox-image>
      <figcaption class="bb-lightbox__caption" data-bb-lightbox-caption></figcaption>
    </figure>
    <p class="bb-lightbox__counter" data-bb-lightbox-counter></p>
  </div>

  <!-- ==== Toast host ===================================================== -->
  <div class="bb-toasts" data-bb-toasts aria-live="polite" aria-atomic="false"></div>

  <!-- ==== Back to top ==================================================== -->
  <button type="button" class="bb-to-top" data-bb-to-top aria-label="Retour en haut">
    <i class="bi bi-arrow-up" aria-hidden="true"></i>
  </button>

  <!-- ==== Scripts ======================================================== -->
  <script src="front/assets/js/bootstrap.bundle.min.js" defer></script>
  <script src="front/assets/js/swiper-bundle.min.js" defer></script>
  <script src="front/assets/js/gsap.min.js" defer></script>
  <script src="front/assets/js/ScrollTrigger.min.js" defer></script>
  <script src="front/assets/js/main.js" defer></script>

</body>

</html>