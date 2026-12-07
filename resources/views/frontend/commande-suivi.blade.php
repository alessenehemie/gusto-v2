@extends('layouts.client')

@section('title', 'Suivi commande #' . $commande->code_suivi . ' — GUSTO')

@section('content')
  @php
    $etapes = [
        ['key' => 'recue', 'label' => 'Reçue', 'icon' => 'bi-receipt'],
        ['key' => 'validee', 'label' => 'Validée', 'icon' => 'bi-check2-circle'],
        ['key' => 'en_cours', 'label' => 'En préparation', 'icon' => 'bi-fire'],
        ['key' => 'prete', 'label' => 'Prête', 'icon' => 'bi-bell-fill'],
        ['key' => 'servie', 'label' => 'Servie', 'icon' => 'bi-emoji-smile'],
    ];

    $statutActuel = $commande->statut->value;
    $indexActuel = collect($etapes)->search(fn ($e) => $e['key'] === $statutActuel);
    if ($statutActuel === 'payee') {
        $indexActuel = count($etapes) - 1;
    }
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

    header nav a[href*="#categories"],
    header nav a[href*="#carte"] {
      display: none !important;
    }

    .etape-box--done {
      background-color: #ecfdf5;
      border-color: #86efac !important;
      color: #166534;
    }

    .etape-box--current {
      background-color: #fffbeb;
      border-color: #f59e0b !important;
      color: #92400e;
      box-shadow: 0 0 0 2px rgba(245, 158, 11, 0.2);
    }

    .etape-box--upcoming {
      background-color: #f8f9fa;
      border-color: #e9ecef !important;
      color: #6c757d;
    }
  </style>

  <section class="bb-section bb-bg-cream py-5">
    <div class="container" style="max-width: 820px;">
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
          <p class="bb-eyebrow mb-1">
            <i class="bi bi-clock-history" aria-hidden="true"></i>
            Table {{ $table->numero }} — Suivi en direct
          </p>
          <h1 class="bb-section-head__title mb-0">Commande <em>#{{ $commande->code_suivi }}</em></h1>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
          <button type="button" id="btn-activer-alertes" class="btn btn-sm btn-outline-dark rounded-pill px-3 py-2">
            <i class="bi bi-bell me-1" aria-hidden="true"></i>
            <span id="texte-btn-alertes">Activer les alertes</span>
          </button>

          <a href="{{ route('client.menu.table', ['jeton' => $table->jeton_qr]) }}" class="bb-btn bb-btn--outline">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            <span>Retour au menu</span>
          </a>
        </div>
      </div>

      <div id="message-alertes" class="alert alert-warning py-2 px-3 small rounded-3 mb-3 d-none"></div>

      <div class="card border shadow-sm rounded-4 mb-4" style="background-color: rgba(255, 255, 255, 0.92) !important;">
        <div class="card-body p-4">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
              <div class="small text-muted">Client</div>
              <div class="fw-bold">{{ $commande->prenom_client }} {{ $commande->nom_client }}</div>
            </div>

            <span id="badge-statut-commande" class="badge rounded-pill px-3 py-2 fs-6 text-bg-warning">
              {{ $commande->statut->label() }}
            </span>
          </div>

          <!-- Alerte si commande refusée ou annulée -->
          <div id="bloc-refus" class="alert alert-danger rounded-3 {{ in_array($statutActuel, ['refusee', 'annulee'], true) ? '' : 'd-none' }}">
            <strong>Commande {{ mb_strtolower($commande->statut->label()) }}.</strong>
            <span id="texte-motif-refus">
              @if (!empty($commande->motif_refus))
                Motif : {{ $commande->motif_refus }}
              @endif
            </span>
          </div>

          <!-- Barre de progression des 5 étapes -->
          <div id="bloc-etapes" class="row g-2 text-center mt-2 {{ in_array($statutActuel, ['refusee', 'annulee'], true) ? 'd-none' : '' }}">
            @foreach ($etapes as $idx => $etape)
              @php
                $estCourant = $indexActuel !== false && $idx === $indexActuel;
                $estFait = $indexActuel !== false && $idx < $indexActuel;
                $classeEtat = $estCourant
                    ? 'etape-box--current'
                    : ($estFait ? 'etape-box--done' : 'etape-box--upcoming');
              @endphp
              <div class="col" data-etape-index="{{ $idx }}" data-etape-key="{{ $etape['key'] }}">
                <div class="p-2 rounded-3 border h-100 {{ $classeEtat }}">
                  <i class="bi {{ $etape['icon'] }} fs-5 d-block mb-1" aria-hidden="true"></i>
                  <span class="small fw-semibold d-block">{{ $etape['label'] }}</span>
                  <span class="badge bg-warning text-dark mt-1 js-badge-en-cours {{ $estCourant ? '' : 'd-none' }}" style="font-size: 0.65rem;">
                    En cours
                  </span>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>

      <!-- Récapitulatif des plats commandés -->
      <div class="card border shadow-sm rounded-4" style="background-color: rgba(255, 255, 255, 0.92) !important;">
        <div class="card-body p-4">
          <h2 class="h5 mb-3">Détail de votre commande</h2>

          <div class="vstack gap-3">
            @foreach ($commande->lignes as $ligne)
              @php
                $sousTotal = (int) $ligne->quantite * (int) $ligne->prix_unitaire;
              @endphp
              <div class="d-flex justify-content-between align-items-start gap-2 border-bottom pb-2">
                <div>
                  <div class="fw-bold">{{ $ligne->plat->nom ?? 'Plat supprimé' }}</div>
                  <div class="small text-muted">
                    {{ number_format((int) $ligne->prix_unitaire, 0, ',', ' ') }} FCFA × {{ (int) $ligne->quantite }}
                  </div>
                  @if (!empty($ligne->commentaire))
                    <div class="small text-warning-emphasis mt-1">
                      <i class="bi bi-chat-left-text me-1" aria-hidden="true"></i>{{ $ligne->commentaire }}
                    </div>
                  @endif
                </div>

                <div class="fw-bold text-nowrap">
                  {{ number_format($sousTotal, 0, ',', ' ') }} FCFA
                </div>
              </div>
            @endforeach
          </div>

          <div class="d-flex justify-content-between align-items-center pt-3 mt-2">
            <span class="fw-bold fs-6">Total à régler</span>
            <span class="fw-bold fs-5">{{ number_format((int) $commande->total, 0, ',', ' ') }} FCFA</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const urlStatut = @json(route('client.commande.statut', ['code_suivi' => $commande->code_suivi]));
      const ordre = ['recue', 'validee', 'en_cours', 'prete', 'servie'];
      const badge = document.getElementById('badge-statut-commande');
      const blocEtapes = document.getElementById('bloc-etapes');
      const blocRefus = document.getElementById('bloc-refus');
      const texteMotif = document.getElementById('texte-motif-refus');
      const btnAlertes = document.getElementById('btn-activer-alertes');
      const texteBtnAlertes = document.getElementById('texte-btn-alertes');
      const messageAlertes = document.getElementById('message-alertes');

      let audioCtx = null;
      let audioPret = false;
      let dernierStatutVu = @json($commande->statut->value);

      const debloquerAudio = () => {
        try {
          const AudioContext = window.AudioContext || window.webkitAudioContext;
          if (!AudioContext) return;
          if (!audioCtx) audioCtx = new AudioContext();
          if (audioCtx.state === 'suspended') audioCtx.resume();
          audioPret = true;
        } catch (_) {}
      };

      document.addEventListener('pointerdown', () => {
        debloquerAudio();
      }, { once: true });

     const jouerNote = (freq, debutSec, dureeSec, volume = 0.12) => {
  if (!audioCtx || !audioPret) return;
  try {
    const t0 = audioCtx.currentTime + debutSec;
    const osc = audioCtx.createOscillator();
    const gain = audioCtx.createGain();

    osc.type = 'triangle';
    osc.frequency.setValueAtTime(freq, t0);

    gain.gain.setValueAtTime(0.0001, t0);
    gain.gain.linearRampToValueAtTime(volume, t0 + 0.015);
    gain.gain.exponentialRampToValueAtTime(0.0001, t0 + dureeSec);

    osc.connect(gain);
    gain.connect(audioCtx.destination);

    osc.start(t0);
    osc.stop(t0 + dureeSec + 0.02);
  } catch (_) {}
};

