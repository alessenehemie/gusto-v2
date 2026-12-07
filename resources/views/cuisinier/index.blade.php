@extends('layouts.cuisine')

@section('title', 'Bons de préparation')

@push('styles')
<style>
    .cuisine-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .cuisine-kpi-card {
        background-color: var(--gusto-surface);
        border: 1px solid var(--gusto-border);
        border-radius: 14px;
        padding: 1rem 1.25rem;
    }

    .cuisine-kpi-label {
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--gusto-muted);
        margin-bottom: 0.3rem;
    }

    .cuisine-kpi-value {
        font-size: 1.7rem;
        font-weight: 800;
        color: var(--gusto-ink);
        line-height: 1.15;
    }

    .cuisine-orders-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
        gap: 1rem;
    }

    .cuisine-empty-box {
        background-color: var(--gusto-surface);
        border: 1px solid var(--gusto-border);
        border-radius: 14px;
        padding: 1.75rem;
        text-align: center;
        color: var(--gusto-muted);
    }

    .cuisine-btn-prep {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.55rem 0.95rem;
        border-radius: 10px;
        border: 1px solid rgba(96, 165, 250, 0.45);
        background-color: rgba(96, 165, 250, 0.16);
        color: #93c5fd;
        font-size: 0.9rem;
        font-weight: 700;
        cursor: pointer;
    }

    .cuisine-btn-prep:hover {
        background-color: rgba(96, 165, 250, 0.26);
        color: #fff;
    }

    .cuisine-btn-ready {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.55rem 0.95rem;
        border-radius: 10px;
        border: none;
        background-color: var(--gusto-accent);
        color: #fff;
        font-size: 0.9rem;
        font-weight: 700;
        cursor: pointer;
    }

    .cuisine-btn-ready:hover {
        filter: brightness(0.92);
    }
