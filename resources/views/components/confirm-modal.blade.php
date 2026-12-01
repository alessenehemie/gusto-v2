@props([
    'id' => 'gusto-confirm-modal',
    'title' => 'Confirmer l’action',
    'message' => 'Êtes-vous sûr de vouloir continuer ?',
    'confirmLabel' => 'Confirmer',
    'cancelLabel' => 'Annuler',
    'action' => '#',
    'method' => 'POST',
    'danger' => true,
])

@php
    $httpMethod = strtoupper(trim($method));
    $formMethod = in_array($httpMethod, ['GET', 'POST'], true) ? $httpMethod : 'POST';
    $needsSpoofing = !in_array($httpMethod, ['GET', 'POST'], true);
@endphp

<div class="modal fade gusto-confirm-modal"
     id="{{ $id }}"
     tabindex="-1"
     aria-labelledby="{{ $id }}-label"
     aria-hidden="true"
     data-gusto-confirm-modal="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content gusto-confirm-modal__dialog">
            <div class="modal-header gusto-confirm-modal__header">
                <div class="d-flex align-items-center gap-2">
                    <span class="gusto-confirm-modal__icon {{ $danger ? 'is-danger' : 'is-warn' }}" aria-hidden="true">
                        <i class="bi {{ $danger ? 'bi-exclamation-triangle-fill' : 'bi-question-circle-fill' }}"></i>
                    </span>
                    <h2 class="modal-title gusto-confirm-modal__title" id="{{ $id }}-label" data-confirm-title>
                        {{ $title }}
                    </h2>
                </div>
                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"
                        aria-label="{{ $cancelLabel }}"></button>
            </div>

            <div class="modal-body gusto-confirm-modal__body">
                <p class="m-0" data-confirm-message>{{ $message }}</p>
            </div>

            <div class="modal-footer gusto-confirm-modal__footer">
                <button type="button"
                        class="gusto-confirm-btn gusto-confirm-btn--cancel"
                        data-bs-dismiss="modal">
                    {{ $cancelLabel }}
                </button>

                <form method="{{ $formMethod }}" action="{{ $action }}" class="m-0" data-confirm-form>
                    @csrf
                    @if ($needsSpoofing)
                        @method($httpMethod)
                    @endif
                    <button type="submit"
                            class="gusto-confirm-btn {{ $danger ? 'gusto-confirm-btn--danger' : 'gusto-confirm-btn--accent' }}"
                            data-confirm-submit>
                        {{ $confirmLabel }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@once
    @push('styles')
        <style>
            .gusto-confirm-modal__dialog {
                background: var(--gusto-surface, #1e1b18);
                color: var(--gusto-ink, #f7f2e8);
                border: 1px solid var(--gusto-border, rgba(250, 245, 236, 0.14));
                border-radius: 16px;
                box-shadow: 0 20px 50px rgba(0, 0, 0, 0.55);
            }

            .gusto-confirm-modal__header {
                border-bottom: 1px solid var(--gusto-border, rgba(250, 245, 236, 0.12));
                padding: 1rem 1.25rem;
            }

            .gusto-confirm-modal__icon {
                width: 36px;
                height: 36px;
                border-radius: 10px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 1rem;
                flex-shrink: 0;
            }

            .gusto-confirm-modal__icon.is-danger {
                color: #ff7a59;
                background: rgba(230, 74, 25, 0.18);
                border: 1px solid rgba(230, 74, 25, 0.4);
            }

            .gusto-confirm-modal__icon.is-warn {
                color: #f2b138;
                background: rgba(242, 177, 56, 0.16);
                border: 1px solid rgba(242, 177, 56, 0.35);
            }

            .gusto-confirm-modal__title {
                margin: 0;
                font-size: 1.05rem;
                font-weight: 700;
                color: var(--gusto-cream, #faf5ec);
            }

            .gusto-confirm-modal__body {
                padding: 1.15rem 1.25rem;
                font-size: 0.95rem;
                line-height: 1.5;
                color: var(--gusto-muted, #c8bfb2);
            }

            .gusto-confirm-modal__footer {
                border-top: 1px solid var(--gusto-border, rgba(250, 245, 236, 0.12));
                padding: 0.9rem 1.25rem;
                display: flex;
                justify-content: flex-end;
                gap: 0.65rem;
            }

            .gusto-confirm-btn {
                min-height: 44px;
                padding: 0.55rem 1rem;
                border-radius: 10px;
                font-size: 0.9rem;
                font-weight: 700;
                border: 1px solid transparent;
                cursor: pointer;
                transition: background-color 0.15s ease, border-color 0.15s ease;
            }

            .gusto-confirm-btn--cancel {
                background: transparent;
                color: var(--gusto-muted, #c8bfb2);
                border-color: var(--gusto-border, rgba(250, 245, 236, 0.18));
            }

            .gusto-confirm-btn--cancel:hover {
                color: var(--gusto-ink, #f7f2e8);
                background: rgba(250, 245, 236, 0.06);
            }

            .gusto-confirm-btn--danger {
                background: #dc2626;
                color: #fff;
            }

            .gusto-confirm-btn--danger:hover {
                background: #b91c1c;
            }

            .gusto-confirm-btn--accent {
                background: var(--gusto-accent, #e64a19);
                color: #fff;
            }

            .gusto-confirm-btn--accent:hover {
                background: #c83b10;
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            document.addEventListener('show.bs.modal', function (event) {
                const modalEl = event.target;
                if (!modalEl || !modalEl.matches('[data-gusto-confirm-modal="true"]')) return;

                const trigger = event.relatedTarget;
                if (!trigger) return;

                const actionUrl = trigger.getAttribute('data-confirm-action');
                const titleText = trigger.getAttribute('data-confirm-title');
                const messageText = trigger.getAttribute('data-confirm-message');
                const submitText = trigger.getAttribute('data-confirm-submit');

                const formEl = modalEl.querySelector('[data-confirm-form]');
                if (actionUrl && formEl) {
                    formEl.setAttribute('action', actionUrl);
                }

                const titleEl = modalEl.querySelector('[data-confirm-title]');
                if (titleText && titleEl) {
                    titleEl.textContent = titleText;
                }

                const messageEl = modalEl.querySelector('[data-confirm-message]');
                if (messageText && messageEl) {
                    messageEl.textContent = messageText;
                }

                const submitEl = modalEl.querySelector('[data-confirm-submit]');
                if (submitText && submitEl) {
                    submitEl.textContent = submitText;
                }
            });
        </script>
    @endpush
@endonce