const jouerBip = () => {
  if (!audioCtx || !audioPret) return;
 
  jouerNote(1046.5, 0.0, 0.18, 0.12);
  jouerNote(1318.5, 0.14, 0.20, 0.12);
  jouerNote(1568.0, 0.28, 0.35, 0.14);
};

      const mettreAJourEtatBouton = () => {
        if (!btnAlertes || !texteBtnAlertes) return;

        if (!('Notification' in window)) {
          texteBtnAlertes.textContent = 'Son activé';
          return;
        }

        if (Notification.permission === 'granted') {
          texteBtnAlertes.textContent = 'Alertes activées';
          btnAlertes.classList.remove('btn-outline-dark');
          btnAlertes.classList.add('btn-success', 'text-white');
          messageAlertes?.classList.add('d-none');
        } else if (Notification.permission === 'denied') {
          texteBtnAlertes.textContent = 'Notifications bloquées';
          if (messageAlertes) {
            messageAlertes.textContent = 'Les notifications sont bloquées dans votre navigateur. Ouvrez les paramètres du site pour les autoriser.';
            messageAlertes.classList.remove('d-none');
          }
        }
      };

      btnAlertes?.addEventListener('click', async () => {
        debloquerAudio();
        jouerBip();

        if ('Notification' in window) {
          if (Notification.permission === 'default') {
            try {
              await Notification.requestPermission();
            } catch (_) {}
          }
        } else if (messageAlertes) {
          messageAlertes.textContent = 'Votre navigateur ne supporte pas les notifications système, mais le son est activé.';
          messageAlertes.classList.remove('d-none');
        }

        mettreAJourEtatBouton();
      });

      mettreAJourEtatBouton();

      const envoyerNotification = (titre, message) => {
        jouerBip();

        if ('Notification' in window && Notification.permission === 'granted') {
          try {
            new Notification(titre, {
              body: message,
              tag: 'restowen-commande-{{ $commande->code_suivi }}',
            });
          } catch (_) {}
        }
      };

      const verifierChangementStatut = (data) => {
        if (!data || !data.statut) return;
        if (data.statut !== dernierStatutVu) {
          dernierStatutVu = data.statut;
          envoyerNotification(
            'Commande #{{ $commande->code_suivi }}',
            'Nouveau statut : ' + (data.label || data.statut)
          );
        }
      };

      const rafraichir = async () => {
        try {
          const res = await fetch(urlStatut, { headers: { 'Accept': 'application/json' } });
          if (!res.ok) return;
          const data = await res.json();

          verifierChangementStatut(data);

          if (badge && data.label) {
            badge.textContent = data.label;
          }

          if (data.statut === 'refusee' || data.statut === 'annulee') {
            blocEtapes?.classList.add('d-none');
            blocRefus?.classList.remove('d-none');
            if (texteMotif) {
              texteMotif.textContent = data.motif_refus ? 'Motif : ' + data.motif_refus : '';
            }
            return;
          }

          blocRefus?.classList.add('d-none');
          blocEtapes?.classList.remove('d-none');

          const idxActuel = data.statut === 'payee' ? ordre.length - 1 : ordre.indexOf(data.statut);
          document.querySelectorAll('[data-etape-index]').forEach((col) => {
            const idx = Number(col.getAttribute('data-etape-index'));
            const box = col.firstElementChild;
            const badgeEnCours = col.querySelector('.js-badge-en-cours');
            if (!box) return;

            box.classList.remove('etape-box--done', 'etape-box--current', 'etape-box--upcoming');

            if (idxActuel !== -1 && idx === idxActuel) {
              box.classList.add('etape-box--current');
              badgeEnCours?.classList.remove('d-none');
            } else if (idxActuel !== -1 && idx < idxActuel) {
              box.classList.add('etape-box--done');
              badgeEnCours?.classList.add('d-none');
            } else {
              box.classList.add('etape-box--upcoming');
              badgeEnCours?.classList.add('d-none');
            }
          });
        } catch (_) {}
      };

      setInterval(rafraichir, 5000);
    });
  </script>
@endsection