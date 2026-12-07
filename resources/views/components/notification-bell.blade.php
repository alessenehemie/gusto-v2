@props([
    'count' => 0,
    'items' => [],
    'feedUrl' => null,
    'markReadUrl' => null,
    'pollIntervalMs' => 3000,
])

@php
    $unreadCount = max(0, (int) $count);
    $notifications = $items instanceof \Illuminate\Support\Collection ? $items : collect($items ?? []);
@endphp

<div class="dropdown gusto-bell"
     data-gusto-bell="true"
     data-feed-url="{{ $feedUrl ?? '' }}"
     data-mark-read-url="{{ $markReadUrl ?? '' }}"
     data-poll-interval="{{ max(1000, (int) $pollIntervalMs) }}">
    <button type="button"
            class="gusto-bell__btn"
            data-bs-toggle="dropdown"
            data-bs-auto-close="outside"
            aria-expanded="false"
            aria-label="Notifications">
        <i class="bi bi-bell-fill" aria-hidden="true"></i>
        <span class="gusto-bell__badge {{ $unreadCount > 0 ? 'is-visible' : '' }}" data-bell-badge>
            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
        </span>
    </button>

    <div class="dropdown-menu dropdown-menu-end gusto-bell__menu">
        <div class="gusto-bell__header">
            <span class="gusto-bell__title">Notifications</span>
            <div class="d-flex align-items-center gap-2 flex-nowrap">
                <span class="gusto-bell__subcount" data-bell-subcount>{{ $unreadCount }} non lue(s)</span>
                @if ($markReadUrl)
                    <button type="button" class="gusto-bell__clear" data-bell-mark-read>
                        Tout lire
                    </button>
                @endif
            </div>
        </div>

        <div class="gusto-bell__list" data-bell-list>
            @forelse ($notifications as $notif)
                @php
                    $titre = is_array($notif) ? ($notif['title'] ?? 'Notification') : ($notif->title ?? $notif->titre ?? 'Notification');
                    $detail = is_array($notif) ? ($notif['body'] ?? ($notif['message'] ?? '')) : ($notif->body ?? $notif->message ?? '');
                    $temps = is_array($notif) ? ($notif['time'] ?? '') : ($notif->time ?? '');
                @endphp
                <div class="gusto-bell__item">
                    <div class="gusto-bell__item-title">{{ $titre }}</div>
                    @if ($detail !== '')
                        <div class="gusto-bell__item-body">{{ $detail }}</div>
                    @endif
                    @if ($temps !== '')
                        <div class="gusto-bell__item-time">{{ $temps }}</div>
                    @endif
                </div>
            @empty
                <div class="gusto-bell__empty" data-bell-empty>
                    Aucune nouvelle notification.
                </div>
            @endforelse
        </div>
    </div>
</div>