</style>
@endpush

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
        <div>
            <h1 class="h4 mb-1 fw-bold">Bons de préparation</h1>
            <p class="mb-0 small" style="color: var(--gusto-muted);">
                File des commandes en cours, allergènes et envoi vers la salle.
            </p>
        </div>

        <button type="button"
                id="btn-activer-alertes"
                class="btn btn-sm btn-outline-light"
                style="min-height: 40px; display: inline-flex; align-items: center; gap: 0.4rem; border-radius: 10px;">
            <i class="bi bi-bell" aria-hidden="true"></i>
            <span id="texte-btn-alertes">Activer les alertes</span>
        </button>
    </div>

    <div id="message-alertes" class="alert alert-warning py-2 px-3 small rounded-3 mb-3 d-none"></div>

    <div class="cuisine-kpi-grid">
        <div class="cuisine-kpi-card">
            <div class="cuisine-kpi-label">En attente</div>
            <div id="kpi-en-attente" class="cuisine-kpi-value" style="color: var(--gusto-gold);">{{ $enAttenteCount ?? 0 }}</div>
        </div>

        <div class="cuisine-kpi-card">
            <div class="cuisine-kpi-label">En préparation</div>
            <div id="kpi-en-preparation" class="cuisine-kpi-value" style="color: #60a5fa;">{{ $enPreparationCount ?? 0 }}</div>
        </div>

        <div class="cuisine-kpi-card">
            <div class="cuisine-kpi-label">Prêtes à servir</div>
            <div id="kpi-pretes" class="cuisine-kpi-value" style="color: #4ade80;">{{ $pretesCount ?? 0 }}</div>
        </div>
    </div>

    @php
        $commandesList = $commandes ?? collect();
    @endphp

    <div id="cuisine-orders-container">
        @if ($commandesList->isNotEmpty())
            <div id="cuisine-orders-grid" class="cuisine-orders-grid">
                @foreach ($commandesList as $commande)
                    @php
                        $statutEnum = $commande->statut instanceof \App\Enums\StatutCommande
                            ? $commande->statut
                            : \App\Enums\StatutCommande::tryFrom((string) ($commande->statut ?? ''));
                        $ref = $commande->code_suivi ?? ($commande->numero ?? $commande->id);
                    @endphp

                    <x-order-card :commande="$commande" :show-table="true" :show-allergens="true">
                        <x-slot:actions>
                            @if ($statutEnum === \App\Enums\StatutCommande::Validee && Route::has('cuisinier.commandes.preparer'))
                                <button type="button"
                                        class="cuisine-btn-prep"
                                        data-bs-toggle="modal"
                                        data-bs-target="#gusto-confirm-modal"
                                        data-confirm-title="Lancer la préparation"
                                        data-confirm-message="Passer la commande #{{ $ref }} en préparation ?"
                                        data-confirm-submit="Préparer"
                                        data-confirm-action="{{ route('cuisinier.commandes.preparer', $commande) }}">
                                    <i class="bi bi-fire" aria-hidden="true"></i>
                                    <span>Préparer</span>
                                </button>
                            @endif

                            @if ($statutEnum === \App\Enums\StatutCommande::EnCours && Route::has('cuisinier.commandes.pret'))
                                <button type="button"
                                        class="cuisine-btn-ready"
                                        data-bs-toggle="modal"
                                        data-bs-target="#gusto-confirm-modal"
                                        data-confirm-title="Commande prête"
                                        data-confirm-message="Signaler la commande #{{ $ref }} comme prête pour le service ?"
                                        data-confirm-submit="Marquer prête"
                                        data-confirm-action="{{ route('cuisinier.commandes.pret', $commande) }}">
                                    <i class="bi bi-check2-all" aria-hidden="true"></i>
                                    <span>Prête</span>
                                </button>
                            @endif
                        </x-slot:actions>
                    </x-order-card>
                @endforeach
            </div>
        @else
            <div id="cuisine-empty-box" class="cuisine-empty-box">
                Aucun bon de préparation actif pour le moment.
            </div>
        @endif
    </div>

    <x-confirm-modal
        id="gusto-confirm-modal"
        title="Confirmer l’action"
        message="Êtes-vous sûr de vouloir continuer ?"
        confirm-label="Confirmer"
        cancel-label="Annuler"
        method="PATCH"
        :danger="false"
    />
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const btnAlertes = document.getElementById('btn-activer-alertes');
        const texteBtnAlertes = document.getElementById('texte-btn-alertes');
        const messageAlertes = document.getElementById('message-alertes');

        let audioCtx = null;
        let audioPret = false;

        const debloquerAudio = () => {
            try {
                const AudioContextClass = window.AudioContext || window.webkitAudioContext;
                if (!AudioContextClass) return;
                if (!audioCtx) audioCtx = new AudioContextClass();
                if (audioCtx.state === 'suspended') audioCtx.resume();
                audioPret = true;
            } catch (_) {}
        };

        document.addEventListener('pointerdown', debloquerAudio, { once: true });

        const jouerSon = () => {
            if (!audioCtx || !audioPret) return;
            try {
                const t0 = audioCtx.currentTime;
                const osc = audioCtx.createOscillator();
                const gain = audioCtx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(987.77, t0);
                osc.frequency.setValueAtTime(1318.51, t0 + 0.14);

                gain.gain.setValueAtTime(0.001, t0);
                gain.gain.linearRampToValueAtTime(0.12, t0 + 0.015);
                gain.gain.exponentialRampToValueAtTime(0.001, t0 + 0.36);

                osc.connect(gain);
                gain.connect(audioCtx.destination);
                osc.start(t0);
                osc.stop(t0 + 0.38);
            } catch (_) {}
        };

        const mettreAJourBouton = () => {
            if (!btnAlertes || !texteBtnAlertes) return;

            if (!('Notification' in window)) {
                texteBtnAlertes.textContent = 'Son activé';
                return;
            }

            if (Notification.permission === 'granted') {
                texteBtnAlertes.textContent = 'Alertes activées';
                btnAlertes.classList.remove('btn-outline-light');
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
            jouerSon();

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

            mettreAJourBouton();
        });

        mettreAJourBouton();

        const envoyerAlerteCuisine = (titre, message) => {
            jouerSon();
            if ('Notification' in window && Notification.permission === 'granted') {
                try {
                    new Notification(titre, { body: message });
                } catch (_) {}
            }
        };

        const estStatutValide = (statut) => {
            return statut === 'Validee' || statut === 'validee';
        };

        const rafraichirSiPasDeModale = () => {
            const modalOuverte = document.querySelector('.modal.show');
            if (!modalOuverte) {
                window.location.reload();
            }
        };

        if (!window.Echo) return;

        window.Echo.channel('cuisine.commandes')
            .listen('.StatutCommandeMisAJour', (event) => {
                const statut = event?.statut || event?.commande?.statut;
                if (estStatutValide(statut)) {
                    const ref = event?.code_suivi || event?.commande?.code_suivi || event?.id || '';
                    envoyerAlerteCuisine(
                        'Nouveau bon en cuisine',
                        ref ? 'Commande #' + ref + ' validée à préparer' : 'Une nouvelle commande validée est arrivée'
                    );
                }
                rafraichirSiPasDeModale();
            });

        window.Echo.channel('serveur.commandes')
            .listen('.StatutCommandeMisAJour', (event) => {
                const statut = event?.statut || event?.commande?.statut;
                if (estStatutValide(statut)) {
                    const ref = event?.code_suivi || event?.commande?.code_suivi || event?.id || '';
                    envoyerAlerteCuisine(
                        'Nouveau bon en cuisine',
                        ref ? 'Commande #' + ref + ' validée à préparer' : 'Une nouvelle commande validée est arrivée'
                    );
                }
                if (event && (estStatutValide(statut) || statut === 'EnCours' || statut === 'Prete' || statut === 'en_cours' || statut === 'prete')) {
                    rafraichirSiPasDeModale();
                }
            });
    });
</script>
@endpush