@once
    @push('styles')
        <style>
            .gusto-bell {
                position: relative;
                display: inline-block;
            }

            .gusto-bell__btn {
                position: relative;
                min-width: 44px;
                min-height: 44px;
                padding: 0 0.75rem;
                border-radius: 10px;
                background-color: var(--gusto-surface, #1f1b17) !important;
                color: var(--gusto-cream, #faf5ec) !important;
                border: 1px solid var(--gusto-border, rgba(250, 245, 236, 0.14)) !important;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 0.25rem;
                font-size: 1.05rem;
                cursor: pointer;
                transition: background-color 0.15s ease, border-color 0.15s ease;
            }

            .gusto-bell__btn:hover,
            .gusto-bell__btn:focus-visible {
                background-color: var(--gusto-surface-2, #28231e) !important;
                border-color: rgba(230, 74, 25, 0.55) !important;
            }

            .gusto-bell__badge {
                display: none !important;
                position: absolute;
                top: -5px;
                right: -5px;
                min-width: 20px;
                height: 20px;
                padding: 0 5px;
                border-radius: 999px;
                background-color: var(--gusto-accent, #e64a19) !important;
                color: #ffffff !important;
                font-size: 0.7rem;
                font-weight: 800;
                line-height: 20px;
                text-align: center;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.45);
            }

            .gusto-bell__badge.is-visible {
                display: inline-block !important;
            }

            .gusto-bell__menu {
                width: 340px;
                max-width: 92vw;
                padding: 0 !important;
                margin-top: 0.5rem !important;
                z-index: 1050;
                background-color: var(--gusto-surface, #1f1b17) !important;
                color: var(--gusto-ink, #f7f2e8) !important;
                border: 1px solid var(--gusto-border, rgba(250, 245, 236, 0.16)) !important;
                border-radius: 14px;
                box-shadow: 0 18px 40px rgba(0, 0, 0, 0.55);
                overflow: hidden;
            }

            .gusto-bell__header {
                padding: 0.75rem 1rem;
                border-bottom: 1px solid var(--gusto-border, rgba(250, 245, 236, 0.12));
                background-color: var(--gusto-surface-2, #28231e) !important;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 0.5rem;
            }

            .gusto-bell__title {
                font-weight: 700;
                font-size: 0.92rem;
                color: var(--gusto-cream, #faf5ec);
                white-space: nowrap;
            }

            .gusto-bell__subcount {
                font-size: 0.76rem;
                color: var(--gusto-muted, #b5aca0);
                white-space: nowrap;
            }

            .gusto-bell__clear {
                background: transparent !important;
                border: none !important;
                padding: 0.2rem 0.4rem !important;
                font-size: 0.76rem;
                font-weight: 700;
                color: var(--gusto-gold, #f2b138) !important;
                cursor: pointer;
                white-space: nowrap;
            }

            .gusto-bell__clear:hover {
                text-decoration: underline;
            }

            .gusto-bell__list {
                max-height: 300px;
                overflow-y: auto;
                background-color: var(--gusto-surface, #1f1b17) !important;
            }

            .gusto-bell__item {
                padding: 0.75rem 1rem;
                border-bottom: 1px solid var(--gusto-border, rgba(250, 245, 236, 0.08));
            }

            .gusto-bell__item:last-child {
                border-bottom: none;
            }

            .gusto-bell__item-title {
                font-size: 0.88rem;
                font-weight: 700;
                color: var(--gusto-cream, #faf5ec);
            }

            .gusto-bell__item-body {
                margin-top: 0.2rem;
                font-size: 0.82rem;
                color: var(--gusto-muted, #b5aca0);
            }

            .gusto-bell__item-time {
                margin-top: 0.25rem;
                font-size: 0.72rem;
                color: var(--gusto-gold, #f2b138);
            }

            .gusto-bell__empty {
                padding: 1.25rem 1rem;
                text-align: center;
                font-size: 0.85rem;
                color: var(--gusto-muted, #b5aca0);
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            (function () {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

                function escapeHtml(value) {
                    const div = document.createElement('div');
                    div.textContent = value;
                    return div.innerHTML;
                }

                document.querySelectorAll('[data-gusto-bell="true"]').forEach((root) => {
                    const feedUrl = root.getAttribute('data-feed-url');
                    const markReadUrl = root.getAttribute('data-mark-read-url');
                    const intervalMs = Number(root.getAttribute('data-poll-interval')) || 3000;
                    const markReadBtn = root.querySelector('[data-bell-mark-read]');

                    let hasLoadedOnce = false;
                    let previousUnreadCount = Math.max(0, Number(root.querySelector('[data-bell-badge]')?.textContent) || 0);

                    function renderBell(count, items, options = {}) {
                        const notifyOnIncrease = options.notifyOnIncrease === true;
                        const badge = root.querySelector('[data-bell-badge]');
                        const subcount = root.querySelector('[data-bell-subcount]');
                        const list = root.querySelector('[data-bell-list]');

                        const safeCount = Math.max(0, Number(count) || 0);
                        const safeItems = Array.isArray(items) ? items : [];

                        if (badge) {
                            badge.textContent = safeCount > 99 ? '99+' : String(safeCount);
                            badge.classList.toggle('is-visible', safeCount > 0);
                        }
                        if (subcount) {
                            subcount.textContent = `${safeCount} non lue(s)`;
                        }
                        if (list) {
                            if (safeItems.length === 0) {
                                list.innerHTML = '<div class="gusto-bell__empty">Aucune nouvelle notification.</div>';
                            } else {
                                list.innerHTML = safeItems.map((item) => {
                                    const title = String(item.title ?? item.titre ?? 'Notification');
                                    const body = String(item.body ?? item.message ?? '');
                                    const time = String(item.time ?? '');
                                    return `
                                        <div class="gusto-bell__item">
                                            <div class="gusto-bell__item-title">${escapeHtml(title)}</div>
                                            ${body ? `<div class="gusto-bell__item-body">${escapeHtml(body)}</div>` : ''}
                                            ${time ? `<div class="gusto-bell__item-time">${escapeHtml(time)}</div>` : ''}
                                        </div>
                                    `;
                                }).join('');
                            }
                        }

                        if (notifyOnIncrease && hasLoadedOnce && safeCount > previousUnreadCount) {
                            document.dispatchEvent(new CustomEvent('gusto:notification-received', {
                                detail: {
                                    count: safeCount,
                                    previousCount: previousUnreadCount,
                                    items: safeItems
                                }
                            }));
                        }

                        previousUnreadCount = safeCount;
                        hasLoadedOnce = true;
                    }

                    if (markReadBtn && markReadUrl) {
                        markReadBtn.addEventListener('click', async () => {
                            try {
                                const res = await fetch(markReadUrl, {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': csrfToken,
                                        'Accept': 'application/json',
                                        'X-Requested-With': 'XMLHttpRequest'
                                    }
                                });
                                if (res.ok) {
                                    const data = await res.json();
                                    renderBell(data.count ?? 0, data.items ?? [], { notifyOnIncrease: false });
                                }
                            } catch (_) {}
                        });
                    }

                    if (!feedUrl) return;

                    const poll = async () => {
                        if (document.hidden) return;
                        try {
                            const res = await fetch(feedUrl, {
                                headers: {
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest'
                                }
                            });
                            if (!res.ok) return;
                            const data = await res.json();
                            renderBell(data.count ?? 0, data.items ?? [], { notifyOnIncrease: true });
                        } catch (_) {}
                    };

                    poll();
                    setInterval(poll, intervalMs);
                });
            })();
        </script>
    @endpush
@endonce